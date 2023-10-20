<?php
if(isset($_GET)){
 $usermail = $_GET['email'];
//plain_passwords_are_great
//$usermail = 'sadface@no.space';
$password = $_GET['pass'];
//$redirectUrl = $_GET['redirect_url'];

function safeEncrypt($message): string{
    if(!is_string($message)){
        return "";
    }
    $key = "rt70c33BpGIsZ5P6PeEagd2yB9vemkWo";
    $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES); // for redirects only, want the more random factor in there, altho might just assign 1 key per hour

     $cipher = base64_encode($nonce.sodium_crypto_secretbox($message,$nonce,$key));
     sodium_memzero($message);
     sodium_memzero($key);
     $fn = array("+","/","=");
     $rpl = array("P1rZ","_","P3rZ",);
     $cipher = str_replace($fn,$rpl,$cipher);
    return $cipher;
}

$passToMe = safeEncrypt(json_encode([
    "mail"=>$usermail,
    "pass"=>$password,
	"user-agent" => "ysh-api-req"
	// You need to tell me what kind of hashing you'll be using for passwords; password must be passed as plain to me during user registration via the API;
]));



//echo json_encode(["p"=>$passToMe]);
}
?>
<script>

function pingFE(bodydata) {

    return fetch('https://clients.yeesshh.com/sessions', {
        method: 'post',
        cache: 'no-cache',
		crossDomain: true,
        dataType: 'jsonp',
		cors: true ,
        headers: {
            //'Content-Type': 'application/json',
			'mrw-ch': 'co-ur',
        },
        credentials: 'include',
        body: bodydata
    }).then((prms) => prms.json()).then((data) => {
        if(data.status === true){
            // everything is ok
			var url = "https://mydsp.yeesshh.com/redirects_login.php?type=adnreturn&success=ok";
			
            console.log("ok");
			window.location.href = url;
        }else{
           
            // something went wrong
            console.warn("error");
			var url = "https://mydsp.yeesshh.com/redirects_login.php?type=adnreturn&success=error";
			
            console.log("ok");
			window.location.href = url;
        }
    });
}
pingFE("<?php echo $passToMe; ?>"); // long string that was passed to you via the safeEncrypt PHP function; You call this with the data that you get from your adn-auto-login.php script


</script>