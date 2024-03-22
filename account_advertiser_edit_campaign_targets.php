<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

$campaignId = $id =(int)$_REQUEST['id'];
if($id<'1'){ die(); }

$extra_condition = "";
if($q[usertype]!='admin'){$extra_condition = " AND `username`='$user' ";}

$campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$id' $extra_condition "));
if( $campaign['id'] != $campaignId ){ die(); }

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

                // ** Update values
                if(isset($_POST['dosub'])){
                    // ** Get the new list
                    $arPublisherSpezializedList = [];
                    $sSelectedPublishers = htmlspecialchars(strip_tags($_REQUEST['publishercampaigns']),ENT_QUOTES);
                    $sSelectedPublishers = ltrim(rtrim($sSelectedPublishers, "}"), "{");
                    $arSelectedPublishers = explode(',', $sSelectedPublishers);
                    foreach ($arSelectedPublishers as $sPublisher) {
                        if (empty($sPublisher)) continue;
                        $arTmp = explode(":", $sPublisher);
                        $publisherId =  str_replace('&quot;', '', $arTmp[0]);
                        $bid_adjustment =  str_replace('&quot;', '', $arTmp[1]);
                        $arPublisherSpezializedList[$publisherId] = [
                                'publisherId' => $publisherId,
                                'bid_adjustment' => $bid_adjustment,
                                'updated' => 0,
                            ];
                    }

                    // ** Update the database list.
                    $query = "select publisher_id, bid_adjustment from campaign_publisher_subids where campaign_id = {$campaignId} and publisher_id > 0 and publisher_subid = '*'";
                    $oPublishersResult = mysql_query($query);
                    while($row = mysql_fetch_array($oPublishersResult)) {
                        $publisherId = $row['publisher_id'];
                        if (isset($arPublisherSpezializedList[$publisherId])) {
                            $bid_adjustment = $arPublisherSpezializedList[$publisherId]['bid_adjustment'];
                            $query = "update campaign_publisher_subids set bid_adjustment = {$bid_adjustment}, date_updated = now() where campaign_id = {$campaignId} and publisher_id = '{$row['publisher_id']}' and publisher_subid = '*' and bid_adjustment != {$bid_adjustment} ";
                            mysql_query($query);
                            $arPublisherSpezializedList[$publisherId]['updated'] = 1;
                        } else if ( !in_array($row['bid_adjustment'], [0, 100]) ) {
                            $bid_adjustment = $row['bid_adjustment'];
                            $query = "delete from campaign_publisher_subids where campaign_id = {$campaignId} and publisher_id = {$publisherId} and publisher_subid = '*' and bid_adjustment = {$bid_adjustment} ";
                            mysql_query($query);
                        }
                    }

                    foreach( $arPublisherSpezializedList as $publisherId => $arPublisher ) {
                        if ($arPublisher['updated']) continue;
                        $bid_adjustment = $arPublisher['bid_adjustment'];

                        $query = "insert into campaign_publisher_subids (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`,`date_created`,`date_updated`) 
                                    values ({$campaignId}, {$publisherId}, '*', {$bid_adjustment}, now(), now()) ";
                        mysql_query($query);
                    }

//                    $query = "select publisher_id from campaign_publisher_subids where campaign_id = {$id} and publisher_id > 0 and publisher_subid = '*'";
//                    $oPublishersResult = mysql_query($query);
//                    while($row = mysql_fetch_array($oPublishersResult))
//                    {
//                        $publishersAll[] = $row['publisher_id'];
//
//                        // ** Restore default values
//                        $query = "update campaign_publisher_subids set bid_adjustment = 100, date_updated = now() where campaign_id = {$id} and publisher_id = {$row['publisher_id']} and publisher_subid = '*' and bid_adjustment != 100 ";
//                        mysql_query($query);
//                    }
//
//                    $sSelectedPublishers = htmlspecialchars(strip_tags($_REQUEST['publishercampaigns']),ENT_QUOTES);
//                    $sSelectedPublishers = ltrim(rtrim($sSelectedPublishers, "}"), "{");
//                    $arSelectedPublishers = explode(',', $sSelectedPublishers);
//
//                    foreach ($arSelectedPublishers as $eachPubCampaign) {
//                        $eachPublisher = explode(":", $eachPubCampaign);
//                        $eachPublisher[0] =  str_replace('&quot;', '', $eachPublisher[0]);
//                        $eachPublisher[1] =  str_replace('&quot;', '', $eachPublisher[1]);
//                        $bid_adjustment = $subidtargetingpost == '0' ? 0 : (int)$eachPublisher[1];
//
//                        if($eachPublisher[0] > 0 && $bid_adjustment != 100 ){
//                            $query = "update campaign_publisher_subids set bid_adjustment = {$bid_adjustment}, date_updated = now() where campaign_id = {$id} and publisher_id = {$eachPublisher[0]} and publisher_subid = '*' and bid_adjustment = 100 ";
//                            mysql_query($query);
//                        }
//                    }
//                }
//
//
//                if($q[usertype] == 'admin'){
//                    $whereCal =  "`id`='$id'";
//                }else{
//                    $whereCal = "`id`='$id' AND `username`='$user'";
//                }
//
//                //get campaign info
//                $campaign = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE $whereCal "));
//                $countryarr = explode(";",substr($campaign[country],0,-1));
//                $categoryarr = explode(";",substr($campaign[category],0,-1));
//                $browserarr = explode(";",substr($campaign[browser],0,-1));
//                $opsysarr = explode(";",substr($campaign[os],0,-1));
//                $originarr = explode(";",substr($campaign[origin],0,-1));
//                $keywordarr = explode(";",substr($campaign[keyword],0,-1));
//                $blockedarr = explode(";",substr($campaign[blocked],0,-1));
//                $dtarr = explode(";",substr($campaign[domain_targeted],0,-1));
//                //new array's
//                $dayparting = explode(";",substr($campaign[dayparting],0,-1));
//                $dpartarr = $dayparting;
//                $devicetypearr = explode(";",substr($campaign[devices],0,-1));
//                $devicebrandarr = explode(";",substr($campaign[devicebrand],0,-1));
//                $connectiontypearr = explode(";",substr($campaign[connectiontype],0,-1));
//                $publishersarr = explode(";",substr($campaign[publisherfeeds],0,-1));
//                $subidsarr = str_replace(";", "\n", substr($campaign[subids],0,-1));
//
//                $campaign[startend] = date( "Y/m/d", strtotime( $campaign[start_date] ) )." - ".date( "Y/m/d", strtotime( $campaign[end_date] ) );
//
//
//
//                //get campaign publishers
//                $strArray = "";
//
//                $campaign_publisher = "SELECT * FROM campaign_publisher_subids where campaign_id = {$id} AND publisher_id != '*' AND publisher_subid = '*' AND bid_adjustment!='0' AND bid_adjustment!='100' ";
//                $result = mysql_query($campaign_publisher);
//
//                while ($row = mysql_fetch_assoc($result)) {
//
//                    $strArray.= $row[publisher_id].":".$row[bid_adjustment].",";
//                }
//
//
//
//                if($strArray != ""){
//
//                    $strArray = rtrim($strArray, ",");
//                    // //we don't have pubishers selected, that means that we are targeting them all
//                    // $campaign_publisher = "SELECT * FROM publishers where status = 'active' order by id asc";
//                    // $result = mysql_query($campaign_publisher);
//
//                    // while ($row = mysql_fetch_assoc($result)) {
//                    //     $strArray.= $row[id].":100,";
//                    // }
//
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
                                                <?php if ($campaign['ad_format'] == 116) { ?>
                                                <label>Cost per click :</label>
                                                <?php } else { ?>
                                                <label>Bid per thousand impressions :</label>
                                                <?php } ?>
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
        <?php if ( $campaign['ad_format'] == 116 ) { ?>
        var campaignCPM = <?php echo ($campaign[cpm] / 1000) ?>;
        <?php } else {  ?>
        var campaignCPM = <?php echo$campaign[cpm]?>;
        <?php } ?>
        var campaignId = <?php echo $campaign[id]?>;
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
