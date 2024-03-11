<?php

die();

ini_set('display_errors', 0);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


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
        $daysBack = 1;
        $dateFrom = $dateTo =  date('Y-m-d', strtotime('-'.$daysBack.' days'));
	}


    //$url = "https://bang-4-buck.com/click_report_rev_geos.php?auth=xBjMvPTLuK44B6PR&t=adstech&from_date=".$dateFrom."&to_date=".$dateTo."&timezone=pst";
    // $url = "https://bang-4-buck.com/click_report_rev_geos.php?auth=xBjMvPTLuK44B6PR&t=adstech&from_date=".$dateFrom."&to_date=".$dateTo."&timezone=America/Los_Angeles";

    $output =  getStats($dateFrom,$dateTo);
	 // echo "u:".$url;
     // print_r($output);
    
    $sql = "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";
    $dates = array();

    $totalArrived = 0;
    $totalApproved = 0;
    $totalRevenue = 0;

    $finalData  =  array();
    foreach ($output as $coutry_key => $stats) {
        foreach($stats as $statDate => $stat ){
            foreach ($stat as $value) {
               

                $finalData[$value->campaign_id][$value->source_id][$value->rev_date]['revenue'] += $value->revenue; 
                $finalData[$value->campaign_id][$value->source_id][$value->rev_date]['clicks'] += $value->clicks; 

            }
            
        }

        // print_r($finalData);exit;

        // $date_stats = $value->{'reporting-period'}->from;
        // $gross_impressions = $value->{'total-arrived'}; 
        // $net_impressions = $value->{'total-accepted'}; 
        // $invalid_impressions = $gross_impressions - $net_impressions;
        // $gross_revenue = $net_revenue = $value->{'revenue-in-currency'}; 


        // $totalArrived += $value->{'total-arrived'};
        // $totalApproved += $value->{"total-approved"};
        // $totalRevenue += $value->{"revenue-in-currency"};
        // echo "$sql";exit;
    }

$totalRevenuePrint = 0;
$deleteDates =  [];
    // print_r($finalData);exit;
    foreach ($finalData as $campaign_id => $campaignData) {
         // print_r($subIdData);exit;

        foreach ($campaignData as $subId => $subIdData) {
            // print_r($subIdData);exit;
            foreach ($subIdData as $date => $dateData) {

                $geo = '';
                if($campaign_id == '    '){
                    $geo = 'US';
                }

                $source_id = explode('-', $subId);
                $source = '';
                if(@$source_id[1]){
                    $source = $source_id[1];
                }

                $totalRevenuePrint += $dateData[revenue];
                // print_r($dateData);exit;
                //$sql .= "('121','121','$geo','$source','$date','".date("Y-m-d h:i:s",strtotime($date))."','','','$dateData[clicks]','$dateData[revenue]','$dateData[clicks]','$dateData[revenue]','','0'),";
                $sql .= "('10','10','$geo','$source','$date','".date("Y-m-d h:i:s",strtotime($date))."','','','$dateData[clicks]','$dateData[revenue]','$dateData[clicks]','$dateData[revenue]','','0'),";
                $deleteDates[] = $date;
                    
            }
            
        }
    }

    $deleteDates = array_unique($deleteDates);
    foreach ($deleteDates as $key => $dateToDelete) {

       // $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$dateToDelete."' AND remotefeed_id='121'";
        $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$dateToDelete."' AND remotefeed_id='10'";
                    echo $sqlDel;
                    $conn->query($sqlDel);
        // code...
    }

// // exit;
    echo "$dateFrom - $dateTo <br>";
    // print_r($totalRevenuePrint);exit;

    // echo "totalArrived : ".$totalArrived."<br>";
    // echo "totalApproved : ".$totalApproved."<br>";
    // echo "totalRevenue : ".$totalRevenue."<br>";



    //delete previously imported to avoid duplicated rows


   	$sql =  substr($sql, 0,-1);

echo $sqlDel."\n\r";
echo $sql."\n\r";


if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}



function getStats($start_date,$end_date){

    $campaign_ids = array('4WpNF5ZnhAGvJYmgxaXLDM','qiR4pd4A5PegghbMYqYFM');
    $response = array();

    foreach($campaign_ids as $campaign_id){


        $payload = json_encode( array( "client_id" => "5kEdYP9Jt6hqfiCTrass5U",  "start_date" => $start_date,
      "campaign_id"=>$campaign_id, "end_date"=>$end_date ) );
      
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,"https://reporting.lnkam.com/campaign/revenue/rtb?detail=by_source_id");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,$payload);  //Post Fields
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        $headers = [
            'Authorization: Bearer u9KhbZ57Bt9BR5sWqt1C5q',
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Accept-Encoding: gzip, deflate',
            'Accept-Language: en-US,en;q=0.5',
            'Cache-Control: no-cache',
            'Content-Type: application/json',
            'Host: reporting.lnkam.com'
        ];

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $server_output = curl_exec ($ch);
        curl_close ($ch);
        $response[] = json_decode($server_output);

    }
    return $response;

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
