
<?php
require_once '../config/database.php';
require_once 'auth-check.php';

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) { die("Product not found."); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $category = $_POST['category'];
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $description = trim($_POST['description']);
    $imageName = $product['image'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $imageName);
    }

    $update = $conn->prepare("UPDATE products SET name=?, category=?, price=?, stock=?, description=?, image=? WHERE id=?");
    $update->execute([$name, $category, $price, $stock, $description, $imageName, $id]);

    header("Location: products.php");
    exit;
}

$categories = ['Signature Collection', 'Fresh & Citrus', 'Woody & Musk', 'Floral Notes', 'Limited Edition', 'Unisex'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Product | Ambry Admin</title>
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
    <div class="form-container" style="margin:0;">
        <h2>Edit Product</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            <select name="category" required style="width:100%; padding:12px; margin-bottom:15px;">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat; ?>" <?php echo ($product['category'] === $cat) ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                <?php endforeach; ?>
            </select>
            <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
            <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>
            <textarea name="description" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
            <p style="font-size:13px; color:#888; margin-bottom:10px;">Current image: <?php echo htmlspecialchars($product['image']); ?></p>
            <input type="file" name="image" accept="image/*">
            <button type="submit" class="btn-gold">Update Product</button>
        </form>
    </div>
</div>

</body>
</html>