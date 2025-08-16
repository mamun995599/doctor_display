<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $end_time = $_POST['end_time'];

    $stmt = $pdo->prepare("UPDATE doctors SET end_time = ? WHERE id = ?");
    $stmt->execute([$end_time, $id]);

    echo json_encode(['success' => true]);
}
?>