<?php
// functions.php (requiert config.php)
require_once __DIR__.'/config.php';

function find_user_by_email($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id,email,display_name,role,subscription FROM users WHERE email = :e");
    $stmt->execute([':e'=>$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function create_user($email, $password, $display_name, $role='user') {
    global $pdo;
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (email,password_hash,display_name,role) VALUES (:e,:p,:d,:r)");
    $stmt->execute([':e'=>$email,':p'=>$hash,':d'=>$display_name,':r'=>$role]);
    return $pdo->lastInsertId();
}

function check_password($email, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id,password_hash,email,display_name,role,subscription FROM users WHERE email = :e");
    $stmt->execute([':e'=>$email]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($u && password_verify($password, $u['password_hash'])) {
        unset($u['password_hash']);
        return $u;
    }
    return false;
}

function user_daily_count($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM connections WHERE user_id = :uid AND created_at >= CURDATE()");
    $stmt->execute([':uid'=>$user_id]);
    return (int)$stmt->fetchColumn();
}

function add_whitelist_entry($user_id, $ip, $note = null) {
    global $pdo;
    // validate ip
    if (!filter_var($ip, FILTER_VALIDATE_IP)) throw new Exception("IP invalide");

    // insert connections record
    $stmt = $pdo->prepare("INSERT INTO connections (user_id, ip) VALUES (:uid,:ip)");
    $stmt->execute([':uid'=>$user_id, ':ip'=>$ip]);

    $stmt2 = $pdo->prepare("INSERT INTO whitelist_actions (user_id, ip, action, note) VALUES (:uid,:ip,'add',:note)");
    $stmt2->execute([':uid'=>$user_id, ':ip'=>$ip, ':note'=>$note]);

    // append to squid whitelist file (idempotent check)
    $entry = "acl allowed_from_ui src ".$ip."\n";
    $entry .= "http_access allow allowed_from_ui\n";
    // We'll append only the specific src line; to avoid duplicates, we can check file first
    $wl = @file_get_contents(SQUID_WHITELIST_FILE) ?: '';
    if (strpos($wl, $ip) === false) {
        file_put_contents(SQUID_WHITELIST_FILE, $wl . $entry);
    }

    // reload squid via sudo
    $cmd = escapeshellcmd('sudo '.SQUID_RELOAD_CMD);
    exec($cmd . ' 2>&1', $out, $rc);
    if ($rc !== 0) {
        throw new Exception("Reload squid failed: ".implode("\n",$out));
    }
    return true;
}

function remove_whitelist_entry($user_id, $ip, $note = null) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO whitelist_actions (user_id, ip, action, note) VALUES (:uid,:ip,'remove',:note)");
    $stmt->execute([':uid'=>$user_id, ':ip'=>$ip, ':note'=>$note]);

    // Remove lines containing that ip from file
    $wl = @file_get_contents(SQUID_WHITELIST_FILE) ?: '';
    $new = preg_replace("/^.*".preg_quote($ip, '/').".*\\n?/m", '', $wl);
    file_put_contents(SQUID_WHITELIST_FILE, $new);

    // reload squid
    $cmd = escapeshellcmd('sudo '.SQUID_RELOAD_CMD);
    exec($cmd . ' 2>&1', $out, $rc);
    if ($rc !== 0) {
        throw new Exception("Reload squid failed: ".implode("\n",$out));
    }
    return true;
}
