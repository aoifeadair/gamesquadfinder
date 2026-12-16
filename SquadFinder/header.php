<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'SquadFinder';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | SquadFinder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <nav class="navbar">
        <a class="logo" href="index.php">SquadFinder</a>
        <button class="nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">☰</button>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="games.php">Games</a></li>
            <li><a href="sessions.php">Sessions</a></li>
            <?php if (is_logged_in()): ?>
                <li class="nav-user">Hi, <?= e($_SESSION['username']) ?></li>
                <li><form method="post" action="logout.php" class="nav-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="nav-logout" type="submit">Logout</button></form></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php" class="nav-register">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<?php if ($flash): ?>
    <div class="flash <?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>
