<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Batch_Report.php
// This script prints the Batch Summary daily report 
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
    $this->Cell(0,10,'Daily Batch Processing Report      ',0,0,'C');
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
$pdf->AddPage('Portrait','A4');
$pdf->SetFont('Times','',12);
$html = 'Daily Batch Processing Report <br><br>';
$pdf->WriteHTML($html);
$html= 'Notes -: <br><br>';
$pdf->WriteHTML($html);
$html = 'Shows Batch Summary Details  <br>';
$pdf->WriteHTML($html);
$html = 'For batches run during the previous day <br>';
$pdf->WriteHTML($html);
$html = 'Does not Include any Deleted batches ';
$pdf->WriteHTML($html);
//Disable automatic page break
$pdf->SetAutoPageBreak(false);
//
// get the list of providers 
//
$sqla = "SELECT * from Yeesshh_provider_control order by provider_control_master_id limit 1"; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
    {
    $provider = $rowa[ 'provider_control_master_id' ];
    $sqlb   = "SELECT * from Yeesshh_provider_master ";
    $sqlb   = $sqlb . "WHERE master_remote_feed_id ='$provider' ";
    $sqlb   = $sqlb . "AND master_sub_record = 1 ";
    //
    // execute the search
    //
    $resultb = mysqli_query( $connection, $sqlb );
    //
    // If data has been found
    //
    if ( $resultb->num_rows > 0 )
        {
        while ( $rowb = $resultb->fetch_assoc() )
            {
    $report_date       = $rowb[ 'master_sub_date' ];
    $report_date_start = $report_date.' 00:00:00';
    $report_date_end   = $report_date.' 23:59:59';   
            } 
        }
    }
}
//  we have the date in $report_date start and end 
//  now we need to get all batches for that date and time slot 
//
$sqlc   = "SELECT * from Yeesshh_batch_header ";
// $sqlc   = $sqlc . "WHERE batch_header_batch_time >= '$report_date_start' ";
 $sqlc   = $sqlc . "WHERE  batch_header_feed_date = '$report_date' ";
// $sqlc   = $sqlc . "AND batch_header_batch_time <= '$report_date_end' ";
$sqlc   = $sqlc . "ORDER BY  batch_header_batch_time  ";
//
// execute the search
//

$resultc = mysqli_query( $connection, $sqlc );
//
// If data has been found
//
if ( $resultc->num_rows > 0 )
  {
  while ( $rowc = $resultc->fetch_assoc() )
    {
//  get the fields from the batch header 
            $batch_header_id                  = $rowc[ 'batch_header_id' ];
            $batch_header_type                = $rowc[ 'batch_header_type' ];
            $batch_header_mapping_id          = $rowc[ 'batch_header_mapping_id' ];
            $batch_header_mapping_name        = $rowc[ 'batch_header_mapping_name' ];
            $batch_header_provider_id         = $rowc[ 'batch_header_provider_id' ];
            $batch_header_provider_name       = $rowc[ 'batch_header_provider_name' ];
            $batch_header_provider_feed       = $rowc[ 'batch_header_provider_feed' ];
            $batch_header_batch_time          = $rowc[ 'batch_header_batch_time' ];
            $batch_header_feed_date           = $rowc[ 'batch_header_feed_date' ];
            $batch_header_hour_from           = $rowc[ 'batch_header_hour_from' ];
            $batch_header_hour_to             = $rowc[ 'batch_header_hour_to' ];
            $batch_header_status_code         = $rowc[ 'batch_header_status_code' ];
            $batch_header_status_info         = $rowc[ 'batch_header_status_info' ];
            $batch_header_status_flag         = $rowc[ 'batch_header_status_flag' ];
            $batch_header_line                = $rowc[ 'batch_header_line' ];
            $batch_header_gross_impressions   = $rowc[ 'batch_header_gross_impressions' ];
            $batch_header_gross_revenue       = $rowc[ 'batch_header_gross_revenue' ];
            $batch_header_net_impressions     = $rowc[ 'batch_header_net_impressions' ];
            $batch_header_net_revenue         = $rowc[ 'batch_header_net_revenue' ];
            $batch_header_invalid_impressions = $rowc[ 'batch_header_invalid_impressions' ];
            $batch_header_invalid_revenue     = $rowc[ 'batch_header_invalid_revenue' ];
            $batch_header_override_tolerance  = $rowc[ 'batch_header_override_tolerance' ];
            $new_datetime = DateTime::createFromFormat( "Y-m-d H:i:s", $batch_header_batch_time );
            $batch_date   = $new_datetime->format( 'Y-m-d ' );
            $batch_time   = $new_datetime->format( 'H:i:s' );
            if ( $batch_header_type == 'M' ) {
                $batch_type = 'Manual';
            } //$batch_header_type == 'M'
            if ( $batch_header_type == 'A' ) {
                $batch_type = 'Automatic';
            } //$batch_header_type == 'A'
            $new_datetime = DateTime::createFromFormat( "Y-m-d", $batch_header_feed_date );
            $feed_date    = $new_datetime->format( 'Y-m-d ' );
            if ( $batch_header_status_flag == 'S' ) {
                $batch_header_status_text = 'Suspended';
            } //$batch_header_status_flag == 'S'
            if ( $batch_header_status_flag == 'C' ) {
                $batch_header_status_text = 'Completed';
            } //$batch_header_status_flag == 'C'

    //Add first page
    $pdf->AddPage('Portrait','A4');
        //set initial y axis position per page
        $y_axis_initial = 25;
        $y_axis = 0;
        $row_height = 6;
        //print column titles
        $pdf->SetFillColor(232,232,232);
        $pdf->SetFont('Arial','B',12);
        $pdf->SetY($y_axis_initial);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Description',1,0,'C',1);
        $pdf->Cell(80,6,'Details',1,0,'C',1);
        $y_axis = $y_axis_initial + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Batch Date',1,0,'L',1);
        $pdf->Cell(80,6,$batch_date,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Batch Time',1,0,'L',1);
        $pdf->Cell(80,6,$batch_time,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Batch Number',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_id,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Batch Type',1,0,'L',1);
        $pdf->Cell(80,6,$batch_type,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Provider Id',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_provider_id,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Provider Id Name',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_provider_name,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Provider Feed Date',1,0,'L',1);
        $pdf->Cell(80,6,$feed_date,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Feed Hour From',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_hour_from,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Feed Hour To',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_hour_to,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Batch Section Code',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_status_code,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Batch Section Information',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_status_info,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Batch Status',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_status_text,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Tolerance Check Override',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_override_tolerance,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Total Lines in the batch',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_line,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Total Gross Impressions',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_gross_impressions,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Total Gross Revenue',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_gross_revenue,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Net Impressions',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_net_impressions,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Net Revenue',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_net_revenue,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Invalid Impressions',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_invalid_impressions,1,0,'L',1);
        $y_axis = $y_axis + $row_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(5);
        $pdf->Cell(80,6,'Invalid Revenue',1,0,'L',1);
        $pdf->Cell(80,6,$batch_header_invalid_revenue,1,0,'L',1);
        $y_axis = $y_axis + $row_height;

    }
}
        mysqli_close($connection); 
        $pdfname = './reports/Yeesshh_Batch_Report_'.$report_date.'.pdf';
        //Send file
        $pdf->Output('F', $pdfname);
?>
 