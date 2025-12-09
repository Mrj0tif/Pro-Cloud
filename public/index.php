<?php
require_once __DIR__ . '/inc/config.php';

// Si l'utilisateur est déjà connecté → dashboard
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}

// Sinon → page de login
header("Location: login.php");
exit;
