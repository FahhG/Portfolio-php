<?php 
// Inclusion obligatoire du fichier de fonctions globales
require_once 'fonctions/fonction.php'; 

// Initialisation des variables pour conserver les valeurs du formulaire 
$client = "";
$email = "";
$service = "";
$budget = "";
$delai = "";
$description = "";

// Initialisation des messages d'état pour l'utilisateur
$erreur = "";
$succes = "";

// Traitement du formulaire lors de la soumission Méthode POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // Récupération et nettoyage strict des données en utilisant notre fonction de sécurité globale
    $client = isset($_POST['client']) ? echapper($_POST['client']) : '';
    $email = isset($_POST['email_pro']) ? echapper($_POST['email_pro']) : '';
    $service = isset($_POST['service']) ? echapper($_POST['service']) : '';
    $budget = isset($_POST['budget']) ? echapper($_POST['budget']) : '';
    $delai = isset($_POST['delai']) ? echapper($_POST['delai']) : '';
    $description = isset($_POST['description']) ? echapper($_POST['description']) : '';

    // Validation des champs essentiels obligatoires
    if (empty($client) || empty($email) || empty($service) || empty($description)) {
        $erreur = "Veuillez remplir tous les champs obligatoires marqués d'un astérisque.";
    } 
    // Validation syntaxique de l'adresse email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email professionnelle saisie n'est pas valide.";
    } 
    // Si la validation passe haut la main
    else {
        $succes = "Votre demande de projet a bien été enregistrée ! Merci pour votre confiance " . $client . ".";
        
        // Réinitialisation des champs après succès pour vider le formulaire
        $client = $email = $service = $budget = $delai = $description = "";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande de Projet | Fatou Gueye Faye</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #050B18;
            margin: 0;
        }
        /* Styles pour l'intégration des alertes dynamiques */
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: 600; text-align: center; }
        .alert-error { background-color: rgba(255, 0, 50, 0.15); border: 1px solid #ff0032; color: #ff4d6d; }
        .alert-success { background-color: rgba(0, 243, 255, 0.15); border: 1px solid #00f3ff; color: #00f3ff; }
    </style>
</head>
<body>

<?php require_once 'composants/navigation.php'; ?>

<main class="demande-container" style="padding-top: 120px; padding-bottom: 50px;">
    <form action="demande.php" method="POST" class="glass-form">
        <h2><i class="fas fa-file-signature"></i> Nouvelle Demande</h2>
        
        <?php if (!empty($erreur)): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i> <?= $erreur ?></div>
        <?php endif; ?>

        <?php if (!empty($succes)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $succes ?></div>
        <?php endif; ?>
        
        <div class="input-group">
            <label for="client" style="display:none;">Nom ou Entreprise</label>
            <input type="text" name="client" id="client" placeholder="Nom ou Entreprise *" value="<?= $client ?>" required>
            
            <label for="email_pro" style="display:none;">Email professionnel</label>
            <input type="email" name="email_pro" id="email_pro" placeholder="Email professionnel *" value="<?= $email ?>" required>
        </div>

        <label for="service" style="display:none;">Service recherché</label>
        <select name="service" id="service" required>
            <option value="" disabled <?= empty($service) ? 'selected' : '' ?>>Quel service recherchez-vous ? *</option>
            <option value="web" <?= $service === 'web' ? 'selected' : '' ?>>Développement Web (PHP/MySQL)</option>
            <option value="cyber" <?= $service === 'cyber' ? 'selected' : '' ?>>Audit de Sécurité / Cryptographie</option>
            <option value="network" <?= $service === 'network' ? 'selected' : '' ?>>Administration Réseau / Windows Server</option>
        </select>

        <div class="input-group">
            <input type="text" name="budget" placeholder="Budget estimé (FCFA)" value="<?= $budget ?>">
            <input type="text" name="delai" placeholder="Délai souhaité (ex: 1 mois)" value="<?= $delai ?>">
        </div>

        <label for="description" style="display:none;">Description du besoin</label>
        <textarea name="description" id="description" placeholder="Décrivez votre besoin en détail... *" rows="5" required><?= $description ?></textarea>
        
        <button type="submit" class="cyber-btn">Envoyer ma demande</button>
    </form>
</main>

<?php require_once 'composants/footer.php'; ?>

</body>
</html>