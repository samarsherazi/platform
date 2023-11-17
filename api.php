<?php

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://platform.yeesshh.com/api/API_calls/get_id_yesh.php',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => array('id' => '211807','platform' => 'eureekkaa'),
  CURLOPT_HTTPHEADER => array(
    'key: b89f3a0305f20dc78466fa4a63d35ab5'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;

?>