<?php
session_start();
include "../config/db.php";

$user_id = $_SESSION['user_id'] ?? null;

if(!$user_id){
    die("Please login to place an order.");
}

// Fetch cart items
$cart_items = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id'");

if(mysqli_num_rows($cart_items) == 0){
    die("Your cart is empty!");
}

// Insert each cart item into orders table
while($item = mysqli_fetch_assoc($cart_items)){
    $product_id = $item['product_id'];
    $quantity = $item['quantity'];
    mysqli_query($conn, "INSERT INTO orders(user_id, product_id, quantity, order_date) VALUES('$user_id','$product_id','$quantity',NOW())");
}

// Clear cart
mysqli_query($conn, "DELETE FROM cart WHERE user_id='$user_id'");

echo "<h2>Order placed successfully!</h2>";
echo "<a href='../index.php'>Go back to Home</a>";
?>
