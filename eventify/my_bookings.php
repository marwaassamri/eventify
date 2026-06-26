<?php
require "includes/auth.php";
require "includes/config.php";

$stmt = $pdo->prepare("
    SELECT bookings.id AS booking_id, events.*
    FROM bookings
    JOIN events ON bookings.event_id = events.id
    WHERE bookings.user_id = ?
    ORDER BY events.event_date ASC
");
$stmt->execute([$_SESSION["user_id"]]);
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mes réservations</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="navbar">
  <a class="logo" href="index.php">Eventify</a>
  <nav><a href="index.php">Événements</a><a href="logout.php">Déconnexion</a></nav>
</header>

<main class="container">
  <h1>Mes réservations</h1>

  <?php if (!$bookings): ?>
    <div class="box"><p>Aucune réservation pour le moment.</p><a href="index.php">Voir les événements</a></div>
  <?php endif; ?>

  <?php foreach ($bookings as $booking): ?>
    <div class="booking-row">
      <img src="<?= htmlspecialchars($booking["image"]) ?>" alt="">
      <div>
        <h3><?= htmlspecialchars($booking["title"]) ?></h3>
        <p><?= htmlspecialchars($booking["location"]) ?> - <?= htmlspecialchars($booking["event_date"]) ?></p>
      </div>
      <a class="danger" href="cancel_booking.php?id=<?= $booking["booking_id"] ?>">Annuler</a>
    </div>
  <?php endforeach; ?>
</main>
</body>
</html>
