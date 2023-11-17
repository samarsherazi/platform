<?
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q["id"]=='') { header('location: logout.php'); die(); }
if($p["id"]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
if($q["status"]=='Banned' || $q["status"]=='Deleted') { header('location: logout.php'); die(); }

?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Campaigns - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<link rel="icon" type="image/png" href="images/favicon.png">
	<link href="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.css" rel="stylesheet" />
	<link href="css/select2.css" rel="stylesheet"/>
	<link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="css/front-style.css" rel="stylesheet" />
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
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
              Campaigns
              <small>User submitted campaigns.</small>
              <a href="account_advertiser_new_campaign.php" class="pull-right btn btn-danger"><i class="fa fa-plus fa-fw"></i> Add a new campaign</a>
            </h1>
          </section>

        <!-- Main content -->
        <section class="content">
          
        <div class="row">

            <?
                $time = time();
				if(isset($_POST['add_funds'])){	


                  
			
    				$cid = (int)$_REQUEST['cid'];
    				$amount = htmlspecialchars($_REQUEST['amount'],ENT_QUOTES);
    				$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='".$q["username"]."'"));
    				if($f["title"]==''){ die(); }
                    $remainingtest = 10 - $q["test_budget"];
					$minbid = '0.50';

                    /*
                    //min bid logic no longer exists
					if($f["country"]!='all'){ $minbid = $minbid + 0.50; }
					if($f["category"]!='0'){ $minbid = $minbid + 0.30; }
					if($f["browser"]!='0'){ $minbid = $minbid + 0.30; }
					if($f["os"]!='0'){ $minbid = $minbid + 0.30; }
					if($f["origin"]!='0'){ $minbid = $minbid + 0.30; }
					if($f["keyword"]!=''){ $minbid = $minbid + 2; }
                    */
				
				if($amount<'0.01'){ 
                    echo '
                    <div style="position:relative;">
                    <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                    <div class="col-md-12"><div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="fa fa-warning"></i> Warning!</h4>
                    <p>Invalid amount</p>
                    </div></div>
                    </div>
                    </div>
                    ';
				} else if($f["country"]=='all' && $f["category"]=='0' && $f["browser"]=='0' && $f["os"]=='0' && $f["origin"]=='0' && $f["keyword"]=='' && $amount>$remainingtest){
                    echo '
                    <div style="position:relative;">
                    <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                    <div class="col-md-12"><div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="fa fa-warning"></i> Warning!</h4>
                    <p>You can only add $'.$remainingtest.' USD more for a test campaign.</p>
                    </div></div>
                    </div>
                    </div>
                    ';
				} else if($amount>$q["money"]){
                    echo '
                    <div style="position:relative;">
                    <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                    <div class="col-md-12"><div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="fa fa-warning"></i> Warning!</h4>
                    <p>You can not add more money than you have.</p>
                    </div></div>
                    </div>
                    </div>
                    ';
				} else {
                    echo '
                    <div style="position:relative;">
                    <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                    <div class="col-md-12"><div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                    <p>You have successfully added $'.$amount.' USD to your campaign: <b>'.htmlspecialchars_decode($f["title"],ENT_QUOTES).'</b>.</p>
                    </div></div>
                    </div>
                    </div>
                    ';
    				$time = time();
                    $campaign_status = "Out of funds";
                    if(($f["budget"] + $amount) > 0){
                        $campaign_status = "Active";
                    }

    				mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign funding','You have successfully added $".$amount." USD to your campaign: <b>".htmlspecialchars_decode($f["title"],ENT_QUOTES)."</b>','info','$time','1')");
    				
                    // mysql_query("UPDATE `users` SET `money`=`money`-'$amount' WHERE `username`='".$q["username"]."'");
    				
                    mysql_query("UPDATE `campaigns` SET `budget`=`budget`+'$amount', `status`='$campaign_status', `synched` = '0', last_budget_applied = '$time:$amount' WHERE `id`='$cid'");
				
    				if($f["country"]=='all' && $f["category"]=='0' && $f["browser"]=='0' && $f["os"]=='0' && $f["origin"]=='0' && $f["keyword"]==''){
    				    mysql_query("UPDATE `users` SET `test_budget`=`test_budget`+'$amount' WHERE `username`='".$q["username"]."'");
    				}
				
				}
				
				
				}




				if(isset($_POST['retract_funds'])){
				
				
				$cid = (int)$_REQUEST['cid'];
				$amount = htmlspecialchars($_REQUEST['amount'],ENT_QUOTES);
				$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='".$q["username"]."'"));
				if($f["title"]==''){ die(); }
				
				if($amount<'0.01'){ 
                echo '
                <div style="position:relative;">
                <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                <div class="col-md-12"><div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Invalid amount</p>
                </div></div>
                </div>
                </div>
                ';
				} else if($amount>$f["budget"]){
                echo '
                <div style="position:relative;">
                <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                <div class="col-md-12"><div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>The amount is above the campaign remaining funds</p>
                </div></div>
                </div>
                </div>
                ';
				} else if($f["status"]=='Pending'){
                echo '
                <div style="position:relative;">
                <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                <div class="col-md-12"><div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You can not withdraw funds from a Pending campaign.</p>
                </div></div>
                </div>
                </div>
                ';
				} else {
                echo '
                <div style="position:relative;">
                <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                <div class="col-md-12"><div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                <p>You have successfully retracted $'.$amount.' USD from your campaign: <b>'.htmlspecialchars_decode($f["title"],ENT_QUOTES).'</b>.</p>
                </div></div>
                </div>
                </div>
                ';
				$time = time();
				mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign funding','You have successfully retracted $".$amount." USD from your campaign: <b>".htmlspecialchars_decode($f["title"],ENT_QUOTES)."</b>','info','$time','1')");
				// mysql_query("UPDATE `users` SET `money`=`money`+'$amount' WHERE `username`='".$q["username"]."'");
				mysql_query("UPDATE `campaigns` SET `budget`=`budget`-'$amount', `synched` = '0', last_budget_applied = '$time:-$amount' WHERE `id`='$cid'");
				}
				
				
				}




            ?>



			<div class="col-md-12">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Status and specifications</h3>
                </div>
                <div class="box-body">
				<div class="table-responsive col-md-12">

                      <?php
                          session_start();
                          if($_SESSION['message']){?>
                                <div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                              <h4><i class="fa fa-warning"></i> Warning!</h4>
                              <p><? echo $_SESSION['message']; ?></p>
                            </div>
                              
                        <? 
                          unset($_SESSION['message']);
                         }
                      ?>
				<table id="websites" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th></th>
                        <th>#ID</th>
                        <th>Campaign</th>
                        <th>URL</th>
                        <th>Countries</th>
                        <th>Bid</th>
                        <th>Budget</th>
                        <th>Position</th>
                        <th>Views&nbsp;today</th>
                        <th>Today&nbsp;spent</th>
                        <th>Status</th>
                      </tr>
						<tr>
						<td colspan=20 style="padding:0px;">

						<div style="position:relative;width:100%;height:50px;">
						<div id=sndmenu align=center style="background:#fff;width:100%;padding:10px 0px;">
							<a id="b1" class="btn btn-sm btn-default pull-left disabled" style="margin-left:8px;" href="" data-toggle="modal" data-target=".bs-modal"><i class="fa fa-info-circle fa-fw"></i> Information</a>
							<a id="b2" class="btn btn-sm btn-default pull-left disabled" style="margin-left:3px;" href=""><i class="fa fa-cog fa-fw"></i> Edit campaign</a>
                            <a id="b10" class="btn btn-sm btn-default pull-left disabled" style="margin-left:3px;" href=""><i class="fa fa-copy fa-fw"></i> Clone campaign</a>
                            <a id="b9" class="btn btn-sm btn-default pull-left disabled" style="margin-left:3px;" href=""><i class="fa fa-bullseye fa-fw"></i> Campaign targeting</a>

							<a id="b8" class="btn btn-sm btn-default pull-left disabled" style="margin-left:3px;" href=""><i class="fa fa-line-chart fa-fw"></i> Reports</a>
			                <a id="b3" class="btn btn-sm btn-default disabled" href="" data-toggle="modal" data-target=".bs-modal"><i class="fa fa-plus fa-fw"></i> Add funds</a>
			                <a id="b4" class="btn btn-sm btn-default disabled" href="" data-toggle="modal" data-target=".bs-modal"><i class="fa fa-minus fa-fw"></i> Retract funds</a>
							<a id="b7" class="btn btn-sm btn-default pull-right disabled" style="margin-right:8px;" onclick="return confirm('Are you sure you want to delete this campaign?');" href=""><i style="color:#f14444;" class="fa fa-times fa-fw"></i> Delete</a>
							<a id="b6" class="btn btn-sm btn-default pull-right disabled" style="margin-right:3px;" href=""><i class="fa fa-pause fa-fw"></i> Pause</a>
							<a id="b5" class="btn btn-sm btn-default pull-right disabled" style="margin-right:3px;" href=""><i class="fa fa-play fa-fw"></i> Activate</a>
						</div>
						</div>

						</td>
						</tr>
                    </thead>
                    <tbody>
				
				
						<?
						$a = mysql_query("SELECT * FROM `campaigns` WHERE `username`='$user' ORDER BY `id` DESC");
						while($row=mysql_fetch_array($a)){
						
						if($row["status"]=='Pending') { $status='<span class="badge">Pending</span>'; }
						if($row["status"]=='Out of funds' && $row["daily_limit_cross"]=='0') { $status='<span class="badge">Out of funds</span>'; }
                        if($row["status"]=='Out of funds' && $row["daily_limit_cross"]=='1' ) { $status='<span class="badge bg-yellow">Daily Limit Reached</span>'; }
                        if($row["status"]=='Out of funds' && $row["advertiser_limit_cross"]=='1' ) { $status='<span class="badge bg-yellow">Advertiser Limit Reached</span>'; }
						if($row["status"]=='Active') { $status='<span class="badge bg-green">Active</span>'; }
						if($row["status"]=='Paused') { $status='<span class="badge bg-orange">Paused</span>'; }
						if($row["status"]=='Denied') { $status='<span class="badge bg-red">Denied</span>'; }
						
						$actions = '';
						if($row["status"]=='Active' || $row["status"]=='Out of funds') { $actions='1'; }
						if($row["status"]=='Paused') { $actions='2'; }
						if($row["status"]=='Pending') { $actions='3'; }
						if($row["status"]=='Denied') { $actions='4'; }
						
						
                        $query = "SELECT * FROM `campaigns` p1 WHERE 
                        (`status`='Active' OR `status`='Paused') AND 
                        `budget`>(`cpm`/1000) AND 
                        (`country` LIKE '%".$row["country"]."%' OR `country`='all') AND 
                        (`category` LIKE '%".$row["category"]."%' OR `category`='0') AND 
                        (`browser` LIKE '%".$row["browser"]."%' OR `browser`='0') AND 
                        (`os` LIKE '%".$row["os"]."%' OR `os`='0') AND 
                        (`origin` LIKE '%".$row["origin"]."%' OR `origin`='0') AND 
                        `cpm`>='".$row["cpm"]."' AND `id`!='".$row["id"]."' AND `allowed`='' 
                        ";

						$position = mysql_num_rows(mysql_query($query));
						$position=$position+1;

						echo '<tr>
								<td width=1%><input type="radio" id="dmn" name="dmn" value="'.$row["id"].'|||'.$actions.'"></td>
								<td width=1%>'.$row["id"].'</td>
								<td><b>'.htmlspecialchars_decode($row["title"],ENT_QUOTES).'</b></td>
								<td><a href="'.htmlspecialchars_decode($row["url"],ENT_QUOTES).'" target=_blank>'.trim_text(htmlspecialchars_decode($row["url"],ENT_QUOTES),24).'</a></td>
								<td>'.htmlspecialchars_decode(str_replace(";","; ",$row["country"]),ENT_QUOTES).'</td>
								<td>$'.number_format($row["cpm"],2).'</td>
								<td>$'.number_format($row["budget"],2).'</td>
								<td width=1%>'.$position.'</td>
								<td width=1%>'.number_format($row["imp"]).'</td>
								<td>$'.number_format($row["today_spent"],2).'</td>
								<td width=1%>'.$status.'</td>
							  </tr>';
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

    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <script src='plugins/fastclick/fastclick.min.js'></script>
    <script src="dist/js/app.min.js" type="text/javascript"></script>	
	<script src="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js"></script>
    <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
    <script src="//cdn.datatables.net/plug-ins/1.10.24/dataRender/ellipsis.js" type="text/javascript"></script>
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
         var cid;
    function lscript(url){
    document.getElementById("imgscript").src=url;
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
       var table = $('#websites').dataTable({
          "bPaginate": false,
          "bLengthChange": false,
          "bFilter": true,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aaSorting": [],
          "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ,{
                'targets': 4, // the target for this configuration, 0 it's the first column
                'render': $.fn.dataTable.render.ellipsis(20)
            }],
          "aoColumns": [{},{},{},{},{},{"sType": "currency"},{"sType": "currency"},{},{},{"sType": "currency"},{}],
         

        });
        
    $(window).on('scroll', function(){
	
	if($(window).scrollTop() > 191 ) {
		$("#sndmenu").addClass('is-fixed');	
		$("#sndmenu").width($("#sndmenu").parent().width());
	} else {
		$("#sndmenu").removeClass('is-fixed');
	}
	});
	
   
    $('#websites tbody').on( 'click', 'tr', function () {
        if ( $(this).hasClass('selected') ) {
            $(this).removeClass('selected');
			$(this).find("input[type=radio]").prop("checked", false);
			$("#b1").addClass("disabled").prop("href",""); 
			$("#b2").addClass("disabled").prop("href","");
			$("#b8").addClass("disabled").prop("href",""); 
			$("#b3").addClass("disabled").prop("href","");
			$("#b4").addClass("disabled").prop("href","");
			$("#b5").addClass("disabled").prop("href","");
			$("#b6").addClass("disabled").prop("href","");
			$("#b7").addClass("disabled").prop("href","");
            $("#b10").addClass("disabled").prop("href","");
        }
        else {
            table.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
			$(this).find("input[type=radio]").prop("checked", true);
			var vle = $(this).find("input[type=radio]").val();
			var arr = vle.split('|||');
            cid = arr[0];
            $("#b10").removeClass("disabled");
			if(arr[1]==1){
				$("#b1").removeClass("disabled").prop("href","action_campaign_info.php?cid="+arr[0]+"");
				$("#b2").removeClass("disabled").prop("href","account_advertiser_edit_campaign.php?id="+arr[0]+"");
				$("#b8").removeClass("disabled").prop("href","account_advertiser_reports.php?cid="+arr[0]+"");
				$("#b3").removeClass("disabled").prop("href","action_campaign_add_funds.php?cid="+arr[0]+"");
				$("#b4").removeClass("disabled").prop("href","action_campaign_retract_funds.php?cid="+arr[0]+"");
				$("#b5").addClass("disabled").prop("href","");
				$("#b6").removeClass("disabled").prop("href","action_pause_campaign_d.php?id="+arr[0]+"");
				$("#b7").removeClass("disabled").prop("href","action_campaign_delete.php?id="+arr[0]+"");
			}
			if(arr[1]==2){
				$("#b1").removeClass("disabled").prop("href","action_campaign_info.php?cid="+arr[0]+"");
				$("#b2").removeClass("disabled").prop("href","account_advertiser_edit_campaign.php?id="+arr[0]+"");
				$("#b8").removeClass("disabled").prop("href","account_advertiser_reports.php?cid="+arr[0]+"");
				$("#b3").removeClass("disabled").prop("href","action_campaign_add_funds.php?cid="+arr[0]+"");
				$("#b4").removeClass("disabled").prop("href","action_campaign_retract_funds.php?cid="+arr[0]+"");
				$("#b5").removeClass("disabled").prop("href","action_activate_campaign_d.php?id="+arr[0]+"");
				$("#b6").addClass("disabled").prop("href","");
				$("#b7").removeClass("disabled").prop("href","action_campaign_delete.php?id="+arr[0]+"");
			}
			if(arr[1]==3){
				$("#b1").removeClass("disabled").prop("href","action_campaign_info.php?cid="+arr[0]+"");
				$("#b2").removeClass("disabled").prop("href","account_advertiser_edit_campaign.php?id="+arr[0]+"");
                $("#b9").removeClass("disabled").prop("href","account_advertiser_edit_campaign_targets.php?id="+arr[0]+"");
				$("#b8").addClass("disabled").prop("href","");
				$("#b3").removeClass("disabled").prop("href","action_campaign_add_funds.php?cid="+arr[0]+"");
				$("#b4").removeClass("disabled").prop("href","action_campaign_retract_funds.php?cid="+arr[0]+"");
				$("#b5").addClass("disabled").prop("href","");
				$("#b6").addClass("disabled").prop("href","");
				$("#b7").removeClass("disabled").prop("href","action_campaign_delete.php?id="+arr[0]+"");
			}
			if(arr[1]==4){
				$("#b1").removeClass("disabled").prop("href","action_campaign_info.php?cid="+arr[0]+"");
				$("#b2").addClass("disabled").prop("href","");
				$("#b8").addClass("disabled").prop("href","");
				$("#b3").removeClass("disabled").prop("href","action_campaign_add_funds.php?cid="+arr[0]+"");
				$("#b4").removeClass("disabled").prop("href","action_campaign_retract_funds.php?cid="+arr[0]+"");
				$("#b5").addClass("disabled").prop("href","");
				$("#b6").addClass("disabled").prop("href","");
				$("#b7").removeClass("disabled").prop("href","action_campaign_delete.php?id="+arr[0]+"");
			}
        }
    } );

      });
      $('body').on('hidden.bs.modal', '.modal', function () {
	    $(this).removeData('bs.modal');
		});

        $("#b10").click(function(e) {
             e.preventDefault();
            $( "#loader" ).html( '<div align=center><img style="margin:50px;" src=images/loading2.gif></div>' );
               
                var actionurl = "_admz/clone_campaign.php";
                 $.ajax({
                        url: actionurl,
                        type: 'post',
                        data: {id:cid},
                        success: function(data) {
                             $( "#loader" ).html( data );
                             window.location.replace(data);
                           
                        },
                        error: function() {
                                   $( "#loader" ).html( '<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching your reports.</div>' );
                                 }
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
