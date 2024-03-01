<?php
namespace api;

class SlackApi {

    const _CHANNEL_GENERAL = 'https://hooks.slack.com/services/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';               // test -> #general

    public static function send( $msg, $channel = 'general' ) {
        switch($channel) {
            case 'general':
            default:
                $url = self::_CHANNEL_GENERAL;
                break;
        }
        if (_SERVER_ENVIRONMENT !== 'prod') $url = self::_CHANNEL_GENERAL;

        if (!is_string($msg)) $msg = json_encode($msg);

        $arData = [
            "text" => $msg,
        ];
        $jsonData = json_encode( $arData );

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_USERAGENT, 'Yeesshh User-Agent - ' . APP_VERSION );
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonData );
        curl_setopt($curl, CURLOPT_HTTPHEADER, [ 'Content-Type:application/json' ]);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $jsonResponse = curl_exec($curl);
        $info = curl_getinfo($curl);
        curl_close($curl);

        if ($jsonResponse != 'ok') return false;
        return true;
    }

}