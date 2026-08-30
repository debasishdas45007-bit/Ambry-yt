
<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

if (isset($_GET['remove'])) {
    $del = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $del->execute([(int)$_GET['remove'], $user_id]);
    header("Location: cart.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $cart_id => $qty) {
        $qty = max(1, (int)$qty);
        $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $update->execute([$qty, (int)$cart_id, $user_id]);
    }
    header("Location: cart.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT cart.id AS cart_id, cart.quantity, products.id AS product_id,
           products.name, products.price, products.image
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?
");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Cart | Ambry</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">AMBRY</a>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Shop</a></li>
        <li><a href="cart.php">Cart</a></li>
    </ul>
</nav>

<h2 class="section-title">Your Cart</h2>

<?php if (count($items) === 0): ?>
    <p style="text-align:center; margin:40px;">Your cart is empty. <a href="products.php" style="color:#c9a86a;">Browse fragrances →</a></p>
<?php else: ?>
<form method="POST">
<table class="cart-table">
    <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr>
    <?php foreach ($items as $item): ?>
    <tr>
        <td style="display:flex; align-items:center; gap:15px;">
            <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="">
            <?php echo htmlspecialchars($item['name']); ?>
        </td>
        <td>$<?php echo number_format($item['price'], 2); ?></td>
        <td>
            <input type="number" name="qty[<?php echo $item['cart_id']; ?>]"
                   value="<?php echo $item['quantity']; ?>" min="1" style="width:60px; padding:6px;">
        </td>
        <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
        <td><a href="cart.php?remove=<?php echo $item['cart_id']; ?>" style="color:red;">Remove</a></td>
    </tr>
    <?php endforeach; ?>
</table>

<div class="cart-summary">
    <button type="submit" name="update_cart" class="btn-gold" style="width:auto; padding:10px 25px;">Update Cart</button>
    <p style="margin-top:15px;">Total: <strong>$<?php echo number_format($total, 2); ?></strong></p>
    <a href="checkout.php" class="btn-gold" style="display:inline-block; margin-top:15px;">Proceed to Checkout</a>
</div>
</form>
<?php endif; ?>

<footer>&copy; <?php echo date('Y'); ?> AMBRY — All rights reserved.</footer>

</body>
</html>