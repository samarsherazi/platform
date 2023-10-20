<?
require_once 'config.php';

$pid = (int)$_REQUEST['pid'];
if($pid=='0'){ die(); }
$sid = (int)$_REQUEST['sid'];
if($sid=='0'){ die(); }
$dref = urldecode($_REQUEST['dref']);
$pref = $_SERVER['HTTP_REFERER'];
$ip=$_SERVER['REMOTE_ADDR'];

$rand = str_replace(".","",$_SERVER['REMOTE_ADDR']);
$rand = $pid.$rand.$sid;
$rand = md5($rand);
$todaydate = date("Ymd");



$rnd = $_REQUEST['rnd'];
$randip = str_replace(".","",$_SERVER['REMOTE_ADDR']);
$vid = $randip;




$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `id`='$pid' AND `status`!='Banned'"));

$s = mysql_fetch_assoc(mysql_query("SELECT * FROM `websites` WHERE `id`='$sid' AND `username`='$p[username]' AND `status`='Active'"));


$longip = ip2long($ip);
$testbot = mysql_num_rows(mysql_query("SELECT `id` FROM `blockedip` WHERE '$longip' BETWEEN `ip_min` AND `ip_max`"));
if($testbot>'0'){ 
mysql_query("INSERT INTO `blockedip_pub` VALUES('','$sid','1') ON DUPLICATE KEY UPDATE `imp`=`imp`+'1'");
$allowedfr='yes';
$nocount = '1';
}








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
}

if($s[allow_adult]=='0'){ 
$adult_query_publisher = " `adult_content`='0' AND ";
} 
if($s[category]=='1'){ 
$adult_query_advertiser = " `allow_adult`='1' AND ";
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

$querykey = " AND (`keyword`='' OR `keyword` LIKE '%".$key1."%' OR `keyword` LIKE '%".$key2."%' OR `keyword` LIKE '%".$key3."%' OR `keyword` LIKE '%".$key4."%' OR `keyword` LIKE '%".$key5."%') ";

$views_today = mysql_fetch_assoc(mysql_query("SELECT * FROM `views_today` WHERE `ip`='$ip' LIMIT 1"));


	if($views_today[times]>'100'){ die('<div align=center style="font-family:Arial;color:red;font-size:10pt;"><h1>Error!</h1><br>Maximum limit of ads per day for this IP address has been reached.</div>'); }


	if($views_today[id]==''){ 
		mysql_query("INSERT INTO `views_today` VALUES('','$ip','1','$sid')"); 
		$querylimit = "LIMIT 2";
		$unic='1';
	} else { 
		mysql_query("UPDATE `views_today` SET `times`=`times`+'1' WHERE `ip`='$ip'"); 
		$querylimit = "LIMIT 2 OFFSET ".$views_today[times]."";
		$unic='0';
	}

if($nocount=='1'){ $extraverificare = " `allowed`!='no' AND "; } else { $extraverificare = ""; }

$query = "SELECT * FROM `campaigns` p1 WHERE 
".$extraverificare." 
".$adult_query_publisher." 
".$adult_query_advertiser." 
(`allowed`='".$allowedfr."' OR `allowed`='') AND 
`status`='Active' AND 
`cpm`>'0.20' AND 
`budget`>(`cpm`/1000) AND 
`username`!='$p[username]' AND 
(`today_spent`<`daily_limit` OR `daily_limit`='0' ) AND 
`blocked` NOT LIKE '%".$sid.";%' AND 
(`domain_targeted` LIKE '%Domain-".$s[id].";%' OR `domain_targeted`='') AND 
(`country` LIKE '%".$country."%' OR `country`='all') AND 
(`category` LIKE '%".$category."%' OR `category`='0') AND 
(`browser` LIKE '%".$browser."%' OR `browser`='0') AND 
(`os` LIKE '%".$os."%' OR `os`='0') AND 
(`origin` LIKE '%".$origin."%' OR `origin`='0') 
".$querykey." 
AND `id` NOT IN ( SELECT `campaign` FROM `views_campaigns` p2 WHERE `ip`='$ip' AND `campaign`=p1.id ) 
ORDER BY `cpm` DESC, `imp` ASC 
".$querylimit."
";

print_r($query);
die();
$result = mysql_query($query);

$cid = mysql_result($result,0,"id");
$advertuser = mysql_result($result,0,"username");
$url = htmlspecialchars_decode(mysql_result($result,0,"url"),ENT_QUOTES);
$cbid = mysql_result($result,0,"cpm");
$nextbid = mysql_result($result,1,"cpm");
$nextcid = mysql_result($result,1,"id");
$url = htmlspecialchars_decode($url);
$url = str_replace("[DOMAINID]","Domain-".$sid."",$url);



$uccountry = mysql_result($result,0,"country");
$uccategory = mysql_result($result,0,"category");
$ucbrowser = mysql_result($result,0,"browser");
$ucos = mysql_result($result,0,"os");
$ucorigin = mysql_result($result,0,"origin");
$uckeyword = mysql_result($result,0,"keyword");

$minbid = '0';
if($advertuser!='tgves'){
$minbid = '0.10';
if($uccountry!='all' && $uccountry!=''){ $minbid = $minbid + '0.50'; }
if($uccategory!='0' && $uccategory!=''){ $minbid = $minbid + '0.40'; }
if($ucbrowser!='0' && $ucbrowser!=''){ $minbid = $minbid + '0.20'; }
if($ucos!='0' && $ucos!=''){ $minbid = $minbid + '0.20'; }
if($ucorigin!='0' && $ucorigin!=''){ $minbid = $minbid + '0.50'; }
if($uckeyword!=''){ $minbid = $minbid + '2'; }
}



if($nextbid!=''){
	if($nextbid>$minbid && $nextbid<$cbid){ $diferenta = number_format((( $cbid - $nextbid ) / 2),2);  $bid = $nextbid + $diferenta; }
	else if($nextbid>=$minbid && $nextbid==$cbid){ $bid = $cbid; }
	else if($nextbid<$minbid && $nextbid<=$cbid){ $bid = $minbid; }
	else { $bid=$minbid; }
} else {
$bid=$minbid;
}
if($advertuser=='tgves'){ $bid=$cbid; }

mysql_query("UPDATE `websites` SET `imp`=`imp`+'1' WHERE `id`='$sid'");
mysql_query("INSERT INTO `views_track` VALUES('','$sid','$country','1') ON DUPLICATE KEY UPDATE `imp`=`imp`+'1'");

$bid = $bid/1000;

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
mysql_query("INSERT INTO `views_check` VALUES('','$ip','$country','$p[username]','$s[domain]','$pref','$dref')");
//mysql_query("DELETE FROM `views_check` WHERE id NOT IN ( SELECT id FROM ( SELECT id FROM `views_check` ORDER BY id DESC LIMIT 500 ) foo )") or die('eroare delete');

$urand = rand(1,10); if($urand=='11'){ $nocount='1'; }
if($nocount!='1'){

//modificare biduri pt aia care trimit aiurea
$finalbid = $bid*0.9;
$finalbid = $finalbid * ($s[rate]+0.2); 
mysql_query("UPDATE `users` SET `pending_money`=`pending_money`+'$finalbid' WHERE `id`='$pid'");
mysql_query("INSERT INTO `views` VALUES('','$stdate','$pid','$advertiser[id]','$sid','$cid','$country','$category','$browser','$os','$origin','$finalbid','0')");
mysql_query("INSERT INTO `views_advertiser` VALUES('','$stdate','$pid','$advertiser[id]','$sid','$cid','$country','$category','$browser','$os','$origin','$bid','0')");

} else {
$halfbid = $bid/4;
if($advertiser[id]!='1'){
mysql_query("UPDATE `users` SET `money`=`money`+'$halfbid' WHERE `id`='$advertiser[id]'");
}
mysql_query("INSERT INTO `views` VALUES('','$stdate','$pid','$advertiser[id]','$sid','$cid','$country','$category','$browser','$os','$origin','$bid','2')");
mysql_query("INSERT INTO `views_advertiser` VALUES('','$stdate','$pid','$advertiser[id]','$sid','$cid','$country','$category','$browser','$os','$origin','$bid','2')");
}

mysql_query("UPDATE `campaigns` SET `budget`=`budget`-'$bid', `imp`=`imp`+'1', `today_spent`=`today_spent`+'$bid' WHERE `id`='$cid'");
mysql_query("INSERT INTO `views_campaigns` VALUES('','$ip','$cid') LIMIT 1");

} else {

$backup = mysql_query("SELECT * FROM `campaigns` WHERE `username`='tgves' AND (`country` LIKE '%$country%' OR `country`='all') AND `allowed`!='no' AND `cpm`>'0.09' AND `budget`>'1000' AND `status`='Active' ORDER BY `cpm` DESC");
$numbackup = mysql_num_rows($backup);
$backupop = $views_today[times] % $numbackup;

$url = htmlspecialchars_decode(mysql_result($backup,$backupop,"url"),ENT_QUOTES);
$backupid = mysql_result($backup,$backupop,"id");
mysql_query("UPDATE `campaigns` SET `imp`=`imp`+'1' WHERE `id`='$backupid'");


if($url==''){ $url = 'http://onclickads.net/afu.php?zoneid=312049&var=[DOMAINID]'; }

//if($views_today[times] % 3 == '0'){ $url = 'http://www.xl415.com/apu.php?n=&zoneid=13110&cb=INSERT_RANDOM_NUMBER_HERE&popunder=1&direct=1'; }
//else if($views_today[times] % 3 == '1'){ $url = 'http://onclickads.net/afu.php?zoneid=312049&var=[DOMAINID]'; }
//else if($views_today[times] % 3 == '2'){ $url = 'http://863c4c0c521.se/?placement=401651&redirect'; }
//else { $url = 'http://onclickads.net/afu.php?zoneid=531542&var=[DOMAINID]'; }

$todaydate = date("Ymd");
$url = str_replace("http://onclickads.net/afu.php?zoneid=312049&var=[DOMAINID]","http://onclickads.net/afu.php?zoneid=531542&var=[DOMAINID]",$url);
$url = str_replace("[DOMAINID]","Subid-".$sid."",$url);
}

?>

<!-- Start Alexa Certify Javascript -->
<script type="text/javascript">
_atrk_opts = { atrk_acct:"Kuiam1agbiF2uG", domain:"popundertotal.com",dynamic: true};
(function() { var as = document.createElement('script'); as.type = 'text/javascript'; as.async = true; as.src = "https://d31qbv1cthcecs.cloudfront.net/atrk.js"; var s = document.getElementsByTagName('script')[0];s.parentNode.insertBefore(as, s); })();
</script>
<noscript><img src="https://d5nxst8fruw4z.cloudfront.net/atrk.gif?account=Kuiam1agbiF2uG" style="display:none" height="1" width="1" alt="" /></noscript>
<!-- End Alexa Certify Javascript -->

<script>
setTimeout(function(){ window.location='<?=$url;?>'; },200);
</script>