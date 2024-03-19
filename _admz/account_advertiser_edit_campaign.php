<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../os-and-browsers.php';
require_once __DIR__ . '/../app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';
require_once __DIR__ . '/../functions/account_advertiser_edit_campaign.php';
$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;
if ($user_details['usertype'] != 'admin') {
    header('location: /logout.php');
}
if ($user_details['ip'] != $_SERVER['REMOTE_ADDR']) {
    header('location: /logout.php');
    die();
}
$textAresSubids = '';
$id = (int)$_REQUEST['id'];
if ($id < '1') {
    echo "Unknown campaign, unable to edit it";
    die();
}
$extra_condition = "";
if ($user_details['usertype'] != 'admin') {
    $extra_condition = " AND `username`='$username' ";
}
$campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$id' $extra_condition "));
if (!$campaign) {
    echo "Unknown campaign, unable to edit it";
    die();
}
$adv = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='{$campaign['username']}' LIMIT 1"));
if ($campaign['blacklisting']) {
    $blacklistingYes = "checked";
    $blacklistingNo = "";
} else {
    $blacklistingNo = "checked";
    $blacklistingYes = "";
}
//$publishers= mysql_query("SELECT `publisher_id` FROM `campaign_publisher` WHERE `campaign_id`='$id' AND `publisher_id` != '*' AND (`bid_adjustment` = 0 OR`bid_adjustment` = 100 )  ");
$sql_pubs_filter = "";
if ($campaign['publishertargeting'] == '1') {
    $sql_pubs_filter = " `bid_adjustment` > 0  ";
}
if ($campaign['publishertargeting'] == '0') {
    $sql_pubs_filter = " `bid_adjustment` = 0  ";
}
///
$checkslected = 0;
//$sql_pubs_filter = " `bid_adjustment` >= 0  ";
$sql_pubs = "SELECT `publisher_id`,`publisher_subid`,`bid_adjustment` FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*'  AND ( {$sql_pubs_filter} )  ";
$publishers = mysql_query($sql_pubs);
$publishersarr = array();
while ($row = mysql_fetch_assoc($publishers)) {
    $publishersarr[] = $row['publisher_id'];
}
/*echo "<pre>";
print_r($publishersarr );
exit;*/
//all pubs assigned
$sql_pubs_filter = "";
$sql_pubs_filter = " `bid_adjustment` >= 0  ";
$sql_pubs = "SELECT `publisher_id`, `bid_adjustment` FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*' AND ( {$sql_pubs_filter} )  ";
$publishers_all = mysql_query($sql_pubs);
while ($row = mysql_fetch_assoc($publishers_all)) {
    $publishersarr_values[$row['publisher_id']] = $row['bid_adjustment'];
}
/*echo "<pre>";
print_r($publishersarr_values );
exit;*/
////////////////////
if ($campaign[id] == '') {
    die();
}
$subidQueryAll = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id`= '*' AND  `publisher_subid`= '*' AND `bid_adjustment`= '100'";
$subidQueryAllResult = mysql_fetch_assoc(mysql_query($subidQueryAll));
$subidQueryWhite = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND  `publisher_subid` != '*' AND `bid_adjustment`= '100'";
$subidQueryWhiteResult = mysql_fetch_assoc(mysql_query($subidQueryWhite));
$subidQueryBlack = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_subid` != '*' AND `bid_adjustment`= '0'";
$subidQueryBlackResult = mysql_fetch_assoc(mysql_query($subidQueryBlack));
$subidQueryOther = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*'  AND `bid_adjustment` != '100' AND  `bid_adjustment` != '0'";
$subidQueryOtherResult = mysql_fetch_assoc(mysql_query($subidQueryOther));
$subidQueryTon = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*'  AND  `bid_adjustment` = '100'";
$subidQueryTonResult = mysql_fetch_assoc(mysql_query($subidQueryTon));
//print_r($subidQueryWhiteResult);
if ($subidQueryAllResult && !$subidQueryWhiteResult && !$subidQueryBlackResult || ($subidQueryOtherResult && !$subidQueryTon)) {
}
if (!$subidQueryAllResult && $subidQueryWhiteResult && !$subidQueryBlackResult || $subidQueryTon) {
    $query = mysql_query($subidQueryWhite);
    while ($row = mysql_fetch_array($query)) {
        if ($row['publisher_subid']) {
            $textAresSubids .= $row['publisher_id'] . "." . $row['publisher_subid'] . "\n";
        }
    }
}
$textAresSubids = trim($textAresSubids);
if (($subidQueryAllResult && !$subidQueryWhiteResult && $subidQueryBlackResult) || (!$subidQueryAllResult && !$subidQueryWhiteResult && $subidQueryBlackResult)) {
    $query = mysql_query($subidQueryBlack);
    while ($row = mysql_fetch_array($query)) {
        if ($row['publisher_subid']) {
            $textAresSubids .= $row['publisher_id'] . "." . $row['publisher_subid'] . "\n";
        }
    }
}
// DOMAIN TARGETING CHECK CODE
$domainQueryAll = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain`= '*'  AND `bid_adjustment`= '100'";
$domainQueryAllResult = mysql_fetch_assoc(mysql_query($domainQueryAll));
$domainQueryWhite = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND `bid_adjustment`= '100'";
$domainQueryWhiteResult = mysql_fetch_assoc(mysql_query($domainQueryWhite));
$domainQueryBlack = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND `bid_adjustment`= '0'";
$domainQueryBlackResult = mysql_fetch_assoc(mysql_query($domainQueryBlack));
$domainQueryOther = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND `bid_adjustment` != '100' AND  `bid_adjustment` != '0'";
$domainQueryOtherResult = mysql_fetch_assoc(mysql_query($domainQueryOther));
$domainQueryTon = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND  `bid_adjustment` = '100'";
$domainQueryTonResult = mysql_fetch_assoc(mysql_query($domainQueryTon));
// print_r($domainQueryTonResult);exit;
if ($domainQueryAllResult && !$domainQueryWhiteResult && !$domainQueryBlackResult || ($domainQueryOtherResult && !$domainQueryTon)) {
}
if (!$domainQueryAllResult && $domainQueryWhiteResult && !$domainQueryBlackResult || $domainQueryTon) {
    $query = mysql_query($domainQueryWhite);
    while ($row = mysql_fetch_array($query)) {
        $textAresDomains .= $row['domain'] . "\n";
    }
}
if (($domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult) || (!$domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult)) {
    $query = mysql_query($domainQueryBlack);
    while ($row = mysql_fetch_array($query)) {
        $textAresDomains .= $row['domain'] . "\n";
    }
}
// $textAresSubids = implode("\n",explode(',',$textAresSubids));
// $textAresSubids = preg_replace("/\,/", "<br/>", $textAresSubids)  ;
// print_r($textAresSubids);exit;
// echo"domainQuery </br>";print_r($domainQueryAllResult );echo"</br>";
// echo"domainQueryWhite </br>";print_r($domainidQueryWhiteResult);echo"</br>";
// echo"domainQueryBlack </br>";print_r($domainidQueryBlackResult);echo"</br>";exit;
$countryarr = explode(";", substr($campaign['country'], 0, -1));
$categoryarr = explode(";", substr($campaign['category'], 0, -1));
$browserarr = explode(";", substr($campaign['browser'], 0, -1));
$opsysarr = explode(";", substr($campaign['os'], 0, -1));
$originarr = explode(";", substr($campaign['origin'], 0, -1));
$keywordarr = explode(";", substr($campaign['keyword'], 0, -1));
$blockedarr = explode(";", substr($campaign['blocked'], 0, -1));
// $dtarr = explode(";",substr($campaign[domain_targeted],0,-1));
//new array's
$dayparting = explode(";", substr($campaign['dayparting'], 0, -1));
$dpartarr = $dayparting;
$devicetypearr = $campaign['devices'];
$devicebrandarr = explode(";", substr($campaign['devicebrand'], 0, -1));
$connectiontypearr = explode(";", substr($campaign['connectiontype'], 0, -1));
// $publishersarr = explode(";",substr($campaign[publisherfeeds],0,-1));
$subidsarr = str_replace(";", "\n", substr($campaign['subids'], 0, -1));
$dailyLimitSet = false;
$campaign['startend'] = "";
if ($campaign['start_date'] != "0" && $campaign['end_date'] != "0") {
    $campaign['startend'] = date("Y/m/d", strtotime($campaign['start_date'])) . " - " . date("Y/m/d", strtotime($campaign['end_date']));
}
$minbid = '0.01';
$catquery = mysql_query("SELECT `category_id`,`categoryname` FROM `publisher_categories` as publisher_categories LEFT JOIN `categories` as categories ON categories.id =  publisher_categories.category_id GROUP BY `category_id`");
/*
//no longer apply an incremental min bid logic
if($campaign[country]!='all'){ $minbid = $minbid + 0.50; }
if($campaign[category]!='0'){ $minbid = $minbid + 0.30; }
if($campaign[browser]!='0'){ $minbid = $minbid + 0.30; }
if($campaign[os]!='0'){ $minbid = $minbid + 0.30; }
if($campaign[origin]!='0'){ $minbid = $minbid + 0.30; }
if($campaign[keyword]!=''){ $minbid = $minbid + 2; }
*/
// $pubs_sql = "SELECT * FROM `publishers` WHERE `status`='active' ";
$dv_sql = "SELECT * FROM `device_brands` order by devicetype, name asc";
$mb_sql = "SELECT * FROM `mobile_carriers` order by country asc ";
// Update campaign before to get data
if (isset($_POST['dosub'])) {
    yeesshh_update_campaign($campaign, $_POST, '_admz-account_advertiser_edit_campaign');
}
// Get campaign sub categories
$campaign_sub_categories_query = mysql_query("SELECT `sub_category_id` FROM `campaign_sub_categories` WHERE `campaign_id`=" . $campaign['id'] . " and sub_category_id != '*'");
$campaign_sub_categories_ids = [];
while ($row = mysql_fetch_assoc($campaign_sub_categories_query)) {
    $campaign_sub_categories_ids[] = $row['sub_category_id'];
}
// AdFormat info
$ad_formats_query = mysql_query("SELECT * FROM `ad_formats`;");
$ad_formats = [];
while ($row = mysql_fetch_assoc($ad_formats_query)) {
    $ad_formats[strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', trim($row['name'])))] = $row;
}
// Traffic types
$available_sub_categories_ids = [3, 5, 6, 8, 0];
$available_sub_categories_query = mysql_query("SELECT * FROM `sub_categories` WHERE `sub_category_id` IN (" . implode(', ', $available_sub_categories_ids) . ")");
$available_sub_categories = [];
while ($row = mysql_fetch_assoc($available_sub_categories_query)) {
    $available_sub_categories[(int)$row['sub_category_id']] = $row;
}
?><!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit campaign - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet"
          type="text/css"/>
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css"/>
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css"/>
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css"/>
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link href="plugins/select2/select2.css" rel="stylesheet"/>
    <link href="plugins/select2/select2-bootstrap.css" rel="stylesheet"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css"/>
    <link href="../css/select2.css" rel="stylesheet"/>
    <link href="../css/default.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../checkbox.css"/>
    <link rel="stylesheet" href="../fnon.min.css">
    <style>
        .row .col-md-6 div.box {
            width: 125% !important;
        }

        .select2-container {
            width: 94% !important;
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

        .plr15 {
            padding: 0 15px;
        }

        .btmifcmpgncont {
            margin-top: 10px;
        }

        @media (max-width: 1199px) {
            .main-header .nav li a {
                padding: 15px 10px;
            }

            body a.yesshbdash {
                padding: 15px !important;
            }

            .navbar-brand > img {
                height: 30px !important;
            }

            .navbar > .container .navbar-brand {
                display: flex;
                align-items: center;
            }
        }

        @media (max-width: 991px) {
            body .main-header .navbar .nav > li > a {
                padding: 15px 5px;
            }

            .user.user-menu a.dropdown-toggle span.hidden-xs {
                display: none;
            }

            .navbar-brand > img {
                height: 25px !important;
            }

            .col-md-3[align="right"] {
                text-align: left;
            }
        }

        @media (max-width: 767px) {
            .navbar-header button.navbar-toggle,
            body .main-header .navbar .dropdown-menu li a {
                color: #333 !important;
            }

            .skin-red-light .main-header .navbar .nav > li > a:focus {
                background-color: transparent !important;
            }

            .navbar-custom-menu ul.nav.navbar-nav li:first-child {
                display: none;
            }

            .custom-header div#navbar-collapse {
                width: 100%;
            }

            .main-header .navbar-collapse.pull-left ul {
                float: left !important;
            }

            .navbar-collapse.pull-left + .navbar-custom-menu {
                position: absolute;
                top: 0;
                right: 0;
            }

            body .main-header .navbar .nav > li > a {
                padding: 5px;
            }

            .col-md-12.custom-header {
                padding: 0;
            }

            body.skin-red-light .main-header .navbar .nav > li.user.user-menu > a {
                padding: 15px 5px;
            }

            .navbar-brand > img {
                height: 25px !important;
            }

            .user.user-menu li.user-footer a.btn {
                padding: 6px 12px;
            }

            .mobtablestyle {
                overflow: auto;
            }

            .input_tglinfo {
                display: flex;
                align-items: center;
            }

            .skin-red-light .content-header {
                padding: 15px 0 0;
            }

            .main-header .navbar-toggle {
                float: left;
            }

            .custom-header ul.nav.navbar-nav li {
                display: block;
                float: left;
                width: 100%;
            }

            body.skin-red-light .main-header .navbar .nav > li > a {
                padding: 10px 5px;
                float: left;
                width: 100%;
            }

            body.skin-red-light .main-header .navbar .nav > li.dropdown.user.user-menu a.dropdown-toggle {
                padding: 15px 0;
            }
        }

        @media (max-width: 440px) {
            .content-wrapper section.content {
                padding-left: 0;
                padding-right: 0;
            }

            .fixed .content-wrapper {
                padding-top: 60px;
            }

            .radio-inline + .radio-inline {
                margin: 0 10px 0 0;
            }

            .radio label {
                line-height: 14px;
            }
        }

        /*Hide disabled OS options*/
        .pc__os.select2-result-unselectable, .mobile__os.select2-result-unselectable {
            display: none;
        }
    </style>
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('js', new Date());
        gtag('config', 'UA-97850161-1');
    </script>
    <script>
        window.yeesshhOSBrowsers = JSON.parse('<?php echo json_encode($yeesshhOSBrowsers); ?>');
    </script>
</head>
<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
<body class="skin-red-light layout-top-nav fixed">
<img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
<div class="wrapper">
    <?php require_once 'account_menu.php'; ?>
    <!-- Full Width Column -->
    <div class="content-wrapper">
        <div class="container">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <?php if (isset($_REQUEST['cloned']) && $_REQUEST['cloned'] == true) { ?>
                    <h1>
                        Clone campaign
                        <small>Modify campaign details.</small>
                    </h1>
                <?php } else { ?>
                    <h1>
                        Edit campaign
                        <small>Modify campaign details.</small>
                    </h1>
                <?php } ?>
            </section>
            <!-- Main content -->
            <section class="content">
                <div class="">
                    <div class="box box-danger">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Campaign Details</h3>
                        </div>
                        <form action="/_admz/account_advertiser_edit_campaign.php?id=<?= $id; ?>" method=post>
                            <div class="box-body">
                                <?php
                                if (isset($_POST['dosub'])) {
                                    $checkslected = 1;
                                    $pref = $_SERVER['HTTP_REFERER'];
                                    //echo $pref;
                                    // if(!preg_match("https://platform.yeesshh.com/_admz/account_advertiser_edit_campaign.php/i",$pref)){ die(); }
                                    $title = htmlspecialchars(strip_tags($_REQUEST['title']), ENT_QUOTES);
                                    $allow_adult = (int)$_REQUEST['allow_adult'];
                                    $adult_content = (int)$_REQUEST['adult_content'];
                                    $minbid = htmlspecialchars(strip_tags($_REQUEST['minbid']), ENT_QUOTES);
                                    $maxbid = htmlspecialchars(strip_tags($_REQUEST['maxbid']), ENT_QUOTES);
                                    $daily_limit = (int)htmlspecialchars(strip_tags($_REQUEST['daily_limit']), ENT_QUOTES);
                                    $dlimit = htmlspecialchars(strip_tags($_REQUEST['dlimit']), ENT_QUOTES);
                                    /* if(is_null($campaign['budget'])){
                                    $budgetCol = "`budget`= '".htmlspecialchars(strip_tags($_REQUEST['budget']),ENT_QUOTES)."' , ";
                                    $budget = htmlspecialchars(strip_tags($_REQUEST['budget']),ENT_QUOTES);
                                } else{
                                    $budgetCol = '';
                                    $budget = '';
                                } */
                                    /* For Campaing Budget New Functionalty by Hari*/
                                    $budget = htmlspecialchars(strip_tags($_REQUEST['budget']), ENT_QUOTES);
                                    if ($campaign['campaign_budget'] == '1' || $campaign['campaign_budget'] == 1) {
                                        $checkbudget = 1;
                                    } else {
                                        $checkbudget = 2;
                                    }
                                    if ($campaign['budget'] == "0") {
                                        $budgetCol = "`budget`= '" . htmlspecialchars(strip_tags($_REQUEST['budget']), ENT_QUOTES) . "' , ";
                                        $budget = htmlspecialchars(strip_tags($_REQUEST['budget']), ENT_QUOTES);
                                    } else {
                                        $budgetCol = '';
                                    }
                                    /* For Campaing Budget New Functionalty by Hari*/
                                    /* if(is_null($campaign['budget']) && $title){
                                    $titleCol = "`title`= '".htmlspecialchars(strip_tags($_REQUEST['title']),ENT_QUOTES)."' , ";
                                    $tit = htmlspecialchars(strip_tags($_REQUEST['title']),ENT_QUOTES);
                                } else{
                                    $titleCol = '';
                                    $tit = '';
                                } */
                                    /* For Campaing Budget New Functionalty by Hari*/
                                    if (($campaign['budget'] == '0') && $title) {
                                        $titleCol = "`title`= '" . htmlspecialchars(strip_tags($_REQUEST['title']), ENT_QUOTES) . "' , ";
                                        $tit = htmlspecialchars(strip_tags($_REQUEST['title']), ENT_QUOTES);
                                    } else {
                                        $titleCol = '';
                                        $titleCol = "`title`= '" . htmlspecialchars(strip_tags($_REQUEST['title']), ENT_QUOTES) . "' , ";
                                        $tit = '';
                                    }
                                    /* For Campaing Budget New Functionalty by Hari*/
                                    // var_dump($dlimit);exit;
                                    if ($dlimit == 1) {
                                        $dailyLimitSet = true;
                                        $daily_limit = 0;
                                        $daily_budget_limit = 0;
                                        $dlimit1 = "checked";
                                        $dlimit2 = "";
                                        $dlimit3 = "";
                                    } else if ($dlimit == 2) {
                                        $dailyLimitSet = true;
                                        $daily_limit = htmlspecialchars(strip_tags($_REQUEST['daily_limit']), ENT_QUOTES);
                                        $daily_budget_limit = 0;
                                        $dlimit2 = "checked";
                                        $dlimit1 = "";
                                        $dlimit3 = "";
                                    } else if ($dlimit == 3) {
                                        $dailyLimitSet = true;
                                        $daily_limit = 0;
                                        $daily_budget_limit = htmlspecialchars(strip_tags($_REQUEST['daily_limit']), ENT_QUOTES);
                                        $dlimit3 = "checked";
                                        $dlimit1 = "";
                                        $dlimit2 = "";
                                    }/*else{
                                        $dailyLimitSet = true;
                                        $daily_limit = 0;
                                        $daily_budget_limit = 0;
                                         $dlimit1 = "checked";
                                         $dlimit2 = "";
                                         $dlimit3 = "";
                                }*/
                                    if (isset($_REQUEST['blacklisting_value']) && !empty($_REQUEST['blacklisting_value'])) {
                                        $blacklisting_value = htmlspecialchars($_REQUEST['blacklisting_value'], ENT_QUOTES);
                                    } else {
                                        $blacklisting_value = '0';
                                    }
                                    $blacklisting = htmlspecialchars($_REQUEST['blacklisting'], ENT_QUOTES);
                                    $url = htmlspecialchars($_REQUEST['url'], ENT_QUOTES);
                                    $old_url = htmlspecialchars($_REQUEST['old_url'], ENT_QUOTES);
                                    $updateURL = 0;
                                    $status = $campaign['status'];
                                    if ($url) {
                                        //$Checkurl = parse_url($url);
                                        if ((substr($url, 0, 7) == "http://") || (substr($url, 0, 8) == "https://")) {
                                            $validUrl = '1';
                                        } else {
                                            $validUrl = '0';
                                        }
                                    }
                                    if ($old_url != $url) {
                                        $updateURL = 1;
                                        $status = 'Pending';
                                    }
                                    // $daily_limit = htmlspecialchars(strip_tags($_REQUEST['daily_limit']),ENT_QUOTES);
                                    $startend = htmlspecialchars($_REQUEST['startend'], ENT_QUOTES);
                                    $startend = explode(" - ", $startend);
                                    $start_date = (int)str_replace("/", "", $startend[0]);
                                    $end_date = (int)str_replace("/", "", $startend[1]);
                                    $frequency = (int)htmlspecialchars($_REQUEST['frequency'], ENT_QUOTES);
                                    $frequencyperiod = htmlspecialchars($_REQUEST['frequencyperiod'], ENT_QUOTES);
                                    $dspeed = htmlspecialchars($_REQUEST['dspeed'], ENT_QUOTES);
                                    $dayparting = implode(";", $_POST['dayparting']) . ';';
                                    $dpartarr = explode(";", $dayparting);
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
                                    $pt = htmlspecialchars($_REQUEST['pt'], ENT_QUOTES);
                                    $publishertargeting_all = 0;
                                    if ($pt == 'all') {
                                        $publisherspost = '0';
                                        $publisherstargetingpost = '1';
                                        $publiserToRemove = $publishersarr;
                                        $publishersarr = array();
                                        $publishertargeting_all = 1;
                                    }
                                    if ($pt == 'selected' || $pt == 'selectedexec') {
                                        $publishersarr = $publisherspre = $_POST['publishers'];
                                    }
                                    if ($pt == 'selectedexec' && empty($_POST['publishers'])) {
                                        $publishertargeting_all = 1;
                                    }
                                    if ($pt == 'selected') {
                                        $publisherstargetingpost = '1';
                                    }
                                    if ($pt == 'selectedexec') {
                                        $publisherstargetingpost = '0';
                                    }
                                    $campaign['publishertargeting'] = $pt;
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
                                    }
                                    if ($dt == 'selected') {
                                        $domainSelected = 'white';
                                    }
                                    if ($dt == 'selectedexec') {
                                        $domainSelected = 'black';
                                    }
                                    $categorypre = $_POST['category'];
                                    foreach ($categorypre as $categoryafter) {
                                        $categorypost .= $categoryafter . ";";
                                    }
                                    $categoryarr = substr($categorypost, 0, -1);
                                    $categoryarr = explode(";", $categoryarr);
                                    $dv = htmlspecialchars($_REQUEST['dv'], ENT_QUOTES);
                                    $dvpost = $dv;
                                    //if($dv=='all'){ $dvpost='0'; }
                                    /*
                                        if($dv=='all'){
                                            //setting all now as ADN system is not ready for all
                                            $dvpost='1;2;3;4;5;6;';
                                            $_POST['devicetype'] = array(1,2,3,4,5,6);
                                        }
                                    */
                                    /*
                                   if($dv=='selected') {
                                        $dvpre = $_POST['devicetype'];
                                        foreach($dvpre as $dvafter){ $dvpost.=$dvafter.";"; }
                                        $devicetypearr=substr($dvpost,0,-1);
                                        $devicetypearr=explode(";",$devicetypearr);
                                    }
                                     */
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
                                        if ($_REQUEST['mobilecarrier']) {
                                            $mobilecarrierpost = str_replace(",", ";", $_POST['mobilecarrier']);
                                            $mobilecarrierarr = substr($mobilecarrierpost, 0, -1);
                                            $mobilecarrierarr = explode(";", $mobilecarrierarr);
                                        }
                                    }
                                    $br = htmlspecialchars($_REQUEST['br'], ENT_QUOTES);
                                    //if($br=='all'){ $browserpost='0'; }
                                    if ($br == 'all') {
                                        //manually setting until ADN supports ALL
                                        $br = 'selected';
                                        /* for($count_browser = 1; $count_browser<=10; $count_browser++){
                                            $_POST['browser'][$count_browser] = $count_browser;
                                        } */
                                        $_POST['browser'] = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10);
                                        // if ((int)$devicetypearr == 2 || $devicetypearr == '2') {
                                        //     $_POST['browser'] = array(1,2,3,4);
                                        // } else {
                                        //     //13;0;2;27;8
                                        //     $_POST['browser'] = array(5,6,7,8,9,10);
                                        // }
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
                                    //if($ops=='all'){ $opsyspost='0'; }
                                    if ($ops == 'all') {
                                        //assigning each one unitl ADN supports ALL
                                        $ops = 'selected';
                                        $_POST['opsys'] = array(28, 15, 14, 0, 13, 2, 27, 8);
                                        // if ((int)$devicetypearr == 2 || $devicetypearr == '2') {
                                        //     $_POST['opsys'] = array(28,15,14);
                                        // } else {
                                        //     //13;0;2;27;8
                                        //     $_POST['opsys'] = array(0,13,2,27,8);
                                        // }
                                        // for($count_os = 1; $count_os<=9; $count_os++){
                                        //  $_POST['opsys'][$count_os] = $count_os;
                                        // }
                                    }
                                    if ($ops == 'selected') {
                                        $opsyspre = $_POST['opsys'];
                                        foreach ($opsyspre as $opsysafter) {
                                            $opsyspost .= $opsysafter . ";";
                                        }
                                        $opsysarr = substr($opsyspost, 0, -1);
                                        $opsysarr = explode(";", $opsysarr);
                                    }
                                    // echo '<pre>'; print_r($opsysarr);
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
                                    //  if($dt=='all'){ $dtpost=''; }
                                    //  if($dt=='selected') { $dtpre = $_POST['domain_targeted']; foreach($dtpre as $dtafter){ $dtpost.=$dtafter.";"; } $dtarr=substr($dtpost,0,-1); $dtarr=explode(";",$dtarr); }
                                    $blockedpre = $_POST['blocked'];
                                    foreach ($blockedpre as $blockedafter) {
                                        $blockedpost .= $blockedafter . ";";
                                    }
                                    $blockedarr = substr($blockedpost, 0, -1);
                                    $blockedarr = explode(";", $blockedarr);
                                    $domainsArray = explode("\n", $_REQUEST['domain_targeted']);
                                    $domainsArray = array_filter($domainsArray, 'trim');
                                    $domains = array_map('trim', $domainsArray);
                                    $domains = array_unique($domains);
                                    // print_r($domains);exit;
                                    $domainErrors = '';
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
                                    if ($pub1 == 'white') {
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
                                    $subiddd = array_filter($subiddd, 'trim');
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
                                                $checksub = 0;
                                                break;
                                            }
                                        }
                                    }
                                    if ($pub1 == 'black' || $pub1 == 'white') {
                                        if ((!isset($_POST['publishers']) && (empty($_REQUEST['publisher_subid'])))) {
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
                                        // if($uniquesubid < $subidcount){
                                        //         $duplictaesubid = 1;
                                        // }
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
                                        // echo "<pre>";
                                        // print_r($publishersIdscheck);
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
                                        $pt1 = htmlspecialchars($_REQUEST['pt'], ENT_QUOTES);
                                    }
                                    //------------------ Coupon Category -------------------------------
                                    $isCoupon = false;
                                    if ($categorypost == 116) {
                                        $isCoupon = true;
                                    }
                                    $limitshow = 0;
                                    if ($dlimit == 3 && $isCoupon === false) {
                                        $limitshow1 = $maxbid * 5;
                                        $limitshow = number_format($limitshow1, 0);
                                    } elseif ($dlimit == 3 && $isCoupon === true) {
                                        $limitshow1 = $maxbid / 10;
                                        $limitshow = number_format($limitshow1, 2);
                                    }
                                    //------------------------------------------------------------------
                                    $pieces = explode(";", $countrypost);
                                    if (is_null($campaign['budget']) && $title == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Enter your campaign title.</p>
            </div>
            ';
                                    } else if ($duplictaesubid == '1') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>  Duplicate subids not allowed.</p>
            </div>
            ';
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
                                    } else if ($checksub == '0') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please add the subids  proper format. </p>
            </div>
            ';
                                    } else if ($totalblacklist == '1') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You can`t blacklist the all Publisher Ids. </p>
            </div>
            ';
                                    } else if ($selectpub == '0') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please add the publishers ID. </p>
            </div>
            ';
                                        // }else if(is_null($campaign['budget']) && $budget <1){
                                    } else if ($campaign['budget'] == '0' && $budget < 1 && ($checkbudget == 1)) {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>The budget must be higher or equal to $1.00 USD.</p>
            </div>
            ';
                                    } else if ($campaign['budget'] == '0' && $budget < $maxbid && $checkbudget == 1) {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>The budget must be higher or equal to your maximum bid.</p>
            </div>
            ';
                                    } else if ($domainErrors) {
                                        echo $domainErrors;
                                    } else if ($url == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Enter your landing page URL.</p>
            </div>
            ';
                                    } else if ($validUrl == '0') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please add the Landing Url with the https or http.</p>
            </div>
            ';
                                    } else if ($pt == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select publishers.</p>
            </div>
            ';
                                    } else if ($st == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select subids.</p>
            </div>
            ';
                                    } else if ($db == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select mobile brands.</p>
            </div>
            ';
                                    } else if ($br == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select browsers.</p>
            </div>
            ';
                                    } else if ($co == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select countries.</p>
            </div>
            ';
                                    } else if ($dv == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select devices.</p>
            </div>
            ';
                                    } else if ($ct == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select connection type.</p>
            </div>
            ';
                                    } else if ($ct == 'selected' && in_array(2, $_POST['connectiontype']) && $mc == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select mobile carrier.</p>
            </div>
            ';
                                    } else if ($daily_limit < 0 || (!(is_numeric($daily_limit)))) {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Invalid daily limit amount.</p>
            </div>
            ';
                                    } else if ($countrypost == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select the countries if you have chosen the "Selected countries" option.</p>
            </div>
            ';
                                    } else if ($categorypost == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select at least one category.</p>
            </div>
            ';
                                    } else if (count($categorypre) > 1) {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select only one category.</p>
            </div>
            ';
                                    } else if ($browserpost == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select the browsers if you have chosen the "Selected browsers" option.</p>
            </div>
            ';
                                    } /// validation for impression //
                                    else if ($maxbid > 4 && $daily_budget_limit < $limitshow) {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>The daily Limit should be equal or greater than $' . $limitshow . '.</p>
            </div>
            ';
                                    } else if ($dlimit == 2 && $maxbid > 4 && $daily_limit < 5000 && $isCoupon == false) {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>The daily Limit should be equal or greater than 5000.</p>
            </div>
            ';
                                    } else if ($dlimit == 2 && $daily_limit < 100 && $isCoupon == true) {
                                        echo '
                <div class="alert alert-warning alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="fa fa-warning"></i> Warning!</h4>
                    <p>The daily Limit should be equal or greater than 100.</p>
                </div>
                ';
                                    } else if ($blacklisting == 1 && $blacklisting_value <= 0) {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please enter max impressions.</p>
            </div>
            ';
                                    } else if ($opsyspost == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select the operating systems if you have chosen the "Selected operating systems" option.</p>
            </div>
            ';
                                        /*
            } else if($originpost==''){
            echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select the visit origin if you have chosen the "Selected visit origins" option.</p>
            </div>
            ';
            } */
                                    } else if ($dayparting == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select at least one value in the day parting section.</p>
            </div>
            ';
                                    } else if ($pt == '') {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select Publisher targeting type.</p>
            </div>
            ';
                                    } else if (($maxbid > 10) && (sizeof(array_filter($pieces)) > 1)) {
                                        echo '
            <div class="alert alert-warning alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please limit your targeting to ONE only country. (error message source: high CPM)</p>
            </div>
            ';
                                    } else {
                                        if ($updateURL == 1) {
                                            echo '
            <div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                <p>You have successfully modified your campaign.<br>We will review the new URL and reactivate the campaign as soon as we possible.</p>
            </div>
            ';
                                        } else {
                                            echo '
            <div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                <p>You have successfully modified your campaign.</p>
            </div>
            ';
                                        }
                                        $time = time();
                                        /*
UPDATE `campaigns` SET `allow_adult`='1', `adult_content`='0', `daily_limit`='0', `country`='AX;EC;',`category`='102;111;',`browser`='2;10;',`os`='5;6;',`origin`='',`keyword`='',`cpm`='0.51',`blocked`='',`domain_targeted`='',`start_date` = '20190420',`end_date` = '20190526',`delivery_speed` = 'even',`frequency_value`='23',`frequency_interval`='Minute',`dayparting`='1-0;1-23;3-10;7-0;7-23;',`devices`='',`devicebrand`='',`connectiontype`='',`mobilecarrier`='',`publisherfeeds`='',`subids`='',`publishertargeting`='', `subidtargeting` = '' WHERE `id`='58085'
*/
// publiserToRemove
// publisherspost
                                        //2022-06-06
                                        //Temporarily sending all campaigns to PENDING until we find a better approach for campaigns
                                        //2022-10-27
                                        //removing this temp forcing
                                        //$status = 'Pending';
                                        if ($checkbudget == 2) {
                                            $budget = 0;
                                            $campaign_budget = 0;
                                        } else {
                                            $campaign_budget = 1;
                                        }
                                        // Check to save a correct value for coupon categories
                                        if ($maxbid && in_array(116, $categoryarr)) {
                                            $maxbidToSave = $maxbid * 1000;
                                        } else $maxbidToSave = $maxbid;
                                        $url = htmlspecialchars_decode($url);
                                        $camp_sql = "UPDATE `campaigns` SET `title` = '$title', `url`='$url',`status`='$status', `allow_adult`='$allow_adult', `adult_content`='$adult_content', `daily_limit`='$daily_limit', `daily_budget_limit`='$daily_budget_limit',  `country`='$countrypost',`category`='$categorypost',`browser`='$browserpost',`os`='$opsyspost',`origin`='$originpost',`keyword`='$keywordpost',`cpm`='$maxbidToSave',`blocked`='$blockedpost',`domain_targeted`='',`start_date` = '$start_date',`end_date` = '$end_date',`delivery_speed` = '$dspeed',`frequency_value`='$frequency',`frequency_interval`='$frequencyperiod',`dayparting`='$dayparting',`devices`='$dvpost',`devicebrand`='$devicebrandpost',`connectiontype`='$connectiontypepost',`mobilecarrier`='$mobilecarrierpost',`publishertargeting`='$publisherstargetingpost', `subidtargeting` = '0' , `synched` = '0' ,`blacklisting` = '$blacklisting_value', `cloaking` = '" . $q["auto_cloaker"] . "', `previous_status` = '" . $campaign["status"] . "' , `publishertargeting_all` = '" . $publishertargeting_all . "', `budget` = '{$budget}'  WHERE `id`='$id'";
                                        //mysql_query("INSERT INTO `audit_campaigns`(`id`, `username`, `title`, `url`, `country`, `category`, `browser`, `os`, `origin`, `keyword`, `cpm`, `budget`, `blocked`, `status`, `imp`, `allowed`, `today_spent`, `daily_limit`, `cc_blocked`, `domain_targeted`, `adult_content`, `allow_adult`, `backup`, `start_date`, `end_date`, `delivery_speed`, `frequency_value`, `frequency_interval`, `dayparting`, `devices`, `devicebrand`, `connectiontype`, `mobilecarrier`, `subids`, `publishertargeting`, `subidtargeting`, `daily_budget_limit`, `today_impressions`, `synched`, `blacklisting`, `cloaking`, `last_budget_applied`, `previous_status`, `last_user_edit`, `last_user_ip`) VALUES ('$id','$user','$title','$url','$countrypost','$categorypost','$browserpost','$opsyspost','$originpost','$keywordpost','$maxbid','$budget','$blockedpost','$status','".$campaign["imp"]."','".$campaign["allowed"]."','".$campaign["today_spent"]."','$daily_limit','".$campaign["cc_blocked"]."','','$adult_content','$allow_adult','".$campaign["backup"]."','$start_date','$end_date','$dspeed','$frequency','$frequencyperiod','$dayparting','$dvpost','$devicebrandpost','$connectiontypepost','$mobilecarrierpost','".$campaign["subids"]."','$publisherstargetingpost','$subidstargetingpost','$daily_budget_limit','$today_impressions','0','$blacklisting_value','".$q["auto_cloaker"]."','".$campaign["last_budget_applied"]."','".$campaign["status"]."','".$campaign["last_user_edit"]."','".$campaign["last_user_ip"]."')");
                                        // // print_r($browserpost);
                                        // if($publisherspost){
                                        //     foreach ($publisherspost as $key => $publisher_ids) {
                                        //          mysql_query("INSERT INTO `campaign_publisher` (`campaign_id`,`publisher_id`) VALUES('$id','$publisher_ids')");
                                        //     }
                                        // }
                                        // if($publiserToRemove){
                                        //      foreach ($publiserToRemove as $key => $removeID) {
                                        //          mysql_query("DELETE FROM `campaign_publisher`  WHERE `campaign_id` = '$id' AND  `publisher_id` = '$removeID'");
                                        //     }
                                        // }
                                        if ($updateURL == 1) {
                                            mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign edit','You have successfully modified your campaign. We will review the new URL and reactivate the campaign as soon as we possible.','success','$time','1')");
                                        } else {
                                            mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign edit','Your campaign has been successfully modified.','success','$time','1')");
                                        }
                                        $abc = mysql_query($camp_sql);
                                        if (!$abc) {
                                            echo '<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-danger"></i> MYSQL Validation Error!</h4>
                            <p>Invalid query: ' . mysql_error() . '</p>
                            </div>';
                                            die();
                                        }
                                        $camp_sql_delete_pub = "delete from campaign_publisher_subids WHERE `campaign_id`='$id' AND (bid_adjustment = 0  OR bid_adjustment = 100);";
                                        /* if($pt == 'selected'){
                            $camp_sql_delete_pub = "delete from campaign_publisher_subids WHERE `campaign_id`='$id' ;";
                        }else{
                            $camp_sql_delete_pub = "delete from campaign_publisher_subids WHERE `campaign_id`='$id' AND (bid_adjustment = 0  OR bid_adjustment = 100);";
                        }*/
                                        mysql_query($camp_sql_delete_pub);
                                        // print_r($publisherspre);exit;
                                        $publishersIds = array();
                                        if ($pt == 'all') {
                                            mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','*','*','100')");
                                        } elseif ($pt == 'selected') {
                                            foreach ($publisherspre as $key => $publisher_ids) {
                                                $bid_value = 100;
                                                if (!isset($publishersarr_values[$publisher_ids]) || $publishersarr_values[$publisher_ids] == 0 || $publishersarr_values[$publisher_ids] == 100) {
                                                    $bid_value = 100;
                                                }
                                                if (isset($publishersarr_values[$publisher_ids]) && $publishersarr_values[$publisher_ids] <> 0 && $publishersarr_values[$publisher_ids] <> 100) {
                                                    $bid_value = $publishersarr_values[$publisher_ids];
                                                }
                                                $publishersIds[] = $publisher_ids;
                                                mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','$publisher_ids','*','100')");
                                            }
                                            mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','*','*','0')");
                                        } elseif ($pt == 'selectedexec') {
                                            foreach ($publisherspre as $key => $publisher_ids) {
                                                if (!isset($publishersarr_values[$publisher_ids]) || $publishersarr_values[$publisher_ids] == 0 || $publishersarr_values[$publisher_ids] == 100) {
                                                    mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','$publisher_ids','*','0')");
                                                }
                                            }
                                            mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','*','*','100')");
                                            // print_r("BLACK");exit;
                                        }
                                        /* print_r($publishersIds);
   exit();*/
                                        //$camp_sql_delete = "delete from campaign_publisher_subids WHERE `campaign_id`='$id' AND  ( `publisher_id`='*' OR `publisher_subid`='*' OR (`bid_adjustment` = '0') OR (`bid_adjustment` = '100')) ;";
                                        //  mysql_query($camp_sql_delete);
                                        $subiddd = explode("\n", $_REQUEST['publisher_subid']);
                                        $subiddd = array_filter($subiddd, 'trim');
                                        /*  print_r($subiddd);exit;
                              //echo $subid;*/
                                        if ($subid == 'all') {
                                            mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','*','*','100')");
                                        } elseif ($subid == 'white') {
                                            $subiidArray = array_filter($subiddd, 'trim');
                                            $subiiid = array_map('trim', $subiidArray);
                                            $subiddd = array_unique($subiiid);
                                            foreach ($subiddd as $subb) {
                                                $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                                                if (in_array($pubidsnew, $publishersIds)) {
                                                    $updatewhitelist = "UPDATE `campaign_publisher_subids` SET `bid_adjustment` = 0 WHERE `campaign_id` = '$id' AND `publisher_id` = '$pubidsnew' AND `publisher_subid` = '*' ";
                                                    mysql_query($updatewhitelist);
                                                } else {
                                                    $updatewhitelist = "INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','$pubidsnew','*','0')";
                                                    mysql_query($updatewhitelist);
                                                }
                                                $subidnew1 = substr($subb, strpos($subb, '.'));
                                                $subidnew = ltrim($subidnew1, '.');
                                                mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','$pubidsnew','$subidnew','100')");
                                            }
                                            if ($pt == 'all') {
                                                mysql_query("REPLACE INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','*','*','0')");
                                            }
                                        } elseif ($subid == 'black') {
                                            $subiidArray = array_filter($subiddd, 'trim');
                                            $subiiid = array_map('trim', $subiidArray);
                                            $subiddd = array_unique($subiiid);
                                            foreach ($subiddd as $subb) {
                                                $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                                                if (in_array($pubidsnew, $publishersIds)) {
                                                    $updateblacklist = "UPDATE `campaign_publisher_subids` SET `bid_adjustment` = 100 WHERE `campaign_id` = '$id' AND `publisher_id` = '$pubidsnew' AND `publisher_subid` = '*' ";
                                                    mysql_query($updateblacklist);
                                                } else {
                                                    $updateblacklist = "INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','$pubidsnew','*','100')";
                                                    mysql_query($updateblacklist);
                                                }
                                                $subidnew1 = substr($subb, strpos($subb, '.'));
                                                $subidnew = ltrim($subidnew1, '.');
                                                mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','$pubidsnew','$subidnew','0')");
                                            }
                                            if ($pt == 'all') {
                                                mysql_query("REPLACE INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','*','*','100')");
                                            }
                                        }
                                        // CODE TO UPDATE DOMAIN TARGETING STARTS HERE
                                        $domain_sql_delete = "delete from campaign_domains WHERE `campaign_id`='$id' AND  ( `domain`='*' OR (`bid_adjustment` = '0') OR (`bid_adjustment` = '100')) ;";
                                        mysql_query($domain_sql_delete);
                                        if ($domainSelected == 'all') {
                                            mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$id','*','100')");
                                        } elseif ($domainSelected == 'white') {
                                            foreach ($domains as $domainValue) {
                                                mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$id','$domainValue','100')");
                                            }
                                            mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$id','*','0')");
                                        } elseif ($domainSelected == 'black') {
                                            foreach ($domains as $domainValue) {
                                                mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$id','$domainValue','0')");
                                            }
                                            mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$id','*','100')");
                                        }
                                        // DOMAIN TARGETING CHECK CODE
                                        $domainQueryAll = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain`= '*'  AND `bid_adjustment`= '100'";
                                        $domainQueryAllResult = mysql_fetch_assoc(mysql_query($domainQueryAll));
                                        $domainQueryWhite = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND `bid_adjustment`= '100'";
                                        $domainQueryWhiteResult = mysql_fetch_assoc(mysql_query($domainQueryWhite));
                                        $domainQueryBlack = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND `bid_adjustment`= '0'";
                                        $domainQueryBlackResult = mysql_fetch_assoc(mysql_query($domainQueryBlack));
                                        $domainQueryOther = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND `bid_adjustment` != '100' AND  `bid_adjustment` != '0'";
                                        $domainQueryOtherResult = mysql_fetch_assoc(mysql_query($domainQueryOther));
                                        $domainQueryTon = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND  `bid_adjustment` = '100'";
                                        $domainQueryTonResult = mysql_fetch_assoc(mysql_query($domainQueryTon));
                                        // print_r($domainQueryTonResult);exit;
                                        $textAresDomains = '';
                                        if ($domainQueryAllResult && !$domainQueryWhiteResult && !$domainQueryBlackResult || ($domainQueryOtherResult && !$domainQueryTon)) {
                                        }
                                        if (!$domainQueryAllResult && $domainQueryWhiteResult && !$domainQueryBlackResult || $domainQueryTon) {
                                            $query = mysql_query($domainQueryWhite);
                                            while ($row = mysql_fetch_array($query)) {
                                                $textAresDomains .= $row['domain'] . "\n";
                                            }
                                        }
                                        if (($domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult) || (!$domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult)) {
                                            $query = mysql_query($domainQueryBlack);
                                            while ($row = mysql_fetch_array($query)) {
                                                $textAresDomains .= $row['domain'] . "\n";
                                            }
                                        }
                                        $subidQueryAll = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id`= '*' AND  `publisher_subid`= '*' AND `bid_adjustment`= '100'";
                                        $subidQueryAllResult = mysql_fetch_assoc(mysql_query($subidQueryAll));
                                        $subidQueryWhite = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND  `publisher_subid` != '*' AND `bid_adjustment`= '100'";
                                        $subidQueryWhiteResult = mysql_fetch_assoc(mysql_query($subidQueryWhite));
                                        $subidQueryBlack = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_subid` != '*' AND `bid_adjustment`= '0'";
                                        $subidQueryBlackResult = mysql_fetch_assoc(mysql_query($subidQueryBlack));
                                        $subidQueryOther = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*'  AND `bid_adjustment` != '100' AND  `bid_adjustment` != '0'";
                                        $subidQueryOtherResult = mysql_fetch_assoc(mysql_query($subidQueryOther));
                                        $subidQueryTon = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*'  AND  `bid_adjustment` = '100'";
                                        $subidQueryTonResult = mysql_fetch_assoc(mysql_query($subidQueryTon));
                                        // print_r($subidQueryTonResult);exit;
                                        $textAresSubids = '';
                                        if ($subidQueryAllResult && !$subidQueryWhiteResult && !$subidQueryBlackResult || ($subidQueryOtherResult && !$subidQueryTon)) {
                                        }
                                        if (!$subidQueryAllResult && $subidQueryWhiteResult && !$subidQueryBlackResult || $subidQueryTon) {
                                            $query = mysql_query($subidQueryWhite);
                                            while ($row = mysql_fetch_array($query)) {
                                                $textAresSubids .= $row['publisher_id'] . "." . $row['publisher_subid'] . "\n";
                                            }
                                        }
                                        if (($subidQueryAllResult && !$subidQueryWhiteResult && $subidQueryBlackResult) || (!$subidQueryAllResult && !$subidQueryWhiteResult && $subidQueryBlackResult)) {
                                            $query = mysql_query($subidQueryBlack);
                                            while ($row = mysql_fetch_array($query)) {
                                                $textAresSubids .= $row['publisher_id'] . "." . $row['publisher_subid'] . "\n";
                                            }
                                        }
                                        // print_r($textAresDomains);exit;
                                        // CODE TO UPDATE DOMAIN TARGETING ENDS HERE
                                        $campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$id' $extra_condition "));
                                        if ($campaign[id] == '') {
                                            die();
                                        }
                                        $countryarr = explode(";", substr($campaign['country'], 0, -1));
                                        $categoryarr = explode(";", substr($campaign['category'], 0, -1));
                                        $browserarr = explode(";", substr($campaign['browser'], 0, -1));
                                        $opsysarr = explode(";", substr($campaign['os'], 0, -1));
                                        $originarr = explode(";", substr($campaign['origin'], 0, -1));
                                        $keywordarr = explode(";", substr($campaign['keyword'], 0, -1));
                                        $blockedarr = explode(";", substr($campaign['blocked'], 0, -1));
                                        $dtarr = explode(";", substr($campaign['domain_targeted'], 0, -1));
                                        $campaign['startend'] = $campaign['start_date'] != "0" ? date("Y/m/d", strtotime($campaign['start_date'])) . " - " . date("Y/m/d", strtotime($campaign['end_date'])) : "";
                                        $minbid = '0.01';
                                        if ($campaign['country'] != 'all') {
                                            $minbid = $minbid + 0.50;
                                        }
                                        if ($campaign['category'] != '0') {
                                            $minbid = $minbid + 0.30;
                                        }
                                        if ($campaign['browser'] != '0') {
                                            $minbid = $minbid + 0.30;
                                        }
                                        if ($campaign['os'] != '0') {
                                            $minbid = $minbid + 0.30;
                                        }
                                        if ($campaign['origin'] != '0') {
                                            $minbid = $minbid + 0.30;
                                        }
                                        if ($campaign['keyword'] != '') {
                                            $minbid = $minbid + 2;
                                        }
                                        if ($campaign['blacklisting']) {
                                            $blacklistingYes = "checked";
                                            $blacklistingNo = "";
                                        } else {
                                            $blacklistingNo = "checked";
                                            $blacklistingYes = "";
                                        }
                                    }
                                }
                                ?>
                                <?php if (is_null($campaign['budget'])) { ?>
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext" align=right>
                                            <label>Campaign Name :</label>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" name="title" class="form-control"
                                                   placeholder="Campaign title"
                                                   value="<?= htmlspecialchars($campaign['title'], ENT_QUOTES); ?>">
                                        </div>
                                    </div>
                                <?php } else { ?>
                                    <div class="row form-group">
                                        <div class="col-md-3" align=right>
                                            <label>Campaign Name :</label>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" name="title" class="form-control"
                                                   placeholder="Campaign title"
                                                   value="<?= htmlspecialchars($campaign['title'], ENT_QUOTES); ?>">
                                        </div>
                                    </div>
                                <?php } ?>
                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                        <label>Landing URL :</label>
                                    </div>
                                    <div class="col-md-8 input_tglinfo">
                                        <input type="text" id="url" name="url" class="form-control"
                                               value="<?= urldecode($campaign['url']); ?>" autocomplete=off>
                                        <input type="hidden" name="old_url" class="form-control"
                                               value="<?= urldecode($campaign['url']); ?>" autocomplete=off>
                                        <div class="infotoggle">
                                            <a href="javascript:void(0)"><i class="fa fa-info-circle fa-fw"></i></a>
                                        </div>
                                        <div class="landurlbox">
                                            <h4>Macros</h4>
                                            <div class="landbtmurls">
                                                <ul>
                                                    <li><span class="macro" data-value="[CLICK_ID]">[CLICK_ID]:</span>
                                                        id for pixel tracking
                                                    </li>
                                                    <li><span class="macro"
                                                              data-value="[CAMPAIGN_ID]">[CAMPAIGN_ID]:</span> campaign
                                                        id
                                                    </li>
                                                    <li><span class="macro"
                                                              data-value="[PUBLISHER_ID]">[PUBLISHER_ID]:</span>
                                                        publisher id
                                                    </li>
                                                    <li><span class="macro" data-value="[SUB_ID]">[SUB_ID]:</span>
                                                        publisher sub id
                                                    </li>
                                                    <li><span class="macro" data-value="[IP]">[IP]:</span> visitor ip
                                                    </li>
                                                    <li><span class="macro" data-value="[COUNTRY]">[COUNTRY]:</span>
                                                        country
                                                    </li>
                                                    <li><span class="macro" data-value="[LANGUAGE]">[LANGUAGE]:</span>
                                                        browser language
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
                                    <div class="col-md-3" align=right>
                                        <label>Start/End date :</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" name="startend" class="form-control" placeholder="Optional"
                                               value="<?= htmlspecialchars($campaign['startend'], ENT_QUOTES); ?>"
                                               autocomplete=off>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                        <label>Countries :</label>
                                    </div>
                                    <div class="col-md-8 countrySelection">
                                        <div class="radio radio-inline" style="width:35%">
                                            <input id="coall" type="radio" name="co" value="all"
                                                   style="float:left;" <?php if ($campaign['country'] == 'all') {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="/*document.getElementById('cos').style.display='none';*/decrminbid(0.50);"/>
                                            <label for="coall" style="font-weight:400; margin-right:10px;">
                                                All countries
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-success" style="width:50%">
                                            <input id="coselected" type="radio" name="co" value="selected"
                                                   style="float:left;" <?php if ($campaign['country'] != 'all') {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="/*document.getElementById('cos').style.display='';*/incrminbid(0.50);"/>
                                            <label for="coselected" style="font-weight:400;margin-left:10px;"
                                                   data-toggle="tooltip"
                                                   title="Geotargeting increases the minimum bid by $0.50 USD">
                                                Selected countries
                                            </label>
                                        </div>
                                        <div id="cos">
                                            <div class="clearfix" style="margin-bottom:5px;"></div>
                                            <select name="country[]" id="country" multiple autocomplete=off>
                                                <?php $query = mysql_query("SELECT * FROM `new_countries`;");
                                                while ($row = mysql_fetch_assoc($query)) {
                                                    ?>
                                                    <option value='<?php echo $row['code']; ?>' <?php if (in_array($row['code'], $countryarr)) {
                                                        echo 'selected';
                                                    } ?>><?php echo $row['country']; ?>
                                                        (<?php echo $row['code']; ?>)
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <!-- Ad Format -->
                                <?php if ($campaign['ad_format'] == $ad_formats['pop']['id'] || $campaign['ad_format'] == $ad_formats['branded']['id']) { ?>
                                    <div class="row form-group">
                                        <div class="col-md-3" align=right>
                                            <label for="ad-format">Ad Format:</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div id="ad-formats">
                                                <select name="ad_format" id="ad-format" class="select2" disabled="true">
                                                    <?php foreach ($ad_formats as $key => $ad_format) { ?>
                                                        <option value='<?php echo $ad_format['id']; ?>' <?php echo $ad_format['id'] === $campaign['ad_format'] ? 'selected="selected"' : ''; ?>><?php echo $ad_format['name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                <!-- Traffic Type -->
                                <?php if ($campaign['ad_format'] == $ad_formats['branded']['id']) { ?>
                                    <div class="row form-group">
                                        <div class="col-md-3" align=right>
                                            <label for="traffic-type">Traffic Type:</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div id="traffic-types">
                                                <select name="traffic_types[]" id="traffic-type" class="select2"
                                                        multiple>
                                                    <?php foreach ($available_sub_categories as $sub_category_id => $available_sub_category) { ?>
                                                        <option value='<?php echo $sub_category_id; ?>' <?php echo in_array($sub_category_id, $campaign_sub_categories_ids) ? 'selected="selected"' : ''; ?>><?php echo $available_sub_category['sub_category_name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                <!-- Category -->
                                <div class="row form-group" <?php echo $campaign['ad_format'] == $ad_formats['branded']['id'] ? 'style="display: none;"' : ""; ?>>
                                    <div class="col-md-3" align=right>
                                        <label>Category of the campaign :</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div id="cas">
                                            <div class="clearfix" style="margin-bottom:5px;"></div>
                                            <?php
                                            // print_r(count($categoryarr));exit;
                                            $isMultipe = (count($categoryarr) > 1) ? 'multiple' : '';
                                            ?>
                                            <input type="hidden" id="techid" name="techid"
                                                   value="<?php echo $categoryarr[0]; ?>">
                                            <select name="category[]" id="category" <?php echo $isMultipe; ?>
                                                    autocomplete=off>
                                                <?php
                                                if ($categoryarr[0] != '109') {
                                                    while ($categoryRow = mysql_fetch_assoc($catquery)) {
                                                        ?>
                                                        <option value='<?php echo $categoryRow['category_id']; ?>'
                                                            <?php if (in_array($categoryRow['category_id'], $categoryarr)) {
                                                                echo 'selected';
                                                            }
                                                            ?>
                                                        >
                                                            <?php
                                                            echo $categoryRow['categoryname']; ?></option>
                                                    <?php }
                                                } else { ?>
                                                    <option value='<?php echo $categoryarr[0]; ?>'
                                                    >Tech and support
                                                    </option>
                                                <?php } ?>
                                            </select>
                                            <i class="fa fa-info-circle fa-fw"
                                               style="line-height:16px;margin-top: 12px;" data-toggle="tooltip"
                                               title="Publisher selection is based on the category selection"></i>
                                        </div>
                                    </div>
                                </div>
                                <?php ?>
                                <!-- Start Publisher Type-->
                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                        <label>Publishers :</label>
                                        <?php /*echo $campaign['publishertargeting_all'];
                                echo "<br>";
                                echo $checkslected;*/
                                        ?>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="radio radio-inline" style="width:35%">
                                            <input id=ptall type="radio" name="pt" value="all"
                                                   style="float:left;" <?php if (($campaign['publishertargeting_all'] == 1) || $_REQUEST['pt'] == 'all') {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('pts').style.display='none';decrminbid(0.30);"/>
                                            <label for=ptall style="font-weight:400; margin-right:10px;">
                                                All publishers
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-success" style="width:60%;">
                                            <input id=ptselected class="publisher_remove_all_selected" type="radio"
                                                   name="pt" value="selected"
                                                   style="float:left;" <?php if (!empty($publishersarr) && $campaign['publishertargeting'] == '1' && $campaign['publishertargeting_all'] == 0 || $_REQUEST['pt'] == 'selected') {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('pts').style.display='';incrminbid(0.30);"/>
                                            <label for=ptselected style="font-weight:400;margin-left:10px;"
                                                   data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD"*/ ?> >
                                                Whitelist publishers &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            </label>
                                            <input id=ptselectedexc class="publisher_remove_all_selected" type="radio"
                                                   name="pt" value="selectedexec"
                                                   style="float:left;" <?php if (!empty($publishersarr) && $campaign['publishertargeting'] == '0' && $campaign['publishertargeting_all'] == 0 || $_REQUEST['pt'] == 'selectedexec') {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('pts').style.display='';incrminbid(0.30);"/>
                                            <label for=ptselectedexc style="font-weight:400;margin-left:10px;"
                                                   data-toggle="tooltip">
                                                Blacklist publishers
                                            </label>
                                        </div>
                                        <div id="pts" <?php if (($checkslected == 0 && $campaign['publishertargeting_all'] == 1) || $_REQUEST['pt'] == 'all') {
                                            echo 'style="display:none;"';
                                        } ?>>
                                            <div class="clearfix" style="margin-bottom:5px;"></div>
                                            <select size="3" class="select2" name="publishers[]" id="publishers"
                                                    multiple autocomplete=off>
                                                <?php
                                                $ids = join(',', array_map('intval', $categoryarr));
                                                /*        echo "<pre>";
                                            print_r($ids);*/
                                                /*  echo "SELECT * FROM `publisher_categories` WHERE `category_id` IN(".$ids,$cat_id.") GROUP BY `publiser_id`";*/
                                                $result = mysql_query("SELECT * FROM `publisher_categories` WHERE `category_id` IN(" . $ids . ") GROUP BY `publiser_id`");
                                                //$result = mysql_query("SELECT * FROM `publishers` WHERE `status`='active'");
                                                $countpub = 0;
                                                $sql_pubs = "SELECT `publisher_id`,`publisher_subid`,`bid_adjustment` FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*'  AND ( {$sql_pubs_filter} )  ";
                                                $publishers = mysql_query($sql_pubs);
                                                $publishersarr = array();
                                                while ($row = mysql_fetch_assoc($publishers)) {
                                                    if ($row['publisher_subid'] == '*' && $campaign['publishertargeting'] == '1' && $row["bid_adjustment"] == '100') {
                                                        $publishersarr[] = $row['publisher_id'];
                                                    }
                                                    if ($row['publisher_subid'] == '*' && $campaign['publishertargeting'] == '0' && $row["bid_adjustment"] == '0') {
                                                        $publishersarr[] = $row['publisher_id'];
                                                    }
                                                }
                                                while ($row = mysql_fetch_assoc($result)) {
                                                    if ($row["publiser_id"] > 0) {
                                                        echo '<option value="' . $row["publiser_id"] . '"';
                                                        if (in_array($row["publiser_id"], $publishersarr)) {
                                                            echo 'selected';
                                                        }
                                                        echo '>' . $row["publiser_id"] . '</option>';
                                                    }
                                                    $countpub++;
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="countpub" value="<?php echo $countpub; ?> ">
                                <!-- End Publisher Type -->
                                <?php
                                ?>
                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                        <label>Subid :</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="radio radio-inline" style="width:35%">
                                            <input id=stall type="radio" name="st" value="all"
                                                   style="float:left;" <?php if ((!$subidQueryWhiteResult && !$subidQueryBlackResult) || $_REQUEST['st'] == 'all') {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('sts').style.display='none';"/>
                                            <label for=stall style="font-weight:400; margin-right:10px;">
                                                All publishers subid's
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-success" style="width:60%;">
                                            <input id=stselected type="radio" name="st" value="selected"
                                                   style="float:left;" <?php if ($subidQueryWhiteResult || $_REQUEST['st'] == 'selected') {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('sts').style.display='';"/>
                                            <label for=stselected style="font-weight:400;margin-left:10px;"
                                                   data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD"*/ ?> >
                                                Whitelist publishers subid's &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            </label>
                                            <input id=stselectedexc type="radio" name="st" value="selectedexec"
                                                   style="float:left;" <?php if ($subidQueryBlackResult || ($_REQUEST['st'] == 'selectedexec')) {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('sts').style.display='';"/>
                                            <label for=stselectedexc style="font-weight:400;margin-left:10px;"
                                                   data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD" */ ?> >
                                                Blacklist publishers subid's
                                            </label>
                                            <i class="fa fa-info-circle fa-fw"
                                               style="line-height:16px;margin-top: 12px;" data-toggle="tooltip" title="Format: feedId.subid Enter one entry per line:
                                                    1011.test "></i>
                                        </div>
                                        <?php
                                        $dis = 'none';
                                        if ($subidQueryWhiteResult || $subidQueryBlackResult || $_REQUEST['st'] == 'selectedexec' || $_REQUEST['st'] == 'selected') {
                                            $dis = 'block';
                                        }
                                        // $textAresSubids
                                        $textAresSubidsFinala = trim($textAresSubids);
                                        // echo $dis;
                                        ?>
                                        <textarea id="sts" name="publisher_subid"
                                                  style="width:100%; display: <?php echo $dis; ?>;"
                                                  data-toggle="tooltip" title="Format: publisherid.subid"><?php
                                            echo $textAresSubidsFinala;
                                            ?></textarea>
                                    </div>
                                </div>
                                <!-- Start Device Type-->
                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                        <label>Devices :</label>
                                    </div>
                                    <div class="col-md-8">
                                        <?php
                                        if ($dv != '') {
                                            $devicetypearr = $dv;
                                        }
                                        ?>
                                        <?php if ($devicetypearr == 2) {
                                            ?>
                                            <input type="hidden" name="devicetype" id="device_type_selection"
                                                   value="<?php echo $devicetypearr ?>">
                                            <div class="radio radio-inline" style="width:35%">
                                                <input id=dvall type="radio" class="device_type_selection" name="dv"
                                                       value="2" style="float:left;" checked autocomplete=off/>
                                                <label for=dvall style="font-weight:400; margin-right:10px;">
                                                    Desktop
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-success" style="width:50%">
                                                <input id=dvselected type="radio" class="device_type_selection"
                                                       name="dv" value="4" style="float:left;" autocomplete=off/>
                                                <label for=dvselected style="font-weight:400;margin-left:10px;">
                                                    Mobile
                                                </label>
                                            </div>
                                        <?php } else { ?>
                                            <div class="radio radio-inline" style="width:35%">
                                                <input id=dvall type="radio" name="dv" value="2" style="float:left;"
                                                       class="device_type_selection" autocomplete=off/>
                                                <label for=dvall style="font-weight:400; margin-right:10px;">
                                                    Desktop
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-success" style="width:50%">
                                                <input id=dvselected class="device_type_selection" type="radio"
                                                       name="dv" value="4" style="float:left;" checked
                                                       autocomplete=off/>
                                                <label for=dvselected style="font-weight:400;margin-left:10px;">
                                                    Mobile
                                                </label>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <!-- End Device Type -->
                                <div class="row form-group mobile__operating_stytaas_row">
                                    <div class="col-md-3" align=right>
                                        <label>Operating system :</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="radio radio-inline" style="width:35%">
                                            <?php
                                            if ((int)$devicetypearr == 2 || $devicetypearr == '2') {
                                                $a = array(28, 15, 14);
                                            } else {
                                                $a = array(0, 13, 2, 27, 8);
                                            }
                                            ?>
                                            <input id="osall" type="radio" name="os" value="all"
                                                   style="float:left;" <?php if (array_diff($a, $opsysarr)) {
                                                echo '';
                                            } else {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('oss').style.display='none';decrminbid(0.30);"/>
                                            <label for="osall" style="font-weight:400; margin-right:10px;">
                                                All operating systems
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-success" style="width:50%">
                                            <input id="osselected" type="radio" name="os" value="selected"
                                                   style="float:left;" <?php if (array_diff($a, $opsysarr)) {
                                                echo 'checked';
                                            } else {
                                                echo '';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('oss').style.display='';incrminbid(0.30);"/>
                                            <label for="osselected" style="font-weight:400;margin-left:10px;"
                                                   data-toggle="tooltip"
                                                   title="Operating system targeting increases the minimum bid by $0.20 USD">
                                                Selected operating systems
                                            </label>
                                        </div>
                                        <div id="oss" <?php if (array_diff($a, $opsysarr)) {
                                            echo '';
                                        } else {
                                            echo 'style="display:none;"';
                                        } ?>>
                                            <div class="clearfix" style="margin-bottom:5px;"></div>
                                            <select name="opsys[]" id="opsys" multiple autocomplete=off>
                                                <?php
                                                // Desktop & Mobile Condition
                                                if ($devicetypearr == 2) {
                                                    ?>
                                                    <option value="28"
                                                            class="pc__os" <?php if (in_array('28', $opsysarr)) {
                                                        echo 'selected';
                                                    } ?>>Windows
                                                    </option>
                                                    <option value="15"
                                                            class="pc__os" <?php if (in_array('15', $opsysarr)) {
                                                        echo 'selected';
                                                    } ?>>Mac OS
                                                    </option>
                                                    <option value="14"
                                                            class="pc__os" <?php if (in_array('14', $opsysarr)) {
                                                        echo 'selected';
                                                    } ?>>Linux
                                                    </option>
                                                    <option value="0" class="mobile__os disabledDiv">Other OS</option>
                                                    <option value="13" class="mobile__os disabledDiv">iOS</option>
                                                    <option value="2" class="mobile__os disabledDiv">Android</option>
                                                    <option value="27" class="mobile__os disabledDiv">WebOS</option>
                                                    <option value="8" class="mobile__os disabledDiv">ChromeOS</option>
                                                    <?php
                                                } else {
                                                    ?>
                                                    <option value="28" class="pc__os">Windows</option>
                                                    <option value="15" class="pc__os">Mac OS</option>
                                                    <option value="14" class="pc__os">Linux</option>
                                                    <option value="0"
                                                            class="mobile__os disabledDiv" <?php if (in_array('0', $opsysarr)) {
                                                        echo 'selected';
                                                    } ?>>Other OS
                                                    </option>
                                                    <option value="13"
                                                            class="mobile__os disabledDiv" <?php if (in_array('13', $opsysarr)) {
                                                        echo 'selected';
                                                    } ?>>iOS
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
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <!--  DOMAIN TARGETING CODE STARTS HERE  -->
                                <div class="row form-group mobile_doain_targeting_visible">
                                    <div class="col-md-3" align=right>
                                        <label>Domain targeting :</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="radio radio-inline" style="width:35%">
                                            <input id=dtall type="radio" name="dt" value="all"
                                                   style="float:left;" <?php if ($domainQueryAllResult && !$domainQueryWhiteResult && !$domainQueryBlackResult || $domainQueryOtherResult) {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('dts').style.display='none';"/>
                                            <label for=dtall style="font-weight:400; margin-right:10px;">
                                                All Domain's
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-success" style="width:60%;">
                                            <input id=dtselected type="radio" name="dt" value="selected"
                                                   style="float:left;" <?php if (!$domainQueryAllResult && $domainQueryWhiteResult && !$domainQueryBlackResult) {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('dts').style.display='';"/>
                                            <label for=dtselected style="font-weight:400;margin-left:10px;"
                                                   data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD"*/ ?> >
                                                Whitelist Domain's &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            </label>
                                            <input id=dtselectedexc type="radio" name="dt" value="selectedexec"
                                                   style="float:left;" <?php if (($domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult) || (!$domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult)) {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('dts').style.display='';"/>
                                            <label for=dtselectedexc style="font-weight:400;margin-left:10px;"
                                                   data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD" */ ?> >
                                                Blacklist Domain's
                                            </label>
                                            <i class="fa fa-info-circle fa-fw"
                                               style="line-height:16px;margin-top: 12px;" data-toggle="tooltip" title="Format: yeesshh.com or www.yeesshh.com Enter one entry per line: yeesshh.com
                                            www.yeesshh.com."></i>
                                        </div>
                                        <?php
                                        $dis = 'none';
                                        if ((!$domainQueryAllResult && $domainQueryWhiteResult && !$domainQueryBlackResult) || (($domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult) || (!$domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult))) {
                                            $dis = 'block';
                                        }
                                        ?>
                                        <textarea id="dts" name="domain_targeted"
                                                  style="width:100%; display: <?php echo $dis; ?>;"
                                                  data-toggle="tooltip"
                                                  title="Format: One domain per line (Press Enter to add new domain.)"><?php print_r($textAresDomains); ?></textarea>
                                    </div>
                                </div>
                                <!-- Start Mobile Carrier-->
                                <div class="row form-group mobile__carrier_row disabledDiv">
                                    <div class="col-md-3" align=right>
                                        <label>Mobile Carrier :</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="radio radio-inline" style="width:35%">
                                            <input id=mcall type="radio" name="mc" value="all"
                                                   style="float:left;" <?php if ($campaign['mobilecarrier'] == '0') {
                                                echo 'checked';
                                            }
                                            if ($campaign['mobilecarrier'] == '') {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('mcs').style.display='none';decrminbid(0.30);"/>
                                            <label for=mcall style="font-weight:400; margin-right:10px;">
                                                All carriers
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-success" style="width:50%">
                                            <input id=mcselected type="radio" name="mc" value="selected"
                                                   style="float:left;" <?php if ($campaign['mobilecarrier'] != '0') {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('mcs').style.display='';incrminbid(0.30);"/>
                                            <label for=mcselected style="font-weight:400;margin-left:10px;"
                                                   data-toggle="tooltip" <?php /* title="Connection Type targeting increases the minimum bid by $0.30 USD" */ ?> >
                                                Selected carriers
                                            </label>
                                        </div>
                                        <div id="mcs" <?php if ($campaign['mobilecarrier'] == '0') {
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
                                    <div class="col-md-3" align=right>
                                        <label>Mobile Brands :</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="radio radio-inline" style="width:35%">
                                            <input id=dball type="radio" name="db" value="all"
                                                   style="float:left;" <?php if ($campaign['devicebrand'] == '0') {
                                                echo 'checked';
                                            }
                                            if ($campaign['devicebrand'] == '') {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('dbs').style.display='none';decrminbid(0.30);"/>
                                            <label for=dball style="font-weight:400; margin-right:10px;">
                                                All brands
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-success" style="width:50%">
                                            <input id=dbselected type="radio" name="db" value="selected"
                                                   style="float:left;" <?php if ($campaign['devicebrand'] != '0') {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('dbs').style.display='';incrminbid(0.30);"/>
                                            <label for=dbselected style="font-weight:400;margin-left:10px;"
                                                   data-toggle="tooltip" <?php /* title="Device Type targeting increases the minimum bid by $0.30 USD" */ ?> >
                                                Selected brands
                                            </label>
                                        </div>
                                        <div id="dbs" <?php if ($campaign['devicebrand'] == '0') {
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
                                <!-- Start Connection Type-->
                                <div class="row form-group mobile__connection_row disabledDiv">
                                    <div class="col-md-3" align=right>
                                        <label>Connection Type :</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="radio radio-inline" style="width:35%">
                                            <input id=ctall type="radio" name="ct" value="all"
                                                   style="float:left;" <?php if ($campaign['connectiontype'] == '0') {
                                                echo 'checked';
                                            }
                                            if ($campaign['connectiontype'] == '') {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('cts').style.display='none';decrminbid(0.30);"/>
                                            <label for=ctall style="font-weight:400; margin-right:10px;">
                                                All devices
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-success" style="width:50%">
                                            <input id=ctselected type="radio" name="ct" value="selected"
                                                   style="float:left;" <?php if ($campaign['connectiontype'] != '0') {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('cts').style.display='';incrminbid(0.30);"/>
                                            <label for=ctselected style="font-weight:400;margin-left:10px;"
                                                   data-toggle="tooltip" <?php /* title="Connection Type targeting increases the minimum bid by $0.30 USD" */ ?> >
                                                Selected devices
                                            </label>
                                        </div>
                                        <div id="cts" <?php if ($campaign['connectiontype'] == '0') {
                                            echo 'style="display:none;"';
                                        } ?>>
                                            <div class="clearfix" style="margin-bottom:5px;"></div>
                                            <select class="select2" name="connectiontype[]" id="connectiontype" multiple
                                                    autocomplete=off>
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
                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                        <label>Browsers :</label>
                                    </div>
                                    <div class="col-md-8">
                                        <?php
                                        if ((int)$devicetypearr == 2 || $devicetypearr == '2') {
                                            $b = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10);
                                        } else {
                                            $b = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10);
                                        }
                                        ?>
                                        <div class="radio radio-inline" style="width:35%">
                                            <input id="brall" type="radio" name="br" value="all"
                                                   style="float:left;" <?php if (array_diff($b, $browserarr)) {
                                                echo '';
                                            } else {
                                                echo 'checked';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('brs').style.display='none';decrminbid(0.30);"/>
                                            <label for="brall" style="font-weight:400; margin-right:10px;">
                                                All browsers
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-success" style="width:50%">
                                            <input id="brselected" type="radio" name="br" value="selected"
                                                   style="float:left;" <?php if (array_diff($b, $browserarr)) {
                                                echo 'checked';
                                            } else {
                                                echo '';
                                            } ?> autocomplete=off
                                                   onchange="document.getElementById('brs').style.display='';incrminbid(0.30);"/>
                                            <label for="brselected" style="font-weight:400;margin-left:10px;"
                                                   data-toggle="tooltip"
                                                   title="Browser targeting increases the minimum bid by $0.20 USD">
                                                Selected browsers
                                            </label>
                                        </div>
                                        <div id="brs" <?php if (array_diff($b, $browserarr)) {
                                            echo '';
                                        } else {
                                            echo 'style="display:none;"';
                                        } ?>>
                                            <div class="clearfix" style="margin-bottom:5px;"></div>
                                            <select name="browser[]" id="browser" class="select2" multiple
                                                    autocomplete=off>
                                                <?php foreach ($yeesshhBrowsers as $yeesshhBrowser) { ?>
                                                    <option class="" value="<?php echo $yeesshhBrowser['id']; ?>"
                                                        <?php echo in_array($yeesshhBrowser['id'], $browserarr) ? 'selected' : ''; ?>>
                                                        <?php echo $yeesshhBrowser['title']; ?>
                                                    </option>
                                                <?php } ?>
                                                <?php /*
                                                    <?php foreach ($yeesshhBrowsers as $yeesshhBrowser):
                                                        // Filter for mobile/desktop devices
                                                        $classes = $yeesshhBrowser['classes'];
                                                        if ($devicetypearr == 2 || $devicetypearr == 4) {
                                                            if (!in_array($devicetypearr == 2 ? 'pc__os' : 'mobile__os', $yeesshhBrowser['classes'])) {
                                                                $classes[] = 'disabledDiv';
                                                            }
                                                        }
                                                        ?>
                                                        <option class="<?php echo implode(' ', $classes); ?>"
                                                                value="<?php echo $yeesshhBrowser['id']; ?>"
                                                            <?php echo in_array($yeesshhBrowser['id'], $browserarr) ? 'selected' : ''; ?>>
                                                            <?php echo $yeesshhBrowser['title']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
 */ ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                        <label style="line-height:16px;"><?php
                                            // Checking for coupon category
                                            echo in_array(116, $categoryarr) ? "Cost Per Click" : "Bid per thousand impressions"
                                            ?> :</label>
                                    </div>
                                    <!--
                                            <div class="col-md-3">
                                                <div class="input-group">
                                                    <span class="input-group-addon" style="background:#eee;">Min:</span>
                                                <input type="text" class="form-control" name="minbid" id="minbid" value="<?= $minbid; ?>" readonly autocomplete="off">
                                                </div>
                                            </div>
                                            -->
                                    <div class="col-md-3">
                                        <div class="input-group" data-toggle="tooltip"
                                             title="Maximum bid must be equal or above the minimum bid.">
                                            <span class="input-group-addon">$</span>
                                            <?php
                                            if (isset($_REQUEST['daily_limit'])) {
                                                $dailymax = $maxbid;
                                                $maxbidToShow = $dailymax;
                                            } else {
                                                $dailymax = $campaign['cpm'];
                                                $maxbidToShow = $dailymax;
                                                if ($maxbidToShow && in_array(116, $categoryarr)) {
                                                    $maxbidToShow = $dailymax / 1000;
                                                }
                                            }
                                            if ($maxbidToShow && $maxbidToShow < 0.01) {
                                                // Showing normal readable number (to not show something like this `1.0E-5`)
                                                $maxbidToShow = rtrim(number_format($maxbidToShow, 9), 0);
                                            }
                                            ?>
                                            <input type="text" class="form-control" name="maxbid"
                                                   id="maxbid" value="<?= $maxbidToShow; ?>"
                                                   autocomplete="off"/>
                                            <span class="input-group-addon">USD</span>
                                        </div>
                                    </div>
                                    <div class="clicklink plr15">
                                        <i class="fa fa-info-circle fa-fw"></i><a target="_blank"
                                                                                  class="recomen_mobile_desktop_link"
                                                                                  href="https://www.yeesshh.com/volumes-and-bids-desktop/?country=all&changeBid=volumes-and-bids-desktop">click
                                            here to see recommended bid</a>
                                    </div>
                                </div>
                                <?php
                                $dailyLimitVal = $campaign['daily_limit'];
                                //$dailyBudgetLimitVal = (int) $campaign['daily_budget_limit'];
                                $dailyBudgetLimitVal = $campaign['daily_budget_limit'];
                                $limitValue = '';
                                if ($checkslected == 0) {
                                    if ($dailyLimitVal && $dailyLimitVal > 0) {
                                        $limitValue = $dailyLimitVal;
                                        $dlimit2 = "checked";
                                        $dlimit1 = "";
                                        $dlimit3 = "";
                                    } elseif ($dailyBudgetLimitVal && $dailyBudgetLimitVal > 0) {
                                        $limitValue = $dailyBudgetLimitVal;
                                        $dlimit3 = "checked";
                                        $dlimit1 = "";
                                        $dlimit2 = "";
                                    } else {
                                        $daily_limit = '';
                                        $daily_budget_limit = '';
                                        $dlimit1 = "checked";
                                        $dlimit2 = "";
                                        $dlimit3 = "";
                                    }
                                } else {
                                    if ($_REQUEST['dlimit'] == 2) {
                                        $limitValue = $_REQUEST['daily_limit'];
                                        $dlimit2 = "checked";
                                        $dlimit1 = "";
                                        $dlimit3 = "";
                                    } elseif ($_REQUEST['dlimit'] == 3) {
                                        $limitValue = $_REQUEST['daily_limit'];
                                        $dlimit3 = "checked";
                                        $dlimit1 = "";
                                        $dlimit2 = "";
                                    } else {
                                        $daily_limit = '';
                                        $daily_budget_limit = '';
                                        $dlimit1 = "checked";
                                        $dlimit2 = "";
                                        $dlimit3 = "";
                                    }
                                }
                                ?>
                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                        <label style="line-height:16px;">Daily limit :</label>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="radio radio-inline">
                                            <input type="radio" id="dailyLimitNone" name="dlimit" value="1"
                                                   style="float:left;" <?php echo $dlimit1; ?> >
                                            <label for="dailyLimitNone"
                                                   style="font-weight:400; margin-right:10px;">None</label>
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
                                            <label for="dailyLimitCapping" style="font-weight:400; margin-right:10px;">Maximum
                                                Spend per day.</label>
                                        </div>
                                        <div class="onchnae_dsf"></div>
                                        <?php if ($dlimit2 == 'checked') { ?>
                                            <div class="input-group onchnae_dsf_adasdsad" id="dailyLimit"
                                                 data-toggle="tooltip" title="Maximum amount of impressions per day."
                                                 style="margin: 12px 0 0;"><input type="text" class="form-control"
                                                                                  name="daily_limit" id="daily_limit"
                                                                                  value="<?php echo $limitValue ?>"
                                                                                  autocomplete="off"></div>
                                        <?php } elseif ($dlimit3 == 'checked') { ?>
                                            <div class="input-group onchnae_dsf_adasdsad" id="dailyLimit"
                                                 data-toggle="tooltip" title="Maximum Spend per day."
                                                 style="margin: 12px 0 0;"><input type="text" class="form-control"
                                                                                  name="daily_limit" id="daily_limit"
                                                                                  value="<?php echo $limitValue ?>"
                                                                                  autocomplete="off"></div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-3 cmntext" align="right">
                                        <label style="line-height:16px;margin-top: 12px;">Blacklisting enabled:</label>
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
                                        <i class="fa fa-info-circle fa-fw" style="line-height:16px;margin-top: 12px;"
                                           data-toggle="tooltip"
                                           title="   The system will automatically stop sending traffic from any source (publishersubid) which does not convert within the specified “max impressions”."></i>
                                        <div class="input-group" id="blacklistingNumber" data-toggle="tooltip"
                                             title="Maximum amount of impressions per day." style="margin: 12px 0 0;">
                                            <label for="blacklisting_value">Max impressions</label>
                                            <input type="text" class="form-control" name="blacklisting_value"
                                                   id="blacklisting_value" value="<?= $campaign['blacklisting']; ?>"
                                                   autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                                <?php if ($campaign['campaign_budget'] == '1') { ?>
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext">
                                            <label style="line-height:16px;">Total budget :</label>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="input-group" data-toggle="tooltip" title=""
                                                 data-original-title="You can enter any budget above $1.00 USD as long as it's equal or above the Maximimum bid.">
                                                <span class="input-group-addon">$</span>
                                                <input type="text" class="form-control" name="budget" id="budget"
                                                       value="<?php echo $campaign['budget']; ?>" autocomplete="off">
                                                <span class="input-group-addon">USD</span>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                <!-- start day parting -->
                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                        <label>Day parting :</label>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="mobtablestyle">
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
                                                               value="1-0" <? if (in_array('1-0', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-0"
                                                                                              name="dh-1-0_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-1" name="dayparting[]"
                                                               value="1-1" <? if (in_array('1-1', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-1"
                                                                                              name="dh-1-1_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-2" name="dayparting[]"
                                                               value="1-2" <? if (in_array('1-2', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-2"
                                                                                              name="dh-1-2_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-3" name="dayparting[]"
                                                               value="1-3" <? if (in_array('1-3', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-3"
                                                                                              name="dh-1-3_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-4" name="dayparting[]"
                                                               value="1-4" <? if (in_array('1-4', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-4"
                                                                                              name="dh-1-4_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-5" name="dayparting[]"
                                                               value="1-5" <? if (in_array('1-5', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-5"
                                                                                              name="dh-1-5_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-6" name="dayparting[]"
                                                               value="1-6" <? if (in_array('1-6', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-6"
                                                                                              name="dh-1-6_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-7" name="dayparting[]"
                                                               value="1-7" <? if (in_array('1-7', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-7"
                                                                                              name="dh-1-7_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-8" name="dayparting[]"
                                                               value="1-8" <? if (in_array('1-8', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-8"
                                                                                              name="dh-1-8_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-9" name="dayparting[]"
                                                               value="1-9" <? if (in_array('1-9', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-9"
                                                                                              name="dh-1-9_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-10" name="dayparting[]"
                                                               value="1-10" <? if (in_array('1-10', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-10"
                                                                                              name="dh-1-10_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-11" name="dayparting[]"
                                                               value="1-11" <? if (in_array('1-11', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-11"
                                                                                              name="dh-1-11_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-12" name="dayparting[]"
                                                               value="1-12" <? if (in_array('1-12', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-12"
                                                                                              name="dh-1-12_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-13" name="dayparting[]"
                                                               value="1-13" <? if (in_array('1-13', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-13"
                                                                                              name="dh-1-13_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-14" name="dayparting[]"
                                                               value="1-14" <? if (in_array('1-14', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-14"
                                                                                              name="dh-1-14_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-15" name="dayparting[]"
                                                               value="1-15" <? if (in_array('1-15', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-15"
                                                                                              name="dh-1-15_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-16" name="dayparting[]"
                                                               value="1-16" <? if (in_array('1-16', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-16"
                                                                                              name="dh-1-16_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-17" name="dayparting[]"
                                                               value="1-17" <? if (in_array('1-17', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-17"
                                                                                              name="dh-1-17_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-18" name="dayparting[]"
                                                               value="1-18" <? if (in_array('1-18', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-18"
                                                                                              name="dh-1-18_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-19" name="dayparting[]"
                                                               value="1-19" <? if (in_array('1-19', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-19"
                                                                                              name="dh-1-19_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-20" name="dayparting[]"
                                                               value="1-20" <? if (in_array('1-20', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-20"
                                                                                              name="dh-1-20_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-21" name="dayparting[]"
                                                               value="1-21" <? if (in_array('1-21', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-21"
                                                                                              name="dh-1-21_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-22" name="dayparting[]"
                                                               value="1-22" <? if (in_array('1-22', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-22"
                                                                                              name="dh-1-22_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-1-23" name="dayparting[]"
                                                               value="1-23" <? if (in_array('1-23', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-1-23"
                                                                                              name="dh-1-23_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Tuesday&nbsp;&nbsp;</td>
                                                    <td><input type="checkbox" id="dh-2-0" name="dayparting[]"
                                                               value="2-0" <? if (in_array('2-0', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-0"
                                                                                              name="dh-2-0_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-1" name="dayparting[]"
                                                               value="2-1" <? if (in_array('2-1', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-1"
                                                                                              name="dh-2-1_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-2" name="dayparting[]"
                                                               value="2-2" <? if (in_array('2-2', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-2"
                                                                                              name="dh-2-2_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-3" name="dayparting[]"
                                                               value="2-3" <? if (in_array('2-3', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-3"
                                                                                              name="dh-2-3_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-4" name="dayparting[]"
                                                               value="2-4" <? if (in_array('2-4', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-4"
                                                                                              name="dh-2-4_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-5" name="dayparting[]"
                                                               value="2-5" <? if (in_array('2-5', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-5"
                                                                                              name="dh-2-5_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-6" name="dayparting[]"
                                                               value="2-6" <? if (in_array('2-6', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-6"
                                                                                              name="dh-2-6_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-7" name="dayparting[]"
                                                               value="2-7" <? if (in_array('2-7', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-7"
                                                                                              name="dh-2-7_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-8" name="dayparting[]"
                                                               value="2-8" <? if (in_array('2-8', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-8"
                                                                                              name="dh-2-8_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-9" name="dayparting[]"
                                                               value="2-9" <? if (in_array('2-9', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-9"
                                                                                              name="dh-2-9_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-10" name="dayparting[]"
                                                               value="2-10" <? if (in_array('2-10', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-10"
                                                                                              name="dh-2-10_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-11" name="dayparting[]"
                                                               value="2-11" <? if (in_array('2-11', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-11"
                                                                                              name="dh-2-11_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-12" name="dayparting[]"
                                                               value="2-12" <? if (in_array('2-12', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-12"
                                                                                              name="dh-2-12_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-13" name="dayparting[]"
                                                               value="2-13" <? if (in_array('2-13', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-13"
                                                                                              name="dh-2-13_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-14" name="dayparting[]"
                                                               value="2-14" <? if (in_array('2-14', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-14"
                                                                                              name="dh-2-14_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-15" name="dayparting[]"
                                                               value="2-15" <? if (in_array('2-15', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-15"
                                                                                              name="dh-2-15_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-16" name="dayparting[]"
                                                               value="2-16" <? if (in_array('2-16', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-16"
                                                                                              name="dh-2-16_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-17" name="dayparting[]"
                                                               value="2-17" <? if (in_array('2-17', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-17"
                                                                                              name="dh-2-17_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-18" name="dayparting[]"
                                                               value="2-18" <? if (in_array('2-18', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-18"
                                                                                              name="dh-2-18_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-19" name="dayparting[]"
                                                               value="2-19" <? if (in_array('2-19', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-19"
                                                                                              name="dh-2-19_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-20" name="dayparting[]"
                                                               value="2-20" <? if (in_array('2-20', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-20"
                                                                                              name="dh-2-20_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-21" name="dayparting[]"
                                                               value="2-21" <? if (in_array('2-21', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-21"
                                                                                              name="dh-2-21_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-22" name="dayparting[]"
                                                               value="2-22" <? if (in_array('2-22', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-22"
                                                                                              name="dh-2-22_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-2-23" name="dayparting[]"
                                                               value="2-23" <? if (in_array('2-23', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-2-23"
                                                                                              name="dh-2-23_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Wednesday&nbsp;&nbsp;</td>
                                                    <td><input type="checkbox" id="dh-3-0" name="dayparting[]"
                                                               value="3-0" <? if (in_array('3-0', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-0"
                                                                                              name="dh-3-0_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-1" name="dayparting[]"
                                                               value="3-1" <? if (in_array('3-1', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-1"
                                                                                              name="dh-3-1_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-2" name="dayparting[]"
                                                               value="3-2" <? if (in_array('3-2', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-2"
                                                                                              name="dh-3-2_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-3" name="dayparting[]"
                                                               value="3-3" <? if (in_array('3-3', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-3"
                                                                                              name="dh-3-3_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-4" name="dayparting[]"
                                                               value="3-4" <? if (in_array('3-4', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-4"
                                                                                              name="dh-3-4_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-5" name="dayparting[]"
                                                               value="3-5" <? if (in_array('3-5', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-5"
                                                                                              name="dh-3-5_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-6" name="dayparting[]"
                                                               value="3-6" <? if (in_array('3-6', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-6"
                                                                                              name="dh-3-6_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-7" name="dayparting[]"
                                                               value="3-7" <? if (in_array('3-7', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-7"
                                                                                              name="dh-3-7_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-8" name="dayparting[]"
                                                               value="3-8" <? if (in_array('3-8', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-8"
                                                                                              name="dh-3-8_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-9" name="dayparting[]"
                                                               value="3-9" <? if (in_array('3-9', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-9"
                                                                                              name="dh-3-9_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-10" name="dayparting[]"
                                                               value="3-10" <? if (in_array('3-10', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-10"
                                                                                              name="dh-3-10_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-11" name="dayparting[]"
                                                               value="3-11" <? if (in_array('3-11', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-11"
                                                                                              name="dh-3-11_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-12" name="dayparting[]"
                                                               value="3-12" <? if (in_array('3-12', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-12"
                                                                                              name="dh-3-12_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-13" name="dayparting[]"
                                                               value="3-13" <? if (in_array('3-13', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-13"
                                                                                              name="dh-3-13_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-14" name="dayparting[]"
                                                               value="3-14" <? if (in_array('3-14', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-14"
                                                                                              name="dh-3-14_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-15" name="dayparting[]"
                                                               value="3-15" <? if (in_array('3-15', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-15"
                                                                                              name="dh-3-15_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-16" name="dayparting[]"
                                                               value="3-16" <? if (in_array('3-16', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-16"
                                                                                              name="dh-3-16_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-17" name="dayparting[]"
                                                               value="3-17" <? if (in_array('3-17', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-17"
                                                                                              name="dh-3-17_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-18" name="dayparting[]"
                                                               value="3-18" <? if (in_array('3-18', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-18"
                                                                                              name="dh-3-18_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-19" name="dayparting[]"
                                                               value="3-19" <? if (in_array('3-19', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-19"
                                                                                              name="dh-3-19_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-20" name="dayparting[]"
                                                               value="3-20" <? if (in_array('3-20', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-20"
                                                                                              name="dh-3-20_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-21" name="dayparting[]"
                                                               value="3-21" <? if (in_array('3-21', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-21"
                                                                                              name="dh-3-21_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-22" name="dayparting[]"
                                                               value="3-22" <? if (in_array('3-22', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-22"
                                                                                              name="dh-3-22_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-3-23" name="dayparting[]"
                                                               value="3-23" <? if (in_array('3-23', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-3-23"
                                                                                              name="dh-3-23_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Thursday&nbsp;&nbsp;</td>
                                                    <td><input type="checkbox" id="dh-4-0" name="dayparting[]"
                                                               value="4-0" <? if (in_array('4-0', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-0"
                                                                                              name="dh-4-0_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-1" name="dayparting[]"
                                                               value="4-1" <? if (in_array('4-1', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-1"
                                                                                              name="dh-4-1_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-2" name="dayparting[]"
                                                               value="4-2" <? if (in_array('4-2', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-2"
                                                                                              name="dh-4-2_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-3" name="dayparting[]"
                                                               value="4-3" <? if (in_array('4-3', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-3"
                                                                                              name="dh-4-3_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-4" name="dayparting[]"
                                                               value="4-4" <? if (in_array('4-4', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-4"
                                                                                              name="dh-4-4_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-5" name="dayparting[]"
                                                               value="4-5" <? if (in_array('4-5', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-5"
                                                                                              name="dh-4-5_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-6" name="dayparting[]"
                                                               value="4-6" <? if (in_array('4-6', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-6"
                                                                                              name="dh-4-6_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-7" name="dayparting[]"
                                                               value="4-7" <? if (in_array('4-7', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-7"
                                                                                              name="dh-4-7_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-8" name="dayparting[]"
                                                               value="4-8" <? if (in_array('4-8', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-8"
                                                                                              name="dh-4-8_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-9" name="dayparting[]"
                                                               value="4-9" <? if (in_array('4-9', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-9"
                                                                                              name="dh-4-9_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-10" name="dayparting[]"
                                                               value="4-10" <? if (in_array('4-10', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-10"
                                                                                              name="dh-4-10_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-11" name="dayparting[]"
                                                               value="4-11" <? if (in_array('4-11', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-11"
                                                                                              name="dh-4-11_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-12" name="dayparting[]"
                                                               value="4-12" <? if (in_array('4-12', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-12"
                                                                                              name="dh-4-12_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-13" name="dayparting[]"
                                                               value="4-13" <? if (in_array('4-13', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-13"
                                                                                              name="dh-4-13_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-14" name="dayparting[]"
                                                               value="4-14" <? if (in_array('4-14', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-14"
                                                                                              name="dh-4-14_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-15" name="dayparting[]"
                                                               value="4-15" <? if (in_array('4-15', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-15"
                                                                                              name="dh-4-15_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-16" name="dayparting[]"
                                                               value="4-16" <? if (in_array('4-16', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-16"
                                                                                              name="dh-4-16_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-17" name="dayparting[]"
                                                               value="4-17" <? if (in_array('4-17', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-17"
                                                                                              name="dh-4-17_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-18" name="dayparting[]"
                                                               value="4-18" <? if (in_array('4-18', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-18"
                                                                                              name="dh-4-18_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-19" name="dayparting[]"
                                                               value="4-19" <? if (in_array('4-19', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-19"
                                                                                              name="dh-4-19_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-20" name="dayparting[]"
                                                               value="4-20" <? if (in_array('4-20', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-20"
                                                                                              name="dh-4-20_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-21" name="dayparting[]"
                                                               value="4-21" <? if (in_array('4-21', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-21"
                                                                                              name="dh-4-21_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-22" name="dayparting[]"
                                                               value="4-22" <? if (in_array('4-22', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-22"
                                                                                              name="dh-4-22_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-4-23" name="dayparting[]"
                                                               value="4-23" <? if (in_array('4-23', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-4-23"
                                                                                              name="dh-4-23_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Friday&nbsp;&nbsp;</td>
                                                    <td><input type="checkbox" id="dh-5-0" name="dayparting[]"
                                                               value="5-0" <? if (in_array('5-0', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-0"
                                                                                              name="dh-5-0_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-1" name="dayparting[]"
                                                               value="5-1" <? if (in_array('5-1', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-1"
                                                                                              name="dh-5-1_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-2" name="dayparting[]"
                                                               value="5-2" <? if (in_array('5-2', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-2"
                                                                                              name="dh-5-2_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-3" name="dayparting[]"
                                                               value="5-3" <? if (in_array('5-3', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-3"
                                                                                              name="dh-5-3_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-4" name="dayparting[]"
                                                               value="5-4" <? if (in_array('5-4', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-4"
                                                                                              name="dh-5-4_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-5" name="dayparting[]"
                                                               value="5-5" <? if (in_array('5-5', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-5"
                                                                                              name="dh-5-5_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-6" name="dayparting[]"
                                                               value="5-6" <? if (in_array('5-6', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-6"
                                                                                              name="dh-5-6_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-7" name="dayparting[]"
                                                               value="5-7" <? if (in_array('5-7', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-7"
                                                                                              name="dh-5-7_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-8" name="dayparting[]"
                                                               value="5-8" <? if (in_array('5-8', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-8"
                                                                                              name="dh-5-8_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-9" name="dayparting[]"
                                                               value="5-9" <? if (in_array('5-9', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-9"
                                                                                              name="dh-5-9_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-10" name="dayparting[]"
                                                               value="5-10" <? if (in_array('5-10', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-10"
                                                                                              name="dh-5-10_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-11" name="dayparting[]"
                                                               value="5-11" <? if (in_array('5-11', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-11"
                                                                                              name="dh-5-11_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-12" name="dayparting[]"
                                                               value="5-12" <? if (in_array('5-12', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-12"
                                                                                              name="dh-5-12_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-13" name="dayparting[]"
                                                               value="5-13" <? if (in_array('5-13', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-13"
                                                                                              name="dh-5-13_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-14" name="dayparting[]"
                                                               value="5-14" <? if (in_array('5-14', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-14"
                                                                                              name="dh-5-14_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-15" name="dayparting[]"
                                                               value="5-15" <? if (in_array('5-15', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-15"
                                                                                              name="dh-5-15_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-16" name="dayparting[]"
                                                               value="5-16" <? if (in_array('5-16', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-16"
                                                                                              name="dh-5-16_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-17" name="dayparting[]"
                                                               value="5-17" <? if (in_array('5-17', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-17"
                                                                                              name="dh-5-17_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-18" name="dayparting[]"
                                                               value="5-18" <? if (in_array('5-18', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-18"
                                                                                              name="dh-5-18_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-19" name="dayparting[]"
                                                               value="5-19" <? if (in_array('5-19', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-19"
                                                                                              name="dh-5-19_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-20" name="dayparting[]"
                                                               value="5-20" <? if (in_array('5-20', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-20"
                                                                                              name="dh-5-20_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-21" name="dayparting[]"
                                                               value="5-21" <? if (in_array('5-21', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-21"
                                                                                              name="dh-5-21_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-22" name="dayparting[]"
                                                               value="5-22" <? if (in_array('5-22', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-22"
                                                                                              name="dh-5-22_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-5-23" name="dayparting[]"
                                                               value="5-23" <? if (in_array('5-23', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-5-23"
                                                                                              name="dh-5-23_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Saturday&nbsp;&nbsp;</td>
                                                    <td><input type="checkbox" id="dh-6-0" name="dayparting[]"
                                                               value="6-0" <? if (in_array('6-0', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-0"
                                                                                              name="dh-6-0_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-1" name="dayparting[]"
                                                               value="6-1" <? if (in_array('6-1', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-1"
                                                                                              name="dh-6-1_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-2" name="dayparting[]"
                                                               value="6-2" <? if (in_array('6-2', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-2"
                                                                                              name="dh-6-2_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-3" name="dayparting[]"
                                                               value="6-3" <? if (in_array('6-3', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-3"
                                                                                              name="dh-6-3_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-4" name="dayparting[]"
                                                               value="6-4" <? if (in_array('6-4', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-4"
                                                                                              name="dh-6-4_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-5" name="dayparting[]"
                                                               value="6-5" <? if (in_array('6-5', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-5"
                                                                                              name="dh-6-5_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-6" name="dayparting[]"
                                                               value="6-6" <? if (in_array('6-6', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-6"
                                                                                              name="dh-6-6_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-7" name="dayparting[]"
                                                               value="6-7" <? if (in_array('6-7', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-7"
                                                                                              name="dh-6-7_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-8" name="dayparting[]"
                                                               value="6-8" <? if (in_array('6-8', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-8"
                                                                                              name="dh-6-8_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-9" name="dayparting[]"
                                                               value="6-9" <? if (in_array('6-9', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-9"
                                                                                              name="dh-6-9_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-10" name="dayparting[]"
                                                               value="6-10" <? if (in_array('6-10', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-10"
                                                                                              name="dh-6-10_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-11" name="dayparting[]"
                                                               value="6-11" <? if (in_array('6-11', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-11"
                                                                                              name="dh-6-11_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-12" name="dayparting[]"
                                                               value="6-12" <? if (in_array('6-12', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-12"
                                                                                              name="dh-6-12_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-13" name="dayparting[]"
                                                               value="6-13" <? if (in_array('6-13', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-13"
                                                                                              name="dh-6-13_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-14" name="dayparting[]"
                                                               value="6-14" <? if (in_array('6-14', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-14"
                                                                                              name="dh-6-14_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-15" name="dayparting[]"
                                                               value="6-15" <? if (in_array('6-15', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-15"
                                                                                              name="dh-6-15_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-16" name="dayparting[]"
                                                               value="6-16" <? if (in_array('6-16', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-16"
                                                                                              name="dh-6-16_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-17" name="dayparting[]"
                                                               value="6-17" <? if (in_array('6-17', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-17"
                                                                                              name="dh-6-17_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-18" name="dayparting[]"
                                                               value="6-18" <? if (in_array('6-18', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-18"
                                                                                              name="dh-6-18_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-19" name="dayparting[]"
                                                               value="6-19" <? if (in_array('6-19', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-19"
                                                                                              name="dh-6-19_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-20" name="dayparting[]"
                                                               value="6-20" <? if (in_array('6-20', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-20"
                                                                                              name="dh-6-20_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-21" name="dayparting[]"
                                                               value="6-21" <? if (in_array('6-21', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-21"
                                                                                              name="dh-6-21_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-22" name="dayparting[]"
                                                               value="6-22" <? if (in_array('6-22', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-22"
                                                                                              name="dh-6-22_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-6-23" name="dayparting[]"
                                                               value="6-23" <? if (in_array('6-23', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-6-23"
                                                                                              name="dh-6-23_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Sunday&nbsp;&nbsp;</td>
                                                    <td><input type="checkbox" id="dh-7-0" name="dayparting[]"
                                                               value="7-0" <? if (in_array('7-0', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-0"
                                                                                              name="dh-7-0_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-1" name="dayparting[]"
                                                               value="7-1" <? if (in_array('7-1', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-1"
                                                                                              name="dh-7-1_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-2" name="dayparting[]"
                                                               value="7-2" <? if (in_array('7-2', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-2"
                                                                                              name="dh-7-2_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-3" name="dayparting[]"
                                                               value="7-3" <? if (in_array('7-3', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-3"
                                                                                              name="dh-7-3_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-4" name="dayparting[]"
                                                               value="7-4" <? if (in_array('7-4', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-4"
                                                                                              name="dh-7-4_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-5" name="dayparting[]"
                                                               value="7-5" <? if (in_array('7-5', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-5"
                                                                                              name="dh-7-5_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-6" name="dayparting[]"
                                                               value="7-6" <? if (in_array('7-6', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-6"
                                                                                              name="dh-7-6_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-7" name="dayparting[]"
                                                               value="7-7" <? if (in_array('7-7', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-7"
                                                                                              name="dh-7-7_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-8" name="dayparting[]"
                                                               value="7-8" <? if (in_array('7-8', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-8"
                                                                                              name="dh-7-8_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-9" name="dayparting[]"
                                                               value="7-9" <? if (in_array('7-9', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-9"
                                                                                              name="dh-7-9_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-10" name="dayparting[]"
                                                               value="7-10" <? if (in_array('7-10', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-10"
                                                                                              name="dh-7-10_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-11" name="dayparting[]"
                                                               value="7-11" <? if (in_array('7-11', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-11"
                                                                                              name="dh-7-11_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-12" name="dayparting[]"
                                                               value="7-12" <? if (in_array('7-12', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-12"
                                                                                              name="dh-7-12_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-13" name="dayparting[]"
                                                               value="7-13" <? if (in_array('7-13', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-13"
                                                                                              name="dh-7-13_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-14" name="dayparting[]"
                                                               value="7-14" <? if (in_array('7-14', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-14"
                                                                                              name="dh-7-14_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-15" name="dayparting[]"
                                                               value="7-15" <? if (in_array('7-15', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-15"
                                                                                              name="dh-7-15_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-16" name="dayparting[]"
                                                               value="7-16" <? if (in_array('7-16', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-16"
                                                                                              name="dh-7-16_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-17" name="dayparting[]"
                                                               value="7-17" <? if (in_array('7-17', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-17"
                                                                                              name="dh-7-17_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-18" name="dayparting[]"
                                                               value="7-18" <? if (in_array('7-18', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-18"
                                                                                              name="dh-7-18_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-19" name="dayparting[]"
                                                               value="7-19" <? if (in_array('7-19', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-19"
                                                                                              name="dh-7-19_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-20" name="dayparting[]"
                                                               value="7-20" <? if (in_array('7-20', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-20"
                                                                                              name="dh-7-20_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-21" name="dayparting[]"
                                                               value="7-21" <? if (in_array('7-21', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-21"
                                                                                              name="dh-7-21_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-22" name="dayparting[]"
                                                               value="7-22" <? if (in_array('7-22', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-22"
                                                                                              name="dh-7-22_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                    <td><input type="checkbox" id="dh-7-23" name="dayparting[]"
                                                               value="7-23" <? if (in_array('7-23', $dpartarr) || $dayparting == '') {
                                                            echo 'checked="checked"';
                                                        } ?> class="css-checkbox med"/><label for="dh-7-23"
                                                                                              name="dh-7-23_lbl"
                                                                                              class="css-label med elegant"></label>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="time_zone_paltform  text-right col-md-9" style="margin-top: 10px;">
                                            <b>Time Zone: Pacific Standard Time (PST)</b></div>
                                    </div>
                                </div>
                                <!-- end day parting -->
                                <!-- start delivery speed -->
                                <!--                                <div class="row form-group">-->
                                <!--                                <div class="col-md-3" align=right>-->
                                <!--                                <label>Delivery speed :</label>-->
                                <!--                                </div>-->
                                <!--                                <div class="col-md-8">-->
                                <!--                                        -->
                                <!--                                        <div class="radio radio-inline" style="width:35%">-->
                                <!--                                        <input id="dspeedasap" type="radio" name="dspeed" value="asap" style="float:left;" -->
                                <?// if($campaign[delivery_speed]=='asap') { echo 'checked'; } if($campaign[delivery_speed]=='') { echo 'checked'; } ?><!-- />-->
                                <!--                                        <label for="dspeedasap" style="font-weight:400; margin-right:10px;">-->
                                <!--                                            A.S.A.P.-->
                                <!--                                        </label>-->
                                <!--                                        </div>-->
                                <!--                                         -->
                                <!--                                        <div class="radio radio-inline" style="width:50%">-->
                                <!--                                        <input id="dspeedasapeven" type="radio" name="dspeed" value="even" style="float:left;" -->
                                <?// if($campaign[delivery_speed]=='even') { echo 'checked'; } ?><!-- autocomplete=off/>-->
                                <!--                                        <label for="dspeedasapeven" style="font-weight:400;margin-left:10px;">-->
                                <!--                                            Even delivery-->
                                <!--                                        </label>-->
                                <!--                                        </div>-->
                                <!--                                        -->
                                <!--                                </div>-->
                                <!--                                </div>-->
                                <!-- end delivery speed -->
                                <!-- start frequency -->
                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                        <label style="line-height:16px;">Frequency :</label>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group" data-toggle="tooltip"
                                             title="Maximum clicks / visitor. 0 = no limit.">
                                            <input type="number" min=0 class="form-control" name="frequency"
                                                   id="frequency"
                                                   value="<?= htmlspecialchars($campaign['frequency_value'] == "" ? "5" : $campaign['frequency_value'], ENT_QUOTES); ?>"
                                                   autocomplete="off">
                                            <span class="input-group-addon">per</span>
                                            <select name="frequencyperiod" id="frequencyperiod" class="form-control">
                                                <option <?= htmlspecialchars($campaign['frequency_interval'] == "Minute" ? "selected" : "", ENT_QUOTES); ?> >
                                                    Minute
                                                </option>
                                                <option <?= htmlspecialchars($campaign['frequency_interval'] == "Hour" ? "selected" : "", ENT_QUOTES); ?> >
                                                    Hour
                                                </option>
                                                <option <?= htmlspecialchars($campaign['frequency_interval'] == "Day" || $campaign['frequency_interval'] == "" ? "selected" : "", ENT_QUOTES); ?> >
                                                    Day
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <!-- end frequency -->
                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                        <label>Allow adult traffic :</label>
                                    </div>
                                    <div class="col-md-3">
                                        <select name="allow_adult" id="allow_adult" class="form-control">
                                            <option value='0' <?php if ($campaign['allow_adult'] == '0') {
                                                echo 'selected';
                                            } ?>>No
                                            </option>
                                            <option value='1' <?php if ($campaign['allow_adult'] == '1') {
                                                echo 'selected';
                                            } ?>>Yes
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                        <label>Adult related campaign :</label>
                                    </div>
                                    <div class="col-md-3">
                                        <select name="adult_content" id="adult_content" class="form-control">
                                            <option value='0' <?php if ($campaign['adult_content'] == '0') {
                                                echo 'selected';
                                            } ?>>No
                                            </option>
                                            <option value='1' <?php if ($campaign['adult_content'] == '1') {
                                                echo 'selected';
                                            } ?>>Yes
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 btmifcmpgncont">
                                        If your campaign has adult related content please select the "Yes" option.
                                        Failing to do so if your campaign contains adult related content will lead to
                                        your account termination.
                                    </div>
                                </div>
                            </div>
                            <div class="">
                                <!-- <div class="box box-danger">
                                <div class="box-header with-border">
                                    <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Modify campaign Bid Adjustments</h3>
                                </div>
                                <div class="box-body">
                                <div class="col-md-4">
                                <a href="new.account_advertiser_edit_campaign_targets.php?id=<?= $id ?>" class="btn btn-lg btn-block btn-danger">Publisher Bid Adjustments</a>
                                </div>
                                <div class="col-md-4">
                                <a href="new.account_advertiser_edit_campaign_targets_subid.php?id=<?= $id ?>" class="btn btn-lg btn-block btn-danger">Subid Bid Adjustments</a>
                                </div>
                                <div class="col-md-4">
                                <a href="new.account_advertiser_edit_campaign_targets_domain.php?id=<?= $id ?>" class="btn btn-lg btn-block btn-danger">Domain Bid Adjustments</a>
                                </div>
                                </div>
                            </div> -->
                                <div class="box-footer" align=right>
                                    <button type="submit" name="dosub" class="btn btn-danger">Save changes</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <?php
                /*
                        <div class="col-md-4">


                            <div class="box box-danger">
                                <div class="box-header with-border">
                                    <h3 class="box-title"><i class="fa fa-map-marker fa-fw"></i> Targeting increases bid</h3>
                                </div>
                                <div class="box-body">
                <p>Opting to use targeting for your campaign will increase the minimum CPM bid. Each individual targeting option will increase the minimum bid by an amount listed with each targeting option.</p>
                <p></p>
                                </div>
                             </div>
                            <div class="box box-danger">
                                <div class="box-header with-border">
                                    <h3 class="box-title"><i class="fa fa-refresh fa-fw"></i> Real time bidding</h3>
                                </div>
                                <div class="box-body">
                <p>PopUnder<b>TOTAL</b> uses a real time bidding system. This means that you will only pay $0.01 USD above the next competitor's maximum bid, regardless of your own.</p>
                <p>Example : You set your maximum bid at: $10.00 USD. The next competitor has a maximum bid of $3.00 USD. You will only pay $3.01 USD for 1000 pop-unders.</p>
                <p></p>
                                </div>
                             </div>
            </div>
                        */
                ?>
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
<script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
<script src='plugins/fastclick/fastclick.min.js'></script>
<script src="dist/js/app.min.js" type="text/javascript"></script>
<script src="plugins/select2/select2.min.js"></script>
<script src="plugins/autosize/jquery.autosize.js"></script>
<script src="plugins/iCheck/icheck.min.js" type="text/javascript"></script>
<link href="plugins/iCheck/all.css" rel="stylesheet" type="text/css"/>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" href="../css/common.min.css"/>
<link rel="stylesheet" href="../css/default.min.css"/>
<link rel="stylesheet" href="../css/default.mobile.min.css"/>
<script src="../js/all.min.js"></script>
<script src="../fnon.min.js"></script>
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
    $(document).ready(function () {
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
        // AdFormat
        $('#ad-format').select2();
        $('#traffic-type').select2();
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

    function handleClick(myRadio) {
        if (myRadio.value == 0) {
            $('#blacklistingNumber').hide();
            $('#blacklisting_value').val('');
        } else {
            $('#blacklistingNumber').show();
        }
    }

    var showBrands = false;
    var mobileOS = false;
    var pcOS = false;
    $("#devicetype option:selected").each(function (i, val) {
        if ($(this).val() == 2 || $(this).val() == 3) { //MOBILE AND TABLET
            showBrands = true;
            mobileOS = true;
        }
        if ($(this).val() == 1) { //MOBILE AND TABLET
            pcOS = true;
        }
    });
    $("#country").select2();
    $("#publishers").select2();
    $("#browser").select2();
    var catid = $('#techid').val();
    if (catid == '109') {
        $("#category").select2({
            minimumResultsForSearch: Infinity,
            selectOnClose: false
        });
    } else {
        $("#category").select2();
    }
    $("#devicebrand").select2();
    $("#opsys").select2();
    $("#domain_targeted").select2();
    $("#category").on('change', function (e) {
        // Access to full data
        /*var tset = $(this).select2('data');
                    console.log(tset);
                    var selectedCategories =  [];
                    for (var i = $(this).select2('data').length - 1; i >= 0; i--) {
                        console.log("VAL OF " +i+ " = ",$(this).select2('data')[i]);
                        selectedCategories.push($(this).select2('data')[i].id);
                    }*/
        var obj = $(this).val();
        //console.log(obj);
        //var test =$("this").find(":selected").data("id");
        var selectedCategories = [];
        selectedCategories.push(obj);
        $.ajax('/ajax_get_publisher_by_categories.php', {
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
    var $connectiontype = $("#connectiontype");
    $connectiontype.select2();
    $connectiontype.on("change", function (e) {
        var tags = $connectiontype.select2('data');
        var showCarrier = false;
        $.each(tags, function (i, val) {
            if (val.id == 2) {
                showCarrier = true;
            }
        });
        if (showCarrier == true) {
            $('.mobile__carrier_row').removeClass("disabledDiv");
        } else {
            $('.mobile__carrier_row').addClass("disabledDiv");
        }
    });
    $('#dailyLimit').removeClass("disabledDiv");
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
        $('.onchnae_dsf_adasdsad').remove();
        $('.onchnae_dsf').html('<div class="input-group" id= "dailyLimit" data-toggle="tooltip" title="Maximum amount of impressions per day." style="margin: 12px 0 0;"><input type="text" class="form-control" name="daily_limit" id="daily_limit" value="<?php echo $campaign['daily_limit'];?>" autocomplete="off"></div>');
    });
    $('#dailyLimitCapping').on('click', function () {
        $('#dailyLimit').removeClass("disabledDiv");
        $('.onchnae_dsf_adasdsad').remove();
        $('.onchnae_dsf').html('<div class="input-group" id= "dailyLimit" data-toggle="tooltip" title="Maximum Spend per day." style="margin: 12px 0 0;"><input type="text" class="form-control" name="daily_limit" id="daily_limit" value="<?php echo $campaign['daily_budget_limit'];?>" autocomplete="off"></div>');
    });
</script>
<script>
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

    function onClick(e) {
        var grid = $("#mobilecarrier_view").data("kendoGrid");
        var row = $(e.target).closest("tr");
        var dataItem = grid.dataItem(row);
        var arrayPosition = selectedMobileCarriers.indexOf(dataItem.id);
        if (row.hasClass("k-state-selected")) {
            console.log("Deselecting");
            //we are removing a selection and we will need to remove it from the array also
            if (arrayPosition != -1) {
                selectedMobileCarriers.splice(arrayPosition, 1);
            }
        } else {
            //a new selection so we need to add this id into the array
            if (arrayPosition == -1) {
                selectedMobileCarriers.push(dataItem.ProductID);
            }
        }
        //updating the hidden field with the last value of the array
        document.getElementById('mobilecarrier').value = selectedMobileCarriers;
    };

    function onClickAll(e) {
        e = window.event;
        var checked = $(e.target).context.checked; //detecting whether we have checked all or not
        // Get reference to Grid object
        var grid = $("#mobilecarrier_view").data("kendoGrid");
        grid.tbody.find("tr").each(function () { //looping each visible row
            var $this = $(this);
            var row = $this.closest("tr");
            var dataItem = grid.dataItem(row);
            var arrayPosition = selectedMobileCarriers.indexOf(dataItem.ProductID);
            if (arrayPosition != -1) {
                //the ID exists in the array
                if (checked === false) {
                    //the user has selected to remove all selections, we proceed to remove this id from the array
                    selectedMobileCarriers.splice(arrayPosition, 1);
                }
            } else {
                //the ID does no exist in the array, this is the first time it's being selected
                if (checked === true) {
                    //the user has select to add all selections, we proceed to add this id into the array
                    selectedMobileCarriers.push(dataItem.ProductID);
                }
            }
        });
        //updating the hidden field with the last value of the array
        document.getElementById('mobilecarrier').value = selectedMobileCarriers;
    };
    $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
        checkboxClass: 'icheckbox_minimal-red',
        radioClass: 'iradio_minimal-red'
    });
    $(function () {
        if ($('#blacklisting:checked').val() == 0) {
            $('#blacklistingNumber').hide();
            // $('#blacklistingNumber').addClass('disabledDiv');
            $('#blacklisting_value').val('');
        } else {
            $('#blacklistingNumber').show();
            // $('#blacklistingNumber').removeClass('disabledDiv');
        }
        $('input[name="startend"]').daterangepicker({
            "autoUpdateInput": false,
            "locale": {
                "format": "YYYY/MM/DD",
                "cancelLabel": 'Clear'
            },
            //"minDate": "<?=date('Y/m/d');?>",
            //startDate: "2019/04/01",
            //endDate: "2019/04/10"
        });
        $('input[name="startend"]').on('apply.daterangepicker', function (ev, picker) {
            $(this).val(picker.startDate.format('YYYY/MM/DD') + ' - ' + picker.endDate.format('YYYY/MM/DD'));
        });
        $('input[name="startend"]').on('cancel.daterangepicker', function (ev, picker) {
            $(this).val('');
        });
    });
    $('#devicetype').change(function () { // when one changes
        $("#devicebrand").prop("disabled", false);
        $("#dball").attr("disabled", false);
        $("#dbselected").attr("disabled", false);
    })
    //prefilling array containging all current selected carriers
    var selectedMobileCarriers = [<?php echo str_replace(";", ",", $campaign['mobilecarrier'])?>];
    $(document).ready(function () {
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
            dataBound: function (e) {
                var grid = this;
                var rows = grid.items();
                $(rows).each(function (e) {
                    var row = this;
                    var dataItem = grid.dataItem(row);
                    if (selectedMobileCarriers.indexOf(dataItem.id) != -1) {
                        grid.select(row);
                    }
                });
            },
            scrollable: false,
            persistSelection: true,
            sortable: true,
            change: onChange,
            columns: [
                {selectable: true, width: "50px"},
                {field: "Country", title: "Country"},
                {field: "Carrier"}]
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
        var grid = $("#mobilecarrier_view").data("kendoGrid");
        grid.thead.on("click", ".k-checkbox", onClickAll);
        grid.tbody.on("click", ".k-checkbox", onClick);
        document.getElementById('mobilecarrier').value = '<?php echo $campaign['mobilecarrier'];?>';
    });
</script>
<script type="text/javascript">
    $(document).ready(function () {
        var as = $("input[name='dv']:checked").val();
        if (as == 4) {
            $('#browser').find("option[value=4]").addClass('mobile__os');
            $('#browser').find("option[value=1]").addClass('mobile__os');
            $('.mobile__brands__row').addClass('disabledDiv');
            $('.mobile__carrier_row').addClass('disabledDiv');
            $('.mobile__connection_row').removeClass('disabledDiv');
            $('.mobile__operating_stytaas_row').removeClass('disabledDiv');
            $('.mobile__os').removeClass('disabledDiv');
            var asdad = $('#country').val();
            var sad = 0
            if (asdad) {
                sad = Object.keys(asdad).length;
            }
            if (sad > 1) {
                $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-mobile/");
            } else {
                $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-mobile/?changeBid=volumes-and-bids-mobile&country=" + asdad);
            }
            // $('.mobile_doain_targeting_visible').addClass('disabledDiv');
            $('.pc__os').addClass('disabledDiv');
        } else {
            $('#browser').find("option[value=4]").addClass('pc__os');
            $('#browser').find("option[value=1]").addClass('pc__os');
            $('.mobile__brands__row').addClass('disabledDiv');
            $('.mobile__carrier_row').addClass('disabledDiv');
            $('.mobile__connection_row').addClass('disabledDiv');
            $('.mobile__operating_stytaas_row').removeClass('disabledDiv');
            $('.mobile__os').addClass('disabledDiv');
            $('.pc__os').removeClass('disabledDiv');
            // $('.mobile_doain_targeting_visible').removeClass('disabledDiv');
            var asdad = $('#country').val();
            var sad = 0
            if (asdad) {
                sad = Object.keys(asdad).length;
            }
            if (sad > 1) {
                $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-desktop/");
            } else {
                $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-desktop/?changeBid=volumes-and-bids-desktop&country=" + asdad);
            }
        }
        $('.device_type_selection').on('change', function () {
            Fnon.Ask.Success('<b>You are trying to change the Device type ?</b> <br>If you processed It will remove the current data of OS and Browsers</br>  ', 'Yeesshh', 'Yes', 'No', (result) => {
                // console.log('result is: ',result);
                if (result == true) {
                    if (this.value == 4) {
                        $('#browser').find("option[value=4]").removeClass("disabledDiv");
                        $('#browser').find("option[value=1]").removeClass("disabledDiv");
                        if ($(this).is(':checked')) {
                            $('#opsys').each(function () {
                                $(this).select2("val", "");
                            });
                            if ($(this).is(':checked')) {
                                $('.mobile__os').prop('disabled', false);
                                $("#opsys").find('.mobile__os').each(function () {
                                    $('.pc__os').prop('disabled', true);
                                    $(".pc__os").trigger("change");
                                });
                                $('#brall').trigger('click');
                            }
                            $('#browser').each(function () {
                                $(this).select2("val", "");
                            });
                            $('#osselected').trigger('click');
                            $('#brselected').trigger('click');
                            $('#osselected').prop('checked', false); // Unchecks it
                            $("#oss").css("display", "none");
                            $('#brselected').prop('checked', false); // Unchecks it
                            $("#brs").css("display", "none");
                            $('.mobile__os').prop('disabled', false);
                        }
                        // aDD AND Remove Classes
                        $('.mobile__brands__row').addClass('disabledDiv');
                        $('.mobile__carrier_row').addClass('disabledDiv');
                        $('.mobile__connection_row').removeClass('disabledDiv');
                        // $('.mobile_doain_targeting_visible').addClass('disabledDiv');
                        $('.mobile__os').removeClass('disabledDiv');
                        var asdad = $('#country').val();
                        var sad = 0
                        if (asdad) {
                            sad = Object.keys(asdad).length;
                        }
                        if (sad > 1) {
                            $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-mobile/");
                        } else {
                            $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-mobile/?changeBid=volumes-and-bids-mobile&country=" + asdad);
                        }
                        $('.pc__os').addClass('disabledDiv');
                    } else {
                        $('#browser').find("option[value=4]").removeClass("disabledDiv");
                        $('#browser').find("option[value=1]").removeClass("disabledDiv");
                        if ($(this).is(':checked')) {
                            $('#opsys').each(function () {
                                $(this).select2("val", "");
                                // console.log($(this).val());
                            });
                            if ($(this).is(':checked')) {
                                $('.pc__os').prop('disabled', false);
                                $("#opsys").find('.pc__os').each(function () {
                                    // $(".pc__os").each(function() {
                                    $('.mobile__os').prop('disabled', true);
                                    $(".mobile__os").trigger("change");
                                });
                            }
                            $('#browser').each(function () {
                                $(this).select2("val", "");
                            });
                            $('#osselected').trigger('click');
                            $('#brselected').trigger('click');
                            $('.pc__os').prop('disabled', false);
                            $('#osselected').prop('checked', false); // Unchecks it
                            $("#oss").css("display", "none");
                            $('#brselected').prop('checked', false); // Unchecks it
                            $("#brs").css("display", "none");
                        }
                        $('.mobile__brands__row').addClass('disabledDiv');
                        $('.mobile__carrier_row').addClass('disabledDiv');
                        $('.mobile__connection_row').addClass('disabledDiv');
                        // $('.mobile_doain_targeting_visible ').removeClass('disabledDiv');
                        $('.mobile__operating_stytaas_row').removeClass('disabledDiv');
                        $('.mobile__os').addClass('disabledDiv');
                        $('.pc__os').removeClass('disabledDiv');
                        var asdad = $('#country').val();
                        var sad = 0
                        if (asdad) {
                            sad = Object.keys(asdad).length;
                        }
                        if (sad > 1) {
                            $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-desktop/");
                        } else {
                            $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-desktop/?changeBid=volumes-and-bids-desktop&country=" + asdad);
                        }
                    }
                    // Dispatch to know that device type changed
                    window.dispatchEvent(new Event('yeesshhCampaignDeviceChanged'));
                } else {
                    ($("input[name='dv']:checked").val() == 4) ? jQuery("input[value='2']").prop("checked", true) : jQuery("input[value='4']").prop("checked", true);
                }
            });
        });
    })
</script>
<script type="text/javascript">
    $('.publisher_remove_all_selected').change(function () {
        if (this.value == 'selected') {
            $("#publishers").select2("val", "");
        } else if (this.value == 'selectedexec') {
            $("#publishers").select2("val", "");
        }
    });
</script>
<script type="text/javascript">
    $('#country').on('change', function () {
        var asdad = $(this).val();
        var sad = 0
        if (asdad) {
            sad = Object.keys(asdad).length;
        }
        var as = $("input[name='dv']:checked").val();
        if (as == 4) {
            if (sad > 1) {
                $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-mobile/");
            } else {
                $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-mobile/?changeBid=volumes-and-bids-mobile&country=" + asdad);
            }
        } else {
            if (sad > 1) {
                $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-desktop/");
            } else {
                $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-desktop/?changeBid=volumes-and-bids-desktop&country=" + asdad);
            }
        }
    });
</script>
<script>
    var devicetyp = '<?php echo ($devicetypearr == 2) ? $devicetypearr : ''; ?>';
    $(document).ready(function () {
        if (devicetyp) {
            $('#dvall').trigger('click');
            $('.pc__os').prop('disabled', false);
            // $(".pc__os").each(function() {
            $("#opsys").find('.mobile__os').each(function () {
                $('.mobile__os').prop('disabled', true);
                $(".mobile__os").trigger("change");
            });
        } else {
            $('#dvselected').trigger('click');
            $('.mobile__os').prop('disabled', false);
            $("#opsys").find('.pc__os').each(function () {
                // $(".mobile__os").each(function() {
                $('.pc__os').prop('disabled', true);
                $(".pc__os").trigger("change");
            });
        }
    });
    $('.select2-results').on('click', function (e) {
        if ($('.select2-disabled').hasClass('disabledDiv') == true) {
            if (!$(".select2-disabledOutterDiv").length) {
                $('.select2-disabled').wrap("<div class='select2-disabledOutterDiv' style='display: block;position:relative'></div>");
            }
            $('.select2-disabled').after('<div class="select2-disabledDiv" style="position:absolute; top:0; left:0; width: 100%; height:100%; ;"></div></div>');
            var t = true;
            if (t == true) {
                Fnon.Hint.Danger('Option you selected is not avalable for this device');
                $('.select2-disabled').unwrap("<div class='select2-disabledOutterDiv' style='display: block;position:relative'></div>");
                $('.select2-disabledDiv').remove();
            }
            // $('.select2-disabledDiv').click(function(e) {
            //     Fnon.Hint.Danger('Sorry Please select another option','Failed to select');
            //     $('.select2-disabled').unwrap("<div class='select2-disabledOutterDiv' style='display: block;position:relative'></div>");
            //     $('.select2-disabledDiv').remove();
            // });
        }
    });
    $('.select2-input').on("keydown", function (e) {
        if (e.keyCode == 13) {
            if ($('.select2-disabled').hasClass('disabledDiv') == true) {
                if (!$(".select2-disabledOutterDiv").length) {
                    $('.select2-disabled').wrap("<div class='select2-disabledOutterDiv' style='display: block;position:relative'></div>");
                }
                $('.select2-disabled').after('<div class="select2-disabledDiv" style="position:absolute; top:0; left:0; width: 100%; height:100%; ;"></div></div>');
                var t = true;
                console.log(t);
                if (t == true) {
                    Fnon.Hint.Danger('Option you selected is not avalable for this device');
                    $('.select2-disabled').unwrap("<div class='select2-disabledOutterDiv' style='display: block;position:relative'></div>");
                    $('.select2-disabledDiv').remove();
                    $('.select2-input').val('');
                }
            }
        }
    });
</script>
<script src="../js/account_advertiser_edit_campaign.js"></script>
</body>
</html>
<?php
function getCountArray()
{
    $counArray = [];
    $query = mysql_query("SELECT * FROM `new_countries`;");
    while ($row = mysql_fetch_assoc($query)) {
        $counArray[] = $row['code'];
    }
    return $counArray;
}
