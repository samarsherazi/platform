<?php 
error_reporting(E_ERROR | E_PARSE);
require __DIR__ . '/vendor/autoload.php';
require 'function.php';
$client = new Google_Client();
$client->setApplicationName('Google Sheets API PHP Quickstart');
$client->setScopes(Google_Service_Sheets::SPREADSHEETS);
$client->setAuthConfig('credentials.json');
$client->setAccessType('offline');
//// get the all domains in the sheet ///
$limitDomain = 1; 
$limitDomain = $_GET['limit']; 
$i=0;
$getrecords = SheetDetails_get($client);
/*echo "<pre>";
print_r($getrecords);
exit;*/
$domainarray = array();
if ($getrecords != 0 ){
	foreach($getrecords as $key=>$record){
echo "<br> i: $i";
		if($i < $limitDomain){
			/// for sheet 1 ///
		    if(isset($record[5]) && $record[5] == '0' && isset($record[1]) && $record[1] != ""){

		    //// for the sheet2 and sheet 3 ///	
		      //if(isset($record[4]) && $record[4] == '0' && isset($record[1]) && $record[1] != ""){	

		    	$domainarray[$i]['id'] = $record[0];
		      	$domainarray[$i]['name'] = $record[1];


		      	/// forsheet 1 //
		      	$domainarray[$i]['status'] = $record[5];

		      	//for sheet 2 and sheet 3 
		      	//$domainarray[$i]['status'] = $record[4];

		     	$i++;
		    }/*else{
		      	echo "Excel has some missing enteries , which are required";
		      
		    }*/
	    }  
	}
}else{
   echo "No record exists";
   exit;
}

/*echo "<pre>";
print_r($domainarray);
exit;*/

//////////////// send the api request ///////////
if(!empty($domainarray)){
	foreach($domainarray as $key=>$domain){
	    $domianname = $domain['name'];
	    //$bidmoney = $domain['bidmoney'];
	    //$blindmoney = $domain['blindmoney'];
	    $rowID = $domain['id'];
	    if(isset($domianname)){
	    	/// send to the api //
	    	$dataarray = array(
	    						"bidAmount" => '0.15',//$bidmoney,
	    						"blindAmount" => '0.85'//$blindmoney
	    					);

	    	$domainresult = purchaseDomainApi($domianname,$dataarray);
	   
	    	if($domainresult){
	    		//// update the google sheet //
	    		$response ="Bid Successfully on".date('d/m/y');
	    		if($domainresult->code){
	    			$response = $domainresult->message;
	    		}
	    			
				updateSheet($client,$response,$rowID);
	    	}
	    }
	}
}else{
	echo "No new row for Domain purchase";
}











/* //https://docs.google.com/document/d/1yLXKf86epwT43zmy2oFhEzj6PjWImf3D2_kNNmXxPDw/edit?pli=1 */
?>