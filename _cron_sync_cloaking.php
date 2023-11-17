<?
error_reporting(e_all);
date_default_timezone_set('America/Los_Angeles');

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");
$str_error = "";

//we are autoapproving all campaigns which are currently pending and the advertiser is set to auto_approve_campaigns to TRUE
//since the campaign was never live it is being set tu Paused
$sql = "select username, auto_cloaker from users where usertype = 'advertiser';";

$viewsDataRows = mysql_query($sql);

while($eachRow=mysql_fetch_assoc($viewsDataRows)){
	$sql = "update campaigns set cloaking = '".$eachRow["auto_cloaker"]."' where username = '".$eachRow["username"]."' AND cloaking <> '".$eachRow["auto_cloaker"]."' ;";

	if (!$result=mysql_query($sql,$link)){
		$str_error.= "Error synching cloaking campaigns: " . mysql_error($link)."\n";
	}	
}

echo "k $str_error";
?>