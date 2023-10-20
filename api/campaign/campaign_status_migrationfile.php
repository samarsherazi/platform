<?php 
    header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: POST");
	header("Access-Control-Max-Age: 3600");
	header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

    if(!isset($_GET['_token']) || empty($_GET['_token']) || base64_encode($_GET['_token']) != "bGQlaGExIGFAaGEzZCVoZGEz" && strlen($_GET['_token']) != 18)
    {
        echo json_encode(['status'=>400, 'message'=>'Unauthorized Token access', 'data'=>array()]); die;
    }
    if(!isset($_GET['cid']) || empty($_GET['cid']))
    {
        echo json_encode(['status'=>400, 'message'=>'Unauthorized Campaign', 'data'=>array()]); die;
    }
    if(!isset($_GET['aid']) || empty($_GET['aid']))
    {
        echo json_encode(['status'=>400, 'message'=>'Unauthorized User found', 'data'=>array()]); die;
    }

	include_once '../classes/dbclass_migrationfile.php';
	$dbclass = new DBClass();
	$connection = $dbclass->getConnection();

    $active = 'Active';
    $denied = 'Denied';
    $cid = mysqli_real_escape_string($connection,$_GET['cid']);        
    $aid = mysqli_real_escape_string($connection,$_GET['aid']);        

	$sql1 = "SELECT campaigns.id FROM campaigns_migrate as campaigns inner join users ON users.username=campaigns.username where users.id='$aid' and campaigns.id='$cid' and campaigns.status='$active'";
    $info1 = $connection->query($sql1); 

	if ($info1->num_rows > 0) {
        $data1 = $info1->fetch_assoc();
        $sql2 = "UPDATE `campaigns_migrate` SET `status`= '$denied' WHERE `id`='$cid'"; 
        $info2 = $connection->query($sql2);
        if($info2 == true)
        {
            $response = new stdClass; 
            $response->status = 200;
            $response->message = "Status Changed Successfully";
            $response->data = array();
            echo json_encode($response); exit;
        } else {
            $response = new stdClass;
            $response->status = 400;
            $response->message = "You don't have permission to Change status.";
            $response->data = array();
            echo json_encode($response); exit;
        }
	} else {
	 	$response = new stdClass;
        $response->status = 400;
        $response->message = "Unauthorized User access.";
        $response->data = array();
        echo json_encode($response); exit;
	}
?>