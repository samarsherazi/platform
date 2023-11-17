<?
header("location: transactions.php");
exit;
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: logout.php'); die(); }
if($p[id]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q[ip]) { header('location: logout.php'); die(); }
if($q[status]=='Banned') { header('location: logout.php'); die(); }

?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Transactions - myDSP</title>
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
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  <!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-97850161-1');
</script>    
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
              Transactions
              <small>Your payment activities.</small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <div class="row">


            
			<!-- <div class="col-md-6">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Withdraw your earnings</h3>
                </div>
                <div class="box-body">
          				<div class="col-md-6">
          				<a href="account_withdraw.php" class="btn btn-lg btn-block btn-danger">Withdraw via PayPal</a>
          				</div>
          				<div class="col-md-6">
          				  <a href="account_withdraw_wire.php" class="btn btn-lg btn-block btn-danger">Wire transfer withdraw</a>
          				</div>
        				</div>
              </div>
			</div> 

			<div class="col-md-6">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Deposit funds into your account</h3>
                </div>
                <div class="box-body">
				<div class="col-md-12">
				<a href="account_deposit.php" class="btn btn-lg btn-block btn-danger">Deposit funds via PayPal</a>
				</div>
				</div>
              </div>
			
			</div>
-->

			<div class="col-md-12">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Your previous transactions</h3>
                </div>
                <div class="box-body">
				<div class="table-responsive col-md-12">
				<table id="websites" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th>#ID</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Account</th>
                        <th>Amount</th>
                        <th>Fees</th>
                
                        <th>Status</th>                        
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>		
				
						<?
						$a = mysql_query("SELECT * FROM `transactions` WHERE `username`='$user' ORDER BY `id` DESC");
						while($row=mysql_fetch_array($a)){
						
						if($row[status]=='Pending') { $status='<span class="badge">Pending</span>'; }
						if($row[status]=='Canceled') { $status='<span class="badge">Canceled</span>'; }
						if($row[status]=='Completed') { $status='<span class="badge bg-green">Completed</span>'; }
						if($row[status]=='Denied') { $status='<span class="badge bg-red">Denied</span>'; }
						if($row[type]=='Deposit') { $classtype='text-success'; } else { $classtype='text-danger'; }
						
						
						
						echo '<tr>
								<td width=1%>'.$row[id].'</td>
								<td>'.date("M d, Y - h:i A",$row[date]).'</td>
								<td><b class="'.$classtype.'">'.$row[type].'</b></td>
								<td>'.$row[email].'</td>
								<td>$'.$row[amount].'</td>
                <td>$'.$row[fees].'</td>
								<td>'.$status.'</td>
								<td><a href="action_billing_info.php?id='.$row[id].'" data-toggle="modal" data-target=".bs-modal" class="btn btn-default btn-sm"><i class="fa fa-fw fa-info-circle"></i> Details</a></td>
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
			

			<!-- <div class="col-md-12">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Your previous Wire transfer transactions</h3>
                </div>
                <div class="box-body">
				<div class="table-responsive col-md-12">
				<table id="websites2" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th>#ID</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Information</th>
                        <th>Amount</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
				
				
						<?
						$a = mysql_query("SELECT * FROM `transactions_wire` WHERE `username`='$user' ORDER BY `id` DESC");
						while($row=mysql_fetch_array($a)){
						
						if($row[status]=='Pending') { $status='<span class="badge">Pending</span>'; }
						if($row[status]=='Canceled') { $status='<span class="badge">Canceled</span>'; }
						if($row[status]=='Completed') { $status='<span class="badge bg-green">Completed</span>'; }
						if($row[status]=='Denied') { $status='<span class="badge bg-red">Denied</span>'; }
						
						if($row[type]=='Deposit') { $classtype='text-success'; } else { $classtype='text-danger'; }
						
						
						
						echo '<tr>
								<td width=1%>'.$row[id].'</td>
								<td>'.date("M d, Y - h:i A",$row[date]).'</td>
								<td><b class="'.$classtype.'">'.$row[type].'</b></td>
								<td>'.$row[beneficiary_name].', '.$row[beneficiary_address].', '.$row[beneficiary_country].', '.$row[iban].', '.$row[swift].', '.$row[bank_name].', '.$row[bank_address].', '.$row[bank_country].'</td>
								<td>$'.$row[amount].'</td>
								<td>'.$status.'</td>
							  </tr>';
						}
						?>
				
				
                    </tbody>
				</table>
				<div class="clearfix" style="margin-bottom:20px;"></div>
                </div>
				</div>
              </div>
			
			</div> -->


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
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }
     $(function () {
        $('#websites').dataTable({
          "bPaginate": false,
          "bLengthChange": false,
          "bFilter": true,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aaSorting": [],
          "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 8 ] } ]
        });
      });
     $(function () {
        $('#websites2').dataTable({
          "bPaginate": false,
          "bLengthChange": false,
          "bFilter": true,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aaSorting": [],
          "aoColumnDefs": [ { 'bSortable': false } ]
        });
      });
      $('body').on('hidden.bs.modal', '.modal', function () {
	    $(this).removeData('bs.modal');
		});
    </script>

	<script>
	function funcfreq(){
	    var freq = document.getElementById("frequency").options[document.getElementById("frequency").selectedIndex].value;
	    document.getElementById('getcode').value='<scr'+'ipt type="text/javascript" src="http://mydsp.yeesshh.com/cdn/?'+freq+'"></scr'+'ipt>';
	}
	</script>

<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>


  </body>
</html>
