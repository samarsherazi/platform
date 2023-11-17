<?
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
            



function get_operatingsystem($i){
    $os["1"]='Windows';
    $os["2"]='Mac OS';
    $os["3"]='Linux';
    $os["4"]='Ubuntu';
    $os["5"]='iOS';
    $os["6"]='Android';
    $os["7"]='BlackBerry OS';
    $os["8"]='Other Mobile OS';
    $os["9"]='Other';
    return $os[$i];
}

function get_browsersystem($i){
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
    return $browser[$i];
}

function get_origin($i){
    $origin["1"]='Search engine';
    $origin["2"]='Social network';
    $origin["3"]='In-site link';
    $origin["4"]='Direct visit';
    $origin["5"]='External link';
    return $origin[$i];
}

function get_category($i){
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
    return $category[$i];
}

function get_country($i){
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

return $country[$i];
}


$stat = ($_REQUEST['stat'] == "Denied") ? "paused":$_REQUEST['stat'];
     //$stat = "active";

        // DB table to use
        $table = 'publishers';

        // Table's primary key
        $primaryKey = 'id';

        // Array of database columns which should be read and sent back to DataTables.
        // The `db` parameter represents the column name in the database, while the `dt`
        // parameter represents the DataTables column identifier. In this case simple
        // indexes

    #ID Adexchangeid    Adxpublisherid  Adxpublisherfeedid  Compliance level    Allow Adult Publisher Revshare  Status
        $feedid_display = $row["adxpublisherfeedid_display"] != "" ? $row["adxpublisherfeedid_display"] : $row["adxpublisherfeedid"];
        
      



        $columns = array(

          
            array( 'db' => 'id', 'dt' => 0, 'formatter' => function( $d, $row ) { return '<input type="hidden" id="dmn1" name="dmn1" value="'.$d.'"><div class="deascuns"></div>';}, ),

             array( 'db' => 'id', 'dt' => 1, 'formatter' => function( $d, $row ) { 
                
                if($d<0)
                {
                    return ' <a id="b1" href="websites_not_update.php?id='.$d.'" data-toggle="modal" data-target=".bs-modal" class="btn btn-sm btn-default " title="Visits" style="margin-right:8px;"><i class="fa fa-eye"></i></a>
                    <a id="b2" href="websites_not_update.php?id='.$d .'" data-toggle="modal" data-target=".bs-modal" class="btn btn-sm btn-default " title="Countries"><i class="fa fa-globe"></i></a>
                     <a id="b10" class="btn btn-sm btn-default pull-left " data-toggle="modal" data-target=".bs-modal" style="margin-left:8px;" href="websites_not_update.php?id='.$d .'"><i class="fa fa-pencil"></i></a>';
        
                }
                else
                {
                    return ' <a id="b1" href="websites_visits.php?id='.$d.'" data-toggle="modal" data-target=".bs-modal" class="btn btn-sm btn-default " title="Visits" style="margin-right:8px;"><i class="fa fa-eye"></i></a>
                    <a id="b2" href="websites_countries.php?id='.$d .'" data-toggle="modal" data-target=".bs-modal" class="btn btn-sm btn-default " title="Countries"><i class="fa fa-globe"></i></a>
                     <a id="b10" class="btn btn-sm btn-default pull-left " style="margin-left:8px;" href="websites_edit.php?id='.$d .'"><i class="fa fa-pencil"></i></a>';
        
                }
                            
            }, ),
             

           

            array( 'db' => 'id', 'dt' => 2, 'formatter' => function( $d, $row ) { 
                    if($d > 0){ 
                        return $d ;
                    }else{
                        return "Unknown Publishers";
                    }
                },),
          //  array( 'db' => 'id', 'dt' => 2 ),
            array( 'db' => 'publishername', 'dt' => 3 ),
            //array( 'db' => 'publishername', 'dt' => 3, 'formatter' => function( $d, $row ) { return '<span>'.($row["publishername"] != "" ? $row["publishername"]." (".$row["adxpublisherid"].")" : $row["adxpublisherid"]).'</span>'; }, ),
            array( 'db' => 'adxpublisherfeedid_display', 'dt' => 4, 'formatter' => function( $d, $row ) { return '<span>'.($row["adxpublisherfeedid_display"] != "" ? $row["adxpublisherfeedid_display"] : $row["adxpublisherfeedid"]).'</span>'; }, ),
           array( 'db' => 'publisherfeedname', 'dt' => 5 ),
            array( 'db' => 'complancelevel', 'dt' => 6),
            array( 'db' => 'allowadult', 'dt' => 7, 'formatter' => function( $d, $row ) { return '<span>'.($row["allowadult"] == "1" ? 'Adult' : 'MS').'</span>'; }, ),
        );
   
        // SQL server connection information
        $sql_details = array(
            'user' => 'pads_popeyeads_web',
            'pass' => 'p0p3y3ads',
            'db'   => 'popeyeads_web_db',
            'host' => '192.168.0.3'
        );
        
        $extraCondition.= "`status`='".$stat."'";
       // $extraCondition.= "`id` > 0 AND `status`='".$stat."'";


/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * If you just want to use the basic configuration for DataTables with PHP
 * server-side, there is no need to edit below this line.
 */

        require( 'ssp.class.php' );

      echo json_encode(
          SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraCondition )
      );
                            
















                                
?>