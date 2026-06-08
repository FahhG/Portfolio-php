<?php
// Utilisation du fichier de vérification centralisée
require_once '../verif.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification CSRF
    if (isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
        
        // Sécurisation : Vérifier que les champs ne sont pas vides
        if (!empty($_POST['prenom']) && !empty($_POST['email']) && !empty($_POST['mot_de_passe'])) {
            
            // Hachage sécurisé (Exigence pro)
            $password_hash = password_hash($_POST['mot_de_passe'], PASSWORD_BCRYPT);
            
            // Insertion préparée (Exigence pro)
            $sql = "INSERT INTO administrateurs (prenom, nom, email, mot_de_passe) VALUES (?, ?, ?, ?)";
            $stmt = $bdd->prepare($sql);
            $stmt->execute([
                $_POST['prenom'], 
                $_POST['nom'], 
                $_POST['email'], 
                $password_hash
            ]);
            
            header("Location: index.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<body>
    <h1>Ajouter un administrateur</h1>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        
        <input type="text" name="prenom" required placeholder="Prénom">
        <input type="text" name="nom" required placeholder="Nom">
        <input type="email" name="email" required placeholder="Email">
        <input type="password" name="mot_de_passe" required placeholder="Mot de passe">
        
        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>