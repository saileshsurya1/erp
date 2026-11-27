<?php require_once('checksession.php'); ?>
<?php
if(isset($_POST['login']))
{
	
	//Include database connection details
	require_once('basic/config.php');
	
		
	//Sanitize the POST values
	$usertype = $_POST['usertype'];
	$username = $_POST['user'];
	$password = md5($_POST['pass']);
	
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
	$password = clean($con,$password); 

	
	//Login
	$query="SELECT * FROM `mstr_emp` WHERE `uname`='$username' AND `upass`='$password' AND `utype`='$usertype' AND `status`='1'"; 
	
	$result=mysqli_query($con , $query);
	
	//Check whether the query was successful or not
	if($result) 
	{
		if(mysqli_num_rows($result) > 0) 
		{
			//Login Successful
			session_regenerate_id();
			$data = mysqli_fetch_assoc($result);
			
			$_SESSION['ERP_SESS_ID'] = $data['id'];
			$_SESSION['ERP_SESS_FULLNAME'] = $data['fullname'];
			$_SESSION['ERP_SESS_USER'] = $data['uname'];
			$_SESSION['ERP_SESS_USERTYPE'] = $data['utype'];
			
			session_write_close(); // Important for multi login using same credential
			//header("location:panel/index.php");
		?>
             <script type="text/javascript">window.location="basic/index.php?u=<?php echo $_SESSION['ERP_SESS_USER']; // Get method 'u' to hold 'username', This one Special for Android App to locate the position. ?>"</script>
        <?php 
           exit();
		}
	
		else 
		{
			//Login failed
			header("location:index.php?msg=1");
			exit();
		}
	
	} else { die("Query failed"); }
	
} 	
?>
<!DOCTYPE html>
<html lang="en">
    <head>
  <meta charset="UTF-8">
  <title>Group Surya  ERP</title>
  <link href="https://fonts.googleapis.com/css?family=Asap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">  
  <style>
  body {
 
  font-family: "Asap", sans-serif;
}
 
.login {
  overflow: hidden;
  background-color: #fbfbfbd4;
  padding: 40px 30px 30px 30px;
  border-radius: 10px;
  position: absolute;
  top: 50%;
  left: 50%;
  width: 400px;
  transform: translate(-50%, -50%);
  transition: transform 300ms, box-shadow 300ms;
  box-shadow: 5px 10px 10px rgba(2, 128, 144, 0.2);
}
 
.login > input {
  font-family: "Asap", sans-serif;
  display: block;
  border-radius: 5px;
  font-size: 16px;
  background: white;
  width: 100%;
  border: 0;
  padding: 10px 10px;
  margin: 15px -10px;
}
.login > button {
  font-family: "Asap", sans-serif;
  cursor: pointer;
  color: #fff;
  font-size: 16px;
  text-transform: uppercase;
  width: 80px;
  border: 0;
  padding: 10px 0;
  margin-top: 10px;
  margin-left: -5px;
  border-radius: 5px;
  background-color: #F03033;
  transition: background-color 300ms;
}
.login > button:hover {
  background-color: #FB2326;
}
.login::before, .login::after {
  content: '';
  position: absolute;
  width: 600px;
  height: 600px;
  border-top-left-radius: 40%;
  border-top-right-radius: 45%;
  border-bottom-left-radius: 35%;
  border-bottom-right-radius: 40%;
  z-index: -1;
}
.login::before {
  left: 40%;
  bottom: -130%;
  background-color: rgba(69, 105, 144, 0.15);
  animation: wawes 6s infinite linear;
}
.login::after {
  left: 35%;
  bottom: -125%;
  background-color: rgba(2, 128, 144, 0.2);
  animation: wawes 7s infinite;
}
@keyframes wawes {
  from {
    transform: rotate(0);
  }
  to {
    transform: rotate(360deg);
  }
}
  
* {
  box-sizing: border-box;
}

body {
  margin: 0;
  font-family: Arial;
  font-size: 17px;
}

#myVideo {
  position: fixed;
  right: 0;
  bottom: 0;
  min-width: 100%; 
  min-height: 100%;
}

.content {
  position: fixed;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  color: #f1f1f1;
  width: 100%;
  padding: 20px;
}

#myBtn {
  width: 200px;
  font-size: 18px;
  padding: 10px;
  border: none;
  background: #000;
  color: #fff;
  cursor: pointer;
}

#myBtn:hover {
  background: #ddd;
  color: black;
}

body {font-family: Arial, Helvetica, sans-serif;}
form {border: 3px solid #f1f1f1;}

input[type=text], input[type=password] ,select{
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  box-sizing: border-box;
}

button {
  background-color: #4CAF50;
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  cursor: pointer;
  width: 100%;
}

button:hover {
  opacity: 0.8;
}

.cancelbtn {
  width: auto;
  padding: 10px 18px;
  background-color: #f44336;
}

.imgcontainer {
  text-align: center;
  margin: 24px 0 12px 0;
}

img.avatar {
  width: 40%;
  border-radius: 50%;
}

.container {
  padding: 16px;
}

span.psw {
  float: right;
  padding-top: 16px;
}

/* Change styles for span and cancel button on extra small screens */
@media screen and (max-width: 300px) {
  span.psw {
     display: block;
     float: none;
  }
  .cancelbtn {
     width: 100%;
  }
}



/* Start http://www.cursors-4u.com */ * {cursor: url(http://ani.cursors-4u.net/cursors/cur-13/cur1160.ani), url(http://ani.cursors-4u.net/cursors/cur-13/cur1160.png), auto !important;} /* End http://www.cursors-4u.com */





</style>

<script>
      // Form Validation
      $(document).ready(function(){
      $("#login").click(function(){
      var usertype = $(".usertype").val();
      var username = $(".user").val();
      var password = $(".pass").val();

      // Checking for blank fields.
      if( usertype ==''){
      $('select[name="usertype"]').css("border","2px solid #ec1313");
      alert("Select Your Usertype");
      $('select[name="usertype"]').focus();
      return false;
      }
      else if( username ==''){
      $('select[name="usertype"]').css("border","1px solid #D3D3D3");
      $('input[type="text"]').css("border","2px solid #ec1313");
      alert("Enter Your Username");
      $('input[type="text"]').focus();
      return false;
      }
      else if(password ==''){
      $('select[name="usertype"]').css("border","1px solid #D3D3D3");
      $('input[type="text"]').css("border","1px solid #D3D3D3");
      $('input[type="password"]').css("border","2px solid #ec1313");
      $('input[type="password"]').focus();
      alert("Enter Your Password");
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
   
   <video autoplay muted loop id="myVideo"> 
  <source src="basic/images/login/erp_background.mp4" type="video/mp4">
  Your browser does not support HTML5 video.
</video>
   
   
     		

                        <form role="form" method="post" class="login">
   <img src="basic/images/login/erp-solutions.gif" style="width:350px;height:180px;">

  <div class="container">
      
      <?php
      if(isset($_GET['msg']))
      {
      $msg=$_GET['msg'];
      if($msg==1) { echo "<b style=color:#E40045;>* Invalid Credential. <br/>* Password is case sensitive</b>"; }
      if($msg==2) { echo "<b style=color:#14D100;>Logout Successfully.</b>"; }
      if($msg==3) { echo "<b style=color:#E40045;>* Access Denied, Please Re-Login.</b>";  }
      }
      ?>        
	<div class="form-group">
    
										<select name="usertype" class="usertype form-control">
											
											<option value="1">ADMIN</option>
											<option value="0">USER</option>
										</select>    
									</div> 
    <label for="uname"><b></b></label>
    <input type="text" class="user form-control" placeholder="Username" name="user" autocomplete="off" required>

    <label for="psw"><b></b></label>
    <input type="password" class="pass form-control" placeholder="Password" name="pass" required>
        
    <button type="submit" name="login" id="login" class="btn btn-success btn-block">Login</button>
    
  </div>

    <center>
          <p style="font-size: 12px;">&copy; <?php echo date('Y'); ?> All Rights Reserved | Developed by <a style="text-decoration:none;" href="http://www.groupsurya.co.in" target="_blank">Suryam Group</a></p>
        </center>
         
</form>
			
    </body>
</html>
