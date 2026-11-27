<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
	$_SESSION['UNQ']= date("Ymdhis");
	$random = $_SESSION['UNQ'];
?>

<?php
	$history="-1";
	if(isset($_POST['mtrlsbmt'])) // Add query
	{
		$resp_prsn_id = $_POST['resp_prsn_id'];
		$resp_prsn_code = $_POST['resp_prsn_code'];

		$mtrli = mysqli_query($con,"SELECT min_no FROM prj_mtrl_issue WHERE status = '1' ORDER BY id DESC ");
		$ftmi = mysqli_fetch_object($mtrli);
		if(isset($ftmi->min_no)){
			$min_no = $ftmi->min_no+1;
		}else{
			$min_no = '1';
		}
		
		
		$prj_id = $_POST['prj_id'];
		$sp_id = $_POST['sp_id'];
		$req_date = $_POST['req_date'];
		$vndr_nm = $_POST['vndr_nm'];
		$rcvd_by = $_POST['rcvd_by'];
		$godown = $_POST['godown'];
		$vhcl_no = $_POST['vhcl_no'];
		$drvr_nm = $_POST['drvr_nm'];
		$drvr_nmbr = $_POST['drvr_nmbr'];
		$created_on = date('Y-m-d H:i:s');

		$query = "INSERT INTO `prj_mtrl_issue` (`unique_id`, `resp_prsn_id`, `resp_prsn_code`, `min_no`, `prj_id`, `sp_id`, `req_date`, `vndr_nm`, `rcvd_by`, `godown`, `vhcl_no`, `drvr_nm`, `drvr_nmbr`, `created_on`, `status`) VALUES ('$random', '$resp_prsn_id', '$resp_prsn_code', '$min_no', '$prj_id', '$sp_id', '$req_date', '$vndr_nm', '$rcvd_by', '$godown', '$vhcl_no', '$drvr_nm', '$drvr_nmbr', '$created_on', '1')";

		$sql = mysqli_query($con , $query);

		if ($sql) {
			
			$reqnos = $_POST['req_no'];
			if(isset($_POST['choose_mat'])){
				$reqno = count($_POST['choose_mat']);
			for($i=0; $i < $reqno ; $i++) { 
		        $numat = $_POST['choose_mat'][$i];
		        $matid = $_POST["mat_id$numat"];
		        $stock_godown = $_POST["stock_godown$numat"];
				$reqd_qty = $_POST["reqd_qty$numat"];
				$issued_qty = $_POST["issued_qty$numat"];

				$new_query = "INSERT INTO `prj_mtrl_issue_details` (`unique_id`, `reqno`, `matid` , `stock_godown`, `reqd_qty`, `issued_qty`) VALUES ('$random', '$reqnos', '$matid' , '$stock_godown', '$reqd_qty', '$issued_qty')"; 

		    	$new_sql = mysqli_query($con, $new_query);
			}
		}
		}

		if ($sql) {
			$msg="Material Issued Successfully.";	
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
       
        <title><?php if(isset($_GET['id'])) { echo "Material Issue "; } else { echo "Material Issue Form :" ;} ?> Suryam Group</title>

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
		<!-- //Calendar -->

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
		
		<script>
			$(document).ready(function() { 
			  startclock ();
			})
		</script>
		<!--//Clock-->
	
		<script>
			$(document).ready(function () {
				$('#prj_id,#rcvd_by').selectize({
				    sortField: 'text'
				});
			});
		</script>

		<script>
		   $(function () {
		    $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
		  });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#prj_id").change(function() { 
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
		          $("#sp_id").html("NO RECORDS FOUND");
		        }
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#sp_id").change(function() { 
		      	var prj_id = $("#prj_id").val();
		        var sp_id = $(this).val();
		        if(sp_id != "") {
		          $.ajax({
		            url:"get_vendor_rqst.php",
		            data:{prid:prj_id,spid:sp_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#vndr_nm").html(resp);
		            }
		          });
		        } else {
		          $("#vndr_nm").html("NO RECORDS FOUND");
		        }
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      	$("#vndr_nm").change(function() { 
		      		var vndr_id = $(this).val();
		        	var prj_id = $("#prj_id").val();
		        	var sp_id = $("#sp_id").val();
			        if(vndr_id != "") {
			        	$.ajax({
			        		url:"get_request_no.php",
			            	data:{prid:prj_id,spid:sp_id,vndr:vndr_id},
			            	type:'POST',
			            	success:function(response) {
			              		var resp = $.trim(response);
			              		$("#req_no").html(resp);
			            	}
			          	});
			        }else {
			          $("#req_no").html("NO RECORDS FOUND");
			        }
		      	});
		    });
		</script>
<?php if(!isset($_GET['req_id'])){ ?>
		<script>
		    $(document).ready(function() {
		      $("#req_no").change(function() { 
		        var req_no = $(this).val();
		        if(req_no != "") {
		          $.ajax({
		           url:"get_req_mat.php", 
		            data:{req:req_no},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#isid").html(resp);
		            }
		          });
		        }
		      });
		    });
		</script>
	<?php } ?>

	<?php if(isset($_GET['req_id'])){ ?>
		<script>
		    $(document).ready(function() {
		      //$("#req_no").change(function() { 
		        var req_no = $("#req_no").val();
		        var godown = $("#godown").val();

		        if(req_no != "") {
		          $.ajax({
		           url:"get_req_mat.php",
		            data:{req:req_no,gdn_id:godown},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#isid").html(resp);
		            }
		          });
		        }
		      //});
		    });
		</script>
	<?php } ?>

		<script>
	        $(document).ready(function() {
	          	$("#req_no").change(function() { 
	            	var prj = $(this).val();
	            	if(prj != ''){
	              		$("#isid").show();
	              		$("#add_matrl").show();
	            	}
	            	else if(prj == ''){
	               		$("#isid").hide();
	               		$("#add_matrl").hide();
	            	}
	          	});
	        });
	    </script>

	    <script>
			$(document).ready(function(){
				$("#add_matrl").click(function() { 
					$("#prj_id").css("pointer-events","none");
					$("#add_matrl").hide();
					$("#show_all").show();
					$("#view_mtrl").html('');
					$("#isid").hide();
				});
			});
		</script>

		<script>
			$(document).on('click','#add_matrl',function(e) {
				var prdt = $("#isid").find('input').serialize();
	     		$.ajax({
	                url:"add_mat_temp.php",
	                data:prdt,
	                type:'POST',
	                success:function(e) {
	                	alert('Material Selected Successfully.');
	                }
	            });
			});
		</script>
		
    	<script>
  			$(document).ready(function(){
				$("#show_matrl").click(function(){
					var random = '<?php echo $random; ?>';
	            	$.ajax({
	                    url:"showmtrl.php",
	                    data:{r_id:random},
	                    type:'POST',
	                    success:function(response) {
	                      var resp = $.trim(response);
	                      $("#view_mtrl").html(resp);
	                    }
	                });
				});
  			});
  		</script>

  		<script>
			// Form Validation
			$(document).ready(function(){
				$("#mtrlsbmt").click(function(){
					//var min_no = $('#min_no').val();	
					var prj_id = $("#prj_id").val();
					var sp_id = $("#sp_id").val();
					var req_date = $("#req_date").val();
					var vndr_nm = $("#vndr_nm").val();
					var rcvd_by = $("#rcvd_by").val();
					var godown = $("#godown").val();
					var vhcl_no = $("#vhcl_no").val();
					var drvr_nm = $("#drvr_nm").val();
					//var req_no = $("#req_no").val();

					// Checking for Blank Fields.
					if( prj_id ==''){
					$('#prj_id').css("border","1px solid #D3D3D3")

					$('#prj_id').css("border","2px solid #ec1313");
					alert("Select Project");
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
					else if( req_date ==''){
					$('#prj_id,#sp_id').css("border","1px solid #D3D3D3");

					$('#req_date').css("border","2px solid #ec1313");
					alert("Select Request Date");
					$('#req_date').focus();
					return false;
					}
					else if( vndr_nm ==''){
					$('#prj_id,#sp_id,#req_date').css("border","1px solid #D3D3D3");

					$('#vndr_nm').css("border","2px solid #ec1313");
					alert("Select Vendor");
					$('#vndr_nm').focus();
					return false;
					}
					else if( rcvd_by ==''){
					$('#prj_id,#sp_id,#req_date,#vndr_nm').css("border","1px solid #D3D3D3");

					$('#rcvd_by').css("border","2px solid #ec1313");
					alert("Select Received By");
					$('#rcvd_by').focus();
					return false;
					}
					else if( godown ==''){
					$('#prj_id,#sp_id,#req_date,#vndr_nm,#rcvd_by').css("border","1px solid #D3D3D3");

					$('#godown').css("border","2px solid #ec1313");
					alert("Enter Godown");
					$('#godown').focus();
					return false;
					}
					else if( vhcl_no ==''){
					$('#prj_id,#sp_id,#req_date,#vndr_nm,#rcvd_by,#godown').css("border","1px solid #D3D3D3");

					$('#vhcl_no').css("border","2px solid #ec1313");
					alert("Enter Vehicle No");
					$('#vhcl_no').focus();
					return false;
					}
					else if( drvr_nm ==''){
					$('#prj_id,#sp_id,#req_date,#vndr_nm,#rcvd_by,#godown,#vhcl_no').css("border","1px solid #D3D3D3");

					$('#drvr_nm').css("border","2px solid #ec1313");
					alert("Enter Driver Name");
					$('#drvr_nm').focus();
					return false;
					}
					// else if( req_no ==''){
					// $('#min_no,#prj_id,#sp_id,#req_date,#vndr_nm,#rcvd_by,#godown,#vhcl_no,#drvr_nm').css("border","1px solid #D3D3D3");

					// $('#req_no').css("border","2px solid #ec1313");
					// alert("Select Req No");
					// $('#req_no').focus();
					// return false;
					// }
					else {
						return true;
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Material Issue Details :"; } else { echo "Materials Issue :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the materials issue form.</span>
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
			<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>Materials Issue Form:</b></h5></legend>
					
					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="resp_prsn">Responsible Person</label>
								<input type="text" name="resp_prsn" id="resp_prsn" readonly class="form-control" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>">
								<input type="hidden" name="resp_prsn_id" id="resp_prsn_id" readonly class="form-control" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>">
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<?php
									$empid = $_SESSION['ERP_SESS_ID'];
									$sltemp = mysqli_query($con,"SELECT emp_cre_id FROM hr_assign_department WHERE empname_id = $empid ");
									$ftchcd = mysqli_fetch_object($sltemp); 
								?>
								<label for="resp_prsn_code">Code</label>
								<input type="text" name="resp_prsn_code" id="resp_prsn_code" class="form-control" autocomplete="off" value="<?php echo $ftchcd->emp_cre_id; ?>" readonly>
							</div>
						</div>

						<!-- <div class="col-lg-3">
							<div class="form-group">
								<label for="min_no">MIN No</label>
								<input type="text" name="min_no" id="min_no" class="form-control" autocomplete="off">
							</div>
						</div> -->

						<div class="col-lg-3">
							<?php
								$reqid = $_GET['req_id'];
								$sel = "SELECT x.`req_no`, y.*,z.`id` as spi,z.`spname`,a.`id` as vnid,a.`vendor_name`, b.`id` as invid,b.`inventory_name` from `prj_material_rqst` x, `prj_project` y, `prj_subproject` z, `prj_vendor` a, `prj_inventory` b WHERE x.`id` = $reqid AND x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_id` = a.`id` AND x.`godown` = b.`id` AND  x.`status` = '1' ";
								$res = mysqli_query($con,$sel);
								$getunitor = mysqli_fetch_object($res);
							?>
							<div class="form-group">
								<label for="prj_id">Project Name</label>
								<select name="prj_id" id="prj_id" class="form-control" readonly>
									<?php
										echo '<option value="'. $getunitor->id. '">' . $getunitor->pname .'</option>';
									?>
								</select>
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="sp_id">Sub Project Name</label>
								<select name="sp_id" id="sp_id" class="form-control" readonly>
									<?php
										echo '<option value="'. $getunitor->spi. '">' . $getunitor->spname .'</option>';
									?>
								</select>
							</div>
						</div>
					</div>
					<div class="col-lg-12">

						<div class="col-lg-3">
							<div class="form-group">
								<label for="dtd">Dtd.</label>
								<div class='input-group date' id='datetimepicker1'>
									<input type="text" class="form-control" name="req_date" id="req_date" placeholder="Enter Date">
									<span class="input-group-addon">
				                        <span class="glyphicon glyphicon-calendar"></span>
				                    </span>
			                   	</div>
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="vndr_nm">Vendor Name</label>
								<select name="vndr_nm" id="vndr_nm" class="form-control" readonly>
									<?php
										echo '<option value="'. $getunitor->vnid. '">' . $getunitor->vendor_name .'</option>';
									?>
								</select>
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="rcvd_by">Recieved By</label>
								<select name="rcvd_by" id="rcvd_by" class="form-control">
									<option value="">Select Name</option>
									<?php
										$sel1 = "SELECT * from mstr_emp WHERE status = '1' ";
										$res1 = mysqli_query($con,$sel1);
										while($getunitor1 = mysqli_fetch_object($res1)){
											echo '<option value="'. $getunitor1->id. '">' . $getunitor1->fullname .'</option>';
										}
									?>
								</select>
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="godown">Godown</label>
								<select name="godown" id="godown" class="form-control" readonly>
									<?php
										echo '<option value="'. $getunitor->invid. '">' . $getunitor->inventory_name .'</option>';
									?>
								</select>
							</div>
						</div>
					</div>
					<div class="col-lg-12">

						<div class="col-lg-3">
							<div class="form-group">
								<label for="vhcl_no">Vehicle No</label>
								<input type="text" name="vhcl_no" id="vhcl_no" class="form-control" autocomplete="off">
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="drvr_nm">Driver Name</label>
								<input type="text" name="drvr_nm" id="drvr_nm" class="form-control" autocomplete="off">
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="drvr_nmbr">Driver Number</label>
								<input type="text" name="drvr_nmbr" id="drvr_nmbr" class="form-control" autocomplete="off">
							</div>
						</div>
					</div>

					<div class="col-lg-12" style="border:3px double #2e5f77;border-radius:  15px 50px;margin-top: 20px;">
						<div class="col-lg-3" style="margin-top: 10px;">
							<div class="form-group">
								<label for="req_no">Req No</label>
								<select name="req_no" id="req_no" class="form-control" readonly>
									<?php
										echo '<option value="'. $getunitor->req_no. '">' . $getunitor->req_no .'</option>';
									?>
								</select>
							</div>
						</div>

						<div class="col-lg-12 isid" id="isid">
							
						</div>
						
				        <button type="button" id="add_matrl" name="add_matrl" class="btn btn-primary btn-xs" style="display: none;float: right;margin-bottom: 15px;">ADD</button>
					</div>

					<div class="col-lg-12" style="margin-top: 20px;margin-bottom: 20px;">
						<div class="col-lg-4" id="show_all" style="display: none;">
							<button type="button" id="show_matrl" name="show_matrl" class="btn btn-info btn-xs">Show Material</button>
						</div>
					</div>

					<div class="col-lg-12" id="view_mtrl">
						
					</div>

				</fieldset>
				<input type="submit" name="mtrlsbmt" id="mtrlsbmt" value="SUBMIT" class="btn btn-success mr-2" style="float:right;"><br><br>                 
			</form>
		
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