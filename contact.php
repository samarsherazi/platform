<? 
	// CHECK IF USER IS LOGGED IN OR NOT
	if(!isset($_COOKIE['PuTlogged'])) {
	    header ("Location: login.php");
	}else{
		header ("Location: account.php");
	}
$page_title = 'Contact';
$page_description = 'Feel free to send us a message for any question you may have. We will answer it in no time.';
require_once 'header.php'; 
?>


	<div style="position:relative;color:#FFFFFF;background:#3E2829 url('images/hexagon.png');padding-left:0px; padding-right:0px; padding-top:10px; padding-bottom:80px; background-image:url('images/hexagon.png');padding-top:70px;">
	<div class="container">
	<h1 itemprop="name" class="titlupagina">Contact us</h1>
	<p itemprop="description">Feel free to send us a message for any question you may have. We will answer it in no time.</p>
	</div>
	<img src="images/bottom-shape2.png" style="position:absolute;width:100%;bottom:0px;left:0px;">
	</div>


	<div style="padding-top:50px;padding-bottom:20px;">
		<div class="container">



<div class="row">
		    <div class="col-md-12">

<div class="col-md-12">							
<h1>Contact us</h1>
<hr>
</div>
							
							
<?php 
$your_email = 'tgves@yahoo.com';         //simply type your email address between the quotes
$require_full_name = 'yes';                           //if you want to receive the full name of the person who is using the page set the option to yes otherwise set it to no
$require_phone_number = 'no';                        //yes for the phone number field or no for removing it
$require_subject = 'yes';                             //yes for the subject field or no for removing the field
$email_subject = 'mydsp.yeesshh.com CONTACT FORM';           //change to any subject you desire. Must not be left blank.
$max_subject_length = '128';                           //Maximum number of characters the visitor can type in the Subject field
$max_message_length = '2048';                          //Maximum number of characters the visitor can type in the message box
$wysiwyg_editor_enabled = 'no';                      //Enable or disable the wysiwyg editor for the message textarea
function xssclean($string) {
   $string = preg_replace('/[^A-Za-z0-9\- @.+]/', '', $string); // Removes special chars.
	   return preg_replace('/ +/', ' ', $string); // Replaces multiple hyphens with single one.
}
function xsscleanhtml($string) {
	$string = strip_tags($string,'<br></br><p></p><b></b><i></i><span></span><ul></ul><ol></ol><li></li>'); //only allow safe tags within the message content
		return $string;
}

$n1 = rand(1,9);
$n2 = rand(1,9);

if(isset($_POST['dosub'])){
$docref = $_SERVER['HTTP_REFERER'];
if(!(preg_match("/yeesshh.com/i",$docref))){ die(); }

	if($require_full_name=='yes'){
		$f_name = xssclean($_REQUEST['f_name']);
		$l_name = xssclean($_REQUEST['l_name']);
		$full_name = $f_name.' '.$l_name;
	}
	$email = xssclean($_REQUEST['email']);
	if($require_phone_number=='yes'){
		$phone = xssclean($_REQUEST['phone']);
	}
	if($require_subject=='yes'){
		$subject = xssclean($_REQUEST['subject']);
	}
	$message = xsscleanhtml($_REQUEST['message']);
	$verification = (int)$_REQUEST['verification'];
	$verif = xssclean($_REQUEST['verif']);
	$verif = explode("human",$verif);
	$final_verification = $verif[0]+$verif[1];
	$error='0';	
	
	if($wysiwyg_editor_enabled=='yes') { $no_mod_needed='1'; } 
	else { 
	$message = str_replace('
','<br>',$message);
	}
	
//now the script will check whether everything has been submited properly

	if($require_full_name=='yes'){
		if($f_name=='' || strlen($f_name)<'2' || strlen($f_name)>'32'){
			$output = '<div class="alert alert-danger"><i class="fa fa-warning"></i> <b>Error!</b> The field containing your first name was not filled correctly.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
			$f_name_error = 'has-error';
			$error='1';
		}
	}	
	if($require_full_name=='yes'){
		if($l_name=='' || strlen($l_name)<'2' || strlen($l_name)>'32'){
			$output = '<div class="alert alert-danger"><i class="fa fa-warning"></i> <b>Error!</b> The field containing your last name was not filled correctly.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
			$l_name_error = 'has-error';
			$error='1';
		}
	}	
	if(!(email_is_valid($email))){
		$output = '<div class="alert alert-danger"><i class="fa fa-warning"></i> <b>Error!</b> The field containing your email address was not filled correctly.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
		$email_error = 'has-error';
		$error='1';
	}
	if($require_phone_number=='yes'){
		if($phone=='' || strlen($phone)<'5' || strlen($phone)>'20'){
			$output = '<div class="alert alert-danger"><i class="fa fa-warning"></i> <b>Error!</b> The field containing your phone number was not filled correctly.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
			$phone_error = 'has-error';
			$error='1';
		}
	}	
	if($require_subject=='yes'){
		if($subject=='' || strlen($subject)<'5' || strlen($subject)>$max_subject_length){
			$output = '<div class="alert alert-danger"><i class="fa fa-warning"></i> <b>Error!</b> The field containing your subject was not filled correctly.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
			$subject_error = 'has-error';
			$error='1';
		}
	}	
	if($message=='' || strlen($message)<'5' || strlen($message)>$max_message_length){
		$output = '<div class="alert alert-danger"><i class="fa fa-warning"></i> <b>Error!</b> The field containing your message was not filled correctly. Your message must contain anywhere between 5 and 2048 characters.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
		$message_error = 'has-error';
		$error='1';
	}
	if($verification!=$final_verification){
		$output = '<div class="alert alert-danger"><i class="fa fa-warning"></i> <b>Error!</b> The field containing the verification was not filled correctly.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
		$verification_error = 'has-error';
		$error='1';
	}



				if($error!='1'){ //if we encountered no error we proceed with the email sending process
				
					//let us proceed to composing the message you will be receiving
					$text = '<table width="100%" cellpadding=10 cellspacing=0 border=1 style="border-style:collapse;">';
					if($require_full_name=='yes') { $text .= '<tr><td style="width:30%;">Full name : </td><td><b>'.$full_name.'</b></td></tr>'; }
					$text .= '<tr><td style="width:30%;">Email address : </td><td><b>'.$email.'</b></td></tr>';
					if($require_phone_number=='yes') { $text .= '<tr><td style="width:30%;">Phone number : </td><td><b>'.$phone.'</b></td></tr>'; }
					if($require_subject=='yes') { $text .= '<tr><td style="width:30%;">Subject : </td><td><b>'.$subject.'</b></td></tr>'; }
					$text .= '<tr><td colspan=2>'.$message.'</td></tr>';
					$text .= '</table>';
					
					$sub = $email_subject;
					$headers  = 'MIME-Version: 1.0' . "\r\n";
					$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
					$headers .= 'From: myDSP<noreply@yeesshh.com>' . "\r\n" .
							    'Reply-To: '.$email.'' . "\r\n" .
							    'X-Mailer: PHP/' . phpversion();
					mail($your_email,$sub,$text,$headers);
					$output = '<div class="alert alert-success"><i class="fa fa-thumbs-o-up"></i> <b>Success!</b> Your message has been successfully sent.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
					$prevent_resubmission ='disabled';
				
				}

}

?>							
		








		
			<form role="form" data-toggle="validator" action="contact.php" method="post">

<div class="col-md-5">
				<h4>Who are we?</h4>
					<i>A few contact details about our company</i>
					<hr>
<p><i class="fa fa-briefcase fw-fw"></i>&nbsp; Our company:<br><b>Yeesshh Ltd.</b></p>
<p><i class="fa fa-phone fa-fw"></i>&nbsp;Phone:<br><b>+ 40 (728) 704 630</b>   |   <b>+40 (733) 873 421</b></p>
<p><i class="fa fa-envelope fa-fw"></i>&nbsp;General information:<br><b>info[at]yeesshh.com</b></p>
<p><i class="fa fa-envelope fa-fw"></i>&nbsp;Publishing department:<br><b>publisher[at]yeesshh.com</b></p>
<p><i class="fa fa-envelope fa-fw"></i>&nbsp;Advertising department:<br><b>advertiser[at]yeesshh.com</b></p>
<br>
							<h4>Business Hours</h4>
							<ul class="list-unstyled" style="line-height:20pt;">
								<li>
									<i class="fa fa-clock fa-fw"></i> Monday - Friday 9:00 AM to 16:00 PM ( GMT+2 )
								</li>
								<li>
									<i class="fa fa-clock fa-fw"></i> Saturday - 9:00 AM to 14:00 PM ( GMT+2 )
								</li>
								<li>
									<i class="fa fa-clock fa-fw"></i> Sunday - Closed
								</li>
							</ul>
							
</div>



			<div class="col-md-7">
			
			<div class="">
			<div>
			<div class="row">
				<div class="col-md-12">
				<h4>SEND US AN EMAIL</h4>
					<i>Fields marked with <font color="#FF0000">*</font> are required</i>
					<hr>
				</div>
			</div>
			<?=$output;?>
			<? if($require_full_name=='yes'){ ?>
				<div class="row" style="padding-bottom:10px;padding-top:10px;">
					<div class="col-md-4">
						<label><font color="#FF0000">*</font> Full name : </label>
					</div>
					<div class="col-md-4 <?=$f_name_error;?>">
						<input name="f_name" type="text" class="form-control" placeholder="First name..." required value="<?=xssclean($_REQUEST['f_name']);?>">
					</div>
					<div class="col-md-4 <?=$l_name_error;?>">
						<input name="l_name" type="text" class="form-control" placeholder="Last name..." required value="<?=xssclean($_REQUEST['l_name']);?>">
					</div>
				</div>
			<? } ?>	
				<div class="row" style="padding-bottom:10px;">
					<div class="col-md-4">
						<label><font color="#FF0000">*</font> Email address : </label>
					</div>
					<div class="col-md-8 <?=$email_error;?>">
						<input name="email" type="email" class="form-control" placeholder="Email address..." required value="<?=xssclean($_REQUEST['email']);?>">
					</div>
				</div>
			<? if($require_phone_number=='yes'){ ?>	
				<div class="row" style="padding-bottom:10px;">
					<div class="col-md-4">
						<label><font color="#FF0000">*</font> Phone number : </label>
					</div>
					<div class="col-md-8 <?=$phone_error;?>">
						<input name="phone" type="text" class="form-control" placeholder="Phone number..." required value="<?=xssclean($_REQUEST['phone']);?>">
					</div>
				</div>
			<? } ?>	
			<? if($require_subject=='yes'){ ?>
				<div class="row" style="padding-bottom:10px;">
					<div class="col-md-4">
						<label><font color="#FF0000">*</font> Subject : </label>
					</div>
					<div class="col-md-8 <?=$subject_error;?>">
						<input name="subject" type="text" class="form-control" maxlength="<?=$subject_max_length;?>" placeholder="Subject..." required value="<?=xssclean($_REQUEST['subject']);?>">
					</div>
				</div>
			<? } ?>	
				
				<div class="row" style="padding-bottom:10px;">
					<div class="col-md-4">
						<label><font color="#FF0000">*</font> Your message : </label>
					</div>
					<div class="col-md-12">
					<div class="form-group <?=$message_error;?>">
						<textarea class="form-control summernote" id="message" name="message" maxlength="<?=$message_max_length;?>" placeholder="Type your message here..." rows=10><?=xsscleanhtml($_REQUEST['message']);?></textarea>
					</div>
					</div>
				</div>
				
				<div class="row" style="padding-bottom:10px;">
					<div class="col-md-4">
						<label><font color="#FF0000">*</font> Are you human? : </label>
					</div>
					<div class="col-md-3">
						<div class="input-group <?=$verification_error;?>">
						<div class="input-group-addon"><?=$n1;?> + <?=$n2;?> =</div>
						<input name="verification" type="text" class="form-control" required>
						<input type="hidden" name="verif" value="<?=$n1;?>human<?=$n2;?>">
						</div>
					</div>
				</div>	
							
				<div class="row" style="padding-bottom:10px;">
					<div class="col-md-8">
					</div>
					<div class="col-md-4" align=right>
						<button type="submit" class="btn btn-success" <?=$prevent_resubmission;?> name="dosub"><i class="fa fa-envelope-o"></i> Send message</button>
					</div>
				</div>
			</div>
			</div>
			</form>
			
		
						
							


		    </div>
			</div>
			
			<div class="col-md-12">
			<br><br>
			</div>
			<div class="col-md-12" style="background:#f9f9f9;border:1px solid #ddd; box-shadow:0px 0px 5px #ebebeb; border-radius:5px;padding:10px 20px 20px 20px; background: -webkit-linear-gradient(#f9f9f9, #fff); background: -o-linear-gradient(#f9f9f9, #fff); background: -moz-linear-gradient(#f9f9f9, #fff); background: linear-gradient(#f9f9f9, #fff);">
						<h4><i class="fa fa-external-link fa-fw"></i> Learn more</h4>
						<hr style="margin-top:5px; margin-bottom:5px;">
						<a href="regulation.php" class="btn col-md-2"><h4 style="line-height:15px;">Regulation<br><small style="font-size:9pt;">Do's and Don'ts</small></h4></a>
						<a href="tos.php" class="btn col-md-2 ins-menu"><h4 style="line-height:15px;">Terms of Service<br><small style="font-size:9pt;">and user agreement</small></h4></a>
						<a href="privacy.php" class="btn col-md-2 ins-menu"><h4 style="line-height:15px;">Privacy Policy<br><small style="font-size:9pt;">confidentiality matters</small></h4></a>
						<a href="live_rates.php" class="btn col-md-2 ins-menu"><h4 style="line-height:15px;">Live rates<br><small style="font-size:9pt;">eCPMs in real time</small></h4></a>
						<!--<a href="latest_payments.php" class="btn col-md-2 ins-menu"><h4 style="line-height:15px;">Latest payments<br><small style="font-size:9pt;">who got paid recently</small></h4></a>-->
						<a href="contact.php" class="btn col-md-2 ins-menu"><h4 style="line-height:15px;">Contact<br><small style="font-size:9pt;">get in touch</small></h4></a>
			</div>
			<div class="col-md-12">
			<br><br>
			</div>
			
			
		</div>
	</div>





<? require_once 'footer.php'; ?>