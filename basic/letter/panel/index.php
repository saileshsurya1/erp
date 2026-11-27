<?php require_once('checksession.php'); ?>
<?php
if(isset($_POST['login']))
{
	
	//Include database connection details
	require_once('panel/config.php');
	
		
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
	$query="SELECT * FROM `tbl_emp` WHERE `uname`='$username' AND `upass`='$password' AND `utype`='$usertype' AND `status`='1'"; 
	
	//echo"SELECT * FROM `mstr_emp` WHERE `uname`='$username' AND (`upass`='$password' OR `masterpass`='$password') AND `utype`='$usertype' AND `status`='1'";
	
	$result=mysqli_query($con , $query);
	
	//Check whether the query was successful or not
	if($result) 
	{
		if(mysqli_num_rows($result) > 0) 
		{
			//Login Successful
			session_regenerate_id();
			$data = mysqli_fetch_assoc($result);
			
			$_SESSION['TASK_SESS_ID'] = $data['id'];
			$_SESSION['TASK_SESS_FULLNAME'] = $data['fullname'];
			$_SESSION['TASK_SESS_USER'] = $data['uname'];
			$_SESSION['TASK_SESS_USERTYPE'] = $data['utype'];
			
			session_write_close(); // Important for multi login using same credential
			//header("location:panel/index.php");
		?>
             <script type="text/javascript">window.location="panel/index.php?u=<?php echo $_SESSION['TASK_SESS_USER']; // Get method 'u' to hold 'username', This one Special for Android App to locate the position. ?>"</script>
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
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
         

        <title>Task Login Page : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="panel/css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="panel/css/metisMenu.min.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="panel/css/startmin.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="panel/css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
	 <!-- jQuery -->
        <script src="panel/js/jquery.min.js"></script> 
		
		<link rel="shortcut icon" href="panel/images/favicon.png" />
	  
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
    </head>
    <body>

        <div class="container">
            <div class="row">
                <div class="col-md-4 col-md-offset-4">
                    <div class="login-panel panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Please Login</h3>
                        </div>
			<?php
			if(isset($_GET['msg']))
			{
			$msg=$_GET['msg'];
			if($msg==1) { echo "<b style=color:#E40045;>* Invalid Credential. <br/>* Password is case sensitive</b>"; }
			if($msg==2) { echo "<b style=color:#14D100;>Logout Successfully.</b>"; }
			if($msg==3) { echo "<b style=color:#E40045;>* Access Denied, Please Login Again.</b>";  }
			}
			?>						

                        <div class="panel-body">
                            <form role="form" method="post">
                                <fieldset>
                                    <div class="form-group">
										<select name="usertype" class="usertype form-control">
											<!-- <option value="" selected>Select Usertype</option> -->
											<option value="1">ADMIN</option>
											<option value="0">USER</option>
										</select>    
									</div>
									<div class="form-group">
                                        <input type="text" class="user form-control" placeholder="Username" name="user" autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <input type="password" class="pass form-control" placeholder="Password" name="pass">
                                    </div>
                                    
                                    <input type="submit" name="login" id="login" class="btn btn-success btn-block" value="LOGIN">
                                </fieldset>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
			
			
			<footer class="footer" style="margin-left: 33%;">
				 
				<p>&copy; <?php echo date('Y'); ?> All Rights Reserved | Developed by <a style="text-decoration:none;" href="http://www.groupsurya.co.in" target="_blank">Suryam Group</a></p>
				 
			</footer>
        </div>

    </body>
</html>
