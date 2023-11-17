<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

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
    $ID=filter_var($data->ID, FILTER_SANITIZE_NUMBER_INT);
 	///////////////////////////////////////////////////////////////////////
	 //$response->data    = array();
    if(AuthenticateRequest($UserID,$KEY))
    {

    	$adnID=filter_var($data->adnID, FILTER_SANITIZE_NUMBER_INT);
        $sql="SELECT * FROM user_platform_mapping_migrate as user_platform_mapping  WHERE platform_user_id = '$adnID' AND platform_name = 'adn'";
        $result   = $connection->query($sql);
        $records = $result->fetch_assoc();

        if(count($records)>0){
        	$response = new stdClass;
			$response->status  = 200;
			$response->data = $records;
         	
        }
        else{
        	$response = new stdClass;
			$response->status  = 100;
			$response->message = "NO USER FOUND WITH THIS ID!";
        }
    }
    else {
        $response = new stdClass;
		$response->status  = 100;
		$response->message = "Authentication error!";
    }
	echo json_encode($response); exit;
	?>

