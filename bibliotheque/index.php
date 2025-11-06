<?php
require "../db.php";
$stmt = $pdo->query("SELECT l.id, l.titre, l.auteur, u.nom AS createur
                     FROM livres l
                     LEFT JOIN utilisateurs u ON l.utilisateur_id = u.id
                     ORDER BY l.created_at DESC");
$livres = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliotheque</title>
</head>
<body>
    <h1>Liste des livres</h1>
    <nav>
        <a href="register.php">S'inscrire</a>
        <a href="login.php">Se connecter</a>
    </nav>
    <ul>
        <?php foreach ($livres as $livre): ?>
            <li>
                <strong><?=$livre["titre"]?> par </strong>
                <strong><?=$livre["auteur"]?></strong>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>