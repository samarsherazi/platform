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
$remotefeed_id_old = 2;
$remotefeed_id = 2;
$strDateAggregate = date('Y-m-d', strtotime('-'.$daysBack.' days'));
$strDateAggregate_vt = date('Ymd', strtotime('-'.$daysBack.' days'));
$sqlAggregateStats = "";
$created_at = time();
$arrRFStatsFinal = $arrRFStats = array();
// die($strDateAggregate);
// we get the net impressions and revenue from our "external campaigns"
$sql = "SELECT remotefeed_subid, sum(net_impressions) net_impressions, sum(net_revenue) net_revenue from remote_feed_imported_stats where remotefeed_id = '{$remotefeed_id_old}' and feed_date = '{$strDateAggregate}' group by remotefeed_subid ";

$viewsData_rf = mysql_query($sql);
echo $sql."<br>";

$temp_imp = $temp_revenue = 0;
while($eachRow=mysql_fetch_assoc($viewsData_rf)){
	$arrRFStats[trim($eachRow["remotefeed_subid"])]["net_impressions"] = $eachRow["net_impressions"];
	$arrRFStats[trim($eachRow["remotefeed_subid"])]["net_revenue"] = $eachRow["net_revenue"];
	$temp_imp+= $eachRow["net_impressions"];
	$temp_revenue+= $eachRow["net_revenue"];
}

echo "\ntimp : $temp_imp \r\n";
echo "\ntirev : $temp_revenue \r\n";
print_r($arrRFStats);

/*
$sql = "SELECT vt.remote_subid, vt.publisher from remote_feed_imported_stats rf
left join views_total vt USE INDEX (idx_date_campaign_paid) on vt.remote_subid = rf.remotefeed_subid and vt.date = '{$strDateAggregate_vt}'
where rf.remotefeed_id = '{$remotefeed_id}' and rf.feed_date = '{$strDateAggregate}'  and vt.campaign = {$remotefeed_id} and vt.paid = 1
group by vt.publisher, vt.remote_subid";
*/
/*
$sql = "SELECT vt.remote_subid, vt.publisher from views_total_adn vt USE INDEX (idx_date_campaign_paid) 
where vt.date = '{$strDateAggregate_vt}' and vt.campaign = {$remotefeed_id} and vt.paid = 1 
group by vt.publisher, vt.remote_subid";
*/

$sql = "SELECT vt.remote_subid, vt.publisher from views_total_adn vt  
where vt.date = '{$strDateAggregate_vt}' and vt.campaign = {$remotefeed_id} and vt.paid = 1 
group by vt.publisher, vt.remote_subid";

echo "<br>$sql<br>";
$tempFTotal = 0;

$viewsData = mysql_query($sql);
$dup_pubs = array("43", "8211563", "54", "57", "28", "2878829","51", "20405");
while($eachRow=mysql_fetch_assoc($viewsData)){
	//echo "<br>pid: ".$eachRow["publisher"]." sid:".$eachRow["remote_subid"]." nr:".@$arrRFStats[trim($eachRow["remote_subid"])]["net_revenue"].";";
	//echo "<br>pid: ".$eachRow["publisher"]." sid: ".$eachRow["remote_subid"].";";
	//$tempFTotal += @$arrRFStats[trim($eachRow["remote_subid"])]["net_revenue"];
	if(isset($arrRFStats[trim($eachRow["remote_subid"])])){	
		//Temp hack fixing duplicated subids sent and reported by ZP
		if(in_array(trim($eachRow["publisher"]), $dup_pubs)){
			//8211563 and 54
			$arrRFStatsFinal[trim($eachRow["publisher"])]["net_impressions"]+= (@$arrRFStats[trim($eachRow["remote_subid"])]["net_impressions"] / 2);
			$arrRFStatsFinal[trim($eachRow["publisher"])]["net_revenue"]+= (@$arrRFStats[trim($eachRow["remote_subid"])]["net_revenue"] / 2);
			$tempFTotal += @$arrRFStats[trim($eachRow["remote_subid"])]["net_revenue"] / 2;
		}else{	
			$arrRFStatsFinal[trim($eachRow["publisher"])]["net_impressions"]+= @$arrRFStats[trim($eachRow["remote_subid"])]["net_impressions"];
			$arrRFStatsFinal[trim($eachRow["publisher"])]["net_revenue"]+= @$arrRFStats[trim($eachRow["remote_subid"])]["net_revenue"];
			$tempFTotal += @$arrRFStats[trim($eachRow["remote_subid"])]["net_revenue"];
		}
	}
}

//print_r($arrRFStatsFinal);
//die("<br>62 netR- $tempFTotal");
echo("<br>62 netR- $tempFTotal");

$strDateAggregate = str_replace("-", "", $strDateAggregate);
foreach ($arrRFStatsFinal as $publisher => $eachValue) {
	$net_revenue = trim($eachValue["net_revenue"]);
	$net_impressions = trim($eachValue["net_impressions"]);
    $sqlAggregateStats.= " ('{$strDateAggregate}', 'DATA_CORRECTION','".$publisher."', '".$net_impressions."', '".$net_revenue."', '{$remotefeed_id}', '{$created_at}', 'remote'),";
}

echo "line 69";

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
	$sqlDeleteStats = "delete from views_total_adn where date = '{$strDateAggregate}' AND domain = 'DATA_CORRECTION' AND campaign_type = 'remote' AND campaign = '{$remotefeed_id}';";
	mysql_query($sqlDeleteStats);

    $sqlAggregateStats = "insert into views_total_adn (date, domain, publisher, net_impressions, net_revenue, campaign, created_at, campaign_type) values "  .rtrim($sqlAggregateStats, ","). ";";
    echo "<br>$sqlAggregateStats<br>";
    mysql_query($sqlAggregateStats);
 //echo $result;
}else{
    die("nothing to do");
}





$sqlAggregateStats = null;
echo "<br>end";