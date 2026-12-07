<?php

declare(strict_types=1);

/**
 * Fetch and lock an attendance record during a transaction.
 */
function getOldAttendanceTimes(PDO $pdo, int $recordId): ?array
{
    $sql = "
        SELECT record_id, staff_id, clock_in, clock_out
        FROM attendance
        WHERE record_id = :record_id
        LIMIT 1
        FOR UPDATE
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':record_id' => $recordId]);

    $record = $stmt->fetch(PDO::FETCH_ASSOC);

    return $record ?: null;
}

/**
 * Update attendance times.
 * A null clock-out represents an employee who has not clocked out.
 */
function updateAttendanceTimes(
    PDO $pdo,
    int $recordId,
    string $newClockIn,
    ?string $newClockOut
): int {
    $sql = "
        UPDATE attendance
        SET clock_in = :clock_in,
            clock_out = :clock_out
        WHERE record_id = :record_id
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':clock_in' => $newClockIn,
        ':clock_out' => $newClockOut,
        ':record_id' => $recordId
    ]);

    return $stmt->rowCount();
}