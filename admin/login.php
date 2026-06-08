<?php
require_once('../fonctions.php');
require_once('../config/connexion.php');

if (!empty($_SESSION['admin_connecte'])) { header('Location: dashboard.php'); exit(); }

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
        $erreur = "Session expirée.";
    } else {
        $stmt = $bdd->prepare("SELECT * FROM administrateurs WHERE email = ?");
        $stmt->execute([$_POST['email'] ?? '']);
        $admin = $stmt->fetch();

        if ($admin && password_verify($_POST['password'] ?? '', $admin['mot_de_passe'])) {
            session_regenerate_id(true);
            $_SESSION['admin_connecte'] = true;
            $_SESSION['admin_nom'] = $admin['prenom'] . ' ' . $admin['nom'];
            header('Location: dashboard.php');
            exit();
        } else {
            $erreur = "Identifiants incorrects.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion | Administration</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        body { 
            display: flex; justify-content: center; align-items: center; 
            height: 100vh; margin: 0; background: #050505;
            font-family: 'Poppins', sans-serif;
        }

        .login-card {
            width: 400px; padding: 50px;
            background: #111;
            border: 2px solid #d4af37; /* Gold Border */
            border-radius: 25px;
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.2);
            text-align: center;
        }

        h2 { color: #d4af37; margin-bottom: 30px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; }

        input {
            width: 100%; padding: 15px; margin-bottom: 20px;
            background: #1a1a1a; border: 1px solid #333;
            border-radius: 12px; color: #fff; outline: none;
            transition: 0.4s;
        }

        input:focus { border-color: #007bff; box-shadow: 0 0 10px rgba(0, 123, 255, 0.5); }

        button {
            width: 100%; padding: 15px; border: none; border-radius: 12px;
            background: linear-gradient(45deg, #007bff, #00d4ff); /* Electric Blue */
            color: #fff; font-weight: 600; cursor: pointer;
            transition: 0.4s; text-transform: uppercase; letter-spacing: 1px;
        }

        button:hover { transform: scale(1.02); box-shadow: 0 0 20px rgba(0, 123, 255, 0.6); }

        .error { color: #ff4d4d; margin-top: 15px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Administration</h2>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generer_csrf() ?>">
            <input type="email" name="email" required placeholder="Email">
            <input type="password" name="password" required placeholder="Mot de passe">
            <button type="submit">Se connecter</button>
        </form>
        <?php if ($erreur): ?><p class="error"><?= h($erreur) ?></p><?php endif; ?>
    </div>
</body>
</html>