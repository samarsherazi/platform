<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
//if($q[username]!='tgves' && $q[username]!='t.bogdan') { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
if(($q[usertype]!='admin') && ($q[usertype]!='account_manager'))    { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
if($q[status]=='Banned') { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
// $stdate = date("Ymd",strtotime("-1 days"));
$stdate = date("Ymd");
?>

            <div class="col-md-12">
            <div class="box box-danger">
				  <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Statistics</h3>
				    <div class="box-tools pull-right">
					<? $lss = mysql_fetch_assoc(mysql_query("SELECT * FROM `supportstatus` WHERE `id`='1'")); ?>
					<a class="btn <? if($lss[status]=='Online'){ echo 'btn-success'; } else { echo 'btn-danger'; } ?> btn-sm" href="live_support_toggle.php">Live support: <b><?=$lss[status];?></b></a>
				    </div><!-- /.box-tools -->
				  </div><!-- /.box-header -->
            <div class="box-body with-border">
					<div class="col-md-12" style="padding-left:0px;padding-right:0px;">
						<table class="table table-bordered table-hover" style="margin:0px;">
							<thead>
								<tr>
									<th>Date</th>
									<th>Net Impressions</th>
									<th>Estimated Impressions</th>
									<th>Gross Impressions</th>
									<th>Publisher Net Cost</th>
									<th>Publisher Gross Cost</th>
									<th>Net Revenue</th>
									<th>Gross Revenue</th>
									<th>Gross Margin</th>
								</tr>
							</thead>
							<tbody>
								<?

								$today = date("Ymd");
								$yesterday = date("Ymd",strtotime("-1 days"));

								$statisticWhere = $groupBy = "";
								if($q[usertype]=='account_manager'){
									



									$statisticWhere =  " WHERE ( `date`='".$today."' AND (`publisher_owner` = '".$q[username]."' OR `advertiser_owner` = '".$q[username]."') OR (`date`='".$yesterday."' AND (`publisher_owner` ='".$q[username]."' OR `advertiser_owner` = '".$q[username]."') ) ) ";
									$groupBy = " GROUP BY date ";
								}else{
									$statisticWhere =  " WHERE `date`='".$yesterday."'  OR `date`='".$today."'";
									$groupBy = " GROUP BY date";
								}

								
								
							
								$today = mysql_query("SELECT date ,sum(net_cost) as net_cost , sum(net_impressions) as net_impressions , sum(estimated_impressions) as estimated_impressions  , sum(gross_impressions) as gross_impressions  , sum(gross_cost) as gross_cost  , sum(net_revenue) as net_revenue  , sum(gross_revenue) as gross_revenue  , sum(gross_margin) as gross_margin  FROM `general_stats_tmp`  ".$statisticWhere." ".$groupBy." ");
								// $yesterday = mysql_query("SELECT * FROM `general_stats_tmp` WHERE `date`='$yesterday'");
								

								
								while ($row = mysql_fetch_assoc($today)) {
									$timestamp = substr( $row[date], 0, 4) .'-'. substr( $row[date], 4, 2) .'-'. substr( $row[date], 6, 2);
 									$date = date('M-d', strtotime($timestamp));

										echo '<tr>
										<td>'.$date.'</td>
										<td>'.number_format($row[net_impressions]).'</td>
										<td>'.number_format($row[estimated_impressions]).'</td>
										<td>'.number_format($row[gross_impressions]).'</td>
										<td>$'.$row[net_cost].'</td>
										<td>$'.$row[gross_cost].'</td>
										<td>$'.$row[net_revenue].'</td>
										<td>$'.$row[gross_revenue].'</td>
										<td>$'.$row[gross_margin].'</td>
									  </tr>';
								}

								// echo '<tr>
								// 		<td>'.date("d-M").'</td>
								// 		<td>'.number_format($today[net_impressions]).'</td>
								// 		<td>'.number_format($today[estimated_impressions]).'</td>
								// 		<td>'.number_format($today[gross_impressions]).'</td>
								// 		<td>$'.$today[net_cost].'</td>
								// 		<td>$'.$today[gross_cost].'</td>
								// 		<td>$'.$today[net_revenue].'</td>
								// 		<td>$'.$today[gross_revenue].'</td>
								// 		<td>$'.$today[gross_margin].'</td>
								// 	  </tr>';

								// echo '<tr>
								// 		<td>'.date("d-M",strtotime("-1 days")).'</td>
								// 		<td>'.number_format($yesterday[net_impressions]).'</td>
								// 		<td>'.number_format($yesterday[estimated_impressions]).'</td>
								// 		<td>'.number_format($yesterday[gross_impressions]).'</td>
								// 		<td>$'.$yesterday[net_cost].'</td>
								// 		<td>$'.$yesterday[gross_cost].'</td>
								// 		<td>$'.$yesterday[net_revenue].'</td>
								// 		<td>$'.$yesterday[gross_revenue].'</td>
								// 		<td>$'.$yesterday[gross_margin].'</td>
								// 	  </tr>';
								
								?>
							</tbody>
						</table>
					</div>

					
					

				</div>
           	</div>
           	</div>
            </div>

			<?php
				$publisherWhere = "";
				if($q[usertype]=='account_manager'){
					$publisherWhere =  "AND `publisher_owner`= '".$q['username']."'";
					$countryWhere =  "WHERE `publisher_owner`= '".$q['username']."'";
				}

				// echo("SELECT `publisher`, sum(impressions) as `cnt` FROM `view_total_tmp` WHERE `date`='$stdate' ".$publisherWhere ." AND (`paid`='0' or `paid`='1') GROUP BY `publisher` ORDER BY sum(impressions) DESC");exit;
			?>



            <div class="col-md-6">
            <div class="box box-danger">
				  <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Top publishers today (Valid)</h3>
				    <div class="box-tools pull-right">
				      <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
				    </div><!-- /.box-tools -->
				  </div><!-- /.box-header -->
            <div class="box-body with-border">
				<div class="col-md-12">
					
					<?
					$tr='';
					$a = mysql_query("SELECT `publisher`, sum(impressions) as `cnt` FROM `view_total_tmp` WHERE `date`='$stdate' ".$publisherWhere ." AND (`paid`='0' or `paid`='1') GROUP BY `publisher` ORDER BY sum(impressions) DESC");
					while($row=mysql_fetch_array($a)){
					$pb = mysql_fetch_assoc(mysql_query("SELECT `id` FROM `publishers` WHERE `id`='$row[publisher]'"));
					$tr .= '<tr><td>'.$pb[publisher].'('.$row[publisher].')</td><td data-graph-name="'.$pb[publisher].'('.$row[publisher].')">'.$row[cnt].'</td></tr>';
					}
					?>
						
						<? if($tr){ ?>
					
							<table class="highchart" data-graph-container-before="1" data-graph-type="pie" style="display:none" data-graph-datalabels-enabled="1">
							    <thead>
							        <tr>                                  
							            <th>Publisher</th>
							            <th>Views</th>
							        </tr>
							     </thead>
							     <tbody>
									<?=$tr;?>
							    </tbody>
							</table>
						<? } ?>

				</div>
           	</div>
           	</div>
            </div>


            <div class="col-md-6">
            <div class="box box-danger">
				  <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Top publishers today (RAW)</h3>
				    <div class="box-tools pull-right">
				      <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
				    </div><!-- /.box-tools -->
				  </div><!-- /.box-header -->
            <div class="box-body with-border">
				<div class="col-md-12">
					
					<?
						$tr='';
						$a = mysql_query("SELECT `publisher`, sum(impressions) as `cnt` FROM `view_total_tmp` WHERE `date`='$stdate' ".$publisherWhere ."  GROUP BY `publisher` ORDER BY sum(impressions) DESC");
						while($row=mysql_fetch_array($a)){
						$tr .= '<tr><td>('.$row[publisher].')</td><td data-graph-name="('.$row[publisher].')">'.$row[cnt].'</td></tr>';
						}
					?>
					
						<? if($tr){ ?>
							<table class="highchart" data-graph-container-before="1" data-graph-type="pie" style="display:none" data-graph-datalabels-enabled="1">
							    <thead>
							        <tr>                                  
							            <th>Publisher</th>
							            <th>Views</th>
							        </tr>
							     </thead>
							     <tbody>
									<?=$tr;?>
							    </tbody>
							</table>
						<? } ?>
				</div>
           	</div>
           	</div>
            </div>




            <div class="col-md-6">
            <div class="box box-danger">
				  <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Top countries today (Valid)</h3>
				    <div class="box-tools pull-right">
				      <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
				    </div><!-- /.box-tools -->
				  </div><!-- /.box-header -->
            <div class="box-body with-border">
				<div class="col-md-12">
					
					<?
					$tr='';
					$a = mysql_query("SELECT `country`, sum(impressions) as `cnt` FROM `view_total_tmp` WHERE `date`='$stdate' ".$publisherWhere ."  AND (`paid`='0' or `paid`='1') GROUP BY `country` ORDER BY sum(impressions) DESC");
					while($row=mysql_fetch_array($a)){
					$tr .= '<tr><td>'.$country[$row[country]].'</td><td data-graph-name="'.$country[$row[country]].'">'.$row[cnt].'</td></tr>';
					}
					?>
					
						<? if($tr){ ?>							
							<table class="highchart" data-graph-container-before="1" data-graph-type="pie" style="display:none" data-graph-datalabels-enabled="1">
							    <thead>
							        <tr>                                  
							            <th>Country</th>
							            <th>Views</th>
							        </tr>
							     </thead>
							     <tbody>
									<?=$tr;?>
							    </tbody>
							</table>
						<? } ?>				
				</div>
           	</div>
           	</div>
            </div>
            
            
            <div class="col-md-6">
            <div class="box box-danger">
				  <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Top countries today (RAW)</h3>
				    <div class="box-tools pull-right">
				      <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
				    </div><!-- /.box-tools -->
				  </div><!-- /.box-header -->
            <div class="box-body with-border">
				<div class="col-md-12">
					
					<?
					$tr='';
					$a = mysql_query("SELECT `cc`, sum(`imp`) as `cnt` FROM `views_track_tmp` ".$countryWhere ." GROUP BY `cc` ORDER BY sum(`imp`) DESC");
					while($row=mysql_fetch_array($a)){
					$tr .= '<tr><td>'.$country[$row[cc]].'</td><td data-graph-name="'.$country[$row[cc]].'">'.$row[cnt].'</td></tr>';
					}
					?>
						<? if($tr){ ?>						
						
							<table class="highchart" data-graph-container-before="1" data-graph-type="pie" style="display:none" data-graph-datalabels-enabled="1">
							    <thead>
							        <tr>                                  
							            <th>Country</th>
							            <th>Views</th>
							        </tr>
							     </thead>
							     <tbody>
									<?=$tr;?>
							    </tbody>
							</table>
						<? } ?>	
				</div>
           	</div>
           	</div>
            </div>