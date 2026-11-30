<?php

declare(strict_types=1);

/**
 * Thrown by older callers that expect a structured conflict. The current
 * controllers use a null return value instead, but the class is kept for
 * backwards compatibility with tests imported from other branches.
 */
final class AttendanceConflictException extends RuntimeException
{
    public function __construct(public readonly string $errorCode, string $message)
    {
        parent::__construct($message);
    }
}

/**
 * Attendance records use the shared schema:
 *   attendance(record_id, staff_id, clock_in, clock_out, created_at, updated_at)
 *
 * All times are SAST. The server owns the timestamp; clients never send one.
 */
final class AttendanceModel
{
    private const TIMEZONE = 'Africa/Johannesburg';

    public function __construct(private PDO $pdo)
    {
    }

    /** Open a shift. Returns null when this staff member is already clocked in. */
    public function clockIn(int $staffId, ?DateTimeImmutable $now = null): ?array
    {
        $this->assertStaffId($staffId);
        $timestamp = $this->timestamp($now);

        $this->pdo->beginTransaction();
        try {
            $open = $this->pdo->prepare(
                'SELECT record_id FROM attendance
                 WHERE staff_id = :staff_id AND clock_out IS NULL
                 ORDER BY clock_in DESC LIMIT 1
                 FOR UPDATE'
            );
            $open->execute([':staff_id' => $staffId]);
            if ($open->fetchColumn() !== false) {
                $this->pdo->rollBack();
                return null;
            }

            $insert = $this->pdo->prepare(
                'INSERT INTO attendance (staff_id, clock_in) VALUES (:staff_id, :clock_in)'
            );
            $insert->execute([
                ':staff_id' => $staffId,
                ':clock_in' => $timestamp,
            ]);
            $id = (int) $this->pdo->lastInsertId();
            $this->pdo->commit();

            return $this->findById($id);
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    /** Close the open shift. Returns null when there is nothing to close. */
    public function clockOut(int $staffId, ?DateTimeImmutable $now = null): ?array
    {
        $this->assertStaffId($staffId);
        $timestamp = $this->timestamp($now);

        $this->pdo->beginTransaction();
        try {
            $select = $this->pdo->prepare(
                'SELECT record_id FROM attendance
                 WHERE staff_id = :staff_id AND clock_out IS NULL
                 ORDER BY clock_in DESC LIMIT 1
                 FOR UPDATE'
            );
            $select->execute([':staff_id' => $staffId]);
            $id = $select->fetchColumn();

            if ($id === false) {
                $this->pdo->rollBack();
                return null;
            }

            $update = $this->pdo->prepare(
                'UPDATE attendance SET clock_out = :clock_out
                 WHERE record_id = :record_id AND clock_out IS NULL'
            );
            $update->execute([
                ':clock_out' => $timestamp,
                ':record_id' => (int) $id,
            ]);
            $this->pdo->commit();

            return $this->findById((int) $id);
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    /** Return the current open shift, or null when the staff member is out. */
    public function getActiveSession(int $staffId): ?array
    {
        $this->assertStaffId($staffId);

        $stmt = $this->pdo->prepare(
            'SELECT record_id, staff_id, clock_in, clock_out
             FROM attendance
             WHERE staff_id = :staff_id AND clock_out IS NULL
             ORDER BY clock_in DESC LIMIT 1'
        );
        $stmt->execute([':staff_id' => $staffId]);
        $record = $stmt->fetch(PDO::FETCH_ASSOC);

        return $record === false ? null : $record;
    }

    private function findById(int $recordId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT record_id, staff_id, clock_in, clock_out
             FROM attendance WHERE record_id = :record_id'
        );
        $stmt->execute([':record_id' => $recordId]);
        $record = $stmt->fetch(PDO::FETCH_ASSOC);

        return $record === false ? [] : $record;
    }

    private function timestamp(?DateTimeImmutable $now): string
    {
        $time = $now ?? new DateTimeImmutable('now', new DateTimeZone(self::TIMEZONE));
        return $time->setTimezone(new DateTimeZone(self::TIMEZONE))->format('Y-m-d H:i:s');
    }

    private function assertStaffId(int $staffId): void
    {
        if ($staffId <= 0) {
            throw new InvalidArgumentException('Invalid staff id.');
        }
    }
}
