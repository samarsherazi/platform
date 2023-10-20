<?php

// Requirments here: https://app.asana.com/0/1203800772385260/1204055881011424/f 

    require_once 'function.php';


    $db = dbConnect();
    // $db = 0;
    if(!$db){
        $subject = "Platforms DB - ALERT - ".date('Y-m-d');
        $to = 'devops@yeesshh.com ';
        $to2 = 'sysadmin@yeesshh.com ';
        $message = '<html><body>';
        $message .= '<h1 style="color:#f40;">Hi guys!</h1>';
        $message .= '<p style="color:#080;font-size:18px;">#1 FAILED DB Connect on platforms </p>';
        $message .= '</body></html>';
        send_email($to,$subject,$message);
        send_email($to2,$subject,$message);
        insertIntoHealth($db,0,0,0);
        return;
    }

    $adk = checkAdk();
    $adn = checkAdn();
    $reporting_data = checkReportsData();
    $last_insert_id = insertIntoHealth($db,$reporting_data,$adn,$adk);


  

    // echo "db - $db<br>";
    // echo "adk - $adk<br>";
    // echo "adn - $adn<br>";
    // echo "reporting_data - $reporting_data<br>";
    // $adk = 0;
    if(!$db || !$adk || !$adn || !$reporting_data){

        $subject = "Platforms Daily Health - ALERT - ".date('Y-m-d');
        $to = 'sysadmin@yeesshh.com ';
        $message = '<html><body>';
        $message .= '<h1 style="color:#000;">Hi guys!</h1>';
        if(!$db){ $message .=  '<p style="color:#f40;font-size:18px;">#1 FAILED DB Connect on platforms </p>';}
        if(!$adk){ $message .=  '<p style="color:#f40;font-size:18px;"># 4FAILED Check connection to ADK </p>';}
        if(!$adn){ $message .=  '<p style="color:#f40;font-size:18px;"># 5 FAILED Check connection to ADN </p>';}
        if(!$reporting_data){ $message .=  '<p style="color:#f40;font-size:18px;">#3 FAILED Reporting Data does not exist for the current day  </p>';}

        $message .= '</body></html>';
        // echo $message;
        send_email($to,$subject,$message);

    }else{

        $subject = "Platforms Daily Health OK - ".date('Y-m-d');
        $to = 'sysadmin@yeesshh.com ';
        $message = '<html><body>';
        $message .= '<h1 style="color:#000;">Hi guys!</h1>';
        $message .= '<p style="color:#080;font-size:18px;">All health checks passed at '.date('Y-m-d h:i:s').' </p>';
        $message .= '</body></html>';
        // echo $message;
        send_email($to,$subject,$message);

    }

function dbConnect(){
    $ho="192.168.0.3";
    $ur="pads_popeyeads_web";
    $ps="p0p3y3ads";
    $db_name="popeyeads_web_db";
    $return = 1; 
    mysql_connect("$ho", "$ur", "$ps") OR  $return = 0; 
    mysql_select_db("$db_name") OR  $return = 0; 
    return $return;
}

function checkAdk(){
    $yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
    $yeesshhToken = hitCurl($yes_login);
    
    $explode = createCustomDescription($yeesshhToken);
    
    if($explode == 'Login or password is incorrect.'){
        return 0;
    }

    return 1;
}


function checkAdn(){
    $eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
    $erkToken = hitCurl($eureka_login);
    $explode = createCustomDescription($erkToken);
   
    if($explode == 'Login or password is incorrect.'){
        return 0;
    }

    return 1;
    
}

function checkReportsData(){
    dbConnect();
    $sql = "SELECT COUNT(id) AS count FROM `views_total_light_adn` WHERE date = '20230307' ORDER BY `views_total_light_adn`.`date` DESC LIMIT 1";
    $countQuery = mysql_query($sql);
    $count = mysql_fetch_object($countQuery)->count;
    if($count > 0){
        return 1;
    }
    return 0;
}

function insertIntoHealth($db,$reporting_data,$adn,$adk){
    dbConnect();
    $date =  date('Y-m-d h:i:s');
    $sql = "INSERT INTO `health`( `db`, `reporting_data`, `adn`, `adk`, `created`) VALUES ($db,$reporting_data,$adn,$adk,'$date')";
    $countQuery = mysql_query($sql);
    return $id = mysql_insert_id();;
}


function createCustomDescription($string) {
    $strArray = preg_split( '/(\.|!|\?)/', $string);
    $custom_desc = $strArray[0].'.';
  
    return htmlspecialchars($custom_desc);
}

function send_email($to,$subject,$message){

    $emailQueueData = array();
    $emailQueueData['eq_username'] = '';
    $emailQueueData['eq_slug'] = 'health_checkup';
    $emailQueueData['eq_subject'] = $subject;
    $emailQueueData['eq_content'] = $message;
    $emailQueueData['eq_to_email'] =$to;
    $emailQueueData['eq_from_email'] = 'noreply@yeesshh.com';
    $emailQueueData['eq_from_name'] = 'platform@yeesshh.com';
    $emailQueueData['eq_bcc_email'] = '';
    $emailQueueData['eq_reply_to_email'] = 'noreply@yeesshh.com';
    // print_r($emailQueueData);
    addDataToEailQueue($emailQueueData);
}

function hitCurl($url){
    $cookie_file_path = "tmp/cookies.txt";
    $agent            = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:61.0) Gecko/20100101 Firefox/61.0";
    $headers[] = "Accept: */*";
    $headers[] = "Connection: Keep-Alive";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_HTTPHEADER,  $headers);
    curl_setopt($ch, CURLOPT_HEADER,  0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_USERAGENT, $agent);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie_file_path);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie_file_path);
    curl_setopt($ch, CURLOPT_URL,$url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $resp = curl_exec($ch);
    curl_close ($ch);
    fclose($myfile);
    return $resp;
}
