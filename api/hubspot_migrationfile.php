 <?php

        function httpPost($url,$data){

            $post_json = json_encode($data);


            print_r($post_json);

            $ch = @curl_init();
            @curl_setopt($ch, CURLOPT_POST, true);
            @curl_setopt($ch, CURLOPT_POSTFIELDS, $post_json);
            @curl_setopt($ch, CURLOPT_URL, $url);
            @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json','Authorization: Bearer pat-na1-fdb27478-ec9a-46f0-a48f-fa0437326f37'));
            @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
           
            $output = @curl_exec($ch);
            $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curl_errors = curl_error($ch);
            @curl_close($ch);

            if($status_code == 200 || $status_code == 204){
                return json_decode($output);
            }else{


                echo "output :";
                print_r($output);
                echo "<br>";

                 echo "curl_errors :";
                print_r($curl_errors);
                echo "<br>";


                 echo "status_code :";
                print_r($status_code);
                echo "<br>";
                $myfile = fopen("logs/hubspotachal.log", "a");
                fwrite($myfile, "---------------------------API folder hubspot 2 inside hubspot( ----------------------------------\n\r");
                fwrite($myfile, print_r($output,true));
                fwrite($myfile, print_r($status_code,true));
                fwrite($myfile, print_r($curl_errors,true));
                fwrite($myfile, "\n\r");
                fwrite($myfile, "#######################################################RECORD ENDS HERE #######################################################\n\r");
                fclose($myfile);
        
                return json_decode($output);
            }

        }
    



 // function createHubspotAccountSignup($user,$manualpaid,$hubspotutk){
                
        // $userCountry = getCountry($user["country"]);


        // $manualPaidArray =  array(
        //     'property' => 'manual_original_source_main',
        //     'value' => ''
        // );

        // if((isset($manualpaid)) || (isset($hubspotutk))){

        //     if(@$manualpaid == '' || @$manualpaid == '--'){
        //         $manual_original_source_val = "";
        //         $manual_original_source_drilldown_val = "";
        //     }else{
        //         $manual_original_source_val = "Paid Search";
        //         $manual_original_source_drilldown_val = $manualpaid;    

        //         $manualPaidArray =  array(
        //                     'property' => 'manual_original_source_main',
        //                     'value' => 'PAID_SEARCH'
        //                 );
        //     }
           
        // }else{
        //      $manual_original_source_val = "Offline sources";
        //      $manual_original_source_drilldown_val = "API";
        // }






    $dataObj =  new stdClass;
    $engagement = new stdClass;
    $associations = new stdClass;
    $metadata = new stdClass;
    $from = new stdClass;
    $to = new stdClass;



    $engagement->active = true;
    $engagement->type = 'EMAIL';
    $associations->contactIds = ['5053701'];




    $from->email = "email@domain.com";
    $from->firstName = "Hey";
    $from->lastName = "There";

    $to = [ 'email'=>"contact name <test@test.com>" ];

    $metadata->from  = $from;
    $metadata->to  = $to;
    $metadata->cc  = [];
    $metadata->bcc  = [];
    $metadata->subject  = "This is the subject of the email";
    $metadata->html  = "<div>This is the body of the email</div><div><br></div><div>-Me</div>";
    $metadata->text  = "This is the body of the email-Me";



 
    $dataObj->engagement = $engagement;
    $dataObj->associations = $associations;
    $dataObj->metadata = $metadata;

    // echo "<pre>";

    // print_r(json_encode($dataObj));exit;
        

        $url = " https://api.hubapi.com/engagements/v1/engagements";
        $finalwords = httpPost($url,$dataObj);

        print_r($finalwords);
        return true;       
    // } 


/*function createHubspotAccountutf($id, $hubspotutk){
        $user = GetUserDataByIdHub($id);
        
        if(isset($_REQUEST['hubspotutk']) && $_REQUEST['hubspotutk'] != ""){
            $hubspotutk = htmlspecialchars(@$_REQUEST['hubspotutk'],ENT_QUOTES);
        }elseif(isset($_COOKIE['hubspotutk']) && $_COOKIE['hubspotutk'] != ""){
            $hubspotutk = htmlspecialchars(@$_COOKIE['hubspotutk'],ENT_QUOTES);
        }

        $comments =  new stdClass;
        $comments->name = 'email';
        $comments->value =  $user["email"];

        $data = array(
                'fields' => array(
                    $comments,
                       ),
                     "context" =>
                          array(
                            'hutk' => $hubspotutk
                        ),
            );

        $url = "https://api.hsforms.com/submissions/v3/integration/submit/4458590/34c23c08-7913-45e4-b93a-741cb591100e";
        httpPost($url,$data);
        return true;
    } */


    ?>