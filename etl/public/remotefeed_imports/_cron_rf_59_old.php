<?php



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

	$dateFromTime =  strtotime($dateFrom);
	$dateToTime =  strtotime($dateTo);

	$diff = $dateToTime - $dateFromTime;

	if($diff < 0){
		die("Indicated dates are now allowed");
	}

	$days = round($diff / (60 * 60 * 24));

	if($days > 10){

		die("Maximum date range allowed is 10 days");
		header("HTTP/1.1 400 Bad Request");
	}

	if($dateFrom == "" || $dateTo == ""){
		$dateFrom = $dateTo = date("Y-m-d",strtotime("yesterday"));
	}


	$url  = "https://api3.adsterratools.com/publisher/5f04ab3f45b643e977095d52a1caf844/stats.json?placement=15205424&start_date=".$dateFrom."&finish_date=".$dateTo."&group_by[]=country&group_by[]=date";

    $output =  httpGet($url);
     print_r($output);exit;
    
    $sql = "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";
    $dates = array();

   	foreach ($output->items as $key => $value) {
   		$dates[] = $value->date;

   		$sql .= "('59','59','$value->country','$value->country','$value->date','".date("Y-m-d h:i:s",strtotime($value->date))."','0','23','','','$value->impression','$value->revenue','0','0'),";
   		// echo "$sql";exit;
   	}


   	$dates =  array_unique($dates);
	foreach ($dates as $key => $value) {
		$sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$value."' AND remotefeed_id='59'";
		$conn->query($sqlDel);
	}

   	$sql =  substr($sql, 0,-1);



if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}





function httpGet($url)
    {
        $ch = curl_init();  
        curl_setopt($ch,CURLOPT_URL,$url);
        @curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
        $output=curl_exec($ch);
        $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);

        $curl_errors = curl_error($ch);
        curl_close($ch);


         if($status_code == 200 ){
            $result = json_decode($output);
            unset($output);
        }elseif( $status_code == 204){
            return true;
        }else{
            $result = '';
            echo "output  "; print_r($output);
            echo "status_code  "; print_r($status_code);
            echo "curl_errors  "; print_r($curl_errors);
            exit;
        }
       

        return $result;
    }	





?>
