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

    // Loop between timestamps, 1 day at a time 
    do {
      
        $url  = "https://hilltopads.com/api/publisher/listStats?key=bdclooxfFVC6rKYrCruVqTPA5b8mWjORtunoTUffpQubvEGunuUCao3uQxeonKSQ&group=geo,subId&date=".date('Y-m-d',$startTime);

        echo $url;
        echo "<br>";
        //$url  = "https://api3.adsterratools.com/publisher/5f04ab3f45b643e977095d52a1caf844/stats.json?placement=15324238&start_date=".date('Y-m-d',$startTime)."&finish_date=".date('Y-m-d',$startTime)."&group_by=placement_sub_id";
        // $url  = "https://api3.adsterratools.com/publisher/5f04ab3f45b643e977095d52a1caf844/stats.json?placement=15205424&start_date=".date('Y-m-d',$startTime)."&finish_date=".date('Y-m-d',$startTime)."&group_by[]=country&group_by[]=date";

        $output =  httpGet($url);
        // print_r($output);exit;
             $base = "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";

            $sql = "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";
            $dates = array();
            $imp = 0;
            $rev = 0;
             foreach ($output->result as $key => $value) {

                foreach ($value as $key2 => $stats) {
                    foreach ($stats as $key3 => $stat) {
                        $dates[] = $stat->date;

                        // print_r($stat);exit;

                        // $sub_id = explode("_", trim($value->placement_sub_id));

                        // if(is_array($sub_id)){
                        //     $sub_id = $sub_id[1];
                        // }
						
						echo "<br> sid: $key2";
						$insert_subid = true;

                        $sub_id_str = explode('-', $key2);

                        if(!isset($sub_id_str[2])){
                            $sub_id_str[2] = $key2;
                        }else{
							continue; //in case it is an old subid style we do not cotinue the loop
						}
						
						echo " inserted sid: ".$sub_id_str[2];
						
                        $imp += $stat->impressions;
                        $rev += $stat->revenue;
                        // $sub_id = explode('-', $sub_id_str[1]);
                        // print_r($key2);echo "<br>";
                        // print_r($sub_id_str);exit;

                         //$sql .= "('36','36','$key','$sub_id_str[2]','".date("Y-m-d",$startTime)."','".date("Y-m-d h:i:s",$startTime)."','0','23','','','$stat->impressions','$stat->revenue','0','0'),";
                         $sql .= "('6','6','$key','$sub_id_str[2]','".date("Y-m-d",$startTime)."','".date("Y-m-d h:i:s",$startTime)."','0','23','','','$stat->impressions','$stat->revenue','0','0'),";
                    }
                    
                }
                 
                 // echo "$sql";exit;
             }

                echo "<br> rev: $rev";
                echo "<br> imp: $imp <br>";


             $dates =  array_unique($dates);
         //foreach ($dates as $key => $value) {
             $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".date("Y-m-d",$startTime)."' AND remotefeed_id='6'";
            // $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".date("Y-m-d",$startTime)."' AND remotefeed_id='36'";
             echo $sqlDel;
                     echo "<br>";
             $conn->query($sqlDel);
         //}

         if($sql != $base){

            $sql =  substr($sql, 0,-1);

            echo $sql;
            echo "<br>";

            if ($conn->query($sql) === TRUE) {
                echo "New record created successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            } 
        }


          $startTime = strtotime('+1 day',$startTime); 
       
    } while ($startTime <= $endTime);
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
