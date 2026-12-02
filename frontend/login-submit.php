<?php
require_once __DIR__ . '/../backend/includes/session.php';

startSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('/login.php');
}

$backendHandler = __DIR__ . '/../backend/api/auth/login.php';
$backendHandler = __DIR__ . '/../backend/api/auth/login.php';

if (!file_exists($backendHandler)) {
  $_SESSION['login_error'] = 'The login service is temporarily unavailable.';
  $_SESSION['old_email'] = trim((string)($_POST['email'] ?? ''));
  header('Location: ./login.php');
  exit;
}

require_once $backendHandler;

?>
<?php if (isset($_GET['reset']) && $_GET['reset'] === 'success'): ?>
  <div class="auth-alert auth-alert--success" role="status">
    Your password has been updated. You can now sign in with your new password.
  </div>
<?php endif; ?>
