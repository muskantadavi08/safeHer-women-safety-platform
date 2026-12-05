<?php require_once __DIR__ . '/../includes/auth.php'; Auth::requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Report Incident — SafeHer</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--rose:#e8435a;--rose-dk:#c0273e;--cream:#fdf6f0;--ink:#1a1025;--muted:#6b5b7b;--sidebar:#1a0a1a}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--ink);display:flex;min-height:100vh}
.sidebar{width:240px;background:var(--sidebar);color:#fff;padding:1.5rem;display:flex;flex-direction:column;gap:.4rem;position:fixed;top:0;bottom:0;left:0}
.sidebar-logo{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:900;color:var(--rose);margin-bottom:1.5rem}
.sidebar a{display:flex;align-items:center;gap:.75rem;padding:.7rem 1rem;border-radius:12px;color:rgba(255,255,255,.7);text-decoration:none;font-size:.9rem;font-weight:500;transition:.2s}
.sidebar a:hover,.sidebar a.active{background:rgba(232,67,90,.2);color:#fff}
.sidebar a span{font-size:1.1rem}
.main{margin-left:240px;flex:1;padding:2rem;max-width:680px}
h1{font-family:'Playfair Display',serif;font-size:2rem;font-weight:900;margin-bottom:.4rem}
.sub{color:var(--muted);margin-bottom:2rem}
.card{background:#fff;border-radius:20px;padding:2rem;box-shadow:0 4px 24px rgba(0,0,0,.07)}
label{display:block;font-size:.82rem;font-weight:700;color:var(--ink);margin-bottom:.35rem;text-transform:uppercase;letter-spacing:.04em}
input,select,textarea{width:100%;padding:.7rem 1rem;border:1.5px solid #e8e0ee;border-radius:12px;font-size:.9rem;font-family:inherit;outline:none;transition:.2s;background:#faf8ff;margin-bottom:1.2rem}
input:focus,select:focus,textarea:focus{border-color:var(--rose)}
textarea{resize:vertical;min-height:120px}
.btn{background:var(--rose);color:#fff;border:none;padding:.85rem 2rem;border-radius:12px;font-size:1rem;font-weight:700;cursor:pointer;font-family:inherit;transition:.2s}
.btn:hover{background:var(--rose-dk)}
.success-msg{background:#dcfce7;color:#166534;padding:1rem;border-radius:12px;margin-bottom:1rem;font-weight:600}
.anon-note{background:rgba(245,166,35,.12);border:1px solid rgba(245,166,35,.3);border-radius:12px;padding:1rem;font-size:.85rem;color:#92400e;margin-bottom:1.5rem}
@media(max-width:768px){.sidebar{display:none}.main{margin-left:0}}
</style>
</head>
<body>
<nav class="sidebar">
  <div class="sidebar-logo">SafeHer</div>
  <a href="dashboard.php"><span>🏠</span> Dashboard</a>
  <a href="incidents.php" class="active"><span>📋</span> Report Incident</a>
  <a href="resources.php"><span>📞</span> Helplines</a>
  <a href="profile.php"><span>👤</span> My Profile</a>
  <div style="margin-top:auto"><a href="../api/logout.php"><span>🚪</span> Sign Out</a></div>
</nav>
<div class="main">
  <h1>📋 Report an Incident</h1>
  <p class="sub">Help keep the community safe by reporting unsafe situations.</p>
  <div class="anon-note">🔒 <strong>Your report can be anonymous.</strong> Toggle the option below. Anonymous reports protect your identity while still alerting the community.</div>
  <div class="card">
    <div id="success-area"></div>
    <label>Incident Type</label>
    <select id="inc-type">
      <option value="Harassment">Harassment / Eve-teasing</option>
      <option value="Stalking">Stalking</option>
      <option value="Physical Assault">Physical Assault</option>
      <option value="Domestic Violence">Domestic Violence</option>
      <option value="Cyberbullying">Cyberbullying / Online Harassment</option>
      <option value="Unsafe Area">Unsafe Area / Lighting</option>
      <option value="Other">Other</option>
    </select>
    <label>Description</label>
    <textarea id="inc-desc" placeholder="Describe what happened (be as detailed as comfortable)…"></textarea>
    <label>Location (optional)</label>
    <input type="text" id="inc-loc" placeholder="Street / Landmark / Area name">
    <label style="display:flex;align-items:center;gap:.6rem;cursor:pointer;text-transform:none;letter-spacing:0;font-weight:500;margin-bottom:1.5rem">
      <input type="checkbox" id="inc-anon" checked style="width:auto"> Report anonymously
    </label>
    <button class="btn" onclick="submitReport()">Submit Report</button>
  </div>
</div>
<script>
async function submitReport() {
  const desc = document.getElementById('inc-desc').value.trim();
  if (!desc) { alert('Please describe the incident.'); return; }
  let lat = null, lng = null;
  try {
    const pos = await new Promise((res, rej) => navigator.geolocation.getCurrentPosition(res, rej, {timeout:4000}));
    lat = pos.coords.latitude; lng = pos.coords.longitude;
  } catch(e) {}
  const res = await fetch('../api/incidents.php', { method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({
      incident_type: document.getElementById('inc-type').value,
      description: desc,
      latitude: lat, longitude: lng,
      location_text: document.getElementById('inc-loc').value,
      is_anonymous: document.getElementById('inc-anon').checked ? 1 : 0
    })
  });
  const data = await res.json();
  document.getElementById('success-area').innerHTML = data.success
    ? `<div class="success-msg">✅ ${data.message}</div>` : '';
  if (data.success) { document.getElementById('inc-desc').value = ''; document.getElementById('inc-loc').value = ''; }
}
</script>
</body>
</html>
