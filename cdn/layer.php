<?
error_reporting(0);
date_default_timezone_set('Europe/Bucharest');

$pid = (int)$_REQUEST['pid'];
if($pid=='0'){ die(); }
$sid = (int)$_REQUEST['sid'];
if($sid=='0'){ die(); }
$freq = (int)$_REQUEST['freq'];

if($freq=='0') { $secs = '300'; }
if($freq=='1') { $secs = '600'; }
if($freq=='2') { $secs = '900'; }
if($freq=='3') { $secs = '1800'; }
if($freq=='4') { $secs = '3600'; }
if($freq=='5') { $secs = '10800'; }
if($freq=='6') { $secs = '21600'; }
if($freq=='7') { $secs = '21600'; }
if($freq=='8') { $secs = '21600'; }

$rand = str_replace(".","",$_SERVER['REMOTE_ADDR']);
$rand = $pid.$rand.$sid;
$rand = md5($rand);

if($secs==''){ die(); }
?>

function createCookie(name,value,days) {
    if (days) {
        var date = new Date();
        date.setTime(date.getTime()+(days*1000));
        var expires = "; expires="+date.toGMTString();
    }
    else var expires = "";
    document.cookie = name+"="+value+expires+"; path=/";
}

function readCookie(name) {
    var nameEQ = name + "=";
    var ca = document.cookie.split(';');
    for(var i=0;i < ca.length;i++) {
        var c = ca[i];
        while (c.charAt(0)==' ') c = c.substring(1,c.length);
        if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
    }
    return null;
}

function eraseCookie(name) {
    createCookie(name,"",-1);
}

var rco = readCookie("PopUnderTOTALlayer");

if(rco){ var skip = true; } else {

document.write('<div id="putBg" style="position:fixed;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:99998;top:0px;left:0px;"></div>');
document.write('<iframe src="//cdn.popundertotal.com/show_direct.php?pid=<?=$pid;?>&sid=<?=$sid;?>" sandbox="allow-same-origin allow-scripts allow-forms allow-popups allow-pointer-lock" id="putLayer"  frameborder=0 height=80% width=80% marginheight=0 marginwidth=0 scrolling=auto style="position:absolute;z-index:99999;border:3px solid #ddd;top:10%;left:10%;background:#fff;"></iframe>');
document.write('<button onclick="putClose();" id="putButton" style="cursor:pointer;display:none;position:fixed;top:1%;right:1%;padding:5px 10px;border:1px solid #333;background:#444;color:#fff;border-radius:3px;z-index:999999;">Close this ad</button>');


function putClose(){
document.getElementById("putBg").style.display='none';
document.getElementById("putLayer").style.display='none';
document.getElementById("putButton").style.display='none';
document.getElementById("putLayer").src="about:blank";
}

setTimeout(function(){
	document.getElementById("putButton").style.display='';
},5000);

createCookie("PopUnderTOTALlayer","1",<?=$secs;?>);

}

