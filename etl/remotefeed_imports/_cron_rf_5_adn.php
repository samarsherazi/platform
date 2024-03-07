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

    

    if($days > 7){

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
        echo "DAYS <br>";
        print($days);
        for ($i=$days; $i >= 0; $i--) {

            $dates[] = date('Y-m-d',strtotime($dateTo. '- '.$i.' days'));
        }
    }
    echo date('Y-m-d');

    // print_r($dates);exit;



    foreach ($dates as $key => $value) {

        $url = "https://panel.zeropark.com/panel/reports/feedbydomainandcountry?token=5ltDuEKaBt1hvQEXpu5Y&did=d7fa0995-73e8-48a4-94a9-e4e3e3892735&feedid=bbf94050-a85d-11e9-8902-0a15cb739170&date=".$value;

        $output =  httpGet($url);

        if($output){

            $sql = "INSERT INTO remote_feed_imported_stats (advertiser_id,remotefeed_id,country,remotefeed_subid,feed_date,feed_datetime,hour_from,hour_to,gross_impressions,gross_revenue,net_impressions,net_revenue,invalid_impressions,invalid_revenue) VALUES ";

            foreach ($output as $key => $stat) {

                if($key == 0){
                    continue;
                }

                $date_stats = $value;
                $gross_impressions = $stat[3]; 
                $net_impressions =  $stat[2]; 
                $invalid_impressions =  $stat[5];
                $net_revenue =  $stat[4];
                $gross_revenue = 0;
                $geo = explode('(',$stat[1]);

                $stat_subid = explode('-', $stat[0]);

                $sql .= "('2','2','$geo[0]','$stat_subid[1]','$value','".date("Y-m-d h:i:s",strtotime($value))."','0','23','$gross_impressions','$gross_revenue','$net_impressions','$net_revenue','$invalid_impressions','0'),";
              //  $sql .= "('5','5','$geo[0]','$stat_subid[1]','$value','".date("Y-m-d h:i:s",strtotime($value))."','0','23','$gross_impressions','$gross_revenue','$net_impressions','$net_revenue','$invalid_impressions','0'),";
                
            }
            // echo "$sql";exit;


            //delete previously imported to avoid duplicated rows
            $sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$value."' AND remotefeed_id='2'";
            //$sqlDel = "DELETE FROM remote_feed_imported_stats WHERE feed_date='".$value."' AND remotefeed_id='5'";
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

        }

        // echo "u:".$url."<br>";
        // echo " OUTPUT <br>";print_r($output);
    }
    
    exit;

    //$url = "https://bang-4-buck.com/click_report_rev_geos.php?auth=xBjMvPTLuK44B6PR&t=adstech&from_date=".$dateFrom."&to_date=".$dateTo."&timezone=pst";
    
   





    function httpGet($url){
        $ch = curl_init();  
        curl_setopt($ch,CURLOPT_URL,$url);
        @curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
        $output=curl_exec($ch);
        $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);

        $curl_errors = curl_error($ch);
        curl_close($ch);

        $rows = array();
        $data = str_getcsv($output, "\n"); //parse the rows
        foreach ($data as &$row) {
            $rows[] = str_getcsv($row, ","); //parse the items in rows
        }
        // print_r($rows);exit;
        if(count($rows) > 1 ){
            return $rows;
            unset($rows);
        }else{
            return false;
        }
    }   

?>
