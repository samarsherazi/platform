<?php

ini_set('display_errors', 0);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

date_default_timezone_set('America/Los_Angeles');
require_once 'function.php';
$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");

function isValidDate($date, $format= 'Y-m-d'){
    return $date == date($format, strtotime($date));
}

echo "<pre>";
echo "START:".date("H:i:s")."<br>";



if(isset($_GET['date'])){
	$date = $_GET['date'];
}else{
	$date = date('Y-m-d',strtotime('-1 days'));
}


if(isValidDate($date)){

	$url = "https://bang-4-buck.com/subid_click_report_all.php?auth=xBjMvPTLuK44B6PR&t=adstech&from_date=$date&to_date=$date&timezone=America/Los_Angeles";
	$data = httpGet($url);

	$data = json_decode(json_encode($data), true);
	$sqlBangBucks = "";

	$totalArrived = 0;
	$totalApproved = 0;
	$totalRevenue = 0;



	foreach ($data['by-subid'] as $key => $value) {
		$sqlBangBucks.= " ('{$date}', '".@$value["geo"]."', '".$value["subid"]."', '".$value["arrived"]."', '".$value["approved"]."', '".$value["revenue"]."'),";
		$totalArrived += $value["arrived"];
		$totalApproved += $value["approved"];
		$totalRevenue += $value["revenue"];

	}

	echo "totalArrived : ".$totalArrived."<br>";
	echo "totalApproved : ".$totalApproved."<br>";
	echo "totalRevenue : ".$totalRevenue."<br>";

	$str_error = '';
	$viewsDataRows = null; //emptying the memory

	if($sqlBangBucks != ""){

		$sqlDelete = "delete from temp_bang_4_bucks where date = '{$date}'; ";
		if (!$result=mysql_query($sqlDelete,$link)){
		    echo "Error Deleting : " . mysql_error($link)."<br>";
		}
	    $sqlBangBucks = "insert into temp_bang_4_bucks (date,geo,subid,arrived,approved,revenue) values "  .rtrim($sqlBangBucks, ","). ";";
	   
	    if (!$result=mysql_query($sqlBangBucks,$link)){
	        $str_error.= "Error inserting/updating feeds description: " . mysql_error($link)."\n";
	       die;
	    }
	}else{
	    die("nothing to insert line 53");
	}


	echo "END :".date("H:i:s")."<br>";// exit;
	echo "STATS IMPORTED FOR DATE :".$date."<br>";// exit;
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	//clean old dates first
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
}else{
	die("Date is not valid.");
}

