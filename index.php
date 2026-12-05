<?php
require_once __DIR__ . '/includes/auth.php';
$user = Auth::currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SafeHer — Women Safety Platform</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --rose:    #e8435a;
  --rose-dk: #c0273e;
  --gold:    #f5a623;
  --cream:   #fdf6f0;
  --ink:     #1a1025;
  --muted:   #6b5b7b;
  --glass:   rgba(255,255,255,0.12);
}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--ink);overflow-x:hidden}

/* NAV */
nav{position:fixed;top:0;left:0;right:0;z-index:100;display:flex;align-items:center;justify-content:space-between;
    padding:1rem 2rem;background:rgba(253,246,240,.9);backdrop-filter:blur(12px);
    border-bottom:1px solid rgba(232,67,90,.15);box-shadow:0 2px 20px rgba(0,0,0,.06)}
.logo{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:900;color:var(--rose);letter-spacing:-1px}
.logo span{color:var(--ink)}
.nav-links{display:flex;gap:1.5rem;align-items:center}
.nav-links a{text-decoration:none;color:var(--muted);font-weight:500;transition:.2s}
.nav-links a:hover{color:var(--rose)}
.btn{display:inline-flex;align-items:center;gap:.4rem;padding:.55rem 1.3rem;border-radius:50px;font-weight:600;font-size:.9rem;cursor:pointer;transition:.2s;text-decoration:none;border:none}
.btn-rose{background:var(--rose);color:#fff}
.btn-rose:hover{background:var(--rose-dk)}
.btn-outline{border:2px solid var(--rose);color:var(--rose);background:transparent}
.btn-outline:hover{background:var(--rose);color:#fff}

/* HERO */
.hero{min-height:100vh;display:flex;align-items:center;padding:6rem 2rem 4rem;
      background:linear-gradient(135deg,#fff8f5 0%,#fdedf3 50%,#f8e8ff 100%);position:relative;overflow:hidden}
.hero::before{content:'';position:absolute;top:-200px;right:-200px;width:700px;height:700px;
  border-radius:50%;background:radial-gradient(circle,rgba(232,67,90,.12),transparent 70%)}
.hero::after{content:'';position:absolute;bottom:-150px;left:-150px;width:500px;height:500px;
  border-radius:50%;background:radial-gradient(circle,rgba(245,166,35,.1),transparent 70%)}
.hero-content{max-width:560px;position:relative;z-index:1}
.hero-badge{display:inline-flex;align-items:center;gap:.5rem;background:rgba(232,67,90,.1);
  color:var(--rose);padding:.35rem 1rem;border-radius:50px;font-size:.8rem;font-weight:600;
  letter-spacing:.05em;text-transform:uppercase;margin-bottom:1.5rem}
.hero h1{font-family:'Playfair Display',serif;font-size:clamp(2.8rem,6vw,4.5rem);
  line-height:1.1;font-weight:900;margin-bottom:1.5rem;color:var(--ink)}
.hero h1 em{font-style:normal;color:var(--rose)}
.hero p{font-size:1.15rem;color:var(--muted);line-height:1.7;margin-bottom:2.5rem;max-width:480px}
.hero-cta{display:flex;gap:1rem;flex-wrap:wrap}
.sos-hero-btn{background:linear-gradient(135deg,var(--rose),var(--rose-dk));color:#fff;
  font-size:1.1rem;padding:.9rem 2.2rem;border-radius:50px;font-weight:700;
  box-shadow:0 8px 30px rgba(232,67,90,.4);animation:pulse 2s infinite}
@keyframes pulse{0%,100%{box-shadow:0 8px 30px rgba(232,67,90,.4)}50%{box-shadow:0 8px 50px rgba(232,67,90,.7)}}

/* FEATURES */
.section{padding:5rem 2rem;max-width:1100px;margin:0 auto}
.section-title{font-family:'Playfair Display',serif;font-size:2.4rem;font-weight:900;margin-bottom:.5rem}
.section-sub{color:var(--muted);font-size:1rem;margin-bottom:3rem}
.features-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.5rem}
.feature-card{background:#fff;border-radius:20px;padding:2rem;box-shadow:0 4px 24px rgba(0,0,0,.06);
  transition:transform .25s,box-shadow .25s;border:1px solid rgba(232,67,90,.08)}
.feature-card:hover{transform:translateY(-6px);box-shadow:0 12px 40px rgba(232,67,90,.15)}
.feature-icon{width:56px;height:56px;border-radius:16px;display:flex;align-items:center;
  justify-content:center;font-size:1.6rem;margin-bottom:1.2rem}
.icon-rose{background:rgba(232,67,90,.12)}
.icon-gold{background:rgba(245,166,35,.12)}
.icon-purple{background:rgba(139,92,246,.12)}
.icon-green{background:rgba(34,197,94,.12)}
.feature-card h3{font-size:1.1rem;font-weight:700;margin-bottom:.6rem}
.feature-card p{font-size:.9rem;color:var(--muted);line-height:1.6}

/* STATS */
.stats-bar{background:linear-gradient(135deg,var(--rose),var(--rose-dk));padding:3rem 2rem;color:#fff}
.stats-inner{max-width:900px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:2rem;text-align:center}
.stat-num{font-family:'Playfair Display',serif;font-size:2.8rem;font-weight:900}
.stat-label{font-size:.85rem;opacity:.85;letter-spacing:.05em}

/* HELPLINES */
.helplines{background:#fff;padding:4rem 2rem}
.helplines-inner{max-width:900px;margin:0 auto}
.helpline-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-top:2rem}
.helpline-card{background:var(--cream);border-radius:16px;padding:1.4rem;text-align:center;
  border:1px solid rgba(232,67,90,.12);transition:.2s}
.helpline-card:hover{border-color:var(--rose);transform:scale(1.02)}
.helpline-num{font-family:'Playfair Display',serif;font-size:2rem;font-weight:900;color:var(--rose)}
.helpline-name{font-size:.85rem;font-weight:600;margin-top:.3rem;color:var(--ink)}
.helpline-desc{font-size:.75rem;color:var(--muted);margin-top:.2rem}

/* FOOTER */
footer{background:var(--ink);color:rgba(255,255,255,.7);padding:2.5rem;text-align:center;font-size:.85rem}
footer strong{color:#fff}

/* RESPONSIVE */
@media(max-width:600px){
  .hero h1{font-size:2.3rem}
  .nav-links{gap:.8rem}
}
</style>
</head>
<body>

<nav>
  <div class="logo">Safe<span>Her</span></div>
  <div class="nav-links">
    <a href="#features">Features</a>
    <a href="#helplines">Helplines</a>
    <?php if ($user): ?>
      <a href="pages/dashboard.php" class="btn btn-rose">Dashboard</a>
    <?php else: ?>
      <a href="pages/login.php">Sign In</a>
      <a href="pages/register.php" class="btn btn-rose">Register</a>
    <?php endif; ?>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-content">
    <div class="hero-badge">🛡️ Women Safety Platform</div>
    <h1>Every Woman Deserves to Feel <em>Safe</em></h1>
    <p>SafeHer provides instant SOS alerts with SMS notifications, emergency contact management, incident reporting, and access to vital resources — all in one secure platform.</p>
    <div class="hero-cta">
      <?php if ($user): ?>
        <a href="pages/dashboard.php" class="btn sos-hero-btn">🚨 Open Dashboard</a>
      <?php else: ?>
        <a href="pages/register.php" class="btn sos-hero-btn">Get Started Free</a>
        <a href="pages/login.php" class="btn btn-outline">Sign In</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- FEATURES -->
<div id="features" class="section">
  <div class="section-title">Built for Safety</div>
  <div class="section-sub">Powerful features that work when you need them most</div>
  <div class="features-grid">
    <div class="feature-card">
      <div class="feature-icon icon-rose">🚨</div>
      <h3>One-Tap SOS Alert</h3>
      <p>Send instant distress signal with your live GPS location to all emergency contacts via SMS simultaneously.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon icon-gold">📱</div>
      <h3>SMS Notifications</h3>
      <p>Powered by Fast2SMS & Twilio. Your contacts receive a text with your exact location and a Google Maps link.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon icon-purple">👥</div>
      <h3>Emergency Contacts</h3>
      <p>Add family and trusted friends. Manage primary contacts who receive alerts first during emergencies.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon icon-green">📍</div>
      <h3>Safe Zone Mapping</h3>
      <p>Community-sourced safe and unsafe zones including police stations, hospitals, and shelters on a live map.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon icon-rose">📋</div>
      <h3>Anonymous Reporting</h3>
      <p>Report harassment or unsafe situations anonymously to help other women stay informed and safe.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon icon-gold">📞</div>
      <h3>National Helplines</h3>
      <p>Quick access to police, women's helplines, domestic violence support, and legal aid — all in one tap.</p>
    </div>
  </div>
</div>

<!-- STATS -->
<div class="stats-bar">
  <div class="stats-inner">
    <div><div class="stat-num">1091</div><div class="stat-label">Women Helpline</div></div>
    <div><div class="stat-num">100</div><div class="stat-label">Police Emergency</div></div>
    <div><div class="stat-num">181</div><div class="stat-label">Domestic Violence</div></div>
    <div><div class="stat-num">1930</div><div class="stat-label">Cyber Crime</div></div>
  </div>
</div>

<!-- HELPLINES -->
<div id="helplines" class="helplines">
  <div class="helplines-inner">
    <div class="section-title" style="text-align:center">Emergency Helplines</div>
    <div class="section-sub" style="text-align:center">Available 24×7 — Save these numbers today</div>
    <div class="helpline-grid">
      <div class="helpline-card"><div class="helpline-num">1091</div><div class="helpline-name">Women Helpline</div><div class="helpline-desc">National 24×7</div></div>
      <div class="helpline-card"><div class="helpline-num">100</div><div class="helpline-name">Police</div><div class="helpline-desc">Emergency</div></div>
      <div class="helpline-card"><div class="helpline-num">108</div><div class="helpline-name">Ambulance</div><div class="helpline-desc">Medical Emergency</div></div>
      <div class="helpline-card"><div class="helpline-num">181</div><div class="helpline-name">Domestic Violence</div><div class="helpline-desc">Support Helpline</div></div>
      <div class="helpline-card"><div class="helpline-num">1098</div><div class="helpline-name">Childline</div><div class="helpline-desc">Children in Distress</div></div>
      <div class="helpline-card"><div class="helpline-num">1930</div><div class="helpline-name">Cyber Crime</div><div class="helpline-desc">Online Harassment</div></div>
    </div>
  </div>
</div>

<footer>
  <strong>SafeHer</strong> — Women Safety Platform &nbsp;|&nbsp;
  Built with ❤️ to make every woman feel safe &nbsp;|&nbsp;
  <a href="pages/login.php" style="color:var(--rose,#e8435a)">Sign In</a> &nbsp;·&nbsp;
  <a href="pages/register.php" style="color:var(--rose,#e8435a)">Register</a>
</footer>

</body>
</html>
