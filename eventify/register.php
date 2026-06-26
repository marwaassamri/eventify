<?php
session_start();
require "includes/config.php";
require "includes/functions.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = clean($_POST["name"]);
    $email = clean($_POST["email"]);
    $password = $_POST["password"];

    if ($name && $email && $password) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hash]);
            header("Location: login.php");
            exit();
        } catch (PDOException $e) {
            $error = "Cet email est déjà utilisé.";
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Inscription</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<main class="auth-page">
  <form method="POST" class="auth-card">
    <h1>Créer un compte</h1>
    <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <input type="text" name="name" placeholder="Nom complet">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Mot de passe">
    <button type="submit">S'inscrire</button>
    <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
  </form>
</main>
</body>
</html>
