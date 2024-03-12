<?php
//
// Function tolerance to evaluate a total with a counter to get the average value
// also it will provide a value for 50% less than the average and 50% above the average 
// after doing this it will take the third value and evaluate against the tolerance values and return 
// a value of  0 = passed , 1 = less than lower value and 2 = greater than upper value 
// the data is returned in an array with the following data 
// Key                       Value 
// New_Base 				 The new Base Value 
// New_Count				 The new Count Value 
// Average                   The Average Value 
// Lower                     The Lower Value
// Upper                     The Upper Value 
// Error                     The Error Value 
// New_Base , New_Count , Average, Lower and Upper are only set if Error = 0
	function tolerance_check($basetotal,$basecount,$basecheck,$override){
	$tolerance = array();
	$new_base = 0;
	$new_count = 0;
	$average = 0;
	$lower = 0;
	$upper = 0;
	$error = 0;
	if($override == 'N'){
	if($basetotal > 0){
	$average = $basetotal / $basecount;
	$lower = $average / 2 ;
	$upper = $average + $lower;
	if ($basecheck < $lower){
		$error = 1;
	}
	if ($basecheck > $upper){
		$error = 2;
	if ($error != 0 ){
	$new_base = 0;
	$new_count = 0;
	$average = 0;
	$lower = 0;
	$upper = 0;		
	}
	}	
	if ($error == 0 ){
		$new_base = $basetotal + $basecheck;
		$new_count = $basecount + 1;
		$average = $new_base / $new_count;
		$lower = $average / 2 ;;
		$upper = $average + $lower;
	}
	}
	if($basetotal == 0){
		$new_base = $basetotal + $basecheck;
		$new_count = 1;
		$average = $new_base / $new_count;
		$lower = $average / 2 ;;
		$upper = $average + $lower;
	}	
	}
	if($override == 'Y'){
	$new_base = $basetotal + $basecheck;
	$new_count = $basecount + 1;
	$average = $new_base / $new_count;
	$lower = $average / 2 ;;
	$upper = $average + $lower;
	
	}
	$tolerance ['NewBase']  = $new_base;
	$tolerance ['NewCount'] = $new_count;	
	$tolerance ['Average']  = $average;
	$tolerance ['Lower']    = $lower;
	$tolerance ['Upper']    = $upper;		
	$tolerance ['Error']    = $error;
	return $tolerance;
	}
// 
//  call the tolerance check 
//  
	$tolerancedata = tolerance_check('123.044411','1','114.938461','N');
//	123.044411][1][114.938461][N]Net Revenue tolerance 2
// 
//  check for an error 
// 
	$toleranceerror = $tolerancedata['Error'];
// 
//  if no error unpack the new values 

	$z1 = $tolerancedata['NewBase'];
	$z2 = $tolerancedata['NewCount'];
	$z3 = $tolerancedata['Average'];
	$z4 = $tolerancedata['Lower'];
	$z5 = $tolerancedata['Upper'];
	echo $z1.$z2,$z3.$z4.$z5;
?>