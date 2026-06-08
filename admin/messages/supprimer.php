<?php
require_once '../verif.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
    $stmt = $bdd->prepare("DELETE FROM messages_contact WHERE id = ?");
    $stmt->execute([$_POST['id']]);
}
header("Location: index.php");
exit();