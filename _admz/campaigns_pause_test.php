<?

	require_once 'config.php';
	require_once '../function.php';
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

	//$cid = (int)$_REQUEST['id'];
	$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid'"));
	if($f[title]=='') 
		{ 
			header('location: '.$ref.''); 
			die(); 
		}
	$u = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]'"));
	$time = time();
	$ds = mysql_query("UPDATE `campaigns` SET `status`='Paused', `synched` = '0' , `previous_status` = '$f[status]' WHERE `id`='$cid'");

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

        $e_content = str_replace('{ADVERTISER_NAME}',$u['username'],$e_content);
        $e_content = str_replace('{PLATFORM}','myDSP',$e_content);
        $e_content = str_replace('{PLATFORM_NAME}','myDSP',$e_content);
        $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$u['id'],$e_content);
        
        //myDSP / ERK or MyYeesshh
		$emailQueueData['eq_username'] = $u['username'];
		$emailQueueData['eq_slug'] = 'campaign_paused_declined';
		$emailQueueData['eq_subject'] = $e_subject;
		$emailQueueData['eq_content'] = $e_content;
		$emailQueueData['eq_to_email'] = $u['email'];
		//$emailQueueData['eq_to_email'] = 'swt.test2018@gmail.com';
		$emailQueueData['eq_from_email'] = $e_from;
		$emailQueueData['eq_from_name'] = $e_from_name;
		$emailQueueData['eq_bcc_email'] = $e_bcc;
		$emailQueueData['eq_reply_to_email'] = $e_reply_to;
		addDataToEailQueue($emailQueueData);
	}
	mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign Paused','Admin have successfully paused your campaign.','success','$time','1')");
	// header('location: '.$ref.'');
	$REp_ARR['msg'] ='paused';
	echo json_encode($REp_ARR);

?>