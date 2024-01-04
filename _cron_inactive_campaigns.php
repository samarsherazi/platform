<?

// Running for backwards compatibility - where old campaigns have campaign budget setup FG
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

set_time_limit(0);
date_default_timezone_set('America/Los_Angeles');
require_once '_admz/helper.php';

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");

require 'function.php';

$ip = get_client_ip();
$dateCam = date("Y-m-d H:i:s",time());

$a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`<=(`cpm`/1000) AND (`status`='Active') AND `campaign_budget` = 1 and id > 0 ");


while($row = mysql_fetch_array($a)){
	$sql_update = "UPDATE `campaigns` SET `status`='Campaign Budget Reached', `last_user_edit`='Cron inactive a' WHERE `id`='$row[id]' AND `campaign_budget` = 1 AND `status` = 'Active'";
	mysql_query($sql_update, $link);
	
	echo "<br>$sql_update<br>ERROR:".mysql_errno($link) . ": " . mysql_error($link) . "\n";
	
	saveCampaignHistory("Cron cic A",$row['id']);

	$username = $row[username];
	$email = mysql_fetch_assoc(mysql_query("SELECT `id`,`email` FROM `users` WHERE `username`='$username'"));
	$em = $email[email];
	
	$subject = "Campaign Budget Reached for campaign :  ".$row[title];
	$text = '
	<p>The funds allocated for your campaign: '.$row[title].' have been spent.</p>
	<p>In order for your campaign to continue being displayed on <a href="https://mydsp.yeesshh.com">mydsp.yeesshh.com</a> please contact your Account Manager to add more funds.</p>
	<br><br>
	-----------------------------------<br>
	This is an automated email.<br>
	Please do not respond.
	';
	$headers  = 'MIME-Version: 1.0' . "\r\n";
	$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	$headers .= 'From: myDSP<noreply@yeesshh.com>' . "\r\n" .
	    'Reply-To: noreply@yeesshh.com' . "\r\n" .
	    'X-Mailer: PHP/' . phpversion();
	    
	
	mail($em,$subject,$text,$headers);

	$time = time();
	mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$row[username]','Funds depleted','Your campaign: ".$row[title]." has Campaign Budget Reached','warning','$time','1')");


	$message = $row['id'].", ".$row[title]." on ".$dateCam;
	$dataCam = array('status'=> 'campaign','message' => $message);
	//commented out - 20200331
	checkCreateUpdateBalanceHubspot($email[id],$dataCam);

}

/*
//20240104 - Pausing this as it is duplicated - this is also done from "_cron_advertiser_budget.php"
// CODE FOR CHECK USER.MONEY AND STOP ALL THE CAMPAIGNS IF USER DIDN'T HAVE ENOUGH FUNDS
//$u = mysql_query("SELECT * FROM `users` WHERE `money` <= 0 AND  usertype = 'advertiser' AND (status = 'Active' or status = 'Banned')");
$u = mysql_query("SELECT * FROM `users` WHERE `money` <= 0 AND  usertype = 'advertiser' AND (status = 'Active')");
while($user = mysql_fetch_array($u)){
echo "<br>uname:".$user['username'];
	$count_sql = "SELECT count(*) num_campaigns FROM `campaigns` WHERE `username` = '".$user['username']."' AND status IN  ('Active')";
	$u_count = mysql_query($count_sql);
	//echo "SELECT count(*) num_campaigns FROM `campaigns` WHERE id > 1000 AND `username` = '".$user['username']."' AND status <> 'Out of funds' \n ";
	while($user_count = mysql_fetch_array($u_count)){
		echo "<br>c:".$user_count["num_campaigns"];
		if($user_count["num_campaigns"] > 0){
			echo "<br>inside";
			$sqlUpdate = "UPDATE `campaigns` SET `status`='Advertiser Budget Reached' , `advertiser_limit_cross`= 1 , `last_user_edit`='Cron inactive B', `last_user_ip` = '$ip' WHERE `status` = 'Active' AND `username` = '".$user['username']."'";
			echo "<br>sql: $sqlUpdate";
/*	* /		
			if (!$result=mysql_query($sqlUpdate,$link)){
				echo "Error inserting/updating  description: " . mysql_error($link)."<br>";
				mail("fabricio@yeesshh.com", "error updating campaigns where Campaign Budget Reached ", "Error inserting/updating  description: $sqlUpdate" );
			} 			
			$check = checkCreateUpdateBalanceHubspot($user['id'],'exceeded');
/** /

            $fp =  fopen(__DIR__.'/logs/inactivecampaign.log', 'a');
            fwrite($fp, PHP_EOL ."______________________".date('Y-m-d h:i:s')."_____________________________".PHP_EOL );
            fwrite($fp, "FUNCTION NAME : cron inactive campaign".PHP_EOL );
            fwrite($fp, "USER NAME :".$user['username'].PHP_EOL );
            fwrite($fp, "USER DATA :".print_r($user,true).PHP_EOL );
            fwrite($fp, "USER COUNT :".print_r($user_count,true).PHP_EOL );
            fwrite($fp, "CONNECTION STRING : host:$ho user:$ur pass:$ps dbname:$db_name" .PHP_EOL );
            fwrite($fp, "SQL : $sqlUpdate" .PHP_EOL );
            fwrite($fp, "SQL COUNT: $count_sql" .PHP_EOL );
            fwrite($fp, "HOST NAME: ". gethostname() .PHP_EOL );
            fwrite($fp, "DIR NAME: ". dirname(__FILE__) .PHP_EOL );
            //fwrite($fp, "CALLER2 :".print_r(debug_backtrace(), true).PHP_EOL );
            fclose($fp);
			
		}
		
	}

}
/**/

// CODE FOR CHEKC USER.MONEY ENDS HERE
$stdate = date("Ymd");

$net_impressions = mysql_fetch_assoc(mysql_query("SELECT sum(impressions) AS `cnt` FROM `views_total_adn` WHERE `date`='$stdate' and `paid`<'2'"));  $net_impressions = $net_impressions[cnt];
$estimated_impressions = mysql_fetch_assoc(mysql_query("SELECT sum(impressions) AS `cnt` FROM `views_total_adn` USE INDEX(date) WHERE `date`='$stdate'")); $estimated_impressions = $estimated_impressions[cnt];
$gross_impressions = mysql_fetch_assoc(mysql_query("SELECT sum(`times`) as `sm` FROM `views_today_adn`")); $gross_impressions = $gross_impressions[sm];
$net_cost = mysql_fetch_assoc(mysql_query("SELECT sum(`cpm`) as `sm` FROM `views_total_adn` WHERE `date`='$stdate' and `paid`<'2' ")); $net_cost = $net_cost[sm];
$gross_cost = mysql_fetch_assoc(mysql_query("SELECT sum(`cpm`) as `sm` FROM `views_total_adn` USE INDEX(date) WHERE `date`='$stdate' ")); $gross_cost = $gross_cost[sm];
$net_revenue = mysql_fetch_assoc(mysql_query("SELECT sum(`rpm`) as `sm` FROM `views_total_adn` USE INDEX(date) WHERE `date`='$stdate' and `paid`<'2' ")); $net_revenue = $net_revenue[sm];

$gross_revenue = mysql_fetch_assoc(mysql_query("SELECT sum(`rpm`) as `sm` FROM `views_total_adn` USE INDEX(date) WHERE `date`='$stdate' ")); $gross_revenue = $gross_revenue[sm];

$gross_margin = $net_revenue - $net_cost; //$gross_margin = number_format($gross_margin,4);

$test = mysql_fetch_assoc(mysql_query("SELECT * FROM `general_stats` WHERE `date`='$stdate'"));

if($test[id]==''){
	mysql_query("INSERT INTO `general_stats` VALUES('','$stdate','$net_impressions','$estimated_impressions','$gross_impressions','$net_cost','$gross_cost','$net_revenue','$gross_revenue','$gross_margin')");

} else {
	mysql_query("UPDATE `general_stats` SET 
	`net_impressions`='$net_impressions', 
	`estimated_impressions`='$estimated_impressions', 
	`gross_impressions`='$gross_impressions', 
	`net_cost`='$net_cost', 
	`gross_cost`='$gross_cost', 
	`net_revenue`='$net_revenue', 
	`gross_revenue`='$gross_revenue', 
	`gross_margin`='$gross_margin
	'WHERE `date`='$stdate'");

}


echo 'k';
?>