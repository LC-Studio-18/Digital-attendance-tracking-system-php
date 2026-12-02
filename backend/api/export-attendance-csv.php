<?php

declare(strict_types=1);

// Load the database and the shared attendance filter service.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/attendanceHistoryService.php';

try {
    $pdo = getDatabaseConnection();

    $filters = [
        'date_from' => $_GET['date_from'] ?? '',
        'date_to' => $_GET['date_to'] ?? '',
        'employee' => $_GET['employee'] ?? '',
    ];

    // Reuse the S2-17A filters. They do not add LIMIT or OFFSET,
    // so the export returns every matching record, not only one page.
    $filterResult = buildAttendanceHistoryFilters($filters);

    $sql = "
        SELECT
            s.employee_number,
            s.first_name,
            s.last_name,
            a.clock_in,
            a.clock_out
        FROM attendance a
        INNER JOIN staff s ON a.staff_id = s.staff_id
        {$filterResult['where_sql']}
        ORDER BY a.clock_in DESC, a.record_id DESC
    ";

    $statement = $pdo->prepare($sql);
    $statement->execute($filterResult['params']);

} catch (InvalidArgumentException $exception) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(400);
    echo json_encode(['error' => $exception->getMessage()]);
    exit;

} catch (Throwable $exception) {
    error_log($exception->getMessage());

    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode(['error' => 'An unexpected server error occurred.']);
    exit;
}

// Send the CSV download headers.
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="attendance.csv"');

// Stream each row straight to the download with fputcsv().
$output = fopen('php://output', 'w');

while ($row = $statement->fetch()) {
    fputcsv($output, $row, ',', '"', '');
}

fclose($output);