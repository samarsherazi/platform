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




$dateFrom = safe_string(@$_GET["dateFrom"]);
$dateTo = safe_string(@$_GET["dateTo"]);
//$records_pers_page  = safe_string(@$_GET["recordPerPage"]);



    //forcing only date because provider groups results
    //TO-DO: Do N calls to provider in order to support more than 1 day
    //$dateFrom = $dateFrom; //remove this line when multiple calls supported
   // $records_pers_page = 100;
    $dateFromTime =  strtotime($dateFrom);
    $dateToTime =  strtotime($dateTo);

    $diff = $dateToTime - $dateFromTime;

    if($diff < 0){
        die("Indicated dates are now allowed");
    }

    $days = round($diff / (60 * 60 * 24));

    

    if($days > 6){

        die("Maximum date range allowed is 7 days");
        header("HTTP/1.1 400 Bad Request");
    }

    $dates =  array();
  
    if($dateFrom == "" || $dateTo == ""){
        $daysBack = 1;
        $dates[] = $dateFrom = $dateTo =  date('Y-m-d', strtotime('-'.$daysBack.' days'));
    }else if($dateFrom ==  $dateTo){
        $dates[] =  $dateFrom;
    }else{
        $days = $days ;
        for ($i=$days; $i >= 0; $i--) {

            $dates[] = date('Y-m-d',strtotime($dateTo. '- '.$i.' days'));
        }
    }
    
    $date = date('Y-m-d');
    $yesterdaydate =  date('Y-m-d',(strtotime ( '-1 day' , strtotime ( $date) ) ));
    $apienddatechcek = @end($dates);
    $apistartDateCheck = $dates[0];
    if($apienddatechcek != $yesterdaydate){
        $apienddate = $apienddatechcek;
        $apiStratDate = $dates[0];
    }

    if(isset($_GET["dateFrom"]) && isset($_GET["dateTo"])){
       $apienddate = $apienddatechcek;
       $apiStratDate = $dates[0];
    }else{
       $apienddate = $yesterdaydate;
       $apiStratDate = $yesterdaydate; 
    }

//$xml=simplexml_load_string($myXMLData) or die("Error: Cannot create object");
//echo $xmlto = $xml->to;
 echo "END DATE::==";   
 echo $apienddate;
 echo "<br>";
 echo "START DATE::==="; 
 echo $apiStratDate;
echo "<br>";
echo "<pre>";


$page = 1;
$postPerPage = 500;
$x = 1;
$j=1;
while($j == 1 ) {
  echo $url = "https://secure.bidvertiser.com/bidvertiser/bdv_pub_report_XML_summary_api.dbm?pid=881244&bid=2040196&token=Nf4D94Hl4mN1vcv25663oCDlxb5s5l&start_date=".$apiStratDate."&end_date=".$apienddate."&records_per_page=500&page=".$page."";
   $apiresponse = httpGet($url);
   $allrecords = @$apiresponse['records']['record'];
   if(empty($allrecords)){
      $j=0;
    }else{
        $alldataarray[] = $allrecords;
    }
   $page++;
} 

$gross_revenue = 0;
$gross_impression = 0;
$valid_clicks=0;
$invalid_clicks=0;
$invalid_revenue=0;
$valid_revneue=0;
foreach ($alldataarray as $key => $value) {
   foreach ($value as $key => $value1) {
       $gross_revenue_total = $value1['valid_revneue'] + $value1['invalid_revenue'];
       $gross_revenue = $gross_revenue + $gross_revenue_total;
       $gross_impression = $gross_impression + $value1['impressions'];
       $valid_clicks = $valid_clicks + $value1['valid_clicks'];
       $invalid_clicks = $invalid_clicks + $value1['invalid_clicks'];
       $valid_revneue = $valid_revneue + $value1['valid_revneue'];
       $invalid_revenue = $invalid_revenue + $value1['invalid_revenue'];
   }
}
echo "Gross Revenue::";
echo $gross_revenue;
echo "<br>";
echo "Gross Impresssion ::";
echo $gross_impression;
echo "<br>";
echo "Valid clicks ::";
echo $valid_clicks;
echo "<br>";
echo "Invalid Clicks ::";
echo $invalid_clicks;
echo "<br>";
echo "valid revenue ::";
echo $valid_revneue;
echo "<br>";
echo "Invalid revenue ::";
echo $invalid_revenue;
echo "<br>";


$myfile = fopen("logs/".date("Ymd")."_remote_111.log", "a");

 fwrite($myfile, "####################################################### APi start here #######################################################\n\r");
          fwrite($myfile, "startdate : ".$apiStratDate."---\n\r");
            fwrite($myfile, "Btadvertiser Response :---");
            fwrite($myfile, print_r($alldataarray,true));
           fwrite($myfile, "####################################################### APi hit end #######################################################\n\r");
     fclose($myfile);
$m=0; 
if($alldataarray){
$sql = "INSERT INTO remote_feed_imported_stats(advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";
    $l=1;
    foreach($alldataarray as $key=>$data){ 
        foreach($data as $key=>$val){
			$val["subid"] = explode("-", $val["subid"]);			
			$val["subid"] = $val["subid"][1];
            $gross_revenue = @$val[valid_revneue] + @$val[invalid_revenue];
           // $sql .= "('111','111','','".$val["subid"]."',' $apiStratDate','".date("Y-m-d h:i:s",strtotime($apiStratDate))."','0','23','$val[impressions]','$gross_revenue','$val[valid_clicks]','$val[valid_revneue]','$val[invalid_clicks]','$val[invalid_revenue]'),";    
            $sql .= "('8','8','','".$val["subid"]."',' $apiStratDate','".date("Y-m-d h:i:s",strtotime($apiStratDate))."','0','23','$val[impressions]','$gross_revenue','$val[valid_clicks]','$val[valid_revneue]','$val[invalid_clicks]','$val[invalid_revenue]'),";    
        } 
       
    }
   // $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$apiStratDate."' AND remotefeed_id='111'";
    $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$apiStratDate."' AND remotefeed_id='8'";
    $conn->query($sqlDel);

    $sql =  substr($sql, 0,-1);
    if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
    }  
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

exit;
?>
