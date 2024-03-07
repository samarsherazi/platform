<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Update_Mapping_02.php
// This script is for maintaining  
// [CODE 02] Number of File Mapping Lines Needed  
// Client   Yeesshh
// Author   Leslie Jarrett
// Version  1.0
// Date     12-10-2019
// ******************************************************************
//
//   record Yeesshh_provider_mapping
//
//  #	Name	                                      Type	              Comments	
//  1	provider_master_id	                          smallint(6)	      Master Provider Id	
//  2	provider_mapping_category	                  smallint(6)		  Mapping Category	
//  3	provider_mapping_line	                      smallint(6)		  Mapping Line	
//  4	provider_mapping_name	                      varchar(256)	      Mapping Category Name	
//  5	provider_mapping_code	                      varchar(256)	      Mapping Identity	
//  6	provider_mapping_text	                      varchar(256)	      Mapping Text	
//  7	provider_mapping_status	                      varchar(1)	      Mapping Status A=Active S=Suspended	
//  8	provider_mapping_message	                  varchar(256)	      Mapping Message
//  *********************************************************************************************************************
//  Initialise the connection to the database and check that it is operational
//
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
function my_security_save_input( $variable )
    {
    require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    $variable = mysqli_real_escape_string( $connection, trim( $variable ) );
    return $variable;
    }
//
// Function to check if any mapping records have errors 
//
//  parameters    Pcode   =	 Master Control ID 
//
//  retuns a message in  Pmess
//
//   record Yeesshh_provider_mapping
//
//  #	Name	                                      Type	              Comments	
//  1	provider_master_id	                        smallint(6)			    Master Provider Id	
//  2	provider_mapping_category	                  smallint(6)			    Mapping Category	
//  3	provider_mapping_line	                      smallint(6)			    Mapping Line	
//  4	provider_mapping_name	                      varchar(256)	      Mapping Category Name	
//  5	provider_mapping_code	                      varchar(256)	      Mapping Identity	
//  6	provider_mapping_text	                      varchar(256)	      Mapping Text	
//  7	provider_mapping_status	                    varchar(1)	        Mapping Status A=Active S=Suspended	
//  8	provider_mapping_message	                  varchar(256)	      Mapping Message
//  *********************************************************************************************************************
function master_mapping_error( $pcode)
    {
          require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
        $pmess  = 'N';
        $pstat  = 'S';
        
        $sqlap  = "SELECT * FROM  Yeesshh_provider_mapping ";
        $sqlap  = $sqlap . "WHERE provider_master_id              ='$pcode' ";
        $sqlap  = $sqlap . "AND   provider_mapping_status         ='$pstat'";

//
// execute the search
//
        $resultq    = mysqli_query( $connection, $sqlap );
        if ( $resultq->num_rows > 0 )
        {
            while ( $rowp = $resultq->fetch_assoc() )
                  {
        $pmess = 'Y';
          } 
          }  
   if($pmess == 'Y'){
                $provider_control_message     = "Data Feed Mappings have errors ";
                $provider_control_status      = 'S'; 
                    $sqla                                     = "UPDATE Yeesshh_provider_control
    SET 	                		        	
    provider_control_status                   = '$provider_control_status',	            	
    provider_control_message                  = '$provider_control_message'	
    WHERE 
    provider_control_id                       = '$pcode';";
    $result                                   = $connection->query( $sqla ); 
   }
   if($pmess == 'N'){
        $provider_control_message     = "Data Feed Mappings Completed";
        $provider_control_status      = 'A'; 
          $sqla                                     = "UPDATE Yeesshh_provider_control
  SET 	                		        	
  provider_control_status                   = '$provider_control_status',	            	
  provider_control_message                  = '$provider_control_message'	
  WHERE 
  provider_control_id                       = '$pcode';";
  $result                                   = $connection->query( $sqla ); 
   }

    return $pmess;
    }
//
// Function to check if any mapping records have errors 
//
//  parameters    Pcode   =	 Master Control ID 
//
//  retuns a message in  Pmess
//
//   record Yeesshh_provider_mapping
//
//  #	Name	                                      Type	              Comments	
//  1	provider_master_id	                        smallint(6)			    Master Provider Id	
//  2	provider_mapping_category	                  smallint(6)			    Mapping Category	
//  3	provider_mapping_line	                      smallint(6)			    Mapping Line	
//  4	provider_mapping_name	                      varchar(256)	      Mapping Category Name	
//  5	provider_mapping_code	                      varchar(256)	      Mapping Identity	
//  6	provider_mapping_text	                      varchar(256)	      Mapping Text	
//  7	provider_mapping_status	                    varchar(1)	        Mapping Status A=Active S=Suspended	
//  8	provider_mapping_message	                  varchar(256)	      Mapping Message
//  *********************************************************************************************************************
function master_mapping_error_02( $pcode)
    {
          require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
        $pmess  = 'N';
        $pstat  = 'S';
        $pcat  = 2;        
        $sqlap  = "SELECT * FROM  Yeesshh_provider_mapping ";
        $sqlap  = $sqlap . "WHERE provider_master_id              ='$pcode' ";
        $sqlap  = $sqlap . "AND   provider_mapping_category       ='$pcat' ";
        $sqlap  = $sqlap . "AND   provider_mapping_status         ='$pstat'";

//
// execute the search
//
        $resultq    = mysqli_query( $connection, $sqlap );
        if ( $resultq->num_rows > 0 )
        {
            while ( $rowp = $resultq->fetch_assoc() )
                  {
        $pmess = 'Y';
          } 
          }  
     return $pmess;
    }
//
// Get the selected Provider Id
//
if ( isset( $_GET[ "provider_mapping_line" ] ) ) {
    $provider_mapping_line = $_GET[ "provider_mapping_line" ];
} 

if ( isset( $_REQUEST[ 'provider_mapping_line' ] ) )
        {
        $masterline =  $_REQUEST['provider_mapping_line' ];
        }
if ( isset( $_GET[ "provider_master_id" ] ) ) {
            $provider_master_id = $_GET[ "provider_master_id" ];
        } 
if ( isset( $_POST[ "provider_master_id" ] ) ) {
            $provider_master_id = $_POST[ "provider_master_id" ];
        } 
if ( isset( $_GET[ "provider_mapping_category" ] ) ) {
            $provider_mapping_category = $_GET[ "provider_mapping_category" ];
        } 
if ( isset( $_POST[ "provider_mapping_category" ] ) ) {
            $provider_mapping_category = $_POST[ "provider_mapping_category" ];
        } 
if ( isset( $_GET[ "provider_mapping_line" ] ) ) {
            $provider_mapping_line = $_GET[ "provider_mapping_line" ];
        } 
if ( isset( $_POST[ "provider_mapping_line" ] ) ) {
            $provider_mapping_line = $_POST[ "provider_mapping_line" ];
        } 
if ( isset( $_REQUEST[ 'provider_mapping_line' ] ) )
    {
    $masterline = (int) $_REQUEST[ 'provider_mapping_line' ];
    if ( isset( $_REQUEST[ 'action' ] ) )
        {
        $action = (int) $_REQUEST[ 'action' ];
               if ( isset( $_REQUEST[ 'provider_mapping_code' ] ) )
            {
            $provider_mapping_code = my_security_save_input( $_REQUEST[ 'provider_mapping_code' ] );
            } 
        else
            {
            $provider_mapping_code = '';
            }
        if ( isset( $_REQUEST[ 'provider_mapping_text' ] ) )
            {
            $provider_mapping_text = my_security_save_input( $_REQUEST[ 'provider_mapping_text' ] );
            } 
        else
            {
            $provider_mapping_text = '';
            }
        if ( isset( $_REQUEST[ 'provider_mapping_status' ] ) )
            {
            $provider_mapping_status = my_security_save_input( $_REQUEST[ 'provider_mapping_status' ] );
            }         
        else
            {
            $provider_mapping_status = '';
            }  
            } 
        $errorflag                    = "n";
            if ( $errorflag == 'N' )
                {
                if ( $provider_mapping_code == '') 
                    {
                    $errorflag                    = "Y";
                    $provider_mapping_message     = "Mapping Code cannot be blank ";
                    $provider_mapping_status      = 'S';
                    }
                } 
             if ( $errorflag == 'N' )
                    {
                if ( $provider_mapping_text == '') 
                            {
                    $errorflag                    = "Y";
                    $provider_mapping_message     = "Mapping Text cannot be blank ";
                    $provider_mapping_status      = 'S';
                            }
                        } 
                if ( $provider_mapping_code != '' and $provider_mapping_text != '') 
                                    {
                            $errorflag                    = "N";
                            $provider_mapping_message     = " ";
                            $provider_mapping_status      = 'A';
                                    }
    if ( $action == 1 )
            {  
//   record Yeesshh_provider_mapping - update
//
//  #	Name	                                      Type	              Comments	
//  1	provider_master_id	                          smallint(6)	      Master Provider Id	
//  2	provider_mapping_category	                  smallint(6)		      Mapping Category	
//  3	provider_mapping_line	                      smallint(6)		      Mapping Line	
//  4	provider_mapping_name	                      varchar(256)	      Mapping Category Name	
//  5	provider_mapping_code	                      varchar(256)	      Mapping Identity	
//  6	provider_mapping_text	                      varchar(256)	      Mapping Text	
//  7	provider_mapping_status	                      varchar(1)	      Mapping Status A=Active S=Suspended	
//  8	provider_mapping_message	                  varchar(256)	      Mapping Message
//  *********************************************************************************************************************
    $sqla                                     = "UPDATE Yeesshh_provider_mapping
    SET 	                	
    provider_mapping_code                     = '$provider_mapping_code',	                	
    provider_mapping_text                     = '$provider_mapping_text',	        	
    provider_mapping_status                   = '$provider_mapping_status',  
    provider_mapping_message                  = '$provider_mapping_message'          		
    WHERE 
    provider_master_id                        = '$provider_master_id'
    AND   
    provider_mapping_category                 = '$provider_mapping_category' 
    AND
    provider_mapping_line                     = '$masterline';";
    $result                                   =  $connection->query( $sqla );
    //
    // update control record after this based on mapping table errors
    //
      $xtras = master_mapping_error( $provider_master_id); 
      $xtras = master_mapping_error_02($provider_master_id);
  //
  //  if we have no errors on the mapping codes we can build 
  //  the specia; CSV processing program for the provider
  //
      if($xtras == 'N'){
//
//    get all the details from the Control Record 
//
// get all the records from the file
//
$sqla           = "SELECT * from Yeesshh_provider_control ";
$sqla           = $sqla . "WHERE provider_control_id = '$provider_master_id'";
//
// execute the search
//
if ( mysqli_query( $connection, $sqla ) )
    {
    } //mysqli_query( $connection, $sqla )
else
    {
    echo "Error MYSQL : " . mysqli_error( $connection );
    }
$result = mysqli_query( $connection, $sqla );
//
// If data has been found
//
if ( $result->num_rows > 0 )
    {
    while ( $row = $result->fetch_assoc() )
        {
      $provider_control_id                          = $row[ 'provider_control_id' ];
      $provider_control_name                        = $row[ 'provider_control_name' ];
      $provider_control_master_id                   = $row[ 'provider_control_master_id' ];
      $provider_control_id_name         			      = $row[ 'provider_control_id_name' ];             	
      $provider_control_feed                        = $row[ 'provider_control_feed' ];
      $provider_control_curl                        = $row[ 'provider_control_curl' ];
      $provider_control_data                        = $row[ 'provider_control_data' ];
      $provider_control_file                        = $row[ 'provider_control_file' ];
      $provider_control_header                      = $row[ 'provider_control_header' ];
      $provider_control_frequency                   = $row[ 'provider_control_frequency' ];
      $provider_control_01_CURLOPT_URL              = $row[ 'provider_control_01_CURLOPT_URL' ];	       	
      $provider_control_01_CURLOPT_HTTPHEADER       = $row[ 'provider_control_01_CURLOPT_HTTPHEADER' ];		
      $provider_control_01_CURLOPT_POSTFIELDS       = $row[ 'provider_control_01_CURLOPT_POSTFIELDS' ];	
      $provider_control_01_CURLOPT_POSTFIELDS_Type  = $row[ 'provider_control_01_CURLOPT_POSTFIELDS_Type' ];	
      $provider_control_01_CURLOPT_RESULT_Type      = $row[ 'provider_control_01_CURLOPT_RESULT_Type' ];		
      $provider_control_02_CURLOPT_URL              = $row[ 'provider_control_02_CURLOPT_URL' ];	        	
      $provider_control_02_CURLOPT_HTTPHEADER       = $row[ 'provider_control_02_CURLOPT_HTTPHEADER' ];		
      $provider_control_02_CURLOPT_POSTFIELDS       = $row[ 'provider_control_02_CURLOPT_POSTFIELDS' ];
      $provider_control_02_CURLOPT_POSTFIELDS_Type  = $row[ 'provider_control_02_CURLOPT_POSTFIELDS_Type' ];	
      $provider_control_02_CURLOPT_RESULT_Type      = $row[ 'provider_control_02_CURLOPT_RESULT_Type' ];		
      $provider_control_03_CURLOPT_HTTPHEADER       = $row[ 'provider_control_03_CURLOPT_HTTPHEADER' ];	
      $provider_control_03_CURLOPT_RESULT_Type      = $row[ 'provider_control_03_CURLOPT_RESULT_Type' ];
      $provider_control_status                      = $row[ 'provider_control_status' ];
      $provider_control_message                     = $row[ 'provider_control_message' ];
        } 
    } 
        //
        // create the name for the script 
        //
        $php_file       = 'Yeesshh_Special_Csv_Processing_';
        $php_file       = $php_file . $provider_control_id;
        $php_file       = $php_file . '.';
        $php_file       = $php_file . "php";
        //
        // open feed download file
        //
        $php_write      = fopen( $php_file, 'w+' );
$txt            = "<?php" . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// ******************************************************************" . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// PHP script " . $php_file . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// This script is used to edit csv values that are" . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// unique just for this provider" . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// Every Provider will have this script even if you do not need " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// to edit any of the csv field variables " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// Client Yeesshh" . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// Author Yeesshh ETL Processing" . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// Version 1.0" . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// Date " . date( 'Y-m-d' ) . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// ******************************************************************" . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// Details for this script are " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// Remote Feed Id " . $provider_control_id . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// Provider Name  " . $provider_control_name  . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// Number of Fields in Csv File " . $provider_control_file . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// Number of Header Lines in Csv File " . $provider_control_header . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// The CSV fields are in the array  "."$"."csvdata for all the lines " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "// we build a string of the values called " . "$" . "csvraw to add in at the end of the" . PHP_EOL; 
fwrite( $php_write, $txt ); ;
$txt = "// array." . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "require __DIR__ . DIRECTORY_SEPARATOR . ";
$txt = $txt . '"'; 
$txt = $txt . "Yeesshh_config.php"; 
$txt = $txt . '"'; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$" . "unwanted_array = array(  " . PHP_EOL; 
fwrite( $php_write, $txt );  
$txt = "'Š'=>'S', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'š'=>'s', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ž'=>'Z', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ž'=>'z', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'À'=>'A', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Á'=>'A', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Â'=>'A', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ã'=>'A', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ä'=>'A', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Å'=>'A', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Æ'=>'A', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ç'=>'C', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'È'=>'E', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'É'=>'E'," . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ê'=>'E', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ë'=>'E', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ì'=>'I', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Í'=>'I', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Î'=>'I', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ï'=>'I', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ñ'=>'N', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ò'=>'O', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ó'=>'O', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ô'=>'O', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Õ'=>'O', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ö'=>'O', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ø'=>'O', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ù'=>'U', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ú'=>'U', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Û'=>'U', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ü'=>'U', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Ý'=>'Y', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'Þ'=>'B', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ß'=>'Ss', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'à'=>'a', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'á'=>'a', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'â'=>'a', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ã'=>'a', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ä'=>'a', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'å'=>'a', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'æ'=>'a', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ç'=>'c', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'è'=>'e', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'é'=>'e', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ê'=>'e', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ë'=>'e', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ì'=>'i', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'í'=>'i', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'î'=>'i', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ï'=>'i', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ð'=>'o', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ñ'=>'n', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ò'=>'o', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ó'=>'o', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ô'=>'o', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'õ'=>'o', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ö'=>'o', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ø'=>'o', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ù'=>'u', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ú'=>'u', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'û'=>'u', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ý'=>'y', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'þ'=>'b', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'ÿ'=>'y', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'!'=>'', " . PHP_EOL; 
fwrite( $php_write, $txt );
$txt = "'".'"'."'"."=>''," . PHP_EOL; 
fwrite( $php_write, $txt );
$txt ='"'."'".'"'."=>'');" . PHP_EOL; 
fwrite( $php_write, $txt ); 
$txt = "// function to get rid of unwanted characters from a csv field  " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//  parameter "."$". "pfld the string to check " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//	paramater "."$". "pary the array to check" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//  " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//  return value "."$". "pclean is the text that has been checked " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//  if not a substitution then the original value " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if (!function_exists('clean_txt'))" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "{" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "function clean_txt("."$". "pfld,"."$". "unwanted)" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "{" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "pclean = strtr( "."$". "pfld, "."$". "unwanted);" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "return "."$". "pclean;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if (!function_exists('check_output'))" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "{" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "function check_output ("."$". "outkey,"."$". "fieldcode) {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "result = 0;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$". "result = isset("."$". "fieldcode". "[" . "$". "outkey". "]" . ") ? "."$". "fieldmappings". "[" ."$". "outkey". "]" . " : null;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "return "."$". "result;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if (!function_exists('csv_to_array'))" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "{" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "function csv_to_array("."$". "filename='', "."$". "delimiter=',')" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "{" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if(!file_exists("."$". "filename) || !is_readable("."$". "filename))" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "return FALSE;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "header = NULL;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "data = array();" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if (("."$". "handle = fopen("."$". "filename, 'r')) !== FALSE)" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "{" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "while (("."$". "row = fgetcsv("."$". "handle, 0, "."$". "delimiter)) !== FALSE)" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "{" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if(!"."$". "header)" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "{" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "header = "."$". "row;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "else" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "{" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if(count("."$". "header)!=count("."$". "row)){ continue; }" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "data". "[" . "]" . " = array_combine("."$". "header, "."$". "row);" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "fclose("."$". "handle);" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "return "."$". "data;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//  build an array of the field mappings to check the data with" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//  get the mapping ". "[" . "02". "]" . " record for the provider into an array  " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// so we only read this once for the whole csv file" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fieldmappings = array();" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "sqlg     = "; 
$txt = $txt . '"'; 
$txt = $txt . "SELECT * from Yeesshh_provider_mapping "; 
$txt = $txt . '"'; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "sqlg     = ";
$txt = $txt . "$";
$txt = $txt . "sqlg . ";  
$txt = $txt . '"'; 
$txt = $txt . "WHERE provider_master_id         = '$provider_control_id' "; 
$txt = $txt . '"'; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$sqlg     = $sqlg . "AND   provider_mapping_category  = '02' ";
$txt = "$";
$txt = $txt . "sqlg     = ";
$txt = $txt . "$";
$txt = $txt . "sqlg . ";  
$txt = $txt . '"'; 
$txt = $txt . "AND   provider_mapping_category  = '02' "; 
$txt = $txt . '"'; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "resultg  = mysqli_query( ";  
$txt = $txt . "$"; 
$txt = $txt . "connection, "; 
$txt = $txt . "$";
$txt = $txt . "sqlg )";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// If data has been found" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if ( ";
$txt = $txt . "$"; 
$txt = $txt . "resultg->num_rows > 0 ) {"; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "while ( ";
$txt = $txt . "$"; 
$txt = $txt . "rowg = "; 
$txt = $txt . "$"; 
$txt = $txt . "resultg->fetch_assoc() ) {"; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "provider_mapping_code     = "; 
$txt = $txt . "$"; 
$txt = $txt . "rowg"; 
$txt = $txt . "["; 
$txt = $txt . "'provider_mapping_code' ";
$txt = $txt . "]";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "provider_mapping_text     = "; 
$txt = $txt . "$"; 
$txt = $txt . "rowg"; 
$txt = $txt . "["; 
$txt = $txt . "'provider_mapping_text' ";
$txt = $txt . "]";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "fieldmappings "; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "provider_mapping_code"; 
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "provider_mapping_text;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "} " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "} " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// loop to split up and process the csv in 5000 record chunks to enable large files " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// processed " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// set temprary name for the work file " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "chunk_file = ''"; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "chunk_file = "; 
$txt = $txt . "$"; 
$txt = $txt . "process_folder . DIRECTORY_SEPARATOR"; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "chunk_file = "; 
$txt = $txt . "$"; 
$txt = $txt . "chunk_file . 'CsvChunk_'"; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "chunk_file = "; 
$txt = $txt . "$"; 
$txt = $txt . "chunk_file . "; 
$txt = $txt . "$"; 
$txt = $txt . "process_id";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if ((";
$txt = $txt . "$"; 
$txt = $txt . "handle = fopen("; 
$txt = $txt . "$"; 
$txt = $txt . "batch_file, "; 
$txt = $txt . '"';
$txt = $txt . "r";
$txt = $txt . '"';
$txt = $txt . ")) !== false) {";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "columns = fgetcsv("; 
$txt = $txt . "$"; 
$txt = $txt . "handle, 1000, "; 
$txt = $txt . '"'; 
$txt = $txt . ",";
$txt = $txt . '"';
$txt = $txt . ")";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "fclose(";
$txt = $txt . "$"; 
$txt = $txt . "handle)"; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csv = new SplFileObject("; 
$txt = $txt . "$"; 
$txt = $txt . "batch_file)";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csv->setFlags(SplFileObject::READ_CSV)"; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "start = 0";  
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "batch = 5000";  
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "counter = 1"; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "while (!";
$txt = $txt . "$"; 
$txt = $txt . "csv->eof())"; 
$txt = $txt . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "{" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "data = array()"; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "foreach(new LimitIterator("."$". "csv, "."$". "start, "."$". "batch) as "."$". "num =>"."$". "line)" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "{" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "data"; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "num";
$txt = $txt . "]"; 
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "line;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$fp = fopen($chunk_file."_".$counter.'.csv', 'w');
$txt = "$";
$txt = $txt . "fp = fopen("; 
$txt = $txt . "$"; 
$txt = $txt . "chunk_file."; 
$txt = $txt . '"';
$txt = $txt . "_"; 
$txt = $txt . '"';
$txt = $txt . ".";
$txt = $txt . '$';
$txt = $txt . "counter.'.csv', 'w')"; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if("."$". "counter >= 2){" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "fputcsv("."$". "fp, "."$". "columns);" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "foreach ("."$". "data as "."$". "fields) {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "fputcsv("."$". "fp, "."$". "fields);" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "fclose("."$". "fp);" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "start += "."$". "batch;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "counter++;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//        " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "csv_count = 1;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// set batch line number " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "batch_line_counter = 1;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// loop to extract csv fields" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "while ( "."$". "csv_count < "."$". "counter ) {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "filex = "; 
$txt = $txt . "$"; 
$txt = $txt . "chunk_file.";  
$txt = $txt . '"';
$txt = $txt . "_";
$txt = $txt . '"';
$txt = $txt . ".";
$txt = $txt . "$";
$txt = $txt . "csv_count.'.csv'";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "csvdata = csv_to_array("."$". "filex);" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "foreach("."$". "csvdata as "."$". "primekey => "."$". "primevalue){" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "foreach( "."$". "primevalue as "."$". "subkey => "."$". "subvalue){ " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// special coding for provider goes here " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// you first test the Value of "."$". "subkey to see if this is what you want to " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// modify" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// The data you want to modify is in the field "."$". "subvalue " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// after modigy put it back using the "."$". "key and "."$". "subkey pointers " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// modify target to get just the subid " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//   if("."$". "subkey == 'Target'){" . PHP_EOL;
fwrite( $php_write, $txt );
$txt =  "//   ";
$txt = $txt . "$"; 
$txt = $txt . "founddiv = strpos("; 
$txt = $txt . "$"; 
$txt = $txt . "subvalue, "; 
$txt = $txt . '"';
$txt = $txt . ";";
$txt = $txt . '"';
$txt = $txt . ")";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//   if("."$". "founddiv >= 1){" . PHP_EOL;
fwrite( $php_write, $txt );
$txt =  "//   ";
$txt = $txt . "$"; 
$txt = $txt . "subvalue = substr("; 
$txt = $txt . "$"; 
$txt = $txt . "subvalue,0,"; 
$txt = $txt . "$"; 
$txt = $txt . "founddiv)";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt =  "//   ";
$txt = $txt . "$"; 
$txt = $txt . "csvdata "; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "subvalue;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//   }" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//   }" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// modify country  to get just the 2 character country code " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//   if("."$". "subkey == 'Country'){" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//   "."$". "subvalue     = clean_txt("."$". "subvalue ,"."$". "unwanted_array);" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//   "."$". "subvalue = substr("."$". "subvalue,0,2);" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = $txt = "//   ";
$txt = $txt . "$"; 
$txt = $txt . "csvdata "; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "subvalue;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//  }" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// end of getting a row of data " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "   }" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// go back and process next row of data in the array" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "csvoutput = array();" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// read the current array a line by line " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "foreach("."$". "csvdata as "."$". "primekey => "."$". "primevalue){" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "csvraw = '';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "foreach("."$". "primevalue as "."$". "subkey => "."$". "subvalue){" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "csvraw = "."$". "csvraw."."$". "subvalue.' ';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// get the mapping code value " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "mapped = isset("; 
$txt = $txt . "$"; 
$txt = $txt . "fieldmappings"; 
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . ") ? ";
$txt = $txt . "$";
$txt = $txt . "fieldmappings";
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . " : null ";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if("."$". "mapped == '0'){ " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "unset("; 
$txt = $txt . "$"; 
$txt = $txt . "csvdata"; 
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "primekey";
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . ")";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );

$txt = "// end of getting a row of data " . PHP_EOL;
fwrite( $php_write, $txt );

$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );

$txt = ""."$". "csvRaw = clean_txt("."$". "csvRaw,"."$". "unwanted_array);" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csvdata "; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "'Rawdata'";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "csvraw;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// go back and process next row of data in the array" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// set new keys for the output array" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "keyn1	= '1';	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "keyn2	= '2';			" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "keyn3	= '3';	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "keyn4	= '4';		" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "keyn5	= '5';	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "keyn6	= '6';	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "keyn7	= '7';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "keyn8	= '8';	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "keyn9	= '9';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "keyn10	= '10'; " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "keyn11	= '11';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// now we only have what we want in the array " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// 	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "foreach("."$". "csvdata as "."$". "primekey => "."$". "primevalue){" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// set the output fields " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn1	= '';	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn2	= '';			" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn3	= '';	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn4	= '';		" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn5	= '';	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn6	= '';	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn7	= '';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn1a	= 0;	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn2a	= 0;			" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn3a	= 0;	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn4a	= 0;		" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn5a	= 0;	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn6a	= 0;	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn8	= '';	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn9	= 'V';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn10	= '';  " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn11	= '';	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "foreach("."$". "primevalue as "."$". "subkey => "."$". "subvalue){" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// get the mapping code value " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "mapped = isset("; 
$txt = $txt . "$"; 
$txt = $txt . "fieldmappings"; 
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . ") ? ";
$txt = $txt . "$";
$txt = $txt . "fieldmappings";
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . " : null ";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if("."$". "subkey == 'Rawdata'){" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "   "."$". "fldn11 = "."$". "subvalue;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if("."$". "mapped == '1'){ " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn1 = "."$". "subvalue;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if ( is_numeric( "."$". "fldn1 ) ) {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn1a = "."$". "fldn1;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "else {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn1a = 0;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn9 = 'S';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn10 = 'Non Numeric CSV Value';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "unset("; 
$txt = $txt . "$"; 
$txt = $txt . "csvdata"; 
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "primekey";
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . ")";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if("."$". "mapped == '2'){ " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn2 = "."$". "subvalue;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if ( is_numeric( "."$". "fldn2 ) ) {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn2a = "."$". "fldn2;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "else {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn2a = 0;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn9 = 'S';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn10 = 'Non Numeric CSV Value';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "unset("; 
$txt = $txt . "$"; 
$txt = $txt . "csvdata"; 
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "primekey";
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . ")";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if("."$". "mapped == '3'){ " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn3 = "."$". "subvalue;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if ( is_numeric( "."$". "fldn3 ) ) {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn3a = "."$". "fldn3;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "else {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn3a = 0;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn9 = 'S';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn10 = 'Non Numeric CSV Value';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "unset("; 
$txt = $txt . "$"; 
$txt = $txt . "csvdata"; 
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "primekey";
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . ")";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if("."$". "mapped == '4'){ " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn4 = "."$". "subvalue;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if ( is_numeric( "."$". "fldn4 ) ) {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn4a = "."$". "fldn4;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "else {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn4a = 0;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn9 = 'S';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn10 = 'Non Numeric CSV Value';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "unset("; 
$txt = $txt . "$"; 
$txt = $txt . "csvdata"; 
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "primekey";
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . ")";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if("."$". "mapped == '5'){ " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn5 = "."$". "subvalue;	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if ( is_numeric( "."$". "fldn5 ) ) {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn5a = "."$". "fldn5;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "else {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn5a = 0;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn9 = 'S';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn10 = 'Non Numeric CSV Value';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "unset("; 
$txt = $txt . "$"; 
$txt = $txt . "csvdata"; 
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "primekey";
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . ")";
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if("."$". "mapped == '6'){ " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn6 = "."$". "subvalue;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if ( is_numeric( "."$". "fldn6 ) ) {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn6a = "."$". "fldn6;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "else {" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn6a = 0;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn9 = 'S';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn10 = 'Non Numeric CSV Value';" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "unset(";
$txt = $txt . "$"; 
$txt = $txt . "csvdata "; 
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "primekey";
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . ");". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if("."$". "mapped == '7'){ " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn7 = "."$". "subvalue;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "unset(";
$txt = $txt . "$";  
$txt = $txt . "csvdata "; 
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "primekey";
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . ");". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if("."$". "mapped == '8'){ " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "fldn8 = "."$". "subvalue;	" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "unset(";
$txt = $txt . "$";  
$txt = $txt . "csvdata "; 
$txt = $txt . "["; 
$txt = $txt . "$";
$txt = $txt . "primekey";
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "subkey";
$txt = $txt . "]";
$txt = $txt . ");". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// end of getting a row of data );" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csvoutput"; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "keyn1";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "fldn1a;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csvoutput"; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "keyn2";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "fldn2a;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csvoutput"; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "keyn3";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "fldn3a;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csvoutput"; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "keyn4";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "fldn4a;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csvoutput"; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "keyn5";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "fldn5a;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csvoutput"; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "keyn6";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "fldn6a;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csvoutput"; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "keyn7";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "fldn7;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csvoutput"; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "keyn8";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "fldn8;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csvoutput"; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "keyn9";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "fldn9;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csvoutput"; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "keyn10";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "fldn10;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "$";
$txt = $txt . "csvoutput"; 
$txt = $txt . "["; 
$txt = $txt . "$"; 
$txt = $txt . "primekey"; 
$txt = $txt . "]";
$txt = $txt . " ";
$txt = $txt . "[";
$txt = $txt . "$";
$txt = $txt . "keyn11";
$txt = $txt . "]";
$txt = $txt . " = ";
$txt = $txt . "$";
$txt = $txt . "fldn11;". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// go back and process next row of data in the array" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "unlink(";
$txt = $txt . "$"; 
$txt = $txt . "filex) or die("; 
$txt = $txt . '"';
$txt = $txt . "Couldn't delete file ";
$txt = $txt . '"';
$txt = $txt . ");". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "if("."$". "runmode != 'Test'){" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "include __DIR__ . DIRECTORY_SEPARATOR . ";
$txt = $txt . '"Yeesshh_Batch_Process_3a.php"'; 
$txt = $txt . ";". PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = ""."$". "csv_count++;" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "}" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// ******************************************************************" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "//  End of the special Csv code script " . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "// ******************************************************************" . PHP_EOL;
fwrite( $php_write, $txt );
$txt = "?".">". PHP_EOL;
fwrite( $php_write, $txt );
fclose( $php_write );
            }
     //

    $masterline = -1;
        } 
    } 
    else
    {
    $masterline = -1;
    }
?>
<!doctype html>
<title>Yeesshh Maintain Provider Mapping Code 02 Record</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
}
.background-image {
    clear: both;
    padding: 0px;
    margin: 0px;
    background-image: url('yeessshh_bg.jpg');
    background-color: #cccccc;
    height: 200px;
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    position: relative;
}
.background-logo {    
background-image: url('logo.png'); 
background-repeat: no-repeat;
background-size: cover;
padding: 0px;
margin: 0px;
width: 200px;
height: 50px;
}
.background-text {
    text-align: center;
    position: absolute;
    top: 40%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: black;
}
.scroll-table{
    height: 140px; 
    overflow:auto;
}
#yeesshh-table-outer {
    font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
    border-collapse: collapse;
    width: 100%;
}

#yeesshh-table-outer td, #yeesshh-table-outer th {
    border: 1px solid #ddd;
    padding: 8px;
}

#yeesshh-table-outer tr:nth-child(even){background-color: #f2f2f2;}

#yeesshh-table-outer tr:hover {background-color: #ddd;}

#yeesshh-table-outer th {
    padding-top: 12px;
    padding-bottom: 12px;
    text-align: left;
    background-color: #4CAF50;
    color: white;
}
#yeesshh-table-header {
    font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
    border-collapse: collapse;
    width: 100%;
}

#yeesshh-table-header td, #yeesshh-table-header th {
    border: 1px solid #ddd;
    padding: 8px;
}

#yeesshh-table-header tr:nth-child(even){background-color: #f2f2f2;}

#yeesshh-table-header tr:hover {background-color: #ddd;}

#yeesshh-table-header th {
    padding-top: 12px;
    padding-bottom: 12px;
    text-align: left;
    background-color: #4CAF50;
    color: white;
}
#yeesshh-table-row {
    font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
    border-collapse: collapse;
    width: 100%;
}

#yeesshh-table-row td, #yeesshh-table-row th {
    border: 1px solid #ddd;
    padding: 8px;
}

#yeesshh-table-row tr:nth-child(even){background-color: #f2f2f2;}

#yeesshh-table-row tr:hover {background-color: #ddd;}

#yeesshh-table-row th {
    padding-top: 12px;
    padding-bottom: 12px;
    text-align: left;
    background-color: #4CAF50;
    color: white;
}
input[type=text], select {
    width: 100%;
    padding: 12px 20px;
    margin: 8px 0;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

input[type=submit] {
    width: 100%;
    background-color: #4CAF50;
    color: white;
    padding: 14px 20px;
    margin: 8px 0;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

input[type=submit]:hover {
    background-color: #45a049;
}
.div-form {
    border-radius: 5px;
    background-color: #f2f2f2;
    padding: 20px;
}
</style>
</head>
 <body>
<div class="background-image">
   <div class="background-logo"> 
    </div>
    <div class="background-text">
        <h1 style="font-size:30px">Maintain ETL [CODE 02] File Mapping Details </h1>
        <h3>VERSION 1.0</h3>
    </div>
</div>
<table id="yeesshh-table-outer">
  <tr>
     <td> 
        <table id="yeesshh-table-header">
          <tr>
            <th style="width:5%">Line</th>
            <th style="width:35%">Code</th>
            <th style="width:35%">Text</th>		
            <th style="width:5%">Status</th> 
            <th style="width:20%">Status Message</th> 
          </tr>
        </table>
     </td>
  </tr>
    <tr>
     <td>
         <div class="scroll-table">
         <table id="yeesshh-table-row">
<?php
//   record Yeesshh_provider_mapping
//
//  #	Name	                                      Type	              Comments	
//  1	provider_master_id	                          smallint(6)	      Master Provider Id	
//  2	provider_mapping_category	                  smallint(6)		  Mapping Category	
//  3	provider_mapping_line	                      smallint(6)		  Mapping Line	
//  4	provider_mapping_name	                      varchar(256)	      Mapping Category Name	
//  5	provider_mapping_code	                      varchar(256)	      Mapping Identity	
//  6	provider_mapping_text	                      varchar(256)	      Mapping Text	
//  7	provider_mapping_status	                      varchar(1)	      Mapping Status A=Active S=Suspended	
//  8	provider_mapping_message	                  varchar(256)	      Mapping Message
//  *********************************************************************************************************************
$edit_provider_mapping_code                     = '';
$edit_provider_mapping_text                     = '';
//
// get all the records from the file
//
$sqla           = "SELECT * from Yeesshh_provider_mapping ";
$sqla           = $sqla . "WHERE provider_master_id         = '$provider_master_id' ";
$sqla           = $sqla . "AND   provider_mapping_category  = '$provider_mapping_category' ";
$sqla           = $sqla . "ORDER BY provider_mapping_status DESC, provider_mapping_line";
//
// execute the search
//
if ( mysqli_query( $connection, $sqla ) )
    {
    } //mysqli_query( $connection, $sqla )
else
    {
    echo "Error MYSQL : " . mysqli_error( $connection );
    }
$result = mysqli_query( $connection, $sqla );
//
// If data has been found
//
if ( $result->num_rows > 0 )
    {
    while ( $row = $result->fetch_assoc() )
        {
        $provider_master_id                         = $row[ 'provider_master_id' ];
        $provider_mapping_category                  = $row[ 'provider_mapping_category' ];
        $provider_mapping_line                      = $row[ 'provider_mapping_line' ];
        $provider_mapping_name                      = $row[ 'provider_mapping_name' ];
        $provider_mapping_code                      = $row[ 'provider_mapping_code' ];
        $provider_mapping_text                      = $row[ 'provider_mapping_text' ];
        $provider_mapping_status                    = $row[ 'provider_mapping_status' ];
        $provider_mapping_message                   = $row[ 'provider_mapping_message' ];
        if ( $provider_mapping_line == $masterline )
            {
            $edit_provider_mapping_code                      = $row[ 'provider_mapping_code' ];
            $edit_provider_mapping_text                      = $row[ 'provider_mapping_text' ];	
            $edit_provider_mapping_status                    = $row[ 'provider_mapping_status' ];
            } //$provider_control_id == $mapping         
        echo "<tr>";
        echo '<td width="5%">'."<a href='Yeesshh_Update_Mapping_02.php?provider_master_id=$provider_master_id &provider_mapping_category=$provider_mapping_category&provider_mapping_line=$provider_mapping_line'>$provider_mapping_line</a></td>";
        echo '<td width="35%">'."$provider_mapping_code</td>";
        echo '<td width="35%">'."$provider_mapping_text</td>";
        echo '<td width="5%">'."$provider_mapping_status</td>";
        echo '<td width="20%">'."$provider_mapping_message</td>";
        echo "</tr>";
        } 
    } 
?>
                </table>  
             </div>
        </td>
    </tr>
</table>  
 <div        class           ="div-form"> 
    <form   action          ="./Yeesshh_Update_Mapping_02.php" 
            method          ="post" 
    >
    <label  for             ="provider_mapping_line">Provider Mapping Line:</label>
    <input  type            ="number" 
            id              ="provider_mapping_line" 
            name            ="provider_mapping_line" 
            placeholder     ="Mapping line.. "
            value           ="<?php echo $masterline; ?>" 
            maxlength       ="8"
            class           ="readonly" 
    >
    <input  type            ="hidden" 
            id              ="provider_mapping_category" 
            name            ="provider_mapping_category" 
            value           ="<?php
                            echo $provider_mapping_category;
                            ?>" 
     >
    <input  type            ="hidden" 
            id              ="provider_master_id" 
            name            ="provider_master_id" 
            value           ="<?php
                            echo $provider_master_id;
                            ?>" 
     >
    <br> </br>
    <label  for             ="provider_mapping_code">Provider Mapping Code:</label>
    <input  type            ="text" 
            id              ="provider_mapping_code" 
            name            ="provider_mapping_code" 
            placeholder     ="Mapping code .." 
            size            ="256" 
            class           ="required" 
            maxlength       ="256"                   
            value           ="<?php echo $edit_provider_mapping_code;?>"
    >
    <br> </br>
    <label  for             ="provider_mapping_text">Provider Mapping Text:</label>
    <select id              ="provider_mapping_text" 
            name            ="provider_mapping_text"
    >
                            <?php
                            if ( $edit_provider_mapping_text == "0" ) {
                                echo '<option value="0" selected>Not Mapped</option>';
                            }
                            else {
                                echo '<option value="0">Not Mapped</option>';
                            }
                            if ( $edit_provider_mapping_text == "1" ) {
                                echo '<option value="1" selected>Gross Revenue</option>';
                            }
                            else {
                                echo '<option value="1">Gross Revenue</option>';
                            }
                            if ( $edit_provider_mapping_text == "2" ) {
                                echo '<option value="2" selected>Gross Impressions</option>';
                            }
                            else {
                                echo '<option value="2">Gross Impressions</option>';
                            }
                            if ( $edit_provider_mapping_text == "3" ) {
                                echo '<option value="3" selected>Net Revenue</option>';
                            }
                            else {
                                echo '<option value="3">Net Revenue</option>';
                            }
                            if ( $edit_provider_mapping_text == "4" ) {
                                echo '<option value="4" selected>Net Impressions</option>';
                            }
                            else {
                                echo '<option value="4">Net Impressions</option>';
                            }
                            if ( $edit_provider_mapping_text == "5" ) {
                                echo '<option value="5" selected>Invalid Revenue</option>';
                            }
                            else {
                                echo '<option value="5">Invalid Revenue</option>';
                            }
                            if ( $edit_provider_mapping_text == "6" ) {
                                echo '<option value="6" selected>Invalid Impressions</option>';
                            }
                            else {
                                echo '<option value="6">Invalid Impressions</option>';
                            }
                            if ( $edit_provider_mapping_text == "7" ) {
                                echo '<option value="7" selected>SubId</option>';
                            }
                            else {
                                echo '<option value="7">SubId</option>';
                            }
                            if ( $edit_provider_mapping_text == "8" ) {
                                echo '<option value="8" selected>Country</option>';
                            }
                            else {
                                echo '<option value="8">Country</option>';
                            }
                            ?> 
    </select>

    <br> </br>
    <label  for             ="provider_mapping_status">Mapping Status:</label>
    <select id              ="provider_mapping_status" 
            name            ="provider_mapping_status"
    >
                            <?php
                            if ( $edit_provider_mapping_status == "A" ) {
                                echo '<option value="A" selected>Active</option>';
                            }
                            else {
                                echo '<option value="A">Active</option>';
                            }
                            if ( $edit_provider_mapping_status == "S" ) {
                                echo '<option value="S" selected>Suspended</option>';
                            }
                            else {
                            echo '<option value="S">Suspended</option>';
                            }
                            ?> 
    </select>
    <input   type           ="hidden" 
             id             ="action" 
             name           ="action" 
             value          ="<?php
                            if ( $masterline > 0 )
                                echo "1";
                            else
                            echo "0";
                            ?>" 
    >
    <input  type            ="submit" 
            value           ="Submit"
    >
    </form>
    <form   action          ="<?php
                            echo $menu;
                            ?>" 
            method          ="post" 
     > 
     <input type            ="submit" 
            value           ="Return to Menu " 
     > 
     </form>
 </div>
 </body>
</html>