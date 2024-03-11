<?php 

if($_GET['start_date'] && $_GET['end_date']){
    $start_date = $_GET['start_date'];
    $end_date = $_GET['end_date'];

}else{
    $start_date = $end_date = date('Y-m-d',strtotime('-1 days'));
}

$feeds = [
    '4WpNF5ZnhAGvJYmgxaXLDM'=>[  // rest of world
        "auth"=>"Bearer u9KhbZ57Bt9BR5sWqt1C5q",
    ],
    'qiR4pd4A5PegghbMYqYFM'=>[ // US
        "auth"=>"Bearer oVxrtSdVou4LDrDEqeo2D9",
    ] 
];

$responses = [];

foreach($feeds as $feed_id => $feed_id_data){


    $body = [
        "client_id"=>"5kEdYP9Jt6hqfiCTrass5U",
        "start_date"=>$start_date,
        "campaign_id"=>$feed_id,
        "end_date"=>$end_date
    ];
  
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL,"https://reporting.lnkam.com/campaign/revenue/rtb");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,json_encode($body));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    $headers = [
        "Authorization: {$feed_id_data["auth"]}",
        "Content-Type: application/json",
    ];

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $server_output = curl_exec($ch);
    curl_close ($ch);
    $responses[$feed_id] = json_decode($server_output);

}


$rows = [];
foreach ($responses as $key => $dates) {
    foreach ($dates as $key => $stats) {
        foreach ($stats as $key => $stat) {
            $finalOutput['rev_date'] = $stat->rev_date;
            $finalOutput['campaign_id'] = $stat->campaign_id;
            $finalOutput['click_url'] = $stat->click_url;
            $finalOutput['revenue'] = $stat->revenue;
            $finalOutput['clicks'] = $stat->clicks;
            $rows[] = $finalOutput;
        }
    }
}

if(empty($_GET["output"])){
    $_GET["output"] = "csv";
}

if($_GET["output"] === "csv"){
    $filename = "mocha_{$start_date}_{$end_date}.csv";
    header("Content-type: application/csv");
    header("Content-Disposition: attachment; filename=$filename");
    $fp = fopen('php://output', 'w');
    fputcsv($fp, ['rev_date','campaign_id','click_url','revenue','clicks']);
    foreach ($rows as $row) {
        fputcsv($fp, $row);
    }
    fclose($fp);
}else{
    header("Content-Type: application/json");
    print_r(json_encode($rows,JSON_PRETTY_PRINT));
}

