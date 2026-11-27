<?php 
require_once('basic/purchase/panel/PHPMailer/PHPMailer_v5.1/class.phpmailer.php'); //library added in download source.?>
<?php
if(isset($_POST['resend']))
{
	
	//Include database connection details
	require_once('basic/config.php');
	
		
	
	$username = $_POST['user'];
	
	
	//Function to sanitize values received from the form. Prevents SQL injection
	function clean($con,$str) {
		$str = @trim($str);
		if(get_magic_quotes_gpc()) {
			$str = stripslashes($str);
		}
		return mysqli_real_escape_string($con,$str);
	}
	
	//Sanitize the POST values
    
	$username = clean($con,$username); 
	 

	
	//Login
	$query="SELECT * FROM `mstr_emp` WHERE `uname`='$username' AND `status`='1'";
	
	$result=mysqli_query($con , $query);
	
	//Check whether the query was successful or not
	if($result) 
	{
		if(mysqli_num_rows($result) > 0) 
		{
			
			$data = mysqli_fetch_assoc($result);
			
			$token = md5($data['uemail']).rand(10,9999);
			$result1=mysqli_query($con , "UPDATE `mstr_emp` SET `reset_link_token` = '$token' WHERE `uname`='$username' AND `status`='1'"); 

      			 $empID = $data['mstr_ref_id'];
             $mstrID = $data['id'];          
			
 if($data['mstr_ref_id']==0) {
                           $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE `emp_name` = '$mstrID'");                           
                          } else {
                         $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE `ref_id` = '$empID'"); 
                          
                          
                          } 
                          $fetchm = mysqli_fetch_object($sql_fetchm);
      $to = $fetchm->mail_id;
			
			$from = 'noreply@groupsurya.co.in'; // Constant

      $from_name = 'Surya International';

    

      $subject = 'ERP Admin Panel Reset Password';



      

      

      $msg = file_get_contents('reset_password_mail.php');

      $msg = str_replace("[\]",'',$msg);



      

      
      $msg = str_replace("#UID",$token,$msg);

      

      
      

      $newsmtp =  'smtpmailer';

    

    $newsmtp = function ($from,$to, $from_name, $subject, $msg)

      {



          global $msg;

          $mail = new PHPMailer();

          $mail->IsSMTP();

          //$mail->SMTPDebug = 1;

          $mail->SMTPAuth = true;

    

          $mail->SMTPSecure = 'ssl';

          $mail->Host = 'mail.groupsurya.co.in';

          $mail->Port = 465;

          $mail->Username = 'noreply@groupsurya.co.in';

          //$mail->Password = 'C$-3X~;byihR';   

          $mail->Password = 'Bw*iKb494+@4';

          $mail->WordWrap = 50; // set word wrap to 50 characters // break to new line after 50 characters.

          $mail->IsHTML(true);

          $mail->From = $from;

          $mail->FromName = $from_name;

          $mail->Sender=$from; // indicates ReturnPath header

          $mail->AddReplyTo($from, $from_name); // indicates ReplyTo headers

      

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

              $message = 'Mail sent successfully!';

              //echo $message;

              return false;

          }

       



    };

  

   $newsmtp($from,$to, $from_name ,$subject, $msg);

   ?>
<script>location.href='forget_password.php?msg=2'</script>
   <?php
        
           exit();
		}
	
		else 
		{
			//Login failed
			header("location:forget_password.php?msg=1");
			exit();
		}
	
	} else { die("Query failed"); }
	
} 	
?>
<!DOCTYPE html>
<html lang="en">
    <head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  
  <title>Surya Suite [ERP]</title>
  <link href="https://fonts.googleapis.com/css?family=Asap" rel="stylesheet">
  <link rel="stylesheet" href="basic/css/login.css">  



<script>
      // Form Validation
      $(document).ready(function(){
      $("#resend").click(function(){
      
      var username = $(".user").val();
      
      if( username ==''){
      $('select[name="usertype"]').css("border","1px solid #D3D3D3");
      $('input[type="text"]').css("border","2px solid #ec1313");
      alert("Enter Your Username");
      $('input[type="text"]').focus();
      return false;
      }      
      else {
        return true;
      }

      });
      });

    </script>
    <link rel="shortcut icon" href="basic/project/panel/images/favicon.png" />

</head>
    <body>
   
   <!-- <video autoplay muted loop id="myVideo"> 
  <source src="basic/images/login/new_year.mp4" type="video/mp4">
  Your browser does not support HTML5 video.
</video> -->
   
   
     		

  <form role="form" method="post" class="login" style="background-color: #560e40;">
  <!-- <img src="basic/images/login/erp-solutions.gif" style="width:350px;height:180px;"> -->
  <div style="padding: 0px 0px 7px 100px;color: floralwhite;"> 
  <span>Testing ERP</span>
</div>
  <div class="container" style="background-color: #e6e7e9;">
      
      <?php
      if(isset($_GET['msg']))
      {
      $msg=$_GET['msg'];
      if($msg==1) { echo "<b style=color:#E40045;>* There is no such User Name. </b>"; }
      if($msg==2) { echo "<b style=color:#14D100;>Login Details is send to your registered Email ID.</b>"; }
      
      }
      ?>        
	 
    <label for="uname"><b></b></label>
    <input type="text" class="user form-control" placeholder="Username" name="user" autocomplete="off" required>

    
    
        
         
    <button type="submit" name="resend" id="resend" class="btn btn-success btn-block">Send</button>
    <a style="text-decoration:none;color: red;font-size:12px;padding-top: 12px; " href="index.php">Login</a>
  </div>

		<center>
          <p style="font-size: 12px;color: aliceblue;">&copy; <?php echo date('Y'); ?> All Rights Reserved | Developed by <a style="text-decoration:none;color: aqua;" href="http://www.groupsurya.co.in" target="_blank">Suryam Group</a></p>
        </center>
         
</form>
			
    </body>
</html>
