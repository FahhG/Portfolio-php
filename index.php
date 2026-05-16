<?php 
// Inclusion obligatoire du fichier de fonctions globales
require_once 'fonctions/fonction.php'; 

// Variable vivante : Salutation dynamique calée sur l'heure de Dakar
date_default_timezone_set('Africa/Dakar');
$heure = (int)date('H');
$salutation = ($heure >= 18) ? "Bonsoir" : "Bonjour";

// Données de présentation de ton profil (Facile à maintenir)
$prenom = "FATOU";
$nom = "GUEYE";
$filiere = "Étudiante en Génie Logiciel à l'ESTM";
$description = "Passionnée par le <strong>developpement web</strong> et la <strong>cybersécurité</strong>, je conçois des solutions innovantes et sécurisées pour dynamiser le marché technologique à Dakar. Mon expertise allie optimisation de données et rigueur technique.";

// Tableau associatif pour générer dynamiquement tes icônes de réseaux sociaux
$reseaux_sociaux = [
    ["lien" => "https://www.linkedin.com/in/fatou-gueye-faye", "icone" => "fa-brands fa-linkedin-in"],
    ["lien" => "https://github.com/fahh-G", "icone" => "fa-brands fa-github"],
    ["lien" => "https://www.instagram.com/ton-profil", "icone" => "fa-brands fa-instagram"],
    ["lien" => "https://twitter.com/ton-profil", "icone" => "fa-brands fa-twitter"]
];

// Tableau associatif pour générer dynamiquement tes compteurs / statistiques
$statistiques = [
    ["chiffre" => "3+", "label" => "Années d'Études"],
    ["chiffre" => "07+", "label" => "Projets Réalisés"],
    ["chiffre" => "05+", "label" => "Technologies Maîtrisées"]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($prenom) . ' ' . htmlspecialchars($nom) ?> | Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php require_once 'composants/navigation.php'; ?>

    <main>
        <section class="hero">
            <div class="hero-text" id="a-propos">
                <h3 class="greeting"><?= htmlspecialchars($salutation) ?>, je suis</h3>
                <h1 class="script-name"><?= htmlspecialchars($prenom) ?> <span><?= htmlspecialchars($nom) ?></span></h1>
                <h4 class="typing-text"><?= htmlspecialchars($filiere) ?></h4>
                <p class="description">
                    <?= $description // Non échappé ici car contient des balises <strong> volontaires ?>
                </p>

                <div class="social-icons">
                    <?php foreach ($reseaux_sociaux as $reseau): ?>
                        <a href="<?= htmlspecialchars($reseau['lien']) ?>" target="_blank" rel="noopener noreferrer">
                            <i class="<?= htmlspecialchars($reseau['icone']) ?>"></i>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="hero-btns">
                    <a href="contact.php" class="btn-main">Embauche moi</a>
                    <a href="projet.php" class="btn-sub">Voir mes projets</a>
                </div>
            </div>

            <div class="img-box">
                <div class="glow-circle"></div>
                <img src="images/ma-photo.jpg" alt="<?= htmlspecialchars($prenom) . ' ' . htmlspecialchars($nom) ?>">
            </div>
        </section>

        <section class="stats-container">
            <?php 
            $total_stats = count($statistiques);
            foreach ($statistiques as $index => $stat): 
            ?>
                <div class="stat-item">
                    <h2><?= htmlspecialchars($stat['chiffre']) ?></h2>
                    <p><?= htmlspecialchars($stat['label']) ?></p>
                </div>
                <?php if ($index < $total_stats - 1): ?>
                    <div class="divider"></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </section>
    </main>

    <?php require_once 'composants/pied-de-page.php'; ?>

</body>
</html>