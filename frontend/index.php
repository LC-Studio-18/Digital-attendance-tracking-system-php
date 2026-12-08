<?php

declare(strict_types=1);

require_once __DIR__ . '/../backend/config/config.php';
require_once __DIR__ . '/../backend/includes/session.php';
require_once __DIR__ . '/../backend/includes/functions.php';
require __DIR__ . '/partials/status-badge.php';

requireLogin();

$navigationConfig = [
  'role' => $_SESSION['role'],
  'active' => 'dashboard',
  'links' => $_SESSION['role'] === 'admin'
    ? [
      'attendance' => 'pages/admin/attendance-log.php',
      'staff' => 'pages/admin/staff-directory.php',
    ]
    : [
      'dashboard' => 'pages/staff/dashboard.php',
      'attendance' => 'pages/staff/attendance-log.php',
    ],
];

$roleLabel = htmlspecialchars(ucfirst($_SESSION['role']), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Clock screen | LC Attends</title>
  <link rel="icon" type="image/png" href="assets/images/lc-favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap">
  <link rel="stylesheet" href="assets/css/variables.css">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/layout.css">
  <link rel="stylesheet" href="assets/css/component.css">
  <link rel="stylesheet" href="assets/css/status-card.css">
  <link rel="stylesheet" href="assets/css/status-badge.css">
  <script src="assets/js/status-api.js" defer></script>
  <script src="assets/js/status-states.js" defer></script>
  <script src="assets/js/status-badge.js" defer></script>
</head>
<body class="attends">
  <?php include __DIR__ . '/includes/header.php'; ?>
  <?php include __DIR__ . '/includes/navigation.php'; ?>

  <main class="page-content attends__main">
    <h1>Clock in / out</h1>
    <p>Signed in as <?php echo $roleLabel; ?>.</p>

    <div class="status-card">
      <?php render_status_badge(['show_detail' => true]); ?>
    </div>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script src="assets/js/pages/navigation.js"></script>
</body>
</html>
