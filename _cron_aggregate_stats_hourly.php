<?php

error_reporting(1);
date_default_timezone_set('America/Los_Angeles');
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 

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
/*
$daysBack = 60; // 3;
$strDateAggregate = date('Ymd', strtotime('-'.$daysBack.' days'));
$daysBack = $daysBack + 365;
$strDateNew = date('Ymd', strtotime('-'.$daysBack.' days'));
$daysBack = $daysBack + 365;
$strDateMoved = date('Ymd', strtotime('-'.$daysBack.' days'));

echo "<br>date queried agg: $strDateAggregate  - new: $strDateNew - moved: $strDateMoved <br>";
//die;
/*
$viewsData = mysql_query("SELECT created_at FROM `views_advertiser` where date = '$strDateAggregate' group by created_at");

$changeHour = $sqlAggregateStats = "";

while($eachRow=mysql_fetch_assoc($viewsData)){
    //echo "<br>ts:".$eachRow["created_at"] ." hour:".date('H', $eachRow["created_at"]);
    $hour = date('H', $eachRow["created_at"]);
    $sqlUpdate.= $eachRow["created_at"].",";
    if($changeHour != $hour && $changeHour != ""){
        $sqlUpdate = "update views_advertiser set hour = ".$hour." where created_at in (".rtrim($sqlUpdate, ",").");";
        //if (!$result=mysql_query($sqlUpdate,$link)){
        //     echo "Error inserting/updating feeds description: " . mysql_error($link)."<br>";
        //}    
        echo "$sqlUpdate <br>";        
        $sqlUpdate = "";
    }
    $changeHour = $hour;
}
*/
//echo "END view_advertiser:".date("H:i:s")."<br>";// exit;

// GET LAST INSERTED RECORD IN VIEWS TABLE FROM DATABASE    
//$strDateAggregate = date('Ymd', strtotime('-'.$daysBack.' days'));
$strDateAggregate = date('Ymd',strtotime("-2 hour"));
$hour = date('H',strtotime("-2 hour"));
$daysBack = (date('Ymd') - $strDateAggregate); //2;

//echo "daysBack $daysBack";

$daysBack = $daysBack + 365;
$strDateNew = date('Ymd', strtotime('-'.$daysBack.' days'));
$daysBack = $daysBack + 365;
$strDateMoved = date('Ymd', strtotime('-'.$daysBack.' days'));

echo "<br>date queried agg: $strDateAggregate  - new: $strDateNew - moved: $strDateMoved - hour: $hour <br>";
//die;
/**/

/**/
//$sql = "update views_total_adn set date = '20191020 ' where date = '20171020 ' and hour = '11';";
$sql = "delete from views_total_adn where date = '{$strDateNew}' and hour = '{$hour}';";
$viewsData = mysql_query($sql);
echo "between";
//$sql = "update views_advertiser set date = '20191020 ' where date = '20171020 ' and hour = '11';";
$sql = "delete from views_advertiser where date = '{$strDateNew}' and hour = '{$hour}';";
$viewsData = mysql_query($sql);
echo "end";
//die;
/**/

$viewsData = mysql_query("SELECT hour, `created_at` FROM `views_advertiser` where date = '{$strDateAggregate}' and hour = '{$hour}' group by hour ORDER BY `hour` desc");

$sqlAggregateStats = "";

$count = 0;

while($eachRow=mysql_fetch_assoc($viewsData)){
    $viewsDataRows = mysql_query("SELECT date, publisher, advertiser, domain, campaign, country, category, browser, os, origin, sum(cpm) as 'cpm', paid, sum(impressions) as 'impressions', remote_subid, sum(net_revenue) as 'net_revenue', sum(net_impressions) as 'net_impressions'  FROM `views_advertiser` WHERE date = '$strDateAggregate' and hour = ".$eachRow["hour"]." group BY date, publisher, advertiser, domain, campaign, country, category, browser, os, origin, paid, remote_subid ");

    $str_created_at = $eachRow["created_at"];

    while($eachAdvertiserRow=mysql_fetch_assoc($viewsDataRows)){
        $eachAdvertiserRow["browser_version"] = "0";
        $eachAdvertiserRow["remote_subid"] = $eachAdvertiserRow["remote_subid"] == "" ? 0 : $eachAdvertiserRow["remote_subid"];
        $sqlAggregateStats.= " ('{$strDateNew}', '".$eachAdvertiserRow["publisher"]."', '".$eachAdvertiserRow["advertiser"]."', '".$eachAdvertiserRow["domain"]."', '".$eachAdvertiserRow["campaign"]."', '".$eachAdvertiserRow["country"]."', '".$eachAdvertiserRow["category"]."', '".$eachAdvertiserRow["browser"]."', '".$eachAdvertiserRow["browser_version"]."', '".$eachAdvertiserRow["os"]."', '".$eachAdvertiserRow["origin"]."', '".$eachAdvertiserRow["cpm"]."', '".$eachAdvertiserRow["paid"]."', '".$eachAdvertiserRow["impressions"]."', '".$str_created_at ."', ".$eachRow["hour"].", '".$eachAdvertiserRow["remote_subid"]."', '".$eachAdvertiserRow["net_revenue"]."', '".$eachAdvertiserRow["net_impressions"]."'),";

    }


    if($sqlAggregateStats != ""){
        $sqlAggregateStats = "insert into views_advertiser (date, publisher, advertiser, domain, campaign, country, category, browser, browser_version, os, origin, cpm, paid, impressions, created_at, hour, remote_subid, net_revenue, net_impressions) values "  .rtrim($sqlAggregateStats, ","). ";";
        //echo "count $count \n $sqlAggregateStats<br>$count";
        //mail("fabricio@yeesshh.com","q", $sqlAggregateStats);
        //die;
        //echo "count: $count <br> \n";
        /**/
        if (!$result=mysql_query($sqlAggregateStats,$link)){
            $strError = "Error inserting/updating feeds description views_advertiser: " . mysql_error($link)."\n <br>";
            mail("fabricio@yeesshh.com", "Aggregation Failed views_advertiser $strDateNew - $hour", $strError);
            die($strError);
        }
        $sqlAggregateStats = "";
        /**/
        //echo $result;
        //die;
    }else{
        die("nothing to aggregate line 68");
    }

    //echo "END aggregate_advertiser:".date("H:i:s")."<br>";// exit;    

    //die("end 51 <br> $sqlAggregateStats ");
}


echo "END view_advertiser:".date("H:i:s")."<br>";// exit;


//die("final line 99");
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$viewsData = mysql_query("SELECT hour, `created_at` FROM `views_total_adn` where date = '{$strDateAggregate}' and hour = '{$hour}'  group by hour ORDER BY `hour` desc");


$sqlAggregateStats = "";

while($eachRow=mysql_fetch_assoc($viewsData)){
    //no browser version - in the future will need to be added
    $viewsDataRows = mysql_query("SELECT date, publisher, advertiser, domain, campaign, country, category, browser, os, origin, sum(cpm) as 'cpm', sum(rpm) as 'rpm', paid, sum(impressions) as 'impressions', remote_subid, sum(net_revenue) as 'net_revenue', sum(net_impressions) as 'net_impressions' FROM `views_total_adn` WHERE date = '$strDateAggregate' and hour = '".$eachRow["hour"]."' group BY date, publisher, advertiser, domain, campaign, country, category, browser, os, origin, paid,remote_subid ");

    $str_created_at = $eachRow["created_at"];

    while($eachRowTotal=mysql_fetch_assoc($viewsDataRows)){
        $eachRowTotal["browser_version"] = "0";
        $eachRowTotal["remote_subid"] = $eachRowTotal["remote_subid"] == "" ? 0 : $eachRowTotal["remote_subid"];
        $sqlAggregateStats.= " ('{$strDateNew}', '".$eachRowTotal["publisher"]."', '".$eachRowTotal["advertiser"]."', '".$eachRowTotal["domain"]."', '".$eachRowTotal["campaign"]."', '".$eachRowTotal["country"]."', '".$eachRowTotal["category"]."', '".$eachRowTotal["browser"]."', '".$eachRowTotal["browser_version"]."', '".$eachRowTotal["os"]."', '".$eachRowTotal["origin"]."', '".$eachRowTotal["cpm"]."', '".$eachRowTotal["rpm"]."', '".$eachRowTotal["paid"]."', '".$eachRowTotal["impressions"]."', '".$str_created_at ."', ".$eachRow["hour"].", '".$eachRowTotal["remote_subid"]."', '".$eachRowTotal["net_revenue"]."', '".$eachRowTotal["net_impressions"]."'),";
    }

    if($sqlAggregateStats != ""){
        $sqlAggregateStats = "insert into views_total_adn (date, publisher, advertiser, domain, campaign, country, category, browser, browser_version, os, origin, cpm, rpm, paid, impressions, created_at, hour, remote_subid, net_revenue, net_impressions) values "  .rtrim($sqlAggregateStats, ","). ";";
        //echo "<br>$sqlAggregateStats<br>";
        /**/
        if (!$result=mysql_query($sqlAggregateStats,$link)){
            $strError = "Error inserting/updating feeds description views_advertiser: " . mysql_error($link)."\n <br>";
            mail("fabricio@yeesshh.com", "Aggregation Failed views_total_adn $strDateNew - $hour", $strError);
            die($strError);
        }
        $sqlAggregateStats = "";
    }else{
        die("nothing to aggregate line 104");
    }

}


echo "END view_advertiser:".date("H:i:s")."<br>";// exit;

echo "END aggregate_advertiser:".date("H:i:s")."<br>";// exit;

//die("before moving");
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//now moving data
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$newDate = $strDateMoved; //moving 2 years back
$oldDate = $strDateAggregate; //raw data from
$sqlUpdate = "update views_total_adn set date = '{$newDate}' where date = '{$oldDate}' and hour = '{$hour}'; ";

echo "START moving views_total_adn:".date("H:i:s")."<br>";// exit;
echo $sqlUpdate."<br>";
/**/
if (!$result=mysql_query($sqlUpdate,$link)){
    echo "Error inserting/updating feeds description: " . mysql_error($link)."<br>";
}
/**/

$newDate = $strDateAggregate; //moving aggregated data
$oldDate = $strDateNew; //aggregated data from
$sqlUpdate = "update views_total_adn set date = '{$newDate}' where date = '{$oldDate}' and hour = '{$hour}'; ";

echo $sqlUpdate."<br>";
/**/
if (!$result=mysql_query($sqlUpdate,$link)){
    echo "Error inserting/updating feeds description: " . mysql_error($link)."<br>";
}
/**/

echo "START moving advertiser:".date("H:i:s")."<br>";// exit;

$newDate = $strDateMoved; //moving 2 years back
$oldDate = $strDateAggregate; //raw data from
$sqlUpdate = "update views_advertiser set date = '{$newDate}' where date = '{$oldDate}' and hour = '{$hour}'; ";

echo "START moving views_advertiser:".date("H:i:s")."<br>";// exit;
echo $sqlUpdate."<br>";
/**/
if (!$result=mysql_query($sqlUpdate,$link)){
    echo "Error inserting/updating feeds description: " . mysql_error($link)."<br>";
}
/**/

$newDate = $strDateAggregate; //moving aggregated data
$oldDate = $strDateNew; //aggregated data from
$sqlUpdate = "update views_advertiser set date = '{$newDate}' where date = '{$oldDate}' and hour = '{$hour}'; ";

echo $sqlUpdate."<br>";
/**/
if (!$result=mysql_query($sqlUpdate,$link)){
    echo "Error inserting/updating feeds description: " . mysql_error($link)."<br>";
}
/**/

echo "</pre>";

echo "</pre>";