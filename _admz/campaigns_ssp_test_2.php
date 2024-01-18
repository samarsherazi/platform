<?
function email_is_valid($email)
{
    return preg_match('/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}$/i', $email);
}


function trim_text($input, $width)
{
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


function get_operatingsystem($i)
{
    $os["1"] = 'Windows';
    $os["2"] = 'Mac OS';
    $os["3"] = 'Linux';
    $os["4"] = 'Ubuntu';
    $os["5"] = 'iOS';
    $os["6"] = 'Android';
    $os["7"] = 'BlackBerry OS';
    $os["8"] = 'Other Mobile OS';
    $os["9"] = 'Other';
    return $os[$i];
}

function get_browsersystem($i)
{
    $browser["1"] = 'Internet Explorer';
    $browser["2"] = 'Firefox';
    $browser["3"] = 'Safari';
    $browser["4"] = 'Chrome';
    $browser["5"] = 'Opera';
    $browser["6"] = 'Netscape';
    $browser["7"] = 'Maxthon';
    $browser["8"] = 'Konqueror';
    $browser["9"] = 'Other';
    $browser["10"] = 'Webview';
    $browser["11"] = 'Miui';
    $browser["12"] = 'Microsoft Edge';
    $browser["13"] = 'Chrome Mobile';
    $browser["14"] = 'Mobile Safari';
    $browser["15"] = 'Opera Mobile';
    $browser["16"] = 'Android Browser';
    $browser["17"] = 'Firefox Mobile';
    return $browser[$i];
}

function get_origin($i)
{
    $origin["1"] = 'Search engine';
    $origin["2"] = 'Social network';
    $origin["3"] = 'In-site link';
    $origin["4"] = 'Direct visit';
    $origin["5"] = 'External link';
    return $origin[$i];
}

function get_category($i)
{
    $category["1"] = 'Adult';
    $category["2"] = 'Arts';
    $category["3"] = 'Automotive/Auto';
    $category["4"] = 'Blog/Chat/Forum';
    $category["5"] = 'Business/Finance';
    $category["7"] = 'Childrens';
    $category["8"] = 'Classifieds';
    $category["6"] = 'Computers';
    $category["9"] = 'Dating';
    $category["10"] = 'Diet/Fitness';
    $category["15"] = 'Downloads';
    $category["11"] = 'Education';
    $category["12"] = 'Entertainment';
    $category["13"] = 'Family';
    $category["14"] = 'Flowers/Greetings';
    $category["41"] = 'Gambling/Casino';
    $category["16"] = 'Games';
    $category["17"] = 'Health';
    $category["18"] = 'Hobbies/Leisure/Special Interests';
    $category["19"] = 'Home/Gardening';
    $category["20"] = 'Image Sharing/Hosting';
    $category["21"] = 'IT/Webmasters';
    $category["22"] = 'Men';
    $category["23"] = 'Movies';
    $category["24"] = 'Music';
    $category["25"] = 'News';
    $category["40"] = 'Other';
    $category["26"] = 'Pets';
    $category["27"] = 'Real Estate';
    $category["28"] = 'Religion/Spirituality';
    $category["29"] = 'Restaurants/Food';
    $category["30"] = 'Science/Technology';
    $category["31"] = 'Search';
    $category["32"] = 'Shopping';
    $category["33"] = 'Social Networking';
    $category["34"] = 'Sports';
    $category["35"] = 'Streaming/Video';
    $category["36"] = 'Style/Fashion';
    $category["37"] = 'Television';
    $category["38"] = 'Travel';
    $category["39"] = 'Women';
    return $category[$i];
}

function get_country($i)
{
    $country["AF"] = "Afghanistan";
    $country["AX"] = "Aland Islands";
    $country["AL"] = "Albania";
    $country["DZ"] = "Algeria";
    $country["AS"] = "American Samoa";
    $country["AD"] = "Andorra";
    $country["AO"] = "Angola";
    $country["AI"] = "Anguilla";
    $country["A1"] = "Anonymous Proxy";
    $country["AQ"] = "Antarctica";
    $country["AG"] = "Antigua and Barbuda";
    $country["AR"] = "Argentina";
    $country["AM"] = "Armenia";
    $country["AW"] = "Aruba";
    $country["AP"] = "Asia/Pacific Region";
    $country["AU"] = "Australia";
    $country["AT"] = "Austria";
    $country["AZ"] = "Azerbaijan";
    $country["BS"] = "Bahamas";
    $country["BH"] = "Bahrain";
    $country["BD"] = "Bangladesh";
    $country["BB"] = "Barbados";
    $country["BY"] = "Belarus";
    $country["BE"] = "Belgium";
    $country["BZ"] = "Belize";
    $country["BJ"] = "Benin";
    $country["BM"] = "Bermuda";
    $country["BT"] = "Bhutan";
    $country["BO"] = "Bolivia";
    $country["BA"] = "Bosnia and Herzegovina";
    $country["BW"] = "Botswana";
    $country["BV"] = "Bouvet Island";
    $country["BR"] = "Brazil";
    $country["IO"] = "British Indian Ocean Territory";
    $country["BN"] = "Brunei Darussalam";
    $country["BG"] = "Bulgaria";
    $country["BF"] = "Burkina Faso";
    $country["BI"] = "Burundi";
    $country["KH"] = "Cambodia";
    $country["CM"] = "Cameroon";
    $country["CA"] = "Canada";
    $country["CV"] = "Cape Verde";
    $country["KY"] = "Cayman Islands";
    $country["CF"] = "Central African Republic";
    $country["TD"] = "Chad";
    $country["CL"] = "Chile";
    $country["CN"] = "China";
    $country["CX"] = "Christmas Island";
    $country["CC"] = "Cocos (Keeling) Islands";
    $country["CO"] = "Colombia";
    $country["KM"] = "Comoros";
    $country["CG"] = "Congo";
    $country["CD"] = "Congo, The Democratic Republic of the";
    $country["CK"] = "Cook Islands";
    $country["CR"] = "Costa Rica";
    $country["CI"] = "Cote DIvoire";
    $country["HR"] = "Croatia";
    $country["CU"] = "Cuba";
    $country["CY"] = "Cyprus";
    $country["CZ"] = "Czech Republic";
    $country["DK"] = "Denmark";
    $country["DJ"] = "Djibouti";
    $country["DM"] = "Dominica";
    $country["DO"] = "Dominican Republic";
    $country["EC"] = "Ecuador";
    $country["EG"] = "Egypt";
    $country["SV"] = "El Salvador";
    $country["GQ"] = "Equatorial Guinea";
    $country["ER"] = "Eritrea";
    $country["EE"] = "Estonia";
    $country["ET"] = "Ethiopia";
    $country["EU"] = "Europe";
    $country["FK"] = "Falkland Islands (Malvinas)";
    $country["FO"] = "Faroe Islands";
    $country["FJ"] = "Fiji";
    $country["FI"] = "Finland";
    $country["FR"] = "France";
    $country["GF"] = "French Guiana";
    $country["PF"] = "French Polynesia";
    $country["TF"] = "French Southern Territories";
    $country["GA"] = "Gabon";
    $country["GM"] = "Gambia";
    $country["GE"] = "Georgia";
    $country["DE"] = "Germany";
    $country["GH"] = "Ghana";
    $country["GI"] = "Gibraltar";
    $country["GR"] = "Greece";
    $country["GL"] = "Greenland";
    $country["GD"] = "Grenada";
    $country["GP"] = "Guadeloupe";
    $country["GU"] = "Guam";
    $country["GT"] = "Guatemala";
    $country["GG"] = "Guernsey";
    $country["GN"] = "Guinea";
    $country["GW"] = "Guinea-Bissau";
    $country["GY"] = "Guyana";
    $country["HT"] = "Haiti";
    $country["HM"] = "Heard Island and McDonald Islands";
    $country["VA"] = "Holy See (Vatican City State)";
    $country["HN"] = "Honduras";
    $country["HK"] = "Hong Kong";
    $country["HU"] = "Hungary";
    $country["IS"] = "Iceland";
    $country["IN"] = "India";
    $country["ID"] = "Indonesia";
    $country["IR"] = "Iran, Islamic Republic of";
    $country["IQ"] = "Iraq";
    $country["IE"] = "Ireland";
    $country["IM"] = "Isle of Man";
    $country["IL"] = "Israel";
    $country["IT"] = "Italy";
    $country["JM"] = "Jamaica";
    $country["JP"] = "Japan";
    $country["JE"] = "Jersey";
    $country["JO"] = "Jordan";
    $country["KZ"] = "Kazakhstan";
    $country["KE"] = "Kenya";
    $country["KI"] = "Kiribati";
    $country["KP"] = "Korea, Democratic People`s Republic of";
    $country["KR"] = "Korea, Republic of";
    $country["XK"] = "Kosovo";
    $country["KW"] = "Kuwait";
    $country["KG"] = "Kyrgyzstan";
    $country["LA"] = "Lao People`s Democratic Republic";
    $country["LV"] = "Latvia";
    $country["LB"] = "Lebanon";
    $country["LS"] = "Lesotho";
    $country["LR"] = "Liberia";
    $country["LY"] = "Libyan Arab Jamahiriya";
    $country["LI"] = "Liechtenstein";
    $country["LT"] = "Lithuania";
    $country["LU"] = "Luxembourg";
    $country["MO"] = "Macau";
    $country["MK"] = "Macedonia";
    $country["MG"] = "Madagascar";
    $country["MW"] = "Malawi";
    $country["MY"] = "Malaysia";
    $country["MV"] = "Maldives";
    $country["ML"] = "Mali";
    $country["MT"] = "Malta";
    $country["MH"] = "Marshall Islands";
    $country["MQ"] = "Martinique";
    $country["MR"] = "Mauritania";
    $country["MU"] = "Mauritius";
    $country["YT"] = "Mayotte";
    $country["MX"] = "Mexico";
    $country["FM"] = "Micronesia, Federated States of";
    $country["MD"] = "Moldova, Republic of";
    $country["MC"] = "Monaco";
    $country["MN"] = "Mongolia";
    $country["ME"] = "Montenegro";
    $country["MS"] = "Montserrat";
    $country["MA"] = "Morocco";
    $country["MZ"] = "Mozambique";
    $country["MM"] = "Myanmar";
    $country["NA"] = "Namibia";
    $country["NR"] = "Nauru";
    $country["NP"] = "Nepal";
    $country["NL"] = "Netherlands";
    $country["AN"] = "Netherlands Antilles";
    $country["NC"] = "New Caledonia";
    $country["NZ"] = "New Zealand";
    $country["NI"] = "Nicaragua";
    $country["NE"] = "Niger";
    $country["NG"] = "Nigeria";
    $country["NU"] = "Niue";
    $country["NF"] = "Norfolk Island";
    $country["MP"] = "Northern Mariana Islands";
    $country["NO"] = "Norway";
    $country["OM"] = "Oman";
    $country["PK"] = "Pakistan";
    $country["PW"] = "Palau";
    $country["PS"] = "Palestinian Territory, Occupied";
    $country["PA"] = "Panama";
    $country["PG"] = "Papua New Guinea";
    $country["PY"] = "Paraguay";
    $country["PE"] = "Peru";
    $country["PH"] = "Philippines";
    $country["PN"] = "Pitcairn Islands";
    $country["PL"] = "Poland";
    $country["PT"] = "Portugal";
    $country["PR"] = "Puerto Rico";
    $country["QA"] = "Qatar";
    $country["RE"] = "Reunion";
    $country["RO"] = "Romania";
    $country["RU"] = "Russian Federation";
    $country["RW"] = "Rwanda";
    $country["BL"] = "Saint Barthelemy";
    $country["SH"] = "Saint Helena";
    $country["KN"] = "Saint Kitts and Nevis";
    $country["LC"] = "Saint Lucia";
    $country["MF"] = "Saint Martin";
    $country["PM"] = "Saint Pierre and Miquelon";
    $country["VC"] = "Saint Vincent and the Grenadines";
    $country["WS"] = "Samoa";
    $country["SM"] = "San Marino";
    $country["ST"] = "Sao Tome and Principe";
    $country["A2"] = "Satellite Provider";
    $country["SA"] = "Saudi Arabia";
    $country["SN"] = "Senegal";
    $country["RS"] = "Serbia";
    $country["SC"] = "Seychelles";
    $country["SL"] = "Sierra Leone";
    $country["SG"] = "Singapore";
    $country["SK"] = "Slovakia";
    $country["SI"] = "Slovenia";
    $country["SB"] = "Solomon Islands";
    $country["SO"] = "Somalia";
    $country["ZA"] = "South Africa";
    $country["GS"] = "South Georgia and the South Sandwich Islands";
    $country["ES"] = "Spain";
    $country["LK"] = "Sri Lanka";
    $country["SD"] = "Sudan";
    $country["SR"] = "Suriname";
    $country["SJ"] = "Svalbard and Jan Mayen";
    $country["SZ"] = "Swaziland";
    $country["SE"] = "Sweden";
    $country["CH"] = "Switzerland";
    $country["SY"] = "Syrian Arab Republic";
    $country["TW"] = "Taiwan";
    $country["TJ"] = "Tajikistan";
    $country["TZ"] = "Tanzania, United Republic of";
    $country["TH"] = "Thailand";
    $country["TL"] = "Timor-Leste";
    $country["TG"] = "Togo";
    $country["TK"] = "Tokelau";
    $country["TO"] = "Tonga";
    $country["TT"] = "Trinidad and Tobago";
    $country["TN"] = "Tunisia";
    $country["TR"] = "Turkey";
    $country["TM"] = "Turkmenistan";
    $country["TC"] = "Turks and Caicos Islands";
    $country["TV"] = "Tuvalu";
    $country["UG"] = "Uganda";
    $country["UA"] = "Ukraine";
    $country["AE"] = "United Arab Emirates";
    $country["GB"] = "United Kingdom";
    $country["US"] = "United States";
    $country["UM"] = "United States Minor Outlying Islands";
    $country["UY"] = "Uruguay";
    $country["UZ"] = "Uzbekistan";
    $country["VU"] = "Vanuatu";
    $country["VE"] = "Venezuela";
    $country["VN"] = "Vietnam";
    $country["VG"] = "Virgin Islands, British";
    $country["VI"] = "Virgin Islands, U.S.";
    $country["WF"] = "Wallis and Futuna";
    $country["EH"] = "Western Sahara";
    $country["YE"] = "Yemen";
    $country["ZM"] = "Zambia";
    $country["ZW"] = "Zimbabwe";

    return $country[$i];
}


$stat = $_REQUEST['stat'];
$advertiser = $_REQUEST['advertiser'];
$sear = $_REQUEST['sear'];


// var_dump($search);exit;


// DB table to use
$table = 'campaigns';

// JOIN query
$joinQuery = " FROM {$table} LEFT JOIN `categories` ON `categories`.`id`={$table}.`category` ";

// Table's primary key
$primaryKey = 'campaigns`.`id';

// Array of database columns which should be read and sent back to DataTables.
// The `db` parameter represents the column name in the database, while the `dt`
// parameter represents the DataTables column identifier. In this case simple
// indexes
$columns = array(
    array('db' => 'campaigns.id', 'dt' => 0, 'field' => 'id', 'as' => 'id', 'formatter' => function ($d, $row) {
        return '<input type="checkbox" name="multiselectcheckbox" class="multidelete" value="' . $row['id'] . '"/>';
    },),
    array('db' => 'campaigns.id', 'dt' => 1, 'field' => 'id', 'as' => 'id', 'formatter' => function ($d, $row) {


        return '<div class="actiontblbtns">
                        <a class="btn btn-sm btn-default js-btn-tooltip editbtn" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Edit" href="account_advertiser_edit_campaign.php?id=' . $row["id"] . '"><i class="fa fa-pencil fa-fw"></i></a>
                        <a  class="btn btn-sm btn-default b10 js-btn-tooltip copybtn" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Clone"  href="#"><input type="hidden" value="' . $row["id"] . '" />  <i class="fa fa-copy fa-fw"></i></a>
                        <a class="btn btn-sm btn-default js-btn-tooltip deletebtn" data-toggle="tooltip" data-placement="right" data-custom-class="tooltip-primary" title="Shows who and when the campaign was edited" href="/_admz/campaigns_logs.php?cid=' . $row["id"] . '"><i class="fa fa-bullseye fa-fw"></i></a>

                        <a class="btn btn-sm btn-default js-btn-tooltip deletebtn" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Delete" href="/action_campaign_delete.php?id=' . $row["id"] . '"><i style="color:#f14444;" class="fa fa-times fa-fw"></i></a>

                    </div>';
    },),
    array('db' => 'campaigns.id', 'dt' => 2, 'field' => 'id', 'as' => 'id', 'formatter' => function ($d, $row) {
        if ($row["status"] == "Active") {

            return '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select status_change"><option  disabled selected >Active</option>
                    <option value="Paused">Paused</option></select>';

        } elseif ($row["status"] == "Paused" && $row["previous_status"] != "Out of funds" && $row["previous_status"] != "Denied") {
            return '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select status_change"><option value="Active">Active</option>
                    <option  disabled selected >Paused</option></select>';

        } elseif ($row["status"] == "Out of funds" || $row["status"] == "Daily Budget Cap Reached" || $row["status"] == "Daily Impression Cap Reached" || $row["status"] == "Advertiser Budget Reached" || $row["status"] == "Campaign Budget Reached") {
            return '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select status_change"><option disabled selected  >' . $row["status"] . '</option>
                    <option value="Paused" >Paused</option></select>';

        } elseif ($row["status"] == "Denied" || $row["status"] == "Pending") {
            return '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select status_change"><option value="Active" >Active</option>
                    <option disabled selected  value="Paused" >' . $row["status"] . '</option></select>';

        } else {
            return '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select">
                    <option disabled>Active</option>
                    <option disabled selected>Paused</option></select>';
            // echo $row["status"];
        }


    },

    ),
    array('db' => 'campaigns.id', 'dt' => 3, 'field' => 'id', 'as' => 'id', 'formatter' => function ($d, $row) {


        if (($row["status"] != "Denied") && ($row["status"] != "Pending")) {

            return '
                        <div class="enableanddisbaleswitch">
                            <label class="switch">
                                <input type="hidden" class="campainname_id" value=' . $row["id"] . ' />
                              <input type="checkbox" class="approve_deny" checked="checked" id = "approve_deny_' . $row["id"] . '" >
                              <span class="slider round"></span>
                            </label>
                        </div>
                        ';


        } else {

            return '<div class="enableanddisbaleswitch">
                            <label class="switch">
                                <input type="hidden" class="campainname_id" value=' . $row["id"] . ' />
                              <input type="checkbox" class="approve_deny" id = "approve_deny_' . $row["id"] . '">
                              <span class="slider round"></span>
                            </label>
                        </div>
                        ';

        }


    },
    ),
    array('db' => 'campaigns.id', 'dt' => 4, 'field' => 'id', 'as' => 'id'),

    array('db' => 'username', 'dt' => 5, 'formatter' => function ($d, $row) {
        return '<a href="/_admz/users.php?username=' . $row["username"] . '" target=_blank>' . substr($row["username"], 0, 32) . '</a>';
    },

    ),

    array('db' => 'categories.categoryname', 'dt' => 6, 'formatter' => function ($d, $row) {
        return $row['categoryname'];
    }),

    // array( 'db' => 'title', 'dt' => 6, 'formatter' => function( $d, $row ) { return '<a href="../account_advertiser_edit_campaign.php?id='.$row["id"].'" target=_blank>'.substr($d,0,40).'</a>'; },
    array('db' => 'title', 'dt' => 7, 'formatter' => function ($d, $row) {
        return '<a href="/_admz/account_advertiser_edit_campaign.php?id=' . $row["id"] . '" target=_blank>' . $row['title'] . '</a><span>' . $row['title'] . '</span>';
    },

    ),


    // array( 'db' => 'url', 'dt' => 7, 'formatter' => function( $d, $row ) { return '<a href="'.$d.'" target=_blank>'.substr($d,0,32).'</a>'; }, ),
    array('db' => 'url', 'dt' => 8, 'formatter' => function ($d, $row) {
        return '<a class="hurl" href="' . htmlspecialchars_decode($row['url'], ENT_QUOTES) . '" target=_blank>' . htmlspecialchars_decode($row['url'], ENT_QUOTES) . '</a><span>' . htmlspecialchars_decode($row['url'], ENT_QUOTES) . '</span>';
    },),

    array('db' => 'cpm', 'dt' => 9, 'formatter' => function ($d, $row) {
        return number_format($row['cpm'], 2);
    },),

    array('db' => 'budget', 'dt' => 10, 'formatter' => function ($d, $row) {
        if ($row["campaign_budget"] == '0') {
            return '-';
        } else {
            return number_format($row['budget'], 2);
        }
    },
    ),

    array('db' => 'imp', 'dt' => 11, 'formatter' => function ($d, $row) {
        return number_format($row['imp']);
    },),
    array('db' => 'today_spent', 'dt' => 12, 'formatter' => function ($d, $row) {
        return number_format($row['today_spent'], 2);
    },),
    array('db' => 'status', 'dt' => 13, 'formatter' => function ($d, $row) {
        return " <input type='hidden' class='status_id' value=" . $row['id'] . " /><div class='status'>{$row['status']}</div>";
    }),
    array('db' => 'country', 'dt' => 14, 'formatter' => function ($d, $row) {
        return '<div class="deascuns" style="display:none;">' . $row['country'] . '</div>';
    },),
    array('db' => 'daily_limit_cross', 'dt' => 15, 'formatter' => function ($d, $row) {
        return '<div class="deascuns" style="display:none;">' . $row['daily_limit_cross'] . '</div>';
    },),
    array('db' => 'advertiser_limit_cross', 'dt' => 16, 'formatter' => function ($d, $row) {
        return '<div class="deascuns" style="display:none;">' . $row['advertiser_limit_cross'] . '</div>';
    },),
    array('db' => 'campaign_budget', 'dt' => 17, 'formatter' => function ($d, $row) {
        return  $row['campaign_budget'];
    }),
//    array('db' => 'categories.id', 'dt' => 18, 'field' => 'category_id', 'as' => 'category_id')
);

// SQL server connection information
$sql_details = array(
    'user' => 'pads_popeyeads_web',
    'pass' => 'p0p3y3ads',
    'db' => 'popeyeads_web_db',
    'host' => '192.168.0.3'
);

//print(json_encode($stat));exit;Pau


if ($stat == 'Active') {
    $extraCondition = " (`status`='Active')";
} else if ($stat == 'Paused') {
    $extraCondition = " (`status`='Paused')";
} else if ($stat == 'daily limit reached') {
    $extraCondition = " `status` = 'Out of funds' AND  `daily_limit_cross`= 1";
} else if ($stat == 'advertiser limit reached') {
    $extraCondition = " `status` = 'Out of funds' AND  `advertiser_limit_cross`= 1";
} else if ($stat == 'Out of funds') {
    $extraCondition = " `status`='" . $stat . "' AND `daily_limit_cross`= 0";
} else if ($stat == 'Denied') {
    $extraCondition = " (`status`='Denied')";
} else if ($stat == 'Pending') {
    $extraCondition = " (`status`='Pending')";
} //new statusses
else if ($stat == 'Campaign Budget Reached') {
    $extraCondition = " `status` = 'Campaign Budget Reached'";
} else if ($stat == 'Advertiser Budget Reached') {
    $extraCondition = " `status`='Advertiser Budget Reached'";
} else if ($stat == 'Daily Impression Cap Reached') {
    $extraCondition = " (`status`='Daily Impression Cap Reached')";
} else if ($stat == 'Daily Budget Cap Reached') {
    $extraCondition = " (`status`='Daily Budget Cap Reached')";
} //
else {
    $extraCondition = " (`status`!='Active')";
}

// $extraCondition .= " AND `id` > 0 ";

if ($advertiser) {
    $extraCondition .= " AND `username` = '" . $advertiser . "' ";
}

if ($sear) {
    // $condition = $daterangeclause ? 'AND' : 'WHERE';
    $extraCondition .= " AND CONCAT_WS('', username, title) LIKE '%" . $sear . "%'";

}


// echo($extraCondition);


/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * If you just want to use the basic configuration for DataTables with PHP
 * server-side, there is no need to edit below this line.
 */

require('ssp.class.php');


function safe_json_encode($value)
{
    if (version_compare(PHP_VERSION, '5.4.0') >= 0) {
        $encoded = json_encode($value, JSON_PRETTY_PRINT);
    } else {
        $encoded = json_encode($value);
    }
    switch (json_last_error()) {
        case JSON_ERROR_NONE:
            return $encoded;
        case JSON_ERROR_DEPTH:
            return 'Maximum stack depth exceeded'; // or trigger_error() or throw new Exception()
        case JSON_ERROR_STATE_MISMATCH:
            return 'Underflow or the modes mismatch'; // or trigger_error() or throw new Exception()
        case JSON_ERROR_CTRL_CHAR:
            return 'Unexpected control character found';
        case JSON_ERROR_SYNTAX:
            return 'Syntax error, malformed JSON'; // or trigger_error() or throw new Exception()
        case JSON_ERROR_UTF8:
            $clean = utf8ize($value);
            return safe_json_encode($clean);
        default:
            return 'Unknown error'; // or trigger_error() or throw new
            Exception();
    }
}


function utf8ize($mixed)
{
    if (is_array($mixed)) {
        foreach ($mixed as $key => $value) {
            $mixed[$key] = utf8ize($value);
        }
    } else if (is_string($mixed)) {
        return utf8_encode($mixed);
    }
    return $mixed;
}

// $result = SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns,  $joinQuery = NULL, $extraCondition );

// print_r(safe_json_encode($result));exit;

echo safe_json_encode(
    SSP::simple($_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraCondition)
);


?>