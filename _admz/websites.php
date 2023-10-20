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
if($p['id']=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q['ip'] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($q['status']=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");
?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Publishers - myDSP</title>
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
  <link href="css/newstyle.css" rel="stylesheet">
    <!--[if lt IE 9]>
        <script src="librarii/html5shiv.min.js"></script>
        <script src="librarii/respond.min.js"></script>
    <![endif]-->
    <style>
    .is-fixed { position:fixed; margin-top:-190px; z-index:1000;background:#fff; width: 100% !important; max-width: 1050px; }
    .labelcls { font-weight:400; padding:7px; margin:-7px; display:block; }
    .selected { background:#E2ECF3; }

    .odd td:nth-child(2) {
    display: flex;
    }
    .even td:nth-child(2) {
        display: flex;
    }
    /* table#websites tr th:nth-child(5),
    table#websites tr td:nth-child(5) {
      display: none;
    } */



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
              Publishers
              <small></small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <?
          $stat = $_REQUEST['stat'];
          if($stat!='Active' && $stat!='Pending' && $stat!='Denied'){ $stat='Active'; }
                  if($stat=='Denied'){ $extrashow = '&pdenied=1'; }
            if($stat=='Pending'){ $denyurl = 'websites_deny_pending.php'; } else { $denyurl = 'websites_deny.php'; }
          ?>

          
              <!-- Custom Tabs (Pulled to the right) -->
              <div class="nav-tabs-custom pblshrtabs">
                <ul class="nav nav-tabs pull-right">
                  <li class="pull-left header"><i class="fa fa-th"></i> <? if($stat=='Active'){ echo 'Active publishers'; } if($stat=='Pending'){ echo 'Pending publishers'; } if($stat=='Denied'){ echo 'Paused publishers'; } ?></li>
                  <!-- <li <? if($stat=='Pending'){ ?> class="active" <? } ?>><a href="websites.php?stat=Pending">Pending publishers</a></li> -->
                  <li <? if($stat=='Denied'){ ?> class="active" <? } ?>><a href="websites.php?stat=Denied">Paused publishers</a></li>
                  <li <? if($stat=='Active'){ ?> class="active" <? } ?>><a href="websites.php?stat=Active">Active publishers</a></li>
                  
                </ul>
                <div class="tab-content">
          
          
          
          <div class="col-md-12 table-responsive">
            
          <table id="websites" class="table table-bordered table-hover">
            <?php 
                session_start();
                if(isset($_SESSION['message'])){?>
                    <div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                      <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                      <p><?php  echo $_SESSION['message']; ?></p>
                    </div>
               <?php
                unset($_SESSION['message']);
                }
            ?>
  

          <thead>
            <tr>
            <th><div class="deascuns"></div></th>
            <th width="110px">Action</th>
            <th width="75px">Pub Feed ID</th>
            <th>Pub Name</th>
            <th width="200px">Pub Feed Key</th>
            <th width="130px">Pub Feed Name</th>
            <th>Compliance level</th>
            <th>Traffic</th>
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
        <? if(@$_REQUEST['search']!='') { ?>
          "search": {
        "search": "<?=$_REQUEST['search'];?>"
      },
        <? } ?>
          "bPaginate": true,
          "sPaginationType":"full_numbers",
          "iDisplayLength": 30,
          "displayStart": 30,
          "bLengthChange": false,
          "bFilter": true,
          "stateSave": true,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aaSorting": [[2,'desc']],
          "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0,1,7 ] } ],
          "deferRender": true,
          "processing": true,
          "serverSide": true,
          "ajax": "websites_ssp-test12.php?stat=<?=$stat;?>",
        });
        
        $("select").select2();
      $('body').on('hidden.bs.modal', '.modal', function () {
      $(this).removeData('bs.modal');
    });
    table.fnPageChange(1,true);
  </script>
  
  <script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }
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
 
    
      $(document).ajaxStop(function () {
    $(".deascuns").parent().hide();
      }); 
    </script>



    
<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>

  </body>
</html>
