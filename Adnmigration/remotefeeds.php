<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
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

   

    public function feeds_inserted_data(){

          

         $adndata           = $this->AdnApi();
         $AdnPublishersIDs  = $adndata->remote_feeds;

        /// Mydsp id array from the adn //
         $existingmydspRemoteID  = array();
         foreach($AdnPublishersIDs as $key=>$val){
            $existingmydspRemoteID[] =  $key;
         }

        $query      = "SELECT id FROM `remote_feeds_adn` ";
        $allMydpsids    = [];
        $query_result   = mysqli_query($this->link,$query);
        while($data     =mysqli_fetch_assoc($query_result))
            {
                if (!in_array($data['id'], $existingmydspRemoteID)){
                    $allMydpsids[] = $data['id'];
                }
            }
            /* Delete the ids which are not present in the adn api */
        if(count($allMydpsids) > 0){

            $i=0;
            foreach($allMydpsids as $val ){
                $sql = "DELETE FROM `remote_feeds_adn` WHERE `id` = ".$val." AND `update_done` IS NULL";
                $query_result1 = mysqli_query($this->link,$sql);
            }   
         
        }

        /* Update the primary id in remotefeed */
        if(count($AdnPublishersIDs) > 0){
              $j= 1;
            foreach($AdnPublishersIDs as $key=>$val){
              
                $query =  "UPDATE `remote_feeds_adn` SET `id` =".$val.",`update_done` = 1 WHERE id =".$key." AND `update_done` IS NULL";
                //"UPDATE `remote_feeds` SET `publisher` = (-1)*publisher,`adn_migration` = 3 WHERE id IN ($array_ids)";
                $updateDataPublisher = mysqli_query($this->link,$query);
  
                $j++;
            }
            echo "<br>";
            echo $j. " rcords are updaed"; 

            // raseting thedata //
             $query1      = "SELECT MAX(id) as mid FROM `remote_feeds_adn`";
             $query_result1   = mysqli_query($this->link,$query1);
             $data1 = mysqli_fetch_assoc($query_result1);
                echo "<pre>";
                print_r($data1);
            $lastid =$data1['mid'];
            echo $sql1 = "ALTER TABLE `remote_feeds_adn` AUTO_INCREMENT = ".$lastid ;
            $gereset = mysqli_query($this->link,$sql1);
            echo "done";


        }

    }

   /*  public function feeds_inserted_on_campaign_table(){

          

         $adndata           = $this->AdnApi();
         $AdnPublishersIDs  = $adndata->remote_feeds;

        /// Mydsp id array from the adn //
         $existingmydspRemoteID  = array();
         foreach($AdnPublishersIDs as $key=>$val){
            $existingmydspRemoteID[] =  $key;
         }

        $query      = "SELECT id FROM `campaigns_adn`";
        $allMydpsids    = [];
        $query_result   = mysqli_query($this->link,$query);
        while($data     =mysqli_fetch_assoc($query_result))
            {
                if (!in_array($data['id'], $existingmydspRemoteID)){
                    $allMydpsids[] = $data['id'];
                }
            }
            /* Delete the ids which are not present in the adn api */
       /* if(count($allMydpsids) > 0){

            $i=0;
            foreach($allMydpsids as $val ){
                $sql = "DELETE FROM `campaigns_adn` WHERE `id` = ".$val." AND `update_done` IS NULL";
                $query_result1 = mysqli_query($this->link,$sql);
            }   
         
        }
*/
        /* Update the primary id in remotefeed */
       /*   if(count($AdnPublishersIDs) > 0){
              $j= 1;
            foreach($AdnPublishersIDs as $key=>$val){
              
                $query =  "UPDATE `campaigns_adn` SET `id` =".$val.",`update_done` = 1 WHERE id =".$key." AND `update_done` IS NULL";
                //"UPDATE `remote_feeds` SET `publisher` = (-1)*publisher,`adn_migration` = 3 WHERE id IN ($array_ids)";
                $updateDataPublisher = mysqli_query($this->link,$query);
  
                $j++;
            }
            echo "<br>";
            echo $j. " rcords are updaed"; 
        }

    }*/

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
$obj->feeds_inserted_data();
//$obj->feeds_inserted_on_campaign_table();









?>