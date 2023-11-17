<?php

ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '4096M');
error_reporting(-1);

// Attach the config file

require_once 'config.php';
require_once '_admz/helper.php';
require_once 'function.php';

//connection
$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
//mysql_connect("$ho", "$ur", "$ps") or die('<div style="text-align:center;font-family:Tahoma;font-size:10pt;"><b>Maintenance</b><br>We are currently undergoing a scheduled server maintenance.<br><br><strong>This does not affect adserving and your campaigns will continue to receive impressions</strong><br><br>We will be back very soon.</div>'); 

$conn = mysqli_connect("$ho", "$ur", "$ps", "$db_name") or header("location: https://www.yeesshh.com/mydsp-maintenance/"); 


// Get the list of user which access token is expire

$sql = "SELECT user_id FROM `yessh_outh_tokens` WHERE length(access_token) < 1";

$viewsData = mysqli_query($conn, $sql);

echo "<pre>";

while($row = mysqli_fetch_assoc($viewsData))
{

	$userid = $row['user_id'];
    echo'<pre>';
       print_r($userid);
       echo'</pre>';

	$userdetails = fetchuserdetails($userid, $conn);
    

   	$dspid = fetchdspid($userid, $conn);
       

   	// $yeesshhToken  =  creatToken();
    // $userYesshh = httpGet("https://login.yeesshh.com/admin/api/Advertiser/$dspid?token=$yeesshhToken");

  	

    // $data['password'] = $userdetails['password'];
    // $data['password_repeat'] = $userdetails['password'];
    // $offerYesshh1 = httpPut("https://login.yeesshh.com/admin/api/Advertiser/$dspid?token=$yeesshhToken", $data);



    // print_r($offerYesshh1);
}


function fetchdspid($userid, $conn){

	$sql2 = "SELECT * FROM `user_platform_mapping` WHERE `mydsp_user_id` = $userid AND `platform_name` = 'my.yeesshh'";
	$dspid = mysqli_query($conn, $sql2);
   	$dspid = mysqli_fetch_assoc($dspid);

   	return $dspid['platform_user_id'];

}


function fetchuserdetails($userid, $conn){

	$sql1 = "SELECT username , password , email FROM `users` WHERE `id` = $userid";
	$userdetails = mysqli_query($conn, $sql1);
   	$details = mysqli_fetch_assoc($userdetails);

   	return $details;

}





