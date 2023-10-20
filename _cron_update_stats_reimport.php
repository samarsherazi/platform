<?php
die();
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '4096M');
error_reporting(-1);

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

            if ($data)
                curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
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
    //$url = "https://special.fetchit.site/ysh_api/stats.php?from=1560417373&to=1560457373"; //forcing a big import as it seems to be breaking the server
    //$url = "http://sys.fetchit.site/nfUqjglOxccOmQWArmDGjxvvJCYVkt77Ns29HL2wmM73NbhjM3/stats?option=main&from=1560417373&to=1560457373"; //forcing a big 

    echo "url:".$url;  
    //die;

    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

    $result = curl_exec($curl);

    curl_close($curl);

    return $result;
}


// views = 51
// views_adv = 32
// views_total = 70
// views_check = 6

// mysql_query("DELETE FROM  `views` WHERE `id` > 51");
// mysql_query("DELETE FROM  `views_advertiser` WHERE `id` > 32");
// mysql_query("DELETE FROM  `views_total` WHERE `id` > 70");
// mysql_query("DELETE FROM  `views_check` WHERE `id` > 6");
// mysql_query("DELETE FROM  `views_today`");
// mysql_query("DELETE FROM  `today_copy`");
// mysql_query("DELETE FROM  `views_track`");
// exit;

// GET LAST INSERTED RECORD IN VIEWS TABLE FROM DATABASE

echo "start ".date("h:i:s");
//mysql_query("delete FROM `views` WHERE `date` = '20191010';");  
//mysql_query("delete FROM `views_advertiser` WHERE `date` = '20191010';");
//mysql_query("delete FROM `views_total` WHERE  `date` = '20191010';");
mysql_query("delete FROM `views_advertiser` WHERE `date` = 20181019 limit 500000;");
echo "inbetween";
mysql_query("delete FROM `views_total` WHERE `date` = 20181019 limit 500000;");
echo "end ".date("h:i:s");
die;

$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views` where date = '20191010' ORDER BY `id` DESC LIMIT 0,1"));

// DEFINE SOME VARIABLE TO USE IN SCRIPT
$from = $viewsData['created_at']? $viewsData['created_at'] : "1570690800";

//$from = "1565593200";

if($from >= 1570777200){
    mail("fabricio@yeesshh.com", "done fixing", "reached : $from");
    die("done fixing");
}elseif ($from % 2500 < 999) {
    mail("fabricio@yeesshh.com", "CHECK EVERY 2500 reimport", "Last imported: ".date('Y-m-d H:i:s', $from));
}

// print($from);exit;
$to = time();
if(($to - $from) > 750){
    //we do not allow big updates we force max 750
    $to = $from + 600;
}

$data= array();
$data['option'] = "main";
$data['from'] = $from;
$data['to'] = $to;
//$data['from'] = 1560409200;
//$data['to'] = 1560668399;
$date = date("Ymd",$data["from"]); //date('Ymd');
//$time = time(); //insert time
//$import_time =  strtotime($dt->format('Y-m-d G:i'));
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
$url = "http://sys.fetchit.site/nfUqjglOxccOmQWArmDGjxvvJCYVkt77Ns29HL2wmM73NbhjM3/stats";
$views = array();


// CALL API AND GET JSON RESULT
$result =  CallAPI('GET',$url,$data);

// print_r($result);exit;
// CONVERT JSON TO ARRAY 
$resultArray  =json_decode($result);

$result = null;

$views_query = "INSERT INTO `views` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`created_at`,`impression_id`,`invalid_reason`) VALUES ";
$views_total_query = "";
$views_check_query = "";
$views_today_query = "";
$views_track_query= "";
$views_advertiser_query = "";

$view_groupped_tracked = $view_groupped = $campiagn_details = [];


//print_r($resultArray);
// PROCESS API DATA
//foreach ($resultArray as $key => $value) {
if($resultArray->clicks->error == "no data"){
    $views_query .= " ('$date','','','','','','','','','','','','".$resultArray->clicks->error."','$time','".$resultArray->clicks->error."','')"; 
}else{
    foreach ($resultArray->clicks as $key => $value) {


        if($value->campaign_id < 10000){
            $value->advertiser_id = 0;
        }


        if($value->status == 0){
            $status = 2;
        }else{
            $status = $value->status;
        }

        $campiagn_details[$value->campaign_id]['budget'] = number_format($campiagn_details[$value->campaign_id]['budget'] + $value->advertiser_cost,5);
        $campiagn_details[$value->campaign_id]['count'] = $campiagn_details[$value->campaign_id]['count']+1;

        //grouping data per campaign every import
        $unique_id = $date ."@". $value->publisher_id ."@".$value->advertiser_id."@".$value->subid."@".$value->campaign_id."@".$value->country."@".$value->category_id."@".$value->browser_id."@".$value->browser_version."@".$value->os_id."@".$status;

        //grouping data per campaign every import
        $unique_id_track = $value->publisher_id ."@".$value->subid."@".$value->country;

        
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
            $views_query .= " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->browser_version','$value->os_id','4','$value->publisher_cost','$status','$time','$key','".$value->invalid_reason."')"; 
            //$views_advertiser_query .=  " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->advertiser_cost','$status',' $key')"; 
            //$views_total_query .=  " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->publisher_cost','$status','$value->advertiser_cost',' $key')"; 
            $views_check_query.= " ('$value->ip','$value->country','$value->publisher_id','$value->subid','$value->referrer','$value->domain')";
            $views_today_query.= " ('$value->ip','$value->subid','$value->publisher_id')";
            //$views_track_query.= " ('$value->subid','$value->country','$value->publisher_id')";
            
        }else{

            $views_query .= " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->browser_version','$value->os_id','4','$value->publisher_cost','$status','$time','$key','".$value->invalid_reason."'),"; 
            //$views_advertiser_query .=  " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->advertiser_cost','$status',' $key'),"; 
            //$views_total_query .=  " ('$date',' $value->publisher_id','$value->advertiser_id','$value->subid','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->publisher_cost','$status','$value->advertiser_cost',' $key'),"; 
            $views_check_query.= " ('$value->ip','$value->country','$value->publisher_id','$value->subid','$value->referrer','$value->domain'),";
            $views_today_query.= " ('$value->ip','$value->subid','$value->publisher_id'),";
            //$views_track_query.= " ('$value->subid','$value->country','$value->publisher_id'),";
        
        }
    }
}



    //UPDATING GROUPPED STATS
    foreach ($view_groupped as $key => $value) {

        $query_key = explode("@", $key);

        $views_advertiser_query.= " ('".$query_key[0]."','".$query_key[1]."','".$query_key[2]."','".$query_key[3]."','".$query_key[4]."','".$query_key[5]."','".$query_key[6]."','".$query_key[7]."','".$query_key[8]."','".$query_key[9]."','4','".$value["advertiser_cost"]."','".$query_key[10]."','".$value["impressions"]."', '$import_time', '$import_hour'),";

        $views_total_query.= " ('".$query_key[0]."','".$query_key[1]."','".$query_key[2]."','".$query_key[3]."','".$query_key[4]."','".$query_key[5]."','".$query_key[6]."','".$query_key[7]."','".$query_key[8]."','".$query_key[9]."','4','".$value["publisher_cost"]."','".$query_key[10]."','".$value["advertiser_cost"]."','".$value["impressions"]."', '$import_time', '$import_hour'),"; 


        //$views_advertiser_query = "INSERT INTO `views_advertiser` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`os`,`origin`,`cpm`,`paid`,`impressions`,`created_at`) VALUES ".rtrim($views_advertiser_query, ",");

        //$views_total_query_data = "INSERT INTO `views_total` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`) VALUES ".rtrim($views_total_query, ",");

        //echo $views_advertiser_query;
        //echo $views_total_query_data;
        //die;
        // mysql_query($views_advertiser_query);
        // mysql_query($views_total_query_data);



    }

    //UPDATING GROUPPED STATS
    foreach ($view_groupped_tracked as $key => $value) {
        $view_groupped_tracked[$unique_id_track]['impressions']++;
        $query_key = explode("@", $key);
        $views_track_query.= " ('".$query_key[1]."','".$query_key[2]."','".$query_key[0]."',".$value["impressions"]."),";
    }

     

    $views_check_query_data = "INSERT INTO `views_check` (`ip`,`country`,`publisher`,`domain`,`pref`,`dref`) VALUES".$views_check_query;
    $views_today_query_data = "INSERT INTO `views_today` (`ip`,`sid`,`publisherid`) VALUES ".$views_today_query." ON DUPLICATE KEY UPDATE times = times+1";
    //$views_track_query_data = "INSERT INTO `views_track` (`sid`,`cc`,`publisher`) VALUES ".$views_track_query." ON DUPLICATE KEY UPDATE imp = imp+1";

    $views_track_query_data = "INSERT INTO `views_track` (`sid`,`cc`,`publisher`,`imp`) VALUES ".rtrim($views_track_query, ",")." ON DUPLICATE KEY UPDATE imp = imp + VALUES(imp)";

    $views_advertiser_query = $views_advertiser_query == "" ? "": "INSERT INTO `views_advertiser` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`impressions`,`created_at`,`hour`) VALUES ".rtrim($views_advertiser_query, ","). "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), impressions = impressions + VALUES(impressions) ";

    $views_total_query_data = $views_total_query == "" ? "": "INSERT INTO `views_total` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`,`hour`) VALUES ".rtrim($views_total_query, ",") . "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), rpm = rpm + VALUES(rpm), impressions = impressions + VALUES(impressions) ";

//die($views_track_query_data);

echo "START INSERTS".date("H:i:s")."<br>";// exit;
    mysql_query($views_total_query_data);
echo "END views_total:".date("H:i:s")."<br>";// exit;    
    //mysql_query($views_check_query_data);
//echo "END views_check:".date("H:i:s")."<br>";// exit;    
    //mysql_query($views_today_query_data);
//echo "END views_today:".date("H:i:s")."<br>";// exit;    
    mysql_query($views_query);
echo "END views _query:".date("H:i:s")."<br>";// exit;    
    mysql_query($views_advertiser_query);
echo "END view_advertiser:".date("H:i:s")."<br>";// exit;
    //mysql_query($views_track_query_data);
//echo "END views_track:".date("H:i:s")."<br>";// exit;    

$resultArray = null;