<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/sms.php';
Auth::requireLogin();
$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$lat  = isset($data['latitude'])  ? (float)$data['latitude']  : null;
$lng  = isset($data['longitude']) ? (float)$data['longitude'] : null;
$addr = trim($data['address'] ?? '');
$type = in_array($data['type'] ?? '', ['sos','panic','follow_me']) ? $data['type'] : 'sos';
$pdo  = db();
$stmt = $pdo->prepare('INSERT INTO sos_alerts (user_id, latitude, longitude, address_text, alert_type) VALUES (?,?,?,?,?)');
$stmt->execute([$_SESSION['user_id'], $lat, $lng, $addr, $type]);
$alertId = (int)$pdo->lastInsertId();
if ($lat && $lng) {
    SMSService::sendSOSToContacts($_SESSION['user_id'], $alertId, $lat, $lng, $addr);
    echo json_encode(['success' => true, 'alert_id' => $alertId, 'message' => 'SOS sent to your emergency contacts!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Could not get your location.']);
}
