<?php
require_once __DIR__ . '/../includes/auth.php';
Auth::requireLogin();
$user = Auth::currentUser();
$msg  = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = db();
    $pdo->prepare('UPDATE users SET full_name=?, phone=?, blood_group=?, city=?, address=? WHERE id=?')
        ->execute([$_POST['full_name'], $_POST['phone'], $_POST['blood_group'], $_POST['city'], $_POST['address'], $user['id']]);
    $msg = 'Profile updated successfully!';
    $user = Auth::currentUser();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Profile — SafeHer</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--rose:#e8435a;--rose-dk:#c0273e;--cream:#fdf6f0;--ink:#1a1025;--muted:#6b5b7b;--sidebar:#1a0a1a}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--ink);display:flex;min-height:100vh}
.sidebar{width:240px;background:var(--sidebar);padding:1.5rem;display:flex;flex-direction:column;gap:.4rem;position:fixed;top:0;bottom:0;left:0}
.sidebar-logo{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:900;color:var(--rose);margin-bottom:1.5rem}
.sidebar a{display:flex;align-items:center;gap:.75rem;padding:.7rem 1rem;border-radius:12px;color:rgba(255,255,255,.7);text-decoration:none;font-size:.9rem;font-weight:500;transition:.2s}
.sidebar a:hover,.sidebar a.active{background:rgba(232,67,90,.2);color:#fff}
.main{margin-left:240px;flex:1;padding:2rem;max-width:600px}
h1{font-family:'Playfair Display',serif;font-size:2rem;margin-bottom:2rem}
.card{background:#fff;border-radius:20px;padding:2rem;box-shadow:0 4px 24px rgba(0,0,0,.07)}
label{display:block;font-size:.82rem;font-weight:700;margin-bottom:.35rem;text-transform:uppercase;letter-spacing:.04em}
input,select,textarea{width:100%;padding:.7rem 1rem;border:1.5px solid #e8e0ee;border-radius:12px;font-size:.9rem;font-family:inherit;outline:none;margin-bottom:1.2rem;background:#faf8ff}
input:focus,select:focus{border-color:var(--rose)}
textarea{resize:vertical}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.btn{background:var(--rose);color:#fff;border:none;padding:.85rem 2rem;border-radius:12px;font-size:1rem;font-weight:700;cursor:pointer;font-family:inherit}
.btn:hover{background:var(--rose-dk)}
.success{background:#dcfce7;color:#166534;padding:.8rem 1rem;border-radius:10px;margin-bottom:1rem;font-weight:600}
@media(max-width:768px){.sidebar{display:none}.main{margin-left:0}.form-row{grid-template-columns:1fr}}
</style>
</head>
<body>
<nav class="sidebar">
  <div class="sidebar-logo">SafeHer</div>
  <a href="dashboard.php"><span>🏠</span> Dashboard</a>
  <a href="incidents.php"><span>📋</span> Report Incident</a>
  <a href="resources.php"><span>📞</span> Helplines</a>
  <a href="profile.php" class="active"><span>👤</span> My Profile</a>
  <div style="margin-top:auto"><a href="../api/logout.php"><span>🚪</span> Sign Out</a></div>
</nav>
<div class="main">
  <h1>👤 My Profile</h1>
  <div class="card">
    <?php if ($msg): ?><div class="success">✅ <?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-row">
        <div><label>Full Name</label><input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required></div>
        <div><label>Phone</label><input type="tel" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required></div>
      </div>
      <label>Email (read-only)</label>
      <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled style="opacity:.6">
      <div class="form-row">
        <div><label>Blood Group</label>
          <select name="blood_group">
            <option value="">Select</option>
            <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
            <option <?= $user['blood_group'] === $bg ? 'selected' : '' ?>><?= $bg ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div><label>City</label><input type="text" name="city" value="<?= htmlspecialchars($user['city'] ?? '') ?>"></div>
      </div>
      <label>Address</label>
      <textarea name="address" rows="3"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
      <button type="submit" class="btn">Save Changes</button>
    </form>
  </div>
</div>
</body>
</html>
