<?php
require_once 'db.php';

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT start_time FROM doctors WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();

echo json_encode([
    'success' => true,
    'start_time' => $row['start_time'] ?? null
]);
?>