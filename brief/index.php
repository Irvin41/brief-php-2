<?php
// importation du fichier de config
require "config.php";

// insertion des données avec une requête préparées
// Si la méthode post a été utilisée
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nom'], $_POST['prenom'], $_POST['date_naissance'])) {
    $stmt = $pdo->prepare('INSERT INTO auteur (nom, prenom, date_naissance) VALUES (?, ?, ?)');
    $stmt->execute([
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['date_naissance']
    ]);
    header('Location: index.php');
    exit;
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
                <td>
                    <a href="edit.php?id=<?= $a['id_auteur'];?>">Modifier"</a>
                </td>
                <td>
                    <a href="delete.php?id=<?= $a['id_auteur'];?>"
                    onclick="return confirm('Voulez vous vraiment supprimer cet auteur?');"
                    >Supprimer"</a>
                </td>

            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Auteur inconnu</p>
<?php endif; ?>
<br>
<h2>Ajouter un auteur</h2>
<form method="POST" action="index.php">
    <label>Nom :
        <input type="text" name="nom" required>
    </label>
    <label>Prénom :
        <input type="text" name="prenom" required>
    </label>
    <label>Date de naissance :
        <input type="number" name="date_naissance" required>
    </label>
    <button type="submit">Ajouter</button>
</form>
</body>
</html>