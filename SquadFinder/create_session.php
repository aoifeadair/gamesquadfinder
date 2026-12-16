<?php
require_once __DIR__ . '/functions.php'; require_once __DIR__ . '/db_connect.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: sessions.php'); exit; }
verify_csrf();
$title = trim($_POST['title'] ?? ''); $game = trim($_POST['game'] ?? '');
$platform = $_POST['platform'] ?? ''; $skill = $_POST['skill'] ?? ''; $details = trim($_POST['details'] ?? '');
$platforms = ['PC','PlayStation','Xbox','Switch']; $skills = ['Beginner','Intermediate','Advanced','Any'];
if ($title === '' || strlen($title) > 100 || $game === '' || strlen($game) > 80 || !in_array($platform, $platforms, true) || !in_array($skill, $skills, true) || strlen($details) > 1000) {
    set_flash('Please check the session details and try again.', 'error'); header('Location: sessions.php'); exit;
}
$userId = (int)$_SESSION['user_id'];
$stmt = $conn->prepare('INSERT INTO sessions (title, game, platform, skill, details, host_user_id) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->bind_param('sssssi', $title, $game, $platform, $skill, $details, $userId);
if ($stmt->execute()) {
    $newSessionId = $stmt->insert_id;
    $stmt->close();
    // The host is automatically counted as a participant in their own session.
    $member = $conn->prepare('INSERT INTO session_members (session_id, user_id) VALUES (?, ?)');
    $member->bind_param('ii', $newSessionId, $userId);
    $member->execute();
    $member->close();
    set_flash('Your gaming session has been created!', 'success');
} else {
    error_log('SquadFinder create session error: ' . $stmt->error);
    set_flash('Could not create the session. Please try again.', 'error');
    $stmt->close();
}
header('Location: sessions.php'); exit;
