<!doctype html>
<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Demo</title>
		<link rel="stylesheet" type="text/css" href="/wizard-v2/css/bootstrap.min.css">
		<link rel="stylesheet" type="text/css" href="/wizard-v2/additional_pages/css/style.css">
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
		<script>
		$(document).ready(function(){
		  $('.wizardlefttablist > ul > li > span').on("click", function(event) {
		  	event.preventDefault();
		  	var secId = $(this).data('id');
			$('.wizardrgttabcnt > div').hide();
		    $('#'+secId).show();
		    $(this).parent('li').toggleClass('active');
		    $(this).parent('li').find('ul').slideToggle();
		  });
		  $(document).on('click', '.wizardlefttablist ul ul li a', function(event){
				event.preventDefault();
				$('html, body').animate({
					scrollTop: $( $.attr(this, 'href') ).offset().top-50
				}, 500);
			});	
		});
		</script>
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
	</head>
	<body>
		<div class="container mt-5 mb-5">
			<div class="wizardrgttabcnt">
				<div class="defalutshowcont">
					<h2>Referral program</h2>
					<h3>Help us, we help you with the Referral program of Yeesshh. Get 3% of any business you bring us , and, for push, get an extra $50 for every new contact brought</h3>
					<h4>How much money will I make?</h4>
					<ul>
						<li>Bring us a friend, get 3% of his revenue, as long as you referred partner spends over $500 a day.</li>
						<!-- <li>If your friend opens an account on Eureekkaa, you get $50 into your account ones he spent his first top up.</li> -->
					</ul>
					<h4>How to set it up?</h4>
					<p>You bring us some of your friend. Grab the referral link on the platform, pass it to your friend. The money he spends makes a commission to you.</p>
					<figure>
					<img alt="referral-1" class="hs-image-align-none" src="https://knowledge.yeesshh.com/hubfs/referral-1.jpg" />
					</figure>
					<ul>
						<li>Oops, if you are an advertiser and brings a publisher, you need to open a Publisher account first, grab your referral link, and pass it to your publisher friend.</li>
						<li>Oops, oops, if you are a Publisher and brings a new advertiser to Yeesshh, you need to open an advertiser account first, grab your referral link, and pass it to your advertiser friend.</li>
					</ul>
					<h4>Any limitations?</h4>
					<p>No. You friend can spend as much as he can, you will your get your cut.</p>
					<p>Now, if your friend was already working with Yeesshh, before you referred him, we will not pay you any commission. Same for bad payers, if you friend claims a charge back, that amount is deducted from the % we owe you. Normal, no?</p>						
				</div>
			</div>
		</div>
	</body>
</html>