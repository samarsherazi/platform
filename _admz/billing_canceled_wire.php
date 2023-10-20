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
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `transactions_wire` WHERE `id`='$cid'"));

if($f[username]=='') { header('location: '.$ref.''); die(); }

$gu = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]'"));

mysql_query("UPDATE `transactions_wire` SET `status`='Canceled' WHERE `id`='$cid'");
mysql_query("UPDATE `users` SET `money`=`money`+'$f[amount]' WHERE `username`='$f[username]'");

$time = time();
mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$f[username]','Withdraw status','Your wire transfer withdraw request has been canceled. The amount you requested for withdrawal has been returned to your account.','info','$time','1')");


$text = '
Your wire transfer withdraw request has been canceled. The amount you requested for withdrawal has been returned to your account.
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
mail($gu[email],'mydsp.yeesshh.com Withdraw Status',$text,$headers);



header('location: '.$ref.'');
?>