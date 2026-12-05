<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$pdo = db();
// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['incident_id'], $_POST['new_status'])) {
    $pdo->prepare('UPDATE incidents SET status=? WHERE id=?')->execute([$_POST['new_status'], $_POST['incident_id']]);
}
$filter = $_GET['status'] ?? 'all';
$sql = 'SELECT i.*, u.full_name FROM incidents i LEFT JOIN users u ON i.reported_by = u.id';
if ($filter !== 'all') { $sql .= ' WHERE i.status = ' . $pdo->quote($filter); }
$sql .= ' ORDER BY i.created_at DESC';
$incidents = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Incidents — SafeHer Admin</title>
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
.filters{display:flex;gap:.6rem;margin-bottom:1.5rem}
.filter-btn{padding:.4rem 1rem;border-radius:50px;font-size:.82rem;font-weight:600;border:2px solid #e8e0ee;background:#fff;cursor:pointer;text-decoration:none;color:var(--muted);transition:.2s}
.filter-btn:hover,.filter-btn.active{border-color:var(--rose);color:var(--rose);background:rgba(232,67,90,.06)}
.inc-grid{display:grid;gap:1rem}
.inc-card{background:#fff;border-radius:16px;padding:1.4rem;box-shadow:0 2px 12px rgba(0,0,0,.06);border-left:4px solid var(--rose)}
.inc-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.6rem}
.inc-type{font-weight:700;font-size:.9rem;color:var(--rose)}
.inc-meta{font-size:.78rem;color:var(--muted);margin-top:.3rem}
.inc-desc{font-size:.85rem;color:var(--ink);margin-top:.6rem;line-height:1.6}
.badge{padding:.2rem .6rem;border-radius:50px;font-size:.7rem;font-weight:700}
.badge-pending{background:#fef9c3;color:#854d0e}
.badge-reviewed{background:#dbeafe;color:#1e40af}
.badge-resolved{background:#dcfce7;color:#166534}
.anon-badge{background:#f3f4f6;color:#374151;font-size:.68rem;padding:.15rem .5rem;border-radius:4px;font-weight:700}
select.status-select{padding:.28rem .5rem;border:1.5px solid #e8e0ee;border-radius:8px;font-family:inherit;font-size:.75rem;outline:none;background:#fff;cursor:pointer;margin-left:.5rem}
select.status-select:focus{border-color:var(--rose)}
</style>
</head>
<body>
<nav class="sidebar">
  <div class="sidebar-logo">SafeHer Admin</div>
  <a href="index.php">📊 Dashboard</a>
  <a href="users.php">👥 Users</a>
  <a href="alerts.php">🚨 SOS Alerts</a>
  <a href="sms_logs.php">📱 SMS Logs</a>
  <a href="incidents.php" class="active">📋 Incidents</a>
  <a href="charts.php">📈 Analytics</a>
  <div style="margin-top:auto"><a href="logout.php">🚪 Sign Out</a></div>
</nav>
<div class="main">
  <h1>📋 Incident Reports <span style="font-size:1rem;color:var(--muted);font-family:'DM Sans'">(<?= count($incidents) ?>)</span></h1>
  <div class="filters">
    <?php foreach(['all','pending','reviewed','resolved'] as $s): ?>
    <a href="?status=<?= $s ?>" class="filter-btn <?= $filter===$s?'active':'' ?>"><?= ucfirst($s) ?></a>
    <?php endforeach; ?>
  </div>
  <div class="inc-grid">
    <?php foreach ($incidents as $inc): ?>
    <div class="inc-card">
      <div class="inc-header">
        <div>
          <span class="inc-type">⚠️ <?= htmlspecialchars($inc['incident_type']) ?></span>
          <?php if ($inc['is_anonymous']): ?>&nbsp;<span class="anon-badge">ANONYMOUS</span><?php endif; ?>
          <div class="inc-meta">
            Reported by: <?= $inc['is_anonymous'] ? '<em>Anonymous</em>' : htmlspecialchars($inc['full_name'] ?? 'Unknown') ?>
            · <?= date('d M Y, H:i', strtotime($inc['created_at'])) ?>
            <?php if ($inc['location_text']): ?> · 📍 <?= htmlspecialchars($inc['location_text']) ?><?php endif; ?>
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:.4rem">
          <span class="badge badge-<?= $inc['status'] ?>"><?= ucfirst($inc['status']) ?></span>
          <form method="POST" style="display:inline">
            <input type="hidden" name="incident_id" value="<?= $inc['id'] ?>">
            <select name="new_status" class="status-select" onchange="this.form.submit()">
              <?php foreach(['pending','reviewed','resolved'] as $st): ?>
              <option value="<?= $st ?>" <?= $inc['status']===$st?'selected':'' ?>><?= ucfirst($st) ?></option>
              <?php endforeach; ?>
            </select>
          </form>
        </div>
      </div>
      <div class="inc-desc"><?= nl2br(htmlspecialchars($inc['description'])) ?></div>
      <?php if ($inc['latitude'] && $inc['longitude']): ?>
      <div style="margin-top:.6rem"><a href="https://maps.google.com/?q=<?= $inc['latitude'] ?>,<?= $inc['longitude'] ?>" target="_blank" style="color:var(--rose);font-size:.78rem;font-weight:600;text-decoration:none">📍 View on Map</a></div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>
