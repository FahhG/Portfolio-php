<?php
// ============================================================
// projet.php — Affichage et recherche des projets
// ============================================================
require_once 'fonctions.php';
require_once 'config/connexion.php';

// Enregistrement de la visite
enregistrer_visite($bdd, 'projet.php');

// Traitement de la recherche
$recherche = trim($_GET['q'] ?? '');
if (strlen($recherche) > 100) $recherche = substr($recherche, 0, 100);

$projets = [];
$erreur_affichage = '';

try {
    if ($recherche !== '') {
        $sql = "SELECT id, titre, description, technologies, image, lien
                FROM projets
                WHERE titre LIKE :q OR description LIKE :q
                ORDER BY date_creation DESC LIMIT 50";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([':q' => '%' . $recherche . '%']);
    } else {
        $stmt = $bdd->query(
            "SELECT id, titre, description, technologies, image, lien
             FROM projets ORDER BY date_creation DESC LIMIT 50"
        );
    }
    $projets = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('[PROJETS] ' . $e->getMessage());
    $erreur_affichage = "Une erreur technique empêche le chargement des projets.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Projets | Fatou Gueye Faye</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php require_once 'composants/navigation.php'; ?>

<section class="projets-section">
    <div class="container">
        <h1 class="main-title" style="text-align:center; margin-bottom:30px;">Mes <span>Réalisations</span></h1>

        <div class="search-box">
            <form method="GET" action="projet.php">
                <input type="text" name="q" placeholder="Rechercher par titre ou description..." value="<?= h($recherche) ?>">
                <button type="submit" class="cyber-btn" style="width:auto;display:inline-block;padding:10px 20px;margin-left:10px;">Rechercher</button>
            </form>
        </div>

        <div class="projets-grid">
            <?php if (empty($projets)) : ?>
                <p style="text-align:center; color:white;">Aucun projet trouvé.</p>
            <?php else : ?>
                <?php foreach ($projets as $projet) : 
                    // 1. Déterminer le nom du fichier (avec extension .webp ou autre)
                    $nom_image = !empty($projet['image']) ? $projet['image'] : 'default-projet.jpg';
                    
                    // 2. Construire le chemin relatif depuis la racine
                    $chemin_image = 'images/' . $nom_image;
                    
                    // 3. Vérification magique : si le fichier n'existe pas, on met l'image par défaut
                    if (!file_exists($chemin_image)) {
                        $chemin_image = 'images/default-projet.jpg';
                    }
                ?>
                    <div class="projet-card">
                        <div class="projet-image">
                            <img src="<?= h($chemin_image) ?>" alt="Aperçu du projet <?= h($projet['titre']) ?>">
                        </div>
                        <div class="projet-content">
                            <h3><?= h($projet['titre']) ?></h3>
                            <p><?= nl2br(h($projet['description'])) ?></p>

                            <div class="projet-tags">
                                <?php foreach (explode(',', $projet['technologies']) as $tag) : ?>
                                    <span><?= h(trim($tag)) ?></span>
                                <?php endforeach; ?>
                            </div>

                            <?php if (!empty($projet['lien'])) : ?>
                                <a href="<?= h($projet['lien']) ?>" target="_blank" rel="noopener noreferrer" style="color:var(--cyan-glow);text-decoration:none;font-weight:600;margin-top:15px;display:inline-block;">
                                    Voir le projet &rarr;
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'composants/footer.php'; ?>
</body>
</html>