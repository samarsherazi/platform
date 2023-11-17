<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// UPDATE CONTACTS TO PAID SEARCH: REFRENCE EMAIL - 
require_once 'config.php';

$hsContacts = array(
	'7081801',
	'7569601',
	'6903351',
	'8917151',
	'6665901',
	'8105051',
	'8146501',
	'9505951',
	'7366801',
	'9147651',
	'9109851',
	'8111851', 
);

foreach ($hsContacts as $key => $value) {
	$output = checkCreateUpdateHubspotAccountSignupV2($value);
	// print_r($output);
}


function checkCreateUpdateHubspotAccountSignupV2($vid){


	$myfile = fopen("../../logs/hubspot_strange_bug.log", "a");
	fwrite($myfile, "---------------------------inside checkCreateUpdateHubspotAccountSignup( ----------------------------------\n\r");
	fwrite($myfile, print_r($id,true));
	fwrite($myfile, print_r($manualpaid,true));
	fwrite($myfile, print_r($hubspotutk,true));
	fclose($myfile);


	
	$url  = "https://api.hubapi.com/contacts/v1/contact/vid/".$vid."/profile?hapikey=add59d28-aa68-4430-93de-1424fdac34af";

	$output =  httpGet($url);

	if(@$output){ 

		// print_r($output);exit;
		$finalOutput = updateHubspotAccountSignup($vid);
		// $user = GetUserDataByIdHub($email);
	    // $finalOutput = updateHubspotAccountSignup($output,$user,$manualpaid,$hubspotutk);   
	    return $output;
	}else{ 
	    return "USER NOT EXIST."; 
	}
}

    // CREATE HUBSPOT ACCOUNT
    function updateHubspotAccountSignup($vid){
            $data = array(
                'properties' => array(
      
                     array(
                            'property' => 'manual_original_source_main',
                            'value' => "PAID_SEARCH"
                        )
                )
            );


        // $url = "https://api.hubapi.com/contacts/v1/contact?hapikey=add59d28-aa68-4430-93de-1424fdac34af";
        $url = "https://api.hubapi.com/contacts/v1/contact/vid/".$vid."/profile?hapikey=add59d28-aa68-4430-93de-1424fdac34af";
        $finalwords = httpPost($url,$data);
       
 
        

        // $output = httpPost($url,$data);
        echo "<br>URL : "; print_r($url);
        echo "<br>DATA : "; print_r($data);
        echo "<br>OUTPUT : "; print_r($finalwords);
        // print_r($output);
        return true;
    }


function httpPost($url,$data){

    $post_json = json_encode($data);

    $ch = @curl_init();
    @curl_setopt($ch, CURLOPT_POST, true);
    @curl_setopt($ch, CURLOPT_POSTFIELDS, $post_json);
    @curl_setopt($ch, CURLOPT_URL, $url);
    @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   
    $output = @curl_exec($ch);
    $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_errors = curl_error($ch);
    @curl_close($ch);

    if($status_code == 200 || $status_code == 204){
        return json_decode($output);
    }else{

        return json_decode($output);
    }
}

function GetUserDataByIdHub($email)
{
    global $connection;
    //GetUserDataByIdHub
    //$dbclass = new DBClass();
    //$connection = $dbclass->getConnection();       
    $sql = mysql_query("SELECT `users`.*,`users`.username as UNAME , `users_profile`.`country`, `users_profile`.`f_name`, `users_profile`.`l_name`, `users_profile`.`im_type`, `users_profile`.`im_id` FROM `users`, `users_profile` where `users_profile`.`username`=`users`.`username` and `users`.`email`='$email' limit 1 ");
	$records = mysql_fetch_assoc($sql);
    //$records = mysql_fetch_assoc(mysql_query($sql));     
    // $result   = $connection->query($sql);
    // $records = $result->fetch_object();

    if($records){
        // $records["password"]="";
        return $records;
    }else{
        return false;
    }
}

 function httpGet($url){        
    $ch = curl_init();  
    curl_setopt($ch,CURLOPT_URL,$url);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
    $output=curl_exec($ch);
    $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_errors = curl_error($ch);
    curl_close($ch);

    $result = json_decode($output);
    // print_r($output);exit;
    //unset($output);
    if($result){
        return $result;
    }else{
        return $output;
    }
}




?>