<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

require_once 'config.php';
require_once 'function.php';

	header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: POST");
	header("Access-Control-Max-Age: 3600");
	header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
	
	
	$arr=$_GET['no'];
	$str_arr = explode (",", $arr); 

	print_r($str_arr);
	
	$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `id`='$str_arr[1]' LIMIT 1"));
// /21447(0),11775(1),11cf0cd407f79ea861be1a0ae7109d2f(2),1676544780(3),0.08(4),0.02(5),mydsp(6),USD(7),APPROVED(8)
    $cust_number=$str_arr[0];
	$user_id=$str_arr[1];
    $sign=$str_arr[2];
    $curr_date=$str_arr[3];
    $amount=$str_arr[4];
    $tax=$str_arr[5];
    $plt_id=$str_arr[6];
    $currency=$str_arr[7];
    $status=$str_arr[8];
    $username=$q['username'];

	if($status=="success")
	{
		$status="APPROVED";
	}

	$description="Transaction_id:".$cust_number;
	$comments="sign:".$sign;
	$gateway_response="{sign:".$sign.",currency:".$currency."}";
	$date=date('Y-m-d', $curr_date);
	$created_date=date('Y-m-d H:i:s', $curr_date);
	
	$sql="INSERT INTO `transactions`(`user_id`, `username`, `is_monthly`, `type`, `amount`, `payment_system`, `tax`, `date`, `status`, `gateway`, `gateway_response`, `comments`, `description`,`money_applied_date`, `created_at`) VALUES 
									($user_id,'$username',0,'CREDIT',$amount,'ONLINE',$tax,'$date','$status','Capitalist','$gateway_response','$comments','$description','$created_date','$created_date')";
	
	mysql_query($sql);

	if($status=="APPROVED")
	{
		$p = mysql_fetch_assoc(mysql_query("SELECT `money` FROM `users` WHERE `id`=$user_id LIMIT 1"));
	
		$updt_bal=$p['money']+$amount;
	
		$user_sql="UPDATE `users` SET `money`=$updt_bal WHERE `id`=$user_id";
		
		mysql_query($user_sql);
	}


	$myfile = fopen("logs/tran_ins.log", "a");
	fwrite($myfile, "---------------------------Capitalist data insertion api ".date('Y-m-d h:i:s')."----------------------------------\n\r");
	fwrite($myfile, print_r($str_arr,true));
	fwrite($myfile, print_r($sql,true));
	fwrite($myfile, "\n\r");
	fwrite($myfile, print_r($p['money'],true));
	fwrite($myfile, "\n\r");
	fwrite($myfile, print_r($amount,true));
	fwrite($myfile, "\n\r");
	fwrite($myfile, print_r($user_sql,true));
	fwrite($myfile, "\n\r");
	fwrite($myfile, "#######################################################Capitalist data insertion ENDS HERE #######################################################\n\r");
	fclose($myfile);
 	
	?>