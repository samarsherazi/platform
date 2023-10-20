<?
require_once 'config_migrationfile.php';

$pid = (int)$_REQUEST['pid'];
if($pid=='0'){ die(); }
$sid = (int)$_REQUEST['sid'];
if($sid=='0'){ die(); }
$dref = urldecode($_REQUEST['dref']);
$pref = $_SERVER['HTTP_REFERER'];
if($pref==''){ die(); }

$rand = str_replace(".","",$_SERVER['REMOTE_ADDR']);
$rand = $pid.$rand.$sid;
$rand = md5($rand);


$key = $_REQUEST['key'];
if($key!=$rand) { die(); }

$rnd = $_REQUEST['rnd'];
$randip = str_replace(".","",$_SERVER['REMOTE_ADDR']);
$vid = $randip;


$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `id`='$pid' AND `status`!='Banned'"));
if($p[id]==''){ die('<div align=center style="font-family:Arial;color:red;font-size:10pt;"><h1>Error!</h1><br>This publisher account has been terminated for violation of PopUnderTOTAL`s Terms of Service and Regulation</div>'); }

$s = mysql_fetch_assoc(mysql_query("SELECT * FROM `websites_migrate` WHERE `id`='$sid' AND `username`='$p[username]' AND `status`='Active' AND `fixed`!='0'"));
if($s[id]==''){ die('<div align=center style="font-family:Arial;color:red;font-size:10pt;"><h1>Error!</h1><br>This domain is not authorised to display PopUnderTOTAL fixed rates ads.</div>'); }

if(!(preg_match("/".$s[domain]."/i",$pref))){ $nocount='1'; }



if ( $_SERVER['HTTP_X_FORWARDED_FOR']
|| $_SERVER['HTTP_X_FORWARDED']
|| $_SERVER['HTTP_FORWARDED_FOR']
|| $_SERVER['HTTP_CLIENT_IP']
|| $_SERVER['HTTP_VIA']
|| in_array($_SERVER['REMOTE_PORT'], array(8080,80,6588,8000,3128,553,554))
|| @fsockopen($_SERVER['REMOTE_ADDR'], 80, $errno, $errstr, 1))
{		
		$ip=$_SERVER['REMOTE_ADDR'];
		$proxy = mysql_fetch_assoc(mysql_query("SELECT * FROM `views_proxy` WHERE `ip`='$ip' LIMIT 1"));
			if($proxy[id]==''){ 
				mysql_query("INSERT INTO `views_proxy` VALUES('','$ip','1','$sid')"); 
			} else { 
				mysql_query("UPDATE `views_proxy` SET `times`=`times`+'1' WHERE `ip`='$ip'"); 
			}
	     $nocount='1';
	     die();
}





$publisher = $pid;
$domain = $sid;
$country = $_SERVER['GEOIP_COUNTRY_CODE'];
if($country=='' || $country=='SX'){ die('<div align=center style="font-family:Arial;color:red;font-size:10pt;"><h1>Error!</h1><br>Unknown country.</div>'); }
if($country=='A1' || $country=='A2'){ $nocount='1'; }
$category = $s[category].';';
$browser = getBrowser().';';
$os = getOS().';';
$origin = getOrigin($dref,$s[domain]).';';
$key1 = $s[key1];
$key2 = $s[key2];
$key3 = $s[key3];
$key4 = $s[key4];
$key5 = $s[key5];
$ip = $_SERVER['REMOTE_ADDR'];


$views_today = mysql_fetch_assoc(mysql_query("SELECT * FROM `views_today_migrate` WHERE `ip`='$ip' LIMIT 1"));
if($views_today[times]>'50'){ die('<div align=center style="font-family:Arial;color:red;font-size:10pt;"><h1>Error!</h1><br>This IP address has been denied from viewing ads on PopUnderTOTAL.</div>'); }
	if($views_today[id]==''){ 
		mysql_query("INSERT INTO `views_today_migrate` VALUES('','$ip','1','$sid')"); 
		$querylimit = "LIMIT 2";
		$unic='1';
	} else { 
		mysql_query("UPDATE `views_today_migrate` SET `times`=`times`+'1' WHERE `ip`='$ip'"); 
		$querylimit = "LIMIT 2 OFFSET ".$views_today[times]."";
		$unic='0';
	}
if($querylimit==''){ header('location: '.$pref.''); die(); }

$wrand = rand(1,4);
if($wrand=='1'){ $url='http://cdn.adplxmd.com/adplexmedia/scripts/direct/direct.html?a=66191170&amp;serverdomain=ads.adplxmd.com&amp;size=800x600&amp;rt=popunder&amp;ci=10&amp;cb=[CACHEBUSTER]'; } else { $url='http://onclickads.net/afu.php?zoneid=312049'; }

$url = htmlspecialchars_decode($url);
$url = str_replace("[DOMAINID]","Domain-".$sid."",$url);

$bid = $s[fixed];
$bid = $bid/1000;
$cid='1';

if($cid!=''){
$stdate=date("Ymd");
$publisher = $pid;
$domain = $sid;
$country = $_SERVER['GEOIP_COUNTRY_CODE'];
$category = $s[category];
$browser = getBrowser();
$os = getOS();
$origin = getOrigin($dref,$s[domain]);


$advertiser = mysql_fetch_assoc(mysql_query("SELECT `id` FROM `users` WHERE `username`='$advertuser'"));
mysql_query("INSERT INTO `views_check_migrate` VALUES('','$ip','$country','$p[username]','$s[domain]','$pref','$dref')");
mysql_query("DELETE FROM `views_check_migrate` WHERE id NOT IN ( SELECT id FROM ( SELECT id FROM `views_check_migrate` ORDER BY id DESC LIMIT 500 ) foo )") or die('eroare delete');

$urand = rand(1,5);
if($nocount!='1' && $urand!='1'){
mysql_query("INSERT INTO `views` VALUES('','$stdate','$pid','1','$sid','1','$country','$category','$browser','$os','$origin','$bid','0')");
mysql_query("UPDATE `users` SET `pending_money`=`pending_money`+'$bid' WHERE `id`='$pid'");
} else {
mysql_query("INSERT INTO `views` VALUES('','$stdate','$pid','1','$sid','1','$country','$category','$browser','$os','$origin','$bid','2')");
}

mysql_query("INSERT INTO `views_campaigns` VALUES('','$ip','1') LIMIT 1");


header('location: '.$url.'');
} else {
$url = 'http://onclickads.net/afu.php?zoneid=312049&var=[DOMAINID]';
$url = str_replace("[DOMAINID]","Domain-".$sid."",$url);
header('location: '.$url.'');
}

?>