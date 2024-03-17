<?
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

try {
    $arResponse = [ 'status' => 'Error', 'message' => '' ];

    $campaignId = isset($_POST['campaignId']) ? htmlspecialchars($_POST['campaignId'], ENT_QUOTES) : false;
    $newPublisherId = isset($_POST['publisherId']) ? htmlspecialchars($_POST['publisherId'], ENT_QUOTES) : false;
    $actionId = isset($_POST['actionId']) ? htmlspecialchars($_POST['actionId'], ENT_QUOTES) : false;
    $blackOrWhiteSelected = isset($_POST['blackOrWhiteSelected']) ? htmlspecialchars($_POST['blackOrWhiteSelected'], ENT_QUOTES) : false;
    $uniqueId = isset($_POST['uniqueId']) ? htmlspecialchars($_POST['uniqueId'], ENT_QUOTES) : false;
    if (!$campaignId || !$newPublisherId || !$actionId || !$uniqueId || ($blackOrWhiteSelected === false) ) throw new Exception('Bad request', 400);

    $isAdminUser = ($user_details['usertype'] == 'admin');
    if (!$isAdminUser) $extra_condition = " AND `username`='$username' ";

    $query = "SELECT * FROM `campaigns` WHERE `id`='{$campaignId}' {$extra_condition} ";
    $arCampaign = mysql_fetch_assoc(mysql_query($query));
    if (!$arCampaign) throw new Exception('Bad request', 400);

//    $getBySession = false;
//    if (isset($_SESSION['Edit-Campaign'])) {
//        if (isset($_SESSION['Edit-Campaign'][$uniqueId])) {
//            if (isset($_SESSION['Edit-Campaign'][$uniqueId][$campaignId])) {
//                $getBySession = true;
//            }
//        }
//    }

//    if ($getBySession) {
//        $jsonData = $_SESSION['Edit-Campaign'][$uniqueId][$campaignId];
//        $arData = json_decode( $jsonData, true );
//
//        $allSelected = $arData['allSelected'];
//        $blackOrWhite = $arData['blackOrWhite'];
//        $arCampaignPublisherSubid = $arData['arCampaignPublisherSubid'];
//        foreach( $arCampaignPublisherSubid as $publisherId => $arSubid ) {
//            foreach( $arSubid as $subid => $bid_adjustment) {
//                $arCampaignPublisherSubidBefore[$publisherId][$subid] = $bid_adjustment;
//            }
//        }
//    } else {
        $allSelected = $arCampaign['publishertargeting_all'];
        $blackOrWhite = $arCampaign['publishertargeting'];

        $query = "SELECT `publisher_id`,`publisher_subid`,`bid_adjustment` FROM `campaign_publisher_subids` WHERE `campaign_id`='{$campaignId}' ";
        $oPublishers = mysql_query($query);
        $arCampaignPublisherSubid = array();
        $arCampaignPublisherSubidBefore = array();
        while ($row = mysql_fetch_assoc($oPublishers)) {
            $publisherId = $row['publisher_id'];
            $subidTmp = $row['publisher_subid'];
            $arCampaignPublisherSubid[$publisherId][$subidTmp] = $row["bid_adjustment"];
            $arCampaignPublisherSubidBefore[$publisherId][$subidTmp] = $row["bid_adjustment"];
        }
//    }

    if ($actionId == 'switch') {
        if ($blackOrWhiteSelected == 'all') {
            $oData = switchToAll( $arCampaignPublisherSubidBefore, $blackOrWhite, $allSelected );
        } else if ($blackOrWhiteSelected == 100) {
            $oData = switchToWhite( $arCampaignPublisherSubidBefore, $blackOrWhite, $allSelected );
        } else if ($blackOrWhiteSelected == 0) {
            $oData = switchToBlack( $arCampaignPublisherSubidBefore, $blackOrWhite, $allSelected );
        }
        $arCampaignPublisherSubid = $oData->arCampaignPublisherSubid;
        $allSelected = $oData->allSelected;
        $blackOrWhite = $oData->blackOrWhite;
        $arItems = $oData->items;
    } else if ($actionId == 'add') {
        $oData = addNewSelection( $arCampaignPublisherSubidBefore, $blackOrWhite, $allSelected, $blackOrWhiteSelected, $newPublisherId );
        $arCampaignPublisherSubid = $oData->arCampaignPublisherSubid;
        $allSelected = $oData->allSelected;
        $blackOrWhite = $oData->blackOrWhite;
        $arItems = $oData->items;
    } else if ($actionId == 'remove') {
        $oData = removeNewSelection( $arCampaignPublisherSubidBefore, $blackOrWhite, $allSelected, $blackOrWhiteSelected, $newPublisherId );
        $arCampaignPublisherSubid = $oData->arCampaignPublisherSubid;
        $allSelected = $oData->allSelected;
        $blackOrWhite = $oData->blackOrWhite;
        $arItems = $oData->items;
    }






/*
    if ($actionId == 'remove') {
        // ** Delete all black/whitelisted
        $query = "delete from `campaign_publisher_subids` where campaign_id = '{$campaignId}' and publisher_id = '{$publisherId}' and publisher_subid = '*' and bid_adjustment in (0,100)";
        mysql_query($query);

        $query = "select count(*) as num from campaign_publisher_subids where campaign_id = {$campaignId} and publisher_id != '*' and publisher_subid = '*' ";
        $oResult = mysql_fetch_assoc(mysql_query($query));
        $numRows = isset($oResult['num']) ? $oResult['num'] : null;
        if ($numRows === "0") {
            $query = "update campaigns set publishertargeting_all = 1, publishertargeting = 1 where id = {$campaignId} ";
            mysql_query($query);

            $query = "update campaign_publisher_subids set bid_adjustment = 100 where campaign_id = {$campaignId} and publisher_id = '*' and publisher_subid = '*' ";
            mysql_query($query);
        }
    } else if ($actionId == 'add') {
        $query = "INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('{$campaignId}','{$publisherId}','*','{$value}', now(), now())";
        mysql_query($query);

        $query = "update campaigns set publishertargeting_all = 0 where id = {$campaignId} ";
        mysql_query($query);
    } else  if ($actionId == 'switch') {
        if ($value == 'all') {
            $query = "delete from campaign_publisher_subids where campaign_id = {$campaignId} and publisher_id != '*' and publisher_subid = '*' ";
            mysql_query($query);

            $query = "update campaign_publisher_subids set bid_adjustment = 100 where campaign_id = {$campaignId} and publisher_id = '*' and publisher_subid = '*' and bid_adjustment = 0 ";
            mysql_query($query);

            $query = "update campaigns set publishertargeting_all = 1 where id = {$campaignId} ";
            mysql_query($query);
        } else {
            $query = "select count(*) as num from campaign_publisher_subids where campaign_id = {$campaignId} and publisher_id != '*' and publisher_subid = '*' ";
            $oResult = mysql_fetch_assoc(mysql_query($query));
            $numRows = isset($oResult['num']) ? $oResult['num'] : null;
            if ($numRows > 0) {
                $subvalue = 1;      // ** Default.
                if ($value == 100) {
                    $query = "update campaign_publisher_subids set bid_adjustment = 100 where campaign_id = {$campaignId} and publisher_id != '*' and publisher_subid = '*' and bid_adjustment = 0 ";
                    mysql_query($query);

                    $query = "update campaign_publisher_subids set bid_adjustment = 0 where campaign_id = {$campaignId} and publisher_id = '*' and publisher_subid = '*' and bid_adjustment = 100 ";
                    mysql_query($query);

                    $subvalue = 1;
                } else if ($value == 0) {
                    $query = "update campaign_publisher_subids set bid_adjustment = 0 where campaign_id = {$campaignId} and publisher_id != '*' and publisher_subid = '*' and bid_adjustment != 0 ";
                    mysql_query($query);

                    $query = "delete from `campaign_publisher_subids` where campaign_id = '{$campaignId}' and publisher_id != '*' and bid_adjustment != 0 ";
                    mysql_query($query);

                    $query = "update campaign_publisher_subids set bid_adjustment = 100 where campaign_id = {$campaignId} and publisher_id = '*' and publisher_subid = '*' and bid_adjustment = 0 ";
                    mysql_query($query);

                    $subvalue = 0;
                }

                $query = "select count(*) as num from campaign_publisher_subids where campaign_id = {$campaignId} and publisher_id != '*' and publisher_subid = '*' ";
                $oResult = mysql_fetch_assoc(mysql_query($query));
                $numRows = isset($oResult['num']) ? $oResult['num'] : null;
                if ($numRows !== "0") {
                    $query = "update campaigns set publishertargeting_all = 0, publishertargeting = {$subvalue} where id = {$campaignId} ";
                    mysql_query($query);
                }
            }
        }
    }
*/

//    $arDataToSave = [
//        'allSelected' => $allSelected,
//        'blackOrWhite' => $blackOrWhite,
//        'arCampaignPublisherSubid' => $arCampaignPublisherSubid,
//    ];
//    $_SESSION['Edit-Campaign'][$uniqueId][$campaignId] = json_encode($arDataToSave);

//    $arItems = [];
    // ** Restore data.
    // ** Updates / deletes
    foreach( $arCampaignPublisherSubidBefore as $publisherId => $arPublisher ) {
        foreach ($arPublisher as $subid => $bid_adjustment ) {
            if (isset($arCampaignPublisherSubid[$publisherId][$subid])) {
                $newBitAdjustment = $arCampaignPublisherSubid[$publisherId][$subid];
                if ($bid_adjustment != $newBitAdjustment) {   // ** Update
                    $query = "update campaign_publisher_subids set bid_adjustment = {$newBitAdjustment} where campaign_id = {$campaignId} and publisher_id = '{$publisherId}' and publisher_subid = '{$subid}' ";
                    mysql_query($query);
                }
                unset($arCampaignPublisherSubid[$publisherId][$subid]);
//                $arItems[$publisherId] = [
//                    'id' => $publisherId,
//                    'text' => $publisherId,
//                    'bid_adjustment' => $newBitAdjustment,
//                ];
            } else {                                                                        // ** Remove
                $query = "delete from campaign_publisher_subids where campaign_id = {$campaignId} and publisher_id = '{$publisherId}' and publisher_subid = '{$subid}' ";
                mysql_query($query);
            }
        }
    }

    // ** Inserts
    foreach( $arCampaignPublisherSubid as $publisherId => $arPublisher ) {
        foreach ($arPublisher as $subid => $bid_adjustment ) {
            $query = "INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('{$campaignId}','{$publisherId}','{$subid}','{$bid_adjustment}', now(), now())";
            mysql_query($query);

//            $arItems[$publisherId] = [
//                'id' => $publisherId,
//                'text' => $publisherId,
//                'bid_adjustment' => $bid_adjustment,
//            ];
        }
    }

    $query = "update campaigns set publishertargeting_all = {$allSelected}, publishertargeting = {$blackOrWhite} where id = {$campaignId} ";
    mysql_query($query);

//    unset($arItems['*']);
    $arResponse['status'] = 'success';
    $arResponse['items'] = $arItems;
    echo json_encode($arResponse);
} catch (\Throwable $e) {
    $arResponse['message'] = $e->getMessage();
    echo json_encode($arResponse);
    die();
} catch (\Exception $e) {
    $arResponse['message'] = $e->getMessage();
    echo json_encode($arResponse);
    die();
}

function switchToAll( $arCampaignPublisherSubidBefore, $blackOrWhite, $allSelected ) {
    $arCampaignPublisherSubid = [];
    foreach( $arCampaignPublisherSubidBefore as $publisherId => $arPublisher ) {
        foreach ($arPublisher as $subid => $bid_adjustment ) {
            if ($bid_adjustment == 100) continue;           // ** Whitelisted
            if ($bid_adjustment == 0) continue;             // ** Blacklisted

            // ** Bid Specializacions
            $arCampaignPublisherSubid[$publisherId][$subid] = $bid_adjustment;
        }
    }
    $arCampaignPublisherSubid['*']['*'] = 100;

    $oResponse = new stdClass();
    $oResponse->arCampaignPublisherSubid = $arCampaignPublisherSubid;
    $oResponse->blackOrWhite = 1;
    $oResponse->allSelected = 1;
    $oResponse->items = [];

    return $oResponse;
}

function switchToWhite( $arCampaignPublisherSubidBefore, $blackOrWhite, $allSelected ) {
    $counter = 0;
    $arItems = [];
    $arCampaignPublisherSubid = [];
    foreach( $arCampaignPublisherSubidBefore as $publisherId => $arPublisher ) {
        foreach ($arPublisher as $subid => $bid_adjustment ) {
            if ($publisherId == '*') continue;

            // ** From black to white.
            // ** All wthite go to black, and all black go to white. Then, we lose all specializations.
            if (!$blackOrWhite) {
                if ($subid != '*') continue;
                else if ( $bid_adjustment == 0 ) $arCampaignPublisherSubid[$publisherId][$subid] = 100;
                else $arCampaignPublisherSubid[$publisherId][$subid] = $bid_adjustment;
            } else {
                // ** From All to white.
                // ** Nothing change. Only generalized if we have at least one specialization.
                if ($publisherId != '*' && $bid_adjustment > 0 && $bid_adjustment != 100) {
                    // ** Bid Specializacions
                    $arCampaignPublisherSubid[$publisherId][$subid] = $bid_adjustment;
                } else continue;                    // ** Generic. Fixed.
            }

            $arItems[$publisherId] = [
                'id' => $publisherId,
                'text' => $publisherId,
                'bid_adjustment' => $bid_adjustment,
            ];
            $counter++;
        }
    }

    if ($counter > 0) {
        $arCampaignPublisherSubid['*']['*'] = 0;

        $oResponse = new stdClass();
        $oResponse->arCampaignPublisherSubid = $arCampaignPublisherSubid;
        $oResponse->blackOrWhite = 1;
        $oResponse->allSelected = 0;
    } else {
        $arCampaignPublisherSubid['*']['*'] = 100;
        // ** No white or black listed. Then, equal to 'all'.
        $oResponse = new stdClass();
        $oResponse->arCampaignPublisherSubid = $arCampaignPublisherSubid;
        $oResponse->blackOrWhite = 1;
        $oResponse->allSelected = 1;
    }
    $oResponse->items = $arItems;

    return $oResponse;
}

function switchToBlack( $arCampaignPublisherSubidBefore, $blackOrWhite, $allSelected ) {
    $counter = 0;
    $arItems = [];
    $arCampaignPublisherSubid = [];
    foreach( $arCampaignPublisherSubidBefore as $publisherId => $arPublisher ) {
        foreach ($arPublisher as $subid => $bid_adjustment ) {
            if ($publisherId == '*') continue;

            if ($subid == '*' && $bid_adjustment == 100) $bid_adjustment = 0;
            if ($bid_adjustment > 0) {
                $isSet = isset($arCampaignPublisherSubidBefore[$publisherId]['*']);
                $isBid = $isSet ? $arCampaignPublisherSubidBefore[$publisherId]['*'] : false;
                // ** Only if now is not blacklisted.
                if ($isSet && $isBid == 100) continue;
            }

            $arCampaignPublisherSubid[$publisherId][$subid] = $bid_adjustment;

            // ** Only counts pure blacklisted
            if ($bid_adjustment == 0) {
                $counter++;
                $arItems[$publisherId] = [
                    'id' => $publisherId,
                    'text' => $publisherId,
                    'bid_adjustment' => $bid_adjustment,
                ];
            }
        }
    }

    $arCampaignPublisherSubid['*']['*'] = 100;
    if ($counter > 0) {
        $oResponse = new stdClass();
        $oResponse->arCampaignPublisherSubid = $arCampaignPublisherSubid;
        $oResponse->blackOrWhite = 0;
        $oResponse->allSelected = 0;
    } else {
        // ** No white or black listed. Then, equal to 'all'.
        $oResponse = new stdClass();
        $oResponse->arCampaignPublisherSubid = $arCampaignPublisherSubid;
        $oResponse->blackOrWhite = 1;
        $oResponse->allSelected = 1;
    }
    $oResponse->items = $arItems;

    return $oResponse;
}

function addNewSelection( $arCampaignPublisherSubidBefore, $blackOrWhite, $allSelected, $blackOrWhiteSelected, $publisherIdToAdd ) {
    $blackOrWhite = ($blackOrWhiteSelected == 100);
    $arCampaignPublisherSubid = [];
    foreach( $arCampaignPublisherSubidBefore as $publisherId => $arPublisher ) {
        foreach ($arPublisher as $subid => $bid_adjustment ) {
            if ($publisherId == '*') continue;

            if ($blackOrWhite) {
                // ** All as before.
                $arCampaignPublisherSubid[$publisherId][$subid] = $bid_adjustment;
            } else {
                // ** Block this publisher and all of their spezializations.
                if ($publisherId == $publisherIdToAdd) continue;
                $arCampaignPublisherSubid[$publisherId][$subid] = $bid_adjustment;
            }
        }
    }
    $arCampaignPublisherSubid['*']['*'] = $blackOrWhite ? 0 : 100;
    $arCampaignPublisherSubid[$publisherIdToAdd]['*'] = $blackOrWhite ? 100 : 0;

    $oResponse = new stdClass();
    $oResponse->arCampaignPublisherSubid = $arCampaignPublisherSubid;
    $oResponse->blackOrWhite = $blackOrWhite ? 1 : 0;
    $oResponse->allSelected = 0;
    $oResponse->items = [];

    return $oResponse;
}

function removeNewSelection( $arCampaignPublisherSubidBefore, $blackOrWhite, $allSelected, $blackOrWhiteSelected, $publisherIdToRemove ) {
    $blackOrWhite = ($blackOrWhiteSelected == 100);
    $counter = 0;
    $arCampaignPublisherSubid = [];
    foreach( $arCampaignPublisherSubidBefore as $publisherId => $arPublisher ) {
        foreach ($arPublisher as $subid => $bid_adjustment ) {
            if ($publisherId == '*') continue;

            if ($publisherId == $publisherIdToRemove) continue;

            // ** All as before.
            $arCampaignPublisherSubid[$publisherId][$subid] = $bid_adjustment;
            if ($subid == '*' && $bid_adjustment == 0) $counter++;
        }
    }
    $arCampaignPublisherSubid['*']['*'] = $blackOrWhite ? 0 : 100;

    $oResponse = new stdClass();
    $oResponse->arCampaignPublisherSubid = $arCampaignPublisherSubid;
    $oResponse->blackOrWhite = ($blackOrWhite || !$counter) ? 1 : 0;
    $oResponse->allSelected = $counter ? 0 : 1;
    $oResponse->items = [];

    return $oResponse;
}