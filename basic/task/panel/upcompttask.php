<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 
if(isset($_POST['reopensbmt'])) // Update query
{
$id = $_GET['id'];
$pname = $_POST['status'];
$cdate = $_POST['cdate'];

$up="UPDATE `task_task` SET `p_status`='$pname', `cdate`='$cdate' WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);
if($upsql) { ?>
<!-- <script type="text/javascript">
 		alert("Task Re-opened Successfully.");
		window.close();
		window.opener.location.reload();
</script> -->	
<?php
$msg="<p style='color:#1578a5;'><strong>Task Reopened Successfully.</strong></p>"; 
}
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Reopen Task : Suryam Group</title>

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
	
$("#reopensbmt").click(function(){
	
var status = $("#status").val();
var cdate = $("#cdate").val();

// Checking for Blank Fields.

if( status ==''){
$('#status').css("border","2px solid #ec1313");
alert("Enter Project Status");
$('#status').focus();
return false;
}
else if( cdate ==''){
$('#cdate').css("border","1px solid #D3D3D3");	
	
$('#cdate').css("border","2px solid #ec1313");
alert("Enter New Task Completion Date");
$('#cdate').focus();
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
					<span style="float:right;"><button onClick='javascript:window.location.href="compttask.php"; return false;' class="btn btn-primary btn-xs"><strong>Back</strong></button></span>
                        <h4 class="page-header">Reopen Task</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
					
					<div class="col-lg-6">
						<?php if(isset($msg)) { echo $msg; } ?>
							<form name="uptask" method="post"> 
							    <div class="form-group">
										<label for="status">Project Status</label>
											<select name="status" id="status" class="form-control">
											<option value="">--Select Status--</option>
											<option value="6">Reopen</option>
											</select>
								</div>
								
								<div class="form-group">
									<label for="cdate">Completion Date</label>
									<input type="text" name="cdate" id="cdate" placeholder="YYYY-MM-DD" class="form-control datepicker" autocomplete="off">
								</div>
								
								
							    <input type="submit" name="reopensbmt" id="reopensbmt" value="REOPEN" class="btn btn-success mr-2" style="margin-bottom:20px;">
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
