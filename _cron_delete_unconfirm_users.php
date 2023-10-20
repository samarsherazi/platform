<?php 

ini_set('display_errors', 0);


$fp =  fopen(__DIR__.'/logs/delete_unconfirm_users.log', 'a');
fwrite($fp, PHP_EOL ."______________________".date('Y-m-d h:i:s')."_____________________________".PHP_EOL );
fwrite($fp, "IN START CRON".PHP_EOL);
fclose($fp);


$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");

require 'function.php';
$dateBefore72Hrs = date("Y-m-d",strtotime("-3 days"));
$dateBefore7day = date('Y-m-d', strtotime('-7 days')); 
$message = '';
 $sql = $message .=  "SELECT * FROM `users` WHERE    reg_date >= '$dateBefore7day' AND   reg_date < '$dateBefore72Hrs' AND `status`='Unverified' LIMIT 10";

  $message .= " <br> <br> ";
// print_r("SELECT * FROM `users` WHERE $dateBefore7day >= reg_date AND $dateBefore72Hrs <= reg_date AND `status`='Unverified'");
$a = mysql_query($sql);
while($row=mysql_fetch_assoc($a)){

	$url  = "https://api.hubapi.com/contacts/v1/search/query?q=".$row['email']."&hapikey=add59d28-aa68-4430-93de-1424fdac34af";
    $output =  httpGet($url);

	  $message .= "Id :".$row['id']." <br> ".
         "Username :".$row['username']."<br> ".
         "Email : ".$row['email']." <br> ".
         "Reg_date : ".$row['reg_date']." <br> ".
         "Status : ".$row['status']." <br> ";
        $sql ="DELETE  FROM `users` WHERE id ='$row[id]'";  
                $del = mysql_query($sql);   
                if($del){
                    $message .= "Delte successfullly";
                }         
    if(@$output->total){ 
    	// print_r($output->contacts[0]);
    	// print_r($output->contacts[0]->properties->contact_type->value);

    	$advertiser_type = $output->contacts[0]->properties->contact_type->value;
    	$vid = $output->contacts[0]->vid;
        $hsEmail = $output->contacts[0]->properties->email->value;
        //$hsidEmail = $output->contacts[0]->properties->email->value;
    	if($vid && $advertiser_type == 'Advertiser' && $hsEmail == $row['email']){
    	    // echo "HERE";
            // DELETE HS USER HERE
            $urlDelete = "https://api.hubapi.com/contacts/v1/contact/vid/".$vid."?hapikey=add59d28-aa68-4430-93de-1424fdac34af";
            // $urlDelete = "https://api.hubapi.com/contacts/v1/contact/vid/8251051?hapikey=add59d28-aa68-4430-93de-1424fdac34af";
            $method = 'DELETE';
            $outputDelete =  httpDelete($urlDelete,$method);
            // echo "<pre>";
            // print_r($outputDelete);
            // if($outputDelete->outputDelete == 'true'){
            //     $sql ="DELETE  FROM `users` WHERE id ='15041'";  
            //     $del = mysql_query($sql);   
            //     if($del){
            //         $message .= "Delte successfullly";
            //     }   
            // }
            

    	}

    	$message .= "HS conctact type :".$output->contacts[0]->properties->contact_type->value." <br> ";
    	$message .= "HS conctact ID :".$output->contacts[0]->vid." <br> ";
    	$message .= "HS conctact Email :".$output->contacts[0]->properties->email->value." <br> ";
	
	}
    $message .= "<br> <br> --------------------------------<br>";
}

echo $message;


$fp =  fopen(__DIR__.'/logs/delete_unconfirm_users.log', 'a');
fwrite($fp, PHP_EOL ."______________________".date('Y-m-d h:i:s')."_____________________________".PHP_EOL );
fwrite($fp, "DATA".PHP_EOL);
fwrite($fp, "data :".print_r($message,true).PHP_EOL );
fclose($fp);

// Always set content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From: <info@yeesshh.com>' . "\r\n";
$headers .= 'Cc: swt.test2018@gmail.com' . "\r\n";
$to = 'fabricio@yeesshh.com';
$subject = 'DELETE USERS MYDSP';

//mail($to,$subject,$message,$headers);
?>