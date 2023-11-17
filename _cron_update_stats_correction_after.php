<?php
// die();
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '4096M');
error_reporting(-1);

//mail("fabricio@yeesshh.com","Line 8", "Line 8");
 
function roundToNext10Min(\DateTime $dt, $precision = 10) {
    $s = $precision * 60;
    $dt->setTimestamp($s * ceil($dt->getTimestamp() / $s));
    return $dt;
}

//today we are groupping all imported data by 10 minutes
//based on this value, if we need to store even less rows
//the $import_value should group by 30 minutes instead of every 10 minutes
$dt = roundToNext10Min(new DateTime($str)); 


require_once 'config.php';
// echo "START:".date("H:i:s")."<br>";
// FUNCTION TO CALL API 
function CallAPI($method, $url, $data = false)
{
    $curl = curl_init();

    switch ($method)
    {
        case "POST":
            curl_setopt($curl, CURLOPT_POST, 1);

            if ($data){
                $payload = json_encode(  $data  );

                curl_setopt($curl, CURLOPT_POSTFIELDS, $payload);
            }
            break;
        case "PUT":
            curl_setopt($curl, CURLOPT_PUT, 1);
            break;
        default:
            if ($data)
                $url = sprintf("%s?%s", $url, http_build_query($data));
    }

    //echo($url);die;

    // Optional Authentication:
    curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($curl, CURLOPT_USERPWD, "username:password");
    curl_setopt( $curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));

    //$url = "https://special.fetchit.site/ysh_api/stats.php?from=1560417373&to=1560457373"; //forcing a big import as it seems to be breaking the server
    //$url = "http://sys.fetchit.site/nfUqjglOxccOmQWArmDGjxvvJCYVkt77Ns29HL2wmM73NbhjM3/stats?option=main&from=1560417373&to=1560457373"; //forcing a big 

    echo "url2:".$url;  
    //die;

    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

    $result = curl_exec($curl);

    curl_close($curl);

    return $result;
}


// views_correction = 51
// views_correction_adv = 32
// views_correction_total = 70
// views_correction_check = 6

// mysql_query("DELETE FROM  `views_correction` WHERE `id` > 51");
// mysql_query("DELETE FROM  `views_correction_advertiser` WHERE `id` > 32");
// mysql_query("DELETE FROM  `views_correction_total` WHERE `id` > 70");
// mysql_query("DELETE FROM  `views_correction_check` WHERE `id` > 6");
// mysql_query("DELETE FROM  `views_correction_today`");
// mysql_query("DELETE FROM  `today_copy`");
// mysql_query("DELETE FROM  `views_correction_track`");
// exit;

// GET LAST INSERTED RECORD IN views_correction TABLE FROM DATABASE

//ALTER TABLE `popeyeads_web_db`.`views_correction_total` DROP INDEX `date`, ADD UNIQUE `date` (`date`, `publisher`, `advertiser`, `domain`, `campaign`, `country`, `category`, `browser`, `os`, `origin`, `paid`, `created_at`, `remote_subid`) USING BTREE;
//ALTER TABLE `popeyeads_web_db`.`views_correction_advertiser` DROP INDEX `date_2`, ADD UNIQUE `date_2` (`date`, `publisher`, `advertiser`, `domain`, `campaign`, `country`, `category`, `browser`, `os`, `origin`, `paid`, `created_at`, `remote_subid`) USING BTREE
//mysql_query("ALTER TABLE `popeyeads_web_db`.`views_correction_total` DROP INDEX `date`, ADD UNIQUE `date` (`date`, `publisher`, `advertiser`, `domain`, `campaign`, `country`, `category`, `browser`, `os`, `origin`, `paid`, `created_at`, `remote_subid`) USING BTREE;");
//mysql_query("ALTER TABLE `popeyeads_web_db`.`views_correction_advertiser` DROP INDEX `date_2`, ADD UNIQUE `date_2` (`date`, `publisher`, `advertiser`, `domain`, `campaign`, `country`, `category`, `browser`, `os`, `origin`, `paid`, `created_at`, `remote_subid`) USING BTREE;");
//mysql_query("delete FROM `views_correction_advertiser` WHERE `date` < 20171010 limit 1000000;");
//die;
//mysql_query("delete FROM `views_correction_total` WHERE `date` < 20171010;");
//mysql_query("delete FROM `views_correction` WHERE `id` >= 21031831;");
//mysql_query("delete FROM `views_correction` WHERE date = '20190815' limit 10000;");
//mysql_query("delete FROM `views_correction_advertiser` WHERE date = '20190815'");
//die;
//mail("fabricio@yeesshh.com","Line 99", "Line 99");

$views_correctionData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views_correction` ORDER BY `id` DESC LIMIT 0,1"));
//$views_correctionData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views_correction` where date = '20191013' ORDER BY `id` DESC LIMIT 0,1"));

// DEFINE SOME VARIABLE TO USE IN SCRIPT
$from = $views_correctionData['created_at']? $views_correctionData['created_at'] : time() - (60*5);
// $from =  time() - (60*8880);
// print($from);exit;
//$to = time();
$to = time() - (60*2);
if(($to - $from) > 750){
    //we do not allow big updates we force max 750
    $to = $from + 600;
}

$data= array();
$data['option'] = "main";
$data['from'] = $from;
$data['to'] = $to;
$date = date("Ymd",$data["from"]); //date('Ymd');
$import_time = $time = $to; //insert time
$import_hour = date('H', $from);

//we have to make sure that we don't overlap dates
$check_s = date("Y-m-d",$data["from"]);
$check_e = date("Y-m-d",$data["to"]);

if($check_s != $check_e){
    //since we are overlapping dates we need to correct this and force 
    //the same date all the way upto the last second of the same date    
    $data['to'] = strtotime(date("Y-m-d",$data["from"])." 23:59:59");
    $time = $data['to'] + 1; //adding 1 second to take it to the start of the following day
}

//echo " time 2: $time - dt:".$data['to']." - ";


//$url = 'https://special.fetchit.site/ysh_api/stats.php';
//$url = "http://sys.fetchit.site/nfUqjglOxccOmQWArmDGjxvvJCYVkt77Ns29HL2wmM73NbhjM3/stats?option=main&from=1560417373&to=1560457373"; //forcing a big 
// $url = "http://sys.fetchit.site/nfUqjglOxccOmQWArmDGjxvvJCYVkt77Ns29HL2wmM73NbhjM3/stats";
$url = "https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/stats/rtb_legacy_click_logs ";
$views_correction = array();

//mail("fabricio@yeesshh.com","Line 143", print_r($data, true));


// CALL API AND GET JSON RESULT
$result =  CallAPI('POST',$url,$data);

// echo "URL: ".$url;

// echo "<br>Data <br>";



// print_r($data);

// echo "<br>RESULT<br>";
// print_r($result);exit;
/*
$fp =  fopen('logs/'.date("Ymd").'_cron_update_stats.log', 'a');
fwrite($fp, PHP_EOL ."______________________".date('Y-m-d H:i:s')."_____________________________".PHP_EOL );
fwrite($fp, "____URL___".PHP_EOL ); 
fwrite($fp, print_r($url,1) ); 
fwrite($fp, "____REQUEST___".PHP_EOL ); 
fwrite($fp, print_r($data,1) ); 
fwrite($fp, "____RESPONSE___".PHP_EOL ); 
fwrite($fp, print_r($result,1) ); 
fclose($fp);      
/**/

print_r($data);

// CONVERT JSON TO ARRAY 
$resultArray  =json_decode($result);

$result = null;

$views_correction_query = "INSERT INTO `views_correction` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`created_at`,`impression_id`,`invalid_reason`,`remote_subid`) VALUES ";
$views_correction_total_query = "";
$views_correction_check_query = "";
$views_correction_today_query = "";
$views_correction_track_query= "";
$views_correction_advertiser_query = "";

$view_groupped_tracked = $view_groupped = $campiagn_details = [];

//mail("fabricio@yeesshh.com","Line 185", print_r($result,1));


$empty_subid = 0;
//print_r($resultArray);
// PROCESS API DATA
//foreach ($resultArray as $key => $value) {
if(isset($resultArray->clicks->error) == "no data"){
    mail("fabricio@yeesshh.com","ADN download no data", print_r($resultArray, true));
    $views_correction_query .= " ('$date','','','','','','','','','','','','".$resultArray->clicks->error."','$time','".$resultArray->clicks->error."','','')"; 
}else{
    foreach ($resultArray->clicks as $key => $value) {


        if($value->campaign_id < 10000){
            $value->advertiser_id = 0;
        }


        if($value->status == 0){
            $status = 2;
        }else{
            $status = $value->status;
            //we remove campaign budget only if the impression is valid
            $campiagn_details[$value->campaign_id]['budget'] = number_format($campiagn_details[$value->campaign_id]['budget'] + $value->advertiser_cost,5);
        }

        if(!isset($value->remote_subid)){
            $value->remote_subid = 0; //if we don't have an remotefeed_subid we force it to be 0
        }
        //$value->remote_subid = 0; //forcing it to 0 until we have them in the compiled stats also

        //moving the budget couting to only valid impressions
        //$campiagn_details[$value->campaign_id]['budget'] = number_format($campiagn_details[$value->campaign_id]['budget'] + $value->advertiser_cost,5);
        $campiagn_details[$value->campaign_id]['count'] = $campiagn_details[$value->campaign_id]['count']+1;

        //grouping data per campaign every import
        $unique_id = $date ."@". $value->publisher_id ."@".$value->advertiser_id."@".$value->subid."@".$value->campaign_id."@".$value->country."@".$value->category_id."@".$value->browser_id."@".$value->browser_version."@".$value->os_id."@".$status."@".$value->remote_subid;

        //grouping data per campaign every import - for the views_correction_track table only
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
            $views_correction_query .= " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->browser_version','$value->os_id','4','$value->publisher_cost','$status','$time','$key','".$value->invalid_reason."','".$value->remote_subid."')"; 
            //$views_correction_advertiser_query .=  " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->advertiser_cost','$status',' $key')"; 
            //$views_correction_total_query .=  " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->publisher_cost','$status','$value->advertiser_cost',' $key')"; 
            $views_correction_check_query.= " ('$value->ip','$value->country','$value->publisher_id','$value->subid','$value->referrer','$value->domain')";
            $views_correction_today_query.= " ('$value->ip','$value->subid','$value->publisher_id')";
            //$views_correction_track_query.= " ('$value->subid','$value->country','$value->publisher_id')";
            
        }else{

            $views_correction_query .= " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->browser_version','$value->os_id','4','$value->publisher_cost','$status','$time','$key','".$value->invalid_reason."','".$value->remote_subid."'),"; 
            //$views_correction_advertiser_query .=  " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->advertiser_cost','$status',' $key'),"; 
            //$views_correction_total_query .=  " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->publisher_cost','$status','$value->advertiser_cost',' $key'),"; 
            $views_correction_check_query.= " ('$value->ip','$value->country','$value->publisher_id','$value->subid','$value->referrer','$value->domain'),";
            $views_correction_today_query.= " ('$value->ip','$value->subid','$value->publisher_id'),";
            //$views_correction_track_query.= " ('$value->subid','$value->country','$value->publisher_id'),";
        
        }
    }
}

	/*
    //UPDATE CAMPAIGN
	//If this becomes a problem, we need to find a way to fix budget here too	
    $strERROR = "";
    foreach ($campiagn_details as $key => $value) {
        $campaignUpdateQuery = "UPDATE `campaigns` SET `budget`=`budget`-'$value[budget]', `imp`=`imp`+'$value[count]', `today_spent`=`today_spent`+'$value[budget]', `today_impressions`=`today_impressions`+'$value[count]' WHERE `id`='$key'";

        if($key > 1000){
            $userSelectQuery = mysql_query("SELECT `username` FROM `campaigns` WHERE `id`='$key'");
            $userData = mysql_fetch_object($userSelectQuery); 

            if($userData){
                echo "UPDATE `users` SET `money` =  `money`-'$value[budget]' WHERE `username` = '$userData->username' ";            
                $userUpdateQuery = mysql_query("UPDATE `users` SET `money` =  `money`-'$value[budget]' WHERE `username` = '$userData->username' ");

                if ( $userUpdateQuery === false ){
                    $strERROR.=  "UPDATE `users` SET `money` =  `money`-'$value[budget]' WHERE `username` = '$userData->username' \n\r ";    
                }
            }
        }  
        mysql_query($campaignUpdateQuery);
        //echo "REMOVE THIS COMMENT LINE 240";        
    }

    if($strERROR != ""){
        mail("fabricio@yeesshh.com", "Stats import failed updating advertiser budget", $strERROR); 
    }
	/**/


    //UPDATING GROUPPED STATS
    foreach ($view_groupped as $key => $value) {

        $query_key = explode("@", $key);

        $views_correction_advertiser_query.= " ('".$query_key[0]."','".$query_key[1]."','".$query_key[2]."','".$query_key[3]."','".$query_key[4]."','".$query_key[5]."','".$query_key[6]."','".$query_key[7]."','".$query_key[8]."','".$query_key[9]."','4','".$value["advertiser_cost"]."','".$query_key[10]."','".$value["impressions"]."', '$import_time', '$import_hour','".$query_key[11]."'),";

        $views_correction_total_query.= " ('".$query_key[0]."','".$query_key[1]."','".$query_key[2]."','".$query_key[3]."','".$query_key[4]."','".$query_key[5]."','".$query_key[6]."','".$query_key[7]."','".$query_key[8]."','".$query_key[9]."','4','".$value["publisher_cost"]."','".$query_key[10]."','".$value["advertiser_cost"]."','".$value["impressions"]."', '$import_time', '$import_hour','".$query_key[11]."'),"; 


        //$views_correction_advertiser_query = "INSERT INTO `views_correction_advertiser` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`os`,`origin`,`cpm`,`paid`,`impressions`,`created_at`) VALUES ".rtrim($views_correction_advertiser_query, ",");

        //$views_correction_total_query_data = "INSERT INTO `views_correction_total` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`) VALUES ".rtrim($views_correction_total_query, ",");

        //echo $views_correction_advertiser_query;
        //echo $views_correction_total_query_data;
        //die;
        // mysql_query($views_correction_advertiser_query);
        // mysql_query($views_correction_total_query_data);



    }

    //UPDATING GROUPPED STATS
    foreach ($view_groupped_tracked as $key => $value) {
        $view_groupped_tracked[$unique_id_track]['impressions']++;
        $query_key = explode("@", $key);
        $views_correction_track_query.= " ('".$query_key[1]."','".$query_key[2]."','".$query_key[0]."',".$value["impressions"]."),";
    }

     

    $views_correction_check_query_data = "INSERT INTO `views_correction_check` (`ip`,`country`,`publisher`,`domain`,`pref`,`dref`) VALUES".$views_correction_check_query;
    $views_correction_today_query_data = "INSERT INTO `views_correction_today` (`ip`,`sid`,`publisherid`) VALUES ".$views_correction_today_query." ON DUPLICATE KEY UPDATE times = times+1";
    //$views_correction_track_query_data = "INSERT INTO `views_correction_track` (`sid`,`cc`,`publisher`) VALUES ".$views_correction_track_query." ON DUPLICATE KEY UPDATE imp = imp+1";

    $views_correction_track_query_data = "INSERT INTO `views_correction_track` (`sid`,`cc`,`publisher`,`imp`) VALUES ".rtrim($views_correction_track_query, ",")." ON DUPLICATE KEY UPDATE imp = imp + VALUES(imp)";

    $views_correction_advertiser_query = $views_correction_advertiser_query == "" ? "": "INSERT INTO `views_correction_advertiser` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`impressions`,`created_at`,`hour`,`remote_subid`) VALUES ".rtrim($views_correction_advertiser_query, ","). "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), impressions = impressions + VALUES(impressions) ";

    $views_correction_total_query_data = $views_correction_total_query == "" ? "": "INSERT INTO `views_correction_total` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`,`hour`,`remote_subid`) VALUES ".rtrim($views_correction_total_query, ",") . "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), rpm = rpm + VALUES(rpm), impressions = impressions + VALUES(impressions) ";

//die($views_correction_track_query_data);

if($empty_subid > 0){
    mail("fabricio@yeesshh.com", "emtpy subid times $empty_subid", $url.print_r($data,true));
}

echo "START INSERTS".date("H:i:s")."<br>";// exit;
    mysql_query($views_correction_total_query_data);
echo "END views_correction_total:".date("H:i:s")."<br>";// exit;    
    mysql_query($views_correction_check_query_data);
echo "END views_correction_check:".date("H:i:s")."<br>";// exit;    
    mysql_query($views_correction_today_query_data);
echo "END views_correction_today:".date("H:i:s")."<br>";// exit;    
    mysql_query($views_correction_query);
echo "END views_correction _query:".date("H:i:s")."<br>";// exit;    
    mysql_query($views_correction_advertiser_query);
echo "END view_advertiser:".date("H:i:s")."<br>";// exit;
    mysql_query($views_correction_track_query_data);
echo "END views_correction_track:".date("H:i:s")."<br>";// exit;    

$resultArray = null;