<?php 
require_once 'fonctions/fonction.php'; 

$projets = [
    [
        "titre" => "Solution de Gestion de Répertoire",
        "description" => "Développement d'une application robuste en **Langage C** pour la gestion optimisée de contacts.",
        "image" => "images/projet-repertoire.webp",
        "alt" => "Gestion de Répertoire C",
        "en_cours" => false,
        "tags" => ["C", "Algorithmie", "CRUD"]
    ],
    [
        "titre" => "Module de Formulaire Dynamique",
        "description" => "Conception d'un formulaire web moderne avec validation complète des données.",
        "image" => "images/projet-form.webp",
        "alt" => "Formulaire PHP",
        "en_cours" => false,
        "tags" => ["PHP", "HTML/CSS"]
    ],
    [
        "titre" => "Plateforme de Réservation d'Hôtel",
        "description" => "Modélisation de la base de données (MCD/MLD) pour la gestion des chambres.",
        "image" => "images/projet-hotel.webp",
        "alt" => "Base de données Hôtel",
        "en_cours" => false,
        "tags" => ["Base de données"]
    ],
    [
        "titre" => "Architecture Réseau d'Entreprise",
        "description" => "Planification et segmentation (VLANs) d'un réseau multi-sites.",
        "image" => "images/projet-network.webp",
        "alt" => "Réseau Cisco",
        "en_cours" => false,
        "tags" => ["Cisco", "Routage", "VLAN"]
    ],
    [
        "titre" => "Infrastructure Windows Server",
        "description" => "Déploiement de services DNS, DHCP et Active Directory.",
        "image" => "images/projet-server.webp",
        "alt" => "Windows Server",
        "en_cours" => true,
        "tags" => ["Windows Server", "DNS"]
    ],
    [
        "titre" => "Implémentation Cryptographique",
        "description" => "Mise en place de protocoles de sécurité avec OpenSSL et signatures numériques.",
        "image" => "images/projet-crypto.webp",
        "alt" => "Cryptographie OpenSSL",
        "en_cours" => true,
        "tags" => ["OpenSSL", "Security"]
    ],
    [
        "titre" => "Développement de Portfolio Professionnel",
        "description" => "Création d'un site web moderne et performant en Génie Logiciel.",
        "image" => "images/projet-portfolio.webp",
        "alt" => "Portfolio Pro",
        "en_cours" => false,
        "tags" => ["Génie Logiciel", "HTML/CSS"]
    ]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Projets | Fatou Gueye Faye</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php require_once 'composants/navigation.php'; ?>

<section class="projets-section">
    <div class="container">
        <h1 class="main-title">Mes <span>Réalisations</span></h1>
        <p class="status-text">Découvrez mes projets académiques présentés comme des solutions professionnelles.</p>

        <div class="projets-grid">
            <?php foreach ($projets as $projet): ?>
                <div class="projet-card <?= $projet['en_cours'] ? 'en-cour' : '' ?>">
                    <div class="projet-image">
                        <img src="<?= htmlspecialchars($projet['image']) ?>" alt="<?= htmlspecialchars($projet['alt']) ?>">
                    </div>
                    <div class="projet-content">
                        <h3><?= htmlspecialchars($projet['titre']) ?></h3>
                        <p><?= htmlspecialchars($projet['description']) ?></p>
                        
                        <?php if ($projet['en_cours']): ?>
                            <span class="status-badge">En Cours <i class="fas fa-spinner fa-spin"></i></span>
                        <?php endif; ?>
                        
                        <div class="projet-tags">
                            <?php foreach ($projet['tags'] as $tag): ?>
                                <span><?= htmlspecialchars($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="cta-section">
            <p>Vous avez un projet en tête ?</p>
            <a href="demande.php" class="cyber-btn">Lancer mon projet avec Fatou</a>
        </div>
    </div>
</section>

</body>
</html>