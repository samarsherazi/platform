<?php 

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


	// include_once '../classes/dbclass.php';
 //    include_once '../API_calls/functions_exports.php';
	// $dbclass = new DBClass();
	// $connection = $dbclass->getConnection();
 //    $active = 'Active';
    // echo  date('Y-m-d H:i:s')."<br>";



if($_GET['start_date'] && $_GET['end_date']){
    $start_date = $_GET['start_date'];
    $end_date = $_GET['end_date'];

}else{
    $start_date = $end_date =  date('Y-m-d',strtotime('-1 days'));
}

$campaign_ids = array('4WpNF5ZnhAGvJYmgxaXLDM','qiR4pd4A5PegghbMYqYFM');


foreach($campaign_ids as $campaign_id){


    $payload = json_encode( array( "client_id" => "5kEdYP9Jt6hqfiCTrass5U",  "start_date" => $start_date,
  "campaign_id"=>$campaign_id, "end_date"=>$end_date ) );
  
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL,"https://reporting.lnkam.com/campaign/revenue/rtb");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$payload);  //Post Fields
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    $headers = [
        'Authorization: Bearer u9KhbZ57Bt9BR5sWqt1C5q',
        'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
        'Accept-Encoding: gzip, deflate',
        'Accept-Language: en-US,en;q=0.5',
        'Cache-Control: no-cache',
        'Content-Type: application/json',
        'Host: reporting.lnkam.com'
    ];

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $server_output = curl_exec ($ch);
    curl_close ($ch);
    $response[] = json_decode($server_output);

}
$rows = array();
foreach ($response as $key => $dates) {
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

// print_r($rows);exit;

$filename = "ee_exports_".date("Y-m-d").".csv";
header("Content-type: application/csv");
header("Content-Disposition: attachment; filename=$filename");
$fp = fopen('php://output', 'w');
// print_r($finalOutput);exit;

   fputcsv($fp, array('rev_date','campaign_id','click_url','revenue','clicks'));

foreach ($rows as $row) {
    fputcsv($fp, $row);
}
fclose($fp);
exit;
print_r($rows);exit;

    $secondCondition = date('Y-m-d H:i:s',strtotime('-1 days'));
    $firstCondition = date('Y-m-d H:i:s',strtotime('-45 days'));

	$sql = "SELECT `email` FROM `users` WHERE usertype = 'advertiser' AND status = 'Active' AND reg_date BETWEEN '$firstCondition' and '$secondCondition' ";
    // echo $sql;
    // die();
    $info = $connection->query($sql); 

    $limit = 100;
	if ($info->num_rows > 0) {
        $users = array();
        $emails = array();
        $queryEmails = array();
        $usersEmails = "?";
        while($data = $info->fetch_assoc())
        {   
            // print_r($data);exit;
            $emails[] = $data['email'];
            $usersEmails .="email=".$data['email']."&";    
            if(count($emails) == $limit || count($emails) == $info->num_rows){
                $queryEmails[] = $usersEmails;
                $usersEmails = "?";
                $limit += 100;
            }    
        }
        $finalOutput = getDealsCount($queryEmails,$emails);

        $filename = "no_top_ups_".date("Y-m-d").".csv";
        header("Content-type: application/csv");
        header("Content-Disposition: attachment; filename=$filename");
        $fp = fopen('php://output', 'w');
        // print_r($finalOutput);exit;
        foreach ($finalOutput as $row) {
            fputcsv($fp, $row);
        }
        fclose($fp);
        exit;

	    
	} else {
	 	$response = new stdClass;
        $response->status = 400;
        $response->message = "No users.";
        $response->data = array();
        echo json_encode($response); exit;
	}
?>