<?php
ini_set('display_startup_errors',0);
ini_set('display_errors',0);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '1024M');
error_reporting(-1);

$filename  = "download.csv";

header('Content-Type: application/csv');
header('Content-Disposition: attachment; filename="'.$filename.'";');



require_once 'config.php';
// echo "START:".date("H:i:s")."<br>";
// FUNCTION TO CALL API 


/*
$viewsData = mysql_query("SELECT date, publisher, publishers.publishername, publishers.publisherfeedname, publishers.adxpublisherfeedid_display, domain, campaign, country, category, browser, browser_version, os, paid,
sum(cpm) as cpm, sum(rpm) as rpm, sum(impressions) as impressions
FROM `views_total` 
left join publishers on views_total.publisher = publishers.id
WHERE date >= '20190801' and date <= '20190819'
GROUP by date, publisher, domain, campaign, country, category, browser, browser_version, os, paid");
*/

$f = fopen('php://output', 'w');
$delimiter = ";";

$viewsData = mysql_query("SELECT date, publisher, publishers.publishername, publishers.publisherfeedname, publishers.adxpublisherfeedid_display, domain, campaign, country, paid, /*invalid_reason,*/
sum(cpm) as cpm, sum(rpm) as rpm, sum(impressions) as impressions
FROM `views_total` 
left join publishers on views_total.publisher = publishers.id
WHERE date >= '20190821' and date <= '20190827'
GROUP by date, publisher, domain, campaign, paid /*, invalid_reason*/");


echo "DATE;PUBLISHERID;PUBLISHERNAME;PUBLISHERFEEDNAME;TOKEN;SUBID;CAMPAIGN;COUNTRY;STATUS;COST;REVENUE;IMPRESSIONS;\n";
while($eachRow=mysql_fetch_assoc($viewsData)){
    //echo $eachRow["date"].";".$eachRow["publisher"].";".$eachRow["publishername"].";".$eachRow["publisherfeedname"].";".$eachRow["adxpublisherfeedid_display"].";".$eachRow["domain"].";".$eachRow["campaign"].";".$eachRow["country"].";".$eachRow["category"].";".$eachRow["browser"].";".$eachRow["browser_version"].";".$eachRow["os"].";".$eachRow["paid"].";".$eachRow["cpm"].";".$eachRow["rpm"].";".$eachRow["impressions"].";";
    $eachRow["paid"] = $eachRow["paid"] == 2 ? "INVALID" : "VALID";
    $eachRow["cpm"] = str_replace(".", ",", $eachRow["cpm"]);
    $eachRow["rpm"] = str_replace(".", ",", $eachRow["rpm"]);
    $line =  $eachRow["date"].";".$eachRow["publisher"].";".$eachRow["publishername"].";".$eachRow["publisherfeedname"].";".$eachRow["adxpublisherfeedid_display"].";".$eachRow["domain"].";".$eachRow["campaign"].";".$eachRow["country"].";".$eachRow["paid"].";".$eachRow["cpm"].";".$eachRow["rpm"].";".$eachRow["impressions"].";"/*.$eachRow["invalid_reason"].";"*/;
    echo $line;
    echo "\n";
    //fputcsv($f, $line, $delimiter);
}

$eachRow = null; $viewsData = null;