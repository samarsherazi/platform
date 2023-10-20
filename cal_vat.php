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
	
	$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `id`='$str_arr[2]' LIMIT 1"));

    $cust_number=$str_arr[0];
	$tran_number=$str_arr[1];
    $user_id=$str_arr[2];
    $batch_id=$str_arr[3];
    $timestamp=$str_arr[4];
    $amount=$str_arr[5];
    $tax=$str_arr[6];
    $plt_id=$str_arr[7];
    $sr_acc=$str_arr[8];
    $des_acc=$str_arr[9];
    $currency=$str_arr[10];
    $status=$str_arr[11];
    $username=$q['username'];

	$description="Transaction_id:".$tran_number;
	$comments="batch_id:".$batch_id;
	$gateway_response="{batch_id:".$batch_id.",sr_acc:".$sr_acc.",des_acc:".$des_acc.",currency:".$currency."}";
	$date=date('Y-m-d', $str_arr[4]);
	$created_date=date('Y-m-d H:i:s', $str_arr[4]);
	
	$sql="INSERT INTO `transactions`(`user_id`, `username`, `is_monthly`, `type`, `amount`, `payment_system`, `tax`, `date`, `status`, `gateway`, `gateway_response`, `comments`, `description`,`money_applied_date`, `created_at`) VALUES ($user_id,'$username',0,'CREDIT',$amount,'',$tax,'$date','$status','Capitalist','$gateway_response','$comments','$description','$created_date','$created_date')";
	
	mysql_query($sql);

	$myfile = fopen("logs/tran_ins.log", "a");
	fwrite($myfile, "---------------------------Capitalist data insertion api ".date('Y-m-d h:i:s')."----------------------------------\n\r");
	fwrite($myfile, print_r($str_arr,true));
	fwrite($myfile, print_r($sql,true));
	fwrite($myfile, "\n\r");
	fwrite($myfile, "#######################################################Capitalist data insertion ENDS HERE #######################################################\n\r");
	fclose($myfile);
 	
	?>