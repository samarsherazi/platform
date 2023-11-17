<?php

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// include_once '../classes/dbclass.php';
// $dbclass = new DBClass();
// $connection = $dbclass->getConnection();    


function AuthenticateRequest($user_id,$key)
    {
        global $connection;
        $sql = "SELECT * FROM `api_athentication_migrate`  limit 1;";
        $result   = $connection->query($sql);
        $records = $result->fetch_assoc();
        if($records["API_USER_ID"]==$user_id && $records["SECRET_KEY"]==$key)
        return true;
        else return false;
    }
    ///////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////////////////////////
    function GetUserData($email)
    {
        global $connection;
        $sql = "SELECT `users`.*,users_profile.* FROM `users`,users_profile where users.username=users_profile.username and users.email='$email' limit 1 ";
        $result   = $connection->query($sql);
        $records = $result->fetch_assoc();
        if(count($records)>5){
           $records["password"]="";
        return $records;
        }
        else
        return false;
    }

    // CREATE HUBSPOT DEAL


    // CREATE HUBSPOT ACCOUNT
    function updateHubspotAccount($output){
        
         $hubspot_owner_id = $output->contacts[0]->properties->hubspot_owner_id->value;
        
        if($hubspot_owner_id == '31882824'){
            $data = array(
                        'properties' => array(
                            'hubspot_owner_id' => '58496417',
                        )
                    );

            $vid = $output->contacts[0]->vid;
            $url = "https://api.hubapi.com/crm/v3/objects/contacts/".$vid;
            $output = httpPuthub($url,$data);

            if(@$output){
               return $output;
            }
        }else{
            return 1;
        }
       
    }


    function getDealsCount($email,$allEmails){
        global $connection;
        // $email = 'sharpramankumar@gmail.com';

        $finalOutput = array();
        $finalOutput[] = array('email');
        foreach ($email as $key => $value) {
            // code...
            $url =  "https://api.hubapi.com/contacts/v1/contact/emails/batch/".$value;
           
            $output =  httpGethub($url);
           

            foreach ($output as $key => $outcome) {
                    


                    if(in_array($outcome->properties->email->value, $allEmails)){

                    
                        
                        $numberOfDeals = isset($outcome->properties->num_associated_deals->value) ? : 0; 
                        
                        if($numberOfDeals <= 0){
                            $finalOutput[] = array($outcome->properties->email->value);
                        }
                 
                        

                        
                    }

                
            }
        }
       
        return $finalOutput;
    }

    function checkCreateHubspotAccount($id,$gateway,$amount,$status){
        global $connection;
        //$sql = "SELECT users.*,users_profile.f_name ,users_profile.l_name FROM users  LEFT JOIN  users_profile ON users_profile.username =  users.username WHERE users.id = $id";

        //$query = mysql_query();
        //$user =  mysql_fetch_object($query);
        $today=date("Y-m-d H:i:s");

        $user = GetUserDataByIdHub($id);
        
        $url  = "https://api.hubapi.com/contacts/v1/search/query?q=".$user["email"];
       

        $myfile = fopen(__DIR__.'/logs/hubspot_mydsp_api_export.log', "a");
        fwrite($myfile, "---------------------------inside hubspot( $today $id $url  ----------------------------------\n\r");
        fwrite($myfile, "\n\r");
        fwrite($myfile, "#######################################################RECORD ENDS HERE #########################################################\n\r");
        fclose($myfile);


        $output =  httpGethub($url);

        if(@$output->total){
             $update_status = updateHubspotAccount($output);
            $finalOutput = createHubspotDeal($output,$gateway,$amount,$status);   
            return $finalOutput;
        }else{
            $finalOutput = createHubspotAccount($user,$gateway,$amount,$status);
            return $finalOutput;
        }
    }




    function createHubspotDeal($input,$gateway,$amount,$status){


        $closeDate = (string) (time()*1000);

        if($status == "APPROVED"){
            $setStatus = "closedwon";
        }
        if($status == "PENDING" || $status == "DECLINED"){
            $setStatus = "contractsent";
            $amount = 0;
        }
        if($status == "LOST"){
            $setStatus = "closedlost";
            $amount = $amount * -1;
        }


        // $type = "Paypal";
        $data = array(

                'associations' => array(
                    "associatedVids" => [$input->contacts[0]->vid]
                ),
                'properties' => array(
                    array(
                        'name' => 'dealname',
                        'value' => "MyDSP $gateway"
                    ),
                    array(
                        'name' => 'dealstage',
                        'value' => "$setStatus"
                    ),
                    array(
                        'name' => 'pipeline',
                        'value' => 'default'
                    ),
                    array(
                        'name' => 'amount',
                        'value' => "$amount"
                    ),
                    array(
                        'name' => 'closedate',
                        'value' => "$closeDate"
                    ),
                    array(
                        'name'=>'hubspot_owner_id',
                        'value'=>"58496417"
                    )
                )
            );

        
        $url = "https://api.hubapi.com/deals/v1/deal";
        $output = httpPosthub($url, $data);



        return $output;

    } 

    // HUBSPOT FUNCTIONS ENDS HERE

  

    // CREATE HUBSPOT ACCOUNT
    function createHubspotAccount($user,$gateway,$amount,$status){

        $data = array(
                        'properties' => array(
                            'email' => $user["email"],
                            'firstname' => @$user["f_name"] ? : '',
                            'lastname' => @$user["l_name"] ? : '',
                            'product_bought' => 'MyDSP (ADN)',
                            'client_platfrom_id' => 'YSH'.$user["id"],
                            'contact_type' => 'Advertiser',
                            'credit_rate' => 'Approved',
                            'hubspot_owner_id' => '58496417',
                        )
                    );

        $url = "https://api.hubapi.com/crm/v3/objects/contacts/";
        $output = httpPosthub($url,$data);
        

        if(@$output->vid){
            sleep(10);
            checkCreateHubspotAccount($user["id"],$gateway,$amount,$status);
        }
    } 


  // CURL FUNCTIONS STARTS HERE
    function httpGet($url)
    {
        $ch = curl_init();  
        curl_setopt($ch,CURLOPT_URL,$url);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
        $output=curl_exec($ch);
        $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_errors = curl_error($ch);
        curl_close($ch);

        $result = json_decode($output);
        unset($output);
        if($status_code == 200){
            return $result;
        }else{
            $file = fopen("../../logs/debug_hubspot_mydsp.log","a");;
            fwrite($file,"---------------------- DATE ".date('d-M-Y h:i:s')." ----------\n\r");
            fwrite($file,"---------------------- URL -------------------------------------------\n\r");
            fwrite($file,print_r($url,1));
            fwrite($file,"---------------------- OUTPUT ----------------------------------------\n\r");
            fwrite($file,print_r($result,1));
            fwrite($file,"---------------------- STATUS CODE -----------------------------------\n\r");
            fwrite($file,print_r($status_code,1));
            fwrite($file,"---------------------- CURL ERRORS -----------------------------------\n\r");
            fwrite($file,print_r($curl_errors,1));
            fwrite($file,"----------------------------------------------------------------------\n\r");
            fwrite($file,"===================================================================\r");
            fclose($file);
        }
        return $result;
    }


    function httpPost($url,$data){

        $post_json = json_encode($data);

        $ch = @curl_init();
        @curl_setopt($ch, CURLOPT_POST, true);
        @curl_setopt($ch, CURLOPT_POSTFIELDS, $post_json);
        @curl_setopt($ch, CURLOPT_URL, $url);
        @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
       
        $output = @curl_exec($ch);
        $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_errors = curl_error($ch);

        // echo "output  "; print_r($output);
        // echo "status_code  "; print_r($status_code);
        // echo "curl_errors  "; print_r($curl_errors);

        // exit;
       
        @curl_close($ch);

        if($status_code == 200){
            return json_decode($output);
        }else{

            $file = fopen("../../logs/debug_hubspot_mydsp.log","a");
            fwrite($file,"---------------------- DATE ".date('d-M-Y h:i:s')." ----------\n\r");
            fwrite($file,"---------------------- URL -------------------------------------------\n\r");
            fwrite($file,print_r($url,1));
            fwrite($file,"---------------------- DATA -------------------------------------------\n\r");
            fwrite($file,print_r($data,1));
            fwrite($file,"---------------------- OUTPUT ----------------------------------------\n\r");
            fwrite($file,print_r($result,1));
            fwrite($file,"---------------------- STATUS CODE -----------------------------------\n\r");
            fwrite($file,print_r($status_code,1));
            fwrite($file,"---------------------- CURL ERRORS -----------------------------------\n\r");
            fwrite($file,print_r($curl_errors,1));
            fwrite($file,"----------------------------------------------------------------------\n\r");
            fwrite($file,"===================================================================\r");
            fclose($file);
            // echo "output  "; print_r($output);
            // echo "status_code  "; print_r($status_code);
            // echo "curl_errors  "; print_r($curl_errors);
            // exit;

            return true;
        }

    }





    ////////////////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////////////////////////////
    function RecordTransaction($data,$username,$_type="")
    {   

        $file = fopen("tmp/debug.log","a");
        fwrite($file,"\n\r---------------------- DATE ".date('d-M-Y h:i:s')." ----------\n\r");
        fwrite($file,"\n\r---------------------- data -------------------------------------------\n\r");
        fwrite($file,print_r($data,1));
        fwrite($file,"\n\r---------------------- username -------------------------------------------\n\r");
        fwrite($file,print_r($username,1));
        fwrite($file,"\n\r---------------------- _type ----------------------------------------\n\r");
        fwrite($file,print_r($_type,1));


        // print_r($data);exit;
        global $connection;
        $today=date("Y-m-d H:i:s");
        $TYPE=  filter_var($data->data->type, FILTER_SANITIZE_STRING);
        $AMOUNT=filter_var($data->data->amount, FILTER_SANITIZE_STRING);
        $TYPE=  "Credit";
        if($_type=="charge")
        $TYPE=  "Charge";
        $DATE=  filter_var($data->data->date, FILTER_SANITIZE_STRING);

        $STATUS=  filter_var($data->data->approving_status, FILTER_SANITIZE_STRING);
        if(isset($data->data->GATEWAY))
        $PAYMENT_GATEWAY=  filter_var($data->data->GATEWAY, FILTER_SANITIZE_STRING);
        else
        $PAYMENT_GATEWAY="PAYPAL";
        $GATEWAY_RESPONSE=  json_encode($data->gateway_response);
        $DESCRIPTION=  filter_var($data->data->description, FILTER_SANITIZE_STRING);
        $COMMENTS=  filter_var($data->data->comments, FILTER_SANITIZE_STRING);
        $USERID=  filter_var($data->data->advertiser_id, FILTER_SANITIZE_STRING);

        // if($_SERVER['REMOTE_ADDR'] == "171.61.212.48"){
        //   $STATUS = 'APPROVED';
        // }

        if(strtoupper(trim($STATUS))=="APPROVED"){
        $sql = "INSERT INTO `transactions_migrate` (`user_id`, `username`, `type`, `paypal`, `amount`, `tax`, `bonus`, `date`, `status`, `gateway`, `gateway_response`, `comments`, `description`,`money_applied_date`) ";
        $sql.="VALUES ('$USERID', '$username', '$TYPE', 'Paypal', '$AMOUNT', '0.00', '0.00', '$DATE', '$STATUS', '$PAYMENT_GATEWAY', '$GATEWAY_RESPONSE', '$COMMENTS', '$DESCRIPTION','$today'); ";
        }
        else 
        {
        $sql = "INSERT INTO `transactions_migrate` (`user_id`, `username`, `type`, `paypal`, `amount`, `tax`, `bonus`, `date`, `status`, `gateway`, `gateway_response`, `comments`, `description`) ";
        $sql .="VALUES ('$USERID', '$username', '$TYPE', 'Paypal', '$AMOUNT', '0.00', '0.00', '$DATE', '$STATUS', '$PAYMENT_GATEWAY', '$GATEWAY_RESPONSE', '$COMMENTS', '$DESCRIPTION'); ";

        if($STATUS == "PENDING" && $_type!="charge")
            checkCreateHubspotAccount($USERID,$PAYMENT_GATEWAY,$AMOUNT,$STATUS);
        }

        $result   = $connection->query($sql);
        $lastID= $connection->insert_id;
        if((strtoupper(trim($STATUS))=="APPROVED" || strtoupper(trim($STATUS))=="DECLINED") && $_type!="charge"){
            if(strtoupper(trim($STATUS))=="APPROVED"){



                fwrite($file,"\n\r---------------------- IN APPRROVE IF -----------------------------------\n\r");
               
                AddAmountToUser($USERID,0,$AMOUNT);    

                // MAILCHIMP EMAIL QUEUE
                
                $checkRecord = checkTransactionEmailSent($username);


                fwrite($file,"\n\r---------------------- checkRecord -----------------------------------\n\r");
                fwrite($file,print_r($checkRecord,1));
                


                if(!$checkRecord){
                    $balance_replenished_once = getEmailContent('balance_replenished_once');
                    $event = 'balance_replenished_once';
                }else{
                    $balance_replenished_once = getEmailContent('balance_replenished_top_up');
                    $event = 'balance_replenished_top_up';
                }

                fwrite($file,"\n\r---------------------- balance_replenished_top_up -----------------------------------\n\r");
                fwrite($file,print_r($balance_replenished_once,1));


                $row = GetUserDataByIdHub($USERID);
                $emailQueueData=array();
                
                if($balance_replenished_once){


                    $e_subject = $balance_replenished_once["e_subject"] ? $balance_replenished_once["e_subject"] : '';
                    $e_content = $balance_replenished_once["e_content"];
                    $e_from = $balance_replenished_once["e_from"] ? $balance_replenished_once["e_from"] : '';
                    $e_from_name = $balance_replenished_once["e_from_name"];
                    $e_bcc = $balance_replenished_once["e_bcc"];
                    $e_from_name = $balance_replenished_once["e_from_name"] ? $balance_replenished_once["e_from_name"] : '';
                    $e_reply_to = $balance_replenished_once["e_reply_to"] ? $balance_replenished_once["e_reply_to"] : '';

                    $e_content = str_replace('{ADVERTISER_NAME}',$row['username'],$e_content);
                    $e_content = str_replace('{PLATFORM_NAME}','MYDSP',$e_content);
                    $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$USERID,$e_content);
                    $e_content = str_replace('{AMOUNT}',$AMOUNT,$e_content);
                    // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);
                  
                    $emailQueueData['eq_username'] = $row['username'];
                    $emailQueueData['eq_slug'] = $event;
                    $emailQueueData['eq_subject'] = $e_subject;
                    $emailQueueData['eq_content'] = $e_content;
                    $emailQueueData['eq_to_email'] = $row['email'];
                    $emailQueueData['eq_from_email'] = $e_from;
                    $emailQueueData['eq_from_name'] = $e_from_name;
                    $emailQueueData['eq_bcc_email'] = $e_bcc;
                    $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                    $check = addDataToEailQueue($emailQueueData);


                    fwrite($file,"\n\r---------------------- emailQueueData -----------------------------------\n\r");
                    fwrite($file,print_r($emailQueueData,1));

                    fwrite($file,"\n\r---------------------- Insert check -----------------------------------\n\r");
                    fwrite($file,print_r($check,1));
                    
                    // CODE TO ADD balance_replenished_once EMAIL TO QUEUE : END
                
                }

            }
            checkCreateHubspotAccount($USERID,$PAYMENT_GATEWAY,$AMOUNT,$STATUS);
        }
        else if(strtoupper(trim($STATUS))=="APPROVED" && $_type=="charge"){
            SubtractAmountToUser($USERID,0,$AMOUNT);
            checkCreateHubspotAccount($USERID,$PAYMENT_GATEWAY,$AMOUNT,$STATUS = "LOST");
        }

        fwrite($file,"\n\r----------------------------------------------------------------------\n\r");
        fwrite($file,"===================================================================\n\r");
        fclose($file);    
        return $lastID;


    }
    ///////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////////////////////////
    function GetUserDataById($id)
    {
        global $connection;
        $sql = "SELECT `users`.*,`users`.username as UNAME , users_profile.f_name ,users_profile.l_name,users_profile.country FROM `users` LEFT JOIN users_profile ON users.username = users_profile.username where users.id='$id' limit 1 ";
        $result   = $connection->query($sql);
        $records = $result->fetch_assoc();
   if(count($records)>5){
     $records["password"]="";
    return $records;
    }
    else
    return false;
    }

        ////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////////////////////////////

    function GetUserDataByIdHub($id)
    {
         global $connection;
        $sql = "SELECT `users`.*,`users`.username as UNAME , users_profile.f_name ,users_profile.l_name FROM `users` LEFT JOIN users_profile ON users.username = users_profile.username where users.id='$id' limit 1 ";

        $result   = $connection->query($sql);
        $records = $result->fetch_assoc();

   if($records){
     // $records["password"]="";
    return $records;
    }
    else
    return false;
    }


    ///////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////ChangeUserStatus/////////////////////////////////////////////////////
    function ChangeUserStaus($UserID,$status,$comments="")
    {
        global $connection;
        $UserID=  filter_var($UserID, FILTER_SANITIZE_NUMBER_INT);
        $status=filter_var($status, FILTER_SANITIZE_STRING);
        $comments=  filter_var($comments, FILTER_SANITIZE_STRING);
        $sql = "UPDATE `users` SET `status` = '$status', `comments` = '$comments' WHERE `users`.`id` = $UserID;";
        $result   = $connection->query($sql);
        $records = $connection->affected_rows;
   if($records){
    return $records;
    }
    else
    return false;
    }
    ////////////////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////////////////////////////

       function UpdateTransaction($data,$username)
    {

        $myfile = fopen("tmp/debug.log", "a");
        fwrite($myfile, "---------------------------username  $username ----------------------------------\n\r");
        fwrite($myfile, "---------------------------data   ----------------------------------\n\r");
        fwrite($myfile, print_r($data,true));
        fclose($myfile);


        global $connection;
        $today=date("Y-m-d H:i:s");
        $STATUS=  filter_var($data->data->approving_status, FILTER_SANITIZE_STRING);
        $TID=filter_var($data->TID, FILTER_SANITIZE_NUMBER_INT);
        $sql="UPDATE transactions_migrate as transactions  SET status = '$STATUS' , money_applied_date='$today' WHERE id = $TID";
        
        if(isset($data->data->comments)){
        $COMMENTS=  filter_var($data->data->comments, FILTER_SANITIZE_STRING);
        $sql="UPDATE transactions_migrate as transactions  SET status = '$STATUS', comments = '$COMMENTS' , money_applied_date='$today' WHERE id = $TID";
        }
        

        $myfile = fopen("tmp/debug.log", "a");
        fwrite($myfile, "---------------------------UpdateTransaction (  $today $sql ----------------------------------\n\r");

        $result   = $connection->query($sql);

        fwrite($myfile, "\n\r");
        fwrite($myfile, "#######################################################RECORD ENDS HERE #########################################################\n\r");
        fclose($myfile);

        
        $sql = "SELECT amount,user_id,gateway FROM transactions_migrate as transactions  Where id=$TID AND UPPER(status)='APPROVED'";
        $result   = $connection->query($sql);
        $records = $result->fetch_assoc();
        $amount=$records["amount"];
        $user_id=$records["user_id"];
        AddAmountToUser($user_id,0,$amount);

               $checkRecord = checkTransactionEmailSent($username);


                if(!$checkRecord){
                    $balance_replenished_once = getEmailContent('balance_replenished_once');
                    $event = 'balance_replenished_once';
                }else{
                    $balance_replenished_once = getEmailContent('balance_replenished_top_up');
                    $event = 'balance_replenished_top_up';
                }

              


                $row = GetUserDataByIdHub($user_id);
                $emailQueueData=array();
                
                if($balance_replenished_once){


                    $e_subject = $balance_replenished_once["e_subject"] ? $balance_replenished_once["e_subject"] : '';
                    $e_content = $balance_replenished_once["e_content"];
                    $e_from = $balance_replenished_once["e_from"] ? $balance_replenished_once["e_from"] : '';
                    $e_from_name = $balance_replenished_once["e_from_name"];
                    $e_bcc = $balance_replenished_once["e_bcc"];
                    $e_from_name = $balance_replenished_once["e_from_name"] ? $balance_replenished_once["e_from_name"] : '';
                    $e_reply_to = $balance_replenished_once["e_reply_to"] ? $balance_replenished_once["e_reply_to"] : '';

                    $e_content = str_replace('{ADVERTISER_NAME}',$row['username'],$e_content);
                    $e_content = str_replace('{PLATFORM_NAME}','MYDSP',$e_content);
                    $e_content = str_replace('{PLATFORM_ACCOUNT_ID}',$user_id,$e_content);
                    $e_content = str_replace('{AMOUNT}',$amount,$e_content);
                    // $e_content = str_replace('{TOKEN_URL}',$token_url,$e_content);
                  
                    $emailQueueData['eq_username'] = $row['username'];
                    $emailQueueData['eq_slug'] = $event;
                    $emailQueueData['eq_subject'] = $e_subject;
                    $emailQueueData['eq_content'] = $e_content;
                    $emailQueueData['eq_to_email'] = $row['email'];
                    $emailQueueData['eq_from_email'] = $e_from;
                    $emailQueueData['eq_from_name'] = $e_from_name;
                    $emailQueueData['eq_bcc_email'] = $e_bcc;
                    $emailQueueData['eq_reply_to_email'] = $e_reply_to;
                    $check = addDataToEailQueue($emailQueueData);


                    
                    // CODE TO ADD balance_replenished_once EMAIL TO QUEUE : END
                
                }



        $myfile = fopen("tmp/debug.log", "a");
        fwrite($myfile, "---------------------------before hubspot( $today ----------------------------------\n\r");
         fwrite($myfile, print_r($user_id,true));
         fwrite($myfile, print_r($records,true));
         fwrite($myfile, print_r($records['gateway'],true));
         fwrite($myfile, print_r($amount,true));
         fwrite($myfile, print_r($STATUS,true));
        fwrite($myfile, "\n\r");
        fwrite($myfile, "#######################################################RECORD ENDS HERE #########################################################\n\r");
        fclose($myfile);


        checkCreateHubspotAccount($user_id,$records['gateway'],$amount,$STATUS);


    }
    
    function AddAmountToUser($user_id,$tid=0,$amount=0)
    {
        global $connection;
        if($amount>0)
        $sql="UPDATE users SET money = money  + $amount WHERE id = $user_id";
        else if($tid>0)
        {
        $sql = "SELECT amount FROM transactions_migrate as transactions  Where id=$tid AND UPPER(status)='APPROVED'";
        $result   = $connection->query($sql);
        $records = $result->fetch_assoc();
        $amount=$records["amount"];
        $sql="UPDATE users SET money = money  + $amount WHERE id = $user_id";
        }
        if($amount>0)
        $result   = $connection->query($sql);
        
        $myfile = fopen("tmp/debug.log", "a");
        fwrite($myfile, "---------------------------AddAmountToUser $sql ----------------------------------\n\r");
        fwrite($myfile, "\n\r");
        fwrite($myfile, "#######################################################RECORD ENDS HERE #########################################################\n\r");
        fclose($myfile);
        
    }
    
    
    
    function SubtractAmountToUser($user_id,$tid=0,$amount=0)
    {
        global $connection;
        if($amount>0)
        $sql="UPDATE users SET money = money - $amount WHERE id = $user_id";
        else if($tid>0)
        {
        $sql = "SELECT amount FROM transactions_migrate as transactions  Where id=$tid AND UPPER(status)='APPROVED'";
        $result   = $connection->query($sql);
        $records = $result->fetch_assoc();
        $amount=$records["amount"];
        $sql="UPDATE users SET money = money - $amount WHERE id = $user_id";
        }
        if($amount>0)
        $result   = $connection->query($sql);
        
        $myfile = fopen("tmp/debug.log", "a");
        fwrite($myfile, "---------------------------SubtractAmountToUser$sql ----------------------------------\n\r");
        fwrite($myfile, "\n\r");
        fwrite($myfile, "#######################################################RECORD ENDS HERE #########################################################\n\r");
        fclose($myfile);
        
    }

    function getEmailContent($email_slug){
         global $connection;
        $sql = "SELECT * FROM `transactional_email_content_migrate` WHERE `e_slug`='$email_slug' LIMIT 1";
        $result   = $connection->query($sql);
        $records = $result->fetch_assoc();
        if ($records ) {
            
            return $records;
        }else{
            return false;
        }
    }

    function addDataToEailQueue($emailQueueData){

        global $connection;
        $eq_username = $emailQueueData['eq_username'];
        $eq_slug = $emailQueueData['eq_slug'];
        $eq_subject = $emailQueueData['eq_subject'];
        $eq_content = $connection->real_escape_string($emailQueueData['eq_content']);
        $eq_to_email = $emailQueueData['eq_to_email'];
        $eq_from_email = $emailQueueData['eq_from_email'];
        $eq_from_name = $emailQueueData['eq_from_name'];
        $eq_bcc_email = $emailQueueData['eq_bcc_email'];
        $eq_cc_email = $emailQueueData['eq_cc_email'];
        $eq_reply_to_email = $emailQueueData['eq_reply_to_email'];
        $eq_platform = $emailQueueData['eq_platform'] ? : 'myDSP';

        $sql = "INSERT INTO `email_queue_migrate` (`eq_username`,`eq_platform`, `eq_slug`, `eq_subject`, `eq_content`, `eq_to_email`, `eq_from_email`, `eq_from_name`, `eq_bcc_email`, `eq_cc_email` , `eq_reply_to_email`, `eq_status`) VALUES ('$eq_username','$eq_platform','$eq_slug','$eq_subject','$eq_content','$eq_to_email','$eq_from_email','$eq_from_name','$eq_bcc_email','$eq_cc_email','$eq_reply_to_email', 0)";
        $result   = $connection->query($sql);
        $lastID= $connection->insert_id;
        if ($lastID ) {
            return $lastID;
        }else{
            return "INSERT INTO `email_queue_migrate` (`eq_username`, `eq_slug`, `eq_subject`, `eq_content`, `eq_to_email`, `eq_from_email`, `eq_from_name`, `eq_bcc_email`, `eq_reply_to_email`, `eq_status`) VALUES ('$eq_username','$eq_slug','$eq_subject','$eq_content','$eq_to_email','$eq_from_email','$eq_from_name','$eq_bcc_email','$eq_reply_to_email', 0)";
        }
    }


    function checkTransactionEmailSent($username){
        global $connection;
        
        $sql = "SELECT count(id) as count FROM `transactions_migrate` WHERE `username`='$username' AND type='CREDIT' GROUP BY  `username` LIMIT 1";


        // echo "$sql";
        $result   = $connection->query($sql);
        $records = $result->fetch_assoc();

        // print_r($records);exit;
        if (@$records['count'] > 1 ) {
            return $records;
        }else{
            return false;
        }
    }

    // $check = new stdClass();
    // $data = new stdClass();
    // $data->type = 'Credit';
    // $data->amount = '0.01';
    // $data->approving_status = 'APPROVED';
    // $data->date = '2020-12-09';
    // $data->GATEWAY = 'PAYPAL';
    // $data->description = 'Salinder testing';
    // $data->comments = 'No comments';
    // $data->advertiser_id = 12428;
    // $check->data = $data;

    // RecordTransaction($check,'fabricio+cpc+37','');


    function httpPuthub($url,$data){

        $post_json = json_encode($data);

        $ch = @curl_init();
        @curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');
        @curl_setopt($ch, CURLOPT_POSTFIELDS, $post_json);
        @curl_setopt($ch, CURLOPT_URL, $url);
        @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json','Authorization: Bearer pat-na1-dac87bbf-26cb-4506-b137-f9e3a9b9c805'));
        @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
       
        $output = @curl_exec($ch);
        $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_errors = curl_error($ch);

         // echo "output  "; print_r($output);
         // echo "status_code  "; print_r($status_code);
         // echo "curl_errors  "; print_r($curl_errors);

         // exit;
       
        @curl_close($ch);

        if($status_code == 200){
            return json_decode($output);
        }else{

            $myfile = fopen(__DIR__.'/logs/hubspot_mydsp_api_export.log', "a");
            fwrite($myfile, "---------------------------inside hubspot( ----------------------------------\n\r");
            fwrite($myfile, print_r($output,true));
            fwrite($myfile, print_r($status_code,true));
            fwrite($myfile, print_r($curl_errors,true));
            fwrite($myfile, "\n\r");
            fwrite($myfile, "#######################################################RECORD ENDS HERE #######################################################\n\r");
            fclose($myfile);
            echo "output  "; print_r($output);
            echo "status_code  "; print_r($status_code);
            echo "curl_errors  "; print_r($curl_errors);
            return json_decode($output);
            exit;
        }

    }

    function httpGethub($url)
    {
        $ch = curl_init();  
        curl_setopt($ch,CURLOPT_URL,$url);
        @curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json','Authorization: Bearer pat-na1-dac87bbf-26cb-4506-b137-f9e3a9b9c805'));
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
        $output=curl_exec($ch);
        $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);

        $curl_errors = curl_error($ch);
        curl_close($ch);


         if($status_code == 200 ){
            $result = json_decode($output);
            unset($output);
        }elseif( $status_code == 204){
            return true;
        }else{
            $result = '';
            $fp =  fopen(__DIR__.'/logs/hubspot_mydsp_api_export.log', 'a');
            fwrite($fp, PHP_EOL ."______________________".date('Y-m-d h:i:s')."_____________________________".PHP_EOL );
            fwrite($fp, "FUNCTION NAME : httpGethub".PHP_EOL);
            fwrite($fp, "OUTPUT :".print_r($output,true).PHP_EOL );
            fwrite($fp, "status_code :".print_r($status_code,true).PHP_EOL );
            fwrite($fp, "curl_errors :".print_r($curl_errors,true).PHP_EOL );
            fclose($fp);
        }
       

        return $result;
    }

    function httpPosthub($url,$data){

        $post_json = json_encode($data);

            $fp =  fopen(__DIR__.'/logs/hubspot_mydsp_api_export.log', 'a');
            fwrite($fp, PHP_EOL ."______________________".date('Y-m-d h:i:s')."_____________________________".PHP_EOL );
            fwrite($fp, "FUNCTION NAME : httpPost".PHP_EOL );
            fwrite($fp, "SENDING DATA :".print_r($post_json,true).PHP_EOL );
            fwrite($fp, "DATA :".print_r($data,true).PHP_EOL );
            fwrite($fp, "URL :".print_r($url,true).PHP_EOL );
            fwrite($fp, "CALLER3 :".print_r(debug_backtrace(), true).PHP_EOL );
            fclose($fp);

        $ch = @curl_init();
        @curl_setopt($ch, CURLOPT_POST, true);
        @curl_setopt($ch, CURLOPT_POSTFIELDS, $post_json);
        @curl_setopt($ch, CURLOPT_URL, $url);
        @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json','Authorization: Bearer pat-na1-06492d3d-3a4e-4ff2-9855-3bd304bfd517'));
        @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
       
        $output = @curl_exec($ch);
        $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_errors = curl_error($ch);

            $fp =  fopen(__DIR__.'/logs/hubspot_mydsp_api_export.log', 'a');
            fwrite($fp, PHP_EOL ."______________________".date('Y-m-d H:i:s')."_____________________________".PHP_EOL );
            fwrite($fp, "FUNCTION NAME : httpPost".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($output,true).PHP_EOL );
            fwrite($fp, "DATA :".print_r($data,true).PHP_EOL );
            fwrite($fp, "status_code :".print_r($status_code,true).PHP_EOL );
            fwrite($fp, "curl_errors :".print_r($curl_errors,true).PHP_EOL );
            fclose($fp);

       // print_r($output);exit;
        @curl_close($ch);

        if($status_code == 200 ){
            return json_decode($output);
        }elseif( $status_code == 204){
            return true;
        }else{
            $fp =  fopen(__DIR__.'/logs/hubspot_mydsp_api_export.log', 'a');
            fwrite($fp, PHP_EOL ."______________________".date('Y-m-d H:i:s')."_____________________________".PHP_EOL );
            fwrite($fp, "FUNCTION NAME : httpPost".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($output,true).PHP_EOL );
            fwrite($fp, "DATA :".print_r($data,true).PHP_EOL );
            fwrite($fp, "status_code :".print_r($status_code,true).PHP_EOL );
            fwrite($fp, "curl_errors :".print_r($curl_errors,true).PHP_EOL );
            fclose($fp);
            return json_decode($output);
        }
    }
?>  