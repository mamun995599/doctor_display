<?php
require_once 'db.php';

$sql = "SELECT * FROM doctors ORDER BY online_status DESC, id ASC";
$stmt = $pdo->query($sql);

$doctors = [];
while ($row = $stmt->fetch()) {
    $doctors[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'specialty' => $row['specialty'],
        'degrees' => $row['degrees'],
        'position' => $row['position'],
        'hospital' => $row['hospital'],
        'visiting_time' => $row['visiting_time'],
        'photo_url' => $row['photo_url'],
        'status_message' => $row['status_message'],
        'online_status' => $row['online_status'],
        'end_time' => $row['end_time']
    ];
}

header('Content-Type: application/json');
echo json_encode($doctors);