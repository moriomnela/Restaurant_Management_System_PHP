<?php
include "../config/db.php";

// Get form data
$category = $_POST['category'];
$title = $_POST['title'];
$price = $_POST['price'];
$availability = $_POST['availability'];
$description = $_POST['description'];

// Handle image upload
$image = $_FILES['image']['name'];
$tmp_name = $_FILES['image']['tmp_name'];
move_uploaded_file($tmp_name, "../assets/img/menu-list/".$image);

// Insert into database
$sql = "INSERT INTO products (category, title, price, availability, description, image) 
        VALUES ('$category','$title','$price','$availability','$description','$image')";

if(mysqli_query($conn, $sql)){
    // Redirect with success flag
    header("Location: ../admin/product_add_form.php?success=1");
    exit;
} else {
    echo "Error: ".mysqli_error($conn);
}
?>
