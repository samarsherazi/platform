<?

require_once 'config.php';

// FETCH ALL THE CATEGORIES FOR EACH PUBLISHRES
$query = mysql_query("SELECT GROUP_CONCAT(`category_id`) AS categories,`publiser_id` FROM `publisher_categories` GROUP BY `publiser_id`");

$publisherCategories = array();
$targetingAll = array();

while ($row = mysql_fetch_assoc($query)) {
 	$categories = explode(',', $row['categories']);
	$publisherCategories[$row['publiser_id']] = $categories;
}



$categoriesPublishers = array();
$campQuery = mysql_query("SELECT * FROM campaigns WHERE");
while ($row =  mysql_fetch_assoc($campQuery)){


	$publisherQuery = mysql_query("SELECT * FROM campaign_publisher WHERE campaign_id = '$row[id]'");
	
	$campaign_id = '';
	// echo "$row[id]";
	// if($row[id] == 58587){
		// echo "string";
		while ($row_cp = mysql_fetch_assoc($publisherQuery)){
			$campaign_id = $row_cp[campaign_id];	
			if(($row_cp[publisher_id] != "*" && $row_cp[bid_adjustment] != "0") || $row_cp[bid_adjustment] != "0"){
				if($categoriesPublishers[$row_cp[campaign_id]] ){
					

						if($publisherCategories[$row_cp[publisher_id]]){
							$categoriesPublishers[$row_cp[campaign_id]] = array_unique(array_merge($categoriesPublishers[$row_cp[campaign_id]], $publisherCategories[$row_cp[publisher_id]])); 
							// print_r($categoriesPublishers[$row_cp[campaign_id]]);exit;
						}
					
					// echo"AFTER";print_r($categoriesPublishers[$row_cp[campaign_id]]);
				}else{
					$categoriesPublishers[$row_cp[campaign_id]] = 	$publisherCategories[$row_cp[publisher_id]];
				
				}
			}else if($row_cp[publisher_id] != "*" && $row_cp[bid_adjustment] == "100"){
				$targetingAll[] =  $row_cp[campaign_id];
			}

			
		}

	// 	 print_r($categoriesPublishers);
	// }	
// exit;


	$subidQuery = mysql_query("SELECT * FROM campaign_publisher_subids WHERE campaign_id = '$row[id]'");
	// echo "SELECT * FROM campaign_publisher_subid WHERE campaign_id = '$row[id]'";exit;
	while ($row_subid = mysql_fetch_assoc($subidQuery)){
		
			//only when we are not targeting everything * OR we are not blacklisting
		$campaign_id = $row_subid[campaign_id];	

		// if($campaign_id == 58303){

			// 65582 3001_51763_8080_ 0

			if(($row_subid[publisher_id] != "*" && $row_subid[publisher_subid] != "*" &&   $row_subid[bid_adjustment] != "0" ) || $row_subid[bid_adjustment] != "0" ){

				if($categoriesPublishers[$row_subid[campaign_id]]){

					 // print_r($row_subid[publisher_id]);	echo"<br>";
					if($publisherCategories[$row_subid[publisher_id]]){
								$categoriesPublishers[$row_subid[campaign_id]] = array_unique(array_merge($categoriesPublishers[$row_subid[campaign_id]], $publisherCategories[$row_subid[publisher_id]])); 
								// print_r($categoriesPublishers[$row_cp[campaign_id]]);exit;
							}
					
				}else{
					$categoriesPublishers[$row_subid[campaign_id]] = 	$publisherCategories[$row_subid[publisher_id]];
				
				}
			}else if($row_subid[publisher_id] == "*" && $row_subid[publisher_subid] == '*' && $row_subid[bid_adjustment] == "100"){
					$targetingAll[] =  $row_subid[campaign_id];
			}
			// print_r($categoriesPublishers);
		// }	
	}

	//at this point if we have not assigned any categories, we can assume that this campaign is targeting everything, so we need to assing all categores
	// if(!$categoriesPublishers[$campaign_id]){
	// 	unset($categoriesPublishers[$campaign_id]);
	// }
	//we execyte the update
}


$catQuery = mysql_query("SELECT id FROM categories");
$allCategories = array();
while ($row = mysql_fetch_assoc($catQuery)) {
		$allCategories[] = $row['id'];
}

$allCategories = implode(";", $allCategories).";";
// print_r($allCategories);exit;
foreach ($categoriesPublishers as $key => $value) {
	if($value){
		 $value =  implode(";", $value).";";
		$updateQuery = mysql_query("UPDATE campaigns_test SET category = '$value' WHERE id = $key ");
		 // echo "UPDATE campaigns_test SET category = '$value' WHERE id = $key"; echo "<br>";
	}else{
		$updateQuery = mysql_query("UPDATE campaigns_test SET category = '$allCategories' WHERE id = $key ");
		// echo "UPDATE campaigns_test SET category = '$allCategories' WHERE id = $key "; echo "<br>";
	}
}
// exit;
print_r($categoriesPublishers);exit;


?>