<?php
require '../db.php';
session_start();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, nom, password FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $user['id'], 'nom' => $user['nom'], 'email' => $email];
        header('Location: dashboard.php');
        exit;
    } else {
        $errors[] = "Identifiants incorrects.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>
<body>
    <h1>Connexion</h1>
    <?php 
        if (!empty($errors)) 
        foreach ($errors as $e) 
        echo "<p style='color:red'>".$e."</p>"; 
    ?>
    <form method="post" action="">
        <label>Email: 
            <input type="email" name="email" required>
        </label><br>
        <label>Mot de passe: 
            <input type="password" name="password" required>
        </label><br>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>