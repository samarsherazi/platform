<?php

class YeesshOuth
{
    private function logRequestResponse($url, $requestData, $response, $username){
        $ip = $this->_get_client_ip();
        $logMessage = "Request made from IP: '$ip' with Username: $username\n ";
        $logMessage .= "URL: $url\n";
        $logMessage .= "Request Data:\n" . print_r(json_decode($requestData), true) . "\n";
        $logMessage .= "Response:\n" . print_r($response, true) . "\n";

        error_log($logMessage, 3, "logs/token_requests.log");
    }
    // Function to get the client IP address
    private function _get_client_ip()
    {
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if (getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if (getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if (getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if (getenv('HTTP_FORWARDED'))
            $ipaddress = getenv('HTTP_FORWARDED');
        else if (getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }

    public function create_tokens_yessh($username, $password)
    {

        $ip = $this->_get_client_ip();


        $yeesshOuthUrl = "https://my.yeesshh.com/advertiser/api/oauth/token?grantType=password&clientId=5ae3a6563ab288ed9c10&clientSecret=7ce9d308588672e727e97f106e1641f9ec1fbaf4";
        //$yeesshOuthUrl = "https://my.yeesshh.com/advertiser/api/oauth/token?grantType=password&clientId=5ae3a656gggg3ab288ed9c10&clientSecret=7ce9d308588672e727e97f106e1641f9ec1fbaf4";

        if (isset($_GET['g-recaptcha-response'])) {
            $data = array("login" => $username, "password" => $password, 'ip' => $ip, 'captchaCode' => $_GET['g-recaptcha-response']);

        } else {
            $data = array("login" => $username, "password" => $password, 'ip' => $ip);
        }


        $data1 = json_encode($data);
        $type = "POST";
        $outhTokens = $this->hitAPi($yeesshOuthUrl, $data1, $type);

        if ($_SERVER['REMOTE_ADDR'] == '51.178.249.191') {
            // 			print_r($data1);
            // 			echo "<br>";
            // 			print_r($outhTokens);
            // exit;
            // 			// echo "api result";
            // print_r($outhTokens);
            // exit;

            //     	$text = "  Hello,<br>

            // <p>User ".$username." facing problem in login with IP: ".$ip."<br>
            // ";

            // $headers  = 'MIME-Version: 1.0' . "\r\n";
            // $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
            // $headers .= 'From: mydsp.yeesshh.com<noreply@yeesshh.com>' . "\r\n" .
            // 		    'Reply-To: noreply@yeesshh.com' . "\r\n" .
            // 		    'X-Mailer: PHP/' . phpversion();
            // mail('dinne.sim09@gmail.com','platform.yeesshh.com Auto Login Failed!',$text,$headers);

            //     	session_start();
            //     		$rtime = time()+86400;
            // setcookie("login_flow_error",'failure',$rtime,"/",".yeesshh.com");
            // // $_COOKIE['login_flow_error'] = "failure";
            //     	echo "HERE";
            //     	print_r($_COOKIE);exit;
        }
        // print_r($outhTokens);


        if (isset($outhTokens->error->fields->captcha)) {

            ?>
            <html>
            <head>
                <title>Verify Yeesshh </title>
                <script src='https://www.google.com/recaptcha/api.js' async defer></script>
                <style type="text/css">
                    body {
                        text-align: center;
                        display: grid;
                    }

                    h1 {
                        display: table-cell;
                    }

                    form {
                        margin: 0 auto;
                        text-align: center;
                        justify-content: center;
                        /* margin: 50%; */
                        display: inline-table;

                    }

                    button {
                        background-color: #4bb9e6;
                        border-color: #4bb9e6;
                        display: inline-block;
                        padding: 6px 12px;
                        margin-bottom: 0;
                        font-size: 14px;
                        font-weight: 400;
                        line-height: 1.42857143;
                        text-align: center;
                        white-space: nowrap;
                        vertical-align: middle;
                        color: #fff;
                    }
                </style>
            </head>
            <body>
            <h1>Please verify that you are not a robot</h1>
            <form id="comment_form" action="" method="get">
                <input type="hidden" name="type" value="<?php echo $_GET['type']; ?>">
                <input type="hidden" name="redirectUrl" value="<?php echo $_GET['redirectUrl']; ?>">
                <div class="g-recaptcha" data-sitekey="<?php echo $outhTokens->captchaSiteKey; ?>"></div>
                <button type="submit">Verify</button>
            </form>
            </body>
            </html>


            <?php
            exit;
        } else if (isset($outhTokens->error)) {

            $errors = explode(".", $outhTokens->error->message);
            if ($errors[0] == 'Too many login attempts') {

                $rtime = time() + 86400;
                setcookie("login_flow_error", $outhTokens->error->message, $rtime, "/", ".yeesshh.com");


                $text = "  Hello,<br>

				<p>User " . $username . " facing problem in login with IP: " . $ip . ".  When creating the token <br><br>
				Error: 
				" . $outhTokens->error->message;

                $headers = 'MIME-Version: 1.0' . "\r\n";
                $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
                $headers .= 'From: mydsp.yeesshh.com<noreply@yeesshh.com>' . "\r\n" .
                    'Cc: fabricio@yeesshh.com,tanya@yeesshh.com' . "\r\n" .
                    'Reply-To: noreply@yeesshh.com' . "\r\n" .
                    'X-Mailer: PHP/' . phpversion();
                // $headers .= 'Cc: fabricio@yeesshh.com \r\n';
                //$headers .= 'Cc: f.guerrero.ronquillo@gmail.com' . "\r\n";
                $headers .= 'Cc: swt.test2018@gmail.com' . "\r\n";
                mail('fabricio@yeesshh.com', 'platform.yeesshh.com Auto Login Failed!', $text, $headers);
            } else {

                $rtime = time() + 86400;
                setcookie("login_flow_error", $outhTokens->error->message, $rtime, "/", ".yeesshh.com");


                $text = "  Hello,<br>

				<p>User " . $username . " facing problem in login with IP: " . $ip . "<br><br>
				Error: 
				" . $outhTokens->error->message;

                $headers = 'MIME-Version: 1.0' . "\r\n";
                $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
                $headers .= 'From: mydsp.yeesshh.com<noreply@yeesshh.com>' . "\r\n" .
                    'Cc: fabricio@yeesshh.com,tanya@yeesshh.com' . "\r\n" .
                    'Reply-To: noreply@yeesshh.com' . "\r\n" .
                    'X-Mailer: PHP/' . phpversion();
                // $headers .= 'Cc: fabricio@yeesshh.com \r\n';
                // $headers .= 'Cc: f.guerrero.ronquillo@gmail.com' . "\r\n";
                $headers .= 'Cc: swt.test2018@gmail.com' . "\r\n";

                $avc = mail('fabricio@yeesshh.com', 'platform.yeesshh.com Auto Login Failed!', $text, $headers);

            }
        } else {

            setcookie("login_flow_error", null, -1, "/", ".yeesshh.com");
        }
        // }
        $this->logRequestResponse($yeesshOuthUrl, $data1, $outhTokens, $username);
        return $outhTokens;
    }


    public function refresh_yeessh_token($refresh_token, $username)
    {
        $ip = $this->_get_client_ip();
        $refresyeesshUrl = 'https://my.yeesshh.com/advertiser/api/oauth/token?grantType=refreshToken&clientId=5ae3a6563ab288ed9c10&clientSecret=7ce9d308588672e727e97f106e1641f9ec1fbaf4&refreshToken=' . $refresh_token;
        //$refresyeesshUrl = 'https://my.yeesshh.com/advertiser/api/oauth/token?grantType=refreshToken&clientId=554478ae3a6563ab288ed9c10&clientSecret=7ce9d308588672e727e97f106e1641f9ec1fbaf4&refreshToken='.$refresh_token;
        $type = "POST";
        $newAcessToken = $this->hitAPi($refresyeesshUrl, $params = "", $type);
        if ($newAcessToken->error) {
            $rtime = time() + 86400;
            setcookie("login_flow_error", $newAcessToken->error->message, $rtime, "/", ".yeesshh.com");
            $text = "  Hello,<br>
				<p>User " . $username . " facing problem in login with IP: " . $ip . ". When creating the refreshtoken. <br><br>
				Error: 
				" . $newAcessToken->error->message;
            $headers = 'MIME-Version: 1.0' . "\r\n";
            $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
            $headers .= 'From: mydsp.yeesshh.com<noreply@yeesshh.com>' . "\r\n" .
                'Cc: fabricio@yeesshh.com,tanya@yeesshh.com' . "\r\n" .
                'Reply-To: noreply@yeesshh.com' . "\r\n" .
                'X-Mailer: PHP/' . phpversion();
            // $headers .= 'Cc: fabricio@yeesshh.com \r\n';
            // $headers .= 'Cc: f.guerrero.ronquillo@gmail.com' . "\r\n";
            $headers .= 'Cc: swt.test2018@gmail.com' . "\r\n";

            mail('fabricio@yeesshh.com', 'platform.yeesshh.com Auto Login Failed!', $text, $headers);

        } else {
            setcookie("login_flow_error", null, -1, "/", ".yeesshh.com");
        }
        return $newAcessToken;
    }

    public function hitAPi($url, $params, $type)
    {

        $agent = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:61.0) Gecko/20100101 Firefox/61.0";
        $cookie_file_path = "cookies.txt";
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_HEADER => 0,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => $agent,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_COOKIEFILE => $cookie_file_path,
            CURLOPT_COOKIEJAR => $cookie_file_path,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLINFO_HEADER_OUT => true,
            CURLOPT_CUSTOMREQUEST => $type,
            CURLOPT_POSTFIELDS => $params,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json')));
        $response = curl_exec($curl);


        $file = fopen('logs/yeesshh_auto_login.log', 'a');
        fwrite($file, "\n\n*************************\n");
        fwrite($file, print_r(date('Y-m-d H:i:s') . "\n", 1));
        fwrite($file, "URL \n\n");
        fwrite($file, print_r($url, 1));
        fwrite($file, "\n\n");
        fwrite($file, "REQUEST \n\n");
        fwrite($file, print_r(json_decode($params), 1));
        fwrite($file, "RESPONSE \n\n");
        fwrite($file, print_r($response, 1));
        fclose($file);

        //$information = curl_getinfo($curl);
        $result = json_decode($response);
        return $result;
    }
}


?>