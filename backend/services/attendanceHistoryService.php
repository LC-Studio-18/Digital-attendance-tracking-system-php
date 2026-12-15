<?php
declare(strict_types=1);

/**
 * Builds reusable SQL filters for searching attendance history by date
 * and employee. The same filters can be used by the history endpoint
 * and the CSV export feature.
 *
 * @param array $filters Optional date and employee search values.
 * @return array SQL WHERE conditions and their prepared-statement parameters.
 */
function buildAttendanceHistoryFilters(array $filters): array
{
    $conditions = [];
    $params = [];

    // Read and clean the optional search values supplied by the admin.
    // Reject non-string filter values before processing them.
    $filterLabels = [
        'employee' => 'Employee',
        'department' => 'Department',
        'date_from' => 'Start date',
        'date_to' => 'End date',
        'status' => 'Status',
        'clock_in_time' => 'Clock-in time',
        'clock_out_time' => 'Clock-out time',
    ];

    foreach ($filterLabels as $key => $label) {
        if (array_key_exists($key, $filters) && !is_string($filters[$key])) {
            throw new InvalidArgumentException(
                $label . ' filter must be a string.'
            );
        }
    }

    // Read and clean the optional search values.
    $dateFrom = trim($filters['date_from'] ?? '');
    $dateTo = trim($filters['date_to'] ?? '');
    $employee = trim($filters['employee'] ?? '');
    $department = trim($filters['department'] ?? '');
    $status = trim($filters['status'] ?? '');
    $clockInTime = trim($filters['clock_in_time'] ?? '');
    $clockOutTime = trim($filters['clock_out_time'] ?? '');

    if ($status !== '' && !in_array($status, ['onsite', 'offsite'], true)) {
        throw new InvalidArgumentException(
            'Status filter must be onsite or offsite.'
        );
    }

    foreach (['clock_in_time' => $clockInTime, 'clock_out_time' => $clockOutTime] as $label => $time) {
        if ($time !== '' && !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)) {
            throw new InvalidArgumentException(
                $label === 'clock_in_time'
                    ? 'Clock-in time must use HH:MM.'
                    : 'Clock-out time must use HH:MM.'
            );
        }
    }

    // Filter records from the beginning of the selected start date.
    if ($dateFrom !== '') {
        if (!isValidAttendanceDate($dateFrom)) {
            throw new InvalidArgumentException(
                'Invalid start date. Use YYYY-MM-DD.'
            );
        }

        $conditions[] = 'a.clock_in >= :date_from';
        $params['date_from'] = $dateFrom . ' 00:00:00';
    }

    // Include the entire selected end date by using the following
    // day's midnight as an exclusive upper limit.
    if ($dateTo !== '') {
        if (!isValidAttendanceDate($dateTo)) {
            throw new InvalidArgumentException(
                'Invalid end date. Use YYYY-MM-DD.'
            );
        }

        $conditions[] = 'a.clock_in < :date_to';
        $params['date_to'] = (new DateTimeImmutable($dateTo))
            ->modify('+1 day')
            ->format('Y-m-d 00:00:00');
    }

    // Prevent searches where the start date is later than the end date.
    if (
        $dateFrom !== '' &&
        $dateTo !== '' &&
        $dateFrom > $dateTo
    ) {
        throw new InvalidArgumentException(
            'The start date cannot be later than the end date.'
        );
    }

    // Search for an employee using a partial match against their full name
    // or employee number.
    if ($employee !== '') {
        $conditions[] = "(
            CONCAT_WS(' ', s.first_name, s.last_name) LIKE :employee_name
            OR s.employee_number LIKE :employee_number
        )";

        $params['employee_name'] = '%' . $employee . '%';
        $params['employee_number'] = '%' . $employee . '%';
    }

    if ($department !== '') {
        $conditions[] = 's.department = :department';
        $params['department'] = $department;
    }

    if ($status === 'onsite') {
        $conditions[] = 'a.clock_out IS NULL';
    } elseif ($status === 'offsite') {
        $conditions[] = 'a.clock_out IS NOT NULL';
    }

    if ($clockInTime !== '') {
        $conditions[] = 'TIME(a.clock_in) = :clock_in_time';
        $params['clock_in_time'] = $clockInTime . ':00';
    }

    if ($clockOutTime !== '') {
        $conditions[] = 'a.clock_out IS NOT NULL AND TIME(a.clock_out) = :clock_out_time';
        $params['clock_out_time'] = $clockOutTime . ':00';
    }

    // Combine all active filters with AND so that every supplied
    // filter must match the attendance record.
    $whereSql = '';

    if (!empty($conditions)) {
        $whereSql = ' WHERE ' . implode(' AND ', $conditions);
    }

    // Return the SQL conditions separately from their values for safe PDO binding.
    return [
        'where_sql' => $whereSql,
        'params' => $params,
    ];
}

/**
 * Checks that a date is a valid calendar date in YYYY-MM-DD format.
 */
function isValidAttendanceDate(string $date): bool
{
    $dateObject = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

    return $dateObject !== false
        && $dateObject->format('Y-m-d') === $date;
}

/**
 * Returns the available columns for a table in the active database.
 *
 * @return array<string, true>
 */
function getAttendanceHistoryTableColumns(PDO $pdo, string $table): array
{
    $stmt = $pdo->prepare(
        'SELECT COLUMN_NAME
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table'
    );
    $stmt->execute(['table' => $table]);

    return array_fill_keys($stmt->fetchAll(PDO::FETCH_COLUMN), true);
}

/**
 * Uses NULL for optional location fields that have not been migrated yet.
 */
function buildAttendanceHistoryLocationSelect(array $columns): string
{
    $locationColumns = [
        'latitude',
        'longitude',
        'location_accuracy_m',
        'location_status',
    ];

    return implode(",\n            ", array_map(
        static fn(string $column): string => isset($columns[$column])
            ? "a.$column"
            : "NULL AS $column",
        $locationColumns
    ));
}

/**
 * Maps the audit table's current or legacy column names.
 *
 * @return array{event_time: string, event_id: string, attendance_id: string, reason: string}
 */
function getAttendanceHistoryAuditColumns(array $columns): array
{
    $column = static function (array $columns, string $current, string $legacy): string {
        if (isset($columns[$current])) {
            return $current;
        }
        if (isset($columns[$legacy])) {
            return $legacy;
        }

        throw new RuntimeException("Required audit_logs column is missing: $current.");
    };

    return [
        'event_time' => $column($columns, 'modified_at', 'changed_at'),
        'event_id' => $column($columns, 'id', 'audit_id'),
        'attendance_id' => $column($columns, 'attendance_id', 'record_id'),
        'reason' => $column($columns, 'reason_modified', 'reason'),
    ];
}

/**
 * Retrieves filtered attendance history with pagination.
 *
 * @param PDO $pdo Active database connection.
 * @param array $filters Optional date and employee filters.
 * @param int $page Requested page number.
 * @return array Attendance records and pagination details.
 */
function getAttendanceHistory(
    PDO $pdo,
    array $filters,
    int $page = 1
): array {
    if ($page < 1) {
        throw new InvalidArgumentException('Page number must be at least 1.');
    }

    $perPage = 25;
    $offset = ($page - 1) * $perPage;

    // Build the reusable filters.
    $filterResult = buildAttendanceHistoryFilters($filters);
    $whereSql = $filterResult['where_sql'];
    $params = $filterResult['params'];
    $attendanceColumns = getAttendanceHistoryTableColumns($pdo, 'attendance');
    $locationSelect = buildAttendanceHistoryLocationSelect($attendanceColumns);

    // Count all records matching the filters.
    $countSql = "
        SELECT COUNT(*)
        FROM attendance a
        INNER JOIN staff s ON a.staff_id = s.staff_id
        $whereSql
    ";

    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($params);
    $totalRecords = (int) $countStmt->fetchColumn();

    // Retrieve the attendance records for the requested page.
    $historySql = "
        SELECT
            a.record_id,
            s.employee_number,
            s.first_name,
            s.last_name,
            s.department,
            a.clock_in,
            a.clock_out,
            $locationSelect,
            CASE
                WHEN a.clock_out IS NULL THEN 'Still IN'
                ELSE 'Completed'
            END AS status,
            CASE
                WHEN a.clock_out IS NULL THEN NULL
                ELSE TIMESTAMPDIFF(SECOND, a.clock_in, a.clock_out)
            END AS duration_seconds
        FROM attendance a
        INNER JOIN staff s ON a.staff_id = s.staff_id
        $whereSql
        ORDER BY a.clock_in DESC, a.record_id DESC
        LIMIT :limit OFFSET :offset
    ";

    $historyStmt = $pdo->prepare($historySql);

    // Bind the filter values safely.
    foreach ($params as $name => $value) {
        $historyStmt->bindValue(':' . $name, $value, PDO::PARAM_STR);
    }

    // Bind pagination values as integers.
    $historyStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $historyStmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $historyStmt->execute();
    $records = $historyStmt->fetchAll();

    // Format the duration for completed attendance records.
    foreach ($records as &$record) {
        if ($record['duration_seconds'] === null) {
            $record['duration'] = null;
        } else {
            $seconds = (int) $record['duration_seconds'];
            $hours = intdiv($seconds, 3600);
            $minutes = intdiv($seconds % 3600, 60);

            $record['duration'] = sprintf(
                '%d hours %d minutes',
                $hours,
                $minutes
            );
        }

        unset($record['duration_seconds']);
    }

    unset($record);

    return [
        'records' => $records,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total_records' => $totalRecords,
            'total_pages' => (int) ceil($totalRecords / $perPage),
        ],
    ];
}

/**
 * Retrieves the five most recent attendance activity events.
 *
 * Events include clock-ins, clock-outs and attendance corrections.
 *
 * @param PDO $pdo Active database connection.
 * @param int $limit Maximum number of events to return.
 * @return array Recent activity events.
 */
function getRecentAttendanceActivity(PDO $pdo, int $limit = 5): array
{
    if ($limit < 1) {
        throw new InvalidArgumentException(
            'Activity limit must be at least 1.'
        );
    }

    $auditColumns = getAttendanceHistoryAuditColumns(
        getAttendanceHistoryTableColumns($pdo, 'audit_logs')
    );
    $eventTime = $auditColumns['event_time'];
    $eventId = $auditColumns['event_id'];
    $attendanceId = $auditColumns['attendance_id'];
    $reason = $auditColumns['reason'];

    // Combine clock-in, clock-out and correction events.
    // The employee name identifies whose attendance was affected.
    $sql = "
        SELECT
            DATE_FORMAT(activity.event_time, '%Y-%m-%d %H:%i:%s') AS time,
            activity.name,
            activity.employee_number,
            activity.action,
            activity.old_clock_in,
            activity.old_clock_out,
            activity.new_clock_in,
            activity.new_clock_out,
            activity.reason
        FROM (
            SELECT
                a.clock_in AS event_time,
                CONCAT_WS(' ', s.first_name, s.last_name) AS name,
                s.employee_number,
                'Clocked in' AS action,
                NULL AS old_clock_in,
                NULL AS old_clock_out,
                NULL AS new_clock_in,
                NULL AS new_clock_out,
                NULL AS reason,
                a.record_id AS event_id
            FROM attendance a
            INNER JOIN staff s ON a.staff_id = s.staff_id

            UNION ALL

            SELECT
                a.clock_out AS event_time,
                CONCAT_WS(' ', s.first_name, s.last_name) AS name,
                s.employee_number,
                'Clocked out' AS action,
                NULL AS old_clock_in,
                NULL AS old_clock_out,
                NULL AS new_clock_in,
                NULL AS new_clock_out,
                NULL AS reason,
                a.record_id AS event_id
            FROM attendance a
            INNER JOIN staff s ON a.staff_id = s.staff_id
            WHERE a.clock_out IS NOT NULL

            UNION ALL

            SELECT
                al.$eventTime AS event_time,
                CONCAT_WS(' ', s.first_name, s.last_name) AS name,
                s.employee_number,
                'Attendance corrected' AS action,
                al.old_clock_in,
                al.old_clock_out,
                al.new_clock_in,
                al.new_clock_out,
                al.$reason AS reason,
                al.$eventId AS event_id
            FROM audit_logs al
            INNER JOIN attendance a ON al.$attendanceId = a.record_id
            INNER JOIN staff s ON a.staff_id = s.staff_id
        ) AS activity
        ORDER BY activity.event_time DESC, activity.event_id DESC
        LIMIT :limit
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
