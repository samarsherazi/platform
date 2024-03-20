<?php

function calculateSubidList($campaignId) {
    $errorDuplicated = 0;
    $errorMalformed = 0;
    $errorNotBlackWhite = 0;
    $errorPublisherNotAvailable = 0;
    $arSubidResponseList = [];
    $arAvailablePublisherList = getAvailablePublisherListByCampaign($campaignId);

    $arSubidFromDb = $arPublisherFromDB = [];
    $query = "select publisher_id, publisher_subid, bid_adjustment from campaign_publisher_subids where campaign_id = {$campaignId} ";
    $oRecorsetSubid = mysql_query($query);
    while ($row = mysql_fetch_array($oRecorsetSubid)) {
        $publisherId = $row['publisher_id'];
        $subid = $row['publisher_subid'];
        $bidAdjustment = $row['bid_adjustment'];

        if ($subid == '*') {
            $arPublisherFromDB[$publisherId] = $bidAdjustment;
        } else {
            $arSubidFromDb[$publisherId][$subid] = [
                'publisher_id' => $publisherId,
                'subid' => $subid,
                'bid_adjustment' => $bidAdjustment,
                'db' => 1,
            ];
        }
    }

    $blackOrWhiteFromEdit = ($_POST['st'] == 'selectedexec') ? 0 : 1;
    $allSubidFromEdit = ($_POST['st'] == 'all') ? 1 : 0;
    $bidAdjustmentFromEdit = $blackOrWhiteFromEdit ? 100 : 0;

    $arTmp = explode("\n", $_REQUEST['publisher_subid']);
    $arTmp = array_filter($arTmp, 'trim');
    $arTmp = array_map('trim', $arTmp);
    $arTmp2 = array_unique($arTmp);
    if (count($arTmp2) != count($arTmp)) $errorDuplicated = 1;
    $arSubidFromEdit = [];
    foreach( $arTmp as $sSubidItem ) {
        if (substr($sSubidItem, 0, 7) == 'Error: ') $sSubidItem = substr($sSubidItem, 7);

        $arTmp3 = explode(".", $sSubidItem);
        if (count($arTmp3) != 2) {
            $errorMalformed = 1;
            $arSubidResponseList[$publisherId.'.'.$subid] = "Error: " . $publisherId.'.'.$subid;
            continue;
        }

        $publisherId = $arTmp3[0];
        $subid = $arTmp3[1];

        if (!in_array($publisherId, $arAvailablePublisherList)) {
            $errorPublisherNotAvailable = 1;
            $arSubidResponseList[$publisherId . '.' . $subid] = "Error: " . $publisherId . '.' . $subid;
            continue;
        }

        $arSubidFromEdit[$publisherId][$subid] = [
            'publisher_id' => $publisherId,
            'subid' => $subid,
            'bid_adjustment' => $bidAdjustmentFromEdit,
            'edit' => 1,
        ];
        $arSubidResponseList[$publisherId.'.'.$subid] = $publisherId.'.'.$subid;
    }

    $allSubid = 1;
    $blackOrWhiteSubid = 1;
    foreach( $arSubidFromEdit as $publisherId => $arSubidSubList ) {
        $isSetPublisher = isset($arPublisherFromDB[$publisherId]);
        if ($isSetPublisher) $bidAdjustmentPublisher = $arPublisherFromDB[$publisherId];
        else $bidAdjustmentPublisher = $arPublisherFromDB['*'];

        foreach ($arSubidSubList as $subid => $arSubidItem) {
            $newBidAdjustment = $arSubidItem['bid_adjustment'];
            if (($bidAdjustmentPublisher && !$newBidAdjustment) || (!$bidAdjustmentPublisher && $newBidAdjustment)) {
                // ** All ok
            } else {                        // ** Not aligned publisher and subid.
                $errorNotBlackWhite = 1;
                unset($arSubidFromEdit[$publisherId][$subid]);
                $arSubidResponseList[$publisherId.'.'.$subid] = "Error: " . $publisherId.'.'.$subid;
                continue;
            }
        }

        if (empty($arSubidFromEdit[$publisherId])) unset($arSubidFromEdit[$publisherId]);
    }

    foreach( $arSubidFromDb as $publisherId => $arSubidSubList ) {
        foreach ($arSubidSubList as $subid => $arSubidItem) {
            if ($subid == '*') continue;

            if (!isset($arSubidFromEdit[$publisherId][$subid])) {
                $query = "delete from campaign_publisher_subids where campaign_id = {$campaignId} and publisher_id = {$publisherId} and publisher_subid = '{$subid}' ";
                mysql_query($query);
            } else {
                $oldBidAdjustment = $arSubidFromDb[$publisherId][$subid]['bid_adjustment'];
                $newBidAdjustment = $arSubidFromEdit[$publisherId][$subid]['bid_adjustment'];
                if ($oldBidAdjustment != $newBidAdjustment) {
                    $query = "update campaign_publisher_subids set bid_adjustment = {$newBidAdjustment} where campaign_id = {$campaignId} and publisher_id = {$publisherId} and publisher_subid = '{$subid}' ";
                    mysql_query($query);
                }
                unset($arSubidFromEdit[$publisherId][$subid]);
            }
        }
        if (empty($arSubidFromEdit[$publisherId])) unset($arSubidFromEdit[$publisherId]);
    }

    foreach( $arSubidFromEdit as $publisherId => $arSubidSubList ) {
        foreach ($arSubidSubList as $subid => $arSubidItem) {
            $newBidAdjustment = $arSubidFromEdit[$publisherId][$subid]['bid_adjustment'];
            $query = "insert into campaign_publisher_subids (campaign_id, publisher_id, publisher_subid, bid_adjustment, date_created, date_updated) 
                        values ('{$campaignId}', '{$publisherId}', '{$subid}', '{$newBidAdjustment}', now(), now()) ";
            mysql_query($query);
        }
    }

    $arDataResponse = [
        'allSubidList' => $allSubid,
        'blackOrWhiteSubidList' => $blackOrWhiteSubid,
        'errorDuplicateSubidList' => $errorDuplicated,
        'errorMalformedSubidList' => $errorMalformed,
        'errorPublisherNotAvailable' => $errorPublisherNotAvailable,
        'errorNotBlackWhiteSubidList' => $errorNotBlackWhite,
        'arSubidResponseList' => $arSubidResponseList,
    ];
    return $arDataResponse;
}

function getAvailablePublisherListByCampaign( $campaignId ) {
    $arPublisherList = [];
    $pubs_sql = "select pc.publiser_id as publisher_id
                        from campaign_sub_categories csc, publisher_categories pc
                        where csc.campaign_id = {$campaignId}
                          and csc.category_id = pc.category_id
                          and csc.specialization = 100
                        group by pc.publiser_id ";
    $oRecorset = mysql_query($pubs_sql);
    while ($row = mysql_fetch_assoc($oRecorset)) {
        $publisherId = $row['publisher_id'];
        $arPublisherList[$publisherId] = $publisherId;
    }

    return $arPublisherList;
}