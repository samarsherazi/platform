<?php
namespace api\Yeesshh\v2;

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Token.php';
// ** Ref: https://stackoverflow.com/questions/2140419/how-do-i-make-a-request-using-http-basic-authentication-with-php-curl

class ApiCalls
{

    public static function getReport($userId, $arRequest) {
        $token = \api\Yeesshh\v2\Token::getByUserId($userId);
        if (!$token) return false;

        $domain = __YEESSHH_API_V2_DOMAIN;
        $url = 'https://' . $domain . '/v2/report/report';

        $jsonRequest = json_encode( $arRequest );

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
        curl_setopt($curl, CURLOPT_USERAGENT, 'Yeesshh Curl User-Agent' );
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonRequest );
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $jsonResponse = curl_exec($curl);
        curl_close($curl);

        $arResponse = json_decode($jsonResponse, true);
        return $arResponse;
    }

    public static function campaignClone($userId, $campaignId, $arRequest) {
        $token = \api\Yeesshh\v2\Token::getByUserId($userId);
        if (!$token) return false;

        $domain = __YEESSHH_API_V2_DOMAIN;
        $url = 'https://' . $domain . '/v2/campaign/clone/'.$campaignId;

        $jsonRequest = json_encode( $arRequest );

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
        curl_setopt($curl, CURLOPT_USERAGENT, 'Yeesshh Curl User-Agent' );
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonRequest );
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $jsonResponse = curl_exec($curl);
        curl_close($curl);

        $arResponse = json_decode($jsonResponse, true);
        return $arResponse;
    }

}
