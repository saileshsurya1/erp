<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_GET['id'])) { $task_id = $_GET['id']; }
if(isset($_GET['matchid'])) { $matchid = $_GET['matchid']; }
if(isset($_GET['taskby_id'])) { $taskby_id = $_GET['taskby_id']; }
?>

<?php 
if(isset($_POST['frwdtsk'])) // Forward Query
{
$id = $_GET['id'];

$taskby_id = $_POST['taskby_id'];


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


if($insQry && $sqlqry) { 

include_once('TelegramTaskFrwd.php');  // If Task Is Forwarded Then This Telegram Notification Fires.

?>
<!-- <script type="text/javascript">
 		alert("Task Forwarded Successfully.");
		window.close();
		window.opener.location.reload();
	 </script> -->
<?php
$msg="<p style='color:#1578a5;'><strong>Task Forwarded Successfully.</strong></p>"; 
} else { $msg = "Error in Task Forward..."; }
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
       

        <title>Forward Task : Suryam Group</title>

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

<?php 
//	$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";

// Query for Employee List excluding the name Who given the Task and current Session Holder.
	$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id` NOT IN ('".$_SESSION['ERP_SESS_ID']."','".$row['taskby_id']."') order by `fullname` ASC ";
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
			
           $(wrapper).append('<div id="append" style="position:relative; float:left; width:100%;"><div><div class="col-lg-4 col-xs-10"><div class="form-group"><select name="taskto[]" id="taskto" class="form-control"><?php while ($egq = mysqli_fetch_object($efq)) { echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';} ?></select></div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:21px;">X</button></div>'); //add input box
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
					<span style="float:right;"><button onClick='javascript:window.location.href="mytask.php"; return false;' class="btn btn-primary btn-xs"><strong>Back</strong></button></span>
                        <h4 class="page-header">Forward Task</h4>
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
							<b>Forward To</b>

<?php
$taskto_match_id = $row['taskto_match_id'];
$taskby_id = $row['taskby_id'];

$qryTaskto = mysqli_query($con, "SELECT x.*,y.`fullname`,y.`designation` FROM `task_task_to` x, `mstr_emp` y where x.taskto_id = y.id AND x.taskto_id != ".$taskby_id." AND x.taskto_match_id = ".$taskto_match_id);

while($ftchTaskto = mysqli_fetch_object($qryTaskto))
{
?>					
					<div id="append" style="position:relative; float:left; width:100%;">
								
								<div class="col-lg-4 col-xs-10">
									<div class="form-group"> 	
										<label for="taskto">&nbsp;</label>
										<select name="taskto[]" id="taskto" class="form-control">
											<?php
											 echo '<option value="'. $ftchTaskto->taskto_id . '">' . $ftchTaskto->fullname .'('.$ftchTaskto->designation.')</option>';
											?>
										</select>
									</div>
								</div>
									<!--	<button class="btn btn-danger btn-xs remove_field" style="margin-top:21px;">X</button> -->
					</div> 
<?php } ?>
	
	<input type="hidden" name="matchid" id="matchid" value="<?php echo $taskto_match_id; ?>"> <!-- ID For Who given the Task to TaskToMatchId -->
	<input type="hidden" name="taskby_id" value="<?php echo $taskby_id; ?>">
	
							</div>
				  		
							    
								 
								
								 
								
							    <input type="submit" name="frwdtsk" id="frwdtsk" value="FORWARD TASK" class="btn btn-success mr-2" style="margin-bottom:20px;">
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
