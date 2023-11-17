<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: ../logout.php'); die(); }
//if($q[username]!='tgves' && $q[username]!='t.bogdan') { header('location: ../logout.php'); die(); }
if(($q[usertype]!='admin') && ($q[usertype]!='account_manager'))  { 
  // echo "here";exit;
  header('location: ../logout.php'); die(); 
}
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($q[status]=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");


?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Admin - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<link rel="icon" type="image/png" href="images/favicon.png">
	<link href="librarii/select2.min.css" rel="stylesheet" />
	<link href="css/select2.css" rel="stylesheet" />
    <!--[if lt IE 9]>
        <script src="librarii/html5shiv.min.js"></script>
        <script src="librarii/respond.min.js"></script>
    <![endif]-->
  </head>
  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="skin-red-light layout-top-nav fixed" style="z-index:-2">
  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">

<? require_once 'account_menu.php'; ?>      
      
    
      
      <!-- Full Width Column -->
      <div class="content-wrapper">
        <div class="container">
          <!-- Content Header (Page header) -->
          <section class="content-header">
            <h1>
              Admin
              <small>Server time : <b><?=date("H:i:s");?></b> Server load : <b><? $avgs= @file_get_contents('/proc/loadavg'); print_r($avgs); ?></b></small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
         
          
          <div class="row">
            <?php 

          $campaignJoin = $campaignWhere = $campaignsSelect = $publisherWhere = $campaignWhereSecond = $usersWhere = $transactionWhere = $transactionJoin = '';
            if($q[usertype]=='account_manager'){
              $campaignsSelect = ' , users.owner ';
              $campaignJoin = 'LEFT JOIN `users` ON users.username = campaigns.username';
              $campaignWhere =  "AND users.owner = '".$q['username']."'";
              $campaignWhereSecond =  "WHERE users.owner = '".$q['username']."'";
              $publisherWhere =  "AND `owner` = '".$q['username']."'";
              $usersWhere =  " WHERE `owner` = '".$q['username']."'";
              $transactionJoin =  'LEFT JOIN `users` ON users.username = transactions.username';
              $transactionWhere =  "AND users.owner = '".$q['username']."'";

            }

                          	
            /*
            <div class="col-md-4">
              <div class="info-box bg-red">
                <span class="info-box-icon"><i class="fa fa-dollar"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">CAMPAIGN FUNDS</span>
                  <span class="info-box-number">$<? $cf = mysql_fetch_assoc(mysql_query("SELECT SUM(`budget`) AS `bd` FROM `campaigns`")); echo $cf[bd]; ?> USD</span>
                  <div class="progress">
                    <div class="progress-bar"></div>
                  </div>
                  <span class="progress-description">
                    Funds remaining in campaigns
                  </span>
                </div><!-- /.info-box-content -->
              </div><!-- /.info-box -->
            </div>

            <div class="col-md-4">
              <div class="info-box bg-red">
                <span class="info-box-icon"><i class="fa fa-dollar"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">PENDING MONEY</span>
                  <span class="info-box-number">$<? $cf = mysql_fetch_assoc(mysql_query("SELECT SUM(`pending_money`) AS `pm`, SUM(`money`) AS `mo` FROM `users`")); echo $cf[pm]; ?> USD</span>
                  <div class="progress">
                    <div class="progress-bar"></div>
                  </div>
                  <span class="progress-description">
                    Publishers pending money
                  </span>
                </div><!-- /.info-box-content -->
              </div><!-- /.info-box -->
            </div> 
            <div class="col-md-4">
              <div class="info-box bg-red">
                <span class="info-box-icon"><i class="fa fa-dollar"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">AVAILABLE MONEY</span>
                  <span class="info-box-number">$<?=$cf[mo]; ?> USD</span>
                  <div class="progress">
                    <div class="progress-bar"></div>
                  </div>
                  <span class="progress-description">
                    All users available funds
                  </span>
                </div><!-- /.info-box-content -->
              </div><!-- /.info-box -->
            </div>*/ ?>
    
          <div class="col-md-6">
            <div class="box box-danger">
              <div class="box-header with-border">
              <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Network pending</h3>
                <div class="box-tools pull-right">
                  <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                </div><!-- /.box-tools -->
              </div><!-- /.box-header -->
                <div class="box-body with-border" align=center>
                  <div id=loader2>


                        <!-- SELECT campaigns.id , users.owner FROM `campaigns` LEFT JOIN `users` ON users.username = campaigns.username WHERE campaigns.status='Pending' AND users.owner = $q['usernane'] -->
                      <div style="width:19%;margin-right:1%;float:left;">
                        <a href="campaigns.php?stat=Pending" class="btn btn-default btn-block" align=center>
                        Campaigns
                        <h1><?=mysql_num_rows(mysql_query("SELECT campaigns.id ".$campaignsSelect." FROM `campaigns` ".$campaignJoin." WHERE campaigns.status='Pending'".$campaignWhere.""));?></h1>
                        </a>
                      </div>
                      <div style="width:19%;margin-right:1%;float:left;">
                        <a href="websites.php?stat=Pending" class="btn btn-default btn-block" align=center>
                        Publishers
                        <h1><?=mysql_num_rows(mysql_query("SELECT `id` FROM `publishers` WHERE `status`='pending' ".$publisherWhere.""));?></h1>
                        </a>
                      </div>
                      <?php
                      /*
                      <div style="width:19%;margin-right:1%;float:left;">
                        <a href="billing.php?stat=Withdraw" class="btn btn-default btn-block" align=center>
                        Withdraws
                        <h1><?=mysql_num_rows(mysql_query("SELECT `id` FROM `transactions` WHERE `status`='Pending'"));?></h1>
                        </a>
                      </div>
                      <div style="width:19%;margin-right:1%;float:left;">
                        <a href="billing.php?stat=Withdraw wire" class="btn btn-default btn-block" align=center>
                        Wire withdr.
                        <h1><?=mysql_num_rows(mysql_query("SELECT `id` FROM `transactions_wire` WHERE `status`='Pending'"));?></h1>
                        </a>
                      </div>
                      */ ?>
                  <div style="width:19%;margin-right:1%;float:left;">
                    <a href="support.php" class="btn btn-default btn-block" align=center>
                    Support
                    <h1><? $nm=mysql_num_rows(mysql_query("SELECT `id` FROM `supportadmin`")); echo $nm; ?></h1>
                    </a>
                    <? if($nm>'0' && $user!='tgves'){ ?>
                    <object width="0" height="0" data="sound.swf" style="position:absolute;z-index:-1;"></object>
                    <? } ?>
                  </div>
               </div>
            </div>
          </div>
        </div>


             
            
            <div class="col-md-6">
            <div class="box box-danger">
				  <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Network general information</h3>
				    <div class="box-tools pull-right">
				      <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
				    </div><!-- /.box-tools -->
				  </div><!-- /.box-header -->
            <div class="box-body with-border" align=center>
				<div class="col-md-12">
				<div class="btn-group" style="width:100%;">
					<a href="campaigns.php" class="btn btn-default" align=center style="width:20%;">
					Campaigns

					<h1><?=mysql_num_rows(mysql_query("SELECT campaigns.id FROM `campaigns` ".$campaignJoin." ".$campaignWhereSecond." " ));?></h1>
					<span class="badge" style="position:absolute;right:10%;background:#ebebeb;color:green;top:80%;"><? $timestamp = strtotime('today midnight'); $nm = mysql_num_rows(mysql_query("SELECT `id` FROM `campaigns` WHERE `username` IN (SELECT `username` FROM `users` WHERE `reg_date`>'$timestamp' ".$publisherWhere." )")); echo '+'.$nm; ?></span>
					</a>
					<a href="websites.php" class="btn btn-default" align=center style="width:20%;position:relative;">
					Publishers
					<h1><?=mysql_num_rows(mysql_query("SELECT publishers.id FROM `publishers` WHERE `status`='live' ".$publisherWhere." "));?></h1>
					<span class="badge" style="position:absolute;right:10%;background:#ebebeb;color:green;top:80%;"><? $timestamp = strtotime('today midnight'); $nm = mysql_num_rows(mysql_query("SELECT `id` FROM `publishers` WHERE `status`!='live' $publisherWhere ")); echo '+'.$nm; ?></span>
					</a>
					<a href="users.php" class="btn btn-default" align=center style="width:20%;position:relative;">
					Users
					<h1><?=mysql_num_rows(mysql_query("SELECT `id` FROM `users` ".$usersWhere." "));?></h1>
					<span class="badge" style="position:absolute;right:10%;background:#ebebeb;color:green;top:80%;"><? $timestamp = strtotime('today midnight'); $nm = mysql_num_rows(mysql_query("SELECT `id` FROM `users` WHERE `reg_date`>'$timestamp' $publisherWhere")); echo '+'.$nm; ?></span>
					</a>
					<a href="billing.php?stat=Deposit" class="btn btn-default" align=center style="width:20%;">
					Deposits
					<h1><?=mysql_num_rows(mysql_query("SELECT transactions.id FROM `transactions` ".$transactionJoin." WHERE `type`='Deposit' ".$campaignWhere." "));?></h1>
					<span class="badge" style="position:absolute;right:10%;background:#ebebeb;color:green;top:80%;"><? $timestamp = strtotime('today midnight'); $nm = mysql_num_rows(mysql_query("SELECT transactions.id FROM `transactions` ".$transactionJoin." WHERE `date`>'$timestamp' AND `type`='Deposit' ".$campaignWhere." ")); echo '+'.$nm; ?></span>
					</a>
          <?php
          /*
					<a href="billing.php?stat=Withdraw" class="btn btn-default" align=center style="width:20%;">
					Withdraws
					<h1><?=mysql_num_rows(mysql_query("SELECT `id` FROM `transactions` WHERE `type`='Withdraw'"));?></h1>
					<span class="badge" style="position:absolute;right:10%;background:#ebebeb;color:green;top:80%;"><? $timestamp = strtotime('today midnight'); $nm = mysql_num_rows(mysql_query("SELECT `id` FROM `transactions` WHERE `date`>'$timestamp' AND `type`='Withdraw'")); echo '+'.$nm; ?></span>
					</a>
          */ ?>
				</div>
				</div>
           	</div>
           	</div>
            </div>
           

            <div class="col-md-12">
            <div class="box box-danger">
				  <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Online users</h3>
				    <div class="box-tools pull-right">
				      <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
				    </div><!-- /.box-tools -->
				  </div><!-- /.box-header -->
            <div class="box-body with-border">
				<div class="col-md-12">
					
					<?
					$acumtimp = time();
					$acumtimp = time()-120;
					$a = mysql_query("SELECT * FROM `users` WHERE `online`>'$acumtimp'");
					while($row=mysql_fetch_array($a)){
					 echo $row[username].', ';
					}
					?>

				</div>
           	</div>
            </div>
            </div>



			<div id=loader></div>


			<!-- /.col -->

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

    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <script src='plugins/fastclick/fastclick.min.js'></script>
    <script src="dist/js/app.min.js" type="text/javascript"></script>
	<script src="librarii/select2.min.js"></script>
	<script src="librarii/highcharts.js"></script>
	<script src="js/jquery.highchartTable.js"></script>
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
	$("select").select2();
	</script>

	<script>
	jQuery(document).ready(function() {
		$( "#loader" ).html( '<div align=center><img style="margin:150px;" src=images/loading2.gif></div>' );
        //prevent Default functionality
        //get the action-url of the form
        var actionurl = "index_load-temp.php";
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
	<script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }
   	setInterval( function(){
      // alert();
   		$("#loader2").load('index_load2-temp.php');
   	},10000);
    </script>


  </body>
</html>
