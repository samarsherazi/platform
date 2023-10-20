<? 

if(isset($_POST['dosub'])){
$docref = $_SERVER['HTTP_REFERER'];
if(!(preg_match("/popeyeads.net/i",$docref) || preg_match("/yeesshh.com/i",$docref))){ die(); }
require_once 'config.php';

$country = $_SERVER['GEOIP_COUNTRY_CODE'];
if($country=='MA'){ die("Access for users from Morocco has been temporarily restricted due to multiple abuses"); }
if($country=='DZ'){ die("Access for users from Algeria has been temporarily restricted due to multiple abuses"); }
if($country=='EG'){ die("Access for users from Egypt has been temporarily restricted due to multiple abuses"); }

$mes = '';
$username=htmlspecialchars($_REQUEST['reg_username'],ENT_QUOTES);
$email=htmlspecialchars($_REQUEST['reg_email'],ENT_QUOTES);
$password=htmlspecialchars($_REQUEST['reg_password'],ENT_QUOTES);
$password2=htmlspecialchars($_REQUEST['reg_password2'],ENT_QUOTES);
$ip = $_SERVER['REMOTE_ADDR'];
$ref = $_COOKIE['ref'];


if($ref=='mostafidoun') { $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> You are not allowed to create an account with myDSP</div>'; }


if($username=='') { $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Username can not be left blank</div>'; }
if(strlen($username)>'32' && $error!='1'){ $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Username must be between 5 and 32 characters</div>'; }
if(strlen($username)<'5' && $error!='1'){ $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Username must be between 5 and 32 characters</div>'; }
if($password=='' && $error!='1') { $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Password can not be left blank</div>'; }
if($password2=='' && $error!='1') { $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> You have to retype your password</div>'; }
if(strlen($password)>'32' && $error!='1'){ $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Password must be between 5 and 32 characters</div>'; }
if(strlen($password)<'5' && $error!='1'){ $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Password must be between 5 and 32 characters</div>'; }
if($password!=$password2 && $error!='1'){ $error='1'; $mes.= '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Password does not match</div>'; }
$testuser = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$username'"));
if($testuser[id]!='' && $error!='1') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> This username is already taken.</div>'; }
if($email=='' && $error!='1') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Email can not be left blank</div>'; }
if((!(email_is_valid($email))) && $error!='1') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Invalid email address</div>'; }
$testemail = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `email`='$email'"));
if($testemail[id]!='' && $error!='1') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> There is an account already registered with this email address.</div>'; }

$testip = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `ip`='$ip'"));
if($testip[id]!='' && $error!='1' && stripos($email, "@yeesshh") === false) { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Creating multiple accounts is forbidden.</div>'; }

if(preg_match('/107.167.105/i',$ip)) {  $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Creating multiple accounts is forbidden.</div>'; }


if($error!='1'){ 
$user = base64_encode($username);
if($remember=='1') { $rtime = time()+86400; } else { $rtime = time()+86400; }
setcookie("PuTlogged",$user,$rtime,"/");
$reg_date = time(); 
mysql_query("INSERT INTO `users` (`username`,`password`,`email`,`ref`,`ip`,`reg_date`,`status`) VALUES('$username','$password','$email','$ref','$ip','$reg_date','Active')");
mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$username','Registration','You have successfully registered your account with PopUnder<b>TOTAL</b>','success','$reg_date','1')");

header('location: account_just_registered.php');
}
}

$page_title = 'mydsp.yeesshh.com Registration';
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
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-97850161-2');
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
</style>

<div class="registermain">	

<div class="container" id="contentcontainer">

<div class="row" >
 
		<form role="form" action="register.php" method="post" class="formdiv">
			<fieldset>
				<div class="text-center">
					<img src="images/logo_580x100.png" alt="logo-image" class="logo-div" />
					<h9>Register</h9>
					<p>Create account to see it in action.</p>
			    </div>
				<?=$mes;?>
				<div class="form-group" style="position:relative;">
				<label>Username</label>
                    <input type="text" name="reg_username" id="reg_username" class="form-control one-line" placeholder="Enter an username" autocomplete="nope" value="<?=$_POST['username'];?>">
				</div>
				<div class="form-group" style="position:relative;">
				<label>Email address</label>
                    <input type="text" name="reg_email" id="reg_email" class="form-control one-line" placeholder="Type your email" autocomplete=off value="<?=$_POST['email'];?>">
				</div>
				<div class="form-group" style="position:relative;">
				<label>Password</label>
                   <input type="password" name="reg_password" id="password" class="form-control one-line" placeholder="Enter a password" autocomplete="new-password">
				</div>
				<div class="form-group" style="position:relative;">
				<label>Retype Password</label>           
                    <input type="password" name="reg_password2" id="password2" class="form-control one-line" placeholder="Retype the password" autocomplete="new-password">
				</div>
				<div class="form-group">
				<span style="display:block;">
                   By registering an account on mydsp.yeesshh.com you agree with our <a href="https://www.yeesshh.com/yeesshh-user-agreement/">Terms of service</a> and <a href="https://www.yeesshh.com/legal/">Privacy Policy</a>
				</span>
				</div>
			                
			                <button type="button" data-toggle="modal" data-target=".bs-example-modal-lg" class="btn crtbtn btn-lg">Register</button>
			                <div class="or" align=center><p class="text-muted text-center">Already have an account?</p></div>
			                <button type="button" class="btn crtbtnwht" onclick="window.location='login.php'">Login</button>
			                
			</fieldset>
			
<div class="modal fade bs-example-modal-lg" idtabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

	  <div class="modal-header">
        <h4 class="modal-title" id="myModalLabel">User agreement</h4>
      </div>
      <div id="modalbody" class="modal-body" style="max-height:70%;overflow-x:hidden;">


		Yeesshh Ltd. (myDSP) helps online advertisers, ad networks and 
		website publishers buy or sell traffic via its website
		<a href="https://mydsp.yeesshh.com">mydsp.yeesshh.com</a> (the &quot;Site&quot;). 
		By using the Site or creating an account (&quot;Account&quot;), you agree to 
		comply with and be bound by these terms of use (the &quot;Terms&quot;). Please 
		review them carefully. If you do not agree with the Terms, you must not 
		use this Site or create an Account.<p>The Terms cover matters regarding 
		your participation in:</p>
		<ul class="text">
			<li>Buying and selling traffic</li>
			<li>Using the Site</li>
		</ul>
		<p>Use of the terms &quot;we&quot; and &quot;us&quot; in these Terms means myDSP.</p>
		<p>mydsp.yeesshh.com may amend the Terms at any time by posting revised 
		Terms on the Site, and/or sending information regarding the amendment to 
		the email address you provide to myDSP. You are responsible for 
		regularly reviewing the Site to obtain timely notice of such amendments. 
		You shall be deemed to have accepted such amendments by continuing use 
		of the Site or of your Account after such amendments have been posted or 
		information about such amendments has been sent to you.</p>
		<p><strong>Your Account:</strong></p>
		<p>By creating an Account, you represent and warrant that you are at 
		least 18 years of age or, as applicable, the age of majority in the 
		jurisdiction in which you reside, and that you possess the legal right 
		and ability to agree to and be bound to these Terms. You agree to be 
		financially responsible for your Account and to comply with your 
		responsibilities and obligations as stated in these Terms and in any 
		policies or procedures posted on the Site, including but not limited to 
		those for deposits of funds, account cashouts, payment methods, and 
		refunds. Accounts are non-transferable.</p>
		<p>As part of the Account registration process, you will be required to 
		submit an email address and password and to provide contact and billing 
		information. You agree that you will not knowingly select or use the 
		email address of another person or impersonate another party, use an 
		email address subject to the rights of any other party without 
		authorization, or use an email address that myDSP, in its sole 
		discretion, deems inappropriate or offensive. mydsp.yeesshh.com may refuse 
		to permit you to use a specific Account name or email address for any 
		reason. You are entirely responsible for the accuracy of your 
		information and keeping it up-to-date and for maintaining the 
		confidentiality of your password and contact/account information; 
		failure to do so will constitute a breach of these Terms and 
		mydsp.yeesshh.com reserves the right to terminate your Account. You agree to 
		immediately notify mydsp.yeesshh.com of any unauthorized use of your Account 
		or any other breach of security of which you become aware, including but 
		not limited to theft or unauthorized disclosure of your password. 
		Furthermore, you understand and agree that you will be liable for any 
		activity performed by anyone using the Site with your Account.</p>
		<p>mydsp.yeesshh.com reserves the right to terminate or to suspend access to 
		your Account at any time. Reasons include but are not limited to your 
		breach of any of these Terms, any credit or payment issues, if we are 
		unable to verify any information you provide to myDSP, and if we 
		believe that your actions are illegal, fraudulent, harassing, abusive, 
		or may cause legal liability or other harm for myDSP, Account 
		holders, or any other party.</p>
		<p><strong>Funding Your Account:</strong></p>
		<p>You may fund your account in two ways: (1) you can deposit funds into 
		your account via a wire transfer, or PayPal (&quot;Deposited Funds&quot;); and (2) 
		you can earn funds by selling traffic as a publisher (&quot;Earned Funds&quot;). 
		Deposited Funds will appear in your Account balance and be available for 
		you to purchase ads; however, Deposited Funds may not be cashed out. If 
		your Account is inactive for a twelve-month period, your Account balance 
		will be charged as an inactive fee. mydsp.yeesshh.com may, but has no 
		obligation to, give you prior notice of the imposition of any inactive 
		fee.</p>
		<p><strong>Limited License to Use Site:</strong></p>
		<p>Subject to your payment of the applicable fees and compliance with 
		these Terms, mydsp.yeesshh.com grants you a non-transferable, non-exclusive 
		limited license to use the Site (including, if applicable, 
		myDSP's ad serving code) to buy and/or sell traffic, but not to 
		make any other commercial or other use of the Site or any portion 
		thereof.</p>
		<p>Your license is effective until terminated as set forth in these 
		Terms. This license will terminate if you fail to comply with any term 
		or condition of these Terms and mydsp.yeesshh.com will have no obligation to 
		provide notice to you of such termination.</p>
		<p>mydsp.yeesshh.com reserves all rights not expressly granted herein.</p>
		<p><strong>Use Requirements and Restrictions:</strong></p>
		<p>In connection with your use of the Site or your Account, if you are a 
		publisher or seller of ads, you agree to:</p>
		<ul class="text">
			<li>Install and use myDSP's ad serving code on your website 
			at all times that you publish or sell ads through the Site;</li>
			<li>Accept myDSP's terms for release of statistical 
			information (You understand and agree that such statistics are 
			estimates only and are subject to revision for reasons that include 
			but are not limited to processing errors or the discovery of 
			fraudulent clicks, and that updates of statistics are generally 
			released, but not guaranteed for, several times a day.);</li>
			<li>Notify us via email if you wish to permanently close your 
			Account;</li>
			<li>Accept myDSP's terms for payment, cashouts, and the 
			like, as described in the Account registration process on the Site.</li>
		</ul>
		<p>If you are a publisher or seller of ads, and if you sell or otherwise 
		transfer to another party one or more of your websites, then if the 
		other party validly has its own Account in good standing, you may 
		request that mydsp.yeesshh.com transfer (&quot;Push&quot;) those websites from your 
		Account to that other party's Account. mydsp.yeesshh.com shall have no 
		obligation to Push such websites if that other party does not have a 
		valid and complete publisher Account.</p>
		<p>In connection with your use of the Site or your Account, you must 
		not:</p>
		<ul class="text">
			<li>Breach the Terms, including without limitation the Privacy 
			Policy, or any other agreement or policy that you have agreed to 
			with myDSP;</li>
			<li>Violate any applicable law, statute, ordinance, or regulation, 
			including but not limited to those governing financial services, 
			consumer protection, unfair competition, anti-discrimination or 
			false advertising, and U.S. export and import laws (such as the 
			Export Administration Act and the Export Administration Regulations 
			maintained by the Department of Commerce);</li>
			<li>Offer or disseminate fraudulent goods, services, schemes, or 
			promotions (such as make money fast schemes, chain letters, pyramid 
			schemes) or engage in any unfair deceptive act or practice;</li>
			<li>Infringe any party's copyright, patent, trademark, trade secret 
			or other intellectual property rights or rights of publicity or 
			privacy</li>
			<li>Violate any confidentiality or nondisclosure obligations you 
			have with other parties;</li>
			<li>Remove any proprietary notices from the Site;</li>
			<li>Act in a manner that is defamatory, libelous, slanderous, 
			threatening or harassing;</li>
			<li>Act in a manner that victimizes harasses, degrades, or 
			intimidates an individual or group of individuals on the basis of 
			religion, gender, sexual orientation, race, ethnicity, age, or 
			disability;</li>
			<li>Provide false, inaccurate or misleading information, impersonate 
			any person or entity, or otherwise misrepresent your affiliate with 
			a person or entity;</li>
			<li>Harvest, collect or disseminate any information about any other 
			Site users or Account holders, including but not limited to any 
			personal data or information, or use such information for marketing 
			purposes unless you receive such Site user's or Account holder's 
			express consent to do so;</li>
			<li>Offer or otherwise make available any form of adult, 
			sexually-oriented, or obscene content or services, including without 
			limitation, any pornographic materials, any materials which require 
			individuals to be 18 or older to view or purchase, any escort 
			services, and any adult websites;</li>
			<li>Offer or otherwise make available any form of gambling;</li>
			<li>Use or promote any means to artificially inflate impressions 
			and/or clicks or use deceptive implementation methods to obtain 
			clicks, whether manual or automated, including but not limited to 
			clicking your own ads, asking others to click ads, offering 
			compensation to users for viewing ads or performing searches, 
			promising to raise money for third parties for such behavior or 
			placing images next to individual ads, or using robots or other 
			automated tools;</li>
			<li>Attempt to open a new Account after mydsp.yeesshh.com has terminated 
			your Account for breach of the Terms;</li>
			<li>Forge headers or otherwise manipulate identifiers to disguise 
			the origin of any content transmitted through the Site;</li>
			<li>Send any kind of incentive traffic to pages that are linked or 
			connected with the ads provided by myDSP, or instruct the 
			users of your website in any way that would make them interact with 
			the ads without any real interest.</li>
			<li>Submit websites ( if you are a user of our publisher service ) 
			that are not in a widely used language such as : English, Spanish, 
			French, German, Portuguese.</li>
			<li>Take any action that imposes an unreasonable or 
			disproportionately large load on our infrastructure;</li>
			<li>Modify, adapt, translate, prepare derivative works from, reverse 
			engineer, decompile, disassemble, or otherwise attempt to derive the 
			source code from the Site, its software or technology, or attempt to 
			create a substitute or similar service, product or website through 
			use of or access to the Site or technology related thereto;</li>
			<li>Hack the Site, or attempt to defeat or overcome any security 
			measures or encryption technology for the Site or any related data;</li>
			<li>Facilitate any viruses, Trojan horses, worms or other computer 
			programming routines that may damage, detrimentally interfere with, 
			surreptitiously intercept or expropriate any system, data or 
			information, or use any device, software or routine to attempt to 
			interfere with use of the Site;</li>
			<li>Use any robot, spider, other automatic device, or manual process 
			to monitor or copy our website without our prior written permission;</li>
			<li>Take any action that may cause mydsp.yeesshh.com to lose any of the 
			services from its internet service providers, payment processors, or 
			other suppliers.</li>
		</ul>
		<p><strong>Copyright and Trademark Notice:</strong></p>
		<p>The content, organization, graphics, design, compilation, and other 
		matters related to mydsp.yeesshh.com and the Site are protected under 
		applicable copyright, trademark and other proprietary (including but not 
		limited to intellectual property) rights. The copying, redistribution, 
		framing, use or publication by you of any such matters or any part of 
		the Site is strictly prohibited. In addition, the entire Site is 
		protected as a collective work under the United States and other 
		copyright laws. The collective work includes works that are licensed to 
		mydsp.yeesshh.com and that are the property of myDSP's licensors, 
		which are also protected by copyright and other intellectual property 
		laws. You do not acquire ownership rights to any content or other 
		materials viewed through the Site.</p>
		<p>All trademarks, service marks, logos, trade names, and any other 
		proprietary designations of mydsp.yeesshh.com used herein are trademarks or 
		registered trademarks of myDSP. Any other trademarks, service 
		marks and trade names are the trademarks or registered trademarks of 
		their respective parties.</p>
		<p><strong>Content of Advertisements:</strong></p>
		<p>All content in advertisements bought or sold through this Site, 
		including without limitation data, text, images, sound, video and other 
		information and materials (&quot;Content&quot;), whether publicly posted or 
		privately transmitted, are the sole responsibility of the party from 
		which such Content originated. You, therefore, are solely responsible 
		for all Content that you submit to be placed as advertising or that you 
		upload, post, display, email, transmit or otherwise make available 
		through the Site. mydsp.yeesshh.com does not control the Content and does 
		not guarantee the accuracy, integrity or quality of any Content. Under 
		no circumstances will mydsp.yeesshh.com be liable in any way for any 
		Content, including but not limited to any errors or omissions therein or 
		any loss or damage of any kind incurred as a result of the use of any 
		Content. You agree that you must evaluate and bear all risks associated 
		with the use of any Content, including any reliance on the accuracy, 
		completeness, or usefulness thereof.</p>
		<p><strong>Links to Third Party Sites:</strong></p>
		<p>The Site may have links or direct you to websites, software or 
		services owned or operated by third parties (&quot;Third Party Properties&quot;). 
		We have not reviewed all of the Third Party Properties to which you may 
		be directed and we have no control over any Third Party Properties. We 
		are not responsible for the content and operation of such Third Party 
		Properties, or the privacy or other practices of such Third Party 
		Properties.</p>
		<p><strong>Intellectual Property Rights Policy:</strong></p>
		<p>Site users and Account holders are contractually prohibited from 
		providing materials that infringe third party intellectual property 
		rights (including copyright). If you believe that your intellectual 
		property rights have been infringed by one of our Site users or Account 
		holders, please send us email with the following information:</p>
		<ul class="text">
			<li>A description of the copyright, trademark or other intellectual 
			property right that you claim has been infringed;</li>
			<li>A description of where the materials that you claim is 
			infringing is located on the Site, with sufficient detail so that we 
			may find it (such as the advertiser's or publisher's name and URL of 
			the page where it appears);</li>
			<li>Your name, address, telephone number and email address;</li>
			<li>Include the following statement, if true, &quot;I have a good faith 
			belief that use of the materials described above as allegedly 
			infringing is not authorized by the owner, its agent, or the law.&quot;;</li>
			<li>Include the following statement, if true, &quot;I swear, under 
			penalty of perjury, that the information in this notification is 
			accurate and that I am the owner or am authorized to act on behalf 
			of the owner of an exclusive right that is allegedly infringed.&quot;;</li>
			<li>An electronic signature of the owner or a person authorized to 
			act on behalf of the owner of the copyright or other right(s) that 
			have been allegedly infringed.</li>
		</ul>
		<p>Please send the written notification to :
		<a href="mailto:support@yeesshh.com">support@yeesshh.com</a> </p>
		<p>If you inform us that your rights are being infringed by one of our 
		users or Account holders we may, in our discretion, remove the 
		infringing materials from being available on the Site and, if such user 
		or Account holder continues to infringe your rights (or infringes the 
		rights of others), terminate such user's or Account holder's use of the 
		Site.</p>
		<p>Please note that you will be liable for damages, including costs and 
		attorneys' fees, if you materially misrepresent that any material is 
		infringing your intellectual property rights.</p>
		<p><strong>Indemnification:</strong></p>
		<p>You shall indemnify, defend and hold myDSP, its affiliates, 
		licensors, Account holders, Site users, and each of their owners, 
		directors, officers, employees, agents and representatives (the &quot;Indemnitees&quot;) 
		harmless from any and all damages, liabilities, losses, costs (including 
		reasonable attorneys' fees), and expenses incurred or suffered by such 
		Indemnitees arising out of, or in connection with, any claim based upon 
		or arising out of (i) any breach or violation of these Terms or any 
		policy or guidelines referenced herein by you; (ii) your gross 
		negligence or willful misconduct; (iii) your submission of Content and 
		Posts; or (iv) your use or misuse of this Site.</p>
		<p><strong>Disclaimer of Warranties:</strong></p>
		<p>THIS SITE, AND ALL INFORMATION AND OTHER CONTENT AVAILABLE FROM OR 
		THROUGH THE SITE ARE PROVIDED &quot;AS IS&quot; AND &quot;AS AVAILABLE.&quot; mydsp.yeesshh.com 
		DISCLAIMS ALL WARRANTIES EXPRESS OR IMPLIED, INCLUDING WITHOUT 
		LIMITATION ANY WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR 
		PURPOSE, TITLE, AND NON-INFRINGEMENT, AND MAKES NO REPRESENTATION OR 
		WARRANTY THAT USE OF THE SITE ITSELF WILL BE AVAILABLE, ACCESSIBLE, 
		UNINTERRUPTED, TIMELY, SECURE, ACCURATE, COMPLETE, ENTIRELY ERROR-FREE 
		OR VIRUS-FREE NOR DOES mydsp.yeesshh.com MAKE ANY WARRANTY AS TO THE RESULTS 
		THAT MAY BE OBTAINED FROM THE USE OF THE SITE OR AS TO THE ACCURACY OR 
		RELIABILITY OF ANY CONTENT OR ANY INFORMATION OR PRODUCTS OR SERVICES 
		OBTAINED THROUGH THE SITE OR THAT DEFECTS IN THE SITE WILL BE CORRECTED. 
		YOU EXPRESSLY ACKNOWLEDGE THAT THIS SITE AND THE SERVICES ARE COMPUTER 
		NETWORK-BASED SERVICES, WHICH MAY BE SUBJECT TO OUTAGES, INTERRUPTIONS, 
		ATTACKS BY THIRD PARTIES AND DELAY OCCURRENCES. APPLICABLE LAW MAY NOT 
		ALLOW THE EXCLUSION OF IMPLIED WARRANTIES, SO THE ABOVE EXCLUSIONS MAY 
		NOT APPLY TO YOU.</p>
		<p><strong>Limitation of Liability:</strong></p>
		<p>TO THE FULLEST EXTENT PERMITTED UNDER APPLICABLE LAW, IN NO EVENT 
		SHALL myDSP, ITS AFFILIATES, AND EACH OF THEIR OWNERS, 
		DIRECTORS, OFFICERS, EMPLOYEES, AGENTS AND REPRESENTATIVES HAVE TOTAL 
		AGGREGATE LIABILITY ARISING OUT OF OR RELATING TO THESE TERMS, THE SITE 
		OR ANY SERVICES PROVIDED THERETO (INCLUDING, BUT NOT LIMITED TO, CLAIMS 
		FOR NEGLIGENCE, STRICT LIABILITY, BREACH OF CONTRACT, MISREPRESENTATION, 
		INFRINGEMENT OR OTHER CONTRACT OR TORT CLAIMS) IN EXCESS OF THE AMOUNT 
		OF DAMAGES ACTUALLY INCURRED BY YOU UP TO THE GREATER OF: (I) THE AMOUNT 
		OF THE TOTAL FEES PAID BY YOU TO mydsp.yeesshh.com DURING THE MOST RECENT 
		TWELVE MONTH PERIOD AND (II) THE AMOUNT PAID TO YOU IN COMMISSIONS 
		DURING THE MOST RECENT TWELVE MONTH PERIOD. TO THE FULLEST EXTENT 
		PERMITTED UNDER APPLICABLE LAW, UNDER NO CIRCUMSTANCES SHALL 
		myDSP, ITS AFFILIATES AND EACH OF THEIR OWNERS, DIRECTORS, 
		OFFICERS, EMPLOYEES, AGENTS AND REPRESENTATIVES BE LIABLE TO YOU OR TO 
		ANY OTHER ENTITY OR THIRD PARTY FOR INDIRECT, INCIDENTAL, SPECIAL, 
		CONSEQUENTIAL, EXEMPLARY, PUNITIVE, RELIANCE OR COVER DAMAGES 
		(INCLUDING, BUT NOT LIMITED TO, LOST PROFITS, LOST DATA, SERVICE 
		INTERRUPTION, DEVICE OR COMPUTER FAILURE, LOST SAVINGS AND STATUTORY 
		DAMAGES) HOWEVER CAUSED AND ON ANY THEORY OF LIABILITY, EVEN IF 
		mydsp.yeesshh.com HAS BEEN ADVISED OF THE POSSIBILITY OF SUCH DAMAGES. YOUR 
		ONLY RIGHT AND RECOURSE WITH ANY PROBLEMS OR DISSATISFACTION WITH THE 
		SITE IS TO TERMINATE YOUR ACCOUNT AND DISCONTINUE USE OF THE SITE. The 
		foregoing limitations allocate the risks between mydsp.yeesshh.com and you 
		and shall apply notwithstanding any failure of essential purpose of any 
		limited remedy.</p>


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

</body>
</html>
<script type="text/javascript">
        $(document).ready(function() {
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


    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>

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



