<?php
 header("Access-Control-Allow-Origin: *");
	header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: POST");
	header("Access-Control-Max-Age: 3600");
	// header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers");
	header("Access-Control-Allow-Headers: Origin");



?>
<script type="text/javascript">

    function pingFE(passToMe){
	
        return fetch('https://clients.yeesshh.com/maintain_session_url', {
            method: 'post',
            cache: 'no-cache',
            headers: {
                'Content-Type': 'application/json',
                'mrw-ch': 'co-ur'
            },
            credentials: 'include',
            body: passToMe
        }).then((prms) => prms.json())
        .then((data)=>{
            if(data.c){
                document.cookie = "mrtkn=" + data.c + ";expires=" + (new Date().getTime() + 300000) + ";domain=."+location.hostname+";path=/";
            }
        });

    }

    fetch('https://mydsp.yeesshh.com/action/adn-auto-login.php', {
        // YOUR OPTIONS FOR THIS CALL
    }).then((prms) => prms.json())
	
    .then((data)=>{
        pingFE(data.p)
        setInterval(pingFE,300000,data.p);
    });


</script>