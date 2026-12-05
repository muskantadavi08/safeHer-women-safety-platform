-- ============================================================
-- Women Safety Website - MySQL Database Schema
-- ============================================================
CREATE DATABASE IF NOT EXISTS women_safety_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE women_safety_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    profile_photo VARCHAR(255) DEFAULT NULL,
    blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') DEFAULT NULL,
    address TEXT DEFAULT NULL,
    city VARCHAR(80) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS emergency_contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    contact_name VARCHAR(120) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    relationship VARCHAR(60) DEFAULT NULL,
    is_primary TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sos_alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    latitude DECIMAL(10,7) DEFAULT NULL,
    longitude DECIMAL(10,7) DEFAULT NULL,
    address_text TEXT DEFAULT NULL,
    message TEXT DEFAULT NULL,
    status ENUM('sent','acknowledged','resolved','false_alarm') NOT NULL DEFAULT 'sent',
    alert_type ENUM('sos','panic','fake_call','follow_me') NOT NULL DEFAULT 'sos',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    resolved_at DATETIME DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sms_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alert_id INT DEFAULT NULL,
    user_id INT NOT NULL,
    recipient_phone VARCHAR(20) NOT NULL,
    message_body TEXT NOT NULL,
    gateway_sid VARCHAR(120) DEFAULT NULL,
    status ENUM('queued','sent','delivered','failed') NOT NULL DEFAULT 'queued',
    sent_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (alert_id) REFERENCES sos_alerts(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS safe_zones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    added_by INT DEFAULT NULL,
    zone_name VARCHAR(180) NOT NULL,
    zone_type ENUM('safe','unsafe','police','hospital','shelter') NOT NULL DEFAULT 'safe',
    latitude DECIMAL(10,7) NOT NULL,
    longitude DECIMAL(10,7) NOT NULL,
    description TEXT DEFAULT NULL,
    verified TINYINT(1) NOT NULL DEFAULT 0,
    upvotes INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS incidents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reported_by INT DEFAULT NULL,
    incident_type VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    latitude DECIMAL(10,7) DEFAULT NULL,
    longitude DECIMAL(10,7) DEFAULT NULL,
    location_text VARCHAR(255) DEFAULT NULL,
    is_anonymous TINYINT(1) NOT NULL DEFAULT 1,
    status ENUM('pending','reviewed','resolved') NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reported_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    email VARCHAR(180) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('super_admin','admin','moderator') NOT NULL DEFAULT 'admin',
    last_login DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS resources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    category ENUM('helpline','shelter','legal','medical','counseling','police') NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    email VARCHAR(180) DEFAULT NULL,
    website VARCHAR(255) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    city VARCHAR(80) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    is_24x7 TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO resources (title, category, phone, description, is_24x7) VALUES
('Women Helpline (National)', 'helpline', '1091', 'National emergency helpline for women', 1),
('Police Emergency', 'helpline', '100', 'Police emergency number', 1),
('Ambulance', 'helpline', '108', 'Emergency medical services', 1),
('Childline India', 'helpline', '1098', 'Help for children in distress', 1),
('Domestic Violence Helpline', 'helpline', '181', 'Support for domestic violence survivors', 1),
('Cyber Crime Helpline', 'helpline', '1930', 'Report cyber crimes including online harassment', 1);
