	<?
	require_once 'config.php';
	if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
	if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
	$user = base64_decode($_COOKIE['PuTlogged']);
	$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
	$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
	if($q[id]=='') { header('location: logout.php'); die(); }
	if($p[id]=='') { header('location: account_just_registered.php'); die(); }
	//if($_SERVER['REMOTE_ADDR']!=$q[ip]) { header('location: logout.php'); die(); }
	if($q[status]=='Banned') { header('location: logout.php'); die(); }

	$id=(int)$_REQUEST['id'];
	if($id<'1'){ die(); }

	$extra_condition = "";
	if($q[usertype]!='admin'){$extra_condition = " AND `username`='$user' ";}

	$campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$id' $extra_condition "));
	if($campaign[id]==''){ die(); }

	$minbid = '0.50';



	$domainQueryAll ="SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain`= '*'  AND `bid_adjustment`= '100'";
	$domainQueryAllResult = mysql_fetch_assoc(mysql_query($domainQueryAll));
	$domainQueryWhite = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*' AND `bid_adjustment`= '100'";
	$domainQueryWhiteResult = mysql_fetch_assoc(mysql_query($domainQueryWhite));
	$domainQueryBlack = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*' AND `bid_adjustment`= '0'";

	$domainQueryBlackResult = mysql_fetch_assoc(mysql_query($domainQueryBlack));

	$domainQueryOther = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*' AND `bid_adjustment` != '100' AND  `bid_adjustment` != '0'";

	$domainQueryTon = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*' AND  `bid_adjustment` = '100'";

	$domainQueryTonResult = mysql_fetch_assoc(mysql_query($domainQueryTon));


	$targetingSet  = 'all';
	$targetingSetDefault = 50;
	if( ($domainQueryAllResult && !$domainQueryWhiteResult && !$domainQueryBlackResult)  ||  ($domainQueryOther && !$domainQueryWhiteResult && !$domainQueryBlackResult) ) {
	    $targetingSetDefault = 50;
	    $targetingSet  = 'all';
	    // echo 'all' ;
	}
	if(!$domainQueryAllResult && $domainQueryWhiteResult && !$domainQueryBlackResult){
	    $targetingSetDefault = 100;
	    $targetingSet  = 'white';
	    // echo 'white' ;
	  // $query = mysql_query($domainQueryWhite);
	  //  while ($row = mysql_fetch_array($query)) {
	  //       $textAresdomains .=  $row['publisher_id'].'.'.$row['publisher_domain']; 
	  //   }
	}
	if( ($domainQueryBlackResult)){
	    $targetingSetDefault = 0;
	    $targetingSet  = 'black';
	     // echo 	'black' ;
	   // $query = mysql_query($subidQueryBlack);
	   // while ($row = mysql_fetch_array($query)) {
	   //      $textAresSubids .=  $row['publisher_id'].'.'.$row['publisher_subid']; 
	   //  }
	}



	?><!DOCTYPE html>
	<html>
	  <head>
	    <meta charset="UTF-8">
	    <title>Edit campaign targets - myDSP</title>
	    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
	    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
	    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
	    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
	    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
	    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	    <link rel="icon" type="image/png" href="images/favicon.png">
	    <link href="plugins/select2/select2.css" rel="stylesheet" />
	    <link href="plugins/select2/select2-bootstrap.css" rel="stylesheet" />
	    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

	    <link href="css/select2.css" rel="stylesheet"/>
	    <link href="css/default.css" rel="stylesheet"/>
	    <link rel="stylesheet" href="checkbox.css"/>
	    <style>
	        .row .col-md-6 div.box{
	            width:125% !important;
	        }
	    </style>
	      
	    <!--[if lt IE 9]>
	        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
	        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	    <![endif]-->
	  <!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-1"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'UA-97850161-1');
	</script>    
	  </head>
	  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
	  <body class="skin-red-light layout-top-nav fixed">
	  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
	    <div class="wrapper">

	<? require_once 'account_menu.php'; ?>      
	      
	      
	      
	      
	      
	      
	      
	      
	      <!-- Full Width Column -->
	      <div class="content-wrapper">
	        <div class="container">
	          <!-- Content Header (Page header) -->
	          <section class="content-header">
	            <h1>
	              Campaign Bid Specialization
	              <small>Modify campaign Bid Specialization.</small>
	            </h1>
	          </section>

	          <!-- Main content -->
	          <section class="content">
	          
	          <div class="row">


	            <div class="col-md-12">
	            
	              <div class="box box-danger" style="width:100%;">
	                <div class="box-header with-border">
	                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Modify campaign Bid Specialization</h3>
	                </div>
	                <div class="box-body">
	                <div class="col-md-3">
	                <a href="account_advertiser_edit_campaign_targets.php?id=<?=$id?>" class="btn btn-lg btn-block btn-danger">Publisher Bid Specialization</a>
	                </div>
	                <div class="col-md-3">
	                <a href="account_advertiser_edit_campaign_targets_subid.php?id=<?=$id?>" class="btn btn-lg btn-block btn-danger">Subid Bid Specialization</a>
	                </div>
	                <div class="col-md-3">
	                <a href="account_advertiser_edit_campaign_targets_domain.php?id=<?=$id?>" class="btn btn-lg btn-block btn-danger">Domain Bid Specialization</a>
	                </div>
	                </div>
	              </div>
	            
	            </div>
	            



	            <div class="col-md-12">
	            
	              <div class="box box-danger">
	                <div class="box-header with-border">
	                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Campaign Domain Bid Specialization</h3>
	                </div>
	                <form action="account_advertiser_edit_campaign_targets_domain.php?id=<?=$id;?>" method=post>
	                <div class="box-body">
	                <?
	                
	                if(isset($_POST['dosub'])){
	                    $pref = $_SERVER['HTTP_REFERER'];
	                    if(!preg_match("/yeesshh.com\/account_advertiser_edit_campaign_targets_domain.php/i",$pref)){ die(); }
	                    $publishercampaigns = htmlspecialchars(strip_tags($_REQUEST['publishercampaigns']),ENT_QUOTES);
	                    $publishercampaigns = ltrim(rtrim($publishercampaigns, "}"), "{");

	                    // print_r($publishercampaigns);exit;

	                    //  $quer = "SELECT * FROM publishers where status = 'active' order by id asc";
	                    // $publishersResult = mysql_query($quer);
	                    // $publishersAll  = array();
	                    // while($row = mysql_fetch_array($publishersResult))
	                    // {
	                    //     $publishersAll[] = $row['id'];
	                    // }



	                      	$publishercampaigns = explode(",", $publishercampaigns); 
	                        foreach ($publishercampaigns as $eachPubCampaign) {
	                            $eachPublisher = explode(":", $eachPubCampaign); 
	                            $processedArray[] =  $eachPublisher;
	                            $domainsArrr[] =  $eachPublisher[0];
	                        }   


	                        // print_r($domainsArrr);exit;


	                        // echo"DOMAINS ARRAY ";print_r($domainsArrr);echo "<br>";
	                        
	                        $tempArr = array_unique(array_column($processedArray, 0));
	                         // echo"TEMP ARRAY ";print_r($tempArr);echo "<br>";
	                        $duplicates = array_diff($domainsArrr, $tempArr);
							 // print_r($duplicates);exit;


							$domainArr = array_intersect_key($processedArray, $tempArr);





	                    if($publishercampaigns==""){
	                        echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Warning!</h4><p>Campaigns need to target at least one publisher.</p></div>';
	                    }else{
	                        
	                        $pub_camp_sql = "";
	                        $time = time();

	                        // first we delete all the previous mappings
	                        $camp_sql = "delete from campaign_domains WHERE `campaign_id`='$id';";
	                        mysql_query($camp_sql);

	                        //now we update the targting type
	                        // $pt = htmlspecialchars($_REQUEST['pt'],ENT_QUOTES);
	                        // if($pt=='selected'){$publisherstargetingpost='1';} 
	                        // if($pt=='selectedexec'){$publisherstargetingpost='0';} 

	                       
	                        // echo $_REQUEST['publishersubidcampaigns'];
	                        //now we remap

	                     
	                     	// print_r($domainArr);exit;

							foreach ($domainArr as $key => $value) {
							




	                             $value[0] =  str_replace('&quot;', '', $value[0]);    
	                            


	                            if($value[0]){
	                                $bid_adjustment = $subidtargetingpost == '0' ? 0 : $value[1];
	                                $pub_camp_sql = "insert into campaign_domains (campaign_id, domain, bid_adjustment) values ($id, '".$value[0]."', ".$bid_adjustment.");"; 

	                                  // print_r($pub_camp_sql);exit;
	                                if($bid_adjustment == 100){

	                                }

	                                //echo "sql: $pub_camp_sql";                            
	                                mysql_query($pub_camp_sql);
	                            }
	                        }




	                        $subidQueryTon = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$id' AND `domain` != '*'  AND  `bid_adjustment` = '100'";

	                        $subidQueryTonResult = mysql_fetch_assoc(mysql_query($subidQueryTon));  


	                        if(!$subidQueryTonResult){
	                            mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$id','*','100')"); 
	                        }else{
	                            mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$id','*','0')"); 
	                        }  

	                        


	                       // $camp_sql = "UPDATE `campaigns` SET `publishertargeting`='$publisherstargetingpost' WHERE `id`='$id'";
	                       // mysql_query($camp_sql);


	                        mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign targeting','Your campaign targetings have been successfully modified.','success','$time','1')");

	                        echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-check-square-o"></i> Success!</h4><p>You have successfully updated your campaign targeting.</p></div>';

	                    }
	                    
	                }


	                if($q[usertype] == 'admin'){
	                    $whereCal =  "`id`='$id'";
	                }else{
	                    $whereCal = "`id`='$id' AND `username`='$user'";
	                }

	                //get campaign info
	                $campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE $whereCal "));
	                $countryarr = explode(";",substr($campaign[country],0,-1));
	                $categoryarr = explode(";",substr($campaign[category],0,-1));
	                $browserarr = explode(";",substr($campaign[browser],0,-1));
	                $opsysarr = explode(";",substr($campaign[os],0,-1));
	                $originarr = explode(";",substr($campaign[origin],0,-1));
	                $keywordarr = explode(";",substr($campaign[keyword],0,-1));
	                $blockedarr = explode(";",substr($campaign[blocked],0,-1));
	                $dtarr = explode(";",substr($campaign[domain_targeted],0,-1));
	                //new array's
	                $dayparting = explode(";",substr($campaign[dayparting],0,-1));
	                $dpartarr = $dayparting;
	                $devicetypearr = explode(";",substr($campaign[devices],0,-1));
	                $devicebrandarr = explode(";",substr($campaign[devicebrand],0,-1));
	                $connectiontypearr = explode(";",substr($campaign[connectiontype],0,-1));
	                $publishersarr = explode(";",substr($campaign[publisherfeeds],0,-1));
	                $subidsarr = str_replace(";", "\n", substr($campaign[subids],0,-1));

	                $campaign[startend] = date( "Y/m/d", strtotime( $campaign[start_date] ) )." - ".date( "Y/m/d", strtotime( $campaign[end_date] ) );



	                //get campaign publishers
	                $strArray = "";

	                $campaign_domain = "SELECT * FROM campaign_domains where campaign_id = {$id} AND domain != '*' ";
	                $result = mysql_query($campaign_domain);

	                while ($row = mysql_fetch_assoc($result)) {
	                    
	                     $strArray.= '"'.trim(preg_replace("/\s\s+/","", $row[domain])).'":'.$row[bid_adjustment].',';
	                }

	                // print_r($strArray);exit;

	                if($strArray != ""){

	                    $strArray = rtrim($strArray, ",");
	                    // //we don't have pubishers selected, that means that we are targeting them all
	                    // $campaign_publisher = "SELECT * FROM publishers where status = 'active' order by id asc";
	                    // $result = mysql_query($campaign_publisher);

	                    // while ($row = mysql_fetch_assoc($result)) {
	                    //     $strArray.= $row[id].":100,";
	                    // }

	                }
	  // print_r($strArray);exit;
	               

	                
	                ?>                
	                <div class="row form-group">
	                <div class="col-md-3 cmntext">
	                <label>Campaign title :</label>
	                </div>
	                <div class="col-md-5">
	                    <?=htmlspecialchars_decode($campaign[title],ENT_QUOTES);?>
	                </div>
	                </div>
	                
	                
	                
	                <div class="row form-group">
	                <div class="col-md-3 cmntext">
	                <label>Landing URL :</label>
	                </div>
	                <div class="col-md-8">
	                    <?=htmlspecialchars_decode($campaign[url],ENT_QUOTES);?>
	                </div>
	                </div>
	                
	                
	                <!-- Start CPM -->
	                <div class="row form-group">
	                <div class="col-md-3 cmntext">
	                <label>Bid per thousand impressions :</label>
	                </div>
	                <div class="col-md-8">
	                    $<?=htmlspecialchars_decode($campaign[cpm],ENT_QUOTES);?>
	                </div>
	                </div>
	                <!-- END CPM -->

	                <!-- Start Whitelist/Blacklist -->
	<!--
	                <div class="row form-group">
	                <div class="col-md-3 cmntext">
	                <label>Targeting type :</label>
	                </div>
	                <div class="col-md-8">

	                    <div class="radio radio-inline radio-success" style="width:60%;">
	                    <input id=ptselected type="radio" name="pt" value="selected" style="float:left;" <? //if($campaign[publishertargeting]=='1') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('pts').style.display='';incrminbid(0.30);"/>
	                    <label for=ptselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD"*/?> >
	                      Whitelist publishers &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	                    </label>
	                    <input id=ptselectedexc type="radio" name="pt" value="selectedexec" style="float:left;" <? //if($campaign[publishertargeting]=='0') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('pts').style.display='';incrminbid(0.30);"/>
	                    <label for=ptselectedexc style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD" */?> >
	                      Blacklist publishers
	                    </label>
	                    </div>

	                </div>
	                </div>
	-->
	                <!-- END Whitelist/Blacklist -->

	                <!-- Start Publisher Targeting-->
	                <div class="row form-group">
	                <div class="col-md-3 cmntext">
	                <label>Publishers :</label>
	                </div>
	                <div class="col-md-8">
	                    
	                    <div id="mcs" >
	                    <div class="clearfix" style="margin-bottom:5px;"></div>
	                            <?php /* <option value="1" <? if(in_array('1',$connectiontypearr)){ echo 'selected'; } ?>>Wi-Fi</option> */ ?>
	                            <div id="publishers_view"></div>
	                            <input type="hidden" name="publishercampaigns" id="publishercampaigns" value="">

	                    </div>
	                </div>
	                </div>
	                <!-- End Publisher Targeting -->
	                

	                
	                </div>
	                <div class="box-footer" align=right>
	                	<a href="account_advertiser_edit_campaign.php?id=<?=$id?>" class="btn btn-danger"><i class="fa fa-reply"></i> Edit Campaign</a>
	                    <button type="submit" name="dosub" class="btn btn-danger">Save changes</button>
	                </div>
	                </form>
	              </div>
	            
	            </div>          

	          </div><!-- /.row -->

	          </section><!-- /.content -->
	        </div><!-- /.container -->
	      </div><!-- /.content-wrapper -->
	      <footer class="main-footer">
	        <div class="container">
	            Copyright protected &copy; 2015-<?=date("Y");?> <b>Yeesshh Ltd.</b> All rights reserved.
	        </div><!-- /.container -->
	      </footer>
	    </div><!-- ./wrapper -->

	    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
	    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
	    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
	    <script src='plugins/fastclick/fastclick.min.js'></script>
	    <script src="dist/js/app.min.js" type="text/javascript"></script>   
	    <script src="plugins/select2/select2.min.js"></script>
	    <script src="plugins/autosize/jquery.autosize.js"></script>
	    <script src="plugins/iCheck/icheck.min.js" type="text/javascript"></script>
	    <link href="plugins/iCheck/all.css" rel="stylesheet" type="text/css" />
	    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

	    <link rel="stylesheet" href="css/common.min.css" />
	    <link rel="stylesheet" href="css/default.min.css" />
	    <link rel="stylesheet" href="css/default.mobile.min.css" />
	    <script src="https://mydsp.yeesshh.com/js/all.min.js"></script>

	    <script>
	    $("select").select2();
	    </script>
	    <script>

	    function lscript(url){
	        document.getElementById("imgscript").src=url;
	    }
	    
	    

	        function onClick(e) {

	            var grid = $("#publishers_view").data("kendoGrid");
	            var row = $(e.target).closest("tr");
	            var dataItem = grid.dataItem(row);
	            console.log("DATA ITEM ____________",dataItem);
	            var objectID = dataItem.DomainID;
	            console.log("BEFORE AFTER",selectedPublisherCampaigns);
	            if(row.hasClass("k-state-selected")){
	                //we are removing a selection and we will need to remove it from the array also
	                //if (arrayPosition != -1) {
	                if (typeof selectedPublisherCampaigns[objectID] != "undefined") {
	                    delete selectedPublisherCampaigns[objectID];
	                }
	            }else{
	                //a new selection
	                if (typeof selectedPublisherCampaigns[objectID] == "undefined") {
	                    //this id is not in the array so we proceed to add it
	                   selectedPublisherCampaigns[objectID] = dataItem.BidAdjustment;
	                }
	            }

	            console.log("INSERT AFTER",selectedPublisherCampaigns);

	            //updating the hidden field with the last value of the array
	            document.getElementById('publishercampaigns').value= JSON.stringify(selectedPublisherCampaigns);
	        };

	        function onClickAll(e) {

	            e = window.event; 
	            var checked = $(e.target).context.checked; //detecting whether we have checked all or not

	            // Get reference to Grid object
	            var grid = $("#publishers_view").data("kendoGrid");

	            grid.tbody.find("tr").each(function() { //looping each visible row
	                var $this = $(this);

	                var row = $this.closest("tr");
	                var dataItem = grid.dataItem(row);
	                var arrayPosition = selectedPublisherCampaigns.indexOf(dataItem.ProductID);

	                if (arrayPosition != -1) {
	                    //the ID exists in the array
	                    if(checked === false){
	                        //the user has selected to remove all selections, we proceed to remove this id from the array
	                        selectedPublisherCampaigns.splice(arrayPosition, 1);    
	                    }
	                }else{
	                    //the ID does no exist in the array, this is the first time it's being selected
	                    if(checked === true){
	                        //the user has select to add all selections, we proceed to add this id into the array
	                        selectedPublisherCampaigns.push(dataItem.ProductID);
	                    }
	                }

	            });

	            //updating the hidden field with the last value of the array
	            document.getElementById('publishercampaigns').value= selectedPublisherCampaigns;


	        };



	    
	       $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
	          checkboxClass: 'icheckbox_minimal-red',
	          radioClass: 'iradio_minimal-red'
	        });

	        $(function() {
	          $('input[name="startend"]').daterangepicker({
	                "autoUpdateInput": false,
	                "locale": { 
	                    "format": "YYYY/MM/DD",
	                    "cancelLabel": 'Clear'
	                },
	                //"minDate": "<?=date('Y/m/d');?>",
	                //startDate: "2019/04/01", 
	                //endDate: "2019/04/10"
	            });

	          $('input[name="startend"]').on('apply.daterangepicker', function(ev, picker) {
	              $(this).val(picker.startDate.format('YYYY/MM/DD') + ' - ' + picker.endDate.format('YYYY/MM/DD'));
	          });

	          $('input[name="startend"]').on('cancel.daterangepicker', function(ev, picker) {
	              $(this).val('');
	          });

	          
	        }); 


	        $('#devicetype').change(function(){ // when one changes
	            $("#devicebrand").prop("disabled", false);
	            $("#dball").attr("disabled", false);
	            $("#dbselected").attr("disabled", false);
	        })
	        //prefilling array containging all current selected publisher_campaigns

	        var test = '<?php echo $strArray?>';
	        var selectedPublisherCampaigns = eval('({' + test + '})');
	        console.log("selectedPublisherCampaigns --->>> ",selectedPublisherCampaigns)
	        console.log("RRRRRRRRRRRRRRRR --->>> ", typeof selectedPublisherCampaigns['bar.ba.test.co.uk: 100'])
	        var campaignCPM = <?php echo$campaign[cpm]?>;

	        $(document).ready(function () {


	        	// alert(/^(?:[-A-Za-z0-9]+\.)+[A-Za-z]{2,6}$/.test('dd.asdasdadsaasdd'));
	            $("#publishers_view").kendoGrid({
	                dataSource: {
	                    pageSize: 30,
	                    transport: {
	                        read:  {
	                            url: "https://mydsp.yeesshh.com/services/campaign_domains.php?type=campaign_publisher&cid=<?php echo $campaign[id]?>&bid=<?php echo$campaign[cpm]?>",
	                            dataType: "jsonp"
	                        }
	                    },
	                    schema: {
	                        model: {
	                            id: "ID",
	                            fields: {
	                                BidAdjustment: { 
	                                    editable: true, type: "number",  defaultValue: <?php echo $targetingSetDefault; ?>, 
	                                    validation: {
	                                        required: true,
	                                        min : 0
	                                        ,
	                                        BidAdjustmentvalidation: function (input) {
	                                            
	                                            <?php if($targetingSet == 'all')  { ?>    
	                                                if (input.is("[name='BidAdjustment']") && input.val() < 1) {
	                                                    input.attr("data-BidAdjustmentvalidation-msg", "Min value is 1");
	                                                    return /^[A-Z]/.test(input.val());
	                                                }
	                                                if (input.is("[name='BidAdjustment']") && input.val() == 100) {
	                                                    input.attr("data-BidAdjustmentvalidation-msg", "You can't whitelist subid");
	                                                    return /^[A-Z]/.test(input.val());
	                                                }
	                                            <?php }elseif ( $targetingSet == 'white' ){  ?>    
	                                                if (input.is("[name='BidAdjustment']") && input.val() < 1) {
	                                                    input.attr("data-BidAdjustmentvalidation-msg", "Min value is 1");
	                                                    return /^[A-Z]/.test(input.val());
	                                                }
	                                            <?php }elseif($targetingSet == 'black'){ ?>
	                                                if (input.is("[name='BidAdjustment']") && input.val() == 100) {
	                                                    input.attr("data-BidAdjustmentvalidation-msg", "You can't whitelist subid");
	                                                    return /^[A-Z]/.test(input.val());
	                                                }
	                                            <?php } ?>  
	                                            return true;
	                                        }
	                                    }

	                                },
	                                DomainID: { 
	                                	type: "string", 
	                                	validation: { 
	                                		min: 1, 
	                                		required: true,
	                                		DomainIDvalidation: function (input) {
	                                            
	                                          		if (input.is("[name='DomainID']")) {
	            	                                    input.attr("data-DomainIDvalidation-msg", "This Domain is already exist.");
	            	                                    if((typeof selectedPublisherCampaigns[input.val()] != "undefined")){
	            	                                    	return false;
	            	                                    }

	                                                }
	                                                if (input.is("[name='DomainID']")) {
	                                                    input.attr("data-DomainIDvalidation-msg", "Please enter valid domain");
	                                                    return /^(?:[-A-Za-z0-9]+\.)+[A-Za-z]{2,6}$/.test(input.val());
	                                                }

	                                             
	                                            return true;
	                                        }

	                               		} 
	                               	},
	                                Enabled: { editable: false , defaultValue: false  },
	                                CalculatedBid: {  type: "number",  defaultValue: campaignCPM }
	                            }

	                        }
	                    }
	                },
	                pageable: true,
	                dataBound: function(e) {

	                  
	                    var grid = this;
	                    var rows = grid.items();

	                    $(rows).each(function(e){
	                        var row = this;
	                        var dataItem = grid.dataItem(row);

	                         console.log("selectedPublisherCampaigns", selectedPublisherCampaigns)
	                         console.log("row", dataItem.id)
	                         console.log("result", typeof selectedPublisherCampaigns[dataItem.id])

	                        if (typeof selectedPublisherCampaigns[dataItem.id] != "undefined") {	
	                            grid.select(row);
	                            // grid.deselect(row)
	                        }

	                    });
	                    
	                }, 
	                /**/               
	                scrollable: false,
	                persistSelection: true,
	                sortable: true,
	                editable: true,
	                toolbar: [{ name: "create", text: "Add new targeting" }, "cancel"],
	                 edit: function(e) {

	                 	 var rowElement = this;
         				 var row = $(rowElement);



         				 var checkbox = $(e.node).find(".k-checkbox");
         				 	$(checkbox).hide()
					    	  // alert(checkbox.id);

					    if (e.model.isNew()) {

					    	var grid = $("#publishers_view").data("kendoGrid");

					    	grid.clearSelection();

					    	var rows = grid.items();
							
	                    	$(rows).each(function(e){
		                        var row = this;
		                        var dataItem = grid.dataItem(row);
		                        // console.log("DATA ITEM ID ______",dataItem.DomainID);
		                        // console.log("DATA ITEM ID ______", typeof selectedPublisherCampaigns[dataItem.id]);
			                   
			                   	if (typeof selectedPublisherCampaigns[dataItem.DomainID] != "undefined"  ) {	
		                            grid.select(row);
	                        	}

	                    	});
					    }
					  },
	                //filterable: true,
	                // change: onchange,

	/**/
	               columns: [
	                    //{  },
	                     { field:"ID", headerTemplate:'<center>ID</center>',  editable: false, hidden:true, attributes:{style:"text-align:right;"} },
	                     { field:"DomainID", headerTemplate:'<center>Domain </center>',  editable: isEditable, attributes:{style:"text-align:right;"} },
	                    { field: "Enabled", headerTemplate:'<b>Enabled</b>', selectable: true ,width: "50px",attributes:{style:"text-align:center;"}},
	                    { field: "BidAdjustment", headerTemplate:'<center>Bid Adjustment</center>',template: '#=kendo.format("{0:p0}", BidAdjustment / 100)#',attributes:{style:"text-align:right;"}},
	                    { field: "CalculatedBid",
	                    editor: function(cont, options) {
	                        $("<span>" + options.model.CalculatedBid + "</span>").appendTo(cont);
	                    }, headerTemplate:'<center>Calculated Bid</center>',template: '#=kendo.format("{0:c2}", CalculatedBid )#',attributes:{style:"text-align:right;"}}],
	                    /**/
	                save: function(data) {

	                	// alert("save");

	                	data.model.set("Enabled",0);


	                    if (data.values.BidAdjustment) {
	                        var test = data.model.set("CalculatedBid", ((data.values.BidAdjustment * campaignCPM) / 100));
	                   
	                        if (typeof selectedPublisherCampaigns[data.model.get("DomainID")] != "undefined") {
	                            selectedPublisherCampaigns[data.model.get("DomainID")] = data.values.BidAdjustment;
	                        }
	                        document.getElementById('publishercampaigns').value= JSON.stringify(selectedPublisherCampaigns);
	                    }

	                    if (data.values.DomainID) {
	                        var test = data.model.set("ID",data.values.DomainID );
	                   
	                        // if (typeof selectedPublisherCampaigns[data.model.get("DomainID")] != "undefined") {
	                        //     selectedPublisherCampaigns[data.model.get("DomainID")] = data.values.BidAdjustment;
	                        // }
	                        // document.getElementById('publishercampaigns').value= JSON.stringify(selectedPublisherCampaigns);
	                    }
	                }, 

	            });
	            var grid = $("#publishers_view").data("kendoGrid");
	            grid.tbody.on("click", ".k-checkbox", onClick);
	            document.getElementById('publishercampaigns').value='{<?php echo $strArray?>}';
	        });


	     function isEditable(e){
	        var dataSource = $("#publishers_view").data("kendoGrid").dataSource;
	        // If the id(ProductID) is null, then it is editable.
	        return isEmpty(e.DomainID);

	      }

	    function isEmpty(obj) {
	        for(var key in obj) {
	            if(obj.hasOwnProperty(key))
	                return false;
	        }
	        return true;
	    }


	    function categoryDropDownEditor(container, options) {
	        $('<input required name="' + options.field + '"/>')
	            .appendTo(container)
	            .kendoDropDownList({
	                autoBind: false,
	                dataTextField: "ID",
	                dataValueField: "ID",
	                dataSource: {
	                    type: "jsonp",
	                    transport: {
	                        read:  {
	                            url: "https://mydsp.yeesshh.com/services/campaign_publishers.php?cid=<?php echo $campaign[id]?>&bid=<?php echo$campaign[cpm]?>",
	                            dataType: "jsonp"
	                        }
	                    }
	                }
	            });
	    }



	    </script>

	  </body>
	</html>
