<?php
/* =====================================
 PLACE ORDER - CUSTOMER
 Online Dropshipping Management System ===================================== */

session_start();
include("../database.php");

/* ===== CHECK CUSTOMER LOGIN ===== */
if (!isset($_SESSION['customer_id'])) {
    header("Location: ../../frontend/login.html");
    exit();
}

/* ===== CHECK CART EXISTS ===== */
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>
            alert('Cart is empty');
            window.location.href='view-products.php';
          </script>";
    exit();
}

$customer_id = $_SESSION['customer_id'];

/* ===== INSERT EACH CART ITEM INTO ORDERS ===== */
foreach ($_SESSION['cart'] as $item) {

    $product_id = $item['product_id'];
    $quantity = $item['quantity'];

    // 1. Fetch Product Price and Supplier ID
    $productQuery = "SELECT price, supplier_id, name FROM product WHERE product_id = '$product_id'";
    $productResult = getData($productQuery);
    $productData = mysqli_fetch_assoc($productResult);

    $price = $productData['price'];
    $supplier_id = $productData['supplier_id'];
    $product_name = $productData['name'];

    // 2. Insert Order
    $query = "INSERT INTO orders(customer_id, product_id, quantity, status)
              VALUES('$customer_id', '$product_id', '$quantity', 'Pending')";

    if (insertData($query)) {
        // Get the last inserted order_id
        $order_id = mysqli_insert_id($conn);

        // 3. Calculate and Insert Commission (10%)
        $commission_amount = ($price * $quantity) * 0.10;

        $commissionQuery = "INSERT INTO commission(order_id, commission_percent, commission_amount)
                            VALUES('$order_id', 10, '$commission_amount')";
        insertData($commissionQuery);

        // 4. Fetch Supplier Email and Send Notification
        if ($supplier_id) {
            $supplierQuery = "SELECT email, name FROM supplier WHERE supplier_id = '$supplier_id'";
            $supplierResult = getData($supplierQuery);

            if ($row = mysqli_fetch_assoc($supplierResult)) {
                $supplier_email = $row['email'];
                $supplier_name = $row['name'];

                // Send Email
                $subject = "New Order Notification - Order #$order_id";
                $message = "Hello $supplier_name,\n\n" .
                    "You have received a new order.\n\n" .
                    "Product: $product_name\n" .
                    "Quantity: $quantity\n" .
                    "Order ID: $order_id\n\n" .
                    "Please check your dashboard for details.\n\n" .
                    "Regards,\nDropshipping Admin";

                $headers = "From: admin@dropshipping.com";

                // Suppress errors for mail() in local environment
                @mail($supplier_email, $subject, $message, $headers);
            }
        }
    }
}

/* ===== CLEAR CART AFTER ORDER ===== */
unset($_SESSION['cart']);

/* ===== REDIRECT TO SUCCESS PAGE ===== */
header("Location: ../frontend/order-success.html");
exit();
?>
