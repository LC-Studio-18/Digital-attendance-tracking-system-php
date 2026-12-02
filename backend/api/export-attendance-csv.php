<?php

declare(strict_types=1);

// Load the database, shared filters and session.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/attendanceHistoryService.php';
require_once __DIR__ . '/../includes/session.php';

startSession();

// Check whether the user is logged in.
if (
    !isset($_SESSION['staff_id'], $_SESSION['role']) ||
    !is_scalar($_SESSION['staff_id']) ||
    !is_string($_SESSION['role'])
) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(401);

    echo json_encode([
        'error' => 'Authentication required.'
    ]);
    exit;
}

// Only administrators may export attendance records.
if ($_SESSION['role'] !== 'admin') {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(403);

    echo json_encode([
        'error' => 'Access denied.'
    ]);
    exit;
}

// Only allow GET requests.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(405);

    echo json_encode([
        'error' => 'Method not allowed.'
    ]);
    exit;
}

// Protect CSV cells from spreadsheet formula injection.
function safeCsvCell($value): string
{
    $value = (string) $value;

    // Prefix potentially dangerous spreadsheet formulas with an apostrophe.
    if (preg_match('/^[\s]*[=+\-@]/', $value) === 1) {
        return "'" . $value;
    }

    return $value;
}

try {
    $pdo = getDatabaseConnection();

    $filters = [
        'date_from' => $_GET['date_from'] ?? '',
        'date_to' => $_GET['date_to'] ?? '',
        'employee' => $_GET['employee'] ?? '',
    ];

    // Reuse the shared attendance history filters.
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

    // Fetch the first record to check whether any records match.
    $firstRow = $statement->fetch(PDO::FETCH_NUM);

    if ($firstRow === false) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(404);

        echo json_encode([
            'success' => false,
            'message' => 'No attendance records match the selected filters.'
        ]);
        exit;
    }

    // Send the CSV download headers.
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="attendance.csv"');
    echo "\xEF\xBB\xBF";

    $output = fopen('php://output', 'w');

    // Write the CSV column headings.
    fputcsv($output, [
        'Employee Number',
        'First Name',
        'Last Name',
        'Clock In',
        'Clock Out'
    ], ',', '"', '');

    // Write the first record.
    fputcsv(
        $output,
        array_map('safeCsvCell', $firstRow),
        ',',
        '"',
        ''
    );

    // Write the remaining records.
    while ($row = $statement->fetch(PDO::FETCH_NUM)) {
        $safeRow = array_map('safeCsvCell', $row);

        fputcsv($output, $safeRow, ',', '"', '');
    }

    fclose($output);
    exit;

} catch (InvalidArgumentException $exception) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(400);

    echo json_encode([
        'error' => $exception->getMessage()
    ]);
    exit;

} catch (Throwable $exception) {
    error_log($exception->getMessage());

    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);

    echo json_encode([
        'error' => 'An unexpected server error occurred.'
    ]);
    exit;
}
