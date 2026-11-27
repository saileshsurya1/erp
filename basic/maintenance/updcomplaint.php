<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
	if(isset($_POST['upcmplntsbmt'])) // Update query
	{
		$id = $_GET['id'];
		$complaintby_id = $_POST['complaintby_id'];
		$complaint = mysqli_real_escape_string($con,$_POST['complaint']);
		$clsdur = $_POST['clsdur'];

		$up="UPDATE `main_complaints` SET `complaint`='$complaint', `clsdur`='$clsdur' WHERE `id`=".$id;

		$upsql = mysqli_query($con , $up);

		if($upsql)
		{
			// First Flush Table `main_complaints_assigned_to` Then Insert.
		    $delete_qry = mysqli_query($con , "DELETE from `main_complaints_assigned_to` WHERE `ticket_number`='$_POST[tktno]'"); 
			
			$num_results = count($_POST['cmplnto']);
			
			for($i = 0; $i < $num_results;  $i++)
			{
			    $tktno = $_POST['tktno'];
				$cmplnto = $_POST['cmplnto'][$i];
				$created_on = date('Y-m-d H:i:s');
			   	
				$insQry = mysqli_query($con, "INSERT INTO `main_complaints_assigned_to` (`ticket_number`, `cmplnt_assignedto`, `created_on`, `status`) VALUES ('$tktno','$cmplnto','$created_on','1')");
			}	  
	  
			$sqlqry = mysqli_query($con, "INSERT INTO `main_complaints_assigned_to` (`ticket_number`, `cmplnt_assignedto`, `created_on`, `status`) VALUES ('$_POST[tktno]','$complaintby_id','$created_on','1')");
		}

		if($upsql && $insQry) {

			$msg="<p style='color:#1578a5;'><strong>Complaint Registration Updated Successfully.</strong></p>"; 
		}
		else { 
			$msg = "Compalint details can't be updated."; 
		}
	}
?>

<?php
	if(isset($_GET['id'])) // Fetch query w.r.t `id`
	{
		$id = $_GET['id'];
		$fetch = mysqli_query($con,"SELECT complaintby_id,clsdur,ticket_number,complaint FROM `main_complaints` where `id`=".$id);
		$row = mysqli_fetch_object($fetch);
	}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">       

        <title>Update Complaint : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		<!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
	<!-- Calendar -->
<script type="text/javascript" src="calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="calendar/datepicker.css"/>
	<!-- //Calendar -->

<script>
	// Form Validation
	$(document).ready(function(){
		
		$("#upcmplntsbmt").click(function(){
			
			var complaint = $("#complaint").val();
			var clsdur = $("#clsdur").val();

			// Checking for Blank Fields.
			var numbers = /^[0-9]+\.?[0-9]*$/;

			if( complaint ==''){
				$('#complaint').css("border","2px solid #ec1313");
				alert("Provide Complaint Details");
				$('#complaint').focus();
				return false;
			}
			else if( clsdur ==''){
				$('#complaint').css("border","1px solid #D3D3D3");

				$('#clsdur').css("border","2px solid #ec1313");
				alert("Provide Closing Duration of The Complaint");
				$('#clsdur').focus();
				return false;
			}
			else if (!clsdur.match(numbers)) {
		        $('#clsdur').css("border","2px solid #ec1313");
		        alert("Provide The Duration In Number Format");
		        $('#clsdur').focus();
		        return false;
		      }
			else {
				return true;
			}

		});
	});

</script>

<?php 
	$eq = "SELECT id,fullname FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
	$efq = mysqli_query($con,$eq);
?>

<script type="text/javascript">
$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			
			$(wrapper).append('<div id="append" style="margin-top:20px;"><div class="col-lg-10 col-xs-10"><div class="form-group"><input type="hidden" name="ticket_number" id="ticket_number" value="<?php echo $row->ticket_number; ?>"><select class="form-control" name="cmplnto[]" id="cmplnto"><?php while ($egq = mysqli_fetch_object($efq)) { echo '<option value="'. $egq->id . '">' . $egq->fullname .'</option>';} ?></select></div></div><button class="btn btn-danger remove_field">X</button></div>'); //add input box
		}
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('#append').remove();
		x--;
    })
});
</script>
    </head>
    <body>
        <div id="wrapper">
            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
						<span style="float:right;"><button onClick='javascript:window.location.href="givencomplaints.php"; return false;' class="btn btn-primary btn-xs"><strong>Back</strong></button></span>
                        <h4 class="page-header">Update Complaint</h4>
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
								<label for="complaint">Complaint</label>
								<textarea name="complaint" id="complaint" class="form-control" rows="3" style="resize: none;"><?php echo $row->complaint; ?></textarea>
							</div>					
							
							<div class="form-group">
								<label for="clsdur">Closing Duration</label>
								<div class="input-group">
									<input type="text" class="form-control" name="clsdur" id="clsdur" placeholder="Complaint Closing Duration" autocomplete="off" value="<?php echo $row->clsdur; ?>">
									<span class="input-group-addon" style="font-weight: bolder;">Days</span>
								</div>	
							</div>						

							<div class="input_fields_wrap">
								<div class="col-lg-12" style="margin-top: 20px;">
									<div class="form-group">
										<button class="btn btn-primary btn-xs add_field_button">+</button>
										<b>Assign More</b>
									</div>
								</div>

								<label for="cmplnto" style="margin-top:10px;">Assign Complaint To</label>
								<?php
									$ticket_number = $row->ticket_number;
									$complaintby_id = $row->complaintby_id;

									$qryCmpTo = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.cmplnt_assignedto = y.id AND x.cmplnt_assignedto != ".$complaintby_id." AND x.ticket_number = '".$ticket_number."'");
									$k=1;
									while($ftchCmpTo = mysqli_fetch_object($qryCmpTo))
									{
								?>								
								<div id="append" style="margin-top:20px;">
									<div class="col-lg-10 col-xs-10">
								        <div class="form-group">
								            <input type="hidden" name="tktno" id="tktno" value="<?php echo $row->ticket_number; ?>">
								            <select class="form-control" name="cmplnto[]" id="cmplnto">
								                <option value="<?php echo $ftchCmpTo->cmplnt_assignedto; ?>"><?php echo $ftchCmpTo->fullname; ?></option>
								            </select>
								        </div>
								    </div>    
								    <?php if ($k > 1) { ?>
							    	<button class="btn btn-danger remove_field" style="margin-top: 42px;">X</button>
							    <?php } ?>
								</div>
								<?php $k++; } ?>
								<input type="hidden" name="complaintby_id" value="<?php echo $complaintby_id; ?>">
							</div>
						
							<div class="col-lg-12">
								<input type="submit" name="upcmplntsbmt" id="upcmplntsbmt" value="UPDATE" class="btn btn-success mr-2" style="margin-bottom:20px;">
							</div>			    		
						</form>
					</div>
				</div>
							
				<!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
