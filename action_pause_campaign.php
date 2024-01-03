<?php 
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ die(); }
if($_COOKIE['PuTlogged']==''){ die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { die(); }
if($p[id]=='') { die(); }
//if($_SERVER['REMOTE_ADDR']!=$q[ip]) { die(); }
if($q[status]=='Banned') { die(); }
$ref = $_SERVER['HTTP_REFERER'];

$cid = (int)$_POST['id'];
// echo '<pre>'; print_r($cid);die;

// echo "SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='$q[username]' AND `status`='Active'";die;

$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='$q[username]' AND `status`='Active'"));


$time = time();

mysql_query("UPDATE `campaigns` SET `status`='Paused', `synched` = '0', `previous_status` = '$f[status]' WHERE `id`='$cid'");

mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign Paused','You have successfully paused your campaign.','success','$time','1')");

if($ref){
	// header('location: '.$ref.'?msg=paused');
	$REp_ARR['msg'] ='paused';
}
else {
	// header('location: account_advertiser_campaigns_testhari.php?msg=paused');
	$REp_ARR['msg'] ='paused';
}
echo json_encode($REp_ARR);

?>