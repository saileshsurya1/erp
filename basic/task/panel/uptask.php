<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 
if(isset($_POST['uptsksbmt'])) // Update query
{
$id = $_GET['id'];

$taskby_id = $_POST['taskby_id'];
$pname = $_POST['pname'];
$spid = $_POST['spid'];
$tname = mysqli_real_escape_string($con,$_POST['tname']);
$sdate = $_POST['sdate'];
$cdate = $_POST['cdate'];
$priority = $_POST['priority'];

$up="UPDATE `task_task` SET `project_id`='$pname', `subproject_id`='$spid' , `task`='$tname',
`sdate`='$sdate',`cdate`='$cdate',`priority`='$priority' WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);



if($upsql)
	{
	 // First Flush Table `task_task_to` Then Insert.
    $delete_qry = mysqli_query($con , "DELETE from `task_task_to` where `taskto_match_id`='$_POST[matchid]'"); 
	
	$num_results = count($_POST['taskto']);
	
for($i = 0; $i < $num_results;  $i++)
  {
    $matchid = $_POST['matchid'];
	$taskto = $_POST['taskto'][$i];
   	
$insQry = mysqli_query($con, "INSERT INTO `task_task_to` (`taskto_match_id`, `taskto_id`, `status`) VALUES ('$matchid','$taskto', '1')");
  }
  
  
 // This Entry for 'task to list' itself who given the task.
$sqlqry = mysqli_query($con, "INSERT INTO `task_task_to` (`taskto_match_id`, `taskto_id`, `status`) VALUES ('$_POST[matchid]','$taskby_id', '1')"); 

  
	}




if($upsql && $insQry) { ?>
<!-- <script type="text/javascript">
 		alert("Task Assignment Details Updated Successfully.");
		window.close();
		window.opener.location.reload();
</script> -->
<?php
$msg="<p style='color:#1578a5;'><strong>Task Assignment Details Updated Successfully.</strong></p>"; 
} else { $msg = "Error in Data Update..."; }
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
       

        <title>Update Task : Suryam Group</title>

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
	
$("#uptsksbmt").click(function(){
	
var pname = $("#pname").val();
var tname = $("#tname").val();
var sdate = $("#sdate").val();
var cdate = $("#cdate").val();
var priority = $("#priority").val();


sDate = new Date(sdate); // For validating which date is greater than.
cDate = new Date(cdate); // For validating which date is greater than.

// Checking for Blank Fields.

if( pname ==''){
$('#pname').css("border","2px solid #ec1313");
alert("Select Project Name");
$('#pname').focus();
return false;
}
else if( tname ==''){
$('#pname').css("border","1px solid #D3D3D3");

$('#tname').css("border","2px solid #ec1313");
alert("Enter Task Name");
$('#tname').focus();
return false;
}
else if( sdate ==''){
$('#pname, #tname').css("border","1px solid #D3D3D3");

$('#sdate').css("border","2px solid #ec1313");
alert("Enter Task Start Date");
$('#sdate').focus();
return false;
}
else if( cdate ==''){
$('#pname, #tname, #sdate').css("border","1px solid #D3D3D3");

$('#cdate').css("border","2px solid #ec1313");
alert("Enter Task Completion Date");
$('#cdate').focus();
return false;
}
else if( sDate > cDate){ // For validating Start date should not be greater than Completion Date.
$('#pname, #tname, #sdate').css("border","1px solid #D3D3D3");

$('#cdate').css("border","2px solid #ec1313");
alert("Start date should not be greater than Completion Date");
$('#cdate').focus();
return false;
}
else if( priority ==''){
$('#pname, #tname, #sdate, #cdate').css("border","1px solid #D3D3D3");

$('#priority').css("border","2px solid #ec1313");
alert("Enter Priority");
$('#priority').focus();
return false;
}
else {
	return true;
}

});
});

</script>


<script>
// Getting Device Location w.r.t. Device ID/Name
    function change_status(spid) {
		var url = 'fdata.php?spid='+spid;
		//alert(url);
		$.post(url,get_value);
	}
	function get_value(response) {
		//alert(response);
		$("#spid").html('<option value="">--Select Sub-Project--</option>');
		$("#spid").append(response);
		//$("#spid").html(response);
	}
</script>

<?php 
	$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
	$efq=mysqli_query($con,$eq); 
?>
<script type="text/javascript">
$(document).ready(function() {
    var max_fields      = 5; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			
           $(wrapper).append('<div id="append" style="position:relative; float:left; width:100%;"><div><div class="col-lg-4 col-xs-10"><div class="form-group"><input type="hidden" name="matchid" id="matchid" value="<?php echo $row['taskto_match_id']; ?>"><select name="taskto[]" id="taskto" class="form-control"><?php while ($egq = mysqli_fetch_object($efq)) { echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';} ?></select></div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:21px;">X</button></div>'); //add input box
		} 
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('#append').remove(); x--;
    })
});
</script>		
    </head>
    <body>

        <div id="wrapper">

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
					<span style="float:right;"><button onClick='javascript:window.location.href="giventask.php"; return false;' class="btn btn-primary btn-xs"><strong>Back</strong></button></span>
                        <h4 class="page-header">Update Task</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
					
					<div class="col-lg-6">
						<?php if(isset($msg)) { echo $msg; } ?>
							<form name="uptask" method="post"> 
							
							<div class="input_fields_wrap">
							
							<div class="col-lg-2 col-xs-2">
									<div class="form-group">
										<button class="btn btn-primary btn-xs add_field_button">+</button>
									</div>
							</div>
							<b>Task To</b>

<?php
$taskto_match_id = $row['taskto_match_id'];
$taskby_id = $row['taskby_id'];

$qryTaskto = mysqli_query($con, "SELECT x.*,y.`fullname`,y.`designation` FROM `task_task_to` x, `mstr_emp` y where x.taskto_id = y.id AND x.taskto_id != ".$taskby_id." AND x.taskto_match_id = ".$taskto_match_id);

$i=1;
while($ftchTaskto = mysqli_fetch_object($qryTaskto))
{
?>					
					<div id="append" style="position:relative; float:left; width:100%;">
								
								<div class="col-lg-4 col-xs-10">
									<div class="form-group"> 	
										<label for="taskto">&nbsp;</label>
										<input type="hidden" name="matchid" id="matchid" value="<?php echo $row['taskto_match_id']; ?>"> <!-- ID For Who given the Task to TaskToMatchId -->
										<select name="taskto[]" id="taskto" class="form-control">
											<?php
											 echo '<option value="'. $ftchTaskto->taskto_id . '">' . $ftchTaskto->fullname .'('.$ftchTaskto->designation.')</option>';
											?>
										</select>
									</div>
								</div>
								<?php if($i > 1 ) { ?>
										<button class="btn btn-danger btn-xs remove_field" style="margin-top:21px;">X</button>
									<?php } ?>
					</div> 
<?php $i++; } ?>
	<input type="hidden" name="taskby_id" value="<?php echo $taskby_id; ?>">							
							</div>
				  		
							    <div class="form-group">
										<label for="pname">Project Name</label>
										<select name="pname" id="pname" class="form-control" onchange="change_status(this.value);">>
											<option selected value="<?php echo $row['project_id']; ?>"><?php echo $row['pname']; ?></option>
											<option value="">--Select Project--</option>
											<?php
												$pq = "SELECT * FROM `task_project` WHERE `status`='1' ORDER BY `id` DESC limit 10"; 
												$pfq=mysqli_query($con,$pq); 

												while ($pgq = mysqli_fetch_object($pfq))
														{ 
													echo '<option value="'. $pgq->id . '">' . $pgq->pname .'</option>';
														}
											?>
									</select>
								</div>  
								<div class="form-group"> 
								        <label for="spid">Sub Project Name</label>
										<select name="spid" id="spid" class="form-control">
											<option selected value="<?php echo $row['subproject_id']; ?>"><?php echo $row['spname']; ?></option>
											<option value="">--Select Sub-Project--</option>
										</select> 
							    </div>
								
								
								
								<div class="form-group">
									<label for="tname">Task Name</label>
									<textarea name="tname" id="tname" class="form-control" rows="3"><?php echo $row['task']; ?></textarea>
								</div> 
								
								<div class="form-group">
									<label for="sdate">Start Date</label>
									<input type="text" name="sdate" id="sdate" placeholder="YYYY-MM-DD" value="<?php echo $row['sdate']; ?>" class="form-control datepicker" autocomplete="off">
								</div>
								
								<div class="form-group">
									<label for="cdate">Completion Date</label>
									<input type="text" name="cdate" id="cdate" placeholder="YYYY-MM-DD" value="<?php echo $row['cdate']; ?>"  class="form-control datepicker" autocomplete="off">
								</div>
								
								<div class="form-group">
									<label for="priority">Priority</label>
									<select name="priority" id="priority" class="form-control">
									<option selected value="<?php echo $row['priority']; ?>"><?php echo $row['priority']; ?></option>
									<option value="">--Select Priority--</option>
									<option value="Normal">Normal</option>
									<option value="High">High</option>
									<option value="Low">Low</option>
									</select>
								</div>
								
							    <input type="submit" name="uptsksbmt" id="uptsksbmt" value="UPDATE" class="btn btn-success mr-2" style="margin-bottom:20px;">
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
