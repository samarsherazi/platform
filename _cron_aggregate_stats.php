<?php

die("killing until better solution comes");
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


//$strDateAggregate = date('Ymd', strtotime('-8 days'));
//$strDateNew = date('Ymd', strtotime('-373 days'));

$daysBack = 1;
$strDateAggregate = date('Ymd', strtotime('-'.$daysBack.' days'));
$daysBack = $daysBack + 365;
$strDateNew = date('Ymd', strtotime('-'.$daysBack.' days'));
$daysBack = $daysBack + 365;
$strDateMoved = date('Ymd', strtotime('-'.$daysBack.' days'));



echo "<br>date queried agg: $strDateAggregate - new: $strDateNew - moved: $strDateMoved <br>DEL 1 \n";
//mysql_query("delete from views_total_adn where date = '20191024'; ");
//mysql_query("delete from views_total_adn where date = '20171024'; ");
//mysql_query("update views_total_adn set date = '20191024' where date = '20161024'; ");
//mysql_query("update views_total_adn set date = '20161022' where date = '20171022'; ");
//mysql_query("update views_total_adn set date = '20161021' where date = '20171021'; ");
//die;
//mysql_query("delete from views_total_adn where date = '20191026'; ");
//mysql_query("update `views_total_adn` set date = '20161025' WHERE `date` = '20171025'; ");
//die;
//mysql_query("update `views_advertiser` set date = '20191022' WHERE `date` = '20171022'; ");
//die;
/**/
//$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views_total_adn` where date = '$strDateAggregate' ORDER BY `id` DESC LIMIT 0,1"));

$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views_total_adn` where date = '$strDateAggregate' and campaign_type = 'remote' ORDER BY `id` DESC LIMIT 0,1"));

// DEFINE SOME VARIABLE TO USE IN SCRIPT
if(isset($viewsData['created_at'])){
    $str_created_at = $viewsData['created_at'];
}else{
    die("nothing to aggregate");
}

//$onlyYear = substr($strDateAggregate, 0,4);
//$strDateAggregate = str_replace($onlyYear, $onlyYear-2, $strDateAggregate); //for request management

/*
$viewsDataRows = mysql_query("SELECT date, publisher, advertiser, domain, campaign, country, category, browser, os, origin, sum(cpm) as 'cpm', paid, sum(impressions) as 'impressions', sum(requests) as 'requests', remote_subid, sum(net_revenue) as 'net_revenue', sum(net_impressions) as 'net_impressions' FROM `views_advertiser` WHERE date = '$strDateAggregate' group BY date, publisher, advertiser, domain, campaign, country, category, browser, os, origin, paid, remote_subid ");

echo "END view_advertiser:".date("H:i:s")."<br>";// exit;

//echo "SELECT date, publisher, advertiser, domain, campaign, country, category, browser, os, origin, sum(cpm) as 'cpm', paid, sum(impressions) as 'impressions', sum(requests) as 'requests' FROM `views_advertiser` WHERE date = '$strDateAggregate' group BY date, publisher, advertiser, domain, campaign, country, category, browser, os, origin, paid ";

//die("daQuery");

$sqlAggregateStats = "";

while($eachRow=mysql_fetch_assoc($viewsDataRows)){
    $eachRow["browser_version"] = "0";
    $sqlAggregateStats.= " ('{$strDateNew}', '".$eachRow["publisher"]."', '".$eachRow["advertiser"]."', '".$eachRow["domain"]."', '".$eachRow["campaign"]."', '".$eachRow["country"]."', '".$eachRow["category"]."', '".$eachRow["browser"]."', '".$eachRow["browser_version"]."', '".$eachRow["os"]."', '".$eachRow["origin"]."', '".$eachRow["cpm"]."', '".$eachRow["paid"]."', '".$eachRow["impressions"]."', '".$eachRow["requests"]."', '".$eachRow["remote_subid"]."', '".$eachRow["net_revenue"]."', '".$eachRow["net_impressions"]."', '".$str_created_at ."'),";
}

$viewsDataRows = null; //emptying the memory
/*
if($sqlAggregateStats != ""){
    $sqlAggregateStats = "insert into views_advertiser (date, publisher, advertiser, domain, campaign, country, category, browser, browser_version, os, origin, cpm, paid, impressions, requests, remote_subid, net_revenue, net_impressions, created_at) values "  .rtrim($sqlAggregateStats, ","). ";";
    //echo "<br>$sqlAggregateStats<br>";
    /*
    if (!$result=mysql_query($sqlAggregateStats,$link)){
        $str_error.= "Error inserting/updating feeds description: " . mysql_error($link)."\n";
    }
    /*
    //echo $result;
}else{
    die("nothing to aggregate line 68");
}
/**/

echo "END aggregate_advertiser:".date("H:i:s")."<br>";// exit;

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/*
//removing this since it's pretty much already done before, no need to duplicate this
$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views_total_adn` where date = '$strDateAggregate' ORDER BY `id` DESC LIMIT 0,1"));

// DEFINE SOME VARIABLE TO USE IN SCRIPT
if(isset($viewsData['created_at'])){
    $str_created_at = $viewsData['created_at'];
}else{
    die("nothing to aggregate line 81");
}
/**/

//no browser version - in the future will need to be added
//$viewsDataRows = mysql_query("SELECT date, publisher, advertiser, domain, campaign, country, category, browser, os, origin, sum(cpm) as 'cpm', sum(rpm) as 'rpm', paid, sum(impressions) as 'impressions', sum(requests) as 'requests', remote_subid, sum(net_revenue) as 'net_revenue', sum(net_impressions) as 'net_impressions' FROM `views_total_adn` WHERE date = '$strDateAggregate' group BY date, publisher, advertiser, domain, campaign, country, category, browser, os, origin, paid, remote_subid ");
$viewsDataRows = mysql_query("SELECT date, publisher, advertiser, domain, campaign, country, category, browser, os, origin, sum(cpm) as 'cpm', sum(rpm) as 'rpm', paid, sum(impressions) as 'impressions', sum(requests) as 'requests', remote_subid, sum(net_revenue) as 'net_revenue', sum(net_impressions) as 'net_impressions', sum(requests_raw) as 'requests_raw', campaign_type, is_brand, brand_category, created_at  FROM `views_total_adn` WHERE date = '$strDateAggregate' and campaign_type = 'remote'  group BY date, publisher, advertiser, campaign, country, category, browser, os, origin, paid, remote_subid, campaign_type, domain, is_brand, brand_catetory, created_at ");

echo "END views_total_adn:".date("H:i:s")."<br>";// exit;

$sqlAggregateStats = "";

while($eachRow=mysql_fetch_assoc($viewsDataRows)){
    $eachRow["browser_version"] = "0";
    //$eachRow["domain"] = "";
    $sqlAggregateStats.= " ('{$strDateNew}', '".$eachRow["publisher"]."', '".$eachRow["advertiser"]."', '".$eachRow["domain"]."', '".$eachRow["campaign"]."', '".$eachRow["country"]."', '".$eachRow["category"]."', '".$eachRow["browser"]."', '".$eachRow["browser_version"]."', '".$eachRow["os"]."', '".$eachRow["origin"]."', '".$eachRow["cpm"]."', '".$eachRow["rpm"]."', '".$eachRow["paid"]."', '".$eachRow["impressions"]."', '".$eachRow["requests"]."', '".$eachRow["remote_subid"]."', '".$eachRow["net_revenue"]."', '".$eachRow["net_impressions"]."', '".$eachRow["created_at"]."', '".$eachRow["requests_raw"]."', '".$eachRow["campaign_type"]."', '".$eachRow["is_brand"]."', '".$eachRow["brand_category"]."'),";
}

$viewsDataRows = null; //emptying the memory

if($sqlAggregateStats != ""){
    $sqlAggregateStats = "insert into views_total_adn (date, publisher, advertiser, domain, campaign, country, category, browser, browser_version, os, origin, cpm, rpm, paid, impressions, requests, remote_subid, net_revenue, net_impressions, created_at, requests_raw, campaign_type, is_brand, brand_category) values "  .rtrim($sqlAggregateStats, ","). ";";
    //echo "<br>$sqlAggregateStats<br>";
    /**/
    if (!$result=mysql_query($sqlAggregateStats,$link)){
        $str_error.= "Error inserting/updating feeds description: " . mysql_error($link)."\n";
        mail("fabricio@yeesshh", "error aggregating",$sqlAggregateStats);
        die;
    }
}else{
    die("nothing to aggregate line 104");
}

echo "END aggregate_total:".date("H:i:s")."<br>";// exit;
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//clean old dates first
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$sqlDelete = "delete from views_total_adn where date = '{$strDateMoved}' and campaign_type = 'remote'; ";
if (!$result=mysql_query($sqlDelete,$link)){
    echo "Error inserting/updating feeds description: " . mysql_error($link)."<br>";
}

/*
$sqlDelete = "delete from views_advertiser where date = '{$strDateMoved}' and campaign_type = 'remote'; ";
if (!$result=mysql_query($sqlDelete,$link)){
    echo "Error inserting/updating feeds description: " . mysql_error($link)."<br>";
}
*/
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//now moving data
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$newDate = $strDateMoved; //moving 2 years back
$oldDate = $strDateAggregate; //raw data from
$sqlUpdate = "update views_total_adn set date = '{$newDate}' where date = '{$oldDate}' and campaign_type = 'remote'; ";

echo "START moving views_total_adn:".date("H:i:s")."\n";// exit;
echo $sqlUpdate."<br>";
/**/
if (!$result=mysql_query($sqlUpdate,$link)){
    echo "Error inserting/updating feeds description: " . mysql_error($link)."<br>";
}
/**/
echo "START moving views_total_adn 2:".date("H:i:s")."\n";
$newDate = $strDateAggregate; //moving aggregated data
$oldDate = $strDateNew; //aggregated data from
$sqlUpdate = "update views_total_adn set date = '{$newDate}' where date = '{$oldDate}'  and campaign_type = 'remote'; ";

echo $sqlUpdate."<br>";
/**/
if (!$result=mysql_query($sqlUpdate,$link)){
    echo "Error inserting/updating feeds description: " . mysql_error($link)."<br>";
}
/**/

echo "START moving advertiser:".date("H:i:s")."<br>";// exit;

/*
$newDate = $strDateMoved; //moving 2 years back
$oldDate = $strDateAggregate; //raw data from
$sqlUpdate = "update views_advertiser set date = '{$newDate}' where date = '{$oldDate}'; ";

echo "START moving views_advertiser:".date("H:i:s")."<br>";// exit;
echo $sqlUpdate."<br>";
/*
if (!$result=mysql_query($sqlUpdate,$link)){
    echo "Error inserting/updating feeds description: " . mysql_error($link)."<br>";
}
/*

$newDate = $strDateAggregate; //moving aggregated data
$oldDate = $strDateNew; //aggregated data from
$sqlUpdate = "update views_advertiser set date = '{$newDate}' where date = '{$oldDate}'; ";

echo $sqlUpdate."<br>";
/*
if (!$result=mysql_query($sqlUpdate,$link)){
    echo "Error inserting/updating feeds description: " . mysql_error($link)."<br>";
}
/**/

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//clean intermediate dates
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
echo "\nSTART deleting views_total_adn:".date("H:i:s")."\n";// exit;
echo $sqlDelete;

$sqlDelete = "delete from views_total_adn where date = '{$strDateNew}'  and campaign_type = 'remote'; ";
if (!$result=mysql_query($sqlDelete,$link)){
    echo "Error inserting/updating feeds description: " . mysql_error($link)."<br>";
}





mail("fabricio@yeesshh.com", "Daily Aggregation REMOTE FEEDS Finished", "Last error ".mysql_error($link));
echo "</pre>";