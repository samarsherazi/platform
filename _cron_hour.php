<?

/*
error_reporting(0);
date_default_timezone_set('Europe/Bucharest');


$ho="localhost"; $ur="poplocal"; $ps="blabla5511!"; $db_name="popundertotal";
mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");


$stdate = date("Ymd", strtotime( '-7 days' ));

$a = mysql_query("SELECT `publisher`, SUM(`cpm`) AS `mm` FROM `views_adn` WHERE `date`='$stdate' AND `paid`='0' GROUP BY `publisher`");
while($row=mysql_fetch_array($a)){
$reward = $row[mm]*0.8;
mysql_query("UPDATE `users` SET `pending_money`=`pending_money`-'$row[mm]', `money`=`money`+'$reward' WHERE `id`='$row[publisher]' AND `pending_money`>'$row[mm]'");
mysql_query("UPDATE `users` SET `pending_money`='0' WHERE `pending_money`<'0'");
mysql_query("UPDATE `views_adn` SET `paid`='1' WHERE `date`='$stdate' AND `publisher`='$row[publisher]'");

}
*/
?>