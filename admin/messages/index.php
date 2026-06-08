<?php
require_once '../verif.php'; // Sécurité centralisée

$messages = $bdd->query("SELECT * FROM messages_contact ORDER BY date_creation DESC")->fetchAll();
?>
<h1>Messages de contact reçus</h1>
<table border="1">
    <tr><th>Nom</th><th>Email</th><th>Message</th><th>Actions</th></tr>
    <?php foreach ($messages as $m): ?>
    <tr>
        <td><?= htmlspecialchars($m['nom']) ?></td>
        <td><?= htmlspecialchars($m['email']) ?></td>
        <td><?= htmlspecialchars($m['message']) ?></td>
        <td>
            <form method="POST" action="supprimer.php" onsubmit="return confirm('Confirmer la suppression ?')">
                <input type="hidden" name="id" value="<?= $m['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <button type="submit">Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>