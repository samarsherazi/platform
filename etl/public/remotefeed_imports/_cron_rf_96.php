<?php



// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


	require_once ('dbConnect.php');

	function safe_string($value){
	    $search = array("\\",  "\x00", "\n",  "\r",  "'",  '"', "\x1a");
	    $replace = array("\\\\","\\0","\\n", "\\r", "\'", '\"', "\\Z");

	    return str_replace($search, $replace, $value);
	}

    // if(@$_GET["dateFrom"] && @$_GET["dateTo"]){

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

    $loginURL = 'https://api-publishers.propellerads.com/v5/pub/login'; 
    $loginData = array();
    $loginData['username'] = 'gergana@yeesshh.com';
    $loginData['password'] = 'HSmFTCk7sb';
    $login = httpPost($loginURL,$loginData);
    $token = $login->api_token;

    // print_r($login);exit;



            $statsURL = 'https://api-publishers.propellerads.com/v5/pub/statistics?request_var=zone_id&group_by[]=date_time&group_by[]=geo&group_by[]=zone_id&date_from='.$dateFrom.'&date_to='.$dateTo;
            $statsResult = httpGet($statsURL,$token);
            // print_r($statsResult);exit;


            $base =  "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";
            $sql = "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";
            $dates = array();

            foreach ($statsResult->result as $key => $value) {

                if($value->zone_id == '3309536'){
                    $dates[] = $value->date_time;

                    $sql .= "('96','96','$value->geo','$value->zone_label','$value->date_time','".date("Y-m-d h:i:s",strtotime($value->date_time))."','0','23','','','$value->impressions','$value->money','0','0'),";
                // echo "$sql";exit;
                }    
            }


                
            $dates =  array_unique($dates);
            // print_r($dates);exit;
            foreach ($dates as $key => $value) {
             $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$value."' AND remotefeed_id='96'";
             $conn->query($sqlDel);
            }
            if($base != $sql){
            
            $sql =  substr($sql, 0,-1);

           
             // echo $sql;exit;
                if ($conn->query($sql) === TRUE) {
                    echo "New record created successfully";
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            }    



  



function httpPost($url,$data){

        $post_json = json_encode($data);

        $ch = @curl_init();
        @curl_setopt($ch, CURLOPT_POST, true);
        @curl_setopt($ch, CURLOPT_POSTFIELDS, $post_json);
        @curl_setopt($ch, CURLOPT_URL, $url);
        @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
       
        $output = @curl_exec($ch);
        $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_errors = curl_error($ch);

        @curl_close($ch);
         // print_r($status_code);exit;
        if($status_code == 200 ){
            return json_decode($output);
        }elseif( $status_code == 204){
            return true;
        }else{

            return false;
        }

    }

    function httpGet($url,$token)
    {
        $ch = @curl_init();  
        @curl_setopt($ch,CURLOPT_URL,$url);
         $authorization = "Authorization: Bearer ".$token;
        @curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        @curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
        @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json',$authorization));
        $output=curl_exec($ch);
        $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);

        $curl_errors = @curl_error($ch);
        @curl_close($ch);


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
