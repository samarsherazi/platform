<?php
	header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: POST");
	header("Access-Control-Max-Age: 3600");
	header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
	include_once '../classes/dbclass.php';
    include_once 'functions.php';
	$dbclass = new DBClass();
	$connection = $dbclass->getConnection();
    $data = json_decode(file_get_contents("php://input"));


   


 	$UserID = $connection->real_escape_string(@$data->User);
	$KEY = $connection->real_escape_string(@$data->KEY);
    $ADKUSER=@$data->adk;
    $RESPONSES=@$data->response;
    $PLATFORM=$connection->real_escape_string(@$data->platform);


      // $response = new stdClass;
      //   $response->status  = 100;
      //   $response->data = $RESPONSES->cc;
      //   echo json_encode($response); exit;
    // print_r(@$ADKUSER);exit;
    //$data =  json_decode('{"User":"NAIBUX","KEY":"QEADTNmBWBQlKcE6YHcd","data":"Array","gateway_response":{"TOKEN":"EC-6PG28051EU696674L","BILLINGAGREEMENTACCEPTEDSTATUS":"0","CHECKOUTSTATUS":"PaymentActionCompleted","TIMESTAMP":"2019-10-18T18:22:24Z","CORRELATIONID":"320da8cf54f90","ACK":"Success","VERSION":"84","BUILD":"53734851","EMAIL":"nabibukhash@gmail.com","PAYERID":"EE9AWZJ4GTCX6","PAYERSTATUS":"verified","FIRSTNAME":"Nabi","LASTNAME":"Bux","COUNTRYCODE":"PT","SHIPTONAME":"Nabi Bux","SHIPTOSTREET":"Johi daaussss sidnh","SHIPTOCITY":"Johi","SHIPTOSTATE":"PORTALEGRE","SHIPTOZIP":"2322323","SHIPTOCOUNTRYCODE":"PT","SHIPTOPHONENUM":"mydsp","SHIPTOCOUNTRYNAME":"Portugal","ADDRESSSTATUS":"Confirmed","CURRENCYCODE":"USD","AMT":"1.00","SHIPPINGAMT":"0.00","HANDLINGAMT":"0.00","TAXAMT":"0.00","CUSTOM":"11148-0.05","DESC":"Payment USD 1.00 . Payer login 11148 - Self Service","NOTIFYURL":"http:\/\/54.38.241.82\/PaymentProcessing\/mydsp\/Paypal\/ipn-Listener.php","INSURANCEAMT":"0.00","SHIPDISCAMT":"0.00","TRANSACTIONID":"5AW87747A97827247","INSURANCEOPTIONOFFERED":"false","PAYMENTREQUEST_0_CURRENCYCODE":"USD","PAYMENTREQUEST_0_AMT":"1.00","PAYMENTREQUEST_0_SHIPPINGAMT":"0.00","PAYMENTREQUEST_0_HANDLINGAMT":"0.00","PAYMENTREQUEST_0_TAXAMT":"0.00","PAYMENTREQUEST_0_CUSTOM":"11148-0.05","PAYMENTREQUEST_0_DESC":"Payment USD 1.00 . Payer login 11148 - Self Service","PAYMENTREQUEST_0_NOTIFYURL":"http:\/\/54.38.241.82\/PaymentProcessing\/mydsp\/Paypal\/ipn-Listener.php","PAYMENTREQUEST_0_INSURANCEAMT":"0.00","PAYMENTREQUEST_0_SHIPDISCAMT":"0.00","PAYMENTREQUEST_0_TRANSACTIONID":"5AW87747A97827247","PAYMENTREQUEST_0_SELLERPAYPALACCOUNTID":"reports@yeesshh.com","PAYMENTREQUEST_0_INSURANCEOPTIONOFFERED":"false","PAYMENTREQUEST_0_SHIPTONAME":"Nabi Bux","PAYMENTREQUEST_0_SHIPTOSTREET":"Johi daaussss sidnh","PAYMENTREQUEST_0_SHIPTOCITY":"Johi","PAYMENTREQUEST_0_SHIPTOSTATE":"PORTALEGRE","PAYMENTREQUEST_0_SHIPTOZIP":"2322323","PAYMENTREQUEST_0_SHIPTOCOUNTRYCODE":"PT","PAYMENTREQUEST_0_SHIPTOPHONENUM":"mydsp","PAYMENTREQUEST_0_SHIPTOCOUNTRYNAME":"Portugal","PAYMENTREQUEST_0_ADDRESSSTATUS":"Confirmed","PAYMENTREQUESTINFO_0_TRANSACTIONID":"5AW87747A97827247","PAYMENTREQUESTINFO_0_ERRORCODE":"0","Country":"PK","City":"","IP":"119.157.4.64","PAYMENTINFO_0_TRANSACTIONID":"5AW87747A97827247"}}'
    //);
    //RecordTransaction($data,$user_data["username"]);
    //exit();
 	///////////////////////////////////////////////////////////////////////
	 //$response->data    = array();
    
    if(AuthenticateRequest($UserID,$KEY))
    {
	    
		


        if(@$RESPONSES->slug == 'payment_email_mismatch' || @$RESPONSES->slug == 'payment_email_country'){
            
            $payment_email_mismatch = getEmailContent(@$RESPONSES->slug);
           
            if($payment_email_mismatch){
                @file_put_contents( __DIR__ . '/../../logs/API_AddToEmailQueue.log', json_encode(['date' => date("Y-m-d H:i:s"), 'data' => $data])."\n", FILE_APPEND );

                $tmp=explode("-",$RESPONSES->CUSTOM);
                $inv_ID=(int)$tmp[0];//"35471";

                


                $e_subject = $payment_email_mismatch["e_subject"] ? $payment_email_mismatch["e_subject"] : '';
                $e_content = $payment_email_mismatch["e_content"];
                $e_from = $payment_email_mismatch["e_from"] ? $payment_email_mismatch["e_from"] : '';
                $e_from_name = $payment_email_mismatch["e_from_name"];
                $e_bcc = $payment_email_mismatch["e_bcc"];
                $e_cc = @$RESPONSES->cc;
                $e_from_name = $payment_email_mismatch["e_from_name"] ? $payment_email_mismatch["e_from_name"] : '';
                $e_reply_to = $payment_email_mismatch["e_reply_to"] ? $payment_email_mismatch["e_reply_to"] : '';

                $e_content = str_replace('{PAYMENT_EMAIL}',$RESPONSES->EMAIL,$e_content);
                $e_content = str_replace('{ADK_EMAIL}',$ADKUSER->email,$e_content);
                $e_content = str_replace('{PLATFORM_NAME}',$PLATFORM,$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$inv_ID,$e_content);
              
                $emailQueueData['eq_username'] = $ADKUSER->name;
                $emailQueueData['eq_slug'] = @$RESPONSES->slug;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] = $ADKUSER->email;
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = $e_bcc;
                $emailQueueData['eq_cc_email'] = $e_cc;
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                $emailQueueData['eq_platform'] = $PLATFORM;
                //  $response = new stdClass;
                // $response->status  = 200;
                // $response->data = $emailQueueData;
                // echo json_encode($response); exit;
                $check = addDataToEailQueue($emailQueueData);
            } 

        }else if(@$RESPONSES->slug == 'payment_docusign_country'){
            
            $payment_email_mismatch = getEmailContent(@$RESPONSES->slug);
           
            if($payment_email_mismatch){

                $tmp=explode("-",$RESPONSES->CUSTOM);
                $inv_ID=(int)$tmp[0];//"35471";



                $e_subject = $payment_email_mismatch["e_subject"] ? $payment_email_mismatch["e_subject"] : '';
                $e_content = $payment_email_mismatch["e_content"];
                $e_from = $payment_email_mismatch["e_from"] ? $payment_email_mismatch["e_from"] : '';
                $e_from_name = $payment_email_mismatch["e_from_name"];
                $e_bcc = $payment_email_mismatch["e_bcc"];
                $e_cc = @$RESPONSES->cc ? : '';
                $e_from_name = $payment_email_mismatch["e_from_name"] ? $payment_email_mismatch["e_from_name"] : '';
                $e_reply_to = $payment_email_mismatch["e_reply_to"] ? $payment_email_mismatch["e_reply_to"] : '';

                $e_content = str_replace('{PLATFORM}',$RESPONSES->platform,$e_content);
                $e_content = str_replace('{PLATFORM_NAME}',$PLATFORM,$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$inv_ID,$e_content);
                 $e_content = str_replace('{ADK_EMAIL}',$ADKUSER->email,$e_content);

              
                $emailQueueData['eq_username'] = $ADKUSER->name;
                $emailQueueData['eq_slug'] = @$RESPONSES->slug;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] = $ADKUSER->email;
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = $e_bcc;
                $emailQueueData['eq_cc_email'] = $e_cc;
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                $emailQueueData['eq_platform'] = $PLATFORM;
                //  $response = new stdClass;
                // $response->status  = 200;
                // $response->data = $emailQueueData;
                // echo json_encode($response); exit;
                $check = addDataToEailQueue($emailQueueData);
            } 

        }else{
            $checkRecord = 1;//checkTransactionEmailSent($ADKUSER->name,'eureekkaa');

            if(!@$checkRecord){
                $balance_replenished_once = getEmailContent('balance_replenished_once');
                $event = 'balance_replenished_once';
            }else{
                $balance_replenished_once = getEmailContent('balance_replenished_top_up');
                $event = 'balance_replenished_top_up';
            }

         
            // $row = GetUserDataByIdHub($USERID);
            $emailQueueData=array();
            
            if($balance_replenished_once){


                $e_subject = $balance_replenished_once["e_subject"] ? $balance_replenished_once["e_subject"] : '';
                $e_content = $balance_replenished_once["e_content"];
                $e_from = $balance_replenished_once["e_from"] ? $balance_replenished_once["e_from"] : '';
                $e_from_name = $balance_replenished_once["e_from_name"];
                $e_bcc = $balance_replenished_once["e_bcc"];
                $e_cc = $balance_replenished_once["e_cc"];
                $e_from_name = $balance_replenished_once["e_from_name"] ? $balance_replenished_once["e_from_name"] : '';
                $e_reply_to = $balance_replenished_once["e_reply_to"] ? $balance_replenished_once["e_reply_to"] : '';

                $e_content = str_replace('{ADVERTISER_NAME}',$ADKUSER->name,$e_content);
                $e_content = str_replace('{PLATFORM_NAME}',$PLATFORM,$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$ADKUSER->id,$e_content);
                $e_content = str_replace('{AMOUNT}',$RESPONSES->amount,$e_content);

                // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);
              
                $emailQueueData['eq_username'] = $ADKUSER->name;
                $emailQueueData['eq_slug'] = $event;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] = $ADKUSER->email;
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = $e_bcc;
                $emailQueueData['eq_cc_email'] = $e_cc;
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                $emailQueueData['eq_platform'] = $PLATFORM;
                $check = addDataToEailQueue($emailQueueData);

                // print_r($check);exit;

                // CODE TO ADD balance_replenished_once EMAIL TO QUEUE : END
            
            }    
        }

		



		// $user_data=GetUserDataById($UID);

  //       $trnsaction_out_put=RecordTransaction($data,$user_data["UNAME"]);

        

        $response->data= @$check;


    }
    else {
        $response = new stdClass;
		$response->status  = 100;
		$response->message = "Authentication error!";
    }
	echo json_encode($response); exit;
	?>