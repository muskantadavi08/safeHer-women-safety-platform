<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth.php';
Auth::requireLogin();
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $zones = $pdo->query('SELECT * FROM safe_zones ORDER BY created_at DESC')->fetchAll();
    echo json_encode(['success' => true, 'zones' => $zones]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare('INSERT INTO safe_zones (added_by, zone_name, zone_type, latitude, longitude, description) VALUES (?,?,?,?,?,?)');
    $stmt->execute([$_SESSION['user_id'], $data['zone_name'], $data['zone_type'], $data['latitude'], $data['longitude'], $data['description'] ?? '']);
    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
}
