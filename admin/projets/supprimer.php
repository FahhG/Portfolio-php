<?php
session_start();
require_once '../../config/connexion.php';

// 1. Vérification de la session admin (indispensable)
if (!isset($_SESSION['admin_connecte'])) {
    header("Location: ../connexion.php");
    exit();
}

// 2. Vérification de la méthode POST et du jeton CSRF (Exigence majeure)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
    
    $id = $_POST['id'];
    
    // 3. Récupérer le nom de l'image pour la supprimer du dossier avant de supprimer la ligne
    $stmt = $bdd->prepare("SELECT image FROM projets WHERE id = ?");
    $stmt->execute([$id]);
    $projet = $stmt->fetch();
    
    if ($projet) {
        // Suppression du fichier physique si il existe
        $chemin_image = '../../images/projets/' . $projet['image'];
        if (file_exists($chemin_image)) {
            unlink($chemin_image);
        }
        
        // 4. Suppression de l'entrée dans la base de données
        $stmt_delete = $bdd->prepare("DELETE FROM projets WHERE id = ?");
        $stmt_delete->execute([$id]);
    }
}

// 5. Redirection finale
header("Location: index.php");
exit();