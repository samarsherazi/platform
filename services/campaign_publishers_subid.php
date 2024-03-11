<?php 
header('Cache-Control: private');
//header('Content-Length: 2495');
header('Content-Type: application/x-javascript; charset=utf-8');
header('Access-Control-Allow-Headers: accept, x-requested-with');
header('Access-Control-Allow-Methods: GET,OPTIONS');
echo $_GET["callback"];
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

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