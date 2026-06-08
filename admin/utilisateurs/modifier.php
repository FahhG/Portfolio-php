<?php
// 1. Protection centralisée (le fichier verif.php créé précédemment)
require_once '../verif.php';

// 2. Récupération sécurisée de l'ID
if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }
$id = $_GET['id'];

// 3. Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification CSRF obligatoire (Exigence majeure)
    if (isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
        
        if (!empty($_POST['mot_de_passe'])) {
            $hash = password_hash($_POST['mot_de_passe'], PASSWORD_BCRYPT);
            $sql = "UPDATE administrateurs SET prenom=?, nom=?, email=?, mot_de_passe=? WHERE id=?";
            $bdd->prepare($sql)->execute([$_POST['prenom'], $_POST['nom'], $_POST['email'], $hash, $id]);
        } else {
            $sql = "UPDATE administrateurs SET prenom=?, nom=?, email=? WHERE id=?";
            $bdd->prepare($sql)->execute([$_POST['prenom'], $_POST['nom'], $_POST['email'], $id]);
        }
        header("Location: index.php");
        exit();
    }
}

// 4. Récupération des données pour le formulaire
$stmt = $bdd->prepare("SELECT * FROM administrateurs WHERE id = ?");
$stmt->execute([$id]);
$a = $stmt->fetch();
?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    
    <input type="text" name="prenom" value="<?= htmlspecialchars($a['prenom']) ?>" required>
    <input type="text" name="nom" value="<?= htmlspecialchars($a['nom']) ?>" required>
    <input type="email" name="email" value="<?= htmlspecialchars($a['email']) ?>" required>
    
    <p>Laisser vide pour ne pas changer le mot de passe</p>
    <input type="password" name="mot_de_passe" placeholder="Nouveau mot de passe">
    
    <button type="submit">Enregistrer les modifications</button>
</form>