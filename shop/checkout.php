<?php
session_start();
$_SESSION["cart"] = [];
?>
<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<style>
body{font-family:Arial;background:#0b1025;color:white;padding:20px;text-align:center;}
.card{background:#11183a;padding:30px;border-radius:12px;}
a{color:#CED623;font-weight:bold;}
</style>
</head>
<body>

<div class="card">
<h2>✅ Order Successful</h2>
<p>Thank you for shopping at 4RMTECH!</p>
<a href="dashboard_shop.php">Back to Shop</a>
</div>

</body>
</html>
