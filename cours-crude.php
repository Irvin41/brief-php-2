<?php

    //Informations de connexion à la BDD
$host = "localhost";
$dbname = "bibliotheque";
$user = "root";
$pass = "root";

try{
    // création d'une instance PDO ( Php Data Object )
    $pdo = new PDO("mysql:host=$host; dbname=$dbname; charset=utf8", $user,$pass);
    // configuration de PDO en cas d'exception
    $pdo -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
} catch(PDOException $e){
// en cas d'erreur
    die("erreur de connexion : " .$e->getMessage());
}

// Préparation de la requête
$query ="Select * from auteur";

// execution de la requête
$stmt = $pdo -> query($query);

// récuperation des données ( un tableau associatif )
$auteur = $stmt->fetchAll(PDO::FETCH_ASSOC);

//print_r($auteur) pour vérifier que les données s'affichent
?>

<!doctype html>
<html lang=fr>
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Liste des auteurs</title>
</head>
<body>
<?php if (!empty($auteur)): ?>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Date de naissance</th>
        </tr>

    </thead>

    <tbody>
    <! -- PHP -- >
    <?php foreach ($auteur as $a): ?>
        <tr>
            <td><?= htmlspecialchars( $a['id_auteur']) ?></td>
            <td><?= htmlspecialchars( $a['nom']) ?></td>
            <td><?= htmlspecialchars( $a['prenom']) ?></td>
            <td><?= htmlspecialchars( $a['date_naissance']) ?></td>

        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>Auteur inconnu</p>
<?php endif; ?>
</body>
</html>
