<?php
/* =====================================
   ADD PRODUCT - ADMIN
   Online Dropshipping Management System
===================================== */

session_start();
include("../database.php");

/* ===== CHECK ADMIN LOGIN ===== */
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../frontend/login.html");
    exit();
}

/* ===== ADD PRODUCT LOGIC ===== */
if (isset($_POST['add_product'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    /* IMAGE UPLOAD */
    $imageName = $_FILES['image']['name'];
    $tmpName   = $_FILES['image']['tmp_name'];

    $uploadPath = "../../frontend/images/" . $imageName;

    move_uploaded_file($tmpName, $uploadPath);

    /* INSERT INTO DATABASE */
    $query = "INSERT INTO product(name, price, description, image)
              VALUES('$name', '$price', '$description', '$imageName')";

    if (insertData($query)) {
        echo "<script>alert('Product Added Successfully');</script>";
    } else {
        echo "<script>alert('Failed to Add Product');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product</title>
<link rel="stylesheet" href="../../frontend/css/admin.css">
</head>

<body>

<!-- ===== HEADER ===== -->
<div class="admin-header">
    <h1>Add Product</h1>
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

        <h2>Add New Product</h2>

        <form class="admin-form" method="POST" enctype="multipart/form-data">

            <label>Product Name</label>
            <input type="text" name="name" required>

            <label>Price</label>
            <input type="number" name="price" required>

            <label>Description</label>
            <textarea name="description" required></textarea>

            <label>Product Image</label>
            <input type="file" name="image" required>

            <button type="submit" name="add_product">Add Product</button>

        </form>

    </div>

</div>

</body>
</html>
