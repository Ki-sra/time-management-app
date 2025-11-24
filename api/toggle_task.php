<?php
// Toggle task status (pending <-> completed) via simple GET request.
// In production use POST and add CSRF protection.
session_start();
require_once __DIR__ . '/../db.php';
if (!isset($_SESSION['user_id'])) { http_response_code(403); echo 'Unauthorized'; exit; }
$uid = $_SESSION['user_id'];
if (!isset($_GET['id'])) { http_response_code(400); echo 'Missing id'; exit; }
$id = intval($_GET['id']);
$db = getDB();
$stmt = $db->prepare('SELECT status FROM tasks WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $uid]);
$t = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$t) { http_response_code(404); echo 'Not found'; exit; }
$new = $t['status'] == 1 ? 0 : 1;
$stmt = $db->prepare('UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?');
$stmt->execute([$new, $id, $uid]);
header('Location: ../tasks.php');
exit;
?>