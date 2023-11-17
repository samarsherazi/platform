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

$cid = (int)$_REQUEST['id'];

mysql_query("UPDATE `publishers` SET `status`='paused' WHERE `id`='$cid'");

/*
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `websites` WHERE `id`='$cid'"));

if($f[title]=='') { header('location: '.$ref.''); die(); }

$gu = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]'"));

mysql_query("UPDATE `websites` SET `status`='Denied' WHERE `id`='$cid'");



$a = mysql_query("SELECT `publisher`,`domain`, SUM(`cpm`) AS `mm` FROM `views` WHERE `domain`='$f[id]' AND `paid`='0' GROUP BY `domain`");
while($row=mysql_fetch_array($a)){
mysql_query("UPDATE `users` SET `pending_money`=`pending_money`-'$row[mm]' WHERE `id`='$row[publisher]'");
mysql_query("UPDATE `views` SET `paid`='2' WHERE `domain`='$row[domain]'");
}

mysql_query("DELETE FROM `views` WHERE `domain`='$f[id]'");
mysql_query("DELETE FROM `views_total` WHERE `domain`='$f[id]'");

$time = time();
mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$f[username]','Domain status','Your domain: <b>".$f[domain]."</b> has been denied.','warning','$time','1')");


$text = '
Your domain : <b>'.$f[domain].'</b> has been denied.
<br>
<br>
----------------------<br>
This is an automated email.<br>
Please do not reply.
';

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'From: myDSP<no-reply@yeesshh.com>' . "\r\n" .
		    'Reply-To: no-reply@yeesshh.com' . "\r\n" .
		    'X-Mailer: PHP/' . phpversion();
mail($gu[email],'mydsp.yeesshh.com Domain Status',$text,$headers);

*/

header('location: '.$ref.'');
?>