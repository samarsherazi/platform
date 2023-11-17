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
if($q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($q[status]=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");
?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Traffic - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<link rel="icon" type="image/png" href="images/favicon.png">
	<link href="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.min.css" rel="stylesheet" />
	<link href="css/select2.css" rel="stylesheet" />
	<link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
	<link href="css/newstyle.css" rel="stylesheet" type="text/css" />
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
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
              Traffic
              <small></small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <?
          $stat = $_REQUEST['stat'];
          if($stat!='IPs' && $stat!='Referrers' && $stat!='Proxy'){ $stat='Referrers'; }
          ?>

          
              <!-- Custom Tabs (Pulled to the right) -->
              <div class="nav-tabs-custom pblshrtabs">
                <ul class="nav nav-tabs pull-right">
                	<li class="pull-left header"><i class="fa fa-th"></i> <? if($stat=='IPs'){ echo 'IPs'; } if($stat=='Referrers'){ echo 'Referrers'; } if($stat=='Proxy'){ echo 'Proxy'; } ?></li>
                  <li <? if($stat=='Referrers'){ ?> class="active" <? } ?>><a href="traffic.php?stat=Referrers">Referrers</a></li>
                  <li <? if($stat=='IPs'){ ?> class="active" <? } ?>><a href="traffic.php?stat=IPs">IPs</a></li>
                  <li <? if($stat=='Proxy'){ ?> class="active" <? } ?>><a href="traffic.php?stat=Proxy">Proxy</a></li>                  
                </ul>
                <div class="tab-content">
					
					
					<div class="col-md-12 table-responsive">
					<table id="websites" class="table table-bordered table-hover">
					<thead>
					<? if($stat=='Proxy'){ ?>
						<tr>
						<th>Subid</th>
						<th>Count</th>
						</tr>
					<? } ?>
					<? if($stat=='IPs'){ ?>
						<tr>
						<th>#ID</th>
						<th>IP</th>
						<th>Views</th>
						<th>Subid</th>
						</tr>
					<? } ?>
					<? if($stat=='Referrers'){ ?>
						<tr>
						<th>#ID</th>
						<th>IP</th>
						<th>Country</th>
						<th>Publisher</th>
						<th>Subid</th>
						<th>Full Referrer</th>
						<th>Domain referrer</th>
						</tr>
					<? } ?>
					</thead>
					<tbody>
						<? 
						if($stat=='IPs'){
						$a = mysql_query("SELECT * FROM `views_today` ORDER BY `times` DESC LIMIT 500");
						}
						if($stat=='Proxy'){
						$a = mysql_query("SELECT sum(`times`) AS `sm`, `sid` FROM `views_proxy` GROUP BY `sid` ORDER BY sum(`times`) DESC LIMIT 100");
						}
						if($stat=='Referrers'){
						$a = mysql_query("SELECT * FROM `views_check` ORDER BY `id` DESC LIMIT 1000");
						}
						while($row=mysql_fetch_array($a)){
						
						if($stat=='IPs'){
						//$dom = mysql_fetch_assoc(mysql_query("SELECT `domain` FROM `websites` WHERE `id`='$row[sid]'"));
						echo '
							  <tr>
								<td width=1%>'.$row[id].'</td>
								<td><b>'.$row[ip].'</b></td>
								<td>'.$row[times].'</td>
								<td>'.$row[sid].'</td>
							  </tr>
							  ';
							  //<td>'.$dom[domain].'('.$row[sid].')</td>
							  }
						if($stat=='Proxy'){
						$dom = mysql_fetch_assoc(mysql_query("SELECT `domain` FROM `websites` WHERE `id`='$row[sid]'"));
						echo '
							  <tr>
								<td>'.$dom[domain].'('.$row[sid].')</td>
								<td>'.$row[sm].'</td>
							  </tr>
							  ';
							  }

						if($stat=='Referrers'){
						echo '
							  <tr>
								<td width=1%>'.$row[id].'</td>
								<td><b>'.$row[ip].'</b></td>
								<td>'.$country[$row[country]].'</td>
								<td><a href="websites.php?search='.$row[publisher].'" target=_blank><i class="fa fa-info-circle"></i></a>'.$row[publisher].'</td>
								<td>'.$row[domain].'</td>
								<td><div style="max-width:200px;overflow:hidden;white-space:nowrap;"><a target=_blank href="'.$row[pref].'">'.$row[pref].'</a></div></td>
								<td><div style="max-width:200px;overflow:hidden;white-space:nowrap;"><a target=_blank href="'.$row[dref].'">'.$row[dref].'</a></div></td>
							  </tr>
							  ';
							  }
						}
						?>
					</tbody>
					</table>
					</div><div class="clearfix"></div>
					
					
                </div><!-- /.tab-content -->
              </div><!-- nav-tabs-custom -->
          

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
        $('#websites').dataTable({
          "bPaginate": true,
          "sPaginationType":"full_numbers",
          "iDisplayLength": 30,
          "bLengthChange": false,
          "bFilter": true,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aaSorting": [],
          "deferRender": true
        });
        $("select").select2();
      $('body').on('hidden.bs.modal', '.modal', function () {
	    $(this).removeData('bs.modal');
		});
	</script>
	
	<script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }
    </script>
    
<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>

  </body>
</html>
