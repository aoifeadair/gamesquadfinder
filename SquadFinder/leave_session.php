<?php
require_once __DIR__ . '/functions.php'; require_once __DIR__ . '/db_connect.php'; require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: sessions.php'); exit; }
verify_csrf(); $sessionId = filter_input(INPUT_POST, 'session_id', FILTER_VALIDATE_INT);
if ($sessionId) { $userId = (int)$_SESSION['user_id']; $stmt = $conn->prepare('DELETE FROM session_members WHERE session_id=? AND user_id=?'); $stmt->bind_param('ii', $sessionId, $userId); $stmt->execute(); $stmt->close(); set_flash('You left the session.'); }
header('Location: sessions.php'); exit;
