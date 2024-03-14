<?php
namespace api\Yeesshh\v2;

require_once __DIR__ . '/../config.php';
// ** Ref: https://stackoverflow.com/questions/2140419/how-do-i-make-a-request-using-http-basic-authentication-with-php-curl

class Token {

    public static function getByUserId($userId, $retries = 0) {
        if ($retries > 5) return false;
        $token = false;
        try {
            $query = sprintf("SELECT * FROM `user_api_credentials` WHERE `user_id`='%d' limit 1", mysql_real_escape_string($userId));
            $userCredentials = mysql_fetch_assoc(mysql_query($query));
            if (!$userCredentials) {
                // ** Create new user Api credentials.
                $randomToken = self::uniqId(32);
                $query = "insert into `user_api_credentials` (user_id, token, failed_login_attempts) values ($userId, '{$randomToken}', 0)";
                mysql_query($query);
                return self::getByUserId($userId, ($retries+1));
            }

            $apiClientSecret = isset($userCredentials['token']) ? $userCredentials['token'] : false;
            if (!$apiClientSecret) return false;

            $token = self::get( $userId, $apiClientSecret );
        } catch (Throwable $e) {
            return false;
        }

        return $token;
    }

    public static function get($apiClientId = '', $apiClientSecret = '') {
        $domain = __YEESSHH_API_V2_DOMAIN;
        $url = 'https://' . $domain . '/v2/oauth/token';

        $apiKey = base64_encode($apiClientId.":".$apiClientSecret);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_USERAGENT, 'Curl User-Agent' );
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $apiKey]);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $jsonResponse = curl_exec($curl);
        curl_close($curl);

        $arResponse = json_decode($jsonResponse, true);
        if (!$arResponse) return false;
        $token = isset($arResponse['token']) ? $arResponse['token'] : false;

        return $token;
    }

    public static function uniqId($lenght = 13) {
        // uniqid gives 13 chars, but you could adjust it to your needs.
        if (function_exists("random_bytes")) {
            $bytes = random_bytes(ceil($lenght / 2));
        } elseif (function_exists("openssl_random_pseudo_bytes")) {
            $bytes = openssl_random_pseudo_bytes(ceil($lenght / 2));
        } else {
            throw new Exception("no cryptographically secure random function available");
        }
        return substr(bin2hex($bytes), 0, $lenght);
    }

}
