<?
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ die(); }
if($_COOKIE['PuTlogged']==''){ die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { die(); }
if($p[id]=='') { die(); }
//if($_SERVER['REMOTE_ADDR']!=$q[ip]) { die(); }
if($q[status]=='Banned') { die(); }
$ref = $_SERVER['HTTP_REFERER'];

$id = (int)$_REQUEST['id'];
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `websites` WHERE `id`='$id' AND `username`='$q[username]' AND `status`='Active'"));
if($f[domain]=='') { header('location: '.$ref.''); die(); }

if($f[allow_adult]=='0') { $adult='1'; } else { $adult='0'; }

mysql_query("UPDATE `websites` SET `allow_adult`='$adult' WHERE `id`='$id'");
header('location: '.$ref.'');
?>