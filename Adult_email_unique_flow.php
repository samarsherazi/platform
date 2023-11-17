<?php
date_default_timezone_set('America/Los_Angeles');
require_once 'config.php';
require_once 'function.php';

if (!(isset($_COOKIE['PuTlogged']))) {header('location: logout.php');die();}
if ($_COOKIE['PuTlogged'] == '') {header('location: logout.php');die();}
setcookie("FirstPop",null,-1,"/",".yeesshh.com");
setcookie("ForceCampaign",null,-1,"/",".yeesshh.com");
$user = base64_decode($_COOKIE['PuTlogged']);

$emailQueueData=array();
$adult_traffic = getEmailContent('campaign_adult_traffic');
$e_subject = $adult_traffic["e_subject"] ? $adult_traffic["e_subject"] : '';
	$e_content = $adult_traffic["e_content"];
	$e_from = $adult_traffic["e_from"] ? $adult_traffic["e_from"] : '';
	$e_from_name = $adult_traffic["e_from_name"];
	$e_bcc = $adult_traffic["e_bcc"];
	$e_from_name = $adult_traffic["e_from_name"] ? $adult_traffic["e_from_name"] : '';
	$e_reply_to = $adult_traffic["e_reply_to"] ? $adult_traffic["e_reply_to"] : '';

	$e_content = str_replace('{ADVERTISER_NAME}',$user,$e_content);
	// $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);


	if( $e_from_name == 'Dennis'){
		$e_content = str_replace('{JOBTITLE}','Head of Onboarding',$e_content); 
		$e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content); 
		$e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/dennis-azcarraga-727409159/',$e_content); 
	}else if ( $e_from_name == 'Tanya'){
		$e_content = str_replace('{JOBTITLE}','Client Success Manager',$e_content); 
		$e_content = str_replace('{SKYPE}','live:.cid.93d52cd59af55794',$e_content); 
		$e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/in/tanya-gavrilov-b8685b205/',$e_content);
	}else{
		$e_content = str_replace('{JOBTITLE}','',$e_content); 
		$e_content = str_replace('{SKYPE}','live:supportyeesshh',$e_content);
		$e_content = str_replace('{LINKEDIN}','https://www.linkedin.com/company/yeesshh/',$e_content);
	}

	$e_content = str_replace('{NAME}',$e_from_name,$e_content);     
	$e_content = str_replace('{MAIL}',$e_from,$e_content);
	$emailQueueData['eq_username'] = $user ;
	$emailQueueData['eq_slug'] = $event;
	$emailQueueData['eq_subject'] = $e_subject;
	$emailQueueData['eq_content'] = $e_content;
	$emailQueueData['eq_to_email'] ='tanya@yeesshh.com';//swt.test2018@gmail.com
	$emailQueueData['eq_from_email'] = $e_from;
	$emailQueueData['eq_from_name'] = $e_from_name;
	$emailQueueData['eq_bcc_email'] = 'swt.test2018@gmail.com';
	$emailQueueData['eq_reply_to_email'] = $e_reply_to;
	$check = addDataToEailQueue($emailQueueData);
    echo '1';

?>