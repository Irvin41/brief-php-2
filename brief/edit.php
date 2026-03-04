<?php
require 'config.php';


if(!isset($_GET['id'])){
    header("location: index.php");
    exit();
}

$id= $_GET['id'];

//  requête SQL pour la modification des données
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nom'], $_POST['prenom'], $_POST['date_naissance'])) {
    $stmt = $pdo->prepare('UPDATE auteur SET nom = ?, prenom = ?, date_naissance = ? WHERE id_auteur = ?');
    $stmt->execute([
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['date_naissance'],
        $_POST['id_auteur']
    ]);
    header("Location: index.php");
    exit();
}
$stmt = $pdo->prepare('SELECT * FROM auteur WHERE id_auteur = ?');
$stmt->execute([$id]);
$auteur = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!doctype html>
<html lang=fr>
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<form method="POST" action="edit.php?id=<?= $id ?>">
    <input type="hidden" name="id_auteur" value="<?= htmlspecialchars($auteur['id_auteur']) ?>">
    <label>Nom :
        <input type="text" name="nom" value="<?= htmlspecialchars($auteur['nom']) ?>">
    </label>
    <label>Prénom :
        <input type="text" name="prenom" value="<?= htmlspecialchars($auteur['prenom']) ?>">
    </label>
    <label>Date de naissance :
        <input type="number" name="date_naissance" value="<?= htmlspecialchars($auteur['date_naissance']) ?>">
    </label>

    <button type="submit">Modifier</button>
</form>
</body>
</html>
