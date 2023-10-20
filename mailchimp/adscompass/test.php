<?php

    ini_set('display_errors', 1); 
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    
    require_once 'includes/simple_html_dom.php';
    require_once 'vendor/autoload.php';


	use Goutte\Client;
	use Symfony\Component\DomCrawler\Crawler;


$client = new Client();
// $client = \Symfony\Component\Panther/\Client::createChromeClient('drivers/chromedriver');

//https://www.bidvertiser.com/login/

$crawler = $client->request('GET', 'https://www.bidvertiser.com/login/');
$form = $crawler->selectButton('Sign In')->form();
//$form = $crawler->filter('.default')->form();
$crawler = $client->submit($form, ['bdv_type' => 'pbl', 'Member_ID' => 'vikaswebsecure' , 'Password' => 's9418350792!' ]);
echo "<pre>";
print_r($form);
exit;




 $crawler = $client->click($crawler->selectLink('By date')->link());
 
$crawlerCampaign = $client->request("GET","https://platform.adscompass.com/advertiser/campaigns/data/index?datatable%5Bpagination%5D%5Bpage%5D=1&datatable%5Bpagination%5D%5Bperpage%5D=50&pagination%5Bpage%5D=1&pagination%5Bperpage%5D=50");


$campaigns = json_decode($client->getResponse()->getContent());
$campaignsArray = array();


if(isset($_GET['date'])){
	$date = $_GET['date'];
}else{
	$date = date('Y-m-d',strtotime('-8 days'));
}


// echo "<br>Date From :".$date;
// echo "<br>Date To :".$date;

$stats = array();
foreach($campaigns->data as $campaign){
	// $campaignsArray[$campaign->id] = $campaign->name;

	// echo "<br>campaign Id :".$campaign->id;

	$url = "https://platform.adscompass.com/advertiser/statistics/data/bydate?datatable%5Bpagination%5D%5Bpage%5D=1&datatable%5Bpagination%5D%5Bpages%5D=1&datatable%5Bpagination%5D%5Bperpage%5D=50&datatable%5Bpagination%5D%5Btotal%5D=2&datatable%5Bsort%5D%5Bsort%5D=desc&datatable%5Bsort%5D%5Bfield%5D=date&datatable%5Bquery%5D%5Bdate%5D%5Bfrom%5D=".$date."&datatable%5Bquery%5D%5Bdate%5D%5Bto%5D=".$date."&datatable%5Bquery%5D%5Bcampaign_id%5D%5B%5D=".$campaign->id."&pagination%5Bpage%5D=1&pagination%5Bpages%5D=1&pagination%5Bperpage%5D=50&pagination%5Btotal%5D=2&sort%5Bsort%5D=desc&sort%5Bfield%5D=date&query%5Bdate%5D%5Bfrom%5D=".$date."&query%5Bdate%5D%5Bto%5D=".$date."&query%5Bcampaign_id%5D%5B%5D=".$campaign->id;

	$crawler = $client->request('GET', $url);

	$stat = new stdClass;
	$stat->data = json_decode($client->getResponse()->getContent())->data;
	$stat->date = $date;
	$stat->campaign_id = $campaign->id;
	$stat->campaign_name = $campaign->name;
	$stats[] = $stat;

	// print_r($client->getResponse()->getContent());
	


}

print_r(json_encode($stats));
exit;
// $crawler = $client->request('GET', 'https://platform.adscompass.com/advertiser/statistics/data/bydate?datatable%5Bpagination%5D%5Bpage%5D=1&datatable%5Bpagination%5D%5Bperpage%5D=50&datatable%5Bsort%5D%5Bsort%5D=desc&datatable%5Bsort%5D%5Bfield%5D=date&datatable%5Bquery%5D%5Bdate%5D%5Bfrom%5D=2021-07-10%2017%3A15%3A12&datatable%5Bquery%5D%5Bdate%5D%5Bto%5D=&pagination%5Bpage%5D=1&pagination%5Bperpage%5D=50&sort%5Bsort%5D=desc&sort%5Bfield%5D=date&query%5Bdate%5D%5Bfrom%5D=2021-07-10%2017%3A15%3A12&query%5Bdate%5D%5Bto%5D=');

// // $client->getResponse()->getContent()->getContents()

// 	echo "<pre>";
// 	print_r($client->getResponse()->getContent());
// exit;


















// $html = $client->getResponse()->getContent();
// $newCrawler = new Crawler($html);
// $links = $crawler->filter('span')
//     ->each(function( $node) {
//     	return  $node->html();
//         // return $node->text();
//     });


// //     $nodeValues = $crawler->filter('p')->each(function (Crawler $node) {
// //     return $node->text();
// // });


// print_r($html);exit;

// // $crawler = new Crawler();
//                //  $crawler->filter('div#datatable > table > tbody > tr')->each(
//                //     function (Crawler $node, $index) use ($refer) {
//                //        // GET THE TEXT  
//                //       $H1 =  $node->filter('tr > span')->text();
//                //        // HOW COULD i GET THE window.location= WEBSITE ?
//                //       print_r($h1);
//                // });			

// // $form = $crawler->selectButton('.fa-refresh')->form(array());

// //  $crawler = $client->click($form));


// // $crawler->filter('#datatable')->each(function ($node) {
// //     print_r($node);
// // });


// // 	foreach ($crawler as $domElement) {
// //     var_dump($domElement->nodeName);
// // }

// 	$output = 		$crawler->filter('body')->children('#datatable');


// $crawler->filter('tr')->each(function ($node) {
//     print_r($node);
// });
// 	$crawler = $client->request('GET', 'https://platform.adscompass.com/advertiser/statistics/data/bydate?datatable%5Bpagination%5D%5Bpage%5D=1&datatable%5Bpagination%5D%5Bperpage%5D=50&datatable%5Bsort%5D%5Bsort%5D=desc&datatable%5Bsort%5D%5Bfield%5D=date&datatable%5Bquery%5D%5Bdate%5D%5Bfrom%5D=2021-07-10%2017%3A15%3A12&datatable%5Bquery%5D%5Bdate%5D%5Bto%5D=&pagination%5Bpage%5D=1&pagination%5Bperpage%5D=50&sort%5Bsort%5D=desc&sort%5Bfield%5D=date&query%5Bdate%5D%5Bfrom%5D=2021-07-10%2017%3A15%3A12&query%5Bdate%5D%5Bto%5D=');
// 	echo "<pre>";
// 	// print_r($output);

// 	// echo "here";exit;