<?php
  
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  date_default_timezone_set('America/Los_Angeles');
  require_once 'mailchimpApi.php';

    $con = connection_db();

    $advertiser_campaign_paused_declined_rows = mysqli_query($con, "SELECT `campaigns`.`id` as campaign_id, `campaigns`.`username` as campaign_usrname, `campaigns`.`title`, `users`.`id` AS user_id FROM `campaigns` LEFT JOIN `users` ON `campaigns`.`username`=`users`.`username` WHERE `campaigns`.`status` IN ('Paused', 'Denied') AND `campaigns`.`id` NOT IN(SELECT `log_emails_sent`.`cam_tran_id` FROM `log_emails_sent` WHERE `log_emails_sent`.`event` = 'campaign_paused_declined')");
    $i = 0;
    if($advertiser_campaign_paused_declined_rows){
        while($each_advertiser=mysqli_fetch_assoc($advertiser_campaign_paused_declined_rows)){

                  sendTransactionalMessage('campaign_paused_declined', $each_advertiser['user_id'], $each_advertiser);
           $i++;

        }
        echo $i;
      }
    
?>