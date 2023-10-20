<?

	// CRON JOB TO ADD EMAILS QUEUES ON BEFALF OF ADVERTISERS THAT DON"T HAVE TOPUP YET, RUNS EVERY MINTUTE

	ini_set('display_errors', 0); 
	//ini_set('display_startup_errors', 1); error_reporting(E_ALL);
	date_default_timezone_set('America/Los_Angeles');

	
	$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

	mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
	mysql_select_db("$db_name")or die("cannot select DB");
require_once 'function_hs_sync.php';

	$time = date('Y-m-d',strtotime('-45 days'));
	//print_r($time);


	$sql = mysql_query("SELECT u.* FROM users u LEFT JOIN user_platform_mapping upm ON upm.mydsp_user_id = u.id WHERE   u.status != 'Unverified' AND u.reg_date < '2021-02-19' AND u.reg_date > '$time'and upm.hs_synced IS NULL GROUP BY u.id LIMIT 50 ");
	echo "SELECT u.* FROM users u LEFT JOIN user_platform_mapping upm ON upm.mydsp_user_id = u.id WHERE u.status != 'Unverified' AND u.reg_date < '2021-02-19' AND u.reg_date > '$time'and upm.hs_synced IS NULL GROUP BY u.id LIMIT 50 "."<br>";
	while($row = mysql_fetch_array($sql)){
		// $id =$row['id'];

		// print_r($row);
	 	$update = mysql_query("UPDATE user_platform_mapping SET hs_synced =1 WHERE mydsp_user_id =  '$row[id]' ");
		echo "<br><br> UPDATE user_platform_mapping SET hs_synced =1 WHERE mydsp_user_id =  '$row[id]'". "<br>";
		print_r(checkCreateUpdateHubspotAccount($row['id']));
	}


	//checkCreateUpdateHubspotAccount