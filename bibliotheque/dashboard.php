<?php
require '../db.php';
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$userId = $_SESSION['user']['id'];
$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_fav' && isset($_POST['livre_id'])) {
        $livre_id = (int)$_POST['livre_id'];
        $ins = $pdo->prepare("INSERT IGNORE INTO favoris (utilisateur_id, livre_id) VALUES (?, ?)");
        $ins->execute([$userId, $livre_id]);
        $messages[] = "Livre ajouté aux favoris.";
    }
    if ($_POST['action'] === 'add_livre') {
        $titre = trim($_POST['titre'] ?? '');
        $auteur = trim($_POST['auteur'] ?? '');
        if ($titre === '' || $auteur === '') {
            $messages[] = "Titre et auteur requis.";
        } else {
            $ins = $pdo->prepare("INSERT INTO livres (titre, auteur, utilisateur_id) VALUES (?, ?, ?)");
            $ins->execute([$titre, $auteur, $userId]);
            $messages[] = "Livre ajouté au catalogue.";
        }
    }
}

$stmt = $pdo->query("SELECT l.id, l.titre, l.auteur FROM livres l ORDER BY l.created_at DESC");
$livres = $stmt->fetchAll();

$stmt2 = $pdo->prepare("SELECT f.id, l.titre, l.auteur FROM favoris f JOIN livres l ON f.livre_id = l.id WHERE f.utilisateur_id = ? ORDER BY f.created_at DESC");
$stmt2->execute([$userId]);
$favoris = $stmt2->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>
</head>
<body>
    <h1>Bienvenue <?= $_SESSION['user']['nom'] ?>
    </h1>
    <nav>
        <a href="../logout.php">Se déconnecter</a>
        <a href="index.php">Accueil</a>
    </nav>
    <?php 
        foreach ($messages as $m) 
        echo "<p style='color:green'>".$m."</p>";
    ?>
    <section>
  <h2>Ajouter un livre au catalogue</h2>
  <form method="post">
    <input type="hidden" name="action" value="add_livre">
    <label>Titre: <input type="text" name="titre" required></label><br>
    <label>Auteur: <input type="text" name="auteur" required></label><br>
    <button type="submit">Ajouter</button>
  </form>
    </section>

    <section>
    <h2>Livres disponibles</h2>
    <ul>
        <?php foreach ($livres as $livre): ?>
        <li>
            <strong><?= $livre['titre'] ?></strong>
            <strong><?= $livre['auteur'] ?></strong>
            <form style="display:inline" method="post">
            <input type="hidden" name="action" value="add_fav">
            <input type="hidden" name="livre_id" value="<?= (int)$livre['id'] ?>">
            <button type="submit">Ajouter aux favoris</button>
            </form>
        </li>
        <?php endforeach; ?>
    </ul>
    </section>

    <section>
    <h2>Mes favoris</h2>
    <?php if (empty($favoris)): ?>
        <p>Vous n'avez pas encore de favoris.</p>
    <?php else: ?>
        <ul>
        <?php foreach ($favoris as $f): ?>
            <li><?= $f['titre'] ?> — <?= $f['auteur'] ?></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    </section>

</body>
</html>