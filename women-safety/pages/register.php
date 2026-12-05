<?php
require_once __DIR__ . '/../includes/auth.php';
if (Auth::check()) { header('Location: dashboard.php'); exit; }
$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $error = 'Passwords do not match.';
    } else {
        $result = Auth::register($_POST);
        if ($result['success']) {
            Auth::login($_POST['email'], $_POST['password']);
            header('Location: dashboard.php'); exit;
        } else { $error = $result['message']; }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register — SafeHer</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--rose:#e8435a;--rose-dk:#c0273e;--cream:#fdf6f0;--ink:#1a1025;--muted:#6b5b7b}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:linear-gradient(135deg,#fff8f5,#fdedf3);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem}
.card{background:#fff;border-radius:24px;padding:2.5rem;max-width:480px;width:100%;box-shadow:0 20px 60px rgba(232,67,90,.12)}
.logo{font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:900;color:var(--rose);text-align:center;margin-bottom:.3rem}
.subtitle{text-align:center;color:var(--muted);font-size:.9rem;margin-bottom:2rem}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
label{display:block;font-size:.82rem;font-weight:600;color:var(--ink);margin-bottom:.35rem}
input,select{width:100%;padding:.7rem 1rem;border:1.5px solid #e8e0ee;border-radius:12px;font-size:.9rem;font-family:inherit;outline:none;transition:.2s;background:#faf8ff}
input:focus,select:focus{border-color:var(--rose);box-shadow:0 0 0 3px rgba(232,67,90,.1)}
.field{margin-bottom:1.2rem}
.btn{width:100%;padding:.85rem;background:var(--rose);color:#fff;border:none;border-radius:12px;font-size:1rem;font-weight:700;cursor:pointer;transition:.2s;font-family:inherit;margin-top:.5rem}
.btn:hover{background:var(--rose-dk)}
.error{background:#fef2f2;color:#b91c1c;padding:.75rem 1rem;border-radius:10px;font-size:.85rem;margin-bottom:1rem;border:1px solid #fecaca}
.link-row{text-align:center;margin-top:1.2rem;font-size:.88rem;color:var(--muted)}
.link-row a{color:var(--rose);font-weight:600;text-decoration:none}
</style>
</head>
<body>
<div class="card">
  <div class="logo">SafeHer</div>
  <div class="subtitle">Create your safety account</div>
  <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="POST">
    <div class="form-row">
      <div class="field"><label>Full Name *</label><input type="text" name="full_name" required placeholder="Your name"></div>
      <div class="field"><label>Phone *</label><input type="tel" name="phone" required placeholder="10-digit number"></div>
    </div>
    <div class="field"><label>Email Address *</label><input type="email" name="email" required placeholder="you@email.com"></div>
    <div class="form-row">
      <div class="field"><label>Password *</label><input type="password" name="password" required minlength="8" placeholder="Min 8 chars"></div>
      <div class="field"><label>Confirm Password *</label><input type="password" name="confirm_password" required placeholder="Repeat password"></div>
    </div>
    <div class="form-row">
      <div class="field"><label>Blood Group</label>
        <select name="blood_group">
          <option value="">Select</option>
          <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
          <option><?= $bg ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label>City</label><input type="text" name="city" placeholder="Your city"></div>
    </div>
    <button type="submit" class="btn">Create Account →</button>
  </form>
  <div class="link-row">Already have an account? <a href="login.php">Sign In</a></div>
</div>
</body>
</html>
