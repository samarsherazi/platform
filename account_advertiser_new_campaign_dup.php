<?
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// exit;
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: logout.php'); die(); }
// if($p[id]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q[ip]) { header('location: logout.php'); die(); }
if($q[status]=='Banned' || $q["status"]=='Deleted') { header('location: logout.php'); die(); }
$stdate=date("Ymd");
$pubs_sql = "SELECT * FROM `publishers` WHERE `status`='active' ";
$dv_sql = "SELECT * FROM `device_brands` order by devicetype, name asc";
$mb_sql = "SELECT * FROM `mobile_carriers` order by country asc ";
$dlimit1 = "checked";
 $blacklistingNo = "checked";

$catquery = mysql_query("SELECT `category_id`,`categoryname` FROM `publisher_categories` LEFT JOIN `categories` ON categories.id =  publisher_categories.category_id GROUP BY `category_id`");
?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>New campaign - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link href="plugins/select2/select2.css" rel="stylesheet" />
    <link href="plugins/select2/select2-bootstrap.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <link href="css/select2.css" rel="stylesheet"/>
    <link href="css/default.css" rel="stylesheet"/>
    <link rel="stylesheet" href="checkbox.css"/>
    <link href="css/front-style.css" rel="stylesheet" />
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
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

.titlehead{
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
}
#sts{
    width: 100%;
}

@media(max-width: 992px){

    .col-md-3{
        text-align: left;
    }

}    

@media(max-width: 640px){

    .content-header{
        padding-left: 0;
        padding-right: 0;
    }
    .content{
        padding-left: 0;
        padding-right: 0;
    }    

}

@media(max-width: 375px){

    .form-group .radio{
        width: 100% !important;
        margin: 0;        
        padding-bottom: 0;
    }
    .form-group .radio label{
        margin-left: 0 !important;        
        margin-bottom: 8px;
    }
    .form-group .radio i{
        margin-top: 0 !important;
    }
    .box-footer{
        text-align: center;
    }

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
        <div class="container">        
          <!-- Content Header (Page header) -->
          <section class="content-header">
            <h1>
              New campaign
              <small>Complete the form below.</small>
            </h1>
          </section>
          <!-- Main content -->
          <section class="content">
          
          <div class="row">

            <!--<div class="alert alert-warning"><h4>Alert title</h4><p>alert text</p></div>-->
            
            <div class="col-md-12">
            
              <div class="box box-danger">
                <div class="box-header with-border titlehead">
                  <h3 class="box-title titlehead"><i class="fa fa-external-link fa-fw"></i> Campaign details and targeting</h3>
                </div>
                <form action="account_advertiser_new_campaign_dup.php" method=post>
                <div class="box-body">
                <?
                if(isset($_POST['dosub'])){
                    ?>

                <input type="hidden"  id="chacksubmit" value="1">
                 <?php   
                $pref = $_SERVER['HTTP_REFERER'];
                if(!preg_match("/\/account_advertiser_new_campaign_dup.php/i",$pref)){ die(); }
                
                $title = htmlspecialchars(strip_tags($_REQUEST['title']),ENT_QUOTES);
                $allow_adult = (int)$_REQUEST['allow_adult'];
                $adult_content = (int)$_REQUEST['adult_content'];
                $url = htmlspecialchars(strip_tags($_REQUEST['url']),ENT_QUOTES);
                //min bid concept no longer supported, we have a single bid
                //$minbid = htmlspecialchars(strip_tags($_REQUEST['minbid']),ENT_QUOTES);
                $minbid = htmlspecialchars(strip_tags($_REQUEST['maxbid']),ENT_QUOTES);
                $maxbid = htmlspecialchars(strip_tags($_REQUEST['maxbid']),ENT_QUOTES);
                $budget = htmlspecialchars(strip_tags($_REQUEST['budget']),ENT_QUOTES);
                
                $dlimit = htmlspecialchars(strip_tags($_REQUEST['dlimit']),ENT_QUOTES);

              

                // var_dump($dlimit);exit;
                if($dlimit == 1 ){
                    $daily_limit = '';
                    $daily_budget_limit = '';
                    $dlimit1 = "checked";
                    $dlimit2 = "";
                    $dlimit3 = "";
                }else if($dlimit == 2){
                    $daily_limit = htmlspecialchars(strip_tags($_REQUEST['daily_limit']),ENT_QUOTES);
                    $daily_budget_limit = '';
                    $dlimit2 = "checked";
                    $dlimit1 = "";
                    $dlimit3 = "";

                }else if($dlimit == 3){
                    $daily_limit = '';
                    $daily_budget_limit = htmlspecialchars(strip_tags($_REQUEST['daily_limit']),ENT_QUOTES);
                     $dlimit3 = "checked";
                     $dlimit1 = "";
                     $dlimit2 = "";

                }else{
                    $daily_limit = '';
                    $daily_budget_limit = '';
                     $dlimit1 = "checked";
                     $dlimit2 = "";
                     $dlimit3 = "";
                }

                $blacklisting_value = htmlspecialchars($_REQUEST['blacklisting_value'],ENT_QUOTES);
                $blacklisting = htmlspecialchars($_REQUEST['blacklisting'],ENT_QUOTES);
                if($blacklisting == 1 ) {
                        $blacklistingYes = "checked";
                        $blacklistingNo = "";
                }else{
                        $blacklistingYes = "";
                        $blacklistingNo = "checked";
                }

                $startend = htmlspecialchars($_REQUEST['startend'],ENT_QUOTES);
                
                $startend = explode(" - ",$startend);
                $start_date = (int)str_replace("/","",$startend[0]);
                $end_date = (int)str_replace("/","",$startend[1]);


                

                $frequency = (int)htmlspecialchars($_REQUEST['frequency'],ENT_QUOTES);
                $frequencyperiod = htmlspecialchars($_REQUEST['frequencyperiod'],ENT_QUOTES);
                
                $dspeed = htmlspecialchars($_REQUEST['dspeed'],ENT_QUOTES);
                
                
                $remainingtest = 10 - $q[test_budget];
                
                $co = htmlspecialchars($_REQUEST['co'],ENT_QUOTES);
                    if($co=='all'){ $countrypost='all'; }
                    if($co=='selected') { $countrypre = $_POST['country']; foreach($countrypre as $countryafter){ $countrypost.=$countryafter.";"; } $countryarr=substr($countrypost,0,-1); $countryarr=explode(";",$countryarr); }
                //echo "publishers";
                /*
                '$publisherspost','$subidpost','$publisherstargetingpost','$subidtargetingpost'
                subids
                */
                $pt = htmlspecialchars($_REQUEST['pt'],ENT_QUOTES);

                // if($pt=='all'){ 
                //     $pub = 'all';
                // }
                // if($pt=='selected') { 
                //       $pub = 'white';   
                // }
                // if($pt=='selectedexec'){
                //    $pub = 'black';        
                // }  

                    $publishertargeting_all = 0;
                    if($pt=='all'){ $publisherspost='0'; $publisherstargetingpost='1'; $publishertargeting_all = 1; }
                    if($pt=='selected'||$pt=='selectedexec') { 
                            $publisherspre = $_POST['publishers'];
                          
                    foreach($publisherspre as $publishersafter){ 
                        $publisherspost.=$publishersafter.";"; 
                    } 

                    $publishersarr=substr($publisherspost,0,-1); 
                    $publishersarr=explode(";",$publishersarr); 


                }


                    /*echo "<pre>";
                    print_r($publishersarr);*/
                    if($pt=='selected'){$publisherstargetingpost='1';} 
                    if($pt=='selectedexec'){$publisherstargetingpost='0';} 


                    // SUBID WHITLISTING/BLACKLISTING TARGETING 
                    $st = htmlspecialchars($_REQUEST['st'],ENT_QUOTES);
                    if($st=='all'){ 
                        $subid = 'all';
                    }
                    if($st=='selected') { 
                          $subid = 'white';   
                    }
                    if($st=='selectedexec'){
                       $subid = 'black';        
                    }   





                    // SUBID WHITLISTING/BLACKLISTING TARGETING 
                    $dt = htmlspecialchars($_REQUEST['dt'],ENT_QUOTES);
                    if($dt=='all'){ 
                        $domainSelected = 'all';
                    }
                    if($dt=='selected') { 
                          $domainSelected = 'white';   
                    }
                    if($dt=='selectedexec'){
                       $domainSelected = 'black';        
                    }  
                    // print_r($domainSelected);exit;


                
                   $categorypre = $_POST['category']; 
                   foreach($categorypre as $categoryafter){ $categorypost.=$categoryafter.";"; }
                   $categoryarr=substr($categorypost,0,-1); 
                   $categoryarr=explode(";",$categoryarr); 

                $dv = htmlspecialchars($_REQUEST['dv'],ENT_QUOTES);
                    //if($dv=='all'){ $dvpost='0'; }
                    if($dv=='all'){ 
                        //setting all now as ADN system is not ready for all
                        $dvpost='1;2;3;4;5;6;'; 
                        $_POST['devicetype'] = array(1,2,3,4,5,6);
                    }

                    if($dv=='selected') { $dvpre = $_POST['devicetype']; foreach($dvpre as $dvafter){ $dvpost.=$dvafter.";"; } $devicetypearr=substr($dvpost,0,-1); $devicetypearr=explode(";",$devicetypearr); }

          
                $db = htmlspecialchars($_REQUEST['db'],ENT_QUOTES);

                    if($db=='all'){ $devicebrandpost='0'; }
                    if($db=='selected') { $dbpre = $_POST['devicebrand']; foreach($dbpre as $dbafter){ $devicebrandpost.=$dbafter.";"; } $devicebrandarr=substr($devicebrandpost,0,-1); $devicebrandarr=explode(";",$devicebrandarr); }

                $ct = htmlspecialchars($_REQUEST['ct'],ENT_QUOTES);

                    if($ct=='all'){ $connectiontypepost='0'; }
                    if($ct=='selected') { $ctpre = $_POST['connectiontype']; foreach($ctpre as $ctafter){ $connectiontypepost.=$ctafter.";"; } $connectiontypearr=substr($connectiontypepost,0,-1); $connectiontypearr=explode(";",$connectiontypearr); }

                $mc = htmlspecialchars($_REQUEST['mc'],ENT_QUOTES);

                    if($mc=='all'){ $mobilecarrierpost='0'; }
                    if($mc=='selected') { $mobilecarrierpost = $_POST['mobilecarrier']; $mobilecarrierarr=substr($mobilecarrierpost,0,-1); $mobilecarrierarr=explode(";",$mobilecarrierarr); }




                $br = htmlspecialchars($_REQUEST['br'],ENT_QUOTES);
                    //if($br=='all'){ $browserpost='0'; }
                    if($br=='all'){ 
                        //manually setting until ADN supports ALL
                        $br ='selected'; 
                         $_POST['browser'] = array(1,2,3,4,5,6,7,8,9,10);

                        // $_POST['browser'] = array('');
                       /* for($count_browser = 1; $count_browser<=10; $count_browser++){
                            $_POST['browser'][$count_browser] = $count_browser;
                        } */  
                    }

                    if($br=='selected') { $browserpre = $_POST['browser']; foreach($browserpre as $browserafter){ $browserpost.=$browserafter.";"; } $browserarr=substr($browserpost,0,-1); $browserarr=explode(";",$browserarr); }
                
                $ops = htmlspecialchars($_REQUEST['os'],ENT_QUOTES);
                    //if($ops=='all'){ $opsyspost='0'; }
                    if($ops=='all'){ 
                        //assigning each one unitl ADN supports ALL
                        $ops = 'selected';

                        $_POST['opsys'] = array(28,15,14,0,13,2,27,8);

                        // for($count_os = 1; $count_os<=9; $count_os++){
                        //     $_POST['opsys'][$count_os] = $count_os;
                        // }                                           
                    }

                    if($ops=='selected') { $opsyspre = $_POST['opsys']; foreach($opsyspre as $opsysafter){ $opsyspost.=$opsysafter.";"; } $opsysarr=substr($opsyspost,0,-1); $opsysarr=explode(";",$opsysarr); }
                
                $or = htmlspecialchars($_REQUEST['or'],ENT_QUOTES);
                    if($or=='all'){ $originpost='0'; }
                    if($or=='selected') { $originpre = $_POST['origin']; foreach($originpre as $originafter){ $originpost.=$originafter.";"; } $originarr=substr($originpost,0,-1); $originarr=explode(";",$originarr); }

                $ke = htmlspecialchars($_REQUEST['ke'],ENT_QUOTES);
                    if($ke=='all'){ $keywordpost=''; }
                    if($ke=='selected') { $keywordpre = $_POST['keyword']; foreach($keywordpre as $keywordafter){ $keywordpost.=$keywordafter.";"; } $keywordarr=substr($keywordpost,0,-1); $keywordarr=explode(";",$keywordarr); }
                
                // $dt = htmlspecialchars($_REQUEST['dt'],ENT_QUOTES);
                //     if($dt=='all'){ $dtpost=''; }
                    if($dt=='selected') { $dtpre = $_POST['domain_targeted']; foreach($dtpre as $dtafter){ $dtpost.=$dtafter.";"; } $dtarr=substr($dtpost,0,-1); $dtarr=explode(";",$dtarr); }

                $dayparting = implode(";",$_POST['dayparting']).';';


                // print_r($dayparting);exit;
                $dpartarr = explode(";",$dayparting);

                $domainsArray = explode("\n",$_REQUEST['domain_targeted']); 
                $domainsArray = array_filter($domainsArray, 'trim');
                $domains = array_map('trim',$domainsArray);
                $domains = array_unique($domains);
        
                $domainErrors ='';
                $validUrl = "";
                if($url){
                    //$Checkurl = parse_url($url);
                    if ((substr($url, 0, 7) == "http://") || (substr($url, 0, 8) == "https://") ){
                      $validUrl = '1';
                    }else{
                     $validUrl = '0';
                    }
                }
                foreach ($domains as $key => $value) {  

                        if (!preg_match("/^(?:[-A-Za-z0-9]+\.)+[A-Za-z]{2,6}$/", rtrim($value))) {
                            
                                $domainErrors .=  "<div class='alert alert-warning alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                                <h4><i class='fa fa-warning'></i> Warning!</h4>
                                <p> ".$value." is not a valid domain.</p>
                                </div>";
                        }
                    }    

                
            /// validation for the subid
                $pt1 = htmlspecialchars($_REQUEST['pt'],ENT_QUOTES);
            

                if($pt1=='all'){ 
                    $pub1 = 'all';
                }
                if($pt1=='selected') { 
                      $pub1 = 'white';   
                }
                if($pt1=='selectedexec'){
                   $pub1 = 'black';        
                } 
                $selectpub =  "";
                /// validate oubid //
               if($pub1 == 'black' || $pub1 == 'white' ){
                    if((!isset($_POST['publishers']) && (empty($_POST['publishers'])))){
                          $selectpub =  0;
                     }
               }





            
               /// subid
               $checksub = "";
                 $st = htmlspecialchars($_REQUEST['st'],ENT_QUOTES);
                    if($st=='all'){ 
                        $subid = 'all';
                    }
                    if($st=='selected') { 
                          $subid = 'white';   
                    }
                    if($st=='selectedexec'){
                       $subid = 'black';        
                    }  
                   

                $subiddd = explode("\n",$_REQUEST['publisher_subid']);

                if($subid != 'all' ){
                    foreach($subiddd as $subidcheck){
                     
                        if(strpos($subidcheck, '.') !== false){
                                $checksub = 1;
                            }else{
                              
                                $checksub = 0;
                                break;
                            }
                    } 

                foreach ($subiddd as $subb) {
                        $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                        if(strlen($pubidsnew) == 0 ){
                             if($subid != 'all'){
                          
                                $checksub = 0;
                             }
                             break;
                        }  
                           
                    }
                }
                if($subid == 'black' || $subid == 'white' ){
                    if((!isset($_POST['publisher_subid']) && (empty($_REQUEST['publisher_subid'])))){
                   
                          $checksub =  0;
                     }
               }  


                              /// for blacklist ///  
               $totalblacklist  = "";               
               if( $pub1 == 'black' ){
                   $totalpub = count($_POST['publishers']);
                   $avaliablepub = $_POST['countpub'];
                   if($avaliablepub == $totalpub ){
                        $totalblacklist = 1;
                   }
               }
        /////    stop the duplicate subids ////
                $duplictaesubid = 0;
                $st = htmlspecialchars($_REQUEST['st'],ENT_QUOTES);
                $subiddd = explode("\n",$_REQUEST['publisher_subid']); 
                $subiddd = array_filter($subiddd, 'trim');
                if($st == 'selected'  || $st == 'selectedexec'){
                    $newsubid =(array_map(function($num){
                            return '"'.trim($num).'"';
                        },$subiddd)); 

                    $unique = array_unique($newsubid);
                    $uniquesubid = count(array_unique($newsubid));
                    $subidcount = count($newsubid);
                    if($uniquesubid < $subidcount){
                            $duplictaesubid = 1;
                    }

                }


        /// for with respect pubid //
            $relativesubid = 1; 
             if($pt1 =='selectedexec' || $pt1 =='selected' ){ 
                /// for with respect pubid //
               
                $publishersIdscheck = array();
                /// white pubid //
                if($pt1=='selected') { 
                foreach ($publisherspre as $key => $publisher_ids) {
                    $bid_value = 100;
                    if(!isset($publishersarr_values[$publisher_ids]) || $publishersarr_values[$publisher_ids] == 0 || $publishersarr_values[$publisher_ids] == 100){            
                        $bid_value = 100;   
                    }

                    if(isset($publishersarr_values[$publisher_ids]) && $publishersarr_values[$publisher_ids] <> 0 && $publishersarr_values[$publisher_ids] <> 100){         
                        $bid_value = $publishersarr_values[$publisher_ids];
                    }
                    $publishersIdscheck[] = $publisher_ids;              
                    }

               }


            //// black pubid //
                 if($pt1=='selectedexec') { 
                    foreach ($publisherspre as $key => $publisher_ids) {
                        $publishersIdscheck[] = $publisher_ids;              
                    }

                }

           // echo "<pre>";
           // print_r($publishersIdscheck);

       
                $st = htmlspecialchars($_REQUEST['st'],ENT_QUOTES);
                $subiddd = explode("\n",$_REQUEST['publisher_subid']); 
                $subiddd = array_filter($subiddd, 'trim');

               // echo "";
                //print_r($subiddd);
                /// white  subid //
                if($st == 'selected'){
                    /*$dt = explode(".",$subb);
                   // echo "me hwr";*/
                    foreach($subiddd as $subb){
                        $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                        if (!in_array($pubidsnew, $publishersIdscheck)){
                             $relativesubid = '0';
                              break;
                        }
                    }
                }
              
                /// blacksubid
               // $st = htmlspecialchars($_REQUEST['st'],ENT_QUOTES);
               // $subiddd = explode("\n",$_REQUEST['publisher_subid']); 
               // $subiddd = array_filter($subiddd, 'trim');
                /// white  subid //
                if($st == 'selectedexec'){
                    /* $dt = explode(".",$subb);
                     echo "<pre>";

                     print_r($dt);*/
                    //echo "me hwr";
                    foreach($subiddd as $subb){ 
                        $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                        if (!in_array($pubidsnew, $publishersIdscheck)){
                             $relativesubid = '0';
                             break;
                        }
                    }
                }
            }    
             /* echo "hre";
              echo $relativesubid ;
              exit;*/
                if($title==''){ 
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Enter your campaign title.</p>
                </div>';
                } else if($url=='') {
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Enter your landing page URL.</p>
                </div>'; 
                  }else if($validUrl == '0'){
               
                       echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4><i class="fa fa-warning"></i> Warning!</h4>
                        <p>Please add the Landing Url with the https or http.</p>
                        </div>';
                   }else if($duplictaesubid == '1'){
               
                       echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4><i class="fa fa-warning"></i> Warning!</h4>
                        <p>  Duplicate subids not allowed.</p>
                        </div>';
                             
                   }else if($relativesubid == '0'){
               
                                   echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                    <h4><i class="fa fa-warning"></i> Warning!</h4>
                                    <p>Please add a subid which correspond to your whitelisted publisher(s). </p>
                                    </div>';       
                 }else if($totalblacklist == '1'){
               
                                   echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                    <h4><i class="fa fa-warning"></i> Warning!</h4>
                                    <p>You can`t blacklist the all Publisher Ids. </p>
                                    </div>';           
                } else if($minbid>$maxbid){


                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>The maximum bid must be equal or higher than the minimum bid.</p>
                </div>';
                }else if($checksub == '0'){
               
                       echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4><i class="fa fa-warning"></i> Warning!</h4>
                        <p>Please add the subids  proper format. </p>
                        </div>';
                 }else if($selectpub == '0'){
               
                       echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4><i class="fa fa-warning"></i> Warning!</h4>
                        <p>Please add the publishers ID. </p>
                        </div>';        
                } else if($maxbid < 0.10){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>The bid must be equal or higher than $0.10 USD.</p>
                </div>';
                } else if($budget<'1'){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>The budget must be higher or equal to $1.00 USD.</p>
                </div>';
                } else if ($domainErrors){
                    echo $domainErrors;

                }else if($budget<$maxbid){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>The budget must be higher or equal to your maximum bid.</p>
                </div>';
                } 
                // else if($budget>$q[money]){
                // echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                // <h4><i class="fa fa-warning"></i> Warning!</h4>
                // <p>You can not allocate a budget higher than your available funds.</p>
                // </div>';
                // } 

                else if($blacklisting == 1 && $blacklisting_value <= 0  ){
                    echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please enter max impressions.</p>
                </div>';
                }
                else if($daily_limit>'0' && (!(is_numeric($daily_limit)))){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Invalid daily limit amount.</p>
                </div>';
                } 
                else if($countrypost==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select the countries if you have chosen the "Selected countries" option.</p>
                </div>';
                } else if($categorypost==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select at least one category.</p>
                </div>';
                } else if($browserpost==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select the browsers if you have chosen the "Selected browsers" option.</p>
                </div>';
                } else if($opsyspost==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select the operating systems if you have chosen the "Selected operating systems" option.</p>
                </div>';
                } else if($dayparting==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Please select at least one value in the day parting section.</p>
                </div>';
                } else {
                echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                <p>You have successfully submitted your campaign for verification.</p>
                </div>';
                $time = time();
                ?>
                
                <?php

                // print_r("expression");exit;

 

                mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign submission','Your campaign has been successfully submitted. A <b>myDSP</b> agent will review it A.S.A.P.','info','$time','1')");
               
                $camp_sql = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`category`,`browser`,`os`,`origin`,`keyword`,`cpm`,`budget`,`status`,`allowed`,`domain_targeted`,`adult_content`,`allow_adult`,`start_date`,`end_date`,`delivery_speed`,`frequency_value`,`frequency_interval`,`dayparting`,`devices`,`devicebrand`,`connectiontype`,`mobilecarrier`,`publishertargeting`, `subidtargeting`, `daily_limit` , `daily_budget_limit`,`blacklisting`,`last_budget_applied`,`cloaking`, `previous_status`, `publishertargeting_all`) VALUES('$user','$title','$url','$countrypost','$categorypost','$browserpost','$opsyspost','$originpost','$keywordpost','$maxbid','$budget','Pending','2','','$adult_content','$allow_adult','$start_date','$end_date','$dspeed','$frequency','$frequencyperiod','$dayparting','$dvpost','$devicebrandpost','$connectiontypepost','$mobilecarrierpost','$publisherstargetingpost','$subidstargetingpost','$daily_limit', '$daily_budget_limit','$blacklisting_value','$time:$budget','".$q["auto_cloaker"]."', 'New', '$publishertargeting_all')";

                // echo $camp_sql;
                mysql_query($camp_sql);

              $campaign_id = mysql_insert_id();
                if($campaign_id){
                  setcookie("campaignexist",null,-1,"/",".yeesshh.com");                      
                }
                $publishersIds = array();
                 if($pt == 'all'){

                    //$ids = join(',', array_map('intval', $categorypre));

                   // $query = mysql_query("SELECT * FROM `publisher_categories` WHERE `category_id` IN(".$ids.") GROUP BY `publiser_id`");

                   // while ($row = mysql_fetch_assoc($query)) {

                     // mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','$row[publiser_id]','*','100')");     
                   // } 

                    mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','*','*','100')");
                     
                }elseif($pt == 'selected'){

                    foreach ($publisherspre as $key => $publisher_ids) {
                        $publishersIds[] = $publisher_ids;

                    mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','$publisher_ids','*','100')");      
                }
                
                    mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','*','*','0')");   

                }elseif($pt == 'selectedexec'){

                   foreach ($publisherspre as $key => $publisher_ids) {

                    mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','$publisher_ids','*','0')");      
                }
                     mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','*','*','100')"); 
                   
                }
            
               

               /* $subiddd = explode("\n",$_REQUEST['publisher_subid']);
                foreach($subiddd as $subidcheck){
                   $dt = explode(".",$subidcheck);

                   echo "<pre>";
                   print_r($dt);
                } 
*/

              /*    echo "<pre>";
                  print_r($_REQUEST['publisher_subid']);
                  exit; */

                  $subiddd = explode("\n",$_REQUEST['publisher_subid']);



                $subiddd = array_filter(array_unique($subiddd), 'trim');

              

                $_REQUEST['publisher_subid'] = implode("\n", $subiddd);
              
                if($subid == 'all'){
                    mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','*','*','100')");  
                }elseif($subid == 'white'){

                

                        foreach ($subiddd as $subb) {
                        $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                        if (in_array($pubidsnew, $publishersIds)){
                           $updatewhitelist =  "UPDATE `campaign_publisher_subids` SET `bid_adjustment` = 0 WHERE `campaign_id` = '$campaign_id' AND `publisher_id` = '$pubidsnew' AND `publisher_subid` = '*' ";
                           mysql_query($updatewhitelist);
                       }

                        $updatewhitelistall =  "UPDATE `campaign_publisher_subids` SET `bid_adjustment` = 0 WHERE `campaign_id` = '$campaign_id' AND `publisher_id` = '*' AND `publisher_subid` = '*' ";
                         mysql_query($updatewhitelistall);


                        $subidnew1 = substr($subb, strpos($subb, '.'));
                        $subidnew = ltrim($subidnew1, '.');
                       // echo "INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','$pubidsnew','$subidnew','100')";
                        //echo "<br>";
                        mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','$pubidsnew','$subidnew','100')");      
                    }

                    mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','*','*','0')");   

                }elseif($subid == 'black'){

                    foreach ($subiddd as $subb) {
                        $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                        $subidnew1 = substr($subb, strpos($subb, '.'));
                          $subidnew = ltrim($subidnew1, '.');
                         /* echo "INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','$pubidsnew','$subidnew,'0')";
                            echo "<br>";*/
                        $dt = explode(".",$subb);
                        mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','$pubidsnew','$subidnew','0')");      
                    }
                  
                     mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','*','*','100')"); 
                }
      



                // CODE TO DOMAIN TARGETING AFTER SUBMIT STARTS HERE

                    // $domains = explode("\n",$_REQUEST['domain_targeted']); 
                
                    // $domains = array_filter($domains, 'trim');

                    if($domainSelected == 'all'){
                        mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id','*','100')");  
                    }elseif($domainSelected == 'white'){
                        foreach ($domains as $domainValue) {

                                  
                            mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id','$domainValue','100')");      
                        }

                        mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id','*','0')");   

                    }elseif($domainSelected == 'black'){
                        foreach ($domains as $domainValue) {
                            
                            // $dt = explode(".",$subb);
                            mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id','$domainValue','0')");      
                        }
                         mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id','*','100')"); 
                    }


                // CODE TO DOMAIN TARGETING AFTER SUBMIT ENDS HERE



                 // remove any extra \r characters left behind
 
                
                    

                // mysql_query("UPDATE `users` SET `money`=`money`-'$budget' WHERE `username`='$user'");

                // CHANGE LIFE CYCLE OF USER ON HUBSPOT
                $camQuery = mysql_query("SELECT count(id) as count FROM `campaigns`  WHERE `username`='$user'");
                $camResult = mysql_fetch_object($camQuery); 
                $trQuery = mysql_query("SELECT count(id) as count FROM `transactions`  WHERE `username`='$user'");
                $trResult = mysql_fetch_object($trQuery); 

                // print_r($camResult->count);
                //exit;
                if($camResult->count == 1 && $trResult->count <= 0){
                    require 'function.php';
                    $check =  checkCreateUpdateBalanceHubspot($q[id],'opportunity');
                }


                
                }
                
                }
                ?>
                
                
                <?php $title = !empty($_GET['name'])?$_GET['name']:$_REQUEST['title'];?>
                
                
                <div class="row form-group">
                <div class="col-md-3 cmntext">
                <label>Campaign title :</label>
                </div>
                <div class="col-md-5">
                    <input type="text" name="title" class="form-control" placeholder="Campaign title" value="<?=htmlspecialchars($title,ENT_QUOTES);?>">
                </div>
                </div>
                
                
                
                <div class="row form-group">
                <div class="col-md-3 cmntext">
                <label>Landing URL :</label>
                </div>
                <div class="col-md-8 landinput">
                    <input type="text" name="url" id="url" class="form-control" placeholder="Include the http:// part" value="<?=htmlspecialchars($_REQUEST['url'],ENT_QUOTES);?>">
                    <div class="infotoggle">
                        <a href="javascript:void(0)"><i class="fa fa-info-circle fa-fw"></i></a>                        
                    </div>
                    <div class="landurlbox">
                            <h4>Macros</h4>
                            <div class="landbtmurls">
                                <ul>

                                    <li><span class="macro" data-value="[CLICK_ID]">[CLICK_ID]:</span> id for pixel tracking</li>
                                    <li><span class="macro" data-value="[CAMPAIGN_ID]">[CAMPAIGN_ID]:</span> campaign id</li>
                                    <li><span class="macro" data-value="[PUBLISHER_ID]">[PUBLISHER_ID]:</span> publisher id</li>
                                    <li><span class="macro" data-value="[SUB_ID]">[SUB_ID]:</span> publisher sub id</li>
                                    <li><span class="macro" data-value="[IP]">[IP]:</span> visitor ip</li>
                                    <li><span class="macro" data-value="[COUNTRY]">[COUNTRY]:</span> country</li>
                                    <li><span class="macro" data-value="[LANGUAGE]">[LANGUAGE]:</span> browser language</li>
                                    <li><span class="macro" data-value="[DEVICE]">[DEVICE]:</span> device type</li>
                                    <li><span class="macro" data-value="[BROWSER]">[BROWSER]:</span> browser name</li>
                                    <li><span class="macro" data-value="[OS]">[OS]:</span> operating system</li>
                                    <li><span class="macro" data-value="[COST]">[COST]:</span> impression cost</li>
                                    <li><span class="macro" data-value="[TIME]">[TIME]:</span> click date time</li>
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
                    <input type="text" name="startend" class="form-control" placeholder="Optional" value="<?=htmlspecialchars($_REQUEST['startend'],ENT_QUOTES);?>" autocomplete=off>
                </div>
                </div>
                
                
                
                
                <div class="row form-group">
                <div class="col-md-3 cmntext" >
                <label>Countries :</label>
                </div>
                <div class="col-md-8">
                    
                    <div class="radio radio-inline" style="width:35%">
                      <input id=coall type="radio" name="co" value="all" style="float:left;" <? if($_REQUEST['co']=='all') { echo 'checked'; } if($_REQUEST['co']=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('cos').style.display='none';decrminbid(0.50);"/>
                    <label for=coall style="font-weight:400; margin-right:10px;">
                      All countries
                    </label>
                    </div>
                     
                     
                    <div class="radio radio-inline radio-success" style="width:50%"> 
                      <input id=coselected type="radio" name="co" value="selected" style="float:left;" <? if($_REQUEST['co']=='selected') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('cos').style.display='';incrminbid(0.50);"/>
                    <label for=coselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Geotargeting increases the minimum bid by $0.50 USD" */ ?> >
                      Selected countries
                    </label>
                    </div>
                    
                    <div id="cos" <? if($_REQUEST['co']!='selected') { echo 'style="display:none;"'; } ?>>
                    <div class="clearfix" style="margin-bottom:5px;"></div>
                            <select class="select2" name="country[]" id="country" multiple autocomplete=off>
                                <option value='AF' <? if(in_array('AF',$countryarr)){ echo 'selected'; } ?>>Afghanistan</option>
                                <option value='AX' <? if(in_array('AX',$countryarr)){ echo 'selected'; } ?>>Aland Islands</option>
                                <option value='AL' <? if(in_array('AL',$countryarr)){ echo 'selected'; } ?>>Albania</option>
                                <option value='DZ' <? if(in_array('DZ',$countryarr)){ echo 'selected'; } ?>>Algeria</option>
                                <option value='AS' <? if(in_array('AS',$countryarr)){ echo 'selected'; } ?>>American Samoa</option>
                                <option value='AD' <? if(in_array('AD',$countryarr)){ echo 'selected'; } ?>>Andorra</option>
                                <option value='AO' <? if(in_array('AO',$countryarr)){ echo 'selected'; } ?>>Angola</option>
                                <option value='AI' <? if(in_array('AI',$countryarr)){ echo 'selected'; } ?>>Anguilla</option>
                                <option value='A1' <? if(in_array('A1',$countryarr)){ echo 'selected'; } ?>>Anonymous Proxy</option>
                                <option value='AQ' <? if(in_array('AQ',$countryarr)){ echo 'selected'; } ?>>Antarctica</option>
                                <option value='AG' <? if(in_array('AG',$countryarr)){ echo 'selected'; } ?>>Antigua and Barbuda</option>
                                <option value='AR' <? if(in_array('AR',$countryarr)){ echo 'selected'; } ?>>Argentina</option>
                                <option value='AM' <? if(in_array('AM',$countryarr)){ echo 'selected'; } ?>>Armenia</option>
                                <option value='AW' <? if(in_array('AW',$countryarr)){ echo 'selected'; } ?>>Aruba</option>
                                <option value='AP' <? if(in_array('AP',$countryarr)){ echo 'selected'; } ?>>Asia/Pacific Region</option>
                                <option value='AU' <? if(in_array('AU',$countryarr)){ echo 'selected'; } ?>>Australia</option>
                                <option value='AT' <? if(in_array('AT',$countryarr)){ echo 'selected'; } ?>>Austria</option>
                                <option value='AZ' <? if(in_array('AZ',$countryarr)){ echo 'selected'; } ?>>Azerbaijan</option>
                                <option value='BS' <? if(in_array('BS',$countryarr)){ echo 'selected'; } ?>>Bahamas</option>
                                <option value='BH' <? if(in_array('BH',$countryarr)){ echo 'selected'; } ?>>Bahrain</option>
                                <option value='BD' <? if(in_array('BD',$countryarr)){ echo 'selected'; } ?>>Bangladesh</option>
                                <option value='BB' <? if(in_array('BB',$countryarr)){ echo 'selected'; } ?>>Barbados</option>
                                <option value='BY' <? if(in_array('BY',$countryarr)){ echo 'selected'; } ?>>Belarus</option>
                                <option value='BE' <? if(in_array('BE',$countryarr)){ echo 'selected'; } ?>>Belgium</option>
                                <option value='BZ' <? if(in_array('BZ',$countryarr)){ echo 'selected'; } ?>>Belize</option>
                                <option value='BJ' <? if(in_array('BJ',$countryarr)){ echo 'selected'; } ?>>Benin</option>
                                <option value='BM' <? if(in_array('BM',$countryarr)){ echo 'selected'; } ?>>Bermuda</option>
                                <option value='BT' <? if(in_array('BT',$countryarr)){ echo 'selected'; } ?>>Bhutan</option>
                                <option value='BO' <? if(in_array('BO',$countryarr)){ echo 'selected'; } ?>>Bolivia</option>
                                <option value='BA' <? if(in_array('BA',$countryarr)){ echo 'selected'; } ?>>Bosnia and Herzegovina</option>
                                <option value='BW' <? if(in_array('BW',$countryarr)){ echo 'selected'; } ?>>Botswana</option>
                                <option value='BV' <? if(in_array('BV',$countryarr)){ echo 'selected'; } ?>>Bouvet Island</option>
                                <option value='BR' <? if(in_array('BR',$countryarr)){ echo 'selected'; } ?>>Brazil</option>
                                <option value='IO' <? if(in_array('IO',$countryarr)){ echo 'selected'; } ?>>British Indian Ocean Territory</option>
                                <option value='BN' <? if(in_array('BN',$countryarr)){ echo 'selected'; } ?>>Brunei Darussalam</option>
                                <option value='BG' <? if(in_array('BG',$countryarr)){ echo 'selected'; } ?>>Bulgaria</option>
                                <option value='BF' <? if(in_array('BF',$countryarr)){ echo 'selected'; } ?>>Burkina Faso</option>
                                <option value='BI' <? if(in_array('BI',$countryarr)){ echo 'selected'; } ?>>Burundi</option>
                                <option value='KH' <? if(in_array('KH',$countryarr)){ echo 'selected'; } ?>>Cambodia</option>
                                <option value='CM' <? if(in_array('CM',$countryarr)){ echo 'selected'; } ?>>Cameroon</option>
                                <option value='CA' <? if(in_array('CA',$countryarr)){ echo 'selected'; } ?>>Canada</option>
                                <option value='CV' <? if(in_array('CV',$countryarr)){ echo 'selected'; } ?>>Cape Verde</option>
                                <option value='KY' <? if(in_array('KY',$countryarr)){ echo 'selected'; } ?>>Cayman Islands</option>
                                <option value='CF' <? if(in_array('CF',$countryarr)){ echo 'selected'; } ?>>Central African Republic</option>
                                <option value='TD' <? if(in_array('TD',$countryarr)){ echo 'selected'; } ?>>Chad</option>
                                <option value='CL' <? if(in_array('CL',$countryarr)){ echo 'selected'; } ?>>Chile</option>
                                <option value='CN' <? if(in_array('CN',$countryarr)){ echo 'selected'; } ?>>China</option>
                                <option value='CX' <? if(in_array('CX',$countryarr)){ echo 'selected'; } ?>>Christmas Island</option>
                                <option value='CC' <? if(in_array('CC',$countryarr)){ echo 'selected'; } ?>>Cocos (Keeling) Islands</option>
                                <option value='CO' <? if(in_array('CO',$countryarr)){ echo 'selected'; } ?>>Colombia</option>
                                <option value='KM' <? if(in_array('KM',$countryarr)){ echo 'selected'; } ?>>Comoros</option>
                                <option value='CG' <? if(in_array('CG',$countryarr)){ echo 'selected'; } ?>>Congo</option>
                                <option value='CD' <? if(in_array('CD',$countryarr)){ echo 'selected'; } ?>>Congo, The Democratic Republic of the</option>
                                <option value='CK' <? if(in_array('CK',$countryarr)){ echo 'selected'; } ?>>Cook Islands</option>
                                <option value='CR' <? if(in_array('CR',$countryarr)){ echo 'selected'; } ?>>Costa Rica</option>
                                <option value='CI' <? if(in_array('CI',$countryarr)){ echo 'selected'; } ?>>Cote D'Ivoire</option>
                                <option value='HR' <? if(in_array('HR',$countryarr)){ echo 'selected'; } ?>>Croatia</option>
                                <option value='CU' <? if(in_array('CU',$countryarr)){ echo 'selected'; } ?>>Cuba</option>
                                <option value='CY' <? if(in_array('CY',$countryarr)){ echo 'selected'; } ?>>Cyprus</option>
                                <option value='CZ' <? if(in_array('CZ',$countryarr)){ echo 'selected'; } ?>>Czech Republic</option>
                                <option value='DK' <? if(in_array('DK',$countryarr)){ echo 'selected'; } ?>>Denmark</option>
                                <option value='DJ' <? if(in_array('DJ',$countryarr)){ echo 'selected'; } ?>>Djibouti</option>
                                <option value='DM' <? if(in_array('DM',$countryarr)){ echo 'selected'; } ?>>Dominica</option>
                                <option value='DO' <? if(in_array('DO',$countryarr)){ echo 'selected'; } ?>>Dominican Republic</option>
                                <option value='EC' <? if(in_array('EC',$countryarr)){ echo 'selected'; } ?>>Ecuador</option>
                                <option value='EG' <? if(in_array('EG',$countryarr)){ echo 'selected'; } ?>>Egypt</option>
                                <option value='SV' <? if(in_array('SV',$countryarr)){ echo 'selected'; } ?>>El Salvador</option>
                                <option value='GQ' <? if(in_array('GQ',$countryarr)){ echo 'selected'; } ?>>Equatorial Guinea</option>
                                <option value='ER' <? if(in_array('ER',$countryarr)){ echo 'selected'; } ?>>Eritrea</option>
                                <option value='EE' <? if(in_array('EE',$countryarr)){ echo 'selected'; } ?>>Estonia</option>
                                <option value='ET' <? if(in_array('ET',$countryarr)){ echo 'selected'; } ?>>Ethiopia</option>
                                <option value='EU' <? if(in_array('EU',$countryarr)){ echo 'selected'; } ?>>Europe</option>
                                <option value='FK' <? if(in_array('FK',$countryarr)){ echo 'selected'; } ?>>Falkland Islands (Malvinas)</option>
                                <option value='FO' <? if(in_array('FO',$countryarr)){ echo 'selected'; } ?>>Faroe Islands</option>
                                <option value='FJ' <? if(in_array('FJ',$countryarr)){ echo 'selected'; } ?>>Fiji</option>
                                <option value='FI' <? if(in_array('FI',$countryarr)){ echo 'selected'; } ?>>Finland</option>
                                <option value='FR' <? if(in_array('FR',$countryarr)){ echo 'selected'; } ?>>France</option>
                                <option value='GF' <? if(in_array('GF',$countryarr)){ echo 'selected'; } ?>>French Guiana</option>
                                <option value='PF' <? if(in_array('PF',$countryarr)){ echo 'selected'; } ?>>French Polynesia</option>
                                <option value='TF' <? if(in_array('TF',$countryarr)){ echo 'selected'; } ?>>French Southern Territories</option>
                                <option value='GA' <? if(in_array('GA',$countryarr)){ echo 'selected'; } ?>>Gabon</option>
                                <option value='GM' <? if(in_array('GM',$countryarr)){ echo 'selected'; } ?>>Gambia</option>
                                <option value='GE' <? if(in_array('GE',$countryarr)){ echo 'selected'; } ?>>Georgia</option>
                                <option value='DE' <? if(in_array('DE',$countryarr)){ echo 'selected'; } ?>>Germany</option>
                                <option value='GH' <? if(in_array('GH',$countryarr)){ echo 'selected'; } ?>>Ghana</option>
                                <option value='GI' <? if(in_array('GI',$countryarr)){ echo 'selected'; } ?>>Gibraltar</option>
                                <option value='GR' <? if(in_array('GR',$countryarr)){ echo 'selected'; } ?>>Greece</option>
                                <option value='GL' <? if(in_array('GL',$countryarr)){ echo 'selected'; } ?>>Greenland</option>
                                <option value='GD' <? if(in_array('GD',$countryarr)){ echo 'selected'; } ?>>Grenada</option>
                                <option value='GP' <? if(in_array('GP',$countryarr)){ echo 'selected'; } ?>>Guadeloupe</option>
                                <option value='GU' <? if(in_array('GU',$countryarr)){ echo 'selected'; } ?>>Guam</option>
                                <option value='GT' <? if(in_array('GT',$countryarr)){ echo 'selected'; } ?>>Guatemala</option>
                                <option value='GG' <? if(in_array('GG',$countryarr)){ echo 'selected'; } ?>>Guernsey</option>
                                <option value='GN' <? if(in_array('GN',$countryarr)){ echo 'selected'; } ?>>Guinea</option>
                                <option value='GW' <? if(in_array('GW',$countryarr)){ echo 'selected'; } ?>>Guinea-Bissau</option>
                                <option value='GY' <? if(in_array('GY',$countryarr)){ echo 'selected'; } ?>>Guyana</option>
                                <option value='HT' <? if(in_array('HT',$countryarr)){ echo 'selected'; } ?>>Haiti</option>
                                <option value='HM' <? if(in_array('HM',$countryarr)){ echo 'selected'; } ?>>Heard Island and McDonald Islands</option>
                                <option value='VA' <? if(in_array('VA',$countryarr)){ echo 'selected'; } ?>>Holy See (Vatican City State)</option>
                                <option value='HN' <? if(in_array('HN',$countryarr)){ echo 'selected'; } ?>>Honduras</option>
                                <option value='HK' <? if(in_array('HK',$countryarr)){ echo 'selected'; } ?>>Hong Kong</option>
                                <option value='HU' <? if(in_array('HU',$countryarr)){ echo 'selected'; } ?>>Hungary</option>
                                <option value='IS' <? if(in_array('IS',$countryarr)){ echo 'selected'; } ?>>Iceland</option>
                                <option value='IN' <? if(in_array('IN',$countryarr)){ echo 'selected'; } ?>>India</option>
                                <option value='ID' <? if(in_array('ID',$countryarr)){ echo 'selected'; } ?>>Indonesia</option>
                                <!--<option value='IR' <? if(in_array('IR',$countryarr)){ echo 'selected'; } ?>>Iran, Islamic Republic of</option>-->
                                <option value='IQ' <? if(in_array('IQ',$countryarr)){ echo 'selected'; } ?>>Iraq</option>
                                <option value='IE' <? if(in_array('IE',$countryarr)){ echo 'selected'; } ?>>Ireland</option>
                                <option value='IM' <? if(in_array('IM',$countryarr)){ echo 'selected'; } ?>>Isle of Man</option>
                                <option value='IL' <? if(in_array('IL',$countryarr)){ echo 'selected'; } ?>>Israel</option>
                                <option value='IT' <? if(in_array('IT',$countryarr)){ echo 'selected'; } ?>>Italy</option>
                                <option value='JM' <? if(in_array('JM',$countryarr)){ echo 'selected'; } ?>>Jamaica</option>
                                <option value='JP' <? if(in_array('JP',$countryarr)){ echo 'selected'; } ?>>Japan</option>
                                <option value='JE' <? if(in_array('JE',$countryarr)){ echo 'selected'; } ?>>Jersey</option>
                                <option value='JO' <? if(in_array('JO',$countryarr)){ echo 'selected'; } ?>>Jordan</option>
                                <option value='KZ' <? if(in_array('KZ',$countryarr)){ echo 'selected'; } ?>>Kazakhstan</option>
                                <option value='KE' <? if(in_array('KE',$countryarr)){ echo 'selected'; } ?>>Kenya</option>
                                <option value='KI' <? if(in_array('KI',$countryarr)){ echo 'selected'; } ?>>Kiribati</option>
                                <option value='KP' <? if(in_array('KP',$countryarr)){ echo 'selected'; } ?>>Korea, Democratic People's Republic of</option>
                                <option value='KR' <? if(in_array('KR',$countryarr)){ echo 'selected'; } ?>>Korea, Republic of</option>
                                <option value='XK' <? if(in_array('XK',$countryarr)){ echo 'selected'; } ?>>Kosovo</option>
                                <option value='KW' <? if(in_array('KW',$countryarr)){ echo 'selected'; } ?>>Kuwait</option>
                                <option value='KG' <? if(in_array('KG',$countryarr)){ echo 'selected'; } ?>>Kyrgyzstan</option>
                                <option value='LA' <? if(in_array('LA',$countryarr)){ echo 'selected'; } ?>>Lao People's Democratic Republic</option>
                                <option value='LV' <? if(in_array('LV',$countryarr)){ echo 'selected'; } ?>>Latvia</option>
                                <option value='LB' <? if(in_array('LB',$countryarr)){ echo 'selected'; } ?>>Lebanon</option>
                                <option value='LS' <? if(in_array('LS',$countryarr)){ echo 'selected'; } ?>>Lesotho</option>
                                <option value='LR' <? if(in_array('LR',$countryarr)){ echo 'selected'; } ?>>Liberia</option>
                                <option value='LY' <? if(in_array('LY',$countryarr)){ echo 'selected'; } ?>>Libyan Arab Jamahiriya</option>
                                <option value='LI' <? if(in_array('LI',$countryarr)){ echo 'selected'; } ?>>Liechtenstein</option>
                                <option value='LT' <? if(in_array('LT',$countryarr)){ echo 'selected'; } ?>>Lithuania</option>
                                <option value='LU' <? if(in_array('LU',$countryarr)){ echo 'selected'; } ?>>Luxembourg</option>
                                <option value='MO' <? if(in_array('MO',$countryarr)){ echo 'selected'; } ?>>Macau</option>
                                <option value='MK' <? if(in_array('MK',$countryarr)){ echo 'selected'; } ?>>Macedonia</option>
                                <option value='MG' <? if(in_array('MG',$countryarr)){ echo 'selected'; } ?>>Madagascar</option>
                                <option value='MW' <? if(in_array('MW',$countryarr)){ echo 'selected'; } ?>>Malawi</option>
                                <option value='MY' <? if(in_array('MY',$countryarr)){ echo 'selected'; } ?>>Malaysia</option>
                                <option value='MV' <? if(in_array('MV',$countryarr)){ echo 'selected'; } ?>>Maldives</option>
                                <option value='ML' <? if(in_array('ML',$countryarr)){ echo 'selected'; } ?>>Mali</option>
                                <option value='MT' <? if(in_array('MT',$countryarr)){ echo 'selected'; } ?>>Malta</option>
                                <option value='MH' <? if(in_array('MH',$countryarr)){ echo 'selected'; } ?>>Marshall Islands</option>
                                <option value='MQ' <? if(in_array('MQ',$countryarr)){ echo 'selected'; } ?>>Martinique</option>
                                <option value='MR' <? if(in_array('MR',$countryarr)){ echo 'selected'; } ?>>Mauritania</option>
                                <option value='MU' <? if(in_array('MU',$countryarr)){ echo 'selected'; } ?>>Mauritius</option>
                                <option value='YT' <? if(in_array('YT',$countryarr)){ echo 'selected'; } ?>>Mayotte</option>
                                <option value='MX' <? if(in_array('MX',$countryarr)){ echo 'selected'; } ?>>Mexico</option>
                                <option value='FM' <? if(in_array('FM',$countryarr)){ echo 'selected'; } ?>>Micronesia, Federated States of</option>
                                <option value='MD' <? if(in_array('MD',$countryarr)){ echo 'selected'; } ?>>Moldova, Republic of</option>
                                <option value='MC' <? if(in_array('MC',$countryarr)){ echo 'selected'; } ?>>Monaco</option>
                                <option value='MN' <? if(in_array('MN',$countryarr)){ echo 'selected'; } ?>>Mongolia</option>
                                <option value='ME' <? if(in_array('ME',$countryarr)){ echo 'selected'; } ?>>Montenegro</option>
                                <option value='MS' <? if(in_array('MS',$countryarr)){ echo 'selected'; } ?>>Montserrat</option>
                                <option value='MA' <? if(in_array('MA',$countryarr)){ echo 'selected'; } ?>>Morocco</option>
                                <option value='MZ' <? if(in_array('MZ',$countryarr)){ echo 'selected'; } ?>>Mozambique</option>
                                <option value='MM' <? if(in_array('MM',$countryarr)){ echo 'selected'; } ?>>Myanmar</option>
                                <option value='NA' <? if(in_array('NA',$countryarr)){ echo 'selected'; } ?>>Namibia</option>
                                <option value='NR' <? if(in_array('NR',$countryarr)){ echo 'selected'; } ?>>Nauru</option>
                                <option value='NP' <? if(in_array('NP',$countryarr)){ echo 'selected'; } ?>>Nepal</option>
                                <option value='NL' <? if(in_array('NL',$countryarr)){ echo 'selected'; } ?>>Netherlands</option>
                                <option value='AN' <? if(in_array('AN',$countryarr)){ echo 'selected'; } ?>>Netherlands Antilles</option>
                                <option value='NC' <? if(in_array('NC',$countryarr)){ echo 'selected'; } ?>>New Caledonia</option>
                                <option value='NZ' <? if(in_array('NZ',$countryarr)){ echo 'selected'; } ?>>New Zealand</option>
                                <option value='NI' <? if(in_array('NI',$countryarr)){ echo 'selected'; } ?>>Nicaragua</option>
                                <option value='NE' <? if(in_array('NE',$countryarr)){ echo 'selected'; } ?>>Niger</option>
                                <option value='NG' <? if(in_array('NG',$countryarr)){ echo 'selected'; } ?>>Nigeria</option>
                                <option value='NU' <? if(in_array('NU',$countryarr)){ echo 'selected'; } ?>>Niue</option>
                                <option value='NF' <? if(in_array('NF',$countryarr)){ echo 'selected'; } ?>>Norfolk Island</option>
                                <option value='MP' <? if(in_array('MP',$countryarr)){ echo 'selected'; } ?>>Northern Mariana Islands</option>
                                <option value='NO' <? if(in_array('NO',$countryarr)){ echo 'selected'; } ?>>Norway</option>
                                <option value='OM' <? if(in_array('OM',$countryarr)){ echo 'selected'; } ?>>Oman</option>
                                <option value='PK' <? if(in_array('PK',$countryarr)){ echo 'selected'; } ?>>Pakistan</option>
                                <option value='PW' <? if(in_array('PW',$countryarr)){ echo 'selected'; } ?>>Palau</option>
                                <option value='PS' <? if(in_array('PS',$countryarr)){ echo 'selected'; } ?>>Palestinian Territory, Occupied</option>
                                <option value='PA' <? if(in_array('PA',$countryarr)){ echo 'selected'; } ?>>Panama</option>
                                <option value='PG' <? if(in_array('PG',$countryarr)){ echo 'selected'; } ?>>Papua New Guinea</option>
                                <option value='PY' <? if(in_array('PY',$countryarr)){ echo 'selected'; } ?>>Paraguay</option>
                                <option value='PE' <? if(in_array('PE',$countryarr)){ echo 'selected'; } ?>>Peru</option>
                                <option value='PH' <? if(in_array('PH',$countryarr)){ echo 'selected'; } ?>>Philippines</option>
                                <option value='PN' <? if(in_array('PN',$countryarr)){ echo 'selected'; } ?>>Pitcairn Islands</option>
                                <option value='PL' <? if(in_array('PL',$countryarr)){ echo 'selected'; } ?>>Poland</option>
                                <option value='PT' <? if(in_array('PT',$countryarr)){ echo 'selected'; } ?>>Portugal</option>
                                <option value='PR' <? if(in_array('PR',$countryarr)){ echo 'selected'; } ?>>Puerto Rico</option>
                                <option value='QA' <? if(in_array('QA',$countryarr)){ echo 'selected'; } ?>>Qatar</option>
                                <option value='RE' <? if(in_array('RE',$countryarr)){ echo 'selected'; } ?>>Reunion</option>
                                <option value='RO' <? if(in_array('RO',$countryarr)){ echo 'selected'; } ?>>Romania</option>
                                <option value='RU' <? if(in_array('RU',$countryarr)){ echo 'selected'; } ?>>Russian Federation</option>
                                <option value='RW' <? if(in_array('RW',$countryarr)){ echo 'selected'; } ?>>Rwanda</option>
                                <option value='BL' <? if(in_array('BL',$countryarr)){ echo 'selected'; } ?>>Saint Barthelemy</option>
                                <option value='SH' <? if(in_array('SH',$countryarr)){ echo 'selected'; } ?>>Saint Helena</option>
                                <option value='KN' <? if(in_array('KN',$countryarr)){ echo 'selected'; } ?>>Saint Kitts and Nevis</option>
                                <option value='LC' <? if(in_array('LC',$countryarr)){ echo 'selected'; } ?>>Saint Lucia</option>
                                <option value='MF' <? if(in_array('MF',$countryarr)){ echo 'selected'; } ?>>Saint Martin</option>
                                <option value='PM' <? if(in_array('PM',$countryarr)){ echo 'selected'; } ?>>Saint Pierre and Miquelon</option>
                                <option value='VC' <? if(in_array('VC',$countryarr)){ echo 'selected'; } ?>>Saint Vincent and the Grenadines</option>
                                <option value='WS' <? if(in_array('WS',$countryarr)){ echo 'selected'; } ?>>Samoa</option>
                                <option value='SM' <? if(in_array('SM',$countryarr)){ echo 'selected'; } ?>>San Marino</option>
                                <option value='ST' <? if(in_array('ST',$countryarr)){ echo 'selected'; } ?>>Sao Tome and Principe</option>
                                <option value='A2' <? if(in_array('A2',$countryarr)){ echo 'selected'; } ?>>Satellite Provider</option>
                                <option value='SA' <? if(in_array('SA',$countryarr)){ echo 'selected'; } ?>>Saudi Arabia</option>
                                <option value='SN' <? if(in_array('SN',$countryarr)){ echo 'selected'; } ?>>Senegal</option>
                                <option value='RS' <? if(in_array('RS',$countryarr)){ echo 'selected'; } ?>>Serbia</option>
                                <option value='SC' <? if(in_array('SC',$countryarr)){ echo 'selected'; } ?>>Seychelles</option>
                                <option value='SL' <? if(in_array('SL',$countryarr)){ echo 'selected'; } ?>>Sierra Leone</option>
                                <option value='SG' <? if(in_array('SG',$countryarr)){ echo 'selected'; } ?>>Singapore</option>
                                <option value='SK' <? if(in_array('SK',$countryarr)){ echo 'selected'; } ?>>Slovakia</option>
                                <option value='SI' <? if(in_array('SI',$countryarr)){ echo 'selected'; } ?>>Slovenia</option>
                                <option value='SB' <? if(in_array('SB',$countryarr)){ echo 'selected'; } ?>>Solomon Islands</option>
                                <option value='SO' <? if(in_array('SO',$countryarr)){ echo 'selected'; } ?>>Somalia</option>
                                <option value='ZA' <? if(in_array('ZA',$countryarr)){ echo 'selected'; } ?>>South Africa</option>
                                <option value='GS' <? if(in_array('GS',$countryarr)){ echo 'selected'; } ?>>South Georgia and the South Sandwich Islands</option>
                                <option value='ES' <? if(in_array('ES',$countryarr)){ echo 'selected'; } ?>>Spain</option>
                                <option value='LK' <? if(in_array('LK',$countryarr)){ echo 'selected'; } ?>>Sri Lanka</option>
                                <!--<option value='SD' <? if(in_array('SD',$countryarr)){ echo 'selected'; } ?>>Sudan</option>-->
                                <option value='SR' <? if(in_array('SR',$countryarr)){ echo 'selected'; } ?>>Suriname</option>
                                <option value='SJ' <? if(in_array('SJ',$countryarr)){ echo 'selected'; } ?>>Svalbard and Jan Mayen</option>
                                <option value='SZ' <? if(in_array('SZ',$countryarr)){ echo 'selected'; } ?>>Swaziland</option>
                                <option value='SE' <? if(in_array('SE',$countryarr)){ echo 'selected'; } ?>>Sweden</option>
                                <option value='CH' <? if(in_array('CH',$countryarr)){ echo 'selected'; } ?>>Switzerland</option>
                                <!--<option value='SY' <? if(in_array('SY',$countryarr)){ echo 'selected'; } ?>>Syrian Arab Republic</option>-->
                                <option value='TW' <? if(in_array('TW',$countryarr)){ echo 'selected'; } ?>>Taiwan</option>
                                <option value='TJ' <? if(in_array('TJ',$countryarr)){ echo 'selected'; } ?>>Tajikistan</option>
                                <option value='TZ' <? if(in_array('TZ',$countryarr)){ echo 'selected'; } ?>>Tanzania, United Republic of</option>
                                <option value='TH' <? if(in_array('TH',$countryarr)){ echo 'selected'; } ?>>Thailand</option>
                                <option value='TL' <? if(in_array('TL',$countryarr)){ echo 'selected'; } ?>>Timor-Leste</option>
                                <option value='TG' <? if(in_array('TG',$countryarr)){ echo 'selected'; } ?>>Togo</option>
                                <option value='TK' <? if(in_array('TK',$countryarr)){ echo 'selected'; } ?>>Tokelau</option>
                                <option value='TO' <? if(in_array('TO',$countryarr)){ echo 'selected'; } ?>>Tonga</option>
                                <option value='TT' <? if(in_array('TT',$countryarr)){ echo 'selected'; } ?>>Trinidad and Tobago</option>
                                <option value='TN' <? if(in_array('TN',$countryarr)){ echo 'selected'; } ?>>Tunisia</option>
                                <option value='TR' <? if(in_array('TR',$countryarr)){ echo 'selected'; } ?>>Turkey</option>
                                <option value='TM' <? if(in_array('TM',$countryarr)){ echo 'selected'; } ?>>Turkmenistan</option>
                                <option value='TC' <? if(in_array('TC',$countryarr)){ echo 'selected'; } ?>>Turks and Caicos Islands</option>
                                <option value='TV' <? if(in_array('TV',$countryarr)){ echo 'selected'; } ?>>Tuvalu</option>
                                <option value='UG' <? if(in_array('UG',$countryarr)){ echo 'selected'; } ?>>Uganda</option>
                                <option value='UA' <? if(in_array('UA',$countryarr)){ echo 'selected'; } ?>>Ukraine</option>
                                <option value='AE' <? if(in_array('AE',$countryarr)){ echo 'selected'; } ?>>United Arab Emirates</option>
                                <option value='GB' <? if(in_array('GB',$countryarr)){ echo 'selected'; } ?>>United Kingdom</option>
                                <option value='US' <? if(in_array('US',$countryarr)){ echo 'selected'; } ?>>United States</option>
                                <option value='UM' <? if(in_array('UM',$countryarr)){ echo 'selected'; } ?>>United States Minor Outlying Islands</option>
                                <option value='UY' <? if(in_array('UY',$countryarr)){ echo 'selected'; } ?>>Uruguay</option>
                                <option value='UZ' <? if(in_array('UZ',$countryarr)){ echo 'selected'; } ?>>Uzbekistan</option>
                                <option value='VU' <? if(in_array('VU',$countryarr)){ echo 'selected'; } ?>>Vanuatu</option>
                                <option value='VE' <? if(in_array('VE',$countryarr)){ echo 'selected'; } ?>>Venezuela</option>
                                <option value='VN' <? if(in_array('VN',$countryarr)){ echo 'selected'; } ?>>Vietnam</option>
                                <option value='VG' <? if(in_array('VG',$countryarr)){ echo 'selected'; } ?>>Virgin Islands, British</option>
                                <option value='VI' <? if(in_array('VI',$countryarr)){ echo 'selected'; } ?>>Virgin Islands, U.S.</option>
                                <option value='WF' <? if(in_array('WF',$countryarr)){ echo 'selected'; } ?>>Wallis and Futuna</option>
                                <option value='EH' <? if(in_array('EH',$countryarr)){ echo 'selected'; } ?>>Western Sahara</option>
                                <option value='YE' <? if(in_array('YE',$countryarr)){ echo 'selected'; } ?>>Yemen</option>
                                <option value='ZM' <? if(in_array('ZM',$countryarr)){ echo 'selected'; } ?>>Zambia</option>
                            </select>
                    </div>
                </div>
                </div>
                
                

                <div class="row form-group">
                <div class="col-md-3 cmntext">
                <label>Category of the campaign :</label>
                </div>
                <div class="col-md-8">
                    
                    
                    
                    <div id="cas" >
                    <div class="clearfix" style="margin-bottom:5px;"></div>
                            <select class="select2" name="category[]" id="category" autocomplete=off>

                                <?
                                    while ($categoryRow = mysql_fetch_assoc($catquery)) { echo $categoryRow[categoryname];?>
                                        <option value='<? echo $categoryRow[category_id]; ?>' <? if(in_array($categoryRow[category_id],$categoryarr) || $categoryRow[category_id] == $_GET['category']){ echo 'selected'; } ?>><? echo $categoryRow[categoryname];?></option>
                                <? 
                                   }
                                ?>
                           
                              <!--   <option value='101' <? if(in_array('101',$categoryarr)){ echo 'selected'; } ?>>Dating</option>
                                <option value='102' <? if(in_array('102',$categoryarr)){ echo 'selected'; } ?>>Downloads&Installs</option>
                                <option value='103' <? if(in_array('103',$categoryarr)){ echo 'selected'; } ?>>Ecommerce</option>
                                <option value='104' <? if(in_array('104',$categoryarr)){ echo 'selected'; } ?>>Freebies&Contests</option>
                                <option value='105' <? if(in_array('105',$categoryarr)){ echo 'selected'; } ?>>Gambling</option>
                                <option value='106' <? if(in_array('106',$categoryarr)){ echo 'selected'; } ?>>Hobbies&Interests</option>
                                <option value='107' <? if(in_array('107',$categoryarr)){ echo 'selected'; } ?>>Insurance</option>
                                <option value='108' <? if(in_array('108',$categoryarr)){ echo 'selected'; } ?>>Gaming</option>
                                <option value='109' <? if(in_array('109',$categoryarr)){ echo 'selected'; } ?>>Tech Support</option>
                                <option value='110' <? if(in_array('110',$categoryarr)){ echo 'selected'; } ?>>Training & Education</option>
                                <option value='111' <? if(in_array('111',$categoryarr)){ echo 'selected'; } ?>>Adult</option>
                                <option value='112' <? if(in_array('112',$categoryarr)){ echo 'selected'; } ?>>Other</option> -->
                            <?php 
                            /*
                                <option value='1' <? if(in_array('1',$categoryarr)){ echo 'selected'; } ?>>Adult</option>
                                <option value='2' <? if(in_array('2',$categoryarr)){ echo 'selected'; } ?>>Arts</option>
                                <option value='3' <? if(in_array('3',$categoryarr)){ echo 'selected'; } ?>>Automotive/Auto</option>
                                <option value='4' <? if(in_array('4',$categoryarr)){ echo 'selected'; } ?>>Blog/Chat/Forum</option>
                                <option value='5' <? if(in_array('5',$categoryarr)){ echo 'selected'; } ?>>Business/Finance</option>
                                <option value='7' <? if(in_array('7',$categoryarr)){ echo 'selected'; } ?>>Childrens</option>
                                <option value='8' <? if(in_array('8',$categoryarr)){ echo 'selected'; } ?>>Classifieds</option>
                                <option value='6' <? if(in_array('6',$categoryarr)){ echo 'selected'; } ?>>Computers</option>
                                <option value='9' <? if(in_array('9',$categoryarr)){ echo 'selected'; } ?>>Dating</option>
                                <option value='10' <? if(in_array('10',$categoryarr)){ echo 'selected'; } ?>>Diet/Fitness</option>
                                <option value='15' <? if(in_array('15',$categoryarr)){ echo 'selected'; } ?>>Downloads</option>
                                <option value='11' <? if(in_array('11',$categoryarr)){ echo 'selected'; } ?>>Education</option>
                                <option value='12' <? if(in_array('12',$categoryarr)){ echo 'selected'; } ?>>Entertainment</option>
                                <option value='13' <? if(in_array('13',$categoryarr)){ echo 'selected'; } ?>>Family</option>
                                <option value='14' <? if(in_array('14',$categoryarr)){ echo 'selected'; } ?>>Flowers/Greetings</option>
                                <option value='41' <? if(in_array('41',$categoryarr)){ echo 'selected'; } ?>>Gambling/Casino</option>
                                <option value='16' <? if(in_array('16',$categoryarr)){ echo 'selected'; } ?>>Games</option>
                                <option value='17' <? if(in_array('17',$categoryarr)){ echo 'selected'; } ?>>Health</option>
                                <option value='18' <? if(in_array('18',$categoryarr)){ echo 'selected'; } ?>>Hobbies/Leisure/Special Interests</option>
                                <option value='19' <? if(in_array('19',$categoryarr)){ echo 'selected'; } ?>>Home/Gardening</option>
                                <option value='20' <? if(in_array('20',$categoryarr)){ echo 'selected'; } ?>>Image Sharing/Hosting</option>
                                <option value='21' <? if(in_array('21',$categoryarr)){ echo 'selected'; } ?>>IT/Webmasters</option>
                                <option value='22' <? if(in_array('22',$categoryarr)){ echo 'selected'; } ?>>Men</option>
                                <option value='23' <? if(in_array('23',$categoryarr)){ echo 'selected'; } ?>>Movies</option>
                                <option value='24' <? if(in_array('24',$categoryarr)){ echo 'selected'; } ?>>Music</option>
                                <option value='25' <? if(in_array('25',$categoryarr)){ echo 'selected'; } ?>>News</option>
                                <option value='40' <? if(in_array('40',$categoryarr)){ echo 'selected'; } ?>>Other</option>
                                <option value='26' <? if(in_array('26',$categoryarr)){ echo 'selected'; } ?>>Pets</option>
                                <option value='27' <? if(in_array('27',$categoryarr)){ echo 'selected'; } ?>>Real Estate</option>
                                <option value='28' <? if(in_array('28',$categoryarr)){ echo 'selected'; } ?>>Religion/Spirituality</option>
                                <option value='29' <? if(in_array('29',$categoryarr)){ echo 'selected'; } ?>>Restaurants/Food</option>
                                <option value='30' <? if(in_array('30',$categoryarr)){ echo 'selected'; } ?>>Science/Technology</option>
                                <option value='31' <? if(in_array('31',$categoryarr)){ echo 'selected'; } ?>>Search</option>
                                <option value='32' <? if(in_array('32',$categoryarr)){ echo 'selected'; } ?>>Shopping</option>
                                <option value='33' <? if(in_array('33',$categoryarr)){ echo 'selected'; } ?>>Social Networking</option>
                                <option value='34' <? if(in_array('34',$categoryarr)){ echo 'selected'; } ?>>Sports</option>
                                <option value='35' <? if(in_array('35',$categoryarr)){ echo 'selected'; } ?>>Streaming/Video</option>
                                <option value='36' <? if(in_array('36',$categoryarr)){ echo 'selected'; } ?>>Style/Fashion</option>
                                <option value='37' <? if(in_array('37',$categoryarr)){ echo 'selected'; } ?>>Television</option>
                                <option value='38' <? if(in_array('38',$categoryarr)){ echo 'selected'; } ?>>Travel</option>
                                <option value='39' <? if(in_array('39',$categoryarr)){ echo 'selected'; } ?>>Women</option>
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
                    <input id=ptall type="radio" name="pt" value="all" style="float:left;" <? if($_REQUEST['pt']=='all') { echo 'checked'; } if($_REQUEST['pt']=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('pts').style.display='none';decrminbid(0.30);"/>
                    <label for=ptall style="font-weight:400; margin-right:10px;">
                      All publishers
                    </label>
                    </div>
                     
                    <div class="radio radio-inline radio-success" style="width:60%;">
                    <input id=ptselected type="radio" name="pt" value="selected" style="float:left;" <? if($_REQUEST['pt']=='selected') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('pts').style.display='';incrminbid(0.30);"/>
                    <label for=ptselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD"*/?> >
                      Whitelist publishers &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    </label>
                    <input id=ptselectedexc type="radio" name="pt" value="selectedexec" style="float:left;" <? if($_REQUEST['pt']=='selectedexec') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('pts').style.display='';incrminbid(0.30);"/>
                    <label for=ptselectedexc style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD" */?> >
                      Blacklist publishers
                    </label>
                    </div>
                 
                    <div id="pts" <? if($_REQUEST['pt'] == 'all' || !isset($_REQUEST['pt']) ) { echo 'style="display:none;"'; } ?>>
                    <div class="clearfix" style="margin-bottom:5px;"></div>
                            <select size="3" class="select2" name="publishers[]" id="publishers" multiple autocomplete=off>
                                <?php
                                echo "<pre>";
                                print_r($publishersarr);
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
                                        echo "<pre>";
                                        print_r($row);
                                      echo '<option value="'.$row["publiser_id"].'"';
                                                    if(in_array($row["publiser_id"],$publishersarr)){ echo 'selected'; } 
                                                    echo '>'.$row["publiser_id"].'</option>';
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
                        <input id=ptall type="radio" name="st" value="all" style="float:left;" <? if($_REQUEST['st']=='all') { echo 'checked'; } if($_REQUEST['st']=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('sts').style.display='none';"/>
                        <label for=ptall style="font-weight:400; margin-right:10px;">
                          All publishers subid's
                        </label>
                    </div>
                         
                    <div class="radio radio-inline radio-success" style="width:60%;">
                        <input id=stselected type="radio" name="st" value="selected" style="float:left;" <? if($_REQUEST['st']=='selected') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('sts').style.display='';"/>
                        <label for=stselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD"*/?> >
                          Whitelist publishers subid's &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        </label>
                        <input id=stselectedexc type="radio" name="st" value="selectedexec" style="float:left;" <? if($_REQUEST['st']=='selectedexec') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('sts').style.display='';"/>
                        <label for=stselectedexc style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD" */?> >
                          Blacklist publishers subid's
                        </label>
                          
                         <i class="fa fa-info-circle fa-fw" style="line-height:16px;margin-top: 12px;"  data-toggle="tooltip" title="Format: feedId.subid
                        Enter one entry per line: 
                        1011.test " ></i>
                    </div>
                        
                        <textarea id="sts" name="publisher_subid" <? if($_REQUEST['st'] == 'all' || !isset($_REQUEST['st']) ) { echo 'style="display:none;"'; } ?> data-toggle="tooltip" title="Format: publisherid.subid"><?php if(isset($_REQUEST['publisher_subid'])) { echo $_REQUEST['publisher_subid']; } ?></textarea>
                       
                    </div>  
                </div>
                
                
                
                
                
                <!-- Start Device Type-->
                <div class="row form-group">
                <div class="col-md-3 cmntext">
                <label>Devices :</label>
                </div>
                <div class="col-md-8">
                    
                    <div class="radio radio-inline" style="width:35%">
                    <input id=dvall type="radio" name="dv" value="all" style="float:left;" <? if($_REQUEST['dv']=='all') { echo 'checked'; } if($_REQUEST['dv']=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dvs').style.display='none';decrminbid(0.30);"/>
                    <label for=dvall style="font-weight:400; margin-right:10px;">
                      All devices
                    </label>
                    </div>
                     
                    <div class="radio radio-inline radio-success" style="width:50%">
                    <input id=dvselected type="radio" name="dv" value="selected" style="float:left;" <? if($_REQUEST['dv']=='selected') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dvs').style.display='';incrminbid(0.30);"/>
                    <label for=dvselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Device Type targeting increases the minimum bid by $0.30 USD" */ ?> >
                      Selected devices
                    </label>
                    </div>
                    
                    <div id="dvs" <? if($_REQUEST['dv']!='selected') { echo 'style="display:none;"'; } ?>>
                    <div class="clearfix" style="margin-bottom:5px;"></div>
                            <select class="select2" name="devicetype[]" id="devicetype" multiple autocomplete=off> 


                                <option value="2" <? if(in_array('2',$devicetypearr)){ echo 'selected'; } ?>>Desktop</option>
                                <option value="4" <? if(in_array('4',$devicetypearr)){ echo 'selected'; } ?>>Mobile</option>
                                <option value="5" <? if(in_array('5',$devicetypearr)){ echo 'selected'; } ?>>Tablet</option>
                                <option value="3" <? if(in_array('3',$devicetypearr)){ echo 'selected'; } ?>>TV</option>
                                <option value="6" <? if(in_array('6',$devicetypearr)){ echo 'selected'; } ?>>Console</option>
                                <option value="1" <? if(in_array('1',$devicetypearr)){ echo 'selected'; } ?>>Other</option>

                                <!-- <option value="1" <? if(in_array('1',$devicetypearr)){ echo 'selected'; } ?>>Desktop</option>
                                <option value="2" <? if(in_array('2',$devicetypearr)){ echo 'selected'; } ?>>Mobile</option>
                                <option value="3" <? if(in_array('3',$devicetypearr)){ echo 'selected'; } ?>>Tablet</option>
                                <option value="4" <? if(in_array('4',$devicetypearr)){ echo 'selected'; } ?>>Other</option> -->
                            </select>
                    </div>
                </div>
                </div>
                <!-- End Device Type -->




                <!-- Start Device Brands-->
                <div class="row form-group mobile__brands__row">
                <div class="col-md-3 cmntext">
                <label>Mobile Brands :</label>
                </div>
                <div class="col-md-8">
                    
                    <div class="radio radio-inline" style="width:35%">
                    <input id=dball type="radio" name="db" value="all"  style="float:left;" <? if($_REQUEST['db']=='all') { echo 'checked'; } if($_REQUEST['db']=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dbs').style.display='none';decrminbid(0.30);"/>
                    <label for=dball style="font-weight:400; margin-right:10px;">
                      All brands
                    </label>
                    </div>
                     
                    <div class="radio radio-inline radio-success" style="width:50%">
                    <input id=dbselected type="radio" name="db" value="selected"  style="float:left;" <? if($_REQUEST['db']=='selected') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dbs').style.display='';incrminbid(0.30);"/>
                    <label for=dbselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Device Type targeting increases the minimum bid by $0.30 USD" */ ?> >
                      Selected brands
                    </label>
                    </div>
                    
                    <div id="dbs" <? if($_REQUEST['db']!='selected') { echo 'style="display:none;"'; } ?>>
                    <div class="clearfix" style="margin-bottom:5px;"></div>
                            <select class="select2" name="devicebrand[]" id="devicebrand" multiple autocomplete=off>
                               <?php
                                    $result = mysql_query($dv_sql);
                                    $row_devicetype = "";
                                    while ($row = mysql_fetch_assoc($result)) {
                                        if($row_devicetype != "" && $row_devicetype != $row["devicetype"]){
                                            echo '</optgroup>';
                                        }

                                        if($row_devicetype != $row["devicetype"]){
                                            echo '<optgroup label="'.$row["devicetype"].'">';
                                            $row_devicetype = $row["devicetype"];
                                        }
                                        
                                        echo '<option value="'.$row["id"].'"';
                                        if(in_array($row["id"],$devicebrandarr)){ echo 'selected'; } 
                                        echo '>'.$row["name"].'</option>';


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
                    <input id=brall type="radio" name="br" value="all" style="float:left;" <? if($_REQUEST['br']=='all') { echo 'checked'; } if($_REQUEST['br']=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('brs').style.display='none';decrminbid(0.30);"/>
                    <label for=brall style="font-weight:400; margin-right:10px;">
                      All browsers
                    </label>
                    </div>
                     
                    <div class="radio radio-inline radio-success" style="width:50%">
                    <input id=brselected type="radio" name="br" value="selected" style="float:left;" <? if($_REQUEST['br']=='selected') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('brs').style.display='';incrminbid(0.30);"/>
                    <label for=brselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Browser targeting increases the minimum bid by $0.30 USD" */ ?> >
                      Selected browsers
                    </label>
                    </div>
                    
                    <div id="brs" <? if($_REQUEST['br']!='selected') { echo 'style="display:none;"'; } ?>>
                    <div class="clearfix" style="margin-bottom:5px;"></div>
                    <select class="select2" name="browser[]" id="browser" multiple autocomplete=off>


                        <option value="1" <? if(in_array('1',$browserarr)){ echo 'selected'; } ?>>Chrome</option>
                        <option value="2" <? if(in_array('2',$browserarr)){ echo 'selected'; } ?>>Microsoft Edge</option>
                        <option value="3" <? if(in_array('3',$browserarr)){ echo 'selected'; } ?>>Firefox</option>
                        <option value="4" <? if(in_array('4',$browserarr)){ echo 'selected'; } ?>>Safari</option>
                        <option value="5" <? if(in_array('5',$browserarr)){ echo 'selected'; } ?>>Opera</option>
                        <option value="6" <? if(in_array('6',$browserarr)){ echo 'selected'; } ?>>Samsung Browser</option>
                        <option value="7" <? if(in_array('7',$browserarr)){ echo 'selected'; } ?>>Huawei Browser</option>
                        <option value="8" <? if(in_array('8',$browserarr)){ echo 'selected'; } ?>>UC Browser</option>
                        <option value="9" <? if(in_array('9',$browserarr)){ echo 'selected'; } ?>>Webview</option>
                        <option value="10" <? if(in_array('10',$browserarr)){ echo 'selected'; } ?>>Other</option>


                        <!-- <option value="1" <? if(in_array('1',$browserarr)){ echo 'selected'; } ?>>Internet Explorer</option>
                        <option value="2" <? if(in_array('2',$browserarr)){ echo 'selected'; } ?>>Firefox</option>
                        <option value="3" <? if(in_array('3',$browserarr)){ echo 'selected'; } ?>>Safari</option>
                        <option value="4" <? if(in_array('4',$browserarr)){ echo 'selected'; } ?>>Chrome</option>
                        <option value="5" <? if(in_array('5',$browserarr)){ echo 'selected'; } ?>>Opera</option>
                        <option value="6" <? if(in_array('6',$browserarr)){ echo 'selected'; } ?>>Netscape</option>
                        <option value="7" <? if(in_array('7',$browserarr)){ echo 'selected'; } ?>>Maxthon</option>
                        <option value="8" <? if(in_array('8',$browserarr)){ echo 'selected'; } ?>>Konqueror</option>
                        <option value="11" <? if(in_array('11',$browserarr)){ echo 'selected'; } ?>>Miui</option>
                        <option value="10" <? if(in_array('10',$browserarr)){ echo 'selected'; } ?>>Webview</option>
                        

                        <option value="12" <? if(in_array('12',$browserarr)){ echo 'selected'; } ?>>Microsoft Edge</option>
                        <option value="13" <? if(in_array('13',$browserarr)){ echo 'selected'; } ?>>Chrome Mobile</option>
                        <option value="14" <? if(in_array('14',$browserarr)){ echo 'selected'; } ?>>Mobile Safari</option>
                        <option value="15" <? if(in_array('15',$browserarr)){ echo 'selected'; } ?>>Opera Mobile</option>
                        <option value="16" <? if(in_array('16',$browserarr)){ echo 'selected'; } ?>>Android Browser</option>
                        <option value="17" <? if(in_array('17',$browserarr)){ echo 'selected'; } ?>>Firefox Mobile</option>
                        <option value="18" <? if(in_array('18',$browserarr)){ echo 'selected'; } ?>>NetFront</option>
                        <option value="19" <? if(in_array('19',$browserarr)){ echo 'selected'; } ?>>Samsung Browser</option>

                        <option value="20" <? if(in_array('20',$browserarr)){ echo 'selected'; } ?>>Coc Coc</option>
                        <option value="21" <? if(in_array('21',$browserarr)){ echo 'selected'; } ?>>Amigo</option>
                        <option value="22" <? if(in_array('22',$browserarr)){ echo 'selected'; } ?>>Headless Chrome</option>
                        <option value="23" <? if(in_array('23',$browserarr)){ echo 'selected'; } ?>>Yandex Browser</option>
                        <option value="24" <? if(in_array('24',$browserarr)){ echo 'selected'; } ?>>UC Browser</option>
                        <option value="25" <? if(in_array('25',$browserarr)){ echo 'selected'; } ?>>Vivaldi</option>
                        <option value="26" <? if(in_array('26',$browserarr)){ echo 'selected'; } ?>>IE Mobile</option>
                        <option value="27" <? if(in_array('27',$browserarr)){ echo 'selected'; } ?>>QQ Browser</option>
                        <option value="28" <? if(in_array('28',$browserarr)){ echo 'selected'; } ?>>Sogou Explorer</option>
                        <option value="29" <? if(in_array('29',$browserarr)){ echo 'selected'; } ?>>Avast Secure Browser</option>
                        <option value="30" <? if(in_array('30',$browserarr)){ echo 'selected'; } ?>>Baidu Spark</option>
                        <option value="31" <? if(in_array('31',$browserarr)){ echo 'selected'; } ?>>Liebao</option>
                        <option value="32" <? if(in_array('32',$browserarr)){ echo 'selected'; } ?>>Iron</option>
                        <option value="33" <? if(in_array('33',$browserarr)){ echo 'selected'; } ?>>MIUI Browser</option>
                        <option value="34" <? if(in_array('34',$browserarr)){ echo 'selected'; } ?>>Puffin</option>
                        <option value="35" <? if(in_array('35',$browserarr)){ echo 'selected'; } ?>>Facebook</option>
                        <option value="36" <? if(in_array('36',$browserarr)){ echo 'selected'; } ?>>ADMantX</option>
                        <option value="37" <? if(in_array('37',$browserarr)){ echo 'selected'; } ?>>Microsoft Edge (Chromium)</option>
                        <option value="9" <? if(in_array('9',$browserarr)){ echo 'selected'; } ?>>Other</option> -->
                    </select>
                    </div>
                </div>
                </div>
                
                
                
                
                <div class="row form-group">
                    <div class="col-md-3 cmntext">
                        <label>Operating system :</label>
                    </div>
                    <div class="col-md-8">
                        
                        <div class="radio radio-inline" style="width:35%">
                            <input id=osall type="radio" name="os" value="all" style="float:left;" <? if($_REQUEST['os']=='all') { echo 'checked'; } if($_REQUEST['os']=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('oss').style.display='none';decrminbid(0.30);"/>
                            <label for=osall style="font-weight:400; margin-right:10px;">
                                All operating systems
                            </label>
                        </div>
                         
                        <div class="radio radio-inline radio-success" style="width:50%">
                            <input id=osselected type="radio" name="os" value="selected" style="float:left;" <? if($_REQUEST['os']=='selected') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('oss').style.display='';incrminbid(0.30);"/>
                            <label for=osselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Operating system targeting increases the minimum bid by $0.30 USD" */ ?> >
                              Selected operating systems
                            </label>
                        </div>
                        
                    <div id="oss" <? if($_REQUEST['os']!='selected') { echo 'style="display:none;"'; } ?>>
                        <div class="clearfix" style="margin-bottom:5px;"></div>
                        <select class="select2" name="opsys[]" id="opsys" multiple autocomplete=off>
                            <div class="pc_OS">
                                   <option value="28" class="pc__os" <? if(in_array('28',$opsysarr)){ echo 'selected'; } ?>>Windows</option>
                                <option value="15" class="pc__os" <? if(in_array('15',$opsysarr)){ echo 'selected'; } ?>>Mac OS<z/option>
                                <option value="14" class="pc__os" <? if(in_array('14',$opsysarr)){ echo 'selected'; } ?>>Linux</option>
                                <!-- <option value="4" class="pc__os" <? if(in_array('4',$opsysarr)){ echo 'selected'; } ?>>Ubuntu</option> -->
                                <option value="0" class="pc__os" <? if(in_array('0',$opsysarr)){ echo 'selected'; } ?>>Other PC OS</option>
                            </div>
                            <div class="mb_OS">

                                <option value="13" class="mobile__os" <? if(in_array('13',$opsysarr)){ echo 'selected'; } ?>>iOS</option>
                                <option value="2" class="mobile__os" <? if(in_array('2',$opsysarr)){ echo 'selected'; } ?>>Android</option>
                                <option value="27" class="mobile__os" <? if(in_array('27',$opsysarr)){ echo 'selected'; } ?>>WebOS</option>
                                <option value="8" class="mobile__os" <? if(in_array('8',$opsysarr)){ echo 'selected'; } ?>>ChromeOS</option>
                                <!-- <option value="5" class="mobile__os" <? if(in_array('5',$opsysarr)){ echo 'selected'; } ?>>iOS</option> -->
                            <!-- 
                            <option value="6" class="mobile__os" <? if(in_array('6',$opsysarr)){ echo 'selected'; } ?>>Android</option>
                            <option value="7" class="mobile__os"  <? if(in_array('7',$opsysarr)){ echo 'selected'; } ?>>BlackBerry OS</option>
                            <option value="8" class="mobile__os"  <? if(in_array('8',$opsysarr)){ echo 'selected'; } ?>>Other Mobile OS</option>

                            <option value="10" class="mobile__os" <? if(in_array('10',$opsysarr)){ echo 'selected'; } ?>>iOS Tablet</option>
                            <option value="11" class="mobile__os" <? if(in_array('11',$opsysarr)){ echo 'selected'; } ?>>Android Tablet</option>
                            <option value="12" class="mobile__os" <? if(in_array('12',$opsysarr)){ echo 'selected'; } ?>>Other Tablet OS</option>
                            <option value="13" class="mobile__os" <? if(in_array('13',$opsysarr)){ echo 'selected'; } ?>>PlayStation</option>
                            <option value="14" class="mobile__os" <? if(in_array('14',$opsysarr)){ echo 'selected'; } ?>>Windows Console</option>
                            <option value="15" class="mobile__os" <? if(in_array('15',$opsysarr)){ echo 'selected'; } ?>>Tizen TV</option>
                            <option value="16" class="mobile__os" <? if(in_array('16',$opsysarr)){ echo 'selected'; } ?>>GNU/Linux TV</option>

                            <option value="17" class="mobile__os" <? if(in_array('17',$opsysarr)){ echo 'selected'; } ?>>Windows Tablet</option>
                            <option value="18" class="mobile__os" <? if(in_array('18',$opsysarr)){ echo 'selected'; } ?>>GNU/Linux Desktop</option>
                            <option value="19" class="mobile__os" <? if(in_array('19',$opsysarr)){ echo 'selected'; } ?>>Ubuntu Des ktop</option>-->
                                
                            </div>
                        </select>
                    </div>
                </div>
            </div>


                <!-- DOMAIN TARGETING STARTS HERE -->
                    <div class="row form-group">
                        <div class="col-md-3" align=right>
                            <label>Domain targeting :</label>
                        </div>

                        <div class="col-md-8">
                             <div class="radio radio-inline" style="width:35%">
                            <input id=l type="radio" name="dt" value="all" style="float:left;" <? if($_REQUEST['dt']=='all') { echo 'checked'; } if($_REQUEST['dt']=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dts').style.display='none';"/>
                            <label for=dtall style="font-weight:400; margin-right:10px;">
                              All Domain's
                            </label>
                        </div>
                             
                        <div class="radio radio-inline radio-success" style="width:60%;">
                            <input id=dtselected type="radio" name="dt" value="selected" style="float:left;" <? if($_REQUEST['dt']=='selected') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dts').style.display='';"/>
                            <label for=dtselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD"*/?> >
                              Whitelist Domain's &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            </label>
                            <input id=dtselectedexc type="radio" name="dt" value="selectedexec" style="float:left;" <? if($_REQUEST['dt']=='selectedexec') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dts').style.display='';"/>
                            <label for=dtselectedexc style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD" */?> >
                              Blacklist Domain's
                            </label>
                            <i class="fa fa-info-circle fa-fw" style="line-height:16px;margin-top: 12px;"  data-toggle="tooltip" title="Format: yeesshh.com or www.yeesshh.com Enter one entry per line: yeesshh.com 
                         www.yeesshh.com." ></i> 
                        </div>
                            <textarea id="dts" name="domain_targeted" style="width:100%; <?php if(!$_REQUEST['domain_targeted']){  echo "display: none;";} ?> " data-toggle="tooltip" title="Format: One domain per line (Press Enter to add new domain.)"><?php if(isset($_REQUEST['domain_targeted'])) { echo $_REQUEST['domain_targeted']; } ?></textarea>
                        </div>
                    </div>

                <!-- DOMAIN TARGETING ENDS HERE -->



                <!-- <div class="row form-group">
                    <div class="col-md-3 cmntext">
                        <label>Domain targeting :</label>
                    </div>
                    <div class="col-md-8">
                        
                        <div class="radio radio-inline" style="width:35%">
                            <input id="dtall" type="radio" name="dt" value="all" style="float:left;" <? if($_REQUEST['dt']=='all') { echo 'checked'; } if($_REQUEST['dt']=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dts').style.display='none';"/>
                            <label for="dtall" style="font-weight:400; margin-right:10px;">
                                No domain targeting
                            </label>
                        </div>
                         
                        <div class="radio radio-inline radio-success" style="width:50%">
                            <input id="dtselected" type="radio" name="dt" value="selected" style="float:left;" <? if($_REQUEST['dt']=='selected') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dts').style.display='';"/>
                            <label for="dtselected" style="font-weight:400;margin-left:10px;" data-toggle="tooltip" title="Domain targeting does not modify the minimum bid">
                                Selected domains
                            </label>
                        </div>
                        
                        <div id="dts" <? if($_REQUEST['dt']!='selected') { echo 'style="display:none;"'; } ?>>
                            <div class="clearfix" style="margin-bottom:5px;"></div>
                            <select class="select2" name="domain_targeted[]" id="domain_targeted" multiple autocomplete=off>

                                <?
                                $k = mysql_query("SELECT * FROM `websites` WHERE `status`='Active'");
                                $arr='';
                                while($kr=mysql_fetch_array($k)){
                                $arr .= $kr[domain].",";
                                }
                                $arr = substr($arr,0,-1);
                                $expl = explode(",",$arr);
                                $cn = $expl;
                                
                                foreach($cn as $arv){
                                    if($arv!=''){
                                    if(in_array($arv,$dtarr)){
                                        echo '<option value="'.$arv.'" selected>'.$arv.'</option>';
                                    } else {
                                        echo '<option value="'.$arv.'">'.$arv.'</option>';
                                    }
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div> -->

                
                
                
                <!-- Start Connection Type-->
                <div class="row form-group">
                <div class="col-md-3 cmntext">
                <label>Connection Type :</label>
                </div>
                <div class="col-md-8">
                    
                    <div class="radio radio-inline" style="width:35%">
                    <input id=ctall type="radio" name="ct" value="all" style="float:left;" <? if($_REQUEST['ct']=='all') { echo 'checked'; } if($_REQUEST['ct']=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('cts').style.display='none';decrminbid(0.30);"/>
                    <label for=ctall style="font-weight:400; margin-right:10px;">
                      All devices
                    </label>
                    </div>
                     
                    <div class="radio radio-inline radio-success" style="width:50%">
                    <input id=ctselected type="radio" name="ct" value="selected" style="float:left;" <? if($_REQUEST['ct']=='selected') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('cts').style.display='';incrminbid(0.30);"/>
                    <label for=ctselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Connection Type targeting increases the minimum bid by $0.30 USD" */ ?> >
                      Selected devices
                    </label>
                    </div>
                    
                    <div id="cts" <? if($_REQUEST['ct']!='selected') { echo 'style="display:none;"'; } ?>>
                    <div class="clearfix" style="margin-bottom:5px;"></div>
                            <select class="select2" name="connectiontype[]" id="connectiontype" multiple autocomplete=off>

                                <option value="1" <? if(in_array('1',$connectiontypearr)){ echo 'selected'; } ?>>Wi-Fi</option>
                                <option value="2" <? if(in_array('2',$connectiontypearr)){ echo 'selected'; } ?>>Cellular</option>
                            </select>
                    </div>
                </div>
                </div>
                <!-- End Connection Type -->



                <!-- Start Mobile Carrier-->
                <div class="row form-group mobile__carrier_row">
                <div class="col-md-3 cmntext">
                <label>Mobile Carrier :</label>
                </div>
                <div class="col-md-8">
                    
                    <div class="radio radio-inline" style="width:35%">
                    <input id=mcall type="radio" name="mc" value="all" style="float:left;" <? if($_REQUEST['mc']=='all') { echo 'checked'; } if($_REQUEST['mc']=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('mcs').style.display='none';decrminbid(0.30);"/>
                    <label for=mcall style="font-weight:400; margin-right:10px;">
                      All carriers
                    </label>
                    </div>
                     
                    <div class="radio radio-inline radio-success" style="width:50%">
                    <input id=mcselected type="radio" name="mc" value="selected" style="float:left;" <? if($_REQUEST['mc']=='selected') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('mcs').style.display='';incrminbid(0.30);"/>
                    <label for=mcselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Connection Type targeting increases the minimum bid by $0.30 USD" */ ?> >
                      Selected carriers
                    </label>
                    </div>
                    
                    <div id="mcs" <? if($_REQUEST['mc']!='selected') { echo 'style="display:none;"'; } ?>>
                    <div class="clearfix" style="margin-bottom:5px;"></div>
                            <?php /* <option value="1" <? if(in_array('1',$connectiontypearr)){ echo 'selected'; } ?>>Wi-Fi</option> */ ?>
                            <label for="filter">Search</label>
                            <input id='filter' class='k-textbox'/>
                            <div id="mobilecarrier_view"></div>
                            <input type="hidden" name="mobilecarrier" id="mobilecarrier">

                    </div>
                </div>
                </div>
                <!-- End Mobile Carrier -->





                <div class="row form-group">
                <div class="col-md-3 cmntext">
                <label style="line-height:16px;">Bid per thousand impressions :</label>
                </div>
                <!--
                <div class="col-md-3">
                  <div class="input-group">
                    <span class="input-group-addon" style="background:#eee;">$</span>
                    <input type="text" class="form-control" name="minbid" id="minbid" value="<?=$_REQUEST['minbid']==''?'0.50':htmlspecialchars($_REQUEST['minbid'],ENT_QUOTES);?>" readonly
                     autocomplete="off"><span class="input-group-addon">USD</span>
                  </div>
                </div>
                -->
                <div class="col-md-3">
                  <div class="input-group" data-toggle="tooltip" title="Maximum bid must be equal or above the minimum bid.">
                    <span class="input-group-addon">$</span>
                    <input type="text" class="form-control" name="maxbid" id="maxbid" value="<?=$_REQUEST['maxbid']==''?'0.10':htmlspecialchars($_REQUEST['maxbid'],ENT_QUOTES);?>" autocomplete="off"><span class="input-group-addon">USD</span>
                  </div>
                </div>
                <div class="clicklink col-md-3">
                    <i class="fa fa-info-circle fa-fw"></i><a target="_blank" href="https://www.yeesshh.com/volumes-and-bids-mobile/">click here to see recommended bid</a>
                </div>
                
                </div>




                <div class="row form-group">
                <div class="col-md-3 cmntext">
                <label style="line-height:16px;">Campaign budget :</label>
                </div>
                <div class="col-md-3">
                  <div class="input-group" data-toggle="tooltip" title="You can enter any budget above $1.00 USD as long as it's equal or above the Maximimum bid.">
                    <span class="input-group-addon">$</span>
                    <input type="text" class="form-control" name="budget" id="budget" autocomplete="off" value="<?=htmlspecialchars($_REQUEST['budget'],ENT_QUOTES);?>">
                    <span class="input-group-addon">USD</span>
                  </div>
                </div>
                </div>



                
                
                <div class="row form-group">
                <div class="col-md-3 cmntext">
                <label>Day parting :</label>
                </div>
                <div class="col-md-9">
                    <div class="table-responsive">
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
                            <td><input type="checkbox" id="dh-1-0" name="dayparting[]" value="1-0" <? if(in_array('1-0',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-0" name="dh-1-0_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-1" name="dayparting[]" value="1-1" <? if(in_array('1-1',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-1" name="dh-1-1_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-2" name="dayparting[]" value="1-2" <? if(in_array('1-2',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-2" name="dh-1-2_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-3" name="dayparting[]" value="1-3" <? if(in_array('1-3',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-3" name="dh-1-3_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-4" name="dayparting[]" value="1-4" <? if(in_array('1-4',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-4" name="dh-1-4_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-5" name="dayparting[]" value="1-5" <? if(in_array('1-5',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-5" name="dh-1-5_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-6" name="dayparting[]" value="1-6" <? if(in_array('1-6',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-6" name="dh-1-6_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-7" name="dayparting[]" value="1-7" <? if(in_array('1-7',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-7" name="dh-1-7_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-8" name="dayparting[]" value="1-8" <? if(in_array('1-8',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-8" name="dh-1-8_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-9" name="dayparting[]" value="1-9" <? if(in_array('1-9',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-9" name="dh-1-9_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-10" name="dayparting[]" value="1-10" <? if(in_array('1-10',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-10" name="dh-1-10_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-11" name="dayparting[]" value="1-11" <? if(in_array('1-11',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-11" name="dh-1-11_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-12" name="dayparting[]" value="1-12" <? if(in_array('1-12',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-12" name="dh-1-12_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-13" name="dayparting[]" value="1-13" <? if(in_array('1-13',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-13" name="dh-1-13_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-14" name="dayparting[]" value="1-14" <? if(in_array('1-14',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-14" name="dh-1-14_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-15" name="dayparting[]" value="1-15" <? if(in_array('1-15',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-15" name="dh-1-15_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-16" name="dayparting[]" value="1-16" <? if(in_array('1-16',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-16" name="dh-1-16_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-17" name="dayparting[]" value="1-17" <? if(in_array('1-17',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-17" name="dh-1-17_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-18" name="dayparting[]" value="1-18" <? if(in_array('1-18',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-18" name="dh-1-18_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-19" name="dayparting[]" value="1-19" <? if(in_array('1-19',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-19" name="dh-1-19_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-20" name="dayparting[]" value="1-20" <? if(in_array('1-20',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-20" name="dh-1-20_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-21" name="dayparting[]" value="1-21" <? if(in_array('1-21',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-21" name="dh-1-21_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-22" name="dayparting[]" value="1-22" <? if(in_array('1-22',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-22" name="dh-1-22_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-1-23" name="dayparting[]" value="1-23" <? if(in_array('1-23',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-23" name="dh-1-23_lbl" class="css-label med elegant"></label></td>
                        </tr>
                        <tr>
                            <td>Tuesday&nbsp;&nbsp;</td>
                            <td><input type="checkbox" id="dh-2-0" name="dayparting[]" value="2-0" <? if(in_array('2-0',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-0" name="dh-2-0_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-1" name="dayparting[]" value="2-1" <? if(in_array('2-1',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-1" name="dh-2-1_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-2" name="dayparting[]" value="2-2" <? if(in_array('2-2',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-2" name="dh-2-2_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-3" name="dayparting[]" value="2-3" <? if(in_array('2-3',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-3" name="dh-2-3_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-4" name="dayparting[]" value="2-4" <? if(in_array('2-4',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-4" name="dh-2-4_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-5" name="dayparting[]" value="2-5" <? if(in_array('2-5',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-5" name="dh-2-5_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-6" name="dayparting[]" value="2-6" <? if(in_array('2-6',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-6" name="dh-2-6_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-7" name="dayparting[]" value="2-7" <? if(in_array('2-7',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-7" name="dh-2-7_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-8" name="dayparting[]" value="2-8" <? if(in_array('2-8',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-8" name="dh-2-8_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-9" name="dayparting[]" value="2-9" <? if(in_array('2-9',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-9" name="dh-2-9_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-10" name="dayparting[]" value="2-10" <? if(in_array('2-10',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-10" name="dh-2-10_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-11" name="dayparting[]" value="2-11" <? if(in_array('2-11',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-11" name="dh-2-11_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-12" name="dayparting[]" value="2-12" <? if(in_array('2-12',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-12" name="dh-2-12_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-13" name="dayparting[]" value="2-13" <? if(in_array('2-13',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-13" name="dh-2-13_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-14" name="dayparting[]" value="2-14" <? if(in_array('2-14',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-14" name="dh-2-14_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-15" name="dayparting[]" value="2-15" <? if(in_array('2-15',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-15" name="dh-2-15_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-16" name="dayparting[]" value="2-16" <? if(in_array('2-16',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-16" name="dh-2-16_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-17" name="dayparting[]" value="2-17" <? if(in_array('2-17',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-17" name="dh-2-17_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-18" name="dayparting[]" value="2-18" <? if(in_array('2-18',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-18" name="dh-2-18_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-19" name="dayparting[]" value="2-19" <? if(in_array('2-19',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-19" name="dh-2-19_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-20" name="dayparting[]" value="2-20" <? if(in_array('2-20',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-20" name="dh-2-20_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-21" name="dayparting[]" value="2-21" <? if(in_array('2-21',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-21" name="dh-2-21_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-22" name="dayparting[]" value="2-22" <? if(in_array('2-22',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-22" name="dh-2-22_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-2-23" name="dayparting[]" value="2-23" <? if(in_array('2-23',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-23" name="dh-2-23_lbl" class="css-label med elegant"></label></td>
                        </tr>
                        <tr>
                            <td>Wednesday&nbsp;&nbsp;</td>
                            <td><input type="checkbox" id="dh-3-0" name="dayparting[]" value="3-0" <? if(in_array('3-0',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-0" name="dh-3-0_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-1" name="dayparting[]" value="3-1" <? if(in_array('3-1',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-1" name="dh-3-1_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-2" name="dayparting[]" value="3-2" <? if(in_array('3-2',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-2" name="dh-3-2_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-3" name="dayparting[]" value="3-3" <? if(in_array('3-3',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-3" name="dh-3-3_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-4" name="dayparting[]" value="3-4" <? if(in_array('3-4',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-4" name="dh-3-4_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-5" name="dayparting[]" value="3-5" <? if(in_array('3-5',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-5" name="dh-3-5_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-6" name="dayparting[]" value="3-6" <? if(in_array('3-6',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-6" name="dh-3-6_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-7" name="dayparting[]" value="3-7" <? if(in_array('3-7',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-7" name="dh-3-7_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-8" name="dayparting[]" value="3-8" <? if(in_array('3-8',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-8" name="dh-3-8_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-9" name="dayparting[]" value="3-9" <? if(in_array('3-9',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-9" name="dh-3-9_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-10" name="dayparting[]" value="3-10" <? if(in_array('3-10',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-10" name="dh-3-10_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-11" name="dayparting[]" value="3-11" <? if(in_array('3-11',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-11" name="dh-3-11_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-12" name="dayparting[]" value="3-12" <? if(in_array('3-12',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-12" name="dh-3-12_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-13" name="dayparting[]" value="3-13" <? if(in_array('3-13',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-13" name="dh-3-13_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-14" name="dayparting[]" value="3-14" <? if(in_array('3-14',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-14" name="dh-3-14_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-15" name="dayparting[]" value="3-15" <? if(in_array('3-15',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-15" name="dh-3-15_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-16" name="dayparting[]" value="3-16" <? if(in_array('3-16',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-16" name="dh-3-16_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-17" name="dayparting[]" value="3-17" <? if(in_array('3-17',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-17" name="dh-3-17_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-18" name="dayparting[]" value="3-18" <? if(in_array('3-18',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-18" name="dh-3-18_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-19" name="dayparting[]" value="3-19" <? if(in_array('3-19',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-19" name="dh-3-19_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-20" name="dayparting[]" value="3-20" <? if(in_array('3-20',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-20" name="dh-3-20_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-21" name="dayparting[]" value="3-21" <? if(in_array('3-21',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-21" name="dh-3-21_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-22" name="dayparting[]" value="3-22" <? if(in_array('3-22',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-22" name="dh-3-22_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-3-23" name="dayparting[]" value="3-23" <? if(in_array('3-23',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-23" name="dh-3-23_lbl" class="css-label med elegant"></label></td>
                        </tr>
                        <tr>
                            <td>Thursday&nbsp;&nbsp;</td>
                            <td><input type="checkbox" id="dh-4-0" name="dayparting[]" value="4-0" <? if(in_array('4-0',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-0" name="dh-4-0_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-1" name="dayparting[]" value="4-1" <? if(in_array('4-1',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-1" name="dh-4-1_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-2" name="dayparting[]" value="4-2" <? if(in_array('4-2',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-2" name="dh-4-2_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-3" name="dayparting[]" value="4-3" <? if(in_array('4-3',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-3" name="dh-4-3_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-4" name="dayparting[]" value="4-4" <? if(in_array('4-4',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-4" name="dh-4-4_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-5" name="dayparting[]" value="4-5" <? if(in_array('4-5',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-5" name="dh-4-5_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-6" name="dayparting[]" value="4-6" <? if(in_array('4-6',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-6" name="dh-4-6_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-7" name="dayparting[]" value="4-7" <? if(in_array('4-7',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-7" name="dh-4-7_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-8" name="dayparting[]" value="4-8" <? if(in_array('4-8',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-8" name="dh-4-8_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-9" name="dayparting[]" value="4-9" <? if(in_array('4-9',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-9" name="dh-4-9_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-10" name="dayparting[]" value="4-10" <? if(in_array('4-10',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-10" name="dh-4-10_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-11" name="dayparting[]" value="4-11" <? if(in_array('4-11',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-11" name="dh-4-11_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-12" name="dayparting[]" value="4-12" <? if(in_array('4-12',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-12" name="dh-4-12_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-13" name="dayparting[]" value="4-13" <? if(in_array('4-13',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-13" name="dh-4-13_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-14" name="dayparting[]" value="4-14" <? if(in_array('4-14',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-14" name="dh-4-14_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-15" name="dayparting[]" value="4-15" <? if(in_array('4-15',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-15" name="dh-4-15_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-16" name="dayparting[]" value="4-16" <? if(in_array('4-16',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-16" name="dh-4-16_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-17" name="dayparting[]" value="4-17" <? if(in_array('4-17',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-17" name="dh-4-17_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-18" name="dayparting[]" value="4-18" <? if(in_array('4-18',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-18" name="dh-4-18_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-19" name="dayparting[]" value="4-19" <? if(in_array('4-19',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-19" name="dh-4-19_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-20" name="dayparting[]" value="4-20" <? if(in_array('4-20',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-20" name="dh-4-20_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-21" name="dayparting[]" value="4-21" <? if(in_array('4-21',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-21" name="dh-4-21_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-22" name="dayparting[]" value="4-22" <? if(in_array('4-22',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-22" name="dh-4-22_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-4-23" name="dayparting[]" value="4-23" <? if(in_array('4-23',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-23" name="dh-4-23_lbl" class="css-label med elegant"></label></td>
                        </tr>
                        <tr>
                            <td>Friday&nbsp;&nbsp;</td>
                            <td><input type="checkbox" id="dh-5-0" name="dayparting[]" value="5-0" <? if(in_array('5-0',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-0" name="dh-5-0_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-1" name="dayparting[]" value="5-1" <? if(in_array('5-1',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-1" name="dh-5-1_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-2" name="dayparting[]" value="5-2" <? if(in_array('5-2',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-2" name="dh-5-2_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-3" name="dayparting[]" value="5-3" <? if(in_array('5-3',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-3" name="dh-5-3_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-4" name="dayparting[]" value="5-4" <? if(in_array('5-4',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-4" name="dh-5-4_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-5" name="dayparting[]" value="5-5" <? if(in_array('5-5',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-5" name="dh-5-5_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-6" name="dayparting[]" value="5-6" <? if(in_array('5-6',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-6" name="dh-5-6_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-7" name="dayparting[]" value="5-7" <? if(in_array('5-7',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-7" name="dh-5-7_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-8" name="dayparting[]" value="5-8" <? if(in_array('5-8',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-8" name="dh-5-8_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-9" name="dayparting[]" value="5-9" <? if(in_array('5-9',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-9" name="dh-5-9_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-10" name="dayparting[]" value="5-10" <? if(in_array('5-10',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-10" name="dh-5-10_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-11" name="dayparting[]" value="5-11" <? if(in_array('5-11',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-11" name="dh-5-11_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-12" name="dayparting[]" value="5-12" <? if(in_array('5-12',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-12" name="dh-5-12_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-13" name="dayparting[]" value="5-13" <? if(in_array('5-13',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-13" name="dh-5-13_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-14" name="dayparting[]" value="5-14" <? if(in_array('5-14',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-14" name="dh-5-14_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-15" name="dayparting[]" value="5-15" <? if(in_array('5-15',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-15" name="dh-5-15_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-16" name="dayparting[]" value="5-16" <? if(in_array('5-16',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-16" name="dh-5-16_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-17" name="dayparting[]" value="5-17" <? if(in_array('5-17',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-17" name="dh-5-17_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-18" name="dayparting[]" value="5-18" <? if(in_array('5-18',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-18" name="dh-5-18_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-19" name="dayparting[]" value="5-19" <? if(in_array('5-19',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-19" name="dh-5-19_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-20" name="dayparting[]" value="5-20" <? if(in_array('5-20',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-20" name="dh-5-20_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-21" name="dayparting[]" value="5-21" <? if(in_array('5-21',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-21" name="dh-5-21_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-22" name="dayparting[]" value="5-22" <? if(in_array('5-22',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-22" name="dh-5-22_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-5-23" name="dayparting[]" value="5-23" <? if(in_array('5-23',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-23" name="dh-5-23_lbl" class="css-label med elegant"></label></td>
                        </tr>
                        <tr>
                            <td>Saturday&nbsp;&nbsp;</td>
                            <td><input type="checkbox" id="dh-6-0" name="dayparting[]" value="6-0" <? if(in_array('6-0',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-0" name="dh-6-0_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-1" name="dayparting[]" value="6-1" <? if(in_array('6-1',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-1" name="dh-6-1_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-2" name="dayparting[]" value="6-2" <? if(in_array('6-2',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-2" name="dh-6-2_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-3" name="dayparting[]" value="6-3" <? if(in_array('6-3',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-3" name="dh-6-3_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-4" name="dayparting[]" value="6-4" <? if(in_array('6-4',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-4" name="dh-6-4_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-5" name="dayparting[]" value="6-5" <? if(in_array('6-5',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-5" name="dh-6-5_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-6" name="dayparting[]" value="6-6" <? if(in_array('6-6',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-6" name="dh-6-6_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-7" name="dayparting[]" value="6-7" <? if(in_array('6-7',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-7" name="dh-6-7_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-8" name="dayparting[]" value="6-8" <? if(in_array('6-8',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-8" name="dh-6-8_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-9" name="dayparting[]" value="6-9" <? if(in_array('6-9',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-9" name="dh-6-9_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-10" name="dayparting[]" value="6-10" <? if(in_array('6-10',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-10" name="dh-6-10_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-11" name="dayparting[]" value="6-11" <? if(in_array('6-11',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-11" name="dh-6-11_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-12" name="dayparting[]" value="6-12" <? if(in_array('6-12',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-12" name="dh-6-12_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-13" name="dayparting[]" value="6-13" <? if(in_array('6-13',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-13" name="dh-6-13_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-14" name="dayparting[]" value="6-14" <? if(in_array('6-14',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-14" name="dh-6-14_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-15" name="dayparting[]" value="6-15" <? if(in_array('6-15',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-15" name="dh-6-15_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-16" name="dayparting[]" value="6-16" <? if(in_array('6-16',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-16" name="dh-6-16_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-17" name="dayparting[]" value="6-17" <? if(in_array('6-17',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-17" name="dh-6-17_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-18" name="dayparting[]" value="6-18" <? if(in_array('6-18',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-18" name="dh-6-18_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-19" name="dayparting[]" value="6-19" <? if(in_array('6-19',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-19" name="dh-6-19_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-20" name="dayparting[]" value="6-20" <? if(in_array('6-20',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-20" name="dh-6-20_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-21" name="dayparting[]" value="6-21" <? if(in_array('6-21',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-21" name="dh-6-21_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-22" name="dayparting[]" value="6-22" <? if(in_array('6-22',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-22" name="dh-6-22_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-6-23" name="dayparting[]" value="6-23" <? if(in_array('6-23',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-23" name="dh-6-23_lbl" class="css-label med elegant"></label></td>
                        </tr>
                        <tr>
                            <td>Sunday&nbsp;&nbsp;</td>
                            <td><input type="checkbox" id="dh-7-0" name="dayparting[]" value="7-0" <? if(in_array('7-0',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-0" name="dh-7-0_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-1" name="dayparting[]" value="7-1" <? if(in_array('7-1',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-1" name="dh-7-1_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-2" name="dayparting[]" value="7-2" <? if(in_array('7-2',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-2" name="dh-7-2_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-3" name="dayparting[]" value="7-3" <? if(in_array('7-3',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-3" name="dh-7-3_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-4" name="dayparting[]" value="7-4" <? if(in_array('7-4',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-4" name="dh-7-4_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-5" name="dayparting[]" value="7-5" <? if(in_array('7-5',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-5" name="dh-7-5_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-6" name="dayparting[]" value="7-6" <? if(in_array('7-6',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-6" name="dh-7-6_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-7" name="dayparting[]" value="7-7" <? if(in_array('7-7',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-7" name="dh-7-7_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-8" name="dayparting[]" value="7-8" <? if(in_array('7-8',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-8" name="dh-7-8_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-9" name="dayparting[]" value="7-9" <? if(in_array('7-9',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-9" name="dh-7-9_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-10" name="dayparting[]" value="7-10" <? if(in_array('7-10',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-10" name="dh-7-10_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-11" name="dayparting[]" value="7-11" <? if(in_array('7-11',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-11" name="dh-7-11_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-12" name="dayparting[]" value="7-12" <? if(in_array('7-12',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-12" name="dh-7-12_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-13" name="dayparting[]" value="7-13" <? if(in_array('7-13',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-13" name="dh-7-13_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-14" name="dayparting[]" value="7-14" <? if(in_array('7-14',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-14" name="dh-7-14_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-15" name="dayparting[]" value="7-15" <? if(in_array('7-15',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-15" name="dh-7-15_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-16" name="dayparting[]" value="7-16" <? if(in_array('7-16',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-16" name="dh-7-16_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-17" name="dayparting[]" value="7-17" <? if(in_array('7-17',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-17" name="dh-7-17_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-18" name="dayparting[]" value="7-18" <? if(in_array('7-18',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-18" name="dh-7-18_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-19" name="dayparting[]" value="7-19" <? if(in_array('7-19',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-19" name="dh-7-19_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-20" name="dayparting[]" value="7-20" <? if(in_array('7-20',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-20" name="dh-7-20_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-21" name="dayparting[]" value="7-21" <? if(in_array('7-21',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-21" name="dh-7-21_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-22" name="dayparting[]" value="7-22" <? if(in_array('7-22',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-22" name="dh-7-22_lbl" class="css-label med elegant"></label></td>
                            <td><input type="checkbox" id="dh-7-23" name="dayparting[]" value="7-23" <? if(in_array('7-23',$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-23" name="dh-7-23_lbl" class="css-label med elegant"></label></td>
                        </tr>
                    </table>
                </div>
                </div>
                </div>
                <div class="row form-group">
                <div class="col-md-3 cmntext">
                <label>Delivery speed :</label>
                </div>
                <div class="col-md-8">
                    
                    <div class="radio radio-inline" style="width:35%">
                    <input id="dspeedasap" type="radio" name="dspeed" value="asap" style="float:left;" <? if($_REQUEST['dspeed']=='asap') { echo 'checked'; } if($_REQUEST['dspeed']=='') { echo 'checked'; } ?> />
                    <label for="dspeedasap" style="font-weight:400; margin-right:10px;">
                      A.S.A.P.
                    </label>
                    </div>
                     
                    <div class="radio radio-inline" style="width:50%">
                    <input id="dspeedasapeven" type="radio" name="dspeed" value="even" style="float:left;" <? if($_REQUEST['dspeed']=='even') { echo 'checked'; } ?> autocomplete=off/>
                    <label for="dspeedasapeven" style="font-weight:400;margin-left:10px;">
                      Even delivery
                    </label>
                    </div>
                    
                </div>
                </div>



                <div class="row form-group">
                    <div class="col-md-3 cmntext">
                        <label style="line-height:16px;">Daily limit :</label>
                    </div>
                    <div class="col-md-4">                  
                        <div class="radio radio-inline">
                            <input  type="radio" id = "dailyLimitNone" name="dlimit" value="1" style="float:left;"  <?php  echo $dlimit1 ;     ?>  >
                            <label for="dailyLimitNone" style="font-weight:400; margin-right:10px;">None</label>
                        </div>
                        <div class="radio radio-inline">
                            <input  type="radio" name="dlimit" id = "dailyLimitImpression"  value="2" style="float:left;" <?php  echo $dlimit2 ;     ?> >
                            <label for="dailyLimitImpression" style="font-weight:400; margin-right:10px;">Impression Capping</label>
                        </div>
                        <div class="radio radio-inline">
                            <input type="radio" name="dlimit" id = "dailyLimitCapping"  value="3" style="float:left;" <?php  echo $dlimit3 ;     ?>  >
                            <label for="dailyLimitCapping" style="font-weight:400; margin-right:10px;">$ Capping</label>
                        </div>
                        <div class="input-group" id= "dailyLimit" data-toggle="tooltip" title="Maximum amount of impressions per day." style="margin: 12px 0 0;">
                            <input type="text" class="form-control" name="daily_limit" id="daily_limit" value="<?=htmlspecialchars($_REQUEST['daily_limit'],ENT_QUOTES);?>" autocomplete="off">
                        </div>
                    </div>
                </div>

                <div class="row form-group ">
                    <div class="col-md-3 cmntext">
                        <label style="line-height:16px;margin-top: 12px;">Blacklisting enabled:</label>
                    </div>
                    <div class="col-md-4">                  
                        <div class="radio radio-inline"  >
                            <input  type="radio"  id = "blacklistingYes"  onclick="handleClick(this);" name="blacklisting" class="blacklisting" value="1" style="float:left;"  <?php  echo $blacklistingYes ; ?>  >
                            <label for="blacklistingYes" style="font-weight:400; margin-right:10px;">Yes</label>
                        </div>
                        <div class="radio radio-inline"  >
                            <input  type="radio" name="blacklisting" id = "blacklisting"  onclick="handleClick(this);" class="blacklisting" value="0" style="float:left;" <?php  echo $blacklistingNo ;  ?>  >
                            <label for="blacklistingNone" style="font-weight:400; margin-right:10px;">No</label>
                        </div>
                        <i class="fa fa-info-circle fa-fw" style="line-height:16px;margin-top: 12px;"  data-toggle="tooltip" title="   The system will automatically stop sending traffic from any source (publishersubid) which does not convert within the specified “max impressions”." ></i>
                        <div class="input-group" id= "blacklistingNumber" data-toggle="tooltip" title="Maximum amount of impressions per day." style="margin: 12px 0 0;">
                            <label for="blacklisting_value">Max impressions</label>
                            <input type="text" class="form-control" name="blacklisting_value" id="blacklisting_value" value="<?=htmlspecialchars($_REQUEST['blacklisting_value'],ENT_QUOTES);?>" autocomplete="off">
                        </div>
                    </div>
                </div>

            <div class="row form-group">
                <div class="col-md-3 cmntext">
                <label style="line-height:16px;">Frequency :</label>
                </div>
                <div class="col-md-6">
                  <div class="input-group" data-toggle="tooltip" title="Maximum clicks / visitor. 0 = no limit.">
                    <input type="number" min=0 class="form-control" name="frequency" id="frequency" value="<?=htmlspecialchars($_REQUEST['frequency']==""?"5":$_REQUEST['frequency'],ENT_QUOTES);?>" autocomplete="off">
                    <span class="input-group-addon">per</span>
                    <select name="frequencyperiod" id="frequencyperiod" class="form-control">
                        <option <?=htmlspecialchars($_REQUEST['frequencyperiod']=="Minute"?"selected":"",ENT_QUOTES);?> >Minute</option>
                        <option <?=htmlspecialchars($_REQUEST['frequencyperiod']=="Hour"?"selected":"",ENT_QUOTES);?> >Hour</option>
                        <option <?=htmlspecialchars($_REQUEST['frequencyperiod']=="Day"||$_REQUEST['frequencyperiod']==""?"selected":"",ENT_QUOTES);?> >Day</option>
                    </select>
                  </div>
                </div>
                </div>


   
                <div class="row form-group">
                <div class="col-md-3 cmntext">
                <label>Allow adult traffic :</label>
                </div>
                <div class="col-md-3">
                     <?php if($_GET['adult_traffic'] == 'yes'){
                             $allow_adult = 1;
                             }else{
                                $allow_adult = 0; 
                             }
                     ?>
                        <select name="allow_adult" id="allow_adult" class="form-control">
                        <option value='0' <? if($allow_adult=='0'){ echo 'selected'; } ?>>No</option><option value='1' <? if($allow_adult=='1'){ echo 'selected'; } ?>>Yes</option>
                        </select>
                </div>
                </div>
   
                <div class="row form-group">
                <div class="col-md-3 cmntext">
                <label>Adult related campaign :</label>
                </div>
                <div class="col-md-3">
                        <select name="adult_content" id="adult_content" class="form-control">
                        <option value='0' <? if($adult_content=='0'){ echo 'selected'; } ?>>No</option><option value='1' <? if($adult_content=='1'){ echo 'selected'; } ?>>Yes</option>
                        </select>
                </div>
                <div class="col-md-6 cmpgnrlted">
                If your campaign has adult related content please select the "Yes" option. Failing to do so if your campaign contains adult related content will lead to your account termination.
                </div>
                </div>

                
                </div>
                <div class="box-footer" align=right>
                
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
            Copyright protected &copy; 2010-<?=date("Y");?> <b>YEESSHH Ltd.</b> All rights reserved.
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
    <link href="plugins/iCheck/all.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <link rel="stylesheet" href="css/common.min.css" />
    <link rel="stylesheet" href="css/default.min.css" />
    <link rel="stylesheet" href="css/default.mobile.min.css" />
    <script src="js/all.min.js"></script>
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

    

    function handleClick(myRadio) {
        if(myRadio.value == 0){
            $('#blacklistingNumber').hide();
            // $('#blacklistingNumber').addClass('disabledDiv');
            $('#blacklisting_value').val('');
        }else{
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

    $("#category").on('change', function(e) {
            // Access to full data
            var obj =$(this).val();
           
            //var test =$("this").find(":selected").data("id");
       
            var selectedCategories =  [];
            selectedCategories.push(obj);
            //for (var i = $(this).select2('data').length -1 ; i >= 0; i--) {
               //  alert(i);
             // console.log("VAL OF " +i+ " = ",$(this).select2('data')[i]);
              //selectedCategories.push($(this).select2('data')[i].id);
           // }

           //return false;
          /* alert('here');
           alert(selectedCategories);
           console.log(selectedCategories);*/

          $.ajax('/ajax_get_publisher_by_categories.php', {
              type: 'POST',  // http method
              data: { categories: selectedCategories },  // data to submit
              success: function (data, status, xhr) {
                  console.log('success',data);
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
        $.each( tags, function( i, val ) {
            if(val.id == 2){
                showCarrier = true;
            }
        });

        if(showCarrier == true){
            // $('.mobile__carrier_row').show();
            $('.mobile__carrier_row').removeClass("disabledDiv");
        }else{

            $('.mobile__carrier_row').addClass("disabledDiv");
            // $('.mobile__carrier_row').hide();
        }

     });


    // var $devicetype = $("#devicetype");
    // $devicetype.select2();

    //     $('.mobile__brands__row').hide();
    //     $devicetype.on("change", function (e) { 

    //     var tags = $devicetype.select2('data');
    //     var showBrands = false;
    //     var mobileOS = false;
    //     var pcOS = false;
    //     $.each( tags, function( i, val ) {

    //         if(val.id == 2 || val.id == 3){ //MOBILE AND TABLET
    //             showBrands = true;
    //             mobileOS = true;
    //         }
    //         if(val.id == 1){ //MOBILE AND TABLET
    //             pcOS = true;
    //         }
    //     });


        // if(pcOS == true && mobileOS == false){

           
        //     $(".mobile__os").addClass('hidden');
        //     $(".pc__os").removeClass('hidden');
            
        // }
        // if(mobileOS == true && pcOS == false){
             
        //     $(".mobile__os").removeClass('hidden');
        //     $(".pc__os").addClass('hidden');
        // }
        // if(mobileOS == true && pcOS == true){
                      
        //     $(".mobile__os").removeClass('hidden');
        //     $(".pc__os").removeClass('hidden');
        // }

        // if(mobileOS == false && pcOS == false){
        //                 // alert("BOTH");
        //     $(".mobile__os").removeClass('hidden');
        //     $(".pc__os").removeClass('hidden');
        // }




/*
        if(showBrands == true){
            $('.mobile__brands__row').show();
        }else{
            $('.mobile__brands__row').hide();
        }

     });*/

    $('#dailyLimit').addClass("disabledDiv");
    
    if($('#dailyLimitNone').is(':checked')) { 
        $('#dailyLimit').addClass("disabledDiv");
        $('#daily_limit').val(''); 
    }
    if($('#dailyLimitImpression').is(':checked')) {
      $('#dailyLimit').removeClass("disabledDiv");
    }
     if($('#dailyLimitCapping').is(':checked')) {  $('#dailyLimit').removeClass("disabledDiv"); }

    $('#dailyLimitNone').on('click',function(){
        $('#dailyLimit').addClass("disabledDiv");
        $('#daily_limit').val('');
    });
    $('#dailyLimitImpression').on('click',function(){
        $('#dailyLimit').removeClass("disabledDiv");
    });

    $('#dailyLimitCapping').on('click',function(){
        $('#dailyLimit').removeClass("disabledDiv");
    }); 


    function f1(el) {
        var val = el.value;
        return val.slice(0, el.selectionStart).length;
    }



    $('.macro').on('click',function(){
        var val = $(this).data('value');
        var url = $('#url').val();
        var position = f1(document.getElementById('url'));
        var output = url.substr(0, position) +val + url.substr(position);
        $('#url').val(output);
      
       
    })



    $(function(){

        if($('#blacklisting:checked').val() == 0){
            $('#blacklistingNumber').hide();
            // $('#blacklistingNumber').addClass('disabledDiv');
            $('#blacklisting_value').val('');
        }else{
            $('#blacklistingNumber').show();
            // $('#blacklistingNumber').removeClass('disabledDiv');
        }


        $('.animated').autosize();
    });

    function lscript(url){
        document.getElementById("imgscript").src=url;
    }
    
    
    function incrminbid(amount){
        //we are not changing bid with targetings
        /*
        amount = parseFloat(amount);
        var current = document.getElementById('minbid').value;
        current = parseFloat(current);
        var fbid = amount + current;
        document.getElementById('minbid').value=parseFloat(fbid).toFixed(2);
        */
    }
    
    function decrminbid(amount){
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
        document.getElementById('mobilecarrier').value=this.selectedKeyNames().join("; ");
    }

       $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
          checkboxClass: 'icheckbox_minimal-red',
          radioClass: 'iradio_minimal-red'
        });
        
    
        $(function() {
          $('input[name="startend"]').daterangepicker({
                "autoUpdateInput": false,
                "locale": { 
                    "format": "YYYY/MM/DD",
                    "cancelLabel": 'Clear'
                },
                "minDate": "<?=date('Y/m/d');?>"
            });

          $('input[name="startend"]').on('apply.daterangepicker', function(ev, picker) {
              $(this).val(picker.startDate.format('YYYY/MM/DD') + ' - ' + picker.endDate.format('YYYY/MM/DD'));
          });

          $('input[name="startend"]').on('cancel.daterangepicker', function(ev, picker) {
              $(this).val('');
          });
              function blacklisting(val){
                    alert(val);
                }
        });


         //$("#devicebrand").prop("disabled", true);

        $('#devicetype').change(function(){ // when one changes
            $("#devicebrand").prop("disabled", false);
            $("#dball").attr("disabled", false);
            $("#dbselected").attr("disabled", false);
        })


        $(document).ready(function () {
            
            var data = $('#chacksubmit').val();
            //alert(data);
            if(data != '1'){
           
            var obj1 = 100;
            var selectedCategories1 =  [];
            selectedCategories1.push(obj1);
           // alert();
            $.ajax('/ajax_get_publisher_by_categories.php', {
              type: 'POST',  // http method
              data: { categories: selectedCategories1 },  // data to submit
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








            $('.infotoggle a').click(function(){
                $('.landurlbox').slideToggle();
            });
            $("#mobilecarrier_view").kendoGrid({
                dataSource: {
                    pageSize: 10,
                    transport: {
                        read:  {
                            url: "https://www.popeyeads.net/services/carrier_data.php",
                            dataType: "jsonp"
                        }
                    },
                    schema: {
                        model: {
                            fields: {
                                        ProductID: { type: "number" },
                                        Country: { type: "string" },
                                        Carrier: { type: "string" }
                                      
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
                    { selectable: true, width: "50px" },
                    { field:"Country", title: "Country" , type : "string" },
                    { field: "Carrier",type : "string"}]

            });

            $('#filter').on('input', function (e) {
                var grid = $('#mobilecarrier_view').data('kendoGrid');
                var columns = grid.columns;

                var filter = { logic: 'or', filters: [] };
                columns.forEach(function (x) {
                  if (x.field) {
                    var type = grid.dataSource.options.schema.model.fields[x.field].type;
                    if (type == 'string') {
                      filter.filters.push({
                        field: x.field,
                        operator: 'contains',
                        value: e.target.value
                      })
                    }
                    else if (type == 'number') {
                      if (isNumeric(e.target.value)) {
                        filter.filters.push({
                          field: x.field,
                          operator: 'eq',
                          value: e.target.value
                        });
                      }    

                    } else if (type == 'date') {
                      var data = grid.dataSource.data();
                      for (var i=0;i<data.length ; i++){
                        var dateStr = kendo.format(x.format, data[i][x.field]); 
                        // change to includes() if you wish to filter that way https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/String/includes
                        if(dateStr.startsWith(e.target.value)){ 
                          filter.filters.push({
                            field: x.field,
                            operator:'eq',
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

  </body>
</html>
