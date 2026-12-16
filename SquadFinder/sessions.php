<?php
require_once __DIR__ . '/functions.php'; require_once __DIR__ . '/db_connect.php';
$gameFilter = trim($_GET['game'] ?? '');
if ($gameFilter !== '') {
    $stmt = $conn->prepare('SELECT s.id, s.title, s.game, s.platform, s.skill, s.details, s.created_at, u.username AS host, (SELECT COUNT(*) FROM session_members sm WHERE sm.session_id=s.id) AS member_count, EXISTS(SELECT 1 FROM session_members mine WHERE mine.session_id=s.id AND mine.user_id=?) AS joined FROM sessions s JOIN users u ON u.id=s.host_user_id WHERE s.game=? ORDER BY s.created_at DESC');
    $uid = is_logged_in() ? (int)$_SESSION['user_id'] : 0; $stmt->bind_param('is', $uid, $gameFilter); $stmt->execute(); $result = $stmt->get_result();
} else {
    $stmt = $conn->prepare('SELECT s.id, s.title, s.game, s.platform, s.skill, s.details, s.created_at, u.username AS host, (SELECT COUNT(*) FROM session_members sm WHERE sm.session_id=s.id) AS member_count, EXISTS(SELECT 1 FROM session_members mine WHERE mine.session_id=s.id AND mine.user_id=?) AS joined FROM sessions s JOIN users u ON u.id=s.host_user_id ORDER BY s.created_at DESC');
    $uid = is_logged_in() ? (int)$_SESSION['user_id'] : 0; $stmt->bind_param('i', $uid); $stmt->execute(); $result = $stmt->get_result();
}
$games = $conn->query('SELECT title FROM games ORDER BY title');
$pageTitle = 'Gaming Sessions'; require __DIR__ . '/header.php';
?>
<main class="page"><div class="page-heading"><h1>Gaming Sessions</h1><p>Find a squad, or create a session and let others join you.</p></div>
<?php if (is_logged_in()): ?>
<form class="form-card session-form" method="post" action="create_session.php"><h2>Create a Session</h2><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="form-grid"><label>Session Name<input type="text" name="title" maxlength="100" placeholder="e.g. Casual ranked grind" required></label>
<label>Game<select name="game" required><?php if ($games): while ($g = $games->fetch_assoc()): ?><option value="<?= e($g['title']) ?>" <?= ($gameFilter === $g['title']) ? 'selected' : '' ?>><?= e($g['title']) ?></option><?php endwhile; endif; ?></select></label>
<label>Platform<select name="platform"><option>PC</option><option>PlayStation</option><option>Xbox</option><option>Switch</option></select></label>
<label>Skill Level<select name="skill"><option>Any</option><option>Beginner</option><option>Intermediate</option><option>Advanced</option></select></label></div>
<label>Session Details<textarea name="details" maxlength="1000" rows="3" placeholder="Tell players what you're planning..."></textarea></label>
<button class="btn" type="submit">Create Session</button></form>
<?php else: ?><div class="notice">Want to host or join a squad? <a href="login.php">Log in</a> or <a href="register.php">create an account</a>.</div><?php endif; ?>
<div class="sessions-heading"><h2><?= $gameFilter ? 'Sessions for ' . e($gameFilter) : 'Available Sessions' ?></h2><?php if ($gameFilter): ?><a href="sessions.php">Clear filter</a><?php endif; ?></div>
<div class="feature-container session-list">
<?php if ($result && $result->num_rows): while ($s = $result->fetch_assoc()): ?>
<article class="feature-card session-card"><div class="session-top"><span class="game-tag"><?= e($s['game']) ?></span><span class="skill-tag"><?= e($s['skill']) ?></span></div><h3><?= e($s['title']) ?></h3><p><strong>Platform:</strong> <?= e($s['platform']) ?></p><p><strong>Host:</strong> <?= e($s['host']) ?></p><?php if ($s['details']): ?><p class="session-details"><?= nl2br(e($s['details'])) ?></p><?php endif; ?><p class="muted small"><?= (int)$s['member_count'] ?> player(s) joined · <?= e(date('j M Y, H:i', strtotime($s['created_at']))) ?></p>
<?php if (is_logged_in()): ?><?php if ((int)$s['joined']): ?><form method="post" action="leave_session.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="session_id" value="<?= (int)$s['id'] ?>"><button class="btn btn-secondary" type="submit">Leave Session</button></form><?php else: ?><form method="post" action="join_session.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="session_id" value="<?= (int)$s['id'] ?>"><button class="btn" type="submit">Join Session</button></form><?php endif; ?><?php endif; ?></article>
<?php endwhile; else: ?><div class="empty-state"><h2>No sessions found</h2><p>Be the first to create a session for this game.</p></div><?php endif; ?>
</div></main>
<?php $stmt->close(); require __DIR__ . '/footer.php'; ?>
