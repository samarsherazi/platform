<?

$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';


$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: ../logout.php'); die(); }
if($q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($q[status]=='Banned') { header('location: ../logout.php'); die(); }

$id=(int)$_REQUEST['id'];
if($q[usertype]!='admin')
{
  echo "<script>window.location.href='https://platform.yeesshh.com/campaigns.php';</script>";
}
else
{
  if($id=='')
  {
    echo "<script>window.location.href='https://platform.yeesshh.com/_admz/campaigns.php';</script>";
  }
}
$campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` as c left join `users` as u on c.username=u.username where c.id='$id'"));

$sql_pubs_filter = "";
if($campaign['publishertargeting']=='1'){$sql_pubs_filter = " `bid_adjustment` > 0  ";}

if($campaign['publishertargeting']=='0'){$sql_pubs_filter = " `bid_adjustment` = 0  ";}

$checkslected = 0;
$sql_pubs = mysql_query("SELECT `publisher_id`,`publisher_subid`,`bid_adjustment` FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*'  AND ( {$sql_pubs_filter} )  ");

$publishersarr = array();

while ($row = mysql_fetch_assoc($sql_pubs)) {
     $publishersarr[] =  $row['publisher_id'];
}

$sql_pubs = "SELECT `publisher_id`, `bid_adjustment` FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*' AND `bid_adjustment` >= 0  ";

$publishers_all= mysql_query($sql_pubs);  


while ($row = mysql_fetch_assoc($publishers_all)) {
     $publishersarr_values[$row['publisher_id']] =  $row['bid_adjustment'];
}

$subidQueryAll ="SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id`= '*' AND  `publisher_subid`= '*' AND `bid_adjustment`= '100'";
$subidQueryAllResult = mysql_fetch_assoc(mysql_query($subidQueryAll));
$subidQueryWhite = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND  `publisher_subid` != '*' AND `bid_adjustment`= '100'";
$subidQueryWhiteResult = mysql_fetch_assoc(mysql_query($subidQueryWhite));
$subidQueryBlack = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_subid` != '*' AND `bid_adjustment`= '0'";
$subidQueryBlackResult = mysql_fetch_assoc(mysql_query($subidQueryBlack));

$subidQueryOther = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*'  AND `bid_adjustment` != '100' AND  `bid_adjustment` != '0'";
$subidQueryOtherResult = mysql_fetch_assoc(mysql_query($subidQueryOther));

$subidQueryTon = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*'  AND  `bid_adjustment` = '100'";

$subidQueryTonResult = mysql_fetch_assoc(mysql_query($subidQueryTon));

if(!$subidQueryAllResult && $subidQueryWhiteResult && !$subidQueryBlackResult || $subidQueryTon){
    $query = mysql_query($subidQueryWhite);
    while ($row = mysql_fetch_array($query)) {
        if($row['publisher_subid']){
         $textAresSubids.= $row['publisher_id'].".".$row['publisher_subid']."\n" ; 
        } 
    }
}
$textAresSubids = trim($textAresSubids);
if(($subidQueryAllResult && !$subidQueryWhiteResult && $subidQueryBlackResult) || (!$subidQueryAllResult && !$subidQueryWhiteResult && $subidQueryBlackResult)){
     $query = mysql_query($subidQueryBlack);
     while ($row = mysql_fetch_array($query)) {
          if($row['publisher_subid']){
             $textAresSubids.= $row['publisher_id'].".".$row['publisher_subid']."\n" ; 
           }
        }
}
$domainQueryAll ="SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain`= '*'  AND `bid_adjustment`= '100'";
$domainQueryAllResult = mysql_fetch_assoc(mysql_query($domainQueryAll));
$domainQueryWhite = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND `bid_adjustment`= '100'";
$domainQueryWhiteResult = mysql_fetch_assoc(mysql_query($domainQueryWhite));
$domainQueryBlack = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND `bid_adjustment`= '0'";
$domainQueryBlackResult = mysql_fetch_assoc(mysql_query($domainQueryBlack));

$domainQueryOther = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND `bid_adjustment` != '100' AND  `bid_adjustment` != '0'";
$domainQueryOtherResult = mysql_fetch_assoc(mysql_query($domainQueryOther));

$domainQueryTon = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND  `bid_adjustment` = '100'";

$domainQueryTonResult = mysql_fetch_assoc(mysql_query($domainQueryTon));

if(!$domainQueryAllResult && $domainQueryWhiteResult && !$domainQueryBlackResult || $domainQueryTon){
 
    $query = mysql_query($domainQueryWhite);
     while ($row = mysql_fetch_array($query)) {
                $textAresDomains .=  $row['domain']."\n"; 
        }
}

if(($domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult) || (!$domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult)){
    
     $query = mysql_query($domainQueryBlack);
     while ($row = mysql_fetch_array($query)) {
                $textAresDomains .=  $row['domain']."\n"; 
        }
}

$countryarr = explode(";",substr($campaign[country],0,-1));
$categoryarr = explode(";",substr($campaign[category],0,-1));
$browserarr = explode(";",substr($campaign[browser],0,-1));
$opsysarr = explode(";",substr($campaign[os],0,-1));

$originarr = explode(";",substr($campaign[origin],0,-1));
$keywordarr = explode(";",substr($campaign[keyword],0,-1));
$blockedarr = explode(";",substr($campaign[blocked],0,-1));
$dayparting = explode(";",substr($campaign[dayparting],0,-1));
$dpartarr = $dayparting;

$devicetypearr = $campaign[devices];


$devicebrandarr = explode(";",substr($campaign[devicebrand],0,-1));
$connectiontypearr = explode(";",substr($campaign[connectiontype],0,-1));
$subidsarr = str_replace(";", "\n", substr($campaign[subids],0,-1));
$dailyLimitSet = false;
$campaign['startend']= "";

if($campaign['start_date']!="0" &&  $campaign['end_date']!="0"){
        $campaign['startend'] = date( "Y/m/d", strtotime( $campaign['start_date'] ) )." - ".date( "Y/m/d", strtotime( $campaign['end_date'] ) );
}
$isMultipe = (count($categoryarr) > 1) ? 'multiple' : '';
$minbid = '0.01';
$b = array(1,2,3,4,5,6,7,8,9,10);
$catquery = mysql_query("SELECT `category_id`,`categoryname` FROM `publisher_categories` LEFT JOIN `categories` ON categories.id =  publisher_categories.category_id GROUP BY `category_id`");
$ids = join(',', array_map('intval', $categoryarr));
$resultpublish = mysql_query("SELECT * FROM `publisher_categories` WHERE `category_id` IN(".$ids.") GROUP BY `publiser_id`");
$dv_sql = "SELECT * FROM `device_brands` order by devicetype, name asc";
$mb_sql = "SELECT * FROM `mobile_carriers` order by country asc ";

?><!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Edit campaign - myDSP</title>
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

        <link href="../css/select2.css" rel="stylesheet"/>
        <link href="../css/default.css" rel="stylesheet"/>
        <link rel="stylesheet" href="../checkbox.css"/>
        <link rel="stylesheet" href="../fnon.min.css">
        <style>
                .row .col-md-6 div.box{
                        width:125% !important;
                }
                .select2-container {
                    width: 94% !important;
                }
                .countrySelection #s2id_country{
                    height: auto !important;
                    max-height: 100px;
                    height: 100px;
                    overflow-y: scroll;
                    border: 1px solid #aaa;
                }

                .countrySelection #s2id_country ul{
                    background: #fff !important;
                    border: none;
                }
                .plr15{
                    padding: 0 15px;
                }
                .btmifcmpgncont {
                    margin-top: 10px;
                }


                @media(max-width: 1199px){
                    .main-header .nav li a {
                        padding: 15px 10px;
                    }
                    body a.yesshbdash {
                        padding: 15px !important;
                    }
                    .navbar-brand>img {
                        height: 30px !important;
                    }
                    .navbar>.container .navbar-brand {
                        display: flex;
                        align-items: center;
                    }
                }
                @media(max-width: 991px){
                    body .main-header .navbar .nav>li>a {
                        padding: 15px 5px;
                    }
                    .user.user-menu a.dropdown-toggle span.hidden-xs {
                        display: none;
                    }
                    .navbar-brand>img {
                        height: 25px !important;
                    }
                    .col-md-3[align="right"] {
                        text-align: left;
                    }
                }
                @media(max-width: 767px){
                    .navbar-header button.navbar-toggle,
                    body .main-header .navbar .dropdown-menu li a{
                        color: #333 !important;
                    }
                    .skin-red-light .main-header .navbar .nav>li>a:focus{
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
                    .navbar-collapse.pull-left+.navbar-custom-menu {
                        position: absolute;
                        top: 0;
                        right: 0;
                    }
                    body .main-header .navbar .nav>li>a {
                        padding: 5px;
                    }
                    .col-md-12.custom-header {
                        padding: 0;
                    }
                    body.skin-red-light .main-header .navbar .nav>li.user.user-menu>a {
                        padding: 15px 5px;
                    }
                    .navbar-brand>img {
                        height: 25px !important;
                    }
                    .user.user-menu li.user-footer a.btn {
                        padding: 6px 12px;
                    }  
                    .mobtablestyle{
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
                    body.skin-red-light .main-header .navbar .nav>li>a {
                        padding: 10px 5px;
                        float: left;
                        width: 100%;
                    }
                    body.skin-red-light .main-header .navbar .nav>li.dropdown.user.user-menu a.dropdown-toggle {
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
                    .radio-inline+.radio-inline {
                        margin: 0 10px 0 0;
                    }
                    .radio label {
                        line-height: 14px;
                    }
                }
        </style>  
    </head>
    <body class="skin-red-light layout-top-nav fixed">
    <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
        <div class="wrapper">

<? require_once 'account_menu.php'; ?>       
        
            <div class="content-wrapper">
                <div class="container">
                    <section class="content-header">
                        <h1>
                            Edit campaign
                            <small>Modify campaign details.</small>
                        </h1>
                    </section>

                    <section class="content">
                    
                        
            <div class="">
            
                            <div class="box box-danger">
                                <div class="box-header with-border">
                                    <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Campaign Details</h3>
                                </div>
                                <form action="account_advertiser_edit_campaign_latest.php?id=<?=$id;?>" method=post>
                                <div class="box-body">
                                <?
                                if(isset($_POST['dosub'])){
                                $checkslected = 1;    
                                $pref = $_SERVER['HTTP_REFERER'];
                                
                                $title = htmlspecialchars(strip_tags($_REQUEST['title']),ENT_QUOTES);
                                $allow_adult = (int)$_REQUEST['allow_adult'];
                                $adult_content = (int)$_REQUEST['adult_content'];
                                $minbid = htmlspecialchars(strip_tags($_REQUEST['minbid']),ENT_QUOTES);
                                $maxbid = htmlspecialchars(strip_tags($_REQUEST['maxbid']),ENT_QUOTES);

                                $daily_limit =  (int) htmlspecialchars(strip_tags($_REQUEST['daily_limit']),ENT_QUOTES);


                               


                                $dlimit =  htmlspecialchars(strip_tags($_REQUEST['dlimit']),ENT_QUOTES);


                                $budget = htmlspecialchars(strip_tags($_REQUEST['budget']),ENT_QUOTES);
                                $checkbudget = 1;
                                if($budget == ""){
                                    $checkbudget = 2;
                                }

                                if($campaign['budget'] == "0"){
                                    $budgetCol = "`budget`= '".htmlspecialchars(strip_tags($_REQUEST['budget']),ENT_QUOTES)."' , ";
                                    $budget = htmlspecialchars(strip_tags($_REQUEST['budget']),ENT_QUOTES);

                                } else{
                                    $budgetCol = '';
                                    $budget = '';
                                }     

                                if(($campaign['budget'] == '0') && $title){
                                    $titleCol = "`title`= '".htmlspecialchars(strip_tags($_REQUEST['title']),ENT_QUOTES)."' , ";
                                    $tit = htmlspecialchars(strip_tags($_REQUEST['title']),ENT_QUOTES);
                                } else{
                                    $titleCol = '';
                                    $titleCol = "`title`= '".htmlspecialchars(strip_tags($_REQUEST['title']),ENT_QUOTES)."' , ";
                                    $tit = '';
                                }     

                                if($dlimit == 1 ){
                                        $dailyLimitSet = true;
                                        $daily_limit = 0;
                                        $daily_budget_limit = 0;
                                        $dlimit1 = "checked";
                                        $dlimit2 = "";
                                        $dlimit3 = "";
                                }else if($dlimit == 2){
                                        $dailyLimitSet = true;
                                        $daily_limit = htmlspecialchars(strip_tags($_REQUEST['daily_limit']),ENT_QUOTES);
                                        $daily_budget_limit = 0;
                                        $dlimit2 = "checked";
                                        $dlimit1 = "";
                                        $dlimit3 = "";

                                }else if($dlimit == 3){
                                        $dailyLimitSet = true;
                                        $daily_limit = 0;
                                        $daily_budget_limit = htmlspecialchars(strip_tags($_REQUEST['daily_limit']),ENT_QUOTES);
                                         $dlimit3 = "checked";
                                         $dlimit1 = "";
                                         $dlimit2 = "";
                                }


                                 $blacklisting_value = htmlspecialchars($_REQUEST['blacklisting_value'],ENT_QUOTES);   
                                 $blacklisting = htmlspecialchars($_REQUEST['blacklisting'],ENT_QUOTES); 
                                 $url = htmlspecialchars($_REQUEST['url'],ENT_QUOTES); 
                                 $old_url = htmlspecialchars($_REQUEST['old_url'],ENT_QUOTES);  
                                 $updateURL = 0;
                                 $status = $campaign[status];

                                    if($url){
                                    if ((substr($url, 0, 7) == "http://") || (substr($url, 0, 8) == "https://") ){
                                      $validUrl = '1';
                                    }else{
                                     $validUrl = '0';
                                    }
                                    }

                                   
                                 if($old_url != $url){
                                        $updateURL = 1;
                                        $status = 'Pending';
                                 }
                                 
                                $startend = htmlspecialchars($_REQUEST['startend'],ENT_QUOTES);
                                $startend = explode(" - ",$startend);
                                $start_date = (int)str_replace("/","",$startend[0]);
                                $end_date = (int)str_replace("/","",$startend[1]);
                                $frequency = (int)htmlspecialchars($_REQUEST['frequency'],ENT_QUOTES);
                                $frequencyperiod = htmlspecialchars($_REQUEST['frequencyperiod'],ENT_QUOTES);
                                
                                $dspeed = htmlspecialchars($_REQUEST['dspeed'],ENT_QUOTES);
                                $dayparting = implode(";",$_POST['dayparting']).';';
                                $dpartarr = explode(";",$dayparting);

                                
                                
                                $co = htmlspecialchars($_REQUEST['co'],ENT_QUOTES);
                                    if($co=='all'){
                                     $countrypost='all'; 

                                        $allC = getCountArray();
                                        $same  = array_diff($allC, $_POST['country']);
                                        if(!empty($same))
                                        {
                                            $countrypost = '';
                                            $co='selected';
                                            $_REQUEST['co'] = 'selected';
                                        }
                                    }
                                    if($co=='selected') { $countrypre = $_POST['country']; foreach($countrypre as $countryafter){ $countrypost.=$countryafter.";"; } $countryarr=substr($countrypost,0,-1); $countryarr=explode(";",$countryarr); }
                                $pt = htmlspecialchars($_REQUEST['pt'],ENT_QUOTES);
                                             $publishertargeting_all = 0;
                                        if($pt=='all'){ 
                                                $publisherspost='0'; 
                                                $publisherstargetingpost='1'; 
                                                $publiserToRemove =$publishersarr;
                                                $publishersarr = array();
                                                 $publishertargeting_all = 1;
                                        
                                        }
                                                
                                        if($pt=='selected'||$pt=='selectedexec') {
                                                  $publishersarr     =  $publisherspre  = $_POST['publishers'];
                                        }

                                         if($pt=='selectedexec' && empty($_POST['publishers'])){ 
                                            $publishertargeting_all = 1;
                                        }

                                        if($pt=='selected'){$publisherstargetingpost='1';} 
                                        if($pt=='selectedexec'){$publisherstargetingpost='0';}
                                        $campaign[publishertargeting] = $pt;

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
                                        
                                 $categorypre = $_POST['category']; 
                                foreach($categorypre as $categoryafter){
                                  $categorypost.=$categoryafter.";"; 
                                }
                                $categoryarr=substr($categorypost,0,-1); 
                                $categoryarr=explode(";",$categoryarr); 

                                $dv = htmlspecialchars($_REQUEST['dv'],ENT_QUOTES);


                                    $dvpost = $dv;
                                    
                    
                                $db = htmlspecialchars($_REQUEST['db'],ENT_QUOTES);

                                        if($db=='all'){ $devicebrandpost='0'; }
                                        if($db=='selected') { $dbpre = $_POST['devicebrand']; foreach($dbpre as $dbafter){ $devicebrandpost.=$dbafter.";"; } $devicebrandarr=substr($devicebrandpost,0,-1); $devicebrandarr=explode(";",$devicebrandarr); }

                                $ct = htmlspecialchars($_REQUEST['ct'],ENT_QUOTES);

                                        if($ct=='all'){ $connectiontypepost='0'; }
                                        if($ct=='selected') { $ctpre = $_POST['connectiontype']; foreach($ctpre as $ctafter){ $connectiontypepost.=$ctafter.";"; } $connectiontypearr=substr($connectiontypepost,0,-1); $connectiontypearr=explode(";",$connectiontypearr); }

                                $mc = htmlspecialchars($_REQUEST['mc'],ENT_QUOTES);

                                        if($mc=='all'){ $mobilecarrierpost='0'; }
                                        if($mc=='selected') {
                                            
                                            
                                                if($_REQUEST['mobilecarrier']){
                                                        $mobilecarrierpost = str_replace(",", ";", $_POST['mobilecarrier']);
                                                        $mobilecarrierarr=substr($mobilecarrierpost,0,-1); 
                                                        $mobilecarrierarr=explode(";",$mobilecarrierarr); 
                                                }
                                        }
                                
                                $br = htmlspecialchars($_REQUEST['br'],ENT_QUOTES);
                                    if($br=='all'){ 
                                        $br ='selected'; 
                                         $_POST['browser'] = array(1,2,3,4,5,6,7,8,9,10);
                                    }
                                    if($br=='selected') { $browserpre = $_POST['browser']; foreach($browserpre as $browserafter){ $browserpost.=$browserafter.";"; } $browserarr=substr($browserpost,0,-1); $browserarr=explode(";",$browserarr); }
                                
                                $ops = htmlspecialchars($_REQUEST['os'],ENT_QUOTES);
                                    if($ops=='all'){ 
                                        $ops = 'selected';
                                        $_POST['opsys'] = array(28,15,14,0,13,2,27,8);
                                    }
                                    if($ops=='selected') { 
                                        $opsyspre = $_POST['opsys']; 

                                    foreach($opsyspre as $opsysafter){ $opsyspost.=$opsysafter.";"; } 

                                    $opsysarr=substr($opsyspost,0,-1); 

                                    $opsysarr=explode(";",$opsysarr); }

                                
                                $or = htmlspecialchars($_REQUEST['or'],ENT_QUOTES);
                                    if($or=='all'){ $originpost='0'; }
                                    if($or=='selected') { $originpre = $_POST['origin']; foreach($originpre as $originafter){ $originpost.=$originafter.";"; } $originarr=substr($originpost,0,-1); $originarr=explode(";",$originarr); }

                                $ke = htmlspecialchars($_REQUEST['ke'],ENT_QUOTES);
                                    if($ke=='all'){ $keywordpost=''; }
                                    if($ke=='selected') { $keywordpre = $_POST['keyword']; foreach($keywordpre as $keywordafter){ $keywordpost.=$keywordafter.";"; } $keywordarr=substr($keywordpost,0,-1); $keywordarr=explode(";",$keywordarr); }
                                
                                $blockedpre = $_POST['blocked']; foreach($blockedpre as $blockedafter){ $blockedpost.=$blockedafter.";"; } $blockedarr=substr($blockedpost,0,-1); $blockedarr=explode(";",$blockedarr);

                                    $domainsArray = explode("\n",$_REQUEST['domain_targeted']); 
                                    $domainsArray = array_filter($domainsArray, 'trim');
                                    $domains = array_map('trim',$domainsArray);
                                    $domains = array_unique($domains);

                                $domainErrors ='';
                              
                             
                                foreach ($domains as $key => $value) {  

                                    if (!preg_match("/^(?:[-A-Za-z0-9]+\.)+[A-Za-z]{2,6}$/", rtrim($value))) {
                                        
                                            $domainErrors .=  "<div class='alert alert-warning alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                                            <h4><i class='fa fa-warning'></i> Warning!</h4>
                                            <p> ".$value." is not a valid domain.</p>
                                            </div>";
                                    }
                                }   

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
               if( $pub1 == 'white' ){
                    if((!isset($_POST['publishers']) && (empty($_POST['publishers'])))){
                          $selectpub =  0;
                     }
               }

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
                             $checksub = 0;
                             break;
                        }  
                           
                    }
                }
                if($pub1 == 'black' || $pub1 == 'white' ){
                    if((!isset($_POST['publishers']) && (empty($_REQUEST['publisher_subid'])))){
                          $checksub =  0;
                     }
               }  
               $totalblacklist  = "";               
               if( $pub1 == 'black' ){
                   $totalpub = count($_POST['publishers']);
                   $avaliablepub = $_POST['countpub'];
                   if($avaliablepub == $totalpub ){
                        $totalblacklist = 1;
                   }
               }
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


            $relativesubid = 1; 
             if($pt1 =='selectedexec' || $pt1 =='selected' ){ 
               
                $publishersIdscheck = array();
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


                 if($pt1=='selectedexec') { 
                    foreach ($publisherspre as $key => $publisher_ids) {
                        $publishersIdscheck[] = $publisher_ids;              
                    }

                }

       
                $st = htmlspecialchars($_REQUEST['st'],ENT_QUOTES);
                $subiddd = explode("\n",$_REQUEST['publisher_subid']); 
                $subiddd = array_filter($subiddd, 'trim');

                if($st == 'selected'){
                    foreach($subiddd as $subb){
                        $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                        if (!in_array($pubidsnew, $publishersIdscheck)){
                             $relativesubid = '0';
                              break;
                        }
                    }
                }
              
               $pt1 = htmlspecialchars($_REQUEST['pt'],ENT_QUOTES);
                if($st == 'selectedexec' && $pt1 != 'selectedexec'){
                    foreach($subiddd as $subb){ 
                        $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                        if (!in_array($pubidsnew, $publishersIdscheck)){
                             $relativesubid = '0';
                             break;
                        }
                    }

                }
            }  

            $limitshow = 0;
            if($dlimit == 3){

                $limitshow1 = $maxbid*5;
                $limitshow  = number_format($limitshow1,0);
            }
            $warningmsg='<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Warning!</h4>';
            $successmsg='<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-check-square-o"></i> Success!</h4>';
            
            if(is_null($campaign['budget']) && $title==''){
              echo $warningmsg.'<p>Enter your campaign title.</p>';
            }else if($duplictaesubid == '1'){
              echo $warningmsg.'<p>  Duplicate subids not allowed.</p>';
            } else if($relativesubid == '0'){
              echo $warningmsg.'<p>Please add a subid which correspond to your publisher(s). </p>';
            }else if($checksub == '0'){
              echo $warningmsg.'<p>Please add the subids  proper format. </p>';
            }else if($totalblacklist == '1'){
              echo $warningmsg.'<p>You can`t blacklist the all Publisher Ids. </p>'; 
            }else if($selectpub == '0'){
              echo $warningmsg.'<p>Please add the publishers ID. </p>';
            }else if( $campaign['budget'] == '0' && $budget <1 && ($checkbudget == 1)){
              echo $warningmsg.'<p>The budget must be higher or equal to $1.00 USD.</p>';
            } else if( $campaign['budget'] == '0' && $budget<$maxbid && $checkbudget == 1){
              echo $warningmsg.'<p>The budget must be higher or equal to your maximum bid.</p>';
            }else if ($domainErrors){
              echo $domainErrors;
            }else if($url=='') {
              echo $warningmsg.'<p>Enter your landing page URL.</p>';
            }else if($validUrl == '0'){
              echo $warningmsg.'<p>Please add the Landing Url with the https or http.</p>';
            }  else if($pt == ''){
              echo $warningmsg.'<p>Please select publishers.</p>';
            }else if($st == ''){
              echo $warningmsg.'<p>Please select subids.</p>';
            }else if($db == ''){
              echo $warningmsg.'<p>Please select mobile brands.</p>';
            }else if($br == ''){
              echo $warningmsg.'<p>Please select browsers.</p>';
            }else if($co == ''){
              echo $warningmsg.'<p>Please select countries.</p>';
            }else if($dv == ''){
              echo '<p>Please select devices.</p>';
            }else if($ct == ''){
              echo $warningmsg.'<p>Please select connection type.</p>';
            }else if($ct == 'selected' && in_array(2, $_POST['connectiontype']) && $mc == ''){
              echo $warningmsg.'<p>Please select mobile carrier.</p>';
            }else if($daily_limit < 0 || (!(is_numeric($daily_limit)))){
              echo $warningmsg.'<p>Invalid daily limit amount.</p>';
            } else if($countrypost==''){
              echo $warningmsg.'<p>Please select the countries if you have chosen the "Selected countries" option.</p>';
            } else if($categorypost==''){
              echo $warningmsg.'<p>Please select at least one category.</p>';
            }else if(count($categorypre) > 1){
              echo $warningmsg.'<p>Please select only one category.</p>';
            }else if($browserpost==''){
              echo $warningmsg.'<p>Please select the browsers if you have chosen the "Selected browsers" option.</p>';
            }else if($maxbid > 4 && $daily_budget_limit < $limitshow){
              echo $warningmsg.'<p>The daily Limit should be equal or greater than '.$limitshow.'.</p>';
            }else if($dlimit == 2 && $maxbid > 4 && $daily_limit < 4999){
              echo $warningmsg.'<p>The daily Limit should be equal or greater than 5000.</p>';
            }else if($blacklisting == 1 && $blacklisting_value <= 0  ){
              echo $warningmsg.'<p>Please enter max impressions.</p>';
            } else if($opsyspost==''){
              echo $warningmsg.'<p>Please select the operating systems if you have chosen the "Selected operating systems" option.</p>';
            } else if($dayparting==''){
              echo $warningmsg.'<p>Please select at least one value in the day parting section.</p>';
            } else if($pt==''){
              echo $warningmsg.'<p>Please select Publisher targeting type.</p>';
            }
            else {
              if($updateURL == 1){
                echo $successmsg.'<p>You have successfully modified your campaign.<br>We will review the new URL and reactivate the campaign as soon as we possible.</p>';
              }else{
                echo $successmsg.'<p>You have successfully modified your campaign.</p>';
              }
              
              $time = time();

              if($checkbudget == 2){
                $budget = 0;
                $campaign_budget = 0;
              }else{
                $campaign_budget = 1;
              }

              $url = htmlspecialchars_decode($url);
               
              $camp_sql = "UPDATE `campaigns` SET `url`='$url',`status`='$status', $titleCol  $budgetCol `allow_adult`='$allow_adult', `adult_content`='$adult_content', `daily_limit`='$daily_limit', `daily_budget_limit`='$daily_budget_limit',  `country`='$countrypost',`category`='$categorypost',`browser`='$browserpost',`os`='$opsyspost',`origin`='$originpost',`keyword`='$keywordpost',`cpm`='$maxbid',`blocked`='$blockedpost',`domain_targeted`='',`start_date` = '$start_date',`end_date` = '$end_date',`delivery_speed` = '$dspeed',`frequency_value`='$frequency',`frequency_interval`='$frequencyperiod',`dayparting`='$dayparting',`devices`='$dvpost',`devicebrand`='$devicebrandpost',`connectiontype`='$connectiontypepost',`mobilecarrier`='$mobilecarrierpost',`publishertargeting`='$publisherstargetingpost', `subidtargeting` = '$subidstargetingpost' , `synched` = '0' ,`blacklisting` = '$blacklisting_value', `cloaking` = '".$q["auto_cloaker"]."',`campaign_budget`='$campaign_budget' ,`previous_status` = '".$campaign["status"]."' , `publishertargeting_all` = '".$publishertargeting_all."'  WHERE `id`='$id'";

              if($updateURL == 1){
                mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign edit','You have successfully modified your campaign. We will review the new URL and reactivate the campaign as soon as we possible.','success','$time','1')");
              }else{
                mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign edit','Your campaign has been successfully modified.','success','$time','1')");
              }
              mysql_query($camp_sql);
              $camp_sql_delete_pub = "delete from campaign_publisher_subids WHERE `campaign_id`='$id' AND (bid_adjustment = 0  OR bid_adjustment = 100);";
              
              mysql_query($camp_sql_delete_pub);
              $publishersIds = array();
              if($pt == 'all'){
                mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','*','*','100')"); 

              }elseif($pt == 'selected'){
                foreach ($publisherspre as $key => $publisher_ids) {
                  $bid_value = 100;
                  if(!isset($publishersarr_values[$publisher_ids]) || $publishersarr_values[$publisher_ids] == 0 || $publishersarr_values[$publisher_ids] == 100){            
                    $bid_value = 100;   
                  }
                  if(isset($publishersarr_values[$publisher_ids]) && $publishersarr_values[$publisher_ids] <> 0 && $publishersarr_values[$publisher_ids] <> 100){         
                    $bid_value = $publishersarr_values[$publisher_ids];
                  }
                  $publishersIds[] = $publisher_ids;
                  mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','$publisher_ids','*','100')");  
                }
                mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','*','*','0')");   

              }elseif($pt == 'selectedexec'){
                foreach ($publisherspre as $key => $publisher_ids) {
                  if(!isset($publishersarr_values[$publisher_ids]) || $publishersarr_values[$publisher_ids] == 0 || $publishersarr_values[$publisher_ids] == 100){            
                    mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','$publisher_ids','*','0')");      
                  }
                }
                mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','*','*','100')"); 
              
              }
              $subiddd = explode("\n",$_REQUEST['publisher_subid']);
              $subiddd = array_filter($subiddd, 'trim');
              if($subid == 'all'){
                mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','*','*','100')");  
              }elseif($subid == 'white'){
                foreach ($subiddd as $subb) {
                  $dt = explode(".",$subb);
                  $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                  if (in_array($pubidsnew, $publishersIds)){
                    $updatewhitelist =  "UPDATE `campaign_publisher_subids` SET `bid_adjustment` = 0 WHERE `campaign_id` = '$id' AND `publisher_id` = '$pubidsnew' AND `publisher_subid` = '*' ";
                    mysql_query($updatewhitelist);
                  }
                  $updatewhitelistall =  "UPDATE `campaign_publisher_subids` SET `bid_adjustment` = 0 WHERE `campaign_id` = '$id' AND `publisher_id` = '*' AND `publisher_subid` = '*' ";
                  mysql_query($updatewhitelistall);
                  $subidnew1 = substr($subb, strpos($subb, '.'));
                  $subidnew = ltrim($subidnew1, '.');
                  mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','$pubidsnew','$subidnew','100')");      
                }
                mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','*','*','0')");   

              }elseif($subid == 'black'){
                foreach ($subiddd as $subb) {
                   $dt = explode(".",$subb);
                   $pubidsnew = substr($subb, 0, strpos($subb, '.'));
                   $subidnew1 = substr($subb, strpos($subb, '.'));
                   $subidnew = ltrim($subidnew1, '.');
                   mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','$pubidsnew','$subidnew','0')");      
                }
                mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$id','*','*','100')"); 
              }
              $domain_sql_delete = "delete from campaign_domains WHERE `campaign_id`='$id' AND  ( `domain`='*' OR (`bid_adjustment` = '0') OR (`bid_adjustment` = '100')) ;";
              mysql_query($domain_sql_delete);
              if($domainSelected == 'all'){
                mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$id','*','100')");
              }elseif($domainSelected == 'white'){
                foreach ($domains as $domainValue) {
                  mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$id','$domainValue','100')");      
                }
                mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$id','*','0')");
              }elseif($domainSelected == 'black'){
                foreach ($domains as $domainValue) {
                  mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$id','$domainValue','0')");      
                }
                mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$id','*','100')"); 
              }
              $domainQueryAll ="SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain`= '*'  AND `bid_adjustment`= '100'";
              $domainQueryAllResult = mysql_fetch_assoc(mysql_query($domainQueryAll));
              $domainQueryWhite = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND `bid_adjustment`= '100'";
              $domainQueryWhiteResult = mysql_fetch_assoc(mysql_query($domainQueryWhite));
              $domainQueryBlack = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND `bid_adjustment`= '0'";
              $domainQueryBlackResult = mysql_fetch_assoc(mysql_query($domainQueryBlack));$domainQueryOther = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND `bid_adjustment` != '100' AND  `bid_adjustment` != '0'";
              $domainQueryOtherResult = mysql_fetch_assoc(mysql_query($domainQueryOther));
              $domainQueryTon = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND  `bid_adjustment` = '100'";
              $domainQueryTonResult = mysql_fetch_assoc(mysql_query($domainQueryTon));
              $textAresDomains = '';
              if($domainQueryAllResult && !$domainQueryWhiteResult && !$domainQueryBlackResult || ($domainQueryOtherResult && !$domainQueryTon) ) {
              }
              if(!$domainQueryAllResult && $domainQueryWhiteResult && !$domainQueryBlackResult || $domainQueryTon){
                $query = mysql_query($domainQueryWhite);
                while ($row = mysql_fetch_array($query)) {
                  $textAresDomains .=  $row['domain']."\n"; 
                }
              }
              if(($domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult) || (!$domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult)){
                $query = mysql_query($domainQueryBlack);
                while ($row = mysql_fetch_array($query)) {
                  $textAresDomains .=  $row['domain']."\n"; 
                }
              }
              $subidQueryAll ="SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id`= '*' AND  `publisher_subid`= '*' AND `bid_adjustment`= '100'";
              $subidQueryAllResult = mysql_fetch_assoc(mysql_query($subidQueryAll));
              $subidQueryWhite = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND  `publisher_subid` != '*' AND `bid_adjustment`= '100'";
              $subidQueryWhiteResult = mysql_fetch_assoc(mysql_query($subidQueryWhite));
              $subidQueryBlack = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_subid` != '*' AND `bid_adjustment`= '0'";
              $subidQueryBlackResult = mysql_fetch_assoc(mysql_query($subidQueryBlack));
              $subidQueryOther = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*'  AND `bid_adjustment` != '100' AND  `bid_adjustment` != '0'";
              $subidQueryOtherResult = mysql_fetch_assoc(mysql_query($subidQueryOther));
              $subidQueryTon = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*'  AND  `bid_adjustment` = '100'";
              $subidQueryTonResult = mysql_fetch_assoc(mysql_query($subidQueryTon));
              $textAresSubids = '';
              if($subidQueryAllResult && !$subidQueryWhiteResult && !$subidQueryBlackResult || ($subidQueryOtherResult && !$subidQueryTon) ) {
                            
              }
              if(!$subidQueryAllResult && $subidQueryWhiteResult && !$subidQueryBlackResult || $subidQueryTon){
                $query = mysql_query($subidQueryWhite);
                while ($row = mysql_fetch_array($query)) {
                  $textAresSubids.= $row['publisher_id'].".".$row['publisher_subid']."\n" ; 
                }
              }
              if(($subidQueryAllResult && !$subidQueryWhiteResult && $subidQueryBlackResult) || (!$subidQueryAllResult && !$subidQueryWhiteResult && $subidQueryBlackResult)){
                $query = mysql_query($subidQueryBlack);
                while ($row = mysql_fetch_array($query)) {
                  $textAresSubids.= $row['publisher_id'].".".$row['publisher_subid']."\n" ;
                }
              }
              $campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$id'"));
              if($campaign[id]==''){ die(); }
              $countryarr = explode(";",substr($campaign[country],0,-1));
              $categoryarr = explode(";",substr($campaign[category],0,-1));
              $browserarr = explode(";",substr($campaign[browser],0,-1));
              $opsysarr = explode(";",substr($campaign[os],0,-1));
              $originarr = explode(";",substr($campaign[origin],0,-1));
              $keywordarr = explode(";",substr($campaign[keyword],0,-1));
              $blockedarr = explode(";",substr($campaign[blocked],0,-1));
              $dtarr = explode(";",substr($campaign[domain_targeted],0,-1));
              $campaign[startend] = $campaign[start_date]!="0"? date( "Y/m/d", strtotime( $campaign[start_date] ) )." - ".date( "Y/m/d", strtotime( $campaign[end_date] ) ) : "";

              $minbid = '0.01';
              if($campaign[country]!='all'){ $minbid = $minbid + 0.50; }
              if($campaign[category]!='0'){ $minbid = $minbid + 0.30; }
              if($campaign[browser]!='0'){ $minbid = $minbid + 0.30; }
              if($campaign[os]!='0'){ $minbid = $minbid + 0.30; }
              if($campaign[origin]!='0'){ $minbid = $minbid + 0.30; }
              if($campaign[keyword]!=''){ $minbid = $minbid + 2; }
              if($campaign[blacklisting]){ $blacklistingYes = "checked"; }else{ $blacklistingNo = "checked"; }
            }
            echo '</div>';
          }
          ?>

                                
                                    <div class="row form-group">
                                        <div class="col-md-3 cmntext" align=right>
                                        <label>Campaign Name :</label>
                                        </div>
                                        <div class="col-md-5">
                                                
                          <input type="text" name="title" class="form-control" placeholder="Campaign title" value=<?php echo $campaign['title']; ?>>
                                        </div>
                                    </div>
                                <div class="row form-group">
                                <div class="col-md-3" align=right>
                                <label>Landing URL :</label>
                                </div>
                                <div class="col-md-8 input_tglinfo">
                                    <input type="text" id="url" name="url" class="form-control" value="<?php echo $campaign['url']; ?>" autocomplete=off>
                                    <input type="hidden" name="old_url" class="form-control" value="<?php echo $campaign['url']; ?>" autocomplete=off>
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
                                <div class="col-md-3" align=right>
                                <label>Start/End date :</label>
                                </div>
                                <div class="col-md-8">
                                        <input type="text" name="startend" class="form-control" placeholder="Optional" value="<?php echo $campaign['startend']; ?>" autocomplete=off>
                                </div>
                                </div>
                                
                                
                                <div class="row form-group">
                                <div class="col-md-3" align=right>
                                <label>Countries :</label>
                                </div>
                                <div class="col-md-8 countrySelection">
                                    
                                    <div class="radio radio-inline" style="width:35%">
                                        <input id="coall" type="radio" name="co" value="all" style="float:left;" <?php if($campaign['country']=='all') { echo 'checked'; } ?> autocomplete=off onchange="/*document.getElementById('cos').style.display='none';*/decrminbid(0.50);"/>
                                        <label for="coall" style="font-weight:400; margin-right:10px;">
                                            All countries
                                        </label>
                                        </div>
                                         
                                    <div class="radio radio-inline radio-success" style="width:50%">
                                        <input id="coselected" type="radio" name="co" value="selected" style="float:left;" <?php if($campaign['country']!='all') { echo 'checked'; } ?> autocomplete=off onchange="/*document.getElementById('cos').style.display='';*/incrminbid(0.50);"/>
                                        <label for="coselected" style="font-weight:400;margin-left:10px;" data-toggle="tooltip" title="Geotargeting increases the minimum bid by $0.50 USD">
                                            Selected countries
                                        </label>
                                        </div>
                                        
                                    <div id="cos" >
                                        <div class="clearfix" style="margin-bottom:5px;"></div>
                                            <select name="country[]" id="country" multiple autocomplete=off>
                                                            <option value='AF' <? if(in_array('AF',$countryarr)){ echo 'selected'; } ?>>Afghanistan ( AF )</option>
                                                            <option value='AX' <? if(in_array('AX',$countryarr)){ echo 'selected'; } ?>>Aland Islands ( AX )</option>
                                                            <option value='AL' <? if(in_array('AL',$countryarr)){ echo 'selected'; } ?>>Albania ( AL )</option>
                                                            <option value='DZ' <? if(in_array('DZ',$countryarr)){ echo 'selected'; } ?>>Algeria ( DZ )</option>
                                                            <option value='AS' <? if(in_array('AS',$countryarr)){ echo 'selected'; } ?>>American Samoa ( AS )</option>
                                                            <option value='AD' <? if(in_array('AD',$countryarr)){ echo 'selected'; } ?>>Andorra ( AD )</option>
                                                            <option value='AO' <? if(in_array('AO',$countryarr)){ echo 'selected'; } ?>>Angola ( AO )</option>
                                                            <option value='AI' <? if(in_array('AI',$countryarr)){ echo 'selected'; } ?>>Anguilla ( AI )</option>
                                                            <option value='AQ' <? if(in_array('AQ',$countryarr)){ echo 'selected'; } ?>>Antarctica ( AQ )</option>
                                                            <option value='AG' <? if(in_array('AG',$countryarr)){ echo 'selected'; } ?>>Antigua and Barbuda ( AG )</option>
                                                            <option value='AR' <? if(in_array('AR',$countryarr)){ echo 'selected'; } ?>>Argentina ( AR )</option>
                                                            <option value='AM' <? if(in_array('AM',$countryarr)){ echo 'selected'; } ?>>Armenia ( AM )</option>
                                                            <option value='AW' <? if(in_array('AW',$countryarr)){ echo 'selected'; } ?>>Aruba ( AW )</option>
                                                            <option value='AP' <? if(in_array('AP',$countryarr)){ echo 'selected'; } ?>>Asia/Pacific Region ( AP )</option>
                                                            <option value='AU' <? if(in_array('AU',$countryarr)){ echo 'selected'; } ?>>Australia ( AU )</option>
                                                            <option value='AT' <? if(in_array('AT',$countryarr)){ echo 'selected'; } ?>>Austria ( AT )</option>
                                                            <option value='AZ' <? if(in_array('AZ',$countryarr)){ echo 'selected'; } ?>>Azerbaijan ( AZ )</option>
                                                            <option value='BS' <? if(in_array('BS',$countryarr)){ echo 'selected'; } ?>>Bahamas ( BS )</option>
                                                            <option value='BH' <? if(in_array('BH',$countryarr)){ echo 'selected'; } ?>>Bahrain ( BH )</option>
                                                            <option value='BD' <? if(in_array('BD',$countryarr)){ echo 'selected'; } ?>>Bangladesh ( BD )</option>
                                                            <option value='BB' <? if(in_array('BB',$countryarr)){ echo 'selected'; } ?>>Barbados ( BB )</option>
                                                            <option value='BY' <? if(in_array('BY',$countryarr)){ echo 'selected'; } ?>>Belarus ( BY )</option>
                                                            <option value='BE' <? if(in_array('BE',$countryarr)){ echo 'selected'; } ?>>Belgium ( BE )</option>
                                                            <option value='BZ' <? if(in_array('BZ',$countryarr)){ echo 'selected'; } ?>>Belize ( BZ )</option>
                                                            <option value='BJ' <? if(in_array('BJ',$countryarr)){ echo 'selected'; } ?>>Benin ( BJ )</option>
                                                            <option value='BM' <? if(in_array('BM',$countryarr)){ echo 'selected'; } ?>>Bermuda ( BM )</option>
                                                            <option value='BT' <? if(in_array('BT',$countryarr)){ echo 'selected'; } ?>>Bhutan ( BT )</option>
                                                            <option value='BO' <? if(in_array('BO',$countryarr)){ echo 'selected'; } ?>>Bolivia ( BO )</option>
                                                            <option value='BA' <? if(in_array('BA',$countryarr)){ echo 'selected'; } ?>>Bosnia and Herzegovina ( BA )</option>
                                                            <option value='BW' <? if(in_array('BW',$countryarr)){ echo 'selected'; } ?>>Botswana ( BW )</option>
                                                            <option value='BV' <? if(in_array('BV',$countryarr)){ echo 'selected'; } ?>>Bouvet Island ( BV )</option>
                                                            <option value='BR' <? if(in_array('BR',$countryarr)){ echo 'selected'; } ?>>Brazil ( BR )</option>
                                                            <option value='IO' <? if(in_array('IO',$countryarr)){ echo 'selected'; } ?>>British Indian Ocean Territory ( IO )</option>
                                                            <option value='BN' <? if(in_array('BN',$countryarr)){ echo 'selected'; } ?>>Brunei Darussalam ( BN )</option>
                                                            <option value='BG' <? if(in_array('BG',$countryarr)){ echo 'selected'; } ?>>Bulgaria ( BG )</option>
                                                            <option value='BF' <? if(in_array('BF',$countryarr)){ echo 'selected'; } ?>>Burkina Faso ( BF )</option>
                                                            <option value='BI' <? if(in_array('BI',$countryarr)){ echo 'selected'; } ?>>Burundi ( BI )</option>
                                                            <option value='KH' <? if(in_array('KH',$countryarr)){ echo 'selected'; } ?>>Cambodia ( KH )</option>
                                                            <option value='CM' <? if(in_array('CM',$countryarr)){ echo 'selected'; } ?>>Cameroon ( CM )</option>
                                                            <option value='CA' <? if(in_array('CA',$countryarr)){ echo 'selected'; } ?>>Canada ( CA )</option>
                                                            <option value='CV' <? if(in_array('CV',$countryarr)){ echo 'selected'; } ?>>Cape Verde ( CV )</option>
                                                            <option value='KY' <? if(in_array('KY',$countryarr)){ echo 'selected'; } ?>>Cayman Islands ( KY )</option>
                                                            <option value='CF' <? if(in_array('CF',$countryarr)){ echo 'selected'; } ?>>Central African Republic ( CF )</option>
                                                            <option value='TD' <? if(in_array('TD',$countryarr)){ echo 'selected'; } ?>>Chad ( TD )</option>
                                                            <option value='CL' <? if(in_array('CL',$countryarr)){ echo 'selected'; } ?>>Chile ( CL )</option>
                                                            <option value='CN' <? if(in_array('CN',$countryarr)){ echo 'selected'; } ?>>China ( CN )</option>
                                                            <option value='CX' <? if(in_array('CX',$countryarr)){ echo 'selected'; } ?>>Christmas Island ( CX )</option>
                                                            <option value='CC' <? if(in_array('CC',$countryarr)){ echo 'selected'; } ?>>Cocos (Keeling) Islands ( CC )</option>
                                                            <option value='CO' <? if(in_array('CO',$countryarr)){ echo 'selected'; } ?>>Colombia ( CO )</option>
                                                            <option value='KM' <? if(in_array('KM',$countryarr)){ echo 'selected'; } ?>>Comoros ( KM )</option>
                                                            <option value='CG' <? if(in_array('CG',$countryarr)){ echo 'selected'; } ?>>Congo ( CG )</option>
                                                            <option value='CD' <? if(in_array('CD',$countryarr)){ echo 'selected'; } ?>>Congo, The Democratic Republic of the ( CD )</option>
                                                            <option value='CK' <? if(in_array('CK',$countryarr)){ echo 'selected'; } ?>>Cook Islands ( CK )</option>
                                                            <option value='CR' <? if(in_array('CR',$countryarr)){ echo 'selected'; } ?>>Costa Rica ( CR )</option>
                                                            <option value='CI' <? if(in_array('CI',$countryarr)){ echo 'selected'; } ?>>Cote D'Ivoire ( CI )</option>
                                                            <option value='HR' <? if(in_array('HR',$countryarr)){ echo 'selected'; } ?>>Croatia ( HR )</option>
                                                            <option value='CU' <? if(in_array('CU',$countryarr)){ echo 'selected'; } ?>>Cuba ( CU )</option>
                                                            <option value='CY' <? if(in_array('CY',$countryarr)){ echo 'selected'; } ?>>Cyprus ( CY )</option>
                                                            <option value='CZ' <? if(in_array('CZ',$countryarr)){ echo 'selected'; } ?>>Czech Republic ( CZ )</option>
                                                            <option value='DK' <? if(in_array('DK',$countryarr)){ echo 'selected'; } ?>>Denmark ( DK )</option>
                                                            <option value='DJ' <? if(in_array('DJ',$countryarr)){ echo 'selected'; } ?>>Djibouti ( DJ )</option>
                                                            <option value='DM' <? if(in_array('DM',$countryarr)){ echo 'selected'; } ?>>Dominica ( DM )</option>
                                                            <option value='DO' <? if(in_array('DO',$countryarr)){ echo 'selected'; } ?>>Dominican Republic ( DO )</option>
                                                            <option value='EC' <? if(in_array('EC',$countryarr)){ echo 'selected'; } ?>>Ecuador ( EC )</option>
                                                            <option value='EG' <? if(in_array('EG',$countryarr)){ echo 'selected'; } ?>>Egypt ( EG )</option>
                                                            <option value='SV' <? if(in_array('SV',$countryarr)){ echo 'selected'; } ?>>El Salvador ( SV )</option>
                                                            <option value='GQ' <? if(in_array('GQ',$countryarr)){ echo 'selected'; } ?>>Equatorial Guinea ( GQ )</option>
                                                            <option value='ER' <? if(in_array('ER',$countryarr)){ echo 'selected'; } ?>>Eritrea ( ER )</option>
                                                            <option value='EE' <? if(in_array('EE',$countryarr)){ echo 'selected'; } ?>>Estonia ( EE )</option>
                                                            <option value='ET' <? if(in_array('ET',$countryarr)){ echo 'selected'; } ?>>Ethiopia ( ET )</option>
                                                            <option value='EU' <? if(in_array('EU',$countryarr)){ echo 'selected'; } ?>>Europe ( EU )</option>
                                                            <option value='FK' <? if(in_array('FK',$countryarr)){ echo 'selected'; } ?>>Falkland Islands (Malvinas) ( FK )</option>
                                                            <option value='FO' <? if(in_array('FO',$countryarr)){ echo 'selected'; } ?>>Faroe Islands ( FO )</option>
                                                            <option value='FJ' <? if(in_array('FJ',$countryarr)){ echo 'selected'; } ?>>Fiji ( FJ )</option>
                                                            <option value='FI' <? if(in_array('FI',$countryarr)){ echo 'selected'; } ?>>Finland ( FI )</option>
                                                            <option value='FR' <? if(in_array('FR',$countryarr)){ echo 'selected'; } ?>>France ( FR )</option>
                                                            <option value='GF' <? if(in_array('GF',$countryarr)){ echo 'selected'; } ?>>French Guiana ( GF )</option>
                                                            <option value='PF' <? if(in_array('PF',$countryarr)){ echo 'selected'; } ?>>French Polynesia ( PF )</option>
                                                            <option value='TF' <? if(in_array('TF',$countryarr)){ echo 'selected'; } ?>>French Southern Territories ( TF )</option>
                                                            <option value='GA' <? if(in_array('GA',$countryarr)){ echo 'selected'; } ?>>Gabon ( GA )</option>
                                                            <option value='GM' <? if(in_array('GM',$countryarr)){ echo 'selected'; } ?>>Gambia ( GM )</option>
                                                            <option value='GE' <? if(in_array('GE',$countryarr)){ echo 'selected'; } ?>>Georgia ( GE )</option>
                                                            <option value='DE' <? if(in_array('DE',$countryarr)){ echo 'selected'; } ?>>Germany ( DE )</option>
                                                            <option value='GH' <? if(in_array('GH',$countryarr)){ echo 'selected'; } ?>>Ghana ( GH )</option>
                                                            <option value='GI' <? if(in_array('GI',$countryarr)){ echo 'selected'; } ?>>Gibraltar ( GI )</option>
                                                            <option value='GR' <? if(in_array('GR',$countryarr)){ echo 'selected'; } ?>>Greece ( GR )</option>
                                                            <option value='GL' <? if(in_array('GL',$countryarr)){ echo 'selected'; } ?>>Greenland ( GL )</option>
                                                            <option value='GD' <? if(in_array('GD',$countryarr)){ echo 'selected'; } ?>>Grenada ( GD )</option>
                                                            <option value='GP' <? if(in_array('GP',$countryarr)){ echo 'selected'; } ?>>Guadeloupe ( GP )</option>
                                                            <option value='GU' <? if(in_array('GU',$countryarr)){ echo 'selected'; } ?>>Guam ( GU )</option>
                                                            <option value='GT' <? if(in_array('GT',$countryarr)){ echo 'selected'; } ?>>Guatemala ( GT )</option>
                                                            <option value='GG' <? if(in_array('GG',$countryarr)){ echo 'selected'; } ?>>Guernsey ( GG )</option>
                                                            <option value='GN' <? if(in_array('GN',$countryarr)){ echo 'selected'; } ?>>Guinea ( GN )</option>
                                                            <option value='GW' <? if(in_array('GW',$countryarr)){ echo 'selected'; } ?>>Guinea-Bissau ( GW )</option>
                                                            <option value='GY' <? if(in_array('GY',$countryarr)){ echo 'selected'; } ?>>Guyana ( GY )</option>
                                                            <option value='HT' <? if(in_array('HT',$countryarr)){ echo 'selected'; } ?>>Haiti ( HT )</option>
                                                            <option value='HM' <? if(in_array('HM',$countryarr)){ echo 'selected'; } ?>>Heard Island and McDonald Islands ( HM )</option>
                                                            <option value='VA' <? if(in_array('VA',$countryarr)){ echo 'selected'; } ?>>Holy See (Vatican City State) ( VA )</option>
                                                            <option value='HN' <? if(in_array('HN',$countryarr)){ echo 'selected'; } ?>>Honduras ( HN )</option>
                                                            <option value='HK' <? if(in_array('HK',$countryarr)){ echo 'selected'; } ?>>Hong Kong ( HK )</option>
                                                            <option value='HU' <? if(in_array('HU',$countryarr)){ echo 'selected'; } ?>>Hungary ( HU )</option>
                                                            <option value='IS' <? if(in_array('IS',$countryarr)){ echo 'selected'; } ?>>Iceland ( IS )</option>
                                                            <option value='IN' <? if(in_array('IN',$countryarr)){ echo 'selected'; } ?>>India ( IN )</option>
                                                            <option value='ID' <? if(in_array('ID',$countryarr)){ echo 'selected'; } ?>>Indonesia ( ID )</option>
                                                            <option value='IQ' <? if(in_array('IQ',$countryarr)){ echo 'selected'; } ?>>Iraq ( IQ )</option>
                                                            <option value='IE' <? if(in_array('IE',$countryarr)){ echo 'selected'; } ?>>Ireland ( IE )</option>
                                                            <option value='IM' <? if(in_array('IM',$countryarr)){ echo 'selected'; } ?>>Isle of Man ( IM )</option>
                                                            <option value='IL' <? if(in_array('IL',$countryarr)){ echo 'selected'; } ?>>Israel ( IL )</option>
                                                            <option value='IT' <? if(in_array('IT',$countryarr)){ echo 'selected'; } ?>>Italy ( IT )</option>
                                                            <option value='JM' <? if(in_array('JM',$countryarr)){ echo 'selected'; } ?>>Jamaica ( JM )</option>
                                                            <option value='JP' <? if(in_array('JP',$countryarr)){ echo 'selected'; } ?>>Japan ( JP )</option>
                                                            <option value='JE' <? if(in_array('JE',$countryarr)){ echo 'selected'; } ?>>Jersey ( JE )</option>
                                                            <option value='JO' <? if(in_array('JO',$countryarr)){ echo 'selected'; } ?>>Jordan ( JO )</option>
                                                            <option value='KZ' <? if(in_array('KZ',$countryarr)){ echo 'selected'; } ?>>Kazakhstan ( KZ )</option>
                                                            <option value='KE' <? if(in_array('KE',$countryarr)){ echo 'selected'; } ?>>Kenya ( KE )</option>
                                                            <option value='KI' <? if(in_array('KI',$countryarr)){ echo 'selected'; } ?>>Kiribati ( KI )</option>
                                                            <option value='KP' <? if(in_array('KP',$countryarr)){ echo 'selected'; } ?>>Korea, Democratic People's Republic of ( KP )</option>
                                                            <option value='KR' <? if(in_array('KR',$countryarr)){ echo 'selected'; } ?>>Korea, Republic of ( KR )</option>
                                                            <option value='XK' <? if(in_array('XK',$countryarr)){ echo 'selected'; } ?>>Kosovo ( XK )</option>
                                                            <option value='KW' <? if(in_array('KW',$countryarr)){ echo 'selected'; } ?>>Kuwait ( KW )</option>
                                                            <option value='KG' <? if(in_array('KG',$countryarr)){ echo 'selected'; } ?>>Kyrgyzstan ( KG )</option>
                                                            <option value='LA' <? if(in_array('LA',$countryarr)){ echo 'selected'; } ?>>Lao People's Democratic Republic ( LA )</option>
                                                            <option value='LV' <? if(in_array('LV',$countryarr)){ echo 'selected'; } ?>>Latvia ( LV )</option>
                                                            <option value='LB' <? if(in_array('LB',$countryarr)){ echo 'selected'; } ?>>Lebanon ( LB )</option>
                                                            <option value='LS' <? if(in_array('LS',$countryarr)){ echo 'selected'; } ?>>Lesotho ( LS )</option>
                                                            <option value='LR' <? if(in_array('LR',$countryarr)){ echo 'selected'; } ?>>Liberia ( LR )</option>
                                                            <option value='LY' <? if(in_array('LY',$countryarr)){ echo 'selected'; } ?>>Libyan Arab Jamahiriya ( LY )</option>
                                                            <option value='LI' <? if(in_array('LI',$countryarr)){ echo 'selected'; } ?>>Liechtenstein ( LI )</option>
                                                            <option value='LT' <? if(in_array('LT',$countryarr)){ echo 'selected'; } ?>>Lithuania ( LT )</option>
                                                            <option value='LU' <? if(in_array('LU',$countryarr)){ echo 'selected'; } ?>>Luxembourg ( LU )</option>
                                                            <option value='MO' <? if(in_array('MO',$countryarr)){ echo 'selected'; } ?>>Macau ( MO )</option>
                                                            <option value='MK' <? if(in_array('MK',$countryarr)){ echo 'selected'; } ?>>Macedonia ( MK )</option>
                                                            <option value='MG' <? if(in_array('MG',$countryarr)){ echo 'selected'; } ?>>Madagascar ( MG )</option>
                                                            <option value='MW' <? if(in_array('MW',$countryarr)){ echo 'selected'; } ?>>Malawi ( MW )</option>
                                                            <option value='MY' <? if(in_array('MY',$countryarr)){ echo 'selected'; } ?>>Malaysia ( MY )</option>
                                                            <option value='MV' <? if(in_array('MV',$countryarr)){ echo 'selected'; } ?>>Maldives ( MV )</option>
                                                            <option value='ML' <? if(in_array('ML',$countryarr)){ echo 'selected'; } ?>>Mali ( ML )</option>
                                                            <option value='MT' <? if(in_array('MT',$countryarr)){ echo 'selected'; } ?>>Malta ( MT )</option>
                                                            <option value='MH' <? if(in_array('MH',$countryarr)){ echo 'selected'; } ?>>Marshall Islands ( MH )</option>
                                                            <option value='MQ' <? if(in_array('MQ',$countryarr)){ echo 'selected'; } ?>>Martinique ( MQ )</option>
                                                            <option value='MR' <? if(in_array('MR',$countryarr)){ echo 'selected'; } ?>>Mauritania ( MR )</option>
                                                            <option value='MU' <? if(in_array('MU',$countryarr)){ echo 'selected'; } ?>>Mauritius ( MU )</option>
                                                            <option value='YT' <? if(in_array('YT',$countryarr)){ echo 'selected'; } ?>>Mayotte ( YT )</option>
                                                            <option value='MX' <? if(in_array('MX',$countryarr)){ echo 'selected'; } ?>>Mexico ( MX )</option>
                                                            <option value='FM' <? if(in_array('FM',$countryarr)){ echo 'selected'; } ?>>Micronesia, Federated States of ( FM )</option>
                                                            <option value='MD' <? if(in_array('MD',$countryarr)){ echo 'selected'; } ?>>Moldova, Republic of ( MD )</option>
                                                            <option value='MC' <? if(in_array('MC',$countryarr)){ echo 'selected'; } ?>>Monaco ( MC )</option>
                                                            <option value='MN' <? if(in_array('MN',$countryarr)){ echo 'selected'; } ?>>Mongolia ( MN )</option>
                                                            <option value='ME' <? if(in_array('ME',$countryarr)){ echo 'selected'; } ?>>Montenegro ( ME )</option>
                                                            <option value='MS' <? if(in_array('MS',$countryarr)){ echo 'selected'; } ?>>Montserrat ( MS )</option>
                                                            <option value='MA' <? if(in_array('MA',$countryarr)){ echo 'selected'; } ?>>Morocco ( MA )</option>
                                                            <option value='MZ' <? if(in_array('MZ',$countryarr)){ echo 'selected'; } ?>>Mozambique ( MZ )</option>
                                                            <option value='MM' <? if(in_array('MM',$countryarr)){ echo 'selected'; } ?>>Myanmar ( MM )</option>
                                                            <option value='NA' <? if(in_array('NA',$countryarr)){ echo 'selected'; } ?>>Namibia ( NA )</option>
                                                            <option value='NR' <? if(in_array('NR',$countryarr)){ echo 'selected'; } ?>>Nauru ( NR )</option>
                                                            <option value='NP' <? if(in_array('NP',$countryarr)){ echo 'selected'; } ?>>Nepal ( NP )</option>
                                                            <option value='NL' <? if(in_array('NL',$countryarr)){ echo 'selected'; } ?>>Netherlands ( NL )</option>
                                                            <option value='AN' <? if(in_array('AN',$countryarr)){ echo 'selected'; } ?>>Netherlands Antilles ( AN )</option>
                                                            <option value='NC' <? if(in_array('NC',$countryarr)){ echo 'selected'; } ?>>New Caledonia ( NC )</option>
                                                            <option value='NZ' <? if(in_array('NZ',$countryarr)){ echo 'selected'; } ?>>New Zealand ( NZ )</option>
                                                            <option value='NI' <? if(in_array('NI',$countryarr)){ echo 'selected'; } ?>>Nicaragua ( NI )</option>
                                                            <option value='NE' <? if(in_array('NE',$countryarr)){ echo 'selected'; } ?>>Niger ( NE )</option>
                                                            <option value='NG' <? if(in_array('NG',$countryarr)){ echo 'selected'; } ?>>Nigeria ( NG )</option>
                                                            <option value='NU' <? if(in_array('NU',$countryarr)){ echo 'selected'; } ?>>Niue ( NU )</option>
                                                            <option value='NF' <? if(in_array('NF',$countryarr)){ echo 'selected'; } ?>>Norfolk Island ( NF )</option>
                                                            <option value='MP' <? if(in_array('MP',$countryarr)){ echo 'selected'; } ?>>Northern Mariana Islands ( MP )</option>
                                                            <option value='NO' <? if(in_array('NO',$countryarr)){ echo 'selected'; } ?>>Norway ( NO )</option>
                                                            <option value='OM' <? if(in_array('OM',$countryarr)){ echo 'selected'; } ?>>Oman ( OM )</option>
                                                            <option value='PK' <? if(in_array('PK',$countryarr)){ echo 'selected'; } ?>>Pakistan ( PK )</option>
                                                            <option value='PW' <? if(in_array('PW',$countryarr)){ echo 'selected'; } ?>>Palau ( PW )</option>
                                                            <option value='PS' <? if(in_array('PS',$countryarr)){ echo 'selected'; } ?>>Palestinian Territory, Occupied ( PS )</option>
                                                            <option value='PA' <? if(in_array('PA',$countryarr)){ echo 'selected'; } ?>>Panama ( PA )</option>
                                                            <option value='PG' <? if(in_array('PG',$countryarr)){ echo 'selected'; } ?>>Papua New Guinea ( PG )</option>
                                                            <option value='PY' <? if(in_array('PY',$countryarr)){ echo 'selected'; } ?>>Paraguay ( PY )</option>
                                                            <option value='PE' <? if(in_array('PE',$countryarr)){ echo 'selected'; } ?>>Peru ( PE )</option>
                                                            <option value='PH' <? if(in_array('PH',$countryarr)){ echo 'selected'; } ?>>Philippines ( PH )</option>
                                                            <option value='PN' <? if(in_array('PN',$countryarr)){ echo 'selected'; } ?>>Pitcairn Islands ( PN )</option>
                                                            <option value='PL' <? if(in_array('PL',$countryarr)){ echo 'selected'; } ?>>Poland ( PL )</option>
                                                            <option value='PT' <? if(in_array('PT',$countryarr)){ echo 'selected'; } ?>>Portugal ( PT )</option>
                                                            <option value='PR' <? if(in_array('PR',$countryarr)){ echo 'selected'; } ?>>Puerto Rico ( PR )</option>
                                                            <option value='QA' <? if(in_array('QA',$countryarr)){ echo 'selected'; } ?>>Qatar ( QA )</option>
                                                            <option value='RE' <? if(in_array('RE',$countryarr)){ echo 'selected'; } ?>>Reunion ( RE )</option>
                                                            <option value='RO' <? if(in_array('RO',$countryarr)){ echo 'selected'; } ?>>Romania ( RO )</option>
                                                            <option value='RU' <? if(in_array('RU',$countryarr)){ echo 'selected'; } ?>>Russian Federation ( RU )</option>
                                                            <option value='RW' <? if(in_array('RW',$countryarr)){ echo 'selected'; } ?>>Rwanda ( RW )</option>
                                                            <option value='BL' <? if(in_array('BL',$countryarr)){ echo 'selected'; } ?>>Saint Barthelemy ( BL )</option>
                                                            <option value='SH' <? if(in_array('SH',$countryarr)){ echo 'selected'; } ?>>Saint Helena ( SH )</option>
                                                            <option value='KN' <? if(in_array('KN',$countryarr)){ echo 'selected'; } ?>>Saint Kitts and Nevis ( KN )</option>
                                                            <option value='LC' <? if(in_array('LC',$countryarr)){ echo 'selected'; } ?>>Saint Lucia ( LC )</option>
                                                            <option value='MF' <? if(in_array('MF',$countryarr)){ echo 'selected'; } ?>>Saint Martin ( MF )</option>
                                                            <option value='PM' <? if(in_array('PM',$countryarr)){ echo 'selected'; } ?>>Saint Pierre and Miquelon ( PM )</option>
                                                            <option value='VC' <? if(in_array('VC',$countryarr)){ echo 'selected'; } ?>>Saint Vincent and the Grenadines ( VC )</option>
                                                            <option value='WS' <? if(in_array('WS',$countryarr)){ echo 'selected'; } ?>>Samoa ( WS )</option>
                                                            <option value='SM' <? if(in_array('SM',$countryarr)){ echo 'selected'; } ?>>San Marino ( SM )</option>
                                                            <option value='ST' <? if(in_array('ST',$countryarr)){ echo 'selected'; } ?>>Sao Tome and Principe ( ST )</option>
                                                            <option value='SA' <? if(in_array('SA',$countryarr)){ echo 'selected'; } ?>>Saudi Arabia ( SA )</option>
                                                            <option value='SN' <? if(in_array('SN',$countryarr)){ echo 'selected'; } ?>>Senegal ( SN )</option>
                                                            <option value='RS' <? if(in_array('RS',$countryarr)){ echo 'selected'; } ?>>Serbia ( RS )</option>
                                                            <option value='SC' <? if(in_array('SC',$countryarr)){ echo 'selected'; } ?>>Seychelles ( SC )</option>
                                                            <option value='SL' <? if(in_array('SL',$countryarr)){ echo 'selected'; } ?>>Sierra Leone ( SL )</option>
                                                            <option value='SG' <? if(in_array('SG',$countryarr)){ echo 'selected'; } ?>>Singapore ( SG )</option>
                                                            <option value='SK' <? if(in_array('SK',$countryarr)){ echo 'selected'; } ?>>Slovakia ( SK )</option>
                                                            <option value='SI' <? if(in_array('SI',$countryarr)){ echo 'selected'; } ?>>Slovenia ( SI )</option>
                                                            <option value='SB' <? if(in_array('SB',$countryarr)){ echo 'selected'; } ?>>Solomon Islands ( SB )</option>
                                                            <option value='SO' <? if(in_array('SO',$countryarr)){ echo 'selected'; } ?>>Somalia ( SO )</option>
                                                            <option value='ZA' <? if(in_array('ZA',$countryarr)){ echo 'selected'; } ?>>South Africa ( ZA )</option>
                                                            <option value='GS' <? if(in_array('GS',$countryarr)){ echo 'selected'; } ?>>South Georgia and the South Sandwich Islands ( GS )</option>
                                                            <option value='ES' <? if(in_array('ES',$countryarr)){ echo 'selected'; } ?>>Spain ( ES )</option>
                                                            <option value='LK' <? if(in_array('LK',$countryarr)){ echo 'selected'; } ?>>Sri Lanka ( LK )</option>
                                                            <option value='SR' <? if(in_array('SR',$countryarr)){ echo 'selected'; } ?>>Suriname ( SR )</option>
                                                            <option value='SJ' <? if(in_array('SJ',$countryarr)){ echo 'selected'; } ?>>Svalbard and Jan Mayen ( SJ )</option>
                                                            <option value='SZ' <? if(in_array('SZ',$countryarr)){ echo 'selected'; } ?>>Swaziland ( SZ )</option>
                                                            <option value='SE' <? if(in_array('SE',$countryarr)){ echo 'selected'; } ?>>Sweden ( SE )</option>
                                                            <option value='CH' <? if(in_array('CH',$countryarr)){ echo 'selected'; } ?>>Switzerland ( CH )</option>
                                                            <option value='TW' <? if(in_array('TW',$countryarr)){ echo 'selected'; } ?>>Taiwan ( TW )</option>
                                                            <option value='TJ' <? if(in_array('TJ',$countryarr)){ echo 'selected'; } ?>>Tajikistan ( TJ )</option>
                                                            <option value='TZ' <? if(in_array('TZ',$countryarr)){ echo 'selected'; } ?>>Tanzania, United Republic of ( TZ )</option>
                                                            <option value='TH' <? if(in_array('TH',$countryarr)){ echo 'selected'; } ?>>Thailand ( TH )</option>
                                                            <option value='TL' <? if(in_array('TL',$countryarr)){ echo 'selected'; } ?>>Timor-Leste ( TL )</option>
                                                            <option value='TG' <? if(in_array('TG',$countryarr)){ echo 'selected'; } ?>>Togo ( TG )</option>
                                                            <option value='TK' <? if(in_array('TK',$countryarr)){ echo 'selected'; } ?>>Tokelau ( TK )</option>
                                                            <option value='TO' <? if(in_array('TO',$countryarr)){ echo 'selected'; } ?>>Tonga ( TO )</option>
                                                            <option value='TT' <? if(in_array('TT',$countryarr)){ echo 'selected'; } ?>>Trinidad and Tobago ( TT )</option>
                                                            <option value='TN' <? if(in_array('TN',$countryarr)){ echo 'selected'; } ?>>Tunisia ( TN )</option>
                                                            <option value='TR' <? if(in_array('TR',$countryarr)){ echo 'selected'; } ?>>Turkey ( TR )</option>
                                                            <option value='TM' <? if(in_array('TM',$countryarr)){ echo 'selected'; } ?>>Turkmenistan ( TM )</option>
                                                            <option value='TC' <? if(in_array('TC',$countryarr)){ echo 'selected'; } ?>>Turks and Caicos Islands ( TC )</option>
                                                            <option value='TV' <? if(in_array('TV',$countryarr)){ echo 'selected'; } ?>>Tuvalu ( TV )</option>
                                                            <option value='UG' <? if(in_array('UG',$countryarr)){ echo 'selected'; } ?>>Uganda ( UG )</option>
                                                            <option value='UA' <? if(in_array('UA',$countryarr)){ echo 'selected'; } ?>>Ukraine ( UA )</option>
                                                            <option value='AE' <? if(in_array('AE',$countryarr)){ echo 'selected'; } ?>>United Arab Emirates ( AE )</option>
                                                            <option value='GB' <? if(in_array('GB',$countryarr)){ echo 'selected'; } ?>>United Kingdom ( GB )</option>
                                                            <option value='US' <? if(in_array('US',$countryarr)){ echo 'selected'; } ?>>United States ( US )</option>
                                                            <option value='UM' <? if(in_array('UM',$countryarr)){ echo 'selected'; } ?>>United States Minor Outlying Islands ( UM )</option>
                                                            <option value='UY' <? if(in_array('UY',$countryarr)){ echo 'selected'; } ?>>Uruguay ( UY )</option>
                                                            <option value='UZ' <? if(in_array('UZ',$countryarr)){ echo 'selected'; } ?>>Uzbekistan ( UZ )</option>
                                                            <option value='VU' <? if(in_array('VU',$countryarr)){ echo 'selected'; } ?>>Vanuatu ( VU )</option>
                                                            <option value='VE' <? if(in_array('VE',$countryarr)){ echo 'selected'; } ?>>Venezuela ( VE )</option>
                                                            <option value='VN' <? if(in_array('VN',$countryarr)){ echo 'selected'; } ?>>Vietnam ( VN )</option>
                                                            <option value='VG' <? if(in_array('VG',$countryarr)){ echo 'selected'; } ?>>Virgin Islands, British ( VG )</option>
                                                            <option value='VI' <? if(in_array('VI',$countryarr)){ echo 'selected'; } ?>>Virgin Islands, U.S. ( VG )</option>
                                                            <option value='WF' <? if(in_array('WF',$countryarr)){ echo 'selected'; } ?>>Wallis and Futuna ( WF )</option>
                                                            <option value='EH' <? if(in_array('EH',$countryarr)){ echo 'selected'; } ?>>Western Sahara ( EH )</option>
                                                            <option value='YE' <? if(in_array('YE',$countryarr)){ echo 'selected'; } ?>>Yemen ( YE )</option>
                                                            <option value='ZM' <? if(in_array('ZM',$countryarr)){ echo 'selected'; } ?>>Zambia ( ZM )</option>
                                                        </select>
                    </div>
                                </div>
                                </div>



                                <div class="row form-group">
                                <div class="col-md-3" align=right>
                                <label>Category of the campaign :</label>
                                </div>
                                <div class="col-md-8">
                                        
                                    <div id="cas" >
                                        <div class="clearfix" style="margin-bottom:5px;"></div>
                                            <input type="hidden" id="techid" name="techid" value="<?php echo $categoryarr[0];?>">
                                            <select name="category[]" id="category" <?php echo $isMultipe; ?>  autocomplete=off>
                                            <?php
                                                while ($categoryRow = mysql_fetch_assoc($catquery)) {
                                                ?>
                                                    <option value='<?php echo $categoryRow['category_id']; ?>' <?php if(in_array($categoryRow['category_id'],$categoryarr)){ echo 'selected'; } ?>><?php echo $categoryRow['categoryname'];?></option>
                                            <?php }?>
                                            
                                        </select>

                                        <i class="fa fa-info-circle fa-fw" style="line-height:16px;margin-top: 12px;"  data-toggle="tooltip" title="Publisher selection is based on the category selection" ></i> 
                                    </div>
                                </div>
                                </div>

                                <div class="row form-group">
                                <div class="col-md-3" align=right>
                                <label>Publishers :</label>
                                </div>
                                <div class="col-md-8">
                                        
                                        <div class="radio radio-inline" style="width:35%">
                                        <input id=ptall type="radio" name="pt" value="all" style="float:left;" <? if(($campaign['publishertargeting_all'] == 1) || $_REQUEST['pt']=='all') { echo 'checked'; }  ?> autocomplete=off onchange="document.getElementById('pts').style.display='none';decrminbid(0.30);"/>
                                        <label for=ptall style="font-weight:400; margin-right:10px;">
                                            All publishers
                                        </label>
                                        </div>
                                         
                                        <div class="radio radio-inline radio-success" style="width:60%;">
                                        <input id=ptselected class="publisher_remove_all_selected" type="radio" name="pt" value="selected" style="float:left;" <? if(!empty($publishersarr) && $campaign[publishertargeting]=='1' && $campaign[publishertargeting_all] == 0 || $_REQUEST['pt']=='selected') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('pts').style.display='';incrminbid(0.30);"/>
                                        <label for=ptselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip">
                                            Whitelist publishers &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        </label>
                                        <input id=ptselectedexc class="publisher_remove_all_selected" type="radio" name="pt" value="selectedexec" style="float:left;" <? if(!empty($publishersarr) && $campaign[publishertargeting]=='0' && $campaign[publishertargeting_all] == 0 || $_REQUEST['pt']=='selectedexec' ) { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('pts').style.display='';incrminbid(0.30);"/>
                                        <label for=ptselectedexc style="font-weight:400;margin-left:10px;" data-toggle="tooltip">
                                            Blacklist publishers
                                        </label>
                                        </div>
                                        
                                        <div id="pts" <? if(($checkslected == 0 && $campaign['publishertargeting_all'] == 1) || $_REQUEST['pt'] =='all') { echo 'style="display:none;"'; } ?>>
                                        <div class="clearfix" style="margin-bottom:5px;"></div>
                                        <select size="3" class="select2" name="publishers[]" id="publishers" multiple autocomplete=off>
                                        <?php
                                           $countpub = 0;
                                            while ($row = mysql_fetch_assoc($resultpublish)) {
                                                if($row["publiser_id"] > 0 ){ 
                                                    echo '<option value="'.$row["publiser_id"].'"';
                                                    if(in_array($row["publiser_id"],$publishersarr)){ echo 'selected'; } 
                                                    echo '>'.$row["publiser_id"].'</option>';
                                                }
                                                     $countpub++;
                                            }
                                        ?>
                                        </select>
                                        </div>
                                </div>
                                </div>
                                <input type ="hidden" name= "countpub" value = "<?php echo $countpub;?> ">

                                <?php
                                       
                                ?>

                                <div class="row form-group">
                                        <div class="col-md-3" align=right>
                                                <label>Subid :</label>
                                        </div>
                                        <div class="col-md-8">
                                                 <div class="radio radio-inline" style="width:35%">
                                                <input id=stall type="radio" name="st" value="all" style="float:left;" <? if((!$subidQueryWhiteResult && !$subidQueryBlackResult) || $_REQUEST['st'] == 'all') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('sts').style.display='none';"/>
                                                <label for=stall style="font-weight:400; margin-right:10px;">
                                                    All publishers subid's
                                                </label>
                                        </div>
                                             
                                        <div class="radio radio-inline radio-success" style="width:60%;">
                                                <input id=stselected type="radio" name="st" value="selected" style="float:left;" <? if($subidQueryWhiteResult || $_REQUEST['st'] == 'selected') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('sts').style.display='';"/>
                                                <label for=stselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip">
                                                    Whitelist publishers subid's &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                </label>
                                                <input id=stselectedexc type="radio" name="st" value="selectedexec" style="float:left;" <? if($subidQueryBlackResult || ($_REQUEST['st'] == 'selectedexec')) { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('sts').style.display='';"/>
                                                <label for=stselectedexc style="font-weight:400;margin-left:10px;" data-toggle="tooltip">
                                                    Blacklist publishers subid's
                                                </label>
                                                <i class="fa fa-info-circle fa-fw" style="line-height:16px;margin-top: 12px;"  data-toggle="tooltip" title="Format: feedId.subid Enter one entry per line: 
                                                    1011.test " ></i>
                                        </div>
                                            <?php 
                                                $dis = 'none';
                                                if($subidQueryWhiteResult ||  $subidQueryBlackResult || $_REQUEST['st'] == 'selectedexec' || $_REQUEST['st'] == 'selected'){
                                                    $dis = 'block';
                                                }
                                             $textAresSubidsFinala = trim($textAresSubids);
                                           
                                            ?>
                                                <textarea id="sts" name="publisher_subid" style="width:100%; display: <?php echo $dis; ?>;" data-toggle="tooltip" title="Format: publisherid.subid"><?php  if(isset($_REQUEST['publisher_subid'])) { echo $_REQUEST['publisher_subid']; } else{ echo 
                                                         $textAresSubidsFinala ; }


                                                  ?></textarea>
                                        </div>
                                </div>


                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                    <label>Devices :</label>
                                    </div>
                                    <div class="col-md-8">

                                        <?php 
                                    if($dv != ''){
                                         $devicetypearr = $dv;
                                    }
                                
                                    
                                ?>
                                        
                                        <?php if($devicetypearr == 2){ 

                                                

                                            ?>


                                                <input type="hidden" name="devicetype"  id="device_type_selection" value="<?php echo $devicetypearr ?>">

                                            <div class="radio radio-inline" style="width:35%">
                                                <input id=dvall type="radio" class="device_type_selection" name="dv" value="2" style="float:left;" checked autocomplete=off />
                                                <label for=dvall style="font-weight:400; margin-right:10px;">
                                                    Desktop
                                                </label>
                                            </div>



                                             
                                            <div class="radio radio-inline radio-success" style="width:50%">
                                                <input id=dvselected type="radio" class="device_type_selection" name="dv" value="4" style="float:left;"  autocomplete=off />
                                                <label for=dvselected style="font-weight:400;margin-left:10px;"  >
                                                    Mobile
                                                </label>
                                            </div>

                                        <?php } else { ?>

                                                <div class="radio radio-inline" style="width:35%">
                                                    <input id=dvall type="radio" name="dv" value="2" style="float:left;" class="device_type_selection"  autocomplete=off />
                                                    <label for=dvall style="font-weight:400; margin-right:10px;">
                                                        Desktop
                                                    </label>
                                                </div>
                                                 
                                                <div class="radio radio-inline radio-success" style="width:50%">
                                                    <input id=dvselected class="device_type_selection"  type="radio" name="dv" value="4" style="float:left;" checked autocomplete=off />

                                                    <label for=dvselected style="font-weight:400;margin-left:10px;" >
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
                                            if((int)$devicetypearr == 2 || $devicetypearr == '2'){
                                                $a = array(28,15,14);
                                            }else{
                                                $a =array(0,13,2,27,8);
                                            }
                                            ?>
                                        <input id="osall" type="radio" name="os" value="all" style="float:left;" <?  if(array_diff($a,$opsysarr)) { echo ''; }else{ echo'checked'; } ?> autocomplete=off onchange="document.getElementById('oss').style.display='none';decrminbid(0.30);"/>
                                        <label for="osall" style="font-weight:400; margin-right:10px;">
                                            All operating systems
                                        </label>
                                        </div>
                                         
                                    <div class="radio radio-inline radio-success" style="width:50%">
                                        <input id="osselected" type="radio" name="os" value="selected" style="float:left;" <?  if(array_diff($a,$opsysarr)) { echo 'checked'; }else{ echo''; } ?> autocomplete=off onchange="document.getElementById('oss').style.display='';incrminbid(0.30);"/>
                                        <label for="osselected" style="font-weight:400;margin-left:10px;" data-toggle="tooltip" title="Operating system targeting increases the minimum bid by $0.20 USD">
                                            Selected operating systems
                                        </label>
                                        </div>
                                        
                                    <div id="oss" <? if(array_diff($a,$opsysarr)){ echo''; } else{ echo 'style="display:none;"'; } ?>>
                                        <div class="clearfix" style="margin-bottom:5px;"></div>
                                            <select name="opsys[]" id="opsys" multiple autocomplete=off>
                                            <option value="28" class="pc__os disabledDiv" <?php if(in_array('28',$a)){ echo 'selected'; } ?>>Windows</option>
                                            <option value="15" class="pc__os disabledDiv" <?php if(in_array('15',$a)){ echo 'selected'; } ?>>Mac OS</option>
                                            <option value="14" class="pc__os disabledDiv" <?php if(in_array('14',$a)){ echo 'selected'; } ?>>Linux</option>
                                            <option value="0" class="mobile__os" <?php if(in_array('0',$a)){ echo 'selected'; } ?>>Other OS</option>
                                            <option value="13" class="mobile__os" <?php if(in_array('13',$a)){ echo 'selected'; } ?>>iOS</option>
                                            <option value="2" class="mobile__os" <?php if(in_array('2',$a)){ echo 'selected'; } ?>>Android</option>
                                            <option value="27" class="mobile__os" <?php if(in_array('27',$a)){ echo 'selected'; } ?>>WebOS</option>
                                            <option value="8" class="mobile__os" <?php if(in_array('8',$a)){ echo 'selected'; } ?>>ChromeOS</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>


                                    <div class="row form-group mobile_doain_targeting_visible">
                                        <div class="col-md-3" align=right>
                                            <label>Domain targeting :</label>
                                        </div>
                                        <div class="col-md-8">
                                             <div class="radio radio-inline" style="width:35%">
                                            <input id=dtall type="radio" name="dt" value="all" style="float:left;" <? if($domainQueryAllResult && !$domainQueryWhiteResult && !$domainQueryBlackResult || $domainQueryOtherResult ) { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dts').style.display='none';"/>
                                            <label for=dtall style="font-weight:400; margin-right:10px;">
                                              All Domain's
                                            </label>
                                        </div>
                                             
                                        <div class="radio radio-inline radio-success" style="width:60%;">
                                            <input id=dtselected type="radio" name="dt" value="selected" style="float:left;" <? if(!$domainQueryAllResult && $domainQueryWhiteResult && !$domainQueryBlackResult) { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dts').style.display='';"/>
                                            <label for=dtselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip">
                                              Whitelist Domain's &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            </label>
                                            <input id=dtselectedexc type="radio" name="dt" value="selectedexec" style="float:left;" <? if(($domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult) || (!$domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult)) { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dts').style.display='';"/>
                                            <label for=dtselectedexc style="font-weight:400;margin-left:10px;" data-toggle="tooltip">
                                              Blacklist Domain's
                                            </label>
                                             <i class="fa fa-info-circle fa-fw" style="line-height:16px;margin-top: 12px;"  data-toggle="tooltip" title="Format: yeesshh.com or www.yeesshh.com Enter one entry per line: yeesshh.com 
                                            www.yeesshh.com." ></i> 
                                        </div>
                                          <?php 
                                            $dis = 'none';
                                            if((!$domainQueryAllResult && $domainQueryWhiteResult && !$domainQueryBlackResult) ||  (($domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult) || (!$domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult)) ){
                                              $dis = 'block';
                                            }
                                          ?>
                                            <textarea id="dts" name="domain_targeted" style="width:100%; display: <?php echo $dis; ?>;" data-toggle="tooltip" title="Format: One domain per line (Press Enter to add new domain.)"><?php  print_r( $textAresDomains);  ?></textarea>
                                        </div>
                                    </div>

                                <div class="row form-group mobile__carrier_row disabledDiv">
                                    <div class="col-md-3" align=right>
                                        <label>Mobile Carrier :</label>
                                    </div>
                                    <div class="col-md-8">
                                        
                                        <div class="radio radio-inline" style="width:35%">
                                        <input id=mcall type="radio" name="mc" value="all" style="float:left;" <? if($campaign[mobilecarrier]=='0') { echo 'checked'; } if($campaign[mobilecarrier]=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('mcs').style.display='none';decrminbid(0.30);"/>
                                        <label for=mcall style="font-weight:400; margin-right:10px;">
                                            All carriers
                                        </label>
                                        </div>
                                         
                                        <div class="radio radio-inline radio-success" style="width:50%">
                                        <input id=mcselected type="radio" name="mc" value="selected" style="float:left;" <? if($campaign[mobilecarrier]!='0') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('mcs').style.display='';incrminbid(0.30);"/>
                                        <label for=mcselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip">
                                            Selected carriers
                                        </label>
                                        </div>
                                        
                                        <div id="mcs" <? if($campaign[mobilecarrier]=='0') { echo 'style="display:none;"'; } ?>>
                                        <div class="clearfix" style="margin-bottom:5px;"></div>
                                                        <label for="filter">Search</label>
                                                     
                                                         <input id='filter' class='k-textbox'/>
                                                        <div id="mobilecarrier_view"></div>
                                                        <input type="hidden" name="mobilecarrier" id="mobilecarrier">

                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group mobile__brands__row disabledDiv" >
                                    <div class="col-md-3" align=right>
                                        <label>Mobile Brands :</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="radio radio-inline" style="width:35%">
                                            <input id=dball type="radio" name="db" value="all"  style="float:left;" <? if($campaign[devicebrand]=='0') { echo 'checked'; } if($campaign[devicebrand]=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dbs').style.display='none';decrminbid(0.30);"/>
                                            <label for=dball style="font-weight:400; margin-right:10px;">
                                                All brands
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-success" style="width:50%">
                                            <input id=dbselected type="radio" name="db" value="selected"  style="float:left;" <? if($campaign[devicebrand]!='0') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('dbs').style.display='';incrminbid(0.30);"/>
                                            <label for=dbselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip">
                                                Selected brands
                                            </label>
                                        </div>
                                            
                                        <div id="dbs" <? if($campaign[devicebrand]=='0') { echo 'style="display:none;"'; } ?>>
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
                                <div class="row form-group mobile__connection_row disabledDiv">
                                    <div class="col-md-3" align=right>
                                        <label>Connection Type :</label>
                                    </div>
                                    <div class="col-md-8">
                                            
                                            <div class="radio radio-inline" style="width:35%">
                                            <input id=ctall type="radio" name="ct" value="all" style="float:left;" <? if($campaign['connectiontype']=='0') { echo 'checked'; } if($campaign['connectiontype']=='') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('cts').style.display='none';decrminbid(0.30);"/>
                                            <label for=ctall style="font-weight:400; margin-right:10px;">
                                                All devices
                                            </label>
                                            </div>
                                             
                                            <div class="radio radio-inline radio-success" style="width:50%">
                                            <input id=ctselected type="radio" name="ct" value="selected" style="float:left;" <? if($campaign['connectiontype']!='0') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('cts').style.display='';incrminbid(0.30);"/>
                                            <label for=ctselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip">
                                                Selected devices
                                            </label>
                                            </div>
                                            
                                            <div id="cts" <? if($campaign['connectiontype']=='0') { echo 'style="display:none;"'; } ?>>
                                            <div class="clearfix" style="margin-bottom:5px;"></div>
                                                            <select class="select2" name="connectiontype[]" id="connectiontype" multiple autocomplete=off>
                                                                    <option value="1" <? if(in_array('1',$connectiontypearr)){ echo 'selected'; } ?>>Wi-Fi</option>
                                                                    <option value="2" <? if(in_array('2',$connectiontypearr)){ echo 'selected'; } ?>>Cellular</option>
                                                            </select>
                                            </div>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                    <label>Browsers :</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="radio radio-inline" style="width:35%">
                                            <input id="brall" type="radio" name="br" value="all" style="float:left;" <? if(array_diff($b,$browserarr)){ echo''; }else { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('brs').style.display='none';decrminbid(0.30);"/>
                                            <label for="brall" style="font-weight:400; margin-right:10px;">
                                                All browsers
                                            </label>
                                            </div>
                                             
                                        <div class="radio radio-inline radio-success" style="width:50%">
                                            <input id="brselected" type="radio" name="br" value="selected" style="float:left;" <? if(array_diff($b,$browserarr)) { echo 'checked'; }else{ echo''; } ?> autocomplete=off onchange="document.getElementById('brs').style.display='';incrminbid(0.30);"/>
                                            <label for="brselected" style="font-weight:400;margin-left:10px;" data-toggle="tooltip" title="Browser targeting increases the minimum bid by $0.20 USD">
                                                Selected browsers
                                            </label>
                                            </div>
                                            
                                        <div id="brs" <? if(array_diff($b,$browserarr)){ echo''; }else{ echo 'style="display:none;"'; } ?>>
                                            <div class="clearfix" style="margin-bottom:5px;"></div>


                                      
                                                <select name="browser[]" id="browser" class="select2" multiple autocomplete=off>
                                                <option value="1" <?php if(in_array('1',$browserarr)){ echo 'selected'; } ?>>Chrome</option>
                                                <option value="2" <?php if(in_array('2',$browserarr)){ echo 'selected'; } ?>>Microsoft Edge</option>
                                                <option value="3" <?php if(in_array('3',$browserarr)){ echo 'selected'; } ?>>Firefox</option>
                                                <option value="4" <?php if(in_array('4',$browserarr)){ echo 'selected'; } ?>>Safari</option>
                                                <option value="5" <?php if(in_array('5',$browserarr)){ echo 'selected'; } ?>>Opera</option>
                                                <option value="6" <?php if(in_array('6',$browserarr)){ echo 'selected'; } ?>>Samsung Browser</option>
                                                <option value="7" <?php if(in_array('7',$browserarr)){ echo 'selected'; } ?>>Huawei Browser</option>
                                                <option value="8" <?php if(in_array('8',$browserarr)){ echo 'selected'; } ?>>UC Browser</option>
                                                <option value="9" <?php if(in_array('9',$browserarr)){ echo 'selected'; } ?>>Webview</option>
                                                <option value="10" <?php if(in_array('10',$browserarr)){ echo 'selected'; } ?>>Other</option>
                                                </select>
                                            </div>
                                    </div>
                                </div>
                                


                                <div class="row form-group">
                                            <div class="col-md-3" align=right>
                                            <label style="line-height:16px;">Bid per thousand impressions :</label>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="input-group" data-toggle="tooltip" title="Maximum bid must be equal or above the minimum bid.">
                                                    <span class="input-group-addon">$</span>

                                                    <?php
                                                    if(isset($_REQUEST['daily_limit'])){
                                                        $dailymax = $_REQUEST['maxbid'];
                                                    }else{
                                                        $dailymax =  $campaign[cpm];
                                                    }

                                                    ?>
                                        <input type="text" class="form-control" name="maxbid" id="maxbid" value="<?=$dailymax;?>" autocomplete="off" ><span class="input-group-addon">USD</span>
                                        </div>
                                                    </div>
                                            <div class="clicklink plr15">
                                                    <i class="fa fa-info-circle fa-fw"></i><a target="_blank" class="recomen_mobile_desktop_link" href="https://www.yeesshh.com/volumes-and-bids-desktop/?country=all&changeBid=volumes-and-bids-desktop">click here to see recommended bid</a>
                                            </div>
                                </div>

                                    
                                <?php
                                             
                                                $dailyLimitVal =  $campaign['daily_limit'];
                                               
                                                $dailyBudgetLimitVal = (int) $campaign['daily_budget_limit'];
                                                $limitValue = '';

                                                
                                            if($checkslected == 0){    

                                                if($dailyLimitVal && $dailyLimitVal > 0){ 
                                                        $limitValue = $dailyLimitVal;
                                                        $dlimit2 = "checked";
                                                        $dlimit1 = "";
                                                        $dlimit3 = "";
                                                }elseif($dailyBudgetLimitVal && $dailyBudgetLimitVal > 0){
                                                        $limitValue = $dailyBudgetLimitVal;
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
                                            }else{
                                              
                                                if( $_REQUEST['dlimit'] == 2){ 
                                                        $limitValue = $_REQUEST['daily_limit'];
                                                        $dlimit2 = "checked";
                                                        $dlimit1 = "";
                                                        $dlimit3 = "";
                                                }elseif($_REQUEST['dlimit'] == 3 ){
                                                        $limitValue = $_REQUEST['daily_limit'];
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
                                            }
                                         

                                ?>    
        
                                
                                <div class="row form-group">
                                        <div class="col-md-3" align=right>
                                                <label style="line-height:16px;">Daily limit :</label>
                                        </div>
                                        <div class="col-md-5">                  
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
                                                <label for="dailyLimitCapping" style="font-weight:400; margin-right:10px;">Maximum Spend per day.</label>
                                            </div>

                                            <div class="onchnae_dsf"></div>

                                        

                                                <?php if($dlimit2 == 'checked'){ ?>

                                                     <div class="input-group onchnae_dsf_adasdsad" id= "dailyLimit" data-toggle="tooltip" title="Maximum amount of impressions per day." style="margin: 12px 0 0;"><input type="text" class="form-control" name="daily_limit" id="daily_limit" value="<?php echo $limitValue ?>" autocomplete="off"></div>

                                                <?php } elseif ( $dlimit3 == 'checked') { ?>

                                                  <div class="input-group onchnae_dsf_adasdsad" id= "dailyLimit" data-toggle="tooltip" title="Maximum Spend per day." style="margin: 12px 0 0;"><input type="text" class="form-control" name="daily_limit" id="daily_limit" value="<?php echo $limitValue ?>" autocomplete="off"></div>

                                                <?php } ?>

                                          
                                           
                                        </div>
                                </div>
                                <?php
                                if($campaign['blacklisting']){ $blacklistingYes = "checked"; }else{ $blacklistingNo = "checked"; }
                                ?>
                                <div class="row form-group">
                                        <div class="col-md-3 cmntext" align="right">
                                                 <label style="line-height:16px;margin-top: 12px;">Blacklisting enabled:</label>
                                        </div>
                                        <div class="col-md-4">                  
                                                <div class="radio radio-inline" >
                                                        <input  type="radio" id = "blacklistingYes"  onclick="handleClick(this);" name="blacklisting" class="blacklisting" value="1" style="float:left;"  <?php  echo $blacklistingYes ;     ?>  >
                                                        <label for="blacklistingYes" style="font-weight:400; margin-right:10px;">Yes</label>
                                                </div>
                                                <div class="radio radio-inline" >
                                                        <input  type="radio" name="blacklisting" id = "blacklisting"  onclick="handleClick(this);" class="blacklisting" value="0" style="float:left;" <?php  echo $blacklistingNo ;     ?> >
                                                        <label for="blacklistingNone" style="font-weight:400; margin-right:10px;">No</label>
                                                </div>
                                                <i class="fa fa-info-circle fa-fw" style="line-height:16px;margin-top: 12px;"  data-toggle="tooltip" title="   The system will automatically stop sending traffic from any source (publishersubid) which does not convert within the specified “max impressions”." ></i>
                                                <div class="input-group" id= "blacklistingNumber" data-toggle="tooltip" title="Maximum amount of impressions per day." style="margin: 12px 0 0;">
                                                        <label for="blacklisting_value">Max impressions</label>
                                                        <input type="text" class="form-control" name="blacklisting_value" id="blacklisting_value" value="<?= $campaign[blacklisting]; ?>" autocomplete="off">
                                                </div>
                                        </div>
                                </div>

                               <?php if( (($campaign['budget'] == "0") || is_null($campaign['budget'])) && ($campaign['campaign_budget'] == "0") ){ ?>
                               
                                <?php }else{ ?>

                                    <div class="row form-group">
                                    <div class="col-md-3" align=right>
                                    <label>Remaining budget :</label>
                                    </div>
                                    <div class="col-md-8">
                                        $<?=number_format($campaign[budget],2);?> USD<br>
                                        <small>To add or retract funds for this campaign access the "Campaigns" section and use the "Add funds" / "Retract funds" options.</small>
                                    </div>
                                </div>
                                    
                                <?php } ?>
                                

                                <div class="row form-group">
                                <div class="col-md-3" align=right>
                                <label>Day parting :</label>
                                </div>
                                <div class="col-md-9">
                                    <div class="mobtablestyle">
                                        <table> 
                                                <tr>
                                                        <th>Day/Hour&nbsp;&nbsp;</th>
                                                        <?php for($i=0;$i<=23;$i++) {?>
                                                                <th style="padding-left:5px;"><?php echo $i;?></th>
                                                        <?php } ?>
                                                </tr>
                                                <tr>
                                                        <td>Monday&nbsp;&nbsp;</td>
                                                        <?php for($i=0;$i<=23;$i++) {?>
                                                            <td><input type="checkbox" id="dh-1-<?php echo $i;?>" name="dayparting[]" value="1-<?php echo $i;?>" <? if(in_array('1-'.$i,$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-1-<?php echo $i;?>" name="dh-1-<?php echo $i;?>_lbl" class="css-label med elegant"></label></td>
                                                        <?php } ?>
                                                        
                                                </tr>
                                                <tr>
                                                        <td>Tuesday&nbsp;&nbsp;</td>
                                                        <?php for($i=0;$i<=23;$i++) {?>
                                                            <td><input type="checkbox" id="dh-2-<?php echo $i;?>" name="dayparting[]" value="2-<?php echo $i;?>" <? if(in_array('2-'.$i,$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-2-<?php echo $i;?>" name="dh-2-<?php echo $i;?>_lbl" class="css-label med elegant"></label></td>
                                                        <?php } ?>
                                                </tr>
                                                <tr>
                                                        <td>Wednesday&nbsp;&nbsp;</td>
                                                        <?php for($i=0;$i<=23;$i++) {?>
                                                            <td><input type="checkbox" id="dh-3-<?php echo $i;?>" name="dayparting[]" value="3-<?php echo $i;?>" <? if(in_array('3-'.$i,$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-3-<?php echo $i;?>" name="dh-3-<?php echo $i;?>_lbl" class="css-label med elegant"></label></td>
                                                        <?php } ?>
                                                </tr>
                                                <tr>
                                                        <td>Thursday&nbsp;&nbsp;</td>
                                                        <?php for($i=0;$i<=23;$i++) {?>
                                                            <td><input type="checkbox" id="dh-4-<?php echo $i;?>" name="dayparting[]" value="4-<?php echo $i;?>" <? if(in_array('4-'.$i,$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-4-<?php echo $i;?>" name="dh-4-<?php echo $i;?>_lbl" class="css-label med elegant"></label></td>
                                                        <?php } ?>     
                                                </tr>
                                                <tr>
                                                        <td>Friday&nbsp;&nbsp;</td>
                                                        <?php for($i=0;$i<=23;$i++){?>
                                                            <td><input type="checkbox" id="dh-5-<?php echo $i;?>" name="dayparting[]" value="5-<?php echo $i;?>" <? if(in_array('5-'.$i,$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-5-<?php echo $i;?>" name="dh-5-<?php echo $i;?>_lbl" class="css-label med elegant"></label></td>
                                                        <?php }?>  
                                                </tr>
                                                <tr>
                                                        <td>Saturday&nbsp;&nbsp;</td>
                                                        <?php for($i=0;$i<=23;$i++){?>
                                                            <td><input type="checkbox" id="dh-6-<?php echo $i;?>" name="dayparting[]" value="6-<?php echo $i;?>" <? if(in_array('6-'.$i,$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-6-<?php echo $i;?>" name="dh-6-<?php echo $i;?>_lbl" class="css-label med elegant"></label></td>
                                                        <?php }?>
                                                </tr>
                                                <tr>
                                                        <td>Sunday&nbsp;&nbsp;</td>
                                                        <?php
                                                            for($i=0;$i<=23;$i++){?>
                                                            <td><input type="checkbox" id="dh-7-<?php echo $i;?>" name="dayparting[]" value="7-<?php echo $i;?>" <? if(in_array('7-'.$i,$dpartarr) || $dayparting==''){ echo 'checked="checked"'; } ?> class="css-checkbox med"/><label for="dh-7-<?php echo $i;?>" name="dh-7-<?php echo $i;?>_lbl" class="css-label med elegant"></label></td>
                                                        <?php }?>
                                                </tr>
                                        </table>
                                    </div>
                                        
                                    <div class="time_zone_paltform  text-right col-md-9" style="margin-top: 10px;"><b>Time Zone: Pacific Standard Time (PST)</b></div>
                                        
                                </div>
                                </div>

                                <div class="row form-group">
                                <div class="col-md-3" align=right>
                                <label>Delivery speed :</label>
                                </div>
                                <div class="col-md-8">
                                        
                                        <div class="radio radio-inline" style="width:35%">
                                        <input id="dspeedasap" type="radio" name="dspeed" value="asap" style="float:left;" <? if($campaign[delivery_speed]=='asap') { echo 'checked'; } if($campaign[delivery_speed]=='') { echo 'checked'; } ?> />
                                        <label for="dspeedasap" style="font-weight:400; margin-right:10px;">
                                            A.S.A.P.
                                        </label>
                                        </div>
                                         
                                        <div class="radio radio-inline" style="width:50%">
                                        <input id="dspeedasapeven" type="radio" name="dspeed" value="even" style="float:left;" <? if($campaign[delivery_speed]=='even') { echo 'checked'; } ?> autocomplete=off/>
                                        <label for="dspeedasapeven" style="font-weight:400;margin-left:10px;">
                                            Even delivery
                                        </label>
                                        </div>
                                        
                                </div>
                                </div>

                                <div class="row form-group">
                                <div class="col-md-3" align=right>
                                <label style="line-height:16px;">Frequency :</label>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group" data-toggle="tooltip" title="Maximum clicks / visitor. 0 = no limit.">
                                        <input type="number" min=0 class="form-control" name="frequency" id="frequency" value="<?=htmlspecialchars($campaign[frequency_value]==""?"5":$campaign[frequency_value],ENT_QUOTES);?>" autocomplete="off">
                                        <span class="input-group-addon">per</span>
                                        <select name="frequencyperiod" id="frequencyperiod" class="form-control">
                                                <option <?=htmlspecialchars($campaign[frequency_interval]=="Minute"?"selected":"",ENT_QUOTES);?> >Minute</option>
                                                <option <?=htmlspecialchars($campaign[frequency_interval]=="Hour"?"selected":"",ENT_QUOTES);?> >Hour</option>
                                                <option <?=htmlspecialchars($campaign[frequency_interval]=="Day"||$campaign[frequency_interval]==""?"selected":"",ENT_QUOTES);?> >Day</option>
                                        </select>
                                    </div>
                                </div>
                                </div>
                                
     
                                <div class="row form-group">
                                <div class="col-md-3" align=right>
                                <label>Allow adult traffic :</label>
                                </div>
                                <div class="col-md-3">
                        <select name="allow_adult" id="allow_adult" class="form-control">
                        <option value='0' <? if($campaign[allow_adult]=='0'){ echo 'selected'; } ?>>No</option>
                        <option value='1' <? if($campaign[allow_adult]=='1'){ echo 'selected'; } ?>>Yes</option>
                        </select>
                                </div>
                                </div>
     
                                <div class="row form-group">
                                <div class="col-md-3" align=right>
                                <label>Adult related campaign :</label>
                                </div>
                                <div class="col-md-3">
                        <select name="adult_content" id="adult_content"  class="form-control">
                        <option value='0' <? if($campaign[adult_content]=='0'){ echo 'selected'; } ?>>No</option>
                        <option value='1' <? if($campaign[adult_content]=='1'){ echo 'selected'; } ?>>Yes</option>
                        </select>
                                </div>
                                <div class="col-md-6 btmifcmpgncont">
                                If your campaign has adult related content please select the "Yes" option. Failing to do so if your campaign contains adult related content will lead to your account termination.
                                </div>
                                </div>

                                
                </div>

                <div class="">
                    
                <div class="box-footer" align=right>
                    <button type="submit" name="dosub" class="btn btn-danger">Save changes</button>
                </div>
                </div>
                </form>
            </div>
     </div>
     
     

                    </div>
                    
                    

                    </section>
                </div><!-- /.container -->
            </div><!-- /.content-wrapper -->
            <footer class="main-footer">
                <div class="container">
                    Copyright protected &copy; 2010-<?=date("Y");?> <b>Yeesshh Ltd.</b> All rights reserved.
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

        <link rel="stylesheet" href="../css/common.min.css" />
        <link rel="stylesheet" href="../css/default.min.css" />
        <link rel="stylesheet" href="../css/default.mobile.min.css" />
        <script src="../js/all.min.js"></script>
        <script src="../fnon.min.js"></script>
        <script>


            $(document).ready(function () {
                if($('#coall').is(':checked')) { 
                    $('#country').select2('destroy').find('option').prop('selected', 'selected').end().select2();
                }

                $('#coall').on('click',function(){
                    $('#country').select2('destroy').find('option').prop('selected', 'selected').end().select2();    
                });

                $('#coselected').on('click',function(){
                    $('#country').select2('destroy').find('option').prop('selected', false).end().select2();    
                });

                 $('.infotoggle a').click(function(){
                    $('.landurlbox').slideToggle();
                });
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

                function handleClick(myRadio) {
                        if(myRadio.value == 0){
                                $('#blacklistingNumber').hide();
                                $('#blacklisting_value').val('');
                        }else{
                                $('#blacklistingNumber').show();
                        }
                }
                
                var showBrands = false;
                var mobileOS = false;
                var pcOS = false;
                
                $( "#devicetype option:selected" ).each(function(i, val) {
                     if($( this ).val() == 2 || $( this ).val() == 3){
                                showBrands = true;
                                mobileOS = true;
                        }
                        if($( this ).val() == 1){ 
                                pcOS = true;
                        }
                });
                


            
                $("#country").select2();
                $("#publishers").select2();
                $("#browser").select2();
                var catid = $('#techid').val();
                if(catid == '109' ){
                $("#category").select2({
                    minimumResultsForSearch: Infinity,
                    selectOnClose: false
                });
                }else{
                   $("#category").select2();
                }
                $("#devicebrand").select2();
                $("#opsys").select2();
                $("#domain_targeted").select2();


                $("#category").on('change', function(e) {
                    var obj =$(this).val();
                    var selectedCategories =  [];
                    selectedCategories.push(obj);

                   

                    $.ajax('/ajax_get_publisher_by_categories.php', {
                        type: 'POST', 
                        data: { categories: selectedCategories }, 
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


                var $devicetype = $("#devicetype");
                $devicetype.select2();

             
                $devicetype.on("change", function (e) { 

                var tags = $devicetype.select2('data');
                var showBrands = false;
                var mobileOS = false;
                var pcOS = false;
                $.each( tags, function( i, val ) {

                        if(val.id == 2 || val.id == 3){ 
                                showBrands = true;
                                mobileOS = true;
                        }
                        if(val.id == 1){ 
                                pcOS = true;
                        }
                });


                

         });
                
                var $connectiontype = $("#connectiontype");
                $connectiontype.select2();

             
                $connectiontype.on("change", function (e) { 

                     var tags = $connectiontype.select2('data');
                     var showCarrier = false;
                        $.each( tags, function( i, val ) {
                                if(val.id == 2){
                                        showCarrier = true;
                                }
                        });

                        if(showCarrier == true){
                                $('.mobile__carrier_row').removeClass("disabledDiv");
                        }else{
                                $('.mobile__carrier_row').addClass("disabledDiv");
                        }

                });


                $('#dailyLimit').removeClass("disabledDiv");
                 
        
                if($('#dailyLimitNone').is(':checked')) { 
                        $('#dailyLimit').addClass("disabledDiv");
                        $('#daily_limit').val(''); 
                }
                if($('#dailyLimitImpression').is(':checked')) {
                     $('#dailyLimit').removeClass("disabledDiv");
                }
                 if($('#dailyLimitCapping').is(':checked')) {   $('#dailyLimit').removeClass("disabledDiv"); }

                $('#dailyLimitNone').on('click',function(){
                        $('#dailyLimit').addClass("disabledDiv");
                        $('#daily_limit').val('');
                });
               


                $('#dailyLimitImpression').on('click',function(){
                  
                    
                    $('#dailyLimit').removeClass("disabledDiv");
                    $('.onchnae_dsf_adasdsad').remove();
                    $('.onchnae_dsf').html('<div class="input-group" id= "dailyLimit" data-toggle="tooltip" title="Maximum amount of impressions per day." style="margin: 12px 0 0;"><input type="text" class="form-control" name="daily_limit" id="daily_limit" value="<?php echo $campaign['daily_limit'];?>" autocomplete="off"></div>');
                });

                $('#dailyLimitCapping').on('click',function(){

                    $('#dailyLimit').removeClass("disabledDiv");
                    $('.onchnae_dsf_adasdsad').remove();

 

                    $('.onchnae_dsf').html('<div class="input-group" id= "dailyLimit" data-toggle="tooltip" title="Maximum Spend per day." style="margin: 12px 0 0;"><input type="text" class="form-control" name="daily_limit" id="daily_limit" value="<?php echo (int) $campaign['daily_budget_limit'];?>" autocomplete="off"></div>');

                }); 



                
    </script>
    <script>
        function lscript(url){
                document.getElementById("imgscript").src=url;
        }
        
        function onChange(arg) {
                document.getElementById('mobilecarrier').value=this.selectedKeyNames().join("; ");
        }    

                function onClick(e) {
                        var grid = $("#mobilecarrier_view").data("kendoGrid");
                        var row = $(e.target).closest("tr");
                        var dataItem = grid.dataItem(row);
                    
                        var arrayPosition = selectedMobileCarriers.indexOf(dataItem.id);

                        if(row.hasClass("k-state-selected")){
                                console.log("Deselecting");
                                if (arrayPosition != -1) {
                                        selectedMobileCarriers.splice(arrayPosition, 1);
                                }
                        }else{
                                if (arrayPosition == -1) {
                                        selectedMobileCarriers.push(dataItem.ProductID);
                                }
                        }

                        document.getElementById('mobilecarrier').value= selectedMobileCarriers;
                };

                function onClickAll(e) {

                        e = window.event; 
                        var checked = $(e.target).context.checked;

                        var grid = $("#mobilecarrier_view").data("kendoGrid");

                        grid.tbody.find("tr").each(function() { 
                                var $this = $(this);

                                var row = $this.closest("tr");
                                var dataItem = grid.dataItem(row);
                                var arrayPosition = selectedMobileCarriers.indexOf(dataItem.ProductID);

                                if (arrayPosition != -1) {
                                        if(checked === false){
                                                selectedMobileCarriers.splice(arrayPosition, 1);    
                                        }
                                }else{
                                        if(checked === true){
                                                selectedMobileCarriers.push(dataItem.ProductID);
                                        }
                                }

                        });

                        document.getElementById('mobilecarrier').value= selectedMobileCarriers;


                };

        
             $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
                    checkboxClass: 'icheckbox_minimal-red',
                    radioClass: 'iradio_minimal-red'
                });

                $(function() {

                     if($('#blacklisting:checked').val() == 0){
                        $('#blacklistingNumber').hide();
                        $('#blacklisting_value').val('');
                }else{
                        $('#blacklistingNumber').show();
                }
                     $('input[name="startend"]').daterangepicker({
                        "autoUpdateInput": false,
                        "locale": { 
                            "format": "YYYY/MM/DD",
                            "cancelLabel": 'Clear'
                        },
                       
                    });

                  $('input[name="startend"]').on('apply.daterangepicker', function(ev, picker) {
                      $(this).val(picker.startDate.format('YYYY/MM/DD') + ' - ' + picker.endDate.format('YYYY/MM/DD'));
                  });

                  $('input[name="startend"]').on('cancel.daterangepicker', function(ev, picker) {
                      $(this).val('');
                  });

                    
                }); 


                $('#devicetype').change(function(){
                        $("#devicebrand").prop("disabled", false);
                        $("#dball").attr("disabled", false);
                        $("#dbselected").attr("disabled", false);
                })

                var selectedMobileCarriers = [<?php echo str_replace(";",",",$campaign[mobilecarrier])?>];


                $(document).ready(function () {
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
                                dataBound: function(e) {
                                        var grid = this;
                                        var rows = grid.items();

                                        $(rows).each(function(e) {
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
                                        { selectable: true, width: "50px" },
                                        { field:"Country", title: "Country" },
                                        { field: "Carrier"}]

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

                        var grid = $("#mobilecarrier_view").data("kendoGrid");

                        grid.thead.on("click", ".k-checkbox", onClickAll);
                        grid.tbody.on("click", ".k-checkbox", onClick);
                        document.getElementById('mobilecarrier').value='<?php echo $campaign[mobilecarrier];?>';

                });



        </script>


    <script type="text/javascript">
       $(document).ready(function () {

         
              var as = $("input[name='dv']:checked").val();

              if(as == 4){
                $('#browser') .find ("option[value=4]").addClass('mobile__os');
                $('#browser') .find ("option[value=1]").addClass('mobile__os');
                    $('.mobile__brands__row').addClass('disabledDiv');
                    $('.mobile__carrier_row').addClass('disabledDiv');
                    $('.mobile__connection_row').removeClass('disabledDiv');                   
                    $('.mobile__operating_stytaas_row').removeClass('disabledDiv');
                    $('.mobile__os').removeClass('disabledDiv');

                       var asdad = $('#country').val();
                    var sad = 0
                    if(asdad){
                         sad  = Object.keys(asdad).length;  
                    }
                   
                                     

                    if(sad > 1) {
                        $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-mobile/");
                    }
                    else{
                        $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-mobile/?changeBid=volumes-and-bids-mobile&country="+asdad);
                    }
                    


                    $('.mobile_doain_targeting_visible').addClass('disabledDiv');
                    $('.pc__os').addClass('disabledDiv');

              } else {
                    $('#browser') .find ("option[value=4]").addClass('pc__os');
                    $('#browser') .find ("option[value=1]").addClass('pc__os');
                     $('.mobile__brands__row').addClass('disabledDiv');
                    $('.mobile__carrier_row').addClass('disabledDiv');
                    $('.mobile__connection_row').addClass('disabledDiv');                   
                    $('.mobile__operating_stytaas_row').removeClass('disabledDiv');
                    $('.mobile__os').addClass('disabledDiv');
                    $('.pc__os').removeClass('disabledDiv');
                    $('.mobile_doain_targeting_visible').removeClass('disabledDiv');

                    var asdad = $('#country').val();
                    var sad = 0
                    if(asdad){
                         sad  = Object.keys(asdad).length;  
                    }
                   
                                     

                    if(sad > 1) {
                        $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-desktop/");
                    }
                    else{
                        $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-desktop/?changeBid=volumes-and-bids-desktop&country="+asdad);
                    }
                    

              }


              $('.device_type_selection').on('change', function() {
    Fnon.Ask.Success('<b>You are trying to change the Device type ?</b> <br>If you processed It will remove the current data of OS and Browsers</br>  ','Yeesshh','Yes','No',(result)=>{
        if (result == true) {
     
         
            if(this.value == 4){
                $('#browser') .find ("option[value=4]").removeClass( "pc__os disabledDiv" ).addClass( "mobile__os" );
                $('#browser') .find ("option[value=1]").removeClass( "pc__os disabledDiv" ).addClass( "mobile__os" );
              
                if($(this).is(':checked')){
                $('#opsys').each(function(){
                $(this).select2("val", "");
            });
            if($(this).is(':checked')){
                $('.mobile__os').prop('disabled',false);
            $("#opsys").find('.mobile__os').each(function() {
                    $('.pc__os').prop('disabled',true);
                    $(".pc__os").trigger("change");
                });
                $('#brall').trigger('click');
            }
            $('#browser').each(function(){
                $(this).select2("val", "");
            });
            $('#osselected').trigger('click');
            $('#brselected').trigger('click');
            $('#osselected').prop('checked', false); 
            $("#oss").css("display", "none");
             $('#brselected').prop('checked', false); 
            $("#brs").css("display", "none");
            $('.mobile__os').prop('disabled',false);
        } 
              
            $('.mobile__brands__row').addClass('disabledDiv');
            $('.mobile__carrier_row').addClass('disabledDiv');
            $('.mobile__connection_row').removeClass('disabledDiv');
            $('.mobile_doain_targeting_visible').addClass('disabledDiv');
            $('.mobile__os').removeClass('disabledDiv');
            var asdad = $('#country').val();
        var sad = 0
        if(asdad){
             sad  = Object.keys(asdad).length;  
        }
        if(sad > 1) {
            $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-mobile/");
        }
        else{
            $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-mobile/?changeBid=volumes-and-bids-mobile&country="+asdad);
        }

       
        $('.pc__os').addClass('disabledDiv');
            }else{
                $('#browser').find ("option[value=4]").removeClass( "mobile__os disabledDiv" ).addClass( "pc__os" );
                $('#browser').find ("option[value=1]").removeClass( "mobile__os disabledDiv" ).addClass( "pc__os" );
                if($(this).is(':checked')){
                    $('#opsys').each(function(){
                        $(this).select2("val", "");
                    });
                    if($(this).is(':checked')){
                        $('.pc__os').prop('disabled',false);
                    $("#opsys").find('.pc__os').each(function() {
                            $('.mobile__os').prop('disabled',true);
                            $(".mobile__os").trigger("change");
                        });
                    }
                    $('#browser').each(function(){
                        $(this).select2("val", "");
                    });
                    $('#osselected').trigger('click');
                    $('#brselected').trigger('click');
                    $('.pc__os').prop('disabled',false);
                    $('#osselected').prop('checked', false); 
                    $("#oss").css("display", "none");
                        $('#brselected').prop('checked', false); 
                    $("#brs").css("display", "none");
                }   
                $('.mobile__brands__row').addClass('disabledDiv');
                    $('.mobile__carrier_row').addClass('disabledDiv');
                    $('.mobile__connection_row').addClass('disabledDiv');
                $('.mobile_doain_targeting_visible ').removeClass('disabledDiv');                   
                $('.mobile__operating_stytaas_row').removeClass('disabledDiv');
                $('.mobile__os').addClass('disabledDiv');
                $('.pc__os').removeClass('disabledDiv'); 

                          var asdad = $('#country').val();
        var sad = 0
        if(asdad){
             sad  = Object.keys(asdad).length;  
        }
       
                         

        if(sad > 1) {
            $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-desktop/");
        }
        else{
            $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-desktop/?changeBid=volumes-and-bids-desktop&country="+asdad);
        }
        
            }

          
            
        } else {
             ($("input[name='dv']:checked").val() == 4) ? jQuery("input[value='2']").prop( "checked", true ) :  jQuery("input[value='4']").prop( "checked", true ); 
        }
    });
       
            });
          

       })
   </script>


    <script type="text/javascript">
        $('.publisher_remove_all_selected').change(function() {



            if (this.value == 'selected') {
                $("#publishers").select2("val", "");
            }
            else if (this.value == 'selectedexec') {
                $("#publishers").select2("val", "");
            }
        });
    </script>


<script type="text/javascript">
    $('#country').on('change', function() {
         var asdad = $(this).val();
                    var sad = 0
                    if(asdad){
                         sad  = Object.keys(asdad).length;  
                    }
                   
        var as =  $("input[name='dv']:checked").val();  


          if(as == 4){

            if(sad > 1) {
                        $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-mobile/");
                    }
                    else{
                        $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-mobile/?changeBid=volumes-and-bids-mobile&country="+asdad);
                    }

          } else {

             if(sad > 1) {
                        $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-desktop/");
                    }
                    else{
                        $(".recomen_mobile_desktop_link").attr("href", "https://yeesshh.com/volumes-and-bids-desktop/?changeBid=volumes-and-bids-desktop&country="+asdad);
                    }

          }        

                   


    });
</script>
<script>


    var devicetyp = '<?php echo ($devicetypearr==2)?$devicetypearr:''; ?>'; 
    $(document).ready(function(){
        if(devicetyp){
            $('#dvall').trigger('click');
            $('.pc__os').prop('disabled',false);
                $("#opsys").find('.mobile__os').each(function() {

                    $('.mobile__os').prop('disabled',true);
                    $(".mobile__os").trigger("change");
                });
        }else{
            $('#dvselected').trigger('click');
            $('.mobile__os').prop('disabled',false);
            $("#opsys").find('.pc__os').each(function() {
                    $('.pc__os').prop('disabled',true);
                    $(".pc__os").trigger("change");
                });

        }
            
    });

    $('.select2-results').on('click',function(e){
        if ($('.select2-disabled').hasClass('disabledDiv')==true) {
            if (!$(".select2-disabledOutterDiv").length) {
                $('.select2-disabled').wrap("<div class='select2-disabledOutterDiv' style='display: block;position:relative'></div>");
            }
            
        $('.select2-disabled').after('<div class="select2-disabledDiv" style="position:absolute; top:0; left:0; width: 100%; height:100%; ;"></div></div>');
        var t = true;
        if(t==true){
    
            Fnon.Hint.Danger('Option you selected is not avalable for this device');
            $('.select2-disabled').unwrap("<div class='select2-disabledOutterDiv' style='display: block;position:relative'></div>");
            $('.select2-disabledDiv').remove();

        }
    }
    });
    $('.select2-input').on("keydown", function(e) {
        if (e.keyCode == 13) {
            if ($('.select2-disabled').hasClass('disabledDiv')==true) {
            if (!$(".select2-disabledOutterDiv").length) {
                $('.select2-disabled').wrap("<div class='select2-disabledOutterDiv' style='display: block;position:relative'></div>");
            }
            
        $('.select2-disabled').after('<div class="select2-disabledDiv" style="position:absolute; top:0; left:0; width: 100%; height:100%; ;"></div></div>');
        var t = true;
        console.log(t);
        if(t==true){
            Fnon.Hint.Danger('Option you selected is not avalable for this device');
            $('.select2-disabled').unwrap("<div class='select2-disabledOutterDiv' style='display: block;position:relative'></div>");
            $('.select2-disabledDiv').remove();
            $('.select2-input').val('');

        }
    }
}
       });
    </script>

    </body>
</html>

<?php

function getCountArray(){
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
