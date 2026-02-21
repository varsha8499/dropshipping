<?php
/* =====================================
   ADD TO CART - CUSTOMER
   Online Dropshipping Management System
===================================== */

session_start();
include("../database.php");

/* ===== CHECK PRODUCT ID ===== */
if (!isset($_POST['product_id'])) {
    header("Location: view-products.php");
    exit();
}

$product_id = $_POST['product_id'];
$quantity = isset($_POST['quantity']) ? $_POST['quantity'] : 1;

/* ===== FETCH PRODUCT DETAILS ===== */
$query = "SELECT * FROM product WHERE product_id='$product_id'";
$result = getData($query);

if (mysqli_num_rows($result) == 0) {
    header("Location: view-products.php");
    exit();
}

$product = mysqli_fetch_assoc($result);

/* ===== CREATE CART SESSION IF NOT EXISTS ===== */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* ===== CHECK IF PRODUCT ALREADY IN CART ===== */
if (isset($_SESSION['cart'][$product_id])) {

    // Increase quantity
    $_SESSION['cart'][$product_id]['quantity'] += $quantity;

} else {

    // Add new product
    $_SESSION['cart'][$product_id] = [
        'product_id' => $product['product_id'],
        'name'       => $product['name'],
        'price'      => $product['price'],
        'image'      => $product['image'],
        'quantity'   => $quantity
    ];
}

/* ===== REDIRECT ===== */
echo "<script>
        alert('Product added to cart');
        window.location.href='view-products.php';
      </script>";
exit();

?>
