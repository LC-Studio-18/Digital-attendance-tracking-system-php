<?php

declare(strict_types=1);

/**
 * ============================================================
 * GET OLD ATTENDANCE TIMES
 * ============================================================
 *
 * PURPOSE:
 * Retrieves the existing clock-in and clock-out times
 * before an administrator corrects an attendance record.
 *
 * PARAMETERS:
 *
 * $pdo:
 * The existing PDO database connection.
 *
 * $recordId:
 * The ID of the attendance record being corrected.
 *
 * DATABASE:
 * Table: attendance
 * Primary key: attendance_id
 * Columns: clock_in, clock_out
 *
 * RETURNS:
 * An array containing the original attendance times:
 *
 * [
 *     'clock_in' => original clock-in time,
 *     'clock_out' => original clock-out time
 * ]
 *
 * ERROR HANDLING:
 * Throws an exception if the attendance record cannot
 * be found.
 *
 * IMPORTANT:
 * These original values are needed by the audit log
 * to keep a record of what was changed.
 * ============================================================
 */
function getOldAttendanceTimes(PDO $pdo, int $recordId): array
{
    // SQL query to retrieve the existing attendance times.
    $sql = "
        SELECT
            clock_in,
            clock_out
        FROM attendance
        WHERE attendance_id = :record_id
    ";

    // Prepare the query to safely handle the supplied record ID.
    $statement = $pdo->prepare($sql);

    // Execute the query using the attendance record ID.
    $statement->execute([
        'record_id' => $recordId
    ]);

    // Retrieve the matching attendance record.
    $record = $statement->fetch(PDO::FETCH_ASSOC);

    // Check whether the requested attendance record exists.
    if ($record === false) {
        throw new RuntimeException('Attendance record not found.');
    }

    // Return the original values for use by the API and audit log.
    return [
        'clock_in' => $record['clock_in'],
        'clock_out' => $record['clock_out']
    ];
}


/**
 * ============================================================
 * UPDATE ATTENDANCE TIMES
 * ============================================================
 *
 * PURPOSE:
 * Updates an existing attendance record with corrected
 * clock-in and clock-out times.
 *
 * PARAMETERS:
 *
 * $pdo:
 * The existing PDO database connection.
 *
 * $recordId:
 * Identifies the attendance record that must be updated.
 *
 * $newIn:
 * The corrected clock-in time.
 *
 * $newOut:
 * The corrected clock-out time.
 *
 * Both time parameters accept null to support records
 * where one of the attendance times is empty.
 *
 * DATABASE:
 * Table: attendance
 * Primary key: attendance_id
 * Updated columns: clock_in, clock_out
 *
 * RETURNS:
 * A boolean indicating whether the SQL statement executed
 * successfully.
 *
 * ERROR HANDLING:
 * PDO exceptions are allowed to pass to the calling API,
 * where they can be handled by its try/catch block.
 *
 * IMPORTANT:
 * The original attendance values must be retrieved using
 * getOldAttendanceTimes() before this function is called.
 *
 * The API passes those original values to the audit log
 * after the attendance record has been updated.
 * ============================================================
 */
function updateAttendanceTimes(
    PDO $pdo,
    int $recordId,
    ?string $newIn,
    ?string $newOut
): bool {

    // SQL query to replace the existing attendance times.
    $sql = "
        UPDATE attendance
        SET
            clock_in = :new_in,
            clock_out = :new_out
        WHERE attendance_id = :record_id
    ";

    // Prepare the update query.
    // Prepared statements help protect against SQL injection.
    $statement = $pdo->prepare($sql);

    // Execute the update using the supplied corrected values.
    return $statement->execute([
        'new_in' => $newIn,
        'new_out' => $newOut,
        'record_id' => $recordId
    ]);
}