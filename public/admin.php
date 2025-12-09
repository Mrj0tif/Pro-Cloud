<?php
require_once __DIR__.'/inc/config.php';
require_once __DIR__.'/inc/functions.php';
require_login();
if (!is_admin()) {
  http_response_code(403);
  echo "Accès refusé";
  exit;
}
global $pdo;

// actions : promote / delete / create
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['promote']) && isset($_POST['user_id'])) {
    $stmt = $pdo->prepare("UPDATE users SET role='admin' WHERE id=:id");
    $stmt->execute([':id'=>$_POST['user_id']]);
  }
  if (isset($_POST['delete']) && isset($_POST['user_id'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=:id");
    $stmt->execute([':id'=>$_POST['user_id']]);
  }
  if (isset($_POST['create'])) {
    $email = $_POST['email']; $name = $_POST['display_name']; $pass = $_POST['password'];
    create_user($email,$pass,$name,'user');
  }
}

// fetch users
$stmt = $pdo->query("SELECT id,email,display_name,role,created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// read squid status & logs (via sudo)
$status_out = [];
exec('sudo /bin/systemctl status squid --no-pager 2>&1', $status_out, $status_rc);
$access_log = [];
exec('sudo /usr/bin/tail -n 200 /var/log/squid/access.log 2>&1', $access_log);
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Admin</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="app-header"><div class="brand">Admin</div><div><a href="dashboard.php">Retour</a></div></header>
<main class="container">
  <h2>Gestion des utilisateurs</h2>
  <table class="users">
    <thead><tr><th>ID</th><th>Email</th><th>Nom</th><th>Role</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach($users as $u): ?>
      <tr>
        <td><?=htmlspecialchars($u['id'])?></td>
        <td><?=htmlspecialchars($u['email'])?></td>
        <td><?=htmlspecialchars($u['display_name'])?></td>
        <td><?=htmlspecialchars($u['role'])?></td>
        <td>
          <form method="post" style="display:inline">
            <input type="hidden" name="user_id" value="<?=htmlspecialchars($u['id'])?>">
            <?php if ($u['role'] !== 'admin'): ?>
              <button name="promote" value="1">Promouvoir</button>
            <?php endif; ?>
            <button name="delete" value="1" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h3>Créer un utilisateur</h3>
  <form method="post">
    <input name="display_name" placeholder="Nom" required>
    <input name="email" placeholder="Email" type="email" required>
    <input name="password" placeholder="Mot de passe" type="password" required>
    <button name="create" value="1">Créer</button>
  </form>

  <h3>Squid status</h3>
  <pre><?=htmlspecialchars(implode("\n",$status_out))?></pre>

  <h3>Logs d'accès Squid (200 dernières lignes)</h3>
  <pre style="max-height:360px;overflow:auto;background:#0f1720;color:#d6e6ff;padding:12px;border-radius:8px;"><?=htmlspecialchars(implode("\n",$access_log))?></pre>

</main>
</body>
</html>
