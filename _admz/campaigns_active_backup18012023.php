<?
require_once 'config.php';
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
$cpm = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id` = $cid " ))['cpm']; 

$gu = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]'"));



if($f[title]=='') 
	{ 

		echo "title not found";
		header('location: '.$ref.''); 
		die(); 
	}




if($gu['money']>0){
	mysql_query("UPDATE `campaigns` SET `status`='Active', `synched` = '0' , `previous_status` = '$f[status]' WHERE `id`='$cid' ");
	$resp['msg'] ='Campaign_start';
	echo json_encode($resp);
}
else{
	$resp['msg'] ='Campaign_stop';
	echo json_encode($resp);
}




// header('location: '.$ref.'');
?>