<?php
/* =====================================
   ADMIN DASHBOARD
   Online Dropshipping Management System
===================================== */

session_start();
include("../database.php");

/* ===== CHECK ADMIN LOGIN ===== */
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../frontend/login.html");
    exit();
}

/* ===== FETCH COUNTS ===== */
$productResult = getData("SELECT COUNT(*) AS total_products FROM product");
$productCount = mysqli_fetch_assoc($productResult)['total_products'];

$orderResult = getData("SELECT COUNT(*) AS total_orders FROM orders");
$orderCount = mysqli_fetch_assoc($orderResult)['total_orders'];

$customerResult = getData("SELECT COUNT(*) AS total_customers FROM customer");
$customerCount = mysqli_fetch_assoc($customerResult)['total_customers'];

$adminName = $_SESSION['admin_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../../frontend/css/admin.css">
</head>

<body>

<!-- ===== HEADER ===== -->
<div class="admin-header">
    <h1>Admin Dashboard</h1>
    <div>
        Welcome, <?php echo $adminName; ?> |
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<!-- ===== MAIN CONTAINER ===== -->
<div class="admin-container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="add-product.php">Add Product</a>
        <a href="manage-products.php">Manage Products</a>
        <a href="manage-orders.php">Manage Orders</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <h2>Overview</h2>

        <div class="dashboard-cards">

            <div class="card">
                <h3>Total Products</h3>
                <p><?php echo $productCount; ?></p>
            </div>

            <div class="card">
                <h3>Total Orders</h3>
                <p><?php echo $orderCount; ?></p>
            </div>

            <div class="card">
                <h3>Total Customers</h3>
                <p><?php echo $customerCount; ?></p>
            </div>

        </div>

    </div>

</div>

</body>
</html>
