<?php
require_once __DIR__.'/inc/config.php';
require_once __DIR__.'/inc/functions.php';
require_login();

$user = $_SESSION['user'];
$ip = $_POST['ip'] ?? $_SERVER['REMOTE_ADDR'];

// Check daily limit for non-admins
if (!is_admin()) {
    $count = user_daily_count($user['id']);
    if ($count >= DAILY_LIMIT) {
        $_SESSION['flash_error'] = "Limite quotidienne atteinte.";
        header('Location: dashboard.php');
        exit;
    }
}

try {
    add_whitelist_entry($user['id'], $ip, "Requested via UI by user {$user['email']}");
    $_SESSION['flash_success'] = "IP $ip ajoutée au proxy et Squid rechargé.";
} catch (Exception $e) {
    $_SESSION['flash_error'] = "Erreur: ". $e->getMessage();
}

header('Location: dashboard.php');
exit;
