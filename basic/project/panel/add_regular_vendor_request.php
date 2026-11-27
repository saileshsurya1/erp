<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
include_once('../../workflownotif.php');
?>
<?php error_reporting(0); ?>
 
<!-- ::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: add_regular_rate_rqst.php <self page name>
# About Page: This page is used to raise Vendor rate request.
        
# Creation By: Snigdha Surachita Tripathy 
# Creation Date: 2022-12-02


# Linked Page(s): getbm.php, getvndr_subprj.php, regular_vndrrqst.php
# Database Tables: prj_rate_rqst_regular, prj_rglr_rqst


 -->
<?php

if(isset($_POST['ratesbmt'])) // Add query
{
	$project_name = $_POST['project_name'];
	$sub_id=$_POST['sp_name'];
	$v_name=$_POST['v_name'];
  $gstl = $_POST['gstl'];
	$ttlamt = $_POST['ttlamt'];
	$unit=$_POST['unit'];
	$qty=$_POST['qty'];
	$terms = $_POST['terms'];
	$remark = $_POST['remark'];
	$created_on = date('Y-m-d H:i:s');
	$created_by=$_SESSION['ERP_SESS_ID'];
	$random = date("Ymdhis");
	 // echo "INSERT INTO `prj_rate_rqst_regular` (`prj_id`,`subprj_id`,`v_name`, `total_unit_price`,`total_qty`, `total_gst_value`, `total_amnt`, `terms`,`remark`, `unique_id`, `created_on`, `status`,`created_by`) VALUES ('$project_name','$sub_id','$v_name', '$unit','$qty', '$gstl', '$ttlamt', '$terms','$remark', '$random' ,'$created_on', '1','$created_by')";exit;
	$prj_qry = mysqli_query($con,"INSERT INTO `prj_rate_rqst_regular` (`prj_id`,`subprj_id`,`v_name`, `total_unit_price`,`total_qty`, `total_gst_value`, `total_amnt`, `terms`,`remark`, `unique_id`, `created_on`, `status`,`created_by`) VALUES ('$project_name','$sub_id','$v_name', '$unit','$qty', '$gstl', '$ttlamt', '$terms','$remark', '$random' ,'$created_on', '1','$created_by')");
	$last_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose
    $squeryl = mysqli_query($con,"INSERT INTO `prj_rglrraterqst_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$last_id','$remark','$created_by','$created_on','0')");

	if($prj_qry){
 if(isset($_POST['choose_mat'])){
  			$nm = count($_POST['choose_mat']);
  			for ($j=0; $j <$nm ; $j++) {  
  				$numat = $_POST['choose_mat'][$j];
  				$bms_id = $_POST["bms_id$numat"];
  				$subbms_id = $_POST["subbms_id$numat"];
          $wrk_desc = $_POST["wrk_desc$numat"];
		      $qty = $_POST["qty$numat"];
          $uom = $_POST["uom$numat"];
  				$unit_rate = $_POST["unit_rate$numat"];
  				$cgst = $_POST["cgst$numat"];
  			  $bom_rate = $_POST["bom_rate$numat"];
  				$bom_amt = $_POST["bom_amt$numat"];
  				$prolo=$_POST["prlo$numat"];
  				$reg_rate = $_POST["reg_rate$numat"];
  				$reg_amt = $_POST["reg_amt$numat"];
  				$regprolo=$_POST["regprlo$numat"];
  				$gst_value = $_POST["gst_value$numat"];
  				$total_value = $_POST["total_value$numat"];
  				$bms_query = mysqli_query($con,"INSERT INTO `prj_rglr_rqst` (`unique_id`,`qty`,`bms_id`,`subbms_id`,`wrk_desc`,`uom`,`unit_rate`,`cgst`,`bom_rate`,`bom_amt`,`gst_value`,`total_value`,`prolo`,`rglr_rate`,`rglr_amt`,`rglrpl`) VALUES ('$random' ,'$qty','$bms_id','$subbms_id','$wrk_desc','$uom','$unit_rate','$cgst','$bom_rate','$bom_amt','$gst_value','$total_value','$prolo','$reg_rate','$reg_amt','$regprolo')");
  			}
  		}
	}

	if ($prj_qry) {
		$msg="Rate Request Submitted Successfully.";
				          echo "<script>window.location.href = 'vw_regular_vendor_request.php?msg=$msg';</script>";

		// include_once('Telegram/server/RateRqstTlgrm.php'); // Telegram Notification
		//header( "refresh:3;url=view_orders.php" );
	}
	$sqls = mysqli_query($con,"SELECT y.*,z.*,a.`pname`,b.`spname` FROM `prj_rate_rqst_regular` y, `prj_rglr_rqst` z,`prj_subproject` b ,`prj_project` a WHERE  z.`unique_id`=y.`unique_id` AND y.prj_id = a.id AND y.subprj_id=b.id");
  $data=mysqli_fetch_object($sqls);
   $prj_name = $data->pname;
    $sprj_name = $data->spname;

   $frstapprvr ="82";
   $status_type = "Added";
   $notmsg = "Regular Vendor Rate Request ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project". $prj_name ." for SubProject". $sprj_name . " is Pending for First Stage Approval ";
     sendWfnotification($con,$notmsg,$last_id,"Regular Vendor Rate Request",$prj_name,"",$frstapprvr,"project/panel/vw_regular_vendor_request.php",$created_by);
}
if(isset($_POST['upratesbmt'])) // Add query
{
	$vr_id=$_GET['id'];
	$random=$_GET['unique_id'];
	$project_name = $_POST['project_name'];
	$sub_id=$_POST['sp_name'];
	$v_name=$_POST['v_name'];
  $gstl = $_POST['gstl'];
	$ttlamt = $_POST['ttlamt'];
	$unit=$_POST['unit'];
	$qty=$_POST['qty'];
	$terms = $_POST['terms'];
	$remark = $_POST['remark'];
	$created_on = date('Y-m-d H:i:s');
	$created_by=$_SESSION['ERP_SESS_ID'];
	$prj_qrys = mysqli_query($con,"UPDATE `prj_rate_rqst_regular` SET `v_name`='$v_name',`total_unit_price`='$unit',`total_qty`='$qty',`total_gst_value`='$gstl',`total_amnt`='$ttlamt',`terms`='$terms',`remark`='$remark',`created_by`='$created_by',`created_on`='$created_on' WHERE `id` = '$vr_id' ");
	if($prj_qrys){
		  	$random = $_GET['unique_id'];
         $nms = count($_POST['sino']);
  			for ($j=0; $j <$nms ; $j++) { 
          $numats = $_POST['sino'][$j];
          $bms_id = $_POST["bms_id$numats"];
          $subbms_id = $_POST["subbms_id$numats"];
          $wrk_desc = $_POST["wrk_desc$numats"];
          $unit_qty = $_POST["qty$numats"];
          $uom = $_POST["uom$numats"];
          $unit_rate = $_POST["unit_rate$numats"];
          $cgst = $_POST["cgst$numats"];
  				$bom_rate = $_POST["bom_rate$numats"];
  				$bom_amt = $_POST["bom_amt$numats"];
  				$prolo=$_POST["prlo$numats"];
  				$reg_rate = $_POST["reg_rate$numats"];
  				$reg_amt = $_POST["reg_amt$numats"];
  				$regprolo=$_POST["regprlo$numats"];
  				$gst_value = $_POST["gst_value$numats"];
  				$total_value = $_POST["total_value$numats"];
  				$bms_query = mysqli_query($con,"UPDATE `prj_rglr_rqst` SET `wrk_desc`='$wrk_desc',`uom`='$uom',`qty`='$unit_qty',`unit_rate`='$unit_rate',`cgst`='$cgst',`bom_rate`='$bom_rate',`bom_amt`='$bom_amt',`gst_value`='$gst_value',`total_value`='$total_value',`prolo`='$prolo',`rglr_rate`='$reg_rate',`rglr_amt`='$reg_amt',`rglrpl`='$regprolo',`revise_reason`='$revise_reason' WHERE `unique_id` = '$random' AND `bms_id`='$bms_id' AND `subbms_id`='$subbms_id' ");
  				   	$last_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose
  			}
  		}
  	
	if ($prj_qrys) {
    mysqli_query($con,"UPDATE prj_rate_rqst_regular  SET stg1_approve='0',stg2_approve='0' WHERE id='$vr_id'");
      $msg="Vendor Rate Request Updated successfully";
           echo "<script>window.location.href = 'vw_regular_vendor_request.php?msg=$msg';</script>";
         }
  
  else {
       $msgel="Unsuccessfull in Client adding...retry again";

}
$sqls = mysqli_query($con,"SELECT y.*,z.*,a.`pname`,b.`spname` FROM `prj_rate_rqst_regular` y, `prj_rglr_rqst` z,`prj_subproject` b ,`prj_project` a WHERE  z.`unique_id`=y.`unique_id` AND y.prj_id = a.id AND y.subprj_id=b.id");
  $data=mysqli_fetch_object($sqls);
   $prj_name = $data->pname;
    $sprj_name = $data->spname;

   $frstapprvr ="82";
   $status_type = "Updated";
   $notmsg = "Regular Vendor Rate Request ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project". $prj_name ." for SubProject". $sprj_name . " is Pending for First Stage Approval " ;
     sendWfnotification($con,$notmsg,$last_id,"Regular Vendor Rate Request",$prj_name,"",$frstapprvr,"project/panel/vw_regular_vendor_request.php",$created_by);
//include_once('Telegram/server/RateRqstTlgrm.php'); // Telegram Notification
	}

?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Vendor Rate Request(Vendorwise) :"; } else { echo "Vendor Rate Request(Vendorwise) :" ;} ?>  Suryam Group</title>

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
        <script src="../../js/jquery-3.2.1.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
		
		<link rel="shortcut icon" href="images/favicon.png" />
		

		<style>
			label{
				text-align: center;
			}
		</style>
		

		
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
		      $("#pr_id").change(function() { 
		        var prjid = $(this).val();
		        if(prjid != "") {
		          $.ajax({
		           	url:"getbm.php", 
		            data:{prid:prjid},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#bm").html(resp);
		            }
		          });
		        }
		      });
		    });
		  
</script>

<?php
	$mat = "SELECT * FROM `prj_material` WHERE `status`= '1'";
	$ftchmat = mysqli_query($con,$mat); 
?>





<script>
	// Form Validation
	$(document).ready(function(){
		
	$("#ratesbmt").click(function(){
		
	var project_name = $("#project_name").val();
	var v_name = $("#v_name").val();
	var pr_id = $("#pr_id").val();
	var sp_id = $("#sp_id").val();
	var bm = $("#bm").val();
	var matid = $("#matid").val();
	

	// Checking for Blank Fields.

	if( project_name ==''){
	$("#project_name").css("border","2px solid #ec1313");
	alert("Enter Project Name");
	$("#project_name").focus();
	return false;
	}
	else if( pr_id ==''){
	$('#site_name').css("border","1px solid #D3D3D3");

	$("#pr_id").css("border","2px solid #ec1313");
	alert("Select Cost Centre");
	$("#pr_id").focus();
	return false;
	}
	else if( sp_id ==''){
	$('#site_name,#pr_id').css("border","1px solid #D3D3D3");

	$("#sp_id").css("border","2px solid #ec1313");
	alert("Select Sub Project");
	$("#sp_id").focus();
	return false;
	}
	else if( bm ==''){
	$('#site_name,#pr_id,#sp_id').css("border","1px solid #D3D3D3");

	$("#bm").css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$("#bm").focus();
	return false;
	}
	else if( matid ==''){
	$('#site_name,#pr_id,#sp_id,#bm').css("border","1px solid #D3D3D3");

	$("#matid").css("border","2px solid #ec1313");
	alert("Enter Rate");
	$("#matid").focus();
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
		$('#matid,#project_name,#v_name').selectize({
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
      $("#project_name").change(function() { 
        var p_id = $(this).val();
        if(p_id != "") {
          $.ajax({
            url:"getvndr_subprj.php",
            data:{prid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sp_name").html(resp);
            }
          });
        }
      });
    });
</script>
<!-- <script type="text/javascript">
      function checkAlert(evt) {
        if (evt.target.value === "regular") {

        alert('regular');
        }else{
        alert('additional')
        }
      }
    </script> -->
<script>
    $(document).ready(function() {
      $("#v_name").change(function() { 
        var p_id = $("#project_name").val();
        var spi = $("#sp_name").val();
        //alert(p_id);
        if(p_id != "") {
          $.ajax({
            url:"regular_vndrrqst.php",
            data:{prid:p_id,spr_id:spi},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vw_all").html(resp);
            }
          });
        }
      });
    });
</script>

<style>
  .glyphicon{
    line-height: 0 !important;
  }
</style>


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
                        <h4 class="page-header"><b><?php if(isset($_GET['id'])) { echo "Update Vendor Rate Request(Vendorwise) :"; } else { echo "Vendor Rate Request(Vendorwise) :" ;} ?></b></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>

                <?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					   <button onClick='javascript:location.href="vw_regular_vendor_request.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

					<!-- <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button> -->
				</span><br><br>

				
			<form name="form" method="post" class="forms-sample">
				<?php
					if(isset($_GET['id'])){
					$prid = $_GET['id'];

					$mix = mysqli_query($con, "SELECT SUM(y.`qty`) as mix FROM `prj_order` x, `prj_order_add` y WHERE x.`id`=$prid AND x.`unique_id`=y.`unique_id` ");
					$fetchmix = mysqli_fetch_object($mix);
				}
				?>

				<script>
					$(document).on("keyup", ".totalqty", function() {
						var sum = 0;
						$(".totalqty").each(function(){
						   sum += +$(this).val();
						});
						$("#cntqty").val(sum);
					});
				</script>
				
					<div class="fieldVendor">
						<?php if(!isset($_GET['id'])){ ?>
						<div class="col-lg-12">
							<div class="col-lg-3">
								<div class="form-group">
									<label for="project_name">Project Name</label>
									<?php
			                            $mat = "SELECT * FROM `prj_project` WHERE `status`= '1'";
			                            $ftchmat = mysqli_query($con,$mat); 
			                        ?>
			                        <select name="project_name" id="project_name" class="form-control">
			                            <option value="">Select Project</option>
			                            <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
			                            <?php echo "<option value='" . $rowm->id ."'>" . $rowm->pname."</option>";
			                            } ?>
			                        </select>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
                    <div id="spnm">
                    	<label for="sp_name">Sub Project Name</label>
                    	<select name="sp_name" id="sp_name" data-placeholder="Choose a Sub Project..." class="form-control">
                    		<option value="">--------------------</option>
                    	</select>
                    </div>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
                    <div id="spnm">
                    	<label for="v_name">Vendor Name</label>
                    	 <?php  $mat = "SELECT * FROM `prj_vendor` WHERE `vendor_status`= '1'";
			                            $ftchmat = mysqli_query($con,$mat); 
			                        ?>
			                        <select name="v_name" id="v_name" class="form-control">
			                            <option value="">Select Vendor</option>
			                            <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
			                            <?php echo "<option value='" . $rowm->id ."'>" . $rowm->vendor_name."</option>";
			                            } ?>
			                        </select>
                    </div>
								</div>
							</div>
						</div>

						<div class="col-lg-12" id="vw_all" style="margin-top: 20px;">
							
						</div>
					<?php } ?>

					<?php if(isset($_GET['id'])){ ?>
						<div class="col-lg-12">
							<div class="col-lg-3">
								<div class="form-group">
									<label for="project_name">Project Name</label>
									<?php
										$ed_id = $_GET['id'];
										// echo "SELECT y.* FROM `prj_rate_rqst_regular` x, `prj_project` y WHERE x.`id` = $ed_id AND x.`prj_id` = y.`id`";
										$prjqry = mysqli_query($con,"SELECT y.* FROM `prj_rate_rqst_regular` x, `prj_project` y WHERE x.`id` = $ed_id AND x.`prj_id` = y.`id` ");
										$ftchprj = mysqli_fetch_object($prjqry);
			              $pid=$ftchprj->id;
   
			                        ?>
			                        <select name="project_name" id="project_name" class="form-control" <?php if(isset($_GET['id'])){echo 'readonly';} ?>>
			                        	<?php echo "<option value='" . $ftchprj->id ."'>" . $ftchprj->pname."</option>";
			                            ?>
			                        </select>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="sp_name">Sub Project Name</label>
	                  <div id="spnm">
                      <?php 
                      	$idnew = $_GET['id'];
                      	$subqry = mysqli_query($con,"SELECT z.* FROM `prj_rate_rqst_regular` x, `prj_subproject` z WHERE x.`id` = $idnew AND  x.`subprj_id` = z.`id`");

									  		while($ftchsb = mysqli_fetch_object($subqry)) {
									 		?>
									  	
									  	<select name="sp_name" id="sp_name" data-placeholder="Choose a Sub Project..." class="form-control">
										  	<?php	
										  	$spide=$ftchsb->id;
									      	echo "<option value='".$ftchsb->id."'>".$ftchsb->spname."</option>";
									      	echo "<option value=''>------- Select --------</option>";

									      	$sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $ftchprj->id";
									  			$res = mysqli_query($con, $sql);
									      	while($row = mysqli_fetch_object($res)) {
									      		echo "<option value='".$row->id."'>".$row->spname."</option>";
									    		}
										  	?>
										  </select>
									  	<br>
											<?php } ?>
	                	</div>
									</div>
							</div>
									<div class="col-lg-3">
								<div class="form-group">
									<label for="project_name">Vendor Name</label>
									<?php
										$ed_id = $_GET['id'];
										 // echo "SELECT y.* FROM `prj_rate_rqst_regular` x, `prj_vendor` y WHERE x.`id` = $ed_id AND x.`v_name` = y.`id` AND y.`vendor_status`='1'";exit();
										$prjqrys = mysqli_query($con,"SELECT y.* FROM `prj_rate_rqst_regular` x, `prj_vendor` y WHERE x.`id` = $ed_id AND x.`v_name` = y.`id` AND y.`vendor_status`='1' ");
										$ftchprjs = mysqli_fetch_object($prjqrys);
			                         										  	$vid=$ftchprjs->id;
   
			                        ?>
			                        <select name="v_name" id="v_name" class="form-control">
			                        	<?php echo "<option value='" . $ftchprjs->id ."'>" . $ftchprjs->vendor_name."</option>";
			                            ?>
			                        </select>
								</div>
							</div>
						</div>

						<div class="col-lg-12" id="vw_all" style="margin-top: 20px;">
							<table class="table table-bordered table-hover">
                        <thead>
                        	 <tr>
                <td colspan="10"></td>
                <td colspan="3"><center><b>AS PER BOM</b></center></td>
                <td colspan="3"><center><b>AS PER REGULAR RATE</b></center></td>
                           </tr>
                          <tr>
                            <th>Sl. No</th>
                            <th style="width: 75px;">
                            	 BMS Name
                            </th>
                            <th>SUBBMS Name</th>
                            <th style="width: 100px;">Work Desc</th>                            
            <th style="width:75px;">UOM</th>
            <th style="width:75px;">Quantity</th>
            <th style="width:75px;">Unit Rate</th>
            <th style="width: 100px;">GST(IN %)</th>
            <th style="width:75px;">GST Value</th>
            <th style="width:75px;">Total Value</th>
            <th style="width: 100px;">BOM RATE</th>
            <th style="width:75px;">BOM AMOUNT</th>
            <th style="width:75px;">Profit&Loss</th>
            <th style="width:75px;">REGULAR RATE</th>
            <th style="width:75px;">AMOUNT</th>
            <th style="width:75px;">Profit&Loss</th>
                          </tr>
                        </thead>

	<?php
    $new_id = $_GET['id']; 
    $unique_id = $_GET['unique_id']; 
          $sql_fetchs = mysqli_query($con," SELECT x.* ,x.`id` as sbms_id,y.* ,a.*,b.* FROM `prj_sub_bms` x,`prj_bms_work_mstr` y,`prj_rate_rqst_regular` a,`prj_rglr_rqst` b WHERE x.`project_id` = '$pid' AND x.`sproject_id`= '$spide' AND x.`bms_type` = 'Work' AND y.`id`=x.`main_bms_id` AND a.`unique_id`=b.`unique_id` AND a.`unique_id`='$unique_id' AND a.`id`='$new_id' AND x.`id`=b.`subbms_id` AND x.`main_bms_id`=b.`bms_id`GROUP BY x.`id` ORDER BY x.`id` ");


    $i=1;
    
    while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
        
  ?>
	
	<tbody>
        <tr>
            <td><?php echo $i; ?> 
            <input type="hidden" name="sino[]" id="sino" class="form-control" value="<?php echo $i; ?>"></td>
            <td>
            	   <input type="hidden" name="vr_id" id="vr_id" class="form-control" value="<?php echo $fetchs->id; ?>">
            	   <input type="hidden" name="unique_id" id="unique_id" class="form-control" value="<?php echo $fetchs->unique_id; ?>">

            	<input type="hidden" name="bms_id<?php echo $i; ?>" id="bms_id<?php echo $i; ?>" class="form-control" value="<?php echo $bms=$fetchs->main_bms_id; ?>" readonly required>
            	<?php echo $fetchs->bms_work; ?>
            </td>
            <td>
           <input type="hidden" name="subbms_id<?php echo $i; ?>" id="subbms_id<?php echo $i; ?>" class="form-control" value="<?php echo $subbms=$fetchs->subbms_id; ?>" readonly required>
            	<?php echo $fetchs->sub_bms; ?>
            </td>
            <td>
                <textarea name="wrk_desc<?php echo $i; ?>" id="wrk_desc<?php echo $i; ?>" class="form-control" readonly><?php echo $fetchs->wrk_desc; ?></textarea>
            </td>                                  
            <td>
            	<input type="text" name="uom<?php echo $i; ?>" readonly id="uom<?php echo $i; ?>" class="form-control" autocomplete='off' value="<?php echo $fetchs->uom; ?>">
            </td>
            <td>
            	<input name="qty<?php echo $i; ?>" id="qty<?php echo $i; ?>" type="text"  class="form-control qtyadd" required maxlength="15" onKeyPress="return validateNumber(event)" value="<?php echo $fetchs->qty; ?>">
            	<!-- <input type="number" name="qty<?php echo $i; ?>" id="qty<?php echo $i; ?>" class="form-control qtyadd" required autocomplete='off' value="<?php echo $fetchs->qty; ?>"> -->
            </td>
            <td>
            	<input name="unit_rate<?php echo $i; ?>" id="unit_rate<?php echo $i; ?>" type="text"  class="form-control unitadd" required maxlength="15" onKeyPress="return validateNumber(event)" value="<?php echo $fetchs->unit_rate; ?>">

            	<!-- <input type="number" name="unit_rate<?php echo $i; ?>" id="unit_rate<?php echo $i; ?>" class="form-control unitadd" required autocomplete='off' value="<?php echo $fetchs->unit_rate; ?>"> -->
            </td>

              <td>  
                <select name="cgst<?php echo $i; ?>" id="cgst<?php echo $i; ?>" class="form-control">
                  <?php if(isset($_GET['id'])){ echo "<option value='" . $fetchs->cgst ."'>" . $fetchs->cgst."%</option>";}?>
                      <option value="">SELECT</option>
                      <option value="0">0%</option>
                      <option value="5">5%</option>
                      <option value="12">12%</option>
                      <option value="18">18%</option>
                      <option value="28">28%</option>
               </select>
            </td>
          
            <td>
            	<input type="text" name="gst_value<?php echo $i; ?>" id="gst_value<?php echo $i; ?>" class="form-control unitgst" required value="<?php echo $fetchs->gst_value; ?>">
            </td>
            <td>
                <input type="text" name="total_value<?php echo $i; ?>" id="total_value<?php echo $i; ?>" class="form-control unitttl" required value="<?php echo  $ttlamt=$fetchs->total_value; ?>">
            </td>
            <td>
            	    
                <input type="text" name="bom_rate<?php echo $i; ?>" id="bom_rate<?php echo $i; ?>" value="<?php echo $fetchs->bom_rate; ?>" class="form-control bomrate"  readonly autocomplete='off'>
                 <input type="hidden" name="gst_bom<?php echo $i; ?>" id="gst_bom<?php echo $i; ?>" class="form-control bomgst" required >
               </td>
            <td>
                <input type="text" name="bom_amt<?php echo $i; ?>" id="bom_amt<?php echo $i; ?>" class="form-control unitamt" required value="<?php echo $bomamt=$fetchs->bom_amt; ?>" class="form-control bomamt" readonly autocomplete='off'>
            </td>
            <td> <input type="text" name="prlo<?php echo $i; ?>" id="prlo<?php echo $i; ?>" class="form-control prlo" required value="<?php echo $prlo=$ttlamt-$bomamt; ?>" class="form-control bomamt" readonly autocomplete='off'></td>
 <td>
    <input type="text" name="reg_rate<?php echo $i; ?>" id="reg_rate<?php echo $i; ?>" value="<?php echo $fetchs->rglr_rate; ?>" class="form-control regrate"  readonly autocomplete='off'>
    <input type="hidden" name="gst_reg<?php echo $i; ?>" id="gst_reg<?php echo $i; ?>" class="form-control reggst" required >
</td>
<td>
    <input type="text" name="reg_amt<?php echo $i; ?>" id="reg_amt<?php echo $i; ?>"  required value="<?php echo $regamt=$fetchs->rglr_amt; ?>" class="form-control regamt" readonly autocomplete='off'>
</td>
<td> 
	<input type="text" name="regprlo<?php echo $i; ?>" id="regprlo<?php echo $i; ?>" class="form-control regprlo" required value="<?php echo $regprlo=$ttlamt-$regamt; ?>"  readonly autocomplete='off'>
</td> 
     </tr>

    </tbody>
   <script type="text/javascript">
  function validateNumber(event) {
    var key = window.event ? event.keyCode : event.which;
    if (event.keyCode === 8 || event.keyCode === 46) {
        return true;
    } else if ( key < 48 || key > 57 ) {
        return false;
    } else {
        return true;
    }
};
</script>
    <script>
        $('#choose_mat<?php echo $i; ?>').click(function(){
            if ($("#choose_mat<?php echo $i; ?>").is(":checked")) {
                $('#uom<?php echo $i; ?>').removeAttr('readonly');
                $('#qty<?php echo $i; ?>').removeAttr('readonly');
                $('#bom_rate<?php echo $i; ?>').removeAttr('readonly');
                $('#bom_amt<?php echo $i; ?>').removeAttr('readonly');
                $('#unit_rate<?php echo $i; ?>').removeAttr('readonly');
                $('#cgst<?php echo $i; ?>').removeAttr('readonly');
                $('#reg_rate<?php echo $i; ?>').removeAttr('readonly');
                $('#reg_amt<?php echo $i; ?>').removeAttr('readonly');
            }else{
            	  $('#uom<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#qty<?php echo $i; ?>').attr('readonly');
                $('#bom_rate<?php echo $i; ?>').attr('readonly');
                $('#bom_amt<?php echo $i; ?>').attr('readonly');
                $('#unit_rate<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#cgst<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#reg_rate<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#reg_amt<?php echo $i; ?>').attr('readonly', 'readonly');
                
            }
        });
    </script>
    <script>
$("#qty<?php echo $i; ?>").keyup(function(){
        var cg = $("#cgst<?php echo $i; ?>").val();
        var qty = $("#qty<?php echo $i; ?>").val();

        var unit_rate = $("#unit_rate<?php echo $i; ?>").val();
        var bom_rate = $("#bom_rate<?php echo $i; ?>").val();
        var prlo = $("#prlo<?php echo $i; ?>").val();
        var cgst = Number($("#cgst<?php echo $i; ?>").val());
        var mix = Number(qty*unit_rate);
        var gstv = (mix*cgst)/100;
        var ttl = +mix+gstv;
        var mixx = Number(qty*bom_rate);
        var gstvv = (mixx*cgst)/100;
        var ttll = +mixx+gstvv;
var pl= ttll-ttl;
// console.log(pl);
        $("#gst_value<?php echo $i; ?>").val(gstv);
        $("#total_value<?php echo $i; ?>").val(ttl);
        $("#gst_bom<?php echo $i; ?>").val(gstvv);
        $("#bom_amt<?php echo $i; ?>").val(ttll);
                $("#prlo<?php echo $i; ?>").val(pl);

      });
</script>
    <script>
$("#unit_rate<?php echo $i; ?>").keyup(function(){
        var cg = $("#cgst<?php echo $i; ?>").val();
        var qty = $("#qty<?php echo $i; ?>").val();

        var unit_rate = $("#unit_rate<?php echo $i; ?>").val();
        var bom_rate = $("#bom_rate<?php echo $i; ?>").val();
        var prlo = $("#prlo<?php echo $i; ?>").val();
        var cgst = Number($("#cgst<?php echo $i; ?>").val());
        var mix = Number(qty*unit_rate);
        var gstv = (mix*cgst)/100;
        var ttl = +mix+gstv;
        var mixx = Number(qty*bom_rate);
        var gstvv = (mixx*cgst)/100;
        var ttll = +mixx+gstvv;
var pl= ttll-ttl;
// console.log(pl);
        $("#gst_value<?php echo $i; ?>").val(gstv);
        $("#total_value<?php echo $i; ?>").val(ttl);
        $("#gst_bom<?php echo $i; ?>").val(gstvv);
        $("#bom_amt<?php echo $i; ?>").val(ttll);
                $("#prlo<?php echo $i; ?>").val(pl);

      });
</script>
<script>
    $("#cgst<?php echo $i; ?>").change(function(){
        var cg = $("#cgst<?php echo $i; ?>").val();
        var qty = $("#qty<?php echo $i; ?>").val();
        var unit_rate = $("#unit_rate<?php echo $i; ?>").val();
        var bom_rate = $("#bom_rate<?php echo $i; ?>").val();
                var prlo = $("#prlo<?php echo $i; ?>").val();

        var cgst = Number($("#cgst<?php echo $i; ?>").val());
        var mix = Number(qty*unit_rate);
        var gstv = (mix*cgst)/100;
        var ttl = +mix+gstv;
         var mixx = Number(qty*bom_rate);
        var gstvv = (mixx*cgst)/100;
        var ttll = +mixx+gstvv;
        var pl=ttll-ttl;

        $("#gst_value<?php echo $i; ?>").val(gstv);
        $("#total_value<?php echo $i; ?>").val(ttl);
        $("#gst_bom<?php echo $i; ?>").val(gstvv);
        $("#bom_amt<?php echo $i; ?>").val(ttll);
                        $("#prlo<?php echo $i; ?>").val(pl);

       });
</script>
<script>
$("#qty<?php echo $i; ?>").keyup(function(){
        var cg1 = $("#cgst<?php echo $i; ?>").val();
        var qty1 = $("#qty<?php echo $i; ?>").val();

        var unit_rate1 = $("#unit_rate<?php echo $i; ?>").val();
        var reg_rate = $("#reg_rate<?php echo $i; ?>").val();
        var regprlo = $("#regprlo<?php echo $i; ?>").val();
        var cgst1 = Number($("#cgst<?php echo $i; ?>").val());
        var mix1 = Number(qty1*unit_rate1);
        var gstv1 = (mix1*cgst1)/100;
        var ttl1 = +mix1+gstv1;
        var mixx1 = Number(qty1*reg_rate);
        var gstvv1 = (mixx1*cgst1)/100;
        var ttll1 = +mixx1+gstvv1;
        var pl1= ttll1-ttl1;
        $("#gst_value<?php echo $i; ?>").val(gstv1);
        $("#total_value<?php echo $i; ?>").val(ttl1);
        $("#gst_reg<?php echo $i; ?>").val(gstvv1);
        $("#reg_amt<?php echo $i; ?>").val(ttll1);
        $("#regprlo<?php echo $i; ?>").val(pl1);

      });
</script>
<script>
$("#unit_rate<?php echo $i; ?>").keyup(function(){
        var cg1 = $("#cgst<?php echo $i; ?>").val();
        var qty1 = $("#qty<?php echo $i; ?>").val();

        var unit_rate1 = $("#unit_rate<?php echo $i; ?>").val();
        var reg_rate = $("#reg_rate<?php echo $i; ?>").val();
        var regprlo = $("#regprlo<?php echo $i; ?>").val();
        var cgst1 = Number($("#cgst<?php echo $i; ?>").val());
        var mix1 = Number(qty1*unit_rate1);
        var gstv1 = (mix1*cgst1)/100;
        var ttl1 = +mix1+gstv1;
        var mixx1 = Number(qty1*reg_rate);
        var gstvv1 = (mixx1*cgst1)/100;
        var ttll1 = +mixx1+gstvv1;
        var pl1= ttll1-ttl1;
        $("#gst_value<?php echo $i; ?>").val(gstv1);
        $("#total_value<?php echo $i; ?>").val(ttl1);
        $("#gst_reg<?php echo $i; ?>").val(gstvv1);
        $("#reg_amt<?php echo $i; ?>").val(ttll1);
        $("#regprlo<?php echo $i; ?>").val(pl1);

      });
</script>
<script>
    $("#cgst<?php echo $i; ?>").change(function(){
        var cg1 = $("#cgst<?php echo $i; ?>").val();
        var qty1 = $("#qty<?php echo $i; ?>").val();
        var unit_rate1 = $("#unit_rate<?php echo $i; ?>").val();
        var reg_rate1 = $("#reg_rate<?php echo $i; ?>").val();
        var regprlo1 = $("#regprlo<?php echo $i; ?>").val();
        var cgst1 = Number($("#cgst<?php echo $i; ?>").val());
        var mix1 = Number(qty1*unit_rate1);
        var gstv1 = (mix1*cgst1)/100;
        var ttl1 = +mix1+gstv1;
        var mixx1 = Number(qty1*reg_rate1);
        var gstvv1 = (mixx1*cgst1)/100;
        var ttll1 = +mixx1+gstvv1;
        var pl1= ttll1-ttl1;
        $("#gst_value<?php echo $i; ?>").val(gstv1);
        $("#total_value<?php echo $i; ?>").val(ttl1);
        $("#gst_reg<?php echo $i; ?>").val(gstvv1);
        $("#reg_amt<?php echo $i; ?>").val(ttll1);
        $("#regprlo<?php echo $i; ?>").val(pl1);

       });
</script>
<script>
  $(document).ready(function() {
    	$('#choose_all_mat').click(function() {
      	  $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
          $('#qty<?php echo $i; ?>').removeAttr('readonly');
        	$('#unit_rate<?php echo $i; ?>').removeAttr('readonly');
        	$('#cgst<?php echo $i; ?>').removeAttr('readonly');
        	$('#bom_rate<?php echo $i; ?>').removeAttr('readonly');
        	$('#bom_amt<?php echo $i; ?>').removeAttr('readonly');
        	$('#reg_rate<?php echo $i; ?>').removeAttr('readonly');
        	$('#reg_amt<?php echo $i; ?>').removeAttr('readonly');

    	});
  });
</script>

            <?php
                $i++; 
                } 
            ?>
            <tr>
            	<?php
            		$ftch_id = $_GET['id'];
            		// echo "SELECT * FROM `prj_rate_rqst_regular` WHERE id = $ftch_id";exit();
            		$sql_fetch = mysqli_query($con,"SELECT * FROM `prj_rate_rqst_regular` WHERE id = $ftch_id ");
            		$qry1 = mysqli_fetch_object($sql_fetch); 

            	?>
                <td colspan="5"><b><button type="button" class="btn btn-success" id="ttl">CLICK TO CALCULATE TOTAL</button></b></td>
                 <td><input type="text" name="qty" id="qty" class="form-control" readonly  value="<?php echo $qry1->total_qty; ?>"></td>

                <td><input type="text" name="unit" id="unit" class="form-control" readonly  value="<?php echo $qry1->total_unit_price; ?>"></td>
                <td colspan="1"></td>
                <td><input type="text" name="gstl" id="gstl" class="form-control" readonly value="<?php echo $qry1->total_gst_value; ?>"></td>
                <td><input type="text" name="ttlamt" id="ttlamt" class="form-control" readonly value="<?php echo $qry1->total_amnt; ?>"></td>
            </tr>
            <tr>
                <td colspan="3"><b>STANDARD TERMS AND CONDITIONS</b></td>
                <td colspan="6">
                    <textarea name="terms" id="terms" placeholder="Enter Terms and Conditions" class="form-control"><?php echo $qry1->terms; ?></textarea>
                </td>
                <td colspan="2"><b>REMARK</b></td>
                <td colspan="7">
                    <textarea name="remark" id="remark" placeholder="Enter Remark" class="form-control"><?php echo $qry1->remark; ?></textarea>
                </td>
            </tr>
        </table>
						</div>

<script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".qtyadd").each(function(){
                sum += +$(this).val();

            });
            $("#qty").val(sum);
        });
    </script>
				 
    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitadd").each(function(){
                sum += +$(this).val();

            });
            $("#unit").val(sum);
        });
    </script>

    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitgst").each(function(){
                sum += +$(this).val();

            });
            $("#gstl").val(sum);
        });
    </script>

    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitttl").each(function(){
                sum += +$(this).val();

            });
            $("#ttlamt").val(sum);
        });
    </script>
					<?php } ?>

			<?php if(isset($_GET['id'])){ ?>

					

<?php 
							
		$ide = $_GET['id'];
		$fetch = mysqli_query($con,"SELECT * FROM `prj_rate_rqst_regular` WHERE id =$ide AND `status` = '1'");
								
		$fetchall = mysqli_fetch_object($fetch);
?>
		<div class="col-lg-12 append">
			<input type="hidden" name="uniid" id="uniid" value="<?php echo $fetchall-> unique_id;  ?>">
		</div>

			<?php } ?>
					</div>
	<?php if((isset($_GET['id']))){?>
				<div class="col-lg-12"><br>
				   <input type="submit" name="<?php if((isset($_GET['id']))||(isset($_GET['unique_id']))){echo "upratesbmt";} ?>" id="ratesbmt"
				   value="<?php if((isset($_GET['id']))||(isset($_GET['unique_id']))) { echo "UPDATE"; }  ?>" class="btn btn-success mr-2" style="float:right;">
				</div> 
				<?php } ?>                           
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
        	var netamt = 0;
					function getValues()
					{
			      var qty = 0;
			      var rate = 0;
						var vendor_total=0;
						var gst_percent=0;
						var gst_value=0;
			      var obj = document.getElementsByTagName("input");
			      for(var i=0; i<obj.length; i++)
			      {
			        if(obj[i].name == "bm[]"){var qty = obj[i].value;}
			        if(obj[i].name == "matid[]"){var rate = obj[i].value;}
					 		if(obj[i].name == "vendor_total[]")
					 		{
					 			if(qty > 0 && rate > 0) {

					 				obj[i].value = (qty*rate).toFixed(2);netamt+=eval((obj[i].value*1));
					 				var vendor_total = obj[i].value;
					 			}
			          else {
			          	obj[i].value = 0;netamt+=(obj[i].value*1);
			          }
					 		}
			    	}
			        
			      netamt=0;
			    }
        </script>

        

    </body>
</html>
