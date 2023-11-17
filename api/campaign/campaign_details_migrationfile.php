<?php 
    header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: POST");
	header("Access-Control-Max-Age: 3600");
	header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

    if(!isset($_GET['_token']) || empty($_GET['_token']) || base64_encode($_GET['_token']) != "bGQlaGExIGFAaGEzZCVoZGEz" && strlen($_GET['_token']) != 18)
    {
        echo json_encode(['status'=>400, 'message'=>'Unauthorized Token access', 'data'=>array()]); die;
    }
    if(!isset($_GET['id']) || empty($_GET['id']))
    {
        echo json_encode(['status'=>400, 'message'=>'Unauthorized User found', 'data'=>array()]); die;
    }

	include_once '../classes/dbclass_migrationfile.php';
	$dbclass = new DBClass();
	$connection = $dbclass->getConnection();

    $active = 'Active';
    $id = mysqli_real_escape_string($connection,$_GET['id']);        

	$sql1 = "SELECT `id`,`username` FROM `users` WHERE `status`= '$active' and `id`='$id'";

    $info1 = $connection->query($sql1); 

	if ($info1->num_rows > 0) {
        $data1 = $info1->fetch_assoc();
        $username = $data1['username'];
            
        $sql2 = "SELECT `id`,`url` FROM `campaigns_migrate` WHERE `status`= '$active' and `username`='$username'";
        $info2 = $connection->query($sql2);

        if ($info2->num_rows > 0) {
            $campaign = array();
            while($data2 = $info2->fetch_assoc())
            {
                $campaign[] = ['id'=>$data2['id'],'url'=>$data2['url']];
            }
            $response = new stdClass; 
            $response->status = 200;
            $response->message = "Data Retrieved Successfully";
            $response->data = $campaign;
        } else {
            $response = new stdClass;
            $response->status = 400;
            $response->message = "Data Not Found.";
            $response->data = array();
        }
        echo json_encode($response); exit;
	} else {
	 	$response = new stdClass;
        $response->status = 400;
        $response->message = "Unauthorized User access.";
        $response->data = array();
        echo json_encode($response); exit;
	}
?>