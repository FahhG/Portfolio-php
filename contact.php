<?php 
// Inclusion obligatoire du fichier de fonctions globales - Chemin corrigé à la racine
require_once 'fonctions/fonction.php'; 

// Initialisation des variables pour conserver les valeurs du formulaire 
$nom = "";
$email = "";
$sujet = "";
$message = "";

// Initialisation des messages d'état pour l'utilisateur
$erreur = "";
$succes = "";

// 2. Traitement du formulaire lors de la soumission Méthode POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // Récupération et nettoyage strict des données trim + htmlspecialchars
    $nom = isset($_POST['nom_complet']) ? htmlspecialchars(trim($_POST['nom_complet'])) : '';
    $email = isset($_POST['email_contact']) ? htmlspecialchars(trim($_POST['email_contact'])) : '';
    $sujet = isset($_POST['sujet']) ? htmlspecialchars(trim($_POST['sujet'])) : '';
    $message = isset($_POST['message_text']) ? htmlspecialchars(trim($_POST['message_text'])) : '';

    // Validation complète des champs obligatoires
    if (empty($nom) || empty($email) || empty($sujet) || empty($message)) {
        $erreur = "Veuillez remplir tous les champs du formulaire.";
    } 
    // Validation du format de l'adresse email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email saisie n'est pas valide.";
    } 
    // Si tout est parfait, le message est validé côté serveur
    else {
        $succes = "Merci " . $nom . ", votre message a bien été transmis avec succès !";
        
        // Réinitialisation des champs après un succès
        $nom = $email = $sujet = $message = "";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Fatou Gueye Faye</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        /* Styles légers pour les blocs d'alertes dynamiques */
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: 600; text-align: center; }
        .alert-error { background-color: rgba(255, 0, 50, 0.15); border: 1px solid #ff0032; color: #ff4d6d; }
        .alert-success { background-color: rgba(0, 243, 255, 0.15); border: 1px solid #00f3ff; color: #00f3ff; }
    </style>
</head>
<body>

<?php require_once 'composants/navigation.php'; ?>

<section class="contact-section">
    <div class="container">
        <h1 class="main-title">Me <span>Contacter</span></h1>
        <p class="status-text">Disponible pour vos projets de <span>Génie Logiciel</span> et Cybersécurité.</p>

        <div class="contact-grid">
            <div class="contact-sidebar">
                <div class="contact-card-mini">
                    <i class="fas fa-paper-plane"></i>
                    <span>fatougueyeg570@gmail.com</span>
                </div>
                <div class="contact-card-mini">
                    <i class="fas fa-location-dot"></i>
                    <span>Dakar, Sénégal</span>
                </div>
                <div class="social-box">
                    <a href="https://github.com/fahh-G" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
                    <a href="https://www.linkedin.com/in/fatou-gueye-faye" target="_blank" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>

            <form action="contact.php" method="POST" class="glass-form">
                
                <?php if (!empty($erreur)): ?>
                    <div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i> <?= $erreur ?></div>
                <?php endif; ?>

                <?php if (!empty($succes)): ?>
                    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $succes ?></div>
                <?php endif; ?>

                <div class="input-group">
                    <label for="nom_complet" style="display:none;">Nom complet</label>
                    <input type="text" name="nom_complet" id="nom_complet" placeholder="Nom complet" value="<?= $nom ?>" required>
                    
                    <label for="email_contact" style="display:none;">Email</label>
                    <input type="email" name="email_contact" id="email_contact" placeholder="Email" value="<?= $email ?>" required>
                </div>
                
                <label for="sujet" style="display:none;">Objet du message</label>
                <input type="text" name="sujet" id="sujet" placeholder="Objet du message" value="<?= $sujet ?>" required>
                
                <label for="message_text" style="display:none;">Votre message</label>
                <textarea name="message_text" id="message_text" placeholder="Votre message..." rows="4" required><?= $message ?></textarea>
                
                <button type="submit" class="cyber-btn">
                    <span>Envoyer l'Email</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</section>

</body>
</html>