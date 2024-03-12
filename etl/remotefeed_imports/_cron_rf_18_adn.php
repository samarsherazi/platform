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

    $loginURL = 'https://www.myadcash.com/console/login_proxy.php'; 
    $loginData = array();
    $loginData['login'] = 'jean';
    $loginData['password'] = 'admin123';
    $login = httpPost($loginURL,$loginData);
    $token = $login->token;

      
    $zones= array('5332247','5332249');
    $sum =  0;
 
    $sql = "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";
    $dates = array();
            


    foreach ($zones as $key => $value) {

            $statsURL = 'https://myadcash.com/console/api_proxy.php';
            $statsData = array();
            $statsData['token'] = $token;
            $statsData['call'] = 'get_publisher_detailed_statistics';
            $statsData['start_date'] = $dateFrom;
            $statsData['end_date'] = $dateTo;
            $statsData['grouping'][] = 'date';
            $statsData['grouping'][] = 'zone';
            $statsData['grouping'][] = 'sub1';
            $statsData['filters']['zones'] = $value;
            $statsResult = httpPost($statsURL,$statsData);
              //echo "<pre>";
            // print_r($statsResult);
            foreach ($statsResult->rows as $key => $value) {
                $dates[] = $value->date;
                $sum  = $sum + $value->earnings; 
                $sub_id = explode("_", trim($value->sub1));

                if(is_array($sub_id)){
                    $sub_id = $sub_id[1];
                }

              //  $sql .= "('18','18','','$sub_id','$value->date','".date("Y-m-d h:i:s",strtotime($value->date))."','0','23','','','$value->impressions','$value->earnings','0','0'),";
                $sql .= "('5','5','','$sub_id','$value->date','".date("Y-m-d h:i:s",strtotime($value->date))."','0','23','','','$value->impressions','$value->earnings','0','0'),";
            }     
    }

    $dates =  array_unique($dates);
    foreach ($dates as $key => $value) {
    // $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$value."' AND remotefeed_id='18'";
     $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$value."' AND remotefeed_id='5'";
     $conn->query($sqlDel);
    }

    $sql =  substr($sql, 0,-1);


    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }


  



function httpPost($url,$data){

        // $post_json = json_encode($data);

        $ch = @curl_init();
        @curl_setopt($ch, CURLOPT_POST, true);
        @curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        @curl_setopt($ch, CURLOPT_URL, $url);
        // @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
       
        $output = @curl_exec($ch);
        $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_errors = curl_error($ch);

        @curl_close($ch);

        if($status_code == 200 ){
            return json_decode($output);
        }elseif( $status_code == 204){
            return true;
        }else{
            $fp =  fopen('logs/hubspot.log', 'a');
            fwrite($fp, PHP_EOL ."______________________".date('Y-m-d h:i:s')."_____________________________".PHP_EOL );
            fwrite($fp, "FUNCTION NAME : httpPost".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($output,true).PHP_EOL );
            fwrite($fp, "DATA :".print_r($data,true).PHP_EOL );
            fwrite($fp, "status_code :".print_r($status_code,true).PHP_EOL );
            fwrite($fp, "curl_errors :".print_r($curl_errors,true).PHP_EOL );
            fclose($fp);
        }

        unset($output);
    }







?>
