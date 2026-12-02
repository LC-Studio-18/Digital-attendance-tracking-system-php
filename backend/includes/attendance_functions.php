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
 * - $pdo:
 *   The existing PDO database connection.
 * - $recordId:
 *   The ID of the attendance record being corrected.
 *
 * DATABASE:
 * - Table: attendance
 * - Primary key: record_id
 * - Columns: clock_in, clock_out
 *
 * RETURNS:
 * An array containing the original attendance times, or null
 * if no matching attendance record exists:
 * [
 *     'clock_in' => original clock-in time,
 *     'clock_out' => original clock-out time
 * ]
 *
 * ============================================================
 */
function getOldAttendanceTimes(PDO $pdo, int $recordId): ?array
{
    $sql = "
        SELECT
            clock_in,
            clock_out
        FROM attendance
        WHERE record_id = :record_id
    ";

    $statement = $pdo->prepare($sql);
    $statement->execute([
        'record_id' => $recordId
    ]);

    $record = $statement->fetch(PDO::FETCH_ASSOC);

    if ($record === false) {
        return null;
    }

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
 * - $pdo:
 *   The existing PDO database connection.
 * - $recordId:
 *   Identifies the attendance record that must be updated.
 * - $newIn:
 *   The corrected clock-in time.
 * - $newOut:
 *   The corrected clock-out time.
 *
 * Both time parameters accept null to support records
 * where one of the attendance times is empty.
 *
 * DATABASE:
 * - Table: attendance
 * - Primary key: record_id
 * - Updated columns: clock_in, clock_out
 *
 * RETURNS:
 * A boolean indicating whether the SQL statement executed
 * successfully.
 *
 * ERROR HANDLING:
 * PDO exceptions are allowed to pass to the calling API,
 * where they can be handled by its try/catch block.
 *
 * ============================================================
 */
function updateAttendanceTimes(
    PDO $pdo,
    int $recordId,
    ?string $newIn,
    ?string $newOut
): bool {
    $sql = "
        UPDATE attendance
        SET
            clock_in = :new_in,
            clock_out = :new_out
        WHERE record_id = :record_id
    ";

    $statement = $pdo->prepare($sql);

    return $statement->execute([
        'new_in' => $newIn,
        'new_out' => $newOut,
        'record_id' => $recordId
    ]);
}