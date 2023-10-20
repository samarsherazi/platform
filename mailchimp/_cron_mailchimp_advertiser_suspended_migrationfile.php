<?php
  
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  date_default_timezone_set('America/Los_Angeles');
  require_once 'mailchimpApi_migrationfile.php';

    $con = connection_db();

    $advertiser_suspended_rows = mysqli_query($con, "SELECT `users`.*, `users`.id AS user_id FROM `users` WHERE `users`.`status` IN ('Banned','Deleted') AND `users`.`username` NOT IN( SELECT `log_emails_sent_migrate`.`username` FROM `log_emails_sent_migrate` WHERE `log_emails_sent_migrate`.`event` = 'advertiser_suspended') ");
    $i = 0;
    if($advertiser_suspended_rows){
        while($each_advertiser=mysqli_fetch_assoc($advertiser_suspended_rows)){

                  sendTransactionalMessage('advertiser_suspended', $each_advertiser['user_id'], $each_advertiser);
           $i++;


        }
        echo $i;
      }
?>