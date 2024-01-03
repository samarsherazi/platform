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
 	$campaignId = $connection->real_escape_string($_GET['campaignId']);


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
    	if($records->money <= 0){
    		 $response = new stdClass;
			$response->status  = 200;
			$response->message = "Funds are not availiable.";
    	}

    	


    	$campsql = "SELECT * FROM `campaigns` WHERE `id` = '$campaignId' AND `username` = '$records->username' ";
    	$result   = $connection->query($campsql);
        $campResult = $result->fetch_object();

        if($campResult){
        	 if($campResult->status  == 'Pending'){
	    		$response = new stdClass;
				$response->status  = 200;
				$response->message = "Error, this campaign cannot Start due to it being Pending to be validated.";
	    	} else if($campResult->status  == 'Out of funds'){
	    		$response = new stdClass;
				$response->status  = 200;
				$response->message = "Error, this campaign cannot Start due to it being Out of funds.";
	    	}else if($campResult->daily_limit_cross == 1){
	    		 $response = new stdClass;
				$response->status  = 200;
				$response->message = "Error, this campaign cannot Start due to it's daily capping has been reached.";
	    	}else if($campResult->status  == 'Daily Budget Cap Reached'){
	    		$response = new stdClass;
				$response->status  = 200;
				$response->message = "Error, this campaign cannot Start due Daily Budget Cap Reached.";
	    	}else if($campResult->status  == 'Daily Impression Cap Reached'){
	    		$response = new stdClass;
				$response->status  = 200;
				$response->message = "Error, this campaign cannot Start due to Daily Impression Cap Reached.";
	    	}else if($campResult->status  == 'Advertiser Budget Reached'){
	    		$response = new stdClass;
				$response->status  = 200;
				$response->message = "Error, this campaign cannot Start due to Advertiser Budget Reached";
	    	}else if($campResult->status  == 'Campaign Budget Reached'){
	    		$response = new stdClass;
				$response->status  = 200;
				$response->message = "Error, this campaign cannot Start due to Campaign Budget Reached";
	    	}else if($campResult->status  == 'Active'){
	    		$response = new stdClass;
				$response->status  = 200;
				$response->message = "This Campaign is already active.";
	    	}else{
		    	$campsql = "UPDATE `campaigns`  SET `status`= 'Active' WHERE `id` = '$campaignId' ";
		    	$result   = $connection->query($campsql);

		    	$response = new stdClass;
				$response->status  = 200;
				$response->message = "Campaign started successfully.";
			}


    	}else{
    		$response = new stdClass;
			$response->status  = 200;
			$response->message = "Campaign does not Exist.";
    	}    
    }
    else {
        $response = new stdClass;
		$response->status  = 100;
		$response->message = "Authentication error!";
    }
	echo json_encode($response); exit;
	?>