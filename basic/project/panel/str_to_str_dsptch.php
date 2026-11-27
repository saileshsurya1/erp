<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
$history="-1";
if(isset($_POST['strsbmt'])) // Add query
{

	$reqn = mysqli_query($con,"SELECT req_no FROM prj_str_dsptch WHERE status = '1' ORDER BY req_no DESC ");
	$ftcr = mysqli_fetch_object($reqn);
	if(isset($ftcr->req_no)){
		$req_no = $ftcr->req_no+1;
	}else{
		$req_no = '1';
	}

	$req_dt = $_POST['req_dt'];
	$req_by_id = $_POST['req_id'];
	$frm_str = $_POST['frm_str'];
	$to_str = $_POST['to_str'];
	$remark = $_POST['remark'];
	$random = date("Ymdhis");
	$created_on = date('Y-m-d H:i:s');

	$query = "INSERT INTO `prj_str_dsptch`(`req_no`, `req_dt`, `req_by_id`, `frm_str`, `to_str`, `remark`, `unique_id`, `created_on`, `status`) VALUES ('$req_no','$req_dt','$req_by_id','$frm_str', '$to_str' , '$remark' ,'$random','$created_on', '1')";

	$sql = mysqli_query($con , $query);

	if ($sql) {
		$matrl_name = count($_POST['mtrl_name']);

		for($i=0; $i < $matrl_name ; $i++) { 

	        $mat_id = $_POST['mtrl_name'][$i];
	        $uom = $_POST['uom'][$i];
	        $reqd_qty = $_POST['reqd_qty'][$i];

			$new_query = "INSERT INTO `prj_str_mtrl` (`unique_id`, `mtrl_name`, `uom`, `reqd_qty`) VALUES ('$random','$mat_id','$uom','$reqd_qty')";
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
if(isset($_POST['upstrsbmt'])) // Add query
{
	//$gt_id = $_GET['id'];
	
	$req_no = $_POST['reqn_no'];
	$req_dt = $_POST['req_dt'];
	$req_by_id = $_POST['req_id'];
	$frm_str = $_POST['frm_str'];
	$to_str = $_POST['to_str'];
	$remark = $_POST['remark'];
	$random = $_POST['unq_id'];
	$created_on = date('Y-m-d H:i:s');

	$queryed = "UPDATE `prj_str_dsptch` SET `req_no`='$req_no',`req_dt`='$req_dt',`req_by_id`='$req_by_id',`frm_str`='$frm_str',`to_str`='$to_str',`remark`='$remark',`unique_id`='$random',`created_on`='$created_on',`status`='1' WHERE unique_id='$random' ";

	$sqled = mysqli_query($con , $queryed);

	if ($sqled) {

		$delq = mysqli_query($con,"DELETE FROM `prj_str_mtrl` WHERE unique_id = '$random'");	

		$matrl_name = count($_POST['mtrl_name']);

		for($i=0; $i < $matrl_name ; $i++) { 

	        $mat_id = $_POST['mtrl_name'][$i];
	        $uom = $_POST['uom'][$i];
	        $reqd_qty = $_POST['reqd_qty'][$i];

			$new_query = "INSERT INTO `prj_str_mtrl` (`unique_id`, `mtrl_name`, `uom`, `reqd_qty`) VALUES ('$random','$mat_id','$uom','$reqd_qty')";
	    	$new_sql = mysqli_query($con, $new_query);
		}
	}

	if ($sqled) {
		$msg="Material Dispatch Updated Successfully.";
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
       
        <title><?php if(isset($_GET['id'])) { echo "Update Store to Store Dispatch "; } else { echo "Store to Store Dispatch :" ;} ?> Suryam Group</title>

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
			$(document).ready(function () {
				$('#to_str,#frm_str,#mtrl_name').selectize({
				    sortField: 'text'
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

<?php
	$eqd = "SELECT * FROM `prj_material` WHERE `status`='1' ORDER BY `material_name` ASC";
	$sql=mysqli_query($con,$eqd);
?>

<script type="text/javascript">
$(document).ready(function() {
    var max_fields1      = 100; //Maximum input boxes allowed
    var wrapper1         = $(".append_field"); //Fields wrapper
    var add_button1      = $(".add_append_button"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 9000;
    $(add_button1).click(function(e){ //on add input button click
        e.preventDefault();

        if(x < max_fields1){ //max input box allowed
            x++;
             //text box increment
           var item = x;
           $(wrapper1).append('<tr id="append"><td><select class="form-control" name="mtrl_name[]" id="mtrl_name'+y+'" data-id="'+y+'"><option value="">Select Material Name</option><?php while ($row = mysqli_fetch_object($sql)) { echo '<option value="' . $row->id .'">' . $row->material_name.'</option>';} ?></select></td><td><input type="text" name="uom[]" id="uom'+y+'" class="form-control" readonly></td><td><input type="text" name="reqd_qty[]" id="reqd_qty'+y+'" class="form-control"></td><td><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td></tr>'); //add input box
    	} 
    
	    $('#mtrl_name'+y).selectize({
	        sortField: 'text'
	    });

	    $("#mtrl_name"+y).change(function() { 
	        var mat_id = $(this).val();
	        var dataId = $(this).attr("data-id");
	        var z = y-1;
	        if(mat_id != "") {
	          $.ajax({
	            url:"getuomnew.php",
	            data:{m_id:mat_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#uom"+dataId).val(resp);
	            }
	          });
	        } else {
	          $("#uom"+dataId).val("<option value=''>------- Select --------</option>");
	        }
	    });
    

    	y++;
    });
   
    $(wrapper1).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).closest('#append').remove(); x--;
    })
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Store to Store Dispatch Details :"; } else { echo "Store to Store Dispatch :" ;} ?></h4>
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
                    		$allqry = mysqli_query($con,"SELECT x.*,y.`id`,y.`fullname` FROM `prj_str_dsptch` x, `mstr_emp` y WHERE x.`id` = '$gid' AND x.`req_by_id` = y.`id` ");
                    		$ftcallq = mysqli_fetch_object($allqry); ?>

                    		<input type="hidden" name="unq_id" id="unq_id" value="<?php echo $ftcallq->unique_id; ?>">

                    		<input type="hidden" name="reqn_no" id="reqn_no" value="<?php echo $ftcallq->req_no; ?>">
                    <?php	} 
                    ?>
					
					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label>Date</label>
								<input type="text" name="req_dt" id="req_dt" value="<?php if(!isset($_GET['id'])){ echo date('Y-m-d'); }else{echo $ftcallq->req_dt; } ?>" class="form-control" readonly>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label>Req By</label>
								<input type="text" name="req_name" id="req_name" class="form-control" value="<?php if(!isset($_GET['id'])){ echo $_SESSION['ERP_SESS_FULLNAME']; }else{ echo $ftcallq->fullname; } ?>" readonly>
								<input type="hidden" name="req_id" id="req_id" class="form-control" value="<?php if(!isset($_GET['id'])){ echo $_SESSION['ERP_SESS_ID']; }else{ echo $ftcallq->id; } ?>" readonly>
							</div>
						</div>
						<div class="col-lg-3">             
                                <div class="form-group">
                                    <label for="from_str">From Store</label>
                                    <select name="frm_str" id="frm_str" class="form-control">
                                    	<?php
                                    		if(isset($_GET['id'])){
												$res1 = mysqli_query($con,"SELECT * FROM `prj_inventory` WHERE `id` = '$ftcallq->frm_str'");
                                    			$row1 = mysqli_fetch_object($res1);
												echo '<option value="'. $row1->id . '">' . $row1->inventory_name .'</option>';
                                    		} 
                                    	?>
                                    	<option value="">Select Store</option>
                                    	<?php 
                                    		$sel = "SELECT * from prj_inventory WHERE status= '1'";
											$res = mysqli_query($con,$sel);
											while ($row = mysqli_fetch_object($res)) { 
										 		echo "<option value='" . $row->id ."'>" . $row->inventory_name."</option>";
											} 
										?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3">             
                                <div class="form-group">
                                    <label for="fto_str">To Store</label>
                                    <select name="to_str" id="to_str" class="form-control">
                                    	<?php
                                    		if(isset($_GET['id'])){
												$res1 = mysqli_query($con,"SELECT * FROM `prj_inventory` WHERE `id` = '$ftcallq->to_str'");
                                    			$row1 = mysqli_fetch_object($res1);
												echo '<option value="'. $row1->id . '">' . $row1->inventory_name .'</option>';
                                    		} 
                                    	?>
                                    	<option value="">Select Store</option>
                                    	<?php 
                                    		$sel = "SELECT * from prj_inventory WHERE status= '1'";
											$res = mysqli_query($con,$sel);
											while ($row = mysqli_fetch_object($res)) { 
										 		echo "<option value='" . $row->id ."'>" . $row->inventory_name."</option>";
											} 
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
									<th>Required</th>
									<th id="add_append_button"><button class="btn btn-primary btn-xs add_append_button" >+</button></th>
								</tr>	
							</thead>

							<tbody>
								<?php if(!isset($_GET['id'])){ ?>
									<tr>
										<td>
											<select class="form-control" name="mtrl_name[]" id="mtrl_name">
												<?php
													$sel = "SELECT * from prj_material WHERE status= '1' ORDER BY material_name ASC ";
													$res = mysqli_query($con,$sel); 
												?>
												<option value="">Select Material Name</option>
												<?php while ($row = mysqli_fetch_object($res)) { ?>
													<?php echo "<option value='" . $row->id ."'>" . $row->material_name."</option>";
												} ?>
											</select>
										</td>
										<td>
											<input type="text" name="uom[]" id="uom" class="form-control" readonly>
										</td>
										<td>
											<input type="text" name="reqd_qty[]" id="reqd_qty" class="form-control">
										</td>
									</tr>
								<?php } ?>

								<?php 
									if(isset($_GET['id'])){ 
										$gt = $_GET['id'];
										$nw_ftch = mysqli_query($con,"SELECT y.`reqd_qty`, z.* FROM `prj_str_dsptch` x, `prj_str_mtrl` y, `prj_material` z WHERE x.`id` = '$gt' AND x.`unique_id` = y.`unique_id` AND y.`mtrl_name` = z.`id` ");
										$k = 1;
										while($ftmt = mysqli_fetch_object($nw_ftch)){
								?>
									<tr id="append">
										<td>
											<select class="form-control" name="mtrl_name[]" id="mtrl_name">
												<?php
													 echo "<option value='" . $ftmt->id ."'>" . $ftmt->material_name."</option>";
												?>
												<?php
													$sel = "SELECT * from prj_material WHERE status= '1' ORDER BY material_name ASC ";
													$res = mysqli_query($con,$sel); 
												?>
												<option value="">Select Material Name</option>
												<?php while ($row = mysqli_fetch_object($res)) { ?>
													<?php echo "<option value='" . $row->id ."'>" . $row->material_name."</option>";
												} ?>
											</select>
										</td>
										<td>
											<input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $ftmt->uom; ?>" readonly>
										</td>
										<td>
											<input type="text" name="reqd_qty[]" id="reqd_qty" class="form-control" value="<?php echo $ftmt->reqd_qty; ?>">
										</td>
										
										<td>
											<?php if($k>1) {?>
											<button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
										<?php } ?>
										</td>
									</tr>
								<?php $k++; } } ?>
							</tbody>
						</table>
					</div>
				</fieldset>

				<fieldset>
					<div class="col-lg-12">
						<div class="col-lg-4">
							<div class="form-group">
								<label>Remark</label>
								<textarea class="form-control" name="remark" id="remark"><?php if(isset($_GET['id'])){echo $ftcallq->remark; } ?></textarea>
							</div>
						</div>
					</div>
				</fieldset>

				<br>

				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "upstrsbmt";} else{echo "strsbmt";}?>" id="strsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
