<?php
require_once 'config.php';
require_once 'function_hub_next_batch.php';
$getStartLimit  = mysql_query("SELECT start_range FROM `users_platform_ranges` where platform_name='hubspot_map' order by start_range desc limit 1");
$numrows = mysql_num_rows($getStartLimit);
if($numrows == 0){
	$start_limit = 0;

}else{
	$uselmt = mysql_fetch_assoc($getStartLimit);
	$start_limit = $uselmt['start_range'];
}
$query = mysql_query("SELECT id, email, username FROM `users` limit $start_limit, 100");
$dsp = array();
 while($dspUsers = mysql_fetch_assoc($query)){
	 	$dsp[] = $dspUsers;
	}
	echo "<pre>";
	print_r($dsp);
	
	$totalDspUsers = count($dsp);

	// echo "<pre>"; print_r($totalDspUsers); die;
	if(!empty($dsp)){
		$count = ($totalDspUsers % 100 == 0) ? 100 : $totalDspUsers;	
		$j = 1;
		foreach ($dsp as $key => $value) {
			$set_limit = ($j == $totalDspUsers) ? $start_limit+$count : 0;
			$checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccountSignup($value['id']);	
			echo "<pre>";
			print_r($checkCreateUpdateHubspotAccount);			
			if(isset($checkCreateUpdateHubspotAccount[vid]) && !empty($checkCreateUpdateHubspotAccount[vid])){
				// mysql_query("INSERT INTO `platform_single_record_insertion` (`user_id`,`email`,`type`) VALUES('$checkCreateUpdateHubspotAccount[vid]','$email','hubspotFromYesToMydsp')");
				
			}elseif(isset($checkCreateUpdateHubspotAccount['status']->identityProfile)){
				$error = $checkCreateUpdateHubspotAccount['status']->errors[0]->message;
				mysql_query("INSERT INTO `mapping_user_error` (`email`,`username`,`error_message`,`platform_name`) VALUES('$value[email]','$value[username]','$error','hubspot')");
			}else{
				$fp = fopen('logs/hubspotYestoMydsp.log',"a");
				fwrite($fp,print_r("================Error generated at ".date("Y-m-d H:i:s")."================="."\n",1));
				fwrite($fp,print_r("================Mapping: hubspotYestoMydsp================="."\n",1));
				fwrite($fp,print_r("================Data Requested================="."\n",1));
				fwrite($fp,print_r($checkCreateUpdateHubspotAccount,1));
				fwrite($fp,print_r("================================Error closed==============================="."\n",1));
				fclose($fp);  
			}
			if($j == $totalDspUsers){

				// mysql_query("INSERT INTO `users_platform_ranges` (`user_id`,`platform_id`,`platform_name`,`start_range`) VALUES('$value[id]','$checkCreateUpdateHubspotAccount[vid]','hubspot_map','$set_limit')");

			}
			$j++;	
		}
	}

	 

die;