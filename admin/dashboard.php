<?php
// admin/dashboard.php
require_once('../fonctions.php');
require_once('../config/connexion.php');
verifier_admin();

// Récupération des données pour l'affichage
try {
    $total_visites = $bdd->query("SELECT COUNT(*) FROM visites")->fetchColumn();
    $total_messages = $bdd->query("SELECT COUNT(*) FROM messages_contact")->fetchColumn();
    $messages = $bdd->query("SELECT * FROM messages_contact ORDER BY id DESC LIMIT 5")->fetchAll();
} catch (PDOException $e) {
    $erreur = "Erreur de chargement des données.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | Fatou Gueye Faye</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <div style="padding: 40px 8%; padding-top: 50px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
            <h1>Espace Admin — <span><?= h($_SESSION['admin_nom'] ?? 'Administrateur') ?></span></h1>
            <a href="logout.php" style="color: #00f3ff; text-decoration: none; border: 1px solid #00f3ff; padding: 8px 20px; border-radius: 8px;">Déconnexion</a>
        </div>

        <div class="skills-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 50px;">
            <div class="skill-card" style="background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px;">
                <h3>Total Visites</h3>
                <p style="font-size: 2rem;"><?= (int)($total_visites ?? 0) ?></p>
            </div>
            <div class="skill-card" style="background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px;">
                <h3>Messages</h3>
                <p style="font-size: 2rem;"><?= (int)($total_messages ?? 0) ?></p>
            </div>
        </div>

        <h2>Derniers messages</h2>
        <div style="margin-top: 20px;">
            <?php if (empty($messages)): ?>
                <p>Aucun message pour le moment.</p>
            <?php else: ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="glass-form" style="background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px; margin-bottom: 15px;">
                        <span style="color: #00f3ff;"><?= h($msg['date_message'] ?? 'Date inconnue') ?></span>
                        <h4><?= h($msg['nom'] ?? 'Anonyme') ?> (<?= h($msg['email'] ?? 'Non renseigné') ?>)</h4>
                        <p><?= nl2br(h($msg['message'] ?? '')) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>