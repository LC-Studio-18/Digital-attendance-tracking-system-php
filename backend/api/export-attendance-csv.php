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

    echo json_encode(['error' => 'Authentication required.']);
    exit;
}

// Only administrators may export attendance records.
if ($_SESSION['role'] !== 'admin') {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(403);

    echo json_encode(['error' => 'Access denied.']);
    exit;
}

// Only allow GET requests.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(405);

    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}

// Protect CSV cells from spreadsheet formula injection.
function safeCsvCell($value): string
{
    $value = (string) $value;

    if (preg_match('/^[\s]*[=+\-@]/', $value) === 1) {
        return "'" . $value;
    }

    return $value;
}

// Create a filename based on the selected date range.
function buildAttendanceCsvFilename(
    string $dateFrom,
    string $dateTo
): string {
    if ($dateFrom !== '' && $dateTo !== '') {
        return "attendance_{$dateFrom}_to_{$dateTo}.csv";
    }

    if ($dateFrom !== '') {
        return "attendance_from_{$dateFrom}.csv";
    }

    if ($dateTo !== '') {
        return "attendance_until_{$dateTo}.csv";
    }

    return 'attendance_all.csv';
}

// Calculate the duration between clock-in and clock-out.
function formatAttendanceCsvDuration(
    DateTimeImmutable $clockIn,
    ?DateTimeImmutable $clockOut
): string {
    if ($clockOut === null) {
        return '';
    }

    $seconds = $clockOut->getTimestamp() - $clockIn->getTimestamp();

    if ($seconds < 0) {
        throw new RuntimeException(
            'Clock-out cannot be earlier than clock-in.'
        );
    }

    $totalMinutes = intdiv($seconds, 60);
    $hours = intdiv($totalMinutes, 60);
    $minutes = $totalMinutes % 60;

    return sprintf('%02d:%02d', $hours, $minutes);
}

// Format an attendance database record into six CSV columns.
function formatAttendanceCsvRow(array $row): array
{
    $timezone = new DateTimeZone('Africa/Johannesburg');

    $clockIn = new DateTimeImmutable((string) $row[3], $timezone);

    $clockOut = !empty($row[4])
        ? new DateTimeImmutable((string) $row[4], $timezone)
        : null;

    $fullName = trim($row[1] . ' ' . $row[2]);

    $formattedRow = [
        $row[0],
        $fullName,
        $clockIn->format('Y-m-d'),
        $clockIn->format('H:i'),
        $clockOut !== null ? $clockOut->format('H:i') : '',
        formatAttendanceCsvDuration($clockIn, $clockOut),
    ];

    return array_map('safeCsvCell', $formattedRow);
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

    // Prepare safe date values for the download filename.
    $dateFrom = is_string($filters['date_from'])
        ? trim($filters['date_from'])
        : '';

    $dateTo = is_string($filters['date_to'])
        ? trim($filters['date_to'])
        : '';

    $filename = buildAttendanceCsvFilename($dateFrom, $dateTo);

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
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    // Add the UTF-8 BOM for Excel compatibility.
    echo "\xEF\xBB\xBF";

    $output = fopen('php://output', 'w');

    // Write the six required column headings.
    fputcsv($output, [
        'Employee ID',
        'Name',
        'Date',
        'Clock-in',
        'Clock-out',
        'Duration (hh:mm)'
    ], ',', '"', '');

    // Write the first attendance record.
    fputcsv(
        $output,
        formatAttendanceCsvRow($firstRow),
        ',',
        '"',
        ''
    );

    // Write all remaining matching records.
    while ($row = $statement->fetch(PDO::FETCH_NUM)) {
        fputcsv(
            $output,
            formatAttendanceCsvRow($row),
            ',',
            '"',
            ''
        );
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
