<?php
include 'db.php';
session_start();

$message = "";

// Form submit 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $phone, $password);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success text-center'>Registration successful! <a href='login.php'>Login</a></div>";
    } else {
        if ($conn->errno === 1062) {
            $message = "<div class='alert alert-warning text-center'>Email already exists. Try another!</div>";
        } else {
            $message = "<div class='alert alert-danger text-center'>Error: " . $stmt->error . "</div>";
        }
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f2f4f7; font-family: sans-serif; }
    .register-box {
      max-width:400px; margin:60px auto; background:#fff; padding:25px;
      border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
  <div class="register-box">
    <h3 class="text-center mb-4">Create Account</h3>

    <?= $message ?>

    <form method="POST">
      <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
      <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
      <input type="text" name="phone" class="form-control mb-3" placeholder="Phone" required>
      <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
      <button class="btn btn-primary w-100">Register</button>
    </form>

    <p class="text-center mt-3">
      Already have an account? <a href="login.php">Login</a>
    </p>
  </div>
</body>
</html>
