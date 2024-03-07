<?php

ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0);
ini_set('memory_limit', '4096M');
error_reporting(-1);

require_once 'config.php';

// DEFINE SOME VARIABLE TO USE IN SCRIPT
$daysBack = 1;

if(isset($_GET["daysBack"])){
	$daysBack = (int)@$_GET["daysBack"];
}

//$remotefeed_id = 121;
$remotefeed_id = 10; //new id since migrating to new ids
$strDateAggregate = date('Y-m-d', strtotime('-'.$daysBack.' days'));
$strDateAggregate_vt = date('Ymd', strtotime('-'.$daysBack.' days'));
$sqlAggregateStats = "";
$created_at = time();
$arrRFStatsFinal = $arrRFStatsInter = $arrRFStats = array();

//fix imported subids
$sql = "update remote_feed_imported_stats set `remotefeed_subid` = SUBSTRING_INDEX(`remotefeed_subid`, '_', 1)
where remotefeed_id = '{$remotefeed_id}' and `feed_date` = '{$strDateAggregate}' ";
$update_stats = mysql_query($sql);

// we get the net impressions and revenue from our "external campaigns"
$sql = "SELECT remotefeed_subid, sum(net_impressions) net_impressions, sum(net_revenue) net_revenue from remote_feed_imported_stats where remotefeed_id = '{$remotefeed_id}' and feed_date = '{$strDateAggregate}' group by remotefeed_subid ";

$viewsData_rf = mysql_query($sql);
echo $sql;
$temp_imp = $temp_revenue = 0;
while($eachRow=mysql_fetch_assoc($viewsData_rf)){
    $arrRFStats[trim($eachRow["remotefeed_subid"])]["net_impressions"] = $eachRow["net_impressions"];
    $arrRFStats[trim($eachRow["remotefeed_subid"])]["net_revenue"] = $eachRow["net_revenue"];
    $temp_imp+= $eachRow["net_impressions"];
    $temp_revenue+= $eachRow["net_revenue"];
}

echo "\ntimp : $temp_imp \r\n";
echo "\ntirev : $temp_revenue \r\n";

/*$sql = "SELECT vt.remote_subid, vt.publisher from remote_feed_imported_stats rf
left join views_total vt on vt.remote_subid = rf.remotefeed_subid and vt.date = {$strDateAggregate_vt}
where rf.remotefeed_id = '{$remotefeed_id}' and rf.feed_date = '{$strDateAggregate}'  and vt.campaign = {$remotefeed_id} and vt.paid = 1
group by vt.publisher, vt.remote_subid";*/

$sql = "SELECT `publishers`.`adn_publisher_id` as remote_subid, `publishers`.id as publisher from remote_feed_imported_stats rf 
left join publishers on `publishers`.adn_publisher_id = rf.remotefeed_subid where rf.remotefeed_id = '{$remotefeed_id}' and rf.feed_date = '{$strDateAggregate}' 
group by `publishers`.id, `publishers`.`adn_publisher_id`";

$viewsData = mysql_query($sql);
echo $sql;
//die;
while($eachRow=mysql_fetch_assoc($viewsData)){
	print_r($eachRow);
    $arrRFStatsFinal[trim($eachRow["publisher"])]["net_impressions"]+= $arrRFStats[trim($eachRow["remote_subid"])]["net_impressions"];
    $arrRFStatsFinal[trim($eachRow["publisher"])]["net_revenue"]+= $arrRFStats[trim($eachRow["remote_subid"])]["net_revenue"];
	unset($arrRFStats[trim($eachRow["remote_subid"])]);
}

echo "<pre>";
print_r($arrRFStats);
print_r($arrRFStatsFinal);
echo "</pre>";

$strDateAggregate = str_replace("-", "", $strDateAggregate);
/*
foreach ($arrRFStats as $publisher => $eachValue) {
    $net_revenue = trim($eachValue["net_revenue"]);
    $net_impressions = trim($eachValue["net_impressions"]);
    $sqlAggregateStats.= " ('{$strDateAggregate}', 'DATA_CORRECTION','".$publisher."', '".$net_impressions."', '".$net_revenue."', '{$remotefeed_id}', '{$created_at}'),";
}*/

foreach ($arrRFStatsFinal as $publisher => $eachValue) {
    $net_revenue = trim($eachValue["net_revenue"]);
    $net_impressions = trim($eachValue["net_impressions"]);
    $sqlAggregateStats.= " ('{$strDateAggregate}', 'DATA_CORRECTION','".$publisher."', '".$net_impressions."', '".$net_revenue."', '{$remotefeed_id}', '{$created_at}', 'remote'),";
}


if($sqlAggregateStats != ""){
    //cleanup data first
    $sqlDeleteStats = "delete from views_total_adn where date = '{$strDateAggregate}' AND domain = 'DATA_CORRECTION' AND campaign = '{$remotefeed_id}' ;";
    echo "<br>$sqlDeleteStats<br>";
	mysql_query($sqlDeleteStats);

    $sqlAggregateStats = "insert into views_total_adn (date, domain, publisher, net_impressions, net_revenue, campaign, created_at, campaign_type) values "  .rtrim($sqlAggregateStats, ","). ";";
    echo "<br>$sqlAggregateStats<br>";
    mysql_query($sqlAggregateStats);
    //echo $result;
}else{
    die("nothing to do");
}





$sqlAggregateStats = null;
