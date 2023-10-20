<?php
  
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  date_default_timezone_set('America/Los_Angeles');
  require_once 'mailchimpApi_migrationfile.php';

    $con = connection_db();

    $balance_low_rows = mysqli_query($con, "SELECT `users`.id AS user_id,`users`.`username`, `email`, (`money` + SUM(IFNULL(budget, 0))) AS total, count(`campaigns_migrate`.`id`) AS num_campaigns FROM `users` LEFT JOIN `campaigns_migrate` ON `campaigns_migrate`.`username` = `users`.`username` WHERE `money` < 50  GROUP BY username HAVING total <=50 and num_campaigns > 0");
    $i = 0;
    if($balance_low_rows){
      while($each_advertiser=mysqli_fetch_assoc($balance_low_rows)){

                sendTransactionalMessage('balance_low', $each_advertiser['user_id'], $each_advertiser);
         $i++;

      }
      echo $i;
    }
?>