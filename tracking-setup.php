<!doctype html>
<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Demo</title>
		<link rel="stylesheet" type="text/css" href="/wizard-v2/css/bootstrap.min.css">
		<link rel="stylesheet" type="text/css" href="/wizard-v2/additional_pages/css/style.css">
	</head>
	<body>
		<div class="container mt-5 mb-5">
			<div class="wizardrgttabcntn">
				<div class="trackingsetupsec" >    
			        <h2>How to setup conversion tracking</h2>
			        <h3>Tracking is THE killer dimension to get best traffic at best price. It basically tells the system what works and what does not.</h3>
			        <h4>Set up your conversion tracking:</h4>
					<p>Adapt your campaign URL to become also a tracking URL</p>
					<ol>
						<li><strong>Add your tracking parametre</strong> ={conversion} or =[conversion]&nbsp; in the URL you post in Yeesshh platform:
							<ul>
								<li>"DSP" platforms:<br>- URL example with tracker: http://landing.com/?source={pubfeed}_{subid}<strong>&amp;clickid={conversion}</strong> <br><em>(For Voluum users, clickID={conversion}, LandingTrack users: pid={conversion})</em><br>- URL example without tracker: http://landing.com/?source={pubfeed}_{subid}</li>
								<!-- <li>"DSP" or "Eureekkaa" platforms:<br>- URL example with tracker: http://landing.com/?source={pubfeed}_{subid}<strong>&amp;clickid={conversion}</strong> <br><em>(For Voluum users, clickID={conversion}, LandingTrack users: pid={conversion})</em><br>- URL example without tracker: http://landing.com/?source={pubfeed}_{subid}</li> -->
								<li>"MyDSP" platform:<br>- URL example with tracker: http://landing.com/?source=[Publisher_ID]_[Sub_ID]<strong>&amp;clickid=[conversion] </strong><em>(For Voluum users, clickID=[conversion], LandingTrack users: pid=[conversion])</em><br>- URL example without tracker: http://landing.com/?source=[Publisher_ID]_[Sub_ID]</li>
							</ul>
						</li>
						<li>
						<p><strong>Eventually, add a value to your conversion<br>{value}</strong>&nbsp;is not a mandatory field (if you ignore it, we will count conversions but will not be able to give you a recommended bid to buy more traffic).</p>
						<p>In case you can't pass the payout (value) in the conversion postback - please make sure to remove both key and value pair from the URL string (and not just pass exactly "{value}").</p>
						<!-- <p>Correct:&nbsp;<em>https://xml.eureekkaa.com/conversion?c=ABC123</em><strong>,&nbsp;<br></strong>Incorrect:&nbsp;https://xml.eureekkaa.com/conversion?c=ABC123&amp;value={value}</p> -->
						</li>
						<li>Inform your tracking platform of the <a href="//4458590.hs-sites.com/knowledge/postback-url" target="_blank" rel="noopener">yeesshh post back URL</a> , or simply call this URL from your conversion page.</li>
					</ol>
					<h4>If you use one of those tracking platform</h4>
					<div class="trackingimages">
					<a href="https://knowledge.yeesshh.com/adnovation_yeesshh_tracker" rel="noopener">
						<img alt="Adnovation Yeesshh" class="hs-image-align-none" style="width: 152px;" src="/wizard-v2/additional_pages/images/Adnovation.webp">
					</a>
					<a href="https://knowledge.yeesshh.com/landing-track" rel="noopener">
						<img alt="Landingtrack Yeesshh" class="hs-image-align-none" style="width: 159px;" src="/wizard-v2/additional_pages/images/Landingtrack-1.webp">
					</a>
					<a href="https://knowledge.yeesshh.com/yeesshh-tracking-on-google-analytics" rel="noopener">
						<img alt="Peerclick Yeesshh" class="hs-image-align-none" style="width: 108px;" src="/wizard-v2/additional_pages/images/GTM.webp" width="108"></a><br />
					<a href="https://knowledge.yeesshh.com/voluum_yeesshh_tracker" rel="noopener">
						<img alt="Voluum Yeesshh" class="hs-image-align-none" style="width: 174px;" src="/wizard-v2/additional_pages/images/peerclick_color_logo_bage-01.webp" width="174">
					</a>
					<a href="https://knowledge.yeesshh.com/voluum_yeesshh_tracker" rel="noopener">
						<img alt="Voluum Yeesshh" class="hs-image-align-none" style="width: 158px;" src="/wizard-v2/additional_pages/images/Screenshot_1-10.webp" width="158">
					</a>
					</div>
					<ul style="padding: 0">
						<li class="bult-point">Click on your tracking platform logo to access their instructions</li>
						<li class="bult-point">Once you have your tracking platform URL, go to yeesshh:</li>
					</ul>
					<ul style="padding: 0">
						<!-- <li style="list-style-type: none;"> -->
						<li class="list-style-hide">
							<ul>
								<li>
								<p>Create your campaign ("Campaign" &gt; create &gt; enter details )</p>
								</li>
								<li>
								<p>In the creative destination field paste the campaign URL (given by your tracker) &gt; submit</p>
								</li>
								<li>
								<p>Set up a Goal: "TQ &amp; Analytics" tab &gt; "Conversion Tracking" &gt; Enter any name you want in "Enter goal name" (and leave "conversion value" to 1).</p>
								</li>
							</ul>
						</li>
					</ul>
					<p>From now on, the value sent in your post-back will appear in yeesshh system as a "Goal", and we can optimize bids.&nbsp; A "Goal" is basically the target CPA or CPI or value per conversion you want to reach.</p>
					<p>Aside from conversion tracking, there are many <a href="https://knowledge.yeesshh.com/traffic-transparency" target="_blank" rel="noopener">parameters you can add to your URL</a></p>
		        </div>
			</div>
		</div>
	</body>
</html>