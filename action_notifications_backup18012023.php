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

$id = $_REQUEST['id'];

if($id == (int)$id) { mysql_query("UPDATE `notifications` SET `status`='0' WHERE `id`='$id' AND `username`='$user'"); }
if($id == 'all') { mysql_query("UPDATE `notifications` SET `status`='0' WHERE `username`='$user'"); }

?>