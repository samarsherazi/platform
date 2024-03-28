<?
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

if($user_details['usertype']!='admin'){header('location: /logout.php');}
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
    $query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_ACTIVE . " where `id`='$cid' and `status`='Active' and status_adv != " . _CAMPAIGN_STATUS_ACTIVE;
    mysql_query($query);

    $resp['msg'] ='Campaign_start';
	echo json_encode($resp);
}
else{
	$resp['msg'] ='Campaign_stop';
	echo json_encode($resp);
}




// header('location: '.$ref.'');
?>