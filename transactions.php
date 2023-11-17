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
$getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$q["id"]." and platform_name = 'my.yeesshh'");
if(mysql_num_rows($getAdvertiserId) > 0){
     $getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
     $getYesToken = $yeesshhToken;
     if(!empty($getYesToken)){
         $getCampaign = hitCurl("https://login.yeesshh.com/admin/api/Campaign/?token=".$getYesToken."&columns=id&filters=advertiser:$getPlatform_id[platform_user_id]");
         $jsonDecodeYeesh = json_decode($getCampaign, true);
        
         if(!empty($jsonDecodeYeesh['response'])){
               $YessshhCampaigns = "exist";
         }
     }
 }
if($q["myDSP"]!="1" && $YessshhCampaigns == "")
{
    $platrurl = urlencode("https://dsp.yeesshh.com/advertiser/campaigns");
    $finaslurl = "https://platform.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl=".$platrurl;
    header("Location: $finaslurl", true, 307 ); // 307 is temporary redirect
}


?>

<!DOCTYPE html>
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
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <!-- Jquery -->
    <script type="text/javascript" src="wizard-v2/js/jquery.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script> -->

    <script type="text/javascript" src="wizard-v2/js/popper.min.js"></script>
    <script type="text/javascript" src="wizard-v2/js/custom.js"></script>
    <script type="text/javascript" src="wizard-v2/js/bootstrap.min.js"></script>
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
@import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap');
body,h1,h2,h3,h4,h5,h6,p,div{
  font-family: 'Open Sans', sans-serif;
}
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
.tablebord .table-responsive{
  border: 1px solid #f4f4f4;
}
table#websites{
  margin-top: 0 !important;
  border-top: none;
}

/*New Css*/
/* website scroolbar css start */
::-webkit-scrollbar {
  width: 10px;
  height: 6px;
}
/* Track */
::-webkit-scrollbar-track {
  box-shadow: inset 0 0 0px grey; 
  border-radius: 10px;
} 
/* Handle */
::-webkit-scrollbar-thumb {
  background: #4AC4D3; 
  border-radius: 10px;
}
/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: #F5C042; 
}
.container {
    width: 100%;
    max-width: 100%;
}
.main-header .container {
    padding: 0 10px;
}
.navbar-nav > li > a {
    font-family: 'Open Sans';
    font-size: 13px;
    font-weight: 600;
}
section.content-header {
    border-bottom: 1px solid #e7eaec;
    border-top: 1px solid #e7eaec;
    background: #fff !important;
    padding: 20px 25px;
}
.content-header>h1 {
    margin: 0;
    font-size: 24px;
}
section.content-header h1 small {
    display: block;
    padding: 0;
    margin-top: 8px;
    color: #4a4a4a !important;
    opacity: 1;
    font-weight: 400;
}
.rgtsidecontent > .container {
    padding: 0 25px;
    max-width: 100%;
}
.rgtsidecontent > .container section.content {
    padding: 0;
}
.nav-tabs-custom>.tab-content {
    background: transparent;
    padding: 0px;
}
.tabitems.formtopfld {
    display: flex;
    flex-wrap: wrap;
    margin-top: 24px;
}
.tabitems.formtopfld .cmnfrmcol {
    flex: 0 0 152px;
    margin-right: 10px;
}
.tabitems.formtopfld .cmnfrmcol:first-child{
	flex: 0 0 187px;
}
.tabitems.formtopfld .cmnfrmcol:last-child {
    flex: 0 0 auto;
}
.cmnfrmcol input, .cmnfrmcol select {
    border: 1px solid #e7eaec;
}
footer.main-footer .container {
    padding: 0 10px;
}
table#websites {
    border: 1px solid #ddd;
}
table .even,body table .even:hover {
    background: #f5f5f5;
}
table .odd,body table .odd:hover {
    background: #fff;
}
#websites thead tr th, .table-bordered>tbody>tr>td {
    border-right: 1px solid #ddd;
    border-bottom: 1px solid #ddd;
    vertical-align: middle;
    text-align: center;
}
#websites thead tr th{
	white-space: nowrap;
}
th.thdesc,
th.thcomment{
	min-width: 180px;
}
.table-bordered>tbody>tr>td {
    border-color: #ddd;
    text-align: center;
    padding: 14px 8px;
}
td .desctd,
td .commenttd {
    word-break: break-word;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    line-height: 18px;
    max-height: 32px;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
}
div#websites_wrapper {
    padding-bottom: 20px;
}
#websites_wrapper > .row {
    margin: 0;
}
#websites_wrapper > .row div {
    padding: 0;
}
span.tdhovertooltip {
    background: #000;
    display: inline-block;
    position: absolute;
    bottom: 46px;
    left: 0;
    right: 0;
    margin: auto;
    color: #fff;
    padding: 4px 8px;
    font-size: 12px;
    line-height: 15px;
    border-radius: 4px;
    visibility: hidden;
    opacity: 0;
    transition: all ease 0.4s;
    max-width: 340px;
    width: max-content;
    word-break: break-all;
    z-index: 9;
}
span:hover + span.tdhovertooltip {
    bottom: 34px;
    visibility: visible;
    opacity: 1;
}
.cmntooltiptd{
	position: relative;
}
table.dataTable thead > tr > th {
    padding: 10px 30px 10px 8px;
}
#websites_wrapper  .row:nth-child(2) > .col-sm-12 {
    padding-top: 80px;
}
.tab-content {
    position: relative;
}
.tabitems.formtopfld {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 9;
}
.content-wrapper.notloaded .tablebord .table-responsive {
    padding-top: 80px;
}
.customloader {
    display: block;
    text-align: center;    
}
.content-wrapper.notloaded .customloader{
    margin-top: 0px;
}
.content-wrapper:not(.notloaded) .customloader{
    margin-top: 77px;
}
.customloader.hidediv{
  display: none;
}
.table-responsive {
    overflow-x: hidden;
}

@media(max-width: 1600px){
	span.tdhovertooltip {
		max-width: 300px;
	}
}
@media(max-width: 1440px){
	span.tdhovertooltip {
		max-width: 200px;
	}
}
@media(max-width: 1024px){
	body .tabitems.formtopfld .cmnfrmcol {
	    flex: 0 0 calc(33.33% - 10px) !important;
	    margin: 0 10px 6px 0;
	}
	body a.yesshbdash {
	    padding: 15px 18px !important;
	}
  #websites_wrapper  .row:nth-child(2) > .col-sm-12,
  .content-wrapper.notloaded .tablebord .table-responsive {
      padding-top: 146px;
  }
  .content-wrapper:not(.notloaded) .customloader {
      margin-top: 146px;
  }
}

@media(max-width: 991px){  
	.sbmtbtn br {
	    display: block;
	}
	.fixed .content-wrapper{
		padding-top: 100px;
	}
	.tab-content .row.tabitems{
		padding: 0 20px !important; 
	}
	.tab-content .row.tabitems .col-md-2{
		padding-bottom: 15px;
	}
	.formtopfld .sbmtbtn br{
		display: block;
	}
	.navbar-nav > li > a{
	    padding: 15px 5px;
	}
	.fixed .content-wrapper {
	    padding-top: 50px;
	}	
	div#websites_wrapper .row:nth-child(2) {
	    margin-bottom: 20px;
	}
}
@media(max-width: 960px){
	body a.yesshbdash {
	    display: none;
	}
	.navbar>.container .navbar-brand {
	    display: flex;
	    align-items: center;
	}
	.main-header a.navbar-brand img {
	    max-height: 30px;
	}
}
@media(max-width: 768px){
	.fixed .content-wrapper {
	    padding-top: 50px !important;
	}

}
@media(max-width: 767px){
	section.content-header {
	    padding-left: 10px;
	    padding-right: 10px;
	}
	.navbar>.container .navbar-brand {
	    padding-left: 0 !important;
	}
	.skin-red-light .main-header .navbar .nav>li>a.dropdown-toggle {
	    padding-right: 0;
	}
	.rgtsidecontent > .container {
	    padding: 0 10px;
	}
	footer.main-footer .container {
	    padding: 0;
	}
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
	body .tabitems.formtopfld .cmnfrmcol {
		flex: 0 0 calc(50% - 10px) !important;
		margin: 0 10px 6px 0;
	}
  #websites_wrapper  .row:nth-child(2) > .col-sm-12, .content-wrapper.notloaded .tablebord .table-responsive {
      padding-top: 213px;
  }
  .content-wrapper:not(.notloaded) .customloader {
      margin-top: 213px;
  }
}

</style>

  </head>
  <body class="skin-red-light layout-top-nav fixed">
    <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">
        <? 
            require_once 'account_menu_19042022.php';
            
        ?>      
        <div class="content-wrapper notloaded">
            <div class="rgtsidecontent">
                <section class="content-header">
                    <h1>Transactions</h1>
                </section>
                <div class="container">
                <section class="content">
                  <div class="nav-tabs-custom-new">
                    <div class="tab-content">
                        <div class="tabitems formtopfld">
                          <div class="cmnfrmcol">
                              <label for="">Search</label>
                              <input type="text" class="form-control" id="search" value="<? echo $search; ?>">
                          </div>
                          <div class="cmnfrmcol">
                              <label for="">Date</label>
                              <input type="text" name="startend" id="startend" class="form-control" placeholder="Optional" value="<? echo $date; ?>" autocomplete=off>
                          </div>
                          <div class="cmnfrmcol">
                              <label for="">Type</label>
                              <select id="type" class="form-control">
                                  <option value="">Select</option>
                                  <option value="CREDIT">CREDIT</option>
                                  <option value="CHARGE">CHARGE</option>
                                  <option value="ADJUSTMENT">ADJUSTMENT</option>
                              </select>
                          </div>
                          <div class="cmnfrmcol">
                              <label for="">Status</label>
                              <select id="status" class="form-control">
                                  <option value="">Select</option>
                                  <option value="NEW">NEW</option>
                                  <option value="APPROVED">APPROVED</option>
                                  <option value="DECLINED">DECLINED</option>
                                  <option value="FAILED">FAILED</option>
                                  <option value="PENDING">PENDING</option>
                              </select>
                          </div>
                          <div class="cmnfrmcol">
                              <label for="">Payment System</label>
                              <select id="payment_system" class="form-control">
                                  <option value="">Select</option>
                                  <option value="MANUAL">MANUAL</option>
                                  <option value="PAYPAL">PAYPAL</option>
                                  <option value="CAPITALIST">CAPITALIST</option>
                                  <option value="CREDITCARD">CREDITCARD</option>
                                  <option value="BITPAY">BITPAY</option>
                              </select>
                          </div>
                          <div class="cmnfrmcol sbmtbtn">
                              <br>
                              <button class="btn btn-primary" id="clearfilter" style="margin-top:5px;"><i class="fa fa-repeat" aria-hidden="true"></i> Clear Filters</button>
                          </div>
                      </div>
                      <br>
                        <div class="trnsclistwrap">
                          <div class="tablebord">
                            <div class="table-responsive">
                            <div class="customloader"><img src="https://platform.yeesshh.com/images/loading2.gif"></div>
                            <table id="websites" class="table table-bordered table-hover trnsclisttable" style="display:none;">
                                <thead>
                                    <tr>
                                        <th id="ID">#ID</th>
                                        <th id="Advertiser">Advertiser</th>
                                        <th id="Date">Date</th>
                                        <th id="Type">Type</th>
                                        <th id="Status">Status</th>
                                        <th id="Payment">Payment System</th>
                                        <th id="Amount">Amount</th>
                                        <th id="Description" class="thdesc">Description</th>
                                        <th id="Comment" class="thcomment">Comment</th>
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
                                    <td class="cmntooltiptd"><span class="desctd"><?php echo substr(htmlspecialchars($row['description'],ENT_QUOTES),0,100); ?></span>
                                    <span class="tdhovertooltip"><?php echo htmlspecialchars($row['description'],ENT_QUOTES); ?></span>
                                    </td>
                                    <td class="cmntooltiptd"><span class="commenttd"><?php echo substr(htmlspecialchars($row['comments'],ENT_QUOTES),0,100); ?></span>
                                    	<span class="tdhovertooltip"><?php echo htmlspecialchars($row['comments'],ENT_QUOTES); ?></span>
                                    </td>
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
                </div>
            </div><!-- /.container -->
        </div><!-- /.content-wrapper -->
      <footer class="main-footer">
        <div class="container">
	        Copyright protected &copy; 2010-<?=date("Y");?> <b>Yeesshh Ltd.</b> All rights reserved.
        </div><!-- /.container -->
      </footer>
    </div><!-- ./wrapper -->
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <script src='plugins/fastclick/fastclick.min.js'></script>
    <script src="dist/js/app.min.js" type="text/javascript"></script>
	<script src="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js"></script> 

    <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js" type="text/javascript"></script> 
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.3.1/js/dataTables.select.min.js" type="text/javascript"></script>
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
    $( document ).ready(function() {
        $('#status').prop('selectedIndex', 0);
            $('#type').prop('selectedIndex', 0);
            $('#payment_system').prop('selectedIndex', 0);
            $('#search').val('');
            $('#startend').val('');
    $(function() {
        var thHeight = $("table#websites th:first").height();
        $("table#websites th").resizable({
            handles: "e",
            minHeight: thHeight,
            maxHeight: thHeight,
            minWidth: 40,
            resize: function (event, ui) {
                var sizerID = "#" + $(event.target).attr("id") + "-sizer";
                $(sizerID).width(ui.size.width);
            }
        });
    });
      $(".content-wrapper.notloaded").removeClass('notloaded');
      $(".customloader").hide();
      $("#websites").attr("style","");
    });
    </script>
   <script>
        var table=$('#websites').dataTable({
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
      
        $('body').on('change', '#type,#status,#payment_system', function(){
        $(".customloader").show();
            $("#websites_wrapper").hide();
        var search = $('#search').val();
        var dollarsign = search.includes("$"); 
        if(dollarsign==true)
        {var search=search.replace(/([$])/g,"")}
        var status = $('#status').val();
        var type = $('#type').val();
        var payment_system = $('#payment_system').val();
        var date = $('#startend').val();
        $.ajax({  
            cache:false,        
            type:"GET",
            url: "ajax_transactions.php?search="+search+"&status="+status+"&type="+type+"&payment="+payment_system+"&date="+date,  
            success: function(result){
            $(".customloader").hide();
            $("#websites_wrapper").show();
            $(table).show();
                    $('#websites').DataTable().destroy();
                    $('#websites').find('tbody').empty();
                    $('#websites').find('tbody').append(result);
                    table =  $('#websites').DataTable({
                        "order": [],
                        "bFilter": false,
                        "bLengthChange": false,
            "bAutoWidth": false,
                        "iDisplayLength": 30,
                        "aaSorting": []
                    }).draw();      
                }
            });
        }); 

        $('#search').keyup(function(){
            var search = $('#search').val();
            var dollarsign = search.includes("$"); 
            if(dollarsign==true)
            {var search=search.replace(/([$])/g,"")}
            var status = $('#status').val();
            var type = $('#type').val();
            var payment_system = $('#payment_system').val();
            var date = $('#startend').val();
            if((status=='')&&(payment_system=='')&&(type=='')&&(date==''))
            {
                $('#websites').dataTable().fnFilter(this.value); 
            }
            else{
        $(".customloader").show();
            $("#websites_wrapper").hide();
                $.ajax({  
                cache:false,        
                type:"GET",
                url: "ajax_transactions.php?search="+search+"&status="+status+"&type="+type+"&payment="+payment_system+"&date="+date,  
                success: function(result){
            $(".customloader").hide();
            $("#websites_wrapper").show();
            $(table).show();
                        $('#websites').DataTable().destroy();
                        $('#websites').find('tbody').empty();
                        $('#websites').find('tbody').append(result);
                        table =  $('#websites').DataTable({
                            "order": [],
                            "bFilter": false,
                            "bLengthChange": false,
                            "iDisplayLength": 30,
                            "aaSorting": []
                        }).draw();      
                    }
                });
            }
            
        });

        $('#clearfilter').on('click', function(){
        $(".customloader").show();
            $("#websites_wrapper").hide();
            $('#status').prop('selectedIndex', 0);
            $('#type').prop('selectedIndex', 0);
            $('#payment_system').prop('selectedIndex', 0);
            $('#search').val('');
            $('#startend').val('');
        var status = '';
        var search = '';
        var type = '';
        var payment_system ='';
        var date = '';
        $.ajax({  
            cache:false,        
            type:"GET",
            url: "ajax_transactions.php?search="+search+"&status="+status+"&type="+type+"&payment="+payment_system+"&date="+date,  
            success: function(result){
            $(".customloader").hide();
            $("#websites_wrapper").show();
            $(table).show();
                    $('#websites').DataTable().destroy();
                    $('#websites').find('tbody').empty();
                    $('#websites').find('tbody').append(result);
                    table =  $('#websites').DataTable({
                        "order": [],
                        "bFilter": false,
                        "bLengthChange": false,
                        "iDisplayLength": 30,
                        "aaSorting": []
                    }).draw();     
                   
                }
            });
        }); 
        $('body').on('hidden.bs.modal', '.modal', function () {
	       $(this).removeData('bs.modal');
		});
        
        
        // function myfun(){
        //     var status = $('#status').val();
        //     var search = $('#search').val();
        //     var type = $('#type').val();
        //     var payment_system = $('#payment_system').val();
        //     var date = $('#startend').val();;
        //     window.location.href="/transactions.php?search="+ search +"&date="+ date +"&type="+ type +"&status="+ status +"&payment_system="+ payment_system;
        // }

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
        $(".customloader").show();
            $("#websites_wrapper").hide();
                $(this).val(picker.startDate.format('YYYY/MM/DD') + ' - ' + picker.endDate.format('YYYY/MM/DD'));
                var search = $('#search').val();
                var dollarsign = search.includes("$"); 
                if(dollarsign==true)
                {var search=search.replace(/([$])/g,"")}
                var status = $('#status').val();
                var type = $('#type').val();
                var payment_system = $('#payment_system').val();
                var date = $('#startend').val();
                $.ajax({  
                    cache:false,        
                    type:"GET",
                    url: "ajax_transactions.php?search="+search+"&status="+status+"&type="+type+"&payment="+payment_system+"&date="+date,  
                    success: function(result){
            $(".customloader").hide();
            $("#websites_wrapper").show();
            $(table).show();
                            $('#websites').DataTable().destroy();
                            $('#websites').find('tbody').empty();
                            $('#websites').find('tbody').append(result);
                            table =  $('#websites').DataTable({
                                "order": [],
                                "bFilter": false,
                                "bLengthChange": false,
                                "iDisplayLength": 30,
                                "aaSorting": []
                            }).draw();   
                        
                        }
                    });
            });

            $('input[name="startend"]').on('cancel.daterangepicker', function(ev, picker) {
            $(".customloader").show();
            $("#websites_wrapper").hide();
                $(this).val('');
                var search = $('#search').val();
                var dollarsign = search.includes("$"); 
                if(dollarsign==true)
                {var search=search.replace(/([$])/g,"")}
                var status = $('#status').val();
                var type = $('#type').val();
                var payment_system = $('#payment_system').val();
                var date = $('#startend').val();
                $.ajax({  
                    cache:false,        
                    type:"GET",
                    url: "ajax_transactions.php?search="+search+"&status="+status+"&type="+type+"&payment="+payment_system+"&date="+date,  
                    success: function(result){
                    $(".customloader").hide();
                    $("#websites_wrapper").show();
                    $(table).show();
                            $('#websites').DataTable().destroy();
                            $('#websites').find('tbody').empty();
                            $('#websites').find('tbody').append(result);
                            table =  $('#websites').DataTable({
                                "order": [],
                                "bFilter": false,
                                "bLengthChange": false,
                                "iDisplayLength": 30,
                                "aaSorting": []
                            }).draw();
                            
                        
                        }
                    });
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
