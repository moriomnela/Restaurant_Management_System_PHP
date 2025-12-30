<?php
session_start();
include "config/db.php";

// Ensure user is logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    die("Please login to view your cart.");
}

// Handle add to cart via GET
if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO cart(user_id, product_id, quantity) VALUES('$user_id','$product_id',1)");
    } else {
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$product_id'");
    }
    header("Location: cart.php");
    exit;
}

// Handle remove from cart
if (isset($_GET['remove'])) {
    $cart_id = intval($_GET['remove']);
    mysqli_query($conn, "DELETE FROM cart WHERE cart_id='$cart_id' AND user_id='$user_id'");
    header("Location: cart.php");
    exit;
}

// Fetch cart items
$query = "SELECT c.cart_id, c.quantity, p.* 
          FROM cart c 
          JOIN products p ON c.product_id = p.product_id 
          WHERE c.user_id='$user_id'";
$result = mysqli_query($conn, $query);
$cart_count = mysqli_num_rows($result);
?>



<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Start Meta -->
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Title of Site -->
	<title>Cart</title>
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
	<link rel="stylesheet" href="assets/css/style.css"> 
	<link rel="stylesheet" href="assets/css/themify-icons.css">
	<link rel="stylesheet" href="assets/css/responsive.css">
	<!-- slick CSS -->
	 <link rel="stylesheet" href="assets/css/slick.css">
</head>

<body>
    <!--Header- area Start-->
	<header>
		<div class="header-area-top align-items-center overflow-hidden">
			<div class="custom__container">
				<div class="top-area">
					<div class="row justify-content-between">
						<div class="col-xl-8">
							<ul>
								<div class="top-header-left">
									<li>
										<i class="fas fa-map-marker-alt"></i>
										8502 Preston Rd. Inglewood, Maine 98380
									</li>
									<li>
										<i class="far fa-envelope-open"></i>
										<span>info@barab.com</span> 
									</li>
									<li>
										<i class="far fa-clock"></i>
										<span>Monday - Friday : 10 AM to 8PM</span> 
									</li>
								</div>
							</ul>
						</div>
						<div class="col-xl-4">
						<div class="top_header_right">
								<div class="contactinfo">
									<div class="call-icon">
										<i class="fas fa-user"></i>
									</div>
									<?php
									// Start session safely
									if (session_status() == PHP_SESSION_NONE) {
										session_start();
									}

									// Check if user is logged in
									if (isset($_SESSION['user_id'])) {
										// User logged in
										echo '<a href="logout.php">Logout</a>';
									} else {
										// User not logged in
										echo '<a href="login.php">Login/Signup</a>';
									}
									?>

								</div>
								<div class="social-icons">
									<li>
									<a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
									</li>
									<li>
										<a href="#"><i class="fab fa-twitter"></i></a>
									</li>
									<li>
										<a href="#"><i class="fab fa-linkedin-in"></i></a>
									</li>
									<li>
										<a href="#"><i class="fab fa-instagram"></i></a>
									</li>
								</div>
							</div>
						</div>
					</div>
			    </div>
			</div>
		</div>
	</header>
	<div class="header-main">
			<div class="custom__container">
				<div class="row align-items-center">
					<div class="col-xl-3">
						<div class="logo">
							<a href="index.php">
								<img src="assets/img/All_img/logo.png" alt="">
							</a>
						</div>
					</div>
					<div class="col-xl-5">
						<div class="header_menu">
								<div class="main-menu text-center pt-20 pb-20">
									<nav id="mobile-menu">
										<ul>
											<li><a href="index.php">Home</a></li>
											<li><a href="about.php">About us</a></li>
											<li><a href="menu.php">Menu</a></li>
											<li><a href="blog.php">blog</a></li>
											<li><a href="contact.php">Contact</a></li>
										</ul>
									</nav>
								</div>
							<div class="mobile-menu"></div>
					    </div>
				    </div>
					<div class="col-xl-4">
						<div class="header__icon d-flex align-items-center justify-content-end">
							<div class="header__info-wishlist tpcolor__greenish ml-10">
								<a href="favorite.php" class="tp-search-toggle"><i class="fa-regular fa-heart"></i></a>
							</div>
							<div class="header__info-wishlist tpcolor__greenish ml-10">
								<button class="tp-search-toggle" onclick="window.location.href='cart.php';">
								<i class="fas fa-shopping-cart"></i>
								</button>
							</div>
							<div class="reserve_button">
								<a href="#" class="button-1">Reserve A table</a>
							</div>
						</div>
					</div>
		        </div>
			</div>
	</div>	
 	<!--Header- area end -->
	<main>
	     <!--about-banner - area start-->
		<section class="about-banner mb-100">
            <div class="row align-items-center">
                <div class="col-xl-7 col-lg-6">
                    <div class="about-text">
                        <h1 class="">Cart</h1>
                        <a href="">Home /</a>
                        <a href="">Cart</a>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6">
                    <div class="about-section-img">
                        <img src="assets/img/about/about-banner.png" 
                        class="wow animate__animated animate__fadeInRight" alt="">
                    </div>
                </div>
            </div>
	    </section>
		<!--about-banner- area End-->
		<!--Cart start-->
		<div class="cart-wrapper">
			<h2 style="color: #000;">My Cart</h2>
			<?php if(mysqli_num_rows($result) > 0): ?>
			<table class="cart-table">
				<thead>
					<tr>
						<th>Image</th>
						<th>Title</th>
						<th>Price</th>
						<th>Quantity</th>
						<th>Remove</th>
					</tr>
				</thead>
				<tbody>
					<?php while($row = mysqli_fetch_assoc($result)): ?>
					<tr>
						<td><img src="assets/img/menu-list/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>"></td>
						<td><?php echo $row['title']; ?></td>
						<td>৳<?php echo number_format($row['price'],2); ?></td>
						<td><?php echo $row['quantity']; ?></td>
						<td><a href="cart.php?remove=<?php echo $row['cart_id']; ?>" class="remove-btn">Remove</a></td>
					</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
			<div class="checkout-wrapper">
				<a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
			</div>
			<?php else: ?>
				<p class="empty-msg">Your cart is empty!</p>
			<?php endif; ?>
		</div>
		<!--Cart end-->

	</main>
	<footer class="footer-bg"  style="background-image: url(assets/img/Homepage-1/footer-bg.png)">
		<div class="footer-area pt-40 pb-60">
			<div class="container">
				<div class="row">
					<div class="footer-logo text-center pb-60">
						<div class="footer-border-left"></div>
							<a href=""><img src="assets/img/All_img/footerLogo.png" alt=""></a>
						<div class="footer-border-right"></div>
				    </div>
					<div class="col-xl-4 col-lg-3 col-md-4">
						<div class="footer-widget-left">
							<h3>Useful Links</h3>
							<ul>
								<li><a href="#">Home</a></li>
								<li><a href="#">Our History</a></li>
								<li><a href="#">Favorite Place</a></li>
								<li><a href="#">Contact Us</a></li>
								<li><a href="#">Our Brand</a></li>
								<li><a href="#">Place To Get Lost</a></li>
							</ul>
						</div>
					</div>
					<div class="col-xl-4 col-lg-6 col-md-8">
						<div class="footer-widget-middle mb-30 text-center">
							<div class="icon text-center">
								<i class="far fa-clock"></i>
							</div>
							<p class="footer-subtitle">We’re currently open!</p>
							<p class="time">Opening Hours: 8:00AM To 10:00PM</p>
							<p>Sunday - Thursday</p>
					   </div>	
					   	<div class="footer-social text-center">
								<li>
									<a href="#"><i class="fab fa-facebook-f"></i></a>
								</li>
								<li>
									<a href="#"><i class="fab fa-twitter"></i></a>
								</li>
								<li>
									<a href="#"><i class="fab fa-linkedin-in"></i></a>
								</li>
								<li>
									<a href="#"><i class="fab fa-instagram"></i></a>
								</li>
						</div>	
					</div>
					<div class="col-xl-4 col-lg-3 col-md-4">
						<div class="footer-widget-right">
							<h3>My Account</h3>
							<ul>
								<li><a href="#">Burgers</a></li>
								<li><a href="#">Crispy Flavors</a></li>
								<li><a href="#">Breakfast Menu</a></li>
								<li><a href="#">Desserts</a></li>
								<li><a href="#">Kids Menus</a></li>
								<li><a href="#">Be                  verages</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="copyright-area">
			<div class="container">
				<div class="copyright-border">
					<div class="row justify-content-between">
						<div class="col-xl-6 col-lg-6 col-md-6">
							<div class="copyright">
								<p>Copyright © 2019 Xisen. All rights reserv</p>                   
							</div>
						</div>
						<div class="col-auto">
							<div class="footer-menu">
								<ul>
									<li>About</li>
									<li>Tips & Tricks</li>
									<li>Service</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>

	<!-- Scroll Btn End -->
	<!-- Main JS -->
	<script src="assets/js/jquery-3.6.0.min.js"></script>
	<!-- Bootstrap JS -->
	<script src="assets/js/bootstrap.min.js"></script>
	<!-- wow JS -->
	<script src="assets/js/wow.min.js"></script>
	<!-- Counter up -->
	<script src="assets/js/jquery.counterup.min.js"></script>
	<!-- Popper JS -->
	<script src="assets/js/popper.min.js"></script>
	<!-- Progressbar JS -->
	<script src="assets/js/progressbar.min.js"></script>
	<!-- Magnific JS -->
	<script src="assets/js/jquery.magnific-popup.min.js"></script>
	<!-- Swiper JS -->
	<script src="assets/js/swiper-bundle.min.js"></script>
	<!-- Waypoints JS -->
	<script src="assets/js/jquery.waypoints.min.js"></script>
	<!-- Isotope JS -->
	<script src="assets/js/isotope.pkgd.min.js"></script>
	<!-- Mean menu -->
	<script src="assets/js/jquery.meanmenu.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
	<!-- Custom JS -->
	<script src="assets/js/custom.js"></script>
	<script src="assets/js/main.js"></script>
	<script src="assets/js/fontawesome.min.js"></script>
	<script src="assets/js/slick.min.js"></script>
	<!-- one-page nav JS -->
	<script src="assets/js/one-page-nav-min.js"></script>
</body>

</html>