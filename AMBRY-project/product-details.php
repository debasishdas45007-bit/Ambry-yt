<?php
require_once 'config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
}


/* =========================================================
   IMAGE MAPPING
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


/* Use the correct image from the mapping */

$image = isset($imageMap[$product['name']])
    ? $imageMap[$product['name']]
    : $product['image'];


/* =========================================================
   ADD TO CART
   ========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }

    $qty = (int)$_POST['quantity'];

    if ($qty < 1) {
        $qty = 1;
    }

    if ($qty > $product['stock']) {
        $qty = $product['stock'];
    }

    $user_id = $_SESSION['user_id'];


    /* Check if product already exists in cart */

    $check = $conn->prepare("
        SELECT id, quantity
        FROM cart
        WHERE user_id = ?
        AND product_id = ?
    ");

    $check->execute([
        $user_id,
        $id
    ]);

    $existing = $check->fetch(PDO::FETCH_ASSOC);


    if ($existing) {

        $newQty = $existing['quantity'] + $qty;

        /* Don't allow cart quantity to exceed stock */

        if ($newQty > $product['stock']) {
            $newQty = $product['stock'];
        }

        $update = $conn->prepare("
            UPDATE cart
            SET quantity = ?
            WHERE id = ?
        ");

        $update->execute([
            $newQty,
            $existing['id']
        ]);

    } else {

        $insert = $conn->prepare("
            INSERT INTO cart
            (user_id, product_id, quantity)
            VALUES (?, ?, ?)
        ");

        $insert->execute([
            $user_id,
            $id,
            $qty
        ]);
    }


    header("Location: cart.php");
    exit;
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
<?php echo htmlspecialchars($product['name']); ?> | AMBRY
</title>

<link
href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
rel="stylesheet"
>

<link rel="stylesheet" href="css/style.css">

</head>


<body>


<!-- =====================================================
     NAVBAR
     ===================================================== -->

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



<!-- =====================================================
     PRODUCT DETAILS
     ===================================================== -->

<div style="
    display:flex;
    flex-wrap:wrap;
    gap:70px;
    padding:70px 40px;
    max-width:1150px;
    margin:0 auto;
    align-items:center;
">


    <!-- PRODUCT IMAGE -->

    <div style="
        flex:1;
        min-width:300px;
        text-align:center;
    ">

        <img
            src="images/<?php echo htmlspecialchars($image); ?>"
            alt="<?php echo htmlspecialchars($product['name']); ?>"
            style="
                width:100%;
                max-width:450px;
                height:520px;
                object-fit:contain;
                display:block;
                margin:auto;
                background:#f7f5f0;
            "
        >

    </div>



    <!-- PRODUCT INFORMATION -->

    <div style="
        flex:1;
        min-width:300px;
    ">


        <!-- CATEGORY -->

        <div class="category">

            <?php echo htmlspecialchars($product['category']); ?>

        </div>



        <!-- NAME -->

        <h1 style="
            font-family:'Playfair Display', serif;
            font-size:42px;
            margin:15px 0;
        ">

            <?php echo htmlspecialchars($product['name']); ?>

        </h1>



        <!-- PRICE -->

        <p class="price" style="
            font-size:28px;
            margin:15px 0 25px;
        ">

            ₹<?php echo number_format($product['price'], 2); ?>

        </p>



        <!-- DESCRIPTION -->

        <p style="
            color:#555;
            line-height:1.8;
            margin-bottom:25px;
        ">

            <?php echo htmlspecialchars($product['description']); ?>

        </p>



        <!-- STOCK -->

        <p style="
            margin-bottom:25px;
            font-size:14px;
            color:#888;
        ">

            <?php

            if ($product['stock'] > 0) {

                echo $product['stock'] . ' in stock';

            } else {

                echo 'Out of stock';

            }

            ?>

        </p>



        <!-- ADD TO CART -->

        <?php if ($product['stock'] > 0): ?>

            <form method="POST">

                <input
                    type="number"
                    name="quantity"
                    value="1"
                    min="1"
                    max="<?php echo $product['stock']; ?>"
                    style="
                        width:80px;
                        padding:12px;
                        margin-bottom:15px;
                        border:1px solid #ccc;
                    "
                >

                <br>

                <button
                    type="submit"
                    name="add_to_cart"
                    class="btn-gold"
                >
                    ADD TO CART
                </button>

            </form>

        <?php else: ?>

            <button
                class="btn-gold"
                disabled
                style="opacity:0.5;"
            >
                OUT OF STOCK
            </button>

        <?php endif; ?>


    </div>

</div>



<!-- =====================================================
     FOOTER
     ===================================================== -->

<footer>

    &copy; <?php echo date('Y'); ?> AMBRY —
    All rights reserved.

</footer>


<script src="js/script.js"></script>

</body>

</html>