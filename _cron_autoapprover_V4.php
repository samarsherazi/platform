<?php

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
 error_reporting(0);


// date_default_timezone_set('America/Los_Angeles');
set_time_limit(1200);

class AutoApproverV4
{

     private $host = "192.168.0.3";
     private $userName = "pads_popeyeads_web";
     private $password = "p0p3y3ads";
     private $dbName = "popeyeads_web_db";
    
 
    private $link;
    private $pendingCampaigns;
    private $approvedCampaigns=[];
    private $declinedCampaigns=[];
    private $adkDeclinedCampaigns=[];

    private $overAllDeclinedCampaigns = [];

    private $secondStageApprovedCampaigns;
    private $secondStageDeclinedCampaigns;

    private $thirdStageApprovedCampaigns;
    private $thirdStageDeclinedCampaigns;

    private $fourthStageApprovedCampaigns;
    private $fourthStageDeclinedCampaigns;

  
    //dont delete this 
     private $newOffersUrl = 'https://login.yeesshh.com/admin/api/OfferNew/?version=4&userToken=aIhpX7i5f2evyJpR&filters=review:true' ;
    //




    //delete between these two IF NEEDED
    //private $newOffersUrl = 'https://login.yeesshh.com/admin/api/OfferNew/?version=4&userToken=aIhpX7i5f2evyJpR' ;

    //delete above


    private $advertiserPaymentUrl = 'https://login.yeesshh.com/admin/api/AdvertiserTransaction/?version=4&userToken=aIhpX7i5f2evyJpR&range=0-10&range=0-10&filters=advertiser:';

    private $offerAdsUrl = 'https://login.yeesshh.com/admin/api/OfferAd/?version=4&userToken=aIhpX7i5f2evyJpR&range=0-10&range=0-100&filters=advertiser:';

   // private $reportsUrl= 'https://login.yeesshh.com/admin/api/AdvertiserReports/banner={banner}/banner?filters=date%3A{endDate}_{startDate}&userToken=aIhpX7i5f2evyJpR';

    private $reportsUrl='https://login.yeesshh.com/admin/api/AdvertiserReports/date?version=4&userToken=aIhpX7i5f2evyJpR&filters=date:{endDate}_{startDate};offer:{banner}';
    
    /*
     Divided into 3 parts:

     Part 1: In the initial stage, we correlate users with the advertiser_ids obtained from the $newOffersUrl.
     Subsequently, we verify the presence of any active projects associated with those advertisers and approve the corresponding campaigns.

     Part 2: Moving to the second stage, we examine the campaigns that were declined in the first stage to verify whether
     their advertiser_ids have approved payments.
     This information is retrieved from the $advertiserPaymentUrl for each advertiser.

     Part 3: Advancing to the third stage, we try-out the campaigns previously declined in the second stage to determine if
     their advertiser_ids have PAYPAL or BANKWIRE payments via the $transactionApiUrl.
  */
    public function __construct()
    {
        $this->connectToDb();
        $this->fetchPendingCampaigns();
        $this->checkCampaignsFirstStage();
        $this->checkCampaignsSecondAndThirdStage();
        $this->fourthStage();
        $this->approveCampaigns();
        $this->updateStatus();
    }

    public function connectToDb()
    {
        $this->link = new mysqli("$this->host", "$this->userName", "$this->password", "$this->dbName") or die('Can not connect.');
    }

    function writeLog($content)
    {
        $logFilePath = "logs/autoApproverV4_staging.logs";

        // Check if the log file exists, if not, create it
        if (!file_exists($logFilePath)) {
            $logFile = fopen($logFilePath, "w");
            fclose($logFile);
        }

        // Append content to the log file
        file_put_contents($logFilePath, $content . PHP_EOL, FILE_APPEND);
    }

    public function fetchPendingCampaigns()
    {
        $curl_session = curl_init();


        curl_setopt($curl_session, CURLOPT_URL, $this->newOffersUrl);
        curl_setopt($curl_session, CURLOPT_RETURNTRANSFER, 1);

        //this must  be commented out in production(removed SSL verifier)
        // curl_setopt($curl_session, CURLOPT_SSL_VERIFYPEER, false);
        //  curl_setopt($curl_session, CURLOPT_SSL_VERIFYHOST, false);

        //

        


        $response = curl_exec($curl_session);

        if (curl_errno($curl_session)) {
            echo 'Curl error: ' . curl_error($curl_session);
        }

        curl_close($curl_session);
        $this->pendingCampaigns = [];

        $count = 0;

        $arr = json_decode($response, TRUE);

        foreach ($arr["response"]["rows"] as $record) {
            $count++;

            $adArray = $record["Ad"]["value"];

            foreach ($adArray as $adKeyValue => $adDetails) {
                // Access the approval status for the current ad
                $approvalStatus = $adDetails["approval_status"];

                // Check if the approval status is "APPROVED"
               if ($approvalStatus !== "APPROVED") {
               // if ($approvalStatus == "APPROVED") {
                    $this->pendingCampaigns[] = [
                        'row_number' => $count,
                        'advertiser_id' => $record["advertiser_id"],
                        'campaign_name' => $record["name"],
                        'campaign_id' => $record["id"],
                        'ad_campaign_id' => $record["ad_campaign_id"],
                        "adKeyValue" => $adKeyValue
                    ];
                }
            }

            if(count( $this->pendingCampaigns) == 0){

            }
        }
      
    }

    //pending campigns will be checked for approval
    public function checkCampaignsFirstStage()
    {
        $pendingCampaigns = $this->pendingCampaigns;
        $count = 0;


       $this->writeLog('----------------------User mapping + first stage------------------');
        echo '<h1>----------------------User mapping + first stage------------------</h1>';

       $this->writeLog('Total number of campaigns are  ' . count($this->pendingCampaigns));
        echo 'Total number of PENDING campaigns are  ' . count($this->pendingCampaigns) . '<br>';

       $this->writeLog('-----------------------------------------------------------');
        echo '<h1>-----------------------------------------------------------</h1>';
        echo '<h2>----------------------MYDSP SIDE---------------------</h2>';

        foreach ($pendingCampaigns as $pendingCampaign) {
            
            $query = "SELECT * FROM `user_platform_mapping` WHERE platform_user_id = '{$pendingCampaign['advertiser_id']}' AND platform_name = 'my.yeesshh'";
            $result = $this->link->query($query);
            $row = $result->fetch_assoc();
            $count++;


            // get the username from the users table
            if ($row) {
                $logMessage = $count . ' .advertiser_id is ' . $pendingCampaign['advertiser_id'] . '  and mydsp_user_id is' . $row["mydsp_user_id"];
               $this->writeLog($logMessage);
                echo $logMessage . '<br>';
            } else {
                $logMessage = $count . ' .advertiser_user_id ' . $pendingCampaign['advertiser_id'] . ' project not found';
               $this->writeLog($logMessage);
                echo $logMessage . '<br>';
            }

            if ($row["mydsp_user_id"] != 0) {
                $query2 = "SELECT * fROM users WHERE id={$row["mydsp_user_id"]} ";

                $result2 = $this->link->query($query2);
                $row2 = $result2->fetch_assoc();
                $row2count = $result2->num_rows;

                if ($row2count != 0) {
                    $logMessage = 'mydsp is' . $row["mydsp_user_id"] . ' and  Username is ' . $row2["username"];
                   $this->writeLog($logMessage);
                    echo $logMessage . '<br>';

                    $query3 = "SELECT * FROM campaigns WHERE username = '{$row2["username"]}' AND status = 'Active'";
                    $result3 = $this->link->query($query3);
                    $row3 = $result3->fetch_array();
                    $row3Count = $result3->num_rows;

                    if ($row3Count != 0) {
                        $logMessage = $pendingCampaign['campaign_name'] . ' is approved the already active campaign is ' . $row3['title'];
                       $this->writeLog($logMessage);
                        echo $logMessage . '<br>';
                        $this->approvedCampaigns[] = [
                            "campaign_id" => $pendingCampaign['campaign_id'],
                            "campaign_name" => $pendingCampaign['campaign_name'],
                            "advertiser_id" => $pendingCampaign['advertiser_id'],
                            "status" => 'approved',
                            "adKeyValue" =>$pendingCampaign['adKeyValue'],
                            'ad_campaign_id' => $pendingCampaign["ad_campaign_id"],
                            "reason" => 'found an already active campaign for this advertiser on MYDSP '.$pendingCampaign['advertiser_id'],
                        ];
                    } else {
                        $logMessage = $pendingCampaign['campaign_name'] . ' is declined';
                       $this->writeLog($logMessage);
                        echo $logMessage . '<br>';
                        $this->declinedCampaigns[] = [
                            "campaign_id" => $pendingCampaign['campaign_id'],
                            "campaign_name" => $pendingCampaign['campaign_name'],
                            "advertiser_id" => $pendingCampaign['advertiser_id'],
                            "adKeyValue" =>$pendingCampaign['adKeyValue'],
                            "ad_campaign_id" => $pendingCampaign["ad_campaign_id"],
                            "status" => 'declined'
                        ];
                    }
                } else {
                    $logMessage = ' Username not found <br>' . $pendingCampaign['campaign_name'] . ' is declined No project is found <br>';
                   $this->writeLog($logMessage);
                    echo $logMessage;
                    $this->declinedCampaigns[] = [
                        "campaign_id" => $pendingCampaign['campaign_id'],
                        "campaign_name" => $pendingCampaign['campaign_name'],
                        "advertiser_id" => $pendingCampaign['advertiser_id'],
                        "adKeyValue" =>$pendingCampaign['adKeyValue'],
                        "ad_campaign_id" => $pendingCampaign["ad_campaign_id"],
                        "status" => 'declined'
                    ];
                }
            } else {
                $logMessage = ' mydsp id is Not found  ' . $pendingCampaign['campaign_name'] . ' is declined';
               $this->writeLog($logMessage);
                echo $logMessage.'<br>';
                $this->declinedCampaigns[] = [
                    "campaign_id" => $pendingCampaign['campaign_id'],
                    "campaign_name" => $pendingCampaign['campaign_name'],
                    "advertiser_id" => $pendingCampaign['advertiser_id'],
                    "adKeyValue" =>$pendingCampaign['adKeyValue'],
                    "ad_campaign_id" => $pendingCampaign["ad_campaign_id"],
                    "status" => 'declined'
                ];
            }
        }

        echo '<h2>----------------------ADK SIDE (Offer ads)---------------------</h2>';

        $rowsCount2 = 0 ;

        foreach($this->declinedCampaigns as $declinedCampaign){
            $rowsCount2 ++;


            $curl_session2 = curl_init();

            curl_setopt($curl_session2, CURLOPT_URL, $this->offerAdsUrl . $declinedCampaign["advertiser_id"]);
            // Set the timeout options
            curl_setopt($curl_session2, CURLOPT_TIMEOUT, 200);
            curl_setopt($curl_session2, CURLOPT_CONNECTTIMEOUT, 200);
            curl_setopt($curl_session2, CURLOPT_RETURNTRANSFER, true);

            //this must  be commented out in production(removed SSL verifier)
            // curl_setopt($curl_session2, CURLOPT_SSL_VERIFYPEER, false);
            // curl_setopt($curl_session2, CURLOPT_SSL_VERIFYHOST, false);

            //

            $response = curl_exec($curl_session2);

            if (curl_errno($curl_session2)) {
               $this->writeLog('Curl error: ' . curl_error($curl_session2));
                echo 'Curl error: ' . curl_error($curl_session2);
            }

            curl_close($curl_session2);

            $data = json_decode($response, true);

            $hasRun = false;
           

            foreach($data["response"]["rows"] as $key => $value){
                if (!$hasRun) {
                    // Your code to run only once goes here
            
                    // Set the flag to true to ensure it doesn't run again
                    $hasRun = true;
                

                
                 if($value["status"] == "APPROVED"){
                

                    $this->approvedCampaigns[] = [
                        "campaign_id" => $declinedCampaign['campaign_id'],
                        "campaign_name" => $declinedCampaign['campaign_name'],
                        "advertiser_id" => $declinedCampaign['advertiser_id'],
                        "status" => 'approved',
                        "adKeyValue" => $declinedCampaign['adKeyValue'],
                        "ad_campaign_id" => $pendingCampaign["ad_campaign_id"],
                        "reason" => 'found an already active campaign for this advertiser on ADKERNEL '.$declinedCampaign['advertiser_id'],
                    ];

                echo $rowsCount2.' .found an approved camaigns for the advertiser '.$declinedCampaign['advertiser_id'].' on ADKERNEL <br>'  ;  
                        echo 'Campaign approved campaign '.$declinedCampaign['campaign_name'].' <br>'  ;  


                }else{
                    $this->adkDeclinedCampaigns[] = [
                        "campaign_id" => $declinedCampaign['campaign_id'],
                        "campaign_name" => $declinedCampaign['campaign_name'],
                        "advertiser_id" => $declinedCampaign['advertiser_id'],
                        "adKeyValue" =>$declinedCampaign['adKeyValue'],
                        "ad_campaign_id" => $declinedCampaign["ad_campaign_id"],
                        "status" => 'declined'
                    ];

                            echo $rowsCount2 .' .No approved campaign was found on ADK for the advertiser  '.$declinedCampaign['advertiser_id'].'<br>';
                            echo $declinedCampaign['campaign_name'].'   is declined<br>';
                           }

                }
            }
        }

        $this->declinedCampaigns = $this->adkDeclinedCampaigns;
    }


    public function checkCampaignsSecondAndThirdStage()
    {

        if(count($this->declinedCampaigns) != 0){


       $this->writeLog('----------------------Second Stage------------------');
        echo '<h1>----------------------Second Stage------------------</h1>';
        echo 'Total number of campaigns are  ' . count($this->pendingCampaigns) . '<br>';
        echo 'Number of approved campaigns ' . count($this->approvedCampaigns) . '<br>';
        echo 'Number of declined campaigns ' . count($this->declinedCampaigns) . '<br>';
        echo '<h1>-----------------------------------------------------------</h1>';
        //$this->declinedCampaigns = [];

        $totalRows = 0;
        $totalResponse = [];
        //$queryString='';
        foreach ($this->declinedCampaigns as $declinedCampaign) {
            //$queryString.=$declinedCampaign["advertiser_id"];
            $totalRows++;

            $curl_session2 = curl_init();

            curl_setopt($curl_session2, CURLOPT_URL, $this->advertiserPaymentUrl . $declinedCampaign["advertiser_id"]);
            // Set the timeout options
            curl_setopt($curl_session2, CURLOPT_TIMEOUT, 200);
            curl_setopt($curl_session2, CURLOPT_CONNECTTIMEOUT, 200);
            curl_setopt($curl_session2, CURLOPT_RETURNTRANSFER, true);

            //this must  be commented out in production(removed SSL verifier)
        //    curl_setopt($curl_session2, CURLOPT_SSL_VERIFYPEER, false);
        //    curl_setopt($curl_session2, CURLOPT_SSL_VERIFYHOST, false);

            //

            $response = curl_exec($curl_session2);

            if (curl_errno($curl_session2)) {
               $this->writeLog('Curl error: ' . curl_error($curl_session2));
                echo 'Curl error: ' . curl_error($curl_session2);
            }

            curl_close($curl_session2);

            $data = json_decode($response, true);

            array_push($totalResponse, $data);


           // var_dump($data);
           $hasRun = false;

            if (!empty($data['response']['rows'])) {
                foreach ($data['response']['rows'] as $row) {

                    if (!$hasRun) {
                        // Your code to run only once goes here
                
                        // Set the flag to true to ensure it doesn't run again
                        $hasRun = true;
                    
    
                //    / echo $row['approving_status'] ;

                    if ($row['approving_status'] == "APPROVED" && $row['advertiser_id'] == $declinedCampaign["advertiser_id"]) {
                        $this->secondStageApprovedCampaigns[] = [
                            "campaign_id" => $declinedCampaign['campaign_id'],
                            "campaign_name" => $declinedCampaign['campaign_name'],
                            "advertiser_id" => $declinedCampaign['advertiser_id'],
                            "adKeyValue" =>$declinedCampaign['adKeyValue'],
                            "status" => 'approved',
                            "ad_campaign_id" => $declinedCampaign["ad_campaign_id"],
                            "reason" => 'found an approved transcation for this advertiser '.$declinedCampaign['advertiser_id']
                        ];

                        $logMessage = $totalRows . '. ' . $declinedCampaign['campaign_name'] . ' with id ' . $declinedCampaign['campaign_id'] . ' with advertiser id ' . $declinedCampaign['advertiser_id'] . ' <h5>has a transaction</h5>';
                       $this->writeLog($logMessage);
                        echo $logMessage . '<br>';
                        //echo 'Approved';
                    } else {
                        //$count_declined++;

                        $this->secondStageDeclinedCampaigns[] = [
                            "campaign_id" => $declinedCampaign['campaign_id'],
                            "campaign_name" => $declinedCampaign['campaign_name'],
                            "advertiser_id" => $declinedCampaign['advertiser_id'],
                            "adKeyValue" =>$declinedCampaign['adKeyValue'],
                            "ad_campaign_id" => $declinedCampaign["ad_campaign_id"],
                            "status" => 'declined'
                        ];

                        $logMessage = $totalRows . '. ' . $declinedCampaign['campaign_name'] . ' with id ' . $declinedCampaign['campaign_id'] . ' with advertiser id ' . $declinedCampaign['advertiser_id'] . ' is declined';
                       $this->writeLog($logMessage);
                        echo $logMessage . '<br>';
                       
                    }
                    }
                }
            } else {

                $this->secondStageDeclinedCampaigns[] = [
                    "campaign_id" => $declinedCampaign['campaign_id'],
                    "campaign_name" => $declinedCampaign['campaign_name'],
                    "advertiser_id" => $declinedCampaign['advertiser_id'],
                    "adKeyValue" =>$declinedCampaign['adKeyValue'],
                    "ad_campaign_id" => $declinedCampaign["ad_campaign_id"],
                    "status" => 'declined'
                ];

                $logMessage = $totalRows . '. ' . $declinedCampaign['campaign_name'] . ' with id ' . $declinedCampaign['campaign_id'] . ' with advertiser id ' . $declinedCampaign['advertiser_id'] . ' is declined';
               $this->writeLog($logMessage);
                echo $logMessage . '<br>';
                //echo 'Not approved';
            }
        }
        
           // $this->approvedCampaigns = array_merge($this->approvedCampaigns, $this->secondStageApprovedCampaigns);
       
        $this->declinedCampaigns = $this->secondStageDeclinedCampaigns;

        echo '<br> Out of  ' . $totalRows . ' previously declined campaigns<br>';
        echo '<br> number of approved campaigns(second stage) are ' . count($this->secondStageApprovedCampaigns) . '<br>';
        echo ' number of declined campaigns are (second stage)    ' . count($this->secondStageDeclinedCampaigns) . '<br>';


        if(count($this->secondStageApprovedCampaigns) !== 0){

            $this->writeLog('----------------------Third Stage------------------');
            echo '<h1>----------------------Third Stage------------------</h1>';
            echo 'Total number of campaigns are  ' . count($this->pendingCampaigns) . '<br>';
                echo 'Number of approved campaigns (2nd stage)  ' . count($this->secondStageApprovedCampaigns) . '<br>';
            echo 'Number of declined campaigns ' . count($this->declinedCampaigns) . '<br>';
            echo '<h1>-----------------------------------------------------------</h1>';
            foreach ($this->secondStageApprovedCampaigns as $declinedCampaign) {

                foreach ($totalResponse as $value) {
                  
                    foreach($value['response']["rows"] as $key2 => $value2) {
                            $description = strtolower($value2["description"]);
                            $paymentMethod =  strtolower($value2["payment_system"]);

                            $containsBankWire = strpos($description, 'bank wire') !== false || strpos($description, 'bankwire') !== false;
                            $containsPayPal = strpos($description, 'paypal') !== false || strpos($description, 'pay pal') !== false;
                            $paymentMethodContainsPaypal = strpos($paymentMethod, 'paypal') !== false || strpos($paymentMethod, 'pay pal') !== false;

                        }

                }

                 if ($containsBankWire !== false || $containsPayPal !== false || $paymentMethodContainsPaypal !== false ) {
                   // if ($containsBankWire == false || $containsPayPal !== false || $paymentMethodContainsPaypal !== false ) {

                

                    $this->thirdStageApprovedCampaigns[] = [
                        "campaign_id" => $declinedCampaign["campaign_id"],
                        "campaign_name" => $declinedCampaign["campaign_name"],
                        "advertiser_id" => $declinedCampaign["advertiser_id"],
                        "adKeyValue" =>$declinedCampaign['adKeyValue'],
                        "ad_campaign_id" => $declinedCampaign["ad_campaign_id"],
                        "status" => 'approved',
                        "reason" => 'found out Bank wire or Paypal in the description'.$declinedCampaign['advertiser_id']
                        
                    ];

                    $logMessage = $declinedCampaign["campaign_name"] . ' with id ' . $declinedCampaign["campaign_id"] . ' with advertiser id ' . $declinedCampaign["advertiser_id"] . ' is approved';
                    $this->writeLog($logMessage);
                    echo $logMessage . '<br>';
                } else {
                    $this->thirdStageDeclinedCampaigns[] = [
                        "campaign_id" => $declinedCampaign["campaign_id"],
                        "campaign_name" => $declinedCampaign["campaign_name"],
                        "advertiser_id" => $declinedCampaign["advertiser_id"],
                        "adKeyValue" =>$declinedCampaign['adKeyValue'],
                        "ad_campaign_id" => $declinedCampaign["ad_campaign_id"],
                        "status" => 'declined'
                    ];

                    $logMessage = $declinedCampaign["campaign_name"] . ' with id ' . $declinedCampaign["campaign_id"] . ' with advertiser id ' . $declinedCampaign["advertiser_id"] . ' is declined';
                    $this->writeLog($logMessage);
                    echo $logMessage . '<br>';

                    
                }
            }

            echo '<br> Out of  ' . count($this->secondStageApprovedCampaigns) . ' previously approved campaigns<br>';
            echo '<br> number of FINAL approved campaigns are ' . count($this->thirdStageApprovedCampaigns) . '<br>';
            echo ' number of FINAL declined campaigns are   ' . count($this->thirdStageDeclinedCampaigns) . '<br>';

            if(count($this->thirdStageApprovedCampaigns)!== 0){
                $this->approvedCampaigns = $this->thirdStageApprovedCampaigns;
            }    
            $this->declinedCampaigns = $this->thirdStageDeclinedCampaigns;
        
        
            }else{
                echo 'No campaign was approved in 3rd stage';
                if(count($this->secondStageApprovedCampaigns)!== 0){
                    $this->approvedCampaigns = $this->secondStageApprovedCampaigns;
                }    
                
                }
        } else{
            echo '<h1>----------All the campaigns are already approved-------------</h1><h5>Ending Now</h5>';

            }    
        
    }

    public function fourthStage()
    {
        echo '<h1>----------Fourth Stage----------</h1>';

        // echo '<pre>';
        // var_dump($this->declinedCampaigns);
        // echo '</pre>';

        $startDate = date("Y-m-d");
        $endDate = date("Y-m-d", strtotime("-3 months"));

        $url = str_replace('{startDate}', $startDate,$this->reportsUrl);
        $url = str_replace('{endDate}', $endDate,$url);

        $countfourth = 0;

        $thirdStageApprovedCampaigns = is_array($this->thirdStageApprovedCampaigns) ? $this->thirdStageApprovedCampaigns : [];

        
        
        // Find the difference between the arrays
       // $overAllDeclinedCampaigns = array_diff($this->pendingCampaigns, $thirdStageApprovedCampaigns);

        $overAllDeclinedCampaigns = array_diff($this->adkDeclinedCampaigns , $thirdStageApprovedCampaigns);
       
        $this->overAllDeclinedCampaigns= $overAllDeclinedCampaigns ;

        if(count($overAllDeclinedCampaigns) !== 0){
        //if(count($this->thirdStageDeclinedCampaigns) !==0){
           
       
            echo 'Number of over all declined campaigns  ' . count($this->overAllDeclinedCampaigns) . '<br>';   
            echo '<h1>-----------------------------------------------------------</h1>';
            

             foreach($this->overAllDeclinedCampaigns as $declinedCampaign ){
                //foreach($this->declinedCampaigns as $declinedCampaign ){
                $countfourth ++;

               // $adCampaignId = $declinedCampaign["ad_campaign_id"];
                $campaignId = $declinedCampaign["campaign_id"];

                $curlUrl = str_replace('{banner}',$campaignId,$url);

                echo $countfourth.'  .URL is  '.$curlUrl.'<br>';

                $curl_fourthStage = curl_init();
                curl_setopt($curl_fourthStage, CURLOPT_URL, $curlUrl);
                curl_setopt($curl_fourthStage, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($curl_fourthStage, CURLOPT_HTTPHEADER, [
                    'Content-Type: application/json',
                ]);
                //curl_setopt($curl_fourthStage, CURLOPT_POSTFIELDS,json_encode($curl_fourthStage));
        
                //this must  be commented out in production(removed SSL verifier)
                // curl_setopt($curl_fourthStage, CURLOPT_SSL_VERIFYPEER, false);
                // curl_setopt($curl_fourthStage, CURLOPT_SSL_VERIFYHOST, false);
                // curl_setopt($curl_fourthStage, CURLOPT_TIMEOUT, 60);
                // curl_setopt($curl_fourthStage, CURLOPT_CONNECTTIMEOUT, 20);
                //

                $response = curl_exec($curl_fourthStage);

                if (curl_errno($curl_fourthStage)) {
                $this->writeLog('Curl error: ' . curl_error($curl_fourthStage));
                    echo 'Curl error: ' . curl_error($curl_fourthStage);
                }
                $response_array = json_decode($response, true);

                

                curl_close($curl_fourthStage);



                if (!empty($response_array['response']['list']['rows'])) {
                    $logMessage = $declinedCampaign['campaign_name'] . ' is approved found some data in reports ' ;
                   $this->writeLog($logMessage);
                    echo $logMessage . '<br>';
                    $this->approvedCampaigns[] = [
                        "campaign_id" => $declinedCampaign['campaign_id'],
                        "campaign_name" => $declinedCampaign['campaign_name'],
                        "advertiser_id" => $declinedCampaign['advertiser_id'],
                        "status" => 'approved',
                        "adKeyValue" =>$declinedCampaign['adKeyValue'],
                        'ad_campaign_id' => $declinedCampaign["ad_campaign_id"],
                        "reason" => 'found data in reports for this campaign '.$declinedCampaign['advertiser_id'],
                    ];
                } else {
                    $logMessage = $declinedCampaign['campaign_name'] . ' is declined';
                   $this->writeLog($logMessage);
                    echo $logMessage . '<br>';
                    $this->fourthStageDeclinedCampaigns[] = [
                        "campaign_id" => $declinedCampaign['campaign_id'],
                        "campaign_name" => $declinedCampaign['campaign_name'],
                        "advertiser_id" => $declinedCampaign['advertiser_id'],
                        "adKeyValue" =>$declinedCampaign['adKeyValue'],
                        "ad_campaign_id" => $declinedCampaign["ad_campaign_id"],
                        "status" => 'declined'
                    ];
                }
               // $this->approvedCampaigns = $this->fourthStageApprovedCampaigns;
                $this->declinedCampaigns = $this->fourthStageDeclinedCampaigns;

            
            
            }

        }else{echo 'Nothing to approve';}

        echo '<h1>Here are the following approved campaigns</h1>';
        echo '<pre>';
        var_dump($this->approvedCampaigns);
        echo '</pre>';
    }


    public function approveCampaigns()
    {
        $emailMessage = "Following Campaign/s are not approved <br>";

        if(!empty($this->thirdStageDeclinedCampaigns)){
        foreach($this->thirdStageDeclinedCampaigns as $declinedCampaign ){
                $emailMessage.=  $declinedCampaign["campaign_name"] .' having id ' . $declinedCampaign["campaign_id"] . '  with Advertiser Id ' . $declinedCampaign["advertiser_id"].'<br>';

            }
        }

            $to = "fabricio@yeesshh.com";
            $headers = "From: root@popeyeads.net";
        $subject = "Auto Approver V4 declined campaigns " . date("Y-m-d H:i:s");
            $txt = $emailMessage;
        
        mail($to, $subject, $txt, $headers);

        
        echo '<h1>------------------------Approving stage-----------------------</h1>';
        echo '<br>';
  
        $requestParameters=[];

        $logMessage='following campaigns are approved';

        $approveCount = 0;

        

        if(count($this->approvedCampaigns) > 0){
            foreach($this->approvedCampaigns as $approvedCampaign){
                $approvingUrl = "https://login.yeesshh.com/admin/api/OfferNew/Ad/".$approvedCampaign["campaign_id"]."?&userToken=aIhpX7i5f2evyJpR&range=0-10";

                $adkeyRequestValue = intval(substr($approvedCampaign["adKeyValue"], 1, -1));
                $requestParameters = [
                    "mode" => "UPDATE",
                    "edit" => [
                            ["id" => $adkeyRequestValue, "approval_status" => "APPROVED"]  
                    ]
                ];   

                $curl_approvalRequest = curl_init();
                curl_setopt($curl_approvalRequest, CURLOPT_URL, $approvingUrl);
                curl_setopt($curl_approvalRequest, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($curl_approvalRequest, CURLOPT_CUSTOMREQUEST, "PUT"); 
                curl_setopt($curl_approvalRequest, CURLOPT_HTTPHEADER, [
                    'Content-Type: application/json',
                ]);
                curl_setopt($curl_approvalRequest, CURLOPT_POSTFIELDS,json_encode($requestParameters));
        
                //this must  be commented out in production(removed SSL verifier)
                // curl_setopt($curl_approvalRequest, CURLOPT_SSL_VERIFYPEER, false);
                // curl_setopt($curl_approvalRequest, CURLOPT_SSL_VERIFYHOST, false);
                // curl_setopt($curl_approvalRequest, CURLOPT_TIMEOUT, 60);
                // curl_setopt($curl_approvalRequest, CURLOPT_CONNECTTIMEOUT, 20);
                //

                $response = curl_exec($curl_approvalRequest);

                if (curl_errno($curl_approvalRequest)) {
                $this->writeLog('Curl error: ' . curl_error($curl_approvalRequest));
                    echo 'Curl error: ' . curl_error($curl_approvalRequest);
                }

                curl_close($curl_approvalRequest);

                $approveCount ++;
                $logMessage=  $approveCount.'. campaign Name is '. $approvedCampaign["campaign_name"].' with id '.$approvedCampaign["campaign_name"].' advertiser id is '.$approvedCampaign["advertiser_id"].' is approved';

                echo '<br>'.$response;
            
            
                $this->writeLog( date("Y-m-d H:i:s"));
                $this->writeLog($logMessage);
                $this->writeLog( "Reason: ". $approvedCampaign["reason"]);
        
            }



            //---------------------DECLINING CAMPAIGN----------------------------


            // foreach($this->declinedCampaigns as $declinedCampaign){
            //     $decliningUrl = "https://login.yeesshh.com/admin/api/OfferNew/Ad/".$approvedCampaign["campaign_id"]."?&token=u3mDnA72i5bi5RdMEiPhfiskmhOFZ7dq.u3&range=0-10";

            //     $adkeyRequestValue = intval(substr($declinedCampaign["adKeyValue"], 1, -1));
            //     $requestParameters = [
            //         "mode" => "UPDATE",
            //         "edit" => [
            //                 ["id" => $adkeyRequestValue, "approval_status" => "DECLINED"]  
            //         ]
            //     ];   

            //     $curl_decliningRequest = curl_init();
            //     curl_setopt($curl_decliningRequest, CURLOPT_URL, $decliningUrl);
            //     curl_setopt($curl_decliningRequest, CURLOPT_RETURNTRANSFER, 1);
            //     curl_setopt($curl_decliningRequest, CURLOPT_CUSTOMREQUEST, "PUT"); 
            //     curl_setopt($curl_decliningRequest, CURLOPT_HTTPHEADER, [
            //         'Content-Type: application/json',
            //     ]);
            //     curl_setopt($curl_decliningRequest, CURLOPT_POSTFIELDS,json_encode($requestParameters));
        
            //     //this must  be commented out in production(removed SSL verifier)
            //     // curl_setopt($curl_decliningRequest, CURLOPT_SSL_VERIFYPEER, false);
            //     // curl_setopt($curl_decliningRequest, CURLOPT_SSL_VERIFYHOST, false);
            //     // curl_setopt($curl_decliningRequest, CURLOPT_TIMEOUT, 60);
            //     // curl_setopt($curl_decliningRequest, CURLOPT_CONNECTTIMEOUT, 20);
            //     //

            //     $response = curl_exec($curl_decliningRequest);

            //     if (curl_errno($curl_decliningRequest)) {
            //     $this->writeLog('Curl error: ' . curl_error($curl_approvalRequest));
            //         echo 'Curl error: ' . curl_error($curl_decliningRequest);
            //     }

            //     curl_close($curl_decliningRequest);

            //     $approveCount ++;
            //     $logMessage=  $approveCount.'. campaign Name is '. $declinedCampaign["campaign_name"].' with id '.$declinedCampaign["campaign_name"].' advertiser id is '.$declinedCampaign["advertiser_id"].' is approved';

            //     echo '<br>'.$response;
            
            
            //     $this->writeLog( date("Y-m-d H:i:s"));
            //     $this->writeLog($logMessage);
            //     $this->writeLog( "Reason: ". $declinedCampaign["reason"]);
        
            // }
        }else{ echo '<p> No Campaign is approved</h2>'; }

    }

    public function updateStatus(){

        $this->writeLog('<br>---------------------Status Change logs of campaigns-------------------------------<br>');
        echo '<h1>---------------------Status Change logs of campaigns-------------------------------<h1>';

        $statusChangeCount = 0;
        $toDo = '';
        
        $requestParameters = [];   

        if(count($this->approvedCampaigns) !== 0 ){
            foreach($this->approvedCampaigns as  $approvedCampaign){

                $campaignId = $approvedCampaign['ad_campaign_id'];

                $campaignId = str_replace("[","",$campaignId );
                $campaignId = str_replace("]","",$campaignId );
                $campaignId = str_replace("'","",$campaignId );

                $statusUpdateUrl = 'https://login.yeesshh.com/admin/api/Campaign/'.$campaignId .'?userToken=aIhpX7i5f2evyJpR';

                
                $result = $this->link->query("SELECT * FROM `campaigns_adk` WHERE `campaign_id`='{$campaignId}'") ;
                $details = mysqli_fetch_array($result);
                // $details['status_after_approval'] = 1 ;
                if(mysqli_num_rows($result)!== 0){
                    $statusAfterApproval = $details['status_after_approval'];

                    //check status after approval (1 MEANS ACTIVE 0 MEANS PAUSED)
                
                    if($statusAfterApproval == 1){

                    $toDo = "Active";    
                    //Add activate params
                    $requestParameters = [
                        'is_active' => true,
                    ];

                    }elseif($statusAfterApproval == 0){

                        $toDo = "Pause";   
                    //Add Pause params
                    $requestParameters = [
                        'is_active' => false,
                    ];
                    }



                    $curl_updateRequest = curl_init();
                    curl_setopt($curl_updateRequest, CURLOPT_URL, $statusUpdateUrl);
                    curl_setopt($curl_updateRequest, CURLOPT_RETURNTRANSFER, 1);
                    curl_setopt($curl_updateRequest, CURLOPT_CUSTOMREQUEST, "PUT"); 
                    curl_setopt($curl_updateRequest, CURLOPT_HTTPHEADER, [
                        'Content-Type: application/json',
                    ]);
                    curl_setopt($curl_updateRequest, CURLOPT_POSTFIELDS,json_encode($requestParameters));
            
                    //this must  be commented out in production(removed SSL verifier)
                    // curl_setopt($curl_updateRequest, CURLOPT_SSL_VERIFYPEER, false);
                    // curl_setopt($curl_updateRequest, CURLOPT_SSL_VERIFYHOST, false);
                    // curl_setopt($curl_updateRequest, CURLOPT_TIMEOUT, 60);
                    // curl_setopt($curl_updateRequest, CURLOPT_CONNECTTIMEOUT, 20);
                    

                    $response = curl_exec($curl_updateRequest);

                    if (curl_errno($curl_updateRequest)) {
                    $this->writeLog('Curl error: ' . curl_error($curl_updateRequest));
                        echo 'Curl error: ' . curl_error($curl_updateRequest);
                    }

                    echo $response;
                    echo '<br>';

                    curl_close($curl_updateRequest);

                    $statusChangeCount  ++;
                    $logMessage=  $statusChangeCount.'. campaign Name is '. $approvedCampaign["campaign_name"].' with id '.$approvedCampaign["campaign_name"].' advertiser id is '.$approvedCampaign["advertiser_id"].' is set to '.$toDo.'<br>';

                    $this->writeLog( date("Y-m-d H:i:s"));
                    $this->writeLog($logMessage);

                }else{
                    echo 'No data found if this campaign '. $approvedCampaign["campaign_name"].' in campaign_adk table ';
                }
    
            }        
        }else{echo '<p>No status is updated as their are no Approved Campaigns </p>'; }
    }

}



$obj = new AutoApproverV4();

?>