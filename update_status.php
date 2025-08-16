<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $status = (int)$_POST['status'];

    if ($status === 1) {
        $stmt = $pdo->prepare("UPDATE doctors SET online_status = 1, start_time = NOW() WHERE id = ?");
        $stmt->execute([$id]);
    } else {
        $stmt = $pdo->prepare("UPDATE doctors SET online_status = 0, start_time = NULL, end_time = NULL WHERE id = ?");
        $stmt->execute([$id]);
    }

    echo json_encode(['success' => true]);
}
?>