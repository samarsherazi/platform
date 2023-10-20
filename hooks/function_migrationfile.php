<?php

function httpPost($url,$data){
 	$post_json = json_encode($data);
 	// print_r($post_json);exit;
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

 		$response = new stdClass;
 		$response->data = $data;
 		$response->output = $output;
 		$response->curl_errors = $curl_errors;
 		$response->status_code = $status_code;
 		

 		return $response;
 	}

 }


if(function_exists( "httpGet" ) === false){
      //echo "does not exist";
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
}



function createEngagements($vid,$email,$subject,$sender,$timestamp){


	$dataObj =  new stdClass;
	$engagement = new stdClass;
	$associations = new stdClass;
	$metadata = new stdClass;
	$from = new stdClass;
	$to = new stdClass;

	$engagement->active = true;
	$engagement->type = 'EMAIL';
	$engagement->ownerId = '31882824';
	$engagement->timestamp = round(microtime(true) * 1000);

	$associations->contactIds = [$vid];




	$from->email = $sender;
	// $from->firstName = "Hey";
	// $from->lastName = "There";

	$to = [ 'email'=>$email ];

	$metadata->from  = $from;
	$metadata->to[]  = $to;
	$metadata->cc  = [];
	$metadata->bcc  = [];
	$metadata->subject  = $subject;

	$dataObj->engagement = $engagement;
	$dataObj->associations = $associations;
	$dataObj->metadata = $metadata;


	$url = "https://api.hubapi.com/engagements/v1/engagements?hapikey=add59d28-aa68-4430-93de-1424fdac34af";
	$output = httpPost($url,$dataObj);

	// print_r($finalwords);
	return $output;       
} 


    ?>