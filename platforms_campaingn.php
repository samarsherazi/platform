<?

 header('location: https://platform.yeesshh.com/dashboard.php');
  exit;
require_once 'config.php';
require_once 'function.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
setcookie("FirstPop",null,-1,"/",".yeesshh.com");

setcookie("ForceCampaign",null,-1,"/",".yeesshh.com");
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q["id"]=='') { header('location: logout.php'); die(); }
// if($p["id"]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
if($q["status"]=='Banned' || $q["status"]=='Deleted') { header('location: logout.php'); die(); }

          //$getDspCampaign = mysql_query("select * FROM campaigns where username = '".$q["username"]."'");

        /// =========   get the total spent and clicks ========================//
function hitCurl($url){
  $cookie_file_path = "tmp/cookies.txt";
  $agent  = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:61.0) Gecko/20100101 Firefox/61.0";
  $headers[] = "Accept: */*";
  $headers[] = "Connection: Keep-Alive";
  $ch = curl_init();
  curl_setopt($ch, CURLOPT_HTTPHEADER,  $headers);
  curl_setopt($ch, CURLOPT_HEADER,  0);
  curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  curl_setopt($ch, CURLOPT_USERAGENT, $agent);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
  curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie_file_path);
  curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie_file_path);
  curl_setopt($ch, CURLOPT_URL,$url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $resp = curl_exec($ch);
  curl_close ($ch);
  

   $myfile = fopen("logs/platform.log", "a");
    fwrite($myfile, "---------------------------Platform api ".date('Y-m-d h:i:s')."----------------------------------\n\r");
    fwrite($myfile, print_r($url,true));
    fwrite($myfile, print_r($resp,true));
    fwrite($myfile, print_r($curl_errors,true));
    fwrite($myfile, "\n\r");
    fwrite($myfile, "#######################################################Platform ENDS HERE #######################################################\n\r");
    fclose($myfile);
  return $resp;
}
$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
$yeesshhToken = hitCurl($yes_login);
$eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
$erkToken = hitCurl($eureka_login);


$currentDate = date('Y-m-d');
$threeMonthsDate = date('Y-m-d', strtotime("-7 days", strtotime($currentDate)));   
$compareDate_30Days = str_replace("-", "", $threeMonthsDate);

?><!DOCTYPE html>


<html>
  <head>
    <meta charset="UTF-8">
    <title>Dashboard - Yeesshh Platforms</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
  <link rel="icon" type="image/png" href="images/favicon.png">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.css" rel="stylesheet" />
  <link href="css/select2.css" rel="stylesheet"/>
  <link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="css/front-style.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/select/1.3.1/css/select.dataTables.min.css"/>
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.11.1/toastify.css" integrity="sha512-GjCBrfMVk9d2TgevQqgGt2FOJHBBVsTwuBdWfbxPsrcVI8zD5vfn/aR5XnaQZMh6tQ3oLHQc3X6pu1XJhs2Szg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.11.1/toastify.js" integrity="sha512-55m+nq7bzqdQz2vF9AXOYTZtmoikiXcW1XnHNStnk464ewHBwhEeC5z6aqukJ/7n7Y+veO3gPunMydgaX4J8nQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
    .is-fixed { position:fixed; margin-top:-191px; z-index:1000;background:#fff; }
    .labelcls { font-weight:400; padding:7px; margin:-7px; display:block; }
    .selected { background:#E2ECF3; }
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

.box-header.with-border {
    display: flex;
}
.funds-box {
    margin-left: auto;
}
.tooltip {
    width: fit-content !important;
}
td.camapign_row.actBtns {
    display: flex;
}
td.camapign_row.actBtns a{
    padding: 3px 8px;
}
.yeesshhYellowBtn.focus, .yeesshhYellowBtn:focus, .yeesshhYellowBtn:hover,
.yeesshhYellowBtn{
  background-color: #fbb216 !important;
    border-color: #fbb216 !important;
    color: #fff;
}
.yeesshhBlueBtn.focus, .yeesshhBlueBtn:focus, .yeesshhBlueBtn:hover,
 .yeesshhBlueBtn{
background-color: #00b5ff !important;
    border-color: #00b5ff !important;
    color: #fff;
}
	#websites_wrapper .col-sm-6:first-child{
   
     top: 3px;
     max-width: 180px;
	}
	#websites_wrapper{
		padding-top: 30px;
	}
    
@media(max-width:  640px){

    .content{
        padding-left: 0;
        padding-right: 0;
    }
    .content-header{
        padding-left: 0;
        padding-right: 0;
    }
    .content-header a.pull-right{
        float: none !important;
        margin: 10px 0 0;
    }
    .content-header small{
        display: block !important;
    }
    .table-responsive{
        padding: 10px;
    }
	.mobpadding{
	padding-bottom : 10px;

    }

}
#websites_filter{
  display: none;
}

.table-responsive{
	position: relative;
}


.loader {
position: absolute;
  left: 0px;
  top: 0px;
  width: 100%;
  height: 100%;
  z-index: 9999;
  background: url('//upload.wikimedia.org/wikipedia/commons/thumb/e/e5/Phi_fenomeni.gif/50px-Phi_fenomeni.gif') 
              50% 50% no-repeat rgb(249,249,249, 0.9);
}

/* Safari */
@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

#websites_wrapper{
	padding-top: 0
}
#main_contentx .table-responsive.col-md-12 > .row{
	position: relative;
	top: 34px;
}

@media(max-width: 992px){
	
	#websites_wrapper{
		padding-top: 30px;
	}
	#main_contentx .table-responsive.col-md-12 > .row{
		position: static;
	}

}

</style>

  </head>
  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="skin-red-light layout-top-nav fixed">
    

  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">

<? require_once 'global_menu.php'; ?>    
      <!-- Full Width Column -->
      <div class="content-wrapper">
        <div class="container">
          <!-- Content Header (Page header) -->
          <section class="content-header">
            <h1>
              Dashboard
              <small>Your campaigns.</small>
              <a href="wizard" class="pull-right btn btn-danger" target="_blank"><i class="fa fa-plus fa-fw"></i> Add a new campaign</a>
            </h1>
          </section>

        <!-- Main content -->
        <section class="content" id="main_contentx">

	        <div class="row">
        <script type="text/javascript">
           $('.loader').hide();
        </script>
           <div class="col-md-12">
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Status and specifications</h3>
                  <div class="funds-box">
                    <p>Total available funds: $<strong><span id ="totalamount"></span></strong> <span><i class="fa fa-info-circle"  rel='tooltip' data-html="true" data-original-title="" data-toggle="tooltip" data-placement="top"> </i></span></p>
                  </div>
                </div>
                <div class="box-body">
                  
        <div class="table-responsive col-md-12">
       
           	<div class="row">
            	<div class="col-md-2 col-md-offset-2 mobpadding">
              		<input type="text" class="form-control search_campaign" placeholder="search campaign">
      			</div>
            	<div class="col-md-2 mobpadding">
            		<select class="enabled_disabled form-control">
		            	<option value="">--Select one--</option>
		              	<option value="yes">Enabled</option>
		              	<option value="no">Disabled</option>
          			</select>
          		</div>
          		<div class="col-md-2"><button class="btn btn-primary clear_filter">Clear filters </button></div>
      		</div>
  
                     
                 <table id="websites" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                         <!-- <th><input type="checkbox" class="selectAll"></th> -->
                         <th>#ID</th>
                        <th>Platform</th>
                        <th>Enabled</th>
                        <th>Campaign name</th>
                        <!-- <th>Available funds</th> -->
                        <th>Campaign budget</th>
                        <th>Total Cost</th>
                        <th>Total Clicks</th>
                        <th>Total Conversions</th>
                        <th style="text-align:center;">Action</th>
                      </tr>
                      <tr>
                      	<td colspan=20 style="padding:0px;">

                      		<div style="position:relative;width:100%;height:50px;">
                      			<div id=sndmenu align=center style="background:#fff;width:100%;padding:10px 0px;">
                      				<p style="color:grey;text-align: start;"><small><i>Stats are based from <?php echo $threeMonthsDate; ?> to <?php echo $currentDate; ?>	on Pacific Standard Time (PST)</i></small></p>
                      			</div>
                      		</div>

                      	</td>
                      </tr> 
                    </thead>
                    <tbody id="main_content">
					<div class="loader"></div>

          
                     </tbody>
			</table>
			<div class="clearfix" style="margin-bottom:20px;"></div>
			</div>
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

    <!-- <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script> -->
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <script src='plugins/fastclick/fastclick.min.js'></script>
    
    <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script> 
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js" type="text/javascript"></script> 
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.3.1/js/dataTables.select.min.js" type="text/javascript"></script> 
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
    $(document).ready(function (){


<?php 

if(isset($_SESSION['login_flow_error'])){ ?>


 Toastify({
    text: '<?php echo $_SESSION['login_flow_error'];?>',
    duration: -1,
    newWindow: true,
    gravity: "top",
    close: true,
    position: 'right',
    stopOnFocus: true,
}).showToast();

<?php

}
		
		$("[rel=tooltip]").tooltip({html:true});


		var table;
		// table = $('#websites').DataTable({
    		// "aaSorting": [],
			
    		// "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 5 ] } ],
			// "aaSorting": [[ 5, "desc" ]]
    	// });
		
		
		
		$('.loader').show();
		$.ajax({  
      		cache:false,    		
      		type:"GET",
      		url: "ajax_platforms1.php?erkToken=<?php echo $erkToken?>&yeesshhToken=<?php echo $yeesshhToken?>",  
      		success: function(result){
      		
			//$('#websites').DataTable().destroy();
			$('#websites').DataTable().destroy();
			$('#websites').find('tbody').append(result);		
			table =  $('#websites').DataTable().draw();
			table.order( [[ 5, 'desc' ]] )
            table.draw( true );
			$('.loader').hide();			  	
			}
		});
		
		
		$.ajax({  
						cache:false,    		
						type:"GET",
						url: "ajax_campaign_balance.php?erkToken=<?php echo $erkToken?>&yeesshhToken=<?php echo $yeesshhToken?>",  
						success: function(result){	
						  var objectResult = JSON.parse(result);
						  var totalbalance = objectResult.Totalbalanc; 
						  var tooltipContent = objectResult.tooltipContent; 
						  $(".funds-box").find("i").attr('data-original-title',tooltipContent);
						  $('#totalamount').html(totalbalance);
						}
						
					});
      // $(document).on('click','td.camapign_row',function(){
      //   alert();
      // });

    	

      $('.enabled_disabled').on('change', function(){
        var search_val = $(".search_campaign").val();
        var dropdown_val = $(this).val();
        var search_text = search_val+" "+dropdown_val;
        // alert(search_text);
       table.search(search_text).draw();   
     });

      $('.search_campaign').on('keyup', function(){
        var dropdown_val = $(".enabled_disabled").val();
        var search_val = $(this).val();
        var search_text = search_val+" "+dropdown_val;        
       table.search(search_text).draw();   
     });

      $('.clear_filter').on('click', function(){
        $(".search_campaign").val(" ");
       $('.enabled_disabled').prop('selectedIndex',0);
      table.search($(".enabled_disabled").val()).draw() ;
     });

      $(document).on('click','td.camapign_row',function(){
        // alert();
        var platform = $(this).attr("data-platform");
        var id = $(this).data("id");
        console.error(platform);
        if(platform == "dsp"){
          var statsUrl =  "https://mydsp.yeesshh.com/account_advertiser_reports_beta.php?&cid="+id+"&auto=ok";
        
          window.open(statsUrl,"_blank");
        }else if(platform == "yes"){

          <?php
            $platrurl = urlencode("https://dsp.yeesshh.com/advertiser/campaigns");
            $finaslurl = "https://mydsp.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl=".$platrurl; ;
          ?>

           var statsUrl = "https://dsp.yeesshh.com/advertiser/reports/cpc-reports/campaign="+id+"/date";
           var finlurl = "https://mydsp.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl="+encodeURIComponent(statsUrl); 
          // alert("redirect to yes");
          window.open(finlurl,"_blank");
          return false;
        }else if(platform == "eureka"){
          <?php
            $platrurl = urlencode("https://push.eureekkaa.com/advertiser/campaigns");
            $finaslurl = "https://mydsp.yeesshh.com/redirects_login.php?type=eurreka&redirectUrl=".$platrurl; ;
          ?>
          var statsUrl = "https://push.eureekkaa.com/advertiser/reports/cpc-reports/campaign="+id+"/date";
          var finlurl = "https://mydsp.yeesshh.com/redirects_login.php?type=eurreka&redirectUrl="+encodeURIComponent(statsUrl);    
          window.open(finlurl,"_blank");
          return false;
        }
      })

      $(".selectAll").click(function(){
        $("input[type=checkbox]").prop('checked', $(this).prop('checked'));

      });
      $(".platform_check").change(function(){
        var atLeastOneIsChecked = $('input[name="platform_name"]:checked').length;
        if(atLeastOneIsChecked > 0){
          $("#b7,#b5").removeClass("disabled");
        }else{
          $("#b7,#b5").addClass("disabled");
        }
      	var val = $(this).val();        	
        if (!$(this).prop("checked")){
        	// $(".platform_check_"+val).removeClass("selected");
          $(".selectAll").prop("checked",false);
        }else if($(this).prop("checked")){
        	// $(".platform_check_"+val).addClass("selected");
        }
      });

      $(document).on("click",".selectAll", function(){
      	var atLeastOneIsChecked = $('input[name="platform_name"]:checked').length;
      	if(atLeastOneIsChecked > 0){
      		$("#b7,#b5").removeClass("disabled");
      		// $(".allselect").addClass("selected");
      	}else{
      		$("#b7,#b5").addClass("disabled");
      		// $(".allselect").removeClass("selected");
      	}
      });

      $(document).on("click","#b7", function(){
      	var campaign_id = $('.platform_check:checked').map(function() {return this.value;}).get().join(',');
      	// $(this).prop("href","ajax_campaign_delete.php?"+campaign_id+"");
      	$.ajax({  
      		cache:false,    		
      		type:"POST",
      		url: "ajax_campaign_delete.php",      		
      		data:{campaign_id:campaign_id},
      		dataType: 'json',
      		success: function(result){
      			if(result.status == 200){
      				alert('Campaign deleted successfully');
      			}else if(result.status == 404){
      				window.location.href = 'logout.php';
      			}else{
      				alert('Something went wrong. Please try again later');
      			}
      			
      		},
      		error : function(jqXHR, textStatus, errorThrown){
      			console.log("jqXHR "+jqXHR);
      			console.log("textStatus "+textStatus);
      			console.log("errorThrown "+errorThrown);
      		}
      			
      	});
      });

    });
        
     // $(function () {
     //   var table = $('#websites').dataTable({
     //    "aaSorting": [],
     //  "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ],   
     //   dom: 'lrtip'
          // "aaSorting": [],
          // "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ],
          // "aoColumns": [{},{},{},{},{"sType": "currency"},{"sType": "currency"},{},{},{"sType": "currency"},{}],

        // });

    //    $('.enabled_disabled').on('change', function(){
    //    table.search(this.value).draw();   
    // });
      //  $(document).on("change",".enabled_disabled", function(){
      //     table.search(this.value).draw();   

      // });

      //  $(document).on("click", ".clear_filter", function(){
      //     $('.enabled_disabled').prop('selectedIndex',0);
      //     table.search(this.value).draw();   
      // });

      
    // } );

    </script>


<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>


  </body>
</html>
