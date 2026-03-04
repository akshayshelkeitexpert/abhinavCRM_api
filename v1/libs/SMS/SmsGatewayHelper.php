<?php

class SmsGateway
{

    private $senderId;
    private $smsUrl;
    private $smsApiKey;
    private $AuthKey;
    private $SenderName;

    function __construct()
    {
        $this->senderId = "Company Name";
        $this->smsUrl = "";
        $this->smsApiKey = "";
        // $this->AuthKey = "key";
        $this->SenderName = "";
    }

   
    public function sendSms($message, $smsNumbers)
    {
        $curl = curl_init();


        $post_obj = (object) array(
            'Account' => (object) array(
                'APIKey' => $this->smsApiKey,
                'SenderId' => $this->senderId,
                'Channel' => '2',
                'DCS' => '0'
            ),
            'Messages' => array(),
        );

        // $Url = $this->smsUrl . '?mobiles=' . $smsNumbers . '&authkey=' . $this->AuthKey . '&route=4&sender=' . $this->SenderName . '&message=' . $message;
        $url = "username=Synicate&sendername=" . $this->SenderName . "&smstype=TRANS&apikey=" . $this->smsApiKey . "&numbers=" . $smsNumbers . "&message=" . $message;

        // $json_object = json_encode($post_obj);
        // curl_setopt($ch, CURLOPT_URL, $Url);
        // curl_setopt($ch, CURLOPT_POST, 1);
        // curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json; charset=utf-8"));
        // curl_setopt($ch, CURLOPT_POSTFIELDS, $json_object);

        // // receive server response ...
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // $server_output = curl_exec($ch);

        curl_setopt($curl, CURLOPT_POST, 1); // set post data to true
        curl_setopt($curl, CURLOPT_POSTFIELDS, $url); // post data
        // query parameter values must be given without squarebrackets.
        // Optional Authentication:
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($curl, CURLOPT_URL, $this->smsUrl);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec($curl);
        curl_close($curl);

        $sms_res = true;
        // var_dump($Url);die;
        return $sms_res;
    }


     // public function smsFormat($type,$argument=null)
    // {
    //     $message = '';

    //     switch($type){
    //         case 'otp': $message = "Your OTP for forgot password is ".$argument;break;
    //         case 'newlead' : $message = "You have assign new lead please check from your account http://localhost:4200";break;
    //     }
    //     return $message;
    // }

}
