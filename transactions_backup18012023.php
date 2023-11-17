<?
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q["id"]=='') { header('location: logout.php'); die(); }
if($p["id"]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
if($q["status"]=='Banned' || $q["status"]=='Deleted') { header('location: logout.php'); die(); }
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
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <link href="css/front-style.css" rel="stylesheet" />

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
.col-md-1,.col-md-2,.col-md-3{
    padding-left:5px !important;
    padding-right:5px !important;
}
.center_span{
    border:1px solid #d2d6de;
    border-left:none;
    border-right:none;
    float: left;
    width: 10%;
    text-align: center;
    padding: 6px 0px;
    font-size: 14px;
    line-height: 1.42857143;
    color: #555;
    background-color: #fff;
}
.container {
    max-width: 1430px;
    width: 100%;
}
.table#websites.trnsclisttable th.sorting:nth-child(6),
.table#websites.trnsclisttable th.sorting:nth-child(3) {
    min-width: 110px;
}
div#websites_wrapper .row > div {
    padding: 0;
}
div#websites_wrapper .row {
    margin: 0;
}
.tablebord{
  margin: 0 -5px;
}
.tablebord .table-responsive{
  border: 1px solid #f4f4f4;
}
table#websites{
  margin-top: 0 !important;
  border-top: none;
}



@media(max-width: 991px){  

  .fixed .content-wrapper{
    padding-top: 100px;
  }
  .tab-content .row.tabitems{
    padding: 0 20px !important; 
  }
  .tab-content .row.tabitems .col-md-2{
    padding-bottom: 15px;
  }
  .sbmtbtn br{
    display: none;
  }

}
@media(max-width: 768px){
  .fixed .content-wrapper {
      padding-top: 70px !important;
  }
  }
@media(max-width: 767px){
  .navbar-collapse.pull-left+.navbar-custom-menu {
      position: absolute;
      top:0;
      right: 0;
  }
  a.navbar-brand {
      display: flex;
      align-items: center;
  }
  a.navbar-brand img {
      max-height: 30px;
  }
  .main-header .container .navbar-custom-menu ul.nav.navbar-nav li:first-child {
      display: none;
  }
  .navbar-header button.navbar-toggle {
      float: left;
  }
}

@media(max-width: 640px){

  .content-header{
    padding-left: 0;
    padding-right: 0;
  }
  .content{
    padding-left: 0;
    padding-right: 0; 
  }
  #websites_wrapper .row:last-child .col-sm-7 {
      padding-left: 0;
  }
  .trnsclistwrap ul.pagination li {
      display: none;
  }
  .trnsclistwrap ul.pagination li.first, 
  .trnsclistwrap ul.pagination li.previous, 
  .trnsclistwrap ul.pagination li.last, 
  .trnsclistwrap ul.pagination li.next {
      display: inline-block;
  }

  
}

@media(max-width: 575px){
  .trnsclistwrap .tablebord .table-responsive {
      padding: 0;
  }
  .content-wrapper {
      padding-top: 70px!important;
  }
  .selectfilter {
      transform: scale(0.9);
      transform-origin: 0 0;
  }
}

</style>

  </head>
  <body class="skin-red-light layout-top-nav fixed">
    <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">
        <? 
            require_once 'account_menu_19042022.php';
            $search = $date = $type = $status = $payment_system = $where = $and ='';
            if(isset($_REQUEST['search'])){
                $search = $_REQUEST['search'];
            }
            if(isset($_REQUEST['date'])){
                $date = $_REQUEST['date'];
            }
            if(isset($_REQUEST['type'])){
                $type = $_REQUEST['type'];
            }
            if(isset($_REQUEST['status'])){
                $status = $_REQUEST['status'];
            }
            if(isset($_REQUEST['payment_system'])){
                $payment_system = $_REQUEST['payment_system'];
            }  
        ?>      
        <div class="content-wrapper">
            <div class="container">
                <section class="content-header">
                    <h1>Transactions</h1>
                </section>
                <section class="content">
                  <div class="nav-tabs-custom">
                    <div class="tab-content">
                        <div class="row tabitems" style="padding-left:25px">
                          <div class="col-md-2">
                              <label for="">Search</label>
                              <input type="text" class="form-control" id="search" value="<? echo $search; ?>">
                          </div>
                          <div class="col-md-2">
                              <label for="">Date</label>
                              <input type="text" name="startend" id="startend" class="form-control" placeholder="Optional" value="<? echo $date; ?>" autocomplete=off>
                          </div>
                          <div class="col-md-2">
                              <label for="">Type</label>
                              <select id="type" class="form-control">
                                  <option value="">Select</option>
                                  <option value="CREDIT" 
                                  <? if($type == "CREDIT"){ echo 'selected'; }?>>CREDIT</option>
                                  <option value="CHARGE" 
                                  <? if($type == "CHARGE"){ echo 'selected'; }?>>CHARGE</option>
                                  <option value="ADJUSTMENT" 
                                  <? if($type == "ADJUSTMENT"){ echo 'selected'; }?>>ADJUSTMENT</option>
                              </select>
                          </div>
                          <div class="col-md-2">
                              <label for="">Status</label>
                              <select id="status" class="form-control">
                                  <option value="">Select</option>
                                  <option value="NEW" 
                                  <? if($status == "NEW"){ echo 'selected'; }?>>NEW</option>
                                  <option value="APPROVED" 
                                  <? if($status == "APPROVED"){ echo 'selected'; }?>>APPROVED</option>
                                  <option value="DECLINED" 
                                  <? if($status == "DECLINED"){ echo 'selected'; }?>>DECLINED</option>
                                  <option value="FAILED" 
                                  <? if($status == "FAILED"){ echo 'selected'; }?>>FAILED</option>
                                  <option value="PENDING" 
                                  <? if($status == "PENDING"){ echo 'selected'; }?>>PENDING</option>
                              </select>
                          </div>
                          <div class="col-md-2">
                              <label for="">Payment System</label>
                              <select id="payment_system" class="form-control">
                                  <option value="">Select</option>
                                  <option value="MANUAL" 
                                  <? if($payment_system == "MANUAL"){ echo 'selected'; }?>>MANUAL</option>
                                  <option value="PAYPAL" <? if($payment_system == "PAYPAL"){ echo 'selected'; }?>>PAYPAL</option>
                                  <option value="CREDITCARD" <? if($payment_system == "CREDITCARD"){ echo 'selected'; }?>>CREDITCARD</option>
                                  <option value="BITPAY" <? if($payment_system == "BITPAY"){ echo 'selected'; }?>>BITPAY</option>
                              </select>
                          </div>
                          <div class="col-md-2 sbmtbtn">
                              <br>
                              <a href="/transactions.php"><button class="btn btn-primary" style="margin-top:5px;"><i class="fa fa-repeat" aria-hidden="true"></i> Clear Filters</button></a>
                          </div>
                      </div>
                      <br>
                        <div class="trnsclistwrap">
                          <div class="tablebord">
                            <div class="table-responsive">
                            <table id="websites" class="table table-bordered table-hover trnsclisttable">
                                <thead>
                                    <tr>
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
                                </thead>
                                <tbody>
                                <?     
                                    if(!empty($search) || !empty($type) || !empty($date) || !empty($status) || !empty($payment_system)){
                                        $array = array();
                                        if(!empty($search)){ $array[] = 'username LIKE "'.$search.'%"'; }
                                        if(!empty($type)){ $array[] = 'type = "'.$type.'"'; }
                                        if(!empty($status)){ $array[] = 'status = "'.$status.'"'; }
                                        if(!empty($payment_system)){ $array[] = 'gateway = "'.$payment_system.'"'; }
                                        if(!empty($date)){ 
                                            $dates = explode(' - ', $date);
                                            $dates0 = implode("-",explode('/', $dates[0]));
                                            $dates1 = implode("-",explode('/', $dates[1]));
                                          
                                            $array[] = 'date >= "'.$dates0.'" and date <= "'.$dates1.'"'; 
                                        }
                                        $array = " AND ".implode(" AND ",$array);
                                    }else{ $array = ''; }
                                    
                                    $query = "SELECT * FROM transactions WHERE user_id = $q[id] $array ORDER BY id DESC";
                                    
                                    $a = mysql_query($query);  
                                    while ($row = mysql_fetch_assoc($a)) {
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id'],ENT_QUOTES); ?></td>
                                    <td><?php echo htmlspecialchars($row['username'],ENT_QUOTES); ?></td>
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
                          </div>
                        </div>
                        </div>
                        <div class="clearfix"></div>
                    </div><!-- /.tab-content -->
                  </div><!-- /.nav nav-tabs -->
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
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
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
        
        $('body').on('hidden.bs.modal', '.modal', function () {
	       $(this).removeData('bs.modal');
		});
        $('body').on('change', '#search,#type,#status,#payment_system', function(){
            myfun(); 
        });
        $('body').on('click', '.applyBtn,.cancelBtn', function(){
            myfun(); 
        });
        
        function myfun(){
            var status = $('#status').val();
            var search = $('#search').val();
            var type = $('#type').val();
            var payment_system = $('#payment_system').val();
            var date = $('#startend').val();;
            window.location.href="/transactions.php?search="+ search +"&date="+ date +"&type="+ type +"&status="+ status +"&payment_system="+ payment_system;
        }

        function lscript(url){
            document.getElementById("imgscript").src=url;
        }
        
        $(function() {
            $('input[name="startend"]').daterangepicker({
                "autoUpdateInput": false,
                "locale": { 
                    "format": "YYYY/MM/DD",
                    "cancelLabel": 'Clear'
                }
            });

            $('input[name="startend"]').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('YYYY/MM/DD') + ' - ' + picker.endDate.format('YYYY/MM/DD'));
            });

            $('input[name="startend"]').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });
            function blacklisting(val){
                alert(val);
            }
        });
      
        $('#websites_filter').remove();
//        $("select").select2();
    </script>
    
<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>

  </body>
</html>
