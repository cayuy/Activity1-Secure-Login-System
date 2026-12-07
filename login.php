<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
if (!empty($_SESSION['user_id'])) { header('Location: ' . BASE_URL . '/dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $stmt = $conn->prepare('SELECT id, username, password, role FROM users WHERE username = ?');
    $stmt->bind_param('s', $username); $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: ' . BASE_URL . '/dashboard.php'); exit;
    }
    $error = 'Incorrect username or password.';
}
$pageTitle = 'Log in'; require __DIR__ . '/includes/header.php';
?>
<section class="card narrow"><h1>Log in</h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="stack">
<label>Username<input name="username" required></label>
<label>Password<input type="password" name="password" required></label>
<button type="submit">Log in</button></form>
<p>No account? <a href="<?= BASE_URL ?>/register.php">Register here</a></p></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
