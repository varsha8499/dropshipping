<?php
/* =====================================
   CUSTOMER REGISTRATION
   Online Dropshipping Management System
===================================== */

include("../database.php");

/* ===== GET FORM DATA ===== */
$name     = mysqli_real_escape_string($conn, $_POST['name']);
$email    = mysqli_real_escape_string($conn, $_POST['email']);
$phone    = mysqli_real_escape_string($conn, $_POST['phone']);
$address  = mysqli_real_escape_string($conn, $_POST['address']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$confirm  = mysqli_real_escape_string($conn, $_POST['confirm_password']);

/* ===== CHECK PASSWORD MATCH ===== */
if ($password != $confirm) {

    echo "<script>
            alert('Passwords do not match');
            window.location.href='../../frontend/register.html';
          </script>";
    exit();
}

/* ===== CHECK EMAIL ALREADY EXISTS ===== */
$checkQuery = "SELECT * FROM customer WHERE email='$email'";
$result = getData($checkQuery);

if (mysqli_num_rows($result) > 0) {

    echo "<script>
            alert('Email already registered');
            window.location.href='../../frontend/register.html';
          </script>";
    exit();
}

/* ===== INSERT CUSTOMER ===== */
$query = "INSERT INTO customer(name,email,phone,address,password)
          VALUES('$name','$email','$phone','$address','$password')";

if(insertData($query)) {

    echo "<script>
            alert('Registration Successful! Please Login');
            window.location.href='../../frontend/login.html';
          </script>";

} else {

    echo "<script>
            alert('Registration Failed');
            window.location.href='../../frontend/register.html';
          </script>";
}
?>
