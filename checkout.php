<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $address  = $_POST['address'];
    $payment  = $_POST['payment'];
    $cartData = json_decode($_POST['cartData'], true);

    if (!$cartData || count($cartData) === 0) {
        die("Cart is empty.");
    }

    // Insert order into `orders` table
    $sql = "INSERT INTO orders (customer_name, email, address, payment_method) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $address, $payment);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Insert each item into `order_items`
    $sql_item = "INSERT INTO order_items (order_id, product_name, price, quantity) VALUES (?, ?, ?, ?)";
    $stmt_item = $conn->prepare($sql_item);

    foreach ($cartData as $item) {
        $stmt_item->bind_param("isii", $order_id, $item['name'], $item['price'], $item['quantity']);
        $stmt_item->execute();
    }

    echo "<h2>Order Placed Successfully!</h2>";
    echo "<p>Thank you, $name. Your order ID is <b>$order_id</b>.</p>";

    // Clear cart on client side
    echo "<script>localStorage.removeItem('cart');</script>";
}
?>
