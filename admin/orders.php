<?php
session_start();
include "../config/db.php";

// Fetch all orders with user and product info
$query = "SELECT o.order_id, u.name AS user_name, p.title AS product_name, o.quantity, o.order_date, o.status 
          FROM orders o 
          JOIN users u ON o.user_id = u.user_id 
          JOIN products p ON o.product_id = p.product_id
          ORDER BY o.order_date DESC";
$result = mysqli_query($conn, $query);
?>


<!DOCTYPE html>
<html>
<head>
	<!-- Start Meta -->
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Title of Site -->
	<title>Admin - View Product</title>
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
    <a href="product_add_form.php">Add Products</a>
    <a href="products_view.php">All Products</a>
    <a href="orders.php" class="active">All Orders</a>
    <a href="users.php">All Users</a>
</div>

    <!-- Main content -->
    <div class="all-orders">
        <h2>All Orders</h2>
        <?php if(mysqli_num_rows($result) > 0): ?>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>User Name</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Order Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['order_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                            <td><?php echo $row['quantity']; ?></td>
                            <td><?php echo date("d M Y, H:i", strtotime($row['order_date'])); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-orders">No orders found!</p>
        <?php endif; ?>
    </div>


</body>
</html>
