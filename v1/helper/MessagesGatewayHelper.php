<?php
require url_config.'libs/Mail/mail.php' ;
require url_config.'libs/SMS/SmsGatewayHelper.php' ;

class MessagesGatewayHelper
{

    public $return_mail;

    public function __construct()
    {
        $this->return_mail = false;
    }

    public function messageHelper($sendOn = null, $sendFor = null, $arguments = null, $attachments = null)
    {
        // echo json_encode([$sendOn,$sendFor,$arguments]);die;
        switch ($sendFor) {
            case "new-customer-register":
                
                // send to support 
                $email_subject = "New ". ($arguments->user_role ==4 ? 'Organisation' : 'Customer') ." registered On TCDS CMS";
                $email_message = ($arguments->user_role ==4 ? 'Organisation Contact Person ' : 'Customer')." Name : ".$arguments->user_name."<br>";
                $email_message .= ($arguments->user_role ==4 ? 'Organisation' : 'Customer')."  Email : ".$arguments->user_email."<br>";
                $email_message .= ($arguments->user_role ==4 ? 'Organisation' : 'Customer')." Phone : " .$arguments->user_phone."<br>";
                $email_message .= ($arguments->user_role ==4 ? 'Organisation' : 'Customer')." Address : " .$arguments->user_address."<br>";
                $arguments->email = 'support@tcdsitservices.com';
                $this->sendEmail($email_subject, $email_message, $arguments, $attachments);

                // send to customer also
                $email_subject = ($arguments->user_role == 4 ? 'Organisation' : 'Your')." registration successfull";
                $email_message = "Your registration with TCDS is successfully accepted, We will reach at you shortly. In any queries you can use the given phone number (Help Desk - 7276169970)";
                $arguments->email = $arguments->user_email;
                
                break;
                
            case "register-otp":
                $email_subject = "Verify your account";
                $email_message = "Your OTP for verify your account is (" . $arguments->otp . ") ,Please do not share with anyone";
                $mobile_message = "Your OTP for verify your account is (" . $arguments->otp . ") ,Please do not share with";
                break;
                

            case "forgot-password-otp":
                
                
                $email_subject = "Forgot password request";
                $email_message = "Your OTP for forgot password is (" . $arguments->otp . ") please do not share with anyone";
                
                $mobile_message = "Your OTP for forgot password is (" . $arguments->otp . ")";
                break;
            case "subscribe_template":

                $email_subject = "Subscription request for the " . $arguments->service;
                $email_message = "Dear ,<strong>" . $arguments->first_name . " " . $arguments->last_name . "</strong> Your subscription is succesffull , <br><br> <span style='background-color:#be573b;color:white;'>Please find the attachments to this mail \n\n";
                // $mobile_message = "You have new Order from " . $arguments->name ."" ;break;
                break;
            case "contact-us":

                $first_name = $arguments->first_name;
                $last_name = $arguments->last_name;
                $email = $arguments->email;
                $phone = $arguments->phone;
                $interestArray = $arguments->interest;
                $text_msg = $arguments->text_msg;

                $email_subject = "Contact from " . $first_name . ' ' . $last_name;
                $email_message = "<strong>Contact details :</strong><br><br>";
                $email_message .= "Name : " . $first_name . ' ' . $last_name . '<br> Email : ' . $email . '<br> Phone :' . $phone . '<br> Interested for : ';
                for ($i = 0; $i < count($interestArray); $i++) {
                    $email_message .= $i + 1 . " " . $interestArray[$i] . '<br>';
                }
                $email_message .= "<br><br> <strong>Message :</strong> <p> " . $text_msg;

                $mobile_message = "";
                
                // $this->return_mail = true;
                // make return email to user also

                $user_subject = "Your contact has been recorded";
                $user_message = "Thank you for contacting us,Team LetsCincy";
                $arguments->email = $email;
                $this->sendEmail($user_subject, $user_message, $arguments, $attachments);
                
                $arguments->email = "test.as.ofc.2018@gmail.com";

                break;
            default:
                return (object)["statusCode" => false, "statusMessage" => "Please specify reason to send OTP"];
                break;
        };

        switch ($sendOn) {
            case 'phone':
                return $this->sendMessage($mobile_message, $arguments);
                break;
            case 'email':
                return $this->sendEmail($email_subject, $email_message, $arguments, $attachments);
                break;
            default:
                return (object)["statusCode" => false, "statusMessage" => "Please specify where you want to send message"];
        }
    }

    private function sendMessage($message, $arguments)
    {
    }

    private function sendEmail($subject, $message, $arguments, $attachments = null)
    {
        // echo json_encode('dsdsdsd');die;
        $emailObj = new PhpMail();
        $respData = $emailObj->sendMail($arguments->email, $subject, $message, $attachments);
        
        // echo json_encode($respData);die;

        if ($respData->statusCode == 200) {
            return true;
        } else {
            return false;
        }
    }
}
