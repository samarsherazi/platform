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
    <title>Deposit - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<link rel="icon" type="image/png" href="images/favicon.png">
	<link href="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.min.css" rel="stylesheet" />
	<link href="css/select2.css" rel="stylesheet" />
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
              Deposit funds
              <small>Account funding</small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <div class="row">


            


			<div class="col-md-12">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Deposit funds</h3>
                </div>
                <div class="box-body">Not available at the moment, use your yeesshh.com account to top up. Your AM will then credit your myDSP.yeesshh account manually.
<?
/*
$cdate = date("Ymd");
$cuser = $q[username];
$chour = date("Hi");

$var = $chour.$cuser.$cdate;
$var = md5($var);
$var = substr($var,5,5);
$var = md5($var);

$fvar = $cuser.'|'.$chour.'|'.$cdate.'|'.$var;
?>

							<form action="https://www.paypal.com/cgi-bin/webscr" method="post" onsubmit="return validateForm()" target=_blank name=myForm>
							<input type="hidden" name="cmd" value="_xclick">
							<input type="hidden" name="business" value="payment@drsmedia.net">
							<input type="hidden" name="item_name" value="mydsp.yeesshh.com Deposit : <?=$q[username];?>">
							<input type="hidden" name="no_shipping" value="1">
							<input type="hidden" name="notify_url" value="http://mydsp.yeesshh.com/ipn_paypal.php">
							<input type="hidden" name="currency_code" value="USD">
							<input type="hidden" name="custom" value="<?=$fvar;?>">
							<input type="hidden" name="tax" value="0">
							<div class=row>
							<div class="col-sm-3">Funding source : </div>
								<div class="col-sm-4">									
									<img src="https://www.paypalobjects.com/en_US/i/logo/paypal_logo.gif" height=30>
								</div>
							</div>
							<div class=row>
							<div class=col-sm-12>&nbsp;</div>
							</div>

							
							<div class=row>
							<div class="col-sm-3">Amount : </div>
								<div class="col-sm-3">
									<div class="input-group">
									<span class="input-group-addon">$</span>
									<input type="text" class="form-control" name="amount" value="<?=$_REQUEST['amount'];?>">
									<span class="input-group-addon">USD</span>
									</div>
								</div>
							</div>
							<div class=row>
							<div class=col-sm-3>&nbsp;</div>
							<div class=col-sm-8 style="color:#999;"><small><i class="fa fa-info-circle"></i> Minimum amount you can deposit is $100.00 USD</small></div>
							</div>
							<div class=row>
							<div class=col-sm-3>&nbsp;</div>
							<div class=col-sm-8 style="color:#999;"><small><i class="fa fa-info-circle"></i> PayPal fees are paid by you and will be deducted from the amount deposited in your account</small></div>
							</div>
							<div class=row>
							<div class=col-sm-12>&nbsp;</div>
							</div>

							
							<div class=row>
							<div class="col-sm-3"></div>
								<div class="col-sm-4">									
										<button class="btn btn-danger" name="dosub" type=submit>Proceed to payment</button>
								</div>
							</div>
							<div class=row>
							<div class=col-sm-12>&nbsp;</div>
							</div>
							
							</form>
*/
?>
				</div>
              </div>
			
			</div>
<!--			
			<div class="col-md-4">
            
            <div class="callout callout-danger">
            <h4><i class="fa fa-warning"></i> IMPORTANT</h4>
            <hr>
            <p>To prevent money laundering, if you deposited funds from a certain PayPal email address, you may only withdraw funds to that PayPal email.</p>
            <hr>
            <p>Deposits are usually processed within maximum 5 minutes. If it takes longer than that please talk to an agent via Live support.<br>&nbsp;</p>
            </div>
            
            </div>
 -->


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
		function validateForm(){
			var x=document.forms["myForm"]["amount"].value;
			if (x==null || x < 100.00)
			  {
				alert('You can not deposit less than $100.00 USD');
			  return false;
		  }
		}
	</script>
	<script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }
    </script>

  </body>
</html>
