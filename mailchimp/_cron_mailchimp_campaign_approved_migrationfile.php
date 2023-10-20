<?php
  
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  date_default_timezone_set('America/Los_Angeles');
  require_once 'mailchimpApi_migrationfile.php';

    $con = connection_db();

    $campaign_approved_rows = mysqli_query($con, "SELECT `campaigns_migrate`.`id` AS campaign_id, `campaigns_migrate`.`username` AS campaign_usrname, `campaigns_migrate`.`title`, `users`.`id` AS user_id FROM `campaigns_migrate` LEFT JOIN `users` ON `campaigns_migrate`.`username`=`users`.`username` WHERE `campaigns_migrate`.`status` = 'Active' AND `campaigns_migrate`.`previous_status` ='Pending' AND `campaigns_migrate`.`id` NOT IN(SELECT `log_emails_sent_migrate`.`cam_tran_id` FROM `log_emails_sent_migrate` WHERE `log_emails_sent_migrate`.`event` = 'campaign_approved')");
    $i = 0;
    if($campaign_approved_rows){
      while($each_advertiser=mysqli_fetch_assoc($campaign_approved_rows)){

                sendTransactionalMessage('campaign_approved', $each_advertiser['user_id'], $each_advertiser);
         $i++;

      }
      echo $i;
    }
?>