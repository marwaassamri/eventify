<?php
require "../includes/admin_auth.php";
require "../includes/config.php";

$id = $_GET["id"] ?? null;
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("UPDATE events SET title=?, description=?, category=?, event_date=?, location=?, seats=?, image=? WHERE id=?");
    $stmt->execute([$_POST["title"], $_POST["description"], $_POST["category"], $_POST["event_date"], $_POST["location"], $_POST["seats"], $_POST["image"], $id]);
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier</title><link rel="stylesheet" href="../css/style.css"></head>
<body>
<main class="auth-page">
<form method="POST" class="auth-card">
<h1>Modifier</h1>
<input name="title" value="<?= htmlspecialchars($event["title"]) ?>">
<textarea name="description"><?= htmlspecialchars($event["description"]) ?></textarea>
<input name="category" value="<?= htmlspecialchars($event["category"]) ?>">
<input type="date" name="event_date" value="<?= htmlspecialchars($event["event_date"]) ?>">
<input name="location" value="<?= htmlspecialchars($event["location"]) ?>">
<input type="number" name="seats" value="<?= htmlspecialchars($event["seats"]) ?>">
<input name="image" value="<?= htmlspecialchars($event["image"]) ?>">
<button>Enregistrer</button>
<p><a href="index.php">Retour</a></p>
</form>
</main>
</body>
</html>
