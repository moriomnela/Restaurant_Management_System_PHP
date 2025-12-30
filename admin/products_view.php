<?php
include "../config/db.php";

$sql = "SELECT * FROM products ORDER BY product_id DESC";
$result = mysqli_query($conn, $sql);

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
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
    <a href="products_view.php" class="active">All Products</a>
    <a href="orders.php">All Orders</a>
    <a href="users.php">All Users</a>
</div>

<!-- Main content -->
    <main class="products-view">
        <h2 class="page-title">All Products</h2>
        <?php
            if(isset($_GET['deleted']) && $_GET['deleted'] == 1){
                echo '<p class="success-msg">Product deleted successfully!</p>';
            }
        ?>
        <div class="product-table-wrapper">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td>
                            <img src="../assets/img/menu-list/<?php echo $row['image']; ?>" alt="">
                        </td>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['category']; ?></td>
                        <td>৳<?php echo number_format($row['price'],2); ?></td>
                        <td>
                            <?php if($row['availability'] > 0){ ?>
                                <span class="in-stock">In Stock</span>
                            <?php } else { ?>
                                <span class="out-stock">Out</span>
                            <?php } ?>
                        </td>
                        <td class="actions">
                            <a href="product_edit.php?id=<?php echo $row['product_id']; ?>" class="edit-btn">Edit</a>
                            <a href="../actions/product_delete.php?id=<?php echo $row['product_id']; ?>"
                               onclick="return confirm('Delete this product?')"
                               class="delete-btn">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
