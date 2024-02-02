<?php

//     $os = array("79.152.128.53", "51.178.249.191","124.253.182.51","49.156.106.103","124.253.103.51","124.253.66.235");

// if(!in_array($_SERVER['REMOTE_ADDR'], $os)){
//     die('Please note our scheduled Network Maintenance window January 18 to 19th during which periodic downtime could be experienced.');
// }

// die('Please note our scheduled Network Maintenance window January 18 to 19th during which periodic downtime could be experienced.');
require_once 'config.php';
require_once 'function.php';
require_once '_admz/helper.php';

header('Access-Control-Allow-Origin: *');


if (!(isset($_COOKIE['Plogged']))) {

    header('location: logout.php');

    die();

}

if ($_COOKIE['Plogged'] == '') {

    header('location: logout.php');
    die();

}

if (empty($_COOKIE['PuTlogged'])) {
    $user = base64_decode($_COOKIE['Plogged']);
} else {
    $user = base64_decode($_COOKIE['PuTlogged']);
}


$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));

$isMyDSP = $q["myDSP"];
$isCouponCategory = $q['couponCategory'];
//Get the advertiser_id that will be used in $ Funds link in the common_munue
$platform_advertiser_id = NULL;
$getAdvertiserId =  mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = " . $q["id"] . " LIMIT 1");

if (mysql_num_rows($getAdvertiserId) > 0) {
 
    $getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
    $platform_advertiser_id = $getPlatform_id['platform_user_id'];
}

//


$isVIP = 0;

if($isMyDSP == 1 && $isCouponCategory == 1) {
    $isVIP = 1;
    $platformType = 'myDsp';
 }

if ($_SERVER['REMOTE_ADDR'] == '51.178.249.191') {
    // print_r($_GET);exit;
}

if (isset($_SERVER["HTTP_REFERER"])) {
    $utm_medium = "Referral";
    //$utm_source = $_SERVER["HTTP_REFERER"];
    $utm_source = parse_url($_SERVER["HTTP_REFERER"], PHP_URL_HOST);
}

$page_title = 'Create Campaign';
$page_description = 'Create campaign wizard';


if ($_REQUEST['r'] != '') {

    $r = $_REQUEST['r'];
    $rtime = time() + 86400;
    setcookie("ref", $r, $rtime, "/", ".popundertotal.com");
}

$uri = $_SERVER['REQUEST_URI'];
$uri = explode("/", $uri);
$uri = $uri[2] == '' ? $uri[1] : $uri[2];
$uri = explode("?", $uri);
$uri = $uri[0];
$uri = str_replace(".php", "", $uri);

//token to fetch api data
$eurrekaToken = creatTokenEurreekka();
$yeesshhToken = creatToken();

?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><? if ($page_title == '') {
            echo 'Premium Pop-Under Ad Network';
        } else {
            echo $page_title;
        } ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <? if ($page_description != '') { ?>
        <meta itemprop="description" content="<?= $page_description; ?>">
    <? } ?>

    <link rel="icon" type="image/png" href="images/favicon.png">

    <link href="plugins/select2/select2.css" rel="stylesheet"/>
    <link href="css/select2.css" rel="stylesheet"/>
    <link href="plugins/select2/select2-bootstrap.css" rel="stylesheet"/>
    <!-- AdminLTE css -->
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" type="text/css" href="./wizard-v2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="./wizard-v2/fonts/stylesheet.css">
    <!-- <link rel="stylesheet" type="text/css" href="./wizard-v2/webfonts/stylesheet.css"> -->
    <link rel="stylesheet" type="text/css" href="./wizard-v2/web-fonts/stylesheet.css">
    <link rel="stylesheet" type="text/css" href="./wizard-v2/css/custom_style-test-10102022.css">

    <link rel="stylesheet" type="text/css" href="/wizard-v2/additional_pages/css/style-test-10102022.css">

    <!-- <link href="http://fonts.cdnfonts.com/css/helvetica-2" rel="stylesheet"> -->


    <!-- <link rel="stylesheet" type="text/css" href="./css/ionicons.min.css"> -->
    <link rel="stylesheet" type="text/css" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" type="text/css"
          href="https://raw.githubusercontent.com/forsigner/magic-check/master/css/magic-check.css">

    <!-- Secelect CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">

    <!-- sweet alert -->
    <link rel="stylesheet" href="fnon.min.css">

    <!-- Jquery -->
    <script type="text/javascript" src="wizard-v2/js/jquery.min.js"></script>
    <script type="text/javascript" src="wizard-v2/js/popper.min.js"></script>
    <script type="text/javascript" src="wizard-v2/js/custom.js"></script>
    <script type="text/javascript" src="wizard-v2/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function () {

            var allcookies = document.cookie;
            // Get all the cookies pairs in an array
            cookiearray = allcookies.split(';');

            // Now take key value pair out of this array
            for (var i = 0; i < cookiearray.length; i++) {
                name = cookiearray[i].split('=')[0];
                value = cookiearray[i].split('=')[1];
                if (name.trim() == 'hubspotutk') {

                    $('#hubspotutk').val(value);
                }
            }
        });

        window.dataLayer = window.dataLayer || [];


    </script>

    <!-- Event snippet for Sign up - Completed conversion page
    In your html page, add the snippet and call gtag_report_conversion when someone clicks on the chosen link or button. -->
    <script>
        function gtag_report_conversion(url) {
            console.log("inside grc");
            var callback = function () {

                if (typeof (url) != 'undefined') {
                    window.location = url;
                }
            };
            gtag('event', 'conversion', {
                'send_to': 'AW-471447742/OeRHCKe0s-sBEL7x5uAB',
                'transaction_id': '',
                'event_callback': callback
            });

            return false;
        }


        (function (m, e, t, r, i, k, a) {
            m[i] = m[i] || function () {
                (m[i].a = m[i].a || []).push(arguments)
            };
            m[i].l = 1 * new Date();
            k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(k, a)
        })
        (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

        ym(89472561, "init", {
            clickmap: true,
            trackLinks: true,
            accurateTrackBounce: true
        });
        ym(89472561, 'reachGoal', 'signupconfirmed');


    </script>

    <noscript>
        <div><img src="https://mc.yandex.ru/watch/89472561" style="position:absolute; left:-9999px;" alt=""/></div>
    </noscript>
    <!-- /Yandex.Metrika counter -->


    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <style type="text/css">
        .accordion .card-header a {
            position: relative;
            cursor: pointer;
        }

        .accordion .card .card-header a > svg {
            -webkit-transform: translateY(-50%);
            -ms-transform: translateY(-50%);
            transform: translateY(-50%);
            -webkit-transition: all ease 0.3s;
            -ms-transition: all ease 0.3s;
            transition: all ease 0.3s;
            position: absolute;
            top: 50%;
            right: 0;
        }

        .accordion .card .card-header[aria-expanded="true"] a > svg {
            transform: rotate(180deg) translateY(6px);
            transform-origin: center center;
        }

        .campaign_form .select2-container-multi .select2-choices {
            padding: 0;
        }

        .conversion a.yellow_btn:focus {
            color: #333;
        }

        .campaign_form .select2-container-multi a.select2-search-choice-close::before {
            top: -3px;
            left: -1px;
        }

        .campaignwizard_category_note {
            font-size: 13px;
            color: #000;
            font-family: 'Helvetica';
            font-weight: 900;
        }
        #domains{
            height: 50px;
            line-height: 52px !important
        }
        .campaign_form .option_sec h5{
            justify-content: flex-start;
        }
        /*Hide disabled OS options*/
        .pc__os.select2-result-unselectable, .mobile__os.select2-result-unselectable {
            display: none;
        }
    </style>

</head>
<body>

<input type="hidden" name="isMyDSP" value="<?php echo $isMyDSP ?>" id="isMyDSPField">

<div class="container mainwizardpage">
    <div id="logo">
        <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="https://www.w3.org/2000/svg">
            <rect width="50" height="50" fill="white"/>
            <path d="M25.0003 28.0832C26.7032 28.0832 28.0837 26.7027 28.0837 24.9998C28.0837 23.297 26.7032 21.9165 25.0003 21.9165C23.2974 21.9165 21.917 23.297 21.917 24.9998C21.917 26.7027 23.2974 28.0832 25.0003 28.0832Z"
                  fill="#4AC4D3" stroke="#4AC4D3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M25.0003 13.5002C26.7032 13.5002 28.0837 12.1197 28.0837 10.4168C28.0837 8.71395 26.7032 7.3335 25.0003 7.3335C23.2974 7.3335 21.917 8.71395 21.917 10.4168C21.917 12.1197 23.2974 13.5002 25.0003 13.5002Z"
                  fill="#4AC4D3" stroke="#4AC4D3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M25.0003 42.6667C26.7032 42.6667 28.0837 41.2862 28.0837 39.5833C28.0837 37.8805 26.7032 36.5 25.0003 36.5C23.2974 36.5 21.917 37.8805 21.917 39.5833C21.917 41.2862 23.2974 42.6667 25.0003 42.6667Z"
                  fill="#4AC4D3" stroke="#4AC4D3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <!-- <span class="big-logo"><i class="ionicons ion-ios-more"></i></span> -->
        <!-- <span class="small-logo"><i class="ionicons ion-ios-more"></i></span> -->
    </div><!--logo-->

    <div class="loader" style="display: none;"><p id="messageRedirect" style="text-align: center; color: #000;"></p>
    </div>
    <? require_once 'common_menu.php'; ?>
    <div id="main-content">
        <div id="header">
            <div class="header-right float-right">
                <ul class="ruser_menu inline-block p-0 m-0">
                    <li>
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="https://www.w3.org/2000/svg">
                            <path d="M30 13.3335C30 10.6813 28.9464 8.13779 27.0711 6.26243C25.1957 4.38706 22.6522 3.3335 20 3.3335C17.3478 3.3335 14.8043 4.38706 12.9289 6.26243C11.0536 8.13779 10 10.6813 10 13.3335C10 25.0002 5 28.3335 5 28.3335H35C35 28.3335 30 25.0002 30 13.3335Z"
                                  stroke="#4AC4D3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M22.8829 35C22.5899 35.5051 22.1693 35.9244 21.6633 36.2159C21.1572 36.5073 20.5835 36.6608 19.9995 36.6608C19.4156 36.6608 18.8419 36.5073 18.3358 36.2159C17.8298 35.9244 17.4092 35.5051 17.1162 35"
                                  stroke="#4AC4D3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </li>
                    <li>
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="https://www.w3.org/2000/svg">
                            <path d="M33.3337 35V31.6667C33.3337 29.8986 32.6313 28.2029 31.381 26.9526C30.1308 25.7024 28.4351 25 26.667 25H13.3337C11.5655 25 9.86986 25.7024 8.61961 26.9526C7.36937 28.2029 6.66699 29.8986 6.66699 31.6667V35"
                                  stroke="#4AC4D3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M19.9997 18.3333C23.6816 18.3333 26.6663 15.3486 26.6663 11.6667C26.6663 7.98477 23.6816 5 19.9997 5C16.3178 5 13.333 7.98477 13.333 11.6667C13.333 15.3486 16.3178 18.3333 19.9997 18.3333Z"
                                  stroke="#4AC4D3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </li>
                </ul>
            </div>
        </div>

        <div id="page-container">
            <div class="page_content">
                <div class="page_head text-center">
                    <div class="wizardpgehdr">
                        <div class="emptydiv">

                        </div>
                        <div class="wizard_top_update">
                            <div class="back_button" data-toggle="tooltip" data-toggle="tooltip" data-placement="top"
                                 title="Back to Wizard Page" style="display:none">
                                <img src="./wizard-v2/images/arrow-left.png" style="text-align: left;"
                                     class="back_to_wizard">
                            </div>
                            <div class="logo">
                                <img src="./wizard-v2/images/Yeesshh-alto.png">
                            </div>
                        </div>
                    </div>

                    <div class="page_title">
                        <?php
                        if (!empty($_GET['id'])) {
                            ?>
                            <h1 class="full_campaing_list">Let's clone your campaign</h1>
                        <?php } else { ?>
                            <h1 class="full_campaing_list">Let's create your campaign</h1>
                        <?php } ?>
                        <h1 class="success_section" style="display: none;">HURRAY, your campaign was created sucessfully
                            !</h1>
                    </div>
                </div><!--page_head-->


                <!-- referal data fetch using ajax -->
                <div class="row referal_data" style="display:none;">
                </div>
                <div class="row leave_a_ticket" style="display:none;">
                </div>
                <div class="row tracking" style="display:none;">
                </div>
                <div class="row profile" style="display:none;">
                </div>

                <!-- referal data fetch using ajax -->


                <div class="row full_campaing_list" id="full_campaing_list">
                    <div class="col-md-7">
                        <div id="accordion" class="accordion">
                            <div class="card mb-0">
                                <!--CampaignOne Start-->
                                <div class="campaign_step_one">
                                    <div class="card-header collapsed" data-toggle="collapse" href="#CampaignOne"
                                         aria-expanded="true">
                                        <a class="card-title">
                                            <h5>Campaign settings</h5>
                                            <svg width="27" height="15" viewBox="0 0 27 15" fill="none"
                                                 xmlns="https://www.w3.org/2000/svg">
                                                <path d="M25.0527 0.511251C24.446 -0.0776151 23.4812 -0.0776151 22.8745 0.511251L14.5796 8.56303C13.9729 9.15189 13.0081 9.15189 12.4014 8.56303L4.10651 0.511251C3.49986 -0.0776148 2.535 -0.077616 1.92835 0.51125L1.35564 1.06717C0.722925 1.68134 0.722925 2.69693 1.35564 3.3111L12.4014 14.0331C13.0081 14.622 13.9729 14.622 14.5796 14.0331L25.6254 3.3111C26.2581 2.69693 26.2581 1.68134 25.6254 1.06717L25.0527 0.511251Z"
                                                      fill="black"/>
                                            </svg>
                                        </a>
                                    </div>

                                    <div id="CampaignOne" class="card-body collapse show" data-parent="#accordion">
                                        <div class="card-body">
                                            <div class="campaign_form">

                                                <?php
                                                global $eurekacampaign_name;

                                                if ($_GET['platform'] == 'myDsp') {

                                                    // fetch mydsp data FROM campaigns table

                                                    if (!empty($_GET['id']) && isset($_GET['id'])) {
                                                        $id = $_GET['id'];
                                                        $query1 = mysql_query("SELECT * FROM `campaigns` where `id`= '$id'");
                                                        $row1 = mysql_fetch_assoc($query1);
                                                        $explodeurl = preg_split("/[?,&]/", $row1['url']);
                                                    }

                                                    // get campaign name
                                                    $campaing_name = ($row1['title'] != null) ? $row1['title'] . ' - CLONE' : '';


                                                    $dailybudget = $row1['daily_budget_limit'];
                                                    $totalbudget = $row1['budget'];

                                                } else if ($_GET['platform'] == 'eureka') {

                                                    // fetch mydsp data FROM campaigns table

                                                    if (!empty($_GET['id']) && isset($_GET['id'])) {
                                                        $id = $_GET['id'];

                                                        $eurekadata = httpGet("https://login.eureekkaa.com/admin/api/Campaign/$id?token=$eurrekaToken&filters=is_active:1&version=3");


                                                        foreach ($eurekadata->response->rows as $key => $value) {

                                                            $eurekacampaign_name = $value->name;
                                                        }
                                                    }

                                                    // get campaign name
                                                    $campaing_name = $eurekacampaign_name . ' - CLONE';
                                                } else if ($_GET['platform'] == 'dsp') {

                                                    if (!empty($_GET['id']) && isset($_GET['id'])) {

                                                        $id = $_GET['id'];

                                                        $dspdata = httpGet("https://login.yeesshh.com/admin/api/Campaign/$id?token=$yeesshhToken&version=3");

                                                        foreach ($dspdata->response->rows as $key => $value) {
                                                            $dspcampaign_name = $value->name;
                                                            $platform_advertiser_id = $value->advertiser_id;
                                                            $remotefeed_id = $value->remotefeed_id;
                                                            $campaignid = $value->id;
                                                            $dailybudget = $value->budget_daily;
                                                            $totalbudget = $value->budget_total;
                                                        }

                                                        $campaing_name = $dspcampaign_name . ' - CLONE';


                                                        $offerads = httpGet("https://login.yeesshh.com/admin/api/OfferNew/?token=$yeesshhToken&filters=campaign:$campaignid");


                                                        foreach ($offerads->response as $key => $value) {

                                                            $device_types = $value->device_types;
                                                            $bid = $value->bid;
                                                            $platform_advertiser_id = $value->advertiser_id;
                                                            $remotefeed_id = $value->remotefeed_id;
                                                            $offers_feed_id = $value->offers_feed_id;
                                                            $location = $value->location;
                                                            $location_key = $value->Location->key;
                                                            $campaignid = $value->id;
                                                            foreach ($value->Ad->value as $key => $value11) {
                                                                $url = $value11->dest_url;
                                                            }
                                                            foreach ($value->Location->value as $key => $Locationvalue) {
                                                                $location[] = strtoupper($Locationvalue->id);
                                                            }
                                                        }

                                                        $device_typeq = $device_types[0];
                                                        foreach ($location as $browserafter) {
                                                            $browserpost .= $browserafter . ";";
                                                        }

                                                        $browserarr = substr($browserpost, 0, -1);
                                                        $browserarr = explode(";", $browserarr);
                                                        $row1['country'] = $browserpost;
                                                        $row1['url'] = $url;
                                                        $row1['devices'] = ($device_typeq == 'DESKTOP') ? '2' : '4';
                                                        $explodeurl = preg_split("/[?,&]/", $row1['url']);
                                                        $row1['cpm'] = $bid * 1000;

                                                        $offer_id = $offers_feed_id;
                                                        $bollen = true;

                                                        $offerLocation = httpGet("https://login.yeesshh.com/admin/api/OfferNew/Location/$location_key?token=$yeesshhToken&range=0-500");

                                                        foreach ($offerLocation->response as $key => $value) {

                                                            foreach ($value as $l) {

                                                                $location1[] = $l->name;
                                                                $location_code[] = strtoupper($l->id);
                                                            }
                                                        }

                                                        $array1 = $location_code;

                                                        // fetch countries from database
                                                        $fetch_country = mysql_query("SELECT * FROM `new_countries`");

                                                        while ($row2 = mysql_fetch_assoc($fetch_country)) {
                                                            $country_code[] = $row2['code'];
                                                        }
                                                        $array2 = $country_code;
                                                        $diff_country = implode(';', array_diff($array2, $array1));
                                                    }
                                                }
                                                ?>

                                                <div class="input_filed">
                                                    <label>What is your campaign name?</label>
                                                    <input type="text" name="description" id="campaign_name"
                                                           placeholder="Ex.Betting WW"
                                                           value="<?php echo ($campaing_name != null) ? $campaing_name : ''; ?>"
                                                           required>
                                                    <p class="error c_name_erro"></p>
                                                </div>
                                                <div class="option_sec pushorpopwrapper" style="opacity: 0; height: 0;">
                                                    <h5>Choose add format</h5>
                                                    <div class="d-flex align-items-center">
                                                        <div class="option_item">
                                                            <label class="opt_selt">Push (Classic)
                                                                <input id=coall type="radio" name="pushOrPop"
                                                                       class="coselected eurekacheck"
                                                                       value="push" <?php echo ($_GET['platform'] == 'eureka') ? 'checked' : ''; ?>
                                                                       required>
                                                                <span class="checkmark"></span>
                                                            </label>
                                                        </div>
                                                        <div class="option_item">
                                                            <label class="opt_selt">Pop
                                                                <input id=coselected type="radio"
                                                                       class="coselected mydspcheck" name="pushOrPop"
                                                                       value="pop"
                                                                       checked <?php echo ($_GET['platform'] == 'myDsp') ? 'checked' : ''; ?> <?php echo ($_GET['platform'] == 'dsp') ? 'checked' : ''; ?>
                                                                       required>
                                                                <span class="checkmark"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <p class="error c_pushorpop_erro"></p>
                                                </div><!--option_filed-->
                                                <?php if ($isMyDSP == 1): ?>  <!--~AutoApprover V2 Disable-->
                                                    <div class="option_sec">
                                                        <h5>Choose status of campaign after approval</h5>
                                                        <div class="d-flex align-items-center">
                                                            <div class="option_item">
                                                                <label class="opt_selt">Active
                                                                    <input id="status_after_approval_true" <?= ($row1['status_after_approval'] == 1 || $row1['status_after_approval'] == "1") ? 'checked' : ''; ?>
                                                                           type="radio" name="status_after_approval"
                                                                           class="coselected dis" value="1" required>
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </div>
                                                            <div class="option_item">
                                                                <label class="opt_selt">Paused
                                                                    <input id="status_after_approval_false"
                                                                           type="radio" <?=  ($row1['status_after_approval'] == 0 || $row1['status_after_approval'] == "0") ? 'checked' : ''; ?>
                                                                           class="coselected dis"
                                                                           name="status_after_approval" value="0" checked
                                                                           required>
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                    </div><!--option_filed-->
                                                <?php endif; ?> <!--~AutoApprover V2 Disable-->
                                                <div class="option_sec disable mobileordesktopwrapper">
                                                    <h5>Choose device</h5>
                                                    <div class="d-flex align-items-center">
                                                        <div class="option_item">
                                                            <label class="opt_selt">Mobile
                                                                <!-- <input id=traffic_from_m type="radio" name="traffic_from" class="coselected dis" value="mobile" required> -->
                                                                <input id="traffic_from_m" <?= ($row1['devices'] == 4 || $row1['devices'] == "4") ? 'checked' : ''; ?>
                                                                       type="radio" name="traffic_from"
                                                                       class="coselected dis" value="mobile" required>
                                                                <span class="checkmark"></span>
                                                            </label>
                                                        </div>
                                                        <div class="option_item">
                                                            <label class="opt_selt">Desktop
                                                                <input id="traffic_from_d"
                                                                       type="radio" <?= ($row1['devices'] == 2 || $row1['devices'] == "2") ? 'checked' : ''; ?>
                                                                       class="coselected dis" name="traffic_from"
                                                                       value="desktop" required>
                                                                <span class="checkmark"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <p class="error c_devices_erro"></p>
                                                </div><!--option_filed-->


                                                <div class="option_sec disable trafficwrapper">

                                                 <?php if($isVIP != 1): ?>
                                                     <h5>Type of traffic</h5>
                                                     <div class="d-flex align-items-center">
                                                         <div class="option_item" id="mainstream_traffic_wrapper">
                                                             <label class="opt_selt">Mainstream
                                                                 <input type="radio" id="mainstream_traffic"
                                                                        name="traffic" value="Mainstream" required/>
                                                                 <span class="checkmark"></span>
                                                             </label>
                                                         </div>
                                                         <!--  this class for checkbox if required in future ( checkvalue ) -->
                                                         <div class="option_item" id="adult_main_wrapper_as">
                                                             <label class="opt_selt">Adult
                                                                 <input type="radio" id="adult_traffice" name="traffic"
                                                                        value="Adult" required/>
                                                                 <span class="checkmark"></span>
                                                             </label>
                                                         </div>
                                                     </div>
                                                     <p class="error c_traffic_erro"></p>
                                                 <?php endif ?>



                                                    <!-- VIP Coupon Access Fields -->
                                                    <?php  if ($isCouponCategory == 1 && $isMyDSP == 1): ?>


                                                        <h5 class="mb-2">Select the brand you would like to target
                                                         <span  class="js-btn-tooltip ml-2" data-toggle="tooltip"
                                                          data-placement="top" data-custom-class="tooltip-primary"
                                                          title="If you have multiple domians seprate them by a new line eg: example.com example2.com">
                                                            <svg style="float:left" width="22" height="22" class="question_tooltip"
                                                                 viewBox="0 0 18 18" fill="none"
                                                                 xmlns="https://www.w3.org/2000/svg">
                                                                <path d="M18 9C18 13.9706 13.9706 18 9 18C4.02944 18 0 13.9706 0 9C0 4.02944 4.02944 0 9 0C13.9706 0 18 4.02944 18 9Z"
                                                                      fill="#4AC4D3"/>
                                                                <path d="M8.15976 11.4473H9.92308V13H8.15976V11.4473ZM6 7.57891C6.04734 6.55809 6.43984 5.83456 7.17752 5.40833C7.643 5.13611 8.21499 5 8.89349 5C9.78501 5 10.5247 5.19342 11.1124 5.58026C11.7041 5.96709 12 6.54018 12 7.29953C12 7.76517 11.8718 8.15738 11.6154 8.47616C11.4655 8.66958 11.1775 8.91672 10.7515 9.2176L10.3314 9.5131C10.1026 9.67428 9.95069 9.86232 9.87574 10.0772C9.8284 10.2133 9.80276 10.4247 9.79882 10.7112H8.20118C8.22485 10.1059 8.28797 9.68861 8.39053 9.45937C8.4931 9.22655 8.7574 8.9597 9.18343 8.65883L9.61539 8.35259C9.7574 8.25588 9.87179 8.15021 9.95858 8.03559C10.1164 7.83859 10.1953 7.62189 10.1953 7.38549C10.1953 7.11328 10.1065 6.86613 9.92899 6.64406C9.75542 6.4184 9.4359 6.30557 8.97041 6.30557C8.51282 6.30557 8.18738 6.44347 7.99408 6.71927C7.80473 6.99507 7.71006 7.28162 7.71006 7.57891H6Z"
                                                                      fill="white"/>
                                                            </svg>
                                                         </span>
                                                        </h5>
                                                        <div class="input_filed">
                                                            <textarea  name="domain" id="domains"placeholder="example: nike.com" rows="5" ></textarea>
                                                            <p class="error c_domains_error"></p>
                                                        </div>


                                                        <!-- Operating System --->
                                                        <h5>Operating Systems</h5>

                                                        <div class="d-flex align-items-center">
                                                            <div class="option_item">
                                                                <label class="opt_selt">All OS
                                                                    <!-- <input id=traffic_from_m type="radio" name="traffic_from" class="coselected dis" value="mobile" required> -->
                                                                    <input id="osAll" type="radio" name="os" value="all" checked
                                                                        required>
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </div>
                                                            <div class="option_item">
                                                                <label class="opt_selt">Selected OS
                                                                    <input id="osSelected" type="radio" name="os"
                                                                        value="selected" required>
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </div>


                                                            <!-------------------->
                                                        </div>
                                                        <p class="error c_os_radio_error"></p>

                                                        <div class="option_item">
                                                            <div class="input_filed" id="selectedOs" style="display:none">
                                                                <select id="operatingSystem" class="select2" name="opsys[]"id="opsys" multiple="multiple" autocomplete="off">
                                                                        <option value="28" class="pc__os" <? if(in_array('28',$opsysarr)){ echo 'selected'; } ?>>Windows</option>
                                                                        <option value="15" class="pc__os" <? if(in_array('15',$opsysarr)){ echo 'selected'; } ?>>Mac OS<z/option>
                                                                        <option value="14" class="pc__os" <? if(in_array('14',$opsysarr)){ echo 'selected'; } ?>>Linux</option>
                                                                        <option value="0" class="pc__os" <? if(in_array('0',$opsysarr)){ echo 'selected'; } ?>>Other PC OS</option>
                                                                        <option value="13" class="mobile__os disabledDiv" <? if(in_array('13',$opsysarr)){ echo 'selected'; } ?>>IOS</option>
                                                                        <option value="2" class="mobile__os disabledDiv" <? if(in_array('2',$opsysarr)){ echo 'selected'; } ?>>Android</option>
                                                                        <option value="27" class="mobile__os disabledDiv" <? if(in_array('27',$opsysarr)){ echo 'selected'; } ?>>WebOS</option>
                                                                        <option value="8" class="mobile__os disabledDiv" <? if(in_array('8',$opsysarr)){ echo 'selected'; } ?>>ChromeOS</option>
                                                                </select>
                                                                <p class="error c_os_select_error"></p>
                                                                <script>
                                                                    $(document).ready(function () {
                                                                        // Initialize Select2 on the multiple select box
                                                                        $('.select2').select2();
                                                                    });
                                                                </script>
                                                            </div>
                                                        </div>

                                                        <!-- Browser --->
                                                        <h5>Browsers</h5>

                                                        <div class="d-flex align-items-center">
                                                            <div class="option_item">
                                                                <label class="opt_selt">All Browsers
                                                                    <!-- <input id=traffic_from_m type="radio" name="traffic_from" class="coselected dis" value="mobile" required> -->
                                                                    <input id="bAll" type="radio" name="bs" value="all" checked
                                                                        required>
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </div>
                                                            <div class="option_item">
                                                                <label class="opt_selt">Selected Browsers
                                                                    <input id="bSelected" type="radio" name="bs"
                                                                        value="selected" required>
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </div>

                                                        </div>
                                                        <p class="error c_browser_radio_error"></p>

                                                        <div class="option_item">
                                                            <div class="input_filed" id="selectedBrowser"
                                                                style="display:none">
                                                                <select id="browser" class="select2" name="opsys[]"
                                                                        id="opsys" multiple="multiple" autocomplete="off">
                                                                    <option class="pc__os mobile__os"
                                                                            value="1" <?php if (in_array('1', $browserarr)) {
                                                                        echo 'selected';
                                                                    } ?>>Chrome
                                                                    </option>
                                                                    <option class="pc__os mobile__os"
                                                                            value="2" <?php if (in_array('2', $browserarr)) {
                                                                        echo 'selected';
                                                                    } ?>>Microsoft Edge
                                                                    </option>
                                                                    <option class="pc__os mobile__os"
                                                                            value="3" <?php if (in_array('3', $browserarr)) {
                                                                        echo 'selected';
                                                                    } ?>>Firefox
                                                                    </option>
                                                                    <option class="pc__os mobile__os"
                                                                            value="4" <?php if (in_array('4', $browserarr)) {
                                                                        echo 'selected';
                                                                    } ?>>Safari
                                                                    </option>
                                                                    <option class="pc__os mobile__os"
                                                                            value="5" <?php if (in_array('5', $browserarr)) {
                                                                        echo 'selected';
                                                                    } ?>>Opera
                                                                    </option>
                                                                    <option class="mobile__os"
                                                                            value="6" <?php if (in_array('6', $browserarr)) {
                                                                        echo 'selected';
                                                                    } ?>>Samsung Browser
                                                                    </option>
                                                                    <option class="mobile__os"
                                                                            value="7" <?php if (in_array('7', $browserarr)) {
                                                                        echo 'selected';
                                                                    } ?>>Huawei Browser
                                                                    </option>
                                                                    <option class="mobile__os"
                                                                            value="8" <?php if (in_array('8', $browserarr)) {
                                                                        echo 'selected';
                                                                    } ?>>UC Browser
                                                                    </option>
                                                                    <option class="mobile__os"
                                                                            value="9" <?php if (in_array('9', $browserarr)) {
                                                                        echo 'selected';
                                                                    } ?>>WebView
                                                                    </option>
                                                                    <option class="pc__os mobile__os"
                                                                            value="10" <?php if (in_array('10', $browserarr)) {
                                                                        echo 'selected';
                                                                    } ?>>Webview
                                                                    </option>
                                                                </select>
                                                                <p class="error c_browser_select_error"></p>
                                                            </div>
                                                        </div>
                                                        <!-- OS Script -->
                                                        <script>
                                                            document.addEventListener("DOMContentLoaded", function () {

                                                                var mobileRadio = document.getElementById('traffic_from_m');
                                                                var desktopRadio = document.getElementById('traffic_from_d');

                                                                <?php if($isVIP ==1 ): ?>
                                                                //dynamically bind the error message for the Operating system

                                                                $('#operatingSystem').on('change', function() {
                                                                    $selectedValue=$(this).val();
                                                                    if($selectedValue != ''){
                                                                        $('.c_os_select_error').html('')
                                                                    }else{
                                                                        $('.c_os_select_error').html('Please select at least one Operating System/s')
                                                                    }

                                                                });

                                                                //end dynamic binding
                                                                //dynamically bind the error message for the BROWSER

                                                                $('#browser').on('change', function() {
                                                                    $selectedValue=$(this).val();
                                                                    if($selectedValue != ''){
                                                                        $('.c_browser_select_error').html('')
                                                                    }else{
                                                                        $('.c_browser_select_error').html('Please select at least one Browser/s')
                                                                    }
                                                                });

                                                                //end dynamic binding
                                                                <?php endif ?>




                                                                var operatingSystemSelect = $('#operatingSystem');

                                                                var browserSelect = $('#browser');



                                                                mobileRadio.addEventListener('click', function() {

                                                                    //    / console.log('Mobile radio button clicked');
                                                                    if(operatingSystemSelect.innerHTML != ''){
                                                                        operatingSystemSelect.val(null).trigger('change');
                                                                    }
                                                                    if(browserSelect.innerHTML != ''){
                                                                        browserSelect.val(null).trigger('change');
                                                                    }

                                                                    var pcOsElements = document.querySelectorAll('.pc__os');
                                                                    pcOsElements.forEach(function(element) {
                                                                        element.disabled = true;
                                                                    });

                                                                    var mobileOsElements = document.querySelectorAll('.mobile__os');
                                                                    mobileOsElements.forEach(function(element) {
                                                                        element.disabled = false;
                                                                    });


                                                                });

                                                                desktopRadio.addEventListener('click', function() {

                                                                    // console.log('Desktop radio button clicked');

                                                                    var mobileOsElements = document.querySelectorAll('.mobile__os');
                                                                    mobileOsElements.forEach(function(element) {
                                                                        element.disabled = true;
                                                                    });

                                                                    var pcOsElements = document.querySelectorAll('.pc__os');
                                                                    pcOsElements.forEach(function(element) {
                                                                        element.disabled = false;
                                                                    });

                                                                    if(operatingSystemSelect.innerHTML != ''){
                                                                        operatingSystemSelect.val(null).trigger('change');
                                                                    }
                                                                    if(browserSelect.innerHTML != ''){
                                                                        browserSelect.val(null).trigger('change');
                                                                    }

                                                                });


                                                                var selectedDevice = '';
                                                                var selectedOsType = '';
                                                                var selectedBrowserType = '';


                                                                var deviceMobile = document.getElementById("traffic_from_m");
                                                                var deviceDesktop = document.getElementById("traffic_from_d");

                                                                deviceMobile.addEventListener("change", function () {
                                                                    selectedDevice = deviceMobile.value;
                                                                    handleOSChange();handleBrowserChange();

                                                                });

                                                                deviceDesktop.addEventListener("change", function () {
                                                                    selectedDevice = deviceDesktop.value;
                                                                    handleOSChange();handleBrowserChange();
                                                                });


                                                                var osAllRadio = document.getElementById("osAll");
                                                                var osSelectedRadio = document.getElementById("osSelected");

                                                                osAllRadio.addEventListener("change", function () {
                                                                    selectedOsType = osAllRadio.value;
                                                                    handleOSChange();
                                                                });

                                                                osSelectedRadio.addEventListener("change", function () {
                                                                    selectedOsType = osSelectedRadio.value;
                                                                    handleOSChange();
                                                                });

                                                                function handleOSChange(value) {
                                                                    // Operating System
                                                                    var selectElement = document.getElementById('operatingSystem');
                                                                    var options = selectElement.options;

                                                                    if (selectedOsType == 'all') {
                                                                        var selectElement = document.getElementById("selectedOs");

                                                                        selectElement.style.display = "none";
                                                                    } else if (selectedOsType == 'selected') {
                                                                        var selectElement = document.getElementById("selectedOs");
                                                                        selectElement.style.display = "block";
                                                                    }
                                                                    enableDisableOptions(options, selectedOsType);

                                                                }

                                                                var bAllRadio = document.getElementById("bAll");
                                                                var bSelectedRadio = document.getElementById("bSelected");


                                                                bAllRadio.addEventListener("change", function () {
                                                                    selectedBrowserType = bAllRadio.value;
                                                                    handleBrowserChange();
                                                                });

                                                                bSelectedRadio.addEventListener("change", function () {
                                                                    selectedBrowserType = bSelectedRadio.value;
                                                                    handleBrowserChange();
                                                                });

                                                                function handleBrowserChange() {
                                                                    // Browsers
                                                                    var selectElement = document.getElementById('browser');
                                                                    var options = selectElement.options;


                                                                    if (selectedBrowserType == 'all') {
                                                                        var selectElement = document.getElementById("selectedBrowser");
                                                                        selectElement.style.display = "none";
                                                                    } else if (selectedBrowserType == 'selected') {
                                                                        var selectElement = document.getElementById("selectedBrowser");
                                                                        selectElement.style.display = "block";
                                                                    }
                                                                    enableDisableOptions(options,selectedBrowserType);
                                                                }

                                                                function enableDisableOptions(options, selectedType){
                                                                    if (selectedDevice !== "" && selectedType != "") {
                                                                        if (selectedDevice == "mobile" && selectedType == "selected") {
                                                                            for (var i = 0; i < options.length; i++) {
                                                                                // Check the class of the option
                                                                                var optionClass = options[i].className;

                                                                                // Disable or enable based on the class
                                                                                if (optionClass == 'pc__os') {
                                                                                    options[i].disabled = true;
                                                                                } else if (optionClass == 'mobile__os') {
                                                                                    options[i].disabled = false;
                                                                                }
                                                                            }

                                                                        } else if (selectedDevice == "desktop" && selectedType == "selected") {
                                                                            for (var i = 0; i < options.length; i++) {
                                                                                // Check the class of the option
                                                                                var optionClass = options[i].className;

                                                                                // Disable or enable based on the class
                                                                                if (optionClass == 'pc__os') {
                                                                                    options[i].disabled = false;
                                                                                } else if (optionClass == 'mobile__os') {
                                                                                    options[i].disabled = true;
                                                                                }
                                                                            }
                                                                        }

                                                                    }
                                                                }
                                                            });
                                                        </script>

                                                    <?php endif; ?>
                                                    <!--  /   VIP Coupon Access Fields -->


                                                    <!----------------- This Filed is hidden. USed for logic implented for API ------>
                                                    <input type="hidden" name="type" value="" id="types">
                                                    <input type="hidden" name="type" value="" id="device">
                                                    <input type="hidden" name="type" value="" id="datafeed">
                                                    <!-------------------------------------------------------->


                                                    <div class="steps_btn">

                                                        <button class="firs_step_process">Next</button>
                                                    </div>

                                                </div><!--campaign_form-->
                                            </div>
                                        </div>
                                    </div>
                                    <!--CampaignOne End-->

                                    <!--Disable campign category section if the user is vip-->
                                    <?php if ($isMyDSP == 0 || $isCouponCategory == 0) {


                                        ?>
                                        <!--CampaignTwo Start-->


                                        <div class="campaign_step_two disable">

                                            <div class="card-header collapsed" data-toggle="collapse"
                                                 data-parent="#accordion" href="#CampaignTwo">
                                                <a class="card-title">

                                                    <h5>Campaign category</h5>
                                                    <svg width="27" height="15" viewBox="0 0 27 15" fill="none"
                                                         xmlns="https://www.w3.org/2000/svg">
                                                        <path d="M25.0527 0.511251C24.446 -0.0776151 23.4812 -0.0776151 22.8745 0.511251L14.5796 8.56303C13.9729 9.15189 13.0081 9.15189 12.4014 8.56303L4.10651 0.511251C3.49986 -0.0776148 2.535 -0.077616 1.92835 0.51125L1.35564 1.06717C0.722925 1.68134 0.722925 2.69693 1.35564 3.3111L12.4014 14.0331C13.0081 14.622 13.9729 14.622 14.5796 14.0331L25.6254 3.3111C26.2581 2.69693 26.2581 1.68134 25.6254 1.06717L25.0527 0.511251Z"
                                                              fill="black"/>
                                                    </svg>
                                                </a>
                                            </div>
                                            <div id="CampaignTwo" class="card-body collapse" data-parent="#accordion">
                                                <div class="card-body">
                                                    <div class="campaign_form">

                                                        <div class="option_sec">
                                                            <div class="d-flex align-items-center flex-wrap">
                                                                <div class="option_item">
                                                                    <label class="opt_selt">Ecommerce
                                                                        <input type="radio" value="103"
                                                                               name="campaign_cateogry" <?= ($row1['category'] == 103 || $row1['category'] == "103") ? 'checked' : ''; ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </div><!--option_item-->
                                                                <div class="option_item">
                                                                    <label class="opt_selt">Gambling
                                                                        <input type="radio" value="105"
                                                                               name="campaign_cateogry" <?= ($row1['category'] == 105 || $row1['category'] == "105") ? 'checked' : ''; ?>>
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </div><!--option_item-->
                                                                <div class="option_item">
                                                                    <label class="opt_selt">Dating
                                                                        <input type="radio" value="101"
                                                                               name="campaign_cateogry" <?= ($row1['category'] == 101 || $row1['category'] == "101") ? 'checked' : ''; ?>>
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </div><!--option_item-->
                                                                <div class="option_item">
                                                                    <label class="opt_selt">Finance
                                                                        <input type="radio" value="100"
                                                                               name="campaign_cateogry" <?= ($row1['category'] == 100 || $row1['category'] == "100") ? 'checked' : ''; ?>>
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </div><!--option_item-->
                                                                <div class="option_item">
                                                                    <label class="opt_selt">Gaming
                                                                        <input type="radio" value="108"
                                                                               name="campaign_cateogry" <?= ($row1['category'] == 108 || $row1['category'] == "108") ? 'checked' : ''; ?>>
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </div><!--option_item-->
                                                                <div class="option_item">
                                                                    <label class="opt_selt">Travel
                                                                        <input type="radio" value="114"
                                                                               name="campaign_cateogry" <?= ($row1['category'] == 114 || $row1['category'] == "114") ? 'checked' : ''; ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </div><!--option_item-->
                                                                <!-- <div class="option_item">
                                                                        <label class="opt_selt">Tech Support
                                                                            <input type="radio" value="109" name="campaign_cateogry" <?= ($row1['category'] == 109 || $row1['category'] == "109") ? 'checked' : ''; ?>>
                                                                            <span class="checkmark"></span>
                                                                        </label>
                                                                    </div> -->
                                                                <!--option_item-->
                                                                <!-- <div class="option_item">
                                                                        <label class="opt_selt">Downloads
                                                                            <input type="radio" value="102" name="campaign_cateogry" <?= ($row1['category'] == 102 || $row1['category'] == "109") ? 'checked' : ''; ?>>
                                                                            <span class="checkmark"></span>
                                                                        </label>
                                                                    </div> -->
                                                                <!--option_item-->

                                                                <div class="option_item">
                                                                    <label class="opt_selt">Streaming
                                                                        <input type="radio" value="113"
                                                                               name="campaign_cateogry" <?= ($row1['category'] == 113 || $row1['category'] == "113") ? 'checked' : ''; ?>>
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </div><!--option_item-->
                                                                <div class="option_item">
                                                                    <label class="opt_selt">Hobbies
                                                                        <input type="radio" value="106"
                                                                               name="campaign_cateogry" <?= ($row1['category'] == 106 || $row1['category'] == "106") ? 'checked' : ''; ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </div><!--option_item-->
                                                                <div class="option_item">
                                                                    <label class="opt_selt">Insurance
                                                                        <input type="radio" value="107"
                                                                               name="campaign_cateogry" <?= ($row1['category'] == 106 || $row1['category'] == "106") ? 'checked' : ''; ?>>
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </div><!--option_item-->
                                                                <div class="option_item">
                                                                    <label class="opt_selt">Adult
                                                                        <input type="radio" id="campaign_adult_category"
                                                                               value="111"
                                                                               name="campaign_cateogry" <?= ($row1['category'] == 111 || $row1['category'] == "111") ? 'checked' : ''; ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </div><!--option_item-->
                                                                <div class="option_item">
                                                                    <label class="opt_selt">Contests
                                                                        <input type="radio" value="104"
                                                                               name="campaign_cateogry" <?= ($row1['category'] == 104 || $row1['category'] == "104") ? 'checked' : ''; ?>>
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </div><!--option_item-->
                                                                <div class="option_item">
                                                                    <label class="opt_selt">Education
                                                                        <input type="radio" value="110"
                                                                               name="campaign_cateogry" <?= ($row1['category'] == 110 || $row1['category'] == "110") ? 'checked' : ''; ?>>
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </div><!--option_item-->
                                                                <!-- <div class="option_item">
                                                                        <label class="opt_selt">Other
                                                                            <input type="radio" value="112" name="campaign_cateogry" <?= ($row1['category'] == 112 || $row1['category'] == "112") ? 'checked' : ''; ?>>
                                                                            <span class="checkmark"></span>
                                                                        </label>
                                                                    </div> -->
                                                                <!--option_item-->
                                                                <?php if ($isCouponCategory == 1) { ?>
                                                                    <div class="option_item">
                                                                        <label class="opt_selt">Coupon
                                                                            <input type="radio" value="116"
                                                                                   name="campaign_cateogry"<?= ($row1['category'] == 116 || $row1['category'] == "116") ? 'checked' : ''; ?> >
                                                                            <span class="checkmark"></span>
                                                                        </label>
                                                                    </div><!--option_item-->
                                                                <?php } ?>
                                                                <div class="option_item Rotator_cheaper_class">
                                                                    <label class="opt_selt">Rotator
                                                                        <input type="radio" value="205"
                                                                               onclick="confirmation(this)"
                                                                               name="campaign_cateogry"<?= ($row1['category'] == 205 || $row1['category'] == "205") ? 'checked' : ''; ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </div><!--option_item-->
                                                            </div>
                                                        </div><!--option_filed-->

                                                        <p class="error c_campaign_cateogry_erro"></p>

                                                        <!-- <p class="note"><b>Note:</b> You can select only one category</p> -->

                                                        <input type="hidden" value="<?php echo $_GET['platform']; ?>"
                                                               id="clone_first_timeplatform_valeu">

                                                        <div class="campaignwizard_category_note">
                                                            * Be aware that any aggressive campaigns are not allowed to
                                                            run.
                                                        </div>

                                                        <div class="forbothdspandmydsp">
                                                            <h5 style="margin-top: 30px !important;display: inline-block;margin-bottom: 0px;">
                                                                Choose traffic type</h5>
                                                            <div class="platform_decided">
                                                                <div class="d-flex align-items-center flex-wrap">
                                                                    <div>
                                                                        <!--  <label class="opt_selt" style="    padding: 0px;font-weight: bold;width: auto !important;display: inline-block;margin-right: 10px;">I want:</label> -->
                                                                    </div><!--option_item-->
                                                                    <div class="option_item" style="flex: 0 0 40%;">
                                                                        <label class="opt_selt">Standard pops
                                                                            <input type="radio" value="yeessh"
                                                                                   name="platform_cehck_category_asjsasked"
                                                                                   class="<?php echo ($_GET['platform'] == 'dsp') ? 'checked_traffic_selected' : ''; ?>">
                                                                            <span class="checkmark"></span>
                                                                        </label>
                                                                    </div><!--option_item-->

                                                                    <div class="option_item" style="flex: 0 0 40%;">
                                                                        <label class="opt_selt">Premium pops

                                                                            <?php if ($isMyDSP == 1): ?>
                                                                            <input type="radio" value="myDsp"
                                                                                   name="platform_cehck_category_asjsasked" <?php echo ($_GET['platform'] == 'myDsp') ? 'checked' : ''; ?> >

                                                                            <?php else: ?>
                                                                            <input type="radio" value="yeessh"
                                                                                   name="platform_cehck_category_asjsasked" <?php echo ($_GET['platform'] == 'dsp') ? 'checked' : ''; ?> >
                                                                                <script type="text/javascript">

                                                                                </script>

                                                                            <?php endif ?>


                                                                            <span class="checkmark"></span>
                                                                        </label>
                                                                    </div>  <!--option_item-->

                                                                </div>
                                                            </div>
                                                            <p class="error c_campaign_platform_cadsf_erro"></p>
                                                        </div>
                                                        <div class="steps_btn">
                                                            <button data-feed="" class="second_step_process_back">Back
                                                            </button>
                                                            <button data-feed="" class="second_step_process">Next
                                                            </button>
                                                        </div>

                                                    </div><!--campaign_form-->
                                                </div>
                                            </div>
                                        </div>
                                        <!--CampaignTwo End-->

                                    <?php } else {
                                        echo '<input type="hidden" value="116" name="campaign_cateogry" checked >';
                                        echo ' <input type="hidden" value="myDsp" name="platform_cehck_category_asjsasked" checked >';
                                    } ?>
                                    <!--CampaignThree Start-->
                                    <div class="campaign_step_three disable">
                                        <div class="card-header collapsed" data-toggle="collapse"
                                             data-parent="#accordion" href="#CampaignThree">
                                            <a class="card-title">
                                                <h5>Country & Bid</h5>
                                                <svg width="27" height="15" viewBox="0 0 27 15" fill="none"
                                                     xmlns="https://www.w3.org/2000/svg">
                                                    <path d="M25.0527 0.511251C24.446 -0.0776151 23.4812 -0.0776151 22.8745 0.511251L14.5796 8.56303C13.9729 9.15189 13.0081 9.15189 12.4014 8.56303L4.10651 0.511251C3.49986 -0.0776148 2.535 -0.077616 1.92835 0.51125L1.35564 1.06717C0.722925 1.68134 0.722925 2.69693 1.35564 3.3111L12.4014 14.0331C13.0081 14.622 13.9729 14.622 14.5796 14.0331L25.6254 3.3111C26.2581 2.69693 26.2581 1.68134 25.6254 1.06717L25.0527 0.511251Z"
                                                          fill="black"/>
                                                </svg>
                                            </a>
                                        </div>
                                        <div id="CampaignThree" class="collapse" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="campaign_form">
                                                    <ul class="country_list">
                                                        <li><span class="alleurope">Europe</span></li>
                                                        <li><span class="allnothamerica">North America</span></li>
                                                        <li><span class="allsouthamerica">South America</span></li>
                                                        <li><span class="allafrica">Africa</a></li>
                                                        <li><span class="allasia">Asia</span></li>
                                                        <li><span class="alltier_1">Tier 1</span></li>
                                                        <li><span class="alltier_2">Tier 2</span></li>
                                                        <li><span class="alltier_3">Tier 3</span></li>
                                                    </ul>

                                                    <div class="input_filed">

                                                        <div class="select2-field position-relative">
                                                            <label>Country </label>
                                                            <select class="select2" name="country[]" id="country"
                                                                    multiple autocomplete=off>

                                                                <?php

                                                                $query = mysql_query("SELECT * FROM `new_countries`");

                                                                while ($row = mysql_fetch_assoc($query)) {
                                                                    ?>

                                                                    <option class="<?php echo $row['continent']; ?>"
                                                                            data-code="<?php echo $row['code']; ?>"
                                                                            value='<?php echo $row['code']; ?>' <? if (in_array($row['code'], $countryarr)) {
                                                                        echo 'selected';
                                                                    } ?>><?php echo $row['country']; ?>
                                                                        ( <?php echo $row['code']; ?> )
                                                                    </option>

                                                                <?php } ?>
                                                            </select>

                                                            <svg class="position-absolute" width="27" height="15"
                                                                 viewBox="0 0 27 15" fill="none"
                                                                 xmlns="https://www.w3.org/2000/svg">
                                                                <path d="M25.0527 0.511251C24.446 -0.0776151 23.4812 -0.0776151 22.8745 0.511251L14.5796 8.56303C13.9729 9.15189 13.0081 9.15189 12.4014 8.56303L4.10651 0.511251C3.49986 -0.0776148 2.535 -0.077616 1.92835 0.51125L1.35564 1.06717C0.722925 1.68134 0.722925 2.69693 1.35564 3.3111L12.4014 14.0331C13.0081 14.622 13.9729 14.622 14.5796 14.0331L25.6254 3.3111C26.2581 2.69693 26.2581 1.68134 25.6254 1.06717L25.0527 0.511251Z"
                                                                      fill="black"/>
                                                            </svg>


                                                        </div>
                                                        <p class="error c_country_erro"></p>
                                                        <!-- <div class="clear_all_button"><a href="#">Clear</a></div> -->
                                                    </div>
                                                    <?php


                                                    ?>
                                                    <!-- <div class="input_filed">
                                                                <label>Total Budget In $</label>
                                                                <input type="text" name="budget" id="total_budget" value="<?= ($totalbudget != null) ? $totalbudget : ''; ?>" >
                                                                <p class="error total_budget_erro"></p>
                                                            </div> -->
                                                    <div class="input_filed">
                                                        <label>Daily Budget In $</label>
                                                        <input type="text" name="budget" id="daily_budget"
                                                               value="<?= ($dailybudget != null) ? $dailybudget : ''; ?>"
                                                               required="">
                                                        <p class="error daily_budget_erro"></p>
                                                    </div>
                                                    <div class="input_filed cpm-field">
                                                        <label>CPM In $
                                                            <span class="js-btn-tooltip" data-toggle="tooltip"
                                                                  data-placement="top"
                                                                  data-custom-class="tooltip-primary"
                                                                  title="cost per thousand impressions/clicks">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                             fill="none"
                                                                             xmlns="https://www.w3.org/2000/svg">
                                                                        <path d="M18 9C18 13.9706 13.9706 18 9 18C4.02944 18 0 13.9706 0 9C0 4.02944 4.02944 0 9 0C13.9706 0 18 4.02944 18 9Z"
                                                                              fill="#4AC4D3"/>
                                                                        <path d="M8.15976 11.4473H9.92308V13H8.15976V11.4473ZM6 7.57891C6.04734 6.55809 6.43984 5.83456 7.17752 5.40833C7.643 5.13611 8.21499 5 8.89349 5C9.78501 5 10.5247 5.19342 11.1124 5.58026C11.7041 5.96709 12 6.54018 12 7.29953C12 7.76517 11.8718 8.15738 11.6154 8.47616C11.4655 8.66958 11.1775 8.91672 10.7515 9.2176L10.3314 9.5131C10.1026 9.67428 9.95069 9.86232 9.87574 10.0772C9.8284 10.2133 9.80276 10.4247 9.79882 10.7112H8.20118C8.22485 10.1059 8.28797 9.68861 8.39053 9.45937C8.4931 9.22655 8.7574 8.9597 9.18343 8.65883L9.61539 8.35259C9.7574 8.25588 9.87179 8.15021 9.95858 8.03559C10.1164 7.83859 10.1953 7.62189 10.1953 7.38549C10.1953 7.11328 10.1065 6.86613 9.92899 6.64406C9.75542 6.4184 9.4359 6.30557 8.97041 6.30557C8.51282 6.30557 8.18738 6.44347 7.99408 6.71927C7.80473 6.99507 7.71006 7.28162 7.71006 7.57891H6Z"
                                                                              fill="white"/>
                                                                        </svg>
                                                                    </span>
                                                        </label>
                                                        <div class="cpm_group d-flex align-items-center">
                                                            <input type="text" id="wizardpagecpmcehcke" name="maxbid"
                                                                   value="<?= ($row1['cpm']) ? $row1['cpm'] : ''; ?>">
                                                            <a href="#" class="yellow_btn bg_yellow recomended_button">Recommended
                                                                1$</a>


                                                        </div>
                                                        <p class="error c_cpm_budget_erro"></p>
                                                    </div>
                                                    <div class="steps_btn">
                                                        <button data-feed="" class="third_step_process_back">Back
                                                        </button>
                                                        <button data-feed="" class="third_step_process">Next</button>
                                                    </div>

                                                </div><!--campaign_form-->
                                            </div>
                                        </div>
                                    </div>
                                    <!--CampaignThree End-->
                                    <!--CampaignFour Start-->
                                    <div class="campaign_step_four disable">
                                        <div class="card-header collapsed" data-toggle="collapse"
                                             data-parent="#accordion" href="#CampaignFour">
                                            <a class="card-title">
                                                <h5>Campaign URL
                                                    <span class="js-btn-tooltip" data-toggle="tooltip"
                                                          data-placement="top" data-custom-class="tooltip-primary"
                                                          title="Enter URL to your pre-landing or landing page">
                                                            <svg width="22" height="22" class="question_tooltip"
                                                                 viewBox="0 0 18 18" fill="none"
                                                                 xmlns="https://www.w3.org/2000/svg">
                                                                <path d="M18 9C18 13.9706 13.9706 18 9 18C4.02944 18 0 13.9706 0 9C0 4.02944 4.02944 0 9 0C13.9706 0 18 4.02944 18 9Z"
                                                                      fill="#4AC4D3"/>
                                                                <path d="M8.15976 11.4473H9.92308V13H8.15976V11.4473ZM6 7.57891C6.04734 6.55809 6.43984 5.83456 7.17752 5.40833C7.643 5.13611 8.21499 5 8.89349 5C9.78501 5 10.5247 5.19342 11.1124 5.58026C11.7041 5.96709 12 6.54018 12 7.29953C12 7.76517 11.8718 8.15738 11.6154 8.47616C11.4655 8.66958 11.1775 8.91672 10.7515 9.2176L10.3314 9.5131C10.1026 9.67428 9.95069 9.86232 9.87574 10.0772C9.8284 10.2133 9.80276 10.4247 9.79882 10.7112H8.20118C8.22485 10.1059 8.28797 9.68861 8.39053 9.45937C8.4931 9.22655 8.7574 8.9597 9.18343 8.65883L9.61539 8.35259C9.7574 8.25588 9.87179 8.15021 9.95858 8.03559C10.1164 7.83859 10.1953 7.62189 10.1953 7.38549C10.1953 7.11328 10.1065 6.86613 9.92899 6.64406C9.75542 6.4184 9.4359 6.30557 8.97041 6.30557C8.51282 6.30557 8.18738 6.44347 7.99408 6.71927C7.80473 6.99507 7.71006 7.28162 7.71006 7.57891H6Z"
                                                                      fill="white"/>
                                                            </svg>
                                                        </span>
                                                </h5>
                                                <svg width="27" height="15" viewBox="0 0 27 15" fill="none"
                                                     xmlns="https://www.w3.org/2000/svg">
                                                    <path d="M25.0527 0.511251C24.446 -0.0776151 23.4812 -0.0776151 22.8745 0.511251L14.5796 8.56303C13.9729 9.15189 13.0081 9.15189 12.4014 8.56303L4.10651 0.511251C3.49986 -0.0776148 2.535 -0.077616 1.92835 0.51125L1.35564 1.06717C0.722925 1.68134 0.722925 2.69693 1.35564 3.3111L12.4014 14.0331C13.0081 14.622 13.9729 14.622 14.5796 14.0331L25.6254 3.3111C26.2581 2.69693 26.2581 1.68134 25.6254 1.06717L25.0527 0.511251Z"
                                                          fill="black"/>
                                                </svg>
                                            </a>
                                        </div>
                                        <div id="CampaignFour" class="collapse" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="campaign_form">
                                                    <div class="input_filed" style="position: relative;">
                                                        <textarea name="Campaign" id="url"
                                                                  class="campaing_url campaing_url_withoutheight w-100"
                                                                  rows="1"
                                                                  width="100%"><?= ($row1['url'] != null) ? $row1['url'] : ''; ?></textarea>
                                                        <p class="error c_campaignurl_erro"></p>
                                                        <ul class="check_items mt10">
                                                            <div class="mydsp url_fileds_era">
                                                                <li>
                                                                    <label class="opt_selt <?php if (in_array('CAMPAIGN_ID=[CAMPAIGN_ID]', $explodeurl)) {
                                                                        echo "macro_onclick";
                                                                    } else {
                                                                        echo '';
                                                                    } ?>">CAMPAIGN_ID
                                                                        <input type="checkbox"
                                                                               name="campaing_url_catenation"
                                                                               value="CAMPAIGN_ID=[CAMPAIGN_ID]"
                                                                               class="campaing_url_catenation <?php if (in_array('CAMPAIGN_ID=[CAMPAIGN_ID]', $explodeurl)) {
                                                                                   echo "firstimeclick";
                                                                               } else {
                                                                                   echo '';
                                                                               } ?>" <?php if (in_array('CAMPAIGN_ID=[CAMPAIGN_ID]', $explodeurl)) {
                                                                            echo "checked";
                                                                        } else {
                                                                            echo '';
                                                                        } ?>>
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?php if (in_array('COUNTRY=[COUNTRY]', $explodeurl)) {
                                                                        echo "macro_onclick";
                                                                    } else {
                                                                        echo '';
                                                                    } ?>">COUNTRY
                                                                        <input type="checkbox"
                                                                               name="campaing_url_catenation"
                                                                               value="COUNTRY=[COUNTRY]"
                                                                               class="campaing_url_catenation <?= (in_array("COUNTRY=[COUNTRY]", $explodeurl)) ? 'firstimeclick' : ''; ?>" <?php if (in_array('COUNTRY=[COUNTRY]', $explodeurl)) {
                                                                            echo "checked";
                                                                        } else {
                                                                            echo '';
                                                                        } ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?php if (in_array('AREA=[PUBLISHER_ID]_[SUB_ID]', $explodeurl)) {
                                                                        echo "macro_onclick";
                                                                    } else {
                                                                        echo '';
                                                                    } ?>">Traffic Source
                                                                        <input type="checkbox"
                                                                               name="campaing_url_catenation"
                                                                               value="AREA=[PUBLISHER_ID]_[SUB_ID]"
                                                                               class="campaing_url_catenation <?= (in_array("AREA=[PUBLISHER_ID]_[SUB_ID]", $explodeurl)) ? 'firstimeclick' : ''; ?>"
                                                                            <?php if (in_array('AREA=[PUBLISHER_ID]_[SUB_ID]', $explodeurl)) {
                                                                                echo "checked";
                                                                            } else {
                                                                                echo '';
                                                                            } ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                            </div>
                                                            <div class="yeesshh url_fileds_era">
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("campaign={campaign}", $explodeurl)) ? "macro_onclick" : ''; ?>">CAMPAIGN_ID
                                                                        <input type="checkbox" <?= (in_array("campaign={campaign}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="campaign={campaign}"
                                                                               class="campaing_url_catenation <?= (in_array("campaign={campaign}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("country={country}", $explodeurl)) ? "macro_onclick" : ''; ?>">COUNTRY
                                                                        <input type="checkbox" <?= (in_array("country={country}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="country={country}"
                                                                               class="campaing_url_catenation  <?= (in_array("country={country}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("area={pubfeed}_{subid}", $explodeurl)) ? "macro_onclick" : ''; ?>">Traffic
                                                                        Source
                                                                        <input type="checkbox" <?= (in_array("area={pubfeed}_{subid}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="area={pubfeed}_{subid}"
                                                                               class="campaing_url_catenation <?= (in_array("area={pubfeed}_{subid}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                            </div>
                                                            <li><span class="other_filed">Others</span></li>
                                                        </ul>
                                                        <div id="myModal" class="other_sec">
                                                            <button type="button" class="close" data-dismiss="modal">
                                                                &times;
                                                            </button>
                                                            <ul class="check_items mt10 mydsp" id="mydsplist">
                                                                <li>
                                                                    <label class="opt_selt <?php if (in_array('IP=[IP]', $explodeurl)) {
                                                                        echo "macro_onclick";
                                                                    } else {
                                                                        echo '';
                                                                    } ?>">IP
                                                                        <input type="checkbox"
                                                                               name="campaing_url_catenation"
                                                                               value="IP=[IP]"
                                                                               class="campaing_url_catenation <?= (in_array("IP=[IP]", $explodeurl)) ? 'firstimeclick' : ''; ?>" <?php if (in_array('IP=[IP]', $explodeurl)) {
                                                                            echo "checked";
                                                                        } else {
                                                                            echo '';
                                                                        } ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?php if (in_array('LANGUAGE=[LANGUAGE]', $explodeurl)) {
                                                                        echo "macro_onclick";
                                                                    } else {
                                                                        echo '';
                                                                    } ?>">LANGUAGE
                                                                        <input type="checkbox"
                                                                               name="campaing_url_catenation"
                                                                               value="LANGUAGE=[LANGUAGE]"
                                                                               class="campaing_url_catenation <?= (in_array("LANGUAGE=[LANGUAGE]", $explodeurl)) ? 'firstimeclick' : ''; ?>" <?php if (in_array('LANGUAGE=[LANGUAGE]', $explodeurl)) {
                                                                            echo "checked";
                                                                        } else {
                                                                            echo '';
                                                                        } ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?php if (in_array('DEVICE=[DEVICE]', $explodeurl)) {
                                                                        echo "macro_onclick";
                                                                    } else {
                                                                        echo '';
                                                                    } ?>">Device Type
                                                                        <input type="checkbox"
                                                                               name="campaing_url_catenation"
                                                                               value="DEVICE=[DEVICE]"
                                                                               class="campaing_url_catenation <?= (in_array("DEVICE=[DEVICE]", $explodeurl)) ? 'firstimeclick' : ''; ?>" <?php if (in_array('DEVICE=[DEVICE]', $explodeurl)) {
                                                                            echo "checked";
                                                                        } else {
                                                                            echo '';
                                                                        } ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?php if (in_array('BROWSER=[BROWSER]', $explodeurl)) {
                                                                        echo "macro_onclick";
                                                                    } else {
                                                                        echo '';
                                                                    } ?>">Browser
                                                                        <input type="checkbox"
                                                                               name="campaing_url_catenation"
                                                                               value="BROWSER=[BROWSER]"
                                                                               class="campaing_url_catenation <?= (in_array("BROWSER=[BROWSER]", $explodeurl)) ? 'firstimeclick' : ''; ?>" <?php if (in_array('BROWSER=[BROWSER]', $explodeurl)) {
                                                                            echo "checked";
                                                                        } else {
                                                                            echo '';
                                                                        } ?>>
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?php if (in_array('OS=[OS]', $explodeurl)) {
                                                                        echo "macro_onclick";
                                                                    } else {
                                                                        echo '';
                                                                    } ?>">OS
                                                                        <input type="checkbox"
                                                                               name="campaing_url_catenation"
                                                                               value="OS=[OS]"
                                                                               class="campaing_url_catenation <?= (in_array("OS=[OS]", $explodeurl)) ? 'firstimeclick' : ''; ?>" <?php if (in_array('OS=[OS]', $explodeurl)) {
                                                                            echo "checked";
                                                                        } else {
                                                                            echo '';
                                                                        } ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?php if (in_array('COST=[COST]', $explodeurl)) {
                                                                        echo "macro_onclick";
                                                                    } else {
                                                                        echo '';
                                                                    } ?>">COST
                                                                        <input type="checkbox"
                                                                               name="campaing_url_catenation"
                                                                               value="COST=[COST]"
                                                                               class="campaing_url_catenation <?= (in_array("COST=[COST]", $explodeurl)) ? 'firstimeclick' : ''; ?>" <?php if (in_array('COST=[COST]', $explodeurl)) {
                                                                            echo "checked";
                                                                        } else {
                                                                            echo '';
                                                                        } ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?php if (in_array('TIME=[TIME]', $explodeurl)) {
                                                                        echo "macro_onclick";
                                                                    } else {
                                                                        echo '';
                                                                    } ?>">TIME
                                                                        <input type="checkbox"
                                                                               name="campaing_url_catenation"
                                                                               value="TIME=[TIME]"
                                                                               class="campaing_url_catenation <?= (in_array("TIME=[TIME]", $explodeurl)) ? 'firstimeclick' : ''; ?>" <?php if (in_array('TIME=[TIME]', $explodeurl)) {
                                                                            echo "checked";
                                                                        } else {
                                                                            echo '';
                                                                        } ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                            </ul>

                                                            <ul class="check_items mt10 yeesshh" id="yeesshhlist">
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("banner={banner}", $explodeurl)) ? "macro_onclick" : ''; ?>">Ad
                                                                        ID
                                                                        <input type="checkbox" <?= (in_array("banner={banner}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="banner={banner}"
                                                                               class="campaing_url_catenation <?= (in_array("banner={banner}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("bid={bid}", $explodeurl)) ? "macro_onclick" : ''; ?>">Bid
                                                                        Price
                                                                        <input type="checkbox" <?= (in_array("bid={bid}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="bid={bid}"
                                                                               class="campaing_url_catenation <?= (in_array("bid={bid}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("browser={browser}", $explodeurl)) ? "macro_onclick" : ''; ?>">Browser
                                                                        <input type="checkbox" <?= (in_array("browser={browser}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="browser={browser}"
                                                                               class="campaing_url_catenation <?= (in_array("browser={browser}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>

                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("carrier={carrier}", $explodeurl)) ? "macro_onclick" : ''; ?>">Visitor's
                                                                        ISP
                                                                        <input type="checkbox" <?= (in_array("carrier={carrier}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="carrier={carrier}"
                                                                               class="campaing_url_catenation <?= (in_array("carrier={carrier}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("city={city}", $explodeurl)) ? "macro_onclick" : ''; ?>">Visitor's
                                                                        city
                                                                        <input type="checkbox" <?= (in_array("city={city}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="city={city}"
                                                                               class="campaing_url_catenation  <?= (in_array("city={city}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("device_brand={device_brand}", $explodeurl)) ? "macro_onclick" : ''; ?>">Device
                                                                        Brand
                                                                        <input type="checkbox" <?= (in_array("device_brand={device_brand}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="device_brand={device_brand}"
                                                                               class="campaing_url_catenation <?= (in_array("device_brand={device_brand}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("device_type={device_type}", $explodeurl)) ? "macro_onclick" : ''; ?>">Device
                                                                        Type
                                                                        <input type="checkbox" <?= (in_array("device_type={device_type}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="device_type={device_type}"
                                                                               class="campaing_url_catenation <?= (in_array("device_type={device_type}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("ip={ip}", $explodeurl)) ? "macro_onclick" : ''; ?>">User
                                                                        IP
                                                                        <input type="checkbox" <?= (in_array("ip={ip}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="ip={ip}"
                                                                               class="campaing_url_catenation  <?= (in_array("ip={ip}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("keyword={keyword}", $explodeurl)) ? "macro_onclick" : ''; ?>">Keyword
                                                                        <input type="checkbox" <?= (in_array("keyword={keyword}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="keyword={keyword}"
                                                                               class="campaing_url_catenation  <?= (in_array("keyword={keyword}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("offer={offer}", $explodeurl)) ? "macro_onclick" : ''; ?>">Offer
                                                                        ID
                                                                        <input type="checkbox" <?= (in_array("offer={offer}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="offer={offer}"
                                                                               class="campaing_url_catenation  <?= (in_array("offer={offer}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("os={os}", $explodeurl)) ? "macro_onclick" : ''; ?>">Operation
                                                                        System
                                                                        <input type="checkbox" <?= (in_array("os={os}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="os={os}"
                                                                               class="campaing_url_catenation  <?= (in_array("os={os}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("query={query}", $explodeurl)) ? "macro_onclick" : ''; ?>">Keyword
                                                                        sent by publisher
                                                                        <input type="checkbox" <?= (in_array("query={query}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="query={query}"
                                                                               class="campaing_url_catenation  <?= (in_array("query={query}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("referrer={referrer}", $explodeurl)) ? "macro_onclick" : ''; ?>">Referrer
                                                                        URL
                                                                        <input type="checkbox" <?= (in_array("referrer={referrer}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="referrer={referrer}"
                                                                               class="campaing_url_catenation  <?= (in_array("referrer={referrer}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("referrer_domain={referrer_domain}", $explodeurl)) ? "macro_onclick" : ''; ?>">Referrer
                                                                        domain
                                                                        <input type="checkbox" <?= (in_array("referrer_domain={referrer_domain}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="referrer_domain={referrer_domain}"
                                                                               class="campaing_url_catenation  <?= (in_array("referrer_domain={referrer_domain}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("state={state}", $explodeurl)) ? "macro_onclick" : ''; ?>">Visitor's
                                                                        state
                                                                        <input type="checkbox" <?= (in_array("state={state}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="state={state}"
                                                                               class="campaing_url_catenation  <?= (in_array("state={state}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("timestamp={timestamp}", $explodeurl)) ? "macro_onclick" : ''; ?>">Timestamp
                                                                        <input type="checkbox" <?= (in_array("timestamp={timestamp}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="timestamp={timestamp}"
                                                                               class="campaing_url_catenation  <?= (in_array("timestamp={timestamp}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("user_agent={user_agent}", $explodeurl)) ? "macro_onclick" : ''; ?>">User
                                                                        Agent
                                                                        <input type="checkbox" <?= (in_array("user_agent={user_agent}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="user_agent={user_agent}"
                                                                               class="campaing_url_catenation  <?= (in_array("user_agent={user_agent}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?= (in_array("zip={zip}", $explodeurl)) ? "macro_onclick" : ''; ?>">Zip
                                                                        <input type="checkbox" <?= (in_array("zip={zip}", $explodeurl)) ? 'checked' : ''; ?>
                                                                               name="campaing_url_catenation"
                                                                               value="zip={zip}"
                                                                               class="campaing_url_catenation  <?= (in_array("zip={zip}", $explodeurl)) ? 'firstimeclick' : ''; ?>">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>

                                                    <div class="input_filed" style="position:relative;">
                                                        <label>Select any of the below tracking system<span
                                                                    class="js-btn-tooltip" data-toggle="tooltip"
                                                                    data-placement="top"
                                                                    data-custom-class="tooltip-primary"
                                                                    title="Please select your tracker"><svg width="18"
                                                                                                            height="18"
                                                                                                            viewBox="0 0 18 18"
                                                                                                            fill="none"
                                                                                                            xmlns="https://www.w3.org/2000/svg">
                                                                <path d="M18 9C18 13.9706 13.9706 18 9 18C4.02944 18 0 13.9706 0 9C0 4.02944 4.02944 0 9 0C13.9706 0 18 4.02944 18 9Z"
                                                                      fill="#4AC4D3"/>
                                                                <path d="M8.15976 11.4473H9.92308V13H8.15976V11.4473ZM6 7.57891C6.04734 6.55809 6.43984 5.83456 7.17752 5.40833C7.643 5.13611 8.21499 5 8.89349 5C9.78501 5 10.5247 5.19342 11.1124 5.58026C11.7041 5.96709 12 6.54018 12 7.29953C12 7.76517 11.8718 8.15738 11.6154 8.47616C11.4655 8.66958 11.1775 8.91672 10.7515 9.2176L10.3314 9.5131C10.1026 9.67428 9.95069 9.86232 9.87574 10.0772C9.8284 10.2133 9.80276 10.4247 9.79882 10.7112H8.20118C8.22485 10.1059 8.28797 9.68861 8.39053 9.45937C8.4931 9.22655 8.7574 8.9597 9.18343 8.65883L9.61539 8.35259C9.7574 8.25588 9.87179 8.15021 9.95858 8.03559C10.1164 7.83859 10.1953 7.62189 10.1953 7.38549C10.1953 7.11328 10.1065 6.86613 9.92899 6.64406C9.75542 6.4184 9.4359 6.30557 8.97041 6.30557C8.51282 6.30557 8.18738 6.44347 7.99408 6.71927C7.80473 6.99507 7.71006 7.28162 7.71006 7.57891H6Z"
                                                                      fill="white"/>

                                                            </svg></span></label>
                                                        <ul class="check_items"
                                                            id="campaign_url_store_for_removal_achal">

                                                            <!-- Hidden filed to store campaign URL -->

                                                            <input type="hidden" name="campaign_url_store_for_removal"
                                                                   value="<?= (in_array('clickID=[CLICK_ID]', $explodeurl) && in_array('value=[COST]', $explodeurl)) ? 'clickID=[CLICK_ID]&value=[COST]' : ''; ?><?= (in_array('external_id=[CLICK_ID]', $explodeurl)) ? 'external_id=[CLICK_ID]' : ''; ?><?= (in_array("publisher_data1=[CLICK_ID]", $explodeurl) && in_array("payout_amount=[COST]", $explodeurl)) ? 'publisher_data1=[CLICK_ID]&payout_amount=[COST]' : ''; ?><?= (in_array("pid=[CLICK_ID]", $explodeurl)) ? 'pid=[CLICK_ID]' : ''; ?><?= (in_array('clickID={conversion}', $explodeurl) && in_array('value={bid}', $explodeurl)) ? 'clickID={conversion}&value={bid}' : ''; ?><?= (in_array('external_id={conversion}', $explodeurl)) ? 'external_id={conversion}' : ''; ?><?= (in_array("publisher_data1={conversion}", $explodeurl) && in_array("payout_amount={bid}", $explodeurl)) ? 'publisher_data1={conversion}&payout_amount={bid}' : ''; ?><?= (in_array("pid={conversion}", $explodeurl)) ? 'pid={conversion}' : ''; ?>">

                                                            <!-- Hidden filed to store campaign URL -->


                                                            <div class="mydsp url_fileds_era">
                                                                <li>
                                                                    <label class="opt_selt">VOLUUM
                                                                        <input type="radio" name="tracing_system"
                                                                               value="[clickID],[value]" <?= (in_array("clickID=[CLICK_ID]", $explodeurl) && in_array("value=[COST]", $explodeurl)) ? 'checked' : ''; ?>>
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt">Peerclick
                                                                        <input type="radio" name="tracing_system"
                                                                               value="[external_id]" <?= (in_array('external_id=[CLICK_ID]', $explodeurl)) ? 'checked' : ''; ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt">Adnovation
                                                                        <input type="radio" name="tracing_system"
                                                                               value="[publisher_data1],[payout_amount]" <?= (in_array("publisher_data1=[CLICK_ID]", $explodeurl) && in_array("payout_amount=[COST]", $explodeurl)) ? 'checked' : ''; ?>>
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt">LANDING TRACK
                                                                        <input type="radio" name="tracing_system"
                                                                               value="[pid]" <?= (in_array("pid=[CLICK_ID]", $explodeurl)) ? 'checked' : ''; ?> >
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?php if ($id != null) {
                                                                        echo (in_array("pid=[CLICK_ID]", $explodeurl) || in_array("pid=[CLICK_ID]", $explodeurl) || (in_array("publisher_data1=[CLICK_ID]", $explodeurl) && in_array("payout_amount=[COST]", $explodeurl)) || (in_array('external_id=[CLICK_ID]', $explodeurl)) || (in_array("clickID=[CLICK_ID]", $explodeurl)) || in_array("clickID={conversion}", $explodeurl) || in_array("external_id={conversion}", $explodeurl) || in_array("publisher_data1={conversion}", $explodeurl) || in_array("pid={conversion}", $explodeurl)) ? '' : 'first_click';
                                                                    } ?>">Others
                                                                        <input type="radio"
                                                                               class="tracing_system_others" <?php if ($id != null) {
                                                                            echo (in_array("pid=[CLICK_ID]", $explodeurl) || in_array("pid=[CLICK_ID]", $explodeurl) || (in_array("publisher_data1=[CLICK_ID]", $explodeurl) && in_array("payout_amount=[COST]", $explodeurl)) || (in_array('external_id=[CLICK_ID]', $explodeurl)) || (in_array("clickID=[CLICK_ID]", $explodeurl)) || in_array("clickID={conversion}", $explodeurl) || in_array("external_id={conversion}", $explodeurl) || in_array("publisher_data1={conversion}", $explodeurl) || in_array("pid={conversion}", $explodeurl)) ? '' : 'checked';
                                                                        } ?>>

                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                            </div>
                                                            <div class="yeesshh url_fileds_era">
                                                                <li>
                                                                    <!-- <label class="opt_selt">VOLUUM
                                                                                <input type="radio" name="tracing_system" value="{clickID},{value}" > -->
                                                                    <label class="opt_selt <?= (in_array("clickID={conversion}", $explodeurl)) ? "first_click" : ''; ?>">VOLUUM
                                                                        <input type="radio" <?= (in_array("clickID={conversion}", $explodeurl)) ? checked : ''; ?>
                                                                               name="tracing_system"
                                                                               value="{clickID},{value}">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <!-- <label class="opt_selt">Peerclick
                                                                                <input type="radio" name="tracing_system" value="{external_id}"> -->
                                                                    <label class="opt_selt <?= (in_array("external_id={conversion}", $explodeurl)) ? "first_click" : ''; ?>">Peerclick
                                                                        <input type="radio" <?= (in_array("external_id={conversion}", $explodeurl)) ? checked : ''; ?>
                                                                               name="tracing_system"
                                                                               value="{external_id}">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <!-- <label class="opt_selt">Adnovation
                                                                                <input type="radio" name="tracing_system" value="{publisher_data1},{payout_amount}"> -->
                                                                    <label class="opt_selt <?= (in_array("publisher_data1={conversion}", $explodeurl)) ? "first_click" : ''; ?>">Adnovation
                                                                        <input type="radio" <?= (in_array("publisher_data1={conversion}", $explodeurl)) ? checked : ''; ?>
                                                                               name="tracing_system"
                                                                               value="{publisher_data1},{payout_amount}">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <!-- <label class="opt_selt">LANDING TRACK
                                                                                <input type="radio" name="tracing_system" value="{pid}"> -->
                                                                    <label class="opt_selt <?= (in_array("pid={conversion}", $explodeurl)) ? "first_click" : ''; ?>">LANDING
                                                                        TRACK
                                                                        <input type="radio" <?= (in_array("pid={conversion}", $explodeurl)) ? checked : ''; ?>
                                                                               name="tracing_system" value="{pid}">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="opt_selt <?php if ($id != null) {
                                                                        echo (in_array("clickID={conversion}", $explodeurl) || in_array("external_id={conversion}", $explodeurl) || in_array("publisher_data1={conversion}", $explodeurl) || in_array("pid={conversion}", $explodeurl) || in_array("pid=[CLICK_ID]", $explodeurl) || in_array("pid=[CLICK_ID]", $explodeurl) || (in_array("publisher_data1=[CLICK_ID]", $explodeurl) && in_array("payout_amount=[COST]", $explodeurl)) || (in_array('external_id=[CLICK_ID]', $explodeurl)) || (in_array("clickID=[CLICK_ID]", $explodeurl))) ? '' : 'first_click';
                                                                    } ?>">Others
                                                                        <input type="radio"
                                                                               class="tracing_system_others" <?php if ($id != null) {
                                                                            echo (in_array("clickID={conversion}", $explodeurl) || in_array("external_id={conversion}", $explodeurl) || in_array("publisher_data1={conversion}", $explodeurl) || in_array("pid={conversion}", $explodeurl) || in_array("pid=[CLICK_ID]", $explodeurl) || in_array("pid=[CLICK_ID]", $explodeurl) || (in_array("publisher_data1=[CLICK_ID]", $explodeurl) && in_array("payout_amount=[COST]", $explodeurl)) || (in_array('external_id=[CLICK_ID]', $explodeurl)) || (in_array("clickID=[CLICK_ID]", $explodeurl))) ? '' : 'checked';
                                                                        } ?>>
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </li>
                                                            </div>
                                                        </ul>
                                                    </div>
                                                    <div class="input_filed">
                                                        <label>What is your Click ID parameter name? <span
                                                                    class="js-btn-tooltip" data-toggle="tooltip"
                                                                    data-placement="top"
                                                                    data-custom-class="tooltip-primary"
                                                                    title="This is the actual parametre for tracking conversions in your system. It is sometime called 'trck' or 'clickID' or whatever your system wants.">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                     fill="none" xmlns="https://www.w3.org/2000/svg">
                                                                    <path d="M18 9C18 13.9706 13.9706 18 9 18C4.02944 18 0 13.9706 0 9C0 4.02944 4.02944 0 9 0C13.9706 0 18 4.02944 18 9Z"
                                                                          fill="#4AC4D3"/>
                                                                    <path d="M8.15976 11.4473H9.92308V13H8.15976V11.4473ZM6 7.57891C6.04734 6.55809 6.43984 5.83456 7.17752 5.40833C7.643 5.13611 8.21499 5 8.89349 5C9.78501 5 10.5247 5.19342 11.1124 5.58026C11.7041 5.96709 12 6.54018 12 7.29953C12 7.76517 11.8718 8.15738 11.6154 8.47616C11.4655 8.66958 11.1775 8.91672 10.7515 9.2176L10.3314 9.5131C10.1026 9.67428 9.95069 9.86232 9.87574 10.0772C9.8284 10.2133 9.80276 10.4247 9.79882 10.7112H8.20118C8.22485 10.1059 8.28797 9.68861 8.39053 9.45937C8.4931 9.22655 8.7574 8.9597 9.18343 8.65883L9.61539 8.35259C9.7574 8.25588 9.87179 8.15021 9.95858 8.03559C10.1164 7.83859 10.1953 7.62189 10.1953 7.38549C10.1953 7.11328 10.1065 6.86613 9.92899 6.64406C9.75542 6.4184 9.4359 6.30557 8.97041 6.30557C8.51282 6.30557 8.18738 6.44347 7.99408 6.71927C7.80473 6.99507 7.71006 7.28162 7.71006 7.57891H6Z"
                                                                          fill="white"/>

                                                            </svg></span></label>
                                                        <input type="text" name="Campaign"
                                                               placeholder="example:conversion "
                                                               id="clickid_parameter_name" readonly disabled>
                                                        <p class="error c_clickid_parameter_name_erro"></p>
                                                    </div>

                                                    <div class="input_filed">
                                                        <label>Please specify the value of your conversion
                                                            <span class="js-btn-tooltip" data-toggle="tooltip"
                                                                  data-placement="top"
                                                                  data-custom-class="tooltip-primary"
                                                                  title="This is not a mandatory field (if you ignore it, we will count conversions but will not be able to give you a recommended bid to buy more traffic). You can enter here the value of your conversion (21 in case your conversion is valued at 21$ for example) OR you can enter the variable name used by your system. ">
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                     fill="none" xmlns="https://www.w3.org/2000/svg">
                                                                <path d="M18 9C18 13.9706 13.9706 18 9 18C4.02944 18 0 13.9706 0 9C0 4.02944 4.02944 0 9 0C13.9706 0 18 4.02944 18 9Z"
                                                                      fill="#4AC4D3"/>
                                                                <path d="M8.15976 11.4473H9.92308V13H8.15976V11.4473ZM6 7.57891C6.04734 6.55809 6.43984 5.83456 7.17752 5.40833C7.643 5.13611 8.21499 5 8.89349 5C9.78501 5 10.5247 5.19342 11.1124 5.58026C11.7041 5.96709 12 6.54018 12 7.29953C12 7.76517 11.8718 8.15738 11.6154 8.47616C11.4655 8.66958 11.1775 8.91672 10.7515 9.2176L10.3314 9.5131C10.1026 9.67428 9.95069 9.86232 9.87574 10.0772C9.8284 10.2133 9.80276 10.4247 9.79882 10.7112H8.20118C8.22485 10.1059 8.28797 9.68861 8.39053 9.45937C8.4931 9.22655 8.7574 8.9597 9.18343 8.65883L9.61539 8.35259C9.7574 8.25588 9.87179 8.15021 9.95858 8.03559C10.1164 7.83859 10.1953 7.62189 10.1953 7.38549C10.1953 7.11328 10.1065 6.86613 9.92899 6.64406C9.75542 6.4184 9.4359 6.30557 8.97041 6.30557C8.51282 6.30557 8.18738 6.44347 7.99408 6.71927C7.80473 6.99507 7.71006 7.28162 7.71006 7.57891H6Z"
                                                                      fill="white"/>
                                                                </svg>
                                                            </span>
                                                        </label>
                                                        <input type="text" name="Campaign"
                                                               placeholder="OPTIONAL - example: value={payout}"
                                                               id="conversion_value_url" readonly disabled>
                                                    </div>

                                                    <div class="input_filed">
                                                        <label>Conversion postback url: <span class="js-btn-tooltip"
                                                                                              data-toggle="tooltip"
                                                                                              data-placement="top"
                                                                                              data-custom-class="tooltip-primary"
                                                                                              title="This is the URL you should set up on your system to send the clickid back to"><svg
                                                                        width="18" height="18" viewBox="0 0 18 18"
                                                                        fill="none" xmlns="https://www.w3.org/2000/svg">

                                                                    <path d="M18 9C18 13.9706 13.9706 18 9 18C4.02944 18 0 13.9706 0 9C0 4.02944 4.02944 0 9 0C13.9706 0 18 4.02944 18 9Z"
                                                                          fill="#4AC4D3"/>
                                                                    <path d="M8.15976 11.4473H9.92308V13H8.15976V11.4473ZM6 7.57891C6.04734 6.55809 6.43984 5.83456 7.17752 5.40833C7.643 5.13611 8.21499 5 8.89349 5C9.78501 5 10.5247 5.19342 11.1124 5.58026C11.7041 5.96709 12 6.54018 12 7.29953C12 7.76517 11.8718 8.15738 11.6154 8.47616C11.4655 8.66958 11.1775 8.91672 10.7515 9.2176L10.3314 9.5131C10.1026 9.67428 9.95069 9.86232 9.87574 10.0772C9.8284 10.2133 9.80276 10.4247 9.79882 10.7112H8.20118C8.22485 10.1059 8.28797 9.68861 8.39053 9.45937C8.4931 9.22655 8.7574 8.9597 9.18343 8.65883L9.61539 8.35259C9.7574 8.25588 9.87179 8.15021 9.95858 8.03559C10.1164 7.83859 10.1953 7.62189 10.1953 7.38549C10.1953 7.11328 10.1065 6.86613 9.92899 6.64406C9.75542 6.4184 9.4359 6.30557 8.97041 6.30557C8.51282 6.30557 8.18738 6.44347 7.99408 6.71927C7.80473 6.99507 7.71006 7.28162 7.71006 7.57891H6Z"
                                                                          fill="white"/>

                                                            </svg></span></label>
                                                        <div class="conversion d-flex align-items-center"
                                                             style="position: relative;">
                                                            <!-- <textarea id="xml_url_final" name="Campaign" placeholder="https://xml.yeesshh.com/conversion?[clickid][value]" class="campaing_url_withoutheight" row="1" style="margin-right:15px"></textarea> -->
                                                            <textarea id="xml_url_final" name="Campaign"
                                                                      class="campaing_url_withoutheight" row="1"
                                                                      style="margin-right:15px"></textarea>
                                                            <a href="#" class="yellow_btn bg_yellow"
                                                               id="postbackurlcopy">Copy</a>
                                                            <a href="#" class="yellow_btn bg_yellow disable"
                                                               style="margin-left: 15px;">Test</a>
                                                        </div>
                                                    </div>

                                                    <div class="steps_btn">
                                                        <button data-feed="" class="fourth_step_process_back">Back
                                                        </button>
                                                        <button data-feed="" class="fourth_step_process">CONFIRM
                                                        </button>
                                                    </div>

                                                </div><!--campaign_form-->
                                            </div>
                                        </div>
                                    </div>
                                    <!--CampaignFour End-->
                                    <!--CampaignFive Start-->

                                    <!--
                                        <div class="campaign_step_five disable">
                                            <div class="card-header collapsed" data-toggle="collapse" data-parent="#accordion" href="#CampaignFive">
                                                <a class="card-title">
                                                    <h5>Review & Complete</h5>
                                                    <svg width="27" height="15" viewBox="0 0 27 15" fill="none" xmlns="https://www.w3.org/2000/svg">
                                                        <path d="M25.0527 0.511251C24.446 -0.0776151 23.4812 -0.0776151 22.8745 0.511251L14.5796 8.56303C13.9729 9.15189 13.0081 9.15189 12.4014 8.56303L4.10651 0.511251C3.49986 -0.0776148 2.535 -0.077616 1.92835 0.51125L1.35564 1.06717C0.722925 1.68134 0.722925 2.69693 1.35564 3.3111L12.4014 14.0331C13.0081 14.622 13.9729 14.622 14.5796 14.0331L25.6254 3.3111C26.2581 2.69693 26.2581 1.68134 25.6254 1.06717L25.0527 0.511251Z" fill="black"/>
                                                    </svg>
                                                </a>
                                            </div>
                                            <div id="CampaignFive" class="collapse" data-parent="#accordion" >
                                                <div class="card-body">
                                                    <div class="campaign_form">
                                                        <div class="review_conf">
                                                            <div class="review_comp_name">
                                                                <p>Copy_PopIpCreative PopupCreative aln.adsatelite.club</p>
                                                            </div>
                                                            <div class="review_comp_detl d-flex">
                                                                <ul class="comp_conf">
                                                                    <li>Betting WW</li>
                                                                    <li>CPM:  0.20$</li>
                                                                </ul>
                                                                <div class="edit_campn">
                                                                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="https://www.w3.org/2000/svg">
                                                                    <g clip-path="url(#clip0_256_2846)">
                                                                    <path d="M6.12227 2.61719H2.53097C2.25883 2.61719 1.99785 2.72529 1.80542 2.91772C1.61299 3.11015 1.50488 3.37114 1.50488 3.64327V10.8259C1.50488 11.098 1.61299 11.359 1.80542 11.5514C1.99785 11.7439 2.25883 11.852 2.53097 11.852H9.71358C9.98571 11.852 10.2467 11.7439 10.4391 11.5514C10.6316 11.359 10.7397 11.098 10.7397 10.8259V7.23458" stroke="#47454A" stroke-width="1.02609" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    <path d="M9.96996 1.84757C10.1741 1.64347 10.4509 1.52881 10.7395 1.52881C11.0282 1.52881 11.305 1.64347 11.5091 1.84757C11.7132 2.05167 11.8279 2.3285 11.8279 2.61714C11.8279 2.90578 11.7132 3.1826 11.5091 3.3867L6.63518 8.26062L4.58301 8.77366L5.09605 6.72149L9.96996 1.84757Z" stroke="#47454A" stroke-width="1.02609" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    </g>
                                                                    <defs>
                                                                    <clipPath id="clip0_256_2846">
                                                                    <rect width="12.313" height="12.313" fill="white" transform="translate(0.478516 0.564941)"/>
                                                                    </clipPath>
                                                                    </defs>
                                                                    </svg>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="steps_btn">
                                                            <button data-feed = "" class="final_step_process">CONFIRM</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    -->
                                    <!--CampaignFive End-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="campaign_right_content">
                            <h3 class="text-center">Click here to toggle Mobile & Desktop Volumes</h3>
                            <p class="text-center">Data available for the last 2 days</p>
                            <p class="text-center">Listing is ranked from biggest to smallest in bussiness size</p>
                            <div class="traffic_device">
                                <ul class="nav nav-tabs d-flex justify-content-center align-items-center">
                                    <li><a data-toggle="tab" href="#mobile_table" class="active">
                                            <svg width="22" height="34" viewBox="0 0 22 34" fill="none"
                                                 xmlns="https://www.w3.org/2000/svg">
                                                <g clip-path="url(#clip0)">
                                                    <path d="M21.6355 32.8705V30.1996V1.42775C21.6369 1.31427 21.5978 1.20399 21.5254 1.11662C21.5017 1.01011 21.4459 0.913454 21.3654 0.839806C21.2849 0.766159 21.1836 0.719095 21.0755 0.704981C14.3623 -0.186783 7.56247 -0.212539 0.842791 0.62838C0.766107 0.636034 0.691901 0.659862 0.625084 0.698261C0.558266 0.736661 0.500333 0.788767 0.455113 0.851171C0.409893 0.913575 0.37842 0.984866 0.362736 1.06032C0.347052 1.13577 0.347533 1.21367 0.364138 1.28892C0.356462 1.33487 0.356462 1.3818 0.364138 1.42775C0.364138 11.9581 0.364138 22.4885 0.364138 33.0189C0.363076 33.085 0.375703 33.1505 0.401241 33.2115C0.426779 33.2724 0.464701 33.3275 0.512549 33.3731C0.512549 33.5 0.562956 33.6218 0.652721 33.7115C0.742486 33.8013 0.864255 33.8517 0.991202 33.8517L11.804 33.8996C14.9343 33.8996 18.1461 34.1341 21.2286 33.4688H21.3004C21.3644 33.4562 21.4249 33.4299 21.4777 33.3916C21.5306 33.3533 21.5745 33.304 21.6063 33.2471C21.6382 33.1902 21.6573 33.1271 21.6623 33.062C21.6674 32.997 21.6582 32.9316 21.6355 32.8705ZM20.6255 1.63836V2.75839C20.5778 2.88653 20.5778 3.02755 20.6255 3.15568C20.6255 3.63434 20.6255 4.11299 20.6255 4.59164C20.5609 4.5622 20.4907 4.54748 20.4197 4.54855H1.33103C1.33103 3.56253 1.33103 2.58129 1.33103 1.59527C7.74019 0.822204 14.2199 0.836684 20.6255 1.63836ZM20.6255 32.6168C17.5286 33.2247 14.2642 32.9614 11.129 32.9471L1.33103 32.904V29.2423C7.74601 28.5737 14.2139 28.5898 20.6255 29.2901V32.6168ZM1.33103 28.2515V5.4963H20.4197C20.4907 5.49738 20.5609 5.48265 20.6255 5.45321V28.2754C14.2193 27.5867 7.75812 27.5787 1.35019 28.2515H1.33103Z"
                                                          fill="#65C4D5"></path>
                                                    <path d="M9.59999 2.3269L7.99646 2.37476C7.86507 2.37476 7.73909 2.42696 7.64618 2.51987C7.55327 2.61277 7.5011 2.73876 7.5011 2.87015C7.5011 3.00154 7.55327 3.12756 7.64618 3.22046C7.73909 3.31337 7.86507 3.36557 7.99646 3.36557L9.59999 3.31769C9.73138 3.31769 9.85737 3.26552 9.95028 3.17261C10.0432 3.0797 10.0954 2.95369 10.0954 2.8223C10.0954 2.69091 10.0432 2.56489 9.95028 2.47198C9.85737 2.37908 9.73138 2.3269 9.59999 2.3269Z"
                                                          fill="#65C4D5"></path>
                                                    <path d="M14.0084 2.30762H12.4049C12.2741 2.30762 12.1487 2.35957 12.0562 2.45203C11.9638 2.54448 11.9119 2.66989 11.9119 2.80064C11.9119 2.9314 11.9638 3.0568 12.0562 3.14926C12.1487 3.24172 12.2741 3.29364 12.4049 3.29364H14.0084C14.1391 3.29364 14.2645 3.24172 14.357 3.14926C14.4494 3.0568 14.5014 2.9314 14.5014 2.80064C14.5014 2.66989 14.4494 2.54448 14.357 2.45203C14.2645 2.35957 14.1391 2.30762 14.0084 2.30762Z"
                                                          fill="#65C4D5"></path>
                                                    <path d="M11.0024 29.6148C10.8437 29.5302 10.667 29.4848 10.4872 29.4823C10.3074 29.4798 10.1295 29.5202 9.96846 29.6003C9.8074 29.6803 9.66782 29.7977 9.56127 29.9426C9.45471 30.0875 9.3843 30.2557 9.35589 30.4333C9.32808 30.817 9.44753 31.1969 9.68993 31.4956C9.93232 31.7944 10.2794 31.9896 10.6606 32.0414C11.0418 32.0932 11.4285 31.9979 11.7418 31.7747C12.0552 31.5516 12.2718 31.2174 12.3475 30.8402C12.3659 30.664 12.3427 30.4861 12.2797 30.3206C12.2167 30.1551 12.1156 30.0067 11.9847 29.8875C11.8538 29.7682 11.6967 29.6814 11.5261 29.634C11.3554 29.5867 11.1761 29.5801 11.0024 29.6148ZM11.3518 30.8114C11.2752 31.0364 10.9881 31.0891 10.7871 31.0556C10.6807 31.0548 10.5773 31.0207 10.4914 30.958C10.4055 30.8953 10.3415 30.8072 10.3084 30.7061C10.2749 30.5195 10.3946 30.3998 10.5525 30.5147C10.6256 30.5699 10.7145 30.6001 10.8062 30.6008C10.8536 30.6221 10.905 30.6331 10.957 30.6331C11.0089 30.6331 11.0603 30.6221 11.1077 30.6008C11.2944 30.5482 11.4141 30.6248 11.3518 30.8114Z"
                                                          fill="#65C4D5"></path>
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0">
                                                        <rect width="21.324" height="33.97" fill="white"
                                                              transform="translate(0.338013 0.0148926)"></rect>
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                            <span>Rates Mobile</span>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="move_arrow">
                                            <a href="#" class="move_arrow_left"><i
                                                        class="ionicons ion-chevron-left"></i></a>
                                            <a href="#" class="move_arrow_right"><i
                                                        class="ionicons ion-chevron-right"></i></a>
                                        </div>
                                    </li>
                                    <li><a data-toggle="tab" href="#desktop_table">
                                            <svg width="35" height="36" viewBox="0 0 35 36" fill="none"
                                                 xmlns="https://www.w3.org/2000/svg">
                                                <g clip-path="url(#clip0_5_4632)">
                                                    <path d="M19.1499 22.8124C19.0323 22.4993 18.8142 22.2343 18.53 22.0591C18.2459 21.8839 17.9118 21.8083 17.5802 21.8444C17.5106 21.7579 17.4124 21.6993 17.3034 21.6793C17.1944 21.6592 17.0818 21.679 16.9861 21.7351C16.629 21.9295 16.3539 22.2469 16.2117 22.6289C16.0694 23.0108 16.0696 23.4314 16.2121 23.8132C16.3718 24.1873 16.6644 24.4885 17.0331 24.6583C17.4018 24.8281 17.8202 24.8543 18.207 24.7319C18.5771 24.591 18.8801 24.3146 19.0551 23.9584C19.23 23.6022 19.264 23.1927 19.1499 22.8124V22.8124ZM17.8473 23.8241C17.7008 23.8551 17.5481 23.8352 17.4144 23.7677C17.2807 23.7001 17.1738 23.5888 17.1115 23.4522C17.0787 23.3629 17.0666 23.2673 17.076 23.1725C17.0855 23.0778 17.1162 22.9864 17.166 22.9054C17.2159 22.9267 17.2697 22.9377 17.324 22.9377C17.3784 22.9377 17.4321 22.9267 17.4821 22.9054C17.5448 22.8569 17.618 22.8237 17.6957 22.8084C17.7734 22.793 17.8536 22.796 17.93 22.817C18.0064 22.8381 18.077 22.8766 18.136 22.9296C18.1951 22.9825 18.2411 23.0485 18.2704 23.1224C18.2998 23.1962 18.3117 23.2758 18.3052 23.355C18.2986 23.4342 18.2739 23.5109 18.2329 23.5789C18.1919 23.6469 18.1357 23.7044 18.0688 23.747C18.0019 23.7895 17.9261 23.8159 17.8473 23.8241V23.8241Z"
                                                          fill="#65C4D5"></path>
                                                    <path d="M34.4331 1.46792C34.4748 1.39444 34.4966 1.31131 34.4965 1.22676C34.4965 1.14222 34.4745 1.05914 34.4327 0.985737C34.3909 0.91233 34.3307 0.851122 34.2582 0.808129C34.1856 0.765137 34.1032 0.74186 34.0189 0.740571H33.9371L17.5149 0.647612C12.0644 0.647612 6.54854 0.259318 1.16348 0.806193C1.09089 0.817356 1.02131 0.843104 0.958891 0.881929C0.89647 0.920755 0.84246 0.971861 0.800207 1.03213C0.757955 1.0924 0.7283 1.1606 0.712981 1.23267C0.697662 1.30474 0.697051 1.37918 0.711118 1.4515C0.693237 1.50811 0.684021 1.56712 0.683839 1.62651L0.765609 20.4281C0.717772 20.5112 0.692555 20.6055 0.692555 20.7015C0.692555 20.7975 0.717772 20.8918 0.765609 20.9749C0.765609 22.5718 0.765609 24.1741 0.765609 25.771C0.76463 25.8444 0.779481 25.9172 0.809189 25.9843C0.553017 26.2796 0.656563 26.8484 1.1362 26.7991C4.01368 26.5408 6.9033 26.4441 9.79154 26.5093C8.23153 28.2569 7.08559 30.3358 6.4395 32.5906C6.36476 32.6265 6.30396 32.6862 6.26651 32.7603C6.22905 32.8345 6.2171 32.919 6.23244 33.0007L6.43411 35.046C6.45444 35.1875 6.52909 35.3153 6.64216 35.4021C6.75523 35.489 6.89772 35.5281 7.0391 35.5109L28.0125 35.3906C28.0806 35.4569 28.1666 35.5018 28.2599 35.5196C28.3531 35.5373 28.4496 35.5273 28.5372 35.4906C28.6249 35.4539 28.6998 35.3922 28.7528 35.3132C28.8058 35.2342 28.8346 35.1413 28.8355 35.046L28.7701 32.8585C28.7987 32.7598 28.7968 32.6547 28.7647 32.5571C28.7326 32.4595 28.6717 32.3739 28.5902 32.3117C28.2047 30.2267 27.2628 28.2857 25.865 26.6952L34.0407 26.7445C34.1524 26.7471 34.2611 26.7081 34.3459 26.6351C34.4458 26.6121 34.5344 26.5545 34.5962 26.4725C34.6579 26.3905 34.689 26.2893 34.6838 26.1866L34.4331 1.46792ZM1.63767 1.73589C6.88102 1.26011 12.2552 1.59369 17.5149 1.62103L33.4629 1.71399C33.5174 7.83899 33.5737 13.9658 33.6319 20.0945L17.5149 20.0015C12.2824 20.0015 6.94098 19.6406 1.70853 20.1054L1.63767 1.73589ZM7.36611 34.5156C7.32251 34.1109 7.28437 33.7117 7.24622 33.307L27.8108 33.1921L27.8489 34.3952L7.36611 34.5156ZM24.7149 26.8593C26.1615 28.3306 27.1582 30.1864 27.5873 32.2077L7.53504 32.3171C8.19796 30.2513 9.31566 28.3617 10.8053 26.7882C10.8833 26.7135 10.93 26.6118 10.9361 26.5038C13.1163 26.5421 15.2965 26.6023 17.4767 26.6187L24.5623 26.657C24.5951 26.7395 24.6475 26.8126 24.7149 26.8702V26.8593ZM17.5149 25.6398C12.2933 25.607 6.9573 25.2788 1.74665 25.7382C1.74665 24.1851 1.74665 22.6265 1.74665 21.0734C6.9682 20.6085 12.3042 20.9421 17.553 20.9695L33.681 21.0624C33.681 22.6156 33.7082 24.1742 33.7191 25.7273L17.5149 25.6398Z"
                                                          fill="#65C4D5"></path>
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_5_4632">
                                                        <rect width="34" height="35" fill="white"
                                                              transform="translate(0.661987 0.5)"></rect>
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                            <span>Rates Desktop</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="campaign_table tab-content">
                                <div id="mobile_table" class="table_desing tab-pane active">
                                    <table>
                                        <thead>
                                        <tr>
                                            <th>GEO</th>
                                            <th>OS</th>
                                            <th>Carrier</th>
                                            <th>Clicks/day</th>
                                            <th>Bids (CPM)</th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>

                                <div id="desktop_table" class="table_desing tab-pane">
                                    <table>
                                        <thead>
                                        <tr>
                                            <th>GEO</th>
                                            <th>OS</th>
                                            <th>Carrier</th>
                                            <th>Clicks/day</th>
                                            <th>Bids (CPM)</th>
                                        </tr>
                                        </thead>
                                        <tbody>


                                        </tbody>
                                    </table>
                                </div>
                            </div><!--campaign_table-->
                        </div><!--campaign_right_content-->
                    </div>
                </div><!--row-->
                <div class="success_section">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <div class="successfully">
                                <svg width="395" height="339" viewBox="0 0 395 339" fill="none"
                                     xmlns="https://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M114.35 228.018C61.2205 240.403 30.823 223.11 23.1571 176.141C11.6583 105.686 50.6111 31.6687 104.058 24.5732C157.505 17.4778 179.974 37.7177 217.539 63.1342C255.104 88.5507 363.981 148.354 376.351 158.503C388.721 168.653 415.188 208.314 362.249 233.436C326.957 250.184 283.052 247.03 230.536 223.974C212.074 215.902 195.262 211.631 180.1 211.159C164.938 210.688 143.021 216.307 114.35 228.018Z"
                                          fill="#4AC4D3"/>
                                    <path d="M174.91 138.571C179.685 141.688 181.605 145.72 180.67 150.667C176.198 157.371 173.961 163.176 173.961 168.083C173.961 172.989 173.625 179.372 172.952 187.23L135.78 188.015L135.702 187.968C134.708 187.987 133.732 188.002 132.772 188.015C124.499 188.122 117.159 189.218 116.813 189.272C114.104 189.692 109.222 184.667 107.868 182.964C105.691 180.228 104.656 176.99 104.196 173.466C103.762 170.142 104.374 167.052 105.576 164.09C106.98 160.628 109.178 157.633 111.964 154.994C115.02 152.193 118.31 149.906 121.999 148.22C122.142 148.155 124.79 146.851 124.917 146.868C125.002 146.88 129.234 148.236 135.12 150.986C141.801 146.237 149.027 141.212 156.799 135.911C164.098 134.568 170.134 135.454 174.91 138.571Z"
                                          fill="white"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M126.812 219.468C132.656 220.672 136.18 218.378 137.382 212.588C139.186 203.902 128.289 205.454 124.955 200.984C121.62 196.514 129.017 195.618 137.382 198.301C145.755 197.934 148.172 198.413 148.653 196.104C149.134 193.795 144.772 192.34 133.12 192.721C121.468 193.102 123.182 193.118 124.068 202.853C124.659 209.343 125.574 214.881 126.812 219.468Z"
                                          fill="white"/>
                                    <path d="M272.07 238.018C267.578 234.302 264.414 231.965 262.718 230.47C258.668 226.901 254.52 223.444 250.434 219.915C249.594 219.19 248.778 218.409 248.087 217.545C247.22 216.46 247.418 215.712 248.787 215.184C249.868 214.767 251.049 214.575 252.202 214.391C255.642 213.841 259.088 213.327 262.536 212.833C264.051 212.616 265.579 212.489 267.098 212.3C267.369 212.266 267.628 212.131 267.893 212.042C267.762 211.828 267.661 211.586 267.494 211.406C266.163 209.969 264.821 208.543 263.481 207.115C263.363 206.99 263.238 206.871 263.116 206.749C263.306 206.703 263.495 206.641 263.688 206.613C267.218 206.092 270.748 205.567 274.28 205.059C276.6 204.726 278.918 204.38 281.245 204.107C283.626 203.827 286.014 203.6 288.403 203.403C290.54 203.226 292.685 203.152 294.822 202.974C296.191 202.86 297.547 202.59 298.916 202.48C300.627 202.341 302.348 202.319 304.061 202.202C306.202 202.055 308.338 201.84 310.478 201.697C312.278 201.577 314.083 201.544 315.882 201.423C317.334 201.325 318.778 201.111 320.23 201.023C321.648 200.937 323.073 200.947 324.494 200.913C328.175 200.827 331.856 200.722 335.537 200.661C337.79 200.624 340.061 200.484 342.289 200.724C343.45 200.849 344.777 201.449 345.605 202.267C347.697 204.332 349.552 206.639 351.496 208.854C352.688 210.212 353.882 211.569 355.056 212.943C357.529 215.839 359.983 218.752 362.458 221.647C363.226 222.546 364.049 223.399 364.821 224.295C365.042 224.553 365.172 224.889 365.343 225.189C365.1 224.989 364.375 224.369 364.616 224.588C388.489 246.307 287.951 250.925 272.07 238.018Z"
                                          fill="white"/>
                                    <path d="M0.123871 157.765C0.205258 155.529 0.274448 153.292 0.361278 151.056C0.389332 150.334 0.471044 149.613 0.515647 148.891C0.886013 142.896 1.59832 136.939 3.1326 131.127C4.35696 126.488 5.97365 121.977 7.93859 117.57C10.18 112.544 12.905 107.817 16.0448 103.323C17.6445 101.033 19.3917 98.8262 21.2508 96.7391C23.4875 94.228 25.7856 91.7417 28.2923 89.5052C31.1541 86.9519 34.2295 84.6248 37.3179 82.3409C38.0055 81.8324 39.2211 81.5845 40.0416 81.7968C41.4826 82.1697 41.691 83.4222 40.5887 84.3788C38.0861 86.5508 36.8951 89.3236 36.7117 92.5439C36.6104 94.3226 36.777 96.1163 36.6783 97.8953C36.3528 103.76 38.0653 109.158 40.6014 114.307C43.026 119.231 46.5564 123.285 51.6222 125.653C54.5289 127.013 57.6373 127.966 60.6984 128.972C63.3573 129.845 66.0817 130.519 68.769 131.309C71.4052 132.084 74.002 132.787 76.7953 131.856C78.2282 131.378 79.3033 132.66 78.7546 134.048C76.6796 139.3 74.9115 144.751 71.2665 149.179C69.0801 151.835 66.5505 154.293 63.8445 156.426C59.8718 159.557 55.3038 161.789 50.7411 163.988C46.2906 166.133 41.9405 168.485 37.4704 170.587C32.4346 172.955 27.3314 175.184 22.2248 177.398C18.105 179.185 13.9459 180.884 9.78274 182.569C8.78725 182.972 7.72091 183.254 6.65998 183.43C5.59697 183.606 3.26165 181.939 2.84445 180.838C1.78573 178.042 1.06606 175.167 0.768861 172.187C0.587992 170.374 0.344542 168.567 0.0646024 166.757C1.30828e-08 166.628 -1.74437e-08 166.5 0.0646016 166.307C0.172271 163.827 0.217428 161.411 0.247426 158.995C0.248252 158.929 0.0861349 158.861 0 158.793C0 158.493 0 158.194 0 157.83C0.0430586 157.765 0.123815 157.767 0.123871 157.765Z"
                                          fill="white"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M172.508 187.15L250.735 185.157H253.944C258.622 188.641 263.754 190.143 269.341 189.662C277.721 188.94 285.12 179.691 286.848 166.796C287.103 165.79 287.72 165.549 288.701 166.071C289.781 168.176 291.697 169.094 294.449 168.826C295.643 168.697 296.308 168.976 296.983 170.273C297.657 171.57 301.223 173.201 303.458 171.892C305.694 170.583 315.999 153.891 315.999 151.082C315.999 148.274 316.577 142.14 317.032 141.743C317.487 141.347 318.342 141.669 320.003 141.143C321.664 140.616 323.085 141.14 328.41 127.162C333.735 113.183 341.883 92.2873 342.751 77.6553C343.618 63.0233 333.283 68.1948 328.41 74.3007C323.538 80.4065 309.955 96.1281 297.383 104.666C295.845 105.814 294.589 106.355 293.616 106.286C293.033 102.652 290.643 101.298 286.448 102.224C284.817 102.517 283.483 101.228 282.445 98.3573C279.755 83.4525 273.623 72.6675 264.05 66.0021C249.689 56.0041 225.22 50.2905 219.332 71.1949C215.407 85.1312 217.767 102.063 226.411 121.989L222.812 125.105C208.65 130.004 197.081 136.051 188.104 143.248C174.64 154.042 174.382 164.572 173.668 173.257C173.191 179.047 172.805 183.678 172.508 187.15Z"
                                          fill="white"/>
                                    <path d="M143.561 126.963C143.681 125.831 143.735 124.691 143.866 123.56C143.873 123.499 144.448 123.369 144.613 123.483C146.153 124.541 147.676 125.625 149.168 126.749C149.572 127.054 149.604 127.356 149.788 126.559C150.074 125.313 151.847 124.965 152.909 125.851C155.343 127.881 156.572 130.611 157.463 133.58C158.235 136.155 157.929 138.773 158.004 141.374C158.053 143.044 159.617 144.304 161.258 144.371C162.472 144.421 163.748 144.953 164.84 145.555C167.482 147.013 169.181 149.312 170.016 152.208C170.915 155.327 170.078 158.104 168.27 160.695C166.626 163.052 165.129 165.521 162.743 167.249C161.423 168.205 159.902 168.999 158.869 170.206C157.759 171.503 156.485 172.348 154.974 172.931C151.252 174.368 147.184 172.505 145.362 169.401C143.436 165.306 136.564 168.643 133.901 162.602C132.558 160.608 132.034 158.937 132.324 158.77C132.678 158.566 132.189 158.05 131.563 157.392C128.828 154.52 126.399 151.409 124.737 147.767C124.475 147.192 124.205 146.599 124.09 145.986C124.019 145.609 124.124 145.071 124.369 144.811C124.522 144.648 125.134 144.765 125.443 144.934C125.906 145.187 126.273 145.611 126.701 145.936C127.43 146.491 127.835 146.255 127.638 145.39C127.076 142.933 127.592 140.601 128.457 138.347C128.923 137.131 129.681 136.022 130.385 134.914C130.452 134.809 131.128 134.968 131.423 135.159C131.969 135.512 132.443 135.979 132.946 136.398C132.98 135.727 132.991 135.053 133.056 134.385C133.096 133.988 133.193 133.59 133.314 133.208C133.917 131.295 134.241 131.198 135.838 132.398C136.052 132.559 136.308 132.664 136.545 132.794C136.578 132.551 136.621 132.308 136.641 132.063C136.817 129.96 136.396 128.052 134.859 126.491C134.841 126.472 135.174 125.924 135.366 125.908C137.581 125.734 139.796 125.643 141.821 126.826C142.235 127.068 142.649 127.311 143.126 127.618C143.319 127.443 143.534 127.213 143.561 126.963Z"
                                          fill="white"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M176.398 49.6081C169.858 55.0282 166.892 62.875 167.501 73.1486C168.413 88.559 186.341 99.538 195.012 94.8909C203.684 90.2439 213.259 83.4742 214.403 69.0645C214.888 82.7764 216.326 89.4499 197.838 99.394C179.351 109.338 160.024 93.9083 157.228 87.5485C154.433 81.1888 147.703 67.1491 161.362 50.8612C163.231 48.707 168.243 48.2893 176.398 49.6081Z"
                                          fill="white"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M332.214 229.914C333.796 229.741 335.254 229.602 336.7 229.387C339.986 228.899 343.265 228.363 346.549 227.869C348.504 227.575 350.488 227.432 352.416 227.016C353.768 226.724 354.993 226.914 356.238 227.324C356.438 227.39 356.591 227.598 356.767 227.741C356.556 227.858 356.356 228.054 356.134 228.081C353.246 228.446 350.35 228.75 347.467 229.144C344.567 229.54 341.681 230.042 338.784 230.457C336.765 230.745 334.734 230.95 332.712 231.22C331.658 231.361 330.616 231.588 329.562 231.728C328.069 231.927 326.568 232.059 325.077 232.26C323.326 232.496 321.584 232.789 319.834 233.031C318.428 233.225 317.014 233.367 315.607 233.559C313.815 233.804 312.028 234.082 310.237 234.333C308.915 234.518 307.591 234.686 306.267 234.855C304.873 235.033 303.474 235.172 302.086 235.387C301.245 235.518 300.472 235.512 300.223 234.545C299.995 233.663 300.445 232.973 301.304 232.782C302.48 232.522 303.687 232.379 304.888 232.266C306.314 232.131 307.747 232.074 309.178 231.997C310.939 231.902 312.703 231.853 314.462 231.726C316.334 231.591 318.2 231.376 320.07 231.217C322.269 231.031 324.473 230.895 326.669 230.683C327.811 230.573 328.941 230.342 330.078 230.176C330.746 230.078 331.416 230.001 332.214 229.914Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M297.899 217.731C299.481 217.646 300.937 217.585 302.387 217.468C303.929 217.343 305.463 217.135 307.004 217.016C308.735 216.882 310.471 216.827 312.202 216.698C314.165 216.552 316.124 216.346 318.087 216.196C319.538 216.084 320.995 216.044 322.446 215.928C324.266 215.782 326.081 215.572 327.901 215.426C329.352 215.31 330.809 215.273 332.261 215.158C334.178 215.004 336.09 214.719 338.009 214.655C340.199 214.581 342.398 213.9 344.587 214.655C344.847 214.745 345.084 214.903 345.332 215.03C345.096 215.074 344.862 215.136 344.625 215.161C342.964 215.337 341.301 215.487 339.643 215.682C337.629 215.918 335.623 216.228 333.606 216.434C332.131 216.585 330.64 216.574 329.163 216.715C327.139 216.908 325.124 217.199 323.1 217.402C321.631 217.55 320.154 217.612 318.682 217.734C316.763 217.893 314.845 218.068 312.927 218.247C311.179 218.41 309.432 218.573 307.687 218.762C305.459 219.004 303.237 219.3 301.007 219.521C298.891 219.73 296.766 219.846 294.65 220.051C293.178 220.193 291.717 220.464 290.244 220.579C289.669 220.624 289.028 220.5 288.501 220.266C288.123 220.098 287.886 219.62 287.586 219.28C287.967 219.02 288.329 218.571 288.731 218.533C291.173 218.299 293.625 218.168 296.072 217.982C296.641 217.939 297.204 217.817 297.899 217.731Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M163.312 250.119C163.179 250.226 163.11 250.307 163.043 250.305C162.439 250.287 161.835 250.255 161.23 250.227C161.808 249.829 162.335 249.217 162.97 249.071C165.472 248.498 167.726 247.488 169.814 245.998C172.541 244.051 174.225 241.498 174.838 238.236C174.933 237.734 174.791 237.508 174.185 237.512C173.319 237.516 172.452 237.375 171.587 237.277C169.895 237.085 168.548 235.889 168.4 234.463C168.305 233.548 169.678 231.633 170.692 231.138C173.052 229.989 175.674 232.259 176.344 234.224C176.614 235.016 176.743 234.729 177.099 234.403C178.783 232.864 179.335 230.887 179.201 228.717C179.058 226.397 178.036 224.531 176.023 223.225C175.325 222.773 175.058 222.129 175.598 221.307C176.188 220.41 177.824 220.35 178.463 221.142C179.328 222.214 180.086 223.449 180.563 224.734C181.719 227.849 181.423 230.877 179.477 233.664C179.338 233.863 179.224 234.093 179.044 234.249C177.517 235.575 176.694 237.225 176.073 239.169C174.231 244.936 170.005 248.34 164.275 250.045C163.999 250.127 163.677 250.055 163.312 250.119ZM171.105 232.679C169.999 233.334 169.697 235.214 170.744 235.541C171.953 235.919 173.35 235.71 174.666 235.723C174.723 235.723 174.817 235.393 174.835 235.211C175.007 233.443 173.349 232.222 171.105 232.679Z"
                                          fill="#FFB61D"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M317.663 223.369C321.314 223.022 324.833 222.649 328.358 222.338C330.855 222.118 333.362 222.006 335.861 221.801C337.403 221.674 338.939 221.471 340.477 221.288C342.599 221.035 344.721 220.565 346.839 220.589C348.047 220.603 349.451 220.995 350.274 222.219C350.338 222.313 350.41 222.403 350.478 222.495C350.318 222.526 350.148 222.612 350.001 222.581C347.24 221.996 344.523 222.562 341.782 222.815C339.872 222.991 337.93 222.781 336.007 222.868C334.077 222.955 332.154 223.203 330.227 223.367C328.099 223.548 325.968 223.689 323.843 223.899C322.701 224.012 321.574 224.266 320.434 224.401C318.74 224.602 317.037 224.731 315.344 224.934C313.407 225.167 311.467 225.4 309.544 225.72C307.256 226.101 304.99 226.606 302.704 226.998C300.44 227.386 298.172 227.801 295.888 228.002C294.847 228.093 293.746 227.769 292.706 227.502C291.906 227.296 292.088 226.733 292.597 226.363C293.008 226.065 293.512 225.806 294.006 225.729C295.492 225.497 296.993 225.357 298.489 225.189C300.07 225.011 301.649 224.814 303.234 224.675C305.489 224.476 307.751 224.346 310.006 224.14C311.376 224.014 312.736 223.78 314.105 223.636C315.245 223.515 316.391 223.455 317.663 223.369Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M293.454 212.627C296.465 212.283 299.346 211.921 302.231 211.602C304.106 211.395 305.99 211.276 307.865 211.07C308.961 210.95 310.044 210.724 311.137 210.568C311.887 210.461 312.644 210.401 313.395 210.305C315.695 210.01 317.99 209.674 320.294 209.418C322.637 209.159 324.991 208.999 327.336 208.753C329.483 208.527 331.62 208.175 333.772 208.022C334.544 207.967 335.36 208.286 336.128 208.526C336.383 208.606 336.55 208.971 336.757 209.205C336.463 209.302 336.174 209.464 335.875 209.485C334.201 209.606 332.522 209.666 330.848 209.798C329.081 209.937 327.317 210.119 325.555 210.311C324.204 210.458 322.86 210.663 321.51 210.819C319.891 211.005 318.265 211.132 316.65 211.346C314.279 211.659 311.917 212.036 309.549 212.366C306.984 212.723 304.41 213.019 301.85 213.411C299.64 213.75 297.447 214.205 295.241 214.574C292.341 215.06 289.433 215.498 286.534 215.985C285.475 216.163 284.832 215.56 284.736 214.719C284.649 213.957 285.32 213.679 286.178 213.622C288.43 213.471 290.671 213.146 292.914 212.876C293.059 212.858 293.188 212.713 293.454 212.627Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M327.097 239.64C324.287 239.991 321.606 240.334 318.927 240.697C317.786 240.851 316.652 241.147 315.512 241.162C315.141 241.166 314.405 240.405 314.462 240.128C314.579 239.565 315.061 238.726 315.502 238.65C317.379 238.324 319.296 238.241 321.198 238.057C322.913 237.89 324.627 237.7 326.342 237.534C328.244 237.349 330.146 237.172 332.049 237.007C334.181 236.822 336.313 236.641 338.446 236.482C339.907 236.372 341.373 236.33 342.833 236.207C344.551 236.062 346.262 235.842 347.979 235.693C349.353 235.574 350.734 235.545 352.107 235.415C353.523 235.28 354.932 235.07 356.345 234.9C356.515 234.879 356.702 234.856 356.861 234.904C357.407 235.072 357.943 235.271 358.483 235.458C358.007 235.622 357.542 235.872 357.054 235.937C354.161 236.317 351.262 236.643 348.367 237.008C346.441 237.252 344.523 237.557 342.596 237.788C340.827 237.999 339.048 238.121 337.28 238.333C336.348 238.444 335.436 238.719 334.504 238.822C332.522 239.04 330.531 239.187 328.546 239.383C328.102 239.426 327.666 239.552 327.097 239.64Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M111.964 154.994C115.02 152.193 118.31 149.906 121.999 148.22C122.142 148.155 122.289 147.996 122.416 148.013C122.97 148.089 123.518 148.214 124.068 148.321C123.67 148.593 123.299 148.924 122.869 149.128C118.601 151.151 114.626 153.605 111.393 157.121C108.25 160.538 105.997 164.373 105.499 169.161C105.042 173.562 105.601 177.678 108.09 181.39C109.427 183.382 111.231 184.869 113.423 185.856C113.597 185.934 113.761 186.035 113.93 186.126C113.734 186.166 113.539 186.213 113.342 186.244C110.633 186.664 109.222 184.667 107.868 182.964C105.691 180.228 104.656 176.99 104.196 173.466C103.762 170.142 104.374 167.052 105.576 164.09C106.98 160.628 109.178 157.633 111.964 154.994Z"
                                          fill="#00160A"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M281.445 211.855C280.985 210.842 281.651 209.72 282.71 209.731C284.519 209.748 286.328 209.869 288.135 209.96C289.519 210.03 290.901 210.121 292.284 210.202C292.451 210.212 292.661 210.16 292.776 210.238C293.161 210.497 293.511 210.803 293.875 211.091C293.525 211.263 293.184 211.559 292.821 211.586C291.7 211.669 290.561 211.75 289.447 211.649C287.475 211.47 285.611 211.913 283.79 212.471C282.798 212.774 282.173 212.458 281.445 211.855Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M20.2123 128.427C19.9544 129.993 19.6688 131.426 19.4485 132.868C19.3089 133.783 19.2777 134.713 19.1781 135.634C19.0155 137.137 18.7296 138.635 18.686 140.141C18.5803 143.787 18.6135 147.437 18.5357 151.084C18.4607 154.601 19.1386 158.006 19.9585 161.394C20.1178 162.053 20.166 162.828 20.5564 163.319C21.1556 164.073 20.5993 164.438 20.1786 164.553C19.7768 164.664 18.9927 164.467 18.8315 164.164C18.39 163.334 18.091 162.396 17.9099 161.467C17.4514 159.114 16.8955 156.756 16.7342 154.376C16.5159 151.155 16.6672 147.911 16.5917 144.678C16.5001 140.76 17.0773 136.913 17.6156 133.05C18.5041 126.674 19.7745 120.389 21.7892 114.27C22.0324 113.531 22.5786 112.818 23.16 112.283C23.8702 111.629 24.9643 112.227 25.1209 113.213C25.306 114.379 24.7744 115.272 24.1332 116.155C22.2031 118.81 21.2382 121.838 20.7284 125.038C20.5552 126.124 20.3843 127.211 20.2123 128.427Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M33.2254 156.229C33.1344 157.03 34.5752 157.99 32.9689 158.293C32.5345 158.375 31.5841 157.506 31.3842 156.918C30.7789 155.136 30.1929 153.295 30.0302 151.443C29.8055 148.885 29.9738 146.296 29.9738 143.721C29.9738 143.422 29.9738 143.123 29.9738 142.824C29.9738 138.769 29.9923 134.714 29.9614 130.659C29.9532 129.584 29.7018 128.508 29.7332 127.437C29.7563 126.649 29.9198 125.803 30.2824 125.105C30.5415 124.607 31.2111 124.054 31.7419 124.011C32.1066 123.981 32.8384 124.749 32.8979 125.219C33.0535 126.447 32.9909 127.712 32.899 128.954C32.8276 129.919 32.4889 130.867 32.4306 131.831C32.2852 134.24 32.2218 136.654 32.144 139.067C32.0434 142.19 31.7588 145.324 31.9334 148.433C32.0776 151.004 32.7738 153.546 33.2254 156.229Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M45.519 151.026C43.0782 147.252 41.2589 143.267 40.1205 138.988C39.8909 138.126 40.0904 137.032 40.414 136.173C40.5694 135.76 41.649 135.296 41.9985 135.48C42.4727 135.73 42.8501 136.556 42.9155 137.174C43.1682 139.561 43.3308 141.923 44.1179 144.245C45.0743 147.067 46.7148 149.422 48.3036 151.841C48.6342 152.345 49.6234 152.842 48.9257 153.481C48.2306 154.118 47.5242 153.38 46.9999 152.795C46.5072 152.246 46.0529 151.66 45.519 151.026Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M56.7205 142.94C55.2525 141.512 53.7827 140.21 52.4684 138.758C51.7848 138.003 51.9129 137.044 52.7346 136.323C53.5539 135.605 54.0666 136.276 54.5386 136.822C56.3244 138.891 58.0853 140.982 59.8476 143.073C59.9475 143.191 60.0532 143.489 60.028 143.507C59.7398 143.707 59.3674 144.074 59.1311 144.002C58.3239 143.755 57.5622 143.35 56.7205 142.94Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M134.055 316.582C137.375 317.413 140.579 318.198 143.741 319.115C144.321 319.284 144.733 319.985 145.223 320.44C144.536 320.483 143.805 320.694 143.169 320.542C139.884 319.755 136.594 318.966 133.363 318.002C130.192 317.057 127.089 315.902 123.959 314.833C123.81 314.782 123.686 314.667 123.542 314.595C122.776 314.212 121.959 313.822 122.563 312.794C123.12 311.845 123.986 311.868 124.844 312.353C126.102 313.064 127.26 313.961 128.57 314.557C130.3 315.344 132.135 315.917 134.055 316.582Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M138.39 306.806C139.739 307.585 141.033 308.278 142.298 309.024C142.566 309.182 142.726 309.532 142.936 309.794C142.488 309.972 141.943 310.415 141.608 310.287C138.924 309.264 136.273 308.151 133.628 307.027C132.175 306.409 130.739 305.746 129.323 305.045C128.53 304.653 127.627 304.242 128.313 303.029C128.742 302.272 129.757 302.084 130.702 302.6C133.24 303.986 135.783 305.361 138.39 306.806Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M130.931 292.423C130.879 290.561 132.073 289.773 133.623 290.693C136.26 292.257 138.829 293.937 141.404 295.602C142.172 296.098 142.898 296.673 143.582 297.281C143.837 297.509 143.919 297.934 144.08 298.27C143.633 298.261 143.125 298.39 142.751 298.221C140.546 297.225 138.364 296.176 136.189 295.113C134.447 294.261 132.727 293.365 130.931 292.423Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M139.868 279.45C142.133 279.48 143.334 280.987 144.628 282.32C144.999 282.703 145.3 283.182 145.523 283.665C145.744 284.145 146.043 284.801 145.429 285.125C145.152 285.272 144.54 284.982 144.17 284.751C143.108 284.089 142.107 283.333 141.049 282.663C140.669 282.422 140.138 282.4 139.78 282.14C139.258 281.76 138.83 281.256 138.361 280.805C138.822 280.353 139.282 279.902 139.868 279.45Z"
                                          fill="#FBB216"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M147.111 242.657C148.98 246.534 150.478 250.534 150.978 254.847C151.246 257.161 151.552 259.472 151.735 261.792C151.902 263.899 152.03 266.019 151.983 268.129C151.927 270.654 151.654 273.173 151.499 275.696C151.391 277.451 151.374 279.212 151.225 280.962C151.016 283.424 150.681 285.876 150.478 288.339C150.324 290.203 150.222 292.078 150.226 293.948C150.23 296.076 150.383 298.203 150.463 300.331C150.554 302.76 150.349 305.242 150.789 307.605C151.448 311.14 152.35 314.663 153.522 318.063C155.245 323.061 158.226 327.405 161.514 331.495C163.545 334.022 165.889 336.264 169.19 337.135C169.232 337.147 169.27 337.544 169.185 337.618C167.967 338.683 166.452 338.25 165.168 338.078C162.297 337.695 159.456 337.017 156.636 336.327C149.469 334.575 142.311 332.78 135.166 330.94C131.685 330.044 128.242 329 124.775 328.047C124.265 327.906 123.607 327.674 123.207 327.87C121.185 328.861 119.624 327.772 118.138 326.765C114.882 324.558 113.035 321.352 112.077 317.586C110.756 312.389 111.818 307.43 113.735 302.624C115 299.455 116.507 296.377 118.022 293.316C119.558 290.208 121.487 287.336 123.826 284.769C124.616 283.901 125.576 283.191 126.434 282.383C127.612 281.275 127.674 279.754 127.771 278.306C127.883 276.627 127.629 274.909 127.87 273.257C128.688 267.644 131.165 262.604 133.77 257.67C135.068 255.21 136.718 252.872 138.549 250.778C139.908 249.224 141.695 247.966 143.8 247.37C144.445 247.187 144.627 247.039 144.146 246.235C143.45 245.069 142.47 243.716 143.702 242.156C145.175 240.681 146.239 240.847 147.111 242.657ZM149.07 254.362C149.019 254.412 148.935 254.456 148.924 254.514C148.829 255.007 148.817 255.528 148.649 255.992C147.904 258.046 147.328 260.198 146.298 262.101C144.231 265.917 141.592 269.354 138.475 272.397C135.757 275.05 133 277.662 130.305 280.338C128.769 281.863 127.188 283.374 125.865 285.077C123.742 287.807 121.512 290.528 119.887 293.554C117.999 297.069 116.584 300.861 115.218 304.625C114.36 306.989 113.778 309.496 113.418 311.988C113.032 314.667 113.548 317.339 114.76 319.78C115.653 321.58 116.91 323.072 118.97 323.72C121.433 324.496 123.852 325.413 126.309 326.208C131.763 327.973 137.197 329.806 142.699 331.407C146.818 332.606 151.019 333.532 155.204 334.488C157.575 335.029 159.986 335.396 162.384 335.808C162.574 335.84 162.808 335.613 163.021 335.506C162.914 335.354 162.821 335.189 162.697 335.052C161.821 334.081 160.845 333.185 160.076 332.136C157.961 329.249 155.642 326.457 153.93 323.338C150.892 317.803 148.855 311.868 148.399 305.485C148.258 303.52 148.06 301.559 147.888 299.338C147.888 296.873 147.789 294.404 147.918 291.946C148.03 289.839 148.409 287.746 148.659 285.646C148.84 284.129 148.901 282.589 149.198 281.095C149.767 278.24 149.5 277.088 147.072 275.46C145.943 274.703 144.525 273.973 144.47 272.388C144.447 271.717 144.984 270.922 145.491 270.403C145.644 270.246 146.727 270.683 147.08 271.103C147.879 272.056 148.483 273.172 149.182 274.211C149.295 274.378 149.489 274.491 149.645 274.629C149.746 274.456 149.921 274.29 149.937 274.109C150.046 272.901 150.195 271.689 150.188 270.479C150.179 268.924 150.024 267.371 149.952 265.816C149.855 263.732 149.787 261.647 149.688 259.563C149.619 258.079 149.535 256.596 149.42 255.115C149.399 254.856 149.191 254.613 149.07 254.362ZM143.766 249.054C141.005 250.006 139.106 252.034 137.611 254.379C134.63 259.059 132.255 264.064 130.705 269.4C129.983 271.885 129.675 274.498 130.642 277.05C130.699 277.2 131.097 277.388 131.125 277.358C134.822 273.45 138.536 269.558 142.168 265.59C145.874 261.541 147.274 256.711 146.582 251.298C146.268 248.842 146.094 248.78 143.766 249.054ZM342.289 200.724C343.45 200.85 344.777 201.45 345.605 202.267C347.697 204.332 349.552 206.639 351.496 208.854C352.688 210.212 353.882 211.569 355.056 212.943C357.529 215.84 359.983 218.752 362.458 221.647C363.226 222.546 364.049 223.399 364.821 224.296C365.042 224.553 365.172 224.889 365.343 225.189C365.1 224.99 364.837 224.81 364.616 224.588C358.768 218.734 352.944 212.856 347.07 207.027C345.147 205.119 342.962 203.504 340.324 202.751C337.544 201.958 334.711 201.689 331.798 202.166C330.33 202.407 328.789 202.158 327.285 202.219C323.937 202.352 320.593 202.573 317.245 202.696C315.283 202.768 313.314 202.654 311.354 202.744C309.257 202.841 307.166 203.079 305.072 203.258C303.147 203.424 301.22 203.579 299.297 203.767C297.773 203.916 296.255 204.125 294.732 204.276C292.795 204.467 290.85 204.582 288.919 204.811C287.282 205.006 285.66 205.327 284.028 205.572C282.214 205.844 280.394 206.081 278.58 206.355C275.786 206.776 272.995 207.21 270.208 207.667C270.104 207.684 269.933 208.087 269.992 208.172C270.508 208.916 271.039 209.654 271.622 210.346C274.533 213.803 277.483 217.226 280.377 220.696C283.659 224.631 286.836 228.654 290.173 232.54C292.516 235.266 294.824 238.079 298.131 239.76C298.236 239.813 298.331 239.89 298.43 239.956C298.31 239.976 298.176 240.042 298.07 240.01C296.051 239.418 293.944 239.175 292.469 237.265C289.747 233.74 286.815 230.377 284.015 226.911C280.55 222.622 277.256 218.187 273.139 214.473C272.804 214.171 272.454 213.857 272.056 213.659C271.174 213.219 270.364 213.072 269.676 214.114C268.307 216.191 266.813 218.184 265.446 220.261C264.534 221.647 264.83 222.326 266.479 223.449C270.823 226.404 275.541 228.508 280.589 229.941C282.69 230.538 284.775 231.296 286.268 233.065C286.374 233.19 286.487 233.309 286.597 233.431C286.42 233.414 286.23 233.433 286.067 233.375C279.269 230.971 272.464 228.589 265.689 226.122C264.576 225.717 263.551 224.999 262.579 224.296C261.959 223.847 261.988 223.174 262.393 222.452C263.785 219.972 265.117 217.458 266.458 214.95C266.549 214.78 266.589 214.387 266.557 214.376C266.215 214.259 265.838 214.089 265.501 214.14C264.095 214.354 262.678 214.556 261.304 214.914C258.203 215.724 255.124 216.618 252.044 217.502C251.863 217.554 251.746 217.824 251.599 217.992C252.378 218.601 253.157 219.209 254.001 219.883C257.266 222.724 260.469 225.497 263.665 228.278C265.378 229.768 267.079 231.27 268.785 232.766C268.855 232.827 268.928 232.885 268.999 232.945C268.838 232.972 268.663 233.053 268.518 233.017C266.445 232.493 264.414 231.965 262.718 230.471C258.668 226.901 254.52 223.444 250.434 219.916C249.594 219.19 248.779 218.409 248.087 217.545C247.22 216.46 247.418 215.712 248.787 215.184C249.868 214.767 251.049 214.576 252.202 214.391C255.642 213.841 259.088 213.328 262.536 212.833C264.051 212.616 265.579 212.489 267.098 212.3C267.369 212.266 267.628 212.131 267.893 212.042C267.762 211.829 267.661 211.586 267.494 211.406C266.163 209.969 264.821 208.544 263.481 207.115C263.363 206.99 263.238 206.871 263.116 206.749C263.306 206.703 263.495 206.641 263.688 206.613C267.218 206.092 270.748 205.568 274.28 205.06C276.6 204.726 278.918 204.38 281.245 204.107C283.626 203.827 286.014 203.6 288.403 203.403C290.54 203.226 292.686 203.152 294.822 202.974C296.191 202.86 297.547 202.59 298.916 202.48C300.627 202.341 302.348 202.319 304.061 202.202C306.202 202.055 308.338 201.84 310.478 201.697C312.278 201.577 314.083 201.545 315.882 201.423C317.334 201.325 318.778 201.111 320.23 201.023C321.648 200.937 323.073 200.947 324.494 200.913C328.175 200.827 331.856 200.722 335.537 200.661C337.79 200.624 340.061 200.484 342.289 200.724ZM128.178 192.035C129.16 192.138 130.164 192.005 131.153 192.063C133.565 192.206 135.972 192.428 138.385 192.563C140.63 192.689 142.886 192.663 145.124 192.853C147.417 193.047 148.789 194.005 148.642 196.752C148.51 199.23 148.464 201.712 148.376 204.192C148.294 206.5 148.204 208.808 148.124 211.116C148.113 211.457 148.125 211.801 148.147 212.142C148.166 212.437 148.215 212.731 148.25 213.025C148.165 213.026 148.016 213.051 148.005 213.022C147.884 212.704 147.727 212.384 147.688 212.051C147.554 210.886 147.467 209.717 147.355 208.549C147.188 206.808 147.019 205.067 146.844 203.327C146.755 202.446 146.654 201.567 146.55 200.689C146.486 200.143 146.424 199.596 146.327 199.055C146.286 198.825 146.159 198.61 146.071 198.388C145.89 198.491 145.674 198.558 145.535 198.702C143.843 200.46 142.686 202.51 142.242 204.95C142.194 205.218 142.032 205.464 141.923 205.72C141.833 205.494 141.759 205.259 141.65 205.042C139.674 201.087 136.561 198.459 132.309 197.561C130.366 197.15 128.268 197.5 126.241 197.487C125.22 197.481 125.051 198.067 125.14 198.939C125.334 200.835 125.479 202.736 125.66 204.634C125.907 207.216 126.172 209.797 126.423 212.378C126.599 214.19 126.742 216.006 126.948 217.814C127.006 218.322 127.238 218.81 127.383 219.309C127.451 219.543 127.503 219.781 127.562 220.017C127.303 219.837 126.881 219.706 126.812 219.468C126.462 218.271 126.205 217.046 125.913 215.832C125.574 214.422 125.233 213.012 124.892 211.473C124.552 209.071 124.083 206.81 123.902 204.524C123.645 201.294 123.151 198.029 123.87 194.814C124.278 192.993 126.355 191.846 128.178 192.035ZM121.255 198.381C121.786 198.569 122.187 199.135 122.645 199.536C122.329 199.903 122.066 200.345 121.686 200.622C120.855 201.229 119.864 201.641 119.117 202.333C117.344 203.975 118.183 207.238 120.023 208.1C120.872 208.497 121.72 208.902 122.539 209.356C122.836 209.521 123.049 209.839 123.301 210.087C122.995 210.095 122.689 210.103 122.383 210.111C120.419 210.162 118.946 209.255 117.845 207.675C116.187 205.296 117.068 202.969 119.02 201.107C119.204 200.932 119.37 200.738 119.558 200.567C119.8 200.348 120.056 200.143 120.306 199.932C119.82 199.87 119.284 199.643 118.858 199.775C117.264 200.27 116.36 201.601 115.876 203.058C114.214 208.062 118.142 212.115 122.598 211.593C123.069 211.538 123.577 211.814 124.068 211.937C123.95 212.011 123.841 212.114 123.713 212.155C119.981 213.372 116.803 211.993 115 208.389C114.876 208.14 114.706 207.915 114.557 207.551C113.695 203.131 115.536 199.834 119.577 198.517C120.107 198.344 120.767 198.209 121.255 198.381ZM125.799 193.364C125.008 193.546 124.73 194.4 125.149 195.159C125.722 196.197 126.605 196.235 127.67 196.13C129.35 195.964 131.062 195.834 132.737 195.977C134.86 196.158 136.949 196.738 139.073 196.939C140.841 197.106 142.637 196.973 144.548 196.844C145.295 196.8 146.041 196.745 146.788 196.717C147.687 196.685 148.2 195.965 147.716 195.196C147.419 194.724 146.807 194.232 146.285 194.167C144.103 193.895 141.903 193.735 139.706 193.622C138.152 193.543 136.588 193.67 135.034 193.592C132.681 193.476 130.334 193.23 127.982 193.108C127.259 193.071 126.511 193.201 125.799 193.364ZM242.245 184.019C244.844 184.07 247.436 184.491 250.03 184.76C250.223 184.78 250.432 184.841 250.594 184.946C250.932 185.167 251.244 185.431 251.567 185.677C251.155 185.717 250.743 185.769 250.33 185.797C247.743 185.974 245.156 186.163 242.567 186.305C242.137 186.329 241.691 186.052 241.26 186.075C238.585 186.218 235.914 186.43 233.239 186.565C232.637 186.595 232.019 186.307 231.418 186.338C228.828 186.471 226.243 186.686 223.654 186.827C223.18 186.852 222.691 186.573 222.218 186.598C219.543 186.739 216.872 186.95 214.197 187.087C213.638 187.116 213.063 186.831 212.504 186.86C209.915 186.995 207.33 187.21 204.74 187.348C204.224 187.376 203.692 187.093 203.176 187.12C200.501 187.259 197.83 187.469 195.155 187.61C194.682 187.635 194.193 187.356 193.719 187.381C191.045 187.522 188.373 187.728 185.698 187.872C185.268 187.895 184.822 187.618 184.391 187.641C181.717 187.785 179.045 187.996 176.37 188.131C175.768 188.161 175.151 187.873 174.549 187.904C171.959 188.038 169.374 188.253 166.785 188.393C166.312 188.419 165.823 188.139 165.349 188.164C162.675 188.305 160.003 188.515 157.328 188.654C156.812 188.681 156.28 188.398 155.764 188.426C153.132 188.564 150.504 188.776 147.871 188.915C147.355 188.942 146.824 188.66 146.307 188.686C143.632 188.825 140.961 189.037 138.286 189.176C137.77 189.203 137.238 188.92 136.722 188.948C134.133 189.086 131.547 189.297 128.958 189.437C128.485 189.463 127.996 189.183 127.523 189.208C124.848 189.349 122.176 189.554 119.501 189.699C119.114 189.72 118.71 189.445 118.323 189.469C116.117 189.604 113.915 189.811 111.71 189.949C110.208 190.042 108.697 190.002 107.199 190.132C105.06 190.317 102.916 190.522 100.798 190.873C99.142 191.148 97.537 191.746 95.8796 192.008C95.4127 192.082 94.7245 191.576 94.3737 191.14C94.2253 190.956 94.5595 190.109 94.892 189.835C96.2556 188.713 97.8965 188.523 99.7232 188.67C100.86 188.583 101.869 188.501 102.877 188.408C104.707 188.238 106.534 188.007 108.368 187.9C110.789 187.759 113.215 187.632 115.637 187.644C119.705 187.665 123.772 187.857 127.84 187.868C130.863 187.877 133.887 187.718 136.91 187.624C139.462 187.545 142.014 187.45 144.566 187.365C147.247 187.276 149.927 187.193 152.608 187.103C155.16 187.019 157.713 186.957 160.263 186.836C163.296 186.692 166.324 186.474 169.357 186.338C170.003 186.309 170.661 186.59 171.307 186.566C175.154 186.424 178.999 186.229 182.845 186.064C183.545 186.034 184.249 186.1 184.947 186.052C187.235 185.898 189.52 185.689 191.81 185.555C192.325 185.525 192.858 185.811 193.374 185.782C195.706 185.647 198.034 185.433 200.366 185.293C200.796 185.267 201.243 185.548 201.673 185.521C203.962 185.382 206.247 185.167 208.537 185.033C209.052 185.003 209.585 185.289 210.1 185.259C212.433 185.125 214.76 184.906 217.093 184.772C217.608 184.742 218.141 185.029 218.656 184.998C220.903 184.864 223.145 184.642 225.392 184.511C225.95 184.479 226.526 184.769 227.084 184.737C229.331 184.606 231.573 184.39 233.819 184.248C234.206 184.224 234.61 184.501 234.997 184.478C237.415 184.335 239.833 183.971 242.245 184.019ZM242.201 56.0841C247.867 56.6081 253.204 58.4235 258.118 61.2282C261.006 62.8766 263.691 64.9151 266.321 66.9644C270.401 70.1433 273.605 74.1262 276.372 78.4692C278.436 81.7082 280.24 85.0909 281.312 88.7739C282.286 92.1224 283.157 95.5265 283.701 98.9645C284.094 101.448 283.861 104.027 283.934 106.562C284.009 109.154 283.737 111.71 283.461 114.288C282.788 120.58 281.607 126.744 279.839 132.825C279.072 135.463 279.626 138.193 280.128 140.865C280.569 143.205 281.381 145.392 282.627 147.426C282.777 147.671 282.765 148.014 282.828 148.312C282.509 148.292 282.173 148.329 281.873 148.241C279.713 147.61 279.012 145.848 278.497 143.919C278.127 142.535 277.793 141.123 277.229 139.815C276.583 138.318 276.333 138.461 274.916 139.166C272 140.618 269.035 141.997 266.008 143.201C261.907 144.832 257.595 145.677 253.233 146.361C250.865 146.732 248.474 147.453 246.69 149.182C245.862 149.985 245.219 151.126 244.866 152.232C244.424 153.617 244.323 155.077 245.146 156.51C245.634 157.36 246.147 157.504 246.959 157.281C250.899 156.197 254.811 154.994 258.789 154.07C261.844 153.36 264.993 153.063 268.079 152.471C271.281 151.856 274.506 151.706 277.75 151.72C277.994 151.721 278.238 151.786 278.482 151.82C278.261 151.871 278.041 151.927 277.819 151.972C274.803 152.589 271.786 153.195 268.773 153.824C266.043 154.394 263.32 154.999 260.59 155.571C257.539 156.211 254.477 156.8 251.433 157.471C249.947 157.798 248.462 158.176 247.03 158.681C245.031 159.386 244.403 160.625 244.293 162.891C244.17 165.441 244.61 167.828 245.224 170.195C246.325 174.444 248.213 178.318 251.266 181.594C253.832 184.348 256.725 186.578 260.403 187.529C262.386 188.041 264.46 188.364 266.506 188.441C269.056 188.538 271.536 188.061 273.955 187.044C276.986 185.77 279.327 183.768 281.064 181.088C282.973 178.145 284.228 174.89 284.681 171.404C285.057 168.51 285.448 165.587 285.426 162.681C285.393 158.489 284.525 154.399 282.904 150.497C282.803 150.254 282.41 149.912 283.182 149.89C285.227 149.831 287.256 151.694 287.283 153.818C287.307 155.761 287.372 157.71 287.27 159.648C287.083 163.16 290.835 167.752 293.927 168.544C294.603 168.717 294.664 168.478 294.499 168.128C292.614 164.14 293.771 160.242 294.89 156.389C297.052 148.95 300.015 141.8 302.982 134.651C305.884 127.66 308.67 120.622 311.487 113.596C313.877 107.637 316.228 101.663 318.616 95.7031C320.916 89.9644 323.24 84.2355 325.556 78.5034C325.63 78.3199 325.752 78.1552 325.824 77.9712C325.962 77.6224 326.08 77.2658 326.206 76.9125C325.846 77.1558 325.401 77.3304 325.139 77.653C322.044 81.4698 319.163 85.4778 315.852 89.0959C312.313 92.9626 308.47 96.5718 304.578 100.094C301.797 102.61 298.719 104.8 295.767 107.128C295.491 107.346 295.172 107.51 294.873 107.698C294.901 107.35 294.965 107.001 294.953 106.654C294.863 103.994 297.334 103.755 298.82 102.593C301.057 100.843 303.384 99.1991 305.547 97.3636C309.577 93.9435 312.785 89.7694 316.053 85.6572C316.937 84.5456 317.883 83.4833 318.865 82.334C321.73 79.2237 324.426 76.0732 327.362 73.1634C329.938 70.6117 332.799 68.3808 336.415 67.3307C338.027 66.8625 340.957 67.9371 342.041 69.6363C343.172 71.4093 343.623 73.3537 343.617 75.4675C343.605 79.8555 342.712 84.1066 341.784 88.3563C340.772 92.9931 339.791 97.6383 338.663 102.248C338.002 104.952 337.224 107.645 336.25 110.252C333.934 116.451 331.582 122.643 329.021 128.745C327.563 132.217 325.761 135.559 323.929 138.857C322.912 140.685 321.411 142.079 318.996 141.969C318.007 141.924 317.371 143.075 317.235 144.48C317.037 146.522 316.869 148.583 316.447 150.586C315.594 154.641 313.775 158.328 311.595 161.821C309.947 164.46 308.116 166.985 306.416 169.593C305.238 171.399 303.678 172.856 301.542 172.969C300.204 173.039 298.812 172.191 297.454 171.726C297.233 171.65 297.038 171.445 296.877 171.26C296.211 170.498 295.699 169.373 294.869 169.051C294.092 168.749 292.963 169.509 292.028 169.415C290.43 169.254 289.094 168.426 288.118 167.091C287.927 166.831 287.711 166.226 287.503 167.221C286.94 169.921 286.227 172.594 285.467 175.248C284.082 180.083 281.516 184.241 277.595 187.407C275.165 189.369 272.364 190.669 269.084 190.849C265.757 191.031 262.774 190.13 259.797 188.807C255.584 186.934 251.881 184.382 248.421 181.354C243.458 177.01 239.695 171.804 237.113 165.831C235.668 162.489 234.82 158.879 233.842 155.353C232.856 151.798 231.615 148.39 229.576 145.273C227.728 142.449 226.38 139.362 225.869 136.018C225.699 134.904 226.078 133.665 226.382 132.529C226.987 130.269 227.32 127.988 226.809 125.699C226.555 124.559 225.857 123.524 225.453 122.408C223.831 117.932 222.126 113.48 220.689 108.944C219.698 105.817 219.012 102.584 218.353 99.3645C217.931 97.3033 217.8 95.1826 217.55 93.0873C217.367 91.5587 217.144 90.0317 217.045 88.4972C216.904 86.2925 216.933 84.0755 216.754 81.8747C216.523 79.0361 216.944 76.2249 217.643 73.557C218.326 70.9475 219.66 68.4736 220.939 66.0611C222.42 63.2659 224.449 60.8662 227.193 59.1671C229.644 57.6496 232.259 56.5223 235.167 56.309C237.507 56.1373 239.883 55.8696 242.201 56.0841ZM223.551 124.581C223.389 124.85 223.29 125.236 223.052 125.367C221.659 126.137 220.265 126.92 218.812 127.562C216.346 128.653 213.835 129.643 211.215 130.676C207.119 132.499 203.07 134.167 199.208 136.191C195.361 138.207 191.783 140.681 188.444 143.512C183.556 147.656 179.612 152.519 177.064 158.391C176.023 160.79 175.309 163.418 174.962 166.011C174.502 169.442 174.558 172.941 174.372 176.41C174.216 179.321 174.044 182.232 173.854 185.141C173.782 186.238 172.929 185.424 172.481 185.623C172.445 185.639 172.073 185.197 172.095 184.995C172.311 183.06 172.699 181.136 172.799 179.197C172.926 176.753 172.81 174.297 172.834 171.846C172.879 167.149 173.775 162.641 175.728 158.343C177.548 154.34 180.002 150.796 182.914 147.515C187.31 142.563 192.573 138.773 198.311 135.581C203.739 132.561 209.365 129.982 215.189 127.821C217.716 126.883 220.176 125.766 222.673 124.747C222.943 124.637 223.257 124.634 223.551 124.581ZM292.452 181.42C294.683 181.734 296.905 182.124 299.133 182.458C300.493 182.662 301.855 182.917 303.223 182.977C305.228 183.065 307.24 182.966 309.247 183.011C310.718 183.044 312.188 183.169 313.657 183.272C314.698 183.344 315.736 183.508 316.777 183.525C319.186 183.563 321.596 183.563 324.004 183.532C329.648 183.459 335.291 183.3 340.933 183.308C342.376 183.311 343.817 183.806 345.259 184.072C345.343 184.087 345.465 184.036 345.512 184.08C345.841 184.394 346.156 184.726 346.476 185.051C346.059 185.084 345.641 185.143 345.224 185.144C342.37 185.152 339.516 185.173 336.662 185.136C335.535 185.121 334.411 184.919 333.284 184.889C329.147 184.777 325.009 184.692 320.872 184.616C319.395 184.588 317.917 184.611 316.311 184.611C314.461 184.611 312.739 184.643 311.019 184.604C308.387 184.543 305.756 184.389 303.124 184.353C299.797 184.309 296.468 184.406 293.143 184.315C291.586 184.272 290.031 183.97 288.486 183.709C287.623 183.564 287.422 182.764 287.709 182.114C287.906 181.665 288.568 181.194 289.042 181.17C290.173 181.112 291.322 181.261 292.452 181.42ZM226.41 127.542C226.318 127.592 226.199 127.621 226.139 127.697C224.261 130.071 222.171 132.313 220.567 134.86C218.412 138.281 216.632 141.945 215.568 145.884C214.992 148.014 214.577 150.186 214.076 152.337C213.748 153.747 213.004 154.911 211.786 155.692C210.168 156.73 208.454 157.622 206.859 158.693C202.89 161.359 200.375 165.134 198.91 169.612C198.09 172.118 197.573 174.683 198.048 177.367C198.336 178.998 198.456 180.659 198.636 182.309C198.665 182.571 198.611 182.843 198.595 183.11C198.246 183.079 197.731 183.179 197.582 182.991C197.173 182.474 196.73 181.864 196.637 181.24C196.358 179.38 196.248 177.496 196.054 175.622C196.014 175.232 195.897 174.849 195.815 174.462C195.468 174.848 195.07 175.2 194.781 175.625C192.854 178.465 190.957 181.324 189.026 184.161C188.885 184.368 188.554 184.447 188.311 184.586C188.249 184.152 187.993 183.618 188.158 183.303C188.769 182.134 189.438 180.975 190.233 179.923C192.093 177.463 194.202 175.174 195.892 172.608C197.006 170.915 197.61 168.877 198.365 166.963C199.139 165.005 200.36 163.402 201.939 162.038C203.931 160.318 205.914 158.586 207.965 156.796C209.359 155.319 210.85 154.022 211.978 152.464C213.466 150.408 213.995 147.903 214.597 145.464C215.871 140.304 218.138 135.626 221.485 131.482C222.319 130.45 223.109 129.367 224.06 128.453C224.576 127.956 225.385 127.758 226.072 127.447C226.153 127.41 226.296 127.507 226.41 127.542ZM40.0416 81.7968C41.4826 82.1696 41.691 83.4222 40.5887 84.3788C38.086 86.5507 36.8951 89.3236 36.7117 92.5438C36.6104 94.3225 36.777 96.1162 36.6783 97.8952C36.3528 103.76 38.0653 109.158 40.6014 114.307C43.026 119.231 46.5564 123.285 51.6222 125.653C54.5289 127.012 57.6373 127.966 60.6984 128.972C63.3573 129.845 66.0817 130.519 68.769 131.309C71.4052 132.084 74.002 132.787 76.7953 131.856C78.2282 131.378 79.3033 132.66 78.7546 134.048C76.6796 139.3 74.9115 144.751 71.2665 149.179C69.0801 151.835 66.5505 154.293 63.8445 156.426C59.8718 159.557 55.3038 161.789 50.7411 163.988C46.2906 166.133 41.9405 168.485 37.4704 170.587C32.4346 172.955 27.3314 175.183 22.2248 177.398C18.105 179.185 13.9459 180.884 9.78274 182.569C8.78724 182.972 7.72091 183.254 6.65998 183.43C5.59697 183.606 3.26164 181.939 2.84445 180.838C1.78573 178.042 1.06606 175.167 0.76886 172.187C0.587992 170.374 0.344542 168.567 0.0646024 166.757C1.30828e-08 166.628 -1.74437e-08 166.5 0.0646016 166.307C0.172271 163.827 0.217428 161.411 0.247426 158.995C0.248252 158.929 0.0861349 158.86 0 158.793V157.83C0.0430586 157.765 0.123815 157.767 0.123871 157.765C0.205258 155.529 0.274448 153.292 0.361278 151.056C0.389332 150.334 0.471044 149.613 0.515647 148.891C0.886013 142.896 1.59832 136.939 3.1326 131.126C4.35696 126.488 5.97365 121.977 7.93859 117.57C10.18 112.544 12.905 107.817 16.0448 103.323C17.6445 101.033 19.3917 98.8261 21.2507 96.7391C23.4875 94.228 25.7856 91.7417 28.2923 89.5052C31.1541 86.9519 34.2295 84.6248 37.3179 82.3409C38.0055 81.8324 39.2211 81.5844 40.0416 81.7968ZM36.2863 85.3206C36.1412 85.3857 35.9771 85.4261 35.8537 85.5196C31.9707 88.463 28.1112 91.436 24.8958 95.1291C22.8983 97.4233 20.8564 99.6854 18.9706 102.068C14.3872 107.86 10.8403 114.243 8.13977 121.286C8.0481 121.548 7.9417 121.807 7.86695 122.074C6.70651 126.22 5.47866 130.349 4.42563 134.522C3.95848 136.373 3.82437 138.31 3.57929 140.213C3.30958 142.307 3.0092 144.402 2.8664 146.506C2.74876 148.24 2.90725 149.991 2.82472 151.729C2.7222 153.887 2.42373 156.037 2.3514 158.196C2.30252 159.654 2.53789 161.12 2.57378 162.584C2.61714 164.353 2.55102 166.124 2.59437 167.893C2.62991 169.343 2.66471 170.805 2.86586 172.238C3.11219 173.993 3.551 175.721 3.87145 177.467C4.33416 179.988 5.36996 180.964 7.83857 181.143C9.56874 181.268 10.8837 180.245 11.1259 178.625C11.1553 178.428 11.4655 178.085 11.5058 178.104C13.687 179.128 15.5803 178.096 17.4918 177.285C21.5536 175.562 25.6336 173.877 29.6546 172.064C35.6376 169.365 41.5958 166.611 47.5246 163.797C50.2985 162.481 53.0226 161.046 55.6929 159.532C60.9041 156.577 65.6679 153.072 69.526 148.411C72.5162 144.799 74.3645 140.693 75.4357 136.199C75.6391 135.346 75.3395 134.605 74.3193 134.386C71.5536 133.792 68.7944 133.167 66.0245 132.594C60.3948 131.429 54.9528 129.805 49.8933 126.963C43.3968 123.314 39.2352 117.802 36.736 110.994C35.5504 107.765 34.5981 104.418 34.6227 100.901C34.6412 98.2604 34.4087 95.5964 34.6901 92.9858C34.9501 90.5729 35.7476 88.2176 36.2987 85.8347C36.3361 85.6728 36.2923 85.4924 36.2863 85.3206ZM144.613 123.483C146.153 124.541 147.676 125.625 149.168 126.749C149.572 127.054 149.604 127.357 149.787 126.56C150.074 125.314 151.847 124.966 152.908 125.851C155.343 127.881 156.571 130.612 157.462 133.58C158.235 136.155 157.929 138.773 158.004 141.375C158.052 143.044 159.616 144.304 161.258 144.371C162.472 144.421 163.748 144.953 164.84 145.556C167.482 147.013 169.181 149.312 170.015 152.208C170.914 155.327 170.078 158.104 168.27 160.695C166.626 163.052 165.129 165.521 162.743 167.249C161.422 168.205 159.902 168.999 158.869 170.206C157.759 171.503 156.485 172.348 154.974 172.931C151.251 174.368 147.184 172.505 145.361 169.401C143.719 166.604 139.765 167.219 138.232 169.486C137.564 170.474 137.38 171.78 136.881 172.899C136.574 173.585 136.871 173.481 137.331 173.412C139.606 173.074 141.883 172.751 144.16 172.429C144.277 172.413 144.403 172.458 144.524 172.475C144.434 172.544 144.35 172.625 144.252 172.68C141.994 173.956 139.55 174.677 136.994 174.982C135.057 175.213 133.077 175.583 131.168 175.387C129.664 175.233 128.133 174.486 126.804 173.686C125.237 172.742 124.766 171.14 124.796 169.267C124.855 165.632 126.25 162.564 128.553 159.905C129.216 159.139 130.387 158.816 131.319 158.28C131.673 158.076 132.189 158.05 131.562 157.392C128.828 154.52 126.399 151.409 124.737 147.767C124.475 147.192 124.204 146.599 124.09 145.986C124.019 145.609 124.124 145.072 124.368 144.812C124.522 144.648 125.133 144.765 125.442 144.934C125.906 145.188 126.273 145.611 126.701 145.936C127.43 146.491 127.835 146.255 127.638 145.39C127.076 142.933 127.592 140.601 128.456 138.347C128.922 137.131 129.681 136.022 130.384 134.914C130.451 134.809 131.128 134.968 131.423 135.159C131.969 135.512 132.442 135.979 132.946 136.399C132.98 135.727 132.99 135.053 133.056 134.385C133.095 133.988 133.193 133.59 133.313 133.208C133.917 131.295 134.24 131.198 135.837 132.398C136.052 132.559 136.308 132.664 136.545 132.795L136.614 132.308C136.625 132.226 136.634 132.145 136.641 132.064C136.817 129.961 136.396 128.053 134.859 126.491C134.84 126.473 135.174 125.924 135.366 125.909C137.58 125.735 139.795 125.643 141.821 126.826C142.235 127.068 142.648 127.311 143.126 127.618C143.319 127.443 143.534 127.213 143.561 126.963C143.68 125.831 143.735 124.691 143.865 123.56C143.873 123.5 144.447 123.37 144.613 123.483ZM129.859 160.104C129.809 160.197 129.777 160.308 129.707 160.382C127.187 163.042 126.012 166.201 126.105 169.866C126.156 171.855 127.217 173.321 129.207 173.684C130.471 173.914 131.783 173.904 133.076 173.939C133.232 173.943 133.487 173.579 133.547 173.347C133.928 171.867 133.9 170.217 135.487 169.082C135.929 168.911 136.373 168.741 136.814 168.567C137.015 168.488 137.371 168.417 137.38 168.317C137.399 168.106 137.298 167.779 137.135 167.678C136.701 167.41 136.226 167.114 135.737 167.046C133.483 166.733 131.884 165.545 130.967 163.5C130.531 162.528 130.293 161.466 129.966 160.445C129.93 160.331 129.895 160.217 129.859 160.104ZM135.872 169.982C135.701 170.63 135.505 171.274 135.383 171.931C135.362 172.041 135.708 172.357 135.808 172.327C136.218 172.202 136.349 170.236 135.872 169.982ZM145.216 124.883C145.354 125.355 145.549 125.819 145.618 126.301C145.776 127.394 145.681 128.44 144.607 129.084C143.748 129.599 143.105 128.981 142.521 128.529C141.195 127.503 139.629 127.369 138.072 127.174C137.222 127.067 137.183 127.417 137.461 128.149C137.869 129.225 138.378 130.368 138.346 131.468C138.326 132.158 137.444 132.87 136.856 133.483C136.307 134.055 135.782 133.784 135.348 133.22C135.281 133.133 135.066 133.161 134.92 133.136C134.931 133.368 134.9 133.61 134.958 133.83C135.298 135.137 134.81 136.4 133.44 137.151C132.491 137.672 131.822 136.878 131.246 136.264C130.812 135.801 130.772 136.082 130.588 136.434C128.987 139.498 128.803 142.703 129.653 145.996C129.865 146.815 129.488 147.223 128.812 147.191C128.025 147.155 127.253 146.846 126.468 146.688C126.104 146.615 125.725 146.621 125.352 146.591C125.453 146.949 125.5 147.335 125.664 147.661C127.023 150.365 128.77 152.81 131.037 154.797C132.375 155.969 133.195 156.997 133.155 159.02C133.103 161.661 134.509 163.821 136.947 165.257C138.889 166.401 140.954 166.162 143.003 166.233C144.051 166.269 144.813 166.631 145.437 167.462L145.685 167.794C146.964 169.511 148.23 171.22 150.52 171.82C153.102 172.496 155.462 172.226 157.453 170.406C157.868 170.027 157.872 169.121 157.89 168.453C157.893 168.332 157.053 168.118 156.589 168.066C154.734 167.859 152.87 168.329 150.998 167.822C148.353 167.107 145.922 166.053 143.918 164.145C143.54 163.785 143.222 163.362 142.877 162.968C143.486 163.112 144.097 163.25 144.704 163.402C144.856 163.44 145.029 163.485 145.138 163.586C147.972 166.197 151.298 167.335 155.142 167.032C159.043 166.724 161.053 164.676 161.254 161.252C161.462 157.716 160.779 154.292 159.152 151.086C158.917 150.623 158.919 149.979 158.976 149.436C159.196 147.328 159.726 145.199 157.462 143.699C157.082 143.448 156.977 142.604 156.951 142.025C156.873 140.307 156.332 139.665 154.655 139.51C153.632 139.415 153.059 138.802 152.825 137.842C152.758 137.564 152.761 137.268 152.732 136.98C152.459 137.226 152.114 137.426 151.927 137.725C150.978 139.243 149.563 140.183 148.075 141.091C147.321 141.551 147.078 141.499 146.891 140.646C146.803 140.245 146.477 139.896 146.259 139.523C146.049 139.822 145.832 140.115 145.632 140.42C145.367 140.823 145.181 141.299 144.848 141.63C143.66 142.812 142.46 143.987 141.18 145.063C140.902 145.297 140.065 145.301 139.853 145.071C139.574 144.769 139.611 144.131 139.598 143.635C139.585 143.142 139.707 142.646 139.709 142.151C139.71 141.957 139.557 141.606 139.458 141.6C139.246 141.588 138.919 141.691 138.822 141.856L138.318 142.704C137.815 143.553 137.321 144.409 136.916 145.304C135.831 147.703 135.387 150.251 135.327 152.883C135.318 153.254 134.923 153.653 134.626 153.96C134.524 154.065 133.999 153.986 133.967 153.891C133.828 153.476 133.719 153.018 133.748 152.586C133.795 151.9 133.972 151.225 134.073 150.542C134.681 146.419 136.466 142.913 139.546 140.093C139.659 139.99 140.053 139.982 140.06 140.005C140.34 140.961 140.601 141.923 140.836 142.891C140.89 143.109 140.841 143.353 140.839 143.585C141.045 143.491 141.276 143.43 141.455 143.298C143.403 141.856 144.962 140.08 146.08 137.916C146.35 137.395 146.727 136.929 147.054 136.438L147.629 137.484C147.82 137.834 148.008 138.184 148.188 138.539C148.257 138.675 148.148 138.901 148.214 139.04C148.263 139.144 148.551 139.261 148.584 139.228C149.579 138.2 150.535 137.133 151.546 136.121C151.933 135.734 152.663 135.095 152.848 135.208C153.449 135.575 153.89 136.222 154.345 136.799C154.449 136.931 154.281 137.265 154.377 137.419C154.553 137.7 154.929 138.165 155.053 138.117C155.678 137.875 156.305 137.559 156.809 137.126C157.011 136.953 156.898 136.413 156.8 135.911C156.281 132.633 154.987 129.734 152.624 127.359C152.476 127.21 152.322 127.065 152.171 126.918C152.13 127.116 152.09 127.313 152.049 127.51C151.824 128.599 150.653 129.254 149.808 128.595C148.741 127.764 147.895 126.655 146.876 125.754C146.421 125.352 145.775 125.167 145.216 124.883ZM235.479 151.736C235.387 151.827 235.233 151.908 235.216 152.011C235.156 152.379 235.066 152.767 235.125 153.126C235.442 155.089 235.842 157.039 236.136 159.005C236.649 162.434 237.508 165.762 239.279 168.764C239.907 169.828 240.927 170.665 241.783 171.592C241.88 171.697 242.07 171.717 242.217 171.777C242.21 171.686 242.214 171.593 242.196 171.504C241.989 170.433 241.907 169.316 241.544 168.3C240.676 165.876 239.675 163.5 238.599 160.975C237.953 159.227 237.271 157.491 236.674 155.726C236.264 154.511 235.974 153.256 235.626 152.02C235.597 151.92 235.529 151.831 235.479 151.736ZM304.577 145.977C304.572 146.094 304.327 146.192 304.214 146.317C303.904 146.656 303.543 146.968 303.312 147.356C300.769 151.624 299.432 156.324 298.397 161.128C298.123 162.402 297.878 163.684 297.62 165.219C297.534 165.955 297.36 166.693 297.384 167.425C297.412 168.275 297.404 169.228 297.779 169.947C298.828 171.961 301.644 171.904 303.372 170.843C304.971 169.861 305.739 168.278 306.605 166.784C308.081 164.236 309.313 161.546 310.847 159.036C312.932 155.622 314.989 152.222 315.929 148.279C316.212 147.093 315.608 146.285 314.342 146.321C311.363 146.407 308.467 145.82 305.568 145.276C304.593 145.093 304.616 145.043 304.577 145.977ZM160.487 145.443C159.973 147.66 160.303 149.777 160.941 151.869C161.87 154.917 162.884 157.942 162.573 161.199C162.355 163.479 161.332 165.279 159.373 166.537C159.072 166.73 158.937 167.182 158.725 167.515C159.122 167.597 159.521 167.751 159.914 167.736C160.156 167.727 160.418 167.492 160.62 167.304C162.069 165.957 163.692 164.743 164.891 163.2C166.097 161.648 166.875 159.764 167.97 157.897C168.22 156.703 168.517 155.516 168.713 154.313C169.153 151.614 167.801 149.017 165.339 148.1C163.726 147.5 161.961 147.276 161.276 145.318C161.164 144.998 160.747 144.327 160.487 145.443ZM82.4903 86.899C85.6376 87.2728 88.8068 87.8561 91.8264 88.8015C95.0626 89.8148 97.898 91.7431 100.193 94.2832C103.321 97.7462 105.362 101.771 106.269 106.393C106.653 108.35 106.774 110.293 106.737 112.261C106.713 113.509 106.585 114.756 106.49 116.003C106.288 118.67 106.958 121.206 107.619 123.747C108.297 126.349 108.05 128.958 107.811 131.6C107.459 135.505 105.99 139.038 104.396 142.512C103.37 144.748 101.981 146.824 100.687 148.93C99.5916 150.711 98.3983 152.433 97.1843 154.245C95.5468 156.822 93.9485 159.32 92.4118 161.855C91.7343 162.973 91.1831 164.167 90.5713 165.325C90.4966 165.466 90.422 165.617 90.3123 165.729C89.9327 166.117 89.5375 166.491 89.1483 166.87C89.1115 166.316 88.8928 165.696 89.0668 165.219C90.4595 161.403 92.6057 157.996 94.933 154.69C97.7509 150.687 100.745 146.792 102.743 142.273C104.056 139.304 105.092 136.25 105.457 133.007C105.669 131.129 105.907 129.245 105.95 127.359C105.993 125.486 105.81 123.608 105.714 121.733C105.709 121.64 105.547 121.47 105.538 121.475C105.329 121.595 105.088 121.698 104.937 121.875C104.135 122.82 103.37 123.795 102.567 124.739C100.527 127.137 98.0436 128.75 94.9091 129.448C91.8129 130.138 89.2098 129.236 87.0101 127.218C84.2224 124.661 84.2644 121.534 86.1823 118.573C87.9368 115.865 90.4794 114.429 93.7496 113.969C96.9469 113.519 99.8493 114.407 102.752 115.355C103.824 115.705 104.485 116.081 104.536 114.563C104.594 112.845 104.487 111.105 104.733 109.414C105.049 107.242 104.291 105.344 103.679 103.372C102.466 99.4684 100.124 96.4133 96.9899 93.8287C94.5856 91.8459 91.8882 90.4829 88.9469 89.6838C85.9105 88.859 82.829 88.4812 79.5988 88.8089C74.3656 89.3397 69.8183 91.3428 65.6866 94.4063C62.7598 96.5764 60.4821 99.3864 58.4636 102.41C58.1628 102.86 57.6661 103.18 57.2618 103.562C56.7565 104.039 56.0827 104.177 55.722 103.619C55.4482 103.195 55.3487 102.291 55.6166 101.946L56.2394 101.143C57.4874 99.5349 58.7602 97.9285 60.243 96.56C62.0592 94.8837 64.1408 93.4727 66.203 92.0895C69.6499 89.7776 73.4266 88.222 77.5555 87.5901C79.2041 87.3378 80.8954 86.7095 82.4903 86.899ZM132.08 161.951C132.06 162.114 132.007 162.281 132.026 162.439C132.2 163.914 133.166 164.891 134.259 165.708C134.625 165.981 135.266 165.886 135.781 165.959C135.509 165.541 135.255 165.109 134.96 164.708C134.784 164.47 134.543 164.28 134.331 163.811C133.702 163.266 133.074 162.719 132.441 162.179C132.334 162.088 132.201 162.026 132.08 161.951ZM335.095 70.5546C333.717 71.7018 332.346 72.8632 331.037 74.088C328.891 76.0971 327.531 78.6682 326.407 81.302C324.043 86.8404 321.858 92.4546 319.621 98.0462C316.324 106.287 313.046 114.535 309.76 123.037C309.588 123.31 309.366 123.563 309.251 123.857C307.161 129.167 305.091 134.485 303.001 139.795C301.391 143.888 299.682 147.944 298.159 152.068C296.75 155.883 295.839 159.841 295.308 163.876C295.257 164.265 295.389 164.678 295.436 165.079C295.475 164.738 295.461 164.378 295.572 164.062C295.647 163.849 295.988 163.727 296.057 163.515C297.366 159.467 298.569 155.383 299.974 151.369C300.941 148.607 302.156 145.928 303.314 143.235C303.855 141.977 304.338 141.855 305.553 142.457C306.374 142.863 307.209 143.243 308.012 143.683C309.28 144.378 310.624 144.642 312.057 144.515C313.079 144.425 314.357 143.246 314.381 142.148C314.406 141.075 313.929 140.214 312.685 140.101C311.907 140.03 311.111 140.068 310.35 139.92C309.789 139.811 309.271 139.48 308.733 139.248C309.084 138.98 309.409 138.667 309.793 138.462C310.031 138.336 310.358 138.374 310.645 138.341C312.569 138.119 314.201 139.039 315.891 139.698C318.936 140.884 320.652 140.658 322.199 138.627C323.03 137.535 323.587 136.212 324.137 134.938C326.631 129.152 329.279 123.422 331.489 117.529C333.774 111.433 335.904 105.248 337.578 98.9633C339.379 92.2024 341.353 85.4319 341.701 78.3659C341.797 76.4202 341.63 74.5366 341.073 72.6152C340.177 69.5221 337.258 68.7552 335.095 70.5546ZM229.243 132.482C229.133 132.694 228.993 132.896 228.917 133.119C227.95 135.984 228.101 138.854 229.44 141.507C230.842 144.285 232.558 146.906 234.152 149.586C234.22 149.7 234.446 149.72 234.598 149.784C234.647 149.578 234.783 149.346 234.731 149.168C234.274 147.603 233.755 146.056 233.328 144.484C233.239 144.16 233.335 143.619 233.562 143.417C233.897 143.119 234.459 142.83 234.864 142.898C236.033 143.093 237.004 144.483 237.12 145.87C237.31 148.161 237.377 150.471 237.723 152.738C238.28 156.385 239.719 159.762 241.317 163.068C241.403 163.247 241.572 163.386 241.702 163.544C241.83 163.339 242.018 163.151 242.075 162.928C242.275 162.15 242.312 161.31 242.624 160.584C243.722 158.026 243.704 155.567 242.36 153.089C241.625 151.734 241.053 150.29 240.278 148.758C239.731 147.185 239.472 145.42 238.571 144.083C237.182 142.022 235.311 140.289 233.725 138.351C232.325 136.641 231.036 134.84 229.699 133.079L229.243 132.482ZM155.927 156.897C156.221 157.401 156.449 157.867 156.822 158.14C158.224 159.165 158.067 161.926 156.687 162.777C156.378 162.967 155.845 162.807 155.415 162.808C155.415 162.459 155.307 162.067 155.432 161.768C156.306 159.665 155.398 157.943 153.109 157.391C152.75 157.304 152.424 157.086 152.083 156.929C152.397 156.737 152.704 156.533 153.025 156.354C153.369 156.164 153.725 155.996 154.077 155.82C155.402 155.159 155.614 155.268 155.927 156.897ZM158.246 145.903C158.454 147.099 158.389 148.392 158.175 149.595C158.007 150.534 155.545 151.05 154.206 150.877C152.791 150.693 151.921 149.849 151.042 148.948C150.276 148.164 149.403 147.548 148.322 147.984C147.226 148.427 147.184 149.516 147.235 150.676C146.928 152.716 146.335 154.366 144.554 155.574C142.196 157.173 139.479 156.001 138.42 154.063C138.3 153.845 138.088 153.675 137.918 153.483C137.79 153.671 137.622 153.844 137.54 154.05C136.903 155.659 136.212 157.252 135.685 158.896C135.356 159.92 135.825 160.386 136.872 160.376C137.572 160.368 138.272 160.363 138.972 160.382C139.155 160.387 139.336 160.488 139.518 160.545C139.416 160.716 139.355 160.981 139.207 161.042C138.547 161.314 137.764 161.859 137.205 161.697C135.737 161.272 134.451 160.468 134.368 158.649C134.231 155.687 135.821 153.452 137.513 151.272C139.439 148.791 142.283 147.915 145.149 147.103C148.75 146.083 152.35 145.059 155.952 144.042C156.702 143.831 158.041 144.721 158.246 145.903ZM144.475 148.207C143.19 148.717 141.92 149.278 140.693 149.91C138.574 151.001 138.351 152.93 140.116 154.46C141.951 156.05 144.306 155.511 144.999 153.238C145.388 151.963 145.471 150.597 145.692 149.017C145.751 148.06 145.148 147.94 144.475 148.207ZM149.797 149.154C149.909 149.199 150.019 149.258 150.135 149.287C151.878 149.732 153.234 152.57 152.406 154.107C152.242 154.411 151.907 154.618 151.651 154.869C151.587 154.619 151.516 154.37 151.461 154.118C151.297 153.37 151.139 152.621 150.919 151.812C150.522 150.995 150.182 150.242 149.851 149.484C149.808 149.386 149.813 149.265 149.797 149.154ZM155.214 144.831C153.768 145.336 152.379 145.997 150.708 146.592C150.665 146.786 150.528 147.022 150.594 147.167C151.427 148.994 154.555 150.282 156.43 149.594C157.535 149.188 158.147 147.787 157.783 146.495C157.53 145.599 156.047 144.54 155.214 144.831ZM288.037 100.592C290.526 100.835 292.514 101.922 294.029 104.065C294.861 105.242 294.229 106.218 294.033 107.207C293.327 110.772 292.475 114.306 291.665 117.85C290.999 120.767 290.32 123.682 289.638 126.595C288.73 130.478 287.817 134.36 286.897 138.24C286.236 141.032 285.565 143.822 284.883 146.609C284.811 146.9 284.63 147.164 284.5 147.44C284.379 147.15 284.134 146.848 284.158 146.571C284.346 144.371 284.537 142.169 284.824 139.981C285.125 137.678 285.494 135.383 285.905 133.098C286.396 130.371 286.912 127.646 287.508 124.941C288.86 118.817 290.605 112.81 292.601 106.869C293.394 104.509 291.141 102.951 289.319 102.992C288.154 103.018 287.149 103.284 286.08 103.545C285.903 103.588 285.624 103.197 285.393 102.878C285.393 102.665 285.366 102.567 285.397 102.496C285.645 101.932 284.745 100.899 286.071 100.775C286.728 100.714 287.393 100.529 288.037 100.592ZM160.327 134.868C161.889 134.892 163.451 135.099 165.011 135.085C167.244 135.063 169.374 135.539 171.367 136.417C173.121 137.19 174.74 138.258 176.484 139.26C178.517 141.071 180.065 143.096 180.66 145.691C180.738 146.031 180.363 146.473 180.198 146.869C179.931 146.631 179.497 146.435 179.423 146.149C178.006 140.656 174.015 137.983 168.805 136.642C165.958 135.91 163.078 136.09 160.189 136.348C159.815 136.381 158.977 136.876 158.945 135.89C158.916 134.984 159.683 134.858 160.327 134.868ZM234.597 57.9013C229.522 58.6216 225.768 61.5342 222.923 65.7158C219.823 70.273 218.786 75.4526 218.65 80.7752C218.553 84.5753 219.007 88.4006 219.385 92.1978C219.668 95.0348 220.069 97.8789 220.693 100.659C221.478 104.162 222.56 107.6 223.485 111.073C225.03 116.882 226.976 122.554 229.443 128.035C232.073 133.877 235.529 139.169 240.387 143.449C241.955 144.831 243.772 145.829 245.886 146.039C248.519 146.301 251.077 145.805 253.595 145.034C258.981 143.386 264.424 141.906 269.756 140.102C274.626 138.454 277.658 134.92 278.74 129.903C279.551 126.141 280.235 122.345 280.802 118.539C281.285 115.3 281.676 112.031 281.813 108.764C281.917 106.265 281.59 103.744 281.4 101.238C281.255 99.327 281.024 97.4229 280.831 95.2587C280.203 91.456 279.064 87.8166 277.564 84.2581C275.286 78.8512 272.147 74.0939 267.903 69.9886C263.276 65.5135 257.747 62.6668 251.734 60.7088C248.341 59.6038 244.829 58.7907 241.314 58.1502C239.126 57.7514 236.786 57.5906 234.597 57.9013ZM83.4744 92.6998C83.3234 92.9356 83.1891 93.1843 83.019 93.4054C79.8614 97.5119 76.5183 101.49 73.5857 105.751C70.1255 110.779 67.2344 116.165 64.9898 121.962C64.1156 123.779 63.3157 125.537 62.4912 127.284C62.0546 128.208 61.147 128.092 60.5285 127.794C59.8587 127.472 59.9414 126.789 60.3425 126.071C63.6474 120.156 66.8195 114.166 70.2008 108.295C72.2749 104.695 74.5157 101.172 76.9361 97.7972C78.2309 95.9918 80.057 94.566 81.6654 92.9915C81.8791 92.7823 82.2127 92.6345 82.5104 92.5897C82.8193 92.5432 83.1521 92.6564 83.4744 92.6998ZM91.9468 116.31C88.4061 117.249 86.6461 119.841 86.9529 123.249C87.1462 125.397 87.9963 126.773 90.0327 127.352C92.3671 128.016 94.6977 127.712 96.8958 126.828C100.049 125.56 102.628 123.643 103.411 119.795C103.493 118.759 103.194 118.001 102.271 117.326C98.9977 114.933 95.5433 115.356 91.9468 116.31ZM165.756 48.8267C165.67 48.9338 165.584 48.9767 165.498 49.0838C165.221 49.2087 164.878 49.1854 164.677 49.3421C159.671 53.2531 156.532 58.3625 154.882 64.4332C154.098 67.3162 153.743 70.2563 153.873 73.2221C154.102 78.4412 155.74 83.2112 158.708 87.5519C161.951 92.2944 166.26 95.7843 171.404 98.233C174.353 99.6363 177.482 100.646 180.796 100.823C182.288 100.902 183.814 100.657 185.277 100.875C188.087 101.293 190.703 100.536 193.299 99.7812C198.527 98.2604 203.128 95.6332 207.069 91.8359C209.977 89.0345 212.491 85.989 214.152 82.2945C214.185 82.2221 214.225 82.1532 214.262 82.0827C214.312 82.1784 214.414 82.2811 214.403 82.3688C214.155 84.2442 214.275 86.1434 212.941 87.8172C208.813 92.998 204.025 97.3626 197.822 99.8971C195.168 100.981 192.335 101.678 189.533 102.338C187.847 102.735 186.058 102.903 184.325 102.858C179.938 102.743 175.706 101.817 171.657 100.074C167.334 98.2142 163.548 95.6015 160.323 92.2084C156.571 88.262 153.953 83.6687 152.846 78.3283C152.406 76.2011 152.055 74.0023 152.085 71.8419C152.179 65.0927 154.163 58.8702 158.093 53.3455C159.164 51.84 160.604 50.5892 161.911 49.2563C162.526 48.6282 165.262 48.3252 165.756 48.8267ZM171.272 48.8918C171.337 48.8994 171.394 48.9788 171.454 49.0247C171.342 49.0646 171.232 49.1091 171.118 49.1437C166.714 50.4885 163.576 53.3803 161.48 57.3842C160.195 59.8381 159.499 62.5046 159.107 65.2858C158.31 70.9394 159.615 76.1448 162.329 80.9958C165.682 86.9893 170.425 91.5505 176.988 93.9119C179.082 94.665 181.245 95.4734 183.429 95.6707C188.674 96.1446 193.711 95.2047 198.38 92.5767C201.86 90.6177 204.721 87.9962 207.286 84.953C210.261 81.4232 211.953 77.3092 213.005 72.912C213.374 71.3706 213.216 69.7035 213.312 68.0947C213.33 67.7932 213.414 67.4957 213.468 67.1963C213.82 67.3783 214.364 67.4743 214.491 67.7579C214.943 68.7684 215.641 69.8831 215.536 70.8843C215.322 72.9427 214.806 75.0065 214.138 76.9733C212.402 82.0778 209.336 86.336 205.356 89.9213C201.653 93.257 197.384 95.5875 192.527 96.7569C190.882 97.1529 189.218 97.6079 187.544 97.7045C185.994 97.7939 184.405 97.5227 182.858 97.2621C180.797 96.9148 178.692 96.6254 176.725 95.9566C171.294 94.1094 166.738 90.9704 163.065 86.4694C160.13 82.8734 158.435 78.7879 157.622 74.3076C156.665 69.0358 157.522 63.9279 159.473 58.9964C160.793 55.6595 162.717 52.7024 165.354 50.2376C165.554 50.0511 165.664 49.7684 165.816 49.4018C165.901 49.2302 165.987 49.1873 166.072 49.1444C167.763 48.1798 169.525 48.6888 171.272 48.8918ZM364.85 94.8646C366.616 94.8834 368.38 95.1236 370.146 95.262C372.294 95.4305 374.442 95.6423 376.595 95.7251C378.655 95.8044 380.723 95.6918 382.783 95.7637C383.798 95.7992 384.833 95.9787 385.798 96.2658C386.127 96.3636 386.27 96.99 386.498 97.3748C386.184 97.468 385.877 97.5876 385.556 97.6475C385.184 97.717 384.8 97.7341 384.356 97.7141C380.072 97.5747 375.853 97.4636 371.633 97.4307C369.924 97.4174 368.214 97.6374 366.505 97.6276C365.667 97.6228 364.827 97.3493 363.995 97.1726C363.126 96.9884 362.867 96.2681 363.191 95.7422C363.468 95.2903 364.28 94.8585 364.85 94.8646ZM183.991 52.4546C184.957 57.0595 185.851 61.6801 186.798 66.2892C187.284 68.6555 186.706 69.6376 184.671 70.7865C181.983 72.3045 179.382 73.9955 176.812 75.7202C175.525 76.5841 174.469 76.8847 173.764 76.2021C173.098 75.5576 172.989 74.9901 173.877 74.3855C176.657 72.4934 179.449 70.6145 182.136 68.591C182.721 68.1505 183.248 67.0987 183.188 66.3827C182.967 63.7681 182.501 61.1742 182.099 58.5773C181.931 57.4937 181.689 56.422 181.481 55.2152C181.382 54.1507 181.097 53.1818 181.251 52.2931C181.348 51.736 182.05 50.9755 182.579 50.8801C183.517 50.711 183.834 51.7047 183.991 52.4546ZM361.159 41.695C361.316 41.8588 361.402 42.305 361.291 42.4678C360.762 43.2489 360.154 43.9775 359.509 44.789C357.429 47.6249 355.439 50.4155 353.367 53.1447C353.096 53.5021 352.218 53.8427 351.942 53.674C351.238 53.245 351.872 52.7873 352.163 52.3012C354.1 49.0748 355.974 45.8117 357.893 42.5751C358.777 41.0848 360.213 40.7064 361.159 41.695ZM302.15 0.00102067C302.489 0.0293998 302.87 0.438516 303.099 0.775998C303.938 2.01417 303.497 3.40597 303.33 4.6923C303.038 6.93669 302.511 9.14901 302.1 11.3781C301.908 12.4192 301.757 13.4681 301.588 14.6424C301.249 16.3895 300.881 18.002 300.578 19.6272C300.029 22.5791 299.538 25.5423 298.986 28.4937C298.525 30.9559 298.027 33.4111 297.519 35.8637C296.685 39.8904 295.856 43.9188 294.964 47.9324C294.719 49.0336 293.861 49.4461 293.158 48.9192C292.921 48.7415 292.684 48.2861 292.741 48.0224C294.056 41.8831 295.466 35.7642 296.742 29.6168C297.681 25.097 298.352 20.5191 299.331 16.0092C300.263 11.7128 300.743 7.40547 300.605 3.00885C300.582 2.24837 300.938 1.44519 301.248 0.718151C301.388 0.388787 301.861 -0.023208 302.15 0.00102067ZM232.464 30.49C232.711 30.9083 232.965 31.3224 233.216 31.8697C233.635 34.094 234.066 36.184 234.466 38.2808C234.668 39.3376 234.823 40.4047 234.974 41.4711C235.012 41.7359 234.952 42.0159 234.937 42.289C234.568 42.2271 233.972 42.29 233.868 42.0823C233.33 41.0129 232.846 39.8992 232.482 38.7528C232.065 37.4396 231.891 36.0368 231.42 34.7493C231.163 34.0447 230.462 33.5315 230.054 32.8692C229.701 32.2964 229.286 31.6407 229.269 31.0108C229.258 30.6065 229.863 29.9273 230.292 29.8238C231.041 29.6427 231.933 29.5926 232.464 30.49Z"
                                          fill="#00160A"/>
                                    <path d="M146.949 158.831C148.474 158.422 149.577 157.596 149.414 156.987C149.251 156.377 147.882 156.214 146.357 156.622C144.832 157.031 143.728 157.857 143.892 158.466C144.055 159.076 145.424 159.239 146.949 158.831Z"
                                          fill="#FFB61D"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M157.444 153.873C158.533 153.465 159.161 152.64 158.936 152.03C158.726 151.42 157.92 151.257 157.047 151.665C156.088 152.074 155.233 152.899 155.229 153.509C155.237 154.119 156.27 154.282 157.444 153.873Z"
                                          fill="#FFB61D"/>
                                </svg>
                            </div>
                            <div class="start_btn">
                                <a class="yellow_btn bg_yellow" id="backtodashboard"
                                   style="background: transparent; border: 1px solid; border-color: #F5C042; color: #000;">DASHBOARD</a>
                                <a class="addfunds yellow_btn bg_yellow" href="#">ADD FUNDS TO
                                    START <?php echo $_GET['platform']; ?></a>
                            </div>
                        </div>
                    </div><!--row-->
                </div>
            </div><!--page_content-->
        </div><!--page-container-->


        <!-- Start Funds -->
        <!--   <div class="fund-section">
       <div id="page-container">
          <div class="page_heads text-center">
             <div class="logo">
                <img src="./wizard-v2/images/Yeesshh-alto.png">
             </div>
             <div class="page_title">
                <h1 class="full_campaing_list">Add funds to your account</h1>
             </div>
          </div>
          <div class="manage-fund-section">
          <div class="main-fund">
             <div class="fund-title">
                <h2>Choose payment method</h2>
             </div>
             <div class="fund-payment-card" id="check-field">
                <ul class="check_items" id="campaign_url_store_for_removal_achal">
                   <input type="hidden" name="campaign_url_store_for_removal" value="C=[external_id]">
                   <li>
                      <label class="opt_selt">
                        <span class="checkmark-title">Bitcoin <img src=""></span>
                      <input type="radio" name="tracing_system" value="[clickID],[value]" class="mydsp">
                      <input type="radio" name="tracing_system" value="{clickID},{value}" class="yeesshh" style="display: none;">
                      <span class="checkmark"></span>
                      </label>
                   </li>
                   <li>
                      <label class="opt_selt">
                        <span class="checkmark-title">Credit card<img src=""></span>
                      <input type="radio" name="tracing_system" value="[external_id]" class="mydsp">
                      <input type="radio" name="tracing_system" value="{external_id}" class="yeesshh" style="display: none;">
                      <span class="checkmark"></span>
                      </label>
                   </li>
                   <li>
                      <label class="opt_selt">
                        <span class="checkmark-title">Wile Transfor<img src=""></span>
                      <input type="radio" name="tracing_system" value="[publisher_data1],[payout_amount]" class="mydsp">
                      <input type="radio" name="tracing_system" value="{publisher_data1},{payout_amount}" class="yeesshh" style="display: none;">
                      <span class="checkmark"></span>
                      </label>
                   </li>
                   <li>
                      <label class="opt_selt">
                        <span class="checkmark-title">Pay Pal<img src=""></span>
                      <input type="radio" name="tracing_system" value="[pid]" class="mydsp">
                      <input type="radio" name="tracing_system" value="{pid}" class="yeesshh" style="display: none;">
                      <span class="checkmark"></span>
                      </label>
                   </li>
                    <li>
                      <label class="opt_selt">
                        <span class="checkmark-title">Webmoney<img src=""></span>
                      <input type="radio" name="tracing_system" value="[pid]" class="mydsp">
                      <input type="radio" name="tracing_system" value="{pid}" class="yeesshh" style="display: none;">
                      <span class="checkmark"></span>
                      </label>
                   </li>
                   <li>
                      <label class="opt_selt">
                        <span class="checkmark-title">Paxum<img src=""></span>
                      <input type="radio" name="tracing_system" value="[pid]" class="mydsp">
                      <input type="radio" name="tracing_system" value="{pid}" class="yeesshh" style="display: none;">
                      <span class="checkmark"></span>
                      </label>
                   </li>
                </ul>
             </div>
          </div>
          <div class="fund-ammount-inner">
            <div class="fund-ammount">
              <label>Amount in USD:<span>*</span></label>
              <input type="" name="">
              <p>*Minimum deposit:$100, Max deposit:$1000</p>
          </div>
          <div class="fund-condition">
              <input type="checkbox" name="">
              <p>I agree with <a href="#"><strong>terms and conditions</strong></a></p>
          </div>
          <div class="fund-customer">
              <h5>Are you a new customer? Read Below...</h5>
              <p>
                In case your paypal address has never been used on my yeesshh.com, Paypal
                operation will be successful and you will receive right away an alectronic
                IO to sign. Once signed, your credit will be added to your my.yeesshh account
                within minutes.</p>
                <p>In cases we detect your already used that Paypal address with Yeesshh for a banned
                   account, your account will be suspended and you will not be entitled to a refund</p>
          </div>
            <div class="steps_btn">
                <button data-feed="" class="second_step_process_back">Dashboard</button>
                <button data-feed="" class="second_step_process">Proceed</button>
            </div>
       </div>
    </div>
</div>
 -->


    </div><!--main-content-->
    <div class="live_chat">
        <a href="#">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="https://www.w3.org/2000/svg">
                <path d="M21 11.5C21.0034 12.8199 20.6951 14.1219 20.1 15.3C19.3944 16.7118 18.3098 17.8992 16.9674 18.7293C15.6251 19.5594 14.0782 19.9994 12.5 20C11.1801 20.0035 9.87812 19.6951 8.7 19.1L3 21L4.9 15.3C4.30493 14.1219 3.99656 12.8199 4 11.5C4.00061 9.92179 4.44061 8.37488 5.27072 7.03258C6.10083 5.69028 7.28825 4.6056 8.7 3.90003C9.87812 3.30496 11.1801 2.99659 12.5 3.00003H13C15.0843 3.11502 17.053 3.99479 18.5291 5.47089C20.0052 6.94699 20.885 8.91568 21 11V11.5Z"
                      stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
    </div>
</div><!-- container-->


<script src="plugins/select2/select2.min.js"></script>

<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

<script charset="utf-8" type="text/javascript" src="https://js.hsforms.net/forms/v2.js"></script>
<!-- common js for common menu -->
<script charset="utf-8" type="text/javascript" src="common_menu.js"></script>

<script type="text/javascript" src="fnon.min.js"></script>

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


<!-- Country Select 2 Define --->

<script type="text/javascript">
    var isVIP = <?php echo $isVIP ? 'true' : 'false' ?>;
    var $exampleMulti = $('#country').select2({

        placeholder: "Select a Country",
        allowClear: true

    });


    $('.clear_all_button a').click(function (event) {

        event.preventDefault();

        $("#country").val(null).trigger("change")
        $('input[name="maxbid"]').val('');
        $('.recomended_button').html('Recommended 1$');
    });

    $(document.body).on("change", "#country", function () {

        var country = $(this).val();

        var countrycode = country;

        var types = $('#types').val();

        var getplatform = "<?php echo $_GET['platform']; ?>";

        var types;

        if (types == '') {

            types = 'myDsp';

        } else {
            types = $('#types').val();
        }
        var mobileanddesktop = $("input[name='traffic_from']:checked").val();
        //  console.log(mobileanddesktop);

        //Ajax url define for country

        var url = "mobile_2days_data.php";
        var url1 = "desktop_2days.php";

        if (types == 'myDsp') {
            var url = "mobile_2days_data_for_Premium_pops.php";
            var url1 = "desktop_2days__for_Premium_pops.php";
        }


        $('#mobile_table table').DataTable().destroy();

        $('#desktop_table table').DataTable().destroy();


        $.ajax({
            type: 'POST',
            url: url,
            data: {country: countrycode},
            success: function (data) {


                $("#mobile_table table tbody tr").remove();

                $('#mobile_table table').find('tbody').append(data);

                $('#mobile_table table').DataTable();

                $('.country_data_append').empty().append(data);

                var amountvalue = [];

                var avoid = '$';
                // Change The recomended_button On The basis on Choose Device
                if (mobileanddesktop == 'mobile') {

                    $('.country_data_append tr').find("td:nth-child(5)").each(function () {

                        myString = $(this).html().replace(avoid, '');

                        amountvalue.push(myString);

                    });
                    let numberArray = amountvalue.map(Number)

                    var max = Math.max.apply(Math, numberArray);

                    if ((max != "-Infinity") && (country.length > 0)) {

                        var result = 'Recommended ' + max + '$';

                        $('.recomended_button').html(result);
                    } else {
                        $('.recomended_button').html('Recommended 1$');
                    }

                }
            }
        });


        $.ajax({
            type: 'POST',
            url: url1,
            data: {country: countrycode},
            success: function (data) {
                $("#desktop_table table tbody tr").remove();
                $('#desktop_table table').find('tbody').append(data);

                $('#desktop_table table').DataTable();
                // Change The recomended_button On The basis on Choose Device
                $('.country_data_append').empty().append(data);
                var amountvalue = [];
                var avoid = '$';
                if (mobileanddesktop == 'desktop') {
                    $('.country_data_append tr').find("td:nth-child(5)").each(function () {
                        myString = $(this).html().replace(avoid, '');
                        amountvalue.push(myString);
                    });
                    let numberArray = amountvalue.map(Number)
                    var max = Math.max.apply(Math, numberArray);
                    if ((max != "-Infinity") && (country.length > 0)) {
                        var result = 'Recommended ' + max + '$';
                        $('.recomended_button').html(result);
                    } else {
                        $('.recomended_button').html('Recommended 1$');
                    }

                }


            }
        });

        /* Remove Limit Error message */
        let maxbiidd = $('#wizardpagecpmcehcke').val();
        let selectedcountry = $(this).val();
        if (maxbiidd > 10) {
            if (selectedcountry.length > 1) {
                $('.c_country_erro').html(isVIP ? 'Please limit your targeting to only one country' : 'Due to your CPM bid, please limit your targeting to only one country');
                return false;
            } else if (!selectedcountry.length) {
                $('.c_country_erro').html(isVIP ? 'Please select one of the countries' : 'Please Choose at least one Country');
                return false;
            } else {
                $('.c_country_erro').html('');
            }
        }
        if (maxbiidd <= 10) {
            if (selectedcountry.length >= 1) {
                if (selectedcountry.length > 1 && isVIP) {
                    $('.c_country_erro').html('Please limit your targeting to only one country');
                    return false;
                } else {
                    $('.c_country_erro').html('');
                }
            }
        }

    });


    var obj = [];

    $(".alleurope").on("click", function () {


        var adasd = $(this).attr('class');

        var str2 = 'button_click_once';

        var str2founf = adasd.search(str2);

        if (str2founf < 0) {

            $(".europe").each(function () {

                var code = $(this).attr('data-code');

                obj.push(code);

            });

            $(this).parent().parent().find('.button_click_once').removeClass('button_click_once');

            $(this).addClass('button_click_once');

            $exampleMulti.val(obj).trigger("change");


        } else {


            $(this).removeClass('button_click_once');


            $exampleMulti.val(null).trigger("change");

        }


    });

    $(".allnothamerica").on("click", function () {

        var obj = [];

        var adasd = $(this).attr('class');

        var str2 = 'button_click_once';

        var str2founf = adasd.search(str2);

        if (str2founf < 0) {


            $(".north_america").each(function () {

                var code = $(this).attr('data-code');

                obj.push(code);

            });

            $(this).parent().parent().find('.button_click_once').removeClass('button_click_once');

            $(this).addClass('button_click_once');

            $exampleMulti.val(obj).trigger("change");

        } else {

            $(this).removeClass('button_click_once');

            $exampleMulti.val(null).trigger("change");


        }

    });


    $(".allsouthamerica").on("click", function () {

        var obj = [];

        var adasd = $(this).attr('class');

        var str2 = 'button_click_once';

        var str2founf = adasd.search(str2);

        if (str2founf < 0) {


            $(".south_america").each(function () {

                var code = $(this).attr('data-code');

                obj.push(code);

            });

            $(this).parent().parent().find('.button_click_once').removeClass('button_click_once');

            $(this).addClass('button_click_once');

            $exampleMulti.val(obj).trigger("change");

        } else {

            $(this).removeClass('button_click_once');

            $exampleMulti.val(null).trigger("change");


        }

    });

    $(".allafrica").on("click", function () {

        var obj = [];

        var adasd = $(this).attr('class');

        var str2 = 'button_click_once';

        var str2founf = adasd.search(str2);

        if (str2founf < 0) {


            $(".africa").each(function () {

                var code = $(this).attr('data-code');

                obj.push(code);

            });

            $(this).parent().parent().find('.button_click_once').removeClass('button_click_once');

            $(this).addClass('button_click_once');

            $exampleMulti.val(obj).trigger("change");

        } else {

            $(this).removeClass('button_click_once');

            $exampleMulti.val(null).trigger("change");


        }

    });

    $(".allasia").on("click", function () {

        var obj = [];

        var adasd = $(this).attr('class');

        var str2 = 'button_click_once';

        var str2founf = adasd.search(str2);

        if (str2founf < 0) {


            $(".asia").each(function () {

                var code = $(this).attr('data-code');

                obj.push(code);

            });

            $(this).parent().parent().find('.button_click_once').removeClass('button_click_once');

            $(this).addClass('button_click_once');

            $exampleMulti.val(obj).trigger("change");

        } else {

            $(this).removeClass('button_click_once');

            $exampleMulti.val(null).trigger("change");


        }


    });

    $(".alltier_1").on("click", function () {

        var obj = [];

        var adasd = $(this).attr('class');

        var str2 = 'button_click_once';

        var str2founf = adasd.search(str2);

        if (str2founf < 0) {


            $(".tier1").each(function () {

                var code = $(this).attr('data-code');

                obj.push(code);

            });

            $(this).parent().parent().find('.button_click_once').removeClass('button_click_once');

            $(this).addClass('button_click_once');

            $exampleMulti.val(obj).trigger("change");

        } else {

            $(this).removeClass('button_click_once');

            $exampleMulti.val(null).trigger("change");


        }


    });

    $(".alltier_2").on("click", function () {

        var obj = [];

        var adasd = $(this).attr('class');

        var str2 = 'button_click_once';

        var str2founf = adasd.search(str2);

        if (str2founf < 0) {

            $(".tier2").each(function () {

                var code = $(this).attr('data-code');

                obj.push(code);

            });

            $(this).parent().parent().find('.button_click_once').removeClass('button_click_once');

            $(this).addClass('button_click_once');

            $exampleMulti.val(obj).trigger("change");

        } else {

            $(this).removeClass('button_click_once');

            $exampleMulti.val(null).trigger("change");


        }

    });

    $(".alltier_3").on("click", function () {

        var obj = [];

        var adasd = $(this).attr('class');

        var str2 = 'button_click_once';

        var str2founf = adasd.search(str2);

        if (str2founf < 0) {

            $(".tier3").each(function () {

                var code = $(this).attr('data-code');

                obj.push(code);

            });

            $(this).parent().parent().find('.button_click_once').removeClass('button_click_once');

            $(this).addClass('button_click_once');

            $exampleMulti.val(obj).trigger("change");

        } else {

            $(this).removeClass('button_click_once');

            $exampleMulti.val(null).trigger("change");


        }


    });


</script>


<script type="text/javascript">


    $(document).ready(function () {

        $("input[name='tracing_system']").change(function () {

            var sdsaf = $('input[name="campaign_url_store_for_removal"]').val();
            if (sdsaf.slice(-1) == "&") {
                darepl = sdsaf.substr(0, sdsaf.length - 1);
            } else {
                darepl = sdsaf;
            }
            if (darepl != 'null') {
                var sd = $('#url').val();
                var ads = sd.replace(darepl, '');
                var adss = ads.replace('?&', "?").replace('&&', "&");
                $('#url').val(adss);

            }

            $('#clickid_parameter_name').prop('readonly', true);
            $('#conversion_value_url').prop('readonly', true);

            $('#clickid_parameter_name').prop('disabled', true);
            $('#conversion_value_url').prop('disabled', true);


            if ($(this).is(":checked")) {

                /* Add myDSP Micros to make macro remove functionality */
                if ($(this).val() == '[clickID],[value]') {
                    variables.push('clickID=[CLICK_ID]', 'value=[COST]');
                    Array.prototype.remove = function () {
                        var params = Array.apply(null, arguments);

                        return $.grep(this, function (value) {
                            return $.inArray(value, params) < 0;
                        });
                    }

                    variables = variables.remove('external_id=[CLICK_ID]', 'publisher_data1=[CLICK_ID]', 'payout_amount=[COST]', 'pid=[CLICK_ID]');
                }
                if ($(this).val() == '[external_id]') {
                    variables.push('external_id=[CLICK_ID]');

                    Array.prototype.remove = function () {
                        var params = Array.apply(null, arguments);

                        return $.grep(this, function (value) {
                            return $.inArray(value, params) < 0;
                        });
                    }

                    variables = variables.remove('clickID=[CLICK_ID]', 'value=[COST]', 'publisher_data1=[CLICK_ID]', 'payout_amount=[COST]', 'pid=[CLICK_ID]');

                    console.log(variables);

                }
                if ($(this).val() == '[publisher_data1],[payout_amount]') {
                    variables.push('publisher_data1=[CLICK_ID]', 'payout_amount=[COST]');
                    Array.prototype.remove = function () {
                        var params = Array.apply(null, arguments);

                        return $.grep(this, function (value) {
                            return $.inArray(value, params) < 0;
                        });
                    }

                    variables = variables.remove('clickID=[CLICK_ID]', 'value=[COST]', 'external_id=[CLICK_ID]', 'pid=[CLICK_ID]');

                }
                if ($(this).val() == '[pid]') {
                    variables.push('pid=[CLICK_ID]');
                    Array.prototype.remove = function () {
                        var params = Array.apply(null, arguments);

                        return $.grep(this, function (value) {
                            return $.inArray(value, params) < 0;
                        });
                    }

                    variables = variables.remove('clickID=[CLICK_ID]', 'value=[COST]', 'external_id=[CLICK_ID]', 'publisher_data1=[CLICK_ID]', 'payout_amount=[COST]');
                }

                /* Add YEESSH Micros to make macro remove functionality */
                if ($(this).val() == '{clickID},{value}') {
                    variables.push('clickID={conversion}', 'value={bid}');
                    Array.prototype.remove = function () {
                        var params = Array.apply(null, arguments);

                        return $.grep(this, function (value) {
                            return $.inArray(value, params) < 0;
                        });
                    }

                    variables = variables.remove('external_id={conversion}', 'publisher_data1={conversion}', 'payout_amount={bid}', 'pid={conversion}');
                }
                if ($(this).val() == '{external_id}') {
                    variables.push('external_id={conversion}');
                    Array.prototype.remove = function () {
                        var params = Array.apply(null, arguments);

                        return $.grep(this, function (value) {
                            return $.inArray(value, params) < 0;
                        });
                    }

                    variables = variables.remove('clickID={conversion}', 'value={bid}', 'publisher_data1={conversion}', 'payout_amount={bid}', 'pid={conversion}');
                }
                if ($(this).val() == '{publisher_data1},{payout_amount}') {
                    variables.push('publisher_data1={conversion}', 'payout_amount={bid}');
                    Array.prototype.remove = function () {
                        var params = Array.apply(null, arguments);

                        return $.grep(this, function (value) {
                            return $.inArray(value, params) < 0;
                        });
                    }

                    variables = variables.remove('clickID={conversion}', 'value={bid}', 'external_id={conversion}', 'pid={conversion}');
                }
                if ($(this).val() == '{pid}') {
                    variables.push('pid={conversion}');
                    Array.prototype.remove = function () {
                        var params = Array.apply(null, arguments);

                        return $.grep(this, function (value) {
                            return $.inArray(value, params) < 0;
                        });
                    }

                    variables = variables.remove('clickID={conversion}', 'value={bid}', 'external_id={conversion}', 'publisher_data1={conversion}', 'payout_amount={bid}');
                }


                var val = $(this).val();

                $('.tracing_system_others').prop('checked', false);


                $('#postbackurlcopy').removeClass("copied").text('Copy');


                const myArray = val.split(",");


                /* Remove For First Macros */

                var click = myArray[0];

                var fsdfsdffs = click.replace('[', '');

                var fdshgrw = fsdfsdffs.replace(']', '');

                var inbetweenvakue = fdshgrw.replace('{', '');

                var Finalltweenvakue = inbetweenvakue.replace('}', '');

                $('#clickid_parameter_name').val(Finalltweenvakue);


                /* Define the XML URL */

                var types = $('#types').val();

                var url;

                if (types == 'myDsp') {

                    url = 'https://mydsp.yeesshh.com/conversion?c=';

                } else {

                    url = 'https://xml.yeesshh.com/conversion?c=';

                }


                if (myArray[1]) {


                    /* Remove the Brackets for second macros */

                    var click1 = myArray[1];

                    var fsdfsdffs1 = click1.replace('[', '');

                    var fdshgrw1 = fsdfsdffs1.replace(']', '');

                    var inbetweenvakue1 = fdshgrw1.replace('{', '');

                    var Finalltweenvakue1 = inbetweenvakue1.replace('}', '');

                    $('#conversion_value_url').val(Finalltweenvakue1);


                    /* Hidden Filled of campaing URL */

                    var dasaf = $('input[name="campaign_url_store_for_removal"]').val();


                    if (dasaf != 'null') {

                        var faa = $('.campaing_url').val();


                        faa = faa.replace(dasaf, '');


                        if (faa.indexOf('?') != -1) {
                            faa = faa;
                        } else {
                            faa = faa + '?';
                        }

                        if (faa.substr(faa.length - 1) == '?') {
                            faa = faa;
                        } else {
                            if (faa.substr(faa.length - 1) != '&') {
                                faa = faa + '&';
                            }
                        }


                        /* Getting Platform Type */
                        var platformType = $('#types').val();

                        if (platformType == 'yeessh') {

                            /* Hidden Filled value added of campaing URL */
                            var ddahg = Finalltweenvakue + '={conversion}&' + Finalltweenvakue1 + '={bid}';
                            $('input[name="campaign_url_store_for_removal"]').val(ddahg);

                            /* Campaign URL Filled value added of campaing URL */
                            var campaign_url = faa + Finalltweenvakue + '={conversion}&' + Finalltweenvakue1 + '={bid}';
                            $('.campaing_url').val(campaign_url);


                            $('#url').css("height", "auto");
                            var asd = $('#url').get(0).scrollHeight + 20;
                            $('#url').css("height", (asd) + "px");
                            $('#url').css("overflowY", "hidden");

                            /* XML URL Entry */


                            $('#xml_url_final').val(url + myArray[0] + '&VALUE=' + myArray[1]);
                            $('#xml_url_final').css("height", "auto");
                            var asd = $('#xml_url_final').get(0).scrollHeight;
                            $('#xml_url_final').css("height", (asd) + "px");
                            $('#xml_url_final').css("overflowY", "hidden");


                        } else {

                            /* Hidden Filled value added of campaing URL */
                            var ddahg = Finalltweenvakue + '=[CLICK_ID]&' + Finalltweenvakue1 + '=[COST]';
                            $('input[name="campaign_url_store_for_removal"]').val(ddahg);

                            /* Campaign URL Filled value added of campaing URL */
                            var campaign_url = faa + Finalltweenvakue + '=[CLICK_ID]&' + Finalltweenvakue1 + '=[COST]';
                            $('.campaing_url').val(campaign_url);


                            $('#url').css("height", "auto");
                            var asd = $('#url').get(0).scrollHeight + 20;
                            $('#url').css("height", (asd) + "px");
                            $('#url').css("overflowY", "hidden");

                            /* XML URL Entry */


                            $('#xml_url_final').val(url + myArray[0] + '&VALUE=' + myArray[1]);
                            $('#xml_url_final').css("height", "auto");
                            var asd = $('#xml_url_final').get(0).scrollHeight;
                            $('#xml_url_final').css("height", (asd) + "px");
                            $('#xml_url_final').css("overflowY", "hidden");
                        }


                    } else {

                        var faa = $('.campaing_url').val();

                        if (faa.indexOf('?') != -1) {
                            faa = faa;
                        } else {
                            faa = faa + '?';
                        }


                        if (faa.substr(faa.length - 1) == '?') {
                            faa = faa;
                        } else {
                            if (faa.substr(faa.length - 1) != '&') {
                                faa = faa + '&';
                            }
                        }


                        /* Getting Platform Type */
                        var platformType = $('#types').val();

                        if (platformType == 'yeessh') {

                            var dda = Finalltweenvakue + '={conversion}&' + Finalltweenvakue1 + '={bid}';
                            $('input[name="campaign_url_store_for_removal"]').val(dda);


                            var campaign_url = faa + Finalltweenvakue + '={conversion}&' + Finalltweenvakue1 + '={bid}';
                            $('.campaing_url').val(campaign_url);

                            $('#url').css("height", "auto");
                            var asd = $('#url').get(0).scrollHeight + 20;
                            $('#url').css("height", (asd) + "px");
                            $('#url').css("overflowY", "hidden");

                            $('#xml_url_final').val(url + myArray[0] + '&VALUE=' + myArray[1]);
                            $('#xml_url_final').css("height", "auto");
                            var asd = $('#xml_url_final').get(0).scrollHeight;
                            $('#xml_url_final').css("height", (asd) + "px");
                            $('#xml_url_final').css("overflowY", "hidden");

                        } else {

                            var dda = Finalltweenvakue + '=[CLICK_ID]&' + Finalltweenvakue1 + '=[COST]';
                            $('input[name="campaign_url_store_for_removal"]').val(dda);

                            var campaign_url = faa + Finalltweenvakue + '=[CLICK_ID]&' + Finalltweenvakue1 + '=[COST]';
                            $('.campaing_url').val(campaign_url);


                            $('#url').css("height", "auto");
                            var asd = $('#url').get(0).scrollHeight + 20;
                            $('#url').css("height", (asd) + "px");
                            $('#url').css("overflowY", "hidden");

                            $('#xml_url_final').val(url + myArray[0] + '&VALUE=' + myArray[1]);
                            $('#xml_url_final').css("height", "auto");
                            var asd = $('#xml_url_final').get(0).scrollHeight;
                            $('#xml_url_final').css("height", (asd) + "px");
                            $('#xml_url_final').css("overflowY", "hidden");


                        }
                    }

                } else {


                    /* Hidden Filled of campaing URL */

                    var dasaf = $('input[name="campaign_url_store_for_removal"]').val();

                    $('#conversion_value_url').val(' ');
                    if (dasaf != 'null') {

                        var faa = $('.campaing_url').val();
                        faa = faa.replace(dasaf, '');

                        if (faa.indexOf('?') != -1) {
                            faa = faa;
                        } else {
                            faa = faa + '?';
                        }

                        if (faa.substr(faa.length - 1) == '?') {
                            faa = faa;
                        } else {
                            if (faa.substr(faa.length - 1) != '&') {
                                faa = faa + '&';
                            }
                        }

                        /* Getting Platform Type */
                        var platformType = $('#types').val();

                        if (platformType == 'yeessh') {

                            /* Hidden Filled value added of campaing URL */
                            var ddahg = Finalltweenvakue + '={conversion}';
                            $('input[name="campaign_url_store_for_removal"]').val(ddahg);

                            /* Campaign URL Filled value added of campaing URL */
                            var campaign_url = faa + Finalltweenvakue + '={conversion}';
                            $('.campaing_url').val(campaign_url);


                            $('#url').css("height", "auto");
                            var asd = $('#url').get(0).scrollHeight + 20;
                            $('#url').css("height", (asd) + "px");
                            $('#url').css("overflowY", "hidden");

                            /* XML URL Entry */


                            $('#xml_url_final').val(url + myArray[0]);
                            $('#xml_url_final').css("height", "auto");
                            var asd = $('#xml_url_final').get(0).scrollHeight;
                            $('#xml_url_final').css("height", (asd) + "px");
                            $('#xml_url_final').css("overflowY", "hidden");


                        } else {

                            /* Hidden Filled value added of campaing URL */
                            var ddahg = Finalltweenvakue + '=[CLICK_ID]';
                            $('input[name="campaign_url_store_for_removal"]').val(ddahg);

                            /* Campaign URL Filled value added of campaing URL */
                            var campaign_url = faa + Finalltweenvakue + '=[CLICK_ID]';
                            $('.campaing_url').val(campaign_url);


                            $('#url').css("height", "auto");
                            var asd = $('#url').get(0).scrollHeight + 20;
                            $('#url').css("height", (asd) + "px");
                            $('#url').css("overflowY", "hidden");

                            /* XML URL Entry */


                            $('#xml_url_final').val(url + myArray[0]);
                            $('#xml_url_final').css("height", "auto");
                            var asd = $('#xml_url_final').get(0).scrollHeight;
                            $('#xml_url_final').css("height", (asd) + "px");
                            $('#xml_url_final').css("overflowY", "hidden");
                        }


                    } else {

                        var faa = $('.campaing_url').val();

                        if (faa.indexOf('?') != -1) {
                            faa = faa;
                        } else {
                            faa = faa + '?';
                        }

                        if (faa.substr(faa.length - 1) == '?') {
                            faa = faa;
                        } else {
                            if (faa.substr(faa.length - 1) != '&') {
                                faa = faa + '&';
                            }
                        }

                        /* Getting Platform Type */
                        var platformType = $('#types').val();

                        if (platformType == 'yeessh') {

                            var dda = Finalltweenvakue + '={conversion}';
                            $('input[name="campaign_url_store_for_removal"]').val(dda);


                            var campaign_url = faa + Finalltweenvakue + '={conversion}';
                            $('.campaing_url').val(campaign_url);

                            $('#url').css("height", "auto");
                            var asd = $('#url').get(0).scrollHeight + 20;
                            $('#url').css("height", (asd) + "px");
                            $('#url').css("overflowY", "hidden");

                            $('#xml_url_final').val(url + myArray[0]);
                            $('#xml_url_final').css("height", "auto");
                            var asd = $('#xml_url_final').get(0).scrollHeight;
                            $('#xml_url_final').css("height", (asd) + "px");
                            $('#xml_url_final').css("overflowY", "hidden");

                        } else {

                            var dda = Finalltweenvakue + '=[CLICK_ID]';
                            $('input[name="campaign_url_store_for_removal"]').val(dda);

                            var campaign_url = faa + Finalltweenvakue + '=[CLICK_ID]';
                            $('.campaing_url').val(campaign_url);


                            $('#url').css("height", "auto");
                            var asd = $('#url').get(0).scrollHeight + 20;
                            $('#url').css("height", (asd) + "px");
                            $('#url').css("overflowY", "hidden");

                            $('#xml_url_final').val(url + myArray[0]);
                            $('#xml_url_final').css("height", "auto");
                            var asd = $('#xml_url_final').get(0).scrollHeight;
                            $('#xml_url_final').css("height", (asd) + "px");
                            $('#xml_url_final').css("overflowY", "hidden");


                        }
                    }
                }

            }
        });
    })


</script>


<!-- Campaign URL Validation -->

<script type="text/javascript">


    function f1(el) {
        var val = el.value;
        return val.slice(0, el.selectionStart).length;
    }


    $('#url').keyup(function () {

        var adsdr = $(this).val();


        if (/^(http|https|ftp):\/\/[a-z0-9]+([\-\.]{1}[a-z0-9]+)*\.[a-z]{2,10}(:[0-9]{1,5})?(\/.*)?$/i.test(adsdr)) {

            $('.c_campaignurl_erro').html('');
            $('.fourth_step_process').prop("disabled", false);

        } else {

            $('.c_campaignurl_erro').html('Enter a valid URL');

            $('.fourth_step_process').prop("disabled", true);

            return false;

        }

    });
    /*  Micro functionality  */
    var variables = [];

    function onlyUnique(value, index, self) {
        return self.indexOf(value) === index;
    }

    var idfs = "<?php echo $id; ?>";
    var tyype = "<?php echo $_GET['platform']; ?>";

    if (idfs) {
        $.each($(".campaing_url_catenation:checked"), function () {
            variables.push($(this).val());
        });
        if (tyype == 'dsp') {
            $.each($("input[name='tracing_system']:checked"), function () {

                if ($(this).val() == '{clickID},{value}') {
                    variables.push('clickID={conversion}', 'value={bid}');
                } else if ($(this).val() == '{external_id}') {
                    variables.push('external_id={conversion}');
                } else if ($(this).val() == '{publisher_data1},{payout_amount}') {
                    variables.push('publisher_data1={conversion}', 'payout_amount={bid}');
                } else if ($(this).val() == '{pid}') {
                    variables.push('pid={conversion}');
                }
            });
        } else {
            $.each($("input[name='tracing_system']:checked"), function () {

                if ($(this).val() == '[clickID],[value]') {
                    variables.push('clickID=[CLICK_ID]', 'value=[COST]');
                } else if ($(this).val() == '[external_id]') {
                    variables.push('external_id=[CLICK_ID]');
                } else if ($(this).val() == '[publisher_data1],[payout_amount]') {
                    variables.push('publisher_data1=[CLICK_ID]', 'payout_amount=[COST]');
                } else if ($(this).val() == '[pid]') {
                    variables.push('pid=[CLICK_ID]');
                }
            });
        }
    }


    $('.campaing_url').keyup(function (event) {

        let url = $(this).val();
        if (url[url.length - 1] == '&') {

            let valll = $(this).val().slice(0, -1);
            $(this).val(valll);
        }
        if (url[url.length - 1] == '?') {
            let vall = $(this).val().slice(0, -1);
            $(this).val(vall);
        }


        if (event.keyCode == 8 || event.keyCode == 46) {
            let url = $(this).val();
            let result = url.substr(url.indexOf('?') + 1);
            result = result.split('&');
            unique_selection = variables.filter(onlyUnique);

            let before_ = "";
            if (url.indexOf('?') > -1) {
                before_ = url.substring(0, url.indexOf('?'));
                const after_ = url.substring(url.indexOf('?') + 1);
                const splitampersand = after_.split("&");
                const is_equal = unique_selection.sort((a, b) => splitampersand.indexOf(a) - splitampersand.indexOf(b));
                const difference = is_equal.filter(v => splitampersand.indexOf(v) > -1);
                variables = difference;
                let variableDeleted = unique_selection.filter(x => !difference.includes(x));
                const join_difference = difference.join("&");
                $(this).val(`${before_}?${join_difference}`);

                $.each(variableDeleted, (index, value) => {
                    $(`input[value="${value}"]`).prop('checked', false).trigger('change').removeClass('firstimeclick').parent().removeClass('macro_onclick');
                    if ($(".tracing_system_others").is(":checked")) {
                        if ($('input[name="campaign_url_store_for_removal"]').val() != "") {
                            var ar = $('input[name="campaign_url_store_for_removal"]').val();
                            if (ar[ar.length - 1] == '&') {
                                ar = ar.slice(0, -1);
                            }
                            var arr = ar.split('&');
                        }
                    }
                    if (`${value}` == 'publisher_data1=[CLICK_ID]' || `${value}` == 'payout_amount=[COST]') {
                        var uurl = $(this).val().replace('publisher_data1=[CLICK_ID]', '').replace('payout_amount=[COST]', '');
                        $(this).val(uurl);
                        $('input[name="tracing_system"]').prop('checked', false).trigger('change').parent().removeClass('first_click');
                        $('#clickid_parameter_name').val('');
                        $('#conversion_value_url').val('');
                        $('#xml_url_final').val('');
                        if (`${value}` == 'publisher_data1=[CLICK_ID]') {
                            var removeItem = 'payout_amount=[COST]';
                            variables.splice($.inArray(removeItem, variables), 1);
                        } else {
                            var removeItem = 'publisher_data1=[CLICK_ID]';
                            variables.splice($.inArray(removeItem, variables), 1);
                        }
                    } else if (`${value}` == 'clickID=[CLICK_ID]' || `${value}` == 'value=[COST]') {
                        var uurl = $(this).val().replace('clickID=[CLICK_ID]', '').replace('value=[COST]', '');
                        $(this).val(uurl);
                        $('input[name="tracing_system"]').prop('checked', false).trigger('change').parent().removeClass('first_click');
                        $('#clickid_parameter_name').val('');
                        $('#conversion_value_url').val('');
                        $('#xml_url_final').val('');
                        if (`${value}` == 'clickID=[CLICK_ID]') {
                            var removeItem = 'value=[COST]';
                            variables.splice($.inArray(removeItem, variables), 1);
                        } else {
                            var removeItem = 'clickID=[CLICK_ID]';
                            variables.splice($.inArray(removeItem, variables), 1);
                        }
                    } else if (`${value}` == 'external_id=[CLICK_ID]') {
                        var uurl = $(this).val().replace('external_id=[CLICK_ID]', '');
                        $(this).val(uurl);
                        $('input[name="tracing_system"]').prop('checked', false).trigger('change').parent().removeClass('first_click');
                        $('#clickid_parameter_name').val('');
                        $('#conversion_value_url').val('');
                        $('#xml_url_final').val('');
                    } else if (`${value}` == 'pid=[CLICK_ID]') {
                        var uurl = $(this).val().replace('pid=[CLICK_ID]', '');
                        $(this).val(uurl);
                        $('input[name="tracing_system"]').prop('checked', false).trigger('change').parent().removeClass('first_click');
                        $('#clickid_parameter_name').val('');
                        $('#conversion_value_url').val('');
                        $('#xml_url_final').val('');
                    }

                    if (`${value}` == 'publisher_data1={conversion}' || `${value}` == 'payout_amount={bid}') {
                        var uurl = $(this).val().replace('publisher_data1={conversion}', '').replace('payout_amount={bid}', '');
                        $(this).val(uurl);
                        $('input[name="tracing_system"]').prop('checked', false).trigger('change').parent().removeClass('first_click');
                        $('#clickid_parameter_name').val('');
                        $('#conversion_value_url').val('');
                        $('#xml_url_final').val('');
                        if (`${value}` == 'publisher_data1={conversion}') {
                            var removeItem = 'payout_amount={bid}';
                            variables.splice($.inArray(removeItem, variables), 1);
                        } else {
                            var removeItem = 'publisher_data1={conversion}';
                            variables.splice($.inArray(removeItem, variables), 1);
                        }
                    } else if (`${value}` == 'clickID={conversion}' || `${value}` == 'value={bid}') {
                        var uurl = $(this).val().replace('clickID={conversion}', '').replace('value={bid}', '');
                        $(this).val(uurl);
                        $('input[name="tracing_system"]').prop('checked', false).trigger('change').parent().removeClass('first_click');
                        $('#clickid_parameter_name').val('');
                        $('#conversion_value_url').val('');
                        $('#xml_url_final').val('');
                        if (`${value}` == 'clickID={conversion}') {
                            var removeItem = 'value={bid}';
                            variables.splice($.inArray(removeItem, variables), 1);
                        } else {
                            var removeItem = 'clickID={conversion}';
                            variables.splice($.inArray(removeItem, variables), 1);
                        }
                    } else if (`${value}` == 'external_id={conversion}') {
                        var uurl = $(this).val().replace('external_id={conversion}', '');
                        $(this).val(uurl);
                        $('input[name="tracing_system"]').prop('checked', false).trigger('change').parent().removeClass('first_click');
                        $('#clickid_parameter_name').val('');
                        $('#conversion_value_url').val('');
                        $('#xml_url_final').val('');
                    } else if (`${value}` == 'pid={conversion}') {
                        var uurl = $(this).val().replace('pid={conversion}', '');
                        $(this).val(uurl);
                        $('input[name="tracing_system"]').prop('checked', false).trigger('change').parent().removeClass('first_click');
                        $('#clickid_parameter_name').val('');
                        $('#conversion_value_url').val('');
                        $('#xml_url_final').val('');
                    }

                    if ($(".tracing_system_others").is(":checked")) {
                        if (`${value}` == arr[0] || `${value}` == arr[1]) {
                            var uurl = $(this).val().replace(arr[0], '').replace(arr[1], '');
                            $(this).val(uurl);
                            $('input[name="tracing_system"]').prop('checked', false).trigger('change').parent().removeClass('first_click');
                            $('#clickid_parameter_name').val('');
                            $('#conversion_value_url').val('');
                            $('#xml_url_final').val('');
                            if (arr.length > 1) {
                                if (`${value}` == arr[0]) {
                                    var removeItem = arr[1];
                                    variables.splice($.inArray(removeItem, variables), 1);
                                } else {
                                    var removeItem = arr[0];
                                    variables.splice($.inArray(removeItem, variables), 1);
                                }
                            }

                        }
                    }

                });

            } else {
                before_ = url;
            }
        }

    }).keydown(function (event) {
        const t = event.target;
        if (t.value[t.selectionStart - 1] == '&' || t.value[t.selectionStart - 1] == '?') {

            if (event.which == 8) {
                var e = jQuery.Event("keyup");
                e.which = 37;
                $(this).trigger(e);
                event.preventDefault();
            }

        }
        if (t.value[t.selectionStart] == '&' || t.value[t.selectionStart] == '?') {

            if (event.which == 46) {
                var e = jQuery.Event("keyup");
                e.which = 37;
                $(this).trigger(e);
                event.preventDefault();
            }

        }
    });
    $('.campaing_url_catenation').on('click', function () {

        /* Add button value to remove micros from url */
        if ($(this).prop('checked')) {
            variables.push($(this).val());
        } else {
            var removeItem = $(this).val();
            variables.splice($.inArray(removeItem, variables), 1);
        }

        var url_srt = $('.campaing_url').val();
        if (!url_srt.trim()) {
            $('.c_campaignurl_erro').html('Please add URL First befor adding any Macros');

            return false;

        }


        var as = 0;

        var assd = $(this).parent().find('.firstimeclick');


        if (assd.length > 0) {
            as = 1;
        }


        if (as == 0) {


            var url = $('.campaing_url').val();

            /* Get the ? in URL */


            var urllenght1 = url.length;

            var position1 = f1(document.getElementById('url'));

            if (position1 < urllenght1) {

                /*$('.c_campaignurl_erro').html("You can't add macro in between the URL. Change the Cursor position");*/

                var fieldInput = $('.campaing_url');
                var fldLength = fieldInput.val().length;
                fieldInput.focus();
                fieldInput[0].setSelectionRange(fldLength, fldLength);

                /*  return false;*/

            } else {
                $('.c_campaignurl_erro').html("");
            }


            $(this).addClass('firstimeclick');

            $(this).parent().addClass('macro_onclick');

            var val = $(this).val();

            var last_digit_url = url.charAt(url.length - 1);

            var fsd;

            if (last_digit_url == '?') {

                val = val + '&'
                var position = f1(document.getElementById('url'));
                var urllenght = url.length;
                var output = url.substr(0, position) + val + url.substr(position);

                /* Textarea Hight auto */


                $('#url').css("height", "auto");
                var asd = $('#url').get(0).scrollHeight + 20;


                $('#url').css("height", (asd) + "px");

                $('#url').css("overflowY", "hidden");


                $('#url').val(output);


            } else if (last_digit_url == '#') {

                url = url.replace('#', '');

                val = '?' + val + '&';

                var position = f1(document.getElementById('url'));
                var urllenght = url.length;
                var output = url.substr(0, position) + val + url.substr(position);

                $('#url').css("height", "auto");
                var asd = $('#url').get(0).scrollHeight + 20;
                $('#url').css("height", (asd) + "px");

                $('#url').css("overflowY", "hidden");


                $('#url').val(output);


            } else if (last_digit_url == '&') {

                val = val + '&';
                var position = f1(document.getElementById('url'));
                var urllenght = url.length;
                var output = url.substr(0, position) + val + url.substr(position);

                $('#url').css("height", "auto");
                var asd = $('#url').get(0).scrollHeight + 20;
                $('#url').css("height", (asd) + "px");

                $('#url').css("overflowY", "hidden");

                $('#url').val(output);

            } else if (url.indexOf("?") >= 0) {

                val = '&' + val + '&';
                var position = f1(document.getElementById('url'));
                var urllenght = url.length;
                var output = url.substr(0, position) + val + url.substr(position);

                $('#url').css("height", "auto");
                var asd = $('#url').get(0).scrollHeight + 20;
                $('#url').css("height", (asd) + "px");

                $('#url').css("overflowY", "hidden");


                $('#url').val(output);


            } else {

                val = '?' + val + '&';
                var position = f1(document.getElementById('url'));
                var urllenght = url.length;
                var output = url.substr(0, position) + val + url.substr(position);

                $('#url').css("height", "auto");
                var asd = $('#url').get(0).scrollHeight + 20;
                $('#url').css("height", (asd) + "px");

                $('#url').css("overflowY", "hidden");


                $('#url').val(output);

            }


        } else {

            $(this).removeClass('firstimeclick');

            $(this).parent().removeClass('macro_onclick');

            var val = $(this).val();

            var url = $('.campaing_url').val();

            if (url.substr(url.length - 1) != '&') {
                val = val;
            } else {
                val = val + '&';
            }

            myStringadut = url.replace(val, '').replace('?&', '?').replace('&&', '&');

            $('#url').val(myStringadut);

        }


    })


</script>


<!-- Recomended Value Update -------------------------------------------------------------------------------------------------->

<script type="text/javascript">
    $('.recomended_button').click(function (event) {

        event.preventDefault();

        var myString = $(this).html();

        var avoid = 'Recommended';

        myString1 = myString.replace(avoid, '');

        var avoid1 = '$';

        myString2 = myString1.replace(avoid1, '');

        var value = parseFloat(myString2);

        $('input[name="maxbid"]').val(value);

        /* Remove limit errror message from countries */
        if (value <= 10) {
            $('.c_country_erro').html('');
        }


    });
</script>


<script type="text/javascript">


    var adultcheck;
    var platformname = "<?php echo $_GET['platform'] ?>";
    var variables1 = "<?php echo ($_GET['platform'] == 'eureka') ? $_GET['platform'] : ''; ?>";
    console.log('platformname' + platformname);
    console.log('variables1' + variables1);
    /* Push and Pop Validation */
    $(document).ready(function () {
        if ((platformname == 'dsp') || (platformname == 'myDsp')) {
            console.log('click:DSP');
            $('.mydspcheck').trigger('click');

        }
        if (variables1) {
            console.log('click: Erk');
            $('.eurekacheck').trigger('click');
        }

    });

    $('input[name="pushOrPop"]').on('click change', function (e) {

        var pushorpop = $(this).val();

        console.log(pushorpop);

        if (pushorpop == 'push') {

            /* When User select push radio button. This query will work */

            $('#types').val('eurreka');
            $('#datafeed').val('176798');
            $('.firs_step_process').text('Create Campaign');
            $('.mobileordesktopwrapper').addClass('disable');
            $('.trafficwrapper').addClass('disable');

        } else {
            $('#types').val('dsp');
            $('#datafeed').val('104433');
            $('.firs_step_process').text('Next');

            $('.mobileordesktopwrapper').removeClass('disable');
            $('.trafficwrapper').removeClass('disable');
        }

    });


    /* Mobile and Desktop Validation */

    $('input[name="traffic_from"]').on('click change', function (e) {

        var traffic = $(this).val();

        if ($(this).is(':checked')) {
            $('.c_devices_erro').html('');
        }

        if (traffic == 'mobile') {

            /* When User select push radio button. This query will work */

            $('#types').val('yeessh');
            $('#device').val('mobile');
            $('#adult_traffice').attr("disabled", false);
            $('#mainstream_traffic').attr("disabled", false);
            $('#adult_main_wrapper_as').removeClass("disable");
            $('#campaign_adult_category').parent().parent().removeClass("disable");
            $('#mainstream_traffic_wrapper').removeClass("disable");
            // $('#datafeed').val('176798');
            // $('input[name="traffic"]').prop('checked', false);
            $('.traffic_device li:nth-child(1) a').trigger("click");

        } else {


            $('#types').val('yeessh');
            $('#device').val('desktop');
            $('#adult_traffice').attr("disabled", false);
            $('#mainstream_traffic').attr("disabled", false);
            $('#adult_main_wrapper_as').removeClass("disable");
            $('#campaign_adult_category').parent().parent().removeClass("disable");
            $('.firs_step_process').attr('data-feed', '').text('Next');
            // $('input[name="traffic"]').prop('checked', false);
            $('.traffic_device li:nth-child(3) a').trigger("click");

        }

    });
    //trigger main stream or adult
    $(document).ready(function () {
        if ($('#mainstream_traffic',).is(':checked')) {
            $('#mainstream_traffic').trigger('click');
        }
        if ($('#adult_traffice').is(':checked')) {
            $('#adult_traffice').trigger('click');
        }
    });


    /* Campaign About (Mainstrem, Adult) Validation */

    $('input[name="traffic"]').on('click change', function (e) {

        var traffic = $(this).val();

        if ($(this).is(':checked')) {
            $('.c_traffic_erro').html('');
        }


        if (traffic == 'Mainstream') {

            /* When User select push radio button. This query will work */

            $('#types').val('yeessh');
            $('#datafeed').val('104433');


        } else {

            adultcheck = $(this).val();
            $('#types').val('yeessh');
            $('#datafeed').val('142890');


        }

    });


    /* Category Validation */
    $('input[name="campaign_cateogry"]').on('click change', function (e) {

        var campaign_cateogry = $(this).val();

        if ($(this).is(':checked')) {
            $('.c_campaign_cateogry_erro').html('');
        }


        var cateogry_plaform = $(this).val();

        var radio = $(this);


        if ((campaign_cateogry == '102') || (campaign_cateogry == '109')) {

            /* When User select push radio button. This query will work */

            $('#types').val('myDsp');
            $('#datafeed').val('80335');
            $(".forbothdspandmydsp").hide();


        } else if (campaign_cateogry == '111') {

            $('#types').val('yeessh');
            $('#datafeed').val('117382');
            $(".forbothdspandmydsp").hide();

        } else if (campaign_cateogry == '205') {

            $('#types').val('yeessh');
            $('#datafeed').val('348260');
            $(".forbothdspandmydsp").hide();

        } else {

            $(".forbothdspandmydsp").show();
            $('input[name="platform_cehck_category_asjsasked"]').attr('checked', false);
            if (campaign_cateogry == '116') {
                $("input[name='platform_cehck_category_asjsasked'][value='yeessh']").attr('disabled', true);
                $("input[name='platform_cehck_category_asjsasked'][value='yeessh']").closest('.option_item').css('opacity', 0.5);
                $("input[name='platform_cehck_category_asjsasked'][value='myDsp']").prop('checked', true).trigger('click');
            } else {
                $("input[name='platform_cehck_category_asjsasked'][value='yeessh']").removeAttr('disabled');
                $("input[name='platform_cehck_category_asjsasked'][value='yeessh']").closest('.option_item').css('opacity', 1);

            }

        }


    });


    $('input[name="platform_cehck_category_asjsasked"]').click(function (e) {

        if ($(this).is(':checked')) {
            $('.c_campaign_platform_cadsf_erro').html('');
        }
        // var vaipe = $('#url').val();
        var getid = "<?php echo $id; ?>";
        var platform = $('#clone_first_timeplatform_valeu').val();
        var wizardplatformname = $(this).val();

        console.log(platform);
        console.log(wizardplatformname);
        if (wizardplatformname == 'yeessh') {
            wizardplatformname = 'dsp';
        }

        if (platform) {
            if (platform == wizardplatformname) {
                var vaipe = 0;

            } else {
                var vaipe = $('#url').val();
                $('#clone_first_timeplatform_valeu').val(' ');
            }
        } else {
            var vaipe = $('#url').val();

        }

        //var vaipe = $('#url').val();

        if (vaipe.length > 1) {

            var cateogry_plaform = $(this).val();

            var radio = $(this);
            $(this).prop('checked', false);

            // if (confirm('Your changes will reset the campaign URL macros that you will need to enter again')) {
            Fnon.Ask.Warning('Your changes will reset the campaign URL macros that you will need to enter again', 'Info', 'Yes', 'No', (result) => {

                if (result == true) {

                    $('#url').val('');
                    $('#xml_url_final').val('');
                    $('#clickid_parameter_name').val('');
                    $('#conversion_value_url').val('');
                    $('input[name="campaing_url_catenation"]').find('.firstimeclick').removeClass('firstimeclick');
                    $('input[name="campaing_url_catenation"]').removeClass('firstimeclick');
                    $('input[name="campaing_url_catenation"]').parent().removeClass('macro_onclick');

                    $('input[name="campaing_url_catenation"]').prop("checked", false);

                    $('input[name="tracing_system"]').prop("checked", false);

                    if (cateogry_plaform == 'yeessh') {
                        $('#types').val('yeessh');
                    } else {
                        $('#types').val('myDsp');
                    }
                    variables.length = 0;
                    $(this).trigger('change');

                    $(this).prop('checked', true);
                    $(this).attr('checked', true);
                    $('input[name="platform_cehck_category_asjsasked"]').not(this).attr('checked', false);


                    $(this).addClass('checked_traffic_selected');
                    $('input[name="platform_cehck_category_asjsasked"]').not(this).removeClass('checked_traffic_selected');

                } else {
                    $('.checked_traffic_selected').prop('checked', true);
                    e.stopPropagation();
                    return false;
                    setTimeout(function () {
                        $(this).removeAttr('checked');
                        alert();
                    }, 5000);
                    radio.checked = false;

                }
            });

        } else {


            $(this).attr('checked', true);
            $('input[name="platform_cehck_category_asjsasked"]').not(this).attr('checked', false);


            $(this).addClass('checked_traffic_selected');
            $('input[name="platform_cehck_category_asjsasked"]').not(this).removeClass('checked_traffic_selected');

            var cateogry_plaform = $(this).val();
            if (cateogry_plaform == 'yeessh') {
                $('#types').val('yeessh');
            } else {
                $('#types').val('myDsp');
            }
        }


    })

    /* functionality to remove firststep error messages */

    $('#campaign_name').focusout(function () {
        if ($(this).val() == '') {
            $('.c_name_erro').html('Please enter campaign name');
            return false;
        } else {
            $('.c_name_erro').html('');
        }
    });

    /* First Step Validation */

    $(".firs_step_process").click(function () {


        $(".steps_tab li:nth-child(2) img").attr("src", "./wizard-v2/images/Jelly_active.png");

        var campaign_name = $('#campaign_name').val();


        var pushorpop = $("input[name='pushOrPop']:checked").val();

        var mobileanddesktop = $("input[name='traffic_from']:checked").val();


        if(document.getElementById('domains')){
            var inputText = document.getElementById('domains').value.trim();
            var domains = inputText.split('\n');
        }else{
            var domains = [];
        }

        var domainRegex = /^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;


        if (campaign_name == '') {
            $('.c_name_erro').html('Please enter campaign name')

            return false;
        }

        if (!$("input[name=pushOrPop]:checked").val()) {

            $('.c_pushorpop_erro').html('Please Choose Add format');
            return false;
        }


        if (pushorpop == 'pop') {


            if (!$("input[name=traffic_from]:checked").val()) {

                $('.c_devices_erro').html('Please Choose Device');
                return false;
            }


            //THE BELOW FIELDS WILL ONLY BE VALIDATED IF A USER IS A VIP(MYDSP AND MYCOUPON == 1)
	        <?php if ($isVIP != 1 ) {  ?>
            if (!$("input[name=traffic]:checked").val()) {
                $('.c_traffic_erro').html('Please select traffic type');
                return false;
            } else {
                // Error message removing on click of the radio buttons
            }
	        <?php } ?>

            <?php if($isVIP == 1 ){ ?>



                var isValid = domains.every(function (domain) {
                    return domain.trim() !== '' && domainRegex.test(domain.trim());
                });
                if (inputText == '') {
                    $('.c_domains_error').html('Please enter domains');
                    return false;
                }else if(!isValid ){
                    $('.c_domains_error').html('Please enter valid domains. Make sure each domain is on a separate line.');
                    return false;
                }else{
                    $('.c_domains_error').html('');
                }

                if ($("input[name='os']:checked").val() == undefined) {
                    $('.c_os_radio_error').html('Please Choose Operating System/s')
                    console.log("OS Emoty");

                    return false;
                }else if($("input[name='os']:checked").val() == 'selected'){
                    var osSelect = $('#operatingSystem').val();

                    if(osSelect.length == 0){
                        $('.c_os_select_error').html('Please select at least one Operating System/s')
                        return false;
                    }else{
                        $('.c_os_select_error').html('')

                    }
                    console.log(osSelect);
                }else{
                    $('.c_os_radio_error').html('')
                }

                if ($("input[name='bs']:checked").val() == undefined ) {
                    $('.c_browser_radio_error').html('Please choose Browser/s')
                    return false;
                }else if($("input[name='bs']:checked").val() == 'selected'){
                    var bsSelect = $('#browser').val();
                    if(bsSelect.length == 0){
                        $('.c_browser_select_error').html('Please select at least one Browser/s')
                        return false;
                    }else{
                        $('.c_browser_select_error').html('')
                    }
                    console.log(bsSelect);
                }else{
                    $('.c_browser_radio_error').html('')
                }

                <?php  } ?>

            //END OF ONLY VIP USERS FIELDS VALIDATION


            if (mobileanddesktop == 'desktop') {

                if(<?php  echo $isVIP; ?> == 1){
                $('.campaign_step_three').removeClass('disable');
                $('#CampaignThree').addClass('show');
                $('#CampaignOne').removeClass('show');
            }
                else{
                $(this).parent().parent().parent().parent().parent().parent().find('.show').removeClass('show', 3000);
                $(this).parent().parent().parent().parent().parent().parent().parent().find('.card-header').attr('aria-expanded', 'false');
                $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_two').removeClass('disable', 4000);
                $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_two .card-header').attr('aria-expanded', 'true');
                $(this).parent().parent().parent().parent().parent().parent().parent().find('#CampaignTwo').addClass('show', 5000);
            }

            } else {
                if(<?php echo $isVIP; ?> == 1){
                $('.campaign_step_three').removeClass('disable');
                $('#CampaignThree').addClass('show');
                $('#CampaignOne').removeClass('show');
            }else{
                $(this).parent().parent().parent().parent().parent().parent().find('.show').removeClass('show', 3000);
                $(this).parent().parent().parent().parent().parent().parent().parent().find('.card-header').attr('aria-expanded', 'false');
                $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_two').removeClass('disable', 4000);
                $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_two .card-header').attr('aria-expanded', 'true');
                $(this).parent().parent().parent().parent().parent().parent().parent().find('#CampaignTwo').addClass('show', 5000);
            }
            }

            // checked campaign_category selection
            $('input[name="campaign_cateogry"]').each(function () {
                if ($(this).is(":checked")) {
                    $(this).trigger('click');
                }
            });

            /* premium select */
            // var premiumvariable = "<?php echo ($_GET['platform'] == 'myDsp') ? $_GET['platform'] : ''; ?>";
            var premiumvariable = "<?php echo (!empty($_GET['platform'])) ? $_GET['platform'] : ''; ?>";
            $(document).ready(function (event) {
                if (premiumvariable) {
                    if (premiumvariable == 'dsp') {
                        $('input[value="yeessh"]').addClass('checked_traffic_selected');
                        $('input[value="yeessh"]').prop('checked', true).trigger('click');
                    } else {
                        $('input[value="myDsp"]').addClass('checked_traffic_selected');
                        $('input[value="myDsp"]').prop('checked', true).trigger('click');
                    }
                }
            });
            // campaign_url_store_for_removal hidden trigger
            var checkurl = "<?php echo ($row1['url'] != null) ? $row1['url'] : ''; ?>";
            $(document).ready(function () {

                if (checkurl) {
                    $('input[name="tracing_system"]').each(function () {

                        if ($(this).is(':checked')) {

                            $(this).parent().addClass('first_click');
                            var val = $(this).val();
                            const myArray = val.split(",");
                            // console.log(myArray);
                            if (myArray.length > 1) {
                                $('#clickid_parameter_name').val(myArray[0].replace('[', '').replace(']', '').replace('{', '').replace('}', ''));
                                $('#conversion_value_url').val(myArray[1].replace('[', '').replace(']', '').replace('{', '').replace('}', ''));
                            } else {
                                $('#clickid_parameter_name').val(myArray[0].replace('[', '').replace(']', '').replace('{', '').replace('}', ''));
                            }
                            var types = $('#types').val();
                            var url;
                            if (types == 'myDsp') {
                                url = 'https://mydsp.yeesshh.com/conversion?c=';
                            } else {
                                url = 'https://xml.yeesshh.com/conversion?c=';
                            }
                            if (myArray[1] == undefined) {
                                $('#xml_url_final').val(url + myArray[0]);
                            } else {
                                $('#xml_url_final').val(url + myArray[0] + '&VALUE=' + myArray[1]);
                            }

                            // $('#xml_url_final').css("height", "auto");
                            var asd = $('#xml_url_final').get(0).scrollHeight;
                            // $('#xml_url_final').css("height",( asd ) + "px");
                            $('#xml_url_final').css("overflowY", "hidden");
                        }
                    });
                }
                if ($('.tracing_system_others').is(':checked') == true) {

                    if (checkurl.indexOf('?') != -1) {
                        checkurl = checkurl;
                    } else {
                        checkurl = checkurl + '?';
                    }
                    //&& add
                    if (checkurl.substr(checkurl.length - 1) != '?') {
                        checkurl = checkurl;
                    } else {
                        if (checkurl.substr(checkurl.length - 1) != '&') {
                            checkurl = checkurl + '&';
                        } else {
                            checkurl = checkurl;
                        }
                    }

                    let chkurll = checkurl.substr(checkurl.indexOf('?') + 1);
                    aarr2 = chkurll.split('&');

                    var aarr = [];
                    $.each($(".campaing_url_catenation"), function () {
                        aarr.push($(this).val());
                    });
                    var diff = [];

                    diff.aarr2 = aarr2.filter(function (value) {
                        if (aarr.indexOf(value) === -1) {
                            return value;
                        }
                    });

                    $("#clickid_parameter_name").prop('disabled', false);
                    $("#clickid_parameter_name").prop('readonly', false);
                    $("#conversion_value_url").prop('disabled', false);
                    $("#conversion_value_url").prop('readonly', false);


                    $('input[name="campaign_url_store_for_removal"]').val(diff.aarr2.join('&'));
                    d = diff.aarr2.join('&');
                    var tpye = $('#types').val();
                    if (tpye == "myDsp") {
                        ads = d.replace(/=\[CLICK_ID\]/g, '');
                        console.log(ads);
                        adsk = ads.replace(/=\[COST\]/g, '');
                    } else {
                        ads = d.replace('={conversion}', '');
                        adsk = ads.replace('={bid}', '');
                    }
                    var myArray = adsk.split('&');
                    var types = $('#types').val();
                    if (myArray.length > 1) {
                        if ($('#url').val().includes("[CLICK_ID]") == true || $('#url').val().includes("{conversion}") == true) {
                            $('#clickid_parameter_name').val(myArray[0]);
                            $('#conversion_value_url').val(myArray[1]);
                            if (types == 'myDsp') {
                                url = 'https://mydsp.yeesshh.com/conversion?c=';
                            } else {
                                url = 'https://xml.yeesshh.com/conversion?c=';
                            }
                        }
                    } else if (myArray.length == 1) {

                        if ($('#url').val().includes("[CLICK_ID]") == true || $('#url').val().includes("{conversion}") == true) {
                            // $('input[name="campaign_url_store_for_removal"]').val(myArray.join('&'));
                            $('#clickid_parameter_name').val(myArray[0]);
                            if (types == 'myDsp') {
                                url = 'https://mydsp.yeesshh.com/conversion?c=';
                            } else {
                                url = 'https://xml.yeesshh.com/conversion?c=';
                            }
                        } else {
                            if ($('#url').val().includes("{bid}") == true || $('#url').val().includes("[COST]") == true) {
                                $('#conversion_value_url').val(myArray[0]);
                                if (types == 'myDsp') {
                                    url = 'https://mydsp.yeesshh.com/conversion?VALUE=';
                                } else {
                                    url = 'https://xml.yeesshh.com/conversion?VALUE=';
                                }
                            }
                        }
                    }


                    if ($('#conversion_value_url').val() == '' && $('#clickid_parameter_name').val() == '') {
                        $('#xml_url_final').val('');
                    } else {
                        console.log(myArray);
                        if (myArray[1] == undefined) {
                            if (types == 'myDsp') {
                                $('#xml_url_final').val(url + '[' + myArray[0] + ']');
                            } else {
                                $('#xml_url_final').val(url + '{' + myArray[0] + '}');
                            }
                        } else {
                            if (types == 'myDsp') {
                                $('#xml_url_final').val(url + '[' + myArray[0] + ']' + '&VALUE=' + '[' + myArray[1] + ']');
                            } else {
                                $('#xml_url_final').val(url + '{' + myArray[0] + '}' + '&VALUE=' + '{' + myArray[1] + '}');
                            }
                        }
                    }

                    $('#url').css("height", "auto");
                    var asd = $('#url').get(0).scrollHeight + 77;
                    $('#url').css("height", (asd) + "px");
                    $('#url').css("overflowY", "hidden");

                    // add element to the variables array to remove text from url
                    var ar = $('input[name="campaign_url_store_for_removal"]').val();
                    if (ar[ar.length - 1] == '&') {
                        ar = ar.slice(0, -1);
                    }
                    var arr = ar.split('&');
                    if (arr.length > 1) {
                        variables.push(arr[0], arr[1]);
                    } else {
                        variables.push(arr[0]);
                    }

                }

            });


        } else {


            finalsubmition();
        }

    });

    /* Second Step Validation */

    $(".second_step_process_back").click(function () {

        $(".steps_tab li:nth-child(1) img").attr("src", "./wizard-v2/images/Jelly_active.png");

        $(this).parent().parent().parent().parent().parent().parent().find('.show').removeClass('show', 3000);

        $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_one').removeClass('disable', 4000);

        $(this).parent().parent().parent().parent().parent().parent().parent().find('#CampaignOne').addClass('show', 5000);

        $(this).parent().parent().parent().parent().parent().parent().parent().find('.campaign_step_one .card-header').attr('aria-expanded', 'true');
        $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_two .card-header').attr('aria-expanded', 'false');


    });

    $(".forbothdspandmydsp").hide();

    $(".second_step_process").click(function () {


        var campaign_cateogry = $("input[name='campaign_cateogry']:checked").val();

        if (!$("input[name=campaign_cateogry]:checked").val()) {

            $('.c_campaign_cateogry_erro').html('Please Choose atleast one category');
            return false;
        } else {

            $('.c_campaign_cateogry_erro').html('');

            var campaign_cateogry = $("input[name='platform_cehck_category_asjsasked']:checked").val();

            if ($('.forbothdspandmydsp').css('display') != 'none') {
                if (!$("input[name=platform_cehck_category_asjsasked]:checked").val()) {

                    $('.c_campaign_platform_cadsf_erro').html('Please Choose atleast one category');
                    return false;
                } else {
                    $('.c_campaign_platform_cadsf_erro').html("");
                }

            }


        }


        $(".steps_tab li:nth-child(3) img").attr("src", "./wizard-v2/images/Jelly_active.png");

        $(this).parent().parent().parent().parent().parent().parent().find('.show').removeClass('show', 3000);

        $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_three').removeClass('disable', 4000);

        $(this).parent().parent().parent().parent().parent().parent().parent().find('#CampaignThree').addClass('show', 5000);

        $(this).parent().parent().parent().parent().parent().parent().parent().find('.card-header').attr('aria-expanded', 'false');
        $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_three .card-header').attr('aria-expanded', 'true');


    });


    /* Third Step Validation */


    $(".third_step_process_back").click(function () {



        if(<?php echo $isVIP; ?> == 1){

        $('#CampaignThree').removeClass('show');
        $('#CampaignOne').addClass('show');
        //alert("line 4439");

    }else{

        $(".steps_tab li:nth-child(2) img").attr("src", "./wizard-v2/images/Jelly_active.png");

        $(this).parent().parent().parent().parent().parent().parent().find('.show').removeClass('show', 3000);

        $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_two').removeClass('disable', 4000);

        $(this).parent().parent().parent().parent().parent().parent().parent().find('#CampaignTwo').addClass('show', 5000);

        $(this).parent().parent().parent().parent().parent().parent().parent().find('.campaign_step_two .card-header').attr('aria-expanded', 'true');
        $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_three .card-header').attr('aria-expanded', 'false');

    }
    });
    $(".third_step_process").click(function () {
        const selectedCountries = $('#country').val();
        if (!selectedCountries.length) {
            $('.c_country_erro').html(isVIP ? 'Please select one of the countries' : 'Please Choose at least one Country');
            return false;
        } else {
            $('.c_country_erro').html('');
        }

        // var total_budget = $('#total_budget').val();

        // if(total_budget == ''){
        //     $('.total_budget_erro').html('Please add Total Budget');

        //     return false;
        // }
        // Daily budget validation (is not a required data)
        const dailyBudget = $('#daily_budget').val();
        if (dailyBudget) {
            if (isNaN(+dailyBudget)) {
                $('.daily_budget_erro').html('Please type a valid budget');
                return false;
            } else {
                $('.daily_budget_erro').html('');
            }
        } else {
            $('.daily_budget_erro').html('');
        }
        // CPM validation
        const maxBid = $('input[name="maxbid"]').val();
        if (!maxBid) {
            $('.c_cpm_budget_erro').html('Please add Bid Amount');
            return false;
        } else if (isNaN(+maxBid)) {
            $('.c_cpm_budget_erro').html('Please type a valid CPM');
            return false;
        } else if (+maxBid < 0.01) {
            $('.c_cpm_budget_erro').html('Minimum CPM is $0.01');
            return false;
        } else {
            $('.c_cpm_budget_erro').html('');
        }
        // More than one country check for VIP+COUPON users did already
        if ((maxBid > 10 || isVIP) && selectedCountries.length > 1) {
            $('.c_country_erro').html(isVIP ? 'Please limit your targeting to only one country' : 'Due to your CPM bid, please limit your targeting to only one country');
            return false;
        }

        $(".steps_tab li:nth-child(4) img").attr("src", "./wizard-v2/images/Jelly_active.png");

        $(this).parent().parent().parent().parent().parent().parent().find('.show').removeClass('show', 3000);

        $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_four').removeClass('disable', 4000);

        $(this).parent().parent().parent().parent().parent().parent().parent().find('#CampaignFour').addClass('show', 5000);

        $(this).parent().parent().parent().parent().parent().parent().parent().find('.card-header').attr('aria-expanded', 'false');
        $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_four .card-header').attr('aria-expanded', 'true');

        var typeasr = $('#types').val();

        if (typeasr == 'yeessh') {

            $('.yeesshh').show();
            $('.mydsp').hide();

        } else {
            $('.yeesshh').hide();
            $('.mydsp').show();
        }

        // Recommedion Button  Error


    });


    /* Fourth Step Validation */


    $(".fourth_step_process_back").click(function () {

        $(this).parent().parent().parent().parent().parent().parent().find('.show').removeClass('show', 3000);

        $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_three').removeClass('disable', 4000);

        $(this).parent().parent().parent().parent().parent().parent().parent().find('#CampaignThree').addClass('show', 5000);

        $(this).parent().parent().parent().parent().parent().parent().parent().find('.campaign_step_three .card-header').attr('aria-expanded', 'true');
        $(this).parent().parent().parent().parent().parent().parent().find('.campaign_step_four .card-header').attr('aria-expanded', 'false');

    });

    $(".fourth_step_process").click(function () {


        var asfsdgd = $('.campaing_url').val();

        if (asfsdgd.trim().length < 1) {

            $('.c_campaignurl_erro').html('Please add URL');

            return false;

        } else {
            $('.c_campaignurl_erro').html('');
        }

        var str2 = "?";

        var str3 = "&";

        if (asfsdgd.indexOf(str2) == -1) {

            if (asfsdgd.indexOf(str3) != -1) {

                var adsowr = asfsdgd.replace(/&/, '?');


                $('#url').val(adsowr);
            }

        }

        /* Click ID Requried Options */

        /* var asfsdggggd = $('#clickid_parameter_name').val();
        if(asfsdggggd.trim().length < 1){

        $('.c_clickid_parameter_name_erro').html('Please add Parameter');

        return false;

        }else {
        $('.c_clickid_parameter_name_erro').html('');
        }
        */

        $(".steps_tab li:nth-child(5) img").attr("src", "./wizard-v2/images/Jelly_active.png");


        finalsubmition();


    });


    /* This is final Submition function everything is call here */

    function finalsubmition() {

        var arr_ck = '<?php  echo $_COOKIE['PuTlogged'] ?>';
        var campaign_name = $("#campaign_name").val();
        var status_after_approval = $("input[name='status_after_approval']:checked").val();

        //  var domainValue = document.querySelector('textarea[name="domain"]').value;



        var selectedBrowsers = [];
        var selectedOs = [];

        var browser = $("#browser").val();
        var os = $("#operatingSystem").val();


        selectedBrowsers = $("#browser").val() || [];
        selectedOs = $("#operatingSystem").val() || [];

        selectedBrowsersString = selectedBrowsers.join(";");
        selectedOsString = selectedOs.join(";");
        // alert(selectedBrowsers);
        // alert(selectedOs);


        var adultcheck = $('input[name="traffic"]:checked').serialize();

        <?php if($isVIP != 1 ){ ?>

            if (adultcheck) {
                var avoid = 'traffic=';

                myStringadut = adultcheck.replace(avoid, '');

                if (myStringadut) {

                    var checkAdultTraffic = adultcheck.length;

                    if (checkAdultTraffic == 1 ) {

                        var adulttraf = "yes";

                        if (typeof category == 'undefined') {

                            $(".c_campaign_cateogry_erro").html('Please select the category');

                            return false;
                        }

                    } else {

                        var adulttraf = "no";

                    }

                } else {

                    var adulttraf = "no";

                }

            }

            <?php }else{ ?>
            var adulttraf = "no";
            <?php } ?>
        var platformType = $('#types').val();

        if (platformType == 'myDsp') {

            $("#messageRedirect").text("Accessing Mydsp traffic");

        } else if (platformType == 'yeessh') {

            $("#messageRedirect").text("Accessing Yeesshh traffic");

        } else if (platformType == 'eurreka') {

            $("#messageRedirect").text("Accessing Eureekkaa traffic");

        } else {
            $("#messageRedirect").text("Please wait updating the data");
        }

        var category = $("input[name='campaign_cateogry']:checked").val();

        if (category) {

            var category = $("input[name='campaign_cateogry']:checked").val();

        } else {

            var category = "";

        }


        var country;


        country = $('#country').val();


        var maxbid = $("input[name='maxbid']").val();


        if (platformType != 'eurreka') {

            if (maxbid == '') {

                $('.c_cpm_budget_erro').html('Please add Bid Amount');

                return false;
            } else if (maxbid == 0 || maxbid < 0.01) {
                $('.c_cpm_budget_erro').html('Minimum CPM is $0.01');
                $('.full_campaing_list').show();
                $('.success_section').hide();
                $('#CampaignFour').removeClass('show');
                $('#CampaignThree').addClass('show');
                $('#campaign_step_four').addClass('disable');

                return false;

            } else {
                $('.c_cpm_budget_erro').html('');
            }

            var campaign_url = $('.campaing_url').val();

            if (platformType == 'yeessh') {

                if (campaign_url.includes('[')) {
                    $('.c_campaignurl_erro').html('Please add Macros from the list');
                    return false;
                }
                if (campaign_url.includes(']')) {
                    $('.c_campaignurl_erro').html('Please add Macros from the list');
                    return false;
                }

            }

            if (platformType == 'myDsp') {

                if (campaign_url.includes('{')) {
                    $('.c_campaignurl_erro').html('Please add Macros from the list');
                    return false;
                }
                if (campaign_url.includes('}')) {
                    $('.c_campaignurl_erro').html('Please add Macros from the list');
                    return false;
                }

            }

            var device_types = $('#device').val();

            if (device_types == 'mobile') {

                campaign_name = campaign_name + '_mobile';

            } else if (device_types == 'desktop') {

                campaign_name = campaign_name + '_desktop';

            }

            var traffic_types = $('input[name="traffic"]:checked').val();

            if ((device_types == 'desktop') && (traffic_types == 'Adult')) {
                var feedvalue = 117382;
            } else if ((device_types == 'desktop') && (traffic_types == 'Mainstream')) {
                var feedvalue = 80335;
            } else if ((device_types == 'mobile') && (traffic_types == 'Mainstream')) {
                var feedvalue = 104433;
            } else if ((device_types == 'mobile') && (traffic_types == 'Adult')) {
                var feedvalue = 142890;
            } else {
                var feedvalue = 176798;
            }

            if ((platformType == 'yeessh') && (category == '205')) {
                var feedvalue = 348260;
            }

            if ($('input[name="platform_cehck_category_asjsasked"]').is(':checked') && $('input[name="platform_cehck_category_asjsasked"]').val() == 'yeessh') {
                var feedvalue = 330494;
            }


        } else {
            var feedvalue = 176798;
        }


        $('.loader').show();

        var imp_url = $('#xml_url_final').val();

        // var total_budget = $('#total_budget').val();
        var daily_budget = $('#daily_budget').val();

        if ((maxbid > 10 || isVIP) && (country.length > 1)) {

            $('.c_country_erro').html(isVIP ? 'Please limit your targeting to only one country' : 'Due to your CPM bid, please limit your targeting to only one country');
            $('.loader').hide();
            $('.full_campaing_list').show();
            $('.success_section').hide();
            $('#CampaignFour').removeClass('show');
            $('#CampaignThree').addClass('show');
            $('#campaign_step_four').addClass('disable');

            return false;
        }

        if (daily_budget) {
            if (daily_budget < 1) {

                $('.daily_budget_erro').html('Daily Budget should be greater than $1');
                $('.loader').hide();
                $('.full_campaing_list').show();
                $('.success_section').hide();
                $('#CampaignFour').removeClass('show');
                $('#CampaignThree').addClass('show');
                $('#campaign_step_four').addClass('disable');

                return false;
            }
        }

        // if(total_budget){
        //     if( total_budget < 1 ){

        //         $('.total_budget_erro').html('Total Budget should be greater than $1');
        //         $('.loader').hide();
        //         $('.full_campaing_list').show();
        //         $('.success_section').hide();
        //         $('#CampaignFour').removeClass('show');
        //         $('#CampaignThree').addClass('show');
        //         $('#campaign_step_four').addClass('disable');

        //         return false;
        //     }
        // }


        if ("<?php echo $_SERVER['REMOTE_ADDR']  ?>" == '51.178.249.191') {
            console.log('Feed value: ' + feedvalue);
            console.log("Cater: " + $('input[name="platform_cehck_category_asjsasked"]').val());
            return;
        }

        var myDsp = "myDsp";
        $.ajax({

            cache: false,
            url: "wizard-v2-create-vip.php",
            type: "POST",
            // data:{campaign_name:campaign_name,adulttraf:adulttraf,platformType:platformType,category:category, feedvalue:feedvalue,maxbid:maxbid,country:country,url:campaign_url,device_types:device_types,imp_url:imp_url,total_budget:total_budget,daily_budget:daily_budget},

        data: {
            <?php if($isVIP == 1) {?>
                isVip: <?php echo $isVIP; ?>,
                selectedOs: selectedOsString,
                    selectedBrowsers: selectedBrowsersString,
                    domain: document.querySelector('textarea[name="domain"]').value,
                <?php } ?>

            status_after_approval: status_after_approval,
                campaign_name: campaign_name,
                adulttraf: adulttraf,
                platformType: <?php if($isVIP== 1 ){ echo "myDsp";}else{ ?> platformType <?php } ?>,
            category:<?php if($isVIP == 1 ){ echo '116';}else{ ?> category<?php } ?>,
            feedvalue: feedvalue,
                maxbid: maxbid,
                country: country,
                url: campaign_url,
                device_types: device_types,
                imp_url: imp_url,
                daily_budget: daily_budget
        },
        success: function (output) {

            console.log(output);

            var result = $.parseJSON(output);


            if (result['platform'] == 'error') {
                $('.c_cpm_budget_erro').html("CPM must be at least 0.01");
                $('.loader').hide();
                $('.full_campaing_list').show();
                $('.success_section').hide();
                $('#CampaignFour').removeClass('show');
                $('#CampaignThree').addClass('show');
                $('#campaign_step_four').addClass('disable');
                return false;
            }

            if (result['platform'] == 'macros_error') {
                $('.c_campaignurl_erro').html(result['message']);
                $('.loader').hide();
                $('.full_campaing_list').show();
                $('.success_section').hide();
                return false;
            }

            if (result['platform'] == 'eurreka') {
                window.location = result['field'];
                $('.full_campaing_list').hide();
                $('.success_section').show();
            } else if (result['platform'] == 'yeessh') {

                var as = 'https://payments.yeesshh.com/PaymentProcessing/Paypal/payment.php?adv_id=' + result['field'];
                var lnk = 'https://dsp.yeesshh.com/advertiser/campaigns';
                var ds = 'https://platform.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl=' + lnk;
                $('.addfunds').attr('href', as);
                $('#backtodashboard').attr('href', ds);
                $('.loader').hide();
                $('.full_campaing_list').hide();
                $('.success_section').show();
            } else if (result['platform'] == 'nofound') {
                alert('User Not found on the requested platform.');
                window.location = result['field'];

                $('.full_campaing_list').hide();
                $('.success_section').show();

            } else {

                var as = 'https://payments.yeesshh.com/PaymentProcessing/mydsp/Paypal/payment.php?p=mydsp&adv_id=' + result['field'] + '&p=mydsp';

                var ds = 'https://platform.yeesshh.com/dashboard.php';//backtodashboard
                $('.addfunds').attr('href', as);
                $('#backtodashboard').attr('href', ds);

                $('.loader').hide();

                $('.full_campaing_list').hide();
                $('.success_section').show();

            }


        }
    });


    }
</script>

<script type="text/javascript">
    //country auto select
    var post_id = "<?php echo $id; ?>";
    var platform_check = "<?php echo $_GET['platform']; ?>";

    if (post_id) {
        var country = [];
        if (platform_check == 'myDsp') {
            var country = "<?php echo $row1['country']; ?>";
        } else {
            var country = "<?php echo $diff_country . ';'; ?>";
        }
        country = country.split(';');
        $exampleMulti.val(country).trigger("change");

        $(document.body).on("change", "input[name='platform_cehck_category_asjsasked']", function () {

            $exampleMulti.trigger("change");

        });

    } else {

        $.ajax({
            type: 'POST',
            url: 'mobile_2days_data.php',
            success: function (data) {


                $('#mobile_table table').find('tbody').append(data);

                $('#mobile_table table').DataTable();
            }
        });


        $.ajax({
            type: 'POST',
            url: 'desktop_2days.php',
            success: function (data) {


                $('#desktop_table table').find('tbody').append(data);

                $('#desktop_table table').DataTable();
            }
        });
    }

</script>


<script type="text/javascript">
    $('.move_arrow_left').click(function () {


        $('.traffic_device li:nth-child(1) a').trigger("click");

    });

    $('.move_arrow_right').click(function () {

        $('.traffic_device li:nth-child(3) a').trigger("click");

    });
</script>

<script type="text/javascript">
    $(document).ready(function () {

        $('.js-btn-tooltip').tooltip();
        $('.js-btn-tooltip--custom').tooltip({
            customClass: 'tooltip-custom'
        });
        $('.js-btn-tooltip--custom-alt').tooltip({
            customClass: 'tooltip-custom-alt'
        });

        $('.js-btn-popover').popover();
        $('.js-btn-popover--custom').popover({
            customClass: 'popover-custom'
        });
        $('.js-btn-popover--custom-alt').popover({
            customClass: 'popover-custom-alt'
        });

    })
</script>

<script type="text/javascript">

    $(document).ready(function (event) {

        $(".other_sec").hide();

        $('#mydsplist li').each(function (index, item) {
            if ($(this).find("input[type=checkbox]").prop("checked")) {
                $(".other_sec").show();
                $(".other_filed").attr('style', 'background-color: #4AC4D3 !important; color: white !important;border-bottom: 1px solid !important');
                return false;
            }
        })
        $('#yeesshhlist li').each(function (index, item) {
            if ($(this).find("input[type=checkbox]").prop("checked")) {
                $(".other_sec").show();
                $(".other_filed").attr('style', 'background-color: #4AC4D3 !important; color: white !important;border-bottom: 1px solid !important');
                return false;
            }
        })
        $(".other_filed").click(function () {
            $(".other_sec").show();
            $(".other_filed").attr('style', 'background-color: #4AC4D3 !important; color: white !important;border-bottom: 1px solid !important');

        });
        $(".close").click(function (event) {
            // $(".other_sec").hide();
            $('#mydsplist li, #yeesshhlist li').each(function (index, item) {
                if ($(this).find("input[type=checkbox]").prop("checked") == true) {
                    $(".other_sec").show();
                    $(".other_filed").attr('style', 'background-color: #4AC4D3 !important; color: white !important;border-bottom: 1px solid !important');
                    console.log('helo');
                    return false;
                    event.preventDefault();
                } else {
                    console.log('hi');
                    $(".other_sec").hide();
                    $(".other_filed").removeAttr('style');
                }
            })


        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function () {
        $(".other_tracking_sec").hide();
        $(".other_tracking").click(function () {
            $(".other_tracking_sec").show();
        });
        $(".close").click(function () {
            $(".other_tracking_sec").hide();
        });
        $(".mainwizardpage div#left-menu a.threedots").click(function () {
            $(".mainwizardpage div#left-menu").toggleClass('showmenutext');
            $(".mainwizardpage #main-content").toggleClass('active');
        });
    });
</script>

<!-- For getting Hight value data -->

<div style="display:none;" class="country_data_append">

</div>


<script type="text/javascript">

    $(document).ready(function () {


        $('#postbackurlcopy').click(function (event) {

            event.preventDefault();


            /* Get the text field */
            var copyText = document.getElementById("xml_url_final");


            /* Select the text field */
            copyText.select();
            copyText.setSelectionRange(0, 99999); /* For mobile devices */


            /* Copy the text inside the text field */
            navigator.clipboard.writeText(copyText.value);

            /* $(this).parent().append('<span class="sweetalert_custom">Post back URL Copied</span>');*/

            $(this).addClass('copied');

            $(this).html('Copied');

            /*$('.sweetalert_custom').delay(2000).fadeOut('slow');*/

        });
    });

</script>


<script type="text/javascript">
    $(document).ready(function () {

        $("input[name='tracing_system']").click(function () {
            var url_srt = $('.campaing_url').val();
            if (!url_srt.trim()) {
                $('.c_campaignurl_erro').html('Please add URL First befor adding any Tracking system');
                return false;
            }

            $('.tracing_system_others').parent().removeClass('first_click');
            $('.tracing_system_others').prop('checked', false);
            var das = $(this).parent().hasClass('first_click');
            if (das) {
                $(this).parent().removeClass('first_click');
                $(this).prop('checked', false);

                // $(this).find('.checkmark::after').hide();
                // $(this).parent().find('.checkmark').hide();
                $(this).parent().addClass('opt_selt_radio_double_clikc');
                $('#clickid_parameter_name').val('');
                $('#conversion_value_url').val('');

                // clear conversion postback url
                $('#xml_url_final').val('');

                var sdsaf = $('input[name="campaign_url_store_for_removal"]').val();
                $('input[name="campaign_url_store_for_removal"]').val('');
                var sd = $('#url').val();

                if (sd.indexOf('?') != -1) {
                    sd = sd;
                } else {
                    sd = '?' + sd
                }

                var ads = sd.replace(sdsaf, '');
                // var adss = ads.replace(/&&/g, "&");
                var adss = ads.replace('?&', "?").replace('&&', "&");
                $('#url').val(adss);


            } else {

                $(this).parent().addClass('first_click');
                $("input[name='tracing_system']").not(this).parent().removeClass('first_click');
                $(this).parent().find('.checkmark').show();
                $(this).parent().removeClass('opt_selt_radio_double_clikc');
            }


        });

    })
</script>


<script type="text/javascript">
    $('.tracing_system_others').click(function () {

        $('#clickid_parameter_name').removeAttr("readonly");
        $('#conversion_value_url').removeAttr("readonly");

        $('#clickid_parameter_name').removeAttr("disabled");
        $('#conversion_value_url').removeAttr("disabled");

        $(this).parent().addClass('first_click');
        $('#clickid_parameter_name').val('');
        $('#conversion_value_url').val('');
        $("#clickid_parameter_name").focus();
        $('#postbackurlcopy').removeClass("copied").text('Copy');

        var sdsaf = $('input[name="campaign_url_store_for_removal"]').val();
        if (sdsaf.substr(sdsaf.length - 1) == '&') {
            sdsaf = sdsaf.substr(0, sdsaf.length - 1);
        }

        $('input[name="campaign_url_store_for_removal"]').val('');
        var sd = $('#url').val();

        var adss = sd.replace(sdsaf, '').replace('?&', "?").replace('&&', "&");

        $('#url').val(adss);
        $('#xml_url_final').val('');
        $('input[name="tracing_system"]').prop('checked', false);
        $('input[name="tracing_system"]').parent().removeClass('first_click');
    })
</script>

<script type="text/javascript">
    $("#clickid_parameter_name").focusout(function () {

        if ($('input[name="campaign_url_store_for_removal"]').val() != "") {

            var ar = $('input[name="campaign_url_store_for_removal"]').val();
            if (ar[ar.length - 1] == '&') {
                ar = ar.slice(0, -1);
            }
            var arr = ar.split('&');
            if (arr.length > 1) {
                variables.push(arr[0], arr[1]);
            } else {
                variables.push(arr[0]);
            }
            Array.prototype.remove = function () {
                var params = Array.apply(null, arguments);

                return $.grep(this, function (value) {
                    return $.inArray(value, params) < 0;
                });
            }
            variables = variables.remove('clickID=[CLICK_ID]', 'value=[COST]', 'external_id=[CLICK_ID]', 'publisher_data1=[CLICK_ID]', 'payout_amount=[COST]', 'pid=[CLICK_ID]', 'clickID={conversion}', 'value={bid}', 'external_id={conversion}', 'publisher_data1={conversion}', 'payout_amount={bid}', 'pid={conversion}', arr[0], arr[1]);

        }

        if ($(this).val().trim() == '') {
            var sdsaf = $('input[name="campaign_url_store_for_removal"]').val();
            var sd = $('#url').val();

            if ($('#conversion_value_url').val() != "") {
                if (sdsaf.slice(-1) == "&") {
                    darepl = sdsaf.substr(0, sdsaf.length - 1);
                } else {
                    darepl = sdsaf;
                }
                let result = darepl.substring(0, darepl.indexOf("&") + 1);

                if (result.slice(-1) == "&") {
                    darepl1 = result.substr(0, result.length - 1);
                } else {
                    darepl1 = result;
                }
                var k = sdsaf.replace(result, '');
                $('input[name="campaign_url_store_for_removal"]').val(k);
                var ads = sd.replace(result, '').replace('&&', '&').replace('?&', "?");
                $('#url').val(ads);
                var types = $('#types').val();
                var url;

                if ($(this).val() == "" && $('#conversion_value_url').val() == "") {
                    $('#xml_url_final').val('');
                } else {

                    if (types == 'myDsp') {

                        $('#xml_url_final').val('https://mydsp.yeesshh.com/conversion?VALUE=' + '[' + $('#conversion_value_url').val() + ']');

                    } else {

                        $('#xml_url_final').val('https://xml.yeesshh.com/conversion?VALUE=' + '{' + $('#conversion_value_url').val() + '}');
                    }


                }
            } else {
                var sd = $('#url').val();
                if (sdsaf.slice(-1) == "&") {
                    darepl2 = sdsaf.substr(0, sdsaf.length - 1);
                } else {
                    darepl2 = sdsaf;
                }
                var ads = sd.replace(darepl2, '').replace('&&', '&').replace('?&', "?");
                $('#url').val(ads);
                $('#xml_url_final').val('');

            }
            return false;
        }
        var types = $('#types').val();
        var url;

        if (types == 'myDsp') {

            url = 'https://mydsp.yeesshh.com/conversion?c=';

        } else {

            url = 'https://xml.yeesshh.com/conversion?c=';

        }

        var Finalltweenvakue = $(this).val().trim();
        var Finalltweenvakue1 = $('#conversion_value_url').val().trim();

        // var faa = $('.campaing_url').val();


        faaurl = $('.campaing_url').val();
        var da = $('input[name="campaign_url_store_for_removal"]').val();

        // darepl = da.substr(0,da.length-1);
        if (da.slice(-1) == "&") {
            darepl = da.substr(0, da.length - 1);
        } else {
            darepl = da;
        }

        var replurl = faaurl.replace(darepl, "");
        faa = replurl;


        if (faa.indexOf('?') != -1) {
            faa = faa;
        } else {
            faa = faa + '?';
        }
        if (faa.substr(faa.length - 1) == '?') {
            faa = faa;
        } else {
            if (faa.substr(faa.length - 1) != '&') {
                faa = faa + '&';
            }
        }

        if (types == 'yeessh') {
            if (Finalltweenvakue1 == "") {
                var ddahg = Finalltweenvakue + '={conversion}';
            } else {
                var ddahg = Finalltweenvakue + '={conversion}&' + Finalltweenvakue1 + '={bid}';
            }
            $('input[name="campaign_url_store_for_removal"]').val(ddahg);

            /* Campaign URL Filled value added of campaing URL */
            if (Finalltweenvakue1 == "") {
                var campaign_url = faa + Finalltweenvakue + '={conversion}';
            } else {
                var campaign_url = faa + Finalltweenvakue + '={conversion}&' + Finalltweenvakue1 + '={bid}';
            }
            $('.campaing_url').val(campaign_url.replace('&&', '&').replace('?&', "?"));

            $('#url').css("height", "auto");
            var asd = $('#url').get(0).scrollHeight + 20;
            $('#url').css("height", (asd) + "px");
            $('#url').css("overflowY", "hidden");

            if (Finalltweenvakue1 == "") {
                var Finalltweenvakueadf = '{' + Finalltweenvakue + '}';
                $('#xml_url_final').val(url + Finalltweenvakueadf);
            } else {
                var Finalltweenvakueadf = '{' + Finalltweenvakue + '}';
                var Finalltweenvakueadfwer = '{' + Finalltweenvakue1 + '}';
                $('#xml_url_final').val(url + Finalltweenvakueadf + '&VALUE=' + Finalltweenvakueadfwer);
            }
            $('#xml_url_final').css("height", "auto");
            var asd = $('#xml_url_final').get(0).scrollHeight;
            $('#xml_url_final').css("height", (asd) + "px");
            $('#xml_url_final').css("overflowY", "hidden");

        } else {
            if (Finalltweenvakue1 == "") {
                var ddahg = Finalltweenvakue + '=[CLICK_ID]&';
            } else {
                var ddahg = Finalltweenvakue + '=[CLICK_ID]&' + Finalltweenvakue1 + '=[COST]';
            }

            $('input[name="campaign_url_store_for_removal"]').val(ddahg);

            // console.log(Finalltweenvakue);
            /* Campaign URL Filled value added of campaing URL */
            if (Finalltweenvakue1 == "") {
                var campaign_url = faa + Finalltweenvakue + '=[CLICK_ID]';
            } else {
                var campaign_url = faa + Finalltweenvakue + '=[CLICK_ID]&' + Finalltweenvakue1 + '=[COST]';
            }


            // console.log(campaign_url.replace(ddahg,''));
            $('.campaing_url').val(campaign_url.replace('&&', '&').replace('?&', "?"));

            $('#url').css("height", "auto");
            var asd = $('#url').get(0).scrollHeight + 20;
            $('#url').css("height", (asd) + "px");
            $('#url').css("overflowY", "hidden");

            /* XML URL Entry */
            if (Finalltweenvakue1 == "") {
                var Finalltweenvakueadf = '[' + Finalltweenvakue + ']';
                $('#xml_url_final').val(url + Finalltweenvakueadf);
            } else {
                var Finalltweenvakueadf = '[' + Finalltweenvakue + ']';
                var Finalltweenvakueadfwer = '[' + Finalltweenvakue1 + ']';
                $('#xml_url_final').val(url + Finalltweenvakueadf + '&VALUE=' + Finalltweenvakueadfwer);
            }
            $('#xml_url_final').css("height", "auto");
            var asd = $('#xml_url_final').get(0).scrollHeight;
            $('#xml_url_final').css("height", (asd) + "px");
            $('#xml_url_final').css("overflowY", "hidden");

        }


        var ar = $('input[name="campaign_url_store_for_removal"]').val();
        if (ar[ar.length - 1] == '&') {
            ar = ar.slice(0, -1);
        }
        var arr = ar.split('&');
        if (arr.length > 1) {
            variables.push(arr[0], arr[1]);
        } else {
            variables.push(arr[0]);
        }


    });
</script>


<script type="text/javascript">
    $("#conversion_value_url").focusout(function () {


        if ($('input[name="campaign_url_store_for_removal"]').val() != "") {

            var ar = $('input[name="campaign_url_store_for_removal"]').val();
            if (ar[ar.length - 1] == '&') {
                ar = ar.slice(0, -1);
            }
            var arr = ar.split('&');
            if (arr.length > 1) {
                variables.push(arr[0], arr[1]);
            } else {
                variables.push(arr[0]);
            }
            Array.prototype.remove = function () {
                var params = Array.apply(null, arguments);

                return $.grep(this, function (value) {
                    return $.inArray(value, params) < 0;
                });
            }
            variables = variables.remove('clickID=[CLICK_ID]', 'value=[COST]', 'external_id=[CLICK_ID]', 'publisher_data1=[CLICK_ID]', 'payout_amount=[COST]', 'pid=[CLICK_ID]', 'clickID={conversion}', 'value={bid}', 'external_id={conversion}', 'publisher_data1={conversion}', 'payout_amount={bid}', 'pid={conversion}', arr[0], arr[1]);

        }

        if ($(this).val().trim() == '') {
            var sdsaf = $('input[name="campaign_url_store_for_removal"]').val();
            var sd = $('#url').val();

            if ($('#clickid_parameter_name').val() != "") {


                if (sdsaf.slice(-1) == "&") {
                    darepl = sdsaf.substr(0, sdsaf.length - 1);
                } else {
                    darepl = sdsaf;
                }
                let result = darepl.substring(darepl.indexOf("&"));

                var k = sdsaf.replace(result, '');
                $('input[name="campaign_url_store_for_removal"]').val(k);
                var ads = sd.replace(result, '').replace('&&', '&').replace('?&', "?");
                $('#url').val(ads);
                var types = $('#types').val();
                var url;

                if ($(this).val() == "" && $('#clickid_parameter_name').val() == "") {
                    $('#xml_url_final').val('');
                } else {

                    if (types == 'myDsp') {

                        $('#xml_url_final').val('https://mydsp.yeesshh.com/conversion?c=' + '[' + $('#clickid_parameter_name').val().trim() + ']');

                    } else {

                        $('#xml_url_final').val('https://xml.yeesshh.com/conversion?c=' + '{' + $('#clickid_parameter_name').val().trim() + '}');

                    }
                }
            } else {
                var sd = $('#url').val();
                if (sdsaf.slice(-1) == "&") {
                    darepl2 = sdsaf.substr(0, sdsaf.length - 1);
                } else {
                    darepl2 = sdsaf;
                }
                var ads = sd.replace(darepl2, '').replace('&&', '&').replace('?&', "?");
                $('#url').val(ads);
                $('#xml_url_final').val('');

            }

            return false;
        }

        var types = $('#types').val();
        var url;


        var Finalltweenvakue = $('#clickid_parameter_name').val().trim();
        var Finalltweenvakue1 = $(this).val().trim();

        faaurl = $('.campaing_url').val();

        var da = $('input[name="campaign_url_store_for_removal"]').val();
        if (da.slice(-1) == "&") {
            darepl = da.substr(0, da.length - 1);
        } else {
            darepl = da;
        }

        var replurl = faaurl.replace(darepl, "");
        faa = replurl;

        if (faa.indexOf('?') != -1) {
            faa = faa;
        } else {
            faa = faa + '?';
        }
        if (faa.substr(faa.length - 1) == '?') {
            faa = faa;
        } else {
            if (faa.substr(faa.length - 1) != '&') {
                faa = faa + '&';
            }
        }

        if (Finalltweenvakue) {

            var dasaf = $('input[name="campaign_url_store_for_removal"]').val();

            if (dasaf != 'null') {

                faa = faa.replace(dasaf, '');

                if (faa.indexOf('?') != -1) {
                    faa = faa;
                } else {
                    faa = faa + '?';
                }

            }

            if (types == 'yeessh') {

                url = 'https://xml.yeesshh.com/conversion?c=';

                var ddahg = Finalltweenvakue + '={conversion}&' + Finalltweenvakue1 + '={bid}';
                $('input[name="campaign_url_store_for_removal"]').val(ddahg);

                /* Campaign URL Filled value added of campaing URL */
                var campaign_url = faa + Finalltweenvakue + '={conversion}&' + Finalltweenvakue1 + '={bid}';
                $('.campaing_url').val(campaign_url.replace('&&', '&').replace('?&', "?"));

                $('#url').css("height", "auto");
                var asd = $('#url').get(0).scrollHeight + 20;
                $('#url').css("height", (asd) + "px");
                $('#url').css("overflowY", "hidden");

                var Finalltweenvakueadf = '{' + Finalltweenvakue + '}';
                var Finalltweenvakueadfwer = '{' + Finalltweenvakue1 + '}';


                $('#xml_url_final').val(url + Finalltweenvakueadf + '&VALUE=' + Finalltweenvakueadfwer);
                $('#xml_url_final').css("height", "auto");
                var asd = $('#xml_url_final').get(0).scrollHeight;
                $('#xml_url_final').css("height", (asd) + "px");
                $('#xml_url_final').css("overflowY", "hidden");

            } else {

                url = 'https://mydsp.yeesshh.com/conversion?c=';

                var ddahg = Finalltweenvakue + '=[CLICK_ID]&' + Finalltweenvakue1 + '=[COST]';
                $('input[name="campaign_url_store_for_removal"]').val(ddahg);

                /* Campaign URL Filled value added of campaing URL */
                var campaign_url = faa + Finalltweenvakue + '=[CLICK_ID]&' + Finalltweenvakue1 + '=[COST]';
                $('.campaing_url').val(campaign_url.replace('&&', '&').replace('?&', "?"));

                $('#url').css("height", "auto");
                var asd = $('#url').get(0).scrollHeight + 20;
                $('#url').css("height", (asd) + "px");
                $('#url').css("overflowY", "hidden");

                /* XML URL Entry */

                var Finalltweenvakueadf = '[' + Finalltweenvakue + ']';
                var Finalltweenvakueadfwer = '[' + Finalltweenvakue1 + ']';

                $('#xml_url_final').val(url + Finalltweenvakueadf + '&VALUE=' + Finalltweenvakueadfwer);
                $('#xml_url_final').css("height", "auto");
                var asd = $('#xml_url_final').get(0).scrollHeight;
                $('#xml_url_final').css("height", (asd) + "px");
                $('#xml_url_final').css("overflowY", "hidden");

            }

        } else {

            var dasaf = $('input[name="campaign_url_store_for_removal"]').val();

            if (dasaf != 'null') {

                faa = faa.replace(dasaf, '');

                if (faa.indexOf('?') != -1) {
                    faa = faa;
                } else {
                    faa = faa + '?';
                }
                if (faa.indexOf('?') != -1) {
                    faa = faa;
                } else {
                    if (faa.substr(faa.length - 1) != '&') {
                        faa = faa + '&';
                    }
                }

            }

            if (types == 'yeessh') {

                url = 'https://xml.yeesshh.com/conversion?VALUE=';

                var ddahg = Finalltweenvakue1 + '={bid}';
                $('input[name="campaign_url_store_for_removal"]').val(ddahg);

                /* Campaign URL Filled value added of campaing URL */
                var campaign_url = faa + Finalltweenvakue1 + '={bid}';
                $('.campaing_url').val(campaign_url.replace('&&', '&').replace('?&', "?"));

                $('#url').css("height", "auto");
                var asd = $('#url').get(0).scrollHeight + 20;
                $('#url').css("height", (asd) + "px");
                $('#url').css("overflowY", "hidden");

                var Finalltweenvakueadf = '{' + Finalltweenvakue1 + '}';

                $('#xml_url_final').val(url + Finalltweenvakueadf);
                $('#xml_url_final').css("height", "auto");
                var asd = $('#xml_url_final').get(0).scrollHeight;
                $('#xml_url_final').css("height", (asd) + "px");
                $('#xml_url_final').css("overflowY", "hidden");

            } else {

                url = 'https://mydsp.yeesshh.com/conversion?VALUE=';

                var ddahg = Finalltweenvakue1 + '=[COST]&';
                $('input[name="campaign_url_store_for_removal"]').val(ddahg);

                /* Campaign URL Filled value added of campaing URL */
                var campaign_url = faa + Finalltweenvakue1 + '=[COST]';
                $('.campaing_url').val(campaign_url.replace('&&', '&').replace('?&', "?"));

                $('#url').css("height", "auto");
                var asd = $('#url').get(0).scrollHeight + 20;
                $('#url').css("height", (asd) + "px");
                $('#url').css("overflowY", "hidden");

                /* XML URL Entry */

                var Finalltweenvakueadf = '[' + Finalltweenvakue1 + ']';

                $('#xml_url_final').val(url + Finalltweenvakue1);
                $('#xml_url_final').css("height", "auto");
                var asd = $('#xml_url_final').get(0).scrollHeight;
                $('#xml_url_final').css("height", (asd) + "px");
                $('#xml_url_final').css("overflowY", "hidden");

            }

        }

        var ar = $('input[name="campaign_url_store_for_removal"]').val();
        if (ar[ar.length - 1] == '&') {
            ar = ar.slice(0, -1);
        }
        var arr = ar.split('&');
        if (arr.length > 1) {
            variables.push(arr[0], arr[1]);
        } else {
            variables.push(arr[0]);
        }


    });
</script>

<script type="text/javascript">
    var post_id1 = "<?php echo $id; ?>";

    if (post_id1 == "") {

        // To Change the Data on the basis on platform_cehck_category_asjsasked
        $(document.body).on("change", "input[name='platform_cehck_category_asjsasked']", function () {
            var types = $('#types').val();
            var url = "mobile_2days_data.php";
            var url1 = "desktop_2days.php";

            if (types == 'myDsp') {
                $('.recomended_button').html('Recommended 2$');
                var url = "mobile_2days_data_for_Premium_pops.php";
                var url1 = "desktop_2days__for_Premium_pops.php";
                $('.recomended_button').html('Recommended 2$');
            }

            $('#mobile_table table').DataTable().destroy();
            $('#desktop_table table').DataTable().destroy();

            $.ajax({
                type: 'POST',
                url: url,
                success: function (data) {
                    $("#mobile_table table tbody tr").remove();
                    $('#mobile_table table').find('tbody').append(data);
                    $('#mobile_table table').DataTable();
                }
            });

            $.ajax({
                type: 'POST',
                url: url1,
                success: function (data) {
                    $("#desktop_table table tbody tr").remove();
                    $('#desktop_table table').find('tbody').append(data);
                    $('#desktop_table table').DataTable();
                }
            });


        });
    }

</script>
<script type="text/javascript">
    // checked desktop or mobile
    var idget = "<?php echo $id; ?>";
    $(document).ready(function () {
        $('input[name="traffic_from"]').each(function () {
            if ($(this).is(":checked")) {
                if (idget) {
                    $(this).trigger('click');
                }
            }
        });
    })
</script>

<script type="text/javascript">
    jQuery('#wizardpagecpmcehcke').on("input", function () {

        var as = parseFloat(jQuery(this).val());

        if (as != "") {
            $('.c_cpm_budget_erro').html('');
        }

        if ((as > 10 || isVIP) && $("#country").val().length > 1) {
            $("#country").val(null).trigger("change");
            $('.c_country_erro').text(isVIP ? 'Please limit your targeting to only one country' : 'Due to your CPM bid, please limit your targeting to only one country');
        } else {
            $('.c_country_erro').html('');
        }
    })


    jQuery(document).ready(function () {
        $.ajax({
            cache: false,
            type: "GET",
            url: "ajax_campaign_balance.php?erkToken=<?php echo $eurrekaToken ?>",
            success: function (result) {
                console.log(result);
                var objectResult = JSON.parse(result);
                console.log(objectResult);
                var eurkBalance = objectResult.eurrekabalanc;
                console.log(eurkBalance);
                $('#erkbal').text(eurkBalance);
                if (eurkBalance < 1 || isNaN(eurkBalance)) {
                    $('.eurekacheck').prop("disabled", true);
                    $('.eurekacheck').parent().parent().addClass('disable');
                    $('.mydspcheck').trigger('click');
                } else {
                    // eurekacheck
                    $('.eurekacheck').prop("disabled", false);
                    $('.eurekacheck').parent().parent().removeClass('disable');
                    $('.eurekacheck').trigger('click');
                }

            }

        });
    })
</script>

</body>

</html>

    