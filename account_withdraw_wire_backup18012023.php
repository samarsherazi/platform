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
    <title>Withdraw - myDSP</title>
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
              Withdraw
              <small>Please complete all the fields</small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <div class="row">


            



			<div class="col-md-8">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Submit a withdraw request</h3>
                </div>
                <form action="account_withdraw_wire.php" method=post>
                <div class="box-body">
                <?
                if(isset($_POST['dosub'])){
$docref = $_SERVER['HTTP_REFERER'];
if(!(preg_match("/popundertotal.com/i",$docref))){ die(); }
                $amount = htmlspecialchars($_REQUEST['amount'],ENT_QUOTES);
                $beneficiary = htmlspecialchars($_REQUEST['beneficiary'],ENT_QUOTES);
                $address = htmlspecialchars($_REQUEST['address'],ENT_QUOTES);
                $country = htmlspecialchars($_REQUEST['country'],ENT_QUOTES);
                $iban = htmlspecialchars($_REQUEST['iban'],ENT_QUOTES);
                $swift = htmlspecialchars($_REQUEST['swift'],ENT_QUOTES);
                $bank_name = htmlspecialchars($_REQUEST['bank_name'],ENT_QUOTES);
                $bank_address = htmlspecialchars($_REQUEST['bank_address'],ENT_QUOTES);
                $bank_country = htmlspecialchars($_REQUEST['bank_country'],ENT_QUOTES);
                
                $bonus = $amount*0.2;
                
                $testdeposit = mysql_fetch_assoc(mysql_query("SELECT * FROM `transactions` WHERE `username`='$user' AND `type`='Deposit'"));
                
                $bonuses = mysql_fetch_assoc(mysql_query("SELECT sum(`bonus`) as `bns` FROM `transactions` WHERE `username`='$user' AND `type`='Deposit'"));
                
                if($bonuses[bns]>'0') { $bonus='0'; }
                if($testdeposit[paypal]!=''){ $bonus='0'; }
                
                if($amount<'500'){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Minimum withdraw amount for wire transfers is $500.00 USD</p>
                </div>';
                } else if($amount>$q[money]){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You can not withdraw more than you have.</p>
                </div>';
                } else if($beneficiary==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You must enter the beneficiary name.</p>
                </div>';
                } else if($address==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You must enter the beneficiary address.</p>
                </div>';
                } else if($country==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You must enter the beneficiary country.</p>
                </div>';
                } else if($iban==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You must enter the IBAN.</p>
                </div>';
                } else if($swift==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You must enter the SWIFT.</p>
                </div>';
                } else if($bank_name==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You must enter the bank name.</p>
                </div>';
                } else if($bank_address==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You must enter the bank address.</p>
                </div>';
                } else if($bank_country==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You must enter the bank country.</p>
                </div>';
                } else {
                $ok='1';
                echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                <p>Your withdraw request has been successfully submitted. The processing time for wire transfer withdraws is 48-72 hours.</p>
                </div>';
				$time = time();
                mysql_query("INSERT INTO `transactions_wire` VALUES('','$user','Withdraw','$amount','$time','Pending','$beneficiary','$address','$country','$iban','$swift','$bank_name','$bank_address','$bank_country')");
                mysql_query("UPDATE `users` SET `money`=`money`-'$amount' WHERE `id`='$q[id]'");
				mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Withdraw request','Your withdraw request has been successfully submitted. The processing time for wire transfer withdraws is 48-72 hours.','info','$time','1')");
				
				if($q[ref]!=''){
				$refearn = $amount*0.10;
				mysql_query("UPDATE `users` SET `money`=`money`+'$refearn' WHERE `username`='$q[ref]'");
				mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$q[ref]','Referral earnings','One of your referrals has submitted a withdraw request. Your have been rewarded with 20% of myDSP`s commission.','success','$time','1')");
				}
                }
                
                }
                ?>
                <? if($ok!='1'){ ?>
                <div class="row form-group">
                <div class="col-md-3"  style="padding-top:10px;padding-bottom:10px;">
                <label>Available funds :</label>
                </div>
                <div class="col-md-3" style="padding-top:10px;padding-bottom:10px;">
                $<?=number_format($q[money],2);?> USD
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3"  style="padding-top:7px;">
                <label>Method :</label>
                </div>
                <div class="col-md-5">
						<div class="btn-group btn-group-justified">
						<div class="btn-group">
						  <button type="button" class="btn btn-default" onclick="window.location='account_withdraw.php'">PayPal</button>
						</div>
						<div class="btn-group">
						  <button type="button" class="btn btn-success active" onclick="window.location='account_withdraw_wire.php'">Wire transfer</button>
						</div>
						</div>

                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3"  style="padding-top:7px;">
                <label>Amount to withdraw :</label>
                </div>
                <div class="col-md-5">
                  <div class="input-group">
                    <span class="input-group-addon">$</span>
                	<input type="text" name="amount" class="form-control" placeholder="Amount" value="<?=$_REQUEST['amount'];?>">
                    <span class="input-group-addon">USD</span>
                  </div>
                </div>
                </div>
                
                <div class="clearfix" style="margin-top:30px;"></div>
                <h4><i class="fa fa-fw fa-pencil-square"></i> Beneficiary information</h4>
                <hr style="margin-top:0px;">
                
                <div class="row form-group">
                <div class="col-md-3"  style="padding-top:7px;">
                <label>Beneficiary name :</label>
                </div>
                <div class="col-md-7">
                <input type="text" name="beneficiary" class="form-control" placeholder="Beneficiary name" value="<?=$_REQUEST['beneficiary'];?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3"  style="padding-top:7px;">
                <label>Beneficiary address :</label>
                </div>
                <div class="col-md-7">
                <input type="text" name="address" class="form-control" placeholder="Beneficiary address" value="<?=$_REQUEST['address'];?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3"  style="padding-top:7px;">
                <label>Beneficiary country :</label>
                </div>
                <div class="col-md-7">
                <input type="text" name="country" class="form-control" placeholder="Beneficiary country" value="<?=$_REQUEST['country'];?>">
                </div>
                </div>
                
                <div class="clearfix" style="margin-top:30px;"></div>
                <h4><i class="fa fa-fw fa-pencil-square"></i> Account data</h4>
                <hr style="margin-top:0px;">
                
                <div class="row form-group">
                <div class="col-md-3"  style="padding-top:7px;">
                <label>IBAN :</label>
                </div>
                <div class="col-md-7">
                <input type="text" name="iban" class="form-control" placeholder="IBAN" value="<?=$_REQUEST['iban'];?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3"  style="padding-top:7px;">
                <label>SWIFT :</label>
                </div>
                <div class="col-md-7">
                <input type="text" name="swift" class="form-control" placeholder="SWIFT" value="<?=$_REQUEST['swift'];?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3"  style="padding-top:7px;">
                <label>Bank name :</label>
                </div>
                <div class="col-md-7">
                <input type="text" name="bank_name" class="form-control" placeholder="Bank name" value="<?=$_REQUEST['bank_name'];?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3"  style="padding-top:7px;">
                <label>Bank address :</label>
                </div>
                <div class="col-md-7">
                <input type="text" name="bank_address" class="form-control" placeholder="Bank address" value="<?=$_REQUEST['bank_address'];?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3"  style="padding-top:7px;">
                <label>Bank country :</label>
                </div>
                <div class="col-md-7">
                <input type="text" name="bank_country" class="form-control" placeholder="Bank country" value="<?=$_REQUEST['bank_country'];?>">
                </div>
                </div>




                <? } ?>
				</div>
				<? if($ok!='1'){ ?>
				<div class="box-footer" align=right>
					<button type="submit" name="dosub" class="btn btn-danger">Submit withdraw request</button>
				</div>
                <? } ?>
				</form>
              </div>
			
			</div>
			
			<div class="col-md-4">
            
            <div class="callout callout-danger">
            <h4><i class="fa fa-warning"></i> Minimum withdraw amount</h4>
            <hr>
            <p>The minimum withdraw amount is $500.00 USD. When entering your withdraw amount please enter decimal numbers only.</p>
            </div>
            <div class="callout callout-danger">
            <h4><i class="fa fa-warning"></i> Address field</h4>
            <hr>
            <p>The address field must contain the street address ( including house number or bulding / appartment ), the city, state, zip and / or region.</p>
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
    </script>

  </body>
</html>
