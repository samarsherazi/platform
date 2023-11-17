<?
die("since id migration no longer working");
error_reporting(1);
date_default_timezone_set('America/Los_Angeles');

//echo "sapi:".php_sapi_name();

if(php_sapi_name() == "cli") {
    //In cli-mode
} else {
    //Not in cli-mode
	http_response_code(403);
	die('Forbidden');
}


$curl = curl_init();
//curl_setopt ($curl, CURLOPT_URL, "https://special.fetchit.site/ysh_api/admin.php?type=get&option=pubs&format=json");
curl_setopt ($curl, CURLOPT_URL, "http://sys.fetchit.site/nfUqjglOxccOmQWArmDGjxvvJCYVkt77Ns29HL2wmM73NbhjM3/traffic?option=pubs&format=json"); //new endpoint from ADN
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

$pub_result = curl_exec ($curl);
curl_close ($curl);

$adexchangeid = 2;
$sql = "";$str_error=""; $sql_counter = 0;$query_counter = 0;$sql_array = array();
$adexchange_name = "ADN";

$arr_result = json_decode($pub_result, true);

foreach ($arr_result as $pub_id => $pubfeed_array) {
	foreach ($pubfeed_array as $pubfeed_id => $each_pubfeed) {
        //$allow_adult = ($each_pubfeed["allow_adult"] == "No" ? 0 : 1);
        $allow_adult = $each_pubfeed["adult"];
        $status = ($each_pubfeed["status"] == "0" ? "paused" : "active");
        $compliance_level = $each_pubfeed["compliance"];
        $publisher_feed_revshare = $each_pubfeed["publisher_feed_revshare"];
        $publishername = $each_pubfeed["pubname"];
        $publisherfeedname = $each_pubfeed["feedname"];
        $adxpublisherfeedid_display = $each_pubfeed["feedkey"];

		$query_counter++;
        $sql.= "INSERT INTO `publishers` (`created_at`, `adexchangeid`, `adxpublisherid`, `adxpublisherfeedid`, `adxpublisherfeedsubid`, `adxpublisherfeedrevshre`, `complancelevel`, `allowadult`, `status`, `publishername`, `publisherfeedname`, `adxpublisherfeedid_display`, `adexchange_name`) VALUES ('".date("Y-m-d H:i:s")."', '{$adexchangeid}', '{$pub_id}', '{$pubfeed_id}', '', '{$publisher_feed_revshare}', '{$compliance_level}', '{$allow_adult}', '{$status}', '{$publishername}', '{$publisherfeedname}', '{$adxpublisherfeedid_display}', '{$adexchange_name}')
ON DUPLICATE KEY UPDATE adxpublisherfeedrevshre = '{$publisher_feed_revshare}', complancelevel = '{$compliance_level}', allowadult = '{$allow_adult}', `updated_at` = '".date("Y-m-d H:i:s")."', adxpublisherfeedid_display = '{$adxpublisherfeedid_display}', adexchange_name = '{$adexchange_name}';";
		if($query_counter > 0){
			$sql_array[$sql_counter]=$sql;
			$sql_counter++;
			$query_counter = 0;
			$sql="";
		}

	}
}

if ($sql!="")
	$sql_array[$sql_counter]=$sql;



if(sizeof($sql_array)>0){
	$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
	$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
	
	// Check connection
	if (!mysql_select_db("$db_name",$link)) {
    	$str_error.= "Failed to connect to MySQL: " . mysql_errno($link)."\n";
	}

	//first we deactivate all current pub feeds
	//$sql = "UPDATE `publishers` set status = 'paused' where `adexchangeid` = '{$adexchangeid}'";
	//if (!$result=mysql_query($sql,$link)){
	//	$str_error.= "Error pausing all feeds description: " . mysql_error($link)."\n";
	//}	

	foreach ($sql_array as $each_query) {

		if (!$result=mysql_query($each_query,$link)){
			$str_error.= "Error inserting/updating feeds description: " . mysql_error($link)."\n";
		}
	}

	mysql_close($con);

}


if(sizeof($sql_array)==0 || $str_error != ""){
	//something did no go right - alerting about it

	$to = "fabricio@yeesshh.com";
	$headers = "From: root@popeyeads.net";

	$subject = "Publisher Feed Synch Failed - Adx: PushSol";
	$txt = "Mysql Error: $str_error \n QueryArray: ".print_r($sql_array, true)." \n ";

	mail($to,$subject,$txt,$headers);

}
?>
