<?

	// CRON JOB TO RESTART THE CAMPAIGNS THAT STOPS BY DAILY CAPPING LIMITS CRON, RUNS EVERY DAY ONCE AT 0:00

	error_reporting(0);
	date_default_timezone_set('America/Los_Angeles');
	require_once '_admz/helper.php';

	$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

	mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
	mysql_select_db("$db_name")or die("cannot select DB");

	$ip = get_client_ip();

	// mysql_query("UPDATE `campaigns` SET `status`='Active',  `daily_limit_cross` = 0, `last_user_edit`='Cron crc', `last_user_ip` = '$ip'  WHERE `daily_limit_cross`=1 AND `status` = 'Out of funds' AND `budget` > 0    ");

	mysql_query("UPDATE `campaigns` SET `status`='Active',  `daily_limit_cross` = 0, `last_user_edit`='Cron crc', `last_user_ip` = '$ip'  WHERE `daily_limit_cross`=1 AND (`status` = 'Out of funds' OR status = 'Daily Impression Cap Reached' OR status = 'Daily Budget Cap Reached' ) ");

	// mysql_query("UPDATE `campaigns` SET  `last_user_edit`='Cron', `last_user_ip` = '$ip'  WHERE `daily_limit_cross`=1 AND `status` = 'Out of funds' AND `budget` > 0   AND `id` = 59693  ");

	echo "K";
	

?>