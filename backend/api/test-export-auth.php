<?php

session_start();

// Simulate an admin login.
$_SESSION['staff_id'] = 1;
$_SESSION['role'] = 'staff';

header('Location: export-attendance-csv.php');
exit;