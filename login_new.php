<? 

if(isset($_POST['dosub'])){

	$docref = $_SERVER['HTTP_REFERER'];
	if(!(preg_match("/popeyeads.net/i",$docref) || preg_match("/yeesshh.com/i",$docref))){ die(); }
	require_once 'config.php';
	require_once 'function.php';
	$country = $_SERVER['GEOIP_COUNTRY_CODE'];
	if($country=='MA'){ die("Access for users from Morocco has been temporarily restricted due to multiple abuses"); }
	if($country=='DZ'){ die("Access for users from Algeria has been temporarily restricted due to multiple abuses"); }
	if($country=='EG'){ die("Access for users from Egypt has been temporarily restricted due to multiple abuses"); }

	$username=htmlspecialchars($_REQUEST['username'],ENT_QUOTES);
	$password=htmlspecialchars($_REQUEST['password'],ENT_QUOTES);
	$remember = isset($_REQUEST['remember_me']) ? $_REQUEST['remember_me'] : "";
	$error = 0;

	if($username=='') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Username can not be left blank</div>'; }
	if(strlen($username)>'32' && $error!='1'){ $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Invalid username</div>'; }
	if($password=='' && $error!='1') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Password can not be left blank</div>'; }
	if(strlen($password)>'32' && $error!='1'){ $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Invalid password.</div>'; }

	$test = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$username' AND `password`='$password'"));

	if($test["id"]=='' && $error!='1') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Invalid username / password combination.</div>'; }
	if($test["status"]=='Banned' && $error!='1') { $error='1'; $mes = '<div class="alert alert-danger"><h4><i class="fa fa-warning"></i> Error!</h4> This account has been terminated for violation of our Terms of Service and Regulation.</div>'; }
	if($test["status"]=='Unverified' && $error!='1') { $error='1'; $mes = '<div class="alert alert-danger"><h4><i class="fa fa-warning"></i> Error!</h4> Looks like you have not confirmed your account yet. Maybe you did not receive the confirmation email? Then click <a href="resend_email.php?username='.urlencode($username).'">here</a> to send it again.</div>'; }

	if($error!='1'){ 
		$user = base64_encode($username);
		if($remember=='1') { $rtime = time()+2592000; } else { $rtime = time()+86400; }
		setcookie("PuTlogged",$user,$rtime,"/",".popeyeads.net");
		setcookie("PuTlogged",$user,$rtime,"/",".yeesshh.com");
		setcookie("PUTemail",$test['email'],time()+2592000,"/",".yeesshh.com");
		setcookie("PUTemail",$test['email'],time()+2592000,"/",".popeyeads.net");
		// setcookie("PuTSkip",$user,$rtime,"/",".popeyeads.net");


		$ip = $_SERVER['REMOTE_ADDR'];
		mysql_query("UPDATE `users` SET `ip`='$ip' WHERE `id`='$test[id]'");

		$data['name'] = $test['username'];
		$data['email'] = $test['email'];
		$data['login'] = $test['username'];
		$data['type'] = "DIRECT";
		$data['status'] = "APPROVED";
		$data['read_only'] = false;
		$data['password'] = $test['password'];
		$data['password_repeat'] = $test['password'];

		// CHECK HERE FOR USER MAPPINGS
		$testMyYeesshh = mysql_fetch_assoc(mysql_query("SELECT * FROM `user_platform_mapping` WHERE `mydsp_user_id`='$test[id]' AND `platform_name` = 'my.yeesshh'"));
		$testEurreekka = mysql_fetch_assoc(mysql_query("SELECT * FROM `user_platform_mapping` WHERE `mydsp_user_id`='$test[id]' AND `platform_name` = 'eureekkaa'"));

		if(!$testMyYeesshh['user_id']){

			$yeesshhToken  =  creatToken();
			$findUserYesshh = httpGet("https://login.yeesshh.com/admin/api/Advertiser?token=$yeesshhToken&filters=search:$test[email]",array());

			if(key((array)$findUserYesshh->response)){
				$yesshhID = key((array)$findUserYesshh->response);
			}

			if(!$yesshhID){
				$userYesshh = httpPost("https://login.yeesshh.com/admin/api/Advertiser?token=$yeesshhToken",$data);
				$yesshhID = $userYesshh->response->created;
			}
		}

		if(!$testEurreekka){

			$eurreekkaaToken  =  creatTokenEurreekka();
			$findUserEurreekkaa = httpGet("https://login.eureekkaa.com/admin/api/Advertiser?token=$eurreekkaaToken&filters=search:$test[email]",array());
			if(key((array)$findUserEurreekkaa->response)){
				$eurreekkaaID = key((array)$findUserEurreekkaa->response);
			}


			if(!$eurreekkaaID){
				$usereurreekkaa = httpPost("https://login.eureekkaa.com/admin/api/Advertiser?token=$eurreekkaaToken",$data);
				$eurreekkaaID = $usereurreekkaa->response->created;
			}

		}



		if($yesshhID)
	 		mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$test[id]','$yesshhID','my.yeesshh')");


		if($eurreekkaaID)
	  		mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$test[id]','$eurreekkaaID','eureekkaa')");

		header('location: account.php');
	}
}



// if((isset($_COOKIE['PuTSkip'])) || $_COOKIE['PuTSkip']!=''){  
// 	//$error = 1;
// }

$page_title = 'Platform Yeessshh';
$page_description = 'Log into your mydsp.yeesshh.com account.';


require_once 'config.php';
if(isset($_REQUEST['r']) && $_REQUEST['r']!=''){ $r=$_REQUEST['r']; $rtime = time()+86400; setcookie("ref",$r,$rtime,"/",".popundertotal.com"); }
//$uri = $_SERVER['REQUEST_URI']; $uri = explode("/",$uri); $uri = $uri[2]=='' ? $uri[1] : $uri[2]; $uri=explode("?",$uri); $uri=$uri[0]; $uri = str_replace(".php","",$uri);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title><? if($page_title=='') { echo 'Premium Pop-Under Ad Network'; } else { echo $page_title; } ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <? if($page_description!=''){ ?>
  <meta itemprop="description" content="<?=$page_description;?>">
  <? } ?>
  <link rel="icon" type="image/png" href="images/favicon.png">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="style.css">
  <link href='https://fonts.googleapis.com/css?family=Open+Sans:400' rel='stylesheet' type='text/css'>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-97850161-2');
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->

<!-- Start of HubSpot Embed Code -->
<script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/4458590.js"></script>
<!-- End of HubSpot Embed Code -->
</head>
<body itemscope itemtype="https://schema.org/WebPage">



<style>
	 .one-line { border-radius:1px; box-shadow:0px 0px 0px #fff; padding: 6px 12px 6px 12px; height:auto; border: 1px solid #e0e0e0; font-size:14px;box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075); }
	 label {
	    margin-top: 5px;
	    color: #646464;
	    font-weight: bold;
	    font-family: 'Roboto Condensed', sans-serif;
	    font-size: 14px;
	   }
	 p { font-size:14px !important;color:#838181; font-weight:400; }
	 h9 { color:#333; font-weight:bold;line-height:20px;margin-bottom:10px; font-size:16px;font-weight: 600; display:block;}
	 .or { /*border-top:1px solid #ddd;*/ margin-top:20px;margin-bottom:0px;}
	 .or span { position:absolute; padding:5px 10px;background:#fff; margin-top:-15px; margin-left:-20px;font-size: 12px;}
	 .btn { border-radius:0px; }
	 body {  font-family: 'Roboto Condensed', sans-serif;font-size: 14px;background-image: url(images/yeessshh_bg.jpg);background-size: cover; }
	 html { background:transparent !important; }
	 .registermain{
	 	padding: 40px 20px;
	 }
	 .or p{
	 	font-size: 12px!important;
	 	margin-bottom: 5px;
	 }
	 .or p a{
	 	text-decoration: underline;
	 }
	 .formdiv{
	 	max-width: 585px;
	 	background-color: rgba(255, 255, 255, 0.6);
	 	padding: 20px;
	 	margin: 0 auto; 
	   }
	   .logo-div{
	     	display: inline-block;
            width: 100%;
            max-width: 580px;
            margin-bottom: 20px;
	   }
	   .crtbtn{
	   	  border-radius: 3px;
	   	  background-color: #4bb9e6;
          border-color: #4bb9e6;
          color: #FFFFFF;
          padding: 7px 12px;
          font-size: 14px;
          width: 100%;
           font-family: 'Roboto Condensed', sans-serif;
           border-radius: 3px;
            border: 1px solid #fff;
	   }
	   .crtbtn:hover{
	   	  background-color: #1fa7df;
          border-color: #1ea1d6;
          color: #FFFFFF;
          border: 1px solid #fff;
	   }
	   .crtbtnwht{
	   	background: #fff;
        border: none;
        color: #555;
        font-size: 12px;
        padding: 5px 10px;
        width: 100%;
        border: 1px solid #e7eaec;
        font-family: 'Roboto Condensed', sans-serif;
        border-radius: 3px;
	   }
	   .crtbtnwht:hover{
           border: 1px solid #d2d2d2;
	   }
	   .crtbtnwht:active{
	       box-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);
	       outline: 0!important;
	    }
	    .crtbtnwht:focus{
	       box-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);
	       outline: 0!important;
	    }
	  input:internal-autofill-selected {
	    background-color: rgb(232, 240, 254) !important;
	    background-image: none !important;
	    color: rgb(0, 0, 0) !important;
		}
		.hmthreebox{
			padding: 10px 0 20px;
		}
		.hmthreebox .row{
			margin-left: -5px;
			margin-right: -5px;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
		}
		.hmthreebox .hmcmnboxcol{
			width: 100%;
			max-width: 260px;
			padding-left: 5px;
			padding-right: 5px;
			padding-bottom: 15px;
		}
		.hmcmnbox{
			width: 100%;
			height: 120px;
			padding: 20px;
			background: #333;
			display: flex;
			justify-content: center;
			align-items: center;
			font-size: 24px;
			line-height: 30px;
			color: #fff;
			font-weight: 700;
			text-align: center;
			cursor: pointer;
			transform: scale(1);
			transition: all ease 0.6s;
		}
		.hmcmnbox span{
			display: contents;
    		font-size: 16px;
		}
		.hmthreebox .hmcmnboxcol:hover .hmcmnbox{
			transform: scale(1.1);
		}
		.hmthreebox a,
		.hmthreebox a:hover{
			color: #fff;
			text-decoration: none;
		}
		.hmcmnbox1{
			background: #4ac4d3;
		}
		.hmcmnbox3{

	      background: #f13148;
	    }
		.hmcmnbox2{

			background: #fbb216;
		}

		.formSection{
			display: none;
		}

</style>

<div class="registermain">	
<div class="container" id="contentcontainer">

		<div class="formdiv">

			<?php 
				session_start();
				if(isset($_SESSION['success'])){
					$error = 1;
					$mes = $_SESSION['success'];
					unset($_SESSION['success']);
				}
			?>
					
			<div class="hmthreebox" style="<?php if($error=='1'){echo 'display:none;'; }else{echo 'display:block;';} ?>">
				<div class="text-center">
					<img src="images/logo_580x100.png" alt="logo-image" class="logo-div" />
					<p>Please Select Option.</p>
				</div>
				<div class="row">
					<div class="col-md-5 hmcmnboxcol">
						<div class="hmcmnbox hmcmnbox1 ">
							POP DESKTOP
							<span>(myDSP)</span>
							
						</div>
					</div>					
					<div class="col-md-5 hmcmnboxcol">
						<a href="yeesshh_auth_handle.php">
							<div class="hmcmnbox hmcmnbox2">
								POP MOBILE
								<span>(myYESSHH)</span>
							</div>
						</a>
					</div>          
					<div class="col-md-5 hmcmnboxcol">
						<a href="eureekkaa_auth_handle.php">
							<div class="hmcmnbox hmcmnbox3">
								PUSH NOTIFICATIONS
								<span>(eureekkaa)</span>
							</div>
						</a>
                 	</div> 					

				</div>
			</div>
			
			<div class="formSection" style="<?php if($error=='1'){echo 'display:block;'; }else{echo 'display:none;';} ?>">
				<div class="text-center">
					<img src="images/logo_580x100.png" alt="logo-image" class="logo-div" />
					<p>Login in to see it in action.</p>
				</div>
				
				<form role="form" action="login.php" method="post">
					<fieldset>				
						<?php 
							if(isset($mes)){
								echo $mes;
							}
						?>
						<div class="form-group" style="position:relative;margin-bottom:20px;">				                   
		                    <input type="text" name="username" id="username" class="form-control one-line username" placeholder="Account login">
						</div>
						<div class="form-group" style="position:relative;margin-bottom:15px;">				                 
		                    <input type="password" name="password" id="password" class="form-control one-line password" placeholder="Account password">
						</div>
						<div class="form-group">
						<span class="button-checkbox">
							<div class="checkbox checkbox-lg">
			                    <input type="checkbox" name="remember_me" id="remember_me" class="styled" value="1">
			                    <label for="remember_me" style="font-size:13px;color:#333;line-height:16px;">
			                    Keep me logged in
			                    </label>
		                    </div>
						</span>
						</div>
					    <div class="clearfix"></div>
					                <button type="submit" name=dosub class="btn crtbtn btn-lg btn-block">Login</button>
					                <div class="or" align=center><p class="text-muted text-center">Do not have an account?</p></div>
					                <button type="button" class="btn crtbtnwht btn-block" onclick="window.location='advertiser_signup.php'">Create an account</button>
					                 <div class="or" align=center><p class="text-muted text-center">Forgot password</p></div>
					                <button type="button" class="btn crtbtnwht btn-block" onclick="window.location='recover_password.php'">Forgot password</button>
					                <div class="or" align=center><p class="text-muted text-center"><a href="https://www.yeesshh.com/legal/">Privacy policy</a></p></div>
					</fieldset>
				</form>
			</div>	
	</div>	
</div>
</div>

<script type="text/javascript" src="pwd.js"></script>
<script>
// new MaskedPassword(document.getElementById("password2"), '\u25CF');
// new MaskedPassword(document.getElementById("password"), '\u25CF');
</script>
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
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
		$('.hmcmnbox1').click(function(){


			$.ajax('/mydsp_auth_handle.php', {
			    type: 'GET',
			    success: function (data, status, xhr) {
			        
			    },
			    error: function (jqXhr, textStatus, errorMessage) {
			        
			    }
			});


			$(".hmthreebox").fadeOut('slow',function(){

				$(".formSection").fadeIn('slow');

			});
			
		});
	</script>

</body>
</html>