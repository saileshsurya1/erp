<?php require_once('basic/config.php'); ?>

<?php 

if(isset($_POST['uppwd'])) // Update query
{

$pwd=md5($_POST['pwd']);  


$uppwd="UPDATE `mstr_emp` SET `upass`='$pwd' WHERE `reset_link_token`='".$_REQUEST['uID']."'";

$upsql = mysqli_query($con , $uppwd);
if($upsql) { 
    	$query="SELECT * FROM `mstr_emp` WHERE `reset_link_token`='".$_REQUEST['uID']."' AND `status`='1'";
	
	$result=mysqli_query($con , $query);
	
	
	
			//Login Successful
			session_regenerate_id();
			$data = mysqli_fetch_assoc($result);
			
			$_SESSION['ERP_SESS_ID'] = $data['id'];
			$_SESSION['ERP_SESS_FULLNAME'] = $data['fullname'];
			$_SESSION['ERP_SESS_USER'] = $data['uname'];
			$_SESSION['ERP_SESS_USERTYPE'] = $data['utype'];
			
			session_write_close(); // Important for multi login using same credential
echo '<script>location.href="index.php"</script>';
exit();


}
}
?>
<!DOCTYPE html>
<html lang="en">
    <head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  
  <title>Surya Suite [ERP]</title>
  <link href="https://fonts.googleapis.com/css?family=Asap" rel="stylesheet">
  <link rel="stylesheet" href="basic/css/login.css"> 
  <!-- jQuery -->
        <script src="basic/js/jquery.min.js"></script>
<style>
    button{
        width: 100%;
        margin:8px auto;
    }
</style>
 <script>
// Form Validation
$(document).ready(function(){
	
$("#uppwd").click(function(){

var pwd = $("#pwd").val();
var cpwd = $("#cpwd").val();

// Checking for Blank Fields.

if( pwd ==''){

$('input[name="pwd"]').css("border","2px solid #ec1313");
alert("Enter New Password");
$('input[name="pwd"]').focus();
return false;
}

else if( pwd != cpwd){

$('input[name="pwd"]').css("border","1px solid #D3D3D3");
$('input[name="cpwd"]').css("border","2px solid #ec1313");
alert("New Password and Confirm Password not Matched!");
$('input[name="cpwd"]').focus();
return false;
}

else{
	return true;
}

});
});

</script>
</head>
    <body>

  <form role="form" method="post" class="login" style="background-color: #560e40;">
  <!-- <img src="basic/images/login/erp-solutions.gif" style="width:350px;height:180px;"> -->
  <div style="padding: 0px 0px 7px 100px;color: floralwhite;"> 
  <span>Testing ERP</span>
</div>
  <div class="container" style="background-color: #e6e7e9;">
							    
								
								 
								<input type="password" name="pwd" id="pwd" class="form-control" placeholder="New Password"> 
							
								
								
								<input type="password" name="cpwd" id="cpwd" class="form-control"  placeholder="Confirm Password"> 
								
								
							    <button type="submit" name="uppwd" id="uppwd" class="btn btn-success">Change Password</button>
						
</div>

		<center>
          <p style="font-size: 12px;color: aliceblue;">&copy; <?php echo date('Y'); ?> All Rights Reserved | Developed by <a style="text-decoration:none;color: aqua;" href="http://www.groupsurya.co.in" target="_blank">Suryam Group</a></p>
        </center>
         
</form>
			
    </body>
</html>
