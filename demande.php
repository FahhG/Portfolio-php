<?php
// ============================================================
// demande.php — Formulaire de demande de projet (Exigence 4.4)
// Table demandes_projet : nom, email, type_projet, description, budget
// ============================================================
require_once 'fonctions.php';
require_once 'config/connexion.php';

enregistrer_visite($bdd, 'demande.php');
$csrf = generer_csrf();

$client = $email = $service = $budget = $description = '';
$erreur = $succes = '';

$services_autorises = ['web', 'cyber', 'network'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
        $erreur = "Erreur de sécurité : session expirée. Veuillez réessayer.";
    } else {
        $client      = trim($_POST['client']      ?? '');
        $email       = trim($_POST['email_pro']   ?? '');
        $service     = trim($_POST['service']     ?? '');
        $budget      = trim($_POST['budget']      ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($client) || empty($email) || empty($service) || empty($description)) {
            $erreur = "Veuillez remplir tous les champs obligatoires (*).";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = "L'adresse email n'est pas valide.";
        } elseif (!in_array($service, $services_autorises, true)) {
            $erreur = "Type de service invalide.";
        } elseif (strlen($description) < 20) {
            $erreur = "La description doit contenir au moins 20 caractères.";
        } else {
            try {
                $sql  = "INSERT INTO demandes_projet (nom, email, type_projet, description, budget)
                         VALUES (:nom, :email, :type_projet, :description, :budget)";
                $stmt = $bdd->prepare($sql);
                $stmt->execute([
                    ':nom'         => $client,
                    ':email'       => $email,
                    ':type_projet' => $service,
                    ':description' => $description,
                    ':budget'      => $budget !== '' ? $budget : null,
                ]);

                $succes = "Votre demande a bien été enregistrée ! Merci, " . h($client) . ".";
                $client = $email = $service = $budget = $description = '';
                renouveler_csrf();
                $csrf = generer_csrf();

            } catch (PDOException $e) {
                error_log('[DEMANDE] ' . $e->getMessage());
                $erreur = "Erreur technique : impossible d'enregistrer la demande.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande de Projet | Fatou Gueye Faye</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: 600; text-align: center; }
        .alert-error   { background: rgba(255,0,50,.15);  border: 1px solid #ff0032; color: #ff4d6d; }
        .alert-success { background: rgba(0,243,255,.15); border: 1px solid #00f3ff; color: #00f3ff; }
    </style>
</head>
<body>

<?php require_once 'composants/navigation.php'; ?>

<main class="demande-container">
    <form action="demande.php" method="POST" class="glass-form">
        <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">

        <h2><i class="fas fa-file-signature"></i> Nouvelle Demande de Projet</h2>

        <?php if ($erreur) : ?><div class="alert alert-error"><?= h($erreur) ?></div><?php endif; ?>
        <?php if ($succes) : ?><div class="alert alert-success"><?= h($succes) ?></div><?php endif; ?>

        <input type="text"  name="client"    placeholder="Nom ou Entreprise *"        value="<?= h($client) ?>"  required>
        <input type="email" name="email_pro" placeholder="Email professionnel *"       value="<?= h($email)  ?>"  required>

        <select name="service" required>
            <option value="" disabled <?= empty($service) ? 'selected' : '' ?>>Quel service recherchez-vous ? *</option>
            <option value="web"     <?= $service === 'web'     ? 'selected' : '' ?>>Développement Web (PHP/MySQL)</option>
            <option value="cyber"   <?= $service === 'cyber'   ? 'selected' : '' ?>>Audit de Sécurité</option>
            <option value="network" <?= $service === 'network' ? 'selected' : '' ?>>Administration Réseau</option>
        </select>

        <input type="text" name="budget" placeholder="Budget estimé (FCFA)" value="<?= h($budget) ?>">
        <textarea name="description" placeholder="Décrivez votre besoin en détail * (20 caractères minimum)" rows="5" required><?= h($description) ?></textarea>

        <button type="submit" class="cyber-btn">Envoyer ma demande</button>
    </form>
</main>

<?php require_once 'composants/footer.php'; ?>
</body>
</html>