<?

$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';


$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: ../logout.php'); die(); }
//if($q[username]!='tgves' && $q[username]!='t.bogdan') { header('location: ../logout.php'); die(); }
if($q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($q[status]=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");

$aid =  $_REQUEST['advertiser'];
$sear =  $_REQUEST['sear'];

$advWhere = $srcWhere = '';
if($aid){
  $advWhere =  "&&advertiser=$aid";
}

if($sear){
  $srcWhere =  "&&sear=$sear";
}

?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Campaigns - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link href="librarii/select2.min.css" rel="stylesheet" />
    <link href="css/select2.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.12/css/dataTables.bootstrap.min.css"/>
    <link href="css/newstyle.css" rel="stylesheet" />
    <!--[if lt IE 9]>
        <script src="librarii/html5shiv.min.js"></script>
        <script src="librarii/respond.min.js"></script>
    <![endif]-->
    <style>
      .is-fixed { position:fixed; margin-top:-190px; z-index:1000;background:#fff; }
      .labelcls { font-weight:400; padding:7px; margin:-7px; display:block; }
      .selected { background:#E2ECF3; }
      .content-wrapper{padding-top: 100px!important;}
    </style>
        <style>
        .cmpgntablists .nav>li>a {
            padding: 10px 7px;
        }
        .container {
            max-width: 1430px;
            width: 100%;
        }
        .mt60{
            margin-top: 60px;
        }
        .srchfltr {
            margin: 10px 0;
            float: left;
            width: 100%;
        }
        .mntopsrch {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
        }
        .mntopsrch .cmndivcol {
            padding: 0 10px;
            flex: 0 0 14%;
            margin-bottom: 10px;
        }
        .mntopsrch .cmndivcol.srchcol {
            flex: 0 0 25%;
        }
        .mntopsrch .cmndivcol.srchcol .input-group {
            width: 100%;
        }
        .mntopsrch .cmndivcol:nth-child(2) {
            flex: 0 0 22%;
        }
        .mntopsrch .cmndivcol.datecol {
            flex: 0 0 25%;
        }
        .mntopsrch .subsrchbtn{
            padding-top: 25px;
        }
        .cmndivcol:nth-child(6n) {
            margin: 0 !important;
        }
        input#search::placeholder {
            font-size: 12px;
        }

        #websites_wrapper .row > .col-sm-6:nth-child(2) {
            float: left;
        }

        #websites_wrapper .row > .col-sm-6:first-child {
            display: none;
        }

        #websites_filter {
            text-align: left;
        }
        @media(max-width: 1199px){ 
          .cmpgntablists ul.nav.nav-tabs li {
              padding: 10px !important;
          }
          .cmpgntablists ul.nav li:first-child {
              width: auto;
          }
        }
        @media(max-width: 767px){
          body .selectfilter {
            top: 10px;
          }
          .cmpgntablists .nav>li>a {
            text-align: center;
          }
          .cmpgntablists ul.nav.nav-tabs li {
            margin: 0;
          }          
          .maincampgnpge table th,
          .maincampgnpge table td{
            min-width: 80px !important;
            width: auto !important;
          }
          .maincampgnpge table th:first-child,
          .maincampgnpge table td:first-child{
            min-width: auto !important;
          }
        }
        @media(max-width: 640px){
          #websites_wrapper .row:last-child .col-sm-7 {
              padding-left: 0;
          }
          .maincampgnpge ul.pagination li {
              display: none;
          }
          .maincampgnpge ul.pagination li.first, 
          .maincampgnpge ul.pagination li.previous, 
          .maincampgnpge ul.pagination li.last, 
          .maincampgnpge ul.pagination li.next {
              display: inline-block;
          }
        }
        @media(max-width: 480px){

          .mntopsrch .subsrchbtn {
            padding-top: 5px;
            padding-left: 10px;
            padding-bottom: 10px;
          }
           th.thnmbr {
              width: 1%;
          }
          th.thadvr {
              width: 15%;
          }
          th.thbid {
              width: 14%;
          }
          th.thbudg {
              width: 25%;
          }
           th.thaction {
            width: 5%;
        }
        .cmpgntablists ul.nav.nav-tabs li {
            padding: 0px !important;
            width: auto !important;
        }

        }

      /**********11 May***********/
      th {
        font-size: 12px;
        padding: 5px 5px !important;        
      }
      
      .tabs_active th:nth-child(1){
          width: 20px;
      }
      .tabs_active th:nth-child(2){
          width: 48px;
      }
      .tabs_active th:nth-child(3){
          width: 88px;
      }
      .tabs_active th:nth-child(4){
          width: 88px;
      }
      .tabs_active th:nth-child(5){
          width: 55px;
      }
      .tabs_active th:nth-child(6){
          width: 90px;
      }
      .tabs_active th:nth-child(7){
          width: 120px;
      }
      .tabs_active th:nth-child(8){
          width: 88px;
      }
      .tabs_active th:nth-child(9){
          width: 65px;
      }
      .tabs_active th:nth-child(10){
          width: 88px;
      }
      .tabs_active th:nth-child(11){
          width: 50px;
      }
      .tabs_active th:nth-child(12){
          width: 75px;
      }  
      #websites tr td{
      	padding: 8px 6px;
      	font-size: 13px;
      }
      #websites tr td:nth-child(3),
      #websites tr td:nth-child(4){
      	text-align: center;
      	vertical-align: middle;
      }
      #websites tr td:nth-child(8){
      	width: 100px;
      	display: inline-block;    
    	white-space: nowrap;
    	text-overflow: ellipsis;
    	overflow: hidden;    	
      }
      
      .actiontblbtns {
      	    width: 80px;
    		display: flex;
    		/*flex-wrap: wrap;
        overflow-x: scroll;*/
		}
    /* width */
    .actiontblbtns::-webkit-scrollbar {
      width: 8px;
      height: 5px;
    }

    /* Track */
    .actiontblbtns::-webkit-scrollbar-track {
      box-shadow: inset 0 0 5px grey; 
      border-radius: 6px;
    }
     
    /* Handle */
    .actiontblbtns::-webkit-scrollbar-thumb {
      background: #4AC4D3; 
      border-radius: 10px;
    }

    /* Handle on hover */
    .actiontblbtns::-webkit-scrollbar-thumb:hover {
      background: #4AC4D3; 
    }
  .actiontblbtns a.editbtn {
    color: #4384c2 !important;
    border-color: #4384c2;
}
.actiontblbtns > a:not(:last-child) {
    margin: 0px 4px 4px 0;
}
.actiontblbtns a{
    display: inline-block;
    height: 24px;
    width: 24px;
    text-align: center;
    padding: 0;
    line-height: 24px;
}
.actiontblbtns a:nth-child(3),
.actiontblbtns a:nth-child(4){
	margin-bottom: 0;
}
.actiontblbtns a.editbtn {
    color: #4384c2 !important;
    border-color: #4384c2 !important;
}
.actiontblbtns a.copybtn {
    color: #6cb8e1 !important;
    border-color: #6cb8e1;
}
.actiontblbtns a {
    display: inline-block;
    height: 30px;
    width: 30px;
    text-align: center;
    padding: 0;
    line-height: 30px;
}
.actiontblbtns a.deletebtn {
    color: #f14444 !important;
    border-color: #f14444;
}
.actiontblbtns a {
    display: inline-block;
    height: 20px;
    width: 20px;
    padding: 0;
    font-size: 12px;
    text-align: center;
    line-height: 18px;
}

      #websites_wrapper .switch {
    position: relative;
    display: inline-block;
    width: 60px;
    margin-bottom: 0;
}
#websites_wrapper .switch input {
    opacity: 0;
    width: 0;
    height: 0;
}


#websites_wrapper .slider.round {
    border-radius: 34px;
}

#websites_wrapper .slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    -webkit-transition: .4s;
    transition: .4s;
    width: 48px;
    height: 20px;
}

#websites_wrapper .slider.round:before {
    border-radius: 50%;
}
#websites_wrapper .slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 0px;
    bottom: 0px;
    background-color: white;
    -webkit-transition: .4s;
    transition: .4s;
    box-shadow: 1px 1px 2px rgb(0 0 0 / 20%);
} 

#websites_wrapper input:checked + .slider {
    background-color: #6ab7e1;
}

#websites_wrapper input:checked + .slider:before {
    -webkit-transform: translateX(29px);
    -ms-transform: translateX(29px);
    transform: translateX(29px);
}

#websites_wrapper input:checked + .slider {
    background-color: #6ab7e1;
}
/********17 May*******/
.selectfilter {
    width: 130px;
    position: absolute;
    top: 0;
    z-index: 99999999;
    left: 250px;
}
.tabs_inactive th:nth-child(1), .tabs_inactive td:nth-child(1) {
    width: 20px;
}
.tabs_inactive th:nth-child(2), .tabs_inactive td:nth-child(2) {
    width: 80px;
}
.tabs_inactive th:nth-child(3), .tabs_inactive td:nth-child(3) {
    width: 40px;
}
.tabs_inactive th:nth-child(4), .tabs_inactive td:nth-child(4) {
    width: 40px;
}
.tabs_inactive th:nth-child(5), .tabs_inactive td:nth-child(5) {
    width: 40px;
}
.tabs_inactive th:nth-child(6), .tabs_inactive td:nth-child(6) {
   width: 8% !important;
    max-width: 49px !important;
}
.tabs_inactive th:nth-child(7), .tabs_inactive td:nth-child(7) {
    width: 12%;
        max-width: 100px;
}
.tabs_inactive th:nth-child(8), .tabs_inactive td:nth-child(8) {
        width: 40px;
    max-width: 70px;
}
.tabs_inactive th:nth-child(9), .tabs_inactive td:nth-child(9) {
    width: 95px;
}
.tabs_inactive th:nth-child(10), .tabs_inactive td:nth-child(10) {
    width: 125px;
}
.tabs_inactive th:nth-child(11), .tabs_inactive td:nth-child(11) {
    width: 120px;
}
.tabs_inactive th:nth-child(12), .tabs_inactive td:nth-child(12) {
    width: 140px;
}
.tabs_inactive th:nth-child(13), .tabs_inactive td:nth-child(13) {
    width: 40px;
}

.tabs_inactive td{
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
}



    </style>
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
              Campaigns
              <small></small>
              <a href="create_campaigns.php" class="pull-right btn btn-danger"><i class="fa fa-plus fa-fw"></i> Add a new campaign</a>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <?

          $stat = $_REQUEST['stat'];

          if($stat!='Active' && $stat!='Paused' && $stat!='Pending' && $stat!='InActive' && $stat!='Denied' && $stat!='Out of funds' && $stat != 'daily limit reached' && $stat != 'advertiser limit reached')

            { 
                $stat='Active'; 
            }
          ?>

          
              <!-- Custom Tabs (Pulled to the right) -->
              <div class="nav-tabs-custom cmpgntablists">
                <ul class="nav nav-tabs pull-right">
                  <!--
                  <li class="pull-left header"><i class="fa fa-th"></i> <? if($stat=='Paused'){ echo 'Paused campaigns'; } if($stat=='Active'){ echo 'Active campaigns'; } if($stat=='Pending'){ echo 'Pending campaigns'; } if($stat=='Denied'){ echo 'Denied campaigns'; } if($stat=='Out of funds'){ echo 'Out of funds campaigns'; } if($stat=='daily limit reached'){ echo 'Dailt Limit'; } if($stat=='dvertiser limit reached'){ echo 'Advertiser Limit'; } ?></li>

                  <li <? if($stat=='Pending'){ ?> class="active" <? } ?>><a href="campaigns.php?stat=Pending<? echo $advWhere; echo $srcWhere?>">Pending campaigns</a></li>
                  <li <? if($stat=='Denied'){ ?> class="active" <? } ?>><a href="campaigns.php?stat=Denied<? echo $advWhere; echo $srcWhere?>">Denied campaigns</a></li>
                  -->
                  <li <? if($stat!='Active'){ ?> class="active" <? } ?>><a href="campaigns.php?stat=InActive<? echo $advWhere; echo $srcWhere?>">Inactive campaigns</a></li>

                  <li <? if($stat=='Active'){ ?> class="active" <? } ?>><a href="campaigns.php?stat=Active<? echo $advWhere; echo $srcWhere?>">Active campaigns</a></li>

<!--
                  <li <? if($stat=='Out of funds'){ ?> class="active" <? } ?>><a href="campaigns.php?stat=Out of funds<? echo $advWhere; echo $srcWhere?>">Out of Funds</a></li>
                  
                  

                  <li <? if($stat=='daily limit reached'){ ?> class="active" <? } ?>><a href="campaigns.php?stat=daily limit reached<? echo $advWhere; echo $srcWhere?>">Daily Limit</a></li>
                  <li <? if($stat=='advertiser limit reached'){ ?> class="active" <? } ?>><a href="campaigns.php?stat=advertiser limit reached<? echo $advWhere; echo $srcWhere?>">Advertiser Limit</a></li>
                  <li><a href="campaigns_bid.php">Modificare bid-uri</a></li>-->
                  
                </ul>

                      
                <div class="tab-content" id="websites_wrapper">
                      <div class="col-md-12 table-responsive maincampgnpge">
                         <?php
                          session_start();
                          if($_SESSION['message']){?>
                              <div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                              <h4><i class="fa fa-warning"></i> Warning!</h4>
                              <p><? echo $_SESSION['message']; ?></p>
                            </div>
                              
                              
                        <? 
                          unset($_SESSION['message']);
                         }
                      ?>
                    <? if($stat!='Active'){ ?>
                    <div class="selectfilter">
                        <select class="newfilter_for_select">
                            <option value="campaigns.php?stat=InActive<? echo $advWhere; echo $srcWhere?>" <? if($stat=='InActive'){ ?> selected <? } ?> >All Inactive</option>
                            <option value="campaigns.php?stat=Paused<? echo $advWhere; echo $srcWhere?>" <? if($stat=='Paused'){ ?> selected <? } ?> >Paused</option>
                            <option value="campaigns.php?stat=Out of funds<? echo $advWhere; echo $srcWhere?>" <? if($stat=='Out of funds'){ ?> selected <? } ?>>Out of Funds</option>
                            <option value="campaigns.php?stat=Denied<? echo $advWhere; echo $srcWhere?>" <? if($stat=='Denied'){ ?> selected <? } ?>>Denied Campaigns</option>
                            <option value="campaigns.php?stat=Pending<? echo $advWhere; echo $srcWhere?>" <? if($stat=='Pending'){ ?> selected <? } ?>>Pending Campaigns</option>
                        </select>
                    </div>

                <?php } ?>
                    <table id="websites"  class="table table-bordered table-hover  <? if($stat == 'Active'){ ?> tabs_active <?php } else { ?> tabs_inactive <?php } ?> ">
                      <thead>
                        <tr>
                          <td colspan=20 style="padding:0px;">
                        
                          <div style="position:relative;width:100%;height:50px;">
                            <div id=sndmenu style="background:#fff;width:100%;padding:10px;">
                                  <a id="b3" href="" class="btn btn-sm btn-danger disabled"><i class="fa fa-times"></i> Delete</a>
                            </div>
                          </div>

                          </td>
                        </tr>
                        <tr class="camp_head">
                            <th class="thnmbr"><input type="checkbox" name="multiselectcheckbox" class="multideleteall" /></th>
                            <th class="thaction">Action</th>
                            <th class="thactive">Active/Inactive</th>
                            <th class="thaprove">Approve/Deny</th>
                            <th class="thid">#ID</th>
                            <th class="thadvr">Adveriser</th>
                            <th class="thcampn">Campaign Name</th>
                            <th class="thurl">URL</th>
                            <th class="thbid">Max.Bid</th>
                            <th class="thbudg">Budget Left</th>
                            <th class="thimp">Imp.</th>
                            <th class="thdaly">Daily Spent</th>
                            <?php if($stat!='Active') { ?><th class="thstatus">Status</th>  <?php } ?>
                        </tr>
                        
                      </thead>
                      <tbody>
                      </tbody>
                    </table>

                </div>
                <div class="clearfix"></div>
          
          
          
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
    <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.12/datatables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.12/js/dataTables.bootstrap.min.js"></script>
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
        var table = $('#websites').dataTable({
  
          "bPaginate": true,
          "sPaginationType":"full_numbers",
          "iDisplayLength": 30,
          "bLengthChange": false,
        

          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aaSorting": [[4,'desc']],
          "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0,1,2,3,11 ] } ],
          
          "deferRender": true,
          "processing": true,
          "serverSide": true,
          "ajax": "campaigns_ssp.php?stat=<?=$stat;?>&&advertiser=<?=$aid;?>&&sear=<?=$sear;?>",
        });
     
        $("select").select2();
      $('body').on('hidden.bs.modal', '.modal', function () {
      $(this).removeData('bs.modal');
    });
  </script>


    <script>
      var vle;
    $(window).on('scroll', function(){
  
  if($(window).scrollTop() > 190 ) {
    $("#sndmenu").addClass('is-fixed'); 
    $("#sndmenu").width($("#sndmenu").parent().width());
  } else {
    $("#sndmenu").removeClass('is-fixed');
  }
  });
  

  /*
    $('#websites tbody').on( 'click', 'tr', function () {
        if ( $(this).hasClass('selected') ) {
            
            $(this).removeClass('selected');
            $(this).find("input[type=radio]").prop("checked", false);
          
            $("#b1").addClass("disabled").prop("href",""); 
            $("#b2").addClass("disabled").prop("href","");
            $("#b3").addClass("disabled").prop("href","");
            $("#b10").addClass("disabled").prop("href","");
            $("#b11").addClass("disabled").prop("href","");
            $("#b4").addClass("disabled").prop("href","");
            $("#b5").addClass("disabled").prop("href","");
            $("#b7").addClass("disabled").prop("href","");
            $("#b8").addClass("disabled").prop("href","");
        }
        else {
           var status = $(this).find(".status").text();
            table.$('tr.selected').removeClass('selected');                
            $(this).addClass('selected');
            $(this).find("input[type=radio]").prop("checked", true);
            vle = $(this).find("input[type=radio]").val();
            $("#b1").removeClass("disabled").prop("href","campaigns_info.php?id="+vle+"");
            //$("#b2").removeClass("disabled").prop("href","admin_edit.php?table=campaigns&wfield=id&wvalue="+vle+"");            
            $("#b2").removeClass("disabled").prop("href","../account_advertiser_edit_campaign.php?id="+vle+"", "target", "_blank");
            $("#b3").removeClass("disabled").prop("href","admin_actions.php?action=DELETE&table=campaigns&wfield=id&wvalue="+vle+"");
            $("#b11").removeClass("disabled").prop("href","campaigns_logs.php?cid="+vle+"");
            $("#b10").removeClass("disabled");
            $("#b11").removeClass("disabled");
            $("#b4").removeClass("disabled").prop("href","campaigns_deny.php?id="+vle+"");
            $("#b5").removeClass("disabled").prop("href","campaigns_approve.php?id="+vle+"");
            $("#b7").prop("href","campaigns_pause.php?id="+vle+"");
            $("#b8").prop("href","campaigns_active.php?id="+vle+"");
            if(status == 'Paused'){
             
              $("#b7").addClass("disabled");
              $("#b8").removeClass("disabled");
            }
            if(status == 'Active'){
               
              $("#b7").removeClass("disabled");
              $("#b8").addClass("disabled");
            }



        }
    } );


    */
    
    
    

    $(document).ajaxStop(function () {
      $(".deascuns").parent().hide();



        $(".b10").click(function(e) {

       

         vle = $(this).find("input[type=hidden]").val();

   

    $( "#loader" ).html( '<div align=center><img style="margin:50px;" src=images/loading2.gif></div>' );
        e.preventDefault();
        var actionurl = "clone_campaign.php";
         $.ajax({
                url: actionurl,
                type: 'post',
                data: {id:vle},
                success: function(data) {
             
                     $( "#loader" ).html( data );
                     window.location.replace(data);
                   
                },
                error: function() {
                           $( "#loader" ).html( '<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching your reports.</div>' );
                         }
            });

    });


    }); 




    $(document).ready(function() {
        

               // $('.active_pause').change(function() {
                $('body').on('change', '.active_pause', function() {
             
                        
                    var id = $(this).parent().find(".active_pause_campaign_id").val();

                   

                     var checked = $(this).is(':checked');

                    if( checked == true){
                            //location.href = 'action_pause_campaign.php?id="+arr[0]+"';
                             console.log('I am active');
                            location.href = '/_admz/campaigns_active.php?id='+id;

                          
                           
                         } 
                         else{
                            //location.href = 'action_activate_campaign.php?id="+arr[0]+"';
                             console.log('I am pause');
                            location.href = '/_admz/campaigns_pause.php?id='+id;
                         }

                    });



        });


      $(document).ready(function() {
        

               // $('.active_pause').change(function() {
                $('body').on('change', '.approve_deny', function() {
             
                        
                    var id = $(this).parent().find(".campainname_id").val();

                   

                     var checked = $(this).is(':checked');

                    if( checked == true){
                            //location.href = 'action_pause_campaign.php?id="+arr[0]+"';
                             console.log('I am Approve');
                            location.href = '/_admz/campaigns_approve.php?id='+id;

                          
                           
                         } 
                         else{
                            //location.href = 'action_activate_campaign.php?id="+arr[0]+"';
                            console.log('I am deny');
                            location.href = '/_admz/campaigns_deny.php?id='+id;
                         }

                    });

                // $('.multidelete').change(function() {

    

                 $('body').on('change', '.multidelete', function() {

                   $( ".multideleteall" ).attr( 'checked', false )

                    var campain_id = [];
                    var i = 0;

                            $("#websites tbody").find(".multidelete").each(function(){

                                if ($(this).prop('checked')==true){ 
                                    
                                    var id = $(this).val();

                                    var arr = id.split('|||');
                                    
                                    campain_id[i++] = arr[0];


                                }
                            });


                    $('#b3').removeClass("disabled").prop("href","action_campaign_array_delete.php?id="+campain_id+"");
                       

                });



                 $(".multideleteall").click(function () {


                      var campain_id = [];

                      i = 0;

                      if(this.checked){



                              $('.multidelete').each(function(){
                                  this.checked = true;
                                  $( this ).attr( 'checked', true );

                                  var id = $(this).val();

                                  var arr = id.split('|||');
                                  
                                  campain_id[i++] = arr[0];

                                  
                             

                              });

                                 
                             

                              
                              

                              $('#b3').removeClass("disabled").prop("href","action_campaign_array_delete.php?id="+campain_id+"");

                              

                          }

                          else
                          {   

                              

                               $('.multidelete').each(function(){
                                  this.checked = false;
                                  $( this ).attr( 'checked', false )

                              });

                              $('#b3').addClass("disabled").prop("href","");



                          }

                     

                   });




        });


    </script>

<script type="text/javascript">
    
    $('.newfilter_for_select').on('change', function(){
       window.location = $(this).val();
    });


</script>
    
<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>

  </body>
</html>
