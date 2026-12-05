// SafeHer — Main JavaScript

document.addEventListener('DOMContentLoaded', function () {

    // ========== NAVBAR SCROLL ==========
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 30);
        });
    }

    // ========== HAMBURGER MENU ==========
    const hamburger = document.getElementById('hamburger');
    const navLinks  = document.getElementById('navLinks');
    if (hamburger && navLinks) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });
    }

    // ========== AUTO-HIDE ALERTS ==========
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // ========== ANIMATE ON SCROLL ==========
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.feature-card, .tip-card, .helpline-card, .dash-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });

    // ========== SOS BUTTON ==========
    const sosBigBtn = document.getElementById('sosBigBtn');
    if (sosBigBtn) {
        let countdown = null;
        let countdownTime = 5;
        const countdownEl = document.getElementById('sosCountdown');
        const sosStatus   = document.getElementById('sosStatus');

        sosBigBtn.addEventListener('click', function () {
            if (countdown) {
                clearInterval(countdown);
                countdown = null;
                countdownTime = 5;
                sosBigBtn.querySelector('.sos-label').textContent = 'SOS';
                sosBigBtn.querySelector('.sos-sublabel').textContent = 'HOLD TO ACTIVATE';
                if (countdownEl) countdownEl.textContent = '';
                return;
            }

            countdownTime = 5;
            if (countdownEl) countdownEl.textContent = `Sending in ${countdownTime}...`;

            countdown = setInterval(() => {
                countdownTime--;
                if (countdownTime > 0) {
                    if (countdownEl) countdownEl.textContent = `Sending in ${countdownTime}...`;
                } else {
                    clearInterval(countdown);
                    countdown = null;
                    triggerSOS();
                }
            }, 1000);
        });

        function triggerSOS() {
            sosBigBtn.disabled = true;
            sosBigBtn.querySelector('.sos-label').textContent = '📡';
            sosBigBtn.querySelector('.sos-sublabel').textContent = 'SENDING...';
            if (countdownEl) countdownEl.textContent = 'Locating you...';

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (pos) => sendSOS(pos.coords.latitude, pos.coords.longitude),
                    ()    => sendSOS(null, null)
                );
            } else {
                sendSOS(null, null);
            }
        }

        function sendSOS(lat, lng) {
            fetch(window.APP_URL + '/api/sos.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    latitude:  lat,
                    longitude: lng,
                    csrf_token: document.querySelector('meta[name="csrf-token"]')?.content || ''
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    if (countdownEl) countdownEl.textContent = '✅ Alert sent to ' + (data.sms_count || 0) + ' contacts!';
                    sosBigBtn.style.background = 'linear-gradient(135deg, #2E7D32, #1B5E20)';
                    sosBigBtn.querySelector('.sos-label').textContent = '✅';
                    sosBigBtn.querySelector('.sos-sublabel').textContent = 'SENT!';
                    if (sosStatus) sosStatus.innerHTML = `<div class="alert alert-success">🆘 SOS Alert sent! SMS delivered to ${data.sms_count} contacts.</div>`;
                } else {
                    if (countdownEl) countdownEl.textContent = '❌ Failed. Try again.';
                    sosBigBtn.disabled = false;
                    sosBigBtn.querySelector('.sos-label').textContent = '🆘';
                    sosBigBtn.querySelector('.sos-sublabel').textContent = 'TRY AGAIN';
                }
            })
            .catch(() => {
                if (countdownEl) countdownEl.textContent = '❌ Network error.';
                sosBigBtn.disabled = false;
            });
        }
    }

    // ========== EMERGENCY CONTACT DELETE CONFIRM ==========
    document.querySelectorAll('.btn-delete-contact').forEach(btn => {
        btn.addEventListener('click', (e) => {
            if (!confirm('Are you sure you want to remove this emergency contact?')) {
                e.preventDefault();
            }
        });
    });

    // ========== PHONE FORMAT ==========
    document.querySelectorAll('input[type="tel"]').forEach(el => {
        el.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9+\-\s()]/g, '');
        });
    });

    // ========== COPY TO CLIPBOARD ==========
    document.querySelectorAll('.copy-phone').forEach(btn => {
        btn.addEventListener('click', function () {
            navigator.clipboard.writeText(this.dataset.phone).then(() => {
                this.textContent = '✅ Copied!';
                setTimeout(() => this.textContent = '📋 Copy', 2000);
            });
        });
    });

});
