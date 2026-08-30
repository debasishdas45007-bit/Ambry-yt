<?php
require_once 'config/database.php';

$category = isset($_GET['category']) ? $_GET['category'] : 'All';

if ($category === 'All') {

    $stmt = $conn->query("
        SELECT * FROM products
        ORDER BY name ASC
    ");

} else {

    $stmt = $conn->prepare("
        SELECT * FROM products
        WHERE category = ?
        ORDER BY name ASC
    ");

    $stmt->execute([$category]);
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);


$categories = [
    'All',
    'Signature Collection',
    'Fresh & Citrus',
    'Woody & Musk',
    'Floral Notes',
    'Limited Edition',
    'Unisex'
];


/* =========================================================
   IMAGE MAP
   ========================================================= */

$imageMap = [

    'Ambry Élan'      => 'elan.jpeg',
    'Silken Amber'    => 'silkem.jpeg',
    'Ivory Whisper'   => 'ivory.jpeg',
    'Noir Étoile'     => 'noir.jpeg',
    'Rose Reverie'    => 'rose.jpeg',

    'Citrus Horizon'  => 'citrus-horizon.jpeg',
    'Sunlit Bergamot' => 'sunlit-bergamot.jpeg',
    'Ocean Verbena'   => 'ocean-verbena.jpeg',
    'Zest & Dew'      => 'zest-dew.jpeg',
    'Morning Neroli'  => 'morning-neroli.jpeg',

    'Sandal & Smoke'  => 'Sandal & Smoke.jpeg',
    'Cedarwood Vale'  => 'cedarwood-vale.jpeg',
    'Dark Vetiver'    => 'Dark Vetiver.jpeg',
    'Oud Rebellion'   => 'oud-rebellion.jpeg',
    'Woodfire Musk'   => 'woodfire-musk.jpeg',

    'Jasmine Hour'    => 'jasmine-hour.jpeg',
    'Peony Veil'      => 'Peony Veil.jpeg',
    'Iris & Ink'      => 'Iris & Ink.jpeg',
    'Bloom Noir'      => 'Floral.jpeg',
    'Lilac Mirage'    => 'lilac-mirage.jpeg',

    'Obsidian Flame'  => 'Obsidian Flame.jpeg',
    'Velvet Storm'    => 'Velvet Storm.jpeg',
    'Gilded Dusk'     => 'Gilded Dusk.jpeg',
    'Crimson Oud'     => 'Crimson Oud.jpeg',
    'Phantom Bloom'   => 'Phantom Bloom.jpeg',

    'Ambry No. 5'     => 'ambry05.jpeg',
    'Grey Amber'      => 'grey.jpeg',
    'Skinscent 01'    => 'skinsgent.jpeg',
    'Nude Musk'       => 'nude.jpeg',
    'Après Rain'      => 'apresrain.jpeg'
];

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Shop | AMBRY</title>

<link
href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
rel="stylesheet"
>

<link rel="stylesheet" href="css/style.css">

</head>


<body>


<!-- ================= NAVBAR ================= -->

<nav class="navbar">

    <a href="index.php" class="logo">
        AMBRY
    </a>

    <ul>

        <li>
            <a href="index.php">Home</a>
        </li>

        <li>
            <a href="products.php">Shop</a>
        </li>

        <li>
            <a href="cart.php">Cart</a>
        </li>

    </ul>

    <div class="nav-icons">

        <a href="cart.php">🛒</a>

    </div>

</nav>


<!-- ================= TITLE ================= -->

<h2 class="section-title">
    All Fragrances
</h2>


<!-- ================= FILTERS ================= -->

<div class="filter-bar">

<?php foreach ($categories as $cat): ?>

    <a href="products.php?category=<?php echo urlencode($cat); ?>">

        <button
            class="<?php echo ($category === $cat) ? 'active' : ''; ?>"
        >

            <?php echo htmlspecialchars($cat); ?>

        </button>

    </a>

<?php endforeach; ?>

</div>


<!-- ================= PRODUCTS ================= -->

<div class="product-grid">

<?php if (count($products) === 0): ?>

    <p style="
        text-align:center;
        grid-column:1/-1;
    ">
        No products found in this category.
    </p>

<?php endif; ?>


<?php foreach ($products as $row): ?>


<?php

/* Get correct image */

$image = isset($imageMap[$row['name']])
    ? $imageMap[$row['name']]
    : $row['image'];

?>


<!-- PRODUCT CARD -->

<div class="product-card">


    <!-- IMAGE -->

    <div style="
        width:100%;
        height:320px;
        background:#f7f5f0;
        display:flex;
        align-items:center;
        justify-content:center;
        overflow:hidden;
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


    <!-- NAME -->

    <h3>

        <?php echo htmlspecialchars($row['name']); ?>

    </h3>


    <!-- PRICE -->

    <div class="price">

        ₹<?php echo number_format($row['price'], 2); ?>

    </div>


    <!-- DETAILS -->

    <a
        href="product-details.php?id=<?php echo $row['id']; ?>"
        class="btn-gold"
    >
        VIEW DETAILS
    </a>


</div>


<?php endforeach; ?>

</div>


<!-- ================= FOOTER ================= -->

<footer>

    &copy; <?php echo date('Y'); ?> AMBRY —
    All rights reserved.

</footer>


<script src="js/script.js"></script>

</body>

</html>