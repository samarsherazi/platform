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

$campaignId = $id=(int)$_REQUEST['cid'];
$bid=number_format($_REQUEST['bid'], 2);
if($id<'1'){ die(); }
if($bid<'0'){ die(); }

$strJSON = "";

$isAdminUser = ($user_details['usertype'] == 'admin');
if (!$isAdminUser) $extra_condition = " AND `username`='$username' ";

$query = "SELECT * FROM `campaigns` WHERE `id`='{$campaignId}' {$extra_condition} ";
$arCampaign = mysql_fetch_assoc(mysql_query($query));
if (!$arCampaign) throw new Exception('Bad request', 400);

$uniqueId = isset($_GET['uniqueId']) ? $_GET['uniqueId'] : false;

session_start();
$lastInserted = isset($_SESSION['lastInsertedSubidSpecialization']) ? $_SESSION['lastInsertedSubidSpecialization'] : false;
if ($lastInserted) $arLastInserted = json_decode($lastInserted, true);
else $arLastInserted = false;

$arList = [];
if ($arLastInserted && $arLastInserted['uniqueId'] == $uniqueId) {
    $arLastInserted = isset($arLastInserted['sList']) ? $arLastInserted['sList'] : [];
    $arLastInserted = json_decode($arLastInserted, true);

    foreach ($arLastInserted as $arItem) {
        $arList[] = [
            'bid_adjustment' => $arItem['bidAdjustment'],
            'publisher_id' => $arItem['publisherId'],
            'publisher_subid' => $arItem['subid'],
        ];
    }
} else {
    $pubs_sql = "SELECT * from campaign_publisher_subids where campaign_id = {$campaignId} AND publisher_subid != '*' AND  publisher_id != '*' AND bid_adjustment != '0' AND bid_adjustment != '100'";
    $result = mysql_query($pubs_sql);

    $bid = $arCampaign['cpm'];
    if ($arCampaign['ad_format'] == 116) $bid /= 1000;
    while ($row = mysql_fetch_assoc($result)) {
        $arList[] = [
            'bid_adjustment' => $row['bid_adjustment'],
            'publisher_id' => $row['publisher_id'],
            'publisher_subid' => $row['publisher_subid'],
        ];
    }
}

$bid = $arCampaign['cpm'];
if ($arCampaign['ad_format'] == 116) $bid /= 1000;
foreach ($arList as $arItem) {
    $BidAdjustment = $arItem['bid_adjustment'];
    $CalculatedBid = ($bid * $BidAdjustment)/100;
    $strJSON.= '{"ID":"'.$arItem['publisher_id' ]."@".trim(preg_replace('/\s\s+/', '', $arItem['publisher_subid'])).'","PublisherID":"'.trim(preg_replace('/\s\s+/', '', $arItem['publisher_id'])).'","PublisherSubID":"'.trim(preg_replace('/\s\s+/', '', $arItem['publisher_subid'])).'","Enabled":"1","BidAdjustment":"'.$BidAdjustment.'","CalculatedBid":"'.number_format($CalculatedBid,2).'"},';
}

$strJSON = rtrim($strJSON, ",");
?>([<?php echo $strJSON;?>])