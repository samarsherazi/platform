<?php
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
error_reporting(-1);



$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");

// GET LAST INSERTED RECORD IN VIEWS TABLE FROM DATABASE
$viewsData = mysql_query('SELECT "20190701" as date, va.`publisher`, va.`advertiser`, va.`domain`, va.`campaign`, va.`country`, va.`category`, va.`browser`, va.`browser_version`, va.`os`, va.`origin`, va.`cpm` as `rpm`, (va.`cpm`*0.7) as `cpm`,va.`paid`, va.`impressions`,  va.created_at
FROM views_advertiser va
WHERE date = "20190701"  
ORDER BY `va`.`created_at`  asc');

$query_counter = 0;        
$str_error = $strValues = "";
$line = 1;
$num_queries = 1;
$strMail = "";
while($viewRow=mysql_fetch_assoc($viewsData)){
     // print_r($conversionRow);exit;
    //$countCon = $countCon+$conversionRow[counter];
    //we are populating this array with the campaign + pubid + subid which have had conversions in the past X time

    if($viewRow["browser_version"] == ""){
        $viewRow["browser_version"] = $viewRow["created_at"];
    }

    $strValues.= "('".$viewRow["date"]."','".$viewRow["publisher"]."','".$viewRow["advertiser"]."','".$viewRow["domain"]."','".$viewRow["campaign"]."','".$viewRow["country"]."','".$viewRow["category"]."','".$viewRow["browser"]."','".$viewRow["browser_version"]."','".$viewRow["os"]."','".$viewRow["origin"]."','".$viewRow["cpm"]."','".$viewRow["paid"]."','".$viewRow["rpm"]."','".$viewRow["impressions"]."','".$viewRow["created_at"]."'),";
    

    if($query_counter == 10){
        $strSQL = "insert into views_total 
(`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`)  VALUES ".rtrim($strValues, ","). " ;";
        $query_counter = 0;        
        $strValues = "";
        //echo "<br>$num_queries:";
        $strMail.= "qn: $num_queries - ".$strSQL."\n";
        if (!$result=mysql_query($strSQL,$link)){
            $str_error.= "Error inserting/updating feeds description: " . mysql_error($link)."\n";
            echo "<br> error: $strSQL ".mysql_error($link);
            echo "<br> mail: $strMail";
            mail("fabricio@yeesshh.com", "query ".time(), "$strMail");
            die;
        }
        
        $num_queries++;
        //die;
    }else{
        $query_counter++;    
    }

    //echo $line." ";
    //$line++;
    //die($strSQL);
}

echo $str_error;

if($strValues != ""){
    $strSQL = "insert into views_total 
(`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`)  VALUES ".rtrim($strValues, ","). " ;";
    mysql_query($strSQL);
}
echo "OK";