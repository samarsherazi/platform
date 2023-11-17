<?
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: logout.php'); die(); }
if($p[id]=='') { header('location: account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: logout.php'); die(); }
if($q[status]=='Banned') { header('location: logout.php'); die(); }

	function getCName($id){
		$cname = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$id'"));
		if($cname[title]!=''){
			return $cname[title];
		} else {
			return 'Campaign-'.$id;
		}
	}

	$cid = (int)$_REQUEST['cid'];
	$aid = (int)$_REQUEST['aid'];
	$daterange = str_replace("/","",$_REQUEST['daterange']);
	$daterange = explode(" - ",$daterange);
	$whereClause = '';
	

	// ADD DATE RANGE FILTER
	if($daterange[0]==$daterange[1]){ $daterangeclause = "WHERE `date`='".$daterange[0]."' "; }
	else { $daterangeclause = "WHERE `date` BETWEEN '".$daterange[0]."' AND '".$daterange[1]."' "; }	
	if($cid){ $whereClause .= " AND campaignid =".$cid;}
	if($aid){ $whereClause .= " AND advertiserid =".$aid;}
	$query = "SELECT campaign_blacklisted_subids.* , users.* FROM `campaign_blacklisted_subids` LEFT JOIN users ON campaign_blacklisted_subids.advertiserid = users.id ".$daterangeclause."". $whereClause."  ORDER BY `date` DESC";

?>
    <div id="charts"></div>
	<table id="websites" class="table table-bordered table-hover" data-graph-container="#charts" data-graph-type="column" data-graph-legend-disabled="1" data-graph-height="300" data-graph-yaxis-2-opposite="1">
		<!-- TABLE HEADER -->
        <thead>
			<tr>              
				<th data-graph-type="line" class="sum">Date</th>
				<th data-graph-yaxis="1" class="sum">Campaign</th>
				<th data-graph-yaxis="1" class="sum">Advertiser</th>
				<th data-graph-yaxis="1" data-graph-type="line">Publisher Id</th>
				<th data-graph-type="line" class="sum">Publisher Sub Id</th>
				<th data-graph-type="line" class="sum">Impressions</th>
			</tr>
        </thead>
		<!-- TABLE FOOTER -->
        <tfoot>
			<tr>
				<th></th>
				<th></th>
				<th></th>
				<th></th>
				<th></th>
			</tr>
        </tfoot>
        <!-- TABLE BODY -->
        <tbody>
			<!-- BLACKLISTING TABLE BODY STARTS HERE -->
			<?php
				$a = mysql_query($query);
				while($row=mysql_fetch_array($a)){
					echo '<tr><td>'.date('d-M-Y',strtotime($row["date"])).'</td>';
					echo '<td>';
                    if($row["campaignid"] == 0 || $row["campaignid"] == null || empty($row["campaignid"]))
                    {
                        echo "Unsold";
                    }else{
                        echo getCName($row["campaignid"]);
                    }
                    echo '</td>';
					echo '<td>'.$row["username"].'</td>';
					echo '<td>'.$row["publisherid"].'</td>';
					echo '<td>'.$row["publishersubid"].'</td>';
					echo '<td>'.$row["impressions"].'</td></tr>';
					
				}exit;
			?>
			<!-- BLACKLISTING TABLE BODY ENDS HERE -->
        </tbody>
	</table>

				