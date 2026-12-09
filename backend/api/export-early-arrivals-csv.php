<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/session.php';

sendNoCacheHeaders();
requireAdminApi();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Allow: GET');
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed.',
    ]);
    exit;
}

function safeEarlyArrivalCsvCell($value): string
{
    $value = (string) $value;
    return preg_match('/^[\s]*[=+\-@]/', $value) === 1
        ? "'" . $value
        : $value;
}

try {
    $timezone = new DateTimeZone('Africa/Johannesburg');
    $now = new DateTimeImmutable('now', $timezone);
    $weekStart = $now->setTime(0, 0, 0)->modify('monday this week');
    $pdo = getDatabaseConnection();
    $pdo->exec("SET time_zone = '+02:00'");

    $statement = $pdo->prepare(
        "SELECT
            s.employee_number,
            CONCAT_WS(' ', s.first_name, s.last_name) AS name,
            COALESCE(NULLIF(TRIM(s.department), ''), 'Unassigned') AS department,
            COUNT(DISTINCT CASE
                WHEN TIME(a.clock_in) < '08:00:00' THEN DATE(a.clock_in)
            END) AS early_days,
            COUNT(DISTINCT DATE(a.clock_in)) AS total_days,
            MIN(CASE
                WHEN TIME(a.clock_in) < '08:00:00' THEN a.clock_in
            END) AS earliest
         FROM attendance a
         INNER JOIN staff s ON s.staff_id = a.staff_id
         WHERE s.is_active = 1
           AND a.clock_in >= :week_start
           AND a.clock_in < :period_end
         GROUP BY
            s.staff_id,
            s.employee_number,
            s.first_name,
            s.last_name,
            s.department
         HAVING early_days > 0
         ORDER BY early_days DESC, earliest ASC"
    );
    $statement->execute([
        'week_start' => $weekStart->format('Y-m-d H:i:s'),
        'period_end' => $now->format('Y-m-d H:i:s'),
    ]);

    $filename = sprintf(
        'early_arrivals_%s_to_%s.csv',
        $weekStart->format('Y-m-d'),
        $now->format('Y-m-d')
    );
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $output = fopen('php://output', 'w');
    if ($output === false) {
        throw new RuntimeException('Unable to open the CSV output stream.');
    }

    echo "\xEF\xBB\xBF";
    fputcsv($output, [
        'Employee ID',
        'Name',
        'Department',
        'Early Days',
        'Days Recorded',
        'Earliest Arrival',
    ], ',', '"', '');

    while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
        $csvRow = [
            $row['employee_number'],
            $row['name'],
            $row['department'],
            (int) $row['early_days'],
            (int) $row['total_days'],
            (new DateTimeImmutable($row['earliest'], $timezone))->format('H:i'),
        ];
        fputcsv(
            $output,
            array_map('safeEarlyArrivalCsvCell', $csvRow),
            ',',
            '"',
            ''
        );
    }

    fclose($output);
    exit;
} catch (Throwable $exception) {
    error_log('Early-arrivals CSV export failed: ' . $exception->getMessage());
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to export the early-arrivals report.',
    ]);
}
