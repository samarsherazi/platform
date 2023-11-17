<?php
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '4096M');
error_reporting(-1);

date_default_timezone_set("America/Los_Angeles");

require_once 'config.php';
$unix_ts_start = (int)strtotime("2023-01-18");
$unix_ts_end   = (int)strtotime("2023-01-19");


$ts_ranges = [];

$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views_test_new_18` ORDER BY `id` DESC LIMIT 0,1"));
$start = $viewsData['created_at']? $viewsData['created_at'] : $unix_ts_start ;
// $start = $unix_ts_start;
// while( $unix_ts_end > $start )
// {
    if($unix_ts_end > $start)
    {
    $new_value = $start+3600;
    $ts_ranges[$start] = $new_value-1;
    $start = $new_value;
// }

print_r($ts_ranges);
echo "\n\n";

$views_query = "INSERT INTO `views_test_new_18` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`created_at`,`impression_id`,`invalid_reason`,`remote_subid`,`campaign_type`,`net_revenue`,`net_impressions`) VALUES ";

foreach ($ts_ranges as $from => $to)
{
    $data= array();
$data['option'] = "main";
$data['from'] = $from;
$data['to'] = $to;
$date = date("Ymd",$data["from"]); //date('Ymd');
$import_time = $time = $to; //insert time
$import_hour = date('H', $from);

$check_s = date("Y-m-d",$data["from"]);
$check_e = date("Y-m-d",$data["to"]);

if($check_s != $check_e){   
    $data['to'] = strtotime(date("Y-m-d",$data["from"])." 23:59:59");
    $time = $data['to'] + 1;
}
    $info = date("Y-m-d H:i:s",$from)." -> ".date("Y-m-d H:i:s",$to);

    $endpoint_old = "https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/stats/rtb_legacy_click_logs?from={$from}&to={$to}";
			 $url = "https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/stats/rtb_legacy_click_logs ";

	$endpoint_new = "https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/stats/rtb_legacy_click_logs_aligned?from={$from}&to={$to}";
   
    $data_new = file_get_contents($endpoint_new);
    $data_new = json_decode($data_new,true);

	
    foreach ( $data_new["clicks"] as $click_id => $click_id_data )
    {
        if($click_id_data["status"] == 0){//$click_id_data["publisher_cost"];
            $status = 2;
        }else{
            $status = $click_id_data["status"];
        }
        $views_query.=  "('".$date."','".$click_id_data["publisher_id"]."','".$click_id_data["advertiser_id"]."','".$click_id_data["subid"]."','".$click_id_data["winner_id"]."','".$click_id_data["country"]."','".$click_id_data["category_id"]."','".$click_id_data["browser_id"]."','".$click_id_data["browser_version"]."','".$click_id_data["os_id"]."',4,'".$click_id_data["publisher_cost"]."','".$status."','".$time."','".$click_id."', '".$click_id_data["invalid_reason"]."', '".$click_id_data["remote_subid"]."','".$click_id_data["winner_type"]."',0.00,0 ),";

           
    }


}
$views_queryval= rtrim($views_query, ',');
$views_queryval = mysql_query($views_queryval);
echo "done 90";
    }
    echo "complete";