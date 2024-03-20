<?php

function calculateSubidList($campaignId) {
    $bidAdjustmentError = 0;

    $arSubidFromDb = $arPublisherFromDB = [];
    $query = "select publisher_id, publisher_subid, bid_adjustment from campaign_publisher_subids where campaign_id = {$campaignId} and publisher_id != '*' and publisher_subid != '*' and bid_adjustment not in (0,100) ";
    $oRecorsetSubid = mysql_query($query);
    while ($row = mysql_fetch_array($oRecorsetSubid)) {
        $publisherId = $row['publisher_id'];
        $subid = $row['publisher_subid'];
        $bidAdjustment = $row['bid_adjustment'];

        $arSubidFromDb[$publisherId][$subid] = [
            'publisher_id' => $publisherId,
            'subid' => $subid,
            'bid_adjustment' => $bidAdjustment,
            'db' => 1,
        ];
    }

    $arSubidResponseList = [];
    $publishersubidcampaigns = htmlspecialchars(strip_tags($_REQUEST['publishersubidcampaigns']),ENT_QUOTES);
    $publishersubidcampaigns = ltrim(rtrim($publishersubidcampaigns, "}"), "{");
    $arPublishersubidcampaigns = explode(",", $publishersubidcampaigns);
    foreach ($arPublishersubidcampaigns as $sItem) {
        $arTmp = explode(":", $sItem);
        $arTmp2 = explode("@", str_replace('&quot;', '', $arTmp[0]));
        $publisherId = $arTmp2[0];
        $subid = $arTmp2[1];
        $bidAdjustment = (int)$arTmp[1];

        $arSubidResponseList[] = [
            'publisherId' => $publisherId,
            'subid' => $subid,
            'bidAdjustment' => $bidAdjustment,
        ];

        if (in_array($bidAdjustment, [0,100])) {
            $bidAdjustmentError = 1;
        } else {
            if (isset($arSubidFromDb[$publisherId][$subid])) {
                // ** Update
                $query = "update campaign_publisher_subids set bid_adjustment = {$bidAdjustment}, date_updated = now() where campaign_id = {$campaignId} and publisher_id = '{$publisherId}' and publisher_subid = '{$subid}' and bid_adjustment != {$bidAdjustment} ";
                mysql_query($query);
            } else {
                // ** Insert
                $query = "insert into campaign_publisher_subids (campaign_id, publisher_id, publisher_subid, bid_adjustment, date_created, date_updated) 
                            values ( {$campaignId}, '{$publisherId}', '{$subid}', {$bidAdjustment}, now(), now() )";
                mysql_query($query);
            }
        }
    }


    $arDataResponse = [
        'bidAdjustmentError' => $bidAdjustmentError,
        'arSubidResponseList' => $arSubidResponseList,
    ];
    return $arDataResponse;
}