<?php

// Last update 20240104
// Script which restarts Campaigns with budget - needed for backwards compatibility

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

echo $selectSQL1 = "SELECT id FROM campaigns WHERE id IN (SELECT campaigns.id FROM campaigns RIGHT JOIN users ON users.username = campaigns.username WHERE campaigns.status IN ('Out of funds', 'Campaign Budget Reached') AND `campaign_budget` = 1 AND campaigns.id > 0 AND users.money > 0 AND campaigns.`budget`>=(campaigns.`cpm`/1000));";

$selectQuery1 = mysql_query($selectSQL1);
$toupdateIDs1 = array();
while($row1=mysql_fetch_assoc($selectQuery1)){  
    $toupdateIDs1[] = $row1['id'];
}

echo "<pre>";
print_r($toupdateIDs1);

$file = fopen(__DIR__."logs/budgetUpdate.log", "a");
fwrite($file, "=== campaigns activated  ".date('Y-m-d h:i:s')."=======\n\r");
fwrite($file, print_r($toupdateIDs1,true));
fwrite($file, "\n\r");
fwrite($file, "####################################################### #######################################################\n\r");
fclose($file);

$toupdateIDs = implode(',', $toupdateIDs1 );
if($toupdateIDs){
    $sql = "update campaigns set status = 'Active' , daily_limit_cross = 0 , advertiser_limit_cross = 0 WHERE id IN (".$toupdateIDs.")";

    if (!$result=mysql_query($sql,$link)){
        $str_error.= "Error autoapproving campaigns: " . mysql_error($link)."\n";
    } else {
        defined('_CAMPAIGN_STATUS_ACTIVE') or define('_CAMPAIGN_STATUS_ACTIVE', 1);
        $query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_ACTIVE . " where id in ({$toupdateIDs}) and `status`='Active' and status_adv != " . _CAMPAIGN_STATUS_ACTIVE;
        mysql_query($query);
    }
} else{
    echo "No campaigns is going to restart";
}






?>