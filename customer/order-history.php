<?php
/* =====================================
   ORDER HISTORY - CUSTOMER
   Online Dropshipping Management System
===================================== */

session_start();
include("../database.php");

/* ===== CHECK CUSTOMER LOGIN ===== */
if (!isset($_SESSION['customer_id'])) {
    header("Location: ../../frontend/login.html");
    exit();
}

$customer_id = $_SESSION['customer_id'];

/* ===== FETCH CUSTOMER ORDERS ===== */
$query = "
SELECT orders.order_id,
       orders.quantity,
       orders.status,
       product.name AS product_name,
       product.price AS product_price,
       product.image
FROM orders
JOIN product ON orders.product_id = product.product_id
WHERE orders.customer_id = '$customer_id'
ORDER BY orders.order_id DESC
";

$result = getData($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order History</title>
<link rel="stylesheet" href="../../frontend/css/style.css">
</head>

<body>

<!-- ===== HEADER ===== -->
<header>
    <h1>My Orders</h1>
    <nav>
        <a href="../../frontend/index.html">Home</a>
        <a href="view-products.php">Products</a>
        <a href="../../frontend/cart.html">Cart</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<!-- ===== ORDER HISTORY ===== -->
<section class="orders-page">
    <h2>Order History</h2>

    <div class="orders-list">

        <?php if(mysqli_num_rows($result) > 0) { ?>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <div class="order-card">

                    <img src="../../frontend/images/<?php echo $row['image']; ?>"
                         alt="Product Image">

                    <div class="order-info">
                        <h3><?php echo $row['product_name']; ?></h3>
                        <p>Price: ₹<?php echo $row['product_price']; ?></p>
                        <p>Quantity: <?php echo $row['quantity']; ?></p>
                        <p>
                            Status:
                            <strong class="status <?php echo strtolower($row['status']); ?>">
                                <?php echo $row['status']; ?>
                            </strong>
                        </p>
                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No orders found.</p>

        <?php } ?>

    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
    <p>&copy; 2026 Online Dropshipping Management System | MCA Mini Project</p>
</footer>

</body>
</html>
