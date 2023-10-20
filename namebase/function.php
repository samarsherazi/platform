<?php
function SheetDetails_get($client){
  $service = new Google_Service_Sheets($client);
  $spreadsheetId = "1j3EtRlyRmdvcGHJ-dxU0bABWjg3mWFUoPR1HNdgvFts";
  // for sheet 2, uncomment this and comment the all $range variable //
  $range = 'Sheet1';
  
  // for sheet 2, uncomment this and comment the all $range variable //
  //$range = 'Sheet2';
   
   // for sheet 3, uncomment this and comment the all $range variable //
  //$range = 'Sheet3';
  
  $response = $service->spreadsheets_values->get($spreadsheetId, $range);
  $values = $response->getValues();
    unset($values[0]);
    if($values){
    return $values;
  }else{
    return 0;
  }
}

function purchaseDomainApi($domain,$data){
  $file = fopen('log/namebase.log', 'a');

  fwrite($file, "\n\r ========".date('Y-m-d h:i:s')."Nambasepost ==========-\n\r");


    $datapost = json_encode($data);




    fwrite($file, "\n\r Domain Name: -\n\r");
  fwrite($file, print_r($domain,1));
    fwrite($file, "\n\r REQUSET DATA:  -\n\r");
  fwrite($file, print_r($datapost,1));

  $curl = curl_init();
  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://www.namebase.io/api/v0/auction/'.$domain.'/bid',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS =>$datapost,
    CURLOPT_HTTPHEADER => array(
      'Content-Type: application/json',
      'Authorization: Basic YWU3MzUxNmFjZDE2ZDM1MDNmNTc5ZjlhZjI2MTg4MTAxMDI2NjgzYWM5NDNiOWRiODMwNzgzOTE1NTE0MzQ2NDowMjQzYjc1Y2Y2YzA4MzZmY2MyMGRhZWZiNWNkYzdlZjMyMDZmNDA2NGRiMDMyODNhMDZhOTk1MjFjYzhkNDE4',
      'Cookie: namebase-ing=1637817739.395.38.546868'
    ),
  ));
  $response = curl_exec($curl);
  curl_close($curl);
  $reult = json_decode($response);
  fwrite($file, "\n\r Result:-\n\r");
  fwrite($file, print_r($reult,1));
  fwrite($file, "-\n\r========End==========-\n\r");
  fclose($file);
  return $reult;
}


function updateSheet($client,$response,$id){
   $id =$id+1;
   $service = new Google_Service_Sheets($client);
   $spreadsheetId = "1j3EtRlyRmdvcGHJ-dxU0bABWjg3mWFUoPR1HNdgvFts";
      //// for sheet 1 ///
   $range = 'Sheet1!E'.$id.':F'.$id.'';
       //// for sheet 2  ///
   //$range = 'Sheet2!D'.$id.':E'.$id.'';

   ///// for sheet 3 ///
   //$range = 'Sheet3!D'.$id.':E'.$id.'';
   
   $values = [
    ["$response","1"],
   ];
   $body = new Google_Service_Sheets_ValueRange([
      "values" => $values
   ]);
   $params = [
    'valueInputOption' => 'RAW'
   ];
  $result = $service->spreadsheets_values->update(
     $spreadsheetId,
     $range,
     $body,
     $params
   );
   echo "<br>";
   echo "API RESPONSE:";
   echo $response;
   echo "<br>";
   echo "Row Number(more by 1 point)===:".$id;
   echo "<br>";
   echo "====================";
} 



?>