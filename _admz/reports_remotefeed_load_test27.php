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

?>
<?
$daterange = (int)$_REQUEST['daterange'];
$domain = (int)$_REQUEST['sid'];
$group = (int)$_REQUEST['group'];
//$conversionField = (int)$_REQUEST['conversion'];
?>
                
						<?
                             $myextra = "";
							 $dtrng = $_REQUEST['daterange'];
							 $daterange = str_replace("/","",$_REQUEST['daterange']);
							 $daterange = explode(" - ",$daterange);
							 
							 $from = $_REQUEST['from'];
							 
							 $extra = $_REQUEST['extra'];
							 
							 $domain = (int)$_REQUEST['sid'];
							 $g = (int)$_REQUEST['group'];
							 $where = ($_REQUEST['where'] == "subid") ? "domain" : $_REQUEST['where'];
							 $where_array = explode(",", $where);
							 //echo "w:$where r:".$_REQUEST['where'];
							 //print_r($where_array);
							 $val = $_REQUEST['val'];
							 $val_array = explode(",", $val);
							 $operator = $_REQUEST['operator'];
							 $paid = (int)$_REQUEST['paid'];
							 $remote_join = "";
							
							if($g=='2') { 
								 $from = 'views_total_adn';
							}
							 if($daterange[0]==$daterange[1]){ 

							 	$daterangeclause = " WHERE $from.date='".$daterange[0]."' and $from.domain = 'DATA_CORRECTION'";  
							 	$daterangeclausePostback = "WHERE date='".$daterange[0]."' ";      

							 }
							 else { 

							 	$daterangeclause = " WHERE $from.date BETWEEN '".$daterange[0]."' AND '".$daterange[1]."' and $from.domain = 'DATA_CORRECTION' ";  
							 	$daterangeclausePostback  = "WHERE  date BETWEEN '".$daterange[0]."' AND '".$daterange[1]."' "; 
							 }

							 
							 if($where=='' || $val==''){
							 	$whereclause = $whereclausePostback = $whereclausePost = ""; 
							 } else {
							 	if(count($where_array)>0){
							 		foreach ($where_array as $ind => $each_where) {


							 			if($val_array[$ind] !=""){
										 	if($operator[$ind]=='egal' || $operator_array[$ind]==''){

										 		if($each_where == 'advertiser'){
										 			$whereclausePost.= 	" AND  `advertiser_id`='".$val_array[$ind]."'";
										 		}
										 		if($each_where == 'campaign'){
										 			$whereclausePost.= 	" AND  `campaign_id`='".$val_array[$ind]."'";
										 		}
										 		if($each_where == 'publisher'){
										 			$whereclausePost.= 	" AND  `publisher_id`='".$val_array[$ind]."'";
										 		}
										 		if($each_where == 'date'){

										 			$dstart = strtotime($daterange[0]);	
										 			$dend = strtotime($daterange[1]);
										 			$dcompare = strtotime($val_array[$ind]);

												    if($dcompare < $dstart || $dcompare > $dend) {

										 				print_r( "<div class='alert alert-warning alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button><h4><i class='fa fa-warning'></i> Warning!</h4><p> Filtered date is not within date range selected.</p></div>");exit;

												    }
										 			$whereclausePost.= 	" AND  date='".$val_array[$ind]."'";
										 		}
										 		if($each_where == 'subid'){
										 			$whereclausePost.= 	" AND  `sub_id`='".$val_array[$ind]."'";
										 		}
										 		if($each_where == 'country'){
										 			$whereclausePost.= 	" AND  `county`='".$val_array[$ind]."'";
										 		}
										 		if($each_where == 'browser'){
										 			$whereclausePost.= 	" AND  `browser_id`='".$val_array[$ind]."'";
										 		}
										 		if($each_where == 'os'){
										 			$whereclausePost.= 	" AND  `os_id`='".$val_array[$ind]."'";
										 		}
										 		if($each_where == 'Type'){
                                                    
                                                    if($val_array[$ind] == "Not Mapped"){
                                                        $whereclausePost.= 'AND remote_feeds.id NOT IN (SELECT campaign FROM $from)';
                                                        $myextra = "1";
                                                    }
                                                    else{
                                                    	$remote_join  = "left join remote_feeds on remote_feeds.id = $from.campaign";	
                                                        $whereclausePost.= 	" AND  remote_feeds.type='".$val_array[$ind]."'";
                                                    }
										 		}
                                                
                                                if($myextra == ""){
                                                    $whereclause.= " AND  ".$each_where."='".$val_array[$ind]."'";
                                                }else{
                                                    $whereclause.= " AND $from.campaign NOT IN (SELECT id FROM remote_feeds) ";
                                                } 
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
							 $whereclausePost.= " ".$extra." "; 


//							 print_r($whereclausePost);exit;
							 $join_clause = $extra_column = $extra_clause = $extra_data =  $final_extra_data = $postback_extra_data = $limit = '';
							 

								$limit = "";
								

								if($paid=='0'){ $whereclause.=" AND (`paid`='0' OR `paid`='1') "; }
							 
								if($group=='1') { $whereclause.= " GROUP BY `date` "; $group='date'; }
								else if($g=='2') { $whereclause2 = $whereclause;     $whereclause.= " GROUP BY `domain` "; $group='domain'; $extra_data='`publisher`, '; $limit = " limit 0, 1000 ";}
								else if($g=='3') { $whereclause.= " GROUP BY `country` "; $group='country'; }
								else if($g=='4') { $whereclause.= " GROUP BY `category` "; $group='category'; }
								else if($g=='5') { $whereclause.= " GROUP BY `browser`, `browser_version` "; $group='browser'; $extra_data='`browser_version`, ';}
								else if($g=='6') { $whereclause.= " GROUP BY `os` "; $group='os'; }
								else if($g=='7') { $whereclause.= " GROUP BY `origin` "; $group='origin'; }
								else if($g=='8') { $whereclause.= " GROUP BY `publisher` "; $group='publisher'; $extra_data='publishers.publisherfeedname, '; $join_clause = " left join publishers as publishers on publisher = publishers.id ";}
								else if($g=='9') { $whereclause.= " GROUP BY `advertiser` "; $group='advertiser'; }
								else if($g=='10') { $whereclause.= " GROUP BY `campaign` "; $group='campaign'; }
//								else if($g=='11') { $whereclause.= " GROUP BY `campaign` "; $group='campaign'; }
								else if($g=='11') { $remote_join ? : $join_clause = "left join remote_feeds on remote_feeds.id = $from.campaign"; $group='Remote Feed Type';  }
                     
								else { die(); }

								if($from == "views_total_adn" || $from == "views_total_light_adn" ){ $extra_clause = ', SUM(`rpm`) AS `tot_rev` , SUM(`net_revenue`) AS `net_revenue` , SUM(`net_impressions`) AS `net_impressions` , SUM(`estimated_revenue`) AS `estimated_revenue`'; }
								
							 	if($g == '11'){
                                    if($from == "views_total_adn" || $from == "views_total_light_adn"){ $extra_clause = ', SUM($from.rpm) AS `tot_rev` , SUM(`net_revenue`) AS `net_revenue` , SUM(`net_impressions`) AS `net_impressions`, SUM(`estimated_revenue`) AS `estimated_revenue`'; }
                                    $query = "SELECT $extra_data remote_feeds.type, remote_feeds.id,  sum($from.impressions) AS `nr`,SUM($from.requests) AS `req` , SUM($from.cpm) AS `sp` $extra_clause FROM `".$from."` FORCE INDEX (idx_date_paid) ".$join_clause." ".$remote_join." ".$daterangeclause." AND $from.campaign_type = 'remote' ".$whereclause." GROUP BY remote_feeds.type ORDER BY  remote_feeds.name ASC ".$limit;
										//mail("fabricio@yeesshh.com", "q 163", $query);                                   
                                }else{
                                    $query = "SELECT $extra_data `".$group."`, sum(impressions) AS `nr`, SUM(requests) AS `req` , SUM(`cpm`) AS `sp` $extra_clause FROM `".$from."` FORCE INDEX (idx_date_paid) ".$join_clause." ".$remote_join." ".$daterangeclause." AND $from.campaign_type = 'remote' ".$whereclause." ORDER BY  ".$group." ASC ".$limit;
										//mail("fabricio@yeesshh.com", "q 166", $query);
                                }

                                 // print_r($query);exit;

							 	// 	$to = "fabricio@yeesshh.com";
									// $headers = "From: root@popeyeads.net";

									// $subject = "Query";
									// $txt = "Mysql Error: $str_error \n QueryArray:     ".print_r($query, true)." \n ";

									// mail($to,$subject,$txt,$headers);



							 	// IF GROUP BY SUBID ADD SECOND QUERY	
								if($g == '2'){
									$query2 = "SELECT  sum(impressions) AS `nr`, SUM(`requests`) AS `req` , SUM(`cpm`) AS `sp` $extra_clause FROM `".$from."` ".$join_clause."  ".$remote_join." ".$daterangeclause." ".$whereclause2." AND $from.campaign_type = 'remote' ORDER BY ".$group." ASC ";
									$last_row = mysql_fetch_assoc(mysql_query($query2));

								  
								}	
								// echo $query;
								// echo "<br>";	
								// echo $query2;
								$title_group = ($group=="domain")?"subid":$group;
								$groupForData = $group;
							 		if($g=='2') { $extra_column = "<th>Publisher</th>"; }
									

						?>
				<div id="charts"></div>
				<table id="websites" class="table table-bordered table-hover" data-graph-container="#charts" data-graph-type="column" data-graph-legend-disabled="1" data-graph-height="300" data-graph-yaxis-2-opposite="1">
				
                    <thead>
                      <tr>
                      	<?=$extra_column;?>
                      	<?php  
							$title_group_display = $title_group;
							if($g=='10'){ 
							$title_group_display = "Remote Feed";?>
                        	<th >RFeed ID</th>
                        <?php } ?>
                        
                        <th data-graph-type="line" class="sum" ><?=ucfirst($title_group_display);?></th>
                        <?php if($g=='5'){ ?>
                        	<th >Browser Version</th>
                        <?php } ?>	
                      <!--   <th >Won Bids</th> -->
                        <th >Impressions</th>
                        <?php if($from == "views_total_adn" || $from == "views_total_light_adn"){ echo '<th>eRPM</th>';} ?>
                        <th >eCPM</th>
                        <?php if($from == "views_total_adn" || $from == "views_total_light_adn"){ echo '<th data-graph-type="line" class="sum">Gross Revenue</th>';}  ?>
                        <th data-graph-type="line" class="sum" title="Verified numbers, fully available 3PM day +1">Cost</th>
                          <?php if($conversionField) { ?>
	                        <th data-graph-type="line" class="sum">Conversions</th>
	                        <th data-graph-type="line" class="sum">Conversions Revenue</th>
	                        <th data-graph-type="line" class="sum">RPM</th>
	                        <th data-graph-type="line" class="sum">Average CPA</th>
	                        <th data-graph-type="line" class="sum">CR%</th>

	                         <?php }  if($from == "views_total_adn" || $from == "views_total_light_adn"){?>
								<!-- <th data-graph-type="line" class="sum" title="Verified numbers, fully available 3PM day +1">Estimated Revenue</th> -->
		                        <th data-graph-type="line" class="sum" title="Verified numbers, fully available 3PM day +1">Net Revenue</th>
								<th data-graph-type="line" class="sum" title="Verified numbers, fully available 3PM day +1">Net Impressions</th>

	                    	<?php } ?> 
                  
                      </tr>
                    </thead>
                   
                    <tbody>
						<?
						// mail("fabricio@yeesshh","q",$query);
						//echo $query;
						//die;
							$a = mysql_query($query);


							$totalImp = $totalConv = $totalRev  = $totalNetRev = $totalNetImp = $totalReq = $totalCpm = $totalRpm = $totalSpent = $totalconversions =  $totalEstRev =  $totalconversionsRevenue = 0; 


							
							
							while($row=mysql_fetch_array($a)){
//print_r($row);exit;
								$totalImp = $totalImp+$row["nr"];	
								$totalReq = $totalReq+$row["req"];	
								$totalSpent = $totalSpent+ $row["sp"];
							
								$cpm = $row[sp] / $row[nr] * 1000;
								$totalCpm = $totalCpm + $cpm;
								$cpm = number_format($cpm,2);
								$tot_rev = $rpm = '';

								$conversionsCount = $row[count];
								$totalconversions = $totalconversions+ $conversionsCount;
								$conversionsRevenue = $row[revenue];
								$totalconversionsRevenue = $totalconversionsRevenue + $conversionsRevenue;
								$viewsCount = $row[nr];
								// echo number_format($row[sp],2) .'<br>';
								// echo $conversionsCount .'<br>';
								// echo $conversionsRevenue .'<br>'.;




								$rpmPostback =  ($conversionsRevenue/$viewsCount)*1000;
								$avgCPA =  ($conversionsCount > 0) ? (number_format($row[tot_rev],2)/	$conversionsCount) : 0;
								$cr =  ($conversionsCount/$viewsCount)*100;


								if($from == "views_total_adn" || $from == "views_total_light_adn"){

									$totalEstRev = $totalEstRev + $row[estimated_revenue];
									$totalNetImp = $totalNetImp + $row[net_impressions];
									$totalNetRev = $totalNetRev + $row[net_revenue];
									$rpm = $row[tot_rev] / $row[nr] * 1000;
									$totalRev = $totalRev+$row[tot_rev];
									$totalRpm = $totalRpm + $rpm;
									$rpm = number_format($rpm,2);
									$rpm = '<td class="dollar">'.$rpm.'</td>';
									$tot_rev = '<td class="dollar">'.number_format($row[tot_rev],2).'</td>';

								}
							
								$tr = '';
								if($g=='1') { $sttime = strtotime($row[date]); $gr = date("Y/m/d",$sttime); }
								//else if($g=='2') { $gr = mysql_fetch_assoc(mysql_query("SELECT `domain` FROM `websites` WHERE `id`='$row[domain]'")); $gr = $gr[domain].'('.$row[domain].')'; }
								else if($g=='2') { $gr = $row[domain]; }
								else if($g=='3') { $gr = $country[$row[$groupForData]] ? : $row[$groupForData]; }
								else if($g=='4') { $gr = $category[$row[$groupForData]]; }
								else if($g=='5') { $gr = $browser[$row[$groupForData]]; }
								else if($g=='6') { $gr = $os[$row[$groupForData]]; }
								else if($g=='7') { $gr = $origin[$row[$groupForData]]; }
								else if($g=='8') { $gr = mysql_fetch_assoc(mysql_query("SELECT `username` FROM `users` WHERE `id`='$row[publisher]'")); $gr = $gr[username].'('.$row[publisher].')'; }
								else if($g=='9') { $gr = mysql_fetch_assoc(mysql_query("SELECT `username` FROM `users` WHERE `id`='$row[advertiser]'")); $gr = $gr[username].'('.$row[advertiser].')'; }
								else if($g=='10') { $gr = mysql_fetch_assoc(mysql_query("SELECT `name` as `title` FROM `remote_feeds` WHERE `id`='$row[campaign]'"));



								 $tr = $row[campaign];
								 // $gr = $gr[title].'('.$row[campaign].')'; 
								 if($tr == 0 || empty($tr) || $tr == null){ $gr = "Unsold"; } 
                                 else { $gr = $gr[title]; } 
								 echo '<td>'.$tr.'</td>';
								}
								else if($g=='11') { 
                                    $gr = $row['type']; 
                                }

								// echo '<tr>';



								//we allow a max number of applicable filters
								$where_url = $where;
								$val_url = $val;
								$max_filters = 4;
								if($where_url == ""){
									$where_url = $title_group;	
									$where_pub_url = "publisher";	
									$val_pub_url = $val_url = $row[$groupForData];	
								}else{
									$where_pub_url = (count($where_array) < $max_filters && stripos($where_url, "publisher") === false) ? $where_url .",publisher" : $where_url; 

									$where_url = (count($where_array) < $max_filters && stripos($where_url, $title_group) === false) ? $where_url .",$title_group" : $where_url; 

									$val_pub_url = $val_url = (count($val_array) < $max_filters) ? $val_url .",".$row[$groupForData] : $val_url; 


								}


								//$where_pub_url = (count($where_array) < 4 && stripos($where_url, "publisher") === false) ? $where_url .",".$row[publisher] : $where_url;

								if($g=='2'){
									if(count($where_array) < $max_filters && ($where_pub_url!="" || $where == "")){
										echo '<td><a href="reports_remotefeed.php?&daterange='.$dtrng.'&where='.$where_pub_url.'&val='.$row[publisher].'">'.$row[publisher].'</a></td>';										
									}else{
										echo '<td>'.$row[publisher].'</td>';	
									}
									
								}
								if(count($where_array) < $max_filters && ($where_url != "" || $where == "")){

									if($g=='10'){
										//echo '<td> <a href="../account_advertiser_edit_campaign.php?id='.$tr.'" target="_BLANK" ><i class="fa fa-external-link"></i> &nbsp;&nbsp;</a>   <a href="reports_remotefeed.php?&daterange='.$dtrng.'&where='.$where_url.'&val='.$val_url.'">';
										echo '<td> <a href="#?id='.$tr.'" target="_BLANK" ><i class="fa fa-external-link"></i> &nbsp;&nbsp;</a>   <a href="reports_remotefeed.php?&daterange='.$dtrng.'&where='.$where_url.'&val='.$val_url.'">';
										if($g == 8){
											echo $row["publisherfeedname"]." ";
										}
										echo $gr.'</a></td>';
									}else if($g=='8'){
										echo '<td><a href="websites_edit.php?id='.$row[publisher].'" target="_BLANK" ><i class="fa fa-external-link"></i> &nbsp;&nbsp;</a>   <a href="reports_remotefeed.php?&daterange='.$dtrng.'&where='.$where_url.'&val='.$val_url.'">';
										if($g == 8){
											echo $row["publisherfeedname"]." ";
										}
										echo $gr.'</a></td>';
									}
                                    else if($g=='11')
                                    {
                                        if(empty($gr)){
                                            $gr = $value_url = "Not Mapped";
                                        }else{
                                            $value_url = $gr;
                                        }
                                        echo '<td><a href="reports_remotefeed.php?&daterange='.$dtrng.'&where=Type&val='.$value_url.'">';
                                        if($g == 8){
                                            echo $row["publisherfeedname"]." ";
                                        }
                                        echo $gr.'</a></td>';
									}
									else{
                                        
                                        echo '<td><a href="reports_remotefeed.php?&daterange='.$dtrng.'&where='.$where_url.'&val='.$val_url.'">';
                                        if($g == 8){
                                            echo $row["publisherfeedname"]." ";
                                        }
                                        echo $gr.'</a></td>';
									}	
								}else{
									echo"<td>".$gr."</td>";
								}

								if($g=='5'){ 
									echo '<td >'.$row[browser_version].'</td>';
								}								
								
								/*<td>'.number_format($row[req]).'</td>*/

								echo ' <td>'.number_format($row[nr]).'</td>
								'.$rpm.'
								<td class="dollar">'.$cpm.'</td>
								'.$tot_rev.'
								<td class="dollar">'.number_format($row[sp],2).'</td>';
								if($conversionField) { 
									echo '<td>'.$conversionsCount.'</td>
									<td class="dollar">'.number_format($row[revenue],2).'</td>
									<td class="dollar">'.number_format($rpmPostback,2).'</td>
									<td class="dollar">'.number_format($avgCPA,6).'</td>
									<td>'.number_format($cr,2).'%</td>';
								}

								if($from == "views_total_adn" || $from == "views_total_light_adn"){?>
								 <!--  <td ><?php// echo  number_format((int) $row[estimated_revenue]); ?></td> -->
		                         <td class="dollar"><?php echo number_format($row[net_revenue],2); ?></td>
								  <td ><?php echo  number_format((int) $row[net_impressions]); ?></td>

		                    	<?php } 
							
								echo '</tr>';

							}

							if($g == 2){
								$totalCpmLastRow  = ($last_row[sp] - $totalSpent) / ($last_row[nr] - $totalImp) * 1000;
								$totalCpmLastRow = number_format($totalCpmLastRow,2);								
								$totalAvgCPA =  ($last_row['count'] > 0) ? (number_format($last_row[tot_rev],2)/ $last_row['count']) : 0;
								$totalCr =  ($last_row['count']/$last_row['nr'])*100;

								$lastRpmPostback = ($last_row['revenue'] -  $totalconversionsRevenue) /  ( $last_row['count'] - $totalconversions ) * 1000 ;
								$lastAvgCPA =  ( $last_row['count'] - $totalconversions ) ? ( ( $last_row['count'] - $totalconversions ) / ( $last_row['nr'] - $totalImp ) ) : 0 ;  
								$lastCr = (( $last_row['count'] - $totalconversions ) / ( $last_row['nr'] - $totalImp )) * 100; 

								if($from == "views_total_adn" || $from == "views_total_light_adn"){
									$last_row_rpm = number_format(($last_row[tot_rev] - $totalRev) / ($last_row[nr] - $totalImp) * 1000,2);
									// $last_row_totalRev = $last_row_totalRev+$last_row_[tot_rev];	
									 // $last_row_totalRpm = $last_row_totalRpm + $last_row_rpm;	
									// $last_row_rpm = $last_row_rpm;
									//$last_row_rpm = '<td class="dollar">'.$last_row_rpm.'</td>';
									$last_row_tot_rev = $last_row[tot_rev];

								}
							 ?>
									<tr>
				                      	<td>Other</td>
				                        <td>Other</td>
				                        <td><?php echo (int) ($last_row['req'] - $totalReq ); ?> </td>
				                        <td><?php echo (int) ($last_row['nr'] - $totalImp ); ?> </td>
				                        <td class="dollar"><?php print_r($last_row_rpm); ?></td>
				                        <td class="dollar"><?php print_r($totalCpmLastRow); ?></td>
				                        <?php if($from == "views_total_adn" || $from == "views_total_light_adn"){ echo'<td class="dollar">'.number_format($last_row['tot_rev'] - $totalRev,2).'</td>'; } ?>
				                        <td class="dollar"><?php echo number_format($last_row['sp'] - $totalSpent,2);?></td>
				                        <?php if($conversionField) {  ?>
					                        <td><?php echo $last_row['count'] - $totalconversions; ?></td>
					                        <td class="dollar"><?php echo number_format($last_row['revenue'] - $totalconversionsRevenue,2); ?></td>
					                        <td class="dollar"><?php echo number_format($lastRpmPostback,2);  ?></td>
					                        <td class="dollar"><?php echo number_format($lastAvgCPA,2);  ?></td>
					                        <td><?php echo number_format($lastCr,2);  ?>% </td>
										<?php } 

										if($from == "views_total_adn" || $from == "views_total_light_adn"){?>
								  <!-- <td ><?php //echo  number_format((int) $row[estimated_revenue]); ?></td> -->
		                         <td class="dollar"><?php echo number_format($row[net_revenue],2); ?></td>
								  <td ><?php echo  number_format((int) $row[net_impressions]); ?></td>

		                    	<?php } ?> 
							

				                    </tr>	
							<?php 

							$totalSpent =  $last_row['sp'];
							$totalRev =  $last_row['tot_rev'];
							$totalImp =  $last_row['nr'];
							$totalReq =  $last_row['req'];
							$totalconversionsRevenue = $last_row['revenue'];


						}
						?>
                    </tbody>


                    <tfoot>
                      <tr>

                      	<?php if($g=='2') {echo '<th></th>';} ?>
                      	<?php if($g=='10') {echo '<th></th>';} ?>
                        <th></th>
                         <!-- <th><?php //echo  number_format($totalReq); ?> </th> -->
                        <?php	if($g=='5'){ echo '<th></th>';} ?>
                        <th><?php echo  number_format($totalImp); ?> </th>
                        <th></th>
                        <th></th>
                        <?php if($from == "views_total_adn" || $from == "views_total_light_adn"){ echo'<th class="dollar">'.number_format($totalRev,2).'</th>'; } ?>
                        <th class="dollar"><?php echo number_format( $totalSpent,2);?></th>
                        <?php if($conversionField) {  ?>
	                        <th><?php echo $totalconversions; ?></th>
	                        <th class="dollar"><?php echo number_format($totalconversionsRevenue,2); ?></th>
	                        <th></th>
	                        <th></th>
	                        <th></th>
						<?php } ?>
						<?php if($from == "views_total_adn" || $from == "views_total_light_adn"){ ?>
 								<!-- <th ><?php //echo number_format($totalEstRev); ?></th> -->
 							 <th class="dollar"><?php echo number_format($totalNetRev,2); ?></th>
 								<th ><?php echo number_format($totalNetImp); ?></th>
                       	<? } ?> 

                      </tr>
                    </tfoot>
				</table>
				