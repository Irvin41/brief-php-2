<?php

require 'config.php';

if (!isset($_GET['id'])) {
    header("location: index.php");
    exit();
}

$id = $_GET['id'];

// Requête sql de suppression
$stmt = $pdo->prepare('DELETE FROM auteur WHERE id_auteur = ?');
$stmt->execute([$id]);
// redirection vers l'accueil
header('Location: index.php');
exit;
?>
