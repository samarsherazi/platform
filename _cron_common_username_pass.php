<?php


// Attach the config file

require_once 'config.php';
require_once 'function.php';

//connection
$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

$conn = mysqli_connect("$ho", "$ur", "$ps", "$db_name") or header("location: https://www.yeesshh.com/mydsp-maintenance/"); 


// Get the list of user which access token is expire

$sql = "SELECT user_id FROM `yessh_outh_tokens` WHERE length(access_token) < 1";

$viewsData = mysqli_query($conn, $sql);

echo "<pre>";

print_r($viewsData);
while($row = mysqli_fetch_assoc($viewsData))
{

	$userid = $row['user_id'];

	$userdetails = fetchuserdetails($userid, $conn);

   	$dspid = fetchdspid($userid, $conn);


   	$yeesshhToken  =  creatToken();
   
  	

    $data['password'] = $userdetails['password'];
    $data['password_repeat'] = $userdetails['password'];
    $offerYesshh1 = httpPut("https://login.yeesshh.com/admin/api/Advertiser/$dspid?token=$yeesshhToken", $data);



    print_r($offerYesshh1);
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





