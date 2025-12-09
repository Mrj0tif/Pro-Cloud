<?php
require_once __DIR__.'/inc/config.php';
require_once __DIR__.'/inc/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($user = check_password($email, $pass)) {
        $_SESSION['user'] = $user;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Email ou mot de passe invalide.";
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Connexion</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="login-card">
  <h1>Connexion</h1>
  <?php if(!empty($error)): ?><div class="alert"><?=htmlspecialchars($error)?></div><?php endif; ?>
  <form method="post" action="">
    <label>Email<input type="email" name="email" required></label>
    <label>Mot de passe<input type="password" name="password" required></label>
    <button type="submit">Se connecter</button>
  </form>
  <p>Pas de compte ? <a href="register.php">Inscription</a></p>
</div>
</body>
</html>
