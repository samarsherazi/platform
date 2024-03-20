<?php
require_once 'config.php';
require_once __DIR__ . '/app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';
$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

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
    $finaslurl = "/redirects_login.php?type=yeesshh&redirectUrl=" . $platrurl;
    header("Location: $finaslurl", true, 307); // 307 is temporary redirect
}
$isVIP = 0;
if ($q["myDSP"] && $q['couponCategory']) {
    $isVIP = 1;
}
$main_sub_categories = [
    ['id' => 3, 'title' => 'Coupon'],
    ['id' => 5, 'title' => 'A&P'],
    ['id' => 6, 'title' => 'Intext'],
    ['id' => 8, 'title' => 'BNPL'],
];
//if($p["id"]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
?><!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Campaigns - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet"
          type="text/css"/>
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css"/>
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css"/>
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css"/>
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.css" rel="stylesheet"/>
    <link href="css/select2.css" rel="stylesheet"/>
    <link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css"/>
    <link href="css/front-style.css" rel="stylesheet"/>
    <link rel="stylesheet" href="fnon.min.css">
    <link href="wizard-v2/css/custom.css" rel="stylesheet"/>
    <link href="css/custom-table.css" rel="stylesheet"/>
    <link href="css/account_advertiser_campaigns.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
        .is-fixed {
            position: fixed;
            margin-top: -191px;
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
        input:focus,
        select:focus {
            outline: none;
        }
        /*---- 03-11-2022*/
        .container {
            width: 100%;
        }
        input:focus,
        select:focus {
            outline: none;
        }
        .navbar-nav > li > a {
            font-family: 'Open Sans';
            font-size: 13px;
            font-weight: 600;
        }
        .box {
            background: transparent;
            box-shadow: 0 0px 0px transparent;
        }
        #websites_filter label input.form-control.input-sm {
            height: 34px;
        }
        .Campaigns-heading {
            border-bottom: 1px solid #e7eaec;
            border-top: 1px solid #e7eaec;
            background: #fff;
            padding: 20px 25px;
        }
        .Campaigns-heading > h1 {
            margin: 0;
            font-size: 24px;
        }
        section.content,
        section.content .box-body {
            padding: 0;
        }
        /*---- -----*/
        div:not(#websites_wrapper) table#websites {
            margin-top: 68px;
            border: 1px solid #ddd;
        }
        div:not(#websites_wrapper) table#websites tr th:nth-child(7), div:not(#websites_wrapper) table#websites tr td:nth-child(7) {
            width: 170px;
            max-width: 170px;
        }
        div#websites_wrapper table#websites tr th:nth-child(7), div#websites_wrapper table#websites tr td:nth-child(7) {
            width: initial;
            max-width: initial;
        }
        div:not(#websites_wrapper) table#websites tr td:nth-child(7) a {
            word-break: break-word;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            line-height: 18px;
            max-height: 32px;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
        }
        table .even {
            background: #f5f5f5;
        }
        .top_deletete_button_for_array {
            background: #f098a2 !important;
            color: #fff !important;
        }
        .odd b {
            font-weight: 400 !important;
        }
        .even b {
            font-weight: 400 !important;
        }
        .box-danger a.top_deletete_button_for_array:hover {
            color: #fff !important;
        }
        .box-danger a.top_deletete_button_for_array {
            border: none;
            line-height: 23px;
        }
        .view_columns_button {
            padding: 0px;
            list-style: none;
        }
        .column_button .btn {
            background: none;
            border: 1px solid #ddd;
            padding: 4px 10px;
        }
        /*.btn:focus {
            outline: none;
            background-color: transparent!important;
            border-color: #ddd!important;
        }*/
        .btn:focus-visible {
            border: none;
            outline: none;
        }
        .content-header > h1 {
            margin: 0;
            font-size: 24px;
        }
        .columnbutton_checkbox .modal-dialog {
            max-width: 350px;
            width: 100%;
            margin: 0 auto;
            top: 50%;
            transform: translateY(-50%) !important;
        }
        td.url a:hover + span {
            bottom: 34px;
        }
        div#websites_filter {
            position: absolute;
            top: 6px;
            left: 0px;
            z-index: 9;
        }
        /*#websites thead tr th:nth-child(2) {
            width: 140px;
        }
        #websites thead tr th:nth-child(4) {
            width: 100px;
        }*/
        .box-body .table-responsive {
            position: relative;
            padding-top: 0;
            margin-top: 20px;
        }
        #websites_filter label {
            font-size: 0;
            font-weight: 600;
        }
        #websites_filter label input.form-control.input-sm {
            width: 100%;
            display: block;
            margin: 4px 0 0;
            border: 1px solid #e7eaec;
            font-size: 14px;
            font-weight: 400;
            width: 187px;
        }
        #sndmenu .campaign_button {
            order: -1;
            margin-left: 0;
            margin-right: 10px;
            position: relative;
            top: 3px;
        }
        .record_text,
        .enable_disable_select, .enable_disable_select_option,
        .column_button .btn {
            height: 34px;
        }
        td.checkbox_list_wrapper {
            text-align: center;
        }
        table.dataTable thead > tr > th:first-child {
            padding: 8px;
        }
        table.dataTable thead > tr > th {
            padding-right: 8px;
        }
        table.table-bordered.dataTable {
            border: 1px solid #ddd;
        }
        .dataTables_length {
            visibility: hidden;
        }
        .table-bordered > tbody > tr > td {
            border-color: #ddd !important;
            text-align: center !important;
        }
        #websites thead tr th {
            border-right: 1px solid #ddd;
            text-align: center;
            padding-right: 36px;
        }
        #websites thead tr th:nth-child(2) {
            width: 140px;
        }
        #websites thead tr th:first-child {
            padding-right: 8px;
        }
        .box-body .table-responsive {
            /*overflow-x: auto;*/
            max-width: 100%;
            width: 100%;
            /* overflow: hidden; */
        }
        table.dataTable thead .sorting:after, table.dataTable thead .sorting_asc:after, table.dataTable thead .sorting_desc:after {
            top: 10px;
        }
        .table-responsive #websites_wrapper table#websites,
        .table-responsive #websites_wrapper table#websites thead,
        .table-responsive #websites_wrapper table#websites tbody,
        .table-responsive #websites_wrapper table#websites tr {
            max-width: 100% !important;
            width: 100%;
        }
        .table-responsive #websites_wrapper table#websites tr td .actiontblbtns a {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        td.checkbox_list_wrapper {
            text-align: left;
        }
        /*-------------*/
        #websites_wrapper .switch {
            height: 26px;
        }
        /*New Css*/
        .custom-header a.navbar-brand {
            padding-left: 10px !important;
        }
        .tblinputfld input {
            width: 100%;
            border: 0px solid #e7eaec;
            height: 30px;
            min-width: 180px;
            background-color: transparent;
        }
        .camptitle {
            word-break: break-word;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            line-height: 16px;
            max-height: 32px;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
        }
        td.url div.camptitle + span {
            opacity: 1;
            visibility: visible;
            bottom: 26px;
        }
        td.campaign.tblinputfld.cmncamptitle {
            position: relative;
            overflow: initial !important;
        }
        td.campaign.tblinputfld.cmncamptitle span {
            background: #000;
            display: inline-block;
            position: absolute;
            left: 0;
            right: 0;
            width: max-content;
            word-break: break-all;
            margin: auto;
            color: #fff;
            padding: 4px 8px;
            font-size: 12px;
            line-height: 16px;
            border-radius: 4px;
            visibility: hidden;
            opacity: 0;
            transition: all ease 0.4s;
            max-width: 340px;
            bottom: 46px;
            z-index: 9;;
        }
        td.campaign.tblinputfld.cmncamptitle .camptitle:hover + span {
            bottom: 40px;
            opacity: 1;
            visibility: visible;
        }
        /* #websites tr:first-child td.cmncamptitle span,
        #websites tr:first-child td.cmncampurl span{            
            top: 46px;
            bottom: auto;
            display: inline-block;
            transition: all ease 0.4s;
            z-index: 9;
        }
        #websites tr:first-child td.cmncamptitle div:hover + span,
        #websites tr:first-child td.cmncampurl a:hover + span{
            bottom: auto;
            top: 40px;
            z-index: 9;
        } */
        .tabletopbtns {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 9;
            width: 100%;
        }
        div#sndmenu {
            width: 100% !important;
            display: flex;
            flex-wrap: wrap;
            padding: 10px 0 10px 197px;
            position: relative;
        }
        div#sndmenu::before {
            width: 100%;
            display: block;
            margin: 4px 0 0;
            border: 1px solid #e7eaec;
            font-size: 14px;
            font-weight: 400;
            height: 34px;
            max-width: 187px;
            content: "Search";
            position: absolute;
            left: 0;
            top: 6px;
            background: #fff;
            text-align: left;
            padding: 6px 15px;
            color: #bbb;
        }
        #websites_wrapper .row:nth-child(2) > .col-sm-12 {
            padding-top: 60px;
            overflow: hidden;
        }
        td.url span {
            z-index: 9;
        }
        /* .acccount_adviser_dashboard #websites_wrapper,
        #websites_wrapper .row:nth-child(2) > .col-sm-12 table#websites  {
            overflow: hidden !important;
        } */
        .acccount_adviser_dashboard #websites_wrapper {
            overflow: hidden !important;
        }
        #websites_wrapper > .row:nth-child(2) {
            margin: 0;
        }
        #websites_wrapper > .row:nth-child(2) > div {
            padding: 0;
        }
        .column_button .btn:focus {
            background: #fff !important;
            border-color: #ddd !important;
        }
        div:not(#websites_wrapper) table#websites tr th:nth-child(6), div:not(#websites_wrapper) table#websites tr td:nth-child(6),
        div:not(#websites_wrapper) table#websites tr th:nth-child(5), div:not(#websites_wrapper) table#websites tr td:nth-child(5) {
            width: 170px;
            max-width: 170px;
            overflow: hidden;
        }
        body div#websites_wrapper table#websites tr th:nth-child(6), body div#websites_wrapper table#websites tr td:nth-child(6),
        body div#websites_wrapper table#websites tr th:nth-child(5), body div#websites_wrapper table#websites tr td:nth-child(5) {
            width: initial;
            max-width: initial;
            overflow: inherit;
        }
        div:not(#websites_wrapper) table#websites tr td:nth-child(6) a {
            word-break: break-word;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            line-height: 18px;
            max-height: 32px;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
        }
        .box {
            margin-bottom: 0 !important;
        }
        .tree__toggleIcon {
            cursor: pointer;
        }
        .tree__toggleIcon > span::before {
            content: "\f068";
            font-family: 'FontAwesome';
        }
        li.remove .tree__toggleIcon > span::before {
            content: "\f067";
        }
        .view_columns_button li.remove + li {
            display: none;
        }
        /*13 Dec*/
        .customalertpop {
            max-width: 400px;
            position: absolute;
            font-size: 12px;
            z-index: 999;
            margin: auto;
            width: 100%;
            left: 0;
            right: 0;
            top: -10px;
        }
        .customalertpop .alert h4, .customalertpop .alert p {
            display: inline;
        }
        .customalertpop .alert h4 {
            font-size: 14px;
            font-weight: 700;
        }
        .customalertpop .alert button.close {
            color: #fff;
            opacity: 1;
            top: -12px;
            right: -27px;
        }
        .customalertpop p b {
            white-space: nowrap;
        }
        @media (max-width: 1199px) {
            .custom-header .nav > li > a {
                padding-left: 10px;
                padding-right: 10px;
            }
        }
        @media (max-width: 1170px) {
            header.main-header .container {
                max-width: 100%;
                width: 100%;
            }
            .rgtsidecontent .container {
                padding: 0 30px;
            }
        }
        @media (max-width: 1024px) {
            body a.yesshbdash {
                padding: 15px 18px !important;
            }
            .skin-red-light .main-header .navbar .nav > li > a {
                padding: 15px 7px;
            }
            .enable_disable_select, .enable_disable_select_option {
                margin-right: 8px;
            }
        }
        @media (max-width: 991px) {
            nav.navbar.navbar-static-top .container {
                padding-left: 30px;
                padding-right: 30px;
            }
            .fixed .content-wrapper {
                padding-top: 50px;
            }
        }
        @media (max-width: 960px) {
            .navbar-custom-menu > .navbar-nav > li:first-child {
                display: none;
            }
        }
        @media (max-width: 767px) {
            div#sndmenu > div > select {
                width: 100%;
                margin: 0;
            }
            .record_text {
                height: auto;
            }
            .skin-red-light .main-header .navbar .dropdown-menu li a:hover {
                background: transparent !important;
            }
            .main-header .navbar-toggle {
                float: left;
            }
            .custom-header ul.nav.navbar-nav li {
                display: block;
                float: left;
                width: 100%;
            }
            .main-header #navbar-collapse {
                padding: 0 15px;
            }
            body.skin-red-light .main-header .navbar .nav > li > a {
                padding: 15px 9px;
                float: left;
                width: 100%;
            }
            body.skin-red-light .main-header .navbar .nav > li.dropdown.user.user-menu a.dropdown-toggle {
                padding: 15px 0;
            }
            div#websites_wrapper {
                border: none;
                padding: 0px;
            }
            .navbar-custom-menu ul.nav.navbar-nav li:first-child {
                display: none;
            }
            .customalertpop p b {
                white-space: inherit;
            }
        }
        @media (max-width: 640px) {
            .content {
                padding-left: 0;
                padding-right: 0;
            }
            .content-header {
                padding-left: 0;
                padding-right: 0;
            }
            .content-header a.pull-right {
                float: none !important;
                margin: 10px 0 0;
            }
            .content-header small {
                display: block !important;
            }
        }
        @media (max-width: 320px) {
            div#sndmenu button, div#sndmenu > div, div#sndmenu a, div#sndmenu select {
                font-size: 12px !important;
                display: flex;
                align-items: center;
                justify-content: center;
                height: 30px;
            }
            #sndmenu .campaign_button a {
                font-size: 12px;
                height: 30px;
            }
        }
        .record_text {
            border: 1px solid #e7eaec;
            padding: 4px 10px;
            margin-right: 10px;
        }
        .campaign_button {
            margin-left: 20px;
            margin-top: -3px;
        }
        .enable_disable_select, .enable_disable_select_option {
            border: 1px solid #e7eaec;
            padding: 4px 10px;
            margin-right: 10px;
        }
        ul.nav li {
            display: inline-block;
        }
        ul.nav {
            display: inline-block;
            margin: 0px;
            padding: 0px;
            float: right;
        }
        .columnbutton_checkbox .modal-body {
            padding: 20px 30px;
            overflow-y: auto;
            max-height: 70vh;
        }
        ul.view_columns_button ul {
            list-style: none;
        }
        .view_columns_button li ul li input[type="checkbox"] {
            margin-right: 10px;
        }
        input.view_columns_button_all {
            margin-right: 5px;
        }
        .acccount_adviser_dashboard tbody tr:nth-child(odd) {
            background: #fff;
        }
        .customloader {
            display: none;
            text-align: center;
            margin-top: 5%;
        }
        /* .acccount_adviser_dashboard .container section.content {
            padding: 15px 0 10px;
        } */
        .acccount_adviser_dashboard .container section.content .box.box-danger {
            border: none;
        }
        div#websites_wrapper .col-sm-6 {
            position: static;
        }
        .rgtsidecontent .container {
            padding: 0 25px;
        }
        th {
            white-space: nowrap;
        }
        .view_columns_button ul.view_columns_button_inner_div {
            padding-left: 0;
            margin-left: 36px;
        }
        .modal-body > .view_columns_button > li:first-child {
            padding-left: 20px;
            position: relative;
        }
        .modal-body > .view_columns_button > li .tree__toggleIcon {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
        }
        .modal-body > .view_columns_button > li.close:first-child::before {
            content: "\f067";
        }
        @media (max-width: 992px) {
            .navbar-collapse.pull-left + .navbar-custom-menu {
                position: static;
            }
            #sndmenu > div {
                flex: 0 0 auto;
                text-align: left;
            }
        }
        @media (max-width: 1010px) {
            .acccount_adviser_dashboard .content .table-responsive {
                padding-top: 78px;
            }
            #sndmenu {
                flex-wrap: wrap;
                padding: 10px 0 !important;
                float: left;
            }
            div#websites_filter {
                width: 100%;
                top: 0px;
            }
            #websites_filter label {
                width: 100%;
            }
            div#sndmenu > div,
            div#sndmenu > a {
                width: calc(33.33% - 6px);
                margin-bottom: 10px !important;
            }
            .campaign_button a.pull-right.btn.btn-danger {
                width: 100%;
            }
            div#sndmenu > div > select {
                width: 100%;
            }
            div#sndmenu > div > button.btn.btn-white {
                width: 100%;
            }
            .box-danger a.top_deletete_button_for_array {
                width: 50%;
                margin: 0 !important;
            }
            div#sndmenu {
                justify-content: space-between;
                margin: 40px 0 0;
            }
            .record_text {
                margin-right: 0;
            }
            #sndmenu .campaign_button {
                margin-right: 0;
            }
            #websites_filter label input.form-control.input-sm {
                max-width: 100%;
                width: 100%;
            }
            div#sndmenu::before {
                max-width: 100%;
                top: -40px;
                padding: 7px 10px;
            }
        }
        @media (max-width: 991px) {
            .acccount_adviser_dashboard #sndmenu {
                width: 100% !important;
                overflow: initial;
            }
            .acccount_adviser_dashboard .table-responsive > div {
                height: auto !important;
            }
        }
        @media (max-width: 940px) {
            body a.yesshbdash {
                padding: 15px 8px !important;
            }
            div#sndmenu {
                overflow: inherit;
                padding-bottom: 0 !important;
                margin-bottom: 0 !important;
            }
        }
        @media (max-width: 768px) {
            .dataTables_wrapper .row:first-child {
                display: block !important;
            }
        }
        @media (max-width: 767px) {
            .box-body .table-responsive {
                border: none !important;
            }
            .navbar-custom-menu ul.nav.navbar-nav li:first-child {
                display: none;
            }
            nav.navbar.navbar-static-top .container {
                padding: 0 10px;
            }
            .acccount_adviser_dashboard .container {
                padding: 0 10px;
            }
            body:not(.noleftbar) .rgtsidecontent .container {
                padding: 0 10px;
            }
            body:not(.noleftbar) .rgtsidecontent {
                padding: 0;
            }
            .main-header .navbar-brand {
                display: flex;
                align-items: center;
            }
            .navbar-brand img {
                max-width: 180px;
                height: auto !important;
            }
            .main-header .container .navbar-custom-menu {
                right: 0px;
            }
            .main-header .container .navbar-custom-menu a.dropdown-toggle {
                padding-right: 0;
            }
            .navbar-collapse.pull-left + .navbar-custom-menu {
                position: absolute;
            }
            .custom-header div#navbar-collapse {
                width: 100%;
            }
            .custom-header div#navbar-collapse ul {
                float: left;
            }
            .custom-header a.navbar-brand {
                padding-left: 0px !important;
                padding-right: 0 !important;
            }
            .Campaigns-heading {
                padding-left: 10px;
                padding-right: 10px;
            }
        }
        @media (max-width: 575px) {
            div#sndmenu > div,
            div#sndmenu > a {
                width: calc(50% - 5px);
                margin-bottom: 10px !important;
            }
            .acccount_adviser_dashboard .content .table-responsive {
                padding-top: 111px;
            }
        }
        @media (max-width: 310px) {
            div#sndmenu button, div#sndmenu > div, div#sndmenu a, div#sndmenu select {
                font-size: 10px !important;
                display: flex;
                align-items: center;
                justify-content: center;
                height: 30px;
            }
            #sndmenu .campaign_button a {
                font-size: 10px;
                height: 30px;
            }
        }
        .toast {
            position: absolute;
            z-index: 99999;
            display: inline-block;
            padding: 20px;
            background: #4bb9e6;
            right: 15%;
            color: #fff;
            width: 18%;
            top: 7%;
            font-size: 15px;
            -webkit-animation: cssAnimation 5s forwards;
            animation: cssAnimation 5s forwards;
            font-weight: bold;
            text-align: center;
        }
        @keyframes cssAnimation {
            0% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                opacity: 0;
            }
        }
        @-webkit-keyframes cssAnimation {
            0% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                opacity: 0;
            }
        }
        #websites_wrapper {
            /*overflow-x: auto;*/
            max-width: 100%;
            width: 100%;
        }
        /* table resizeable css */
        .table-responsive #websites_wrapper table#websites tbody tr td:nth-child(6) .camptitle {
            word-break: break-word;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            line-height: 18px;
            max-height: 32px;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
        }
        .table-holder {
            overflow-x: scroll;
            overflow: auto;
        }
        .table thead span {
            display: block;
        }
    </style>
</head>
<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
<body class="skin-red-light layout-top-nav fixed  acccount_adviser_dashboard cmncompaignpage noleftbar account_advertiser_campaigns_latest">
<img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
<!-- <div class="rgtsidecontent"> -->
<div class="wrapper">
    <?php require_once 'account_menu_19042022.php';
    $msg = (int)$_GET['msg'];
    ?>
    <!-- Full Width Column -->
    <div class="content-wrapper">
        <div class="rgtsidecontent">
            <?php if ($isVIP) { ?>
                <div id="campaigns-types-tabs">
                    <button class="active" data-id="">All</button>
                    <?php foreach ($main_sub_categories as $sub_category) { ?>
                        <button data-id="<?php echo $sub_category['id']; ?>"><?php echo $sub_category['title']; ?></button>
                    <?php } ?>
                    <input type="hidden" name="traffic_type" value=""/>
                </div>
            <?php } ?>
            <div class="Campaigns-heading">
                <h1>Campaigns</h1>
                <input type="text" id="userbal" value="<?php echo $q["money"]; ?>" hidden>
            </div>
            <div class="container">
                <!-- Content Header (Page header) -->
                <!-- Main content -->
                <section class="content">
                    <div class="row">
                        <?php
                        $ds = $_GET['as'];
                        if ($ds) {
                            ?>
                            <div class="toast" data-autohide="false">
                                <div class="toast-body">
                                    Campaign Successfuly Created
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                        <div class="col-md-12">
                            <div class="box box-danger">
                                <!-- <div class="box-header with-border"> -->
                                <!-- <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Status and specifications</h3> -->
                                <!-- </div> -->
                                <div class="box-body">
                                    <?php
                                    $succ = $_GET['msg'];
                                    if ($succ) {
                                        echo '<div class="alert alert-success alert-dismissable" ><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                                        <p>You have successfully modified your campaign </p>
                                        </div>';
                                    }
                                    ?>
                                    <div class="table-responsive">
                                        <?php
                                        session_start();
                                        if ($_SESSION['message']) {
                                            ?>
                                            <div class="alert alert-warning alert-dismissable">
                                                <button type="button" class="close" data-dismiss="alert"
                                                        aria-hidden="true">&times;
                                                </button>
                                                <h4><i class="fa fa-warning"></i> Warning!</h4>
                                                <p><?php echo $_SESSION['message']; ?></p>
                                            </div>
                                            <?php
                                        }
                                        unset($_SESSION['message']);
                                        ?>
                                        <div class="tabletopbtns">
                                            <div id=sndmenu align=center>
                                                <div class="pull-left record_text text-left">
                                                    Selected: <span class="total_number_row_selected ">0</span> records
                                                </div>
                                                <div class="pull-left">
                                                    <select id="campaignlist" class="pull-left enable_disable_select">
                                                        <option>All Campaigns</option>
                                                        <option class="select_active_url">Active</option>
                                                        <option class="select_pause_url">Not Active</option>
                                                    </select>
                                                </div>
                                                <!-- <a class="btn btn-sm btn-default pull-left disabled  top_deletete_button_for_array" style="margin-right:8px; background: #f098a2 !important;" onclick="deletefunction();" href=""><i style="color:#fff;" class="fa fa-times fa-fw"></i> Delete</a> -->
                                                <a class="btn btn-sm btn-default pull-left disabled  top_deletete_button_for_array"
                                                   style="margin-right:8px; background: #f098a2 !important;" href=""
                                                   id="delfunct"><i style="color:#fff;" class="fa fa-times fa-fw"></i>
                                                    Delete</a>
                                                <div class="disabled pull-left">
                                                    <select id="ends" class="pull-left enable_disable_select_option"
                                                            disabled>
                                                        <option selected>Set Status</option>
                                                        <option>Active</option>
                                                        <option>Paused</option>
                                                    </select>
                                                </div>
                                                <div class="pull-left">
                                                    <h5 id="selected_id_val" style="display:none;"></h5>
                                                </div>
                                                <!--  <a id="b6" class="btn btn-sm btn-default pull-right disabled" style="margin-right:3px;" href=""><i class="fa fa-pause fa-fw"></i> Pause</a>
                                                  <a id="b5" class="btn btn-sm btn-default pull-right disabled" style="margin-right:3px;" href=""><i class="fa fa-play fa-fw"></i> Activate</a>
                        
                                                -->
                                                <div class="column_button">
                                                    <button type="button" class="btn btn-white" data-toggle="modal"
                                                            data-target="#exampleModal"><i class="fa fa-th-list"></i>
                                                        Columns
                                                    </button>
                                                </div>
                                                <div class="campaign_button">
                                                    <!-- <a href="/wizard.php" class="pull-right btn btn-danger"><i class="fa fa-plus fa-fw"></i> New Campaign</a> -->
                                                    <a href="https://platform.yeesshh.com/wizard.php"
                                                       class="pull-right btn btn-danger"> New Campaign</a>
                                                    <!-- <a href="#" class="pull-right btn btn-danger" id="ncamp"> New Campaign</a> -->
                                                </div>
                                                <div class="campaigns-tools">
                                                    <button id="export-to-csv" class="pull-right btn btn-danger">Export to CSV</button>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        if ($msg == 2) {
                                            ?>
                                            <script>
                                                alert('Sorry, you do not have enough funds to activate your campaign');
                                            </script>
                                            <?php
                                        }
                                        ?>
                                        <!-- Modal -->
                                        <div class="modal fade columnbutton_checkbox" id="exampleModal" tabindex="-1"
                                             data-backdrop="false" role="dialog" aria-labelledby="exampleModalLabel"
                                             aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="close"><span
                                                                    aria-hidden="true">×</span><span class="sr-only">Close</span>
                                                        </button>
                                                        <h5 class="modal-title" id="exampleModalLabel">View columns</h5>
                                                    </div>
                                                    <div class="modal-body">
                                                        <ul class="view_columns_button">
                                                            <li>
                                                                <div class="tree__toggleIcon TreeEditor-BtnToggleNode">
                                                                    <span class="TreeEditor-BtnToggleNodeIcon"></span>
                                                                </div>
                                                                <input type="checkbox" name="view_columns_button1"
                                                                       class="view_columns_button_all" checked> All
                                                            </li>
                                                            <li>
                                                                <ul class="view_columns_button_inner_div">
                                                                    <li>
                                                                        <input type="checkbox"
                                                                               name="view_columns_button1" disabled
                                                                               checked></input>Action
                                                                    </li>
                                                                    <li>
                                                                        <input type="checkbox"
                                                                               name="view_columns_button1" disabled
                                                                               checked></input>ID
                                                                    </li>
                                                                    <li>
                                                                        <input type="checkbox"
                                                                               name="view_columns_button1" disabled
                                                                               checked></input>Status
                                                                    </li>
                                                                    <li>
                                                                        <input type="checkbox" value="campaign"
                                                                               name="view_columns_button1"
                                                                               class="view_columns_button_inner_div_checkbox"
                                                                               checked></input>Campaign
                                                                    </li>
                                                                    <li>
                                                                        <input type="checkbox" value="url"
                                                                               name="view_columns_button1"
                                                                               class="view_columns_button_inner_div_checkbox"
                                                                               checked></input>URL
                                                                    </li>
                                                                    <li>
                                                                        <input type="checkbox" value="bid"
                                                                               name="view_columns_button1"
                                                                               class="view_columns_button_inner_div_checkbox"
                                                                               checked></input>Bid
                                                                    </li>
                                                                    <!--  <li>
                                                                         <input type="checkbox" value="budget" name="view_columns_button1" class="view_columns_button_inner_div_checkbox" checked></input>Budget 
                                                                     </li> -->
                                                                    <li>
                                                                        <input type="checkbox" value="viewtoday"
                                                                               name="view_columns_button1"
                                                                               class="view_columns_button_inner_div_checkbox"
                                                                               checked></input>View Today
                                                                    </li>
                                                                    <li>
                                                                        <input type="checkbox" value="totalspent"
                                                                               name="view_columns_button1"
                                                                               class="view_columns_button_inner_div_checkbox"
                                                                               checked></input>Total Spent
                                                                    </li>
                                                                </ul>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close
                                                        </button>
                                                        <button type="button"
                                                                class="btn btn-primary view_button_onclick"
                                                                data-dismiss="modal">Save changes
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="customloader"><img
                                                    src="https://platform.yeesshh.com/images/loading2.gif"></div>
                                        <table id="websites" class="table table-bordered">
                                            <thead>
                                            <tr>
                                                <th><input type="checkbox" id="checkall_box"></th>
                                                <th style="min-width: 100px;"><span>Actions</span></th>
                                                <th id="idd"><span>#ID</span></th>
                                                <!-- <th id="Enabledd"><span>Enabled</span></th> -->
                                                <th id="Statuss"><span>Status</span></th>
                                                <th id="CampaignNamee" class="campaign"><span>Campaign Name</span></th>
                                                <th id="urll" class="url"><span>URL</span></th>
                                                <th id="Bidd" class="bid"><span>Bid</span></th>
                                                <!-- <th id="Budgett" class="budget"><span>Budget</span></th> -->
                                                <th id="ViewsTodayy" class="viewtoday"><span>Views&nbsp;Today</span>
                                                </th>
                                                <th id="TotalSpentt" class="totalspent"><span>Total&nbsp;Spent</span>
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            //$a = mysql_query("SELECT * FROM `campaigns` WHERE `username`='$user' AND `status` != 'Pending' AND `status` != 'Denied' ORDER BY `id` DESC");
                                            $a = mysql_query("SELECT * FROM `campaigns` WHERE `username`='$user' AND `status` != 'Denied' ORDER BY `id` DESC");
                                            while ($row = mysql_fetch_array($a) && false) {
                                                if ($row["status"] == 'Pending') {
                                                    $status = '<span class="badge">Pending</span>';
                                                }
                                                if ($row["status"] == 'Out of funds' && $row["daily_limit_cross"] == '0') {
                                                    $status = '<span class="badge">Out of funds</span>';
                                                }
                                                if ($row["status"] == 'Out of funds' && $row["daily_limit_cross"] == '1') {
                                                    $status = '<span class="badge bg-yellow">Daily Limit Reached</span>';
                                                }
                                                if ($row["status"] == 'Out of funds' && $row["advertiser_limit_cross"] == '1') {
                                                    $status = '<span class="badge bg-yellow">Advertiser Limit Reached</span>';
                                                }
                                                if ($row["status"] == 'Active') {
                                                    $status = '<span class="badge bg-green">Active</span>';
                                                }
                                                if ($row["status"] == 'Paused') {
                                                    $status = '<span class="badge bg-orange">Paused</span>';
                                                }
                                                if ($row["status"] == 'Denied') {
                                                    $status = '<span class="badge bg-red">Denied</span>';
                                                }
                                                $actions = '';
                                                if ($row["status"] == 'Active') {
                                                    $actions = '1';
                                                }
                                                if ($row["status"] == 'Paused') {
                                                    $actions = '2';
                                                }
                                                if ($row["status"] == 'Pending') {
                                                    $actions = '3';
                                                }
                                                if ($row["status"] == 'Denied') {
                                                    $actions = '4';
                                                }
                                                //             $query = "SELECT * FROM `campaigns` p1 WHERE 
                                                //             (`status`='Active' OR `status`='Paused') AND 
                                                //             `budget`>(`cpm`/1000) AND 
                                                //             (`country` LIKE '%".$row["country"]."%' OR `country`='all') AND 
                                                //             (`category` LIKE '%".$row["category"]."%' OR `category`='0') AND 
                                                //             (`browser` LIKE '%".$row["browser"]."%' OR `browser`='0') AND 
                                                //             (`os` LIKE '%".$row["os"]."%' OR `os`='0') AND 
                                                //             (`origin` LIKE '%".$row["origin"]."%' OR `origin`='0') AND 
                                                //             `cpm`>='".$row["cpm"]."' AND `id`!='".$row["id"]."' AND `allowed`='' 
                                                //             ";
                                                // $position = mysql_num_rows(mysql_query($query));
                                                // $position=$position+1;
                                                $checked = "";
                                                // check box if user has selected this city
                                                if ($actions == 1) {
                                                    $checked = 'checked="checked" ';
                                                }
                                                $budget = number_format($row["budget"], 2);
                                                $campignBudgetCheck = number_format($row["campaign_budget"], 2);
                                                if (($budget == 0) && ($campignBudgetCheck == '0')) {
                                                    $budgetval = "No limit";
                                                } else {
                                                    $budgetval = '$' . $budget;
                                                }
                                                if ($row["id"] > 0) {
                                                    echo '<tr id ="idrow_' . $row["id"] . '">
                <td class="checkbox_list_wrapper"><input type="checkbox" id="dmn" name="dmn" class="dm_checkbox_as"  value="' . $row["id"] . '|||' . $actions . '"></td>
                <td style="    text-align: center;" id="cmpid_' . $row["id"] . '">
                    <div class="actiontblbtns">
                        <a class="btn btn-sm btn-default js-btn-tooltip editbtn" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Edit" href="account_advertiser_edit_campaign.php?id=' . $row["id"] . '"><i class="fa fa-pencil fa-fw"></i></a>
                        <a  class="btn btn-sm btn-default b10 js-btn-tooltip copybtn" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Clone" cidattr=' . $row["id"] . ' href=""><i class="fa fa-copy fa-fw"></i></a>
                        <a  class="btn btn-sm btn-default viewbtn" href="account_advertiser_reports.php?&cid=' . $row["id"] . '&auto=ok"><i class="fa fa-bar-chart" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Stats" width="18px"></i></a> 
                        <a class="btn btn-sm btn-default js-btn-tooltip deletebtn delwithicon" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" id="' . $row["id"] . '" title="Delete"  href="action_campaign_delete.php?id=' . $row["id"] . '"><i style="color:#f14444;" class="fa fa-times fa-fw"></i></a>
                        ';
                                                    echo '    
                    </div>
                </td>
                <td class="campainname_id">' . $row["id"] . '</td>
                
              
                <td class="statuss" id = "' . $row["id"] . '">';
                                                    if ($row["status"] == "Active") {
                                                        echo '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select status_change"><option  disabled selected  value="Active" >Active</option>';
                                                        echo '<option value="Paused">Paused</option></select>';
                                                    } else if ($row["status"] == "Pending") {
                                                        echo '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select">
                                                        <option disabled>Active</option>
                                                        <option disabled>Paused</option>';
                                                        echo '<option disabled selected>Pending</option></select>';
                                                    } elseif ($row["status"] == "Paused" && $row["previous_status"] != "Out of funds" && $row["previous_status"] != "Denied") {
                                                        echo '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select status_change"><option value="Active">Active</option>';
                                                        echo '<option  disabled selected >Paused</option></select>';
                                                    } elseif ($row["status"] == "Out of funds" || $row["status"] == "Daily Budget Cap Reached" || $row["status"] == "Daily Impression Cap Reached" || $row["status"] == "Advertiser Budget Reached") {
                                                        echo '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select status_change"><option disabled selected  >' . $row["status"] . '</option>';
                                                        echo '<option value="Paused" >Paused</option></select>';
                                                    } else {
                                                        echo '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select">
                    <option disabled>Active</option>';
                                                        echo '<option disabled selected>Paused</option></select>';
                                                        // echo $row["status"];
                                                    }
                                                    //echo $row["status"];
                                                    echo '</td>
                <td class="campaign tblinputfld cmncamptitle"><div class="camptitle">' . $row["title"] . '</div><span>' . $row["title"] . '</span></td>
                <td class="url cmncampurl"><a href="' . htmlspecialchars_decode($row["url"], ENT_QUOTES) . '" target=_blank>' . htmlspecialchars_decode($row["url"], ENT_QUOTES) . '</a><span>' . htmlspecialchars_decode($row["url"], ENT_QUOTES) . '</span></td>
                <td class="bid tblinputfld">$' . number_format($row["cpm"], 2) . '</td>';
                                                    // if (($budget == 0) && ($campignBudgetCheck == '0')){
                                                    //     echo '<td class="budget tblinputfld" id="budgetval' . $row["id"] . '">No limit</td>';
                                                    // }else{
                                                    //     echo '<td class="budget tblinputfld" id="budgetval' . $row["id"] . '">$'.number_format($row["budget"],2).'</td>';
                                                    // }
                                                    // if($row["campaign_budget"] == '1'){                       
                                                    //    echo '<td class="budget tblinputfld">$'.number_format($row["budget"],2).'</td>';
                                                    // }else{
                                                    //    echo '<td class="budget tblinputfld">No limit</td>';
                                                    // } 
                                                    echo '<td class="viewtoday">' . number_format($row["imp"]) . '</td>
                <td class="totalspent">$' . number_format($row["today_spent"], 2) . '</td>
               
                </tr>';
                                                }
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                        <div class="clearfix" style="margin-bottom:20px;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- /.row -->
                </section><!-- /.content -->
            </div><!-- /.container -->
        </div><!-- /.content-wrapper -->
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js"></script>
<script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
<script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
<script src="//cdn.datatables.net/plug-ins/1.10.24/dataRender/ellipsis.js" type="text/javascript"></script>
<script type="text/javascript" src="fnon.min.js"></script>
<script>
    $(window).load(function () {
        $('.dm_checkbox_as').each(function () {
            this.checked = false;
            $(this).attr('checked', false);
        });
    })
</script>
<script>
    setInterval(function () {
        if ($(document).height() > $(window).height()) {
            $('.main-footer').addClass('footer-static');
        } else {
            $('.main-footer').removeClass('footer-static');
        }
    }, 1000);
</script>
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
    /* $("select").select2();*/
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    $('body').on('change', '#campaignlist,#ends', function () {
        fetchData();
    })
    const currency = function (number) {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
            minimumFractionDigits: 2
        }).format(number);
    };
    $(document).on('click', 'a[name="rtfunds"]', function (event) {
        var row_id = $(this).closest('td').attr('id');
        var cmpid = row_id.includes("cmpid_");
        var row_id = row_id.replace(/([a-zA-Z_])/g, "");
        $.ajax({
            url: 'action_campaign_retract_funds.php',
            type: 'post',
            data: {cid: row_id},
            success: function (result) {
                $(".rt-modal").modal('show');
                parsedval = JSON.parse(result);
                $("#ctitlert").html("<b>" + parsedval[0] + "</b>");
                $("#cidrt").val(row_id);
                if (parsedval[1] == null) {
                    $("#qmoneyrt").html("<b>" + currency(0) + "USD</b>");
                } else {
                    $("#qmoneyrt").html("<b>" + currency(parsedval[1]) + "USD</b>");
                }
                if (parsedval[2] == null) {
                    $("#fbudgetrt").html("<b>" + currency(0) + "USD</b>");
                } else {
                    $("#fbudgetrt").html("<b>" + currency(parsedval[2]) + "USD</b>");
                }
            }
        });
    });
    $(document).on('click', 'a[name="adfunds"]', function (event) {
        var row_id = $(this).closest('td').attr('id');
        var cmpid = row_id.includes("cmpid_");
        var row_id = row_id.replace(/([a-zA-Z_])/g, "");
        $.ajax({
            url: 'action_campaign_add_funds.php',
            type: 'post',
            data: {cid: row_id},
            success: function (result) {
                $(".bs-modal").modal('show');
                parsedval = JSON.parse(result);
                $("#ctitle").html("<b>" + parsedval[0] + "</b>");
                $("#cid").val(row_id);
                if (parsedval[1] == null) {
                    $("#qmoney").html("<b>" + currency(0) + "USD</b>");
                } else {
                    $("#qmoney").html("<b>" + currency(parsedval[1]) + "USD</b>");
                }
                if (parsedval[2] == null) {
                    $("#fbudget").html("<b>" + currency(0) + "USD</b>");
                } else {
                    $("#fbudget").html("<b>" + currency(parsedval[2]) + "USD</b>");
                }
            }
        });
    });
    $(document).on('click', 'button[name="add_funds"]', function (event) {
        var row_id = $("#cid").val();
        var cmpid = row_id.includes("cmpid_");
        var row_id = row_id.replace(/([a-zA-Z_])/g, "");
        var amount = $("#amount").val();
        $.ajax({
            url: 'action_campaign_add_funds_ajax.php',
            type: 'post',
            data: {cid: row_id, amount: amount},
            success: function (result) {
                // arrval=JSON.parse(result);
                // console.log(arrval);
                $(".bs-modal").modal('hide');
                arrval = JSON.parse(result);
                if ($.trim(arrval[1]) != "") {
                    $("#budgetval" + row_id).html(currency(arrval[1]));
                }
                $.trim(arrval[0]);
                str = arrval[0].substring(0, 9);
                str = $.trim(str);
                if (str == "Warning!") {
                    Fnon.Hint.Warning(arrval[0], {
                        position: 'center-top',
                    });
                } else {
                    Fnon.Hint.Success(arrval[0], {
                        position: 'center-top',
                    });
                }
                if ($.trim(arrval[2]) == "Active") {
                    $("#" + row_id + ".active_pause").prop("checked", true);
                    $("#" + row_id + ".statuss").text("Active");
                } else {
                    $("#" + row_id + ".active_pause").prop("checked", false);
                    $("#" + row_id + ".statuss").text("Out of funds");
                }
            }
        });
    });
    $(document).on('click', 'button[name="rt_funds"]', function (event) {
        var row_id = $("#cidrt").val();
        var cmpid = row_id.includes("cmpid_");
        var row_id = row_id.replace(/([a-zA-Z_])/g, "");
        var amount = $("#amountrt").val();
        $.ajax({
            url: 'action_campaign_retract_funds_ajax.php',
            type: 'post',
            data: {cid: row_id, amount: amount},
            success: function (result) {
                $(".rt-modal").modal('hide');
                arrval = JSON.parse(result);
                if ($.trim(arrval[1]) != "") {
                    $("#budgetval" + row_id).html(currency(arrval[1]));
                }
                $.trim(arrval[0]);
                str = arrval[0].substring(0, 9);
                str = $.trim(str);
                if (str == "Warning!") {
                    Fnon.Hint.Warning(arrval[0], {
                        position: 'center-top',
                    });
                } else {
                    Fnon.Hint.Success(arrval[0], {
                        position: 'center-top',
                    });
                }
                if ($.trim(arrval[2]) == "Active") {
                    $("#" + row_id + ".active_pause").prop("checked", true);
                    $("#" + row_id + ".statuss").text("Active");
                } else {
                    $("#" + row_id + ".active_pause").prop("checked", false);
                    $("#" + row_id + ".statuss").text("Out of funds");
                }
            }
        });
    });
    $(document).on('focus', '.update_data', function (event) {
        var row_id = $(this).closest('tr').attr('id');
        var row_div = $(this).addClass('bg-white').css('padding', '');
        var col_name = row_div.attr('col_name');
        $(this).attr('original_value', $(this).val());
    });
    $(document).on('focusout', '.update_data', function (event) {
        var original_data = $(this).attr('original_value');
        var row_id = $(this).closest('tr').attr('id');
        var row_div = $(this).removeClass('bg-white').css('padding', '');
        var col_name = row_div.attr('col_name');
        var col_val = $(this).val();
        $(this).attr('value', $(this).val());
        var dollarsign = col_val.includes("$");
        var dotsign = col_val.includes(".");
        var commasign = col_val.includes(",");
        var checknolimit = col_val.includes("No limit");
        var usermoney = $("#userbal").val();
        $.ajax({
            url: 'generatelog.php',
            method: 'POST',
            data: {
                'pagetitle': 'account_advertiser_campaigns_newtest.php',
                'usermoney': usermoney,
                'row_id': row_id,
                'col_name': col_name,
                'original_data': original_data,
                'dollarsign': dollarsign,
                'dotsign': dotsign,
                'commasign': commasign,
                'checknolimit': checknolimit
            },
            dataType: 'JSON',
        });
        const currency = function (number) {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
                minimumFractionDigits: 2
            }).format(number);
        };
        if ((col_name == "budget") && (usermoney <= 0)) {
            if (original_data != col_val) {
                Fnon.Hint.Danger(
                    'You can not add more money that you have.', {
                        position: 'center-top',
                    });
                $(this).val(original_data);
            }
        } else if (original_data == col_val) {
        } else {
            if (col_name == "title") {
                set_val = col_val;
            }
            if (col_name == "cpm") {
                if ((col_val == '') || (col_val == 0) || (col_val == '$NaN')) {
                    set_val = 0.00;
                    $(this).val(currency(set_val));
                } else {
                    if (commasign == true) {
                        var col_val = col_val.replace(/([,])/g, "");
                    }
                    if (dollarsign == true) {
                        var col_val = col_val.replace(/([$])/g, "");
                        set_val = col_val;
                        $(this).val(currency(set_val));
                    } else {
                        if (dotsign == false) {
                            set_val = col_val;
                            $(this).val(currency(set_val));
                        } else {
                            var arr = col_val.split(".");
                            var arrlength = arr.length;
                            set_val = arr[0] + '.' + arr[1];
                            $(this).val(currency(set_val));
                        }
                    }
                }
            }
            if (col_name == "budget") {
                if ((col_val == '') || (col_val == 0) || (col_val == '$NaN') || (col_val == 'No limit')) {
                    set_val = 0.00;
                    $(this).val("No limit");
                } else {
                    if (commasign == true) {
                        var col_val = col_val.replace(/([,])/g, "");
                    }
                    if (checknolimit == true) {
                        var col_val = col_val.replace(/([a-zA-Z ])/g, "");
                    }
                    if (dollarsign == true) {
                        var col_val = col_val.replace(/([$])/g, "");
                        set_val = col_val;
                        $(this).val(currency(set_val));
                    } else {
                        if (dotsign == false) {
                            set_val = col_val;
                            $(this).val(currency(set_val));
                        } else {
                            var arr = col_val.split(".");
                            var arrlength = arr.length;
                            set_val = arr[0] + '.' + arr[1];
                            $(this).val(currency(set_val));
                        }
                    }
                }
            }
            if (col_name == "budget") {
                if (set_val > 10000) {
                    set_val = 10000;
                    Fnon.Hint.Danger(
                        'Entered budget can not be greater than 10000', {
                            position: 'center-top',
                        });
                    $(this).val(currency(set_val));
                } else if (set_val == 0) {
                    $(this).val("No limit");
                }
                if ($(this).val() == "No limit") {
                    console.log("check123");
                    $('#b3' + row_id).attr('class', 'btn btn-sm btn-default disabled');
                    $('#b3' + row_id).attr('style', 'color: grey !important;border-color: grey !important;');
                    $('#b4' + row_id).attr('class', 'btn btn-sm btn-default disabled');
                    $('#b4' + row_id).attr('style', 'color: grey !important;border-color: grey !important;');
                } else {
                    console.log("check");
                    console.log(row_id);
                    $('#b3' + row_id).attr('class', 'btn btn-sm btn-default');
                    $('#b3' + row_id).attr('style', 'color: #00a65a !important;border-color: #00a65a !important;');
                    $('#b4' + row_id).attr('class', 'btn btn-sm btn-default');
                    $('#b4' + row_id).attr('style', 'color: #f39c12 !important;border-color: #f39c12 !important;');
                }
            }
            $.ajax({
                url: 'update.php',
                method: 'POST',
                data: {'row_id': row_id, 'col_val': set_val, 'col_name': col_name},
                dataType: 'JSON',
            });
            Fnon.Hint.Success(
                'Data successfully updated', {
                    position: 'center-top',
                });
        }
    });
    $(document).on('keydown', '.update_data', function (event) {
        var row_id = $(this).closest('tr').attr('id');
        var col_name = $(this).attr('col_name');
        if (col_name != "title") {
            if ((event.keyCode >= 96 && event.keyCode <= 105) ||
                event.keyCode == 8 || event.keyCode == 9 || event.keyCode == 37 ||
                event.keyCode == 39 || event.keyCode == 46 || event.keyCode == 110) {
            } else {
                event.preventDefault();
            }
        }
    });
    var cid;
    function lscript(url) {
        document.getElementById("imgscript").src = url;
    }
    $(function () {
        jQuery.extend(jQuery.fn.dataTableExt.oSort, {
            "currency-pre": function (a) {
                a = (a === "-") ? 0 : a.replace(/[^\d\-\.]/g, "");
                return parseFloat(a);
            },
            "currency-asc": function (a, b) {
                return a - b;
            },
            "currency-desc": function (a, b) {
                return b - a;
            }
        });
        $(function () {
            var thHeight = $("table#websites th:first").height();
            // $("table#websites th:first").css
            $("table#websites th").resizable({
                handles: "e",
                minHeight: thHeight,
                maxHeight: thHeight,
                // minWidth: 40,
                minWidth: 100,
                resize: function (event, ui) {
                    // var sizerID = "#" + $(event.target).attr("class") + "-sizer";
                    // var sizerID1 = "#" + $(event.target).attr("class");
                    // $(sizerID).width(ui.size.width);
                    const sizerID = "#" + $(event.target).attr("id");
                    const {width} = ui.size;
                    $(sizerID).children("span").width(width);
                }
            });
        });
        // $(window).load(function(){
        //     $('#websites_filter input').attr("placeholder", "Search");
        //  });
        $(window).on('scroll', function () {
            if ($(window).scrollTop() > 191) {
                $('.alert-dismissable').hide(); // hide alert message
                $("#sndmenu").width($("#sndmenu").parent().width());
            } else {
                $("#sndmenu").removeClass('is-fixed');
            }
        });
        $(document).on('change', '.active_pause', function () {
            var cid1 = $(this).parent().parent().parent().find(".campainname_id").html();
            var checked = $(this).is(':checked');
            if (checked == true) {
                actionurl = 'action_activate_campaign.php';
            } else {
                actionurl = 'action_pause_campaign.php';
            }
            $(this).removeAttr('checked');
            $(this).attr('disabled', 'disabled');
            $.ajax({
                url: actionurl,
                type: 'post',
                data: {
                    id: cid1
                },
                dataType: "json",
                success: function (data11) {
                    if (data11.msg == 'Campaign_start') {
                        Fnon.Hint.Success(
                            '<b> Congratulations!</b> Your campaign is successfully activated.', {
                                position: 'center-top',
                                callback: function () {
                                    $("#" + cid1 + ".active_pause").attr("disabled", false);
                                }
                            });
                        $("#" + cid1 + ".active_pause").prop("checked", true);
                        $("#" + cid1 + ".statuss").text("Active");
                        fetchData();
                    } else if (data11.msg == 'Campaign_stop') {
                        Fnon.Hint.Danger(
                            '<b> Sorry !</b> you do not have enough funds to activate your campaign', {
                                position: 'center-top',
                                animation: 'slide-left',
                                spacing: '30px',
                                callback: function () {
                                    $("#" + cid1 + ".active_pause").attr("disabled", false);
                                }
                            });
                        $("#" + cid1 + ".active_pause").prop("checked", false);
                    } else {
                        fetchData();
                        Fnon.Hint.Danger(
                            '<b>Congratulations!</b> Your campaign is successfully paused.', {
                                position: 'center-top',
                                callback: function () {
                                    $("#" + cid1 + ".active_pause").attr("disabled", false);
                                }
                            }
                        );
                        $("#" + cid1 + ".active_pause").prop("checked", false);
                        $("#" + cid1 + ".statuss").text("Paused");
                        fetchData();
                    }
                },
                error: function () {
                    Fnon.Hint.Danger('Something Wrong');
                    fetchData();
                }
            });
        });
        $(".b10").click(function (e) {
            let cid1 = $(this).attr('cidattr');
            if (cid1 != undefined && cid1 != null) {
                window.location = 'https://platform.yeesshh.com/wizard.php?id=' + cid1 + '&platform=myDsp';
                e.preventDefault();
            }
            //  e.preventDefault();
            // $( "#loader" ).html( '<div align=center><img style="margin:50px;" src=images/loading2.gif></div>' );
            //     var actionurl = "_admz/clone_campaign.php";
            //      $.ajax({
            //             url: actionurl,
            //             type: 'post',
            //             data: {id:cid1},
            //             success: function(data) {
            //                  $( "#loader" ).html( data );
            //                  window.location.replace(data);
            //             },
            //             error: function() {
            //                        $( "#loader" ).html( '<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching your reports.</div>' );
            //                      }
            //         });
        });
    });
    $('#delfunct').click(function (event) {
        event.preventDefault();
        deletefunction(event);
        return false;
    });
    function deletefunction(event) {
        event.preventDefault();
        var checkk = "";
        Fnon.Ask.Danger('Are you sure you want to delete this campaign?', 'Delete', 'Yes', 'No', (result) => {
            if (result == true) {
                checkk = '0';
                //  console.log($('#delfunct').attr('href'));
                window.location = $('#delfunct').attr('href');
            } else {
                checkk = "1";
                return false;
            }
        });
    }
    $('.delwithicon').click(function (event) {
        id = $(this).attr('id');
        event.preventDefault();
        deletefunctionn(event);
        return false;
    });
    function deletefunctionn(event) {
        event.preventDefault();
        var checkk = "";
        Fnon.Ask.Danger('Are you sure you want to delete this campaign?', 'Delete', 'Yes', 'No', (result) => {
            if (result == true) {
                checkkk = '0';
                window.location = $("#" + id + ".delwithicon").attr('href');
            } else {
                checkkk = "1";
                return false;
            }
        });
    }
</script>
<script type="text/javascript">
    $('.view_columns_button_all').on('change', function () {
        if ($(this).prop('checked') == true) {
            $('.view_columns_button_inner_div_checkbox').prop('checked', true);
        } else {
            $('.view_columns_button_inner_div_checkbox').prop('checked', false);
        }
    });
</script>
<script type="text/javascript">
    $('.view_columns_button_inner_div_checkbox').on('change', function () {
        $('.view_columns_button_all').prop('checked', false);
    });
    $('.view_button_onclick').on('click', function () {
        var names = [];
        var i = 0;
        $('.view_columns_button_inner_div_checkbox').each(function () {
            if ($(this).prop('checked') == false) {
                var hidevalue = $(this).val();
                names[i] = hidevalue;
                i++;
                $('#websites').find('.' + hidevalue).hide();
            } else {
                var hidevalue = $(this).val();
                $('#websites').find('.' + hidevalue).show();
            }
        });
        localStorage.setItem("names", JSON.stringify(names));
    });
</script>
<script type="text/javascript">
    $(document).ready(function () {
        var storedNames = JSON.parse(localStorage.getItem("names"));
        if (storedNames != null) {
            for (var i = 0; i < storedNames.length; i++) {
                $('#websites').find('.' + storedNames[i]).hide();
                $('.view_columns_button_all').prop('checked', false);
                $('.view_columns_button_inner_div_checkbox').each(function () {
                    var val = $(this).val();
                    if (val == storedNames[i]) {
                        $(this).prop('checked', false);
                    }
                });
            }
        }
        $('.tree__toggleIcon').click(function () {
            $(this).parents('li').toggleClass('remove')
        });
    });
</script>
<script type="text/javascript">
    $('body').on('hidden.bs.modal', '.modal', function () {
        $(this).removeData('bs.modal');
    });
    $(".rgtsidecontent").load(function () {
        $(this).css('padding', '0px');
        // Handler for .load() called.
    });
</script>
<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="box box-default" style="border-top:3px solid #fff;">
                <div class="box-header with-border"
                     style="padding:20px;background:#f6f6f6;border-bottom:1px solid #ccc;">
                    <h3 class="box-title"><b><i class="fa fa-bullhorn"></i> Add funds to your campaign</b></h3>
                </div><!-- /.box-header -->
                <div class="box-body" style="padding:20px;">
                    <!-- Table row -->
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                <tr>
                                    <td nowrap width=1%>Campaign title :</td>
                                    <td id="ctitle"></td>
                                </tr>
                                <tr>
                                    <td nowrap>Available account funds :</td>
                                    <td id="qmoney"></td>
                                </tr>
                                <tr>
                                    <td nowrap>Campaign remaining budget :</td>
                                    <td id="fbudget"></td>
                                </tr>
                                <tr>
                                    <td nowrap>Amount to add :</td>
                                    <td>
                                        <div class="col-md-4" style="padding-left:0px;margin-left:0px;">
                                            <div class="input-group">
                                                <span class="input-group-addon">$</span>
                                                <input type="text" class="form-control" name="amount" id="amount"
                                                       autocomplete="off">
                                                <span class="input-group-addon">USD</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td nowrap></td>
                                    <td>
                                        <input type="hidden" name="cid" id="cid" value="">
                                        <button name="add_funds" class="btn btn-success"><i
                                                    class="fa fa-plus fa-fw"></i> Add funds
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.box-body -->
                <div class="box-footer" align=right>
                    <button aria-hidden="true" data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade rt-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="box box-default" style="border-top:3px solid #fff;">
                <div class="box-header with-border"
                     style="padding:20px;background:#f6f6f6;border-bottom:1px solid #ccc;">
                    <h3 class="box-title"><b><i class="fa fa-bullhorn"></i> Retract funds to your campaign</b></h3>
                </div><!-- /.box-header -->
                <div class="box-body" style="padding:20px;">
                    <!-- Table row -->
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                <tr>
                                    <td nowrap width=1%>Campaign title :</td>
                                    <td id="ctitlert"></td>
                                </tr>
                                <tr>
                                    <td nowrap>Available account funds :</td>
                                    <td id="qmoneyrt"></td>
                                </tr>
                                <tr>
                                    <td nowrap>Campaign remaining budget :</td>
                                    <td id="fbudgetrt"></td>
                                </tr>
                                <tr>
                                    <td nowrap>Amount to retract :</td>
                                    <td>
                                        <div class="col-md-4" style="padding-left:0px;margin-left:0px;">
                                            <div class="input-group">
                                                <span class="input-group-addon">$</span>
                                                <input type="text" class="form-control" name="amountrt" id="amountrt"
                                                       autocomplete="off">
                                                <span class="input-group-addon">USD</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td nowrap></td>
                                    <td>
                                        <input type="hidden" name="cidrt" id="cidrt" value="">
                                        <button name="rt_funds" class="btn btn-warning"><i
                                                    class="fa fa-minus fa-fw"></i> Retract funds
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.box-body -->
                <div class="box-footer" align=right>
                    <button aria-hidden="true" data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- JS -->
<script type="text/javascript" src="/js/myDsp - account-advertiser-campaigns.js"></script>
</body>
</html>