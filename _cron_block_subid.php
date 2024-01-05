<?php
// die();
    // ini_set('display_startup_errors',1);
    // ini_set('display_errors',1);
    // ini_set('max_execution_time', 0); 
    // error_reporting(-1);
    require_once 'config.php';

    //the objective of this script is to blacklist any subid which has a high ratio of invalid impressions - over 90%
    //in other words, this script will automaticly blacklist any highly suspicious subid

    $date = time() - (86400);
    $time = time();
    $percent = 90;
	
	$sqlData = "SELECT final_result.subidtargeting, sum(final_result.total_impressions) as total_impressions, (sum(final_result.invalid_imps) * 100/sum(final_result.total_impressions)) AS percentInvalid, sum(final_result.invalid_imps) as invalid_imps, final_result.campaign, final_result.publisher, final_result.domain,final_result.advertiser FROM 
            (
                (SELECT campaigns.subidtargeting, sum(q1.impressions) total_impressions, 0 as invalid_imps, q1.campaign, q1.publisher, q1.domain, q1.advertiser FROM `views_total_adn` q1  RIGHT JOIN campaigns on campaigns.id = q1.campaign WHERE q1.created_at > '$date'group by q1.campaign, q1.publisher, q1.domain having  total_impressions > 100 )
                UNION
                (SELECT campaigns.subidtargeting, 0 as total_impressions, sum(q2.impressions) as invalid_imps, q2.campaign, q2.publisher, q2.domain  ,q2.advertiser FROM `views_total_adn` q2 RIGHT JOIN campaigns on campaigns.id = q2.campaign  WHERE q2.created_at > '$date' and paid = 2 group by q2.campaign, q2.publisher, q2.domain having  invalid_imps > 90 )

            )as final_result group by final_result.campaign, final_result.publisher, final_result.domain HAVING  (sum(final_result.invalid_imps) * 100/sum(final_result.total_impressions)) > $percent ORDER BY final_result.`campaign` ASC";
    
	$viewsData = mysql_query($sqlData);

	echo $sqlData."<hr>";

    $msg  = "";
    while($row=mysql_fetch_assoc($viewsData)){

        if($row['domain']){
            $subidQueryAll ="SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$row[campaign]' AND `publisher_id`= '$row[publisher]' AND `publisher_subid`= '$row[domain]' AND `bid_adjustment` = 0";

echo "$subidQueryAll<br>";
            $subidQueryAll = mysql_fetch_assoc(mysql_query($subidQueryAll));


            $subidQueryExist ="SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$row[campaign]' AND `publisher_id`= '$row[publisher]' AND `publisher_subid`= '$row[domain]' AND `bid_adjustment` != 0";

echo "$subidQueryExist<br>";

            $subidQueryExist = mysql_fetch_assoc(mysql_query($subidQueryExist));



            if(!$subidQueryAll && !$subidQueryExist){
                $sqlBlock = "INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) VALUES('$row[campaign]','$row[publisher]','$row[domain]','0','$time','$time')"; 
				mysql_query($sqlBlock);
            }else if($subidQueryExist) {
                $sqlBlock = "UPDATE `campaign_publisher_subids` SET `bid_adjustment` = 0 WHERE `id` = '$subidQueryExist[id]'";
                mysql_query($sqlBlock);
            }
			
			echo "<hr>ALL: ".print_r(subidQueryAll)."<br>Exist:$subidQueryExist<br>$sqlBlock";
        }    
       
         
    }
    $to = "fabricio@yeesshh.com";
    // $to = "swt.test2018@gmail.com";
    $headers = "From: root@popeyeads.net";

    $subject = "MyDSP Block Subid Report ".date("Y-m-d H:i:s");
   

    // mail($to,$subject,$msg,$headers);
    //print_r($msg);
    exit;    



exit;






