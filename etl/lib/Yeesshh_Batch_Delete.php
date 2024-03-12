<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Batch_Delete.php
// This script is for Deleting a Batch 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 25-09-2019
// ******************************************************************
//
// Initialise the connection to the database and check that it is operational
//
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//
if ( isset( $_GET[ "batch_header_id" ] ) ) {
      $batch_header_id = $_GET[ "batch_header_id" ];
    } //isset( $_GET[ "batch_header_id" ] )
//
if ( isset( $_POST[ "batch_header_id" ] ) ) {
      $batch_header_id = $_POST[ "batch_header_id" ];
    } //isset( $_GET[ "batch_header_id" ] )
?>
 <!doctype html>
 <title>Yeesshh Provider Batch Deletion </title>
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
        <h1 style="font-size:30px">Deletion of ETL Provider Batch </h1>
        <h3>VERSION 1.0</h3>
    </div>
</div>
<?php
if ( $batch_header_id == '' )
    {
?> 
    <form   action      3    ="<?php
                            echo $menu;
                            ?>" 
            method          ="post" 
     > 
     <input type            ="submit" 
            value           ="Return to Menu " 
     > 
<table id="yeesshh-table">
 <tr>
 <td>No Batch Selected </td>
 </tr>
 </table>
 </form>
<?php
  } 
if ( $batch_header_id != '' ) 
   {
?>
<table id="yeesshh-table-outer">
  <tr>
    <td> 
      <table id="yeesshh-table-header">
        <tr>
        <th style="width:5%">Step Code</th>
        <th style="width:15%">Step Name</th>
        <th style="width:80%">Message</th> 
        </tr>
      </table>
    </td>
  </tr>
   <tr>
    <td>
       <div class="scroll-table">
      <table id="yeesshh-table-row">
<?php
$batch_code    = " 00 ";
$batch_step    = "Batch Deletion ";
$batch_message = "Delete Batch Details ";
  echo "<tr>";
  echo '<td width="5%">'.$batch_code.'</td>';
  echo '<td width="15%">'.$batch_step.'</td>';
  echo '<td width="80%">'.$batch_message.'</td>';
  echo "</tr>";      
//
// remove the batch lines 
//
$self = $_SERVER[ 'PHP_SELF' ];
$sqla  = "DELETE FROM Yeesshh_batch_detail " ;
$sqla  = $sqla . "WHERE batch_detail_id ='$batch_header_id' ";
$result = $connection->query( $sqla );
$batch_code    = " 00 ";
$batch_step    = "Batch Deletion ";
$batch_message = "Delete Batch Header ";
  echo "<tr>";
  echo '<td width="5%">'.$batch_code.'</td>';
  echo '<td width="15%">'.$batch_step.'</td>';
  echo '<td width="80%">'.$batch_message.'</td>';
  echo "</tr>";  
//
// remove the batch header  
//
$self = $_SERVER[ 'PHP_SELF' ];
$sqla  = "DELETE FROM Yeesshh_batch_header " ;
$sqla  = $sqla . "WHERE batch_header_id ='$batch_header_id' ";
$result = $connection->query( $sqla );
$batch_code    = " 00 ";
$batch_step    = "Batch Deletion ";
$batch_message = "Batch has been deleted ";
  echo "<tr>";
  echo '<td width="5%">'.$batch_code.'</td>';
  echo '<td width="15%">'.$batch_step.'</td>';
  echo '<td width="80%">'.$batch_message.'</td>';
  echo "</tr>";
?>
                 </table>  
             </div>
        </td>
    </tr>
</table>
<div        class           ="div-form"> 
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
<?php
}
?>
