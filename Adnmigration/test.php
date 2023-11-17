<?php
$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db_staging";
$conn = mysqli_connect("$ho", "$ur", "$ps","$db_name")or die('Can not connect.'); 

$query = "SELECT campaign_id FROM `campaign_publisher` GROUP By campaign_id";
        $query_result = mysqli_query($conn,$query);
        $values ="";
        // inserted_from, campaign_id,publisher_id,publisher_subid,bid_adjustment,date_created,date_updated
         $j =0;
        while($row=mysqli_fetch_assoc($query_result)){
                
                $abc[] = $row[campaign_id];

        }

        $query = "SELECT `campaign_id` FROM `campaign_publisher_subids` WHERE `publisher_subid` LIKE '*' AND `inserted_from` = 'oldcampaign' group by campaign_id";
        $query_result = mysqli_query($conn,$query);
        $values ="";
        // inserted_from, campaign_id,publisher_id,publisher_subid,bid_adjustment,date_created,date_updated
         $j =0;
        while($row=mysqli_fetch_assoc($query_result)){
                
                $abc12[] = $row[campaign_id];

        }   

    //UPDATE campaigns SET devices = '1;,2;,3;,4;,5;,6;'  WHERE devices = ';'
        echo "<pre>";
        print_r($abc);
        echo "<pre>";
        print_r($abc12);

?>