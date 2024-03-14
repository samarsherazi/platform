<?
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

try {
    $arResponse = [ 'status' => 'Error', 'message' => '' ];

    $campaignId = isset($_POST['campaignId']) ? htmlspecialchars($_POST['campaignId'], ENT_QUOTES) : false;
    $publisherId = isset($_POST['publisherId']) ? htmlspecialchars($_POST['publisherId'], ENT_QUOTES) : false;
    $actionId = isset($_POST['actionId']) ? htmlspecialchars($_POST['actionId'], ENT_QUOTES) : false;
    $value = isset($_POST['value']) ? htmlspecialchars($_POST['value'], ENT_QUOTES) : false;
    if (!$campaignId || !$publisherId || !$actionId || ($value === false) ) throw new Exception('Bad request', 400);

    $isAdminUser = ($user_details['usertype'] == 'admin');
    if (!$isAdminUser) $extra_condition = " AND `username`='$username' ";

    $query = "SELECT * FROM `campaigns` WHERE `id`='{$campaignId}' {$extra_condition} ";
    $oCampaign = mysql_fetch_assoc(mysql_query($query));
    if (!$oCampaign) throw new Exception('Bad request', 400);

    if ($actionId == 'remove') {
        $query = "delete from `campaign_publisher_subids` where campaign_id = '{$campaignId}' and publisher_id = '{$publisherId}' and publisher_subid = '*'";
        mysql_query($query);

        $query = "select count(*) as num from campaign_publisher_subids where campaign_id = {$campaignId} and publisher_id != '*' and publisher_subid = '*' ";
        $oResult = mysql_fetch_assoc(mysql_query($query));
        $numRows = isset($oResult['num']) ? $oResult['num'] : null;
        if ($numRows === "0") {
            $query = "update campaigns set publishertargeting_all = 1 where id = {$campaignId} ";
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

    $arResponse['status'] = 'success';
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

?>