<?php

declare(strict_types=1);

/**
 * Insert an attendance correction into the audit_logs table.
 *
 * The database generates id and modified_at automatically.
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
            attendance_id,
            admin_id,
            old_clock_in,
            old_clock_out,
            new_clock_in,
            new_clock_out,
            reason_modified
        ) VALUES (
            :attendance_id,
            :admin_id,
            :old_clock_in,
            :old_clock_out,
            :new_clock_in,
            :new_clock_out,
            :reason_modified
        )
    ";

    try {
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            ':attendance_id'  => $recordId,
            ':admin_id'       => $changedBy,
            ':old_clock_in'   => $oldClockIn,
            ':old_clock_out'  => $oldClockOut,
            ':new_clock_in'   => $newClockIn,
            ':new_clock_out'  => $newClockOut,
            ':reason_modified' => $reason
        ]);
    } catch (PDOException $e) {
        error_log('Audit log insert failed: ' . $e->getMessage());
        return false;
    }
}
