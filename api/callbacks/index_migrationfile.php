<?php
ini_set('display_errors', 0);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


$rest_json = file_get_contents("php://input");
$_POST = json_decode($rest_json, true);
$date = date('Y-m-d H:i:s');

require '../../config_migrationfile.php';
require '../../function_migrationfile.php';


// LOG THE NOTIFICATION 
$file = fopen('../../logs/platform_callbacks.log', 'a');
fwrite($file, "\n\t  ------------ $date -----------\n\t");
fwrite($file, "\n\t  ------------ RESPONSE REQUEST -----------\n\t");
fwrite($file, print_r($_REQUEST,true));
fwrite($file, "\n\t  ------------ POST -----------\n\t");
fwrite($file, print_r($_POST,true));
fwrite($file, "\n\t  ------------ GET -----------\n\t");
fwrite($file, print_r($_GET,true));
fclose($file);

if($_POST){
	$platformMail = 'MyYeesshh';
	$platform = 'yeesshh';
	if($_POST['variables']['network.siteName'] == 'Yeesshh'){
	    $platform = 'yeesshh';
	    $platformMail = 'MyYeesshh';
	}else{
	    $platform = 'eureekkaa';
	    $platformMail = 'ERK';
	}


    // print_r($_POST['event']);exit;
// echo "SERVER IP ".$_SERVER['REMOTE_ADDR'];
    switch ($_POST['event']) {

        case 'ADVERTISER_BALANCE_LOWER_AVG_COST':

            $email_content_low_balance = getEmailContent('balance_low');
            $email_content_balance_exceeded = getEmailContent('balance_exceeded');

            if($_POST['variables']['advertiser.balance'] <= 0){
                if(!yeesshhCheckEmailInLast72($_POST['variables']['advertiser.login'],'balance_exceeded')){
                    // CODE TO ADD BALANCE LOW EMAIL TO QUEUE : START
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

                        $e_content = str_replace('{PLATFORM}',$platformMail,$e_content);
                        $e_content = str_replace('{USERNAME}',$_POST['variables']['advertiser.login'],$e_content);
                        $e_content = str_replace('{CAMPAIGN_NAME}',$_POST['variables']['offer_place'],$e_content);
                        $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$_POST['variables']['advertiser.id'],$e_content);
                        $e_content = str_replace('{PLATFORM_NAME}',$platformMail,$e_content);
                        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

                        $emailQueueData['eq_username'] = $_POST['variables']['advertiser.login'];
                        $emailQueueData['eq_slug'] = 'balance_exceeded';
                        $emailQueueData['eq_platform'] = $platform;
                        $emailQueueData['eq_subject'] = $e_subject;
                        $emailQueueData['eq_content'] = $e_content;
                        $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
                        // $emailQueueData['eq_to_email'] = 'swt.test2018@gmail.com';
                        // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
                        $emailQueueData['eq_from_email'] = $e_from;
                        $emailQueueData['eq_from_name'] = $e_from_name;
                        $emailQueueData['eq_bcc_email'] = $e_bcc;
                        $emailQueueData['eq_reply_to_email'] = $e_reply_to;

                        // if($_SERVER['REMOTE_ADDR'] == '148.66.145.153'){
                        echo "SERVER IP ".$_SERVER['REMOTE_ADDR']."CONETEN";
                        print_r($e_content);
                        addDataToEailQueue($emailQueueData);

                        // CODE TO ADD BALANCE LOW EMAIL TO QUEUE : END
                    
                    }
                }
            }else{

                if(!yeesshhCheckEmailInLast72($_POST['variables']['advertiser.login'],'balance_low')){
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

                        $e_content = str_replace('{PLATFORM}',$platformMail,$e_content);
                        //$e_content = str_replace('{PLATFORM_ACCOUNT_ID}','15046',$e_content);
                        $e_content = str_replace('{USERNAME}',$_POST['variables']['advertiser.login'],$e_content);
                         $e_content = str_replace('{CAMPAIGN_NAME}',$_POST['variables']['offer_place'],$e_content);
                        $emailQueueData['eq_username'] =  $_POST['variables']['advertiser.login'];
                        $emailQueueData['eq_slug'] = 'balance_low';
                        $emailQueueData['eq_platform'] = $platform;
                        $emailQueueData['eq_subject'] = $e_subject;
                        $emailQueueData['eq_content'] = $e_content;
                        // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
                        // $emailQueueData['eq_to_email'] = 'swt.test2018@gmail.com';
                        $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
                        $emailQueueData['eq_from_email'] = $e_from;
                        $emailQueueData['eq_from_name'] = $e_from_name;
                        $emailQueueData['eq_bcc_email'] = $e_bcc;
                        $emailQueueData['eq_reply_to_email'] = $e_reply_to;

                         echo "SERVER IP ".$_SERVER['REMOTE_ADDR']."CONETEN";
                        print_r($e_content);
                        addDataToEailQueue($emailQueueData);

                        // CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
                    
                    }
                }

            }

        break;

        // CAMPAIGN APPROVED
        case 'OFFER_APPROVED_STATE':

            $email_content = getEmailContent('campaign_approved');
            $emailQueueData=array();
            if($email_content){

                $e_subject = $email_content["e_subject"] ? $email_content["e_subject"] : '';
                $e_content = $email_content["e_content"];
                $e_from = $email_content["e_from"] ? $email_content["e_from"] : '';
                $e_from_name = $email_content["e_from_name"];
                $e_bcc = $email_content["e_bcc"];
                $e_from_name = $email_content["e_from_name"] ? $email_content["e_from_name"] : '';
                $e_reply_to = $email_content["e_reply_to"] ? $email_content["e_reply_to"] : '';

                $e_content = str_replace('{CAMPAIGN_NAME}',$_POST['variables']['offer_place'],$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$_POST['variables']['advertiser.id'],$e_content);
                $e_content = str_replace('{PLATFORM_NAME}',$platformMail,$e_content);
                $e_content = str_replace('{ADVERTISER_NAME}',$_POST['variables']['advertiser.login'],$e_content);


                // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

                $emailQueueData['eq_username'] = $_POST['variables']['advertiser.login'];
                $emailQueueData['eq_slug'] = 'campaign_approved';
                $emailQueueData['eq_platform'] = $platform;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
                $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = $e_bcc;
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;

                $databseQueueData['eq_platform'] = $platform;
                $databseQueueData['advertiser'] = $_POST['variables']['advertiser.id'];
                $databseQueueData['campaignId'] = $_POST['variables']['campaign_ids'];
                $databseQueueData['date'] = $_POST['timestamp'];


                addDataToDatabase($databseQueueData);


                addDataToEailQueue($emailQueueData);
                
            }

        break;
    

        case 'CUSTOM_SIGNUP_48H':

            $new_advertiser_no_topup_48_hrs = getEmailContent('new_advertiser_no_topup_48_hrs');
            $emailQueueData=array();
            if($new_advertiser_no_topup_48_hrs){

                $yeesshhToken = creatToken();
                $eureekkaaToken = creatTokenEurreekka();
                $check = 0;
                if($platform == 'yeesshh'){
                    $check = checkTransactionsOnMydspEureekkaa($_POST['variables']['advertiser.id'],$yeesshhToken,$eureekkaaToken);
                }elseif($platform == 'eureekkaa'){
                    $check = checkTransactionsOnMydspYeesshh($_POST['variables']['advertiser.id'],$yeesshhToken,$eureekkaaToken);
                }

                if($check == 1 ){
                    continue;
                }



                $e_subject = $new_advertiser_no_topup_48_hrs["e_subject"] ? $new_advertiser_no_topup_48_hrs["e_subject"] : '';
                $e_content = $new_advertiser_no_topup_48_hrs["e_content"];
                $e_from = $new_advertiser_no_topup_48_hrs["e_from"] ? $new_advertiser_no_topup_48_hrs["e_from"] : '';
                $e_from_name = $new_advertiser_no_topup_48_hrs["e_from_name"];
                $e_bcc = $new_advertiser_no_topup_48_hrs["e_bcc"];
                $e_cc = $new_advertiser_no_topup_48_hrs["e_cc"];
                $e_from_name = $new_advertiser_no_topup_48_hrs["e_from_name"] ? $new_advertiser_no_topup_48_hrs["e_from_name"] : '';
                $e_reply_to = $new_advertiser_no_topup_48_hrs["e_reply_to"] ? $new_advertiser_no_topup_48_hrs["e_reply_to"] : '';

                $e_content = str_replace('{ADVERTISER_NAME}',$_POST['variables']['advertiser.login'],$e_content);
                // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

                $emailQueueData['eq_username'] = $_POST['variables']['advertiser.login'];
                $emailQueueData['eq_slug'] = 'new_advertiser_no_topup_48_hrs';
                $emailQueueData['eq_platform'] = $platform;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
                $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = $e_bcc;
                $emailQueueData['eq_cc_email'] = $e_cc;
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;



                addDataToEailQueue($emailQueueData);
                
                // CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
            
            }
        break;

        case 'CUSTOM_SIGNUP_7D':
            $new_advertiser_no_topup_7_days = getEmailContent('new_advertiser_no_topup_7_days');
            $emailQueueData=array();
            if($new_advertiser_no_topup_7_days){


                $yeesshhToken = creatToken();
                $eureekkaaToken = creatTokenEurreekka();
                $check = 0;
                if($platform == 'yeesshh'){
                    $check = checkTransactionsOnMydspEureekkaa($_POST['variables']['advertiser.id'],$yeesshhToken,$eureekkaaToken);
                }elseif($platform == 'eureekkaa'){
                    $check = checkTransactionsOnMydspYeesshh($_POST['variables']['advertiser.id'],$yeesshhToken,$eureekkaaToken);
                }

                if($check == 1 ){
                    continue;
                }

                $e_subject = $new_advertiser_no_topup_7_days["e_subject"] ? $new_advertiser_no_topup_7_days["e_subject"] : '';
                $e_content = $new_advertiser_no_topup_7_days["e_content"];
                $e_from = $new_advertiser_no_topup_7_days["e_from"] ? $new_advertiser_no_topup_7_days["e_from"] : '';
                $e_from_name = $new_advertiser_no_topup_7_days["e_from_name"];
                $e_bcc = $new_advertiser_no_topup_7_days["e_bcc"];
                $e_cc = $new_advertiser_no_topup_7_days["e_cc"];
                $e_from_name = $new_advertiser_no_topup_7_days["e_from_name"] ? $new_advertiser_no_topup_7_days["e_from_name"] : '';
                $e_reply_to = $new_advertiser_no_topup_7_days["e_reply_to"] ? $new_advertiser_no_topup_7_days["e_reply_to"] : '';

                $e_content = str_replace('{ADVERTISER_NAME}',$_POST['variables']['advertiser.login'],$e_content);
                // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

                $emailQueueData['eq_username'] = $_POST['variables']['advertiser.login'];
                $emailQueueData['eq_slug'] = 'new_advertiser_no_topup_7_days';
                $emailQueueData['eq_platform'] = $platform;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
                $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = $e_bcc;
                $emailQueueData['eq_cc_email'] = $e_cc;
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                echo $e_content;
                addDataToEailQueue($emailQueueData);
                
                // CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
            
            }

                
        break;

        case 'CUSTOM_SIGNUP_17D':
            $new_advertiser_no_topup_17_days = getEmailContent('new_advertiser_no_topup_17_days');
            $emailQueueData=array();
            if($new_advertiser_no_topup_17_days){


                $yeesshhToken = creatToken();
                $eureekkaaToken = creatTokenEurreekka();
                $check = 0;
                if($platform == 'yeesshh'){
                    $check = checkTransactionsOnMydspEureekkaa($_POST['variables']['advertiser.id'],$yeesshhToken,$eureekkaaToken);
                }elseif($platform == 'eureekkaa'){
                    $check = checkTransactionsOnMydspYeesshh($_POST['variables']['advertiser.id'],$yeesshhToken,$eureekkaaToken);
                }

                if($check == 1 ){
                    continue;
                }

                $e_subject = $new_advertiser_no_topup_17_days["e_subject"] ? $new_advertiser_no_topup_17_days["e_subject"] : '';
                $e_content = $new_advertiser_no_topup_17_days["e_content"];
                $e_from = $new_advertiser_no_topup_17_days["e_from"] ? $new_advertiser_no_topup_17_days["e_from"] : '';
                $e_from_name = $new_advertiser_no_topup_17_days["e_from_name"];
                $e_bcc = $new_advertiser_no_topup_17_days["e_bcc"];
                $e_cc = $new_advertiser_no_topup_17_days["e_cc"];
                $e_from_name = $new_advertiser_no_topup_17_days["e_from_name"] ? $new_advertiser_no_topup_17_days["e_from_name"] : '';
                $e_reply_to = $new_advertiser_no_topup_17_days["e_reply_to"] ? $new_advertiser_no_topup_17_days["e_reply_to"] : '';

                $e_content = str_replace('{ADVERTISER_NAME}',$_POST['variables']['advertiser.login'],$e_content);
                // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

                $emailQueueData['eq_username'] = $_POST['variables']['advertiser.login'];
                $emailQueueData['eq_slug'] = 'new_advertiser_no_topup_17_days';
                $emailQueueData['eq_platform'] = $platform;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
                $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = $e_bcc;
                $emailQueueData['eq_cc_email'] = $e_cc;
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                addDataToEailQueue($emailQueueData);
                
                // CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
            
            }
            
        break;
        case 'CUSTOM_SIGNUP_30D':
            $new_advertiser_no_topup_30_days = getEmailContent('new_advertiser_no_topup_30_days');
            $emailQueueData=array();
            if($new_advertiser_no_topup_30_days){


                $yeesshhToken = creatToken();
                $eureekkaaToken = creatTokenEurreekka();
                $check = 0;
                if($platform == 'yeesshh'){
                    $check = checkTransactionsOnMydspEureekkaa($_POST['variables']['advertiser.id'],$yeesshhToken,$eureekkaaToken);
                }elseif($platform == 'eureekkaa'){
                    $check = checkTransactionsOnMydspYeesshh($_POST['variables']['advertiser.id'],$yeesshhToken,$eureekkaaToken);
                }

                if($check == 1 ){
                    continue;
                }

                $e_subject = $new_advertiser_no_topup_30_days["e_subject"] ? $new_advertiser_no_topup_30_days["e_subject"] : '';
                $e_content = $new_advertiser_no_topup_30_days["e_content"];
                $e_from = $new_advertiser_no_topup_30_days["e_from"] ? $new_advertiser_no_topup_30_days["e_from"] : '';
                $e_from_name = $new_advertiser_no_topup_30_days["e_from_name"];
                $e_bcc = $new_advertiser_no_topup_30_days["e_bcc"];
                $e_cc = $new_advertiser_no_topup_30_days["e_cc"];
                $e_from_name = $new_advertiser_no_topup_30_days["e_from_name"] ? $new_advertiser_no_topup_30_days["e_from_name"] : '';
                $e_reply_to = $new_advertiser_no_topup_30_days["e_reply_to"] ? $new_advertiser_no_topup_30_days["e_reply_to"] : '';

                $e_content = str_replace('{ADVERTISER_NAME}',$_POST['variables']['advertiser.login'],$e_content);
                // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

                $emailQueueData['eq_username'] = $_POST['variables']['advertiser.login'];
                $emailQueueData['eq_slug'] = 'new_advertiser_no_topup_30_days';
                $emailQueueData['eq_platform'] = $platform;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
                $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = $e_bcc;
                $emailQueueData['eq_cc_email'] = $e_cc;
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                addDataToEailQueue($emailQueueData);
                
                // CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
            
            }
        break;
        /// OFFER_PENDING_STATE_ADMIN 
        //  case 'OFFER_PENDING_STATE_ADMIN':
	       //  $email_content_low_balance = getEmailContent('campaign_paused_declined');

	       //  $emailQueueData=array();
	       //  $seprate_content_balance_exceeded = $email_content_low_balance;
	       //  if($seprate_content_balance_exceeded){

	       //      $e_subject = $seprate_content_balance_exceeded["e_subject"] ? $seprate_content_balance_exceeded["e_subject"] : '';
	       //      $e_content = $seprate_content_balance_exceeded["e_content"];
	       //      $e_from = $seprate_content_balance_exceeded["e_from"] ? $seprate_content_balance_exceeded["e_from"] : '';
	       //      $e_from_name = $seprate_content_balance_exceeded["e_from_name"];
	       //      $e_bcc = $seprate_content_balance_exceeded["e_bcc"];
	       //      $e_from_name = $seprate_content_balance_exceeded["e_from_name"] ? $seprate_content_balance_exceeded["e_from_name"] : '';
	       //      $e_reply_to = $seprate_content_balance_exceeded["e_reply_to"] ? $seprate_content_balance_exceeded["e_reply_to"] : '';

	       //      $e_content = str_replace('{ADVERTISER_NAME}',$_POST['variables']['advertiser.login'],$e_content);
        //         $e_content = str_replace('{PLATFORM}',$platformMail,$e_content);
        //         //myDSP / ERK or MyYeesshh

	       //      $emailQueueData['eq_username'] =  $_POST['variables']['advertiser.login'];
	       //      $emailQueueData['eq_slug'] = 'campaign_paused_declined';
	       //      $emailQueueData['eq_subject'] = $e_subject;
	       //      $emailQueueData['eq_content'] = $e_content;
	       //      // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
	       //          $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
	       //      $emailQueueData['eq_from_email'] = $e_from;
	       //      $emailQueueData['eq_from_name'] = $e_from_name;
	       //      $emailQueueData['eq_bcc_email'] = $e_bcc;
	       //      $emailQueueData['eq_reply_to_email'] = $e_reply_to;
	       //      addDataToEailQueue($emailQueueData);
	       //  }
        // break;

        ///OFFER_PENDING_STATE
     //    case 'OFFER_PENDING_STATE':
     //     	$email_content_low_balance = getEmailContent('campaign_paused_declined');

	    //     $emailQueueData=array();
	    //     $seprate_content_balance_exceeded = $email_content_low_balance;
	    //     if($seprate_content_balance_exceeded){

	    //         $e_subject = $seprate_content_balance_exceeded["e_subject"] ? $seprate_content_balance_exceeded["e_subject"] : '';
	    //         $e_content = $seprate_content_balance_exceeded["e_content"];
	    //         $e_from = $seprate_content_balance_exceeded["e_from"] ? $seprate_content_balance_exceeded["e_from"] : '';
	    //         $e_from_name = $seprate_content_balance_exceeded["e_from_name"];
	    //         $e_bcc = $seprate_content_balance_exceeded["e_bcc"];
	    //         $e_from_name = $seprate_content_balance_exceeded["e_from_name"] ? $seprate_content_balance_exceeded["e_from_name"] : '';
	    //         $e_reply_to = $seprate_content_balance_exceeded["e_reply_to"] ? $seprate_content_balance_exceeded["e_reply_to"] : '';

	    //         $e_content = str_replace('{ADVERTISER_NAME}',$_POST['variables']['advertiser.login'],$e_content);
     //            $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$_POST['variables']['advertiser.id'],$e_content);
     //            $e_content = str_replace('{PLATFORM_NAME}',$platformMail,$e_content);
     //            $e_content = str_replace('{PLATFORM}',$platformMail,$e_content);
	    //         //myDSP / ERK or MyYeesshh
	    //         $emailQueueData['eq_username'] = $_POST['variables']['advertiser.login'];
	    //         $emailQueueData['eq_slug'] = 'campaign_paused_declined';
	    //         $emailQueueData['eq_subject'] = $e_subject;
	    //         $emailQueueData['eq_content'] = $e_content;
	    //         $emailQueueData['eq_to_email'] = $u['email'];
	    //         // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
	    //         $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
	    //         $emailQueueData['eq_from_name'] = $e_from_name;
	    //         $emailQueueData['eq_bcc_email'] = $e_bcc;
	    //         $emailQueueData['eq_reply_to_email'] = $e_reply_to;
	    //         addDataToEailQueue($emailQueueData);
	    //     }
	    // break;
        default:
            die("Cooming soon");    
        break;
    }
}

echo "OK";