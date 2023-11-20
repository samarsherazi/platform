<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

ini_set('max_execution_time', 450);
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

    public function get_campaign_live()
    {
        echo $query = "SELECT `mydsp_Campaign_id` FROM `campaigns_migrate` where `mydsp_Campaign_id` is not null order by `created` desc limit 1";
        $query_result   = mysqli_query($this->link,$query);
        if (mysqli_num_rows($query_result)>0)
        {
            print_r(mysqli_num_rows($query_result));
            while($data     =mysqli_fetch_assoc($query_result))
            {
                $lastid[]=$data['mydsp_Campaign_id'];
            }

            print_r($lastid);
        
            foreach($lastid as $val ){
            echo $queryselect = "SELECT * FROM `campaigns` WHERE `id`>$val";
            $queryselect_result   = mysqli_query($this->link,$queryselect);
            if (mysqli_num_rows($queryselect_result)>0)
            {
            while($row=mysqli_fetch_assoc($queryselect_result))
                {
                    $querylive="INSERT INTO `campaigns_migrate`(`id`, `username`, `title`, `url`, `country`, `category`, `browser`, `os`, `origin`, `keyword`, `cpm`, `budget`, `blocked`, `status`, `imp`, `allowed`, `today_spent`, `today_spent_adn`, `daily_limit`, `cc_blocked`, `domain_targeted`, `adult_content`, `allow_adult`, `backup`, `start_date`, `end_date`, `delivery_speed`, `frequency_value`, `frequency_interval`, `dayparting`, `devices`, `devicebrand`, `connectiontype`, `mobilecarrier`, `subids`, `publishertargeting`, `subidtargeting`, `daily_budget_limit`, `today_impressions`, `synched`, `blacklisting`, `cloaking`, `last_budget_applied`, `previous_status`, `campaign_date_created`, `daily_limit_cross`, `advertiser_limit_cross`, `publishertargeting_all`, `last_user_edit`, `last_user_ip`, `migration_done`, `campaign_budget`, `last_updated`, `total_budget`, `created`) VALUES ";
                    $querylive.="('$row[id]','$row[username]','$row[title]','$row[url]','$row[country]','$row[category]','$row[browser]','$row[os]','$row[origin]','$row[keyword]','$row[cpm]','$row[budget]','$row[blocked]','$row[status]','$row[imp]','$row[allowed]','$row[today_spent]','$row[today_spent_adn]','$row[daily_limit]','$row[cc_blocked]','$row[domain_targeted]','$row[adult_content]','$row[allow_adult]','$row[backup]','$row[start_date]','$row[end_date]','$row[delivery_speed]','$row[frequency_value]','$row[frequency_interval]','$row[dayparting]','$row[devices]','$row[devicebrand]','$row[connectiontype]','$row[mobilecarrier]','$row[subids]','$row[publishertargeting]','$row[subidtargeting]','$row[daily_budget_limit]','$row[today_impressions]','$row[synched]','$row[blacklisting]','$row[cloaking]','$row[last_budget_applied]','$row[previous_status]','$row[campaign_date_created]','$row[daily_limit_cross]','$row[advertiser_limit_cross]','$row[publishertargeting_all]','$row[last_user_edit]','$row[last_user_ip]','$row[migration_done]','$row[campaign_budget]','$row[last_updated]','$row[total_budget]','$row[created]')";
                    $querylive_result   = mysqli_query($this->link,$querylive);
                    echo $queryupdate="UPDATE `campaigns_migrate` SET `mydsp_Campaign_id`=`id` WHERE `id`>$val";
                    $queryupdate_result   = mysqli_query($this->link,$queryupdate);
                }
            }
            }
        }
    }

    public function update_campaign_table(){
        $adndata           = $this->AdnApi();
        $AdnCampaignsIDs  = $adndata->campaigns;

        /// Mydsp id array from the adn //
         $existingmydspRemoteID  = array();

         foreach($AdnCampaignsIDs as $key=>$val){
            $existingmydspRemoteID[] =  $key;
         }

    /// campaigns  , which are not in adn api //
        $query      = "SELECT id FROM `campaigns_migrate` Where `update_done` IS NULL and `mydsp_Campaign_id` IS NOT NULL";
        $allMydpsids    = [];
        $query_result   = mysqli_query($this->link,$query);
        while($data     =mysqli_fetch_assoc($query_result))
            {
                if (!in_array($data['id'], $existingmydspRemoteID)){
                    $allMydpsids[] = $data['id'];
                }
            }


        print_r($allMydpsids);

            
        if(count($allMydpsids) > 0){
            foreach($allMydpsids as $val ){
                if($val != '0'){

                   echo $sql = "UPDATE `campaigns_migrate` SET `id` = -1* ".$val.",`update_done` = 1 WHERE `id` = ".$val." AND `update_done` IS NULL";
               

                //$sql = "Update `campaigns` WHERE `id` = ".$val." AND `update_done` IS NULL";
                   $query_result1 = mysqli_query($this->link,$sql);
                }
            }   
        }

    ///  update the campaigns table ///

        $i=0;

        foreach($AdnCampaignsIDs as $key=>$val){
             if($key != '0'){
                $query =  "UPDATE `campaigns_migrate` SET `id` =".$val.",`update_done` = 1 WHERE id =".$key." AND `update_done` IS NULL";
                echo $query =  "UPDATE `campaigns_migrate` SET `id` =".$val.",`update_done` = 1 WHERE id =".$key." AND `update_done` IS NULL";
             $updateDataPublisher = mysqli_query($this->link,$query);
            $i++;
           }
        }   
        echo "update camapigns";

    }

    //get campaign_domains data from live for updation
    public function get_campaign_domains_live()
    {
        echo $query = "SELECT `mydsp_Campaign_id` FROM `campaign_domains_migrate` where `mydsp_Campaign_id` is not null order by `date_created` desc limit 1";
        $query_result   = mysqli_query($this->link,$query);
        if (mysqli_num_rows($query_result)>0)
        {
            while($data     =mysqli_fetch_assoc($query_result))
            {
                $lastid[]=$data['mydsp_Campaign_id'];
            }

            print_r($lastid);
            foreach($lastid as $val ){
            echo $queryselect = "SELECT * FROM `campaign_domains` WHERE `campaign_id`>$val";
            $queryselect_result   = mysqli_query($this->link,$queryselect);
            if (mysqli_num_rows($queryselect_result)>0)
            {
            while($row=mysqli_fetch_assoc($queryselect_result))
                {
                    $querylive="INSERT INTO `campaign_domains_migrate`(`id`, `campaign_id`, `domain`, `bid_adjustment`, `date_created`, `date_updated`) VALUES ";
                    $querylive.="('$row[id]','$row[campaign_id]','$row[domain]','$row[bid_adjustment]','$row[date_created]','$row[date_updated]')";
                    echo $querylive;
                    
                    $querylive_result   = mysqli_query($this->link,$querylive);
                    echo $queryupdate="UPDATE `campaign_domains_migrate` SET `mydsp_Campaign_id`=`campaign_id` WHERE `campaign_id`>$val";
                    $queryupdate_result   = mysqli_query($this->link,$queryupdate);
                }
            }
        }
        }
        
    }

        /////   campaign_domains table update //
    function update_campaign_domains(){
        $adndata           = $this->AdnApi();
        $AdnCampaignsIDs  = $adndata->campaigns;
         /// Mydsp id array from the adn //
         $existingmydspRemoteID  = array();
         foreach($AdnCampaignsIDs as $key=>$val){
            $existingmydspRemoteID[] =  $key;
         }

    /// campaigns  , which are not in adn api //
        $query      = "SELECT campaign_id FROM `campaign_domains_migrate` Where `update_done` IS NULL and `mydsp_Campaign_id` IS NOT NULL";
        $allMydpsids    = [];
        $query_result   = mysqli_query($this->link,$query);
        while($data     =mysqli_fetch_assoc($query_result))
            {
                if (!in_array($data['campaign_id'], $existingmydspRemoteID)){
                    $allMydpsids[] = $data['campaign_id'];
                }
            }
            print_r($allMydpsids);

        if(count($allMydpsids) > 0){
         
            foreach($allMydpsids as $val ){
            if($val != '0'){
                echo $sql = "UPDATE `campaign_domains_migrate` SET `campaign_id` = -1* ".$val.",`update_done` = 1 WHERE `campaign_id` = ".$val." AND `update_done` IS NULL";
               $query_result1 = mysqli_query($this->link,$sql);
               }
            }
        }
          
            ///  update the campaigns table ///

        $i=0;
        foreach($AdnCampaignsIDs as $key=>$val){
            echo $query =  "UPDATE `campaign_domains_migrate` SET `campaign_id` =".$val.",`update_done` = 1 WHERE `campaign_id` =".$key." AND `update_done` IS NULL";
            echo "<br>";
             $updateDataPublisher = mysqli_query($this->link,$query);
            $i++;
        }   
        echo "update campaign_domains_migrate";

    } 
    
    

    /////   campaign publisher table update //
    // function update_campaign_publisher_adn(){
    //     $adndata           = $this->AdnApi();
    //     $AdnCampaignsIDs  = $adndata->campaigns;
    //      /// Mydsp id array from the adn //
    //      $existingmydspRemoteID  = array();
    //      foreach($AdnCampaignsIDs as $key=>$val){
    //         $existingmydspRemoteID[] =  $key;
    //      }

    // /// campaigns  , which are not in adn api //
    //     $query      = "SELECT campaign_id FROM `campaign_publisher_adn` Where `update_done` IS NULL and `mydsp_Campaign_id` IS NOT NULL";
    //     $allMydpsids    = [];
    //     $query_result   = mysqli_query($this->link,$query);
    //     while($data     =mysqli_fetch_assoc($query_result))
    //         {
    //             if (!in_array($data['campaign_id'], $existingmydspRemoteID)){
    //                 $allMydpsids[] = $data['campaign_id'];
    //             }
    //         }

    //     if(count($allMydpsids) > 0){
    //         $sql1 = "DELETE FROM `campaign_publisher_adn` WHERE `campaign_id` IN (59853,59894,60084,60093,60094,60035,60103,60104,60102,60115,60116,60117,60055,60118,59640,59787,60126,60079 ,60132,60147 ,60156,60161,60162,60160,60163,60169,60170
    //         ,60179,60180)";
    //         $query_result1 = mysqli_query($this->link,$sql1);
    //         $j=0;
    //         foreach($allMydpsids as $val ){
    //           $deletearray[$j] = $val;
    //           $j++;   
    //         }   
    //         $sql = "DELETE FROM `campaign_publisher_adn` WHERE `campaign_id` = ".$val." AND `update_done` IS NULL";
    //         $query_result1 = mysqli_query($this->link,$sql);
         
    //     }
    //         ///  update the campaigns table ///
    //     $i=0;
    //     foreach($AdnCampaignsIDs as $key=>$val){
    //        $query =  "UPDATE `campaign_publisher_adn` SET `campaign_id` =".$val.",`update_done` = 1 WHERE `campaign_id` =".$key." AND `update_done` IS NULL";
    //          $updateDataPublisher = mysqli_query($this->link,$query);
    //         $i++;
    //     }   
    //     echo "update campaign_publisher_adn";

    // } 

    //get campaign_publisher_subids data from live for updation
    public function get_campaign_publisher_subids_live()
    {
        echo $query = "SELECT `mydsp_Campaign_id` FROM `campaign_publisher_subids_migrate` where `mydsp_Campaign_id` is not null order by `date_created` desc limit 1";
        $query_result   = mysqli_query($this->link,$query);
        if (mysqli_num_rows($query_result)>0)
        {
            while($data     =mysqli_fetch_assoc($query_result))
            {
                $lastid[]=$data['mydsp_Campaign_id'];
            }

            print_r($lastid);
            foreach($lastid as $val ){
            echo $queryselect = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`>$val";
            $queryselect_result   = mysqli_query($this->link,$queryselect);
            if (mysqli_num_rows($queryselect_result)>0)
            {
            while($row=mysqli_fetch_assoc($queryselect_result))
                {
                    $querylive="INSERT INTO `campaign_publisher_subids_migrate`(`id`, `campaign_id`, `publisher_id`, `publisher_subid`, `bid_adjustment`, `date_created`, `date_updated`) VALUES ";
                    $querylive.="('$row[id]','$row[campaign_id]','$row[publisher_id]','$row[publisher_subid]','$row[bid_adjustment]','$row[date_created]','$row[date_updated]')";
                    echo $querylive;
                    
                    $querylive_result   = mysqli_query($this->link,$querylive);
                    echo $queryupdate="UPDATE `campaign_publisher_subids_migrate` SET `mydsp_Campaign_id`=`campaign_id` WHERE `campaign_id`>$val";
                    $queryupdate_result   = mysqli_query($this->link,$queryupdate);
                }
            }
        }
        }
        
    }
    /////                 //////
     function update_campaign_publisher_subids(){
       
        $adndata           = $this->AdnApi();
        $AdnCampaignsIDs  = $adndata->campaigns;
         /// Mydsp id array from the adn //
         $existingmydspRemoteID  = array();
         foreach($AdnCampaignsIDs as $key=>$val){
            $existingmydspRemoteID[] =  $key;
         }
    /// campaigns  , which are not in adn api //
        $query      = "SELECT campaign_id FROM `campaign_publisher_subids_migrate` Where `update_done` IS NULL and `mydsp_Campaign_id` IS NOT NULL";
        $allMydpsids    = [];
        $query_result   = mysqli_query($this->link,$query);
        while($data     =mysqli_fetch_assoc($query_result))
            {
                if (!in_array($data['campaign_id'], $existingmydspRemoteID)){
                    $allMydpsids[] = $data['campaign_id'];
                }
            }
            print_r($allMydpsids);
        if(count($allMydpsids) > 0){
         
            foreach($allMydpsids as $val ){
              if($val != '0'){  
               echo $sql = "UPDATE `campaign_publisher_subids_migrate` SET `campaign_id` = -1* ".$val.",`update_done` = 1 WHERE `campaign_id` = ".$val." AND `update_done` IS NULL";
                $query_result1 = mysqli_query($this->link,$sql);

              } 
                
            }  
        } 

              ///  update the campaigns table ///
            $i=0;
            foreach($AdnCampaignsIDs as $key=>$val){
                $query =  "UPDATE `campaign_publisher_subids_migrate` SET `campaign_id` =".$val.",`update_done` = 1 WHERE `campaign_id` =".$key." AND `update_done` IS NULL";
                $updateDataPublisher = mysqli_query($this->link,$query);
                $i++;
            }   
            echo "update campaign_publisher_subids_migrate";
           
    } 

     //get postback data from live for updation
     public function get_postback_live()
     {
         echo $query = "SELECT `mydsp_Campaign_id` FROM `postback_migrate` where `mydsp_Campaign_id` is not null order by `date` desc limit 1";
         $query_result   = mysqli_query($this->link,$query);
         if (mysqli_num_rows($query_result)>0)
         {
             while($data     =mysqli_fetch_assoc($query_result))
             {
                 $lastid[]=$data['mydsp_Campaign_id'];
             }
 
             print_r($lastid);
             foreach($lastid as $val ){
             echo $queryselect = "SELECT * FROM `postback` WHERE `campaign_id`>$val";
             $queryselect_result   = mysqli_query($this->link,$queryselect);
             if (mysqli_num_rows($queryselect_result)>0)
             {
             while($row=mysqli_fetch_assoc($queryselect_result))
                 {
                     $querylive="INSERT INTO `postback_migrate`(`id`, `date`, `click_id`, `publisher_id`, `sub_id`, `advertiser_id`, `campaign_id`, `county`, `category_id`, `browser_id`, `browser_version`, `os_id`, `conversion_value`, `remote_ip`) VALUES ";
                     $querylive.="('$row[id]','$row[date]','$row[click_id]','$row[publisher_id]','$row[sub_id]','$row[advertiser_id]','$row[campaign_id]','$row[county]','$row[category_id]','$row[browser_id]','$row[browser_version]','$row[os_id]','$row[conversion_value]','$row[remote_ip]')";
                     echo $querylive;
                     
                     $querylive_result   = mysqli_query($this->link,$querylive);
                     echo $queryupdate="UPDATE `postback_migrate` SET `mydsp_Campaign_id`=`campaign_id` WHERE `campaign_id`>$val";
                     $queryupdate_result   = mysqli_query($this->link,$queryupdate);
                 }
             }
         }
         }
         
     }

    function update_postback(){
       
        $adndata           = $this->AdnApi();
        $AdnCampaignsIDs  = $adndata->campaigns;
         /// Mydsp id array from the adn //
         $existingmydspRemoteID  = array();
         foreach($AdnCampaignsIDs as $key=>$val){
            $existingmydspRemoteID[] =  $key;
         }
    /// campaigns  , which are not in adn api //
        $query      = "SELECT campaign_id FROM `postback_migrate` Where `update_done` IS NULL and `mydsp_Campaign_id` IS NOT NULL";
        $allMydpsids    = [];
        $query_result   = mysqli_query($this->link,$query);
        while($data     =mysqli_fetch_assoc($query_result))
            {
                if (!in_array($data['campaign_id'], $existingmydspRemoteID)){
                    $allMydpsids[] = $data['campaign_id'];
                }
            }
            print_r($allMydpsids);
        if(count($allMydpsids) > 0){
         
            foreach($allMydpsids as $val ){
              if($val != '0'){  
               echo $sql = "UPDATE `postback_migrate` SET `campaign_id` = -1* ".$val.",`update_done` = 1 WHERE `campaign_id` = ".$val." AND `update_done` IS NULL";
                $query_result1 = mysqli_query($this->link,$sql);

              } 
                
            }  
        } 

              ///  update the campaigns table ///
            $i=0;
            foreach($AdnCampaignsIDs as $key=>$val){
                $query =  "UPDATE `postback_migrate` SET `campaign_id` =".$val.",`update_done` = 1 WHERE `campaign_id` =".$key." AND `update_done` IS NULL";
                $updateDataPublisher = mysqli_query($this->link,$query);
                $i++;
            }   
            echo "update postback_migrate";
           
    } 

 //get audit_campaigns data from live for updation
 public function get_audit_campaigns_live()
 {
     echo $query = "SELECT `mydsp_Campaign_id` FROM `audit_campaigns_migrate` where `mydsp_Campaign_id` is not null order by `created` desc limit 1";
     $query_result   = mysqli_query($this->link,$query);
     if (mysqli_num_rows($query_result)>0)
     {
         while($data     =mysqli_fetch_assoc($query_result))
         {
             $lastid[]=$data['mydsp_Campaign_id'];
         }

         print_r($lastid);
         foreach($lastid as $val ){
         echo $queryselect = "SELECT * FROM `audit_campaigns` WHERE `id`>$val";
         $queryselect_result   = mysqli_query($this->link,$queryselect);
         if (mysqli_num_rows($queryselect_result)>0)
         {
         while($row=mysqli_fetch_assoc($queryselect_result))
             {
                 $querylive="INSERT INTO `audit_campaigns_migrate`(`audit_id`, `id`, `username`, `title`, `url`, `country`, `category`, `browser`, `os`, `origin`, `keyword`, `cpm`, `budget`, `blocked`, `status`, `imp`, `allowed`, `today_spent`, `today_spent_adn`, `daily_limit`, `cc_blocked`, `domain_targeted`, `adult_content`, `allow_adult`, `backup`, `start_date`, `end_date`, `delivery_speed`, `frequency_value`, `frequency_interval`, `dayparting`, `devices`, `devicebrand`, `connectiontype`, `mobilecarrier`, `subids`, `publishertargeting`, `subidtargeting`, `daily_budget_limit`, `today_impressions`, `synched`, `blacklisting`, `cloaking`, `last_budget_applied`, `previous_status`, `campaign_date_created`, `daily_limit_cross`, `advertiser_limit_cross`, `publishertargeting_all`, `last_user_edit`, `last_user_ip`, `migration_done`, `campaign_budget`, `last_updated`, `total_budget`, `created`) VALUES ";
                 $querylive.="('$row[audit_id]','$row[id]','$row[username]','$row[title]','$row[url]','$row[country]','$row[category]','$row[browser]','$row[os]','$row[origin]','$row[keyword]','$row[cpm]','$row[budget]','$row[blocked]','$row[status]','$row[imp]','$row[allowed]','$row[today_spent]','$row[today_spent_adn]','$row[daily_limit]','$row[cc_blocked]','$row[domain_targeted]','$row[adult_content]','$row[allow_adult]','$row[backup]','$row[start_date]','$row[end_date]','$row[delivery_speed]','$row[frequency_value]','$row[frequency_interval]','$row[dayparting]','$row[devices]','$row[devicebrand]','$row[connectiontype]','$row[mobilecarrier]','$row[subids]','$row[publishertargeting]','$row[subidtargeting]','$row[daily_budget_limit]','$row[today_impressions]','$row[synched]','$row[blacklisting]','$row[cloaking]','$row[last_budget_applied]','$row[previous_status]','$row[campaign_date_created]','$row[daily_limit_cross]','$row[advertiser_limit_cross]','$row[publishertargeting_all]','$row[last_user_edit]','$row[last_user_ip]','$row[migration_done]','$row[campaign_budget]','$row[last_updated]','$row[total_budget]','$row[created]')";
                 echo $querylive;
                 
                 $querylive_result   = mysqli_query($this->link,$querylive);
                 echo $queryupdate="UPDATE `audit_campaigns_migrate` SET `mydsp_Campaign_id`=`id` WHERE `id`>$val";
                 $queryupdate_result   = mysqli_query($this->link,$queryupdate);
             }
         }
     }
     }
     
 }

//audit_campaigns_migrate
function update_audit_campaigns(){
       
    $adndata           = $this->AdnApi();
    $AdnCampaignsIDs  = $adndata->campaigns;
     /// Mydsp id array from the adn //
     $existingmydspRemoteID  = array();
     foreach($AdnCampaignsIDs as $key=>$val){
        $existingmydspRemoteID[] =  $key;
     }
/// campaigns  , which are not in adn api //
    $query      = "SELECT id FROM `audit_campaigns_migrate` Where `update_done` IS NULL and `mydsp_Campaign_id` IS NOT NULL";
    $allMydpsids    = [];
    $query_result   = mysqli_query($this->link,$query);
    while($data     =mysqli_fetch_assoc($query_result))
        {
            $arrval[]=$data['id'];
            if (!in_array($data['id'], $existingmydspRemoteID)){
                $allMydpsids[] = $data['id'];
            }
        }
       
    if(count($allMydpsids) > 0){
     
        foreach($allMydpsids as $val ){
          if($val != '0'){  
           echo $sql = "UPDATE `audit_campaigns_migrate` SET `id` = -1* ".$val.",`update_done` = 1 WHERE `id` = ".$val." AND `update_done` IS NULL";
            $query_result1 = mysqli_query($this->link,$sql);

          } 
            
        }  
    } 

          ///  update the campaigns table ///
        $i=0;
        echo "<pre>";
        print_r($AdnCampaignsIDs);
        
        foreach($AdnCampaignsIDs as $key=>$val){
            echo $query =  "UPDATE `audit_campaigns_migrate` SET `id` =".$val.",`update_done` = 1 WHERE `id` =".$key." AND `update_done` IS NULL";
            $updateDataPublisher = mysqli_query($this->link,$query);
            $i++;
        }   
        echo "update audit_campaigns_migrate";
       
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
    case 'campaigns':
       $obj->update_campaign_table();
        break;  
    case 'campaign_domains':
       $obj->update_campaign_domains();
        break;
    case 'campaign_publisher':  //not applied
       $obj->update_campaign_publisher_adn();
        break;
    case 'campaign_publisher_subids':
       $obj->update_campaign_publisher_subids();
       break;   
    case 'postback':
        $obj->update_postback();
        break;
    case 'audit_campaigns':
        $obj->update_audit_campaigns();
        break;  
    case 'import_campaign':
        $obj->get_campaign_live();
        break;  
    case 'import_campaign_domains':
        $obj->get_campaign_domains_live();
        break; 
    case 'import_campaign_publisher_subids':
        $obj->get_campaign_publisher_subids_live();
        break;    
    case 'import_postback':
        $obj->get_postback_live();
        break;
    case 'import_audit_campaigns':
        $obj->get_audit_campaigns_live();
        break; 
    default:
        // code...
        break;
}
    









?>