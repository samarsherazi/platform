<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST,GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
include_once '../classes/dbclass_migrationfile.php';
$dbclass = new DBClass();
$connection = $dbclass->getConnection();
error_reporting(0);
$tokenCheck = $_GET['token'];

$advertiser_id = $_GET['advertiser_id'];
$fetc_data = Fetch_data_from_advertiser($tokenCheck, $advertiser_id, $connection);
// echo "<pre>"; print_r($fetc_data
echo json_encode($fetc_data);
function Fetch_data_from_advertiser($tokenCheck, $advertiser_id, $connection) {
    if (empty($tokenCheck)) {
        $data_arr['status'] = 'User Doesnot Access';
        $data_arr['code'] = '403';
    } else {
        if (empty($advertiser_id)) {
            $data_arr['status'] = 'Please Enter the Advertiser id';
            $data_arr['code'] = '3000';
        } else {
            //Check the token istrue or not
            if ($tokenCheck != '354654hjghjgfh') {
                $data_arr['status'] = 'Unauthorized Token ';
                $data_arr['code'] = '401';
            } else {
                $data_arr['status'] = 'Success';
                $data_arr['code'] = '200';
                try {
                    $query = "select * from `campaign_auto_approved` where advertiser_id = $advertiser_id";
                    $result = $connection->query($query);
                    if ($result->num_rows > 0) {
                        $data_arr['data'][] = $result->fetch_assoc();
                    } else {
                        $data_arr['data'][] = "";
                    }
                }
                catch(Exception $e) {
                    $data_arr['status'] = 'Internal Server Error';
                    $data_arr['code'] = '500';
                }
            }
        }
    }
    return $data_arr;
}
?>