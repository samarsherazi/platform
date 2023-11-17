<?

error_reporting(0);

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

date_default_timezone_set('America/Los_Angeles');

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");
/**/


require_once 'function.php';


$sql = mysql_query("SELECT `users`.id,`users`.username,`users`.online,`email`,(`money` + SUM(IFNULL(budget, 0))) AS total, count(campaigns.id) as num_campaigns FROM `users` LEFT JOIN campaigns ON campaigns.username= users.username JOIN transactions ON transactions.username= users.username AND transactions.type = 'Credit' AND transactions.status = 'APPROVED' WHERE `money`< 50  GROUP BY username HAVING total <=50 and num_campaigns > 0");
// $sql = mysql_query("SELECT sum(`money`) FROM `campaigns` WHERE `money`< 50 ");
 $timeToCheck7days = strtotime('-7 days');

$email_content_low_balance = getEmailContent('balance_low');
$email_content_balance_exceeded = getEmailContent('balance_exceeded');
$i = 0;
while ($row = mysql_fetch_assoc($sql)) {
	// echo $i++;
	 // print_r($row);
	// if(@$row['id'] == 11272){
		if($row['total'] <= 0){


			// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : START


			if(!checkEmailInLast72($row['username'],'balance_exceeded') && $row['online'] >= $timeToCheck7days ){
				$emailQueueData=array();
				$seprate_content_balance_exceeded = $email_content_balance_exceeded;
				if($seprate_content_balance_exceeded){

					$e_subject = $seprate_content_balance_exceeded["e_subject"] ? $seprate_content_balance_exceeded["e_subject"] : '';
				    $e_content = $seprate_content_balance_exceeded["e_content"];
				    $e_from = $seprate_content_balance_exceeded["e_from"] ? $seprate_content_balance_exceeded["e_from"] : '';
				    $e_from_name = $seprate_content_balance_exceeded["e_from_name"];
				    $e_bcc = $seprate_content_balance_exceeded["e_bcc"];
				    $e_from_name = $seprate_content_balance_exceeded["e_from_name"] ? $seprate_content_balance_exceeded["e_from_name"] : '';
				    $e_reply_to = $seprate_content_balance_exceeded["e_reply_to"] ? $seprate_content_balance_exceeded["e_reply_to"] : '';

			        $e_content = str_replace('{PLATFORM}','myDSP',$e_content);
			        $e_content = str_replace('{USERNAME}',$row['username'],$e_content);
			        $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$row['id'],$e_content);
			        $e_content = str_replace('{PLATFORM_NAME}','myDSP',$e_content);
			        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

					$emailQueueData['eq_username'] = $row['username'];
					$emailQueueData['eq_slug'] = 'balance_exceeded';
					$emailQueueData['eq_subject'] = $e_subject;
					$emailQueueData['eq_content'] = $e_content;
					$emailQueueData['eq_to_email'] = $row['email'];
					$emailQueueData['eq_from_email'] = $e_from;
					$emailQueueData['eq_from_name'] = $e_from_name;
					$emailQueueData['eq_bcc_email'] = $e_bcc;
					$emailQueueData['eq_reply_to_email'] = $e_reply_to;
					addDataToEailQueue($emailQueueData);

					// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
				
				}
			}


			


			$check = checkCreateUpdateBalanceHubspot($row['id'],'exceeded');

		}else{

			if(!checkEmailInLast72($row['username'],'balance_low') && $row['online'] >= $timeToCheck7days){
				// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : START
				$emailQueueData=array();
				$seprate_content_low_balance = $email_content_low_balance;
				if($seprate_content_low_balance){

					$e_subject = $seprate_content_low_balance["e_subject"] ? $seprate_content_low_balance["e_subject"] : '';
				    $e_content = $seprate_content_low_balance["e_content"];
				    $e_from = $seprate_content_low_balance["e_from"] ? $seprate_content_low_balance["e_from"] : '';
				    $e_from_name = $seprate_content_low_balance["e_from_name"];
				    $e_bcc = $seprate_content_low_balance["e_bcc"];
				    $e_from_name = $seprate_content_low_balance["e_from_name"] ? $seprate_content_low_balance["e_from_name"] : '';
				    $e_reply_to = $seprate_content_low_balance["e_reply_to"] ? $seprate_content_low_balance["e_reply_to"] : '';
				    
				    $e_content = str_replace('{PLATFORM}','myDSP',$e_content);
			        $e_content = str_replace('{USERNAME}',$row['username'],$e_content);
			        $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$row['id'],$e_content);
			        $e_content = str_replace('{PLATFORM_NAME}','myDSP',$e_content);
			        // $e_content = str_replace('{USERNAME}',$username,$e_content);
			        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

					$emailQueueData['eq_username'] = $row['username'];
					$emailQueueData['eq_slug'] = 'balance_low';
					$emailQueueData['eq_subject'] = $e_subject;
					$emailQueueData['eq_content'] = $e_content;
					$emailQueueData['eq_to_email'] = $row['email'];
					$emailQueueData['eq_from_email'] = $e_from;
					$emailQueueData['eq_from_name'] = $e_from_name;
					$emailQueueData['eq_bcc_email'] = $e_bcc;
					$emailQueueData['eq_reply_to_email'] = $e_reply_to;
					addDataToEailQueue($emailQueueData);

					// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
				
				}
			}

			$check = checkCreateUpdateBalanceHubspot($row['id'],'low');
		}
	// } 	
}
exit;
/**/
// $stdate_raw = date("Ymd", strtotime( '-3 days' ));
// $stdate = date("Ymd", strtotime( '-365 days' ));
// $stdate_total = date("Ymd", strtotime( '-740 days' )); //365 * 2 + 10 (10 day buffer in case we need to revert to old data)
// /**/
// mysql_query("DELETE FROM `views` WHERE `date`<'$stdate_raw'");
// mysql_query("DELETE FROM `views_check` WHERE id NOT IN ( SELECT id FROM ( SELECT id FROM `views_check` ORDER BY id DESC LIMIT 4000000 ) foo )") or die('error delete');

// /**/
// mysql_query("DELETE FROM `views_advertiser` WHERE `date`<'$stdate' limit 3000000");
// mysql_query("DELETE FROM `views_total_adn` WHERE `date`<'$stdate_total' limit 3000000");

?>
