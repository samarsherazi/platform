<?

$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: ../logout.php'); die(); }
//if($q[username]!='tgves' && $q[username]!='t.bogdan') { header('location: ../logout.php'); die(); }
if($q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($q[status]=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");
$ref = $_SERVER['HTTP_REFERER'];
$pdenied=$_REQUEST['pdenied'];

$cid = (int)$_REQUEST['id'];

mysql_query("UPDATE `publishers` SET `status`='active' WHERE `id`='$cid'");

$camp_sql_fetch = mysql_query("SELECT  count(id) AS count  FROM `publisher_categories` WHERE `publiser_id` = '$cid'");
$campFetch =  mysql_fetch_object($camp_sql_fetch);

$categoriesQuery = mysql_query("SELECT `id` , `publiser_categoryname` FROM `categories`");

$allcategories = array();



$updateQuery = "INSERT INTO `publisher_categories`( `publiser_id`, `category_id`) VALUES ";
if( $campFetch->count == 0){
		mysql_query("UPDATE `publishers` SET `is_updated`=1 WHERE `id`='$cid'");

		// print_r("UPDATE `publishers` SET `is_updated`=1 WHERE `id`='$cid'");exit;
	while ($row =  mysql_fetch_assoc($categoriesQuery) ) {
	  $updateQuery .= "('$cid' , '$row[id]'),";		           
	}

	$updateQuery = substr($updateQuery, 0,-1);
	mysql_query($updateQuery);
}


/*
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `websites` WHERE `id`='$cid'"));

if($f[title]=='') { header('location: '.$ref.''); die(); }

$gu = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]'"));

mysql_query("UPDATE `websites` SET `status`='Active' WHERE `id`='$cid'");

$time = time();
mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$f[username]','Domain status','Your domain: <b>".$f[domain]."</b> has been approved.','success','$time','1')");

if($pdenied!='1'){
$text = '
Your domain : <b>'.$f[domain].'</b> has been approved.<br>
You can now log into your myDSP account, go to Websites and press Get code in order to retrieve the implementation code.
<br>
<br>
----------------------<br>
This is an automated email.<br>
Please do not reply.
';
} else {
$text = '
After reanalyzing your domain <b>'.$f[domain].'</b> we have decided that it has the potential to grow and therefor we approved it.<br>
You can now log into your myDSP account, go to Websites and press Get code in order to retrieve the implementation code.
<br>
<br>
----------------------<br>
This is an automated email.<br>
Please do not reply.
';
}

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'From: myDSP<no-reply@yeesshh.com>' . "\r\n" .
		    'Reply-To: no-reply@yeesshh.com' . "\r\n" .
		    'X-Mailer: PHP/' . phpversion();
mail($gu[email],'Domain Status: Approved',$text,$headers);

*/

header('location: '.$ref.'');
?>