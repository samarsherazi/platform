<?php

error_reporting(E_ALL);
require 'config.php';
require_once 'mailchimp/vendor/autoload.php';

//----------------GET PARAMETERS-------------------

$userId = $argv[1];
$systemUsed = $argv[2];
$ip = $argv[3];

$ip = "39.58.254.197";
$systemUsed = "Windows";

$to = "mahsam@yeesshh.com";
$advName = "mahsam";

//-----------------------------------------------------




 // Your script logic using the arguments
    // echo "User Id: $userId\n";
    // echo "System Used: $systemUsed\n";
    // echo "IP Address: $ip\n";


$userDetails = mysql_fetch_array(mysql_query("SELECT * FROM `users` WHERE id ='$userId'"));

$existingIP = $userDetails["ip"];


//----------------GET REQUEST'S ORIGIN COUNTRY-------------------


// Make the API call to ipinfo.io
$responseNewLocation = file_get_contents("http://ipinfo.io/{$ip}/json");
//
$responseOldLocation = file_get_contents("http://ipinfo.io/{$existingIP}/json");  // Corrected variable name

if ($responseNewLocation === false || $responseOldLocation === false ) {  // Corrected variable name
    echo "Error fetching data\n";
} else {
    // new location details
    $newDetails = json_decode($responseNewLocation);
    $currentcountry = $newDetails->country;
    echo "New Country: $currentcountry\n";

    //  old location details
    $oldDetails = json_decode($responseOldLocation);
    $oldcountry = $oldDetails->country;
    echo "Old Country: $oldcountry\n";
}


//-----------------------------------------------------

//INSERT THE REQUISITE DATA IN THE TABLE 

mysql_query("INSERT INTO `login_info`(`Id`, `user_id`, `ip`, `location`, `system_used`, `user_agent`) 
VALUES ([value-1],[value-2],[value-3],[value-4],[value-5],[value-6])");

//


//if attempt is suspicious based on our criteria
if ($existingIP != strval($ip)) {
//

   // echo 'suspicious Attempt<br>';
    //echo 'the attempt was made by this IP' . strval($ip) . '<br>';


    $userDetails = mysql_fetch_array(mysql_query("SELECT * FROM `users` WHERE id ='$userId'"));

    // $ip = $ip ;
    // $systemUsed = $systemUsed;
    // $to = $userDetails["email"];
    // $advName = $userDetails["username"];

   
    $dbEmail = mysql_fetch_array(mysql_query("SELECT * FROM `transactional_email_content` WHERE e_slug ='suspicious_login'"));

    $readyEmail = str_replace('{SYSTEM}', $systemUsed, $dbEmail);
    $readyEmail = str_replace('{IP}', $ip, $readyEmail);
    $readyEmail = str_replace('{ADVERTISER_NAME}', $advName, $readyEmail);

    $SignatureHtml = fopen('signature.html', 'r');
    $signatureVariable = fread($SignatureHtml, filesize('signature.html'));
    fclose($SignatureHtml);

    if ($dbEmail["e_from"] == 'Dennis') {
        $signatureVariable = str_replace('{JOBTITLE}', 'Head of Onboarding', $signatureVariable);
        $signatureVariable = str_replace('{SKYPE}', 'live:supportyeesshh', $signatureVariable);
        $signatureVariable = str_replace('{LINKEDIN}', 'https://www.linkedin.com/in/dennis-azcarraga-727409159/', $signatureVariable);
    } else if ($dbEmail["e_from"] == 'Tanya') {
        $signatureVariable = str_replace('{JOBTITLE}', 'Client Success Manager', $signatureVariable);
        $signatureVariable = str_replace('{SKYPE}', 'live:.cid.93d52cd59af55794', $signatureVariable);
        $signatureVariable = str_replace('{LINKEDIN}', 'https://www.linkedin.com/in/tanya-gavrilov-b8685b205/', $signatureVariable);
    } else {
        $signatureVariable = str_replace('{JOBTITLE}', '', $signatureVariable);
        $signatureVariable = str_replace('{SKYPE}', 'live:supportyeesshh', $signatureVariable);
        $signatureVariable = str_replace('{LINKEDIN}', 'https://www.linkedin.com/company/yeesshh/', $signatureVariable);
    }

    $signatureVariable = str_replace('{WHATSAPP}', '+919284471836', $signatureVariable);
    $signatureVariable = str_replace('{TELEGRAM}', 'https://t.me/yeesshhsupport', $signatureVariable);

    $signatureVariable = str_replace('{NAME}', $dbEmail["e_from_name"], $signatureVariable);
    $signatureVariable = str_replace('{MAIL}', $dbEmail["e_from"], $signatureVariable);

    $contentsEmail = strval($readyEmail["e_content"] . $signatureVariable);

  //  echo $contentsEmail;

    $body = array(
        'html' => $contentsEmail,
        'text' => $contentsEmail,
        'subject' => $dbEmail["e_subject"],
        'from_email' => $dbEmail["e_from"],
        'from_name' => $dbEmail["e_from_name"],
        'to' => $to,
        'headers' =>
        array(
            'Reply-To' => $dbEmail["e_reply_to"],
        ),
        'important' => true,
        'track_opens' => NULL,
        'track_clicks' => NULL,
        'auto_text' => NULL,
        'auto_html' => NULL,
        'inline_css' => NULL,
        'url_strip_qs' => NULL,
        'preserve_recipients' => NULL,
        'view_content_link' => NULL,
        'tracking_domain' => NULL,
        'signing_domain' => NULL,
        'return_path_domain' => NULL,
    );

    // echo '<br>';

    // var_dump($body);

    // echo '<br>';

    try {

        $mailchimp = new MailchimpTransactional\ApiClient();

        $mailchimp->setApiKey('jeoTMckM1M2aLszMc-Cw1w');

        $response = $mailchimp->messages->send(["message" => $body]);

        var_dump($mailchimp->ping());

        var_dump($mailchimp);

        $responseObj = new stdClass;

        if (isset($response) && !empty($response)) {
            $status = $response[0]->status;

            if ($status == 'sent' || $status == "queued") {

                $responseObj->status = 200;
                $responseObj->message = 'Email Sent!';
                $responseObj->response = $response;

                echo $responseObj;
            } else {

                $responseObj->status = 400;
                $responseObj->message = 'Failed!';
                $responseObj->response = $response;

                echo $responseObj;
            }
        }
    } catch (Exception $e) {
        echo 'Caught exception: ', $e->getMessage(), "\n";
    }
}
?>
