<?php

function calculateSubidList($campaignId) {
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

//    $publishersubidcampaigns = explode(",", $publishersubidcampaigns);

    $arDataResponse = [
        'allSubidList' => $allSubid,
        'blackOrWhiteSubidList' => $blackOrWhiteSubid,
        'errorDuplicateSubidList' => errorDuplicated,
        'errorMalformedSubidList' => $errorMalformed,
        'errorNotBlackWhiteSubidList' => $errorNotBlackWhite,
        'arSubidResponseList' => $arSubidResponseList,
    ];
    return $arDataResponse;
}