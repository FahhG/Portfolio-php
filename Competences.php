<?php
// competences.php
require_once('fonctions.php');
require_once('config/connexion.php');

// Journalisation de la visite
enregistrer_visite($bdd, 'competences.php');

$categories = [
    [
        'titre'    => 'Développement Web',
        'icone'    => 'fas fa-laptop-code',
        'elements' => ['PHP & MySQL (Back-end)', 'HTML5 & CSS3 Moderne', 'JavaScript (Notions)', 'Architecture MVC'],
    ],
    [
        'titre'    => 'Systèmes & Réseaux',
        'icone'    => 'fas fa-server',
        'elements' => ['Windows Server 2012/2022', 'Cisco Packet Tracer (VLAN)', 'Administration Active Directory', 'Linux (Kali, Ubuntu)'],
    ],
    [
        'titre'    => 'Sécurité & Hardware',
        'icone'    => 'fas fa-user-shield',
        'elements' => ['Cryptographie (OpenSSL)', 'Programmation C', 'Arduino & Capteurs RFID', 'Protocoles RSA / AES'],
    ],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compétences | Fatou Gueye Faye</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php if (file_exists('composants/navigation.php')) require_once 'composants/navigation.php'; ?>

<main class="competences" style="padding-top:120px;">
    <h1 class="main-title">Expertise <span>Technique</span></h1>
    <p class="status-text">Découvrez les outils et technologies que je maîtrise.</p>

    <div class="skills-grid">
        <?php foreach ($categories as $cat) : ?>
            <div class="skill-card">
                <div class="icon"><i class="<?= h($cat['icone']) ?>"></i></div>
                <h3><?= h($cat['titre']) ?></h3>
                <ul>
                    <?php foreach ($cat['elements'] as $el) : ?>
                        <li><?= h($el) ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="glow"></div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php if (file_exists('composants/footer.php')) require_once 'composants/footer.php'; ?>
</body>
</html>