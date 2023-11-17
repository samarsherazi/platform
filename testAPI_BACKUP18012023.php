<?php
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
error_reporting(-1);
require_once 'config.php';
echo "START:".date("H:i:s")."<br>";
// FUNCTION TO CALL API 
function CallAPI($method, $url, $data = false)
{

    $curl = curl_init();

    switch ($method)
    {
        case "POST":
            curl_setopt($curl, CURLOPT_POST, 1);

            if ($data)
                curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
            break;
        case "PUT":
            curl_setopt($curl, CURLOPT_PUT, 1);
            break;
        default:
            if ($data)
                $url = sprintf("%s?%s", $url, http_build_query($data));
    }

    // Optional Authentication:
    curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($curl, CURLOPT_USERPWD, "username:password");
	// $url = "https://special.fetchit.site/ysh_api/stats.php?from=1558509000&to=1558511992"; //22771 rows and KO, array is too big

	// echo $url;
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

    $result = curl_exec($curl);

    curl_close($curl);

    return $result;
}

// views = 51
// views_adv = 32
// views_total = 70
// views_check = 6

// mysql_query("DELETE FROM  `views` WHERE `id` > 51");
// mysql_query("DELETE FROM  `views_advertiser` WHERE `id` > 32");
// mysql_query("DELETE FROM  `views_total` WHERE `id` > 70");
// mysql_query("DELETE FROM  `views_check` WHERE `id` > 6");
// mysql_query("DELETE FROM  `views_today`");
// mysql_query("DELETE FROM  `today_copy`");
// mysql_query("DELETE FROM  `views_track`");
// exit;

// GET LAST INSERTED RECORD IN VIEWS TABLE FROM DATABASE
$viewsData = mysql_fetch_assoc(mysql_query("SELECT `created_at` FROM `views` ORDER BY `id` DESC LIMIT 0,1"));

// DEFINE SOME VARIABLE TO USE IN SCRIPT
$from = $viewsData['created_at']? : time() - (60*5);
$to = time();
$data= array();
$data['from'] = $from;
$data['to'] = $to;
$date = date('Ymd');
$url = 'https://special.fetchit.site/ysh_api/stats.php';
$views = array();


// CALL API AND GET JSON RESULT
$result =  CallAPI('GET',$url,$data);

// CONVERT JSON TO ARRAY 
$resultArray  =json_decode($result);

$views_query = "INSERT INTO `views` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`os`,`origin`,`cpm`,`paid`,`created_at`,`impression_id`) VALUES ";
$views_advertiser_query = "INSERT INTO `views_advertiser` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`os`,`origin`,`cpm`,`paid`,`impression_id`) VALUES ";
$views_total_query = "";
$views_check_query = "";
$views_today_query = "";
$views_track_query= "";


// PROCESS API DATA
foreach ($resultArray as $key => $value) {
   

    if($value->status == 0){
        $status = 2;
    }else{
        $status = $value->status;
    }

   	end($resultArray);
    if ($key === key($resultArray)){
        $views_query .= " ('$date',' $value->publisher_id','$value->advertiser_id','$value->domain','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->publisher_cost','$status','time()',' $key')"; 
		$views_advertiser_query .=  " ('$date',' $value->publisher_id','$value->advertiser_id','$value->domain','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->advertiser_cost','$status',' $key')"; 
	    $views_total_query .=  " ('$date',' $value->publisher_id','$value->advertiser_id','$value->domain','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->publisher_cost','$status','$value->advertiser_cost',' $key')"; 
	    $views_check_query.= " ('$value->ip','$value->country','$value->publisher_id','$value->domain','$value->referrer','$value->domain')";
	    $views_today_query.= " ('$value->ip','$value->subid','$value->publisher_id')";
	    $views_track_query.= " ('$value->subid','$value->country','$value->publisher_id')";
	   	
    }else{

    	$views_query .= " ('$date',' $value->publisher_id','$value->advertiser_id','$value->domain','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->publisher_cost','$status','time()',' $key'),"; 
		$views_advertiser_query .=  " ('$date',' $value->publisher_id','$value->advertiser_id','$value->domain','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->advertiser_cost','$status',' $key'),"; 
	    $views_total_query .=  " ('$date',' $value->publisher_id','$value->advertiser_id','$value->domain','$value->campaign_id','$value->country','$value->category_id','$value->browser_id','$value->os_id','4','$value->publisher_cost','$status','$value->advertiser_cost',' $key'),"; 
	    $views_check_query.= " ('$value->ip','$value->country','$value->publisher_id','$value->domain','$value->referrer','$value->domain'),";
	    $views_today_query.= " ('$value->ip','$value->subid','$value->publisher_id'),";
	    $views_track_query.= " ('$value->subid','$value->country','$value->publisher_id'),";
   	
    }
   

}

    $views_total_query_data = "INSERT INTO `views_total` (`date`,`publisher`,`advertiser`,`domain`,`campaign`,`country`,`category`,`browser`,`os`,`origin`,`cpm`,`paid`,`rpm`,`impression_id`) VALUES ".$views_total_query;
    $views_check_query_data = "INSERT INTO `views_check` (`ip`,`country`,`publisher`,`domain`,`pref`,`dref`) VALUES".$views_check_query;
    $views_today_query_data = "INSERT INTO `views_today` (`ip`,`sid`,`publisherid`) VALUES ".$views_today_query." ON DUPLICATE KEY UPDATE times = times+1";
    $views_track_query_data = "INSERT INTO `views_track` (`sid`,`cc`,`publisher`) VALUES ".$views_track_query." ON DUPLICATE KEY UPDATE imp = imp+1";
  



	mysql_query($views_total_query_data);
	mysql_query($views_check_query_data);
	mysql_query($views_today_query_data);
	mysql_query($views_track_query_data);
	mysql_query($views_query);
	mysql_query($views_advertiser_query);

    echo "END:".date("H:i:s")."<br>"; exit;
