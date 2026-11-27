<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
$history="-1";
if(isset($_POST['reqsbmt'])) // Add query
{
	
	$pmr_no = $_POST['pmr_no'];
	
	$date_req = date('Y-m-d H:i:s');
	$req_by = $_POST['req_by'];
	$vndr_id = $_POST['vndr_id'];
	$prj_id = $_POST['prj_id'];
	$sp_id = $_POST['sp_id'];
	//$bms = $_POST['bms'];
	$godown = $_POST['godown'];
	$vhcl_no = mysqli_real_escape_string($con,$_POST['vhcl_no']);
	$drvr_nm = mysqli_real_escape_string($con,$_POST['drvr_nm']);
	$drvr_no = mysqli_real_escape_string($con,$_POST['drvr_no']);
	$random = date("Ymdhis");
	$created_on = date('Y-m-d H:i:s');

	$query = "INSERT INTO `prj_mtrl_mrn`(`unique_id`, `rspn_by_id`, `pmr_no`, `date_req`, `prj_id`, `sp_id`, `vndr_id`, `godown_id`, `vhcl_no`, `drvr_nm`, `drvr_no`, `created_on`, `status`) VALUES ('$random','$req_by','$pmr_no','$date_req','$prj_id','$sp_id','$vndr_id','$godown','$vhcl_no','$drvr_nm','$drvr_no','$created_on','1')";

	$sql = mysqli_query($con , $query);

	if ($sql) {

		$choose_mat = count($_POST['choose_mat']);

		for($i=0; $i < $choose_mat ; $i++) { 

	        $mat_id = $_POST['mat_id'][$i];
	        $returned_qty = $_POST['returned_qty'][$i];
	        $received_qty = $_POST['received_qty'][$i];
			$short_qty = $_POST['short_qty'][$i];

			$new_query = "INSERT INTO `prj_mtrl_mrn_dtl` (`mat_id`, `returned_qty`, `received_qty` , `short_qty`, `unique_id`) VALUES ('$mat_id', '$returned_qty', '$received_qty' , '$short_qty', '$random')"; 
	    	$new_sql = mysqli_query($con, $new_query);
		}

	}

	if ($sql) {
		$msg="Material Receive Note Submitted Successfully.";
		$history="-2";
	}
}
?>

<?php
$history="-1";
if(isset($_POST['upreqsbmt'])) // Add query
{

	$delete1 = mysqli_query($con, "DELETE FROM `prj_mtrl_rtrn_gdwn_dtl` WHERE `unique_id` = '$_POST[unq_id]'");

	$pmr_no = $_GET['id'];
	$date_req = $_POST['date_req'];
	$req_by = $_POST['req_by'];
	$vndr_id = $_POST['vndr_id'];
	$prj_id = $_POST['prj_id'];
	$sp_id = $_POST['sp_id'];
	$bms = $_POST['bms'];
	$godown = $_POST['godown'];
	$vhcl_no = mysqli_real_escape_string($con,$_POST['vhcl_no']);
	$drvr_nm = mysqli_real_escape_string($con,$_POST['drvr_nm']);
	$drvr_no = mysqli_real_escape_string($con,$_POST['drvr_no']);
	$random = $_POST['unq_id'];
	$created_on = date('Y-m-d H:i:s');

	$query = "UPDATE `prj_mtrl_rtrn_gdwn` SET `unique_id`='$random',`rspn_by_id`='$req_by',`pmr_no`='$pmr_no',`date_req`='$date_req',`prj_id`='$prj_id',`sp_id`='$sp_id',`vndr_id`='$vndr_id',`godown_id`='$godown',`vhcl_no`='$vhcl_no',`drvr_nm`='$drvr_nm',`drvr_no`='$drvr_no',`bms`='$bms',`created_on`='$created_on',`status`='1' WHERE pmr_no = $pmr_no ";

	$sql = mysqli_query($con , $query);

	if ($sql) {

		$choose_mat = count($_POST['mat_id']);

		for($i=0; $i < $choose_mat ; $i++) { 

	        $mat_id = $_POST['mat_id'][$i];
	        $stock_qty = $_POST['stock_qty'][$i];
	        $returned_qty = $_POST['returned_qty'][$i];
			$balance_qty = $_POST['balance_qty'][$i];

			$new_query = "INSERT INTO `prj_mtrl_rtrn_gdwn_dtl` (`mat_id`, `stock_qty`, `returned_qty` , `balance_qty`, `unique_id`) VALUES ('$mat_id', '$stock_qty', '$returned_qty' , '$balance_qty', '$random')"; 
	    	$new_sql = mysqli_query($con, $new_query);
		}

	}

	if ($sql) {
		$msg="Material Retuned to Godown Updated Successfully.";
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
       
        <title><?php if(isset($_GET['id'])) { echo "Material Receive Note "; } else { echo "Material Receive Note Form :" ;} ?> Suryam Group</title>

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


		<!-- <script>
		    $(document).ready(function() {
		      $("#vndr_id").change(function() { 
		        var vndr_id = $(this).val();
		        if(vndr_id != "") {
		          $.ajax({
		            url:"get_matprj.php",
		            data:{vndrid:vndr_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#prj_id").html(resp);
		            }
		          });
		        } else {
		          $("#prj_id").html("<option value=''>------- Select --------</option>");
		        }
		      });
		    });
		</script> -->

		<script>
		    $(document).ready(function() {
		      $("#prj_id").change(function() { 
		      	//alert("HELLO");
		        var p_id = $(this).val();
		        if(p_id != "") {
		          $.ajax({
		            url:"getsp.php",
		            data:{prid:p_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#sp_id").html(resp);
		            }
		          });
		        } else {
		          $("#sp_id").html("<option value=''>------- Select --------</option>");
		        }
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      //$("#pmr_no").change(function() { 
		      	//alert("HELLO");
		        var pmr_no = $("#pmr_no").val();
		        if(pmr_no != "") {
		          $.ajax({
		            url:"get_mat_dtls1.php",
		            data:{pmr_id:pmr_no},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#isid").html(resp);
		            }
		          });
		        } else {
		          $("#isid").html("<option value=''>------- Select --------</option>");
		        }
		      //});
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#sp_id").change(function() { 
		        var p_id = $('#prj_id').val();
		        var spi = $('#sp_id').val();
		        if(p_id != "") {
		          $.ajax({
		            url:"getbm_pmr.php",
		            data:{prid:p_id,spd:spi},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#pmr_no").html(resp);
		            }
		          });
		        } else {
		          $("#pmr_no").html("<option value=''>------- Select --------</option>");
		        }
		      });
		    });
		</script>

		<script>
			$(document).ready(function () {
				$('#prj_id,#vndr_id,#rcvd_by,#godown').selectize({
				    sortField: 'text'
				});
			});
		</script>



		<script>
			// Form Validation
			$(document).ready(function(){
				$("#reqsbmt").click(function(){
					//var req_no = $('#req_no').val();	
					
					var prj_id = $("#prj_id").val();
					var sp_id = $("#sp_id").val();
					var vndr_id = $("#vndr_id").val();
					var godown = $("#godown").val();
					var vhcl_no = $("#vhcl_no").val();
					var drvr_nm = $("#drvr_nm").val();
					var drvr_no = $("#drvr_no").val();
					var pmr_no = $("#pmr_no").val();

					// Checking for Blank Fields.

					if( prj_id ==''){
					$('#prj_id').css("border","1px solid #D3D3D3");

					$('#prj_id').css("border","2px solid #ec1313");
					alert("Select Project Name");
					$('#prj_id').focus();
					return false;
					}
					else if( sp_id ==''){
					$('#prj_id').css("border","1px solid #D3D3D3");

					$('#sp_id').css("border","2px solid #ec1313");
					alert("Select Sub Project");
					$('#sp_id').focus();
					return false;
					}
					else if( vndr_id ==''){
					$('#prj_id,#sp_id').css("border","1px solid #D3D3D3")

					$('#vndr_id').css("border","2px solid #ec1313");
					alert("Select Vendor");
					$('#vndr_id').focus();
					return false;
					}
					else if( godown ==''){
					$('#prj_id,#sp_id,#vndr_id').css("border","1px solid #D3D3D3");

					$('#godown').css("border","2px solid #ec1313");
					alert("Select Godown");
					$('#godown').focus();
					return false;
					}
					else if( vhcl_no ==''){
					$('#prj_id,#sp_id,#vndr_id,#godown').css("border","1px solid #D3D3D3");

					$('#vhcl_no').css("border","2px solid #ec1313");
					alert("Enter Vehicle No");
					$('#vhcl_no').focus();
					return false;
					}
					else if( drvr_nm ==''){
					$('#prj_id,#sp_id,#vndr_id,#godown,#vhcl_no').css("border","1px solid #D3D3D3");

					$('#drvr_nm').css("border","2px solid #ec1313");
					alert("Enter Driver Name");
					$('#drvr_nm').focus();
					return false;
					}
					else if( drvr_no ==''){
					$('#prj_id,#sp_id,#vndr_id,#godown,#vhcl_no,#drvr_nm').css("border","1px solid #D3D3D3");

					$('#drvr_no').css("border","2px solid #ec1313");
					alert("Enter Driver No");
					$('#drvr_no').focus();
					return false;
					}
					
					else if( pmr_no ==''){
					$('#prj_id,#sp_id,#vndr_id,#godown,#vhcl_no,#drvr_nm,#drvr_no').css("border","1px solid #D3D3D3");

					$('#pmr_no').css("border","2px solid #ec1313");
					alert("Select PMR No");
					$('#pmr_no').focus();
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
		    $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Material Receive Note Details :"; } else { echo "Materials Receive Note :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the material receive note form.</span>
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
                    <legend><h5><b>Material Receive Note Form:</b></h5></legend>

                    <?php
                    if(isset($_GET['rtrn_id'])){
						$pm_id = $_GET['rtrn_id'];
						$qr1 = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`pname`,a.`spname`, z.`id` as prji, a.`id` as spi, b.`vendor_name`, b.`id` as vnid, c.`inventory_name`,d.`sub_bms` FROM `prj_mtrl_rtrn_gdwn` x, `mstr_emp` y, `prj_project` z, `prj_subproject` a, `prj_vendor` b, `prj_inventory` c, `prj_sub_bms` d WHERE x.`id` = $pm_id AND x.`rspn_by_id` = y.`id` AND x.`prj_id` = z.`id` AND x.`sp_id` = a.`id` AND x.`vndr_id` = b.`id` AND x.`godown_id` = c.`id` AND x.`bms` = d.`id` ");
						$ftc1 = mysqli_fetch_object($qr1); 
					}
					?>

					<?php if(isset($_GET['rtrn_id'])){ ?>
						<input type="hidden" name="unq_id" value="<?php echo $ftc1->unique_id; ?>">
					<?php } ?>
					
					<div class="col-lg-12">
						<div class="col-lg-2">
							<div class="form-group">
								<label for="rspn_by">Responsible Person</label>
								
								<input type="text" name="rspn_by" id="rspn_by" readonly class="form-control" value="<?php if(!(isset($_GET['rtrn_id']))){ echo $_SESSION['ERP_SESS_FULLNAME']; }else{ echo $ftc1->fullname; } ?>">

								<input type="hidden" name="req_by" id="req_by" readonly class="form-control" value="<?php if(!(isset($_GET['rtrn_id']))){ echo $_SESSION['ERP_SESS_ID']; }else{ echo $ftc1->rspn_by_id; } ?>">
							</div>
						</div>
						<!-- <div class="col-lg-2">
							<div class="form-group">
								<label for="pmr_no">PMR No</label>
								<input type="text" name="pmr_no" id="pmr_no" readonly class="form-control">
							</div>
						</div> -->
						<div class="col-lg-2">
							<div class="form-group">
								<label for="date_req">Date</label>
								<input type="text" class="form-control" name="date_req" id="date_req" placeholder="Enter Date" value="<?php if(!(isset($_GET['rtrn_id']))){ echo date('Y-m-d'); }else{ echo $ftc1->date_req; } ?>" readonly>
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="prj_id">Project Name</label>
								<select name="prj_id" id="prj_id" class="form-control">
									<?php
										echo '<option value="'. $ftc1->prji. '">' . $ftc1->pname .'</option>';
									?>
									
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="sp_id">Sub Project Name</label>
								<select name="sp_id" id="sp_id" class="form-control" readonly>
									<?php
										echo '<option value="'. $ftc1->spi. '">' . $ftc1->spname .'</option>';
									?>
								</select>
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="vndr_id">Vendor Name</label>
								<select name="vndr_id" id="vndr_id" class="form-control">
									<?php
										echo '<option value="'. $ftc1->vnid. '">' . $ftc1->vendor_name .'</option>';
									?>
								</select>
							</div>
						</div>
					</div>
					<div class="col-lg-12">	

						<div class="col-lg-3">
							<div class="form-group">
								<label for="godown">Godown</label>
								<select name="godown" id="godown" class="form-control">
									<?php
										echo '<option value="'. $ftc1->godown_id. '">' . $ftc1->inventory_name .'</option>';
									?>
								</select>
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="vhcl_no">Vehicle No</label>
								<input type="text" name="vhcl_no" id="vhcl_no" class="form-control" value="<?php if((isset($_GET['rtrn_id']))){ echo $ftc1->vhcl_no; } ?>">
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="drvr_nm">Driver Name</label>
								<input type="text" name="drvr_nm" id="drvr_nm" class="form-control" value="<?php if((isset($_GET['rtrn_id']))){ echo $ftc1->drvr_nm; } ?>">
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="drvr_no">Driver No</label>
								<input type="text" name="drvr_no" id="drvr_no" class="form-control" value="<?php if((isset($_GET['rtrn_id']))){ echo $ftc1->drvr_no; } ?>">
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="pmr_no">PMR No</label>
								<select name="pmr_no" id="pmr_no" class="form-control" readonly>
									<?php
										echo '<option value="'. $ftc1->pmr_no. '">' . $ftc1->pmr_no .'</option>';
									?>
								</select>
							</div>
						</div>
					</div>

				</fieldset><br>

				<fieldset id="isid">
					<div class="isid" id="isid">
						
					</div>
				</fieldset><br>

				<!-- <fieldset>
					<div class="col-lg-4">
						<legend><h5>Materials Per Unit Site:</h5></legend>
						<div class="form-group">
							<label for="site_name">Site Name</label>
							<select name="site_name" id="site_name" class="form-control">
								<option value="">----Select----</option>
							</select>
						</div>
					</div>
				</fieldset> -->
				
				<fieldset id="deid">
					<!-- // Code will bind from getname.php-->
				</fieldset>
				
				
				<br>


				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "upreqsbmt";} else{echo "reqsbmt";}?>" id="reqsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
