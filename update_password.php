<? 
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/function.php';
//update password //
if(isset($_GET['token'])){
    $expirationDate = date("Y-m-d H:i:s", (time() - 86400));
    $query = "UPDATE `password_change` set status = 2 WHERE `Created_at` < '{$expirationDate}' and `status` = 1";
    mysql_query($query);
    $query = sprintf("SELECT * FROM `password_change` WHERE `token`= '%s' and `status` = 1", mysql_real_escape_string($_GET[token]));
	$getUserid = mysql_fetch_assoc(mysql_query($query));
	if(!$getUserid){
       echo "Invalid Token.";
       exit;
	}
	if(isset($_POST['dosub'])){
	    $newpass = $_POST['password'];
	    $confirmPass = $_POST['confirm_password'];
	    if ($newpass != $confirmPass ) {
            echo "Invalid Password.";
	        die();
        }

		//require_once 'config.php';
		
		/*$docref = $_SERVER['HTTP_REFERER'];
		if(!(preg_match("/popeyeads.net/i",$docref) || preg_match("/yeesshh.com/i",$docref))){ die(); }
		*/
	    /*echo "SELECT * FROM `password_change` WHERE `token`= '$_GET[token]'";
	     exit;*/

		$user_id = $getUserid['user_id'];
		$newpass = $_POST['confirm_password'];
		$getUserid = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `id`= $user_id")); 

		$user_email = $getUserid['email'];
		$yeesshhToken  =  creatToken();
		$eurreekkaaToken  =  creatTokenEurreekka();
		$findUserYesshh = httpGet("https://login.yeesshh.com/admin/api/Advertiser?token=$yeesshhToken&filters=search:".urlencode($user_email),array());
		$data['password'] = $newpass;
		$data['password_repeat'] = $newpass;
		if($findUserYesshh->status == "OK"){
		    $yesshhID = key((array)$findUserYesshh->response);
		}
		if($yesshhID){
		  $userYesshh = httpPut("https://login.yeesshh.com/admin/api/Advertiser/$yesshhID?token=$yeesshhToken",$data); 
			if($userYesshh->status == 'Error'){
				$validationError = $userYesshh->message;   
			}

		  $yesshhID = $userYesshh->response->updated[0];  
		}
		///     eurrrkeeekkka update ///
		 $findUserEurreekkaa = httpGet("https://login.eureekkaa.com/admin/api/Advertiser?token=$eurreekkaaToken&filters=search:".urlencode($user_email),array());
		  if($findUserEurreekkaa->status == "OK"){
		    $eurreekkaaID = key((array)$findUserEurreekkaa->response);
		  }
		if($eurreekkaaID){
			$usereurreekkaa = httpPut("https://login.eureekkaa.com/admin/api/Advertiser/$eurreekkaaID?token=$eurreekkaaToken",$data);
			if($usereurreekkaa->status == 'Error'){
				$validationError = $usereurreekkaa->message;   
			}
			$eurreekkaaID = $usereurreekkaa->response->updated[0];
		}

		if($user_id && !isset($validationError)){
		    $newpass = mysql_real_escape_string($newpass);
			$updateUserPassword = mysql_query("UPDATE `users` SET `password`= '$newpass' WHERE `id`= $user_id");
			if($updateUserPassword){
				$passwordUpdateStatus = mysql_query("UPDATE `password_change` SET `status`= 0 WHERE `token`= '$_GET[token]'");
				if($passwordUpdateStatus){
                     // delete the outhtokens   ///
				    if(isset($user_id)){
						$deleteeurrekka = mysql_query("delete FROM  `eurreka_outh_tokens` WHERE `user_id`='$user_id' ");
						$deleteyeesshh = mysql_query("delete FROM  `yessh_outh_tokens` WHERE `user_id`='$user_id' ");
					}	
					$mes = '<div class="alert alert-success"><h4><i class="fa fa-check-square-o"></i> Success!</h4> Password updated successfully.</div>';
					$_SESSION['updatepassw'] = $mes;
					// echo $_SESSION['updatepassw'];
					header("Location: /login.php");
				}else{
					$mes = '<div class="alert alert-success"><h4><i class="fa fa-check-square-o"></i> Failed1!</h4> Something went wrong.Please try aagain.</div>';
				}
			}else{
				$mes = '<div class="alert alert-success"><h4><i class="fa fa-check-square-o"></i> Failed2!</h4> Something went wrong.Please try aagain.</div>';
			}

		}elseif(isset($validationError)){
		    $mes = '<div class="alert alert-success"><h4><i class="fa fa-check-square-o"></i> Failed3!</h4> '.$validationError.'</div>';
		}else{
		    $mes = '<div class="alert alert-success"><h4><i class="fa fa-check-square-o"></i> Failed3!</h4> Something went wrong.Please try aagain.</div>';
		}


	}
}else{
	echo "token required to visit this Page";
	exit;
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
	   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">
	  <link rel="stylesheet" href="style.css">
	  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&family=Work+Sans:wght@600;700&display=swap" rel="stylesheet">
	  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" rel="stylesheet">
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
		i#togglePassword {
		    position: absolute;
		    right: 12px;
		    top: 37px;
		}

		i#togglePassword1 {
		    position: absolute;
		    right: 12px;
		    top: 37px;
		}
		 .one-line { border-radius:0px; box-shadow:0px 0px 0px #fff; padding: 6px 12px 6px 12px; height:auto; border: 1px solid #e0e0e0; font-size:14px;box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075); }
		}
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
	   			<form role="form" action="" method="post" class="formdiv">
					<fieldset>
						<div class="text-center">
							<img src="images/yeesshh-logo.png" alt="logo-image" class="logo-div" />
							<p style="margin-bottom: 20px;">Please fill the following feilds to Update the password.</p>
				        </div>
						<?=$mes;?>
						<div class="form-group" style="position:relative;">	
						<label>New Password</label>				
	                   		<input name="password" id="password" type="password" class="form-control one-line show" placeholder="New Password" required >
	                   		 <i class="far fa-eye" id="togglePassword"></i>
	                   		<!-- <span class="showClass" onclick="showPassword();">Show</span> -->
					    </div>
					    
					    <div class="form-group" style="position:relative;">	
					    <label>Confirm passord</label>				
	                   		<input type="password" name="confirm_password" id="confirm_password" class="form-control one-line show1" placeholder="Confirm Password" required>
	                   		 <i class="far fa-eye" id="togglePassword1"></i>
	                   		<span id='message'></span>
					    </div>
				        <div class="form-group btns">
							<ul>
								<!-- <li><button type="button" class="btn crtbtnwht btn-block frgtbtn" onclick="window.location='login.php'" style="margin-left: 10px;"><i class="fa fa-arrow-left" style="margin-right: 7px;"></i>Back</button></li> -->
								<li>
									 <button type="submit" name=dosub class="btn crtbtn" id="subdo">Update password</button>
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
	    <script>
	    	 // validation password   //
		   $('#confirm_password').on('keyup', function () {
			  if ($('#password').val() == $('#confirm_password').val()) {
			    $('#message').html('Password Matched').css('color', 'green');
			    $('#subdo').attr('disabled',false); 
			  } else {
			    $('#message').html('Password Not Matching').css('color', 'red');
			   		$('#subdo').attr('disabled',true); 
			  }
			});
            /// show password
		   const togglePassword = document.querySelector('#togglePassword');
			const password = document.querySelector('#password');
			togglePassword.addEventListener('click', function (e) {
			    // toggle the type attribute
			    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
			    password.setAttribute('type', type);
			    // toggle the eye slash icon
			    this.classList.toggle('fa-eye-slash');
			}); 

			const togglePassword1 = document.querySelector('#togglePassword1');
			const password1 = document.querySelector('#confirm_password');
			togglePassword1.addEventListener('click', function (e) {
			    // toggle the type attribute
			    const type = password1.getAttribute('type') === 'password' ? 'text' : 'password';
			    password1.setAttribute('type', type);
			    // toggle the eye slash icon
			    this.classList.toggle('fa-eye-slash');
			});


		   // validation
	   	    var number = /([0-9])/;
            var alphabets = /([a-zA-Z])/;
            var special_characters = /([~,!,@,#,$,%,^,&,*,-,_,+,=,?,>,<])/;
            $('#password').on('keyup', function () {
            if ( $('#password').val().length < 8 ||  ( !$('#password').val().match(number) || !$('#password').val().match(alphabets) || !$('#password').val().match(special_characters) )) {
                $("#subdo").prop('disabled',true);
                $('#message').html('Password should have 1 special character, 1 number ,1alphabet and length should be grater than 8').css('color', 'green');
                
                }else{
                	$("#subdo").prop('disabled',false);
                	$('#message').html('').css('color', 'green');
                }
            });

	    	function showPassword() {
			  var x = $(".show").attr('type');
			 
			  if (x == "password") {
			  	var x = $(".show").attr('type','text');
			  } else {
			   	var x = $(".show").attr('type','password');

			  }
			}

			function showPassword1() {
			  var x = $(".show1").attr('type');
			
			  if (x == "password") {
			  	var x = $(".show1").attr('type','text');
			  } else {
			   	var x = $(".show1").attr('type','password');
			  }
			}
	    </script>

