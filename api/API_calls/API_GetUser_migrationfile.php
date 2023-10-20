<?php
	header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: POST");
	header("Access-Control-Max-Age: 3600");
	header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
	include_once '../classes/dbclass_migrationfile.php';
    include_once 'functions_migrationfile.php';
	$dbclass = new DBClass();
	$connection = $dbclass->getConnection();
 	$data = json_decode(file_get_contents("php://input")); //print_r($data);
 	$UserID = $connection->real_escape_string($data->User);
	$KEY = $connection->real_escape_string($data->KEY);
    $EMAIL=filter_var($data->Email, FILTER_SANITIZE_EMAIL);
 	///////////////////////////////////////////////////////////////////////
	 //$response->data    = array();
    if(AuthenticateRequest($UserID,$KEY))
    {
	    $response = new stdClass;
		$response->status  = 200;
		$response->message = "success";
        $user_data=GetUserData($EMAIL);
        if($user_data==false)
        $response->data=0;
        else 
        $response->data=$user_data;
    }
    else {
        $response = new stdClass;
		$response->status  = 100;
		$response->message = "Authentication error!";
    }
	echo json_encode($response); exit;
	?>