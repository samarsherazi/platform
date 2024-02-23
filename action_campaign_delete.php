<?
require_once 'config.php';
require_once __DIR__ . '/app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

$ref = $_SERVER['HTTP_REFERER'];

$cid = (int)$_REQUEST['id'];


if($q[usertype]=='admin')
{
	$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid'"));
}
else
{
	$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='$q[username]'"));
}

if($f[title]=='') { header('location: '.$ref.''); die(); }





$campaign_id = $f[id];
$username = $f[username];
$title = $f[title];
$url = $f[url];
$country = $f[country];
$category = $f[category];
$browser = $f[browser];
$os = $f[os];
$origin = $f[origin];
$keyword = $f[keyword];
$cpm = $f[cpm];
$budget = $f[budget];
$blocked = $f[blocked];
$status = $f[status];
$imp = $f[imp];
$allowed = $f[allowed];
$today_spent = $f[today_spent];
$today_spent_adn = $f[today_spent_adn];
$daily_limit = $f[daily_limit];
$cc_blocked = $f[cc_blocked];
$domain_targeted = $f[domain_targeted];
$adult_content = $f[adult_content];
$allow_adult = $f[allow_adult];
$backup = $f[backup];
$start_date = $f[start_date];
$end_date = $f[end_date];
$delivery_speed = $f[delivery_speed];
$frequency_value = $f[frequency_value];
$frequency_interval = $f[frequency_interval];
$dayparting = $f[dayparting];
$devices = $f[devices];
$devicebrand = $f[devicebrand];
$connectiontype = $f[connectiontype];
$mobilecarrier = $f[mobilecarrier];
$subids = $f[subids];
$publishertargeting = $f[publishertargeting];
$subidtargeting = $f[subidtargeting];
$daily_budget_limit = $f[daily_budget_limit];
$today_impressions = $f[today_impressions];
$synched = $f[synched];
$blacklisting = $f[blacklisting];
$cloaking = $f[cloaking];
$last_budget_applied = $f[last_budget_applied];
$previous_status = $f[previous_status];
$campaign_date_created = $f[campaign_date_created];
$daily_limit_cross = $f[daily_limit_cross];
$advertiser_limit_cross = $f[advertiser_limit_cross];
$publishertargeting_all = $f[publishertargeting_all];
$last_user_edit = $f[last_user_edit];
$last_user_ip = $f[last_user_ip];
$migration_done = $f[migration_done];
$campaign_budget = $f[campaign_budget];
$last_updated = $f[last_updated];
$campaign_budget = $f['campaign_budget'];
$last_user_approved = $f['last_user_approved'];
$last_user_denied = $f['last_user_denied'];
$user_created = $f['user_created'];
$changeDate = date("Y-m-d");
$changeDatetime = date("Y-m-d H:i:s");

$query = "INSERT INTO `audit_campaigns`(`id`, `username`, `title`, `url`, `country`, `category`, `browser`, `os`, `origin`, `keyword`, `cpm`, `budget`, `blocked`, `status`, `imp`, `allowed`, `today_spent`, `daily_limit`, `cc_blocked`, `domain_targeted`, `adult_content`, `allow_adult`, `backup`, `start_date`, `end_date`, `delivery_speed`, `frequency_value`, `frequency_interval`, `dayparting`, `devices`, `devicebrand`, `connectiontype`, `mobilecarrier`, `subids`, `publishertargeting`, `subidtargeting`, `daily_budget_limit`, `today_impressions`, `synched`, `blacklisting`, `cloaking`, `last_budget_applied`, `previous_status`, `last_user_edit`, `last_user_ip`, `campaign_budget`, `last_user_approved`, `last_user_denied`, `user_created`, `audit_changedate`, `audit_changedate_time`) 
VALUES ('$campaign_id','$username','$title','$url','$country','$category','$browser','$os','$origin','$keyword','$cpm','$budget','$blocked','$status','$imp','$allowed','$today_spent','$daily_limit','$cc_blocked','$domain_targeted','$adult_content','$allow_adult','$backup','$start_date','$end_date','$delivery_speed','$frequency_value','$frequency_interval','$dayparting','$devices','$devicebrand','$connectiontype','$mobilecarrier','$subids','$publishertargeting','$subidtargeting','$daily_budget_limit','$today_impressions','$synched','$blacklisting','$cloaking','$last_budget_applied','$previous_status','$last_user_edit','$last_user_ip', '{$campaign_budget}', '{$last_user_approved}', '{$last_user_denied}', '{$user_created}', '{$changeDate}', '{$changeDatetime}')";
$r = mysql_query($query);
//echo "INSERT INTO `audit_campaigns`(`campaign_id`, `username`, `title`, `url`, `country`, `category`, `browser`, `os`, `origin`, `keyword`, `cpm`, `budget`, `blocked`, `status`, `imp`, `allowed`, `today_spent`, `daily_limit`, `cc_blocked`, `domain_targeted`, `adult_content`, `allow_adult`, `backup`, `start_date`, `end_date`, `delivery_speed`, `frequency_value`, `frequency_interval`, `dayparting`, `devices`, `devicebrand`, `connectiontype`, `mobilecarrier`, `subids`, `publishertargeting`, `subidtargeting`, `daily_budget_limit`, `today_impressions`, `synched`, `blacklisting`, `cloaking`, `last_budget_applied`, `previous_status`, `last_user_edit`, `last_user_ip`) VALUES ('$campaign_id','$username','$title','$url','$country','$category','$browser','$os','$origin','$keyword','$cpm','$budget','$blocked','$status','$imp','$allowed','$today_spent','$daily_limit','$cc_blocked','$domain_targeted','$adult_content','$allow_adult','$backup','$start_date','$end_date','$delivery_speed','$frequency_value','$frequency_interval','$dayparting','$devices','$devicebrand','$connectiontype','$mobilecarrier','$subids','$publishertargeting','$subidtargeting','$daily_budget_limit','$today_impressions','$synched','$blacklisting','$cloaking','$last_budget_applied','$previous_status','$last_user_edit','$last_user_ip')";
mysql_query("DELETE FROM `campaigns` WHERE `id`='$cid' AND `username`='{$q[username]}'");
header('location: '.$ref.'');
?>