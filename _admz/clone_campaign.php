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
	
	$sql = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id'";

	$publisherDataRows = mysql_query($sql);

    $values ="";
  
	$title = $campaign['title'].' - copy';

	// $sqlselect = "SELECT `id` FROM `campaigns` ORDER BY `id` desc limit 1";
	// $SelectDataRows = mysql_query($sqlselect);
	// while($data=mysql_fetch_assoc($SelectDataRows)){ 
	// 	$last_id=$data['id']+1;
	// 	$camp_sql = "INSERT INTO `campaigns` (`id`,`username`,`title`,`url`,`country`,`category`,`browser`,`os`,`origin`,`keyword`,`cpm`,`budget`,`status`,`allowed`,`domain_targeted`,`adult_content`,`allow_adult`,`start_date`,`end_date`,`delivery_speed`,`frequency_value`,`frequency_interval`,`dayparting`,`devices`,`devicebrand`,`connectiontype`,`mobilecarrier`,`publishertargeting`, `subidtargeting`, `daily_limit` , `daily_budget_limit`,`blacklisting`,`last_budget_applied`,`cloaking`, `previous_status`,`publishertargeting_all`) 
	// 	VALUES('$last_id','$campaign[username]','$title','$campaign[url]','$campaign[country]','$campaign[category]','$campaign[browser]','$campaign[os]','$campaign[origin]','$campaign[keyword]','$campaign[cpm]',null,'Pending','2','$campaign[domain_targeted]','$campaign[adult_content]','$campaign[allow_adult]','$campaign[start_date]','$campaign[end_date]','$campaign[delivery_speed]','$campaign[frequency_value]','$campaign[frequency_interval]','$campaign[dayparting]','$campaign[devices]','$campaign[devicebrand]','$campaign[connectiontype]','$campaign[mobilecarrier]','$campaign[publishertargeting]','$campaign[subidtargeting]','$campaign[daily_limit]', '$campaign[daily_budget_limit]','$campaign[blacklisting]',null,'$campaign[cloaking]', 'New','$campaign[publishertargeting_all]')";
	 
	// mysql_query($camp_sql);

	// //  $campaign_id = mysql_insert_id();
	// $campaign_id =$last_id;
	 // $campaign_id = 58179;
	 $camp_sql = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`category`,`browser`,`os`,`origin`,`keyword`,`cpm`,`budget`,`status`,`allowed`,`domain_targeted`,`adult_content`,`allow_adult`,`start_date`,`end_date`,`delivery_speed`,`frequency_value`,`frequency_interval`,`dayparting`,`devices`,`devicebrand`,`connectiontype`,`mobilecarrier`,`publishertargeting`, `subidtargeting`, `daily_limit` , `daily_budget_limit`,`blacklisting`,`last_budget_applied`,`cloaking`, `previous_status`,`publishertargeting_all`) 
	 VALUES('$campaign[username]','$title','$campaign[url]','$campaign[country]','$campaign[category]','$campaign[browser]','$campaign[os]','$campaign[origin]','$campaign[keyword]','$campaign[cpm]',null,'Pending','2','$campaign[domain_targeted]','$campaign[adult_content]','$campaign[allow_adult]','$campaign[start_date]','$campaign[end_date]','$campaign[delivery_speed]','$campaign[frequency_value]','$campaign[frequency_interval]','$campaign[dayparting]','$campaign[devices]','$campaign[devicebrand]','$campaign[connectiontype]','$campaign[mobilecarrier]','$campaign[publishertargeting]','$campaign[subidtargeting]','$campaign[daily_limit]', '$campaign[daily_budget_limit]','$campaign[blacklisting]',null,'$campaign[cloaking]', 'New','$campaign[publishertargeting_all]')";
  mysql_query($camp_sql);

  $campaign_id = mysql_insert_id();
  
	 if($campaign_id){
		 // Insert in publisher_subids for publisher data //
			while($row=mysql_fetch_assoc($publisherDataRows)){ 
				$values.= "("; 
					 $values.= "'"."$campaign_id"."'".",";
					 $values.= "'"."$row[publisher_id]"."'".",";
					 $values.= "'"."$row[publisher_subid]"."'".",";
					 $values.= "'"."$row[bid_adjustment]"."'"."";
					 $values.= "),";

			 }
			 $finalvaluesForInsertion = substr_replace($values ,"", -1);   
			 $query = 'insert into campaign_publisher_subids (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`)VALUES'.$finalvaluesForInsertion.'';
			
			 $query_result = mysql_query($query);

		 // Insert in campaign_domian for publisher data //

				$sql = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id'";
			 $campaignDataRows = mysql_query($sql);
			  while($row=mysql_fetch_assoc($campaignDataRows)){ 
				$valuesdomain.= "("; 
					 $valuesdomain.= "'"."$campaign_id"."'".",";
					 $valuesdomain.= "'"."$row[domain]"."'".",";
					 $valuesdomain.= "'"."$row[bid_adjustment]"."'"."";
					 $valuesdomain.= "),";

			 }
			
			 $finalvaluesFordomain = substr_replace($valuesdomain ,"", -1);   
			 $query1 = 'INSERT INTO campaign_domains as campaign_domains (`campaign_id`,`domain`,`bid_adjustment`)VALUES'.$finalvaluesFordomain.'';
			  $query_resul1t = mysql_query($query1);

		 echo $redirectTo = '/_admz/account_advertiser_edit_campaign.php?id='.$campaign_id."&cloned=true";exit;

	 }
	// }
	  

?>
                