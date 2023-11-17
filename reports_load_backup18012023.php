<?
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: logout.php'); die(); }
if($p[id]=='') { header('location: account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip]) { header('location: logout.php'); die(); }
if($q[status]=='Banned') { header('location: logout.php'); die(); }

?>
<?
$daterange = (int)$_REQUEST['daterange'];
$domain = (int)$_REQUEST['sid'];
$group = (int)$_REQUEST['group'];
$conversionField = (int)$_REQUEST['conversion'];
?>
                <div id="charts"></div>
				<table id="websites" class="table table-bordered table-hover" data-graph-container="#charts" data-graph-type="column" data-graph-legend-disabled="1" data-graph-height="300" data-graph-yaxis-2-opposite="1">
				
						<?
							 $dtrng = $_REQUEST['daterange'];
							 $daterange = str_replace("/","",$_REQUEST['daterange']);
							 $daterange = explode(" - ",$daterange);
							 
							 $from = $_REQUEST['from'];
							 
							 $extra = $_REQUEST['extra'];
							 
							 $domain = (int)$_REQUEST['sid'];
							 $g = (int)$_REQUEST['group'];
							 $where = ($_REQUEST['where'] == "subid") ? "domain" : $_REQUEST['where'];
							 $where_array = explode(",", $where);
							 //echo "w:$where";
							 //print_r($where_array);
							 $val = $_REQUEST['val'];
							 $val_array = explode(",", $val);
							 $operator = $_REQUEST['operator'];
							 $paid = (int)$_REQUEST['paid'];
							 
							 if($daterange[0]==$daterange[1]){ $daterangeclause = " WHERE `date`='".$daterange[0]."' "; }
							 else { $daterangeclause = " WHERE `date` BETWEEN '".$daterange[0]."' AND '".$daterange[1]."' "; }
							 
							 if($where=='' || $val==''){
							 	$whereclause= "";
							 } else {
							 	if(count($where_array)>0){
							 		foreach ($where_array as $ind => $each_where) {
							 			if($val_array[$ind] !=""){
										 	if($operator[$ind]=='egal' || $operator_array[$ind]==''){
												$whereclause.= " AND  `".$each_where."`='".$val_array[$ind]."'";
											} else {
												$whereclause.= " AND `".$each_where."`!='".$val_array[$ind]."'";
											}
										}	
										if($ind == 3){
											//we have reached the max number of conditionss
											break;
										}						 		
							 		}	
							 	}else{
								 	if($operator=='egal' || $operator==''){
										$whereclause= " AND `".$where."`='".$val."'";
									} else {
										$whereclause= " AND `".$where."`!='".$val."'";
									}							 		
							 	}
							 }
							 
							 $whereclause .= " ".$extra." "; 
							 $extra_column = $extra_clause = $extra_data = '';
							 
							 if($paid=='0'){ $whereclause.=" AND (`paid`='0' OR `paid`='1') "; }
							 
							 if($group=='1') { $whereclause.= " GROUP BY `date` "; $group='date'; }
							 else if($g=='2') { $whereclause.= " GROUP BY `domain` "; $group='domain'; $extra_data='`publisher`, ';}
							 else if($g=='3') { $whereclause.= " GROUP BY `country` "; $group='country'; }
							 else if($g=='4') { $whereclause.= " GROUP BY `category` "; $group='category'; }
							 else if($g=='5') { $whereclause.= " GROUP BY `browser` "; $group='browser'; }
							 else if($g=='6') { $whereclause.= " GROUP BY `os` "; $group='os'; }
							 else if($g=='7') { $whereclause.= " GROUP BY `origin` "; $group='origin'; }
							 else if($g=='8') { $whereclause.= " GROUP BY `publisher` "; $group='publisher'; }
							 else if($g=='9') { $whereclause.= " GROUP BY `advertiser` "; $group='advertiser'; }
							 else if($g=='10') { $whereclause.= " GROUP BY `campaign` "; $group='campaign'; }
							 else { die(); }

							 if($from == "views_total"){ $extra_clause = ', SUM(`rpm`) AS `tot_rev`'; }
							 
							 
							 $query = "SELECT $extra_data `".$group."`, sum(impressions) AS `nr`, SUM(`cpm`) AS `sp` $extra_clause , `browser_version` FROM `".$from."` ".$daterangeclause." ".$whereclause." ORDER BY `nr` DESC";
//echo $query;
							 $title_group = ($group=="domain")?"subid":$group;
							 if($g=='2') { $extra_column = "<th>Publisher</th>"; }
						?>
                    <thead>
                      <tr>
                      	<?=$extra_column;?>
                        <th><?=ucfirst($title_group);?></th>
                        <th data-graph-yaxis="1" class="sum">Impressions</th>
                        <?php if($from == "views_total"){ echo '<th data-graph-yaxis="1" data-graph-type="line">eRPM</th>';} ?>
                        <th data-graph-yaxis="1" data-graph-type="line">eCPM</th>
                        <?php if($from == "views_total"){ echo '<th data-graph-type="line" class="sum">Revenue</th>';}  ?>
                        <th data-graph-type="line" class="sum">Cost</th>
                        <?php if($g=='5'){ ?>
                        	<th data-graph-type="line" class="sum">Browser Version</th>
                        <?php } ?>	
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th class="dollar" colspan="3"></th>
                      </tr>
                    </tfoot>
                    <tbody>
						<?
							$a = mysql_query($query);
							while($row=mysql_fetch_array($a)){

						
								$cpm = $row[sp] / $row[nr] * 1000;
								$cpm = number_format($cpm,2);
								$tot_rev = $rpm = '';

								if($from == "views_total"){
									$rpm = $row[tot_rev] / $row[nr] * 1000;
									$rpm = number_format($rpm,2);
									$rpm = '<td class="dollar">'.$rpm.'</td>';
									$tot_rev = '<td class="dollar">'.number_format($row[tot_rev],4).'</td>';
								}
							
							
								if($g=='1') { $sttime = strtotime($row[date]); $gr = date("Y/m/d",$sttime); }
								//else if($g=='2') { $gr = mysql_fetch_assoc(mysql_query("SELECT `domain` FROM `websites` WHERE `id`='$row[domain]'")); $gr = $gr[domain].'('.$row[domain].')'; }
								else if($g=='2') { $gr = $row[domain]; }
								else if($g=='3') { $gr = $country[$row[$group]]; }
								else if($g=='4') { $gr = $category[$row[$group]]; }
								else if($g=='5') { $gr = $browser[$row[$group]]; }
								else if($g=='6') { $gr = $os[$row[$group]]; }
								else if($g=='7') { $gr = $origin[$row[$group]]; }
								else if($g=='8') { $gr = mysql_fetch_assoc(mysql_query("SELECT `username` FROM `users` WHERE `id`='$row[publisher]'")); $gr = $gr[username].'('.$row[publisher].')'; }
								else if($g=='9') { $gr = mysql_fetch_assoc(mysql_query("SELECT `username` FROM `users` WHERE `id`='$row[advertiser]'")); $gr = $gr[username].'('.$row[advertiser].')'; }
								else if($g=='10') { $gr = mysql_fetch_assoc(mysql_query("SELECT `title` FROM `campaigns` WHERE `id`='$row[campaign]'")); $gr = $gr[title].'('.$row[campaign].')'; }
								
								echo '<tr>';

								//we allow a max number of applicable filters
								$where_url = $where;
								$val_url = $val;
								$max_filters = 4;
								if($where_url == ""){
									$where_url = $title_group;	
									$where_pub_url = "publisher";	
									$val_pub_url = $val_url = $row[$group];	
								}else{
									$where_pub_url = (count($where_array) < $max_filters && stripos($where_url, "publisher") === false) ? $where_url .",publisher" : $where_url; 

									$where_url = (count($where_array) < $max_filters && stripos($where_url, $title_group) === false) ? $where_url .",$title_group" : $where_url; 

									$val_pub_url = $val_url = (count($val_array) < $max_filters) ? $val_url .",".$row[$group] : $val_url; 


								}

								//$where_pub_url = (count($where_array) < 4 && stripos($where_url, "publisher") === false) ? $where_url .",".$row[publisher] : $where_url;

								if($g=='2'){
									if(count($where_array) < $max_filters && ($where_pub_url!="" || $where == "")){
										echo '<td><a href="reports.php?&daterange='.$dtrng.'&where='.$where_pub_url.'&val='.$val_pub_url.'">'.$row[publisher].'</a></td>';										
									}else{
										echo '<td>'.$row[publisher].'</td>';	
									}
									
								}
								if(count($where_array) < $max_filters && ($where_url != "" || $where == "")){
									echo'<td><a href="reports.php?&daterange='.$dtrng.'&where='.$where_url.'&val='.$val_url.'">'.$gr.'</a></td>';
								}else{
									echo"<td>".$gr."</td>";
								}
								
								echo '<td>'.$row[nr].'</td>'.$rpm.'
								<td class="dollar">'.$cpm.'</td>
								'.$tot_rev.'
								<td class="dollar">'.number_format($row[sp],4).'</td>';
								 if($g=='5'){ 
								echo '<td >'.$row[browser_version].'</td>
								</tr>';
								}
							}
						?>
                    </tbody>
				</table>
				