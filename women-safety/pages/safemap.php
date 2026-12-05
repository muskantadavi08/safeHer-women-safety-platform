<?php
require_once __DIR__ . '/../includes/auth.php';
Auth::requireLogin();
$pdo = db();
$zones = $pdo->query('SELECT * FROM safe_zones ORDER BY created_at DESC')->fetchAll();
$zonesJson = json_encode($zones);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Safe Zone Map — SafeHer</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
:root{--rose:#e8435a;--rose-dk:#c0273e;--cream:#fdf6f0;--ink:#1a1025;--muted:#6b5b7b;--sidebar:#1a0a1a}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--ink);display:flex;min-height:100vh}
.sidebar{width:240px;background:var(--sidebar);padding:1.5rem;display:flex;flex-direction:column;gap:.4rem;position:fixed;top:0;bottom:0;left:0;overflow-y:auto}
.sidebar-logo{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:900;color:var(--rose);margin-bottom:1.5rem}
.sidebar a{display:flex;align-items:center;gap:.75rem;padding:.7rem 1rem;border-radius:12px;color:rgba(255,255,255,.7);text-decoration:none;font-size:.9rem;font-weight:500;transition:.2s}
.sidebar a:hover,.sidebar a.active{background:rgba(232,67,90,.2);color:#fff}
.main{margin-left:240px;flex:1;display:flex;flex-direction:column}
.topbar{padding:1.2rem 1.5rem;background:#fff;border-bottom:1px solid #f3e8ee;display:flex;justify-content:space-between;align-items:center}
.topbar h1{font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:900}
#map{flex:1;min-height:calc(100vh - 130px)}
.map-controls{position:absolute;top:80px;right:20px;z-index:1000;display:flex;flex-direction:column;gap:.5rem}
.ctrl-btn{background:#fff;border:none;border-radius:12px;padding:.7rem 1rem;font-size:.82rem;font-weight:700;cursor:pointer;box-shadow:0 2px 12px rgba(0,0,0,.15);font-family:inherit;display:flex;align-items:center;gap:.4rem;color:var(--ink);transition:.2s;min-width:160px}
.ctrl-btn:hover{background:var(--rose);color:#fff;box-shadow:0 4px 20px rgba(232,67,90,.35)}
.legend{background:#fff;border-radius:14px;padding:1rem;box-shadow:0 2px 12px rgba(0,0,0,.12);font-size:.8rem}
.legend h4{font-weight:700;margin-bottom:.6rem;font-size:.82rem}
.legend-item{display:flex;align-items:center;gap:.5rem;margin-bottom:.4rem}
.dot{width:12px;height:12px;border-radius:50%;flex-shrink:0}
.dot-safe{background:#22c55e}.dot-unsafe{background:#ef4444}.dot-police{background:#3b82f6}
.dot-hospital{background:#f59e0b}.dot-shelter{background:#8b5cf6}
/* Add zone modal */
.modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:2000;align-items:center;justify-content:center}
.modal.open{display:flex}
.modal-card{background:#fff;border-radius:20px;padding:2rem;max-width:400px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,.3)}
.modal-card h3{font-family:'Playfair Display',serif;font-size:1.3rem;margin-bottom:1.2rem}
label{display:block;font-size:.8rem;font-weight:700;margin-bottom:.3rem;color:var(--ink)}
input,select{width:100%;padding:.6rem .9rem;border:1.5px solid #e8e0ee;border-radius:10px;font-family:inherit;font-size:.88rem;outline:none;margin-bottom:1rem;background:#faf8ff}
input:focus,select:focus{border-color:var(--rose)}
.modal-btns{display:flex;gap:.7rem}
.btn-primary{flex:1;background:var(--rose);color:#fff;border:none;padding:.7rem;border-radius:10px;font-weight:700;cursor:pointer;font-family:inherit}
.btn-primary:hover{background:var(--rose-dk)}
.btn-cancel{flex:1;background:#f3f4f6;color:var(--ink);border:none;padding:.7rem;border-radius:10px;font-weight:700;cursor:pointer;font-family:inherit}
@media(max-width:768px){.sidebar{display:none}.main{margin-left:0}}
</style>
</head>
<body>
<nav class="sidebar">
  <div class="sidebar-logo">SafeHer</div>
  <a href="dashboard.php"><span>🏠</span> Dashboard</a>
  <a href="safemap.php" class="active"><span>🗺️</span> Safe Zone Map</a>
  <a href="incidents.php"><span>📋</span> Report Incident</a>
  <a href="resources.php"><span>📞</span> Helplines</a>
  <a href="profile.php"><span>👤</span> My Profile</a>
  <div style="margin-top:auto"><a href="../api/logout.php"><span>🚪</span> Sign Out</a></div>
</nav>
<div class="main" style="position:relative">
  <div class="topbar">
    <h1>🗺️ Safe Zone Map</h1>
    <span style="font-size:.85rem;color:var(--muted)">Click the map to add a zone · Community-sourced safety data</span>
  </div>
  <div id="map"></div>

  <!-- Floating controls -->
  <div class="map-controls">
    <button class="ctrl-btn" onclick="locateMe()">📍 My Location</button>
    <button class="ctrl-btn" onclick="openAddModal()">➕ Add Safe Zone</button>
    <div class="legend">
      <h4>Legend</h4>
      <div class="legend-item"><div class="dot dot-safe"></div> Safe Zone</div>
      <div class="legend-item"><div class="dot dot-unsafe"></div> Unsafe Area</div>
      <div class="legend-item"><div class="dot dot-police"></div> Police Station</div>
      <div class="legend-item"><div class="dot dot-hospital"></div> Hospital</div>
      <div class="legend-item"><div class="dot dot-shelter"></div> Shelter</div>
    </div>
  </div>
</div>

<!-- Add Zone Modal -->
<div class="modal" id="addModal">
  <div class="modal-card">
    <h3>📍 Add a Safe Zone</h3>
    <input type="hidden" id="zone-lat">
    <input type="hidden" id="zone-lng">
    <label>Zone Name</label>
    <input type="text" id="zone-name" placeholder="e.g. Well-lit bus stop, Police chowki">
    <label>Type</label>
    <select id="zone-type">
      <option value="safe">Safe Zone</option>
      <option value="unsafe">Unsafe Area</option>
      <option value="police">Police Station</option>
      <option value="hospital">Hospital</option>
      <option value="shelter">Shelter / NGO</option>
    </select>
    <label>Description (optional)</label>
    <input type="text" id="zone-desc" placeholder="Brief description">
    <div class="modal-btns">
      <button class="btn-cancel" onclick="closeAddModal()">Cancel</button>
      <button class="btn-primary" onclick="submitZone()">Add Zone</button>
    </div>
  </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const zones = <?= $zonesJson ?>;
const colorMap = { safe:'#22c55e', unsafe:'#ef4444', police:'#3b82f6', hospital:'#f59e0b', shelter:'#8b5cf6' };
const emojiMap = { safe:'🟢', unsafe:'🔴', police:'🚔', hospital:'🏥', shelter:'🏠' };

const map = L.map('map').setView([20.5937, 78.9629], 5); // India center

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '© OpenStreetMap contributors'
}).addTo(map);

// Add existing zones
zones.forEach(z => addZoneMarker(z));

function addZoneMarker(z) {
  const color = colorMap[z.zone_type] || '#6b7280';
  const icon  = L.divIcon({
    html: `<div style="width:24px;height:24px;border-radius:50%;background:${color};border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.3);display:flex;align-items:center;justify-content:center;font-size:12px">${emojiMap[z.zone_type]||'📍'}</div>`,
    iconSize: [28,28], iconAnchor:[14,14], className:''
  });
  L.marker([z.latitude, z.longitude], {icon})
   .addTo(map)
   .bindPopup(`<b>${z.zone_name}</b><br><em>${z.zone_type}</em><br>${z.description || ''}`);
}

// Click to add zone
let pendingLat, pendingLng;
map.on('click', function(e) {
  pendingLat = e.latlng.lat;
  pendingLng = e.latlng.lng;
  document.getElementById('zone-lat').value = pendingLat;
  document.getElementById('zone-lng').value = pendingLng;
  openAddModal();
});

function openAddModal()  { document.getElementById('addModal').classList.add('open'); }
function closeAddModal() { document.getElementById('addModal').classList.remove('open'); }

async function submitZone() {
  const name = document.getElementById('zone-name').value.trim();
  if (!name || !pendingLat) { alert('Please click on the map first and enter a name.'); return; }
  const res = await fetch('../api/safezones.php', { method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({
      zone_name:   name,
      zone_type:   document.getElementById('zone-type').value,
      description: document.getElementById('zone-desc').value,
      latitude:    pendingLat,
      longitude:   pendingLng
    })
  });
  const data = await res.json();
  if (data.success) {
    addZoneMarker({zone_name:name, zone_type:document.getElementById('zone-type').value,
      description:document.getElementById('zone-desc').value, latitude:pendingLat, longitude:pendingLng});
    closeAddModal();
    document.getElementById('zone-name').value = '';
    document.getElementById('zone-desc').value = '';
  }
}

function locateMe() {
  navigator.geolocation.getCurrentPosition(pos => {
    map.setView([pos.coords.latitude, pos.coords.longitude], 15);
    L.circleMarker([pos.coords.latitude, pos.coords.longitude], {
      radius:12, color:'#e8435a', fillColor:'#e8435a', fillOpacity:.4, weight:3
    }).addTo(map).bindPopup('📍 You are here').openPopup();
  });
}
</script>
</body>
</html>
