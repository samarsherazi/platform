<?
	// Last update 20240104 FG
	// CRON JOB TO RESTART THE CAMPAIGNS THAT STOPS BY ADVERTISER LIMITS REACH CRON, runs every 3 minutes
	// now supporting the new status values

	error_reporting(0);
	date_default_timezone_set('America/Los_Angeles');
	require_once '_admz/helper.php';

	$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

	mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
	mysql_select_db("$db_name")or die("cannot select DB");

	$campQuery = mysql_query("SELECT c.id FROM `campaigns` c LEFT JOIN users u ON u.username = c.username WHERE `advertiser_limit_cross`=1 AND u.money > 0 AND c.status IN ('Out of funds', 'Advertiser Budget Reached') AND `budget` = 0 and `campaign_budget` = '0' " ) ;

	while ($row = mysql_fetch_assoc($campQuery)) {
		$strActivate = "UPDATE `campaigns` SET `last_user_edit`='Cron restart adv funds', `status`='Paused', `daily_limit_cross` = 0, `advertiser_limit_cross` = 0 WHERE   id = '$row[id]'   ";
		//echo $strActivate;
		mysql_query($strActivate);
	}

	echo "K";
	

?>