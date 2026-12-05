<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$pdo = db();
$logs = $pdo->query('SELECT s.*, u.full_name, u.phone AS user_phone, a.alert_type, a.address_text
    FROM sms_logs s
    JOIN users u ON s.user_id = u.id
    LEFT JOIN sos_alerts a ON s.alert_id = a.id
    ORDER BY s.sent_at DESC LIMIT 200')->fetchAll();

$stats = $pdo->query('SELECT status, COUNT(*) as cnt FROM sms_logs GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SMS Logs — SafeHer Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--rose:#e8435a;--ink:#1a1025;--muted:#6b5b7b;--sidebar:#0f0a1a}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#f4f1f8;color:var(--ink);display:flex;min-height:100vh}
.sidebar{width:220px;background:var(--sidebar);padding:1.5rem;display:flex;flex-direction:column;gap:.3rem;position:fixed;top:0;bottom:0}
.sidebar-logo{font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:900;color:var(--rose);margin-bottom:1.5rem}
.sidebar a{display:flex;align-items:center;gap:.6rem;padding:.6rem .8rem;border-radius:10px;color:rgba(255,255,255,.65);text-decoration:none;font-size:.85rem;transition:.2s}
.sidebar a:hover,.sidebar a.active{background:rgba(232,67,90,.18);color:#fff}
.main{margin-left:220px;flex:1;padding:2rem}
h1{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:900;margin-bottom:1.5rem}
.sms-stats{display:flex;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap}
.sms-stat{background:#fff;border-radius:14px;padding:1rem 1.4rem;box-shadow:0 2px 10px rgba(0,0,0,.05);text-align:center;min-width:110px}
.sms-stat .n{font-family:'Playfair Display',serif;font-size:2rem;font-weight:900}
.sms-stat .l{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);margin-top:.2rem}
.n-sent{color:#166534}.n-failed{color:#b91c1c}.n-queued{color:#854d0e}.n-delivered{color:#1e40af}
.card{background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.06)}
table{width:100%;border-collapse:collapse;font-size:.81rem}
th{text-align:left;padding:.55rem .8rem;color:var(--muted);font-weight:700;font-size:.7rem;text-transform:uppercase;letter-spacing:.04em;border-bottom:2px solid #f3e8ee;background:#fdf6f0}
td{padding:.6rem .8rem;border-bottom:1px solid #f9f5fb;vertical-align:top}
tr:last-child td{border-bottom:none}
.badge{padding:.2rem .6rem;border-radius:50px;font-size:.7rem;font-weight:700}
.badge-sent{background:#dcfce7;color:#166534}
.badge-failed{background:#fee2e2;color:#b91c1c}
.badge-queued{background:#fef9c3;color:#854d0e}
.badge-delivered{background:#dbeafe;color:#1e40af}
.msg-preview{max-width:260px;font-size:.78rem;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
</style>
</head>
<body>
<nav class="sidebar">
  <div class="sidebar-logo">SafeHer Admin</div>
  <a href="index.php">📊 Dashboard</a>
  <a href="users.php">👥 Users</a>
  <a href="alerts.php">🚨 SOS Alerts</a>
  <a href="sms_logs.php" class="active">📱 SMS Logs</a>
  <a href="incidents.php">📋 Incidents</a>
  <a href="charts.php">📈 Analytics</a>
  <div style="margin-top:auto"><a href="logout.php">🚪 Sign Out</a></div>
</nav>
<div class="main">
  <h1>📱 SMS Delivery Logs</h1>
  <div class="sms-stats">
    <div class="sms-stat"><div class="n n-sent"><?= $stats['sent'] ?? 0 ?></div><div class="l">Sent</div></div>
    <div class="sms-stat"><div class="n n-delivered"><?= $stats['delivered'] ?? 0 ?></div><div class="l">Delivered</div></div>
    <div class="sms-stat"><div class="n n-queued"><?= $stats['queued'] ?? 0 ?></div><div class="l">Queued</div></div>
    <div class="sms-stat"><div class="n n-failed"><?= $stats['failed'] ?? 0 ?></div><div class="l">Failed</div></div>
  </div>
  <div class="card">
    <table>
      <thead><tr>
        <th>#</th><th>User</th><th>Recipient</th><th>Alert Type</th><th>Message</th><th>Status</th><th>Time</th>
      </tr></thead>
      <tbody>
      <?php foreach ($logs as $i => $l): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><strong><?= htmlspecialchars($l['full_name']) ?></strong><br><small style="color:var(--muted)"><?= htmlspecialchars($l['user_phone']) ?></small></td>
        <td><?= htmlspecialchars($l['recipient_phone']) ?></td>
        <td><?= $l['alert_type'] ? ucfirst($l['alert_type']) : '—' ?></td>
        <td><div class="msg-preview" title="<?= htmlspecialchars($l['message_body']) ?>"><?= htmlspecialchars($l['message_body']) ?></div></td>
        <td><span class="badge badge-<?= $l['status'] ?>"><?= ucfirst($l['status']) ?></span></td>
        <td><?= date('d M, H:i', strtotime($l['sent_at'])) ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
