<?php
// index.php
require_once('fonctions.php');
require_once('config/connexion.php');

// Journalisation de la visite
enregistrer_visite($bdd, 'index.php');

// Calcul dynamique du message de salutation
date_default_timezone_set('Africa/Dakar');
$heure = (int) date('H');
if ($heure < 12)       $salutation = "Bonjour";
elseif ($heure < 18)   $salutation = "Bon après-midi";
else                   $salutation = "Bonsoir";

$prenom      = "Fatou";
$nom         = "Gueye";
$filiere     = "Étudiante en Génie Logiciel à l'ESTM";
$description = "Passionnée par le développement web, l'administration système et la cybersécurité, je conçois des solutions fiables, modernes et sécurisées. Mon objectif est de mettre mes compétences au service de projets innovants.";

$reseaux_sociaux = [
    ['lien' => 'https://www.linkedin.com/in/fatou-gueye-faye', 'icone' => 'fa-brands fa-linkedin-in'],
    ['lien' => 'https://github.com/fahh-G',                    'icone' => 'fa-brands fa-github'],
    ['lien' => 'https://www.instagram.com/',                  'icone' => 'fa-brands fa-instagram'],
    ['lien' => 'https://twitter.com/',                        'icone' => 'fa-brands fa-x-twitter'],
];

$statistiques = [
    ['chiffre' => '3+', 'label' => "Années d'études"],
    ['chiffre' => '7+', 'label' => 'Projets réalisés'],
    ['chiffre' => '5+', 'label' => 'Technologies maîtrisées'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($prenom . ' ' . $nom) ?> | Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php if (file_exists('composants/navigation.php')) require_once 'composants/navigation.php'; ?>

    <main>
        <section class="hero">
            <div class="hero-text" id="a-propos">
                <h3 class="greeting"><?= h($salutation) ?>, je suis</h3>
                <h1 class="script-name"><?= h($prenom) ?> <span><?= h($nom) ?></span></h1>
                <h4 class="typing-text"><?= h($filiere) ?></h4>
                <p class="description"><?= h($description) ?></p>

                <div class="social-icons">
                    <?php foreach ($reseaux_sociaux as $reseau) : ?>
                        <a href="<?= h($reseau['lien']) ?>" target="_blank" rel="noopener noreferrer">
                            <i class="<?= h($reseau['icone']) ?>"></i>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="hero-btns">
                    <a href="contact.php" class="btn-main">Me contacter</a>
                    <a href="projet.php" class="btn-sub">Voir mes projets</a>
                </div>
            </div>

            <div class="img-box">
                <div class="glow-circle"></div>
                <img src="images/ma-photo.jpg" alt="<?= h($prenom . ' ' . $nom) ?>">
            </div>
        </section>

        <section class="stats-container">
            <?php $total = count($statistiques); ?>
            <?php foreach ($statistiques as $i => $stat) : ?>
                <div class="stat-item">
                    <h2><?= h($stat['chiffre']) ?></h2>
                    <p><?= h($stat['label']) ?></p>
                </div>
                <?php if ($i < $total - 1) : ?>
                    <div class="divider"></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </section>
    </main>

    <?php if (file_exists('composants/footer.php')) require_once 'composants/footer.php'; ?>
</body>
</html>