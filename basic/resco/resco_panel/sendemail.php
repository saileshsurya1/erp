<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
//Load Composer's autoloader
include_once 'PHPMailer/src/Exception.php';
include_once  'PHPMailer/src/PHPMailer.php';
include_once  'PHPMailer/src/SMTP.php';

function send_mail($email,$sub,$msg,$attach=null)
{
$mailto=$email;
$mailsubject=$sub;
$mailmsg=$msg;
$mailattch=$attach;
$photoname=$sub;

 $mail = new PHPMailer(true);                              //Passing `true` enables exceptions
   //Server settings
/////***********old code*********************///
 // $mail->SMTPDebug = 0;                                 // Enable verbose debug output by value 2
 // $mail->isSMTP();                                      // Set mailer to use SMTP
 // $mail->Host = 'smtpout.secureserver.net';  // Specify main and backup SMTP servers
 // $mail->SMTPAuth = true;                               // Enable SMTP authentication
 // $mail->Username = 'noreply@groupsurya.co.in';                 // SMTP username
 // $mail->Password = 'aMu2vbdn7vzF';                           // SMTP password
 // $mail->SMTPSecure = 'ssl'; //or ssl                           // Enable TLS encryption, `ssl` also accepted
 // $mail->Port = 465;   // or 465                                 // TCP port to connect to

/////***********new code*********************///
    $mail->SMTPDebug = 0;                                 // Enable verbose debug output by value 2
    $mail->isSMTP();                                      // Set mailer to use SMTP
    $mail->Host = 'smtpout.secureserver.net';             // Specify main and backup SMTP servers
    $mail->SMTPAuth = true;                               // Enable SMTP authentication
    $mail->Username = 'noreply@groupsurya.co.in';         // SMTP username
    $mail->Password = 'aMu2vbdn7vzF';                     // SMTP password
    //$mail->SMTPSecure = 'ssl'; //or ssl                   // Enable TLS encryption, ssl also accepted
    $mail->Port = 587;   // or 465

 //Recipients
 $mail->setFrom('noreply@groupsurya.co.in', 'Groupsurya');
 $mail->addAddress($mailto); 

 $mail->AddAttachment($mailattch, $photoname);
    // Add a recipient
// $mail->addAddress('ellen@example.com');               // Name is optional
// $mail->addReplyTo('info@example.com', 'Information');
//$mail->addCC('isol@gmail.com');
// $mail->addBCC('bcc@example.com');
 
//Attachments
// $mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
// $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
//Content
 $mail->isHTML(true);                                  // Set email format to HTML
 $mail->Subject = $mailsubject;
 $mail->Body    = $mailmsg;

//  header("location:index.php");
// $i=0;
if(!$mail->send())
{
	//echo"mail not send";  
	  return  "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"; 
	
}
else{
	return true;
}
}

?>









