<?php 

session_start();
include("includes/db.php");

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta charset="utf-8">

<meta content="width=device-width, initial-scale=1.0" name="viewport">

<title>Tourse and Travels</title>
<meta content="" name="description">
<meta content="" name="keywords">

<!-- Favicons -->
<link href="assets/img/favicon.png" rel="icon">
<link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
<!-- Load icon library -->
<link rel="stylesheet"
	href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<!-- Google Fonts -->
<link
	href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
	rel="stylesheet">

<!-- Vendor CSS Files -->
<link href="assets/vendor/aos/aos.css" rel="stylesheet">
<link href="assets/vendor/bootstrap/css/bootstrap.min.css"
	rel="stylesheet">
<link href="assets/vendor/bootstrap-icons/bootstrap-icons.css"
	rel="stylesheet">
<link href="assets/vendor/boxicons/css/boxicons.min.css"
	rel="stylesheet">
<link href="assets/vendor/glightbox/css/glightbox.min.css"
	rel="stylesheet">
<link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
<link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

<!-- Template Main CSS File -->
<link href="assets/css/style.css" rel="stylesheet">

</head>

<body>

	<header id="header" class="fixed-top d-flex align-items-center">
	<div class="container">
		<div
			class="header-container d-flex align-items-center justify-content-between">
			<div class="logo">
				<h1 class="text-light">
					<a href="home.jsp"><span>Tourse Management System</span></a>
				</h1>
			</div>
			<nav id="navbar" class="navbar">
			<ul>
            <li><a href="userHome.php" class="nav-link scrollto active" >Home</a></li>
            <li><a href="userHome.php" class="nav-link scrollto active" >View Package</a></li>
            <li><a href="viewBooking.php" class="nav-link scrollto active" >Booking</a></li>
            <li><a href="index.php" class="nav-link scrollto active" >logout</a></li>
            
			<li><a href="#" class="nav-link scrollto active" ></a></li>
			<li><a href="#" class="nav-link scrollto active" ></a></li>
		</ul> 

			<i class="bi bi-list mobile-nav-toggle"></i> </nav>
			<!-- .navbar -->

		</div>
		<!-- End Header Container -->
	</div>
	</header>
	<br>
	<br>
	<br>
	<!-- ======= Contact Section ======= -->

	<section id="contact" class="contact">
	<div class="container">
		<div class="row">
			<?php
		         	
		         	$p_id=$_POST['p_id'];
		         	$p_price=$_POST['p_price'];
		         	$pay=$_POST['pay'];
		         //	$p_days=$_POST['days'];
					//$p_night=$_POST['night'];

		         	$email=$_SESSION['email'];
		         	$full_name=$_SESSION['full_name'];

		         	if($pay=="Online")
		         	{
		         		?>
		         		<div class="col-lg-2" data-aos-delay="100"></div>
		         		<div class="col-lg-8" data-aos-delay="100">
		         			<form action="confirmBooking.php" method="POST">
		         			<table>
		         				<tr>
		         					<td>Customer Name</td>
		         					<td><input type="hidden" name="p_id" value="<?php echo $p_id;?>"><?php echo $full_name;?></td>
		         				</tr>
		         				<tr>
		         					<td>Starting Date<input type="hidden" name="pay" value="<?php echo $pay;?>"></td>
		         					<td><input type="date" name="sdate" required="required"></td>
		         				</tr>
		         				<tr>
		         					<td>Last Date</td>
		         					<td><input type="date" name="ldate" required="required"></td>
		         				</tr>
		         				<tr>
		         					<td>Credit/Debit Card Number</td>
		         					<td><input type="Number" name="card_no" required="required"></td>
		         				</tr>
		         				<tr>
		         					<td>Month Year</td>
		         					<td><input type="month" id="bdaymonth" name="exp_mn_year"></td>
		         				</tr>
		         				<tr>
		         					<td>Price</td>
		         					<td><input type="hidden" name="p_price" value="<?php echo $p_price;?>"><?php echo $p_price;?>/-</td>
		         				</tr>
		         				<tr>
		         					<td></td>
		         					<td><button type="submit" class="btn btn-success">Pay & Confirm Booking</button></td>
		         				</tr>
		         			</table>
		         			</form>
               			</div>
               			<div class="col-lg-2" data-aos-delay="100"></div>
					</div>
		         		<?php
		         	}else{
?>
		         		<div class="col-lg-4" data-aos-delay="100">
		         			<table>
		         				<tr>
		         					<td></td>
		         					<td></td>
		         				</tr>
		         				<tr>
		         					<td></td>
		         					<td></td>
		         				</tr>
		         				<tr>
		         					<td></td>
		         					<td><button type="submit" class="btn btn-success">Pay &Confirm Booking</button></td>
		         				</tr>

		         				

		         			</table>
               			
               			</div>
					</div>
		         		<?php

		         	}
			   ?>


				</div>
<hr/>	

		</div>
	</div>
	</section>



	<!-- ======= Footer ======= -->
	<footer id="footer">
	<div class="container">


		<div class="container d-md-flex py-4">

			<div class="me-md-auto text-center text-md-start">
				<div class="copyright">
					&copy; Copyright <strong><span>Bethany</span></strong>. All Rights
					Reserved
				</div>
				<div class="credits">
					<!-- All the links in the footer should remain intact. -->
					<!-- You can delete the links only if you purchased the pro version. -->
					<!-- Licensing information: https://bootstrapmade.com/license/ -->
					<!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/bethany-free-onepage-bootstrap-theme/ -->
					Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
				</div>
			</div>
			<div class="social-links text-center text-md-right pt-3 pt-md-0">
				<a href="#" class="twitter"><i class="bx bxl-twitter"></i></a> <a
					href="#" class="facebook"><i class="bx bxl-facebook"></i></a> <a
					href="#" class="instagram"><i class="bx bxl-instagram"></i></a> <a
					href="#" class="google-plus"><i class="bx bxl-skype"></i></a> <a
					href="#" class="linkedin"><i class="bx bxl-linkedin"></i></a>
			</div>
		</div>
	</div>
	</footer>
	<!-- End Footer -->

	<a href="#"
		class="back-to-top d-flex align-items-center justify-content-center"><i
		class="bi bi-arrow-up-short"></i></a>

	<!-- Vendor JS Files -->
	<script src="assets/vendor/aos/aos.js"></script>
	<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
	<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
	<script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
	<script src="assets/vendor/php-email-form/validate.js"></script>
	<script src="assets/vendor/purecounter/purecounter.js"></script>
	<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

	<!-- Template Main JS File -->
	<script src="assets/js/main.js"></script>

</body>

</html>