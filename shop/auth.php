<?php
session_start();

/* FREE DEMO ACCOUNT */
$validUser = "4rmtech";
$validPass = "4rmtech";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($username === $validUser && $password === $validPass) {
        $_SESSION["shop_user"] = $username;
        header("Location: dashboard_shop.php");
        exit;
    } else {
        $_SESSION["error"] = "Invalid username or password";
        header("Location: shop-login.php");
        exit;
    }
}
