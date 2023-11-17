<?php
  
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  date_default_timezone_set('America/Los_Angeles');
  require_once 'mailchimpApi_migrationfile.php';

    $con = connection_db();

    $advertiser_balance_replenished_once_rows = mysqli_query($con, "SELECT COUNT(`user_id`), `user_id`, `username` FROM `transactions_migrate` GROUP BY `user_id` HAVING COUNT(`user_id`) = 1 AND `user_id` != 0 AND `users`.`username` NOT IN( SELECT `log_emails_sent_migrate`.`username` FROM `log_emails_sent_migrate` WHERE `log_emails_sent_migrate`.`event` = 'balance_replenished_once')");
    $i = 0;
    if($advertiser_balance_replenished_once_rows){
      while($each_advertiser=mysqli_fetch_assoc($advertiser_balance_replenished_once_rows)){

                sendTransactionalMessage('balance_replenished_once', $each_advertiser['user_id'], $each_advertiser);
         $i++;

      }
      echo $i;
    }
?>