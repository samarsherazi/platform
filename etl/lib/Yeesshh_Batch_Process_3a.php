<?php
// ******************************************************************
// PHP script Yeesshh_Batch_Process_3a.php
// This script is part of the Batch Run Process
// It is for Process code 3 process the csv file for batch details
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 15-10-2019
// ******************************************************************
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//set_time_limit(300);
set_time_limit(600);
if ( $master_error == 0 ) {
    $batch_code    = " 03 ";
    $batch_step    = "Data Feed Processing ";
    $batch_message = "Create Batch Feed Data Lines ";
    if ( $runmode != 'Automatic' ) {
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td>$batch_step</td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
    } //$runmode != 'Automatic'
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Create Batch Feed Data Lines" . PHP_EOL;
    fwrite( $log_open, $txt );
} //$master_error == 0
// 
// no error - continue 
if ( $master_error == 0 ) {
    $batch_code    = " 03 ";
    $batch_step    = "Data Feed Processing ";
    $batch_message = "Processing a CSV File ";
    if ( $runmode != 'Automatic' ) {
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td>$batch_step</td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
    } //$runmode != 'Automatic'
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Processing a CSV File " . PHP_EOL;
    fwrite( $log_open, $txt );
//
// process the array of data 
//
foreach($csvoutput as $primekey => $primevalue){
    //
    // set up the base values for the line this is the minimum that a batch line can be
    // we can also set some of the values for the status and batch number , batch line etc 
    //
    $wrk_batch_detail_id                  = $process_id;
    $wrk_batch_detail_line                = $batch_line_counter;
    $wrk_batch_detail_subid               = '';
    $wrk_batch_detail_country             = '';
    $wrk_batch_detail_gross_impressions   = 0;
    $wrk_batch_detail_gross_revenue       = 0;
    $wrk_batch_detail_net_impressions     = 0;
    $wrk_batch_detail_net_revenue         = 0;
    $wrk_batch_detail_invalid_impressions = 0;
    $wrk_batch_detail_invalid_revenue     = 0;
    $wrk_batch_detail_status_info         = 'Line is Validated ';
    $wrk_batch_detail_status_flag         = 'V';
    $wrk_batch_detail_raw                 = '';
foreach( $primevalue as $subkey => $subvalue){ 
    if($subkey == '1'){
    $wrk_batch_detail_gross_revenue = $subvalue;
    }
    if($subkey == '2'){
    $wrk_batch_detail_gross_impressions = $subvalue;
    }
    if($subkey == '3'){
    $wrk_batch_detail_net_revenue = $subvalue;
    }
    if($subkey == '4'){
    $wrk_batch_detail_net_impressions = $subvalue;
    }
    if($subkey == '5'){
    $wrk_batch_detail_invalid_revenue = $subvalue;
    }
    if($subkey == '6'){
    $wrk_batch_detail_invalid_impressions = $subvalue;
    }
    if($subkey == '7'){
    $wrk_batch_detail_subid = $subvalue;
    }
    if($subkey == '8'){
    $wrk_batch_detail_country = $subvalue;
    }
    if($subkey == '9'){
    $wrk_batch_detail_status_flag = $subvalue;
    }
    if($subkey == '10'){
    $wrk_batch_detail_status_info = $subvalue;
    }
    if($subkey == '11'){
    $wrk_batch_detail_raw = $subvalue;
    }
}
//
// write the batch details now 
// 
// we need to make sense of the GROSS NET and INVALID VALUES for Impressions and REVENUE
//
                // CASE GROSS               NET                  INVALID
                // 1    YES                 YES                  YES
                // 2    YES                 YES                  GROSS - NET
                // 3    YES                 GROSS - INVALID      YES
                // 4    YES                 GROSS                0
                // 5    NET + INVALID       YES                  YES
                // 6    NET                 YES                  0
                // 7    INVALID             0                    YES
                // 8    0                   0                    0 
                //
                // we case test impressions first 
                //
                // CASE GROSS               NET                  INVALID
                // 1    YES                 YES                  YES
                //
                if ( $wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions != 0 ) {
                    // as all values are there there is no need to do anything 
                } //$wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions != 0
                // CASE GROSS               NET                  INVALID
                // 2    YES                 YES                  GROSS - NET//
                if ( $wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions == 0 ) {
                    $wrk_batch_detail_invalid_impressions = $wrk_batch_detail_gross_impressions - $wrk_batch_detail_net_impressions;
                } //$wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions == 0
                //
                // CASE GROSS               NET                  INVALID
                // 3    YES                 GROSS - INVALID      YES
                //
                if ( $wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions != 0 ) {
                    $wrk_batch_detail_net_impressions = $wrk_batch_detail_gross_impressions - $wrk_batch_detail_invalid_impressions;
                } //$wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions != 0
                //
                // CASE GROSS               NET                  INVALID
                // 4    YES                 GROSS                0
                //
                if ( $wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions == 0 ) {
                    $wrk_batch_detail_net_impressions = $wrk_batch_detail_gross_impressions;
                } //$wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions == 0
                //
                // CASE GROSS               NET                  INVALID
                // 5    NET + INVALID       YES                  YES
                //
                if ( $wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions != 0 ) {
                    $wrk_batch_detail_gross_impressions = $wrk_batch_detail_net_impressions + $wrk_batch_detail_invalid_impressions;
                } //$wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions != 0
                //
                // CASE GROSS               NET                  INVALID
                // 6    NET                 YES                  0
                //
                if ( $wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions == 0 ) {
                    $wrk_batch_detail_gross_impressions = $wrk_batch_detail_net_impressions;
                } //$wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions == 0
                //
                // CASE GROSS               NET                  INVALID
                // 7    INVALID             0                    YES
                //
                if ( $wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions != 0 ) {
                    $wrk_batch_detail_gross_impressions = $wrk_batch_detail_invalid_impressions;
                } //$wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions == 0 and 
                //
                // CASE GROSS               NET                  INVALID
                // 8    0                   0                    0
                //
                if ( $wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions == 0 ) {
                    // as all values are there there is no need to do anything 
                } //$wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions == 0
                // we case test revenues now
                //
                // CASE GROSS               NET                  INVALID
                // 1    YES                 YES                  YES
                //
                if ( $wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue != 0 ) {
                    // as all values are there there is no need to do anything 
                } //$wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue != 0
                //
                // CASE GROSS               NET                  INVALID
                // 2    YES                 YES                  GROSS - NET
                //
                if ( $wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue == 0 ) {
                    $wrk_batch_detail_invalid_revenue = $wrk_batch_detail_gross_revenue - $wrk_batch_detail_net_revenue;
                } //$wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue == 0
                //
                // CASE GROSS               NET                  INVALID
                // 3    YES                 GROSS - INVALID      YES
                //
                if ( $wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue != 0 ) {
                    $wrk_batch_detail_net_revenue = $wrk_batch_detail_gross_revenue - $wrk_batch_detail_invalid_revenue;
                } //$wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue != 0
                //
                // CASE GROSS               NET                  INVALID
                // 4    YES                 GROSS                0
                //
                if ( $wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue == 0 ) {
                    $wrk_batch_detail_net_revenue = $wrk_batch_detail_gross_revenue;
                } //$wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue == 0
                //
                // CASE GROSS               NET                  INVALID
                // 5    NET + INVALID       YES                  YES
                //
                if ( $wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue != 0 ) {
                    $wrk_batch_detail_gross_revenue = $wrk_batch_detail_net_revenue + $wrk_batch_detail_invalid_revenue;
                } //$wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue != 0
                //
                // CASE GROSS               NET                  INVALID
                // 6    NET                 YES                  0
                //
                if ( $wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue == 0 ) {
                    $wrk_batch_detail_gross_revenue = $wrk_batch_detail_net_revenue;
                } //$wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue == 0
                //
                // CASE GROSS               NET                  INVALID
                // 7    INVALID             0                    YES
                //
                if ( $wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue != 0 ) {
                    $wrk_batch_detail_gross_revenue = $wrk_batch_detail_invalid_revenue;
                } //$wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue != 0
                //
                // CASE GROSS               NET                  INVALID
                // 8    0                   0                    0
                //                
                if ( $wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue == 0 ) {
                    // as all values are there there is no need to do anything 
                } //$wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue == 0
                //
                // We have a batch file line either valid or not so we output it to the batch details file 
                //
                if($wrk_batch_detail_subid == ''){
                    $wrk_batch_detail_subid = $wrk_batch_detail_country;
                }
                $sqla = "INSERT INTO Yeesshh_batch_detail 
 ( 
 batch_detail_id,
 batch_detail_line, 
 batch_detail_subid, 
 batch_detail_country, 
 batch_detail_gross_impressions, 
 batch_detail_gross_revenue, 
 batch_detail_net_impressions,
 batch_detail_net_revenue,
 batch_detail_invalid_impressions,
 batch_detail_invalid_revenue, 
 batch_detail_status_info, 
 batch_detail_status_flag,
 batch_detail_raw 
 ) VALUES ( 
'$wrk_batch_detail_id',
'$wrk_batch_detail_line',
'$wrk_batch_detail_subid',
'$wrk_batch_detail_country',
'$wrk_batch_detail_gross_impressions',
'$wrk_batch_detail_gross_revenue',
'$wrk_batch_detail_net_impressions',
'$wrk_batch_detail_net_revenue',
'$wrk_batch_detail_invalid_impressions',
'$wrk_batch_detail_invalid_revenue',
'$wrk_batch_detail_status_info',
'$wrk_batch_detail_status_flag',     
'$wrk_batch_detail_raw'
);";
                if ( mysqli_query( $connection, $sqla ) ) {
                } //mysqli_query( $connection, $sqla )
                else {
                    echo "Error MYSQL : " . mysqli_error( $connection );
                }
                $batch_line_counter++;

//
// end of getting a row of data 
    }
// go back and process next row of data in the array
}

?>