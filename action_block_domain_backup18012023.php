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

$d=(int)$_REQUEST['d'];
$c=(int)$_REQUEST['c'];

$cfetch = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$c' AND `username`='$q[username]'"));
if($cfetch[id]==''){ die(); }

$arr = explode(";",$cfetch[blocked]);

if(in_array($d,$arr)){
$nvar = $d.';';
$fvar = str_replace($nvar,"",$cfetch[blocked]);
mysql_query("UPDATE `campaigns` SET `blocked`='$fvar' WHERE `id`='$c'");
} else {
$nvar = $d.';';
$fvar = $cfetch[blocked].$nvar;
mysql_query("UPDATE `campaigns` SET `blocked`='$fvar' WHERE `id`='$c'");
}
?>