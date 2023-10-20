<?
	if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
	if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
	$user = base64_decode($_COOKIE['PuTlogged']);
	require_once 'config.php';
	$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
	$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
	if($q[id]=='') { header('location: logout.php'); die(); }
	if($p[id]=='') { header('location: account_just_registered.php'); die(); }
	if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: logout.php'); die(); }
	if($q[status]=='Banned') { header('location: logout.php'); die(); }
	$id = (int)$_REQUEST['id'];

	if($q[usertype]!='admin'){$extra_condition = " AND `username`='$user' ";}
	$campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$id' $extra_condition "));
	$title = $campaign['title'].' - copy';
	  $camp_sql = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`category`,`browser`,`os`,`origin`,`keyword`,`cpm`,`budget`,`status`,`allowed`,`domain_targeted`,`adult_content`,`allow_adult`,`start_date`,`end_date`,`delivery_speed`,`frequency_value`,`frequency_interval`,`dayparting`,`devices`,`devicebrand`,`connectiontype`,`mobilecarrier`,`publishertargeting`, `subidtargeting`, `daily_limit` , `daily_budget_limit`,`blacklisting`,`last_budget_applied`,`cloaking`, `previous_status`) 
	  	 VALUES('$campaign[username]','$title','$campaign[url]','$campaign[country]','$campaign[category]','$campaign[browser]','$campaign[os]','$campaign[origin]','$campaign[keyword]','$campaign[cpm]',null,'Pending','2','$campaign[domain_targeted]','$campaign[adult_content]','$campaign[allow_adult]','$campaign[start_date]','$campaign[end_date]','$campaign[delivery_speed]','$campaign[frequency_value]','$campaign[frequency_interval]','$campaign[dayparting]','$campaign[devices]','$campaign[devicebrand]','$campaign[connectiontype]','$campaign[mobilecarrier]','$campaign[publishertargeting]','$campaign[subidtargeting]','$campaign[daily_limit]', '$campaign[daily_budget_limit]','$campaign[blacklisting]',null,'$campaign[cloaking]', 'New')";
        

        mysql_query($camp_sql);

        $campaign_id = mysql_insert_id();
        // $campaign_id = 58179;
        if($campaign_id){
        	echo $redirectTo = '/account_advertiser_edit_campaign.php?id='.$campaign_id;exit;

        }

?>
                