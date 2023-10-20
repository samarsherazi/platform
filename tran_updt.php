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
	 
	session_start();
	$arr=$_GET['no'];
	$str_arr = explode (",", $arr); 

	print_r($str_arr);

    $tran_num="Transaction_id:".$str_arr[0];
    $status=$str_arr[1];
    $b_id=$str_arr[2];
	$comments="batch_id:".$b_id;
	$p_n=trim($str_arr[3]);

	if($status=="PROCESSED")
	{
		$status="APPROVED";
	}
	elseif($status=="INPROCESS")
	{
		$status="PENDING";
	}

	$q = mysql_fetch_assoc(mysql_query("SELECT `user_id`,`amount`,`status` FROM `transactions` WHERE `comments`='$comments' LIMIT 1"));


	if($q['status']!="PROCESSED")
	{
		$sql="UPDATE `transactions` SET `status`='$status', `description`='$tran_num' WHERE `comments`='$comments'";
	
		mysql_query($sql);
		
		$p = mysql_fetch_assoc(mysql_query("SELECT `money` FROM `users` WHERE `id`=$q[user_id] LIMIT 1"));
	
		$updt_bal=$p['money']+$q['amount'];
	
		$user_sql="UPDATE `users` SET `money`=$updt_bal WHERE `id`=$q[user_id]";
		
		mysql_query($user_sql);
	
		$myfile = fopen("logs/tran_ins.log", "a");
		fwrite($myfile, "---------------------------Capitalist data updation api ".date('Y-m-d h:i:s')."----------------------------------\n\r");
		fwrite($myfile, print_r($str_arr,true));
		fwrite($myfile, "\n\r");
		fwrite($myfile, print_r($sql,true));
		fwrite($myfile, "\n\r");
		fwrite($myfile, print_r($user_sql,true));
		fwrite($myfile, "\n\r");
		fwrite($myfile, "#######################################################Capitalist data updation ENDS HERE #######################################################\n\r");
		fclose($myfile);

	}


 	
	?>