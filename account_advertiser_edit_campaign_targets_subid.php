<?
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/function.php';
require_once __DIR__ . '/function.account_advertiser_edit_campaign_targets_subid.php';
require_once __DIR__ . '/app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

$campaignId = $id=(int)$_REQUEST['id'];
if($id<'1'){ die(); }

$extra_condition = "";
if($q[usertype]!='admin'){$extra_condition = " AND `username`='$user' ";}

$campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$id' $extra_condition "));
if($campaign[id]==''){ die(); }

session_start();
$uniqueId = myUniqId();
$campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$id'  "));


$cat = rtrim(str_replace(";",",",$campaign['category']),',');


$minbid = '0.50';

$subidQueryAll ="SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id`= '*' AND `publisher_subid`= '*' AND `bid_adjustment`= '100'";
$subidQueryAllResult = mysql_fetch_assoc(mysql_query($subidQueryAll));
$subidQueryWhite = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*' AND `publisher_subid` != '*' AND `bid_adjustment`= '100'";
$subidQueryWhiteResult = mysql_fetch_assoc(mysql_query($subidQueryWhite));
$subidQueryBlack = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*' AND `publisher_subid` != '*' AND `bid_adjustment`= '0'";

$subidQueryBlackResult = mysql_fetch_assoc(mysql_query($subidQueryBlack));

$subidQueryOther = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*' AND `publisher_subid` != '*' AND `bid_adjustment` != '100' AND  `bid_adjustment` != '0'";

$subidQueryTon = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*' AND `publisher_subid` != '*' AND  `bid_adjustment` = '100'";

$subidQueryTonResult = mysql_fetch_assoc(mysql_query($subidQueryTon));


$targetingSet  = 'all';
$targetingSetDefault = 50;
if( ($subidQueryAllResult && !$subidQueryWhiteResult && !$subidQueryBlackResult)  ||  ($subidQueryOther && !$subidQueryWhiteResult && !$subidQueryBlackResult) ) {
    $targetingSetDefault = 50;
    $targetingSet  = 'all';
    // echo 'all' ;
}
if(!$subidQueryAllResult && $subidQueryWhiteResult && !$subidQueryBlackResult){
    $targetingSetDefault = 100;
    $targetingSet  = 'white';
    // echo 'white' ;
  // $query = mysql_query($subidQueryWhite);
  //  while ($row = mysql_fetch_array($query)) {
  //       $textAresSubids .=  $row['publisher_id'].'.'.$row['publisher_subid']; 
  //   }
}
if( ($subidQueryBlackResult)){
    $targetingSetDefault = 0;
    $targetingSet  = 'black';
     // echo 'black' ;
   // $query = mysql_query($subidQueryBlack);
   // while ($row = mysql_fetch_array($query)) {
   //      $textAresSubids .=  $row['publisher_id'].'.'.$row['publisher_subid']; 
   //  }
}

// print_r($targetingSet);exit;


?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Edit SubID Bid Specialization - myDSP</title>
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
    <link rel="stylesheet" href="/css/platform.css?v=2"/>
    <style>
        .row .col-md-6 div.box{
            width:125% !important;
        }
        html .k-edit-cell .k-tooltip,html .k-grid-edit-row .k-tooltip {
            width: auto;
            position: fixed;
            min-width: 150px;
        }
        .k-numeric-wrap .k-i-warning{
            right: unset !important;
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

<? require_once 'account_menu_19042022.php'; ?>      

      <!-- Full Width Column -->
      <div class="content-wrapper">
        <div class="container">
            <div class="alert alert-container tabindex="0">
                <input id="alertInput" type="text" value="" style="" />
                <div class="close-hide">&times;</div>
                <h4 class="alert-title-warning"><i class="fa fa-warning"></i> Warning!</h4>
                <h4 class="alert-title-success"><i class="fa fa-check-square-o"></i> Success!</h4>
                <p class="alert-message"></p>
            </div>


          <!-- Content Header (Page header) -->
          <section class="content-header">
            <h1>
              Campaign Bid Specialization
              <small>Modify Campaign Bid Subid Specialization.</small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <div class="row">

			<div class="col-md-12">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Campaign publisher SubId  Bid Specialization</h3>
                </div>
                <form action="account_advertiser_edit_campaign_targets_subid.php?id=<?=$id;?>" method=post>
                <div class="box-body">
                <?
                
                if(isset($_POST['dosub'])){
//                    $pref = $_SERVER['HTTP_REFERER'];
//                    if(!preg_match("/yeesshh.com\/account_advertiser_edit_campaign_targets_subid.php/i",$pref)){ die(); }
                    $publishersubidcampaigns = htmlspecialchars(strip_tags($_REQUEST['publishersubidcampaigns']),ENT_QUOTES);
                    $publishersubidcampaigns = ltrim(rtrim($publishersubidcampaigns, "}"), "{");

                    $uniqueArray = []; 

                    $pubSubArray = [];
                    $pubSubArray = explode(",",$publishersubidcampaigns);

                    //bid adjustment error 
                    $bidAdjustmentError == false;
                    //

                    foreach ($pubSubArray as $pubsubid) {
                      $pubsubid = strtolower ( str_replace(" ", "", $pubsubid)); 
                      $uniqueArray[] = trim($pubsubid);
                      $bidVal = explode(":",$pubsubid);

//                      if($bidVal[1] == 100){
//                        $bidAdjustmentError = true;
//                        break;
//                      }
                    }


                    
                    
                    $checkArray = array_unique($uniqueArray);

                   
    				if($publishersubidcampaigns=="" && false){
                        echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4><i class="fa fa-warning"></i> Warning!</h4>
                        <p>Campaigns need to target at least one publisher.</p>
                        </div>';
                      }elseif(count($uniqueArray) != count($checkArray)){
                        echo  '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4><i class="fa fa-warning"></i> Warning!</h4>
                        <p>Duplicate subids not allowed.</p>
                        </div>';
                    }else{
                        if($bidAdjustmentError == true){
                        echo  '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4><i class="fa fa-warning"></i> Warning!</h4>
                        <p>Bid adjustment Value must not be equal to 100.</p>
                        </div>';
                        }else{
                            $arDataResponseFunc = calculateSubidList($campaignId);
                            foreach ($arDataResponseFunc as $k=>$v) $$k = $v;
                            $sSubidResponseList = json_encode($arSubidResponseList);
                            $_SESSION['lastInsertedSubidSpecialization'] = json_encode([
                                'sList' => $sSubidResponseList,
                                'uniqueId' => $uniqueId,
                            ]);
                            if (isset($bidAdjustmentError) && $bidAdjustmentError) $errorMessage = 'Bid adjustment Value must not be equal to 0 or 100.';

/*
                        $publishersubidcampaigns = explode(",", $publishersubidcampaigns);
                        $pub_camp_sql = "";
                        $time = time();

                        //first we delete all the previous mappings
                        $camp_sql = "delete from campaign_publisher_subids WHERE `campaign_id`='$id' AND bid_adjustment != '100' AND bid_adjustment != '0' ";
                        mysql_query($camp_sql);


                        //now we update the targting type
                        $st = htmlspecialchars($_REQUEST['st'],ENT_QUOTES);
                            if($st=='selected'){$subidtargetingpost='1';} 
                            if($st=='selectedexec'){$subidtargetingpost='0';} 


                          


                        // echo $_REQUEST['publishersubidcampaigns'];
                        //now we remap
                        foreach ($publishersubidcampaigns as $eachPubCampaign) {

                            $eachPublisher = explode(":", $eachPubCampaign); 
                            $eachList = explode("@", str_replace('&quot;', '', $eachPublisher[0]));                             
                                $bid_adjustment = $subidtargetingpost == '0' ? 0 : $eachPublisher[1];

                            if($eachList[0] >0 && $eachList[1]!="" && $bid_adjustment !=100){
                                $pub_camp_sql = "insert into campaign_publisher_subids (campaign_id, publisher_id, publisher_subid, bid_adjustment, date_created, date_updated) values ($id, ".$eachList[0].", '".$eachList[1]."', ".$bid_adjustment.", now(), now());";
                                mysql_query($pub_camp_sql);
                            }
                        }

                        $subidQueryTon = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$id' AND `publisher_id` != '*' AND `publisher_subid` != '*' AND  `bid_adjustment` = '100'";

                        $subidQueryTonResult = mysql_fetch_assoc(mysql_query($subidQueryTon));  


                        if(!$subidQueryTonResult){
                            mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`, date_created, date_updated) VALUES('$id','*','*','100', now(), now())");
                        }else{
                             mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`, date_created, date_updated) VALUES('$id','*','*','0', now(), now())");
                        }  


                       $camp_sql = "UPDATE `campaigns` SET `subidtargeting`='$subidtargetingpost' WHERE `id`='$id'";
                       mysql_query($camp_sql);


                        mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign targeting','Your campaign targetings have been successfully modified.','success','$time','1')");

                        echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-check-square-o"></i> Success!</h4><p>You have successfully updated your campaign targeting.</p></div>';
*/
                    }
                    }
                }

                 if($q[usertype] == 'admin'){
                    $whereCal =  "`id`='$id'";
                }else{
                    $whereCal = "`id`='$id' AND `username`='$user'";
                }
                //get campaign info
                $campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE  $whereCal "));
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

                $campaign_publisher = "SELECT * from campaign_publisher_subids where campaign_id = {$id} AND publisher_subid != '*' AND  publisher_id != '*' AND bid_adjustment!='0' AND bid_adjustment!='100' ";
                $result = mysql_query($campaign_publisher);

                while ($row = mysql_fetch_assoc($result)) {
                    $strArray.= "\"".$row[publisher_id]."@".trim(preg_replace('/\s\s+/', '', $row[publisher_subid]))."\":".$row[bid_adjustment].",";
                }

                if($strArray != ""){
                     $strArray = rtrim($strArray, ",");
                    // //we don't have pubishers selected, that means that we are targeting them all
                    // $campaign_publisher = "SELECT * FROM publishers where status = 'active' order by id asc";
                    // $result = mysql_query($campaign_publisher);

                    // while ($row = mysql_fetch_assoc($result)) {
                    //     $strArray.= $row[id].":100,";
                    // }

                }

                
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
                <label>
                    <?php if ($campaign['ad_format'] == 116) { ?>
                        <label>Cost per click :</label>
                    <?php } else { ?>
                        <label>Bid per thousand impressions :</label>
                    <?php } ?>
                </label>
                </div>
                <div class="col-md-8">
                    <?php if ($campaign['ad_format'] == 116) { ?>
                        $<?=htmlspecialchars_decode($campaign[cpm] / 1000,ENT_QUOTES);?>
                    <?php } else { ?>
                        $<?=htmlspecialchars_decode($campaign[cpm],ENT_QUOTES);?>
                    <?php } ?>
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
                    <input id=stselected type="radio" name="st" value="selected" style="float:left;" <? //if($campaign[subidtargeting]=='1') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('pts').style.display='';incrminbid(0.30);"/>
                    <label for=stselected style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD"*/?> >
                      Whitelist publisher subid's &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    </label>
                    <input id=stselectedexc type="radio" name="st" value="selectedexec" style="float:left;" <? //if($campaign[subidtargeting]=='0') { echo 'checked'; } ?> autocomplete=off onchange="document.getElementById('pts').style.display='';incrminbid(0.30);"/>
                    <label for=stselectedexc style="font-weight:400;margin-left:10px;" data-toggle="tooltip" <?php /* title="Publisher targeting increases the minimum bid by $0.30 USD" */?> >
                      Blacklist publisher subid's
                    </label>
                    </div>

                </div>
                </div>
-->
                <!-- END Whitelist/Blacklist -->

                <!-- Start Publisher Targeting-->
                <div class="row form-group">
                <div class="col-md-3 cmntext">
                <label>Publisher Subid's :</label>
                </div>
                <div class="col-md-8">
                    
                    <div id="mcs" >
                    <div class="clearfix" style="margin-bottom:5px;"></div>
                            <?php /* <option value="1" <? if(in_array('1',$connectiontypearr)){ echo 'selected'; } ?>>Wi-Fi</option> */ ?>
                            <div id="publishers_view"></div>
                            <input type="hidden" name="publishersubidcampaigns" id="publishersubidcampaigns" value="">

                    </div>
                </div>
                </div>
                <!-- End Publisher Targeting -->
                

                
				</div>
				<div class="box-footer" align=right>
<!--				    <a href="account_advertiser_edit_campaign.php?id=<?=$id?>" class="btn btn-danger"><i class="fa fa-reply"></i> Edit Campaign</a> -->
                    <a href="#" class="btn btn-danger" onclick="window.close();">Close</a>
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
    <script src="/js/kendo.all.min.js"></script>
    <script src="/js/platform.js?v=1"></script>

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
            var objectID = dataItem.PublisherID+"@"+dataItem.PublisherSubID;

            if(row.hasClass("k-state-selected")){
                //we are removing a selection and we will need to remove it from the array also
                //if (arrayPosition != -1) {
                if (typeof selectedPublisherSubidCampaigns[objectID] != "undefined") {
                    delete selectedPublisherSubidCampaigns[objectID];
                }
            }else{
                //a new selection
                if (typeof selectedPublisherSubidCampaigns[objectID] == "undefined") {
                    //this id is not in the array so we proceed to add it
                   selectedPublisherSubidCampaigns[objectID] = dataItem.BidAdjustment;
                }
            }

            //updating the hidden field with the last value of the array
            document.getElementById('publishersubidcampaigns').value= JSON.stringify(selectedPublisherSubidCampaigns);
            console.log("new:"+JSON.stringify(selectedPublisherSubidCampaigns));            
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
                var arrayPosition = selectedPublisherSubidCampaigns.indexOf(dataItem.ProductID);

                if (arrayPosition != -1) {
                    //the ID exists in the array
                    if(checked === false){
                        //the user has selected to remove all selections, we proceed to remove this id from the array
                        selectedPublisherSubidCampaigns.splice(arrayPosition, 1);    
                    }
                }else{
                    //the ID does no exist in the array, this is the first time it's being selected
                    if(checked === true){
                        //the user has select to add all selections, we proceed to add this id into the array
                        selectedPublisherSubidCampaigns.push(dataItem.ProductID);
                    }
                }

            });

            //updating the hidden field with the last value of the array
            document.getElementById('publishersubidcampaigns').value= selectedPublisherSubidCampaigns;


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
        var selectedPublisherSubidCampaigns = {<?php echo $strArray?>};
        <?php if ( $campaign['ad_format'] == 116 ) { ?>
        var campaignCPM = <?php echo ($campaign[cpm] / 1000) ?>;
        <?php } else {  ?>
        var campaignCPM = <?php echo$campaign[cpm]?>;
        <?php } ?>


        $(document).ready(function () {
            $("#publishers_view").kendoGrid({
                dataSource: {
                    pageSize: 30,
                    transport: {
                        read:  {
                            url: "/services/campaign_publishers_subid.php?cid=<?php echo $campaign[id]?>&bid=<?php echo $campaign[cpm]?>&uniqueId=<?php echo $uniqueId; ?>",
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
                                    min: 1,
                                        BidAdjustmentvalidation: function (input) {
                                            
                                                if (input.is("[name='BidAdjustment']") && input.val() < 1) {
                                                    input.attr("data-BidAdjustmentvalidation-msg", "Min value is 1");
                                                    return /^[A-Z]/.test(input.val());
                                                }
                                                if (input.is("[name='BidAdjustment']") && input.val() > 999) {
                                                    input.attr("data-BidAdjustmentvalidation-msg", "Max value is 999");
                                                    return /^[A-Z]/.test(input.val());
                                                }
                                            
                                            return true;
                                        }
                                    }

                                },
                                PublisherID: { type: "number",  validation: {
                                    required: true,
                                    min: 0,
                                   
                                }},
                                PublisherSubID: { type: "string", validation : { required : true } },
                                Enabled: { type: "boolean" },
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

                        if (typeof selectedPublisherSubidCampaigns[dataItem.id] != "undefined") {
                            grid.select(row);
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
                                var objectID = dataItem.PublisherID+"@"+dataItem.PublisherSubID;
                                // console.log("DATA ITEM ID ______",dataItem.PublisherID);
                                // console.log("DATA ITEM ID ______",dataItem.PublisherSubID);
                                // console.log("DATA ITEM ID ______", typeof selectedPublisherSubidCampaigns[objectID]);
                                // console.log("selectedPublisherSubidCampaigns  ______",  selectedPublisherSubidCampaigns);
                                // console.log("objectID  ______",objectID);

                               
                                
                   
                                if (typeof selectedPublisherSubidCampaigns[objectID] != "undefined") {
                                   grid.select(row);
                                }

                            });
                        }
                      },

                //filterable: true,
                //change: onClick,

/**/
               columns: [
                    //{  },
                    { field:"PublisherID", headerTemplate:'<center>PublisherID</center>',  editable: isEditable, attributes:{style:"text-align:right;"},editor: categoryDropDownEditor },
                    { field:"PublisherSubID", headerTemplate:'<center>PublisherSubID</center>',  editable: isEditable,attributes:{style:"text-align:right;"} },                    
                    { field: "Enabled", headerTemplate:'<b>Enabled</b>', selectable: true, width: "50px",attributes:{style:"text-align:center;"}},
                    { field: "BidAdjustment", 
                        headerTemplate:'<center>Bid Adjustment</center>',
                        template: '#=kendo.format("{0:p0}", BidAdjustment / 100)#',
                        attributes:{
                            style:"text-align:right;"
                        },
                        editor: function(container, options) {
                            $('<input class="k-input k-textbox" name="' + options.field + '" data-bind="value:' + options.field + '">')
                            .appendTo(container)
                            .kendoNumericTextBox({
                                format: "n0",
                                decimals: 0,
                                min: 1,
                                max: 999
                            });
                        },
                        validation: {
                            required: true,
                            min: 1,
                            max: 999
                        }
                    },
                    { field: "CalculatedBid",
                    editor: function(cont, options) {
                    
                        $("<span>" + options.model.CalculatedBid + "</span>").appendTo(cont);
                    }, headerTemplate:'<center>Calculated Bid</center>',template: '#=kendo.format("{0:c2}", CalculatedBid )#',attributes:{style:"text-align:right;"}}],
                    /**/
                save: function(data) {

                    
                    if (data.values.BidAdjustment) {
                        var test = data.model.set("CalculatedBid", ((data.values.BidAdjustment * campaignCPM) / 100));
                        var objectID = data.model.get("PublisherID")+"@"+data.model.get("PublisherSubID");
                   
                        if (typeof selectedPublisherSubidCampaigns[objectID] != "undefined") {
                            selectedPublisherSubidCampaigns[objectID] = data.values.BidAdjustment;
                        }
                        document.getElementById('publishersubidcampaigns').value= JSON.stringify(selectedPublisherSubidCampaigns);
                 
                    }
                }, 

            });
            var grid = $("#publishers_view").data("kendoGrid");
            grid.tbody.on("click", ".k-checkbox", onClick);
            document.getElementById('publishersubidcampaigns').value='{<?php echo $strArray?>}';
        });

      function isEditable(e){
        var dataSource = $("#publishers_view").data("kendoGrid").dataSource;
        // If the id(ProductID) is null, then it is editable.
        return isEmpty(e.ID);

      }

    function isEmpty(obj) {
        for(var key in obj) {
            if(obj.hasOwnProperty(key))
                return false;
        }
        return true;
    }


     function categoryDropDownEditor(container, options) {

        // alert("https://mydsp.yeesshh.com/services/campaign_publishers.php?cid=<?php echo $campaign[id]?>&bid=<?php echo$campaign[cpm]?>");
        $('<input required name="' + options.field + '"/>')
            .appendTo(container)
            .kendoDropDownList({
                autoBind: false,
                dataTextField: "PublisherID",
                dataValueField: "PublisherID",
                dataSource: {
                    type: "jsonp",
                    transport: {
                        read:  {
                            url: "/services/campaign_publishers.php?type=publisher_whitelisted&cat=<?php echo $cat; ?>&cid=<?php echo $campaign[id]?>&bid=<?php echo$campaign[cpm]?>" + '&option=5',
                            dataType: "jsonp"
                        }
                    }
                }
            });
    }
    </script>

  <?php if (isset($errorMessage) && $errorMessage) { ?>
      <script>
          showErrorMessage('<?php echo $errorMessage ?>');
      </script>
  <?php } ?>

  </body>
</html>
