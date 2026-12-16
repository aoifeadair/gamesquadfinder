<?php
require_once __DIR__ . '/functions.php'; require_once __DIR__ . '/db_connect.php'; require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: sessions.php'); exit; }
verify_csrf(); $sessionId = filter_input(INPUT_POST, 'session_id', FILTER_VALIDATE_INT);
if (!$sessionId || $sessionId < 1) { set_flash('Invalid session.', 'error'); header('Location: sessions.php'); exit; }
$userId = (int)$_SESSION['user_id'];
$check = $conn->prepare('SELECT id FROM sessions WHERE id=?'); $check->bind_param('i', $sessionId); $check->execute(); $check->store_result();
if ($check->num_rows === 0) { $check->close(); set_flash('That session no longer exists.', 'error'); header('Location: sessions.php'); exit; } $check->close();
$stmt = $conn->prepare('INSERT IGNORE INTO session_members (session_id, user_id) VALUES (?, ?)'); $stmt->bind_param('ii', $sessionId, $userId);
if ($stmt->execute()) set_flash($stmt->affected_rows ? 'You joined the session!' : 'You have already joined this session.', 'success'); else set_flash('Could not join this session.', 'error');
$stmt->close(); header('Location: sessions.php'); exit;
