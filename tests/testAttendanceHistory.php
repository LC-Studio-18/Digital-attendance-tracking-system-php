<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only.'); }

require_once __DIR__ . '/../backend/services/attendanceHistoryService.php';

// Test 1: No filters should return an empty WHERE clause.
$result = buildAttendanceHistoryFilters([]);

assert($result['where_sql'] === '');
assert($result['params'] === []);

echo "Test 1 passed: No filters supplied.\n";

// Test 2: Start date should filter records from that date onwards.
$result = buildAttendanceHistoryFilters([
    'date_from' => '2026-11-01',
]);

assert(str_contains($result['where_sql'], 'a.clock_in >= :date_from'));
assert($result['params']['date_from'] === '2026-11-01 00:00:00');

echo "Test 2 passed: Start date filter.\n";

// Test 3: End date should include the entire selected day.
$result = buildAttendanceHistoryFilters([
    'date_to' => '2026-11-26',
]);

assert(str_contains($result['where_sql'], 'a.clock_in < :date_to'));
assert($result['params']['date_to'] === '2026-11-27 00:00:00');

echo "Test 3 passed: End date filter.\n";

// Test 4: Employee search should check both name and employee number.
$result = buildAttendanceHistoryFilters([
    'employee' => 'Khanya',
]);

assert(str_contains($result['where_sql'], 'employee_name'));
assert(str_contains($result['where_sql'], 'employee_number'));
assert($result['params']['employee_name'] === '%Khanya%');

echo "Test 4 passed: Employee search filter.\n";

// Test 5: Date and employee filters should work together.
$result = buildAttendanceHistoryFilters([
    'date_from' => '2026-11-01',
    'date_to' => '2026-11-26',
    'employee' => 'Khanya',
]);

assert(substr_count($result['where_sql'], ' AND ') === 2);
assert(count($result['params']) === 4);

echo "Test 5 passed: Combined filters.\n";

// Test 6: Invalid date ranges should return a validation error.
try {
    buildAttendanceHistoryFilters([
        'date_from' => '2026-11-27',
        'date_to' => '2026-11-01',
    ]);

    echo "Test 6 failed: Invalid date range was accepted.\n";
    exit(1);

} catch (InvalidArgumentException $exception) {
    echo "Test 6 passed: Invalid date range rejected.\n";
}

// Test 7: Optional location columns should be nullable until their migration runs.
$locationSelect = buildAttendanceHistoryLocationSelect([]);
assert(str_contains($locationSelect, 'NULL AS latitude'));
assert(str_contains($locationSelect, 'NULL AS location_status'));

echo "Test 7 passed: Missing location columns use nullable values.\n";

// Test 8: Recent activity should support both the current and legacy audit schema.
$currentAuditColumns = getAttendanceHistoryAuditColumns([
    'id' => true,
    'attendance_id' => true,
    'modified_at' => true,
    'reason_modified' => true,
]);
$legacyAuditColumns = getAttendanceHistoryAuditColumns([
    'audit_id' => true,
    'record_id' => true,
    'changed_at' => true,
    'reason' => true,
]);

assert($currentAuditColumns['event_time'] === 'modified_at');
assert($legacyAuditColumns['event_time'] === 'changed_at');
assert($legacyAuditColumns['attendance_id'] === 'record_id');

echo "Test 8 passed: Current and legacy audit columns are supported.\n";

// Test 9: Onsite and offsite filters should use the attendance session state.
$onsite = buildAttendanceHistoryFilters(['status' => 'onsite']);
$offsite = buildAttendanceHistoryFilters(['status' => 'offsite']);

assert(str_contains($onsite['where_sql'], 'a.clock_out IS NULL'));
assert(str_contains($offsite['where_sql'], 'a.clock_out IS NOT NULL'));

echo "Test 9 passed: Onsite and offsite filters are generated.\n";

// Test 10: Unsupported status values should be rejected.
try {
    buildAttendanceHistoryFilters(['status' => 'unknown']);
    echo "Test 10 failed: Unsupported status was accepted.\n";
    exit(1);
} catch (InvalidArgumentException $exception) {
    echo "Test 10 passed: Unsupported status rejected.\n";
}

// Test 11: Department and exact clock-time filters should be generated.
$result = buildAttendanceHistoryFilters([
    'department' => 'Marketing',
    'clock_in_time' => '08:30',
    'clock_out_time' => '17:00',
]);

assert(str_contains($result['where_sql'], 's.department = :department'));
assert(str_contains($result['where_sql'], 'TIME(a.clock_in) = :clock_in_time'));
assert(str_contains($result['where_sql'], 'TIME(a.clock_out) = :clock_out_time'));
assert($result['params']['department'] === 'Marketing');
assert($result['params']['clock_in_time'] === '08:30:00');
assert($result['params']['clock_out_time'] === '17:00:00');

echo "Test 11 passed: Department and clock-time filters are generated.\n";

echo "\nAll attendance history filter tests completed.\n";
