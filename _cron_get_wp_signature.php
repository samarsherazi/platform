<?php

require_once 'vendor/autoload.php';
 
//CURL FUNCTIONS STARTS HERE

    $url = 'https://www.yeesshh.com/wp-json/wp/v2/pages/3123';  
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
    $response = curl_exec($ch); 
    curl_close($ch);        
    $response = json_decode($response,true);
    $htmlSignature = $response['content']['rendered'];


    // print_r($response);exit;

    if ($htmlSignature) {
         // ============= empty signature file ===================== //    
        $handle = fopen ("logs/htmlsign.txt", "w+");
        fclose($handle);

         //======== write signature ===============//
        
        $file  = fopen("logs/htmlsign.txt", "a") or die("Unable to open file!");
        fwrite($file,$htmlSignature);
        fclose($file);

         ///  ========  read  signature ============//
        $SignatureHtml = fopen('logs/htmlsign.txt', 'r'); // don't need `or die()`
        echo $signatureVariable = fread($SignatureHtml, filesize('logs/htmlsign.txt'));
        fclose($file);

         echo "done";
    }
    exit;
    