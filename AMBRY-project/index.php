<?php
require_once 'config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AMBRY | Haute Parfumerie</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar">

    <a href="index.php" class="logo">
        AMBRY
    </a>

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Shop</a></li>
        <li><a href="cart.php">Cart</a></li>
    </ul>

    <div class="nav-icons">

        <a href="cart.php">🛒</a>

        <?php if (isset($_SESSION['user_id'])): ?>

            <a href="logout.php">Logout</a>

        <?php else: ?>

            <a href="login.php">Login</a>

        <?php endif; ?>

    </div>

</nav>


<!-- ================= HERO ================= -->

<section class="hero" style="background:#e9e7e2; color:#1a1a1a;">

    <img
        src="images/logo.jpeg"
        alt="AMBRY"
        style="width:320px; max-width:80%; margin-bottom:15px;"
    >

    <h1 style="
        letter-spacing:12px;
        font-size:50px;
        color:#b8863f;
        margin:0;
    ">
        AMBRY
    </h1>

    <p style="
        letter-spacing:4px;
        font-size:14px;
        margin-top:10px;
        color:#333;
    ">
        HAUTE PARFUMERIE
    </p>

    <p style="
        font-size:11px;
        color:#888;
        letter-spacing:2px;
        margin-top:3px;
    ">
        SINCE 2024
    </p>

    <p style="
        margin-top:25px;
        font-size:17px;
        color:#333;
    ">
        Scents that stay. Find your signature.
    </p>

    <a
        href="products.php"
        class="btn-gold"
        style="margin-top:22px;"
    >
        EXPLORE COLLECTION
    </a>

</section>


<!-- ================= FEATURED FRAGRANCES ================= -->

<h2 class="section-title">
    Featured Fragrances
</h2>


<div class="product-grid">


<?php

/*
|--------------------------------------------------------------------------
| Featured products
|--------------------------------------------------------------------------
| We select the latest 4 products from the database.
|--------------------------------------------------------------------------
*/

$stmt = $conn->query("
    SELECT *
    FROM products
    ORDER BY created_at DESC
    LIMIT 4
");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):

    /*
    |--------------------------------------------------------------------------
    | Image mapping
    |--------------------------------------------------------------------------
    | These filenames match the files currently in your images folder.
    |--------------------------------------------------------------------------
    */

    $imageMap = [

        'Silken Amber'   => 'silkem.jpeg',
        'Ivory Whisper'  => 'ivory.jpeg',
        'Noir Étoile'    => 'noir.jpeg',
        'Rose Reverie'   => 'rose.jpeg',
        'Ambry Élan'     => 'elan.jpeg',
        'Ambry No. 5'    => 'ambry05.jpeg',
        'Obsidian Flame' => 'Obsidian Flame.jpeg',
        'Dark Vetiver'   => 'Dark Vetiver.jpeg',
        'Sandal & Smoke' => 'Sandal & Smoke.jpeg'

    ];

    /*
    |--------------------------------------------------------------------------
    | Use mapped image if available.
    |--------------------------------------------------------------------------
    */

    $image = isset($imageMap[$row['name']])
        ? $imageMap[$row['name']]
        : $row['image'];

?>



<!-- ================= PRODUCT CARD ================= -->

<div class="product-card">


    <!-- PRODUCT IMAGE -->

    <div style="
        width:100%;
        height:300px;
        display:flex;
        align-items:center;
        justify-content:center;
        overflow:hidden;
        background:#f7f6f3;
    ">

        <img
            src="images/<?php echo htmlspecialchars($image); ?>"
            alt="<?php echo htmlspecialchars($row['name']); ?>"
            style="
                width:100%;
                height:100%;
                object-fit:contain;
                display:block;
            "
        >

    </div>


    <!-- CATEGORY -->

    <div class="category">

        <?php echo htmlspecialchars($row['category']); ?>

    </div>


    <!-- PRODUCT NAME -->

    <h3>

        <?php echo htmlspecialchars($row['name']); ?>

    </h3>


    <!-- PRICE -->

    <div class="price">

        ₹<?php echo number_format($row['price'], 2); ?>

    </div>


    <!-- VIEW DETAILS -->

    <a
        href="product-details.php?id=<?php echo $row['id']; ?>"
        class="btn-gold"
    >
        VIEW FRAGRANCE
    </a>


</div>


<?php endwhile; ?>

</div>


<!-- ================= BRAND STATEMENT ================= -->

<section style="
    text-align:center;
    padding:80px 20px;
    background:#f5f3ef;
">

    <p style="
        font-size:12px;
        letter-spacing:3px;
        color:#b8863f;
        margin-bottom:15px;
    ">
        THE AMBRY PHILOSOPHY
    </p>

    <h2 style="
        font-family:'Playfair Display', serif;
        font-size:36px;
        margin-bottom:20px;
    ">
        A fragrance becomes a memory.
    </h2>

    <p style="
        max-width:650px;
        margin:auto;
        line-height:1.8;
        color:#666;
        font-size:15px;
    ">
        AMBRY creates refined fragrances for those who believe
        that true luxury is quiet, distinctive and unforgettable.
    </p>

</section>


<!-- ================= FOOTER ================= -->

<footer>

    &copy; <?php echo date('Y'); ?> AMBRY —
    All rights reserved.

</footer>


<script src="js/script.js"></script>

</body>
</html>