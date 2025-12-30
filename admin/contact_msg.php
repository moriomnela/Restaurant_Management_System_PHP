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
	<title>Admin - Contact Messages</title>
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
    <a href="contact_msg.php" class="active">Messages</a>
    <a href="product_add_form.php">Add Products</a>
    <a href="products_view.php">All Products</a>
    <a href="orders.php">All Orders</a>
    <a href="users.php">All Users</a>
</div>

<!-- Main content -->
<div class="contact-msg">
    <h2>Contact Messages</h2>

    <?php
    // Fetch all contact messages
    $result = mysqli_query($conn, "SELECT * FROM contacts ORDER BY id DESC");

    if(mysqli_num_rows($result) > 0){
        echo '<table>';
        echo '<tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th></tr>';

        while($row = mysqli_fetch_assoc($result)){
            echo '<tr>';
            echo '<td>'. $row['id'] .'</td>';
            echo '<td>'. htmlspecialchars($row['name']) .'</td>';
            echo '<td>'. htmlspecialchars($row['email']) .'</td>';
            echo '<td>'. htmlspecialchars($row['message']) .'</td>';
            echo '</tr>';
        }

        echo '</table>';
    } else {
        echo '<p>No contact messages found.</p>';
    }
    ?>
</div>

</body>
</html>
