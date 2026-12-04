<?php

declare(strict_types=1);

/**
 * Insert an attendance correction into the audit_logs table.
 *
 * The database generates audit_id and changed_at automatically.
 */
function insertAuditLog(
    PDO $pdo,
    int $recordId,
    int $changedBy,
    ?string $oldClockIn,
    ?string $oldClockOut,
    string $newClockIn,
    ?string $newClockOut,
    string $reason
): bool {
    $sql = "
        INSERT INTO audit_logs (
            record_id,
            changed_by,
            old_clock_in,
            old_clock_out,
            new_clock_in,
            new_clock_out,
            reason
        ) VALUES (
            :record_id,
            :changed_by,
            :old_clock_in,
            :old_clock_out,
            :new_clock_in,
            :new_clock_out,
            :reason
        )
    ";

    try {
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            ':record_id'      => $recordId,
            ':changed_by'     => $changedBy,
            ':old_clock_in'   => $oldClockIn,
            ':old_clock_out'  => $oldClockOut,
            ':new_clock_in'   => $newClockIn,
            ':new_clock_out'  => $newClockOut,
            ':reason'         => $reason
        ]);
    } catch (PDOException $e) {
        error_log('Audit log insert failed: ' . $e->getMessage());
        return false;
    }
}
