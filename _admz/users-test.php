<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
require_once '../function.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: ../logout.php'); die(); }
if($q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($q[status]=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");
?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Users - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link href="librarii/select2.min.css" rel="stylesheet" />
    <link href="css/select2.css" rel="stylesheet" />
    <!-- sweet-alert -->
    <link rel="stylesheet" href="../fnon.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.12/css/dataTables.bootstrap.min.css"/>
    <link href="plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
    <!--[if lt IE 9]>
        <script src="librarii/html5shiv.min.js"></script>
        <script src="librarii/respond.min.js"></script>
    <![endif]-->
    <style>
    .is-fixed { position:fixed; margin-top:-190px; z-index:1000;background:#fff; }
    .labelcls { font-weight:400; padding:7px; margin:-7px; display:block; }
    .selected { background:#E2ECF3; }
    .switch {
      position: relative;
      display: inline-block;
      width: 60px;
      height: 34px;
    }

    .switch input { 
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 26px;
      width: 26px;
      left: 4px;
      bottom: 4px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
    }

    input:checked + .slider {
      background-color: #2196F3;
    }

    input:focus + .slider {
      box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }
    .bulkbtn{
      padding: 10px 0 5px;
      display: -webkit-box;
      display: -ms-flexbox;
      display: flex;
      -webkit-box-align: center;
      -ms-flex-align: center;
      align-items: center;
    }
    .bulkbtn label{
      width: 51px;
      height: 25px;
      margin: 0 0 0 10px;      
    }
    .bulkbtn span{
      font-size: 14px;
      font-weight: bold;
    }
    .bulkbtn .slider{
      border-radius: 40px;
    }
    .bulkbtn .slider:before{
      width: 20px;
      height: 20px;
      left: 3px;
      bottom: 3px;
      border-radius: 40px;

    }
    </style>
  </head>
  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="skin-red-light layout-top-nav fixed">
  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">

<? require_once 'account_menu.php'; ?>      
      
      
      <!-- Toster For Resend Email ------>

<?php 

$as = $_GET['msg'];

if($as){ ?>

<div aria-live="polite" aria-atomic="true" >
  <div class="toast" style="    position: absolute;
    top: 58px;
    right: 15%;
    z-index: 99999;
    background: goldenrod;
    padding: 5px 10px;
    width: 240px;
    color: #fff;">
    <div class="toast-header">
    
      <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="toast-body">
       Resend email send successfully
    </div>
  </div>
</div>

<?php

}
?>
      
      <!-- Toaster End ---->
      
      <!-- Full Width Column -->
      <div class="content-wrapper">
        <div class="container">
          <!-- Content Header (Page header) -->
          <section class="content-header">
            <h1>
              Advertisers
              <small></small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <div class="row">

                  <?
        $daterange = (int)$_REQUEST['daterange'];
        $user_id = (int)$_REQUEST['user_id'];
        $username = $_REQUEST['username'];
        $useremail = $_REQUEST['useremail'];
        

      ?>

     <input type="hidden" value="<?php echo $user_id; ?>" id="clickvalue">

     <input type="hidden" value="<?php echo $username; ?>" id="clickvalueusername">



      <div class="col-md-12">
        <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-cogs fa-fw"></i> Advertisers search and filters</h3>
                </div>
                <div class="box-body">
                
                <form action="users.php" method="post" id="myuserform">
                  <input name="advsrh" id="advsrh" type="hidden" class="form-control" readonly style="background-color:#FFF;" value="advsrh"></input>
                <div class="col-md-3">
                <label>Join date :</label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                    <input name="daterange" id="daterange" type="text" class="form-control" readonly style="background-color:#FFF;" value="<?=$_REQUEST['daterange'];?>"></input>
                </div>
                </div>
                
               
                <div class="col-md-1">
                <label>Adv ID :</label>
                  <input name="user_id" id="user_id" type="text" class="form-control" style="background-color:#FFF;" value="<?=$_REQUEST['user_id'];?>"></input>
                </div>


                <div class="col-md-2">
                <label>Adv Name :</label>
                  <input name="username" id="username" type="text" class="form-control" style="background-color:#FFF;" value="<?=$_REQUEST['username'];?>"></input>
                </div>                
                
                <div class="col-md-2">
                <label>Adv email :</label>
                  <input name="useremail" id="useremail" type="text" class="form-control" style="background-color:#FFF;" value="<?=$_REQUEST['useremail'];?>"></input>
                </div>                
                             
                <div class="col-md-2">
                <label>Adv Status :</label>
                  <select name="status" id="status" tabindex="-1" class="form-control" aria-hidden="true">
                      <option value="">Select Status</option>
                      <option value="Active" <?php if($_REQUEST['status'] == 'Active'){ echo "selected";}?> >ACTIVE</option>
                      <option value="Unverified" <?php if($_REQUEST['status'] == 'Unverified'){ echo "selected";}?> >UNVERIFIED</option>
                      <option value="Banned" <?php if($_REQUEST['status'] == 'Banned'){ echo "selected";}?> >BANNED</option>
                      <option value="Deleted" <?php if($_REQUEST['status'] == 'Deleted'){ echo "selected";}?> >DELETED</option>
                  </select>
                </div> 

                <div class="col-md-2 marg10">
                  <label>&nbsp; </label>
                  <button type="submit" name="dosubusr" class="btn btn-danger" style="margin: 0px 66px 0px;" id="submitautoclieckreportdata">Search</button>
                </div>
        </form>
                
        <div class="clearfix" style="margin-bottom:20px;"></div>
                </div>
              </div>

      </div>

    </div>

          <?
          $stat = $_REQUEST['stat'];
          if($stat!='Active' && $stat!='Banned'){ $stat='Active'; }
          ?>

          
              <!-- Custom Tabs (Pulled to the right) -->
              <div class="nav-tabs-custom">
<!--                 <ul class="nav nav-tabs pull-right">
                  <li <? if($stat=='Active'){ ?> class="active" <? } ?>><a href="users.php?stat=Active">Active users</a></li>
                  <li <? if($stat=='Banned'){ ?> class="active" <? } ?>><a href="users.php?stat=Banned">Banned users</a></li>
                  <li class="pull-left header"><i class="fa fa-th"></i> <? if($stat=='Active'){ echo 'Active users'; } if($stat=='Banned'){ echo 'Banned users'; } ?></li>
                </ul> -->
                <div class="tab-content">
          
          
          <div class="col-md-12 table-responsive" id=loader>
          <table id="websites" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th></th>
              <th>#ID</th>
              <th>Username</th>
              <th>Current Balance </th>
              <th>Transactions</th>
                    
              <th>Country</th>
              <th>IP</th>
              <th>Join Date</th>
              <th>Last online</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
            <tr>
            <td colspan=20 style="padding:0px;">

            <div style="position:relative;width:100%;height:50px;">
                      <div class="bulkbtn">
                        <span class="nm_text">Bulk Delete:</span>
                        <label class="switch">              
                          <input type="checkbox" class="switch_btn">
                          <span class="slider"></span>
                        </label>
                      </div>
              <div id="sndmenu" style="background:#fff;width:100%;padding:10px 0px;">
                <a id="b1" href="" data-toggle="modal" data-target=".bs-modal" class="btn btn-sm btn-default disabled" title="Information"><i class="fa fa-info-circle"></i> Details</a>
                <a id="b2" href="" data-toggle="modal" data-target=".bs-modal"  class="btn btn-sm btn-default disabled"><i class="fa fa-cogs"></i> Edit</a>
                      <a id="b7" href="javascript:void(0)" onclick="confirmDelete(event);" del_id="" class="btn btn-sm btn-danger disabled"><i class="fa fa-times"></i> Delete</a>
                <!--<a id="b3" href="" class="btn btn-sm btn-default disabled"><i class="fa fa-times"></i> Move $$$</a>-->
                <a id="b4" href="" class="btn btn-sm btn-warning pull-right disabled" style="margin-right:8px;"><i class="fa fa-times"></i> Ban</a>
                <a id="b5" href="" class="btn btn-sm btn-success pull-right disabled" style="margin-right:3px;"><i class="fa fa-check"></i> Activate</a>
                <a id="b6" href="javascript:void(0)" class="btn btn-sm btn-success pull-right disabled" style="margin-right:3px;"><i class="fa fa-check"></i> Resend Email</a>
              </div>
            </div>

            </td>
            </tr>
          </thead>
          <tbody>
            <? https://mydsp.yeesshh.com/_admz/create_campaigns.php
            while($row=mysql_fetch_array($a)){ $row_online = $row[online] != '1969-12-31' ? $row[online] : 'Not confirmed';
            echo '
                <tr>
                <td width=1%><input type="radio" id="dmn" name="dmn" value="'.$row[id].'|||'.$row[username].'" autocomplete="off"></td>
                <td width=1%>'.$row[id].'</td>
                <td><b>'.$row[username].'</b></td>
                <td>'.$row[money].'</td>
               
                        <td>'.$row[money].'</td>
                        <td><a target="_blank" href="/_admz/transactions.php?advertiser_filter='.$row[id].'">'.$row[user_id].'</a></td>
                         
                <td>'.getCountry($row[country]).'</td>
                <td>'.$row[ip].'</td>
                <td>'.$row[reg_date].'</td>
                <td>'.date("Y/m/d H:i",$row_online).'</td>
                <td>'.$row[status].'</td>
                <td><a target="_blank" href="/_admz/campaigns.php?advertiser='.$row[username].'">Campaigns</a></td>
                </tr>
                ';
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
    <script src="librarii/select2.min.js"></script>
    <link href="librarii/select2.css" rel="stylesheet" />
    <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.12/datatables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.12/js/dataTables.bootstrap.min.js"></script>
    <script src="librarii/moment.min.js" type="text/javascript"></script>
    <script src="plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script> 
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="../fnon.min.js"></script>
    <!-- Include a polyfill for ES6 Promises (optional) for IE11 -->
    <script src="https://cdn.jsdelivr.net/npm/promise-polyfill@8/dist/polyfill.js"></script>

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
        <? if($_REQUEST['search']!='') { ?>
          "search": {
        "search": "<?=$_REQUEST['search'];?>"
      },
        <? } ?>
          "bPaginate": true,
          "sPaginationType":"50",
          "iDisplayLength": 30,
          "bLengthChange": false,
          "bFilter": false,
        "stateSave": true,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aaSorting": [[1,'desc']],
          "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ],
          "deferRender": true,
          "processing": true,
          "serverSide": true,
          "ajax": "users_ssp.php"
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

    //hang on event of form with id=myuserform
    $("#myuserform").submit(function(e) {
        
      e.preventDefault();
      if(getCookie("PuTlogged") == ""){
        location = "/logout.php"
      }

    $( "#loader" ).html( '<div align=center><img style="margin:50px;" src=images/loading2.gif></div>' );
       
        var actionurl = "users_ssp.php";
         $.ajax({
                url: actionurl,
                type: 'post',
                data: $("#myuserform").serialize(),
                success: function(data) {
                           $( "#loader" ).html( data );
                 var table = $('#websites').dataTable({
                    "bPaginate": true,
                    "sPaginationType":"full_numbers",
                    "iDisplayLength": 30,
                    "bLengthChange": false,
                    "bFilter": false,
                    "stateSave": true,
                    "bSort": true,
                    "bInfo": true,
                    "bAutoWidth": false,
                    "aaSorting": [[1,'desc']],
                    "aoColumnDefs": [ { 'bSortable': false, 'aTargets': [ 0 ] } ],
                    "deferRender": true,
                  });
                  // var tableTools = new $.fn.dataTable.TableTools(table, { 'sSwfPath': 'librarii/copy_csv_xls.swf', 'aButtons':['copy','csv',{'sExtends':'xls', 'sFileName':'*.xls', 'sButtonText':'XLS'},'print'] });
                  // $(tableTools.fnContainer()).insertBefore('#websites_wrapper');
              // $('#websites').highchartTable();
                         },
                error: function() {
                           $( "#loader" ).html( '<div class="alert alert-danger" align=left><i class="clip-warning"></i> &nbsp; There was an error fetching users.</div>' );
                         }
            });

    });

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
  


function confirmDelete(e)
        { e.preventDefault();

          Swal.fire({
              title: 'Are you sure?',
              text: 'You want to delete this advertiser!',
              icon: 'warning',
              showCancelButton: 'true',
              confirmButtonText: 'Yes, delete it!',
              cancelButtonText: 'No, keep it'
            }).then((result) => {
              if (result.value) {
                Swal.fire(
                  'Deleted!',
                  'Advertiser is deleted.',
                  'success'
                );
              var vle = $('#b7').attr('del_id');
              location.href = "admin_actions.php?action=SOFTDELETE&table=users&field=status&value=Deleted&wfield=id&wvalue="+vle+"";
              } else if (result.dismiss === Swal.DismissReason.cancel) {
                Swal.fire(
                  'Cancelled',
                  'Advertiser is not deleted :)',
                  'error'
                )
              }
            });    
        }

    </script>

  
  <script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }

     $(document).on("click",".switch_btn", function(){
      if($(this).is(':checked')){
        $(".dmn_radio").hide();
        $(".dmn_check").show();        
        $('input[type="radio"]').prop('checked', false);
       $("#b1").addClass("disabled").prop("href",""); 
      $("#b2").addClass("disabled").prop("href","");
      $("#b3").addClass("disabled").prop("href","");
      $("#b4").addClass("disabled").prop("href","");
      $("#b5").addClass("disabled").prop("href","");
      $("#b6").addClass("disabled").prop("href","");
      $("#b7").addClass("disabled").prop("href","");

      }else{
        var radio_length = $('input[type="radio"]:checked').length;
        if(radio_length > 0){
          $('input[type="radio"]').prop('checked', false);
        }
        $(".dmn_check").hide();
         $(".dmn_radio").show();
         $('input[type="checkbox"]').prop('checked', false);
         $("#b7").addClass("disabled").prop("href","");
      } 
    });

    $(document).on("click",".dmn_radio",function(event){
      var checkLength = $('input[type="radio"]:checked').length;
      if(checkLength > 0){
        var vle = $(this).val();
        //alert(vle);
       /*var status = $(this).find("input[type=radio]").prop("checked", true).parents('tr').find('td').eq(9).text();*/
        var status = $(this).parent('td').parent('tr').find('td').eq(9).text();
        var lastonline = $(this).parent('td').parent('tr').find('td').eq(8).text();

        $("#b1").removeClass("disabled").prop("href","users_info.php?id="+vle+"");
        $("#b2").removeClass("disabled").prop("href","admin_edit.php?table=users&wfield=id&wvalue="+vle+"");
        $("#b3").removeClass("disabled").prop("href","modify_balance.php?id="+vle+"");
        $("#b4").removeClass("disabled").prop("href","users_deny.php?id="+vle+"");
        $("#b5").removeClass("disabled").prop("href","users_approve.php?id="+vle+"");

        if((status == 'Unverified') || (lastonline == 'Not confirmed')){
          $('#b6').removeClass('disabled');
        }else{
          $("#b6").addClass("disabled").prop("href","");
        } 
        
        $("#b7").removeClass("disabled");
        $("#b7").attr("del_id",vle);
      }
    });

    /* Resend email on click functionality */
    $(document).on('click','#b6', function(event){
      var checkLength = $('input[type="radio"]:checked').length;
      if(checkLength > 0){
        var vle = $('.dmn_radio').val();
        var status = $('.dmn_radio').parent('td').parent('tr').find('td').eq(9).text();
        var lastonline = $('.dmn_radio').parent('td').parent('tr').find('td').eq(8).text();
        if((status == 'Unverified') || (lastonline == 'Not confirmed')){

          $.ajax({
              url: "users_resend_email-test.php?id="+vle+"",
              type: "post",
              success: function (response) {
                  if(response == "Emailsent"){
                    Fnon.Hint.Success(
                              '<b> Sent !</b> Email sent successfully on registered mail', {
                                  position: 'center-top',
                                  animation: 'slide-left',
                                  spacing: '30px',
                              });
                  }else{
                     if(response == "Useralreadyverified"){
                      Fnon.Hint.Info(
                                '<b> Info !</b> User already verified', {
                                    position: 'center-top',
                                    animation: 'slide-left',
                                    spacing: '30px',
                                });
                    }
                  }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                console.log(textStatus, errorThrown);
                }
          });

        }else{

          $("#b6").addClass("disabled").prop("href","");
        } 
      }
      event.preventDefault();
    });

    $(document).on("click",".dmn_check",function(){
      var valuesArray = $('.dmn_check:checked').map(function() {return this.value;}).get().join(',');
      if(valuesArray != ""){
        var vle = valuesArray;
      $("#b7").removeClass("disabled");
      $("#b7").attr("del_id",vle);
      }else{
        $("#b7").addClass("disabled").prop("href","");
      }
    });

    $(document).on("click",".paginate_button", function(){
      $("#b1").addClass("disabled").prop("href",""); 
      $("#b2").addClass("disabled").prop("href","");
      $("#b3").addClass("disabled").prop("href","");
      $("#b4").addClass("disabled").prop("href","");
      $("#b5").addClass("disabled").prop("href","");
      $("#b6").addClass("disabled").prop("href","");
      $("#b7").addClass("disabled").prop("href","");

      if($(".switch_btn").is(':checked')){
        $(".switch_btn").trigger('click');

      }
    });
    </script>


    <script type="text/javascript">
        
        $(document).ready(function(){
           var clickStauts = $('#clickvalue').val();

    
           if(clickStauts){
              $('#submitautoclieckreportdata').trigger('submit');

           }
           


         });
         

    </script>


    <script type="text/javascript">
        
        $(document).ready(function(){
           var clickStauts = $('#clickvalueusername').val();

    
           if(clickStauts){
              $('#submitautoclieckreportdata').trigger('submit');

           }
           


         });
         

    </script>

     <script type="text/javascript">
        
       

        $( document ).ajaxComplete(function() {


       
          var clickStauts = $('#clickvalue').val();

          

          var clickvalueusername = $('#clickvalueusername').val();

          console.log(clickStauts);
          console.log(clickvalueusername);
            
          if(clickStauts){

            $("#b2").removeClass("disabled").prop("href","admin_edit.php?table=users&wfield=id&wvalue="+clickStauts+"");

            

            
          }
          if(addfs){

            $("#b2").removeClass("disabled").prop("href","admin_edit.php?table=users&wfield=username&wvalue="+clickvalueusername+"");

                    
          }

        


        });


      

    </script>

<script type="text/javascript">
  $(".close").on("click",function(){

    $(".toast").css("display","none")

});
</script>



    
<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>

  </body>
</html>
