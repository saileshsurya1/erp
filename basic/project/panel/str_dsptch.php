<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
$history="-1";
if(isset($_POST['strsbmt'])) // Add query
{
	$gtid = $_GET['id'];
	$req_no = $_POST['req_no'];
	$req_dt = $_POST['req_dt'];
	$req_by = $_POST['req_by_id'];
	$frm_str = $_POST['frm_str'];
	$to_str = $_POST['to_str'];
	$ds_remark = $_POST['ds_remark'];
	$random = date("Ymdhis");
	$created_on = date('Y-m-d H:i:s');
	$created_by = $_SESSION['ERP_SESS_ID'];

	$query = "INSERT INTO `prj_str_ttl`(`row_id`, `req_no`, `req_dt`, `req_by`, `frm_store`, `to_store`, `ds_remark`, `created_on`, `created_by` , `unique_id`, `status`) VALUES ('$gtid','$req_no','$req_dt','$req_by','$frm_str', '$to_str' , '$ds_remark' , '$created_on', '$created_by', '$random', '1')";

	$sql = mysqli_query($con , $query);

	if ($sql) {
		$matrl_name = count($_POST['mtrl_name']);

		for($i=0; $i < $matrl_name ; $i++) { 

	        $mat_id = $_POST['mtrl_name'][$i];
	        $uom = $_POST['uom'][$i];
	        $stck_qty = $_POST['stck_qty'][$i];
	        $reqd_qty = $_POST['reqd_qty'][$i];
	        
	        $dsptch_qty = $_POST['dsptch_qty'][$i];

			$new_query = "INSERT INTO `prj_str_ttl_mat` (`unique_id`, `mtrl_name`, `uom`, `stck_qty`, `reqd_qty`, `dsptch_qty`) VALUES ('$random','$mat_id','$uom','$stck_qty','$reqd_qty','$dsptch_qty')";
	    	$new_sql = mysqli_query($con, $new_query);
		}
	}

	if ($sql) {
		$msg="Material Dispatched Successfully.";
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
       
        <title><?php if(isset($_GET['edit_id'])) { echo "Update Store to Store Dispatch "; } else { echo "Store to Store Dispatch :" ;} ?> Suryam Group</title>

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
		      $("#mtrl_name").change(function() { 
		        var mat_id = $(this).val();
		        if(mat_id != "") {
		          $.ajax({
		            url:"getuomnew.php",
		            data:{m_id:mat_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#uom").val(resp);
		            }
		          });
		        } else {
		          $("#uom").val("<option value=''>------- Select --------</option>");
		        }
		      });
		    });
		</script>

		<script>
			// Form Validation
			$(document).ready(function(){
				$("#strsbmt").click(function(){
					var frm_str = $('#frm_str').val();	

					// Checking for Blank Fields.
					if( frm_str ==''){
					$('#frm_str').css("border","2px solid #ec1313");
					alert("Enter Store");
					$('#frm_str').focus();
					return false;
					}
					
					else {
						return true;
					}
				});
			});
		</script>


<script>
  	$(document).keypress(function(event){
    	if (event.which == '13') {
      		event.preventDefault();
    	}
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
                        <h4 class="page-header"><?php if(isset($_GET['edit_id'])) { echo "Store to Store Dispatch Details :"; } else { echo "Store to Store Dispatch :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the store to store dispatch form.</span>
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
                    <legend><h5><b>Dispatch Details:</b></h5></legend>

                    <?php
                    	if(isset($_GET['id'])){
                    		$gid = $_GET['id'];
                    		$allqry = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`inventory_name`, DATE(x.`created_on`) as cdt FROM `prj_str_slct` x, `mstr_emp` y, `prj_inventory` z WHERE x.`id` = '$gid' AND x.`created_by` = y.`id` AND x.`to_store` = z.`id` ");
                    		$ftcallq = mysqli_fetch_object($allqry);

                    ?>

                    <input type="hidden" name="unq_id" id="unq_id" value="<?php echo $ftcallq->unique_id; ?>">

                    <?php } ?>
					
					<div class="col-lg-12">
						<div class="col-lg-2">
							<div class="form-group">
								<label>Req No</label>
								<input type="text" name="req_no" id="req_no" value="<?php echo $ftcallq->req_no; ?>" class="form-control" readonly>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label>Date</label>
								<input type="text" name="req_dt" id="req_dt" value="<?php echo $ftcallq->cdt; ?>" class="form-control" readonly>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label>Req By</label>
								<input type="text" name="req_by_name" id="req_by_name" class="form-control" value="<?php echo $ftcallq->fullname; ?>" readonly>
								<input type="hidden" name="req_by_id" id="req_by_id" class="form-control" value="<?php echo $ftcallq->created_by; ?>" readonly>
							</div>
						</div>
						<div class="col-lg-3">             
                                <div class="form-group">
                                    <label for="from_str">From Store</label>
                                    <select name="frm_str" id="frm_str" class="form-control" readonly>
                                    	<?php 
                                    		$frmstr = mysqli_query($con,"SELECT x.*,y.`inventory_name` FROM `prj_str_dsptch` x, `prj_inventory` y WHERE x.`req_no` = '$ftcallq->req_no' AND x.`frm_str` = y.`id` ");
                                    		$ftchstr = mysqli_fetch_object($frmstr);
										 	echo "<option value='" . $ftchstr->frm_str ."'>" . $ftchstr->inventory_name."</option>";
										?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="fto_str">To Store</label>
                                    <select name="to_str" id="to_str" class="form-control" readonly>
                                    	<?php 
										 	echo "<option value='" . $ftcallq->to_store ."'>" . $ftcallq->inventory_name."</option>";
										?>
                                    </select>
                                </div>
                            </div>
                        </div>
				</fieldset><br>

				<fieldset>
					<div class="col-lg-12 table-responsive" id="mat_dtls" style="overflow: unset;">
						<table class="table table-bordered append_field" style="border:3px double black;">
							<thead>
								<tr>
									<th>Materials</th>
									<th>UOM</th>
									<th>Stock</th>
									<th>Required</th>
									<th>Pending</th>
									<th>Dispatch</th>
								</tr>
							</thead>

							<?php
								$slct_mat = mysqli_query($con,"SELECT x.*, y.`material_name`,y.`id` FROM `prj_str_slct_mtrl` x, `prj_material` y WHERE x.`unique_id` = '$ftcallq->unique_id' AND x.`mat_id` = y.`id` ");
								while($ftmat = mysqli_fetch_object($slct_mat)){ 
							?>

							<tbody>
								<tr>
									<td>
										<select class="form-control" name="mtrl_name[]" id="mtrl_name" readonly>

											<?php echo "<option value='" . $ftmat->id ."'>" . $ftmat->material_name."</option>"; ?>
											
											<?php
												//$sel = "SELECT * from prj_material WHERE status= '1' ORDER BY material_name ASC ";
												//$res = mysqli_query($con,$sel); 
											?>
											<!-- <option value="">Select Material Name</option> -->
											<?php //while ($row = mysqli_fetch_object($res)) { ?>
												<?php //echo "<option value='" . $row->id ."'>" . $row->material_name."</option>";
											//} ?>
										</select>
									</td>
									<td>
										<input type="text" name="uom[]" id="uom" class="form-control" readonly value="<?php echo $ftmat->uom; ?>">
									</td>
									<td>
										<?php
											$stckq = mysqli_query($con,"SELECT y.`quantity` FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$ftmat->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = '$ftchstr->frm_str' ");
											$ftsk = mysqli_fetch_object($stckq); 
										?>
										<input type="text" name="stck_qty[]" id="stck_qty" class="form-control" value="<?php if(isset($ftsk->quantity)){ echo $ftsk->quantity; } else{echo 0;} ?>" readonly>
									</td>
									<td>
										<input type="text" name="reqd_qty[]" id="reqd_qty" class="form-control" value="<?php echo $ftmat->reqd_qty; ?>" readonly>
									</td>
									<td>
										<?php
											$gqid = $_GET['id'];
											$pqt = mysqli_query($con,"SELECT SUM(y.`dsptch_qty`) as dqty FROM `prj_str_ttl` x, `prj_str_ttl_mat` y WHERE x.`row_id` = '$gqid' AND x.`req_no` = '$ftcallq->req_no' AND x.`unique_id` = y.`unique_id` AND y.`mtrl_name` = '$ftmat->id' ");
											$ftpq = mysqli_fetch_object($pqt);
											$lftqt = $ftmat->reqd_qty - $ftpq->dqty;
										?>
										<input type="text" name="pndng_qty[]" id="pndng_qty" class="form-control" value="<?php echo $lftqt; ?>" readonly>
									</td>
									<td>
										<input type="text" name="dsptch_qty[]" id="dsptch_qty" class="form-control">
									</td>
								</tr>
							</tbody>
							<?php } ?>
						</table>
					</div>
				</fieldset>

				<fieldset>
					<div class="col-lg-12">
						<div class="col-lg-4">
							<div class="form-group">
								<label>Remark</label>
								<textarea class="form-control" name="ds_remark" id="ds_remark"></textarea>
							</div>
						</div>
					</div>
				</fieldset>

				<br>

				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['edit_id'])){echo "upstrsbmt";} else{echo "strsbmt";}?>" id="strsbmt" value="<?php if(isset($_GET['edit_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
