<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_GET['matchid'])) { $matchid = $_GET['matchid']; }
if(isset($_GET['taskby_id'])) { $taskby_id = $_GET['taskby_id']; }
?>

<?php 
if(isset($_POST['rpt2task'])) // Add query
{ 
$rptby = $_POST['rptby'];
$rptby_id = $_POST['rptby_id'];
$task_id = $_POST['task_id'];
$wrkupdt = mysqli_real_escape_string($con,$_POST['wrkupdt']);
$remarks = mysqli_real_escape_string($con,$_POST['remarks']);
$status = $_POST['status'];

$created_on = date('Y-m-d H:i:s');


if($_FILES['attach']['name']!="") {
// Upload the file on `uploads` folder
$path = "uploads/".$_POST['task_id']."/";  

   if( is_dir($path) === false ) { mkdir($path); }

	// Rename image name if same name exist
	$imgname = pathinfo($_FILES['attach']['name'], PATHINFO_FILENAME);
    $extension = pathinfo($_FILES['attach']['name'], PATHINFO_EXTENSION);

	 $k = 0; 
   $document_photos = $imgname . '.' . $extension;
		
    
   while(is_file($path.$document_photos)) 
    {
     $k++;
     $document_photos = $imgname . $k . '.' . $extension;
    }	

	move_uploaded_file($_FILES["attach"]["tmp_name"], $path.$document_photos);  // Successfully Uploaded Files
} else { $document_photos = ""; }	
	
$inqry="INSERT INTO `task_task_updates` (`rptby_id`, `rptby`, `task_id`, `wupdate`, `remarks`, `pstatus`,`filename`,`created_on`, `status`) VALUES 
('$rptby_id', '$rptby', '$task_id', '$wrkupdt', '$remarks', '$status','$document_photos', '$created_on', '1')";

$sql = mysqli_query($con , $inqry);
	            

if($sql) { 
// Update the status on `task_task` 
$upqry = "UPDATE `task_task` SET `p_status`='$status' WHERE `id`=".$task_id;
$sqlup = mysqli_query($con , $upqry);


if ($sqlup) {

if($status=='5') { 
include_once('TelegramTaskCompleted.php');
} // If Task Is Completed Then This Telegram Notification Fires.

?>
<!--
<script type="text/javascript">
 		alert("Reporting Details Logged Successfully.");
		window.close();
		window.opener.location.reload();
		
		//window.opener.location.href="panel/mytask.php;
		//window.location.href="panel/mytask.php;
		
</script> -->
<?php
$msg="<p style='color:#1578a5;'><strong>Reporting Details Logged Successfully.</strong></p>";
}
}
}
?>

<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `vw_task` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Add Reporting : Suryam Group</title>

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
	
$("#rpt2task").click(function(){
	
var wrkupdt = $("#wrkupdt").val();
var status = $("#status").val();
 
// Checking for Blank Fields.

if( wrkupdt ==''){
$('#wrkupdt').css("border","2px solid #ec1313");
alert("Give Your Work Update");
$('#wrkupdt').focus();
return false;
}
else if( status ==''){
$('#wrkupdt').css("border","1px solid #D3D3D3");

$('#status').css("border","2px solid #ec1313");
alert("Give Your Work Status");
$('#status').focus();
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
						<span style="float:right;"><button onClick='javascript:window.location.href="<?php echo $_GET['page']; ?>.php"; return false;' class="btn btn-primary btn-xs"><strong>Back</strong></button></span>
                        <h4 class="page-header">Add Reporting</h4>
					</div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
					
					<div class="col-lg-6">
						<?php if(isset($msg)) { echo $msg; } ?>
							<form name="rpt2task" method="post" enctype="multipart/form-data"> 
							    <div class="form-group">
										<label for="rptby">Full Name</label>
										<input type="text" name="rptby" id="rptby" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" class="form-control" readonly>
										<input type="hidden" name="rptby_id" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> <!-- ID For Who give the Task Report -->
										<input type="hidden" name="task_id" value="<?php echo $id; ?>"> <!-- ID For Who give the Task Report -->
								</div> 
								
								<div class="form-group">
									<label for="wrkupdt">Work Update</label>
									<textarea name="wrkupdt" id="wrkupdt" class="form-control" rows="3"></textarea>
								</div>

								<div class="form-group">
									<label for="remarks">Remarks (optional)</label>
									<textarea name="remarks" id="remarks" class="form-control" rows="3"></textarea>
								</div>
								
								<div class="form-group">
										<label for="status">Status</label>
										<select name="status" id="status" class="form-control">
										<option selected value="<?php echo $row['p_status']; ?>"><?php echo $row['sname']; ?></option>
										<option value="">--Select Status--</option>
											<?php
												$sq = "SELECT * FROM `mstr_status` WHERE `status`='1'"; 
												$sfq=mysqli_query($con,$sq); 

												while ($sgq = mysqli_fetch_object($sfq))
														{ 
													echo '<option value="'. $sgq->id . '">' . $sgq->sname .'</option>';
														}
											?>
										</select>
								</div>
								
								<div class="form-group">
									<label for="attach">File Attachment</label>
									<input type="file" name="attach" id="attach" class="form-control">
								</div>
								
								
							    <input type="submit" name="rpt2task" id="rpt2task" value="Add Reporting" class="btn btn-success mr-2" style="margin-bottom:20px;">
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
