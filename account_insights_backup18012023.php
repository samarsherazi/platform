		      <div class="box box-danger">
		        <div class="box-header with-border">
		          <h3 class="box-title"><i class="fa fa-thumbs-up fa-fw"></i> mydsp.yeesshh.com Insights &nbsp; &nbsp; <small style="color:#fff;">Help us improve our network. Your opinion matters!</small></h3>
				    <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-dismiss="modal"><i class="fa fa-times"></i></button>
                    </div>
		        </div><!-- /.box-header -->
		        <div class="box-body" id="bxbd">
		        <form method="post" action="account.php">
		          <div class="col-md-12" id="divresult">
		          &nbsp;
		          </div>
		          
		          <div class="col-md-12">
		          <label>What are you adding?</label>
		          </div>
		          
		          <div class="col-md-4"><label class="form-control" style="font-weight:400;"><input type="radio" id=typet1 name="type" checked autocomplete=off value="Review" onchange="txtch();"> A review</label></div>
		          <div class="col-md-4"><label class="form-control" style="font-weight:400;"><input type="radio" id=typet2 name="type" autocomplete=off value="Suggestion" onchange="txtch();"> A suggestion</label></div>
		          <div class="col-md-4"><label class="form-control" style="font-weight:400;"><input type="radio" id=typet3 name="type" autocomplete=off value="Payment proof" onchange="txtch();"> A payment proof</label></div>
		          
		          <div class="col-md-12">
		          <p id=textchange>Tell us what you think about myDSP. Your opinion matters. Whether it is a good or bad review we want to know in order to improve ourselves.</p>
		          <br>
		          </div>


		          <div class="col-md-12">
		          <label>Subject</label>
		          <input type="text" name="subject" id="subject" class="form-control">
		          </div>
		          <div class="col-md-12">
		          &nbsp;
		          </div>
		          
		          <div class="col-md-12">
		          <textarea class="form-control" id="textar" name="textar" rows="5"><?=$_REQUEST['textar'];?></textarea>
		          </div>
		          <div class="col-md-12">
		          &nbsp;
		          </div>
		          <div class="col-md-12">
		          <button type=submit name=subrev class="btn btn-danger">Submit</button>
		          <!--<a href="/insights.php" class="pull-right btn btn-default">Visit other Insights</a>-->
		          </div>
		        </form>
		        </div><!-- /.box-body -->
		      </div><!-- /.box -->
