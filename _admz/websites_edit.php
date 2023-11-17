<?
ob_start();
require_once 'config.php';

if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: logout.php'); die(); }
if($p[id]=='') { header('location: account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: logout.php'); die(); }
if($q[status]=='Banned') { header('location: logout.php'); die(); }

$id=(int)$_REQUEST['id'];

// print_r($id);exit;    

if($id<'1'){ die(); }

$publisher = mysql_fetch_assoc(mysql_query("SELECT * FROM `publishers` WHERE `id`='$id'  "));
$categoriesQuery = mysql_query("SELECT `id` , `publiser_categoryname` FROM `categories`");



$selcetedCategoriesQuery =  mysql_query("SELECT `category_id`  FROM `publisher_categories` WHERE `publiser_id` = '".$id."'  ");

$categoryarr = $allcategories = array();

while ($row =  mysql_fetch_assoc($selcetedCategoriesQuery) ) {
  $categoryarr[] = $row['category_id'];
}

$camp_sql_fetch = mysql_query("SELECT  count(id) AS count  FROM `publisher_categories` WHERE `publiser_id` = '$id'");
$campFetch =  mysql_fetch_object($camp_sql_fetch);


while ($row =  mysql_fetch_assoc($categoriesQuery) ) {
  $allcategories[] = $row['id'];
}
// print_r($allcategories);exit;

if($publisher[id]==''){ die(); }


if($publisher[created_at]!="0" &&  $campaign[end_date]!="0"){
    $publisher[created_at] = date( "Y/m/d", strtotime( $publisher[created_at] ) );
}

?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Edit publisher - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
  <link rel="icon" type="image/png" href="images/favicon.png">
  <link href="plugins/select2/select2.css" rel="stylesheet" />
  <link href="plugins/select2/select2-bootstrap.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <link href="css/select2.css" rel="stylesheet"/>
    <link href="css/default.css" rel="stylesheet"/>
    <link rel="stylesheet" href="checkbox.css"/>
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  <!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-97850161-1');
</script>    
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
              Edit publisher
              <small>Modify publisher details.</small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <div class="row">
          
            
          <div class="col-md-12">
      
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i>Publisher details </h3>
                </div>
                <form action="websites_edit.php?id=<?=$id;?>" method=post>
                <div class="box-body">
                <?
                if(isset($_POST['dosub'])){
                $pref = $_SERVER['HTTP_REFERER'];
                // if(!preg_match("/yeesshh.com\/websites_edit.php/i",$pref)){ die(); }
              
                $publisherfeedname = htmlspecialchars($_REQUEST['publisherfeedname'],ENT_QUOTES); 
                $ca = htmlspecialchars($_REQUEST['ca'],ENT_QUOTES);

                
                if($publisherfeedname=='') {
                  echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                  <h4><i class="fa fa-warning"></i> Warning!</h4>
                  <p>Enter Publisher feed name.</p>
                  </div>';
                } elseif($_POST['category']=='') {
                  echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                  <h4><i class="fa fa-warning"></i> Warning!</h4>
                  <p>Please select atleast one category.</p>
                  </div>';
                } else{
                    session_start();
                  $_SESSION['message'] = "You have successfully modified this publisher."; 

                                        $time = time();


   

                  $updateQuery = "INSERT INTO `publisher_categories`( `publiser_id`, `category_id`) VALUES ";
                  // print_r($campFetch);exit;
                 
                      
                      $deleteQuery =  mysql_query("DELETE  FROM `publisher_categories` WHERE `publiser_id` = '$id'");
                      
                      $categorypre = $_POST['category']; 
                      $updated =  '';
                      if($categorypre != $categoryarr){
                       $updated = ",`is_updated` = 1 ";
                      }
                     
                      foreach($categorypre as $key =>$categoryafter){ 
                        $updateQuery .= "('$id' , '$categoryafter')";
                        reset($categorypre);
                        end($categorypre);
                        if ($key != key($categorypre)){
                          $updateQuery .= ",";
                        }
                      }
                   
               
                   mysql_query($updateQuery);

                $camp_sql = "UPDATE `publishers` SET `publisherfeedname`='$publisherfeedname' $updated WHERE `id`='$id'";
                // echo "$camp_sql";exit;
                mysql_query($camp_sql);

                 $categoryarr = $_POST['category']; 
                
                  $publisher = mysql_fetch_assoc(mysql_query("SELECT * FROM `publishers` WHERE `id`='$id'"));
                  if($publisher[id]==''){ die(); }
                 
                  header('location: websites.php');
                  exit;

               }

                  

                }  
              ?>
                 
                    <div class="row form-group">
                        <div class="col-md-3" align=right>
                          <label>publishername :</label>
                        </div>
                        <div class="col-md-5">
                          <?=htmlspecialchars_decode($publisher[publishername],ENT_QUOTES);?>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3" align=right>
                          <label>adx publisher feed id display :</label>
                        </div>
                        <div class="col-md-5">
                          <?=htmlspecialchars_decode($publisher[adxpublisherfeedid_display],ENT_QUOTES);?>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3" align=right>
                          <label>ad exchange name :</label>
                        </div>
                        <div class="col-md-5">
                          <?=htmlspecialchars_decode($publisher[adexchange_name],ENT_QUOTES);?>
                        </div>
                    </div>
               
                
                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>Publisher feed name :</label>
                </div>
                <div class="col-md-5">
                  <input type="text" class="form-control" name="publisherfeedname"  value="<?=$publisher[publisherfeedname];?>" autocomplete="off">
                </div>
                </div>


                <div class="row form-group">
                <div class="col-md-3" align=right>
                  <label>Advertising categories allowed :</label>
                </div>
                <div class="col-md-8">
                  
                    
                  <div id="cas" >
                    <div class="clearfix" style="margin-bottom:5px;"></div>
                    <select name="category[]" id="category" multiple autocomplete=off>
                      <?
                       
                      //$categoriesQuery = mysql_query("SELECT `id` , `publiser_categoryname` FROM `categories`");
                       $pubid = @$_REQUEST['id']; 
                       $categoriesQuery = mysql_query("SELECT * FROM publisher_categories as publisher_categories INNER JOIN categories ON publisher_categories.category_id = categories.id  WHERE publisher_categories.publiser_id = ".$pubid." GROUP BY publisher_categories.category_id");
                        $checkdatabasecat = array();
                        $chwckcat = $row = mysql_num_rows($categoriesQuery);
                        while ( $row = mysql_fetch_assoc($categoriesQuery)) { 

                          $checkdatabasecat[] = $row[id]; 

                        }


                        if($chwckcat > 0){

                       $allcategoriesQuery1 = mysql_query("SELECT `id` , `publiser_categoryname` FROM `categories`");  

                        while ( $row = mysql_fetch_assoc($allcategoriesQuery1)) { ?>
                       <option value='<? echo $row[id]; ?>' <? if(in_array($row['id'],$checkdatabasecat) || $campFetch->count == 0){ echo 'selected'; } ?>><? echo $row['publiser_categoryname']; ?></option> 
                      
                      <?  } 
                        }else{ 

                        $categoriesQuery1 = mysql_query("SELECT `id` , `publiser_categoryname` FROM `categories`");
                         while ( $row = mysql_fetch_assoc($categoriesQuery1)) { ?>
                       <option value='<? echo $row[id]; ?>'><? echo $row['publiser_categoryname']; ?></option>
                      <?  } 
                    }
                       ?>                       
  
                   </select>
                  </div>
                </div>
              </div>

                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>adexchangeid :</label>
                </div>
                <div class="col-md-5">
                  <?=htmlspecialchars_decode($publisher[adexchangeid],ENT_QUOTES);?>
                </div>
                </div>

                 <div class="row form-group">
                    <div class="col-md-3" align=right>
                      <label>adxpublisherid :</label>
                    </div>
                    <div class="col-md-5">
                      <?=htmlspecialchars_decode($publisher[adxpublisherid],ENT_QUOTES);?>
                    </div>
                </div>


                 <div class="row form-group">
                    <div class="col-md-3" align=right>
                      <label>adxpublisherfeedid :</label>
                    </div>
                    <div class="col-md-5">
                      <?=htmlspecialchars_decode($publisher[adxpublisherfeedid],ENT_QUOTES);?>
                    </div>
                </div>

                 <div class="row form-group">
                    <div class="col-md-3" align=right>
                      <label> adxpublisherfeedsubid :</label>
                    </div>
                    <div class="col-md-5">
                      <?=htmlspecialchars_decode($publisher[ adxpublisherfeedsubid],ENT_QUOTES);?>
                    </div>
                </div>

                 <div class="row form-group">
                    <div class="col-md-3" align=right>
                      <label>adxpublisherfeedrevshre :</label>
                    </div>
                    <div class="col-md-5">
                      <?=htmlspecialchars_decode($publisher[adxpublisherfeedrevshre],ENT_QUOTES);?>
                    </div>
                </div>

                 <div class="row form-group">
                    <div class="col-md-3" align=right>
                      <label>complancelevel :</label>
                    </div>
                    <div class="col-md-5">
                      <?=htmlspecialchars_decode($publisher[complancelevel],ENT_QUOTES);?>
                    </div>
                </div>

                <div class="row form-group">
                    <div class="col-md-3" align=right>
                      <label>allowadult :</label>
                    </div>
                    <div class="col-md-5">
                      <?=htmlspecialchars_decode($publisher[allowadult],ENT_QUOTES);?>
                    </div>
                </div>

                <div class="row form-group">
                    <div class="col-md-3" align=right>
                      <label>revshare :</label>
                    </div>
                    <div class="col-md-5">
                      <?=htmlspecialchars_decode($publisher[revshare],ENT_QUOTES);?>
                    </div>
                </div>
                
                <div class="row form-group">
                    <div class="col-md-3" align=right>
                      <label>status :</label>
                    </div>
                    <div class="col-md-5">
                      <?=htmlspecialchars_decode($publisher[status],ENT_QUOTES);?>
                    </div>
                </div>
                
                
                
        </div>
        <div class="box-footer" align=right>
        
          <button type="submit" name="dosub" class="btn btn-danger">Save changes</button>
        </div>
        </form>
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
  <script src="plugins/select2/select2.min.js"></script>
    <script src="plugins/autosize/jquery.autosize.js"></script>
  <script src="plugins/iCheck/icheck.min.js" type="text/javascript"></script>
  <link href="plugins/iCheck/all.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <link rel="stylesheet" href="css/common.min.css" />
    <link rel="stylesheet" href="css/default.min.css" />
    <link rel="stylesheet" href="css/default.mobile.min.css" />
    <script src="js/all.min.js"></script>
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

        
        
  </script>
  <script>
    function lscript(url){
        document.getElementById("imgscript").src=url;
    }
    
    
    function incrminbid(amount){
        //we are not changing bid with targetings
        /*        
      amount = parseFloat(amount);
      var current = document.getElementById('minbid').value;
      current = parseFloat(current);
      var fbid = amount + current;
      document.getElementById('minbid').value=parseFloat(fbid).toFixed(2);
        */
    }
    
    function decrminbid(amount){
        //we are not changing bid with targetings
        /*        
      amount = parseFloat(amount);
      var current = document.getElementById('minbid').value;
      current = parseFloat(current);
      var fbid = current - amount;
      document.getElementById('minbid').value=parseFloat(fbid).toFixed(2);
        */
    }

    function onChange(arg) {
        document.getElementById('mobilecarrier').value=this.selectedKeyNames().join("; ");
    }    

        function onClick(e) {
            var grid = $("#mobilecarrier_view").data("kendoGrid");
            var row = $(e.target).closest("tr");
            var dataItem = grid.dataItem(row);
          
            var arrayPosition = selectedMobileCarriers.indexOf(dataItem.id);

            if(row.hasClass("k-state-selected")){
                console.log("Deselecting");
                //we are removing a selection and we will need to remove it from the array also
                if (arrayPosition != -1) {
                    selectedMobileCarriers.splice(arrayPosition, 1);
                }
            }else{
                //a new selection so we need to add this id into the array
                if (arrayPosition == -1) {
                    selectedMobileCarriers.push(dataItem.ProductID);
                }
            }

            //updating the hidden field with the last value of the array
            document.getElementById('mobilecarrier').value= selectedMobileCarriers;
        };

        function onClickAll(e) {

            e = window.event; 
            var checked = $(e.target).context.checked; //detecting whether we have checked all or not

            // Get reference to Grid object
            var grid = $("#mobilecarrier_view").data("kendoGrid");

            grid.tbody.find("tr").each(function() { //looping each visible row
                var $this = $(this);

                var row = $this.closest("tr");
                var dataItem = grid.dataItem(row);
                var arrayPosition = selectedMobileCarriers.indexOf(dataItem.ProductID);

                if (arrayPosition != -1) {
                    //the ID exists in the array
                    if(checked === false){
                        //the user has selected to remove all selections, we proceed to remove this id from the array
                        selectedMobileCarriers.splice(arrayPosition, 1);    
                    }
                }else{
                    //the ID does no exist in the array, this is the first time it's being selected
                    if(checked === true){
                        //the user has select to add all selections, we proceed to add this id into the array
                        selectedMobileCarriers.push(dataItem.ProductID);
                    }
                }

            });

            //updating the hidden field with the last value of the array
            document.getElementById('mobilecarrier').value= selectedMobileCarriers;


        };

    
       $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
          checkboxClass: 'icheckbox_minimal-red',
          radioClass: 'iradio_minimal-red'
        });

        $(function() {

          $("#category").select2();

             $("#category").on('select2:open', function(e) {

              console.log('I AM TESTING');




             });           



           if($('#blacklisting:checked').val() == 0){
            $('#blacklistingNumber').hide();
            // $('#blacklistingNumber').addClass('disabledDiv');
            $('#blacklisting_value').val('');
        }else{
            $('#blacklistingNumber').show();
            // $('#blacklistingNumber').removeClass('disabledDiv');
        }
          $('input[name="startend"]').daterangepicker({
                "autoUpdateInput": false,
                "locale": { 
                    "format": "YYYY/MM/DD",
                    "cancelLabel": 'Clear'
                },
                //"minDate": "<?=date('Y/m/d');?>",
                //startDate: "2019/04/01", 
                //endDate: "2019/04/10"
            });

          $('input[name="startend"]').on('apply.daterangepicker', function(ev, picker) {
              $(this).val(picker.startDate.format('YYYY/MM/DD') + ' - ' + picker.endDate.format('YYYY/MM/DD'));
          });

          $('input[name="startend"]').on('cancel.daterangepicker', function(ev, picker) {
              $(this).val('');
          });

          
        }); 


        $('#devicetype').change(function(){ // when one changes
            $("#devicebrand").prop("disabled", false);
            $("#dball").attr("disabled", false);
            $("#dbselected").attr("disabled", false);
        })

        //prefilling array containging all current selected carriers
        var selectedMobileCarriers = [<?php echo str_replace(";",",",$campaign[mobilecarrier])?>];


        $(document).ready(function () {
            $("#mobilecarrier_view").kendoGrid({
                dataSource: {
                    pageSize: 10,
                    transport: {
                        read:  {
                            url: "https://www.popeyeads.net/services/carrier_data.php",
                            dataType: "jsonp"
                        }
                    },
                    schema: {
                        model: {
                            fields: {
                                        ProductID: { type: "number" },
                                        Country: { type: "string" },
                                        Carrier: { type: "string" }
                                      
                                      }
                        }
                    }
                },
                pageable: true,
                dataBound: function(e) {
                    var grid = this;
                    var rows = grid.items();

                    $(rows).each(function(e) {
                        var row = this;
                        var dataItem = grid.dataItem(row);

                        if (selectedMobileCarriers.indexOf(dataItem.id) != -1) {
                            grid.select(row);
                        }

                    });
                    
                },                
                scrollable: false,
                persistSelection: true,
                sortable: true,
                change: onChange,

               columns: [
                    { selectable: true, width: "50px" },
                    { field:"Country", title: "Country" },
                    { field: "Carrier"}]

            });

            $('#filter').on('input', function (e) {
                var grid = $('#mobilecarrier_view').data('kendoGrid');
                var columns = grid.columns;

                var filter = { logic: 'or', filters: [] };
                columns.forEach(function (x) {
                  if (x.field) {
                    var type = grid.dataSource.options.schema.model.fields[x.field].type;
                    if (type == 'string') {
                      filter.filters.push({
                        field: x.field,
                        operator: 'contains',
                        value: e.target.value
                      })
                    }
                    else if (type == 'number') {
                      if (isNumeric(e.target.value)) {
                        filter.filters.push({
                          field: x.field,
                          operator: 'eq',
                          value: e.target.value
                        });
                      }    

                    } else if (type == 'date') {
                      var data = grid.dataSource.data();
                      for (var i=0;i<data.length ; i++){
                        var dateStr = kendo.format(x.format, data[i][x.field]); 
                        // change to includes() if you wish to filter that way https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/String/includes
                        if(dateStr.startsWith(e.target.value)){ 
                          filter.filters.push({
                            field: x.field,
                            operator:'eq',
                            value: data[i][x.field]
                          })
                        }
                      }
                    } else if (type == 'boolean' && getBoolean(e.target.value) !== null) {
                      var bool = getBoolean(e.target.value);
                      filter.filters.push({
                        field: x.field,
                        operator: 'eq',
                        value: bool
                      });
                    }               
                  }
                });
                grid.dataSource.filter(filter);
          });            

            var grid = $("#mobilecarrier_view").data("kendoGrid");

            grid.thead.on("click", ".k-checkbox", onClickAll);
            grid.tbody.on("click", ".k-checkbox", onClick);
            document.getElementById('mobilecarrier').value='<?php echo $campaign[mobilecarrier];?>';

        });



    </script>

  </body>
</html>
