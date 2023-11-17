<?php //live

ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '4096M');
error_reporting(-1);
require_once 'config.php';
/// To views_total_Adn
$sql = "SELECT * FROM `views_total_reimport_correct` WHERE domain = 'DATA_CORRECTION' AND `mig_done` IS NULL ";
$viewsData = mysql_query($sql);
$sqlAggregateStatsDATAz = mysql_num_rows($viewsData);


$i = 0;
while($eachRow=mysql_fetch_assoc($viewsData)){
      /// views_total_light_reimport_adn
       /// views_total_reimport_correct
        $id = $eachRow["id"];
       $eachRow["browser_version"] = "0";
        $eachRow["origin"] = "4";
        $eachRow["domain"] = "DATA_CORRECTION";
        $sqlAggregateStats =  "INSERT INTO `views_total_adn`(`date`, `publisher`, `advertiser`, `domain`, `campaign`, `country`, `category`, `browser`, `browser_version`, `os`, `origin`, `cpm`, `paid`, `rpm`, `impressions`, `created_at`, `hour`, `requests`,`campaign_type`, `remote_subid`, `net_revenue`, `net_impressions`, `estimated_revenue`, `requests_raw`) VALUES ('".$eachRow["date"]."','".$eachRow["publisher"]."','".$eachRow["advertiser"]."','".$eachRow["domain"]."','".$eachRow["campaign"]."','".$eachRow["country"]."','".$eachRow["category"]."','".$eachRow["browser"]."','".$eachRow["browser_version"]."','".$eachRow["os"]."','".$eachRow["origin"]."','".$eachRow["cpm"]."','".$eachRow["paid"]."','".$eachRow["rpm"]."','".$eachRow["impressions"]."','".$eachRow["created_at"]."','".$eachRow["hour"]."','".$eachRow["requests"]."','remote','".$eachRow["remote_subid"]."','".$eachRow["net_revenue"]."','".$eachRow["net_impressions"]."','".$eachRow["estimated_revenue"]."','".$eachRow["requests_raw"]."')";
        //echo "<br>$sqlAggregateStats<br>";
        echo mysql_query($sqlAggregateStats);

    $sql_update = "Update `views_total_reimport_correct` SET `mig_done` = 1 where id =".$id ;
    mysql_query($sql_update);
    $i++;
}
echo "Last updated".$id;
echo "count".$i;
//views_total_reimport_correct