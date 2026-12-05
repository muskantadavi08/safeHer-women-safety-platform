<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = db()->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute([$_POST['username'] ?? '']);
    $admin = $stmt->fetch();
    if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        db()->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?')->execute([$admin['id']]);
        header('Location: index.php'); exit;
    } else { $error = 'Invalid credentials.'; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login — SafeHer</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--rose:#e8435a;--rose-dk:#c0273e}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:linear-gradient(135deg,#1a0a1a,#2d0a2a);min-height:100vh;display:flex;align-items:center;justify-content:center}
.card{background:#fff;border-radius:24px;padding:2.5rem;max-width:360px;width:100%;box-shadow:0 40px 80px rgba(0,0,0,.4)}
.logo{font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:900;color:var(--rose);text-align:center;margin-bottom:.3rem}
.sub{text-align:center;font-size:.85rem;color:#6b5b7b;margin-bottom:2rem;font-weight:600;letter-spacing:.05em;text-transform:uppercase}
label{display:block;font-size:.82rem;font-weight:700;margin-bottom:.35rem}
input{width:100%;padding:.7rem 1rem;border:1.5px solid #e8e0ee;border-radius:12px;font-size:.9rem;font-family:inherit;outline:none;margin-bottom:1rem;background:#faf8ff}
input:focus{border-color:var(--rose)}
.btn{width:100%;padding:.85rem;background:var(--rose);color:#fff;border:none;border-radius:12px;font-size:1rem;font-weight:700;cursor:pointer;font-family:inherit}
.btn:hover{background:var(--rose-dk)}
.error{background:#fef2f2;color:#b91c1c;padding:.7rem 1rem;border-radius:10px;font-size:.85rem;margin-bottom:1rem;border:1px solid #fecaca}
</style>
</head>
<body>
<div class="card">
  <div class="logo">SafeHer</div>
  <div class="sub">Admin Panel</div>
  <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="POST">
    <label>Username</label><input type="text" name="username" required autofocus>
    <label>Password</label><input type="password" name="password" required>
    <button type="submit" class="btn">Sign In →</button>
  </form>
</div>
</body>
</html>
