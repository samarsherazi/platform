<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Underpay_Report.php
// This script prints the underpay daily report 
// Client   Yeesshh
// Author   Leslie Jarrett
// Version  1.0
// Date     27-10-2019
// ******************************************************************
//
//  Initialise the connection to the database and check that it is operational
//
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
require __DIR__ . DIRECTORY_SEPARATOR . "fpdf.php";


class PDF extends FPDF
{
    protected $B = 0;
    protected $I = 0;
    protected $U = 0;
    protected $HREF = '';

    function WriteHTML($html)
    {
        // HTML parser
        $html = str_replace("\n",' ',$html);
        $a = preg_split('/<(.*)>/U',$html,-1,PREG_SPLIT_DELIM_CAPTURE);
        foreach($a as $i=>$e)
        {
            if($i%2==0)
            {
                // Text
                if($this->HREF)
                    $this->PutLink($this->HREF,$e);
                else
                    $this->Write(5,$e);
            }
            else
            {
                // Tag
                if($e[0]=='/')
                    $this->CloseTag(strtoupper(substr($e,1)));
                else
                {
                    // Extract attributes
                    $a2 = explode(' ',$e);
                    $tag = strtoupper(array_shift($a2));
                    $attr = array();
                    foreach($a2 as $v)
                    {
                        if(preg_match('/([^=]*)=["\']?([^"\']*)/',$v,$a3))
                            $attr[strtoupper($a3[1])] = $a3[2];
                    }
                    $this->OpenTag($tag,$attr);
                }
            }
        }
    }

    function OpenTag($tag, $attr)
    {
        // Opening tag
        if($tag=='B' || $tag=='I' || $tag=='U')
            $this->SetStyle($tag,true);
        if($tag=='A')
            $this->HREF = $attr['HREF'];
        if($tag=='BR')
            $this->Ln(5);
    }

    function CloseTag($tag)
    {
        // Closing tag
        if($tag=='B' || $tag=='I' || $tag=='U')
            $this->SetStyle($tag,false);
        if($tag=='A')
            $this->HREF = '';
    }

    function SetStyle($tag, $enable)
    {
        // Modify style and select corresponding font
        $this->$tag += ($enable ? 1 : -1);
        $style = '';
        foreach(array('B', 'I', 'U') as $s)
        {
            if($this->$s>0)
                $style .= $s;
        }
        $this->SetFont('',$style);
    }

    function PutLink($URL, $txt)
    {
        // Put a hyperlink
        $this->SetTextColor(0,0,255);
        $this->SetStyle('U',true);
        $this->Write(5,$txt,$URL);
        $this->SetStyle('U',false);
        $this->SetTextColor(0);
    }
// Page header
function Header()
{
    // Logo
    $this->Image('logo.png',10,6,30);
    // Arial bold 15
    $this->SetFont('Arial','B',15);
    // Move to the right
    $this->Cell(80);
    // Title
    $this->Cell(0,10,'myDSP Daily Underpay Calculation Report      ',0,0,'C');
    // Line break
    $this->Ln(20);
}

// Page footer
function Footer()
{
    // Position at 1.5 cm from bottom
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
    // Page number
    $this->Cell(80,10,'FOR INTERNAL USE ONLY                Page '.$this->PageNo().'/{nb}',0,0,'C');
}
}
// Instanciation of inherited class
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage('Landscape','A4');
$pdf->SetFont('Times','',12);
$html = 'myDSP Daily Underpay Calculation Report <br><br>';
$pdf->WriteHTML($html);
$html= 'Notes -: <br><br>';
$pdf->WriteHTML($html);
$html = 'Formula for the underpay calculation:  <br>';
$pdf->WriteHTML($html);
$html = '- On the previous 7 days (yesterday not included, the 7 before)<br>';
$pdf->WriteHTML($html);
$html = '- Average difference between Gross revenue and Net revenue at the remote feed level';
$pdf->WriteHTML($html);
//Disable automatic page break
$pdf->SetAutoPageBreak(false);
//
// get the list of providers 
//
$sqla = "SELECT * from Yeesshh_provider_control order by provider_control_master_id"; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
    {
    $provider = $rowa[ 'provider_control_master_id' ];
    $reportgross     = 0;
    $reportestimated = 0;
    $reportnet       = 0;
    $countdays       = 0;
    $totalgross      = 0;
    $totalnet        = 0;
    $totaldiff       = 0;
    $averagegross    = 0;
    $averagenet      = 0;
    $underpayamount  = 0;
    $underpaypercent = 0;
    //
    //  process existing record 8  
    //  get the percentage figure to calculate estimated revenue 
    //  store the record in the archive table
    //
        $sqla   = "SELECT * from Yeesshh_provider_master ";
        $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
        $sqla   = $sqla . "AND master_sub_record = 8 ";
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
                    $history_remote_feed_id           =  $row[ 'master_remote_feed_id' ];
                    $history_sub_date                 =  $row[ 'master_sub_date' ];
                    $history_provider_name            =  $row[ 'master_provider_name' ];
                    $history_count_days               =  $row[ 'master_daily_line' ];
                    $history_total_gross_revenue      =  $row[ 'master_total_gross_revenue' ];
                    $history_total_net_revenue        =  $row[ 'master_total_net_revenue' ];
                    $history_daily_gross_revenue      =  $row[ 'master_daily_gross_revenue' ];
                    $history_daily_net_revenue        =  $row[ 'master_daily_net_revenue' ];
                    $history_average_gross_revenue    =  $row[ 'master_average_gross_revenue' ];
                    $history_average_net_revenue      =  $row[ 'master_average_net_revenue' ];
                    $history_underpay_amount          =  $row[ 'master_underpay_amount' ];
                    $history_underpay_percent         =  $row[ 'master_underpay_percent' ];
                    $history_estimated_revenue        =  $row[ 'master_estimated_revenue' ];
                }
            }
    // 
    // process day 2 for percentage number that is used in estimated calculations  
    //
    $sqla   = "SELECT * from Yeesshh_provider_master ";
    $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
    $sqla   = $sqla . "AND master_sub_record = 2 ";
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
    $estimated_percent                    = $row[ 'master_underpay_percent' ];
            } 
        }
           
    // 
    // process day 0 for heading 
    //
    $sqla   = "SELECT * from Yeesshh_provider_master ";
    $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
    $sqla   = $sqla . "AND master_sub_record = 0 ";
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
    $master_provider_name                 = $row[ 'master_provider_name' ];
    $master_sub_date                      = $row[ 'master_sub_date' ];
    $report_date                          = $row[ 'master_sub_date' ];
    $summary_date                         = $row[ 'master_sub_date' ];
    $estimated_gross_revenue_yeesshh      = $row[ 'master_daily_gross_revenue_yeesshh' ];
    $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
            } 
        }
    //Add first page
    $pdf->AddPage('Landscape','A4');
 

        //set initial y axis position per page
        $y_axis_initial = 20;
        $y_axis = 0;
        $row_height = 5;
        //print column titles
        $pdf->SetFillColor(232,232,232);
        $pdf->SetFont('Arial','B',12);
        $pdf->SetY($y_axis_initial);
        $pdf->SetX(5);
        $pdf->Cell(50,6,'Description',1,0,'C',1);
        $pdf->Cell(50,6,'Details',1,0,'C',1);
        $pdf->Cell(45,6,'',1,0,'C',1);
        $pdf->Cell(45,6,'',1,0,'C',1);
        $pdf->Cell(45,6,'',1,0,'C',1);
        $y_axis = $y_axis_initial + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(50,6,'Provider',1,0,'L',1);
        $pdf->Cell(50,6,$provider,1,0,'L',1);
        $pdf->Cell(45,6,'',1,0,'C',1);
        $pdf->Cell(45,6,'',1,0,'C',1);
        $pdf->Cell(45,6,'',1,0,'C',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(50,6,'Name',1,0,'L',1);
        $pdf->Cell(50,6,$master_provider_name,1,0,'L',1);
        $pdf->Cell(45,6,'',1,0,'C',1);
        $pdf->Cell(45,6,'',1,0,'C',1);
        $pdf->Cell(45,6,'',1,0,'C',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(50,6,'',1,0,'L',1);
        $pdf->Cell(50,6,'',1,0,'L',1);
        $pdf->Cell(45,6,'',1,0,'R',1);
        $pdf->Cell(45,6,'',1,0,'R',1);
        $pdf->Cell(45,6,'',1,0,'R',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(50,6,'Current',1,0,'C',1);
        $pdf->Cell(50,6,'Date',1,0,'C',1);
        $pdf->Cell(45,6,'Gross Revenue',1,0,'C',1);
        $pdf->Cell(45,6,'Estimated Revenue',1,0,'C',1);
        $pdf->Cell(45,6,'Net Revenue',1,0,'C',1);
        $y_axis = $y_axis + $row_height;
        $dailydiff  =  $estimated_gross_revenue_yeesshh - $master_daily_net_revenue;
        $estimatedrevenue = $estimated_gross_revenue_yeesshh * $estimated_percent;
        $estimatedrevenue = $estimatedrevenue / 100;
        $notes = '';
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(50,6,'',1,0,'L',1);
        $pdf->Cell(50,6,$summary_date,1,0,'L',1);
        $pdf->Cell(45,6,money_format('%.2n',$estimated_gross_revenue_yeesshh),1,0,'R',1);
        $pdf->Cell(45,6,money_format('%.2n',$estimatedrevenue),1,0,'R',1);
        $pdf->Cell(45,6,money_format('%.2n',$master_daily_net_revenue),1,0,'R',1);
//
// store the total 
//
//        $reportgross     = $reportgross + $estimated_gross_revenue_yeesshh;
//        $reportestimated = $reportestimated +  $estimatedrevenue;
//        $reportnet       = $reportnet + $master_daily_net_revenue;

        $y_axis = $y_axis + $row_height;
    $pdf->SetY($y_axis);
    $pdf->SetX(5);
    $pdf->Cell(50,6,'',1,0,'L',1);
    $pdf->Cell(50,6,'',1,0,'R',1);
    $pdf->Cell(45,6,'',1,0,'R',1);
    $pdf->Cell(45,6,'',1,0,'R',1);
    $pdf->Cell(45,6,'',1,0,'R',1);
    $y_axis = $y_axis + $row_height;
    $pdf->SetY($y_axis);
    $pdf->SetX(5);
    $pdf->Cell(50,6,'History',1,0,'C',1);
    $pdf->Cell(50,6,'',1,0,'C',1);
    $pdf->Cell(45,6,'',1,0,'C',1);
    $pdf->Cell(45,6,'',1,0,'C',1);
    $pdf->Cell(45,6,'',1,0,'C',1);
    $sqlax   = "SELECT * from Yeesshh_underpay_history ";
    $sqlax   = $sqlax . "WHERE history_remote_feed_id ='$provider' ";
    $sqlax   = $sqlax . "ORDER BY  history_sub_date DESC limit 7 ";
    //
    // execute the search
    //
    $resultx = mysqli_query( $connection, $sqlax );
    //
    // If data has been found
    //
    if ( $resultx->num_rows > 0 )
        {
        while ( $rowx = $resultx->fetch_assoc() )
            {
    $history_sub_date                      = $rowx[ 'history_sub_date' ];
    $history_daily_gross_revenue           = $rowx[ 'history_daily_gross_revenue' ];
    $history_daily_net_revenue             = $rowx[ 'history_daily_net_revenue' ];
    $history_estimated_revenue             = $rowx[ 'history_estimated_revenue' ];
if($history_estimated_revenue  !=0){
    $y_axis = $y_axis + $row_height;
    $pdf->SetY($y_axis);
    $pdf->SetX(5);
    $pdf->Cell(50,6,'',1,0,'R',1);
    $pdf->Cell(50,6,$history_sub_date,1,0,'L',1);
    $pdf->Cell(45,6,money_format('%.2n',$history_daily_gross_revenue),1,0,'R',1);
    $pdf->Cell(45,6,money_format('%.2n',$history_estimated_revenue),1,0,'R',1);
    $pdf->Cell(45,6,money_format('%.2n',$history_daily_net_revenue),1,0,'R',1);
    $reportgross     = $reportgross + $history_daily_gross_revenue;
    $reportestimated = $reportestimated +  $history_estimated_revenue;
    $reportnet       = $reportnet + $history_daily_net_revenue;

}
    } 
} 
    $y_axis = $y_axis + $row_height;
    $pdf->SetY($y_axis);
    $pdf->SetX(5);
    $pdf->Cell(50,6,'Total',1,0,'C',1);
    $pdf->Cell(50,6,'',1,0,'L',1);
    $pdf->Cell(45,6,money_format('%.2n',$reportgross),1,0,'R',1);
    $pdf->Cell(45,6,money_format('%.2n',$reportestimated),1,0,'R',1);
    $pdf->Cell(45,6,money_format('%.2n',$reportnet),1,0,'R',1);
       
       
        $notes = '';
            $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(50,6,'',1,0,'L',1);
        $pdf->Cell(50,6,'',1,0,'L',1);
        $pdf->Cell(45,6,'',1,0,'R',1);
        $pdf->Cell(45,6,'',1,0,'R',1);
        $pdf->Cell(45,6,'',1,0,'R',1);
        $y_axis = $y_axis + $row_height;
           $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(50,6,'Underpay',1,0,'C',1);
        $pdf->Cell(50,6,'',1,0,'C',1);
        $pdf->Cell(45,6,'',1,0,'C',1);
        $pdf->Cell(45,6,'',1,0,'C',1);
        $pdf->Cell(45,6,'',1,0,'C',1);
        $y_axis = $y_axis + $row_height;

           // 
            // process day 1
            //
            $sqla   = "SELECT * from Yeesshh_provider_master ";
            $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
            $sqla   = $sqla . "AND master_sub_record = 1 ";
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
            $master_provider_name                 = $row[ 'master_provider_name' ];
            $master_sub_date                      = $row[ 'master_sub_date' ];
            $report_date                          = $row[ 'master_sub_date' ];
            $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
            $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
            $notes = '';
            $pdf->SetY($y_axis);
            $pdf->SetX(5);
            $pdf->Cell(50,6,'Calculated For',1,0,'L',1);
            $pdf->Cell(50,6,$master_sub_date,1,0,'L',1);
            $pdf->Cell(45,6,'',1,0,'R',1);
            $pdf->Cell(45,6,'',1,0,'R',1);
            $pdf->Cell(45,6,'',1,0,'R',1);
            $y_axis = $y_axis + $row_height;
                    } 
                }

    if($master_daily_net_revenue != 0){
    $countdays  =  $countdays   + 1;
    $totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
    $totalnet   =  $totalnet    + $master_daily_net_revenue;
    $dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
    $totaldiff  =  $totaldiff + $dailydiff;
    $notes = '';
    }
    // 
    // process day 2
    //
    $sqla   = "SELECT * from Yeesshh_provider_master ";
    $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
    $sqla   = $sqla . "AND master_sub_record = 2 ";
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
    $master_sub_date                      = $row[ 'master_sub_date' ];
    $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
    $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
            } 
        }
    if($master_daily_net_revenue != 0){
    $countdays  =  $countdays   + 1;
    $totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
    $totalnet   =  $totalnet    + $master_daily_net_revenue;
    $dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
    $totaldiff  =  $totaldiff + $dailydiff;
    $notes = '';
    }

    // 
    // process day 3
    //
    $sqla   = "SELECT * from Yeesshh_provider_master ";
    $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
    $sqla   = $sqla . "AND master_sub_record = 3 ";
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
    $master_sub_date                      = $row[ 'master_sub_date' ];
    $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
    $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
            } 
        }
    if($master_daily_net_revenue != 0){
    $countdays  =  $countdays   + 1;
    $totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
    $totalnet   =  $totalnet    + $master_daily_net_revenue;
    $dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
    $totaldiff  =  $totaldiff + $dailydiff;
    $notes = '';
    }

    // 
    // process day 4
    //
    $sqla   = "SELECT * from Yeesshh_provider_master ";
    $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
    $sqla   = $sqla . "AND master_sub_record = 4 ";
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
    $master_sub_date                      = $row[ 'master_sub_date' ];
    $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
    $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
            } 
        }
        if($master_daily_net_revenue != 0){
        $countdays  =  $countdays   + 1;
        $totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
        $totalnet   =  $totalnet    + $master_daily_net_revenue;
        $dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
        $totaldiff  =  $totaldiff + $dailydiff;
        $notes = '';
        }
    // 
    // process day 5
    //
    $sqla   = "SELECT * from Yeesshh_provider_master ";
    $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
    $sqla   = $sqla . "AND master_sub_record = 5 ";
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
    $master_sub_date                      = $row[ 'master_sub_date' ];
    $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
    $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
            } 
        }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
$dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
$totaldiff  =  $totaldiff + $dailydiff;
}

    // 
    // process day 6
    //
    $sqla   = "SELECT * from Yeesshh_provider_master ";
    $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
    $sqla   = $sqla . "AND master_sub_record = 6 ";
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
    $master_sub_date                      = $row[ 'master_sub_date' ];
    $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
    $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
            } 
        }
    if($master_daily_net_revenue != 0){
    $countdays  =  $countdays   + 1;
    $totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
    $totalnet   =  $totalnet    + $master_daily_net_revenue;
    $dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
    $totaldiff  =  $totaldiff + $dailydiff;
    $notes = '';
     }

    // 
    // process day 7
    //
    $sqla   = "SELECT * from Yeesshh_provider_master ";
    $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
    $sqla   = $sqla . "AND master_sub_record = 7 ";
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
    $master_sub_date                      = $row[ 'master_sub_date' ];
    $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
    $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
            } 
        }
        if($master_daily_net_revenue != 0){
        $countdays  =  $countdays   + 1;
        $totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
        $totalnet   =  $totalnet    + $master_daily_net_revenue;
        $dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
        $totaldiff  =  $totaldiff + $dailydiff;

        }
   
    //
    // now we have 7 days of data if any was found 
    //

    if($countdays != 0){
    $totalgross      = round($totalgross,2);
    $totalnet        = round($totalnet,2);
    $averagegross    = $totalgross/$countdays;
    $averagegross    = round($averagegross,2);
    $averagenet      = $totalnet/$countdays;
    $averagenet      = round($averagenet,2);
    $underpayamount  = $averagegross - $averagenet;
    $underpaypercent = ($averagenet !== 0 ? ($averagenet / $averagegross) : 0) * 100;
    $underpaypercent = round($underpaypercent,2);
    }
    $pdf->SetY($y_axis);
    $pdf->SetX(5);
    $pdf->Cell(50,6,'Underpayment ',1,0,'L',1);
    $pdf->Cell(50,6,'',1,0,'L',1);
    $pdf->Cell(45,6,money_format('%.2n',$underpayamount),1,0,'R',1);
    $pdf->Cell(45,6,'',1,0,'R',1);
    $pdf->Cell(45,6,'',1,0,'R',1);
    $y_axis = $y_axis + $row_height;
    $pdf->SetY($y_axis);
    $pdf->SetX(5);
    $pdf->Cell(50,6,'%age of Gross',1,0,'L',1);
    $pdf->Cell(50,6,'',1,0,'L',1);
    $pdf->Cell(45,6,money_format('%.2n',$underpaypercent),1,0,'R',1);
    $pdf->Cell(45,6,'',1,0,'R',1);
    $pdf->Cell(45,6,'',1,0,'R',1);

    $y_axis = $y_axis + $row_height;
    }
}
//
//   summary page at end 
//
    $pdf->AddPage('Landscape','A4');
 

    //set initial y axis position per page
    $y_axis_initial = 20;
    $y_axis = 0;
    $row_height = 5;
    //print column titles
    $pdf->SetFillColor(232,232,232);
    $pdf->SetFont('Arial','B',12);
    $pdf->SetY($y_axis_initial);
    $pdf->SetX(5);
    $pdf->Cell(50,6,'Summary for',1,0,'C',1);
    $pdf->Cell(50,6,$summary_date ,1,0,'C',1);
    $pdf->Cell(45,6,'Gross Revenue',1,0,'C',1);
    $pdf->Cell(45,6,'Estimated Revenue',1,0,'C',1);
    $pdf->Cell(45,6,'Net Revenue',1,0,'C',1);
    
    $y_axis = $y_axis_initial + $row_height;
    $reportgross     = 0;
    $reportestimated = 0;
    $reportnet       = 0;
//
// get the list of providers 
//
$sqla = "SELECT * from Yeesshh_provider_control order by provider_control_master_id"; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
    {
    $provider = $rowa[ 'provider_control_master_id' ];
    $sqla   = "SELECT * from Yeesshh_provider_master ";
    $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
    $sqla   = $sqla . "AND master_sub_record = 2 ";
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
    $estimated_percent                    = $row[ 'master_underpay_percent' ];
            } 
        }
    $sqla   = "SELECT * from Yeesshh_provider_master ";
    $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
    $sqla   = $sqla . "AND master_sub_record = 0 ";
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
    $master_provider_name                 = $row[ 'master_provider_name' ];
    $master_sub_date                      = $row[ 'master_sub_date' ];
    $report_date                          = $row[ 'master_sub_date' ];
    $estimated_gross_revenue_yeesshh      = $row[ 'master_daily_gross_revenue_yeesshh' ];
    $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
        $estimatedrevenue = $estimated_gross_revenue_yeesshh * $estimated_percent;
        $estimatedrevenue = $estimatedrevenue / 100;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(50,6,$provider,1,0,'L',1);
        $pdf->Cell(50,6,$master_provider_name,1,0,'L',1);
        $pdf->Cell(45,6,money_format('%.2n',$estimated_gross_revenue_yeesshh),1,0,'R',1);
        $pdf->Cell(45,6,money_format('%.2n',$estimatedrevenue),1,0,'R',1);
        $pdf->Cell(45,6,money_format('%.2n',$master_daily_net_revenue),1,0,'R',1);;
        $y_axis = $y_axis + $row_height;
//
// store the total 
//
        $reportgross     = $reportgross + $estimated_gross_revenue_yeesshh;
        $reportestimated = $reportestimated +  $estimatedrevenue;
        $reportnet       = $reportnet + $master_daily_net_revenue;
} 
} 
    }
}
    $y_axis = $y_axis + $row_height;
    $pdf->SetY($y_axis);
    $pdf->SetX(5);
    $pdf->Cell(50,6,'Total',1,0,'C',1);
    $pdf->Cell(50,6,'',1,0,'L',1);
    $pdf->Cell(45,6,money_format('%.2n',$reportgross),1,0,'R',1);
    $pdf->Cell(45,6,money_format('%.2n',$reportestimated),1,0,'R',1);
    $pdf->Cell(45,6,money_format('%.2n',$reportnet),1,0,'R',1);
       mysqli_close($connection); 
        $pdfname = './reports/Yeesshh_Underpay_'.$report_date.'.pdf';
        //Send file
        $pdf->Output('F', $pdfname);
?>
 