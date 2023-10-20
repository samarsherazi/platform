<?
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: logout.php'); die(); }
if($q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($p[id]=='') { header('location: account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: logout.php'); die(); }
if($q[status]=='Banned') { header('location: logout.php'); die(); }

?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Admin blacklisting reports - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<link rel="icon" type="image/png" href="images/favicon.png">
	<link href="librarii/select2.css" rel="stylesheet" />
	<link href="css/select2.css" rel="stylesheet"/>
	<link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
	<link href="plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
    <!--[if lt IE 9]>
        <script src="librarii/html5shiv.min.js"></script>
        <script src="librarii/respond.min.js"></script>
    <![endif]-->
    <link href="librarii/dataTables.tableTools.min.css" rel="stylesheet">
    <link href="css/newstyle.css" rel="stylesheet" />
    <style>
    .DTTT_container { display:block;width:100% !important; text-align:right; }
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
              Reports
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <div class="row">

<?
$daterange = (int)$_REQUEST['daterange'];
?>
            
			<div class="col-md-12">
			  <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-cogs fa-fw"></i> Report details and filters</h3>
                </div>
                <div class="box-body">
                
                <form action="reports.php" method="post" id="myform" class="reporeform">
                  <div class="col-md-3">
                    <label>Date range :</label>
                    <div class="input-group">
                    		<span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                    		<input name="daterange" id="daterange" type="text" class="form-control" readonly style="background-color:#FFF;" value="<?=$_REQUEST['daterange'];?>"></input>
                    </div>
                  </div>
                   <div class="col-md-2 marg10">
                      <label class="lablwidth">Campaigns :</label>
                          <select name="cid" id="cid" class="form-control">
                            <option value="0" <? if($cid=='0'){ echo 'selected'; } ?>>All campaigns</option>
                            <?
                            $domains = mysql_query("SELECT * FROM `campaigns` WHERE `status`!='Pending' AND `status`!='Denied'");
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
                      <label class="lablwidth">Advertiser :</label>
                          <select name="aid" id="aid" class="form-control">
                            <option value="0" <? if($aid=='0'){ echo 'selected'; } ?>>All Advertiser</option>
                            <?
                            $advertisers = mysql_query("SELECT * FROM `users` WHERE `usertype`='advertiser'");
                            while($ar=mysql_fetch_array($advertisers)){
                              if($aid==$ar["id"]){
                                echo '<option value="'.$ar["id"].'" selected>'.$ar["username"].'</option>';
                              } else {
                                echo '<option value="'.$ar["id"].'">'.$ar["username"].'</option>';
                              }
                            }
                            ?>
                          </select>
                      </div>

                  <div class="col-md-2 submitbtn">
                    <label>&nbsp; </label><br>
    						    <button type="submit" name="dosub" class="btn btn-danger">Run report</button>
                  </div>
				        </form>
                
				  <div class="clearfix" style="margin-bottom:20px;"></div>
          </div>
          </div>
			  </div>


			<div class="col-md-12">
        <div class="box box-danger">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Blacklisting Report data</h3>
          </div>
          <div class="box-body">
    				<div class="table-responsive col-md-12" id=loader>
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
	<script src="librarii/select2.min.js"></script>
    <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>	
	<script src="librarii/highcharts.js"></script>
	<script src="js/jquery.highchartTable.js"></script> 
    <script src="librarii/moment.min.js" type="text/javascript"></script>
    <script src="plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script>    
    <script src="librarii/dataTables.tableTools.min.js" type="text/javascript"></script>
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
	$("select").select2({minimumResultsForSearch: Infinity});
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


    //hang on event of form with id=myform
    $("#myform").submit(function(e) {

        e.preventDefault();
      if(getCookie("PuTlogged") == ""){
        location = "/logout.php"
      }

		$( "#loader" ).html( '<div align=center><img style="margin:50px;" src=images/loading2.gif></div>' );

        var actionurl = "blacklisting_reports_load.php";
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
							  "aoColumns": [{},{},{},{}],
								    "initComplete": function (settings, json) {
								        this.api().columns('.sum').every(function () {
								            var column = this;
								
								            var sum = column
								               .data()
								               .reduce(function (a, b) { 
								                   return parseFloat(a, 10) + parseFloat(b, 10);
								               });
								
								            $(column.footer()).html(sum.toFixed(2));
								        });
								    }
					        });
					        var tableTools = new $.fn.dataTable.TableTools(table, { 'sSwfPath': 'librarii/copy_csv_xls.swf', 'aButtons':['copy','csv',{'sExtends':'xls', 'sFileName':'*.xls', 'sButtonText':'XLS'},'print'] });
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