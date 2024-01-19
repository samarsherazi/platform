<?
// die();
error_reporting(0);
date_default_timezone_set('America/Los_Angeles');

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");

mysql_query("TRUNCATE TABLE `blockedip_pub`");
mysql_query("TRUNCATE TABLE `views_today`");
mysql_query("TRUNCATE TABLE `views_today_adn`");
mysql_query("TRUNCATE TABLE `views_check_adn`");
mysql_query("TRUNCATE TABLE `views_campaigns`");
mysql_query("TRUNCATE TABLE `views_track`");
mysql_query("TRUNCATE TABLE `views_proxy`");
//mysql_query("UPDATE `campaigns` SET `imp`='0',`today_spent`='0',`today_impressions`='0'");
mysql_query("UPDATE `websites` SET `imp`='0'");

$update=mysql_query("UPDATE `campaigns` SET `imp`='0',`today_spent`='0',`today_impressions`='0'");

if( $update === true ) {
    
  
    $myfile =  fopen(__DIR__.'/logs/crondaily.log', 'a');
    fwrite($myfile, "####################################################### _cron_daily #######################################################\n\r");
    fwrite($myfile, "\n\r");
    fwrite($myfile, "UPDATE `campaigns` SET `imp`='0',`today_spent`='0',`today_impressions`='0'");
    fwrite($myfile, "\n\r");
    fwrite($myfile, print_r($update,true));
    fwrite($myfile, "\n\r");
    fwrite($myfile, "####################################################### _cron_daily ENDS HERE #######################################################\n\r");
    fwrite($myfile, "\n\r");
    fclose($myfile);
 }


/**/
$stdate_raw = date("Ymd", strtotime( '-7 days' ));
$stdate = date("Ymd", strtotime( '-365 days' ));
$stdate_total = date("Ymd", strtotime( '-738 days' )); //365 * 2 + 8 (8 day buffer in case we need to revert to old data)
$stdate_total_light = date("Ymd", strtotime( '-180 days' )); //365 * 2 + 8 (8 day buffer in case we need to revert to old data)
/**/
mysql_query("DELETE FROM `views_adn` WHERE `date`<'$stdate_raw'");
mysql_query("DELETE FROM `views_check` WHERE id NOT IN ( SELECT id FROM ( SELECT id FROM `views_check` ORDER BY id DESC LIMIT 4000000 ) foo )") or die('error delete');

/**/
mysql_query("DELETE FROM `views_advertiser` WHERE `date`<'$stdate' limit 3000000");
mysql_query("DELETE FROM `views_total_adn` WHERE `date`<'$stdate_total' limit 3000000");
mysql_query("DELETE FROM `views_total_light_adn` WHERE `date`<'$stdate_total_light' limit 3000000");


?>
