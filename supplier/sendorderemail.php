<?php
/* =====================================
   SEND ORDER EMAIL TO SUPPLIER
   Online Dropshipping Management System
===================================== */

include("../database.php");

/* ===== GET ORDER ID ===== */
if (!isset($_GET['order_id'])) {
    die("Order ID not found");
}

$order_id = $_GET['order_id'];

/* ===== FETCH ORDER DETAILS ===== */
$query = "
SELECT orders.order_id,
       orders.quantity,
       customer.name AS customer_name,
       customer.address,
       customer.phone,
       product.name AS product_name,
       product.price
FROM orders
JOIN customer ON orders.customer_id = customer.customer_id
JOIN product ON orders.product_id = product.product_id
WHERE orders.order_id = '$order_id'
";

$result = getData($query);

if (mysqli_num_rows($result) == 0) {
    die("Order not found");
}

$order = mysqli_fetch_assoc($result);

/* ===== SUPPLIER EMAIL ===== */
/* Change this to supplier email */
$supplier_email = "supplier@example.com";

/* ===== EMAIL DETAILS ===== */
$subject = "New Order Received - Order #" . $order['order_id'];

$message = "
New Order Details:

Order ID: {$order['order_id']}
Customer Name: {$order['customer_name']}
Phone: {$order['phone']}
Delivery Address: {$order['address']}

Product: {$order['product_name']}
Quantity: {$order['quantity']}
Price: ₹{$order['price']}

Please pack and deliver the order.

Thank you,
Dropshipping Admin
";

/* ===== EMAIL HEADERS ===== */
$headers = "From: admin@dropshipping.com";

/* ===== SEND EMAIL ===== */
if (mail($supplier_email, $subject, $message, $headers)) {

    echo "<script>
            alert('Order email sent to supplier successfully');
            window.location.href='../admin/manage-orders.php';
          </script>";

} else {

    echo "<script>
            alert('Failed to send email');
            window.location.href='../admin/manage-orders.php';
          </script>";
}
?>
