<?php 
    header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: POST");
	header("Access-Control-Max-Age: 3600");
	header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

    if(!isset($_GET['_token']) || empty($_GET['_token']) || base64_encode($_GET['_token']) != "bGQlaGExIGFAaGEzZCVoZGEz" || strlen($_GET['_token']) != 18)
    {
        echo json_encode(['status'=>400, 'message'=>'Unauthorized Token access', 'data'=>array()]); die;
    }

	include_once '../classes/dbclass_migrationfile.php';
	$dbclass = new DBClass();
	$connection = $dbclass->getConnection();
    $active = 'Active';
	$sql = "SELECT `id`,`email` FROM `users` WHERE `status`='$active'";

    $info = $connection->query($sql); 

	if ($info->num_rows > 0) {
        $campaign = array();
        while($data = $info->fetch_assoc())
        {
            $campaign[] = ['id'=>$data['id'],'email'=>$data['email']];
        }
	    $response = new stdClass; 
        $response->status = 200;
        $response->message = "Data Retrieved Successfully";
        $response->data = $campaign;
        echo json_encode($response); exit;
	} else {
	 	$response = new stdClass;
        $response->status = 400;
        $response->message = "Unauthorized Token access.";
        $response->data = array();
        echo json_encode($response); exit;
	}
?>