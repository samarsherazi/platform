<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../function.php';
require_once __DIR__ . '/../app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

if($user_details['usertype']!='admin'){header('location: /logout.php');}
if($user_details['ip']!=$_SERVER['REMOTE_ADDR']) { header('location: /logout.php'); die(); }

$ip = $_SERVER['REMOTE_ADDR'];

$arAdvertiserList = getAdvertiserList();
$pubs_sql = "SELECT * FROM `publishers` WHERE `status`='active' ";
$stdate = date("Ymd");
$dlimit1 = "checked";
$blacklistingNo = "checked";
$catquery = mysql_query("SELECT `category_id`,`categoryname` FROM `publisher_categories` as publisher_categories LEFT JOIN `categories` as categories ON categories.id =  publisher_categories.category_id GROUP BY `category_id`");
// AdFormat info
$ad_formats_query = mysql_query("SELECT * FROM `ad_formats`;");
$ad_formats = [];
while ($row = mysql_fetch_assoc($ad_formats_query)) {
    $ad_formats[strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', trim($row['name'])))] = $row;
}
$selected_ad_format = isset($_REQUEST['ad_format']) && !empty($_REQUEST['traffic_types']) ? $_REQUEST['ad_format'] : 1;
// Traffic types
$available_sub_categories_ids = [3, 5, 6, 8];
$available_sub_categories_query = mysql_query("SELECT * FROM `sub_categories` WHERE `sub_category_id` IN (" . implode(', ', $available_sub_categories_ids) . ");");
$available_sub_categories = [];
while ($row = mysql_fetch_assoc($available_sub_categories_query)) {
    $available_sub_categories[(int)$row['sub_category_id']] = $row;
}
$selected_traffic_types = isset($_REQUEST['traffic_types']) && !empty($_REQUEST['traffic_types']) ? $_REQUEST['traffic_types'] : [];
// Advertiser
$selected_advertiser = isset($_REQUEST['advertiser']) && !empty($_REQUEST['advertiser']) ? $_REQUEST['advertiser'] : '';

$domain_targeted = isset($_REQUEST['domain_targeted']) ? $_REQUEST['domain_targeted'] : '';

$deviceType = isset($_REQUEST['dv']) ? htmlspecialchars($_REQUEST['dv'], ENT_QUOTES) : 2;


// print_r("SELECT `category_id`,`categoryname` FROM `publisher_categories` as publisher_categories LEFT JOIN `categories` as categories ON categories.id =  publisher_categories.category_id GROUP BY `category_id`");
// die();
?><!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Campaigns - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link href="librarii/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <link href="librarii/ionicons.min.css" rel="stylesheet" type="text/css"/>
    <link href="../dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css"/>
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css"/>
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link href="../plugins/select2/select2.css" rel="stylesheet"/>
    <link href="../plugins/select2/select2-bootstrap.css" rel="stylesheet"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css"/>
    <link href="../css/select2.css" rel="stylesheet"/>
    <link href="../css/default.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../checkbox.css"/>
    <link rel="stylesheet" href="css/newstyle.css"/>
    <link rel="stylesheet" href="/css/platform.css?v=2"/>
    <link rel="stylesheet" href="/_admz/css/create_campaigns.css?v=2"/>
    <!--[if lt IE 9]>
    <script src="librarii/html5shiv.min.js"></script>
    <script src="librarii/respond.min.js"></script>
    <![endif]-->
    <style>
        #sts {
            width: 100%;
        }

        .countrySelection #s2id_country {
            height: auto !important;
            max-height: 100px;
            height: 100px;
            overflow-y: scroll;
            border: 1px solid #aaa;
        }

        .countrySelection #s2id_country ul {
            background: #fff !important;
            border: none;
        }

        .is-fixed {
            position: fixed;
            margin-top: -190px;
            z-index: 1000;
            background: #fff;
        }

        .labelcls {
            font-weight: 400;
            padding: 7px;
            margin: -7px;
            display: block;
        }

        .selected {
            background: #E2ECF3;
        }

        .content-wrapper {
            padding-top: 100px !important;
        }

        @media ( max-width: 767px) {
            .content-wrapper {
                padding-top: 70px !important;
            }
        }
    </style>
</head>
<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
<body class="skin-red-light layout-top-nav fixed">
<img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
<div class="wrapper">
    <?php require_once 'account_menu.php'; ?>
    <!-- Full Width Column -->
    <div class="content-wrapper">
        <div class="container">
            <div class="alert alert-container tabindex="0">
                <input id="alertInput" type="text" value="" style="" />
                <div class="close-hide">&times;</div>
                <h4 class="alert-title-warning"><i class="fa fa-warning"></i> Warning!</h4>
                <h4 class="alert-title-success"><i class="fa fa-check-square-o"></i> Success!</h4>
                <p class="alert-message"></p>
            </div>

            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    New campaign
                    <small>Complete the form below.</small>
            </section>
            <!-- Main content -->
            <section class="content">
                <div class="row">
                    <!--<div class="alert alert-warning"><h4>Alert title</h4><p>alert text</p></div>-->
                    <div class="col-md-12">
                        <div class="box box-danger">
                            <div class="box-header with-border">
                                <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Campaign Details</h3>
                            </div>
                            <form action="create_campaigns.php" method=post onsubmit="return onSubmitForm();">
                                <div class="box-body newcmpgn">
                                    <?php if (isset($_POST['dosub'])) { ?>
                                        <input type="hidden" id="chacksubmit" value="1">
                                        <?php $pref = $_SERVER['HTTP_REFERER'];
                                        if (!preg_match("/\/create_campaigns.php/i", $pref)) {
                                            die();
                                        }
                                        $title = htmlspecialchars(strip_tags($_REQUEST['title']), ENT_QUOTES);
                                        $advertiserValue = htmlspecialchars(strip_tags($_REQUEST['advertiser']), ENT_QUOTES);
                                        $allow_adult = (int)$_REQUEST['allow_adult'];
                                        $adult_content = (int)$_REQUEST['adult_content'];
                                        $url = htmlspecialchars(strip_tags($_REQUEST['url']), ENT_QUOTES);
                                        //min bid concept no longer supported, we have a single bid
                                        //$minbid = htmlspecialchars(strip_tags($_REQUEST['minbid']),ENT_QUOTES);
                                        $minbid = htmlspecialchars(strip_tags($_REQUEST['maxbid']), ENT_QUOTES);
                                        $maxbid = htmlspecialchars(strip_tags($_REQUEST['maxbid']), ENT_QUOTES);
                                        if (isset($_REQUEST['budget']) && $_REQUEST['budget'] != '') {
                                            $budget = htmlspecialchars(strip_tags($_REQUEST['budget']), ENT_QUOTES);
                                            $campaign_budget = 1;
                                        } else {
                                            $budget = NULL;
                                            $campaign_budget = 0;
                                        }
                                        $dlimit = htmlspecialchars(strip_tags($_REQUEST['dlimit']), ENT_QUOTES);
                                        // var_dump($dlimit);exit;
                                        if ($dlimit == 1) {
                                            $daily_limit = 0;
                                            $daily_budget_limit = 0;
                                            $dlimit1 = "checked";
                                            $dlimit2 = "";
                                            $dlimit3 = "";
                                        } else if ($dlimit == 2) {
                                            $daily_limit = htmlspecialchars(strip_tags($_REQUEST['daily_limit']), ENT_QUOTES);
                                            $daily_budget_limit = 0;
                                            $dlimit2 = "checked";
                                            $dlimit1 = "";
                                            $dlimit3 = "";
                                        } else if ($dlimit == 3) {
                                            $daily_limit = 0;
                                            $daily_budget_limit = htmlspecialchars(strip_tags($_REQUEST['daily_limit']), ENT_QUOTES);
                                            $dlimit3 = "checked";
                                            $dlimit1 = "";
                                            $dlimit2 = "";
                                        } else {
                                            $daily_limit = 0;
                                            $daily_budget_limit = 0;
                                            $dlimit1 = "checked";
                                            $dlimit2 = "";
                                            $dlimit3 = "";
                                        }
                                        if (isset($_REQUEST['blacklisting_value']) && !empty($_REQUEST['blacklisting_value'])) {
                                            $blacklisting_value = htmlspecialchars($_REQUEST['blacklisting_value'], ENT_QUOTES);
                                        } else {
                                            $blacklisting_value = '0';
                                        }
                                        $blacklisting = htmlspecialchars($_REQUEST['blacklisting'], ENT_QUOTES);
                                        if ($blacklisting == 1) {
                                            $blacklistingYes = "checked";
                                            $blacklistingNo = "";
                                        } else {
                                            $blacklistingYes = "";
                                            $blacklistingNo = "checked";
                                        }
                                        $startend = htmlspecialchars($_REQUEST['startend'], ENT_QUOTES);
                                        $startend = explode(" - ", $startend);
                                        $start_date = (int)str_replace("/", "", $startend[0]);
                                        $end_date = (int)str_replace("/", "", $startend[1]);
                                        $frequency = (int)htmlspecialchars($_REQUEST['frequency'], ENT_QUOTES);
                                        $frequencyperiod = htmlspecialchars($_REQUEST['frequencyperiod'], ENT_QUOTES);
                                        $dspeed = htmlspecialchars($_REQUEST['dspeed'], ENT_QUOTES);
                                        $q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$advertiserValue' LIMIT 1"));
                                        $remainingtest = 10 - $q[test_budget];
                                        $co = htmlspecialchars($_REQUEST['co'], ENT_QUOTES);
                                        if ($co == 'all') {
                                            $countrypost = 'all';
                                            $allC = getCountArray();
                                            $same = array_diff($allC, $_POST['country']);
                                            if (!empty($same)) {
                                                // print_r("NOT SAME");exit;
                                                $countrypost = '';
                                                $co = 'selected';
                                                $_REQUEST['co'] = 'selected';
                                            }
                                        }
                                        if ($co == 'selected') {
                                            $countrypre = $_POST['country'];
                                            foreach ($countrypre as $countryafter) {
                                                $countrypost .= $countryafter . ";";
                                            }
                                            $countryarr = substr($countrypost, 0, -1);
                                            $countryarr = explode(";", $countryarr);
                                        }
                                        //echo "publishers";
                                        /*
                        '$publisherspost','$subidpost','$publisherstargetingpost','$subidtargetingpost'
                        subids
                        */
                                        $publishertargeting_all = 0;
                                        $pt = htmlspecialchars($_REQUEST['pt'], ENT_QUOTES);
                                        if ($pt == 'all') {
                                            $publisherspost = '0';
                                            $publisherstargetingpost = '1';
                                            $publishertargeting_all = 1;
                                        }
                                        if ($pt == 'selected' || $pt == 'selectedexec') {
                                            $publisherspre = $_POST['publishers'];
                                            foreach ($publisherspre as $publishersafter) {
                                                $publisherspost .= $publishersafter . ";";
                                            }
                                            $publishersarr = substr($publisherspost, 0, -1);
                                            $publishersarr = explode(";", $publishersarr);
                                        }
                                        if ($pt == 'selected') {
                                            $publisherstargetingpost = '1';
                                        }
                                        if ($pt == 'selectedexec') {
                                            $publisherstargetingpost = '0';
                                        }
                                        // for blacklist //
                                        if ($pt == 'selectedexec' && empty($_POST['publishers'])) {
                                            $publisherstargetingpost = '1';
                                        }
                                        // SUBID WHITLISTING/BLACKLISTING TARGETING
                                        $st = htmlspecialchars($_REQUEST['st'], ENT_QUOTES);
                                        if ($st == 'all') {
                                            $subid = 'all';
                                        }
                                        if ($st == 'selected') {
                                            $subid = 'white';
                                        }
                                        if ($st == 'selectedexec') {
                                            $subid = 'black';
                                        }
                                        // SUBID WHITLISTING/BLACKLISTING TARGETING
                                        $dt = htmlspecialchars($_REQUEST['dt'], ENT_QUOTES);
                                        if ($dt == 'all') {
                                            $domainSelected = 'all';
                                            $domain_targeted = '';
                                        }
                                        if ($dt == 'selected') {
                                            $domainSelected = 'white';
                                        }
                                        if ($dt == 'selectedexec') {
                                            $domainSelected = 'black';
                                        }
                                        // print_r($domainSelected);exit;
                                        $categorypre = $_POST['category'];
                                        foreach ($categorypre as $categoryafter) {
                                            $categorypost .= $categoryafter . ";";
                                        }
                                        $categoryarr = substr($categorypost, 0, -1);
                                        $categoryarr = explode(";", $categoryarr);
                                        $dv = $deviceType;
                                        if ($dv == '2') {
                                            $dvpost = '2';
                                            $_POST['devicetype'] = array(2);
                                            $devicetypearr = substr($dvpost, 0, 1);
                                            $devicetypearr = explode(";", $devicetypearr);
                                        } else {
                                            $dvpost = '4';
                                            $_POST['devicetype'] = array(4);
                                            $devicetypearr = substr($dvpost, 0, 1);
                                            $devicetypearr = explode(";", $devicetypearr);
                                        }
                                        $db = htmlspecialchars($_REQUEST['db'], ENT_QUOTES);
                                        if ($db == 'all') {
                                            $devicebrandpost = '0';
                                        }
                                        if ($db == 'selected') {
                                            $dbpre = $_POST['devicebrand'];
                                            foreach ($dbpre as $dbafter) {
                                                $devicebrandpost .= $dbafter . ";";
                                            }
                                            $devicebrandarr = substr($devicebrandpost, 0, -1);
                                            $devicebrandarr = explode(";", $devicebrandarr);
                                        }
                                        $ct = htmlspecialchars($_REQUEST['ct'], ENT_QUOTES);
                                        if ($ct == 'all') {
                                            $connectiontypepost = '0';
                                        }
                                        if ($ct == 'selected') {
                                            $ctpre = $_POST['connectiontype'];
                                            foreach ($ctpre as $ctafter) {
                                                $connectiontypepost .= $ctafter . ";";
                                            }
                                            $connectiontypearr = substr($connectiontypepost, 0, -1);
                                            $connectiontypearr = explode(";", $connectiontypearr);
                                        }
                                        $mc = htmlspecialchars($_REQUEST['mc'], ENT_QUOTES);
                                        if ($mc == 'all') {
                                            $mobilecarrierpost = '0';
                                        }
                                        if ($mc == 'selected') {
                                            $mobilecarrierpost = $_POST['mobilecarrier'];
                                            $mobilecarrierarr = substr($mobilecarrierpost, 0, -1);
                                            $mobilecarrierarr = explode(";", $mobilecarrierarr);
                                        }
                                        $br = htmlspecialchars($_REQUEST['br'], ENT_QUOTES);
                                        if ($br == 'all') {
                                            $browserpost = '0';
                                            $br = 'selected';
                                            $_POST['browser'] = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10);
                                        }
                                        if ($br == 'selected') {
                                            $browserpre = $_POST['browser'];
                                            foreach ($browserpre as $browserafter) {
                                                $browserpost .= $browserafter . ";";
                                            }
                                            $browserarr = substr($browserpost, 0, -1);
                                            $browserarr = explode(";", $browserarr);
                                        }
                                        $ops = htmlspecialchars($_REQUEST['os'], ENT_QUOTES);
                                        if ($ops == 'all') {
                                            $opsyspost = '0';
                                            $ops = 'selected';
                                            $_POST['opsys'] = array(28, 15, 14, 0, 13, 2, 27, 8);
                                        }
                                        if ($ops == 'selected') {
                                            $opsyspre = $_POST['opsys'];
                                            foreach ($opsyspre as $opsysafter) {
                                                $opsyspost .= $opsysafter . ";";
                                            }
                                            $opsysarr = substr($opsyspost, 0, -1);
                                            $opsysarr = explode(";", $opsysarr);
                                        }
                                        $or = htmlspecialchars($_REQUEST['or'], ENT_QUOTES);
                                        if ($or == 'all') {
                                            $originpost = '0';
                                        }
                                        if ($or == 'selected') {
                                            $originpre = $_POST['origin'];
                                            foreach ($originpre as $originafter) {
                                                $originpost .= $originafter . ";";
                                            }
                                            $originarr = substr($originpost, 0, -1);
                                            $originarr = explode(";", $originarr);
                                        }
                                        $ke = htmlspecialchars($_REQUEST['ke'], ENT_QUOTES);
                                        if ($ke == 'all') {
                                            $keywordpost = '';
                                        }
                                        if ($ke == 'selected') {
                                            $keywordpre = $_POST['keyword'];
                                            foreach ($keywordpre as $keywordafter) {
                                                $keywordpost .= $keywordafter . ";";
                                            }
                                            $keywordarr = substr($keywordpost, 0, -1);
                                            $keywordarr = explode(";", $keywordarr);
                                        }
                                        // $dt = htmlspecialchars($_REQUEST['dt'],ENT_QUOTES);
                                        if ($dt == 'all') {
                                            $dtpost = '';
                                        }
                                        if ($dt == 'selected') {
                                            $dtpre = $domain_targeted;
                                            foreach ($dtpre as $dtafter) {
                                                $dtpost .= $dtafter . ";";
                                            }
                                            $dtarr = substr($dtpost, 0, -1);
                                            $dtarr = explode(";", $dtarr);
                                        }
                                        $dayparting = implode(";", $_POST['dayparting']) . ';';
                                        $dpartarr = explode(";", $dayparting);
                                        $domainsArray = explode("\n", $domain_targeted);
                                        $domainsArray = array_filter($domainsArray, 'trim');
                                        $domains = array_map('trim', $domainsArray);
                                        $domains = array_unique($domains);
                                        $domainErrors = '';
                                        $validUrl = "";
                                        if ($url) {
                                            //$Checkurl = parse_url($url);
                                            if ((substr($url, 0, 7) == "http://") || (substr($url, 0, 8) == "https://")) {
                                                $validUrl = '1';
                                            } else {
                                                $validUrl = '0';
                                            }
                                        }
                                        foreach ($domains as $key => $value) {
                                            if (!preg_match("/^(?:[-A-Za-z0-9]+\.)+[A-Za-z]{2,16}$/", rtrim($value))) {
                                                $domainErrors .= "<div class='alert alert-warning alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                                        <h4><i class='fa fa-warning'></i> Warning!</h4>
                                        <p> " . $value . " is not a valid domain.</p>
                                        </div>";
                                            }
                                        }
                                        /// validation for the subid
                                        $pt1 = htmlspecialchars($_REQUEST['pt'], ENT_QUOTES);
                                        if ($pt1 == 'all') {
                                            $pub1 = 'all';
                                        }
                                        if ($pt1 == 'selected') {
                                            $pub1 = 'white';
                                        }
                                        if ($pt1 == 'selectedexec') {
                                            $pub1 = 'black';
                                        }
                                        $selectpub = "";
                                        /// validate oubid //
                                        if ($pub1 == 'black' || $pub1 == 'white') {
                                            if ((!isset($_POST['publishers']) && (empty($_POST['publishers'])))) {
                                                $selectpub = 0;
                                            }
                                        }
                                        /// subid
                                        $checksub = "";
                                        $st = htmlspecialchars($_REQUEST['st'], ENT_QUOTES);
                                        if ($st == 'all') {
                                            $subid = 'all';
                                        }
                                        if ($st == 'selected') {
                                            $subid = 'white';
                                        }
                                        if ($st == 'selectedexec') {
                                            $subid = 'black';
                                        }
                                        $subiddd = explode("\n", $_REQUEST['publisher_subid']);
                                        if ($subid != 'all') {
                                            foreach ($subiddd as $subidcheck) {
                                                if (strpos($subidcheck, '.') !== false) {
                                                    $checksub = 1;
                                                } else {
                                                    $checksub = 0;
                                                    break;
                                                }
                                            }
                                            foreach ($subiddd as $subb) {
                                                $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                                                if (strlen($pubidsnew) == 0) {
                                                    if ($subid != 'all') {
                                                        $checksub = 0;
                                                    }
                                                    break;
                                                }
                                            }
                                        }
                                        if ($subid == 'black' || $subid == 'white') {
                                            if ((!isset($_POST['publisher_subid']) && (empty($_REQUEST['publisher_subid'])))) {
                                                $checksub = 0;
                                            }
                                        }
                                        /// for blacklist ///
                                        $totalblacklist = "";
                                        if ($pub1 == 'black') {
                                            $totalpub = count($_POST['publishers']);
                                            $avaliablepub = $_POST['countpub'];
                                            if ($avaliablepub == $totalpub) {
                                                $totalblacklist = 1;
                                            }
                                        }
                                        /////    stop the duplicate subids ////
                                        $duplictaesubid = 0;
                                        $st = htmlspecialchars($_REQUEST['st'], ENT_QUOTES);
                                        $subiddd = explode("\n", $_REQUEST['publisher_subid']);
                                        $subiddd = array_filter($subiddd, 'trim');
                                        if ($st == 'selected' || $st == 'selectedexec') {
                                            $newsubid = (array_map(function ($num) {
                                                return '"' . trim($num) . '"';
                                            }, $subiddd));
                                            $unique = array_unique($newsubid);
                                            $uniquesubid = count(array_unique($newsubid));
                                            $subidcount = count($newsubid);
                                            if ($uniquesubid < $subidcount) {
                                                $duplictaesubid = 1;
                                            }
                                        }
                                        /// for with respect pubid //
                                        if ($pt1 == 'selectedexec' || $pt1 == 'selected') {
                                            /// for with respect pubid //
                                            if (empty($_POST['publishers'])) {
                                                $publisherSelectedAndFieldEmpty = true;
                                            }
                                            $publishersIdscheck = array();
                                            /// white pubid //
                                            if ($pt1 == 'selected') {
                                                foreach ($publisherspre as $key => $publisher_ids) {
                                                    $bid_value = 100;
                                                    if (!isset($publishersarr_values[$publisher_ids]) || $publishersarr_values[$publisher_ids] == 0 || $publishersarr_values[$publisher_ids] == 100) {
                                                        $bid_value = 100;
                                                    }
                                                    if (isset($publishersarr_values[$publisher_ids]) && $publishersarr_values[$publisher_ids] <> 0 && $publishersarr_values[$publisher_ids] <> 100) {
                                                        $bid_value = $publishersarr_values[$publisher_ids];
                                                    }
                                                    $publishersIdscheck[] = $publisher_ids;
                                                }
                                            }
                                            //// black pubid //
                                            if ($pt1 == 'selectedexec') {
                                                foreach ($publisherspre as $key => $publisher_ids) {
                                                    $publishersIdscheck[] = $publisher_ids;
                                                }
                                            }
                                            $st = htmlspecialchars($_REQUEST['st'], ENT_QUOTES);
                                            $subiddd = explode("\n", $_REQUEST['publisher_subid']);
                                            $subiddd = array_filter($subiddd, 'trim');
                                            $pt1 = htmlspecialchars($_REQUEST['pt'], ENT_QUOTES);
                                            if ($pt1 == 'selected' && $st == 'selectedexec') {
                                                foreach ($subiddd as $subb) {
                                                    $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                                                    if (!in_array($pubidsnew, $publishersIdscheck)) {
                                                        $allSubIDsAreAlreadyBlacklistedError = true;
                                                        break;
                                                    }
                                                }
                                            }
                                            if ($pt1 == 'selectedexec' && $st == 'selected') {
                                                foreach ($subiddd as $subb) {
                                                    $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                                                    if (in_array($pubidsnew, $publishersIdscheck)) {
                                                        $allSubIDsAreAlreadyWhitelistedError = true;
                                                        break;
                                                    }
                                                }
                                            }
                                            if ($pt1 == 'selectedexec' && $st == 'selectedexec') {
                                                foreach ($subiddd as $subb) {
                                                    $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                                                    if (in_array($pubidsnew, $publishersIdscheck)) {
                                                        $parentBlacklistedChildBlacklistError = true;
                                                        break;
                                                    }
                                                }
                                            }
                                            if ($pt1 == 'selected' && $st == 'selected') {
                                                foreach ($subiddd as $subb) {
                                                    $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                                                    if (in_array($pubidsnew, $publishersIdscheck)) {
                                                        $parentWhitelistedChildWhitelistError = true;
                                                        break;
                                                    }
                                                }
                                            }
                                        }
                                        if ($title == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Enter your campaign title.</p>
                            </div>';
                                        } else if ($advertiserValue == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select advertiser.</p>
                            </div>';
                                        } else if ($duplictaesubid == '1') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>  Duplicate subids not allowed.</p>
                            </div>';
                                        } else if ($publisherSelectedAndFieldEmpty == true) {
                                            echo '
                                <div class="alert alert-warning alert-dismissable">
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                    <h4><i class="fa fa-warning"></i> Publisher\'s Field Empty Warning</h4>
                                    <p>Publisher\'s Field cannot be empty if selected as blacklisted or whitelisted. </p>
                                </div>
                            ';
                                        } else if ($allSubIDsAreAlreadyBlacklistedError == true) {
                                            echo '
                                <div class="alert alert-warning alert-dismissable">
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                    <h4><i class="fa fa-warning"></i> Warning: SubID is already Blacklisted</h4>
                                    <p>SubID except whitelisted Publisher\'s SubIDs are automatically blacklisted. </p>
                                </div>
                            ';
                                        } else if ($allSubIDsAreAlreadyWhitelistedError == true) {
                                            echo '
                                <div class="alert alert-warning alert-dismissable">
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                    <h4><i class="fa fa-warning"></i> Warning: SubID is already Whitelisted</h4>
                                    <p>SubID except blacklisted Publisher\'s SubIDs are automatically whitelisted. </p>
                                </div>
                            ';
                                        } else if ($parentBlacklistedChildBlacklistError == true) {
                                            echo '
                                <div class="alert alert-warning alert-dismissable">
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                    <h4><i class="fa fa-warning"></i>Warning! You are Blacklisting SubIDs Again.</h4>
                                    <p>Corresponding Publisher is blacklisted, cannot blacklist SubID Again. </p>
                                </div>
                            ';
                                        } else if ($parentWhitelistedChildWhitelistError == true) {
                                            echo '
                                <div class="alert alert-warning alert-dismissable">
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                    <h4><i class="fa fa-warning"></i> Warning! You are Whitelisting SubIDs Again.</h4>
                                    <p>Corresponding Publisher is whitelisted, cannot whitelist SubID Again. </p>
                                </div>
                            ';
                                        } else if ($totalblacklist == '1') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>You can`t blacklist the all Publisher Ids. </p>
                            </div>';
                                        } else if ($url == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Enter your landing page URL.</p>
                            </div>';
                                        } else if ($validUrl == '0') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please add the Landing Url with the https or http.</p>
                            </div>';
                                        } else if ($checksub == '0') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please add the subids  proper format. </p>
                            </div>';
                                        } else if ($selectpub == '0') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please add the publishers ID. </p>
                            </div>';
                                        } else if ($pt == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select publishers.</p>
                            </div>';
                                        } else if ($st == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select subids.</p>
                            </div>';
                                        } else if ($dv == 'selected' && in_array(2, $_POST['devicetype']) && $db == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select mobile brands.</p>
                            </div>';
                                        } else if ($br == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select browsers.</p>
                            </div>';
                                        } else if ($co == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select countries.</p>
                            </div>';
                                        } else if ($dv == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select devices.</p>
                            </div>';
                                        } else if ($ct == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select connection type.</p>
                            </div>';
                                        } else if ($ct == 'selected' && in_array(2, $_POST['connectiontype']) && $mc == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select mobile carrier.</p>
                            </div>';
                                        } else if ($ops == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select operating system.</p>
                            </div>';
                                        } else if ($dt == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select domain targeting.</p>
                            </div>';
                                        } else if ($minbid > $maxbid) {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>The maximum bid must be equal or higher than the minimum bid.</p>
                            </div>';
                                        } else if ($selected_ad_format == 1 && $maxbid < 0.10) {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>The bid must be equal or higher than $0.10 USD.</p>
                            </div>';
                                        } else if ($selected_ad_format == 116 && $maxbid < 0.01) {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>The bid must be equal or higher than $0.01 USD.</p>
                            </div>';
                                            // } else if($budget<'1'){
                                            // echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                            // <h4><i class="fa fa-warning"></i> Warning!</h4>
                                            // <p>The budget must be higher or equal to $1.00 USD.</p>
                                            // </div>';
                                        } else if ($domainErrors) {
                                            echo $domainErrors;
                                        } else if ($budget < $maxbid && $budget > '0') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>The budget must be higher or equal to your maximum bid.</p>
                            </div>';
                                        }
                                        //  else if($budget>$q[money]){
                                        // echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        // <h4><i class="fa fa-warning"></i> Warning!</h4>
                                        // <p>You can not allocate a budget higher than your available funds.</p>
                                        // </div>';
                                        // }
                                        else if ($blacklisting == 1 && $blacklisting_value <= 0) {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please enter max impressions.</p>
                            </div>';
                                        } else if ($daily_limit > '0' && (!(is_numeric($daily_limit)))) {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Invalid daily limit amount.</p>
                            </div>';
                                        } else if ($countrypost == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select the countries if you have chosen the "Selected countries" option.</p>
                            </div>';
                                        } else if ($categorypost == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select at least one category.</p>
                            </div>';
                                        } else if ($browserpost == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select the browsers if you have chosen the "Selected browsers" option.</p>
                            </div>';
                                        } else if ($opsyspost == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select the operating systems if you have chosen the "Selected operating systems" option.</p>
                            </div>';
                                        } else if ($dayparting == '') {
                                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                            <p>Please select at least one value in the day parting section.</p>
                            </div>';
                                        } else {
                                            $time = time();
                                            ?>
                                            <input type="hidden" id="chacksubmit" value="1">
                                            <?php
                                            //mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$advertiserValue','Campaign submission','Your campaign has been successfully submitted. A <b>myDSP</b> agent will review it A.S.A.P.','info','$time','1')");
                                            $url = htmlspecialchars_decode($url);
                                            // $sqlselect = "SELECT `id` FROM `campaigns` ORDER BY `id` desc limit 1";
                                            // $SelectDataRows = mysql_query($sqlselect);
                                            // while($data=mysql_fetch_assoc($SelectDataRows)){
                                            //     $last_id=$data['id']+1;
                                            //     $camp_sql = "INSERT INTO `campaigns` (`id`,`username`,`title`,`url`,`country`,`category`,`browser`,`os`,`origin`,`keyword`,`cpm`,`budget`,`status`,`allowed`,`domain_targeted`,`adult_content`,`allow_adult`,`start_date`,`end_date`,`delivery_speed`,`frequency_value`,`frequency_interval`,`dayparting`,`devices`,`devicebrand`,`connectiontype`,`mobilecarrier`,`publishertargeting`, `subidtargeting`, `daily_limit` , `daily_budget_limit`,`blacklisting`,`last_budget_applied`,`cloaking`, `previous_status`,`publishertargeting_all`) VALUES('$last_id','$advertiserValue','$title','$url','$countrypost','$categorypost','$browserpost','$opsyspost','$originpost','$keywordpost','$maxbid','$budget','Pending','2','','$adult_content','$allow_adult','$start_date','$end_date','$dspeed','$frequency','$frequencyperiod','$dayparting','$dvpost','$devicebrandpost','$connectiontypepost','$mobilecarrierpost','$publisherstargetingpost','$subidstargetingpost','$daily_limit', '$daily_budget_limit','$blacklisting_value','$time:$budget','".$q["auto_cloaker"]."', 'New','$publishertargeting_all')";
                                            //     // echo $camp_sql;
                                            //     mysql_query($camp_sql);
                                            //     $campaign_id = $last_id;
                                            // }
                                            $subidstargetingpost = 0;
                                            $blacklisting_value = 0;

                                            if ($selected_ad_format == 116) {
                                                $maxbidToSave = ($maxbid * 1000);
                                                $categoryToSave = "116;";
                                            } else {
                                                $maxbidToSave = $maxbid;
                                                $categoryToSave = $categorypost;
                                            }

                                            $camp_sql = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`category`,`ad_format`,`browser`,`os`,`origin`,`keyword`,`cpm`,`status`,`allowed`,
                            `domain_targeted`,`adult_content`,`allow_adult`,`start_date`,`end_date`,`delivery_speed`,`frequency_value`,`frequency_interval`,`dayparting`,`devices`,
                            `devicebrand`,`connectiontype`,`mobilecarrier`,`publishertargeting`, `subidtargeting`, `daily_limit` , `daily_budget_limit`,`blacklisting`,
                            `last_budget_applied`,`cloaking`, `previous_status`,`publishertargeting_all`,`campaign_budget`, `user_created`) 
                            VALUES('$advertiserValue','$title','$url','$countrypost','{$categoryToSave}','$selected_ad_format','$browserpost','$opsyspost','$originpost','$keywordpost','{$maxbidToSave}','Pending','2',
                            '','$adult_content','$allow_adult','$start_date','$end_date','$dspeed','$frequency','$frequencyperiod','$dayparting','$dvpost','$devicebrandpost','$connectiontypepost',
                            '$mobilecarrierpost','$publisherstargetingpost','$subidstargetingpost','$daily_limit', '$daily_budget_limit','$blacklisting_value','$time:$budget',
                            '" . $q["auto_cloaker"] . "', 'New','$publishertargeting_all', '$campaign_budget', '$user')";
                                            // echo $camp_sql;
                                            $abc = mysql_query($camp_sql);
                                            if (!$abc) {
                                                echo '<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <h4><i class="fa fa-danger"></i> MYSQL Validation Error!</h4>
                                <p>Invalid query: ' . mysql_error() . '</p>
                                </div>';
                                            } else {
                                                $campaign_id = $new_campaign_id = mysql_insert_id();
                                                if ($new_campaign_id && $selected_ad_format == 116) {
                                                    // Insert sub categories of the branded campaign
                                                    $campaign_sub_categories_query = "INSERT INTO `campaign_sub_categories` (`campaign_id`, `category_id`, `sub_category_id`, `specialization`) VALUES ";
                                                    $campaign_sub_categories_values = [];
                                                    array_unshift($selected_traffic_types, '*');
                                                    foreach ($selected_traffic_types as $selected_traffic_type_id) {
                                                        $campaign_sub_categories_row = [
                                                            'campaign_id' => $new_campaign_id,
                                                            'category_id' => 116,
                                                            'sub_category_id' => $selected_traffic_type_id === '*' ? "'*'" : $selected_traffic_type_id,
                                                            'specialization' => $selected_traffic_type_id !== '*' ? 100 : 0,
                                                        ];
                                                        $campaign_sub_categories_values[] = "(" . implode(', ', $campaign_sub_categories_row) . ")";
                                                    }
                                                    $campaign_sub_categories_query = $campaign_sub_categories_query . implode(', ', $campaign_sub_categories_values) . ";";
                                                    mysql_query($campaign_sub_categories_query);
                                                }

                                                // ** Publisher
                                                $publishersIds = array();
                                                if ($pt == 'all') {
                                                    mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','*','*','100', now(), now())");
                                                } elseif ($pt == 'selected') {
                                                    foreach ($publisherspre as $key => $publisher_ids) {
                                                        $publishersIds[] = $publisher_ids;
                                                        mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','$publisher_ids','*','100', now(), now())");
                                                    }
                                                    mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','*','*','0', now(), now())");
                                                } elseif ($pt == 'selectedexec') {
                                                    foreach ($publisherspre as $key => $publisher_ids) {
                                                        mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','$publisher_ids','*','0', now(), now())");
                                                    }
                                                    mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','*','*','100', now(), now())");
                                                }

                                                // ** Subids
                                                $subiddd = explode("\n", $_REQUEST['publisher_subid']);
                                                $subiddd = array_filter($subiddd, 'trim');
                                                if ($subid == 'all') {
                                                    mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','*','*','100', now(), now())");
                                                } elseif ($subid == 'white') {
                                                    foreach ($subiddd as $subb) {
                                                        $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                                                        if (in_array($pubidsnew, $publishersIds) || $pt == 'all') {
                                                            $updatewhitelist = "INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','$pubidsnew','*','0', now(), now())";
                                                            mysql_query($updatewhitelist);
                                                        } else {
                                                            $updatewhitelist = "INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','$pubidsnew','*','100', now(), now())";
                                                            mysql_query($updatewhitelist);
                                                        }
                                                        $subidnew1 = substr($subb, strpos($subb, '.'));
                                                        $subidnew = ltrim($subidnew1, '.');
                                                        mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','$pubidsnew','$subidnew','100', now(), now())");
                                                    }
                                                    if ($pt == 'all') {
                                                        $sql = "REPLACE INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','*','*','0', now(), now())";
                                                        mysql_query("REPLACE INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','*','*','0', now(), now())");
                                                    }
                                                } elseif ($subid == 'black') {
                                                    foreach ($subiddd as $subb) {
                                                        $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                                                        if (in_array($pubidsnew, $publishersIds) || $pt == 'all') {
                                                            $updateblacklist = "INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','$pubidsnew','*','100', now(), now())";
                                                            mysql_query($updateblacklist);
                                                        } else {
                                                            $updateblacklist = "INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','$pubidsnew','*','0', now(), now())";
                                                            mysql_query($updateblacklist);
                                                        }
                                                        $subidnew1 = substr($subb, strpos($subb, '.'));
                                                        $subidnew = ltrim($subidnew1, '.');
                                                        $dt = explode(".", $subb);
                                                        mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','$pubidsnew','$subidnew','0', now(), now())");
                                                    }
                                                    if ($pt == 'all') {
                                                        mysql_query("REPLACE INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$campaign_id','*','*','100', now(), now())");
                                                    }
                                                }

                                                // ** Domain
                                                if ($domainSelected == 'all') {
                                                    mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`, `date_created`, `date_updated`) VALUES('$campaign_id','*','100', now(), now())");
                                                } elseif ($domainSelected == 'white') {
                                                    foreach ($domains as $domainValue) {
                                                        mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`, `date_created`, `date_updated`) VALUES('$campaign_id','$domainValue','100', now(), now())");
                                                    }
                                                    mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`, `date_created`, `date_updated`) VALUES('$campaign_id','*','0', now(), now())");
                                                } elseif ($domainSelected == 'black') {
                                                    foreach ($domains as $domainValue) {
                                                        // $dt = explode(".",$subb);
                                                        mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`, `date_created`, `date_updated`) VALUES('$campaign_id','$domainValue','0', now(), now())");
                                                    }
                                                    mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`, `date_created`, `date_updated`) VALUES('$campaign_id','*','100', now(), now())");
                                                }
                                                // mysql_query("UPDATE `users` SET `money`=`money`-'$budget' WHERE `username`='$user'");
                                                echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                                <p>You have successfully submitted your campaign for verification.</p>
                                </div>';
                                            }
                                        }
                                    } // if isset post dosub close
                                    ?>
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label for="advertiser">Advertiser :</label>
                                        </div>
                                        <div class="col-md-5">
                                            <select class="form-control select2" name="advertiser" id="advertiser"
                                                    autocomplete=off data-placeholder="SELECT ADVERTISER">
                                                <option></option>
                                                <?php foreach( $arAdvertiserList as $rowAd ) { ?>
                                                    <option value="<?php echo $rowAd['username']; ?>"
                                                        <?php if ($rowAd['username'] == $selected_advertiser) {
                                                            echo 'selected';
                                                        } ?>
                                                            data-isvip="<?php echo $rowAd['myDSP'] == 1 && $rowAd['couponCategory'] == 1 ? 1 : 0; ?>"> <?php echo $rowAd['username']; ?> (<?php echo $rowAd['id']; ?>)</option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label>Campaign Name :</label>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" name="title" class="form-control"
                                                   placeholder="Campaign title"
                                                   value="<?= htmlspecialchars($_REQUEST['title'], ENT_QUOTES); ?>">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label>Landing URL :</label>
                                        </div>
                                        <div class="col-md-8 landinput">
                                            <input type="text" name="url" id="url" class="form-control"
                                                   placeholder="Include the http:// part"
                                                   value="<?= htmlspecialchars($_REQUEST['url'], ENT_QUOTES); ?>">
                                            <div class="infotoggle">
                                                <a href="javascript:void(0)"><i class="fa fa-info-circle fa-fw"></i></a>
                                            </div>
                                            <div class="landurlbox">
                                                <h4>Macros</h4>
                                                <div class="landbtmurls">
                                                    <ul>
                                                        <li><span class="macro"
                                                                  data-value="[CLICK_ID]">[CLICK_ID]:</span> id for
                                                            pixel tracking
                                                        </li>
                                                        <li><span class="macro" data-value="[CAMPAIGN_ID]">[CAMPAIGN_ID]:</span>
                                                            campaign id
                                                        </li>
                                                        <li><span class="macro" data-value="[PUBLISHER_ID]">[PUBLISHER_ID]:</span>
                                                            publisher id
                                                        </li>
                                                        <li><span class="macro" data-value="[SUB_ID]">[SUB_ID]:</span>
                                                            publisher sub id
                                                        </li>
                                                        <li><span class="macro" data-value="[IP]">[IP]:</span> visitor
                                                            ip
                                                        </li>
                                                        <li><span class="macro" data-value="[COUNTRY]">[COUNTRY]:</span>
                                                            country
                                                        </li>
                                                        <li><span class="macro"
                                                                  data-value="[LANGUAGE]">[LANGUAGE]:</span> browser
                                                            language
                                                        </li>
                                                        <li><span class="macro" data-value="[DEVICE]">[DEVICE]:</span>
                                                            device type
                                                        </li>
                                                        <li><span class="macro" data-value="[BROWSER]">[BROWSER]:</span>
                                                            browser name
                                                        </li>
                                                        <li><span class="macro" data-value="[OS]">[OS]:</span> operating
                                                            system
                                                        </li>
                                                        <li><span class="macro" data-value="[COST]">[COST]:</span>
                                                            impression cost
                                                        </li>
                                                        <li><span class="macro" data-value="[TIME]">[TIME]:</span> click
                                                            date time
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label>Start/End date :</label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" name="startend" class="form-control"
                                                   placeholder="Optional"
                                                   value="<?= htmlspecialchars($_REQUEST['startend'], ENT_QUOTES); ?>"
                                                   autocomplete=off>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label>Countries :</label>
                                        </div>
                                        <div class="col-md-8 countrySelection">
                                            <div class="radio radio-inline mblfull480" style="width:35%">
                                                <input id=coall type="radio" name="co" value="all"
                                                       style="float:left;" <?php if ($_REQUEST['co'] == 'all') {
                                                    echo 'checked';
                                                }
                                                if ($_REQUEST['co'] == '') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="/*document.getElementById('cos').style.display='none';*/decrminbid(0.50);"/>
                                                <label for=coall style="font-weight:400; margin-right:10px;">
                                                    All countries
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-success mblfull480" style="width:50%">
                                                <input id=coselected type="radio" name="co" value="selected"
                                                       style="float:left;" <?php if ($_REQUEST['co'] == 'selected') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="/*document.getElementById('cos').style.display='';*/incrminbid(0.50);"/>
                                                <label for=coselected style="font-weight:400;margin-left:10px;"
                                                       data-toggle="tooltip" <?php /* title="Geotargeting increases the minimum bid by $0.50 USD" */ ?> >
                                                    Selected countries
                                                </label>
                                            </div>
                                            <?php
                                            /* echo "<pre>";
                    echo "here";
                    print_r($_REQUEST['co']);*/
                                            ?>
                                            <div id="cos" <?php //if($_REQUEST['co'] == '') { echo 'style="display:none;"'; } ?>>
                                                <div class="clearfix" style="margin-bottom:5px;"></div>
                                                <select class="select2" name="country[]" id="country" multiple
                                                        autocomplete=off>
                                                    <option value='AF' <?php if (in_array('AF', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Afghanistan ( AF )
                                                    </option>
                                                    <option value='AX' <?php if (in_array('AX', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Aland Islands ( AX )
                                                    </option>
                                                    <option value='AL' <?php if (in_array('AL', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Albania ( AL )
                                                    </option>
                                                    <option value='DZ' <?php if (in_array('DZ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Algeria ( DZ )
                                                    </option>
                                                    <option value='AS' <?php if (in_array('AS', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>American Samoa ( AS )
                                                    </option>
                                                    <option value='AD' <?php if (in_array('AD', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Andorra ( AD )
                                                    </option>
                                                    <option value='AO' <?php if (in_array('AO', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Angola ( AO )
                                                    </option>
                                                    <option value='AI' <?php if (in_array('AI', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Anguilla ( AI )
                                                    </option>
                                                    <option value='AQ' <?php if (in_array('AQ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Antarctica ( AQ )
                                                    </option>
                                                    <option value='AG' <?php if (in_array('AG', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Antigua and Barbuda ( AG )
                                                    </option>
                                                    <option value='AR' <?php if (in_array('AR', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Argentina ( AR )
                                                    </option>
                                                    <option value='AM' <?php if (in_array('AM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Armenia ( AM )
                                                    </option>
                                                    <option value='AW' <?php if (in_array('AW', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Aruba ( AW )
                                                    </option>
                                                    <option value='AP' <?php if (in_array('AP', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Asia/Pacific Region ( AP )
                                                    </option>
                                                    <option value='AU' <?php if (in_array('AU', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Australia ( AU )
                                                    </option>
                                                    <option value='AT' <?php if (in_array('AT', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Austria ( AT )
                                                    </option>
                                                    <option value='AZ' <?php if (in_array('AZ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Azerbaijan ( AZ )
                                                    </option>
                                                    <option value='BS' <?php if (in_array('BS', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Bahamas ( BS )
                                                    </option>
                                                    <option value='BH' <?php if (in_array('BH', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Bahrain ( BH )
                                                    </option>
                                                    <option value='BD' <?php if (in_array('BD', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Bangladesh ( BD )
                                                    </option>
                                                    <option value='BB' <?php if (in_array('BB', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Barbados ( BB )
                                                    </option>
                                                    <option value='BY' <?php if (in_array('BY', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Belarus ( BY )
                                                    </option>
                                                    <option value='BE' <?php if (in_array('BE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Belgium ( BE )
                                                    </option>
                                                    <option value='BZ' <?php if (in_array('BZ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Belize ( BZ )
                                                    </option>
                                                    <option value='BJ' <?php if (in_array('BJ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Benin ( BJ )
                                                    </option>
                                                    <option value='BM' <?php if (in_array('BM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Bermuda ( BM )
                                                    </option>
                                                    <option value='BT' <?php if (in_array('BT', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Bhutan ( BT )
                                                    </option>
                                                    <option value='BO' <?php if (in_array('BO', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Bolivia ( BO )
                                                    </option>
                                                    <option value='BA' <?php if (in_array('BA', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Bosnia and Herzegovina ( BA )
                                                    </option>
                                                    <option value='BW' <?php if (in_array('BW', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Botswana ( BW )
                                                    </option>
                                                    <option value='BV' <?php if (in_array('BV', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Bouvet Island ( BV )
                                                    </option>
                                                    <option value='BR' <?php if (in_array('BR', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Brazil ( BR )
                                                    </option>
                                                    <option value='IO' <?php if (in_array('IO', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>British Indian Ocean Territory ( IO )
                                                    </option>
                                                    <option value='BN' <?php if (in_array('BN', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Brunei Darussalam ( BN )
                                                    </option>
                                                    <option value='BG' <?php if (in_array('BG', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Bulgaria ( BG )
                                                    </option>
                                                    <option value='BF' <?php if (in_array('BF', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Burkina Faso ( BF )
                                                    </option>
                                                    <option value='BI' <?php if (in_array('BI', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Burundi ( BI )
                                                    </option>
                                                    <option value='KH' <?php if (in_array('KH', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Cambodia ( KH )
                                                    </option>
                                                    <option value='CM' <?php if (in_array('CM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Cameroon ( CM )
                                                    </option>
                                                    <option value='CA' <?php if (in_array('CA', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Canada ( CA )
                                                    </option>
                                                    <option value='CV' <?php if (in_array('CV', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Cape Verde ( CV )
                                                    </option>
                                                    <option value='KY' <?php if (in_array('KY', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Cayman Islands ( KY )
                                                    </option>
                                                    <option value='CF' <?php if (in_array('CF', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Central African Republic ( CF )
                                                    </option>
                                                    <option value='TD' <?php if (in_array('TD', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Chad ( TD )
                                                    </option>
                                                    <option value='CL' <?php if (in_array('CL', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Chile ( CL )
                                                    </option>
                                                    <option value='CN' <?php if (in_array('CN', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>China ( CN )
                                                    </option>
                                                    <option value='CX' <?php if (in_array('CX', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Christmas Island ( CX )
                                                    </option>
                                                    <option value='CC' <?php if (in_array('CC', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Cocos (Keeling) Islands ( CC )
                                                    </option>
                                                    <option value='CO' <?php if (in_array('CO', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Colombia ( CO )
                                                    </option>
                                                    <option value='KM' <?php if (in_array('KM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Comoros ( KM )
                                                    </option>
                                                    <option value='CG' <?php if (in_array('CG', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Congo ( CG )
                                                    </option>
                                                    <option value='CD' <?php if (in_array('CD', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Congo, The Democratic Republic of the ( CD )
                                                    </option>
                                                    <option value='CK' <?php if (in_array('CK', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Cook Islands ( CK )
                                                    </option>
                                                    <option value='CR' <?php if (in_array('CR', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Costa Rica ( CR )
                                                    </option>
                                                    <option value='CI' <?php if (in_array('CI', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Cote D'Ivoire ( CI )
                                                    </option>
                                                    <option value='HR' <?php if (in_array('HR', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Croatia ( HR )
                                                    </option>
                                                    <option value='CU' <?php if (in_array('CU', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Cuba ( CU )
                                                    </option>
                                                    <option value='CY' <?php if (in_array('CY', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Cyprus ( CY )
                                                    </option>
                                                    <option value='CZ' <?php if (in_array('CZ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Czech Republic ( CZ )
                                                    </option>
                                                    <option value='DK' <?php if (in_array('DK', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Denmark ( DK )
                                                    </option>
                                                    <option value='DJ' <?php if (in_array('DJ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Djibouti ( DJ )
                                                    </option>
                                                    <option value='DM' <?php if (in_array('DM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Dominica ( DM )
                                                    </option>
                                                    <option value='DO' <?php if (in_array('DO', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Dominican Republic ( DO )
                                                    </option>
                                                    <option value='EC' <?php if (in_array('EC', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Ecuador ( EC )
                                                    </option>
                                                    <option value='EG' <?php if (in_array('EG', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Egypt ( EG )
                                                    </option>
                                                    <option value='SV' <?php if (in_array('SV', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>El Salvador ( SV )
                                                    </option>
                                                    <option value='GQ' <?php if (in_array('GQ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Equatorial Guinea ( GQ )
                                                    </option>
                                                    <option value='ER' <?php if (in_array('ER', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Eritrea ( ER )
                                                    </option>
                                                    <option value='EE' <?php if (in_array('EE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Estonia ( EE )
                                                    </option>
                                                    <option value='ET' <?php if (in_array('ET', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Ethiopia ( ET )
                                                    </option>
                                                    <option value='EU' <?php if (in_array('EU', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Europe ( EU )
                                                    </option>
                                                    <option value='FK' <?php if (in_array('FK', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Falkland Islands (Malvinas) ( FK )
                                                    </option>
                                                    <option value='FO' <?php if (in_array('FO', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Faroe Islands ( FO )
                                                    </option>
                                                    <option value='FJ' <?php if (in_array('FJ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Fiji ( FJ )
                                                    </option>
                                                    <option value='FI' <?php if (in_array('FI', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Finland ( FI )
                                                    </option>
                                                    <option value='FR' <?php if (in_array('FR', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>France ( FR )
                                                    </option>
                                                    <option value='GF' <?php if (in_array('GF', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>French Guiana ( GF )
                                                    </option>
                                                    <option value='PF' <?php if (in_array('PF', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>French Polynesia ( PF )
                                                    </option>
                                                    <option value='TF' <?php if (in_array('TF', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>French Southern Territories ( TF )
                                                    </option>
                                                    <option value='GA' <?php if (in_array('GA', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Gabon ( GA )
                                                    </option>
                                                    <option value='GM' <?php if (in_array('GM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Gambia ( GM )
                                                    </option>
                                                    <option value='GE' <?php if (in_array('GE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Georgia ( GE )
                                                    </option>
                                                    <option value='DE' <?php if (in_array('DE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Germany ( DE )
                                                    </option>
                                                    <option value='GH' <?php if (in_array('GH', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Ghana ( GH )
                                                    </option>
                                                    <option value='GI' <?php if (in_array('GI', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Gibraltar ( GI )
                                                    </option>
                                                    <option value='GR' <?php if (in_array('GR', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Greece ( GR )
                                                    </option>
                                                    <option value='GL' <?php if (in_array('GL', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Greenland ( GL )
                                                    </option>
                                                    <option value='GD' <?php if (in_array('GD', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Grenada ( GD )
                                                    </option>
                                                    <option value='GP' <?php if (in_array('GP', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Guadeloupe ( GP )
                                                    </option>
                                                    <option value='GU' <?php if (in_array('GU', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Guam ( GU )
                                                    </option>
                                                    <option value='GT' <?php if (in_array('GT', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Guatemala ( GT )
                                                    </option>
                                                    <option value='GG' <?php if (in_array('GG', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Guernsey ( GG )
                                                    </option>
                                                    <option value='GN' <?php if (in_array('GN', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Guinea ( GN )
                                                    </option>
                                                    <option value='GW' <?php if (in_array('GW', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Guinea-Bissau ( GW )
                                                    </option>
                                                    <option value='GY' <?php if (in_array('GY', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Guyana ( GY )
                                                    </option>
                                                    <option value='HT' <?php if (in_array('HT', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Haiti ( HT )
                                                    </option>
                                                    <option value='HM' <?php if (in_array('HM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Heard Island and McDonald Islands ( HM )
                                                    </option>
                                                    <option value='VA' <?php if (in_array('VA', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Holy See (Vatican City State) ( VA )
                                                    </option>
                                                    <option value='HN' <?php if (in_array('HN', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Honduras ( HN )
                                                    </option>
                                                    <option value='HK' <?php if (in_array('HK', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Hong Kong ( HK )
                                                    </option>
                                                    <option value='HU' <?php if (in_array('HU', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Hungary ( HU )
                                                    </option>
                                                    <option value='IS' <?php if (in_array('IS', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Iceland ( IS )
                                                    </option>
                                                    <option value='IN' <?php if (in_array('IN', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>India ( IN )
                                                    </option>
                                                    <option value='ID' <?php if (in_array('ID', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Indonesia ( ID )
                                                    </option>
                                                    <option value='IQ' <?php if (in_array('IQ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Iraq ( IQ )
                                                    </option>
                                                    <option value='IE' <?php if (in_array('IE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Ireland ( IE )
                                                    </option>
                                                    <option value='IM' <?php if (in_array('IM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Isle of Man ( IM )
                                                    </option>
                                                    <option value='IL' <?php if (in_array('IL', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Israel ( IL )
                                                    </option>
                                                    <option value='IT' <?php if (in_array('IT', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Italy ( IT )
                                                    </option>
                                                    <option value='JM' <?php if (in_array('JM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Jamaica ( JM )
                                                    </option>
                                                    <option value='JP' <?php if (in_array('JP', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Japan ( JP )
                                                    </option>
                                                    <option value='JE' <?php if (in_array('JE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Jersey ( JE )
                                                    </option>
                                                    <option value='JO' <?php if (in_array('JO', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Jordan ( JO )
                                                    </option>
                                                    <option value='KZ' <?php if (in_array('KZ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Kazakhstan ( KZ )
                                                    </option>
                                                    <option value='KE' <?php if (in_array('KE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Kenya ( KE )
                                                    </option>
                                                    <option value='KI' <?php if (in_array('KI', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Kiribati ( KI )
                                                    </option>
                                                    <option value='KP' <?php if (in_array('KP', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Korea, Democratic People's Republic of ( KP )
                                                    </option>
                                                    <option value='KR' <?php if (in_array('KR', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Korea, Republic of ( KR )
                                                    </option>
                                                    <option value='XK' <?php if (in_array('XK', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Kosovo ( XK )
                                                    </option>
                                                    <option value='KW' <?php if (in_array('KW', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Kuwait ( KW )
                                                    </option>
                                                    <option value='KG' <?php if (in_array('KG', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Kyrgyzstan ( KG )
                                                    </option>
                                                    <option value='LA' <?php if (in_array('LA', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Lao People's Democratic Republic ( LA )
                                                    </option>
                                                    <option value='LV' <?php if (in_array('LV', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Latvia ( LV )
                                                    </option>
                                                    <option value='LB' <?php if (in_array('LB', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Lebanon ( LB )
                                                    </option>
                                                    <option value='LS' <?php if (in_array('LS', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Lesotho ( LS )
                                                    </option>
                                                    <option value='LR' <?php if (in_array('LR', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Liberia ( LR )
                                                    </option>
                                                    <option value='LY' <?php if (in_array('LY', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Libyan Arab Jamahiriya ( LY )
                                                    </option>
                                                    <option value='LI' <?php if (in_array('LI', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Liechtenstein ( LI )
                                                    </option>
                                                    <option value='LT' <?php if (in_array('LT', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Lithuania ( LT )
                                                    </option>
                                                    <option value='LU' <?php if (in_array('LU', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Luxembourg ( LU )
                                                    </option>
                                                    <option value='MO' <?php if (in_array('MO', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Macau ( MO )
                                                    </option>
                                                    <option value='MK' <?php if (in_array('MK', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Macedonia ( MK )
                                                    </option>
                                                    <option value='MG' <?php if (in_array('MG', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Madagascar ( MG )
                                                    </option>
                                                    <option value='MW' <?php if (in_array('MW', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Malawi ( MW )
                                                    </option>
                                                    <option value='MY' <?php if (in_array('MY', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Malaysia ( MY )
                                                    </option>
                                                    <option value='MV' <?php if (in_array('MV', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Maldives ( MV )
                                                    </option>
                                                    <option value='ML' <?php if (in_array('ML', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Mali ( ML )
                                                    </option>
                                                    <option value='MT' <?php if (in_array('MT', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Malta ( MT )
                                                    </option>
                                                    <option value='MH' <?php if (in_array('MH', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Marshall Islands ( MH )
                                                    </option>
                                                    <option value='MQ' <?php if (in_array('MQ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Martinique ( MQ )
                                                    </option>
                                                    <option value='MR' <?php if (in_array('MR', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Mauritania ( MR )
                                                    </option>
                                                    <option value='MU' <?php if (in_array('MU', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Mauritius ( MU )
                                                    </option>
                                                    <option value='YT' <?php if (in_array('YT', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Mayotte ( YT )
                                                    </option>
                                                    <option value='MX' <?php if (in_array('MX', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Mexico ( MX )
                                                    </option>
                                                    <option value='FM' <?php if (in_array('FM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Micronesia, Federated States of ( FM )
                                                    </option>
                                                    <option value='MD' <?php if (in_array('MD', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Moldova, Republic of ( MD )
                                                    </option>
                                                    <option value='MC' <?php if (in_array('MC', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Monaco ( MC )
                                                    </option>
                                                    <option value='MN' <?php if (in_array('MN', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Mongolia ( MN )
                                                    </option>
                                                    <option value='ME' <?php if (in_array('ME', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Montenegro ( ME )
                                                    </option>
                                                    <option value='MS' <?php if (in_array('MS', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Montserrat ( MS )
                                                    </option>
                                                    <option value='MA' <?php if (in_array('MA', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Morocco ( MA )
                                                    </option>
                                                    <option value='MZ' <?php if (in_array('MZ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Mozambique ( MZ )
                                                    </option>
                                                    <option value='MM' <?php if (in_array('MM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Myanmar ( MM )
                                                    </option>
                                                    <option value='NA' <?php if (in_array('NA', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Namibia ( NA )
                                                    </option>
                                                    <option value='NR' <?php if (in_array('NR', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Nauru ( NR )
                                                    </option>
                                                    <option value='NP' <?php if (in_array('NP', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Nepal ( NP )
                                                    </option>
                                                    <option value='NL' <?php if (in_array('NL', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Netherlands ( NL )
                                                    </option>
                                                    <option value='AN' <?php if (in_array('AN', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Netherlands Antilles ( AN )
                                                    </option>
                                                    <option value='NC' <?php if (in_array('NC', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>New Caledonia ( NC )
                                                    </option>
                                                    <option value='NZ' <?php if (in_array('NZ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>New Zealand ( NZ )
                                                    </option>
                                                    <option value='NI' <?php if (in_array('NI', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Nicaragua ( NI )
                                                    </option>
                                                    <option value='NE' <?php if (in_array('NE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Niger ( NE )
                                                    </option>
                                                    <option value='NG' <?php if (in_array('NG', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Nigeria ( NG )
                                                    </option>
                                                    <option value='NU' <?php if (in_array('NU', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Niue ( NU )
                                                    </option>
                                                    <option value='NF' <?php if (in_array('NF', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Norfolk Island ( NF )
                                                    </option>
                                                    <option value='MP' <?php if (in_array('MP', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Northern Mariana Islands ( MP )
                                                    </option>
                                                    <option value='NO' <?php if (in_array('NO', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Norway ( NO )
                                                    </option>
                                                    <option value='OM' <?php if (in_array('OM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Oman ( OM )
                                                    </option>
                                                    <option value='PK' <?php if (in_array('PK', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Pakistan ( PK )
                                                    </option>
                                                    <option value='PW' <?php if (in_array('PW', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Palau ( PW )
                                                    </option>
                                                    <option value='PS' <?php if (in_array('PS', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Palestinian Territory, Occupied ( PS )
                                                    </option>
                                                    <option value='PA' <?php if (in_array('PA', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Panama ( PA )
                                                    </option>
                                                    <option value='PG' <?php if (in_array('PG', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Papua New Guinea ( PG )
                                                    </option>
                                                    <option value='PY' <?php if (in_array('PY', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Paraguay ( PY )
                                                    </option>
                                                    <option value='PE' <?php if (in_array('PE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Peru ( PE )
                                                    </option>
                                                    <option value='PH' <?php if (in_array('PH', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Philippines ( PH )
                                                    </option>
                                                    <option value='PN' <?php if (in_array('PN', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Pitcairn Islands ( PN )
                                                    </option>
                                                    <option value='PL' <?php if (in_array('PL', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Poland ( PL )
                                                    </option>
                                                    <option value='PT' <?php if (in_array('PT', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Portugal ( PT )
                                                    </option>
                                                    <option value='PR' <?php if (in_array('PR', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Puerto Rico ( PR )
                                                    </option>
                                                    <option value='QA' <?php if (in_array('QA', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Qatar ( QA )
                                                    </option>
                                                    <option value='RE' <?php if (in_array('RE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Reunion ( RE )
                                                    </option>
                                                    <option value='RO' <?php if (in_array('RO', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Romania ( RO )
                                                    </option>
                                                    <option value='RU' <?php if (in_array('RU', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Russian Federation ( RU )
                                                    </option>
                                                    <option value='RW' <?php if (in_array('RW', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Rwanda ( RW )
                                                    </option>
                                                    <option value='BL' <?php if (in_array('BL', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Saint Barthelemy ( BL )
                                                    </option>
                                                    <option value='SH' <?php if (in_array('SH', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Saint Helena ( SH )
                                                    </option>
                                                    <option value='KN' <?php if (in_array('KN', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Saint Kitts and Nevis ( KN )
                                                    </option>
                                                    <option value='LC' <?php if (in_array('LC', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Saint Lucia ( LC )
                                                    </option>
                                                    <option value='MF' <?php if (in_array('MF', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Saint Martin ( MF )
                                                    </option>
                                                    <option value='PM' <?php if (in_array('PM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Saint Pierre and Miquelon ( PM )
                                                    </option>
                                                    <option value='VC' <?php if (in_array('VC', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Saint Vincent and the Grenadines ( VC )
                                                    </option>
                                                    <option value='WS' <?php if (in_array('WS', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Samoa ( WS )
                                                    </option>
                                                    <option value='SM' <?php if (in_array('SM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>San Marino ( SM )
                                                    </option>
                                                    <option value='ST' <?php if (in_array('ST', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Sao Tome and Principe ( ST )
                                                    </option>
                                                    <option value='SA' <?php if (in_array('SA', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Saudi Arabia ( SA )
                                                    </option>
                                                    <option value='SN' <?php if (in_array('SN', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Senegal ( SN )
                                                    </option>
                                                    <option value='RS' <?php if (in_array('RS', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Serbia ( RS )
                                                    </option>
                                                    <option value='SC' <?php if (in_array('SC', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Seychelles ( SC )
                                                    </option>
                                                    <option value='SL' <?php if (in_array('SL', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Sierra Leone ( SL )
                                                    </option>
                                                    <option value='SG' <?php if (in_array('SG', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Singapore ( SG )
                                                    </option>
                                                    <option value='SK' <?php if (in_array('SK', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Slovakia ( SK )
                                                    </option>
                                                    <option value='SI' <?php if (in_array('SI', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Slovenia ( SI )
                                                    </option>
                                                    <option value='SB' <?php if (in_array('SB', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Solomon Islands ( SB )
                                                    </option>
                                                    <option value='SO' <?php if (in_array('SO', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Somalia ( SO )
                                                    </option>
                                                    <option value='ZA' <?php if (in_array('ZA', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>South Africa ( ZA )
                                                    </option>
                                                    <option value='GS' <?php if (in_array('GS', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>South Georgia and the South Sandwich Islands ( GS )
                                                    </option>
                                                    <option value='ES' <?php if (in_array('ES', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Spain ( ES )
                                                    </option>
                                                    <option value='LK' <?php if (in_array('LK', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Sri Lanka ( LK )
                                                    </option>
                                                    <option value='SR' <?php if (in_array('SR', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Suriname ( SR )
                                                    </option>
                                                    <option value='SJ' <?php if (in_array('SJ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Svalbard and Jan Mayen ( SJ )
                                                    </option>
                                                    <option value='SZ' <?php if (in_array('SZ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Swaziland ( SZ )
                                                    </option>
                                                    <option value='SE' <?php if (in_array('SE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Sweden ( SE )
                                                    </option>
                                                    <option value='CH' <?php if (in_array('CH', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Switzerland ( CH )
                                                    </option>
                                                    <option value='TW' <?php if (in_array('TW', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Taiwan ( TW )
                                                    </option>
                                                    <option value='TJ' <?php if (in_array('TJ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Tajikistan ( TJ )
                                                    </option>
                                                    <option value='TZ' <?php if (in_array('TZ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Tanzania, United Republic of ( TZ )
                                                    </option>
                                                    <option value='TH' <?php if (in_array('TH', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Thailand ( TH )
                                                    </option>
                                                    <option value='TL' <?php if (in_array('TL', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Timor-Leste ( TL )
                                                    </option>
                                                    <option value='TG' <?php if (in_array('TG', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Togo ( TG )
                                                    </option>
                                                    <option value='TK' <?php if (in_array('TK', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Tokelau ( TK )
                                                    </option>
                                                    <option value='TO' <?php if (in_array('TO', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Tonga ( TO )
                                                    </option>
                                                    <option value='TT' <?php if (in_array('TT', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Trinidad and Tobago ( TT )
                                                    </option>
                                                    <option value='TN' <?php if (in_array('TN', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Tunisia ( TN )
                                                    </option>
                                                    <option value='TR' <?php if (in_array('TR', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Turkey ( TR )
                                                    </option>
                                                    <option value='TM' <?php if (in_array('TM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Turkmenistan ( TM )
                                                    </option>
                                                    <option value='TC' <?php if (in_array('TC', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Turks and Caicos Islands ( TC )
                                                    </option>
                                                    <option value='TV' <?php if (in_array('TV', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Tuvalu ( TV )
                                                    </option>
                                                    <option value='UG' <?php if (in_array('UG', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Uganda ( UG )
                                                    </option>
                                                    <option value='UA' <?php if (in_array('UA', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Ukraine ( UA )
                                                    </option>
                                                    <option value='AE' <?php if (in_array('AE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>United Arab Emirates ( AE )
                                                    </option>
                                                    <option value='GB' <?php if (in_array('GB', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>United Kingdom ( GB )
                                                    </option>
                                                    <option value='US' <?php if (in_array('US', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>United States ( US )
                                                    </option>
                                                    <option value='UM' <?php if (in_array('UM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>United States Minor Outlying Islands ( UM )
                                                    </option>
                                                    <option value='UY' <?php if (in_array('UY', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Uruguay ( UY )
                                                    </option>
                                                    <option value='UZ' <?php if (in_array('UZ', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Uzbekistan ( UZ )
                                                    </option>
                                                    <option value='VU' <?php if (in_array('VU', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Vanuatu ( VU )
                                                    </option>
                                                    <option value='VE' <?php if (in_array('VE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Venezuela ( VE )
                                                    </option>
                                                    <option value='VN' <?php if (in_array('VN', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Vietnam ( VN )
                                                    </option>
                                                    <option value='VG' <?php if (in_array('VG', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Virgin Islands, British ( VG )
                                                    </option>
                                                    <option value='VI' <?php if (in_array('VI', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Virgin Islands, U.S. ( VG )
                                                    </option>
                                                    <option value='WF' <?php if (in_array('WF', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Wallis and Futuna ( WF )
                                                    </option>
                                                    <option value='EH' <?php if (in_array('EH', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Western Sahara ( EH )
                                                    </option>
                                                    <option value='YE' <?php if (in_array('YE', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Yemen ( YE )
                                                    </option>
                                                    <option value='ZM' <?php if (in_array('ZM', $countryarr)) {
                                                        echo 'selected';
                                                    } ?>>Zambia ( ZM )
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Ad format -->
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label for="ad-format">Ad format :</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div id="ad-formats">
                                                <select id="ad-format" class="select2" disabled="disabled">
                                                    <?php foreach ($ad_formats as $key => $ad_format) { ?>
                                                        <option value='<?php echo $ad_format['id']; ?>' <?php echo $ad_format['id'] == $selected_ad_format ? 'selected="selected"' : ''; ?>><?php echo $ad_format['name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                                <input type="hidden" name="ad_format" value="<?php echo $selected_ad_format; ?>"/>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Traffic Type -->
                                    <div class="row form-group" <?php echo $selected_ad_format != $ad_formats['branded']['id'] ? 'style="display: none;"' : ''; ?>>
                                        <div class="col-md-3 cmntext">
                                            <label for="traffic-type">Traffic Type :</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div id="traffic-types">
                                                <select name="traffic_types[]" id="traffic-type" class="select2"
                                                        multiple>
                                                    <?php foreach ($available_sub_categories as $sub_category_id => $available_sub_category) { ?>
                                                        <option value='<?php echo $sub_category_id; ?>' <?php echo in_array($sub_category_id, $selected_traffic_types) ? 'selected="selected"' : ''; ?>><?php echo $available_sub_category['sub_category_name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="yp-alert alert-traffic-type">
                                                <p>Select at least one traffic type</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Category -->
                                    <div class="row form-group" <?php echo $selected_ad_format == $ad_formats['branded']['id'] ? 'style="display: none;"' : ''; ?>>
                                        <div class="col-md-3 cmntext">
                                            <label>Category of the campaign :</label>
                                        </div>
                                        <div class="col-md-4">
                                            <!-- <div class="radio radio-inline" style="width:35%">
                      <input id=caall type="radio" name="ca" value="all" style="float:left;" <?php if ($_REQUEST['ca'] == 'all') {
                                                echo 'checked';
                                            }
                                            if ($_REQUEST['ca'] == '') {
                                                echo 'checked';
                                            } ?> autocomplete=off onchange="document.getElementById('cas').style.display='none';decrminbid(0.30);"/>
                    <label for=caall style="font-weight:400; margin-right:10px;">
                      All categories
                    </label>
                    </div>
                     
                    <div class="radio radio-inline radio-success" style="width:50%">
                      <input id=caselected type="radio" name="ca" value="selected" style="float:left;" <?php if ($_REQUEST['ca'] == 'selected') {
                                                echo 'checked';
                                            } ?> autocomplete=off onchange="document.getElementById('cas').style.display='';incrminbid(0.30);"/>
                    <label for=caselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Category targeting increases the minimum bid by $0.30 USD" */ ?> >
                      Selected categories
                    </label>
                    </div> -->
                                            <div id="cas">
                                                <div class="clearfix" style="margin-bottom:5px;"></div>
                                                <select class="select2" name="category[]" id="category"
                                                        autocomplete=off>
                                                    <?php
                                                    while ($categoryRow = mysql_fetch_assoc($catquery)) {
                                                        echo $categoryRow['categoryname'];
                                                        if ($admin['couponCategory'] == 0 && $categoryRow['category_id'] == 116) {
                                                        } else {
                                                            ?>
                                                            <option value='<?php echo $categoryRow['category_id']; ?>' <?php if (in_array($categoryRow['category_id'], $categoryarr) || $categoryRow['category_id'] == $_GET['category']) {
                                                                echo 'selected';
                                                            } ?>><?php echo $categoryRow['categoryname']; ?></option>
                                                            <?php
                                                        }
                                                    }
                                                    ?>
                                                    <!-- <option value='100' <?php if (in_array('100', $categoryarr)) {
                                                        echo 'selected';
                                                    } ?>>Business&Finance</option>
                                <option value='101' <?php if (in_array('101', $categoryarr)) {
                                                        echo 'selected';
                                                    } ?>>Dating</option>
                                <option value='102' <?php if (in_array('102', $categoryarr)) {
                                                        echo 'selected';
                                                    } ?>>Downloads&Installs</option>
                                <option value='103' <?php if (in_array('103', $categoryarr)) {
                                                        echo 'selected';
                                                    } ?>>Ecommerce</option>
                                <option value='104' <?php if (in_array('104', $categoryarr)) {
                                                        echo 'selected';
                                                    } ?>>Freebies&Contests</option>
                                <option value='105' <?php if (in_array('105', $categoryarr)) {
                                                        echo 'selected';
                                                    } ?>>Gambling</option>
                                <option value='106' <?php if (in_array('106', $categoryarr)) {
                                                        echo 'selected';
                                                    } ?>>Hobbies&Interests</option>
                                <option value='107' <?php if (in_array('107', $categoryarr)) {
                                                        echo 'selected';
                                                    } ?>>Insurance</option>
                                <option value='108' <?php if (in_array('108', $categoryarr)) {
                                                        echo 'selected';
                                                    } ?>>Gaming</option>
                                <option value='109' <?php if (in_array('109', $categoryarr)) {
                                                        echo 'selected';
                                                    } ?>>Tech Support</option>
                                <option value='110' <?php if (in_array('110', $categoryarr)) {
                                                        echo 'selected';
                                                    } ?>>Training & Education</option>
                                <option value='111' <?php if (in_array('111', $categoryarr)) {
                                                        echo 'selected';
                                                    } ?>>Adult</option>
                                <option value='112' <?php if (in_array('112', $categoryarr)) {
                                                        echo 'selected';
                                                    } ?>>Other</option> -->
                                                    <?php
                                                    /*
                                <option value='1' <?php if(in_array('1',$categoryarr)){ echo 'selected'; } ?>>Adult</option>
                                <option value='2' <?php if(in_array('2',$categoryarr)){ echo 'selected'; } ?>>Arts</option>
                                <option value='3' <?php if(in_array('3',$categoryarr)){ echo 'selected'; } ?>>Automotive/Auto</option>
                                <option value='4' <?php if(in_array('4',$categoryarr)){ echo 'selected'; } ?>>Blog/Chat/Forum</option>
                                <option value='5' <?php if(in_array('5',$categoryarr)){ echo 'selected'; } ?>>Business/Finance</option>
                                <option value='7' <?php if(in_array('7',$categoryarr)){ echo 'selected'; } ?>>Childrens</option>
                                <option value='8' <?php if(in_array('8',$categoryarr)){ echo 'selected'; } ?>>Classifieds</option>
                                <option value='6' <?php if(in_array('6',$categoryarr)){ echo 'selected'; } ?>>Computers</option>
                                <option value='9' <?php if(in_array('9',$categoryarr)){ echo 'selected'; } ?>>Dating</option>
                                <option value='10' <?php if(in_array('10',$categoryarr)){ echo 'selected'; } ?>>Diet/Fitness</option>
                                <option value='15' <?php if(in_array('15',$categoryarr)){ echo 'selected'; } ?>>Downloads</option>
                                <option value='11' <?php if(in_array('11',$categoryarr)){ echo 'selected'; } ?>>Education</option>
                                <option value='12' <?php if(in_array('12',$categoryarr)){ echo 'selected'; } ?>>Entertainment</option>
                                <option value='13' <?php if(in_array('13',$categoryarr)){ echo 'selected'; } ?>>Family</option>
                                <option value='14' <?php if(in_array('14',$categoryarr)){ echo 'selected'; } ?>>Flowers/Greetings</option>
                                <option value='41' <?php if(in_array('41',$categoryarr)){ echo 'selected'; } ?>>Gambling/Casino</option>
                                <option value='16' <?php if(in_array('16',$categoryarr)){ echo 'selected'; } ?>>Games</option>
                                <option value='17' <?php if(in_array('17',$categoryarr)){ echo 'selected'; } ?>>Health</option>
                                <option value='18' <?php if(in_array('18',$categoryarr)){ echo 'selected'; } ?>>Hobbies/Leisure/Special Interests</option>
                                <option value='19' <?php if(in_array('19',$categoryarr)){ echo 'selected'; } ?>>Home/Gardening</option>
                                <option value='20' <?php if(in_array('20',$categoryarr)){ echo 'selected'; } ?>>Image Sharing/Hosting</option>
                                <option value='21' <?php if(in_array('21',$categoryarr)){ echo 'selected'; } ?>>IT/Webmasters</option>
                                <option value='22' <?php if(in_array('22',$categoryarr)){ echo 'selected'; } ?>>Men</option>
                                <option value='23' <?php if(in_array('23',$categoryarr)){ echo 'selected'; } ?>>Movies</option>
                                <option value='24' <?php if(in_array('24',$categoryarr)){ echo 'selected'; } ?>>Music</option>
                                <option value='25' <?php if(in_array('25',$categoryarr)){ echo 'selected'; } ?>>News</option>
                                <option value='40' <?php if(in_array('40',$categoryarr)){ echo 'selected'; } ?>>Other</option>
                                <option value='26' <?php if(in_array('26',$categoryarr)){ echo 'selected'; } ?>>Pets</option>
                                <option value='27' <?php if(in_array('27',$categoryarr)){ echo 'selected'; } ?>>Real Estate</option>
                                <option value='28' <?php if(in_array('28',$categoryarr)){ echo 'selected'; } ?>>Religion/Spirituality</option>
                                <option value='29' <?php if(in_array('29',$categoryarr)){ echo 'selected'; } ?>>Restaurants/Food</option>
                                <option value='30' <?php if(in_array('30',$categoryarr)){ echo 'selected'; } ?>>Science/Technology</option>
                                <option value='31' <?php if(in_array('31',$categoryarr)){ echo 'selected'; } ?>>Search</option>
                                <option value='32' <?php if(in_array('32',$categoryarr)){ echo 'selected'; } ?>>Shopping</option>
                                <option value='33' <?php if(in_array('33',$categoryarr)){ echo 'selected'; } ?>>Social Networking</option>
                                <option value='34' <?php if(in_array('34',$categoryarr)){ echo 'selected'; } ?>>Sports</option>
                                <option value='35' <?php if(in_array('35',$categoryarr)){ echo 'selected'; } ?>>Streaming/Video</option>
                                <option value='36' <?php if(in_array('36',$categoryarr)){ echo 'selected'; } ?>>Style/Fashion</option>
                                <option value='37' <?php if(in_array('37',$categoryarr)){ echo 'selected'; } ?>>Television</option>
                                <option value='38' <?php if(in_array('38',$categoryarr)){ echo 'selected'; } ?>>Travel</option>
                                <option value='39' <?php if(in_array('39',$categoryarr)){ echo 'selected'; } ?>>Women</option>
                            */ ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Start Publisher Type-->
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label>Publishers :</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="radio radio-inline" style="width:35%">
                                                <input id=ptall type="radio" name="pt" value="all"
                                                       style="float:left;" <?php if ($_REQUEST['pt'] == 'all') {
                                                    echo 'checked';
                                                }
                                                if ($_REQUEST['pt'] == '') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('pts').style.display='none';decrminbid(0.30);"/>
                                                <label for=ptall style="font-weight:400; margin-right:10px;">
                                                    All publishers
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-success" style="width:60%;">
                                                <input id=ptselected type="radio" name="pt" value="selected"
                                                       style="float:left;" <?php if ($_REQUEST['pt'] == 'selected') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('pts').style.display='';incrminbid(0.30);"/>
                                                <label for=ptselected style="font-weight:400;margin-left:10px;"
                                                       data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD"*/ ?> >
                                                    Whitelist publishers &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                </label>
                                                <input id=ptselectedexc type="radio" name="pt" value="selectedexec"
                                                       style="float:left;" <?php if ($_REQUEST['pt'] == 'selectedexec') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('pts').style.display='';incrminbid(0.30);"/>
                                                <label for=ptselectedexc style="font-weight:400;margin-left:10px;"
                                                       data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD" */ ?> >
                                                    Blacklist publishers
                                                </label>
                                            </div>
                                            <div id="pts" <?php if ($_REQUEST['pt'] == 'all' || !isset($_REQUEST['pt'])) {
                                                echo 'style="display:none;"';
                                            } ?>>
                                                <div class="clearfix" style="margin-bottom:5px;"></div>
                                                <select size="3" class="select2" name="publishers[]" id="publishers"
                                                        multiple autocomplete=off>
                                                    <?php
                                                    $ids = join(',', array_map('intval', $categoryarr));
                                                    /*  echo "pre";
                                print_r($categoryarr); 
                                echo "I AM HERE";
                                echo "SELECT * FROM `publisher_categories` WHERE `category_id` IN(".$ids.") GROUP BY `publiser_id`";
                                echo "SELECT * FROM `publisher_categories` GROUP BY `publiser_id`";*/
                                                    // echo "SELECT * FROM `publisher_categories` GROUP BY `publiser_id`";
                                                    $result = mysql_query("SELECT * FROM `publisher_categories` GROUP BY `publiser_id`");
                                                    //$result = mysql_query("SELECT * FROM `publishers` WHERE `status`='active'");
                                                    while ($row = mysql_fetch_assoc($result)) {
                                                        if ($row["publiser_id"] > 0) {
                                                            echo '<option value="' . $row["publiser_id"] . '"';
                                                            if (in_array($row["publiser_id"], $publishersarr)) {
                                                                echo 'selected';
                                                            }
                                                            echo '>' . $row["publiser_id"] . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Publisher Type -->
                                    <div class="row form-group">
                                        <div class="col-md-3" align=right>
                                            <label>Subid :</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="radio radio-inline" style="width:35%">
                                                <input id=ptall type="radio" name="st" value="all"
                                                       style="float:left;" <?php if ($_REQUEST['st'] == 'all') {
                                                    echo 'checked';
                                                }
                                                if ($_REQUEST['st'] == '') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('sts').style.display='none';"/>
                                                <label for=ptall style="font-weight:400; margin-right:10px;">
                                                    All publishers subid's
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-success" style="width:60%;">
                                                <input id=stselected type="radio" name="st" value="selected"
                                                       style="float:left;" <?php if ($_REQUEST['st'] == 'selected') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('sts').style.display='';"/>
                                                <label for=stselected style="font-weight:400;margin-left:10px;"
                                                       data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD"*/ ?> >
                                                    Whitelist publishers subid's &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                </label>
                                                <input id=stselectedexc type="radio" name="st" value="selectedexec"
                                                       style="float:left;" <?php if ($_REQUEST['st'] == 'selectedexec') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('sts').style.display='';"/>
                                                <label for=stselectedexc style="font-weight:400;margin-left:10px;"
                                                       data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD" */ ?> >
                                                    Blacklist publishers subid's
                                                </label>
                                                <i class="fa fa-info-circle fa-fw"
                                                   style="line-height:16px;margin-top: 12px;" data-toggle="tooltip"
                                                   title="Format: feedId.subid
                        Enter one entry per line: 
                        1011.test "></i>
                                            </div>
                                            <textarea id="sts"
                                                      name="publisher_subid" <?php if ($_REQUEST['st'] == 'all' || !isset($_REQUEST['st'])) {
                                                echo 'style="display:none;"';
                                            } ?> data-toggle="tooltip"
                                                      title="Format: publisherid.subid"><?php if (isset($_REQUEST['publisher_subid'])) {
                                                    echo $_REQUEST['publisher_subid'];
                                                } ?></textarea>
                                        </div>
                                    </div>
                                    <!-- Start Device Type-->
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label>Devices :</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="radio radio-inline" style="width:35%">
                                                <input id=dvall type="radio" name="dv" value="2"
                                                       style="float:left;"
                                                <?php if (in_array('2', $devicetypearr)) {
                                                    echo 'checked';
                                                }
                                                if (in_array($deviceType, ['2', ''])) {
                                                    echo 'checked';
                                                } ?> autocomplete=off class="device_type_selection"/>
                                                <label for=dvall style="font-weight:400; margin-right:10px;">
                                                    Desktop
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-success" style="width:50%">
                                                <input id=dvselected type="radio" name="dv" value="4"
                                                       style="float:left;"
                                                <?php
                                                    if (in_array('4', $devicetypearr)) {
                                                        echo 'checked';
                                                    }

                                                    if ($deviceType == '4') {
                                                        echo 'checked';
                                                    }
                                                    ?>
                                                       autocomplete=off class="device_type_selection"/>
                                                <label for=dvselected style="font-weight:400;margin-left:10px;"
                                                       data-toggle="tooltip">
                                                    Mobile
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Device Type -->
                                    <div class="row form-group mobile__operating_stytaas_row">
                                        <div class="col-md-3 cmntext">
                                            <label>Operating system :</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="radio radio-inline" style="width:35%">
                                                <input id=osall type="radio" name="os" value="all"
                                                       style="float:left;" <?php if ($_REQUEST['os'] == 'all') {
                                                    echo 'checked';
                                                }
                                                if ($_REQUEST['os'] == '') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('oss').style.display='none';decrminbid(0.30);"/>
                                                <label for=osall style="font-weight:400; margin-right:10px;">
                                                    All operating systems
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-success" style="width:50%">
                                                <input id=osselected type="radio" name="os" value="selected"
                                                       style="float:left;" <?php if ($_REQUEST['os'] == 'selected') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('oss').style.display='';incrminbid(0.30);"/>
                                                <label for=osselected style="font-weight:400;margin-left:10px;"
                                                       data-toggle="tooltip" <?php /* title="Operating system targeting increases the minimum bid by $0.30 USD" */ ?> >
                                                    Selected operating systems
                                                </label>
                                            </div>
                                            <div id="oss" <?php if ($_REQUEST['os'] != 'selected') {
                                                echo 'style="display:none;"';
                                            } ?>>
                                                <div class="clearfix" style="margin-bottom:5px;"></div>
                                                <select class="select2" name="opsys[]" id="opsys" multiple
                                                        autocomplete=off>
                                                    <option value="28"
                                                            class="pc__os" <?php if (in_array('28', $opsysarr)) {
                                                        echo 'selected';
                                                    } ?>>Windows
                                                    </option>
                                                    <option value="15"
                                                            class="pc__os" <?php if (in_array('15', $opsysarr)) {
                                                        echo 'selected';
                                                    } ?>>Mac OS
                                                        <z
                                                        /option>
                                                    <option value="14"
                                                            class="pc__os" <?php if (in_array('14', $opsysarr)) {
                                                        echo 'selected';
                                                    } ?>>Linux
                                                    </option>
                                                    <option value="0"
                                                            class="pc__os" <?php if (in_array('0', $opsysarr)) {
                                                        echo 'selected';
                                                    } ?>>Other PC OS
                                                    </option>
                                                    <option value="2"
                                                            class="mobile__os disabledDiv" <?php if (in_array('2', $opsysarr)) {
                                                        echo 'selected';
                                                    } ?>>Android
                                                    </option>
                                                    <option value="27"
                                                            class="mobile__os disabledDiv" <?php if (in_array('27', $opsysarr)) {
                                                        echo 'selected';
                                                    } ?>>WebOS
                                                    </option>
                                                    <option value="8"
                                                            class="mobile__os disabledDiv" <?php if (in_array('8', $opsysarr)) {
                                                        echo 'selected';
                                                    } ?>>ChromeOS
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- DOMAIN TARGETING STARTS HERE -->
                                    <div class="row form-group mobile_doain_targeting_visible">
                                        <div class="col-md-3" align=right>
                                            <label>Domain targeting :</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="radio radio-inline" style="width:35%">
                                                <input id=l type="radio" name="dt" value="all"
                                                       style="float:left;" <?php if ($_REQUEST['dt'] == 'all') {
                                                    echo 'checked';
                                                }
                                                if ($_REQUEST['dt'] == '') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('dts').style.display='none';"/>
                                                <label for=dtall style="font-weight:400; margin-right:10px;">
                                                    All Domain's
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-success" style="width:60%;">
                                                <input id=dtselected type="radio" name="dt" value="selected"
                                                       style="float:left;" <?php if ($_REQUEST['dt'] == 'selected') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('dts').style.display='';"/>
                                                <label for=dtselected style="font-weight:400;margin-left:10px;"
                                                       data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD"*/ ?> >
                                                    Whitelist Domain's &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                </label>
                                                <input id=dtselectedexc type="radio" name="dt" value="selectedexec"
                                                       style="float:left;" <?php if ($_REQUEST['dt'] == 'selectedexec') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('dts').style.display='';"/>
                                                <label for=dtselectedexc style="font-weight:400;margin-left:10px;"
                                                       data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD" */ ?> >
                                                    Blacklist Domain's
                                                </label>
                                                <i class="fa fa-info-circle fa-fw"
                                                   style="line-height:16px;margin-top: 12px;" data-toggle="tooltip"
                                                   title="Format: yeesshh.com or www.yeesshh.com Enter one entry per line: yeesshh.com 
                         www.yeesshh.com."></i>
                                            </div>
                                            <textarea id="dts" name="domain_targeted"
                                                      style="width:100%; <?php if (!$domain_targeted) {
                                                          echo "display: none;";
                                                      } ?> " data-toggle="tooltip"
                                                      title="Format: One domain per line (Press Enter to add new domain.)"><?php if ($domain_targeted) {
                                                    echo $domain_targeted;
                                                } ?></textarea>
                                        </div>
                                    </div>
                                    <!-- DOMAIN TARGETING ENDS HERE -->
                                    <!-- Start Connection Type-->
                                    <div class="row form-group mobile__connection_row disabledDiv">
                                        <div class="col-md-3 cmntext">
                                            <label>Connection Type :</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="radio radio-inline" style="width:35%">
                                                <input id=ctall type="radio" name="ct" value="all"
                                                       style="float:left;" <?php if ($_REQUEST['ct'] == 'all') {
                                                    echo 'checked';
                                                }
                                                if ($_REQUEST['ct'] == '') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('cts').style.display='none';decrminbid(0.30);"/>
                                                <label for=ctall style="font-weight:400; margin-right:10px;">
                                                    All devices
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-success" style="width:50%">
                                                <input id=ctselected type="radio" name="ct" value="selected"
                                                       style="float:left;" <?php if ($_REQUEST['ct'] == 'selected') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('cts').style.display='';incrminbid(0.30);"/>
                                                <label for=ctselected style="font-weight:400;margin-left:10px;"
                                                       data-toggle="tooltip" <?php /* title="Connection Type targeting increases the minimum bid by $0.30 USD" */ ?> >
                                                    Selected devices
                                                </label>
                                            </div>
                                            <div id="cts" <?php if ($_REQUEST['ct'] != 'selected') {
                                                echo 'style="display:none;"';
                                            } ?>>
                                                <div class="clearfix" style="margin-bottom:5px;"></div>
                                                <select class="select2" name="connectiontype[]" id="connectiontype"
                                                        multiple autocomplete=off>
                                                    <option value="1" <?php if (in_array('1', $connectiontypearr)) {
                                                        echo 'selected';
                                                    } ?>>Wi-Fi
                                                    </option>
                                                    <option value="2" <?php if (in_array('2', $connectiontypearr)) {
                                                        echo 'selected';
                                                    } ?>>Cellular
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Connection Type -->
                                    <!-- Start Mobile Carrier-->
                                    <div class="row form-group mobile__carrier_row disabledDiv">
                                        <div class="col-md-3 cmntext">
                                            <label>Mobile Carrier :</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="radio radio-inline" style="width:35%">
                                                <input id=mcall type="radio" name="mc" value="all"
                                                       style="float:left;" <?php if ($_REQUEST['mc'] == 'all') {
                                                    echo 'checked';
                                                }
                                                if ($_REQUEST['mc'] == '') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('mcs').style.display='none';decrminbid(0.30);"/>
                                                <label for=mcall style="font-weight:400; margin-right:10px;">
                                                    All carriers
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-success" style="width:50%">
                                                <input id=mcselected type="radio" name="mc" value="selected"
                                                       style="float:left;" <?php if ($_REQUEST['mc'] == 'selected') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('mcs').style.display='';incrminbid(0.30);"/>
                                                <label for=mcselected style="font-weight:400;margin-left:10px;"
                                                       data-toggle="tooltip" <?php /* title="Connection Type targeting increases the minimum bid by $0.30 USD" */ ?> >
                                                    Selected carriers
                                                </label>
                                            </div>
                                            <div id="mcs" <?php if ($_REQUEST['mc'] != 'selected') {
                                                echo 'style="display:none;"';
                                            } ?>>
                                                <div class="clearfix" style="margin-bottom:5px;"></div>
                                                <?php /* <option value="1" <?php if(in_array('1',$connectiontypearr)){ echo 'selected'; } ?>>Wi-Fi</option> */ ?>
                                                <label for="filter">Search</label>
                                                <input id='filter' class='k-textbox'/>
                                                <div id="mobilecarrier_view"></div>
                                                <input type="hidden" name="mobilecarrier" id="mobilecarrier">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Mobile Carrier -->
                                    <!-- Start Device Brands-->
                                    <div class="row form-group mobile__brands__row disabledDiv">
                                        <div class="col-md-3 cmntext">
                                            <label>Mobile Brands :</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="radio radio-inline" style="width:35%">
                                                <input id=dball type="radio" name="db" value="all"
                                                       style="float:left;" <?php if ($_REQUEST['db'] == 'all') {
                                                    echo 'checked';
                                                }
                                                if ($_REQUEST['db'] == '') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('dbs').style.display='none';decrminbid(0.30);"/>
                                                <label for=dball style="font-weight:400; margin-right:10px;">
                                                    All brands
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-success" style="width:50%">
                                                <input id=dbselected type="radio" name="db" value="selected"
                                                       style="float:left;" <?php if ($_REQUEST['db'] == 'selected') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('dbs').style.display='';incrminbid(0.30);"/>
                                                <label for=dbselected style="font-weight:400;margin-left:10px;"
                                                       data-toggle="tooltip" <?php /* title="Device Type targeting increases the minimum bid by $0.30 USD" */ ?> >
                                                    Selected brands
                                                </label>
                                            </div>
                                            <div id="dbs" <?php if ($_REQUEST['db'] != 'selected') {
                                                echo 'style="display:none;"';
                                            } ?>>
                                                <div class="clearfix" style="margin-bottom:5px;"></div>
                                                <select class="select2" name="devicebrand[]" id="devicebrand" multiple
                                                        autocomplete=off>
                                                    <?php
                                                    $result = mysql_query($dv_sql);
                                                    $row_devicetype = "";
                                                    while ($row = mysql_fetch_assoc($result)) {
                                                        if ($row_devicetype != "" && $row_devicetype != $row["devicetype"]) {
                                                            echo '</optgroup>';
                                                        }
                                                        if ($row_devicetype != $row["devicetype"]) {
                                                            echo '<optgroup label="' . $row["devicetype"] . '">';
                                                            $row_devicetype = $row["devicetype"];
                                                        }
                                                        echo '<option value="' . $row["id"] . '"';
                                                        if (in_array($row["id"], $devicebrandarr)) {
                                                            echo 'selected';
                                                        }
                                                        echo '>' . $row["name"] . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Device Brands -->
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label>Browsers :</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="radio radio-inline" style="width:35%">
                                                <input id=brall type="radio" name="br" value="all"
                                                       style="float:left;" <?php if ($_REQUEST['br'] == 'all') {
                                                    echo 'checked';
                                                }
                                                if ($_REQUEST['br'] == '') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('brs').style.display='none';decrminbid(0.30);"/>
                                                <label for=brall style="font-weight:400; margin-right:10px;">
                                                    All browsers
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-success" style="width:50%">
                                                <input id=brselected type="radio" name="br" value="selected"
                                                       style="float:left;" <?php if ($_REQUEST['br'] == 'selected') {
                                                    echo 'checked';
                                                } ?> autocomplete=off
                                                       onchange="document.getElementById('brs').style.display='';incrminbid(0.30);"/>
                                                <label for=brselected style="font-weight:400;margin-left:10px;"
                                                       data-toggle="tooltip" <?php /* title="Browser targeting increases the minimum bid by $0.30 USD" */ ?> >
                                                    Selected browsers
                                                </label>
                                            </div>
                                            <div id="brs" <?php if ($_REQUEST['br'] != 'selected') {
                                                echo 'style="display:none;"';
                                            } ?>>
                                                <div class="clearfix" style="margin-bottom:5px;"></div>
                                                <select class="select2" name="browser[]" id="browser" multiple
                                                        autocomplete=off>
                                                    <option class="pc__os"
                                                            value="1" <?php if (in_array('1', $browserarr)) {
                                                        echo 'selected';
                                                    } ?>>Chrome
                                                    </option>
                                                    <option class="pc__os"
                                                            value="2" <?php if (in_array('2', $browserarr)) {
                                                        echo 'selected';
                                                    } ?>>Microsoft Edge
                                                    </option>
                                                    <option class="pc__os"
                                                            value="3" <?php if (in_array('3', $browserarr)) {
                                                        echo 'selected';
                                                    } ?>>Firefox
                                                    </option>
                                                    <option class="pc__os"
                                                            value="4" <?php if (in_array('4', $browserarr)) {
                                                        echo 'selected';
                                                    } ?>>Safari
                                                    </option>
                                                    <option class="mobile__os disabledDiv"
                                                            value="5" <?php if (in_array('5', $browserarr)) {
                                                        echo 'selected';
                                                    } ?>>Opera
                                                    </option>
                                                    <option class="mobile__os disabledDiv"
                                                            value="6" <?php if (in_array('6', $browserarr)) {
                                                        echo 'selected';
                                                    } ?>>Samsung Browser
                                                    </option>
                                                    <option class="mobile__os disabledDiv"
                                                            value="7" <?php if (in_array('7', $browserarr)) {
                                                        echo 'selected';
                                                    } ?>>Huawei Browser
                                                    </option>
                                                    <option class="mobile__os disabledDiv"
                                                            value="8" <?php if (in_array('8', $browserarr)) {
                                                        echo 'selected';
                                                    } ?>>UC Browser
                                                    </option>
                                                    <option class="mobile__os disabledDiv"
                                                            value="9" <?php if (in_array('9', $browserarr)) {
                                                        echo 'selected';
                                                    } ?>>Webview
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label style="line-height:16px;" class="adFormat-class adFormat-116 <?php echo ($selected_ad_format == 116) ? 'active' : '' ?>">Cost Per Click :</label>
                                            <label style="line-height:16px;" class="adFormat-class adFormat-1 <?php echo ($selected_ad_format != 116) ? 'active' : '' ?>">Bid per thousand impressions :</label>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="input-group" data-toggle="tooltip"
                                                 title="Maximum bid must be equal or above the minimum bid.">
                                                <span class="input-group-addon">$</span>
                                                <input type="text" class="form-control" name="maxbid" id="maxbid"
                                                       value="<?= $maxbid == '' ? '0.10' : htmlspecialchars($maxbid, ENT_QUOTES); ?>"
                                                       autocomplete="off"><span class="input-group-addon">USD</span>
                                            </div>
                                        </div>
                                        <div class="clicklink col-md-3">
                                            <i class="fa fa-info-circle fa-fw"></i><a target="_blank"
                                                                                      class="recomen_mobile_desktop_link"
                                                                                      href="https://yeesshh.com/volumes-and-bids-desktop/">click
                                                here to see recommended bid</a>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label style="line-height:16px;">Daily limit :</label>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="radio radio-inline">
                                                <input type="radio" id="dailyLimitNone" name="dlimit" value="1"
                                                       style="float:left;" <?php echo $dlimit1; ?> >
                                                <label for="dailyLimitNone" style="font-weight:400; margin-right:10px;">None</label>
                                            </div>
                                            <div class="radio radio-inline">
                                                <input type="radio" name="dlimit" id="dailyLimitImpression" value="2"
                                                       style="float:left;" <?php echo $dlimit2; ?> >
                                                <label for="dailyLimitImpression"
                                                       style="font-weight:400; margin-right:10px;">Impression
                                                    Capping</label>
                                            </div>
                                            <div class="radio radio-inline">
                                                <input type="radio" name="dlimit" id="dailyLimitCapping" value="3"
                                                       style="float:left;" <?php echo $dlimit3; ?> >
                                                <label for="dailyLimitCapping"
                                                       style="font-weight:400; margin-right:10px;">Maximum Spend per
                                                    day</label>
                                            </div>
                                            <div class="onchnae_dsf">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row form-group ">
                                        <div class="col-md-3 cmntext">
                                            <label style="line-height:16px;margin-top: 12px;">Blacklisting
                                                enabled:</label>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="radio radio-inline">
                                                <input type="radio" id="blacklistingYes" onclick="handleClick(this);"
                                                       name="blacklisting" class="blacklisting" value="1"
                                                       style="float:left;" <?php echo $blacklistingYes; ?> >
                                                <label for="blacklistingYes"
                                                       style="font-weight:400; margin-right:10px;">Yes</label>
                                            </div>
                                            <div class="radio radio-inline">
                                                <input type="radio" name="blacklisting" id="blacklisting"
                                                       onclick="handleClick(this);" class="blacklisting" value="0"
                                                       style="float:left;" <?php echo $blacklistingNo; ?> >
                                                <label for="blacklistingNone"
                                                       style="font-weight:400; margin-right:10px;">No</label>
                                            </div>
                                            <i class="fa fa-info-circle fa-fw"
                                               style="line-height:16px;margin-top: 12px;" data-toggle="tooltip"
                                               title="   The system will automatically stop sending traffic from any source (publishersubid) which does not convert within the specified “max impressions”."></i>
                                            <div class="input-group" id="blacklistingNumber" data-toggle="tooltip"
                                                 title="Maximum amount of impressions per day."
                                                 style="margin: 12px 0 0;">
                                                <label for="blacklisting_value">Max impressions</label>
                                                <input type="text" class="form-control" name="blacklisting_value"
                                                       id="blacklisting_value"
                                                       value="<?= htmlspecialchars($_REQUEST['blacklisting_value'], ENT_QUOTES); ?>"
                                                       autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <?php if (!empty($_REQUEST['budget'])) { ?>
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext" align="right">
                                            <label style="line-height:16px;">Total budget :</label>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="input-group" data-toggle="tooltip" title=""
                                                 data-original-title="You can enter any budget above $1.00 USD as long as it's equal or above the Maximimum bid.">
                                                <span class="input-group-addon">$</span>
                                                <input type="text" class="form-control" name="budget" id="budget"
                                                       value="<?= htmlspecialchars($_REQUEST['budget'], ENT_QUOTES); ?>"
                                                       autocomplete="off">
                                                <span class="input-group-addon">USD</span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label>Day parting :</label>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="table-responsive daysorting">
                                                <table>
                                                    <tr>
                                                        <th>Day/Hour&nbsp;&nbsp;</th>
                                                        <th style="padding-left:5px;">0</th>
                                                        <th style="padding-left:5px;">1</th>
                                                        <th style="padding-left:5px;">2</th>
                                                        <th style="padding-left:5px;">3</th>
                                                        <th style="padding-left:5px;">4</th>
                                                        <th style="padding-left:5px;">5</th>
                                                        <th style="padding-left:5px;">6</th>
                                                        <th style="padding-left:5px;">7</th>
                                                        <th style="padding-left:5px;">8</th>
                                                        <th style="padding-left:5px;">9</th>
                                                        <th style="padding-left:1px;">10</th>
                                                        <th style="padding-left:1px;">11</th>
                                                        <th style="padding-left:1px;">12</th>
                                                        <th style="padding-left:1px;">13</th>
                                                        <th style="padding-left:1px;">14</th>
                                                        <th style="padding-left:1px;">15</th>
                                                        <th style="padding-left:1px;">16</th>
                                                        <th style="padding-left:1px;">17</th>
                                                        <th style="padding-left:1px;">18</th>
                                                        <th style="padding-left:1px;">19</th>
                                                        <th style="padding-left:1px;">20</th>
                                                        <th style="padding-left:1px;">21</th>
                                                        <th style="padding-left:1px;">22</th>
                                                        <th style="padding-left:1px;">23</th>
                                                    </tr>
                                                    <tr>
                                                        <td>Monday&nbsp;&nbsp;</td>
                                                        <td><input type="checkbox" id="dh-1-0" name="dayparting[]"
                                                                   value="1-0" <?php if (in_array('1-0', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-0"
                                                                                                  name="dh-1-0_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-1" name="dayparting[]"
                                                                   value="1-1" <?php if (in_array('1-1', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-1"
                                                                                                  name="dh-1-1_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-2" name="dayparting[]"
                                                                   value="1-2" <?php if (in_array('1-2', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-2"
                                                                                                  name="dh-1-2_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-3" name="dayparting[]"
                                                                   value="1-3" <?php if (in_array('1-3', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-3"
                                                                                                  name="dh-1-3_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-4" name="dayparting[]"
                                                                   value="1-4" <?php if (in_array('1-4', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-4"
                                                                                                  name="dh-1-4_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-5" name="dayparting[]"
                                                                   value="1-5" <?php if (in_array('1-5', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-5"
                                                                                                  name="dh-1-5_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-6" name="dayparting[]"
                                                                   value="1-6" <?php if (in_array('1-6', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-6"
                                                                                                  name="dh-1-6_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-7" name="dayparting[]"
                                                                   value="1-7" <?php if (in_array('1-7', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-7"
                                                                                                  name="dh-1-7_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-8" name="dayparting[]"
                                                                   value="1-8" <?php if (in_array('1-8', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-8"
                                                                                                  name="dh-1-8_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-9" name="dayparting[]"
                                                                   value="1-9" <?php if (in_array('1-9', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-9"
                                                                                                  name="dh-1-9_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-10" name="dayparting[]"
                                                                   value="1-10" <?php if (in_array('1-10', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-10"
                                                                                                  name="dh-1-10_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-11" name="dayparting[]"
                                                                   value="1-11" <?php if (in_array('1-11', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-11"
                                                                                                  name="dh-1-11_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-12" name="dayparting[]"
                                                                   value="1-12" <?php if (in_array('1-12', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-12"
                                                                                                  name="dh-1-12_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-13" name="dayparting[]"
                                                                   value="1-13" <?php if (in_array('1-13', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-13"
                                                                                                  name="dh-1-13_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-14" name="dayparting[]"
                                                                   value="1-14" <?php if (in_array('1-14', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-14"
                                                                                                  name="dh-1-14_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-15" name="dayparting[]"
                                                                   value="1-15" <?php if (in_array('1-15', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-15"
                                                                                                  name="dh-1-15_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-16" name="dayparting[]"
                                                                   value="1-16" <?php if (in_array('1-16', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-16"
                                                                                                  name="dh-1-16_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-17" name="dayparting[]"
                                                                   value="1-17" <?php if (in_array('1-17', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-17"
                                                                                                  name="dh-1-17_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-18" name="dayparting[]"
                                                                   value="1-18" <?php if (in_array('1-18', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-18"
                                                                                                  name="dh-1-18_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-19" name="dayparting[]"
                                                                   value="1-19" <?php if (in_array('1-19', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-19"
                                                                                                  name="dh-1-19_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-20" name="dayparting[]"
                                                                   value="1-20" <?php if (in_array('1-20', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-20"
                                                                                                  name="dh-1-20_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-21" name="dayparting[]"
                                                                   value="1-21" <?php if (in_array('1-21', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-21"
                                                                                                  name="dh-1-21_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-22" name="dayparting[]"
                                                                   value="1-22" <?php if (in_array('1-22', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-22"
                                                                                                  name="dh-1-22_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-1-23" name="dayparting[]"
                                                                   value="1-23" <?php if (in_array('1-23', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-1-23"
                                                                                                  name="dh-1-23_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tuesday&nbsp;&nbsp;</td>
                                                        <td><input type="checkbox" id="dh-2-0" name="dayparting[]"
                                                                   value="2-0" <?php if (in_array('2-0', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-0"
                                                                                                  name="dh-2-0_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-1" name="dayparting[]"
                                                                   value="2-1" <?php if (in_array('2-1', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-1"
                                                                                                  name="dh-2-1_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-2" name="dayparting[]"
                                                                   value="2-2" <?php if (in_array('2-2', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-2"
                                                                                                  name="dh-2-2_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-3" name="dayparting[]"
                                                                   value="2-3" <?php if (in_array('2-3', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-3"
                                                                                                  name="dh-2-3_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-4" name="dayparting[]"
                                                                   value="2-4" <?php if (in_array('2-4', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-4"
                                                                                                  name="dh-2-4_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-5" name="dayparting[]"
                                                                   value="2-5" <?php if (in_array('2-5', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-5"
                                                                                                  name="dh-2-5_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-6" name="dayparting[]"
                                                                   value="2-6" <?php if (in_array('2-6', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-6"
                                                                                                  name="dh-2-6_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-7" name="dayparting[]"
                                                                   value="2-7" <?php if (in_array('2-7', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-7"
                                                                                                  name="dh-2-7_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-8" name="dayparting[]"
                                                                   value="2-8" <?php if (in_array('2-8', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-8"
                                                                                                  name="dh-2-8_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-9" name="dayparting[]"
                                                                   value="2-9" <?php if (in_array('2-9', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-9"
                                                                                                  name="dh-2-9_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-10" name="dayparting[]"
                                                                   value="2-10" <?php if (in_array('2-10', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-10"
                                                                                                  name="dh-2-10_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-11" name="dayparting[]"
                                                                   value="2-11" <?php if (in_array('2-11', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-11"
                                                                                                  name="dh-2-11_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-12" name="dayparting[]"
                                                                   value="2-12" <?php if (in_array('2-12', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-12"
                                                                                                  name="dh-2-12_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-13" name="dayparting[]"
                                                                   value="2-13" <?php if (in_array('2-13', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-13"
                                                                                                  name="dh-2-13_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-14" name="dayparting[]"
                                                                   value="2-14" <?php if (in_array('2-14', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-14"
                                                                                                  name="dh-2-14_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-15" name="dayparting[]"
                                                                   value="2-15" <?php if (in_array('2-15', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-15"
                                                                                                  name="dh-2-15_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-16" name="dayparting[]"
                                                                   value="2-16" <?php if (in_array('2-16', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-16"
                                                                                                  name="dh-2-16_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-17" name="dayparting[]"
                                                                   value="2-17" <?php if (in_array('2-17', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-17"
                                                                                                  name="dh-2-17_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-18" name="dayparting[]"
                                                                   value="2-18" <?php if (in_array('2-18', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-18"
                                                                                                  name="dh-2-18_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-19" name="dayparting[]"
                                                                   value="2-19" <?php if (in_array('2-19', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-19"
                                                                                                  name="dh-2-19_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-20" name="dayparting[]"
                                                                   value="2-20" <?php if (in_array('2-20', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-20"
                                                                                                  name="dh-2-20_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-21" name="dayparting[]"
                                                                   value="2-21" <?php if (in_array('2-21', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-21"
                                                                                                  name="dh-2-21_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-22" name="dayparting[]"
                                                                   value="2-22" <?php if (in_array('2-22', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-22"
                                                                                                  name="dh-2-22_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-2-23" name="dayparting[]"
                                                                   value="2-23" <?php if (in_array('2-23', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-2-23"
                                                                                                  name="dh-2-23_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Wednesday&nbsp;&nbsp;</td>
                                                        <td><input type="checkbox" id="dh-3-0" name="dayparting[]"
                                                                   value="3-0" <?php if (in_array('3-0', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-0"
                                                                                                  name="dh-3-0_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-1" name="dayparting[]"
                                                                   value="3-1" <?php if (in_array('3-1', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-1"
                                                                                                  name="dh-3-1_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-2" name="dayparting[]"
                                                                   value="3-2" <?php if (in_array('3-2', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-2"
                                                                                                  name="dh-3-2_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-3" name="dayparting[]"
                                                                   value="3-3" <?php if (in_array('3-3', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-3"
                                                                                                  name="dh-3-3_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-4" name="dayparting[]"
                                                                   value="3-4" <?php if (in_array('3-4', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-4"
                                                                                                  name="dh-3-4_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-5" name="dayparting[]"
                                                                   value="3-5" <?php if (in_array('3-5', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-5"
                                                                                                  name="dh-3-5_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-6" name="dayparting[]"
                                                                   value="3-6" <?php if (in_array('3-6', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-6"
                                                                                                  name="dh-3-6_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-7" name="dayparting[]"
                                                                   value="3-7" <?php if (in_array('3-7', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-7"
                                                                                                  name="dh-3-7_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-8" name="dayparting[]"
                                                                   value="3-8" <?php if (in_array('3-8', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-8"
                                                                                                  name="dh-3-8_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-9" name="dayparting[]"
                                                                   value="3-9" <?php if (in_array('3-9', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-9"
                                                                                                  name="dh-3-9_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-10" name="dayparting[]"
                                                                   value="3-10" <?php if (in_array('3-10', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-10"
                                                                                                  name="dh-3-10_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-11" name="dayparting[]"
                                                                   value="3-11" <?php if (in_array('3-11', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-11"
                                                                                                  name="dh-3-11_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-12" name="dayparting[]"
                                                                   value="3-12" <?php if (in_array('3-12', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-12"
                                                                                                  name="dh-3-12_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-13" name="dayparting[]"
                                                                   value="3-13" <?php if (in_array('3-13', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-13"
                                                                                                  name="dh-3-13_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-14" name="dayparting[]"
                                                                   value="3-14" <?php if (in_array('3-14', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-14"
                                                                                                  name="dh-3-14_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-15" name="dayparting[]"
                                                                   value="3-15" <?php if (in_array('3-15', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-15"
                                                                                                  name="dh-3-15_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-16" name="dayparting[]"
                                                                   value="3-16" <?php if (in_array('3-16', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-16"
                                                                                                  name="dh-3-16_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-17" name="dayparting[]"
                                                                   value="3-17" <?php if (in_array('3-17', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-17"
                                                                                                  name="dh-3-17_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-18" name="dayparting[]"
                                                                   value="3-18" <?php if (in_array('3-18', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-18"
                                                                                                  name="dh-3-18_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-19" name="dayparting[]"
                                                                   value="3-19" <?php if (in_array('3-19', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-19"
                                                                                                  name="dh-3-19_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-20" name="dayparting[]"
                                                                   value="3-20" <?php if (in_array('3-20', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-20"
                                                                                                  name="dh-3-20_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-21" name="dayparting[]"
                                                                   value="3-21" <?php if (in_array('3-21', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-21"
                                                                                                  name="dh-3-21_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-22" name="dayparting[]"
                                                                   value="3-22" <?php if (in_array('3-22', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-22"
                                                                                                  name="dh-3-22_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-3-23" name="dayparting[]"
                                                                   value="3-23" <?php if (in_array('3-23', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-3-23"
                                                                                                  name="dh-3-23_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Thursday&nbsp;&nbsp;</td>
                                                        <td><input type="checkbox" id="dh-4-0" name="dayparting[]"
                                                                   value="4-0" <?php if (in_array('4-0', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-0"
                                                                                                  name="dh-4-0_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-1" name="dayparting[]"
                                                                   value="4-1" <?php if (in_array('4-1', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-1"
                                                                                                  name="dh-4-1_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-2" name="dayparting[]"
                                                                   value="4-2" <?php if (in_array('4-2', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-2"
                                                                                                  name="dh-4-2_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-3" name="dayparting[]"
                                                                   value="4-3" <?php if (in_array('4-3', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-3"
                                                                                                  name="dh-4-3_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-4" name="dayparting[]"
                                                                   value="4-4" <?php if (in_array('4-4', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-4"
                                                                                                  name="dh-4-4_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-5" name="dayparting[]"
                                                                   value="4-5" <?php if (in_array('4-5', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-5"
                                                                                                  name="dh-4-5_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-6" name="dayparting[]"
                                                                   value="4-6" <?php if (in_array('4-6', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-6"
                                                                                                  name="dh-4-6_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-7" name="dayparting[]"
                                                                   value="4-7" <?php if (in_array('4-7', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-7"
                                                                                                  name="dh-4-7_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-8" name="dayparting[]"
                                                                   value="4-8" <?php if (in_array('4-8', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-8"
                                                                                                  name="dh-4-8_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-9" name="dayparting[]"
                                                                   value="4-9" <?php if (in_array('4-9', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-9"
                                                                                                  name="dh-4-9_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-10" name="dayparting[]"
                                                                   value="4-10" <?php if (in_array('4-10', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-10"
                                                                                                  name="dh-4-10_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-11" name="dayparting[]"
                                                                   value="4-11" <?php if (in_array('4-11', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-11"
                                                                                                  name="dh-4-11_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-12" name="dayparting[]"
                                                                   value="4-12" <?php if (in_array('4-12', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-12"
                                                                                                  name="dh-4-12_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-13" name="dayparting[]"
                                                                   value="4-13" <?php if (in_array('4-13', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-13"
                                                                                                  name="dh-4-13_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-14" name="dayparting[]"
                                                                   value="4-14" <?php if (in_array('4-14', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-14"
                                                                                                  name="dh-4-14_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-15" name="dayparting[]"
                                                                   value="4-15" <?php if (in_array('4-15', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-15"
                                                                                                  name="dh-4-15_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-16" name="dayparting[]"
                                                                   value="4-16" <?php if (in_array('4-16', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-16"
                                                                                                  name="dh-4-16_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-17" name="dayparting[]"
                                                                   value="4-17" <?php if (in_array('4-17', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-17"
                                                                                                  name="dh-4-17_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-18" name="dayparting[]"
                                                                   value="4-18" <?php if (in_array('4-18', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-18"
                                                                                                  name="dh-4-18_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-19" name="dayparting[]"
                                                                   value="4-19" <?php if (in_array('4-19', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-19"
                                                                                                  name="dh-4-19_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-20" name="dayparting[]"
                                                                   value="4-20" <?php if (in_array('4-20', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-20"
                                                                                                  name="dh-4-20_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-21" name="dayparting[]"
                                                                   value="4-21" <?php if (in_array('4-21', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-21"
                                                                                                  name="dh-4-21_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-22" name="dayparting[]"
                                                                   value="4-22" <?php if (in_array('4-22', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-22"
                                                                                                  name="dh-4-22_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-4-23" name="dayparting[]"
                                                                   value="4-23" <?php if (in_array('4-23', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-4-23"
                                                                                                  name="dh-4-23_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Friday&nbsp;&nbsp;</td>
                                                        <td><input type="checkbox" id="dh-5-0" name="dayparting[]"
                                                                   value="5-0" <?php if (in_array('5-0', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-0"
                                                                                                  name="dh-5-0_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-1" name="dayparting[]"
                                                                   value="5-1" <?php if (in_array('5-1', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-1"
                                                                                                  name="dh-5-1_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-2" name="dayparting[]"
                                                                   value="5-2" <?php if (in_array('5-2', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-2"
                                                                                                  name="dh-5-2_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-3" name="dayparting[]"
                                                                   value="5-3" <?php if (in_array('5-3', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-3"
                                                                                                  name="dh-5-3_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-4" name="dayparting[]"
                                                                   value="5-4" <?php if (in_array('5-4', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-4"
                                                                                                  name="dh-5-4_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-5" name="dayparting[]"
                                                                   value="5-5" <?php if (in_array('5-5', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-5"
                                                                                                  name="dh-5-5_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-6" name="dayparting[]"
                                                                   value="5-6" <?php if (in_array('5-6', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-6"
                                                                                                  name="dh-5-6_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-7" name="dayparting[]"
                                                                   value="5-7" <?php if (in_array('5-7', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-7"
                                                                                                  name="dh-5-7_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-8" name="dayparting[]"
                                                                   value="5-8" <?php if (in_array('5-8', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-8"
                                                                                                  name="dh-5-8_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-9" name="dayparting[]"
                                                                   value="5-9" <?php if (in_array('5-9', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-9"
                                                                                                  name="dh-5-9_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-10" name="dayparting[]"
                                                                   value="5-10" <?php if (in_array('5-10', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-10"
                                                                                                  name="dh-5-10_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-11" name="dayparting[]"
                                                                   value="5-11" <?php if (in_array('5-11', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-11"
                                                                                                  name="dh-5-11_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-12" name="dayparting[]"
                                                                   value="5-12" <?php if (in_array('5-12', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-12"
                                                                                                  name="dh-5-12_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-13" name="dayparting[]"
                                                                   value="5-13" <?php if (in_array('5-13', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-13"
                                                                                                  name="dh-5-13_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-14" name="dayparting[]"
                                                                   value="5-14" <?php if (in_array('5-14', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-14"
                                                                                                  name="dh-5-14_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-15" name="dayparting[]"
                                                                   value="5-15" <?php if (in_array('5-15', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-15"
                                                                                                  name="dh-5-15_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-16" name="dayparting[]"
                                                                   value="5-16" <?php if (in_array('5-16', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-16"
                                                                                                  name="dh-5-16_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-17" name="dayparting[]"
                                                                   value="5-17" <?php if (in_array('5-17', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-17"
                                                                                                  name="dh-5-17_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-18" name="dayparting[]"
                                                                   value="5-18" <?php if (in_array('5-18', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-18"
                                                                                                  name="dh-5-18_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-19" name="dayparting[]"
                                                                   value="5-19" <?php if (in_array('5-19', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-19"
                                                                                                  name="dh-5-19_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-20" name="dayparting[]"
                                                                   value="5-20" <?php if (in_array('5-20', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-20"
                                                                                                  name="dh-5-20_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-21" name="dayparting[]"
                                                                   value="5-21" <?php if (in_array('5-21', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-21"
                                                                                                  name="dh-5-21_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-22" name="dayparting[]"
                                                                   value="5-22" <?php if (in_array('5-22', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-22"
                                                                                                  name="dh-5-22_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-5-23" name="dayparting[]"
                                                                   value="5-23" <?php if (in_array('5-23', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-5-23"
                                                                                                  name="dh-5-23_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Saturday&nbsp;&nbsp;</td>
                                                        <td><input type="checkbox" id="dh-6-0" name="dayparting[]"
                                                                   value="6-0" <?php if (in_array('6-0', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-0"
                                                                                                  name="dh-6-0_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-1" name="dayparting[]"
                                                                   value="6-1" <?php if (in_array('6-1', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-1"
                                                                                                  name="dh-6-1_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-2" name="dayparting[]"
                                                                   value="6-2" <?php if (in_array('6-2', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-2"
                                                                                                  name="dh-6-2_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-3" name="dayparting[]"
                                                                   value="6-3" <?php if (in_array('6-3', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-3"
                                                                                                  name="dh-6-3_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-4" name="dayparting[]"
                                                                   value="6-4" <?php if (in_array('6-4', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-4"
                                                                                                  name="dh-6-4_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-5" name="dayparting[]"
                                                                   value="6-5" <?php if (in_array('6-5', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-5"
                                                                                                  name="dh-6-5_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-6" name="dayparting[]"
                                                                   value="6-6" <?php if (in_array('6-6', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-6"
                                                                                                  name="dh-6-6_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-7" name="dayparting[]"
                                                                   value="6-7" <?php if (in_array('6-7', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-7"
                                                                                                  name="dh-6-7_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-8" name="dayparting[]"
                                                                   value="6-8" <?php if (in_array('6-8', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-8"
                                                                                                  name="dh-6-8_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-9" name="dayparting[]"
                                                                   value="6-9" <?php if (in_array('6-9', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-9"
                                                                                                  name="dh-6-9_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-10" name="dayparting[]"
                                                                   value="6-10" <?php if (in_array('6-10', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-10"
                                                                                                  name="dh-6-10_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-11" name="dayparting[]"
                                                                   value="6-11" <?php if (in_array('6-11', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-11"
                                                                                                  name="dh-6-11_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-12" name="dayparting[]"
                                                                   value="6-12" <?php if (in_array('6-12', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-12"
                                                                                                  name="dh-6-12_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-13" name="dayparting[]"
                                                                   value="6-13" <?php if (in_array('6-13', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-13"
                                                                                                  name="dh-6-13_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-14" name="dayparting[]"
                                                                   value="6-14" <?php if (in_array('6-14', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-14"
                                                                                                  name="dh-6-14_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-15" name="dayparting[]"
                                                                   value="6-15" <?php if (in_array('6-15', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-15"
                                                                                                  name="dh-6-15_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-16" name="dayparting[]"
                                                                   value="6-16" <?php if (in_array('6-16', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-16"
                                                                                                  name="dh-6-16_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-17" name="dayparting[]"
                                                                   value="6-17" <?php if (in_array('6-17', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-17"
                                                                                                  name="dh-6-17_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-18" name="dayparting[]"
                                                                   value="6-18" <?php if (in_array('6-18', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-18"
                                                                                                  name="dh-6-18_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-19" name="dayparting[]"
                                                                   value="6-19" <?php if (in_array('6-19', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-19"
                                                                                                  name="dh-6-19_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-20" name="dayparting[]"
                                                                   value="6-20" <?php if (in_array('6-20', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-20"
                                                                                                  name="dh-6-20_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-21" name="dayparting[]"
                                                                   value="6-21" <?php if (in_array('6-21', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-21"
                                                                                                  name="dh-6-21_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-22" name="dayparting[]"
                                                                   value="6-22" <?php if (in_array('6-22', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-22"
                                                                                                  name="dh-6-22_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-6-23" name="dayparting[]"
                                                                   value="6-23" <?php if (in_array('6-23', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-6-23"
                                                                                                  name="dh-6-23_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Sunday&nbsp;&nbsp;</td>
                                                        <td><input type="checkbox" id="dh-7-0" name="dayparting[]"
                                                                   value="7-0" <?php if (in_array('7-0', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-0"
                                                                                                  name="dh-7-0_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-1" name="dayparting[]"
                                                                   value="7-1" <?php if (in_array('7-1', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-1"
                                                                                                  name="dh-7-1_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-2" name="dayparting[]"
                                                                   value="7-2" <?php if (in_array('7-2', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-2"
                                                                                                  name="dh-7-2_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-3" name="dayparting[]"
                                                                   value="7-3" <?php if (in_array('7-3', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-3"
                                                                                                  name="dh-7-3_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-4" name="dayparting[]"
                                                                   value="7-4" <?php if (in_array('7-4', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-4"
                                                                                                  name="dh-7-4_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-5" name="dayparting[]"
                                                                   value="7-5" <?php if (in_array('7-5', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-5"
                                                                                                  name="dh-7-5_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-6" name="dayparting[]"
                                                                   value="7-6" <?php if (in_array('7-6', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-6"
                                                                                                  name="dh-7-6_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-7" name="dayparting[]"
                                                                   value="7-7" <?php if (in_array('7-7', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-7"
                                                                                                  name="dh-7-7_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-8" name="dayparting[]"
                                                                   value="7-8" <?php if (in_array('7-8', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-8"
                                                                                                  name="dh-7-8_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-9" name="dayparting[]"
                                                                   value="7-9" <?php if (in_array('7-9', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-9"
                                                                                                  name="dh-7-9_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-10" name="dayparting[]"
                                                                   value="7-10" <?php if (in_array('7-10', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-10"
                                                                                                  name="dh-7-10_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-11" name="dayparting[]"
                                                                   value="7-11" <?php if (in_array('7-11', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-11"
                                                                                                  name="dh-7-11_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-12" name="dayparting[]"
                                                                   value="7-12" <?php if (in_array('7-12', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-12"
                                                                                                  name="dh-7-12_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-13" name="dayparting[]"
                                                                   value="7-13" <?php if (in_array('7-13', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-13"
                                                                                                  name="dh-7-13_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-14" name="dayparting[]"
                                                                   value="7-14" <?php if (in_array('7-14', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-14"
                                                                                                  name="dh-7-14_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-15" name="dayparting[]"
                                                                   value="7-15" <?php if (in_array('7-15', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-15"
                                                                                                  name="dh-7-15_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-16" name="dayparting[]"
                                                                   value="7-16" <?php if (in_array('7-16', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-16"
                                                                                                  name="dh-7-16_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-17" name="dayparting[]"
                                                                   value="7-17" <?php if (in_array('7-17', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-17"
                                                                                                  name="dh-7-17_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-18" name="dayparting[]"
                                                                   value="7-18" <?php if (in_array('7-18', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-18"
                                                                                                  name="dh-7-18_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-19" name="dayparting[]"
                                                                   value="7-19" <?php if (in_array('7-19', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-19"
                                                                                                  name="dh-7-19_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-20" name="dayparting[]"
                                                                   value="7-20" <?php if (in_array('7-20', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-20"
                                                                                                  name="dh-7-20_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-21" name="dayparting[]"
                                                                   value="7-21" <?php if (in_array('7-21', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-21"
                                                                                                  name="dh-7-21_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-22" name="dayparting[]"
                                                                   value="7-22" <?php if (in_array('7-22', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-22"
                                                                                                  name="dh-7-22_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                        <td><input type="checkbox" id="dh-7-23" name="dayparting[]"
                                                                   value="7-23" <?php if (in_array('7-23', $dpartarr) || $dayparting == '') {
                                                                echo 'checked="checked"';
                                                            } ?> class="css-checkbox med"/><label for="dh-7-23"
                                                                                                  name="dh-7-23_lbl"
                                                                                                  class="css-label med elegant"></label>
                                                        </td>
                                                    </tr>
                                                </table>
                                                <div class="time_zone_paltform  text-right col-md-9"
                                                     style="margin-top: 10px;">
                                                    <b>Time Zone: Pacific Standard Time (PST)</b>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--                <div class="row form-group">-->
                                    <!--                    <div class="col-md-3 cmntext">-->
                                    <!--                        <label>Delivery speed :</label>-->
                                    <!--                    </div>-->
                                    <!--                    <div class="col-md-8">-->
                                    <!--                        <div class="radio radio-inline" style="width:35%">-->
                                    <!--                            <input id="dspeedasap" type="radio" name="dspeed" value="asap" style="float:left;" -->
                                    <?// if($_REQUEST['dspeed']=='asap') { echo 'checked'; } if($_REQUEST['dspeed']=='') { echo 'checked'; } ?><!-- />-->
                                    <!--                            <label for="dspeedasap" style="font-weight:400; margin-right:10px;">-->
                                    <!--                                A.S.A.P.-->
                                    <!--                            </label>-->
                                    <!--                        </div>-->
                                    <!--                        <div class="radio radio-inline" style="width:50%">-->
                                    <!--                            <input id="dspeedasapeven" type="radio" name="dspeed" value="even" style="float:left;" -->
                                    <?// if($_REQUEST['dspeed']=='even') { echo 'checked'; } ?><!-- autocomplete=off/>-->
                                    <!--                            <label for="dspeedasapeven" style="font-weight:400;margin-left:10px;">-->
                                    <!--                                Even delivery-->
                                    <!--                            </label>-->
                                    <!--                        </div>-->
                                    <!--                    </div>-->
                                    <!--                </div>-->
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label style="line-height:16px;">Frequency :</label>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group" data-toggle="tooltip"
                                                 title="Maximum clicks / visitor. 0 = no limit.">
                                                <input type="number" min=0 class="form-control" name="frequency"
                                                       id="frequency"
                                                       value="<?= htmlspecialchars($_REQUEST['frequency'] == "" ? "5" : $_REQUEST['frequency'], ENT_QUOTES); ?>"
                                                       autocomplete="off">
                                                <span class="input-group-addon">per</span>
                                                <select name="frequencyperiod" id="frequencyperiod"
                                                        class="form-control">
                                                    <option <?= htmlspecialchars($_REQUEST['frequencyperiod'] == "Minute" ? "selected" : "", ENT_QUOTES); ?> >
                                                        Minute
                                                    </option>
                                                    <option <?= htmlspecialchars($_REQUEST['frequencyperiod'] == "Hour" ? "selected" : "", ENT_QUOTES); ?> >
                                                        Hour
                                                    </option>
                                                    <option <?= htmlspecialchars($_REQUEST['frequencyperiod'] == "Day" || $_REQUEST['frequencyperiod'] == "" ? "selected" : "", ENT_QUOTES); ?> >
                                                        Day
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label>Allow adult traffic :</label>
                                        </div>
                                        <div class="col-md-3">
                                            <select name="allow_adult" id="allow_adult" class="form-control">
                                                <option value='0' <?php if ($allow_adult == '0') {
                                                    echo 'selected';
                                                } ?>>No
                                                </option>
                                                <option value='1' <?php if ($allow_adult == '1') {
                                                    echo 'selected';
                                                } ?>>Yes
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label>Adult related campaign :</label>
                                        </div>
                                        <div class="col-md-3">
                                            <select name="adult_content" id="adult_content" class="form-control">
                                                <option value='0' <?php if ($adult_content == '0') {
                                                    echo 'selected';
                                                } ?>>No
                                                </option>
                                                <option value='1' <?php if ($adult_content == '1') {
                                                    echo 'selected';
                                                } ?>>Yes
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            If your campaign has adult related content please select the "Yes" option.
                                            Failing to do so if your campaign contains adult related content will lead
                                            to your account termination.
                                        </div>
                                    </div>
                                </div>
                                <div class="box-footer newcmpgnfoot" align=right>
                                    <button type="submit" name="dosub" class="btn btn-danger">Submit campaign for verification</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div><!-- /.row -->
            </section><!-- /.content -->
        </div><!-- /.container -->
    </div><!-- /.content-wrapper -->
    <footer class="main-footer">
        <div class="container">
            Copyright protected &copy; 2010-<?= date("Y"); ?> <b>Yeesshh Ltd.</b> All rights reserved.
        </div><!-- /.container -->
    </footer>
</div><!-- ./wrapper -->
<script src="../plugins/jQuery/jQuery-2.1.4.min.js"></script>
<script src="../bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<script src="../plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
<script src='../plugins/fastclick/fastclick.min.js'></script>
<script src="../dist/js/app.min.js" type="text/javascript"></script>
<script src="../plugins/select2/select2.min.js"></script>
<script src="../plugins/autosize/jquery.autosize.js"></script>
<script src="../plugins/iCheck/icheck.min.js" type="text/javascript"></script>
<link href="../plugins/iCheck/all.css" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" href="../css/common.min.css"/>
<link rel="stylesheet" href="../css/default.min.css"/>
<link rel="stylesheet" href="../css/default.mobile.min.css"/>
<script src="../js/all.min.js"></script>
<script type="text/javascript" src="/_admz/js/create_campaigns.js?v=1"></script>
<!-- Yandex.Metrika counter -->
<script type="text/javascript">
    (function (m, e, t, r, i, k, a) {
        m[i] = m[i] || function () {
            (m[i].a = m[i].a || []).push(arguments)
        };
        m[i].l = 1 * new Date();
        for (var j = 0; j < document.scripts.length; j++) {
            if (document.scripts[j].src === r) {
                return;
            }
        }
        k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(k, a)
    })
    (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");
    ym(89472561, "init", {
        clickmap: true,
        trackLinks: true,
        accurateTrackBounce: true
    });
</script>
<noscript>
    <div><img src="https://mc.yandex.ru/watch/89472561" style="position:absolute; left:-9999px;" alt=""/></div>
</noscript>
<!-- /Yandex.Metrika counter -->
<script>
    function handleClick(myRadio) {
        if (myRadio.value == 0) {
            $('#blacklistingNumber').hide();
            // $('#blacklistingNumber').addClass('disabledDiv');
            $('#blacklisting_value').val('');
        } else {
            $('#blacklistingNumber').show();
            // $('#blacklistingNumber').removeClass('disabledDiv');
        }
    }

    $("#connectiontype").select2();
    $("#publishers").select2();
    $("#category").select2();
    $("#devicebrand").select2();
    $("#browser").select2();
    $("#opsys").select2();
    $("#domain_targeted").select2();
    $("#country").select2();
    var $connectiontype = $("#connectiontype");
    $connectiontype.select2();
    $("#category").on('change', function (e) {
        // Access to full data
        /*var selectedCategories =  [];
            for (var i = $(this).select2('data').length - 1; i >= 0; i--) {
              console.log("VAL OF " +i+ " = ",$(this).select2('data')[i]);
              selectedCategories.push($(this).select2('data')[i].id);
            }*/
        var obj = $(this).val();
        //var test =$("this").find(":selected").data("id");
        var selectedCategories = [];
        selectedCategories.push(obj);
        $.ajax('../ajax_get_publisher_by_categories.php', {
            type: 'POST',  // http method
            data: {categories: selectedCategories},  // data to submit
            success: function (data, status, xhr) {
                console.log('success', data);
                $("#publishers").empty();
                $("#publishers").append(data);
                $("#publishers").select2();
            },
            error: function (jqXhr, textStatus, errorMessage) {
                console.log('Error' + errorMessage);
            }
        });
        console.log(selectedCategories);
    });
    $('.mobile__carrier_row').addClass("disabledDiv");
    $connectiontype.on("change", function (e) {
        var tags = $connectiontype.select2('data');
        var showCarrier = false;
        $.each(tags, function (i, val) {
            if (val.id == 2) {
                showCarrier = true;
            }
        });
        if (showCarrier == true) {
            // $('.mobile__carrier_row').show();
            $('.mobile__carrier_row').removeClass("disabledDiv");
        } else {
            $('.mobile__carrier_row').addClass("disabledDiv");
            // $('.mobile__carrier_row').hide();
        }
    });
    var $devicetype = $("#devicetype");
    $devicetype.select2();
    $devicetype.on("change", function (e) {
        var tags = $devicetype.select2('data');
        var showBrands = false;
        var mobileOS = false;
        var pcOS = false;
        $.each(tags, function (i, val) {
            if (val.id == 2 || val.id == 3) { //MOBILE AND TABLET
                showBrands = true;
                mobileOS = true;
            }
            if (val.id == 1) { //MOBILE AND TABLET
                pcOS = true;
            }
        });
    });
    $('#dailyLimit').addClass("disabledDiv");
    if ($('#dailyLimitNone').is(':checked')) {
        $('#dailyLimit').addClass("disabledDiv");
        $('#daily_limit').val('');
    }
    if ($('#dailyLimitImpression').is(':checked')) {
        $('#dailyLimit').removeClass("disabledDiv");
    }
    if ($('#dailyLimitCapping').is(':checked')) {
        $('#dailyLimit').removeClass("disabledDiv");
    }
    $('#dailyLimitNone').on('click', function () {
        $('#dailyLimit').addClass("disabledDiv");
        $('#daily_limit').val('');
    });
    $('#dailyLimitImpression').on('click', function () {
        $('#dailyLimit').removeClass("disabledDiv");
        $('.onchnae_dsf').html('<div class="input-group" id= "dailyLimit" data-toggle="tooltip" title="Maximum amount of impressions per day." style="margin: 12px 0 0;"><input type="text" class="form-control" name="daily_limit" id="daily_limit" value="<?=htmlspecialchars($_REQUEST['daily_limit'], ENT_QUOTES);?>" autocomplete="off"></div>');
    });
    $('#dailyLimitCapping').on('click', function () {
        $('#dailyLimit').removeClass("disabledDiv");
        $('.onchnae_dsf').html('<div class="input-group" id= "dailyLimit" data-toggle="tooltip" title="Maximum Spend per day." style="margin: 12px 0 0;"><input type="text" class="form-control" name="daily_limit" id="daily_limit" value="<?=htmlspecialchars($_REQUEST['daily_limit'], ENT_QUOTES);?>" autocomplete="off"></div>');
    });

    function f1(el) {
        var val = el.value;
        return val.slice(0, el.selectionStart).length;
    }

    $('.macro').on('click', function () {
        var val = $(this).data('value');
        var url = $('#url').val();
        var position = f1(document.getElementById('url'));
        var output = url.substr(0, position) + val + url.substr(position);
        $('#url').val(output);
    })
    $(function () {
        if ($('#blacklisting:checked').val() == 0) {
            $('#blacklistingNumber').hide();
            // $('#blacklistingNumber').addClass('disabledDiv');
            $('#blacklisting_value').val('');
        } else {
            $('#blacklistingNumber').show();
            // $('#blacklistingNumber').removeClass('disabledDiv');
        }
        $('.animated').autosize();
    });

    function lscript(url) {
        document.getElementById("imgscript").src = url;
    }

    function incrminbid(amount) {
        //we are not changing bid with targetings
        /*
        amount = parseFloat(amount);
        var current = document.getElementById('minbid').value;
        current = parseFloat(current);
        var fbid = amount + current;
        document.getElementById('minbid').value=parseFloat(fbid).toFixed(2);
        */
    }

    function decrminbid(amount) {
        //we are not changing bid with targetings
        /*
        amount = parseFloat(amount);
        var current = document.getElementById('minbid').value;
        current = parseFloat(current);
        var fbid = current - amount;
        document.getElementById('minbid').value=parseFloat(fbid).toFixed(2);
        */
    }

    function onChange(arg) {
        document.getElementById('mobilecarrier').value = this.selectedKeyNames().join("; ");
    }

    $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
        checkboxClass: 'icheckbox_minimal-red',
        radioClass: 'iradio_minimal-red'
    });
    $(function () {
        $('input[name="startend"]').daterangepicker({
            "autoUpdateInput": false,
            "locale": {
                "format": "YYYY/MM/DD",
                "cancelLabel": 'Clear'
            },
            "minDate": "<?=date('Y/m/d');?>"
        });
        $('input[name="startend"]').on('apply.daterangepicker', function (ev, picker) {
            $(this).val(picker.startDate.format('YYYY/MM/DD') + ' - ' + picker.endDate.format('YYYY/MM/DD'));
        });
        $('input[name="startend"]').on('cancel.daterangepicker', function (ev, picker) {
            $(this).val('');
        });

        function blacklisting(val) {
            alert(val);
        }
    });
    //$("#devicebrand").prop("disabled", true);
    $('#devicetype').change(function () { // when one changes
        $("#devicebrand").prop("disabled", false);
        $("#dball").attr("disabled", false);
        $("#dbselected").attr("disabled", false);
    })
    $(document).ready(function () {
        var data = $('#chacksubmit').val();
        //alert(data);
        if (data != '1') {
            var obj1 = 100;
            var selectedCategories1 = [];
            selectedCategories1.push(obj1);
            // alert();
            $.ajax('../ajax_get_publisher_by_categories.php', {
                type: 'POST',  // http method
                data: {categories: selectedCategories1},  // data to submit
                success: function (data, status, xhr) {
                    // console.log('success',data);
                    $("#publishers").empty();
                    $("#publishers").append(data);
                    $("#publishers").select2();
                },
                error: function (jqXhr, textStatus, errorMessage) {
                    console.log('Error' + errorMessage);
                }
            });
        }
        if ($('#coall').is(':checked')) {
            $('#country').select2('destroy').find('option').prop('selected', 'selected').end().select2();
        }
        $('#coall').on('click', function () {
            $('#country').select2('destroy').find('option').prop('selected', 'selected').end().select2();
        });
        $('#coselected').on('click', function () {
            $('#country').select2('destroy').find('option').prop('selected', false).end().select2();
        });
        $('.infotoggle a').click(function () {
            $('.landurlbox').slideToggle();
        });
        $("#mobilecarrier_view").kendoGrid({
            dataSource: {
                pageSize: 10,
                transport: {
                    read: {
                        url: "https://www.popeyeads.net/services/carrier_data.php",
                        dataType: "jsonp"
                    }
                },
                schema: {
                    model: {
                        fields: {
                            ProductID: {type: "number"},
                            Country: {type: "string"},
                            Carrier: {type: "string"}
                        }
                    }
                }
            },
            pageable: true,
            scrollable: false,
            persistSelection: true,
            sortable: true,
            change: onChange,
            columns: [
                {selectable: true, width: "50px"},
                {field: "Country", title: "Country", type: "string"},
                {field: "Carrier", type: "string"}]
        });
        $('#filter').on('input', function (e) {
            var grid = $('#mobilecarrier_view').data('kendoGrid');
            var columns = grid.columns;
            var filter = {logic: 'or', filters: []};
            columns.forEach(function (x) {
                if (x.field) {
                    var type = grid.dataSource.options.schema.model.fields[x.field].type;
                    if (type == 'string') {
                        filter.filters.push({
                            field: x.field,
                            operator: 'contains',
                            value: e.target.value
                        })
                    } else if (type == 'number') {
                        if (isNumeric(e.target.value)) {
                            filter.filters.push({
                                field: x.field,
                                operator: 'eq',
                                value: e.target.value
                            });
                        }
                    } else if (type == 'date') {
                        var data = grid.dataSource.data();
                        for (var i = 0; i < data.length; i++) {
                            var dateStr = kendo.format(x.format, data[i][x.field]);
                            // change to includes() if you wish to filter that way https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/String/includes
                            if (dateStr.startsWith(e.target.value)) {
                                filter.filters.push({
                                    field: x.field,
                                    operator: 'eq',
                                    value: data[i][x.field]
                                })
                            }
                        }
                    } else if (type == 'boolean' && getBoolean(e.target.value) !== null) {
                        var bool = getBoolean(e.target.value);
                        filter.filters.push({
                            field: x.field,
                            operator: 'eq',
                            value: bool
                        });
                    }
                }
            });
            grid.dataSource.filter(filter);
        });
    });
</script>
<!-- Hari Addeed Script -->
<script type="text/javascript">
    $(document).ready(function () {
        $('.device_type_selection').on('change', function () {
            var as = this.value;
            if (as == 4) {
                $('.mobile__brands__row').addClass('disabledDiv');
                $('.mobile__carrier_row').addClass('disabledDiv');
                $('.mobile__connection_row').removeClass('disabledDiv');
                $('.mobile__operating_stytaas_row').removeClass('disabledDiv');
                $('.mobile__os').removeClass('disabledDiv');
                $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-mobile/");
                $('.mobile_doain_targeting_visible').addClass('disabledDiv');
                $('.pc__os').addClass('disabledDiv');
            } else {
                $('.mobile__brands__row').addClass('disabledDiv');
                $('.mobile__carrier_row').addClass('disabledDiv');
                $('.mobile__connection_row').addClass('disabledDiv');
                $('.mobile__operating_stytaas_row').removeClass('disabledDiv');
                $('.mobile__os').addClass('disabledDiv');
                $('.pc__os').removeClass('disabledDiv');
                $('.mobile_doain_targeting_visible').removeClass('disabledDiv');
                $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-desktop/");
            }
        });
    })
</script>
<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content"></div>
    </div>
</div>
</body>
</html>
<?php
function getCountArray()
{
    return $counArray = array(
        'AF',
        'AX',
        'AL',
        'DZ',
        'AS',
        'AD',
        'AO',
        'AI',
        'A1',
        'AQ',
        'AG',
        'AR',
        'AM',
        'AW',
        'AP',
        'AU',
        'AT',
        'AZ',
        'BS',
        'BH',
        'BD',
        'BB',
        'BY',
        'BE',
        'BZ',
        'BJ',
        'BM',
        'BT',
        'BO',
        'BA',
        'BW',
        'BV',
        'BR',
        'IO',
        'BN',
        'BG',
        'BF',
        'BI',
        'KH',
        'CM',
        'CA',
        'CV',
        'KY',
        'CF',
        'TD',
        'CL',
        'CN',
        'CX',
        'CC',
        'CO',
        'KM',
        'CG',
        'CD',
        'CK',
        'CR',
        'CI',
        'HR',
        'CU',
        'CY',
        'CZ',
        'DK',
        'DJ',
        'DM',
        'DO',
        'EC',
        'EG',
        'SV',
        'GQ',
        'ER',
        'EE',
        'ET',
        'EU',
        'FK',
        'FO',
        'FJ',
        'FI',
        'FR',
        'GF',
        'PF',
        'TF',
        'GA',
        'GM',
        'GE',
        'DE',
        'GH',
        'GI',
        'GR',
        'GL',
        'GD',
        'GP',
        'GU',
        'GT',
        'GG',
        'GN',
        'GW',
        'GY',
        'HT',
        'HM',
        'VA',
        'HN',
        'HK',
        'HU',
        'IS',
        'IN',
        'ID',
        'IQ',
        'IE',
        'IM',
        'IL',
        'IT',
        'JM',
        'JP',
        'JE',
        'JO',
        'KZ',
        'KE',
        'KI',
        'KP',
        'KR',
        'XK',
        'KW',
        'KG',
        'LA',
        'LV',
        'LB',
        'LS',
        'LR',
        'LY',
        'LI',
        'LT',
        'LU',
        'MO',
        'MK',
        'MG',
        'MW',
        'MY',
        'MV',
        'ML',
        'MT',
        'MH',
        'MQ',
        'MR',
        'MU',
        'YT',
        'MX',
        'FM',
        'MD',
        'MC',
        'MN',
        'ME',
        'MS',
        'MA',
        'MZ',
        'MM',
        'NA',
        'NR',
        'NP',
        'NL',
        'AN',
        'NC',
        'NZ',
        'NI',
        'NE',
        'NG',
        'NU',
        'NF',
        'MP',
        'NO',
        'OM',
        'PK',
        'PW',
        'PS',
        'PA',
        'PG',
        'PY',
        'PE',
        'PH',
        'PN',
        'PL',
        'PT',
        'PR',
        'QA',
        'RE',
        'RO',
        'RU',
        'RW',
        'BL',
        'SH',
        'KN',
        'LC',
        'MF',
        'PM',
        'VC',
        'WS',
        'SM',
        'ST',
        'A2',
        'SA',
        'SN',
        'RS',
        'SC',
        'SL',
        'SG',
        'SK',
        'SI',
        'SB',
        'SO',
        'ZA',
        'GS',
        'ES',
        'LK',
        'SR',
        'SJ',
        'SZ',
        'SE',
        'CH',
        'TW',
        'TJ',
        'TZ',
        'TH',
        'TL',
        'TG',
        'TK',
        'TO',
        'TT',
        'TN',
        'TR',
        'TM',
        'TC',
        'TV',
        'UG',
        'UA',
        'AE',
        'GB',
        'US',
        'UM',
        'UY',
        'UZ',
        'VU',
        'VE',
        'VN',
        'VG',
        'VI',
        'WF',
        'EH',
        'YE',
        'ZM'
    );
}

// ------- Changes in Database
// ALTER TABLE `campaigns` CHANGE `blocked` `blocked` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL, 
// CHANGE `today_spent` `today_spent` DECIMAL(10,6) NULL DEFAULT NULL, 
// CHANGE `today_spent_adn` `today_spent_adn` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL, //
// CHANGE `cc_blocked` `cc_blocked` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL, 
// CHANGE `backup` `backup` INT(1) NULL DEFAULT NULL, CHANGE `subids` `subids` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL, 
// CHANGE `today_impressions` `today_impressions` INT(10) UNSIGNED NULL DEFAULT NULL;