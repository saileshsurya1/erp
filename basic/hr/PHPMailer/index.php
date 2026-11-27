<?php
    require_once('PHPMailer_v5.1/class.phpmailer.php'); //library added in download source.
    
	$to   = 'pani.prabhat0@gmail.com';
	
    $from = 'admin@exmaple.com'; // Constant
    $from_name = 'Jitendra';           
	
	$subject = 'Test mail Suryam';
    $msg  = '<b>Hi</b>, This one is My first test Email';
    
    
    function smtpmailer($to, $from, $from_name, $subject, $msg)
    {
        global $message;
        $mail = new PHPMailer();
        $mail->IsSMTP();
	//	$mail->SMTPDebug = 1; 
        $mail->SMTPAuth = true;
	
            $mail->SMTPSecure = 'ssl'; 
            $mail->Host = 'mail.groupsurya.co.in';
            $mail->Port = 465;  
            $mail->Username = 'admin@exmaple.com';  
            $mail->Password = '******';   
        
		
		$mail->WordWrap = 50;                                 // set word wrap to 50 characters // break to new line after 50 characters.
    //    $mail->AddAttachment("wefe_bill.pdf");         // add attachments
   //   $mail->AddAttachment("image.png", "image.jpg");    // optional name
        $mail->IsHTML(true);
        $mail->From = $from;
        $mail->FromName = $from_name;
        $mail->Sender=$from; // indicates ReturnPath header
        $mail->AddReplyTo($from, $from_name); // indicates ReplyTo headers
    //  $mail->AddCC('jitendra@syonindia.com', 'ziten');
        $mail->Subject = $subject;
        $mail->Body = $msg;
        $mail->AddAddress($to);
		
        if(!$mail->Send())
        {
            $message = 'Mail error: '.$mail->ErrorInfo;
            return true;
        }
        else
        {
            $message = 'Message sent!';
			echo $message;
            return false;
        }
    }
	
	
	smtpmailer($to,$from, $from_name ,$subject, $msg,$too);
?>