<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$pdo = db();
$dailyAlerts   = $pdo->query('SELECT DATE(created_at) as day, COUNT(*) as cnt FROM sos_alerts WHERE created_at >= DATE_SUB(NOW(), INTERVAL 14 DAY) GROUP BY day ORDER BY day')->fetchAll();
$dailySMS      = $pdo->query('SELECT DATE(sent_at) as day, COUNT(*) as cnt FROM sms_logs WHERE sent_at >= DATE_SUB(NOW(), INTERVAL 14 DAY) GROUP BY day ORDER BY day')->fetchAll();
$incidentTypes = $pdo->query('SELECT incident_type, COUNT(*) as cnt FROM incidents GROUP BY incident_type ORDER BY cnt DESC LIMIT 8')->fetchAll();
$alertTypes    = $pdo->query('SELECT alert_type, COUNT(*) as cnt FROM sos_alerts GROUP BY alert_type')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Analytics — SafeHer Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
.chart-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem}
.chart-card{background:#fff;border-radius:18px;padding:1.5rem;box-shadow:0 2px 12px rgba(0,0,0,.06)}
.chart-card h3{font-weight:700;font-size:.9rem;margin-bottom:1.2rem;color:var(--muted);text-transform:uppercase;letter-spacing:.05em}
.chart-wide{grid-column:1/-1}
canvas{max-height:280px}
@media(max-width:900px){.chart-grid{grid-template-columns:1fr}.chart-wide{grid-column:auto}}
</style>
</head>
<body>
<nav class="sidebar">
  <div class="sidebar-logo">SafeHer Admin</div>
  <a href="index.php">📊 Dashboard</a>
  <a href="users.php">👥 Users</a>
  <a href="alerts.php">🚨 SOS Alerts</a>
  <a href="sms_logs.php">📱 SMS Logs</a>
  <a href="incidents.php">📋 Incidents</a>
  <a href="charts.php" class="active">📈 Analytics</a>
  <div style="margin-top:auto"><a href="logout.php">🚪 Sign Out</a></div>
</nav>
<div class="main">
  <h1>📈 Analytics Overview</h1>
  <div class="chart-grid">
    <div class="chart-card chart-wide">
      <h3>SOS Alerts — Last 14 Days</h3>
      <canvas id="alertChart"></canvas>
    </div>
    <div class="chart-card">
      <h3>Incident Types</h3>
      <canvas id="incidentChart"></canvas>
    </div>
    <div class="chart-card">
      <h3>Alert Type Breakdown</h3>
      <canvas id="alertTypeChart"></canvas>
    </div>
  </div>
</div>
<script>
const alertData    = <?= json_encode($dailyAlerts) ?>;
const incidentData = <?= json_encode($incidentTypes) ?>;
const alertTypes   = <?= json_encode($alertTypes) ?>;

new Chart(document.getElementById('alertChart'), {
  type: 'line',
  data: {
    labels: alertData.map(d => d.day),
    datasets: [{
      label: 'SOS Alerts', data: alertData.map(d => d.cnt),
      borderColor: '#e8435a', backgroundColor: 'rgba(232,67,90,.1)',
      fill: true, tension: 0.4, pointRadius: 5, pointBackgroundColor: '#e8435a'
    }]
  },
  options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,ticks:{stepSize:1}}} }
});

new Chart(document.getElementById('incidentChart'), {
  type: 'doughnut',
  data: {
    labels: incidentData.map(d => d.incident_type),
    datasets: [{ data: incidentData.map(d => d.cnt),
      backgroundColor: ['#e8435a','#f5a623','#8b5cf6','#3b82f6','#22c55e','#f59e0b','#ec4899','#14b8a6'] }]
  },
  options: { plugins:{ legend:{ position:'bottom', labels:{ font:{size:11} } } } }
});

new Chart(document.getElementById('alertTypeChart'), {
  type: 'bar',
  data: {
    labels: alertTypes.map(d => d.alert_type),
    datasets: [{ label: 'Count', data: alertTypes.map(d => d.cnt),
      backgroundColor: ['#e8435a','#f5a623','#8b5cf6','#3b82f6'] }]
  },
  options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,ticks:{stepSize:1}}} }
});
</script>
</body>
</html>
