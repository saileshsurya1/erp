<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['tsksbmt'])) // Add query
{
$pname = $_POST['pname'];
$spid = $_POST['spid'];
$lname = $_POST['lname'];
$taskby = $_POST['taskby'];
$matchid = $_POST['matchid']; // Used only for map the data to whom the task given.
$tname = mysqli_real_escape_string($con,$_POST['tname']);
$sdate = $_POST['sdate'];
$cdate = $_POST['cdate'];
$priority = $_POST['priority'];
$pstatus = $_POST['status'];
$created_on = date('Y-m-d H:i:s');

$query="INSERT INTO `task_task` (`taskto_match_id`, `project_id`,`subproject_id`, `location_id`, `taskby_id`, `task`, `sdate`, `cdate`, `priority`, `p_status`, `created_on`, `status`) VALUES ('$matchid', '$pname','$spid', '$lname', '$taskby', '$tname', '$sdate', '$cdate', '$priority', '$pstatus', '$created_on', '1')";

$sql = mysqli_query($con , $query);

$last_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose `TelegramTask.php`

if($sql) {
// This Entry for 'task to list' itself who given the task.
$sqlqry = mysqli_query($con, "INSERT INTO `task_task_to` (`taskto_match_id`, `taskto_id`, `status`) VALUES ('$matchid','$taskby', '1')"); 
		
$num_results = count($_POST['taskto']);
for($i = 0; $i < $num_results;  $i++)
  {
    $matchid = $_POST['matchid'];
	$taskto = $_POST['taskto'][$i];
   	
$sql2 = mysqli_query($con, "INSERT INTO `task_task_to` (`taskto_match_id`, `taskto_id`, `status`) VALUES ('$matchid','$taskto', '1')");
  }
  
 // include_once('TelegramTask.php'); // Telegram Notification
  
  if($sql2) { 
  include_once('TelegramTask.php'); // Telegram Notification
  $msg="Task Assignment Has Been Successfully."; 
  }
}
else {
	$msg="Data already exist... Kindly Try with newer one.";
}

}
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Task Assignment :" ;} ?> : Suryam Group</title>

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
 <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!--   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
<!-- //Calendar -->

<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />		
<!-- // Used For Auto Typing Search-->		
		
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
       <script>
             $(function () {
                $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
            });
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
			
           $(wrapper).append('<div id="append" class="col-lg-12"><div><div class="col-lg-4"><div class="form-group"><select name="taskto[]" id="taskto'+x+'" class="form-control" required><option value="">Type to Select Name</option><?php while ($egq = mysqli_fetch_object($efq))	{ echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';} ?></select></div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); //add input box
		}	
		
		$('#taskto'+x).selectize({
				sortField: 'text'
					});
		
		
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('#append').remove(); x--;
    })
});
</script>

 <script>
// Form Validation
$(document).ready(function(){
	
$("#tsksbmt").click(function(){
	
var pname = $("#pname").val();
var lname = $("#lname").val();
var tname = $("#tname").val();
var sdate = $("#sdate").val();
var cdate = $("#cdate").val();


sDate = new Date(sdate); // For validating which date is greater than.
cDate = new Date(cdate); // For validating which date is greater than.

// Checking for Blank Fields.

if( pname ==''){
$('#pname').css("border","2px solid #ec1313");
alert("Select Project Name");
$('#pname').focus();
return false;
}
else if( lname ==''){
$('#pname').css("border","1px solid #D3D3D3");

$('#lname').css("border","2px solid #ec1313");
alert("Enter Location Name");
$('#lname').focus();
return false;
}
else if( tname ==''){
$('#pname, #lname').css("border","1px solid #D3D3D3");

$('#tname').css("border","2px solid #ec1313");
alert("Enter Task Name");
$('#tname').focus();
return false;
}
else if( sdate ==''){
$('#pname, #lname, #tname').css("border","1px solid #D3D3D3");

$('#sdate').css("border","2px solid #ec1313");
alert("Enter Task Start Date");
$('#sdate').focus();
return false;
}
else if( cdate ==''){
$('#pname, #lname, #tname, #sdate').css("border","1px solid #D3D3D3");

$('#cdate').css("border","2px solid #ec1313");
alert("Enter Task Completion Date");
$('#cdate').focus();
return false;
}
else if( sDate > cDate){ // For validating Start date should not be greater than Completion Date.
$('#pname, #lname, #tname, #sdate').css("border","1px solid #D3D3D3");

$('#cdate').css("border","2px solid #ec1313");
alert("Start date should not be greater than Completion Date");
$('#cdate').focus();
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
		$("#spid").html('<option value="0">--Select Sub-Project--</option>');
		$("#spid").append(response);
		//$("#spid").html(response);
	}
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Task Assignment :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while assigning the Task.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span>	
				 						
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>Task info:</b></h5></legend>	
					
				<div class="col-lg-12">
				  <div class="col-lg-6">
					<div class="form-group">
                      <label for="tname">Task Name</label>
                      <textarea name="tname" id="tname" class="form-control" rows="3"></textarea>
                    </div>
				  </div>
				  <div class="col-lg-6">
					<div class="form-group">
                      &nbsp;
                    </div>
                  </div>
				</div>
				
				<div class="input_fields_wrap">
				
				<div class="col-lg-12">
				<!--  <div class="col-lg-6">
                    <div class="form-group"> -->
                    <!--   <label for="taskbyname">Task By </label> -->
                      <input type="hidden" class="form-control" name="taskbyname" id="taskbyname" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
					  <input type="hidden" name="taskby" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> <!-- ID For Who given the Task -->
				<!--	</div>
				  </div> -->
<!-- Used For Auto Typing Search -->				  
<script type="text/javascript">
  $(document).ready(function () {
      $('#taskto').selectize({
          sortField: 'text'
      });
  });
</script> 	
<!-- //Used For Auto Typing Search -->			  
				  <div class="col-lg-4">
					<div class="form-group"> 	
                      <label for="taskto">Task To</label>
					  <input type="hidden" name="matchid" id="matchid" value="<?php echo rand(10,99).time().rand(100,999); ?>"> <!-- ID For Who given the Task to TaskToMatchId -->
						<select name="taskto[]" id="taskto" class="form-control" required>
										<option value=''>Type to Select Name</option>
											<?php
												$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
														}
											?>
						</select>
					</div>
				  </div>
				  
				  <div class="col-lg-2">
                    <div class="form-group">
                        <button class="btn btn-primary btn-xs add_field_button">+</button>
					</div>
				  </div>
				</div>
				
				</div>
				
				<div class="col-lg-12">
                    <div class="col-lg-6">	
					<div class="form-group">
                      <label for="pname">Project Name</label>
						<select name="pname" id="pname" class="form-control" onchange="change_status(this.value);">
											<option selected value="">--Select Project--</option>
											<?php
												$pq = "SELECT * FROM `task_project` WHERE `status`='1' ORDER BY `id` DESC"; 
												$pfq=mysqli_query($con,$pq); 

												while ($pgq = mysqli_fetch_object($pfq))
														{ 
													echo '<option value="'. $pgq->id . '">' . $pgq->pname .'</option>';
														}
											?>
						</select>
                    </div>
					</div> 
					<div class="col-lg-6">	
								<div class="form-group"> 
								        <label for="spid">Sub Project Name</label>
							            <select name="spid" id="spid" class="form-control">
											<option value="0">--Select Sub-Project--</option>
										</select> 
							    </div>
					</div>
			<!--		<div class="col-lg-6">	
					<div class="form-group">
                      <label for="lname">Location Name</label>
						<select name="lname" id="lname" class="form-control">
									<option value="1" selected>Bhubaneswar</option>		
											<?php
											/*	$lq = "SELECT * FROM `task_location` WHERE `id`!='1' and `status`='1' order by `lname` ASC"; 
												$lfq=mysqli_query($con,$lq); 

												while ($lgq = mysqli_fetch_object($lfq))
														{ 
													echo '<option value="'. $lgq->id . '">' . $lgq->lname .'</option>';
														} */
											?>
						</select>
                    </div>
					</div> -->
					<input type="hidden" name="lname" value="1">
				</div>
				
				
				
				
				
				</fieldset>

				<fieldset>
                    <legend><h5><b>Priority info:</b></h5></legend>
				
				<div class="col-lg-12">
				  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="sdate">Start Date</label>
                      			            	                <div class='input-group date' id='datetimepicker1'>
                <input type="text" name="sdate" id="sdate" placeholder="YYYY-MM-DD" value="<?php echo date('Y-m-d'); ?>" class="form-control" autocomplete="off">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>	
                    </div>
				  </div>
<?php // ADD 7 days to Start Date
$date = date('Y-m-d');
$str = strtotime($date);
$date = strtotime("+7 day", $str);
$after7days = date('Y-m-d', $date);
?>
				  <div class="col-lg-6">
					<div class="form-group">
                      <label for="cdate">Completion Date</label>
                    			            	                <div class='input-group date' id='datetimepicker1'>
                 <input type="text" name="cdate" id="cdate" placeholder="YYYY-MM-DD" value="<?php echo $after7days; ?>" class="form-control" autocomplete="off">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>	
                    </div>
				  </div>
				</div>
				
				<div class="col-lg-12">
                    <div class="col-lg-6">	
					<div class="form-group">
                      <label for="priority">Priority</label>
						<select name="priority" id="priority" class="form-control">
								<option value="Normal">Normal</option>
								<option value="High">High</option>
								<option value="Low">Low</option>
						</select>
                    </div>
					</div>
					<div class="col-lg-6">	
					
					<div class="form-group">
                      <label for="status">Status</label>
						<select name="status" id="status" class="form-control">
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
					</div>
				</div>
				
				</fieldset>

				<div class="col-lg-12">
				   <input type="submit" name="tsksbmt" id="tsksbmt"
				   value="ASSIGN" class="btn btn-success mr-2" style="float:right;">
				</div>                   
                    
					</form>
				
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
