<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 
if(isset($_POST['uppwd'])) // Update query
{
$opwd=md5($_POST['opwd']);
$pwd=md5($_POST['pwd']);  

// Check the current password correct or not.
$selqry = mysqli_query($con,"SELECT `upass` from `mstr_emp` WHERE `upass`='$opwd' AND `id`=".$_SESSION['ERP_SESS_ID']);
$count = mysqli_num_rows($selqry); 

if($count > 0)
	{
$uppwd="UPDATE `mstr_emp` SET `upass`='$pwd' WHERE `id`=".$_SESSION['ERP_SESS_ID'];

$upsql = mysqli_query($con , $uppwd);
if($upsql) { 
$msg="<p style='color:#1578a5;'><strong>Password Updated Successfully.</strong></p>"; 
unset($_SESSION['ERP_SESS_ID']); // Logout from current Session.
}
	}
else { $msg="<p style='color:#ec1313;'><strong>Password Updated Failed!</strong> Given Current Password is Wrong!</p>"; }
} 
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Change Password : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />
 <script>
// Form Validation
$(document).ready(function(){
	
$("#uppwd").click(function(){
var opwd = $("#opwd").val();
var pwd = $("#pwd").val();
var cpwd = $("#cpwd").val();

// Checking for Blank Fields.

if( opwd ==''){
$('input[name="opwd"]').css("border","2px solid #ec1313");
alert("Enter Current Password");
$('input[name="opwd"]').focus();
return false;
}
else if( pwd ==''){
$('input[name="opwd"]').css("border","1px solid #D3D3D3");
$('input[name="pwd"]').css("border","2px solid #ec1313");
alert("Enter New Password");
$('input[name="pwd"]').focus();
return false;
}

else if( pwd != cpwd){
$('input[name="opwd"]').css("border","1px solid #D3D3D3");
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

        <div id="wrapper">

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
					<span style="float:right;"><button onClick='javascript:window.location.href="mngpass.php"; return false;' class="btn btn-primary btn-xs"><strong>Back</strong></button></span>
                        <h4 class="page-header">Change Password</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
					
					<div class="col-lg-6">
						<?php if(isset($msg)) { echo $msg; } ?>
							<form name="cngpwd" method="post"> 
							    <div class="form-group"> 
								<label for="inputDevice">Current Password</label> 
								<input type="password" name="opwd" id="opwd" class="form-control"> 
								</div> 
								
								<div class="form-group"> 
								<label for="inputDevice">New Password</label> 
								<input type="password" name="pwd" id="pwd" class="form-control"> 
								</div> 
								
								<div class="form-group"> 
								<label for="inputDevice">Confirm Password</label> 
								<input type="password" name="cpwd" id="cpwd" class="form-control"> 
								</div> 
								
							    <input type="submit" name="uppwd" id="uppwd" value="UPDATE" class="btn btn-success">
							</form> 
					</div>
							
				<!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
