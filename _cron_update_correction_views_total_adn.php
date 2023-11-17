<?php

ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '4096M');
error_reporting(-1);
require_once 'config.php';
$sql = "SELECT * FROM `views_total` WHERE domain='DATA_CORRECTION' AND date between '20220302' AND '20220303' ";
$viewsData = mysql_query($sql);
$i = 0;
$dlete = "DELETE FROM `views_total_reimport_correct` WHERE date = '".$eachRow["date"]."' AND domain = 'DATA_CORRECTION'";
   mysql_query($dlete);
   
while($eachRow=mysql_fetch_assoc($viewsData)){
    /// views_total_light_reimport_adn
    /// views_total_reimport_correct
   
    $sqlAggregateStats =  "INSERT INTO `views_total_reimport_correct`(`date`, `publisher`, `advertiser`, `domain`, `campaign`, `country`, `category`, `browser`, `browser_version`, `os`, `origin`, `cpm`, `paid`, `rpm`, `impressions`, `created_at`, `hour`, `requests`, `remote_subid`, `net_revenue`, `net_impressions`, `estimated_revenue`, `requests_raw`) VALUES ('".$eachRow["date"]."','".$eachRow["publisher"]."','".$eachRow["advertiser"]."','".$eachRow["domain"]."','".$eachRow["campaign"]."','".$eachRow["country"]."','".$eachRow["category"]."','".$eachRow["browser"]."','".$eachRow["browser_version"]."','".$eachRow["os"]."','".$eachRow["origin"]."','".$eachRow["cpm"]."','".$eachRow["paid"]."','".$eachRow["rpm"]."','".$eachRow["impressions"]."','".$eachRow["created_at"]."','".$eachRow["hour"]."','".$eachRow["requests"]."','".$eachRow["remote_subid"]."','".$eachRow["net_revenue"]."','".$eachRow["net_impressions"]."','".$eachRow["estimated_revenue"]."','".$eachRow["requests_raw"]."')";
    echo "<br>$sqlAggregateStats<br>";
     mysql_query($sqlAggregateStats);
    $i++;
}

echo "count".$i;
/*if($sqlAggregateStats != ""){
    echo $sqlAggregateStats = "Insert into views_total_reimport_correct (date, domain, country, net_impressions, net_revenue, campaign, created_at) values "  .rtrim($sqlAggregateStats, ","). ";";
    echo "<br>$sqlAggregateStats<br>";
    mysql_query($sqlAggregateStats);
 
}else{
    die("nothing to do");
}*/

//views_total_reimport_correct