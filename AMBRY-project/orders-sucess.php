
<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id = (int)$_GET['order_id'];
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Confirmed | Ambry</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">AMBRY</a>
    <ul><li><a href="index.php">Home</a></li><li><a href="products.php">Shop</a></li></ul>
</nav>

<div style="max-width:500px; margin:80px auto; text-align:center;">
    <h1 style="color:#c9a86a; font-size:60px;">✓</h1>
    <h2>Thank You for Your Order!</h2>
    <p style="margin:20px 0; color:#555;">
        Order <strong>#<?php echo $order['id']; ?></strong> has been placed successfully.<br>
        Total: <strong>$<?php echo number_format($order['total_amount'], 2); ?></strong>
    </p>
    <p style="margin-bottom:30px; color:#888; font-size:14px;">
        We'll deliver to: <?php echo htmlspecialchars($order['shipping_address']); ?>
    </p>
    <a href="products.php" class="btn-gold">Continue Shopping</a>
</div>

<footer>&copy; <?php echo date('Y'); ?> AMBRY — All rights reserved.</footer>

</body>
</html>