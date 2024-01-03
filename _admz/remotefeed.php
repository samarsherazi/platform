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
    <title>Remotefeeds - myDSP</title>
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

        @media(max-width: 480px){

          .mntopsrch .subsrchbtn {
            padding-top: 5px;
            padding-left: 10px;
            padding-bottom: 10px;
          }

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
              RemoteFeeds
              <small></small>
             
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <?
          $stat = $_REQUEST['stat'];
          if($stat!='Active' && $stat!='Pending' && $stat!='Denied' && $stat!='Out of funds' && $stat!='Daily Budget Cap Reached' && $stat!='Daily Impression Cap Reached' && $stat!='Advertiser Budget Reached' && $stat!='Campaign Budget Reached' && $stat != 'daily limit reached' && $stat != 'advertiser limit reached'){ $stat='Active'; }
          ?>

          
              <!-- Custom Tabs (Pulled to the right) -->
              <div class="nav-tabs-custom cmpgntablists">
                

                      <div class="srchfltr">
                    
                </div>
                     
                <div class="tab-content">
                            <div class="col-md-12 table-responsive">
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
                            <table id="websites" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                <th>#ID</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>user</th>
                                <th>Status</th>
                                <th>Underpay</th>
                                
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
  
          "bPaginate": true,
          "sPaginationType":"full_numbers",
          "iDisplayLength": 30,
          "bLengthChange": false,
        

          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aaSorting": [[1,'asc']],
          "aoColumnDefs": [ { 'bSortable': true, 'aTargets': [ 0,5 ] } ],
          
          "deferRender": true,
          "processing": true,
          "serverSide": true,
          "ajax": "remotefeed_ssp.php?stat=<?=$stat;?>&&advertiser=<?=$aid;?>&&sear=<?=$sear;?>",
        });
        $("select").select2();
      $('body').on('hidden.bs.modal', '.modal', function () {
        $(this).removeData('bs.modal');
        });
    </script>


    <script>
      var vle;
    /*$(window).on('scroll', function(){
    
    if($(window).scrollTop() > 190 ) {
        $("#sndmenu").addClass('is-fixed'); 
        $("#sndmenu").width($("#sndmenu").parent().width());
    } else {
        $("#sndmenu").removeClass('is-fixed');
    }
    });*/
    
    /*$('#websites tbody').on( 'click', 'tr', function () {
        if ( $(this).hasClass('selected') ) {
            
            $(this).removeClass('selected');
                $(this).find("input[type=radio]").prop("checked", false);
          
                $("#b1").addClass("disabled").prop("href",""); 
                $("#b2").addClass("disabled").prop("href","");
                $("#b3").addClass("disabled").prop("href","");
            $("#b10").addClass("disabled").prop("href","");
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
            $("#b10").removeClass("disabled");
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
    } );*/
    
    
    /*$("#b10").click(function(e) {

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

    }); */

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
