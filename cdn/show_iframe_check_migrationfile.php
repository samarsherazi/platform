<?
require_once 'config_migrationfile.php';

$pid = (int)$_REQUEST['pid'];
if($pid=='0'){ die(); }
$sid = (int)$_REQUEST['sid'];
if($sid=='0'){ die(); }
$ref = $_REQUEST['ref'];

mysql_query("INSERT IGNORE INTO `views_iframe` VALUES('','$pid','$sid','$ref','1')");

?>