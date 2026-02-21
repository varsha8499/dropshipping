<?php
/* =====================================
   EDIT PRODUCT - ADMIN
   Online Dropshipping Management System
===================================== */

session_start();
include("../database.php");

/* ===== CHECK ADMIN LOGIN ===== */
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../frontend/login.html");
    exit();
}

/* ===== GET PRODUCT ID ===== */
if (!isset($_GET['id'])) {
    header("Location: manage-products.php");
    exit();
}

$product_id = $_GET['id'];

/* ===== FETCH PRODUCT DATA ===== */
$result = getData("SELECT * FROM product WHERE product_id='$product_id'");
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo "Product not found!";
    exit();
}

/* ===== UPDATE PRODUCT ===== */
if (isset($_POST['update_product'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $imageName = $product['image']; // keep old image by default

    /* NEW IMAGE UPLOAD (OPTIONAL) */
    if (!empty($_FILES['image']['name'])) {

        $imageName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];

        $uploadPath = "../../frontend/images/" . $imageName;
        move_uploaded_file($tmpName, $uploadPath);
    }

    /* UPDATE QUERY */
    $query = "UPDATE product 
              SET name='$name',
                  price='$price',
                  description='$description',
                  image='$imageName'
              WHERE product_id='$product_id'";

    if (updateData($query)) {
        echo "<script>
                alert('Product Updated Successfully');
                window.location.href='manage-products.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Failed to Update Product');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product</title>
<link rel="stylesheet" href="../../frontend/css/admin.css">
</head>

<body>

<!-- ===== HEADER ===== -->
<div class="admin-header">
    <h1>Edit Product</h1>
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

        <h2>Edit Product Details</h2>

        <form class="admin-form" method="POST" enctype="multipart/form-data">

            <label>Product Name</label>
            <input type="text" name="name"
                   value="<?php echo $product['name']; ?>" required>

            <label>Price</label>
            <input type="number" name="price"
                   value="<?php echo $product['price']; ?>" required>

            <label>Description</label>
            <textarea name="description" required><?php echo $product['description']; ?></textarea>

            <label>Current Image</label><br>
            <img src="../../frontend/images/<?php echo $product['image']; ?>"
                 width="120" style="margin-bottom:10px;"><br>

            <label>Change Image (Optional)</label>
            <input type="file" name="image">

            <button type="submit" name="update_product">Update Product</button>

        </form>

    </div>

</div>

</body>
</html>
