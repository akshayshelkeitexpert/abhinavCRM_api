<?php
include(url_config . "libs/Mail/PHPMailer/src/PHPMailer.php");
include(url_config . "libs/Mail/PHPMailer/src/SMTP.php");
include(url_config . "libs/Mail/PHPMailer/src/Exception.php");
// include(url_config . 'helper/statusCode.php' ;

class PhpMail
{

    private $mail = null;

    function __construct()
    {
        // $this->mail = null;

        // $this->mail = new PHPMailer\PHPMailer\PHPMailer();;

        // //Enable SMTP debugging. 
        // $this->mail->SMTPDebug = 3;
        // //Set PHPMailer to use SMTP.
        // $this->mail->isSMTP();
        // //Set SMTP host name                          
        // $this->mail->Host = "smtp.gmail.com";
        // //Set this to true if SMTP host requires authentication to send email
        // $this->mail->SMTPAuth = false;
        // //Provide username and password     
        // $this->mail->Username = "test.as.ofc.2018@gmail.com";
        // $this->mail->Password = "Test@2018";
        // //If SMTP requires TLS encryption then set it
        // $this->mail->SMTPSecure = "tls";
        // //Set TCP port to connect to 
        // $this->mail->Port = 587;

        // $this->mail->From = "test.as.ofc.2018@gmail.com";
        // $this->mail->FromName = "Team LetsCincy";


        // $this->mail = null;

        // $this->mail = new PHPMailer\PHPMailer\PHPMailer();;

        // //Enable SMTP debugging. 
        // //  $this->mail->SMTPDebug = 3;
        // //Set PHPMailer to use SMTP.
        
        // $this->mail->isSMTP();
        
        // //Set SMTP host name                          
        
        // // $this->mail->Host = "smtp-relay.gmail.com";
        // $this->mail->Host = "smtp.gmail.com";
        
        // //Set this to true if SMTP host requires authentication to send email
        
        // $this->mail->SMTPAuth = true;
        
        // //Provide username and password     
        // // $this->mail->Username = "test.as.ofc.2018@gmail.com";
        // // $this->mail->Password = "Test@2018";
        
        // $this->mail->Username = "test.as.ofc.2018@gmail.com";
        // $this->mail->Password = "Test@2018";
        
        // //If SMTP requires TLS encryption then set it
        // $this->mail->SMTPSecure = "tls";
        
        // //Set TCP port to connect to 
        
        // $this->mail->Port = 587;

        // // $this->mail->From = "test.as.ofc.2018@gmail.com";
        // $this->mail->From = "test.as.ofc.2018@gmail.com";
        // $this->mail->FromName = "Team TCDS";


        $this->mail = null;

    $this->mail = new PHPMailer\PHPMailer\PHPMailer();

    //Enable SMTP debugging. 
    // $this->mail->SMTPDebug = 3;
    // $this->mail->SMTPDebug = 2;
    //Set PHPMailer to use SMTP.
    $this->mail->isSMTP();
    //Set SMTP host name                          
    // $this->mail->Host = "smtp.gmail.com";
    $this->mail->Host = "mail.tcdsitservices.com";
    //Set this to true if SMTP host requires authentication to send email
    $this->mail->SMTPAuth = true;
    //Provide username and password     
    // $this->mail->Username = "tcdsitservices@gmail.com";
    // $this->mail->Password = "Tcdsitservices@1998";
    
    $this->mail->Username = "support@tcdsitservices.com";
    $this->mail->Password = "Admin@123!!";
    //If SMTP requires TLS encryption then set it
    $this->mail->SMTPSecure = "tls";
    //Set TCP port to connect to 
    $this->mail->Port = 587;
    // $this->mail->Port = 465;

    $this->mail->From = "support@tcdsitservices.com";
    $this->mail->FromName = "TEAM-TCDS";

    }

    public function sendMail($to, $subject, $message,$attachments=null)
    {
        // echo json_encode([$to,$message,$subject,$attachments]);die;
        if( is_array($attachments) && count($attachments) > 0 ){
            for($i=0; $i< count($attachments); $i++ ){
                $this->mail->AddAttachment($attachments[$i]->file,$attachments[$i]->file_name);
            }
        }

        $this->mail->addAddress($to);

        $this->mail->isHTML(true);

        $this->mail->Subject = $subject;
        $this->mail->Body = $message;

        if (!$this->mail->send()) {
            return getResponseStatusMessages(403, "Failed to send the Email", "Mailer Error: " . $this->mail->ErrorInfo);
        } else {
            return getResponseStatusMessages(200, "Email Send success");
        }
    }
}













// <?php 

// use PHPMailer\PHPMailer\PHPMailer;

// if (isset($_POST['name']) && isset($_POST['email'])) 
// {
// 	$name = $_POST['name'];
// 	$email = $_POST['email'];
// 	$subject = $_POST['subject'];
// 	$msg = $_POST['msg'];


// 	require_once "PHPMailer/src/PHPMailer.php";
// 	require_once "PHPMailer/src/SMTP.php";
// 	require_once "PHPMailer/src/Exception.php";


// 	// $mail = new PHPMailer();
// 	$mail = new PHPMailer();

// 	//SMTP Settings

// 	$mail->IsSMTP();
// 	$mail->Host = "smtp.gmail.com";
// 	$mail->SMTPAuth = true;
// 	$mail->Username = "bhaubk0808@gmail.com";
// 	$mail->Password = "Kajal@19";
// 	$mail->Port = 25;
// 	$mail->SMTPSecure = "tls";


// 	$mail->isHTML(true);
// 	$mail->setFrom($email, $name);
// 	$mail->addAddress("bhaubk0808@gmail.com");
// 	$mail->Subject = ("$email ($subject)");
// 	$mail->msg = $msg;
// 	$mail->Body = "dfsdsdsds ds d s ds  ";

// 	if ($mail->send()) 
// 	{
// 		$status = 'success';
// 		$response = "Your Admission is Confirm!!!";
// 	}
// 	else
// 	{
// 		$status ="failed";
// 		$response = "Something Went Wrong!" .$mail->ErrorInfo;
// 	}

// 	echo(json_encode(array("status"=> $status, "response"=>$response)));
	
// }

//  ?>