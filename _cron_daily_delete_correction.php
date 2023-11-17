<?php

error_reporting(0);
date_default_timezone_set('America/Los_Angeles');

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");

/**/
$stdate_raw = date("Ymd", strtotime( '-3 days' ));
$stdate = date("Ymd", strtotime( '-140 days' ));
$stdate_total_light = date("Ymd", strtotime( '-14 days' )); //365 * 2 + 8 (8 day buffer in case we need to revert to old data)
/**/

echo "DELETE FROM `views_correction` WHERE `date`<='$stdate_total_light'  limit 1000000 \n\r";

mysql_query("DELETE FROM `views_correction` WHERE `date`<='$stdate_total_light'  limit 1000000");

echo "DELETE FROM `views_correction_total` WHERE `date`<='$stdate_total_light'  limit 1000000 \n\r";

mysql_query("DELETE FROM `views_correction_total` WHERE `date`<='$stdate_total_light'  limit 1000000");

echo "DELETE FROM `views_correction_advertiser` WHERE `date`<='$stdate_total_light'  limit 1000000\n\r";

mysql_query("DELETE FROM `views_correction_advertiser` WHERE `date`<='$stdate_total_light'  limit 1000000");

?>
