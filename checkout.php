<?php
include "includes/db.php";
/* Page Header and navigation */
include "includes/header.php";
include "includes/navigation.php";
require_once __DIR__ . '/admin/includes/ecommerce/Order.php';
require_once __DIR__ . '/admin/includes/ecommerce/OrderItem.php';

// Initialize shopping cart session if not exists
if (!isset($_SESSION['cart'])) {
    throw new \Exception('The cart is empty');
}
// missing customer user_id
if (!isset($_SESSION['user_id'])) {
    throw new \Exception('Missing customer ID');
}

$cart = $_SESSION['cart'];

$total_amount = 0;
foreach ($cart as $item) {
    $total_amount += ($item['price'] * $item['quantity']);
}

$order = new Order($connection);
$order->create(
    $_SESSION['user_id'],
    $total_amount
);

$order_id = $order->getOrderId();

foreach ($cart as $item) {
    $orderItem = new OrderItem($connection);
    $orderItem->create(
        $order_id,
        $item['product_id'],
        $item['quantity'],
        $item['price']
    );
}

$customer_email = $_SESSION['user_email'] ?? 'santiago.robertangel@student.auf.edu.ph';

unset($_SESSION['cart']);
?>

<style>
.wave-text span {
  display: inline-block;
  animation: wave 2s infinite;
}
@keyframes wave {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-15px); }
}
</style>

<div class="container">
    <h1 class="wave-text">
        <span>C</span><span>H</span><span>E</span><span>C</span><span>K</span><span>O</span><span>U</span><span>T</span>
        <span> </span>
        <span>C</span><span>O</span><span>M</span><span>P</span><span>L</span><span>E</span><span>T</span><span>E</span><span>!</span>
    </h1>
</div>

<?php

$api_token = '0100c50a69a7525bcfa47ba52f471287'; 


$ch = curl_init();


curl_setopt($ch, CURLOPT_URL, 'https://sandbox.api.mailtrap.io/api/send/4369783');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $api_token,
    'Content-Type: application/json'
]);


$emailData = [
    'from' => ['email' => 'hello@demomailtrap.com', 'name' => 'Legacy CMS'],
    'to' => [['email' => $customer_email]], 
    'subject' => 'Order Confirmation #' . $order_id,
    'html' => '<h1>Thank you for your order!</h1><p>Order ID: ' . $order_id . '</p><p>Total: ₱' . $total_amount . '</p>'
];

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($emailData));


$result = curl_exec($ch);

if (curl_errno($ch)) {
    echo '<p style="color:red">cURL Error: ' . curl_error($ch) . '</p>';
} else {
    echo '<p style="color:green">Mailtrap Response: ' . htmlspecialchars($result) . '</p>';
}

curl_close($ch);

?>