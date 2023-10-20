<?
error_reporting(0);
date_default_timezone_set('Europe/Bucharest');


$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");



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




?>