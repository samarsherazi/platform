<?php
// die();
    // ini_set('display_startup_errors',1);
    // ini_set('display_errors',1);
    // ini_set('max_execution_time', 0); 
    // error_reporting(-1);

    require_once 'config.php';


    echo "START:".date("H:i:s")."<br>";

    $date =  (date("Ymd", strtotime("-30 day")));
    $expiredPosts = mysql_query("SELECT * FROM `postback` WHERE `date` < '$date'");

    while($row=mysql_fetch_assoc($expiredPosts)){
        mysql_query("DELETE FROM `postback` WHERE `id` = '$row[id]'");
    }
    
    echo "END:".date("H:i:s")."<br>"; exit;
