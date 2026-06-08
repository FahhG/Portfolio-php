<?php
// apropos.php
require_once('fonctions.php');
require_once('config/connexion.php');

// Journalisation de la visite
enregistrer_visite($bdd, 'apropos.php');

$nom_complet    = "Fatou Gueye Faye";
$role_etudiant  = "Étudiante en Génie Logiciel";
$email_contact  = "fatougueyeg570@gmail.com";
$localisation   = "Dakar, Sénégal";
$mission_texte  = "Passionnée par l'innovation technologique et la cybersécurité, je développe des solutions logicielles robustes. Mon objectif est d'allier performance technique et design intuitif pour répondre aux besoins du marché sénégalais.";

$competences_cles = [
    ['nom' => 'Développement Web (PHP/MySQL)', 'niveau' => 85, 'theme' => 'cyan'],
    ['nom' => 'Administration Système & Réseau', 'niveau' => 75, 'theme' => 'gold'],
    ['nom' => 'Cybersécurité & OpenSSL',        'niveau' => 70, 'theme' => 'cyan'],
    ['nom' => 'Langage C / Arduino',            'niveau' => 80, 'theme' => 'gold'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos | <?= h($nom_complet) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php if (file_exists('composants/navigation.php')) require_once 'composants/navigation.php'; ?>

<section class="about-section" id="a-propos" style="padding-top:120px;">
    <div class="container">
        <h1 class="main-title">À Propos de <span>Moi</span></h1>

        <div class="about-grid">
            <div class="about-card profile-box" style="text-align:center;">
                <div class="profile-img-container">
                    <div class="profile-img">
                        <img src="images/ma-photo.jpg" alt="Photo de <?= h($nom_complet) ?>"
                             style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                    </div>
                    <div class="img-glow"></div>
                </div>
                <h3><?= h($nom_complet) ?></h3>
                <p style="color:var(--cyan-glow);"><?= h($role_etudiant) ?></p>
                <hr class="divider">
                <p><i class="fas fa-envelope" style="color:var(--gold-premium);margin-right:8px;"></i><?= h($email_contact) ?></p>
                <p><i class="fas fa-map-marker-alt" style="color:var(--gold-premium);margin-right:8px;"></i><?= h($localisation) ?></p>
            </div>

            <div class="about-card content-box">
                <div class="mission-header">
                    <i class="fas fa-rocket"></i>
                    <h3>Ma Mission</h3>
                </div>
                <p style="color:rgba(230,241,255,.85);line-height:1.8;margin-bottom:30px;"><?= h($mission_texte) ?></p>

                <div class="skills-title" style="display:flex;align-items:center;gap:10px;color:var(--gold-premium);margin-bottom:20px;">
                    <i class="fas fa-tools"></i>
                    <h3 style="margin:0;">Compétences Clés</h3>
                </div>

                <?php foreach ($competences_cles as $comp) : ?>
                    <div style="margin-bottom:20px;">
                        <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                            <span><?= h($comp['nom']) ?></span>
                            <span><?= (int)$comp['niveau'] ?>%</span>
                        </div>
                        <div style="background:rgba(255,255,255,.05);border-radius:50px;height:8px;">
                            <div style="width:<?= (int)$comp['niveau'] ?>%;height:100%;border-radius:50px;
                                background:<?= $comp['theme'] === 'cyan' ? 'var(--cyan-glow)' : 'var(--gold-premium)' ?>;
                                box-shadow:0 0 10px <?= $comp['theme'] === 'cyan' ? 'rgba(0,242,255,.4)' : 'rgba(255,215,0,.4)' ?>;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php if (file_exists('composants/footer.php')) require_once 'composants/footer.php'; ?>
</body>
</html>