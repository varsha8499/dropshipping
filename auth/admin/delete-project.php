<?php
/* =====================================
   DELETE PRODUCT - ADMIN
   Online Dropshipping Management System
===================================== */

session_start();
include("../database.php");

/* ===== CHECK ADMIN LOGIN ===== */
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../frontend/login.html");
    exit();
}

/* ===== CHECK PRODUCT ID ===== */
if (!isset($_GET['id'])) {
    header("Location: manage-products.php");
    exit();
}

$product_id = $_GET['id'];

/* ===== GET IMAGE NAME ===== */
$result = getData("SELECT image FROM product WHERE product_id='$product_id'");
$product = mysqli_fetch_assoc($result);

if ($product) {

    /* OPTIONAL: DELETE IMAGE FILE */
    $imagePath = "../../frontend/images/" . $product['image'];

    if (file_exists($imagePath)) {
        unlink($imagePath);
    }

    /* ===== DELETE PRODUCT ===== */
    $query = "DELETE FROM product WHERE product_id='$product_id'";

    if (deleteData($query)) {
        echo "<script>
                alert('Product Deleted Successfully');
                window.location.href='manage-products.php';
              </script>";
    } else {
        echo "<script>
                alert('Failed to Delete Product');
                window.location.href='manage-products.php';
              </script>";
    }

} else {

    echo "<script>
            alert('Product Not Found');
            window.location.href='manage-products.php';
          </script>";
}
?>
