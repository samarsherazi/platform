<?
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../function.php';
require_once __DIR__ . '/../app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

if($user_details['usertype']!='admin'){header('location: /logout.php');}

	$ref = $_SERVER['HTTP_REFERER'];

	$cid = (int)$_REQUEST['id'];
	$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid'"));
	
	if($f[title]=='') 
		{ 

			header('location: '.$ref.''); 
			die(); 

		}

	$u = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]'"));
	$time = time();

	$ds = mysql_query("UPDATE `campaigns` SET `status`='Paused', `synched` = '0' , `previous_status` = '$f[status]' WHERE `id`='$cid'");

    $query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_PAUSED . " where `id`='$cid' and `status`='Paused' and status_adv != " . _CAMPAIGN_STATUS_PAUSED;
    mysql_query($query);

	$email_content_low_balance = getEmailContent('campaign_paused_declined');

	$emailQueueData=array();
	$seprate_content_balance_exceeded = $email_content_low_balance;
	if($seprate_content_balance_exceeded){

		$e_subject = $seprate_content_balance_exceeded["e_subject"] ? $seprate_content_balance_exceeded["e_subject"] : '';
	    $e_content = $seprate_content_balance_exceeded["e_content"];
	    $e_from = $seprate_content_balance_exceeded["e_from"] ? $seprate_content_balance_exceeded["e_from"] : '';
	    $e_from_name = $seprate_content_balance_exceeded["e_from_name"];
	    $e_bcc = $seprate_content_balance_exceeded["e_bcc"];
	    $e_from_name = $seprate_content_balance_exceeded["e_from_name"] ? $seprate_content_balance_exceeded["e_from_name"] : '';
	    $e_reply_to = $seprate_content_balance_exceeded["e_reply_to"] ? $seprate_content_balance_exceeded["e_reply_to"] : '';

        // $e_content = str_replace('{USERNAME}',$username,$e_content);
        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

		$e_content = str_replace('{ADVERTISER_NAME}',$u['username'],$e_content);
        $e_content = str_replace('{PLATFORM}','myDSP',$e_content);
        $e_content = str_replace('{PLATFORM_NAME}','myDSP',$e_content);
        $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$u['id'],$e_content);

		$emailQueueData['eq_username'] = $u['username'];
		$emailQueueData['eq_slug'] = 'campaign_paused_declined';
		$emailQueueData['eq_subject'] = $e_subject;
		$emailQueueData['eq_content'] = $e_content;
		$emailQueueData['eq_to_email'] = $u['email'];
		$emailQueueData['eq_from_email'] = $e_from;
		$emailQueueData['eq_from_name'] = $e_from_name;
		$emailQueueData['eq_bcc_email'] = $e_bcc;
		$emailQueueData['eq_reply_to_email'] = $e_reply_to;
		addDataToEailQueue($emailQueueData);
	}

	mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign Paused','Admin have successfully paused your campaign.','success','$time','1')");

	$REp_ARR['msg'] ='paused';
	echo json_encode($REp_ARR);

?>