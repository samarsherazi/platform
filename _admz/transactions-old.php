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
if(($q[usertype]!='admin') && ($q[usertype]!='account_manager')) { header('location: ../logout.php'); die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip]) { header('location: ../logout.php'); die(); }
if($q[status]=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");
?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Transactions - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<link rel="icon" type="image/png" href="images/favicon.png">
	<link href="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.min.css" rel="stylesheet" />
	<link href="css/select2.css" rel="stylesheet" />
	<link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="skin-red-light layout-top-nav fixed">
  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">

<? require_once 'account_menu.php'; ?>      
      
      <div class="content-wrapper">
        <div class="container">
          <section class="content-header">
            <h1>
              Transactions
              <small></small>
            </h1>
          </section>
          <section class="content">
            <?php 
                session_start();
                if(isset($_SESSION['show']) && $_SESSION['show'] == "show") 
                {
            ?>
                <div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-check-square-o"></i> Success!</h4><p>You have successfully registered the transaction.</p></div>
            <?
                }
                $_SESSION['show'] = "";
            ?>

            <?php 
                session_start();
                if(isset($_SESSION['show-edit']) && $_SESSION['show-edit'] == "show") 
                {
            ?>
                <div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-check-square-o"></i> Success!</h4><p>You have successfully updated the transaction.</p></div>
            <?
                }
                $_SESSION['show-edit'] = "";
            ?>


            <div class="nav-tabs-custom">
            <div class="tab-content">
                  <a href="/_admz/create_transactions.php" class="btn btn-primary" style="background-color:#4AC4D3 !important;border-color:#4bb9e6 !important">Create Transaction</a>
                  <div class="col-md-12 table-responsive">
                  <table id="websites" class="table table-bordered table-hover">
                  <thead>
                      <tr>
                          <th>Actions</th>
                          <th>#ID</th>
                          <th>Advertiser</th>
                          <th>Date</th>
                          <th>Type</th>
                          <th>Status</th>
                          <th>Payment System</th>
                          <th>Amount</th>
                          <th>Description</th>
                          <th>Comment</th>
                      </tr>
                      <!-- <tr>
                          <td colspan=20 style="padding:0px;">
                              <div style="position:relative;width:100%;height:50px;">
                                  <div id=sndmenu style="background:#fff;width:100%;padding:10px 0px;">
                                     <a id="b2" href="" class="btn btn-sm btn-default disabled" target="_blank" style="margin-left:9px"><i class="fa fa-cogs"></i> Edit</a>
                                  </div>
                              </div>
                          </td>
                      </tr> -->
                  </thead>
                  <tbody>
                      <?
                          $a = mysql_query("SELECT * FROM transactions order by id DESC");
                          while ($row = mysql_fetch_assoc($a)) {
                      ?>
                          <tr>
                            <?php 
                              $editAction = "/_admz/edit_transactions.php?id=".$row['id'];
                            ?>
                              <!-- <td><input type="radio" name="same" onclick="myfun(<?php echo $row['id']; ?>)"></td> -->
                              <td><a class="btn btn-sm btn-default" href=<?php echo $editAction; ?> ><i class="fa fa-cogs"></i> Edit</a></td>
                              <td><?php echo htmlspecialchars($row['id'],ENT_QUOTES); ?></td>
                              <td><?php echo htmlspecialchars($row['username'],ENT_QUOTES)." (".htmlspecialchars($row['user_id'],ENT_QUOTES).")"; ?></td>
                              <td><?php echo empty(htmlspecialchars($row['date'],ENT_QUOTES)) ? '' : date("Y-m-d", strtotime(htmlspecialchars($row['date'],ENT_QUOTES))); ?></td>
                              <td><?php echo strtoupper(htmlspecialchars($row['type'],ENT_QUOTES)); ?></td>
                              <td><?php echo strtoupper(htmlspecialchars($row['status'],ENT_QUOTES)); ?></td>
                              <td><?php echo strtoupper(htmlspecialchars($row['gateway'],ENT_QUOTES)); ?></td>
                              <td>
                                  <?php $val = htmlspecialchars($row['amount'],ENT_QUOTES);
                                  if($val < 0){ echo "-$".abs($val); }else{ echo "$".abs($val); } ?>
                              </td>
                              <td title="<?php echo htmlspecialchars($row['description'],ENT_QUOTES);?>"><?php echo substr(htmlspecialchars($row['description'],ENT_QUOTES),0,100); ?></td>
                              <td title="<?php echo htmlspecialchars($row['comments'],ENT_QUOTES);?>"><?php echo substr(htmlspecialchars($row['comments'],ENT_QUOTES),0,100); ?></td>
                          </tr>
                      <?
                          }
                      ?>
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
	<script src="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js"></script>
    <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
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
        $('#websites').dataTable({
          "bPaginate": true,
          "sPaginationType":"full_numbers",
          "iDisplayLength": 30,
          "bLengthChange": false,
          "bFilter": true,
	 	     "stateSave": true,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aaSorting": [],
        });
        $("select").select2();
      $('body').on('hidden.bs.modal', '.modal', function () {
	    $(this).removeData('bs.modal');
		});
	</script>
	
	<script>
    function lscript(url){
        document.getElementById("imgscript").src=url;
    }
    function myfun(id){
        $("#b2").removeClass("disabled").prop("href","/_admz/edit_transactions.php?id="+id, "target", "_blank");
    }
    </script>
    
<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>

  </body>
</html>
