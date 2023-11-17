<?php



    //swt.test2018@gmail.com
///===============    email balance_replenished_top_up =========================///
   //ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);
    date_default_timezone_set('America/Los_Angeles');

    require_once 'function.php';
	require_once 'config.php';
    // $ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

    // mysql_connect("$ho", "$ur", "$ps") or die('Can not connect.'); 
    // mysql_select_db("$db_name")or die("cannot select DB");

    $SignatureHtml = fopen('signature.html', 'r'); // don't need `or die()`
    $signatureVariable = fread($SignatureHtml, filesize('signature.html'));
    fclose($file);
    //$new_advertiser_no_topup_48_hrs = getEmailContent('new_advertiser_no_topup_48_hrs');
    //$new_advertiser_no_topup_7_days = getEmailContent('new_advertiser_no_topup_7_days');
    //$new_advertiser_no_topup_17_days = getEmailContent('new_advertiser_no_topup_17_days');
    //$new_advertiser_no_topup_30_days = getEmailContent('new_advertiser_no_topup_30_days');
 if ($_GET['event'] == 'campaign_paused_declined'){
         echo "hddere";

        //C:\xampp1\htdocs\Mydspfull\_admz\campaigns_deny.php:
        //C:\xampp1\htdocs\Mydspfull\_admz\campaigns_pause.php:
        //C:\xampp1\htdocs\Mydspfull\api\callbacks\index.php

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

                $e_content = str_replace('{ADVERTISER_NAME}','brunoTestMarch2021',$e_content);
                $e_content = str_replace('{PLATFORM_NAME}','Mydsp',$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}','1546',$e_content);
                //$e_content = $e_content.$signatureVariable; 
                 if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);

                echo $e_content;
                //myDSP / ERK or MyYeesshh
                $emailQueueData['eq_username'] = 'brunoTestMarch2021';
                $emailQueueData['eq_slug'] = 'campaign_paused_declined';
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] = 'swt.test2018@gmail.com';
                // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
               // $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
                $emailQueueData['eq_from_name'] = $e_from_name;
               // $emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                addDataToEailQueue($emailQueueData);
            }
               echo "done";
        }




        exit;
 //========================campaign_approved (index.php)=================================//
    if ($_GET['event'] == 'campaign_approved'){
         echo "here";

        //C:\xampp1\htdocs\Mydspfull\_admz\campaigns_deny.php:
        //C:\xampp1\htdocs\Mydspfull\_admz\campaigns_pause.php:
        //C:\xampp1\htdocs\Mydspfull\api\callbacks\index.php

        $email_content_low_balance = getEmailContent('campaign_approved');
    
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
                $e_content = str_replace('{ADVERTISER_NAME}','brunoTestMarch2021',$e_content);
                $e_content = str_replace('{CAMPAIGN_NAME}','CAMPAIGN1',$e_content);
                $e_content = str_replace('{PLATFORM_NAME}','Mydsp',$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}','1546',$e_content);

                //$e_content = $e_content.$signatureVariable; 
                 if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);

                echo $e_content;
             
                //myDSP / ERK or MyYeesshh
                $emailQueueData['eq_username'] = 'brunoTestMarch2021';
                $emailQueueData['eq_slug'] = 'campaign_paused_declined';
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] = 'swt.test2018@gmail.com';
                // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
               // $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
                $emailQueueData['eq_from_name'] = $e_from_name;
                //$emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                addDataToEailQueue($emailQueueData);
            }
               echo "done";
        }

        //========================new_advertiser_no_topup_30_days (index.php)=================================//
    if ($_GET['event'] == 'new_advertiser_no_topup_30_days'){
         echo "here";

        //C:\xampp1\htdocs\Mydspfull\_admz\campaigns_deny.php:
        //C:\xampp1\htdocs\Mydspfull\_admz\campaigns_pause.php:
        //C:\xampp1\htdocs\Mydspfull\api\callbacks\index.php

        $email_content_low_balance = getEmailContent('new_advertiser_no_topup_30_days');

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
                $e_content = str_replace('{ADVERTISER_NAME}','brunoTestMarch2021',$e_content);
                $e_content = str_replace('{PLATFORM_NAME}','Mydsp',$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}','1546',$e_content);

                //$e_content = $e_content.$signatureVariable; 
                 if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);
                $e_content = str_replace('{MAIL}',$e_from,$e_content);

                echo $e_content;
                //myDSP / ERK or MyYeesshh
                $emailQueueData['eq_username'] = 'brunoTestMarch2021';
                $emailQueueData['eq_slug'] = 'campaign_paused_declined';
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
                // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
               // $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                addDataToEailQueue($emailQueueData);
            }
               echo "done";
               exit;
        }
              //========================new_advertiser_no_topup_17_days (index.php)=================================//
    if ($_GET['event'] == 'new_advertiser_no_topup_17_days'){
         echo "here";

        //C:\xampp1\htdocs\Mydspfull\_admz\campaigns_deny.php:
        //C:\xampp1\htdocs\Mydspfull\_admz\campaigns_pause.php:
        //C:\xampp1\htdocs\Mydspfull\api\callbacks\index.php

        $email_content_low_balance = getEmailContent('new_advertiser_no_topup_17_days');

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
                $e_content = str_replace('{ADVERTISER_NAME}','brunoTestMarch2021',$e_content);
                $e_content = str_replace('{PLATFORM_NAME}','Mydsp',$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}','1546',$e_content);

                //$e_content = $e_content.$signatureVariable; 
                 if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);

                echo $e_content;
                //myDSP / ERK or MyYeesshh
                $emailQueueData['eq_username'] = 'brunoTestMarch2021';
                $emailQueueData['eq_slug'] = 'campaign_paused_declined';
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
                // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
               // $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                addDataToEailQueue($emailQueueData);
            }
               echo "done";
        }

                //========================new_advertiser_no_topup_17_days (index.php)=================================//
    if ($_GET['event'] == 'advertiser_registration'){
         echo "here";

        //C:\xampp1\htdocs\Mydspfull\_admz\campaigns_deny.php:
        //C:\xampp1\htdocs\Mydspfull\_admz\campaigns_pause.php:
        //C:\xampp1\htdocs\Mydspfull\api\callbacks\index.php

        $email_content_low_balance = getEmailContent('advertiser_registration');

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
                $e_content = str_replace('{USERNAME}','brunoTestMarch2021',$e_content);
                $e_content = str_replace('{PLATFORM_NAME}','Mydsp',$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}','1546',$e_content);

                //$e_content = $e_content.$signatureVariable; 
                 if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{USER_LOGIN}','Test',$e_content);     
                $e_content = str_replace('{PASSWORD}','Test@123',$e_content);     
                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);

                echo $e_content;
                //myDSP / ERK or MyYeesshh
                $emailQueueData['eq_username'] = 'brunoTestMarch2021';
                $emailQueueData['eq_slug'] = 'campaign_paused_declined';
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
                // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
               // $emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                addDataToEailQueue($emailQueueData);
            }
               echo "done";
        }





    if ($_GET['event'] == 'new_advertiser_no_topup_7_days'){
         echo "here";
 //C:\xampp1\htdocs\Mydspfull\api\API_calls\API_AddToEmailQueue.php:
      $checkRecord = false;
     if(!$checkRecord){
            $balance_replenished_once = getEmailContent('new_advertiser_no_topup_7_days');
            $event = 'new_advertiser_no_topup_7_days';
        }else{
            $balance_replenished_once = getEmailContent('new_advertiser_no_topup_7_days');
             $event = 'new_advertiser_no_topup_7_days';
        }

            $emailQueueData = array();
            if($balance_replenished_once){
                $e_subject = $balance_replenished_once["e_subject"] ? $balance_replenished_once["e_subject"] : '';
                $e_content = $balance_replenished_once["e_content"];
                $e_from = $balance_replenished_once["e_from"] ? $balance_replenished_once["e_from"] : '';
                $e_from_name = $balance_replenished_once["e_from_name"];
                $e_bcc = $balance_replenished_once["e_bcc"];
                $e_from_name = $balance_replenished_once["e_from_name"] ? $balance_replenished_once["e_from_name"] : '';
                $e_reply_to = $balance_replenished_once["e_reply_to"] ? $balance_replenished_once["e_reply_to"] : '';

                $e_content = str_replace('{ADVERTISER_NAME}','brunoTestMarch2021',$e_content);
                $e_content = str_replace('{PLATFORM_NAME}','MYDSP',$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}','15046',$e_content);
                $e_content = str_replace('{AMOUNT}','50',$e_content);
                // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);
                if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }
                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{TOKEN_URL}','https://mydsp.yeesshh.com/test_email_templates.php?event=advertiser_confirmation',$e_content);     
                $e_content = str_replace('{ADVERTISER_NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{USERNAME}','brunoTestMarch2021',$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);
                echo $e_content;
                $emailQueueData['eq_username'] = 'brunoTestMarch2021';
                $emailQueueData['eq_slug'] = $event;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] ='fabricio@yeesshh.com';//swt.test2018@gmail.com
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;

                $check = addDataToEailQueue($emailQueueData);

            }

            echo "new_advertiser_no_topup_7_days";
            exit;
        } 


    if ($_GET['event'] == 'advertiser_confirmation'){
         echo "here";
 //C:\xampp1\htdocs\Mydspfull\api\API_calls\API_AddToEmailQueue.php:
      $checkRecord = false;
     if(!$checkRecord){
            $balance_replenished_once = getEmailContent('advertiser_confirmation');
            $event = 'advertiser_confirmation';
        }else{
            $balance_replenished_once = getEmailContent('advertiser_confirmation');
             $event = 'advertiser_confirmation';
        }

            $emailQueueData = array();
            if($balance_replenished_once){
                $e_subject = $balance_replenished_once["e_subject"] ? $balance_replenished_once["e_subject"] : '';
                $e_content = $balance_replenished_once["e_content"];
                $e_from = $balance_replenished_once["e_from"] ? $balance_replenished_once["e_from"] : '';
                $e_from_name = $balance_replenished_once["e_from_name"];
                $e_bcc = $balance_replenished_once["e_bcc"];
                $e_from_name = $balance_replenished_once["e_from_name"] ? $balance_replenished_once["e_from_name"] : '';
                $e_reply_to = $balance_replenished_once["e_reply_to"] ? $balance_replenished_once["e_reply_to"] : '';

                $e_content = str_replace('{ADVERTISER_NAME}','brunoTestMarch2021',$e_content);
                $e_content = str_replace('{PLATFORM_NAME}','MYDSP',$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}','15046',$e_content);
                $e_content = str_replace('{AMOUNT}','50',$e_content);
                // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);
                if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }
                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{TOKEN_URL}','https://mydsp.yeesshh.com/test_email_templates.php?event=advertiser_confirmation',$e_content);     
                $e_content = str_replace('{ADVERTISER_NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{USERNAME}','brunoTestMarch2021',$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);
                echo $e_content;
                $emailQueueData['eq_username'] = 'brunoTestMarch2021';
                $emailQueueData['eq_slug'] = $event;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] ='fabricio@yeesshh.com';//swt.test2018@gmail.com
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;

                $check = addDataToEailQueue($emailQueueData);

            }

            echo "advertiser_confirmation";
            exit;
        }     












     if ($_GET['event'] == 'new_advertiser_no_topup_48_hrs'){
         echo "here";
 //C:\xampp1\htdocs\Mydspfull\api\API_calls\API_AddToEmailQueue.php:
      $checkRecord = false;
     if(!$checkRecord){
            $balance_replenished_once = getEmailContent('new_advertiser_no_topup_48_hrs');
            $event = 'new_advertiser_no_topup_48_hrs';
        }else{
            $balance_replenished_once = getEmailContent('new_advertiser_no_topup_48_hrs');
             $event = 'new_advertiser_no_topup_48_hrsnew_advertiser_no_topup_48_hrs';
        }

            $emailQueueData = array();
            if($balance_replenished_once){
                $e_subject = $balance_replenished_once["e_subject"] ? $balance_replenished_once["e_subject"] : '';
                $e_content = $balance_replenished_once["e_content"];
                $e_from = $balance_replenished_once["e_from"] ? $balance_replenished_once["e_from"] : '';
                echo $e_from_name = $balance_replenished_once["e_from_name"];
                $e_bcc = $balance_replenished_once["e_bcc"];
                $e_from_name = $balance_replenished_once["e_from_name"] ? $balance_replenished_once["e_from_name"] : '';
                $e_reply_to = $balance_replenished_once["e_reply_to"] ? $balance_replenished_once["e_reply_to"] : '';

                $e_content = str_replace('{ADVERTISER_NAME}','brunoTestMarch2021',$e_content);
                $e_content = str_replace('{PLATFORM_NAME}','MYDSP',$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}','15046',$e_content);
                $e_content = str_replace('{AMOUNT}','50',$e_content);
                // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);
          

                if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{ADVERTISER_NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);

                echo $e_content;
         
                $emailQueueData['eq_username'] = 'brunoTestMarch2021';
                $emailQueueData['eq_slug'] = $event;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] ='fabricio@yeesshh.com';//swt.test2018@gmail.com
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;

                $check = addDataToEailQueue($emailQueueData);

            }

            echo "balance_replenished_once";
            exit;
        } 



















    if ($_GET['event'] == 'balance_replenished_once'){
         echo "here";
 //C:\xampp1\htdocs\Mydspfull\api\API_calls\API_AddToEmailQueue.php:
      $checkRecord = false;
     if(!$checkRecord){
            $balance_replenished_once = getEmailContent('balance_replenished_once');
            $event = 'balance_replenished_once';
        }else{
            $balance_replenished_once = getEmailContent('balance_replenished_once');
             $event = 'balance_replenished_once';
        }

            $emailQueueData = array();
            if($balance_replenished_once){
                $e_subject = $balance_replenished_once["e_subject"] ? $balance_replenished_once["e_subject"] : '';
                $e_content = $balance_replenished_once["e_content"];
                $e_from = $balance_replenished_once["e_from"] ? $balance_replenished_once["e_from"] : '';
                echo $e_from_name = $balance_replenished_once["e_from_name"];
                $e_bcc = $balance_replenished_once["e_bcc"];
                $e_from_name = $balance_replenished_once["e_from_name"] ? $balance_replenished_once["e_from_name"] : '';
                $e_reply_to = $balance_replenished_once["e_reply_to"] ? $balance_replenished_once["e_reply_to"] : '';

                $e_content = str_replace('{ADVERTISER_NAME}','brunoTestMarch2021',$e_content);
                $e_content = str_replace('{PLATFORM_NAME}','MYDSP',$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}','15046',$e_content);
                $e_content = str_replace('{AMOUNT}','50',$e_content);
                // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);
          

                if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);

                echo $e_content;
         
                $emailQueueData['eq_username'] = 'brunoTestMarch2021';
                $emailQueueData['eq_slug'] = $event;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] ='fabricio@yeesshh.com';//swt.test2018@gmail.com
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;

                $check = addDataToEailQueue($emailQueueData);

            }

            echo "balance_replenished_once";
        } 
        

   
	if ($_GET['event'] == 'payment_docusign_country'){
 
    //C:\xampp1\htdocs\Mydspfull\api\API_calls\API_AddToEmailQueue.php:
         $payment_email_mismatch = getEmailContent('payment_docusign_country');
           
            if($payment_email_mismatch){


                //$tmp=explode("-",$RESPONSES->CUSTOM);
                $inv_ID="15046";//(int)$tmp[0];//"35471";

                


                $e_subject = $payment_email_mismatch["e_subject"] ? $payment_email_mismatch["e_subject"] : '';
                $e_content = $payment_email_mismatch["e_content"];
                $e_from = $payment_email_mismatch["e_from"] ? $payment_email_mismatch["e_from"] : '';
                $e_from_name = $payment_email_mismatch["e_from_name"];
                $e_bcc = $payment_email_mismatch["e_bcc"];
                $e_cc = 'swt.test2018@gmail.com';
                $e_from_name = $payment_email_mismatch["e_from_name"] ? $payment_email_mismatch["e_from_name"] : '';
                $e_reply_to = $payment_email_mismatch["e_reply_to"] ? $payment_email_mismatch["e_reply_to"] : '';

                $e_content = str_replace('{PAYMENT_EMAIL}','swt.test2018@gmail.com',$e_content);
                $e_content = str_replace('{ADK_EMAIL}','swt.test2018@gmail.com',$e_content);
                $e_content = str_replace('{PLATFORM_NAME}','MyDSP',$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$inv_ID,$e_content);
                //$e_content = $e_content.$signatureVariable; 
                 if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content);
				}else if ( $e_from_name == 'Prashant'){
	                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
	                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
	                    $e_content = str_replace('{LINKEDIN}',' https://www.linkedin.com/in/prashant-suhasaria-486239157/',$e_content);		
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);
              echo $e_content;
                $emailQueueData['eq_username'] =  'brunoTestMarch2021';//$ADKUSER->name;
                $emailQueueData['eq_slug'] = 'payment_docusign_country';//@$RESPONSES->slug;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';//$ADKUSER->email;
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = $e_bcc;
                $emailQueueData['eq_cc_email'] ='swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                $emailQueueData['eq_platform'] = 'MyDSP';
                $check = addDataToEailQueue($emailQueueData);
    
            }

            echo"payment_docusign_country";
			exit;
    }
///////
	
	if($_GET['event'] == 'campaign_adult_traffic'){
		
		$emailQueueData=array();
		$adult_traffic = getEmailContent('campaign_adult_traffic');
		 $e_subject = $adult_traffic["e_subject"] ? $adult_traffic["e_subject"] : '';
                $e_content = $adult_traffic["e_content"];
                $e_from = $adult_traffic["e_from"] ? $adult_traffic["e_from"] : '';
                $e_from_name = $adult_traffic["e_from_name"];
                $e_bcc = $adult_traffic["e_bcc"];
                $e_from_name = $adult_traffic["e_from_name"] ? $adult_traffic["e_from_name"] : '';
                $e_reply_to = $adult_traffic["e_reply_to"] ? $adult_traffic["e_reply_to"] : '';

                $e_content = str_replace('{ADVERTISER_NAME}',$user,$e_content);
                // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);
          

                if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);
                $emailQueueData['eq_username'] = $user ;
                $emailQueueData['eq_slug'] = $event;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] ='fabricio@yeesshh.com';//swt.test2018@gmail.com
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                $check = addDataToEailQueue($emailQueueData);
	
	
	
	}

	
	
	

    



   if ($_GET['event'] == 'balance_replenished_top_up'){
 //C:\xampp1\htdocs\Mydspfull\api\API_calls\API_AddToEmailQueue.php:
      $checkRecord = false;
     if(!$checkRecord){
            $balance_replenished_once = getEmailContent('balance_replenished_top_up');
            $event = 'balance_replenished_top_up';
        }else{
            $balance_replenished_once = getEmailContent('balance_replenished_top_up');
             $event = 'balance_replenished_top_up';
        }

            $emailQueueData=array();
            if($balance_replenished_once){
                $e_subject = $balance_replenished_once["e_subject"] ? $balance_replenished_once["e_subject"] : '';
                $e_content = $balance_replenished_once["e_content"];
                $e_from = $balance_replenished_once["e_from"] ? $balance_replenished_once["e_from"] : '';
                $e_from_name = $balance_replenished_once["e_from_name"];
                $e_bcc = $balance_replenished_once["e_bcc"];
                $e_from_name = $balance_replenished_once["e_from_name"] ? $balance_replenished_once["e_from_name"] : '';
                $e_reply_to = $balance_replenished_once["e_reply_to"] ? $balance_replenished_once["e_reply_to"] : '';

                $e_content = str_replace('{ADVERTISER_NAME}','brunoTestMarch2021',$e_content);
                $e_content = str_replace('{PLATFORM_NAME}','MYDSP',$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}','15046',$e_content);
                $e_content = str_replace('{AMOUNT}','50',$e_content);
                // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);
                //$e_content = $e_content.$signatureVariable;
                 if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }
 
                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);
                echo $e_content;
                $emailQueueData['eq_username'] = 'brunoTestMarch2021';
                $emailQueueData['eq_slug'] = $event;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] ='fabricio@yeesshh.com';//swt.test2018@gmail.com
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;

                $check = addDataToEailQueue($emailQueueData);

            }

            echo "balance_replenished_Top_up";
        }    

//======================================   balance low =======================================//
        if ($_GET['event'] == 'balance_exceeded'){
// C:\xampp1\htdocs\Mydspfull\_admz\campaigns_deny.php:
//C:\xampp1\htdocs\Mydspfull\_admz\campaigns_pause.php:
//C:\xampp1\htdocs\Mydspfull\_admz\campaigns_pause.php:
//C:\xampp1\htdocs\Mydspfull\_cron_hubspot.php: 
//C:\xampp1\htdocs\Mydspfull\api\callbacks\index.php:


//$email_content_low_balance = getEmailContent('balance_low'); 
    $email_content_low_balance = getEmailContent('balance_exceeded'); 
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

        $e_content = str_replace('{PLATFORM_NAME}','Mydsp',$e_content);
        $e_content = str_replace('{PLATFORM_ACCOUNT_ID}','15046',$e_content);
        $e_content = str_replace('{USERNAME}','brunoTestMarch2021',$e_content);
        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);
        //$e_content = $e_content.$signatureVariable; 
         if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);
echo $e_content;
        $emailQueueData['eq_username'] = 'brunoTestMarch2021';
        $emailQueueData['eq_slug'] = 'balance_exceeded';
        $emailQueueData['eq_platform'] = 'MyDsp';
        $emailQueueData['eq_subject'] = $e_subject;
        $emailQueueData['eq_content'] = $e_content;
        //$emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
         $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
        // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
        $emailQueueData['eq_from_email'] = $e_from;
        $emailQueueData['eq_from_name'] = $e_from_name;
        $emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
        $emailQueueData['eq_reply_to_email'] = $e_reply_to;
        addDataToEailQueue($emailQueueData);
        echo "balance_exceeded";
        }  
    }              // CODE TO ADD BALANCE LOW EMAIL TO QUEUE : END
      
   if ($_GET['event'] == 'balance_low'){

    $email_content_low_balance = getEmailContent('balance_low'); 
    //$email_content_low_balance = getEmailContent('balance_exceeded');

    // C:\xampp1\htdocs\Mydspfull\_admz\campaigns_deny.php:
    //C:\xampp1\htdocs\Mydspfull\_admz\campaigns_pause.php:
    //C:\xampp1\htdocs\Mydspfull\_admz\campaigns_pause.php:
    //C:\xampp1\htdocs\Mydspfull\_cron_hubspot.php: 
    //C:\xampp1\htdocs\Mydspfull\api\callbacks\index.php:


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

        $e_content = str_replace('{PLATFORM_NAME}','Mydsp',$e_content);
        $e_content = str_replace('{CAMPAIGN_NAME}','CAMPAIGN1',$e_content);
        $e_content = str_replace('{PLATFORM_ACCOUNT_ID}','15046',$e_content);
        $e_content = str_replace('{ADVERTISER_NAME}','brunoTestMarch2021',$e_content);
        //$e_content = $e_content.$signatureVariable; 
         if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);        
                $e_content = str_replace('{MAIL}',$e_from,$e_content);
                $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);
        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);
echo $e_content;
        $emailQueueData['eq_username'] = 'brunoTestMarch2021';
        $emailQueueData['eq_slug'] = 'balance_low';
        $emailQueueData['eq_platform'] = 'MyDsp';
        $emailQueueData['eq_subject'] = $e_subject;
        $emailQueueData['eq_content'] = $e_content;
        //$emailQueueData['eq_to_email'] = $_POST['variables']['advertiser.email'];
         $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
        // $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
        $emailQueueData['eq_from_email'] = $e_from;
        $emailQueueData['eq_from_name'] = $e_from_name;
        $emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
        $emailQueueData['eq_reply_to_email'] = $e_reply_to;
        addDataToEailQueue($emailQueueData);
        echo "balance_low";
        }  
    }         
//================================ advertiser_suspended (users_deny.php)=====================================//
 if ($_GET['event'] == 'advertiser_suspended'){
    //C:\xampp1\htdocs\Mydspfull\_admz\users_deny.php:
      $email_content = getEmailContent('advertiser_suspended');
    if($email_content){
        $e_subject = $email_content["e_subject"] ? $email_content["e_subject"] : '';
        $e_content = $email_content["e_content"];
        $e_from = $email_content["e_from"] ? $email_content["e_from"] : '';
        $e_from_name = $email_content["e_from_name"];
        $e_bcc = $email_content["e_bcc"];
        $e_from_name = $email_content["e_from_name"] ? $email_content["e_from_name"] : '';
        $e_reply_to = $email_content["e_reply_to"] ? $email_content["e_reply_to"] : '';
        $e_content = str_replace('{USERNAME}','brunoTestMarch2021',$e_content);
        $e_content = str_replace('{PLATFORM_NAME}','Mydsp',$e_content);
        $e_content = str_replace('{PLATFORM_ACCOUNT_ID}','15046',$e_content);
       //$e_content = $e_content.$signatureVariable; 
        if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);
echo $e_content;
        // $e_content = str_replace('{USERNAME}',$username,$e_content);
        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

        $emailQueueData['eq_username'] = 'brunoTestMarch2021';
        $emailQueueData['eq_slug'] = 'advertiser_suspended';
        $emailQueueData['eq_subject'] = $e_subject;
        $emailQueueData['eq_content'] = $e_content;
        $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
        $emailQueueData['eq_from_email'] = $e_from;
        $emailQueueData['eq_from_name'] = $e_from_name;
        $emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
        $emailQueueData['eq_reply_to_email'] = $e_reply_to;
        addDataToEailQueue($emailQueueData);
    }
    echo "okay";
}


    //========================campaign_paused_declined (index.php)=================================//
   
// ================================payment_email_mismatch payment_email_country(\api\API_calls\API_AddToEmailQueue.php:)======//
//C:\xampp1\htdocs\Mydspfull\api\API_calls\API_AddToEmailQueue.php:

        if ($_GET['event'] == 'payment_email_mismatch'){
         $payment_email_mismatch = getEmailContent('payment_email_mismatch');
           
            if($payment_email_mismatch){

                //$tmp=explode("-",$RESPONSES->CUSTOM);
                $inv_ID="15046";//(int)$tmp[0];//"35471";
                $e_subject = $payment_email_mismatch["e_subject"] ? $payment_email_mismatch["e_subject"] : '';
                $e_content = $payment_email_mismatch["e_content"];
                $e_from = $payment_email_mismatch["e_from"] ? $payment_email_mismatch["e_from"] : '';
                $e_from_name = $payment_email_mismatch["e_from_name"];
                $e_bcc = $payment_email_mismatch["e_bcc"];
                $e_cc = 'swt.test2018@gmail.com';
                $e_from_name = $payment_email_mismatch["e_from_name"] ? $payment_email_mismatch["e_from_name"] : '';
                $e_reply_to = $payment_email_mismatch["e_reply_to"] ? $payment_email_mismatch["e_reply_to"] : '';

                $e_content = str_replace('{PAYMENT_EMAIL}','swt.test2018@gmail.com',$e_content);
                $e_content = str_replace('{ADK_EMAIL}','swt.test2018@gmail.com',$e_content);
                $e_content = str_replace('{PLATFORM_NAME}','MyDSP',$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$inv_ID,$e_content);
                //$e_content = $e_content.$signatureVariable; 
                 if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);
                echo $e_content;
              
                $emailQueueData['eq_username'] =  'brunoTestMarch2021';//$ADKUSER->name;
                $emailQueueData['eq_slug'] = 'payment_email_mismatch';//@$RESPONSES->slug;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';//$ADKUSER->email;
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = $e_bcc;
                $emailQueueData['eq_cc_email'] ='swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                $emailQueueData['eq_platform'] = 'MyDSP';
                $check = addDataToEailQueue($emailQueueData);
    
            }

            echo"payment_email_mismatch";
    }
// ================================payment_email_mismatch payment_email_country(\api\API_calls\API_AddToEmailQueue.php:)======//

    //C:\xampp1\htdocs\Mydspfull\api\API_calls\API_AddToEmailQueue.php:


        if ($_GET['event'] == 'payment_email_country'){
         $payment_email_mismatch = getEmailContent('payment_email_country');
           
            if($payment_email_mismatch){


                //$tmp=explode("-",$RESPONSES->CUSTOM);
                $inv_ID="15046";//(int)$tmp[0];//"35471";

                


                $e_subject = $payment_email_mismatch["e_subject"] ? $payment_email_mismatch["e_subject"] : '';
                $e_content = $payment_email_mismatch["e_content"];
                $e_from = $payment_email_mismatch["e_from"] ? $payment_email_mismatch["e_from"] : '';
                $e_from_name = $payment_email_mismatch["e_from_name"];
                $e_bcc = $payment_email_mismatch["e_bcc"];
                $e_cc = 'swt.test2018@gmail.com';
                $e_from_name = $payment_email_mismatch["e_from_name"] ? $payment_email_mismatch["e_from_name"] : '';
                $e_reply_to = $payment_email_mismatch["e_reply_to"] ? $payment_email_mismatch["e_reply_to"] : '';

                $e_content = str_replace('{PAYMENT_EMAIL}','swt.test2018@gmail.com',$e_content);
                $e_content = str_replace('{ADK_EMAIL}','swt.test2018@gmail.com',$e_content);
                $e_content = str_replace('{PLATFORM_NAME}','MyDSP',$e_content);
                $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$inv_ID,$e_content);
                //$e_content = $e_content.$signatureVariable; 
                 if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);
              echo $e_content;
                $emailQueueData['eq_username'] =  'brunoTestMarch2021';//$ADKUSER->name;
                $emailQueueData['eq_slug'] = 'payment_email_country';//@$RESPONSES->slug;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';//$ADKUSER->email;
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = $e_bcc;
                $emailQueueData['eq_cc_email'] ='swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                $emailQueueData['eq_platform'] = 'MyDSP';
                $check = addDataToEailQueue($emailQueueData);
    
            }

            echo"payment_email_country";
    }



if ($_GET['event'] == 'email_attempt_exceeded'){

        //C:\xampp1\htdocs\Mydspfull\mailchimp\_cron_send_emails.php:
         $payment_email_mismatch = getEmailContent('email_attempt_exceeded');
            if($payment_email_mismatch){


                //$tmp=explode("-",$RESPONSES->CUSTOM);
                $inv_ID="15046";//(int)$tmp[0];//"35471";

                


                $e_subject = $payment_email_mismatch["e_subject"] ? $payment_email_mismatch["e_subject"] : '';
                $e_content = $payment_email_mismatch["e_content"];
                $e_from = $payment_email_mismatch["e_from"] ? $payment_email_mismatch["e_from"] : '';
                $e_from_name = $payment_email_mismatch["e_from_name"];
                $e_bcc = $payment_email_mismatch["e_bcc"];
                $e_cc = 'swt.test2018@gmail.com';
                $e_from_name = $payment_email_mismatch["e_from_name"] ? $payment_email_mismatch["e_from_name"] : '';
                $e_reply_to = $payment_email_mismatch["e_reply_to"] ? $payment_email_mismatch["e_reply_to"] : '';

                $e_content = str_replace('{QUEUE_ID}','70281',$e_content);
                $e_content = str_replace('{TIMES}','5',$e_content);
                $e_content = str_replace('{SUBJECT}','.Email Sent Failed !',$e_content);
                $e_content = str_replace('{ADV_EMAIL}','swt.test2018@gmail.com',$e_content);
                //$e_content = $e_content.$signatureVariable; 
                 if( $e_from_name == 'Dennis'){
                    $e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
                }else if ( $e_from_name == 'Tanya'){
                    $e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
                }else{
                    $e_content = str_replace('{JOBTITLE}','',$e_content); 
                    $e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
                    $e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
                }

                $e_content = str_replace('{NAME}',$e_from_name,$e_content);     
                $e_content = str_replace('{MAIL}',$e_from,$e_content);
              echo $e_content;
                $emailQueueData['eq_username'] =  'brunoTestMarch2021';//$ADKUSER->name;
                $emailQueueData['eq_slug'] = 'email_attempt_exceeded';//@$RESPONSES->slug;
                $emailQueueData['eq_subject'] = $e_subject;
                $emailQueueData['eq_content'] = $e_content;
                $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';//$ADKUSER->email;
                $emailQueueData['eq_from_email'] = $e_from;
                $emailQueueData['eq_from_name'] = $e_from_name;
                $emailQueueData['eq_bcc_email'] = $e_bcc;
                $emailQueueData['eq_cc_email'] ='swt.test2018@gmail.com';
                $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                $emailQueueData['eq_platform'] = 'MyDSP';
                $check = addDataToEailQueue($emailQueueData);
    
            }

            echo"email_attempt_exceeded";
    }


 
 
 ?>               