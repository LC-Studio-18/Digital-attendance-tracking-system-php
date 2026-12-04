<?php

declare(strict_types=1);

// ==========================================
// 1. LOAD CONFIG, SESSION/FUNCTIONS, AND HELPERS
// ==========================================
// Endpoint lives at backend/api/admin/, so ../../ reaches backend/
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/functions.php'; // Defines requireAdmin() and requireLogin()
require_once __DIR__ . '/../../includes/audit-logger.php'; // Audit log insert helper
require_once __DIR__ . '/../../includes/attendance-functions.php'; // Attendance fetch/update helpers

// ==========================================
// 2. VERIFY USER IS AN ADMIN (QAASIM'S SUBTASK)
// ==========================================
// requireAdmin() calls requireLogin() (verifies session + active DB staff row, 401 if invalid)
// and enforces $_SESSION['role'] === 'admin' (403 if non-admin).
requireAdmin();

// Ensure JSON responses use the proper content type
header('Content-Type: application/json; charset=utf-8');

// Only allow POST requests for modifying attendance records
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Method not allowed. Use POST.'
    ]);
    exit;
}

// ==========================================
// 3. PARSE AND VALIDATE REQUEST PAYLOAD
// ==========================================
// Expects JSON from the frontend admin correction modal (or S2-29 security tests).
// Supports both record_id/attendance_id and reason_modified/reason for compatibility.
$inputData = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($inputData)) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid JSON payload.'
    ]);
    exit;
}

$recordId = (int) ($inputData['record_id'] ?? $inputData['attendance_id'] ?? 0);
$newIn    = trim((string) ($inputData['new_clock_in'] ?? ''));
$newOut   = trim((string) ($inputData['new_clock_out'] ?? ''));
$reason   = trim((string) ($inputData['reason_modified'] ?? $inputData['reason'] ?? 'Admin manual edit'));

if ($recordId <= 0 || $newIn === '' || $newOut === '') {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing required fields: record_id, new_clock_in, and new_clock_out are required.'
    ]);
    exit;
}

$pdo = getDatabaseConnection();

try {
    // Wrap fetch, update, and audit log insert in a transaction so partial writes don't happen
    $pdo->beginTransaction();

    // ==========================================
    // 4. FETCH & UPDATE ATTENDANCE (BUTSHA'S TASK)
    // ==========================================
    // Fetch existing clock_in and clock_out values before overwriting them
    $oldTimes = getOldAttendanceTimes($pdo, $recordId);
    if (!$oldTimes) {
        $pdo->rollBack();
        http_response_code(404);
        echo json_encode([
            'status' => 'error',
            'message' => 'Attendance record not found.'
        ]);
        exit;
    }

    $attendanceDate = date('Y-m-d', strtotime($oldTimes['clock_in']));
    $newClockIn = $attendanceDate . ' ' . date('H:i:s', strtotime($newIn));
    $newClockOut = $attendanceDate . ' ' . date('H:i:s', strtotime($newOut));

    // Update the attendance row with the corrected times
    $updateSuccess = updateAttendanceTimes(
        $pdo,
        $recordId,
        $newClockIn,
        $newClockOut
    );

    if (!$updateSuccess) {
        throw new Exception('Failed to update attendance table.');
    }

    // ==========================================
    // 5. INSERT AUDIT LOG & RETURN RESPONSE (KHANYA'S TASK)
    // ==========================================
    // Record who made the edit along with old/new times and reason in audit_logs
    $adminId = (int) ($_SESSION['staff_id'] ?? 0);
    if ($adminId <= 0) {
        throw new Exception('Authenticated admin ID missing from session.');
    }

    $logSuccess = insertAuditLog(
        $pdo,
        $recordId,
        $adminId,
        $oldTimes['clock_in'],
        $oldTimes['clock_out'],
        $newClockIn,
        $newClockOut,
        $reason
    );

    if (!$logSuccess) {
        throw new Exception('Attendance updated, but audit log insert failed.');
    }

    $pdo->commit();

    // Return success JSON to the frontend / Postman caller
    http_response_code(200);
    echo json_encode([
        'status' => 'success',
        'message' => 'Attendance updated and logged successfully.'
    ]);
    exit;

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('API Error (correct-attendance.php): ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'An internal server error occurred while updating attendance.'
    ]);
    exit;
}