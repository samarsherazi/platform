<?

set_time_limit(0);
date_default_timezone_set('America/Los_Angeles');
require_once '_admz/helper.php';
require_once 'function.php';

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");

$user = base64_decode($_COOKIE['PuTlogged']);

   $currentDate = date('Y-m-d');
   $threeMonthsDate = date('Y-m-d', strtotime("-15 days", strtotime($currentDate)));
   $compareDate_7Days = str_replace("-", "", $threeMonthsDate);

   $eightdaysbeforeDate = date('Y-m-d', strtotime("-8 days", strtotime($currentDate)));
   $compareDate_8Days = str_replace("-", "", $eightdaysbeforeDate);

   $compareDate_7Days_yess = $threeMonthsDate.'_'.$eightdaysbeforeDate;


	//adding a WL for advertisers
	$sql_wl_advertisers = " advertiser not in (11413) and";
   
   $sql_low_spend = "SELECT SUM(rpm) as t ,campaign,advertiser FROM views_total_light_adn WHERE campaign in(SELECT `id` FROM `campaigns` WHERE date(`last_updated`) < DATE_SUB(CURDATE(), INTERVAL 21 DAY)) and  $sql_wl_advertisers date between ".$compareDate_7Days." AND ".$compareDate_8Days." GROUP BY campaign HAVING t < 1";
   echo "$sql_low_spend <br>";
   $getDspCampaignClicks = mysql_query($sql_low_spend);


           

   /* $dspCamp = mysql_fetch_assoc($getDspCampaignClicks); */
      while($row = mysql_fetch_assoc($getDspCampaignClicks))
      {

            if($row['t'] < 1){
            $campaign_id = $row['campaign'];

            $sql = "update campaigns set status = 'Paused' , previous_status = 'Active' , last_user_edit = 'Cron low spend'  WHERE id = $campaign_id AND status = 'Active' AND last_updated > $eightdaysbeforeDate";

            mysql_query($sql,$link);

              if( mysql_affected_rows($link) > 0 ){

               
                  $advertiser_id = $row['advertiser'];  
                  $getDspadvertisr_email = mysql_query("SELECT *  FROM users  WHERE id = $advertiser_id");
                  $row1 = mysql_fetch_assoc($getDspadvertisr_email);
                  $getDspadvertisr_campaign_details = mysql_query("SELECT *  FROM campaigns  WHERE id = $campaign_id");
                  $row2 = mysql_fetch_assoc($getDspadvertisr_campaign_details);
                  $username = $row1['username'];
                  $useremail = $row1['email'];
                  $campaign_name = $row2['title'];
                  $email_content_paused = getEmailContent('low_spend_auto_paused_email_content');
               
                  $e_subject = $email_content_paused["e_subject"] ? $email_content_paused["e_subject"] : '';
                  $e_content = $email_content_paused["e_content"];
                  $e_from = $email_content_paused["e_from"] ? $email_content_paused["e_from"] : '';
                  $e_from_name = $email_content_paused["e_from_name"];
                  $e_bcc = $email_content_paused["e_bcc"];
                  $e_from_name = $email_content_paused["e_from_name"] ? $email_content_paused["e_from_name"] : '';
                  $e_reply_to = $email_content_paused["e_reply_to"] ? $email_content_paused["e_reply_to"] : '';
                   
                  $e_content = str_replace('{ADVERTISER_NAME}', $username,$e_content);
                  $e_content = str_replace('{CAMPAIGN_NAME}', $campaign_name,$e_content);
                  $e_content = str_replace('{CAMPAIGN_ID}', $campaign_id,$e_content);
                  $equsername = $currentDate.'_'.$campaign_id.'_'.$advertiser_id;
                  $emailQueueData['eq_username'] =  $equsername;
                  $emailQueueData['eq_slug'] = 'low_spend_auto_paused_email_content';
                  $emailQueueData['eq_subject'] = $e_subject;
                  $emailQueueData['eq_content'] = $e_content;
                  $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';
                  $emailQueueData['eq_from_name'] = $e_from_name;
                  $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                  $emailQueueData['eq_campaign_id'] = $campaign_id;
                  addDataToEailQueue($emailQueueData);
               } else {
                    echo '<pre>';
                    echo 'mydsp no campaign update';
                }
            
            } else {
                echo 'mydsp all updated';
            }

      }

       /* Yeessshhh */

echo '<pre>';
       

    $yeesshhToken  =  creatToken();
    $userYesshh = httpGet("https://login.yeesshh.com/admin/api/AdvertiserReports/advertiser,campaign?filters=date:$compareDate_7Days_yess&range=0-200&token=$yeesshhToken");

    $campaign_id = array();

    foreach ($userYesshh->response->list as $key => $value) {


      if($value->adv_cost < 1){
         $campaign_id[] = $value->campaign_id;
      }
   }
   $total_campaing_paused = implode(",",$campaign_id);


   $offerYesshh = httpGet("https://login.yeesshh.com/admin/api/Campaign/$total_campaing_paused?token=$yeesshhToken");
   foreach ($offerYesshh->response as $key => $value) {



        if ( $value->is_active ) {

            /* Get Campaign Create timestamp */

            $d = DateTime::createFromFormat('Y-m-d H:i:s', $value->timestamp);
            if ($d === false) {
                die("Incorrect date string");
            } else {
                $campaign_created_date = $d->getTimestamp();
            }

            /* Get Date older than 21 days timestamp */

            $older_then_21_days = date('Y-m-d H:i:s', strtotime("-21 days", strtotime($currentDate)));

            $older_then_21_days = DateTime::createFromFormat('Y-m-d H:i:s', $older_then_21_days);
            if ($older_then_21_days === false) {
                die("Incorrect date string");
            } else {
                $older_then_21_days = $older_then_21_days->getTimestamp();
            }

            $campaign_id = $value->id;

            /* Check campgain is created older than 21 days */
            
            if($campaign_created_date < $older_then_21_days){

                print_r($campaign_id);

                $advertiser_id = $value->advertiser_id;
                $campaign_id = $value->id;
                $campaign_name = $value->name;
                $data['is_active'] = false;
                $offerYesshh1 = httpPut("https://login.yeesshh.com/admin/api/Campaign/$campaign_id?token=$yeesshhToken", $data);
                echo "adk cid: $campaign_id <br>";
                if($offerYesshh1->status == 'OK'){
                   $userYesshhq = httpGet("https://login.yeesshh.com/admin/api/Advertiser/$advertiser_id?token=$yeesshhToken");

                   foreach ($userYesshhq->response as $key1 => $value1) {

                      $advertiser_email = $value1->email;
                      $campaign_id;
                      $campaign_name;
                      $advertiser_name = $value1->name;

                      $email_content_paused = getEmailContent('low_spend_auto_paused_email_content');
                   
                      $e_subject = $email_content_paused["e_subject"] ? $email_content_paused["e_subject"] : '';
                      $e_content = $email_content_paused["e_content"];
                      $e_from = $email_content_paused["e_from"] ? $email_content_paused["e_from"] : '';
                      $e_from_name = $email_content_paused["e_from_name"];
                      $e_bcc = $email_content_paused["e_bcc"];
                      $e_from_name = $email_content_paused["e_from_name"] ? $email_content_paused["e_from_name"] : '';
                      $e_reply_to = $email_content_paused["e_reply_to"] ? $email_content_paused["e_reply_to"] : '';

                      $e_content = str_replace('{ADVERTISER_NAME}', $advertiser_name,$e_content);
                      $e_content = str_replace('{CAMPAIGN_NAME}', $campaign_name,$e_content);
                      $e_content = str_replace('{CAMPAIGN_ID}', $campaign_id,$e_content);

                      $equsername = $currentDate.'_'.$campaign_id.'_'.$advertiser_id;
                      $emailQueueData['eq_username'] =  $equsername;              
                      $emailQueueData['eq_slug'] = 'low_spend_auto_paused_email_content';
                      $emailQueueData['eq_subject'] = $e_subject;
                      $emailQueueData['eq_content'] = $e_content;
                      $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';//$advertiser_email;
                      $emailQueueData['eq_from_name'] = $e_from_name;
                      $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                      $emailQueueData['eq_campaign_id'] = $campaign_id;
                      addDataToEailQueue($emailQueueData);
                      echo '<pre>';
                      echo 'emailsent';
                   }
                  
                } else {
                     echo '<pre>';
                        echo 'dsp no campaign update';
                }

            } else {
                echo '<pre>';
                echo 'dsp campaign id'. $campaign_id .' is created before than 21 days';
            }
            
        }  else {
                 echo '<pre>';
                    echo 'dsp no campaign found';
            }
   }

 


   /* eureekkaa */

    $eurreekkaToken  =  creatTokenEurreekka();
    echo '<pre>';
    echo $compareDate_7Days_yess;

    $eurreekkaYesshh = httpGet("https://login.eureekkaa.com/admin/api/AdvertiserReports/advertiser,campaign?filters=date:$compareDate_7Days_yess&range=0-2000&token=$eurreekkaToken");

    $campaign_id = array();

    


    foreach ($eurreekkaYesshh->response->list as $key => $value) {
      if($value->adv_cost < 1){
         $campaign_id[] = $value->campaign_id;
      }
   }
   $total_campaing_paused = implode(",",$campaign_id);



   $offereurreekka = httpGet("https://login.eureekkaa.com/admin/api/Campaign/$total_campaing_paused?token=$eurreekkaToken");

   foreach ($offereurreekka->response as $key => $value) {
        if ( $value->is_active ) {

            $d = DateTime::createFromFormat('Y-m-d H:i:s', $value->timestamp);
            if ($d === false) {
                die("Incorrect date string");
            } else {
                $campaign_created_date = $d->getTimestamp();
            }

            $older_then_21_days = date('Y-m-d H:i:s', strtotime("-21 days", strtotime($currentDate)));

            $older_then_21_days = DateTime::createFromFormat('Y-m-d H:i:s', $older_then_21_days);
            if ($older_then_21_days === false) {
                die("Incorrect date string");
            } else {
                $older_then_21_days = $older_then_21_days->getTimestamp();
            }

            $campaign_id = $value->id;

            if($campaign_created_date < $older_then_21_days){

                $advertiser_id = $value->advertiser_id;
                $campaign_id = $value->id;
                $campaign_name = $value->name;
                $data['is_active'] = false;
                $offereurreekka1 = httpPut("https://login.eureekkaa.com/admin/api/Campaign/$campaign_id?token=$eurreekkaToken", $data);
                
                if($offereurreekka1->status == 'OK'){
                   $usereurreekka = httpGet("https://login.eureekkaa.com/admin/api/Advertiser/$advertiser_id?token=$eurreekkaToken");

                   echo $campaign_id;


                   foreach ($usereurreekka->response as $key1 => $value1) {

                      $advertiser_email = $value1->email;
                      $campaign_id;
                      $campaign_name;
                      $advertiser_name = $value1->name;

                      $email_content_paused = getEmailContent('low_spend_auto_paused_email_content');
                   
                      $e_subject = $email_content_paused["e_subject"] ? $email_content_paused["e_subject"] : '';
                      $e_content = $email_content_paused["e_content"];
                      $e_from = $email_content_paused["e_from"] ? $email_content_paused["e_from"] : '';
                      $e_from_name = $email_content_paused["e_from_name"];
                      $e_bcc = $email_content_paused["e_bcc"];
                      $e_from_name = $email_content_paused["e_from_name"] ? $email_content_paused["e_from_name"] : '';
                      $e_reply_to = $email_content_paused["e_reply_to"] ? $email_content_paused["e_reply_to"] : '';

                      $e_content = str_replace('{ADVERTISER_NAME}', $advertiser_name,$e_content);
                      $e_content = str_replace('{CAMPAIGN_NAME}', $campaign_name,$e_content);
                      $e_content = str_replace('{CAMPAIGN_ID}', $campaign_id,$e_content);
                      
                      $equsername = $currentDate.'_'.$campaign_id.'_'.$advertiser_id;
                      $emailQueueData['eq_username'] =  $equsername;              
                      $emailQueueData['eq_slug'] = 'low_spend_auto_paused_email_content';
                      $emailQueueData['eq_subject'] = $e_subject;
                      $emailQueueData['eq_content'] = $e_content;
                      $emailQueueData['eq_to_email'] = 'fabricio@yeesshh.com';//$advertiser_email;
                      $emailQueueData['eq_from_name'] = $e_from_name;
                      $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                      $emailQueueData['eq_campaign_id'] = $campaign_id;
                      addDataToEailQueue($emailQueueData);
                      echo '<pre>';
                      echo 'erk emailsent';
                   }
                  
                }
            } else {
                echo '<pre>';
                echo 'erk campaign no '.$campaign_id.' is older then 21 days';
            }

        }  else {
            echo '<pre>';
            echo 'erk no campaign found';
        }
    }
   
?>