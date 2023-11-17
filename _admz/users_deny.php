<?
ob_start();

$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
require_once '../function.php';

//if($user!='tgves'){ die(); }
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

// AVOID DENYING MAIN USER
if($f[username]=='' || $f[username]=='tgves') { header('location: '.$ref.''); die(); }
if($f[status]=='Banned') { echo "User is already banned."; die(); }

//mysql_query("UPDATE `users` SET `status`='Banned',`money`='0',`pending_money`='0' WHERE `id`='$cid'");
mysql_query("UPDATE `users` SET `status`='Banned'  WHERE `id`='$cid'");


// mysql_query("UPDATE `views` SET `paid`='1' WHERE `publisher`='$cid'");


// mysql_query("UPDATE `views` SET `paid`='1' WHERE `advertiser`='$cid'");

mysql_query("UPDATE `websites` SET `status`='Denied' WHERE `username`='$f[username]'");

mysql_query("UPDATE `campaigns` SET `status`='Denied' WHERE `username`='$f[username]'");


// mysql_query("UPDATE `transactions` SET `status`='Denied' WHERE `username`='$f[username]' AND `status`='Pending'");

// mysql_query("DELETE FROM `views` WHERE `publisher`='$cid'");

// mysql_query("DELETE FROM`views_total` WHERE `publisher`='$cid'");

$emailQueueData=array();
$email_content = getEmailContent('advertiser_suspended');
if($email_content){

	$e_subject = $email_content["e_subject"] ? $email_content["e_subject"] : '';
    $e_content = $email_content["e_content"];
    $e_from = $email_content["e_from"] ? $email_content["e_from"] : '';
    $e_from_name = $email_content["e_from_name"];
    $e_bcc = $email_content["e_bcc"];
    $e_from_name = $email_content["e_from_name"] ? $email_content["e_from_name"] : '';
    $e_reply_to = $email_content["e_reply_to"] ? $email_content["e_reply_to"] : '';


    $e_content = str_replace('{USERNAME}',$f['username'],$e_content);
    $e_content = str_replace('{PLATFORM_NAME}','Mydsp',$e_content);
    $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$f['id'],$e_content);
    // $e_content = str_replace('{USERNAME}',$username,$e_content);
    // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

	$emailQueueData['eq_username'] = $f['username'];
	$emailQueueData['eq_slug'] = 'advertiser_suspended';
	$emailQueueData['eq_subject'] = $e_subject;
	$emailQueueData['eq_content'] = $e_content;
	$emailQueueData['eq_to_email'] = $f['email'];
	$emailQueueData['eq_from_email'] = $e_from;
	$emailQueueData['eq_from_name'] = $e_from_name;
	$emailQueueData['eq_bcc_email'] = $e_bcc;
	$emailQueueData['eq_reply_to_email'] = $e_reply_to;
	addDataToEailQueue($emailQueueData);

	// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END

}

echo "User has been banned.";

?>

<!-- <script type="text/javascript">
  window.location.href='https://mydsp.yeesshh.com/_admz/users.php';
</script> -->

