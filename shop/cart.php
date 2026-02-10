<?php
session_start();
include "products.php";
$cart = $_SESSION["cart"] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>Cart | 4RMTECH</title>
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
}
h2 {
    margin-bottom: 20px;
}
.back-btn {
    display: inline-block;
    text-decoration: none;
    color: white;
    background: #555;
    padding: 10px 18px;
    border-radius: 8px;
    margin-bottom: 20px;
    transition: 0.3s;
}
.back-btn:hover {
    opacity: 0.9;
}
.cart-item {
    display: flex;
    background: #11183a;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 15px;
    align-items: center;
    gap: 15px;
}
.cart-item img {
    width: 100px;
    border-radius: 10px;
}
.cart-item-details {
    flex: 1;
}
.cart-item-details h3 {
    margin: 0 0 8px 0;
}
.cart-item-details p {
    margin: 4px 0;
}
.remove-btn {
    color: #ff4d4d;
    text-decoration: none;
    font-size: 16px;
    font-weight: bold;
}
.total-card {
    background: #11183a;
    padding: 20px;
    border-radius: 12px;
    margin-top: 20px;
    text-align: right;
}
button {
    background: #CED623;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    margin-left: 10px;
    transition: 0.3s;
}
button:hover {
    opacity: 0.9;
}
@media(max-width:700px){
    .cart-item {
        flex-direction: column;
        align-items: flex-start;
    }
    .cart-item img {
        width: 100%;
        max-width: 200px;
    }
}
</style>
</head>
<body>
<div class="container">

<!-- Back Button at the top -->
<a href="dashboard_shop.php" class="back-btn">← Back to Shop</a>

<h2>Your Cart</h2>

<?php if(!$cart): ?>
<p>Cart is empty.</p>
<?php endif; ?>

<?php foreach($cart as $id=>$qty):
$p = $products[$id];
$sub = $p["price"] * $qty;
$total += $sub;
?>
<div class="cart-item">
    <img src="<?= $p['img'] ?>" alt="<?= $p['name'] ?>">
    <div class="cart-item-details">
        <h3><?= $p["name"] ?></h3>
        <p>Price: ₱<?= number_format($p["price"]) ?></p>
        <p>Quantity: <?= $qty ?></p>
        <p>Subtotal: ₱<?= number_format($sub) ?></p>
    </div>
    <a class="remove-btn" href="remove.php?id=<?= $id ?>">❌ Remove</a>
</div>
<?php endforeach; ?>

<?php if($cart): ?>
<div class="total-card">
    <h3>Total: ₱<?= number_format($total) ?></h3>
    <form action="checkout.php" method="POST" style="display:inline;">
        <button type="submit">Checkout</button>
    </form>
    <a href="dashboard_shop.php" class="back-btn">Back to Shop</a>
</div>
<?php endif; ?>

</div>
</body>
</html>
