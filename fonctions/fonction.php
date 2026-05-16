<?php

/**
 * Sécurisation des données de sortie
 * Nettoie une chaîne de caractères ou un tableau de chaînes avant affichage.
 * * @param mixed $donnee Chaîne ou tableau à sécuriser
 * @return mixed Chaîne ou tableau nettoyé
 */
function echapper($donnee) {
    if (is_array($donnee)) {
        return array_map('echapper', $donnee);
    }
    return htmlspecialchars(trim($donnee), ENT_QUOTES, 'UTF-8');
}

/**
 * Formatage personnalisé des textes de projets
 * Permet d'interpréter une syntaxe légère (comme le gras **) tout en restant sécurisé.
 * * @param string $texte Le texte brut du projet
 * @return string Le texte avec les balises HTML sécurisées et formatées
 */
function formater_texte_projet($texte) {
    // Échappe d'abord le texte brut pour bloquer les failles XSS
    $texte_securise = htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
    
    
    return preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $texte_securise);
}

/**
 * Générateur de Badges de Compétences
 * Retourne une classe de couleur CSS en fonction d'un mot-clé ou d'un tag.
 * * @param string $technologie Nom de la technologie ou catégorie
 * @return string Nom de la classe CSS associée (cyan ou gold)
 */
function obtenir_theme_badge($technologie) {
    $technologie = strtolower(trim($technologie));
    
    // Liste des mots-clés qui recevront la couleur Cyan
    $cyan_technologies = ['php', 'mysql', 'openssl', 'security', 'c', 'cryptographie', 'génie logiciel'];
    
    if (in_array($technologie, $cyan_technologies)) {
        return 'cyan';
    }
    return 'gold';
}

/**
 * Permet d'analyser proprement le contenu d'une variable ou d'un tableau ($projets, $_POST).
 * * @param mixed $variable La variable à inspecter
 */
function dump($variable) {
    echo '<pre style="background: #050B18; color: #00f3ff; padding: 15px; border: 1px solid rgba(0, 243, 255, 0.2); border-radius: 8px; margin: 20px 0; font-family: monospace; font-size: 0.9rem; overflow: auto; text-align: left; direction: ltr;">';
    var_dump($variable);
    echo '</pre>';
}