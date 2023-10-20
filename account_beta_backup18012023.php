<?
require_once 'config.php';
require_once 'function.php';

if(!(isset($_COOKIE['PuTlogged']))){; header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){; header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q["id"]=='') { header('location: logout.php'); die(); }
if($p["id"]=='') { header('location: account_profile.php'); die(); }
/*if($p["id"]=='') { header('location: account_just_registered.php'); die(); }*/
//if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
if($q["status"]=='Banned' || $q["status"]=='Deleted') { header('location: logout.php'); die(); }
//$country = $_SERVER['GEOIP_COUNTRY_CODE'];
?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Dashboard - myDSP</title>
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
  #world-map2{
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
  <body class="skin-red-light layout-top-nav fixed">
  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">

<? require_once 'account_menu.php'; ?>      

      <!-- Full Width Column -->
      <div class="content-wrapper">
        <div class="container">
          <!-- Content Header (Page header) -->
          <section class="content-header dashhead">
            <h1>
              Dashboard
              <small>Beta version 3.2.2</small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <?php
                if(isset($_REQUEST["hubspotutk"]) && !empty($_REQUEST["hubspotutk"])){

                  $hubspotutk = htmlspecialchars($_REQUEST["hubspotutk"],ENT_QUOTES); 
                  $checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccount($q['id']);
                  $c_u_json = json_encode($checkCreateUpdateHubspotAccount);

                  if(isset($checkCreateUpdateHubspotAccount[vid]) && !empty($checkCreateUpdateHubspotAccount[vid])){
                  mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json', `hs_id` = '$checkCreateUpdateHubspotAccount[vid]' WHERE `mydsp_user_id`='$q[id]'");
                  }else{
                  mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json' WHERE `mydsp_user_id`='$q[id]'");                  
                  }

                  createHubspotAccountutf($q['id'],$hubspotutk);

                }
          ?>
          
          <div class="row">
            <? $totalmoney = $q["money"]+$q["pending_money"]; $perc1 = (int)($q["money"]*100/$totalmoney); $perc2 = (int)($q["pending_money"]*100/$totalmoney); ?>
            
            
            
            
            <?
            if(isset($_POST['subrev'])){
            
            $type = htmlspecialchars($_REQUEST['type'],ENT_QUOTES);
            $textar = htmlspecialchars($_REQUEST['textar'],ENT_QUOTES);
            $subject = htmlspecialchars($_REQUEST['subject'],ENT_QUOTES);
            $dateadd = time();
            $useradd = $user;
            $lastadd = mysql_fetch_assoc(mysql_query("SELECT `date` FROM `community` WHERE `username`='$useradd' ORDER BY `id` DESC LIMIT 1"));
            $lastadddate=$dateadd-$lastadd["date"];
            
	            if($type!='Review' && $type!='Suggestion' && $type!='Payment proof'){ 
	            echo '    <div class="col-md-12"><div class="alert alert-warning alert-dismissable">
		                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
		                    <h4><i class="icon fa fa-warning"></i> Error!</h4>
		                    You must select what you are adding.
		                  </div></div>';
		        } else if(strlen($textar)<'16'){
	            echo '    <div class="col-md-12"><div class="alert alert-warning alert-dismissable">
		                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
		                    <h4><i class="icon fa fa-warning"></i> Error!</h4>
		                    You must add at least 16 characters to your text.
		                  </div></div>';
		        } else if(strlen($subject)<'8'){
	            echo '    <div class="col-md-12"><div class="alert alert-warning alert-dismissable">
		                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
		                    <h4><i class="icon fa fa-warning"></i> Error!</h4>
		                    You must add at least 8 characters to your subject.
		                  </div></div>';
		        } else if($lastadddate<'300'){
	            echo '    <div class="col-md-12"><div class="alert alert-warning alert-dismissable">
		                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
		                    <h4><i class="icon fa fa-warning"></i> Error!</h4>
		                    You can only post once every 5 minutes.
		                  </div></div>';
		        } else {
	            echo '    <div class="col-md-12"><div class="alert alert-success alert-dismissable">
		                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
		                    <h4><i class="icon fa fa-check-square-o"></i> Success!</h4>
		                    Your '.$type.' has been successfully submitted.
		                  </div></div>';
		        mysql_query("INSERT INTO `community` (`category`,`username`,`subject`,`text`,`date`,`approved`) VALUES('$type','$useradd','$subject','$textar','$dateadd','0')");
		        }
            
            
            }
            
            ?>
            
           
		                  
		                  
            
            <div class="col-md-6">
              <div class="info-box bg-red">
                <span class="info-box-icon"><i class="fa fa-money"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">ACCOUNT BALANCE</span>
                  <span class="info-box-number">$<?=number_format($q["money"],2);?> USD</span>
                  <div class="progress">
                    <div class="progress-bar" style="width: 100%"></div>
                  </div>
                  <span class="progress-description">
                    Total funds in your account
                  </span>
                </div><!-- /.info-box-content -->
              </div><!-- /.info-box -->
            </div>

			<div class="col-md-6">
				<div class="box box-danger" style="overflow:hidden;">
			        <div class="box-header with-border" style="background:#fff;">
						<div><h3 class="box-title" style="padding-top:0px;"><i class="fa fa-info fa-fw"></i> Information!</h3></div><div>You can top up with Paypal, Credit card, Bitcoin or wire:<br><a href="https://knowledge.yeesshh.com/payment-options" style="margin-top:-5px;" class="btn btn-sm btn-danger pull-right" target=_blank>Read more</a></div>
					</div>
				</div>
			</div>



            <div class="col-md-6">
            
              <!-- Map box -->
              <div class="box box-solid">
                <div class="box-header titlehead">
                  <!-- tools box -->
                  <i class="fa fa-map-marker"></i>
                  <h3 class="box-title">
                    Traffic insights
                  </h3>
                </div>
                <div class="box-body">
                  <div id="world-map" style="height: 230px; width: 100%;"></div>
                </div><!-- /.box-body-->
                <div class="box-footer">
		            <a style="width:45%;line-height:12pt;" class="btn btn-app" href="account_publisher_websites.php"><i class="fa" style="font-weight:bold;font-family: 'Source Sans Pro','Helvetica Neue',Helvetica,Arial,sans-serif;"><?=mysql_num_rows(mysql_query("SELECT `id` FROM `publishers` WHERE `status`='active'"));?></i><br>Publishers</a>
		            <a style="width:45%;line-height:12pt;" class="btn btn-app" href="account_publisher_reports.php"><i class="fa fa-bar-chart"></i><br>Reports</a>
                </div>
              </div>
              <!-- /.box -->
            
            </div>
             
            <div class="col-md-6">
            
              <!-- Map box -->
              <div class="box box-solid">
                <div class="box-header titlehead">
                  <!-- tools box -->
                  <i class="fa fa-map-marker"></i>
                  <h3 class="box-title">
                    Advertiser insights
                  </h3>
                </div>
                <div class="box-body">
                  <div id="world-map2" style="height: 230px; width: 100%;">
                  <?
                  $stdate = date("Ymd");
                  $camptod = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `username`='$q[username]' ORDER BY `imp` DESC LIMIT 1"));
				  if($camptod["imp"]>'0'){
                  $topc = mysql_fetch_assoc(mysql_query("SELECT sum(`impressions`) AS `cnt`,sum(`rpm`) AS `spent`  FROM `views_total` USE INDEX(idxdate) WHERE `advertiser`='$q[id]' AND `date`='$stdate'"));
                  $toptoday = mysql_fetch_assoc(mysql_query("SELECT sum(`impressions`) AS `cnt`,sum(`rpm`) AS `spent` FROM `views_total` USE INDEX(idxdate) WHERE `campaign`='$camptod[id]' AND `date`='$stdate'"));
                  ?>
                  <div class="col-md-5">
                  <span style="font-size:12pt;"><b>General information</b></span><br>
                  <hr style="margin:5px 0px 5px 0px;">
                  <b>Active campaigns today</b><br>
                  <?=mysql_num_rows(mysql_query("SELECT `id` FROM `campaigns` WHERE `imp`>'0' AND `username`='$q[username]'"));?> Campaign(s)
                  <hr style="margin:5px 0px 5px 0px;">
                  <b>Today traffic</b><br>
                  <?=number_format($topc[cnt]);?> Impressions
                  <hr style="margin:5px 0px 5px 0px;">
                  <b>Today spent</b><br>
                  $<?=number_format($topc[spent],2);?> USD
                  <hr style="margin:5px 0px 5px 0px;">
                  <b>Average eCPM</b><br>
                  $<? $ecpm = $topc[spent] / $topc[cnt] * 1000; echo number_format($ecpm,2); ?> USD
                  </div>


                  <div class="col-md-7">
                  <span style="font-size:12pt;"><b>Top campaign today</b></span><br>
                  <hr style="margin:5px 0px 5px 0px;">
	                  <div class="col-md-4 no-padding">
	                  <? $perc = $toptoday[cnt]*100/$topc[cnt]; $perc = floor($perc); ?>
					  <div class="chart" data-percent="<?=$perc;?>"><?=$perc;?>%</div>
					  </div>
	                  <div class="col-md-8 no-padding" style="padding-top:22px !important;">
	                  <b><?=$camptod[title];?></b><br>
	                  <?=number_format($toptoday[cnt]);?> Impressions
	                  </div>
					  <div class="clearfix"></div>
                  <hr style="margin:5px 0px 5px 0px;">
	                  <div class="col-md-4 no-padding">
	                  <? $perc = $toptoday[spent]*100/$topc[spent]; $perc = floor($perc); ?>
					  <div class="chart" data-percent="<?=$perc;?>"><?=$perc;?>%</div>
					  </div>
	                  <div class="col-md-8 no-padding" style="padding-top:22px !important;">
	                  <b>Today spent</b><br>
	                  $<?=number_format($toptoday[spent],2);?> USD
	                  </div>
					  <div class="clearfix"></div>
                  </div>

					<? } else { ?>
		                  	<table class="table">
			                  	<tbody>
								<tr><td colspan=2>You have no active campaigns today.</td></tr>
								<tr>
								<td>
								<b><i class="fa fa-info-circle fa-fw"></i> Learn more about advertising with us :</b><br>
								<ul>
								<li><a href="https://knowledge.yeesshh.com/how-it-works" target=_blank>Advertising on Yeesshh</a></li>
								<li><a href="https://knowledge.yeesshh.com/optimize-performance" target=_blank>Domain tracking for campaigns</a></li>
								<li><a href="https://knowledge.yeesshh.com/refund" target=_blank>Refund policy</a></li>
								</ul>
								</td>
								<td>
								<b><i class="fa fa-briefcase fa-fw"></i> Legal :</b><br>
								<ul>
								<li><a href="https://www.yeesshh.com/yeesshh-user-agreement/" target=_blank>Terms of Service</a></li>
								<li><a href="https://www.yeesshh.com/legal/" target=_blank>Privacy Policy</a></li>
								<li><a href="https://www.yeesshh.com/support/" target=_blank>Contact</a></li>
								</ul>
								</td>
								</tr>
								<tr><td colspan=2><b><i class="fa fa-life-ring fa-fw"></i> Need help?!</b><br>For any questions regarding any of our features feel free to use the live support section in the bottom of this page, or simply send us a message via our <a href="https://www.yeesshh.com/support/" target=_blank>Contact</a> page.</td></tr>
								</tbody>
							</table>
					
					<? } ?>
                  
                    
                  </div>
                </div><!-- /.box-body-->
                <div class="box-footer advrtinsght">
		            <a style="width:17%;line-height:12pt;letter-spacing:-1px;" class="btn btn-app" href="account_advertiser_new_campaign.php"><i class="fa fa-bullhorn"></i><br>New campaign</a>
		            <a style="width:17%;line-height:12pt;" class="btn btn-app" href="account_advertiser_campaigns.php"><i class="fa" style="font-weight:bold;font-family: 'Source Sans Pro','Helvetica Neue',Helvetica,Arial,sans-serif;"><?=mysql_num_rows(mysql_query("SELECT `id` FROM `campaigns` WHERE (`status`='Active' OR `status`='Paused') AND `username`='$q[username]'"));?></i><br>Campaigns</a>
		            <a style="width:17%;line-height:12pt;" class="btn btn-app" href="account_advertiser_reports.php"><i class="fa fa-line-chart"></i><br>Reports</a>                
		            <a style="width:17%;line-height:12pt;" class="btn btn-app" href="https://payments.yeesshh.com/PaymentProcessing/mydsp/Paypal/payment.php?adv_id=<?php echo($q[id]); ?>&p=mydsp" target=_blank><i class="fa fa-credit-card"></i><br>Deposit funds</a>
		            <a style="width:17%;line-height:12pt;" class="btn btn-app" href="transactions.php"><i class="fa fa-money"></i><br>Transactions</a>
                </div>
              </div>
              <!-- /.box -->
            
            </div>
            
			<div class="col-md-12 insghtnet">
		      <a href="account_insights.php" onclick="nced();" class="btn btn-danger btn-block" data-toggle="modal" data-target=".bs-modal"><i class="fa fa-thumbs-up fa-fw"></i> Yeesshh Insights &nbsp; &nbsp; <small style="color:#fff;">Click here to help us improve our network. Your opinion matters!</small></a>
      		<br>
			</div>


			<div class="col-md-6">
			
              <div class="box box-danger">
                <div class="box-header with-border titlehead">
                  <h3 class="box-title"><i class="fa fa-bell-o fa-fw" style="font-size:15px;"></i> Notifications               
              <? 
              $numnotif = (int)mysql_num_rows(mysql_query("SELECT `id` FROM `notifications` WHERE `username`='$user' AND `status`='1'")); 
              if($numnotif=='0') {
              echo '';
              }
              if($numnotif=='1') {
              echo '<span class="badge bg-purple">1</span>';
              }
              if($numnotif>'1') {
              echo '<span class="badge bg-aqua">'.$numnotif.'</span>';
              }
              ?>
</h3>
                </div>
                <div class="box-body" id="notifbox">
                
                
                <? 
                $a = mysql_query("SELECT * FROM `notifications` WHERE `username`='$user' ORDER BY `id` DESC LIMIT 10");
                while($row=mysql_fetch_array($a)){
                
                	if($row["status"]=='0'){
                	echo '<div class="alert alert-'.$row["type"].'" style="background:#f6f6f6 !important;color:#333 !important;border:1px solid #ddd;">
							<h4>'.$row["title"].'</h4>
							'.$row["description"].'
						</div>';
                	} else {
                			echo '<div class="notifalert alert alert-'.$row["type"].'" id="notif'.$row["id"].'">
										<h4>'.$row["title"].' <small><a class="pull-right" style="cursor:pointer;" onclick="unotif(\'notif'.$row["id"].'\');lscript(\'action_notifications.php?id='.$row["id"].'\');">Mark as read</a></small></h4>
										'.$row["description"].'
									</div>';
                	}
                
                }
                ?>
                

				</div>
				<div class="box-footer" align=right>
				<a style="cursor:pointer;" onclick="unotifall();lscript('action_notifications.php?id=all');" class="btn btn-danger">Mark all as read</a>
				</div>
              </div>
			
			</div>

			<? $sst = mysql_fetch_assoc(mysql_query("SELECT * FROM `supportstatus` WHERE `id`='1'")); ?>
			<? if($sst["status"]=='Online'){ ?>
            <div class="col-md-6">
              <!-- Chat box -->
              <div class="box <? if($sst["status"]=='Online'){ echo 'box-danger'; } else { echo 'box-default'; } ?>">
                <div class="box-header titlehead">
                  <i class="fa fa-comments-o fa-fw" style="font-size:15px;"></i>
                  <h3 class="box-title">Live support - <?=$sst["status"];?></h3>
                </div>
                <div class="box-body chat" id="chat-box" style="">
                
                


                </div><!-- /.chat -->
                <div class="box-footer">
                <form method=post action=account.php id=chat-form>
                  <div class="input-group">
                    <input class="form-control" <? if($sst[status]!='Online'){ echo 'disabled'; } ?> placeholder="Type message..." id="inp" name="inp" autocomplete="off"/>
                    <div class="input-group-btn">
                      <button class="btn btn-danger" <? if($sst[status]!='Online'){ echo 'disabled'; } ?> type=submit><i class="fa fa-plus"></i></button>
                    </div>
                  </div>
                  </form>
                </div>
              </div><!-- /.box (chat box) -->
              </div><!-- /.col -->
				<? } else { ?>
            <div class="col-md-6">
              <!-- Chat box -->
              <div class="box box-danger">
	                <form method=post action=account.php>
                <div class="box-header titlehead">
                  <i class="fa fa-comments-o fa-fw" style="font-size:15px;"></i>
                  <h3 class="box-title">Live support is Offline - Leave us a message</h3>
                </div>
                <div class="box-body" style="height:250px;">
                
                <?
                if(isset($_POST['sendmessage'])){
                	$subject = strip_tags($_REQUEST['subject']);
                	$message = strip_tags($_REQUEST['message']);
                	
                	if(strlen($subject)<'5'){ $error='1'; $ermes='<div id=mesajul class="alert alert-warning"><h4><i class="fa fa-warning"></i> <b>Error!</b></h4> The subject must have be at least 5 characters long.<br><br><div align=right><a style="cursor:pointer;text-decoration:none;" class="btn btn-primary" onclick="document.getElementById(\'mesajul\').style.display=\'none\';document.getElementById(\'fieldurile\').style.display=\'\';document.getElementById(\'sendmessage\').className=\'btn btn-danger\'">Close message</a></div></div>'; }
                	if(strlen($message)<'16'){ $error='1'; $ermes='<div id=mesajul class="alert alert-warning"><h4><i class="fa fa-warning"></i> <b>Error!</b></h4> The message must have be at least 16 characters long.<br><br><div align=right><a style="cursor:pointer;text-decoration:none;" class="btn btn-primary" onclick="document.getElementById(\'mesajul\').style.display=\'none\';document.getElementById(\'fieldurile\').style.display=\'\';document.getElementById(\'sendmessage\').className=\'btn btn-danger\'">Close message</a></div></div>'; }
                	if($q[status]!='Active'){ $error='1'; $ermes='<div id=mesajul class="alert alert-warning"><h4><i class="fa fa-warning"></i> <b>Error!</b></h4> You are not allowed to use this contact form due to a previous restriction that was imposed for your account.<br><br><div align=right><a style="cursor:pointer;text-decoration:none;" class="btn btn-primary" onclick="document.getElementById(\'mesajul\').style.display=\'none\';document.getElementById(\'fieldurile\').style.display=\'\';document.getElementById(\'sendmessage\').className=\'btn btn-danger\'">Close message</a></div></div>'; }
                	
                	if($error!='1'){
                	$ermes='<div id=mesajul class="alert alert-success"><h4><i class="fa fa-check-square-o"></i> <b>Success!</b></h4> Your message has been sent.<br><br><div align=right><a style="cursor:pointer;text-decoration:none;" class="btn btn-primary" onclick="document.getElementById(\'mesajul\').style.display=\'none\';document.getElementById(\'fieldurile\').style.display=\'\';document.getElementById(\'sendmessage\').className=\'btn btn-danger disabled\'">Close message</a></div></div>';
					
					$text = '<table width="100%" cellpadding=10 cellspacing=0 border=1 style="border-style:collapse;">';
					$text .= '<tr><td style="width:30%;">Username : </td><td><b>'.$user.'</b></td></tr>';
					$text .= '<tr><td style="width:30%;">Email address : </td><td><b>'.$q[email].'</b></td></tr>';
					$text .= '<tr><td style="width:30%;">Subject : </td><td><b>'.$subject.'</b></td></tr>';
					$text .= '<tr><td colspan=2>'.$message.'</td></tr>';
					$text .= '</table>';
					
					$sub = $email_subject;
					$headers  = 'MIME-Version: 1.0' . "\r\n";
					$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
					$headers .= 'From: PopeyeAds<noreply@popeyeads.net>' . "\r\n" .
							    'Reply-To: '.$q[email].'' . "\r\n" .
							    'X-Mailer: PHP/' . phpversion();
					mail('support@yeesshh.com','POPEYEADS Offline Contact',$text,$headers);
                	}
                	
                	echo $ermes;
                }
                ?>
                
                <div <? if(isset($_POST['sendmessage'])){ echo 'style="display:none;"'; }?> id="fieldurile">
                <label>Subject :</label>
                <input type="text" class="form-control" name="subject" placeholder="Subject..." value="<?php if(isset($_REQUEST['subject'])){ echo $_REQUEST['subject']; }?>">
				<div class="clearfix" style="margin-top:20px;"></div>
                <label>Your message :</label>
                <textarea class="form-control" name="message" placeholder="Your message..." rows=5><?php if(isset($_REQUEST['message'])){ echo $_REQUEST['message']; }?></textarea>
				</div>
				
                </div><!-- /.chat -->
                <div class="box-footer" align=right>
						<button id=sendmessage type=submit name="sendmessage" class="btn btn-danger <? if(isset($_POST['sendmessage'])){ echo 'disabled'; }?>">Send message</button>
                </div>
	                </form>
              </div><!-- /.box (chat box) -->
              </div><!-- /.col -->
				<? } ?>




          </div><!-- /.row -->
          
          

          </section><!-- /.content -->
        </div><!-- /.container -->
      </div><!-- /.content-wrapper -->
      <footer class="main-footer">
        <div class="container">
	        Copyright protected &copy; 2010-<?=date("Y");?> <b>Yeesshh LTD</b> All rights reserved.
        </div><!-- /.container -->
      </footer>
    </div><!-- ./wrapper -->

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
$a = mysql_query("SELECT sum(`impressions`) AS `cnt`, `country` FROM `views_total` USE INDEX(idxdate) WHERE (`paid`='0' or `paid`='1') AND `date`='$today' GROUP BY `country`");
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
	$("select").select2();

	</script>
	<script>
	$(document).ready(function(){
	  $('#chat-box').slimScroll({
	    height: '250px'
	  });
	  $('#notifbox').slimScroll({
	    height: '250px'
	  });
	});
	</script>
	
	<script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }
    function unotif(elem){
    $('#'+elem).attr("style", "background: #f6f6f6 !important;color:#333 !important; border:1px solid #ddd;");
    }
    function unotifall(){
    $('.notifalert').attr("style", "background: #f6f6f6 !important;color:#333 !important; border:1px solid #ddd;");
    }
    
    function loadsupport(){
    $("#chat-box").load("action_load_support.php");
    setTimeout(function(){
            var scrollTo_int = $("#chat-box").prop('scrollHeight') + 'px';
            $("#chat-box").slimScroll({
                scrollTo : scrollTo_int,
                height: '250px',
                start: 'bottom',
                alwaysVisible: true
            });
            },200);
    }
    loadsupport();
    setInterval(function(){ loadsupport(); }, 10000);
    
    $("#chat-form").submit(function(e){
        var inpval = document.getElementById('inp').value;
		$.post( "action_send_support.php", { inp: ""+inpval+"" } );
        document.getElementById('inp').value='';    
		setTimeout(function(){ loadsupport(); },200);
		e.preventDefault();
	});
    </script>
    
    
    <script>
    function nced(){
    setTimeout(function(){
	new nicEditor({buttonList : ['bold','italic','underline','strikethrough','left','center','right','upload']}).panelInstance('textar');
	},500);
	}
    
    function bidCalculator(){
    $("#tbresult").html("<div align=center><hr><img src='images/loading2.gif'><hr></div>");
    var country = document.getElementById("country").options[document.getElementById("country").selectedIndex].value;
    var category = document.getElementById("category").options[document.getElementById("category").selectedIndex].value;
    var browser = document.getElementById("browser").options[document.getElementById("browser").selectedIndex].value;
    var os = document.getElementById("os").options[document.getElementById("os").selectedIndex].value;
    var origin = document.getElementById("origin").options[document.getElementById("origin").selectedIndex].value;
    $.post( "action_bid_calculator.php?country="+country+"&category="+category+"&browser="+browser+"&os="+os+"&origin="+origin+"", function( data ) {
	  $( "#tbresult" ).html( data );
	});
    }
    
    function txtch(){
		if (document.getElementById('typet1').checked) {
			document.getElementById('textchange').innerHTML='Tell us what you think about myDSP. Your opinion matters. Whether it is a good or bad review we want to know in order to improve ourselves.';
		}
		if (document.getElementById('typet2').checked) {
			document.getElementById('textchange').innerHTML='Do you have an idea that could improve myDSP? We are happy to hear it.';
		}
		if (document.getElementById('typet3').checked) {
			document.getElementById('textchange').innerHTML='Post your payment proof for others to see. You must include a screen shot. Tip! You can use the "Upload image <img src="images/uploadimage.jpg">" button in the textarea.';
		}
    }
    </script>
	<style>
	.nicEdit-panel { padding:5px; }
	.nicEdit-buttonContain { margin-right: 5px; }
	</style>
<script>
$('body').on('hidden.bs.modal', '.modal', function () {
    $(this).removeData('bs.modal');
});
</script>
<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content"></div>
  </div>
</div>
	
  </body>
</html>