<?php


include("config.php");


function insertData($query)
{
    global $conn;

    if (mysqli_query($conn, $query)) {
        return true;
    }
    else {
        return false;
    }
}


/* ===== SELECT FUNCTION ===== */
function getData($query)
{
    global $conn;

    $result = mysqli_query($conn, $query);
    return $result;
}


/* ===== UPDATE FUNCTION ===== */
function updateData($query)
{
    global $conn;

    if (mysqli_query($conn, $query)) {
        return true;
    }
    else {
        return false;
    }
}


/* ===== DELETE FUNCTION ===== */
function deleteData($query)
{
    global $conn;

    if (mysqli_query($conn, $query)) {
        return true;
    }
    else {
        return false;
    }
}
?>
