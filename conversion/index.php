<?

//hacking to support conversions here due to some postback url's which were sent wrong
if(stripos($_SERVER["REQUEST_URI"], "/conversion/") !== false){
	require_once '../conversion.php';
	die;
}

if(!isset($_COOKIE['PuTlogged'])) {
    header ("Location: login.php");
}else{
	header ("Location: account.php");
}
		
die();

?>