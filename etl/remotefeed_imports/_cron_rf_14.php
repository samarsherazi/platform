<?php



// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '10240M');


	require_once ('dbConnect.php');

	function safe_string($value){
	    $search = array("\\",  "\x00", "\n",  "\r",  "'",  '"', "\x1a");
	    $replace = array("\\\\","\\0","\\n", "\\r", "\'", '\"', "\\Z");

	    return str_replace($search, $replace, $value);
	}

	/*
	$dateFrom = safe_string(@$_GET["dateminus"]);

	if($dateFrom == ""){
		$dateFrom = $dateTo = strtotime("yesterday");
	}else{
        $dateFrom = $dateTo = strtotime('-'.$dateFrom.' day');
    }/**/

    $dateFrom = safe_string(@$_GET["dateFrom"]);
    $dateTo = safe_string(@$_GET["dateTo"]);

	if($dateFrom == ""){
		$dateFrom = $dateTo = date('Y-m-d', strtotime("yesterday"));
    }

    //forcing only date because provider groups results
    //TO-DO: Do N calls to provider in order to support more than 1 day
    $dateFrom = $dateTo; //remove this line when multiple calls supported

    $dateFromTime =  strtotime($dateFrom);
    $dateToTime =  strtotime($dateTo);


        //$statsURL = 'https://revenuehits.com/publishers/ppcreport?pid=Pop_yeesshh_Injection2&key=b32d34a6d57850356c020717f93206c7&from='.date('Y-m-d',$dateFrom).'&to='.date('Y-m-d',$dateTo).'&format=csv';
        $statsURL = 'https://revenuehits.com/publishers/ppcreport?pid=Pop_yeesshh_Injection2&key=b32d34a6d57850356c020717f93206c7&from='.$dateFrom.'&to='.$dateTo.'&format=csv';

		echo "d: $dateFrom <br>";
        echo $statsURL ;
		//exit;    
        
		$statsResult = httpGet($statsURL);


        $base = "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";

        $sql = "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";
        $dates = array();

        $lines = explode(PHP_EOL, $statsResult);
        $array = array();
        $sum = 0;
        foreach ($lines as $key=>$line) {
            if($key > 0){


                    $value = str_getcsv($line);
                    if($value[7]  != 0){
                        $sum = number_format($sum,2)+ number_format($value[9],2);
                        $rev = number_format($value[9],2);
                        $sql .= "('4','4','','$value[0]','".$dateFrom."','".$dateFrom."','0','23','','','$value[7]','$rev','0','0'),";
                        
                    }    
            
                unset($value);
            }
        }
    $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$dateFrom."' AND remotefeed_id='4'";
    echo $sqlDel;
    $conn->query($sqlDel);
	echo "<br>sum: $sum <br>";

    if($sql != $base){
        $sql =  substr($sql, 0,-1);
        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }    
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
        // print_r($output);exit;

         if($status_code == 200 ){
            $result = $output;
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
