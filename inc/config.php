<?php
// config.php
session_start();

define('DB_HOST','127.0.0.1');
define('DB_NAME','proxy_ui');
define('DB_USER','proxy_user');   // crée un user MySQL limité
define('DB_PASS','REPLACE_WITH_STRONG_PASSWORD');

define('DAILY_LIMIT', 3); // nombre d'ajouts whitelist / jour pour utilisateurs normaux

// Squid whitelist file géré par l'UI
define('SQUID_WHITELIST_FILE', '/etc/squid/whitelist_from_ui.conf');
define('SQUID_RELOAD_CMD', '/bin/systemctl reload squid'); // autorisé via sudoers

// Create PDO
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    die("DB error: ".$e->getMessage());
}

// helper: current user
function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

function is_admin() {
    return (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin');
}
