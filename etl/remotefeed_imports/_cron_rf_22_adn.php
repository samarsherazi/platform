<?php
die();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once ('dbConnect.php');
function safe_string($value){
        $search = array("\\",  "\x00", "\n",  "\r",  "'",  '"', "\x1a");
        $replace = array("\\\\","\\0","\\n", "\\r", "\'", '\"', "\\Z");

        return str_replace($search, $replace, $value);
}

$dateFrom = safe_string(@$_GET["onDate"]);
$dateTo = date('Y-m-d');
$dateFromTime =  strtotime($dateFrom);
$dateToTime =  strtotime($dateTo);
$diff = $dateToTime - $dateFromTime;
$days = round($diff / (60 * 60 * 24));

if($diff < 1){
   die("Indicated dates are now allowed");
}

if(!isset($_GET["onDate"])){
  $dateFrom = date('Y-m-d',strtotime("-1 days"));
}
  ////    request for the api ///
$url = "https://partner.ppc.buzz/ppcStat/xmlStatsByCountry?date=".$dateFrom."&id=3804&token=37e1f3265d0f6eb627452d3a6036bb60&login=yeesshh-pop-ms-3804";

$apiresponse = httpGet($url);
$allrecords = @$apiresponse['result']['Entry'];
echo "<pre>";
print_r($allrecords);


$sql = "INSERT INTO remote_feed_imported_stats(advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";

if(@$apiresponse['result']['Entry'][0]){
    foreach ($allrecords as $key => $value) {
        //$sql .= "('22','22','$value[Country]','','$dateFrom','".date("Y-m-d  h:i:s",strtotime($dateFrom))."','0','23','','','$value[Clicks]','$value[Revenue]','',''),";      
        $sql .= "('29','29','$value[Country]','','$dateFrom','".date("Y-m-d  h:i:s",strtotime($dateFrom))."','0','23','','','$value[Clicks]','$value[Revenue]','',''),";      
    } 

}elseif(isset($apiresponse['result']['Entry']) &&(!isset($apiresponse['result']['Entry'][0]))){
    //$sql .= "('22','22','$allrecords[Country]','','$dateFrom','".date("Y-m-d  h:i:s",strtotime($dateFrom))."','0','23','','','$allrecords[Clicks]','$allrecords[Revenue]','',''),";    
    $sql .= "('29','29','$allrecords[Country]','','$dateFrom','".date("Y-m-d  h:i:s",strtotime($dateFrom))."','0','23','','','$allrecords[Clicks]','$allrecords[Revenue]','',''),";    

}else{
	echo "No record found";
	exit;
}

//$sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$dateFrom."' AND remotefeed_id='22'";
$sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$dateFrom."' AND remotefeed_id='29'";
$del = $conn->query($sqlDel);

$sql =  substr($sql, 0,-1);
if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
}  


  function httpGet($url){
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => $url,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    $array_data = json_decode(json_encode(simplexml_load_string($response)), true);
    return $array_data;
  }   

?>