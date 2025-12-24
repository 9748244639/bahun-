<?php
session_start();
include "db.php";

if (isset($_POST['submit'])) {
    $name  = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age   = $_POST['age']; // optional if needed
    $position = $_POST['position'] ?? '';
    $employment_type = $_POST['employment_type'] ?? '';
    $qualification = $_POST['qualification'] ?? '';
    $institution = $_POST['institution'] ?? '';
    $skills = $_POST['skills'] ?? '';
    $experience = $_POST['experience'] ?? '';

    // Create employee table if not exists
    $query = "CREATE TABLE IF NOT EXISTS employees (
        id INT AUTO_INCREMENT PRIMARY KEY,
        Name VARCHAR(100),
        Email VARCHAR(100),
        `Phone-no` VARCHAR(100),
        Age INT(100),
        Position VARCHAR(100),
        EmploymentType VARCHAR(50),
        Qualification VARCHAR(100),
        Institution VARCHAR(100),
        Skills TEXT,
        Experience TEXT
    )";
    mysqli_query($conn, $query);

    $query = "INSERT INTO employees (Name, Email, `Phone-no`, Age, Position, EmploymentType, Qualification, Institution, Skills, Experience)
              VALUES ('$name','$email','$phone','$age','$position','$employment_type','$qualification','$institution','$skills','$experience')";

    if (mysqli_query($conn, $query)) {
        echo "Employee details saved successfully";
    } else {
        echo "Error saving employee details: " . mysqli_error($conn);
    }
}
?>
