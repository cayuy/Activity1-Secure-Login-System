<?php
require_once __DIR__ . '/includes/init.php';
header('Location: ' . BASE_URL . (empty($_SESSION['user_id']) ? '/login.php' : '/dashboard.php'));
exit;
