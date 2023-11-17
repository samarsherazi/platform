<?php
require 'function_migrationfile.php';

$event = $_REQUEST['mandrill_events'];
$doNotIncludeEmails = ['dennis@yeesshh.com','tanya@yeesshh.com']; // JUST TO SURE WE ARE NOT GOING TO ADD CC LOGS TO HS



// $data = new stdClass;
// $msg = new stdClass;

// $data->event = 'send';
// $data->_id = 'f18eb85e92ee48d2a4795c99465c3899';


// $msg->ts = '1614932763';
// $msg->subject = 'Problem with platform 2?';
// $msg->email = 'bitcoinben1@gmail.com';
// $msg->tags = [];
// $msg->opens = [];
// $msg->state = [];
// $msg->smtp_events = [];
// $msg->clicks = 'sent';
// $msg->subaccount = '';
// $msg->resends = [];
// $msg->reject = '';
// $msg->_id = 'f18eb85e92ee48d2a4795c99465c3899';
// $msg->sender = 'dennis@yeesshh.com';
// $msg->template = '';

// $data->msg = $msg;
// $data->ts = '1615014090000';
	
// $event[] = $data;

// $event =  json_encode($event);


	

if($event){


	$data = json_decode($event);
			foreach ($data as $key => $value) {
				switch ($value->event) {
					
				case 'send':
					$email = $value->msg->email;
					$subject = $value->msg->subject;
					$sender = $value->msg->sender;
					$timestamp = $value->msg->ts;

					// print_r( $value->msg);exit;

					$url  = "https://api.hubapi.com/contacts/v1/search/query?q=".$email."&hapikey=add59d28-aa68-4430-93de-1424fdac34af";
			        $output =  httpGet($url);
			        if(@$output->total){ 
			            if(!in_array($email, $doNotIncludeEmails)){
							$output = createEngagements($output->contacts[0]->vid,$email,$subject,$sender,$timestamp);	

							// print_r($output);exit;
						} 
	
			        }

			    break;

			    case 'hard_bounce':
					$email = $value->msg->email;
					$subject = 'Email bounce '.$value->msg->subject;
					$sender = $value->msg->sender;
					$timestamp = $value->msg->ts;

					// print_r( $value->msg);exit;

					$url  = "https://api.hubapi.com/contacts/v1/search/query?q=".$email."&hapikey=add59d28-aa68-4430-93de-1424fdac34af";
			        $output =  httpGet($url);
			        if(@$output->total){ 
			            if(!in_array($email, $doNotIncludeEmails)){
							$output = createEngagements($output->contacts[0]->vid,$email,$subject,$sender,$timestamp);	

							// print_r($output);exit;
						} 
	
			        }

			    break;

			     case 'click':
					$email = $value->msg->email;
					$subject = 'Email click '.$value->msg->subject;
					$sender = $value->msg->sender;
					$timestamp = $value->msg->ts;

					// print_r( $value->msg);exit;

					$url  = "https://api.hubapi.com/contacts/v1/search/query?q=".$email."&hapikey=add59d28-aa68-4430-93de-1424fdac34af";
			        $output =  httpGet($url);
			        if(@$output->total){ 
			            if(!in_array($email, $doNotIncludeEmails)){
							$output = createEngagements($output->contacts[0]->vid,$email,$subject,$sender,$timestamp);	

							// print_r($output);exit;
						} 
	
			        }

			    break;

			      case 'open':
					$email = $value->msg->email;
					$subject = 'Email open '.$value->msg->subject;
					$sender = $value->msg->sender;
					$timestamp = $value->msg->ts;

					// print_r( $value->msg);exit;

					$url  = "https://api.hubapi.com/contacts/v1/search/query?q=".$email."&hapikey=add59d28-aa68-4430-93de-1424fdac34af";
			        $output =  httpGet($url);

			        	$myfile = fopen("../logs/mandrill_hooks_open.log", "a");
						fwrite($myfile, "---------------------------  url  ----------------------------------\n\r");
						fwrite($myfile, print_r($url,true));
						fwrite($myfile, "---------------------------  DATA  ----------------------------------\n\r");
						fwrite($myfile, print_r($output,true));
						fclose($myfile);

			        if(@$output->total){ 
			            if(!in_array($email, $doNotIncludeEmails)){
							$output = createEngagements($output->contacts[0]->vid,$email,$subject,$sender,$timestamp);	

			        	$myfile = fopen("../logs/mandrill_hooks_open.log", "a");
						fwrite($myfile, "---------------------------  create engagement  ----------------------------------\n\r");
						fwrite($myfile, print_r($output,true));
						fclose($myfile);
							// print_r($output);exit;
						} 
			        }

			    break;
		
					default:
						# code...
						break;
				}
			}
 	
	$myfile = fopen("../logs/mandrill_hooks.log", "a");
	fwrite($myfile, "---------------------------  DATA ----------------------------------\n\r");
	fwrite($myfile, print_r($data,true));
	fclose($myfile);
}

echo "ok";


