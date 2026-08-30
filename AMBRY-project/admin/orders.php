<?php

require_once '../config/database.php';
require_once 'auth-check.php';

/*
|--------------------------------------------------------------------------
| Get all orders
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT
        orders.id AS order_id,
        orders.total_amount,
        orders.shipping_address,
        orders.status,
        orders.order_date,

        users.name AS customer_name,
        users.email AS customer_email,
        users.phone AS customer_phone

    FROM orders

    INNER JOIN users
        ON orders.user_id = users.id

    ORDER BY orders.order_date DESC
";

$stmt = $conn->query($sql);

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Orders | AMBRY Admin</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<!-- ================= SIDEBAR ================= -->

<div class="admin-sidebar">

    <h2>AMBRY</h2>

    <a href="dashboard.php">Dashboard</a>

    <a href="products.php">Products</a>

    <a href="add-product.php">Add Product</a>

    <a href="orders.php">Orders</a>

    <a href="../logout.php">Logout</a>

</div>


<!-- ================= CONTENT ================= -->

<div class="admin-content">

    <h1>Customer Orders</h1>

    <p>
        View all orders placed by customers.
    </p>


    <?php if (count($orders) === 0): ?>

        <div class="admin-card">

            <h3>No orders yet</h3>

            <p>
                Customer orders will appear here after someone completes checkout.
            </p>

        </div>

    <?php else: ?>


        <?php foreach ($orders as $order): ?>

            <div class="admin-card">

                <div class="order-header">

                    <h2>
                        Order #<?php echo $order['order_id']; ?>
                    </h2>

                    <span>
                        <?php echo htmlspecialchars($order['status']); ?>
                    </span>

                </div>


                <!-- CUSTOMER -->

                <h3>Customer Information</h3>

                <p>
                    <strong>Name:</strong>
                    <?php echo htmlspecialchars($order['customer_name']); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($order['customer_email']); ?>
                </p>

                <p>
                    <strong>Phone:</strong>
                    <?php echo htmlspecialchars($order['customer_phone'] ?? 'Not provided'); ?>
                </p>

                <p>
                    <strong>Shipping Address:</strong><br>

                    <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>

                </p>


                <!-- ORDER -->

                <h3>Order Information</h3>

                <p>
                    <strong>Order Date:</strong>

                    <?php
                    echo date(
                        'd M Y, h:i A',
                        strtotime($order['order_date'])
                    );
                    ?>

                </p>

                <p>
                    <strong>Total Amount:</strong>

                    $<?php echo number_format($order['total_amount'], 2); ?>

                </p>


                <!-- PRODUCTS -->

                <h3>Products</h3>

                <?php

                $itemStmt = $conn->prepare("
                    SELECT
                        order_items.quantity,
                        order_items.price,
                        products.name

                    FROM order_items

                    INNER JOIN products
                        ON order_items.product_id = products.id

                    WHERE order_items.order_id = ?
                ");

                $itemStmt->execute([$order['order_id']]);

                $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);

                ?>


                <table class="admin-table">

                    <thead>

                        <tr>

                            <th>Product</th>

                            <th>Quantity</th>

                            <th>Price</th>

                            <th>Subtotal</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php foreach ($items as $item): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($item['name']); ?>
                            </td>

                            <td>
                                <?php echo $item['quantity']; ?>
                            </td>

                            <td>
                                $<?php echo number_format($item['price'], 2); ?>
                            </td>

                            <td>
                                $<?php
                                echo number_format(
                                    $item['price'] * $item['quantity'],
                                    2
                                );
                                ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>


                <!-- STATUS -->

                <form
                    method="POST"
                    action="update-order-status.php"
                    style="margin-top:20px;"
                >

                    <input
                        type="hidden"
                        name="order_id"
                        value="<?php echo $order['order_id']; ?>"
                    >

                    <label>
                        <strong>Update Status:</strong>
                    </label>

                    <select name="status">

                        <option
                            value="Pending"
                            <?php echo ($order['status'] === 'Pending') ? 'selected' : ''; ?>
                        >
                            Pending
                        </option>

                        <option
                            value="Processing"
                            <?php echo ($order['status'] === 'Processing') ? 'selected' : ''; ?>
                        >
                            Processing
                        </option>

                        <option
                            value="Shipped"
                            <?php echo ($order['status'] === 'Shipped') ? 'selected' : ''; ?>
                        >
                            Shipped
                        </option>

                        <option
                            value="Delivered"
                            <?php echo ($order['status'] === 'Delivered') ? 'selected' : ''; ?>
                        >
                            Delivered
                        </option>

                        <option
                            value="Cancelled"
                            <?php echo ($order['status'] === 'Cancelled') ? 'selected' : ''; ?>
                        >
                            Cancelled
                        </option>

                    </select>

                    <button
                        type="submit"
                        class="btn-gold"
                    >
                        Update Status
                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>

</html>