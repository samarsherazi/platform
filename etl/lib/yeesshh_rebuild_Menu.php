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
	<title>Yeesshh Rebuild Menu</title>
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
		<h1 style="font-size:30px">ETL Rebuild Underpay Data </h1>
		<h3>VERSION 1.0</h3>
	</div>
</div>
<body>
<ul>
	<h4 style="color:black;">STEP ONE BATCHES </h4>
	<li><a href="<?php echo $object_directory ?>rebuild_01.php">Create the Database</a></li>
	<li><a href="<?php echo $object_directory ?>rebuild_02.php">Create New Records</a></li>
	<li><a href="<?php echo $object_directory ?>rebuild_03.php">`Add Batch Headers</a></li>
	<h4 style="color:black;">STEP TWO TOLERANCE </h4>
	<li><a href="<?php echo $object_directory ?>rebuild_04.php">Add Tolerances</a></li>
	<h4 style="color:black;">STEP THREE MASTER DATA </h4>
	<li><a href="<?php echo $object_directory ?>rebuild_05.php">Add Master Data</a></li>
	<li><a href="<?php echo $object_directory ?>rebuild_06.php">Total Master Data</a></li>
	<h4 style="color:black;">STEP FOUR UNDERPAY DATA </h4>
	<li><a href="<?php echo $object_directory ?>rebuild_07.php">Calculate Underpay</a></li>
	<li><a href="<?php echo $object_directory ?>rebuild_08.php">Calculate Estimated</a></li>
	<h4 style="color:black;">STEP FIVE TIDY UP and LOAD </h4>
	<li><a href="<?php echo $object_directory ?>rebuild_09.php">Tidy Rebuild data </a></li>
	<li><a href="<?php echo $object_directory ?>rebuild_10.php">Create History</a></li>
	<li><a href="<?php echo $object_directory ?>rebuild_50.php">Update Live</a></li>
	<h4 style="color:black;">STEP SiX TEST REPORT </h4>
	<li><a href="<?php echo $object_directory ?>Yeesshh_Underpay_Report.php">Report </a></li>
	<li><a href="<?php echo $object_directory ?>Yeesshh_Underpay_Report_Email.php">Email</a></li>
	<h4 style="color:black;">TEST HOUSKEEPING RUN UPDATE LIVE AGAIN AFTER </h4>
	<li><a href="<?php echo $object_directory ?>testhouse.php">Housekeeping Test  </a></li>
	<li><a href="<?php echo $object_directory ?>rebuild_50.php">Update Live</a></li></ul>

</body>
</html>