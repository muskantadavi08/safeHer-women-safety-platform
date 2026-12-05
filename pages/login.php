<?php
require_once __DIR__ . '/../includes/auth.php';
if (Auth::check()) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = Auth::login($_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($result['success']) { header('Location: dashboard.php'); exit; }
    else { $error = $result['message']; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign In — SafeHer</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--rose:#e8435a;--rose-dk:#c0273e;--cream:#fdf6f0;--ink:#1a1025;--muted:#6b5b7b}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:linear-gradient(135deg,#fff8f5,#fdedf3);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem}
.card{background:#fff;border-radius:24px;padding:2.5rem;max-width:400px;width:100%;box-shadow:0 20px 60px rgba(232,67,90,.12)}
.logo{font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:900;color:var(--rose);text-align:center;margin-bottom:.3rem}
.subtitle{text-align:center;color:var(--muted);font-size:.9rem;margin-bottom:2rem}
label{display:block;font-size:.82rem;font-weight:600;color:var(--ink);margin-bottom:.35rem}
input{width:100%;padding:.7rem 1rem;border:1.5px solid #e8e0ee;border-radius:12px;font-size:.9rem;font-family:inherit;outline:none;transition:.2s;background:#faf8ff}
input:focus{border-color:var(--rose);box-shadow:0 0 0 3px rgba(232,67,90,.1)}
.field{margin-bottom:1.2rem}
.btn{width:100%;padding:.85rem;background:var(--rose);color:#fff;border:none;border-radius:12px;font-size:1rem;font-weight:700;cursor:pointer;transition:.2s;font-family:inherit}
.btn:hover{background:var(--rose-dk)}
.error{background:#fef2f2;color:#b91c1c;padding:.75rem 1rem;border-radius:10px;font-size:.85rem;margin-bottom:1rem;border:1px solid #fecaca}
.link-row{text-align:center;margin-top:1.2rem;font-size:.88rem;color:var(--muted)}
.link-row a{color:var(--rose);font-weight:600;text-decoration:none}
.back{display:block;text-align:center;margin-top:.8rem;font-size:.85rem;color:var(--muted);text-decoration:none}
.back:hover{color:var(--rose)}
</style>
</head>
<body>
<div class="card">
  <div class="logo">SafeHer</div>
  <div class="subtitle">Welcome back — Sign in to your account</div>
  <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="POST">
    <div class="field"><label>Email Address</label><input type="email" name="email" required autofocus placeholder="you@email.com"></div>
    <div class="field"><label>Password</label><input type="password" name="password" required placeholder="Your password"></div>
    <button type="submit" class="btn">Sign In →</button>
  </form>
  <div class="link-row">Don't have an account? <a href="register.php">Register Free</a></div>
  <a class="back" href="../index.php">← Back to Home</a>
</div>
</body>
</html>
