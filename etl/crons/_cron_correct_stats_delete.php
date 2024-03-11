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
$remotefeed_id = 5;
$strDateAggregate = date('Y-m-d', strtotime('-'.$daysBack.' days'));
$sqlAggregateStats = "";
$created_at = time();

//die("date: $strDateAggregate");

$strDateAggregate = str_replace("-", "", $strDateAggregate);

/////////////////////////
$sql = "DELETE from views_total_adn where date = '$strDateAggregate' and campaign = $remotefeed_id and domain = 'DATA_CORRECTION'; ";
echo $sql;
$viewsData = mysql_query($sql);
/////////////////////////



// we get the net impressions and revenue from our "external campaigns"
$sql = "SELECT country, sum(net_impressions) net_impressions, sum(net_revenue) net_revenue from remote_feed_imported_stats where remotefeed_id = '{$remotefeed_id}' and feed_date = '{$strDateAggregate}' group by country ";

//but first, for our "internal campaigns" we automatically validate all the impressions and revenuw
//we consider "internal campaings" any campaign with the id greater than 10k
//$strDateAggregate = str_replace("-", "", $strDateAggregate);
$sql_update = "update views_total_adn set net_impressions = impressions, net_revenue = rpm where campaign > '10000' and date = '{$strDateAggregate}' ";
$viewsData = mysql_query($sql_update); //validating revenue and impressions


$viewsData = mysql_query($sql);

//echo $sql;



//now we will proceed to insert this net renvue and net impressions into our stats table
//QA query: SELECT sum(impressions), sum(rpm), sum(net_impressions), sum(net_revenue), country FROM `views_total` WHERE date = 20191020 and campaign = 5 group by country ORDER BY `sum(rpm)` DESC
//the expected result from QA is that the views_total.net_revenue and views_total.net_impressions are lower than that the views_total.rpm and views_total.impressions repectively

while($eachRow=mysql_fetch_assoc($viewsData)){
    $sqlAggregateStats.= " ('{$strDateAggregate}', 'DATA_CORRECTION','".$eachRow["country"]."', '".$eachRow["net_impressions"]."', '".$eachRow["net_revenue"]."', '{$remotefeed_id}', '{$created_at}'),";
}

if($sqlAggregateStats != ""){
    $sqlAggregateStats = "insert into views_total_adn (date, domain, country, net_impressions, net_revenue, campaign, created_at) values "  .rtrim($sqlAggregateStats, ","). ";";
    echo "<br>$sqlAggregateStats<br>";
    mysql_query($sqlAggregateStats);
    //echo $result;
}else{
    die("nothing to do");
}





$sqlAggregateStats = null;