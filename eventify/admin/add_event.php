<?php
require "../includes/admin_auth.php";
require "../includes/config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("INSERT INTO events (title, description, category, event_date, location, seats, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_POST["title"], $_POST["description"], $_POST["category"], $_POST["event_date"], $_POST["location"], $_POST["seats"], $_POST["image"]]);
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Ajouter</title><link rel="stylesheet" href="../css/style.css"></head>
<body>
<main class="auth-page">
<form method="POST" class="auth-card">
<h1>Ajouter un événement</h1>
<input name="title" placeholder="Titre">
<textarea name="description" placeholder="Description"></textarea>
<input name="category" placeholder="Catégorie">
<input type="date" name="event_date">
<input name="location" placeholder="Lieu">
<input type="number" name="seats" placeholder="Places">
<input name="image" placeholder="URL image">
<button>Ajouter</button>
<p><a href="index.php">Retour</a></p>
</form>
</main>
</body>
</html>
