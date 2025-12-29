<?php
// Include database connection
include "../config/db.php";

// Get data from form
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

// Basic validation
if(empty($name) || empty($email) || empty($message)){
    echo "Please fill all fields!";
    exit;
}

// Insert data into database
$sql = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";

if(mysqli_query($conn, $sql)){
    // Success: redirect to contact.php with success parameter
    header("Location: ../contact.php?success=1");
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
