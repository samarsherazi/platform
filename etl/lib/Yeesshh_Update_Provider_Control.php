<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Update_Provider_Control.php
// This script is used to maintain the provder control table
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 11-10-2019
// ******************************************************************
//
$self = $_SERVER[ 'PHP_SELF' ];
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
function my_security_save_input( $variable )
    {
    require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    $variable = mysqli_real_escape_string( $connection, trim( $variable ) );
    return $variable;
    }
//
// Function to check provider master id is valid and active
//
function master_active( $mastercode )
    {
    require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    $mfound = 'N';
//
//   record Yeesshh_provider_master
//
//  #	  Name	                                Type	          Comments	
//  1	  master_provider_id                  	smallint(6)			Provider Id	
//  2	  master_provider_name	                varchar(512)	  Provider Name	
//  3	  master_batches	                      bigint(20)			Total Number of Batches	
//  4	  master_total_line	                    bigint(20)			Total Batch Lines	
//  5	  master_total_gross_impressions	      bigint(20)			Total Gross Impressions	
//  6	  master_total_gross_revenue	          float(19,6)			Total Gross Revenue	
//  7	  master_total_net_impressions	        bigint(20)			Total Net Impressions	
//  8	  master_total_net_revenue	            float(19,6)			Total Net Revenue	
//  9	  master_total_invalid_impressions	    bigint(20)			Total Invalid impressions	
//  10	master_total_invalid_revenue	        float(19,6)			Total Invalid Revenue	
//  11	master_lower_line	                    bigint(20)			Lower Batch Lines	
//  12	master_lower_gross_impressions	      bigint(20)			Lower Gross Impressions	
//  13	master_lower_gross_revenue	          float(19,6)			Lower Gross Revenue	
//  14	master_lower_net_impressions	        bigint(20)			Lower Net Impressions	
//  15	master_lower_net_revenue	            float(19,6)			Lower Net Revenue	
//  16	master_lower_invalid_impressions	    bigint(20)			Lower Invalid impressions	
//  17	master_lower_invalid_revenue	        float(19,6)			Lower Invalid Revenue	
//  18	master_upper_line	                    bigint(20)			Upper Batch Lines	
//  19	master_upper_gross_impressions	      bigint(20)			Upper Gross Impressions	
//  20	master_upper_gross_revenue	          float(19,6)			Upper Gross Revenue	
//  21	master_upper_net_impressions	        bigint(20)			Upper Net Impressions	
//  22	master_upper_net_revenue	            float(19,6)			Upper Net Revenue	
//  23	master_upper_invalid_impressions	    bigint(20)			Upper Invalid impressions	
//  24	master_upper_invalid_revenue	        float(19,6)		  Upper Invalid Revenue	
//  25	master_status	                        varchar(1)	    Status A=Active S=Suspended	
//  26	master_message	                      varchar(256)	  Tolerance Message	
//  ********************************************************************************************************************* 
    $sqlam  = "SELECT * from Yeesshh_provider_master ";
    $sqlam  = $sqlam . "WHERE master_provider_id ='$mastercode' ";
    $sqlam  = $sqlam . "ORDER BY master_provider_id desc";
    //
    // execute the search
    //
    $resultm    = mysqli_query( $connection, $sqlam );
    $mastercode = '';
    //
    // If data has been found
    //
    if ( $resultm->num_rows > 0 )
        {
        while ( $rowm = $resultm->fetch_assoc() )
            {
            $master_status = $rowm[ 'master_status' ];
            $mfound           = 'Y';
            } 
        }    
    //
    // record not found
    //
    if ( $mfound == 'N' )
        {
        $mastercode = 'Master Provider Not Found';
        } 
    //
    // record found but is suspended
    //
    if ( $mfound == 'Y' and $master_status == 'S' )
        {
        $mastercode = 'Master Provider Suspended';
        } 
    return $mastercode;
    }
//
// Function to get Master Provider Name
//
function master_name( $mastername )
    {
    require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    $mfound = 'N';
//
//   record Yeesshh_provider_master
//
//  #	  Name	                                Type	          Comments	
//  1	  master_provider_id                  	smallint(6)			Provider Id	
//  2	  master_provider_name	                varchar(512)	  Provider Name	
//  3	  master_batches	                      bigint(20)			Total Number of Batches	
//  4	  master_total_line	                    bigint(20)			Total Batch Lines	
//  5	  master_total_gross_impressions	      bigint(20)			Total Gross Impressions	
//  6	  master_total_gross_revenue	          float(19,6)			Total Gross Revenue	
//  7	  master_total_net_impressions	        bigint(20)			Total Net Impressions	
//  8	  master_total_net_revenue	            float(19,6)			Total Net Revenue	
//  9	  master_total_invalid_impressions	    bigint(20)			Total Invalid impressions	
//  10	master_total_invalid_revenue	        float(19,6)			Total Invalid Revenue	
//  11	master_lower_line	                    bigint(20)			Lower Batch Lines	
//  12	master_lower_gross_impressions	      bigint(20)			Lower Gross Impressions	
//  13	master_lower_gross_revenue	          float(19,6)			Lower Gross Revenue	
//  14	master_lower_net_impressions	        bigint(20)			Lower Net Impressions	
//  15	master_lower_net_revenue	            float(19,6)			Lower Net Revenue	
//  16	master_lower_invalid_impressions	    bigint(20)			Lower Invalid impressions	
//  17	master_lower_invalid_revenue	        float(19,6)			Lower Invalid Revenue	
//  18	master_upper_line	                    bigint(20)			Upper Batch Lines	
//  19	master_upper_gross_impressions	      bigint(20)			Upper Gross Impressions	
//  20	master_upper_gross_revenue	          float(19,6)			Upper Gross Revenue	
//  21	master_upper_net_impressions	        bigint(20)			Upper Net Impressions	
//  22	master_upper_net_revenue	            float(19,6)			Upper Net Revenue	
//  23	master_upper_invalid_impressions	    bigint(20)			Upper Invalid impressions	
//  24	master_upper_invalid_revenue	        float(19,6)		  Upper Invalid Revenue	
//  25	master_status	                        varchar(1)	    Status A=Active S=Suspended	
//  26	master_message	                      varchar(256)	  Tolerance Message	
//  ********************************************************************************************************************* 
    $sqlam  = "SELECT * from Yeesshh_provider_master ";
    $sqlam  = $sqlam . "WHERE master_provider_id ='$mastername' ";
    $sqlam  = $sqlam . "ORDER BY master_provider_id desc";
    //
    // execute the search
    //
    $resultm    = mysqli_query( $connection, $sqlam );
    $mastername = '';
    //
    // If data has been found
    //
    if ( $resultm->num_rows > 0 )
        {
        while ( $rowm = $resultm->fetch_assoc() )
            {
            $mastername = $rowm[ 'master_provider_name' ];
            } 
            } 
    return $mastername;
    }
//
// Function to maintain the mapping table records 
//
//  parameters    Pcode   =	 Master Control ID
//                PCat    =  a category of mapping table
//                        =  01  -  Feed Mapping 
//                        =  02  -  CSV  Mapping 
//                        =  03  -  Curl Step 01_CURLOPT_URL 
//                        =  04  -  Curl Step 01_CURLOPT_HTTPHEADER 
//                        =  05  -  Curl Step 01_CURLOPT_POSTFIELDS
//                        =  06  -  Curl Step 02_CURLOPT_URL 
//                        =  07  -  Curl Step 02_CURLOPT_HTTPHEADER 
//                        =  08  -  Curl Step 02_CURLOPT_POSTFIELDS
//                        =  09  -  Curl Step 03_CURLOPT_HTTPHEADER                  
//                Pname   =  name of the mapping category
//                Pnum    =  number of records 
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
function master_mapping( $pcode, $pcat, $pname, $pnum)
    {
    require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//
// set a counter to loop around the mapping table record build process 
//
    $pcount = 1;
//
// loop to maintain the table records 
//
    while ( $pcount <= $pnum )
      {
        $pfound = 'N';
        $sqlap  = "SELECT * FROM  Yeesshh_provider_mapping ";
        $sqlap  = $sqlap . "WHERE provider_master_id              ='$pcode' ";
        $sqlap  = $sqlap . "AND   provider_mapping_category       ='$pcat' ";
        $sqlap  = $sqlap . "AND   provider_mapping_line           ='$pcount' ";
//
// execute the search
//
        $resultp    = mysqli_query( $connection, $sqlap );
        if ( $resultp->num_rows > 0 )
        {
            while ( $rowp = $resultp->fetch_assoc() )
                  {
        $pfound = 'Y';
          } 
          }  
        if($pfound == 'N')
        {
//
//   we need to create a new record 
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
           $sqlaz       = "INSERT INTO Yeesshh_provider_mapping
            ( 
            provider_master_id,                   		
            provider_mapping_category,	                    	
            provider_mapping_line,	                
            provider_mapping_name,	                    	
            provider_mapping_code,	                
            provider_mapping_text,	                    	
            provider_mapping_status,	                	
            provider_mapping_message	                    	                	
            ) 
            VALUES 
            ( 
            '$pcode',
            '$pcat',
            '$pcount',
            '$pname',
            '',
            '',
            'S',
            'Data Fields are blank'
            );";
            $result     = $connection->query( $sqlaz );
        }
      $pcount++;
      }
      $sqlap  = "DELETE FROM  Yeesshh_provider_mapping ";
      $sqlap  = $sqlap . "WHERE provider_master_id              ='$pcode' ";
      $sqlap  = $sqlap . "AND   provider_mapping_category       ='$pcat' ";
      $sqlap  = $sqlap . "AND   provider_mapping_line           >'$pnum' ";
    //
    // execute the search
    //
      $resultp    = mysqli_query( $connection, $sqlap );
      $pmess = "done";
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

require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";

        if ( isset( $_REQUEST[ 'provider_control' ] ) )
           {
              $masterid = (int) $_REQUEST[ 'provider_control' ];
        if ( isset( $_REQUEST[ 'action' ] ) )
         {
            $action = (int) $_REQUEST[ 'action' ];
         if ( isset( $_REQUEST[ 'provider_control_name' ] ) )
            {
            $provider_control_name = my_security_save_input( $_REQUEST[ 'provider_control_name' ] );
            } 
        else
            {
            $provider_control_name = '';
            }
        if ( isset( $_REQUEST[ 'provider_control_feed' ] ) )
            {
            $provider_control_feed = my_security_save_input( $_REQUEST[ 'provider_control_feed' ] );
            } 
        else
            {
            $provider_control_feed = 20;
            }
        if ( isset( $_REQUEST[ 'provider_control_curl' ] ) )
            {
            $provider_control_curl = my_security_save_input( $_REQUEST[ 'provider_control_curl' ] );
            } 
        else
            {
            $provider_control_curl = 0;
            }
        if ( isset( $_REQUEST[ 'provider_control_data' ] ) )
            {
            $provider_control_data = my_security_save_input( $_REQUEST[ 'provider_control_data' ] );
            } 
        else
            {
            $provider_control_data = '';
            }      
         if ( isset( $_REQUEST[ 'provider_control_file' ] ) )
            {
            $provider_control_file = my_security_save_input( $_REQUEST[ 'provider_control_file' ] );
            } 
        else
            {
            $provider_control_file = 20;
            }
         if ( isset( $_REQUEST[ 'provider_control_header' ] ) )
            {
            $provider_control_header = my_security_save_input( $_REQUEST[ 'provider_control_header' ] );
            } 
        else
            {
            $provider_control_header = 1;
            }

        if ( isset( $_REQUEST[ 'provider_control_frequency' ] ) )
            {
            $provider_control_frequency = my_security_save_input( $_REQUEST[ 'provider_control_frequency' ] );
            } 
        else
            {
            $provider_control_frequency = '';
            }
        if ( isset( $_REQUEST[ 'provider_control_01_CURLOPT_URL' ] ) )
            {
            $provider_control_01_CURLOPT_URL = my_security_save_input( $_REQUEST[ 'provider_control_01_CURLOPT_URL' ] );
            } 
        else
            {
            $provider_control_01_CURLOPT_URL  = 0;
            }
        if ( isset( $_REQUEST[ 'provider_control_01_CURLOPT_HTTPHEADER' ] ) )
            {
            $provider_control_01_CURLOPT_HTTPHEADER  = my_security_save_input( $_REQUEST[ 'provider_control_01_CURLOPT_HTTPHEADER' ] );
            } 
        else
            {
            $provider_control_01_CURLOPT_HTTPHEADER  = 0;
            }
        if ( isset( $_REQUEST[ 'provider_control_01_CURLOPT_POSTFIELDS' ] ) )
            {
            $provider_control_01_CURLOPT_POSTFIELDS  = my_security_save_input( $_REQUEST[ 'provider_control_01_CURLOPT_POSTFIELDS' ] );
            } 
        else
            {
            $provider_control_01_CURLOPT_POSTFIELDS  = 0;
            } 
        if ( isset( $_REQUEST[ 'provider_control_02_CURLOPT_URL' ] ) )
            {
            $provider_control_02_CURLOPT_URL = my_security_save_input( $_REQUEST[ 'provider_control_02_CURLOPT_URL' ] );
            } 
        else
            {
            $provider_control_02_CURLOPT_URL  = 0;
            }
        if ( isset( $_REQUEST[ 'provider_control_02_CURLOPT_HTTPHEADER' ] ) )
            {
            $provider_control_02_CURLOPT_HTTPHEADER  = my_security_save_input( $_REQUEST[ 'provider_control_02_CURLOPT_HTTPHEADER' ] );
            } 
        else
            {
            $provider_control_02_CURLOPT_HTTPHEADER  = 0;
            }
        if ( isset( $_REQUEST[ 'provider_control_02_CURLOPT_POSTFIELDS' ] ) )
            {
            $provider_control_02_CURLOPT_POSTFIELDS  = my_security_save_input( $_REQUEST[ 'provider_control_02_CURLOPT_POSTFIELDS' ] );
            } 
        else
            {
            $provider_control_02_CURLOPT_POSTFIELDS  = 0;
            } 
        if ( isset( $_REQUEST[ 'provider_control_03_CURLOPT_HTTPHEADER' ] ) )
            {
            $provider_control_03_CURLOPT_HTTPHEADER  = my_security_save_input( $_REQUEST[ 'provider_control_03_CURLOPT_HTTPHEADER' ] );
            } 
        else
            {
            $provider_control_03_CURLOPT_HTTPHEADER  = 0;
            }   
            if ( isset( $_REQUEST[ 'provider_control_03_CURLOPT_RESULT_Json' ] ) )
              {
              $provider_control_03_CURLOPT_RESULT_Json   = my_security_save_input( $_REQUEST[ 'provider_control_03_CURLOPT_RESULT_Json' ] );
              } 
            else
              {
              $provider_control_03_CURLOPT_RESULT_Json   = '';
              }                     	
        if ( isset( $_REQUEST[ 'provider_control_status' ] ) )
            {
            $provider_control_status = my_security_save_input( $_REQUEST[ 'provider_control_status' ] );
            }         
        else
            {
            $provider_control_status = '';
            }          
        if ( isset( $_REQUEST[ 'provider_control_01_CURLOPT_POSTFIELDS_Type' ] ) )
            {
            $provider_control_01_CURLOPT_POSTFIELDS_Type = my_security_save_input( $_REQUEST[ 'provider_control_01_CURLOPT_POSTFIELDS_Type' ] );
            }         
        else
            {
            $provider_control_01_CURLOPT_POSTFIELDS_Type = '';
            }
        if ( isset( $_REQUEST[ 'provider_control_01_CURLOPT_RESULT_Type' ] ) )
            {
            $provider_control_01_CURLOPT_RESULT_Type = my_security_save_input( $_REQUEST[ 'provider_control_01_CURLOPT_RESULT_Type' ] );
            }         
        else
            {
            $provider_control_01_CURLOPT_RESULT_Type = '';
            }
        if ( isset( $_REQUEST[ 'provider_control_02_CURLOPT_POSTFIELDS_Type' ] ) )
            {
            $provider_control_02_CURLOPT_POSTFIELDS_Type = my_security_save_input( $_REQUEST[ 'provider_control_02_CURLOPT_POSTFIELDS_Type' ] );
            }         
        else
            {
            $provider_control_02_CURLOPT_POSTFIELDS_Type = '';
            }
        if ( isset( $_REQUEST[ 'provider_control_02_CURLOPT_RESULT_Type' ] ) )
            {
            $provider_control_02_CURLOPT_RESULT_Type = my_security_save_input( $_REQUEST[ 'provider_control_02_CURLOPT_RESULT_Type' ] );
            }         
        else
            {
            $provider_control_02_CURLOPT_RESULT_Type = '';
            }
        if ( isset( $_REQUEST[ 'provider_control_03_CURLOPT_RESULT_Type' ] ) )
            {
            $provider_control_03_CURLOPT_RESULT_Type = my_security_save_input( $_REQUEST[ 'provider_control_03_CURLOPT_RESULT_Type' ] );
            }         
        else
            {
            $provider_control_03_CURLOPT_RESULT_Type = '';
            }


        //
        // before we update any record we will need to make some checks
        //
         if ( $errorflag == 'N' )
            {
            if ( is_numeric( $provider_control_feed ) )
                {
                } 
            else
                {
                $provider_control_feed        = 0;
                $errorflag                    = "Y";
                $provider_control_message     = "Number of Feed Mappings must be Numeric ";
                $provider_control_status      = 'S';
                }
            if ( $provider_control_feed == 0 and $errorflag == 'N' )
                {
                $errorflag                    = "Y";
                $provider_control_message     = "Number of Feed Mappings must be Greater Than Zero ";
                $provider_control_status      = 'S';
                } 
            } 
        if ( $errorflag == 'N' )
            {
            if ( is_numeric( $provider_control_file ) )
                {
                } 
            else
                {
                $provider_control_file        = 0;
                $errorflag                    = "Y";
                $provider_control_message     = "Number of Data File Mappings must be Numeric ";
                $provider_control_status     = 'S';
                }
            if ( $provider_control_file == 0 and $errorflag == 'N' )
                {
                $errorflag                    = "Y";
                $provider_control_message     = "Number of Data File Mappings must be Greater Than Zero ";
                $provider_control_status      = 'S';
                } 
            } 
        if ( $errorflag == 'N' )
            {
            if ( is_numeric( $provider_control_header ) )
                {
                } 
            else
                {
                $provider_control_header        = 0;
                $errorflag                    = "Y";
                $provider_control_message     = "Number of Data File headings must be Numeric ";
                $provider_control_status     = 'S';
                }
            if ( $provider_control_header == 0 and $errorflag == 'N' )
                {
                $errorflag                    = "Y";
                $provider_control_message     = "Number of Data File headings must be Greater Than Zero ";
                $provider_control_status      = 'S';
                } 
            } 
       if ( $errorflag == 'N' )
            {
            if ( is_numeric( $provider_control_03_CURLOPT_HTTPHEADER ) )
                {
                } 
            else
                {
                $provider_control_03_CURLOPT_HTTPHEADER        = 0;
                $errorflag                    = "Y";
                $provider_control_message     = "Number of Data Feed Http Mappings must be Numeric ";
                $provider_control_status     = 'S';
                }
            } 
//
//  Control record   Yeesshh_provider_control
//
//  #   Name                                        Type                Comments	
//  1   provider_control_id                         smallint(6)         Provider Id	
//  2   provider_remote_feed_id                     int(2)              Remote Feed ID	
//  3   provider_control_name                       varchar(512)        Provider Mapping Name	
//  4   provider_control_master_id                  smallint(6)         Provider ID	
//  5   provider_control_id_name                    varchar(512)        Provider Name	
//  6   provider_control_feed                       int(2)              Number of Feed Mapping Codes Used	
//  7   provider_control_curl                       int(2)              Number of Curl Steps Needed	
//  8   provider_control_data                       varchar(1)          Provider Data C=Csv J=Json X=Xml	
//  9   provider_control_file                       int(2)              Number of File Mappings Used	
//  10  provider_control_header                     int(2)              Number of File Header Lines	
//  11  provider_control_frequency                  varchar(1)          Provider Frequency H=Hourly D=Daily	
//  12  provider_control_01_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  13  provider_control_01_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  14  provider_control_01_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  15  provider_control_01_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  16  provider_control_01_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  17  provider_control_02_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  18  provider_control_02_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  19  provider_control_02_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  20  provider_control_02_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  21  provider_control_02_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  22  provider_control_03_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  23  provider_control_03_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  24  provider_control_status                     varchar(1)          Provider Status A=Active S=Suspended	
//  25  provider_control_message                    varchar(256)        Provider Control Message		
//  *********************************************************************************************************************	
//
        if ( $action == 1 )
            {
            $sqla       = "INSERT INTO Yeesshh_provider_control 
            ( 
            provider_control_id,                	
            provider_control_name,	                	
            provider_control_master_id,	        	
            provider_control_id_name,	            	
            provider_control_feed,	                	
            provider_control_curl,	                	
            provider_control_data,	                	
            provider_control_file,  
            provider_control_header,             	
            provider_control_frequency,	
            provider_control_01_CURLOPT_URL,	       	
            provider_control_01_CURLOPT_HTTPHEADER,		
            provider_control_01_CURLOPT_POSTFIELDS,	
            provider_control_01_CURLOPT_POSTFIELDS_Type,
            provider_control_01_CURLOPT_RESULT_Type,	
            provider_control_02_CURLOPT_URL,	        	
            provider_control_02_CURLOPT_HTTPHEADER,		
            provider_control_02_CURLOPT_POSTFIELDS,
            provider_control_02_CURLOPT_POSTFIELDS_Type,
            provider_control_02_CURLOPT_RESULT_Type,
            provider_control_03_CURLOPT_HTTPHEADER,
            provider_control_03_CURLOPT_RESULT_Type, 
            provider_control_03_CURLOPT_RESULT_Json,       	
            provider_control_status,	            	
            provider_control_message	 
            ) 
            VALUES 
            ( 
            " . "NULL, 
            '$provider_control_id',
            '$provider_control_name',
            '$provider_control_master_id',
            '$provider_control_id_name', 
            '$provider_control_feed', 
            '$provider_control_curl', 
            '$provider_control_data', 
            '$provider_control_file',
            '$provider_control_header',
            '$provider_control_frequency',
            '$provider_control_01_CURLOPT_URL',	       	
            '$provider_control_01_CURLOPT_HTTPHEADER',		
            '$provider_control_01_CURLOPT_POSTFIELDS',
            '$provider_control_01_CURLOPT_POSTFIELDS_Type',	
            '$provider_control_01_CURLOPT_RESULT_Type',			
            '$provider_control_02_CURLOPT_URL',	        	
            '$provider_control_02_CURLOPT_HTTPHEADER',		
            '$provider_control_02_CURLOPT_POSTFIELDS',
            '$provider_control_02_CURLOPT_POSTFIELDS_Type',
            '$provider_control_02_CURLOPT_RESULT_Type',	
            '$provider_control_03_CURLOPT_HTTPHEADER',
            '$provider_control_03_CURLOPT_RESULT_Type',
            '$provider_control_03_CURLOPT_RESULT_Json',	   
            '$provider_control_status',
            '$provider_control_message'
            );";
            if (mysqli_query($connection, $sqla)) {
                $provider_control_id = mysqli_insert_id($connection);
            } 
            else 
            {
                          echo "Error MYSQL : " .$sqla." Failed ". mysqli_error( $connection );
            }
//
//  create Feed Mapping table records  Yeesshh_provider_mapping
//
//             category of mapping table
//                        =  01  -  Feed Mapping 
//                        =  02  -  CSV  Mapping 
//                        =  03  -  Curl Step 01_CURLOPT_URL 
//                        =  04  -  Curl Step 01_CURLOPT_HTTPHEADER 
//                        =  05  -  Curl Step 01_CURLOPT_POSTFIELDS
//                        =  06  -  Curl Step 02_CURLOPT_URL 
//                        =  07  -  Curl Step 02_CURLOPT_HTTPHEADER 
//                        =  08  -  Curl Step 02_CURLOPT_POSTFIELDS
//                        =  09  -  Curl Step 03_CURLOPT_HTTPHEADER 
  $xtras = master_mapping( $provider_control_id, '01','Provider Feed Mapping', $provider_control_feed);
  $xtras = master_mapping( $provider_control_id, '02','Provider CsV Mapping', $provider_control_file);  
  $xtras = master_mapping( $provider_control_id, '03','CURLOPT_URL [Login]', $provider_control_01_CURLOPT_URL);
  $xtras = master_mapping( $provider_control_id, '04','CURLOPT_HTTPHEADER [Login]', $provider_control_01_CURLOPT_HTTPHEADER); 
  $xtras = master_mapping( $provider_control_id, '05','CURLOPT_POSTFIELDS [Login]', $provider_control_01_CURLOPT_POSTFIELDS);
  $xtras = master_mapping( $provider_control_id, '06','CURLOPT_URL [Token]', $provider_control_02_CURLOPT_URL);
  $xtras = master_mapping( $provider_control_id, '07','CURLOPT_HTTPHEADER [Token]', $provider_control_02_CURLOPT_HTTPHEADER); 
  $xtras = master_mapping( $provider_control_id, '08','CURLOPT_POSTFIELDS [Token]', $provider_control_02_CURLOPT_POSTFIELDS);
  $xtras = master_mapping( $provider_control_id, '09','CURLOPT_HTTPHEADER [Data Feed]', $provider_control_03_CURLOPT_HTTPHEADER);  
//
// update control record after this based on mapping table errors
//
   $xtras = master_mapping_error( $provider_control_id); 
//
    $masterid = -1;            } 
//
//  Control record   Yeesshh_provider_control
//
//  #   Name                                        Type                Comments	
//  1   provider_control_id                         smallint(6)         Provider Id	
//  2   provider_remote_feed_id                     int(2)              Remote Feed ID	
//  3   provider_control_name                       varchar(512)        Provider Mapping Name	
//  4   provider_control_master_id                  smallint(6)         Provider ID	
//  5   provider_control_id_name                    varchar(512)        Provider Name	
//  6   provider_control_feed                       int(2)              Number of Feed Mapping Codes Used	
//  7   provider_control_curl                       int(2)              Number of Curl Steps Needed	
//  8   provider_control_data                       varchar(1)          Provider Data C=Csv J=Json X=Xml	
//  9   provider_control_file                       int(2)              Number of File Mappings Used	
//  10  provider_control_header                     int(2)              Number of File Header Lines	
//  11  provider_control_frequency                  varchar(1)          Provider Frequency H=Hourly D=Daily	
//  12  provider_control_01_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  13  provider_control_01_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  14  provider_control_01_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  15  provider_control_01_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  16  provider_control_01_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  17  provider_control_02_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  18  provider_control_02_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  19  provider_control_02_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  20  provider_control_02_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  21  provider_control_02_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  22  provider_control_03_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  23  provider_control_03_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  24  provider_control_status                     varchar(1)          Provider Status A=Active S=Suspended	
//  25  provider_control_message                    varchar(256)        Provider Control Message		
//  *********************************************************************************************************************

    if ( $action == 2 )
            {
    $sqla                                         = "UPDATE Yeesshh_provider_control
    SET 	                	
    provider_control_name                         = '$provider_control_name',	                	           	
    provider_control_feed                         = '$provider_control_feed',	                	
    provider_control_curl                         = '$provider_control_curl',	                	
    provider_control_data                         = '$provider_control_data',	                	
    provider_control_file                         = '$provider_control_file',  
    provider_control_header                       = '$provider_control_header',               	
    provider_control_frequency                    = '$provider_control_frequency',
    provider_control_01_CURLOPT_URL               = '$provider_control_01_CURLOPT_URL',	       	
    provider_control_01_CURLOPT_HTTPHEADER        = '$provider_control_01_CURLOPT_HTTPHEADER',		
    provider_control_01_CURLOPT_POSTFIELDS        = '$provider_control_01_CURLOPT_POSTFIELDS',
    provider_control_01_CURLOPT_POSTFIELDS_Type   = '$provider_control_01_CURLOPT_POSTFIELDS_Type',
    provider_control_01_CURLOPT_RESULT_Type       = '$provider_control_01_CURLOPT_RESULT_Type',			
    provider_control_02_CURLOPT_URL               = '$provider_control_02_CURLOPT_URL',	        	
    provider_control_02_CURLOPT_HTTPHEADER        = '$provider_control_02_CURLOPT_HTTPHEADER',		
    provider_control_02_CURLOPT_POSTFIELDS        = '$provider_control_02_CURLOPT_POSTFIELDS',
    provider_control_02_CURLOPT_POSTFIELDS_Type   = '$provider_control_02_CURLOPT_POSTFIELDS_Type',	
    provider_control_02_CURLOPT_RESULT_Type       = '$provider_control_02_CURLOPT_RESULT_Type',		
    provider_control_03_CURLOPT_HTTPHEADER        = '$provider_control_03_CURLOPT_HTTPHEADER',	
    provider_control_03_CURLOPT_RESULT_Type       = '$provider_control_03_CURLOPT_RESULT_Type',
    provider_control_03_CURLOPT_RESULT_Json		    = '$provider_control_03_CURLOPT_RESULT_Json',
    provider_control_status                       = '$provider_control_status',	            	
    provider_control_message                      = '$provider_control_message'	
    WHERE 
    provider_control_id                       = '$masterid';";
    $result                                   = $connection->query( $sqla );
//
//  create Feed Mapping table records  Yeesshh_provider_mapping
//
//             category of mapping table
//                        =  01  -  Feed Mapping 
//                        =  02  -  CSV  Mapping 
//                        =  03  -  Curl Step 01_CURLOPT_URL 
//                        =  04  -  Curl Step 01_CURLOPT_HTTPHEADER 
//                        =  05  -  Curl Step 01_CURLOPT_POSTFIELDS
//                        =  06  -  Curl Step 02_CURLOPT_URL 
//                        =  07  -  Curl Step 02_CURLOPT_HTTPHEADER 
//                        =  08  -  Curl Step 02_CURLOPT_POSTFIELDS
//                        =  09  -  Curl Step 03_CURLOPT_HTTPHEADER 
  $xtras = master_mapping( $masterid, '01','Provider Feed Mapping', $provider_control_feed);
  $xtras = master_mapping( $masterid, '02','Provider CsV Mapping', $provider_control_file);  
  $xtras = master_mapping( $masterid, '03','CURLOPT_URL [Login]', $provider_control_01_CURLOPT_URL);
  $xtras = master_mapping( $masterid, '04','CURLOPT_HTTPHEADER [Login]', $provider_control_01_CURLOPT_HTTPHEADER); 
  $xtras = master_mapping( $masterid, '05','CURLOPT_POSTFIELDS [Login]', $provider_control_01_CURLOPT_POSTFIELDS);
  $xtras = master_mapping( $masterid, '06','CURLOPT_URL [Token]', $provider_control_02_CURLOPT_URL);
  $xtras = master_mapping( $masterid, '07','CURLOPT_HTTPHEADER [Token]', $provider_control_02_CURLOPT_HTTPHEADER); 
  $xtras = master_mapping( $masterid, '08','CURLOPT_POSTFIELDS [Token]', $provider_control_02_CURLOPT_POSTFIELDS);
  $xtras = master_mapping( $masterid, '09','CURLOPT_HTTPHEADER [Data Feed]', $provider_control_03_CURLOPT_HTTPHEADER); 
  //
  // update control record after this based on mapping table errors
  //
     $xtras = master_mapping_error( $masterid); 
     $masterid = -1;
              
            } 
//
//  Control record   Yeesshh_provider_control
//
//  #   Name                                        Type                Comments	
//  1   provider_control_id                         smallint(6)         Provider Id	
//  2   provider_remote_feed_id                     int(2)              Remote Feed ID	
//  3   provider_control_name                       varchar(512)        Provider Mapping Name	
//  4   provider_control_master_id                  smallint(6)         Provider ID	
//  5   provider_control_id_name                    varchar(512)        Provider Name	
//  6   provider_control_feed                       int(2)              Number of Feed Mapping Codes Used	
//  7   provider_control_curl                       int(2)              Number of Curl Steps Needed	
//  8   provider_control_data                       varchar(1)          Provider Data C=Csv J=Json X=Xml	
//  9   provider_control_file                       int(2)              Number of File Mappings Used	
//  10  provider_control_header                     int(2)              Number of File Header Lines	
//  11  provider_control_frequency                  varchar(1)          Provider Frequency H=Hourly D=Daily	
//  12  provider_control_01_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  13  provider_control_01_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  14  provider_control_01_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  15  provider_control_01_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  16  provider_control_01_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  17  provider_control_02_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  18  provider_control_02_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  19  provider_control_02_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  20  provider_control_02_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  21  provider_control_02_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  22  provider_control_03_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  23  provider_control_03_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  24  provider_control_status                     varchar(1)          Provider Status A=Active S=Suspended	
//  25  provider_control_message                    varchar(256)        Provider Control Message		
//  ********************************************************************************************************************* 
//
        if ( $action == 7 )
            {
            $sqla       = "DELETE FROM Yeesshh_provider_control WHERE provider_control_id = '$masterid' ;";
            $result     = $connection->query( $sqla );
            $sqla       = "DELETE FROM Yeesshh_provider_mapping WHERE provider_master_id = '$masterid' ;";
            $result     = $connection->query( $sqla );
            $masterid = -1;
            } 
        } 
    } 
    else
    {
    $masterid = -1;
    }
?>
<!doctype html>
<title>Yeesshh Maintain Provider Control Record</title>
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
    height: 360px; 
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
        <h1 style="font-size:30px">Maintain ETL Provider Mapping Control Record</h1>
        <h3>VERSION 1.0</h3>
    </div>
</div>
<table id="yeesshh-table-outer">
  <tr>
     <td> 
        <table id="yeesshh-table-header">
          <tr>
            <th style="width:5%">Remote Feed Id</th>
            <th style="width:20%">Name</th>
            <th style="width:5%">01</th>
            <th style="width:5%">02</th>
            <th style="width:5%">03</th>	        	
            <th style="width:5%">04</th>	
            <th style="width:5%">05</th>	
            <th style="width:5%">06</th>         	
            <th style="width:5%">07</th>		
            <th style="width:5%">08</th>	
            <th style="width:5%">09</th>		
            <th style="width:5%">Status</th> 
            <th style="width:20%">Status Message</th> 
            <th style="width:5%">Del</th> 
          </tr>
        </table>
     </td>
  </tr>
    <tr>
     <td>
         <div class="scroll-table">
         <table id="yeesshh-table-row">
<?php
//
//  Control record   Yeesshh_provider_control
//
//  #   Name                                        Type                Comments	
//  1   provider_control_id                         smallint(6)         Provider Id	
//  2   provider_remote_feed_id                     int(2)              Remote Feed ID	
//  3   provider_control_name                       varchar(512)        Provider Mapping Name	
//  4   provider_control_master_id                  smallint(6)         Provider ID	
//  5   provider_control_id_name                    varchar(512)        Provider Name	
//  6   provider_control_feed                       int(2)              Number of Feed Mapping Codes Used	
//  7   provider_control_curl                       int(2)              Number of Curl Steps Needed	
//  8   provider_control_data                       varchar(1)          Provider Data C=Csv J=Json X=Xml	
//  9   provider_control_file                       int(2)              Number of File Mappings Used	
//  10  provider_control_header                     int(2)              Number of File Header Lines	
//  11  provider_control_frequency                  varchar(1)          Provider Frequency H=Hourly D=Daily	
//  12  provider_control_01_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  13  provider_control_01_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  14  provider_control_01_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  15  provider_control_01_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  16  provider_control_01_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  17  provider_control_02_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  18  provider_control_02_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  19  provider_control_02_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  20  provider_control_02_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  21  provider_control_02_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  22  provider_control_03_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  23  provider_control_03_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  24  provider_control_status                     varchar(1)          Provider Status A=Active S=Suspended	
//  25  provider_control_message                    varchar(256)        Provider Control Message		
//  *********************************************************************************************************************
//
$edit_provider_control_name                       = '';
$edit_provider_control_feed                       = 20;
$edit_provider_control_curl                       = 0;
$edit_provider_control_data                       = '';
$edit_provider_control_file                       = 20;
$edit_provider_control_header                     = 1;
$edit_provider_control_frequency                  = '';
$edit_provider_control_01_CURLOPT_URL             = 0;	       	
$edit_provider_control_01_CURLOPT_HTTPHEADER      = 0;	
$edit_provider_control_01_CURLOPT_POSTFIELDS      = 0;	
$edit_provider_control_01_CURLOPT_POSTFIELDS_Type = '';	
$edit_provider_control_01_CURLOPT_RESULT_Type     = '';	
$edit_provider_control_02_CURLOPT_URL             = 0;	        	
$edit_provider_control_02_CURLOPT_HTTPHEADER      = 0;		
$edit_provider_control_02_CURLOPT_POSTFIELDS      = 0;
$edit_provider_control_02_CURLOPT_RESULT_Type     = '';		
$edit_provider_control_02_CURLOPT_POSTFIELDS_Type = '';		
$edit_provider_control_03_CURLOPT_HTTPHEADER      = 0;
$edit_provider_control_03_CURLOPT_RESULT_Type     = '';	
$edit_provider_control_03_CURLOPT_RESULT_Json     = '';
$edit_provider_control_status                     = '';
//
// get all the records from the file
//
$sqla           = "SELECT * from Yeesshh_provider_control ";
$sqla           = $sqla . "ORDER BY provider_control_status desc,provider_control_master_id ";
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
        $provider_control_03_CURLOPT_RESULT_Json      = $row[ 'provider_control_03_CURLOPT_RESULT_Json'];
        $provider_control_status                      = $row[ 'provider_control_status' ];
        $provider_control_message                     = $row[ 'provider_control_message' ];
        if ( $provider_control_id == $masterid )
            {
            $edit_provider_control_name                        = $row[ 'provider_control_name' ];
            $edit_provider_control_feed                        = $row[ 'provider_control_feed' ];
            $edit_provider_control_curl                        = $row[ 'provider_control_curl' ];
            $edit_provider_control_data                        = $row[ 'provider_control_data' ];
            $edit_provider_control_file                        = $row[ 'provider_control_file' ];
            $edit_provider_control_header                      = $row[ 'provider_control_header' ];
            $edit_provider_control_frequency                   = $row[ 'provider_control_frequency' ];
            $edit_provider_control_01_CURLOPT_URL              = $row[ 'provider_control_01_CURLOPT_URL' ];	       	
            $edit_provider_control_01_CURLOPT_HTTPHEADER       = $row[ 'provider_control_01_CURLOPT_HTTPHEADER' ];		
            $edit_provider_control_01_CURLOPT_POSTFIELDS       = $row[ 'provider_control_01_CURLOPT_POSTFIELDS' ];		
            $edit_provider_control_01_CURLOPT_POSTFIELDS_Type  = $row[ 'provider_control_01_CURLOPT_POSTFIELDS_Type' ];	
            $edit_provider_control_01_CURLOPT_RESULT_Type      = $row[ 'provider_control_01_CURLOPT_RESULT_Type' ];		
            $edit_provider_control_02_CURLOPT_URL              = $row[ 'provider_control_02_CURLOPT_URL' ];	        	
            $edit_provider_control_02_CURLOPT_HTTPHEADER       = $row[ 'provider_control_02_CURLOPT_HTTPHEADER' ];		
            $edit_provider_control_02_CURLOPT_POSTFIELDS       = $row[ 'provider_control_02_CURLOPT_POSTFIELDS' ];
            $edit_provider_control_02_CURLOPT_POSTFIELDS_Type  = $row[ 'provider_control_02_CURLOPT_POSTFIELDS_Type' ];	
            $edit_provider_control_02_CURLOPT_RESULT_Type      = $row[ 'provider_control_02_CURLOPT_RESULT_Type' ];		
            $edit_provider_control_03_CURLOPT_HTTPHEADER       = $row[ 'provider_control_03_CURLOPT_HTTPHEADER' ];	
            $edit_provider_control_03_CURLOPT_RESULT_Type      = $row[ 'provider_control_03_CURLOPT_RESULT_Type' ];	
            $edit_provider_control_03_CURLOPT_RESULT_Json      = $row[ 'provider_control_03_CURLOPT_RESULT_Json'];
            $edit_provider_control_status                      = $row[ 'provider_control_status' ];
            } 
            $edit_text = 'EDIT'; 
            $no_edit_text = '  '; 
        echo "<tr>";
        echo '<td width="5%">'."<a href='Yeesshh_Update_Provider_Control.php?
                                provider_control=$provider_control_id
                                ='>$provider_control_id</a></td>";
        echo '<td width="20%">'."$provider_control_name</td>";
        if($provider_control_feed >= 1){
        $edit_category = 1;
        $edit_line  = 1;   
        echo '<td width="5%">'."<a href='Yeesshh_Update_Mapping_01.php?provider_master_id=$provider_control_id &provider_mapping_category=$edit_category&provider_mapping_line=$edit_line'>$edit_text</a></td>";
        }
        if($provider_control_feed == 0){
        echo '<td width="5%">'."$no_edit_text</td>";
        }
        if($provider_control_file >= 1){
        $edit_category = 2;
        $edit_line  = 1;   
        echo '<td width="5%">'."<a href='Yeesshh_Update_Mapping_02.php?provider_master_id=$provider_control_id &provider_mapping_category=$edit_category&provider_mapping_line=$edit_line'>$edit_text</a></td>";
        }
        if($provider_control_file == 0){
        echo '<td width="5%">'."$no_edit_text</td>";
        }
        if($provider_control_01_CURLOPT_URL >= 1){
        $edit_category = 3;
        $edit_line  = 1;   
        echo '<td width="5%">'."<a href='Yeesshh_Update_Mapping_03.php?provider_master_id=$provider_control_id &provider_mapping_category=$edit_category&provider_mapping_line=$edit_line'>$edit_text</a></td>";        
        }
        if($provider_control_01_CURLOPT_URL == 0){
        echo '<td width="5%">'."$no_edit_text</td>";
        }
        if($provider_control_01_CURLOPT_HTTPHEADER >= 1){
        $edit_category = 4;
        $edit_line  = 1;   
        echo '<td width="5%">'."<a href='Yeesshh_Update_Mapping_04.php?provider_master_id=$provider_control_id &provider_mapping_category=$edit_category&provider_mapping_line=$edit_line'>$edit_text</a></td>";
        }
        if($provider_control_01_CURLOPT_HTTPHEADER == 0){
        echo '<td width="5%">'."$no_edit_text</td>";
        }
        if($provider_control_01_CURLOPT_POSTFIELDS >= 1){
        $edit_category = 5;
        $edit_line  = 1;   
        echo '<td width="5%">'."<a href='Yeesshh_Update_Mapping_05.php?provider_master_id=$provider_control_id &provider_mapping_category=$edit_category&provider_mapping_line=$edit_line'>$edit_text</a></td>";
        }
        if($provider_control_01_CURLOPT_POSTFIELDS == 0){
        echo '<td width="5%">'."$no_edit_text</td>";
        }
        if($provider_control_02_CURLOPT_URL >= 1){
        $edit_category = 6;
        $edit_line  = 1;   
        echo '<td width="5%">'."<a href='Yeesshh_Update_Mapping_06.php?provider_master_id=$provider_control_id &provider_mapping_category=$edit_category&provider_mapping_line=$edit_line'>$edit_text</a></td>";    
        }
        if($provider_control_02_CURLOPT_URL == 0){
        echo '<td width="5%">'."$no_edit_text</td>";
        }
        if($provider_control_02_CURLOPT_HTTPHEADER >= 1){
        $edit_category = 7;
        $edit_line  = 1;   
        echo '<td width="5%">'."<a href='Yeesshh_Update_Mapping_07.php?provider_master_id=$provider_control_id &provider_mapping_category=$edit_category&provider_mapping_line=$edit_line'>$edit_text</a></td>";
        }
        if($provider_control_02_CURLOPT_HTTPHEADER == 0){
        echo '<td width="5%">'."$no_edit_text</td>";
        }
        if($provider_control_02_CURLOPT_POSTFIELDS >= 1){
        $edit_category = 8;
        $edit_line  = 1;   
        echo '<td width="5%">'."<a href='Yeesshh_Update_Mapping_08.php?provider_master_id=$provider_control_id &provider_mapping_category=$edit_category&provider_mapping_line=$edit_line'>$edit_text</a></td>";
        }
        if($provider_control_02_CURLOPT_POSTFIELDS == 0){
        echo '<td width="5%">'."$no_edit_text</td>";
        }
        if($provider_control_03_CURLOPT_HTTPHEADER >= 1){
        $edit_category = 9;
        $edit_line  = 1;   
        echo '<td width="5%">'."<a href='Yeesshh_Update_Mapping_09.php?provider_master_id=$provider_control_id &provider_mapping_category=$edit_category&provider_mapping_line=$edit_line'>$edit_text</a></td>";        }
        if($provider_control_03_CURLOPT_HTTPHEADER == 0){
        echo '<td width="5%">'."$no_edit_text</td>";
        }
        echo '<td width="5%">'."$provider_control_status</td>";
        echo '<td width="20%">'."$provider_control_message</td>";
        echo '<td width="10%">'."<a href=Yeesshh_Update_Provider_Control.php?
                                 provider_control_id=$provider_control_id&action=7' 
                                 onclick=\"return confirm('Provider $provider_control_id is about to be deleted.')\">
              <img src=\"dropItem.png\" width=\"16\" height=\"16\" alt=\"del\" />
              </a></td>";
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
    <form   action          ="./Yeesshh_Update_Provider_Control.php" 
            method          ="post" 
    >
    <label  for             ="provider_control">Provider Mapping Id:</label>
    <input  type            ="number" 
            id              ="provider_control" 
            name            ="provider_control" 
            placeholder     ="Provider Id.. "
            value           ="<?php echo $masterid; ?>" 
            maxlength       ="8"
            class           ="readonly" 
    >
    <br> </br>
    <label  for             ="provider_control_name">Provider Mapping Name:</label>
    <input  type            ="text" 
            id              ="provider_control_name" 
            name            ="provider_control_name" 
            placeholder     ="Mapping Name Name .." 
            size            ="64" 
            class           ="required" 
            maxlength       ="64"                   
            value           ="<?php echo $edit_provider_control_name;?>"
    >
    <br> </br>

   <label   for             ="provider_control_frequency">Data Feed Frequency:</label>
   <select  id              ="provider_control_frequency" 
            name            ="provider_control_frequency"
    >
                            <?php
                            if ( $edit_provider_control_frequency == "D" ) {
                                echo '<option value="D" selected>Daily</option>';
                            }
                            else {
                                echo '<option value="D">Daily</option>';
                            }
                            if ( $edit_provider_control_frequency == "H" ) {
                                echo '<option value="H" selected>Hourly</option>';
                            }
                             else {
                                echo '<option value="H">Hourly</option>';
                            }
                            ?> 
    </select>
    <br> </br>
    <label  for             ="provider_control_feed">[CODE 01] Number of Feed Mapping Lines Needed :</label>
    <input  type            ="number" 
            id              ="provider_control_feed" 
            name            ="provider_control_feed" 
            placeholder     ="Feed Mapping Lines .." 
            size            ="2" 
            class           ="required" 
            maxlength       ="2"                   
            value           ="<?php echo $edit_provider_control_feed;?>"
    >
    <br> </br>
   <label   for             ="provider_control_data">Provider Feed Data Type:</label>
   <select  id              ="provider_control_data" 
            name            ="provider_control_data"
    >
                            <?php
                            if ( $edit_provider_control_data == "C" ) {
                                echo '<option value="C" selected>Csv File</option>';
                            }
                            else {
                                echo '<option value="C">Csv File</option>';
                            }
                            if ( $edit_provider_control_data == "J" ) {
                                echo '<option value="J" selected>Json File</option>';
                            }
                             else {
                                echo '<option value="J">Json File</option>';
                            }
                            if ( $edit_provider_control_data == "X" ) {
                                echo '<option value="X" selected>Xml File</option>';
                            }
                             else {
                                echo '<option value="X">Xml File</option>';
                            }
                            ?> 
    </select>
    <br> </br>
    <label  for             ="provider_control_file">[CODE 02] Number of File Mapping Lines Needed :</label>
    <input  type            ="number" 
            id              ="provider_control_file" 
            name            ="provider_control_file" 
            placeholder     ="File Mapping Lines .." 
            size            ="2" 
            class           ="required" 
            maxlength       ="2"                   
            value           ="<?php echo $edit_provider_control_file;?>"
    >
    <br> </br>
    <label  for             ="provider_control_header"> Number of File Header Lines :</label>
    <input  type            ="number" 
            id              ="provider_control_header" 
            name            ="provider_control_header" 
            placeholder     ="File Header Lines .." 
            size            ="2" 
            class           ="required" 
            maxlength       ="2"                   
            value           ="<?php echo $edit_provider_control_header;?>"
    >
    <br> </br>
   <label   for             ="provider_control_curl">Number Of Curl Steps:</label>
   <select  id              ="provider_control_curl" 
            name            ="provider_control_curl"  
    >
                            <?php
                            if ( $edit_provider_control_curl == "1" ) {
                                echo '<option value="1" selected>Data Feed Only</option>';
                            }
                            else {
                                echo '<option value="1">Data Feed Only</option>';
                            }
                            if ( $edit_provider_control_curl == "2" ) {
                                echo '<option value="2" selected>Provider Login and Data Feed</option>';
                            }
                             else {
                                echo '<option value="2">Provider Login and Data Feed</option>';
                            }
                            if ( $edit_provider_control_curl == "3" ) {
                                echo '<option value="3" selected>Provider Login, Token and Data Feed</option>';
                            }
                             else {
                                echo '<option value="3">Provider Login, Token and Data Feed</option>';
                            }
                            ?> 
   </select>
   <br> </br> 
    <label  for             ="provider_control_01_CURLOPT_URL"
                            >[CODE 03] CURL URL Mapping Lines  [Provider Login]:</label>
    <input  type            ="number" 
            id              ="provider_control_01_CURLOPT_URL" 
            name            ="provider_control_01_CURLOPT_URL" 
            placeholder     ="URl .." 
            size            ="2" 
            class           ="required" 
            maxlength       ="2"                   
            value           ="<?php echo $edit_provider_control_01_CURLOPT_URL;?>"
    >
    <br> </br>
    <label  for             ="provider_control_01_CURLOPT_HTTPHEADER"
                            >[CODE 04] CURL Http Header Lines [Provider Login]:</label>
    <input  type            ="number" 
            id              ="provider_control_01_CURLOPT_HTTPHEADER" 
            name            ="provider_control_01_CURLOPT_HTTPHEADER" 
            placeholder     ="Http .." 
            size            ="2" 
            class           ="required" 
            maxlength       ="2"                   
            value           ="<?php echo $edit_provider_control_01_CURLOPT_HTTPHEADER;?>"
    >
    <br> </br>
    <label  for             ="provider_control_01_CURLOPT_POSTFIELDS"
                            >[CODE 05] CURL Data Field Lines [Provider Login] :</label>
    <input  type            ="number" 
            id              ="provider_control_01_CURLOPT_POSTFIELDS" 
            name            ="provider_control_01_CURLOPT_POSTFIELDS" 
            placeholder     ="Postfields.." 
            size            ="2" 
            class           ="required" 
            maxlength       ="2"                   
            value           ="<?php echo $edit_provider_control_01_CURLOPT_POSTFIELDS;?>"
    >
    <br> </br>
    This defines the input type for Curl Data Fields and for the results from the CURL Process
    <br> </br>
   <label   for             ="provider_control_01_CURLOPT_POSTFIELDS_Type">[CODE 05] CURL Data Type :</label>
   <select  id              ="provider_control_01_CURLOPT_POSTFIELDS_Type" 
            name            ="provider_control_01_CURLOPT_POSTFIELDS_Type"
    >
                            <?php
                            if ( $edit_provider_control_01_CURLOPT_POSTFIELDS_Type == "S" ) {
                                echo '<option value="S" selected>Standard Format</option>';
                            }
                            else {
                                echo '<option value="S">Standard Format</option>';
                            }
                            if ( $edit_provider_control_01_CURLOPT_POSTFIELDS_Type == "J" ) {
                                echo '<option value="J" selected>Json Format</option>';
                            }
                             else {
                                echo '<option value="J">Json Format</option>';
                            }
                            if ( $edit_provider_control_01_CURLOPT_POSTFIELDS_Type == "X" ) {
                                echo '<option value="X" selected>Xml Format</option>';
                            }
                             else {
                                echo '<option value="X">Xml Format</option>';
                            }
                            ?> 
    </select>
    <br> </br>
   <label   for             ="provider_control_01_CURLOPT_RESULT_Type">[CODE 05] CURL Result Type:</label>
   <select  id              ="provider_control_01_CURLOPT_RESULT_Type" 
            name            ="provider_control_01_CURLOPT_RESULT_Type"
    >
                            <?php
                            if ( $edit_provider_control_01_CURLOPT_RESULT_Type == "S" ) {
                                echo '<option value="S" selected>Standard Format</option>';
                            }
                            else {
                                echo '<option value="S">Standard Format</option>';
                            }
                            if ( $edit_provider_control_01_CURLOPT_RESULT_Type == "J" ) {
                                echo '<option value="J" selected>Json Format</option>';
                            }
                             else {
                                echo '<option value="J">Json Format</option>';
                            }
                            if ( $edit_provider_control_01_CURLOPT_RESULT_Type == "X" ) {
                                echo '<option value="X" selected>Xml Format</option>';
                            }
                             else {
                                echo '<option value="X">Xml Format</option>';
                            }
                            ?> 
    </select>
    <br> </br>
    <label  for             ="provider_control_02_CURLOPT_URL"
                            >[CODE 06] CURL URL Mapping Lines  [Token]:</label>
    <input  type            ="number" 
            id              ="provider_control_02_CURLOPT_URL" 
            name            ="provider_control_02_CURLOPT_URL" 
            placeholder     ="URl .." 
            size            ="2" 
            class           ="required" 
            maxlength       ="2"                   
            value           ="<?php echo $edit_provider_control_02_CURLOPT_URL;?>"
    >
    <br> </br>
    <label  for             ="provider_control_02_CURLOPT_HTTPHEADER"
                            >[CODE 07] CURL Http Header Lines [Token]:</label>
    <input  type            ="number" 
            id              ="provider_control_02_CURLOPT_HTTPHEADER" 
            name            ="provider_control_02_CURLOPT_HTTPHEADER" 
            placeholder     ="Http .." 
            size            ="2" 
            class           ="required" 
            maxlength       ="2"                   
            value           ="<?php echo $edit_provider_control_02_CURLOPT_HTTPHEADER;?>"
    >
    <br> </br>
    <label  for             ="provider_control_02_CURLOPT_POSTFIELDS"
                            >[CODE 08] CURL Data Field Lines [Token] :</label>
    <input  type            ="number" 
            id              ="provider_control_02_CURLOPT_POSTFIELDS" 
            name            ="provider_control_02_CURLOPT_POSTFIELDS" 
            placeholder     ="Postfields.." 
            size            ="2" 
            class           ="required" 
            maxlength       ="2"                   
            value           ="<?php echo $edit_provider_control_02_CURLOPT_POSTFIELDS;?>"
    >
    <br> </br>
    This defines the input type for Curl Data Fields and for the results from the CURL Process
    <br> </br>
   <label   for             ="provider_control_02_CURLOPT_POSTFIELDS_Type">[CODE 08] CURL Data Type :</label>
   <select  id              ="provider_control_02_CURLOPT_POSTFIELDS_Type" 
            name            ="provider_control_02_CURLOPT_POSTFIELDS_Type"
    >
                            <?php
                            if ( $edit_provider_control_02_CURLOPT_POSTFIELDS_Type == "S" ) {
                                echo '<option value="S" selected>Standard Format</option>';
                            }
                            else {
                                echo '<option value="S">Standard Format</option>';
                            }
                            if ( $edit_provider_control_02_CURLOPT_POSTFIELDS_Type == "J" ) {
                                echo '<option value="J" selected>Json Format</option>';
                            }
                             else {
                                echo '<option value="J">Json Format</option>';
                            }
                            if ( $edit_provider_control_02_CURLOPT_POSTFIELDS_Type == "X" ) {
                                echo '<option value="X" selected>Xml Format</option>';
                            }
                             else {
                                echo '<option value="X">Xml Format</option>';
                            }
                            ?> 
    </select>
    <br> </br>
   <label   for             ="provider_control_02_CURLOPT_RESULT_Type">[CODE 08] CURL Result Type:</label>
   <select  id              ="provider_control_02_CURLOPT_RESULT_Type" 
            name            ="provider_control_02_CURLOPT_RESULT_Type"
    >
                            <?php
                            if ( $edit_provider_control_02_CURLOPT_RESULT_Type == "S" ) {
                                echo '<option value="S" selected>Standard Format</option>';
                            }
                            else {
                                echo '<option value="S">Standard Format</option>';
                            }
                            if ( $edit_provider_control_02_CURLOPT_RESULT_Type == "J" ) {
                                echo '<option value="J" selected>Json Format</option>';
                            }
                             else {
                                echo '<option value="J">Json Format</option>';
                            }
                            if ( $edit_provider_control_02_CURLOPT_RESULT_Type == "X" ) {
                                echo '<option value="X" selected>Xml Format</option>';
                            }
                             else {
                                echo '<option value="X">Xml Format</option>';
                            }
                            ?> 
    </select>
    <br> </br>
    <label  for             ="provider_control_03_CURLOPT_HTTPHEADER"
                            >[CODE 09] CURL Http Header Lines [Data Feed]:</label>
    <input  type            ="number" 
            id              ="provider_control_03_CURLOPT_HTTPHEADER" 
            name            ="provider_control_03_CURLOPT_HTTPHEADER" 
            placeholder     ="Http .." 
            size            ="2" 
            class           ="required" 
            maxlength       ="2"                   
            value           ="<?php echo $edit_provider_control_03_CURLOPT_HTTPHEADER;?>"
    >
    <br> </br>
    This defines the output type for the results from the CURL Process
    <br> </br>
   <label   for             ="provider_control_03_CURLOPT_RESULT_Type">[CODE 09] CURL Result Type:</label>
   <select  id              ="provider_control_03_CURLOPT_RESULT_Type" 
            name            ="provider_control_03_CURLOPT_RESULT_Type"
    >
                            <?php
                            if ( $edit_provider_control_03_CURLOPT_RESULT_Type == "S" ) {
                                echo '<option value="S" selected>Standard Format</option>';
                            }
                            else {
                                echo '<option value="S">Standard Format</option>';
                            }
                            if ( $edit_provider_control_03_CURLOPT_RESULT_Type == "J" ) {
                                echo '<option value="J" selected>Json Format</option>';
                            }
                             else {
                                echo '<option value="J">Json Format</option>';
                            }
                            if ( $edit_provider_control_03_CURLOPT_RESULT_Type == "X" ) {
                                echo '<option value="X" selected>Xml Format</option>';
                            }
                             else {
                                echo '<option value="X">Xml Format</option>';
                            }
                            ?> 
    </select>
    <br> </br>
    <label  for             ="provider_control_03_CURLOPT_RESULT_Json">[CODE 09] CURL Result Json Array:</label>
    <input  type            ="text" 
            id              ="provider_control_03_CURLOPT_RESULT_Json" 
            name            ="provider_control_03_CURLOPT_RESULT_Json" 
            placeholder     ="Json result Array name .." 
            size            ="64" 
            class           ="required" 
            maxlength       ="64"                   
            value           ="<?php echo $edit_provider_control_03_CURLOPT_RESULT_Json;?>"
    >
    <br> </br>
    <label  for             ="provider_control_status">Provider Status:</label>
    <select id              ="provider_control_status" 
            name            ="provider_control_status"
    >
                            <?php
                            if ( $edit_provider_control_status == "A" ) {
                                echo '<option value="A" selected>Active</option>';
                            }
                            else {
                                echo '<option value="A">Active</option>';
                            }
                            if ( $edit_provider_control_status == "S" ) {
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
                            if ( $masterid > 0 )
                                echo "2";
                            else
                            echo "2";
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