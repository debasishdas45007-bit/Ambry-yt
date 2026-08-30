<?php

require_once '../config/database.php';
require_once 'auth-check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $order_id = $_POST['order_id'] ?? '';
    $status = $_POST['status'] ?? '';

    $allowed_statuses = [
        'Pending',
        'Processing',
        'Shipped',
        'Delivered',
        'Cancelled'
    ];

    if (
        empty($order_id) ||
        !in_array($status, $allowed_statuses)
    ) {
        die('Invalid request.');
    }

    $stmt = $conn->prepare("
        UPDATE orders
        SET status = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $status,
        $order_id
    ]);

}

header('Location: orders.php');
exit;

?>