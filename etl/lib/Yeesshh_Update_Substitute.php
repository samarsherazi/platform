<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Update_Substitute.php
// This script is used to maintain the substitute values for provder mapping
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 23-09-2019
// ******************************************************************
$self = $_SERVER[ 'PHP_SELF' ];
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
function my_security_save_input( $variable )
    {
    require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    $variable = mysqli_real_escape_string( $connection, trim( $variable ) );
    return $variable;
    }
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
if ( isset( $_REQUEST[ 'substituteid' ] ) )
    {
    $substituteid = (int) $_REQUEST[ 'substituteid' ];
    if ( isset( $_REQUEST[ 'action' ] ) )
        {
        $action = (int) $_REQUEST[ 'action' ];
        if ( isset( $_REQUEST[ 'name' ] ) )
            {
            $name = my_security_save_input( $_REQUEST[ 'name' ] );
            } //isset( $_REQUEST[ 'name' ] )
        else
            {
            $name = '';
            }
        if ( isset( $_REQUEST[ 'code' ] ) )
            {
            $code = my_security_save_input( $_REQUEST[ 'code' ] );
            } //isset( $_REQUEST[ 'code' ] )
        else
            {
            $code = '';
            }
        if ( isset( $_REQUEST[ 'type' ] ) )
            {
            $type = my_security_save_input( $_REQUEST[ 'type' ] );
            } //isset( $_REQUEST[ 'type' ] )
        else
            {
            $type = '';
            }
        if ( isset( $_REQUEST[ 'format' ] ) )
            {
            $format = my_security_save_input( $_REQUEST[ 'format' ] );
            } //isset( $_REQUEST[ 'format' ] )
        else
            {
            $format = '';
            }
        if ( isset( $_REQUEST[ 'offset' ] ) )
            {
            $offset = my_security_save_input( $_REQUEST[ 'offset' ] );
            } //isset( $_REQUEST[ 'offset' ] )
        else
            {
            $offset = '';
            }
        if ( isset( $_REQUEST[ 'status' ] ) )
            {
            $status = my_security_save_input( $_REQUEST[ 'status' ] );
            } //isset( $_REQUEST[ 'status' ] )
        else
            {
            $status = '';
            }
        //
        // set the status message if the name is Blank
        //
        if ( $name != '' )
            {
            $status_message = '';
            } //$name != ''
        if ( $name == '' )
            {
            $status         = 'A';
            $status_message = 'Name Must be Input';
            } //$name == ''
        //
        // set the status message if the code is Blank
        //
        if ( $code != '' and $status_message == '' )
            {
            $status_message = '';
            } //$code != '' and $status_message == ''
        if ( $code == '' and $status_message == '' )
            {
            $status         = 'A';
            $status_message = 'Code Must be Input';
            } //$code == '' and $status_message == ''
        //
        // set the status message if the format is Blank
        //
        if ( $format != '' and $status_message == '' )
            {
            $status_message = '';
            } //$format != '' and $status_message == ''
        if ( $format == '' and $status_message == '' )
            {
            $status         = 'A';
            $status_message = 'Format Must be Input';
            } //$format == '' and $status_message == ''
        //
        // set the status message if the offset is Blank
        //
        if ( $offset != '' and $status_message == '' )
            {
            $status_message = '';
            } //$offset != '' and $status_message == ''
        if ( $offset == '' and $status_message == '' )
            {
            $status         = 'A';
            $status_message = 'Offset Must be Input';
            } //$offset == '' and $status_message == ''
//
//   ADD NEW  record   Yeesshh_substitute
//   
//  #	  Name	                                Type	          Comments	
//  1	  substitute_id	                        smallint(6)			Substitute Id	
//  2	  substitute_name	                      varchar(512)	  Substitute Name	
//  3	  substitute_code	                      varchar(256)	  Substitute Code	
//  4	  substitute_type	                      varchar(1)	    Substitute Type D=Date, T=Time	
//  5	  substitute_format	                    varchar(256)	  Substitute Format	
//  6	  substitute_offset	                    varchar(256)	  Substitute Offset	
//  7	  substitute_status	                    varchar(1)	    Substitute Status A=Active S=Suspended	
//  8	  substitute_message	                  varchar(256)	  Substitute Message	
//  ********************************************************************************************************************* 
//        
        if ( $action == 1 )
            {
            $sqla         = "INSERT INTO Yeesshh_substitute 
 (
 substitute_id, 
 substitute_name, 
 substitute_code, 
 substitute_type, 
 substitute_format, 
 substitute_offset, 
 substitute_status,
 substitute_message
 ) 
 VALUES ( 
 " . "NULL, 
 '$name', 
 '$code', 
 '$type', 
 '$format', 
 '$offset', 
 '$status', 
 '$status_message'
 );";
            $result       = $connection->query( $sqla );
            $substituteid = -1;
            } //$action == 1
//
//    Update the  record   Yeesshh_substitute
//   
//  #	  Name	                                Type	          Comments	
//  1	  substitute_id	                        smallint(6)			Substitute Id	
//  2	  substitute_name	                      varchar(512)	  Substitute Name	
//  3	  substitute_code	                      varchar(256)	  Substitute Code	
//  4	  substitute_type	                      varchar(1)	    Substitute Type D=Date, T=Time	
//  5	  substitute_format	                    varchar(256)	  Substitute Format	
//  6	  substitute_offset	                    varchar(256)	  Substitute Offset	
//  7	  substitute_status	                    varchar(1)	    Substitute Status A=Active S=Suspended	
//  8	  substitute_message	                  varchar(256)	  Substitute Message	
//  ********************************************************************************************************************* 
//        
                if ( $action == 2 )
            {
            $sqla   = "UPDATE Yeesshh_substitute 
 SET 
 substitute_name = '$name', 
 substitute_code = '$code', 
 substitute_type = '$type', 
 substitute_format = '$format', 
 substitute_offset = '$offset', 
 substitute_status = '$status',
 substitute_message = '$status_message'
 WHERE 
 substitute_id = '$substituteid';";
            $result = $connection->query( $sqla );
            //
            // also update any provider mapping records to show the status if it has been set to suspended
            //
            if ( $status == 'S' and $code != '' )
                {
//
//    Update the control record   Yeesshh_provider_control
//
//  #	  Name	                                Type	          Comments	
//  1	  provider_control_id	                  smallint(6)			Provider Id	
//  2	  provider_control_name	                varchar(512)	  Provider Mapping Name	
//  3	  provider_control_master_id	          smallint(6)			Provider ID	
//  4	  provider_control_id_name	            varchar(512)	  Provider Name	
//  5	  provider_control_feed	                int(2)			    Number of Feed Mapping Codes Used	
//  6	  provider_control_curl	                int(2)			    Number of Curl Steps Needed	
//  7	  provider_control_data	                varchar(1)	    Provider Data C=Csv J=Json X=Xml	
//  8	  provider_control_file	                int(2)			    Number of File Mappings Used	
//  9	  provider_control_frequency	          varchar(1)	    Provider Frequency H=Hourly D=Daily	
//  10	provider_control_status	              varchar(1)	    Provider Status A=Active S=Suspended	
//  11	provider_control_message	            varchar(256)	  Provider Control Message	
//  ********************************************************************************************************************* 
//
//     where details are found on Yeesshh_provider_feed_mapping
//
//  #	  Name	                                Type	          Comments	
//  1	  provider_feed_id                    	smallint(6)			Master Provider Id	
//  2	  provider_feed_map1	                  varchar(256)	  Mapping Identity 1	
//  3	  provider_feed_maptext1	              varchar(256)	  Mapping Text 1	
//  4	  provider_feed_map2	                  varchar(256)	  Mapping Identity 2	
//  5	  provider_feed_maptext2	              varchar(256)	  Mapping Text 2	
//  6	  provider_feed_map3	                  varchar(256)	  Mapping Identity 3	
//  7	  provider_feed_maptext3	              varchar(256)	  Mapping Text 3	
//  8	  provider_feed_map4	                  varchar(256)	  Mapping Identity 4	
//  9	  provider_feed_maptext4	              varchar(256)	  Mapping Text 4	
//  10	provider_feed_map5	                  varchar(256)	  Mapping Identity 5	
//  11	provider_feed_maptext5	              varchar(256)	  Mapping Text 5	
//  12	provider_feed_map6	                  varchar(256)	  Mapping Identity 6	
//  13	provider_feed_maptext6	              varchar(256)	  Mapping Text 6	
//  14	provider_feed_map7	                  varchar(256)	  Mapping Identity 7	
//  15	provider_feed_maptext7	              varchar(256)	  Mapping Text 7	
//  16	provider_feed_map8	                  varchar(256)	  Mapping Identity 8	
//  17	provider_feed_maptext8	              varchar(256)	  Mapping Text 8	
//  18	provider_feed_map9	                  varchar(256)	  Mapping Identity 9	
//  19	provider_feed_maptext9	              varchar(256)	  Mapping Text 9	
//  20	provider_feed_map10	                  varchar(256)	  Mapping Identity 10	
//  21	provider_feed_maptext10	              varchar(256)	  Mapping Text 10	
//  22	provider_feed_status	                varchar(1)	    Mapping Status A=Active S=Suspended	
//  23	provider_feed_message	                varchar(256)	  Mapping Message	
//  ********************************************************************************************************************* 
//
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Suspended'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext1            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Suspended'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext2            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Suspended'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptex3             =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Suspended'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext4            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Suspended'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext5            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Suspended'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptex6             =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Suspended'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext7            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Suspended'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext8            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Suspended'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext9            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Suspended'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext10           =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
                } //$status == 'S' and $code != ''
            $substituteid = -1;
            } //$action == 2
//
//    Update the  record   Yeesshh_substitute
//   
//  #	  Name	                                Type	          Comments	
//  1	  substitute_id	                        smallint(6)			Substitute Id	
//  2	  substitute_name	                      varchar(512)	  Substitute Name	
//  3	  substitute_code	                      varchar(256)	  Substitute Code	
//  4	  substitute_type	                      varchar(1)	    Substitute Type D=Date, T=Time	
//  5	  substitute_format	                    varchar(256)	  Substitute Format	
//  6	  substitute_offset	                    varchar(256)	  Substitute Offset	
//  7	  substitute_status	                    varchar(1)	    Substitute Status A=Active S=Suspended	
//  8	  substitute_message	                  varchar(256)	  Substitute Message	
//  ********************************************************************************************************************* 
//           
          if ( $action == 7 )
            {
            $sqla         = "DELETE FROM Yeesshh_substitute 
 WHERE 
 substitute_id = '$substituteid' 
 LIMIT 1;";
            $result       = $connection->query( $sqla );
//
//    Update the control record   Yeesshh_provider_control
//
//  #	  Name	                                Type	          Comments	
//  1	  provider_control_id	                  smallint(6)			Provider Id	
//  2	  provider_control_name	                varchar(512)	  Provider Mapping Name	
//  3	  provider_control_master_id	          smallint(6)			Provider ID	
//  4	  provider_control_id_name	            varchar(512)	  Provider Name	
//  5	  provider_control_feed	                int(2)			    Number of Feed Mapping Codes Used	
//  6	  provider_control_curl	                int(2)			    Number of Curl Steps Needed	
//  7	  provider_control_data	                varchar(1)	    Provider Data C=Csv J=Json X=Xml	
//  8	  provider_control_file	                int(2)			    Number of File Mappings Used	
//  9	  provider_control_frequency	          varchar(1)	    Provider Frequency H=Hourly D=Daily	
//  10	provider_control_status	              varchar(1)	    Provider Status A=Active S=Suspended	
//  11	provider_control_message	            varchar(256)	  Provider Control Message	
//  ********************************************************************************************************************* 
//
//     where details are found on Yeesshh_provider_feed_mapping
//
//  #	  Name	                                Type	          Comments	
//  1	  provider_feed_id                    	smallint(6)			Master Provider Id	
//  2	  provider_feed_map1	                  varchar(256)	  Mapping Identity 1	
//  3	  provider_feed_maptext1	              varchar(256)	  Mapping Text 1	
//  4	  provider_feed_map2	                  varchar(256)	  Mapping Identity 2	
//  5	  provider_feed_maptext2	              varchar(256)	  Mapping Text 2	
//  6	  provider_feed_map3	                  varchar(256)	  Mapping Identity 3	
//  7	  provider_feed_maptext3	              varchar(256)	  Mapping Text 3	
//  8	  provider_feed_map4	                  varchar(256)	  Mapping Identity 4	
//  9	  provider_feed_maptext4	              varchar(256)	  Mapping Text 4	
//  10	provider_feed_map5	                  varchar(256)	  Mapping Identity 5	
//  11	provider_feed_maptext5	              varchar(256)	  Mapping Text 5	
//  12	provider_feed_map6	                  varchar(256)	  Mapping Identity 6	
//  13	provider_feed_maptext6	              varchar(256)	  Mapping Text 6	
//  14	provider_feed_map7	                  varchar(256)	  Mapping Identity 7	
//  15	provider_feed_maptext7	              varchar(256)	  Mapping Text 7	
//  16	provider_feed_map8	                  varchar(256)	  Mapping Identity 8	
//  17	provider_feed_maptext8	              varchar(256)	  Mapping Text 8	
//  18	provider_feed_map9	                  varchar(256)	  Mapping Identity 9	
//  19	provider_feed_maptext9	              varchar(256)	  Mapping Text 9	
//  20	provider_feed_map10	                  varchar(256)	  Mapping Identity 10	
//  21	provider_feed_maptext10	              varchar(256)	  Mapping Text 10	
//  22	provider_feed_status	                varchar(1)	    Mapping Status A=Active S=Suspended	
//  23	provider_feed_message	                varchar(256)	  Mapping Message	
//  ********************************************************************************************************************* 
//
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Deleted'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext1            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Suspended'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext2            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Deleted'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptex3             =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Deleted'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext4            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Deleted'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext5            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Deleted'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptex6             =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Deleted'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext7            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Deleted'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext8            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Deleted'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext9            =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
          $sqla                             =       "UPDATE Yeesshh_provider_control,Yeesshh_provider_feed_mapping
          SET 
          provider_control_control_status   =       '$status', 
          provider_control_message          =       'Substitute Code is Deleted'
          WHERE 
          provider_control_id               =       '$substituteid'
          and 
          provider_feed_maptext10           =       '$code'
          ;";
          $result                           =       $connection->query( $sqla );
            $substituteid = -1;
            } //$action == 7
        } //isset( $_REQUEST[ 'action' ] )
    } //isset( $_REQUEST[ 'substituteid' ] )
else
    {
    $substituteid = -1;
    }
?>
<!doctype html>
<title>Yeesshh Maintain Mapping Substitution Fields</title>
</head>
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
    height: 80px; 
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
        <h1 style="font-size:30px">Maintain ETL Substitution Record</h1>
        <h3>VERSION 1.0</h3>
    </div>
</div>
<table id="yeesshh-table-outer">
  <tr>
     <td> 
        <table id="yeesshh-table-header">
          <tr>
            <th style="width:5%">Id</th>
            <th style="width:20%">Name</th>
            <th style="width:10%">Status</th> 
            <th style="width:55%">Status Message</th> 
            <th style="width:10%">Del</th> 
          </tr>
        </table>
     </td>
  </tr>
    <tr>
     <td>
         <div class="scroll-table">
         <table id="yeesshh-table-row">
<?php
$edit_name   = '';
$edit_code   = '';
$edit_type   = '';
$edit_format = '';
$edit_offset = '';
$edit_status = '';
//
// get all the records from the file
//
$sqla        = "SELECT * from Yeesshh_substitute ";
$sqla        = $sqla . "ORDER BY substitute_id desc";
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
        $id             = $row[ 'substitute_id' ];
        $name           = $row[ 'substitute_name' ];
        $code           = $row[ 'substitute_code' ];
        $type           = $row[ 'substitute_type' ];
        $format         = $row[ 'substitute_format' ];
        $offset         = $row[ 'substitute_offset' ];
        $status         = $row[ 'substitute_status' ];
        if($status == 'A'){
            $status = 'Active';
        }
        if($status == 'S'){
            $status = 'Suspended';
        }
        $status_message = $row[ 'substitute_message' ];
        if ( $substituteid == $id )
            {
            $edit_name   = $row[ 'substitute_name' ];
            $edit_code   = $row[ 'substitute_code' ];
            $edit_type   = $row[ 'substitute_type' ];
            $edit_format = $row[ 'substitute_format' ];
            $edit_offset = $row[ 'substitute_offset' ];
            $edit_status = $row[ 'substitute_status' ];
            } //$substituteid == $id
            
        echo "<tr>";
        echo '<td width="5%">'."<a href='Yeesshh_Update_Substitute.php?substituteid=$id='>$id</a></td>";
        echo '<td width="20%">'."$name</td>";
        echo '<td width="10%">'."$status</td>";
        echo '<td width="55%">'."$status_message</td>";
        echo '<td width="10%">'."<a href=Yeesshh_Update_Substitute.php?substituteid=$id&action=7' onclick=\"return confirm('Substitute $id is about to be deleted.')\">
 <img src=\"dropItem.png\" width=\"16\" height=\"16\" alt=\"del\" />
 </a></td>";
        echo "</tr>";
        } //$row = $result->fetch_assoc()
    } //$result->num_rows > 0
?>
                </table>  
             </div>
        </td>
    </tr>
</table> 
<div        class           ="div-form"> 
    <form   action          ="./Yeesshh_Update_Substitute.php" 
            method          ="post" 
    >
    <label  for             ="substituteid">Substitution Id:</label>
    <input  type            ="text" 
            id              ="substituteid" 
            name            ="substituteid" 
            placeholder     ="Substitution Id.. "
            value           ="<?php echo $substituteid; ?>" 
            maxlength       ="8" 
            class           ="readonly" 
    >
    <label  for             ="name">Substitute Name:</label>
    <input  type            ="text" 
            id              ="name" 
            name            ="name" 
            placeholder     ="Substitute Name .." 
            size            =64 
            class           ="required" 
            maxlength       ="64"                     
            value           ="<?php echo $edit_name;?>"
    >
    <label  for             ="code">Substitute Code:</label>
    <input  type            ="text" 
            id              ="code" 
            name            ="code" 
            placeholder     ="Substitute Code .." 
            size            =64 
            class           ="required" 
            maxlength       ="64"                     
            value           ="<?php echo $edit_code;?>"
    >
    <label  for             ="type">Substitute Type:</label>
    <select id              ="type" 
            name            ="type"
    >
                            <?php
                            if ( $edit_type == "D" ) {
                                echo '<option value="D" selected>Date</option>';
                            }
                            else {
                                echo '<option value="D">Date</option>';
                            }
                            if ( $edit_type == "T" ) {
                                echo '<option value="T" selected>Time</option>';
                            }
                            else {
                                echo '<option value="T">Time</option>';
                            }
                            ?> 
    </select>
    <label  for             ="format">Substitute Format: input PHP Style like Y-m-d.</label>
    <input  type            ="text" 
            id              ="format" 
            name            ="format" 
            placeholder     ="Format code .." 
            size            =64
            class           ="required" 
            maxlength       ="64"                     
            value           ="<?php echo $edit_format;?>"
    >
    <label  for             ="offset">Substitute Offset: input PHP Style like -1 days.</label>
    <input  type            ="text" 
            id              ="offset" 
            name            ="offset" 
            placeholder     ="Offset code .." 
            size            =64
            class           ="required" 
            maxlength       ="64"                     
            value           ="<?php echo $edit_offset;?>"
    >

    <label  for             ="status">Substitute Status:</label>
    <select id              ="status" 
            name            ="status"
    >
                            <?php
                            if ( $edit_status == "A" ) {
                                echo '<option value="A" selected>Active</option>';
                            }
                            else {
                                echo '<option value="A">Active</option>';
                            }
                            if ( $edit_status == "S" ) {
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
                            if ( $substituteid > 0 )
                                echo "2";
                            else
                            echo "1";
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