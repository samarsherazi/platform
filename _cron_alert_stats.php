<?php

ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
error_reporting(-1);

require_once 'config.php';
// echo "START:".date("H:i:s")."<br>";
// FUNCTION TO CALL API 

// GET LAST INSERTED RECORD IN VIEWS TABLE FROM DATABASE

//$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views` where date = '20191013' ORDER BY `id` DESC LIMIT 0,1"));
$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views_adn` ORDER BY `id` DESC LIMIT 0,1"));
//$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `debug_views` ORDER BY `id` DESC LIMIT 0,1"));

// DEFINE SOME VARIABLE TO USE IN SCRIPT
$last_import = $viewsData['created_at']? $viewsData['created_at'] : 0;
$current_ts = time();
$max_time_no_stats = 30 * 60; //30 minutes

//$last_import = 1560762394;

if($last_import == 0 || ($current_ts - $last_import) > $max_time_no_stats){
    //something is wrong and we haven't been able to import stats in over 30 min
    $str_body = "Current timestamp: $current_ts ".date("Y-m-d H:i:s",$current_ts)."\n";
    $str_body.= "Last import: $last_import ".date("Y-m-d H:i:s",$last_import)."\n";
    $str_body.= "Difference: ".($current_ts - $last_import) ." seconds > ".(($current_ts - $last_import)/60)." minutes \n";;
    mail("fabricio@yeesshh.com", "MyDSP - Last import was done over $max_time_no_stats", $str_body);
}

//echo " time 2: $time - dt:".$data['to']." - ";


    // echo "END:".date("H:i:s")."<br>"; exit;
