<?
die();
error_reporting(1);
date_default_timezone_set('America/Los_Angeles');

//echo "sapi:".php_sapi_name();
/*
if(php_sapi_name() == "cli") {
    //In cli-mode
} else {
    //Not in cli-mode
	http_response_code(403);
	die('Forbidden');
}
/**/

$curl = curl_init();
//curl_setopt ($curl, CURLOPT_URL, "https://special.fetchit.site/ysh_api/admin.php?type=get&option=pubs&format=json");
curl_setopt ($curl, CURLOPT_URL, "http://sys.fetchit.site/nfUqjglOxccOmQWArmDGjxvvJCYVkt77Ns29HL2wmM73NbhjM3/summarized"); //new endpoint from ADN
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

$pub_result = curl_exec ($curl);
curl_close ($curl);

$adexchangeid = 2;
$sql = "";$str_error=""; $sql_counter = 0;$query_counter = 0;$sql_array = array();
$adexchange_name = "ADN";

$arr_result = json_decode($pub_result, true);

// date => publisher_id=>advertiser_id=>campaign_id

echo "date;pubfeed_id;advertiser_id;campaign_id;impressions;revenue;cost;\n";
foreach ($arr_result["summary"] as $each_date => $date_array) {
	foreach ($date_array as $pubfeed_id => $advertiser_array) {
		foreach ($advertiser_array as $advertiser_id => $campaign_array) {
			foreach ($campaign_array as $campaign_id => $campaign_array) {
		        //$allow_adult = ($each_pubfeed["allow_adult"] == "No" ? 0 : 1);
		        $impressions = $campaign_array["impressions"];
		        $revenue = $campaign_array["total_revenue"];
		        $cost = $campaign_array["publisher_revenue"];

				echo "$each_date;$pubfeed_id;$advertiser_id;$campaign_id;$impressions;$revenue;$cost;\n";

	        }
		}
	}
}

?>
