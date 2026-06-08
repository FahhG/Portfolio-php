<?php
// 1. Démarrage de la session et protection de la page
session_start();
require_once '../../config/connexion.php';

// Vérification : si l'admin n'est pas connecté, on le dégage
if (!isset($_SESSION['admin_connecte'])) {
    header("Location: ../connexion.php");
    exit();
}

// 2. Récupération des projets pour le tableau
// Utilisation de query simple car il n'y a pas de variable utilisateur ici
$projets = $bdd->query("SELECT * FROM projets ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des projets</title>
</head>
<body>
    <h1>Liste des projets</h1>
    
    <a href="ajouter.php">+ Ajouter un nouveau projet</a>
    <br><br>

    <table border="1">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($projets as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['titre']) ?></td>
                    <td>
                        <a href="modifier.php?id=<?= $p['id'] ?>">Modifier</a>
                        
                        <form method="POST" action="supprimer.php" style="display:inline;" onsubmit="return confirm('Confirmer la suppression définitive ?')">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>