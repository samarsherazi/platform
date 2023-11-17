<?php
  
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  date_default_timezone_set('America/Los_Angeles');
  require_once 'mailchimpApi.php';

    $con = connection_db();

    $advertiser_registration_rows = mysqli_query($con, "SELECT `users`.*, `users`.id as user_id FROM `users` LIMIT 30");

    $i = 0;
    while($each_advertiser=mysqli_fetch_assoc($advertiser_registration_rows)){
          echo "<pre>";
          print_r($each_advertiser);
      $sql = "SELECT 1 FROM `log_emails_sent` WHERE `log_emails_sent`.`username` = '$each_advertiser[username]' AND `log_emails_sent`.`event` = 'advertiser_registration'";

      if ($records = mysqli_fetch_assoc(mysqli_query($con, $sql))) {
      }else{
              //sendTransactionalMessage('advertiser_registration', $each_advertiser[user_id]);
       $i++;
      }

    }
    echo $i;
?>