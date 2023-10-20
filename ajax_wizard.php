<?php
require_once 'config.php';
if (!empty($_REQUEST['radio'])) {
	if ($_REQUEST['radio'] == 'push') {
		$url = "https://push.eureekkaa.com/advertiser/login";
		$data = array("login" => "Hasby123", "password" => "Bandrekcity,123");
		$response = hitAPi($url, $data);

		?>


<?php } elseif ($_REQUEST['radio'] == 'mobile') { ?>
		<div class="form-group pop_div" style="position:relative;">
                <label class="label_heading">What is your campaign about?</label>
						<p class="error c_name_erro2"></p>	
                        <div class="radio radio-inline mngwdh" style="width:15%">
                          <input id=traffic_from_r type="radio" name="campaign_about" class="coselected dis mob" value="Mainstream" style="float:left;"/>
                          <label for=traffic_from_r style="margin-right:10px;">Mainstream</label>
                      </div>


                      <div class="radio radio-inline radio-success" style="width:13%">
                          <input id=traffic_from_w type="radio" class="coselected dis mob" name="campaign_about" value="adult" style="float:left;"/>
                          <label for=traffic_from_w style="margin-left:10px;" data-toggle="tooltip">Adult</label>
                      </div>
					  
					  <div class="radio radio-inline radio-success" style="width:30%">
                          <input id=traffic_from_ro type="radio" class="coselected dis mob" name="campaign_about" value="rotor" style="float:left;"/>
                          <label for=traffic_from_ro style="margin-left:10px;" data-toggle="tooltip">Rotator / cheap traffic</label>
                      </div>
			
        </div>

		


<?php } elseif ($_REQUEST['radio'] == 'pop') {?>
				 <div class="form-group pop_div" style="position:relative;">
                <label class="label_heading">Do you want traffic from?</label>
						
                        <div class="radio radio-inline wdthmng" style="width:15%">
                          <input id=traffic_from_m type="radio" name="traffic_from" class="coselected dis" value="mobile" style="float:left;"/>
                          <label for=traffic_from_m style="margin-right:10px;">Mobile</label>
                        </div>


                      <div class="radio radio-inline radio-success" style="width:30%">
                          <input id=traffic_from_d type="radio" class="coselected dis" name="traffic_from" value="desktop" style="float:left;"/>
                          <label for=traffic_from_d style="margin-left:10px;" data-toggle="tooltip">Desktop</label>
                      </div>
					  
					  
                </div>


<?php } elseif ($_REQUEST['radio'] == "desktop") {

		$catquery = mysql_query("SELECT * FROM `categories` order by id asc");

		?>
	<div class="form-group desktop_div" style="position:relative;">
		<label class="label_heading">What is the category of your campaign ?</label>
		 <p class="error c_name_erro1"></p>
		<?php $i = 1;while ($cat = mysql_fetch_assoc($catquery)) {?>



		<div class="radio radio-inline mngwdh" style="width:30%">


			<input id="<?php echo strtolower($cat['id']); ?>" type="radio" name="category" class="dis catgorie categorypop<?php echo $cat['pop_category_hari']; ?>" value="<?php echo $cat['id']; ?>" style="float:left;"/>
			<label for="<?php echo strtolower($cat['id']); ?>" style="margin-right:10px;"><?php echo $cat['categoryname']; ?></label>
		</div>
		<?php if ($i % 3 == 0) {?>


	</div>
	<div class="form-group" style="position:relative;">
	 <?php }
			$i++;}?>
				<div class="radio radio-inline mngwdh" style="width:30%">
			<input id="205" type="radio" name="category" class="dis catgorie" value="205" style="float:left;"/>
			<label for="205" style="margin-right:10px;">Rotator / cheap traffic</label>
		</div>

	 <!-- <div class="form-group desktop_div" style="position:relative;">
	 	<label class="label_heading">My campaign covers rotating different categories, and I need random, cheap traffic ?</label>
	 	<div class="radio radio-inline" style="width:15%">
	 		<input id=ramdom_cheap_traffic_y type="radio" name="ramdom_cheap_traffic" class="ramdom_cheap_traffic catgories" value="yes" style="float:left;"/>
	 		<label for=ramdom_cheap_traffic_y style="margin-right:10px;">Yes</label>
	 	</div>

	 	<div class="radio radio-inline radio-success" style="width:30%">
	 		<input id=ramdom_cheap_traffic_n type="radio" class="ramdom_cheap_traffic catgories" name="ramdom_cheap_traffic" value="no" style="float:left;"/>
	 		<label for=ramdom_cheap_traffic_n style="margin-left:10px;" data-toggle="tooltip">No</label>
	 	</div>
	 </div> -->


	<div class="bottom_dispay mt15" style="display: none;">
    <div class="form-group category_bottom_field">
        <fieldset>
            <label class="label_heading">Do you want POP or Premium POP Traffic</label>

            <div class="radio radio-inline">
              <input type="radio" id="huey" name="platformType" value="yeessh" checked required>
              <label for="huey">POP</label>
            </div>

            <div class="radio radio-inline">
              <input type="radio" id="dewey" name="platformType" value="myDsp" required>
              <label for="dewey">Premium POP</label>
            </div>

        </fieldset>
	  </div>
	</div>

	 <div class="form-group desktop_div" style="margin-top: 17px;"
>
	 	<label class="checkboxstyle label_heading"><strong>Allow adult traffic ?</strong>
	 		<input id=allow_adult_traffic type="checkbox" name="allow_adult_traffic" class="allow_adult_traffic" value="yes" style="float:left;"/>
	 		<span class="checkmark"></span>
	 	</label>
	 </div>

<!-- 	 <div class="form-group btns">
	 	<ul>
	 		<li>
	 			<input type="hidden" name="dosub" value=1>
	 			<button type="submit" name="dosub" class="btn crtbtn btn-lg regi">Submit</button>
	 		</li>
	 	</ul>
	 </div> -->

<?php }}

?>