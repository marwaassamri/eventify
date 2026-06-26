<?php
session_start();
require "includes/config.php";
require "includes/functions.php";

$id = $_GET["id"] ?? null;
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    header("Location: index.php");
    exit();
}

$booked = false;
if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT id FROM bookings WHERE user_id = ? AND event_id = ?");
    $stmt->execute([$_SESSION["user_id"], $id]);
    $booked = $stmt->fetch() ? true : false;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($event["title"]) ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="navbar">
  <a class="logo" href="index.php">Eventify</a>
  <nav><a href="index.php">Retour</a></nav>
</header>

<main class="container">
  <section class="detail">
    <img src="<?= htmlspecialchars($event["image"]) ?>" alt="">
    <div>
      <span><?= htmlspecialchars($event["category"]) ?></span>
      <h1><?= htmlspecialchars($event["title"]) ?></h1>
      <p><?= htmlspecialchars($event["description"]) ?></p>
      <ul>
        <li>📍 Lieu : <?= htmlspecialchars($event["location"]) ?></li>
        <li>📅 Date : <?= htmlspecialchars($event["event_date"]) ?></li>
        <li>🎟️ Places disponibles : <?= htmlspecialchars($event["seats"]) ?></li>
      </ul>

      <?php if (!isLoggedIn()): ?>
        <a class="btn" href="login.php">Se connecter pour réserver</a>
      <?php elseif ($booked): ?>
        <p class="success">Vous avez déjà réservé cet événement.</p>
      <?php else: ?>
        <a class="btn" href="book.php?id=<?= $event["id"] ?>">Réserver ma place</a>
      <?php endif; ?>
    </div>
  </section>
</main>
</body>
</html>
