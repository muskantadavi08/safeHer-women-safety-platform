<?php
require_once __DIR__ . '/../includes/auth.php';
Auth::requireLogin();
$user = Auth::currentUser();
$pdo  = db();

// Emergency contacts count
$cnt = $pdo->prepare('SELECT COUNT(*) FROM emergency_contacts WHERE user_id = ?');
$cnt->execute([$user['id']]); $contactCount = $cnt->fetchColumn();

// Recent SOS alerts
$alerts = $pdo->prepare('SELECT * FROM sos_alerts WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
$alerts->execute([$user['id']]); $recentAlerts = $alerts->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard — SafeHer</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--rose:#e8435a;--rose-dk:#c0273e;--gold:#f5a623;--cream:#fdf6f0;--ink:#1a1025;--muted:#6b5b7b;--sidebar:#1a0a1a}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--ink);display:flex;min-height:100vh}

/* SIDEBAR */
.sidebar{width:240px;background:var(--sidebar);color:#fff;padding:1.5rem;display:flex;flex-direction:column;gap:.4rem;position:fixed;top:0;bottom:0;left:0;overflow-y:auto}
.sidebar-logo{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:900;color:var(--rose);margin-bottom:1.5rem}
.sidebar a{display:flex;align-items:center;gap:.75rem;padding:.7rem 1rem;border-radius:12px;color:rgba(255,255,255,.7);text-decoration:none;font-size:.9rem;font-weight:500;transition:.2s}
.sidebar a:hover,.sidebar a.active{background:rgba(232,67,90,.2);color:#fff}
.sidebar a span{font-size:1.1rem}
.sidebar-logout{margin-top:auto}
.sidebar-logout a{color:rgba(255,255,255,.5);font-size:.85rem}

/* MAIN */
.main{margin-left:240px;flex:1;padding:2rem}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem}
.topbar h1{font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:900}
.user-pill{display:flex;align-items:center;gap:.6rem;background:#fff;padding:.5rem 1rem;border-radius:50px;font-size:.85rem;font-weight:600;box-shadow:0 2px 12px rgba(0,0,0,.07)}
.user-dot{width:10px;height:10px;border-radius:50%;background:#22c55e}

/* SOS SECTION */
.sos-card{background:linear-gradient(135deg,var(--rose),var(--rose-dk));border-radius:24px;padding:2.5rem;color:#fff;text-align:center;margin-bottom:2rem;position:relative;overflow:hidden}
.sos-card::before{content:'';position:absolute;top:-60px;right:-60px;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,.08)}
.sos-card h2{font-family:'Playfair Display',serif;font-size:1.5rem;margin-bottom:.5rem}
.sos-card p{opacity:.85;font-size:.9rem;margin-bottom:1.5rem}
.sos-btn{background:#fff;color:var(--rose);border:none;padding:1.1rem 3rem;border-radius:50px;font-size:1.2rem;font-weight:900;cursor:pointer;transition:.2s;font-family:'Playfair Display',serif;letter-spacing:.5px;box-shadow:0 8px 30px rgba(0,0,0,.2)}
.sos-btn:hover{transform:scale(1.05);box-shadow:0 12px 40px rgba(0,0,0,.3)}
.sos-status{margin-top:1rem;font-size:.85rem;opacity:.9;min-height:1.2em}

/* STATS ROW */
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;margin-bottom:2rem}
.stat-card{background:#fff;border-radius:18px;padding:1.4rem;box-shadow:0 2px 16px rgba(0,0,0,.06);text-align:center}
.stat-card .num{font-family:'Playfair Display',serif;font-size:2.2rem;font-weight:900;color:var(--rose)}
.stat-card .lbl{font-size:.8rem;color:var(--muted);font-weight:600;margin-top:.2rem}

/* PANELS */
.panels{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem}
.panel{background:#fff;border-radius:20px;padding:1.5rem;box-shadow:0 2px 16px rgba(0,0,0,.06)}
.panel h3{font-weight:700;margin-bottom:1.2rem;font-size:1rem;display:flex;align-items:center;gap:.5rem}
.contact-item{display:flex;justify-content:space-between;align-items:center;padding:.6rem 0;border-bottom:1px solid #f3e8ee;font-size:.88rem}
.contact-item:last-child{border-bottom:none}
.badge{background:rgba(232,67,90,.1);color:var(--rose);padding:.2rem .6rem;border-radius:50px;font-size:.7rem;font-weight:700}
.badge-sent{background:#dcfce7;color:#166534}
.badge-resolved{background:#dbeafe;color:#1e40af}
input,select{width:100%;padding:.6rem .9rem;border:1.5px solid #e8e0ee;border-radius:10px;font-size:.85rem;font-family:inherit;outline:none;margin-bottom:.7rem;background:#faf8ff}
input:focus,select:focus{border-color:var(--rose)}
.add-btn{background:var(--rose);color:#fff;border:none;padding:.6rem 1.2rem;border-radius:10px;font-size:.85rem;font-weight:700;cursor:pointer;width:100%;font-family:inherit}
.add-btn:hover{background:var(--rose-dk)}
.alert-row{padding:.5rem 0;border-bottom:1px solid #f3e8ee;font-size:.82rem;color:var(--muted)}
.alert-row:last-child{border-bottom:none}
.alert-row strong{color:var(--ink)}
.del-btn{background:none;border:none;color:#dc2626;cursor:pointer;font-size:.8rem;padding:.2rem .5rem}

@media(max-width:768px){
  .sidebar{display:none}
  .main{margin-left:0}
  .panels{grid-template-columns:1fr}
}
</style>
</head>
<body>

<nav class="sidebar">
  <div class="sidebar-logo">SafeHer</div>
  <a href="dashboard.php" class="active"><span>🏠</span> Dashboard</a>
  <a href="#contacts-panel"><span>👥</span> Contacts</a>
  <a href="safemap.php"><span>🗺️</span> Safe Zone Map</a>
  <a href="fakecall.php"><span>📞</span> Fake Call</a>
  <a href="incidents.php"><span>📋</span> Report Incident</a>
  <a href="resources.php"><span>📞</span> Helplines</a>
  <a href="profile.php"><span>👤</span> My Profile</a>
  <div class="sidebar-logout">
    <a href="../api/logout.php"><span>🚪</span> Sign Out</a>
  </div>
</nav>

<div class="main">
  <div class="topbar">
    <h1>Hello, <?= htmlspecialchars(explode(' ', $user['full_name'])[0]) ?> 👋</h1>
    <div class="user-pill"><div class="user-dot"></div><?= htmlspecialchars($user['full_name']) ?></div>
  </div>

  <!-- SOS -->
  <div class="sos-card">
    <h2>🚨 Emergency SOS</h2>
    <p>Press the button below to instantly alert your emergency contacts with your GPS location via SMS.</p>
    <button class="sos-btn" onclick="sendSOS()">🆘 SEND SOS NOW</button>
    <div class="sos-status" id="sos-status"></div>
  </div>

  <!-- STATS -->
  <div class="stats">
    <div class="stat-card"><div class="num"><?= $contactCount ?></div><div class="lbl">Emergency Contacts</div></div>
    <div class="stat-card"><div class="num"><?= count($recentAlerts) ?></div><div class="lbl">SOS Alerts Sent</div></div>
    <div class="stat-card"><div class="num"><?= $user['blood_group'] ?: '—' ?></div><div class="lbl">Blood Group</div></div>
    <div class="stat-card"><div class="num">24/7</div><div class="lbl">Always Protected</div></div>
  </div>

  <!-- PANELS -->
  <div class="panels" id="contacts-panel">

    <!-- Emergency Contacts -->
    <div class="panel">
      <h3>👥 Emergency Contacts</h3>
      <div id="contact-list">Loading…</div>
      <hr style="margin:1rem 0;border:none;border-top:1px solid #f3e8ee">
      <div style="font-size:.82rem;font-weight:700;margin-bottom:.6rem;color:var(--muted)">ADD NEW CONTACT</div>
      <input type="text"   id="c-name" placeholder="Contact name" />
      <input type="tel"    id="c-phone" placeholder="Phone (10 digits)" />
      <input type="text"   id="c-rel"  placeholder="Relationship (e.g. Mom)" />
      <label style="font-size:.82rem;display:flex;align-items:center;gap:.5rem;margin-bottom:.8rem;cursor:pointer">
        <input type="checkbox" id="c-primary" style="width:auto"> Mark as primary contact
      </label>
      <button class="add-btn" onclick="addContact()">+ Add Contact</button>
    </div>

    <!-- Recent Alerts -->
    <div class="panel">
      <h3>📟 Recent SOS Alerts</h3>
      <?php if (empty($recentAlerts)): ?>
        <p style="color:var(--muted);font-size:.88rem">No alerts sent yet. Stay safe!</p>
      <?php else: foreach ($recentAlerts as $a): ?>
        <div class="alert-row">
          <strong><?= ucfirst($a['alert_type']) ?> Alert</strong>
          <span class="badge badge-<?= $a['status'] ?>" style="margin-left:.5rem"><?= $a['status'] ?></span><br>
          📍 <?= htmlspecialchars($a['address_text'] ?: 'Location not available') ?><br>
          🕐 <?= date('d M Y, h:i A', strtotime($a['created_at'])) ?>
        </div>
      <?php endforeach; endif; ?>
    </div>

  </div>
</div>

<script>
// Load contacts
async function loadContacts() {
  const res = await fetch('../api/contacts.php');
  const data = await res.json();
  const el = document.getElementById('contact-list');
  if (!data.contacts?.length) { el.innerHTML = '<p style="color:#6b5b7b;font-size:.85rem">No contacts added yet.</p>'; return; }
  el.innerHTML = data.contacts.map(c => `
    <div class="contact-item">
      <div>
        <strong>${c.contact_name}</strong> ${c.is_primary == 1 ? '<span class="badge">PRIMARY</span>' : ''}<br>
        <small style="color:#6b5b7b">${c.phone} · ${c.relationship || ''}</small>
      </div>
      <button class="del-btn" onclick="deleteContact(${c.id})">✕ Remove</button>
    </div>`).join('');
}

async function addContact() {
  const name  = document.getElementById('c-name').value.trim();
  const phone = document.getElementById('c-phone').value.trim();
  const rel   = document.getElementById('c-rel').value.trim();
  const primary = document.getElementById('c-primary').checked ? 1 : 0;
  if (!name || !phone) { alert('Name and phone are required.'); return; }
  await fetch('../api/contacts.php', { method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({name, phone, relationship:rel, is_primary:primary}) });
  document.getElementById('c-name').value = '';
  document.getElementById('c-phone').value = '';
  document.getElementById('c-rel').value = '';
  document.getElementById('c-primary').checked = false;
  loadContacts();
}

async function deleteContact(id) {
  if (!confirm('Remove this contact?')) return;
  await fetch('../api/contacts.php', { method:'DELETE', headers:{'Content-Type':'application/json'}, body: JSON.stringify({id}) });
  loadContacts();
}

// SOS
function sendSOS() {
  const statusEl = document.getElementById('sos-status');
  statusEl.textContent = '📡 Getting your location…';
  if (!navigator.geolocation) { statusEl.textContent = '❌ Geolocation not supported.'; return; }
  navigator.geolocation.getCurrentPosition(async (pos) => {
    statusEl.textContent = '🚀 Sending SOS…';
    const lat = pos.coords.latitude;
    const lng = pos.coords.longitude;
    // Reverse geocode using nominatim (free)
    let addr = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
    try {
      const geo = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`);
      const geoData = await geo.json();
      addr = geoData.display_name || addr;
    } catch(e) {}

    const res  = await fetch('../api/sos.php', { method:'POST', headers:{'Content-Type':'application/json'},
      body: JSON.stringify({latitude:lat, longitude:lng, address:addr, type:'sos'}) });
    const data = await res.json();
    statusEl.textContent = data.success ? '✅ ' + data.message : '❌ ' + data.message;
    if (data.success) setTimeout(() => location.reload(), 3000);
  }, () => {
    statusEl.textContent = '❌ Location access denied. Please enable GPS.';
  });
}

loadContacts();
</script>
</body>
</html>
