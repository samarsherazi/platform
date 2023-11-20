<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
ini_set('max_execution_time', 300);
error_reporting(E_ALL);
class RemoteMigartion {
    protected $host;
    protected $username;
    protected $password;
    protected $dbname;
    protected $link;
    public $limit;
    public $tablename;
    public $operation;
    
    function __construct(){
        $this->host         = "192.168.0.3"; 
        $this->username     = "pads_popeyeads_web"; 
        $this->password     = "p0p3y3ads"; 
        $this->dbname       = "popeyeads_web_db";
        //$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db_staging";
                $this->link = mysqli_connect($this->host , $this->username, $this->password  , $this->dbname )or die('Can not connect.'); 
    }

        public function Seperate_adn_coloumn(){
        $adndata = $this->AdnApi();
        $AdnPublishersIDs  = $adndata->publishers;
        /// Mydsp id array from the adn //
        $existingmydsppublishersID  = array();
        echo "ADN PUBLISHERS IDS";
         echo "<pre>";
        print_r($AdnPublishersIDs);

        foreach($AdnPublishersIDs as $key=>$val){
            $existingmydsppublishersID[] =  $key;
        }
        $query      = "SELECT id FROM `publishers_migrate` Where `update_done` IS NULL and `mydsp_publisher_id` IS NOT NULL";
        $allMydpsids    = [];
        $query_result   = mysqli_query($this->link,$query);
        while($data     =mysqli_fetch_assoc($query_result))
            {
                if (!in_array($data['id'], $existingmydsppublishersID)){
                    $allMydpsids[] = $data['id'];
                }
            }
        echo "mydsp IDS NOT present in ADN API";    
        echo "<pre>";
        print_r($allMydpsids);
         $i=0;
        foreach($AdnPublishersIDs as $key=>$val){
       
             $query =  "UPDATE `publishers_migrate` SET `adn_publisher_id` =".$val.",`update_done` = 1 WHERE id =".$key." AND `update_done` IS NULL";
             $updateDataPublisher = mysqli_query($this->link,$query);
             $i++;
        } 
        echo $i;   
    }

    
    
    public function update_publishers_table(){
        $adndata           = $this->AdnApi();
        $AdnPublishersIDs  = $adndata->publishers;
    
        /// Mydsp id array from the adn //
         $existingmydsppublishersID  = array();
         foreach($AdnPublishersIDs as $key=>$val){
            $existingmydsppublishersID[] =  $key;
         }

    /// publishers  , which are not in adn api //
    // $query      = "SELECT id FROM `publishers_migrat` Where `update_done` IS NULL";
    $query      = "SELECT id FROM `publishers_migrate` Where `update_done` IS NULL and `mydsp_publisher_id` IS NOT NULL";
        $allMydpsids    = [];
        $query_result   = mysqli_query($this->link,$query);
        while($data     =mysqli_fetch_assoc($query_result))
            {
                if (!in_array($data['id'], $existingmydsppublishersID)){
                    $allMydpsids[] = $data['id'];
                }
            }
      
            echo "<pre>";
            print_r($allMydpsids);
       if(count($allMydpsids) > 0){
            foreach($allMydpsids as $val ){
                if($val > 0 ){
                     echo "here";
                    $val1 =  trim($val," ");
                    // $sql = "UPDATE `publishers_migrat` SET `id` = -1* ".$val1.",`update_done` = 1 WHERE `id` = ".$val1." AND `update_done` IS NULL";
                    $sql = "UPDATE `publishers_migrate` SET `id` = -1* ".$val1.",`update_done` = 1 WHERE `id` = ".$val1." AND `update_done` IS NULL";
                    echo "<br>";
                     $query_result1 = mysqli_query($this->link,$sql);
               }
            }   
        }
      
    ///  update the publishers table ///

        $i=0;
        foreach($AdnPublishersIDs as $key=>$val){
            echo "<br>";
            // echo $query =  "UPDATE `publishers_migrat` SET `id` =".$val.",`update_done` = 1 WHERE id =".$key." AND `update_done` IS NULL";
            echo $query =  "UPDATE `publishers_migrate` SET `id` =".$val.",`update_done` = 1 WHERE id =".$key." AND `update_done` IS NULL";
             $updateDataPublisher = mysqli_query($this->link,$query);
             $i++;
        }   
        echo "update publishers_migrate";

    }



    
//postback_migrate
function update_postback(){
    $adndata           = $this->AdnApi();
    $AdnPublishersIDs  = $adndata->publishers;
    /// Mydsp id array from the adn //
     $existingmydsppublishersID  = array();
     foreach($AdnPublishersIDs as $key=>$val){
        $existingmydsppublishersID[] =  $key;
     }

/// campaigns  , which are not in adn api //
    $query      = "SELECT id,publisher_id FROM `postback_migrate` where `update_done_pub` IS NULL and `mydsp_publisher_id` IS NOT NULL";       
    $query_result   = mysqli_query($this->link,$query);
    $allMydpsids1    = [];
    while($data     =mysqli_fetch_assoc($query_result))
        {
            //echo $data['publisher_id'];
           if ( (!in_array($data['publisher_id'], $existingmydsppublishersID) ) AND ($data['publisher_id'] != '')){
                $id = $data['id'];
                $allMydpsids1[$id] = $data['publisher_id'];
            }
        }
        echo "<pre>";
    print_r($allMydpsids1);

    if(count($allMydpsids1) > 0){
       
        foreach($allMydpsids1 as $key1 => $val1 ){
             if($val > 0 ){
           echo $sql = "UPDATE `postback_migrate` SET `publisher_id` = -1* `publisher_id` ,`update_done_pub` = 1 WHERE `publisher_id` = ".$val1." AND `update_done_pub` IS NULL";
            $query_result1 = mysqli_query($this->link,$sql);
    
            }   
        }
     
    }

    $i=0;
    foreach($AdnPublishersIDs as $key=>$val){
      echo $query =  "UPDATE `postback_migrate` SET `publisher_id` =".$val.",`update_done_pub` = 1 WHERE publisher_id =".$key." AND `update_done_pub` IS NULL";
        $updateDataPublisher = mysqli_query($this->link,$query);
        $i++;
  
    }   
    echo "update postback_migrate";

} 

    /////   campaign publisher table update //
    function update_publisher_categories(){
        $adndata           = $this->AdnApi();
        $AdnPublishersIDs  = $adndata->publishers;
        /// Mydsp id array from the adn //
         $existingmydsppublishersID  = array();
         foreach($AdnPublishersIDs as $key=>$val){
            $existingmydsppublishersID[] =  $key;
         }

    /// campaigns  , which are not in adn api //
        $query      = "SELECT id,publiser_id FROM `publisher_categories_migrate` Where `update_done` IS NULL and `mydsp_publisher_id` IS NOT NULL";       
        $query_result   = mysqli_query($this->link,$query);
        $allMydpsids1    = [];
        while($data     =mysqli_fetch_assoc($query_result))
            {
                //echo $data['publisher_id'];
               if ( (!in_array($data['publiser_id'], $existingmydsppublishersID) ) AND ($data['publiser_id'] != '')){
                    $id = $data['id'];
                    $allMydpsids1[$id] = $data['publiser_id'];
                }
            }
            echo "<pre>";
        print_r($allMydpsids1);

        if(count($allMydpsids1) > 0){
           
            foreach($allMydpsids1 as $key1 => $val1 ){
                 if($val > 0 ){
               echo $sql = "UPDATE `publisher_categories_migrate` SET `publiser_id` = -1* `publiser_id` ,`update_done` = 1 WHERE `publiser_id` = ".$val1." AND `update_done` IS NULL";
                $query_result1 = mysqli_query($this->link,$sql);
        
                }   
            }
         
        }

        $i=0;
        foreach($AdnPublishersIDs as $key=>$val){
          echo $query =  "UPDATE `publisher_categories_migrate` SET `publiser_id` =".$val.",`update_done` = 1 WHERE publiser_id =".$key." AND `update_done` IS NULL";
            $updateDataPublisher = mysqli_query($this->link,$query);
            $i++;
      
        }   
        echo "update publisher_categories_migrate";

    } 

    //update_views_track

    function update_views_track(){
        $adndata           = $this->AdnApi();
        $AdnPublishersIDs  = $adndata->publishers;
        /// Mydsp id array from the adn //
         $existingmydsppublishersID  = array();
         foreach($AdnPublishersIDs as $key=>$val){
            $existingmydsppublishersID[] =  $key;
         }

    /// campaigns  , which are not in adn api //
        $query      = "SELECT id,publisher FROM `views_track_migrate` Where `update_done` IS NULL and `mydsp_publisher_id` IS NOT NULL";       
        $query_result   = mysqli_query($this->link,$query);
        $allMydpsids1    = [];
        while($data     =mysqli_fetch_assoc($query_result))
            {
                //echo $data['publisher_id'];
               if ( (!in_array($data['publisher'], $existingmydsppublishersID) ) AND ($data['publisher'] != '')){
                    $id = $data['id'];
                    $allMydpsids1[$id] = $data['publisher'];
                }
            }
            echo "<pre>";
        print_r($allMydpsids1);

        if(count($allMydpsids1) > 0){
           
            foreach($allMydpsids1 as $key1 => $val1 ){
                 if($val > 0 ){
               echo $sql = "UPDATE `views_track_migrate` SET `publisher` = -1* `publisher` ,`update_done` = 1 WHERE `publisher` = ".$val1." AND `update_done` IS NULL";
                $query_result1 = mysqli_query($this->link,$sql);
        
                }   
            }
         
        }

        $i=0;
        foreach($AdnPublishersIDs as $key=>$val){
          echo $query =  "UPDATE `views_track_migrate` SET `publisher` =".$val.",`update_done` = 1 WHERE publisher =".$key." AND `update_done` IS NULL";
            $updateDataPublisher = mysqli_query($this->link,$query);
            $i++;
      
        }   
        echo "update views_track_migrate";

    } 


     //update_views_check

     function update_views_check(){
        $adndata           = $this->AdnApi();
        $AdnPublishersIDs  = $adndata->publishers;
        /// Mydsp id array from the adn //
         $existingmydsppublishersID  = array();
         foreach($AdnPublishersIDs as $key=>$val){
            $existingmydsppublishersID[] =  $key;
         }

    /// campaigns  , which are not in adn api //
        $query      = "SELECT id,publisher FROM `views_check_migrate` Where `update_done` IS NULL and `mydsp_publisher_id` IS NOT NULL";       
        $query_result   = mysqli_query($this->link,$query);
        $allMydpsids1    = [];
        while($data     =mysqli_fetch_assoc($query_result))
            {
                //echo $data['publisher_id'];
               if ( (!in_array($data['publisher'], $existingmydsppublishersID) ) AND ($data['publisher'] != '')){
                    $id = $data['id'];
                    $allMydpsids1[$id] = $data['publisher'];
                }
            }
            echo "<pre>";
        print_r($allMydpsids1);

        if(count($allMydpsids1) > 0){
           
            foreach($allMydpsids1 as $key1 => $val1 ){
                 if($val > 0 ){
               echo $sql = "UPDATE `views_check_migrate` SET `publisher` = -1* `publisher` ,`update_done` = 1 WHERE `publisher` = ".$val1." AND `update_done` IS NULL";
                $query_result1 = mysqli_query($this->link,$sql);
        
                }   
            }
         
        }

        $i=0;
        foreach($AdnPublishersIDs as $key=>$val){
          echo $query =  "UPDATE `views_check_migrate` SET `publisher` =".$val.",`update_done` = 1 WHERE publisher =".$key." AND `update_done` IS NULL";
            $updateDataPublisher = mysqli_query($this->link,$query);
            $i++;
      
        }   
        echo "update views_check_migrate";

    } 
    /////  ampaign_publisher_subids           //////

     function update_campaign_publisher_subids(){
        $adndata           = $this->AdnApi();
        $AdnPublishersIDs  = $adndata->publishers;
        /// Mydsp id array from the adn //
         $existingmydsppublishersID  = array();
         foreach($AdnPublishersIDs as $key=>$val){
            $existingmydsppublishersID[] =  $key;
         }
        
    /// campaigns  , which are not in adn api //
        $query      = "SELECT id,publisher_id FROM `campaign_publisher_subids_migrate` WHERE (publisher_id != '*' OR publisher_id != '') AND update_done_pub IS NULL and `mydsp_publisher_id` IS NOT NULL";
       
        $query_result   = mysqli_query($this->link,$query);
        $allMydpsids1    = [];
        while($data     =mysqli_fetch_assoc($query_result))
            {
                //echo $data['publisher_id'];
               if ( (!in_array($data['publisher_id'], $existingmydsppublishersID) ) AND ($data['publisher_id'] != '')){
                    $id = $data['id'];
                    $allMydpsids1[$id] = $data['publisher_id'];
                }
            }
            echo "<pre>";
            print_r($allMydpsids1);
        

        if(count($allMydpsids1) > 0){
  
            foreach($allMydpsids1 as $key1 => $val1 ){
   

               $sql = "UPDATE `campaign_publisher_subids_migrate` SET `publisher_id` = -1* `publisher_id` ,`update_done_pub` = 1 WHERE `publisher_id` = ".$val1." AND  `publisher_id` != '*' AND `update_done_pub` IS NULL";
               $query_result1 = mysqli_query($this->link,$sql);
            }   
        }
        $i=0;
        foreach($AdnPublishersIDs as $key=>$val){
        echo $query =  "UPDATE `campaign_publisher_subids_migrate` SET `publisher_id` =".$val.",`update_done_pub` = 1 WHERE publisher_id =".$key." AND `update_done_pub` IS NULL";
             $updateDataPublisher = mysqli_query($this->link,$query);
            $i++;
      
        }   
        echo "update campaign_publisher_subids_migrate";

     } 

     function AdnApi(){
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/stats/rtb_admin_data?req=legacy_id',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $data = json_decode($response);
        return $data;
    }

}

$obj = new RemoteMigartion();
@$table = @$_GET[table];

// campaigns table//
switch ($table) {
    case 'publishers':
        $obj->update_publishers_table();
        break;  
    case 'publisher_categories':
        $obj->update_publisher_categories();
        break;
    case 'postback':
        $obj->update_postback();
        break;
    case 'campaign_publisher_subids':
        $obj->update_campaign_publisher_subids();
        break;    
    case 'views_track':
        $obj->update_views_track();
        break;    
    case 'views_check':
        $obj->update_views_check();
        break;  
    default:
        // code...
        break;
}
    









?>