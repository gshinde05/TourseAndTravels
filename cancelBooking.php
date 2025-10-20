<?php
session_start();
include("includes/db.php");

$b_id=$_GET['b_id'];


$delete_c = "UPDATE `booking_details` SET `booking_status`='Cancel' where b_id='".$b_id."'";
             
$run_c = mysqli_query($con,$delete_c);  
             
if($run_c!=1)
{

    echo "<script>alert('failure...!')</script>";
    echo "<script>window.open('viewBooking.php','_self')</script>";  
    
}else
{
    echo "<script>alert('booking Cancel Successfully..!.!')</script>";
    echo "<script>window.open('viewBooking.php','_self')</script>";  
}


?>