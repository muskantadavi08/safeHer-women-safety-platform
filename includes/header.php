<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' — ' . APP_NAME : APP_NAME; ?></title>
    <meta name="description" content="SafeHer - Women Safety Platform with SOS Alerts, Emergency Contacts & Safety Resources">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/main.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛡️</text></svg>">
</head>
<body>

<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="<?php echo APP_URL; ?>" class="nav-logo">
            <span class="logo-icon">🛡️</span>
            <span class="logo-text">SafeHer</span>
        </a>

        <div class="nav-links" id="navLinks">
            <a href="<?php echo APP_URL; ?>" class="nav-link">Home</a>
            <a href="<?php echo APP_URL; ?>/pages/helplines.php" class="nav-link">Helplines</a>
            <a href="<?php echo APP_URL; ?>/pages/safety-tips.php" class="nav-link">Safety Tips</a>
            <a href="<?php echo APP_URL; ?>/pages/report.php" class="nav-link">Report Incident</a>
            <?php if (isLoggedIn()): ?>
                <a href="<?php echo APP_URL; ?>/pages/dashboard.php" class="nav-link">Dashboard</a>
                <a href="<?php echo APP_URL; ?>/pages/sos.php" class="btn-sos-nav">🆘 SOS</a>
                <a href="<?php echo APP_URL; ?>/pages/logout.php" class="btn-nav-outline">Logout</a>
            <?php else: ?>
                <a href="<?php echo APP_URL; ?>/pages/login.php" class="btn-nav-outline">Login</a>
                <a href="<?php echo APP_URL; ?>/pages/register.php" class="btn-nav-filled">Register</a>
            <?php endif; ?>
        </div>

        <button class="hamburger" id="hamburger" aria-label="Toggle Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<main class="main-content">
