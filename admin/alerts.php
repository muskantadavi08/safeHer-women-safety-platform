<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$pdo = db();

// Update alert status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alert_id'], $_POST['new_status'])) {
    $allowed = ['acknowledged','resolved','false_alarm'];
    if (in_array($_POST['new_status'], $allowed)) {
        $resolved = $_POST['new_status'] === 'resolved' ? date('Y-m-d H:i:s') : null;
        $pdo->prepare('UPDATE sos_alerts SET status=?, resolved_at=? WHERE id=?')
            ->execute([$_POST['new_status'], $resolved, $_POST['alert_id']]);
    }
}

$filter = $_GET['status'] ?? 'all';
$sql = 'SELECT a.*, u.full_name, u.phone, u.city,
        (SELECT COUNT(*) FROM sms_logs s WHERE s.alert_id = a.id AND s.status="sent") AS sms_sent
        FROM sos_alerts a JOIN users u ON a.user_id = u.id';
if ($filter !== 'all') { $sql .= ' WHERE a.status = ' . $pdo->quote($filter); }
$sql .= ' ORDER BY a.created_at DESC';
$alerts = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SOS Alerts — SafeHer Admin</title>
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
h1{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:900;margin-bottom:1rem}
.filters{display:flex;gap:.6rem;margin-bottom:1.5rem;flex-wrap:wrap}
.filter-btn{padding:.4rem 1rem;border-radius:50px;font-size:.82rem;font-weight:600;border:2px solid #e8e0ee;background:#fff;cursor:pointer;text-decoration:none;color:var(--muted);transition:.2s}
.filter-btn:hover,.filter-btn.active{border-color:var(--rose);color:var(--rose);background:rgba(232,67,90,.06)}
.card{background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.06)}
table{width:100%;border-collapse:collapse;font-size:.82rem}
th{text-align:left;padding:.6rem .9rem;color:var(--muted);font-weight:700;font-size:.7rem;text-transform:uppercase;letter-spacing:.04em;border-bottom:2px solid #f3e8ee;background:#fdf6f0}
td{padding:.65rem .9rem;border-bottom:1px solid #f9f5fb;vertical-align:middle}
tr:last-child td{border-bottom:none}
.badge{padding:.25rem .65rem;border-radius:50px;font-size:.7rem;font-weight:700}
.badge-sent{background:#fee2e2;color:#b91c1c}
.badge-acknowledged{background:#fef9c3;color:#854d0e}
.badge-resolved{background:#dcfce7;color:#166534}
.badge-false_alarm{background:#f3f4f6;color:#374151}
.badge-sos{background:#fee2e2;color:#b91c1c}
.badge-panic{background:#fef3c7;color:#92400e}
.badge-follow_me{background:#dbeafe;color:#1e40af}
.map-link{color:var(--rose);text-decoration:none;font-size:.75rem;font-weight:600}
.map-link:hover{text-decoration:underline}
select.status-select{padding:.28rem .5rem;border:1.5px solid #e8e0ee;border-radius:8px;font-family:inherit;font-size:.75rem;outline:none;background:#fff;cursor:pointer}
select.status-select:focus{border-color:var(--rose)}
.sms-pill{background:#dbeafe;color:#1e40af;padding:.2rem .55rem;border-radius:50px;font-size:.7rem;font-weight:700}
</style>
</head>
<body>
<nav class="sidebar">
  <div class="sidebar-logo">SafeHer Admin</div>
  <a href="index.php">📊 Dashboard</a>
  <a href="users.php">👥 Users</a>
  <a href="alerts.php" class="active">🚨 SOS Alerts</a>
  <a href="sms_logs.php">📱 SMS Logs</a>
  <a href="incidents.php">📋 Incidents</a>
  <a href="charts.php">📈 Analytics</a>
  <div style="margin-top:auto"><a href="logout.php">🚪 Sign Out</a></div>
</nav>
<div class="main">
  <h1>🚨 SOS Alerts <span style="font-size:1rem;color:var(--muted);font-family:'DM Sans'">(<?= count($alerts) ?>)</span></h1>
  <div class="filters">
    <?php foreach (['all','sent','acknowledged','resolved','false_alarm'] as $s): ?>
    <a href="?status=<?= $s ?>" class="filter-btn <?= $filter===$s?'active':'' ?>"><?= ucfirst(str_replace('_',' ',$s)) ?></a>
    <?php endforeach; ?>
  </div>
  <div class="card">
    <table>
      <thead><tr>
        <th>#</th><th>User</th><th>Phone</th><th>Type</th><th>Location</th><th>Map</th><th>SMS Sent</th><th>Time</th><th>Status</th>
      </tr></thead>
      <tbody>
      <?php foreach ($alerts as $i => $a): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><strong><?= htmlspecialchars($a['full_name']) ?></strong><br><small style="color:var(--muted)"><?= htmlspecialchars($a['city'] ?? '') ?></small></td>
        <td><?= htmlspecialchars($a['phone']) ?></td>
        <td><span class="badge badge-<?= $a['alert_type'] ?>"><?= ucfirst($a['alert_type']) ?></span></td>
        <td style="max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= htmlspecialchars($a['address_text'] ?: 'N/A') ?></td>
        <td><?php if ($a['latitude'] && $a['longitude']): ?>
          <a class="map-link" href="https://maps.google.com/?q=<?= $a['latitude'] ?>,<?= $a['longitude'] ?>" target="_blank">📍 View</a>
        <?php else: ?>—<?php endif; ?></td>
        <td><span class="sms-pill">📱 <?= $a['sms_sent'] ?></span></td>
        <td><?= date('d M, H:i', strtotime($a['created_at'])) ?></td>
        <td>
          <form method="POST" style="display:inline">
            <input type="hidden" name="alert_id" value="<?= $a['id'] ?>">
            <select name="new_status" class="status-select" onchange="this.form.submit()">
              <?php foreach(['sent','acknowledged','resolved','false_alarm'] as $st): ?>
              <option value="<?= $st ?>" <?= $a['status']===$st?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$st)) ?></option>
              <?php endforeach; ?>
            </select>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
