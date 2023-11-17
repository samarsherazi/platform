<?php

	// ini_set('display_errors', 1);
	// ini_set('display_startup_errors', 1);
	// error_reporting(E_ALL);



	header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: GET");
	header("Access-Control-Max-Age: 3600");
	header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
	include_once '../../classes/dbclass_migrationfile.php';
    include_once '../functions_migrationfile.php';
    error_reporting(0);
	ini_set('display_errors', 0);
	// ini_set('display_errors', 1);
	// ini_set('display_startup_errors', 1);
	// error_reporting(E_ALL);


	$dbclass = new DBClass();

	// print_r($_GET['dateFrom']);exit;
	$connection = $dbclass->getConnection();
 	$advertiserId = $connection->real_escape_string($_GET['advertiserId']);
 	// $campaignId = $connection->real_escape_string($_GET['campaignId']);


	 // print_r($daterangeclause);exit;

 	$api_key = @$_SERVER['HTTP_API_KEY'];

 	if(!$advertiserId){
 		$advertiserId = advIdByToken($api_key);
 	}
	
 	///////////////////////////////////////////////////////////////////////
	 //$response->data    = array();
    if(AuthenticateRequest($advertiserId,@$api_key) )
    {

    	$userssql = "SELECT * FROM `users` WHERE `id` = '$advertiserId'";
    	$result   = $connection->query($userssql);
        $records = $result->fetch_object();

        if($records){

        	$campsql = "SELECT `id`,`title`,`status` FROM `campaigns` WHERE `username` = '$records->username'";
        	// echo $campsql;exit;
        	$campresult   = $connection->query($campsql);
        	$campigns = array();
        	while ( $row = $campresult->fetch_object()) {

        		
        		$row->advertiserId = $advertiserId;
        		$campigns[] =  $row;

        	}

        	if($campigns){
	    		$response = new stdClass;
				$response->status  = 200;
				$response->message = "Campaigns fetched successfully.";
				$response->data = $campigns;
	    	}else{
	    		$response = new stdClass;
				$response->status  = 200;
				$response->message = "No data available.";
				$response->data = array();
	    	}
    	}else {

        	$response = new stdClass;
			$response->status  = 100;
			$response->message = "Advertiser not found in records";
	   
	    }

    	
    }
    else {
        $response = new stdClass;
		$response->status  = 100;
		$response->message = "Authentication error!";
    }
	echo json_encode($response); exit;
	?>