<h2>// Yesshh Hits required for mapping (Yeesshh To MyDsp)</h2>
<?php
require_once 'config.php';
;
	// echo $start_limit; die;
$query = mysql_query("SELECT email FROM `users`");
	echo "<pre>";
	$dsp = array();
	 while($dspUsers = mysql_fetch_assoc($query)){
	 	$dsp[] = $dspUsers['email'];		
	}
	$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
	$getYesToken = hitCurl($yes_login);

	$eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";	
	$getEurekaToken = hitCurl($eureka_login);

		if(!empty($getYesToken)){
		$yesuser = array();
		$yesuserData = array();
		for($i=1;$i<=5000;$i++){
			if($i == 1){
				$yesUsersApi = "https://login.yeesshh.com/admin/api/Advertiser/?token=".$getYesToken."&range=0-200";
				$listYesUsers = hitCurl($yesUsersApi); 
				if(!empty($listYesUsers)){
					$jsonDecode = json_decode($listYesUsers, true);
					foreach ($jsonDecode['response'] as $key => $value) {
						$yesuser[] = $value['email'];

					}
				}
			}
			else if($i % 200 == 0){
				$yesUsersApi = "https://login.yeesshh.com/admin/api/Advertiser/?token=".$getYesToken."&range=".$i."-200";
				$listYesUsers = hitCurl($yesUsersApi); 
				if(!empty($listYesUsers)){
					$jsonDecode = json_decode($listYesUsers, true);
					foreach ($jsonDecode['response'] as $key => $value) {
						$yesuser[] = $value['email'];
					}
				}
			}
		}
	}
	$countYusers = count($yesuser);
	$unmatchedDspUsers = array_diff($yesuser, $dsp);  
	// echo "<pre>";
	// print_r($unmatchedDspUsers); die;
	$unmatchedDspUsers = count($unmatchedDspUsers);
echo "Platform Yeesshh Users: ".$countYusers."<br />"; 
$getStartYLimit  = mysql_query("SELECT count(*) as total_y_hits FROM `users_platform_ranges` where platform_name='YesToMydsp'");

	$useYlmt = mysql_fetch_assoc($getStartYLimit);


$total_yhits = ceil($unmatchedDspUsers/5);
$total_yhits_done = $useYlmt['total_y_hits'];
$total_yhits_pending =  $total_yhits - $useYlmt['total_y_hits'];
echo "Total Missing User In mydsp: ". $unmatchedDspUsers. "<br />";
echo "Total Refresh hits required: ". $total_yhits. "<br />";
echo "Refresh hits done: ". $total_yhits_done."<br />"; 
echo "Refresh hits pending: ". $total_yhits_pending."<br />";

echo "<h2>// Eureekkaa Hits required for mapping (Eureekkaa To MyDsp)</h2> <br />";

	if(!empty($getEurekaToken)){
		$eurekauser = array();
		$eurekauserData = array();
		for($i=1;$i<=5000;$i++){
			if($i == 1){
				$eurekausersApi = "https://login.eureekkaa.com/admin/api/Advertiser/?token=".$getYesToken."&range=0-200";
				$listEurekaUsers = hitCurl($eurekausersApi); 
				if(!empty($listEurekaUsers)){
					$jsonDecode = json_decode($listEurekaUsers, true);
					foreach ($jsonDecode['response'] as $key => $value) {
						$eurekauser[] = $value['email'];

					}
				}
			}
			else if($i % 200 == 0){
				$eurekausersApi = "https://login.eureekkaa.com/admin/api/Advertiser/?token=".$getYesToken."&range=".$i."-200";
				$listEurekaUsers = hitCurl($eurekausersApi); 
				if(!empty($listEurekaUsers)){
					$jsonDecode = json_decode($listEurekaUsers, true);
					foreach ($jsonDecode['response'] as $key => $value) {
						$eurekauser[] = $value['email'];
					}
				}
			}
		}		
	}

	$countEusers = count($eurekauser);
	echo "Platform Eureekkaa Users: ".$countEusers."<br />";
	$unmatchedEDspUsers = array_diff($eurekauser, $dsp);  
	$unmatchedEDspUsers = count($unmatchedEDspUsers);
	$getStartELimit  = mysql_query("SELECT count(*) as total_E_hits FROM `users_platform_ranges` where platform_name='eureekkaaToMydsp'");
	$useElmt = mysql_fetch_assoc($getStartELimit);

$total_Ehits = ceil($unmatchedEDspUsers/5);
$total_Ehits_done = $useElmt['total_E_hits'];
$total_Ehits_pending =  $total_Ehits - $useElmt['total_E_hits'];
echo "Total Missing User In mydsp: ". $unmatchedEDspUsers. "<br />";
echo "Total Refresh hits required: ". $total_Ehits. "<br />";
echo "Refresh hits done: ". $total_Ehits_done."<br />"; 
echo "Refresh hits pending: ". $total_Ehits_pending."<br />";die;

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
return $resp;
}		