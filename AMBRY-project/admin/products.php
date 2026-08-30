<?php
require_once '../config/database.php';
require_once 'auth-check.php';

$products = $conn->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Products | Ambry Admin</title>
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
    <h2>Manage Products</h2>
    <a href="add-product.php" class="btn-gold" style="display:inline-block; margin:15px 0; width:auto; padding:12px 25px;">+ Add New Product</a>

    <table class="admin-table">
        <tr>
            <th>ID</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th>
        </tr>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?php echo $p['id']; ?></td>
            <td><img src="../images/<?php echo htmlspecialchars($p['image']); ?>" style="width:50px; height:50px; object-fit:cover;"></td>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td><?php echo htmlspecialchars($p['category']); ?></td>
            <td>$<?php echo number_format($p['price'], 2); ?></td>
            <td><?php echo $p['stock']; ?></td>
            <td>
                <a href="edit-product.php?id=<?php echo $p['id']; ?>" style="color:#c9a86a;">Edit</a> |
                <a href="delete-product.php?id=<?php echo $p['id']; ?>" style="color:red;" onclick="return confirm('Delete this product?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
