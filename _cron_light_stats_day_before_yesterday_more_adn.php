<?php
die("killing until better solution comes");

// ***** ******* //
error_reporting(1);
date_default_timezone_set('America/Los_Angeles');
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '2048M');

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 

// Check connection
if (!mysql_select_db("$db_name",$link)) {
    $str_error.= "Failed to connect to MySQL: " . mysql_errno($link)."\n";
}

echo "<pre>";
echo "START:".date("H:i:s")."<br>";

$daysBack = 1;
if(isset($_GET["daysBack"])){
	$daysBack = (int)@$_GET["daysBack"];
}


$strDateAggregate = date('Ymd', strtotime('-'.$daysBack.' days'));

echo "<br>date queried agg: $strDateAggregate  \n";



$viewsDataRows = mysql_query("SELECT date, publisher, advertiser,domain, campaign, country, category, browser,browser_version, os, origin,created_at,hour, campaign_type, sum(cpm) as 'cpm', sum(rpm) as 'rpm', paid, sum(impressions) as 'impressions', sum(requests) as 'requests', remote_subid, sum(net_revenue) as 'net_revenue', sum(net_impressions) as 'net_impressions', sum(requests_raw) as 'requests_raw' FROM `views_total_adn` WHERE date = '$strDateAggregate'  group BY date, publisher, advertiser, campaign, country, category, browser, os, origin, paid, remote_subid ");
//$sql_before = "SELECT date, publisher, advertiser, campaign, country, category, browser, os,  sum(cpm) as 'cpm', sum(rpm) as 'rpm', paid, sum(impressions) as 'impressions', sum(requests) as 'requests', remote_subid, sum(net_revenue) as 'net_revenue', sum(net_impressions) as 'net_impressions', sum(requests_raw) as 'requests_raw' FROM `views_total` WHERE date = '$strDateAggregate' and campaign = 14 and publisher <> 56166  group BY date, publisher, advertiser, campaign, country, category, browser, os,  paid, remote_subid ";
echo "SELECT date, publisher, advertiser,domain, campaign, country, category, browser,browser_version, os, origin,created_at,hour, campaign_type, sum(cpm) as 'cpm', sum(rpm) as 'rpm', paid, sum(impressions) as 'impressions', sum(requests) as 'requests', remote_subid, sum(net_revenue) as 'net_revenue', sum(net_impressions) as 'net_impressions', sum(requests_raw) as 'requests_raw' FROM `views_total_adn` WHERE date = '$strDateAggregate'  group BY date, publisher, advertiser, campaign, country, category, browser, os, origin, paid, remote_subid ";
// die($sql_before);
//$viewsDataRows = mysql_query($sql_before);


echo "END fetch views_total:".date("H:i:s")." NO LIMIT<br>";// exit;

$sqlAggregateStats = "";

while($eachRow=mysql_fetch_assoc($viewsDataRows)){
   /* $eachRow["browser_version"] = "0";
    $eachRow["origin"] = "4";
    $eachRow["domain"] = "";*/
      $sqlAggregateStats.= " ('{$strDateAggregate}', '".$eachRow["publisher"]."', '".$eachRow["advertiser"]."', '".$eachRow["domain"]."', '".$eachRow["campaign"]."', '".$eachRow["country"]."', '".$eachRow["category"]."', '".$eachRow["browser"]."', '".$eachRow["browser_version"]."', '".$eachRow["os"]."', '".$eachRow["origin"]."', '".$eachRow["cpm"]."', '".$eachRow["rpm"]."', '".$eachRow["paid"]."', '".$eachRow["impressions"]."', '".$eachRow["requests"]."', '".$eachRow["remote_subid"]."', '".$eachRow["net_revenue"]."', '".$eachRow["net_impressions"]."','".$eachRow["created_at"]."' ,'".$eachRow["requests_raw"]."','".$eachRow["campaign_type"]."','".$eachRow["hour"]."'),";
}

print_r($sqlAggregateStats);
// exit;
$viewsDataRows = null; //emptying the memory

if($sqlAggregateStats != ""){

    $sqlDelete = "delete from views_total_light_adn where date = '$strDateAggregate'; ";
    if (!$result=mysql_query($sqlDelete,$link)){
        echo "Error inserting/updating feeds description: " . mysql_error($link)."<br>";
        mail("sharpwebvikas@gmail.com", "error deleting Light Stats - $strDateAggregate", "Error inserting/updating feeds description: $sqlDelete" );
        die("nothing to aggregate line 89 $strDateAggregate");        
    }    

    $sqlAggregateStats = "Insert into views_total_light_adn (date, publisher, advertiser, domain, campaign, country, category, browser, browser_version, os, origin, cpm, rpm, paid, impressions, requests, remote_subid, net_revenue, net_impressions, created_at, requests_raw,campaign_type, hour) values "  .rtrim($sqlAggregateStats, ","). ";";
    //echo "<br>$sqlAggregateStats<br>";
    /**/
    if (!$result=mysql_query($sqlAggregateStats,$link)){
        $str_error.= "Error inserting/updating feeds description: " . mysql_error($link)."\n";
        mail("sharpwebvikas@gmail.com", "error aggregating",$sqlAggregateStats);
        die("something wrong here $sqlAggregateStats");
    }
}else{
    mail("sharpwebvikas@gmail.com", "error aggregating - nothing in this date $strDateAggregate", $strDateAggregate);
    die("nothing to aggregate Light Stats $strDateAggregate");
}

mail("sharpwebvikas@gmail.com","END aggregate_light_day_before_yesterday:".date("H:i:s"),"Yesterday Light Aggregated: $strDateAggregate");// exit;

echo "</pre>";
