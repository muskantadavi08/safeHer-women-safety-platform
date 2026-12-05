<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$pdo = db();

// Handle status toggle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_user'])) {
    $pdo->prepare('UPDATE users SET is_active = NOT is_active WHERE id = ?')->execute([$_POST['user_id']]);
}

$users = $pdo->query('SELECT u.*, COUNT(DISTINCT ec.id) AS contact_count, COUNT(DISTINCT sa.id) AS alert_count
    FROM users u
    LEFT JOIN emergency_contacts ec ON ec.user_id = u.id
    LEFT JOIN sos_alerts sa ON sa.user_id = u.id
    GROUP BY u.id ORDER BY u.created_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Users — SafeHer Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--rose:#e8435a;--cream:#fdf6f0;--ink:#1a1025;--muted:#6b5b7b;--sidebar:#0f0a1a}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#f4f1f8;color:var(--ink);display:flex;min-height:100vh}
.sidebar{width:220px;background:var(--sidebar);padding:1.5rem;display:flex;flex-direction:column;gap:.3rem;position:fixed;top:0;bottom:0}
.sidebar-logo{font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:900;color:var(--rose);margin-bottom:1.5rem}
.sidebar a{display:flex;align-items:center;gap:.6rem;padding:.6rem .8rem;border-radius:10px;color:rgba(255,255,255,.65);text-decoration:none;font-size:.85rem;transition:.2s}
.sidebar a:hover,.sidebar a.active{background:rgba(232,67,90,.18);color:#fff}
.main{margin-left:220px;flex:1;padding:2rem}
h1{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:900;margin-bottom:1.5rem}
.search-bar{display:flex;gap:1rem;margin-bottom:1.5rem}
.search-bar input{padding:.6rem 1rem;border:1.5px solid #e8e0ee;border-radius:12px;font-family:inherit;font-size:.9rem;outline:none;width:300px;background:#fff}
.search-bar input:focus{border-color:var(--rose)}
.card{background:#fff;border-radius:18px;padding:1.5rem;box-shadow:0 2px 12px rgba(0,0,0,.06)}
table{width:100%;border-collapse:collapse;font-size:.82rem}
th{text-align:left;padding:.55rem .8rem;color:var(--muted);font-weight:700;font-size:.72rem;text-transform:uppercase;letter-spacing:.04em;border-bottom:2px solid #f3e8ee;white-space:nowrap}
td{padding:.6rem .8rem;border-bottom:1px solid #f9f5fb;vertical-align:middle}
tr:last-child td{border-bottom:none}
tr:hover td{background:#fdf6f0}
.badge{padding:.2rem .6rem;border-radius:50px;font-size:.7rem;font-weight:700}
.badge-active{background:#dcfce7;color:#166534}
.badge-inactive{background:#fee2e2;color:#991b1b}
.badge-blood{background:rgba(232,67,90,.1);color:var(--rose)}
.toggle-btn{padding:.3rem .7rem;border:none;border-radius:8px;font-size:.75rem;font-weight:700;cursor:pointer;font-family:inherit}
.toggle-active{background:#fef2f2;color:#b91c1c}
.toggle-inactive{background:#dcfce7;color:#166534}
.avatar{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--rose),#f5a623);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.8rem;flex-shrink:0}
.user-cell{display:flex;align-items:center;gap:.75rem}
.stat-num{font-family:'Playfair Display',serif;font-weight:900;color:var(--rose)}
</style>
</head>
<body>
<nav class="sidebar">
  <div class="sidebar-logo">SafeHer Admin</div>
  <a href="index.php">📊 Dashboard</a>
  <a href="users.php" class="active">👥 Users</a>
  <a href="alerts.php">🚨 SOS Alerts</a>
  <a href="sms_logs.php">📱 SMS Logs</a>
  <a href="incidents.php">📋 Incidents</a>
  <a href="charts.php">📈 Analytics</a>
  <div style="margin-top:auto"><a href="logout.php">🚪 Sign Out</a></div>
</nav>
<div class="main">
  <h1>👥 Registered Users <span style="font-size:1rem;color:var(--muted);font-family:'DM Sans'">(<?= count($users) ?>)</span></h1>
  <div class="search-bar">
    <input type="text" id="search" placeholder="🔍  Search by name, email or city…" oninput="filterTable()">
  </div>
  <div class="card">
    <table id="users-table">
      <thead>
        <tr>
          <th>#</th><th>User</th><th>Phone</th><th>City</th><th>Blood</th><th>Contacts</th><th>Alerts</th><th>Status</th><th>Joined</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($users as $i => $u): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td>
            <div class="user-cell">
              <div class="avatar"><?= strtoupper(substr($u['full_name'],0,1)) ?></div>
              <div>
                <strong><?= htmlspecialchars($u['full_name']) ?></strong><br>
                <small style="color:var(--muted)"><?= htmlspecialchars($u['email']) ?></small>
              </div>
            </div>
          </td>
          <td><?= htmlspecialchars($u['phone']) ?></td>
          <td><?= htmlspecialchars($u['city'] ?? '—') ?></td>
          <td><?php if ($u['blood_group']): ?><span class="badge badge-blood"><?= $u['blood_group'] ?></span><?php else: ?>—<?php endif; ?></td>
          <td><span class="stat-num"><?= $u['contact_count'] ?></span></td>
          <td><span class="stat-num"><?= $u['alert_count'] ?></span></td>
          <td><span class="badge badge-<?= $u['is_active'] ? 'active' : 'inactive' ?>"><?= $u['is_active'] ? 'Active' : 'Suspended' ?></span></td>
          <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
          <td>
            <form method="POST" style="display:inline">
              <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
              <input type="hidden" name="toggle_user" value="1">
              <button type="submit" class="toggle-btn <?= $u['is_active'] ? 'toggle-active' : 'toggle-inactive' ?>">
                <?= $u['is_active'] ? 'Suspend' : 'Activate' ?>
              </button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<script>
function filterTable() {
  const q = document.getElementById('search').value.toLowerCase();
  document.querySelectorAll('#users-table tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}
</script>
</body>
</html>
