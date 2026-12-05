<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth.php';
Auth::requireLogin();
$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$stmt = db()->prepare('INSERT INTO incidents (reported_by, incident_type, description, latitude, longitude, location_text, is_anonymous) VALUES (?,?,?,?,?,?,?)');
$stmt->execute([$_SESSION['user_id'], $data['incident_type'] ?? 'Other', $data['description'] ?? '', $data['latitude'] ?? null, $data['longitude'] ?? null, $data['location_text'] ?? '', $data['is_anonymous'] ?? 1]);
echo json_encode(['success' => true, 'message' => 'Incident reported. Thank you for keeping the community safe.']);
