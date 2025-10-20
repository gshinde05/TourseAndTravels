<?php 

session_start();
include("includes/db.php");

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">

<title>Tours Management System</title>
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

<!-- ------------Form------------- -->
<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<link href="assets/css/addNewForm.css" rel="stylesheet">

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
            <li><a href="adminHome.php" class="nav-link scrollto active" >Home</a></li>
            <li class="dropdown"><a href="#"><span>Package</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
            <li><a href="addNewPackage.php">Add New Package</a></li>
            <li><a href="adminViewPackage.php">View All Package</a></li>
            </ul>
            </li>
            <li><a href="adminViewBooking.php" class="nav-link scrollto active" >View Booking</a></li>
            <li><a href="adminViewPayments.php" class="nav-link scrollto active" >View Payment</a></li>
            <li><a href="index.php" class="nav-link scrollto active" >Logout</a></li>
            <li><a href="#" class="nav-link scrollto active" ></a></li>
            <li><a href="#" class="nav-link scrollto active" ></a></li>
        </ul>

			<i class="bi bi-list mobile-nav-toggle"></i> </nav>
			<!-- .navbar -->

		</div>
		<!-- End Header Container -->
	</div>
	</header>
	
<div class="container contact-form">
  	<div class="container">
  		<br/>
  		<br/>
  		<br/>
  		<br/>
  		<br/>
  		<br/>
		<div class="row">
		<h3 style="color: red">View Payment Details</h3>
				<?php 
					$total_received="0";
				?>
					<div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">
               			<table class="table">
               				<tr>
               					<th>Sr.NO</th>
               					<th>Cust ID</th>
               					<th>Package ID</th>
               					<th>Payment Date</th>
               					<th>Payment Mode</th>
               					<th>Amount</th>
               					<th>Status</th>

               				</tr>

               				
			<?php

				
		         	$sel_c1="select * from booking_details";
					$run_c1 =mysqli_query($con,$sel_c1);
					$sr_no=0;
					while($row1=mysqli_fetch_array($run_c1 ))
					{
						$b_id=$row1['b_id'];
						$c_id=$row1['c_id'];


						$p_id1=$row1['p_id'];
						$booking_date=$row1['booking_date'];
						$sdate=$row1['sdate'];
						$ldate=$row1['ldate'];
						$payment_mode=$row1['payment_mode'];
						$pay_amount=$row1['pay_amount'];
						$booking_status=$row1['booking_status'];

					$sel_c="select * from package_details where p_id='".$p_id1."'";
					$run_c =mysqli_query($con,$sel_c);
					//$sr_no=0;
					if($row=mysqli_fetch_array($run_c ))
					{


						$sr_no++;
						$package_name=$row['package_name'];
						$place_name =$row['place_name'];
						$place_img=$row['place_img'];	
						$hotel_name=$row['hotel_name'];
						$hotel_city=$row['hotel_city'];
						$hotel_img=$row['hotel_img'];
						$about_place=$row['about_place'];
						$visit_location=$row['visit_location'];
						$p_price=$row['p_price'];
			   ?>


               				<tr>
               					<td><?php echo $sr_no;?></td>
               					
               					<td><?php echo $c_id;?></td>
               					<td><?php echo $p_id1;?></td>
               					<td><?php echo $booking_date;?></td>
               					<td><?php echo $payment_mode;?></td>
               					<td><?php echo $pay_amount;?></td>
               					<td><?php 
               					if($booking_status=="Cancel")
               					{
               					 echo "Refund";
               					}
               					else
               					{
               						$total_received=$total_received+$p_price;
               						echo "Received";

               					}

               					?></td>
               					<td></td>
               				</tr>
<?php } ?>
               			


					</div>
					<?php 
					
				}
				?>
				</div>

				
 				
				</table>
				<table class="table">
       				<tr align="Rights">
       					<th></th>
       					<th></th>
       					<th></th>
       					<th></th>
       					<th></th>
       					<th></th>	
       					<th></th>
       					<th>Total Received&nbsp;: &nbsp;&nbsp;<?php echo $total_received;?>/-</th>
       				</tr>
				</table>

		</div>
		<br/><br/>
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