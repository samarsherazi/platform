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
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($q[status]=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");
$advertiser_filter = htmlspecialchars($_REQUEST['advertiser_filter'],ENT_QUOTES);
$gateway = htmlspecialchars($_REQUEST['payment'],ENT_QUOTES);

$advertiser_filter = $advertiser_filter ? $advertiser_filter : htmlspecialchars($_REQUEST['advertiser'],ENT_QUOTES);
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
  <link href="plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
  <link href="css/newstyle.css" rel="stylesheet" type="text/css" />
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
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
            align-items: flex-end;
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
        .cmndivcol:nth-child(6n) {
            margin: 0 !important;
        }
        input#search::placeholder {
            font-size: 12px;
        }
    </style>
  </head>
  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="skin-red-light layout-top-nav fixed">
  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">
 
<? require_once 'account_menu.php'; ?>      
      
      <div class="content-wrapper">
        <div class="container">
           <section class="content mt60">            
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

              <form id="mycrttrns" method="GET" action="/_admz/create_transactions_alfa.php">
                <input type="hidden" name="advertiser_create" id="advertise_create" value="">
                <input type="hidden" name="filter_search" id="filter_search" value="<?php echo $_REQUEST['search']; ?>">
                <input type="hidden" name="filter_daterange" id="filter_daterange" value="<?php echo $_REQUEST['daterange']; ?>">
                <input type="hidden" name="filter_advertiser" id="filter_advertiser" value="<?php echo $_REQUEST['advertiser']; ?>">
                <input type="hidden" name="filter_type" id="filter_type" value="<?php echo $_REQUEST['type']; ?>">
                <input type="hidden" name="filter_status" id="filter_status" value="<?php echo $_REQUEST['status']; ?>">
                <input type="hidden" name="filter_payment" id="filter_payment" value="<?php echo $_REQUEST['payment']; ?>">
                <button type="submit" name="dosub" class="btn btn-primary pull-right" style="background-color:#4AC4D3 !important;border-color:#4bb9e6 !important">Create Transaction</button>
              </form>
                
                <div class="srchfltr">
                    <form id="myform">
                        <div class="mntopsrch">
                            <div class="cmndivcol srchcol">
                                <label>Search:</label>
                                <div class="input-group">
                                     <input name="search" id="search" type="text" value="<?php echo $_REQUEST['search']; ?>" class="form-control" placeholder="DESCRIPTION, COMMENT AND ADVERTISER"/>
                                </div> 
                            </div>
                            <div class="cmndivcol">
                                <label>Advertiser :</label>
                                <select name="advertiser" id="advertiser" tabindex="-1" class="select2-hidden-accessible form-control" aria-hidden="true">
                                    <option value="0" <? if($aid=='0'){ echo 'selected'; } ?>>All Advertiser</option>
                                    <?
                                        $advertisers = mysql_query("SELECT * FROM `users` WHERE `usertype`='advertiser' ORDER BY `username` ASC");
                                        while($ar=mysql_fetch_array($advertisers)){
                                          if($aid==$ar["id"] || $advertiser_filter == $ar["id"]){
                                            echo '<option value="'.$ar["id"].'" selected>'.$ar["username"].'( '.$ar["id"].' )</option>';
                                          } else {
                                            echo '<option value="'.$ar["id"].'">'.$ar["username"].'( '.$ar["id"].' )</option>';
                                          }
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="cmndivcol datecol">
                                <label>Date range :</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                                    <input name="daterange" id="daterange" type="text" class="form-control" readonly="" style="background-color:#FFF;" value="<?php echo $_REQUEST['daterange'];?>">
                                </div> 
                            </div>
                            <div class="cmndivcol">
                                <label>Type :</label>
                                <select name="type" id="type" tabindex="-1" class="form-control" aria-hidden="true">
                                    <option value="" <?php if( $_REQUEST['type'] == ''){ echo "selected"; } ?>  >Select Type</option>
                                    <option value="CHARGE"  <?php if( $_REQUEST['type'] == 'CHARGE'){ echo "selected"; } ?>>CHARGE</option>
                                    <option value="CREDIT" <?php if( $_REQUEST['type'] == 'CREDIT'){ echo "selected"; } ?>>CREDIT</option>
                                    <option value="ADJUSTMENT" <?php if( $_REQUEST['type'] == 'ADJUSTMENT'){ echo "selected"; } ?>>ADJUSTMENT</option>
                                </select>
                            </div>
                            <div class="cmndivcol">
                                <label>Status :</label>
                                <select name="status" id="status" tabindex="-1" class="form-control" aria-hidden="true">
                                    
                                    <option value="" <?php if( $_REQUEST['status'] == ''){ echo "selected"; } ?>>Select Status</option>
                                    <option value="NEW"  <?php if( $_REQUEST['status'] == 'NEW'){ echo "selected"; } ?>>NEW</option>
                                    <option value="APPROVED" <?php if( $_REQUEST['status'] == 'APPROVED'){ echo "selected"; } ?>>APPROVED</option>
                                    <option value="DECLINED" <?php if( $_REQUEST['status'] == 'DECLINED'){ echo "selected"; } ?>>DECLINED</option>
                                    <option value="FAILED" <?php if( $_REQUEST['status'] == 'FAILED'){ echo "selected"; } ?>>FAILED</option>
                                    <option value="PENDING" <?php if( $_REQUEST['status'] == 'PENDING'){ echo "selected"; } ?>>PENDING</option>
                                </select>
                            </div>
                            <div class="cmndivcol">
                                <label>Payment System :</label>
                                <select name="payment" id="payment" tabindex="-1" class="form-control" aria-hidden="true">
                                    <option value="0" <? if($gateway==''){ echo 'selected'; } ?>>All gateways</option>
                                    <?
                                        $gateways = mysql_query("SELECT * FROM `transaction_gateways` WHERE `status`='1'");

                                        while($gt=mysql_fetch_array($gateways)){
                                          if($gateway==$gt["name"]){
                                            echo '<option value="'.$gt["name"].'" selected>'.$gt["name"].'</option>';
                                          } else {
                                            echo '<option value="'.$gt["name"].'">'.$gt["name"].'</option>';
                                          }
                                        }
                                    ?>
                                   
                                </select>
                            </div>
                            <div class="subsrchbtn text-left">
                                <label></label>
                                <button type="submit" name="dosub" class="btn btn-danger">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>


              

                <div class="trnsctntable">  
                <div class="col-md-12 table-responsive" id='loader'>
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
                                  <?php $val = $row['amount'];
                                  if($val < 0){ echo "-$".number_format(abs($val),2); }else{ echo "$".number_format(abs($val),2); } ?>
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
            </div>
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
    <script src="librarii/moment.min.js" type="text/javascript"></script>
    <script src="plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script> 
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

       $('#advertiser').change(function() {
        var val = $(this).val(); 
          $("#advertise_create").val(val);
       });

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
        getValue: function()
        {
            alert( $(this).val());
        },
        startDate: moment(),
        endDate: moment(),
        minDate: moment().subtract(89, 'days'),
        maxDate: moment(),
        format: 'YYYY/MM/DD',
        
    });

$(document).ready(function() {
       
      $("#advertise_create").val('<?php echo $advertiser_filter; ?>');

        $( "#loader" ).html( '<div align=center><img style="margin:50px;" src=images/loading2.gif></div>' );
       
        var actionurl = "transactions_load_alfa.php";
         $.ajax({
                url: actionurl,
                type: 'post',
                data: $("#myform").serialize(),
                success: function(data) {
                           $( "#loader" ).html( data );
                           var table = $('#websites').dataTable({
                              "bPaginate": true,
                              "bLengthChange": false,
                              "bFilter": false,
                              "bSort": true,
                              "bInfo": true,
                              "bAutoWidth": false,
                              "aaSorting": []
                            });
                            // var tableTools = new $.fn.dataTable.TableTools(table, { 'sSwfPath': 'librarii/copy_csv_xls.swf', 'aButtons':['copy','csv',{'sExtends':'xls', 'sFileName':'*.xls', 'sButtonText':'XLS'},'print'] });
                            // $(tableTools.fnContainer()).insertBefore('#websites_wrapper');
                            // $('#websites').highchartTable();
                         },
                error: function() {
                           $( "#loader" ).html( '<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching your reports.</div>' );
                         }
            });

});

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

    $("#myform").submit(function(e) {
        
      e.preventDefault();
      if(getCookie("PuTlogged") == ""){
        location = "/logout.php"
      }

        $( "#loader" ).html( '<div align=center><img style="margin:50px;" src=images/loading2.gif></div>' );
       
        var actionurl = "transactions_load_alfa.php";

        $("#filter_daterange").val($("#daterange").val());
        $("#filter_search").val($("#search").val());
        $("#filter_advertiser").val($("#advertiser").val());
        $("#filter_type").val($("#type").val());
        $("#filter_status").val($("#status").val());
        $("#filter_payment").val($("#payment").val());

         $.ajax({
                url: actionurl,
                type: 'post',
                data: $("#myform").serialize(),
                success: function(data) {
                           $( "#loader" ).html( data );
                           var table = $('#websites').dataTable({
                              "bPaginate": true,
                              "bLengthChange": false,
                              "bFilter": false,
                              "bSort": true,
                              "bInfo": true,
                              "bAutoWidth": false,
                              "aaSorting": []
                            });
                            // var tableTools = new $.fn.dataTable.TableTools(table, { 'sSwfPath': 'librarii/copy_csv_xls.swf', 'aButtons':['copy','csv',{'sExtends':'xls', 'sFileName':'*.xls', 'sButtonText':'XLS'},'print'] });
                            // $(tableTools.fnContainer()).insertBefore('#websites_wrapper');
                            // $('#websites').highchartTable();
                         },
                error: function() {
                           $( "#loader" ).html( '<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching your reports.</div>' );
                         }
            });

         });


        $('#websites').dataTable({
          "bPaginate": true,
          "sPaginationType":"full_numbers",
          "iDisplayLength": 30,
          "bLengthChange": false,
          "bFilter": false,
         "stateSave": true,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aaSorting": [],
        });
        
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
