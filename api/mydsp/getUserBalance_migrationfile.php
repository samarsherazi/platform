<?php
	require_once '../../config_migrationfile.php';
	require_once '../../function_migrationfile.php';


function hitCurl($url){
  $cookie_file_path = "tmp/cookies.txt";
  $agent            = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:61.0) Gecko/20100101 Firefox/61.0";
  $headers[] = "Accept: */*";
  $headers[] = "Connection: Keep-Alive";
  $ch = curl_init();
  curl_setopt($ch, CURLOPT_HTTPHEADER,  $headers);
  curl_setopt($ch, CURLOPT_HEADER,  0);
  curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  curl_setopt($ch, CURLOPT_USERAGENT, $agent);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
  curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie_file_path);
  curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie_file_path);
  curl_setopt($ch, CURLOPT_URL,$url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $resp = curl_exec($ch);
  curl_close ($ch);
  

   $myfile = fopen("logs/platform.log", "a");
    fwrite($myfile, "---------------------------Platform api ".date('Y-m-d h:i:s')."----------------------------------\n\r");
    fwrite($myfile, print_r($url,true));
    fwrite($myfile, print_r($resp,true));
    fwrite($myfile, print_r($curl_errors,true));
    fwrite($myfile, "\n\r");
    fwrite($myfile, "#######################################################Platform ENDS HERE #######################################################\n\r");
    fclose($myfile);
  return $resp;
}
$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
$yeesshhToken = hitCurl($yes_login);
$eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
$erkToken = hitCurl($eureka_login);

$response = new stdClass;

if(count($_POST['emails'])){

  $advResponse = array();
  foreach ($_POST['emails'] as $key => $value) {
    $isMapped = 0;

    $userDetails = mysql_query("SELECT id,money FROM users  WHERE  email = '".$value."'");
    $dspCamp = mysql_fetch_assoc($userDetails);
    $mydspMoney = $dspCamp['money'] ? : 0;
    
    $getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$dspCamp["id"]." and platform_name = 'my.yeesshh'");
    $getAdvertiserId1 = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$dspCamp["id"]." and platform_name = 'eureekkaa'");
    $eurrekabalance = 0.00;
    $Yeesshbalance = 0.00;

    if(mysql_num_rows($getAdvertiserId1) > 0){
      $isMapped++;
      $getPlatform_id = mysql_fetch_assoc($getAdvertiserId1); 
       // $eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
           // $getEurekaToken = $_GET['erkToken'];
      if(!empty($erkToken)){
        $getBalanceEuureeka = json_decode(hitCurl("https://login.eureekkaa.com/admin/api/Advertiser/?token=".$erkToken."&filters=search:".$getPlatform_id['platform_user_id'])); 

        // print_r($getBalanceEuureeka);
           if(!empty($getBalanceEuureeka)){
              // $getBalanceEuureeka1 = json_decode($getBalanceEuureeka);
              $eurrekabalance = $getBalanceEuureeka->response->{$getPlatform_id['platform_user_id']}->balance;
           }else{
            $eurrekabalance = 0.00;
           }
      }

    }

    if(mysql_num_rows($getAdvertiserId) > 0){
      $isMapped++;
      $getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
         // $yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
         // $getYesToken = $_GET['yeesshhToken'];
      $getBalanceYeessh = json_decode(hitCurl("https://login.yeesshh.com/admin/api/Advertiser/?token=".$yeesshhToken."&filters=search:".$getPlatform_id['platform_user_id']));

      // print_r($getBalanceYeessh->response);
       if(!empty($getBalanceYeessh)){
                // $getBalanceYeesshh1 = json_decode($getBalanceEuureeka);
                $Yeesshbalance = $getBalanceYeessh->response->{$getPlatform_id['platform_user_id']}->balance;
             }else{
              $Yeesshbalance = 0.00;
             } 
    
    } 
    $balanceTotal =  $mydspMoney + $eurrekabalance + $Yeesshbalance ;
    $advResponse['email'] = $value;
    $advResponse['balance'] = number_format($balanceTotal,2);
    $advResponse['balanceMydsp'] = number_format($mydspMoney,2);
    $advResponse['balanceDsp'] = number_format($Yeesshbalance,2);
    $advResponse['balanceErk'] = number_format($eurrekabalance,2);
    $advResponse['isMapped'] = $isMapped;

    $data[] = $advResponse;
  // code...
  } 

  $response->status = 200;
  $response->data = $data; 

}else{
  $response->status = 400;
  $response->data = array();
}
		
	print_r(json_encode($response));
		
exit;
          //-======================================For yeesshh===========================//
