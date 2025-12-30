<?php
include "../config/db.php"; // Database connection
?>

<!DOCTYPE html>
<html>
<head>
	<!-- Start Meta -->
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Title of Site -->
	<title>Admin - Product Add</title>
	<!-- Favicons -->
	<link rel="icon" type="image/png" href="assets/img/Homepage-1/favicon-1.png">
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<!-- aminated CSS -->
	<link rel="stylesheet" href="assets/css/animate.min.css">
	<!-- font awesome -->
	<link rel="stylesheet" href="assets/css/all.min.css">
	<!-- Animate CSS -->
	<link rel="stylesheet" href="assets/css/animate.css">
	<!-- Nice Select CSS -->
	<link rel="stylesheet" href="assets/css/nice-select.css">
	<!-- Swiper -->
   <link rel="stylesheet" href="assets/css/swiper-bundle.min.css"> 
	<!-- Magnific -->
	<link rel="stylesheet" href="assets/css/magnific-popup.css">
	<!-- Mean menu -->
	<link rel="stylesheet" href="assets/css/meanmenu.min.css">
	<!-- default CSS -->
	<link rel="stylesheet" href="assets/css/default.css">
	<!-- Custom CSS -->
	<link rel="stylesheet" href="../assets/css/style.css">
	<link rel="stylesheet" href="assets/css/themify-icons.css">
	<link rel="stylesheet" href="assets/css/responsive.css">
	<!-- slick CSS -->
	 <link rel="stylesheet" href="assets/css/slick.css">
</head>
<body>
    
    
    
<!-- Sidebar -->
<div class="sidebar">
	<div class="logo">
		<a href="../index.php"><img src="../assets/img/All_img/footerLogo.png" alt=""></a>
	</div>
    <a href="contact_msg.php">Messages</a>
    <a href="product_add_form.php" class="active">Add Products</a>
    <a href="products_view.php">All Products</a>
    <a href="orders.php">All Orders</a>
    <a href="users.php">All Users</a>
</div>

<!-- Main content -->
 <div class="product-add-form" style="max-width: 700px; margin:auto; margin-top:50px;">
        <h2 style="text-align:center; color:#072f25; margin-bottom:30px;">Add New Product</h2>
        <?php
        if(isset($_GET['success']) && $_GET['success'] == 1){
            echo '<p style="text-align:center; color:#072f25; background:#EB1400; padding:10px; border-radius:5px; font-weight:bold;">Product added successfully!</p>';
        }
        ?>

        <form action="../actions/product_save.php" method="POST" enctype="multipart/form-data">
            <div class="form-group mb-3">
                <label>Category</label>
                <input type="text" name="category" class="form-control" placeholder="Enter category" required>
            </div>
            <div class="form-group mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter product title" required>
            </div>
            <div class="form-group mb-3">
                <label>Price</label>
                <input type="number" step="0.01" name="price" class="form-control" placeholder="Enter price" required>
            </div>
            <div class="form-group mb-3">
                <label>Availability</label>
                <input type="number" name="availability" class="form-control" placeholder="Available quantity" required>
            </div>
            <div class="form-group mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Enter description"></textarea>
            </div>
            <div class="form-group mb-3">
                <label>Product Image</label>
                <input type="file" name="image" class="form-control" required>
            </div>
            <button type="submit" class="btn" style="background-color:#EB1400; color:#fff; width: 100%;">Add Product</button>
        </form>
    </div>

</body>
</html>
