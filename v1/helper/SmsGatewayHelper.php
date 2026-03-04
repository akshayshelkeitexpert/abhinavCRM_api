<?php

class SmsGatewayHelper
{

    private $senderId;
    private $smsUrl;
    private $smsApiKey;
    private $AuthKey;
    private $SenderName;

    function __construct()
    {
        $this->senderId = "Company Name";
        $this->smsUrl = "url";
        $this->smsApiKey = "apiKey";
        $this->AuthKey = "key";
        $this->SenderName = "Companyname";
    }

    public function sendSms($message, $smsNumbers)
    {
        $ch = curl_init();

        $post_obj = (object) array(
            'Account' => (object) array(
                'APIKey' => $this->smsApiKey,
                'SenderId' => $this->senderId,
                'Channel' => '2',
                'DCS' => '0'
            ),
            'Messages' => array(),
        );

        $Url = $this->smsUrl . '?mobiles=' . $smsNumbers . '&authkey=' . $this->AuthKey . '&route=4&sender=' . $this->SenderName . '&message=' . $message;

        $json_object = json_encode($post_obj);
        curl_setopt($ch, CURLOPT_URL, $Url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json; charset=utf-8"));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_object);

        // receive server response ...
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $server_output = curl_exec($ch);

        curl_close($ch);
        $sms_res = true;
        // var_dump($Url);die;
        return $sms_res;
    }
}
