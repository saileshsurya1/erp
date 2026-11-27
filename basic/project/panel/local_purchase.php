<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
require_once('function.php');

?>
<?php require_once('../../workflownotif.php'); ?>

<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: requisition.php <self page name>
# About Page: This page is used to raise procurement request/requisition.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-01-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-11

# Modification By: Krushna chandra sahoo 
# Modification Date: 2022-08-20

# Linked Page(s): getbom.php, getbom_site.php, getwrk_site.php, refreshform.php, ftch_mtrl.php, check_addrs.php,getwrk_site_manual.php,fetch_habitatwise_material.php
# Database Tables: prj_local_purchase, prj_local_purchase_matrl

-->

<?php
	if(isset($_GET['id'])){
		$_SESSION['UNIQUE'] = date("Ymdhis");
		$_SESSION['PRJ_ID'] = $_GET['id'];
	}
?>


<?php
$history="-1";
$prsnid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['reqsbmt'])) // Add query
{
	

	$last_id_qry = mysqli_query($con,"SELECT `reqno` FROM `prj_local_purchase` WHERE project_type = 'EPC' order by `id` DESC limit 1;");
	$count = mysqli_num_rows($last_id_qry);
	 
	 if($count >= 1) {
	$get_last_id = mysqli_fetch_object($last_id_qry);
	$req_auto_id = $get_last_id->reqno+1;
	 } else {
	$req_auto_id = 1;
	 }

	$reqno = $req_auto_id;
	$prj_type = 'EPC';
	$placed_by = $_SESSION['ERP_SESS_ID'];
	$req_date = $_POST['req_date'];
	$project_name = $_POST['project_name'];
	$sp_id = $_POST['sp_id'];
	$org_id = $_POST['org_id'];
	$req_address = mysqli_real_escape_string($con,$_POST['req_address']);
	$req_person = $_POST['req_person'];
	$req_phone = $_POST['req_phone'];
	$created_on = date('Y-m-d H:i:s');
	$random = date("Ymdhis");

	if(isset($_FILES['loa_files'])){
		$loa_doc = pathinfo($_FILES['loa_files']['name'], PATHINFO_FILENAME); // Returns Filename without extention	
		$new_doc = pathinfo($_FILES['loa_files']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
		$loa_file = $loa_doc.'-'.time().'.'.$new_doc;
		move_uploaded_file($_FILES["loa_files"]["tmp_name"], 'uploads/local_pur/'.$loa_file);
	}else{
		$loa_file = '';
	}

	$query = "INSERT INTO `prj_local_purchase` (`reqno`, `req_type`, `project_type`, `placed_by`, `req_date`,`project_name`, `sp_id`,  `org_id`,  `req_address`, `req_person`, `req_phone`,`loc_attach`, `unique_id`, `created_on`, `status`) VALUES ('$reqno', '1', '$prj_type', '$placed_by', '$req_date','$project_name', '$sp_id',  '$org_id',  '$req_address', '$req_person', '$req_phone','$loa_file', '$random' ,'$created_on', '1')";

	$sql = mysqli_query($con , $query);
	$lstid=mysqli_insert_id($con);

	if ($sql) {
		

			$nmt = count($_POST['mtrl_name']);
			//echo $nmt;
	  		for ($i=0; $i <$nmt ; $i++) {  

	        	$material_name = $_POST['mtrl_name'][$i];
	        	$material_type = $_POST['material_type'][$i];
	        	$material_id = $_POST['material_id'][$i];
	        	$uom = $_POST['uom'][$i];
	        	$specs = $_POST['specs'][$i];
	        	$final_qty = $_POST['qty'][$i];
	        	$unit_price = $_POST['unit_price'][$i];
	        	$total_amnt = $_POST['total_amnt'][$i];
	        	$gst = $_POST['gst'][$i];
	        	$total_gst = $_POST['total_gst'][$i];
	        	$total_value = $_POST['total_value'][$i];

	    		$new_query = "INSERT INTO `prj_local_purchase_matrl` (`reqno`, `material_name`,`material_type`,`material_id`, `uom`, `specs`, `final_qty`, `unit_price`, `total_amnt`, `gst`, `total_gst`, `total_value`, `unique_id`, `status`, `created_on`) VALUES ('$reqno' , '$material_name','$material_type','$material_id', '$uom', '$specs', '$final_qty', '$unit_price', '$total_amnt', '$gst', '$total_gst', '$total_value', '$random', '1', '$created_on')";

	   	 		$new_sql = mysqli_query($con, $new_query);
			}

		
	}


	 //WF Notification added

		$new = "SELECT x.*, y.`pname`,y.`ptype` FROM `prj_order` x, `prj_project` y WHERE x.`id` = '$project_name' AND x.`project_name` = y.`id` AND x.`status` ='1' ";
		$ress = mysqli_query($con,$new);
		$rows = mysqli_fetch_assoc($ress);
		$proj_nm =$rows['pname'];
		$sub_proj_nm = getDtls($con,'spname','prj_subproject','id',$fetch->sp_id);

        $notmsg = "New Local Purchase Created  For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $reqno. " and Req date:".$req_date." Added by:".$_SESSION['ERP_SESS_FULLNAME']." is pending for first stage approval";
        sendWfnotification($con,$notmsg,$lstid,"Local Purchase",$reqno,'',"90,615,624","project/panel/req_approve.php",$prsnid);

	if($sql) {
		//Approval histroy entry
		$squeryl = mysqli_query($con,"INSERT INTO `prj_local_purchase_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$lstid','Raised','$prsnid','$created_on','0')");

		$msg="Local Purchase Added Successfully.";
		//include_once('Telegram/server/ReqTlgrm.php'); // Telegram Notification
		$history="-2";
		//header( "refresh:3;url=view_orders.php" );
	}	
}
?>

<?php
if(isset($_POST['upreqsbmt'])) // Add query
{
//print_r($_POST);exit();
	$updunq = $_GET['unique_id'];
	$getid=$_POST['id'];
	$reqno = $_POST['reqno'];
	$placed_by = $_SESSION['ERP_SESS_ID'];
	$req_date = $_POST['req_date'];
	$project_name = $_POST['project_name'];
	$sp_id = $_POST['sp_id'];
	$org_id = $_POST['org_id'];
	$req_address = mysqli_real_escape_string($con,$_POST['req_address']);
	$req_person = $_POST['req_person'];
	$req_phone = $_POST['req_phone'];
	$created_on = date('Y-m-d H:i:s');
	$random = $_POST['uni'];

	if($_POST['upd_loa']!='' && $_FILES['loa_files']['name']== FALSE) {
      $loa_files = $_POST['upd_loa']; // old value
    }
	else if(isset($_FILES['loa_files'])){
		$loa_doc = pathinfo($_FILES['loa_files']['name'], PATHINFO_FILENAME); // Returns Filename without extention	
		$new_doc = pathinfo($_FILES['loa_files']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
		$loa_file = $loa_doc.'-'.time().'.'.$new_doc;
		move_uploaded_file($_FILES["loa_files"]["tmp_name"], 'uploads/local_pur/'.$loa_file);
	}else{
		$loa_file = '';
	}

	$query = "UPDATE `prj_local_purchase` SET `reqno`='$reqno',`req_type`='1',`placed_by`='$placed_by',`req_date`='$req_date',`project_name`='$project_name',`sp_id`='$sp_id', `org_id`='$org_id',`req_address`='$req_address',`req_person`='$req_person',`req_phone`='$req_phone',`loc_attach`='$loa_file',`unique_id`='$random',`status`='1',first_stage_aprrove='0',second_stage_aprrove='0' WHERE `unique_id` = $updunq";

	$sql = mysqli_query($con , $query);

	if ($sql) {
		$nmt = count($_POST['mtrl_name']);
			//echo $nmt;
	  		for ($i=0; $i <$nmt ; $i++) {  

	        	$material_name = $_POST['mtrl_name'][$i];
	        	$material_type = $_POST['material_type'][$i];
	        	$material_id = $_POST['material_id'][$i];
	        	$uom = $_POST['uom'][$i];
	        	$specs = $_POST['specs'][$i];
	        	$final_qty = $_POST['qty'][$i];
	        	$unit_price = $_POST['unit_price'][$i];
	        	$total_amnt = $_POST['total_amnt'][$i];
	        	$gst = $_POST['gst'][$i];
	        	$total_gst = $_POST['total_gst'][$i];
	        	$total_value = $_POST['total_value'][$i];
	        	$matrledit_id = $_POST['matrledit_id'][$i];

	        	if($matrledit_id)
			  	{
			  		mysqli_query($con,"UPDATE  prj_local_purchase_matrl SET final_qty='$final_qty' WHERE id='$matrledit_id'") or die(mysqli_error($con));
			  	}
			  	else{
	    		$new_query = "INSERT INTO `prj_local_purchase_matrl` (`reqno`, `material_name`,`material_type`,`material_id`, `uom`, `specs`, `final_qty`, `unit_price`, `total_amnt`, `gst`, `total_gst`, `total_value`, `unique_id`, `status`, `created_on`) VALUES ('$reqno' , '$material_name','$material_type','$material_id', '$uom', '$specs', '$final_qty', '$unit_price', '$total_amnt', '$gst', '$total_gst', '$total_value', '$random', '1', '$created_on')";

	   	 		$new_sql = mysqli_query($con, $new_query);
	   	 		}
			}
	}

	if($sql) {

		$squeryl = mysqli_query($con,"INSERT INTO `prj_local_purchase_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','Updated','$prsnid','$created_on','5')");

		$msg="Requisition Updated Successfully.";
		$history="-2";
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
   
    <title><?php if(isset($_GET['id'])) { echo "Local Purchase "; } else { echo "Update Local Purchase " ;} ?> : Suryam Group</title>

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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

	<link rel="stylesheet" href="chosen/chosen.css">

    <!-- <link href='jquery-ui.css' rel='stylesheet' type='text/css'>
    <script src='jquery-3.2.1.min.js' type='text/javascript'></script>
    <script src='jquery-ui.js' type='text/javascript'></script>
    <script src='script.js' type='text/javascript'></script> -->
	
	<link rel="shortcut icon" href="images/favicon.png" />

	<!-- <link rel="stylesheet" href="chosen/style_chosen.css"> -->
	
  	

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
		.chosen-choices{
			height: 100px;
			overflow: scroll;
		}
	</style>
	<style type="text/css">
  .cursor{
    pointer-events: none;
    opacity: 0.4;
  }
</style>
	
			
	<!--Clock-->
		<script src="../../js/clock.js" type="text/javascript"></script>
	<!--//Clock-->
	<script>
		$(document).ready(function() { 
		  startclock ();
		});
	</script>



<script>
// Form Validation
$(document).ready(function(){
	
$("#reqsbmt").click(function(){

	
	var org_id = $("#org_id").val();	
	var bms = $("#bms").val();
	var req_address = $("#req_address").val();
	var req_person = $("#req_person").val();
	var req_phone = $("#req_phone").val();


	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.
	if( org_id ==''){
	$('#bms,#sub_work,#sub_work_new').css("border","1px solid #D3D3D3");
	$('#org_id').css("border","2px solid #ec1313");
	alert("Select Organisation");
	$('#org_id').focus();
	return false;
	}

	
	else if( req_address ==''){
	$('#bms,#sub_work,#sub_work_new,#org_id,#bill_addrss_id,#ship_addrss_id').css("border","1px solid #D3D3D3");

	$('#req_address').css("border","2px solid #ec1313");
	alert("Enter Delivery Address");
	$('#req_address').focus();
	return false;
	}
	else if( req_person ==''){
	$('#bms,#sub_work,#sub_work_new,#org_id,#bill_addrss_id,#ship_addrss_id,#req_address').css("border","1px solid #D3D3D3");

	$('#req_person').css("border","2px solid #ec1313");
	alert("Select Contact Person");
	$('#req_person').focus();
	return false;
	}

	else if( req_phone ==''){
	$('#bms,#sub_work,#sub_work_new,#org_id,#bill_addrss_id,#ship_addrss_id,#req_address,#req_person').css("border","1px solid #D3D3D3");

	$('#req_phone').css("border","2px solid #ec1313");
	alert("Enter Phone Number");
	$('#req_phone').focus();
	return false;
	}

	else if( req_phone.length != 10){
	$('#bms,#sub_work,#sub_work_new,#org_id,#bill_addrss_id,#ship_addrss_id,#req_address,#req_person').css("border","1px solid #D3D3D3");
	$('#req_phone').css("border","2px solid #ec1313");
	alert("Phone Number should be 10 digit");
	$('#req_phone').focus();
	return false;
	}

	else {
		return true;
	}

});
});

</script>



<?php
//$uni = $_GET['id'];	
//$new = "SELECT y.`habitatname` FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = '$uni' AND x.`unique_id` = y.`unique_id` AND x.`status` ='1' ";
//$ress = mysqli_query($con,$new); 

?>
<?php $sel = "SELECT * from prj_material WHERE status= '1'"; 
	$res = mysqli_query($con,$sel); ?>

<script>
				$(document).ready(function() {

			    var max_field      = 100; //Maximum input boxes allowed
			    var wrap         = $(".fieldGroup"); //Fields wrapper
			    var add_material      = $(".add"); //Add button ID
			   
			    var y = 1; //initlal text box count
			    var z = 9000;
			    $(add_material).click(function(f){ //on add input button click
			        f.preventDefault();
			        if(y < max_field){ //max input box allowed
			            y++; //text box increment
						
			           $(wrap).append('<tr class="newappend"><td><input type="text" id="material'+z+'" name="mtrl_name[]" class="form-control" data-id="'+z+'" list="material_name'+z+'" style="width: 300px;"><datalist id="material_name'+z+'"><option value="">Select Material Name</option><?php while ($row = mysqli_fetch_array($res)) { $mat_name=$row['material_name']; ?><option data-id="<?php echo $row['id'];?>" value="<?php echo $row['material_name'];?>" ></option>	<?php } ?>	</datalist> <input type="hidden" class="form-control" id="material_type'+z+'" name="material_type[]"  ><input type="hidden" class="form-control" id="material_id'+z+'" name="material_id[]"  ></td><td><input type="text" name="uom[]" id="uom'+z+'" class="form-control" required  placeholder="Enter UOM"> </td> </td><td><input type="text" name="qty[]" id="qty'+z+'" class="form-control" onkeyup="getValues('+z+');" ><input type="hidden" name="qtyn[]" id="qtyn'+z+'" class="form-control"  readonly><input type="hidden" name="specs[]" id="specs'+z+'" > </td><td><input type="text" name="unit_price[]" id="unit_price'+z+'" class="form-control" onkeyup="getValues('+z+');"  required ></td><td><input type="text" name="total_amnt[]" id="total_amnt'+z+'" class="form-control"  readonly> </td> <td><input type="text" name="gst[]" id="gst'+z+'" class="form-control" onkeyup="getValues('+z+');"  required ></td><td><input type="text" name="total_gst[]" id="total_gst'+z+'" class="form-control" readonly></td><td><input type="text" name="total_value[]" id="total_value'+z+'" class="form-control" readonly></td> <td><div class="col-lg-12 remove"> <div class="form-group" id="remove"> <br><button id="addrem" class="btn btn-xs btn-danger remove" style="float:right;">X</button> </div></div></div></td></tr>'); //add input box
					  
					}else{
						alert('Maximum '+max_field+' groups are allowed.');
					}

					 $('#material'+z).on('input',function() {
					    var opt = $('option[value="'+$(this).val()+'"]');
					    var str=$(this).attr('data-id');
					    var matid=opt.length ? opt.attr('data-id') : '0';
					    if(matid!='0')
					    {
					     $("#material_type"+str).val(1);
					     getMatUOM(matid,str);
					    }
					    else{
					    	$("#material_type"+str).val(2);
					    }
					    $("#material_id"+str).val(matid);
					    //alert(opt.length ? opt.attr('data-id') : 'NO OPTION');
					  });
						

					
					

					$("#qty"+z).keyup(function(){
						var ku = z-1;
						var qty = $(this).val();
						if(/^[A-Za-z0-9\-\s]+$/.test(qty) == false) {
			        alert('Special Characters are not allowed.');
			        $('#qty'+ku).focus();
			        return false;
			    	}
					});
					z++;

			    });
			   
			    $(wrap).on("click",".remove", function(f){ //user click on remove text
			        f.preventDefault(); 
					$(this).closest('.newappend').remove(); y--;
			    });
			});
				$(function() {
				  $('#material').on('input',function() {
				    var opt = $('option[value="'+$(this).val()+'"]');
				    var str=$(this).attr('data-id');
					    var matid=opt.length ? opt.attr('data-id') : '0';
					    if(matid!='0')
					    {
					     $("#material_type"+str).val(1);
					     getMatUOM(matid,str);
					    }
					    else{
					    	$("#material_type"+str).val(2);
					    }
					    $("#material_id"+str).val(matid);
				    //alert(opt.length ? opt.attr('data-id') : 'NO OPTION');
				  });
				});
			function getMatUOM(matid,str)
			{
				var k = str;
	        	var material_id = matid;
		        if(material_id != "") {
		          $.ajax({
		            url:"getuomnew.php",
		            data:{m_id:material_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#uom"+k).val(resp);
		            }
		          });
		        }
			}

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
                    <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Local purchase Details :"; } else { echo "Update Local purchase Details :" ;} ?></h4>
					<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the Local purchase form.</span>
                </div>
                <!-- /.col-lg-12 -->
            </div>
		   
            <!-- /.row -->
            <div class="row">
            <!-- Body Starts Here -->  
			<!-- <span style="float:right;">
				<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
			</span> -->	
			
			<span style="float:right;">
				<button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
			</span>

			<?php 
				if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
			?>
		<form name="myform" method="post" class="forms-sample" id="myform" enctype="multipart/form-data">

			<?php
				if(!isset($_GET['unique_id'])){ ?>
			<fieldset>
                <legend><h5><b>Local Purchase Form:</b></h5></legend>
				<div class="col-lg-12">
                    
					<div class="col-lg-3">	
						<div class="form-group"> 
							<label for="req_date">Purchase Date</label>
							<div class='input-group date' id='datetimepicker1'>
								<input type="text" class="form-control" name="req_date" id="req_date" placeholder="Enter Purchase  Date" value="<?php echo date("Y-m-d"); ?>" readonly>
								<span class="input-group-addon">
			                        <span class="glyphicon glyphicon-calendar"></span>
			                    </span>
		                   	</div>
						</div>
					</div>
					<div class="col-lg-3">	
						<div class="form-group"> 
							<label for="req_by">Request By</label>
								<input type="text" class="form-control" name="req_by" id="req_by"  value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
								
						</div>
					</div>

					<div class="col-lg-3">
                    	<?php
							$sel = "SELECT * from prj_project WHERE status= '1' ";
							$res = mysqli_query($con,$sel);

							$uni = $_GET['id'];	
							$new = "SELECT x.*, y.`pname`,y.`ptype` FROM `prj_order` x, `prj_project` y WHERE x.`id` = '$uni' AND x.`project_name` = y.`id` AND x.`status` ='1' ";
							$ress = mysqli_query($con,$new);
							$rows = mysqli_fetch_assoc($ress); 
							$ptype=$rows['ptype'];

						?>

						<div class="form-group">
	                      <label for="project_name">Project Name</label>
						  	<select name="project_name" id="project_name" class="form-control" readonly>
						  		<?php echo "<option value='" . $rows['id'] ."'>" . $rows['pname']."</option>";
								?>
							</select>
	                    </div>
					</div>
				
					<div class="col-lg-3">
                    	<?php

							$uni = $_GET['id'];	
							$new = "SELECT y.`spname`,y.`id` as spid FROM `prj_order` x, `prj_order_details` z, `prj_subproject` y WHERE x.`id` = '$uni' AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = y.`id` AND x.`status` ='1' ";
							$ress = mysqli_query($con,$new);
							$rows = mysqli_fetch_assoc($ress); 

						?>

						<div class="form-group">
	                      <label for="sp_id">Sub-Project Name</label>
						  	<select name="sp_id" id="sp_id" class="form-control" readonly>
						  		<?php echo "<option value='" . $rows['spid'] ."'>" . $rows['spname']."</option>";
								?>
							</select>
	                    </div>
					</div>

					
				</div>

				<div id="show">
					<div class="col-lg-12">
		<fieldset>
			<legend><h5><b>Material Details</b></h5></legend>
		</fieldset>
		<div class="form-group" id="add"><br>
			<button id="addrem" class="btn btn-xs btn-primary add" style="float: right;">+</button>
		</div>
					<table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>
                            	<input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat" checked style="float: left; display: none;"> Material Name
                            </th>
                            <th>UOM</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total Amount</th>
                            <th>GST</th>
                            <th>Total GST Value</th>
                            <th>Total Value</th>
                          </tr>
                        </thead>

	
	<?php $i=1; ?>
<script>
	$(document).ready(function(){
		$("#site_name").change(function(){
			
			var slct = $("#site_name :selected").length;
			$("#testd").text(slct);
	
		});
	});
</script>

<script>

function getValues(ft_id)
	{
		//var ft_id = '<?php echo $i; ?>';	
		var qty = $("#qty"+ft_id).val();
		var unit = $("#unit_price"+ft_id).val();
		var new_qty = $("#qtyn"+ft_id).val();
		var gst = $("#gst"+ft_id).val();
		
		var dew = qty;
		//alert(dew);
		
		if(dew != '0'){
			$("#qty"+ft_id).val(dew);
			var ttl = dew*unit;
			$("#total_amnt"+ft_id).val(ttl);
			
			var gstv = (ttl*gst)/100;
			$("#total_gst"+ft_id).val(gstv);
			
			var mix = ttl+gstv;
			$("#total_value"+ft_id).val(mix);
		}else{
			$("#qty"+ft_id).val(new_qty);
			var ttl = new_qty*unit;
			$("#total_amnt"+ft_id).val(ttl);
			
			var gstv = (ttl*gst)/100;
			$("#total_gst"+ft_id).val(gstv);
			
			var mix = ttl+gstv;
			$("#total_value"+ft_id).val(mix);
		}
	}
</script>
	
	<tbody class="fieldGroup">
        <tr>
            <td>
            	<input type="hidden" class="form-check-input" id="choose_mat<?php echo $i; ?>" name="choose_mat[]" checked >
            	<input type="text" id="material" name="mtrl_name[]" class="form-control"  list="material_name" data-id="<?php echo $i; ?>" style="width: 300px;">
            	<?php
				$sel = "SELECT * from prj_material WHERE status= '1'";
				$res = mysqli_query($con,$sel);
			?>
			 <datalist id="material_name">
			  		<option value="">Select Material Name</option>
					<?php while ($row = mysqli_fetch_array($res)) { ?>
						<?php echo "<option data-id='$row[id]' value='" . $row['material_name']."'></option>";
					} ?>
			</datalist>
			<input type="hidden" class="form-control" id="material_type<?php echo $i; ?>" name="material_type[]"  >
			<input type="hidden" class="form-control" id="material_id<?php echo $i; ?>" name="material_id[]"  >
            </td>
            <td>
            	<input type="text" name="uom[]" id="uom<?php echo $i; ?>" class="form-control"  required >
            </td>
						
            <td>
            	<input type="text" name="qty[]" id="qty<?php echo $i; ?>" class="form-control" onkeyup="getValues(<?php echo $i; ?>);" >
				<input type="hidden" name="qtyn[]" id="qtyn<?php echo $i; ?>" class="form-control"  readonly>
            	<input type="hidden" name="specs[]" id="specs" >
            </td>
            <td>
            	<input type="text" name="unit_price[]" id="unit_price<?php echo $i; ?>" class="form-control" onkeyup="getValues(<?php echo $i; ?>);" required >
            </td>
            <td>
            	<input type="text" name="total_amnt[]" id="total_amnt<?php echo $i; ?>" class="form-control" readonly>
            </td>
            <td>
            	<input type="text" name="gst[]" id="gst<?php echo $i; ?>" class="form-control" onkeyup="getValues(<?php echo $i; ?>);" required >
            </td>
            <td>
            	<input type="text" name="total_gst[]" id="total_gst<?php echo $i; ?>" class="form-control"  readonly>
            </td>
            <td>
            	<input type="text" name="total_value[]" id="total_value<?php echo $i; ?>" class="form-control"  readonly>
            </td>
            
        </tr>
    </tbody>

	
                      
                    </table>
				</div>
				</div>

				<!-- <input type="submit" name="addMat" id="addMat" value="ADD" style="float: right;display: none;" class="btn btn-primary mr-2"> -->

				<!-- <input type="button" name="addMat" id="addMat" style="float: right;display: none;" class="btn btn-primary mr-2" value="ADD"> -->

				<script>
				    $("#site_namem").change(function(){
				    	var site = $(this).val();

				    	if(site != ''){
				    		$("#addbomnew").show();
				    		$("#addMat").show();
				    	}else{
				    		$("#addMat").hide();
				    	}
				    });
				    
				</script>

				<script>
				    $("#addMat").click(function(event) {
				    	
				    	//event.preventDefault();
				      	$("#addbomnew").hide();
				      	$("#addMat").hide();
				    });
				</script>

				<script>
					$(document).on('click','#addMat',function(e) {
					    var data = $("#addbomnew").find('input').serialize();
					    var ids = new Array();
					    var qtys = new Array();
					      $('input[name="choose_mat[]"]:checked').each(function(){
					      	var idi=$(this).val();
					         ids.push($(this).val());
					         var qtt=$('input[name="qtyml'+idi+'"]').val();
					         if(qtt!='')
					         {
					         	qtys.push(qtt);
					         }
					         
					      });
					      //alert(ids.length);
					      //alert(qtys.length);
					      if(ids.length==0)
					      {
					      	alert('Please select atleast one Material.');
					      	return false;
					      }
					      else if(ids.length!=qtys.length)
					      {
					      	alert('Please Enter the values which materials are selected!');
					      	return false;
					      }
					      else{
					      	 $.ajax({
						        data: data,
						        type: "POST",
						        url: "refreshform.php",
						        success: function(e){
						            alert("Data Submitted Successfully");
						            $('#myModal2').modal('hide');
						            $('.choose_sitemtrl').prop('checked', false);
						        }
							});
					      }
					   
					   
					});
				</script>
				

				<div class="col-lg-12" id="vw_mat" style="margin-top: 20px;">
					<div class="col-lg-4">
						<input type="button" class="btn btn-warning" name="vw_dtls" id="vw_dtls" style="display: none;" value="VIEW DETAILS">
					</div>
				</div>

				<div class="col-lg-12" id="view_all">
					
				</div>

				<script>
				    $(document).ready(function() {
				      $("#vw_dtls").click(function() { 
				        var unq = $("#unq").val();
						//alert(unq);
				        var prj_id = $("#prj_id").val();
				        var sub_work = $("#sub_work").val();
				        if(unq != "") {
				          $.ajax({
				           url:"ftch_mtrl.php", 
				            data:{unqi:unq,prjid:prj_id,subw:sub_work},
				            type:'POST',
				            success:function(response) {
				              var resp = $.trim(response);
				              $("#view_all").html(resp);
				              getValues();
				            }
				          });
				        } 
				      });

				    });
				</script>

				<div class="col-lg-12" style="margin-top: 20px;">
					<div class="col-lg-4">
		              	<div class="form-group">
		                	<label for="">Organisation</label>
		                	<select name="org_id" id="org_id" class="form-control">
		                  		<?php
									$uni = $_GET['id'];	
									$new = "SELECT x.`orgn_name` FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = '$uni' AND x.`unique_id` = y.`unique_id` AND x.`status` ='1' ";
									$ress = mysqli_query($con,$new); 
									$rowss = mysqli_fetch_object($ress);

		                  		 if(isset($_GET['po_id'])) {

		                    	$orgqry = mysqli_query($con,"SELECT `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`=".$ftch->org_id);

		                    	$orgfch = mysqli_fetch_object($orgqry);

		                    	echo "<option value='" . $ftch->org_id ."'>" . $orgfch->organisation."</option>";

		                  		} if(!isset($_GET['po_id'])) {?>
		                		<option value="">Select Organisation</option>
		                		<?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' AND `id`='$rowss->orgn_name' ");
		                 		while ($roworg = mysqli_fetch_object($orgn)) { 
		                     		echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
		                  		} }?>
		              		</select>
		              	</div>
	            	</div>
				</div>

                  	
				<div class="col-lg-12" style="margin-top: 10px;">
				  	<div class="col-lg-3">
						<div class="form-group">
                      		<label for="req_address">Delivery Address</label>
                      		<textarea name="req_address" id="req_address" class="form-control" style="resize: none;" placeholder="Enter Delivery Address"></textarea>
                    	</div>
                  	</div>
                  	<div class="col-lg-3">
						<?php
							$sel = "SELECT * from mstr_emp WHERE status= '1'	";
							$res = mysqli_query($con,$sel); 
						?>
						<div class="form-group">
							<label for="req_person">Contact Person</label>
						  	<select name="req_person" id="req_person" class="form-control">
						  		<option value="">Select Contact Person</option>
								<?php while ($row = mysqli_fetch_array($res)) { ?>
									<?php echo "<option value='" . $row['id'] ."'>" . $row['fullname']."</option>";
								} ?>
							</select>
						</div>
                  	</div>
                  	<div class="col-lg-3">
						<div class="form-group">
                      		<label for="contact_mobile">Contact Mobile</label>
                      		<input type="text" name="contact_mobile" id="contact_mobile" class="form-control" readonly="">
                    	</div>
				  	</div>
                  	<div class="col-lg-3">
						<div class="form-group">
                      		<label for="req_phone">Phone</label>
                      		<input type="text" name="req_phone" id="req_phone" class="form-control">
                    	</div>
				  	</div>
				</div>
				<div class="col-lg-12">
					<div class="col-lg-3">
						<div class="form-group"> <label for="loa_files">Attachment</label>
							 <input type="file" name="loa_files" id="loa_files" class="form-control"> 
						</div>
					</div>
				</div>
			</fieldset>
		<?php } ?>

			<?php
				if(isset($_GET['unique_id'])){ 
			?>

						
			<fieldset>
                <legend><h5><b>Requisition Form:</b></h5></legend>
				<div class="col-lg-12">
                    <div class="col-lg-3">
						<div class="form-group">
	                      <label for="reqno">Requisition No</label>
					<?php 
						$unid = $_GET['unique_id'];
						$req = mysqli_query($con, "SELECT x.*, z.`pname`, y.`id` as prid, b.`fullname`, b.`id` as peid, c.`spname`, c.`id` as spid, d.`organisation` FROM `prj_local_purchase` x, `prj_order` y, `prj_project` z, `mstr_emp` b, `prj_subproject` c, `prj_organisation` d WHERE x.`unique_id` = $unid AND x.`project_name` = y.`id` AND y.`project_name` = z.`id` AND x.`sp_id` = c.`id` AND x.`org_id` = d.`id` AND x.`req_person` = b.`id` AND x.`status` = '1' ");
						$fetc = mysqli_fetch_object($req);
					?>                     
						<input type="text" class="form-control" name="reqno" id="reqno" value="<?php echo $fetc->reqno; ?>" readonly>
	                    
						</div>
					</div>

					
					<div class="col-lg-3">	
						<div class="form-group"> 
							<label for="req_date">Requisition Date</label>
							<div class='input-group date' id='datetimepicker1'>
								<input type="text" class="form-control" name="req_date" id="req_date" value="<?php echo $fetc->req_date ; ?>" readonly>
								<span class="input-group-addon">
			                        <span class="glyphicon glyphicon-calendar"></span>
			                    </span>
		                   	</div>
						</div>
					</div>
					<div class="col-lg-3">
						<div class="form-group">
	                      <label for="project_name">Project Name</label>
						  	<select name="project_name" id="project_name" class="form-control" readonly>
						  		<?php echo "<option value='" . $fetc->prid ."'>" . $fetc->pname."</option>";
								?>
							</select>
							<input type="hidden" name="prj_id" id="prj_id" value="<?php echo $_GET['id']; ?>">
	                    </div>
					</div>
					<div class="col-lg-3">
						<div class="form-group">
	                      <label for="sproject_name">Sub-Project Name</label>
						  	<select name="sp_id" id="sp_id" class="form-control" readonly>
						  		<?php echo "<option value='" . $fetc->spid ."'>" . $fetc->spname."</option>";
								?>
							</select>
	                    </div>
					</div>
				</div>


<?php
$uid = $_GET['unique_id'];
if(isset($_GET['unique_id'])) { ?>

	<div class="col-lg-12">
		<legend><h5><b>Material Details:</b></h5></legend>
		<div class="form-group" id="add"><br>
			<button id="addrem" class="btn btn-xs btn-primary add" style="float: right;">+</button>
		</div>
		<table class="table table-bordered table-hover">
	        <thead>
	          <tr>
	            <th>Material Name</th>
	            <th>UOM</th>          
	            <th>Quantity</th>
	            <th>Unit Price</th>
	            <th>Total Amount</th>
	            <th>GST</th>
	            <th>Total GST Value</th>
	            <th>Total Value</th>
	          </tr>
	        </thead>
<tbody class="fieldGroup">
<?php   
                          	
$sql_fetchs = mysqli_query($con,"SELECT x.*, y.`req_type` FROM `prj_local_purchase_matrl` x,`prj_local_purchase` y WHERE x.`unique_id` = $uid AND x.`unique_id` = y.`unique_id`   AND x.`status`='1'");

    $i = 1;
    $m = 1;
                          		// $fetchs = mysqli_fetch_object($sql_fetchs);

                          	while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
                        ?>

                        
                        	<tr>
                        		<td>
                        		<input type="text" name="mtrl_name[]" id="material_name" class="form-control" value="<?php echo $fetchs->material_name; ?>" readonly>
						          <input type="hidden" class="form-control" id="material_type<?php echo $i; ?>" name="material_type[]" value="<?php echo $fetchs->material_type; ?>" >
								<input type="hidden" class="form-control" id="material_id<?php echo $i; ?>" name="material_id[]"  value="<?php echo $fetchs->material_id; ?>">

						        </td>
						        <td><input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $fetchs->uom; ?>" readonly></td>
						        <td><input type="text" name="qty[]" id="qty" class="form-control" value="<?php echo $fetchs->final_qty; ?>" <?php if($fetchs->req_type != 'Manually'){echo 'readonly';} ?> onkeyup="getValues();">
						        	<input type="hidden" name="specs[]" id="specs" class="form-control" value="<?php echo $fetchs->specs; ?>" readonly>
						        </td>
						        <td><input type="text" name="unit_price[]" id="unit_price" class="form-control" value="<?php echo $fetchs->unit_price; ?>" readonly onkeyup="getValues();"></td>
						        <td><input type="text" name="total_amnt[]" id="total_amnt" class="form-control" value="<?php echo $fetchs->total_amnt; ?>" readonly></td>
						        <td><input type="text" name="gst[]" id="gst" class="form-control" value="<?php echo $fetchs->gst; ?>" readonly onkeyup="getValues();"></td>
						        <td><input type="text" name="total_gst[]" id="total_gst" class="form-control" value="<?php echo $fetchs->total_gst; ?>" readonly></td>
						        <td><input type="text" name="total_value[]" id="total_value" class="form-control" value="<?php echo $fetchs->total_value; ?>" readonly>
						        <input type="hidden" class="form-control" id="matrledit_id<?php echo $i; ?>" name="matrledit_id[]" value="<?php echo $fetchs->id; ?>" >

						        </td>
                        	</tr>
                        

                        <?php
	                            $i++; 
	                            $m++;
	                            } }
	                        ?>
					</tbody>
	                        <script>
          
          function getValues() {
            var qty = 0;
            var unit_price = 0;
            var gst=0;
            var obj = document.getElementsByTagName("input");
            
            for(var i=0; i<obj.length; i++) {
              if(obj[i].name == "qty[]"){ 
                var qty = obj[i].value;
              }

              if(obj[i].name == "unit_price[]"){
                var rate = obj[i].value;
              }

              if(obj[i].name == "gst[]"){
                var gst_percent= obj[i].value;
              }
              if(obj[i].name == "total_amnt[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = (qty*rate).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }

              if(obj[i].name == "total_gst[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = ((qty*rate*gst_percent)/100).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }

              if(obj[i].name == "total_value[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = ((qty*rate)+((qty*rate)*gst_percent/100)).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }
            }
          }
        </script>
	            </table>
	</div>

	<?php
		$unq_site = $_GET['unique_id'];
		$fsite = mysqli_query($con,"SELECT * FROM `prj_requisition_sites` WHERE unique_id = $unq_site ");
		while($ftchst = mysqli_fetch_object($fsite)){
	?>
    <input type="hidden" name="site_name[]" id="site_name" value="<?php echo $ftchst->site_name; ?>">
<?php } ?>

                <div class="col-lg-12">
                	<div class="col-lg-4">
		              <div class="form-group">
		                <label for="">Organisation</label>
		                <select name="org_id" id="org_id" class="form-control">
		                	<?php 
								$unqi = $_GET['unique_id'];
								$qrt = mysqli_query($con,"SELECT y.* FROM `prj_local_purchase` x, `prj_organisation` y WHERE x.unique_id = $unqi AND x.org_id = y.id AND x.status = '1' ");
								$fetcs = mysqli_fetch_object($qrt);
		                		echo "<option value='" . $fetcs->id ."'>" . $fetcs->organisation."</option>";
							?>	              
							<option value="">Select Organisation</option>
							
							<?php 
								$qrt1 = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE status = '1' ");
								while($fetcs1 = mysqli_fetch_object($qrt1)){
									echo "<option value='" . $fetcs1->id ."'>" . $fetcs1->organisation."</option>";
								}
							?>
		                </select>
		              </div>
		            </div>
                </div>
				
			<?php
				$unq = $_GET['unique_id'];
				$sel = "SELECT x.*, a.fullname FROM `prj_local_purchase` x,  mstr_emp a WHERE x.`unique_id` = $unq AND x.req_person = a.id   AND x.`status`= '1'	";
				$res = mysqli_query($con,$sel); 
				$ftchsm = mysqli_fetch_object($res);
			?>
				<div class="col-lg-12" style="margin-top: 40px;"><br>
				  	<div class="col-lg-3">
						<div class="form-group">
                      		<label for="req_address">Delivery Address</label>
                      		<textarea name="req_address" id="req_address" class="form-control" style="resize: none;" placeholder="Enter Delivery Address"><?php echo $ftchsm->req_address ; ?></textarea>
                    	</div>
                  	</div>
                  	<div class="col-lg-3">
						<?php
							$sel = "SELECT * from mstr_emp WHERE status= '1'	";
							$res = mysqli_query($con,$sel); 
						?>
						<div class="form-group">
							<label for="req_person">Contact Person</label>
						  	<select name="req_person" id="req_person" class="form-control">
						  		<?php echo "<option value='" . $ftchsm->req_person ."'>" . $ftchsm->fullname."</option>";
									?>
						  		<option value="">Select Contact Person</option>
								<?php while ($row = mysqli_fetch_array($res)) { ?>
									<?php echo "<option value='" . $row['id'] ."'>" . $row['fullname']."</option>";
								} ?>
							</select>
						</div>
                  	</div>
                  	<div class="col-lg-3">
						<div class="form-group">
                      		<label for="contact_mobile">Contact Mobile</label>
                      		<input type="text" name="contact_mobile" id="contact_mobile" class="form-control" value="<?php echo $ftchsm->contact_mobile ; ?>" readonly>
                    	</div>
				  	</div>
                  	<div class="col-lg-3">
						<div class="form-group">
                      		<label for="req_phone">Phone</label>
                      		<input type="text" name="req_phone" id="req_phone" class="form-control" value="<?php echo $ftchsm->req_phone ; ?>">
                    	</div>
				  	</div>
				  	<input type="hidden" name="uni" id="uni" value="<?php echo $ftchsm->unique_id; ?>">
				  	<input type="hidden" name="id" id="id" value="<?php echo $ftchsm->id; ?>">
				</div>
				<div class="col-lg-12">
					<div class="col-lg-3">
						<div class="form-group"> <label for="loa_files">Attachment</label>
							<?php if (isset($_GET['unique_id'])){ ?> <input type="text" class="form-control" name="upd_loa" id="upd_loa" value="<?php echo $rowupd['loa_file']; ?>" readonly>
							<?php } ?> <input type="file" name="loa_files" id="loa_files" class="form-control"> 
						</div>
					</div>
				</div>
			</fieldset>
			<script type="text/javascript">
				$(document).ready(function () {
			        $('#req_person').selectize({
			          sortField: 'text'
			        });
						getEmpdetails();
			    });

			</script>

			<?php 
				} 
			?>

			<div class="col-lg-12" style="margin-top: 40px;">
			   <input type="submit" name="<?php if(isset($_GET['unique_id'])){echo "upreqsbmt";} else{echo "reqsbmt";}?>" id="reqsbmt"
			   value="<?php if(isset($_GET['unique_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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

$("#org_id").change(function() { 
    var org = $("#org_id").val();
    if(org != "") {
      $.ajax({
        url:"check_addrs.php",
        data:{o_id:org},
        type:'POST',
        success:function(response) {
          var resp = $.trim(response);
          $("#bill_addrss_id").html(resp);
        }
      });
    } 
      else if(org == ""){
      $("#bill_addrss_id").html('<option value="">--Select--</option>');

    }
});
</script>
<script>

$("#org_id").change(function() { 
    var org = $("#org_id").val();
    if(org != "") {
      $.ajax({
        url:"check_addrs.php",
        data:{or_id:org},
        type:'POST',
        success:function(response) {
          var resp = $.trim(response);
          $("#ship_addrss_id").html(resp);
        }
      });
    } 
            else if(org == ""){
      $("#ship_addrss_id").html('<option value="">--Select--</option>');
       $("#bill_bind").html('');
        $("#ship_bind").html('');

    }
});
</script>
<script>

$("#bill_addrss_id").change(function() { 
    var bill = $("#bill_addrss_id").val();
    if(bill != "") {
      $.ajax({
        url:"check_addrs.php",
        data:{bill_id:bill},
        type:'POST',
        success:function(response) {
          var resp = $.trim(response);
          $("#bill_bind").html(resp);
        }
      });
    } 
    else if(bill == ""){
      $("#bill_bind").html('');

    }
});
</script>

<script>

$("#ship_addrss_id").change(function() { 
    var ship = $("#ship_addrss_id").val();
    if(ship != "") {
      $.ajax({
        url:"check_addrs.php",
        data:{ship_id:ship},
        type:'POST',
        success:function(response) {
          var resp = $.trim(response);
          $("#ship_bind").html(resp);
        }
      });
    } else if(ship == ""){
      $("#ship_bind").html('');

    }
});
</script>

<script>
	$(document).ready(function(){
		$('#supply').hide();
		$('#myform input[type=radio]').on('change', function(event) {
			var result1 = $("input[type='radio']:checked").val();
			if(result1 == 'BM (Supply)'){
				$('#supply').show();
			  	$('#addbom').show();
			  	$('#addbomnew').hide();
			  	$('#addMat').hide();
			  	$('#manual').hide();

			}else{
			  	$('#supply').hide();
			}
		});
	});
</script> 

<script>
		
	$(document).ready(function () {
        $('#req_person').selectize({
          sortField: 'text'
        });
        $('#req_person').on('change', function(event) {
			getEmpdetails();
		});
    });

      function getbalance(str)
	    {
	      var qty=$('#req_qty'+str).val();
	      var qty_pend=$('#qty_pend'+str).val();
	      if(Number(qty)>Number(qty_pend)){
	        alert('Qty Approve should not grater than qty pending ');
	        $('#req_qty'+str).val('');
	        $('#bal'+str).html('');
	      }
	      else{
	        var bal=qty_pend-qty;
	        $('#bal'+str).html(bal);
	        var totamt=0;
	      	$( ".addtls" ).each(function() {
			   totamt += +$(this).val();
			}); 

			$('#total_amt').val(totamt);
	      }
	      
	    }
	    function getEmpdetails()
	    {
	    	var req_person = $('#req_person').val();
		  	if(req_person != ''){
		  		 $.ajax({
			        url:"get_employee_details.php",
			        data:{contact_person:req_person},
			        type:'POST',
			        success:function(response) {
			          var resp = JSON.parse(response);
			          $("#contact_mobile").val(resp['emp_contact']);
			        }
			      });
		  	}else{
		  		$('#contact_mobile').val('');
		  	}
	    }

	   
       function SetSubworkNew()
    	{ 
           	var subwrk=$("#sub_work").val();
	    	var subwrkindex=$("#sub_work").prop('selectedIndex');
            if(subwrk!=''){
              $('#sub_work_new').prop('selectedIndex', subwrkindex).addClass('cursor');
              $('.bmwork').hide();
            }
            else{
              $('#sub_work_new').val('');
            }
          }
	     
	    function ValidateNumberOnly()
	    {
	    if ((event.keyCode < 48 || event.keyCode > 57)) 
	    {
	       event.returnValue = false;
	    }
	    }
</script>


<script src="chosen/chosen.jquery.js" type="text/javascript"></script>
  	<!-- init.js called after the DOM load -->
<script src="chosen/init.js" type="text/javascript" charset="utf-8"></script>

</body>
</html>
