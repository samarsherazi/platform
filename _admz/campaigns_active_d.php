<?
require_once 'config.php';
require_once 'helper.php';
if(!(isset($_COOKIE['PuTlogged']))){ die(); }
if($_COOKIE['PuTlogged']==''){ die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { die(); }
if($p[id]=='') { die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { die(); }
if($q[status]=='Banned') { die(); }
$ref = $_SERVER['HTTP_REFERER'];

$cid = (int)$_REQUEST['id'];
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' "));
if($f[title]=='') { header('location: '.$ref.''); die(); }

$gu = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]'"));


if($gu['money'] <= 0 ){ 

	session_start();
	$_SESSION['message'] =  "Sorry, campaign cannot be approved due to that Advertiser does not have any funds.";
	// echo "string";
 	
 
}else{

	// // print_r("UPDATE `campaigns` SET `status`='Active', `synched` = '0' , `previous_status` = '$f[status]' WHERE `id`='$cid'");exit;
	// }
	mysql_query("UPDATE `campaigns` SET `status`='Active', `synched` = '0' , `previous_status` = '$f[status]' WHERE `id`='$cid' ");
	saveCampaignHistory($user,$cid);

}

header('location: '.$ref.'');
?>