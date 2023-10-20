<?php

//CURL FUNCTIONS STARTS HERE
function httpGet($url)
{



	$url = 'https://www.yeesshh.com/wp-json/wp/v2/pages/3123';	
	$ch = curl_init($url);
	// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);	
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
         @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

	$output = curl_exec($ch);	

    $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_errors = curl_error($ch);


	curl_close($ch);		
	$response = json_decode($output,true);
     echo "output  "; print_r($output);
        echo "status_code  "; print_r($status_code);
        echo "curl_errors  "; print_r($curl_errors);exit;

    print_r($response);exit;

$json_url = 'https://www.yeesshh.com/wp-json/wp/v2/pages/3123';
$json = file_get_contents($json_url);
$data = json_decode($json, TRUE);
echo $data['content']['rendered'];


exit;

	$url="https://www.yeesshh.com/wp-json/wp/v2/pages/3123";
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
     @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_URL,$url);
    $result=curl_exec($ch);
    $posts = json_decode($result, true);

    print_r($result);exit;

    $ch = curl_init();  
    curl_setopt($ch,CURLOPT_URL,$url);

    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    $output=curl_exec($ch);
    $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);

    $curl_errors = curl_error($ch);
    curl_close($ch);
    

    
        $result = json_decode($output);
    
   

    return $result;
}
$content = httpGet('https://www.yeesshh.com/wp-json/wp/v2/pages/3123');

print_r($content);exit;