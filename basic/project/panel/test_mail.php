<?php
    if(isset($_POST['sendo'])){
        $to = $_POST['maile'];
	    $subject = "This is subject";
	         
	    $message = "<b>This is HTML message.</b>";
	    $message .= "<h1>This is headline.</h1>";
	         
	    $header = "From:abc@somedomain.com \r\n";
	    $header .= "Cc:afgh@somedomain.com \r\n";
	    $header .= "MIME-Version: 1.0\r\n";
	    $header .= "Content-type: text/html\r\n";

	    ini_set('sendmail_from','admin@example.co.uk');
	         
	    $retval = mail ($to,$subject,$message,$header);
	         
	   	if( $retval == true ) {
	        echo "Message sent successfully...";
	    }else {
	        echo "Message could not be sent...";
	    }
    }
?>


<html>
   
   <head>
      <title>Sending HTML email using PHP</title>
   </head>
   
   <body>
      
	  <form action="" method="POST">
	  	<input type="text" name="maile" id="maile">
      	<input type="submit" name="sendo" id="sendo">
	  </form>
	  
   </body>
</html>