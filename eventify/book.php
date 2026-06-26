<?php
require "includes/auth.php";
require "includes/config.php";

$id = $_GET["id"] ?? null;

$stmt = $pdo->prepare("SELECT id FROM bookings WHERE user_id = ? AND event_id = ?");
$stmt->execute([$_SESSION["user_id"], $id]);

if (!$stmt->fetch()) {
    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, event_id) VALUES (?, ?)");
    $stmt->execute([$_SESSION["user_id"], $id]);
}

header("Location: my_bookings.php");
exit();
?>
