<?php
session_start();
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    function newrecord($connect,$idkey,$codenum,$codenname,$codetext,$codedate){   
        $sqlb        = "INSERT ignore INTO Yeesshh_rebuild_master
     ( 
    master_remote_feed_id	,		
    master_sub_record	,		
    master_sub_name	,		
    master_sub_date,		
    master_provider_name	,		
    master_batches	,		
    master_total_line	,		
    master_total_gross_impressions	,		
    master_total_gross_revenue	,		
    master_total_gross_revenue_yeesshh	,		
    master_total_net_impressions	,		
    master_total_net_revenue	,		
    master_total_invalid_impressions	,		
    master_total_invalid_revenue	,		
    master_daily_line	,		
    master_daily_gross_impressions	,		
    master_daily_gross_revenue	,		
    master_daily_gross_revenue_yeesshh	,		
    master_daily_net_impressions	,		
    master_daily_net_revenue	,		
    master_daily_invalid_impressions	,		
    master_daily_invalid_revenue	,		
    master_lower_line	,		
    master_lower_gross_impressions	,		
    master_lower_gross_revenue	,		
    master_lower_net_impressions	,		
    master_lower_net_revenue	,		
    master_lower_invalid_impressions	,		
    master_lower_invalid_revenue	,		
    master_upper_line	,	
    master_upper_gross_impressions	,		
    master_upper_gross_revenue	,		
    master_upper_net_impressions	,		
    master_upper_net_revenue	,		
    master_upper_invalid_impressions	,		
    master_upper_invalid_revenue	,		
    master_average_gross_revenue	,	
    master_average_net_revenue	,		
    master_underpay_amount	,		
    master_underpay_percent	,		
    master_estimated_revenue	,		
    master_status	,		
    master_message		
                             
     ) VALUES ( 
     '$idkey', 
     '$codenum',
     '$codetext',
     '$codedate',
     '$codenname', 
     '0'	,		
     '0'	,			
     '0'	,		
     '0'	,			
     '0'	,		
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,		
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,		
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,		
     '0'	,			
     '0'	,			
     '0'	,			
     '0'	,	
     'A',
     ''
     );";
    if (mysqli_query($connect, $sqlb)) {
    } 
    else 
    {
        echo "Error MYSQL : " .$sqlb." Failed ". mysqli_error( $connect );
    }

    return $idkey;
}
//
$sqla = "SELECT * from Yeesshh_provider_control "; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
    {
    $id = $rowa[ 'provider_control_master_id' ];
    $name = $rowa[ 'provider_control_name' ];
    $subdate = date('Y-m-d');
    if ($id != 6){
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    }
    if ($id == 6){
    $subdate = date( "Y-m-d", strtotime( "$subdate -2 day" ) );
    }

    $txt = 'Tolerance Checking Record';
    $keyout = newrecord($connection,$id,'0',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'Underpay Day 1';
    $keyout = newrecord($connection,$id,'1',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'Underpay Day 2';
    $keyout = newrecord($connection,$id,'2',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'Underpay Day 3';
    $keyout = newrecord($connection,$id,'3',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'Underpay Day 4';
    $keyout = newrecord($connection,$id,'4',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'Underpay Day 5';
    $keyout = newrecord($connection,$id,'5',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'Underpay Day 6';
    $keyout = newrecord($connection,$id,'6',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'Underpay Day 7';
    $keyout = newrecord($connection,$id,'7',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'History Day 1';
    $keyout = newrecord($connection,$id,'8',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'History Day 2';
    echo $keyout;
    $keyout = newrecord($connection,$id,'9',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'History Day 3';
    $keyout = newrecord($connection,$id,'10',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'History Day 4';
    $keyout = newrecord($connection,$id,'11',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'History Day 5';
    $keyout = newrecord($connection,$id,'12',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'History Day 6';
    $keyout = newrecord($connection,$id,'13',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'History Day 7';
    $keyout = newrecord($connection,$id,'14',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'History Day 8';
    $keyout = newrecord($connection,$id,'15',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'History Day 9';
    $keyout = newrecord($connection,$id,'16',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'History Day 10';
    $keyout = newrecord($connection,$id,'17',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'History Day 11';
    $keyout = newrecord($connection,$id,'18',$name,$txt,$subdate);
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
    $txt = 'History Day 12';
    $keyout = newrecord($connection,$id,'19',$name,$txt,$subdate);
    $subdate = date('Y-m-d');
    $subdate = date( "Y-m-d", strtotime( "$subdate -2 day" ) );
    $txt = 'Underpay Calculation';
    $keyout = newrecord($connection,$id,'99',$name,$txt,$subdate);
}
}

?>
