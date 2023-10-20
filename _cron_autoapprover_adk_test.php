<?php
die();
error_reporting(1);
date_default_timezone_set('America/Los_Angeles');
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '2048M');
require_once 'function.php';
require_once '_admz/helper.php';
$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
// Check connection
if (!mysql_select_db("$db_name",$link)) {
    $str_error.= "Failed to connect to MySQL: " . mysql_errno($link)."\n";
}
$str_error = "";
$ip = get_client_ip();

/*
We are going to fetch all the campaings which are currently PENDING and are eligible to be autoapproved

Conditions:
- status = pending
- money = advertiser has $ on myDSP
- auto_approve = is set to TRUE for this advertiser
With that list we will send these users an email about hteir campaing going live now

*/

echo $selectSQL1 = "SELECT * FROM campaigns where id IN (SELECT campaigns.id FROM `campaigns` right join users on users.username = campaigns.username and users.auto_approve_campaigns = 1 WHERE campaigns.`status` = 'Pending' and (campaigns.`previous_status` = 'New' or campaigns.`previous_status` = 'Paused' or campaigns.`previous_status` = 'Pending'))";
$selectQuery1 = mysql_query($selectSQL1);
$email_content = getEmailContent('campaign_approved');

/// Eurreka Token /////
$eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
$erkToken = hitCurl($eureka_login);

/// YesshhToken ///
$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
$yeesshhToken = hitCurl($yes_login);
$availableCampignIdsToUpdate= array();


while($row1=mysql_fetch_assoc($selectQuery1)){	
	echo "<br>";
	echo "Mydsp campaign_id:".$row1['username'];
	$erkplatformid = mysql_fetch_assoc(mysql_query('SELECT users.*, user_platform_mapping.platform_user_id FROM users INNER JOIN user_platform_mapping ON users.id=user_platform_mapping.mydsp_user_id WHERE users.username='."'$row1[username]'".' AND user_platform_mapping.platform_name="eureekkaa" LIMIT 1'));
	$yeeshhplatformid = mysql_fetch_assoc(mysql_query('SELECT users.*, user_platform_mapping.platform_user_id FROM users INNER JOIN user_platform_mapping ON users.id=user_platform_mapping.mydsp_user_id WHERE users.username='."'$row1[username]'".' AND user_platform_mapping.platform_name="my.yeesshh" LIMIT 1'));
	// check the Money on ERK AND YEESSSHH //
	$eurrekabalance = "";
     // we are getting the eureeka balance ///
	if($erkplatformid){
		$getBalanceEuureeka = hitCurl("https://login.eureekkaa.com/admin/api/Advertiser/?token=".$erkToken."&filters=search:".$erkplatformid['platform_user_id']); 
	
    if(!empty($getBalanceEuureeka) && $getBalanceEuureeka != '0'){
        	$getBalanceEuureeka1 = json_decode($getBalanceEuureeka);
      	   $eurrekabalance = $getBalanceEuureeka1->response->{$erkplatformid['platform_user_id']}->balance;
        }
    }     
         
         echo "<br>";  
		 echo "Eurrka:id".$erkplatformid['platform_user_id'];    	
    	 echo "<br>";	
         echo "Eurreka Balance:".$eurrekabalance;
         echo "<br>";

            //// yeesshh balance ////
    $Yeesshbalance = "";
    if($yeeshhplatformid){
   		$getBalanceYeessh = hitCurl("https://login.yeesshh.com/admin/api/Advertiser/?token=".$yeesshhToken."&filters=search:".$yeeshhplatformid['platform_user_id']);

		if(!empty($getBalanceYeessh)){
            $getBalanceYeesshh1 = json_decode($getBalanceYeessh);
            $Yeesshbalance = $getBalanceYeesshh1->response->{$yeeshhplatformid['platform_user_id']}->balance;
           // $Yeesshbalance = '36';
        }   
    }  

    echo "yeeessh:id".$yeeshhplatformid['platform_user_id'];    	
    	 echo "<br>";	
         echo "yeeessh Balance:".$Yeesshbalance;
         echo "<br>";
         echo "=================================================";
      /// send email only when the advertiser has the money oon the all platforms and updated data on campign table//
    if(($Yeesshbalance > 0 && $Yeesshbalance != "") AND ($eurrekabalance > 0 && $eurrekabalance != "") ){
   // if(($Yeesshbalance != "") AND ($eurrekabalance != "") ){
    	$availableCampignIdsToUpdate[] = $row1[id];
    	$emailQueueData=array();
		$seprate_content = $email_content;
    	/// email Part goes here  //
    	if($seprate_content){

			$e_subject = $seprate_content["e_subject"] ? $seprate_content["e_subject"] : '';
		    $e_content = $seprate_content["e_content"];
		    $e_from = $seprate_content["e_from"] ? $seprate_content["e_from"] : '';
		    $e_from_name = $seprate_content["e_from_name"];
		    $e_bcc = $seprate_content["e_bcc"];
		    $e_from_name = $seprate_content["e_from_name"] ? $seprate_content["e_from_name"] : '';
		    $e_reply_to = $seprate_content["e_reply_to"] ? $seprate_content["e_reply_to"] : '';

	        $e_content = str_replace('{CAMPAIGN_NAME}',$row1['title'],$e_content);

	        $e_content = str_replace('{ADVERTISER_NAME}',$row1['username'],$e_content);
	        $e_content = str_replace('{PLATFORM_NAME}','myDSP',$e_content);
	        $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$q['id'],$e_content);
	        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

			$emailQueueData['eq_username'] = $row1['username'];
			$emailQueueData['eq_slug'] = 'campaign_approved';
			$emailQueueData['eq_subject'] = $e_subject;
			$emailQueueData['eq_content'] = $e_content;
			$emailQueueData['eq_to_email'] = $q['email'];
			$emailQueueData['eq_from_email'] = $e_from;
			$emailQueueData['eq_from_name'] = $e_from_name;
			$emailQueueData['eq_bcc_email'] = $e_bcc;
			$emailQueueData['eq_reply_to_email'] = $e_reply_to;
			addDataToEailQueue($emailQueueData);
			
			// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
		
		}

    }
}


echo "<pre>";
print_r($availableCampignIdsToUpdate);
//exit;
/*  Log of the campigns which are going to update */
       $file = fopen("logs/autoapprovere.log", "a");
            fwrite($file, "=== New campaign upadted(New = old status) ".date('Y-m-d h:i:s')."=======\n\r");
            fwrite($file, print_r($availableCampignIdsToUpdate,true));
            fwrite($file, "\n\r");
            fwrite($file, "####################################################### #######################################################\n\r");
            fclose($file);

$allidscampaignsString = implode(',', $availableCampignIdsToUpdate );

////   Update the campaigns which are eligible for update .Means , all the campugns which have the balance in all campigns ///


//we are autoapproving all campaigns which are currently pending and the advertiser is set to auto_approve_campaigns to TRUE
//since the campaign was never live it is being set tu Paused
// THIS part is IMPORTANT - since the campaign is new (never live before) we set it to PAUSED. NOT direclty live.


if($availableCampignIdsToUpdate){
	echo $sql = "update campaigns set status = 'Paused' , `last_user_edit`='Cron ca', `last_user_ip` = '$ip'  
 WHERE id IN (SELECT campaigns.id FROM `campaigns` right join users on users.username = campaigns.username and users.auto_approve_campaigns = 1   WHERE campaigns.`status` = 'PENDING' and (campaigns.`previous_status` = 'New' or campaigns.`previous_status` = 'Paused' or campaigns.`previous_status` = 'PENDING') AND campaigns.id IN(".$allidscampaignsString."))";


	if (!$result=mysql_query($sql,$link)){
		$str_error.= "Error autoapproving campaigns: " . mysql_error($link)."\n";
	}
}


/*
PART 2
//we are autoapproving all campaigns which are currently pending and the advertiser is set to auto_approve_campaigns to TRUE
//since the campaign was previously live it is being set to Live directly once the advertiser has budgets

*/
echo "<br>";
echo "=*****************   Part 2 old ************";
echo "<br>";
echo $selectSQL = "SELECT campaigns.* FROM campaigns  WHERE id IN (SELECT campaigns.id FROM `campaigns` right join users on users.username = campaigns.username and users.auto_approve_campaigns = 1  WHERE campaigns.`status` = 'Pending' and campaigns.`previous_status` = 'Active')";
$selectQuery = mysql_query($selectSQL);
$email_content = getEmailContent('campaign_approved');
$availableCampignIdsoldToUpdate = array();
while($row1=mysql_fetch_assoc($selectQuery)){	

	$erkplatformid = mysql_fetch_assoc(mysql_query('SELECT users.*, user_platform_mapping.platform_user_id FROM users INNER JOIN user_platform_mapping ON users.id=user_platform_mapping.mydsp_user_id WHERE users.username='."'$row1[username]'".' AND user_platform_mapping.platform_name="eureekkaa" LIMIT 1'));
	
	$yeeshhplatformid = mysql_fetch_assoc(mysql_query('SELECT users.*, user_platform_mapping.platform_user_id FROM users INNER JOIN user_platform_mapping ON users.id=user_platform_mapping.mydsp_user_id WHERE users.username='."'$row1[username]'".' AND user_platform_mapping.platform_name="my.yeesshh" LIMIT 1'));
	// check the Money on ERK AND YEESSSHH //
	$eurrekabalance = "";
     // we are getting the eureeka balance ///
	if($erkplatformid){
		$getBalanceEuureeka = hitCurl("https://login.eureekkaa.com/admin/api/Advertiser/?token=".$erkToken."&filters=search:".$erkplatformid['platform_user_id']); 
	
    if(!empty($getBalanceEuureeka) && $getBalanceEuureeka != '0'){
        	$getBalanceEuureeka1 = json_decode($getBalanceEuureeka);
      	   $eurrekabalance = $getBalanceEuureeka1->response->{$erkplatformid['platform_user_id']}->balance;
        }
    }        
     echo "<br>";  
		 echo "Eurrka:id".$erkplatformid['platform_user_id'];    	
    	 echo "<br>";	
         echo "Eurreka Balance:".$eurrekabalance;
         echo "<br>";
           
            //// yeesshh balance ////
    $Yeesshbalance = "";
    if($yeeshhplatformid){
   		$getBalanceYeessh = hitCurl("https://login.yeesshh.com/admin/api/Advertiser/?token=".$yeesshhToken."&filters=search:".$yeeshhplatformid['platform_user_id']);

		if(!empty($getBalanceYeessh)){
            $getBalanceYeesshh1 = json_decode($getBalanceYeessh);
            $Yeesshbalance = $getBalanceYeesshh1->response->{$yeeshhplatformid['platform_user_id']}->balance;
           // $Yeesshbalance = '36';
        }   
    }  
     echo "yeeessh:id".$yeeshhplatformid['platform_user_id'];    	
    	 echo "<br>";	
         echo "yeeessh Balance:".$Yeesshbalance;
         echo "<br>";
         echo "=================================================";
      /// send email only when the advertiser has the money oon the all platforms and updated data on campign table//
    if(($Yeesshbalance > 0 && $Yeesshbalance != "") AND ($eurrekabalance > 0 && $eurrekabalance != "") ){
    //if(($Yeesshbalance != "") AND ($eurrekabalance != "") ){
    	$availableCampignIdsoldToUpdate[] = $row1['id'];
    	$emailQueueData=array();
		$seprate_content = $email_content;
    	/// email Part goes here  //
    	if($seprate_content){

			$e_subject = $seprate_content["e_subject"] ? $seprate_content["e_subject"] : '';
		    $e_content = $seprate_content["e_content"];
		    $e_from = $seprate_content["e_from"] ? $seprate_content["e_from"] : '';
		    $e_from_name = $seprate_content["e_from_name"];
		    $e_bcc = $seprate_content["e_bcc"];
		    $e_from_name = $seprate_content["e_from_name"] ? $seprate_content["e_from_name"] : '';
		    $e_reply_to = $seprate_content["e_reply_to"] ? $seprate_content["e_reply_to"] : '';

	        $e_content = str_replace('{CAMPAIGN_NAME}',$row['title'],$e_content);
	        $e_content = str_replace('{ADVERTISER_NAME}',$row['username'],$e_content);
	        $e_content = str_replace('{PLATFORM_NAME}','myDSP',$e_content);
	        $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$q['id'],$e_content);
	        // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);

			$emailQueueData['eq_username'] = $row['username'];
			$emailQueueData['eq_slug'] = 'campaign_approved_cron';
			$emailQueueData['eq_subject'] = $e_subject;
			$emailQueueData['eq_content'] = $e_content;
			$emailQueueData['eq_to_email'] = $q['email'];
			$emailQueueData['eq_from_email'] = $e_from;
			$emailQueueData['eq_from_name'] = $e_from_name;
			$emailQueueData['eq_bcc_email'] = $e_bcc;
			$emailQueueData['eq_reply_to_email'] = $e_reply_to;
			addDataToEailQueue($emailQueueData);
			
			// CODE TO ADD BALANCE EXCEEDEED EMAIL TO QUEUE : END
		
		}

    }
}


//// Update the second part campigns  ///

/*  Log of the campigns which are going to update */
       $file = fopen("logs/autoapprovere.log", "a");
            fwrite($file, "=== Active campaign upadted(Active = old status) ".date('Y-m-d h:i:s')."=======\n\r");
            fwrite($file, print_r($availableCampignIdsoldToUpdate,true));
            fwrite($file, "\n\r");
            fwrite($file, "####################################################### #######################################################\n\r");
            fclose($file);

echo "<pre>";
print_r($availableCampignIdsoldToUpdate);


$allidsoldcampaignsString = implode(',', $availableCampignIdsoldToUpdate );
if($allidsoldcampaignsString ){
	echo $sql = "update campaigns set status = 'Active' , `last_user_edit`='Cron ca', `last_user_ip` = '$ip'  where id IN (SELECT campaigns.id FROM `campaigns` right join users on users.username = campaigns.username and users.auto_approve_campaigns = 1  WHERE campaigns.`status` = 'PENDING' and campaigns.`previous_status` = 'Active')AND campaigns.id IN(".$allidsoldcampaignsString.")";
	if (!$result=mysql_query($sql,$link)){
		$str_error.= "Error autoapproving campaigns: " . mysql_error($link)."\n";
	}
}	



function hitCurl($url){
          $cookie_file_path = "tmp/cookies.txt";
          $agent            = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:61.0) Gecko/20100101 Firefox/61.0";
          $headers[] = "Accept: */*";
          $headers[] = "Connection: Keep-Alive";
          $ch = curl_init();
          curl_setopt($ch, CURLOPT_HTTPHEADER,  $headers);
          curl_setopt($ch, CURLOPT_HEADER,  0);
          curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
          curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
          curl_setopt($ch, CURLOPT_USERAGENT, $agent);
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
          curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
          curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie_file_path);
          curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie_file_path);
          curl_setopt($ch, CURLOPT_URL,$url);
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
          $resp = curl_exec($ch);
          curl_close ($ch);
          

           $myfile = fopen("logs/platform.log", "a");
            fwrite($myfile, "---------------------------Platform api ".date('Y-m-d h:i:s')."----------------------------------\n\r");
            fwrite($myfile, print_r($url,true));
            fwrite($myfile, print_r($resp,true));
            fwrite($myfile, print_r($curl_errors,true));
            fwrite($myfile, "\n\r");
            fwrite($myfile, "#######################################################Platform ENDS HERE #######################################################\n\r");
            fclose($myfile);
          return $resp;
        }




?>