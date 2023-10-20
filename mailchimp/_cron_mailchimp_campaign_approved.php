<?php
  
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  date_default_timezone_set('America/Los_Angeles');
  require_once 'mailchimpApi.php';

    $con = connection_db();

    $campaign_approved_rows = mysqli_query($con, "SELECT `campaigns`.`id` AS campaign_id, `campaigns`.`username` AS campaign_usrname, `campaigns`.`title`, `users`.`id` AS user_id FROM `campaigns` LEFT JOIN `users` ON `campaigns`.`username`=`users`.`username` WHERE `campaigns`.`status` = 'Active' AND `campaigns`.`previous_status` ='Pending' AND `campaigns`.`id` NOT IN(SELECT `log_emails_sent`.`cam_tran_id` FROM `log_emails_sent` WHERE `log_emails_sent`.`event` = 'campaign_approved')");
    $i = 0;
    if($campaign_approved_rows){
      while($each_advertiser=mysqli_fetch_assoc($campaign_approved_rows)){

                sendTransactionalMessage('campaign_approved', $each_advertiser['user_id'], $each_advertiser);
         $i++;

      }
      echo $i;
    }
?>