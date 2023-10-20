<?
function cidr_match($ip, $cidr)
{
    list($subnet, $mask) = explode('/', $cidr);

    if ((ip2long($ip) & ~((1 << (32 - $mask)) - 1) ) == ip2long($subnet))
    { 
        echo 'true';
    } else {
    echo 'false';
    }
}

cidr_match('199.84.142.0', '199.84.141.0/24');

$ip = "14.1.32.0"; 
$ip2 = "14.1.64.0";
echo (ip2long($ip) - ip2long($ip2));
?>