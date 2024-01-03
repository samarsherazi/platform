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
$cpm = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id` = $cid " )); 

if($cpm['status'] == 'Active') {
		$result['msg'] ='Active';
}else if($cpm['status'] == 'Paused'){
	    $result['msg'] ='Paused';
}else if($cpm['status'] == 'Out of funds'){
	    $result['msg'] ='Out of funds';
}else if($cpm['status'] == 'Daily Budget Cap Reached'){
	$result['msg'] ='Daily Budget Cap Reached';
}else if($cpm['status'] == 'Daily Impression Cap Reached'){
	$result['msg'] ='Daily Impression Cap Reached';
}else if($cpm['status'] == 'Advertiser Budget Reached'){
	$result['msg'] ='Advertiser Budget Reached';
}else if($cpm['status'] == 'Campaign Budget Reached'){
	$result['msg'] ='Campaign Budget Reached';
}else{
        $result['msg']='Denied';
}
echo json_encode($result);


?>