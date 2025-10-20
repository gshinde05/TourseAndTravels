<?php
session_start();
include("includes/db.php");
require_once("GlobalFunction.php");

$p_id=$_POST['p_id'];
$sdate=$_POST['sdate'];
$ldate=$_POST['ldate'];
$pay_mode=$_POST['pay'];


$full_name=$_SESSION['full_name'];
$email=$_SESSION['email'];
$amount=$_POST['p_price'];
$c_date=date("Y/m/d");


$delete_c = "INSERT INTO `booking_details`(`c_id`, `p_id`, `booking_date`, `sdate`, `ldate`, `payment_mode`, `booking_status`, `pay_amount`) VALUES ('".$email."','".$p_id."','".$c_date."','".$sdate."','".$ldate."','".$pay_mode."','Confirm','".$amount."')";
             
$run_c = mysqli_query($con,$delete_c);  
             
if($run_c!=1)
{

    echo "<script>alert('failure...!')</script>";
    echo "<script>window.open('viewBooking.php','_self')</script>";  
    
}else
{
    echo "<script>alert('Book Package Done.!')</script>";
    echo "<script>window.open('viewBooking.php','_self')</script>";  
}


?>