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

    //forcing only date because provider groups results
    //TO-DO: Do N calls to provider in order to support more than 1 day
    $dateFrom = $dateFrom; //remove this line when multiple calls supported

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
        $daysBack = 2;
        $dateFrom = $dateTo =  date('Y-m-d', strtotime('-'.$daysBack.' days'));
	}


    //$url = "https://bang-4-buck.com/click_report_rev_geos.php?auth=xBjMvPTLuK44B6PR&t=adstech&from_date=".$dateFrom."&to_date=".$dateTo."&timezone=pst";
    $url = "https://bang-4-buck.com/click_report_rev_geos.php?auth=xBjMvPTLuK44B6PR&t=adstech&from_date=".$dateFrom."&to_date=".$dateTo."&timezone=America/Los_Angeles";

    $output =  httpGet($url);
	 echo "u:".$url;
     //print_r($output);
    
    $sql = "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";
    $dates = array();

    $totalArrived = 0;
    $totalApproved = 0;
    $totalRevenue = 0;


    foreach ($output as $coutry_key => $value) {

        $date_stats = $value->{'reporting-period'}->from;
        $gross_impressions = $value->{'total-arrived'}; 
        $net_impressions = $value->{'total-accepted'}; 
        $invalid_impressions = $gross_impressions - $net_impressions;
        $gross_revenue = $net_revenue = $value->{'revenue-in-currency'}; 

        $sql .= "('1','1','$coutry_key','$coutry_key','$date_stats','".date("Y-m-d h:i:s",strtotime($date_stats))."','0','23','$gross_impressions','$gross_revenue','$net_impressions','$net_revenue','$invalid_impressions','0'),";
        //$sql .= "('6','6','$coutry_key','$coutry_key','$date_stats','".date("Y-m-d h:i:s",strtotime($date_stats))."','0','23','$gross_impressions','$gross_revenue','$net_impressions','$net_revenue','$invalid_impressions','0'),";

        $totalArrived += $value->{'total-arrived'};
        $totalApproved += $value->{"total-approved"};
        $totalRevenue += $value->{"revenue-in-currency"};
        // echo "$sql";exit;
    }

    echo "totalArrived : ".$totalArrived."<br>";
    echo "totalApproved : ".$totalApproved."<br>";
    echo "totalRevenue : ".$totalRevenue."<br>";



    //delete previously imported to avoid duplicated rows
    $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$date_stats."' AND remotefeed_id='1'";
    //$sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$date_stats."' AND remotefeed_id='6'";
    $conn->query($sqlDel);

   	$sql =  substr($sql, 0,-1);

echo $sqlDel."\n\r";
echo $sql."\n\r";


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
