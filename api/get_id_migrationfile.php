<?php

require_once 'config_migrationfile.php';
require_once 'function_migrationfile.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout_migrationfile.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout_migrationfile.php'); die(); }
setcookie("FirstPop",null,-1,"/",".yeesshh.com");

setcookie("ForceCampaign",null,-1,"/",".yeesshh.com");
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));

echo "check";

// if(isset($_GET['id']))
// {
//     $mydsp_id=$_GET['id'];
//     $dsp_id = mysql_fetch_assoc(mysql_query("SELECT `platform_user_id`,`platform_name` FROM `user_platform_mapping` WHERE `mydsp_user_id`=$mydsp_id order by desc LIMIT 1"));
//     echo json_encode($dsp_id);
// }

?>