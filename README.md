# SafeHer — Women Safety Website
## PHP + MySQL + SMS Alert System

### 🚀 Quick Setup

1. **Create database**
   ```bash
   mysql -u root -p < database.sql
   ```

2. **Configure** `includes/config.php`
   - Set DB credentials
   - Add SMS gateway API key (Fast2SMS or Twilio)

3. **Deploy** to Apache/XAMPP at `htdocs/women-safety/`

4. **Create admin account**
   ```php
   $hash = password_hash('YourPassword', PASSWORD_BCRYPT);
   // Insert into admins table
   ```

---

### 📁 Project Structure
```
women-safety/
├── index.php              # Homepage
├── database.sql           # MySQL schema + seed data
├── .htaccess              # Security rules
├── includes/
│   ├── config.php         # App configuration
│   ├── db.php             # PDO database singleton
│   ├── auth.php           # Registration, login, session
│   └── sms.php            # SMS via Fast2SMS / Twilio
├── pages/
│   ├── register.php       # User registration
│   ├── login.php          # Login page
│   ├── dashboard.php      # Main dashboard + SOS button
│   ├── incidents.php      # Report incident (anonymous)
│   ├── resources.php      # Helplines & resources
│   └── profile.php        # Edit profile
├── api/
│   ├── sos.php            # POST: trigger SOS + send SMS
│   ├── contacts.php       # GET/POST/DELETE: emergency contacts
│   ├── incidents.php      # POST: submit incident report
│   ├── auth.php           # POST: register/login/logout
│   └── logout.php         # Logout redirect
└── admin/
    ├── index.php           # Admin dashboard (stats + logs)
    ├── login.php           # Admin login
    └── logout.php          # Admin logout
```

---

### 📱 SMS Gateway Setup

#### Option A — Fast2SMS (India, Recommended)
1. Register at https://fast2sms.com
2. Get API key from dashboard
3. Set `FAST2SMS_API_KEY` in `config.php`
4. Set `USE_FAST2SMS = true`

#### Option B — Twilio (International)
1. Sign up at https://twilio.com
2. Get Account SID, Auth Token, phone number
3. Set Twilio constants in `config.php`
4. Set `USE_FAST2SMS = false`

---

### 🔐 Security Notes
- All passwords use BCrypt (cost 12)
- PDO prepared statements prevent SQL injection
- Session-based authentication with HttpOnly cookies
- .htaccess blocks direct access to .sql and .env files
- Run on HTTPS in production

---

### 🆘 Features
- **SOS Button** — One tap sends GPS location via SMS to all emergency contacts
- **Emergency Contacts** — Add/remove trusted contacts with primary flag
- **SMS Alerts** — Powered by Fast2SMS (India) or Twilio
- **Incident Reporting** — Anonymous/named incident submission
- **Safe Zone Map** — (DB ready, map integration via Google Maps API)
- **Helplines** — National women safety numbers seeded
- **Admin Panel** — Monitor alerts, SMS logs, users, incidents

---

### ✅ All Pages & Features

| Page | Path | Description |
|------|------|-------------|
| Homepage | `/index.php` | Landing page with helplines |
| Register | `/pages/register.php` | User registration |
| Login | `/pages/login.php` | User login |
| Dashboard | `/pages/dashboard.php` | SOS button, contacts, alert history |
| Safe Zone Map | `/pages/safemap.php` | Leaflet map, click to add zones |
| Fake Call | `/pages/fakecall.php` | Simulate incoming call with ringtone |
| Report Incident | `/pages/incidents.php` | Anonymous incident reporting |
| Helplines | `/pages/resources.php` | National emergency numbers |
| Profile | `/pages/profile.php` | Edit personal info & blood group |
| **Admin Dashboard** | `/admin/index.php` | Stats, recent alerts & SMS logs |
| **Admin Users** | `/admin/users.php` | Manage/suspend users |
| **Admin Alerts** | `/admin/alerts.php` | View & update SOS alert status |
| **Admin SMS Logs** | `/admin/sms_logs.php` | Full SMS delivery log |
| **Admin Incidents** | `/admin/incidents.php` | Review & resolve incident reports |
| **Admin Analytics** | `/admin/charts.php` | Chart.js powered charts |

### API Endpoints
| Method | Endpoint | Purpose |
|--------|----------|---------|
| POST | `/api/sos.php` | Trigger SOS + send SMS |
| GET/POST/DELETE | `/api/contacts.php` | Emergency contact CRUD |
| POST | `/api/incidents.php` | Submit incident report |
| POST/GET | `/api/safezones.php` | Safe zone CRUD |
| GET | `/api/stats.php` | Admin analytics data |
| ANY | `/api/auth.php` | Register / login |
| GET | `/api/logout.php` | End session |
