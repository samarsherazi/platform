<?php
// die();
// ini_set('display_startup_errors',1);
// ini_set('display_errors',1);
// ini_set('max_execution_time', 0); 
// ini_set('memory_limit', '4096M');
// // error_reporting(-1);

// require_once 'config.php';


    $db = dbConnect();
    if(!$db){
        $subject = "Platforms DB - ALERT - ".date('Y-m-d');
        $to = 'quinn.work24@gmail.com';
        $message = '<html><body>';
        $message .= '<h1 style="color:#f40;">Hi guys!</h1>';
        $message .= '<p style="color:#080;font-size:18px;">#1 FAILED DB Connect on platforms </p>';
        $message .= '</body></html>';
        send_email($to,$subject,$message);
        insertIntoHealth($db,0,0,0);
        return;
    }

    $adk = checkAdk();
    $adn = checkAdn();
    $reporting_data = checkReportsData();
    $last_insert_id = insertIntoHealth($db,$reporting_data,$adn,$adk);


  

    echo "db - $db<br>";
    echo "adk - $adk<br>";
    echo "adn - $adn<br>";
    echo "reporting_data - $reporting_data<br>";

    if(!$db || !$adk || !$adn || !$reporting_data){

        $subject = "Platforms DB - ALERT - ".date('Y-m-d');
        $to = 'quinn.work24@gmail.com';
        $message = '<html><body>';
        $message .= '<h1 style="color:#000;">Hi guys!</h1>';
        if(!$db){ $message .=  '<p style="color:#f40;font-size:18px;">#1 FAILED DB Connect on platforms </p>';}
        if(!$adk){ $message .=  '<p style="color:#f40;font-size:18px;">#4FAILED Check connection to ADK </p>';}
        if(!$adn){ $message .=  '<p style="color:#f40;font-size:18px;">#5 FAILED Check connection to ADN </p>';}
        if(!$reporting_data){ $message .=  '<p style="color:#f40;font-size:18px;">#3 FAILED Reporting Data does not exist for the current day  </p>';}

        $message .= '</body></html>';
        echo $message;
        send_email($to,$subject,$message);

    }else{

        $subject = "Platforms Daily Health OK - ".date('Y-m-d');
        $to = 'quinn.work24@gmail.com';
        $message = '<html><body>';
        $message .= '<h1 style="color:#000;">Hi guys!</h1>';
        $message .= '<p style="color:#080;font-size:18px;">All health checks passed at '.date('Y-m-d h:i:s').' </p>';
        $message .= '</body></html>';
        echo $message;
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
    // echo $sql;
    $countQuery = mysql_query($sql);
    return $id = mysql_insert_id();;
}


function createCustomDescription($string) {
    $strArray = preg_split( '/(\.|!|\?)/', $string);
    $custom_desc = $strArray[0].'.';
    // $custom_desc .= $strArray[1].'.';

    return htmlspecialchars($custom_desc);
}

function send_email($to,$subject,$message){


     
    // To send HTML mail, the Content-type header must be set
    $headers  = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
     
    // Create email headers
    // $headers .=  'X-Mailer: PHP/' . phpversion();
     
    // Compose a simple HTML email message
    $message = '<html><body>';
    $message .= '<h1 style="color:#f40;">Hi Jane!</h1>';
    $message .= '<p style="color:#080;font-size:18px;">Will you marry me?</p>';
    $message .= '</body></html>';
     
    // Sending email
    if(mail($to, $subject, $message, $headers)){
        echo 'Your mail has been sent successfully.';
    } else{
        echo 'Unable to send email. Please try again.';
    }

    // mail("fabricio@yeesshh.com", "error deleting Light Stats - $strDateAggregate", "Error inserting/updating feeds description: $sqlDelete" );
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





// @xander update for this task


// check_2 : As the login works with cookies, So we can't read the cookies of the other user. Also we don't have something like last_login_at that we can use to achieve this check. Please let me know how you want to proceed from here?
// check_3 : We need Fab here to mention the tables, I remind few but not all. Can you please ask him for the table names.
// check_4



// // DEFINE SOME VARIABLE TO USE IN SCRIPT
// $daysBack = 2;
// //$daysBack = 5;
// if(isset($_GET["daysBack"])){
// 	$daysBack = (int)@$_GET["daysBack"];
// }

// //$remotefeed_id = 6;
// $remotefeed_id = 1;
// $strDateAggregate = date('Y-m-d', strtotime('-'.$daysBack.' days'));
// $sqlAggregateStats = "";
// $created_at = time();

// // we get the net impressions and revenue from our "external campaigns"
// $sql = "SELECT country, sum(net_impressions) net_impressions, sum(net_revenue) net_revenue from remote_feed_imported_stats where remotefeed_id = '{$remotefeed_id}' and feed_date = '{$strDateAggregate}' group by country ";

// $viewsData = mysql_query($sql);
// echo $sql;
// //die;


// //now we will proceed to insert this net renvue and net impressions into our stats table
// //QA query: SELECT sum(impressions), sum(rpm), sum(net_impressions), sum(net_revenue), country FROM `views_total` WHERE date = 20191020 and campaign = 26 group by country ORDER BY `sum(rpm)` DESC
// //the expected result from QA is that the views_total.net_revenue and views_total.net_impressions are lower than that the views_total.rpm and views_total.impressions repectively
// $strDateAggregate = str_replace("-", "", $strDateAggregate);

// while($eachRow=mysql_fetch_assoc($viewsData)){
//     $sqlAggregateStats.= " ('{$strDateAggregate}', 'DATA_CORRECTION','".$eachRow["country"]."', '".$eachRow["net_impressions"]."', '".$eachRow["net_revenue"]."', '{$remotefeed_id}', '{$created_at}'),";
// }

// if($sqlAggregateStats != ""){
// 	//first we delete any previously aggregated data
//     $sqlDeleteStats = "delete from views_total_adn where date = '{$strDateAggregate}' AND domain = 'DATA_CORRECTION' AND campaign = '{$remotefeed_id}';";
//     echo "<br>$sqlAggregateStats<br>";
//     mysql_query($sqlDeleteStats);


//     $sqlAggregateStats = "insert into views_total_adn (date, domain, country, net_impressions, net_revenue, campaign, created_at) values "  .rtrim($sqlAggregateStats, ","). ";";
//     echo "<br>$sqlAggregateStats<br>";
//     mysql_query($sqlAggregateStats);
//     //echo $result;
// }else{
//     die("nothing to do");
// }





// $sqlAggregateStats = null;