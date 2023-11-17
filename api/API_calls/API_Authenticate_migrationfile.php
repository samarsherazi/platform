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
 	///////////////////////////////////////////////////////////////////////
	 //$response->data    = array();
    if(AuthenticateRequest($UserID,$KEY))
    {

	    $response = new stdClass;
		$response->status  = 200;
		$response->message = "You have successfully modified your campaign.<br>We will review the new URL and reactivate the campaign as soon as we possible.";


    }
    else {
        $response = new stdClass;
		$response->status  = 100;
		$response->message = "Authentication error!";
    }
	echo json_encode($response); exit;
	?>