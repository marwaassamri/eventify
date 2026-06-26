<?php
require "../includes/admin_auth.php";
require "../includes/config.php";

$id = $_GET["id"] ?? null;
$stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit();
?>
