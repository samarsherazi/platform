<?php 
ob_start();
require_once 'config.php';
$ref = $_SERVER['HTTP_REFERER'];
$cid = (int)$_POST['id'];
if(!(isset($_COOKIE['PuTlogged']))){ die(); }
if($_COOKIE['PuTlogged']==''){ die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1")); 
$cpm = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id` = $cid " ))['cpm']; 
// $min_balance ='2';
// echo '<pre>'; print_r($q);die;
$min_balance = $q["money"];

if ($min_balance > 0) {
	mysql_query("UPDATE `campaigns` SET `status`='Active', `synched` = '0' WHERE `id`='$cid'");

	if($ref){
		// header('location: '.$ref.'?msg=Campaign_start');
		$REp_ARR['msg'] ='Campaign_start';
	}
	else {
		// header('location: account_advertiser_campaigns_testhari.php?msg=Campaign_start');
		$REp_ARR['msg'] ='Campaign_start';
	}
}else{
	$REp_ARR['msg'] ='Campaign_stop';
    // header('location: account_advertiser_campaigns_testhari.php?msg=Campaign_stop');

}
echo json_encode($REp_ARR);


?>