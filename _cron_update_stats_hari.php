<?php
die();
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '8096M');
error_reporting(-1);

$Setfrom = "1673517368";

$numbers = [
    "old"=>[
        "advertiser_cost"=>0,
        "publisher_cost"=>0,
        "legacy_ids"=>[

        ]
    ],
    "new"=>[
        "advertiser_cost"=>0,
        "publisher_cost"=>0,
        "legacy_ids"=>[

        ]
    ]
];


$unix_ts_start = (int)strtotime("2023-01-12");
$unix_ts_end   = (int)strtotime("2023-01-13")-1;


$start = $unix_ts_start;

while($unix_ts_end > $start){



if(!$from){
    $from = $Setfrom ;
} else {
    $from = $to ;
    $start = $to;
}


$to = time() - (60*3);
if(($to - $from) > 750){
    //we do not allow big updates we force max 750
    $to = $from + 500;
}

$data= array();
$data['option'] = "main";
$data['from'] = $from;
$data['to'] = $to;
$apidata = array(
                    'to' => $to,
                    'from' => $from
                );
$date = gmdate("Ymd",$data["from"]); //date('Ymd');
$import_time = $time = $to; //insert time
$import_hour = date('H', $from);

print_r($apidata);
//we have to make sure that we don't overlap dates
$check_s = date("Y-m-d",$data["from"]);
$check_e = date("Y-m-d",$data["to"]);


if($check_s != $check_e){
    //since we are overlapping dates we need to correct this and force 
    //the same date all the way upto the last second of the same date    
    $data['to'] = strtotime(date("Y-m-d",$data["from"])." 23:59:59");
    $time = $data['to'] + 1; //adding 1 second to take it to the start of the following day
}






// CALL API AND GET JSON RESULT
$apidata1 = json_encode($apidata);


// CALL API AND GET JSON RESULT
$endpoint_new = "https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/stats/rtb_legacy_click_logs_aligned?from={$from}&to={$to}";
$endpoint_old = "https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/stats/rtb_legacy_click_logs?from={$from}&to={$to}";

$data_new = file_get_contents($endpoint_new);
$data_old = file_get_contents($endpoint_old);

echo '<pre>';

$data_old = json_decode($data_old,true);
$data_new = json_decode($data_new,true);


foreach ( $data_old["clicks"] as $click_id => $click_id_data )
    {
        $numbers["old"]["publisher_cost"] = $numbers["old"]["publisher_cost"]+$click_id_data["publisher_cost"];
        $numbers["old"]["advertiser_cost"] = $numbers["old"]["advertiser_cost"]+$click_id_data["advertiser_cost"];
        @$numbers["old"]["legacy_ids"][$click_id_data["publisher_id"]]++; 
    }


foreach ( $data_new["clicks"] as $click_id => $click_id_data )
    {
        $numbers["new"]["publisher_cost"] = $numbers["new"]["publisher_cost"]+$click_id_data["publisher_cost"];
        $numbers["new"]["advertiser_cost"] = $numbers["new"]["advertiser_cost"]+$click_id_data["advertiser_cost"];
        @$numbers["new"]["legacy_ids"][$click_id_data["legacy_data"]["publisher_id"]]++;
    }

}

print_r($numbers);