
<?php
require_once '../config/database.php';
require_once 'auth-check.php';

$totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalRevenue = $conn->query("SELECT SUM(total_amount) FROM orders WHERE status != 'Cancelled'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | Ambry Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="admin-sidebar">
    <h2 style="text-align:center; color:#c9a86a; margin-bottom:20px;">AMBRY</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="products.php">Products</a>
    <a href="add-product.php">Add Product</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="admin-content">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></h2>

    <div style="display:flex; gap:20px; margin-top:30px; flex-wrap:wrap;">
        <div style="background:#fff; padding:25px 35px; flex:1; min-width:200px;">
            <p style="color:#888; font-size:13px;">TOTAL PRODUCTS</p>
            <h2><?php echo $totalProducts; ?></h2>
        </div>
        <div style="background:#fff; padding:25px 35px; flex:1; min-width:200px;">
            <p style="color:#888; font-size:13px;">TOTAL ORDERS</p>
            <h2><?php echo $totalOrders; ?></h2>
        </div>
        <div style="background:#fff; padding:25px 35px; flex:1; min-width:200px;">
            <p style="color:#888; font-size:13px;">TOTAL CUSTOMERS</p>
            <h2><?php echo $totalUsers; ?></h2>
        </div>
        <div style="background:#fff; padding:25px 35px; flex:1; min-width:200px;">
            <p style="color:#888; font-size:13px;">TOTAL REVENUE</p>
            <h2>$<?php echo number_format($totalRevenue ?? 0, 2); ?></h2>
        </div>
    </div>
</div>

</body>
</html>