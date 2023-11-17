<? 

$utm_source = "direct";
$utm_medium = "none";

if(isset($_SERVER["HTTP_REFERER"])){
	$utm_medium = "	Referral";
	//$utm_source = $_SERVER["HTTP_REFERER"];
	$utm_source = parse_url($_SERVER["HTTP_REFERER"], PHP_URL_HOST);
}

if(isset($_POST['dosub'])){
$docref = $_SERVER['HTTP_REFERER'];
if(!(preg_match("/popeyeads.net/i",$docref) || preg_match("/yeesshh.com/i",$docref))){ die(); }
require_once 'config.php';
require_once 'function.php';
$success = 0;
$country = $_SERVER['GEOIP_COUNTRY_CODE'];
if($country=='MA'){ die("Access for users from Morocco has been temporarily restricted due to multiple abuses"); }
if($country=='DZ'){ die("Access for users from Algeria has been temporarily restricted due to multiple abuses"); }
if($country=='EG'){ die("Access for users from Egypt has been temporarily restricted due to multiple abuses"); }

function safe_string($value){
    $search = array("\\",  "\x00", "\n",  "\r",  "'",  '"', "\x1a");
    $replace = array("\\\\","\\0","\\n", "\\r", "\'", '\"', "\\Z");

    return str_replace($search, $replace, $value);
}


$mes = '';
$username=htmlspecialchars($_REQUEST['reg_username'],ENT_QUOTES);
$email=htmlspecialchars($_REQUEST['reg_email'],ENT_QUOTES);
$password=safe_string($_REQUEST['reg_password']);
$password2=safe_string($_REQUEST['reg_password2']);
$country=htmlspecialchars($_REQUEST['country'],ENT_QUOTES);
$im_type = htmlspecialchars($_REQUEST['im_type'],ENT_QUOTES);
$im_id = htmlspecialchars($_REQUEST['im_id'],ENT_QUOTES);
$ip = $_SERVER['REMOTE_ADDR'];
$ref = $_COOKIE['ref'];


// if($ref=='mostafidoun') { $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> You are not allowed to create an account with myDSP</div>'; }


$uppercase = preg_match('@[A-Z]@', $password);
$lowercase = preg_match('@[a-z]@', $password);
$number    = preg_match('@[0-9]@', $password);
$specialChars = preg_match('@[^\w]@', $password);


if($username=='') { $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Username can not be left blank</div>'; }


if ( preg_match('/\s/',$username) ) { $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Space not allowed</div>'; }
if(strlen($username)>'32' && $error!='1'){ $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Username must be between 5 and 32 characters</div>'; }
if(strlen($username)<'5' && $error!='1'){ $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Username must be between 5 and 32 characters</div>'; }
if($password=='' && $error!='1') { $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Password can not be left blank</div>'; }
if($password2=='' && $error!='1') { $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> You have to retype your password</div>'; }
if($country=='' && $error!='1') { $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> You have to select your country</div>'; }

if(strlen($password)>'32' && $error!='1'){ $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Password must be between 8 and 32 characters</div>'; }
if(strlen($password)<'5' && $error!='1'){ $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Password must be between 8 and 32 characters</div>'; }
if($password!=$password2 && $error!='1'){ $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Password does not match</div>'; }
if(!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < 8 && $error!='1') {
     $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Password should be at least 8 characters in length and should include at least one upper case letter, one number, and one special character.</div>';
}
$testuser = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$username'"));
if($testuser[id]!='' && $error!='1') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> This username is already taken.</div>'; }
if($email=='' && $error!='1') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Email can not be left blank</div>'; }
if((!(email_is_valid($email))) && $error!='1') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Invalid email address</div>'; }
$testemail = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `email`='$email'"));
if($testemail[id]!='' && $error!='1') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> There is an account already registered with this email address.</div>'; }

if($im_type == ''  || $im_id == '' && $error != '1'){
	$error='1'; 
	$mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> You have to select messenger type and enter your nick.</div>';

}
$usernameExp = explode(' ', (preg_replace('/[^A-Za-z0-9 -]+/', ' ', $username)));

$Firstname = strtolower($usernameExp[0]);
$lastname = strtolower($usernameExp[1]);

$passwordCheckForUsername = strtolower(preg_replace('/[^A-Za-z0-9 -]+/', ' ', $password));
if (stripos($passwordCheckForUsername,$Firstname) !== false || stripos($passwordCheckForUsername,$lastname) !== false) {
     $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Password can not contain Username or email.</div>';
}


$testip = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `ip`='$ip'"));
// if($testip[id]!='' && $error!='1' && stripos($email, "@yeesshh") === false) { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Creating multiple accounts is forbidden.</div>'; }

if(preg_match('/107.167.105/i',$ip)) {  $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Creating multiple accounts is forbidden.</div>'; }

	$reg_date = date("Y-m-d"); 
	if($error!='1'){ 
			// $user = base64_encode($username);
			// if($remember=='1') { $rtime = time()+86400; } else { $rtime = time()+86400; }
			// setcookie("PuTlogged",$user,$rtime,"/");
			// $reg_date = time(); 



			// $data['name'] = $username;
			// $data['email'] = $email;
			// $data['login'] = $username;
			// $data['type'] = "REMOTE";
			// $data['read_only'] = false;
			// $data['password'] = $password;
			// $data['password_repeat'] = $password2;


			$AuthToken = bin2hex(openssl_random_pseudo_bytes(64));

			mysql_query("INSERT INTO `users` (`username`,`password`,`email`,`ref`,`ip`,`reg_date`,`status`) VALUES('$username','$password','$email','$ref','$ip','$reg_date','Unverified')");
			$userID = mysql_insert_id();

			mysql_query("INSERT INTO `users_profile` (`username`,`country`,`im_type`,`im_id`) VALUES('$username','$country' ,'$im_type', '$im_id')");



			$text = '
			Hey <b>'.$username.'</b>:<br>
			Thank you for registering with Yeesshh.<br>
			To confirm your signup, please click the link below: URL.<br>
			Link <a href= "https://platform.yeesshh.com/account_confirm.php?token='.$AuthToken.'">Confirm Account</a><br>
			<br>
			<br>
			----------------------<br>
			For security reasons, we advise you to delete this email after successfully confirming your account.
			';
			$headers  = 'MIME-Version: 1.0' . "\r\n";
			$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
			$headers .= 'From: platform.yeesshh.com<noreply@yeesshh.com>' . "\r\n" .
					    'Reply-To: noreply@yeesshh.com' . "\r\n" .
					    'X-Mailer: PHP/' . phpversion();
			mail($email,'Advertiser Registration',$text,$headers);
			mail("swt.test2018@gmail.com",'Advertiser Registration',$text,$headers);

			mysql_query("INSERT INTO `user_verify` (`user_id`,`token`) VALUES('$userID','$AuthToken')");


			mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$username','Registration','You have successfully registered your account with PopUnder<b>TOTAL</b>','success','$reg_date','1')");
			$success = 1;
			   // $mes = '<div class="alert alert-success sucessdiv"><h4><i class="fa fa-success"></i> Success!</h4> Acount registered successfully. Please verify your account from email link.</div>'; 
			// header('location: account_just_registered.php');
	}
}

$page_title = 'Platform Yeesshh Registration';
$page_description = 'Get a mydsp.yeesshh.com account.';

require_once 'config.php';
if($_REQUEST['r']!=''){ $r=$_REQUEST['r']; $rtime = time()+86400; setcookie("ref",$r,$rtime,"/",".popundertotal.com"); }
$uri = $_SERVER['REQUEST_URI']; $uri = explode("/",$uri); $uri = $uri[2]=='' ? $uri[1] : $uri[2]; $uri=explode("?",$uri); $uri=$uri[0]; $uri = str_replace(".php","",$uri);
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
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-1"></script>
<script>
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('js', new Date());
	
	// Global configs
	gtag('config', 'UA-97850161-1', {send_page_view: false, campaign: {
	source: '<?php echo $utm_source;?>', // utm_source
	medium: '<?php echo $utm_medium;?>' // utm medium
	}});	

	// Global configs
	gtag('config', 'UA-97850161-3', {send_page_view: false, campaign: {
	source: '<?php echo $utm_source;?>', // utm_source
	medium: '<?php echo $utm_medium;?>' // utm medium
	}});	

	gtag('event', 'page_view', {
	  page_title: 'Signup Visited',
	  page_location: '/signup/visited',
	  page_path: '/signup/visited',
	  send_to: ['UA-97850161-1','UA-97850161-3']
	});
	
	
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->
</head>
<body itemscope itemtype="https://schema.org/WebPage" style="">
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
	 h9 { color:#646464; font-weight:bold;line-height:20px;margin-bottom:10px; font-size:16px;font-weight: 600; display:block;}
	 .or { /*border-top:1px solid #ddd;*/ margin-top:20px;margin-bottom:0px;}
	 .or span { position:absolute; padding:5px 10px;background:#fff; margin-top:-15px; margin-left:-20px;}
	 .btn { border-radius:0px; }
	 body {  font-family: 'Roboto Condensed', sans-serif;font-size: 14px;background-image: url(images/yeessshh_bg.jpg);background-size: cover; }
	 html { background:transparent !important; }
     .or p{
	 	font-size: 12px!important;
	 	margin-bottom: 5px;
	 }
	 .registermain{
	 	padding: 40px 20px;
	 }
	 .error{
	 	color:red;
	 	margin-top: 10px;
	 }
	 .errorBorder{
	 	border: solid 2px #FF0000;  
	 }
	 .formdiv{
	 	max-width: 585px;
	 	background-color: rgba(255, 255, 255, 0.7);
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
           border: 1px solid #fff;
	   }
	   .crtbtn:hover{
	   	  border-radius: 3px;
	   	  background-color: #1fa7df;
          border-color: #1ea1d6;
          color: #FFFFFF;
          padding: 7px 12px;
          font-size: 14px;
          width: 100%;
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
form.formdiv {
    /*display: none;*/
}
.sucouter {
    height: 88vh;
    position: relative;
}
.sucessdiv {
    background-color: #fff;
    width: 41%;
    margin: auto;
    padding: 20px;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%,-50%);
}
.sucessdiv h3 {
    font-size: 24px;
    font-weight: 600;
}
.sucessdiv a i {
    padding-right: 8px;
    display: inline-block;
}
.sucessdiv a {
    border: 1px solid #c1c1c1 !important;
    color: #333;
    float: left;
    padding: 6px 45px;
    text-align: left !important;
}
.suceesinr p {
       font-size: 15px !important;
    color: #000 !important;
    font-weight: 500 !important;
        padding: 10px 0px;

}
</style>
 <div class="sucouter" style="<?php if($success == 0){ echo 'display: none;'; }?>">
 <div class="sucessdiv clearfix">
 	<div class="suceesinr text-center">
   <h3>Hooray,</h3>
   <p> you are nearly in! Check your inbox and validate your email</p>
   <?php if($success == 1){ 
			//Call events
			echo "<script>
					gtag('event', 'page_view', {
					  page_title: 'Signup Submitted',
					  page_location: '/signup/submitted',
					  page_path: '/signup/submitted',
					  send_to: ['UA-97850161-1','UA-97850161-3']
					});		
				/*					
				gtag('event', 'Signup Started', {'send_to': ['UA-97850161-5','UA-97850161-1','UA-97850161-3'],'event_category' : 'User Acquisition','event_label' : 'Single Signup'});				
				ga('send', 'event', 'User Acquisition', 'Signup Started', 'Single Signup');
				ga('myYeesshh.send', 'event', 'User Acquisition', 'Signup Started', 'Single Signup');
				ga('pushEureekkaa.send', 'event', 'User Acquisition', 'Signup Started', 'Single Signup');
				*/
				</script>"; 
		}?>

</div>
   <!-- <a href="register.php"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a> -->
 </div>
</div>


<div class="registermain" style="<?php if($success == 1){ echo 'display: none;'; }?>">	

<div class="container" id="contentcontainer">

<div class="row" >
 
		<form role="form" action="advertiser_signup.php" method="post" class="formdiv" id="form1">
			<fieldset>
				<div class="text-center">
					<img src="images/logo_580x100.png" alt="logo-image" class="logo-div" />
					<h9>Register</h9>
					<p>Create advertiser account to see it in action.</p>
			    </div>
				<?=$mes;?>
				<div class="form-group" style="position:relative;">
				<label>Username</label>
                    <input type="text" name="reg_username" id="reg_username" class="form-control one-line" placeholder="Enter an username" autocomplete="nope" value="<?=$_POST['reg_username'];?>">
				</div>
				<div class="form-group" style="position:relative;">
				<label>Email address</label>
                    <input type="text" name="reg_email" id="reg_email" class="form-control one-line" placeholder="Type your email" autocomplete=off value="<?=$_POST['reg_email'];?>">
				</div>
				<div class="form-group" style="position:relative;">
				<label>Country</label>           
                    <select name="country" id="country" class="form-control">
				          <option value="" disabled="" selected="" hidden="">
				            Country*
				          </option>
				        
				          <option value="af">Afghanistan</option>
				        
				          <option value="ax">Aland Islands</option>
				        
				          <option value="al">Albania</option>
				        
				          <option value="dz">Algeria</option>
				        
				          <option value="as">American Samoa</option>
				        
				          <option value="ad">Andorra</option>
				        
				          <option value="ao">Angola</option>
				        
				          <option value="ai">Anguilla</option>
				        
				          <option value="ag">Antigua and Barbuda</option>
				        
				          <option value="ar">Argentina</option>
				        
				          <option value="am">Armenia</option>
				        
				          <option value="aw">Aruba</option>
				        
				          <option value="au">Australia</option>
				        
				          <option value="at">Austria</option>
				        
				          <option value="az">Azerbaijan</option>
				        
				          <option value="bs">Bahamas</option>
				        
				          <option value="bh">Bahrain</option>
				        
				          <option value="bd">Bangladesh</option>
				        
				          <option value="bb">Barbados</option>
				        
				          <option value="by">Belarus</option>
				        
				          <option value="be">Belgium</option>
				        
				          <option value="bz">Belize</option>
				        
				          <option value="bj">Benin</option>
				        
				          <option value="bm">Bermuda</option>
				        
				          <option value="bt">Bhutan</option>
				        
				          <option value="bo">Bolivia</option>
				        
				          <option value="ba">Bosnia and Herzegovina</option>
				        
				          <option value="bw">Botswana</option>
				        
				          <option value="bv">Bouvet Island</option>
				        
				          <option value="br">Brazil</option>
				        
				          <option value="io">British Indian Ocean Territory</option>
				        
				          <option value="bn">Brunei Darussalam</option>
				        
				          <option value="bg">Bulgaria</option>
				        
				          <option value="bf">Burkina Faso</option>
				        
				          <option value="bi">Burundi</option>
				        
				          <option value="kh">Cambodia</option>
				        
				          <option value="cm">Cameroon</option>
				        
				          <option value="ca">Canada</option>
				        
				          <option value="cv">Cape Verde</option>
				        
				          <option value="ky">Cayman Islands</option>
				        
				          <option value="cf">Central African Republic</option>
				        
				          <option value="td">Chad</option>
				        
				          <option value="cl">Chile</option>
				        
				          <option value="cn">China</option>
				        
				          <option value="cx">Christmas Island</option>
				        
				          <option value="cc">Cocos (Keeling) Islands</option>
				        
				          <option value="co">Colombia</option>
				        
				          <option value="km">Comoros</option>
				        
				          <option value="ck">Cook Islands</option>
				        
				          <option value="cr">Costa Rica</option>
				        
				          <option value="ci">Cote D'Ivoire</option>
				        
				          <option value="hr">Croatia</option>
				        
				          <option value="cw">Curacao</option>
				        
				          <option value="cy">Cyprus</option>
				        
				          <option value="cz">Czech Republic</option>
				        
				          <option value="dk">Denmark</option>
				        
				          <option value="dj">Djibouti</option>
				        
				          <option value="dm">Dominica</option>
				        
				          <option value="do">Dominican Republic</option>
				        
				          <option value="tp">East Timor</option>
				        
				          <option value="ec">Ecuador</option>
				        
				          <option value="eg">Egypt</option>
				        
				          <option value="sv">El Salvador</option>
				        
				          <option value="gq">Equatorial Guinea</option>
				        
				          <option value="er">Eritrea</option>
				        
				          <option value="ee">Estonia</option>
				        
				          <option value="et">Ethiopia</option>
				        
				          <option value="fk">Falkland Islands (Malvinas)</option>
				        
				          <option value="fo">Faroe Islands</option>
				        
				          <option value="fj">Fiji</option>
				        
				          <option value="fi">Finland</option>
				        
				          <option value="fr">France</option>
				        
				          <option value="fx">France, Metropolitan</option>
				        
				          <option value="gf">French Guiana</option>
				        
				          <option value="pf">French Polynesia</option>
				        
				          <option value="tf">French Southern Territories</option>
				        
				          <option value="ga">Gabon</option>
				        
				          <option value="gm">Gambia</option>
				        
				          <option value="ge">Georgia</option>
				        
				          <option value="de">Germany</option>
				        
				          <option value="gh">Ghana</option>
				        
				          <option value="gi">Gibraltar</option>
				        
				          <option value="gr">Greece</option>
				        
				          <option value="gl">Greenland</option>
				        
				          <option value="gd">Grenada</option>
				        
				          <option value="gp">Guadeloupe</option>
				        
				          <option value="gu">Guam</option>
				        
				          <option value="gt">Guatemala</option>
				        
				          <option value="gg">Guernsey</option>
				        
				          <option value="gn">Guinea</option>
				        
				          <option value="gw">Guinea-Bissau</option>
				        
				          <option value="gy">Guyana</option>
				        
				          <option value="ht">Haiti</option>
				        
				          <option value="hm">Heard Island and McDonald Islands</option>
				        
				          <option value="va">Holy See (Vatican City State)</option>
				        
				          <option value="hn">Honduras</option>
				        
				          <option value="hk">Hong Kong</option>
				        
				          <option value="hu">Hungary</option>
				        
				          <option value="is">Iceland</option>
				        
				          <option value="in">India</option>
				        
				          <option value="id">Indonesia</option>
				        
				          <option value="iq">Iraq</option>
				        
				          <option value="ie">Ireland</option>
				        
				          <option value="im">Isle of Man</option>
				        
				          <option value="il">Israel</option>
				        
				          <option value="it">Italy</option>
				        
				          <option value="jm">Jamaica</option>
				        
				          <option value="jp">Japan</option>
				        
				          <option value="je">Jersey</option>
				        
				          <option value="jo">Jordan</option>
				        
				          <option value="kz">Kazakstan</option>
				        
				          <option value="ke">Kenya</option>
				        
				          <option value="ki">Kiribati</option>
				        
				          <option value="kr">Korea, Republic of</option>
				        
				          <option value="xk">Kosovo</option>
				        
				          <option value="kw">Kuwait</option>
				        
				          <option value="kg">Kyrgyzstan</option>
				        
				          <option value="la">Lao People's Democratic Republic</option>
				        
				          <option value="lo">Laos</option>
				        
				          <option value="lv">Latvia</option>
				        
				          <option value="lb">Lebanon</option>
				        
				          <option value="ls">Lesotho</option>
				        
				          <option value="ly">Libya</option>
				        
				          <option value="li">Liechtenstein</option>
				        
				          <option value="lt">Lithuania</option>
				        
				          <option value="lu">Luxembourg</option>
				        
				          <option value="mo">Macau</option>
				        
				          <option value="mk">Macedonia</option>
				        
				          <option value="mg">Madagascar</option>
				        
				          <option value="mw">Malawi</option>
				        
				          <option value="my">Malaysia</option>
				        
				          <option value="mv">Maldives</option>
				        
				          <option value="ml">Mali</option>
				        
				          <option value="mt">Malta</option>
				        
				          <option value="mh">Marshall Islands</option>
				        
				          <option value="mq">Martinique</option>
				        
				          <option value="mr">Mauritania</option>
				        
				          <option value="mu">Mauritius</option>
				        
				          <option value="yt">Mayotte</option>
				        
				          <option value="mx">Mexico</option>
				        
				          <option value="fm">Micronesia, Federated States of</option>
				        
				          <option value="md">Moldova, Republic of</option>
				        
				          <option value="mc">Monaco</option>
				        
				          <option value="mn">Mongolia</option>
				        
				          <option value="me">Montenegro</option>
				        
				          <option value="ms">Montserrat</option>
				        
				          <option value="ma">Morocco</option>
				        
				          <option value="mz">Mozambique</option>
				        
				          <option value="mm">Myanmar (Burma)</option>
				        
				          <option value="na">Namibia</option>
				        
				          <option value="nr">Nauru</option>
				        
				          <option value="np">Nepal</option>
				        
				          <option value="nl">Netherlands</option>
				        
				          <option value="an">Netherlands Antilles</option>
				        
				          <option value="nc">New Caledonia</option>
				        
				          <option value="nz">New Zealand</option>
				        
				          <option value="ni">Nicaragua</option>
				        
				          <option value="ne">Niger</option>
				        
				          <option value="ng">Nigeria</option>
				        
				          <option value="nu">Niue</option>
				        
				          <option value="nf">Norfolk Island</option>
				        
				          <option value="mp">Northern Mariana Islands</option>
				        
				          <option value="no">Norway</option>
				        
				          <option value="om">Oman</option>
				        
				          <option value="ap">Other Asia/Pacific</option>
				        
				          <option value="eu">Other Europe</option>
				        
				          <option value="pk">Pakistan</option>
				        
				          <option value="pw">Palau</option>
				        
				          <option value="ps">Palestinian Territory</option>
				        
				          <option value="pa">Panama</option>
				        
				          <option value="pg">Papua New Guinea</option>
				        
				          <option value="py">Paraguay</option>
				        
				          <option value="pe">Peru</option>
				        
				          <option value="ph">Philippines</option>
				        
				          <option value="pn">Pitcairn Islands</option>
				        
				          <option value="pl">Poland</option>
				        
				          <option value="pt">Portugal</option>
				        
				          <option value="pr">Puerto Rico</option>
				        
				          <option value="qa">Qatar</option>
				        
				          <option value="re">Reunion</option>
				        
				          <option value="ro">Romania</option>
				        
				          <option value="ru">Russian Federation</option>
				        
				          <option value="rw">Rwanda</option>
				        
				          <option value="sh">Saint Helena</option>
				        
				          <option value="kn">Saint Kitts and Nevis</option>
				        
				          <option value="lc">Saint Lucia</option>
				        
				          <option value="pm">Saint Pierre and Miquelon</option>
				        
				          <option value="vc">Saint Vincent and the Grenadines</option>
				        
				          <option value="ws">Samoa</option>
				        
				          <option value="sm">San Marino</option>
				        
				          <option value="st">Sao Tome and Principe</option>
				        
				          <option value="sa">Saudi Arabia</option>
				        
				          <option value="sn">Senegal</option>
				        
				          <option value="rs">Serbia</option>
				        
				          <option value="sc">Seychelles</option>
				        
				          <option value="sl">Sierra Leone</option>
				        
				          <option value="sg">Singapore</option>
				        
				          <option value="sk">Slovakia</option>
				        
				          <option value="si">Slovenia</option>
				        
				          <option value="sb">Solomon Islands</option>
				        
				          <option value="so">Somalia</option>
				        
				          <option value="za">South Africa</option>
				        
				          <option value="gs">South Georgia and the South Sandwich Islands</option>
				        
				          <option value="es">Spain</option>
				        
				          <option value="lk">Sri Lanka</option>
				        
				          <option value="sr">Suriname</option>
				        
				          <option value="sj">Svalbard and Jan Mayen</option>
				        
				          <option value="sz">Swaziland</option>
				        
				          <option value="se">Sweden</option>
				        
				          <option value="ch">Switzerland</option>
				        
				          <option value="tw">Taiwan</option>
				        
				          <option value="tj">Tajikistan</option>
				        
				          <option value="tz">Tanzania, United Republic of</option>
				        
				          <option value="th">Thailand</option>
				        
				          <option value="tl">Timor-Leste</option>
				        
				          <option value="tg">Togo</option>
				        
				          <option value="tk">Tokelau</option>
				        
				          <option value="to">Tonga</option>
				        
				          <option value="tt">Trinidad and Tobago</option>
				        
				          <option value="tn">Tunisia</option>
				        
				          <option value="tr">Turkey</option>
				        
				          <option value="tm">Turkmenistan</option>
				        
				          <option value="tc">Turks and Caicos Islands</option>
				        
				          <option value="tv">Tuvalu</option>
				        
				          <option value="ug">Uganda</option>
				        
				          <option value="ua">Ukraine</option>
				        
				          <option value="ae">United Arab Emirates</option>
				        
				          <option value="gb">United Kingdom</option>
				        
				          <option value="us">United States</option>
				        
				          <option value="uy">Uruguay</option>
				        
				          <option value="uz">Uzbekistan</option>
				        
				          <option value="vu">Vanuatu</option>
				        
				          <option value="ve">Venezuela</option>
				        
				          <option value="vn">Vietnam</option>
				        
				          <option value="vg">Virgin Islands, British</option>
				        
				          <option value="vi">Virgin Islands, U.S.</option>
				        
				          <option value="wf">Wallis and Futuna</option>
				        
				          <option value="eh">Western Sahara</option>
				        
				          <option value="ye">Yemen</option>
				        
				          <option value="zm">Zambia</option>
				        
				        </select>
				</div>
				<div class="form-group" style="position:relative;">
				<label>Password</label>
                   <input type="password" name="reg_password" id="password" class="form-control one-line" placeholder="Enter a password" autocomplete="new-password">
                   <p class="noticePass">Password should be at least 8 characters in length and should include at least one upper case letter, one number, and one special character.</p>
				</div>
				<div class="form-group" style="position:relative;">
				<label>Retype Password</label>           
                    <input type="password" name="reg_password2" id="password2" class="form-control one-line" placeholder="Retype the password" autocomplete="new-password">
				</div>
				<div class="form-group" style="position:relative;">
					<div class="row">
						<div class="col-md-3">
							<label>Messenger</label>
		                	<select name="im_type" id="messenger" class="form-control">
		                		<option <? if($_REQUEST['im_type']=='Telegram'){ echo 'selected'; } ?>value="Telegram">Telegram</option>
		                		<option  <? if($_REQUEST['im_type']=='Wechat'){ echo 'selected'; } ?> value="Wechat">Wechat</option>
		                		<option <? if($_REQUEST['im_type']=='Facebook'){ echo 'selected'; } ?> value="Facebook">Facebook</option>
		                		<option <? if($_REQUEST['im_type']=='Whatspp'){ echo 'selected'; } ?> value="WhatsApp">WhatsApp</option>
		                		<option <? if($_REQUEST['im_type']=='Skype'){ echo 'selected'; } ?> value="Skype">Skype</option>
		                		<option <? if($_REQUEST['im_type']=='Yahoo'){ echo 'selected'; } ?> value="Yahoo">Yahoo</option>
		                		<option <? if($_REQUEST['im_type']=='Icq'){ echo 'selected'; } ?> value="Icq`">ICQ</option>
		                		<option <? if($_REQUEST['im_type']=='Qq'){ echo 'selected'; } ?> value="Qq">QQ</option>
		                		<option <? if($_REQUEST['im_type']=='Other'){ echo 'selected'; } ?> value="Other">Other</option>
		                	</select>	   
		                </div>
		                <div class="col-md-9">
		                	<label for="" id="nickLabel">Nickname in messenger</label>
		                	<input type="text" name="im_id" id="messengerNickname" placeholder="nickname*" class="form-control">
		                </div>	
	                </div>	
                </div>

				
				<div class="form-group">
				<span style="display:block;">
                   By registering an advertiser account with Yeesshh, you agree with our <a href="https://www.yeesshh.com/yeesshh-user-agreement/">Terms of service</a> and <a href="https://www.yeesshh.com/legal/">Privacy Policy</a>
				</span>
				</div>
			                
			                <button type="button" class="btn crtbtn btn-lg regi">Register</button>
			                <div class="or" align=center><p class="text-muted text-center">Already have an account?</p></div>
			                <button type="button" class="btn crtbtnwht" onclick="window.location='login.php'">Login</button>
			                
			</fieldset>
			
<div class="modal fade bs-example-modal-lg" id = "mdoallg" idtabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

	  <div class="modal-header">
        <h4 class="modal-title" id="myModalLabel">User agreement</h4>
      </div>
      <div id="modalbody" class="modal-body" style="max-height:70%;overflow-x:hidden;">



                   
             <div>
                   
                <div>
                   
                <div><b>my.yeesshh, push.eureekkaa and mydsp.yeesshh User agreement</b></div><div style="color: rgb(255, 255, 255);"><b style="color: rgb(255, 255, 255);" class="">.</b></div><div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">This user agreement is effective to all users from June 19, 2017</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">Welcome to Yeesshh!</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">This user agreement is a contract between you and Yeesshh LTD ("Yeesshh") and governs your use of your Yeesshh account and the Yeesshh services. It applies to any Yeesshh account opened around the world.</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">By opening and using a Yeesshh<span style="" class=""> account, you (the “Advertiser”) desire to receive from Yeesshh (the “Publisher”) different advertising services to promote your product, all subjected to this user agreement. You also agree to comply wit</span>h the following additional policies and each of the other agreements on the&nbsp;Legal Agreements&nbsp;page <span style="color: rgb(28, 50, 255);" class="">http://www.yeesshh.com/legal</span>&nbsp;&nbsp;that apply to you (Privacy Policy, Cookies, Terms and conditions, Authorized Advertising material).</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">We may amend this user agreement or legal Agreements at any time by posting a revised version on our website. The revised version will be effective at the time we post it.</span></div><div style="font-size: 14px; color: rgb(255, 255, 255);"><span style="font-size: 14px; line-height: 1em; color: rgb(255, 255, 255);" class=""><b style="color: rgb(255, 255, 255);">.</b></span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class=""><b>Service provided :&nbsp;</b></span><span style="letter-spacing: 0px;">Your account allows you to acquire traffic as per conditions entered by you on the self serve platform. As you acquire traffic, your account balance is adjusted. When your balance reaches its minimum level, you cannot acquire traffic unless you top up your account again.</span></div><div style="font-size: 14px; color: rgb(255, 255, 255);"><span style="font-size: 14px; line-height: 1em; color: rgb(255, 255, 255);" class=""><b style="color: rgb(255, 255, 255);">.
</b></span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class=""><b>Support :&nbsp;</b></span><span style="letter-spacing: 0px;">The platform is in self serve mode and is self explanatory. A support team or ticketing system will answer any question you have. You can have a dedicated account manager under <u style="color: rgb(28, 50, 255);"><span style="color: rgb(28, 50, 255);" class=""><span style="color: rgb(28, 50, 255);"><u style="color: rgb(28, 50, 255);"><a href="https://knowledge.yeesshh.com/work-by-myself" target="_blank" style="color: rgb(28, 50, 255);" class="">certain conditions</a></u></span></span></u><u><span style="" class="">.</span></u></span></div><div style="color: rgb(255, 255, 255);"><span style="font-size: 14px; line-height: 1em; color: rgb(255, 255, 255);" class=""><b style="color: rgb(255, 255, 255);">.
</b></span></div><div style=""><span style="font-size: 14px; line-height: 1em;" class=""><b>Payment terms and valid stats : </b>The platform operates under prepayment system.&nbsp;</span><span style="font-size: 14px; letter-spacing: 0px;">The amount to be credited on your account (and available to acquire traffic) is the gross&nbsp; amount received by Yeesshh </span><span style="font-size: 14px;">diminished</span><span style="font-size: 14px; letter-spacing: 0px;">&nbsp;by financial fees <u style="color: rgb(28, 50, 255);"><a href="https://knowledge.yeesshh.com/fees" target="_blank" style="color: rgb(28, 50, 255);"><span style="color: rgb(28, 50, 255);" class="">as disclosed here</span></a></u>. You can pay via any payment processing system offered by Yeesshh. Once received your payment, an invoice is sent to you with description of services and eventual financial fees.</span></div><div style="font-size: 14px; color: rgb(28, 50, 255);" class=""><span style="text-decoration-line: underline; color: rgb(28, 50, 255); font-size: 14px; line-height: 1em;" class=""><span style="color: rgb(28, 50, 255);" class=""><a href="https://knowledge.yeesshh.com/stats-time-zone" target="_blank" style="text-decoration-line: underline; color: rgb(28, 50, 255);">Stats to use</a>&nbsp;</span></span><span style="letter-spacing: 0px; color: rgb(61, 61, 61);">&nbsp;as a reference for invoice are Publisher stats. They are based on PST and are in USD. They can be consulted at any time via the URL and access code provided.</span></div><div style="font-size: 14px; color: rgb(255, 255, 255);"><span style="font-size: 14px; line-height: 1em; color: rgb(255, 255, 255);" class=""><b style="color: rgb(255, 255, 255);">.
</b></span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class=""><b>Refund :&nbsp;</b></span><span style="letter-spacing: 0px;">The traffic you acquire is at fixed price and is not refundable. You accept to buy traffic at “CPM” or “CPV” (cost per thousand or Cost per view) or "CPC" regardless of its performance. As such, not getting the results expected via Yeesshh traffic do not entitle you to claim refund.</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">Yeesshh is not liable for providing Installs, calls, registrations, subscriptions and further kinds of leads and conversions.</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">If you, advertiser, are not satisfied with the traffic provided by Yeesshh, Yeesshh will refund you the money remaining on your balance under conditions detailed in our refund policy : <u style="color: rgb(28, 50, 255);"><span style="color: rgb(28, 50, 255);" class=""><u><u><a href="https://knowledge.yeesshh.com/refund" target="_blank">https://knowledge.yeesshh.com/refund</a></u></u></span></u>. Please note minimum balance and processing fees may apply when you ask for a refund.</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">In case you had an account banned at Yeesshh and use the same PayPal account to add funds to a new account, this account will be closed too and you will not be entitled to a refund.</span></div><div style="font-size: 14px; color: rgb(255, 255, 255);"><br></div><div style=""><span style="font-size: 14px;"><b>Authorized</b></span><b style="color: rgb(61, 61, 61); font-size: 14px; letter-spacing: 0px;">&nbsp;Advertising Material</b></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">1. Prohibited activities</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">You may not use the Yeesshh service for activities that:</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">1.1 violate any law, statute, ordinance or regulation.</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">1.2 relate to transactions involving (a) narcotics, steroids, certain controlled substances or other products that present a risk to consumer safety, (b) drug paraphernalia, (c) cigarettes, (d) items that encourage, promote, facilitate or instruct others to engage in illegal activity, (e) stolen goods including digital and virtual goods, (f) the promotion of hate, violence, racial intolerance or the financial exploitation of a crime, (g) items that are considered obscene, (h) items that infringe or violate any copyright, trademark, right of publicity or privacy or any other proprietary right under the laws of any jurisdiction, (i) certain sexually oriented materials or services, (j) ammunition, firearms, or certain firearm parts or accessories, or (k) certain weapons or knives regulated under applicable law.</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">1.3 relate to transactions that (a) show the personal information of third parties in violation of applicable law, (b) support pyramid or ponzi schemes, matrix programs, other "get rich quick" schemes or certain multi-level marketing programs, (c) are associated with purchases of annuities or lottery contracts, lay-away systems, off-shore banking or transactions to finance or refinance debts funded by a credit card, (d) are for the sale of certain items before the seller has control or possession of the item, (e) are by payment processors to collect payments on behalf of merchants, (f) are associated with the sale of traveler's checks or money orders, (h) involve currency exchanges or check cashing businesses, (i) involve certain credit repair, debt settlement services, credit transactions or insurance activities, or (k) involve offering or receiving payments for the purpose of bribery or corruption.</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">1.4 involve the sales of products or services identified by government agencies to have a high likelihood of being fraudulent.</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">2. No fraud</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">No Advertising Material will require an end user to participate in any online activity nor will it incentive an end user to click or interact with the content using a misleading, fraudulent or inaccurate representation or incentive automated click or automated interaction with that content.</span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class="">Advertiser will not do any of the following: (a) take control of an end user’s computer by deceptively accessing, hijacking or otherwise using the computer’s modem or Internet connection or service and thereby causing damage to the computer or causing the end user, or a third party defrauded by such conduct, to incur charges or other costs that are not authorized by the end user; (b) deliver Advertising Material that an end user cannot close or otherwise disable without turning off the computer or closing all other sessions of the Internet browser for the computer; (c) using rootkits or other software that are typically used to hack into a computer and gain administrative-level access for unauthorized use of a computer;</span></div><div style="font-size: 14px; color: rgb(255, 255, 255);"><span style="font-size: 14px; line-height: 1em; color: rgb(255, 255, 255);" class=""><b style="color: rgb(255, 255, 255);">.
</b></span></div><div style="font-size: 14px;"><span style="font-size: 14px; line-height: 1em;" class=""><b>Additional terms :&nbsp;</b></span><span style="letter-spacing: 0px;">In case of breach of these guidelines, without any previous written consent from publisher, publisher will terminate the account and advertiser will be waived of any right of refund.</span></div>                </div>
                            </div>
                           


<br><br><br>

<div class="meditor meditor-responsive  inline-md-editor meditor-responsive" style="line-height:1.2em;letter-spacing:0px" data-letterspace="0" data-lineheight="1.2">
                <div>
                   
                <div>
                   
                <div>
                   
                <div>
                   <span style="font-size: 14px; line-height: 1.2em;" class=""><b><span style="font-size: 16px">YEESSHH TERMS AND CONDITIONS (GENERAL CONDITIONS OF USE)</span></b></span><br><br><div style="font-size: 14px;"><ol><li><span style="font-size: 14px; line-height: 1.2em;" class="">Ownership and Contact:</span>This website is managed by Yeesshh LTD, with tax code IE3471808LH, corporate address at 8-9 Marino Mart, Fairview Clontarf, Dublin,3 D03P590, Ireland.If you wish to contact Yeesshh, you may do so by email, at the following address:info@yeesshh.com</li><li><span style="font-size: 14px; line-height: 1.2em;" class="">Conditions of use: 1. The use of www.yeesshh.com (here in after referred to as the Website) or of the Yeesshh services confers the status of user, which implies knowledge of and full and unreserved acceptance of these General Conditions of Use (hereinafter referred to as Conditions). For the purposes of these Conditions, the term "Yeesshh" or "Us" refers to the owner of the Website. The Owner reserves the right to modify these Conditions, and we therefore recommend reviewing them each time you visit the Website.2. You must use the Website/services in it in a proper and diligent way, and agree not to use it for the following purposes:- To carry out any activities that are against the law or are immoral or likely to disturb public order, and agree to use the Website in accordance with these Conditions.- For illicit or prohibited purposes or for reasons that harm the rights or interests of third parties, or to infringe regulations regarding intellectual and industrial property, or any other applicable legal regulations.3. We use all the technical means at our disposal to ensure that the Website/services is in ideal conditions for you. However, at times and given the nature of the digital environment, incidents may occur that are beyond our control, and we accept no responsibility for any delays or failures that may occur as regards access, functioning and operability of the Website/services, or for any interruptions, suspensions or misuse of the Website/services.4. All users have permanent, direct and free access to the public information contained on the Website/services; however, Yeesshh reserves the right to restrict access to certain information, promotions and special offers to registered customers only.5. We may provide access by means of hyperlinks to other websites on the internet (hereinafter referred to as third-party websites) that we think might be of interest. We do not own nor are we in any commercial relationship or have any representation agreement with third-party websites, and will not therefore be held responsible for (including but not limited to) any information supplied or gathered by these third parties or for any poor functioning or damages that may occur as a result of using, accessing or browsing said websites.6. We are not responsible and cannot guarantee the absence of viruses or other similar elements on the website or the server where it is hosted. However, we have taken all the necessary measures that modern technology allows to ensure and prevent the existence or transmission of viruses and/or any other type of harmful software through the Website.7. The intellectual and/or industrial property rights of the contents, including but not limited to the texts, comments, illustrations, images, guides, corporate symbols and source code of the Website/services, are held by the Owner, and when applicable by the entities or persons indicated on the Website/services, and are all protected by the Spanish laws and by all applicable EU and international regulations. Unless prior written authorization is given by the Owner, the reproduction, distribution, marketing, transformation, copying or any other act of communication or dissemination, whether whole or in part, of this Website/service is prohibited.8. The conditions set out in this document are governed by EU law. Having expressly waived any other jurisdiction to which they might be entitled, the parties submit to the Courts of the city of Barcelona for the resolution of any disagreements or legal disputes that may arise. When one of the parties holds the status of consumer, the Courts applicable to the home address of said party will have jurisdiction to rule on any such disagreement.
</span></li><li><span style="font-size: 14px; line-height: 1.2em;" class="">Confidentiality. The parties agree that the terms of this agreement are strictly confidential, and that neither party will disclose such terms of this agreement to any third party without the prior written consent of the other party. Neither party shall make any public statement, issue any press release or make or release any type of announcement or statement relating to the existence of this agreement without the prior approval of the other party. In case of suspected breach of compliance of advertising material, Advertiser will be put in contact directly with Ad server used by Yeesshh, in order to obtain further elements about the breach. Ad server company will not be allowed to communicate any of advertiser information to third part. 
</span></li><li><span style="font-size: 14px; line-height: 1.2em;" class="">Payment processing (PayPal, credit card, Wire)</span>Acceptable Use Policy: You are independently responsible for complying with all applicable laws in all of your actions related to your use of Payment processing services, regardless of the purpose of the use. In addition, you must adhere to the terms of this Acceptable Use Policy.Prohibited Activities: You may not use the Payment processing service for activities that:--violate any law, statute, ordinance or regulation.--relate to transactions involving (a) narcotics, steroids, certain controlled substances or other products that present a risk to consumer safety, (b) drug paraphernalia, (c) cigarettes, (d) items that encourage, promote, facilitate or instruct others to engage in illegal activity, (e) stolen goods including digital and virtual goods, (f) the promotion of hate, violence, racial intolerance or the financial exploitation of a crime, (g) items that are considered obscene, (h) items that infringe or violate any copyright, trademark, right of publicity or privacy or any other proprietary right under the laws of any jurisdiction, (i) certain sexually oriented materials or services, (j) ammunition, firearms, or certain firearm parts or accessories, or (k) certain weapons or knives regulated under applicable law.--relate to transactions that (a) show the personal information of third parties in violation of applicable law, (b) support pyramid or ponzi schemes, matrix programs, other "get rich quick" schemes or certain multi-level marketing programs, (c) are associated with purchases of annuities or lottery contracts, lay-away systems, off-shore banking or transactions to finance or refinance debts funded by a credit card, (d) are for the sale of certain items before the seller has control or possession of the item, (e) are by payment processors to collect payments on behalf of merchants, (f) are associated with the sale of traveler's checks or money orders, (g) involve currency exchanges or check cashing businesses, (h) involve certain credit repair, debt settlement services, credit transactions or insurance activities, or (i) involve offering or receiving payments for the purpose of bribery or corruption.--involve the sales of products or services identified by government agencies to have a high likelihood of being fraudulent.Payment terms: Joining Yeesshh, using the platform and opening a user account is free of charge. Use of selected payment channels may involve payment of commissions or other fees to the payment service providers. The commissions or other fees may vary depending on the payment services provider used to execute the payment. A number of such commissions or other fees to be charged are indicated on the payment selection page. You can make the payment for the product by using any of payment methods available at that moment, such as credit card and debit card methods and other payment options like PayPal. We have the right to refuse payments made via specific payment methods due to technical difficulties or any other reason. Available payment methods and applicable terms and conditions (e.g., technical and procedural rules) to each of them shall be determined by Yeesshh, at its sole discretion. Yeesshh shall have the right to change the scope and features of available payment methods and applicable terms and conditions at any time, without prior notice. User is solely responsible from abiding the terms and conditions of the payment method chosen. Yeesshh cannot be held responsible for any payment that is, or could not be, made through User Account. The payment transaction is made between your device and that of the relevant payment system provider, through Yeesshh interface. Charging time of your account depends on your payment system used, and funds are made available only when cleared by the payment processing platform. Description of item will be "yeesshh services" with your account id on the platform. You agree that Yeesshh will not be responsible for the services, systems, infrastructure and acts of the payment system provider, the completion of the payment transaction or any matter between you and the payment system provider. Any claims, complaints or disputes arising out of or in connection with any transaction between you and the payment system provider cannot be brought against Yeesshh. We use SSL Secure technology for encryption of your credit card information. Such encryption technology reasonably mitigates the risk of your card information obtained by unauthorized third parties. We also do not store your credit card information where you use credit card or online POS device to make a payment. Products purchased from Yeesshh are not physically delivered. If your use of Yeesshh is subject to any type of use or sales tax, then Yeesshh may also charge you for those taxes, in addition to the fee of the content or service. The European Union VAT (“VAT”) tax amounts collected by Yeesshh reflect VAT due on the value of any content and services.</li></ol><span style="letter-spacing: 0px;"><b>​</b></span><span style="letter-spacing: 0px; font-size: 16px;" class=""><b>AUTHORIZED ADVERTISING MATERIAL</b><br><br><br></span><span style="letter-spacing: 0px;">These Guidelines are only aimed to provide Advertiser with key principles to which it must adhere and does not derogate from Advertiser's obligations to act at all times pursuant to any other obligations and industry best practices. In case of doubt, Advertiser need to have written approval of publisher before launching the material.</span><br><ol><li><span style="font-size: 14px; line-height: 1.2em;" class="">Compliance with law and agreement terms: Advertising Material must be compliant with applicable laws and agreement terms, including but not limited to any false advertising laws, fair competition, Privacy and data collection, intellectual property, limitations and restrictions that are relevant to the distribution and display of advertisements or commercial offers, or to the promotion, sell or facilitation of products and services (collectively or in separate “Laws”). Advertiser further represents that it employs all necessary monitoring and reviewing procedures to achieve such compliance. Without limiting the aforesaid, Advertiser represents and warrants that – No Advertising Material that promotes or sell services or products that are limited for sell, No Advertising Material will: (a) infringe upon any third party intellectual property Advertiser will not collect, transmit or use personally identifiable information about end user.<br></span>When the advertiser commits in eradicating from its campaign any sensible material (adult pages, aggressive campaigns...) and such material is found, then Yeesshh will apply Sanctions as described bellow.</li><li><span style="font-size: 14px; line-height: 1.2em;" class="">No fraud No Advertising Material will require an end user to participate in any online activity nor will it incentive an end user to click or interact with the content using a misleading, fraudulent or inaccurate representation or incentive automated click or automated interaction with that content.Advertiser will not do any of the following:(a) take control of an end user’s computer by deceptively accessing, hijacking or otherwise using the computer’s modem or Internet connection or service and thereby causing damage to the computer or causing the end user, or a third party defrauded by such conduct, to incur charges or other costs that are not authorized by the end user;(b) deliver Advertising Material that an end user cannot close or otherwise disable without turning off the computer or closing all other sessions of the Internet browser for the computer;(c) using rootkits or other software that are typically used to hack into a computer and gain administrative-level access for unauthorized use of a computer;</span></li><li><span style="font-size: 14px; line-height: 1.2em;" class="">Sanctions In case of breach of these guidelines, Publisher will charge advertiser a $500 penalty and will terminate the account ; advertiser will be waved of any right of refund. In the case of established partners benefiting from credit policy, the traffic will be paused immediately, credit clearance will be cancelled, and Advertiser will be allowed to operate only under prepay, subjected to a $500 penalty in case prohibited material is found again on the account on the account. Publisher reserves the right to engage any legal procedure against advertiser too.</span></li></ol></div>                </div>
                            </div>
                            </div>
                            </div>
            </div>


      </div>
      <div class="modal-footer">
        <button type="button"  class="btn btn-warning" data-dismiss="modal">I do not agree</button>
        <button type="submit" name="dosub" class="btn btn-success">I agree</button>
      </div>
      
    </div>
  </div>
</div>
			
			
		</form>


</div>


</div>

</div>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>

</body>
</html>
<script type="text/javascript">


        $(document).ready(function() {

        	$("#messenger").on('change',function(){
        		if($(this).val() == 'Other'){
        			$("#nickLabel").text("Messenger/nickname")
        			$("#messengerNickname").attr("placeholder", "telegram: nickname");
        		}else{
        			$("#nickLabel").text("Nickname in messenger")
        			$("#messengerNickname").attr("placeholder", "nickname*");
        		}
        	});
        	var email = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        	var regex =  /^\S+$/;
		      

        	$('.regi').on('click',function(){
        		$('.error').remove();
        		$('.errorBorder').removeClass('errorBorder');
        		var error = 0;
        		var password = 0;
        		if(!$('#reg_username').val().match(regex)){
        			error = 1;
        			$('#reg_username').after('<p class="error">Space not allowed</p>')
        			$('#reg_username').addClass('errorBorder');

        		}else if($('#reg_username').val()	== '' && ($("#reg_username").val().length < 5 ) || ($("#reg_username").val().length > 32 ) ){
        			error = 1;
        			$('#reg_username').after('<p class="error">Username must be between 5 and 32 characters</p>')
        			$('#reg_username').addClass('errorBorder');
        		}
        		if($('#reg_email').val() == ''){
        			error = 1;
        			$('#reg_email').after('<p class="error">Email can not be left blank.</p>');
        			$('#reg_email').addClass('errorBorder');
        		}else if(!$('#reg_email').val().match(email)){
        			error = 1;
        			$('#reg_email').after('<p class="error">Please enter valid email.</p>');
        			$('#reg_email').addClass('errorBorder');
        		}
        		
        		if($('#country').val() == '' || $('#country').val() == null){
        			error = 1;
        			$('#country').after('<p class="error">Please select country.</p>')
        			$('#country').addClass('errorBorder');
        		}
        		if($('#password').val() == '' ){
        			error = 1;
        			password = 1;
        			$('#password').after('<p class="error">Password can not be left blank.</p>')
        			$('#password').addClass('errorBorder');
        			$('.noticePass').hide();
        		}

        		if($('#password').val() != $('#password2').val() ){
        			error = 1;
        			$('#password2').after('<p class="error">Password and confirm password should be same.</p>')
        			$('#password2').addClass('errorBorder');
        			$('.noticePass').hide();
        		}

        		if($('#messenger').val() == '' ||  $('#messengerNickname').val() == '' ){
        			error = 1;
        			$('#messengerNickname').after('<p class="error">You have to select messenger type and enter your nick.</p>')
        			$('#messengerNickname').addClass('errorBorder');
        			
        		}

        		var number = /([0-9])/;
	            var alphabets = /([a-zA-Z])/;
	            var special_characters = /([~,!,@,#,$,%,^,&,*,-,_,+,=,?,>,<])/;
 
                if ( $('#password').val().length < 8 ||  ( !$('#password').val().match(number) || !$('#password').val().match(alphabets) || !$('#password').val().match(special_characters) )) {
                    error = 1;
                    if(!password){
                    	$('.noticePass').hide();
    				$('#password').after('<p class="error">Password should be at least 8 characters in length and should include at least one upper case letter, one number, and one special character.</p>')
    				$('#password').addClass('errorBorder');
                	}
                }


                if(!error){
                	 $('#mdoallg').modal('show');
                }
				
				
        	});


           $("form").bind("keypress", function(e) {
              if (e.keyCode == 13) {
                 return false;
              }
           });
           $("#modalbody").height($(window).height()*0.7);
        });
        $(window).resize(function(){
           $("#modalbody").height($(window).height()*0.7);
           $("#demo-canvas").height($("#contentcontainer").height());
        });
</script>


    <!-- <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script> -->

    <script src="js/canvasbg.js"></script>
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



