<?php require_once('auth.php'); ?>
<?php require_once('authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('config.php'); ?>

<?php 
if(isset($_POST['chkuser'])) // Update query
{
$user=$_POST['user'];


// Check for the username availability.

$getqry = mysqli_query($con,"SELECT `uname` from `mstr_emp` WHERE `uname`='$user'");
$count  = mysqli_num_rows($getqry); 

if($count > 0)
		{
		$msg="<p style='color:#ec1313;'>The Desire Username <strong>".$user."</strong> Not Available , <br> Kindly try another.</p>";
		}
	else{
		$_SESSION['chkusrname'] = $user; // only hold the username to show data on addemp.php

		$msg="<p style='color:#1578a5;'>Congrats The Desire Username <strong>".$user."</strong> is Available , <br> 
		      <a href='master/addemp.php' id='setuser'><strong>Click Here</strong></a> to Set This Username</p>"; 
		}
} 
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Check Username : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />
		
        <script type="text/javascript">
            // Form Validation
            $(document).ready(function(){
            	
            $("#chkuser").click(function(){
            var user = $("#user").val();
             
            // Checking for Blank Fields.
            if( user ==''){
            $('input[name="user"]').css("border","2px solid #ec1313");
            alert("Enter Desire Username");
            $('input[name="user"]').focus();
            return false;
            }
            else { return true; }

            });
            });
        </script>

    </head>
    <body>

        <div id="wrapper">
            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
					<span style="float:right;"><button onClick='javascript:window.location.href="master/addemp.php"; return false;' class="btn btn-primary btn-xs"><strong>Back</strong></button></span>
                        <h4 class="page-header">Check Username</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
				
<!-- <script type="text/javascript">
 // For Assigning the value to Parent from PopUp window
 
	$(document).ready(function(){
		$("#setuser").click(function(){
			if (window.opener != null && !window.opener.closed) {
			var uname = window.opener.document.getElementById("uname");
				uname.value = document.getElementById("user").value;
			}
        window.close();
		});
	});
 
</script> -->				
					<div class="col-lg-6">
						<?php if(isset($msg)) { echo $msg; } ?>
							<form name="chkuser" method="post"> 
							    <div class="form-group"> 
								<label for="user">Enter Desire Username</label> 
								<input type="text" name="user" id="user" value="<?php if(isset($_POST['user'])) { echo $_POST['user'];  }; ?>" class="form-control" autocomplete="off"> 
								</div> 
								
								<input type="submit" name="chkuser" id="chkuser" value="Check Username" class="btn btn-success">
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
        <script src="js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="js/startmin.js"></script>

    </body>
</html>
