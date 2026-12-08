<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../backend/config/config.php';
require_once __DIR__ . '/../../../backend/includes/session.php';
require_once __DIR__ . '/../../../backend/includes/functions.php';
require_once __DIR__ . '/../../../backend/config/database.php';

sendNoCacheHeaders();
requireAdmin();

$navigationConfig = [
    'role' => $_SESSION['role'],
    'active' => 'attendance',
    'links' => [
        'dashboard' => 'index.php',
        'attendance' => 'pages/admin/attendance-log.php',
        'staff' => 'pages/admin/staff-directory.php',
        'logout' => 'logout.php',
    ],
];

$attendanceRows = [];
$loadError = false;

try {
    $pdo = getDatabaseConnection(true);
    $statement = $pdo->prepare(
        'SELECT
            staff.employee_number,
            staff.first_name,
            staff.last_name,
            attendance.clock_in,
            attendance.clock_out
        FROM attendance
        INNER JOIN staff ON staff.staff_id = attendance.staff_id
        ORDER BY attendance.clock_in DESC
        LIMIT 100'
    );
    $statement->execute();
    $attendanceRows = $statement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    error_log('Attendance log retrieval failed: ' . $exception->getMessage());
    http_response_code(500);
    $loadError = true;
}

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$formatTimestamp = static function ($value): string {
    return date('d M Y, H:i', strtotime((string) $value));
};

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Log - LC Attends</title>
    <base href="../../">
    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/layout.css?v=<?php echo filemtime(__DIR__ . '/../../assets/css/layout.css'); ?>">
    <link rel="stylesheet" href="assets/css/component.css">
    <link rel="stylesheet" href="assets/css/pages/attendance-log.css">
</head>

<body>
    <?php include __DIR__ . '/../../includes/header.php'; ?>
    <?php include __DIR__ . '/../../includes/navigation.php'; ?>

    <main class="page-content attendance-log">
        <section class="attendance-log__heading" aria-labelledby="attendance-log-title">
            <h1 id="attendance-log-title">Attendance Log</h1>
            <p>Review the latest staff clock-in and clock-out records.</p>
        </section>

        <section class="attendance-log__content" aria-label="Attendance records">
            <?php if ($loadError): ?>
                <p class="attendance-log__error" role="alert">
                    Unable to load attendance records right now.
                </p>
            <?php elseif ($attendanceRows === []): ?>
                <p class="attendance-log__empty">No attendance records were found.</p>
            <?php else: ?>
                <div class="attendance-log__table-wrap">
                    <table class="attendance-log__table">
                        <thead>
                            <tr>
                                <th scope="col">Employee ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Clock In</th>
                                <th scope="col">Clock Out</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendanceRows as $record): ?>
                                <?php $clockedOut = $record['clock_out'] !== null; ?>
                                <tr>
                                    <td><?php echo $escape($record['employee_number']); ?></td>
                                    <td><?php echo $escape($record['first_name'] . ' ' . $record['last_name']); ?></td>
                                    <td><?php echo $escape($formatTimestamp($record['clock_in'])); ?></td>
                                    <td>
                                        <?php echo $clockedOut ? $escape($formatTimestamp($record['clock_out'])) : '-'; ?>
                                    </td>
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
