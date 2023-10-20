<?php

if (!function_exists('saveCampaignHistory')) {
	// FUNCTION TO SAVE CAMPAIGN STATUS UPDATE HISTORY
	function saveCampaignHistory($username,$cid){

		$ip = get_client_ip();
		mysql_query("UPDATE `campaigns` SET `last_user_edit`='$username', `last_user_ip` = '$ip'  WHERE `id`='$cid' ");

	}
}

if (!function_exists('get_client_ip')) {
	// Function to get the client IP address
	function get_client_ip() {
	    $ipaddress = '';
	    if (getenv('HTTP_CLIENT_IP'))
	        $ipaddress = getenv('HTTP_CLIENT_IP');
	    else if(getenv('HTTP_X_FORWARDED_FOR'))
	        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
	    else if(getenv('HTTP_X_FORWARDED'))
	        $ipaddress = getenv('HTTP_X_FORWARDED');
	    else if(getenv('HTTP_FORWARDED_FOR'))
	        $ipaddress = getenv('HTTP_FORWARDED_FOR');
	    else if(getenv('HTTP_FORWARDED'))
	       $ipaddress = getenv('HTTP_FORWARDED');
	    else if(getenv('REMOTE_ADDR'))
	        $ipaddress = getenv('REMOTE_ADDR');
	    else
	        $ipaddress = 'SERVER';
	    return $ipaddress;
	}
}