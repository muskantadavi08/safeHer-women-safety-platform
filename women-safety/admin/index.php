<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
// Simple admin auth check
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php'); exit;
}
$pdo = db();
$totalUsers   = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalAlerts  = $pdo->query('SELECT COUNT(*) FROM sos_alerts')->fetchColumn();
$totalSMS     = $pdo->query('SELECT COUNT(*) FROM sms_logs')->fetchColumn();
$totalIncidents = $pdo->query('SELECT COUNT(*) FROM incidents')->fetchColumn();
$recentAlerts = $pdo->query('SELECT a.*, u.full_name, u.phone FROM sos_alerts a JOIN users u ON a.user_id=u.id ORDER BY a.created_at DESC LIMIT 10')->fetchAll();
$smsLogs      = $pdo->query('SELECT s.*, u.full_name FROM sms_logs s JOIN users u ON s.user_id=u.id ORDER BY s.sent_at DESC LIMIT 10')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin — SafeHer</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--rose:#e8435a;--cream:#fdf6f0;--ink:#1a1025;--muted:#6b5b7b;--sidebar:#0f0a1a}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#f4f1f8;color:var(--ink);display:flex;min-height:100vh}
.sidebar{width:220px;background:var(--sidebar);padding:1.5rem;display:flex;flex-direction:column;gap:.3rem;position:fixed;top:0;bottom:0}
.sidebar-logo{font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:900;color:var(--rose);margin-bottom:1.5rem}
.sidebar .badge-admin{background:rgba(232,67,90,.2);color:var(--rose);font-size:.65rem;padding:.15rem .5rem;border-radius:4px;font-weight:700;margin-left:.4rem}
.sidebar a{display:flex;align-items:center;gap:.6rem;padding:.6rem .8rem;border-radius:10px;color:rgba(255,255,255,.65);text-decoration:none;font-size:.85rem;transition:.2s}
.sidebar a:hover,.sidebar a.active{background:rgba(232,67,90,.18);color:#fff}
.main{margin-left:220px;flex:1;padding:2rem}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem}
.topbar h1{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:900}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;margin-bottom:2rem}
.stat-card{background:#fff;border-radius:16px;padding:1.4rem;box-shadow:0 2px 12px rgba(0,0,0,.06);text-align:center}
.stat-card .num{font-family:'Playfair Display',serif;font-size:2.4rem;font-weight:900;color:var(--rose)}
.stat-card .lbl{font-size:.78rem;color:var(--muted);font-weight:600;margin-top:.3rem;text-transform:uppercase;letter-spacing:.04em}
.card{background:#fff;border-radius:18px;padding:1.5rem;box-shadow:0 2px 12px rgba(0,0,0,.06);margin-bottom:1.5rem}
.card h3{font-weight:700;margin-bottom:1rem;font-size:.95rem}
table{width:100%;border-collapse:collapse;font-size:.82rem}
th{text-align:left;padding:.5rem .7rem;color:var(--muted);font-weight:700;font-size:.72rem;text-transform:uppercase;letter-spacing:.04em;border-bottom:2px solid #f3e8ee}
td{padding:.55rem .7rem;border-bottom:1px solid #f9f5fb;color:var(--ink)}
tr:last-child td{border-bottom:none}
.badge{padding:.2rem .6rem;border-radius:50px;font-size:.7rem;font-weight:700}
.badge-sent{background:#dcfce7;color:#166534}
.badge-failed{background:#fef2f2;color:#b91c1c}
.badge-pending{background:#fef9c3;color:#854d0e}
</style>
</head>
<body>
<nav class="sidebar">
  <div class="sidebar-logo">SafeHer <span class="badge-admin">ADMIN</span></div>
  <a href="index.php" class="active">📊 Dashboard</a>
  <a href="users.php">👥 Users</a>
  <a href="alerts.php">🚨 SOS Alerts</a>
  <a href="sms_logs.php">📱 SMS Logs</a>
  <a href="incidents.php">📋 Incidents</a>
  <a href="resources.php">📞 Resources</a>
  <a href="charts.php">📈 Analytics</a>
  <div style="margin-top:auto"><a href="logout.php">🚪 Sign Out</a></div>
</nav>
<div class="main">
  <div class="topbar">
    <h1>Admin Dashboard</h1>
    <span style="font-size:.85rem;color:var(--muted)"><?= date('D, d M Y') ?></span>
  </div>

  <div class="stats">
    <div class="stat-card"><div class="num"><?= $totalUsers ?></div><div class="lbl">Total Users</div></div>
    <div class="stat-card"><div class="num"><?= $totalAlerts ?></div><div class="lbl">SOS Alerts</div></div>
    <div class="stat-card"><div class="num"><?= $totalSMS ?></div><div class="lbl">SMS Sent</div></div>
    <div class="stat-card"><div class="num"><?= $totalIncidents ?></div><div class="lbl">Incidents</div></div>
  </div>

  <div class="card">
    <h3>🚨 Recent SOS Alerts</h3>
    <table>
      <tr><th>User</th><th>Phone</th><th>Type</th><th>Location</th><th>Status</th><th>Time</th></tr>
      <?php foreach ($recentAlerts as $a): ?>
      <tr>
        <td><?= htmlspecialchars($a['full_name']) ?></td>
        <td><?= htmlspecialchars($a['phone']) ?></td>
        <td><?= ucfirst($a['alert_type']) ?></td>
        <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($a['address_text'] ?: 'N/A') ?></td>
        <td><span class="badge badge-sent"><?= $a['status'] ?></span></td>
        <td><?= date('d M, H:i', strtotime($a['created_at'])) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <div class="card">
    <h3>📱 Recent SMS Logs</h3>
    <table>
      <tr><th>User</th><th>Recipient</th><th>Status</th><th>Time</th></tr>
      <?php foreach ($smsLogs as $s): ?>
      <tr>
        <td><?= htmlspecialchars($s['full_name']) ?></td>
        <td><?= htmlspecialchars($s['recipient_phone']) ?></td>
        <td><span class="badge badge-<?= $s['status'] === 'sent' ? 'sent' : ($s['status'] === 'failed' ? 'failed' : 'pending') ?>"><?= $s['status'] ?></span></td>
        <td><?= date('d M, H:i', strtotime($s['sent_at'])) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
</body>
</html>
