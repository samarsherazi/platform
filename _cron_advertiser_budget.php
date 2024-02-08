<?

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('America/Los_Angeles');
require_once 'function.php';
require_once '_admz/helper.php';
$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");
$str_error = "";
$ip = get_client_ip();

/*
We are going to fetch all the campaings where the advertiser has ran out of budget FG

Conditions:
- money <= 0

*/

$selectQuery1 = mysql_query("SELECT * FROM campaigns where username IN ( 
	SELECT username FROM `users` WHERE money <= 
	0 ) and  status <> 'Pending' and status <> 'Out of 
	funds' and status <> 'Daily Budget Cap Reached' 
	and status <> 'Daily Impression Cap Reached' and 
	status <> 'Advertiser Budget Reached' and 
	status <> 'Campaign Budget Reached' ",$link);
//$email_content = getEmailContent('campaign_approved');

while ($row = mysql_fetch_assoc($selectQuery1)) {	

	$sql = "update campaigns set `advertiser_limit_cross`= 1, `status` = 'Advertiser Budget Reached', `last_user_edit`='Cron cab', budget = 0  where username = '".$row["username"]."' and status = 'Active' ";
echo "$sql <br>";
	if (!$result=mysql_query($sql,$link)){
		$str_error.= "Error autopausing    campaigns: " . mysql_error($link)."\n";
	}	

}

/**/

if($str_error != ""){
	//something did no go right - alerting about it

	$to = "fabricio@yeesshh.com";
	$headers = "From: root@popeyeads.net";

	$subject = "MyDSP Error in cron for pausing campaigns when advertiser is out of funds ".date("Y-m-d H:i:s");
	$txt = "Mysql Error: $str_error \n  ";

	mail($to,$subject,$txt,$headers);

}
echo 'k';
?>