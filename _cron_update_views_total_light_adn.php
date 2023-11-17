<?php
die();
//die("killing until better solution comes");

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

// $queryviews = mysql_query("SELECT DISTINCT `date` FROM views_total_adn WHERE month(`date`)>10 AND `date` not in (SELECT DISTINCT `date` FROM views_total_light_adn WHERE month(`date`)>10 ORDER BY `date`) ORDER BY `date`");
// if($queryviews){
//     while($queryviewsfetch = mysql_fetch_assoc($queryviews))
//     {
//         $missing_data[] = $queryviewsfetch['date'];
//     }
// }
// print_r($missing_data); 
// echo "<br>";
// rerun:
$i=0;
$query = mysql_query("SELECT * FROM views_total_adn WHERE `date`='20221213' ORDER BY `id`");
while($queryfetch = mysql_fetch_assoc($query))
{   
                $id=$id+1;
                $cnt=$cnt+1;
                $arrval.= " ('".$i.",'".$id.",'".$queryfetch["date"]."','".$queryfetch["publisher"]."', '".$queryfetch["advertiser"]."', '".$queryfetch["domain"]."', '".$queryfetch["campaign"]."', '".$queryfetch["country"]."', '".$queryfetch["category"]."', '".$queryfetch["browser"]."', '".$queryfetch["browser_version"]."', '".$queryfetch["os"]."', '".$queryfetch["origin"]."', '".$queryfetch["cpm"]."', '".$queryfetch["paid"]."', '".$queryfetch["rpm"]."', '".$queryfetch["impressions"]."', '".$queryfetch["created_at"]."','".$queryfetch["hour"]."','".$queryfetch["requests"]."', '".$queryfetch["remote_subid"]."', '".$queryfetch["net_revenue"]."', '".$queryfetch["net_impressions"]."','".$queryfetch["estimated_revenue"]."' ,'".$queryfetch["requests_raw"]."','".$queryfetch["campaign_type"]."'),";
                setcookie("my_array[".$i."]","'".$queryfetch["publisher"]."'");
                $i++;
}
//"'".$id.",'".$queryfetch["date"]."','".$queryfetch["publisher"]."', '".$queryfetch["advertiser"]."', '".$queryfetch["domain"]."', '".$queryfetch["campaign"]."', '".$queryfetch["country"]."', '".$queryfetch["category"]."', '".$queryfetch["browser"]."', '".$queryfetch["browser_version"]."', '".$queryfetch["os"]."', '".$queryfetch["origin"]."', '".$queryfetch["cpm"]."', '".$queryfetch["paid"]."', '".$queryfetch["rpm"]."', '".$queryfetch["impressions"]."', '".$queryfetch["created_at"]."','".$queryfetch["hour"]."','".$queryfetch["requests"]."', '".$queryfetch["remote_subid"]."', '".$queryfetch["net_revenue"]."', '".$queryfetch["net_impressions"]."','".$queryfetch["estimated_revenue"]."' ,'".$queryfetch["requests_raw"]."','".$queryfetch["campaign_type"]."'"
// setcookie("TestCookie", $cnt);
// echo "START:".date("H:i:s")."<br>";
//     $arrval = "";
//     $cnt = 0;
//     $i=0;
//     $lastidquery = mysql_fetch_assoc(mysql_query("SELECT id FROM test9 WHERE `date`='20221213' ORDER BY `id` desc limit 1"));
//     $lastid=$lastidquery['id'];
//     echo $lastid." lastid <br>";
//     if(isset($lastid))
//     {
//         echo "check SELECT * FROM views_total_adn WHERE `date`='20221213' AND `id`>$lastid ORDER BY `id` limit 10 <br>";
//         $query = mysql_query("SELECT * FROM views_total_adn WHERE `date`='20221213' AND `id`>$lastid ORDER BY `id`");
//     }
//     else
//     {
//         $query = mysql_query("SELECT * FROM views_total_adn WHERE `date`='20221213' ORDER BY `id`");
//     }
//     $idquery = mysql_fetch_assoc(mysql_query("SELECT id FROM views_total_light_adn WHERE NOT EXISTS (SELECT 1 FROM views_total_light_adn t2 WHERE t2.id = views_total_light_adn.id + 1) limit 1"));
//     $id=$idquery['id'];
//             while($queryfetch = mysql_fetch_assoc($query))
//             {   
//                 $id=$id+1;
//                 $cnt=$cnt+1;
//                 $arrval.= " ('".$id.",'".$queryfetch["date"]."','".$queryfetch["publisher"]."', '".$queryfetch["advertiser"]."', '".$queryfetch["domain"]."', '".$queryfetch["campaign"]."', '".$queryfetch["country"]."', '".$queryfetch["category"]."', '".$queryfetch["browser"]."', '".$queryfetch["browser_version"]."', '".$queryfetch["os"]."', '".$queryfetch["origin"]."', '".$queryfetch["cpm"]."', '".$queryfetch["paid"]."', '".$queryfetch["rpm"]."', '".$queryfetch["impressions"]."', '".$queryfetch["created_at"]."','".$queryfetch["hour"]."','".$queryfetch["requests"]."', '".$queryfetch["remote_subid"]."', '".$queryfetch["net_revenue"]."', '".$queryfetch["net_impressions"]."','".$queryfetch["estimated_revenue"]."' ,'".$queryfetch["requests_raw"]."','".$queryfetch["campaign_type"]."'),";
            
//                 // $insertquery="INSERT INTO `test9`(`id`,`date`, `publisher`, `advertiser`, `domain`, `campaign`, `country`, `category`, `browser`, `browser_version`, `os`, `origin`, `cpm`, `paid`, `rpm`, `impressions`, `created_at`, `hour`, `requests`, `remote_subid`, `net_revenue`, `net_impressions`, `estimated_revenue`, `requests_raw`, `campaign_type`) VALUES ('".$id."','".$queryfetch["date"]."','".$queryfetch["publisher"]."', '".$queryfetch["advertiser"]."', '".$queryfetch["domain"]."', '".$queryfetch["campaign"]."', '".$queryfetch["country"]."', '".$queryfetch["category"]."', '".$queryfetch["browser"]."', '".$queryfetch["browser_version"]."', '".$queryfetch["os"]."', '".$queryfetch["origin"]."', '".$queryfetch["cpm"]."', '".$queryfetch["paid"]."', '".$queryfetch["rpm"]."', '".$queryfetch["impressions"]."', '".$queryfetch["created_at"]."','".$queryfetch["hour"]."','".$queryfetch["requests"]."', '".$queryfetch["remote_subid"]."', '".$queryfetch["net_revenue"]."', '".$queryfetch["net_impressions"]."','".$queryfetch["estimated_revenue"]."' ,'".$queryfetch["requests_raw"]."','".$queryfetch["campaign_type"]."')";
//                 // echo $insertquery."<br>";
//                 // mysql_query($insertquery);
//                 $i++;
//             }
//             echo "<script>document.write(localStorage.setItem('records_array', '".$arrval."'))</script>";

//             echo "<script>console.log('".$arrval."')</script>";
// if($i == 10)
// {
//     goto rerun;
// }




// do
// {
   
   
// }
// while($i <= 10);

// if($i == 10)
// {
    
//     $insertquery="INSERT INTO `test9`(`id`,`date`, `publisher`, `advertiser`, `domain`, `campaign`, `country`, `category`, `browser`, `browser_version`, `os`, `origin`, `cpm`, `paid`, `rpm`, `impressions`, `created_at`, `hour`, `requests`, `remote_subid`, `net_revenue`, `net_impressions`, `estimated_revenue`, `requests_raw`, `campaign_type`) VALUES ".rtrim($arrval, ","). ";";
//     echo $insertquery;
//     // goto rerun;
// }
// print_r($arr_views_total_adn);
// echo count($arr_views_total_adn);
// echo "<br>";

// $queryviewslight = mysql_query("SELECT DISTINCT `date` FROM views_total_light_adn WHERE month(`date`)>10 ORDER BY `date`");

// if($queryviewslight){
//     while($queryviewslightfetch = mysql_fetch_assoc($queryviewslight))
//     {
//         $arr_views_total_light_adn[] = $queryviewslightfetch['date'];
//     }
// }
// print_r($arr_views_total_light_adn);
// echo count($arr_views_total_light_adn);
// echo "<br>";

// $arr_not_in_vtl[]=array_diff($arr_views_total_adn,$arr_views_total_light_adn);
// $arr_not_in_vtllt[]=array_diff($arr_views_total_light_adn,$arr_views_total_adn);

// print_r($arr_not_in_vtl[0]); 
// echo "<br>";
// foreach($arr_not_in_vtl[0] as $key=>$val){
//     $missing_data[]=$val;
// }

// rerun:
// $lastidquery = mysql_fetch_assoc(mysql_query("SELECT id FROM test9 WHERE `date`='$missing_data[0]' ORDER BY `id` desc limit 1"));
// $lastid=$lastidquery['id'];

// $query = mysql_query("SELECT * FROM views_total_adn WHERE `date`='$missing_data[0]' AND `id`>$lastid ORDER BY `id` limit 50");
// $idquery = mysql_fetch_assoc(mysql_query("SELECT id FROM views_total_light_adn WHERE NOT EXISTS (SELECT 1 FROM views_total_light_adn t2 WHERE t2.id = views_total_light_adn.id + 1) limit 1"));

// $id=$idquery['id'];

//     if($query){
//         $arrval = "";
//         $cnt = 0;
//         $i=0;
//         while($queryfetch = mysql_fetch_assoc($query))
//         {   
//             $id=$id+1;
//             $cnt=$cnt+1;
//             // $arrval.= " ('".$queryfetch["date"]."','".$queryfetch["publisher"]."', '".$queryfetch["advertiser"]."', '".$queryfetch["domain"]."', '".$queryfetch["campaign"]."', '".$queryfetch["country"]."', '".$queryfetch["category"]."', '".$queryfetch["browser"]."', '".$queryfetch["browser_version"]."', '".$queryfetch["os"]."', '".$queryfetch["origin"]."', '".$queryfetch["cpm"]."', '".$queryfetch["paid"]."', '".$queryfetch["rpm"]."', '".$queryfetch["impressions"]."', '".$queryfetch["created_at"]."','".$queryfetch["hour"]."','".$queryfetch["requests"]."', '".$queryfetch["remote_subid"]."', '".$queryfetch["net_revenue"]."', '".$queryfetch["net_impressions"]."','".$queryfetch["estimated_revenue"]."' ,'".$queryfetch["requests_raw"]."','".$queryfetch["campaign_type"]."'),";
//             $arrval.= " ('".$id.",'".$queryfetch["date"]."','".$queryfetch["publisher"]."', '".$queryfetch["advertiser"]."', '".$queryfetch["domain"]."', '".$queryfetch["campaign"]."', '".$queryfetch["country"]."', '".$queryfetch["category"]."', '".$queryfetch["browser"]."', '".$queryfetch["browser_version"]."', '".$queryfetch["os"]."', '".$queryfetch["origin"]."', '".$queryfetch["cpm"]."', '".$queryfetch["paid"]."', '".$queryfetch["rpm"]."', '".$queryfetch["impressions"]."', '".$queryfetch["created_at"]."','".$queryfetch["hour"]."','".$queryfetch["requests"]."', '".$queryfetch["remote_subid"]."', '".$queryfetch["net_revenue"]."', '".$queryfetch["net_impressions"]."','".$queryfetch["estimated_revenue"]."' ,'".$queryfetch["requests_raw"]."','".$queryfetch["campaign_type"]."'),";
//             $i++;
//             if($i == 50){
//                 set_time_limit(300);
//                 $insertquery="INSERT INTO `test9`(`id`,`date`, `publisher`, `advertiser`, `domain`, `campaign`, `country`, `category`, `browser`, `browser_version`, `os`, `origin`, `cpm`, `paid`, `rpm`, `impressions`, `created_at`, `hour`, `requests`, `remote_subid`, `net_revenue`, `net_impressions`, `estimated_revenue`, `requests_raw`, `campaign_type`) VALUES ".rtrim($arrval, ","). ";";
//                 goto rerun;
//             }
//         }
//     }

// echo $cnt;
// echo "<br>";




// echo $insertquery;
// //mysql_query($insertquery);

// echo "<br>";
// $updatequery= "UPDATE `test9` SET `id`=`id` + 20 WHERE `id`=(SELECT `id` FROM `test9` order by id desc limit 1)";
// echo $updatequery;
// mysql_query($updatequery);



echo "END aggregate_total:".date("H:i:s")."<br>";// exit;

exit;