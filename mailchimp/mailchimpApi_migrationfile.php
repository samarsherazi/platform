<?php
  require_once 'vendor/autoload_migrationfile.php';
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  date_default_timezone_set('America/Los_Angeles');

    function connection_db(){
        $ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
        $con = mysqli_connect("$ho", "$ur", "$ps", "$db_name");

        // Check connection
        if (mysqli_connect_errno()) {
          return false;
        }
        else{
          return $con;
        }
      }
   

    function sendTransactionalMessage($email_slug, $user, $other_data){
        
        $platform = 'myDSP'; //For now it is fixed later it will be from variable.
        $email_content = getEmailContent($email_slug);
        $userData = getUserDetail($user);
        $amount = $token = $campaign_name = '';

        if($email_slug == "advertiser_confirmation"){
          $token = $userData["token"] ? $userData["token"] : '';
        }elseif($email_slug == "balance_exceeded"){
         
        }elseif($email_slug == "balance_low"){
         
        }elseif($email_slug == "advertiser_suspended"){
         
        }elseif($email_slug == "campaign_approved"){
          $campaign_name = $other_data["title"] ? $other_data["title"] : '';
        }elseif($email_slug == "campaign_paused_declined"){
          
        }elseif($email_slug == "balance_replenished_top_up"){
          $amount = $other_data["amount"] ? $other_data["amount"] : '';
        }elseif($email_slug == "balance_replenished_once"){
          
        }else{
          $campaignData = getCampaignDetail($userData, $other_data);
        }
               
        
     if($email_content){
        
        $f_name = $userData["f_name"] ? $userData["f_name"] : '';
        $l_name = $userData["l_name"] ? $userData["l_name"] : '';
        $user_f_l_name = $f_name.' '.$l_name;
        $user_f_l_name_chk = $f_name.$l_name;

        $f_name = $f_name ? $f_name : $userData["usrname"];
        $l_name = $l_name ? $l_name : $userData["usrname"];

        $user_f_l_name = $user_f_l_name_chk ? $user_f_l_name : $userData["usrname"];

        $to_email = $userData["email"];

        $e_subject = $email_content["e_subject"] ? $email_content["e_subject"] : '';
        $e_content = $email_content["e_content"];
        $e_from = $email_content["e_from"] ? $email_content["e_from"] : '';
        $e_from_name = $email_content["e_from_name"];
        $e_bcc = $email_content["e_bcc"];
        $e_from_name = $email_content["e_from_name"] ? $email_content["e_from_name"] : '';
        $e_reply_to = $email_content["e_reply_to"] ? $email_content["e_reply_to"] : '';
        

        $e_content = str_replace('{USERNAME}',$user_f_l_name,$e_content);
        $e_content = str_replace('{ADVERTISER_NAME}',$user_f_l_name,$e_content);
        $e_content = str_replace('{F_NAME}',$f_name,$e_content);
        $e_content = str_replace('{L_NAME}',$l_name,$e_content);
        $e_content = str_replace('{USER_EMAIL}',$to_email,$e_content);
        if(isset($campaign_name) && !empty($campaign_name)){
          $e_content = str_replace('{CAMPAIGN_NAME}',$campaign_name,$e_content);
        }
        $e_content = str_replace('{PLATFORM_NAME}',$user_f_l_name,$e_content);
        if(isset($token) && !empty($token)){
          $e_content = str_replace('{TOKEN}',$token,$e_content);
        }
        if(isset($amount) && !empty($amount)){
          $e_content = str_replace('{AMOUNT}',$amount,$e_content);
        }
        $e_content = str_replace('{DATE}',date('Y/m/d H:i:s'),$e_content);


        $e_bcc_arr = explode(',', $e_bcc);
        $to_email = "swt.test2018@gmail.com";

        $to_bcc_address_arr[] =  array (
          'email' => $to_email,
          'name' => $user_f_l_name,
          'type' => 'to',
        );

        foreach ($e_bcc_arr as $e_bcc_val) {
          $to_bcc_address_arr[] = array (
            'email' => $e_bcc_val,
            'name' => '',
            'type' => 'bcc',
          );
        }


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

echo "<pre>";
print_r($body);
echo "</pre>";
echo "<br>";
die("TESTING...");

        $sendEmailStatus = sendMailchimpEmail($body);

        if($sendEmailStatus){
            $logContent['platform'] = $platform;
            $logContent['event'] = $email_slug;
            $logContent['api_response'] = $sendEmailStatus;
            logEmailsSent($logContent, $user);
            return true;
        }else{
          return false;
        }

     }else{
        return false;
     }

    }

/*    function getEmailContent($email_slug){
        $con = connection_db();
        $sql = "SELECT * FROM `transactional_email_content_migrate` WHERE `e_slug`='$email_slug' LIMIT 1";

        if ($records = mysqli_query($con, $sql)) {
            $records = mysqli_fetch_assoc($records);
            return $records;
        }else{
            return false;
        }
      
    }*/

    function getUserDetail($user_id){
        $con = connection_db();
        $sql = "SELECT `users`.*, `users`.id as user_id, `users`.username as usrname, `users_profile`.* FROM `users` LEFT JOIN `users_profile` ON `users`.`username`=`users_profile`.`username` WHERE `users`.`id`='$user_id' LIMIT 1";
        
        if ($records = mysqli_query($con, $sql)) {
            $records = mysqli_fetch_assoc($records);
            return $records;
        }else{
          return false;
        }    
           
    }

    function getCampaignDetail($userData, $other_data){
        $con = connection_db();
        $sql = "SELECT * FROM `campaigns_migrate` WHERE `campaigns_migrate`.`username`='$userData[usrname]' LIMIT 1";
        
        if ($records = mysqli_query($con, $sql)) {
            $records = mysqli_fetch_assoc($records);
            return $records;
        }else{
          return false;
        }    
           
    }

    function logEmailsSent($logContent, $user){
        $con = connection_db();
        $sql = "INSERT INTO `log_emails_sent_migrate` (`platform`, `username`, `event`, `api_response`, `status`) VALUES ('$logContent[platform]','$user[usrname]','$logContent[event]','$ $logContent[api_response], '1')";

        if ($last_id = mysqli_query($con, $sql)) {
            return true;
        }else{
          return false;
        }
           
    }

    function sendMailchimpEmail($body){

        $mailchimp = new MailchimpTransactional\ApiClient();
        $mailchimp->setApiKey('jeoTMckM1M2aLszMc-Cw1w');

        //$response = $mailchimp->messages->send(["message" => $body]);
        $response = $mailchimp->users->ping();

        if(isset($response) && !empty($response)){
          $status = $response[0][status];

          if($status == 'sent' ){
              return $response;
          }else{
              $fp =  fopen(__DIR__.'/logs/mailchimp_tracking.log', 'a');
              fwrite($fp, PHP_EOL ."______________________".date('Y-m-d H:i:s')."_____________________________".PHP_EOL );
              fwrite($fp, "FUNCTION NAME : sendMailchimpEmail".PHP_EOL );
              fwrite($fp, "OUTPUT :".print_r($response,true).PHP_EOL );
              fwrite($fp, "DATA :".print_r($body,true).PHP_EOL );
              fwrite($fp, "status :".print_r($status,true).PHP_EOL );
              fclose($fp);
              return false;
          }

        }else{
            $fp =  fopen(__DIR__.'/logs/mailchimp_tracking.log', 'a');
            fwrite($fp, PHP_EOL ."______________________".date('Y-m-d H:i:s')."_____________________________".PHP_EOL );
            fwrite($fp, "FUNCTION NAME : sendMailchimpEmail".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($response,true).PHP_EOL );
            fwrite($fp, "DATA :".print_r($body,true).PHP_EOL );
            fclose($fp);
            return false;
        }
        


              

    }
?>