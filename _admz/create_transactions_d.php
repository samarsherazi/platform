<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
require_once '../api/API_calls/functions.php';
include_once '../api/classes/dbclass.php';

$admin = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
$advertisers = mysql_query("SELECT * FROM `users` WHERE `usertype`='advertiser' ORDER By `username` ASC");
if($admin[id]=='') { header('location: ../logout.php'); die(); }
//if($q[username]!='tgves' && $q[username]!='t.bogdan') { header('location: ../logout.php'); die(); }
if($admin[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$admin[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($admin[status]=='Banned') { header('location: ../logout.php'); die(); }
$pubs_sql = "SELECT * FROM `publishers` WHERE `status`='active' ";
$stdate = date("Ymd");
$dlimit1 = "checked";
$blacklistingNo = "checked";

 $filter_daterange = $_REQUEST['filter_daterange'];
$filter_search = htmlspecialchars(strip_tags($_REQUEST['filter_search']),ENT_QUOTES);
$filter_advertiser = (int)$_REQUEST['filter_advertiser'];
$filter_type = htmlspecialchars(strip_tags($_REQUEST['filter_type']),ENT_QUOTES);
$filter_status = htmlspecialchars(strip_tags($_REQUEST['filter_status']),ENT_QUOTES);
$filter_payment = htmlspecialchars(strip_tags($_REQUEST['filter_payment']),ENT_QUOTES);


$filterReturn = "?daterange=".$filter_daterange."&search=".$filter_search."&advertiser=".$filter_advertiser."&type=".$filter_type."&status=".$filter_status."&payment=".$filter_payment;


$filterReturnForm = "?filter_daterange=".$filter_daterange."&filter_search=".$filter_search."&filter_advertiser=".$filter_advertiser."&filter_type=".$filter_type."&filter_status=".$filter_status."&filter_payment=".$filter_payment;

ob_start();
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
      <title>Transactions - myDSP</title>
      <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
      <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
      <link href="librarii/font-awesome.min.css" rel="stylesheet" type="text/css" />
      <link href="librarii/ionicons.min.css" rel="stylesheet" type="text/css" />
      <link href="../dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
      <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	    <link rel="icon" type="image/png" href="images/favicon.png">
      <link href="../plugins/select2/select2.css" rel="stylesheet" />
      <link href="../plugins/select2/select2-bootstrap.css" rel="stylesheet" />
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
      <link href="../css/select2.css" rel="stylesheet"/>
      <link href="../css/default.css" rel="stylesheet"/>
      <link rel="stylesheet" href="../checkbox.css"/>
    <style>
      .is-fixed { position:fixed; margin-top:-190px; z-index:1000;background:#fff; }
      .labelcls { font-weight:400; padding:7px; margin:-7px; display:block; }
      .selected { background:#E2ECF3; }
      .content-wrapper{padding-top: 100px!important;}
      #ui-datepicker-div{ z-index:2 !important; }
    </style>
  </head>
  <body class="skin-red-light layout-top-nav fixed">
  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">
      <? require_once 'account_menu.php'; ?>       
      <div class="content-wrapper">
        <div class="container">
          <section class="content-header">
            <h1> New Transaction  <small>Complete the form below.</small> </h1>
          </section>
          <section class="content">
          <div class="row">
            <div class="col-md-12">
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Transaction details</h3>
                </div>
                <form action="create_transactions.php<?php echo $filterReturnForm; ?>>" method=post>
                <div class="box-body">
                <?php
                    $advertiser_create = htmlspecialchars($_REQUEST['advertiser_create'],ENT_QUOTES);

                 /*   echo $_SERVER['HTTP_REFERER'];  
                    var_dump( isset($_POST['dosub'])); */ 
                    
                     if(isset($_POST['dosub'])){ $pref = $_SERVER['HTTP_REFERER'];
                     // if(!preg_match("/\/create_transactions.php/i",$pref)){ die(); } 
                        $ad_id = 0;                     
                        $advertiser = htmlspecialchars($_REQUEST['advertiser'],ENT_QUOTES);
                        $advertiser = explode(':',$advertiser);
                        $date = htmlspecialchars($_REQUEST['date'],ENT_QUOTES);
                        $type = strtoupper(htmlspecialchars($_REQUEST['type'],ENT_QUOTES));
                        $status = strtoupper(htmlspecialchars($_REQUEST['status'],ENT_QUOTES));
                        $payment_system = strtoupper(htmlspecialchars($_REQUEST['payment_system'],ENT_QUOTES));
                        $amount = htmlspecialchars($_REQUEST['amount'],ENT_QUOTES);
                        $description = htmlspecialchars($_REQUEST['description'],ENT_QUOTES);
                        $comments = htmlspecialchars($_REQUEST['comments'],ENT_QUOTES);

                        if($advertiser[0] == ""){
                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Warning!</h4><p>Please select at least one value in advertiser section.</p></div>';
                        }else if($date == ""){
                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Warning!</h4><p>Please enter something in date section.</p></div>';
                        }else if($type == ""){
                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Warning!</h4><p>Please select at least one value in the type section.</p></div>';
                        }else if($status == ""){
                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Warning!</h4><p>Please select at least one value in the status section.</p></div>';
                        }else if($payment_system == ""){
                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Warning!</h4><p>Please select at least one value in the payment system section.</p></div>';
                        }else if($amount == ""){
                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Warning!</h4><p>Please enter vales in amount section.</p></div>';
                        }else if($comments == ""){
                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Warning!</h4><p>Please enter something in comments section.</p></div>';
                        }else{
                             //=========   create hubspot deal========//
                            $dealAmount = $amount;
                            if($status == 'APPROVED'){
                                // get users money 
                                $userInfo = mysql_query("SELECT `money` FROM users WHERE `id`=$advertiser[1]");
                                $getUserArr = mysql_fetch_assoc($userInfo);
                                $userMoney = $getUserArr['money'];
                                $newMoney = $userMoney;

                                $money_applied_date = date('Y-m-d H:i:s');

                                if($type == 'CREDIT'){
                                    // add money to Users.money
                                    $newMoney = $userMoney + $amount;
                                }else if($type == 'CHARGE'){
                                    $dealAmount = "-".$amount;
                                    // remove money to Users.money   
                                    $newMoney = $userMoney - $amount;
                                }else if($type == 'ADJUSTMENT'){                      
                                    $newMoney = $userMoney + $amount; 
                                }else{
                                    $money_applied_date = NULL;   
                                }

                                // update User Money 

                                mysql_query("UPDATE `users` set `money`='$newMoney' where `id`=$advertiser[1]");

                                mysql_query("INSERT INTO `transactions` (`user_id`, `username`, `date`, `type`, `status`, `gateway`, `amount`, `description`, `comments`, `money_applied_date`) VALUES ('$advertiser[1]', '$advertiser[0]', '$date', '$type', '$status', '$payment_system', '$amount', '$description', '$comments', '$money_applied_date')");

                            }else{
                                mysql_query("INSERT INTO `transactions` (`user_id`, `username`, `date`, `type`, `status`, `gateway`, `amount`, `description`, `comments`) VALUES ('$advertiser[1]', '$advertiser[0]', '$date', '$type', '$status', '$payment_system', '$amount', '$description', '$comments')");
                            }

                           

                            $dbclass = new DBClass();
                            $connection = $dbclass->getConnection();

                            // status change // 
                            if($status == "FAILED"){
                                $status = "LOST";
                            }

                            if($status == "NEW"){
                                $status = "PENDING";
                            }

                            checkCreateHubspotAccount($advertiser[1],$payment_system,$dealAmount,$status);
                            session_start();
                            $_SESSION['show'] = "show";


                           
                    
                            header('location: transactions.php'.$filterReturn); exit();
                        }                        
                    }

                    $advertiser_create = htmlspecialchars($_REQUEST['advertiser_create'],ENT_QUOTES);
                    if(isset($advertiser[0])){
                        unset($advertiser_create);
                    }   


                    $advertiser_search_value = htmlspecialchars($_REQUEST['filter_search'],ENT_QUOTES);

                    $userInfo2 = mysql_query("SELECT `id` FROM users WHERE `email`='$advertiser_search_value'");
                    $getUserArr2 = mysql_fetch_assoc($userInfo2);
                    $advertiser_search = $getUserArr2['id'];
                    

                    if(isset($advertiser[0])){
                        unset($advertiser_search);
                    }   

                    // print_r($advertiser_search);exit; 

                ?>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                            <label>Advertiser :</label>
                        </div>
                        <div class="col-md-5">
                            <select class="select2 form-control" name="advertiser" id="advertiser" autocomplete=off>
                            <?php while ($rowAds = mysql_fetch_assoc($advertisers)) { ?>
                                <option value="<? echo $rowAds[username].':'.$rowAds[id];?>" <? if((isset($advertiser[0]) && $advertiser[0] == $rowAds[username]) || (isset($advertiser_create) && $rowAds[id] == $advertiser_create) || (isset($advertiser_search) && $rowAds[id] == $advertiser_search)){ echo 'selected'; } ?>> <? echo $rowAds[username]. '( '.$rowAds[id].' )';?></option><? } ?>
                            </select>  
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                            <label>Date :</label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="date" class="form-control datepicker" placeholder="Select date" value="<?=htmlspecialchars($_REQUEST['date'],ENT_QUOTES);?>" autocomplete=off>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                            <label>Type :</label>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" name="type" id="type" autocomplete=off>
                                <option value="">Select Type</option>
                                <option value="CREDIT" 
                                <? if(htmlspecialchars($_REQUEST['type'],ENT_QUOTES) == "CREDIT"){ echo 'selected'; }?> >CREDIT</option>
                                <option value="CHARGE" 
                                <? if(htmlspecialchars($_REQUEST['type'],ENT_QUOTES) == "CHARGE"){ echo 'selected'; }?> >CHARGE</option>
                                <option value="ADJUSTMENT" 
                                <? if(htmlspecialchars($_REQUEST['type'],ENT_QUOTES) == "ADJUSTMENT"){ echo 'selected'; }?> >ADJUSTMENT</option>
                            </select>  
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                            <label>Status :</label>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" name="status" id="status" autocomplete=off>
                                <option value="">Select Type</option>
                                <option value="NEW" 
                                <? if(htmlspecialchars($_REQUEST['status'],ENT_QUOTES) == "NEW"){ echo 'selected'; }?> >NEW</option>
                                <option value="APPROVED" 
                                <? if(htmlspecialchars($_REQUEST['status'],ENT_QUOTES) == "APPROVED"){ echo 'selected'; }?> >APPROVED</option>
                                <option value="DECLINED" 
                                <? if(htmlspecialchars($_REQUEST['status'],ENT_QUOTES) == "DECLINED"){ echo 'selected'; }?> >DECLINED</option>
                                <option value="FAILED" 
                                <? if(htmlspecialchars($_REQUEST['status'],ENT_QUOTES) == "FAILED"){ echo 'selected'; }?> >FAILED</option>
                                <option value="PENDING" 
                                <? if(htmlspecialchars($_REQUEST['status'],ENT_QUOTES) == "PENDING"){ echo 'selected'; }?> >PENDING</option>
                            </select>  
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                            <label>Payment System:</label>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" name="payment_system" id="payment_system" autocomplete=off>
                                <option value="">Select Type</option>
                                <option value="MANUAL" 
                                <? if(htmlspecialchars($_REQUEST['payment_system'],ENT_QUOTES) == "MANUAL"){ echo 'selected'; }?> >MANUAL</option>
                                <option value="PAYPAL" <? if(htmlspecialchars($_REQUEST['payment_system'],ENT_QUOTES) == "PAYPAL"){ echo 'selected'; }?> >PAYPAL</option>
                                <option value="CREDITCARD" <? if(htmlspecialchars($_REQUEST['payment_system'],ENT_QUOTES) == "CREDITCARD"){ echo 'selected'; }?> >CREDITCARD</option>
                                <option value="BITPAY" <? if(htmlspecialchars($_REQUEST['payment_system'],ENT_QUOTES) == "BITPAY"){ echo 'selected'; }?> >BITPAY</option>
                            </select>  
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                            <label style="line-height:16px;">Amount :</label>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-addon">$</span>
                                <input type="number" class="form-control" name="amount" id="amount" step="any" autocomplete="off" value="<?=htmlspecialchars($_REQUEST['amount'],ENT_QUOTES);?>" pattern="^\d*(\.\d{0,2})?$" onkeypress="return isNumberKey(event)">
                            </div>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                        <label style="line-height:16px;">Description :</label>
                        </div>
                        <div class="col-md-5">
                            <textarea style="width:100%" name="description" id="description"><?=htmlspecialchars($_REQUEST['description'],ENT_QUOTES);?></textarea>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                        <label style="line-height:16px;">Comments :</label>
                        </div>
                        <div class="col-md-5">
                            <textarea style="width:100%" name="comments" id="comments"><?=htmlspecialchars($_REQUEST['comments'],ENT_QUOTES);?></textarea>
                        </div>
                    </div>
                </div>
                <div class="box-footer" align="right">
                    <button type="submit" name="dosub" class="btn btn-danger">Submit</button>
                   

                    <a href="/_admz/transactions.php<?php echo $filterReturn;?>"><button type="button" class="btn btn-danger">Cancel</button></a>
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

    <script src="../plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="../bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="../plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <script src='../plugins/fastclick/fastclick.min.js'></script>
    <script src="../dist/js/app.min.js" type="text/javascript"></script>   
    <script src="../plugins/select2/select2.min.js"></script>
    <script src="../plugins/autosize/jquery.autosize.js"></script>
    <script src="../plugins/iCheck/icheck.min.js" type="text/javascript"></script>
    <link href="../plugins/iCheck/all.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        
    <link rel="stylesheet" href="../css/common.min.css" />
    <link rel="stylesheet" href="../css/default.min.css" />
    <link rel="stylesheet" href="../css/default.mobile.min.css" />
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="../js/all.min.js"></script>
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
        $(document).ready(function(){

             $("#advertiser").select2();


            $("#type").change(function(){
                $("#amount").val('');
                if($(this).val() == 'ADJUSTMENT'){
                    $("#amount").removeAttr('onkeypress');    
                }else{
                    $("#amount").attr('onkeypress', 'return isNumberKey(event)');
                }
            });
        });
        function isNumberKey(evt){
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if(charCode > 31 && (charCode < 48 || charCode > 57)){
                if(charCode != 46) return false;
            }
            return true;
        }
        $(function(){
            $( ".datepicker" ).datepicker({
                dateFormat: "yy-mm-dd",
                minDate: new Date()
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
