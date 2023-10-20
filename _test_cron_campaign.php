<?php

error_reporting(1);
date_default_timezone_set('America/Los_Angeles');
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0);

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 

// Check connection
if (!mysql_select_db("$db_name",$link)) {
    $str_error.= "Failed to connect to MySQL: " . mysql_errno($link)."\n";
}

echo "<pre>";
echo "START:".date("H:i:s")."<br>";



$b = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` ORDER BY `id` DESC limit 1"));
$camplastid = $b['id'];

$c = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns_migrate` ORDER BY cast(`mydsp_Campaign_id` as int) DESC limit 1"));
$camptestlastid = $c['mydsp_Campaign_id'];

if($camplastid != $camptestlastid){
    
    $id = $camptestlastid;
    $a = mysql_query("SELECT * FROM `campaigns` WHERE `id` > '$id'");
    $sqlval = "";
    
    while($eachRow = mysql_fetch_assoc($a)){

        $eachRow["update_done"] ="";
        
        $sqlval .= "('".$eachRow["username"]."','".$eachRow["title"]."','".$eachRow["url"]."','".$eachRow["country"]."','".$eachRow["category"]."','".$eachRow["browser"]."','".$eachRow["os"]."','".$eachRow["origin"]."','".$eachRow["keyword"]."','".$eachRow["cpm"]."','".$eachRow["budget"]."','".$eachRow["blocked"]."','".$eachRow["status"]."','".$eachRow["imp"]."','".$eachRow["allowed"]."','".$eachRow["today_spent"]."','".$eachRow["today_spent_adn"]."','".$eachRow["daily_limit"]."','".$eachRow["cc_blocked"]."','".$eachRow["domain_targeted"]."','".$eachRow["adult_content"]."','".$eachRow["allow_adult"]."','".$eachRow["backup"]."','".$eachRow["start_date"]."','".$eachRow["end_date"]."','".$eachRow["delivery_speed"]."','".$eachRow["frequency_value"]."','".$eachRow["frequency_interval"]."','".$eachRow["dayparting"]."','".$eachRow["devices"]."','".$eachRow["devicebrand"]."','".$eachRow["connectiontype"]."','".$eachRow["mobilecarrier"]."','".$eachRow["subids"]."','".$eachRow["publishertargeting"]."','".$eachRow["subidtargeting"]."','".$eachRow["daily_budget_limit"]."','".$eachRow["today_impressions"]."','".$eachRow["synched"]."','".$eachRow["blacklisting"]."','".$eachRow["cloaking"]."','".$eachRow["last_budget_applied"]."','".$eachRow["previous_status"]."','".$eachRow["campaign_date_created"]."','".$eachRow["daily_limit_cross"]."','".$eachRow["advertiser_limit_cross"]."','".$eachRow["publishertargeting_all"]."','".$eachRow["last_user_edit"]."','".$eachRow["last_user_ip"]."','".$eachRow["migration_done"]."','".$eachRow["campaign_budget"]."','".$eachRow["last_updated"]."','".$eachRow["total_budget"]."','".$eachRow["created"]."','".$eachRow["update_done"]."','".$eachRow["id"]."'),";
    }
    // echo trim($sqlval);
    if($sqlval != null){
    
        $sqlval = "INSERT INTO `campaigns_migrate` ( `username`, `title`, `url`, `country`, `category`, `browser`, `os`, `origin`, `keyword`, `cpm`, `budget`, `blocked`, `status`, `imp`, `allowed`, `today_spent`, `today_spent_adn`, `daily_limit`, `cc_blocked`, `domain_targeted`, `adult_content`, `allow_adult`, `backup`, `start_date`, `end_date`, `delivery_speed`, `frequency_value`, `frequency_interval`, `dayparting`, `devices`, `devicebrand`, `connectiontype`, `mobilecarrier`, `subids`, `publishertargeting`, `subidtargeting`, `daily_budget_limit`, `today_impressions`, `synched`, `blacklisting`, `cloaking`, `last_budget_applied`, `previous_status`, `campaign_date_created`, `daily_limit_cross`, `advertiser_limit_cross`, `publishertargeting_all`, `last_user_edit`, `last_user_ip`, `migration_done`, `campaign_budget`, `last_updated`, `total_budget`, `created`,`update_done`,`mydsp_Campaign_id`) VALUES ".trim($sqlval, ","). ";";
    
        if (!$result=mysql_query($sqlval,$link)){
            die("something wrong here $sqlval");
        }
    
    }else{
        echo 'Erorr!! cannot be add';
    }
}else{
    echo 'already migrate';
}

echo "<pre>";
echo "END:".date("H:i:s")."<br>";
// print_r($a);