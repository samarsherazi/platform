<?

	// CRON JOB TO ADD EMAILS QUEUES ON BEFALF OF ADVERTISERS THAT DON"T HAVE TOPUP YET, RUNS EVERY MINTUTE

	ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);
	date_default_timezone_set('America/Los_Angeles');

	require_once 'function.php';

	$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

	mysql_connect("$ho", "$ur", "$ps") or die('Can not connect.'); 
	mysql_select_db("$db_name")or die("cannot select DB");


	// $id = 11473;

	$yeesshhToken = creatToken();
	$eureekkaaToken = creatTokenEurreekka();


	//$hour48 = date('Y-m-d',strtotime('-2 days'));
	//$day7 = date('Y-m-d',strtotime('-7 days'));
	//$day17 = date('Y-m-d',strtotime('-17 days'));
	//$month = date('Y-m-d',strtotime('-30 days'));


	$hour48 = date('Y-m-d',strtotime('-1 days'));
	$day7 = date('Y-m-d',strtotime('-36 hour'));
	$day17 = date('Y-m-d',strtotime('-3 days'));
	$month = date('Y-m-d',strtotime('-7 days'));




	$sql48Hours = mysql_query("SELECT `users`.id,`users`.username,`email` , `reg_date`  FROM users LEFT JOIN transactions ON transactions.user_id = users.id   LEFT JOIN log_emails_sent ON log_emails_sent.username = users.username AND log_emails_sent.event = 'new_advertiser_no_topup_48_hrs'  WHERE  log_emails_sent.id IS NULL AND transactions.id IS NULL AND users.reg_date = '".$hour48."' AND users.status = 'Active' ORDER BY users.reg_date DESC");

	// print_r("SELECT `users`.id,`users`.username,`email` , `reg_date`  FROM users LEFT JOIN transactions ON transactions.user_id = users.id   LEFT JOIN log_emails_sent ON log_emails_sent.username = users.username AND log_emails_sent.event = 'new_advertiser_no_topup_48_hrs'  WHERE  log_emails_sent.id IS NULL AND transactions.id IS NULL AND users.reg_date = '".$hour48."' AND users.status = 'Active' ORDER BY users.reg_date DESC");exit;

	$sql7Days = mysql_query("SELECT `users`.id,`users`.username,`email` , `reg_date`  FROM users LEFT JOIN transactions ON transactions.user_id = users.id LEFT JOIN log_emails_sent ON log_emails_sent.username = users.username AND log_emails_sent.event = 'new_advertiser_no_topup_7_days'   WHERE  log_emails_sent.id IS NULL AND transactions.id IS NULL AND users.reg_date = '".$day7."' AND users.status = 'Active' ORDER BY users.reg_date DESC");

echo "SELECT `users`.id,`users`.username,`email` , `reg_date`  FROM users LEFT JOIN transactions ON transactions.user_id = users.id LEFT JOIN log_emails_sent ON log_emails_sent.username = users.username AND log_emails_sent.event = 'new_advertiser_no_topup_7_days'   WHERE  log_emails_sent.id IS NULL AND transactions.id IS NULL AND users.reg_date = '".$day7."' AND users.status = 'Active' ORDER BY users.reg_date DESC";

	$sql17Days = mysql_query("SELECT `users`.id,`users`.username,`email` , `reg_date`  FROM users LEFT JOIN transactions ON transactions.user_id = users.id LEFT JOIN log_emails_sent ON log_emails_sent.username = users.username AND log_emails_sent.event = 'new_advertiser_no_topup_17_days'   WHERE  log_emails_sent.id IS NULL AND transactions.id IS NULL AND users.reg_date = '".$day17."'AND users.status = 'Active' ORDER BY users.reg_date DESC");


	$sql1Month = mysql_query("SELECT `users`.id,`users`.username,`email` , `reg_date`  FROM users LEFT JOIN transactions ON transactions.user_id = users.id LEFT JOIN log_emails_sent ON log_emails_sent.username = users.username AND log_emails_sent.event = 'new_advertiser_no_topup_30_days'    WHERE  log_emails_sent.id IS NULL AND transactions.id IS NULL AND users.reg_date = '".$month."' AND users.status = 'Active' ORDER BY users.reg_date DESC");
	// $sql = mysql_query("SELECT sum(`money`) FROM `campaigns` WHERE `money`< 50 ");

	// print_r("SELECT `users`.id,`users`.username,`email` , `reg_date`  FROM users LEFT JOIN transactions ON transactions.user_id = users.id LEFT JOIN email_queue ON email_queue.eq_username = users.username AND email_queue.eq_slug = 'new_advertiser_no_topup_30_days'    WHERE  email_queue.id IS NULL AND transactions.id IS NULL AND users.reg_date = '".$month."' AND users.status = 'Active' ORDER BY users.reg_date DESC");exit;

	$new_advertiser_no_topup_48_hrs = getEmailContent('new_advertiser_no_topup_48_hrs');
	$new_advertiser_no_topup_7_days = getEmailContent('new_advertiser_no_topup_7_days');
	$new_advertiser_no_topup_17_days = getEmailContent('new_advertiser_no_topup_17_days');
	$new_advertiser_no_topup_30_days = getEmailContent('new_advertiser_no_topup_30_days');
	// $email_content_balance_exceeded = getEmailContent('balance_exceeded');
	$i = 0;

	// 48 HOURS
	while ($row = mysql_fetch_assoc($sql48Hours)) {	

		if(!checkTransactionsOnADK($row['id'],$yeesshhToken,$eureekkaaToken)){	


			$emailQueueData=array();
			$seprate_content_new_advertiser_no_topup_48_hrs = $new_advertiser_no_topup_48_hrs;
			if($seprate_content_new_advertiser_no_topup_48_hrs){

				$e_subject = $seprate_content_new_advertiser_no_topup_48_hrs["e_subject"] ? $seprate_content_new_advertiser_no_topup_48_hrs["e_subject"] : '';
			    $e_content = $seprate_content_new_advertiser_no_topup_48_hrs["e_content"];
			    $e_from = $seprate_content_new_advertiser_no_topup_48_hrs["e_from"] ? $seprate_content_new_advertiser_no_topup_48_hrs["e_from"] : '';
			    $e_from_name = $seprate_content_new_advertiser_no_topup_48_hrs["e_from_name"];
			    $e_bcc = $seprate_content_new_advertiser_no_topup_48_hrs["e_bcc"];
			    $e_cc = $seprate_content_new_advertiser_no_topup_48_hrs["e_cc"];
			    $e_from_name = $seprate_content_new_advertiser_no_topup_48_hrs["e_from_name"] ? $seprate_content_new_advertiser_no_topup_48_hrs["e_from_name"] : '';
			    $e_reply_to = $seprate_content_new_advertiser_no_topup_48_hrs["e_reply_to"] ? $seprate_content_new_advertiser_no_topup_48_hrs["e_reply_to"] : '';

		        $e_content = str_replace('{ADVERTISER_NAME}',$row['username'],$e_content);
		        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

				$emailQueueData['eq_username'] = $row['username'];
				$emailQueueData['eq_slug'] = 'new_advertiser_no_topup_48_hrs';
				$emailQueueData['eq_subject'] = $e_subject;
				$emailQueueData['eq_content'] = $e_content;
				$emailQueueData['eq_to_email'] = $row['email'];
				 // $emailQueueData['eq_to_email'] = 'bruno@yeesshh.com';
				$emailQueueData['eq_from_email'] = $e_from;
				$emailQueueData['eq_from_name'] = $e_from_name;
				$emailQueueData['eq_bcc_email'] = $e_bcc;
				$emailQueueData['eq_cc_email'] = $e_cc;
				$emailQueueData['eq_reply_to_email'] = $e_reply_to;

				addDataToEailQueue($emailQueueData);
		
				
				// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
			
			}
		}//CHECK ADK TRANSACTIONS

	}
    
	// 7 DAYS
	while ($row = mysql_fetch_assoc($sql7Days)) {	

		if(!checkTransactionsOnADK($row['id'],$yeesshhToken,$eureekkaaToken)){	
			$emailQueueData=array();
			$seprate_content_new_advertiser_no_topup_7_days = $new_advertiser_no_topup_7_days;
			if($seprate_content_new_advertiser_no_topup_7_days){

				$e_subject = $seprate_content_new_advertiser_no_topup_7_days["e_subject"] ? $seprate_content_new_advertiser_no_topup_7_days["e_subject"] : '';
			    $e_content = $seprate_content_new_advertiser_no_topup_7_days["e_content"];
			    $e_from = $seprate_content_new_advertiser_no_topup_7_days["e_from"] ? $seprate_content_new_advertiser_no_topup_7_days["e_from"] : '';
			    $e_from_name = $seprate_content_new_advertiser_no_topup_7_days["e_from_name"];
			    $e_bcc = $seprate_content_new_advertiser_no_topup_7_days["e_bcc"];
			    $e_from_name = $seprate_content_new_advertiser_no_topup_7_days["e_from_name"] ? $seprate_content_new_advertiser_no_topup_7_days["e_from_name"] : '';
			    $e_reply_to = $seprate_content_new_advertiser_no_topup_7_days["e_reply_to"] ? $seprate_content_new_advertiser_no_topup_7_days["e_reply_to"] : '';

		        $e_content = str_replace('{ADVERTISER_NAME}',$row['username'],$e_content);
		        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

				$emailQueueData['eq_username'] = $row['username'];
				$emailQueueData['eq_slug'] = 'new_advertiser_no_topup_7_days';
				$emailQueueData['eq_subject'] = $e_subject;
				$emailQueueData['eq_content'] = $e_content;
				$emailQueueData['eq_to_email'] = $row['email'];
			    // $emailQueueData['eq_to_email'] = 'bruno@yeesshh.com';
				$emailQueueData['eq_from_email'] = $e_from;
				$emailQueueData['eq_from_name'] = $e_from_name;
				$emailQueueData['eq_bcc_email'] = $e_bcc;
				$emailQueueData['eq_reply_to_email'] = $e_reply_to;
				addDataToEailQueue($emailQueueData);
							// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
				
			}
		}
	}
	// 17 DAYS
	while ($row = mysql_fetch_assoc($sql17Days)) {
	

		if(!checkTransactionsOnADK($row['id'],$yeesshhToken,$eureekkaaToken)){	
			$emailQueueData=array();
			$seprate_content_new_advertiser_no_topup_17_days = $new_advertiser_no_topup_17_days;
			if($seprate_content_new_advertiser_no_topup_17_days){
				$e_subject = $seprate_content_new_advertiser_no_topup_17_days["e_subject"] ? $seprate_content_new_advertiser_no_topup_17_days["e_subject"] : '';
			    $e_content = $seprate_content_new_advertiser_no_topup_17_days["e_content"];
			    $e_from = $seprate_content_new_advertiser_no_topup_17_days["e_from"] ? $seprate_content_new_advertiser_no_topup_17_days["e_from"] : '';
			    $e_from_name = $seprate_content_new_advertiser_no_topup_17_days["e_from_name"];
			    $e_bcc = $seprate_content_new_advertiser_no_topup_17_days["e_bcc"];
			    $e_from_name = $seprate_content_new_advertiser_no_topup_17_days["e_from_name"] ? $seprate_content_new_advertiser_no_topup_17_days["e_from_name"] : '';
			    $e_reply_to = $seprate_content_new_advertiser_no_topup_17_days["e_reply_to"] ? $seprate_content_new_advertiser_no_topup_17_days["e_reply_to"] : '';

		        $e_content = str_replace('{ADVERTISER_NAME}',$row['username'],$e_content);
		        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

				$emailQueueData['eq_username'] = $row['username'];
				$emailQueueData['eq_slug'] = 'new_advertiser_no_topup_17_days';
				$emailQueueData['eq_subject'] = $e_subject;
				$emailQueueData['eq_content'] = $e_content;
				$emailQueueData['eq_to_email'] = $row['email'];
				 // $emailQueueData['eq_to_email'] = 'bruno@yeesshh.com';
				
				$emailQueueData['eq_from_email'] = $e_from;
				$emailQueueData['eq_from_name'] = $e_from_name;
				$emailQueueData['eq_bcc_email'] = $e_bcc;
				$emailQueueData['eq_reply_to_email'] = $e_reply_to;
              /*  echo "HERE";
				echo"<pre>";
				print_r($emailQueueData);*/
				addDataToEailQueue($emailQueueData);
				
			
				// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
			
			}
		}
	}
	
	// 1 MONTH
	while ($row = mysql_fetch_assoc($sql1Month)) {	
		if(!checkTransactionsOnADK($row['id'],$yeesshhToken,$eureekkaaToken)){	
			$emailQueueData=array();
			$seprate_content_new_advertiser_no_topup_30_days = $new_advertiser_no_topup_30_days;
			if($seprate_content_new_advertiser_no_topup_30_days){

				$e_subject = $seprate_content_new_advertiser_no_topup_30_days["e_subject"] ? $seprate_content_new_advertiser_no_topup_30_days["e_subject"] : '';
			    $e_content = $seprate_content_new_advertiser_no_topup_30_days["e_content"];
			    $e_from = $seprate_content_new_advertiser_no_topup_30_days["e_from"] ? $seprate_content_new_advertiser_no_topup_30_days["e_from"] : '';
			    $e_from_name = $seprate_content_new_advertiser_no_topup_30_days["e_from_name"];
			    $e_bcc = $seprate_content_new_advertiser_no_topup_30_days["e_bcc"];
			    $e_from_name = $seprate_content_new_advertiser_no_topup_30_days["e_from_name"] ? $seprate_content_new_advertiser_no_topup_30_days["e_from_name"] : '';
			    $e_reply_to = $seprate_content_new_advertiser_no_topup_30_days["e_reply_to"] ? $seprate_content_new_advertiser_no_topup_30_days["e_reply_to"] : '';

		        $e_content = str_replace('{ADVERTISER_NAME}',$row['username'],$e_content);
		        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

				$emailQueueData['eq_username'] = $row['username'];
				$emailQueueData['eq_slug'] = 'new_advertiser_no_topup_30_days';
				$emailQueueData['eq_subject'] = $e_subject;
				$emailQueueData['eq_content'] = $e_content;
				$emailQueueData['eq_to_email'] = $row['email'];
				// $emailQueueData['eq_to_email'] = 'bruno@yeesshh.com';
				$emailQueueData['eq_from_email'] = $e_from;
				$emailQueueData['eq_from_name'] = $e_from_name;
				$emailQueueData['eq_bcc_email'] = $e_bcc;
				$emailQueueData['eq_reply_to_email'] = $e_reply_to;
				addDataToEailQueue($emailQueueData);
		
				
				// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
			
			}
		}
	}

	echo "K";

?>
