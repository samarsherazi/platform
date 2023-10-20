<?php
require_once 'config.php';
  require_once 'function.php';
  if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
  if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
  $user = base64_decode($_COOKIE['PuTlogged']);

$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q["id"]=='') { header('location: logout.php'); die(); }
///    DSP Balanace  ///
$userDetails = mysql_query("SELECT money FROM users WHERE  username = '".$q["username"]."'");
$dspCampMoney = mysql_fetch_assoc($userDetails);
$mydspMoney = $dspCampMoney['money'] ? : 0;
/// all campaign data  //
  $currentDate = date('Y-m-d');
        $threeMonthsDate = date('Y-m-d', strtotime("-7 days", strtotime($currentDate)));   
        $compareDate_30Days = str_replace("-", "", $threeMonthsDate);
        $conversion=0;
        $toalSpent = 0;
        $totalClick =0;
        // ==============  get campaigns details a with pending amount =========//
    
        $k = 0;
        $p = 0;


    $getDspCampaignClicks = mysql_query("SELECT SUM(rpm),SUM(net_impressions),campaign FROM views_total_light_adn  WHERE advertiser = '".$q['id']."' AND date > ".$compareDate_30Days." GROUP BY campaign");
    $dsprpmArray = array();
     
     while($dspCampStats = mysql_fetch_assoc($getDspCampaignClicks)){
        $campaignID =  $dspCampStats['campaign'];
      $dsprpmArray[$campaignID]['cost_total'] = $dspCampStats['SUM(rpm)'];
      $dsprpmArray[$campaignID]['clicks_per_ip'] = $dspCampStats['SUM(net_impressions)'];
     }

        //////   publisher   ///
  

     $getDspCampaignClicksPublisher = mysql_query("SELECT SUM(rpm),SUM(net_impressions),campaign,publisher FROM views_total_light_adn  WHERE advertiser = '".$q['id']."' AND date > ".$compareDate_30Days." GROUP BY publisher ");

      $dsprpmArraypublisher = array();
      $z=0;
      while($dspCampStatspublisher = mysql_fetch_assoc($getDspCampaignClicksPublisher)){
      $publisher_id = $dspCampStatspublisher['publisher'];
      $dsprpmArraypublisher[$z]['cost_total'] = $dspCampStatspublisher['SUM(rpm)'];
      $dsprpmArraypublisher[$z]['clicks_per_ip'] = $dspCampStatspublisher['SUM(net_impressions)'];
      $dsprpmArraypublisher[$z]['publisher'] = $dspCampStatspublisher['publisher'];
       $sql = mysql_query("SELECT SUM(conversion_value) from postback WHERE  publisher_id = ".$publisher_id." AND date > ".$compareDate_30Days);
          $checkid = mysql_fetch_assoc($sql);
          if($checkid){
            $conversion = $checkid['SUM(conversion_value)'];
            $dsprpmArraypublisher[$z]['conversions_daily'] = $checkid['SUM(conversion_value)'];
          }
      $z++;
     }
  

        /// for advertiser ///
        $getDspCampaign1 = mysql_query("SELECT campaigns.*,users.pending_money FROM campaigns left join userson users.username = campaigns.username where campaigns.username = '".$q["username"]."'");
         while($dspCampadvertiser = mysql_fetch_assoc($getDspCampaign1)){
          $campaign_id = $dspCampadvertiser['id'];
          //  ======== get conversion bu campaign id =========//
           //  ======== get conversion bu campaign id =========//
          $sql = mysql_query("SELECT SUM(conversion_value) from postback WHERE  campaign_id = ".$campaign_id." AND date > ".$compareDate_30Days);
          $checkid = mysql_fetch_assoc($sql);
          if($checkid){
            $conversionadvertiser = $checkid['SUM(conversion_value)'];
          }
          
          if(isset($dsprpmArray[$campaign_id])){
               $dspcampaign[$p]['cost_total'] =   $dsprpmArray[$campaign_id]['cost_total'];
               $dspcampaign[$p]['clicks_per_ip'] =  $dsprpmArray[$campaign_id]['clicks_per_ip'];
          $dspcampaign[$p]['id'] =  $dspCampadvertiser['id'];
          $dspcampaign[$p]['name'] = $dspCampadvertiser['title']; 
          $dspcampaign[$p]['budget_total'] = $dspCampadvertiser['budget'];
          $dspcampaign[$p]['budget_total_sum'] = $dspCampadvertiser['pending_money'];
          $dspcampaign[$p]['conversions_daily'] = $conversionadvertiser;
          $p++;  
          }
        }


     function sortByOrder($a, $b) {
          return $a['cost_total'] > $b['cost_total'];
     }
          usort($dspcampaign, 'sortByOrder');
      //array_reverse($dspcampaign);
      $finalcampaigns = array_reverse($dspcampaign);

    $sumarrayCampaigns = [];
    foreach($finalcampaigns as $value) {
        //Add up the values from each color
        $sumarrayCampaigns['budget_total'] += $value['budget_total'];
        $sumarrayCampaigns['budget_total_sum'] += $value['budget_total_sum'];
        $sumarrayCampaigns['conversions_daily'] += $value['conversions_daily'];
        $sumarrayCampaigns['cost_total'] +=   $value['cost_total'];
        $sumarrayCampaigns['clicks_per_ip'] +=  $value['clicks_per_ip'];
    } 
   

    ////   conversion rate ///
     $conversionRate = 0;   
       if(isset($sumarrayCampaigns['conversions_daily']) && isset($sumarrayCampaigns['clicks_per_ip'])){
          $conversionRate = ($sumarrayCampaigns['conversions_daily']/$sumarrayCampaigns['clicks_per_ip'])*100;
       }
       
       /// cpc //
       $cpc = 0;  
       if(isset($sumarrayCampaigns['cost_total']) && isset($sumarrayCampaigns['clicks_per_ip'])){
          $cpc = $sumarrayCampaigns['cost_total'] /$sumarrayCampaigns['clicks_per_ip'] ;
       }
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Dashboard - Yeesshh Platforms</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<link rel="icon" type="image/png" href="images/favicon.png">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.min.css" rel="stylesheet" />
	<link href="css/select2.css" rel="stylesheet" />
  <link href="css/front-style.css" rel="stylesheet" />
  <link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="css/front-style.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/select/1.3.1/css/select.dataTables.min.css"/>
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>

            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.11.1/toastify.css" integrity="sha512-GjCBrfMVk9d2TgevQqgGt2FOJHBBVsTwuBdWfbxPsrcVI8zD5vfn/aR5XnaQZMh6tQ3oLHQc3X6pu1XJhs2Szg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.11.1/toastify.js" integrity="sha512-55m+nq7bzqdQz2vF9AXOYTZtmoikiXcW1XnHNStnk464ewHBwhEeC5z6aqukJ/7n7Y+veO3gPunMydgaX4J8nQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   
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
/*******dashboard style start #28********/
#header_dash {
    margin-bottom: 50px;
}
/*.container, #header_dash .container {
    width: 100%;
    padding: 0 3%;
}*/
.dashboard_title {
    background: #fbfaff;
    padding: 15px 0;
}
.dashboard_title h1 {
    font-size: 24px;
    text-transform: capitalize;
    color: #000;
    margin: 0 0 10px;
    padding: 0 15px;
}
.dashboard_title ul {
    padding: 0 15px;
    margin: 0;
    list-style: none;
}
.dashboard_title li a {
  color: #000;
  font-size: 13px;
  font-weight: 800;
  font-family: 'Exo 2';
  text-transform: capitalize;
}
.dashboard_panel, .mydspboard, .campaigns {
  background-color: #f3f3f4;
  padding: 30px 0;
}
.dashboard_panel {
    padding-top: 10px;
}
.dashboard_panel .information .box-header.with-border {
  background: #fbfaff;
  border:1px solid #e9e9ef;
  border-radius: 4px;
  padding: 15px;
  box-shadow: 0px 2px 4px -1px rgb(0 0 0 / 25%);
  display: flex;
  align-items: center;
}
.information .box-header.with-border div {
    width: 50%;
}
.information h3 {color: #495057;
    font-weight: bold;
    font-size: 28px;}
.information .btn, .information .btn:hover {background-color: #96e0eb; border-color: #96e0eb !important;}
.information p {color: #74788d;font-size: 14px;}
.dash_panel_first, .information {
    display: inline-block;
    width: 100%;
    padding: 0 15px;
}
.dash_panel_first .row {
    padding: 0 15px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    width: 100%;
}
.panel_colum {
  background: #fbfaff;
  border:1px solid #e9e9ef;
  border-radius: 4px;
  padding: 15px;
  display: flex;
    justify-content: space-between;
    align-items: center;
  box-shadow: 0px 2px 4px -1px rgb(0 0 0 / 25%);
}
.dash_panel_first .row, .campaigns .row {
    padding: 0;
    margin: 0 -10px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    width: auto;
}
.dash_panel_first .col {
    max-width: 20%;
    width: 100%;
    padding: 0 10px;
}
.panel_title h3, .mydspboard_content .titlehead h3 {
    color: #74788d;
    font-size: 20px;
    font-weight: 600;
    text-transform: capitalize;
    margin: 0 0 10px;
}
.mydspboard_content .titlehead i {color: #74788d;}
.panel_value p {
    margin: 0;
    color: #495057;
    font-weight: bold;
    font-size: 28px;
}
.inner50 {
    max-width: 100%;
    width: 100%;
    flex: 0 0 100%;
}
.mydspboard_content {
  background: #fbfaff;
  border:1px solid #e9e9ef;
  border-radius: 4px;
  padding: 15px;
  display: flex;
  box-shadow: 0px 2px 4px -1px rgb(0 0 0 / 25%);
}
.box.box-solid, .box-footer, .box-header {
    background: transparent;
    box-shadow: none;
    margin: 0;
    border: none;
}
.mydspboard_content .box-footer .btn-app{
  margin: 0;
      background: #edeefc !important;
      color: #495057;
}
.mydspboard_content .box-footer .btn-app:hover i {color: #fff;}
.mydspboard_content .box-footer .btn-app i { background-color: #96e0eb; }

.campaigns_col {
    background: #fbfaff;
    border: 1px solid #e9e9ef;
    border-radius: 4px;
    width: 100%;
    padding: 20px;
    box-shadow: 0px 2px 4px -1px rgb(0 0 0 / 25%);
}
.mydspboard, .campaigns {
  padding-top: 0;
}
.campaigns_col table {
  width: 100%;
  background: #edeefc;
}
.camp_table {
    overflow: auto;
}
.campaigns_col th {
    font-size: 16px;
    padding: 8px 15px;
    font-weight: 700;
    color: #495057;
    height:60px;
}
.campaigns_col td {
    font-size: 14px;
    padding: 8px 15px;
}
.campaigns_col h2 {
    margin: 0 0 20px;
    color: #495057;
    font-weight: bold;
    font-size: 28px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e9e9ef;
}
.trow:hover {
  background-color: #fbfaff;
}
.tablenofound {
    display: flex;
    width: 100%;
    align-items: center;
    justify-content: center;
    min-height: 260px;
    font-size: 16px;
}
.mydspboard_content .box-body .box {
    border: none;
    background: none;
}
.mydspboard_content .box-body rect.highcharts-background {
    fill: transparent;
}
.mydspboard_content .box-body .box-body.with-border .col-md-12, .mydspboard_content .box-body .box-body.with-border, .mydspboard_content #loader > .col-md-12,
.mydspboard_content .box-footer {
    padding: 0;
}
.mydspboard_content #loader .chart-responsive #highcharts-0 {
    overflow: inherit !important;
}
.mydspboard_content #loader .chart-responsive #highcharts-0 svg {
    margin-left: 30px;
}
.mydspboard_content .box-body::after {
  display: none;
}
.mydspboard_content .box-body {
  padding-bottom: 0;
}
.mydspboard_content #loader .chart-responsive #highcharts-0 {
  height: 426px !important;
}
.based {
    margin-top: 20px;
}
.based #sndmenu {box-shadow: 0px 2px 4px -1px rgb(0 0 0 / 25%);border-radius: 4px;}
/*******dashboard style end #28********/
.titlehead{
  display: -webkit-box;
  display: -ms-flexbox;
  display: flex; 
}

/* 20-12-2022 css*/
@import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap');
body,h1,h2,h3,h4,h5,h6,p,div{
  font-family: 'Open Sans', sans-serif;
}
.pagefulwdhlyout .container {
    width: 100%;
    padding: 0 25px;
}
.navbar-nav > li > a {
    font-family: 'Open Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
}
.pagefulwdhlyout .container > section {
    padding: 0;
}
.pagefulwdhlyout .content-header {
    border-bottom: 1px solid #e7eaec;
    border-top: 1px solid #e7eaec;
    background: #fff;
    padding: 20px 25px;
    margin-bottom: 20px;
}
.pagefulwdhlyout .content-header h1{
    margin: 0;
    font-size: 24px;
}
.pagefulwdhlyout .container .col-md-12.custom-header,
.mydspboard .container .mydspboard_sec {
    padding: 0;
}
.dashboard_panel > .container > div {
    padding: 0 !important;
}
.campaigns_sec .row .col-md-6 {
    width: 50%;
    padding: 0 10px;
}
footer.main-footer {
    padding-left: 0;
    padding-right: 0;
}


/*@media Css*/
@media(max-width: 960px){
  .navbar-custom-menu>.navbar-nav>li:first-child {
      display: none;
  }
  a.navbar-brand {
      display: flex;
      align-items: center;
  }
  a.navbar-brand img {
      max-height: 30px;
  }
}
@media(max-width: 768px){
  .main-header .navbar-brand {
      color: #fff;
      padding-left: 0 !important;
  }
  .dash_panel_first .row, .campaigns .row, .information .box-header.with-border, .mydspboard_sec {
      display: inline-block;
      width: 100%;
      margin: 0;
  }
  .dash_panel_first .col {
      max-width: 100%;
      margin-bottom: 20px;
  }
  .dash_panel_first .col {padding: 0;}
  .campaigns_col {max-width: 100%;}
  .information .box-header.with-border div, .mydspboard_content {width: 100%;}
  .campaigns_col h2 {font-size: 22px;}
  .mydspboard_sec .mydspboard_content:first-child, .campaigns_sec .campaigns_col:first-child {
      margin-bottom: 20px;
  }
  .mydspboard_content #loader .chart-responsive #highcharts-0 svg {
      margin-left: 0;
  }
  .mydspboard_content #loader .chart-responsive #highcharts-0 {
      height: 376px !important;
  }
  .mydspboard_content #loader .chart-responsive svg:not(:root) {
      overflow: inherit;
  }
  .highcharts-container svg {
      transform: scale(0.8);
  }
  .campaigns .row {
      margin: 0 -10px;
      width: initial;
      display: block;
  }
  .information .box-header.with-border div:nth-child(2) {
      text-align: right;
  }
  .dash_panel_first .col:last-child {
      margin-bottom: 0;
  }
  .mydspboard {
      margin-top: 10px;
  }
  .mydspboard_sec .row .col-md-6:last-child  .mydspboard_content {
      margin-bottom: 0;
  }
}
@media(max-width: 767px){
  .pagefulwdhlyout .container {
      padding: 0 10px;
  }
  .pagefulwdhlyout .content-header {
      padding: 20px 10px;
      margin-top: 53px;
  }
  .navbar-nav>.user-menu .user-image {
      margin-top: -2px;
  }
  .fixed .content-wrapper{
    padding-top: 55px;
  }
  .campaigns_sec .row .col-md-6 {
      width: 100%;
  }
  .mydspboard_sec .row{
    margin: 0 -10px;
  }
  .mydspboard_sec .row > .col-md-6 {
      padding: 0 10px;
  }
}
@media(max-width: 640px){
 
  #notifbox.box-body{
    height: auto !important;
  }
  .content{
    padding-left: 0;
    padding-right: 0;
  }
  .dashhead{
    padding-left: 0;
    padding-right: 0;
  }
  .with-border .pull-right{
    float: none !important;
    margin: 5px 0 0 !important;
  }
  #world-fmap2{
    height: auto !important;
  }
  #world-map2 tr td{
    width: 100%;
    display: block;
  }
  #world-map2 tr td ul{
    margin: 10px 0 0 22px;
    padding: 0 
  }
  .insghtnet small{
    display: block;
    white-space: normal;
  }

}

@media(max-width: 575px){

  .advrtinsght a{
    float: left;
    width: 25% !important;
    margin: 0;
  }
  .navbar-header {
      width: auto;
  }

}

@media(max-width: 375px){

  .advrtinsght a{
    float: left;
    width: 33.3% !important;
    margin: 0;
  }

}

@media(max-width: 320px){

  .advrtinsght a{
    float: left;
    width: 50% !important;
    margin: 0;
  }

}


</style>
  </head>
  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="skin-red-light layout-top-nav fixed pagefulwdhlyout">
    <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div id="header_dash">
      <? require_once 'account_menu_19042022.php'; ?>  
    </div>
    <div id="dashboard_sec">
      <section class="content-header">
        <h1>Dashboard</h1>
      </section>
      <div class="dashboard_panel">
        <div class="container">
          <div class="information">
              <div class="box box-danger" style="overflow:hidden;">
                    <div class="box-header with-border">
                  <div>
                    <h3 class="box-title" style="padding-top:0px;"><i class="fa fa-info fa-fw"></i> Information!</h3>
                    <p>You can top up with Paypal, Credit card, Bitcoin or wire:</p>
                  </div>
                  <div>                    
                    <a href="https://knowledge.yeesshh.com/payment-options" style="margin-top:-5px;" class="btn btn-sm btn-danger pull-right" target="_blank">Read more</a>
                  </div>
                </div>
              </div>
          </div>
          <div class="dash_panel_first">
            <div class="row">
              <div class="col">
                <div class="panel_colum">
                  <div class="inner50">
                    <div class="panel_title">
                      <h3>Current Balance</h3>
                    </div>
                    <div class="panel_value">
                      <p>$ <?php echo (isset($mydspMoney))? number_format($mydspMoney,2) : 0; ?></p>
                    </div>
                  </div>
                  <div class="inner50">

                  </div>
                </div><!--panel_colum-->
              </div><!--col-->
              <div class="col">
                <div class="panel_colum">
                  <div class="inner50">
                    <div class="panel_title">
                      <h3>Cost</h3>
                    </div>
                    <div class="panel_value">  
                      <p>$ <?php echo (isset($sumarrayCampaigns['cost_total']))? number_format($sumarrayCampaigns['cost_total'],2) : 0.00 ; ?></p>
                    </div>
                  </div>
                  <div class="inner50">

                  </div>
                </div><!--panel_colum-->
              </div><!--col-->
              <div class="col">
                <div class="panel_colum">
                  <div class="inner50">
                    <div class="panel_title">
                      <h3>Clicks</h3>
                    </div>
                    <div class="panel_value">
                      <p><?php echo (isset($sumarrayCampaigns['clicks_per_ip']))? round($sumarrayCampaigns['clicks_per_ip']) : 0 ; ?></p>
                    </div>
                  </div>
                  <div class="inner50">

                  </div>
                </div><!--panel_colum-->
              </div><!--col-->
              <div class="col">
                <div class="panel_colum">
                  <div class="inner50">
                    <div class="panel_title">
                      <h3>Conversions</h3>
                    </div>
                    <div class="panel_value">
                      <p> <?php echo (isset($sumarrayCampaigns['conversions_daily']))? round($sumarrayCampaigns['conversions_daily']) : 0 ; ?> </p>
                    </div>
                  </div>
                  <div class="inner50">

                  </div>
                </div><!--panel_colum-->
              </div><!--col-->
              <div class="col">
                <div class="panel_colum">
                  <div class="inner50">
                    <div class="panel_title">
                      <h3>Conversion Rate</h3>
                    </div> 
                    <div class="panel_value">
                      <p> <?php echo (isset($conversionRate))? round($conversionRate) : 0 ;?>  %</p>
                    </div>
                  </div>
                  <div class="inner50">
                  </div>
                </div><!--panel_colum-->
              </div><!--col-->
            </div>
          </div><!--dash_panel_first-->

          <div class="based" style="position:relative;width:100%;height:50px; padding-left: 15px; padding-right: 15px;">
      			<div id=sndmenu align=center style="background:#fbfaff;width:100%;padding:10px 0px;">
      				<p style="color:grey;text-align: start;padding-left: 20px;"><small><i> Stats are based from <?php echo $threeMonthsDate; ?> to <?php echo $currentDate; ?>	on Pacific Standard Time (PST)</i></small></p>
      			</div>
      		</div>

        </div><!--container-->
      </div><!--dashboard_panel-->

      <div class="mydspboard">
        <div class="container">
          <div class="mydspboard_sec">
          <div class="row">
            <div class="col-md-6">
              <div class="mydspboard_content">
                     <div class="box box-solid">
                  <div class="box-header titlehead">
                    <!-- tools box -->
                    <i class="fa fa-map-marker"></i>
                    <h3 class="box-title">
                      Traffic insights
                    </h3>
                  </div>
                  <div class="box-body">
                    <div id="world-map" style="height: 426px; width: 100%;"></div>
                  </div><!-- /.box-body-->
                  <div class="box-footer">
                  <a style="width:100%;line-height:12pt;" class="btn btn-app" href="account_publisher_websites.php"><i class="fa" style="font-weight:bold;font-family: 'Source Sans Pro','Helvetica Neue',Helvetica,Arial,sans-serif;"><?=mysql_num_rows(mysql_query("SELECT `id` FROM `publishers` WHERE `status`='active'"));?></i><br>Publishers</a>
                 
                  </div>
                </div>
                  
              </div><!--mydspboard_content-->
            </div>  
            <div class="col-md-6">
              <div class="mydspboard_content">
                  <div class="box box-solid">
                      <div class="box-header titlehead">
                          <h3 class="box-title"><i class="fa fa-pie-chart" aria-hidden="true"></i> Top Publishers today (Valid)</h3>
                      </div>
                      <div class="box-body">
                            <div id="market-overview" class="apex-charts" style="position: relative;">
                              <div id=loader></div>
                            </div><!--market-overview-->
                            <div class="box-footer">
                                <a style="width:100%;line-height:12pt;" class="btn btn-app" href="account_publisher_reports.php"><i class="fa fa-bar-chart"></i><br>Reports</a>
                            </div>
                      </div><!-- /.box-body-->
                  </div><!--box box-solid-->
              </div><!--mydspboard_content-->
            </div>
            </div>
          </div><!--mydspboard_sec-->
        </div><!--container-->
      </div><!--mydspboard-->

      <div class="campaigns">
        <div class="container">
          <div class="campaigns_sec">
            <div class="row">
              <div class="col-md-6">
              <div class="campaigns_col">
                <h2>Top 5 Campaigns</h2>
                <div class="camp_table">
                <?php if(empty($finalcampaigns)){ ?>
                     
                		<div class="tablenofound"> No Record Found </div>
  
                    <?php }else{ ?>	 	
                <table>
                  <tr style="background-color: #96e0eb;">
                    <th>#ID</th>
                    <th>Campaign name</th>
                    <th>Campaign budget</th>
                    <th>Total Cost</th>
                    <th>Total Clicks</th>
                    <th>Total Conversions</th>
                  </tr>
                <?php $ix = 1; 
                
             
                foreach($finalcampaigns as $camapigns ){ 
                    if($ix <= 5){

                   ?>

                  <tr class="trow" style="padding:15px; ">
                    <td><?php echo $camapigns['id'];?></td>
                    <td> <?php echo $camapigns['name'];?></td>
                    <td> <?php echo (isset($camapigns['budget_total']))? number_format($camapigns['budget_total'],2) : 0.00; ?></td>
                    <td><?php echo (isset($camapigns['cost_total']))? number_format($camapigns['cost_total'],2) : 0.00; ?></td>
                    <td><?php echo (isset($camapigns['clicks_per_ip']))? round($camapigns['clicks_per_ip']): 0 ;?></td>
                    <td><?php echo (isset($camapigns['conversions_daily']))? round($camapigns['conversions_daily']): 0;?></td>
                  </tr>
                 <?php $ix++; 
                    }
                  } 
              ?>
                </table>
            <?php } ?>
              </div>
              </div><!--campaigns_col-->
              </div>
              <div class="col-md-6">
              <div class="campaigns_col">
                <h2>Top 5 Publishers </h2>
                <div class="camp_table">
                	  <?php if(empty($dsprpmArraypublisher)){ ?>
                     
                		<div class="tablenofound"> No Record Found </div>
  
                    <?php }else{ ?>	
                <table>
                  <tr style="background-color: #96e0eb;">
                    <th>#ID</th>
                    <th>Total Cost</th>
                    <th>Total Clicks</th>
                    <th>Total Conversions</th>
                  </tr>
                  <?php $ix1 = 1; 
                foreach($dsprpmArraypublisher as $publisher ){ 
                    if($ix1 <= 5){

                   ?>

                  <tr class="trow" style="padding:15px; ">
                    <td><?php echo $publisher['publisher'];?></td>
                    
                    <td><?php echo (isset($publisher['cost_total']))? number_format($publisher['cost_total'],2) : 0.00; ?></td>
                    <td><?php echo (isset($publisher['clicks_per_ip']))? round($publisher['clicks_per_ip']): 0 ;?></td>
                    <td><?php echo (isset($publisher['conversions_daily']))? round($publisher['conversions_daily']): 0;?></td>
                  </tr>
                 <?php $ix1++; 
                    }
                  } 
                 ?>
                  
                </table>
            <?php } ?>
              </div>
              </div><!--campaigns_col-->
              </div>
            </div>
          </div>
        </div>
      </div><!--campaigns-->

    </div><!--dashboard_sec-->
       <footer class="main-footer">
        <div class="container">
          Copyright protected &copy; 2010-<?=date("Y");?> <b>Yeesshh Ltd.</b> All rights reserved.
        </div><!-- /.container -->
      </footer>
      
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <script src='plugins/fastclick/fastclick.min.js'></script>
    <script src="js/nicEdit.js" type="text/javascript"></script>
  <script src="https://code.jquery.com/ui/1.11.2/jquery-ui.min.js" type="text/javascript"></script>
    <script src="plugins/jvectormap/jquery-jvectormap-1.2.2.min.js" type="text/javascript"></script>
    <script src="plugins/jvectormap/jquery-jvectormap-world-mill-en.js" type="text/javascript"></script>
  <link href="plugins/jvectormap/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" />
    <script src="js/easypiechart.js" type="text/javascript"></script>
  <link href="js/easypiechart.css" rel="stylesheet" type="text/css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js"></script>
  <script src="_admz/librarii/highcharts.js"></script>
  <script src="_admz/js/jquery.highchartTable.js"></script> 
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
$(function() {
    $('.chart').easyPieChart({
    animate: 1000,
    size:70
    });
});
    
var visitorsData = {

<? 
$today = date("Ymd");
$seria='';
$a = mysql_query("SELECT sum(`impressions`) AS `cnt`, `country` FROM`views_total_adn` USE INDEX(idxdate) WHERE (`paid`='0' or `paid`='1') AND `date`='$today' GROUP BY `country`");
while($row=mysql_fetch_array($a)){
  if($row["country"]!='A1' && $row["country"]!='A2'){
    $seria .= '"'.$row["country"].'": '.$row["cnt"].', 
    ';
  }
}
if($seria==''){ echo ''; } else {
$seria=substr($seria,0,-2);
echo $seria;
}
?>

  };
  //World map by jvectormap
  $('#world-map').vectorMap({
    map: 'world_mill_en',
    backgroundColor: "transparent",
    regionStyle: {
      initial: {
        fill: '#ccc',
        "fill-opacity": 1,
        stroke: 'none',
        "stroke-width": 0,
        "stroke-opacity": 1
      }
    },
    series: {
      regions: [{
          values: visitorsData,
          scale: ["#FBC4C4", "#f14444"],
          normalizeFunction: 'polynomial'
        }]
    },
    onRegionLabelShow: function (e, el, code) {
      if (typeof visitorsData[code] != "undefined")
        el.html(el.html() + ': ' + visitorsData[code] + ' impressions');
    }
  });
    </script>
      <script>
  jQuery(document).ready(function() {
    $( "#loader" ).html( '<div align=center><img style="margin:150px;" src=images/loading2.gif></div>' );
        //prevent Default functionality
        //get the action-url of the form


        var actionurl = "dashboardchart.php";
        //do your own request an handle the results
         $.ajax({
                url: actionurl,
                type: 'post',
                success: function(data) {
                           $( "#loader" ).html( data );
                           $('table.highchart').highchartTable();
                         },
                error: function() {
                           $( "#loader" ).html( '<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching your reports.</div>' );
                         }
            });


      });
    </script> 
  </body>
</html>