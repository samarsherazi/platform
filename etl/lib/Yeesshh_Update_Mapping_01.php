<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Update_Mapping_01.php
// This script is for maintaining  
// [CODE 01] Number of Feed Mapping Lines Needed 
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
//  2	provider_mapping_category	                  smallint(6)		  Mapping Category	
//  3	provider_mapping_line	                      smallint(6)		  Mapping Line	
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
<title>Yeesshh Maintain Provider Mapping Code 01 Record</title>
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
        <h1 style="font-size:30px">Maintain ETL [CODE 01] Feed Mapping Details </h1>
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
        echo '<td width="5%">'."<a href='Yeesshh_Update_Mapping_01.php?provider_master_id=$provider_master_id &provider_mapping_category=$provider_mapping_category&provider_mapping_line=$provider_mapping_line'>$provider_mapping_line</a></td>";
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
</table>  
    </tr>
 <div        class           ="div-form"> 
    <form   action          ="./Yeesshh_Update_Mapping_01.php" 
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
    <input  type            ="text" 
            id              ="provider_mapping_text" 
            name            ="provider_mapping_text" 
            placeholder     ="Mapping code .." 
            size            ="256" 
            class           ="required" 
            maxlength       ="256"                   
            value           ="<?php echo $edit_provider_mapping_text;?>"
    >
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