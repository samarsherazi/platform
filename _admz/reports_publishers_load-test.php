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
// exit;
// print_r(count($country));exit;
?>
<?
	$daterange = (int)$_REQUEST['daterange'];
	$domain = (int)$_REQUEST['sid'];
	$group = (int)$_REQUEST['group'];
	$conversionField = (int)$_REQUEST['conversion'];
?>
                <!-- <div id="charts"></div> -->
	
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
							 //echo "w:$where r:".$_REQUEST['where'];
							 //print_r($where_array);
							 $val = $_REQUEST['val'];
							 $val_array = explode(",", $val);
							 $operator = $_REQUEST['operator'];
							 $paid = (int)$_REQUEST['paid'];
							 
							if($g=='2') { 
								 $from = 'views_total';
							}

							 if($daterange[0]==$daterange[1]){ 

							 	$daterangeclause = " WHERE $from.date='".$daterange[0]."' ";  
							 	$daterangeclausePostback = "WHERE postback.date='".$daterange[0]."' ";      

							 }
							 else { 

							 	$daterangeclause = " WHERE $from.date BETWEEN '".$daterange[0]."' AND '".$daterange[1]."' ";  
							 	$daterangeclausePostback  = "WHERE  postback.date BETWEEN '".$daterange[0]."' AND '".$daterange[1]."' "; 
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
										 			$whereclausePost.= 	" AND  postback.date='".$val_array[$ind]."'";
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
							 $whereclausePost.= " ".$extra." "; 


							// print_r($whereclausePost);exit;
							 $join_clause = $extra_column = $extra_clause = $extra_data =  $final_extra_data = $postback_extra_data = $limit = '';
							 

							if($conversionField){
								 if($paid=='0'){ $whereclause.=" AND ($from.paid='0' OR $from.paid='1') "; }
								 
								 if($group=='1') {
								 	 $whereclause.= " GROUP BY $from.date "; 
									$group ='';
								 	 $groupForData = 'date'; 
								 	 $groupForFinal = 'date'; 
								 	 $sortfinal='final_result.date';
								 	 if($conversionField){ 
								 	 	$whereclausePostback .= "  GROUP BY  postback.date ";
								 	 }
								 }
								 // else if($g=='2') { 
								 // 	$whereclause.= " GROUP BY $from.domain "; 
								 // 	$group=$from.'.domain,';
								 // 	$groupPostback='postback.sub_id AS domain,'; 
								 // 	$groupfinal='final_result.domain';  
								 // 	$groupForData = 'domain'; 
								 // 	$groupForFinal = 'domain'; 
								 // 	$final_extra_data = ", final_result.publisher ,";  
								 // 	$postback_extra_data= "postback.publisher_id ,"; 
								 // 	$extra_data="$from.publisher, ";
								 // 	if($conversionField){ 
								 // 		$whereclausePostback .= "  GROUP BY  postback.sub_id "; 
								 // 	}
								 // }
								 else if($g=='2') { 
								 	$from = 'views_total';
								 	$whereclause2 = $whereclause;
								 	$whereclause.= " GROUP BY $from.domain "; 
								 	$group=$from.'.domain,'; 
								 	$groupPostback='postback.sub_id AS domain,'; 
								 	$groupfinal='final_result.domain'; 
								 	$sortfinal='final_result.domain'; 
								 	$groupForData = 'domain'; 
								 	$groupForFinal = 'domain '; 
								 	$final_extra_data = ", final_result.publisher ,"; 
								 	$postback_extra_data= "postback.publisher_id ,"; 
								 	$extra_data="$from.publisher, ";   
								 	if($conversionField){ 
								 		$whereclausePostback .= "  GROUP BY  postback.sub_id "; 
									}
									$limit = " limit 0, 1000 ";
								}else if($g=='3') { 
									$whereclause.= " GROUP BY $from.country "; 
									$group=$from.".country,";
									$groupPostback='postback.county AS country,'; 
									$groupfinal='final_result.country,';  
									$sortfinal='final_result.country';  
									$groupForData = 'country'; 
									$groupForFinal = 'country'; 
									if($conversionField){  
										$whereclausePostback .= "  GROUP BY  postback.county ";
									}
								}else if($g=='4') { 
								 	$whereclause.= " GROUP BY $from.category "; 
								 	$group=$from.'.category,';
								 	$groupPostback='postback.category_id AS category,'; 
								 	$groupfinal='final_result.category,';  
								 	$sortfinal='final_result.category,';  
								 	$groupForData = 'category';  
								 	$groupForFinal = 'category';  
								 	if($conversionField){
								 		 $whereclausePostback .= "  GROUP BY  postback.category_id ";
									}
								}else if($g=='5') { 
								 		$whereclause.= " GROUP BY $from.browser, $from.browser_version "; 
								 	$group=$from.'.browser,';
								 	$groupPostback='postback.browser_id AS browser,'; 
								 	$groupfinal='final_result.browser';
								 	$sortfinal='final_result.browser';
								 	$groupForData = 'browser';  
								 	$groupForFinal = 'browser , browser_version';  
								 	$extra_data="$from.browser_version, "; 
								 	$final_extra_data = ",final_result.browser_version ,"; 
								 	$postback_extra_data= "postback.browser_version ,"; 
								 	if($conversionField){ 
								 		$whereclausePostback .= "  GROUP BY  postback.browser_id AND postback.browser_version ";
									}
								}else if($g=='6') { 
								 		$whereclause.= " GROUP BY $from.os "; 
								 	$group=$from.'.os,';
								 	$groupPostback='postback.os_id AS os,'; 
								 	$groupfinal='final_result.os,'; 
								 	$sortfinal='final_result.os,'; 
								 	$groupForData = 'os'; 
								 	$groupForFinal = 'os'; 
								 	if($conversionField){  
								 		$whereclausePostback .= "  GROUP BY  postback.os_id  "; 
									}
								}else if($g=='7') { 
								 	$whereclause.= " GROUP BY $from.origin ";
								 	$group=$from.'.origin,'; 
								  	$groupPostback="''  AS orign,"; 
								 	$groupfinal='final_result.origin,'; 
								 	$sortfinal='final_result.origin,'; 
								 	$groupForData = 'origin'; 
								 	$groupForFinal = 'origin'; 
								 	if($conversionField){  
								 		$whereclausePostback .= "  GROUP BY  postback.os_id  ";
									}
								}else if($g=='8') { 
									$whereclause.= " GROUP BY $from.publisher "; 
									$group=$from.'.publisher,'; 
									$groupPostback=' postback.publisher_id AS publisher,'; 
									$groupfinal='final_result.publisher';  
									$sortfinal='final_result.publisher';  
									$groupForData = 'publisher'; 
									$groupForFinal = 'publisher'; 
								
									$final_extra_data = " , final_result.publisherfeedname  ,"; 
									$postback_extra_data= " '' AS publisherfeedname  ,"; 
									$extra_data="publishers.publisherfeedname, ";      
									$extra_data='publishers.publisherfeedname, '; 
									$join_clause = " left join publishers on $from.publisher = publishers.id "; 
									if($conversionField){  
										$whereclausePostback .= " GROUP BY postback.publisher_id ";
									}
								}else if($g=='9') { 
								 	$whereclause.= " GROUP BY $from.advertiser "; 
								 	$groupPostback=' postback.advertiser_id AS advertiser,'; 
								 	$groupfinal='final_result.advertiser,'; 
								 	$sortfinal='final_result.advertiser'; 
								 	$group=$from.'.advertiser AS advertiser,';   
								 	$groupForData = 'advertiser'; 
								 	$groupForFinal = 'advertiser'; 
								 	if(
								 		$conversionField){ 
								 		$whereclausePostback .= " GROUP BY  postback.advertiser_id  ";
									}
								}else if($g=='10') { 
								 	$whereclause.= " GROUP BY $from.campaign "; 
								 	$groupPostback=' postback.campaign_id AS campaign,'; 
								 	$groupfinal='final_result.campaign,'; 
								 	$sortfinal='final_result.campaign'; 
								 	$group=$from.'.campaign,';  
								 	$groupForData = 'campaign'; 
								 	$groupForFinal = 'campaign'; 
								 	if($conversionField){ 
								 		$whereclausePostback .= " GROUP BY  postback.campaign_id  ";
									}
								}
								else { die(); }



							 
							 if($from == "views_total"|| $from == "views_total_light"){ $extra_clause = ", SUM($from.rpm) AS `tot_rev` , SUM(`net_revenue`) AS `net_revenue` , SUM(`net_impressions`) AS `net_impressions`, SUM(`estimated_revenue`) AS `estimated_revenue`"; }
							 


								 $query = "SELECT final_result.date, $groupfinal $final_extra_data SUM(final_result.req_raw) AS `req_raw`, SUM(final_result.nr) AS `nr`,SUM(final_result.net_revenue) AS `net_revenue`, SUM(final_result.net_impressions) AS `net_impressions`, SUM(final_result.estimated_revenue) AS `estimated_revenue`, SUM(final_result.req) AS `req` ,SUM(final_result.sp) AS `sp` , SUM(final_result.tot_rev) AS `tot_rev`, SUM(final_result.count) AS `count` , SUM(final_result.revenue) AS `revenue`  FROM (
								           (SELECT $from.date , $group $extra_data  SUM($from.requests) AS `req` ,  SUM($from.requests_raw) AS `req_raw`,  SUM($from.impressions) AS `nr`, SUM($from.net_revenue) AS `net_revenue` , SUM($from.net_impressions) AS `net_impressions` , SUM($from.estimated_revenue) AS `estimated_revenue` ,   SUM($from.cpm) AS `sp` , SUM($from.rpm) AS `tot_rev` , 0 `count` , 0 AS `revenue` FROM $from $join_clause $daterangeclause  $whereclause ORDER BY `nr` DESC $limit)
									UNION
											(SELECT postback.date, $groupPostback $postback_extra_data 0 AS `req_raw`, 0 AS `nr`,  0 AS `net_revenue` , 0 AS `net_impressions`, 0 AS `estimated_revenue`, 0 AS `sp` , 0 AS `req` , 0 AS `tot_rev` , COUNT(postback.id) AS `count` , SUM(postback.conversion_value) AS `revenue` FROM `postback`  $daterangeclausePostback $whereclausePost $whereclausePostback  ORDER BY `nr` DESC $limit)) final_result GROUP BY $groupForFinal  ORDER BY $sortfinal ASC $limit";
								
								 // print_r($query);
								// IF GROUP BY SUBID ADD SECOND QUERY 
								if($g == '2'){				
									$query2 = "SELECT  SUM(final_result.req_raw) AS `req_raw`, SUM(final_result.nr) AS `nr`,  $groupfinal $final_extra_data SUM(final_result.req) AS `req` ,SUM(final_result.net_revenue) AS `net_revenue`, SUM(final_result.net_impressions) AS `net_impressions`, SUM(final_result.estimated_revenue) AS `estimated_revenue`,  SUM(final_result.sp) AS `sp` , SUM(final_result.tot_rev) AS `tot_rev`, SUM(final_result.count) AS `count` , SUM(final_result.revenue) AS `revenue`  FROM (
									           (SELECT   SUM($from.requests_raw) AS `req_raw`, SUM($from.impressions) AS `nr`, $group $extra_data SUM($from.requests) AS `req` , SUM($from.net_revenue) AS `net_revenue` , SUM($from.net_impressions) AS `net_impressions` , SUM($from.estimated_revenue) AS `estimated_revenue` ,  SUM($from.cpm) AS `sp` , SUM($from.rpm) AS `tot_rev` , 0 `count` , 0 AS `revenue` FROM $from $join_clause $daterangeclause  $whereclause2 ORDER BY `nr` DESC )
										UNION
												(SELECT 0 AS `req_raw`, 0 AS `nr`, $groupPostback $postback_extra_data 0 AS `req`, 0 AS `net_revenue` , 0 AS `net_impressions`, 0 AS `estimated_revenue`,  0 AS `sp` , 0 AS `tot_rev` , COUNT(postback.id) AS `count` , SUM(postback.conversion_value) AS `revenue` FROM `postback`  $daterangeclausePostback $whereclausePost   ORDER BY `nr` DESC)) final_result  ORDER BY $sortfinal ASC ";			
								 // print_r($query2);exit;		
								//mail("fabricio@yeesshh.com", "q 2", "$query2");								 	
									$last_row = mysql_fetch_assoc(mysql_query($query2));
								 // print_r($last_row);exit;

								}		


								$title_group = ($groupForData=="domain")?"subid":$groupForData;
						 		if($g=='2') { $extra_column = "<th>Publisher</th>"; } 	

							 		

							}else{

								$limit = "";
								
								if($paid=='0'){ $whereclause.=" AND (`paid`='0' OR `paid`='1') "; }
							 
								if($group=='1') { $whereclause.= " GROUP BY `date` "; $group='date'; }
								else if($g=='2') { $from = 'views_total'; $whereclause2 = $whereclause;     $whereclause.= " GROUP BY `domain` "; $group='domain'; $extra_data='`publisher`, '; $limit = " limit 0, 1000 ";}
								else if($g=='3') { $whereclause.= " GROUP BY `country` "; $group='country'; }
								else if($g=='4') { $whereclause.= " GROUP BY `category` "; $group='category'; }
								else if($g=='5') { $whereclause.= " GROUP BY `browser`, `browser_version` "; $group='browser'; $extra_data='`browser_version`, ';}
								else if($g=='6') { $whereclause.= " GROUP BY `os` "; $group='os'; }
								else if($g=='7') { $whereclause.= " GROUP BY `origin` "; $group='origin'; }
								else if($g=='8') { $whereclause.= " GROUP BY `publisher` "; $group='publisher'; $extra_data='publishers.publisherfeedname, '; $join_clause = " left join publishers on publisher = publishers.id ";}
								else if($g=='9') { $whereclause.= " GROUP BY `advertiser` "; $group='advertiser'; }
								else if($g=='10') { $whereclause.= " GROUP BY `campaign` "; $group='campaign'; }
								else { die(); }

								if($from == "views_total" || $from == "views_total_light"){ $extra_clause = ', SUM(`rpm`) AS `tot_rev` , SUM(`net_revenue`) AS `net_revenue` , SUM(`net_impressions`) AS `net_impressions`, SUM(`estimated_revenue`) AS `estimated_revenue`'; }
								 
							 	$query = "SELECT $extra_data `".$group."`, sum(impressions) AS `nr` , SUM(`requests_raw`) AS `req_raw`,SUM(`requests`) AS `req` , SUM(`cpm`) AS `sp` $extra_clause FROM `".$from."` FORCE INDEX (idx_date_paid) ".$join_clause." ".$daterangeclause."  ".$whereclause." ORDER BY  ".$group." ASC ".$limit; 
							 	// print_r($query);exit;
							 	// 	$to = "fabricio@yeesshh.com";
									// $headers = "From: root@popeyeads.net";

									// $subject = "Query";
									// $txt = "Mysql Error: $str_error \n QueryArray:     ".print_r($query, true)." \n ";

									// mail($to,$subject,$txt,$headers);



							 	// IF GROUP BY SUBID ADD SECOND QUERY	
								if($g == '2'){
									$query2 = "SELECT  sum(impressions) AS `nr`, SUM(`requests_raw`) AS `req_raw`, SUM(`requests`) AS `req` , SUM(`cpm`) AS `sp` $extra_clause FROM `".$from."` ".$join_clause." ".$daterangeclause." ".$whereclause2." ORDER BY ".$group." ASC ";
									//mail("fabricio@yeesshh.com", "q 3", "$query2");													
									$last_row = mysql_fetch_assoc(mysql_query($query2));

								  // print_r($query2);exit;
								}		
								
								$title_group = ($group=="domain")?"subid":$group;
								$groupForData = $group;
							 		if($g=='2') { $extra_column = "<th>Publisher</th>"; }
								 	
							}	
// print_r($query);exit;
							
						?>
						
						<table id="websites " class="table table-bordered table-hover <?php if($g=='8') { ?> publisher_table_div <?php } ?>" data-graph-container="#charts" data-graph-type="column" data-graph-legend-disabled="1" data-graph-height="300" data-graph-yaxis-2-opposite="1">
				
                    <thead>
                      <tr>
                      	<?=$extra_column;?>
                      	<?php if($g=='10'){ ?>
                        	<th >Campaign ID</th>
                        <?php } ?>
                        <th data-graph-type="line" class="sum" ><?=ucfirst($title_group);?></th>
                        <?php if($g=='5'){ ?>
                        	<th >Browser Version</th>
                        <?php } ?>	

                        <th >Impressions</th>

                        <?php if($g!='8') { ?>

                        	<?php if($from == "views_total" || $from == "views_total_light"){ echo '<th>eRPM</th>';} ?>
                        	<?php if($from == "views_total" || $from == "views_total_light"){ echo '<th data-graph-type="line" class="sum">Gross Revenue</th>';}  ?>

                       <?php  } ?>

                        
                        <th >eCPM</th>
                        


                        <th data-graph-type="line" class="sum" title="Verified numbers, fully available 3PM day +1">Cost</th>
                          <?php if($conversionField) { ?>
	                        <th data-graph-type="line" class="sum">Conversions</th>
	                        <th data-graph-type="line" class="sum">Conversions Revenue</th>
	                        <th data-graph-type="line" class="sum">RPM</th>
	                        <th data-graph-type="line" class="sum">Average CPA</th>
	                        <th data-graph-type="line" class="sum">CR%</th>
	                      	


                       <?php }  if($from == "views_total" || $from == "views_total_light"){?>
								<!-- <th data-graph-type="line" class="sum" title="Verified numbers, fully available 3PM day +1">Estimated Revenue</th> -->
		                        <th data-graph-type="line" class="sum" title="Verified numbers, fully available 3PM day +1">Net Revenue</th>
								<th data-graph-type="line" class="sum" title="Verified numbers, fully available 3PM day +1">Net Impressions</th>

	                    	<?php } ?> 
                      </tr>
                    </thead>
                   
                    <tbody>
						<?
							//mail("fabricio@yeesshh.com", "q 4", "$query");	
							$a = mysql_query($query);
							$totalImp = $totalConv = $totalRev = $totalReqRaw =$totalNetRev = $totalNetImp = $totalReq =  $totalCpm = $totalRpm = $totalSpent = $totalEstRev = $totalconversions =  $totalconversionsRevenue = 0; 
                        // echo mysql_num_rows($a);
							while($row=mysql_fetch_array($a))

	// This loop is working for group wise expect group number 2 -----------------------------------------------------------------------

							{

								$impersion_asdsa = $row[nr];

								if($impersion_asdsa > 0){

								


										$totalImp = $totalImp+$row["nr"];	
										$totalReq = $totalReq+$row["req"];	
										$totalReqRaw = $totalReqRaw+$row["req_raw"];	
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

								

										if($from == "views_total" || $from == "views_total_light"){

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

										if($g=='1') { 

											$sttime = strtotime($row[date]); $gr = date("Y/m/d",$sttime); 

										}
													//else if($g=='2') { $gr = mysql_fetch_assoc(mysql_query("SELECT `domain` FROM `websites` WHERE `id`='$row[domain]'")); $gr = $gr[domain].'('.$row[domain].')'; }
										else if($g=='2') { 
											$gr = $row[domain]; 
										}
												// else if($g=='3') { $gr = $country[$row[$groupForData]]; }
										else if($g=='3') { 

											$gr = $country[$row[$groupForData]] ? : $row[$groupForData]; 

										}
										else if($g=='4') { 

											$gr = $category[$row[$groupForData]]; 

										}
										else if($g=='5') { $gr = $browser[$row[$groupForData]]; }
										else if($g=='6') { $gr = $os[$row[$groupForData]]; }
										else if($g=='7') { $gr = $origin[$row[$groupForData]]; }
										else if($g=='8') { $gr = mysql_fetch_assoc(mysql_query("SELECT `username` FROM `users` WHERE `id`='$row[publisher]'")); $gr = $gr[username].'('.$row[publisher].')'; }
										else if($g=='9') { $gr = mysql_fetch_assoc(mysql_query("SELECT `username` FROM `users` WHERE `id`='$row[advertiser]'")); $gr = $gr[username].'('.$row[advertiser].')'; }
										else if($g=='10') { 

											$gr = mysql_fetch_assoc(mysql_query("SELECT `title` FROM `campaigns` WHERE `id`='$row[campaign]'"));



											 $tr = $row[campaign];
											 // $gr = $gr[title].'('.$row[campaign].')'; 
											 if($tr == 0 || empty($tr) || $tr == null){ $gr = "Unsold"; } 
			                                 else { $gr = $gr[title]; } 
											 echo '<td>'.$tr.'</td>';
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
													echo '<td><a href="reports_publishers.php?&daterange='.$dtrng.'&where='.$where_pub_url.'&val='.$val_pub_url.'">'.$row[publisher].'</a></td>';										
												}else{
													echo '<td>'.$row[publisher].'</td>';	
												}
												
											}
											if(count($where_array) < $max_filters && ($where_url != "" || $where == "")){

												if($g=='10'){
													echo '<td> <a href="../account_advertiser_edit_campaign.php?id='.$tr.'" target="_BLANK" ><i class="fa fa-external-link"></i> &nbsp;&nbsp;</a>   <a href="reports_publishers.php?&daterange='.$dtrng.'&where='.$where_url.'&val='.$val_url.'">';
													if($g == 8){
														echo $row["publisherfeedname"]." ";
													}
													echo $gr.'</a></td>';
												}else if($g=='8'){
													echo '<td><a href="websites_edit.php?id='.$row[publisher].'" target="_BLANK" ><i class="fa fa-external-link"></i> &nbsp;&nbsp;</a>   <a href="reports_publishers.php?&daterange='.$dtrng.'&where='.$where_url.'&val='.$val_url.'">';
													if($g == 8){
														echo $row["publisherfeedname"]." ";
													}
													echo $gr.'</a></td>';
												}
												else{
													echo '<td><a href="reports_publishers.php?&daterange='.$dtrng.'&where='.$where_url.'&val='.$val_url.'">';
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
								
											echo '
											<td>'.number_format($row[nr]).'</td>'.$rpm;
											if($g!='8'){ 
												echo ' <td class="dollar">'.$cpm.'</td>
												'.$tot_rev;
											}
											
											
											echo '<td class="dollar">'.number_format($row[sp],2).'</td>';


											if($conversionField) { 
												echo '<td>'.$conversionsCount.'</td>
												<td class="dollar">'.number_format($row[revenue],2).'</td>
												<td class="dollar">'.number_format($rpmPostback,2).'</td>
												<td class="dollar">'.number_format($avgCPA,6).'</td>
												<td>'.number_format($cr,2).'%</td>';
											}

											if($from == "views_total" || $from == "views_total_light"){?>
											 
					                         <td class="dollar"><?php echo number_format($row[net_revenue],2); ?></td>
											  <td ><?php echo  number_format((int) $row[net_impressions]); ?></td>

					                    	<?php } 
							
									echo '</tr>';
								}
							}

// This loop is working for group wise expect group number 2 -----------------------------------------------------------------------


// For g 2 group -------------------------------------------------------------------------
							if($g == 2)
								{
												$totalCpmLastRow  = ($last_row[sp] - $totalSpent) / ($last_row[nr] - $totalImp) * 1000;
												$totalCpmLastRow = number_format($totalCpmLastRow,2);								
												$totalAvgCPA =  ($last_row['count'] > 0) ? (number_format($last_row[tot_rev],2)/ $last_row['count']) : 0;
												$totalCr =  ($last_row['count']/$last_row['nr'])*100;

												$lastRpmPostback = ($last_row['revenue'] -  $totalconversionsRevenue) /  ( $last_row['count'] - $totalconversions ) * 1000 ;
												$lastAvgCPA =  ( $last_row['count'] - $totalconversions ) ? ( ( $last_row['count'] - $totalconversions ) / ( $last_row['nr'] - $totalImp ) ) : 0 ;  
												$lastCr = (( $last_row['count'] - $totalconversions ) / ( $last_row['nr'] - $totalImp )) * 100; 

												if($from == "views_total" || $from == "views_total_light"){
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
				                        <td><?php echo (int) ($last_row['req_raw'] - $totalReqRaw ); ?> </td>
				                        <td><?php echo (int) ($last_row['req'] - $totalReq ); ?> </td>
				                        <td><?php echo (int) ($last_row['nr'] - $totalImp ); ?> </td> 
				                        <td class="dollar"><?php print_r($last_row_rpm); ?></td>
				                        <td class="dollar"><?php print_r($totalCpmLastRow); ?></td>
				                        <?php if($from == "views_total" || $from == "views_total_light"){ echo'<td class="dollar">'.number_format($last_row['tot_rev'] - $totalRev,2).'</td>'; } ?>
				                        <td class="dollar"><?php echo number_format($last_row['sp'] - $totalSpent,2);?></td>
				                        <?php if($conversionField) {  ?>
					                        <td><?php echo $last_row['count'] - $totalconversions; ?></td>
					                        <td class="dollar"><?php echo number_format($last_row['revenue'] - $totalconversionsRevenue,2); ?></td>
					                        <td class="dollar"><?php echo number_format($lastRpmPostback,2);  ?></td>
					                        <td class="dollar"><?php echo number_format($lastAvgCPA,2);  ?></td>
					                        <td><?php echo number_format($lastCr,2);  ?>% </td>
										<?php } 
										if($from == "views_total" || $from == "views_total_light"){?>
										<!-- 	<td ><?php //echo number_format($last_row[estimated_revenue]-$totalEstRev); ?></td> -->
											 <td class="dollar"><?php echo number_format(($last_row[net_revenue]-$totalNetRev),2); ?></td>
											<td ><?php echo number_format($last_row[net_impressions]-$totalNetImp); ?></td>

					                    <?php }  ?>
				                    </tr>	
									<?php 

										$totalSpent =  $last_row['sp'];
										$totalRev =  $last_row['tot_rev'];
										$totalImp =  $last_row['nr'];
										$totalReq =  $last_row['req'];
										$totalReqRaw =  $last_row['req_raw'];
			                            $totalNetImp =  $last_row['net_impressions'];
			                            $totalNetRev =  $last_row['net_revenue'];
			                            $totalEstRev =  $last_row['estimated_revenue'];
										$totalconversionsRevenue = $last_row['revenue'];


								}

// For g 2 group -------------------------------------------------------------------------
						?>
                    </tbody>


                    <tfoot>
                      <tr>

                      	<?php if($g=='2') {echo '<th></th>';} ?>
                      	<?php if($g=='10') {echo '<th></th>';} ?>
                        <th></th>
                     
                        <?php	if($g=='5'){ echo '<th></th>';} ?>
                        <th><?php echo  number_format($totalImp); ?> </th>
                        <th></th>
                        <?php

                        if($g!='8'){ ?>
                        <th></th>
                        <?php if($from == "views_total" || $from == "views_total_light"){ echo'<th class="dollar">'.number_format($totalRev,2).'</th>'; } }?>
                        <th class="dollar"><?php echo number_format( $totalSpent,2);?></th>
                        
                        <?php if($conversionField) {  ?>
	                        <th><?php echo $totalconversions; ?></th>
	                        <th class="dollar"><?php echo number_format($totalconversionsRevenue,2); ?></th>
	                        <th></th>
	                        <th></th>
	                        <th></th>
						<?php } ?>

						<?php if($from == "views_total" || $from == "views_total_light"){ ?>
 						 <!-- <th ><?php //echo number_format($totalEstRev); ?></th> -->
 			             <th class="dollar"><?php echo number_format($totalNetRev,2); ?></th>
 						 <th ><?php echo number_format($totalNetImp); ?></th>
                       	<? } ?> 

                      </tr>
                    </tfoot>
				</table>
				