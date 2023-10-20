<?php
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

require_once 'config.php';

$ip      = $_SERVER['REMOTE_ADDR'];
$clickID = htmlspecialchars($_REQUEST['click_id'],ENT_QUOTES);
$clickID = $clickID == "" ? htmlspecialchars($_REQUEST['c'],ENT_QUOTES) : "";
$value   = htmlspecialchars($_REQUEST['value'],ENT_QUOTES) ? : 0;
//$time= time();
$time = date('Ymd');
// print_r("INSERT INTO `postback_failed` (`date`,`remote_ip`,`reason`) VALUES ('$time','$ip','Click ID is empty.')");exit;

if(!$clickID){

	mysql_query("INSERT INTO `postback_failed` (`date`,`remote_ip`,`reason`) VALUES ('$time','$ip','Click ID is empty.')");
	echo "KO";
	exit;
}
if($value ){
	if($value>999){
		$value = 999;
	}
}

//$checkPostback = mysql_fetch_assoc(mysql_query("SELECT * FROM `postback` WHERE `click_id` LIKE '%$clickID%'"));
$checkPostback = mysql_fetch_assoc(mysql_query("SELECT * FROM `postback` WHERE `click_id` = '$clickID'"));

if(!$checkPostback || @$checkPostback['advertiser_id'] == 11366){

	$viewData =  mysql_fetch_assoc(mysql_query("SELECT * FROM `views` WHERE `impression_id` = '$clickID' "));

	

	if($viewData){

		if($viewData['paid'] != 2 ){
			mysql_query("INSERT INTO `postback` (`date`,`click_id`,`publisher_id`,`sub_id`,`advertiser_id`,`campaign_id`,`county`,`category_id`,`browser_id`,`browser_version`,`os_id`,`conversion_value`,`remote_ip`) VALUES ('$time','$clickID','$viewData[publisher]','$viewData[domain]','$viewData[advertiser]','$viewData[campaign]','$viewData[country]','$viewData[category]','$viewData[browser]','$viewData[browser_version]','$viewData[os]','$value','$ip')");
			echo "OK";
			exit;
		}else{
			mysql_query("INSERT INTO `postback_failed` (`date`,`click_id`,`remote_ip`,`reason`,`conversion_value`) VALUES ('$time','$clickID','$ip','Impression id not valid.','$value')");
			echo "KO";
			exit;

		}	
	}	

	mysql_query("INSERT INTO `postback_failed` (`date`,`click_id`,`remote_ip`,`reason`,`conversion_value`) VALUES ('$time','$clickID','$ip','Impression id does not exist.','$value')");
	echo "KO";
	exit;

}else{
	mysql_query("INSERT INTO `postback_failed` (`date`,`click_id`,`remote_ip`,`reason`,`conversion_value`) VALUES ('$time','$clickID','$ip','Duplicate impression id.','$value')");
	echo "KO";
	exit;
}
?>