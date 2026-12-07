<?php

declare(strict_types=1);

require_once __DIR__ . '/../backend/config/config.php';
require_once __DIR__ . '/../backend/includes/session.php';
require_once __DIR__ . '/../backend/includes/functions.php';

// Require the user to be logged in before accessing the dashboard.
requireLogin();

// The shared navigation and footer follow the role saved in the session.
$navigationConfig = [
  'role' => $_SESSION['role'],
  'active' => 'dashboard',
  'links' => $_SESSION['role'] === 'admin'
    ? [
      'attendance' => 'pages/admin/attendance-log.php',
      'staff' => 'pages/admin/staff-directory.php',
    ]
    : [],
];

$roleLabel = htmlspecialchars(ucfirst($_SESSION['role']), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - LC Attends</title>
  <link rel="stylesheet" href="assets/css/variables.css">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/layout.css?v=<?php echo filemtime(__DIR__ . '/assets/css/layout.css'); ?>">
  <link rel="stylesheet" href="assets/css/component.css">
</head>

<body>
  <?php include __DIR__ . '/includes/header.php'; ?>
  <?php include __DIR__ . '/includes/navigation.php'; ?>

  <main class="page-content">
    <h1>Dashboard</h1>
    <p>Signed in as <?php echo $roleLabel; ?>.</p>
    <p>Placeholder page. The live onsite staff dashboard will replace this content.</p>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script src="assets/js/navigation.js"></script>
</body>

</html>