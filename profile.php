<?php
session_start();
include "db.php";

if (isset($_POST['submit'])) {
    if (!isset($_SESSION['user_email'])) {
        echo "Please login first";
        exit;
    }

    $email = $_SESSION['user_email'];
    $name  = $_POST['firstName'] . " " . $_POST['middleName'] . " " . $_POST['lastName'];
    $phone = $_POST['phone'];
    $age   = date_diff(date_create($_POST['dob']), date_create('today'))->y;

 
    $query = "UPDATE khatey 
              SET Name='$name', `Phone-no`='$phone', Age='$age'
              WHERE Email='$email'";

    if (mysqli_query($conn, $query)) {
        echo "Profile updated successfully";
    } else {
        echo "Error updating profile: " . mysqli_error($conn);
    }
}
?>
