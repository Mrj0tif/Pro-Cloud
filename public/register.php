<?php
require_once __DIR__.'/inc/config.php';
require_once __DIR__.'/inc/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $name = trim($_POST['display_name'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($pass) >= 6) {
        if (find_user_by_email($email)) {
            $error = "Email déjà utilisé.";
        } else {
            $id = create_user($email,$pass,$name,'user');
            // auto login
            $user = find_user_by_email($email);
            unset($user['password_hash']);
            $_SESSION['user'] = $user;
            header('Location: dashboard.php');
            exit;
        }
    } else {
        $error = "Donnée invalide ou mot de passe trop court (>=6).";
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Inscription</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="login-card">
  <h1>Inscription</h1>
  <?php if(!empty($error)): ?><div class="alert"><?=htmlspecialchars($error)?></div><?php endif; ?>
  <form method="post" action="">
    <label>Nom d'affichage<input name="display_name" required></label>
    <label>Email<input type="email" name="email" required></label>
    <label>Mot de passe<input type="password" name="password" required></label>
    <button type="submit">Créer un compte</button>
  </form>
  <p>Tu as un compte ? <a href="login.php">Connexion</a></p>
</div>
</body>
</html>
