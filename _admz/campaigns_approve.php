<?


ob_start();
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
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

// echo $cid;

// echo '<pre>';

$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid'"));
// if($f[title]=='') { header('location: '.$ref.''); die(); }

// print_r($f);

$gu = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]'"));

// print_r($gu['money']);


// if($gu['money'] <= 0 ){ 
if($gu['money']<=0){

	$resp['msg'] ='Campaign_not_appoved';
}else{
		// echo "2";
		// }
		//mysql_query("UPDATE `campaigns` SET 	, `synched` = '0' WHERE `id`='$cid'");
		//we are now setting a campaign to Paused when it gets approved
		mysql_query("UPDATE `campaigns` SET `status`='Paused', `synched` = '0', `last_user_approved` = '$user' WHERE `id`='$cid'");

        defined('_CAMPAIGN_STATUS_ACTIVE') or define('_CAMPAIGN_STATUS_ACTIVE', 1);
        defined('_CAMPAIGN_STATUS_PAUSED') or define('_CAMPAIGN_STATUS_PAUSED', 2);
        defined('_CAMPAIGN_STATUS_PENDING') or define('_CAMPAIGN_STATUS_PENDING', 3);
        defined('_CAMPAIGN_STATUS_DENIED') or define('_CAMPAIGN_STATUS_DENIED', 4);

        $query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_PAUSED . " where id = {$cid} and `status`='Paused' and status_adv != " . _CAMPAIGN_STATUS_PAUSED;
        mysql_query($query);

		$_SESSION['message'] =  "This is working I think";

		$email_content = getEmailContent('campaign_approved');

		$emailQueueData=array();
		$seprate_content = $email_content;
		if($seprate_content && $f['status'] != 'Paused'){

			$e_subject = $seprate_content["e_subject"] ? $seprate_content["e_subject"] : '';
			$e_content = $seprate_content["e_content"];
			$e_from = $seprate_content["e_from"] ? $seprate_content["e_from"] : '';
			$e_from_name = $seprate_content["e_from_name"];
			$e_bcc = $seprate_content["e_bcc"];
			$e_from_name = $seprate_content["e_from_name"] ? $seprate_content["e_from_name"] : '';
			$e_reply_to = $seprate_content["e_reply_to"] ? $seprate_content["e_reply_to"] : '';

			$e_content = str_replace('{CAMPAIGN_NAME}',$f['title'],$e_content);
			$e_content = str_replace('{ADVERTISER_NAME}',$gu['username'],$e_content);
			$e_content = str_replace('{PLATFORM_NAME}','myDsp',$e_content);
			$e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$gu['id'],$e_content);
			// $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

			$emailQueueData['eq_username'] = $gu['username'];
			$emailQueueData['eq_slug'] = 'campaign_approved_admin';
			$emailQueueData['eq_subject'] = $e_subject;
			$emailQueueData['eq_content'] = $e_content;
			$emailQueueData['eq_to_email'] = $gu['email'];
			$emailQueueData['eq_from_email'] = $e_from;
			$emailQueueData['eq_from_name'] = $e_from_name;
			$emailQueueData['eq_bcc_email'] = $e_bcc;
			$emailQueueData['eq_reply_to_email'] = $e_reply_to;
			addDataToEailQueue($emailQueueData);
			
			// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END

		}    

		$time = time();
		mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$f[username]','Campaign status','Your campaign: <b>".$f[title]."</b> has been approved.','success','$time','1')");
		$resp['msg'] ='Campaign_appoved';
	}


	echo json_encode($resp);

?>