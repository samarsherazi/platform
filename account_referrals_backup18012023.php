<?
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
    <title>Referrals - PopUnderTOTAL</title>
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
              Referrals
              <small>Members you invited.</small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <div class="row">


            
			<div class="col-md-12">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Referrer tools</h3>
                </div>
                <div class="box-body">
				<div class="col-md-6">
				Your invitation link :
				<input class="form-control" value="http://mydsp.yeesshh.com/?r=<?=$user;?>">
				</div>
				<div class="col-md-3">
				<br>
				<a href="https://www.facebook.com/sharer/sharer.php?u=http://mydsp.yeesshh.com/?r=<?=$user;?>" onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=300,width=600');return false;" target="_blank" class="btn btn-primary btn-block"><i class="fa fa-facebook fa-fw"></i> Share on Facebook</a>
				</div>
				<div class="col-md-3">
				<br>
				<a href="https://twitter.com/share?url=http://mydsp.yeesshh.com/?r=<?=$user;?>" onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=300,width=600');return false;" target="_blank" class="btn btn-info btn-block"><i class="fa fa-twitter fa-fw"></i> Share on Twitter</a>
				</div>
				
				<div class="col-md-12">
				<br><b>Invite new members to myDSP and earn 10% of our commission.</b><br>Each time they withdraw you will receive your earnings directly into your Available funds. Referral earnings are instantly ready for withdrawal.
				</div>
				
				</div>
              </div>
			
			</div>


			<div class="col-md-12">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Your referrals</h3>
                </div>
                <div class="box-body">
				<div class="table-responsive col-md-12">
				<table id="websites" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th>Username</th>
                        <th>Join date</th>
                        <th>Status</th>
                        <th>Earnings</th>
                      </tr>
                    </thead>
                    <tbody>
				
				
						<?
						$a = mysql_query("SELECT * FROM `users` WHERE `ref`='$user' ORDER BY `id` DESC");
						while($row=mysql_fetch_array($a)){
						
						$earning = mysql_fetch_assoc(mysql_query("SELECT SUM(`amount`) AS `sm` FROM `transactions` WHERE `username`='$row[username]' AND `status`!='Denied' AND `status`!='Canceled' AND `type`='Withdraw'"));
						$earn = $earning[sm]*0.1;
						echo '<tr>
								<td>'.$row[username].'</td>
								<td>'.date("M d, Y - h:i A",$row[reg_date]).'</td>
								<td>'.$row[status].'</td>
								<td>$'.number_format($earn,2).' USD</td>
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
