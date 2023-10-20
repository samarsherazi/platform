<?

//hacking to support conversions here due to some postback url's which were sent wrong
if(stripos($_SERVER["REQUEST_URI"], "/conversion/") !== false){
	require_once '../conversion_migrationfile.php';
	die;
}

if(!isset($_COOKIE['PuTlogged'])) {
    header ("Location: login_migrationfile.php");
}else{
	header ("Location: account_migrationfile.php");
}
		
die();

?>