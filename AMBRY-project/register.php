<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->fetch()) {
        $error = "An account with this email already exists.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $insert = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $insert->execute([$name, $email, $hashed]);

        $_SESSION['user_id'] = $conn->lastInsertId();
        $_SESSION['user_name'] = $name;
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | Ambry</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">AMBRY</a>
    <ul><li><a href="index.php">Home</a></li><li><a href="products.php">Shop</a></li></ul>
</nav>

<div class="form-container">
    <h2>Create Account</h2>
    <?php if (isset($error)): ?><p style="color:red; text-align:center;"><?php echo $error; ?></p><?php endif; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn-gold">Register</button>
    </form>
    <p style="text-align:center; margin-top:15px;">
        Already have an account? <a href="login.php" style="color:#c9a86a;">Login here</a>
    </p>
</div>

<script src="js/script.js"></script>
</body>
</html>