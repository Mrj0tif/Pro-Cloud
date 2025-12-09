<?php
require_once __DIR__.'/inc/config.php';
require_once __DIR__.'/inc/functions.php';
require_login();
$user = $_SESSION['user'];
$today_count = user_daily_count($user['id']);
$remaining = DAILY_LIMIT - $today_count;
$client_ip = $_SERVER['REMOTE_ADDR'];
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Dashboard</title>
<link rel="stylesheet" href="assets/style.css">
<script src="assets/app.js" defer></script>
</head>
<body>
<header class="app-header">
  <div class="brand">Proxy UI</div>
  <div class="header-actions">
    <button id="openDrawer">Ouvrir tiroir</button>
    <a href="logout.php">Déconnexion</a>
  </div>
</header>

<main class="container">
  <h2>Bienvenue, <?=htmlspecialchars($user['display_name'])?></h2>
  <div class="cards">
    <div class="card">
      <h3>Informations</h3>
      <p><b>IP :</b> <?=htmlspecialchars($client_ip)?></p>
      <p><b>Abonnement :</b> <?=htmlspecialchars($user['subscription'] ?? 'free')?></p>
      <p><b>Connexions restantes aujourd'hui :</b> <?=max(0,$remaining)?></p>
    </div>

    <div class="card">
      <h3>Action</h3>
      <p>Tu peux demander que ton IP soit ajoutée au proxy (whitelist). Chaque utilisateur normal est limité à <b><?=DAILY_LIMIT?></b> ajouts par jour.</p>
      <form id="whitelistForm" method="post" action="add_whitelist.php">
        <input type="hidden" name="ip" value="<?=htmlspecialchars($client_ip)?>">
        <button type="submit" <?=($remaining<=0)?'disabled':''?>>Ajouter mon IP dans le proxy</button>
      </form>
    </div>
  </div>

  <?php if (is_admin()): ?>
    <div class="admin-shortcut">
      <a href="admin.php">Panneau admin</a>
    </div>
  <?php endif; ?>

</main>

<!-- Drawer (hidden by default) -->
<div id="drawer" class="drawer">
  <div class="drawer-header">
    <h3>Mon tiroir</h3>
    <button id="closeDrawer">Fermer</button>
  </div>
  <div class="drawer-content">
    <section>
      <h4>Mes infos</h4>
      <p><b>IP:</b> <?=htmlspecialchars($client_ip)?></p>
      <p><b>Connexions restantes aujourd'hui:</b> <?=max(0,$remaining)?></p>
      <p><b>Abonnement:</b> <?=htmlspecialchars($user['subscription'] ?? 'free')?></p>
    </section>

    <section>
      <h4>App Store / Apple generator</h4>
      <!-- on charge l'html uploadé dans un iframe -->
      <iframe src="apple/index.html" style="width:100%;height:420px;border:0;border-radius:12px;"></iframe>
    </section>

    <?php if (is_admin()): ?>
    <section>
      <h4>Panneau admin</h4>
      <p><a href="admin.php">Accéder au panneau admin (gestion comptes, logs, état proxy)</a></p>
    </section>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
