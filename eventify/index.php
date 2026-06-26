<?php
session_start();
require "includes/config.php";
require "includes/functions.php";

$search = $_GET["search"] ?? "";
$category = $_GET["category"] ?? "";

$sql = "SELECT * FROM events WHERE 1";
$params = [];

if ($search) {
    $sql .= " AND title LIKE ?";
    $params[] = "%" . $search . "%";
}

if ($category) {
    $sql .= " AND category = ?";
    $params[] = $category;
}

$sql .= " ORDER BY event_date ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();

$categories = $pdo->query("SELECT DISTINCT category FROM events ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Eventify</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="navbar">
  <a class="logo" href="index.php">Eventify</a>
  <nav>
    <a href="index.php">Événements</a>
    <?php if (isLoggedIn()): ?>
      <a href="my_bookings.php">Mes réservations</a>
      <?php if (isAdmin()): ?><a href="admin/index.php">Admin</a><?php endif; ?>
      <a href="logout.php">Déconnexion</a>
    <?php else: ?>
      <a href="login.php">Connexion</a>
    <?php endif; ?>
  </nav>
</header>

<section class="hero">
  <div>
    <span>Réservez simplement</span>
    <h1>Trouvez des événements qui vous inspirent.</h1>
    <p>Eventify est une plateforme simple pour découvrir, réserver et gérer des événements.</p>
  </div>
</section>

<main class="container">
  <form class="filters" method="GET">
    <input type="text" name="search" placeholder="Rechercher un événement..." value="<?= htmlspecialchars($search) ?>">
    <select name="category">
      <option value="">Toutes les catégories</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?= htmlspecialchars($cat) ?>" <?= $category === $cat ? "selected" : "" ?>>
          <?= htmlspecialchars($cat) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Filtrer</button>
  </form>

  <section class="grid">
    <?php foreach ($events as $event): ?>
      <article class="event-card">
        <img src="<?= htmlspecialchars($event["image"]) ?>" alt="">
        <div class="event-info">
          <span><?= htmlspecialchars($event["category"]) ?></span>
          <h3><?= htmlspecialchars($event["title"]) ?></h3>
          <p><?= htmlspecialchars(substr($event["description"], 0, 95)) ?>...</p>
          <div class="meta">
            <small>📍 <?= htmlspecialchars($event["location"]) ?></small>
            <small>📅 <?= htmlspecialchars($event["event_date"]) ?></small>
          </div>
          <a href="event.php?id=<?= $event["id"] ?>">Voir l'événement</a>
        </div>
      </article>
    <?php endforeach; ?>
  </section>
</main>

<script src="js/script.js"></script>
</body>
</html>
