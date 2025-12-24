<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_email'])) {
    echo "Please login first";
    exit;
}

if (isset($_FILES['cv'])) {
    $email = $_SESSION['user_email'];
    $file_name = $_FILES['cv']['name'];
    $tmp_name  = $_FILES['cv']['tmp_name'];

    // Make sure uploads folder exists
    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    move_uploaded_file($tmp_name, "uploads/".$file_name);

    // Save uploaded file info in database (create new table for CVs)
    $query = "CREATE TABLE IF NOT EXISTS cvs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        Email VARCHAR(100),
        cv_file VARCHAR(255)
    )";
    mysqli_query($conn, $query);

    $query = "INSERT INTO cvs (Email, cv_file) VALUES ('$email', '$file_name')";
    if (mysqli_query($conn, $query)) {
        echo "CV uploaded successfully";
    } else {
        echo "Error uploading CV: " . mysqli_error($conn);
    }
}
?>
