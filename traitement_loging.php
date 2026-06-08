<?php
// traitement_login.php
require_once 'fonctions.php';
require_once 'config/connexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

// 1. Vérification CSRF OBLIGATOIRE
if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
    $_SESSION['login_erreur'] = "Erreur de sécurité : session expirée.";
    header('Location: login.php');
    exit();
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['login_erreur'] = "Veuillez remplir tous les champs.";
    header('Location: login.php');
    exit();
}

try {
    $sql = "SELECT * FROM administrateurs WHERE email = :email";
    $stmt = $bdd->prepare($sql);
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['mot_de_passe'])) {
        session_regenerate_id(true); // Sécurité contre fixation de session
        $_SESSION['admin_connecte'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nom'] = $admin['prenom'] . ' ' . $admin['nom'];
        header('Location: dashboard.php');
        exit();
    } else {
        $_SESSION['login_erreur'] = "Identifiants incorrects.";
        header('Location: login.php');
        exit();
    }
} catch (PDOException $e) {
    error_log("Erreur Login : " . $e->getMessage());
    $_SESSION['login_erreur'] = "Erreur technique.";
    header('Location: login.php');
    exit();
}