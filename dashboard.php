<?
header('Cache-Control: no cache'); 
session_cache_limiter('private_no_expire'); 
session_start();


require_once 'config.php';
require_once 'function.php';

if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php?s=10'); die(); }


setcookie("FirstPop",null,-1,"/",".yeesshh.com");

setcookie("ForceCampaign",null,-1,"/",".yeesshh.com");

$user = base64_decode($_COOKIE['PuTlogged']);

$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username` = '$user' LIMIT 1"));


//if($_SERVER['REMOTE_ADDR'] == '51.178.249.191'){
    if($q["usertype"]!="admin" && $q["myDSP"]!="1"){
        //header("Location: https://platform.yeesshh.com/get-premium.php", true, 307 ); // 307 is temporary redirect
        //exit;
    }
//}
//Get the advertiser_id that will be used in $ Funds link in the common_munue

$isMyDSP = $q["myDSP"];
$isVipLink = $isMyDSP ;


$platform_advertiser_id = NULL;
$getAdvertiserId =  mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = " . $q["id"] . " LIMIT 1");

if (mysql_num_rows($getAdvertiserId) > 0) {
 
    $getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
    $platform_advertiser_id = $getPlatform_id['platform_user_id'];
}

//


$getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$q["id"]." and platform_name = 'my.yeesshh'");
if(mysql_num_rows($getAdvertiserId) > 0){
     $getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
       //$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
     $getYesToken = $yeesshhToken;
     if(!empty($getYesToken)){
         $getCampaign = hitCurl("https://login.yeesshh.com/admin/api/Campaign/?token=".$getYesToken."&columns=id&filters=advertiser:$getPlatform_id[platform_user_id]");
         $jsonDecodeYeesh = json_decode($getCampaign, true);
        
         if(!empty($jsonDecodeYeesh['response'])){
               $YessshhCampaigns = "exist";
         }
     }
 }
    // if($q["myDSP"]=="0")
		// {
		// 		$platrurl = urlencode("https://dsp.yeesshh.com/advertiser/campaigns");
		// 		$finaslurl = "https://platform.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl=".$platrurl;

		// 			header("Location: $finaslurl", true, 307 ); // 307 is temporary redirect
		// }
if(strcmp($_SERVER['REQUEST_URI'],"/dashboard.php")==0)
{
  if($q["usertype"]!="admin" && $q["myDSP"]!="1" && $YessshhCampaigns == "")
		{
				//header("Location: https://platform.yeesshh.com/logout.php?s=56", true, 307 ); // 307 is temporary redirect
				//exit;
		}
}

$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));



$yeesshcampigns = mysql_fetch_assoc(mysql_query("SELECT * FROM `user_platform_mapping` WHERE `mydsp_user_id` ='$q[id]'  AND `platform_name` = 'my.yeesshh' LIMIT 1"));

$erkcampigns = mysql_fetch_assoc(mysql_query("SELECT * FROM `user_platform_mapping` WHERE `mydsp_user_id` ='$q[id]'  AND `platform_name` = 'eureekkaa' LIMIT 1"));


if($q["id"]=='') { header('location: logout.php?s=70'); die(); }


if($q["status"]=='Banned' || $q["status"]=='Deleted') { header('location: logout.php?s=73'); die(); }

          //$getDspCampaign = mysql_query("select * FROM campaigns where username = '".$q["username"]."'");

        /// =========   get the total spent and clicks ========================//
    
    $currentDate = date('Y-m-d');
$threeMonthsDate = date('Y-m-d', strtotime("-7 days", strtotime($currentDate)));   
$threeMonthsDate_display = date('Y-m-d', strtotime("-6 days", strtotime($currentDate)));   
$compareDate_30Days = str_replace("-", "", $threeMonthsDate);



function hitCurl($url){
  $cookie_file_path = "tmp/cookies.txt";
  $agent            = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:61.0) Gecko/20100101 Firefox/61.0";
  $headers[] = "Accept: */*";
  $headers[] = "Connection: Keep-Alive";
  $ch = curl_init();
  curl_setopt($ch, CURLOPT_HTTPHEADER,  $headers);
  curl_setopt($ch, CURLOPT_HEADER,  0);
  curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  curl_setopt($ch, CURLOPT_USERAGENT, $agent);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
  curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie_file_path);
  curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie_file_path);
  curl_setopt($ch, CURLOPT_URL,$url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $resp = curl_exec($ch);
  curl_close ($ch);
  

   $myfile = fopen("logs/platform.log", "a");
    fwrite($myfile, "---------------------------Platform api ".date('Y-m-d h:i:s')."----------------------------------\n\r");
    fwrite($myfile, print_r($url,true));
    fwrite($myfile, print_r($resp,true));
    fwrite($myfile, print_r($curl_errors,true));
    fwrite($myfile, "\n\r");
    fwrite($myfile, "#######################################################Platform ENDS HERE #######################################################\n\r");
    fclose($myfile);
  return $resp;
}
$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
$yeesshhToken = hitCurl($yes_login);



?><!DOCTYPE html>

<html>
  <head>
    <meta charset="UTF-8">
    <title>Account Overview - Yeesshh Platforms</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <!-- fonts -->
    <link rel="stylesheet" type="text/css" href="./wizard-v2/fonts/stylesheet.css">
    <link rel="stylesheet" type="text/css" href="./wizard-v2/web-fonts/stylesheet.css">

    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.css" rel="stylesheet" />
    <link href="css/select2.css" rel="stylesheet"/>
    <link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="css/front-style.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/select/1.3.1/css/select.dataTables.min.css"/>
    <!-- custom style -->
    <link href="wizard-v2/css/custom-test-10102022.css" rel="stylesheet" />

    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <!-- Jquery -->
    <script type="text/javascript" src="wizard-v2/js/jquery.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script> -->

    <script type="text/javascript" src="wizard-v2/js/popper.min.js"></script>
    <script type="text/javascript" src="wizard-v2/js/custom.js"></script>
    <script type="text/javascript" src="wizard-v2/js/bootstrap.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.11.1/toastify.css" integrity="sha512-GjCBrfMVk9d2TgevQqgGt2FOJHBBVsTwuBdWfbxPsrcVI8zD5vfn/aR5XnaQZMh6tQ3oLHQc3X6pu1XJhs2Szg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.11.1/toastify.js" integrity="sha512-55m+nq7bzqdQz2vF9AXOYTZtmoikiXcW1XnHNStnk464ewHBwhEeC5z6aqukJ/7n7Y+veO3gPunMydgaX4J8nQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
    .is-fixed { position:fixed; margin-top:-191px; z-index:1000;background:#fff; }
    .labelcls { font-weight:400; padding:7px; margin:-7px; display:block; }
    .selected { background:#E2ECF3; }
    td.camapign_row.actBtns.nametab a.btn:hover,
    td.camapign_row.actBtns.nametab a.btn:focus {
        color: #fff;
    }

    td.camapign_row.actBtns.nametab a.btn:first-child:hover,
    td.camapign_row.actBtns.nametab a.btn:first-child:focus {
        background: #3c79b5;
    }

    td.camapign_row.actBtns.nametab a.btn:nth-child(2):hover,
    td.camapign_row.actBtns.nametab a.btn:nth-child(2):focus {
        background: #6ab8e1;
    }

    td.camapign_row.actBtns.nametab a.btn:last-child:hover,
    td.camapign_row.actBtns.nametab a.btn:last-child:focus {
        background: #5ec3c6;
    }
    #websites_wrapper .row:nth-child(2) > div {
          overflow: auto;
      }

    
    </style>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-97850161-2');
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->    


<style type="text/css">
.box-body .table-responsive {
        overflow-x: auto !important;
    }
.box-header.with-border {
    display: flex;
}
.funds-box {
    margin-left: auto;
}
.tooltip {
    width: fit-content !important;
}
td.camapign_row.actBtns {
    display: flex;
    align-items: center;
}
td.camapign_row.actBtns a{
    padding: 3px 5px;
}
.yeesshhYellowBtn.focus, .yeesshhYellowBtn:focus, .yeesshhYellowBtn:hover,
.yeesshhYellowBtn{
  background-color: #fbb216 !important;
    border-color: #fbb216 !important;
    color: #fff;
}
.yeesshhBlueBtn.focus, .yeesshhBlueBtn:focus, .yeesshhBlueBtn:hover,
 .yeesshhBlueBtn{
background-color: #00b5ff !important;
    border-color: #00b5ff !important;
    color: #fff;
}
  #websites_wrapper .col-sm-6:first-child{
   
     top: 3px;
     max-width: 180px;
  }
  #websites_wrapper{
    padding-top: 30px;
  }

/* New style */
.cmpnsbtn button {
    border: 1px solid #4bb9e6;
    background: #4bb9e6;
    margin: 0 7px;
    padding: 6px 10px;
    font-weight: 600;
    color: #fff;
    border-radius: 3px;
}
.cmpnsbtn button.activebutton {
    background: #34abdb;
}



#websites th:nth-child(1)::after {
    display: none;
}

#websites th:nth-child(2)::after {
    display: none;
}

#websites th:nth-child(3)::after {
    display: none;
}

.main-footer {
            text-align: center;
}
table#websites tr td:nth-child(5){
  position: relative;
}
table#websites tr td:nth-child(5) span {
    background: #000;
    display: inline-block;
    position: absolute;
    left: 8px;
    color: #fff;
    padding: 4px 8px;
    font-size: 12px;
    border-radius: 4px;
    visibility: hidden;
    opacity: 0;
    transition: all ease 0.4s;
    max-width: 600px;
    bottom: 46px;
    z-index: 9;;
}
table#websites tr td:nth-child(5) a:hover + span{
    bottom: 40px;
    opacity: 1;
    visibility: visible;
}






        @media(max-width: 1080px) {
            .box-body .table-responsive {
                overflow-x: auto !important;
            }
}



    
@media only screen and (max-width: 767px) {
  .cmpnsbtn{
    text-align: center;
  }

    .content{
        padding-left: 0;
        padding-right: 0;
    }
    .content-header{
        padding-left: 0;
        padding-right: 0;
    }
    .content-header a.pull-right{
        float: none !important;
        margin: 10px 0 0;
    }
    .content-header small{
        display: block !important;
    }
    .table-responsive{
        padding: 10px;
    }
  .mobpadding{
    padding-bottom : 10px;
  }
  .btnicon {
    left: 0 !important;
    top: 0 !important;
    position: inherit !important;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
  }
  
  .btnicon button {
    padding: 6px 16px !important;
    margin: 0 !important;
  }
  .box-body .table-responsive {
    overflow: inherit;
  }

}
#websites_filter{
  display: none;
}

.customtooltip {
    position: relative;
}
a.customtooltip:hover .tooltip_dsp {
    visibility: visible;
}
.tooltip_dsp {
    visibility: hidden;
    width: 210px;
    background-color: black;
    color: #fff;
    text-align: center;
    border-radius: 6px;
    padding: 5px 0;
    position: absolute;
    z-index: 1;
    top: -30px;
    left: -80px;
}

div#websites_length {
    opacity: 0;
}
.table-responsive{
  position: relative;
}


.loader {
position: absolute;
  left: 0px;
  top: 0px;
  width: 100%;
  height: 100%;
  z-index: 9;
  background: url('//upload.wikimedia.org/wikipedia/commons/thumb/e/e5/Phi_fenomeni.gif/50px-Phi_fenomeni.gif') 
              50% 50% no-repeat rgb(249,249,249, 0.9);
}

/* Safari */
@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

#websites_wrapper{
  padding-top: 0
}
#main_contentx .table-responsive.col-md-12 > .row{
  position: relative;
  top: 21px;
    display: flex;
    flex-wrap: wrap;
}

@media(max-width: 1024px) {
    .box-body .table-responsive {
        overflow-x: auto;
    }
}

@media(max-width: 992px){
  
  #websites_wrapper{
    padding-top: 30px;
  }
  #main_contentx .table-responsive.col-md-12 > .row{
    position: static;
  }

}

.clear_filter, a.btn.yeesshhBlueBtn {background:#4bb9e6 !important;border-color:#4bb9e6 !important;}


.pagination>.active>a, .pagination>.active>span  {background:#4bb9e6;border-color:#4bb9e6;}

.btn-danger:hover, .btn-danger:active, .clear_filter:hover, .clear_filter:active, a.btn.yeesshhBlueBtn:hover, a.btn.yeesshhBlueBtn:active,
.pagination>.active>a:focus, .pagination>.active>a:hover, .pagination>.active>span:focus, .pagination>.active>span:hover {
    background-color: #34abdb !important;
    border-color: #34abdb !important;
}

.btnicon {
    position: absolute;
    right: 15px;
    top: 33px;
  z-index:9;
}
.btnicon button {
    border: 1px solid #e7eaec;
    padding: 4px 14px;
    border-radius: 3px;
    margin: 0 0 0 4px;
    height: 34px;
    color: #fff;
    text-transform: uppercase;
}
.btnicon button img {
    width: 60px;
}
.dropdown.user ul.dropdown-menu {
    z-index: 9999;
}
.content-wrapper {
    height: 100%;
}
.pushpopbutton {
    float: right;
    font-size: 21px;
}

.pushpopbutton a {
    padding: 0px 12px;
}
.box-body .table-responsive {overflow-x: inherit;}

.color-yellow{
  color: #fbb216
}
.d-flex{
  display: flex;  
}
.justify-content-between{
  justify-content: space-between;
}
.justify-content-end{
  justify-content: flex-end;
}
.align-items-center{
  align-items: center;
}

.mtb-0{
  margin-top: 0;
  margin-bottom: 0;
}

.sechead,
.sechead h3{
  font-size: 16px;
  line-height: 20px;
  font-weight: bold;
}
.sechead h3,
.sechead .funds-box{
  padding: 7px 15px; 
  background: #fff;
  border: 1px solid #ddd;
  text-align: center;
}
.statuscmpgn{
  padding: 15px;
}
.statuscmpgn::before,
.statuscmpgn::after{
  display: none;
}
.statusspec p{
  padding-left: 8px;   
  font-size: 12px;
  color: #fbb216;
  position: relative;
  top: 1px;
} 
.dataTables_wrapper .row:first-child{
  margin-bottom: 20px;
}

.platformcmnbtn{
  padding: 0 0 0 8px;
}
.platformcmnbtn .platformtnlbl{
  margin: 0 0 2px;
  font-size: 12px; 
  line-height: 16px;
  color: #fbb216;
    text-align: center;
  font-weight: bold;
  text-transform: uppercase;
} 
.platformcmnbtn .platformtnlbl span.platformbud{
  display: block;
}
.platformbtns button{
        text-transform: uppercase;
    border: 1px solid #4bb9e6;
    background: #4bb9e6;
    margin: 0 7px;
    padding: 6px 10px;
    font-weight: 600;
    color: #fff;
    border-radius: 3px;
}
.platformbtns button img {
    max-width: 60px;
}
.platformcmnbtn2 button img{
    max-width: 30px;
}


div#websites_length {
    font-size: 0px;
}

/*select.enabled_disabled.form-control {
    display: none;
}*/

table.table.dataTable thead th{
  vertical-align: top;
}

table.table.dataTable thead th:after{
  top: 50%;
  transform: translateY(-50%);
}
table.table.dataTable thead th:last-child:after{
  display: none;
}

table.table.dataTable th:nth-child(2){
  display: none;
}
#main_content tr td:nth-child(2){
  display: none;
}


.button_left_side {
        float: left;
    margin-right: 10px;
}


.dashboard-test_extra_class th.sorting:first-child {
    max-width: 42px;
}
.dashboard-test_extra_class th.sorting:nth-child(3) {
    max-width: 32px;
}
.dashboard-test_extra_class tbody#main_content tr td:first-child {
    text-align: center;
}

@media( max-width: 991px){

  .search_campaign{
    max-width: 340px;
    width: 100%;
    margin: 0px 0 10px 0;
   }
   .platformbtns{
    top: 0;
   }
   .box-body .table-responsive{
    overflow-x: auto;
   }

}

@media( max-width: 767px){

    /* width */
    ::-webkit-scrollbar {
            width: 8px !important;
            height: 8px !important;
    }

    /* Track */
    ::-webkit-scrollbar-track {
        box-shadow: none !important;
        border-radius: 10px !important;
    }

    /* Handle */
    ::-webkit-scrollbar-thumb {
        background: transparent !important;
        border-radius: 10px !important;
    }


  button.navbar-toggle{
    display: none;
  }
  .search_campaign{
    max-width: 100%;
    /* margin-top: 70px; */
    margin-top: 0px;
    margin-bottom: 0;
  }
  .platformbtns {
      top: 11px;      
  }
  .statuscmpgn{
    flex-direction: column;
  }
  .statusspec{
    margin-bottom: 20px;
  }
 

}

@media( max-width: 575px){
  .warning {
      font-size: 13px;
  }
  .warning p {
      margin: 0;
  }
  .navbar-header {
      width: auto;
  }
  .sechead{
    flex-direction: column;
    justify-content: center;
    align-items: center;
  }
  .funds-box{
    margin: 10px 0 0;
  }
  .statusspec{
    flex-direction: column;
  }
  .platformbtns button {
        padding: 4px 8px;
        margin: 0 1px;
    }


}
/* @media (max-width: 400px){
  
  button#premium {
    margin-top: 10px;
}

} */

@media (max-width: 492px) {

button#premium {
    margin-top: 10px;
}
.platformbtns button {
                padding: 4px 8px;
                margin: 0 1px;
                font-size: 10px;
            }

            .mobpadding .button_left_side {
                margin: 0 10px 10px 0px;
            }
}

@media( max-width: 375px){
  .pagination>li>a, .pagination>li>span {
      font-size: 12px;
      padding: 1px 6px;
  }
  .platformbtns button{
    padding: 4px 8px;
  }
  .platformcmnbtn .platformtnlbl{
    font-size: 11px; 
  }
  .platformcmnbtn {
    padding: 0 0 0 4px;
  }
  .sechead, 
  .sechead h3 {
    font-size: 13px;
    line-height: 18px;    
  }

}
@media(max-width: 320px) {
            .platformbtns {
                flex-wrap: wrap;
                justify-content: flex-start;
            }
        }
/* table resizeable css */
.table-responsive #websites_wrapper table#websites tr td a {
      word-break: break-word;
      overflow: hidden;
      text-overflow: ellipsis;
      display: -webkit-box;
      line-height: 16px;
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
  <body class="skin-red-light layout-top-nav fixed">
    

  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">

<? //require_once 'global_menu_unique_flow.php'; ?>
<?php require_once 'common_menu.php'; ?>
        <div class="rgtsidecontent">

<?php  require_once 'global_menu.php'  ; ?>      
      <!-- Full Width Column -->
    <div class="content-wrapper">
        <div class="container">
            <!-- Content Header (Page header) -->

            <div class="row account_over_view" style="display:none;"></div>
            <div class="row referal_data" style="display:none;"></div>
            <div class="row leave_a_ticket" style="display:none;"></div>
            <div class="row tracking" style="display:none;"> </div>
            <div class="row profile" style="display:none;"> </div>
            <!-- Content Header (Page header) -->
            <div id="full_campaing_list">

            
            <!-- Main content -->
            <section class="content" id="main_contentx">

              <div class="row">
                  <script type="text/javascript">
                     $('.loader').hide();
                  </script>
                <div class="col-md-12 table_over">
                  <div class="box box-danger">

                      <div class="box-header with-border d-flex justify-content-between align-items-center statuscmpgn">

                          <div class="statusspec d-flex align-items-center">
                            <h3 class="color-yellow mtb-0" style="font-size: 26px;">
                               ACCOUNT OVERVIEW
                              </h3>
                          </div>
                          
                          <div class="funds-box">
                                  <!-- <p class="mtb-0 color-yellow">TOTAL AVAILABLE BUDGET: $<strong><span id="totalamount">1,980.94</span></strong> <span><i class="fa fa-info-circle" rel="tooltip" data-html="true" data-original-title="DSP: $0.00 <br>
                                     Eureekkaa: $0.00 <br>
                                     myDSP: $1,980.94" data-toggle="tooltip" data-placement="top"> </i></span></p> -->
                                  <p class="mtb-0 color-yellow">AVAILABLE BALANCE: $<strong><span id="totalamount">1,980.94</span></strong> <span><i class="fa fa-info-circle" rel="tooltip" data-html="true" data-original-title="DSP: $0.00 <br>
                                  Eureekkaa: $0.00 <br>
                                  myDSP: $1,980.94" data-toggle="tooltip" data-placement="top"> </i></span></p>
                          </div>

                      </div>
                    
                      <div class="box-body">
                      
                        <div class="table-responsive col-md-12">
                           
                                
                            <div class="row tab-section">
                                <div class="col-md-6  mobpadding">
                                  <!-- <div class="button_left_side" style="display: inline-block;">
                                      <a href="https://platform.yeesshh.com/wizard.php" class="pull-right btn btn-danger" target="_blank"><i class="fa fa-plus fa-fw"></i> Add a new campaign</a>
                                  </div> -->
                                  <div class="button_left_side" style="display: inline-block;">
                                      <a href="https://platform.yeesshh.com/wizard.php" class="pull-right btn btn-danger"> New campaign</a>
                                      <!-- <a href="#" class="pull-right btn btn-danger" id="ncamp"> New campaign</a> -->
                                  </div>
                                  <div style="display: inline-block;">
                                    <input type="text" class="form-control search_campaign" placeholder="search campaign">
                                  </div>

                                    
                                    
                                </div>
                                <div class="col-md-6">
                                   <div class="platformbtns d-flex justify-content-end">

                                        <?php if ($q["myDSP"]=="1" /* && $YessshhCampaigns != "" */) { ?>
                                        <div class="platformcmnbtn platformcmnbtn1">
                                            <button class="directlogin" plattype="MYDSP" rel='tooltip' data-html="true" data-original-title="" idattr = '<?php echo $q[id];?>' data-toggle="tooltip" data-placement="top" title="Add funds to myDSP premium pops" >Pop Premium</button>
                                            <div class="platformtnlbl"><span class="platformbud">$ <span id="totbal"></span></span></div>
                                        </div>
                                       <?php } ?>

                                      <div class="platformcmnbtn platformcmnbtn2">
                                                     
                                        <button class="directlogin" plattype="YSH" rel='tooltip' data-html="true" data-original-title="" idattr = '<?php echo $yeesshcampigns[platform_user_id];?>' data-toggle="tooltip" data-placement="top" title="Add funds to DSP long tail pops">STANDARD POP</button>
                                         <!-- <div class="platformtnlbl"><span class="platformbud">($ <span id="yesbal"></span>)</span></div> -->
                                         <div class="platformtnlbl"><span class="platformbud">$ <span id="yesbal"></span></span></div>
                                      </div>

                                      <div class="platformcmnbtn platformcmnbtn3">
                                       
                                        <button class="directlogin" plattype="erk" idattr = '<?php echo $erkcampigns[platform_user_id];?>' rel='tooltip' data-html="true" data-original-title="" data-toggle="tooltip" data-placement="top" title="Add funds in Eurreekka" >Push Classic</button>
                                          <!-- <div class="platformtnlbl" style="text-align:centre"><span class="platformbud">($ <span id="erkbal"></span>)</span></div> -->
                                          <div class="platformtnlbl" style="text-align:centre"><span class="platformbud">$ <span id="erkbal"></span></span></div>
                                      </div>



                                  </div>
                                </div>
                            </div>
                            <table id="websites" class="table table-bordered table-hover  dashboard-test_extra_class table-bordered-extra">
                                <thead>
                                  <tr>
                                    <th id="Platformm"><span>Platform</span></th>
                                    <th id="Enablee"><span>Enable </span></th>
                                    <th id="Actionn" style="text-align:center;"><span>Action</span></th>
                                    <th id="idd"><span>#ID</span></th>
                                    <th id="CampaignNamee"><span>Campaign Name</span></th>
                                    <!-- <th id="TotalBudgett"><span>Total Budget</span></th> -->
                                    <th id="TotalCostt"><span>Total Cost</span></th>
                                    <th id="DailyBudgett"><span>Daily Budget</span></th>
                                    <th id="TotalClickss"><span>Total Clicks</span></th>
                                    <th id="TotalConversionn"><span>Total Conversion </span></th>
                                    <!-- <th><input type="checkbox" class="selectAll"></th> -->
                                    <!-- <th>PLATFORM</th> -->
                                    <!-- <th style="text-align:center;">ACTION</th> -->
                                    <!-- <th>CAMPAIGN NAME</th> -->
                                    <!-- <th>TOTAL BUDGET</th> -->
                                    <!-- <th>Available funds</th> -->
                                    <!-- <th>TOTAL COST</th> -->
                                    <!-- <th>DAILY BUDGET</th> -->
                                    <!-- <th>TOTAL CLICKS</th> -->
                                    <!-- <th>TOTAL CONVERSION </th> -->
                                    
                                  </tr>
                                  <tr>
                                    <td colspan=20 style="padding:0px;">

                                      <div style="position:relative;width:100%;height:50px;">
                                        <div id=sndmenu align=center style="background:#fff;width:100%;padding:10px 0px;">
                                          <p style="color:grey;text-align: start;font-weight: bold;margin-left: 7px;font-size: 16px"><small><i>Stats are based from <?php echo $threeMonthsDate_display; ?> to <?php echo $currentDate; ?>  </i> Pacific Standard Time (PST) Timezone</small></p>
                                        </div>
                                      </div>
                                      <input type="hidden" id = "checkcampaigntype" name = "heckampaign" value="0">
                                    </td>
                                  </tr> 
                                </thead>
                                <tbody id="main_content">
                                  <div class="loader"></div>   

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
        </div><!-- /.container -->
    </div><!-- /.content-wrapper -->
      <footer class="main-footer">
        <div class="container">
          Copyright protected &copy; 2010-<?=date("Y");?> <b>Yeesshh Ltd.</b> All rights reserved.
        </div><!-- /.container -->
      </footer>
    </div><!-- ./wrapper -->
    </div><!-- /.content-wrapper -->


    <!-- <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script> -->
    <!-- <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script> -->
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <script src='plugins/fastclick/fastclick.min.js'></script>
    
    <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script> 
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js" type="text/javascript"></script> 
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.3.1/js/dataTables.select.min.js" type="text/javascript"></script> 
    <script charset="utf-8" type="text/javascript" src="https://js.hsforms.net/forms/v2.js"></script>
    <script type="text/javascript" src="common_menu.js"></script>
    <!-- Yandex.Metrika counter -->
    <script type="text/javascript" >
    (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
    m[i].l=1*new Date();
    for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
    k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
    (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

    ym(89472561, "init", {
            clickmap:true,
            trackLinks:true,
            accurateTrackBounce:true
    });
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/89472561" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->
  <script>
    $(document).ready(function (){

      <?php 

        if(isset($_COOKIE['login_flow_error']) && $_COOKIE['login_flow_error']){ ?>
          var stringWithLineBreaks =  "<?php echo preg_replace( "/\r|\n/", " ", $_COOKIE['login_flow_error'] );?>";
          
         Toastify({
            text: stringWithLineBreaks,
            duration: -1,
            newWindow: true,
            gravity: "top",
            close: true,
            position: 'right',
            stopOnFocus: true,
        }).showToast();

        <?php
        setcookie("login_flow_error",null,-1,"/",".yeesshh.com");
        setcookie("login_flow_error",null,time() - 3600,"/",".yeesshh.com");
        setcookie('login_flow_error', null, time() - 3600, "/");
        setcookie("login_flow_error",null, time() - 3600,"/",".yeesshh.com");

        unset($_COOKIE['login_flow_error']);

        }
    ?>
    $("[rel=tooltip]").tooltip({html:true});


    var table;
    // table = $('#websites').DataTable({
        // "aaSorting": [],
      
        // "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ],

      // });
    
    
    
    $('.loader').show();
    $.ajax({  
          cache:false,        
          type:"GET",
          url: "ajax_platforms.php?erkToken=<?php echo $erkToken?>&yeesshhToken=<?php echo $yeesshhToken?>",  
          success: function(result){


                tool_tip();
                //$('#websites').DataTable().destroy();
                $('#websites').DataTable().destroy();
                $('#websites').find('tbody').append(result);
                table =  $('#websites').DataTable({
                    "order": [],
                    "aaSorting": []
                }).draw();
               
                var search_val = $(".search_campaign").val();
                var search_text = search_val;
                // alert(search_text);
                table.search(search_text).draw();      
                $('.loader').hide();
            }
    });
    $("#websites th").mouseover(function() {
        $("#websites").removeClass("dashboard-test_extra_class ");

    });

    $("table#websites th").on('focusout', function() {
        $("#websites").addClass("dashboard-test_extra_class");
        // $("p").css("background-color", "green");
    });

    $(function() {
      var thHeight = $("table#websites th:first").height();
      // $("table#websites th:first").css
      $("table th").resizable({
          handles: "e",
           minHeight: thHeight,
           maxHeight: thHeight,
           minWidth: 50,
          //  maxWidth: 40,
          // maxHeight: 300,
          resize: function (event, ui) {
            // var sizerID = "#" + $(event.target).attr("class") + "-sizer";
            // var sizerID1 = "#" + $(event.target).attr("class");
            // $(sizerID).width(ui.size.width);
            const sizerID = "#" + $(event.target).attr("id");
            const { width } = ui.size;
            $(sizerID).children("span").width(width);
          }
      });
    });

  //   $("table th").resizable({
  //   minWidth: 100,
  //   resize: function (event, ui) {
  //     const sizerID = "#" + $(event.target).attr("id");
  //     const { width } = ui.size;
  //     $(sizerID).children("span").width(width);
  //   }
  // });
    
    $.ajax({  
            cache:false,        
            type:"GET",
            url: "ajax_campaign_balance.php?erkToken=<?php echo $erkToken?>&yeesshhToken=<?php echo $yeesshhToken?>",  
            success: function(result){  
              console.log(result);
              var objectResult = JSON.parse(result);
              var totalbalance = objectResult.Totalbalanc; 
            
              var mydspbalanc = objectResult.Mydspbalanc; 
              $('#totbal').text(mydspbalanc);
              var eurkBalance = objectResult.eurrekabalanc; 
              $('#erkbal').text(eurkBalance);
              if(eurkBalance == "" || eurkBalance == null || eurkBalance == 0){
                $('.platformcmnbtn3').hide();
              }
              var yeesshhBalance = objectResult.yeesshhbalanc; 
              $('#yesbal').text(yeesshhBalance);
              var tooltipContent = objectResult.tooltipContent; 
              $(".funds-box").find("i").attr('data-original-title',tooltipContent);
              $('#totalamount').html(totalbalance);
            }
            
          });
      // $(document).on('click','td.camapign_row',function(){
      //   alert();
      // });
      /*$('.enabled_disabled').on('change', function(){
        table.search(this.value).draw();   
       });*/
        

      $('#premium').on('click', function(){
         var search_val = $(".search_campaign").val();
        var camptype = $(this).attr('attr');
        var search_text = search_val+" "+camptype;
        $('#checkcampaigntype').val(camptype);
        $('#longtail').removeClass("activebutton");
        $('#pushclassic').removeClass("activebutton");
        $(this).addClass("activebutton");


       table.search(search_text).draw();   
     });

      $('#longtail').on('click', function(){
         var search_val = $(".search_campaign").val();
        var camptype = $(this).attr('attr');
        $('#checkcampaigntype').val(camptype);
        var search_text = search_val+" "+camptype;
        $('#premium').removeClass("activebutton");
        $('#pushclassic').removeClass("activebutton");
        $(this).addClass("activebutton");
       table.search(search_text).draw();   
     });

      $('#pushclassic').on('click', function(){
         var search_val = $(".search_campaign").val();
        var camptype = $(this).attr('attr');
        $('#checkcampaigntype').val(camptype);
        var search_text = search_val+" "+camptype;

        $('#premium').removeClass("activebutton");
        $('#longtail').removeClass("activebutton");
        $(this).addClass("activebutton");

       table.search(search_text).draw();   
     });
 


      $('.search_campaign').on('keyup', function(){
        var dropdown_val = $("#checkcampaigntype").val();
        var search_val = $(this).val();
        if( dropdown_val == '0'){
          var search_text = search_val;   
        }else{
          var search_text = search_val+" "+dropdown_val;  
        }
       table.search(search_text).draw();   
     });

    /*  $('.clear_filter').on('click', function(){
        $(".search_campaign").val(" ");
       $('.enabled_disabled').prop('selectedIndex',0);
      table.search($(".enabled_disabled").val()).draw() ;
     });*/

   /*   $(document).on('click','td.nametab',function(){
        // alert();
        var platform = $(this).attr("data-platform");
        var id = $(this).data("id");
        //console.error(platform);
        if(platform == "dsp"){
          var statsUrl =  "https://platform.yeesshh.com/account_advertiser_reports.php?&cid="+id+"&auto=ok";
        
          window.open(statsUrl,"_blank");
        }else if(platform == "yes"){

          <?php
            $platrurl = urlencode("https://dsp.yeesshh.com/advertiser/campaigns");
            $finaslurl = "https://platform.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl=".$platrurl; 
          ?>

           var statsUrl = "https://dsp.yeesshh.com/advertiser/reports/cpc-reports/campaign="+id+"/date?date="+"<?php echo $threeMonthsDate; ?>"+"_"+"<?php echo $currentDate;?>";
           var finlurl = "https://platform.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl="+encodeURIComponent(statsUrl); 
          // alert("redirect to yes");
          window.open(finlurl,"_blank");
          return false;
        }else if(platform == "eureka"){
          <?php
            $platrurl = urlencode("https://push.eureekkaa.com/advertiser/campaigns");
            $finaslurl = "https://platform.yeesshh.com/redirects_login.php?type=eurreka&redirectUrl=".$platrurl; ;
          ?>
          var statsUrl = "https://push.eureekkaa.com/advertiser/reports/cpc-reports/campaign="+id+"/date?date="+"<?php echo $threeMonthsDate; ?>"+"_"+"<?php echo $currentDate;?>";
          var finlurl = "https://platform.yeesshh.com/redirects_login.php?type=eurreka&redirectUrl="+encodeURIComponent(statsUrl);    
          window.open(finlurl,"_blank");
          return false;
        }
      })

      */

      $(".selectAll").click(function(){
        $("input[type=checkbox]").prop('checked', $(this).prop('checked'));

      });
      $(".platform_check").change(function(){
        var atLeastOneIsChecked = $('input[name="platform_name"]:checked').length;
        if(atLeastOneIsChecked > 0){
          $("#b7,#b5").removeClass("disabled");
        }else{
          $("#b7,#b5").addClass("disabled");
        }
        var val = $(this).val();          
        if (!$(this).prop("checked")){
          // $(".platform_check_"+val).removeClass("selected");
          $(".selectAll").prop("checked",false);
        }else if($(this).prop("checked")){
          // $(".platform_check_"+val).addClass("selected");
        }
      });

      $(document).on("click",".selectAll", function(){
        var atLeastOneIsChecked = $('input[name="platform_name"]:checked').length;
        if(atLeastOneIsChecked > 0){
          $("#b7,#b5").removeClass("disabled");
          // $(".allselect").addClass("selected");
        }else{
          $("#b7,#b5").addClass("disabled");
          // $(".allselect").removeClass("selected");
        }
      });

      $(document).on("click","#b7", function(){
        var campaign_id = $('.platform_check:checked').map(function() {return this.value;}).get().join(',');
        // $(this).prop("href","ajax_campaign_delete.php?"+campaign_id+"");
        $.ajax({  
          cache:false,        
          type:"POST",
          url: "ajax_campaign_delete.php",          
          data:{campaign_id:campaign_id},
          dataType: 'json',
          success: function(result){
            if(result.status == 200){
              alert('Campaign deleted successfully');
            }else if(result.status == 404){
              window.location.href = 'logout.php?s=1250';
            }else{
              alert('Something went wrong. Please try again later');
            }
            
          },
          error : function(jqXHR, textStatus, errorThrown){
            console.log("jqXHR "+jqXHR);
            console.log("textStatus "+textStatus);
            console.log("errorThrown "+errorThrown);
          }
            
        });
      });

    });
        
     // $(function () {
     //   var table = $('#websites').dataTable({
     //    "aaSorting": [],
     //  "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ],   
     //   dom: 'lrtip'
          // "aaSorting": [],
          // "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ],
          // "aoColumns": [{},{},{},{},{"sType": "currency"},{"sType": "currency"},{},{},{"sType": "currency"},{}],

        // });

    //    $('.enabled_disabled').on('change', function(){
    //    table.search(this.value).draw();   
    // });
      //  $(document).on("change",".enabled_disabled", function(){
      //     table.search(this.value).draw();   

      // });

      //  $(document).on("click", ".clear_filter", function(){
      //     $('.enabled_disabled').prop('selectedIndex',0);
      //     table.search(this.value).draw();   
      // });

      
    // } );
  
  $('.directlogin').click(function(e){ 

   var typeofplatform = $(this).attr('plattype');
   if( typeofplatform == 'erk'){
      var idattr = $(this).attr('idattr');
        var statsUrl =  "https://payments.yeesshh.com/PaymentProcessing/eureekkaa/Paypal/payment.php?adv_id="+idattr+"&p=eureekkaa";
        window.open(statsUrl,"_blank");
        return false;
          return false;
   }else if(  typeofplatform == 'MYDSP' ){
        var idattr = $(this).attr('idattr');
        var statsUrl =  "https://payments.yeesshh.com/PaymentProcessing/mydsp/Paypal/payment.php?adv_id="+idattr+"&p=mydsp";
        window.open(statsUrl,"_blank");
        return false;
   
   }else if( typeofplatform == 'YSH'){
        var idattr = $(this).attr('idattr');
        var statsUrl =  "https://payments.yeesshh.com/PaymentProcessing/Paypal/payment.php?adv_id="+idattr;
        window.open(statsUrl,"_blank");
        return false;
   }
  });

    </script>


<script type="text/javascript">

// $('body').on('click', '.clonepage', function(e) {

//   let cid1 = $(this).attr('cidattr');
  
//   // let cid1 = $(this).attr('cidattr');
//     let id = $(this).attr('id');
//     let pid = $(this).attr('pid');
//     console.log(id);
//     console.log(pid);
//     if (id) {
//         window.location = '/wizard.php?id=' + id + '&platform=' + pid;
//     }

//   e.preventDefault();
    
               
//                 // var actionurl = "_admz/clone_campaign.php";
//                 //  $.ajax({
//                 //         url: actionurl,
//                 //         type: 'post',
//                 //         data: {id:cid1},
//                 //         success: function(data) {
//                 //               alert(error);
                           
//                 //         },
//                 //         error: function() {
                                  
//                 //                  }
//                 //     });

// });


function tool_tip() {
     $('[data-toggle="tooltip"]').tooltip()
}



//   $('#ncamp').click(function(event){
//     event.preventDefault();
//     alert(" Please note our scheduled Network Maintenance window January 18 to 19th during which periodic downtime could be experienced.");
// });
  
  
</script>

<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>


  </body>
</html>
