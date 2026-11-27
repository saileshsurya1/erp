<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
	if(isset($_POST['mnpwrsbmt'])) // Add query
	{

		$id = $_GET['id'];
		$created_on = date('Y-m-d H:i:s');
		$random = rand(100000,999999);

		$pm = count($_POST['project_manager']);
		for($m=0;$m<$pm;$m++){
		
			$project_manager = $_POST['project_manager'][$m];
			
			$mnquery = "INSERT INTO `prj_manpower_person_assign` (`project_manager`,  `project_id`, `created_on`, `unique_id`, `status`) VALUES ('$project_manager', '$id', '$created_on', '$random', '1')" ;
			$mnsql = mysqli_query($con,$mnquery);	
		}

			$low = count($_POST['list_of_work']);

			for ($i=0; $i <$low ; $i++) { 
				
				$list_of_work = $_POST['list_of_work'][$i];
				$type_of_work = $_POST['type_of_work'][$i];
				$quantity = $_POST['quantity'][$i];
				$work_durtn = $_POST['work_durtn'][$i];

				$query = "INSERT INTO `prj_manpower_work_assign` (`list_of_work`, `type_of_work`, `quantity` , `work_durtn`, `project_id`, `unique_id`, `created_on`, `status`) VALUES ('$list_of_work', '$type_of_work', '$quantity', '$work_durtn', '$id', '$random' ,'$created_on', '1')";

				$sql = mysqli_query($con , $query);
			}

			$sup = count($_POST['company_supervisor']);

			for($k=0; $k <$sup ; $k++){
				$company_supervisor = $_POST['company_supervisor'][$k];

				$querys = "INSERT INTO `prj_supervisor_assign` (`project_id`, `company_supervisor`, `unique_id`, `created_on`, `status`) VALUES ('$id', '$company_supervisor', '$random' ,'$created_on', '1')";

				$sqls = mysqli_query($con , $querys);
			}


			$coordntr_id = $_POST['coordntr_id'];
			$queryco = "INSERT INTO `prj_coordntr_assign` (`project_id`, `coordntr_id`, `unique_id`, `created_on`, `status`) VALUES ('$id', '$coordntr_id', '$random' ,'$created_on', '1')";

			$sqlco = mysqli_query($con , $queryco);


		if ($mnsql) {
			$msg="Manpower Assigned Successfully.";
			//header( "refresh:3;url=view_orders.php" );
		}
	}
?>

<?php
	if(isset($_POST['upmnpwrsbmt'])) // Add query
	{

		$delete1 = mysqli_query($con, "DELETE FROM `prj_manpower_person_assign` WHERE `project_id` = '$_GET[pid]'");
		$delete2 = mysqli_query($con, "DELETE FROM `prj_manpower_work_assign` WHERE `project_id` = '$_GET[pid]'");
		$delete3 = mysqli_query($con, "DELETE FROM `prj_supervisor_assign` WHERE `project_id` = '$_GET[pid]'");
		$delete4 = mysqli_query($con, "DELETE FROM `prj_coordntr_assign` WHERE `project_id` = '$_GET[pid]'");

		$id = $_POST['prj_ide'];
		$created_on = date('Y-m-d H:i:s');
		$random = $_POST['unq'];

		$pm = count($_POST['project_manager']);
		for($m=0;$m<$pm;$m++){
		
			$project_manager = $_POST['project_manager'][$m];
			
			$mnquery = "INSERT INTO `prj_manpower_person_assign` (`project_manager`,  `project_id`, `created_on`, `unique_id`, `status`) VALUES ('$project_manager', '$id', '$created_on', '$random', '1')" ;
			$mnsql = mysqli_query($con,$mnquery);
		}

			$low = count($_POST['list_of_work']);

			for ($i=0; $i <$low ; $i++) { 
				
				$list_of_work = $_POST['list_of_work'][$i];
				$type_of_work = $_POST['type_of_work'][$i];
				$quantity = $_POST['quantity'][$i];
				$work_durtn = $_POST['work_durtn'][$i];

				$query = "INSERT INTO `prj_manpower_work_assign` (`list_of_work`, `type_of_work`, `quantity` , `work_durtn`, `project_id`, `unique_id`, `created_on`, `status`) VALUES ('$list_of_work', '$type_of_work', '$quantity', '$work_durtn', '$id', '$random' ,'$created_on', '1')";

				$sql = mysqli_query($con , $query);
			}

			$sup = count($_POST['company_supervisor']);

			for($k=0; $k <$sup ; $k++){
				$company_supervisor = $_POST['company_supervisor'][$k];

				$querys = "INSERT INTO `prj_supervisor_assign` (`project_id`, `company_supervisor`, `unique_id`, `created_on`, `status`) VALUES ('$id', '$company_supervisor', '$random' ,'$created_on', '1')";

				$sqls = mysqli_query($con , $querys);
			}


			$coordntr_id = $_POST['coordntr_id'];
			$queryco = "INSERT INTO `prj_coordntr_assign` (`project_id`, `coordntr_id`, `unique_id`, `created_on`, `status`) VALUES ('$id', '$coordntr_id', '$random' ,'$created_on', '1')";

			$sqlco = mysqli_query($con , $queryco);

		if ($mnsql) {
			$msg="Manpower Updated Successfully.";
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
       
        <title><?php if(isset($_GET['id'])) { echo "Manpower Details :"; } else { echo "Manpower Details :" ;} ?> : Suryam Group</title>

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
			label{
				text-align: center;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
		
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>




<?php
	if(isset($_GET['id'])){ 
	$sel = "SELECT * from mstr_emp WHERE status= '1'";
	$res = mysqli_query($con,$sel); 
}
?>

<?php
	if(isset($_GET['pid'])){ 
	$sel = "SELECT * from mstr_emp WHERE status= '1'";
	$res = mysqli_query($con,$sel); 
}
?>

<script>
	$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".supervisor"); //Fields wrapper
    var add_button      = $(".adds"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 1993;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			
           $(wrapper).append('<div class="col-lg-12 appends"><div class="col-lg-3"><div class="form-group"><select name="company_supervisor[]" id="company_supervisor'+y+'" class="form-control"><option value="">Select Company Supervisor</option><?php while ($row = mysqli_fetch_object($res))	{ echo '<option value="'. $row->id . '">' . $row->fullname .'</option>';} ?></select></div></div><button id="addrem" class="btn btn-danger btn-xs remove_fields">X</button></div>');
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}

		
		$("#company_supervisor"+y).change(function() { 
			var qq = y-1;
        	var cs_id = $('#company_supervisor'+qq).val();
        	var cs_old = $('#company_supervisor').val();
        	var p_id = <?php $pr = $_GET['id']; echo $pr; ?>;
        	if(cs_id != "") {
          		$.ajax({
           			url:"getmnpwr_prj.php",
            		data:{csv_id:cs_id,prj:p_id,cs_oldi:cs_old},
            		type:'POST',
            		success:function(response) {
	              		var resp = $.trim(response);
	              		$("#mnpwr_prj").html(resp);
	            	}
          		});
        	} else {
          		$("#mnpwr_prj").html("<p>NO RECORDS FOUND</p>");
        	}
      	});

		var q = y-1;
		$('#company_supervisor'+y).selectize({
          sortField: 'text'
      	});
      	y++;
    });
   
    $(wrapper).on("click",".remove_fields", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('.appends').remove(); x--;
    });
});
	
</script>




<script>
	// Form Validation
	$(document).ready(function(){
		
	$("#mnpwrsbmt").click(function(){
		
	var list_of_work = $("#list_of_work").val();
	var type_of_work = $("#type_of_work").val();
	var quantity = $("#quantity").val();
	var project_manager = $("#project_manager").val();
	var company_supervisor = $("#company_supervisor").val();
	//var vendor_supervisor = $("#vendor_supervisor").val();
	var site_incharge = $("#site_incharge").val();

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( list_of_work ==''){
	$('#list_of_work').css("border","2px solid #ec1313");
	alert("Select List of Work");
	$('#list_of_work').focus();
	return false;
	}
	else if( type_of_work ==''){
	$('#list_of_work').css("border","1px solid #D3D3D3");

	$('#type_of_work').css("border","2px solid #ec1313");
	alert("Enter Type of Work");
	$('#type_of_work').focus();
	return false;
	}
	else if( quantity ==''){
	$('#list_of_work,#type_of_work').css("border","1px solid #D3D3D3");

	$('#quantity').css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$('#quantity').focus();
	return false;
	}
	else if( project_manager ==''){
	$('#list_of_work,#type_of_work,#quantity').css("border","1px solid #D3D3D3");

	$('#project_manager').css("border","2px solid #ec1313");
	alert("Select Project Manager");
	$('#project_manager').focus();
	return false;
	}
	else if( company_supervisor ==''){
	$('#list_of_work,#type_of_work,#quantity,#project_manager').css("border","1px solid #D3D3D3");

	$('#company_supervisor').css("border","2px solid #ec1313");
	alert("Select Company Supervisor");
	$('#company_supervisor').focus();
	return false;
	}
	// else if( vendor_supervisor ==''){
	// $('#list_of_work,#type_of_work,#quantity,#project_manager,#company_supervisor').css("border","1px solid #D3D3D3");

	// $('#vendor_supervisor').css("border","2px solid #ec1313");
	// alert("Select Vendor Supervisor");
	// $('#vendor_supervisor').focus();
	// return false;
	// }
	else if( site_incharge ==''){
	$('#list_of_work,#type_of_work,#quantity,#project_manager,#company_supervisor').css("border","1px solid #D3D3D3");

	$('#site_incharge').css("border","2px solid #ec1313");
	alert("Select Site Incharge");
	$('#site_incharge').focus();
	return false;
	}
	else {
		return true;
	}

	});
	});

</script>

<script>
  	$(document).ready(function () {
      	$('#project_manager,#project_crdntr,#site_empl,#company_supervisor').selectize({
          sortField: 'text'
      	});
  	});
</script>

<script>
    $(document).ready(function() {
      	$("#company_supervisor").change(function() { 
        	var cs_id = $('#company_supervisor').val();
        	var p_id = <?php $pr = $_GET['id']; echo $pr; ?>;
        	if(cs_id != "") {
          		$.ajax({
           			url:"getmnpwr_prj.php",
            		data:{csv_id:cs_id,prj:p_id},
            		type:'POST',
            		success:function(response) {
	              		var resp = $.trim(response);
	              		$("#mnpwr_prj").html(resp);
	            	}
          		});
        	} else {
          		$("#mnpwr_prj").html("<p>NO RECORDS FOUND</p>");
        	}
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Manpower Assign :"; } else { echo "Manpower Assign :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>

                <?php
                    if(isset($_GET['id'])) {
                        $pr_ide = $_GET['id'];
                        $pque = mysqli_query($con,"SELECT y.`pname`,a.`spname` FROM `prj_order` x, `prj_project` y, `prj_order_details` z, `prj_subproject` a WHERE x.`id` = $pr_ide AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND x.`project_name` = y.`id` ");
                        $prjct_nm = mysqli_fetch_object($pque);
                    }else{
                        $pr_ided = $_GET['ven_id'];
                        $pqued = mysqli_query($con,"SELECT y.`pname`,a.`spname` FROM `prj_order` x, `prj_project` y, `prj_order_details` z, `prj_subproject` a WHERE x.`id` = $pr_ided AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND x.`project_name` = y.`id` ");
                        $prjct_nmd = mysqli_fetch_object($pqued);
                    }
                ?>
			   
			   <div class="col-lg-12">
			   	<div class="col-lg-3">
			   		<h6><b>Project Name: <?php if(isset($_GET['id'])) { echo $prjct_nm->pname; }else{ echo $prjct_nmd->pname; } ?></b></h6>
			   		<input type="hidden" name="prj_id" id="prj_id" value="<?php echo $_GET['id']; ?>">
			   	</div>

			   	<div class="col-lg-3">
			   		<h6><b>Sub Project Name: <?php if(isset($_GET['id'])) { echo $prjct_nm->spname; }else{ echo $prjct_nmd->spname; } ?></b></h6>
			   	</div>
			   </div><br>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span><br><br>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">
					
				<fieldset style="margin-top: 20px;">
					<div class="col-lg-12 prjmngr">
						<?php if(!isset($_GET['pid'])){ ?>
						<div class="col-lg-12">
							<?php
								$sel = "SELECT * from mstr_emp WHERE status= '1'";
								$res = mysqli_query($con,$sel);

								$sel1 = "SELECT * from mstr_emp WHERE status= '1'";
								$res1 = mysqli_query($con,$sel1);

								$sel2 = "SELECT * from mstr_emp WHERE status= '1'";
								$res2 = mysqli_query($con,$sel2); 
							?>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="project_manager">Project Manager</label>
									<select name="project_manager" id="project_manager" class="form-control">
								  		<option value="">Select Project Manager</option>
										<?php while ($row = mysqli_fetch_object($res)) { ?>
											<?php echo "<option value='" . $row->id ."'>" . $row->fullname."</option>";
										} ?>
									</select>
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="project_manager">Project Coordinator</label>
									<select name="project_crdntr" id="project_crdntr" class="form-control">
								  		<option value="">Select Project Coordinator</option>
										<?php while ($row1 = mysqli_fetch_object($res1)) { ?>
											<?php echo "<option value='" . $row1->id ."'>" . $row1->fullname."</option>";
										} ?>
									</select>
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="site_empl">SI/SE</label>
									<select name="site_empl" id="site_empl" class="form-control">
								  		<option value="">Select SI/SE</option>
										<?php while ($row2 = mysqli_fetch_object($res2)) { ?>
											<?php echo "<option value='" . $row2->id ."'>" . $row2->fullname."</option>";
										} ?>
									</select>
								</div>
							</div>
						</div>
					<?php } ?>
					
					</div>
					
					<div class="col-lg-12 supervisor" style="margin-top: 10px;">
					<?php if(!isset($_GET['pid'])){ ?>
						<div class="col-lg-12">
							<div class="col-lg-3">
								<?php
									$sel = "SELECT * from mstr_emp WHERE status= '1'";
									$res = mysqli_query($con,$sel); 
								?>
								<div class="form-group">
									<label for="company_supervisor">Project Supervisor</label>
									<select name="company_supervisor[]" id="company_supervisor" class="form-control">
								  		<option value="">Select Project Supervisor</option>
										<?php while ($row = mysqli_fetch_array($res)) { ?>
											<?php echo "<option value='" . $row['id'] ."'>" . $row['fullname']."</option>";
										} ?>
									</select>
								</div>
							</div>
							<div class="col-lg-1" style="margin-top: 8px;">
								<div class="form-group" id="adds"><br>
									<button id="addrem" class="btn btn-primary btn-xs adds">+</button>
								</div><br>
							</div>
						</div>
					<?php } ?>

						<?php if(isset($_GET['pid'])){ ?>
						<div class="col-lg-1" style="margin-top: 8px;">
							<div class="form-group" id="adds"><br>
								<button id="addrem" class="btn btn-primary btn-xs adds">+</button>
							</div><br>
						</div>

						<?php
							$unq = $_GET['pid'];
							$qry = mysqli_query($con,"SELECT * FROM `prj_manpower_person_assign` WHERE `project_id` = $unq ");
							$ftc = mysqli_fetch_object($qry); 
						?>
						<input type="hidden" name="prj_ide" class="form-control" value="<?php echo $ftc->project_id; ?>">

						<?php
							$uni_id = $_GET['pid'];

								$plan_add = mysqli_query($con, "SELECT y.fullname,y.id FROM `prj_supervisor_assign` x, `mstr_emp` y WHERE x.`project_id` = $uni_id AND x.`company_supervisor` = y.`id` AND x.`status` = '1' ");
								$k = 1;
								$cntplan = mysqli_num_rows($plan_add);
							}

							if (isset($_GET['pid'])){for ($p=0; $p<$cntplan; $p++) {

								$fetchplan = mysqli_fetch_object($plan_add); 
						?>

						<div class="col-lg-12 appends">
							<?php
								$sel = "SELECT * from mstr_emp WHERE status= '1'";
								$res = mysqli_query($con,$sel); 

							?>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="company_supervisor">Company Supervisor</label>
									<select name="company_supervisor[]" id="company_supervisor" class="form-control">
								  		<?php
	                                    if(isset($_GET['pid'])) { // Only for Update Purpose

	                                    echo '<option value="'. $fetchplan->id . '">' . $fetchplan->fullname .'</option>';
	                                    }
	                                    ?>
	                                    <option value="">-----------</option>
										<?php while ($row = mysqli_fetch_array($res)) { ?>
											<?php echo "<option value='" . $row['id'] ."'>" . $row['fullname']."</option>";
										}?>
									</select>
								</div>
							</div>
							<?php if($k>1) { ?>
								<button id="remove_fields" class="btn btn-xs btn-danger remove_fields" style="margin-top: 25px;">X</button>
							<?php } ?>
						</div>

						

						<?php $k++; } } ?>

					</div>
				</fieldset><br><br>

				<div class="col-lg-12" id="mnpwr_prj" style="margin-top: 20px;"></div>

				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['unique_id'])){echo "upmnpwrsbmt";} else{echo "mnpwrsbmt";}?>" id="mnpwrsbmt" value="<?php if(isset($_GET['unique_id'])) { echo "UPDATE"; } else { echo "ASSIGN" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
