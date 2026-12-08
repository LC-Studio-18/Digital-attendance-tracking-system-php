<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../backend/config/config.php';
require_once __DIR__ . '/../../../backend/includes/session.php';
require_once __DIR__ . '/../../../backend/includes/functions.php';
require_once __DIR__ . '/../../../backend/config/database.php';

sendNoCacheHeaders();
requireLogin();

$staffId = (int) $_SESSION['staff_id'];
$profileName = trim((string) ($_SESSION['name'] ?? $_SESSION['staff_name'] ?? ''));
$profileParts = preg_split('/\s+/', $profileName) ?: [];
$profileInitials = strtoupper(
    substr($profileParts[0] ?? '', 0, 1)
    . substr($profileParts[count($profileParts) - 1] ?? '', 0, 1)
);
$navigationConfig = [
    'role' => $_SESSION['role'],
    'active' => 'attendance',
    'profile' => [
        'initials' => $profileInitials,
        'name' => $profileName,
        'access_label' => ucfirst((string) $_SESSION['role']) . ' Access',
        'user_role' => ucfirst((string) $_SESSION['role']),
        'organisation' => 'Life Choices Lansdowne',
        'status' => 'Live',
    ],
    'links' => [
        'dashboard' => 'pages/staff/dashboard.php',
        'clock_in' => 'pages/clock-in.php',
        'clock_out' => 'pages/clock-out.php',
        'attendance' => 'pages/staff/attendance-log.php',
        'logout' => 'logout.php',
    ],
];

$attendanceRows = [];
$loadError = false;

try {
    $statement = getDatabaseConnection(true)->prepare(
        'SELECT
            record_id,
            clock_in,
            clock_out,
            duration_seconds
         FROM attendance
         WHERE staff_id = :staff_id
         ORDER BY clock_in DESC, record_id DESC
         LIMIT 100'
    );
    $statement->execute([':staff_id' => $staffId]);
    $attendanceRows = $statement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    error_log('Staff attendance log retrieval failed: ' . $exception->getMessage());
    http_response_code(500);
    $loadError = true;
}

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$formatTimestamp = static function ($value): string {
    return $value === null
        ? '—'
        : date('d M Y, H:i', strtotime((string) $value));
};
$formatDuration = static function (array $record): string {
    if ($record['clock_out'] === null) {
        return 'In progress';
    }

    $seconds = $record['duration_seconds'] !== null
        ? (int) $record['duration_seconds']
        : max(0, strtotime((string) $record['clock_out']) - strtotime((string) $record['clock_in']));
    $hours = intdiv($seconds, 3600);
    $minutes = intdiv($seconds % 3600, 60);

    return sprintf('%dh %02dm', $hours, $minutes);
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="../../">
    <title>My Attendance Log - LC Attends</title>
    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/layout.css">
    <link rel="stylesheet" href="assets/css/component.css">
    <link rel="stylesheet" href="assets/css/navigation.css">
    <link rel="stylesheet" href="assets/css/pages/attendance-log.css">
</head>
<body>
    <?php include __DIR__ . '/../../includes/header.php'; ?>
    <?php include __DIR__ . '/../../includes/navigation.php'; ?>

    <main class="page-content attendance-log">
        <section class="attendance-log__heading" aria-labelledby="attendance-log-title">
            <h1 id="attendance-log-title">My Attendance Log</h1>
            <p>Review your recent clock-in and clock-out records.</p>
        </section>

        <section class="attendance-log__content" aria-label="Your attendance records">
            <?php if ($loadError): ?>
                <p class="attendance-log__error" role="alert">
                    Unable to load your attendance records right now.
                </p>
            <?php elseif ($attendanceRows === []): ?>
                <p class="attendance-log__empty">No attendance records were found.</p>
            <?php else: ?>
                <div class="attendance-log__table-wrap">
                    <table class="attendance-log__table">
                        <thead>
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Clock In</th>
                                <th scope="col">Clock Out</th>
                                <th scope="col">Duration</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendanceRows as $record): ?>
                                <?php $clockedOut = $record['clock_out'] !== null; ?>
                                <tr>
                                    <td><?php echo $escape(date('d M Y', strtotime((string) $record['clock_in']))); ?></td>
                                    <td><?php echo $escape($formatTimestamp($record['clock_in'])); ?></td>
                                    <td><?php echo $escape($formatTimestamp($record['clock_out'])); ?></td>
                                    <td><?php echo $escape($formatDuration($record)); ?></td>
                                    <td><?php echo $clockedOut ? 'Complete' : 'In progress'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php include __DIR__ . '/../../includes/footer.php'; ?>
    <script src="assets/js/pages/navigation.js"></script>
</body>
</html>
