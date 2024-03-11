<?php session_start();
// ******************************************************************
// PHP script yeesshh_Provider_Menu.php
// This script is a menu of avaiable options 
// Client   Yeesshh
// Author   Leslie Jarrett  
// Version  1.0
// Date     26-09-2019  
// ****************************************************************** 
//
//  Initialise the connection to the database and check that it is operational 
//
 	$object_directory = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . DIRECTORY_SEPARATOR . "lib" . DIRECTORY_SEPARATOR  ;
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Yeesshh Provider Menu</title>
	<style>
	body {
		margin: 0;
		font-family: Arial, Helvetica, sans-serif;
	}
	.background-image {
		clear: both;
		padding: 0px;
		margin: 0px;
		background-image: url("yeessshh_bg.jpg");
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
	</style>
</head>
<div class="background-image">
   <div class="background-logo"> 
	</div>
	<div class="background-text">
		<h1 style="font-size:30px">ETL Provider System Menu </h1>
		<h3>VERSION 1.0</h3>
	</div>
</div>
<body>
<ul>
	<h4 style="color:black;">Maintain Master Data</h4>
	<li><a href="<?php echo $object_directory ?>Yeesshh_Update_Master.php">Maintain Master Provider Record</a></li>
	<li><a href="<?php echo $object_directory ?>Yeesshh_Update_Substitute.php">Maintain Substitution Record</a></li>
	<h4 style="color:black;">Maintain Mapping Data </h4>
	<li><a href="<?php echo $object_directory ?>Yeesshh_Update_Provider_Control.php">Maintain Provider Mapping Records</a></li>
	<li><a href="<?php echo $object_directory ?>Yeesshh_Provider_Mapping_Test.php">Test Provider Mapping</a></li>
	<h4 style="color:black;">Batch Processing Of Provider Feeds </h4>
	<li><a href="<?php echo $object_directory ?>Yeesshh_Manual_Batch_Process.php">Manually Run a Batch</a></li>	
	<li><a href="<?php echo $object_directory ?>Yeesshh_Manual_Batch_Override.php">Manually Run a Batch with Tolerance Override</a></li>	
	<h4 style="color:black;">Enquiry Selections </h4>
	<li><a href="<?php echo $object_directory ?>Yeesshh_Batch_Enquiry.php">General Batch Enquiry</a></li>
	<li><a href="<?php echo $object_directory ?>Yeesshh_Subid_Summary_Enquiry.php">SubId Summary Enquiry</a></li>
</ul>

</body>
</html>