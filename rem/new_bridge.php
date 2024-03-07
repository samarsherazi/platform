<?php

// die();
ini_set("memory_limit",-1);
date_default_timezone_set("UTC");
error_reporting(E_ALL);
// ini_set("display_errors",1);
// ini_set('display_startup_errors', 1);
ini_set('error_log', __DIR__."/new_bridge_error.log");


function logerr($data){
    $path = __DIR__."/new_bridge_custom_error.log";
    file_put_contents($path, "[".date("Y-m-d H:i:s")."] {$data}\n", FILE_APPEND);
}

header("Content-Type: application/json");

$cc_arr = [
    'AF' => 'Afghanistan',
    'AX' => 'Aland Islands',
    'AL' => 'Albania',
    'DZ' => 'Algeria',
    'AS' => 'American Samoa',
    'AD' => 'Andorra',
    'AO' => 'Angola',
    'AI' => 'Anguilla',
    'AQ' => 'Antarctica',
    'AG' => 'Antigua and Barbuda',
    'AR' => 'Argentina',
    'AM' => 'Armenia',
    'AW' => 'Aruba',
    'AU' => 'Australia',
    'AT' => 'Austria',
    'AZ' => 'Azerbaijan',
    'BS' => 'Bahamas',
    'BH' => 'Bahrain',
    'BD' => 'Bangladesh',
    'BB' => 'Barbados',
    'BY' => 'Belarus',
    'BE' => 'Belgium',
    'BZ' => 'Belize',
    'BJ' => 'Benin',
    'BM' => 'Bermuda',
    'BT' => 'Bhutan',
    'BO' => 'Bolivia',
    'BQ' => 'Bonaire, Saint Eustatius and Saba',
    'BA' => 'Bosnia and Herzegovina',
    'BW' => 'Botswana',
    'BV' => 'Bouvet Island',
    'BR' => 'Brazil',
    'IO' => 'British Indian Ocean Territory',
    'VG' => 'British Virgin Islands',
    'BN' => 'Brunei',
    'BG' => 'Bulgaria',
    'BF' => 'Burkina Faso',
    'BI' => 'Burundi',
    'KH' => 'Cambodia',
    'CM' => 'Cameroon',
    'CA' => 'Canada',
    'CV' => 'Cape Verde',
    'KY' => 'Cayman Islands',
    'CF' => 'Central African Republic',
    'TD' => 'Chad',
    'CL' => 'Chile',
    'CN' => 'China',
    'CX' => 'Christmas Island',
    'CC' => 'Cocos Islands',
    'CO' => 'Colombia',
    'KM' => 'Comoros',
    'CK' => 'Cook Islands',
    'CR' => 'Costa Rica',
    'HR' => 'Croatia',
    'CU' => 'Cuba',
    'CW' => 'Curacao',
    'CY' => 'Cyprus',
    'CZ' => 'Czech Republic',
    'CD' => 'Democratic Republic of the Congo',
    'DK' => 'Denmark',
    'DJ' => 'Djibouti',
    'DM' => 'Dominica',
    'DO' => 'Dominican Republic',
    'TL' => 'East Timor',
    'EC' => 'Ecuador',
    'EG' => 'Egypt',
    'SV' => 'El Salvador',
    'GQ' => 'Equatorial Guinea',
    'ER' => 'Eritrea',
    'EE' => 'Estonia',
    'ET' => 'Ethiopia',
    'FK' => 'Falkland Islands',
    'FO' => 'Faroe Islands',
    'FJ' => 'Fiji',
    'FI' => 'Finland',
    'FR' => 'France',
    'GF' => 'French Guiana',
    'PF' => 'French Polynesia',
    'TF' => 'French Southern Territories',
    'GA' => 'Gabon',
    'GM' => 'Gambia',
    'GE' => 'Georgia',
    'DE' => 'Germany',
    'GH' => 'Ghana',
    'GI' => 'Gibraltar',
    'GR' => 'Greece',
    'GL' => 'Greenland',
    'GD' => 'Grenada',
    'GP' => 'Guadeloupe',
    'GU' => 'Guam',
    'GT' => 'Guatemala',
    'GG' => 'Guernsey',
    'GN' => 'Guinea',
    'GW' => 'Guinea-Bissau',
    'GY' => 'Guyana',
    'HT' => 'Haiti',
    'HM' => 'Heard Island and McDonald Islands',
    'HN' => 'Honduras',
    'HK' => 'Hong Kong',
    'HU' => 'Hungary',
    'IS' => 'Iceland',
    'IN' => 'India',
    'ID' => 'Indonesia',
    'IR' => 'Iran',
    'IQ' => 'Iraq',
    'IE' => 'Ireland',
    'IM' => 'Isle of Man',
    'IL' => 'Israel',
    'IT' => 'Italy',
    'CI' => 'Ivory Coast',
    'JM' => 'Jamaica',
    'JP' => 'Japan',
    'JE' => 'Jersey',
    'JO' => 'Jordan',
    'KZ' => 'Kazakhstan',
    'KE' => 'Kenya',
    'KI' => 'Kiribati',
    'XK' => 'Kosovo',
    'KW' => 'Kuwait',
    'KG' => 'Kyrgyzstan',
    'LA' => 'Laos',
    'LV' => 'Latvia',
    'LB' => 'Lebanon',
    'LS' => 'Lesotho',
    'LR' => 'Liberia',
    'LY' => 'Libya',
    'LI' => 'Liechtenstein',
    'LT' => 'Lithuania',
    'LU' => 'Luxembourg',
    'MO' => 'Macao',
    'MK' => 'Macedonia',
    'MG' => 'Madagascar',
    'MW' => 'Malawi',
    'MY' => 'Malaysia',
    'MV' => 'Maldives',
    'ML' => 'Mali',
    'MT' => 'Malta',
    'MH' => 'Marshall Islands',
    'MQ' => 'Martinique',
    'MR' => 'Mauritania',
    'MU' => 'Mauritius',
    'YT' => 'Mayotte',
    'MX' => 'Mexico',
    'FM' => 'Micronesia',
    'MD' => 'Moldova',
    'MC' => 'Monaco',
    'MN' => 'Mongolia',
    'ME' => 'Montenegro',
    'MS' => 'Montserrat',
    'MA' => 'Morocco',
    'MZ' => 'Mozambique',
    'MM' => 'Myanmar',
    'NA' => 'Namibia',
    'NR' => 'Nauru',
    'NP' => 'Nepal',
    'NL' => 'Netherlands',
    'NC' => 'New Caledonia',
    'NZ' => 'New Zealand',
    'NI' => 'Nicaragua',
    'NE' => 'Niger',
    'NG' => 'Nigeria',
    'NU' => 'Niue',
    'NF' => 'Norfolk Island',
    'KP' => 'North Korea',
    'MP' => 'Northern Mariana Islands',
    'NO' => 'Norway',
    'OM' => 'Oman',
    'PK' => 'Pakistan',
    'PW' => 'Palau',
    'PS' => 'Palestinian Territory',
    'PA' => 'Panama',
    'PG' => 'Papua New Guinea',
    'PY' => 'Paraguay',
    'PE' => 'Peru',
    'PH' => 'Philippines',
    'PN' => 'Pitcairn',
    'PL' => 'Poland',
    'PT' => 'Portugal',
    'PR' => 'Puerto Rico',
    'QA' => 'Qatar',
    'CG' => 'Republic of the Congo',
    'RE' => 'Reunion',
    'RO' => 'Romania',
    'RU' => 'Russia',
    'RW' => 'Rwanda',
    'BL' => 'Saint Barthelemy',
    'SH' => 'Saint Helena',
    'KN' => 'Saint Kitts and Nevis',
    'LC' => 'Saint Lucia',
    'MF' => 'Saint Martin',
    'PM' => 'Saint Pierre and Miquelon',
    'VC' => 'Saint Vincent and the Grenadines',
    'WS' => 'Samoa',
    'SM' => 'San Marino',
    'ST' => 'Sao Tome and Principe',
    'SA' => 'Saudi Arabia',
    'SN' => 'Senegal',
    'RS' => 'Serbia',
    'SC' => 'Seychelles',
    'SL' => 'Sierra Leone',
    'SG' => 'Singapore',
    'SX' => 'Sint Maarten',
    'SK' => 'Slovakia',
    'SI' => 'Slovenia',
    'SB' => 'Solomon Islands',
    'SO' => 'Somalia',
    'ZA' => 'South Africa',
    'GS' => 'South Georgia and the South Sandwich Islands',
    'KR' => 'South Korea',
    'SS' => 'South Sudan',
    'ES' => 'Spain',
    'LK' => 'Sri Lanka',
    'SD' => 'Sudan',
    'SR' => 'Suriname',
    'SJ' => 'Svalbard and Jan Mayen',
    'SZ' => 'Swaziland',
    'SE' => 'Sweden',
    'CH' => 'Switzerland',
    'SY' => 'Syria',
    'TW' => 'Taiwan',
    'TJ' => 'Tajikistan',
    'TZ' => 'Tanzania',
    'TH' => 'Thailand',
    'TG' => 'Togo',
    'TK' => 'Tokelau',
    'TO' => 'Tonga',
    'TT' => 'Trinidad and Tobago',
    'TN' => 'Tunisia',
    'TR' => 'Turkey',
    'TM' => 'Turkmenistan',
    'TC' => 'Turks and Caicos Islands',
    'TV' => 'Tuvalu',
    'VI' => 'U.S. Virgin Islands',
    'UG' => 'Uganda',
    'UA' => 'Ukraine',
    'AE' => 'United Arab Emirates',
    'GB' => 'United Kingdom',
    'US' => 'United States',
    'UM' => 'United States Minor Outlying Islands',
    'UY' => 'Uruguay',
    'UZ' => 'Uzbekistan',
    'VU' => 'Vanuatu',
    'VA' => 'Vatican',
    'VE' => 'Venezuela',
    'VN' => 'Vietnam',
    'WF' => 'Wallis and Futuna',
    'EH' => 'Western Sahara',
    'YE' => 'Yemen',
    'ZM' => 'Zambia',
    'ZW' => 'Zimbabwe',
    'XX' => 'Unknown',
];
$cc_arr = array_keys($cc_arr);

$al = [
    "5.161.99.225"
];

$out = ["status"=>false];
$internal = [
    "dynamic_params"=>[
        "find"=>[
            "[CLICK_ID]",
            "[CAMPAIGN_ID]",
            "[PUBLISHER_ID]",
            "[SUB_ID]",
            "[IP]",
            "[COUNTRY]",
            "[LANGUAGE]",
            "[DEVICE]",
            "[BROWSER]",
            "[OS]",
            "[COST]",
            "[TIME]",
            "[EXTRA_PROT]",
        ],
        "replace"=>[
            "[click_id]",
            "[campaign_id]",
            "[feedid]",
            "[subid]",
            "[ipv4]",
            "[cc]",
            "[lang_main]",
            "[device]",
            "[br]",
            "[os]",
            "[cost]",
            "[time]",
            "[extra_prot]",
        ],
    ],
];

$data = [];


$blocked_advertisers = [
    "tgves",
    "tanyag",
    "mahindro_devi",
    "hari_yeessshh",
    "prashantsuhasaria",
    "gerganajuly22",
    "sharptest_08_10_21",
    "gigi1313",
    "dsptest",
    "emiletest",
    "ui_gg",
    "aminejabi",
    "shaaman",
    "jcadmin",
    /** Temp blocks below on suspicious of potential platform abuse */
    // "allonewani",
    /** Pieces of shit that already snuck in and are running auto-downloaders */
    // "ejobaba",
    /** Pieces of shit that want to run auto-downloaders */
    "alfo221985",
    "saxelly144",
    "haicubanii",
    /** Pieces of shit impersonating government bodies */
    "woodysuperfast7742", // Runs fake warnings that tells people they're viewing child porn/gay porn in countries that have laws against those and is trying to extort money out of them or something along those lines
];

if(in_array($_SERVER["REMOTE_ADDR"],$al) && $_SERVER["REQUEST_METHOD"] === "POST"){ // server issues with https, using http returns a 301 to https and has GET hardcoded

    $fetch = [
        "users",
        "campaigns",
    ];

    $req_body = file_get_contents("php://input");
    if(!empty($req_body)){

        $c = mysqli_connect("192.168.0.3","adnan","Hj@BLY55%tg&",""); mysqli_set_charset($c,"utf8mb4");

        $status_map = [
            "Pending"=>0,
            "Paused"=>1,
            "Active"=>2,
            "Denied"=>3,
            "Out of funds"=>4,
            "No Funds"=>5,
        ];
 

        // mysqli_query($c,"UPDATE `popeyeads_web_db`.`campaigns` SET status='Paused' WHERE username='userwave' AND status='Pending'");
        
        $req_body = json_decode($req_body,true);
        $db = "popeyeads_web_db";
    
        $out["status"] = true;
        // $out["req_body"] = $req_body;
        foreach($fetch as $table){
            $qstring = "SELECT * FROM `{$db}`.`{$table}`";

            if($table === "users"){

                $read_db = mysqli_query($c, "{$qstring}");
                while($row = mysqli_fetch_assoc($read_db)){
                    $row["username"] = strtolower(str_replace(" ","",$row["username"]));
                    if ( in_array($row["username"],$blocked_advertisers) )
                    {
                        continue;
                    }
                    $data["users"][$row["username"]] = [
                        "id"=>$row["id"],
                        "money"=>(float)$row["money"],
                        "email"=>strtolower(str_replace(" ","",$row["email"])),
                    ];
                }

            }else if($table === "campaigns"){

                $read_db = mysqli_query($c, "{$qstring} WHERE id>1");
                while($row = mysqli_fetch_assoc($read_db)){

                    if ( !isset($status_map[$row["status"]]) )
                    {
                        logerr("Invalid Status '{$row["status"]}' for campaign '{$row["id"]}'");
                        continue;
                    }
                    $row["status"] = $status_map[$row["status"]];

                    $row["username"] = strtolower(str_replace(" ","",$row["username"]));
                    if ( in_array($row["username"],$blocked_advertisers) )
                    {
                        continue;
                    }

                    // if ( in_array($row["username"],$test_advertisers) )
                    // {
                    //     $row["cpm"] = 0.1;
                    // }

                    $row["url"] = str_replace(" ","",trim($row["url"]));
                    if(!filter_var($row["url"], FILTER_VALIDATE_URL)){
                        logerr("Invalid URL {$row["url"]}. Campaign {$row["id"]}");
                        continue;
                    }

                    $row["url"] = str_replace($internal["dynamic_params"]["find"],$internal["dynamic_params"]["replace"],$row["url"]);

                    if(!isset($data["users"][$row["username"]])){
                        logerr("Missing user {$row["username"]}. Campaign {$row["id"]}");
                        continue;
                    }

                    /** Countries */
                    if($row["country"] === "all"){
                        $row["country"] = implode(";",$cc_arr).";";
                    }
                    $row["country"] = explode(";",$row["country"]);
                    foreach($row["country"] as $cc){
                        if(empty($cc)){continue;}
                        // $row["tar_countries"][$cc]["*"] = 1.00;
                        $row["tar_countries"][$cc] = 1.00;
                    }
                    /***********/

                    /** Dates */
                    if($row["start_date"] == 0){
                        $start_date = "1970-01-01";
                    }else{
                        $start_date = substr($row["start_date"],0,4)."-".substr($row["start_date"],4,2)."-".substr($row["start_date"],6,2);
                    }
                    
                    if($row["end_date"] == 0){
                        $end_date = "2100-01-01";
                    }else{
                        $end_date = substr($row["end_date"],0,4)."-".substr($row["end_date"],4,2)."-".substr($row["end_date"],6,2);
                    }
                    

                    // just gonna have to stick to UTC times internally, no way to control start and end dates here

                    $row["startend"] = [
                        "start_date"=>$start_date,
                        "end_date"=>$end_date,
                    ];

                    $row["dayparting"] = explode(";",$row["dayparting"]);
                    foreach($row["dayparting"] as $dowhod){
                        if(empty($dowhod)){continue;}
                        $dowhod = explode("-",$dowhod);

                        $dow = $dowhod[0];
                        $hod = $dowhod[1];

                        if($dow == 7){
                            $dow = 0;
                        }

                        // $hod = (int)$hod;
                        // if($hod < 10){
                        //     $hod = "0{$hod}";
                        // }

                        // $gethour = strtotime(str_replace("{replace_me}",$hod,$template_date));
                        $hod = $hod+8;
                        if($hod > 23){
                            $hod = $hod-24;
                        }
                        // $hod = $hod-8;
                        // if($hod < 0){
                        //     $hod = 24+$hod;
                        // }
                        
                        $row["tar_day"][$dow][$hod] = 1.00;

                    }
                    /** */

                    $row["frequencies"]["clicks"]["amount"] = (int)$row["frequency_value"];
                    
                    if($row["frequency_interval"] === "Minute"){
                        $row["frequencies"]["clicks"]["interval"] = 60;
                    }else if($row["frequency_interval"] === "Hour"){
                        $row["frequencies"]["clicks"]["interval"] = 3600;
                    }else{
                        $row["frequencies"]["clicks"]["interval"] = 86400; // day
                    }
                    

                    /** Devices */
                    $devices = explode(";",$row["devices"]);
                    unset($row["devices"]);
                    foreach($devices as $device){
                        // if(empty($device)){continue;}
                        // if($device == 1){
                        //     $row["tar_devices"][2] = 1.00;
                        // }else if($device == 2){
                        //     $row["tar_devices"][4] = 1.00;
                        // }else if($device === 3){
                        //     $row["tar_devices"][5] = 1.00;
                        // }else{
                        //     $row["tar_devices"][1] = 1.00;
                        // }
                        if(str_replace(" ","",(string)$device) == ""){continue;}
                        $row["tar_devices"][$device] = 1.00;
                    }
                    /*******/

                    /** Os */
                    $osl = explode(";",$row["os"]);
                    foreach($osl as $os){
                        // if(empty($os)){continue;}
                        // if(!isset($internal["os"][$os])){
                        //     $row["tar_os"][0] = 1.00;
                        // }else{
                        //     $row["tar_os"][$internal["os"][$os]] = 1.00;
                        // }
                        if(str_replace(" ","",(string)$os) == ""){continue;}
                        $row["tar_os"][$os] = 1.00;
                    }
                    /*******/

                    /** Browsers */
                    $row["browser"] = explode(";",$row["browser"]);
                    foreach($row["browser"] as $br){
                        // if(empty($br)){continue;}
                        // if(!isset($internal["browsers"][$br])){
                        //     $row["tar_br"][10] = 1.00;
                        // }else{
                        //     $row["tar_br"][$internal["browsers"][$br]] = 1.00;
                        // }
                        if(str_replace(" ","",(string)$br) == ""){continue;}
                        $row["tar_br"][$br] = 1.00;
                    }
                    /*******/

                    /** Connection Type */
                    $row["connectiontype"] = explode(";",$row["connectiontype"]);
                    foreach($row["connectiontype"] as $connt){
                        if(str_replace(" ","",(string)$connt) == ""){continue;}
                        if($connt == 1){
                            // wifi; their wifi includes ethernet, does not match mine, so targeting both wired and wi-fi
                            $row["tar_connt"][1] = 1.00;
                            $row["tar_connt"][2] = 1.00;
                        }else if($connt == 2){
                            // Cellular
                            $row["tar_connt"][3] = 1.00;
                        }else{
                            $row["tar_connt"][0] = 1.00;
                            $row["tar_connt"][1] = 1.00;
                            $row["tar_connt"][2] = 1.00;
                            $row["tar_connt"][3] = 1.00;
                        }
                    }
                    if ( empty($row["tar_connt"]) )
                    {
                        $row["tar_connt"][0] = 1.00;
                        $row["tar_connt"][1] = 1.00;
                        $row["tar_connt"][2] = 1.00;
                        $row["tar_connt"][3] = 1.00;
                    }
                    /*******/

                    /** Categories */

                    $row["adult"]["is_adult"] = 0;

                    $row["compliance"] = 3; // lower compliance = sketchier; higher = better quality ads
                    $row["cat"] = ["main"=>"24"]; // broad uncategorized only;
                    $row["filters"] = [];
                    $row["category"] = explode(";",$row["category"]);
                    foreach($row["category"] as $category){
                        if(empty($category)){continue;}
                        if($category == 109){
                            $row["compliance"] = 0;
                            // $row["cat"] = 26; // not really tho I think, not sure
                            $row["filters"][0]["h"] = 1;
                            $row["filters"][0]["js"] = 2; // 1 = lax test, 2 = hard tests
                        }else if($category == 111){
                            $row["adult"]["is_adult"] = 1;
                        }
                    }

                    // if(in_array($row["username"],$ts_advertisers)){
                    //     $row["compliance"] = 0;
                    // }

                    if($row["cloaking"] == 1){
                        $row["filters"][0]["h"] = 1;
                        $row["filters"][0]["js"] = 1;
                    }else if($row["cloaking"] == 2){
                        $row["filters"][0]["h"] = 1;
                        $row["filters"][0]["js"] = 2;
                    }

                    // Disabling this in favor of checking the campaign category since some advertisers seem to be confused as to what this means and they're selecting it even though their campaign is not explicit sexual content / porn
                    // if($row["adult_content"] == 0){
                    //     $row["adult"]["is_adult"] = 0;
                    // }else{
                    //     $row["cat"] = ["main"=>"25-3"];
                    //     $row["adult"]["is_adult"] = 1;
                    // }


                    if($row["allow_adult"] == 0){
                        $row["adult"]["wants_adult"] = 0;
                    }else{
                        $row["adult"]["wants_adult"] = 1;
                    }

                    $row["tar_domains"] = [];
                    $row["tar_feed"] = [];

                    /** Domains */
                    $read_domains = mysqli_query($c, "SELECT * FROM `{$db}`.`campaign_domains` WHERE campaign_id={$row["id"]}");
                    while($rowdomains = mysqli_fetch_assoc($read_domains)){

                        $rowdomains["domain"] = str_replace([" ","\n","\r",PHP_EOL],["","","",""],$rowdomains["domain"]);

                        if(substr($rowdomains["domain"],0,4) === "www."){
                            $rowdomains["domain"] = substr($rowdomains["domain"],4,strlen($rowdomains["domain"]));
                        }

                        if($rowdomains["bid_adjustment"] <= 0){
                            $row["tar_domains"][$rowdomains["domain"]] = 0;
                        }else{
                            $row["tar_domains"][$rowdomains["domain"]] = (float)(bcdiv($rowdomains["bid_adjustment"],"100",5));
                        }
                        
                    }


                    /** Feeds */

                    $valid_feeds = 0;
                    $skipped_feeds = 0;

                    $read_subids = mysqli_query($c, "SELECT * FROM `{$db}`.`campaign_publisher_subids` WHERE campaign_id={$row["id"]}");
                    while($rowsubids = mysqli_fetch_assoc($read_subids)){

                        $rowsubids["publisher_id"] = trim(str_replace(["\r","\n",PHP_EOL],["","",""],$rowsubids["publisher_id"]));
                        $rowsubids["publisher_subid"] = trim(str_replace(["\r","\n",PHP_EOL],["","",""],$rowsubids["publisher_subid"]));

                        if($rowsubids["bid_adjustment"] <= 0){
                            $row["tar_feed"][$rowsubids["publisher_id"]][$rowsubids["publisher_subid"]] = 0;
                        }else{
                            $valid_feeds = 1;
                            $row["tar_feed"][$rowsubids["publisher_id"]][$rowsubids["publisher_subid"]] = (float)(bcdiv($rowsubids["bid_adjustment"],"100",5));
                        }

                    }

                    if($valid_feeds == 0 && $skipped_feeds == 1){
                        logerr("Skipped campaign {$row["id"]} due to unsupported feeds.");
                        continue;
                    }

                    if($valid_feeds == 0){
                        logerr("Invalid Feed Settings for campaign {$row["id"]}");
                        continue;
                    }

                    $data["campaigns"][$row["id"]] = [
                        "name"=>$row["title"],
                        "email"=>$data["users"][$row["username"]]["email"], // match it to my own sys
                        "url"=>$row["url"],
                        "bid"=>$row["cpm"],
                        "cat"=>$row["cat"],
                        "ad_type"=>1,
                        "bid_type"=>1,
                        "iframe"=>0,
                        "tar_delivery"=>1,
                        "compliance"=>$row["compliance"],
                        "filters"=>$row["filters"],
                        "adult"=>$row["adult"],
                        "startend"=>$row["startend"],
                        "tar_day"=>$row["tar_day"],
                        "tar_connt"=>$row["tar_connt"],
                        "frequencies"=>$row["frequencies"],
                        "tar_countries"=>$row["tar_countries"],
                        "tar_devices"=>$row["tar_devices"],
                        "tar_os"=>$row["tar_os"],
                        "tar_br"=>$row["tar_br"],
                        "tar_domains"=>$row["tar_domains"],
                        "tar_feed"=>$row["tar_feed"],
                        "status"=>$row["status"],
                    ];

                }

                

            }

        }

        

        if(!empty($data)){
            $out["data"] = $data;
        }
        

    }else{

        header("{$_SERVER["SERVER_PROTOCOL"]} 400");

    }
    


}else{
    header("{$_SERVER["SERVER_PROTOCOL"]} 400");
}




die(gzencode(json_encode($out),9));

