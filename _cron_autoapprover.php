<?


ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

date_default_timezone_set('America/Los_Angeles');
require_once 'function.php';
require_once '_admz/helper.php';
$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");
$str_error = "";
$ip = get_client_ip();

/*
We are going to fetch all the campaings which are currently PENDING and are eligible to be autoapproved

Conditions:
- status = pending
- money = advertiser has $ on myDSP
- auto_approve = is set to TRUE for this advertiser
- status_after_approval = is set to 1

With that list we will send these users an email about hteir campaing going live now

*/

/*echo "SELECT campaigns.* FROM campaigns where id IN (SELECT campaigns.id FROM `campaigns` right join users on users.username = campaigns.username and users.auto_approve_campaigns = 1   WHERE   users.money >= 0  AND campaigns.`status` = 'PENDING' and (campaigns.`previous_status` = 'New' or campaigns.`previous_status` = 'Paused' or campaigns.`previous_status` = 'PENDING'))";
exit;
*/

///   1   0   NULL

$selectQuery1 = mysql_query(
	"SELECT campaigns.* FROM campaigns 
	where id IN (
		SELECT campaigns.id FROM `campaigns` right join users on campaigns.username = users.username and 
		users.auto_approve_campaigns = 1 and users.status = 'Active'  
		WHERE   users.money > 0  AND campaigns.`status` = 'PENDING' AND campaigns.status_after_approval != 0
		AND (
			campaigns.`previous_status` = 'New' OR campaigns.`previous_status` = 'Paused' OR campaigns.`previous_status` = 'Pending'
		)
	)",$link);
//$selectQuery1 = mysql_query("SELECT campaigns.* FROM campaigns where id IN (SELECT campaigns.id FROM `campaigns` right join users on users.auto_approve_campaigns = 1   WHERE   users.money >= 0  AND campaigns.`status` = 'PENDING' and (campaigns.`previous_status` = 'New' or campaigns.`previous_status` = 'Paused' or campaigns.`previous_status` = 'PENDING')) and campaigns.username not like 'yeess%' and campaigns.username not like '%shh' and campaigns.username not like '%tgves'",$link);
//$selectQuery1 = mysql_query("SELECT campaigns.* FROM campaigns where id IN (SELECT campaigns.id FROM `campaigns` right join users on users.auto_approve_campaigns = 1   WHERE    campaigns.`status` = 'PENDING' and (campaigns.`previous_status` = 'New' or campaigns.`previous_status` = 'Paused' or campaigns.`previous_status` = 'PENDING')) and campaigns.username not like 'yeess%' and campaigns.username not like '%shh' and campaigns.username not like '%tgves'",$link);
if (!$selectQuery1){
    $str_error.= "Error " . mysql_error($link)."\n";
}


$email_content = getEmailContent('campaign_approved');

while ($row1 = mysql_fetch_assoc($selectQuery1)) {	

	$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$row1[username]' LIMIT 1"));
	
	$emailQueueData=array();
		$seprate_content = $email_content;
		if($seprate_content){

			$e_subject = $seprate_content["e_subject"] ? $seprate_content["e_subject"] : '';
		    $e_content = $seprate_content["e_content"];
		    $e_from = $seprate_content["e_from"] ? $seprate_content["e_from"] : '';
		    $e_from_name = $seprate_content["e_from_name"];
		    $e_bcc = $seprate_content["e_bcc"];
		    $e_from_name = $seprate_content["e_from_name"] ? $seprate_content["e_from_name"] : '';
		    $e_reply_to = $seprate_content["e_reply_to"] ? $seprate_content["e_reply_to"] : '';

	        $e_content = str_replace('{CAMPAIGN_NAME}',$row1['title'],$e_content);

	        $e_content = str_replace('{ADVERTISER_NAME}',$row1['username'],$e_content);
	        $e_content = str_replace('{PLATFORM_NAME}','myDSP',$e_content);
	        $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$q['id'],$e_content);
	        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

			$emailQueueData['eq_username'] = $row1['username'];
			$emailQueueData['eq_slug'] = 'campaign_approved';
			$emailQueueData['eq_subject'] = $e_subject;
			$emailQueueData['eq_content'] = $e_content;
			//$emailQueueData['eq_to_email'] = $q['email'];
			$emailQueueData['eq_to_email'] = "fabricio+paused@yeesshh.com";
			$emailQueueData['eq_from_email'] = $e_from;
			$emailQueueData['eq_from_name'] = $e_from_name;
			//$emailQueueData['eq_bcc_email'] = $e_bcc;
			$emailQueueData['eq_bcc_email'] = "prashant@yeesshh.com";
			$emailQueueData['eq_reply_to_email'] = $e_reply_to;
			addDataToEailQueue($emailQueueData);
			
			// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
		
		}
}


//we are autoapproving all campaigns which are currently pending and the advertiser is set to auto_approve_campaigns to TRUE
//since the campaign was never live it is being set tu Paused
// THIS part is IMPORTANT - since the campaign is new (never live before) we set it to PAUSED. NOT direclty live.
$sql = "update campaigns set status = 'Paused' , `last_user_edit`='Cron AA paused', `last_user_ip` = '$ip'  
	where id IN (
		SELECT campaigns.id FROM `campaigns` right join users on campaigns.username = users.username and users.auto_approve_campaigns = 1  
		and users.status = 'Active'  WHERE   users.money > 0  AND campaigns.`status` = 'PENDING' AND campaigns.status_after_approval != 1 and 
		(
			campaigns.`previous_status` = 'New'    OR 
			campaigns.`previous_status` = 'Paused' OR 
			campaigns.`previous_status` = 'Pending'
		)
	)";

if (!$result=mysql_query($sql,$link)){
	$str_error.= "Error autoapproving campaigns: " . mysql_error($link)."\n";
}	

/*
PART 2
//we are autoapproving all campaigns which are currently pending and the advertiser is set to auto_approve_campaigns to TRUE
//since the campaign was previously live it is being set to Live directly once the advertiser has budgets

*/

$selectQuery = mysql_query(
	"SELECT campaigns.* FROM campaigns  
		WHERE id IN (
			SELECT campaigns.id FROM `campaigns` right join users on campaigns.username = users.username and  
			users.auto_approve_campaigns = 1 and 
			users.status = 'Active' 
			WHERE users.money > 0 
			AND campaigns.`status` = 'Pending' 
			AND campaigns.`status_after_approval` != 0 
		    AND (campaigns.`previous_status` IN ('New', 'Paused', 'Pending', 'Active'))
		)",$link);

$email_content = getEmailContent('campaign_approved');

while ($row = mysql_fetch_assoc($selectQuery)) {	



	$emailQueueData=array();
		$seprate_content = $email_content;
		if($seprate_content){

			$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$row[username]' LIMIT 1"));

			$e_subject = $seprate_content["e_subject"] ? $seprate_content["e_subject"] : '';
		    $e_content = $seprate_content["e_content"];
		    $e_from = $seprate_content["e_from"] ? $seprate_content["e_from"] : '';
		    $e_from_name = $seprate_content["e_from_name"];
		    $e_bcc = $seprate_content["e_bcc"];
		    $e_from_name = $seprate_content["e_from_name"] ? $seprate_content["e_from_name"] : '';
		    $e_reply_to = $seprate_content["e_reply_to"] ? $seprate_content["e_reply_to"] : '';

	        $e_content = str_replace('{CAMPAIGN_NAME}',$row['title'],$e_content);
	        $e_content = str_replace('{ADVERTISER_NAME}',$row['username'],$e_content);
	        $e_content = str_replace('{PLATFORM_NAME}','myDSP',$e_content);
	        $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$q['id'],$e_content);
	        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

			$emailQueueData['eq_username'] = $row['username'];
			$emailQueueData['eq_slug'] = 'campaign_approved_cron';
			$emailQueueData['eq_subject'] = $e_subject;
			$emailQueueData['eq_content'] = $e_content;
			//$emailQueueData['eq_to_email'] = $q['email'];
			$emailQueueData['eq_to_email'] = "fabricio+active@yeesshh.com";
			$emailQueueData['eq_from_email'] = $e_from;
			$emailQueueData['eq_from_name'] = $e_from_name;
			//$emailQueueData['eq_bcc_email'] = $e_bcc;
			$emailQueueData['eq_bcc_email'] = "prashant@yeesshh.com";
			$emailQueueData['eq_reply_to_email'] = $e_reply_to;
			addDataToEailQueue($emailQueueData);
			
			// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
		
		}
}

//activating campaigns for users who have budget
$sql = "update campaigns set status = 'Active' , `last_user_edit`='Cron AA active', `last_user_ip` = '$ip'  
	where id IN (
		SELECT campaigns.id FROM `campaigns` right join users on campaigns.username = users.username 
		AND users.auto_approve_campaigns = 1   
		AND users.status = 'Active' 
		WHERE users.money > 0 
		AND campaigns.`status` = 'Pending'
		AND campaigns.`status_after_approval` != 0  
		AND (campaigns.`previous_status` IN ('New', 'Paused', 'Pending'))
	)";

if (!$result=mysql_query($sql,$link)){
	$str_error.= "Error autoapproving campaigns: " . mysql_error($link)."\n";
}

//pausing campaigns for users who do not have budget
$sql = "update campaigns set status = 'Out of funds' , `last_user_edit`='Cron AA oof', `last_user_ip` = '$ip', `advertiser_limit_cross`= 1  
	where id IN (
		SELECT campaigns.id FROM `campaigns` right join users on campaigns.username = users.username 
		AND users.auto_approve_campaigns = 1  
		WHERE users.money <= 0 
		AND campaigns.`status` = 'Pending' 
        AND campaigns.`status_after_approval` != 0 
		AND campaigns.`previous_status` = 'Active')";

if (!$result=mysql_query($sql,$link)){
	$str_error.= "Error autoapproving campaigns: " . mysql_error($link)."\n";
}	




/**/

if($str_error != ""){
	//something did no go right - alerting about it

	$to = "fabricio@yeesshh.com";
	$headers = "From: root@popeyeads.net";

	$subject = "MyDSP Autoapprover Failed ".date("Y-m-d H:i:s");
	$txt = "Mysql Error: $str_error \n  ";

	mail($to,$subject,$txt,$headers);

}
echo 'k';
?>