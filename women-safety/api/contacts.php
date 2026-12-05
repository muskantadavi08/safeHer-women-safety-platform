<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth.php';
Auth::requireLogin();
$pdo = db();
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET') {
    $stmt = $pdo->prepare('SELECT * FROM emergency_contacts WHERE user_id = ? ORDER BY is_primary DESC, id ASC');
    $stmt->execute([$_SESSION['user_id']]);
    echo json_encode(['success' => true, 'contacts' => $stmt->fetchAll()]);
} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $stmt = $pdo->prepare('INSERT INTO emergency_contacts (user_id, contact_name, phone, relationship, is_primary) VALUES (?,?,?,?,?)');
    $stmt->execute([$_SESSION['user_id'], $data['name'], $data['phone'], $data['relationship'] ?? '', $data['is_primary'] ?? 0]);
    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
} elseif ($method === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare('DELETE FROM emergency_contacts WHERE id = ? AND user_id = ?');
    $stmt->execute([$data['id'], $_SESSION['user_id']]);
    echo json_encode(['success' => true]);
}
