<?php

declare(strict_types=1);

// 1. Load our configurations and helpers
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php'; // Qaasim's dependency (change if the team responsible for S2-06 didn't name the file "auth.php")
require_once __DIR__ . '/../includes/attendance_functions.php'; // Butsha's helper
require_once __DIR__ . '/../includes/audit_log_helper.php'; // Khanya's helper

// Tell the browser we are sending JSON
header('Content-Type: application/json');

// ==========================================
// [QAASIM'S TASK: ADMIN AUTHENTICATION]
// Qaasim, once S2-06 is ready, uncomment and use this block:
// ==========================================

// 2. KHANYA'S TASK: Receive the data from Chad's frontend fetch()
$inputData = json_decode(file_get_contents('php://input'), true);

if (!$inputData) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON payload']);
    exit;
}

$recordId = (int) ($inputData['record_id'] ?? 0);
$newIn    = $inputData['new_clock_in'] ?? null;
$newOut   = $inputData['new_clock_out'] ?? null;

if (!$recordId || !$newIn || !$newOut) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    exit;
}

$pdo = getDatabaseConnection();

try {
    // ==========================================
    // [BUTSHA'S TASK: FETCH & UPDATE]
    // Butsha, use your functions here:
    // $oldTimes = getOldAttendanceTimes($pdo, $recordId);
    // $updateSuccess = updateAttendanceTimes($pdo, $recordId, $newIn, $newOut);
    // ==========================================

    // (Placeholder for Butsha's logic so the file doesn't break during testing as soon as Butsha's functions are ready remove this block)
    $oldTimes = ['clock_in' => '09:00:00', 'clock_out' => '17:00:00']; 
    $updateSuccess = true; 

    if (!$updateSuccess) {
        throw new Exception("Failed to update attendance table.");
    }

    // ==========================================
    // [KHANYA'S TASK: INSERT AUDIT LOG]
    // ==========================================
    // I put $_SESSION['staff_id'] as a placeholder. When Qaasim does the verify if user is admin task, can he please check what Team S2-06 named the session variable and let me know if im present and in the case im absent and it's different, just change the word 'staff_id' in my code to match theirs."
    $adminId = $_SESSION['staff_id'] ?? 1; 
    
    // Call (Khanya's) helper function
    $logSuccess = insertAuditLog(
        $pdo, 
        $recordId, 
        $adminId, 
        $oldTimes['clock_in'], 
        $oldTimes['clock_out'], 
        $newIn, 
        $newOut
    );

    if (!$logSuccess) {
        throw new Exception("Attendance updated, but audit log failed.");
    }

    // ==========================================
    // [KHANYA'S TASK: RETURN JSON RESPONSE]
    // ==========================================
    http_response_code(200);
    echo json_encode([
        'status' => 'success',
        'message' => 'Attendance updated and logged successfully'
    ]);
    exit;

} catch (Exception $e) {
    error_log("API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'status' => 'error', 
        'message' => $e->getMessage()
    ]);
    exit;
}