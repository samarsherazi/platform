<?php

class SecureCookie {

    public function create($cookieName, $arValues, $rTime) {
        global $cookieSecretKey, $yeesshhDomainOnly, $popEyeAdsDomainOnly;
        if (empty($cookieName) || empty($arValues) || !is_array($arValues)) return;

        $arCookieData = [];
        $secureStr = '';
        foreach( $arValues as $value ) {
            if (!is_string($value)) $value = json_encode($value);
            $secureStr .= ' - ' . $value;
            $arCookieData[] = $value;
        }
        $secureStr = $cookieSecretKey . $secureStr;
        $secureStrMd5 = md5( $secureStr );
        $arCookieData['k'] = $secureStrMd5;
        $jsonValue = json_encode($arCookieData);
        $base64Value = base64_encode( $jsonValue );
        setcookie($cookieName,$base64Value,$rTime,"/",".{$yeesshhDomainOnly}");
        setcookie($cookieName,$base64Value,$rTime,"/",".{$popEyeAdsDomainOnly}");
    }

    public function get($cookieName) {
        global $cookieSecretKey;
        if (empty($cookieName)) return false;
        if(!isset($_COOKIE[$cookieName])) return false;
        $cookieValue = $_COOKIE[$cookieName];
        if(!$cookieValue) return false;

        $jsonCookieValue = base64_decode($cookieValue);
        $arCookieValue = json_decode($jsonCookieValue, true);
        if(!$arCookieValue) return false;
        if (!isset($arCookieValue['k'])) return false;

        $secureStrMd5 = $arCookieValue['k'];
        unset($arCookieValue['k']);
        $secureStr = '';
        foreach( $arCookieValue as $value ) {
            $secureStr .= ' - ' . $value;
        }
        $secureStr = $cookieSecretKey . $secureStr;
        $newSecureStrMd5 = md5( $secureStr );

        if ($newSecureStrMd5 != $secureStrMd5) return false;
        return $arCookieValue;
    }

    public function destroy($cookieName) {
        global $yeesshhDomainOnly, $popEyeAdsDomainOnly;
        setcookie($cookieName,"",time()-7200,"/",".{$yeesshhDomainOnly}");
        setcookie($cookieName,"",time()-7200,"/",".{$popEyeAdsDomainOnly}");
        setcookie($cookieName,"",time()-7200,"/");
    }
}