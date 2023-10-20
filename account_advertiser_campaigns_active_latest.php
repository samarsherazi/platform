<?
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q["id"]=='') { header('location: logout.php'); die(); }
//if($p["id"]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
if($q["status"]=='Banned' || $q["status"]=='Deleted') { header('location: logout.php'); die(); }

?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Campaigns - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
  <link rel="icon" type="image/png" href="images/favicon.png">
  <link href="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.css" rel="stylesheet" />
  <link href="css/select2.css" rel="stylesheet"/>
  <link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="css/front-style.css" rel="stylesheet" />
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link href="wizard-v2/css/custom.css" rel="stylesheet" />
    <link rel="stylesheet" href="fnon.min.css">

    <style>
    .is-fixed { position:fixed; margin-top:-191px; z-index:1000;background:#fff; }
    .labelcls { font-weight:400; padding:7px; margin:-7px; display:block; }
    .selected { background:#E2ECF3; }
    </style>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-97850161-2');
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->    


<style type="text/css">
.cmncompaignpage .container {
    max-width: 1430px;
    width: 100%;
}
table .even {
    background: #f5f5f5;
}

table.table-bordered {
    border: 1px solid #ddd;
}

#websites thead tr th,
.table-bordered>tbody>tr>td {
    border-right: 1px solid #ddd !important;
    border-bottom: 1px solid #ddd !important;
}

.table-hover>tbody>tr:not(:nth-child(even)):hover {
    background: transparent;
}
.top_deletete_button_for_array{
    background: #f098a2 !important;
    color: #fff !important;
}
.odd b{

    font-weight: 400 !important;
}
.even b{

    font-weight: 400 !important;
}
.box-danger a.top_deletete_button_for_array:hover {
    color: #fff !important;
   
}
.box-danger a.top_deletete_button_for_array {
   
    border: none;
}
body .actiontblbtns {
    justify-content: flex-start;
}

.actiontblbtns a {
    margin-bottom: 0 !important;
}

.table-responsive.col-md-12 {
    padding: 0;
}

@media(max-width: 992px) {
    .navbar-collapse.pull-left+.navbar-custom-menu {
        position: static;
    }
}

@media(max-width: 940px) {
    body a.yesshbdash {
        padding: 15px 8px !important;
    }
}
@media(max-width: 768px) {
    .dataTables_wrapper .row:first-child {
        display: block !important;
    }
}
@media(max-width: 767px) {
    .navbar-collapse.pull-left+.navbar-custom-menu {
        position: absolute;
    }

    .custom-header div#navbar-collapse {
        width: 100%;
        padding: 0 15px;
    }

    .custom-header div#navbar-collapse ul {
        float: left;
    }

    .table-responsive.col-md-12 {
        padding: 0 10px;
    }
    .main-header .navbar-toggle {
        float: left;
    }
    .custom-header ul.nav.navbar-nav li {
        display: block;
        float: left;
        width: 100%;
    }
    body.skin-red-light .main-header .navbar .nav>li>a {
        padding: 10px 5px;
        float: left;
        width: 100%;
    }
    body.skin-red-light .main-header .navbar .nav>li.dropdown.user.user-menu a.dropdown-toggle {
        padding: 15px 0;
    }
}


@media(max-width:  640px){

    .content{
        padding-left: 0;
        padding-right: 0;
    }
    .content-header{
        padding-left: 0;
        padding-right: 0;
    }
    .content-header a.pull-right{
        float: none !important;
        margin: 10px 0 0;
    }
    .content-header small{
        display: block !important;
    }
    .table-responsive{
        padding: 10px;
    }

}


.record_text {
    border: 1px solid #e7eaec;
    padding: 4px 10px;
    margin-right: 10px;
}


.enable_disable_select {
    
    border: 1px solid #e7eaec;
    padding: 4px 10px;
    margin-right: 10px;
}


ul.nav li {
    display: inline-block;
}
ul.nav {
    display: inline-block;
    margin: 0px;
    padding: 0px;
    float: right;
}

/* .tb_width  th.sorting:first-child {
  width: 11px;
    } */
.tb_width th:first-child {   width: 0px !important }
.tb_width  th:nth-child(2)  {   width: 100px !important }
.tb_width  th:nth-child(3)  {   width: 17px !important }
.tb_width  th:nth-child(4)  {   width: 35px !important }
.tb_width  th:nth-child(5)  {   width: 200px !important }
.tb_width  th:nth-child(6)  {   width: 150px !important }
.tb_width  th:nth-child(7)  {   width: 60px !important }
.tb_width  th:nth-child(8)  {   width: 60px !important }
.tb_width  th:nth-child(9)  {   width: 60px !important }
.tb_width  th:last-child {   width: 100px !important }
/* .tb_width  th:second-child {   width: 72; } */
    /* .dashboard-test_extra_class th.sorting:nth-child(3) {
    max-width: 32px;
} */
.campactivepage .table-responsive.col-md-12 {
        overflow: hidden;
    }

    @media(max-width: 1199px) {
        .campactivepage div#websites_wrapper .row .col-sm-12 {
            overflow: auto;
        }

        .campactivepage div#websites_wrapper .row .col-sm-12 table#websites {
            width: 1200px;
        }
    }

    @media(max-width: 767px) {
        div#sndmenu {
            display: flex !important;
            width: 500px !important;
        }

        div.dataTables_filter label {
            float: left;
        }
    }

    @media(max-width: 480px) {
        .enable_disable_select {
            width: 82px;
        }
    }
</style>

  </head>
  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="skin-red-light layout-top-nav fixed campactivepage cmncompaignpage noleftbar">
  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
  <div class="rgtsidecontent">
    <div class="wrapper">

<? require_once 'account_menu_19042022.php'; ?>      
      
    
      <!-- Full Width Column -->
      <div class="content-wrapper">
        <div class="container">
          <!-- Content Header (Page header) -->
          <section class="content-header">
            <h1>
              Campaigns
              <small>User submitted campaigns.</small>
              <a href="/wizard.php" class="pull-right btn btn-danger"><i class="fa fa-plus fa-fw"></i> Add a new campaign</a>
            </h1>
          </section>

        <!-- Main content -->
        <section class="content">
          
        <div class="row">

            <?
                $time = time();
        if(isset($_POST['add_funds'])){ 


                  
      
            $cid = (int)$_REQUEST['cid'];
            $amount = htmlspecialchars($_REQUEST['amount'],ENT_QUOTES);
            $f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='".$q["username"]."'" ));
            if($f["title"]==''){ die(); }
                    $remainingtest = 10 - $q["test_budget"];
          $minbid = '0.50';

                    /*
                    //min bid logic no longer exists
          if($f["country"]!='all'){ $minbid = $minbid + 0.50; }
          if($f["category"]!='0'){ $minbid = $minbid + 0.30; }
          if($f["browser"]!='0'){ $minbid = $minbid + 0.30; }
          if($f["os"]!='0'){ $minbid = $minbid + 0.30; }
          if($f["origin"]!='0'){ $minbid = $minbid + 0.30; }
          if($f["keyword"]!=''){ $minbid = $minbid + 2; }
                    */
        
        if($amount<'0.01'){ 
                    echo '
                    <div style="position:relative;">
                    <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                    <div class="col-md-12"><div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="fa fa-warning"></i> Warning!</h4>
                    <p>Invalid amount</p>
                    </div></div>
                    </div>
                    </div>
                    ';
        } else if($f["country"]=='all' && $f["category"]=='0' && $f["browser"]=='0' && $f["os"]=='0' && $f["origin"]=='0' && $f["keyword"]=='' && $amount>$remainingtest){
                    echo '
                    <div style="position:relative;">
                    <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                    <div class="col-md-12"><div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="fa fa-warning"></i> Warning!</h4>
                    <p>You can only add $'.$remainingtest.' USD more for a test campaign.</p>
                    </div></div>
                    </div>
                    </div>
                    ';
        } else if($amount>$q["money"]){
                    echo '
                    <div style="position:relative;">
                    <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                    <div class="col-md-12"><div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="fa fa-warning"></i> Warning!</h4>
                    <p>You can not add more money than you have.</p>
                    </div></div>
                    </div>
                    </div>
                    ';
        } else {
                    echo '
                    <div style="position:relative;">
                    <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                    <div class="col-md-12"><div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                    <p>You have successfully added $'.$amount.' USD to your campaign: <b>'.htmlspecialchars_decode($f["title"],ENT_QUOTES).'</b>.</p>
                    </div></div>
                    </div>
                    </div>
                    ';
            $time = time();
                    $campaign_status = "Out of funds";
                    if(($f["budget"] + $amount) > 0){
                        $campaign_status = "Active";
                    }

            mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign funding','You have successfully added $".$amount." USD to your campaign: <b>".htmlspecialchars_decode($f["title"],ENT_QUOTES)."</b>','info','$time','1')");
            
                    // mysql_query("UPDATE `users` SET `money`=`money`-'$amount' WHERE `username`='".$q["username"]."'");
            
                    mysql_query("UPDATE `campaigns` SET `budget`=`budget`+'$amount', `status`='$campaign_status', `synched` = '0', last_budget_applied = '$time:$amount' WHERE `id`='$cid'");
        
            if($f["country"]=='all' && $f["category"]=='0' && $f["browser"]=='0' && $f["os"]=='0' && $f["origin"]=='0' && $f["keyword"]==''){
                mysql_query("UPDATE `users` SET `test_budget`=`test_budget`+'$amount' WHERE `username`='".$q["username"]."'");
            }
        
        }
        
        
        }




        if(isset($_POST['retract_funds'])){
        
        
        $cid = (int)$_REQUEST['cid'];
        $amount = htmlspecialchars($_REQUEST['amount'],ENT_QUOTES);
        $f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='".$q["username"]."'"));
        if($f["title"]==''){ die(); }
        
        if($amount<'0.01'){ 
                echo '
                <div style="position:relative;">
                <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                <div class="col-md-12"><div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Invalid amount</p>
                </div></div>
                </div>
                </div>
                ';
        } else if($amount>$f["budget"]){
                echo '
                <div style="position:relative;">
                <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                <div class="col-md-12"><div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>The amount is above the campaign remaining funds</p>
                </div></div>
                </div>
                </div>
                ';
        } else if($f["status"]=='Pending'){
                echo '
                <div style="position:relative;">
                <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                <div class="col-md-12"><div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You can not withdraw funds from a Pending campaign.</p>
                </div></div>
                </div>
                </div>
                ';
        } else {
                echo '
                <div style="position:relative;">
                <div style="position:absolute;z-index:99999;width:70%;margin-left:15%;margin-top:50px;">
                <div class="col-md-12"><div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                <p>You have successfully retracted $'.$amount.' USD from your campaign: <b>'.htmlspecialchars_decode($f["title"],ENT_QUOTES).'</b>.</p>
                </div></div>
                </div>
                </div>
                ';
        $time = time();
        mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign funding','You have successfully retracted $".$amount." USD from your campaign: <b>".htmlspecialchars_decode($f["title"],ENT_QUOTES)."</b>','info','$time','1')");
        // mysql_query("UPDATE `users` SET `money`=`money`+'$amount' WHERE `username`='".$q["username"]."'");
        mysql_query("UPDATE `campaigns` SET `budget`=`budget`-'$amount', `synched` = '0', last_budget_applied = '$time:-$amount' WHERE `id`='$cid'");
        }
        
        
        }




            ?>



      <div class="col-md-12">
      
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Status and specifications</h3>

                

                </div>
                <div class="box-body">
        <div class="table-responsive col-md-12">

                      <?php
                          session_start();

                          if($_SESSION['message']){?>

                                <div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                              <h4><i class="fa fa-warning"></i> Warning!</h4>
                              <p><? echo $_SESSION['message']; ?></p>
                            </div>
                              
                        <? 
                          
                         }

                         unset($_SESSION['message']);
                      ?>

        <div style="position:relative;width:100%;height:50px;">
                        <div id=sndmenu align=center style="background:#fff;width:100%;padding:10px 0px;display: inline-block;">

                            <div class="pull-left record_text text-left"> Selected: <span class="total_number_row_selected ">0</span>  records </div>
                           <a class="btn btn-sm btn-default pull-left disabled  top_deletete_button_for_array" style="margin-right:8px; background: #f098a2 !important;" onclick="return confirm('Are you sure you want to delete this campaign?');" href=""><i style="color:#fff;" class="fa fa-times fa-fw"></i> Delete</a>
                            <div class="pull-left">
                              <select class="pull-left enable_disable_select">
                                  <option >Campaigns</option>
                                  <option class="select_active_url" selected id = "'.$row["id"].'">Active</option>
                                  <option class="select_pause_url" id = "'.$row["id"].'"  >Not Active</option>
                              </select>
                          </div>

                        <!--  <a id="b6" class="btn btn-sm btn-default pull-right disabled" style="margin-right:3px;" href=""><i class="fa fa-pause fa-fw"></i> Pause</a>
                          <a id="b5" class="btn btn-sm btn-default pull-right disabled" style="margin-right:3px;" href=""><i class="fa fa-play fa-fw"></i> Activate</a>

                        -->
                        </div>
                    </div>
        

        <table id="websites" class="table table-bordered table-hover tb_width">
                    <thead>
                      <tr>
                        <th><input type="checkbox" id="checkall_box"></th>
                        <th style="min-width: 100px;">Actions</th>
                        <th>#ID</th>
                        <th>Enabled</th>
                        <th>Campaign</th>
                        <th>URL</th>
                        <th>Bid</th>
                        <th>Budget</th>
                        <th>Views&nbsp;Today</th>
                        <th>Total&nbsp;Spent</th>
                        
                      </tr>
        
                    </thead>
                    <tbody>
        
        
            <?
            $a = mysql_query("SELECT * FROM `campaigns` WHERE `username`='$user' AND `status` = 'Active' ORDER BY `id` DESC");

            while($row=mysql_fetch_array($a)){
            
            if($row["status"]=='Pending') { $status='<span class="badge">Pending</span>'; }
            if($row["status"]=='Out of funds' && $row["daily_limit_cross"]=='0') { $status='<span class="badge">Out of funds</span>'; }
                        if($row["status"]=='Out of funds' && $row["daily_limit_cross"]=='1' ) { $status='<span class="badge bg-yellow">Daily Limit Reached</span>'; }
                        if($row["status"]=='Out of funds' && $row["advertiser_limit_cross"]=='1' ) { $status='<span class="badge bg-yellow">Advertiser Limit Reached</span>'; }
            if($row["status"]=='Active') { $status='<span class="badge bg-green">Active</span>'; }
            if($row["status"]=='Paused') { $status='<span class="badge bg-orange">Paused</span>'; }
            if($row["status"]=='Denied') { $status='<span class="badge bg-red">Denied</span>'; }
            
            $actions = '';
            if($row["status"]=='Active' || $row["status"]=='Out of funds') { $actions='1'; }
            if($row["status"]=='Paused') { $actions='2'; }
            if($row["status"]=='Pending') { $actions='3'; }
            if($row["status"]=='Denied') { $actions='4'; }
            
            
                        $query = "SELECT * FROM `campaigns` p1 WHERE 
                        (`status`='Active' OR `status`='Paused') AND 
                        `budget`>(`cpm`/1000) AND 
                        (`country` LIKE '%".$row["country"]."%' OR `country`='all') AND 
                        (`category` LIKE '%".$row["category"]."%' OR `category`='0') AND 
                        (`browser` LIKE '%".$row["browser"]."%' OR `browser`='0') AND 
                        (`os` LIKE '%".$row["os"]."%' OR `os`='0') AND 
                        (`origin` LIKE '%".$row["origin"]."%' OR `origin`='0') AND 
                        `cpm`>='".$row["cpm"]."' AND `id`!='".$row["id"]."' AND `allowed`='' 
                        ";

            $position = mysql_num_rows(mysql_query($query));
            $position=$position+1;

            $checked = "";

            // check box if user has selected this city
            if ($actions == 1) {
                $checked = 'checked="checked" ';
            }
            $budget = number_format($row["budget"], 2);
            $campignBudgetCheck  = number_format($row["campaign_budget"], 2);

            if (($budget == 0) && ($campignBudgetCheck == '0')) {
                $budgetval = "No limit";
            } else {
                $budgetval = '$' . $budget;
            }

            echo '<tr id ="idrow_'.$row["id"].'">
                <td  class="checkbox_list_wrapper"><input type="checkbox" id="dmn" name="dmn" class="dm_checkbox_as"  value="'.$row["id"].'|||'.$actions.'"></td>
                <td style="    text-align: center;" >
                    <div class="actiontblbtns">
                    <a class="btn btn-sm btn-default js-btn-tooltip editbtn" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Edit" href="account_advertiser_edit_campaign.php?id='.$row["id"].'"><i class="fa fa-pencil fa-fw"></i></a>
                        <a  class="btn btn-sm btn-default b10 js-btn-tooltip copybtn" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Clone" cidattr='.$row["id"].' href=""><i class="fa fa-copy fa-fw"></i></a>
                        <a  class="btn btn-sm btn-default viewbtn" href="account_advertiser_reports.php?&cid=' . $row["id"] . '&auto=ok"><i class="fa fa-bar-chart" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Stats" width="18px"></i></a>

                       <!-- <a  class="btn btn-sm btn-default" style="    margin-bottom: 10px;" href="account_advertiser_edit_campaign_targets.php?id='.$row["id"].'"><i class="fa fa-bullseye fa-fw"></i></a> -->

                       <a class="btn btn-sm btn-default js-btn-tooltip" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Delete" style="    margin-bottom: 10px;" href="action_campaign_delete.php?id=' . $row["id"] . '"><i style="color:#f14444;" class="fa fa-times fa-fw"></i></a>';
                       if ($budgetval == 'No limit') {
                           echo '<a id="b3" class="btn btn-sm btn-default disabled" style="color: grey !important;border-color: grey !important;" href="action_campaign_add_funds.php?cid=' . $row["id"] . '" data-toggle="modal" data-target=".bs-modal"><i class="fa fa-plus fa-fw" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Add Funds" width="18px"></i></a>
                          <a id="b4" class="btn btn-sm btn-default disabled"  style="color: grey !important;border-color: grey !important;" href="action_campaign_retract_funds.php?cid=' . $row["id"] . '" data-toggle="modal" data-target=".bs-modal"><i class="fa fa-minus fa-fw" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Retract Funds" width="18px"></i></a>';
                        } else {
                            echo '<a id="b3" class="btn btn-sm btn-default " style="color: #00a65a !important;border-color: #00a65a !important;" href="action_campaign_add_funds.php?cid=' . $row["id"] . '" data-toggle="modal" data-target=".bs-modal"><i class="fa fa-plus fa-fw" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Add Funds" width="18px"></i></a>
                           <a id="b4" class="btn btn-sm btn-default "  style="color: #f39c12 !important;border-color: #f39c12 !important; "href="action_campaign_retract_funds.php?cid=' . $row["id"] . '" data-toggle="modal" data-target=".bs-modal"><i class="fa fa-minus fa-fw" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Retract Funds" width="18px"></i></a>';
                        }

                       echo '</div>

                        
                </td>
                <td  class="campainname_id">'.$row["id"].'</td>
                <td>
                    <label class="switch">
                      <input type="checkbox" class="active_pause" '. $checked .' id = "'.$row["id"].'">
                      <span class="slider round"></span>
                    </label>
                </td>
                <td><b>'.htmlspecialchars_decode($row["title"],ENT_QUOTES).'</b></td>
                <td class="url"><a href="'.htmlspecialchars_decode($row["url"],ENT_QUOTES).'" target=_blank>'.trim_text(htmlspecialchars_decode($row["url"],ENT_QUOTES),24).'</a><span>'.htmlspecialchars_decode($row["url"],ENT_QUOTES).'</span></td>
                <td>$'.number_format($row["cpm"],2).'</td>
                <td>$'.number_format($row["budget"],2).'</td>
                <td >'.number_format($row["imp"]).'</td>
                <td>$'.number_format($row["today_spent"],2).'</td>
               
                </tr>';
            }
            ?>
        
        
                    </tbody>
        </table>
        <div class="clearfix" style="margin-bottom:20px;"></div>
                </div>
        </div>
              </div>
      
      </div>
      



          </div><!-- /.row -->
          
          

          </section><!-- /.content -->
        </div><!-- /.container -->
      </div><!-- /.content-wrapper -->
      </div><!-- /.content-wrapper -->
      
      <footer class="main-footer">
        <div class="container">
          Copyright protected &copy; 2010-<?=date("Y");?> <b>Yeesshh Ltd.</b> All rights reserved.
        </div><!-- /.container -->
      </footer>
    <!-- </div> -->
    <!-- ./wrapper -->

    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <script src='plugins/fastclick/fastclick.min.js'></script>
    <script src="dist/js/app.min.js" type="text/javascript"></script> 
    <script src="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js"></script>
    <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
    <script src="//cdn.datatables.net/plug-ins/1.10.24/dataRender/ellipsis.js" type="text/javascript"></script>
    <script type="text/javascript" src="fnon.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script> 
    <script>
    $("select").select2();
    </script>
    <script>
        setInterval(function () {
            if ($(document).height() > $(window).height()) {
                $('.main-footer').addClass('footer-static');
            }else{
                $('.main-footer').removeClass('footer-static');

            }
        }, 1000);
    </script>


  <script>
         var cid;
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }


     $(function () {


            jQuery.extend(jQuery.fn.dataTableExt.oSort, {
                "currency-pre": function (a) {
                    a = (a === "-") ? 0 : a.replace(/[^\d\-\.]/g, "");
                    return parseFloat(a);
                },
                "currency-asc": function (a, b) {
                    return a - b;
                },
                "currency-desc": function (a, b) {
                    return b - a;
                }
            });

           var table = $('#websites').dataTable({
              "bPaginate": false,
              "bLengthChange": false,
              "bFilter": true,
              "bSort": true,
              "bInfo": false,
              "bAutoWidth": false,
              "aaSorting": [],
              "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ,{
                    'targets': 4 //, // the target for this configuration, 0 it's the first column
                    // 'render': $.fn.dataTable.render.ellipsis(20)
                }],
              "aoColumns": [{},{},{},{},{},{"sType": "currency"},{"sType": "currency"},{},{},{"sType": "currency"}],
             

            });

            $("#websites th").mouseover(function() {
            $("#websites").removeClass("tb_width ");
      
        });

        $("table#websites th").on( 'focusout', function() {
            $("#websites").addClass("tb_width ");
            // $("p").css("background-color", "green");
        });



            $(function() {
      var thHeight = $("table#websites th:first").height();
      // $("table#websites th:first").css
      $("table#websites th").resizable({
          handles: "e",
           minHeight: thHeight,
           maxHeight: thHeight,
          // minWidth: 40,
          resize: function (event, ui) {
            var sizerID = "#" + $(event.target).attr("class") + "-sizer";
            var sizerID1 = "#" + $(event.target).attr("class");
            $(sizerID).width(ui.size.width);
          }
      });
    });



        
            $(window).on('scroll', function(){
          
              if($(window).scrollTop() > 191 ) {
                $("#sndmenu").addClass('is-fixed'); 
                $("#sndmenu").width($("#sndmenu").parent().width());
              } else {
                $("#sndmenu").removeClass('is-fixed');
              }
            });


            $(document).on('change', '.active_pause', function() {
            var cid1 = $(this).parent().parent().parent().find(".campainname_id").html();
            var checked = $(this).is(':checked');

            if (checked == true) {
                actionurl = 'action_activate_campaign.php';

            } else {
                actionurl = 'action_pause_campaign.php';
            }
            $(this).removeAttr('checked');
            $(this).attr('disabled', 'disabled');
            $.ajax({
                url: actionurl,
                type: 'post',
                data: {
                    id: cid1
                },
                dataType: "json",
                success: function(data11) {
                    if (data11.msg == 'Campaign_start') {
                        Fnon.Hint.Success(
                            '<b> Congratulations !</b> Your Campaign Is Sucessfully activate', {
                                position: 'center-top',
                                callback: function() {
                                    $("#" + cid1 + "").attr("disabled", false);
                                }
                            });
                       $("#" + cid1 + "").prop("checked", true);
                    } else if (data11.msg == 'Campaign_stop') {
                        Fnon.Hint.Danger(
                            '<b> Sorry !</b> you do not have enough funds to activate your campaign', {
                                position: 'center-top',
                                animation: 'slide-left',
                                spacing: '30px',
                                callback: function() {
                                    $("#" + cid1 + "").attr("disabled", false);
                                    

                                }
                            });

                       $("#" + cid1 + "").prop("checked", false);
                    } else {
                        $('#idrow_'+cid1).remove();
                        Fnon.Hint.Danger(
                            '<b> Congratulations !</b> Your Campaign Is Sucessfully pause', {
                                position: 'center-top',
                                callback: function() {
                                    $("#" + cid1 + "").attr("disabled", false);
                                   
                                }
                            });
                 $("#" + cid1 + "").prop("checked", false);
                    }

                },
                error: function() {
                  Fnon.Hint.Danger(
                            '<b> 404 !</b>Request Page Not Found', {
                                position: 'center-top',
                                animation: 'slide-left',
                                spacing: '30px',
                                callback: function() {
                                    $("#" + cid1 + "").attr("disabled", false);
                                }
                            });
                       $("#" + cid1 + "").prop("checked", true);

                }
            });

        });


        // $(document).ready(function() {
        

        //         $('.active_pause').change(function() {

        //             var id = $(this).parent().parent().parent().find(".campainname_id").html();

        //              var checked = $(this).is(':checked');

        //             if( checked == true){
        //                     //location.href = 'action_pause_campaign.php?id="+arr[0]+"';

        //                     location.href = 'action_activate_campaign.php?id='+id;

                          
                           
        //                  } 
        //                  else{
        //                     //location.href = 'action_activate_campaign.php?id="+arr[0]+"';
        //                     location.href = 'action_pause_campaign.php?id='+id;
        //                  }

        //             });



        // });

       $('body').on('hidden.bs.modal', '.modal', function () {
          $(this).removeData('bs.modal');
        });

        $(".b10").click(function(e) {
            let cid1 = $(this).attr('cidattr');

            if (cid1 != undefined && cid1 != null) {
            window.location = 'wizard.php?id=' + cid1 + '&platform=myDsp';
           
             e.preventDefault();
            }

            // $( "#loader" ).html( '<div align=center><img style="margin:50px;" src=images/loading2.gif></div>' );
               
            //     var actionurl = "_admz/clone_campaign.php";
            //      $.ajax({
            //             url: actionurl,
            //             type: 'post',
            //             data: {id:cid1},
            //             success: function(data) {
            //                  $( "#loader" ).html( data );
            //                  window.location.replace(data);
                           
            //             },
            //             error: function() {
            //                        $( "#loader" ).html( '<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching your reports.</div>' );
            //                      }
            //         });

        });
});



$("#checkall_box").click(function () {


    var campain_id = [];

    i = 0;

    if(this.checked){

            $('.dm_checkbox_as').each(function(){
                this.checked = true;
                $( this ).attr( 'checked', true );

                var id = $(this).val();

                var arr = id.split('|||');
                
                campain_id[i++] = arr[0];

                
           

            });

               
           



            

            $('.top_deletete_button_for_array').removeClass("disabled").prop("href","action_campaign_array_delete.php?id="+campain_id+"");

            var total=$('.checkbox_list_wrapper').parent().parent().find('.dm_checkbox_as').attr( 'checked', true ).length;

            $('.total_number_row_selected').html(total);

        }

        else
        {   
          

             $('.dm_checkbox_as').each(function(){
                this.checked = false;
                $( this ).attr( 'checked', false )

            });

            $('.top_deletete_button_for_array').addClass("disabled").prop("href","");

                var total=$('.checkbox_list_wrapper').parent().parent().find('.dm_checkbox_as').attr( 'checked', true ).length;

                $('.total_number_row_selected').html('0');

              



        }

   

 });


$('.dm_checkbox_as').change(function() {

    

   

    var campain_id = [];
    var i = 0;

            $("#websites tbody").find(".dm_checkbox_as").each(function(){
                if ($(this).prop('checked')==true){ 
                    
                    var id = $(this).val();

                    var arr = id.split('|||');
                    
                    campain_id[i++] = arr[0];


                }
            });


    $('.top_deletete_button_for_array').removeClass("disabled").prop("href","action_campaign_array_delete.php?id="+campain_id+"");
       
    $('.select_active_url').prop("href","action_activate_campaign.php?id="+campain_id+"");

    $('.select_pause_url').prop("href","action_pause_campaign.php?id="+campain_id+"");

    $('.total_number_row_selected').html(i);
    

   

});


   $('.enable_disable_select').on('change', function() {
        var selectenabledisbale = $(this).find(":selected").val() ;

        if( selectenabledisbale == 'Active'){
             location.href = 'account_advertiser_campaigns_active.php';
        }
        else if( selectenabledisbale == 'Campaigns'){
            location.href = 'account_advertiser_campaigns.php';
        }
        else{
             location.href = 'account_advertiser_campaigns_notactive.php';
        }
    });

    </script>

<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>


  </body>
</html>
