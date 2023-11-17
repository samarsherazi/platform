

<?php
class ViewsTable {

    protected $host;
    protected $username;
    protected $password;
    protected $dbname;
    protected $link;

    
    function __construct(){

        $this->host         = "192.168.0.3"; 
        $this->username     = "pads_popeyeads_web"; 
        $this->password     = "p0p3y3ads"; 
        $this->dbname       = "popeyeads_web_db_staging";
        $this->link =       mysql_connect($this->host, $this->username, $this->password) or die('Can not connect.');

        mysql_select_db($this->dbname)or die("cannot select DB");

    }

    function update_the_mydsp_coloumn_step1(){
    /*  update mydsp cloumn and adn migration coloumn  */
        $limit         = @$_GET['limit'];
        $subquery      = "SELECT id FROM ( SELECT id FROM `views_total_light1` WHERE `adn_migration` IS NULL  LIMIT $limit) tmp";
        $array_ids     = [];
        $query_result  = mysql_query($subquery);
        while($data    =mysql_fetch_assoc($query_result))
            {
                 $array_ids[] = $data['id'];
            }  
         echo $array_ids = implode(',',$array_ids);
          echo "<br>";
         echo $query = "UPDATE `views_total_light1` SET `mydsp_publisher_id` = `publisher`,`adn_migration`= 1 WHERE id IN ($array_ids)";
       echo  $query_result = mysql_query($query);
        echo "First STEP Updated";
    }


    function update_the_API_data_step2(){
    /*  update mydsp cloumn and adn migration coloumn 
        date coloumn need to remove the unique key 

     */
        $adndata           = $this->AdnApi();
        $AdnPublishersIDs  = $adndata->publishers;
        foreach($AdnPublishersIDs as $key=>$val){
            $limit       = @$_GET['limit'];
            $subquery    = "SELECT id FROM ( SELECT id FROM `views_total_light1` WHERE `adn_migration` =1 AND `mydsp_publisher_id` = '$key' LIMIT $limit) tmp";
            $array_ids      = [];
            $query_result   = mysql_query($subquery);
            while($data     =mysql_fetch_assoc($query_result))
                {
                    $array_ids[] = $data['id'];
                }  
              
            echo $array_ids           = implode(',',$array_ids);
            if($array_ids){
                $query = "UPDATE `views_total_light1` SET `publisher` = '$val',`adn_migration`= 2 WHERE id IN ($array_ids)";
                $query_result = mysql_query($query);
            }
            //echo "Second STEP Updated";
        }
        echo "updated";
    }


    function update_the_Value_negative_step3(){
    /*  update mydsp cloumn and adn migration coloumn  */
        //$adndata = $this->AdnApi();
            $limit       = @$_GET['limit'];
            $subquery       = "SELECT id FROM ( SELECT id FROM `views_total_light1` WHERE `adn_migration` = 1  LIMIT $limit) tmp";
            $array_ids      = [];
            $query_result   = mysql_query($subquery);
            while($data =mysql_fetch_assoc($query_result))
                {
                    $array_ids[] = $data['id'];
                }  
            $array_ids = implode(',',$array_ids);
            echo "<br>";
            echo $query = "UPDATE `views_total_light1` SET `publisher` = (-1)*publisher,`adn_migration` = 3 WHERE id IN ($array_ids)";
           // echo $updateDataPublisher = mysql_query($query);
               echo "<br>";
            echo "FInal updation";
       
    }

    function countDataInViewsTotal(){
        $count_query = "SELECT COUNT(*) as total FROM `views_advertiser` WHERE `publisher` = `mydsp_publisher_id`";
        $count_query_result = mysql_query($count_query);
        $data = mysql_fetch_assoc($count_query_result);
        return $data["total"];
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

$result = new ViewsTable();
$limit         = @$_GET['limit'];
//$test2 = $result->update_the_mydsp_coloumn_step1();
$test = $result->update_the_Value_negative_step3();
echo $test;



?>