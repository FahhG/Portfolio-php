<?php
// admin/logout.php
require_once('../fonctions.php');

// Destruction propre de la session
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="3;url=login.php">
    <title>Déconnexion</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Centrage et style spécifique pour la page de déconnexion */
        body { display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .logout-box { text-align: center; padding: 40px; background: rgba(255,255,255,0.05); border-radius: 15px; }
    </style>
</head>
<body>
    <div class="logout-box">
        <h2>Déconnexion réussie</h2>
        <p>Vous avez été déconnecté de l'espace administration.</p>
        <a href="login.php" style="color: #00f3ff;">Retourner à la page de connexion</a>
    </div>
</body>
</html>