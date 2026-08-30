<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT cart.id AS cart_id, cart.quantity, products.id AS product_id,
           products.name, products.price
    FROM cart JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?
");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($items) === 0) {
    header("Location: cart.php");
    exit;
}

$total = 0;
foreach ($items as $item) { $total += $item['price'] * $item['quantity']; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address']);

    if ($address === '') {
        $error = "Please enter a shipping address.";
    } else {
        $conn->beginTransaction();
        try {
            $orderStmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, status) VALUES (?, ?, ?, 'Pending')");
            $orderStmt->execute([$user_id, $total, $address]);
            $order_id = $conn->lastInsertId();

            $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($items as $item) {
                $itemStmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
                $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")
                     ->execute([$item['quantity'], $item['product_id']]);
            }

            $conn->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$user_id]);

            $conn->commit();
            header("Location: orders-success.php?order_id=" . $order_id);
            exit;
        } catch (Exception $e) {
            $conn->rollBack();
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout | Ambry</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">AMBRY</a>
    <ul><li><a href="index.php">Home</a></li><li><a href="products.php">Shop</a></li><li><a href="cart.php">Cart</a></li></ul>
</nav>

<div class="form-container">
    <h2>Checkout</h2>
    <p style="text-align:center; margin-bottom:20px;">Order Total: <strong>$<?php echo number_format($total, 2); ?></strong></p>

    <?php if (isset($error)): ?>
        <p style="color:red; text-align:center;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST">
        <textarea name="address" rows="4" placeholder="Enter your full shipping address" required></textarea>
        <button type="submit" class="btn-gold">Place Order</button>
    </form>
</div>

<footer>&copy; <?php echo date('Y'); ?> AMBRY — All rights reserved.</footer>

<script src="js/script.js"></script>
</body>
</html>