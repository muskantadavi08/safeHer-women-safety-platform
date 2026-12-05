<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
Auth::requireLogin();
$pdo = db();
$stmt = $pdo->query('SELECT * FROM resources WHERE is_active = 1 ORDER BY category, title');
$resources = $stmt->fetchAll();
$grouped = [];
foreach ($resources as $r) { $grouped[$r['category']][] = $r; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Helplines & Resources — SafeHer</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--rose:#e8435a;--cream:#fdf6f0;--ink:#1a1025;--muted:#6b5b7b;--sidebar:#1a0a1a}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--ink);display:flex;min-height:100vh}
.sidebar{width:240px;background:var(--sidebar);padding:1.5rem;display:flex;flex-direction:column;gap:.4rem;position:fixed;top:0;bottom:0;left:0}
.sidebar-logo{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:900;color:var(--rose);margin-bottom:1.5rem}
.sidebar a{display:flex;align-items:center;gap:.75rem;padding:.7rem 1rem;border-radius:12px;color:rgba(255,255,255,.7);text-decoration:none;font-size:.9rem;font-weight:500;transition:.2s}
.sidebar a:hover,.sidebar a.active{background:rgba(232,67,90,.2);color:#fff}
.main{margin-left:240px;flex:1;padding:2rem}
h1{font-family:'Playfair Display',serif;font-size:2rem;font-weight:900;margin-bottom:2rem}
.cat-section{margin-bottom:2rem}
.cat-title{font-size:.75rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:.8rem}
.res-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1rem}
.res-card{background:#fff;border-radius:18px;padding:1.4rem;box-shadow:0 2px 16px rgba(0,0,0,.06);border:1px solid rgba(232,67,90,.08)}
.res-card h3{font-size:.95rem;font-weight:700;margin-bottom:.4rem}
.res-card .phone{font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:900;color:var(--rose)}
.res-card p{font-size:.8rem;color:var(--muted);margin-top:.3rem}
.badge-24{display:inline-block;background:#dcfce7;color:#166534;padding:.15rem .55rem;border-radius:50px;font-size:.7rem;font-weight:700;margin-top:.5rem}
@media(max-width:768px){.sidebar{display:none}.main{margin-left:0}}
</style>
</head>
<body>
<nav class="sidebar">
  <div class="sidebar-logo">SafeHer</div>
  <a href="dashboard.php"><span>🏠</span> Dashboard</a>
  <a href="incidents.php"><span>📋</span> Report Incident</a>
  <a href="resources.php" class="active"><span>📞</span> Helplines</a>
  <a href="profile.php"><span>👤</span> My Profile</a>
  <div style="margin-top:auto"><a href="../api/logout.php"><span>🚪</span> Sign Out</a></div>
</nav>
<div class="main">
  <h1>📞 Helplines & Resources</h1>
  <?php foreach ($grouped as $cat => $items): ?>
  <div class="cat-section">
    <div class="cat-title"><?= ucfirst(str_replace('_', ' ', $cat)) ?></div>
    <div class="res-grid">
      <?php foreach ($items as $r): ?>
      <div class="res-card">
        <h3><?= htmlspecialchars($r['title']) ?></h3>
        <?php if ($r['phone']): ?><div class="phone"><?= $r['phone'] ?></div><?php endif; ?>
        <p><?= htmlspecialchars($r['description'] ?? '') ?></p>
        <?php if ($r['is_24x7']): ?><span class="badge-24">24×7 Available</span><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>
</body>
</html>
