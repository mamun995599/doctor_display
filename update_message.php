<?php
require_once 'db.php';

$id = (int)$_POST['id'];
$new_msg = trim($_POST['message']);

$stmt = $pdo->prepare("SELECT status_message FROM doctors WHERE id = ?");
$stmt->execute([$id]);
$old_msg = $stmt->fetchColumn() ?? '';

$stmt = $pdo->prepare("UPDATE doctors SET last_status_message = ?, status_message = ? WHERE id = ?");
$ok = $stmt->execute([$old_msg, $new_msg, $id]);

echo json_encode(['success' => $ok]);
?>