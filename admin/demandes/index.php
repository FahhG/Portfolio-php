<?php
require_once '../verif.php'; // Sécurité centralisée

$demandes = $bdd->query("SELECT * FROM demandes_projet ORDER BY date_creation DESC")->fetchAll();
?>
<h1>Demandes de projets reçues</h1>
<table border="1">
    <tr><th>Nom</th><th>Email</th><th>Message</th><th>Actions</th></tr>
    <?php foreach ($demandes as $d): ?>
    <tr>
        <td><?= htmlspecialchars($d['nom']) ?></td>
        <td><?= htmlspecialchars($d['email']) ?></td>
        <td><?= htmlspecialchars($d['message']) ?></td>
        <td>
            <form method="POST" action="supprimer.php" onsubmit="return confirm('Confirmer la suppression ?')">
                <input type="hidden" name="id" value="<?= $d['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <button type="submit">Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>