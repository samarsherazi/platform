<?
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
require_once 'config.php';
require_once 'function.php';

if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: logout.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q[ip]) { header('location: logout.php'); die(); }
if($q[status]=='Banned') { header('location: logout.php'); die(); }

?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>My Profile - PopUnderTOTAL</title>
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
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-97850161-2');
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->    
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
              Profile information
              <small>Information must be real and accurate</small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <div class="row">


            



			<div class="col-md-8">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Update profile info</h3>
                </div>
                <form action="account_just_registered.php" method=post>
                <div class="box-body">
                <?


                // echo"THERE";exit;
                $checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccount($q['id']);
                if(isset($_POST['dosub'])){
                $f_name = htmlspecialchars($_REQUEST['f_name'],ENT_QUOTES);
                $l_name = htmlspecialchars($_REQUEST['l_name'],ENT_QUOTES);
                $address = htmlspecialchars($_REQUEST['address'],ENT_QUOTES);
                $city = htmlspecialchars($_REQUEST['city'],ENT_QUOTES);
                $state = htmlspecialchars($_REQUEST['state'],ENT_QUOTES);
                $zip = htmlspecialchars($_REQUEST['zip'],ENT_QUOTES);
                $country = htmlspecialchars($_REQUEST['country'],ENT_QUOTES);
                $phone = htmlspecialchars($_REQUEST['phone'],ENT_QUOTES);

                     
                if($f_name=='' || $l_name=='' || $address=='' || $city=='' || $state=='' || $zip=='' || $country=='' || $phone=='' ){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>All fields are mandatory.</p>
                </div>';
                } else {
                $ok='1';
                echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                <p>Your profile information has been updated.</p>
                <p><a href="account.php">Continue to your dashboard</a></p>
                </div>';
                // mysql_query("INSERT INTO `users_profile` (`username`) VALUES('$user')");
                mysql_query("UPDATE `users_profile` SET `f_name`='$f_name', `l_name`='$l_name', `address`='$address', `city`='$city', `state`='$state', `zip`='$zip', `country`='$country', `phone`='$phone' WHERE `username`='$user'");
				$time = time();
				mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Profile changes','Your profile information on PopUnder<b>TOTAL</b> has been successfully updated.','info','$time','1')");

                // print_r($q['id']);;exit;
                $checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccount($q['id']);
                }
                
                }
                ?>
                <? if($ok!='1'){ ?>
                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>Full name :</label>
                </div>
                <div class="col-md-3">
                <input type="text" name="f_name" class="form-control" placeholder="First name" value="<?=($_REQUEST['f_name']!=''?$_REQUEST['f_name']:$p[f_name]);?>">
                </div>
                <div class="col-md-3">
                <input type="text" name="l_name" class="form-control" placeholder="Last name" value="<?=($_REQUEST['l_name']!=''?$_REQUEST['l_name']:$p[l_name]);?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>Street address :</label>
                </div>
                <div class="col-md-9">
                <input type="text" name="address" class="form-control" placeholder="Street address" value="<?=($_REQUEST['address']!=''?$_REQUEST['address']:$p[address]);?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>City :</label>
                </div>
                <div class="col-md-3">
                <input type="text" name="city" class="form-control" placeholder="City" value="<?=($_REQUEST['city']!=''?$_REQUEST['city']:$p[city]);?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>State :</label>
                </div>
                <div class="col-md-3">
                <input type="text" name="state" class="form-control" placeholder="State" value="<?=($_REQUEST['state']!=''?$_REQUEST['state']:$p[state]);?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>ZIP / Postal code :</label>
                </div>
                <div class="col-md-2">
                <input type="text" name="zip" class="form-control" placeholder="ZIP" value="<?=($_REQUEST['zip']!=''?$_REQUEST['zip']:$p[zip]);?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>Country :</label>
                </div>
                <div class="col-md-3">
                <input type="text" name="country" class="form-control" placeholder="Country" value="<?=($_REQUEST['country']!=''?$_REQUEST['country']:$p[country]);?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>Phone number :</label>
                </div>
                <div class="col-md-4">
                <input type="text" name="phone" class="form-control" placeholder="Phone" value="<?=($_REQUEST['phone']!=''?$_REQUEST['phone']:$p[phone]);?>">
                </div>
                </div>
                

                <? } ?>
				</div>
				<? if($ok!='1'){ ?>
				<div class="box-footer" align=right>
					<button type="submit" name="dosub" class="btn btn-danger">Save changes</button>
				</div>
                <? } ?>
				</form>
              </div>
			
			</div>
			
			<div class="col-md-4">
            
            <div class="callout callout-danger">
            <h4>One more step</h4>
            <p>Before you can continue to your account dashboard you are required to complete your profile information.</p>
            <p>Please be informed that the information must be real and accurated.</p>
            <p>The information in your profile will be private accordingly to our Privacy Policy.</p>
            <p>Providing erroneous information in your profile will lead to your account suspension.</p>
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
