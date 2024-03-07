<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Delete_Old_Files.php
// This script is for Deleting files that have been downloaded from
// remote feeds that are older than 21 days.
// Also any reports that are older than 21 days 
// Any test mappings that are older than 21 days   
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 14-11-2019
// ******************************************************************
//
// Initialise the connection to the database and check that it is operational
//
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
$working_directory = __DIR__.DIRECTORY_SEPARATOR;

chdir($working_directory);
//
// function delete older than 
// * $dir String whhere the files are
// * $max_age Int in seconds
// * return String[] the list of deleted files
// 
function delete_older_than($dir, $max_age) {
  $list = array();
  
  $limit = time() - $max_age;


  $dir = realpath($dir);

  if (!is_dir($dir)) {
    return;
  }

  $dh = opendir($dir);

  if ($dh === false) {
    return;
  }
  
  while (($file = readdir($dh)) !== false) {
    $file = $dir . '/' . $file;

    if (!is_file($file)) {
      continue;
    }
    
    if (filemtime($file) < $limit) {
      $list[] = $file;
      unlink($file);
    }
    
  }
  closedir($dh);
  return $list;
}
// 
// set up the variable for 21 days in seconds 
//
   $period = 3600*24*14;
//
// set up the remote feed downloads directory 
//
   $process_folder = "yeesshh_Batch_Downloads";
//
// Delete the files if they are older than 21 days 
//
   $deleted = delete_older_than($process_folder, $period);
//
// set up the remote feed downloads directory 
//
   $process_folder = "yeesshh_Mapping_Tests";
//
// Delete the files if they are older than 21 days 
//
   $deleted = delete_older_than($process_folder, $period);
//
// set up the reports directory 
//
   $process_folder = "reports";
//
// Delete the files if they are older than 21 days 
//
   $deleted = delete_older_than($process_folder, $period);
?>