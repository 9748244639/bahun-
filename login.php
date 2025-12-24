<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];

    $query = "SELECT * FROM khatey WHERE Email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_email'] = $row['Email'];
        $_SESSION['user_name'] = $row['Name'];
        header("Location: p1.html");
        exit;
    } else {
        echo "User not found";
    }
}
?>
