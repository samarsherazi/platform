<?php
// ini_set('display_errors', 1);
	// ini_set('display_startup_errors', 1);
	// error_reporting(E_ALL);
    error_reporting(0);
	ini_set('display_errors', 0);
     

    header("Access-Control-Allow-Origin: *");
	header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: POST");
	header("Access-Control-Max-Age: 3600");
	// header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers");
	header("Access-Control-Allow-Headers: Origin");
	// header('Access-Control-Allow-Origin: https://www.yeesshh.com')
	include_once '../../classes/dbclass.php';
    include_once '../functions.php';
    $cutomcookiename = "customcookie";

///   whats validation  //
function WhattappCheck($PhoneNumber){

     $myfile = fopen("logs/".date('Ymd')."_phonevalidation.log", "a");
            fwrite($myfile, "Phone number :---");
           
            fwrite($myfile, print_r($PhoneNumber,true));
           



		  $postarray = array(
		    "api-key" => "GpWXY35ic56iSWrQ7iIC5NgUpYjnc09Gq8rxHAc3uEM986sJ",
		    "user-id"=> "yeesshh",
		    "number"=> "$PhoneNumber"
		  );
		  $postdata = json_encode($postarray);

		$curl = curl_init();

		curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://neutrinoapi.net/phone-validate',
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'POST',
		  CURLOPT_POSTFIELDS =>$postdata,
		  CURLOPT_HTTPHEADER => array(
		    'Content-Type: application/json'
		  ),
		));

	$response = curl_exec($curl);
	$response1 = json_decode($response);
	$error = 'api-error';
	$erromsg = 'api-error-msg';
	$apierro = @$response1->$error;
	$apierromessage = @$response1->$erromsg;

	fwrite($myfile, "Response : ----------------------------------\n\r");
	 fwrite($myfile, print_r($response1,true));
	 fwrite($myfile, "\n\r");
	 fwrite($myfile, "#######################################################Validation phone number ENDS HERE #######################################################\n\r");
	 fclose($myfile);

	if($response1->valid == 1 && $response1->type == 'mobile'){
	      $success = array(
	        'message' => 'success',
	        'status' => '1'
	        );
	        return json_encode($success);
	    }else if(@$response1->valid == "" && !isset($apierromessage)) {
	/*       $text = "  Hello,<br>

	        <p>PhoneNumber: ".$PhoneNumber." is not validating because of exceed api limit or the ip banned <br><br>
	        Error: 
	        ";

	    $headers  = 'MIME-Version: 1.0' . "\r\n";
	    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	    $headers .= 'From: mydsp.yeesshh.com<noreply@yeesshh.com>' . "\r\n" .
	                'Reply-To: noreply@yeesshh.com' . "\r\n" .
	                'X-Mailer: PHP/' . phpversion();
	    mail('surinder.secureweb@gmail.com','Phone Validation Failed',$text,$headers);



	*/
	        $failure = array(
	        'message' => 'failure',
	        'status' => '0'
	        );
	        return json_encode($failure);
	      }else if(isset($apierromessage)) {
	      $text = "  Hello,<br>

	        <p>PhoneNumber: ".$PhoneNumber." is not validating because of  api error<br><br>
	        Error: 
	        ".$apierromessage;

	    $headers  = 'MIME-Version: 1.0' . "\r\n";
	    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	    $headers .= 'From: mydsp.yeesshh.com<noreply@yeesshh.com>' . "\r\n" .
	                'Reply-To: noreply@yeesshh.com' . "\r\n" .
	                'X-Mailer: PHP/' . phpversion();
	    mail('fabricio@yeesshh.com','Phone Validation Failed',$text,$headers);



	        $failure = array(
	        'message' => 'failure',
	        'status' => '1'
	        );
	        return json_encode($failure);
	    }
	curl_close($curl); 
}


	$checkImValidateStatus = 0;
    function check_imtype($imType, $imNickName){
		if($imType == 'Skype'){
			if (!preg_match('/^[a-z][a-z0-9\.,-_]{5,31}$/i', $imNickName)) {
				return 1;	
			}
		}else if($imType == 'Facebook'){
			if (!preg_match('/^[a-z\d.]{5,}$/i', $imNickName)) {
				return 1;
			}
		}else if($imType == 'Telegram'){
			if (!preg_match('/.*\B(?=\w{2,32}\b)[a-zA-Z0-9@+]+(?:_[a-zA-Z0-9@+])*.*/', $imNickName)) {
			
				return 1;
			}	
		}else if($imType == 'WhatsApp'){
			/*if (!preg_match('/^[+]?[1-9 ][0-9 ]{8,30}$/', $imNickName)) {
				return 1;
			}*/
			
			$phonecheck = WhattappCheck($imNickName);
			$phonecheckfinal = json_decode($phonecheck);
			//print_r($phonecheckfinal);die();
		    if( $phonecheckfinal->status == 0){
		        return 1;
		    }
		}else{
			return 0;
		}
	}

	
	//ini_set('display_errors', 1);
	//ini_set('display_startup_errors', 1);
	//error_reporting(E_ALL);

	function safe_string($value){
		$search = array("\\",  "\x00", "\n",  "\r",  "'",  '"', "\x1a");
		$replace = array("\\\\","\\0","\\n", "\\r", "\'", '\"', "\\Z");

		return str_replace($search, $replace, $value);
	}

	function email_validation($str) { 
	    return (!preg_match( 
	"^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,6})$^", $str)) 
	        ? FALSE : TRUE; 
	} 

	function email_validation_yop($str){
	$domain = explode('@', $str);
	if( $domain['1'] == 'yopmail.com'){
		return 0;
	}else{
		return 1;
	}
	}

	$dbclass = new DBClass();
	$connection = $dbclass->getConnection();

	
	$errors = new stdClass;
	$errors->status  = 100;
	$errors->message  = array();
	$data=$_POST;


	if($data)
	{
	$error = 0;
	if($data['reg_username'])
	{
	$username=htmlspecialchars($data['reg_username']);
	$userssql = "SELECT * FROM `users` WHERE `username`='$username'";
	$result   = $connection->query($userssql);
	$testuser = $result->fetch_object();
		if($testuser)
		{
			$error = 1; 		 
		  $errors->message[] = '<div class="alert alert-warning">This username is already taken.</div>';
		}

		if($username=='') { $errors->message[] = '<div class="alert alert-warning"> Username can not be left blank</div>'; 
		$error = 1; 
		}
		$usernameCheck = preg_match("/^([\p{L}a-zA-Z0-9\_#-+]*)$/i",$username);
		if(!$usernameCheck) { $errors->message[] = '<div class="alert alert-warning">Username must not contain accented characters.</div>'; 
		$error = 1; 
		}

		if ( preg_match('/\s/',$username) ) { $errors->message[].= '<div class="alert alert-warning"> Space not allowed</div>'; 
		$error = 1; 
	    }



		if(strlen($username)>'32' && $error!='1'){ 
			$error = 1;
			$errors->message[].= '<div class="alert alert-warning"> Username must be between 5 and 32 characters</div>'; 
	     }
			if(strlen($username)<'5' && $error!='1'){
				$error = 1;
			 $errors->message[].= '<div class="alert alert-warning">Username must be between 5 and 32 characters</div>'; 
		}
		
		 if(strlen($username)>'32' && $error!='1'){
		 	$error = 1;
		  $errors->message[].= '<div class="alert alert-warning">Username must be between 5 and 32 characters</div>'; }
			if(strlen($username)<'5' && $error!='1'){ $errors->message[].= '<div class="alert alert-warning">Username must be between 5 and 32 characters</div>'; 
		}
		if($error == 0 ){ 
	 	$response = new stdClass;
			$response->status  = 201;
			$response->message = "NO error";
			echo json_encode($response);
			  }else{
			 	echo json_encode($errors);
		      }
		      exit;
			}
     /// password ///

	if($data['password2'] || $data['password1']  )
	{
		 $error = 0;
		$username=htmlspecialchars($data['reg_username1'],ENT_QUOTES);

		$password=safe_string($data['password2']);
		$password1=safe_string($data['password1']);

		$uppercase = preg_match('@[A-Z]@', $password1);
		$lowercase = preg_match('@[a-z]@', $password1);
		$number    = preg_match('@[0-9]@', $password1);
		$specialChars = preg_match('@[^\w]@', $password1);

	
		if(strlen($password1)>'32' && $error!='1'){ 
			 $error = 1;
			 $errors->errorFrom =  1;
			$errors->message[].= '<p class="error">Password must be between 8 and 32 characters</p>'; 
		}
		if(strlen($password1)<'5' && $error!='1'){ 
			 $error = 1;
			  $errors->errorFrom =  1;
				$errors->message[].= '<p class="error"> Password must be between 8 and 32 characters</p>';
				 }
		if(!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password1) < 8 && $error!='1') {
                 $error = 1;
                  $errors->errorFrom =  1;
			     $errors->message[].= '<p class="error"> Password should be at least 8 characters in length and should include at least one upper case letter, one number, and one special character.</p>';
		}


			if($password1 == '' && $error!='1') {
				 $error = 1;
				  $errors->errorFrom =  1;
			    $errors->message[].= '<p class="error">Password can not be left blank</div>'; 
			}
			
              


			$usernameExp = explode(' ', (preg_replace('/[^A-Za-z0-9 -]+/', ' ', $username)));

			$Firstname = strtolower($usernameExp[0]);
			$lastname = strtolower($usernameExp[1]);

			$passwordCheckForUsername = strtolower(preg_replace('/[^A-Za-z0-9 -]+/', ' ', $password1));
			if (stripos($passwordCheckForUsername,$Firstname) !== false || stripos($passwordCheckForUsername,$lastname) !== false) {
				  $error = 1;
				  $errors->errorFrom =  1;
			     $errors->message[] = '<p class="error"> Password can not contain Username or email.</p>';
			}

		

		if( (isset($data['password2'])) && (!empty($data['password2'])) ){
		  

		   if( $password1 != $password ){
                $error = 1;
                $error = 1;
				$errors->errorFrom =  2;
			    $errors->message[].= '<p class="error">Password and confirm password should be same.</p>';
            }

            if($password1 == ''){
		  	 $error = 1;
             $error = 1;
		     $errors->errorFrom =  1;
			 $errors->message[].= '<p class="error">Password Feild can not be blank .</p>';
		  } 

        }		
			if($error == 0 ){ 
	 	    $response = new stdClass;
			$response->status  = 201;
			$response->message = "NO error";
			echo json_encode($response);
			  }else{
			 	echo json_encode($errors);
		      }
		      exit;
	}
	
	////     email   ///
	if($data['email'])
	{
		 $error = 0;
		$errors = new stdClass;
		$errors->status  = 100;
		$errors->message  = array();
        $email =htmlspecialchars($data['email']);

	   if((!(email_validation($email))) && $error!='1') { 
	   		$errors->message[] = '<div class="alert alert-warning">Invalid email address</div>'; 
	   		$error = 1;
	   	}

		if(((email_validation_yop($data['email']) == '0' )) && $error!='1') { $errors->message[] = '<div class="alert alert-warning"> Yopmail.com email accounts are not allowed </div>'; 
		$error = 1;

    }


			
	$usersemailsql = "SELECT * FROM `users` WHERE `email`='$email'";
	$result   = $connection->query($usersemailsql);
	$testemail = $result->fetch_object();
	if($testemail->id != '') { $errors->message[] = '<div class="alert alert-warning"> There is an account already registered with this email address.</div>';
	$error = 1;
	 }
	 if($error == 0 ){ 
	 	$response = new stdClass;
	$response->status  = 201;
	$response->message = "NO error";
	echo json_encode($response);
	exit;
	  }else{
	 	echo json_encode($errors);
      }
      exit;
      
   }
	
	if($data['im_id'])
	{	
		$error=0;
	$im_type = htmlspecialchars($data['messenger'],ENT_QUOTES);
	  $checkImValidateStatus = check_imtype($im_type,$data['im_id']);
	  if($checkImValidateStatus == '1' && $error!='1' && $im_type == 'Skype')  { 
				$error='1'; 
				$errors->message[] = '<div class="alert alert-warning">The nickname entered is not valid, it must be between 6 - 32 characters, start with a letter .</div>';
			}
				
				
			if($checkImValidateStatus == '1'  && $error!='1' && $im_type == 'Facebook') { 
				$error='1'; 
				$errors->message[] = '<div class="alert alert-warning"><h4></h4> The nickname entered is not valid, it must be at least 5 characters long and only letters, numbers, dots ("."). </div>';
			}	
				
				
			if($checkImValidateStatus == '1'  && $error!='1' && $im_type == 'Telegram') { 
				$error='1'; 
				$errors->message[] = '<div class="alert alert-warning">The nickname entered is not valid, please enter letters, numbers, underscores ("_") and Special chrater </div>';
			}	
				
				
			if($checkImValidateStatus == '1'  && $error!='1' && $im_type == 'WhatsApp') { 
				$error='1'; 
				$errors->message[] = '<div class="alert alert-warning">The phone number entered is not valid, please enter a valid phone number.</div>';
			}	
           
	}
	if($error == 1 ){
	echo json_encode($errors); exit;
	}
	else
	{
	$response = new stdClass;
	$response->status  = 201;
	$response->message = "NO error";
	echo json_encode($response); exit;
	}
	
	}
	
	?>
