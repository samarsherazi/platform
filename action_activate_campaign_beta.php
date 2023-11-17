<?php
ob_start();

require_once 'config_beta_fix.php';

echo "HERE";
exit;

require_once '_admz/helper.php';
if(!(isset($_COOKIE['PuTlogged']))){ die(); }
if($_COOKIE['PuTlogged']==''){ die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { die(); }
if($p[id]=='') { die(); }
// if($_SERVER['REMOTE_ADDR']!=$q[ip]) { die(); }
if($q[status]=='Banned') { die(); }

$ref = $_SERVER['HTTP_REFERER'];
$cid = (int)$_REQUEST['id'];
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='$q[username]' AND `status`='Paused' "));
if($f[title]=='') { header('location: '.$ref.''); die(); }

$gu = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]'"));

if($gu['money'] <= 0 ){ 

	session_start();
	$_SESSION['message'] =  "Sorry, campaign cannot be approved due to that Advertiser does not have any funds.";
	// echo "string";
 	
 
}else{



mysql_query("UPDATE `campaigns` SET `status`='Active', `synched` = '0' WHERE `id`='$cid'");




saveCampaignHistory($user,$cid);

}
header('location: '.$ref.'');

?>