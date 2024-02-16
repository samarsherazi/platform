<?php 
header('Cache-Control: private');
//header('Content-Length: 2495');
header('Content-Type: application/x-javascript; charset=utf-8');
header('Access-Control-Allow-Headers: accept, x-requested-with');
header('Access-Control-Allow-Methods: GET,OPTIONS');
echo $_GET["callback"];
require_once '../config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: logout.php'); die(); }
if($p[id]=='') { header('location: account_just_registered.php'); die(); }
if($q[status]=='Banned') { header('location: logout.php'); die(); }
$id=(int)$_REQUEST['cid'];
$bid=number_format($_REQUEST['bid'], 2);
if($id<'1'){ die(); }
if($bid<'0'){ die(); }

$strJSON = "";

$pubs_sql = "SELECT * from campaign_publisher_subids where campaign_id = {$id} AND publisher_subid != '*' AND  publisher_id != '*' AND bid_adjustment != '0' AND bid_adjustment != '100'";
$result = mysql_query($pubs_sql);

while ($row = mysql_fetch_assoc($result)) {
	$BidAdjustment = $row[bid_adjustment];
	$CalculatedBid = ($bid * $BidAdjustment)/100;
   $strJSON.= '{"ID":"'.$row[publisher_id ]."@".trim(preg_replace('/\s\s+/', '', $row[publisher_subid])).'","PublisherID":"'.trim(preg_replace('/\s\s+/', '', $row[publisher_id])).'","PublisherSubID":"'.trim(preg_replace('/\s\s+/', '', $row[publisher_subid])).'","Enabled":"1","BidAdjustment":"'.$BidAdjustment.'","CalculatedBid":"'.number_format($CalculatedBid,2).'"},';

   /*   $strJSON.= '{"PublisherID":"'.$row[publisher_subid].'","PublisherSubID":"'.$row[publisher_subid].'","Enabled":"1","BidAdjustment":"'.$BidAdjustment.'","CalculatedBid":"'.number_format($CalculatedBid,2).'"},';*/
}
$strJSON = rtrim($strJSON, ",");
?>([<?php echo $strJSON;?>])