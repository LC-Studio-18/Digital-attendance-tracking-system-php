<?php

declare(strict_types=1);

final class AttendanceModel
{
    public function __construct(private PDO $pdo)
    {
    }

<<<<<<<<< Temporary merge branch 1
<<<<<<<<< Temporary merge branch 1
    /** Opens a session. The unique index makes concurrent duplicates impossible. */
    public function clockIn(int $userId): array
    {
        $this->assertUserId($userId);

        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO attendance (user_id, clock_in_time) VALUES (:user_id, NOW())'
            );
            $stmt->execute(['user_id' => $userId]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062 && str_contains($e->getMessage(), self::OPEN_SESSION_INDEX)) {
                throw new AttendanceConflictException(
                    'ALREADY_CLOCKED_IN',
                    'You already have an active clock-in session.'
                );
            }
            throw $e;
        }

        return $this->findById((int) $this->pdo->lastInsertId());
    }

    /** Closes the open session. The row lock serializes concurrent clock-outs. */
    public function clockOut(int $userId): array
    {
        $this->assertUserId($userId);

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                'SELECT id FROM attendance
                 WHERE user_id = :user_id AND clock_out_time IS NULL
                 FOR UPDATE'
            );
            $stmt->execute(['user_id' => $userId]);
            $id = $stmt->fetchColumn();

            if ($id === false) {
                throw new AttendanceConflictException(
                    'NOT_CLOCKED_IN',
                    'There is no active clock-in session to clock out of.'
                );
            }

            $update = $this->pdo->prepare(
                'UPDATE attendance SET clock_out_time = NOW()
                 WHERE id = :id AND clock_out_time IS NULL'
            );
            $update->execute(['id' => $id]);

            if ($update->rowCount() !== 1) {
                throw new AttendanceConflictException(
                    'NOT_CLOCKED_IN',
                    'There is no active clock-in session to clock out of.'
                );
            }

            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }

        return $this->findById((int) $id);
    }

    private function findById(int $id): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, clock_in_time, clock_out_time FROM attendance WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    private function assertUserId(int $userId): void
    {
        if ($userId <= 0) {
            throw new InvalidArgumentException('Invalid user id.');
        }
=========
=========
     /**
     * Records a new clock-in for an employee.
     *
     * Returns the new attendance record.
     * Returns null if the employee already has an active clock-in,
     * including when a simultaneous request wins the race.
     */
    public function clockIn(int $staffId, ?DateTimeImmutable $now = null): ?array
    {
        $now ??= new DateTimeImmutable('now', new DateTimeZone('Africa/Johannesburg'));
        // Fast path: does this employee already have an open attendance record?
        $stmt = $this->pdo->prepare(
            'SELECT record_id
             FROM attendance
             WHERE staff_id = :staff_id
             AND clock_out IS NULL
             LIMIT 1'
        );
        $stmt->execute(['staff_id' => $staffId]);

        if ($stmt->fetch()) {
            return null;
        }

        $clockIn = $now->format('Y-m-d H:i:s');

        try {
            $insert = $this->pdo->prepare(
                'INSERT INTO attendance (staff_id, clock_in)
                 VALUES (:staff_id, :clock_in)'
            );
            $insert->execute([
                'staff_id' => $staffId,
                'clock_in' => $clockIn,
            ]);
        } catch (PDOException $e) {
            // 1062: the one-open-session index rejected a simultaneous clock-in.
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                return null;   // same meaning as "already clocked in"
            }
            throw $e;
        }

        return [
            'record_id' => (int) $this->pdo->lastInsertId(),
            'staff_id'  => $staffId,
            'clock_in'  => $clockIn,
            'clock_out' => null,
        ];
    }



/**
 * Retrieves the employee's current active attendance record.
 *
 * Returns the active record if the employee is clocked in.
 * Returns null if the employee has no active clock-in.
 */

/* This method returns the newest active record.
 * Duplicate prevention is related to team ticket S2-10
 * and should be coordinated with that work.
*/

public function getActiveSession(int $staffId): ?array
{
    // Find an attendance record that has not been closed.
    $stmt = $this->pdo->prepare(
        'SELECT record_id, staff_id, clock_in, clock_out
         FROM attendance
         WHERE staff_id = :staff_id
         AND clock_out IS NULL
         ORDER BY clock_in DESC
         LIMIT 1'
    );

    $stmt->execute(['staff_id' => $staffId]);

    $active = $stmt->fetch();

    // No active attendance record was found.
    if (!$active) {
        return null;
    }

    // Return the employee's current attendance details.
    return [
        'record_id' => (int) $active['record_id'],
        'staff_id'  => (int) $active['staff_id'],
        'clock_in'  => $active['clock_in'],
        'clock_out' => $active['clock_out'],
    ];
}
   

>>>>>>>>> Temporary merge branch 2
    /**
     * Closes the user's active clock-in session: sets clock_out, duration_seconds
     * and the request token that closed it.
     * Returns the closed record, or null if there is no active session.
     */
    public function clockOut(int $staffId, DateTimeImmutable $now, string $requestToken): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT record_id, clock_in
             FROM attendance
             WHERE staff_id = :staff_id AND clock_out IS NULL
             ORDER BY clock_in DESC
             LIMIT 1'
        );
        $stmt->execute(['staff_id' => $staffId]);
        $active = $stmt->fetch();

        if (!$active) {
            return null;
        }

        $clockOut = $now->format('Y-m-d H:i:s');
        $clockIn = new DateTimeImmutable($active['clock_in'], $now->getTimezone());
        $duration = max(0, $now->getTimestamp() - $clockIn->getTimestamp());

        $update = $this->pdo->prepare(
            'UPDATE attendance
             SET clock_out = :clock_out, duration_seconds = :duration, clock_out_request_token = :token
             WHERE record_id = :record_id AND clock_out IS NULL'
        );
        $update->execute([
            'clock_out' => $clockOut,
            'duration'  => $duration,
            'token'     => $requestToken,
            'record_id' => $active['record_id'],
        ]);

        // Another request closed this session between our SELECT and UPDATE.
        if ($update->rowCount() === 0) {
            return null;
        }

        return [
            'record_id'        => (int) $active['record_id'],
            'clock_in'         => $active['clock_in'],
            'clock_out'        => $clockOut,
            'duration_seconds' => $duration,
        ];
    }
}