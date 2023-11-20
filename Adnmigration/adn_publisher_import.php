<?php
class ViewsTable {

    protected $host;
    protected $username;
    protected $password;
    protected $dbname;
    protected $link;
    public $limit;
    public $tablename;
    public $operation;
    public $todate;
    public $fromdate;
    
    function __construct(){

        $this->host         = "192.168.0.3"; 
        $this->username     = "pads_popeyeads_web"; 
        $this->password     = "p0p3y3ads"; 
        $this->dbname       = "popeyeads_web_db_staging";
        $this->link =       mysql_connect($this->host, $this->username, $this->password) or die('Can not connect.');

        mysql_select_db($this->dbname)or die("cannot select DB");
    }


    function get_the_views(){
        /// mydsp_publisher_id coloumn , we can remove it .It is just a double check ///
       $query = "SELECT `todate` FROM `new_views` WHERE mydsp_publisher_id = '1' ORDER BY DESC LIMIT 1;";
       $query_result = mysqli_query($this->link,$query);
       $row=mysqli_fetch_assoc($query_result);
       /// set the unix time for api //
       if(count($row) == 1){
          $finalstartDate = $row[date];
          $finalendDate = date("Y-m-d H:i:s", strtotime('+30 minutes', $finalstartDate));
       }else{
          $startDate = '20220101 01:00:00';
          $endDate = '20220101 01:30:00';
          $finalstartDate = strtotime($startDate);
          $finalendDate = strtotime($endDate);
       }
        
       //// get adn data by the time spam of 30 minutes //

      $AdnResposne = $this->Adn_api_response($finalstartDate,$finalendDate);
      if(isset($AdnResposne->data->response->clicks) && !empty($AdnResposne->data->response->clicks) ){
        echo "<pre>";
        print_r($AdnResposne->data->response->clicks);
      }

    }

    function Adn_api_response($finalstartDate,$finalendDate){
        $Dataarray = array('to' => $finalendDate,'from'=> $finalstartDate); 
        $finalData = json_encode($Dataarray);
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/stats/rtb_legacy_click_logs_aligned',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>$finalData,
          CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
          ),
        ));

        $response = curl_exec($curl);
        $finalresponse = json_decode($response);
       
        return $finalresponse;
         curl_close($curl);
    }
}

$obj = new ViewsTable();
$obj->limit = @$_GET['limit'];
$obj->tablename = @$_GET['tablename'];
$obj->operation = @$_GET['operation'];

switch($obj->operation){
   case "mydspcopy" :
        $obj->get_the_views();
   break;
    case "updateADN" :
        $obj->update_the_API_data_step2();
   break;
   
   case "updateduplicatenegative" :
        $obj->update_the_Value_negative_step3();
   break;
   
}





?>