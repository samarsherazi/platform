<?

	error_reporting(0);

	// ini_set('display_errors', 1);
	// ini_set('display_startup_errors', 1);
	// error_reporting(E_ALL);

	date_default_timezone_set('America/Los_Angeles');

			$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

	mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
	mysql_select_db("$db_name")or die("cannot select DB");


	$sql = mysql_query("SELECT count(`id`) AS `count` FROM `publishers` WHERE `is_updated` = 1 ");
	$result = mysql_fetch_object($sql);



	if($result>0){

		$campQuery =  mysql_query(" SELECT * FROM campaigns WHERE status = 'Active' AND publishertargeting_all = 1 ");

		while ($row = mysql_fetch_assoc($campQuery)) {


				if($row['category']){

			 print_r($row);exit;

					$category = explode(';',substr($row['category'],0,-1));
					$ids = join(',', array_map('intval', $category));
					$camp_sql_delete_pub = "delete from campaign_publisher WHERE `campaign_id`='$row[id]' AND (bid_adjustment = 0  OR bid_adjustment = 100);";
					mysql_query($camp_sql_delete_pub);
					$query = mysql_query("SELECT * FROM `publisher_categories` WHERE `category_id` IN(".$ids.") GROUP BY `publiser_id`");
					while ($rowpub = mysql_fetch_assoc($query)) {
						// print_r($row[id]);exit;
						mysql_query("INSERT INTO `campaign_publisher` (`campaign_id`,`publisher_id`,`bid_adjustment`) VALUES('$row[id]','$rowpub[publiser_id]','100')");     
					}

					mysql_query("INSERT INTO `campaign_publisher` (`campaign_id`,`publisher_id`,`bid_adjustment`) VALUES('$row[id]','*','0')"); 


					
				}
		}


	}


	mysql_query("UPDATE publishers SET is_updated = 0 WHERE is_updated=1");


	
?>