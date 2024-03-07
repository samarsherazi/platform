<?php
// ******************************************************************
// PHP script Yeesshh_Process_Tolerance_Check.php
// This script processes a completed Batch against the Tolerance Table
// it is part of the Yeesshh_Manual_Batch_Run.php script 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 04-10-2019
// ******************************************************************
// we continue form the main program where the code reached
//
// start new conditional code only if we have a a feed data file to process
//
//if ($lineerrorsok == 'Y') {
//
// CODE FOR THIS SCRIPT STARTS HERE
//
//
// BATCH CODE 04 - VALIDATE AGAINST TOLERANCES
// It's very important to know if the data seems corrupt, for example, we have
// imported 50% is is Less than the usual amount of data (rows, impressions, revenue)
// Also,if we have imported 50% more than the usual amount of data
//
$batch_code    = " 04 ";
$batch_step    = "Validate Batch Against Tolerances ";
$batch_message = "Initiate Process";
echo "<tr>";
echo "<td>$batch_code</td>";
echo "<td> </td>";
echo "<td>$batch_step</td>";
echo "<td> </td>";
echo "<td>$batch_message</td>";
echo "</tr>";
$toleranceok       = 'Y';
$tolerance_message = '';
$batch_code        = " 04 ";
$batch_step        = "Validate Batch Against Tolerances ";
$batch_message     = "Use Accumulated Batch Totals";
echo "<tr>";
echo "<td>$batch_code</td>";
echo "<td> </td>";
echo "<td>$batch_step</td>";
echo "<td> </td>";
echo "<td>$batch_message</td>";
echo "</tr>";
//
// initialise the batch totals to check with provider tolerance
// 
$batch_run_line                = $batch_header_line;
$batch_run_gross_revenue       = $batch_header_gross_revenue;
$batch_run_gross_impressions   = $batch_header_gross_impressions;
$batch_run_net_revenue         = $batch_header_net_revenue;
$batch_run_net_impressions     = $batch_header_net_impressions;
$batch_run_invalid_revenue     = $batch_header_invalid_revenue;
$batch_run_invalid_impressions = $batch_header_invalid_impressions;
//
// now we have the batch Totals we need to get the master provider record to check the tolerences
//
$toleranceok                   = 'Y';
$tolerance_message             = '';
$batch_code                    = " 04 ";
$batch_step                    = "Validate Batch Against Tolerances ";
$batch_message                 = "Retrieve Existing Provider Tolerance Data";
echo "<tr>";
echo "<td>$batch_code</td>";
echo "<td> </td>";
echo "<td>$batch_step</td>";
echo "<td> </td>";
echo "<td>$batch_message</td>";
echo "</tr>";
//
// Read the Tolerance Table to get the current figures
//
$sqla   = "SELECT * from Yeesshh_provider_tolerance ";
$sqla   = $sqla . "WHERE tolerance_provider_id ='$batch_header_provider_id' ";
$sqla   = $sqla . "ORDER BY tolerance_provider_id";
//
// execute the search
//
$result = mysqli_query( $connection, $sqla );
//
// If data has been found
//
if ( $result->num_rows > 0 )
    {
    while ( $row = $result->fetch_assoc() )
        {
        $tolerance_provider_id               = $row[ 'tolerance_provider_id' ];
        $tolerance_provider_name             = $row[ 'tolerance_provider_name' ];
        $tolerance_batches                   = $row[ 'tolerance_batches' ];
        $Old_tolerance_batches               = $row[ 'tolerance_batches' ];
        $tolerance_total_line                = $row[ 'tolerance_total_line' ];
        $tolerance_total_gross_impressions   = $row[ 'tolerance_total_gross_impressions' ];
        $tolerance_total_gross_revenue       = $row[ 'tolerance_total_gross_revenue' ];
        $tolerance_total_net_impressions     = $row[ 'tolerance_total_net_impressions' ];
        $tolerance_total_net_revenue         = $row[ 'tolerance_total_net_revenue' ];
        $tolerance_total_invalid_impressions = $row[ 'tolerance_total_invalid_impressions' ];
        $tolerance_total_invalid_revenue     = $row[ 'tolerance_total_invalid_revenue' ];
        $tolerance_lower_line                = $row[ 'tolerance_lower_line' ];
        $tolerance_lower_gross_impressions   = $row[ 'tolerance_lower_gross_impressions' ];
        $tolerance_lower_gross_revenue       = $row[ 'tolerance_lower_gross_revenue' ];
        $tolerance_lower_net_impressions     = $row[ 'tolerance_lower_net_impressions' ];
        $tolerance_lower_net_revenue         = $row[ 'tolerance_lower_net_revenue' ];
        $tolerance_lower_invalid_impressions = $row[ 'tolerance_lower_invalid_impressions' ];
        $tolerance_lower_invalid_revenue     = $row[ 'tolerance_lower_invalid_revenue' ];
        $tolerance_upper_line                = $row[ 'tolerance_upper_line' ];
        $tolerance_upper_gross_impressions   = $row[ 'tolerance_upper_gross_impressions' ];
        $tolerance_upper_gross_revenue       = $row[ 'tolerance_upper_gross_revenue' ];
        $tolerance_upper_net_impressions     = $row[ 'tolerance_upper_net_impressions' ];
        $tolerance_upper_net_revenue         = $row[ 'tolerance_upper_net_revenue' ];
        $tolerance_upper_invalid_impressions = $row[ 'tolerance_upper_invalid_impressions' ];
        $tolerance_upper_invalid_revenue     = $row[ 'tolerance_upper_invalid_revenue' ];
        $tolerance_status                    = $row[ 'tolerance_status' ];
        $tolerance_message                   = $row[ 'tolerance_message' ];
        } //$row = $result->fetch_assoc()
    } //$result->num_rows > 0
//
// we have the tolerance to check against now so we can build an error string and flag as we test each item
// however in the first instance of a provider there are no tolerances to work from so the data is valid as such
// we just update the tolerance table
//
if ( $Old_tolerance_batches == 0 )
    {
    $batch_code    = " 04 ";
    $batch_step    = "Validate Batch Against Tolerances ";
    $batch_message = "Tolerance Not set up For Provider, creating new data for " . $tolerance_provider_name;
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td> </td>";
    echo "<td>$batch_step</td>";
    echo "<td> </td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
    //
    // accumulate total values
    //
    $tolerance_batches                   = $tolerance_batches + 1;
    $tolerance_total_line                = $tolerance_total_line + $batch_run_line;
    $tolerance_total_gross_impressions   = $tolerance_total_gross_impressions + $batch_run_gross_impressions;
    $tolerance_total_gross_revenue       = $tolerance_total_gross_revenue + $batch_run_gross_revenue;
    $tolerance_total_net_impressions     = $tolerance_total_net_impressions + $batch_run_net_impressions;
    $tolerance_total_net_revenue         = $tolerance_total_net_revenue + $batch_run_net_revenue;
    $tolerance_total_invalid_impressions = $tolerance_total_invalid_impressions + $batch_run_invalid_impressions;
    $tolerance_total_invalid_revenue     = $tolerance_total_invalid_revenue + $batch_run_invalid_revenue;
    //
    // calculate the lower and upper tolerance values
    //
    $acalc                                  = ( $tolerance_total_line / $tolerance_batches );
    $bcalc                                  = $acalc / 2;
    $tolerance_lower_line                   = $bcalc;
    $tolerance_upper_line                   = $acalc + $bcalc;
    $acalc                                  = ( $tolerance_total_gross_impressions / $tolerance_batches );
    $bcalc                                  = $acalc / 2;
    $tolerance_lower_gross_impressions      = $bcalc;
    $tolerance_upper_gross_impressions      = $acalc + $bcalc;
    $acalc                                  = ( $tolerance_total_gross_revenue / $tolerance_batches );
    $bcalc                                  = $acalc / 2;
    $tolerance_lower_gross_revenue          = $bcalc;
    $tolerance_upper_gross_revenue          = $acalc + $bcalc;
    $acalc                                  = ( $tolerance_total_net_impressions / $tolerance_batches );
    $bcalc                                  = $acalc / 2;
    $tolerance_lower_net_impressions        = $bcalc;
    $tolerance_upper_net_impressions        = $acalc + $bcalc;
    $acalc                                  = ( $tolerance_total_net_revenue / $tolerance_batches );
    $bcalc                                  = $acalc / 2;
    $tolerance_lower_net_revenue            = $bcalc;
    $tolerance_upper_net_revenue            = $acalc + $bcalc;
    $acalc                                  = ( $tolerance_total_invalid_impressions / $tolerance_batches );
    $bcalc                                  = $acalc / 2;
    $tolerance_lower_invalid_impressions    = $bcalc;
    $tolerance_upper_invalid_impressions    = $acalc + $bcalc;
    $acalc                                  = ( $tolerance_total_invalid_revenue / $tolerance_batches );
    $bcalc                                  = $acalc / 2;
    $tolerance_lower_invalid_revenue        = $bcalc;
    $tolerance_upper_invalid_revenue        = $acalc + $bcalc;
    //
    // update the tolerance record
    //
    $sqla                               = "UPDATE Yeesshh_provider_tolerance
 SET 
 tolerance_batches                         = '$tolerance_batches',
 tolerance_total_line                      = '$tolerance_total_line',
 tolerance_total_sold_visits               = '$tolerance_total_gross_impressions',
 tolerance_total_sellable_visits           = '$tolerance_total_gross_revenue',
 tolerance_total_payout = '$tolerance_total_net_impressions',
 tolerance_total_invalidated_visits = '$tolerance_total_net_revenue',
 tolerance_total_impressions = '$tolerance_total_invalid_impressions',
 tolerance_total_impressions = '$tolerance_total_invalid_revenue' 
 tolerance_lower_line = '$tolerance_lower_line', 
 tolerance_lower_sold_visits = '$tolerance_lower_sold_visits', 
 tolerance_lower_sellable_visits = '$tolerance_lower_sellable_visits', 
 tolerance_lower_payout = '$tolerance_lower_payout',
 tolerance_lower_invalidated_visits = '$tolerance_lower_invalidated_visits', 
 tolerance_lower_impressions = '$tolerance_lower_impressions', 
 tolerance_upper_line = '$tolerance_upper_line', 
 tolerance_upper_sold_visits = '$tolerance_upper_sold_visits', 
 tolerance_upper_sellable_visits = '$tolerance_upper_sellable_visits', 
 tolerance_upper_payout = '$tolerance_upper_payout', 
 tolerance_upper_invalidated_visits = '$tolerance_upper_invalidated_visits', 
 tolerance_upper_impressions = '$tolerance_upper_impressions' 
 WHERE
 tolerance_provider_id ='$batch_header_provider_id'; ";
    $result                             = $connection->query( $sqla );
    $batch_code                         = " 04 ";
    $batch_step                         = "Validate Batch Against Tolerances ";
    $batch_message                      = "Batch Has Passed Tolerance Check for " . $tolerance_provider_name;
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td> </td>";
    echo "<td>$batch_step</td>";
    echo "<td> </td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
    //
    // Set the Batch File to pass the Tolerance check
    //
    $batch_error_message = 'Batch Has Passed Tolerance Check';
    $sqla                = "UPDATE Yeesshh_batch_header
 SET 
 batch_header_status_code = '4', 
 batch_header_status_info = '$batch_error_message'
 WHERE batch_header_id = '$batch_header_id';";
    $result              = $connection->query( $sqla );
    } //$Old_tolerance_batches == 0
//
// If Tolerance figures have already been calculated then we will need to check our calculations against
// however in the first instance of a provider there are no tolerances to work from so the data is valid as such
// we just update the tolerance table
//
if ( $Old_tolerance_batches != 0 )
    {
    $batch_code    = " 04 ";
    $batch_step    = "Validate Batch Against Tolerances ";
    $batch_message = "Actioning Batch Tolerance Check for " . $tolerance_provider_name;
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td> </td>";
    echo "<td>$batch_step</td>";
    echo "<td> </td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
    //
    // check the vaulues as being within tolerance
    //
    $toleranceok       = 'Y';
    $tolerance_message = '';
    //
    // Check the line count
    //
    IF ( $batch_run_line < $tolerance_lower_line )
        {
        $toleranceok   = 'N';
        $batch_code    = " 04 ";
        $batch_step    = '<font color="#FF0000">TOLERANCE ERROR';
        $batch_message = '<font color="#FF0000">Line Count ';
        $batch_message = $batch_message . $batch_run_line;
        $batch_message = $batch_message . ' is Less than than Lower Line Count ';
        $batch_message = $batch_message . $tolerance_lower_line;
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td> </td>";
        echo "<td>$batch_step</td>";
        echo "<td> </td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
        $tmessage          = ' an error in the validating against tolerances ' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The details are as follows -:' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider ID ' . $tolerance_provider_id . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider Name ' . $tolerance_provider_name . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'ERROR the Batch line Total ' . $batch_run_line;
        $tmessage          = $tmessage . ' was less than the Provider Tolerance Value ';
        $tmessage          = $tmessage . $tolerance_lower_line . PHP_EOL;
        $e_mail            = error_mail( $tmessage );
        $tolerance_message = $tolerance_message . ' Line Count < Tolerance ';
        } //$batch_run_line < $tolerance_lower_line
    IF ( $batch_run_line > $tolerance_upper_line )
        {
        $toleranceok   = 'N';
        $batch_code    = " 04 ";
        $batch_step    = '<font color="#FF0000">TOLERANCE ERROR';
        $batch_message = '<font color="#FF0000">Line Count ';
        $batch_message = $batch_message . $batch_run_line;
        $batch_message = $batch_message . ' is Greater than Upper Line Count ';
        $batch_message = $batch_message . $tolerance_upper_line;
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td> </td>";
        echo "<td>$batch_step</td>";
        echo "<td> </td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
        $tolerance_message = $tolerance_message . ' Line Count > Tolerance ';
        $tmessage          = ' an error in the validating against tolerances ' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The details are as follows -:' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider ID ' . $tolerance_provider_id . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider Name ' . $tolerance_provider_name . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'ERROR the Batch line Total ' . $batch_run_line;
        $tmessage          = $tmessage . ' was greater than the Provider Tolerance Value ';
        $tmessage          = $tmessage . $tolerance_upper_line . PHP_EOL;
        $e_mail            = error_mail( $tmessage );
        } //$batch_run_line > $tolerance_upper_line
    //
    // Check the Sold Visits
    //
    IF ( $batch_run_sold_visits < $tolerance_lower_sold_visits )
        {
        $toleranceok   = 'N';
        $batch_code    = " 04 ";
        $batch_step    = '<font color="#FF0000">TOLERANCE ERROR';
        $batch_message = '<font color="#FF0000">Sold Visits ';
        $batch_message = $batch_message . $batch_run_sold_visits;
        $batch_message = $batch_message . ' is Less than than Lower Sold Visits ';
        $batch_message = $batch_message . $tolerance_lower_sold_visits;
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td> </td>";
        echo "<td>$batch_step</td>";
        echo "<td> </td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
        $tolerance_message = $tolerance_message . ' Sold Visits < Tolerance ';
        $tmessage          = ' an error in the validating against tolerances ' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The details are as follows -:' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider ID ' . $tolerance_provider_id . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider Name ' . $tolerance_provider_name . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'ERROR the Batch Sold Visits Total ' . $batch_run_sold_visits;
        $tmessage          = $tmessage . ' was less than the Provider Tolerance Value ';
        $tmessage          = $tmessage . $tolerance_lower_sold_visits . PHP_EOL;
        $e_mail            = error_mail( $tmessage );
        } //$batch_run_sold_visits < $tolerance_lower_sold_visits
    IF ( $batch_run_sold_visits > $tolerance_upper_sold_visits )
        {
        $toleranceok   = 'N';
        $batch_code    = " 04 ";
        $batch_step    = '<font color="#FF0000">TOLERANCE ERROR';
        $batch_message = '<font color="#FF0000">Sold Visits ';
        $batch_message = $batch_message . $batch_run_sold_visits;
        $batch_message = $batch_message . ' is Greater than Upper Sold Visits ';
        $batch_message = $batch_message . $tolerance_upper_sold_visits;
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td> </td>";
        echo "<td>$batch_step</td>";
        echo "<td> </td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
        $tolerance_message = $tolerance_message . ' Sold Visits > Tolerance ';
        $tmessage          = ' an error in the validating against tolerances ' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The details are as follows -:' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider ID ' . $tolerance_provider_id . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider Name ' . $tolerance_provider_name . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'ERROR the Batch Sold Visits Total ' . $batch_run_sold_visits;
        $tmessage          = $tmessage . ' was greater than the Provider Tolerance Value ';
        $tmessage          = $tmessage . $tolerance_upper_sold_visits . PHP_EOL;
        $e_mail            = error_mail( $tmessage );
        } //$batch_run_sold_visits > $tolerance_upper_sold_visits
    //
    // Check the Sellable Visits
    //
    IF ( $batch_run_sellable_visits < $tolerance_lower_sellable_visits )
        {
        $toleranceok   = 'N';
        $batch_code    = " 04 ";
        $batch_step    = '<font color="#FF0000">TOLERANCE ERROR';
        $batch_message = '<font color="#FF0000">Sellable Visits ';
        $batch_message = $batch_message . $batch_run_sellable_visits;
        $batch_message = $batch_message . ' is Less than than Lower Sellable Visits ';
        $batch_message = $batch_message . $tolerance_lower_sellable_visits;
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td> </td>";
        echo "<td>$batch_step</td>";
        echo "<td> </td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
        $tmessage          = ' an error in the validating against tolerances ' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The details are as follows -:' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider ID ' . $tolerance_provider_id . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider Name ' . $tolerance_provider_name . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'ERROR the Batch Sellable Visits Total ' . $batch_run_sellable_visits;
        $tmessage          = $tmessage . ' was less than the Provider Tolerance Value ';
        $tmessage          = $tmessage . $tolerance_lower_sellable_visits . PHP_EOL;
        $e_mail            = error_mail( $tmessage );
        $tolerance_message = $tolerance_message . ' Sellable Visits < Tolerance ';
        } //$batch_run_sellable_visits < $tolerance_lower_sellable_visits
    IF ( $batch_run_sellable_visits > $tolerance_upper_sellable_visits )
        {
        $toleranceok   = 'N';
        $batch_code    = " 04 ";
        $batch_step    = '<font color="#FF0000">TOLERANCE ERROR';
        $batch_message = '<font color="#FF0000">Sellable Visits ';
        $batch_message = $batch_message . $batch_run_sellable_visits;
        $batch_message = $batch_message . ' is Greater than Upper Sellable Visits ';
        $batch_message = $batch_message . $tolerance_upper_sellable_visits;
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td> </td>";
        echo "<td>$batch_step</td>";
        echo "<td> </td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
        $tolerance_message = $tolerance_message . ' Sellable Visits > Tolerance ';
        $tmessage          = ' an error in the validating against tolerances ' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The details are as follows -:' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider ID ' . $tolerance_provider_id . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider Name ' . $tolerance_provider_name . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'ERROR the Batch Sellable Visits Total ' . $batch_run_sellable_visits;
        $tmessage          = $tmessage . ' was greater than the Provider Tolerance Value ';
        $tmessage          = $tmessage . $tolerance_upper_sellable_visits . PHP_EOL;
        $e_mail            = error_mail( $tmessage );
        } //$batch_run_sellable_visits > $tolerance_upper_sellable_visits
    //
    // Check the payout
    //
    IF ( $batch_run_payout < $tolerance_lower_payout )
        {
        $toleranceok   = 'N';
        $batch_code    = " 04 ";
        $batch_step    = '<font color="#FF0000">TOLERANCE ERROR';
        $batch_message = '<font color="#FF0000">Payout ';
        $batch_message = $batch_message . $batch_run_payout;
        $batch_message = $batch_message . ' is Less than than Lower Payout ';
        $batch_message = $batch_message . $tolerance_lower_payout;
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td> </td>";
        echo "<td>$batch_step</td>";
        echo "<td> </td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
        $tolerance_message = $tolerance_message . ' Payout < Tolerance ';
        $tmessage          = ' an error in the validating against tolerances ' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The details are as follows -:' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider ID ' . $tolerance_provider_id . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider Name ' . $tolerance_provider_name . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'ERROR the Batch Payout Total ' . $batch_run_payout;
        $tmessage          = $tmessage . ' was less than the Provider Tolerance Value ';
        $tmessage          = $tmessage . $tolerance_lower_payout . PHP_EOL;
        $e_mail            = error_mail( $tmessage );
        } //$batch_run_payout < $tolerance_lower_payout
    IF ( $batch_run_payout > $tolerance_upper_payout )
        {
        $toleranceok   = 'N';
        $batch_code    = " 04 ";
        $batch_step    = '<font color="#FF0000">TOLERANCE ERROR';
        $batch_message = '<font color="#FF0000">Payout ';
        $batch_message = $batch_message . $batch_run_payout;
        $batch_message = $batch_message . ' is Greater than Upper Payout ';
        $batch_message = $batch_message . $tolerance_upper_payout;
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td> </td>";
        echo "<td>$batch_step</td>";
        echo "<td> </td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
        $tolerance_message = $tolerance_message . ' Payout > Tolerance ';
        $tmessage          = ' an error in the validating against tolerances ' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The details are as follows -:' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider ID ' . $tolerance_provider_id . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider Name ' . $tolerance_provider_name . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'ERROR the Batch Payout Total ' . $batch_run_payout;
        $tmessage          = $tmessage . ' was greater than the Provider Tolerance Value ';
        $tmessage          = $tmessage . $tolerance_upper_payout . PHP_EOL;
        $e_mail            = error_mail( $tmessage );
        } //$batch_run_payout > $tolerance_upper_payout
    //
    // Check the Invalidated Visits
    //
    IF ( $batch_run_invalidated_visits < $tolerance_lower_invalidated_visits )
        {
        $toleranceok   = 'N';
        $batch_code    = " 04 ";
        $batch_step    = '<font color="#FF0000">TOLERANCE ERROR';
        $batch_message = '<font color="#FF0000">Invalidated Visits ';
        $batch_message = $batch_message . $batch_run_invalidated_visits;
        $batch_message = $batch_message . ' is Less than than Lower Invalidated Visits ';
        $batch_message = $batch_message . $tolerance_lower_invalidated_visits;
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td> </td>";
        echo "<td>$batch_step</td>";
        echo "<td> </td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
        $tolerance_message = $tolerance_message . ' Invalidated Visits < Tolerance ';
        $tmessage          = ' an error in the validating against tolerances ' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The details are as follows -:' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider ID ' . $tolerance_provider_id . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider Name ' . $tolerance_provider_name . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'ERROR the Batch Invalidated Visits Total ' . $batch_run_invalidated_visits;
        $tmessage          = $tmessage . ' was less than the Provider Tolerance Value ';
        $tmessage          = $tmessage . $tolerance_lower_invalidated_visits . PHP_EOL;
        $e_mail            = error_mail( $tmessage );
        } //$batch_run_invalidated_visits < $tolerance_lower_invalidated_visits
    IF ( $batch_run_invalidated_visits > $tolerance_upper_invalidated_visits )
        {
        $toleranceok   = 'N';
        $batch_code    = " 04 ";
        $batch_step    = '<font color="#FF0000">TOLERANCE ERROR';
        $batch_message = '<font color="#FF0000">Invalidated Visits ';
        $batch_message = $batch_message . $batch_run_invalidated_visits;
        $batch_message = $batch_message . ' is Greater than Upper Invalidated Visits ';
        $batch_message = $batch_message . $tolerance_upper_invalidated_visits;
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td> </td>";
        echo "<td>$batch_step</td>";
        echo "<td> </td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
        $tolerance_message = $tolerance_message . ' Invalidated Visits > Tolerance ';
        $tmessage          = ' an error in the validating against tolerances ' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The details are as follows -:' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider ID ' . $tolerance_provider_id . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider Name ' . $tolerance_provider_name . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'ERROR the Batch line Total ' . $batch_run_invalidated_visits;
        $tmessage          = $tmessage . ' was greater than the Provider Tolerance Value ';
        $tmessage          = $tmessage . $tolerance_upper_invalidated_visits . PHP_EOL;
        $e_mail            = error_mail( $tmessage );
        } //$batch_run_invalidated_visits > $tolerance_upper_invalidated_visits
    //
    // Check the line Impressions
    //
    IF ( $batch_run_impressions < $tolerance_lower_impressions )
        {
        $toleranceok   = 'N';
        $batch_code    = " 04 ";
        $batch_step    = '<font color="#FF0000">TOLERANCE ERROR';
        $batch_message = '<font color="#FF0000">Impressions ';
        $batch_message = $batch_message . $batch_run_impressions;
        $batch_message = $batch_message . ' is Less than than Lower Impressions ';
        $batch_message = $batch_message . $tolerance_lower_impressions;
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td> </td>";
        echo "<td>$batch_step</td>";
        echo "<td> </td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
        $tolerance_message = $tolerance_message . ' Impressions < Tolerance ';
        $tmessage          = ' an error in the validating against tolerances ' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The details are as follows -:' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider ID ' . $tolerance_provider_id . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider Name ' . $tolerance_provider_name . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'ERROR the Batch Impressions Total ' . $batch_run_impressions;
        $tmessage          = $tmessage . ' was less than the Provider Tolerance Value ';
        $tmessage          = $tmessage . $tolerance_lower_impressions . PHP_EOL;
        $e_mail            = error_mail( $tmessage );
        } //$batch_run_impressions < $tolerance_lower_impressions
    IF ( $batch_run_impressions > $tolerance_upper_impressions )
        {
        $toleranceok   = 'N';
        $batch_code    = " 04 ";
        $batch_step    = '<font color="#FF0000">TOLERANCE ERROR';
        $batch_message = '<font color="#FF0000">Impressions ';
        $batch_message = $batch_message . $batch_run_impressions;
        $batch_message = $batch_message . ' is Greater than Upper Impressions ';
        $batch_message = $batch_message . $tolerance_upper_impressions;
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td> </td>";
        echo "<td>$batch_step</td>";
        echo "<td> </td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
        $tolerance_message = $tolerance_message . ' Impressions > Tolerance ';
        $tmessage          = ' an error in the validating against tolerances ' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The details are as follows -:' . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider ID ' . $tolerance_provider_id . PHP_EOL;
        $tmessage          = $tmessage . 'The Provider Name ' . $tolerance_provider_name . PHP_EOL;
        $tmessage          = $tmessage . PHP_EOL;
        $tmessage          = $tmessage . 'ERROR the Batch Impressions Total ' . $batch_run_impressions;
        $tmessage          = $tmessage . ' was greater than the Provider Tolerance Value ';
        $tmessage          = $tmessage . $tolerance_upper_impressions . PHP_EOL;
        $e_mail            = error_mail( $tmessage );
        } //$batch_run_impressions > $tolerance_upper_impressions
    } //$Old_tolerance_batches != 0
//
if ( $toleranceok == 'Y' )
    {
    //
    // if the batch passes the Tolerance check we can update the tolerance values
    //
    if ( $toleranceok == 'Y' )
        {
        //
        // accumulate total values
        //
        $tolerance_batches                  = $tolerance_batches + 1;
        $tolerance_total_line               = $tolerance_total_line + $batch_run_line;
        $tolerance_total_sold_visits        = $tolerance_total_sold_visits + $batch_run_sold_visits;
        $tolerance_total_sellable_visits    = $tolerance_total_sellable_visits + $batch_run_sellable_visits;
        $tolerance_total_payout             = $tolerance_total_payout + $batch_run_payout;
        $tolerance_total_invalidated_visits = $tolerance_total_invalidated_visits + $batch_run_invalidated_visits;
        $tolerance_total_impressions        = $tolerance_total_impressions + $batch_run_impressions;
        //
        // calculate the lower and upper tolerance values
        //
        $acalc                              = ( $tolerance_total_line / $tolerance_batches );
        $bcalc                              = $acalc / 2;
        $tolerance_lower_line               = $bcalc;
        $tolerance_upper_line               = $acalc + $bcalc;
        $acalc                              = ( $tolerance_total_sold_visits / $tolerance_batches );
        $bcalc                              = $acalc / 2;
        $tolerance_lower_sold_visits        = $bcalc;
        $tolerance_upper_sold_visits        = $acalc + $bcalc;
        $acalc                              = ( $tolerance_total_sellable_visits / $tolerance_batches );
        $bcalc                              = $acalc / 2;
        $tolerance_lower_sellable_visits    = $bcalc;
        $tolerance_upper_sellable_visits    = $acalc + $bcalc;
        $acalc                              = ( $tolerance_total_payout / $tolerance_batches );
        $bcalc                              = $acalc / 2;
        $tolerance_lower_payout             = $bcalc;
        $tolerance_upper_payout             = $acalc + $bcalc;
        $acalc                              = ( $tolerance_total_invalidated_visits / $tolerance_batches );
        $bcalc                              = $acalc / 2;
        $tolerance_lower_invalidated_visits = $bcalc;
        $tolerance_upper_invalidated_visits = $acalc + $bcalc;
        $acalc                              = ( $tolerance_total_impressions / $tolerance_batches );
        $bcalc                              = $acalc / 2;
        $tolerance_lower_impressions        = $bcalc;
        $tolerance_upper_impressions        = $acalc + $bcalc;
        //
        // update the tolerance record
        //
        $sqla                               = "UPDATE Yeesshh_provider_tolerance
 SET 
 tolerance_batches = '$tolerance_batches',
 tolerance_total_line = '$tolerance_total_line',
 tolerance_total_sold_visits = '$tolerance_total_sold_visits',
 tolerance_total_sellable_visits = '$tolerance_total_sellable_visits',
 tolerance_total_payout = '$tolerance_total_payout',
 tolerance_total_invalidated_visits = '$tolerance_total_invalidated_visits',
 tolerance_total_impressions = '$tolerance_total_impressions', 
 tolerance_lower_line = '$tolerance_lower_line', 
 tolerance_lower_sold_visits = '$tolerance_lower_sold_visits', 
 tolerance_lower_sellable_visits = '$tolerance_lower_sellable_visits', 
 tolerance_lower_payout = '$tolerance_lower_payout',
 tolerance_lower_invalidated_visits = '$tolerance_lower_invalidated_visits', 
 tolerance_lower_impressions = '$tolerance_lower_impressions', 
 tolerance_upper_line = '$tolerance_upper_line', 
 tolerance_upper_sold_visits = '$tolerance_upper_sold_visits', 
 tolerance_upper_sellable_visits = '$tolerance_upper_sellable_visits', 
 tolerance_upper_payout = '$tolerance_upper_payout', 
 tolerance_upper_invalidated_visits = '$tolerance_upper_invalidated_visits', 
 tolerance_upper_impressions = '$tolerance_upper_impressions' 
 WHERE
 tolerance_provider_id ='$batch_header_provider_id'; ";
        $result                             = $connection->query( $sqla );
        } //$toleranceok == 'Y'
    //
    // set the batch file now as it has passed all tolerence test
    //
    $batch_error_message = 'Batch Has Passed Tolerance Check';
    $sqla                = "UPDATE Yeesshh_batch_header
 SET 
 batch_header_status_code = '4', 
 batch_header_status_info = '$tolerance_message' 
 WHERE batch_header_id = '$batch_header_id';";
    $result              = $connection->query( $sqla );
    } //$toleranceok == 'Y'
?>