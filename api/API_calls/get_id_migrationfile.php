<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

	header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: POST");
	header("Access-Control-Max-Age: 3600");
	header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
	include_once '../classes/dbclass_migrationfile.php';
    include_once 'functions_migrationfile.php';
	$dbclass = new DBClass();
	$connection = $dbclass->getConnection();
    $auth_key_verify=AuthenticateKey($_SERVER['HTTP_KEY']);
    $response=array();
    if($auth_key_verify==true)
    {
        if(!(isset($_POST['id'])))
        {
        	$response = new stdClass;
			$response->status  = 404;
			$response->message = "Id not found";
        }
        if(!(isset($_POST['platform'])))
        {
        	$response = new stdClass;
			$response->status  = 404;
			$response->message = "Platform not found";
        }
        if((isset($_POST['id']))&&(isset($_POST['platform'])))
        {
            $ID=$_POST['id'];
            $Platform=$_POST['platform'];
            $user_data=GetDspId($ID,$Platform);
            if($user_data==false)
            {
                $response = new stdClass;
                $response->status  = 404;
                $response->message = "Platform_Id not found";
            }
            else{
                $response = new stdClass;
                $response->status  = 200;
                $response->data = $user_data['platform_user_id'];
            }
        }
        echo json_encode($response);
        exit;
    }
    else{
        $response = new stdClass;
        $response->status  = 404;
        $response->message = "Authentication failed";
        echo json_encode($response);
        exit;
    }
    
    
 	
	?>