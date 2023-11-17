<?
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q["id"]=='') { header('location: logout.php'); die(); }
if($p["id"]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
if($q["status"]=='Banned') { header('location: logout.php'); die(); }

?>
<?
$daterange = (isset($_REQUEST['daterange'])) ? (int)$_REQUEST['daterange'] : "";
$domain = (isset($_REQUEST['daterange'])) ? (int)$_REQUEST['sid'] : "";
$group = (isset($_REQUEST['daterange'])) ? (int)$_REQUEST['group'] : "";
?>
            
                <div id="charts"></div>
				
				
				<table id="websites" class="table table-bordered table-hover" data-graph-container="#charts" data-graph-type="column" data-graph-legend-disabled="1" data-graph-height="300" data-graph-yaxis-2-opposite="1">
				
						<?
							 
							 $daterange = str_replace("/","",$_REQUEST['daterange']);
							 $daterange = explode(" - ",$daterange);
							 $domain = (int)$_REQUEST['sid'];
							 $g = (int)$_REQUEST['group'];
							 
							 if($daterange[0]==$daterange[1]){ $daterangeclause = " WHERE `date`='".$daterange[0]."' "; }
							 else { $daterangeclause = " WHERE `date` BETWEEN '".$daterange[0]."' AND '".$daterange[1]."' "; }
							 
							 if($domain=='0') { $whereclause= " "; /*$whereclause= " AND `publisher`='".$q["id"]."' ";*/ }
							 else { $whereclause= " AND `publisher`='".$domain."' "; }
							 
							 if($group=='1') { $whereclause.= " GROUP BY `date` "; $group='date'; }
							 else if($g=='2') { $whereclause.= " GROUP BY `publisher` "; $group='publisher'; }
							 else if($g=='3') { $whereclause.= " GROUP BY `country` "; $group='country'; }
							 else if($g=='4') { $whereclause.= " GROUP BY `category` "; $group='category'; }
							 else if($g=='5') { $whereclause.= " GROUP BY `browser` "; $group='browser'; }
							 else if($g=='6') { $whereclause.= " GROUP BY `os` "; $group='os'; }
							 else if($g=='7') { $whereclause.= " GROUP BY `origin` "; $group='origin'; }
							 else { die(); }
							 
							 $query = "SELECT `".$group."`, sum(impressions) AS `nr`, SUM(`cpm`) AS `sp` FROM `views_total` USE INDEX(idxdate) ".$daterangeclause." AND `paid`<'2' ".$whereclause." ORDER BY `nr` DESC";
//echo $query." here $domain";	
//die;						 
						?>
                    <thead>
                      <tr>
                        <th><?=ucfirst($group);?></th>
                        <th data-graph-yaxis="1" class="sum">Impressions</th>
                        <th data-graph-yaxis="1" data-graph-type="line">eCPM</th>
                        <th data-graph-type="line" class="sum">Revenue</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th class="dollar"></th>
                      </tr>
                    </tfoot>
                    <tbody>
						<?
							$a = mysql_query($query);
							while($row=mysql_fetch_array($a)){
							$cpm = $row[sp] / $row[nr] * 1000;
							$cpm = number_format($cpm,2);
							
							
							if($g=='1') { $sttime = strtotime($row[date]); $gr = date("Y/m/d",$sttime); }
							else if($g=='2') { $gr = $row[$group]; }
							else if($g=='3') { $gr = $country[$row[$group]]; }
							else if($g=='4') { $gr = $category[$row[$group]]; }
							else if($g=='5') { $gr = $browser[$row[$group]]; }
							else if($g=='6') { $gr = $os[$row[$group]]; }
							else if($g=='7') { $gr = $origin[$row[$group]]; }
							
							echo '<tr>
							<td>'.$gr.'</td>
							<td>'.$row[nr].'</td>
							<td class="dollar">'.$cpm.'</td>
							<td class="dollar">'.number_format($row[sp],2).'</td>
							</tr>';
							}
						?>
                    </tbody>
				</table>