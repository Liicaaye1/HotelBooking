<?php
session_start();
require_once("db.php");

// Remove token from DB if exists
if (isset($_COOKIE['admin_token'])) {
    $token = $_COOKIE['admin_token'];
    $stmt = $conn->prepare("DELETE FROM admin_tokens WHERE token=?");
    $stmt->bind_param("s", $token);
    $stmt->execute();

    setcookie("admin_token", "", time() - 3600, "/", "", false, true);
}

// Destroy session
session_unset();
session_destroy();

header("Location: AdminLogin.php");
exit();
