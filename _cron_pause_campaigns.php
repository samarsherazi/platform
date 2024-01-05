<?

	// CRON JOB TO PAUSE THE CAMPAIGNS THAT REACH THEIR DAILY CAPPING LIMITS, RUNS EVERY MINTUTE FG
	// we are setting daily_limit_cross = 1 (flagging that daily limit reached) 
	// and advertiser_limit_cross = 0 (flagging that advertiser limit not reached)
	// this way we avoid overlapping pausing

	error_reporting(0);
	date_default_timezone_set('America/Los_Angeles');
	require_once '_admz/helper.php';

	$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

	$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
	mysql_select_db("$db_name")or die("cannot select DB");
	$ip = get_client_ip();

	//////////////////////////////////////////////
	//Pausing Due To Daily Impression Cap Reached
	//////////////////////////////////////////////
	$sqlquery = "UPDATE `campaigns` SET `status`='Daily Impression Cap Reached', `advertiser_limit_cross`=0, `daily_limit_cross` = 1 , `last_user_edit`='Cron cpc', `last_user_ip` = '$ip'  WHERE ( `today_impressions` > `daily_limit` AND `daily_limit` > 0 ) AND `status` = 'Active'  ";
	//$sqlquery = "UPDATE `campaigns` SET `status`='Daily Impression Cap Reached',  `advertiser_limit_cross`=0, `daily_limit_cross` = 1 , `last_user_edit`='Cron cpc', `last_user_ip` = '$ip'  WHERE ( `today_impressions` > `daily_limit` AND `daily_limit` > 0 ) OR (`today_spent` > `daily_budget_limit` AND `daily_budget_limit` > 0) AND `status` = 'Active'  ";
	$fp =  fopen(__DIR__.'/logs/pause_campaign.log', 'a');
    fwrite($fp, PHP_EOL ."______________________".date('Y-m-d h:i:s')."_____________________________".PHP_EOL );
    fwrite($fp, "FUNCTION NAME : cron auto Pause campaign".PHP_EOL );
    fwrite($fp, "Query :".$sqlquery.PHP_EOL );
	fclose($fp);

	$query = mysql_query($sqlquery,$link);
	$num_affected_rows = mysql_affected_rows();
	
	if($num_affected_rows > 0){
		$strMail = "NumAffectedRows: ".mysql_affected_rows();
		$selectQuery1 = mysql_query("SELECT LAST_INSERT_ID() as last_id ",$link);

		while ($row1 = mysql_fetch_assoc($selectQuery1)){
			
			$strMail.= "Last Inserted ID: ".$row1[last_id];
		}
		
		$fp =  fopen(__DIR__.'/logs/pause_campaign.log', 'a');
        fwrite($fp, "Query :".print_r($query).PHP_EOL );
        fwrite($fp, "Number of Row Affected :".print_r($num_affected_rows).PHP_EOL );
		fclose($fp);


		mail("fabricio@yeesshh.com", "Paused Campaigns - Daily Impression Cap Reached", $strMail);

	}
	echo "K $strMail";

	//////////////////////////////////////////////
	//Pausing Due To Daily Spending Cap Reached
	//////////////////////////////////////////////
	$sqlquery = "UPDATE `campaigns` SET `status`='Daily Budget Cap Reached', `advertiser_limit_cross`=0, `daily_limit_cross` = 1 , `last_user_edit`='Cron cpc', `last_user_ip` = '$ip'  WHERE (`today_spent` > `daily_budget_limit` AND `daily_budget_limit` > 0) AND `status` = 'Active'  ";
	//$sqlquery = "UPDATE `campaigns` SET `status`='Daily Impression Cap Reached',  `advertiser_limit_cross`=0, `daily_limit_cross` = 1 , `last_user_edit`='Cron cpc', `last_user_ip` = '$ip'  WHERE ( `today_impressions` > `daily_limit` AND `daily_limit` > 0 ) OR (`today_spent` > `daily_budget_limit` AND `daily_budget_limit` > 0) AND `status` = 'Active'  ";
	$fp =  fopen(__DIR__.'/logs/pause_campaign.log', 'a');
    fwrite($fp, PHP_EOL ."______________________".date('Y-m-d h:i:s')."_____________________________".PHP_EOL );
    fwrite($fp, "FUNCTION NAME : cron auto Pause campaign".PHP_EOL );
    fwrite($fp, "Query :".$sqlquery.PHP_EOL );
	fclose($fp);

	$query = mysql_query($sqlquery,$link);
	$num_affected_rows = mysql_affected_rows();
	
	if($num_affected_rows > 0){
		$strMail = "NumAffectedRows: ".mysql_affected_rows();
		$selectQuery1 = mysql_query("SELECT LAST_INSERT_ID() as last_id ",$link);

		while ($row1 = mysql_fetch_assoc($selectQuery1)){
			
			$strMail.= "Last Inserted ID: ".$row1[last_id];
		}
		
		$fp =  fopen(__DIR__.'/logs/pause_campaign.log', 'a');
        fwrite($fp, "Query :".print_r($query).PHP_EOL );
        fwrite($fp, "Number of Row Affected :".print_r($num_affected_rows).PHP_EOL );
		fclose($fp);


		mail("fabricio@yeesshh.com", "Paused Campaigns - Daily Budget Cap Reached", $strMail);

	}
	echo "K $strMail";

?>