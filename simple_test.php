<?php
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '4096M');
error_reporting(-1);

$unix_ts_start = (int)strtotime("2023-01-01");
$unix_ts_end   = (int)strtotime("2023-01-02")-1;
// $unix_ts_start = (int)strtotime(date("Y-m-d",strtotime("-1 days")));
// $unix_ts_end   = (int)strtotime(date("Y-m-d"))-1;

$ts_ranges = [];

$start = $unix_ts_start;
while( $unix_ts_end > $start )
{
    $new_value = $start+3600;
    $ts_ranges[$start] = $new_value-1;
    $start = $new_value;
}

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

// mw_die($ts_ranges);
print_r($ts_ranges);
echo "\n\n";


foreach ($ts_ranges as $from => $to)
{

    $info = date("Y-m-d H:i:s",$from)." -> ".date("Y-m-d H:i:s",$to);
    // mw_print("Processing {$info} ...");
    echo "\nProcessing {$info}\n";

    $endpoint_old = "https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/stats/rtb_legacy_click_logs?from={$from}&to={$to}";
    $endpoint_new = "https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/stats/rtb_legacy_click_logs_aligned?from={$from}&to={$to}";
    //$data_old = file_get_contents($endpoint_old);
    $data_new = file_get_contents($endpoint_new);
    if ( !$data_new || !$data_old )
    {
        //throw new Exception("Error testing API");
    }

    //$data_old = json_decode($data_old,true);
    $data_new = json_decode($data_new,true);

    if ( empty($data_old["clicks"]) || empty($data_new["clicks"]) )
    {
        //throw new Exception("Empty Clicks");
    }
	/*
    foreach ( $data_old["clicks"] as $click_id => $click_id_data )
    {
        $numbers["old"]["publisher_cost"] = $numbers["old"]["publisher_cost"]+$click_id_data["publisher_cost"];
        $numbers["old"]["advertiser_cost"] = $numbers["old"]["advertiser_cost"]+$click_id_data["advertiser_cost"];
        @$numbers["old"]["legacy_ids"][$click_id_data["publisher_id"]]++; 
    }*/

    foreach ( $data_new["clicks"] as $click_id => $click_id_data )
    {
        $numbers["new"]["publisher_cost"] = $numbers["new"]["publisher_cost"]+$click_id_data["publisher_cost"];
        $numbers["new"]["advertiser_cost"] = $numbers["new"]["advertiser_cost"]+$click_id_data["advertiser_cost"];
        @$numbers["new"]["legacy_ids"][$click_id_data["legacy_data"]["publisher_id"]]++;
    }

    // mw_print("Done");
    echo("\nDone\n");

    // break;

}

print_r($numbers);
