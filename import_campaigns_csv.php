<?php
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '4096M');

require_once 'config.php';
// echo "string";

$browsersArr = array('IE'=>1,'Firefox'=>2,'Safari'=>3,'Chrome'=>4,'Opera'=>5,'Miui'=>11,'Webview'=>10,'Edge'=>12);
$osArr = array('Windows'=>1,'Mac OS'=>2,'Linux'=>3,'Ubuntu'=>4,'iOS'=>5,'Android'=>6);

// print_r($browsersArr['IE']);exit;



$i = $count =0;
$file = fopen("campaigns.csv","r");
// print_r(fgetcsv($file));
while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {
if($i>0){
    $count++;
    $title = $data[0];
    $url = $data[1];
    $countrypost = $data[2].";";
    $browsers = $data[3];

    $browsersArray =  explode(',', $browsers);
    $refiendBrowserArray = "";
    foreach ($browsersArray as $key => $value) {
         // print_r($browsersArr[$value]);exit;
        $refiendBrowserArray .=  $browsersArr[ltrim($value)].";";
    }
   


    $os = $data[4];
    $osArray =  explode(',', $os);
    $refiendOsArray = "";
    foreach ($osArray as $key => $value) {
         // print_r($browsersArr[$value]);exit;
        $refiendOsArray .=  $osArr[ltrim($value)].";";
    }


    $cpm = $data[5];
    $daily_budget = $data[6];
    $total_budget = $data[7];
    $start_date = $data[8];
    $end_date = $data[9];
    $frequency = $data[10];
    $frequencyArray =  explode('/', $frequency);
    $device = $data[11];
    $status = "Paused";
    // print_r($data);
    $time = time();
    // $sqlselect = "SELECT `id` FROM `campaigns` ORDER BY `id` desc limit 1";
    // $SelectDataRows = mysql_query($sqlselect);
    
    // while($data=mysql_fetch_assoc($SelectDataRows)){ 
    //     $last_id=$data['id']+1;
    // $camp_sql = "INSERT INTO `campaigns` (`id`,`username`,`title`,`url`,`country`,`category`,`browser`,`os`,`origin`,`keyword`,`cpm`,`budget`,`status`,`allowed`,`domain_targeted`,`adult_content`,`allow_adult`,`start_date`,`end_date`,`delivery_speed`,`frequency_value`,`frequency_interval`,`dayparting`,`devices`,`devicebrand`,`connectiontype`,`mobilecarrier`,`publishertargeting`, `subidtargeting`, `daily_limit` ,`daily_budget_limit`,`blacklisting`,`last_budget_applied`,`cloaking`, `previous_status`) VALUES('$last_id','optimhub','$title',  '$url','$countrypost','0','$refiendBrowserArray','$refiendOsArray','','','$cpm','$total_budget','$status','2','','0','0','0','0','asap','$frequencyArray[0]','".strtolower($frequencyArray[1])."','1-0;1-1;1-2;1-3;1-4;1-5;1-6;1-7;1-8;1-9;1-10;1-11;1-12;1-13;1-14;1-15;1-16;1-17;1-18;1-19;1-20;1-21;1-22;1-23;2-0;2-1;2-2;2-3;2-4;2-5;2-6;2-7;2-8;2-9;2-10;2-11;2-12;2-13;2-14;2-15;2-16;2-17;2-18;2-19;2-20;2-21;2-22;2-23;3-0;3-1;3-2;3-3;3-4;3-5;3-6;3-7;3-8;3-9;3-10;3-11;3-12;3-13;3-14;3-15;3-16;3-17;3-18;3-19;3-20;3-21;3-22;3-23;4-0;4-1;4-2;4-3;4-4;4-5;4-6;4-7;4-8;4-9;4-10;4-11;4-12;4-13;4-14;4-15;4-16;4-17;4-18;4-19;4-20;4-21;4-22;4-23;5-0;5-1;5-2;5-3;5-4;5-5;5-6;5-7;5-8;5-9;5-10;5-11;5-12;5-13;5-14;5-15;5-16;5-17;5-18;5-19;5-20;5-21;5-22;5-23;6-0;6-1;6-2;6-3;6-4;6-5;6-6;6-7;6-8;6-9;6-10;6-11;6-12;6-13;6-14;6-15;6-16;6-17;6-18;6-19;6-20;6-21;6-22;6-23;7-0;7-1;7-2;7-3;7-4;7-5;7-6;7-7;7-8;7-9;7-10;7-11;7-12;7-13;7-14;7-15;7-16;7-17;7-18;7-19;7-20;7-21;7-22;7-23;','0','0','0','0','1','','','$daily_budget','','$time:$total_budget','0','New')";

    //   mysql_query($camp_sql);

    //   $campaign_id = $last_id;
    // }
    $camp_sql = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`category`,`browser`,`os`,`origin`,`keyword`,`cpm`,`budget`,`status`,`allowed`,`domain_targeted`,`adult_content`,`allow_adult`,`start_date`,`end_date`,`delivery_speed`,`frequency_value`,`frequency_interval`,`dayparting`,`devices`,`devicebrand`,`connectiontype`,`mobilecarrier`,`publishertargeting`, `subidtargeting`, `daily_limit` ,`daily_budget_limit`,`blacklisting`,`last_budget_applied`,`cloaking`, `previous_status`) VALUES('optimhub','$title',  '$url','$countrypost','0','$refiendBrowserArray','$refiendOsArray','','','$cpm','$total_budget','$status','2','','0','0','0','0','asap','$frequencyArray[0]','".strtolower($frequencyArray[1])."','1-0;1-1;1-2;1-3;1-4;1-5;1-6;1-7;1-8;1-9;1-10;1-11;1-12;1-13;1-14;1-15;1-16;1-17;1-18;1-19;1-20;1-21;1-22;1-23;2-0;2-1;2-2;2-3;2-4;2-5;2-6;2-7;2-8;2-9;2-10;2-11;2-12;2-13;2-14;2-15;2-16;2-17;2-18;2-19;2-20;2-21;2-22;2-23;3-0;3-1;3-2;3-3;3-4;3-5;3-6;3-7;3-8;3-9;3-10;3-11;3-12;3-13;3-14;3-15;3-16;3-17;3-18;3-19;3-20;3-21;3-22;3-23;4-0;4-1;4-2;4-3;4-4;4-5;4-6;4-7;4-8;4-9;4-10;4-11;4-12;4-13;4-14;4-15;4-16;4-17;4-18;4-19;4-20;4-21;4-22;4-23;5-0;5-1;5-2;5-3;5-4;5-5;5-6;5-7;5-8;5-9;5-10;5-11;5-12;5-13;5-14;5-15;5-16;5-17;5-18;5-19;5-20;5-21;5-22;5-23;6-0;6-1;6-2;6-3;6-4;6-5;6-6;6-7;6-8;6-9;6-10;6-11;6-12;6-13;6-14;6-15;6-16;6-17;6-18;6-19;6-20;6-21;6-22;6-23;7-0;7-1;7-2;7-3;7-4;7-5;7-6;7-7;7-8;7-9;7-10;7-11;7-12;7-13;7-14;7-15;7-16;7-17;7-18;7-19;7-20;7-21;7-22;7-23;','0','0','0','0','1','','','$daily_budget','','$time:$total_budget','0','New')";

      mysql_query($camp_sql);

      $campaign_id = mysql_insert_id();
      
      mysql_query("INSERT INTO `campaign_publisher` (`campaign_id`,`publisher_id`,`bid_adjustment`) VALUES('$campaign_id','*','100')"); 
      mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','*','*','100')"); 
      mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id','*','100')");

}
$i=1;
}
echo $count;
exit;