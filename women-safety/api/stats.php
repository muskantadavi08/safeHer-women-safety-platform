<?php
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['admin_id'])) { http_response_code(401); echo json_encode(['error'=>'Unauthorized']); exit; }
$pdo = db();
// Last 7 days alert counts
$dailyAlerts = $pdo->query('SELECT DATE(created_at) as day, COUNT(*) as cnt FROM sos_alerts WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) GROUP BY day ORDER BY day')->fetchAll();
$dailySMS    = $pdo->query('SELECT DATE(sent_at) as day, COUNT(*) as cnt FROM sms_logs WHERE sent_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) GROUP BY day ORDER BY day')->fetchAll();
$incidentTypes = $pdo->query('SELECT incident_type, COUNT(*) as cnt FROM incidents GROUP BY incident_type ORDER BY cnt DESC')->fetchAll();
echo json_encode(['alerts' => $dailyAlerts, 'sms' => $dailySMS, 'incident_types' => $incidentTypes]);
