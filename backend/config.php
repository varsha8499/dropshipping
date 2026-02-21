<?php
/* =====================================
   Database Configuration File
   Online Dropshipping Management System
===================================== */

// Database details
$host = "localhost";
$username = "root";
$password = "";
$database = "dropshipping_db";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Optional: set charset
mysqli_set_charset($conn, "utf8");

?>
