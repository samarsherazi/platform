<?
// die();
error_reporting(0);
date_default_timezone_set('America/Los_Angeles');

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");

//mysql_query("TRUNCATE TA<?
error_reporting(0);
date_default_timezone_set('America/Los_Angeles');

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");


$viewsData = mysql_fetch_assoc(mysql_query("SELECT `date` FROM `views_adn` ORDER BY `id` DESC LIMIT 0,1"));
$lastdate = $viewsData['date'];

// DEFINE SOME VARIABLE TO USE IN SCRIPT
$stdate_raw_str = strtotime("$lastdate"." -5 days");
echo $stdate_raw = date('Ymd', $stdate_raw_str);


$stdate_raw_str1 = strtotime("$lastdate"." -738 days");
$stdate_total = date('Ymd', $stdate_raw_str1);



$stdate_raw_str2 = strtotime("$lastdate"." -120 days");
$stdate_total_light = date('Ymd', $stdate_raw_str2);

echo "DELETE FROM `views_adn` WHERE `date`<'$stdate_raw'";
/**/
$delete = mysql_query("DELETE FROM `views_adn` WHERE `date`<'$stdate_raw' limit 500000");

mysql_query("DELETE FROM `views_check_adn` WHERE id NOT IN ( SELECT id FROM ( SELECT id FROM `views_check_adn` ORDER BY id DESC LIMIT 4000000 ) foo )") or die('error delete');

/**/
//mysql_query("DELETE FROM `views_advertiser` WHERE `date`<'$stdate' limit 3000000");
mysql_query("DELETE FROM `views_total_adn` WHERE `date`<'$stdate_total' limit 3000000");
mysql_query("DELETE FROM `views_total_light_adn` WHERE `date`<'$stdate_total_light' limit 3000000");
echo "done";


?>