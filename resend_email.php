<?

	require_once 'config.php';
	require_once 'function.php';

	$username=$_REQUEST['username'];
	
	if($username=='') { header('location: ../logout.php'); die(); }

	$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$username' "));
	$uv = mysql_fetch_assoc(mysql_query("SELECT * FROM `user_verify` WHERE `user_id`='$f[id]'"));
	// print_r($f);exit;


if($f['id'] && $f['status'] == 'Unverified'){

	$emailQueueData=array();
	$email_content = getEmailContent('advertiser_confirmation');
	
	if($email_content){

		$e_subject = $email_content["e_subject"] ? $email_content["e_subject"] : '';
	    $e_content = $email_content["e_content"];
	    $e_from = $email_content["e_from"] ? $email_content["e_from"] : '';
	    $e_from_name = $email_content["e_from_name"];
	    $e_bcc = $email_content["e_bcc"];
	    $e_from_name = $email_content["e_from_name"] ? $email_content["e_from_name"] : '';
	    $e_reply_to = $email_content["e_reply_to"] ? $email_content["e_reply_to"] : '';

	    $token_url = '<a href= "https://platform.yeesshh.com/account_confirm.php?token='.$uv['token'].'">Confirm Account</a>';

        $e_content = str_replace('{USERNAME}',$username,$e_content);
        $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);


		// $emailQueueData['eq_username'] = $f['username'];
		// $emailQueueData['eq_slug'] = 'advertiser_confirmation';
		// $emailQueueData['eq_subject'] = $e_subject;
		// $emailQueueData['eq_content'] = $e_content;
		// $emailQueueData['eq_to_email'] = $f['email'];
		// $emailQueueData['eq_from_email'] = $e_from;
		// $emailQueueData['eq_from_name'] = $e_from_name;
		// $emailQueueData['eq_bcc_email'] = $e_bcc;
		// $emailQueueData['eq_reply_to_email'] = $e_reply_to;

		// addDataToEailQueue($emailQueueData);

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
	
	}


	// $text = '
	// 		Hey <b>'.$f['username'].'</b>:<br>
	// 		Thank you for registering with Yeesshh.<br>
	// 		To confirm your signup, please click the link below: URL.<br>
	// 		Link <a href= "https://platform.yeesshh.com/account_confirm.php?token='.$uv['token'].'">Confirm Account</a><br>
	// 		<br>
	// 		<br>
	// 		----------------------<br>
	// 		For security reasons, we advise you to delete this email after successfully confirming your account.
	// 		';
	// 		$headers  = 'MIME-Version: 1.0' . "\r\n";
	// 		$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	// 		$headers .= 'From: platform.yeesshh.com<noreply@yeesshh.com>' . "\r\n" .
	// 				    'Reply-To: noreply@yeesshh.com' . "\r\n" .
	// 				    'X-Mailer: PHP/' . phpversion();
	// 		mail($f['email'],'Advertiser Registration',$text,$headers);
	// 		mail("secureweb16@gmail.com",'Advertiser Registration',$text,$headers);

	
}
session_start();
$_SESSION['success'] = '<div class="alert alert-warning"> Hooray, you confirmation email has been sent again. Check your inbox and click on the activation link.</div>';

header('location: login.php');
?>