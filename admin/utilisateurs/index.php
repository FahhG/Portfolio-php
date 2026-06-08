<?php
// Utilisation du fichier de vérification centralisée pour une sécurité totale
require_once '../verif.php'; 

// Récupération des administrateurs
$admins = $bdd->query("SELECT id, prenom, nom, email, date_creation FROM administrateurs ORDER BY date_creation DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des administrateurs</title>
</head>
<body>

    <h1>Gestion des administrateurs</h1>
    <a href="ajouter.php">+ Ajouter un administrateur</a>
    <br><br>

    <table border="1">
        <thead>
            <tr>
                <th>Prénom</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($admins as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a['prenom']) ?></td>
                <td><?= htmlspecialchars($a['nom']) ?></td>
                <td><?= htmlspecialchars($a['email']) ?></td>
                <td>
                    <a href="modifier.php?id=<?= $a['id'] ?>">Modifier</a>
                    
                    <form method="POST" action="supprimer.php" style="display:inline;" onsubmit="return confirm('Confirmer la suppression définitive de cet administrateur ?')">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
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