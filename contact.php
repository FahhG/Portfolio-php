<?php
// ============================================================
// contact.php — Formulaire de contact (Exigence 4.3)
// Table messages_contact : id, nom, email, message, lu, date_envoi
// IMPORTANT : pas de colonne "sujet" dans la table imposée
// ============================================================
require_once 'fonctions.php';
require_once 'config/connexion.php';

enregistrer_visite($bdd, 'contact.php');
$csrf = generer_csrf();

$nom = $email = $message = '';
$erreur = $succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Vérification CSRF
    if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
        $erreur = "Votre session a expiré. Veuillez réessayer.";
    } else {
        // 2. Récupération et nettoyage
        $nom     = trim($_POST['nom']     ?? '');
        $email   = trim($_POST['email']   ?? '');
        $message = trim($_POST['message'] ?? '');

        // 3. Validation
        if (empty($nom)) {
            $erreur = "Le nom est obligatoire.";
        } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = "L'adresse email n'est pas valide.";
        } elseif (strlen($nom) > 100) {
            $erreur = "Le nom est trop long (100 caractères maximum).";
        } elseif (empty($message) || strlen($message) < 10) {
            $erreur = "Le message doit contenir au moins 10 caractères.";
        } elseif (strlen($message) > 5000) {
            $erreur = "Le message dépasse 5000 caractères.";
        } else {
            // 4. Insertion en base — colonnes exactes de la table imposée
            try {
                $sql  = "INSERT INTO messages_contact (nom, email, message) VALUES (:nom, :email, :message)";
                $stmt = $bdd->prepare($sql);
                $stmt->execute([':nom' => $nom, ':email' => $email, ':message' => $message]);

                $succes = "Merci " . h($nom) . ", votre message a bien été envoyé !";
                $nom = $email = $message = '';
                renouveler_csrf();
                $csrf = generer_csrf();

            } catch (PDOException $e) {
                error_log('[CONTACT] ' . $e->getMessage());
                $erreur = "Erreur technique : impossible d'enregistrer le message.";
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
    <title>Contact | Fatou Gueye Faye</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: center; font-weight: 600; }
        .alert-error   { background: rgba(255,0,50,.15);   border: 1px solid #ff0032; color: #ff4d6d; }
        .alert-success { background: rgba(0,243,255,.15);  border: 1px solid #00f3ff; color: #00f3ff; }
    </style>
</head>
<body>

<?php require_once 'composants/navigation.php'; ?>

<section class="contact-section" style="padding-top:120px; padding-bottom:50px;">
    <div class="container">
        <h1 class="main-title">Me <span>Contacter</span></h1>

        <form action="contact.php" method="POST" class="glass-form" style="max-width:700px; margin:0 auto;">
            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">

            <?php if ($erreur) : ?><div class="alert alert-error"><?= h($erreur) ?></div><?php endif; ?>
            <?php if ($succes) : ?><div class="alert alert-success"><?= h($succes) ?></div><?php endif; ?>

            <input type="text"  name="nom"     placeholder="Votre nom complet *"   value="<?= h($nom)   ?>" required>
            <input type="email" name="email"   placeholder="Votre adresse email *" value="<?= h($email) ?>" required>
            <textarea name="message" placeholder="Votre message (10 à 5000 caractères) *" rows="6" required><?= h($message) ?></textarea>

            <button type="submit" class="cyber-btn">Envoyer le message</button>
        </form>
    </div>
</section>

<?php require_once 'composants/footer.php'; ?>
</body>
</html>