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

    

    if($days > 2){

        die("Maximum date range allowed is 2 days");
        header("HTTP/1.1 400 Bad Request");
    }

    $dates =  array();
  
    if($dateFrom == "" || $dateTo == ""){
        $daysBack = 1;
        $dates[] = $dateFrom = $dateTo =  date('Y-m-d', strtotime('-'.$daysBack.' days'));
    }else if($dateFrom ==  $dateTo){
        $dates[] =  $dateFrom;
    }else{
        $days = $days +1;
        for ($i=$days; $i >= 0; $i--) {
            $dates[] = date('Y-m-d',strtotime('- '.$i.' days'));
        }
    }
    echo date('Y-m-d');

    // print_r($dates);exit;


// https://pub.rtxplatform.com/login/

    $response =  hitAPi('https://pub.rtxplatform.com/login/',array('username'=>'jc@yeesshh.com','password'=>'yiqTk5IcMg'),'POST');
    $setCurrent =  hitAPi2('https://pub.rtxplatform.com/reports/integrations/current/',array('id'=> 1004),'POST');

    if($setCurrent->status == 'success'){

        $response =  hitAPi('https://pub.rtxplatform.com/reports/daily/country/subid/?page=1&perpage=50&start_date='.$dateFrom.'&end_date='.$dateTo.'&group_by=Day&timezone=UTC&output=json',array(),'GET');
        $stats = json_decode($response);
    }
    

    // $integrations = json_decode($response);
    // print_r($integrations);
    // print_r($stats);
    $sql = "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";
    foreach ($stats->rows as $key => $value) {  

                                

                // $date_stats = date('Y-m-d',strtotime($value->date_label));
                // echo "<br> orignal Date : ".$date_stats.'<br>';
                $strDate = substr($value->date_label,4,12);
                // echo "<br> STRDATE: ".$strDate.'<br>';
                


                $date_stats = date('Y-m-d', strtotime($strDate));
                // echo "<br> date_stats: ".$date_stats.'<br><br>';

                $gross_impressions = $value->total_impressions;  //DONE
                $net_impressions =  $value->impressions;  //DONE
                $invalid_impressions =  0; 
                $net_revenue =  $value->net;  //DONE
                $gross_revenue = 0;  //PENDING 
                $geo = $value->country; 
                $subid = $value->subid; 
                // $geo = explode('(',$stat[1]);
                // print_r($date_stats);       
                //$sql .= "('13','13','$geo','$subid','$date_stats','".date("Y-m-d h:i:s",strtotime($date_stats))."','0','23','$gross_impressions','$gross_revenue','$net_impressions','$net_revenue','$invalid_impressions','0'),";
                $sql .= "('3','3','$geo','$subid','$date_stats','".date("Y-m-d h:i:s",strtotime($date_stats))."','0','23','$gross_impressions','$gross_revenue','$net_impressions','$net_revenue','$invalid_impressions','0'),";
                
            
            // echo "$sql";exit;


            

            // if ($conn->query($sql) === TRUE) {
            //     echo "New record created successfully";
            // } else {
            //     echo "Error: " . $sql . "<br>" . $conn->error;
            // }

        }

        // echo "u:".$url."<br>";
        // echo " OUTPUT <br>";print_r($output);


    //delete previously imported to avoid duplicated rows
    //$sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date >='".$dateFrom."' AND feed_date <='".$dateTo."' AND remotefeed_id='13'";
    $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date >='".$dateFrom."' AND feed_date <='".$dateTo."' AND remotefeed_id='3'";
    $conn->query($sqlDel);

    $sql =  substr($sql, 0,-1);
    echo "<br><br><br><br>";
    echo $sqlDel."\n\r";
    echo $sql."\n\r";
    echo "<br><br><br><br>";

     if ($conn->query($sql) === TRUE) {
                echo "New record created successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
    
    exit;

    //$url = "https://bang-4-buck.com/click_report_rev_geos.php?auth=xBjMvPTLuK44B6PR&t=adstech&from_date=".$dateFrom."&to_date=".$dateTo."&timezone=pst";
    
   





    function hitAPi($url, $params,$type){
        $agent = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:61.0) Gecko/20100101 Firefox/61.0";   
        $cookie_file_path = "cookies.txt";
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => $url,
          CURLOPT_HEADER => 0,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_SSL_VERIFYHOST => 0,
          CURLOPT_SSL_VERIFYPEER => false,
          CURLOPT_USERAGENT => $agent,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
         

          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_COOKIEFILE => $cookie_file_path,
          CURLOPT_COOKIEJAR => $cookie_file_path,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLINFO_HEADER_OUT => true,
          CURLOPT_CUSTOMREQUEST => $type,
          CURLOPT_POSTFIELDS => $params,
          CURLOPT_HTTPHEADER => array('Content-Type:application/json')
         ));
        $response = curl_exec($curl);
        //$information = curl_getinfo($curl);
        // $result = json_decode($response);
        return $response;
    }

        function hitAPi2($url, $params,$type){
        $agent = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:61.0) Gecko/20100101 Firefox/61.0";   
        $cookie_file_path = "cookies.txt";
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => $url,
          CURLOPT_HEADER => 0,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_SSL_VERIFYHOST => 0,
          CURLOPT_SSL_VERIFYPEER => false,
          CURLOPT_USERAGENT => $agent,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
         

          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_COOKIEFILE => $cookie_file_path,
          CURLOPT_COOKIEJAR => $cookie_file_path,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLINFO_HEADER_OUT => true,
          CURLOPT_CUSTOMREQUEST => $type,
          CURLOPT_POSTFIELDS => $params,
      
         ));
        $response = curl_exec($curl);
        //$information = curl_getinfo($curl);
        $result = json_decode($response);
        return $result;
    }

// }

?>
