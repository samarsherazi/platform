<?php

ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '10240M');
date_default_timezone_set('America/Los_Angeles');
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


//require_once 'config.php';
$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 

// Check connection
if (!mysql_select_db("$db_name",$link)) {
    $str_error.= "Failed to connect to MySQL: " . mysql_errno($link)."\n";
}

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
    //$url = "http://sys.fetchit.site/nfUqjglOxccOmQWArmDGjxvvJCYVkt77Ns29HL2wmM73NbhjM3/stats?option=compiled&from=2019-09-10&to=2019-09-10";
    //$url = "http://sys.fetchit.site/nfUqjglOxccOmQWArmDGjxvvJCYVkt77Ns29HL2wmM73NbhjM3/stats?option=compiled&from=2019-10-03&hour=04";
    echo "url:".$url;  
    //die("\n end URL");

    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

    $result = curl_exec($curl);

    curl_close($curl);

    return $result;
}

// GET LAST INSERTED RECORD IN VIEWS TABLE FROM DATABASE
/**/
$statsDate = $from = date('Y-m-d',strtotime("-4 hour"));
$to = date('H',strtotime("-4 hour"));

$insertDate = str_replace("-", "", $statsDate);
$insertDate = str_replace(date('Y',strtotime("-4 hour")), date('Y',strtotime("-4 hour")), $insertDate); 
/**/


//rewrting values for test
//$insertDate = "20171004";
//$statsDate = $from = "2019-10-04";
//$to = 0; //last hour done, next one needs to be this + 1 hour
/*
echo "before $to";
mysql_query("ALTER TABLE `views_advertiser` CHANGE `cpm` `cpm` DECIMAL(14,10) NOT NULL; ");
echo "between";
//mysql_query("update `views_advertiser` set requests = 999 WHERE `date` = 20171020 and hour = $to ");
echo "after";
die;
/**/
/**/

//mysql_query("delete FROM `views_total` WHERE `date` = '20191020' and hour > '0' ");
//echo "between delete FROM `views_total` WHERE `date` = '20191020' and hour > '0'";

//die;
/**/


$data= array();
$data['option'] = "compiled";
$data['from'] = $from;
$data['hour'] = $to;
$import_time = $time = $to; //insert time


$url = "http://sys.fetchit.site/nfUqjglOxccOmQWArmDGjxvvJCYVkt77Ns29HL2wmM73NbhjM3/stats";
$views = array();


// CALL API AND GET JSON RESULT
$result =  CallAPI('GET',$url,$data);

// print_r($result);exit;
// CONVERT JSON TO ARRAY 
$resultArray  =json_decode($result);


$views_total_query_raw = $views_total_query = "";
$views_advertiser_query = "";

$view_groupped = $campiagn_details = [];


$advertiserid = 0;
$category = 0;
$origin = 4;

/*
date>hour>ad_type>bid_type>feed>subid>query>cc>host>carrier>browser>browser_version>os>os>version>device>
array(tot_requests,fallback,campaign,remote_feed)>
fallback, campaign and remote_feed each have the IDs which were active and they have their own array with following fields:
requests,impressions,clicks,valid,invalid,conversions(array with conversions and value fields),tot_revenue,pub_revenue,tot_valid_revenue,pub_valid_revenue
*/

$impressions_gb = 0;
$impressions_v_gb = 0;
$impressions_i_gb = 0;
$empty_subid = 0;

$tot_requests_counter_else = $tot_requests_counter_invalid = $tot_requests_counter_valid = $tot_requests_counter = 0;//delete this

//getting created at fro groupping
$created_at = time();
/*
$viewsData = mysql_query("SELECT hour, `created_at` FROM `views_advertiser` where date = '{$insertDate}' and hour = '{$to}' group by hour ORDER BY `hour` desc");
while ($eachRow = mysql_fetch_assoc($viewsData) ) {
    $created_at = $eachRow["created_at"];
}
*/

// GET ADVERTISERS ARRAY
$advertiserOwner = array();
$advertiserOwnerQuery = mysql_query("SELECT campaigns.id, u.id as 'advertiser_id' FROM campaigns left join users u on u.username = campaigns.username ");

while ($row = mysql_fetch_assoc($advertiserOwnerQuery) ) {
  $advertiserOwner[$row['id']] = $row['advertiser_id'];
}

$tot_rows = $tol_request_final = $tol_valid_final = $tol_invalid_final = $tol_rev_final = $tol_rev_temp = 0;

foreach ($resultArray->$statsDate as $hour => $resultAdType) {
    foreach ($resultAdType as $adType => $resultBidType) {      
        if($adType != ""){
            //bidtype
            foreach ($resultBidType as $bidType => $resultFeed) {
                if($bidType != "" ){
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
                                                                //if($adtype == "remote_feed" || $adtype == "campaign"){
                                                                //echo "at:$adtype <br>";
                                                                //print_r($resultAdType);
                                                                //die;

                                                                if($adtype != "tot_requests"){
                                                                    foreach ($resultTraffic as $remotefeedid => $impressions) {

                                                                        //remote feeds allowed
                                                                        if($remotefeedid != ""){

                                                                            $advertiserid = $advertiserOwner[$remotefeedid];

                                                                            if($adtype == "fallback"){
                                                                                //if it's fallback traffic we need to "control" the id
                                                                                if($remotefeedid > 1){
                                                                                    //we are forcing it to be the perfomance campaign
                                                                                    $remotefeedid = 10001;
                                                                                    $advertiserid = $advertiserOwner[$remotefeedid];
                                                                                }else{
                                                                                    //we are forcing it to be an unsold campaign
                                                                                    $remotefeedid = 0;
                                                                                    $advertiserid = 0;
                                                                                }
                                                                            }
                                                                            $tol_rev_temp+=$impressions->tot_revenue;
                                                                            $this_subid = $subid;
                                                                            if($remotefeedid < 10000){
                                                                                //we do not store subids for remotefeeds
                                                                                $this_subid = ""; 
                                                                            }


                                                                            if($impressions->valid > 0){
                                                                                $views_advertiser_query.= "('$insertDate', '$feed', '$advertiserid', '$this_subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".$impressions->tot_valid_revenue."', '1', '".$impressions->valid."', '$created_at', '$hour', '".$impressions->requests."'),";

                                                                                $views_total_query.= "('$insertDate', '$feed', '$advertiserid', '$this_subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".$impressions->pub_valid_revenue."', '1', '".$impressions->tot_valid_revenue."', '".$impressions->valid."', '$created_at', '$hour', '".$impressions->requests."'),";
                                                                                $tol_rev_final+=$impressions->tot_valid_revenue;
                                                                                $tol_valid_final+=$impressions->tot_valid_revenue;
                                                                                $tol_request_final+=$impressions->requests;

                                                                                //delete this
                                                                                if($this_subid == "" && $remotefeedid > 10000){
                                                                                    $empty_subid += $impressions->valid;
                                                                                }
                                                                                

                                                                                //delete this
                                                                                $tot_rows++;

                                                                            }

                                                                            if($impressions->invalid > 0){
                                                                                $invalid_revenue = $impressions->tot_revenue - $impressions->tot_valid_revenue;
                                                                                $invalid_pub_revenue = $impressions->pub_revenue - $impressions->pub_valid_revenue;           
                                                                                $views_advertiser_query.= "('$insertDate', '$feed', '$advertiserid', '$this_subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".$invalid_revenue."', '2', '".$impressions->invalid."', '$created_at', '$hour', '".$impressions->requests."'),";
                                                                                $views_total_query.= "('$insertDate', '$feed', '$advertiserid', '$this_subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".$invalid_pub_revenue."', '2', '".$invalid_revenue."', '".$impressions->invalid."', '$created_at', '$hour', '".$impressions->requests."'),";  

                                                                                $tol_rev_final+=$invalid_revenue;
                                                                                $tol_invalid_final+=$invalid_revenue;
                                                                                $tol_request_final+=$impressions->requests;
                                                                                $tot_rows++;
                                                                            }

                                                                            if($impressions->clicks == 0 && $impressions->requests > 0){

                                                                                $invalid_revenue = $impressions->tot_revenue - $impressions->tot_valid_revenue;
                                                                                $invalid_pub_revenue = $impressions->pub_revenue - $impressions->pub_valid_revenue;           
                                                                                $views_advertiser_query.= "('$insertDate', '$feed', '$advertiserid', '$this_subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".$invalid_revenue."', '2', '".$impressions->invalid."', '$created_at', '$hour', '".$impressions->requests."'),";
                                                                                $views_total_query.= "('$insertDate', '$feed', '$advertiserid', '$this_subid', '$remotefeedid', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '".$invalid_pub_revenue."', '2', '".$invalid_revenue."', '".$impressions->invalid."', '$created_at', '$hour', '".$impressions->requests."'),";                             


                                                                            $tol_rev_final+=$invalid_revenue;
                                                                            $tol_invalid_final+=$invalid_revenue;
                                                                            $tol_request_final+=$impressions->requests;
                                                                            $tot_rows++;

                                                                            }
                                                                        }
                                                                        //remote feeds allowed
                                                                    }
                                                                }else{
                                                                    $views_total_query_raw.= "('$insertDate', '$feed', '$advertiserid', '', '', '$cc', '$category', '$browser', '$browserversion', '$os', '$origin', '', '1', '', '', '$created_at', '$hour', '".$resultAdType->tot_requests."'),";                                                                       
                                                                }
                                                                //remote feed
                                                             //die("end");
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
echo "\n";
echo "rowss: $tot_rows \n";
echo "req: $tol_request_final \n";
echo "fin: $tol_rev_final";
echo "\n tot_valid:$tol_valid_final \n tot_invalid: $tol_invalid_final";
echo("tot: $tol_rev_temp");

$views_advertiser_query = $views_advertiser_query == "" ? "": "INSERT INTO `views_advertiser` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`impressions`,`created_at`,`hour`,`requests`) VALUES ".rtrim($views_advertiser_query, ","). "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), impressions = impressions + VALUES(impressions) ";

$views_total_query = $views_total_query == "" ? "": "INSERT INTO `views_total_adn` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`,`hour`,`requests`) VALUES ".rtrim($views_total_query, ",") . "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), rpm = rpm + VALUES(rpm), impressions = impressions + VALUES(impressions), requests = requests + VALUES(requests) ";

$views_total_query_raw = $views_total_query_raw == "" ? "": "INSERT INTO `views_total_adn` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`,`hour`,`requests_raw`) VALUES ".rtrim($views_total_query_raw, ",") . "  ON DUPLICATE KEY UPDATE cpm = cpm + VALUES(cpm), rpm = rpm + VALUES(rpm), impressions = impressions + VALUES(impressions), requests_raw = requests_raw + VALUES(requests_raw) ";

if($views_advertiser_query == "" || $views_total_query == ""){
    die("nothing to insert");
}
echo "\nSTART DELETES".date("H:i:s")."\n";// exit;
echo "before $to";


mysql_query("delete FROM `views_total_adn` WHERE `date` = '{$insertDate}' and hour = '{$to}' ");
echo "between delete FROM `views_total_adn` WHERE `date` = '{$insertDate}' and hour = '{$to}'";
mysql_query("delete FROM `views_advertiser` WHERE `date` = '{$insertDate}' and hour = '{$to}' ");
echo "after";
echo "\nEND DELETES".date("H:i:s")."\n";// exit;

//$views_advertiser_query = $views_advertiser_query == "" ? "": "INSERT INTO `views_advertiser` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`impressions`,`created_at`,`hour`,`requests`) VALUES ".rtrim($views_advertiser_query, ","). "  /* ON DUPLICATE KEY UPDATE requests = VALUES(requests) */ ";

//$views_total_query = $views_total_query == "" ? "": "INSERT INTO `views_total` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`browser_version`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impressions`,`created_at`,`hour`,`requests`) VALUES ".rtrim($views_total_query, ",") . "  ON DUPLICATE KEY UPDATE requests = VALUES(requests) ";

//echo "<br>aq: $views_advertiser_query <br>";
//echo "<br>tq: $views_total_query <br>";
//mail("fabricio@yeesshh.com", );

/**/
echo "START INSERTS".date("H:i:s")."\n";// exit;
    //mysql_query($views_total_query);
    if (!$result=mysql_query($views_total_query,$link)){
        $strError = "Error inserting/updating feeds description views_total_query: " . mysql_error($link)."\n <br>";
        mail("fabricio@yeesshh.com", "RF Import Failed Table views_total $insertDate - $hour", $strError);
        die($strError);
    }    
echo "END views_total:".date("H:i:s")."\n";// exit; 
/**/   

/**/
    if (!$result=mysql_query($views_total_query_raw,$link)){
        $strError = "Error inserting/updating feeds description views_total_query_raw: " . mysql_error($link)."\n <br>";
        mail("fabricio@yeesshh.com", "RF Import Failed views_total_query_raw $insertDate - $hour", $strError);
        die($strError);
    }    
echo "END views_total_query_raw:".date("H:i:s")."\n";// exit;   
/**/

    /*
    //if (!$result=mysql_query($views_advertiser_query,$link)){
    //    $strError = "Error inserting/updating feeds description views_advertiser: " . mysql_error($link)."\n <br>";
    //    mail("fabricio@yeesshh.com", "RF Import Failed views_advertiser $strDateNew - $hour", $strError);
    //    die($strError);
    //}/**/

echo "END view_advertiser:".date("H:i:s")."<br>";// exit;


$resultArray = null;
echo "</pre>";

if($empty_subid > 0){
    mail("fabricio@yeesshh.com", "emtpy agg subid times $empty_subid", $url.print_r($data,true));
}

mail("fabricio@yeesshh.com", "finished Rf stats DONE", "finished ".date("Y-m-d H:i:s"));
