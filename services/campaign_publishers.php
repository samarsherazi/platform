<?php
echo $_GET["callback"];
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

$type = isset($_GET['type']) ? $_GET['type'] : 'none';
$campaignId = isset($_GET['cid']) ? $_GET['cid'] : -1;
$option = isset($_GET['option']) ? $_GET['option'] : -1;

$isAdminUser = ($user_details['usertype'] == 'admin');
if (!$isAdminUser) $extra_condition = " AND `username`='$username' ";

$query = "SELECT * FROM `campaigns` WHERE `id`='{$campaignId}' {$extra_condition} ";
$arCampaign = mysql_fetch_assoc(mysql_query($query));
if (!$arCampaign) throw new Exception('Bad request', 400);

$strJSON = "";

if($type == 'publisher_whitelisted' && in_array($option, [1,5])) {
    $arPublisher = [];
    if ($arCampaign['publishertargeting_all'] || !$arCampaign['publishertargeting']) {
        $pubs_sql = "select pc.publiser_id as publisher_id
                        from campaign_sub_categories csc, publisher_categories pc
                        where csc.campaign_id = {$campaignId}
                          and csc.category_id = pc.category_id
                          and csc.specialization = 100
                          and pc.publiser_id not in ( select cps.publisher_id from campaign_publisher_subids cps where csc.campaign_id = cps.campaign_id and cps.bid_adjustment != 100 )
                        group by pc.publiser_id ";
        $result = mysql_query($pubs_sql);
    } else {
        if ($option == 1) $filterBidAdjustment = 'and bid_adjustment = 100';
        else if ($option == 5) $filterBidAdjustment = 'and bid_adjustment > 0';

        $pubs_sql = "select publisher_id
                        from campaign_publisher_subids
                        where campaign_id = {$campaignId}
                            and publisher_id != '*'
                            and publisher_subid = '*'
                            {$filterBidAdjustment}
                        group by publisher_id ";
        $result = mysql_query($pubs_sql);
    }
    while ($row = mysql_fetch_assoc($result)) {
        $publisherId = $row['publisher_id'];
        $arPublisher[$publisherId] = $publisherId;
    }

    ksort($arPublisher);

    foreach( $arPublisher as $publisherId) {
        $strJSON.= '{"PublisherID":'.$publisherId.'},';
    }
} else if($type == 'campaign_publisher'){
	$pubs_sql = "SELECT publisher_id, bid_adjustment from campaign_publisher_subids where campaign_id = {$campaignId}  AND  publisher_id != '*' AND  publisher_subid = '*' AND bid_adjustment not in ( 0, 100 ) ";
	$result = mysql_query($pubs_sql);

    $bid = $arCampaign['cpm'];
    if ($arCampaign['ad_format'] == 116) $bid /= 1000;
    while ($row = mysql_fetch_assoc($result)) {
		$BidAdjustment = $row['bid_adjustment'];
		$CalculatedBid = ($bid * $BidAdjustment)/100;

	    $strJSON.= '{"PublisherID":"'.$row['publisher_id'].'","Enabled":"1","BidAdjustment":"'.$BidAdjustment.'","CalculatedBid":"'.number_format($CalculatedBid,2).'"},';
	}
}else if($type == 'category_publisher' && $option == 2){
    $arPublisher = [];



	$result = mysql_query("SELECT p.publiser_id, cp.bid_adjustment FROM `publisher_categories` p left JOIN campaign_publisher_subids cp on p.publiser_id = cp.publisher_id and cp.campaign_id = {$id} WHERE  p.`category_id` IN(".$cat.") GROUP BY p.`publiser_id`, cp.bid_adjustment");
	while ($row = mysql_fetch_assoc($result)) {
	    $publisherId = $row['publiser_id'];
	    if ($option == 2 && isset($arPublisher[$publisherId])) continue;
        $arPublisher[$publisherId] = $publisherId;

		if(is_null($row[bid_adjustment])){ $BidAdjustment = 100; $isEnabled = 0;}
		else{ $BidAdjustment = $row['bid_adjustment']; $isEnabled = 1;}

//		if( ($row[bid_adjustment] != 100 && $row[bid_adjustment] != 0) || $row[bid_adjustment] == null ){

		$CalculatedBid = ($bid * $BidAdjustment)/100;
	    $strJSON.= '{"PublisherID":'.$row['publiser_id'].',"Enabled":"'.$isEnabled.'","BidAdjustment":"'.$BidAdjustment.'","CalculatedBid":"'.number_format($CalculatedBid,2).'"},';
//		}
	}
}else {
    $id=(int)$_REQUEST['cid'];
    $bid=number_format($_REQUEST['bid'], 2);
    $cat=$_REQUEST['cat'];
    $type=$_REQUEST['type'];
    if($id<'1'){ die(); }
    if($bid<'0'){ die(); }

    $pubs_sql = "SELECT p.*, cp.bid_adjustment FROM `publishers` p left JOIN campaign_publisher_subids cp on p.id = cp.publisher_id and cp.campaign_id = {$id} WHERE p.`status`='active' AND bid_adjustment != '0' AND bid_adjustment != '100'";
	$result = mysql_query($pubs_sql);

	while ($row = mysql_fetch_assoc($result)) {

		if(is_null($row[bid_adjustment])){ $BidAdjustment = 100; $isEnabled = 0;}else{ $BidAdjustment = $row[bid_adjustment]; $isEnabled = 1;}
		$CalculatedBid = ($bid * $BidAdjustment)/100;
	    $strJSON.= '{"PublisherID":'.$row[id].',"Enabled":"'.$isEnabled.'","BidAdjustment":"'.$BidAdjustment.'","CalculatedBid":"'.number_format($CalculatedBid,2).'"},';
	}
}

$strJSON = rtrim($strJSON, ",");
?>([<?php echo $strJSON;?>])