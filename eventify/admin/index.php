<?php
require "../includes/admin_auth.php";
require "../includes/config.php";

$events = $pdo->query("SELECT * FROM events ORDER BY event_date ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Admin Eventify</title><link rel="stylesheet" href="../css/style.css"></head>
<body>
<header class="navbar">
  <a class="logo" href="../index.php">Eventify Admin</a>
  <nav><a href="../index.php">Site</a><a href="add_event.php">Ajouter</a></nav>
</header>
<main class="container">
  <h1>Gestion des événements</h1>
  <div class="box">
    <?php foreach ($events as $event): ?>
      <div class="admin-row">
        <div>
          <h3><?= htmlspecialchars($event["title"]) ?></h3>
          <p><?= htmlspecialchars($event["category"]) ?> - <?= htmlspecialchars($event["event_date"]) ?></p>
        </div>
        <div>
          <a href="edit_event.php?id=<?= $event["id"] ?>">Modifier</a>
          <a class="danger" href="delete_event.php?id=<?= $event["id"] ?>" onclick="return confirm('Supprimer cet événement ?')">Supprimer</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>
</body>
</html>
