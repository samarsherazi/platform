<?php
// ******************************************************************
// PHP script Yeesshh_Special_Csv_Processing_5.php
// This script is used to edit csv values that are
// unique just for this provider
// Every Provider will have this script even if you do not need 
// to edit any of the csv field variables 
// Client Yeesshh
// Author Yeesshh ETL Processing
// Version 1.0
// Date 2019-10-22
// ******************************************************************
//
// Details for this script are 
// Remote Feed Id 5
// Provider Name  Zeropark 5
// Number of Fields in Csv File 7
// Number of Header Lines in Csv File 1
// 
// The CSV fields are in the array  $csvdata for all the lines 
// we build a string of the values called $csvraw to add in at the end of the
// array.
mail("fabricio@yeesshh.com", "zp 5", $master_error);	
mail("fabricio@yeesshh.com", "zp 5 24", __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php");	
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
mail("fabricio@yeesshh.com", "zp 25", $master_error);
$unwanted_array = array(  
'Š'=>'S', 
'š'=>'s', 
'Ž'=>'Z', 
'ž'=>'z', 
'À'=>'A', 
'Á'=>'A', 
'Â'=>'A', 
'Ã'=>'A', 
'Ä'=>'A', 
'Å'=>'A', 
'Æ'=>'A', 
'Ç'=>'C', 
'È'=>'E', 
'É'=>'E',
'Ê'=>'E', 
'Ë'=>'E', 
'Ì'=>'I', 
'Í'=>'I', 
'Î'=>'I', 
'Ï'=>'I', 
'Ñ'=>'N', 
'Ò'=>'O', 
'Ó'=>'O', 
'Ô'=>'O', 
'Õ'=>'O', 
'Ö'=>'O', 
'Ø'=>'O', 
'Ù'=>'U', 
'Ú'=>'U', 
'Û'=>'U', 
'Ü'=>'U', 
'Ý'=>'Y', 
'Þ'=>'B', 
'ß'=>'Ss', 
'à'=>'a', 
'á'=>'a', 
'â'=>'a', 
'ã'=>'a', 
'ä'=>'a', 
'å'=>'a', 
'æ'=>'a', 
'ç'=>'c', 
'è'=>'e', 
'é'=>'e', 
'ê'=>'e', 
'ë'=>'e', 
'ì'=>'i', 
'í'=>'i', 
'î'=>'i', 
'ï'=>'i', 
'ð'=>'o', 
'ñ'=>'n', 
'ò'=>'o', 
'ó'=>'o', 
'ô'=>'o', 
'õ'=>'o', 
'ö'=>'o', 
'ø'=>'o', 
'ù'=>'u', 
'ú'=>'u', 
'û'=>'u', 
'ý'=>'y', 
'þ'=>'b', 
'ÿ'=>'y', 
'!'=>'', 
'"'=>'',
"'"=>'');
// function to get rid of unwanted characters from a csv field  
//	
//  parameter $pfld the string to check 
//	paramater $pary the array to check
//  
//  return value $pclean is the text that has been checked 
//
//  if not a substitution then the original value 
mail("fabricio@yeesshh.com", "zp 101", $master_error);
if (!function_exists('clean_txt'))
{
function clean_txt($pfld,$unwanted)
{
$pclean = strtr( $pfld, $unwanted);
return $pclean;
}}
if (!function_exists('check_output'))
{
function check_output ($outkey,$fieldcode) {
$result = 0;
$result = isset($fieldcode[$outkey]) ? $fieldmappings[$outkey] : null;
return $result;
}}
if (!function_exists('csv_to_array'))
{
function csv_to_array($filename='', $delimiter=',')
{
if(!file_exists($filename) || !is_readable($filename))
return FALSE;
$header = NULL;
$data = array();
if (($handle = fopen($filename, 'r')) !== FALSE)
{
while (($row = fgetcsv($handle, 0, $delimiter)) !== FALSE)
{
if(!$header)
{
$header = $row;
}
else
{
if(count($header)!=count($row)){ continue; }
$data[] = array_combine($header, $row);
}
}
fclose($handle);
}
return $data;
}
}
//  build an array of the field mappings to check the data with
//
//  get the mapping [02] record for the provider into an array  
// so we only read this once for the whole csv file
//
$fieldmappings = array();
$sqlg     = "SELECT * from Yeesshh_provider_mapping ";
$sqlg     = $sqlg . "WHERE provider_master_id         = '5' ";
$sqlg     = $sqlg . "AND   provider_mapping_category  = '02' ";
$resultg  = mysqli_query( $connection, $sqlg );
//
// If data has been found
//
if ( $resultg->num_rows > 0 ) {;
while ( $rowg = $resultg->fetch_assoc() ) {;
$provider_mapping_code     = $rowg['provider_mapping_code' ];
$provider_mapping_text     = $rowg['provider_mapping_text' ];
$fieldmappings [$provider_mapping_code] = $provider_mapping_text;
} 
} 
// loop to split up and process the csv in 5000 record chunks to enable large files 
// processed 
// 
// set temprary name for the work file 
//
$chunk_file = '';
$chunk_file = $process_folder . DIRECTORY_SEPARATOR;
$chunk_file = $chunk_file . 'CsvChunk_';
$chunk_file = $chunk_file . $process_id;
if (($handle = fopen($batch_file, "r")) !== false) {;
$columns = fgetcsv($handle, 1000, ",");
fclose($handle);
}
$csv = new SplFileObject($batch_file);
$csv->setFlags(SplFileObject::READ_CSV);
$start = 0;
$batch = 5000;
$counter = 1;
while (!$csv->eof())
{
$data = array();
foreach(new LimitIterator($csv, $start, $batch) as $num =>$line)
{
$data[$num] = $line;
}
$fp = fopen($chunk_file."_".$counter.'.csv', 'w');
if($counter >= 2){
fputcsv($fp, $columns);
}
foreach ($data as $fields) {
fputcsv($fp, $fields);
}
fclose($fp);
$start += $batch;
$counter++;
}
//        
$csv_count = 1;
//
// set batch line number 
//
$batch_line_counter = 1;
//
// loop to extract csv fields
//
while ( $csv_count < $counter ) {
$filex = $chunk_file."_".$csv_count.'.csv';
// 
$csvdata = csv_to_array($filex);
foreach($csvdata as $primekey => $primevalue){
foreach( $primevalue as $subkey => $subvalue){ 
// 
// special coding for provider goes here 
// you first test the Value of $subkey to see if this is what you want to 
// modify
// The data you want to modify is in the field $subvalue 
// after modigy put it back using the $key and $subkey pointers 
//
// modify target to get just the subid 
//
if($subkey == 'Target'){
$founddiv = strpos($subvalue, ";");
if($founddiv >= 1){
$subvalue = substr($subvalue,0,$founddiv);
$csvdata [$primekey] [$subkey] = $subvalue;
}
}
//
// modify country  to get just the 2 character country code 
//
if($subkey == 'Country'){
$subvalue     = clean_txt($subvalue ,$unwanted_array);
$subvalue = substr($subvalue,0,2);
$csvdata [$primekey] [$subkey] = $subvalue;
}
//
// end of getting a row of data 
   }
// go back and process next row of data in the array
}
$csvoutput = array();
// 
// read the current array a line by line 
// 
foreach($csvdata as $primekey => $primevalue){
$csvraw = '';
foreach($primevalue as $subkey => $subvalue){
$csvraw = $csvraw.$subvalue.' ';
//
// get the mapping code value 
//
$mapped = isset($fieldmappings[$subkey]) ? $fieldmappings[$subkey] : null ;
if($mapped == '0'){ 
unset($csvdata[$primekey] [$subkey]);
}
// end of getting a row of data 
}
$csvRaw = clean_txt($csvRaw,$unwanted_array);
$csvdata [$primekey] ['Rawdata'] = $csvraw;
//
// go back and process next row of data in the array
}
// 
// set new keys for the output array
//
$keyn1	= '1';	
$keyn2	= '2';			
$keyn3	= '3';	
$keyn4	= '4';		
$keyn5	= '5';	
$keyn6	= '6';	
$keyn7	= '7';
$keyn8	= '8';	
$keyn9	= '9';
$keyn10	= '10'; 
$keyn11	= '11';
// 
// now we only have what we want in the array 
// 	
mail("fabricio@yeesshh.com", "zp 281", $master_error);
foreach($csvdata as $primekey => $primevalue){
//
// set the output fields 
$fldn1	= '';	
$fldn2	= '';			
$fldn3	= '';	
$fldn4	= '';		
$fldn5	= '';	
$fldn6	= '';	
$fldn7	= '';
$fldn1a	= 0;	
$fldn2a	= 0;			
$fldn3a	= 0;	
$fldn4a	= 0;		
$fldn5a	= 0;	
$fldn6a	= 0;	
$fldn8	= '';	
$fldn9	= 'V';
$fldn10	= '';  
$fldn11	= '';	
//
foreach($primevalue as $subkey => $subvalue){
//
// get the mapping code value 
//
$mapped = isset($fieldmappings[$subkey]) ? $fieldmappings[$subkey] : null ;
//
if($subkey == 'Rawdata'){
   $fldn11 = $subvalue;
}
if($mapped == '1'){ 
$fldn1 = $subvalue;
if ( is_numeric( $fldn1 ) ) {
$fldn1a = $fldn1;
}
else {
$fldn1a = 0;
$fldn9 = 'S';
$fldn10 = 'Non Numeric CSV Value';
}
unset($csvdata[$primekey] [$subkey]);
}
if($mapped == '2'){ 
$fldn2 = $subvalue;
if ( is_numeric( $fldn2 ) ) {
$fldn2a = $fldn2;
}
else {
$fldn2a = 0;
$fldn9 = 'S';
$fldn10 = 'Non Numeric CSV Value';
}
unset($csvdata[$primekey] [$subkey]);
}
if($mapped == '3'){ 
$fldn3 = $subvalue;
if ( is_numeric( $fldn3 ) ) {
$fldn3a = $fldn3;
}
else {
$fldn3a = 0;
$fldn9 = 'S';
$fldn10 = 'Non Numeric CSV Value';
}
unset($csvdata[$primekey] [$subkey]);
}
if($mapped == '4'){ 
$fldn4 = $subvalue;
if ( is_numeric( $fldn4 ) ) {
$fldn4a = $fldn4;
}
else {
$fldn4a = 0;
$fldn9 = 'S';
$fldn10 = 'Non Numeric CSV Value';
}
unset($csvdata[$primekey] [$subkey]);
}
if($mapped == '5'){ 
$fldn5 = $subvalue;	
if ( is_numeric( $fldn5 ) ) {
$fldn5a = $fldn5;
}
else {
$fldn5a = 0;
$fldn9 = 'S';
$fldn10 = 'Non Numeric CSV Value';
}
unset($csvdata[$primekey] [$subkey]);
}
if($mapped == '6'){ 
$fldn6 = $subvalue;
if ( is_numeric( $fldn6 ) ) {
$fldn6a = $fldn6;
}
else {
$fldn6a = 0;
$fldn9 = 'S';
$fldn10 = 'Non Numeric CSV Value';
}
unset($csvdata [$primekey] [$subkey]);
}
if($mapped == '7'){ 
$fldn7 = $subvalue;
unset($csvdata [$primekey] [$subkey]);
}
if($mapped == '8'){ 
$fldn8 = $subvalue;	
unset($csvdata [$primekey] [$subkey]);
}
// end of getting a row of data );
}
$csvoutput[$primekey] [$keyn1] = $fldn1a;
$csvoutput[$primekey] [$keyn2] = $fldn2a;
$csvoutput[$primekey] [$keyn3] = $fldn3a;
$csvoutput[$primekey] [$keyn4] = $fldn4a;
$csvoutput[$primekey] [$keyn5] = $fldn5a;
$csvoutput[$primekey] [$keyn6] = $fldn6a;
$csvoutput[$primekey] [$keyn7] = $fldn7;
$csvoutput[$primekey] [$keyn8] = $fldn8;
$csvoutput[$primekey] [$keyn9] = $fldn9;
$csvoutput[$primekey] [$keyn10] = $fldn10;
$csvoutput[$primekey] [$keyn11] = $fldn11;
//
// go back and process next row of data in the array
}
unlink($filex) or die("Couldn't delete file ");
if($runmode != 'Test'){
include __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Batch_Process_3a.php";
}
$csv_count++;
}
// ******************************************************************
//  End of the special Csv code script 
// ******************************************************************
?>
