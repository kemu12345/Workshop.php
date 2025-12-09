<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
  <h2>Create Account</h2>

  <?php if (!empty($_GET['success'])): ?>
    <p class="success">Registration successful! You can now log in.</p>
  <?php elseif (!empty($_GET['error'])): ?>
    <p class="error"><?= htmlspecialchars($_GET['error']) ?></p>
  <?php endif; ?>

  <form action="process-registration.php" method="POST">
    <input type="text" name="name" placeholder="Full Name" required value="<?= $_GET['name'] ?? '' ?>"><br><br>
    <input type="email" name="email" placeholder="Email" required value="<?= $_GET['email'] ?? '' ?>"><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required><br><br>
    <button type="submit">Register</button>
  </form>

  <p><a href="login.php">Already have an account? Login</a></p>
</div>
</body>
</html>