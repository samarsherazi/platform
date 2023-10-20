<?

 ini_set('display_errors', 1); 
 ini_set('display_startup_errors', 1); 
 error_reporting(E_ALL); 

$ip = $_SERVER['REMOTE_ADDR'];

if(!(isset($_COOKIE['PuTlogged']))){ 
	header('location: ../logout.php'); 
	die(); 
}


if($_COOKIE['PuTlogged']==''){ 
	header('location: ../logout.php'); 
	die(); 
}

$user = base64_decode($_COOKIE['PuTlogged']);


require_once 'config.php';
require_once '../function.php';

$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));

if($q[id]=='') { header('location: ../logout.php'); die(); }


//if($q[username]!='tgves' && $q[username]!='t.bogdan') { header('location: ../logout.php'); die(); }

if($q[usertype]!='admin') { header('location: ../logout.php'); die(); }

if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }

if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }


if($q[status]=='Banned') { header('location: ../logout.php'); die(); }

$stdate = date("Ymd");
$ref = $_SERVER['HTTP_REFERER'];


$cid = (int)$_REQUEST['id'];
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `id`='$cid'"));
$uv = mysql_fetch_assoc(mysql_query("SELECT * FROM `user_verify` WHERE `user_id`='$cid'"));

if($f[username]=='') { header('location: '.$ref.''); die(); }

// if($f[status]=='Verified') { echo "User is already verified."; die(); }
if($f[status]=='Verified') { echo "Useralreadyverified";  }

if( ($f['id'] && $f['status'] == 'Unverified') || ($f['id'] && $f['online'] == '0') ){

	$emailQueueData=array();
	$email_content = getEmailContent('advertiser_confirmation');

	// print_r($email_content);

	if($email_content){

		$e_subject = $email_content["e_subject"] ? $email_content["e_subject"] : '';
	    $e_content = $email_content["e_content"];
	    $e_from = $email_content["e_from"] ? $email_content["e_from"] : '';
	    $e_from_name = $email_content["e_from_name"];
	    $e_bcc = $email_content["e_bcc"];
	    $e_from_name = $email_content["e_from_name"] ? $email_content["e_from_name"] : '';
	    $e_reply_to = $email_content["e_reply_to"] ? $email_content["e_reply_to"] : '';

	    $token_url = '<a href= "https://platform.yeesshh.com/account_confirm.php?token='.$uv['token'].'">Confirm Account</a>';
	    $token = 'https://platform.yeesshh.com/account_confirm.php?token='.$uv['token'].'';
		

        $e_content = str_replace('{USERNAME}',$f['username'],$e_content);
        $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);
        $e_content = preg_replace('#{TOKEN}#is',$token,$e_content);


		$emailQueueData=array();

		$emailQueueData['eq_username'] = $f['username'];
		$emailQueueData['eq_slug'] = 'advertiser_confirmation';
		$emailQueueData['eq_subject'] = $e_subject;
		$emailQueueData['eq_content'] = $e_content;
		$emailQueueData['eq_to_email'] = $f['email'];
		$emailQueueData['eq_from_email'] = $e_from;
		$emailQueueData['eq_from_name'] = $e_from_name;
		$emailQueueData['eq_bcc_email'] = $e_bcc;
		$emailQueueData['eq_reply_to_email'] = $e_reply_to;

		addDataToEailQueue($emailQueueData);

		print_r($emailQueueData);
		echo "Emailsent";
		
	}


}

// header('location: '.$ref.'?msg=successfully');


?>