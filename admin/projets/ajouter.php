<?php
session_start();
require_once '../../config/connexion.php';

// Sécurité : Vérification de la session
if (!isset($_SESSION['admin_connecte'])) { exit("Accès refusé"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Protection CSRF (OBLIGATOIRE selon tes consignes)
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Erreur de sécurité : Jeton CSRF invalide.");
    }

    // 2. Traitement de l'image
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    
    if (in_array($ext, $allowed)) {
        $nom_unique = uniqid('proj_') . '.' . $ext;
        if (move_uploaded_file($_FILES['image']['tmp_name'], '../../images/projets/' . $nom_unique)) {
            
            // 3. Insertion sécurisée avec Prepared Statements
            $sql = "INSERT INTO projets (titre, description, technologies, lien, image) VALUES (?, ?, ?, ?, ?)";
            $stmt = $bdd->prepare($sql);
            $stmt->execute([
                $_POST['titre'], 
                $_POST['description'], 
                $_POST['tech'], 
                $_POST['lien'], 
                $nom_unique
            ]);
            
            header("Location: index.php");
            exit();
        }
    } else {
        $erreur = "Format d'image non autorisé.";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    
    <input type="text" name="titre" placeholder="Titre" required>
    <textarea name="description" placeholder="Description"></textarea>
    <input type="text" name="tech" placeholder="Technologies">
    <input type="url" name="lien" placeholder="Lien externe">
    <input type="file" name="image" accept="image/*" required>
    
    <button type="submit">Créer le projet</button>
</form>