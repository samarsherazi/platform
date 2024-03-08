<?
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

if($user_details['usertype']!='admin'){header('location: /logout.php');}
if($user_details['ip']!=$_SERVER['REMOTE_ADDR']) { header('location: /logout.php'); die(); }

$cat  = $_REQUEST['categories'];
$id  = $_REQUEST['campaign_id'];

// print_r($cat);exit;

$ids = join(',', array_map('intval', $cat));

$query = mysql_query("SELECT * FROM `publisher_categories` WHERE `category_id` IN(".$ids.") GROUP BY `publiser_id`");

$publishers= mysql_query("SELECT `publisher_id`,`bid_adjustment` FROM `campaign_publisher` WHERE `campaign_id`='$id' AND `publisher_id` != '*'   ");

$publishersarr = array();
$whiteSpecial = 0;
while ($row = mysql_fetch_assoc($publishers)) {
	if($row['bid_adjustment'] 	!=  0 && $row['bid_adjustment'] !=  100  ){
		$publishersarrSpeci[] =	$row['publisher_id'];
	}else{
		$publishersarr[] =  $row['publisher_id'];
	}
	if($row['bid_adjustment'] == 100){
		$whiteSpecial = 1;
	}
	
}

if($whiteSpecial == 1){
	$publishersarr = array_merge($publishersarr,$publishersarrSpeci);
}




$output = '';
while ($row = mysql_fetch_assoc($query)) {

	if($whiteSpecial == 0  && in_array($row['publiser_id'], $publishersarrSpeci)) {
																				// echo "AYEA ".$row['publiser_id']."<br>";exit;
	}else{
		$output .= '<option value="'.$row["publiser_id"].'"';
		if(in_array($row["publiser_id"],$publishersarr)){ $output .= 'selected'; } 
		$output .= '>'.$row["publiser_id"].'</option>';
	}

	
}

print_r($output);







?>