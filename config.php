<?php
require_once __DIR__ . '/app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/config.php';

if(!function_exists( "email_is_valid" )) {
    function email_is_valid($email) {
        return preg_match('/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}$/i', $email);
    }
}
if(!function_exists( "trim_text" )) {
    function trim_text($input, $width) {
        if (empty($input)) return $input;

        if (strlen($input) <= $width) {
            return $input;
        }

        $output = substr($input, 0, $width);

        //normals words are seldom more than 30 chars
        $pos = 0;
        $found = false;

        for ($i = $width; $i >= 0; $i--) {
            if (ctype_space($output[$i])) {
                $found = true;
                break;
            }
            $pos++;
        }

        if ($found && ($pos > 0)) {
            $output = substr($output, 0, ($width - $pos));
            $output = rtrim($output);
        }

        $output .= '...';
        return $output;
    }
}


$user_agent     =   $_SERVER['HTTP_USER_AGENT'];
function getOS() {
    global $user_agent;
    $os_platform    =   "9";
    $os_array       =   array(
        '/windows nt 10/i'     =>  '1',
        '/windows nt 6.3/i'     =>  '1',
        '/windows nt 6.2/i'     =>  '1',
        '/windows nt 6.1/i'     =>  '1',
        '/windows nt 6.0/i'     =>  '1',
        '/windows nt 5.2/i'     =>  '1',
        '/windows nt 5.1/i'     =>  '1',
        '/windows xp/i'         =>  '1',
        '/windows nt 5.0/i'     =>  '1',
        '/windows me/i'         =>  '1',
        '/win98/i'              =>  '1',
        '/win95/i'              =>  '1',
        '/win16/i'              =>  '1',
        '/macintosh|mac os x/i' =>  '2',
        '/mac_powerpc/i'        =>  '2',
        '/linux/i'              =>  '3',
        '/ubuntu/i'             =>  '4',
        '/iphone/i'             =>  '5',
        '/android/i'            =>  '6',
        '/blackberry/i'         =>  '7',
        '/webos/i'              =>  '8'
    );
    foreach ($os_array as $regex => $value) {
        if (preg_match($regex, $user_agent)) {
            $os_platform    =   $value;
        }
    }
    return $os_platform;
}

function getBrowser() {
    global $user_agent;
    $browser        =   "9";
    $browser_array  =   array(
        '/msie/i'       =>  '1',
        '/firefox/i'    =>  '2',
        '/safari/i'     =>  '3',
        '/chrome/i'     =>  '4',
        '/opera/i'      =>  '5',
        '/netscape/i'   =>  '6',
        '/maxthon/i'    =>  '7',
        '/konqueror/i'  =>  '8'
    );
    foreach ($browser_array as $regex => $value) {
        if (preg_match($regex, $user_agent)) {
            $browser    =   $value;
        }
    }
    return $browser;
}




function getOrigin($r,$domain){
    $origin        =   "5";
    $origin_array  =   array(
        '/google/i'       =>  '1',
        '/search.yahoo/i'    =>  '1',
        '/bing.com/i'     =>  '1',
        '/ask.com/i'     =>  '1',
        '/search.aol.com/i'      =>  '1',
        '/wow.com/i'   =>  '1',
        '/facebook/i'    =>  '2',
        '/twitter/i'    =>  '2',
        '/t.co/i'    =>  '2',
        '/youtube/i'    =>  '2',
        '/linkedin/i'    =>  '2',
        '/pinterest/i'    =>  '2',
        '/tumblr/i'    =>  '2',
        '/instagram/i'    =>  '2',
        '/vk.com/i'    =>  '2',
        '/flickr/i'    =>  '2',
        '/'.$domain.'/i'    =>  '3'
    );
    foreach ($origin_array as $regex => $value) {
        if (preg_match($regex, $r)) {
            $origin    =   $value;
        }
    }
    if($r=='') { $origin='4'; }
    return $origin;
}

define('min_bal', 0.3);




$os["1"]='Windows';
$os["2"]='Mac OS';
$os["3"]='Linux';
$os["4"]='Ubuntu';
$os["5"]='iOS';
$os["6"]='Android';
$os["7"]='BlackBerry OS';
$os["8"]='Other Mobile OS';
$os["9"]='Other';
$os["10"]='iOS Tablet';
$os["11"]='Android Tablet';
$os["12"]='Other Tablet OS';
$os["13"]='PlayStation';
$os["14"]='Windows Console';
$os["15"]='Tizen TV';
$os["16"]='GNU/Linux TV';
$os["17"]='Windows Tablet';
$os["18"]='GNU/Linux Desktop';
$os["19"]='Ubuntu Desktop';



$browser["1"]='Internet Explorer';
$browser["2"]='Firefox';
$browser["3"]='Safari';
$browser["4"]='Chrome';
$browser["5"]='Opera';
$browser["6"]='Netscape';
$browser["7"]='Maxthon';
$browser["8"]='Konqueror';
$browser["9"]='Other';
$browser["10"]='Webview';
$browser["11"]='Miui';
$browser["12"]='Microsoft Edge';
$browser["13"]='Chrome Mobile';
$browser["14"]='Mobile Safari';
$browser["15"]='Opera Mobile';
$browser["16"]='Android Browser';
$browser["17"]='Firefox Mobile';
$browser["18"]='NetFront';
$browser["19"]='Samsung Browser';
$browser["20"]='Coc Coc';
$browser["21"]='Amigo';
$browser["22"]='Headless Chrome';
$browser["23"]='Yandex Browser';
$browser["24"]='UC Browser';
$browser["25"]='Vivaldi';
$browser["26"]='IE Mobile';
$browser["27"]='QQ Browser';
$browser["28"]='Sogou Explorer';
$browser["29"]='Avast Secure Browser';
$browser["30"]='Baidu Spark';
$browser["31"]='Liebao';
$browser["32"]='Iron';
$browser["33"]='MIUI Browser';
$browser["34"]='Puffin';
$browser["35"]='Facebook';
$browser["36"]='ADMantX';
$browser["37"]='Microsoft Edge (Chromium)';




$origin["1"]='Search engine';
$origin["2"]='Social network';
$origin["3"]='In-site link';
$origin["4"]='Direct visit';
$origin["5"]='External link';


$category["1"]='Adult';
$category["2"]='Arts';
$category["3"]='Automotive/Auto';
$category["4"]='Blog/Chat/Forum';
$category["5"]='Business/Finance';
$category["7"]='Childrens';
$category["8"]='Classifieds';
$category["6"]='Computers';
$category["9"]='Dating';
$category["10"]='Diet/Fitness';
$category["15"]='Downloads';
$category["11"]='Education';
$category["12"]='Entertainment';
$category["13"]='Family';
$category["14"]='Flowers/Greetings';
$category["41"]='Gambling/Casino';
$category["16"]='Games';
$category["17"]='Health';
$category["18"]='Hobbies/Leisure/Special Interests';
$category["19"]='Home/Gardening';
$category["20"]='Image Sharing/Hosting';
$category["21"]='IT/Webmasters';
$category["22"]='Men';
$category["23"]='Movies';
$category["24"]='Music';
$category["25"]='News';
$category["40"]='Other';
$category["26"]='Pets';
$category["27"]='Real Estate';
$category["28"]='Religion/Spirituality';
$category["29"]='Restaurants/Food';
$category["30"]='Science/Technology';
$category["31"]='Search';
$category["32"]='Shopping';
$category["33"]='Social Networking';
$category["34"]='Sports';
$category["35"]='Streaming/Video';
$category["36"]='Style/Fashion';
$category["37"]='Television';
$category["38"]='Travel';
$category["39"]='Women';
//new categories
$category["100"]='Business&Finance';
$category["101"]='Dating';
$category["102"]='Downloads&Installs';
$category["103"]='Ecommerce';
$category["104"]='Freebies&Contests';
$category["105"]='Gambling';
$category["106"]='Hobbies&interests';
$category["107"]='Insurance';
$category["108"]='Gaming';
$category["109"]='Tech Support';
$category["110"]='Training & Education';
$category["111"]='Adult';
$category["112"]='Other';

$country = [];
$query = mysql_query("SELECT * FROM `new_countries`;");
while ($row = mysql_fetch_assoc($query)) {
    $country[$row['code']] = $row['country'];
}
if(!function_exists( "get_country" )) {
    function get_country($i) {
        global $country;
        if (isset($country[$i])) return $country[$i];
    }
}

?>