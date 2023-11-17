<?
die();
	// CRON JOB TO RESTART THE CAMPAIGNS THAT STOPS BY ADVERTISER LIMITS REACH CRON, RUNS EVERY DAY ONCE AT 0:00

	error_reporting(0);
	date_default_timezone_set('America/Los_Angeles');
	require_once '_admz/helper.php';

	$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

	mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
	mysql_select_db("$db_name")or die("cannot select DB");



	
	$campQuery = mysql_query("SELECT c.id FROM `campaigns` c LEFT JOIN users u ON u.username = c.username WHERE c.advertiser_limit_cross = 1 AND u.money > 0 ");

	while ($row = mysql_fetch_assoc($campQuery)) {
		mysql_query("UPDATE `campaigns` SET `status`='Active',  `advertiser_limit_cross` = 0 WHERE   id = '$row[id]'   ");
		saveCampaignHistory("Cron crcaf",$row['id']);
	}

		$filepath="logs/adver_funds.log";
	$myfile = fopen($filepath, "a");
	fwrite($myfile, "####################################################### Response #######################################################\n\r");
	fwrite($myfile, "\n\r");
	fwrite($myfile, print_r(error_reporting(0),true));
	fwrite($myfile, "\n\r");
	fclose($myfile);



	echo "K";
	

?>