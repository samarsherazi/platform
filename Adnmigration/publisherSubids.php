<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
class PublisherMigartion {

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
        // $this->dbname       = "popeyeads_web_db_staging";
        //$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db_staging";
		$this->link = mysqli_connect($this->host , $this->username, $this->password  , $this->dbname )or die('Can not connect.'); 
    }

    function campaign_publisher_data(){
    /*  get the all publisher data
     */
		$query = "SELECT * FROM `campaign_publisher`";
        $query_result = mysqli_query($this->link,$query);
        $values ="";
        // inserted_from, campaign_id,publisher_id,publisher_subid,bid_adjustment,date_created,date_updated
         $j =0;
        while($row=mysqli_fetch_assoc($query_result)){
            
           // $j+= $j+1;
            $values.= "("; 
            $values.= "'oldcampaign',"; 
            $values.= "'"."$row[campaign_id]"."'".",";
            $values.= "'"."$row[publisher_id]"."'".",";
            $values.= "'*' ,"; 
            $values.= "'"."$row[bid_adjustment]"."'".",";
            $values.= "'"."$row[date_created]"."'".",";
            $values.= "'"."$row[date_updated]"."'"."";
            $values.= "),";
         $j++;
        }
       
        //echo $values;
        return $finalvaluesForInsertion = substr_replace($values ,"", -1);
       
    }

    public function campaign_inserted_data(){
      //  $this->campaign_publisher_delete();
        $values = $this->campaign_publisher_data();
    
         $sql = "DELETE FROM `campaign_publisher_subids12345` WHERE `inserted_from` = 'oldcampaign'";
          $query_result1 = mysqli_query($this->link,$sql);

         $query = 'INSERT INTO campaign_publisher_subids12345 (`inserted_from`,`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`)VALUES'.$values.' ON DUPLICATE KEY UPDATE `inserted_from` = "oldcampaign"';
      
        echo $query_result = mysqli_query($this->link,$query);
        echo "inserted";
    }

  /*  public function campaign_publisher_delete(){
         //$sql = "DELETE FROM `campaign_publisher_subids` WHERE `inserted_from` = 'oldcampaign'";
          ///$query_result1 = mysqli_query($this->link,$sql);
        $query = "SELECT * FROM `campaign_publisher` WHERE publisher_id = '*' AND bid_adjustment = 100 group by campaign_id";
        $query_result = mysqli_query($this->link,$query);
        $values ="";
        // inserted_from, campaign_id,publisher_id,publisher_subid,bid_adjustment,date_created,date_updated
         $j =0;
        while($row=mysqli_fetch_assoc($query_result)){



        }
        echo "here";
        exit;
    }*/
}

$obj = new PublisherMigartion();
$obj->campaign_inserted_data();









?>