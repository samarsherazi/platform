<?php
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '4096M');


require_once 'config.php';


$i = $count =0;
$file = fopen("campaign_domains.csv","r");
$processed_campigns = array();
// print_r(fgetcsv($file));
while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {
if($i>0){
   

    $campaign_id  = mysql_fetch_object(mysql_query("SELECT id from  campaigns WHERE title =  '$data[0]' "));



   if (!in_array($campaign_id->id, $processed_campigns)){

   		
   		
        mysql_query("DELETE FROM `campaign_domains` WHERE `campaign_id` = '$campaign_id->id' ");
        	
        // echo "delete  <br>";
        mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id->id','*','0')");  
        // echo "entry ".mysql_insert_id()." <br>";
        mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id->id','$data[1]','$data[2]')"); 
  		// echo "entry 100 ".mysql_insert_id()." <br>";
  		// exit;

         $processed_campigns[] = $campaign_id->id;   
    }else{


    	


    	// echo $campaign_id->id;exit;
    	$bid = mysql_fetch_object(mysql_query("SELECT id from  campaign_domains WHERE `campaign_id` =  '$campaign_id->id'  AND domain = '*' AND `bid_adjustment` = '0' "));

   //  	if($campaign_id->id == 20){
   //  		mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id->id','$data[1]','$data[2]')");  
			// 	echo "entry ".mysql_insert_id()." <br>";
			// } else{
		mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id->id','$data[1]','$data[2]')");  
			// }
       	if(!$bid->id){
        	mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id->id','*','0')");  
       	}
        
    }
   
   

}
$i=1;
}
echo $count;
exit;