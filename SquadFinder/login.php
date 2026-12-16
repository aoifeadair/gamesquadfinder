<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db_connect.php';
if (is_logged_in()) { header('Location: sessions.php'); exit; }
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare('SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username); $stmt->execute();
    $stmt->bind_result($userId, $dbUsername, $passwordHash);
    if ($stmt->fetch() && password_verify($password, $passwordHash)) {
        $stmt->close();
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$userId;
        $_SESSION['username'] = $dbUsername;
        set_flash('You are now logged in.', 'success');
        header('Location: sessions.php'); exit;
    }
    $stmt->close();
    $message = 'Incorrect username or password.';
}
$pageTitle = 'Log In'; require __DIR__ . '/header.php';
?>
<main class="page narrow"><form class="form-card" method="post" action="login.php">
    <h1>Welcome back</h1><p class="muted">Log in to find or create your next squad.</p>
    <?php if ($message): ?><p class="form-error"><?= e($message) ?></p><?php endif; ?>
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Username<input type="text" name="username" maxlength="30" value="<?= e($_POST['username'] ?? '') ?>" autocomplete="username" required></label>
    <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
    <button class="btn full" type="submit">Log In</button><p class="form-bottom">New to SquadFinder? <a href="register.php">Create an account</a></p>
</form></main>
<?php require __DIR__ . '/footer.php'; ?>
