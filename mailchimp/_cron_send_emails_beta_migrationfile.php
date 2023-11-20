<?php
	require_once 'vendor/autoload_migrationfile.php';
	/*require_once '../function.php';*/

	// ini_set('display_errors', 1);
	// ini_set('display_startup_errors', 1);
	// error_reporting(E_ALL);

	  $fp =  fopen('../logs/mailchimp_tracking_sent_all.log', 'a');
      fwrite($fp, PHP_EOL ."______________________".date('Y-m-d H:i:s')."_____________________________".PHP_EOL );
      fwrite($fp, "____TEST___".PHP_EOL ); 
      fclose($fp);		

	date_default_timezone_set('America/Los_Angeles');

	function connection_db(){
		$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
		$con = mysqli_connect("$ho", "$ur", "$ps", "$db_name");

		// Check connection
		if (mysqli_connect_errno()) {
			die('Database connection failes');
		}
		else{
			return $con;
		}
	}



	$emailQueueData=array();
	$email_content = getEmailContent('email_attempt_exceeded');
	$SignatureHtml = fopen('../signature.html', 'r'); // don't need `or die()`
	$signatureVariable = fread($SignatureHtml, filesize('../signature.html.txt'));
	fclose($file);
	$emailQueueData=array();
	$email_content = getEmailContent('advertiser_registration');

	if($email_content){

		$e_subject = $email_content["e_subject"] ? $email_content["e_subject"] : '';
	    $e_content = $email_content["e_content"];
	    $e_from = $email_content["e_from"] ? $email_content["e_from"] : '';
	    $e_from_name = $email_content["e_from_name"];
	    $e_bcc = $email_content["e_bcc"];
	    $e_from_name = $email_content["e_from_name"] ? $email_content["e_from_name"] : '';
	    $e_reply_to = $email_content["e_reply_to"] ? $email_content["e_reply_to"] : '';

        $e_content = str_replace('{F_NAME_L_NAME}',"Fabricio",$e_content);
        $e_content = str_replace('{USERNAME}',"fabricio_15_03_21",$e_content);
        // $e_content = str_replace('{name}',"fabricio_15_03_21",$e_content);

		$emailQueueData['eq_username'] = 'salinder';
		$emailQueueData['eq_slug'] = 'advertiser_registration';
		$emailQueueData['eq_subject'] = $e_subject;
		$emailQueueData['eq_content'] = $e_content;
		$emailQueueData['eq_to_email'] = 'swt.test2018@gmail.com';
		$emailQueueData['eq_from_email'] = $e_from;
		$emailQueueData['eq_from_name'] = $e_from_name;
		$emailQueueData['eq_bcc_email'] = $e_bcc;
		$emailQueueData['eq_reply_to_email'] = $e_reply_to;

		addDataToEailQueue($emailQueueData);
	
	}	


	// exit;

	function sendTransactionalMessage(){
		   ///  ========  read  signature ============//
        $SignatureHtml = fopen('../signature.html', 'r'); // don't need `or die()`
        $signatureVariable = fread($SignatureHtml, filesize('../signature.html'));
        fclose($file);

		$platform = 'myDSP'; //For now it is fixed later it will be from variable.
		
		$queue = array();
		$queue = get_queue();
		if($queue){
			foreach ($queue as $key => $email) {         
				if($email){

					$platform = $email['eq_platform'] ? : 'myDSP';
					$e_subject = $email["eq_subject"] ? $email["eq_subject"] : '';
					$e_content = $email["eq_content"];
					$e_from = $email["eq_from_email"] ? $email["eq_from_email"] : 'support@yeesshh.com';
					$to_email = $email["eq_to_email"] ? $email["eq_to_email"] : '';
					$e_from_name = $email["eq_from_name"];
					$e_bcc = $email["eq_bcc_email"];
					$e_cc = $email["eq_cc_email"];
					$e_from_name = $email["eq_from_name"] ? $email["eq_from_name"] : '';
					$e_reply_to = $email["eq_reply_to_email"] ? $email["eq_reply_to_email"] : '';

					$e_content = str_replace('{DATE}',date('Y/m/d H:i:s'),$e_content);
					$e_content = str_replace('{name}',$email["e_from_name"],$e_content);


					$e_bcc_arr = '';
					if($e_bcc){
						$e_bcc_arr = explode(',', $e_bcc);
					}
					$e_cc_arr = '';
					if($e_cc){
						$e_cc_arr = explode(',', $e_cc);
					}

					// $to_email = "swt.test2018@gmail.com";
					$to_bcc_address_arr = array();
					$to_bcc_address_arr[] =  array (
						'email' => $to_email,
						'name' => $email['eq_username'],
						'type' => 'to',
					);
					if($e_bcc_arr){
						foreach ($e_bcc_arr as $e_bcc_val) {
							$to_bcc_address_arr[] = array (
								'email' => $e_bcc_val,
							    'name' => '',
							    'type' => 'bcc',
							);
						}
					}
					if($e_cc_arr){
						foreach ($e_cc_arr as $e_cc_val) {
							$to_bcc_address_arr[] = array (
								'email' => $e_cc_val,
							    'name' => '',
							    'type' => 'cc',
							);
						}
					}

					$e_content = $e_content.$signatureVariable;
					$e_content = str_replace('{name}',$email["eq_from_name"],$e_content);

					$body = array (
						'html' => $e_content,
						'text' => $e_content,
						'subject' => $e_subject,
						'from_email' => $e_from,
						'from_name' => $e_from_name,
						'to' => $to_bcc_address_arr,
						'headers' => 
							array (
								'Reply-To' => $e_reply_to,
							),
						'important' => false,
						'track_opens' => NULL,
						'track_clicks' => NULL,
						'auto_text' => NULL,
						'auto_html' => NULL,
						'inline_css' => NULL,
						'url_strip_qs' => NULL,
						'preserve_recipients' => NULL,
						'view_content_link' => NULL,
						'tracking_domain' => NULL,
						'signing_domain' => NULL,
						'return_path_domain' => NULL,
					);
/*
					echo "<pre>";
					print_r($body);
					echo "</pre>";
					echo "<br>";
					die();*/
					// die("TESTING...");
					//    checkb the number of attempts   ///

	                 $e_attempts = $email["eq_attempts"];
	                 $updateid = $email['id'];

	                if($e_attempts <= 3){		
	                ///     send email  ///////////
					$sendEmailStatus = sendMailchimpEmail($body);


						if($sendEmailStatus->status == 200){
						    $logContent['platform'] = $platform;
						    $logContent['event'] = $email['eq_slug'];
						    $logContent['api_response'] = json_encode($sendEmailStatus->response);
						   logEmailsSent($logContent, $email['eq_username']);
						   removeFromQueue($email['id']);
						}else{
						    updateAttemptsInQueue($updateid,json_encode($sendEmailStatus->response));
						}
					}else if($e_attempts == 4){
						$emailQueueData=array();
						$email_content = getEmailContent('email_attempt_exceeded');
					/*	echo "<pre>";
						print_r($email_content);
						die();*/
						if($email_content){
							//echo $email_content[0]["e_subject"];
							$e_subject = $email_content["e_subject"] ? $email_content["e_subject"] : '';
						    $e_content = $email_content["e_content"];
						    $e_from = $email_content["e_from"] ? $email_content["e_from"] : '';
						    $e_from_name = $email_content["e_from_name"];
						    $e_bcc = $email_content["e_bcc"];
						    $e_from_name = $email_content["e_from_name"] ? $email_content["e_from_name"] : '';
						    $e_reply_to = $email_content["e_reply_to"] ? $email_content["e_reply_to"] : '';

					        $e_content = str_replace('{QUEUE_ID}',114,$e_content);
					        $e_content = str_replace('{TIMES}',4,$e_content);
					        $e_content = str_replace('{SUBJECT}',"Test signature",$e_content);
					        $e_content = str_replace('{ADV_EMAIL}','swt.test2018@gmail.com',$e_content);
					        
					        $e_content = $e_content.$signatureVariable;
					        $e_content = str_replace('{FROM_NAME}',$email_content["e_from_name"],$e_content);
					        // $e_content = str_replace('{MAILCHIMP_RESPONSE}',$token_url,$e_content);
							$emailQueueData['eq_username'] = 'Admin';
							$emailQueueData['eq_slug'] = 'email_attempt_exceeded';
							$emailQueueData['eq_subject'] = $e_subject;
							$emailQueueData['eq_content'] = $e_content;
							//$emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
							$emailQueueData['eq_to_email'] = 'swt.test2018@gmail.com';
							$emailQueueData['eq_from_email'] = $e_from;
							$emailQueueData['eq_from_name'] = $e_from_name;
							$emailQueueData['eq_bcc_email'] = $e_bcc;
							$emailQueueData['eq_reply_to_email'] = $e_reply_to;
							addDataToEailQueue($emailQueueData);						
						}
					}	
				}
			}
		}
		
	}

	function sendMailchimpEmail($body){

        $mailchimp = new MailchimpTransactional\ApiClient();
        $mailchimp->setApiKey('jeoTMckM1M2aLszMc-Cw1w');

        $response = $mailchimp->messages->send(["message" => $body]);
        /// logeverything
		$fp =  fopen('../logs/mailchimp_tracking_sent_all.log', 'a');
		fwrite($fp, PHP_EOL ."______________________".date('Y-m-d H:i:s')."_____________________________".PHP_EOL );
		fwrite($fp, "FUNCTION NAME : sendMailchimpEmail".PHP_EOL );
		fwrite($fp, "OUTPUT :".print_r($response,true).PHP_EOL );
		fwrite($fp, "DATA :".print_r($body,true).PHP_EOL );

		fclose($fp);		

		$responseObj =  new stdClass;

        if(isset($response) && !empty($response)){
          $status =  $response[0]->status;

          if($status == 'sent' || $status == "queued" ){
            
              $fp =  fopen('../logs/mailchimp_tracking_sent.log', 'a');
              fwrite($fp, PHP_EOL ."______________________".date('Y-m-d H:i:s')."_____________________________".PHP_EOL );
              fwrite($fp, "FUNCTION NAME : sendMailchimpEmail".PHP_EOL );
              fwrite($fp, "OUTPUT :".print_r($response,true).PHP_EOL );
              fwrite($fp, "DATA :".print_r($body,true).PHP_EOL );
              fclose($fp);


              $responseObj->status = 200;
              $responseObj->message = 'Email Sent!';
              $responseObj->response = $response;

              return $responseObj;
          }else{
              $fp =  fopen('../logs/mailchimp_tracking_error.log', 'a');
              fwrite($fp, PHP_EOL ."______________________".date('Y-m-d H:i:s')."_____________________________".PHP_EOL );
              fwrite($fp, "FUNCTION NAME : sendMailchimpEmail".PHP_EOL );
              fwrite($fp, "OUTPUT :".print_r($response,true).PHP_EOL );
              fwrite($fp, "DATA :".print_r($body,true).PHP_EOL );
              fwrite($fp, "status :".print_r($status,true).PHP_EOL );
              fclose($fp);

              $responseObj->status = 400;
              $responseObj->message = 'Failed!';
              $responseObj->response = $response;


              return $responseObj;
          }

        }else{
            $fp =  fopen('../logs/mailchimp_tracking.log', 'a');
            fwrite($fp, PHP_EOL ."______________________".date('Y-m-d H:i:s')."_____________________________".PHP_EOL );
            fwrite($fp, "FUNCTION NAME : sendMailchimpEmail".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($response,true).PHP_EOL );
            fwrite($fp, "DATA :".print_r($body,true).PHP_EOL );
            fclose($fp);
            $responseObj->status = 400;
            $responseObj->message = 'Failed!';
            $responseObj->response = $response;


             return $responseObj;
        }
    }

    function logEmailsSent($logContent, $username){
        $con = connection_db();
        $sql = "INSERT INTO `log_emails_sent_migrate` (`platform`, `username`, `event`, `api_response`, `status`) VALUES ('$logContent[platform]','$username','$logContent[event]','$logContent[api_response]', '1')";
        echo $sql;
        if ($last_id = mysqli_query($con, $sql)) {
            return true;
        }else{
          return false;
        }  
    }


    function get_queue(){
        $con = connection_db();
        $sql = "SELECT * FROM `email_queue_test`  WHERE `eq_attempts` <= 4 ORDER BY `eq_attempts` DESC  LIMIT 20 ";
        $queue = array();
        $rows=mysqli_fetch_all(mysqli_query($con, $sql),MYSQLI_ASSOC);

        return $rows;
    }

    function removeFromQueue($id){
		$con = connection_db();
        $sql = "DELETE FROM email_queue_test WHERE id = '$id'";
        echo $sql;
        if (mysqli_query($con, $sql)) {
		  return 1;
		} else {
		  return 0;
		}
    }

    function updateAttemptsInQueue($id,$response){
		$con = connection_db();
        $sql = "UPDATE email_queue_test SET eq_attempts = `eq_attempts` + 1,last_response = $response  WHERE id =$id";
        echo $sql;
        if (mysqli_query($con, $sql)) {
		  return 1;
		} else {
		  return 0;
		}
    }

 function getEmailContent($email_slug){
 	    $con = connection_db();
        $sql = "SELECT * FROM `transactional_email_content_migrate` WHERE `e_slug`='$email_slug' LIMIT 1";
        echo $sql;
        $queue = array();
        $rows=mysqli_fetch_assoc(mysqli_query($con, $sql));
         return $rows;
      
    }


function addDataToEailQueue($emailQueueData){
         $con = connection_db();
        $eq_username = $emailQueueData['eq_username'];
        $eq_slug = $emailQueueData['eq_slug'];
        $eq_subject = $emailQueueData['eq_subject'];
        $eq_platform = $emailQueueData['eq_platform'] ? : 'myDSP';
       // $eq_content = mysqli_real_escape_string($emailQueueData['eq_content']);
        $eq_content = mysqli_real_escape_string($con,$emailQueueData['eq_content']);

        $eq_to_email = $emailQueueData['eq_to_email'];
        $eq_from_email = $emailQueueData['eq_from_email'];
        $eq_from_name = $emailQueueData['eq_from_name'];
        $eq_bcc_email = $emailQueueData['eq_bcc_email'];
        $eq_reply_to_email = $emailQueueData['eq_reply_to_email'];


        $last_id = mysqli_query($con,"INSERT INTO `email_queue_test` (`eq_username`, `eq_platform`, `eq_slug`, `eq_subject`, `eq_content`, `eq_to_email`, `eq_from_email`, `eq_from_name`, `eq_bcc_email`, `eq_reply_to_email`, `eq_status`) VALUES ('$eq_username','$eq_platform','$eq_slug','$eq_subject','$eq_content','$eq_to_email','$eq_from_email','$eq_from_name','$eq_bcc_email','$eq_reply_to_email', 0)"); 

        if ($last_id) {
            return $last_id;
        }else{
            return "INSERT INTO `email_queue_test` (`eq_username`, `eq_platform`, `eq_slug`, `eq_subject`, `eq_content`, `eq_to_email`, `eq_from_email`, `eq_from_name`, `eq_bcc_email`, `eq_reply_to_email`, `eq_status`) VALUES ('$eq_username','$eq_platform','$eq_slug','$eq_subject','$eq_content','$eq_to_email','$eq_from_email','$eq_from_name','$eq_bcc_email','$eq_reply_to_email', 0)";
        }

    }

sendTransactionalMessage();





