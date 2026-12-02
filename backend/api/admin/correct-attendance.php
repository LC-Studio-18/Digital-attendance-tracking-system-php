<?php

declare(strict_types=1);

// 1. Load Team 1's Auth Guard
require_once __DIR__ . '/../../includes/auth-guard.php'; 

// 2. Load your database and helper files
require_once __DIR__ . '/../../config/config.php'; 
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/audit-logger.php'; // Your helper file

// ==========================================
// [QAASIM'S TASK - COMPLETED BY TEAM 1'S CODE]
// ==========================================
// This single function does EVERYTHING:
// - Checks if they are logged in (401 if not)
// - Checks if their account is active
// - Checks if they are an admin (403 if not)
requireAdmin(); 

// Set JSON headers (requireAdmin handles JSON headers for errors, but we need it for our success response too)
header('Content-Type: application/json');

// 3. Get the JSON from the frontend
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
    // ==========================================
    // (Assume Butsha's functions are loaded here)
    // $oldTimes = getOldAttendanceTimes($pdo, $recordId);
    // $updateSuccess = updateAttendanceTimes($pdo, $recordId, $newIn, $newOut);
    
    // Placeholder until Butsha's branch is merged:
    $oldTimes = ['clock_in' => '09:00:00', 'clock_out' => '17:00:00']; 
    $updateSuccess = true; 

    if (!$updateSuccess) {
        throw new Exception("Failed to update attendance table.");
    }

    // ==========================================
    // [KHANYA'S TASK: INSERT AUDIT LOG]
    // ==========================================
    // Team 1 confirmed the session variable is 'staff_id'
    $adminId = (int) $_SESSION['staff_id']; 
    $reason = $inputData['reason'] ?? 'Admin manual edit';
    
    $logSuccess = insertAuditLog(
        $pdo, 
        $recordId, 
        $adminId, 
        $oldTimes['clock_in'], 
        $oldTimes['clock_out'], 
        $newIn, 
        $newOut,
        $reason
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