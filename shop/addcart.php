<?php
session_start();
$id = $_POST["id"];

if (!isset($_SESSION["cart"])) {
  $_SESSION["cart"] = [];
}

$_SESSION["cart"][$id] = ($_SESSION["cart"][$id] ?? 0) + 1;

header("Location: dashboard_shop.php");
