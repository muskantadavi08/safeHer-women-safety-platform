<?php
require_once __DIR__ . '/../includes/auth.php';
Auth::requireLogin();
$user = Auth::currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Fake Call — SafeHer</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--rose:#e8435a;--rose-dk:#c0273e;--cream:#fdf6f0;--ink:#1a1025;--muted:#6b5b7b;--sidebar:#1a0a1a}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--ink);display:flex;min-height:100vh}
.sidebar{width:240px;background:var(--sidebar);padding:1.5rem;display:flex;flex-direction:column;gap:.4rem;position:fixed;top:0;bottom:0;left:0}
.sidebar-logo{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:900;color:var(--rose);margin-bottom:1.5rem}
.sidebar a{display:flex;align-items:center;gap:.75rem;padding:.7rem 1rem;border-radius:12px;color:rgba(255,255,255,.7);text-decoration:none;font-size:.9rem;font-weight:500;transition:.2s}
.sidebar a:hover,.sidebar a.active{background:rgba(232,67,90,.2);color:#fff}
.main{margin-left:240px;flex:1;padding:2rem;display:flex;align-items:flex-start;justify-content:center}
.content{max-width:440px;width:100%}
h1{font-family:'Playfair Display',serif;font-size:2rem;font-weight:900;margin-bottom:.4rem}
.sub{color:var(--muted);margin-bottom:2rem;font-size:.95rem}

/* Setup card */
.setup-card{background:#fff;border-radius:24px;padding:2rem;box-shadow:0 4px 24px rgba(0,0,0,.08);margin-bottom:1.5rem}
.setup-card h3{font-weight:700;margin-bottom:1.2rem;font-size:1rem}
label{display:block;font-size:.8rem;font-weight:700;margin-bottom:.35rem;color:var(--ink);text-transform:uppercase;letter-spacing:.04em}
input,select{width:100%;padding:.65rem 1rem;border:1.5px solid #e8e0ee;border-radius:12px;font-size:.9rem;font-family:inherit;outline:none;margin-bottom:1rem;background:#faf8ff;transition:.2s}
input:focus,select:focus{border-color:var(--rose)}
.delay-btns{display:flex;gap:.5rem;margin-bottom:1.2rem;flex-wrap:wrap}
.delay-btn{padding:.4rem .9rem;border-radius:50px;border:2px solid #e8e0ee;background:#fff;font-size:.82rem;font-weight:700;cursor:pointer;transition:.2s;font-family:inherit;color:var(--muted)}
.delay-btn.sel,.delay-btn:hover{border-color:var(--rose);color:var(--rose);background:rgba(232,67,90,.06)}
.trigger-btn{width:100%;background:var(--rose);color:#fff;border:none;padding:.9rem;border-radius:14px;font-size:1rem;font-weight:700;cursor:pointer;font-family:inherit;transition:.2s;display:flex;align-items:center;justify-content:center;gap:.5rem}
.trigger-btn:hover{background:var(--rose-dk)}
.trigger-btn:disabled{opacity:.5;cursor:not-allowed}

/* PHONE OVERLAY */
.phone-overlay{display:none;position:fixed;inset:0;z-index:9999;background:#000;flex-direction:column;align-items:center;justify-content:space-between;padding:3rem 2rem}
.phone-overlay.show{display:flex;animation:fadeIn .3s}
@keyframes fadeIn{from{opacity:0;transform:scale(.96)}to{opacity:1;transform:scale(1)}}
.call-status{color:rgba(255,255,255,.7);font-size:1rem;margin-bottom:.5rem;letter-spacing:.05em}
.caller-name{font-family:'Playfair Display',serif;font-size:2.8rem;font-weight:900;color:#fff;text-align:center;margin-bottom:.3rem}
.caller-num{color:rgba(255,255,255,.5);font-size:1rem;margin-bottom:3rem}
.call-timer{font-size:1.2rem;color:rgba(255,255,255,.7);letter-spacing:.1em;min-height:1.5rem}
.ring-anim{width:100px;height:100px;border-radius:50%;background:linear-gradient(135deg,#667eea,#764ba2);display:flex;align-items:center;justify-content:center;font-size:2.5rem;margin:0 auto 2rem;animation:ringPulse 1.5s infinite}
@keyframes ringPulse{0%,100%{box-shadow:0 0 0 0 rgba(102,126,234,.6)}70%{box-shadow:0 0 0 30px rgba(102,126,234,0)}}
.call-actions{display:flex;justify-content:space-around;width:100%;max-width:300px;margin-top:auto}
.call-action{display:flex;flex-direction:column;align-items:center;gap:.5rem;color:rgba(255,255,255,.8);font-size:.78rem;font-weight:600}
.action-circle{width:64px;height:64px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.6rem;cursor:pointer;border:none;transition:.2s}
.action-circle:hover{transform:scale(1.08)}
.btn-decline{background:#ff3b30}
.btn-accept{background:#34c759}
.btn-mute{background:#8e8e93}
.btn-speaker{background:#8e8e93}
.incoming-btns{display:flex;justify-content:space-around;width:100%;max-width:300px}
.slide-hint{color:rgba(255,255,255,.4);font-size:.78rem;margin-top:.5rem}
</style>
</head>
<body>
<nav class="sidebar">
  <div class="sidebar-logo">SafeHer</div>
  <a href="dashboard.php"><span>🏠</span> Dashboard</a>
  <a href="safemap.php"><span>🗺️</span> Safe Zone Map</a>
  <a href="fakecall.php" class="active"><span>📞</span> Fake Call</a>
  <a href="incidents.php"><span>📋</span> Report Incident</a>
  <a href="resources.php"><span>📞</span> Helplines</a>
  <div style="margin-top:auto"><a href="../api/logout.php"><span>🚪</span> Sign Out</a></div>
</nav>

<div class="main">
  <div class="content">
    <h1>📞 Fake Call</h1>
    <p class="sub">Simulate an incoming call to safely escape uncomfortable situations. Customize the caller and set a delay.</p>

    <div class="setup-card">
      <h3>📋 Setup Your Fake Call</h3>
      <label>Caller Name</label>
      <input type="text" id="caller-name" value="Mom" placeholder="Who should be calling?">
      <label>Caller Number</label>
      <input type="text" id="caller-num" value="+91 98765 XXXXX" placeholder="Phone number to display">
      <label>Delay Before Call Rings</label>
      <div class="delay-btns">
        <button class="delay-btn sel" onclick="setDelay(0,this)">Now</button>
        <button class="delay-btn" onclick="setDelay(5,this)">5 sec</button>
        <button class="delay-btn" onclick="setDelay(10,this)">10 sec</button>
        <button class="delay-btn" onclick="setDelay(30,this)">30 sec</button>
        <button class="delay-btn" onclick="setDelay(60,this)">1 min</button>
      </div>
      <label>Ringtone Style</label>
      <select id="ring-style">
        <option value="classic">Classic Ring</option>
        <option value="modern">Modern Buzz</option>
        <option value="silent">Silent (vibrate only)</option>
      </select>
      <button class="trigger-btn" id="trigger-btn" onclick="scheduleFakeCall()">
        📞 Schedule Fake Call
      </button>
    </div>

    <div style="background:#fff8f0;border:1px solid rgba(245,166,35,.3);border-radius:16px;padding:1.2rem;font-size:.85rem;color:#92400e">
      💡 <strong>Tip:</strong> Tap "Schedule" and put your phone in your pocket. After the delay, the call will ring loudly — just answer to excuse yourself from any situation!
    </div>
  </div>
</div>

<!-- PHONE CALL OVERLAY -->
<div class="phone-overlay" id="phoneOverlay">
  <!-- Incoming state -->
  <div id="incoming-screen" style="display:flex;flex-direction:column;align-items:center;width:100%">
    <div class="call-status" id="call-status-text">Incoming Call</div>
    <div class="ring-anim" id="caller-avatar">👩</div>
    <div class="caller-name" id="display-name">Mom</div>
    <div class="caller-num" id="display-num">+91 98765 XXXXX</div>
    <div class="call-timer" id="call-timer"></div>
    <div class="incoming-btns" id="incoming-btns">
      <div class="call-action">
        <button class="action-circle btn-decline" onclick="declineCall()">📵</button>
        <span>Decline</span>
      </div>
      <div class="call-action">
        <button class="action-circle btn-accept" onclick="acceptCall()">📞</button>
        <span>Accept</span>
      </div>
    </div>
    <!-- Active call actions (hidden initially) -->
    <div class="call-actions" id="active-btns" style="display:none">
      <div class="call-action">
        <button class="action-circle btn-mute" onclick="toggleMute()">🔇</button>
        <span id="mute-label">Mute</span>
      </div>
      <div class="call-action">
        <button class="action-circle btn-decline" onclick="endCall()">📵</button>
        <span>End</span>
      </div>
      <div class="call-action">
        <button class="action-circle btn-speaker">🔊</button>
        <span>Speaker</span>
      </div>
    </div>
  </div>
</div>

<script>
let selectedDelay = 0;
let callTimer = null;
let callSeconds = 0;
let scheduledCall = null;

function setDelay(sec, btn) {
  selectedDelay = sec;
  document.querySelectorAll('.delay-btn').forEach(b => b.classList.remove('sel'));
  btn.classList.add('sel');
}

function scheduleFakeCall() {
  const btn = document.getElementById('trigger-btn');
  const name = document.getElementById('caller-name').value || 'Mom';
  const num  = document.getElementById('caller-num').value  || '+91 XXXXX XXXXX';
  document.getElementById('display-name').textContent = name;
  document.getElementById('display-num').textContent  = num;

  if (selectedDelay === 0) {
    showIncomingCall();
    return;
  }

  btn.disabled = true;
  btn.textContent = `⏱ Calling in ${selectedDelay}s…`;
  let remaining = selectedDelay;
  scheduledCall = setInterval(() => {
    remaining--;
    btn.textContent = `⏱ Calling in ${remaining}s…`;
    if (remaining <= 0) {
      clearInterval(scheduledCall);
      btn.disabled = false;
      btn.innerHTML = '📞 Schedule Fake Call';
      showIncomingCall();
    }
  }, 1000);
}

function showIncomingCall() {
  document.getElementById('phoneOverlay').classList.add('show');
  document.getElementById('call-status-text').textContent = 'Incoming Call';
  document.getElementById('incoming-btns').style.display  = 'flex';
  document.getElementById('active-btns').style.display    = 'none';
  document.getElementById('call-timer').textContent       = '';
  playRingtone();
}

function acceptCall() {
  stopRingtone();
  document.getElementById('call-status-text').textContent = 'Connected';
  document.getElementById('incoming-btns').style.display  = 'none';
  document.getElementById('active-btns').style.display    = 'flex';
  document.getElementById('ring-anim') && document.getElementById('ring-anim')?.style && (document.getElementById('caller-avatar').style.animation = 'none');
  callSeconds = 0;
  callTimer = setInterval(() => {
    callSeconds++;
    const m = String(Math.floor(callSeconds/60)).padStart(2,'0');
    const s = String(callSeconds%60).padStart(2,'0');
    document.getElementById('call-timer').textContent = m + ':' + s;
  }, 1000);
}

function declineCall() { endCall(); }
function endCall() {
  stopRingtone();
  clearInterval(callTimer);
  document.getElementById('phoneOverlay').classList.remove('show');
}

let audioCtx = null;
let gainNode = null;
let oscNodes = [];
let ringInterval = null;

function playRingtone() {
  const style = document.getElementById('ring-style').value;
  if (style === 'silent') return;
  try {
    audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    gainNode = audioCtx.createGain();
    gainNode.connect(audioCtx.destination);
    gainNode.gain.value = 0.3;

    function ring() {
      if (!audioCtx) return;
      const osc = audioCtx.createOscillator();
      osc.connect(gainNode);
      const freq = style === 'classic' ? [440,880] : [600,900];
      osc.frequency.value = freq[0];
      osc.start();
      setTimeout(() => { try { osc.frequency.value = freq[1]; } catch(e) {} }, 200);
      setTimeout(() => { try { osc.stop(); } catch(e) {} }, 500);
    }
    ring();
    ringInterval = setInterval(ring, 1500);
  } catch(e) { console.log('Audio not available'); }
}

function stopRingtone() {
  clearInterval(ringInterval);
  try { if (audioCtx) { audioCtx.close(); audioCtx = null; } } catch(e) {}
}

function toggleMute() {
  if (gainNode) {
    gainNode.gain.value = gainNode.gain.value > 0 ? 0 : 0.3;
    document.getElementById('mute-label').textContent = gainNode.gain.value === 0 ? 'Unmute' : 'Mute';
  }
}
</script>
</body>
</html>
