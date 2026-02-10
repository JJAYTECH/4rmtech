<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shop Login | 4RMTECH</title>
<style>
/* General Body */
body {
  font-family: 'Arial', sans-serif;
  background: linear-gradient(135deg, #0b1025, #1a1f3a);
  color: white;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  margin: 0;
}

/* Form Container */
form {
  background: #11183a;
  padding: 40px 30px 30px 30px;
  border-radius: 15px;
  width: 360px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.5);
  text-align: center;
  position: relative;
}

/* Logo */
form .logo {
  width: 80px;
  margin-bottom: 20px;
}

/* Headline */
form h2 {
  margin-bottom: 20px;
  font-size: 24px;
  letter-spacing: 1px;
}

/* Input Fields */
input {
  width: 100%;
  padding: 14px;
  margin-top: 12px;
  border-radius: 8px;
  border: none;
  background: #1a1f3a;
  color: white;
  font-size: 14px;
}
input::placeholder {
  color: #aaa;
}

/* Buttons Container */
.buttons {
  display: flex;
  gap: 10px;
  margin-top: 15px;
  flex-wrap: wrap;
  justify-content: space-between;
}

/* Buttons */
button, .buttons a {
  flex: 1;                 /* Equal width */
  padding: 12px;
  border-radius: 8px;
  border: none;
  font-weight: bold;
  cursor: pointer;
  text-align: center;
  transition: 0.3s;
  text-decoration: none;
  display: inline-block;
}
button:hover, .buttons a:hover {
  opacity: 0.9;
}

/* Login Button */
button.login-btn {
  background: #CED623;
  color: #0b1025;
}

/* Back Button */
a.back-btn {
  background: #555;
  color: white;
}

/* Register Button */
a.register-btn {
  background: #4CAF50;  /* Green color for register */
  color: white;
}

/* Error Message */
.error {
  color: #ff8080;
  font-size: 14px;
  margin-bottom: 10px;
}

/* Responsive */
@media(max-width: 400px){
  form {
    width: 90%;
    padding: 30px 20px 20px 20px;
  }
  .buttons {
    flex-direction: column;
  }
  button, .buttons a {
    width: 100%;
  }
}
</style>
</head>
<body>

<form action="auth.php" method="POST">
  <!-- Logo Image -->
  <img src="../assets/img/logo-4rmtech.png" alt="4RMTECH Logo" class="logo">

  <h2>4RMTECH Shop Login</h2>

  <?php if(isset($_SESSION["error"])): ?>
    <p class="error"><?= $_SESSION["error"]; unset($_SESSION["error"]); ?></p>
  <?php endif; ?>

  <input type="text" name="username" placeholder="Username" required>
  <input type="password" name="password" placeholder="Password" required>

  <!-- Buttons -->
  <div class="buttons">
    <button type="submit" class="login-btn">Login</button>
    <a href="./shop-register.php" class="register-btn">Register</a>
    <a href="../index.html" class="back-btn">Back</a>
  </div>

</form>

</body>
</html>
