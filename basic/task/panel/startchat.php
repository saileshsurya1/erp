<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 
if(isset($_POST['startchat'])) // Add query
{ 
$chatby = $_POST['chatby'];
$chatby_id = $_POST['chatby_id'];
$task_id = $_POST['task_id'];
$message = mysqli_real_escape_string($con,$_POST['message']);

$created_on = date('Y-m-d H:i:s');

$inqry="INSERT INTO `task_chatbox` (`chatby_id`, `chatby`, `task_id`, `message`, `created_on`, `status`) VALUES 
('$chatby_id', '$chatby', '$task_id', '$message', '$created_on', '1')";

$sql = mysqli_query($con , $inqry);
	            
if($sql) 
{ 
?>
<script type="text/javascript">
 		alert("Chat Details Filed Successfully.");
		window.close();
		window.opener.location.reload();
</script>
<?php
#$msg="<p style='color:#1578a5;'><strong>Chat Details Filed Successfully.</strong></p>";
}
}
?>

<?php
if(isset($_GET['id'])) {
$id = $_GET['id'];
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Start Chat : Suryam Group</title>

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
	<!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
	<!-- //Calendar -->

<script>
// Form Validation
$(document).ready(function(){
	
$("#startchat").click(function(){
	
var message = $("#message").val();

// Checking for Blank Fields.

if( message ==''){
$('#message').css("border","2px solid #ec1313");
alert("Give Your Work Update");
$('#message').focus();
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

        <div id="wrapper">

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Start Chat</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
					
					<div class="col-lg-6">
						<?php if(isset($msg)) { echo $msg; } ?>
							<form name="startchat" method="post"> 
							    <div class="form-group">
										<label for="chatby">Chat By</label>
										<input type="text" name="chatby" id="chatby" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" class="form-control" readonly>
										<input type="hidden" name="chatby_id" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> <!-- ID For Who give the Task Report -->
										<input type="hidden" name="task_id" value="<?php echo $id; ?>"> <!-- ID For Who give the Task Report -->
								</div> 
								
								<div class="form-group">
									<label for="message">Message/Comment</label>
									<textarea name="message" id="message" class="form-control" rows="3"></textarea>
								</div>

								<input type="submit" name="startchat" id="startchat" value="Start Chat" class="btn btn-success mr-2" style="margin-bottom:20px;">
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
