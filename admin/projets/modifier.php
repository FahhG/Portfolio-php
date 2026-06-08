<?php
session_start();
require_once '../../config/connexion.php';

// 1. Sécurité : Vérification de la session et récupération de l'ID
if (!isset($_SESSION['admin_connecte'])) exit("Accès refusé");
if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }

$id = $_GET['id'];

// 2. Traitement du formulaire (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Erreur de sécurité : Jeton invalide.");
    }

    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $tech = $_POST['tech'];
    $lien = $_POST['lien'];

    // Gestion de la nouvelle image
    if (!empty($_FILES['image']['name'])) {
        // Récupérer l'ancienne image pour la supprimer
        $stmt = $bdd->prepare("SELECT image FROM projets WHERE id = ?");
        $stmt->execute([$id]);
        $old_img = $stmt->fetchColumn();
        if ($old_img && file_exists('../../images/projets/' . $old_img)) {
            unlink('../../images/projets/' . $old_img);
        }

        // Upload de la nouvelle
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $nom_unique = uniqid('proj_') . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../../images/projets/' . $nom_unique);
        
        // Update avec image
        $sql = "UPDATE projets SET titre=?, description=?, technologies=?, lien=?, image=? WHERE id=?";
        $bdd->prepare($sql)->execute([$titre, $description, $tech, $lien, $nom_unique, $id]);
    } else {
        // Update sans changer l'image
        $sql = "UPDATE projets SET titre=?, description=?, technologies=?, lien=? WHERE id=?";
        $bdd->prepare($sql)->execute([$titre, $description, $tech, $lien, $id]);
    }
    header("Location: index.php");
    exit();
}

// 3. Récupération des données pour pré-remplir le formulaire
$stmt = $bdd->prepare("SELECT * FROM projets WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();
?>

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    
    <input type="text" name="titre" value="<?= htmlspecialchars($p['titre']) ?>" required>
    <textarea name="description"><?= htmlspecialchars($p['description']) ?></textarea>
    <input type="text" name="tech" value="<?= htmlspecialchars($p['technologies']) ?>">
    <input type="url" name="lien" value="<?= htmlspecialchars($p['lien']) ?>">
    
    <p>Image actuelle : <img src="../../images/projets/<?= $p['image'] ?>" width="100"></p>
    <input type="file" name="image" accept="image/*">
    
    <button type="submit">Enregistrer les modifications</button>
</form>