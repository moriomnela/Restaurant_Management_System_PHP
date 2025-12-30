<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Start Meta -->
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Title of Site -->
	<title>ABOUT</title>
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
									session_start();
									if(isset($_SESSION['user_id'])) {
										// User logged in
										echo '<a href="actions/logout.php">Logout</a>';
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
		<!--banner - area start-->
		<section class="about-banner">
            <div class="row align-items-center">
                <div class="col-xl-7 col-lg-6">
                    <div class="about-text">
                        <h1>Blog</h1>
                        <a href="index.php">Home /</a>
                        <a>Blog</a>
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
		<!--banner- area End-->
		<!--latest-news-area start-->
		<div class="latest-news-area">
			<div class="container">
				<div class="row">
					<div class="col-xl-12">
						<div class="section-title mt-0 text-center">
							<h4 class="subtitle">Latest news</h4>
							<h2 class="title">Latest news and updates</h2>
						</div>
					</div>
				</div>
			</div>
			<div class="container">
				<div class="row gy-5">
					<div class="col-xl-4">
						<div class="latest_news-card">
							<div class="latest_news-image">
								<img src="assets/img/All_img/blog1.png" alt="">
							</div>
							<div class="latest_news-icon d-flex">
								<div class="user d-flex">
									<a href=""><i class="far fa-user"></i></a>
									<p class="name">By Adam Smith</p>
								</div>
								<div class="cal d-flex">
									<a href=""><i class="far fa-calendar"></i></a>
									<p class="name">August 31, 2025</p>
								</div>
							</div>
							<div class="latest_news-content">
								<h5 class="content">Guide to Living a Healthy Plant-Based Lifestyle for Beginners</h5>
								<a href="">Read more <i class="fas fa-arrow-right"></i></a>												
							</div>
						</div>
					</div>
					<div class="col-xl-4">
						<div class="latest_news-card">
							<div class="latest_news-image">
									<img src="assets/img/All_img/blog2.png" alt="">
							</div>
							<div class="latest_news-icon d-flex">
								<div class="user d-flex">
									<a href=""><i class="far fa-user"></i></a>
									<p class="name">By Adam Smith</p>
								</div>
								<div class="cal d-flex">
									<a href=""><i class="far fa-calendar"></i></a>
									<p class="name">August 31, 2025</p>
								</div>
							</div>
							<div class="latest_news-content">
								<h5 class="content">Easy Vegan Recipes That Will Save You Time and Keep You Healthy</h5>
								<a href="">Read more <i class="fas fa-arrow-right"></i></a>												
							</div>
						</div>
					</div>
					<div class="col-xl-4">
						<div class="latest_news-card">
							<div class="latest_news-image">
									<img src="assets/img/All_img/blog3.png" alt="">
							</div>
							<div class="latest_news-icon d-flex">
								<div class="user d-flex">
									<a href=""><i class="far fa-user"></i></a>
									<p class="name">By Adam Smith</p>
								</div>
								<div class="cal d-flex">
									<a href=""><i class="far fa-calendar"></i></a>
									<p class="name">August 31, 2025</p>
								</div>
							</div>
							<div class="latest_news-content">
								<h5 class="content">Choosing Organic Ingredients Makes a Big Difference in Your Daily Meals</h5>
								<a href="">Read more <i class="fas fa-arrow-right"></i></a>												
							</div>
						</div>						
					</div>
					<div class="col-xl-4">
						<div class="latest_news-card">
							<div class="latest_news-image">
								<img src="assets/img/All_img/blog1.png" alt="">
							</div>
							<div class="latest_news-icon d-flex">
								<div class="user d-flex">
									<a href=""><i class="far fa-user"></i></a>
									<p class="name">By Adam Smith</p>
								</div>
								<div class="cal d-flex">
									<a href=""><i class="far fa-calendar"></i></a>
									<p class="name">August 31, 2025</p>
								</div>
							</div>
							<div class="latest_news-content">
								<h5 class="content">Guide to Living a Healthy Plant-Based Lifestyle for Beginners</h5>
								<a href="">Read more <i class="fas fa-arrow-right"></i></a>												
							</div>
						</div>
					</div>
					<div class="col-xl-4">
						<div class="latest_news-card">
							<div class="latest_news-image">
									<img src="assets/img/All_img/blog2.png" alt="">
							</div>
							<div class="latest_news-icon d-flex">
								<div class="user d-flex">
									<a href=""><i class="far fa-user"></i></a>
									<p class="name">By Adam Smith</p>
								</div>
								<div class="cal d-flex">
									<a href=""><i class="far fa-calendar"></i></a>
									<p class="name">August 31, 2025</p>
								</div>
							</div>
							<div class="latest_news-content">
								<h5 class="content">Easy Vegan Recipes That Will Save You Time and Keep You Healthy</h5>
								<a href="">Read more <i class="fas fa-arrow-right"></i></a>												
							</div>
						</div>
					</div>
					<div class="col-xl-4">
						<div class="latest_news-card">
							<div class="latest_news-image">
									<img src="assets/img/All_img/blog3.png" alt="">
							</div>
							<div class="latest_news-icon d-flex">
								<div class="user d-flex">
									<a href=""><i class="far fa-user"></i></a>
									<p class="name">By Adam Smith</p>
								</div>
								<div class="cal d-flex">
									<a href=""><i class="far fa-calendar"></i></a>
									<p class="name">August 31, 2025</p>
								</div>
							</div>
							<div class="latest_news-content">
								<h5 class="content">Choosing Organic Ingredients Makes a Big Difference in Your Daily Meals</h5>
								<a href="">Read more <i class="fas fa-arrow-right"></i></a>												
							</div>
						</div>						
					</div>
				</div>
			</div>
		</div>
		<!--latest-news-area end-->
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