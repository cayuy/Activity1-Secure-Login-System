<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $errors[] = 'Enter a username, valid email, and password with at least 8 characters.';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username,email,password,role) VALUES (?,?,?,'student')");
            $stmt->bind_param('sss', $username, $email, $hash);
            $stmt->execute();
            flash('Registration successful. You can now log in.');
            header('Location: ' . BASE_URL . '/login.php'); exit;
        } catch (mysqli_sql_exception $ex) { $errors[] = 'Username or email is already registered.'; }
    }
}
$pageTitle = 'Register'; require __DIR__ . '/includes/header.php';
?>
<section class="card narrow"><h1>Create account</h1>
<?php foreach ($errors as $error): ?><p class="error"><?= e($error) ?></p><?php endforeach; ?>
<form method="post" class="stack">
<label>Username<input name="username" maxlength="50" required></label>
<label>Email<input type="email" name="email" required></label>
<label>Password (minimum 8 characters)<input type="password" name="password" minlength="8" required></label>
<button type="submit">Register</button></form>
<p>Already registered? <a href="<?= BASE_URL ?>/login.php">Log in</a></p></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
