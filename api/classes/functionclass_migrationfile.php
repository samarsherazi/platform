<?php
class FunctionClass {

    private $connection;
    public  $response;

    
    // GET DB CONNECTION
    public function __construct($connection){
        $this->connection = $connection;
    }

    public function validateData($value){
        if(!$value){
            $response= new stdClass;
            $response->status  = 400;
            $response->message = "Please enter all the required fields.";
            $response->data    = array();

            echo json_encode($response); exit;
        }
    }

    // FUNCTION TO CHECK CAMPAIGN ID IS VALID IN DATABASE 
    public function validateCampaign($id,$username){

        $sql      = "SELECT * FROM `campaigns_migrate` WHERE `id`='$id' AND `username` = '$username' ";
        $result   = $this->connection->query($sql);
        $campaign = $result->fetch_assoc();
        
        if($campaign['id']){
            return $campaign;
        }else{
            $response = new stdClass;
            $response->status  = 400;
            $response->message = "Please enter valid campaign id and username.";
            $response->data    = array();

            echo json_encode($response); exit;
   
        }            

    }


    public function validate_url($url) {

        $path = parse_url($url, PHP_URL_PATH);
        $encoded_path = array_map('urlencode', explode('/', $path));
        $url = str_replace($path, implode('/', $encoded_path), $url);

        if(!filter_var($url, FILTER_VALIDATE_URL)){

            $response = new stdClass;
            $response->status  = 400;
            $response->message = "Please enter valid URL.";
            $response->data    = array();

            echo json_encode($response); exit;
        }
    }

}
?>