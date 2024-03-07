<?php
// die();
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '4096M');
error_reporting(-1);

require_once 'config.php';

// DEFINE SOME VARIABLE TO USE IN SCRIPT
$daysBack = 2;
//$daysBack = 5;
if(isset($_GET["daysBack"])){
	$daysBack = (int)@$_GET["daysBack"];
}

//$remotefeed_id = 6;
$remotefeed_id = 1;
$strDateAggregate = date('Y-m-d', strtotime('-'.$daysBack.' days'));
$sqlAggregateStats = "";
$created_at = time();

// we get the net impressions and revenue from our "external campaigns"
$sql = "SELECT country, sum(net_impressions) net_impressions, sum(net_revenue) net_revenue from remote_feed_imported_stats where remotefeed_id = '{$remotefeed_id}' and feed_date = '{$strDateAggregate}' group by country ";

$viewsData = mysql_query($sql);
echo $sql;
//die;


//now we will proceed to insert this net renvue and net impressions into our stats table
//QA query: SELECT sum(impressions), sum(rpm), sum(net_impressions), sum(net_revenue), country FROM `views_total` WHERE date = 20191020 and campaign = 26 group by country ORDER BY `sum(rpm)` DESC
//the expected result from QA is that the views_total.net_revenue and views_total.net_impressions are lower than that the views_total.rpm and views_total.impressions repectively
$strDateAggregate = str_replace("-", "", $strDateAggregate);

while($eachRow=mysql_fetch_assoc($viewsData)){
    $sqlAggregateStats.= " ('{$strDateAggregate}', 'DATA_CORRECTION','".$eachRow["country"]."', '".$eachRow["net_impressions"]."', '".$eachRow["net_revenue"]."', '{$remotefeed_id}', '{$created_at}'),";
}

if($sqlAggregateStats != ""){
	//first we delete any previously aggregated data
    $sqlDeleteStats = "delete from views_total_adn where date = '{$strDateAggregate}' AND domain = 'DATA_CORRECTION' AND campaign = '{$remotefeed_id}';";
    echo "<br>$sqlAggregateStats<br>";
    mysql_query($sqlDeleteStats);


    $sqlAggregateStats = "insert into views_total_adn (date, domain, country, net_impressions, net_revenue, campaign, created_at) values "  .rtrim($sqlAggregateStats, ","). ";";
    echo "<br>$sqlAggregateStats<br>";
    mysql_query($sqlAggregateStats);
    //echo $result;
}else{
    die("nothing to do");
}





$sqlAggregateStats = null;