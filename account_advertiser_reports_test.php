<?

//$_SERVER['REMOTE_ADDR'];
date_default_timezone_set('America/Los_Angeles');
require_once 'config.php';
if (!(isset($_COOKIE['PuTlogged']))) {
    header('location: logout.php');
    die();
}
if ($_COOKIE['PuTlogged'] == '') {
    header('location: logout.php');
    die();
}
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if ($q["id"] == '') {
    header('location: logout.php');
    die();
}
if ($p["id"] == '') {
    header('location: account_just_registered.php');
    die();
}
//if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
if ($q["status"] == 'Banned' || $q["status"] == 'Deleted') {
    header('location: logout.php');
    die();
}
$getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = " . $q["id"] . " and platform_name = 'my.yeesshh'");
if (mysql_num_rows($getAdvertiserId) > 0) {
    $getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
    $getYesToken = $yeesshhToken;
    if (!empty($getYesToken)) {
        $getCampaign = hitCurl("https://login.yeesshh.com/admin/api/Campaign/?token=" . $getYesToken . "&columns=id&filters=advertiser:$getPlatform_id[platform_user_id]");
        $jsonDecodeYeesh = json_decode($getCampaign, true);

        if (!empty($jsonDecodeYeesh['response'])) {
            $YessshhCampaigns = "exist";
        }
    }
}
if ($q["myDSP"] != "1" && $YessshhCampaigns == "") {
    $platrurl = urlencode("https://dsp.yeesshh.com/advertiser/campaigns");
    $finaslurl = "https://platform.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl=" . $platrurl;
    header("Location: $finaslurl", true, 307); // 307 is temporary redirect
}
?><!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Advertiser reports - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet"
          type="text/css"/>
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css"/>
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css"/>
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css"/>
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link href="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.css" rel="stylesheet"/>
    <link href="css/select2.css" rel="stylesheet"/>
    <link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css"/>
    <link href="plugins/datepicker/datepicker3.css" rel="stylesheet" type="text/css"/>
    <link href="css/front-style.css" rel="stylesheet"/>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <script>
        $(function () {
            $("#startdate").datepicker({
                format: 'd MM yyyy',
            });
        });
        $(function () {
            $("#enddate").datepicker({
                format: 'd MM yyyy',
            });
        });
    </script>
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <link href="http://cdn.datatables.net/tabletools/2.2.4/css/dataTables.tableTools.min.css" rel="stylesheet">
    <style>
        .DTTT_container {
            display: block;
            width: 100% !important;
            text-align: right;
        }

        table.subid_table_hdng thead > tr > th:nth-child(1) {
            width: 67px;
        }

        table.subid_table_hdng thead > tr > th:nth-child(2) {
            width: 85px;
        }

        table.subid_table_hdng thead > tr > th:nth-child(3) {
            width: 95px;
        }

        table.subid_table_hdng thead > tr > th:nth-child(4) {
            width: 74px;
        }

        @media (max-width: 1199px) {
            div#websites_wrapper {
                width: 1070px;
            }
        }
    </style>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-2"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('js', new Date());

        gtag('config', 'UA-97850161-2');
    </script>
    <!-- Global site tag (gtag.js) - Google Analytics -->


    <style type="text/css">
        @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap');

        body, h1, h2, h3, h4, h5, h6, p, div {
            font-family: 'Open Sans', sans-serif;
        }

        .submitbtn {
            padding-top: 35px;
        }

        .showconvr input {
            margin-right: 5px;
            position: relative;
            top: 2px;
        }

        .showconvr span {
            margin-right: 12px;
        }

        .clearbtn {
            padding-top: 35px;
        }

        .container {
            width: 100%;
        }

        .advertiser_reports_page .content-wrapper .advertiser_reports_page_wrap > section {
            padding-left: 25px;
            padding-right: 25px;
        }

        .navbar-header a.navbar-brand {
            padding-left: 10px !important;
        }

        .navbar-nav > li > a {
            font-family: 'Open Sans';
            font-size: 13px;
            font-weight: 600;
        }

        .advertiser_reports_page .content-wrapper .advertiser_reports_page_wrap > section.content-header {
            border-bottom: 1px solid #e7eaec;
            border-top: 1px solid #e7eaec;
            background: #fff;
            padding-bottom: 20px;
            padding-top: 20px;
        }

        .advertiser_reports_page .content-wrapper .advertiser_reports_page_wrap > section.content-header h1 small {
            display: block;
            padding: 0;
            margin-top: 8px;
            color: #4a4a4a !important;
            opacity: 1;
            font-weight: 400;
        }

        .box11-body label {
            font-size: 13px;
        }

        .topreportform form#myform {
            margin: 0 -8px;
            display: flex;
            flex-wrap: wrap;
            align-self: center;
        }

        .topreportform form#myform > div {
            padding: 0 8px;
            max-width: 200px;
            margin-bottom: 10px;
        }

        .topreportform form#myform > div:first-child {
            max-width: 380px;
        }

        .topreportform form#myform > div.showconvr {
            width: 150px;
        }

        .topreportform form#myform .submitbtn,
        .topreportform form#myform .clearbtn {
            display: flex;
            align-items: flex-end;
        }

        .dividing-line {
            margin: 10px 0;
            border-top: 1px solid #ddd;
        }

        .reportdataform h4.box2-title {
            margin-top: 20px;
        }

        .reportactionform {
            margin-left: -5px;
            margin-right: -5px;
            display: flex;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .reportactionbtn .form-group {
            min-height: 34px;
            display: inline-block;
            margin: 5px 7px;
        }

        .btn:focus {
            outline: none;
        }

        .btn-white {
            color: inherit;
            background: #fff;
            border: 1px solid #e7eaec;
        }

        .btn-success[disabled], .btn-success[disabled]:active, .btn-success[disabled]:focus, .btn-success[disabled]:hover {
            background-color: #1f90d8;
            border-color: #1f90d8;
        }

        span.btn.btn-white.btn-outline {
            border: 1px solid #e7eaec;
            color: #4a4a4a;
        }

        .btn-white[disabled], .btn-white[disabled]:active, .btn-white[disabled]:focus, .btn-white[disabled]:hover, fieldset[disabled] .btn-white {
            color: #cacaca;
            background: #fff;
            border: 1px solid #e7eaec;
        }

        .btn[disabled] {
            cursor: not-allowed;
        }

        .btn.btn-white:focus {
            outline: none;
            background-color: #fff !important;
            border-color: #e7eaec !important;
        }

        .reportdataform table.dataTable {
            border-collapse: separate;
            border: 1px solid #ddd;
            border-spacing: 0;
        }

        .reportdataform table.dataTable tr {
            background-image: none;
            background-size: 40px;
            transition: .5s;
        }

        .reportdataform table.dataTable tbody tr:nth-child(even) {
            background: #f5f5f5;
        }

        .reportdataform table.dataTable tbody tr:nth-child(odd) {
            background: #fff;
        }

        .reportdataform table.dataTable th {
            border-bottom: 1px solid #ddd;
            border-right: 1px solid #ddd;
            padding: 9px;
            background: transparent;
            font-weight: bold;
            color: #2B2A2A;
            text-align: center;
        }

        .reportdataform table.dataTable td {
            padding: 9px;
            border-right: 1px solid #ddd;
            text-overflow: ellipsis;
        }

        div#websites_wrapper {
            padding-top: 45px;
            position: relative;
            margin-top: 20px;
        }

        div#websites_wrapper > .row {
            margin: 0;
        }

        div#websites_wrapper > .row > div:first-child {
            padding-left: 0;
        }

        div#websites_wrapper > .row > div:last-child {
            padding-right: 0;
        }

        .reportdataform table.dataTable tfoot tr th {
            border-top: 1px solid #ddd !important;
        }

        div#websites_wrapper .row:first-child > div {
            position: static;
        }

        div#websites_wrapper div#websites_filter {
            position: absolute;
            top: 0px;
            left: 0px;
        }

        div#websites_wrapper div#websites_filter > label {
            font-size: 0;
        }

        div#websites_wrapper div#websites_filter > label input.form-control {
            margin: 0;
            height: 35px;
            font-size: 14px;
        }

        .reportactionform .form-group:first-child {
            padding-left: 200px;
        }

        .advertiser_reports_page_wrap .topreportform {
            padding-top: 10px;
        }


        @media (max-width: 1280px) {
            .topreportform form#myform > div {
                max-width: 160px;
                margin-bottom: 10px;
            }
        }

        @media (max-width: 1199px) {
            body div#websites_wrapper {
                width: 100%;
            }

            .reportdataform table.dataTable th {
                min-width: 130px;
            }
        }

        @media (max-width: 991px) {
            .lablwidth {
                width: 100% !important;
            }
        }

        @media (max-width: 768px) {
            .dataTables_wrapper .row:first-child {
                display: block !important;
            }

            .fixed .content-wrapper {
                padding-top: 50px !important;
            }
        }

        @media (max-width: 767px) {
            div#websites_wrapper {
                padding-top: 0;
            }

            div#websites_wrapper > .row > div {
                padding: 0;
            }

            div#websites_wrapper > .row:first-child > div {
                padding: 0px 10px;
                position: relative;
            }

            div#websites_wrapper > .row:last-child > div {
                padding: 5px 10px;
            }

            div#websites_filter label {
                float: left;
            }

            .box2-body .reportactionbtn {
                margin-bottom: 12px;
            }

            div#websites_wrapper > .row:first-child > div:last-child {
                padding-top: 50px;
            }

        }

        @media (max-width: 640px) {

            .content-header {
                padding-left: 0;
                padding-right: 0;
            }

            .content {
                padding-left: 0;
                padding-right: 0;
            }

            .submitbtn {
                padding-top: 0;
            }

            .topreportform form#myform > div {
                max-width: 100%;
                flex: 0 0 50%;
                margin-bottom: 10px;
            }

            .topreportform form#myform > div.showconvr {
                width: 100%;
                flex: 0 0 100%;
            }

            .topreportform form#myform .submitbtn, .topreportform form#myform .clearbtn {
                flex: 0 0 auto;
            }
        }

        @media (max-width: 575px) {
            a.navbar-brand {
                display: flex;
                align-items: center;
            }

            a.navbar-brand img {
                height: 30px !important;
            }

            .navbar-custom-menu > .navbar-nav > li:first-child {
                display: none;
            }

            .navbar-header button.navbar-toggle {
                float: left;
            }

            .main-header .container .navbar-custom-menu {
                right: 0;
                top: 0;
                position: absolute;
            }

            .reportactionform .form-group:first-child {
                padding-left: 0;
                padding-top: 45px;
            }

            div#websites_wrapper div#websites_filter {
                width: 277px;
            }

            div#websites_wrapper div#websites_filter label, div#websites_wrapper div#websites_filter label input {
                width: 100%;
            }

            .topreportform form#myform > div {
                flex: 0 0 100%;
            }

        }

        @media (max-width: 480px) {

            .advertiser_reports_page .content-wrapper .advertiser_reports_page_wrap > section {
                padding-left: 10px;
                padding-right: 10px;
            }

            .main-header .container {
                padding: 0 10px 0 0;
            }
        }

        @media (max-width: 375px) {

            .box-body {
                padding: 5px;
            }

        }

    </style>


</head>
<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
<body class="skin-red-light layout-top-nav fixed advertiser_reports_page">
<img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
<div class="wrapper">

    <? require_once 'account_menu_19042022.php'; ?>

    <!-- Full Width Column -->
    <div class="content-wrapper">
        <div class="advertiser_reports_page_wrap">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    Advertiser reports
                    <small>Collected data regarding your campaign traffic.</small>
                </h1>
            </section>

            <!-- Main content -->
            <section class="content">

                <div class="row">

                    <?
                    $startdate = (isset($_REQUEST['startdate'])) ? (int)$_REQUEST['startdate'] : "";
                    $enddate = (isset($_REQUEST['enddate'])) ? (int)$_REQUEST['enddate'] : "";
                    $cid = (isset($_REQUEST['cid'])) ? (int)$_REQUEST['cid'] : "";
                    $countrycid = (isset($_REQUEST['country'])) ? (int)$_REQUEST['country'] : "";
                    $group = (isset($_REQUEST['group'])) ? (int)$_REQUEST['group'] : "";
                    ?>

                    <div class="col-md-12">
                        <div class="box1 box1-danger topreportform">
                            <!-- <div class="box1-header with-border">
                              <h4 class="box1-title"><i class="fa fa-cogs fa-fw"></i> Report details and filters</h4>
                            </div> -->
                            <div class="box11-body">

                                <form action="account_advertiser_reports-test.php" method="post" id="myform">
                                    <div class="">
                                        <label class="lablwidth">Date range :</label>
                                        <!-- <div class="input-group" style="display: inherit;"> -->
                                        <!-- <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span> -->

                                        <!--  <?php
                                        $finaldate = "";

                                        if ($_GET['auto'] == 'ok') {
                                            $currentDate = date('d F Y');
                                            $date = strtotime("-6 day");
                                            $sevendate = date('d F Y', $date);
                                            //$finaldate = "$sevendate - $currentDate";
                                        }

                                        $currentDate = date('d F Y');
                                        $date = strtotime("-6 day");
                                        $sevendate = date('d F Y', $date);
                                        //$finaldate = "$sevendate - $currentDate";


                                        if ($_GET['shortby'] == 'date') {
                                            $currentDate = date('d F Y');
                                            $date = strtotime("-6 day");
                                            $sevendate = date('d F Y', $date);
                                            //$finaldate = "$sevendate - $currentDate";
                                            $group = 1;
                                        }
                                        if ($_GET['shortby'] == 'country') {
                                            $group = 3;
                                        }
                                        if ($_GET['shortby'] == 'campaign') {
                                            $group = 8;
                                        }

                                        ?> -->


                                        <!--  <input name="daterange" id="daterange" type="text"  value="<?php echo $finaldate; ?>" class="form-control" readonly style="background-color:#FFF;">
                  </div> -->

                                        <div class="input-group">
                                            <div class="react-datepicker-wrapper">
                                                <div class="react-datepicker__input-container">
                                                    <input type="text" id="startdate" name="startdate"
                                                           class="form-control" data-date-end-date="0d"
                                                           value="<?php echo $sevendate; ?>">
                                                </div>
                                            </div>
                                            <span class="input-group-addon">-</span>
                                            <div class="react-datepicker-wrapper">
                                                <div class="react-datepicker__input-container">
                                                    <input type="text" id="enddate" name="enddate" class="form-control"
                                                           data-date-end-date="0d" value="<?php echo $currentDate; ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="">

                                        <label class="lablwidth">Campaigns :</label>
                                        <select name="cid" id="cid" class="form-control">
                                            <option value="0" <? if ($cid == '0') {
                                                echo 'selected';
                                            } ?>>All campaigns
                                            </option>
                                            <?
                                            $domains = mysql_query("SELECT * FROM `campaigns` WHERE `username`='$user' AND `status`!='Pending' AND `status`!='Denied'");

                                            while ($dr = mysql_fetch_array($domains)) {
                                                if ($cid == $dr["id"]) {
                                                    echo '<option value="' . $dr["id"] . '" selected>' . $dr["title"] . '</option>';
                                                } else {
                                                    echo '<option value="' . $dr["id"] . '">' . $dr["title"] . '</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="">
                                        <label class="lablwidth">Country :</label>
                                        <select name="country" id="country" class="form-control">
                                            <option value="All" <? if ($countrycid == 'All') {
                                                echo 'selected';
                                            } ?>>All Country
                                            </option>
                                            <option value='AF'>Afghanistan ( AF )</option>
                                            <option value='AX'>Aland Islands ( AX )</option>
                                            <option value='AL'>Albania ( AL )</option>
                                            <option value='DZ'>Algeria ( DZ )</option>
                                            <option value='AS'>American Samoa ( AS )</option>
                                            <option value='AD'>Andorra ( AD )</option>
                                            <option value='AO'>Angola ( AO )</option>
                                            <option value='AI'>Anguilla ( AI )</option>
                                            <option value='AQ'>Antarctica ( AQ )</option>
                                            <option value='AG'>Antigua and Barbuda ( AG )</option>
                                            <option value='AR'>Argentina ( AR )</option>
                                            <option value='AM'>Armenia ( AM )</option>
                                            <option value='AW'>Aruba ( AW )</option>
                                            <option value='AP'>Asia/Pacific Region ( AP )</option>
                                            <option value='AU'>Australia ( AU )</option>
                                            <option value='AT'>Austria ( AT )</option>
                                            <option value='AZ'>Azerbaijan ( AZ )</option>
                                            <option value='BS'>Bahamas ( BS )</option>
                                            <option value='BH'>Bahrain ( BH )</option>
                                            <option value='BD'>Bangladesh ( BD )</option>
                                            <option value='BB'>Barbados ( BB )</option>
                                            <option value='BY'>Belarus ( BY )</option>
                                            <option value='BE'>Belgium ( BE )</option>
                                            <option value='BZ'>Belize ( BZ )</option>
                                            <option value='BJ'>Benin ( BJ )</option>
                                            <option value='BM'>Bermuda ( BM )</option>
                                            <option value='BT'>Bhutan ( BT )</option>
                                            <option value='BO'>Bolivia ( BO )</option>
                                            <option value='BA'>Bosnia and Herzegovina ( BA )</option>
                                            <option value='BW'>Botswana ( BW )</option>
                                            <option value='BV'>Bouvet Island ( BV )</option>
                                            <option value='BR'>Brazil ( BR )</option>
                                            <option value='IO'>British Indian Ocean Territory ( IO )</option>
                                            <option value='BN'>Brunei Darussalam ( BN )</option>
                                            <option value='BG'>Bulgaria ( BG )</option>
                                            <option value='BF'>Burkina Faso ( BF )</option>
                                            <option value='BI'>Burundi ( BI )</option>
                                            <option value='KH'>Cambodia ( KH )</option>
                                            <option value='CM'>Cameroon ( CM )</option>
                                            <option value='CA'>Canada ( CA )</option>
                                            <option value='CV'>Cape Verde ( CV )</option>
                                            <option value='KY'>Cayman Islands ( KY )</option>
                                            <option value='CF'>Central African Republic ( CF )</option>
                                            <option value='TD'>Chad ( TD )</option>
                                            <option value='CL'>Chile ( CL )</option>
                                            <option value='CN'>China ( CN )</option>
                                            <option value='CX'>Christmas Island ( CX )</option>
                                            <option value='CC'>Cocos (Keeling) Islands ( CC )</option>
                                            <option value='CO'>Colombia ( CO )</option>
                                            <option value='KM'>Comoros ( KM )</option>
                                            <option value='CG'>Congo ( CG )</option>
                                            <option value='CD'>Congo, The Democratic Republic of the ( CD )</option>
                                            <option value='CK'>Cook Islands ( CK )</option>
                                            <option value='CR'>Costa Rica ( CR )</option>
                                            <option value='CI'>Cote D'Ivoire ( CI )</option>
                                            <option value='HR'>Croatia ( HR )</option>
                                            <option value='CU'>Cuba ( CU )</option>
                                            <option value='CY'>Cyprus ( CY )</option>
                                            <option value='CZ'>Czech Republic ( CZ )</option>
                                            <option value='DK'>Denmark ( DK )</option>
                                            <option value='DJ'>Djibouti ( DJ )</option>
                                            <option value='DM'>Dominica ( DM )</option>
                                            <option value='DO'>Dominican Republic ( DO )</option>
                                            <option value='EC'>Ecuador ( EC )</option>
                                            <option value='EG'>Egypt ( EG )</option>
                                            <option value='SV'>El Salvador ( SV )</option>
                                            <option value='GQ'>Equatorial Guinea ( GQ )</option>
                                            <option value='ER'>Eritrea ( ER )</option>
                                            <option value='EE'>Estonia ( EE )</option>
                                            <option value='ET'>Ethiopia ( ET )</option>
                                            <option value='EU'>Europe ( EU )</option>
                                            <option value='FK'>Falkland Islands (Malvinas) ( FK )</option>
                                            <option value='FO'>Faroe Islands ( FO )</option>
                                            <option value='FJ'>Fiji ( FJ )</option>
                                            <option value='FI'>Finland ( FI )</option>
                                            <option value='FR'>France ( FR )</option>
                                            <option value='GF'>French Guiana ( GF )</option>
                                            <option value='PF'>French Polynesia ( PF )</option>
                                            <option value='TF'>French Southern Territories ( TF )</option>
                                            <option value='GA'>Gabon ( GA )</option>
                                            <option value='GM'>Gambia ( GM )</option>
                                            <option value='GE'>Georgia ( GE )</option>
                                            <option value='DE'>Germany ( DE )</option>
                                            <option value='GH'>Ghana ( GH )</option>
                                            <option value='GI'>Gibraltar ( GI )</option>
                                            <option value='GR'>Greece ( GR )</option>
                                            <option value='GL'>Greenland ( GL )</option>
                                            <option value='GD'>Grenada ( GD )</option>
                                            <option value='GP'>Guadeloupe ( GP )</option>
                                            <option value='GU'>Guam ( GU )</option>
                                            <option value='GT'>Guatemala ( GT )</option>
                                            <option value='GG'>Guernsey ( GG )</option>
                                            <option value='GN'>Guinea ( GN )</option>
                                            <option value='GW'>Guinea-Bissau ( GW )</option>
                                            <option value='GY'>Guyana ( GY )</option>
                                            <option value='HT'>Haiti ( HT )</option>
                                            <option value='HM'>Heard Island and McDonald Islands ( HM )</option>
                                            <option value='VA'>Holy See (Vatican City State) ( VA )</option>
                                            <option value='HN'>Honduras ( HN )</option>
                                            <option value='HK'>Hong Kong ( HK )</option>
                                            <option value='HU'>Hungary ( HU )</option>
                                            <option value='IS'>Iceland ( IS )</option>
                                            <option value='IN'>India ( IN )</option>
                                            <option value='ID'>>Indonesia ( ID )</option>
                                            <option value='IQ'>Iraq ( IQ )</option>
                                            <option value='IE'>Ireland ( IE )</option>
                                            <option value='IM'>Isle of Man ( IM )</option>
                                            <option value='IL'>Israel ( IL )</option>
                                            <option value='IT'>Italy ( IT )</option>
                                            <option value='JM'>Jamaica ( JM )</option>
                                            <option value='JP'>Japan ( JP )</option>
                                            <option value='JE'>Jersey ( JE )</option>
                                            <option value='JO'>Jordan ( JO )</option>
                                            <option value='KZ'>Kazakhstan ( KZ )</option>
                                            <option value='KE'>Kenya ( KE )</option>
                                            <option value='KI'>Kiribati ( KI )</option>
                                            <option value='KP'>Korea, Democratic People's Republic of ( KP )</option>
                                            <option value='KR'>Korea, Republic of ( KR )</option>
                                            <option value='XK'>Kosovo ( XK )</option>
                                            <option value='KW'>Kuwait ( KW )</option>
                                            <option value='KG'>Kyrgyzstan ( KG )</option>
                                            <option value='LA'>Lao People's Democratic Republic ( LA )</option>
                                            <option value='LV'>Latvia ( LV )</option>
                                            <option value='LB'>Lebanon ( LB )</option>
                                            <option value='LS'>Lesotho ( LS )</option>
                                            <option value='LR'>Liberia ( LR )</option>
                                            <option value='LY'>Libyan Arab Jamahiriya ( LY )</option>
                                            <option value='LI'>Liechtenstein ( LI )</option>
                                            <option value='LT'>Lithuania ( LT )</option>
                                            <option value='LU'>Luxembourg ( LU )</option>
                                            <option value='MO'>Macau ( MO )</option>
                                            <option value='MK'>Macedonia ( MK )</option>
                                            <option value='MG'>Madagascar ( MG )</option>
                                            <option value='MW'>Malawi ( MW )</option>
                                            <option value='MY'>Malaysia ( MY )</option>
                                            <option value='MV'>Maldives ( MV )</option>
                                            <option value='ML'>Mali ( ML )</option>
                                            <option value='MT'>Malta ( MT )</option>
                                            <option value='MH'>Marshall Islands ( MH )</option>
                                            <option value='MQ'>Martinique ( MQ )</option>
                                            <option value='MR'>Mauritania ( MR )</option>
                                            <option value='MU'>Mauritius ( MU )</option>
                                            <option value='YT'>Mayotte ( YT )</option>
                                            <option value='MX'>Mexico ( MX )</option>
                                            <option value='FM'>Micronesia, Federated States of ( FM )</option>
                                            <option value='MD'>Moldova, Republic of ( MD )</option>
                                            <option value='MC'>Monaco ( MC )</option>
                                            <option value='MN'>Mongolia ( MN )</option>
                                            <option value='ME'>Montenegro ( ME )</option>
                                            <option value='MS'>Montserrat ( MS )</option>
                                            <option value='MA'>Morocco ( MA )</option>
                                            <option value='MZ'>Mozambique ( MZ )</option>
                                            <option value='MM'>Myanmar ( MM )</option>
                                            <option value='NA'>Namibia ( NA )</option>
                                            <option value='NR'>Nauru ( NR )</option>
                                            <option value='NP'>Nepal ( NP )</option>
                                            <option value='NL'>Netherlands ( NL )</option>
                                            <option value='AN'>Netherlands Antilles ( AN )</option>
                                            <option value='NC'>New Caledonia ( NC )</option>
                                            <option value='NZ'>New Zealand ( NZ )</option>
                                            <option value='NI'>Nicaragua ( NI )</option>
                                            <option value='NE'>Niger ( NE )</option>
                                            <option value='NG'>Nigeria ( NG )</option>
                                            <option value='NU'>Niue ( NU )</option>
                                            <option value='NF'>Norfolk Island ( NF )</option>
                                            <option value='MP'>Northern Mariana Islands ( MP )</option>
                                            <option value='NO'>Norway ( NO )</option>
                                            <option value='OM'>Oman ( OM )</option>
                                            <option value='PK'>Pakistan ( PK )</option>
                                            <option value='PW'>Palau ( PW )</option>
                                            <option value='PS'>Palestinian Territory, Occupied ( PS )</option>
                                            <option value='PA'>Panama ( PA )</option>
                                            <option value='PG'>Papua New Guinea ( PG )</option>
                                            <option value='PY'>Paraguay ( PY )</option>
                                            <option value='PE'>Peru ( PE )</option>
                                            <option value='PH'>Philippines ( PH )</option>
                                            <option value='PN'>Pitcairn Islands ( PN )</option>
                                            <option value='PL'>Poland ( PL )</option>
                                            <option value='PT'>Portugal ( PT )</option>
                                            <option value='PR'>Puerto Rico ( PR )</option>
                                            <option value='QA'>Qatar ( QA )</option>
                                            <option value='RE'>Reunion ( RE )</option>
                                            <option value='RO'>Romania ( RO )</option>
                                            <option value='RU'>Russian Federation ( RU )</option>
                                            <option value='RW'>Rwanda ( RW )</option>
                                            <option value='BL'>Saint Barthelemy ( BL )</option>
                                            <option value='SH'>Saint Helena ( SH )</option>
                                            <option value='KN'>Saint Kitts and Nevis ( KN )</option>
                                            <option value='LC'>Saint Lucia ( LC )</option>
                                            <option value='MF'>Saint Martin ( MF )</option>
                                            <option value='PM'>Saint Pierre and Miquelon ( PM )</option>
                                            <option value='VC'>Saint Vincent and the Grenadines ( VC )</option>
                                            <option value='WS'>Samoa ( WS )</option>
                                            <option value='SM'>San Marino ( SM )</option>
                                            <option value='ST'>Sao Tome and Principe ( ST )</option>
                                            <option value='SA'>Saudi Arabia ( SA )</option>
                                            <option value='SN'>Senegal ( SN )</option>
                                            <option value='RS'>Serbia ( RS )</option>
                                            <option value='SC'>Seychelles ( SC )</option>
                                            <option value='SL'>Sierra Leone ( SL )</option>
                                            <option value='SG'>Singapore ( SG )</option>
                                            <option value='SK'>Slovakia ( SK )</option>
                                            <option value='SI'>Slovenia ( SI )</option>
                                            <option value='SB'>Solomon Islands ( SB )</option>
                                            <option value='SO'>Somalia ( SO )</option>
                                            <option value='ZA'>South Africa ( ZA )</option>
                                            <option value='GS'>South Georgia and the South Sandwich Islands ( GS )
                                            </option>
                                            <option value='ES'>Spain ( ES )</option>
                                            <option value='LK'>Sri Lanka ( LK )</option>
                                            <option value='SR'>Suriname ( SR )</option>
                                            <option value='SJ'>Svalbard and Jan Mayen ( SJ )</option>
                                            <option value='SZ'>Swaziland ( SZ )</option>
                                            <option value='SE'>Sweden ( SE )</option>
                                            <option value='CH'>Switzerland ( CH )</option>
                                            <option value='TW'>Taiwan ( TW )</option>
                                            <option value='TJ'>Tajikistan ( TJ )</option>
                                            <option value='TZ'>Tanzania, United Republic of ( TZ )</option>
                                            <option value='TH'>Thailand ( TH )</option>
                                            <option value='TL'>Timor-Leste ( TL )</option>
                                            <option value='TG'>Togo ( TG )</option>
                                            <option value='TK'>Tokelau ( TK )</option>
                                            <option value='TO'>Tonga ( TO )</option>
                                            <option value='TT'>Trinidad and Tobago ( TT )</option>
                                            <option value='TN'>Tunisia ( TN )</option>
                                            <option value='TR'>Turkey ( TR )</option>
                                            <option value='TM'>Turkmenistan ( TM )</option>
                                            <option value='TC'>Turks and Caicos Islands ( TC )</option>
                                            <option value='TV'>Tuvalu ( TV )</option>
                                            <option value='UG'>Uganda ( UG )</option>
                                            <option value='UA'>Ukraine ( UA )</option>
                                            <option value='AE'>United Arab Emirates ( AE )</option>
                                            <option value='GB'>United Kingdom ( GB )</option>
                                            <option value='US'>United States ( US )</option>
                                            <option value='UM'>United States Minor Outlying Islands ( UM )</option>
                                            <option value='UY'>Uruguay ( UY )</option>
                                            <option value='UZ'>Uzbekistan ( UZ )</option>
                                            <option value='VU'>Vanuatu ( VU )</option>
                                            <option value='VE'>Venezuela ( VE )</option>
                                            <option value='VN'>Vietnam ( VN )</option>
                                            <option value='VG'>Virgin Islands, British ( VG )</option>
                                            <option value='VI'>Virgin Islands, U.S. ( VG )</option>
                                            <option value='WF'>Wallis and Futuna ( WF )</option>
                                            <option value='EH'>Western Sahara ( EH )</option>
                                            <option value='YE'>Yemen ( YE )</option>
                                            <option value='ZM'>Zambia ( ZM )</option>
                                        </select>
                                    </div>


                                    <div class="">
                                        <label class="lablwidth">Group results by :</label>
                                        <select name="group" id="group" class="form-control">
                                            <option <? if ($group == '1') {
                                                echo 'selected';
                                            } ?> value="1">Day
                                            </option>
                                            <option <? if ($group == '2') {
                                                echo 'selected';
                                            } ?> value="2">Publisher
                                            </option>
                                            <option <? if ($group == '9') {
                                                echo 'selected';
                                            } ?> value="9">Subid
                                            </option>
                                            <option <? if ($group == '3') {
                                                echo 'selected';
                                            } ?> value="3">Country
                                            </option>
                                            <option <? if ($group == '4') {
                                                echo 'selected';
                                            } ?> value="4">Category
                                            </option>
                                            <option <? if ($group == '5') {
                                                echo 'selected';
                                            } ?> value="5">Browser
                                            </option>
                                            <option <? if ($group == '6') {
                                                echo 'selected';
                                            } ?> value="6">Operating system
                                            </option>
                                            <!--<option <? if ($group == '7') {
                                                echo 'selected';
                                            } ?> value="7">Origin</option>-->
                                            <option <? if ($group == '8') {
                                                echo 'selected';
                                            } ?> value="8">Campaign
                                            </option>
                                        </select>

                                    </div>


                                    <div class=" showconvr">
                                        <label class="lablwidth">Show Conversions :</label>
                                        <input type="radio" name="conversion" id="conversion" value="1"><span>Yes</span>
                                        <input type="radio" name="conversion" id="conversion" value="0"
                                               checked=""><span>No</span>

                                    </div>


                                    <div class="submitbtn">
                                        <button type="submit" name="dosub" class="btn btn-danger" id="run_report">Run
                                            report
                                        </button>
                                    </div>
                                    <div class="clearbtn">
                                        <button type="submit" name="clearbtn" class="btn btn-primary"
                                                onClick="window.location.reload();">Clear Filter
                                        </button>
                                    </div>

                                    <!-- <div class=""> In order to block domains from displaying one of your campaigns you have to select the campaign and group results by domain<br>
                                     To unblock domains that no longer appear in your statistics simply remove them from the Campaign edit section. </div>
                                   -->

                                </form>

                                <div class="clearfix" style="margin-bottom:20px;"></div>
                            </div>
                        </div>

                    </div>


                    <div class="col-md-12">
                        <div class="dividing-line"></div>

                        <div class="box2 box-danger reportdataform">
                            <!-- <div class="box2-header with-border">
                              <h4 class="box2-title"><i class="fa fa-external-link fa-fw"></i> Report data</h4>
                            </div> -->
                            <div class="box2-body">
                                <!-- <div class="reportactionbtn">
                                  <div class="reportactionform">
                                      <div class="form-group"><a href="https://platform.yeesshh.com/wizard" class="btn btn-primary">New Campaign</a></div>
                                      <div class="form-group">
                                          <div class="btn-group btn-mobile">
                                              <button title="The records below have no changes yet" type="button" class="btn btn-success btn-mobile" disabled=""><i class="fa fa-save"></i> Save</button>
                                              <button title="The records below have no changes yet" type="button" class="btn btn-white btn-mobile" disabled=""><i class="fa fa-repeat"></i> Discard</button>
                                          </div>
                                      </div>
                                      <div class="form-group">
                                          <div class="btn-group btn-mobile">
                                              <span class="btn btn-white btn-outline btn-fake btn-mobile">
                                                  <small><b> Selected: 0 records </b></small>
                                              </span>
                                              <button title="Click to delete selected records" type="button" class="btn btn-danger btn-mobile" disabled=""><span class="glyphicon glyphicon-remove"></span> Delete</button>
                                              <div class="btn-group btn-mobile">
                                                  <div class="dropdown">
                                                      <button title='Set value of "Enabled" field for the selected records' type="button" class="btn btn-white dropdown-toggle btn-mobile" disabled="">
                                                          Set enabled <span class=""><span class="caret"></span></span>
                                                      </button>
                                                      <ul class="dropdown-menu">
                                                          <li><a href="#">Yes</a></li>
                                                          <li><a href="#">No</a></li>
                                                      </ul>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="form-group">
                                          <button type="button" class="btn btn-white btn-mobile"><i class="fa fa-th-list"></i> Columns</button>
                                      </div>
                                      <div class="form-group">
                                          <div class="btn-group btn-mobile">
                                              <div class="btn-group btn-mobile">
                                                  <div class="dropdown">
                                                      <button type="button" class="btn btn-white dropdown-toggle btn-mobile">
                                                          <i class="fa fa-cloud-download"></i> Export <span class=""><span class="caret"></span></span>
                                                      </button>
                                                      <ul class="dropdown-menu">
                                                          <li><a href="#">To JSON</a></li>
                                                          <li><a href="#">To CSV</a></li>
                                                      </ul>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div> -->

                                <div class="table-responsive" id="loader" style="overflow: auto;">


                                </div>
                                <div class="clearfix" style="margin-bottom:20px;"></div>
                            </div>
                        </div>

                    </div>


                </div><!-- /.row -->

                <input type="hidden" id="clickvalue" value="<?php echo $_GET['auto']; ?>">
                <input type="hidden" id="clickvalue1" value="<?php echo $_GET['shortby']; ?>">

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
<script src="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js"></script>
<script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
<script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
<script src="http://code.highcharts.com/highcharts.js"></script>
<script src="js/jquery.highchartTable.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.2/moment.min.js" type="text/javascript"></script>
<script src="plugins/datepicker/bootstrap-datepicker.js" type="text/javascript"></script>
<script src="http://cdn.datatables.net/tabletools/2.2.4/js/dataTables.tableTools.min.js"
        type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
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
    $("select").select2({minimumResultsForSearch: 10});
</script>
<script>
    $(document).ready(function () {
        var clickStauts = $('#clickvalue').val();
        if (clickStauts == "ok") {
            $('#myform').trigger('submit');
        }

    });

    $(document).ready(function () {
        var clickStauts = $('#clickvalue1').val();
        if (clickStauts == "date") {
            $('#myform').trigger('submit');
        } else if (clickStauts == "campaign") {
            $('#myform').trigger('submit');
        } else if (clickStauts == "country") {
            $('#myform').trigger('submit');
        }

    });


</script>
<script>
    function lscript(url) {
        document.getElementById("imgscript").src = url;
    }

    $('body').on('hidden.bs.modal', '.modal', function () {
        $(this).removeData('bs.modal');
    });

</script>


<script>

    //hang on event of form with id=myform
    $("#myform").submit(function (e) {
        $("#loader").html('<div align=center><img style="margin:50px;" src=images/loading2.gif></div>');
        e.preventDefault();
        var actionurl = "account_advertiser_reports_load_test.php";
        $.ajax({
            url: actionurl,
            type: 'post',
            data: $("#myform").serialize(),
            success: function (data) {
                $("#loader").html(data);
                var table = $('#websites').dataTable({
                    "bPaginate": false,
                    "bLengthChange": false,
                    "bFilter": true,
                    "bSort": true,
                    "bInfo": true,
                    "bAutoWidth": false,
                    "aaSorting": [],
                    language: {
                        searchPlaceholder: "Search"
                    },
                    "dom": 'Bfrtip',
                    "buttons": [
                        'csv', 'excel'
                    ]

                });
                var tableTools = new $.fn.dataTable.TableTools(table, {
                    'sSwfPath': 'http://cdn.datatables.net/tabletools/2.2.4/swf/copy_csv_xls.swf',
                    'aButtons': ['copy', 'csv', {
                        'sExtends': 'xls',
                        'sFileName': '*.xls',
                        'sButtonText': 'XLS'
                    }, 'print']
                });
                $(tableTools.fnContainer()).insertBefore('#websites_wrapper');
                $('#websites').highchartTable();
            },
            error: function () {
                $("#loader").html('<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching your reports.</div>');
            }
        });

    });

</script>


<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content"></div>
    </div>
</div>


</body>
</html>