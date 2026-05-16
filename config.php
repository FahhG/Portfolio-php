<?php
// Informations
$nom_site = "Fatou Gueye Faye";
$titre_hero = "Étudiante en Génie Logiciel";
$annee_actuelle = date('Y'); // Affiche 2026

// Nettoie une valeur pour l'affichage sans risque Protection XSS 
function nettoyer(string $valeur): string {
    return htmlspecialchars(trim($valeur));
}

// Vérifie qu'un champ n'est pas vide 
function champ_requis(string $valeur): bool {
    return !empty(trim($valeur));
}

// Tableau de tes projets
$mes_projets = [
    [
        "titre" => "Solution de Gestion de Répertoire",
        "description" => "Développement d'une application robuste en Langage C pour la gestion optimisée de contacts.",
        "techno" => "C / Algorithmie",
        "image" => "projet-repertoire.webp"
    ],
    [
        "titre" => "Module de Formulaire Dynamique",
        "description" => "Conception d'un formulaire web moderne avec validation complète des données.",
        "techno" => "PHP / HTML / CSS",
        "image" => "projet-form.webp"
    ],
    [
        "titre" => "Plateforme de Réservation d'Hôtel",
        "description" => "Modélisation de la base de données (MCD/MLD) pour la gestion des chambres.",
        "techno" => "SQL / Merise",
        "image" => "projet-hotel.webp"
    ],
    [
        "titre" => "Architecture Réseau d'Entreprise",
        "description" => "Planification et segmentation (VLANs) d'un réseau multi-sites.",
        "techno" => "Cisco / VLAN",
        "image" => "projet-network.webp"
    ],
    [
        "titre" => "Infrastructure Windows Server",
        "description" => "Déploiement de services DNS, DHCP et Active Directory.",
        "techno" => "Windows Server / AD",
        "image" => "projet-server.webp"
    ],
    [
        "titre" => "Implémentation Cryptographique",
        "description" => "Mise en place de protocoles de sécurité avec OpenSSL et signatures numériques.",
        "techno" => "Sécurité / OpenSSL",
        "image" => "projet-crypto.webp"
    ],
    [
        "titre" => "Développement de Portfolio Professionnel",
        "description" => "Création d'un site web moderne et performant en Génie Logiciel.",
        "techno" => "PHP / CSS Moderne",
        "image" => "projet-portfolio.webp"
    ]
];


//--------------- COMPETENCES----------------
$mes_competences = [
    [
        "titre" => "Développement Web",
        "icone" => "fas fa-laptop-code",
        "details" => ["PHP & MySQL (Back-end)", "HTML5 & CSS3 Moderne", "JavaScript (Notions)", "Architecture MVC"]
    ],
    [
        "titre" => "Systèmes & Réseaux",
        "icone" => "fas fa-server",
        "details" => ["Windows Server 2012/2022", "Cisco Packet Tracer (VLAN)", "Administration Active Directory", "Linux (Kali, Ubuntu)"]
    ],
    [
        "titre" => "Sécurité & Hardware",
        "icone" => "fas fa-user-shield",
        "details" => ["Cryptographie (OpenSSL)", "Programmation C", "Arduino & Capteurs RFID", "Protocoles RSA / AES"]
    ]
];

// --- CONFIGURATION DES CONTACTS & RÉSEAUX SOCIAUX ---

// Tes informations personnelles
$contact_info = [
    "email" => "fatougueyeg570@gmail.com",
    "adresse" => "Dakar, Sénégal",
    "disponibilite" => "Disponible pour vos projets de Génie Logiciel et Cybersécurité"
];

// Tes liens de réseaux sociaux
$social_links = [
    [
        "nom" => "GitHub",
        "url" => "https://github.com/ton-profil", // Remplace par ton vrai lien
        "icone" => "fab fa-github"
    ],
    [
        "nom" => "LinkedIn",
        "url" => "https://linkedin.com/in/ton-profil", // Remplace par ton vrai lien
        "icone" => "fab fa-linkedin"
    ]
];

//---------------------FORMULAIRE DE DEMANDE---------------
$liste_services = [
    "web" => "Développement Web (PHP/MySQL)",
    "cyber" => "Audit de Sécurité / Cryptographie",
    "network" => "Administration Réseau / Windows Server",
    "voip" => "Installation Téléphonie IP (Asterisk)"
];

// Variable pour le message de succès par défaut
$message_confirmation_demande = "Votre demande a été enregistrée. Fatou Gueye Faye reviendra vers vous avec un devis détaillé.";


//------------------------ APROPOS ---------------------
$niveaux_competences = [
    ["nom" => "Développement Web (PHP/MySQL)",     "niveau" => "85%"],
    ["nom" => "Administration Système & Réseau", "niveau" => "75%"],
    ["nom" => "Cybersécurité & OpenSSL",          "niveau" => "70%"],
    ["nom" => "Langage C / Arduino",             "niveau" => "80%"]
];



?>