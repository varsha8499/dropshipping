<?php
/* =====================================
 LOGIN SYSTEM
 Online Dropshipping Management System ===================================== */

session_start();

include("../database.php");

/* ===== GET FORM DATA ===== */
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

/* ===== CHECK ADMIN LOGIN ===== */
$adminQuery = "SELECT * FROM admin 
               WHERE email='$email' AND password='$password'";

$adminResult = getData($adminQuery);

if (mysqli_num_rows($adminResult) == 1) {

    $admin = mysqli_fetch_assoc($adminResult);

    $_SESSION['admin_id'] = $admin['admin_id'];
    $_SESSION['admin_name'] = $admin['name'];

    header("Location: ../admin/dashboard.php");
    exit();
}


/* ===== CHECK CUSTOMER LOGIN ===== */
$customerQuery = "SELECT * FROM customer 
                  WHERE email='$email' AND password='$password'";

$customerResult = getData($customerQuery);

if (mysqli_num_rows($customerResult) == 1) {

    $customer = mysqli_fetch_assoc($customerResult);

    $_SESSION['customer_id'] = $customer['customer_id'];
    $_SESSION['customer_name'] = $customer['name'];

    header("Location: ../frontend/index.html");
    exit();
}

/* ===== LOGIN FAILED ===== */
echo "<script>
        alert('Invalid Email or Password');
        window.location.href='../frontend/login.html';
      </script>";
?>
