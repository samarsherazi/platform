<?
die();
error_reporting("e_all");
date_default_timezone_set('America/Los_Angeles');

$start_time = date("Ymd H:i:s");

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");
$countImp = 0;
$countCon = 0;
$date = date('Ymd', strtotime('-7 days', strtotime(date('Y-m-d'))));
$campaigns_postback = $campaigns_autoblacklisted = array();

//the objective of this script is to automatically blacklist any subid which is not performing or converting
//this is ideal for campaigns which we are media buying (we buy CPM to CPA)

//we obtain the number of campaigns have the auto blacklisting enabled
$num_potential_blocks = $num_subid_blocked = $num_subid_removed = 0;

$a = mysql_query("SELECT * FROM `campaigns` WHERE `blacklisting` > 0 and `status` = 'Active'");
	while($row=mysql_fetch_array($a)){

		//we obtain the subids which have reached the min number of impressions needed to blacklist
		$views = mysql_query("SELECT sum(impressions) as impSum ,`publisher` ,`domain` ,`advertiser` , `date`  FROM `views_total_adn` WHERE `campaign` = '$row[id]' AND `date` >= '$date'   GROUP BY  `publisher` , `domain` HAVING sum(impressions) >= $row[blacklisting]");

		$conversion = mysql_query("SELECT count(*) as counter,`publisher_id` ,`sub_id`  FROM `postback` WHERE `campaign_id` = '$row[id]' AND `date` >= '$date' GROUP BY  `publisher_id` , `sub_id` ");
		while($conversionRow=mysql_fetch_assoc($conversion)){
			
			//$countCon = $countCon+$conversionRow[counter];
			//we are populating this array with the campaign + pubid + subid which have had conversions in the past X time
			$campaigns_postback[$row["id"]][$conversionRow["publisher_id"]][$conversionRow["sub_id"]] = $conversionRow["counter"];
		}
		
		while($viewRow=mysql_fetch_assoc($views)){
			// $countImp = $countImp+$viewRow[count];
			 // print_r($viewRow);echo"<br>";exit;
			//looping all the "campaigns + pubid + subid" which meet "min number of impressions needed IN X time"
			//if these DO NOT have a conversion we can proceed to blacklist them

			if(!isset($campaigns_postback[$row["id"]][$viewRow["publisher"]][$viewRow["domain"]])){
				//element does not exist in the conversion array - meaning that their is NO converions
				//we proceed to block the subid in campaign_publisher_subids
				
				$time = date('Y-m-d');
				$date = date('Ymd');
				$conversions = $campaigns_postback[$row["id"]][$viewRow["publisher"]][$viewRow["domain"]];

				$num_potential_blocks++;
				

					$subidQueryAll ="SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$row[id]' AND `publisher_id`= '$viewRow[publisher]' AND `publisher_subid`= '$viewRow[domain]' AND `bid_adjustment`<> '0'";
			        $subidQueryAll = mysql_fetch_assoc(mysql_query($subidQueryAll));
			        $subidQueryExist ="SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$row[id]' AND `publisher_id`= '$viewRow[publisher]' AND `publisher_subid`= '$viewRow[domain]' AND `bid_adjustment`= '0'";
			        $subidQueryExist = mysql_fetch_assoc(mysql_query($subidQueryExist));
			        if(!$subidQueryExist){
			            if(!$subidQueryAll){
			                //print_r($row);
			                $pub_camp_sql = "INSERT INTO campaign_publisher_subids (campaign_id, publisher_id, publisher_subid, bid_adjustment) VALUES (".$row["id"].", '".$viewRow["publisher"]."', '".$viewRow["domain"]."', '0');"; 
			                // print_r($pub_camp_sql);exit;
			                mysql_query($pub_camp_sql);
			                $num_subid_blocked++;
			            }else{
			                $camp_sql = "DELETE FROM campaign_publisher_subids WHERE `campaign_id`='$row[id]' AND `publisher_id`='$viewRow[publisher]' AND `publisher_subid`='$viewRow[domain]' AND `bid_adjustment`<>'0' ;";
			                mysql_query($camp_sql);
			                $num_subid_removed++;
			            }
			        } 


			}
		}
	}
	// print_r($countImp);

$end_time = date("Ymd H:i:s");

$body = "MyDSP Autoblacklister \n\n Started: $start_time \n Potentially Blocked Subid: $num_potential_blocks\nBlocked Subid: $num_subid_blocked\nRemoved Subid: $num_subid_removed \nEnded: $end_time";

mail("fabricio@yeesshh.com", "MyDSP - Subid Autoblacklister", $body);

echo 'k';
?>