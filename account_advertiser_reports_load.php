<?

require_once 'config.php';
// if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
// if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if ($q["id"] == '') {
    header('location: logout.php');
    die();
}
if ($p["id"] == '') {
    header('location: account_just_registered.php');
    die();
}
// if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
if ($q["status"] == 'Banned') {
    header('location: logout.php');
    die();
}
$startdate = (int)$_REQUEST['startdate'];
$enddate = (int)$_REQUEST['enddate'];

//echo "Start Date : ".$_REQUEST['startdate'];
//echo "End Date : ".$_REQUEST['enddate'];

$cid = (int)$_REQUEST['cid'];

$cidcountry = $_REQUEST['country'];

$group = (int)$_REQUEST['group'];

$conversionField = (int)$_REQUEST['conversion'];
// echo $conversionField;die;
$startdate3 = date("Y/m/d", strtotime($_REQUEST['startdate']));
$enddate3 = date("Y/m/d", strtotime($_REQUEST['enddate']));
//echo "Start date : ".$startdate3.", End date : ".$enddate3;
$act = "";
?>
<div id="charts"></div>
<!-- <table id="websites" class="table table-bordered table-hover" data-graph-container="#charts" data-graph-type="column" data-graph-legend-disabled="1" data-graph-height="300" data-graph-yaxis-2-opposite="1"> -->
<table id="websites"
       class="table table-bordered table-hover <?php if ($group == 9 && $conversionField == 1) { ?>subid_table_hdng<?php } ?>"
       data-graph-container="#charts" data-graph-type="column" data-graph-legend-disabled="1" data-graph-height="300"
       data-graph-yaxis-2-opposite="1">
    <?

    //  $daterange = str_replace("/","",$_REQUEST['daterange']);
    //  $daterange = explode(" - ",$daterange);
    $startdate = str_replace("/", "", $startdate3);
    $enddate = str_replace("/", "", $enddate3);

    $domain = isset($_REQUEST['sid']) ? (int)$_REQUEST['sid'] : "";
    $g = isset($_REQUEST['group']) ? (int)$_REQUEST['group'] : "";
    $extragroup = $extragroup_table = "";
    $daterangePostback = explode(" - ", $_REQUEST['daterange']);

    if ($g == '9') {
        $from = 'views_total_adn';
    } else {
        $from = 'views_total_light_adn';
    }
    if (!$conversionField) {

        if ($startdate == $enddate) {
            $daterangeclause = "  USE INDEX(idxdate), campaigns as campaigns where `date`='" . $startdate . "' ";
        } else {
            $daterangeclause = "  USE INDEX(idxdate), campaigns as campaigns where `date` BETWEEN '" . $startdate . "' AND '" . $enddate . "' ";
        }

        if ($cid == '0') {

            $whereclause = " AND `advertiser`='" . $q["id"] . "' ";

        } else {

            $whereclause = " AND `advertiser`='" . $q["id"] . "' AND `campaign`='" . $cid . "' ";

        }

        if ($cidcountry != 'All') {

            $whereclause .= " AND views_total_light_adn.country = '" . $cidcountry . "' ";

        }

        //conditions for obtaining valid stats when required
        // $whereclause.= " AND campaigns.id = $from.campaign AND IF(campaigns.cloaking > 1, $from.paid, 1  ) = 1";

        $whereclause .= " AND campaigns.id = $from.campaign AND paid = 1 ";

        if ($group == '1') {
            $whereclause .= " GROUP BY `date` ";
            $group = 'date';
        } else if ($g == '2') {
            $whereclause .= " GROUP BY `publisher` ";
            $group = 'publisher';
        } else if ($g == '3') {
            $whereclause .= " GROUP BY $from.`country` ";
            $group = 'country';
        } else if ($g == '4') {
            $whereclause .= " GROUP BY $from.`category` ";
            $group = 'category';
        } else if ($g == '5') {
            $whereclause .= " GROUP BY $from.`browser` ";
            $group = 'browser';
        } else if ($g == '6') {
            $whereclause .= " GROUP BY $from.`os` ";
            $group = 'os';
        } else if ($g == '7') {
            $whereclause .= " GROUP BY $from.`origin` ";
            $group = 'origin';
        } else if ($g == '8') {
            $whereclause .= " GROUP BY $from.`campaign` ";
            $group = 'campaign';
        } else if ($g == '9') {
            $whereclause .= " GROUP BY $from.`publisher`, `domain` ";
            $group = 'domain';
            $extragroup = '`publisher`, ';
            $extragroup_table = "<th>Publisher</th>";
        } else {
            die();
        }
        $str_title = $group;
        if ($g == '9') {
            $str_title = "subid";
        }

        $query = "SELECT $from.`" . $group . "`, $extragroup sum(impressions) AS `nr`, SUM($from.`rpm`) AS `sp`  ,$from.`browser`,`campaign`,$from.`category`,$from.`country`, `domain` , $from.`os`, `advertiser` , `browser_version` FROM `$from` " . $daterangeclause . " " . $whereclause . " ORDER BY `nr` DESC";

        // print_r($query);
        //  print_r($query);


        $groupForData = $group;

    } else {
        // echo "hellsdsdsdso";die;

        if ($startdate == $enddate) {
            $daterangeclause = "  USE INDEX(idxdate), campaigns as campaigns where `date`='" . $startdate . "' ";
            $daterangeclausePostback = "WHERE date='" . $startdate . "' ";
        } else {
            $daterangeclause = "  USE INDEX(idxdate), campaigns as campaigns where `date` BETWEEN '" . $startdate . "' AND '" . $enddate . "' ";
            $daterangeclausePostback = "WHERE date BETWEEN '" . $startdate . "' AND '" . $enddate . "' ";
        }


        // print_r($whereclausePost);exit;
        $join_clause = $extra_column = $extra_clause = $extra_data = $final_extra_data = $postback_extra_data = '';


        if ($cid == '0') {
            $whereclause = " AND `advertiser`='" . $q["id"] . "' ";
            $whereclausePostback = " AND `advertiser_id`='" . $q["id"] . "' ";

        } else {
            $whereclause = " AND `advertiser`='" . $q["id"] . "' AND `campaign`='" . $cid . "' ";
            $whereclausePostback = " AND `advertiser_id`='" . $q["id"] . "' AND `campaign_id`='" . $cid . "' ";
        }

        if ($cidcountry != 'All') {

            $whereclause .= " views_total_light_adn.country = '" . $cidcountry . "' ";

        }

        // $from = 'views_total';
        //conditions for obtaining valid stats when required
        // $whereclause.= " AND campaigns.id = $from.campaign AND IF(campaigns.cloaking > 1, $from.paid, 1  ) = 1";

        $whereclause .= " AND campaigns.id = $from.campaign AND paid = 1 ";
        //changed on 28 nov	$whereclause.= " AND campaigns.id = $from.campaign";

        if ($group == '1') {

            $whereclause .= " GROUP BY $from.date ";
            $group = '';
            $groupForData = 'date';
            $groupForFinal = 'date';
            $whereclausePostback .= "  GROUP BY date ";

        } else if ($g == '2') {

            $whereclause .= " GROUP BY $from.publisher ";
            $group = $from . '.publisher,';
            $groupPostback = ' publisher_id AS publisher,';
            $groupfinal = 'final_result.publisher,';
            $groupForData = 'publisher';
            $groupForFinal = 'publisher';
            $whereclausePostback .= " GROUP BY publisher_id ";

        } else if ($g == '3') {

            $whereclause .= " GROUP BY $from.country ";
            $group = $from . ".country,";
            $groupPostback = 'county AS country,';
            $groupfinal = 'final_result.country,';
            $groupForData = 'country';
            $groupForFinal = 'country';
            $whereclausePostback .= "  GROUP BY county ";

        } else if ($g == '4') {

            $whereclause .= " GROUP BY $from.category ";
            $group = $from . '.category,';
            $groupPostback = 'category_id AS category,';
            $groupfinal = 'final_result.category,';
            $groupForData = 'category';
            $groupForFinal = 'category';
            $whereclausePostback .= "  GROUP BY category_id ";

        } else if ($g == '5') {
            // $whereclause.= " GROUP BY `browser` "; $group='browser';
            $whereclause .= " GROUP BY $from.browser, $from.browser_version ";
            $group = $from . '.browser,';
            $groupPostback = 'browser_id AS browser,';
            $groupfinal = 'final_result.browser';
            $groupForData = 'browser';
            $groupForFinal = 'browser , browser_version';
            $extra_data = "$from.browser_version, ";
            $final_extra_data = ",final_result.browser_version ,";
            $postback_extra_data = "browser_version ,";
            $whereclausePostback .= "  GROUP BY browser_id AND browser_version ";

        } else if ($g == '6') {
            // $whereclause.= " GROUP BY `os` "; $group='os';
            $whereclause .= " GROUP BY $from.os ";
            $group = $from . '.os,';
            $groupPostback = 'os_id AS os,';
            $groupfinal = 'final_result.os,';
            $groupForData = 'os';
            $groupForFinal = 'os';
            $whereclausePostback .= "  GROUP BY os_id  ";

        } else if ($g == '7') {
            $whereclause .= " GROUP BY `origin` ";
            $group = 'origin';
            $whereclause .= " GROUP BY $from.origin ";
            $group = $from . '.origin,';
            $groupPostback = "''  AS orign,";
            $groupfinal = 'final_result.origin,';
            $groupForData = 'origin';
            $groupForFinal = 'origin';
            $whereclausePostback .= "  GROUP BY os_id  ";

        } else if ($g == '8') {
            // $whereclause.= " GROUP BY `campaign` "; $group='campaign';
            $whereclause .= " GROUP BY $from.campaign ";
            $groupPostback = ' campaign_id AS campaign,';
            $groupfinal = 'final_result.campaign,';
            $group = $from . '.campaign,';
            $groupForData = 'campaign';
            $groupForFinal = 'campaign';
            $whereclausePostback .= " GROUP BY campaign_id  ";

        } else if ($g == '9') {

            // $whereclause.= " GROUP BY `publisher`, `domain` "; $group='domain'; $extragroup ='`publisher`, '; $extragroup_table = "<th>Publisher</th>";

            $whereclause .= " GROUP BY $from.domain ";
            $group = $from . '.domain,';
            $groupPostback = 'sub_id AS domain,';
            $groupfinal = 'final_result.domain';
            $groupForData = 'Publisher';
            $groupForFinal = 'domain';
            $final_extra_data = ", final_result.publisher ,";
            $postback_extra_data = "publisher_id ,";
            $extra_data = "$from.publisher, ";
            $whereclausePostback .= "  GROUP BY  sub_id ";
            $extragroup_table = "<th>Publisher</th>";

        } else {
            die();
        }


        $query = "SELECT final_result.date, $groupfinal $final_extra_data SUM(final_result.nr) AS `nr`, SUM(final_result.sp) AS `sp` , SUM(final_result.count) AS `count` , SUM(final_result.revenue) AS `revenue`  FROM (
									(SELECT $from.date , $group $extra_data  SUM($from.impressions) AS `nr`, SUM($from.rpm) AS `sp`  , 0 `count` , 0 AS `revenue` FROM $from $join_clause $daterangeclause  $whereclause ORDER BY `nr` DESC)
							 UNION
									 (SELECT date, $groupPostback $postback_extra_data  0 AS `nr`, 0 AS `sp`  , COUNT(id) AS `count` , SUM(conversion_value) AS `revenue` FROM `postback`  $daterangeclausePostback  $whereclausePostback  ORDER BY `nr` DESC)) final_result GROUP BY $groupForFinal  ORDER BY `nr` DESC";
// changed on 28 nov
        // 	$query = "SELECT final_result.date, $groupfinal $final_extra_data SUM(final_result.nr) AS `nr`, SUM(final_result.sp) AS `sp` , SUM(final_result.count) AS `count` , SUM(final_result.revenue) AS `revenue`  FROM (
        // 		(SELECT $from.date , $group $extra_data  SUM($from.impressions) AS `nr`, SUM($from.rpm) AS `sp`  , 0 `count` , 0 AS `revenue` FROM $from $join_clause $daterangeclause  $whereclause ORDER BY `nr` DESC)
        //  UNION
        // 		 (SELECT postback.date, $groupPostback $postback_extra_data  0 AS `nr`, 0 AS `sp`  , SUM(postback.conversion_value) AS `count` , SUM(postback.conversion_value) AS `revenue` FROM `postback`  $daterangeclausePostback  $whereclausePostback  ORDER BY `nr` DESC)) final_result GROUP BY $groupForFinal  ORDER BY `nr` DESC";


        // print_r($query);
        // die();

        $str_title = $groupForData;
        if ($g == '9') {
            $str_title = "subid";
        } // Change

        // $query = "SELECT `".$group."`, $extragroup sum(impressions) AS `nr`, SUM(`cpm`) AS `sp`  ,`browser`,`campaign`,`category`,`country`, `domain` , `os`, `advertiser` , `browser_version` FROM `views_advertiser` ".$daterangeclause." ".$whereclause." ORDER BY `nr` DESC";


    }
    //echo "query : ".$query;
    // echo "cid : ".$cid."daterangeclause : ".$daterangeclause;
    // echo "whereclause ".$whereclause;
    // echo $query;
    // die;
    // mail("fabricio@yeesshh.com", "test", $query);
    ?>
    <thead>
    <tr>
        <?= $extragroup_table; ?>
        <?php
        if ($g == '8') {
            echo '<th data-graph-type="line" class="sum">Campaign ID</th>';
        }
        ?>
        <th data-graph-type="line" class="sum"><?= ucfirst($str_title); ?></th>
        <?php if ($g == '5') { ?>
            <th data-graph-type="line" class="sum">Browser Version</th>
        <?php } ?>
        <th data-graph-yaxis="1" class="sum">Impressions</th>
        <th data-graph-yaxis="1" data-graph-type="line">CPM</th>
        <th data-graph-type="line" class="sum">Spent</th>

        <?php if ($conversionField) { ?>
            <th data-graph-type="line" class="sum">Conversions</th>
            <th data-graph-type="line" class="sum">Revenue</th>
            <th data-graph-type="line" class="sum">RPM</th>
            <th data-graph-type="line" class="sum">Average CPA</th>
            <th data-graph-type="line" class="sum">CR%</th>
        <?php } ?>
    </tr>
    </thead>

    <tbody>
    <?

    function getCName($id)
    {
        $cname = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$id'"));
        if ($cname[title] != '') {
            return $cname[title];
        } else {
            return 'Campaign-' . $id;
        }
    }

    $a = mysql_query($query);

    $totalImp = $totalConv = $totalRev = $totalSpent = 0;

    while ($row = mysql_fetch_array($a)) {


        $totalImp = $totalImp + $row["nr"];
        $totalSpent = $totalSpent + $row["sp"];

        $cpm = $row["sp"] / $row["nr"] * 1000;
        $cpm = number_format($cpm, 2);

        $conversionsCount = $row["count"];
        $conversionsRevenue = $row["revenue"];
        $viewsCount = $row["nr"];
        // echo number_format($row[sp],2) .'<br>';
        // echo $viewsCount .'<br>';
        // echo $conversionsRevenue .'<br>';exit;
        $rpm = ($conversionsRevenue / $viewsCount) * 1000;
        $avgCPA = ($conversionsCount > 0) ? (number_format($row["sp"], 2) / $conversionsCount) : 0;
        $cr = ($conversionsCount / $viewsCount) * 100;


        if ($g == '1') {
            $sttime = strtotime($row["date"]);
            $gr = date("Y/m/d", $sttime);
        } else if ($g == '2') {
            $gr = $row["publisher"];
        } else if ($g == '3') {
            $gr = $country[$row[$groupForData]];
        } else if ($g == '4') {
            $gr = $category[$row[$groupForData]];
        } else if ($g == '5') {
            $gr = $browser[$row[$groupForData]];
        } else if ($g == '6') {
            $gr = $os[$row[$groupForData]];
        } else if ($g == '7') {
            $gr = $origin[$row[$groupForData]];
        } else if ($g == '8') {
            $gr = getCName($row[$groupForData]);
        } else if ($g == '9') {
            $gr = $row["domain"];
        }


        if ($cid != '0' && $g == '2') {
            $getcampaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid'"));
            $arr = explode(";", $getcampaign["blocked"]);

            if (in_array($row["domain"], $arr)) {
                $act = '<div class="pull-right">
														<a class="btn btn-xs btn-default" id="bl' . $row["domain"] . '" style="display:none;" onclick="lscript(\'action_block_domain.php?d=' . $row["domain"] . '&c=' . $cid . '\');this.style.display=\'none\';document.getElementById(\'ubl' . $row["domain"] . '\').style.display=\'\';">Block domain</a>
														<a class="btn btn-xs btn-default" id="ubl' . $row["domain"] . '" onclick="lscript(\'action_block_domain.php?d=' . $row["domain"] . '&c=' . $cid . '\');this.style.display=\'none\';document.getElementById(\'bl' . $row["domain"] . '\').style.display=\'\';">Unblock domain</a>
													</div>';
            } else {
                $act = '<div class="pull-right">
														<a class="btn btn-xs btn-default" id="bl' . $row["domain"] . '" onclick="lscript(\'action_block_domain.php?d=' . $row["domain"] . '&c=' . $cid . '\');this.style.display=\'none\';document.getElementById(\'ubl' . $row["domain"] . '\').style.display=\'\';">Block domain</a>
														<a class="btn btn-xs btn-default" id="ubl' . $row["domain"] . '" style="display:none;" onclick="lscript(\'action_block_domain.php?d=' . $row["domain"] . '&c=' . $cid . '\');this.style.display=\'none\';document.getElementById(\'bl' . $row["domain"] . '\').style.display=\'\';">Unblock domain</a>
													</div>';
            }
        }


        echo '<tr>';
        if ($g == '8') {
            echo "<td>$row[$groupForData]</td>";
        }
        if ($g == '9') {
            echo '<td>' . $row["publisher"] . '</td>';
        }

        echo '<td>' . $gr . '</td>';
        if ($g == '5') {
            echo '<td>' . $row["browser_version"] . '</td>';
        }
        echo '<td>' . $row["nr"] . '</td>
								<td class="dollar">' . $cpm . '</td>
								<td class="dollar">' . number_format($row["sp"], 2) . '<!--' . $act . '--></td>';

        if ($conversionField) {
            $totalConv = $totalConv + $conversionsCount;
            $totalRev = $totalRev + number_format($row["revenue"], 2);

            echo '<td>' . $conversionsCount . '</td>
								<td class="dollar">' . number_format($row["revenue"], 2) . '</td>
								<td class="dollar">' . number_format($rpm, 2) . '</td>
								<td class="dollar">' . number_format($avgCPA, 2) . '</td>
								<td>' . number_format($cr, 4) . '%</td>';
        }
        echo '</tr>';
    }
    ?>
    </tbody>

    <tfoot>
    <tr>
        <?php
        if ($g == '8') {
            echo '<th></th>';
        }
        ?>
        <?php if ($g == '9') {
            echo '<th></th>';
        } ?>
        <th></th>
        <?php if ($g == '5') {
            echo '<th></th>';
        } ?>
        <th><?php echo (int)$totalImp; ?> </th>
        <th></th>
        <th class="dollar"><?php echo number_format($totalSpent, 2); ?></th>
        <?php if ($conversionField) { ?>
            <th><?php echo $totalConv; ?></th>
            <th class="dollar"><?php echo number_format($totalRev, 2); ?></th>
            <th></th>
            <th></th>
            <th></th>
        <?php } ?>

    </tr>
    </tfoot>
</table>
