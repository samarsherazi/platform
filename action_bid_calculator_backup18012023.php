<?
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ die(); }
if($_COOKIE['PuTlogged']==''){ die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { die(); }
if($p[id]=='') { die(); }
//if($_SERVER['REMOTE_ADDR']!=$q[ip]) { die(); }
if($q[status]=='Banned') { die(); }

$country = htmlspecialchars($_REQUEST['country'],ENT_QUOTES); if($country=='all') { $country =' '; }
$category = (int)htmlspecialchars($_REQUEST['category'],ENT_QUOTES); if($category=='0') { $category =' '; }
$browser = (int)htmlspecialchars($_REQUEST['browser'],ENT_QUOTES); if($browser=='0') { $browser =' '; }
$os = (int)htmlspecialchars($_REQUEST['os'],ENT_QUOTES); if($os=='0') { $os =' '; }
$origin = (int)htmlspecialchars($_REQUEST['origin'],ENT_QUOTES); if($origin=='0') { $origin =' '; }

$query = mysql_query("SELECT * FROM `campaigns` WHERE 
(`country` LIKE '%$country%' OR `country`='all')
AND (`category` LIKE '%$category%' OR `category`='0')
AND (`browser` LIKE '%$browser%' OR `browser`='0')
AND (`os` LIKE '%$os%' OR `os`='0')
AND (`origin` LIKE '%$origin%'  OR `origin`='0') 
AND `budget`>(`cpm`/1000) 
AND (`status`='Active' OR `status`='Paused')
ORDER BY `cpm` DESC");
$fetch = mysql_fetch_assoc($query);
$count = mysql_num_rows($query);


echo '<hr>';
if($count=='0') {
echo 'There are no campaigns for your selected criteria.';
} else if($count=='1'){ 
echo 'There is one campaign for your selected criteria, and the top bid is : <b>$'.number_format($fetch[cpm],2).' USD</b>';
} else {
echo 'There are '.$count.' campaigns for your selected criteria, and the top bid is : <b>$'.number_format($fetch[cpm],2).' USD</b>';
}
echo '<hr>';

$data = date("Ymd", strtotime("yesterday"));						
$atraffic = "SELECT sum(impressions) AS `total` FROM `views_total` WHERE `date`>'".$data."' ";
if($country!=' '){ $atraffic .= " AND '".$country."' LIKE CONCAT('%', `country` ,'%') "; }
if($category!=' '){ $atraffic .= " AND '".$category."' LIKE CONCAT('%', `category` ,'%') "; }
if($browser!=' '){ $atraffic .= " AND '".$browser."' LIKE CONCAT('%', `browser` ,'%') "; }
if($os!=' '){ $atraffic .= " AND '".$os."' LIKE CONCAT('%', `os` ,'%') "; }
if($origin!=' '){ $atraffic .= " AND '".$origin."' LIKE CONCAT('%', `origin` ,'%') "; }

$atr = mysql_fetch_assoc(mysql_query($atraffic));
echo 'Network traffic in the past 24 hours for your selected criteria : <b>'.$atr[total].' views</b>';
echo '<hr>';
?>