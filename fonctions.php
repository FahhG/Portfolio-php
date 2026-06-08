<?php
// ============================================================
// fonctions.php
// Fonctions utilitaires sécurisées
// ============================================================

// --- Démarrage de session robuste ---
if (session_status() === PHP_SESSION_NONE) {
    // Empêche l'accès aux cookies de session par JavaScript (sécurité XSS)
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict']);
    session_start();
}

// ------------------------------------------------------------
// Protection XSS
// ------------------------------------------------------------
function h(string $valeur): string {
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}

// ------------------------------------------------------------
// Journalisation des visites
// ------------------------------------------------------------
function enregistrer_visite(PDO $bdd, string $page): void {
    try {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $ip = explode(',', $ip)[0]; // Au cas où plusieurs IPs sont transmises

        $sql  = "INSERT INTO visites (adresse_ip, page) VALUES (:ip, :page)";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([':ip' => trim($ip), ':page' => $page]);
    } catch (PDOException $e) {
        error_log('[VISITE ERROR] ' . $e->getMessage());
    }
}

// ------------------------------------------------------------
// Génération et vérification CSRF
// ------------------------------------------------------------
function generer_csrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifier_csrf(string $token_recu): bool {
    return !empty($_SESSION['csrf_token']) && 
           !empty($token_recu) && 
           hash_equals($_SESSION['csrf_token'], $token_recu);
}

// ------------------------------------------------------------
// Vérification Admin
// ------------------------------------------------------------
function verifier_admin(): void {
    // Si pas connecté, redirection forcée
    if (empty($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
        header('Location: login.php'); // Redirige vers le login du dossier courant
        exit();
    }
}

function renouveler_csrf(): void {
    unset($_SESSION['csrf_token']);
}
?>