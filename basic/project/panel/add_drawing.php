<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['drwsbmt'])) // Add query

{

	//print_r ($_POST); exit();

	$req_date =$_POST['req_date'];
	$raised_by_id = $_POST['raised_by_id'];

	$last_id_qry = mysqli_query($con,"SELECT `dr_no` FROM `prj_drawing_apv` order by `id` DESC limit 1;");
	$count = mysqli_num_rows($last_id_qry);
	 
	if($count >= 1){
		$get_last_id = mysqli_fetch_object($last_id_qry);
		$req_auto_id = $get_last_id->dr_no+1;
	}else{
		$req_auto_id = 1;
	}

	$dr_no = $req_auto_id;
	$prj_id = $_POST['project_name'];
	$sub_prj_id = $_POST['sp_name'];
	$drawing_name = $_POST['drawing_name'];
	$drawing_desc = $_POST['drawing_desc'];

	if(isset($_FILES['draw_attach']['name'])){
		$loa_doc = pathinfo($_FILES['draw_attach']['name'], PATHINFO_FILENAME); // Returns Filename without extention	
		$new_doc = pathinfo($_FILES['draw_attach']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
		$loa_file = $loa_doc.'-'.time().'.'.$new_doc;
		//echo $loa_file;
		move_uploaded_file($_FILES["draw_attach"]["tmp_name"], 'uploads/drwng_apv/'.$loa_file);
	}else{
		$loa_file = '';
	}

	$created_on = date('Y-m-d H:i:s');
	$random = date("Ymdhis");

	$query = "INSERT INTO `prj_drawing_apv`(`unique_id`, `req_date`, `raised_by_id`, `dr_no`, `prj_id`, `sub_prj_id`, `drawing_name`, `drawing_desc`, `draw_attach`, `first_stg_apv`, `first_stg_apv_by`, `secnd_stg_apv`, `secnd_stg_apv_by`, `created_on`, `status`) VALUES ('$random','$req_date','$raised_by_id','$dr_no','$prj_id','$sub_prj_id','$drawing_name','$drawing_desc','$loa_file','0','','0','','$created_on','1')";

	$sql = mysqli_query($con , $query);


 	if ($sql) {
		$msg="Drawing Approval Added Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}else{
		$msg = "Drawing Approval Not Added Successfully.";
	}

}

?>

<?php

if(isset($_POST['updrwsbmt'])) // Add query

{
	$idnew = $_GET['id'];

	$req_date =$_POST['req_date'];
	$raised_by_id = $_POST['raised_by_id'];
	$dr_num = $_POST['dr_num'];
	$prj_id = $_POST['project_name'];
	$sub_prj_id = $_POST['sp_name'];
	$drawing_name = $_POST['drawing_name'];
	$drawing_desc = $_POST['drawing_desc'];

	if($_POST['upd_attach']!='' && $_FILES['draw_attach']['name']== FALSE) {
      $loa_file = $_POST['upd_attach']; // old value
    }
	elseif(isset($_FILES['draw_attach']['name'])){
		$loa_doc = pathinfo($_FILES['draw_attach']['name'], PATHINFO_FILENAME); // Returns Filename without extention	
		$new_doc = pathinfo($_FILES['draw_attach']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
		$loa_file = $loa_doc.'-'.time().'.'.$new_doc;
		//echo $loa_file;
		move_uploaded_file($_FILES["draw_attach"]["tmp_name"], 'uploads/drwng_apv/'.$loa_file);
	}else{
		$loa_file = '';
	}

	$created_on = date('Y-m-d H:i:s');
	$random = $_POST['unqd'];

	$query = "UPDATE `prj_drawing_apv` SET `unique_id`='$random',`req_date`='$req_date',`raised_by_id`='$raised_by_id',`dr_no`='$dr_num',`prj_id`='$prj_id',`sub_prj_id`='$sub_prj_id',`drawing_name`='$drawing_name',`drawing_desc`='$drawing_desc',`draw_attach`='$loa_file',`first_stg_apv`='0',`first_stg_apv_by`='',`secnd_stg_apv`='0',`secnd_stg_apv_by`='',`created_on`='$created_on',`status`='1' WHERE id='$idnew' ";

	$sql = mysqli_query($con , $query);

 	if ($sql) {
		$msg="Drawing Details Updated Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}	

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php if(isset($_GET['id'])) { echo "Update Drawing Approval :"; } else { echo "Drawing Approval :" ;} ?> : Suryam Group</title>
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

<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

<![endif]-->
<!-- jQuery -->
<script src="../../js/jquery.min.js"></script>
<!-- Bootstrap Core JavaScript -->
<script src="../../js/bootstrap.min.js"></script>
<link rel="shortcut icon" href="images/favicon.png" />
<style>
	label {
		text-align: center;
	}
	
	.glyphicon {
		line-height: 0 !important;
	}
</style>
<!-- DATETIMEPICKER CDNs -->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<!-- DATETIMEPICKER CDNs -->
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
<!-- SELECTIZE CDNs -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!-- SELECTIZE CDNs -->
<script>
	$(document).ready(function() {
		startclock();
	})
</script>

<script>
  	$(document).ready(function () {
      	$('#client_name,#project_name,#sid').selectize({
          sortField: 'text'
      	});
  	});
</script>

<script>
	// Form Validation
	$(document).ready(function() {
		
		$("#tsksbmt").click(function() {
			var project_name = $("#project_name").val();
			var sp_name = $("#sp_name").val();
			var drawing_name = $("#drawing_name").val();
			
			// Checking for Blank Fields.
			if (project_name == '') {
				$('#project_name').css("border", "2px solid #ec1313");
				alert("Select Project");
				$('#project_name').focus();
				return false;
			} else if (sp_name == '') {
				$('#project_name').css("border", "1px solid #D3D3D3");
				$('#sp_name').css("border", "2px solid #ec1313");
				alert("Select Sub Project");
				$('#sp_name').focus();
				return false;
			} else if (drawing_name == '') {
				$('#project_name,#sp_name').css("border", "1px solid #D3D3D3");
				$('#drawing_name').css("border", "2px solid #ec1313");
				alert("Enter Drawing Name");
				$('#drawing_name').focus();
				return false;
			}  
			 else {
				return true;
			}
		});
	});
</script>

<script>
	$(document).ready(function() {
		$("#project_name").change(function() {
			var p_id = $(this).val();
			if (p_id != "") {
				$.ajax({
					url: "getsp.php",
					data: {prid:p_id},
					type: 'POST',
					success: function(response) {
						var resp = $.trim(response);
						$("#sp_name").html(resp);
					}
				});
			} else {
				$("#sp_name").html("<option value=''>------- Select --------</option>");
			}
		});
	});
</script>

<script>
	$(function() {
		$('#datetimepicker1,#datetimepicker2').datetimepicker({
			format: 'YYYY-MM-DD'
		});
	});
</script>
				
</head>

			<body>
				<div id="wrapper">
					<!-- Navigation -->
					<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
						<?php require_once('../../header.php'); // include Header Portion ?>
						<?php require_once('../../menu.php'); // include Menu Portion ?> 
					</nav>
					<div id="page-wrapper">
						<div class="row">
							<div class="col-lg-12">
								<h4 class="page-header">
								<?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Drawing Approval :" ;} ?> </h4> 
								<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the drawing approval.</span>								
							</div>
							<!-- /.col-lg-12 -->
						</div>
						<!-- /.row -->
						<div class="row">
							<!-- Body Starts Here -->
							<!-- <span style="float:right;">

					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>

				</span> --><span style="float:right;">

					<button onClick='javascript:location.href="drawing_approval.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

				</span>
					<?php 
						if(isset($msg)) { 
							echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; 
						}

						if(isset($_GET['id'])){
							$gtw = $_GET['id'];
							$upqry = mysqli_query($con,"SELECT * FROM prj_drawing_apv WHERE id = '$gtw' ");
							$rowupd = mysqli_fetch_object($upqry);
						}
					?>
			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<fieldset>
					<legend>
						<h5><b>Drawing Info:</b></h5>
					</legend>
					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="req_date">Date</label>
								<div class='input-group date' id='datetimepicker2'> 
									<input type="text" class="form-control" name="req_date" id="req_date" value="<?php echo date('Y-m-d H:i:s'); ?>" readonly>
									<span class="input-group-addon">
              							<span class="glyphicon glyphicon-calendar"></span>
              						</span>
								</div>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group"> 
								<label for="raised_by">Raised By</label> 
								<input type="text" class="form-control" name="raised_by" id="raised_by" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
								<input type="hidden" class="form-control" name="raised_by_id" id="raised_by_id" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>" readonly> 
							</div>
						</div>
						<div class="col-lg-3">
							<?php
								$sel = "SELECT * from prj_project WHERE status= '1' ORDER BY `pname` ASC";
								$res = mysqli_query($con,$sel); 
							?>
							<div class="form-group"> <label for="project_name">Project Name</label> 
								<select name="project_name" id="project_name" class="form-control">

							  		<?php
										if(isset($_GET['id'])) { // Only for Update Purpose
										$idp = $_GET['id'];
										$unitprj=mysqli_query($con,"SELECT x.*,y.pname FROM `prj_drawing_apv` x, `prj_project` y WHERE x.`id` = $idp AND x.prj_id = y.id");
										$getunitprj = mysqli_fetch_object($unitprj);

										echo '<option value="'. $getunitprj->prj_id . '">' . $getunitprj->pname .'</option>';
										}
									?>

							  		<option value="">Select Project Name</option>

									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['id'] ."'>" . $row['pname']."</option>";
									} ?>

								</select>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group"> <label for="sp_name">Sub Project Name</label> 
								<select name="sp_name" id="sp_name" class="form-control">
									<?php
										if(isset($_GET['id'])) { // Only for Update Purpose
											$idp = $_GET['id'];
											$unitor=mysqli_query($con,"SELECT y.* FROM `prj_drawing_apv` x, `prj_subproject` y WHERE x.`id` = $idp AND x.`sub_prj_id` = y.`id`");
											$getunitor = mysqli_fetch_object($unitor);

											echo '<option value="'. $getunitor->id. '">' . $getunitor->spname .'</option>';
										}
									?>

									<option value="">---------------</option>
								</select> 
							</div>
						</div>
					</div>
					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group"> 
								<label for="drawing_name">Name</label> 
								<input type="text" class="form-control" name="drawing_name" id="drawing_name" value="<?php if(isset($_GET['id'])) { echo $rowupd->drawing_name; } ?>" placeholder="Enter Name" autocomplete="off"> 
								<?php if(isset($_GET['id'])) { ?>
								<input type="hidden" name="dr_num" id="dr_num" value="<?php echo $rowupd->dr_no; ?>">
								<input type="hidden" name="unqd" id="unqd" value="<?php echo $rowupd->unique_id; ?>">
							<?php } ?>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="drawing_desc">Description</label> 
								<textarea class="form-control" name="drawing_desc" id="drawing_desc"><?php if(isset($_GET['id'])){echo $rowupd->drawing_desc;} ?></textarea>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="draw_attach">Attachment</label>
								<?php if (isset($_GET['id'])){ ?>
									<input type="text" class="form-control" name="upd_attach" id="upd_attach" value="<?php echo $rowupd->draw_attach; ?>" readonly>
								<?php } ?> 
								<input type="file" name="draw_attach" id="draw_attach" class="form-control">
							</div>
						</div>
					</div>
				</fieldset>
				<div class="col-lg-12"> <input type="submit" name="<?php if(isset($_GET['id'])){echo "updrwsbmt";} else{echo "drwsbmt";}?>" id="drwsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;"> </div>
			</form>

			<p style="padding-top:20px;">&nbsp;</p>
							<!-- //Body Ends Here -->
		</div>
	<!-- /.row -->
</div>
				<!-- /#page-wrapper -->
				<?php require_once('../../footer.php'); ?> </div>
				<!-- /#wrapper -->
				<!-- Metis Menu Plugin JavaScript -->
				<script src="../../js/metisMenu.min.js"></script>
				<!-- Custom Theme JavaScript -->
				<script src="../../js/startmin.js"></script>
				<!-- Check both the address same as billing_details -->
				
			</body>

			</html>