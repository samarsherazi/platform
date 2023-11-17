<?
error_reporting(0);
date_default_timezone_set('America/Los_Angeles');
$ip=$_SERVER['REMOTE_ADDR'];
//if($user!='t.bogdan' && $user!='tgves'){ header('location: ../logout.php'); die(); }
//if(!(preg_match("/79.11/i",$ip))){ header('location: ../logout.php'); die(); }


// $ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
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





$os["0"]='Other';
$os["2"]='Android';
$os["8"]='ChromeOS';
$os["14"]='Linux';
$os["13"]='iOS';
$os["15"]='MacOS';
$os["27"]='WebOS';
$os["28"]='Windows';



// $os["1"]='Windows';
// $os["2"]='Mac OS';
// $os["3"]='Linux';
// $os["4"]='Ubuntu';
// $os["5"]='iOS';
// $os["6"]='Android';
// $os["7"]='BlackBerry OS';
// $os["8"]='Other Mobile OS';
// $os["9"]='Other';
// $os["10"]='iOS Tablet';
// $os["11"]='Android Tablet';
// $os["12"]='Other Tablet OS';
// $os["13"]='PlayStation';
// $os["14"]='Windows Console';
// $os["15"]='Tizen TV';
// $os["16"]='GNU/Linux TV';
// $os["17"]='Windows Tablet';
// $os["18"]='GNU/Linux Desktop';
// $os["19"]='Ubuntu Desktop';





$browser["1"]='Chrome';
$browser["2"]='Edge';
$browser["3"]='Firefox';
$browser["4"]='Safari';
$browser["5"]='Opera';
$browser["6"]='Samsung Browser';
$browser["7"]='Huawei Browser';
$browser["8"]='UC Browser';
$browser["9"]='Webview';
$browser["10"]='Other';





// $browser["1"]='Internet Explorer';
// $browser["2"]='Firefox';
// $browser["3"]='Safari';
// $browser["4"]='Chrome';
// $browser["5"]='Opera';
// $browser["6"]='Netscape';
// $browser["7"]='Maxthon';
// $browser["8"]='Konqueror';
// $browser["9"]='Other';
// $browser["10"]='Webview';
// $browser["11"]='Miui';
// $browser["12"]='Microsoft Edge';
// $browser["13"]='Chrome Mobile';
// $browser["14"]='Mobile Safari';
// $browser["15"]='Opera Mobile';
// $browser["16"]='Android Browser';
// $browser["17"]='Firefox Mobile';
// $browser["18"]='NetFront';
// $browser["19"]='Samsung Browser';
// $browser["20"]='Coc Coc';
// $browser["21"]='Amigo';
// $browser["22"]='Headless Chrome';
// $browser["23"]='Yandex Browser';
// $browser["24"]='UC Browser';
// $browser["25"]='Vivaldi';
// $browser["26"]='IE Mobile';
// $browser["27"]='QQ Browser';
// $browser["28"]='Sogou Explorer';
// $browser["29"]='Avast Secure Browser';
// $browser["30"]='Baidu Spark';
// $browser["31"]='Liebao';
// $browser["32"]='Iron';
// $browser["33"]='MIUI Browser';
// $browser["34"]='Puffin';
// $browser["35"]='Facebook';
// $browser["36"]='ADMantX';
// $browser["37"]='Microsoft Edge (Chromium)';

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
$category["106"]='Hobbies&Interests';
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
$country["IR"]="Iran, Islamic Republic of";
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
$country["SD"]="Sudan";
$country["SR"]="Suriname";
$country["SJ"]="Svalbard and Jan Mayen";
$country["SZ"]="Swaziland";
$country["SE"]="Sweden";
$country["CH"]="Switzerland";
$country["SY"]="Syrian Arab Republic";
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


$countryreverse["Afghanistan"]="AF";
$countryreverse["Aland Islands"]="AX";
$countryreverse["Albania"]="AL";
$countryreverse["Algeria"]="DZ";
$countryreverse["American Samoa"]="AS";
$countryreverse["Andorra"]="AD";
$countryreverse["Angola"]="AO";
$countryreverse["Anguilla"]="AI";
$countryreverse["Anonymous Proxy"]="A1";
$countryreverse["Antarctica"]="AQ";
$countryreverse["Antigua and Barbuda"]="AG";
$countryreverse["Argentina"]="AR";
$countryreverse["Armenia"]="AM";
$countryreverse["Aruba"]="AW";
$countryreverse["Asia/Pacific Region"]="AP";
$countryreverse["Australia"]="AU";
$countryreverse["Austria"]="AT";
$countryreverse["Azerbaijan"]="AZ";
$countryreverse["Bahamas"]="BS";
$countryreverse["Bahrain"]="BH";
$countryreverse["Bangladesh"]="BD";
$countryreverse["Barbados"]="BB";
$countryreverse["Belarus"]="BY";
$countryreverse["Belgium"]="BE";
$countryreverse["Belize"]="BZ";
$countryreverse["Benin"]="BJ";
$countryreverse["Bermuda"]="BM";
$countryreverse["Bhutan"]="BT";
$countryreverse["Bolivia"]="BO";
$countryreverse["Bosnia and Herzegovina"]="BA";
$countryreverse["Botswana"]="BW";
$countryreverse["Bouvet Island"]="BV";
$countryreverse["Brazil"]="BR";
$countryreverse["British Indian Ocean Territory"]="IO";
$countryreverse["Brunei Darussalam"]="BN";
$countryreverse["Bulgaria"]="BG";
$countryreverse["Burkina Faso"]="BF";
$countryreverse["Burundi"]="BI";
$countryreverse["Cambodia"]="KH";
$countryreverse["Cameroon"]="CM";
$countryreverse["Canada"]="CA";
$countryreverse["Cape Verde"]="CV";
$countryreverse["Cayman Islands"]="KY";
$countryreverse["Central African Republic"]="CF";
$countryreverse["Chad"]="TD";
$countryreverse["Chile"]="CL";
$countryreverse["China"]="CN";
$countryreverse["Christmas Island"]="CX";
$countryreverse["Cocos (Keeling) Islands"]="CC";
$countryreverse["Colombia"]="CO";
$countryreverse["Comoros"]="KM";
$countryreverse["Congo"]="CG";
$countryreverse["Congo, The Democratic Republic of the"]="CD";
$countryreverse["Cook Islands"]="CK";
$countryreverse["Costa Rica"]="CR";
$countryreverse["Cote DIvoire"]="CI";
$countryreverse["Croatia"]="HR";
$countryreverse["Cuba"]="CU";
$countryreverse["Cyprus"]="CY";
$countryreverse["Czech Republic"]="CZ";
$countryreverse["Denmark"]="DK";
$countryreverse["Djibouti"]="DJ";
$countryreverse["Dominica"]="DM";
$countryreverse["Dominican Republic"]="DO";
$countryreverse["Ecuador"]="EC";
$countryreverse["Egypt"]="EG";
$countryreverse["El Salvador"]="SV";
$countryreverse["Equatorial Guinea"]="GQ";
$countryreverse["Eritrea"]="ER";
$countryreverse["Estonia"]="EE";
$countryreverse["Ethiopia"]="ET";
$countryreverse["Europe"]="EU";
$countryreverse["Falkland Islands (Malvinas)"]="FK";
$countryreverse["Faroe Islands"]="FO";
$countryreverse["Fiji"]="FJ";
$countryreverse["Finland"]="FI";
$countryreverse["France"]="FR";
$countryreverse["French Guiana"]="GF";
$countryreverse["French Polynesia"]="PF";
$countryreverse["French Southern Territories"]="TF";
$countryreverse["Gabon"]="GA";
$countryreverse["Gambia"]="GM";
$countryreverse["Georgia"]="GE";
$countryreverse["Germany"]="DE";
$countryreverse["Ghana"]="GH";
$countryreverse["Gibraltar"]="GI";
$countryreverse["Greece"]="GR";
$countryreverse["Greenland"]="GL";
$countryreverse["Grenada"]="GD";
$countryreverse["Guadeloupe"]="GP";
$countryreverse["Guam"]="GU";
$countryreverse["Guatemala"]="GT";
$countryreverse["Guernsey"]="GG";
$countryreverse["Guinea"]="GN";
$countryreverse["Guinea-Bissau"]="GW";
$countryreverse["Guyana"]="GY";
$countryreverse["Haiti"]="HT";
$countryreverse["Heard Island and McDonald Islands"]="HM";
$countryreverse["Holy See (Vatican City State)"]="VA";
$countryreverse["Honduras"]="HN";
$countryreverse["Hong Kong"]="HK";
$countryreverse["Hungary"]="HU";
$countryreverse["Iceland"]="IS";
$countryreverse["India"]="IN";
$countryreverse["Indonesia"]="ID";
$countryreverse["Iran, Islamic Republic of"]="IR";
$countryreverse["Iraq"]="IQ";
$countryreverse["Ireland"]="IE";
$countryreverse["Isle of Man"]="IM";
$countryreverse["Israel"]="IL";
$countryreverse["Italy"]="IT";
$countryreverse["Jamaica"]="JM";
$countryreverse["Japan"]="JP";
$countryreverse["Jersey"]="JE";
$countryreverse["Jordan"]="JO";
$countryreverse["Kazakhstan"]="KZ";
$countryreverse["Kenya"]="KE";
$countryreverse["Kiribati"]="KI";
$countryreverse["Korea, Democratic People`s Republic of"]="KP";
$countryreverse["Korea, Republic of"]="KR";
$countryreverse["Kosovo"]="XK";
$countryreverse["Kuwait"]="KW";
$countryreverse["Kyrgyzstan"]="KG";
$countryreverse["Lao People`s Democratic Republic"]="LA";
$countryreverse["Latvia"]="LV";
$countryreverse["Lebanon"]="LB";
$countryreverse["Lesotho"]="LS";
$countryreverse["Liberia"]="LR";
$countryreverse["Libyan Arab Jamahiriya"]="LY";
$countryreverse["Liechtenstein"]="LI";
$countryreverse["Lithuania"]="LT";
$countryreverse["Luxembourg"]="LU";
$countryreverse["Macau"]="MO";
$countryreverse["Macedonia"]="MK";
$countryreverse["Madagascar"]="MG";
$countryreverse["Malawi"]="MW";
$countryreverse["Malaysia"]="MY";
$countryreverse["Maldives"]="MV";
$countryreverse["Mali"]="ML";
$countryreverse["Malta"]="MT";
$countryreverse["Marshall Islands"]="MH";
$countryreverse["Martinique"]="MQ";
$countryreverse["Mauritania"]="MR";
$countryreverse["Mauritius"]="MU";
$countryreverse["Mayotte"]="YT";
$countryreverse["Mexico"]="MX";
$countryreverse["Micronesia, Federated States of"]="FM";
$countryreverse["Moldova, Republic of"]="MD";
$countryreverse["Monaco"]="MC";
$countryreverse["Mongolia"]="MN";
$countryreverse["Montenegro"]="ME";
$countryreverse["Montserrat"]="MS";
$countryreverse["Morocco"]="MA";
$countryreverse["Mozambique"]="MZ";
$countryreverse["Myanmar"]="MM";
$countryreverse["Namibia"]="NA";
$countryreverse["Nauru"]="NR";
$countryreverse["Nepal"]="NP";
$countryreverse["Netherlands"]="NL";
$countryreverse["Netherlands Antilles"]="AN";
$countryreverse["New Caledonia"]="NC";
$countryreverse["New Zealand"]="NZ";
$countryreverse["Nicaragua"]="NI";
$countryreverse["Niger"]="NE";
$countryreverse["Nigeria"]="NG";
$countryreverse["Niue"]="NU";
$countryreverse["Norfolk Island"]="NF";
$countryreverse["Northern Mariana Islands"]="MP";
$countryreverse["Norway"]="NO";
$countryreverse["Oman"]="OM";
$countryreverse["Pakistan"]="PK";
$countryreverse["Palau"]="PW";
$countryreverse["Palestinian Territory, Occupied"]="PS";
$countryreverse["Panama"]="PA";
$countryreverse["Papua New Guinea"]="PG";
$countryreverse["Paraguay"]="PY";
$countryreverse["Peru"]="PE";
$countryreverse["Philippines"]="PH";
$countryreverse["Pitcairn Islands"]="PN";
$countryreverse["Poland"]="PL";
$countryreverse["Portugal"]="PT";
$countryreverse["Puerto Rico"]="PR";
$countryreverse["Qatar"]="QA";
$countryreverse["Reunion"]="RE";
$countryreverse["Romania"]="RO";
$countryreverse["Russian Federation"]="RU";
$countryreverse["Rwanda"]="RW";
$countryreverse["Saint Barthelemy"]="BL";
$countryreverse["Saint Helena"]="SH";
$countryreverse["Saint Kitts and Nevis"]="KN";
$countryreverse["Saint Lucia"]="LC";
$countryreverse["Saint Martin"]="MF";
$countryreverse["Saint Pierre and Miquelon"]="PM";
$countryreverse["Saint Vincent and the Grenadines"]="VC";
$countryreverse["Samoa"]="WS";
$countryreverse["San Marino"]="SM";
$countryreverse["Sao Tome and Principe"]="ST";
$countryreverse["Satellite Provider"]="A2";
$countryreverse["Saudi Arabia"]="SA";
$countryreverse["Senegal"]="SN";
$countryreverse["Serbia"]="RS";
$countryreverse["Seychelles"]="SC";
$countryreverse["Sierra Leone"]="SL";
$countryreverse["Singapore"]="SG";
$countryreverse["Slovakia"]="SK";
$countryreverse["Slovenia"]="SI";
$countryreverse["Solomon Islands"]="SB";
$countryreverse["Somalia"]="SO";
$countryreverse["South Africa"]="ZA";
$countryreverse["South Georgia and the South Sandwich Islands"]="GS";
$countryreverse["Spain"]="ES";
$countryreverse["Sri Lanka"]="LK";
$countryreverse["Sudan"]="SD";
$countryreverse["Suriname"]="SR";
$countryreverse["Svalbard and Jan Mayen"]="SJ";
$countryreverse["Swaziland"]="SZ";
$countryreverse["Sweden"]="SE";
$countryreverse["Switzerland"]="CH";
$countryreverse["Syrian Arab Republic"]="SY";
$countryreverse["Taiwan"]="TW";
$countryreverse["Tajikistan"]="TJ";
$countryreverse["Tanzania, United Republic of"]="TZ";
$countryreverse["Thailand"]="TH";
$countryreverse["Timor-Leste"]="TL";
$countryreverse["Togo"]="TG";
$countryreverse["Tokelau"]="TK";
$countryreverse["Tonga"]="TO";
$countryreverse["Trinidad and Tobago"]="TT";
$countryreverse["Tunisia"]="TN";
$countryreverse["Turkey"]="TR";
$countryreverse["Turkmenistan"]="TM";
$countryreverse["Turks and Caicos Islands"]="TC";
$countryreverse["Tuvalu"]="TV";
$countryreverse["Uganda"]="UG";
$countryreverse["Ukraine"]="UA";
$countryreverse["United Arab Emirates"]="AE";
$countryreverse["United Kingdom"]="GB";
$countryreverse["United States"]="US";
$countryreverse["United States Minor Outlying Islands"]="UM";
$countryreverse["Uruguay"]="UY";
$countryreverse["Uzbekistan"]="UZ";
$countryreverse["Vanuatu"]="VU";
$countryreverse["Venezuela"]="VE";
$countryreverse["Vietnam"]="VN";
$countryreverse["Virgin Islands, British"]="VG";
$countryreverse["Virgin Islands, U.S."]="VI";
$countryreverse["Wallis and Futuna"]="WF";
$countryreverse["Western Sahara"]="EH";
$countryreverse["Yemen"]="YE";
$countryreverse["Zambia"]="ZM";
$countryreverse["Zimbabwe"]="ZW";
?>