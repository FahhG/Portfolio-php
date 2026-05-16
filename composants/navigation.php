<?php
// Détection automatique de la page actuelle pour ajouter la classe "active" dynamiquement
$page_actuelle = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
    <div class="logo">FATOU<span>.G</span></div>
    
    <input type="checkbox" id="menu-toggle-check" hidden>
    
    <ul class="nav-links">
        <li><a href="index.php" class="<?= ($page_actuelle == 'index.php') ? 'active' : '' ?>">Accueil</a></li>
        <li><a href="apropos.php" class="<?= ($page_actuelle == 'apropos.php') ? 'active' : '' ?>">À Propos</a></li>
        <li><a href="Competences.php" class="<?= ($page_actuelle == 'Competences.php') ? 'active' : '' ?>">Compétences</a></li>
        <li><a href="projet.php" class="<?= ($page_actuelle == 'projet.php') ? 'active' : '' ?>">Projets</a></li>
        <li><a href="demande.php" class="<?= ($page_actuelle == 'demande.php') ? 'active' : '' ?>">Demander un Projet</a></li>
        <li><a href="contact.php" class="<?= ($page_actuelle == 'contact.php') ? 'active' : '' ?>">Contact/Devis</a></li>
        <li class="search-nav">
            <form action="projet.php" method="GET" class="search-form">
                <input type="text" name="barre-recherche" placeholder="Rechercher un projet..." value="<?= isset($_GET['barre-recherche']) ? htmlspecialchars($_GET['barre-recherche']) : '' ?>" required>
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </li>
    </ul>

    <div class="nav-actions">
        <div class="cv-container">
            <a href="images/cv.pdf" class="btn-cv" target="_blank">
                <span>CV</span>
                <i class="fa-solid fa-arrow-down-long"></i>
            </a>
        </div>
        <label for="menu-toggle-check" class="hamburger">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </label>
    </div>
</nav>