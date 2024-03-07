<?php


// die('checking server response');
session_start();
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 1800); // Changed from 0 to 1800 just to have some kind of a limit. 
ini_set('memory_limit', '4096M');
error_reporting(1);

echo "starttime".date("Y-m-d h:i:s");

/** Adnan addition */
/*
define("PID_PATH",__FILE__.".pid");
function exit_event() {
    unlink(PID_PATH);
}
if ( file_exists(PID_PATH) ) {
    die("Old process still running");
}
register_shutdown_function("exit_event");
$script_pid = getmypid();
file_put_contents(PID_PATH,$script_pid);
/** End */

function roundToNext10Min(\DateTime $dt, $precision = 10) {
    $s = $precision * 60;
    $dt->setTimestamp($s * ceil($dt->getTimestamp() / $s));
    return $dt;
}
//  
//today we are groupping all imported data by 10 minutes
//based on this value, if we need to store even less rows
//the $import_value should group by 30 minutes instead of every 10 minutes
//$dt = roundToNext10Min(new DateTime($str)); 


require_once __DIR__ . '/config.php';
echo "START:".date("H:i:s")."<br>";

function CallAPI($data)
{

     $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/stats/rtb_legacy_click_logs_aligned',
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

$Setfrom = "1661968322"; /// riday, December 10, 2021 12:00:01 AM
//$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views_adn` ORDER BY `id` DESC LIMIT 0,1"));
$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views_adn` ORDER BY `created_at` DESC LIMIT 0,1"));

print_r($viewsData);

// DEFINE SOME VARIABLE TO USE IN SCRIPT
$from = $viewsData['created_at']? $viewsData['created_at'] : $Setfrom ;

print_r($viewsData);



$to = time() - (60*3);
if(($to - $from) > 750){
    //we do not allow big updates we force max 750
    $to = $from + 700;
}

$data= array();
$data['option'] = "main";
$data['from'] = $from;
$data['to'] = $to;
$apidata = array(
                    'to' => $to,
                    'from' => $from
                );
$date = date("Ymd",$data["from"]); //date('Ymd');
$import_time = $time = $to; //insert time
$import_hour = date('H', $from);

print_r($apidata);
//we have to make sure that we don't overlap dates
$check_s = date("Y-m-d",$data["from"]);
$check_e = date("Y-m-d",$data["to"]);


if($check_s != $check_e){



    //since we are overlapping dates we need to correct this and force 
    //the same date all the way upto the last second of the same date    
    $data['to'] = strtotime(date("Y-m-d",$data["from"])." 23:59:59");
    $time = $data['to'] + 1; //adding 1 second to take it to the start of the following day
}


// CALL API AND GET JSON RESULT
$apidata1 = json_encode($apidata);
echo "<br>";
echo "apidata1 : " .$apidata1;
echo "<br>";
$result =  CallAPI($apidata1);


try {
    $resultArray1 = json_decode($result);
} catch (Exception $e) {
   echo "me In no Data";
   mail("fabricio@yeesshh.com","JSON Decode Failed", "last inserted time:".$to . "\n \n" .print_r($e->getMessage(), true)); 
}






$resultArray  = $resultArray1;
$result = null;
/// for views table   //
$views_query = "INSERT INTO `views_adn` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`created_at`,`impression_id`,`invalid_reason`,`remote_subid`,`campaign_type`,`net_revenue`,`net_impressions`,`is_brand`,`brand_category`,`rpm`) VALUES ";

/*$views_total_query = "";
$views_check_query = "";
$views_today_query = "";
$views_track_query= "";*/

$view_groupped_tracked = $view_groupped = $campiagn_details = [];

$empty_subid = 0;

// PROCESS API DATA
//foreach ($resultArray as $key => $value) {

if(isset($resultArray->clicks->error) == "no data"){
    echo "me In no Data";
    mail("fabricio@yeesshh.com","ADN download no data", "last inserted time:".$to . "\n \n" .print_r($resultArray, true));
    $views_query .= " ('$date','','','','','','','','','','','','".$resultArray->clicks->error."','$time','".$resultArray->clicks->error."','','','','','',0,0,0)";
}else{


        foreach ($resultArray->clicks as $key => $value) {
            $advertiserCost = isset($value->advertiser_cost) ? $value->advertiser_cost : 0;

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



            //$value->remote_subid = 0; //forcing it to 0 until we have them in the compiled stats also

            //moving the budget couting to only valid impressions
            //$campiagn_details[$value->campaign_id]['budget'] = number_format($campiagn_details[$value->campaign_id]['budget'] + $value->advertiser_cost,5);


            $campiagn_details[$value->winner_id]['count'] = $campiagn_details[$value->winner_id]['count']+1;
            $campiagn_details[$value->winner_id]['campaign_type'] = $value->winner_type;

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
            
            if(isset($view_groupped_tracked[$unique_id_track]['impressions'])){
                $view_groupped_tracked[$unique_id_track]['impressions']++;
            }else{
                $view_groupped_tracked[$unique_id_track]['impressions'] = 1;    
            }
            end($resultArray->clicks);
            if ($key === key($resultArray->clicks)){
               
                //$views_query.= " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->browser_version','$value->os_id','4','$value->publisher_cost','$status','$time','$key','".$value->invalid_reason."','".$value->remote_subid."')"; 

                $views_query.=  "('".$date."','".$value->publisher_id."','".$value->advertiser_id."','".$value->subid."','".$value->winner_id."','".$value->country."','".$value->category_id."','".$value->browser_id."','".$value->browser_version."','".$value->os_id."',4,'".$value->publisher_cost."','".$status."','".$time."','".$key."', '".$invalid."', '".$value->remote_subid."','".$value->winner_type."',0.00,0, $value->is_brand, $value->brand_category, $advertiserCost ),";
 
                $views_check_query.= " ('$value->ip','$value->country','$value->publisher_id','$value->subid','$value->referrer','$value->subid')";
                $views_today_query.= " ('$value->ip','$value->subid','$value->publisher_id')";
                //$views_track_query.= " ('$value->subid','$value->country','$value->publisher_id')";
                
            }else{
                 $views_query.=  "('".$date."','".$value->publisher_id."','".$value->advertiser_id."','".$value->subid."','".$value->winner_id."','".$value->country."','".$value->category_id."','".$value->browser_id."','".$value->browser_version."','".$value->os_id."',4,'".$value->publisher_cost."','".$status."','".$time."','".$key."', '".$invalid."', '".$value->remote_subid."','".$value->winner_type."',0.00,0, $value->is_brand, $value->brand_category, $advertiserCost ),";

              /*  $views_query.= " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->browser_version','$value->os_id','4','$value->publisher_cost','$status','$time','$key','".$value->invalid_reason."','".$value->remote_subid."'),"; */
                
                $views_check_query.= " ('$value->ip','$value->country','$value->publisher_id','$value->subid','$value->referrer','$value->subid'),";

                $views_today_query.= " ('$value->ip','$value->subid','$value->publisher_id'),";
                //$views_track_query.= " ('$value->subid','$value->country','$value->publisher_id'),";
            
            }
        }
}
/**/
    //UPDATE CAMPIAN 
   $strERROR = "";
print_r($campiagn_details);
//die;
 
   foreach ($campiagn_details as $key => $value) {
        $campaignUpdateQuery = "UPDATE `campaigns` SET `budget`=`budget`-'$value[budget]', `imp`=`imp`+'$value[count]', `today_spent`=`today_spent`+'$value[budget]', `today_impressions`=`today_impressions`+'$value[count]' WHERE `id`='$key'";
		//echo "<br>$campaignUpdateQuery";
        if($value["campaign_type"] == "campaign"){
           $userSelectQuery = mysql_query("SELECT `username` FROM `campaigns` WHERE `id`='$key'");
echo "<br>SELECT `username` FROM `campaigns` WHERE `id`='$key'";
            $userData = mysql_fetch_object($userSelectQuery); 

            if($userData){
                echo "UPDATE `users` SET `money` =  `money`-'$value[budget]' WHERE `username` = '$userData->username' ";            
                $userUpdateQuery = mysql_query("UPDATE `users` SET `money` =  `money`-'$value[budget]' WHERE `username` = '$userData->username' ");

                if ( $userUpdateQuery === false ){
                    $strERROR.=  "UPDATE `users` SET `money` =  `money`-'$value[budget]' WHERE `username` = '$userData->username' \n\r ";    
                }
            }
          
			mysql_query($campaignUpdateQuery);
		}
       // echo "REMOVE THIS COMMENT LINE 240";        
   }
/**/
//die;
    if($strERROR != ""){
        mail("fabricio@yeesshh.com", "Stats import failed updating advertiser budget", $strERROR); 
    }


    //UPDATING GROUPPED STATS 
    // preparing data for the view_advertiser and viewtotal table ///

    //echo "<pre>";
   // print_r($view_groupped);
    foreach ($view_groupped as $key => $value) {
        $query_key = explode("@", $key);
        /*echo $value["advertiser_cost"];
           echo '<br>';*/
    $views_advertiser_query.= " ('".$query_key[0]."','".$query_key[1]."','".$query_key[2]."','".$query_key[3]."','".$query_key[4]."','".$query_key[5]."','".$query_key[6]."','".$query_key[7]."','".$query_key[8]."','".$query_key[9]."','4','".$value["advertiser_cost"]."','".$query_key[10]."','".$value["impressions"]."', '$time','$import_hour',0,'".$query_key[12]."',0.00,0,0,'".$query_key[11]."'),";
    //echo "<br>";
       $views_total_query.= " ('".$query_key[0]."','".$query_key[1]."','".$query_key[2]."','".$query_key[3]."','".$query_key[4]."','".$query_key[5]."','".$query_key[6]."','".$query_key[7]."','".$query_key[8]."','".$query_key[9]."','4','".$value["publisher_cost"]."','".$query_key[10]."','".$value["advertiser_cost"]."','".$value["impressions"]."', '$time','$import_hour','".$query_key[12]."',0,0.00,0,0,0,'".$query_key[11]."'),";
          //break;

    }

    //UPDATING GROUPPED STATS
    foreach ($view_groupped_tracked as $key => $value) {
        $view_groupped_tracked[$unique_id_track]['impressions']++;
        $query_key = explode("@", $key);
        $views_track_query.= " ('".$query_key[1]."','".$query_key[2]."','".$query_key[0]."',".$value["impressions"]."),";
    }

    $views_check_query_data = "INSERT INTO `views_check_adn` (`ip`,`country`,`publisher`,`domain`,`pref`,`dref`) VALUES".$views_check_query;
    $views_today_query_data = "INSERT INTO `views_today_adn` (`ip`,`sid`,`publisherid`) VALUES ".$views_today_query." ON DUPLICATE KEY UPDATE times = times+1";
    //$views_track_query_data = "INSERT INTO `views_track` (`sid`,`cc`,`publisher`) VALUES ".$views_track_query." ON DUPLICATE KEY UPDATE imp = imp+1";
    $views_track_query_data = "INSERT INTO `views_track_adn` (`sid`,`cc`,`publisher`,`imp`) VALUES ".rtrim($views_track_query, ",")." ON DUPLICATE KEY UPDATE imp = imp + VALUES(imp)";

    
      /// insertion in the view_advertiser and view_total ////

    $views_advertiser_query = $views_advertiser_query == "" ? "": "INSERT INTO `views_advertiser_adn` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`impressions`,`created_at`,`hour`,`requests`,`remote_subid`,`net_revenue`,`net_impressions`,`estimated_revenue`,`campaign_type`) VALUES ".rtrim($views_advertiser_query, ","). "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), impressions = impressions + VALUES(impressions) ";

       $views_total_query_data = $views_total_query == "" ? "": "INSERT INTO `views_total_adn` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`,`hour`,`remote_subid`,`requests`,`net_revenue`,`net_impressions`,`estimated_revenue`,`requests_raw`,`campaign_type`) VALUES ".rtrim($views_total_query, ",") . "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), rpm = rpm + VALUES(rpm), impressions = impressions + VALUES(impressions) ";
//die($views_track_query_data);

if($empty_subid > 0){
    mail("fabricio@yeesshh.com", "emtpy subid times $empty_subid", $url.print_r($data,true));
}



$views_queryval= rtrim($views_query, ',');

//echo $views_advertiser_query;
//echo "<br>";
//echo "I am here";
//echo $views_total_query_data;


echo "START INSERTS".date("H:i:s")."<br>";
//$views_total_query_data =  mysql_query($views_total_query_data);
//if($views_total_query_data != 0){
//    echo "END views_total:".date("H:i:s")."<br>";
//} else {
//    $msg = mysql_error();
//    mail("fabricio@yeesshh.com", "Views Total SQL Query Failed", $msg);
//}
   
$views_check_query_data = mysql_query($views_check_query_data);

if($views_check_query_data != 0){
    echo "END views_check:".date("H:i:s")."<br>";
} else {
    mysql_error();
    mail("fabricio@yeesshh.com", "Views Check SQL Query Failed" , $msg);
}

 
$views_today_query_data = mysql_query($views_today_query_data);

if($views_today_query_data != 0){
    echo "END views_today:".date("H:i:s")."<br>";// exit; 
} else {
    mysql_error();
    mail("fabricio@yeesshh.com", "Views Today SQL Query Failed" , $msg);
}

   
$views_queryval = mysql_query($views_queryval);

if($views_queryval != 0){
    echo "END views_query:".date("H:i:s")."<br>";// exit; 
} else {
    mysql_error();
    mail("fabricio@yeesshh.com", "Views Query SQL Query Failed" , $msg);
}
  
//   // mysql_query($views_advertiser_query);
// echo "END view_advertiser:".date("H:i:s")."<br>";// exit;

$views_track_query_data = mysql_query($views_track_query_data);

if($views_track_query_data != 0){
    echo "END views_track:".date("H:i:s")."<br>";// exit; 
} else {
    mysql_error();
    mail("fabricio@yeesshh.com", "Views Track SQL Query Failed" , $msg);
}
  

$resultArray = null;

echo "endtime".date("Y-m-d h:i:s");