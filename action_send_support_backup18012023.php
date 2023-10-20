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
if($q[status]=='ChatBan'){ die(); }


$inp = htmlspecialchars(strip_tags($_REQUEST['inp']),ENT_QUOTES);

if(strlen($inp)>'1'){ 
mysql_query("INSERT INTO `support` VALUES('','$user','myDSP','$inp')");
mysql_query("INSERT IGNORE INTO `supportadmin` VALUES('','$user')");
}

?>