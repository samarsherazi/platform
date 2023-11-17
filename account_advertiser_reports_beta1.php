<?

echo $_SERVER['REMOTE_ADDR'];
date_default_timezone_set('America/Los_Angeles');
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
    <title>Advertiser reports - myDSP</title>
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
	<link href="plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
  <link href="css/front-style.css" rel="stylesheet" />
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <link href="http://cdn.datatables.net/tabletools/2.2.4/css/dataTables.tableTools.min.css" rel="stylesheet">
    <style>
    .DTTT_container { display:block;width:100% !important; text-align:right; }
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
  
 .submitbtn{
    padding-top: 35px;
  }
  .showconvr input{
    margin-right: 5px;
    position: relative;
    top: 2px;
  }
  .showconvr span{
    margin-right: 12px;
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
  .submitbtn{
    padding-top: 0;
  }

}

@media(max-width: 375px){

  .box-body{
    padding: 5px;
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
              Advertiser reports
              <small>Collected data regarding your campaign traffic.</small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <div class="row">

<?
$daterange = (isset($_REQUEST['daterange'])) ? (int)$_REQUEST['daterange'] : "";
$cid = (isset($_REQUEST['cid'])) ? (int)$_REQUEST['cid'] : "";
$group = (isset($_REQUEST['group'])) ? (int)$_REQUEST['group'] : "";
?>
            
			<div class="col-md-12">
			  <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-cogs fa-fw"></i> Report details and filters</h3>
                </div>
                <div class="box-body">
                
                <form action="account_advertiser_reports.php" method="post" id="myform">
                <div class="col-md-3 marg10">
                <label class="lablwidth">Date range :</label>
                <div class="input-group">
                		<span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                		<input name="daterange" id="daterange" type="text" class="form-control" readonly style="background-color:#FFF;">
                </div>
                </div>
                
                <div class="col-md-2 marg10">
                <label class="lablwidth">Campaigns :</label>
                		<select name="cid" id="cid" class="form-control"  >
						<option value="0" <? if($cid=='0'){ echo 'selected'; } ?>>All campaigns</option>
						<?
						$domains = mysql_query("SELECT * FROM `campaigns` WHERE `username`='$user' AND `status`!='Pending' AND `status`!='Denied'");
						while($dr=mysql_fetch_array($domains)){
							if($cid==$dr["id"]){
								echo '<option value="'.$dr["id"].'" selected>'.$dr["title"].'</option>';
							} else {
								echo '<option value="'.$dr["id"].'">'.$dr["title"].'</option>';
							}
						}
						?>
						</select>
                </div>
                
                <div class="col-md-2 marg10">
                <label class="lablwidth">Group results by :</label>
                		<select name="group" id="group" class="form-control">
						<option <? if($group=='1'){ echo 'selected'; } ?> value="1">Day</option>
						<option <? if($group=='2'){ echo 'selected'; } ?> value="2">Publisher</option>
            <option <? if($group=='9'){ echo 'selected'; } ?> value="9">Subid</option>
						<option <? if($group=='3'){ echo 'selected'; } ?> value="3">Country</option>
						<option <? if($group=='4'){ echo 'selected'; } ?> value="4">Category</option>
						<option <? if($group=='5'){ echo 'selected'; } ?> value="5">Browser</option>
						<option <? if($group=='6'){ echo 'selected'; } ?> value="6">Operating system</option>
						<!--<option <? if($group=='7'){ echo 'selected'; } ?> value="7">Origin</option>-->
						<option <? if($group=='8'){ echo 'selected'; } ?> value="8">Campaign</option>
						</select>

                </div>


              <div class="col-md-2 marg10 showconvr">
                <label class="lablwidth">Show Conversions :</label>
                <input type="radio" name="conversion" id="conversion" value="1"><span>Yes</span>
                <input type="radio" name="conversion" id="conversion" value="0" checked=""><span>No</span>
              </div>


                <div class="col-md-2 submitbtn">                
						    <button type="submit" name="dosub" class="btn btn-danger">Run report</button>
                </div>
                <div class="col-md-12">                
               <!-- In order to block domains from displaying one of your campaigns you have to select the campaign and group results by domain<br>
                To unblock domains that no longer appear in your statistics simply remove them from the Campaign edit section.
              -->
                </small>
                </div>
				</form>
                
				<div class="clearfix" style="margin-bottom:20px;"></div>
                </div>
              </div>

			</div>


			<div class="col-md-12">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Report data</h3>
                </div>
                <div class="box-body">
                
				<div class="table-responsive col-md-12" id="loader" style="overflow: scroll;height: 500px !important;">
				
				
                </div>
				<div class="clearfix" style="margin-bottom:20px;"></div>
				</div>
              </div>
			
			</div>
			


          </div><!-- /.row -->
          
          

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
	<script src="http://code.highcharts.com/highcharts.js"></script>
	<script src="js/jquery.highchartTable.js"></script> 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.2/moment.min.js" type="text/javascript"></script>
    <script src="plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script>    
    <script src="http://cdn.datatables.net/tabletools/2.2.4/js/dataTables.tableTools.min.js" type="text/javascript"></script>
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
	$("select").select2({minimumResultsForSearch: 10});
	</script>
	<script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }
      $('body').on('hidden.bs.modal', '.modal', function () {
	    $(this).removeData('bs.modal');
		});
		
    </script>
    <script>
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
    </script>



		<script>

    //hang on event of form with id=myform
    $("#myform").submit(function(e) {
		$( "#loader" ).html( '<div align=center><img style="margin:50px;" src=images/loading2.gif></div>' );
        e.preventDefault();
        var actionurl = "account_advertiser_reports_load.php";
         $.ajax({
                url: actionurl,
                type: 'post',
                data: $("#myform").serialize(),
                success: function(data) {
                           $( "#loader" ).html( data );
					       var table = $('#websites').dataTable({
					          "bPaginate": false,
					          "bLengthChange": false,
					          "bFilter": true,
					          "bSort": true,
					          "bInfo": true,
					          "bAutoWidth": false,
					          "aaSorting": [],
							  
								    
					        });
					        var tableTools = new $.fn.dataTable.TableTools(table, { 'sSwfPath': 'http://cdn.datatables.net/tabletools/2.2.4/swf/copy_csv_xls.swf', 'aButtons':['copy','csv',{'sExtends':'xls', 'sFileName':'*.xls', 'sButtonText':'XLS'},'print'] });
					        $(tableTools.fnContainer()).insertBefore('#websites_wrapper');
							$('#websites').highchartTable();
                         },
                error: function() {
                           $( "#loader" ).html( '<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching your reports.</div>' );
                         }
            });

    });

		</script>


<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>


  </body>
</html>