<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: material_transfer.php <self page name>
# About Page: This page is used to enter the transfer of material between site to site.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-11-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-12

# Linked Page(s): getsp.php, get_bms_trns.php, get_mat_trns.php
# Database Tables: prj_material_trnsfr, prj_mtrl_trns_dtls

-->

<?php
$history="-1";
if(isset($_POST['trnssbmt'])) // Add query
{
	$issued_by = $_POST['issued_by'];
	$issued_dt = $_POST['issued_dt'];
	$vndr_id = $_POST['vndr_id'];
	$prjct_id = $_POST['prjct_id'];
	$sub_prjct_id = $_POST['sub_prjct_id'];
	$bms_id = $_POST['bms_id'];
	$receive_by = $_POST['receive_by'];
	$rcvd_dt = $_POST['rcvd_dt'];
	$rcv_vndr_id = $_POST['rcv_vndr_id'];
	$rcv_prjct_id = $_POST['rcv_prjct_id'];
	$rcv_sub_prjct_id = $_POST['rcv_sub_prjct_id'];
	$random = date("Ymdhis");
	$created_on = date('Y-m-d H:i:s');

	$query = "INSERT INTO `prj_material_trnsfr`(`issued_by`, `issued_dt`, `vndr_id`, `prjct_id`, `sub_prjct_id`, `bms_id`, `receive_by`, `rcvd_dt`, `rcv_vndr_id`, `rcv_prjct_id`, `rcv_sub_prjct_id`, `unique_id`, `created_on`, `status`) VALUES ('$issued_by','$issued_dt','$vndr_id','$prjct_id','$sub_prjct_id','$bms_id', '$receive_by', '$rcvd_dt', '$rcv_vndr_id', '$rcv_prjct_id', '$rcv_sub_prjct_id', '$random','$created_on','1')";

	$sql = mysqli_query($con , $query);

	if ($sql) {
		$choose_mat = count($_POST['choose_mat']);

		for($i=0; $i < $choose_mat ; $i++) { 

	        $mat_id = $_POST['mat_id'][$i];
	        $stock = $_POST['stock'][$i];
	        $issued_qty = $_POST['issued_qty'][$i];
			$blnc_qty = $_POST['blnc_qty'][$i];

			$new_query = "INSERT INTO `prj_mtrl_trns_dtls` (`unique_id`, `mat_id`, `stock`, `issued_qty`, `blnc_qty`) VALUES ('$random','$mat_id','$stock','$issued_qty','$blnc_qty')";
	    	$new_sql = mysqli_query($con, $new_query);
		}
	}

	if ($sql) {
		$msg="Material Transferred Successfully.";
		$history="-2";
	}
}
?>

<?php
$history="-1";
if(isset($_POST['uptrnssbmt'])) // Add query
{
	$ed_id = $_GET['id'];
	$issued_by = $_POST['issued_by'];
	$issued_dt = $_POST['issued_dt'];
	$vndr_id = $_POST['vndr_id'];
	$prjct_id = $_POST['prjct_id'];
	$sub_prjct_id = $_POST['sub_prjct_id'];
	$bms_id = $_POST['bms_id'];
	$receive_by = $_POST['receive_by'];
	$rcvd_dt = $_POST['rcvd_dt'];
	$rcv_vndr_id = $_POST['rcv_vndr_id'];
	$rcv_prjct_id = $_POST['rcv_prjct_id'];
	$rcv_sub_prjct_id = $_POST['rcv_sub_prjct_id'];
	$random = $_POST['unq_id'];
	$created_on = date('Y-m-d H:i:s');

	$queryed = "UPDATE `prj_material_trnsfr` SET `unique_id`='$random',`issued_by`='$issued_by',`issued_dt`='$issued_dt',`vndr_id`='$vndr_id',`prjct_id`='$prjct_id',`sub_prjct_id`='$sub_prjct_id',`bms_id`='$bms_id',`receive_by`='$receive_by',`rcvd_dt`='$rcvd_dt',`rcv_vndr_id`='$rcv_vndr_id',`rcv_prjct_id`='$rcv_prjct_id',`rcv_sub_prjct_id`='$rcv_sub_prjct_id',`created_on`='$created_on',`status`='1' WHERE id = '$ed_id' ";

	$sqled = mysqli_query($con , $queryed);

	if ($sqled) {

		$delq = mysqli_query($con,"DELETE FROM `prj_mtrl_trns_dtls` WHERE unique_id = '$random'");	

		$mat_id = count($_POST['mat_id']);

		for($ik=0; $ik < $mat_id ; $ik++) { 
			
	        $mat_id = $_POST['mat_id'][$ik];
	        $stock = $_POST['stock'][$ik];
	        $issued_qty = $_POST['issued_qty'][$ik];
			$blnc_qty = $_POST['blnc_qty'][$ik];

			$new_query = "INSERT INTO `prj_mtrl_trns_dtls` (`unique_id`, `mat_id`, `stock`, `issued_qty`, `blnc_qty`) VALUES ('$random','$mat_id','$stock','$issued_qty','$blnc_qty')";
	    	$new_sql = mysqli_query($con, $new_query);
		}
	}

	if ($sqled) {
		$msg="Material Transfer Updated Successfully.";
		$history="-2";
	}
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Material Transfer "; } else { echo "Material Transfer Form :" ;} ?> Suryam Group</title>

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
		
		<!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}

			th{
				text-align: center;
			}
			.glyphicon{
				line-height: 0 !important;
			}
		</style>

		<!-- Calendar -->
			<script type="text/javascript" src="../../calendar/datepicker.js"></script>
			<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
		<!-- Calendar -->

		<!-- DATETIMEPICKER CDNs -->
		    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
		    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
		    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
		    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
		<!-- DATETIMEPICKER CDNs -->

		<!-- SELECTIZE CDNs -->
			<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <!-- SELECTIZE CDNs -->
				
		<!--Clock-->
				<script src="../../js/clock.js" type="text/javascript"></script>
		<!--//Clock-->

		<script>
			$(document).ready(function() { 
			  startclock ();
			})
		</script>

		<script>
		    $(document).ready(function() {
		      $("#prjct_id").change(function() { 
		        var p_id = $(this).val();
		        if(p_id != "") {
		          $.ajax({
		            url:"getsp.php",
		            data:{prid:p_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#sub_prjct_id").html(resp);
		            }
		          });
		        } else {
		          $("#sub_prjct_id").html("<option value=''>------- Select --------</option>");
		        }
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#rcv_prjct_id").change(function() { 
		        var p_id = $(this).val();
		        if(p_id != "") {
		          $.ajax({
		            url:"getsp.php",
		            data:{prid:p_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#rcv_sub_prjct_id").html(resp);
		            }
		          });
		        } else {
		          $("#rcv_sub_prjct_id").html("<option value=''>------- Select --------</option>");
		        }
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#sub_prjct_id").change(function() { 
		        var p_id = $('#prjct_id').val();
		        var spj = $(this).val();
		        if(p_id != "") {
		          $.ajax({
		            url:"get_bms_trns.php",
		            data:{prid:p_id, spj_id:spj},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#bms_id").html(resp);
		            }
		          });
		        } else {
		          $("#bms_id").html("<option value=''>------- Select --------</option>");
		        }
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      	$("#bms_id").change(function() { 
		        	var project_id = $("#prjct_id").val();
		        	var sp_name = $("#sub_prjct_id").val();
		        	var bms = $("#bms_id").val();
		        	var gtid = '<?php echo ''; ?>';
		        	var vndr_id = $("#vndr_id").val();
		        	if(bms != "") {
			        	$.ajax({
			            	url:"get_mat_trns.php",
			            	data:{p_id:project_id, sp_id:sp_name, bms_id:bms, gt_id:gtid, vndr:vndr_id},
			            	type:'POST',
			            	success:function(response) {
			              		var resp = $.trim(response);
			              		$("#mat_dtls").html(resp);
			            	}
			          	});
		        	} else {
		          		$("#mat_dtls").html("<option value=''>------- Select --------</option>");
		        	}
		      	});
		    });
		</script>
<?php if(isset($_GET['id'])){ ?>
		<script>
			$(document).ready(function(){
				var project_id = $("#prjct_id").val();
		        var sp_name = $("#sub_prjct_id").val();
		        var bms = $("#bms_id").val();
		        var gtid = '<?php echo $_GET["id"]; ?>';
		        var vndr_id = $("#vndr_id").val();
		        if(bms != "") {
		        	$.ajax({
		            	url:"get_mat_trns.php",
		            	data:{p_id:project_id, sp_id:sp_name, bms_id:bms, gt_id:gtid, vndr:vndr_id},
		            	type:'POST',
		            	success:function(response) {
		              		var resp = $.trim(response);
		              		$("#mat_dtls").html(resp);
		            	}
		          	});
		        }
			});
		</script>
	<?php } ?>

		<script>
			$(document).ready(function () {
				$('#issued_by,#rcvd_by,#prjct_id,#vndr_id,#receive_by,#rcv_vndr_id,#rcv_prjct_id').selectize({
				    sortField: 'text'
				});
			});
		</script>

		<script>
			// Form Validation
			$(document).ready(function(){
				$("#reqsbmt").click(function(){
					var req_no = $('#req_no').val();	
					var vndr_id = $("#vndr_id").val();
					var prj_id = $("#prj_id").val();
					var sp_id = $("#sp_id").val();
					var bms = $("#bms").val();
					var godown = $("#godown").val();

					// Checking for Blank Fields.
					if( req_no ==''){
					$('#req_no').css("border","2px solid #ec1313");
					alert("Enter Request No");
					$('#req_no').focus();
					return false;
					}
					else if( vndr_id ==''){
					$('#req_no').css("border","1px solid #D3D3D3")

					$('#vndr_id').css("border","2px solid #ec1313");
					alert("Select Vendor");
					$('#vndr_id').focus();
					return false;
					}
					else if( prj_id ==''){
					$('#req_no,#vndr_id').css("border","1px solid #D3D3D3");

					$('#prj_id').css("border","2px solid #ec1313");
					alert("Select Project Name");
					$('#prj_id').focus();
					return false;
					}
					else if( sp_id ==''){
					$('#req_no,#vndr_id,#prj_id').css("border","1px solid #D3D3D3");

					$('#sp_id').css("border","2px solid #ec1313");
					alert("Select Sub Project");
					$('#sp_id').focus();
					return false;
					}
					else if( bms ==''){
					$('#req_no,#vndr_id,#prj_id,#sp_id').css("border","1px solid #D3D3D3");

					$('#bms').css("border","2px solid #ec1313");
					alert("Select BMS");
					$('#bms').focus();
					return false;
					}
					else if( godown ==''){
					$('#req_no,#vndr_id,#prj_id,#sp_id,#bms').css("border","1px solid #D3D3D3");

					$('#godown').css("border","2px solid #ec1313");
					alert("Select Godown");
					$('#godown').focus();
					return false;
					}
					else {
						return true;
					}
				});
			});
		</script>

		<script>
		   	$(function () {
		    	$('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Material Transfer Details :"; } else { echo "Materials Transfer :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the materials transfer form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
	
				<span style="float:right;">
					<button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<fieldset>
                    <legend><h5><b>Giver:</b></h5></legend>

                    <?php
                    	if(isset($_GET['id'])){
                    		$gid = $_GET['id'];
                    		$allqry = mysqli_query($con,"SELECT * FROM `prj_material_trnsfr` WHERE id = '$gid'");
                    		$ftcallq = mysqli_fetch_object($allqry); ?>

                    		<input type="hidden" name="unq_id" id="unq_id" value="<?php echo $ftcallq->unique_id; ?>">


                    <?php	} 
                    ?>
					
					<div class="col-lg-12">
                            <div class="col-lg-2">             
                                <div class="form-group">
                                    <label for="bms_supply">Issued By</label>
                                    <select name="issued_by" id="issued_by" class="form-control">
                                    	<?php
                                    		if(isset($_GET['id'])){
                                    			$ide = $_GET['id'];
												$res1 = mysqli_query($con,"SELECT x.`issued_by`, y.`fullname` FROM `prj_material_trnsfr` x, `mstr_emp` y WHERE x.`id` = '$ide' AND x.`issued_by` = y.`id` ");
                                    			$row1 = mysqli_fetch_object($res1);
												echo '<option value="'. $row1->issued_by . '">' . $row1->fullname .'</option>';
                                    		} 
                                    	?>
                                    	<option value="">Select Name</option>
                                    	<?php 
                                    		$sel = "SELECT * from mstr_emp WHERE status= '1'";
											$res = mysqli_query($con,$sel);
											while ($row = mysqli_fetch_object($res)) { 
										 		echo "<option value='" . $row->id ."'>" . $row->fullname."</option>";
											} 
										?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="issued_dt">Date</label>
                                    <div class='input-group date' id='datetimepicker1'>
										<input type="text" class="form-control" name="issued_dt" id="issued_dt" placeholder="Enter Issued Date" value="<?php if(isset($_GET['id'])){echo $ftcallq->issued_dt; } ?>">
										<span class="input-group-addon">
					                        <span class="glyphicon glyphicon-calendar"></span>
					                    </span>
				                   	</div>
                                </div>
                            </div>
                            <div class="col-lg-2">             
                                <div class="form-group">
                                    <label for="vndr_id">Vendor</label>
                                    <select name="vndr_id" id="vndr_id" class="form-control">
                                    	<?php
                                    		if(isset($_GET['id'])){
                                    			$ide = $_GET['id'];
												$resvne = mysqli_query($con,"SELECT x.`vndr_id`, y.`vendor_name` FROM `prj_material_trnsfr` x, `prj_vendor` y WHERE x.`id` = '$ide' AND x.`vndr_id` = y.`id` ");
                                    			$rowvne = mysqli_fetch_object($resvne);
												echo '<option value="'. $rowvne->vndr_id . '">' . $rowvne->vendor_name .'</option>';
                                    		} 
                                    	?>
                                    	<option value="">Select Vendor</option>
                                    	<?php
                                    		$selvn = "SELECT * from prj_vendor WHERE status= '1'";
											$resvn = mysqli_query($con,$selvn); 
                                    		while ($rowvn = mysqli_fetch_object($resvn)) {
                                    		 echo "<option value='" . $rowvn->id ."'>" . $rowvn->vendor_name."</option>";
											} 
										?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">             
                                <div class="form-group">
                                    <label for="prjct_id">Project</label>
                                    <select name="prjct_id" id="prjct_id" class="form-control">
                                    	<?php
                                    		if(isset($_GET['id'])){
                                    			$ide = $_GET['id'];
												$resprje = mysqli_query($con,"SELECT x.`prjct_id`, y.`pname` FROM `prj_material_trnsfr` x, `prj_project` y WHERE x.`id` = '$ide' AND x.`prjct_id` = y.`id` ");
                                    			$rowprje = mysqli_fetch_object($resprje);
												echo '<option value="'. $rowprje->prjct_id . '">' . $rowprje->pname .'</option>';
                                    		} 
                                    	?>
                                    	<option value="">Select Project</option>
                                    	<?php 
                                    		$selprj = "SELECT * from prj_project WHERE status= '1'";
											$resprj = mysqli_query($con,$selprj);
                                    		while ($rowprj = mysqli_fetch_object($resprj)) { 
                                    			echo "<option value='" . $rowprj->id ."'>" . $rowprj->pname."</option>";
											} 
										?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">              
                                <div class="form-group">
                                    <label for="sub_prjct_id">Sub Project</label>
                                    <select name="sub_prjct_id" id="sub_prjct_id" class="form-control">
                                    	<?php
                                    		if(isset($_GET['id'])){
                                    			$ide = $_GET['id'];
												$resspje = mysqli_query($con,"SELECT x.`sub_prjct_id`, y.`spname` FROM `prj_material_trnsfr` x, `prj_subproject` y WHERE x.`id` = '$ide' AND x.`sub_prjct_id` = y.`id` ");
                                    			$rowspje = mysqli_fetch_object($resspje);
												echo '<option value="'. $rowspje->sub_prjct_id . '">' . $rowspje->spname .'</option>';
                                    		} 
                                    	?>
                                    	<option value="">----------------</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">              
                                <div class="form-group">
                                    <label for="bms_id">BMS</label>
                                    <select name="bms_id" id="bms_id" class="form-control">
                                    	<?php
                                    		if(isset($_GET['id'])){
                                    			$ide = $_GET['id'];
												$resbmse = mysqli_query($con,"SELECT x.`bms_id`, y.`sub_bms` FROM `prj_material_trnsfr` x, `prj_sub_bms` y WHERE x.`id` = '$ide' AND x.`bms_id` = y.`id` ");
                                    			$rowbmse = mysqli_fetch_object($resbmse);
												echo '<option value="'. $rowbmse->bms_id . '">' . $rowbmse->sub_bms .'</option>';
                                    		} 
                                    	?>
                                    	<option value="">----------------</option>
                                    </select>
                                </div>
                            </div>
                        </div>
					
				</fieldset><br>

				<fieldset>
                    <legend><h5><b>Receiver:</b></h5></legend>
					
					<div class="col-lg-12">
                            <div class="col-lg-2">          
                                <div class="form-group">
                                    <label for="bms_supply">Recieve By</label>
                                    <select name="receive_by" id="receive_by" class="form-control">
                                    	<?php
                                    		if(isset($_GET['id'])){
                                    			$ide = $_GET['id'];
												$resrcve = mysqli_query($con,"SELECT x.`receive_by`, y.`fullname` FROM `prj_material_trnsfr` x, `mstr_emp` y WHERE x.`id` = '$ide' AND x.`receive_by` = y.`id` ");
                                    			$rowrcve = mysqli_fetch_object($resrcve);
												echo '<option value="'. $rowrcve->receive_by . '">' . $rowrcve->fullname .'</option>';
                                    		} 
                                    	?>
                                    	<option value="">Select Name</option>
                                    	<?php 
                                    		$selnew = "SELECT * from mstr_emp WHERE status= '1'	";
											$resnew = mysqli_query($con,$selnew);
                                    		while ($rownew = mysqli_fetch_object($resnew)) { 
                                    			echo "<option value='" . $rownew->id ."'>" . $rownew->fullname."</option>";
											} 
										?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="issued_dt">Receive Date</label>
                                    <div class='input-group date' id='datetimepicker2'>
										<input type="text" class="form-control" name="rcvd_dt" id="rcvd_dt" placeholder="Enter Received Date" value="<?php if(isset($_GET['id'])){echo $ftcallq->rcvd_dt; } ?>">
										<span class="input-group-addon">
					                        <span class="glyphicon glyphicon-calendar"></span>
					                    </span>
				                   	</div>
                                </div>
                            </div>
                            <div class="col-lg-2">     
                                <div class="form-group">
                                    <label for="rcv_vndr_id">Vendor</label>
                                    <select name="rcv_vndr_id" id="rcv_vndr_id" class="form-control">
                                    	<?php
                                    		if(isset($_GET['id'])){
                                    			$ide = $_GET['id'];
												$resvner = mysqli_query($con,"SELECT x.`rcv_vndr_id`, y.`vendor_name` FROM `prj_material_trnsfr` x, `prj_vendor` y WHERE x.`id` = '$ide' AND x.`rcv_vndr_id` = y.`id` ");
                                    			$rowvner = mysqli_fetch_object($resvner);
												echo '<option value="'. $rowvner->rcv_vndr_id . '">' . $rowvner->vendor_name .'</option>';
                                    		} 
                                    	?>
                                    	<option value="">Select Vendor</option>
                                    	<?php
                                    		$selvn1 = "SELECT * from prj_vendor WHERE status= '1'";
											$resvn1 = mysqli_query($con,$selvn1);
                                    		while ($rowvn1 = mysqli_fetch_object($resvn1)) { 
                                    			echo "<option value='" . $rowvn1->id ."'>" . $rowvn1->vendor_name."</option>";
											} 
										?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">             
                                <div class="form-group">
                                    <label for="rcv_prjct_id">Project</label>
                                    <select name="rcv_prjct_id" id="rcv_prjct_id" class="form-control">
                                    	<?php
                                    		if(isset($_GET['id'])){
                                    			$ide = $_GET['id'];
												$resprjrc = mysqli_query($con,"SELECT x.`rcv_prjct_id`, y.`pname` FROM `prj_material_trnsfr` x, `prj_project` y WHERE x.`id` = '$ide' AND x.`rcv_prjct_id` = y.`id` ");
                                    			$rowprjrc = mysqli_fetch_object($resprjrc);
												echo '<option value="'. $rowprjrc->rcv_prjct_id . '">' . $rowprjrc->pname .'</option>';
                                    		} 
                                    	?>
                                    	<option value="">Select Project</option>
                                    	<?php
                                    		$selprj1 = "SELECT * from prj_project WHERE status= '1'	";
											$resprj1 = mysqli_query($con,$selprj1);
                                    		while ($rowprj1 = mysqli_fetch_object($resprj1)) { 
                                    			echo "<option value='" . $rowprj1->id ."'>" . $rowprj1->pname."</option>";
											} 
										?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">              
                                <div class="form-group">
                                    <label for="rcv_sub_prjct_id">Sub Project</label>
                                    <select name="rcv_sub_prjct_id" id="rcv_sub_prjct_id" class="form-control">
                                    	<?php
                                    		if(isset($_GET['id'])){
                                    			$ide = $_GET['id'];
												$resspjerc = mysqli_query($con,"SELECT x.`rcv_sub_prjct_id`, y.`spname` FROM `prj_material_trnsfr` x, `prj_subproject` y WHERE x.`id` = '$ide' AND x.`rcv_sub_prjct_id` = y.`id` ");
                                    			$rowspjerc = mysqli_fetch_object($resspjerc);
												echo '<option value="'. $rowspjerc->rcv_sub_prjct_id . '">' . $rowspjerc->spname .'</option>';
                                    		} 
                                    	?>
                                    	<option value="">Select Sub Project</option>
                                    </select>
                                </div>
                            </div>
                        </div>
					
				</fieldset>

				<fieldset>
					<div id="mat_dtls"></div>
				</fieldset>

				<br>

				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "uptrnssbmt";} else{echo "trnssbmt";}?>" id="trnssbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ASSIGN" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
        
        <script>
			 $(function() 
			 { 
			      $( "#datepicker" ).datepicker({
			      changeMonth:true,
			      changeYear:true,
			      yearRange:"-100:+0",
			      dateFormat:"dd MM yy"
			     });
			 });
		</script>

    </body>
</html>
