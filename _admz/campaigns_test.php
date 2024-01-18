<?


$ip = $_SERVER['REMOTE_ADDR'];
if (!(isset($_COOKIE['PuTlogged']))) {
    header('location: ../logout.php');
    die();
}
if ($_COOKIE['PuTlogged'] == '') {
    header('location: ../logout.php');
    die();
}
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';


$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
$gc = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `username`='$user'"));
if ($q[id] == '') {
    header('location: ../logout.php');
    die();
}
//if($q[username]!='tgves' && $q[username]!='t.bogdan') { header('location: ../logout.php'); die(); }
if ($q[usertype] != 'admin') {
    header('location: ../logout.php');
    die();
}
if ($p[id] == '') {
    header('location: ../account_just_registered.php');
    die();
}
if ($_SERVER['REMOTE_ADDR'] != $q[ip] && $q[usertype] != 'admin') {
    header('location: ../logout.php');
    die();
}
if ($q[status] == 'Banned') {
    header('location: ../logout.php');
    die();
}
$stdate = date("Ymd");

$aid = $_REQUEST['advertiser'];
$sear = $_REQUEST['sear'];

$advWhere = $srcWhere = '';
if ($aid) {
    $advWhere = "&&advertiser=$aid";
}

if ($sear) {
    $srcWhere = "&&sear=$sear";
}
$url = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$url_components = parse_url($url);
parse_str($url_components['query'], $params);
$implodeurl = implode($params);
$explodeurl = explode("?", $implodeurl);
$activecamp = ($explodeurl[1]);


?><!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Campaigns - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link href="librarii/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <link href="librarii/ionicons.min.css" rel="stylesheet" type="text/css"/>
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css"/>
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css"/>
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link href="librarii/select2.min.css" rel="stylesheet"/>
    <link href="css/select2.css" rel="stylesheet"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.12/css/dataTables.bootstrap.min.css"/>
    <link href="css/newstyle.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../fnon.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <!--[if lt IE 9]>
    <script src="librarii/html5shiv.min.js"></script>
    <script src="librarii/respond.min.js"></script>
    <![endif]-->
    <style>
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
    </style>
    <style>

        .cmpgntablists .nav > li > a {
            padding: 10px 7px;
        }

        .mt60 {
            margin-top: 60px;
        }

        .srchfltr {
            margin: 10px 0;
            float: left;
            width: 100%;
        }

        .mntopsrch {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
        }

        .mntopsrch .cmndivcol {
            padding: 0 10px;
            flex: 0 0 14%;
            margin-bottom: 10px;
        }

        .mntopsrch .cmndivcol.srchcol {
            flex: 0 0 25%;
        }

        .mntopsrch .cmndivcol.srchcol .input-group {
            width: 100%;
        }

        .mntopsrch .cmndivcol:nth-child(2) {
            flex: 0 0 22%;
        }

        .mntopsrch .cmndivcol.datecol {
            flex: 0 0 25%;
        }

        .mntopsrch .subsrchbtn {
            padding-top: 25px;
        }

        .cmndivcol:nth-child(6n) {
            margin: 0 !important;
        }

        input#search::placeholder {
            font-size: 12px;
        }

        #websites_wrapper .row > .col-sm-6:nth-child(2) {
            float: left;
        }

        #websites_wrapper .row > .col-sm-6:first-child {
            display: none;
        }

        #websites_filter {
            text-align: left;
        }

        td input[type=checkbox], td input[type=radio] {
            margin: 0;
        }

        #websites tr td:nth-child(8) {
            position: relative;
        }

        #websites tr td:nth-child(8) span {
            background: #000;
            display: inline-block;
            position: absolute;
            left: 0;
            right: 0;
            width: fit-content;
            margin: auto;
            color: #fff;
            padding: 4px 8px;
            font-size: 12px;
            border-radius: 4px;
            visibility: hidden;
            opacity: 0;
            transition: all ease 0.4s;
            max-width: 600px;
            bottom: 46px;
            z-index: 99;
        }

        #websites tr td:nth-child(8) a:hover + span {
            bottom: 40px;
            opacity: 1;
            visibility: visible;
            z-index: 9;
        }

        /*        #websites tr:first-child td:nth-child(7) span,
                #websites tr:first-child td:nth-child(8) span,
                #websites tr:nth-child(2) td:nth-child(7) span,
                #websites tr:nth-child(2) td:nth-child(8) span,
                #websites tr:nth-child(3) td:nth-child(7) span,
                #websites tr:nth-child(3) td:nth-child(8) span,
                #websites tr:nth-child(4) td:nth-child(7) span,
                #websites tr:nth-child(4) td:nth-child(8) span,
                #websites tr:nth-child(5) td:nth-child(7) span,
                #websites tr:nth-child(5) td:nth-child(8) span,
                #websites tr:nth-child(6) td:nth-child(7) span,
                #websites tr:nth-child(6) td:nth-child(8) span,
                #websites tr:nth-child(7) td:nth-child(7) span,
                #websites tr:nth-child(7) td:nth-child(8) span {
                    top: 46px;
                    bottom: auto;
                    z-index: 9;
                }
                #websites tr:first-child td:nth-child(7) a:hover + span,
                #websites tr:first-child td:nth-child(8) a:hover + span,
                #websites tr:nth-child(2) td:nth-child(7) a:hover + span,
                #websites tr:nth-child(2) td:nth-child(8) a:hover + span,
                #websites tr:nth-child(3) td:nth-child(7) a:hover + span,
                #websites tr:nth-child(3) td:nth-child(8) a:hover + span,
                #websites tr:nth-child(4) td:nth-child(7) a:hover + span,
                #websites tr:nth-child(4) td:nth-child(8) a:hover + span,
                #websites tr:nth-child(5) td:nth-child(7) a:hover + span,
                #websites tr:nth-child(5) td:nth-child(8) a:hover + span,
                #websites tr:nth-child(6) td:nth-child(7) a:hover + span,
                #websites tr:nth-child(6) td:nth-child(8) a:hover + span,
                #websites tr:nth-child(7) td:nth-child(7) a:hover + span,
                #websites tr:nth-child(7) td:nth-child(8) a:hover + span{
                    bottom: auto;
                    top: 40px;
                    z-index: 9;
                }*/
        #websites_wrapper .row:nth-child(2) > .col-sm-12 {
            padding-top: 78px;
            overflow: auto;
        }

        /*#websites_wrapper .row:nth-child(2) > .col-sm-12 table{
            overflow: hidden;
        }*/
        div#websites_filter {
            position: absolute;
            top: 30px;
            z-index: 9;
        }

        div.dataTables_wrapper div.dataTables_info {
            white-space: inherit;
        }

        .col-md-12.table-responsive.maincampgnpge {
            overflow: hidden;
        }


        @media (max-width: 1280px) {
            .maincampgnpge table th:nth-child(8),
            .maincampgnpge table td:nth-child(8) {
                min-width: 90px !important;
                width: auto !important;
            }

            .maincampgnpge table th:nth-child(13),
            .maincampgnpge table td:nth-child(13) {
                min-width: 80px !important;
                width: auto !important;
            }


        }

        @media (max-width: 990px) {
            .maincampgnpge table th:first-child, .maincampgnpge table td:first-child {
                min-width: auto !important;
            }

            .maincampgnpge table th, .maincampgnpge table td {
                min-width: 90px !important;
                width: auto !important;
            }
        }

        @media (max-width: 767px) {
            /*            body .custom-content-button,
                        body .custom-content-delete-button,
                        body .selectfilter {
                            top: 10px;
                        }*/
            div#websites_filter {
                padding-top: 0;
            }

            .nav-tabs-custom ul#tabs-navs {
                margin-bottom: 0;
            }

            div.dataTables_wrapper div.dataTables_paginate ul.pagination li {
                display: none;
            }

            div.dataTables_wrapper div.dataTables_paginate ul.pagination li#websites_first,
            div.dataTables_wrapper div.dataTables_paginate ul.pagination li#websites_previous,
            div.dataTables_wrapper div.dataTables_paginate ul.pagination li#websites_next,
            div.dataTables_wrapper div.dataTables_paginate ul.pagination li#websites_last {
                display: inline-block;
            }

        }

        @media (max-width: 640px) {
            div.dataTables_wrapper div.dataTables_filter label {
                flex-direction: column;
                align-items: flex-start;
            }

            #websites_wrapper .row:first-child > .col-sm-6:nth-child(2) {
                float: left;
                width: 100%;
            }

            div#websites_filter {
                padding-top: 0;
                width: 100%;
            }

            .custom-content-button,
            .custom-content-delete-button {
                left: 15px;
                width: calc(100% - 30px);
            }

            body .custom-content-button {
                top: 90px;
                width: 100%;
                left: 15px;
            }

            body .custom-content-delete-button {
                top: 130px;
                width: 100%;
                left: 15px;
            }

            .custom-content-button a.btn,
            #sndmenu a {
                width: calc(100% - 30px);
            }

            div#websites_filter input {
                width: calc(100% - 30px);
                margin: 0 !important;
            }

            #tab1 #websites_wrapper .row:nth-child(2) > .col-sm-12 {
                padding-top: 166px;
            }

            #tab1 #websites_wrapper .row:nth-child(2) > .col-sm-12 {
                padding-top: 203px;
            }

            body .selectfilter {
                width: calc(100% - 30px);
                position: absolute;
                top: 170px;
                z-index: 9;
                left: 15px;
            }
        }

        @media (max-width: 480px) {

            .mntopsrch .subsrchbtn {
                padding-top: 5px;
                padding-left: 10px;
                padding-bottom: 10px;
            }

            th.thnmbr {
                width: 1%;
            }

            th.thadvr {
                width: 15%;
            }

            th.thbid {
                width: 14%;
            }

            th.thbudg {
                width: 25%;
            }

            th.thaction {
                width: 5%;
            }

        }

        /**********11 May***********/
        th {
            font-size: 12px;
            padding: 5px 5px !important;
        }

        .tabs_active th:nth-child(1) {
            width: 10px;
            padding-right: 6px !important;
        }

        .tabs_active th:nth-child(2) {
            width: 48px;
            padding-right: 5px !important;
            text-align: center;
        }

        .tabs_active th:nth-child(3) {
            width: 40px;
            padding-right: 5px !important;
            text-align: center;
        }

        .tabs_active th:nth-child(4) {
            width: 40px;
            padding-right: 5px !important;
            text-align: center;
        }

        .tabs_active th:nth-child(5) {
            width: 55px;
        }

        .tabs_active th:nth-child(6) {
            width: 90px;
        }

        .tabs_active th:nth-child(7) {
            width: 110px;
        }

        .tabs_active th:nth-child(8) {
            width: 150px;
        }

        .tabs_active th:nth-child(8) {
            width: 150px;
        }

        .tabs_active th:nth-child(9) {
            width: 88px;
        }

        .tabs_active th:nth-child(10) {
            width: 65px;
        }

        .tabs_active th:nth-child(11) {
            width: 88px;
        }

        .tabs_active th:nth-child(12) {
            width: 50px;
        }

        .tabs_active th:nth-child(13) {
            width: 75px;
        }

        .tabs_active th {
            text-align: center;
        }

        #websites tr td {
            padding: 8px 6px;
            font-size: 13px;
            vertical-align: middle;
            text-align: center;
        }

        .enableanddisbaleswitch > label {
            height: 20px;
        }

        #websites tr td:nth-child(3),
        #websites tr td:nth-child(4) {
            text-align: center;
            vertical-align: middle;
        }

        #websites tr td:nth-child(9) {
            /* width: 100px;
            white-space: nowrap;
            text-overflow: ellipsis;   */
            overflow: initial;

        }

        #websites tr td:nth-child(9) a {
            display: block;
            overflow: hidden;

        }

        .actiontblbtns {
            width: 80px;
            display: flex;
            justify-content: center;
            margin: 0 auto;
            /*flex-wrap: wrap;
        overflow-x: scroll;*/
        }

        /* width */
        .actiontblbtns::-webkit-scrollbar {
            width: 8px;
            height: 5px;
        }

        /* Track */
        .actiontblbtns::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
            border-radius: 6px;
        }

        /* Handle */
        .actiontblbtns::-webkit-scrollbar-thumb {
            background: #4AC4D3;
            border-radius: 10px;
        }

        /* Handle on hover */
        .actiontblbtns::-webkit-scrollbar-thumb:hover {
            background: #4AC4D3;
        }

        .actiontblbtns a.editbtn {
            color: #4384c2 !important;
            border-color: #4384c2;
        }

        .actiontblbtns > a:not(:last-child) {
            margin: 0px 4px 0 0;
        }

        .actiontblbtns a {
            display: inline-block;
            height: 24px;
            width: 24px;
            text-align: center;
            padding: 0;
            line-height: 24px;
        }

        .actiontblbtns a:nth-child(3),
        .actiontblbtns a:nth-child(4) {
            margin-bottom: 0;
        }

        .actiontblbtns a.editbtn {
            color: #4384c2 !important;
            border-color: #4384c2 !important;
        }

        .actiontblbtns a.copybtn {
            color: #6cb8e1 !important;
            border-color: #6cb8e1;
        }

        .actiontblbtns a {
            display: inline-block;
            height: 30px;
            width: 30px;
            text-align: center;
            padding: 0;
            line-height: 30px;
        }

        .actiontblbtns a.deletebtn {
            color: #f14444 !important;
            border-color: #f14444;
        }

        .actiontblbtns a {
            display: inline-block;
            height: 20px;
            width: 20px;
            padding: 0;
            font-size: 12px;
            text-align: center;
            line-height: 18px;
        }

        .table-bordered > thead > tr > th, .table-bordered > thead > tr > td {
            border-bottom-width: 0;
        }

        #websites_wrapper .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            margin-bottom: 0;
        }

        #websites_wrapper .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }


        #websites_wrapper .slider.round {
            border-radius: 34px;
        }

        #websites_wrapper .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            -webkit-transition: .4s;
            transition: .4s;
            width: 50px;
            height: 20px;
        }

        #websites_wrapper .slider.round:before {
            border-radius: 50%;
        }

        #websites_wrapper .slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 0px;
            bottom: 0px;
            background-color: white;
            -webkit-transition: .4s;
            transition: .4s;
            box-shadow: 1px 1px 2px rgb(0 0 0 / 20%);
        }

        #websites_wrapper input:checked + .slider {
            background-color: #6ab7e1;
        }

        #websites_wrapper input:checked + .slider:before {
            -webkit-transform: translateX(29px);
            -ms-transform: translateX(29px);
            transform: translateX(29px);
        }

        #websites_wrapper input:checked + .slider {
            background-color: #6ab7e1;
        }

        table.dataTable thead .sorting:after, table.dataTable thead .sorting_asc:after, table.dataTable thead .sorting_desc:after, table.dataTable thead .sorting_asc_disabled:after, table.dataTable thead .sorting_desc_disabled:after {
            bottom: 4px;
        }

        /********17 May*******/
        .selectfilter {
            width: 130px;
            position: absolute;
            top: 30px;
            z-index: 9;
            left: 430px;
        }

        .actiontblbtns a {
            line-height: inherit !important;
        }

        .selectfilter .select2-container--default .select2-selection--single {
            height: 30px;
            line-height: 30px;
        }

        .selectfilter .select2-container--default .select2-selection--single .select2-selection__rendered {
            height: 30px;
            line-height: 30px;
        }

        .tabs_inactive th:nth-child(1), .tabs_inactive td:nth-child(1) {
            width: 10px;
            padding-right: 6px !important;
        }

        .tabs_inactive th:nth-child(2), .tabs_inactive td:nth-child(2) {
            width: 80px;
        }

        .tabs_inactive th:nth-child(3), .tabs_inactive td:nth-child(3) {
            width: 40px;
        }

        .tabs_inactive th:nth-child(4), .tabs_inactive td:nth-child(4) {
            width: 40px;
        }

        .tabs_inactive th:nth-child(5), .tabs_inactive td:nth-child(5) {
            width: 55px;
        }

        /* .tabs_inactive th:nth-child(6), .tabs_inactive td:nth-child(6) {
            width: 8% !important;
            max-width: 49px !important;
        } */
        .tabs_inactive th:nth-child(6), .tabs_inactive td:nth-child(8) {
            width: 90px;
        }

        .tabs_inactive th:nth-child(7), .tabs_inactive td:nth-child(7) {
            width: 110px;
        }

        .tabs_inactive th:nth-child(8), .tabs_inactive td:nth-child(8) {
            width: 150px;
        }

        .tabs_inactive th:nth-child(9), .tabs_inactive td:nth-child(9) {
            width: 95px;
        }

        .tabs_inactive th:nth-child(10), .tabs_inactive td:nth-child(10) {
            width: 125px;
        }

        .tabs_inactive th:nth-child(11), .tabs_inactive td:nth-child(11) {
            width: 90px;
        }

        .tabs_inactive th:nth-child(12), .tabs_inactive td:nth-child(12) {
            width: 120px;
        }

        .tabs_inactive th:nth-child(13), .tabs_inactive td:nth-child(13) {
            width: 40px;
        }

        .tabs_inactive th {
            text-align: center;
        }

        /* .tabs_inactive td{
            white-space: nowrap;
            text-overflow: ellipsis;
            overflow: hidden;
        } */

        td:nth-child(9) {
            position: relative;
        }

        .hurl + span {
            background: #000;
            display: inline-block;
            position: absolute;
            bottom: 46px;
            left: 0;
            right: 0;
            margin: auto;
            color: #fff;
            padding: 4px 8px;
            font-size: 12px;
            line-height: 15px;
            border-radius: 4px;
            visibility: hidden;
            opacity: 0;
            transition: all ease 0.4s;
            max-width: 400px;
            width: max-content;
            word-break: break-all;
            z-index: 9;
        }

        .hurl:hover + span {
            opacity: 1;
            visibility: visible;
            bottom: 34px;
        }

        table.dataTable thead .sorting:after, table.dataTable thead .sorting_asc:after, table.dataTable thead .sorting_desc:after, table.dataTable thead .sorting_asc_disabled:after, table.dataTable thead .sorting_desc_disabled:after {
            font-size: 10px;
            line-height: 16px;
        }

        /* table resizeable css */
        /* .table-responsive #websites_wrapper table#websites tbody tr td:nth-child(5) span {
            word-break: break-word;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            line-height: 16px;
            max-height: 32px;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
        } */

        .table-holder {
            overflow-x: scroll;
            overflow: auto;
        }

        .table thead span {
            display: block;
        }

        .table-responsive #websites_wrapper table#websites tr td a {
            word-break: break-word;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            max-height: 32px;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
        }

    </style>
</head>
<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
<body class="skin-red-light layout-top-nav fixed">
<img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
<div class="wrapper">

    <? require_once 'account_menu.php'; ?>

    <!-- Full Width Column -->
    <div class="content-wrapper">


        <!-- New code -->
        <div class="custom-content-header">
            <div class="container">
                <div class="custom-content-main">
                    <div class="custom-content-heading">
                        <h1>Campaigns</h1>
                    </div>

                </div>
                <!-- Inner Table -->
                <div class="content">
                    <?php
                    $stat = $_REQUEST['stat'];

                    if (isset($_REQUEST['searchQuery'])) {
                        $searchQuery = $_REQUEST['searchQuery'];
                        //echo '<h1>'.$searchQuery .'</h1>';
                    } else {
                        $searchQuery = 'empty';
                    }

                    $stat = explode('?', $stat);
                    $stat = $stat[0];

                    if ($stat != 'Active' && $stat != 'Paused' && $stat != 'Pending' && $stat != 'InActive' && $stat != 'Denied' && $stat != 'Out of funds' && $stat != 'daily limit reached' && $stat != 'advertiser limit reached' && $stat != 'Campaign Budget Reached' && $stat != 'Advertiser Budget Reached' && $stat != 'Daily Impression Cap Reached' && $stat != 'Daily Budget Cap Reached') {
                        $stat = 'Active';
                    }
                    ?>
                    <div class="nav-tabs-custom">
                        <div class="tabs">
                            <ul id="tabs-navs" class="nav nav-tabs pull-right">

                                <li <?php if ($stat == 'Active') { ?> class="active" <?php } ?>><a id="enabledBtn">Enabled</a>
                                </li>
                                <li <?php if ($stat != 'Active') { ?> class="active" <?php } ?>><a id="disabledBtn">Disabled</a>
                                </li>
                            </ul>
                        </div>

                        <div class="tab-content" id="websites_wrapper">
                            <div id="tab1">
                                <div class="col-md-12 table-responsive maincampgnpge">
                                    <?php
                                    session_start();
                                    if ($_SESSION['message']) {
                                        ?>
                                        <div class="alert alert-warning alert-dismissable">
                                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">
                                                &times;
                                            </button>
                                            <h4><i class="fa fa-warning"></i> Warning!</h4>
                                            <p><? echo $_SESSION['message']; ?></p>
                                        </div>

                                        <?
                                        unset($_SESSION['message']);
                                    }
                                    ?>
                                    <div class="custom-content-button">
                                        <a class="btn btn-danger" href="create_campaigns.php">New campaign</a>
                                    </div>
                                    <div class="custom-content-delete-button">
                                        <div id="sndmenu">
                                            <a id="b3" href="" class="btn btn-sm btn-danger disabled">
                                                <i class="fa fa-times"></i> Delete</a>
                                        </div>
                                    </div>
                                    <? if ($stat != 'Active') { ?>
                                        <div class="selectfilter">
                                            <select class="newfilter_for_select">
                                                <!--new statuses replacing "out of funds"-->
                                                <option value="campaigns.php?stat=Daily Budget Cap Reached<?php echo $advWhere;
                                                echo $srcWhere ?>" <?php if ($stat == 'Daily Budget Cap Reached') { ?> selected <?php } ?> >
                                                    Daily Budget Cap Reached
                                                </option>
                                                <option value="campaigns.php?stat=Daily Impression Cap Reached<?php echo $advWhere;
                                                echo $srcWhere ?>" <?php if ($stat == 'Daily Impression Cap Reached') { ?> selected <?php } ?>>
                                                    Daily Impression Cap Reached
                                                </option>
                                                <option value="campaigns.php?stat=Advertiser Budget Reached<?php echo $advWhere;
                                                echo $srcWhere ?>" <?php if ($stat == 'Advertiser Budget Reached') { ?> selected <?php } ?>>
                                                    Advertiser Budget Reached
                                                </option>
                                                <option value="campaigns.php?stat=Campaign Budget Reached<?php echo $advWhere;
                                                echo $srcWhere ?>" <?php if ($stat == 'Campaign Budget Reached') { ?> selected <?php } ?>>
                                                    Campaign Budget Reached
                                                </option>
                                                <!--new statuses end-->
                                            </select>
                                        </div>
                                    <?php } ?>


                                    <div id="websites_wrapper"
                                         class="dataTables_wrapper form-inline dt-bootstrap no-footer">
                                        <!-- <div class="row">
                                           <div class="col-sm-6"></div>
                                           <div class="col-sm-6">
                                              <div id="websites_filter" class="dataTables_filter">
                                               <div class="mange-input-btn">
                                                 <label>Search:<input type="search" class="form-control input-sm" placeholder="" aria-controls="websites"></label>
                                                   <div class="custom-content-button">
                                                       <a class="btn btn-danger" href="create_campaigns.php">New campaign</a>
                                                   </div>
                                               </div>
                                              </div>
                                           </div>
                                        </div> -->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="custom-inner-table">


                                                    <!-- Start table -->
                                                    <table id="websites"
                                                           class="table table-bordered table-hover <? if ($stat == 'Active') { ?> tabs_active <?php } else { ?> tabs_inactive <?php } ?>">

                                                        <thead>
                                                        <!--  <tr role="row" id="idrow_">
                                                             <td colspan="20" style="padding:0px;" rowspan="1">

                                                             </td>
                                                         </tr> -->
                                                        <tr class="camp_head">
                                                            <th class="thnmbr"><input type="checkbox"
                                                                                      name="multiselectcheckbox"
                                                                                      class="multideleteall"></th>
                                                            <th id="actionn" class="thaction"><span>Action</span></th>
                                                            <th id="enabledd" class="thactive"><span>Status</span></th>
                                                            <th id="approvee" class="thaprove"><span>Approve</span></th>
                                                            <th id="idd" class="thid"><span>#ID</span></th>
                                                            <th id="adveriser" class="thadvr"><span>Adveriser</span></th>
                                                            <th id="adveriser" class="thadvr"><span>Ad Placement</span></th>
                                                            <th id="campaignnamee" class="thcampn">
                                                                <span>Campaign Name</span></th>
                                                            <th id="urll" class="thurl"><span>URL</span></th>
                                                            <th id="maxbidd" class="thbid"><span>Max.Bid</span></th>
                                                            <th id="budgetleftt" class="thbudg"><span>Budget Left</span>
                                                            </th>
                                                            <th id="impp" class="thimp"><span>Imp.</span></th>
                                                            <th id="dailyspentt" class="thdaly"><span>Daily Spent</span>
                                                            </th>
                                                            <?php if ($stat != 'Active') { ?>
                                                                <th id="statuss" class="thstatus"><span>Status</span>
                                                                </th>  <?php } ?>
                                                        </tr>
                                                        </thead>
                                                        <tbody>

                                                        </tbody>
                                                    </table>
                                                    <!-- End table -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-wrapper -->


    <footer class="main-footer">
        <div class="container">
            Copyright protected &copy; 2010-<?= date("Y"); ?> <b>Yeesshh Ltd.</b> All rights reserved.
        </div><!-- /.container -->
    </footer>
</div>
<!-- ./wrapper -->
<style>
    th {
        padding: 0 5px 5px 5px !important;
    }

    .dataTables_filter label {
        display: flex;
        align-items: center;
    }

    input[type=checkbox], input[type=radio] {
        position: relative;
        top: 3px;
    }

    .container {
        max-width: 1430px;
        width: 100%;
    }

    #sndmenu a {
        display: inline-block !important;
    }

    ul#tabs-navs {
        width: 100%;
        float: right;
        text-align: right;
        margin-bottom: 10px;
        display: flex;
        justify-content: flex-end;
    }

    /*.nav-tabs>li{
        border-top: 3px solid transparent;
    }*/
    .nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
        border-top: 3px solid #3c8dbc;
        border-radius: 0;
    }

    .nav-tabs {
        margin: 0;
        border-bottom-color: #f4f4f4;
        border-top-right-radius: 3px;
        border-top-left-radius: 3px;
    }

    .mange-input-btn {
        display: flex;
        align-items: center;
    }

    .custom-content-button {
        /* margin-left: 15px; */
        width: 130px;
        position: absolute;
        top: 30px;
        z-index: 9;
        left: 228px;
    }

    .custom-content-button a.btn {
        height: 30px;
        line-height: 29px;
        padding-top: 0;
        padding-bottom: 0;
    }

    .mange-input-btn label {
        margin: 0;
    }

    .custom-content-main {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .custom-content-heading h1 {
        font-size: 24px;
        line-height: 30px;
        margin: 0;
    }

    .nav-tabs-custom > .tab-content::after, .nav-tabs-custom > .tab-content::before {
        display: block;
        clear: both;
        content: "";
    }

    table.dataTable tbody .sorting {
        position: relative;
    }

    table.dataTable tbody .sorting:after, table.dataTable tbody .sorting_asc:after, table.dataTable tbody .sorting_desc:after, table.dataTable tbody .sorting_asc_disabled:after, table.dataTable tbody .sorting_desc_disabled:after {
        position: absolute;
        bottom: 8px;
        right: 8px;
        display: block;
        font-family: 'Glyphicons Halflings';
        opacity: 0.5;
    }

    table.dataTable tbody .sorting:after {
        opacity: 0.2;
        content: "\e150";
    }

    .table-responsive #websites_wrapper table#websites tr td b, .table-responsive #websites_wrapper table#websites tr td a {
        word-break: break-word;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        line-height: 16px;
        max-height: 32px;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
    }

    table.dataTable thead > tr > th {
        padding-right: 6px !important;
    }

    #tab2 {
        display: none;
    }

    .custom-content-delete-button {
        position: absolute;
        top: 30px;
        left: 352px;
        z-index: 9;
    }

</style>

<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> -->
<script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
<script src='plugins/fastclick/fastclick.min.js'></script>
<script src="dist/js/app.min.js" type="text/javascript"></script>
<script src="librarii/select2.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.12/datatables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.12/js/dataTables.bootstrap.min.js"></script>
<script src="../fnon.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>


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

    var table = $('#websites').dataTable({
        "bPaginate": true,
        "sPaginationType": "full_numbers",
        "iDisplayLength": 30,
        "bLengthChange": false,


        "bSort": true,
        "bInfo": true,
        "bAutoWidth": false,
        "aaSorting": [[4, 'desc']],
        "aoColumnDefs": [{'bSortable': false, 'aTargets': [0, 1, 2, 3, 11]}],

        "deferRender": true,
        "processing": true,
        "serverSide": true,
        "ajax": "campaigns_ssp_test_2.php?stat=<?=$stat;?>&&advertiser=<?=$aid;?>&&sear=<?=$sear;?>",
    });

    $("select").select2();
    $('body').on('hidden.bs.modal', '.modal', function () {
        $(this).removeData('bs.modal');
    });

    //-----------------------------------------RETAINED SEARCH FUNCTIONALITY-------------------------------------

    //------SEND SEARCH DATA TO CAMPAIGNS.PHP -------------
    var enabledButton = document.getElementById("enabledBtn");
    var disabledButton = document.getElementById("disabledBtn");

    // Add click event listener to the enabled button
    enabledButton.addEventListener("click", function () {
        var searchVal = $('#websites_filter').find('input').val();
        if (searchVal != null) {
            enabledButton.setAttribute("href", "campaigns.php?stat=Active&searchQuery=" + searchVal);
        }


    });

    // Add click event listener to the disabled button
    disabledButton.addEventListener("click", function () {
        var searchVal = $('#websites_filter').find('input').val();
        if (searchVal != null) {
            disabledButton.setAttribute("href", "campaigns.php?stat=InActive&searchQuery=" + searchVal);
        }

    });
    //---------SEND DATA END -----------


    //------RETIREIVE THE GET DATA IF PRESENT AND  USE IT IN AN INPUT FIELD FOR DATATABLE

    var searchQuery = <?php echo json_encode($searchQuery); ?>;


    var dataTable = $('#websites').DataTable();

    if (searchQuery != 'empty') {
        dataTable.search(searchQuery).draw();
    }

    //---------------------------END----------------------------------------


    //----------------------------------------- END RETAINED SEARCH FUNCTIONALITY-------------------------------------


    $(function () {
        var thHeight = $("table#websites th:first").height();
        // $("table#websites th:first").css
        $("table#websites th").resizable({
            handles: "e",
            minHeight: thHeight,
            maxHeight: thHeight,
            minWidth: 100,
            resize: function (event, ui) {
                // var sizerID = "#" + $(event.target).attr("class");
                // var sizerID1 = "#" + $(event.target).attr("class");
                // $(sizerID).children("span").width(ui.size.width);
                const sizerID = "#" + $(event.target).attr("id");
                const {width} = ui.size;
                $(sizerID).children("span").width(width);
            }
        });
    });

</script>

<script>
    var vle;
    // $(window).on('scroll', function(){
    //     if($(window).scrollTop() > 190 ) {
    //         $("#sndmenu").addClass('is-fixed'); 
    //         // $("#sndmenu").width($("#sndmenu").parent().width());
    //     } else {
    //         $("#sndmenu").removeClass('is-fixed');
    //     }
    // });

    $(document).ajaxStop(function () {
        $(".deascuns").parent().hide();

        $(".b10").click(function (e) {

            // vle = $(this).attr('valid');
            vle = $(this).find("input[type=hidden]").val();

            $("#loader").html('<div align=center><img style="margin:50px;" src=images/loading2.gif></div>');
            e.preventDefault();


            var actionurl = "clone_campaign.php";
            $.ajax({
                url: actionurl,
                type: 'post',
                data: {
                    id: vle
                },
                success: function (data) {
                    $("#loader").html(data);
                    window.location.replace(data);

                },
                error: function () {
                    $("#loader").html('<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching your reports.</div>');
                }
            });

        });

    });

    $(document).ready(function () {

        $('body').on('change', '.active_pause', function () {

            var id = $(this).parent().find(".active_pause_campaign_id").val();

            if (($("#" + id + "").parents('tr').find('.status').text() == "Denied") || ($("#" + id + "").parents('tr').find('.status').text() == "Pending")) {
                $("#" + id + "").parents('tr').find('.active_pause').removeAttr("checked");
                return false;
            }

            var checked = $(this).is(':checked');
            $(this).removeAttr('checked');
            if (checked == true) {

                console.log('I am active');
                $.ajax({
                    url: "/_admz/campaigns_active.php?id=" + id,
                    type: "post",
                    dataType: "json",
                    success: function (data) {
                        console.log(data.msg);
                        if (data.msg == 'Campaign_stop') {
                            var ggg = $("#" + id + "").prop("checked", false);
                            Fnon.Hint.Danger(
                                '<b> Insufficient funds </b> Campaign cannot be activated', {
                                    position: 'center-top',
                                    animation: 'slide-left',
                                    spacing: '30px',
                                });
                            // Fnon.Hint.Danger('Insufficient funds ',{title:'Campaign cannot be activated',});
                        } else {
                            var ggg = $("#" + id + "").prop("checked", true);
                            $("#" + id + "").parents('tr').remove();
                            Fnon.Hint.Success(
                                '<b> Congratulations !</b> Campaign activate successfully', {
                                    position: 'center-top',
                                    animation: 'slide-left',
                                    spacing: '30px',
                                });
                            location.reload(); // Set the first parameter to null to reload all data
                            // Fnon.Hint.Success('status',{title:'Campaign activate successfully',});
                            // setTimeout(function() { window.location=window.location;},2000);
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        console.log(textStatus, errorThrown);
                    }
                });

            } else {

                console.log('I am pause');
                $.ajax({
                    url: "/_admz/campaigns_pause.php?id=" + id,
                    type: "post",
                    success: function (response) {
                        $("#" + id + "").parents('tr').remove();
                        Fnon.Hint.Danger(
                            '<b> Status !</b> Campaign deactivate successfully', {
                                position: 'center-top',
                                animation: 'slide-left',
                                spacing: '30px',
                            });
                        location.reload(); // Set the first parameter to null to reload all data
                        // Fnon.Hint.Danger('Status',{title:'Campaign deactivate successfully',});
                        // setTimeout(function() { window.location=window.location;},2000);
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        console.log(textStatus, errorThrown);
                    }
                });
            }

        });
    });

    $(document).ready(function () {

        $('body').on('change', '.approve_deny', function () {

            var id = $(this).parent().find(".campainname_id").val();
            var checked = $(this).is(':checked');
            // $(this).removeAttr('checked');
            if (checked == true) {

                console.log('I am Approve');

                $.ajax({
                    url: '/_admz/campaigns_approve.php?id=' + id,
                    type: 'POST',
                    dataType: 'JSON',
                    success: function (response) {
                        console.log(response);
                        if (response.msg == 'Campaign_not_appoved') {
                            Fnon.Hint.Danger(
                                '<b> Insufficient funds </b> Campaign cannot be approved', {
                                    position: 'center-top',
                                    animation: 'slide-left',
                                    spacing: '30px',
                                });
                            $("#approve_deny_" + id).prop("checked", false);
                            // Fnon.Hint.Danger('Insufficient funds ',{title:'Campaign cannot be approved',});
                            // setTimeout(function() { window.location=window.location;},2000);
                        } else {
                            $('.approve_deny').each(function () {
                                if ($(this).attr('id') == id) {
                                    console.log($(this).attr('id'));
                                    $(this).prop('checked', true);
                                }
                            });
                            // console.log($("#"+id+".active_pause"));

                            $("#" + id + "").parents('tr').find('.status').text('Paused');

                            $("#" + id + ".active_pause").prop('disabled', false);
                            // $("#"+id+"").closest('td').find(':checkbox').prop('disabled', false);
                            Fnon.Hint.Success(
                                '<b> Congratulations !</b> Campaign approved successfully', {
                                    position: 'center-top',
                                    animation: 'slide-left',
                                    spacing: '30px',
                                });
                            // Fnon.Hint.Success('status',{title:'Campaign approved successfully',});
                            // setTimeout(function() { window.location=window.location;},2000);
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        console.log(textStatus, errorThrown);
                    }
                });


            } else {

                console.log('I am deny');
                // location.href = '/_admz/campaigns_deny.php?id='+id;
                $.ajax({
                    url: '/_admz/campaigns_deny.php?id=' + id,
                    type: 'POST',
                    datatype: 'JSON',
                    success: function (response) {

                        console.log(response);

                        $("#" + id + "").parents('tr').find('.status').text('Denied');

                        $("#" + id + ".active_pause").prop('disabled', true);
                        Fnon.Hint.Danger(
                            '<b> Status !</b> Campaign refused successfully', {
                                position: 'center-top',
                                animation: 'slide-left',
                                spacing: '30px',
                            });
                        var url = window.location.href;
                        if (url == 'https://platform.yeesshh.com/_admz/campaigns.php?stat=Active') {
                            $("#" + id + "").parents('tr').remove();
                        }
                        // Fnon.Hint.Danger('Status',{title:'Campaign refused successfully',});
                        // setTimeout(function() { window.location=window.location;},2000);
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        console.log(textStatus, errorThrown);
                    }

                })
            }

        });

    });

    // $('.multidelete').change(function() {
    //select and delete multiple campaigns

    $(document).ready(function () {

        $('body').on('change', '.multidelete', function () {

            $(".multideleteall").attr('checked', false)

            var campain_id = [];
            var i = 0;
            $("#websites tbody").find(".multidelete").each(function () {

                if ($(this).prop('checked') == true) {

                    var id = $(this).val();
                    var arr = id.split('|||');
                    campain_id[i++] = arr[0];

                }
            });
            $('#b3').removeClass("disabled").prop("href", "action_campaign_array_delete.php?id=" + campain_id + "");

        });

        $(".multideleteall").click(function () {

            var campain_id = [];
            i = 0;

            if (this.checked) {

                $('.multidelete').each(function () {

                    this.checked = true;
                    $(this).attr('checked', true);
                    var id = $(this).val();
                    var arr = id.split('|||');
                    campain_id[i++] = arr[0];

                });

                $('#b3').removeClass("disabled").prop("href", "action_campaign_array_delete.php?id=" + campain_id + "");

            } else {

                $('.multidelete').each(function () {

                    this.checked = false;
                    $(this).attr('checked', false)

                });

                $('#b3').addClass("disabled").prop("href", "");

            }

        });
    });


</script>
<script type="text/javascript">

    setTimeout(statusChange, 1000);


    function statusChange() {
        var elements = document.getElementsByClassName("status_change");

        for (var i = 0; i < elements.length; i++) {
            elements[i].addEventListener("change", function () {

                var currentIndex = this.selectedIndex;
                var selectedValue = this.value;
                var selectedId = this.id;

                if (selectedValue == "Active" || selectedValue == "Paused") {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'Do you want to set the value to ' + selectedValue,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, Change to ' + selectedValue
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Activate the campaign
                            //alert(selectedId);


                            if (selectedValue == "Active") {

                                $.ajax({
                                    url: "/_admz/campaigns_active.php?id=" + selectedId,
                                    type: "post",
                                    dataType: "json",
                                    success: function (data) {
                                        console.log(data.msg);
                                        if (data.msg == 'Campaign_stop') {
                                            var ggg = $("#" + id + "").prop("checked", false);
                                            Fnon.Hint.Danger(
                                                '<b> Insufficient funds </b> Campaign cannot be activate', {
                                                    position: 'center-top',
                                                    animation: 'slide-left',
                                                    spacing: '30px',
                                                });
                                            // Fnon.Hint.Danger('Insufficient funds ',{title:'Campaign cannot be activate',});
                                        } else {

                                            Fnon.Hint.Success(
                                                '<b> Congratulations !</b> Campaign activate successfully', {
                                                    position: 'center-top',
                                                    animation: 'slide-left',
                                                    spacing: '30px',
                                                });

                                            // Fnon.Hint.Success('status',{title:'Campaign activate successfully',});
                                            // setTimeout(function() { window.location=window.location;},2000);
                                        }
                                    },
                                    error: function (jqXHR, textStatus, errorThrown) {
                                        console.log(textStatus, errorThrown);
                                    }
                                });

                                // alert(selectedId);
                            }
                            // Pause the campaign
                            else if (selectedValue == "Paused") {
                                var currentUrl = window.location.href;

                                var currentDirectory = currentUrl.substring(0, currentUrl.lastIndexOf('/'));
                                //console.log(currentDirectory);

                                // alert(currentDirectory);
                                $.ajax({
                                    url: currentDirectory + "/campaigns_pause.php?id=" + selectedId,
                                    type: "post",
                                    dataType: "json",
                                    success: function (data) {
                                        console.log(data.msg);
                                        if (data.msg == 'Campaign_stop') {
                                            var ggg = $("#" + id + "").prop("checked", false);
                                            Fnon.Hint.Danger(
                                                '<b> Insufficient funds </b> Campaign cannot be activate', {
                                                    position: 'center-top',
                                                    animation: 'slide-left',
                                                    spacing: '30px',
                                                });
                                            // Fnon.Hint.Danger('Insufficient funds ',{title:'Campaign cannot be activate',});
                                        } else {

                                            Fnon.Hint.Success(
                                                '<b> Congratulations !</b> Campaign Paused successfully', {

                                                    animation: 'slide-left',

                                                });
                                            location.reload(); // Set the first parameter to null to reload all data

                                            // Fnon.Hint.Success('status',{title:'Campaign activate successfully',});
                                            // setTimeout(function() { window.location=window.location;},2000);
                                        }
                                    },
                                    error: function (jqXHR, textStatus, errorThrown) {
                                        if (currentIndex = 1) {
                                            this.selectedIndex = 0;

                                        } else {
                                            this.selectedIndex = 1;
                                        }
                                        console.log(textStatus, errorThrown);
                                    }
                                });
                            }

                            // Perform AJAX request with ajaxUrl
                            // Example using fetch API

                        } else {//if we cancel the dialog box revert the selected option
                            // alert(currentIndex);
                            if (currentIndex = 1) {
                                this.selectedIndex = 0;

                            } else {
                                this.selectedIndex = 1;
                            }

                            //
                        }
                    });
                }
            });
        }
    }


    $('.newfilter_for_select').on('change', function () {
        window.location = $(this).val();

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
