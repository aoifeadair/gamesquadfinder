<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db_connect.php';
if (is_logged_in()) { header('Location: sessions.php'); exit; }
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $game = trim($_POST['favorite_game'] ?? '');
    $platform = $_POST['platform'] ?? 'PC';
    $allowedPlatforms = ['PC', 'PlayStation', 'Xbox', 'Switch'];
    if (strlen($username) < 3 || strlen($username) > 30 || !preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $message = 'Username must be 3–30 characters and contain only letters, numbers or underscores.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $message = 'Password must be at least 8 characters.';
    } elseif (!in_array($platform, $allowedPlatforms, true)) {
        $message = 'Please choose a valid platform.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (username, email, password_hash, favorite_game, platform) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $username, $email, $hash, $game, $platform);
        if ($stmt->execute()) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['username'] = $username;
            set_flash('Your account is ready. Welcome to SquadFinder!', 'success');
            header('Location: sessions.php'); exit;
        } else {
            $message = ($stmt->errno === 1062) ? 'That username or email is already registered.' : 'Registration could not be completed. Please try again.';
            error_log('SquadFinder registration error: ' . $stmt->error);
        }
        $stmt->close();
    }
}
$pageTitle = 'Create Account'; require __DIR__ . '/header.php';
?>
<main class="page narrow"><form class="form-card" method="post" action="register.php">
    <h1>Create your account</h1><p class="muted">Join players looking for their next squad.</p>
    <?php if ($message): ?><p class="form-error"><?= e($message) ?></p><?php endif; ?>
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Username<input type="text" name="username" minlength="3" maxlength="30" pattern="[A-Za-z0-9_]+" value="<?= e($_POST['username'] ?? '') ?>" autocomplete="username" required></label>
    <label>Email<input type="email" name="email" maxlength="254" value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email" required></label>
    <label>Password<input type="password" name="password" minlength="8" autocomplete="new-password" required><small>At least 8 characters.</small></label>
    <label>Favourite Game<input type="text" name="favorite_game" maxlength="80" value="<?= e($_POST['favorite_game'] ?? '') ?>" placeholder="e.g. Valorant"></label>
    <label>Platform<select name="platform"><?php foreach (['PC','PlayStation','Xbox','Switch'] as $p): ?><option value="<?= e($p) ?>" <?= (($_POST['platform'] ?? 'PC') === $p) ? 'selected' : '' ?>><?= e($p) ?></option><?php endforeach; ?></select></label>
    <button class="btn full" type="submit">Create Account</button><p class="form-bottom">Already registered? <a href="login.php">Log in</a></p>
</form></main>
<?php require __DIR__ . '/footer.php'; ?>
