<?php
 // ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
	require_once 'config.php';

	require_once 'function_adn.php';
	if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
	if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
	echo $user = base64_decode($_COOKIE['PuTlogged']);

$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));

if($q["id"]=='') { header('location: logout.php'); die(); }

        $currentDate = date('Y-m-d');
        $threeMonthsDate = date('Y-m-d', strtotime("-7 days", strtotime($currentDate)));   
        $compareDate_30Days = str_replace("-", "", $threeMonthsDate);
		
		/////    Adn platform //
		   
		  $data['daterange'] = "$threeMonthsDate"._."$currentDate";
		  $data['email'] = $q['email'];	  	
	
		  $data['user-agent'] ='ysh-api-req';
		
		  
		  $AdnStats = httpPost("https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/stats/simple", $data);

			foreach( $AdnStats->data->response as $stats){
				  $finalAdnStats[] = $stats;
			}
			
			 $a=1;
			 $array = (array) $finalAdnStats;
			foreach($array[0] as $key=>$statAdn){	
			  $adncampaign[$a]['id'] =  $key;
			  $adncampaign[$a]['name'] = "ADN Test"; 
			  $adncampaign[$a]['platform'] = "adn"; 
			  $adncampaign[$a]['is_active'] = 1;
			  $adncampaign[$a]['budget_total'] = 5.00;
			  $adncampaign[$a]['cost_total'] =  $statAdn->cost;
			  $adncampaign[$a]['clicks_per_ip'] = $statAdn->clicks;
			  $adncampaign[$a]['conversions_daily'] = 0;
			  $adncampaign[$a]['platform_image'] = '<img src="images/dsp_logo.png" alt="dsp" style="height:15px;"/><span style="display:none">ADN</span>';
				$a++;
			}

		
        $conversion=0;
        $toalSpent = 0;
        $totalClick =0;
          //$getDspCampaign = mysql_query("select * FROM campaigns where username = '".$q["username"]."'");

        /// =========   get the total spent and clicks ========================//
        $getDspCampaignClicks = mysql_query("SELECT SUM(rpm),SUM(cpm) FROM views_total_light  WHERE  date > ".$compareDate_30Days);
        $dspCamp = mysql_fetch_assoc($getDspCampaignClicks);
        if($dspCamp){
            $toalSpent =  $dspCamp['SUM(rpm)'];
            $totalClick = $dspCamp['SUM(cpm)'];
        }
        // ==============  get campaigns details a with pending amount =========//
        $getDspCampaign = mysql_query("SELECT campaigns.*,users.pending_money FROM campaigns left join users on users.username = campaigns.username where campaigns.username = '".$q["username"]."'");
        $dspcampaign = array();
        $k = 0;
	
	  $getDspCampaignClicks = mysql_query("SELECT SUM(rpm),SUM(cpm),campaign FROM views_total_light  WHERE advertiser = '".$q['id']."' AND date > ".$compareDate_30Days." GROUP BY campaign");
	  $dsprpmArray = array();
		 while($dspCampStats = mysql_fetch_assoc($getDspCampaignClicks)){
		    $campaignID =  $dspCampStats['campaign'];
			$dsprpmArray[$campaignID]['cost_total'] = $dspCampStats['SUM(rpm)'];
			$dsprpmArray[$campaignID]['clicks_per_ip'] = $dspCampStats['SUM(rpm)'];
		 }
    // echo "<pre>";
	// print_r($dsprpmArray);
	// exit;
	  // echo "SELECT SUM(rpm),SUM(cpm) FROM views_total_light  WHERE campaign = '".$campaign_id."'' AND date > ".$compareDate_30Days;exit;
	  //$dspCampX = mysql_fetch_assoc($getDspCampaignClicks);
		
		
         while($dspCamp = mysql_fetch_assoc($getDspCampaign)){
          $campaign_id = $dspCamp['id'];
          //  ======== get conversion bu campaign id =========//
           //  ======== get conversion bu campaign id =========//
          $sql = mysql_query("SELECT SUM(conversion_value) from postback WHERE  campaign_id = ".$campaign_id."&& date > ".$compareDate_30Days);
          $checkid = mysql_fetch_assoc($sql);
          if($checkid){
            $conversion = $checkid['SUM(conversion_value)'];
          }
        
          if(isset($dsprpmArray[$campaign_id])){
               $dspcampaign[$k]['cost_total'] =   $dsprpmArray[$campaign_id]['cost_total'];
               $dspcampaign[$k]['clicks_per_ip'] =  $dsprpmArray[$campaign_id]['clicks_per_ip'];
          }

          $dspcampaign[$k]['id'] =  $dspCamp['id'];
          $dspcampaign[$k]['name'] = $dspCamp['title']; 
          $dspcampaign[$k]['platform'] = "dsp"; 
          $dspcampaign[$k]['is_active'] = ($dspCamp['status'] != "Active") ? 0 : 1;
          $dspcampaign[$k]['budget_total'] = $dspCamp['budget'];
          $dspcampaign[$k]['budget_total_sum'] = $dspCamp['pending_money'];
          // $dspcampaign[$k]['cost_total'] =  $toalSpent;
          // $dspcampaign[$k]['clicks_per_ip'] = $totalClick;
          $dspcampaign[$k]['conversions_daily'] = $conversion;
          $dspcampaign[$k]['platform_image'] = '<img src="images/dsp_logo.png" alt="dsp" style="height:15px;"/><span style="display:none">Mydsp</span>';
          $k++;  
        }
		

          //-======================================For yeesshh===========================//

        $getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$q["id"]." and platform_name = 'my.yeesshh'");
        if(mysql_num_rows($getAdvertiserId) > 0){
          $getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
          //$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
          $getYesToken = $_GET['yeesshhToken'];
          if(!empty($getYesToken)){
            $yes = array();
                 
            $getCampaign = hitCurl("https://login.yeesshh.com/admin/api/Campaign/?token=".$getYesToken."&columns=id,name,description,is_active,budget_total,cost_total,budget_daily,cost_today,clicks_daily,conversions_daily,clicks_per_ip,clicks_today,impressions_today&filters=advertiser:$getPlatform_id[platform_user_id]");
            

            if(!empty($getCampaign)){
              $jsonDecode = json_decode($getCampaign, true);
              $i = 0;
			  $getCampaignCLicks = hitCurl("https://login.yeesshh.com/admin/api/AdvertiserReports/campaign?token=".$getYesToken."&filters=date:".$threeMonthsDate."_".$currentDate.";advertiser:".$getPlatform_id[platform_user_id]);
			
	
				$campaignStats = json_decode($getCampaignCLicks);
				$statsPerCamapignYeesshh = [];
				foreach($campaignStats->response->list as $value){
					$statsPerCamapignYeesshh[$value->campaign_id]['clicks'] = $value->adv_clicks;
					$statsPerCamapignYeesshh[$value->campaign_id]['conversion'] = $value->adv_conversions;
					$statsPerCamapignYeesshh[$value->campaign_id]['cost_total'] = $value->adv_cost;
				}
              foreach ($jsonDecode['response'] as $key => $value) {        
                $campaign_id_yeesshh = $value['id'];
                $yes[] = $value;
                $yes[$i]['budget_total'] = $value->budget_total;
				$yes[$i]['cost_total'] = isset($statsPerCamapignYeesshh[$campaign_id_yeesshh]) ? $statsPerCamapignYeesshh[$campaign_id_yeesshh]['cost_total']: 0;
                $yes[$i]['clicks_per_ip']     =  isset($statsPerCamapignYeesshh[$campaign_id_yeesshh]) ? $statsPerCamapignYeesshh[$campaign_id_yeesshh]['clicks']: 0;
                $yes[$i]['conversions_daily']  =  isset($statsPerCamapignYeesshh[$campaign_id_yeesshh]) ? $statsPerCamapignYeesshh[$campaign_id_yeesshh]['conversion']: 0;
                $yes[$i]['platform'] =  "yes";  
                $yes[$i]['platform_image'] = '<img src="images/yeesshh_small.png" alt="yes" style="height:15px;"/><span style="display:none">yes</span>';                         
                $i++;

              }

            }

          }

        } 
           // echo "<pre>";
          // print_r($yes);
        //=========================================   Eurreeka ==============================//
        $getAdvertiserId1 = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$q["id"]." and platform_name = 'eureekkaa'");
        if(mysql_num_rows($getAdvertiserId1) > 0){
          $getPlatform_id = mysql_fetch_assoc($getAdvertiserId1); 
          //$getEurekaToken = hitCurl("https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8");
        
          $getEurekaToken = $_GET['erkToken'];
          if(!empty($getEurekaToken)){
            $eureka = array();
                    // echo "https://login.yeesshh.com/admin/api/Campaign/?token=".$getYesToken."&range=0-10&filters=advertiser:$getPlatform_id[platform_user_id]"; die;
                    // echo "<pre>";
            $getCampaign = hitCurl("https://login.eureekkaa.com/admin/api/Campaign/?token=".$getEurekaToken."&columns=id,name,description,is_active,budget_total,cost_total,budget_daily,cost_today,clicks_daily,conversions_daily,clicks_per_ip,clicks_today,impressions_today&filters=advertiser:$getPlatform_id[platform_user_id]");

            if(!empty($getCampaign)){
              $jsonDecode = json_decode($getCampaign, true);
              $j = 0;
			  $getCampaignCLicks = hitCurl("https://login.eureekkaa.com/admin/api/AdvertiserReports/campaign?token=".$getEurekaToken."&filters=date:".$threeMonthsDate."_".$currentDate.";advertiser:".$getPlatform_id[platform_user_id]);
			$campaignStats = json_decode($getCampaignCLicks);
			$statsPerCamapignErk = [];
			foreach($campaignStats->response->list as $value){
				$statsPerCamapignErk[$value->campaign_id]['clicks'] = $value->adv_clicks;
				$statsPerCamapignErk[$value->campaign_id]['conversion'] = $value->adv_conversions;
				$statsPerCamapignErk[$value->campaign_id]['cost_total'] = $value->adv_cost;
			}
              foreach ($jsonDecode['response'] as $key => $value) {
                   $eureka[] = $value;
                  $campaign_id_eurreeka = $value['id'];				  
                  $eureka[$j]['clicks_per_ip']     =     isset($statsPerCamapignErk[$campaign_id_eurreeka]) ? $statsPerCamapignErk[$campaign_id_eurreeka]['clicks']: 0; 
                  $eureka[$j]['conversions_daily'] = isset($statsPerCamapignErk[$campaign_id_eurreeka]) ? $statsPerCamapignErk[$campaign_id_eurreeka]['conversion']: 0;
				   $eureka[$j]['cost_total'] = isset($statsPerCamapignErk[$campaign_id_eurreeka]) ? $statsPerCamapignErk[$campaign_id_eurreeka]['cost_total']: 0;
                  $eureka[$j]['budget_total'] = $value->budget_total;
                  $eureka[$j]['platform'] =  "eureka";
                  $eureka[$j]['platform_image'] = '<img src="images/eureka.png" alt="eureka" style="height: 10px;
    width: 64px;"/><span style="display:none">eureka</span>';
                $j++;

              }

            }

          }

        }

          $combine_campaign = array_merge((array)$dspcampaign,(array)$adncampaign,(array)$yes, (array)$eureka);

         ?>

        <?php
 


        function hitCurl($url){
          $cookie_file_path = "tmp/cookies.txt";
          $agent            = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:61.0) Gecko/20100101 Firefox/61.0";
          $headers[] = "Accept: */*";
          $headers[] = "Connection: Keep-Alive";
          $ch = curl_init();
          curl_setopt($ch, CURLOPT_HTTPHEADER,  $headers);
          curl_setopt($ch, CURLOPT_HEADER,  0);
          curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
          curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
          curl_setopt($ch, CURLOPT_USERAGENT, $agent);
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
          curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
          curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie_file_path);
          curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie_file_path);
          curl_setopt($ch, CURLOPT_URL,$url);
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
          $resp = curl_exec($ch);
          curl_close ($ch);
          

           $myfile = fopen("logs/platform.log", "a");
            fwrite($myfile, "---------------------------Platform api ".date('Y-m-d h:i:s')."----------------------------------\n\r");
            fwrite($myfile, print_r($url,true));
            fwrite($myfile, print_r($resp,true));
            fwrite($myfile, print_r($curl_errors,true));
            fwrite($myfile, "\n\r");
            fwrite($myfile, "#######################################################Platform ENDS HERE #######################################################\n\r");
            fclose($myfile);
          return $resp;
        }

			?>					
							          

					<?php
						if(!empty($combine_campaign)){
                        foreach ($combine_campaign as $key => $value) { 
                        	$platform_name = ($value['platform'] == "dsp") ? "Mydsp" : (($value['platform'] == "yes") ? "Yessshh" : "Eurekka");

                          $platform_url = ($value['platform'] == "dsp") ? "https://mydsp.yeesshh.com/account_advertiser_campaigns.php" : (($value['platform'] == "yes") ? "https://dsp.yeesshh.com/advertiser/campaigns" : "https://push.eureekkaa.com/advertiser/campaigns");
                        	?>

                        	
					
                        		<tr>
                            <td class="camapign_row" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;"><?php echo $value['id'];?></td>
                        		<td class="camapign_row" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;"><?php echo $value['platform_image'];?></td>

                        		<td class="camapign_row" style="text-align: center;" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;"><?php echo ($value['is_active'] == 1)? '<img src="images/tick.png?v=1.1" alt="right" style="height:15px;"/><span style="display:none">Yes</span>' : '<img src="images/cross.png?v=1.1" alt="cross" style="height:15px;"/><span style="display:none">No</span>';?></td>

                        		<td class="camapign_row" title="<?php echo $value['name'];?>" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;"><a href="javascript:void(0)" style="text-decoration: underline;"><?php echo substr($value['name'], 0,18);?></a></td>

                        		
                        		<td class="camapign_row" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;">$<?php echo !empty($value['budget_total']) ? ''.number_format($value['budget_total'],2) : '0.00';?></td>

                        		<td class="camapign_row" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;">$<?php echo !empty($value['cost_total']) ? number_format($value['cost_total'],2) : 0.00; ?></td>

                        		<td class="camapign_row" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;"><?php echo !empty($value['clicks_per_ip']) ? number_format($value['clicks_per_ip'],0) : 0;?></td>

                        		<td class="camapign_row" data-id="<?php echo $value['id'];?>" data-platform = "<?php echo $value['platform'];?>" style="cursor:pointer;"><?php echo !empty($value['conversions_daily']) ? number_format($value['conversions_daily'],0) : 0;?></td>


                           

                           <div class="actBtns">
						   
                            <?php if($value['platform'] == "yes"){ 
                                   $platrurl = "https://dsp.yeesshh.com/advertiser/campaigns/edit/".$value['id'];
                                   $finaslurl = urlencode($platrurl);
                                   $statUrl = "https://dsp.yeesshh.com/advertiser/reports/cpc-reports/campaign=".$value['id']."/date";
                              ?>
                            <td class="camapign_row actBtns"><a target="_blank" class="btn yeesshhYellowBtn" style="margin-right: 10px;" href="https://mydsp.yeesshh.com/redirects_login_adn.php?type=yeesshh&redirectUrl=<?php echo $finaslurl;?>" >Edit </a>
                              <a target="_blank" class="btn yeesshhBlueBtn" href="https://mydsp.yeesshh.com/redirects_login_adn.php?type=yeesshh&redirectUrl=<?php echo $statUrl; ?>" >Stats</a>
                            </td>
                          <?php }else if ($value['platform'] == "dsp"){ 
                            $platrurl = "https://mydsp.yeesshh.com/account_advertiser_edit_campaign.php?id=".$value['id'];
                            $finaslurl = urlencode($platrurl);
                            $statUrl = "https://mydsp.yeesshh.com/account_advertiser_reports.php?&cid=".$value['id']."&auto=ok";

                          ?>
                           <td class="camapign_row actBtns"><a target="_blank" class="btn yeesshhYellowBtn" style="margin-right: 10px;" href="<?php echo $platrurl;?>" >Edit</a>

                           <a target="_blank" class="btn yeesshhBlueBtn" href="<?php echo $statUrl;?>" >Stats</a>
                          </td>
						  <?php }else if ($value['platform'] == "adn"){ 
                            $platrurl = "https://push.adn.com/advertiser/campaigns/edit/".$value['id'];
                            $statUrl = "https://push.adn.com/advertiser/reports/cpc-reports/campaign=".$value['id']."/date";
                           $finaslurl = urlencode($platrurl);

                          ?>
                           <td class="camapign_row actBtns"><a target="_blank" class="btn yeesshhYellowBtn" style="margin-right: 10px;" href="https://mydsp.yeesshh.com/redirects_login_adn.php?type=adn&redirectUrl=<?php echo $finaslurl; ?>" >Edit</a>

                           <a target="_blank" class="btn yeesshhBlueBtn" href="https://mydsp.yeesshh.com/redirects_login_adn.php?type=adn&redirectUrl=<?php echo $finaslurl; ?>" >Stats</a>
                          </td>
						  
                            <?php }else{ 
                          $platrurl = "https://push.eureekkaa.com/advertiser/campaigns/edit/".$value['id'];
                          $statUrl = "https://push.eureekkaa.com/advertiser/reports/cpc-reports/campaign=".$value['id']."/date";
                          $finaslurl = urlencode($platrurl);
                          ?>
                          <td class="camapign_row actBtns"><a target="_blank" class="btn yeesshhYellowBtn" style="margin-right: 10px;" href="https://mydsp.yeesshh.com/redirects_login_adn.php?type=eurreka&redirectUrl=<?php echo $finaslurl; ?>" >Edit</a>

                            <a target="_blank" class="btn yeesshhBlueBtn"  href="https://mydsp.yeesshh.com/redirects_login_adn.php?type=eurreka&redirectUrl=<?php echo $statUrl; ?>" >Stats</a>
                          </td> 
						  
                          
                        <?php } ?>

                         </div>

                          </tr>

                        	
                        <?php   }
                      }
                      ?>		
                   
        
