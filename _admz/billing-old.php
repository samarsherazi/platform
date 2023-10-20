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
if($_SERVER['REMOTE_ADDR']!=$q[ip]) { header('location: ../logout.php'); die(); }
if($q[status]=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");
?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Billing - myDSP</title>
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
              Billing
              <small></small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <?
          $stat = $_REQUEST['stat'];
          if($stat!='Deposit' && $stat!='Withdraw' && $stat!='Withdraw wire'){ $stat='Withdraw'; }
          ?>

          
              <!-- Custom Tabs (Pulled to the right) -->
              <div class="nav-tabs-custom">
                <ul class="nav nav-tabs pull-right">
                  <li <? if($stat=='Withdraw'){ ?> class="active" <? } ?>><a href="billing.php?stat=Withdraw">Withdraws</a></li>
                  <li <? if($stat=='Withdraw wire'){ ?> class="active" <? } ?>><a href="billing.php?stat=Withdraw wire">Withdraws wire</a></li>
                  <li <? if($stat=='Deposit'){ ?> class="active" <? } ?>><a href="billing.php?stat=Deposit">Deposits</a></li>
                  <li class="pull-left header"><i class="fa fa-th"></i> <? if($stat=='Deposit'){ echo 'Deposits'; } if($stat=='Withdraw'){ echo 'Withdraws'; } if($stat=='Withdraw wire'){ echo 'Withdraws wire'; } ?> <small style="font-size:10pt;"> &nbsp; &nbsp; Show : <a href="billing.php?stat=<?=$stat;?>&limit=30">30</a>, <a href="billing.php?stat=<?=$stat;?>&limit=100">100</a>, <a href="billing.php?stat=<?=$stat;?>&limit=9999999">All</a></small></li>
                </ul>
                <div class="tab-content">
					
					
					
					<div class="col-md-12 table-responsive">
					<table id="websites" class="table table-bordered table-hover">
					<thead>
						<tr>
						<th>#ID</th>
						<th>Username</th>
						<th>PayPal</th>
						<th>Amount</th>
						<? if($stat=='Deposit'){ ?>
						<th>Tax</th>
						<? } ?>
						<th>Bonus</th>
						<th>Date</th>
						<th>Status</th>
						<? if($stat=='Withdraw' || $stat=='Withdraw wire'){ ?>
						<th></th>
						<th></th>
						<? } ?>
						</tr>
					</thead>
					<tbody>
						<? 
						$limit = $_REQUEST['limit'];
						if($limit==''){ $limit='30'; }

						if($stat=='Deposit'){
						$a = mysql_query("SELECT * FROM `transactions` WHERE `type`='Deposit' ORDER BY `id` DESC LIMIT ".$limit."");
						}
						if($stat=='Withdraw'){
						$a = mysql_query("SELECT * FROM `transactions` WHERE `type`='Withdraw' ORDER BY `id` DESC LIMIT ".$limit."");
						}
						if($stat=='Withdraw wire'){
						$a = mysql_query("SELECT * FROM `transactions_wire` WHERE `type`='Withdraw' ORDER BY `id` DESC LIMIT ".$limit."");
						}
						while($row=mysql_fetch_array($a)){
						
						if($stat=='Withdraw'){
						$action ='';
						if($row[status]=='Pending'){
						$amount = $row[amount] + $row[bonus];
						$action .= '
							<form action="https://www.paypal.com/cgi-bin/webscr" method="post" target=_blank>
							<input type="hidden" name="cmd" value="_xclick">
							<input type="hidden" name="business" value="'.$row[paypal].'">
							<input type="hidden" name="item_name" value="mydsp.yeesshh.com withdraw : '.$row[username].'">
							<input type="hidden" name="amount" value="'.$amount.'">
							<input type="hidden" name="no_shipping" value="1">
							<input type="hidden" name="currency_code" value="USD">
							<input type="hidden" name="tax" value="0">
							<input type=submit name="paypal" class="btn btn-default btn-sm" value="Pay now">
							</form>'; }
							$action .= '
						</td>
						<td width=1% nowrap>
						<a href="billing_paid.php?id='.$row[id].'" class="btn btn-sm btn-default">Paid</a>
						<a href="billing_canceled.php?id='.$row[id].'" class="btn btn-sm btn-default">Canceled</a>
						<a href="billing_denied.php?id='.$row[id].'" class="btn btn-sm btn-default">Denied</a>
						';
						}
						
						if($stat=='Withdraw wire'){
						$action ='';
						if($row[status]=='Pending'){
						$amount = $row[amount] + $row[bonus];
						$action .= ''; }
							$action .= '
						</td>
						<td width=1% nowrap>
						<a href="billing_paid_wire.php?id='.$row[id].'" class="btn btn-sm btn-default">Paid</a>
						<a href="billing_canceled_wire.php?id='.$row[id].'" class="btn btn-sm btn-default">Canceled</a>
						<a href="billing_denied_wire.php?id='.$row[id].'" class="btn btn-sm btn-default">Denied</a>
						';
						}


						echo '
							  <tr>
								<td width=1%>'.$row[id].'</td>
								<td><b>'.$row[username].'</b></td>';
								
								if($stat=='Deposit' || $stat=='Withdraw'){
								echo '<td>'.$row[paypal].'</td>';
								} else {
								echo '<td>'.$row[beneficiary_name].', '.$row[beneficiary_address].', '.$row[beneficiary_country].', '.$row[iban].', '.$row[swift].', '.$row[bank_name].', '.$row[bank_address].', '.$row[bank_country].'</td>';
								}
								
								echo '<td>'.$row[amount].'</td>';
								if($stat=='Deposit'){ echo '
								<td>'.$row[tax].'</td>'; }
								echo '
								<td>+'.$row[bonus].'</td>
								<td>'.date("Y/m/d",$row[date]).'</td>
								<td>'.$row[status].'</td>';
								if($stat=='Withdraw' || $stat=='Withdraw wire'){ echo '
								<td width=1% nowrap>'.$action.'</td>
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
	      "stateSave": true,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aaSorting": [],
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
