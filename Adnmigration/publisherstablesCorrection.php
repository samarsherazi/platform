<?php //live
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
    public function update_publishers_table(){
        $adndata = $this->AdnApi();
        $AdnPublishersIDs  = $adndata->publishers;
        $existingmydsppublishersID  = array();
        foreach($AdnPublishersIDs as $key=>$val){
            $existingmydsppublishersID[] =  $key;
        }


       
        $sql = "SELECT * FROM `views_total_reimport_correct` Where migration_done IS NULL";
        $allMydpsids    = [];
        $viewsData =  mysqli_query($this->link,$sql);
        while($data=mysqli_fetch_assoc($viewsData))
        {
            
               if (!in_array($data['publisher'], $existingmydsppublishersID)){
                    $allMydpsids[$data['id']] = $data['publisher'];
                }
        }
        

           echo "<pre>";
        print_r($allMydpsids);

        
        if(count($allMydpsids) > 0){

            foreach($allMydpsids as $keys => $val ){
             $val1 =  trim($val," ");
             if($val1 > 0){
                  echo $val1;
                   echo "<br>";
                  echo $sql =  "UPDATE `views_total_reimport_correct` SET `publisher` = '-1'* `publisher`, `migration_done` = 1  WHERE id =".$keys." AND migration_done IS NULL";
                    echo "<br>";
                  $viewsData =  mysqli_query($this->link,$sql);
                 }
            }   

         
        }
        /// update `views_total_reimport_correct` SET migration_done = 1 WHERE publisher = 0  update the migration_done for the  0 publihser//

         $i=0;
        foreach($AdnPublishersIDs as $key=>$val){
      
         $query =  "UPDATE `views_total_reimport_correct` SET `publisher` =".$val." ,`migration_done` = 1 WHERE publisher =".$key." AND `migration_done` IS NULL ";
          
        $updateDataPublisher =  mysqli_query($this->link,$query);
            $i++;
        } 
        echo "update publishers";

        echo $i;

    }


     public function update_campaigns_table(){
        $adndata = $this->AdnApi();
        $AdnPublishersIDs  = $adndata->remote_feeds;
        $existingmydsppublishersID  = array();
        foreach($AdnPublishersIDs as $key=>$val){
            $existingmydsppublishersID[] =  $key;
        }


       
        $sql = "SELECT * FROM `views_total_reimport_correct` Where migration_done_camp IS NULL";
        $allMydpsids    = [];
        $viewsData =  mysqli_query($this->link,$sql);
        while($data=mysqli_fetch_assoc($viewsData))
        {    
               if (!in_array($data['campaign'], $existingmydsppublishersID)){
                    $allMydpsids[$data['id']] = $data['campaign'];
                }
        }
        if(count($allMydpsids) > 0){

            foreach($allMydpsids as $keys => $val ){
             $val1 =  trim($val," ");
             if($val1 > 0){
                  echo $val1;
                  
                  echo $sql =  "UPDATE `views_total_reimport_correct` SET `campaign` = '-1'* `campaign`, `migration_done_camp` = 1  WHERE id =".$keys." AND migration_done_camp IS NULL";
                    echo "<br>";
                  $viewsData =  mysqli_query($this->link,$sql);
                 }
            }   

         
        }
        /// update `views_total_reimport_correct` SET migration_done = 1 WHERE publisher = 0  update the migration_done for the  0 publihser//

         $i=0;
        foreach($AdnPublishersIDs as $key=>$val){
      
        $query =  "UPDATE `views_total_reimport_correct` SET `campaign` =".$val." ,`migration_done_camp` = 1 WHERE campaign =".$key." AND `migration_done_camp` IS NULL ";
        $updateDataPublisher =  mysqli_query($this->link,$query);
            $i++;
        } 
        echo "update campigns";

        echo $i;

    }


        /////   campaign_domains table update //
   

 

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
    case 'campaigns':
       $obj->update_campaigns_table();
        break;    
            
    default:
        // code...
        break;
}
    









?>