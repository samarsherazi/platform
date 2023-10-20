<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST,GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
include_once '../classes/dbclass.php';
$dbclass = new DBClass();
$connection = $dbclass->getConnection();
error_reporting(0);
$rawData = file_get_contents("php://input");
file_put_contents('json_file.txt', $rawData);
$json_decode  = json_decode($rawData);
$fetc_data = Fetch_data_from_advertiser($json_decode , $connection);
echo json_encode($fetc_data);
function Fetch_data_from_advertiser($json_decode , $connection) {
    $tokenCheck = $json_decode->token;
    $advertiser_id = $json_decode->advertiser_id;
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
                         while($row =$result->fetch_assoc()) {
                          $resp[] = $row;
                         }
                        $data_arr['data']= $resp;
                    } else {
                        $data_arr['data'] = "";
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