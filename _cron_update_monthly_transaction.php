<?

	error_reporting(0);

	// ini_set('display_errors', 1);
	// ini_set('display_startup_errors', 1);
	// error_reporting(E_ALL);

	date_default_timezone_set('America/Los_Angeles');

		$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

	mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
	mysql_select_db("$db_name")or die("cannot select DB");


		$sql = mysql_query("SELECT u.id , u.username ,sum(`today_spent`) AS `today_spent` FROM `campaigns`c LEFT JOIN users u ON u.username = c.username GROUP BY c.username,u.id HAVING `today_spent` > 0");

	$date = date('Y-m-d');
	$message = 'Charges for '.date('F Y'); 

	while ($row = mysql_fetch_assoc($sql)) {
		$query = mysql_query("SELECT * FROM `transactions` WHERE MONTH(`created_at`) = MONTH(CURRENT_DATE()) AND YEAR(`created_at`) = YEAR(CURRENT_DATE()) AND `username` = '$row[username]'  AND `is_monthly` = 1");

			  // print_r("SELECT * FROM `transactions` WHERE MONTH(`created_at`) = MONTH(CURRENT_DATE()) AND `username` = '$row[username]");
		$transaction = mysql_fetch_assoc($query);

		if($transaction){
			$query = mysql_query("UPDATE  `transactions` SET `amount` =  (`amount` - '$row[today_spent]')  WHERE `id` = '$transaction[id]'  ");

			echo "UPDATE  `transactions` SET `amount` =  (`amount` - '$row[today_spent]')  WHERE `id` = '$transaction[id]'"; echo "<br>";
		}else{
			  $query = mysql_query("INSERT INTO `transactions` ( `user_id`, `username`, `is_monthly`, `type`, `amount`, `payment_system`,  `date`, `status`, `gateway`, `comments`, `description`, `money_applied_date`) VALUES ('$row[id]','$row[username]',1,'CHARGE',('$row[today_spent]') * -1,'MANUAL','$date','APPROVED','MANUAL','','$message','$date')");	
			 echo "INSERT INTO `transactions` ( `user_id`, `username`, `is_monthly`, `type`, `amount`, `payment_system`,  `date`, `status`, `gateway`, `comments`, `description`, `money_applied_date`) VALUES ('$row[id]','$row[username]',1,'CHARGE',('$row[today_spent]') * -1,'MANUAL','$date','APPROVED','MANUAL','','$message','$date')"; echo "<br>";	
		}

	}
?>