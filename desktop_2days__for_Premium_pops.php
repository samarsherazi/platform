<?php
$countrycode = $_POST['country'];
$check = $_POST['check'];
$countryarray = serialize($countrycode);
if ($countrycode)
{
    $url = "https://yeesshh.com/cronjob/json/desktop_2days_json_wizard.php?country=$countryarray";
}
else
{
      $url = 'https://yeesshh.com/cronjob/json/desktop_2days_json.php';
}
$someArray1 = fetch_data_from_apis($url, "GET");
$someArray = json_decode($someArray1, true);
$another = $someArray['data'];
if (!empty($another))
{

    foreach ($another as $key => $value)
    {
        if ($check == 'false')
        {
            $clicks = $value[3];
            $bid = $value[4];
        }
        else
        {
    $clicks = strval(intval(preg_replace('/[^\d.]/', '', $value['3'])) /0.4);
      $bid = filter_var($value['4'], FILTER_SANITIZE_NUMBER_FLOAT,FILTER_FLAG_ALLOW_FRACTION) *2;
      $bid = "$".$bid."";
        }
        echo '<tr> 
                        <td>' . $value[0] . '</td>
                        <td>' . $value[1] . '</td>
                        <td>' . $value[2] . '</td>
                        <td>' . $clicks . '</td>
                        <td>' . $bid . '</td>
                    </tr>';

    }

}

function fetch_data_from_apis($url, $method)
{
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => $method,
    ));

    $response = curl_exec($curl);
    curl_close($curl);
    return $response;

}

?>
