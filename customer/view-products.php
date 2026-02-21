<?php
/* =====================================
   VIEW PRODUCTS - CUSTOMER
   Online Dropshipping Management System
===================================== */

session_start();
include("../database.php");

/* ===== FETCH PRODUCTS ===== */
$query = "SELECT * FROM product ORDER BY product_id DESC";
$result = getData($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Products</title>
<link rel="stylesheet" href="../../frontend/css/style.css">
</head>

<body>

<!-- ===== HEADER ===== -->
<header>
    <h1>Online Dropshipping Store</h1>
    <nav>
        <a href="../../frontend/index.html">Home</a>
        <a href="view-products.php">Products</a>
        <a href="../../frontend/cart.html">Cart</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<!-- ===== PRODUCTS SECTION ===== -->
<section class="products-page">
    <h2>Available Products</h2>

    <div class="products-grid">

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <div class="product-card">

            <img src="../../frontend/images/<?php echo $row['image']; ?>"
                 alt="Product Image">

            <h3><?php echo $row['name']; ?></h3>

            <p class="price">₹<?php echo $row['price']; ?></p>

            <p class="desc">
                <?php echo $row['description']; ?>
            </p>

            <!-- PLACE ORDER BUTTON -->
            <form action="place-order.php" method="POST">
                <input type="hidden" name="product_id"
                       value="<?php echo $row['product_id']; ?>">

                <input type="hidden" name="quantity" value="1">

                <button type="submit">Order Now</button>
            </form>

        </div>

        <?php } ?>

    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
    <p>&copy; 2026 Online Dropshipping Management System | MCA Mini Project</p>
</footer>

</body>
</html>
