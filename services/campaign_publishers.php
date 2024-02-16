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
$cat=$_REQUEST['cat'];
$type=$_REQUEST['type'];	
if($id<'1'){ die(); }
if($bid<'0'){ die(); }

$strJSON = "";

// $pubs_sql = "SELECT p.*, cp.bid_adjustment FROM `publishers` p left JOIN campaign_publisher cp on p.id = cp.publisher_id and cp.campaign_id = {$id} WHERE p.`status`='active'";

if($type == 'campaign_publisher'){
	$pubs_sql = "SELECT * from campaign_publisher_subids where campaign_id = {$id}  AND  publisher_id != '*' AND  publisher_subid = '*' AND bid_adjustment != '0' AND bid_adjustment != '100' ";
	$result = mysql_query($pubs_sql);

	while ($row = mysql_fetch_assoc($result)) {
		$BidAdjustment = $row[bid_adjustment];
		$CalculatedBid = ($bid * $BidAdjustment)/100;
	    $strJSON.= '{"PublisherID":"'.$row[publisher_id].'","PublisherID":"'.$row[publisher_id].'","Enabled":"1","BidAdjustment":"'.$BidAdjustment.'","CalculatedBid":"'.number_format($CalculatedBid,2).'"},';
	}
}else if($type == 'category_publisher'){




	$result = mysql_query("SELECT p.*, cp.bid_adjustment FROM `publisher_categories` p left JOIN campaign_publisher_subids cp on p.publiser_id = cp.publisher_id and cp.campaign_id = {$id} WHERE p.`category_id` IN(".$cat.") GROUP BY p.`publiser_id`");


	 // echo "SELECT p.*, cp.bid_adjustment FROM `publisher_categories` p left JOIN campaign_publisher cp on p.publiser_id = cp.publisher_id and cp.campaign_id = {$id} WHERE p.`category_id` IN(".$cat.") GROUP BY p.`publiser_id`";exit;

	// echo "SELECT .*, cp.bid_adjustment FROM `publisher_categories` p left JOIN campaign_publisher cp on p.id = cp.publisher_id and cp.campaign_id = {$id} WHERE p.`category_id` IN(".$cat.") GROUP BY p.`publiser_id`";exit;
	// $pubs_sql = "SELECT p.*, cp.bid_adjustment FROM `publishers` p left JOIN campaign_publisher cp on p.id = cp.publisher_id and cp.campaign_id = {$id} WHERE p.`status`='active'";
	// $result = mysql_query($pubs_sql);

	while ($row = mysql_fetch_assoc($result)) {



		if(is_null($row[bid_adjustment])){ $BidAdjustment = 100; $isEnabled = 0;}else{ $BidAdjustment = $row[bid_adjustment]; $isEnabled = 1;}
		$CalculatedBid = ($bid * $BidAdjustment)/100;

	    $strJSON.= '{"PublisherID":'.$row[publiser_id].',"Enabled":"'.$isEnabled.'","BidAdjustment":"'.$BidAdjustment.'","CalculatedBid":"'.number_format($CalculatedBid,2).'"},';
	}
}else {

	$pubs_sql = "SELECT p.*, cp.bid_adjustment FROM `publishers` p left JOIN campaign_publisher_subids cp on p.id = cp.publisher_id and cp.campaign_id = {$id} WHERE p.`status`='active' AND bid_adjustment != '0' AND bid_adjustment != '100'";
	$result = mysql_query($pubs_sql);

	while ($row = mysql_fetch_assoc($result)) {

		// print_r($row);exit;

		if(is_null($row[bid_adjustment])){ $BidAdjustment = 100; $isEnabled = 0;}else{ $BidAdjustment = $row[bid_adjustment]; $isEnabled = 1;}
		$CalculatedBid = ($bid * $BidAdjustment)/100;
	    $strJSON.= '{"PublisherID":'.$row[id].',"Enabled":"'.$isEnabled.'","BidAdjustment":"'.$BidAdjustment.'","CalculatedBid":"'.number_format($CalculatedBid,2).'"},';
	}
}

$strJSON = rtrim($strJSON, ",");
?>([<?php echo $strJSON;?>])