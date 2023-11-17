<?php
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  date_default_timezone_set('America/Los_Angeles');
/*  require_once 'mailchimpApi.php';*/
    $ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
    $con = mysqli_connect("$ho", "$ur", "$ps", "$db_name");
       if(){
        echo"connected";
       }else{
            echo"not connected";
       }

   die();

    $advertiser_confirmation_rows = mysqli_query($con, "SELECT * from transactional_email_content_beta");
    $i = 0;
    if($advertiser_confirmation_rows){
        while($emailQueueData=mysqli_fetch_assoc($advertiser_confirmation_rows)){
                /* echo "<pre>";
                 print_r($each_advertiser);
               addDataToEailQueue($each_advertiser)*/


        $eq_username = 'test';//$emailQueueData['eq_username'];
        $eq_slug = $emailQueueData['e_slug'];
        $eq_subject = $emailQueueData['e_subject'];
        $eq_platform = 'myDSP';
        $eq_content = $emailQueueData['e_content'];
        $eq_to_email = "swt.test2018@gmail.com";
        $eq_from_email = $emailQueueData['e_from'];
        $eq_from_name = $emailQueueData['e_from_name'];
        $eq_bcc_email = $emailQueueData['e_bcc'];
        $eq_reply_to_email = $emailQueueData['e_reply_to'];

        mysqli_query("INSERT INTO `email_queue_test` (`eq_username`, `eq_platform`, `eq_slug`, `eq_subject`, `eq_content`, `eq_to_email`, `eq_from_email`, `eq_from_name`, `eq_bcc_email`, `eq_reply_to_email`, `eq_status`) VALUES ('$eq_username','$eq_platform','$eq_slug','$eq_subject','$eq_content','$eq_to_email','$eq_from_email','$eq_from_name','$eq_bcc_email','$eq_reply_to_email', 0)");

        if ($last_id = mysqli_insert_id()) {
            return $last_id;
        }else{
            return "INSERT INTO `email_queue_test` (`eq_username`, `eq_platform`, `eq_slug`, `eq_subject`, `eq_content`, `eq_to_email`, `eq_from_email`, `eq_from_name`, `eq_bcc_email`, `eq_reply_to_email`, `eq_status`) VALUES ('$eq_username','$eq_platform','$eq_slug','$eq_subject','$eq_content','$eq_to_email','$eq_from_email','$eq_from_name','$eq_bcc_email','$eq_reply_to_email', 0)";
        }



                 // sendTransactionalMessage('advertiser_confirmation', $each_advertiser['user_id'], $each_advertiser);
           $i++;
        }
        echo $i;
      }

/*

       function addDataToEailQueue($emailQueueData){


        $eq_username = 'test';//$emailQueueData['eq_username'];
        $eq_slug = $emailQueueData['e_slug'];
        $eq_subject = $emailQueueData['e_subject'];
        $eq_platform = 'myDSP';
        $eq_content = mysql_real_escape_string($emailQueueData['e_content']);
        $eq_to_email = "swt.test2018@gmail.com";
        $eq_from_email = $emailQueueData['e_from'];
        $eq_from_name = $emailQueueData['e_from_name'];
        $eq_bcc_email = $emailQueueData['e_bcc'];
        $eq_reply_to_email = $emailQueueData['e_reply_to'];

        mysql_query("INSERT INTO `email_queue_test` (`eq_username`, `eq_platform`, `eq_slug`, `eq_subject`, `eq_content`, `eq_to_email`, `eq_from_email`, `eq_from_name`, `eq_bcc_email`, `eq_reply_to_email`, `eq_status`) VALUES ('$eq_username','$eq_platform','$eq_slug','$eq_subject','$eq_content','$eq_to_email','$eq_from_email','$eq_from_name','$eq_bcc_email','$eq_reply_to_email', 0)");

        if ($last_id = mysql_insert_id()) {
            return $last_id;
        }else{
            return "INSERT INTO `email_queue_test` (`eq_username`, `eq_platform`, `eq_slug`, `eq_subject`, `eq_content`, `eq_to_email`, `eq_from_email`, `eq_from_name`, `eq_bcc_email`, `eq_reply_to_email`, `eq_status`) VALUES ('$eq_username','$eq_platform','$eq_slug','$eq_subject','$eq_content','$eq_to_email','$eq_from_email','$eq_from_name','$eq_bcc_email','$eq_reply_to_email', 0)";
        }

    }*/





    ?>