<?php
include "db.php";

if (isset($_POST['signup'])) {
    $name  = $_POST['name'];   // Adjust according to input name in HTML
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age   = $_POST['age'];

    $query = "INSERT INTO khatey (Name, Email, `Phone-no`, Age)
              VALUES ('$name','$email','$phone','$age')";

    if (mysqli_query($conn, $query)) {
        header("Location: login.html");
        exit;
    } else {
        echo "Signup failed: " . mysqli_error($conn);
    }
}
?>
