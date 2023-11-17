<?php
  
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  date_default_timezone_set('America/Los_Angeles');
  require_once 'mailchimpApi_migrationfile.php';

    $con = connection_db();

    $balance_replenished_top_up_rows = mysqli_query($con, "SELECT COUNT(`user_id`), `user_id`, `username`, `amount`, `status`, `type` FROM `transactions_migrate` GROUP BY `user_id` HAVING COUNT(`user_id`) > 1 AND `user_id` != 0 AND `transactions_migrate`.`status` = 'APPROVED' AND `transactions_migrate`.`type` = 'CREDIT' AND `transactions_migrate`.`id` NOT IN(SELECT `log_emails_sent_migrate`.`cam_tran_id` FROM `log_emails_sent_migrate` WHERE `log_emails_sent_migrate`.`event` = 'balance_replenished_top_up')");
    $i = 0;
    if($balance_replenished_top_up_rows){
        while($each_advertiser=mysqli_fetch_assoc($balance_replenished_top_up_rows)){

              sendTransactionalMessage('balance_replenished_top_up', $each_advertiser['user_id'], $each_advertiser);
        $i++;

        }
        echo $i;  
    }

?>