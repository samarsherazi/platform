<?php

$countrycode = $_POST['country'];

$countryarray = serialize($countrycode);

if($countrycode){

  $url = "https://yeesshh.com/cronjob/json/mobile_2days_json_wizard.php?country=$countryarray";

      $curl = curl_init();

      curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FRESH_CONNECT => false,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
      ));

      $response = curl_exec($curl);

      $someArray = json_decode($response, true);


      curl_close($curl);      

      $someArray = json_decode($response, true);

   
      $another = $someArray[data];

      

      if(!empty($another)){

        foreach ($another as $key => $value) {

              echo '<tr> 
                        <td>'.$value[0].'</td>
                        <td>'.$value[1].'</td>
                        <td>'.$value[2].'</td>
                        <td>'.$value[3].'</td>
                        <td>'.$value[4].'</td>
                    </tr>';
              

          }

        
      } 

} else {

  $url = 'https://yeesshh.com/cronjob/json/mobile_2days_json.php';

  $curl = curl_init();

  curl_setopt_array($curl, array(
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
  ));

  $response = curl_exec($curl);

  curl_close($curl);

  $someArray = json_decode($response, true);




  foreach ($someArray['data'] as $key => $value) {

    echo '<tr> 
        <td>'.$value[0].'</td>
        <td>'.$value[1].'</td>
        <td>'.$value[2].'</td>
        <td>'.$value[3].'</td>
        <td>'.$value[4].'</td>
    </tr>';
    
  }

}



  




 
?>