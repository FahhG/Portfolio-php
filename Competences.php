<?php 
require_once 'fonctions/fonction.php'; 

$categories_competences = [
    [
        "titre" => "Développement Web",
        "icone" => "fas fa-laptop-code",
        "elements" => ["PHP & MySQL (Back-end)", "HTML5 & CSS3 Moderne", "JavaScript (Notions)", "Architecture MVC"]
    ],
    [
        "titre" => "Systèmes & Réseaux",
        "icone" => "fas fa-server",
        "elements" => ["Windows Server 2012/2022", "Cisco Packet Tracer (VLAN)", "Administration Active Directory", "Linux (Kali, Ubuntu)"]
    ],
    [
        "titre" => "Sécurité & Hardware",
        "icone" => "fas fa-user-shield",
        "elements" => ["Cryptographie (OpenSSL)", "Programmation C", "Arduino & Capteurs RFID", "Protocoles RSA / AES"]
    ]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Compétences | Fatou Gueye Faye</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: 'Poppins', sans-serif; margin: 0; padding: 0; background-color: #050B18; color: #E6F1FF; }
        .skills-container-page { padding: 120px 5% 50px; max-width: 1200px; margin: 0 auto; }
        .skills-display { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-top: 40px; }
        .skill-category { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(0, 243, 255, 0.2); padding: 30px; border-radius: 15px; transition: 0.3s; }
        .skill-category:hover { border-color: #00f3ff; transform: translateY(-5px); }
        .skill-category i { font-size: 2rem; color: #00f3ff; margin-bottom: 15px; }
        .skill-category h3 { margin-bottom: 15px; font-size: 1.4rem; }
        .skill-category ul { list-style: none; padding: 0; }
        .skill-category ul li { margin-bottom: 10px; color: #B4C6EF; display: flex; align-items: center; gap: 10px; }
        .skill-category ul li::before { content: "▹"; color: #00f3ff; }
    </style>
</head>
<body>

<?php require_once 'composants/navigation.php'; ?>

<main class="skills-container-page">
    <h1 class="main-title">Expertise <span>Technique</span></h1>
    <p class="status-text">Découvrez les outils et technologies que je maîtrise pour mener à bien vos projets.</p>

    <div class="skills-display">
        <?php foreach ($categories_competences as $categorie): ?>
            <div class="skill-category">
                <i class="<?= htmlspecialchars($categorie['icone']) ?>"></i>
                <h3><?= htmlspecialchars($categorie['titre']) ?></h3>
                <ul>
                    <?php foreach ($categorie['elements'] as $element): ?>
                        <li><?= htmlspecialchars($element) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</main>

</body>
</html>