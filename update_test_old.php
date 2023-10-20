<?php

//die('checking server response');
session_start();
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '4096M');
error_reporting(1);

echo "starttime".date("Y-m-d h:i:s");


function roundToNext10Min(\DateTime $dt, $precision = 10) {
    $s = $precision * 60;
    $dt->setTimestamp($s * ceil($dt->getTimestamp() / $s));
    return $dt;
}


require_once 'config.php';
echo "START:".date("H:i:s")."<br>";
// echo "checking";
// exit;
// FUNCTION TO CALL API 

function CallAPI($data)
{

     $curl = curl_init();
    curl_setopt_array($curl, array(
        
        CURLOPT_URL => 'https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/stats/rtb_legacy_click_logs',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    //echo $response;

    return $response;
}

$Setfrom = "1673485201"; /// Thursday, January 12, 2023 1:00:01 AM
$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views_total_adn_test_old` ORDER BY `id` DESC LIMIT 0,1"));


// DEFINE SOME VARIABLE TO USE IN SCRIPT
$from = $viewsData['created_at']? $viewsData['created_at'] : $Setfrom ;
$to = time() - (60*3);
if(($to - $from) > 750){
    //we do not allow big updates we force max 750
    $to = $from + 180;
}
echo $to;

    $data= array();
    $data['option'] = "main";
    $data['from'] = $from;
    $data['to'] = $to;
    $apidata = array(
                        'to' => $to,
                        'from' => $from
                    );
    $date = gmdate("Ymd",$data["from"]); //date('Ymd');
    $import_time = $time = $to; //insert time
    $import_hour = date('H', $from);
    
    print_r($apidata);
    //we have to make sure that we don't overlap dates
    $check_s = date("Y-m-d",$data["from"]);
    $check_e = date("Y-m-d",$data["to"]);
    
    
    if($check_s != $check_e){
    
       
        $data['to'] = strtotime(date("Y-m-d",$data["from"])." 23:59:59");
        $time = $data['to'] + 1; //adding 1 second to take it to the start of the following day
    }
    
    
    // CALL API AND GET JSON RESULT
    $apidata1 = json_encode($apidata);
    $result =  CallAPI($apidata1);
    $resultArray1 = json_decode($result);
    $resultArray  = $resultArray1;
    $result = null;
    
    $view_groupped = [];
    
    $empty_subid = 0;
    
    
    
            foreach ($resultArray->clicks as $key => $value) {
    
                // $value->status == 2;
                if($value->status == 0){
                    $status = 2;
                }else{
                    $status = $value->status;
                    //we remove campaign budget only if the impression is valid
                    $campiagn_details[$value->winner_id]['budget'] = number_format($campiagn_details[$value->winner_id]['budget'] + $value->advertiser_cost,5);
                }
    
    
                if(!isset($value->remote_subid)){
                    $value->remote_subid = 0; //if we don't have an remotefeed_subid we force it to be 0
                }
    
    
                $campiagn_details[$value->winner_id]['count'] = $campiagn_details[$value->winner_id]['count']+1;
    
                //grouping data per campaign every import
    
            
                $unique_id = $date."@". $value->publisher_id ."@".$value->advertiser_id."@".$value->subid."@".$value->winner_id."@".$value->country."@".$value->category_id."@".$value->browser_id."@".$value->browser_version."@".$value->os_id."@".$status."@".$value->winner_type."@".$value->remote_subid;
    
                //grouping data per campaign every import - for the views_track table only//
                $unique_id_track = $value->publisher_id ."@".$value->subid."@".$value->country;
    
                if($value->subid == ""){
                    $empty_subid++;
                }
                
                if(isset($view_groupped[$unique_id]['publisher_cost'])){
                    $view_groupped[$unique_id]['publisher_cost']+= @$value->publisher_cost;        
                }else{
                    $view_groupped[$unique_id]['publisher_cost'] = @$value->publisher_cost;        
                }
    
                if(isset($view_groupped[$unique_id]['advertiser_cost'])){
                    $view_groupped[$unique_id]['advertiser_cost']+= @$value->advertiser_cost;
                }else{
                    $view_groupped[$unique_id]['advertiser_cost'] = @$value->advertiser_cost;  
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
    
    
        
        //print_r($views_total_query);
    
      
           $views_total_query_data = $views_total_query == "" ? "": "INSERT INTO `views_total_adn_test_old` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`,`hour`,`remote_subid`,`requests`,`net_revenue`,`net_impressions`,`estimated_revenue`,`requests_raw`,`campaign_type`) VALUES ".rtrim($views_total_query, ",") . "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), rpm = rpm + VALUES(rpm), impressions = impressions + VALUES(impressions) ";
    
    
    
    echo "START INSERTS : Thursday, January 12, 2023 1:00:00 AM <br>";// exit;
    $views_total_query_data =  mysql_query($views_total_query_data);
    if($views_total_query_data != 0){
        echo "END views_total:".date("H:i:s")."<br>";// exit; 
    } else {
        $msg = mysql_error();
    }
    
    $resultArray = null;
    
    echo "endtime : Friday, January 12, 2023 11:59:59 pm";

