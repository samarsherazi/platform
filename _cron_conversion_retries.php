<?php

// ini_set('display_errors', 1);
// error_reporting(E_ALL);

require_once 'config.php';


//$checkPostback = mysql_fetch_assoc(mysql_query("SELECT * FROM `postback` WHERE `click_id` LIKE '%$clickID%'"));
$checkPostbackRetries = mysql_query("SELECT * FROM `postback_failed` WHERE `num_retries` < 7 and `click_id` NOT IN (select `click_id` from `postback` ) and reason <> 'SYNCHED' order by id desc limit 50 ");

//$checkPostbackRetries = mysql_query("SELECT * FROM `postback_failed` WHERE `num_retries` < 50 and `click_id` NOT IN (select `click_id` from `postback` ) and reason <> 'SYNCHED' and date = '20200614'");

while($row = mysql_fetch_array($checkPostbackRetries)){

	$clickID = $row["click_id"];
	$ip = $row["remote_ip"];
	$value = $row["conversion_value"];
	$time = $row["date"];
	$viewData =  mysql_fetch_assoc(mysql_query("SELECT * FROM `views_adn` WHERE `impression_id` = '$clickID' "));
echo "<br>id: {$row["id"]}";
echo "<br>cid: $clickID";
	$extraCondition = "";
	if($viewData){
echo "<br>paid: ".$viewData['paid'];
		if($viewData['paid'] != 2 ){
			mysql_query("INSERT INTO `postback` (`date`,`click_id`,`publisher_id`,`sub_id`,`advertiser_id`,`campaign_id`,`county`,`category_id`,`browser_id`,`os_id`,`conversion_value`,`remote_ip`) VALUES ('$time','$clickID','$viewData[publisher]','$viewData[domain]','$viewData[advertiser]','$viewData[campaign]','$viewData[country]','$viewData[category]','$viewData[browser]','$viewData[os]','$value','$ip')");		
			$extraCondition = ", reason = 'SYNCHED'";
			echo "OK";
		}
		
	}	

	mysql_query("update `postback_failed` set num_retries =  num_retries + 1 $extraCondition where `click_id` = '".$clickID."' ");		

}


echo "END";


?>