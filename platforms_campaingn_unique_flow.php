<?

 header('location: https://platform.yeesshh.com/dashboard.php');
  exit;
 header('location: https://platform.yeesshh.com/dashboard.php');
  exit;
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ob_clean();
require_once 'config.php';
require_once 'function.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q["id"]=='') { header('location: logout.php'); die(); }
if($q["status"]=='Banned' || $q["status"]=='Deleted') { header('location: logout.php'); die(); }
setcookie("FirstPop",null,-1,"/",".yeesshh.com");
setcookie("ForceCampaign",null,-1,"/",".yeesshh.com");
?><!DOCTYPE html>

<html>
  <head>
    <meta charset="UTF-8">
    <title>Dashboard - Platform</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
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
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <style>
    .is-fixed { position:fixed; margin-top:-191px; z-index:1000;background:#fff; }
    .labelcls { font-weight:400; padding:7px; margin:-7px; display:block; }
    .selected { background:#E2ECF3; }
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
.box-header.with-border {
    display: flex;
}
.funds-box {
    margin-left: auto;
}
.tooltip {
    width: fit-content !important;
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
     position: absolute;
     top: 3px;
     max-width: 180px;
	}
	#websites_wrapper{
		padding-top: 30px;
	}
    
@media(max-width:  640px){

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

}
#websites_filter{
  display: none;
}


.loader {
position: fixed;
  left: 0px;
  top: 0px;
  width: 100%;
  height: 100%;
  z-index: 9999;
  background: url('//upload.wikimedia.org/wikipedia/commons/thumb/e/e5/Phi_fenomeni.gif/50px-Phi_fenomeni.gif') 
              50% 50% no-repeat rgb(249,249,249);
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

</style>
  </head>
  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="skin-red-light layout-top-nav fixed">
    <!-- <div class="loader"></div> -->

  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">

<? require_once 'global_menu.php'; ?>    
      <!-- Full Width Column -->
      <div class="content-wrapper">
        <div class="container">
          <!-- Content Header (Page header) -->
          <section class="content-header">
            <h1>
              Dashboard
              <small>Your campaigns.</small>
              <a href="campaign_wizard.php" class="pull-right btn btn-danger" target="_blank"><i class="fa fa-plus fa-fw"></i> Add a new campaign</a>
            </h1>
          </section>

        <!-- Main content -->
        <section class="content">
          
        <div class="row">
        <script type="text/javascript">
           $('.loader').hide();
        </script>
        <?php 
	
        $currentDate = date('Y-m-d');
        $threeMonthsDate = date('Y-m-d', strtotime("-7 days", strtotime($currentDate)));   
        $compareDate_30Days = str_replace("-", "", $threeMonthsDate);
        $conversion=0;
        $toalSpent = 0;
        $totalClick =0;

        /// =========   get the total spent and clicks ========================//
        $getDspCampaignClicks = mysql_query("SELECT SUM(rpm),SUM(cpm) FROM views_total_light  WHERE  date > ".$compareDate_30Days);
        $userDetails = mysql_query("SELECT money FROM users  WHERE  username = '".$q["username"]."'");
        $mydspMoney = $userDetails['money'] ? : 0;
        $dspCamp = mysql_fetch_assoc($getDspCampaignClicks);
        if($dspCamp){
            $toalSpent =  $dspCamp['SUM(rpm)'];
            $totalClick = $dspCamp['SUM(cpm)'];
        }
        // ==============  get campaigns details a with pending amount =========//
        $getDspCampaign = mysql_query("SELECT campaigns.*,users.pending_money FROM campaigns left join users on users.username = campaigns.username where campaigns.username = '".$q["username"]."'");
        $dspcampaign = array();
        $k = 0;
         while($dspCamp = mysql_fetch_assoc($getDspCampaign)){
          $campaign_id = $dspCamp['id'];
          //  ======== get conversion bu campaign id =========//
          $sql = mysql_query("SELECT SUM(conversion_value) from postback WHERE  campaign_id = ".$campaign_id."&& date > ".$compareDate_30Days);
          $checkid = mysql_fetch_assoc($sql);
          if($checkid){
            $conversion = $checkid['SUM(conversion_value)'];
          }
          $dspcampaign[$k]['id'] =  $dspCamp['id'];
          $dspcampaign[$k]['name'] = $dspCamp['title']; 
          $dspcampaign[$k]['platform'] = "dsp"; 
          $dspcampaign[$k]['is_active'] = ($dspCamp['status'] != "Active") ? 0 : 1;
          $dspcampaign[$k]['budget_total'] = $dspCamp['budget'];
          $dspcampaign[$k]['budget_total_sum'] = $dspCamp['pending_money'];
          $dspcampaign[$k]['cost_total'] =  $toalSpent;
          $dspcampaign[$k]['clicks_per_ip'] = $totalClick;
          $dspcampaign[$k]['conversions_daily'] = $conversion;
          $dspcampaign[$k]['platform_image'] = '<img src="images/dsp_logo.png" alt="dsp" style="height:15px;"/><span style="display:none">Mydsp</span>';
          $k++;  
        }

		
          //-======================================For yeesshh===========================//
      
        $getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$q["id"]." and platform_name = 'my.yeesshh'");
        if(mysql_num_rows($getAdvertiserId) > 0){
          $getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
          $yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
          $getYesToken = hitCurl($yes_login);
          if(!empty($getYesToken)){
            $yes = array();
            $getCampaign = hitCurl("https://login.yeesshh.com/admin/api/Campaign/?token=".$getYesToken."&filters=advertiser:$getPlatform_id[platform_user_id]");
            
             $getBalanceYeessh = hitCurl("https://login.yeesshh.com/admin/api/Advertiser/?token=".$getYesToken."&filters=search:".$getPlatform_id['platform_user_id']);
            
            if(!empty($getBalanceYeesshh)){
                $getBalanceYeesshh1 = json_decode($getBalanceEuureeka);
                $Yeesshbalance = $getBalanceYeesshh1->response->{$getPlatform_id['platform_user_id']}->balance;
             }else{
             	$Yeesshbalance = 0.00;
             } 

            if(!empty($getCampaign)){
              $jsonDecode = json_decode($getCampaign, true);
              $i = 0;
              foreach ($jsonDecode['response'] as $key => $value) {        
               $campaign_id_yeesshh = $value['id'];
                $yes[] = $value;

                $getCampaignCLicks = hitCurl("https://login.yeesshh.com/admin/api/AdvertiserReports/date?token=".$getYesToken."&filters=date:".$threeMonthsDate."_".$currentDate.";campaign:".$campaign_id_yeesshh);

                $getCampaignYeesshh = json_decode($getCampaignCLicks);
                if(!empty($getCampaignYeesshh->response->list)){
                	$totalClicks     = $getCampaignYeesshh->response->total->adv_clicks;
                	$totalConversion = $getCampaignYeesshh->response->total->adv_conversions;
                }else{
                	$totalClicks     = 0;
                	$totalConversion = 0;
                }
                $yes[$i]['budget_total_sum']  =   $Yeesshbalance;
                $yes[$i]['clicks_per_ip']     =  $totalClicks;
                $yes[$i]['conversions_daily']  =  $totalConversion; 
                $yes[$i]['platform'] =  "yes";  
                $yes[$i]['platform_image'] = '<img src="images/yeesshh_small.png" alt="yes" style="height:15px;"/><span style="display:none">yes</span>';                         
                $i++;
              }
            }
          }
        } 
        //=========================================   Eurreeka ==============================//
        $getAdvertiserId1 = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$q["id"]." and platform_name = 'eureekkaa'");
        if(mysql_num_rows($getAdvertiserId1) > 0){
          $getPlatform_id = mysql_fetch_assoc($getAdvertiserId1); 
          $eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";

          $getEurekaToken = hitCurl($eureka_login);
          if(!empty($getEurekaToken)){
            $eureka = array();
            $getCampaign = hitCurl("https://login.eureekkaa.com/admin/api/Campaign/?token=".$getEurekaToken."&filters=advertiser:$getPlatform_id[platform_user_id]");
            $getBalanceEuureeka = hitCurl("https://login.eureekkaa.com/admin/api/Advertiser/?token=".$getEurekaToken."&filters=search:".$getPlatform_id['platform_user_id']); 
             if(!empty($getBalanceEuureeka)){
                $getBalanceEuureeka1 = json_decode($getBalanceEuureeka);
                $eurrekabalance = $getBalanceEuureeka1->response->{$getPlatform_id['platform_user_id']}->balance;
             }else{
             	$eurrekabalance = 0.00;
             }
            if(!empty($getCampaign)){
              $jsonDecode = json_decode($getCampaign, true);
              $j = 0;
              foreach ($jsonDecode['response'] as $key => $value) {
                  $eureka[] = $value;
                  $campaign_id_eurreeka = $value['id'];
                  $getCampaignCLicks = hitCurl("https://login.eureekkaa.com/admin/api/AdvertiserReports/date?token=".$getEurekaToken."&filters=date:".$threeMonthsDate."_".$currentDate.";campaign:".$campaign_id_eurreeka);
                  $getCampaigneurrekkaa = json_decode($getCampaignCLicks);
                  if(!empty($getCampaigneurrekkaa->response->list)){
                  		$totalClicks     = $getCampaigneurrekkaa->response->total->adv_clicks;
                  		$totalConversion = $getCampaigneurrekkaa->response->total->adv_conversions;
                 	}else{
                 		$totalClicks     = 0;
                  		$totalConversion = 0;
                 	}
                  $eureka[$j]['clicks_per_ip']     =    $totalClicks; 
                  $eureka[$j]['conversions_daily'] =   $totalConversion; 
                  $eureka[$j]['budget_total_sum']  =   $eurrekabalance;
                  $eureka[$j]['platform'] =  "eureka";
                  $eureka[$j]['platform_image'] = '<img src="images/eureka.png" alt="eureka" style="height: 10px;
    width: 64px;"/><span style="display:none">eureka</span>';
                $j++;

              }

            }

          }

        }

        $totalFunds = $eurrekabalance + $Yeesshbalance + $mydspMoney;
        $combine_campaign = array_merge((array)$dspcampaign, (array)$yes, (array)$eureka);
         ?>
        <script type="text/javascript">
            $('.loader').hide();
         </script>
        <?php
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
        ?>
           <div class="col-md-12">
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Status and specifications</h3>
                  <div class="funds-box">
                    <p>Total available funds: $<strong><?php echo number_format($totalFunds,2);?></strong> <span><i class="fa fa-info-circle" data-html="true" data-toggle="tooltip" data-placement="top" title=" DSP: <?php echo "$".number_format($Yeesshbalance,2); ?> <br>
                       Eureekkaa: <?php echo "$".number_format($eurrekabalance,2); ?> <br>
                       myDSP: <?php echo "$".number_format($mydspMoney,2); ?>"></i></span></p>
                  </div>
                </div>
                <div class="box-body">
                  
        <div class="table-responsive col-md-12">
       
           	<div class="row">
            	<div class="col-md-2 col-md-offset-2">
              		<input type="text" class="form-control search_campaign" placeholder="search campaign">
      			</div>
            	<div class="col-md-2">
            		<select class="enabled_disabled form-control">
		            	<option value="">--Select one--</option>
		              	<option value="yes">Enabled</option>
		              	<option value="no">Disabled</option>
          			</select>
          		</div>
          		<div class="col-md-2"><button class="btn btn-primary clear_filter">Clear filters </button></div>
      		</div>
  
                     
                 <table id="websites" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                         <th>#ID</th>
                        <th>Platform</th>
                        <th>Enabled</th>
                        <th>Campaign name</th>
                        <th>Campaign budget</th>
                        <th>Total Cost</th>
                        <th>Total Clicks</th>
                        <th>Total Conversions</th>
                        <th style="text-align:center;">Action</th>
                      </tr>
                      <tr>
                      	<td colspan=20 style="padding:0px;">

                      		<div style="position:relative;width:100%;height:50px;">
                      			<div id=sndmenu align=center style="background:#fff;width:100%;padding:10px 0px;">
                      			</div>
                      		</div>

                      	</td>
                      </tr> 
                    </thead>
                    <tbody>
        
        
                <?php if(!empty($combine_campaign)){
                        foreach ($combine_campaign as $key => $value) { 
                        	$platform_name = ($value['platform'] == "dsp") ? "Mydsp" : (($value['platform'] == "yes") ? "Yessshh" : "Eurekka");

                          $platform_url = ($value['platform'] == "dsp") ? "https://mydsp.yeesshh.com/account_advertiser_campaigns.php" : (($value['platform'] == "yes") ? "https://dsp.yeesshh.com/advertiser/campaigns" : "https://push.eureekkaa.com/advertiser/campaigns");
                        	?>
                        		<tr>
                            <td class="camapign_row" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;"><?php echo $value['id'];?></td>
                        		<td class="camapign_row" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;"><?php echo $value['platform_image'];?></td>

                        		<td class="camapign_row" style="text-align: center;" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;"><?php echo ($value['is_active'] == 1)? '<img src="images/tick.png" alt="right" style="height:15px;"/><span style="display:none">Yes</span>' : '<img src="images/cross.png" alt="cross" style="height:15px;"/><span style="display:none">No</span>';?></td>

                        		<td class="camapign_row"  title="<?php echo $value['name'];?>" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;"><a href="#" style="text-decoration: underline;"><?php echo substr($value['name'], 0,18);?></a></td>

                        		<td class="camapign_row" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;"><?php echo !empty($value['budget_total']) ? '$'.number_format($value['budget_total'],2) : 'NA';?></td>

                        		<td class="camapign_row" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;">$<?php echo !empty($value['cost_total']) ? number_format($value['cost_total'],2) : 0.00; ?></td>

                        		<td class="camapign_row" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;"><?php echo !empty($value['clicks_per_ip']) ? number_format($value['clicks_per_ip'],0) : 0;?></td>

                        		<td class="camapign_row" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;"><?php echo !empty($value['conversions_daily']) ? number_format($value['conversions_daily'],0) : 0;?></td>


                           

                           
                            <?php if($value['platform'] == "yes"){ 
                                   $platrurl = "https://dsp.yeesshh.com/advertiser/campaigns/edit/".$value['id'];
                                   $finaslurl = urlencode($platrurl);
                                   $statUrl = "https://dsp.yeesshh.com/advertiser/reports/cpc-reports/campaign=".$value['id']."/date";
                              ?>
                            <td class="camapign_row"><a target="_blank" class="btn yeesshhYellowBtn" style="margin-right: 10px;" href="https://mydsp.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl=<?php echo $finaslurl;?>" >Edit </a>
                              <a target="_blank" class="btn yeesshhBlueBtn" href="https://mydsp.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl=<?php echo $statUrl; ?>" >Stats</a>
                            </td>
                          <?php }else if ($value['platform'] == "dsp"){ 
                            $platrurl = "https://mydsp.yeesshh.com/account_advertiser_edit_campaign.php?id=".$value['id'];
                            //$finaslurl = urlencode($platrurl);
                            $statUrl = "https://mydsp.yeesshh.com/account_advertiser_reports.php?id=".$value['id']."";

                          ?>
                           <td class="camapign_row"><a target="_blank" class="btn yeesshhYellowBtn" style="margin-right: 10px;" href="<?php echo $platrurl;?>" >Edit</a>

                           <a target="_blank" class="btn yeesshhBlueBtn" href="<?php echo $statUrl; ?>" >Stats</a>
                          </td>
                            <?php }else{ 
                          $platrurl = "https://push.eureekkaa.com/advertiser/campaigns/edit/".$value['id'];
                          $statUrl = "https://push.eureekkaa.com/advertiser/reports/cpc-reports/campaign=".$value['id']."/date";
                          $finaslurl = urlencode($platrurl);
                          ?>
                          <td class="camapign_row"><a target="_blank" class="btn yeesshhYellowBtn" style="margin-right: 10px;" href="https://mydsp.yeesshh.com/redirects_login.php?type=eurreka&redirectUrl=<?php echo $finaslurl; ?>" >Edit</a>

                            <a target="_blank" class="btn yeesshhBlueBtn"  href="https://mydsp.yeesshh.com/redirects_login.php?type=eurreka&redirectUrl=<?php echo $statUrl; ?>" >Stats</a>
                          </td> 
                          
                        <?php } ?>
                          </tr>
                        <?php   }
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
      <footer class="main-footer">
        <div class="container">
          Copyright protected &copy; 2010-<?=date("Y");?> <b>Yeesshh Ltd.</b> All rights reserved.
        </div><!-- /.container -->
      </footer>
    </div><!-- ./wrapper -->

    <!-- <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script> -->
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <script src='plugins/fastclick/fastclick.min.js'></script>
    <script src="dist/js/app.min.js" type="text/javascript"></script> 
    <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script> 
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js" type="text/javascript"></script> 
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.3.1/js/dataTables.select.min.js" type="text/javascript"></script> 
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
    	var table = $('#websites').DataTable({
    		"aaSorting": [],
    		"aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ],
    	});

      $('.enabled_disabled').on('change', function(){
        var search_val = $(".search_campaign").val();
        var dropdown_val = $(this).val();
        var search_text = search_val+" "+dropdown_val;
        // alert(search_text);
       table.search(search_text).draw();   
     });

      $('.search_campaign').on('keyup', function(){
        var dropdown_val = $(".enabled_disabled").val();
        var search_val = $(this).val();
        var search_text = search_val+" "+dropdown_val;        
       table.search(search_text).draw();   
     });

      $('.clear_filter').on('click', function(){
        $(".search_campaign").val(" ");
       $('.enabled_disabled').prop('selectedIndex',0);
      table.search($(".enabled_disabled").val()).draw() ;
     });

      $(document).on('click','td.camapign_row',function(){
        // alert();
        var platform = $(this).attr("data-platform");
        var id = $(this).data("id");
        console.error(platform);
        if(platform == "dsp"){
          var statsUrl =  "https://mydsp.yeesshh.com/account_advertiser_reports.php?&id="+id+"";
        
          window.open(statsUrl,"_blank");
        }else if(platform == "yes"){

          <?php
            $platrurl = urlencode("https://dsp.yeesshh.com/advertiser/campaigns");
            $finaslurl = "https://mydsp.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl=".$platrurl; ;
          ?>

          var statsUrl = "https://dsp.yeesshh.com/advertiser/reports/cpc-reports/campaign="+id+"/date";
          // alert("redirect to yes");
          window.open(statsUrl,"_blank");
          return false;
        }else if(platform == "eureka"){
          <?php
            $platrurl = urlencode("https://push.eureekkaa.com/advertiser/campaigns");
            $finaslurl = "https://mydsp.yeesshh.com/redirects_login.php?type=eurreka&redirectUrl=".$platrurl; ;
          ?>
          var statsUrl = "https://push.eureekkaa.com/advertiser/reports/cpc-reports/campaign="+id+"/date";
          // alert("redirect to eureka");
          window.open(statsUrl,"_blank");
          return false;
        }
      })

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
          $(".selectAll").prop("checked",false);
        }else if($(this).prop("checked")){
        }
      });

      $(document).on("click",".selectAll", function(){
      	var atLeastOneIsChecked = $('input[name="platform_name"]:checked').length;
      	if(atLeastOneIsChecked > 0){
      		$("#b7,#b5").removeClass("disabled");
      	}else{
      		$("#b7,#b5").addClass("disabled");
      	}
      });

      $(document).on("click","#b7", function(){
      	var campaign_id = $('.platform_check:checked').map(function() {return this.value;}).get().join(',');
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
      				window.location.href = 'logout.php';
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
    </script>


<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>
  </body>
</html>
