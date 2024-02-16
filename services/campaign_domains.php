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

$pubs_sql = "SELECT * from campaign_domains where campaign_id = {$id}  AND  domain != '*'  AND bid_adjustment != '0' AND bid_adjustment != '100'";
$result = mysql_query($pubs_sql);

	while ($row = mysql_fetch_assoc($result)) {
		if(is_null($row[bid_adjustment])){ $BidAdjustment = 100; $isEnabled = 0;}else{ $BidAdjustment = $row[bid_adjustment]; $isEnabled = 1;}
		$CalculatedBid = ($bid * $BidAdjustment)/100;
	    $strJSON.= '{  "ID":"'.trim(preg_replace('/\s\s+/', '', $row[domain])).'","DomainID":"'.trim(preg_replace('/\s\s+/', '', $row[domain])).'","Enabled":"'.$isEnabled.'","BidAdjustment":"'.$BidAdjustment.'","CalculatedBid":"'.number_format($CalculatedBid,2).'"},';
	}




$strJSON = rtrim($strJSON, ",");
?>([<?php echo $strJSON;?>])