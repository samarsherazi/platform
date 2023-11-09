<?
error_reporting(0);
date_default_timezone_set('America/Los_Angeles');
header('X-Frame-Options: DENY');


$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
//mysql_connect("$ho", "$ur", "$ps") or die('<div style="text-align:center;font-family:Tahoma;font-size:10pt;"><b>Maintenance</b><br>We are currently undergoing a scheduled server maintenance.<br><br><strong>This does not affect adserving and your campaigns will continue to receive impressions</strong><br><br>We will be back very soon.</div>'); 

mysql_connect("$ho", "$ur", "$ps") or header("location: https://www.yeesshh.com/mydsp-maintenance/"); 


mysql_select_db("$db_name")or die("cannot select DB");


function email_is_valid($email) {
return preg_match('/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}$/i',$email);
}


function trim_text($input, $width) {
            if(empty($input)) return $input ;
            
            if (strlen($input) <= $width) {
                return $input;
            }
            
            $output = substr($input,0,$width);
            
            //normals words are seldom more than 30 chars
            $pos = 0 ;
            $found = false ;
            
            for($i = $width ; $i >= 0 ; $i--) {
                 if(ctype_space($output[$i])) {
                    $found = true ;
                    break ;
                 }
                 $pos++ ;
            }
            
            if($found && ($pos > 0)) {
                $output = substr($output,0,($width-$pos));
                $output = rtrim($output) ;
            }
            
            $output .= '...' ;
            return $output;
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

$country["AF"]="Afghanistan";
$country["AX"]="Aland Islands";
$country["AL"]="Albania";
$country["DZ"]="Algeria";
$country["AS"]="American Samoa";
$country["AD"]="Andorra";
$country["AO"]="Angola";
$country["AI"]="Anguilla";
$country["A1"]="Anonymous Proxy";
$country["AQ"]="Antarctica";
$country["AG"]="Antigua and Barbuda";
$country["AR"]="Argentina";
$country["AM"]="Armenia";
$country["AW"]="Aruba";
$country["AP"]="Asia/Pacific Region";
$country["AU"]="Australia";
$country["AT"]="Austria";
$country["AZ"]="Azerbaijan";
$country["BS"]="Bahamas";
$country["BH"]="Bahrain";
$country["BD"]="Bangladesh";
$country["BB"]="Barbados";
$country["BY"]="Belarus";
$country["BE"]="Belgium";
$country["BZ"]="Belize";
$country["BJ"]="Benin";
$country["BM"]="Bermuda";
$country["BT"]="Bhutan";
$country["BO"]="Bolivia";
$country["BA"]="Bosnia and Herzegovina";
$country["BW"]="Botswana";
$country["BV"]="Bouvet Island";
$country["BR"]="Brazil";
$country["IO"]="British Indian Ocean Territory";
$country["BN"]="Brunei Darussalam";
$country["BG"]="Bulgaria";
$country["BF"]="Burkina Faso";
$country["BI"]="Burundi";
$country["KH"]="Cambodia";
$country["CM"]="Cameroon";
$country["CA"]="Canada";
$country["CV"]="Cape Verde";
$country["KY"]="Cayman Islands";
$country["CF"]="Central African Republic";
$country["TD"]="Chad";
$country["CL"]="Chile";
$country["CN"]="China";
$country["CX"]="Christmas Island";
$country["CC"]="Cocos (Keeling) Islands";
$country["CO"]="Colombia";
$country["KM"]="Comoros";
$country["CG"]="Congo";
$country["CD"]="Congo, The Democratic Republic of the";
$country["CK"]="Cook Islands";
$country["CR"]="Costa Rica";
$country["CI"]="Cote DIvoire";
$country["HR"]="Croatia";
$country["CU"]="Cuba";
$country["CY"]="Cyprus";
$country["CZ"]="Czech Republic";
$country["DK"]="Denmark";
$country["DJ"]="Djibouti";
$country["DM"]="Dominica";
$country["DO"]="Dominican Republic";
$country["EC"]="Ecuador";
$country["EG"]="Egypt";
$country["SV"]="El Salvador";
$country["GQ"]="Equatorial Guinea";
$country["ER"]="Eritrea";
$country["EE"]="Estonia";
$country["ET"]="Ethiopia";
$country["EU"]="Europe";
$country["FK"]="Falkland Islands (Malvinas)";
$country["FO"]="Faroe Islands";
$country["FJ"]="Fiji";
$country["FI"]="Finland";
$country["FR"]="France";
$country["GF"]="French Guiana";
$country["PF"]="French Polynesia";
$country["TF"]="French Southern Territories";
$country["GA"]="Gabon";
$country["GM"]="Gambia";
$country["GE"]="Georgia";
$country["DE"]="Germany";
$country["GH"]="Ghana";
$country["GI"]="Gibraltar";
$country["GR"]="Greece";
$country["GL"]="Greenland";
$country["GD"]="Grenada";
$country["GP"]="Guadeloupe";
$country["GU"]="Guam";
$country["GT"]="Guatemala";
$country["GG"]="Guernsey";
$country["GN"]="Guinea";
$country["GW"]="Guinea-Bissau";
$country["GY"]="Guyana";
$country["HT"]="Haiti";
$country["HM"]="Heard Island and McDonald Islands";
$country["VA"]="Holy See (Vatican City State)";
$country["HN"]="Honduras";
$country["HK"]="Hong Kong";
$country["HU"]="Hungary";
$country["IS"]="Iceland";
$country["IN"]="India";
$country["ID"]="Indonesia";
//$country["IR"]="Iran, Islamic Republic of";
$country["IQ"]="Iraq";
$country["IE"]="Ireland";
$country["IM"]="Isle of Man";
$country["IL"]="Israel";
$country["IT"]="Italy";
$country["JM"]="Jamaica";
$country["JP"]="Japan";
$country["JE"]="Jersey";
$country["JO"]="Jordan";
$country["KZ"]="Kazakhstan";
$country["KE"]="Kenya";
$country["KI"]="Kiribati";
$country["KP"]="Korea, Democratic People`s Republic of";
$country["KR"]="Korea, Republic of";
$country["XK"]="Kosovo";
$country["KW"]="Kuwait";
$country["KG"]="Kyrgyzstan";
$country["LA"]="Lao People`s Democratic Republic";
$country["LV"]="Latvia";
$country["LB"]="Lebanon";
$country["LS"]="Lesotho";
$country["LR"]="Liberia";
$country["LY"]="Libyan Arab Jamahiriya";
$country["LI"]="Liechtenstein";
$country["LT"]="Lithuania";
$country["LU"]="Luxembourg";
$country["MO"]="Macau";
$country["MK"]="Macedonia";
$country["MG"]="Madagascar";
$country["MW"]="Malawi";
$country["MY"]="Malaysia";
$country["MV"]="Maldives";
$country["ML"]="Mali";
$country["MT"]="Malta";
$country["MH"]="Marshall Islands";
$country["MQ"]="Martinique";
$country["MR"]="Mauritania";
$country["MU"]="Mauritius";
$country["YT"]="Mayotte";
$country["MX"]="Mexico";
$country["FM"]="Micronesia, Federated States of";
$country["MD"]="Moldova, Republic of";
$country["MC"]="Monaco";
$country["MN"]="Mongolia";
$country["ME"]="Montenegro";
$country["MS"]="Montserrat";
$country["MA"]="Morocco";
$country["MZ"]="Mozambique";
$country["MM"]="Myanmar";
$country["NA"]="Namibia";
$country["NR"]="Nauru";
$country["NP"]="Nepal";
$country["NL"]="Netherlands";
$country["AN"]="Netherlands Antilles";
$country["NC"]="New Caledonia";
$country["NZ"]="New Zealand";
$country["NI"]="Nicaragua";
$country["NE"]="Niger";
$country["NG"]="Nigeria";
$country["NU"]="Niue";
$country["NF"]="Norfolk Island";
$country["MP"]="Northern Mariana Islands";
$country["NO"]="Norway";
$country["OM"]="Oman";
$country["PK"]="Pakistan";
$country["PW"]="Palau";
$country["PS"]="Palestinian Territory, Occupied";
$country["PA"]="Panama";
$country["PG"]="Papua New Guinea";
$country["PY"]="Paraguay";
$country["PE"]="Peru";
$country["PH"]="Philippines";
$country["PN"]="Pitcairn Islands";
$country["PL"]="Poland";
$country["PT"]="Portugal";
$country["PR"]="Puerto Rico";
$country["QA"]="Qatar";
$country["RE"]="Reunion";
$country["RO"]="Romania";
$country["RU"]="Russian Federation";
$country["RW"]="Rwanda";
$country["BL"]="Saint Barthelemy";
$country["SH"]="Saint Helena";
$country["KN"]="Saint Kitts and Nevis";
$country["LC"]="Saint Lucia";
$country["MF"]="Saint Martin";
$country["PM"]="Saint Pierre and Miquelon";
$country["VC"]="Saint Vincent and the Grenadines";
$country["WS"]="Samoa";
$country["SM"]="San Marino";
$country["ST"]="Sao Tome and Principe";
$country["A2"]="Satellite Provider";
$country["SA"]="Saudi Arabia";
$country["SN"]="Senegal";
$country["RS"]="Serbia";
$country["SC"]="Seychelles";
$country["SL"]="Sierra Leone";
$country["SG"]="Singapore";
$country["SK"]="Slovakia";
$country["SI"]="Slovenia";
$country["SB"]="Solomon Islands";
$country["SO"]="Somalia";
$country["ZA"]="South Africa";
$country["GS"]="South Georgia and the South Sandwich Islands";
$country["ES"]="Spain";
$country["LK"]="Sri Lanka";
//$country["SD"]="Sudan";
$country["SR"]="Suriname";
$country["SJ"]="Svalbard and Jan Mayen";
$country["SZ"]="Swaziland";
$country["SE"]="Sweden";
$country["CH"]="Switzerland";
//$country["SY"]="Syrian Arab Republic";
$country["TW"]="Taiwan";
$country["TJ"]="Tajikistan";
$country["TZ"]="Tanzania, United Republic of";
$country["TH"]="Thailand";
$country["TL"]="Timor-Leste";
$country["TG"]="Togo";
$country["TK"]="Tokelau";
$country["TO"]="Tonga";
$country["TT"]="Trinidad and Tobago";
$country["TN"]="Tunisia";
$country["TR"]="Turkey";
$country["TM"]="Turkmenistan";
$country["TC"]="Turks and Caicos Islands";
$country["TV"]="Tuvalu";
$country["UG"]="Uganda";
$country["UA"]="Ukraine";
$country["AE"]="United Arab Emirates";
$country["GB"]="United Kingdom";
$country["US"]="United States";
$country["UM"]="United States Minor Outlying Islands";
$country["UY"]="Uruguay";
$country["UZ"]="Uzbekistan";
$country["VU"]="Vanuatu";
$country["VE"]="Venezuela";
$country["VN"]="Vietnam";
$country["VG"]="Virgin Islands, British";
$country["VI"]="Virgin Islands, U.S.";
$country["WF"]="Wallis and Futuna";
$country["EH"]="Western Sahara";
$country["YE"]="Yemen";
$country["ZM"]="Zambia";
$country["ZW"]="Zimbabwe";

?>