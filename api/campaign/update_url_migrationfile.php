<?php

	header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: POST");
	header("Access-Control-Max-Age: 3600");
	header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

	include_once '../classes/dbclass_migrationfile.php';
	$dbclass = new DBClass();
	$connection = $dbclass->getConnection();
 
	include_once '../classes/functionclass_migrationfile.php';
	$functions= new FunctionClass($connection);


	$data = json_decode(file_get_contents("php://input"));

	$cid = $connection->real_escape_string($data->cid); 
	$url = $connection->real_escape_string($data->url);
	$username = $connection->real_escape_string($data->username);
	$status = 'Pending'; 
	$dateTime = date('Y-m-d H:i:s');
	

	$functions->validateData($cid);
	$functions->validateData($url);
	$functions->validateData($username);
	$functions->validate_url($url);

	$campaign = $functions->validateCampaign($cid,$username); 

	$previous_status = $campaign['status'];

	$sql = "UPDATE `campaigns_migrate` SET `url`='$url',`status`='$status',  `previous_status` = '".$previous_status."' WHERE `id`='$cid'";

	if ($connection->query($sql) === TRUE) {
	    
	    $response = new stdClass;
        $response->status  = 200;
        $response->message = "You have successfully modified your campaign.<br>We will review the new URL and reactivate the campaign as soon as we possible.";
        $response->data    = array();

        echo json_encode($response); exit;
	} else {
	 	
	 	$response = new stdClass;
        $response->status  = 400;
        $response->message = "Unable to update record.";
        $response->data    = array();

        echo json_encode($response); exit;
	    // echo "Error updating record: " . $conn->error;
	}

?>