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
    <title>Campaigns - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<link rel="icon" type="image/png" href="images/favicon.png">
	<link href="librarii/select2.min.css" rel="stylesheet" />
	<link href="css/select2.css" rel="stylesheet" />
	<link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <!--[if lt IE 9]>
        <script src="librarii/html5shiv.min.js"></script>
        <script src="librarii/respond.min.js"></script>
    <![endif]-->
    <style>
    .is-fixed { position:fixed; margin-top:-190px; z-index:1000;background:#fff; }
    .labelcls { font-weight:400; padding:7px; margin:-7px; display:block; }
    .selected { background:#E2ECF3; }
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
              <small></small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <?
          $stat = $_REQUEST['stat'];
          if($stat!='Active' && $stat!='Pending' && $stat!='Denied' && $stat!='Out of funds'){ $stat='Active'; }
          ?>

          
              <!-- Custom Tabs (Pulled to the right) -->
              <div class="nav-tabs-custom">
                <ul class="nav nav-tabs pull-right">
                  <li <? if($stat=='Pending'){ ?> class="active" <? } ?>><a href="campaigns.php?stat=Pending">Pending campaigns</a></li>
                  <li <? if($stat=='Denied'){ ?> class="active" <? } ?>><a href="campaigns.php?stat=Denied">Denied campaigns</a></li>
                  <li <? if($stat=='Active'){ ?> class="active" <? } ?>><a href="campaigns.php?stat=Active">Active campaigns</a></li>
                  <li <? if($stat=='Out of funds'){ ?> class="active" <? } ?>><a href="campaigns.php?stat=Out of funds">Depleted campaigns</a></li>
                  <li><a href="campaigns_bid.php">Modificare bid-uri</a></li>
                  <li class="pull-left header"><i class="fa fa-th"></i> <? if($stat=='Active'){ echo 'Active campaigns'; } if($stat=='Pending'){ echo 'Pending campaigns'; } if($stat=='Denied'){ echo 'Denied campaigns'; } if($stat=='Out of funds'){ echo 'Out of funds campaigns'; } ?></li>
                </ul>
                <div class="tab-content">
					
					
					
					<div class="col-md-12 table-responsive">
					<table id="websites" class="table table-bordered table-hover">
					<thead>
						<tr>
						<th></th>
						<th>#ID</th>
						<th>Title</th>
						<th>User</th>
						<th>URL</th>
						<th>Max.Bid</th>
						<th>Budget</th>
						<th>Imp.</th>
						<th>Spent</th>
						<th>Position</th>
						<th>Status</th>
						</tr>
						<tr>
						<td colspan=20 style="padding:0px;">

						<div style="position:relative;width:100%;height:50px;">
						<div id=sndmenu style="background:#fff;width:100%;padding:10px 0px;">
						<a id="b1" href="" data-toggle="modal" data-target=".bs-modal" class="btn btn-sm btn-default disabled" title="Information"><i class="fa fa-info-circle"></i> Information</a>
						<a id="b2" href="" data-toggle="modal" data-target=".bs-modal"  class="btn btn-sm btn-default disabled"><i class="fa fa-cogs"></i> Edit</a>
						<a id="b3" href="" class="btn btn-sm btn-danger disabled"><i class="fa fa-times"></i> Delete</a>
						<a id="b4" href="" class="btn btn-sm btn-warning pull-right disabled" style="margin-right:8px;"><i class="fa fa-times"></i> Deny</a>
						<a id="b5" href="" class="btn btn-sm btn-success pull-right disabled" style="margin-right:3px;"><i class="fa fa-check"></i> Approve</a>
						
						</div>
						</div>

						</td>
						</tr>
					</thead>
					<tbody>
						<? 
						if($stat=='Active'){
						$a = mysql_query("SELECT * FROM `campaigns` WHERE `status`='Active' OR `status`='Paused' ORDER BY `id` DESC");
						} else {
						$a = mysql_query("SELECT * FROM `campaigns` WHERE `status`='$stat' ORDER BY `id` DESC");
						}
						while($row=mysql_fetch_array($a)){
						
$query = "SELECT * FROM `campaigns` p1 WHERE 
(`status`='Active' OR `status`='Paused') AND 
`budget`>(`cpm`/1000) AND 
(`country` LIKE '%".$row[country]."%' OR `country`='all') AND 
(`category` LIKE '%".$row[category]."%' OR `category`='0') AND 
(`browser` LIKE '%".$row[browser]."%' OR `browser`='0') AND 
(`os` LIKE '%".$row[os]."%' OR `os`='0') AND 
(`origin` LIKE '%".$row[origin]."%' OR `origin`='0') AND 
`cpm`>='".$row[cpm]."' AND `id`!='".$row[id]."' AND `allowed`='' 
";

						$position = mysql_num_rows(mysql_query($query));
						$position=$position+1;
						
						$action = '
						<a href="campaigns_info.php?id='.$row[id].'" data-toggle="modal" data-target=".bs-modal" class="btn btn-sm btn-default">Details</a>
						</td>
						<td width=1% nowrap>
						<a href="campaigns_approve.php?id='.$row[id].'" class="btn btn-sm btn-default">Approve</a>
						<a href="campaigns_deny.php?id='.$row[id].'" class="btn btn-sm btn-default">Deny</a>
						';
						
						echo '
							  <tr>
								<td width=1%><input type="radio" id="dmn" name="dmn" value="'.$row[id].'|||" autocomplete="off"></td>
								<td width=1%>'.$row[id].'</td>
								<td>'.trim_text($row[title],32).'<div style="height:0px;width:0px;overflow:hidden;display:inline-block">'.$row[country].'</div></td>
								<td>'.trim_text($row[username],16).'</td>
								<td><a href="'.$row[url].'" target=_blank>'.trim_text($row[url],16).'</a></td>
								<td>'.$row[cpm].'</td>
								<td>'.$row[budget].'</td>
								<td>'.$row[imp].'</td>
								<td>'.number_format($row[today_spent],2).'</td>
								<td>'.$position.'</td>
								<td>'.$row[status].'</td>
							  </tr>
							  ';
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
	<script src="librarii/select2.min.js"></script>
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
        var table = $('#websites').dataTable({
        <? if($_REQUEST['search']!='') { ?>
          "search": {
		    "search": "<?=$_REQUEST['search'];?>"
		  },
        <? } ?>
          "bPaginate": false,
          "bLengthChange": false,
          "bFilter": true,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aaSorting": [],
          "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ],
          "aoColumns": [ {"bSearchable": false},null,null,null,{"bSearchable": false},{"bSearchable": false},{"bSearchable": false},{"bSearchable": false},{"bSearchable": false},{"bSearchable": false},null ]
        });
        $("select").select2();
      $('body').on('hidden.bs.modal', '.modal', function () {
	    $(this).removeData('bs.modal');
		});
	</script>


    <script>
    $(window).on('scroll', function(){
	
	if($(window).scrollTop() > 190 ) {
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
			$("#b3").addClass("disabled").prop("href","");
			$("#b4").addClass("disabled").prop("href","");
			$("#b5").addClass("disabled").prop("href","");
        }
        else {
            table.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
			$(this).find("input[type=radio]").prop("checked", true);
			var vle = $(this).find("input[type=radio]").val();
			var arr = vle.split('|||');
			$("#b1").removeClass("disabled").prop("href","campaigns_info.php?id="+arr[0]+"");
			$("#b2").removeClass("disabled").prop("href","admin_edit.php?table=campaigns&wfield=id&wvalue="+arr[0]+"");
			$("#b3").removeClass("disabled").prop("href","admin_actions.php?action=DELETE&table=campaigns&wfield=id&wvalue="+arr[0]+"");
			$("#b4").removeClass("disabled").prop("href","campaigns_deny.php?id="+arr[0]+"");
			$("#b5").removeClass("disabled").prop("href","campaigns_approve.php?id="+arr[0]+"");
        }
    } );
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
