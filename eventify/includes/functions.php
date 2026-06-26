<?php
function clean($value) {
    return htmlspecialchars(trim($value));
}

function isLoggedIn() {
    return isset($_SESSION["user_id"]);
}

function isAdmin() {
    return isset($_SESSION["role"]) && $_SESSION["role"] === "admin";
}
?>
