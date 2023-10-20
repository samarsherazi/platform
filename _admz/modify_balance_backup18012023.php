<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: ../logout.php'); die(); }
//if($q[username]!='tgves' && $q[username]!='t.bogdan') { header('location: ../logout.php'); die(); }
if($q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($q[status]=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");
$ref = $_SERVER['HTTP_REFERER'];




$publisher = $_REQUEST['id'];
$pub = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `id`='$publisher'"));

if($publisher!='' && $pub[id]!=''){

$a = mysql_fetch_assoc(mysql_query("SELECT SUM(`cpm`) AS `mm` FROM `views_total` WHERE `publisher`='$pub[id]' AND `paid`='0'"));
$reward = $a[mm]*0.80;
mysql_query("UPDATE `users` SET `pending_money`=`pending_money`-'$a[mm]', `money`=`money`+'$reward' WHERE `id`='$pub[id]'");
mysql_query("UPDATE `views` SET `paid`='1' WHERE `publisher`='$pub[id]'");

}

header('location: '.$ref.'');

?>