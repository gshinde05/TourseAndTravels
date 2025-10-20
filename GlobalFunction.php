<?php

class GlobalFunctions
{
	

function getBookingDetails($p_id) 
{

		$db_host     = "localhost";
		 $db_username = "root";
 		 $db_password = "";

    	//connect to mysqli database (Host/Username/Password)
    	$connection = mysqli_connect($db_host, $db_username, $db_password) or die("Error " . mysqli_error());


		//select MySQLi dabatase table
	    $db = mysqli_select_db($connection, "tours_travels") or die("Error " . mysqli_error());

	   	$sql = mysqli_query($connection, "SELECT * FROM package_details where p_id='".$p_id."'");

	   	if($row = mysqli_fetch_array($sql)) 
	   	{
	   		$tr_details['p_id'] = $row['p_id'];
	   		$tr_details['package_name'] = $row['package_name'];
	   		$tr_details['place_name'] = $row['place_name'];
	   		$tr_details['place_img'] = $row['place_img'];	   		
	   		$tr_details['hotel_name'] = $row['hotel_name'];	   		
	   		$tr_details['hotel_img'] = $row['hotel_img'];	
	   		$tr_details['about_place'] = $row['about_place'];
	   		$tr_details['visit_location'] = $row['visit_location'];
	   		$tr_details['p_price'] = $row['p_price'];
	   		
	   	}
	   //	print_r($tr_details);
	   	return $tr_details;
	}

function getCustDetails($c_id) 
{

		$db_host     = "localhost";
		 $db_username = "root";
 		 $db_password = "";
 		 $cust_name="";
    	
    	//connect to mysqli database (Host/Username/Password)
    	
    	$connection = mysqli_connect($db_host, $db_username, $db_password) or die("Error " . mysqli_error());
		//select MySQLi dabatase table

	    $db = mysqli_select_db($connection, "tours_travels") or die("Error " . mysqli_error());

	   	$sql = mysqli_query($connection, "SELECT * FROM customer_details where email='".$c_id."'");

	   	if($row = mysqli_fetch_array($sql)) 
	   	{
	   		$cust_name = $row['full_name'];
	   		
	   	}
	   //	print_r($tr_details);
	   	return $cust_name;
	}


}









function generate_string($input, $strength = 5) 
{
    $input_length = strlen($input);
    $random_string = '';
    for($i = 0; $i < $strength; $i++) {
        $random_character = $input[mt_rand(0, $input_length - 1)];
        $random_string .= $random_character;
    }
 
    return $random_string;
}


function sendMsg($user_id,$msg)
{

	ob_start();

 	$msgc = urlencode($msg);

  //$msgc = URencode(msg, "UTF-8");
 /*$var ='http://sms.global91sms.in/api/mt/SendSMS?user=demo93&password=demo93&senderid=SGMSIN&channel=trans&DCS=8&flashsms=0&number='.$user_id.'&text='.$msgc.'&route=14';
*/
 /*$var='http://sms.360marketings.in/vendorsms/pushsms.aspx?user=yourUserID&password=yourPassword&msisdn='.$user_id.'&sid=TKUDHL&msg='.$msg.'&fl=0&dc=8';*/
 //echo $var;


$var='http://www.global91sms.in/app/smsapi/index.php?key=36073DF8C4E1E8&entity=1201161546490479562&tempid=1207161743839739518&routeid=459&type=text&contacts='.$user_id.'&senderid=SGMSIN&msg='.$msgc;
		
	$url = $var;
    $variablee = fopen($url, "rb"); 
    $mystring = stream_get_contents($variablee);
}



//$car = new GlobalFunctions ();
//$trr_de=$car->getBookigSeatDetails("1");
	//print_r("------------");
	//print_r($trr_de);


	
?>