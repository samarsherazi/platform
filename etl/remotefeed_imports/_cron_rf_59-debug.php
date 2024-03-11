<?php
die();


// ini_set('display_errors', 1);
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
		//$dateFrom = $dateTo = "2020-11-08";
	}

    $startTime = strtotime($dateFrom); 
    $endTime = strtotime($dateTo); 
    $totalRev = array();
    $count = array();
    // Loop between timestamps, 1 day at a time 
    do {


        $placementsUrl  = "https://api3.adsterratools.com/publisher/5f04ab3f45b643e977095d52a1caf844/placements.json";
        $placements =  httpGet($placementsUrl);
        // print_r($placements);exit;

         $base = "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";

        $sql = "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";
        $dates = array();

        foreach ($placements->items as $key => $placement) {

            print_r($placement);

            $url  = "https://api3.adsterratools.com/publisher/5f04ab3f45b643e977095d52a1caf844/stats.json?start_date=".date('Y-m-d',$startTime)."&finish_date=".date('Y-m-d',$startTime)."&group_by=placement_sub_id&placement=".$placement->id;


            if($placement->id != 15324238){

            }
            // $url  = "https://api3.adsterratools.com/publisher/5f04ab3f45b643e977095d52a1caf844/stats.json?placement=15205424&start_date=".date('Y-m-d',$startTime)."&finish_date=".date('Y-m-d',$startTime)."&group_by[]=country&group_by[]=date";

            $output =  httpGet($url);

            // if($placement->id != 15324238){
                echo "<br> URL: ";print_r($url);
                echo "<br> output: ";print_r($output);
            // }
            // print_r($output);exit;
                

                 foreach ($output->items as $key => $value) {
                     $dates[] = $value->date;

                    $sub_id = explode("_", trim($value->placement_sub_id));

                    if(is_array($sub_id)){
                        $sub_id = $sub_id[1];
                    }
                     
                    $totalRev[$placement->id] += $value->revenue;


                    // echo $value->revenue.",";
                    $count[$placement->id]++;
                     $sql .= "('59','59','','$sub_id','".date("Y-m-d",$startTime)."','".date("Y-m-d h:i:s",$startTime)."','0','23','','','$value->impression','$value->revenue','0','0'),";
                     // echo "$sql";exit;
                 }


                $dates =  array_unique($dates);
             //foreach ($dates as $key => $value) {
                 // $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".date("Y-m-d",$startTime)."' AND remotefeed_id='59'";
                 // echo $sqlDel;
                 // $conn->query($sqlDel);
             //}
           
        }


        // $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".date("Y-m-d",$startTime)."' AND remotefeed_id='59'";
        //  echo $sqlDel;
        //  $conn->query($sqlDel);
         $startTime = strtotime('+1 day',$startTime); 

          if($sql != $base){

                $sql =  substr($sql, 0,-1);

                // if ($conn->query($sql) === TRUE) {
                //     echo "New record created successfully";
                // } else {
                //     echo "Error: " . $sql . "<br>" . $conn->error;
                // } 
        }
    }while ($startTime <= $endTime);


    echo "<br> ROW COUNT: ";print_r($count);
    echo "<br> REV: ";print_r($totalRev);exit;
exit;


  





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
        // print_r($output);exit;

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

    // function httpGet($url,$token)
    // {
    //     $ch = @curl_init();  
    //     @curl_setopt($ch,CURLOPT_URL,$url);
    //      // $authorization = "Authorization: Bearer ".$token;
    //     @curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    //     @curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
    //     // @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json',$authorization));
    //     $output=curl_exec($ch);
    //     $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);

    //     $curl_errors = @curl_error($ch);
    //     @curl_close($ch);


    //     print_r($output);
    //      if($status_code == 200 ){
    //         $result = json_decode($output);
    //         unset($output);
    //     }elseif( $status_code == 204){
    //         return true;
    //     }else{
    //         $result = '';
    //         echo "output  "; print_r($output);
    //         echo "status_code  "; print_r($status_code);
    //         echo "curl_errors  "; print_r($curl_errors);
    //         exit;
    //     }
       

        //     return $result;
        // }   






?>
