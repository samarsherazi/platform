<?php 

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


	include_once '../classes/dbclass_migrationfile.php';
    include_once '../API_calls/functions_exports_migrationfile.php';
	$dbclass = new DBClass();
	$connection = $dbclass->getConnection();
    $active = 'Active';
    // echo  date('Y-m-d H:i:s')."<br>";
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