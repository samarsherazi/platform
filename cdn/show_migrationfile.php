<?
require_once 'config_migrationfile.php';

$pid = (int)$_REQUEST['pid'];
if($pid=='0'){ die(); }
$sid = (int)$_REQUEST['sid'];
if($sid=='0'){ die(); }
$dref = urldecode($_REQUEST['dref']);
$pref = $_SERVER['HTTP_REFERER'];
if($pref==''){ die(); }
$ip=$_SERVER['REMOTE_ADDR'];

$rand = str_replace(".","",$_SERVER['REMOTE_ADDR']);
$rand = $pid.$rand.$sid;
$rand = md5($rand);
$todaydate = date("Ymd");


$key = $_REQUEST['key'];
if($key!=$rand) { die(); }

$rnd = $_REQUEST['rnd'];
$randip = str_replace(".","",$_SERVER['REMOTE_ADDR']);
$vid = $randip;




$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `id`='$pid' AND `status`!='Banned'"));
if($p[id]==''){ die('<div align=center style="font-family:Arial;color:red;font-size:10pt;"><h1>Error!</h1><br>This publisher account has been terminated for violation of PopUnderTOTAL`s Terms of Service and Regulation</div>'); }
if($p[ip]==$ip){ die('<html><body style="background-image:url(http://popundertotal.com/images/accbg.jpg);background-position:left top;background-repeat:no-repeat;background-color:#f2f2f2;"><table cellpadding=0 cellspacing=0 border=0 style="position:fixed;top:20%;left:20%;width:60%;border-radius:5px;overflow:hidden;font-family:Arial;font-size:10pt;"><tr><td style="background-image:url(http://popundertotal.com/images/bottom-shape1.png);background-position:center top; background-size:cover;height:50px;"></td></tr><tr><td style="padding:50px 20px 50px 20px;text-align:center;background:#fff;"><h1>This is an example pop-under from PopUnderTOTAL</h1><p>Based on the records stored in our database it appears that you are a publisher of PopUnderTOTAL. In order to protect our advertisers, we at PopUnderTOTAL do not show real ads to our publishers.</p><br><p>Want to learn more about pop-under advertising?<br>Visit our <a href="http://popundertotal.com/blog.php">blog</a>, or check our <a href="http://popundertotal.com/insights.php">insights</a></p></td></tr><tr><td style="background-image:url(http://popundertotal.com/images/top-shape1.png);background-position:center top; background-size:cover;height:50px;"></td></tr></table></body></html>'); }

$s = mysql_fetch_assoc(mysql_query("SELECT * FROM `websites_migrate` WHERE `id`='$sid' AND `username`='$p[username]' AND `status`='Active'"));
if($s[limit]==''){ die('<div align=center style="font-family:Arial;color:red;font-size:10pt;"><h1>Error!</h1><br>This domain is not authorised to display PopUnderTOTAL ads.</div>'); }
$slimit = (int)$s[limit];

$longip = ip2long($ip);
$testbot = mysql_num_rows(mysql_query("SELECT `id` FROM `blockedip_migrate` WHERE '$longip' BETWEEN `ip_min` AND `ip_max`"));
if($testbot>'0'){ 
mysql_query("INSERT INTO `blockedip_pub` VALUES('','$sid','1') ON DUPLICATE KEY UPDATE `imp`=`imp`+'1'");
$allowedfr='yes';
$nocount = '1';
die();
}








if($s[bypass]=='0'){
	if(!(preg_match("/".$s[domain]."/i",$pref))){ $nocount='1'; }
}





if ( $_SERVER['HTTP_X_FORWARDED_FOR']
|| $_SERVER['HTTP_X_FORWARDED']
|| $_SERVER['HTTP_FORWARDED_FOR']
|| $_SERVER['HTTP_CLIENT_IP']
|| $_SERVER['HTTP_VIA']
|| in_array($_SERVER['REMOTE_PORT'], array(8080,80,6588,8000,3128,553,554,45554))
|| @fsockopen($_SERVER['REMOTE_ADDR'], 80, $errno, $errstr, 1))
{		
		$ip=$_SERVER['REMOTE_ADDR'];
		mysql_query("INSERT INTO `views_proxy` VALUES('','$ip','1','$sid') ON DUPLICATE KEY UPDATE `times`=`times`+'1'"); 
     	$nocount='1';
}

if($s[allow_adult]=='0'){ 
$adult_query_publisher = " `adult_content`='0' AND ";
} else {
$adult_query_publisher = "";
}
if($s[category]=='1'){ 
$adult_query_advertiser = " `allow_adult`='1' AND ";
} else {
$adult_query_advertiser = "";
}



$publisher = $pid;
$domain = $sid;
$country = $_SERVER['GEOIP_COUNTRY_CODE'];
if($country=='' || $country=='SX'){ die('<div align=center style="font-family:Arial;color:red;font-size:10pt;"><h1>Error!</h1><br>Unknown country.</div>'); }
if($country=='A1' || $country=='A2'){ $nocount='1'; }
if(preg_match("/".$country.";/i",$s[cc_blocked])){ die(); }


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



//$querykey = " AND (`keyword`='' OR `keyword` LIKE '%".$key1."%' OR `keyword` LIKE '%".$key2."%' OR `keyword` LIKE '%".$key3."%' OR `keyword` LIKE '%".$key4."%' OR `keyword` LIKE '%".$key5."%') ";


$views_today = mysql_fetch_assoc(mysql_query("SELECT * FROM `views_today_migrate` WHERE `ip`='$ip'"));


	$slimit = (int)$s[limit];
	if($views_today[times] >= $slimit){ exit(); die(); }

	if($views_today[id]==''){ 
		mysql_query("INSERT INTO `views_today_migrate` VALUES('','$ip','1','$sid')"); 
		$querylimit = "LIMIT 2";
		$unic='1';
	} else { 
		mysql_query("UPDATE `views_today_migrate` SET `times`=`times`+'1' WHERE `ip`='$ip'"); 
		$querylimit = "LIMIT 2 OFFSET ".$views_today[times]."";
		$unic='0';
	}


if($nocount=='1'){ $extraverificare = " `allowed`!='2' AND "; } else { $extraverificare = ""; }

$query = "SELECT * FROM `campaigns_migrate` p1 WHERE 
(`allowed`='".$allowedfr."' OR `allowed`='') AND 
".$extraverificare." 
".$adult_query_publisher." 
".$adult_query_advertiser." 
`status`='Active' AND 
`budget`>(`cpm`/1000) AND 
`username`!='$p[username]' AND 
(`today_spent`<`daily_limit` OR `daily_limit`='0' ) AND 
`blocked` NOT LIKE '%".$sid.";%' AND 
`cc_blocked` NOT LIKE '%".$country.";%' AND 
(`domain_targeted` LIKE '%Domain-".$s[id].";%' OR `domain_targeted`='') AND 
(`country` LIKE '%".$country."%' OR `country`='all') AND 
(`category` LIKE '%".$category."%' OR `category`='0') AND 
(`browser` LIKE '%".$browser."%' OR `browser`='0') AND 
(`os` LIKE '%".$os."%' OR `os`='0') AND 
(`origin` LIKE '%".$origin."%' OR `origin`='0') 
".$querykey." 
ORDER BY `cpm` DESC, `imp` ASC 
".$querylimit."
";

$result = mysql_query($query);

$cid = mysql_result($result,0,"id");
$advertuser = mysql_result($result,0,"username");
$url = htmlspecialchars_decode(mysql_result($result,0,"url"),ENT_QUOTES);
$cbid = mysql_result($result,0,"cpm");
$nextbid = mysql_result($result,1,"cpm");
$nextcid = mysql_result($result,1,"id");
$url = htmlspecialchars_decode($url);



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
if($advertuser=='tgves' || $advertuser=='jpatrick85'){ $bid=$cbid; }

mysql_query("UPDATE `websites_migrate` SET `imp`=`imp`+'1' WHERE `id`='$sid'");
mysql_query("INSERT INTO `views_track_migrate` VALUES('','$sid','$country','1') ON DUPLICATE KEY UPDATE `imp`=`imp`+'1'");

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
mysql_query("INSERT INTO `views_check_migrate` VALUES('','$ip','$country','$p[username]','$s[domain]','$pref','$dref')");

if($unic!='1'){ $nocount='1'; }
if($nocount!='1'){

//modificare biduri pt aia care trimit aiurea
$finalbid = $bid * $s[rate]; 
mysql_query("UPDATE `users` SET `pending_money`=`pending_money`+'$finalbid' WHERE `id`='$pid'");
mysql_query("INSERT INTO `views` VALUES('','$stdate','$pid','$advertiser[id]','$sid','$cid','$country','$category','$browser','$os','$origin','$finalbid','0')");
mysql_query("INSERT INTO`views_total_migrate` VALUES('','$stdate','$pid','$advertiser[id]','$sid','$cid','$country','$category','$browser','$os','$origin','$finalbid','0')");
mysql_query("INSERT INTO `views_advertiser` VALUES('','$stdate','$pid','$advertiser[id]','$sid','$cid','$country','$category','$browser','$os','$origin','$bid','0')");

} else {
$halfbid = $bid/4;
if($advertiser[id]!='1'){
mysql_query("UPDATE `users` SET `money`=`money`+'$halfbid' WHERE `id`='$advertiser[id]'");
}
mysql_query("INSERT INTO `views` VALUES('','$stdate','$pid','$advertiser[id]','$sid','$cid','$country','$category','$browser','$os','$origin','$bid','2')");
mysql_query("INSERT INTO`views_total_migrate` VALUES('','$stdate','$pid','$advertiser[id]','$sid','$cid','$country','$category','$browser','$os','$origin','$bid','2')");
mysql_query("INSERT INTO `views_advertiser` VALUES('','$stdate','$pid','$advertiser[id]','$sid','$cid','$country','$category','$browser','$os','$origin','$bid','2')");
}

mysql_query("UPDATE `campaigns_migrate` SET `budget`=`budget`-'$bid', `imp`=`imp`+'1', `today_spent`=`today_spent`+'$bid' WHERE `id`='$cid'");
//mysql_query("INSERT INTO `views_campaigns` VALUES('','$ip','$cid') LIMIT 1");

} else {
$stdate=date("Ymd");

$bktimes = $times;
if($nocount=='1'){ $extraverificare = " `allowed`!='2' AND "; } else { $extraverificare = ""; }
$backup = mysql_query("SELECT * FROM `campaigns_migrate` WHERE `username`='tgves' AND (`country` LIKE '%$country%' OR `country`='all') AND `blocked` NOT LIKE '%".$sid.";%' AND `cc_blocked` NOT LIKE '%".$country.";%' AND ".$adult_query_publisher." `backup`='1' ORDER BY `cpm` DESC LIMIT 1");
$bknum = mysql_num_rows($backup);
$bksort = $bktimes % $bknum;
$url = htmlspecialchars_decode(mysql_result($backup,$bksort,"url"),ENT_QUOTES);
$backupid = mysql_result($backup,$bksort,"id");
mysql_query("INSERT INTO`views_total_migrate` VALUES('','$stdate','$pid','1','$sid','$backupid','$country','$category','$browser','$os','$origin','0','2')");
mysql_query("UPDATE `campaigns_migrate` SET `imp`=`imp`+'1' WHERE `id`='$backupid'");

if($url==''){ $url = 'http://popundertotal.com/cdn/unsold.php?os='.$os.''; }

$todaydate = date("Ymd");

}

$sendvar = $cid.'-'.$country.'-'.$category.'-'.$browser.'-'.$os.'-'.$origin;

$url = str_replace("[DOMAINID]","".$sid."",$url);
$url = str_replace("[CC]","".$sendvar."",$url);

header("location: ".$url."");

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