<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST,GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
include_once '../classes/dbclass_migrationfile.php';
$dbclass = new DBClass();
$connection = $dbclass->getConnection();
error_reporting(0); 

$error = 0;

$reponse = new StdClass;
/// Request SHould be post type//
if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $data = json_decode(file_get_contents("php://input"));
  if(isset($data)){
    // check the number of the  parameters // 
    $paramertsCheck = checkTheParameters($data);
    if($paramertsCheck == 1){
      $error = 1;
      $response->status = "error";
      $response->code = '403';
      $response->message = 'only these (platformType,token,id) Are allowed in POST';
      echo json_encode($response);
      exit;
    
    } else if($paramertsCheck == 2){
      $error = 1;
      $response->status = "error";
      $response->code = '403';
      $response->message = 'All these paramerts are (platformType,token,id) required';
      echo json_encode($response);
      exit;
    }
  //// validations check ///

    if($data->id){
      $id1 = $data->id;
      $id = trim($id1);
      $integerCheck = idvalidation($id);
      if($integerCheck == '0'){
        $error = 1;
        $response->status = "error";
        $response->code = '401';
        $response->message = 'id parameter should be inetger';
        echo json_encode($response);
        exit;
      }
    } 

    if($data->platformType){
      $platformtype = trim($data->platformType);
      $platCheck = platformTypevalidation($platformtype);
      if($platCheck == '0'){
        $error = 1;
        $response->status = "error";
        $response->code = '401';
        $response->message = 'Only Four platforms(ERK,MYDSP,YSH,ADN) are allowed in platformType in the capital letters';
        echo json_encode($response);
        exit;
      }
    }

    /// token check ///

    if($data->token){
      $tokenCheck = tokenvalidation($data->token);
      if($tokenCheck == '0'){
        $error = 1;
        $response->status = "error";
        $response->code = '403';
        $response->message = 'Unauthorized Token';
        echo json_encode($response);
        exit;
      }
    }

    if(isset($data->platformType) && isset($data->id) && $error == 0 ){
      $platType = trim($data->platformType);
      $id= trim($data->id);
      if($platType == 'MYDSP'){
        $query = "select `mydsp_user_id` from `user_platform_mapping` Where `mydsp_user_id` =".$data->id." LIMIT 1";  
        } else if($platType == 'ERK'){
          $query = "select `mydsp_user_id` from `user_platform_mapping` Where `platform_name` = 'eureekkaa' AND `platform_user_id` =".$id." LIMIT 1";
        } else if($platType == 'ADN') {
           $query = "select `mydsp_user_id` from `user_platform_mapping` Where `platform_name` = 'adn' AND `platform_user_id` =".$id." LIMIT 1"; 
        }else {
          $query = "select `mydsp_user_id` from `user_platform_mapping` Where `platform_name` = 'my.yeesshh' AND `platform_user_id` =".$id." LIMIT 1";
        }
        $result = $connection->query($query);
          $testuser = $result->fetch_object();
          if($testuser){
            $sql = "select `platform_name`,`platform_user_id` from `user_platform_mapping` Where `mydsp_user_id` =".$testuser->mydsp_user_id." group by platform_name";
            $result1 = $connection->query($sql);
            $finalarray = array(
                              array(
                                  'id' => $testuser->mydsp_user_id,
                                  'platform' => 'MYDSP'
                                   )
                                );
            while ($row = $result1->fetch_assoc()) { 
              if( $row['platform_name'] == 'my.yeesshh' ){
                  $Ysharray = array (
                                      "id" => $row['platform_user_id'],
                                      'platform' => 'YSH' 
                                    );
                  $finalarray[] = $Ysharray;

              }        
              if( $row['platform_name'] == 'eureekkaa' ){
                $ERKarray = array (
                                      "id" => $row['platform_user_id'],
                                      'platform' => 'ERK' 
                                    );
                  $finalarray[] = $ERKarray;

              } 
              if( $row['platform_name'] == 'adn' ){
                $ERKarray = array (
                                      "id" => $row['platform_user_id'],
                                      'platform' => 'ADN' 
                                    );
                  $finalarray[] = $ERKarray;

              } 
            }
            $error = 1;
            $response->status = "Success";
            $response->code = '200';
            $response->data = $finalarray;  
            echo json_encode($response);
            exit;
          }else{
            $error = 1;
            $response->status = "error";
            $response->code = '401';
            $response->message = 'No user find this platformtype and id';  
            echo json_encode($response);
            exit;
          }
    }else{
      $error = 1;
      $response->status = "error";
      $response->code = '403';
      $response->message = 'Unknown error';
      echo json_encode($response);
      exit;
    }
    ///// ends the fetc operation //////
  }else{
      $error = 1;
      $response->status = "error";
      $response->code = '403';
      $response->message = 'Requset parameters are required';
      echo json_encode($response);
      exit;
  }
}else{
  $response->status = "error";
  $response->code = '403';
  $response->message = 'API supports only the POST method';
  echo json_encode($response);
}
//// token check ////

function tokenvalidation($token){
  $tokenArray = array("354654hjghjgfh");
  if(!in_array($token,$tokenArray)){
        return 0;
  }else{
    return 1;
  }
}

/// Validation for the id feild ///

function idvalidation($id){
  if (filter_var($id, FILTER_VALIDATE_INT)) {
     return 1;
  } else {
    return 0;
  }
}

//// validation  for the Platform type ///////
function platformTypevalidation($plattype){
  $platformarray = array("ERK","MYDSP","YSH","ADN");
  if(!in_array($plattype,$platformarray)){
        return 0;
  }else{
    return 1;
  }
}
/// cheking the Request filds code and key values ///
function checkTheParameters($data){
  $parametersArray = array('platformType','token','id');
  $count = 0;
  foreach ($data as $key => $value) {
    if(!in_array($key,$parametersArray)){
        return 1;
    }
    $count++;          
  } 
  //// only thrree parameters needed ///
   if($count != 3){
     return 2;
   }
}


?>