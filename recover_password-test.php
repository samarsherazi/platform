<? 

require_once 'config.php';
require_once 'function.php';

if(isset($_POST['dosub'])){
	
	
	$docref = $_SERVER['HTTP_REFERER'];
	
	if(!(preg_match("/popeyeads.net/i",$docref) || preg_match("/yeesshh.com/i",$docref))){ 
		die();
	}


	// $email=htmlspecialchars($_REQUEST['email'],ENT_QUOTES);
	$email=$_REQUEST['email'];


	if($email=='') { 
		$error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Email can not be left blank</div>'; 
	}


	if(!email_is_valid($email) && $error!='1') { 
		$error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Invalid email address</div>'; 
	}
	$test = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `email`='$email'"));

	if($test[id]=='' && $error!='1') { 

		$error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> There is no account registered with this email address.</div>'; 
	}

	if($error!='1'){ 

		$updatePasswordToken = bin2hex(openssl_random_pseudo_bytes(64));
		//$testuser = mysql_fetch_assoc(mysql_query("SELECT * FROM `password_change`"));
		$testUpdatePassword = mysql_fetch_assoc(mysql_query("SELECT * FROM `password_change` WHERE `user_id`=$test[id]"));
		if($testUpdatePassword){
			$passwordInsertId = mysql_query("UPDATE `password_change` SET `token`='$updatePasswordToken',`status`= 1 WHERE `user_id`= $test[id]");
							
		}else{

			$passwordInsertId = mysql_query("INSERT INTO `password_change` (`user_id`,`token`,`status`) VALUES($test[id],'$updatePasswordToken',1)");	
			//echo "INSERT INTO `password_change` (`user_id`,`token`,`status`) VALUES( $test[id] ,'$updatePasswordToken',1)";
		}


		

		$mes = '<div class="alert alert-success"><h4><i class="fa fa-check-square-o"></i> Success!</h4> An email containing your username and password has been dispatched.</div>';

		$text = "  Hello <b>".$test[username]."</b>,<br>

		<p>In order to reset your account password, please, click on the link below or copy and paste it into your browser:<br>


		<br><a href='https://platform.yeesshh.com/update_password.php?token=".$updatePasswordToken."'>https://platform.yeesshh.com/update_password.php?token=".$updatePasswordToken."</a><br>

		If you don`t want to reset your password, simply ignore this email.
		";

		// $headers  = 'MIME-Version: 1.0' . "\r\n";
		// $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
		// $headers .= 'From: mydsp.yeesshh.com<noreply@yeesshh.com>' . "\r\n" .
		// 		    'Reply-To: noreply@yeesshh.com' . "\r\n" .
		// 		    'X-Mailer: PHP/' . phpversion();
		// $mail = mail($test[email],'platform.yeesshh.com Username / Password Recovery',$text,$headers);

		/* email send */
		$emailQueueData=array();

		$emailQueueData['eq_username'] = $test['username'];
		$emailQueueData['eq_slug'] = 'recover_password';
		$emailQueueData['eq_subject'] = 'platform.yeesshh.com Username / Password Recovery';
		$emailQueueData['eq_content'] = $text;
		$emailQueueData['eq_to_email'] = $test['email'];
		$emailQueueData['eq_from_email'] = 'noreply@yeesshh.com';
		$emailQueueData['eq_from_name'] = '';
		$emailQueueData['eq_bcc_email'] = '';
		$emailQueueData['eq_reply_to_email'] = 'noreply@yeesshh.com';

		addDataToEailQueue($emailQueueData);


	}
}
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
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&family=Work+Sans:wght@600;700&display=swap" rel="stylesheet">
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
<body itemscope itemtype="https://schema.org/WebPage">

<style>
	 .one-line { border-radius:0px; box-shadow:0px 0px 0px #fff; padding: 6px 12px 6px 12px; height:auto; border: 1px solid #e0e0e0; font-size:14px;box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075); }
	.registerform label {
	    font-weight: 300;
	    display: block;
	    margin: 0;
	    font-size: 14px;
	    color: #000;
	}
	 p { font-size:14px !important;color:#838181; font-weight:400; }
	 h9 { color:#333; font-weight:bold;line-height:20px;margin-bottom:10px; font-size:16px;font-weight: 600; display:block;}
	 
	 .or span { position:absolute; padding:5px 10px;background:#fff; margin-top:-15px; margin-left:-20px;}
	 .btn { border-radius:0px; }
	 body {
        font-family: 'Roboto', sans-serif;
	    font-size: 16px;
	    line-height: 20px;
	    background-image: url(images/bg_register.jpg);
	    background-size: cover;
	    background-position: center center;
	    background-repeat: no-repeat;
	}
	h1, h2, h3, h4, h5, h6 {
	    font-family: 'Work Sans', sans-serif;
	    font-weight: 600;
	    color: #000;
	    letter-spacing: 0;
	}
	h4 {
	    font-size: 24px;
	    line-height: 30px;
	}
	 html { background:transparent !important; }
	 .registermain {
	    padding: 40px 20px;
	    min-height: 100vh;
	    display: flex;
	    align-items: center;
	}
	.formdiv {
	    max-width: 600px;
	    background: #fff;
	    border-radius: 15px;
	    padding: 30px 40px;
	    margin: 0 auto;
	}
	   .logo-div{
	     	display: inline-block;
            margin-bottom: 10px;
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
          color: #FFFFFF;
           border: 1px solid #fff;
	   }
	   .crtbtnwht{
	   	background: #fff;
        border: none;
        color: #555;
        font-size: 14px;
        padding: 5px 10px;
        width: 100%;
        border: none;
        font-family: 'Roboto Condensed', sans-serif;
        border-radius: 3px;
        outline: 0;
	   }
	   .frgtbtn{
	   	 padding: 5px 29px;
	   	 width: auto;
	   	 border-radius: 3px;
	   	 font-size: 14px;
        
	   }
	    .crtbtnwht:active{
	       outline: 0!important;
	    }
	    .crtbtnwht:focus{
	       outline: 0!important;
	    }
	  input:internal-autofill-selected {
	    background-color: rgb(232, 240, 254) !important;
	    background-image: none !important;
	    color: rgb(0, 0, 0) !important;
}
.registerform input[type="text"],
		.registerform input[type="email"],
		.registerform input[type="password"],
		.registerform select {
		    height: 32px;
		    background-color: #f2f2f2;
		    border-radius: 6px;
		    font-style: inherit;
		    width: 100%;
		    border: none;
		    font-weight: 300;
		    font-size: 14px;
		    padding: 0 10px;
		    color: #c2c2c2;
		    box-shadow: none;
		}
		input:focus{
			box-shadow: none;
			outline: none;
		}
		.registerform select {
		    background-image: url(./images/black-half.png);
		    background-repeat: no-repeat;
		    background-position: right 10px center;
		    -webkit-appearance: none;
		    appearance: none;
		}
		.registerform input:focus,
		.registerform select:focus {
		    color: #000;
		}
		.registerform .checkboxstyle {
		  display: block;
		  position: relative;
		  padding-left: 25px;
		  margin-bottom: 12px;
		  cursor: pointer;
		  font-size: 12px;
		  line-height: 18px;
		  -webkit-user-select: none;
		  -moz-user-select: none;
		  -ms-user-select: none;
		  user-select: none;
		  
		}
		.checkboxstyle strong{
			font-weight: 500;
		}
		.checkboxstyle input {
		  position: absolute;
		  opacity: 0;
		  cursor: pointer;
		  height: 0;
		  width: 0;
		}
		.registerform .checkboxstyle label::before,
		.checkbox label::before{
			display: none !important;
		}
		.checkmark {
		    position: absolute;
		    top: 0;
		    left: 0;
		    height: 17px;
		    width: 17px;
		    border: 1px solid #1c86d3;
		    border-radius: 3px;
		}
		.checkboxstyle input:checked ~ .checkmark {
		  background-color: #2196F3;
		}
		.checkmark:after {
		  content: "";
		  position: absolute;
		  display: none;
		}
		.checkboxstyle input:checked ~ .checkmark:after {
		  display: block;
		}
		.checkboxstyle .checkmark:after {
		    left: 5px;
		    top: 2px;
		    width: 5px;
		    height: 10px;
		    border: solid white;
		    border-width: 0 2px 2px 0;
		    -webkit-transform: rotate(45deg);
		    -ms-transform: rotate(45deg);
		    transform: rotate(45deg);
		}
		.checkboxstyle strong a {
		    color: #000;
		}
		.registerform .btn.crtbtn {
		    font-size: 18px;
		    font-weight: 600;
		    font-family: 'Work Sans', sans-serif;
		    padding: 9px 33px;
		    box-shadow: 2px 2px 8px rgba(0,0,0,0.2);
		    background: #ffbe00;
		    color: #fff;
		    display: inline-block;
		    border-radius: 4px;
		    cursor: pointer;
		    border: none;
		    width: auto;
		}
		.registerform .btns ul {
		    display: flex;
		    align-items: center;
		    justify-content: center;
		}
		.registerform .btns ul li:last-child {
		    margin-left: 10px;
		}
		li{
			list-style: none;
		}
		.registerform .row{
			margin: 0 -7px;
		}
		.registerform .row > div {
		    padding: 0 7px;
		}
		.btnscenter{
			text-align: center;
		}
		.registerform .btn.crtbtn:focus {
		    outline: none;
		}
		.alert h4 {
		    margin-top: 0;
		    color: inherit;
		    font-size: 14px;
		    display: inline-block;
		    margin: 0 2px 0 0px;
		    line-height: 20px;
		}
		.alert {
		    padding: 10px;		    
    		font-size: 14px;
		}
		@media(max-width: 575px){
		.formdiv {
		    padding: 30px 20px;
		}
	}
</style>


<div class="registermain">
 	<div class="container">
		<div class="row registerform" >
   			<form role="form" action="recover_password-test.php" method="post" class="formdiv">
				<fieldset>
					<div class="text-center">
						<img src="images/yeesshh-logo.png" alt="logo-image" class="logo-div" />
						<p style="margin-bottom: 20px;">Enter your login or email address and your password will be reset and emailed to you.</p>
			        </div>
					<?=$mes;?>
					<div class="form-group" style="position:relative;">					
                   		<input type="email" name="email" id="email" class="form-control one-line" placeholder="Email address">
				    </div>
			        <div class="form-group btns">
						<ul>
							<li><button type="button" class="btn crtbtnwht btn-block frgtbtn" onclick="window.location='login.php'" style="margin-left: 10px;"><i class="fa fa-arrow-left" style="margin-right: 7px;"></i>Back</button></li>
							<li>
								 <button type="submit" name=dosub class="btn crtbtn ">Send new password</button>
							</li>							
						</ul>
					</div>
			           
			        
			</fieldset>
		</form>
	</div>
</div>
</div>

    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>

    <script src="js/canvasbg.js"></script>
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
    <script type="text/javascript">
        jQuery(document).ready(function() {

            // Init CanvasBG and assign a starting location
            CanvasBG.init({
                Loc: {
                    x: $("#contentcontainer").height() / 2,
                    y: $("#contentcontainer").height() / 2
                }
            });

        });
    </script>
