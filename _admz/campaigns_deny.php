<?

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once '../function.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'helper.php';


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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



$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid'"));

if($f[title]=='') { header('location: '.$ref.''); die(); }

$gu = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]'"));

mysql_query("UPDATE `campaigns` SET `status`='Denied' , `synched` = '0', `last_user_denied` = '$user' WHERE `id`='$cid'");

defined('_CAMPAIGN_STATUS_ACTIVE') or define('_CAMPAIGN_STATUS_ACTIVE', 1);
defined('_CAMPAIGN_STATUS_PAUSED') or define('_CAMPAIGN_STATUS_PAUSED', 2);
defined('_CAMPAIGN_STATUS_PENDING') or define('_CAMPAIGN_STATUS_PENDING', 3);
defined('_CAMPAIGN_STATUS_DENIED') or define('_CAMPAIGN_STATUS_DENIED', 4);

$query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_DENIED . " where `id`='$cid' and `status`='Denied' and status_adv != " . _CAMPAIGN_STATUS_DENIED;
mysql_query($query);

saveCampaignHistory($user,$cid);
$time = time();
mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$f[username]','Campaign status','Your campaign: <b>".$f[title]."</b> has been denied.','warning','$time','1')");


	$email_content_low_balance = getEmailContent('campaign_paused_declined');

	$emailQueueData=array();
	$seprate_content_balance_exceeded = $email_content_low_balance;
	if($seprate_content_balance_exceeded && $f['status'] != 'Denied'){

		$e_subject = $seprate_content_balance_exceeded["e_subject"] ? $seprate_content_balance_exceeded["e_subject"] : '';
	    $e_content = $seprate_content_balance_exceeded["e_content"];
	    $e_from = $seprate_content_balance_exceeded["e_from"] ? $seprate_content_balance_exceeded["e_from"] : '';
	    $e_from_name = $seprate_content_balance_exceeded["e_from_name"];
	    $e_bcc = $seprate_content_balance_exceeded["e_bcc"];
	    $e_from_name = $seprate_content_balance_exceeded["e_from_name"] ? $seprate_content_balance_exceeded["e_from_name"] : '';
	    $e_reply_to = $seprate_content_balance_exceeded["e_reply_to"] ? $seprate_content_balance_exceeded["e_reply_to"] : '';

        // $e_content = str_replace('{USERNAME}',$username,$e_content);
        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

		$e_content = str_replace('{ADVERTISER_NAME}',$gu['username'],$e_content);
        $e_content = str_replace('{PLATFORM}','myDSP',$e_content);
        $e_content = str_replace('{PLATFORM_NAME}','myDSP',$e_content);
        $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$gu['id'],$e_content);

		$emailQueueData['eq_username'] = $gu['username'];
		$emailQueueData['eq_slug'] = 'campaign_paused_declined';
		$emailQueueData['eq_subject'] = $e_subject;
		$emailQueueData['eq_content'] = $e_content;
		$emailQueueData['eq_to_email'] = $gu['email'];
		$emailQueueData['eq_from_email'] = $e_from;
		$emailQueueData['eq_from_name'] = $e_from_name;
		$emailQueueData['eq_bcc_email'] = $e_bcc;
		$emailQueueData['eq_reply_to_email'] = $e_reply_to;
		addDataToEailQueue($emailQueueData);
	}



// $text = '
// Your campaign : <b>'.$f[title].'</b> has been denied.
// <br>
// <br>
// ----------------------<br>
// This is an automated email.<br>
// Please do not reply.
// ';

// $headers  = 'MIME-Version: 1.0' . "\r\n";
// $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
// $headers .= 'From: myDSP<no-reply@yeesshh.com>' . "\r\n" .
// 		    'Reply-To: no-reply@yeesshh.com' . "\r\n" .
// 		    'X-Mailer: PHP/' . phpversion();
// mail($gu[email],'mydsp.yeesshh.com Campaign Status',$text,$headers);

$REp_ARR['msg'] ='deny';
echo json_encode($REp_ARR);

// header('location: '.$ref.'');
?>