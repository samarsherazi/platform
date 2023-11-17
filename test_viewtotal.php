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

$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views_total_adn_new_18` ORDER BY `id` DESC LIMIT 0,1"));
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

	$view_groupped = [];
    foreach ( $data_new["clicks"] as $click_id => $click_id_data )
    {
        if($click_id_data["status"] == 0){//$click_id_data["publisher_cost"];
            $status = 2;
        }else{
            $status = $click_id_data["status"];
        }

        $unique_id = $date."@". $click_id_data["publisher_id"] ."@".$click_id_data["advertiser_id"]."@".$click_id_data["subid"]."@".$click_id_data["winner_id"]."@".$click_id_data["country"]."@".$click_id_data["category_id"]."@".$click_id_data["browser_id"]."@".$click_id_data["browser_version"]."@".$click_id_data["os_id"]."@".$status."@".$click_id_data["winner_type"]."@".$click_id_data["remote_subid"];
        
        if(isset($view_groupped[$unique_id]['publisher_cost'])){
            $view_groupped[$unique_id]['publisher_cost']+= @$click_id_data["publisher_cost"];        
        }else{
            $view_groupped[$unique_id]['publisher_cost'] = @$click_id_data["publisher_cost"];        
        }

        if(isset($view_groupped[$unique_id]['advertiser_cost'])){
            $view_groupped[$unique_id]['advertiser_cost']+= @$click_id_data["advertiser_cost"];
        }else{
            $view_groupped[$unique_id]['advertiser_cost'] = @$click_id_data["advertiser_cost"];  
        }

        if(isset($view_groupped[$unique_id]['impressions'])){
            $view_groupped[$unique_id]['impressions']++;
        }else{
            $view_groupped[$unique_id]['impressions'] = 1;    
        }
        
           
    }

    foreach ($view_groupped as $key => $value) {
        $query_key = explode("@", $key);
    
       $views_total_query.= " ('".$query_key[0]."','".$query_key[1]."','".$query_key[2]."','".$query_key[3]."','".$query_key[4]."','".$query_key[5]."','".$query_key[6]."','".$query_key[7]."','".$query_key[8]."','".$query_key[9]."','4','".$value["publisher_cost"]."','".$query_key[10]."','".$value["advertiser_cost"]."','".$value["impressions"]."', '$time','$import_hour','".$query_key[12]."',0,0.00,0,0,0,'".$query_key[11]."'),";
          

    }
    $views_total_query_data = $views_total_query == "" ? "": "INSERT INTO `views_total_adn_new_18` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`,`hour`,`remote_subid`,`requests`,`net_revenue`,`net_impressions`,`estimated_revenue`,`requests_raw`,`campaign_type`) VALUES ".rtrim($views_total_query, ",") . "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), rpm = rpm + VALUES(rpm), impressions = impressions + VALUES(impressions) ";

}
// print_r($views_total_query_data);
echo $views_total_query_data;
$views_total_query_data =  mysql_query($views_total_query_data);
 mysql_error();
echo "done 90";
    }
    echo "complete";