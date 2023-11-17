<?
require_once 'config.php';


$sid = $_REQUEST['sid'];
$cc = $_REQUEST['cc'];
$earn = $_REQUEST['earn'];
$stdate = date("Ymd");
$sthour = date("H");

$website = mysql_fetch_assoc(mysql_query("SELECT * FROM `websites` WHERE `id`='$sid'"));
if($website[username]=='') { die("1"); }

$publisher = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$website[username]'"));
if($publisher[id]==''){ die("2"); }

if($earn<'0.01'){ die("3"); }

$finalbid = $earn * 0.8;

$cc = explode("-",$cc);
$campaign = $cc[0];
$country = $cc[1];
$category = $cc[2];
$browser = $cc[3];
$os = $cc[4];
$origin = $cc[5];



mysql_query("INSERT INTO `views` VALUES('','$stdate','$publisher[id]','1','$sid','$campaign','$country','$category','$browser','$os','$origin','$finalbid','0')");
mysql_query("INSERT INTO `views_total` VALUES('','$stdate','$publisher[id]','1','$sid','$campaign','$country','$category','$browser','$os','$origin','$finalbid','0')");
mysql_query("INSERT INTO `views_advertiser` VALUES('','$stdate','$publisher[id]','1','$sid','$campaign','$country','$category','$browser','$os','$origin','$finalbid','0')");

mysql_query("UPDATE `users` SET `pending_money`=`pending_money`+'$finalbid' WHERE `id`='$publisher[id]'");


?>ok