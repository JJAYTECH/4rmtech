<?php
session_start();
if (!isset($_SESSION["shop_user"])) {
    header("Location: ../shop-login.php");
    exit;
}
include "products.php";

// Get product ID from URL
if (!isset($_GET['id']) || !isset($products[$_GET['id']])) {
    echo "Product not found!";
    exit;
}

$id = $_GET['id'];
$p = $products[$id];
?>
<!DOCTYPE html>
<html>
<head>
<title><?= $p['name']; ?> | 4RMTECH</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #0b1025;
    color: white;
    padding: 20px;
}
.container {
    max-width: 900px;
    margin: 0 auto;
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
}
.image-section, .details-section {
    flex: 1;
    min-width: 300px;
}
.image-section img {
    width: 100%;
    border-radius: 12px;
    transition: transform 0.2s;
}
.image-section img:hover {
    transform: scale(1.05);
}
.details-section h1 {
    font-size: 28px;
    margin-bottom: 10px;
}
.details-section .price {
    font-size: 24px;
    color: #CED623;
    font-weight: bold;
    margin-bottom: 10px;
}
.details-section .star {
    color: gold;
    margin-bottom: 10px;
}
.details-section .category {
    background: #11183a;
    color: #CED623;
    padding: 5px 12px;
    border-radius: 6px;
    display: inline-block;
    margin-bottom: 15px;
}
button {
    background: #CED623;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    font-size: 16px;
}
button:hover {
    opacity: 0.9;
}
.back-btn {
    background: #555;
    margin-top: 20px;
}
@media(max-width: 700px){
    .container {
        flex-direction: column;
    }
}
</style>
</head>
<body>

<a href="dashboard_shop.php" 
   class="back-btn" 
   style="display:inline-block;text-decoration:none;color:white;padding:8px 15px;border-radius:6px;background:#555;margin-bottom:20px;">
   ← Back to Shop
</a>

<div class="container">
    <div class="image-section">
        <img src="<?= $p['img'] ?>" alt="<?= $p['name'] ?>">
    </div>
    <div class="details-section">
        <h1><?= $p['name'] ?></h1>
        <div class="price">₱<?= number_format($p['price']) ?></div>
        <div class="star"><?= str_repeat("⭐",$p['rating']) ?></div>
        <div class="category"><?= strtoupper($p['category']) ?></div>
        <form action="addcart.php" method="POST">
            <input type="hidden" name="id" value="<?= $id ?>">
            <button type="submit">Add to Cart</button>
        </form>
    </div>
</div>

</body>
</html>
