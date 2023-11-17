<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
include_once '../api/classes/dbclass.php';
$dbclass = new DBClass();
$connection = $dbclass->getConnection();
require_once '../api/API_calls/functions.php';

// print_r($connection);exit;

$admin = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
$advertisers = mysql_query("SELECT * FROM `users` WHERE `usertype`='advertiser'");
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
$id = (int)$_REQUEST['id'];
$filter_search = htmlspecialchars(strip_tags($_REQUEST['filter_search']),ENT_QUOTES);
$filter_advertiser = (int)$_REQUEST['filter_advertiser'];
$filter_type = htmlspecialchars(strip_tags($_REQUEST['filter_type']),ENT_QUOTES);
$filter_status = htmlspecialchars(strip_tags($_REQUEST['filter_status']),ENT_QUOTES);
$filter_payment = htmlspecialchars(strip_tags($_REQUEST['filter_payment']),ENT_QUOTES);


$filterReturn = "?daterange=".$filter_daterange."&search=".$filter_search."&advertiser=".$filter_advertiser."&type=".$filter_type."&status=".$filter_status."&payment=".$filter_payment;


$filterReturnForm = "?id=".$id."&filter_daterange=".$filter_daterange."&filter_search=".$filter_search."&filter_advertiser=".$filter_advertiser."&filter_type=".$filter_type."&filter_status=".$filter_status."&filter_payment=".$filter_payment;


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
      <? require_once 'account_menu.php';  
          
          $data = mysql_query("SELECT * FROM transactions where id = ". mysql_real_escape_string($_REQUEST['id'])); 

          if(mysql_num_rows($data) > 0)
          {
              while($row = mysql_fetch_assoc($data)) {
                  $username = $row['username'];
                  $type = strtoupper($row['type']);
                  $amount = $row['amount'];
                  $payment_system = strtoupper($row['gateway']);
                  $date = $row['date'];
                  $status = strtoupper($row['status']);
                  $comments = $row['comments'];
                  $description = $row['description'];
                  $user_id = $row['user_id'];
                  $money_applied_date = $row['money_applied_date'];
              }
          }else{
              die("123");
          }
      ?>
      <div class="content-wrapper">
        <div class="container">
          <section class="content-header">
            <h1> Edit Transaction  <small>Complete the form below.</small> </h1>
          </section>
          <section class="content">
          <div class="row">
            <div class="col-md-12">
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Transaction details</h3>
                </div>
                <form action="edit_transactions_alfa.php<?php echo $filterReturnForm; ?>" method=post>
                <div class="box-body">
                <? 
                    if(isset($_POST['dosub']))
                    { 


                        $ad_id = 0;
                        $pref = $_SERVER['HTTP_REFERER'];


                        // if(!preg_match("/\/edit_transactions.php/i",$pref)){ die(); }   
                        $advertiser = htmlspecialchars($_REQUEST['advertiser'],ENT_QUOTES);
                        $advertiser = explode(':',$advertiser);
                        $status = strtoupper(htmlspecialchars($_REQUEST['status'],ENT_QUOTES));
                        $comments = htmlspecialchars($_REQUEST['comments'],ENT_QUOTES);
                            
                        if($status == ""){
                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Warning!</h4><p>Please select at least one value in the status section.</p></div>';
                        }else if($comments == ""){
                            echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Warning!</h4><p>Please enter something in comments section.</p></div>';
                        }else{
                            echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-check-square-o"></i> Success!</h4><p>You have successfully submitted your campaign for verification.</p></div>';
                            $transQuery = mysql_query("SELECT * FROM `transactions` where `id`=".mysql_real_escape_string($_REQUEST['id']));
                            $transResult = mysql_fetch_assoc($transQuery);
                            $oldStatus = $transResult[status];

                            $userInfo = mysql_query("SELECT `money` FROM users WHERE `id`=$user_id");
                            $getUserArr = mysql_fetch_assoc($userInfo);
                            $userMoney = $getUserArr['money'];

                            // if($money_applied_date == null){
                               if($status == 'APPROVED' && $oldStatus !=  'APPROVED'){

                                    // GET TRANSACTION DETAILS
                                    
                                    $gateway = $transResult[gateway];
                                    
                                    // get users money 
                                    
                                    
                                    $newMoney = $userMoney;

                                    $money_applied_date = date('Y-m-d H:i:s');

                                    if($type == 'CREDIT' ){
                                        // add money to Users.money
                                        $newMoney = $userMoney + $amount;

                                        $hubResult = checkCreateHubspotAccount($user_id,$gateway,$amount,$status);
                                    }else if($type == 'CHARGE'){
                                        // remove money to Users.money   
                                        $newMoney = $userMoney - $amount;
                                        $hubResult = checkCreateHubspotAccount($user_id,$gateway,$amount,$status);
                                    }else if($type == 'ADJUSTMENT'){           
                                        $newMoney = $userMoney + $amount;
                                        $hubResult = checkCreateHubspotAccount($user_id,$gateway,$amount,$status);
                                    }else{
                                        $money_applied_date = NULL;   
                                    }

                                  
                                    // update User Money 

                                    mysql_query("UPDATE `users` set `money`='$newMoney' where `id`=$user_id");

                                    mysql_query("UPDATE `transactions` set `status`='$status',`comments`='$comments', `money_applied_date`='$money_applied_date' where `id`=".mysql_real_escape_string($_REQUEST['id']));

                                }else if($oldStatus ==  'APPROVED' && $status !=  'APPROVED'){
                                    $newMoney = $userMoney - $amount;
                                    mysql_query("UPDATE `users` set `money`='$newMoney' where `id`=$user_id");
                                  
                                    mysql_query("UPDATE `transactions` set `status`='$status',`comments`='$comments' where `id`=".mysql_real_escape_string($_REQUEST['id']));
                                }else{
                                    mysql_query("UPDATE `transactions` set `status`='$status',`comments`='$comments' where `id`=".mysql_real_escape_string($_REQUEST['id']));
                                }
                            // }else{
                             
                            //     mysql_query("UPDATE `transactions` set `status`='$status',`comments`='$comments' where `id`=".mysql_real_escape_string($_REQUEST['id']));
                            // }
                        }

                        session_start();
                        $_SESSION['show-edit'] = "show";
                        header('location: transactions_alfa.php'.$filterReturn); exit();
                    }
                ?>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                            <label>Advertiser :</label>
                        </div>
                        <div class="col-md-5">
                            <select class="form-control" name="advertiser" id="advertiser" autocomplete=off disabled>
                            <?php while ($rowAds = mysql_fetch_assoc($advertisers)) { ?>
                                <option value="<? echo $rowAds[username].':'.$rowAds[id];?>" <? if($username == $rowAds[username]){ echo 'selected'; } ?>> <? echo $rowAds[username];?></option><? } ?>
                            </select>  
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                            <label>Date :</label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="date" class="form-control datepicker" placeholder="Select date" value="<?php echo $date ;?>" autocomplete=off readonly>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                            <label>Type :</label>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" name="type" id="type" autocomplete=off disabled>
                                <option value="">Select Type</option>
                                <option value="CREDIT" 
                                <? if($type == "CREDIT"){ echo 'selected'; }?> >CREDIT</option>
                                <option value="CHARGE" 
                                <? if($type == "CHARGE"){ echo 'selected'; }?> >CHARGE</option>
                                <option value="ADJUSTMENT" 
                                <? if($type == "ADJUSTMENT"){ echo 'selected'; }?> >ADJUSTMENT</option>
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
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                            <label>Payment System :</label>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" name="payment_system" id="payment_system" autocomplete=off disabled>
                                <option value="">Select Type</option>
                                <option value="MANUAL" 
                                <? if($payment_system == "MANUAL"){ echo 'selected'; }?> >MANUAL</option>
                                <option value="PAYPAL" <? if($payment_system == "PAYPAL"){ echo 'selected'; }?> >PAYPAL</option>
                                <option value="CREDITCARD" <? if($payment_system == "CREDITCARD"){ echo 'selected'; }?> >CREDITCARD</option>
                                <option value="BITPAY" <? if($payment_system == "BITPAY"){ echo 'selected'; }?> >BITPAY</option>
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
                                <input type="text" class="form-control" name="amount" id="amount" autocomplete="off" value="<?php echo $amount; ?>" onkeypress="return isNumberKey(event)" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                        <label style="line-height:16px;">Description :</label>
                        </div>
                        <div class="col-md-5">
                            <textarea style="width:100%" name="description" id="description" readonly><?php echo $description; ?></textarea>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-3 cmntext">
                        <label style="line-height:16px;">Comments :</label>
                        </div>
                        <div class="col-md-5">
                            <textarea style="width:100%" name="comments" id="comments"><?php echo $comments; ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="box-footer" align="right">
                    <button type="submit" name="dosub" class="btn btn-danger">Update</button>
                    <a href="/_admz/transactions.php<?php echo $filterReturn; ?> "><button type="button" class="btn btn-danger">Cancel</button></a>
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
        function isNumberKey(evt){
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if(charCode > 31 && (charCode < 48 || charCode > 57)){
                if(charCode != 46) return false;
            }
            return true;
        }
//        $(function(){
//            $( ".datepicker" ).datepicker({
//                dateFormat: "yy-mm-dd",
//                minDate: new Date()
//            });
//        });
    </script>    
    <div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content"></div>
        </div>
    </div>
  </body>
</html>
