<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
require_once '../function.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: ../logout.php'); die(); }
if($q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($q[status]=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");
?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Users - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
  <link rel="icon" type="image/png" href="images/favicon.png">
  <link href="librarii/select2.min.css" rel="stylesheet" />
  <link href="css/select2.css" rel="stylesheet" />
  <link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="fnon.min.css">
        <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <!--[if lt IE 9]>
        <script src="librarii/html5shiv.min.js"></script>
        <script src="librarii/respond.min.js"></script>
    <![endif]-->
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap');
    body,h1,h2,h3,h4,h5,h6,p,div{
      font-family: 'Open Sans', sans-serif;
    }
    .container {
        width: 100%;
    }
    .navbar>.container .navbar-brand {
      margin-left: 0;
    }
    .content-wrapper .container > section {
        padding: 25px 10px;
    }
    .tblupperfrm form#myuserform label {
        font-size: 13px;
    }
    .labelcls { font-weight:400; padding:7px; margin:-7px; display:block; }
    .selected { background:#E2ECF3; }
    .switch {
      position: relative;
      display: inline-block;
      width: 60px;
      height: 34px;
    }
    .switch input { 
      opacity: 0;
      width: 0;
      height: 0;
    }
    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 26px;
      width: 26px;
      left: 4px;
      bottom: 4px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
    }
    input:checked + .slider {
      background-color: #2196F3;
    }

    input:focus + .slider {
      box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }
    .bulkbtn{
      padding: 9px 8px 7px;
      display: -webkit-box;
      display: -ms-flexbox;
      display: flex;
      -webkit-box-align: center;
      -ms-flex-align: center;
      align-items: center;
    }
    .bulkbtn label{
      width: 51px;
      height: 25px;
      margin: 0 0 0 10px;      
    }
    .bulkbtn span{
      font-size: 14px;
      font-weight: bold;
    }
    .bulkbtn .slider{
      border-radius: 40px;
    }
    .bulkbtn .slider:before{
      width: 20px;
      height: 20px;
      left: 3px;
      bottom: 3px;
      border-radius: 40px;

    }

    /*New Style*/
    .main-header .container {
        padding: 0 10px;
    }
    #cmnfulwdhlayout section.content-header {
        border-bottom: 1px solid #e7eaec;
        border-top: 1px solid #e7eaec;
        background: #fff;
        padding: 20px 25px;
    }
    #cmnfulwdhlayout .box-body{        
      padding: 0;
    }
    .tblupperfrm form#myuserform {
        margin: 0 -8px;
        display: flex;
        flex-wrap: wrap;
        align-self: center;
    }
    .tblupperfrm form#myuserform > div {
        padding: 0 8px;
        margin-bottom: 10px;
        max-width: 200px;
        width: 100%;
    }
    .tblupperfrm form#myuserform > div.frmfrstinput {
        max-width: 280px;
    }
    .tblupperfrm form#myuserform > div.submitbtn {
        display: flex;
        align-items: self-end;
        width: initial;
        max-width: initial;
    }
    div#sndmenu {
        display: flex;
        flex-wrap: wrap;
        position: absolute;
        top: 0;
        left: -2px;
        background: transparent !important;
        padding: 0 !important;
        width: 100% !important;
    }
    div#sndmenu > a {
        margin-right: 10px !important;
        display: inline-block;
        padding: 6px 12px;
        margin-bottom: 0;
        font-size: 14px;
        font-weight: 400;
    }
    .cmntblcont {
        padding-top: 50px;
        position: relative;
    }
    #cmnfulwdhlayout table {
        border-collapse: separate;
        border: 1px solid #ddd;
        border-spacing: 0;
    }
    #cmnfulwdhlayout table th {
        border-bottom: 1px solid #ddd;
        border-right: 1px solid #ddd;
        padding: 9px;
        background: transparent;
        font-weight: bold;
        color: #2B2A2A;
        text-align: center;
    }
    #cmnfulwdhlayout table tbody tr:nth-child(odd) {
        background: #fff;
    }
    #cmnfulwdhlayout table tbody tr:nth-child(even) {
        background: #f5f5f5;
    }
    .cmntblcont thead tr:nth-child(2) td > div {
        height: auto !important;
        position: static !important;
    }
    #cmnfulwdhlayout table thead tr th, #cmnfulwdhlayout table >tbody>tr>td {
        border-right: 1px solid #ddd !important;
        border-bottom: 1px solid #ddd !important;
        text-align: center;
    }
    #cmnfulwdhlayout table thead tr th:last-child, #cmnfulwdhlayout table >tbody>tr>td:last-child {
	    border-right: none !important;
	}
    #cmnfulwdhlayout table thead tr th {
	    padding-right: 32px;
	    white-space: nowrap;
	}
	#cmnfulwdhlayout table thead tr th:first-child {
	    padding-right: 8px;
	}
    #cmnfulwdhlayout table >tbody>tr>td{
      width: auto !important;
    }
    .dividing-line {
        margin: 20px 0 5px;
        border-top: 1px solid #ddd;
    }
    .box-content.cmntblcont thead tr:last-child .bulkbtn {
        display: none !important;
    }
    .box-content.cmntblcont thead tr:last-child td{
      border: none;
      padding: 0;
    }
    .cmntblcont div#websites_wrapper > .row:nth-child(2) .col-sm-12 {
	    position: static;
	}
	.cmntblcont div#websites_wrapper table#websites {
	    margin: 0 !important;
	}
    .table-responsive {
      overflow-x: hidden;
  }
  div#websites_wrapper .row:nth-child(2) .col-sm-12 {
      overflow: auto;
  }
  /* .table-responsive .customloader {
    margin: auto;
    width: 50px;
    margin-bottom: -46px;
    margin-top: -5px;
    position: relative;
    z-index: 1;
  } */
  .table-responsive .customloader {
    margin: auto;
    width: 50px;
    margin-top: 15px;
    position: relative;
    z-index: 999999;
}

    @media(max-width: 1199px){
      .main-header .nav>li>a {
          padding: 10px 0px;
      }      
    }

    @media(max-width: 1199px) and (min-width: 768px){
      .main-header .custom-header #navbar-collapse,
      .main-header .navbar-custom-menu {
          display: flex !important;
          align-items: center;
      }
    }


    @media(max-width: 991px){
      .navbar-collapse.pull-left+.navbar-custom-menu {
          position: static;
      }
      body .main-header ul.nav.navbar-nav > li {
            padding: 0 5px;
        }
      .user-menu span.hidden-xs {
          display: none;
      }  
      .navbar>.container .navbar-brand {
          margin-left: 0;
          display: flex;
          align-items: center;
      }
      .navbar-brand>img {
          height: 35px !important;
      } 
      body .main-header .custom-header #navbar-collapse {
          margin-left: 5px;
          margin-right: 5px;
      }
    }
    @media(max-width: 767px){
      .cmntblcont div#websites_wrapper table#websites {
		    margin: 0 !important;
		    border: none;
		}
      .fixed .content-wrapper, .fixed .right-side {
          padding-top: 50px;
      }
      .tblupperfrm form#myuserform > div,
      .tblupperfrm form#myuserform > div.frmfrstinput {
          max-width: 50%;
      }
      .user-menu span.hidden-xs {
          display: inline-block;
      }
      .navbar-collapse.pull-left+.navbar-custom-menu {
          position: absolute;
          top: 8px;
          right: 20px;
      }
      body .navbar-toggle {
          color: #fff;
      }
      body .main-header .custom-header #navbar-collapse {
          width: 100%;
      }
      body.skin-red-light .main-header .navbar .dropdown-menu li a:hover,
      body.skin-red-light .main-header .navbar .nav .open>a,
      .skin-red-light .main-header .navbar .nav>li>a:hover, .skin-red-light .main-header .navbar .nav>li>a:active, .skin-red-light .main-header .navbar .nav>li>a:focus, .skin-red-light .main-header .navbar .nav .open>a, .skin-red-light .main-header .navbar .nav .open>a:hover, .skin-red-light .main-header .navbar .nav .open>a:focus{
        background: transparent;
      }
      .cmntblcont {
          padding-top: 136px;
          position: relative;
      }
      div#sndmenu {          
          padding: 0 !important;
          left: 0;
          justify-content: space-between;
      }
      div#sndmenu > a {
          width: calc(33.33% - 5px);
          margin-bottom: 10px;
          display: block;
          margin-right: 0 !important;
      }
      body .main-header ul.nav.navbar-nav > li {
          padding: 0;
      }
    }
    @media(max-width: 645px){
      
    }
    @media(max-width: 575px){
      div#sndmenu > a {
          width: calc(50% - 5px);
      }
      .cmntblcont {
          padding-top: 182px;
      }
    }
    @media(max-width: 480px){
      .tblupperfrm form#myuserform > div {
        width: 100%;
        max-width: 100%;
      }
      .tblupperfrm form#myuserform > div.frmfrstinput{
        width: 100%;
        max-width: 100%;
      }
      .tblupperfrm form#myuserform > div.submitbtn, .tblupperfrm form#myuserform > div.submitbtn button {
          width: 100%;
          margin-top: 3px;
      }
      #cmnfulwdhlayout section.content-header {
          padding: 20px 10px;
      }
      div#cmnfulwdhlayout > .container {
          padding: 0;
      }
      .main-header .container .custom-header {
          padding: 0;
      }
      .navbar-collapse.pull-left+.navbar-custom-menu {
          right: 0px;
      }
    }
    


    </style>
  </head>
  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="skin-red-light layout-top-nav fixed">
  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">

<? require_once 'account_menu.php'; ?>      
      
      
      <!-- Toster For Resend Email -->

<?php 

$as = $_GET['msg'];

if($as){ ?>

<div aria-live="polite" aria-atomic="true" >
  <div class="toast" style="    position: absolute;
    top: 58px;
    right: 15%;
    z-index: 99999;
    background: goldenrod;
    padding: 5px 10px;
    width: 240px;
    color: #fff;">
    <div class="toast-header">
    
      <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="toast-body">
       Resend email send successfully
    </div>
  </div>
</div>

<?php

}
?>
      
      <!-- Toaster End ---->
      
      <!-- Full Width Column -->
      <div class="content-wrapper" id="cmnfulwdhlayout">
      <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>
            Advertisers
          </h1>
        </section>
        <div class="container">
          

          <!-- Main content -->
          <section class="content">
          
          <div class="row tblupperfrm">

                  <?
        $daterange = (int)$_REQUEST['daterange'];
        $user_id = (int)$_REQUEST['user_id'];
        $username = $_REQUEST['username'];
        $useremail = $_REQUEST['useremail'];
        

      ?>

     <input type="hidden" value="<?php echo $user_id; ?>" id="clickvalue">

     <input type="hidden" value="<?php echo $username; ?>" id="clickvalueusername">



      <div class="col-md-12">        
        <div class="">                
                <!-- <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-cogs fa-fw"></i> Advertisers search and filters</h3>
                </div> -->
                <div class="box-body">
                
                <form method="post" id="myuserform">
                  <input name="advsrh" id="advsrh" type="hidden" class="form-control" readonly style="background-color:#FFF;" value="advsrh"></input>
                <div class="frmfrstinput">
                <label>Join date :</label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                    <input name="daterange" id="daterange" type="text" class="form-control" readonly style="background-color:#FFF;" value="<?=$_REQUEST['daterange'];?>"></input>
                </div>
                </div>
                
               
                <div>
                <label>Adv ID :</label>
                  <input name="user_id" id="user_id" type="text" class="form-control" style="background-color:#FFF;" value="<?=$_REQUEST['user_id'];?>"></input>
                </div>


                <div>
                <label>Adv Name :</label>
                  <input name="username" id="username" type="text" class="form-control" style="background-color:#FFF;" value="<?=$_REQUEST['username'];?>"></input>
                </div>                
                
                <div>
                <label>Adv email :</label>
                  <input name="useremail" id="useremail" type="text" class="form-control" style="background-color:#FFF;" value="<?=$_REQUEST['useremail'];?>"></input>
                </div>                
                             
                <div>
                <label>Adv Status :</label>
                  <select name="status" id="status" tabindex="-1" class="form-control" aria-hidden="true">
                      <option value="">Select Status</option>
                      <option value="Active" <?php if($_REQUEST['status'] == 'Active'){ echo "selected";}?> >ACTIVE</option>
                      <option value="Unverified" <?php if($_REQUEST['status'] == 'Unverified'){ echo "selected";}?> >UNVERIFIED</option>
                      <option value="Banned" <?php if($_REQUEST['status'] == 'Banned'){ echo "selected";}?> >BANNED</option>
                      <option value="Deleted" <?php if($_REQUEST['status'] == 'Deleted'){ echo "selected";}?> >DELETED</option>
                  </select>
                </div> 

                <div class="submitbtn">
                  <button type="button" name="dosubusr" class="btn btn-danger" id="submitautoclieckreportdata">Search</button>
                </div>
        </form>
        <div class="dividing-line"></div>        

        <div class="clearfix" style="margin-bottom:20px;"></div>
                </div>
              </div>

      </div>

    </div>

          <?
          $stat = $_REQUEST['stat'];
          if($stat!='Active' && $stat!='Banned'){ $stat='Active'; }
          ?>

          
              <!-- Custom Tabs (Pulled to the right) -->
              <div class="nav-tabs-custom-new">
<!--                 <ul class="nav nav-tabs pull-right">
                  <li <? if($stat=='Active'){ ?> class="active" <? } ?>><a href="users.php?stat=Active">Active users</a></li>
                  <li <? if($stat=='Banned'){ ?> class="active" <? } ?>><a href="users.php?stat=Banned">Banned users</a></li>
                  <li class="pull-left header"><i class="fa fa-th"></i> <? if($stat=='Active'){ echo 'Active users'; } if($stat=='Banned'){ echo 'Banned users'; } ?></li>
                </ul> -->
                <div class="box-content cmntblcont">
          
          
          <div class="table-responsive" id=loader>
          <div class="customloader"><img src="images/loading2.gif"></div>
          <div class="tblabovebtns">
            <!-- <div class="bulkbtn">
              <span class="nm_text">Bulk Delete:</span>
              <label class="switch">              
                <input type="checkbox" class="switch_btn">
                <span class="slider"></span>
              </label>
            </div> -->
            <div id="sndmenu" style="background:#fff;width:100%;padding:10px 0px;">
              <a id="b1" href="" class="btn btn-sm btn-default disabled"><i class="fa fa-info-circle"></i> Details</a>
              <a id="b2" href="" class="btn btn-sm btn-default disabled"><i class="fa fa-cogs"></i> Edit</a>
                    <a id="b7" href="javascript:void(0)" onclick="confirmDelete(event);" del_id="" class="btn btn-sm btn-danger disabled"><i class="fa fa-times"></i> Delete</a>
                    <!-- <a id="b7" href="javascript:void(0)" onclick="confirmDelete(event);" del_id="" class="btn btn-sm btn-danger disabled"><i class="fa fa-times"></i> Bulk Delete</a> -->
              <!--<a id="b3" href="" class="btn btn-sm btn-default disabled"><i class="fa fa-times"></i> Move $$$</a>-->
              <a id="b4" href="" class="btn btn-sm btn-warning pull-right disabled" style="margin-right:8px;"><i class="fa fa-times"></i> Ban</a>
              <a id="b5" href="" class="btn btn-sm btn-success pull-right disabled" style="margin-right:3px;"><i class="fa fa-check"></i> Activate</a>
              <a id="b6" href="" class="btn btn-sm btn-success pull-right disabled" style="margin-right:3px;"><i class="fa fa-check"></i> Resend Email</a>
              <a id="b9" class="btn btn-sm btn-success pull-right disabled" style="margin-right:3px;">Bulk Disabled</a>
            </div>
          </div>
          <table id="websites" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th id="checkradio"><input type="checkbox" id="bulkcheck" name="bulkcheck" class="bulkcheck" autocomplete="off" disabled></th>
              <th id="userid">#ID</th>
              <th id="usernm">Username</th>
              <th id="curbal">Current Balance </th>
              <th id="tran">Transactions</th>                    
              <th id="countr">Country</th>
              <th id="ip">IP</th>
              <th id="jd">Join Date</th>
              <th id="laston">Last online</th>
              <th id="statusval">Status</th>
              <th id="action">Actions</th>
            </tr>
          </thead>
          <tbody>
            
          </tbody>
          </table>
          </div><div class="clearfix"></div>
          
          
          
                </div><!-- /.tab-content -->
              </div><!-- nav-tabs-custom -->
          

          </section><!-- /.content -->
        </div><!-- /.container -->
      </div><!-- /.content-wrapper -->
      <footer class="main-footer">
        <div class="container">
          Copyright protected &copy; 2010-<?=date("Y");?> <b>Yeesshh Ltd.</b> All rights reserved.
        </div><!-- /.container -->
      </footer>
    </div><!-- ./wrapper -->

    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <script src='plugins/fastclick/fastclick.min.js'></script>
    <script src="dist/js/app.min.js" type="text/javascript"></script>
    <script src="librarii/select2.min.js"></script>
    <link href="librarii/select2.css" rel="stylesheet" />
  <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
  <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
  <script src="//cdn.datatables.net/plug-ins/1.10.24/dataRender/ellipsis.js" type="text/javascript"></script>
  
  <script type="text/javascript" src="fnon.min.js"></script>
    <script src="librarii/moment.min.js" type="text/javascript"></script>
    <script src="plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script> 
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
  <!-- Include a polyfill for ES6 Promises (optional) for IE11 -->
    <script src="https://cdn.jsdelivr.net/npm/promise-polyfill@8/dist/polyfill.js"></script>

    <!-- Yandex.Metrika counter -->
<script type="text/javascript" >
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();
   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

   ym(89472561, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true
   });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/89472561" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->


    <script> 
    var checkval="";
        $(".customloader").show();
        $("#websites_wrapper").hide();
        $("#websites_wrapper").attr("style","display:none;");
    var table=$('#websites').dataTable({
            "bPaginate": true,
            "sPaginationType":"full_numbers",
            "iDisplayLength": 30,
            "bLengthChange": false,
            "bFilter": false,
	 	        "stateSave": true,
            "bSort": true,
            "bInfo": true,
            "bAutoWidth": false,
            "aaSorting": [[1,'desc']],
            "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ],
          "ajax": "users_ssp_ajax_15.php"
        });
        var advsrh=$("#advsrh").val();
        var daterange=$("#daterange").val();
        var user_id=$("#user_id").val();
        var username=$("#username").val();
        var useremail=$("#useremail").val();
        var status=$("#status").val();

        var actionurl = "users_ssp_ajax_15.php";

        // $(function() {
        // var thHeight = $("table#websites th:first").height();
        // $("table#websites th").resizable({
        //     handles: "e",
        //     minHeight: thHeight,
        //     maxHeight: thHeight,
        //     minWidth: 40,
        //     resize: function (event, ui) {
        //         var sizerID = "#" + $(event.target).attr("id") + "-sizer";
        //         $(sizerID).width(ui.size.width);
        //     }
        // });
        // });

        $(document).on('click', '#b9', function(event){
          $("#b1").addClass("disabled").prop("href",""); 
          $("#b2").addClass("disabled").prop("href","");
          $("#b3").addClass("disabled").prop("href","");
          $("#b4").addClass("disabled").prop("href","");
          $("#b5").addClass("disabled").prop("href","");
          $("#b6").addClass("disabled").prop("href","");
          $('#b7').attr("del_id","");
          $("#b7").addClass("disabled").prop("href","");
          var btntext=$(this).text();
          if(btntext=="Bulk Disabled")
          {
                $(this).text('Bulk Enabled');
                $('.bulkcheck').removeAttr("disabled");
                $(".dmn_radio").hide();
                $(".dmn_check").show();
                if($('.dmn_check').is(':checked'))
                {
                  $(".dmn_check").removeAttr("checked");
                  $(".dmn_check").prop("checked",false);
                }
          }
          else
          {
                $(this).text('Bulk Disabled');
                $('.bulkcheck').attr("disabled",true);
                if($('.bulkcheck').is(':checked'))
                {
                  $('.bulkcheck').removeAttr("checked");
                }
                $(".dmn_check").hide();
                $(".dmn_radio").show();
          }
        });


    $(document).on("click",".dmn_check",function(){
      var arr_dmn = [];
      i_dmn = 0;
        var check_val=$("#b7").attr("del_id");
        check_val=check_val.replace(/,,/g, ",");
        if(check_val!="")
        {
          arr_dmn=check_val.split(",");
        }
        if($('.bulkcheck').is(':checked')==true)
        {
            var curr_val=$(this).attr("value");
            if (this.checked)
            {
                $(this).attr("checked",true); 
                arr_dmn.splice(0,0,curr_val);
                // check_val=check_val +","+ curr_val;
            }
            else
            {
                $(this).removeAttr("checked"); 
                arr_dmn.splice($.inArray(curr_val, arr_dmn),1);
                // check_val=check_val.replace(curr_val,"");
            }
            // if(check_val==",") { check_val=check_val.replace(/,/g, "");}
            $("#b7").attr("del_id",arr_dmn);
            $("#b7").removeClass("disabled");
                        
        }
        else if($("#b9").text()=="Bulk Enabled")
        {
            var curr_val=$(this).attr("value");
            if (this.checked)
            {
                $(this).attr("checked",true); 
                arr_dmn.splice(0,0,curr_val);
                // check_val=check_val +","+ curr_val;
            }
            else
            {
                $(this).removeAttr("checked"); 
                arr_dmn.splice($.inArray(curr_val, arr_dmn),1);
                // check_val=check_val.replace(curr_val,"");
            }
            // if(check_val==",") { check_val=check_val.replace(/,/g, "");}
            $("#b7").attr("del_id",arr_dmn);
            $("#b7").removeClass("disabled");
        }
        
        // else
        // {
        //     var valuesArray = $('.dmn_check:checked').map(function() {return this.value;}).get().join(',');
        //     if(valuesArray != ""){
        //         var vle = valuesArray;
        //         $("#b7").removeClass("disabled");
        //         if(check_val=="")
        //         {
        //             $("#b7").attr("del_id",vle);
        //         }
        //         else
        //         {
        //             check_val=check_val.replace(vle,"");
        //             $("#b7").attr("del_id", check_val +","+ vle);
        //         }
        //     }else{
        //         $("#b7").addClass("disabled").prop("href","");
        //     }
        //     if(check_val==",") { check_val=check_val.replace(/,/g, "");}
        //     $("#b7").attr("del_id",check_val);
        //     $("#b7").removeClass("disabled");
        // }
        // var ids=$("#b7").attr("del_id").split(",");
        // console.log(arr_dmn);
        var arrlength=arr_dmn.length;
        if(arrlength==1)
        {
                  var status = $(".s_"+arr_dmn[0]).text();
                  var lastonline = $(".l_"+arr_dmn[0]).text();
            // $("#b2").removeClass("disabled").prop("href","admin_edit_migrationfile_latest.php?table=users&wfield=id&wvalue="+$("#b7").attr("del_id")+"");
            // $("#b1").removeClass("disabled").prop("href","users_migrationfile_details_latest.php?id="+arr_dmn[0]+"");
            $("#b1").removeClass("disabled").attr("userid","b1_"+arr_dmn[0]);
            $("#b2").removeClass("disabled").attr("userid","b2_"+arr_dmn[0]);
            $("#b4").removeClass("disabled").attr("userid","b4_"+arr_dmn[0]);
            $("#b5").removeClass("disabled").attr("userid","b5_"+arr_dmn[0]);
            if((status == 'Unverified') || (lastonline == 'Not confirmed')){
              $("#b6").removeClass("disabled").attr("userid","b6_"+arr_dmn[0]);
            }else{
              $("#b6").addClass("disabled").attr("userid","");
            } 
        }
        else{
            $("#b1").addClass("disabled").prop("href","");
            $("#b2").addClass("disabled").prop("href","");
                  $("#b4").addClass("disabled").prop("href","");
                  $("#b5").addClass("disabled").prop("href","");
                  $("#b6").addClass("disabled").prop("href","");
        }
        
    });
    // $(document).on('click', '#b9', function(event){
    //     $("#b1").addClass("disabled").prop("href",""); 
    //   $("#b2").addClass("disabled").prop("href","");
    //   $("#b3").addClass("disabled").prop("href","");
    //   $("#b4").addClass("disabled").prop("href","");
    //   $("#b5").addClass("disabled").prop("href","");
    //   $("#b6").addClass("disabled").prop("href","");
      
    //   $('#b7').attr("del_id","");
    //   $("#b1").addClass("disabled").prop("href","");
    //   $("#b2").addClass("disabled").prop("href","");
    //     $(".customloader").show();
    //     $("#websites_wrapper").hide();
    //     $("#websites_wrapper").attr("style","display:none;");
    //       var btntext=$(this).text();
    //       if(btntext=="Bulk Disabled")
    //       {
    //             $(this).text('Bulk Enabled');
    //             $('.bulkcheck').removeAttr("disabled");
    //             $(".dmn_radio").hide();
    //             $(".dmn_check").show();
    //             var advsrh=$("#advsrh").val();
    //             var daterange=$("#daterange").val();
    //             var user_id=$("#user_id").val();
    //             var username=$("#username").val();
    //             var useremail=$("#useremail").val();
    //             var status=$("#status").val(); 
    //             checkval="dmn_checkshow"; 

    //             $.ajax({
    //                     url: actionurl,
    //                     type: 'post',
    //                     data: {advsrh: advsrh,daterange: daterange,user_id: user_id,username: username,useremail: useremail,status: status,checkval: checkval},
    //                     success: function(data) {
    //                       $('#websites').DataTable().destroy();
    //                         $('#websites').find('tbody').empty();
    //                         $('#websites').find('tbody').append(data);
    //                       var table = $('#websites').dataTable({
    //                         "bPaginate": true,
    //                         "sPaginationType":"full_numbers",
    //                         "iDisplayLength": 30,
    //                         "bLengthChange": false,
    //                         "bFilter": false,
    //                         "stateSave": true,
    //                         "bSort": true,
    //                         "bInfo": true,
    //                         "bAutoWidth": false,
    //                         "aaSorting": [[1,'desc']],
    //                         "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ],
    //                       });   
                          
    //                             },
    //                     error: function() {
    //                               $( "#loader" ).html( '<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching users.</div>' );
    //                             }
    //               });       
    //         }
    //         else
    //         {
    //             $(this).text('Bulk Disabled');
    //             $('.bulkcheck').attr("disabled",true);
    //             if($('.bulkcheck').is(':checked'))
    //             {
    //               $('.bulkcheck').removeAttr("checked");
    //             }
    //             $(".dmn_check").hide();
    //             $(".dmn_radio").show();
    //             var advsrh=$("#advsrh").val();
    //             var daterange=$("#daterange").val();
    //             var user_id=$("#user_id").val();
    //             var username=$("#username").val();
    //             var useremail=$("#useremail").val();
    //             var status=$("#status").val();
    //             checkval="dmn_checkhide";

    //             $.ajax({
    //                     url: actionurl,
    //                     type: 'post',
    //                     data: {advsrh: advsrh,daterange: daterange,user_id: user_id,username: username,useremail: useremail,status: status,checkval: checkval},
    //                     success: function(data) {
    //                       $('#websites').DataTable().destroy();
    //                         $('#websites').find('tbody').empty();
    //                         $('#websites').find('tbody').append(data);
    //                       var table = $('#websites').dataTable({
    //                         "bPaginate": true,
    //                         "sPaginationType":"full_numbers",
    //                         "iDisplayLength": 30,
    //                         "bLengthChange": false,
    //                         "bFilter": false,
    //                         "stateSave": true,
    //                         "bSort": true,
    //                         "bInfo": true,
    //                         "bAutoWidth": false,
    //                         "aaSorting": [[1,'desc']],
    //                         "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ],
    //                       });   
                          
    //                             },
    //                     error: function() {
    //                               $( "#loader" ).html( '<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching users.</div>' );
    //                             }
    //             });          
    //         }
    // });
    

    
    $(document).on('change', '.bulkcheck', function(event){
      var arrcheck = [];
        // var check_value=$("#b7").attr("del_id");
        // check_value=check_value.replace(/,,/g, ",");
        // if(check_value==",")
        // {
        //   check_value="";
        // }
        // arrcheck=check_value.split(",");
        
        if (this.checked) {
            $(this).attr('checked', true);
            $("tr").each(function(){
              if($(this).find('.dmn_check').attr("value")!=undefined)
              {
                if($(this).find('.dmn_check').is(':checked')!=true){
                  $(this).find('.dmn_check').attr('checked', true);
                  $(this).find('.dmn_check').prop('checked', true);
                }
                if($(this).find('.dmn_check').is(':checked')==true){
                  // if(($.inArray($(this).find('.dmn_check').attr("value"), arrcheck))<0)
                  // {
                    arrcheck.splice(0,0,$(this).find('.dmn_check').attr("value"));
                  // }
                }
              }
            });
            if (arrcheck != ""){
                $("#b7").removeClass("disabled");
                $("#b7").attr("del_id",arrcheck);
              // if(check_value=="")
              // {
              //   var vle = arr;
              //   $("#b7").removeClass("disabled");
              //   $("#b7").attr("del_id",vle);
              // }
              // else
              // {
              //   var select_id=check_value.replace(arr,"");
              //   $("#b7").removeClass("disabled");
              //   $("#b7").attr("del_id", select_id +","+ arr);
              // }
            }else{
                $("#b7").addClass("disabled").prop("href","");
            }
            $("#b1").addClass("disabled").prop("href","");
            $("#b2").addClass("disabled").prop("href","");
                  $("#b4").addClass("disabled").prop("href","");
                  $("#b5").addClass("disabled").prop("href","");
                  $("#b6").addClass("disabled").prop("href","");
        } else {
            $(this).removeAttr('checked');
            $("#b7").addClass("disabled").prop("href","");
            $("tr").each(function(){
              $(this).find('.dmn_check').removeAttr('checked');
              if($(this).find('.dmn_check').attr("value")!=undefined)
              {
                arrcheck.splice($.inArray($(this).find('.dmn_check').attr("value"), arrcheck),1);
              // arrk[k++] = $(this).find('.dmn_check').attr("value");
              }
            });
            // var vle=$("#b7").attr("del_id").replace(arrk,"");
            $("#b7").attr("del_id",arrcheck);
        }
    });
  </script>
  <script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }
    </script>
    <script>
      function getCookie(cname) {
      var name = cname + "=";
      var decodedCookie = decodeURIComponent(document.cookie);
      var ca = decodedCookie.split(';');
      for(var i = 0; i <ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == ' ') {
          c = c.substring(1);
        }
        if (c.indexOf(name) == 0) {
          return c.substring(name.length, c.length);
        }
      }
      return "";
    }

        $('#daterange').daterangepicker({
        ranges: {
           'Today': [moment(), moment()],
           'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
           'Last 7 Days': [moment().subtract(6, 'days'), moment()],
           'Last 30 Days': [moment().subtract(29, 'days'), moment()],
           'Last 90 Days': [moment().subtract(89, 'days'), moment()],
           'This Month': [moment().startOf('month'), moment().endOf('month')],
             'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
        },
    startDate: moment(),
    endDate: moment(),
    minDate: moment().subtract(89, 'days'),
    maxDate: moment(),
    format: 'YYYY/MM/DD',
    
    });

    //hang on event of form with id=myuserform
    $(document).on('click', 'button[name="dosubusr"]', function(event) {
        $(".customloader").show();
        $("#websites_wrapper").hide();
        $("#websites_wrapper").attr("style","display:none;");
        if(getCookie("PuTlogged") == ""){
          location = "/logout.php"
        }
        $('#b7').attr("del_id","");
        $("#b1").addClass("disabled").prop("href","");
        $("#b2").addClass("disabled").prop("href","");
                  $("#b4").addClass("disabled").prop("href","");
                  $("#b5").addClass("disabled").prop("href","");
                  $("#b6").addClass("disabled").prop("href","");
        var advsrh=$("#advsrh").val();
        var daterange=$("#daterange").val();
        var user_id=$("#user_id").val();
        var username=$("#username").val();
        var useremail=$("#useremail").val();
        var status=$("#status").val();
        if($("#b9").text()=="Bulk Enabled")
        {
          checkval="dmn_checkshow";
        }
        else
        {
          checkval="dmn_checkhide";
        }
         $.ajax({
                url: actionurl,
                type: 'post',
                data: {advsrh: advsrh,daterange: daterange,user_id: user_id,username: username,useremail: useremail,status: status,checkval: checkval},
                success: function(data) {
                  $('#websites').DataTable().destroy();
                    $('#websites').find('tbody').empty();
                    $('#websites').find('tbody').append(data);
                  var table = $('#websites').dataTable({
                    "bPaginate": true,
                    "sPaginationType":"full_numbers",
                    "iDisplayLength": 30,
                    "bLengthChange": false,
                    "bFilter": false,
                    "stateSave": true,
                    "bSort": true,
                    "bInfo": true,
                    "bAutoWidth": false,
                    "aaSorting": [[1,'desc']],
                    "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ],
                  });   
                  
                         },
                error: function() {
                           $( "#loader" ).html( '<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching users.</div>' );
                         }
            });

    });

    </script>
    <script>
    $(window).on('scroll', function(){
  
  if($(window).scrollTop() > 190 ) {
    $("#sndmenu").addClass('is-fixed'); 
    $("#sndmenu").width($("#sndmenu").parent().width());
  } else {
    $("#sndmenu").removeClass('is-fixed');
  }
  });
  


function confirmDelete(e)
        { e.preventDefault();

          Swal.fire({
              title: 'Are you sure?',
              text: 'You want to delete this advertiser!',
              icon: 'warning',
              showCancelButton: 'true',
              confirmButtonText: 'Yes, delete it!',
              cancelButtonText: 'No, keep it'
            }).then((result) => {
              if (result.value) {
                Swal.fire(
                  'Deleted!',
                  'Advertiser is deleted.',
                  'success'
                );
              var vle =$('#b7').attr('del_id');
              location.href = "admin_actions.php?action=SOFTDELETE&table=users&field=status&value=Deleted&wfield=id&wvalue="+vle+"";
              } else if (result.dismiss === Swal.DismissReason.cancel) {
                Swal.fire(
                  'Cancelled',
                  'Advertiser is not deleted :)',
                  'error'
                )
              }
            });    
        }

    </script>

  
  <script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }

    $(document).on('click','.paginate_button', function() {
      $("#b7").attr("del_id", "");
      $("#b7").addClass("disabled").prop("href","");
      $("#b1").addClass("disabled").prop("href","");
      $("#b2").addClass("disabled").prop("href","");
                  $("#b4").addClass("disabled").prop("href","");
                  $("#b5").addClass("disabled").prop("href","");
                  $("#b6").addClass("disabled").prop("href","");
      var btntext=$("#b9").text();
      if(btntext=="Bulk Enabled")
      {
                $('.bulkcheck').removeAttr("disabled");
                $(".dmn_radio").hide();
                $(".dmn_check").show();
                $(".dmn_check").prop("checked",false);
      }
      else
      {
                $('.bulkcheck').attr("disabled",true);
                if($('.bulkcheck').is(':checked'))
                {
                  $('.bulkcheck').removeAttr("checked");
                }
                $(".dmn_check").hide();
                $(".dmn_radio").show();
      }
      if($('.bulkcheck').is(':disabled')==true)
      {
        var del_id=$("#b7").attr("del_id");
        var tmp='';
        $("tr").each(function(){
          if($(this).find('.dmn_radio').is(':checked')==true){
            if($(this).find('.dmn_radio').attr("value")!=del_id)
            {
              $(this).find('.dmn_radio').removeAttr('checked');
              $("#b7").addClass("disabled").prop("href","");
              $("#b1").addClass("disabled").prop("href","");
              $("#b2").addClass("disabled").prop("href","");
                  $("#b4").addClass("disabled").prop("href","");
                  $("#b5").addClass("disabled").prop("href","");
                  $("#b6").addClass("disabled").prop("href","");
            }
            else
            {
              tmp=del_id;
                  var status = $(".s_"+del_id).text();
                  var lastonline = $(".l_"+del_id).text();
              $("#b7").removeClass("disabled");
              $("#b7").attr("del_id", del_id);
              // $("#b2").removeClass("disabled").prop("href","admin_edit_migrationfile_latest.php?table=users&wfield=id&wvalue="+del_id+"");
              // $("#b1").removeClass("disabled").prop("href","users_migrationfile_details_latest.php?id="+del_id+"");
              $("#b1").removeClass("disabled").attr("userid","b1_"+del_id);
              $("#b2").removeClass("disabled").attr("userid","b2_"+del_id);
              $("#b4").removeClass("disabled").attr("userid","b4_"+del_id);
              $("#b5").removeClass("disabled").attr("userid","b5_"+del_id);
              if((status == 'Unverified') || (lastonline == 'Not confirmed')){
                $("#b6").removeClass("disabled").attr("userid","b6_"+del_id);
              }else{
                $("#b6").addClass("disabled").attr("userid","");
              } 
            }
          }
          else
          {
            if(tmp=="")
            {
              $(this).find('.dmn_radio').removeAttr('checked');
              $("#b7").addClass("disabled").prop("href","");
              $("#b1").addClass("disabled").prop("href","");
              $("#b2").addClass("disabled").prop("href","");
                  $("#b4").addClass("disabled").prop("href","");
                  $("#b5").addClass("disabled").prop("href","");
                  $("#b6").addClass("disabled").prop("href","");
            }
          }
        });
      }
      else{
            
              $(".dmn_check").removeAttr("checked");
              $(".dmn_check").prop("checked",false);
            
              $('.bulkcheck').removeAttr("checked");
              $('.bulkcheck').prop("checked",false);
            
            var arrcheckids = [];
            var unchecked=[];
            // var idsnew=$("#b7").attr("del_id");
            // idsnew=idsnew.replace(/,,/g, ",");
            // idsnew=="," ? idsnew.replace(/,/g, ""):'';
            // arrcheckids=idsnew.split(",");

            $("tr").each(function(){
                if($(this).find('.dmn_check').attr("checked")=="checked"){
                  $('.bulkcheck').attr("checked",true); 
                  $('.bulkcheck').prop("checked",true); 
                  $(this).find('.dmn_check').prop('checked',true);
                  
                    arrcheckids.splice(0,0,$(this).find('.dmn_check').attr("value"));
                  
                }  
                else
                {
                  if($(this).find('.dmn_check').attr("value")!=undefined)
                  {                   
                    unchecked.splice(0,0,$(this).find('.dmn_check').attr("value"));
                  }
                }          
            });
            if(unchecked.length==30)
            {
              $('.bulkcheck').removeAttr("checked"); 
              $('.bulkcheck').prop("checked",false); 
              $("#b7").addClass("disabled").prop("href","");
              $("#b1").addClass("disabled").prop("href","");
              $("#b2").addClass("disabled").prop("href","");
                  $("#b4").addClass("disabled").prop("href","");
                  $("#b5").addClass("disabled").prop("href","");
                  $("#b6").addClass("disabled").prop("href","");
            }
            else
            {
            if (arrcheckids != ""){
                if (arrcheckids != undefined){
                    $("#b7").removeClass("disabled");
                    $("#b7").attr("del_id",arrcheckids);
                }
              }else{
                  $("#b7").addClass("disabled").prop("href","");
              }
              var arrlength=0;
              if (arrcheckids != ""){
                if (arrcheckids != undefined){
                  arrlength=arrcheckids.length;
                }
              }
              if(arrlength==1)
              {
                  var status = $(".s_"+arrcheckids[0]).text();
                  var lastonline = $(".l_"+arrcheckids[0]).text();
                  // $("#b2").removeClass("disabled").prop("href","admin_edit_migrationfile_latest.php?table=users&wfield=id&wvalue="+arrcheckids[0]+"");
                  // $("#b1").removeClass("disabled").prop("href","users_migrationfile_details_latest.php?id="+arrcheckids[0]+"");
                  $("#b1").removeClass("disabled").attr("userid","b1_"+arrcheckids[0]);
                  $("#b2").removeClass("disabled").attr("userid","b2_"+arrcheckids[0]);
                  $("#b4").removeClass("disabled").attr("userid","b4_"+arrcheckids[0]);
                  $("#b5").removeClass("disabled").attr("userid","b5_"+arrcheckids[0]);
                  if((status == 'Unverified') || (lastonline == 'Not confirmed')){
                    $("#b6").removeClass("disabled").attr("userid","b6_"+arrcheckids[0]);
                  }else{
                    $("#b6").addClass("disabled").attr("userid","");
                  }  
              }
              else{
                  $("#b1").addClass("disabled").prop("href","");
                  $("#b2").addClass("disabled").prop("href","");
                  $("#b4").addClass("disabled").prop("href","");
                  $("#b5").addClass("disabled").prop("href","");
                  $("#b6").addClass("disabled").prop("href","");
              } 
            }
        
      } 
    });


    $(document).on("click",".dmn_radio",function(){
        
        var curr_val=$(this).attr("value");     
        var status = $(this).parent('td').parent('tr').find('td').eq(9).text();
        var lastonline = $(this).parent('td').parent('tr').find('td').eq(8).text();
        // $("#b1").removeClass("disabled").prop("href","users_migrationfile_details_latest.php?id="+curr_val+"");
        // $("#b2").removeClass("disabled").prop("href","admin_edit_migrationfile_latest.php?table=users&wfield=id&wvalue="+curr_val+"");
        // // $("#b3").removeClass("disabled").prop("href","modify_balance.php?id="+curr_val+"");
        // $("#b4").removeClass("disabled").prop("href","users_deny.php?id="+curr_val+"");
        // $("#b5").removeClass("disabled").prop("href","users_approve.php?id="+curr_val+"");
        // if((status == 'Unverified') || (lastonline == 'Not confirmed')){
        //   $("#b6").removeClass("disabled").prop("href","users_resend_email.php?id="+curr_val+"");
        // }else{
        //   $("#b6").addClass("disabled").prop("href","");
        // } 
        // $("#b3").removeClass("disabled").attr("id","b3"+curr_val);
        $("#b1").removeClass("disabled").attr("userid","b1_"+curr_val);
        $("#b2").removeClass("disabled").attr("userid","b2_"+curr_val);
        $("#b4").removeClass("disabled").attr("userid","b4_"+curr_val);
        $("#b5").removeClass("disabled").attr("userid","b5_"+curr_val);
        if((status == 'Unverified') || (lastonline == 'Not confirmed')){
          $("#b6").removeClass("disabled").attr("userid","b6_"+curr_val);
        }else{
          $("#b6").addClass("disabled").attr("userid","");
        } 
        $("#b7").removeClass("disabled");
        $("#b7").attr("del_id",curr_val);   
       
    });

    $(document).on('click', '#b2,#b1,#b4,#b5,#b6', function(event){
      event.preventDefault();
      var selected_id = $(this).attr("userid");
      if (selected_id.includes("b1_")==true)
      {
        selected_id=selected_id.replace("b1_","");
        $.ajax({  
            cache:false,        
            type:"GET",
            url: "users_migrationfile_details_latest.php?id="+selected_id,  
            success: function(result){
              $(".bs-modal").modal('show');
              $("#detailcontent").html(result);
            }
        });
      }
      if (selected_id.includes("b2_")==true)
      {
        selected_id=selected_id.replace("b2_","");
        $.ajax({  
            cache:false,        
            type:"GET",
            url: "admin_edit_migrationfile_latest.php?table=users&wfield=id&wvalue="+selected_id,  
            success: function(result){
              console.log(result);
              // $(".bs-modal3").modal('show');
              // $("#editcontent").html(result);
            }
        });
      }
      if (selected_id.includes("b4_")==true)
      {
        selected_id=selected_id.replace("b4_","");
        $.ajax({  
            cache:false,        
            type:"GET",
            url: "users_deny.php?id="+selected_id,  
            success: function(result){
              Fnon.Hint.Success("<b>"+result+"</b>",{
                                position: 'center-top',
                                animation: 'slide-left',
                                spacing: '30px',
                            });
            }
        });
      }
      if (selected_id.includes("b5_")==true)
      {
        selected_id=selected_id.replace("b5_","");
        $.ajax({  
            cache:false,        
            type:"GET",
            url: "users_approve.php?id="+selected_id,  
            success: function(result){
              Fnon.Hint.Success("<b>"+result+"</b>",{
                                position: 'center-top',
                                animation: 'slide-left',
                                spacing: '30px',
                            });
            }
        });
      }
      if (selected_id.includes("b6_")==true)
      {
        selected_id=selected_id.replace("b4_","");
        $.ajax({  
            cache:false,        
            type:"GET",
            url: "users_resend_email.php?id="+selected_id,  
            success: function(result){
              Fnon.Hint.Success("<b>"+result+"</b>",{
                                position: 'center-top',
                                animation: 'slide-left',
                                spacing: '30px',
                            });
            }
        });
      }
      
    });
   

    // $(document).on("click",".paginate_button", function(){
    //   $("#b1").addClass("disabled").prop("href",""); 
    //   $("#b2").addClass("disabled").prop("href","");
    //   $("#b3").addClass("disabled").prop("href","");
    //   $("#b4").addClass("disabled").prop("href","");
    //   $("#b5").addClass("disabled").prop("href","");
    //   $("#b6").addClass("disabled").prop("href","");
    //   //$("#b7").addClass("disabled").prop("href","");

    //   if($(".switch_btn").is(':checked')){
    //     $(".switch_btn").trigger('click');

    //   }
    // });
    </script>


    <script type="text/javascript">
        
        $(document).ready(function(){    
          
        $(".customloader").show();
        $("#websites_wrapper").hide();
        $("#websites_wrapper").attr("style","display:none;");
           var clickStauts = $('#clickvalue').val();

    
           if(clickStauts){
              $('#submitautoclieckreportdata').trigger('submit');

           }
           


         });
         

    </script>


    <script type="text/javascript">
        
        $(document).ready(function(){
          
          if($('.bulkcheck').attr("disabled")==true)
          {
              var radio_ids=$("#b7").attr("del_id");
              var arrlength=radio_ids.length;
              if(arrlength=0)
              { 
                  $("#b2").addClass("disabled").prop("href","");
              }
              else{
                  // $("#b2").removeClass("disabled").prop("href","admin_edit.php?table=users&wfield=id&wvalue="+radio_ids[0]+"");
                  $("#b2").removeClass("disabled").prop("href","admin_edit_migrationfile_latest.php?table=users&wfield=id&wvalue="+radio_ids[0]+"");
              }
          }

           var clickStauts = $('#clickvalueusername').val();

    
           if(clickStauts){
              $('#submitautoclieckreportdata').trigger('submit');

           }
           


         });
         

    </script>

     <script type="text/javascript">
        
       

        $( document ).ajaxComplete(function() {
            $("#b9").removeClass("disabled");
            $(".customloader").hide();
            $("#websites_wrapper").attr("style","");
            $(table).show();
       
          // var clickStauts = $('#clickvalue').val();

          

          // var clickvalueusername = $('#clickvalueusername').val();

          // console.log(clickStauts);
          // console.log(clickvalueusername);
            
          // if(clickStauts){

          //   $("#b2").removeClass("disabled").prop("href","admin_edit.php?table=users&wfield=id&wvalue="+clickStauts+"");

            

            
          // }
          // if(addfs){

          //   $("#b2").removeClass("disabled").prop("href","admin_edit.php?table=users&wfield=username&wvalue="+clickvalueusername+"");

                    
          // }

        


        });


      

    </script>

<script type="text/javascript">
  $(".close").on("click",function(){

    $(".toast").css("display","none")

});
</script>



    
<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" id="detailcontent"></div>
  </div>
</div>
<div class="modal fade bs-modal3" tabindex="-1" role="dialog" id="mmodal3" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" id="editcontent"></div>
  </div>
</div>


  </body>
</html>
