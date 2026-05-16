<?php
// Récupération dynamique de l'année en cours pour le Copyright
$annee_actuelle = date('Y');
?>
<footer class="cyber-footer">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-info">
                <div class="logo">FATOU<span>.G</span></div>
                <p class="footer-desc">
                    Étudiante en Génie Logiciel & Administration Réseau. Conception de solutions applicatives robustes et sécurisées.
                </p>
            </div>

            <div class="footer-links">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="index.php"><i class="fas fa-chevron-right"></i> Accueil</a></li>
                    <li><a href="apropos.php"><i class="fas fa-chevron-right"></i> À Propos</a></li>
                    <li><a href="Competences.php"><i class="fas fa-chevron-right"></i> Compétences</a></li>
                    <li><a href="projet.php"><i class="fas fa-chevron-right"></i> Projets</a></li>
                    <li><a href="contact.php"><i class="fas fa-chevron-right"></i> Contact</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h3>Contact</h3>
                <p><i class="fas fa-envelope"></i> fatougueyeg570@gmail.com</p>
                <p><i class="fas fa-location-dot"></i> Dakar, Sénégal</p>
                <div class="social-box">
                    <a href="https://github.com/fahh-G" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
                    <a href="https://www.linkedin.com/in/fatou-gueye-faye" target="_blank" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="footer-bottom">
            <p>&copy; <?= $annee_actuelle ?> <span>Fatou Gueye Faye</span>. Tous droits réservés.</p>
            <p class="cyber-signature">Designed with <i class="fas fa-code"></i> & <i class="fas fa-heart"></i></p>
        </div>
    </div>
</footer>