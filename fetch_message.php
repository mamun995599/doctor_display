<?php
$conn = new mysqli("localhost", "root", "", "hospital");
$id = intval($_GET['id']);
$res = $conn->query("SELECT status_message FROM doctors WHERE id=$id");
$msg = $res->fetch_assoc()['status_message'] ?? '';
echo json_encode(['message' => $msg]);
$conn->close();