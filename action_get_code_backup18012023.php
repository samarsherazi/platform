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

$pid = (int)$_REQUEST['pid'];
$sid = (int)$_REQUEST['sid'];
$fetch = mysql_fetch_assoc(mysql_query("SELECT * FROM `websites` WHERE `id`='$sid' AND `status`='Active'"));
if($fetch[domain]=='') { die(); }
?>


              <div class="box box-default" style="border-top:3px solid #fff;">
                <div class="box-header with-border" style="padding:20px;background:#f6f6f6;border-bottom:1px solid #ccc;">
                  <h3 class="box-title"><b><i class="fa fa-code"></i> Code for : <?=$fetch[domain];?></b></h3>
                  <div class="box-tools pull-right"style="padding:10px;">
                    <button aria-hidden="true" data-dismiss="modal" class="close" type="button">&times;</button>
                  </div><!-- /.box-tools -->
                </div><!-- /.box-header -->
                <div class="box-body" style="padding:20px;">
                
                <div class="col-md-4">
                <label>Frequrency :</label>
                <select class="form-control" name=frequency id=frequency onchange="funcfreq();">
                <option value="pid=<?=$pid;?>&sid=<?=$sid;?>&freq=0">1 every 5 minutes</option>
                <option value="pid=<?=$pid;?>&sid=<?=$sid;?>&freq=1">1 every 10 minutes</option>
                <option value="pid=<?=$pid;?>&sid=<?=$sid;?>&freq=2">1 every 15 minutes</option>
                <option value="pid=<?=$pid;?>&sid=<?=$sid;?>&freq=3">1 every 30 minutes</option>
                <option value="pid=<?=$pid;?>&sid=<?=$sid;?>&freq=4">1 per hour</option>
                <option value="pid=<?=$pid;?>&sid=<?=$sid;?>&freq=5">1 every 3 hours</option>
                <option value="pid=<?=$pid;?>&sid=<?=$sid;?>&freq=6">1 every 6 hours</option>
                <option value="pid=<?=$pid;?>&sid=<?=$sid;?>&freq=7">1 every 12 hours</option>
                <option value="pid=<?=$pid;?>&sid=<?=$sid;?>&freq=8">1 per day</option>
                </select>
                </div>
                <div class="col-md-12">


                <br><label>Javascript pop-under code :</label>
				<textarea class="form-control" id="getcode" onclick="this.select();"><script type="text/javascript" src="//mydsp.yeesshh.com/cdn/?pid=<?=$pid;?>&sid=<?=$sid;?>&freq=0"></script></textarea>
                <p><i><i class="fa fa-info-circle"></i> Simply copy / paste the code above anywhere between the &lt;body&gt;&lt;/body&gt; tags.</i></p>


                <br><label>Layer ad code :</label>
				<textarea class="form-control" id="getcodelayer" onclick="this.select();"><script type="text/javascript" src="//mydsp.yeesshh.com/cdn/layer.php?pid=<?=$pid;?>&sid=<?=$sid;?>&freq=0"></script></textarea>
                <p><i><i class="fa fa-info-circle"></i> Simply copy / paste the code above anywhere between the &lt;body&gt;&lt;/body&gt; tags.</i></p>


                <br><label>Interstitial ad code :</label>
				<textarea class="form-control" id="getcodeinterstitial" onclick="this.select();">Coming soon...</textarea>
                <p><i><i class="fa fa-info-circle"></i> Simply copy / paste the code above anywhere between the &lt;body&gt;&lt;/body&gt; tags.</i></p>


                <br><label>Direct link :</label>
				<input class="form-control" onclick="this.select();" value='//mydsp.yeesshh.com/cdn/show_direct.php?pid=<?=$pid;?>&sid=<?=$sid;?>'>
				</div>
                <div class="col-md-12">
                <br>
                <p class="text-info"><i class="fa fa-info-circle"></i> First time implementing myDSP's code on your website? Read <a href="http://mydsp.yeesshh.com/article.php?id=10" style="text-decoration:underline" target=_blank>this article</a> to understand how it actually works and how your rates will be calculated.</p>
                </div>
						
                </div><!-- /.box-body -->
                <div class="box-footer" align=right>
                    <button aria-hidden="true" data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                </div>
              </div><!-- /.box -->
