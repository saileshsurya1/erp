<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
	$_SESSION['UNIQUE'] = date("Ymdhis");
?>

<?php

$history="-1";
if(isset($_POST['reqsbmt'])) // Add query
{
	$reqn = mysqli_query($con,"SELECT smrn_no FROM prj_mtrl_rtrn_splr WHERE status = '1' ORDER BY id DESC LIMIT 1 ");
	$count = mysqli_num_rows($reqn);
    if($count >= 1) {
		$ftcr = mysqli_fetch_object($reqn);
		$smrn_no = $ftcr->smrn_no+1;
	}else{
		$smrn_no = 1;
	}
	
	$random = date("Ymdhis");
	$suplr_id = $_POST['suplr_id'];
	$no_bags = mysqli_real_escape_string($con,$_POST['no_bags']);
	$trns_id = $_POST['trns_id'];
	$mode = $_POST['mode'];
	$gdwn_id = $_POST['gdwn_id'];
	$vhcl = mysqli_real_escape_string($con,$_POST['vhcl']);
	$cnsgn_no = mysqli_real_escape_string($con,$_POST['cnsgn_no']);
	$dsptch_frm = mysqli_real_escape_string($con,$_POST['dsptch_frm']);
	$req_date = $_POST['req_date'];
	$dsptch_frm_cntct = $_POST['dsptch_frm_cntct'];
	$dsptch_to = mysqli_real_escape_string($con,$_POST['dsptch_to']);
	$arrvl_date = $_POST['arrvl_date'];
	$dsptch_to_cntct = $_POST['dsptch_to_cntct'];
	$frght_amnt = $_POST['frght_amnt'];
	$frght_type = $_POST['frght_type'];
	$advnc_amnt = $_POST['advnc_amnt'];
	$final_amnt = $_POST['final_amnt'];
	$arrvl_last_date = $_POST['arrvl_last_date'];
	$trns_status = mysqli_real_escape_string($con,$_POST['trns_status']);
	$created_on = date('Y-m-d H:i:s');
	$created_by = $_SESSION['ERP_SESS_ID'];

	$query = "INSERT INTO `prj_mtrl_rtrn_splr`(`smrn_no`, `unique_id`, `suplr_id`, `no_bags`, `trns_id`, `mode`, `gdwn_id`, `vhcl`, `cnsgn_no`, `dsptch_frm`, `req_date`, `dsptch_frm_cntct`, `dsptch_to`, `arrvl_date`, `dsptch_to_cntct`, `frght_amnt`, `frght_type`, `advnc_amnt`, `final_amnt`, `arrvl_last_date`, `trns_status`, `arvl_flag`, `created_on`, `status`, `created_by`) VALUES ('$smrn_no','$random','$suplr_id','$no_bags','$trns_id','$mode','$gdwn_id','$vhcl','$cnsgn_no','$dsptch_frm','$req_date','$dsptch_frm_cntct','$dsptch_to','$arrvl_date','$dsptch_to_cntct','$frght_amnt','$frght_type','$advnc_amnt','$final_amnt','$arrvl_last_date','$trns_status','0','$created_on','1','$created_by')";

	$sql = mysqli_query($con , $query);

	if ($sql) {

		$invc = count($_POST['invc_no']);

		for($i=0; $i < $invc ; $i++) { 

			$invc_no = mysqli_real_escape_string($con,$_POST['invc_no'][$i]);
	        $material_name = $_POST['material_name'][$i];
	        $uom = $_POST['uom'][$i];
	        $invc_qty = $_POST['invc_qty'][$i];
			$rtrn_qty = $_POST['rtrn_qty'][$i];

			$new_query = "INSERT INTO `prj_suplr_rtrn_dtls`(`unique_id`, `invc_no`, `material_name`, `uom`, `invc_qty`, `rtrn_qty`) VALUES ('$random','$invc_no','$material_name','$uom','$invc_qty','$rtrn_qty')"; 
	    	$new_sql = mysqli_query($con, $new_query);

	    	$new_sql_del = mysqli_query($con, "DELETE FROM `prj_suplr_mat_temp`");
		}

	}

	if ($sql) {
		$msg="Material Retuned to Supplier Successfully.";
		$history="-2";
	}
}
?>

<?php
$history="-1";
if(isset($_POST['upreqsbmt'])) // Add query
{

	$smrn_no = $_GET['id'];
	$random = $_POST['unq_id'];
	$suplr_id = $_POST['suplr_id'];
	$no_bags = mysqli_real_escape_string($con,$_POST['no_bags']);
	$trns_id = $_POST['trns_id'];
	$mode = $_POST['mode'];
	$gdwn_id = $_POST['gdwn_id'];
	$vhcl = mysqli_real_escape_string($con,$_POST['vhcl']);
	$cnsgn_no = mysqli_real_escape_string($con,$_POST['cnsgn_no']);
	$dsptch_frm = mysqli_real_escape_string($con,$_POST['dsptch_frm']);
	$req_date = $_POST['req_date'];
	$dsptch_frm_cntct = $_POST['dsptch_frm_cntct'];
	$dsptch_to = mysqli_real_escape_string($con,$_POST['dsptch_to']);
	$arrvl_date = $_POST['arrvl_date'];
	$dsptch_to_cntct = $_POST['dsptch_to_cntct'];
	$frght_amnt = $_POST['frght_amnt'];
	$frght_type = $_POST['frght_type'];
	$advnc_amnt = $_POST['advnc_amnt'];
	$final_amnt = $_POST['final_amnt'];
	$arrvl_last_date = $_POST['arrvl_last_date'];
	$arvl_flag = $_POST['arvl_flag'];
	$trns_status = mysqli_real_escape_string($con,$_POST['trns_status']);
	$created_on = date('Y-m-d H:i:s');
	$updated_by = $_SESSION['ERP_SESS_ID'];

	$query = "UPDATE `prj_mtrl_rtrn_splr` SET `smrn_no`='$smrn_no',`unique_id`='$random',`suplr_id`='$suplr_id',`no_bags`='$no_bags',`trns_id`='$trns_id',`mode`='$mode',`gdwn_id`='$gdwn_id',`vhcl`='$vhcl',`cnsgn_no`='$cnsgn_no',`dsptch_frm`='$dsptch_frm',`req_date`='$req_date',`dsptch_frm_cntct`='$dsptch_frm_cntct',`dsptch_to`='$dsptch_to',`arrvl_date`='$arrvl_date',`dsptch_to_cntct`='$dsptch_to_cntct',`frght_amnt`='$frght_amnt',`frght_type`='$frght_type',`advnc_amnt`='$advnc_amnt',`final_amnt`='$final_amnt',`arrvl_last_date`='$arrvl_last_date',`trns_status`='$trns_status',`arvl_flag`='$arvl_flag',`created_on`='$created_on',`status`='1',`updated_by`='$updated_by' WHERE smrn_no = '$smrn_no' ";

	$sql = mysqli_query($con , $query);

	if ($sql) {

		$delete1 = mysqli_query($con, "DELETE FROM `prj_suplr_rtrn_dtls` WHERE `unique_id` = '$_POST[unq_id]'");

		$invc = count($_POST['mat_id']);

		for($i=0; $i < $invc ; $i++) { 

			$invc_no = mysqli_real_escape_string($con,$_POST['invc_no'][$i]);
	        $material_name = $_POST['mat_id'][$i];
	        $uom = $_POST['uom'][$i];
	        $invc_qty = $_POST['inv_qty'][$i];
			$rtrn_qty = $_POST['returned_qty'][$i];

			$new_query = "INSERT INTO `prj_suplr_rtrn_dtls`(`unique_id`, `invc_no`, `material_name`, `uom`, `invc_qty`, `rtrn_qty`) VALUES ('$random','$invc_no','$material_name','$uom','$invc_qty','$rtrn_qty')"; 
	    	$new_sql = mysqli_query($con, $new_query);
		}

	}

	if ($sql) {
		$msg="Material Retuned to Supplier Updated Successfully.";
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
       
        <title><?php if(isset($_GET['id'])) { echo "Material Return to Supplier "; } else { echo "Material Return to Supplier Form :" ;} ?> Suryam Group</title>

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
		      $("#suplr_id").change(function() { 
		        var suplr_id = $(this).val();
		        if(suplr_id != "") {
		          $.ajax({
		            url:"get_invc.php",
		            data:{spl_id:suplr_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#inv_no").html(resp);
		            }
		          });
		        } else {
		          $("#inv_no").html("<option value=''>------- Select --------</option>");
		        }
		      });
		    });
		</script>

		<?php if(isset($_GET['id'])){ ?>

			<script>
			    $(document).ready(function() {
			      //$("#suplr_id").change(function() { 
			        var suplr_id = $("#suplr_id").val();
			        if(suplr_id != "") {
			          $.ajax({
			            url:"get_invc.php",
			            data:{spl_id:suplr_id},
			            type:'POST',
			            success:function(response) {
			              var resp = $.trim(response);
			              $("#inv_no").html(resp);
			            }
			          });
			        } else {
			          $("#inv_no").html("<option value=''>------- Select --------</option>");
			        }
			      //});
			    });
			</script>

		<?php } ?>

		<?php if(!isset($_GET['id'])){ ?>

		<script>
		    $(document).ready(function() {
		      $("#inv_no").change(function() { 
		        var invc = $(this).val();
		        var unq = $("#unq_id").val();
		        if(invc != "") {
		          $.ajax({
		            url:"get_suplr_mat.php",
		            data:{in_no:invc,unqid:unq},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#isid").html(resp);
		            }
		          });
		        } else {
		          $("#isid").html("No Material Details Found");
		        }
		      });
		    });
		</script>
	<?php } ?>

	<?php if(isset($_GET['id'])){ ?>
		<script>
		    $(document).ready(function() {
		      $("#inv_no").change(function() { 
		        var invc = $(this).val();
		        var unq = $("#unq_id").val();
		        var gtide = '<?php echo $_GET["id"] ?>';
		        if(invc != "") {
		          $.ajax({
		            url:"get_suplr_mat.php",
		            data:{in_no:invc,gtid:gtide,unqid:unq},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#isid").html(resp);
		            }
		          });
		        } else {
		          $("#isid").html("No Material Details Found");
		        }
		      });
		    });
		</script>
	<?php } ?>

		<?php if(isset($_GET['id'])){ ?>
			<script type="text/javascript">
				$(document).ready(function(){
					$("#inv_no").change(function(){
						$("#isid1").css('margin-top','200px');
					});
				});
			</script>
		<?php } ?>

		<script>
			$(document).ready(function () {
				$('#suplr_id,#trns_id,#gdwn_id').selectize({
				    sortField: 'text'
				});
			});
		</script>

		<script>
			// Form Validation
			$(document).ready(function(){
				$("#reqsbmt").click(function(){
					//var req_no = $('#req_no').val();	
					
					var suplr_id = $("#suplr_id").val();
					var invc_no = $("#inv_no").val();
					var no_bags = $("#no_bags").val();
					var trns_id = $("#trns_id").val();
					var mode = $("#mode").val();
					var gdwn_id = $("#gdwn_id").val();
					var vhcl = $("#vhcl").val();
					var cnsgn_no = $("#cnsgn_no").val();
					var dsptch_frm = $("#dsptch_frm").val();
					var req_date = $("#req_date").val();
					var dsptch_frm_cntct = $("#dsptch_frm_cntct").val();
					var dsptch_to = $("#dsptch_to").val();
					var arrvl_date = $("#arrvl_date").val();
					var dsptch_to_cntct = $("#dsptch_to_cntct").val();
					var frght_amnt = $("#frght_amnt").val();
					var frght_type = $("#frght_type").val();
					var advnc_amnt = $("#advnc_amnt").val();

					// Checking for Blank Fields.

					if(suplr_id ==''){
						$('#suplr_id').css("border","1px solid #D3D3D3");

						$('#suplr_id').css("border","2px solid #ec1313");
						alert("Select Supplier Name");
						$('#suplr_id').focus();
						return false;
					}

					else if((invc_no == '') && !isset($_GET['id'])){
						$('#suplr_id').css("border","1px solid #D3D3D3");

						$("#inv_no").css("border","2px solid #ec1313");
						alert("Select Invoice No");
						$("#inv_no").focus();
						return false;
					}

					else if(no_bags ==''){
						$('#suplr_id,#inv_no').css("border","1px solid #D3D3D3");

						$("#no_bags").css("border","2px solid #ec1313");
						alert("Enter No of Bags");
						$("#no_bags").focus();
						return false;
					}

					else if(trns_id ==''){
						$('#suplr_id,#inv_no,#no_bags').css("border","1px solid #D3D3D3");

						$("#trns_id").css("border","2px solid #ec1313");
						alert("Select Transporter Name");
						$("#trns_id").focus();
						return false;
					}

					else if(mode ==''){
						$('#suplr_id,#inv_no,#no_bags,#trns_id').css("border","1px solid #D3D3D3");

						$("#mode").css("border","2px solid #ec1313");
						alert("Select Mode");
						$("#mode").focus();
						return false;
					}

					else if(gdwn_id ==''){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode').css("border","1px solid #D3D3D3");

						$("#gdwn_id").css("border","2px solid #ec1313");
						alert("Select Godown");
						$("#gdwn_id").focus();
						return false;
					}

					else if(vhcl ==''){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode,#gdwn_id').css("border","1px solid #D3D3D3");

						$("#vhcl").css("border","2px solid #ec1313");
						alert("Enter Vehicle No");
						$("#vhcl").focus();
						return false;
					}

					else if(cnsgn_no ==''){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode,#gdwn_id,#vhcl').css("border","1px solid #D3D3D3");

						$("#cnsgn_no").css("border","2px solid #ec1313");
						alert("Enter Consignment No");
						$("#cnsgn_no").focus();
						return false;
					}

					else if(dsptch_frm ==''){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode,#gdwn_id,#vhcl,#cnsgn_no').css("border","1px solid #D3D3D3");

						$("#dsptch_frm").css("border","2px solid #ec1313");
						alert("Enter Dispatch From");
						$("#dsptch_frm").focus();
						return false;
					}

					else if(req_date ==''){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode,#gdwn_id,#vhcl,#cnsgn_no,#dsptch_frm').css("border","1px solid #D3D3D3");

						$("#req_date").css("border","2px solid #ec1313");
						alert("Enter Dispatch From Date");
						$("#req_date").focus();
						return false;
					}

					else if(dsptch_frm_cntct ==''){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode,#gdwn_id,#vhcl,#cnsgn_no,#dsptch_frm,#req_date').css("border","1px solid #D3D3D3");

						$("#dsptch_frm_cntct").css("border","2px solid #ec1313");
						alert("Enter Contact No");
						$("#dsptch_frm_cntct").focus();
						return false;
					}

					else if(dsptch_frm_cntct.length != 10){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode,#gdwn_id,#vhcl,#cnsgn_no,#dsptch_frm,#req_date').css("border","1px solid #D3D3D3");
						$('#dsptch_frm_cntct').css("border","2px solid #ec1313");
						alert("Phone Number should be 10 digit");
						$('#dsptch_frm_cntct').focus();
						return false;
					}

					else if(dsptch_to == ''){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode,#gdwn_id,#vhcl,#cnsgn_no,#dsptch_frm,#req_date,#dsptch_frm_cntct').css("border","1px solid #D3D3D3");
						$('#dsptch_to').css("border","2px solid #ec1313");
						alert("Enter Dispatch To");
						$('#dsptch_to').focus();
						return false;
					}

					else if(arrvl_date == ''){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode,#gdwn_id,#vhcl,#cnsgn_no,#dsptch_frm,#req_date,#dsptch_frm_cntct,#dsptch_to').css("border","1px solid #D3D3D3");
						$('#arrvl_date').css("border","2px solid #ec1313");
						alert("Enter Arrival Date");
						$('#arrvl_date').focus();
						return false;
					}

					else if(dsptch_to_cntct == ''){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode,#gdwn_id,#vhcl,#cnsgn_no,#dsptch_frm,#req_date,#dsptch_frm_cntct,#dsptch_to,#arrvl_date').css("border","1px solid #D3D3D3");
						$('#dsptch_to_cntct').css("border","2px solid #ec1313");
						alert("Enter Dispatch Contact No");
						$('#dsptch_to_cntct').focus();
						return false;
					}

					else if(dsptch_to_cntct.length != 10){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode,#gdwn_id,#vhcl,#cnsgn_no,#dsptch_frm,#req_date,#dsptch_frm_cntct,#dsptch_to,#arrvl_date').css("border","1px solid #D3D3D3");
						$('#dsptch_to_cntct').css("border","2px solid #ec1313");
						alert("Phone Number should be 10 digit");
						$('#dsptch_to_cntct').focus();
						return false;
					}

					else if(frght_amnt == ''){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode,#gdwn_id,#vhcl,#cnsgn_no,#dsptch_frm,#req_date,#dsptch_frm_cntct,#dsptch_to,#arrvl_date,#dsptch_to_cntct').css("border","1px solid #D3D3D3");
						$('#frght_amnt').css("border","2px solid #ec1313");
						alert("Enter Freight Amount");
						$('#frght_amnt').focus();
						return false;
					}

					else if(frght_type == ''){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode,#gdwn_id,#vhcl,#cnsgn_no,#dsptch_frm,#req_date,#dsptch_frm_cntct,#dsptch_to,#arrvl_date,#dsptch_to_cntct,#frght_amnt').css("border","1px solid #D3D3D3");
						$('#frght_type').css("border","2px solid #ec1313");
						alert("Select Freight Type");
						$('#frght_type').focus();
						return false;
					}

					else if((advnc_amnt == '') && (frght_type == 'To Pay') ){
						$('#suplr_id,#inv_no,#no_bags,#trns_id,#mode,#gdwn_id,#vhcl,#cnsgn_no,#dsptch_frm,#req_date,#dsptch_frm_cntct,#dsptch_to,#arrvl_date,#dsptch_to_cntct,#frght_amnt,#frght_type').css("border","1px solid #D3D3D3");
						$('#advnc_amnt').css("border","2px solid #ec1313");
						alert("Enter Advance Amount");
						$('#advnc_amnt').focus();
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
		    $('#datetimepicker1,#datetimepicker2,#datetimepicker3').datetimepicker({format:'YYYY-MM-DD'});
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
                        <h4 class="page-header">
                        	<?php 
                        		if(isset($_GET['id'])) { echo "Update Material Return to Supplier Details :"; } else { echo "Materials Return to Supplier :" ;} 
                        	?>
                        </h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the materials return form.</span>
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
                    <legend><h5><b>Materials Return to Supplier Form:</b></h5></legend>

                    <?php
                    if(isset($_GET['id'])){
						$pm_id = $_GET['id'];
						$qr1 = mysqli_query($con,"SELECT x.*,DATE(x.`created_on`) as crt, y.`supplier_name`, z.`transport_name`, a.`inventory_name` FROM `prj_mtrl_rtrn_splr` x, `prj_supplier` y, `prj_transport` z, `prj_inventory` a WHERE x.`smrn_no` = $pm_id AND x.`suplr_id` = y.`id` AND x.`trns_id` = z.`id` AND x.`gdwn_id` = a.`id` ");
						$ftc1 = mysqli_fetch_object($qr1); 
					}
					?>

					
					
					<div class="col-lg-12">
						
						<div class="col-lg-3">
							<div class="form-group">
								<label for="date_req">Date</label>
								<input type="text" class="form-control" name="date_req" id="date_req" placeholder="Enter Date" value="<?php if(!(isset($_GET['id']))){ echo date('Y-m-d'); }else{ echo $ftc1->crt; } ?>" readonly>
							</div>
						</div>

						<div class="col-lg-4">
							<?php
								$selpr = "SELECT * from prj_supplier WHERE status = '1' ";
								$respr = mysqli_query($con,$selpr); 
							?>
							<div class="form-group">
								<label for="suplr_id">Supplier</label>
								<select name="suplr_id" id="suplr_id" class="form-control">
									<?php
										if(isset($_GET['id'])){ 
											echo "<option value='". $ftc1->suplr_id."'>" . $ftc1->supplier_name."</option>";
										}
									?>
									<option value="">Select Supplier Name</option>
									<?php
										while($getpr = mysqli_fetch_object($respr)){
											echo '<option value="'. $getpr->id. '">' . $getpr->supplier_name .'</option>';
										}
									?>
								</select>
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="invc_no">Invoice No</label>
								<select name="inv_no" id="inv_no" class="form-control">
									<?php
										if(isset($_GET['id'])){ 
											echo "<option value='". $ftc1->sp_id."'>" . $ftc1->spname."</option>";
										}
									?>
									<option value="">--------------------</option>
								</select>
							</div>
						</div>
					</div>
				</fieldset>

				<?php if(isset($_GET['id'])){ ?>
					<input type="hidden" name="unq_id" id="unq_id" value="<?php echo $ftc1->unique_id; ?>">
				<?php } ?>
				<?php if(!isset($_GET['id'])){ ?>
					<input type="hidden" name="unq_id" id="unq_id" value="<?php echo $_SESSION['UNIQUE']; ?>">
				<?php } ?>

				<fieldset style="margin-top: 25px;">

					<div class="isid" id="isid">
						
					</div>
					<input type="button" name="addMat" id="addMat" style="float: right;display: none;font-weight: bolder;" class="btn btn-primary mr-2" value="ADD">
					<?php
						if(isset($_GET['id'])){
					?>
					<script type="text/javascript">
						function getedtdtls2()
							{
								if (document.getElementById('unq_id') != null) {
							    	var unqidd = document.getElementById('unq_id').value;
							    }
								//alert(unqidd);
								$('#isid1').load('get_refresh.php?unq='+unqidd).fadeIn('fast');
							}
					</script>
					<div class="isid1" id="isid1">
						<input type="button" name="refresh" id="refresh" style="float: right;margin-top: 10px;font-weight: bolder;" class="btn btn-warning mr-2" value="REFRESH">
						<input type="hidden" name="drct" id="drct" value="<?php echo 'Direct'; ?>">
							<div class="col-lg-12" style="border:3px double cadetblue;margin-top: 10px;">
							  <legend><h5><b>Material Details:</b></h5></legend>
								<table class="table table-bordered table-hover">
							        <thead>
							          	<tr>
							               <th>Sl. No</th>
							               <th>
							                
							                Materials
							                <input type="hidden" name="unq" id="unq" value="<?php echo $ftc1->unique_id; ?>">
							                
							              </th>
							              <th>Invoice No</th>
							               <th>UOM</th>
							               <th>Inv Qty</th>
							               <th>Return Qty</th>
							               <th>Operation</th>
							            </tr>
							        </thead>

							        <?php   
							          
							          	$sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name`,y.`id` as mtid FROM `prj_suplr_rtrn_dtls` x, `prj_material` y WHERE x.`unique_id` = '$ftc1->unique_id' AND x.`material_name` = y.`id` ");
							          	$i = 1;

							          	while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
							        ?>
							   
							            <tbody>
							              <tr>
							                <td><?php echo $i; ?></td>
							                <td>
							                  
							                  <?php echo $fetchs->material_name; ?>
							                	<input type="hidden" name="mat_id[]" id="mat_id" class="form-control" value="<?php echo $fetchs->mtid; ?>">
							                </td>
							                <td>
							                	<input type="text" name="invc_no[]" id="invc_no" value="<?php echo $fetchs->invc_no; ?>" class="form-control" readonly>
							                </td>
							                <td>
							                  <?php echo $fetchs->uom; ?>
							                  <input type="hidden" name="uom[]" id="uom" value="<?php echo $fetchs->uom; ?>">
							                </td>
							                <td>
							                	<input type="text" name="inv_qty[]" id="inv_qty<?php echo $i; ?>" class="form-control" readonly value="<?php echo $fetchs->invc_qty; ?>">
							                </td>
							                <td><input type="text" name="returned_qty[]" id="returned_qty<?php echo $i; ?>" class="form-control rtrn" value="<?php echo $fetchs->rtrn_qty; ?>" readonly></td>
							                <td align="center">
							                	<a href="javascript:rcDelete('<?php echo $fetchs->id; ?>','<?php echo $ftc1->unique_id; ?>')" >
													<i class="fa fa-trash" aria-hidden="true" style="color:orange;"></i>
												</a>
							                </td>
							              </tr>
							            </tbody>

							            <script type="text/javascript">
							            	function rcDelete(rcid,unq)
											{
												$('#isid1').load('get_delete.php?rcid='+rcid).fadeIn('fast');
											}
							            </script>

							            <script>
							              $('#choose_mat<?php echo $i; ?>').click(function(){ 
							                if ($("#choose_mat<?php echo $i; ?>").is(":checked")) {
							                  $('#returned_qty<?php echo $i; ?>').removeAttr('readonly');
							                }else{
							                  $('#returned_qty<?php echo $i; ?>').attr('readonly', 'readonly');
							                }
							              });
							            </script>

							            <script>
							              $("#returned_qty<?php echo $i; ?>").keyup(function(){
							                var rtrnq = parseInt($(this).val());
							                var invq = parseInt($("#inv_qty<?php echo $i; ?>").val());

							                if(rtrnq > invq){
							                  alert("Return Qty should not be greater than Invoice Qty");
							                }
							              });
							            </script>


							        <?php
							          $i++; 
							          } 
							        ?>
							        
							    </table>
							</div>
						
					</div>
					<?php	} 
						?>

					<script>
					    $(document).ready(function() {
					      	$("#refresh").click(function() { 
					        	var unq = $("#unq").val();
					        	if(unq != "") {
					          		$.ajax({
					           			url:"get_refresh.php",
					            		data:{unqd:unq},
					            		type:'POST',
					            		success:function(response) {
						              		var resp = $.trim(response);
						              		$("#isid1").html(resp);
						            	}
					          		});
					        	} else {
					          		$("#isid1").html("<p>NO RECORDS FOUND</p>");
					        	}
					      	});
					    });
					</script>
					
				</fieldset>

				<?php if(!isset($_GET['id'])){ ?>
					<div class="col-lg-12" id="vw_mat" style="margin-top: 20px;">
						<div class="col-lg-4">
							<input type="button" class="btn btn-warning" name="vw_dtls" id="vw_dtls" style="display: none;" value="VIEW DETAILS">
						</div>
					</div>

					<div class="col-lg-12" id="view_all" style="margin-top: 15px;">
						
					</div>
				<?php } ?>

				<div class="col-lg-12" style="margin-top: 20px;">
					<div class="col-lg-2">
						<div class="form-group">
							<label>No of Bags</label>
							<input type="text" name="no_bags" id="no_bags" class="form-control" placeholder="Enter no of bags" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->no_bags;} ?>">
						</div>
					</div>

					<div class="col-lg-3">
						<?php
							$seltrns = "SELECT * from prj_transport WHERE status = '1' ";
							$restrns = mysqli_query($con,$seltrns);
						?>
						<div class="form-group">
							<label for="trns_id">Transporter</label>
							<select name="trns_id" id="trns_id" class="form-control">
								<?php
									if(isset($_GET['id'])){ 
										echo "<option value='". $ftc1->trns_id."'>" . $ftc1->transport_name."</option>";
									}
								?>
								<option value="">Select Transporter Name</option>
								<?php
									while($getrns = mysqli_fetch_object($restrns)){
										echo '<option value="'. $getrns->id. '">' . $getrns->transport_name .'</option>';
									}
								?>
							</select>
						</div>
					</div>

					<div class="col-lg-2">
						<div class="form-group">
							<label for="mode">Mode</label>
							<select name="mode" id="mode" class="form-control">
								<?php
									if(isset($_GET['id'])){ 
										echo "<option value='". $ftc1->mode."'>" . $ftc1->mode."</option>";
									}
								?>
								<option value="">Select Mode</option>
								<option value="By Road">By Road</option>
								<option value="By Train">By Train</option>
								<option value="By Air">By Air</option>
								<option value="By Ship">By Ship</option>
							</select>
						</div>
					</div>

					<div class="col-lg-3">
						<?php
							$seltrns = "SELECT * from prj_inventory WHERE status = '1' ";
							$restrns = mysqli_query($con,$seltrns); 
						?>
						<div class="form-group">
							<label for="gdwn_id">From Godown</label>
							<select name="gdwn_id" id="gdwn_id" class="form-control">
								<?php
									if(isset($_GET['id'])){ 
										echo "<option value='". $ftc1->gdwn_id."'>" . $ftc1->inventory_name."</option>";
									}
								?>
								<option value="">Select Godown Name</option>
								<?php
									while($getrns = mysqli_fetch_object($restrns)){
										echo '<option value="'. $getrns->id. '">' . $getrns->inventory_name .'</option>';
									}
								?>
							</select>
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<div class="col-lg-3">
						<div class="form-group">
							<label>Vehicle</label>
							<input type="text" name="vhcl" id="vhcl" class="form-control" placeholder="Enter Vehicle" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->vhcl;} ?>">
						</div>
					</div>

					<div class="col-lg-3">
						<div class="form-group">
							<label>Consignment No</label>
							<input type="text" name="cnsgn_no" id="cnsgn_no" class="form-control" placeholder="Enter Consignment No" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->cnsgn_no;} ?>">
						</div>
					</div>

					</div>
					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label>Dispatch From</label>
								<input type="text" name="dsptch_frm" id="dsptch_frm" class="form-control" placeholder="Enter Dispatch From" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->dsptch_frm;} ?>">
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="dtd">Date</label>
								<div class='input-group date' id='datetimepicker1'>
									<input type="text" class="form-control" name="req_date" id="req_date" placeholder="Enter Date" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->req_date;} ?>">
									<span class="input-group-addon">
				                        <span class="glyphicon glyphicon-calendar"></span>
				                    </span>
			                   	</div>
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label>Contact No</label>
								<input type="text" name="dsptch_frm_cntct" id="dsptch_frm_cntct" class="form-control" placeholder="Enter Contact No" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->dsptch_frm_cntct;} ?>">
							</div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label>Dispatch To</label>
								<input type="text" name="dsptch_to" id="dsptch_to" class="form-control" placeholder="Enter Dispatch To" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->dsptch_to;} ?>">
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="dtd">Expected Arrival</label>
								<div class='input-group date' id='datetimepicker2'>
									<input type="text" class="form-control" name="arrvl_date" id="arrvl_date" placeholder="Enter Date" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->arrvl_date;} ?>">
									<span class="input-group-addon">
				                        <span class="glyphicon glyphicon-calendar"></span>
				                    </span>
			                   	</div>
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label>Contact No</label>
								<input type="text" name="dsptch_to_cntct" id="dsptch_to_cntct" class="form-control" placeholder="Enter Contact No" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->dsptch_to_cntct;} ?>">
							</div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label>Freight Amount</label>
								<input type="text" name="frght_amnt" id="frght_amnt" class="form-control" placeholder="Enter Amount" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->frght_amnt;} ?>">
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label>Freight Type</label>
								<select name="frght_type" id="frght_type" class="form-control">
									<?php
										if(isset($_GET['id'])){ 
											echo "<option value='". $ftc1->frght_type."'>" . $ftc1->frght_type."</option>";
										}
									?>
									<option value="">Select Type</option>
									<option value="To Pay">To Pay</option>
									<option value="Paid">Paid</option>
								</select>
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label>Advance Amount</label>
								<input type="text" name="advnc_amnt" id="advnc_amnt" class="form-control" placeholder="Enter Advance Amount" readonly autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->advnc_amnt;} ?>">
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label>Final Amount</label>
								<input type="text" name="final_amnt" id="final_amnt" class="form-control" placeholder="Enter Final Amount" readonly autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->final_amnt;} ?>">
							</div>
						</div>
					</div>

					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="dtd">Arrival Date</label>
								<div class='input-group date' id='datetimepicker3'>
									<input type="text" class="form-control" name="arrvl_last_date" id="arrvl_last_date" placeholder="Enter Date" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->arrvl_last_date;} ?>">
									<span class="input-group-addon">
				                        <span class="glyphicon glyphicon-calendar"></span>
				                    </span>
			                   	</div>
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label>Status</label>
								<input type="text" name="trns_status" id="trns_status" class="form-control" placeholder="Enter Status" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $ftc1->trns_status;} ?>">
								<?php if(isset($_GET['id'])){ ?>
									<input type="hidden" name="arvl_flag" id="arvl_flag" value="<?php echo $ftc1->arvl_flag; ?>">
								<?php } ?>
							</div>
						</div>
					</div>

					<script>
						$(document).ready(function(){
							$("#frght_type").change(function(){
								var frt = $(this).val();
								if(frt == 'To Pay'){
									$('#advnc_amnt').removeAttr('readonly');
								}else{
									$('#advnc_amnt').attr('readonly', 'readonly');
									$('#advnc_amnt').val('');
									$('#final_amnt').val('');
								}
							});

							$("#advnc_amnt").keyup(function(){
								var framt = parseInt($("#frght_amnt").val());
								var adamt = parseInt($(this).val());

								var rest_amt = framt - adamt;
								$("#final_amnt").val(rest_amt);

							});
						});
					</script>


					<script>
					    $("#inv_no").change(function(){
					    	$("#reqsbmt").hide();
					    	var invc = $(this).val();

					    	if(invc != ''){
					    		$("#isid").show();
					    		$("#addMat").show();
					    	}else{
					    		$("#addMat").hide();
					    	}
					    });
					</script>

					<script>
					    $("#addMat").click(function(event) {
					    	
					    	//event.preventDefault();
					      	$("#isid").hide();
					      	$("#addMat").hide();
					      	$("#vw_dtls").show();
					      	$("#isid1").removeAttr('style');
					    });
					</script>

					

					<script>
						$(document).on('click','#addMat',function(e) {
						    var data = $("#isid").find('input').serialize();
						    $.ajax({
						        data: data,
						        type: "POST",
						        url: "input_form.php",
						        success: function(e){
						            alert("Data Submitted Successfully");
						        }
							});
						});
					</script>
					

					

					<script>
					    $(document).ready(function() {
					    	
					      	$("#vw_dtls").click(function() { 
					      		$("#reqsbmt").show();
					        	var unq = $("#unq_id").val();
								//alert(unq);
					        
						        if(unq != "") {
						        	$.ajax({
						          		url:"ftch_suplr_mtrl.php", 
						            	data:{unqi:unq},
						            	type:'POST',
						            	success:function(response) {
						              		var resp = $.trim(response);
						              		//alert(response);
						              		$("#view_all").html(resp);
						            	}
						          	});
						        } 
					      	});
					    });
					</script>


				<div class="col-lg-12" style="margin-top: 20px;">
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "upreqsbmt";} else{echo "reqsbmt";}?>" id="<?php if(isset($_GET['id'])){echo "upreqsbmt";} else{echo "reqsbmt";}?>" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
