<?php
require_once __DIR__ . '/config/paths.php';
require_once 'includes/auth.php';

logoutUser();

$_SESSION['message'] = 'You have been logged out successfully.';
$_SESSION['message_type'] = 'success';

header('Location: ' . base_url('index.php'));
exit;
?>