<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';
require_once __DIR__ . '/app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/apiYeesshh.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

$source = isset($_GET['source']) ? $_GET['source'] : '';
if ($source == 'admin') {
    if($user_details['usertype']!='admin'){ header('location: /logout.php'); die(); }
    if($user_details['ip']!=$_SERVER['REMOTE_ADDR']) { header('location: /logout.php'); die(); }
}
session_start();
$campaignId = isset($_GET['id']) ? $_GET['id'] : false;
if (!$campaignId) die('Id not found.');

$extra_condition = "";
if ($user_details['usertype'] != 'admin') {
    $extra_condition = " AND `username`='$username' ";
}
$campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='{$campaignId}' {$extra_condition} "));
if (!$campaign) die('Campaign not found.');

$arRequest = [
    'username' => $campaign['username'],
    'editor' => $username,
];
$arResponse = \api\Yeesshh\v2\ApiCalls::campaignClone(_USER_API_ADMIN, $campaignId, $arRequest);
$status = isset($arResponse['status']) ? $arResponse['status'] : 'Error';
if ($status !== 'Success') die('Error');
$newCampaignId = isset($arResponse['data']['id']) ? $arResponse['data']['id'] : false;
if (!$newCampaignId) die('Error 2');
if (empty($_SESSION['client'])) {
    $_SESSION['client'] = [];
}
$_SESSION['client']['clone_campaign'] = [
    'id' => $newCampaignId,
];
if ($source == 'admin') header('location: /_admz/account_advertiser_edit_campaign.php?id=' . $newCampaignId . '&cloned=true');
else header('location: /account_advertiser_edit_campaign.php?id=' . $newCampaignId);
