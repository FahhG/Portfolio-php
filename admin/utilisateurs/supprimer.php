<?php
// 1. Protection centralisée : vérifie la session admin
require_once '../verif.php'; 

// 2. Vérification de la méthode POST pour empêcher l'accès via une URL directe
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 3. Vérification du jeton CSRF pour bloquer les requêtes malveillantes
    if (isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
        
        $id_a_supprimer = (int)$_POST['id'];
        
        // 4. Sécurité : Empêcher l'administrateur connecté de se supprimer lui-même
        if ($id_a_supprimer !== (int)$_SESSION['admin_id']) {
            
            // 5. Requête préparée pour supprimer l'administrateur
            $stmt = $bdd->prepare("DELETE FROM administrateurs WHERE id = ?");
            $stmt->execute([$id_a_supprimer]);
        }
    }
}

// 6. Redirection finale vers la liste
header("Location: index.php");
exit();