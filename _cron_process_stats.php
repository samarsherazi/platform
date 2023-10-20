<?php

ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '1024M');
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
echo "<pre>";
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
    // $url = ;
    echo "url:".$url."<br>";;  
    //die;

    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

    $result = curl_exec($curl);

    curl_close($curl);

    return $result;
}

$from  = date('Y-m-d',strtotime("-1 days"));
$data= array();
$data['option'] = "compiled";
$data['from'] = '2019-09-10';
$data['hour'] = '0';
echo "BEFORE API".date("H:i:s")."<br>";// exit;
echo "BEFORE API".date("H:i:s")."<br>";// exit;
   
$url = "http://sys.fetchit.site/nfUqjglOxccOmQWArmDGjxvvJCYVkt77Ns29HL2wmM73NbhjM3/stats";
ini_set('memory_limit', '-1');
// CALL API AND GET JSON RESULT
$result =  CallAPI('GET',$url,$data);
echo "AFTER API".date("H:i:s")."<br>";// exit;
 // var_dump($from);
 $statsDate = "2019-09-10";
  // var_dump($statsDate);exit;
// CONVERT JSON TO ARRAY 
$resultArray  =json_decode($result);

echo "AFTER DECODE".date("H:i:s")."<br>";// exit;
 // print_r($resultArray->$statsDate);exit;
$views_total_query = "";
$views_advertiser_query = "";
$advertiserid = 11160;
$category = 0;
$origin = 4;
$created_at = time();


foreach ($resultArray->$statsDate as $hour => $resultAdType) {
  print_r($resultAdType);exit;
    

    foreach ($resultAdType as $adType => $resultBidType) {
        // if($adType == "pop"){
            //bidtype
            foreach ($resultBidType as $bidType => $resultFeed) {
                // print_r($resultFeed);exit;
                // if($bidType == "cpc"){
                    //feed

                    foreach ($resultFeed as $feed => $resultSubid) {
                        //subid
                        foreach ($resultSubid as $subid => $resultQuery) {
                        foreach ($resultQuery as $query => $resultCC) {
                            //cc
                            foreach ($resultCC as $cc => $resultHost) {
                                //host


                                foreach ($resultHost as $host => $resultCarrier){
                                    //carrier
                                    foreach ($resultCarrier as $carrier => $resultBrowser){
                                        //browser
                                        foreach ($resultBrowser as $browser => $resultBrowserVersion){
                                              // print_r($browser);exit;
                                            //browserversion
                                            foreach ($resultBrowserVersion as $browserversion => $resultOS){
                                                //os
                                                foreach ($resultOS as $os => $resultOSVersion){
                                                    //osversion
                                                    foreach ($resultOSVersion as $osversion => $resultDeviceType) {
                                                        //devicetype
                                                        foreach ($resultDeviceType as $devicetype => $resultAdType) {
                                                            //adtype
                                                            foreach ($resultAdType as $adtype => $resultTraffic) {

                                                                // print_r($resultTraffic);exit;
                                                                //remote feed
                                                                 if($adtype == "remote_feed"  || $adtype == "fallback" ){ 
                                                                    foreach ($resultTraffic as $remotefeedid => $impressions) {

                                                                        // print_r($resultAdType->tot_requests);exit;
                                                                        //remote feeds allowed
                                                                        // if($remotefeedid == 5){
                                                                            /////////////////////////////////////////////////
                                                                            //this section needs to be deleted
                                                                            // $impressions->tot_revenue = 1;
                                                                            // $impressions->tot_revenue_valid = 0.50;
                                                                            // $impressions->pub_revenue = 0.70;
                                                                            // $impressions->pub_revenue_valid = 0.35; 
                                                                            //this section needs to be deleted
                                                                            /////////////////////////////////////////////////

                                                                            if($impressions->valid > 0){
                                                                                $views_advertiser_query.= "('$from', '$feed', '$advertiserid', '$subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".@$impressions->tot_revenue_valid."', '1', '".@$impressions->valid."', '$created_at', '$hour','".@$resultAdType->tot_requests."'),";

                                                                                $views_total_query.= "('$from', '$feed', '$advertiserid', '$subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".@$impressions->pub_revenue_valid."', '1', '".@$impressions->tot_revenue_valid."', '".$impressions->valid."', '$created_at', '$hour','".@$resultAdType->tot_requests."'),";


                                                                            }

                                                                            if($impressions->invalid > 0){
                                                                                $invalid_revenue = $impressions->tot_revenue - $impressions->tot_revenue_valid;
                                                                                $invalid_pub_revenue = $impressions->pub_revenue - $impressions->pub_revenue_valid;           
                                                                                $views_advertiser_query.= "('$from', '$feed', '$advertiserid', '$subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".$invalid_revenue."', '2', '".$impressions->invalid."', '$created_at', '$hour'),";
                                                                                $views_total_query.= "('$from', '$feed', '$advertiserid', '$subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".$invalid_pub_revenue."', '2', '".$invalid_revenue."', '".$impressions->invalid."', '$created_at', '$hour'),";                                                                            
                                                                            }


                                                                        // }
                                                                        //remote feeds allowed
                                                                    }
                                                                 }
                                                                //remote feed
                                                            }    
                                                            //devicetype
                                                        }    
                                                        //devicetype
                                                    }    
                                                    //osversion
                                                }    
                                                //os
                                            }    
                                            //browserversion
                                        }    
                                        //browser
                                    }
                                    //carrier
                                }    
                                //host
                            }    
                            //cc
                        }
                        //query
                        }    
                        //subid
                    }    
                    //feed
                // }
            }    
            //bidtype
        // }
    }    
}    

print_r('-------------'.$views_advertiser_query.'-------------');exit;
$views_advertiser_query = $views_advertiser_query == "" ? "": "INSERT INTO `temp_views_advertiser` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`impressions`,`created_at`,`hour`,`requests`) VALUES ".rtrim($views_advertiser_query, ","). "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), impressions = impressions + VALUES(impressions) ";

$views_total_query = $views_total_query == "" ? "": "INSERT INTO `temp_views_total` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`,`hour`,`requests`) VALUES ".rtrim($views_total_query, ",") . "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), rpm = rpm + VALUES(rpm), impressions = impressions + VALUES(impressions) ";


//echo "<br>aq: $views_advertiser_query <br>";
//echo "<br>tq: $views_total_query <br>";

echo "START INSERTS".date("H:i:s")."<br>";// exit;
    mysql_query($views_total_query);
echo "END views_total_adn:".date("H:i:s")."<br>";// exit;    
    mysql_query($views_advertiser_query);
echo "END view_advertiser:".date("H:i:s")."<br>";// exit;


$resultArray = null;
echo "</pre>";

// print_r($views_total_query);exit;

exit;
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


//mysql_query("delete FROM `views_advertiser` WHERE `created_at` = 1565371200 limit 10;");
//mysql_query("delete FROM `views` WHERE `id` >= 21031831;");
//mysql_query("delete FROM `views` WHERE date = '20190815' limit 10000;");
//mysql_query("delete FROM `views_advertiser` WHERE date = '20190815'");
//die;

$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views_adn` where campaign < 1000  ORDER BY `id` DESC LIMIT 0,1"));

// DEFINE SOME VARIABLE TO USE IN SCRIPT
$from = $viewsData['created_at']? $viewsData['created_at'] : time() - (60*5);
// $from =  time() - (60*8880);
// print($from);exit;
$to = time();
if(($to - $from) > 750){
    //we do not allow big updates we force max 750
    $to = $from + 600;
}

$from = $to = date('Ymd',strtotime("-1 days"));

$data= array();
$data['option'] = "compiled";
$data['from'] = $from;
$data['to'] = $to;
//$data['from'] = 1560409200;
//$data['to'] = 1560668399;
$date = date("Ymd",$data["from"]); //date('Ymd');
//$time = time(); //insert time
//$import_time =  strtotime($dt->format('Y-m-d G:i'));
$import_time = $time = $to; //insert time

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

 print_r($result);exit;
// CONVERT JSON TO ARRAY 
$resultArray  =json_decode($result);


$views_total_query = "";
$views_advertiser_query = "";

$view_groupped = $campiagn_details = [];


$statsDate = "2019-08-12";
$insertDate = "20170812";
$created_at = time();
$advertiserid = 11160;
$category = 0;
$origin = 4;

foreach ($resultArray->$statsDate as $hour => $resultAdType) {
    foreach ($resultAdType as $adType => $resultBidType) {
        if($adType == "pop"){
            //bidtype
            foreach ($resultBidType as $bidType => $resultFeed) {
                if($bidType == "cpc"){
                    //feed
                    foreach ($resultFeed as $feed => $resultSubid) {
                        //subid
                        foreach ($resultSubid as $subid => $resultQuery) {
                        foreach ($resultQuery as $query => $resultCC) {
                            //cc
                            foreach ($resultCC as $cc => $resultHost) {
                                //host
                                foreach ($resultHost as $host => $resultCarrier){
                                    //carrier
                                    foreach ($resultCarrier as $carrier => $resultBrowser){
                                        //browser
                                        foreach ($resultBrowser as $browser => $resultBrowserVersion){
                                            //browserversion
                                            foreach ($resultBrowserVersion as $browserversion => $resultOS){
                                                //os
                                                foreach ($resultOS as $os => $resultOSVersion){
                                                    //osversion
                                                    foreach ($resultOSVersion as $osversion => $resultDeviceType) {
                                                        //devicetype
                                                        foreach ($resultDeviceType as $devicetype => $resultAdType) {
                                                            //adtype
                                                            foreach ($resultAdType as $adtype => $resultTraffic) {
                                                                //remote feed
                                                                if($adtype == "remote_feed"){
                                                                    foreach ($resultTraffic as $remotefeedid => $impressions) {
                                                                        //remote feeds allowed
                                                                        if($remotefeedid == 5){
                                                                            /////////////////////////////////////////////////
                                                                            //this section needs to be deleted
                                                                            $impressions->tot_revenue = 1;
                                                                            $impressions->tot_revenue_valid = 0.50;
                                                                            $impressions->pub_revenue = 0.70;
                                                                            $impressions->pub_revenue_valid = 0.35; 
                                                                            //this section needs to be deleted
                                                                            /////////////////////////////////////////////////

                                                                            if($impressions->valid > 0){
                                                                                $views_advertiser_query.= "('$insertDate', '$feed', '$advertiserid', '$subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".$impressions->tot_revenue_valid."', '1', '".$impressions->valid."', '$created_at', '$hour'),";

                                                                                $views_total_query.= "('$insertDate', '$feed', '$advertiserid', '$subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".$impressions->pub_revenue_valid."', '1', '".$impressions->tot_revenue_valid."', '".$impressions->valid."', '$created_at', '$hour'),";


                                                                            }

                                                                            if($impressions->invalid > 0){
                                                                                $invalid_revenue = $impressions->tot_revenue - $impressions->tot_revenue_valid;
                                                                                $invalid_pub_revenue = $impressions->pub_revenue - $impressions->pub_revenue_valid;           
                                                                                $views_advertiser_query.= "('$insertDate', '$feed', '$advertiserid', '$subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".$invalid_revenue."', '2', '".$impressions->invalid."', '$created_at', '$hour'),";
                                                                                $views_total_query.= "('$insertDate', '$feed', '$advertiserid', '$subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".$invalid_pub_revenue."', '2', '".$invalid_revenue."', '".$impressions->invalid."', '$created_at', '$hour'),";                                                                            
                                                                            }
                                                                        }
                                                                        //remote feeds allowed
                                                                    }
                                                                }
                                                                //remote feed
                                                            }    
                                                            //devicetype
                                                        }    
                                                        //devicetype
                                                    }    
                                                    //osversion
                                                }    
                                                //os
                                            }    
                                            //browserversion
                                        }    
                                        //browser
                                    }
                                    //carrier
                                }    
                                //host
                            }    
                            //cc
                        }
                        //query
                        }    
                        //subid
                    }    
                    //feed
                }
            }    
            //bidtype
        }
    }    
}    

print_r($views_advertiser_query);exit;


$views_advertiser_query = $views_advertiser_query == "" ? "": "INSERT INTO `views_advertiser` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`impressions`,`created_at`,`hour`) VALUES ".rtrim($views_advertiser_query, ","). "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), impressions = impressions + VALUES(impressions) ";

$views_total_query = $views_total_query == "" ? "": "INSERT INTO `views_total_adn` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`,`hour`) VALUES ".rtrim($views_total_query, ",") . "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), rpm = rpm + VALUES(rpm), impressions = impressions + VALUES(impressions) ";


//echo "<br>aq: $views_advertiser_query <br>";
//echo "<br>tq: $views_total_query <br>";

echo "START INSERTS".date("H:i:s")."<br>";// exit;
    mysql_query($views_total_query);
echo "END views_total:".date("H:i:s")."<br>";// exit;    
    mysql_query($views_advertiser_query);
echo "END view_advertiser:".date("H:i:s")."<br>";// exit;


$resultArray = null;
echo "</pre>";