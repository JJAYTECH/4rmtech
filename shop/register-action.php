<?php
session_start();

// Get form data
$shop_name = trim($_POST['shop_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Initialize shop users array if not exists
if(!isset($_SESSION['shop_users'])) {
    $_SESSION['shop_users'] = [];
}

// Simple validation
if(empty($shop_name) || empty($email) || empty($password) || empty($confirm_password)) {
    $_SESSION['error'] = "All fields are required.";
    header("Location: shop-register.php");
    exit;
}

if($password !== $confirm_password) {
    $_SESSION['error'] = "Passwords do not match.";
    header("Location: shop-register.php");
    exit;
}

// Check if username or email already exists
foreach($_SESSION['shop_users'] as $user) {
    if($user['shop_name'] === $shop_name) {
        $_SESSION['error'] = "Shop Name already exists.";
        header("Location: shop-register.php");
        exit;
    }
    if($user['email'] === $email) {
        $_SESSION['error'] = "Email already registered.";
        header("Location: shop-register.php");
        exit;
    }
}

// Hash password (basic)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Save new user
$_SESSION['shop_users'][] = [
    'shop_name' => $shop_name,
    'email' => $email,
    'password' => $hashed_password
];

// Success message
$_SESSION['success'] = "Registration successful. Please login.";

// Redirect to login page
header("Location: shop-login.php");
exit;
?>
