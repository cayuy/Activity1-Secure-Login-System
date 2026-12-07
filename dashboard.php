<?php
declare(strict_types=1);
require __DIR__ . '/auth.php'; require_login();
$pageTitle = 'Dashboard'; require __DIR__ . '/includes/header.php';
?>
<section class="card"><h1>Welcome, <?= e($_SESSION['username'] ?? '') ?>!</h1>
<p>Your account role is <strong><?= e($_SESSION['role'] ?? '') ?></strong>.</p>
<p>Use the navigation links above to open the pages allowed for your role.</p></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
