<?
die();
//die;
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set('America/Los_Angeles');


$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");

function GetKey($key, $array) {
    if (is_array($array)) {
        foreach ($array as $k => $v) {
            if ($k == $key) {
                return $v;
            } elseif (is_array($v)) {
                return GetKey($key, $v);
            }
        }
    } else {
        return false;
    }
}


// $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`<=(`cpm`/1000) AND (`status`='Active' OR `status`='Paused')");

// while($row = mysql_fetch_array($a)){
// 					mysql_query("UPDATE `campaigns` SET `status`='Out of funds' WHERE `id`='$row[id]'");

// 					$username = $row[username];
// 					$email = mysql_fetch_assoc(mysql_query("SELECT `email` FROM `users` WHERE `username`='$username'"));
// 					$em = $email[email];
					
// 					$subject = "Your campaign: ".$row[title]." is out of funds.";
// 					$text = '
// 					<p>The funds allocated for your campaign: '.$row[title].' have been spent.</p>
// 					<p>In order for your campaign to continue being displayed on <a href="https://mydsp.yeesshh.com">mydsp.yeesshh.com</a> please contact your Account Manager to add more funds.</p>
// 					<br><br>
// 					-----------------------------------<br>
// 					This is an automated email.<br>
// 					Please do not respond.
// 					';
// 					$headers  = 'MIME-Version: 1.0' . "\r\n";
// 					$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
// 					$headers .= 'From: myDSP<noreply@yeesshh.com>' . "\r\n" .
// 					    'Reply-To: noreply@yeesshh.com' . "\r\n" .
// 					    'X-Mailer: PHP/' . phpversion();
					    
					
// 					mail($em,$subject,$text,$headers);


// $time = time();
// mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$row[username]','Funds depleted','Your campaign: ".$row[title]." is out of funds.','warning','$time','1')");

// }

$stdate = date("Ymd");

$stats = array();

$net_impressions = mysql_query("SELECT sum(impressions) AS `cnt` , sum(`cpm`) as `sm` , `advertiser_owner` , `publisher_owner` FROM `view_total_tmp` WHERE `date`='$stdate' and `paid`<'2' GROUP By `publisher_owner` , `advertiser_owner` ");  


while ($row = mysql_fetch_assoc($net_impressions)) {

	$stats[$row['advertiser_owner']][$row['publisher_owner']]['values']['net_cost'] = $row['sm']; //array('net_cost'=> $row['sm'] , 'net_impressions'=> $row['cnt'] );
	$stats[$row['advertiser_owner']][$row['publisher_owner']]['values']['net_impressions'] = $row['cnt'];

}



// $net_cost = $net_impressions[sm];
// $net_impressions = $net_impressions[cnt];

$estimated_impressions = mysql_query("SELECT sum(impressions) AS `cnt` , sum(`cpm`) as `sm` , `advertiser_owner` , `publisher_owner` FROM `view_total_tmp` USE INDEX(date) WHERE `date`='$stdate'  GROUP By `publisher_owner` , `advertiser_owner`");

while ($row = mysql_fetch_assoc($estimated_impressions)) {
	$stats[$row['advertiser_owner']][$row['publisher_owner']]['values']['estimated_impressions'] = $row['cnt'];   //array('estimated_impressions'=> $row['cnt'] , 'gross_cost'=> $row['sm'] );
	$stats[$row['advertiser_owner']][$row['publisher_owner']]['values']['gross_cost'] = $row['sm'];

}


$estimated_impressions = $estimated_impressions[cnt];
$gross_cost = $estimated_impressions[sm];



$gross_impressions = mysql_query("SELECT sum(`times`) as `sm` , `advertiser_owner` , `publisher_owner` FROM `views_today_tmp`  GROUP By `publisher_owner` , `advertiser_owner`"); 

while ($row = mysql_fetch_assoc($gross_impressions)) {
	$stats[$row['advertiser_owner']][$row['publisher_owner']]['values']['gross_impressions'] = $row['sm'] ;//array('gross_impressions'=> $row['sm'] );
	
}

$gross_impressions = $gross_impressions[sm];


$net_revenue = mysql_query("SELECT sum(`cpm`) as `sm`  , `advertiser_owner` , `publisher_owner` FROM `views_advertiser_tmp` USE INDEX(date) WHERE `date`='$stdate' and `paid`<'2' GROUP By `publisher_owner` , `advertiser_owner` "); 

while ($row = mysql_fetch_assoc($net_revenue)) {
	$stats[$row['advertiser_owner']][$row['publisher_owner']]['values']['net_revenue'] = $row['sm'];//array('net_revenue'=> $row['sm'] );
}


$gross_revenue = mysql_query("SELECT sum(`cpm`) as `sm`  , `advertiser_owner` , `publisher_owner` FROM `views_advertiser_tmp` USE INDEX(date) WHERE `date`='$stdate' GROUP By `publisher_owner` , `advertiser_owner` "); 


while ($row = mysql_fetch_assoc($gross_revenue)) {
	$stats[$row['advertiser_owner']][$row['publisher_owner']]['values']['gross_revenue'] = $row['sm']; //array('gross_revenue'=> $row['sm'] )
}


$gross_revenue = $gross_revenue[sm];
// $gross_margin = $net_revenue - $net_cost; //$gross_margin = number_format($gross_margin,4);



foreach ($stats as $key => $value) {
	$advertiser_owner = $key;
	foreach ($value as $key => $pub) {
		$publisher_owner = $key;
	}
	$sts = GetKey('values',$value);

	// print_r($sts);exit;
	// $sts['net_cost']
	// $sts[net_impressions]
	// $sts[estimated_impressions]
	// $sts[gross_cost]
	// $sts[gross_impressions]
	// $sts[net_revenue]
	// $sts[gross_revenue]
	$gross_margin  = $sts[net_revenue] - $sts[net_cost];
	$test = mysql_fetch_assoc(mysql_query("SELECT * FROM `general_stats_tmp` WHERE `date`='$stdate' AND `publisher_owner` = '".$publisher_owner."' AND `advertiser_owner` = '".$advertiser_owner."' "));



	if($test[id]==''){
// print_r("INSERT INTO `general_stats_tmp` VALUES('','$stdate','$sts[net_impressions]','$sts[estimated_impressions]','$sts[gross_impressions]','$sts[net_cost]','$sts[gross_cost]','$sts[net_revenue]','$sts[gross_revenue]','$gross_margin','advertiser_owner', '$publisher_owner')");exit;
		// echo "INSERT INTO `general_stats_tmp` VALUES('','$stdate','$sts[net_impressions]','$sts[estimated_impressions]','$sts[gross_impressions]','$sts[net_cost]','$sts[gross_cost]','$sts[net_revenue]','$sts[gross_revenue]','$gross_margin','$advertiser_owner', '$publisher_owner')";exit;
		mysql_query("INSERT INTO `general_stats_tmp` VALUES('','$stdate','$sts[net_impressions]','$sts[estimated_impressions]','$sts[gross_impressions]','$sts[net_cost]','$sts[gross_cost]','$sts[net_revenue]','$sts[gross_revenue]','$gross_margin','$advertiser_owner', '$publisher_owner')");
	}else{


		mysql_query("UPDATE `general_stats_tmp` SET 
		`net_impressions`='$sts[net_impressions]', 
		`estimated_impressions`='$sts[estimated_impressions]', 
		`gross_impressions`='$sts[gross_impressions]', 
		`net_cost`='$sts[net_cost]', 
		`gross_cost`='$sts[gross_cost]', 
		`net_revenue`='$sts[net_revenue]', 
		`gross_revenue`='$sts[gross_revenue]', 
		`gross_margin`='$gross_margin'
		WHERE `date`='$stdate' AND `publisher_owner` = '".$publisher_owner."' AND `advertiser_owner` = '".$advertiser_owner."' ");

	}
}
echo 'k';
exit;

$test = mysql_fetch_assoc(mysql_query("SELECT * FROM `general_stats_tmp` WHERE `date`='$stdate'"));





if($test[id]==''){

// mysql_query("INSERT INTO `general_stats_tmp` VALUES('','$stdate','$net_impressions','$estimated_impressions','$gross_impressions','$net_cost','$gross_cost','$net_revenue','$gross_revenue','$gross_margin')");

} else {


// mysql_query("UPDATE `general_stats_tmp` SET 
// `net_impressions`='$net_impressions', 
// `estimated_impressions`='$estimated_impressions', 
// `gross_impressions`='$gross_impressions', 
// `net_cost`='$net_cost', 
// `gross_cost`='$gross_cost', 
// `net_revenue`='$net_revenue', 
// `gross_revenue`='$gross_revenue', 
// `gross_margin`='$gross_margin
// 'WHERE `date`='$stdate'");

/*
if($test[net_cost] > $net_cost){
	mail("fabricio@yeesshh.com", "GEN STATS - updating with less ".date("Ymd H:i:s"), "test_net_cost: ".$test[net_cost]." \n net_cost: $net_cost \n old:".print_r($test, true)."bad: SELECT sum(`cpm`) as `sm` FROM `views_total_adn` WHERE `date`='$stdate' and `paid`<'2'n mew: UPDATE `general_stats_tmp` SET 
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
*/	
}


echo 'k';
?>