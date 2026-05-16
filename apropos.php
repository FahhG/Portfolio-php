<?php 
// Inclusion obligatoire du fichier de fonctions globales
require_once 'fonctions/fonction.php'; 

$nom_complet = "Fatou Gueye Faye";
$role_etudiant = "Étudiante en Génie Logiciel";
// Mise à jour de ton email professionnel pour correspondre à ta maquette
$email_contact = "fatougueyeg570@gmail.com";
$localisation = "Dakar, Sénégal";
$mission_texte = "Passionnée par l'innovation technologique et la cybersécurité, je développe des solutions logicielles robustes. Mon objectif est d'allier <strong>performance technique</strong> et <strong>design intuitif</strong> pour répondre aux besoins du marché sénégalais.";

$competences_cles = [
    ["nom" => "Développement Web (PHP/MySQL)", "niveau" => 85, "theme" => "cyan"],
    ["nom" => "Administration Système & Réseau", "niveau" => 75, "theme" => "gold"],
    ["nom" => "Cybersécurité & OpenSSL", "niveau" => 70, "theme" => "cyan"],
    ["nom" => "Langage C / Arduino", "niveau" => 80, "theme" => "gold"]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos | <?= htmlspecialchars($nom_complet) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php require_once 'composants/navigation.php'; ?>

<section class="about-section" id="a-propos" style="padding-top: 120px;">
    <div class="container">
        <h1 class="main-title">À Propos de <span>Moi</span></h1>
        
        <div class="about-grid">
            <div class="about-card profile-box">
                <div class="profile-img-container">
                    <div class="profile-img">
                        <img src="images/ma-photo.jpg" alt="Photo de <?= htmlspecialchars($nom_complet) ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    </div>
                    <div class="img-glow"></div>
                </div>
                <h3><?= htmlspecialchars($nom_complet) ?></h3>
                <p class="role"><?= htmlspecialchars($role_etudiant) ?></p>
                <hr class="divider">
                <div class="personal-info">
                    <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($email_contact) ?></p>
                    <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($localisation) ?></p>
                </div>
            </div>

            <div class="about-card content-box">
                <div class="mission-header">
                    <i class="fas fa-rocket"></i>
                    <h3>Ma Mission</h3>
                </div>
                <p class="mission-text"><?= $mission_texte ?></p>
                
                <div class="skills-container">
                    <h3 class="skills-title"><i class="fas fa-tools"></i> Compétences Clés</h3>
                    <?php foreach ($competences_cles as $comp): ?>
                        <div class="skill-bar">
                            <div class="skill-info">
                                <span><?= htmlspecialchars($comp['nom']) ?></span>
                                <span><?= (int)$comp['niveau'] ?>%</span>
                            </div>
                            <div class="bar">
                                <div class="progress <?= htmlspecialchars($comp['theme']) ?>" style="width: <?= (int)$comp['theme'] === 'cyan' ? (int)$comp['niveau'] : (int)$comp['niveau'] ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'composants/footer.php'; ?>

</body>
</html>