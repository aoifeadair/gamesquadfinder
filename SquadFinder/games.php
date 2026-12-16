<?php
require_once __DIR__ . '/functions.php'; require_once __DIR__ . '/db_connect.php';
$result = $conn->query('SELECT id, title, genre FROM games ORDER BY title');
$pageTitle = 'Browse Games'; require __DIR__ . '/header.php';
?>
<main class="page"><div class="page-heading"><h1>Browse Games</h1><p>Choose your game and find players ready to team up.</p></div>
<div class="feature-container">
<?php if ($result && $result->num_rows): while ($game = $result->fetch_assoc()): ?>
    <article class="feature-card game-card"><span class="game-tag"><?= e($game['genre']) ?></span><h3><?= e($game['title']) ?></h3><a class="btn" href="sessions.php?game=<?= urlencode($game['title']) ?>">Find Sessions</a></article>
<?php endwhile; else: ?><div class="empty-state"><h2>No games available</h2><p>Import setup.sql to add the starter game list.</p></div><?php endif; ?>
</div></main>
<?php require __DIR__ . '/footer.php'; ?>
