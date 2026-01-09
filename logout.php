<?php
session_start();
include("db.php");

if (isset($_COOKIE['remember_token'])) {
    $stmt = $conn->prepare("DELETE FROM user_tokens WHERE token=?");
    $stmt->bind_param("s", $_COOKIE['remember_token']);
    $stmt->execute();

    setcookie("remember_token", "", time() - 3600, "/");
}

session_unset();
session_destroy();

header("Location: home.php");
exit;
?>