<?php
/* =====================================
   COMMISSION REPORT - ADMIN
   Online Dropshipping Management System
===================================== */

session_start();
include("../database.php");

/* ===== CHECK ADMIN LOGIN ===== */
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../frontend/login.html");
    exit();
}

/* ===== COMMISSION PERCENTAGE ===== */
/* You can change this anytime */
$commissionPercent = 10;

/* ===== FETCH DELIVERED ORDERS ONLY ===== */
$query = "
SELECT orders.order_id,
       customer.name AS customer_name,
       product.name AS product_name,
       product.price,
       orders.quantity,
       orders.status
FROM orders
JOIN customer ON orders.customer_id = customer.customer_id
JOIN product ON orders.product_id = product.product_id
WHERE orders.status='Delivered'
ORDER BY orders.order_id DESC
";

$result = getData($query);

/* ===== TOTAL COMMISSION ===== */
$totalCommission = 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Commission Report</title>
<link rel="stylesheet" href="../../frontend/css/admin.css">
</head>

<body>

<!-- ===== HEADER ===== -->
<div class="admin-header">
    <h1>Commission Report</h1>
    <a href="../auth/logout.php">Logout</a>
</div>

<!-- ===== MAIN CONTAINER ===== -->
<div class="admin-container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="add-product.php">Add Product</a>
        <a href="manage-products.php">Manage Products</a>
        <a href="manage-orders.php">Manage Orders</a>
        <a href="commission-report.php">Commission Report</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <h2>Delivered Orders Commission</h2>

        <table class="admin-table">
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total Amount</th>
                <th>Commission (<?php echo $commissionPercent; ?>%)</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($result)) {

                $amount = $row['price'] * $row['quantity'];
                $commission = ($amount * $commissionPercent) / 100;

                $totalCommission += $commission;
            ?>

            <tr>
                <td><?php echo $row['order_id']; ?></td>
                <td><?php echo $row['customer_name']; ?></td>
                <td><?php echo $row['product_name']; ?></td>
                <td>₹<?php echo $row['price']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td>₹<?php echo $amount; ?></td>
                <td>₹<?php echo $commission; ?></td>
            </tr>

            <?php } ?>

        </table>

        <h3 style="margin-top:20px;">
            Total Commission Earned: ₹<?php echo $totalCommission; ?>
        </h3>

    </div>

</div>

</body>
</html>
