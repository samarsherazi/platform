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

$strDateAggregate = date('Y-m-d', strtotime('-'.$daysBack.' days'));
$sqlAggregateStats = "";

//first, for our "internal campaigns" we automatically validate all the impressions and revenuw
//we consider "internal campaings" any campaign with the id greater than 10k
$strDateAggregate = str_replace("-", "", $strDateAggregate);
$sql_update = "update views_total_adn set net_impressions = impressions, net_revenue = rpm where campaign_type = 'campaign' and date = '{$strDateAggregate}' ";
$viewsData = mysql_query($sql_update); //validating revenue and impressions


echo $sql_update;
$strDateAggregate = null;