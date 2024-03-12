<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

$id=(int)$_REQUEST['id'];
if($id<'1'){ die(); }

$extra_condition = "";
if($q[usertype]!='admin'){$extra_condition = " AND `username`='$user' ";}

$campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$id' $extra_condition "));
if($campaign[id]==''){ die(); }

$minbid = '0.50';

// print_r($campaign);exit;
$cat = rtrim(str_replace(";",",",$campaign['category']),',');


$targetingSetDefault = 50;
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Publisher Bid Specialization - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet"
        type="text/css" />
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link href="plugins/select2/select2.css" rel="stylesheet" />
    <link href="plugins/select2/select2-bootstrap.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <link href="css/select2.css" rel="stylesheet" />
    <link href="css/default.css" rel="stylesheet" />
    <link rel="stylesheet" href="checkbox.css" />
    <style>
    .row .col-md-6 div.box {
        width: 125% !important;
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

    function gtag() {
        dataLayer.push(arguments);
    }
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

                            <div class="box box-danger">
                                <div class="box-header with-border">
                                    <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Campaign publisher
                                        Bid Specialization</h3>
                                </div>
                                <form action="account_advertiser_edit_campaign_targets.php?id=<?=$id;?>" method=post>
                                    <div class="box-body">
                                        <?php 
                
                if(isset($_POST['dosub'])){
//                    $pref = $_SERVER['HTTP_REFERER'];
//                    if(!preg_match("/yeesshh.com\/account_advertiser_edit_campaign_targets.php/i",$pref)){ die(); }
                    $publishercampaigns = htmlspecialchars(strip_tags($_REQUEST['publishercampaigns']),ENT_QUOTES);
                    $publishercampaigns = ltrim(rtrim($publishercampaigns, "}"), "{");
                     $quer = "SELECT * FROM publishers where status = 'active' order by id asc";
                    $publishersResult = mysql_query($quer);
                    $publishersAll  = array();
                    while($row = mysql_fetch_array($publishersResult))
                    {
                        $publishersAll[] = $row['id'];
                    }

                    $bidExceedError = false;
                    $eachPublisher = explode(",", $publishercampaigns);
                    foreach ($eachPublisher as $key => $value){
                        $value = explode(":", $value);
//                        if($value[1] == '100'){
//                            $bidExceedError = true;
//                        }
                    }


    				if($publishercampaigns==""){
                        echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Warning!</h4><p>Campaigns need to target at least one publisher.</p></div>';
                    }else{
                        $publishercampaigns = explode(",", $publishercampaigns); 
                        $pub_camp_sql = "";
                        $time = time();
                        if($bidExceedError == true){      
                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Warning!</h4><p>Bid adjustment Value must not be equal to 100</p></div>';
                        }else{

                        
                        //first we delete all the previous mappings
                        $camp_sql = "delete from campaign_publisher_subids WHERE `campaign_id`='$id' AND `publisher_subid`='*' AND bid_adjustment != '100' AND bid_adjustment != '0' ";
                        mysql_query($camp_sql);

                        /*
                        //now we update the targting type
                        $pt = htmlspecialchars($_REQUEST['pt'],ENT_QUOTES);
                        if($pt=='selected'){$publisherstargetingpost='1';} 
                        if($pt=='selectedexec'){$publisherstargetingpost='0';} 
                        */
                       
                        // echo $_REQUEST['publishersubidcampaigns'];
                        //now we remap
                        foreach ($publishercampaigns as $eachPubCampaign) {

                            $eachPublisher = explode(":", $eachPubCampaign); 
                            $eachPublisher[0] =  str_replace('&quot;', '', $eachPublisher[0]);
                            $eachPublisher[1] =  str_replace('&quot;', '', $eachPublisher[1]);                          
                            $bid_adjustment = $subidtargetingpost == '0' ? 0 : (int)$eachPublisher[1];

                            if($eachPublisher[0] > 0 && $bid_adjustment != 100 ){
                                $pub_camp_sql = "replace into campaign_publisher_subids (campaign_id, publisher_id, bid_adjustment,publisher_subid, date_created, date_updated) values ($id, ".$eachPublisher[0].", ".$bid_adjustment.",'*', now(), now());";
                                mysql_query($pub_camp_sql);
                            }
                        }

                        // $subidQueryTon = "SELECT * FROM `campaign_publisher` WHERE `campaign_id`='$id' AND `publisher_id` != '*'  AND  `bid_adjustment` = '100'";

                        // $subidQueryTonResult = mysql_fetch_assoc(mysql_query($subidQueryTon));  


                        mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`bid_adjustment`,`publisher_subid`, date_created, date_updated) VALUES('$id','*','0','*', now(), now())");

                        // if(!$subidQueryTonResult){
                        //     //mysql_query("INSERT INTO `campaign_publisher` (`campaign_id`,`publisher_id`,`bid_adjustment`) VALUES('$id','*','100')"); 
                        // }else{
                        //     mysql_query("INSERT INTO `campaign_publisher` (`campaign_id`,`publisher_id`,`bid_adjustment`) VALUES('$id','*','0')"); 
                        // }  

                        


                       //$camp_sql = "UPDATE `campaigns` SET `publishertargeting`='$publisherstargetingpost' WHERE `id`='$id'";
                       //mysql_query($camp_sql);


                        mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign targeting','Your campaign targetings have been successfully modified.','success','$time','1')");

                        echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-check-square-o"></i> Success!</h4><p>You have successfully updated your campaign targeting.</p></div>';

                    }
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

                $campaign_publisher = "SELECT * FROM campaign_publisher_subids where campaign_id = {$id} AND publisher_id != '*' AND publisher_subid = '*' AND bid_adjustment!='0' AND bid_adjustment!='100' ";
                $result = mysql_query($campaign_publisher);

                while ($row = mysql_fetch_assoc($result)) {
                    
                    $strArray.= $row[publisher_id].":".$row[bid_adjustment].",";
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

                                                <div id="mcs">
                                                    <div class="clearfix" style="margin-bottom:5px;"></div>
                                                    <?php /* <option value="1" <? if(in_array('1',$connectiontypearr)){ echo 'selected'; } ?>>Wi-Fi
                                                    </option> */ ?>
                                                    <div id="publishers_view"></div>
                                                    <input type="hidden" name="publishercampaigns"
                                                        id="publishercampaigns" value="">

                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Publisher Targeting -->



                                    </div>
                                    <div class="box-footer" align=right>
<!--                                        <a href="account_advertiser_edit_campaign.php?id=<?=$id?>"
                                            class="btn btn-danger"><i class="fa fa-reply"></i> Edit Campaign</a> -->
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
    <script src="js/all.min.js"></script>
    <script src="/js/kendo.all.min.js"></script>

    <script>
    $("select").select2();
    </script>
    <script>
        var campaignCPM = <?php echo$campaign[cpm]?>;
        var campaignId = <?php echo $campaign[id]?>;
        var campaignBid = <?php echo$campaign[cpm]?>;
        //prefilling array containging all current selected publisher_campaigns
        var selectedPublisherCampaigns = {
            <?php echo $strArray?>
        };
        var targetSetDefault = "<?php echo $targetingSetDefault; ?>";
        var category = "<?php echo $cat; ?>";
    </script>
    <script src="/js/account_advertiser_edit_campaign_targets.js"></script>

</body>
</html>
