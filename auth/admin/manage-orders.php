<?php
/* =====================================
   MANAGE ORDERS - ADMIN
   Online Dropshipping Management System
===================================== */

session_start();
include("../database.php");

/* ===== CHECK ADMIN LOGIN ===== */
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../frontend/login.html");
    exit();
}

/* ===== UPDATE ORDER STATUS ===== */
if (isset($_POST['update_status'])) {

    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $query = "UPDATE orders SET status='$status' WHERE order_id='$order_id'";
    updateData($query);
}

/* ===== FETCH ALL ORDERS ===== */
$query = "
SELECT orders.*, customer.name AS customer_name, product.name AS product_name
FROM orders
JOIN customer ON orders.customer_id = customer.customer_id
JOIN product ON orders.product_id = product.product_id
ORDER BY orders.order_id DESC
";

$result = getData($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Orders</title>
<link rel="stylesheet" href="../../frontend/css/admin.css">
</head>

<body>

<!-- ===== HEADER ===== -->
<div class="admin-header">
    <h1>Manage Orders</h1>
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
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <h2>All Orders</h2>

        <table class="admin-table">
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?php echo $row['order_id']; ?></td>
                <td><?php echo $row['customer_name']; ?></td>
                <td><?php echo $row['product_name']; ?></td>
                <td><?php echo $row['quantity']; ?></td>

                <td><?php echo $row['status']; ?></td>

                <td>
                    <form method="POST">
                        <input type="hidden" name="order_id"
                               value="<?php echo $row['order_id']; ?>">

                        <select name="status">
                            <option value="Pending"
                                <?php if($row['status']=="Pending") echo "selected"; ?>>
                                Pending
                            </option>

                            <option value="Shipped"
                                <?php if($row['status']=="Shipped") echo "selected"; ?>>
                                Shipped
                            </option>

                            <option value="Delivered"
                                <?php if($row['status']=="Delivered") echo "selected"; ?>>
                                Delivered
                            </option>
                        </select>

                        <button type="submit" name="update_status" class="btn btn-edit">
                            Update
                        </button>
                    </form>
                </td>
            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>
