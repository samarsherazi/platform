<?
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ die(); }
if($_COOKIE['PuTlogged']==''){ die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { die(); }
if($p[id]=='') { die(); }
//if($_SERVER['REMOTE_ADDR']!=$q[ip]) { die(); }
if($q[status]=='Banned') { die(); }

$id = (int)$_REQUEST['id'];
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `transactions` WHERE `id`='$id' AND `username`='$user'"));
if($f[type]=='') { die(); }


if($f[type]=='Deposit'){
?>


              <div class="box box-default" style="border-top:3px solid #fff;">
                <div class="box-header with-border" style="padding:20px;background:#f6f6f6;border-bottom:1px solid #ccc;">
                  <h3 class="box-title"><b><i class="fa fa-globe"></i> Payment invoice #00<?=substr($f[type],0,1);?>0<?=$f[id];?></b></h3>
                </div><!-- /.box-header -->
                <div class="box-body" style="padding:20px;">

				<div class="row">
				<div class="col-md-4">
				<i>From :</i><br>
				<b>Yeesshh Ltd.</b><br>
        8-9 Marino Mart, Fairview Clontarf,<br> 
        Dublin 3, D03P590, Ireland
				</div>
				
				<div class="col-md-4">
				<i>To :</i><br>
				<b><?=$p[f_name];?> <?=$p[l_name];?> ( <?=$q[username];?> )</b><br>
				<?=$p[address];?><br><?=$p[city];?>, <?=$p[zip];?>, <?=$p[state];?><br><?=$p[country];?><br>
				</div>
				
				<div class="col-md-4">
				<b>Invoice #00<?=substr($f[type],0,1);?>0<?=$f[id];?></b><br><br>
				<b>Date :</b> <?=date("M d, Y - h:i A",$f[date]);?><br>
				</div>

				</div>
				<div class="clearfix" style="margin-top:20px;"></div>
          <!-- Table row -->
          <div class="row">
            <div class="col-md-12 table-responsive">
              <table class="table table-bordered">
              <thead>
              <tr>
              	<th>Qty</th>
              	<th>Service</th>
              	<th>PayPal Email</th>
              	<th>Subtotal</th>
              </tr>
              </thead>
                <tbody>
                  <tr>
                    <td nowrap>1</td>
                    <td>PopUnder<b>TOTAL</b> Account Funding</td>
                    <td><?=$f[paypal];?></td>
                    <td>$<?=$f[amount];?> USD</td>
                  </tr>
                </tbody>
              </table>
            </div><!-- /.col -->
          </div><!-- /.row -->
          
          


        <div class="row">
          <!-- accepted payments column -->
          <div class="col-xs-6">
            <p class="lead">Payment Method:</p>
            <img src="dist/img/credit/visa.png" alt="Visa"/>
            <img src="dist/img/credit/mastercard.png" alt="Mastercard"/>
            <img src="dist/img/credit/american-express.png" alt="American Express"/>
            <img src="dist/img/credit/paypal2.png" alt="Paypal"/>
            <p class="text-muted well well-sm no-shadow" style="margin-top: 10px;">
              Yeesshh Ltd. will not charge fees for deposits or withdraws, however we shall not withstand the PayPal commission for any of the previously mentioned transaction types.
            </p>
          </div><!-- /.col -->
          <div class="col-xs-6">
            <p class="lead">Payment due: <?=date("M d, Y",$f[date]);?></p>
            <div class="table-responsive">
              <table class="table">
                <tr>
                  <th style="width:50%">Subtotal:</th>
                  <td>$<?=$f[amount];?> USD</td>
                </tr>
                <tr>
                  <th>Yeesshh Ltd. Fee</th>
                  <td>$0.00 USD</td>
                </tr>
                <tr>
                  <th>PayPal Commission</th>
                  <td>$<?=$f[tax];?> USD</td>
                </tr>
                <tr>
                  <th>Total deposited:</th>
                  <td>$<? $tot = $f[amount]-$f[tax]; echo $tot;?> USD</td>
                </tr>
              </table>
            </div>
          </div><!-- /.col -->
        </div><!-- /.row -->
        
          
                </div><!-- /.box-body -->
                <div class="box-footer" align=right>
                    <button aria-hidden="true" data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                </div>
              </div><!-- /.box -->


<? } else { ?>



              <div class="box box-default" style="border-top:3px solid #fff;">
                <div class="box-header with-border" style="padding:20px;background:#f6f6f6;border-bottom:1px solid #ccc;">
                  <h3 class="box-title"><b><i class="fa fa-globe"></i> Payment invoice #00<?=substr($f[type],0,1);?>0<?=$f[id];?></b></h3>
                </div><!-- /.box-header -->
                <div class="box-body" style="padding:20px;">

				<div class="row">
				<div class="col-md-4">
				<i>From :</i><br>
				<b><?=$p[f_name];?> <?=$p[l_name];?> ( <?=$q[username];?> )</b><br>
				<?=$p[address];?><br><?=$p[city];?>, <?=$p[zip];?>, <?=$p[state];?><br><?=$p[country];?><br>
				</div>

				<div class="col-md-4">
				<i>To :</i><br>
				<b>Yeesshh Ltd.</b><br>
        8-9 Marino Mart, Fairview Clontarf,<br> 
        Dublin 3, D03P590, Ireland
				</div>
				
				
				<div class="col-md-4">
				<b>Invoice #00<?=substr($f[type],0,1);?>0<?=$f[id];?></b><br><br>
				<b>Date :</b> <?=date("M d, Y - h:i A",$f[date]);?><br>
				<b>Status :</b> <?=$f[status];?><br>
				</div>

				</div>
				<div class="clearfix" style="margin-top:20px;"></div>
          <!-- Table row -->
          <div class="row">
            <div class="col-md-12 table-responsive">
              <table class="table table-bordered">
              <thead>
              <tr>
              	<th>Qty</th>
              	<th>Service</th>
              	<th>PayPal Email</th>
              	<th>Subtotal</th>
              </tr>
              </thead>
                <tbody>
                  <tr>
                    <td nowrap>1</td>
                    <td>PopUnder<b>TOTAL</b> withdrawal</td>
                    <td><?=$f[paypal];?></td>
                    <td>$<?=$f[amount];?> USD</td>
                  </tr>
                </tbody>
              </table>
            </div><!-- /.col -->
          </div><!-- /.row -->
          
          


        <div class="row">
          <!-- accepted payments column -->
          <div class="col-xs-6">
            <p class="lead">Payment Method:</p>
            <img src="dist/img/credit/visa.png" alt="Visa"/>
            <img src="dist/img/credit/mastercard.png" alt="Mastercard"/>
            <img src="dist/img/credit/american-express.png" alt="American Express"/>
            <img src="dist/img/credit/paypal2.png" alt="Paypal"/>
            <p class="text-muted well well-sm no-shadow" style="margin-top: 10px;">
              Yeesshh Ltd. will not charge fees for deposits or withdraws, however we shall not withstand the PayPal commission for any of the previously mentioned transaction types.
            </p>
          </div><!-- /.col -->
          <div class="col-xs-6">
            <p class="lead">Payment due: <?=date("M d, Y",$f[date]);?></p>
            <div class="table-responsive">
              <table class="table">
                <tr>
                  <th style="width:50%">Subtotal:</th>
                  <td>$<?=$f[amount];?> USD</td>
                </tr>
                <tr>
                  <th>Yeesshh Ltd. Fee</th>
                  <td>$0.00 USD</td>
                </tr>
                <tr>
                  <th>PayPal Commission</th>
                  <td>Unknown</td>
                </tr>
                <tr>
                  <th>Total withdrawn:</th>
                  <td>$<? $tot = $f[amount]-$f[tax]; echo $tot;?> USD</td>
                </tr>
              </table>
            </div>
          </div><!-- /.col -->
        </div><!-- /.row -->
        
          
                </div><!-- /.box-body -->
                <div class="box-footer" align=right>
                    <button aria-hidden="true" data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                </div>
              </div><!-- /.box -->


<? } ?>