<?php
session_start();
if (!isset($_SESSION["shop_user"])) {
    header("Location: shop-login.php");
    exit;
}
include "products.php";

// Handle category filter
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'all';
?>
<!DOCTYPE html>
<html>
<head>
<title>Shop Dashboard | 4RMTECH</title>
<style>
body {
    font-family: Arial;
    background: #0b1025;
    color: white;
    padding: 20px;
}
.top {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}
a {
    color: #CED623;
    text-decoration: none;
    font-weight: bold;
}
.categories {
    margin-bottom: 20px;
}
.categories a {
    margin-right: 10px;
    padding: 6px 12px;
    background: #11183a;
    border-radius: 6px;
    color: #CED623;
    text-decoration: none;
}
.categories a.active {
    background: #CED623;
    color: #0b1025;
}
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
}
.card {
    background: #11183a;
    border-radius: 12px;
    padding: 15px;
    text-align: center;
}
.card img {
    width: 100%;
    border-radius: 10px;
    cursor: pointer; /* clickable */
}
.price {
    color: #CED623;
    font-weight: bold;
}
.star {
    color: gold;
}
button {
    background: #CED623;
    border: none;
    padding: 8px 14px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
}
</style>
</head>
<body>

<div class="top">
  <h2>Welcome, <?= $_SESSION["shop_user"]; ?> 👋</h2>
  <div>
    <a href="cart.php">🛒 Cart</a> |
    <a href="logout.php">Logout</a>
  </div>
</div>

<!-- Categories Filter -->
<!-- Categories Filter -->
<div class="categories">
  <a href="?category=all" class="<?= $selected_category=='all'?'active':'' ?>">All Products</a>
  <a href="?category=pcset" class="<?= $selected_category=='pcset'?'active':'' ?>">PC Set</a>
  <a href="?category=pccase" class="<?= $selected_category=='pccase'?'active':'' ?>">PC Case</a>
  <a href="?category=gpu" class="<?= $selected_category=='gpu'?'active':'' ?>">GPU</a>
  <a href="?category=laptop" class="<?= $selected_category=='laptop'?'active':'' ?>">Laptop</a>
  <a href="?category=monitor" class="<?= $selected_category=='monitor'?'active':'' ?>">Monitor</a>
  <a href="?category=routers" class="<?= $selected_category=='routers'?'active':'' ?>">Routers</a>
  <a href="?category=cctv" class="<?= $selected_category=='cctv'?'active':'' ?>">CCTV</a>
  <a href="?category=actioncam" class="<?= $selected_category=='actioncam'?'active':'' ?>">Action Cam</a>
</div>


<div class="grid">
<?php
foreach($products as $id=>$p):
    // Skip if category filter is applied and doesn't match
    if ($selected_category != 'all' && $p['category'] != $selected_category) continue;
?>
  <div class="card">
    <a href="product.php?id=<?= $id ?>"><img src="<?= $p["img"] ?>" alt="<?= $p["name"] ?>"></a>
    <h3><?= $p["name"] ?></h3>
    <div class="star"><?= str_repeat("⭐",$p["rating"]) ?></div>
    <p class="price">₱<?= number_format($p["price"]) ?></p>
    <form action="addcart.php" method="POST">
      <input type="hidden" name="id" value="<?= $id ?>">
      <button>Add to Cart</button>
    </form>
  </div>
<?php endforeach; ?>
</div>

</body>
</html>
