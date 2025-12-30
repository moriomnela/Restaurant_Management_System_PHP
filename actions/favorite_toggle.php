<?php
session_start();
include "../config/db.php";

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = $_GET['product_id'] ?? null;

if(!$product_id){
    die("Invalid request");
}

// Check if product is already in favorites
$fav_check = mysqli_query($conn, "SELECT * FROM favorites WHERE user_id='$user_id' AND product_id='$product_id'");

if(mysqli_num_rows($fav_check) > 0){
    // Remove from favorites
    mysqli_query($conn, "DELETE FROM favorites WHERE user_id='$user_id' AND product_id='$product_id'");
} else {
    // Add to favorites
    mysqli_query($conn, "INSERT INTO favorites (user_id, product_id) VALUES ('$user_id', '$product_id')");
}

// Redirect back to previous page
$referer = $_SERVER['HTTP_REFERER'] ?? '../menu.php';
header("Location: $referer");
exit;
?>
