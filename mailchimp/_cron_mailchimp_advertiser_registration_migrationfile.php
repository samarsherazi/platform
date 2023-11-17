<?php
  
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  date_default_timezone_set('America/Los_Angeles');
  require_once 'mailchimpApi_migrationfile.php';

    $con = connection_db();

    $advertiser_registration_rows = mysqli_query($con, "SELECT `users`.*, `users`.id as user_id FROM `users` WHERE `users`.`status` = 'Active' AND `users`.`username` NOT IN(SELECT `log_emails_sent_migrate`.`username` FROM `log_emails_sent_migrate` WHERE `log_emails_sent_migrate`.`event` = 'advertiser_registration')");
    $i = 0;
    if($advertiser_registration_rows){
        while($each_advertiser=mysqli_fetch_assoc($advertiser_registration_rows)){

                  sendTransactionalMessage('advertiser_registration', $each_advertiser['user_id'], $each_advertiser);
           $i++;

        }
        echo $i;
      }
?>