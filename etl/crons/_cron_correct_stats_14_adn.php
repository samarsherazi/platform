<?php
die();
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0);
ini_set('memory_limit', '4096M');
error_reporting(-1);

require_once 'config.php';

// DEFINE SOME VARIABLE TO USE IN SCRIPT
$daysBack = 1;
//$daysBack = 10;
if(isset($_GET["daysBack"])){
	$daysBack = (int)@$_GET["daysBack"];
}

$remotefeed_id = 14;
$strDateAggregate = date('Y-m-d', strtotime('-'.$daysBack.' days'));
$strDateAggregate_vt = date('Ymd', strtotime('-'.$daysBack.' days'));
$sqlAggregateStats = "";
$created_at = time();
$arrRFStatsFinal = $arrRFStats = array();

//fix imported subids
$sql = "update remote_feed_imported_stats set `remotefeed_subid` = SUBSTRING_INDEX(SUBSTRING_INDEX(`remotefeed_subid`, '_', 1), '-', -1)
where remotefeed_id = '{$remotefeed_id}' and `feed_date` = '{$strDateAggregate}' ";
$update_stats = mysql_query($sql);

// we get the net impressions and revenue from our "external campaigns"
$sql = "SELECT remotefeed_subid, sum(net_impressions) net_impressions, sum(net_revenue) net_revenue from remote_feed_imported_stats where remotefeed_id = '{$remotefeed_id}' and feed_date = '{$strDateAggregate}' group by remotefeed_subid ";

$viewsData_rf = mysql_query($sql);

echo "<pre>";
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

/*

$sql = "SELECT `publishers`.`adxpublisherfeedid` as remote_subid, `publishers`.id as publisher from remote_feed_imported_stats rf 
left join publishers on `publishers`.adxpublisherfeedid = rf.remotefeed_subid where rf.remotefeed_id = '{$remotefeed_id}' and rf.feed_date = '{$strDateAggregate}' 
group by `publishers`.id, `publishers`.`adxpublisherfeedid`";

*/

/*
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//BUG FIX 10/May/2022
//ADN Changed the subid and is passing the PUBID directly, as the subid, so we can skip all this subid processing part
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

$sql = "SELECT `publishers`.`adxpublisherfeedid` as remote_subid, `publishers`.id as publisher from remote_feed_imported_stats rf 
left join publishers on `publishers`.id = rf.remotefeed_subid where rf.remotefeed_id = '{$remotefeed_id}' and rf.feed_date = '{$strDateAggregate}' 
group by `publishers`.id, `publishers`.`adxpublisherfeedid`";


$viewsData = mysql_query($sql);
echo $sql;
//die;
while($eachRow=mysql_fetch_assoc($viewsData)){
    $arrRFStatsFinal[trim($eachRow["publisher"])]["net_impressions"]+= $arrRFStats[trim($eachRow["remote_subid"])]["net_impressions"];
    $arrRFStatsFinal[trim($eachRow["publisher"])]["net_revenue"]+= $arrRFStats[trim($eachRow["remote_subid"])]["net_revenue"];
}

print_r($arrRFStatsFinal);
*/

$strDateAggregate = str_replace("-", "", $strDateAggregate);
foreach ($arrRFStats as $publisher => $eachValue) {
    $net_revenue = trim($eachValue["net_revenue"]);
    $net_impressions = trim($eachValue["net_impressions"]);
    $sqlAggregateStats.= "<br> ('{$strDateAggregate}', 'DATA_CORRECTION','".$publisher."', '".$net_impressions."', '".$net_revenue."', '{$remotefeed_id}', '{$created_at}'),";
}

$sqlAggregateStats = "insert into views_total (date, domain, publisher, net_impressions, net_revenue, campaign, created_at) values "  .rtrim($sqlAggregateStats, ","). ";";

//now we will proceed to insert this net renvue and net impressions into our stats table
//QA query: SELECT sum(impressions), sum(rpm), sum(net_impressions), sum(net_revenue), country FROM `views_total` WHERE date = 20191020 and campaign = 26 group by country ORDER BY `sum(rpm)` DESC
//the expected result from QA is that the views_total.net_revenue and views_total.net_impressions are lower than that the views_total.rpm and views_total.impressions repectively
/*
$strDateAggregate = str_replace("-", "", $strDateAggregate);

while($eachRow=mysql_fetch_assoc($viewsData)){
	$net_revenue = $arrRFStats[trim($eachRow["subid"])]["net_revenue"];
	$net_impressions = $arrRFStats[trim($eachRow["subid"])]["net_impressions"];
    $sqlAggregateStats.= " ('{$strDateAggregate}', 'DATA_CORRECTION','".$eachRow["publisher"]."', '".$net_impressions."', '".$net_revenue."', '{$remotefeed_id}', '{$created_at}'),";
}

die($sqlAggregateStats);
*/

if($sqlAggregateStats != ""){
    //cleanup data first
    $sqlDeleteStats = "delete from views_total where date = '{$strDateAggregate}' AND domain = 'DATA_CORRECTION' AND campaign = '{$remotefeed_id}';";
    mysql_query($sqlDeleteStats);

    $sqlAggregateStats = "insert into views_total (date, domain, publisher, net_impressions, net_revenue, campaign, created_at) values "  .rtrim($sqlAggregateStats, ","). ";";
    echo "<br>$sqlAggregateStats<br>";
    mysql_query($sqlAggregateStats);
    //echo $result;
}else{
    die("nothing to do");
}





$sqlAggregateStats = null;