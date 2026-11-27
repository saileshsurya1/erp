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

# Linked Page(s): getbom.php, getbom_site_add.php, getwrk_site.php, refreshform_add.php, ftch_mtrl_add.php, check_addrs.php,getwrk_site_manual_add.php,fetch_habitatwise_material_add.php
# Database Tables: prj_requisition, prj_requisition_bom, prj_requisition_sites, prj_req_approval

-->

<?php
	if(isset($_GET['id'])){
		$_SESSION['UNIQUE'] = date("Ymdhis");
		$_SESSION['PRJ_ID'] = $_GET['id'];
	}
?>


<?php
date_default_timezone_set("Asia/Calcutta");
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

$history="-1";
$prsnid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['reqsbmt'])) // Add query
{

	$last_id_qry = mysqli_query($con,"SELECT `reqno` FROM `prj_requisition` WHERE project_type = 'EPC' order by `id` DESC limit 1;");
	$count = mysqli_num_rows($last_id_qry);
	 
	 if($count >= 1) {
	$get_last_id = mysqli_fetch_object($last_id_qry);
	$req_auto_id = $get_last_id->reqno+1;
	 } else {
	$req_auto_id = 1;
	 }

	$reqno = $req_auto_id;
	$bms = $_POST['bms'];
	$prj_type = 'EPC';
	$placed_by = $_SESSION['ERP_SESS_ID'];
	$req_date = $_POST['req_date'];
	$project_name = $_POST['project_name'];
	$sp_id = $_POST['sp_id'];
	$org_id = $_POST['org_id'];
	$billing_address_name = $_POST['bill_addrss_id'];
	$billing_address = $_POST['billing_address'];
	$shipping_address_name = $_POST['ship_addrss_id'];
	$shipping_address = $_POST['shipping_address'];
	$req_address = mysqli_real_escape_string($con,$_POST['req_address']);
	$sub_work = $_POST['sub_work'];
	$sub_work_new = $_POST['sub_work_new'];
	$req_person = $_POST['req_person'];
	$req_phone = $_POST['req_phone'];
	$created_on = date('Y-m-d H:i:s');
	$random = date("Ymdhis");

	$query = "INSERT INTO `prj_requisition` (`reqno`, `req_type`, `project_type`, `placed_by`, `req_date`,`project_name`, `sp_id`, `sub_work`, `sub_work_new`, `org_id`, `billing_address_name`, `billing_address`, `shipping_address_name`, `shipping_address`, `req_address`, `req_person`, `req_phone`, `unique_id`, `created_on`, `status`) VALUES ('$reqno', '$bms', '$prj_type', '$placed_by', '$req_date','$project_name', '$sp_id', '$sub_work', '$sub_work_new', '$org_id', '$billing_address_name', '$billing_address', '$shipping_address_name', '$shipping_address', '$req_address', '$req_person', '$req_phone', '$random' ,'$created_on', '1')";

	$sql = mysqli_query($con , $query);
	$lstid=mysqli_insert_id($con);

	if ($sql) {
		if(isset($_POST['choose_mat']) && ($_POST['bms'] == 'BM (Supply)')){
	  		$nm = count($_POST['choose_mat']);
	  		for ($i=0; $i <$nm ; $i++) {  
	  			$numat = $_POST['choose_mat'][$i];

	        	$material_name = $_POST["material_name$numat"];
	        	$uom = $_POST["uom$numat"];
				$nos = $_POST["nos$numat"];
	        	$specs = $_POST["specs$numat"];
	        	$final_qty = $_POST["qty$numat"];
	        	$unit_price = $_POST["unit_price$numat"];
	        	$total_amnt = $_POST["total_amnt$numat"];
	        	$gst = $_POST["gst$numat"];
	        	$total_gst = $_POST["total_gst$numat"];
	        	$total_value = $_POST["total_value$numat"];

	    		$new_query = "INSERT INTO `prj_requisition_bom` (`reqno`, `material_name`, `uom`, `nos`, `specs`, `final_qty`, `unit_price`, `total_amnt`, `gst`, `total_gst`, `total_value`, `unique_id`, `status`, `created_on`) VALUES ('$reqno' , '$material_name', '$uom', '$nos', '$specs', '$final_qty', '$unit_price', '$total_amnt', '$gst', '$total_gst', '$total_value', '$random', '1', '$created_on')";

	   	 		$new_sql = mysqli_query($con, $new_query);
			}
		}else{

			$nmt = count($_POST['material_name']);
			//echo $nmt;
	  		for ($i=0; $i <$nmt ; $i++) {  

	        	$material_name = $_POST['material_name'][$i];
	        	$uom = $_POST['uom'][$i];
	        	$specs = $_POST['specs'][$i];
	        	$final_qty = $_POST['qty'][$i];
	        	$unit_price = $_POST['unit_price'][$i];
	        	$total_amnt = $_POST['total_amnt'][$i];
	        	$gst = $_POST['gst'][$i];
	        	$total_gst = $_POST['total_gst'][$i];
	        	$total_value = $_POST['total_value'][$i];

	    		$new_query = "INSERT INTO `prj_requisition_bom` (`reqno`, `material_name`, `uom`, `specs`, `final_qty`, `unit_price`, `total_amnt`, `gst`, `total_gst`, `total_value`, `unique_id`, `status`, `created_on`) VALUES ('$reqno' , '$material_name', '$uom', '$specs', '$final_qty', '$unit_price', '$total_amnt', '$gst', '$total_gst', '$total_value', '$random', '1', '$created_on')";

	   	 		$new_sql = mysqli_query($con, $new_query);
			}
		}

		if($_POST['bms'] == 'BM (Supply)'){

			$site = count($_POST['habitat_name']);
			for($m=0;$m<$site;$m++){
				$site_name = $_POST['habitat_name'][$m];
				$req_qty = $_POST['req_qty'][$m];
				$location_id =$_POST['location_id'][$m];
				if($req_qty!='')
				{

				$site_insert = mysqli_query($con,"INSERT INTO `prj_requisition_sites` (`unique_id`, `site_name`,`bms_id`,location_id) VALUES ('$random', '$site_name','$sub_work','$location_id)");
				}

			}
			//insert habitat wise site qty in requisition
			$reqnm = count($_POST['req_qty']);
			$created_by=$_SESSION['ERP_SESS_ID'];
			$bms_supply = $_POST['bms_supply'];
			$bms_work = $_POST['bms_work'];

			for($r=0;$r<$reqnm;$r++){
				$req_qty = $_POST['req_qty'][$r];
				$bid = $_POST['block_id'][$r];
				$gid = $_POST['gp_id'][$r];
				$vid = $_POST['v_id'][$r];
				$habitat = $_POST['habitat_name'][$r];
				$location_id =$_POST['location_id'][$r];
				if($req_qty!='')
				{
				$site_insert3 = mysqli_query($con,"INSERT INTO `prj_requisition_habitat_qty` (`req_id`,`unique_id`, `date`,`bms_supply`,`bms_work`,`bid`,`gid`,`vid`,`habitatname`,location_id,`req_qty`,`created_by`,`created_on`,`status`) VALUES ('$lstid','$random', '$req_date','$bms_supply','$bms_work','$bid','$gid','$vid','$habitat','$location_id',$req_qty','$created_by', '$created_on','1')");
				}

			}

		}else{

			$sitem = count($_POST['site_namem']);
			for($ms=0;$ms<$sitem;$ms++){
				$site_name = $_POST['site_namem'][$ms];
			    $location_id =$_POST['location_id'][$ms];

				$site_insertnew = mysqli_query($con,"INSERT INTO `prj_requisition_sites` (`unique_id`, `site_name`,`bms_id`,location_id) VALUES ('$random', '$site_name','$sub_work','$location_id')");

			}

			//insert habitat wise site qty in requisition
			$reqnm = count($_POST['req_qty']);
			$created_by=$_SESSION['ERP_SESS_ID'];
			$bms_supply = $_POST['bms_supply'];
			$bms_work = $_POST['bms_work'];

			for($r=0;$r<$reqnm;$r++){
				$req_qty = $_POST['req_qty'][$r];
				$bid = $_POST['block_id'][$r];
				$gid = $_POST['gp_id'][$r];
				$vid = $_POST['v_id'][$r];
				$habitat = $_POST['site_namem'][$r];
				$location_id =$_POST['location_id'][$r];
				if($req_qty!='')
				{
				$site_insert3 = mysqli_query($con,"INSERT INTO `prj_requisition_habitat_qty` (`req_id`,`unique_id`, `date`,`bms_supply`,`bms_work`,`bid`,`gid`,`vid`,`habitatname`,location_id,`req_qty`,`created_by`,`created_on`,`status`) VALUES ('$lstid','$random', '$req_date','$bms_supply','$bms_work','$bid','$gid','$vid','$habitat','$location_id','$req_qty','$created_by', '$created_on','1')");
				}

			}

		}
	}

	

	$req_approve = mysqli_query($con, "INSERT INTO `prj_req_approval`(`unique_id`, `reqno`, `approve`,`current_stage`, `created_on`, `status`) VALUES ('$random', '$reqno', '0','0', '$created_on', '1') ");

	 
    
	if($sql) {

		$squeryl = mysqli_query($con,"INSERT INTO `prj_req_aprrove`(`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `approve_status`, `apprvstage_no`, `ip_address`, `color`) VALUES ('$lstid','Request Raised','$prsnid','$created_on','0','Request Raised','0','$ip_address','color:orange')");

		$msg="Requisition Added Successfully.";
		include_once('Telegram/server/ReqTlgrm.php'); // Telegram Notification
		$history="-2";
		//header( "refresh:3;url=view_orders.php" );
	}	
}
?>

<?php
if(isset($_POST['upreqsbmt'])) // Add query
{

	$delete1 = mysqli_query($con, "DELETE FROM `prj_requisition_bom` WHERE `unique_id` = '$_GET[unique_id]'");
	$delete2 = mysqli_query($con, "DELETE FROM `prj_requisition_sites` WHERE `unique_id` = '$_GET[unique_id]'");
	$delete3 = mysqli_query($con, "DELETE FROM `prj_req_approval` WHERE `unique_id` = '$_GET[unique_id]'");

	$updunq = $_GET['unique_id'];

	$reqno = $_POST['reqno'];
	$bms = $_POST['bms'];
	$placed_by = $_SESSION['ERP_SESS_ID'];
	$req_date = $_POST['req_date'];
	$project_name = $_POST['project_name'];
	$sp_id = $_POST['sp_id'];
	$org_id = $_POST['org_id'];
	$billing_address_name = $_POST['bill_addrss_id'];
	$billing_address = $_POST['billing_address'];
	$shipping_address_name = $_POST['ship_addrss_id'];
	$shipping_address = $_POST['shipping_address'];
	$req_address = mysqli_real_escape_string($con,$_POST['req_address']);
	$sub_work = $_POST['sub_work'];
	$sub_work_new = $_POST['sub_work_new'];
	$req_person = $_POST['req_person'];
	$req_phone = $_POST['req_phone'];
	$created_on = date('Y-m-d H:i:s');
	$random = $_POST['uni'];;

	$query = "UPDATE `prj_requisition` SET `reqno`='$reqno',`req_type`='$bms',`placed_by`='$placed_by',`req_date`='$req_date',`project_name`='$project_name',`sp_id`='$sp_id',`sub_work`='$sub_work', `sub_work_new` = '$sub_work_new', `org_id`='$org_id',`billing_address_name`='$billing_address_name',`billing_address`='$billing_address',`shipping_address_name`='$shipping_address_name',`shipping_address`='$shipping_address',`req_address`='$req_address',`req_person`='$req_person',`req_phone`='$req_phone',`created_on`='$created_on',`unique_id`='$random',`status`='1' WHERE `unique_id` = $updunq";

	$sql = mysqli_query($con , $query);

	if ($sql) {
		if(isset($_POST['choose_mat']) && ($_POST['bms'] == 'BM (Supply)')){
	  		$nm = count($_POST['choose_mat']);
	  		for ($i=0; $i <$nm ; $i++) {  
	  			$numat = $_POST['choose_mat'][$i];

	        	$material_name = $_POST["material_name$numat"];
	        	$uom = $_POST["uom$numat"];
	        	$specs = $_POST["specs$numat"];
	        	$final_qty = $_POST["qty$numat"];
	        	$unit_price = $_POST["unit_price$numat"];
	        	$total_amnt = $_POST["total_amnt$numat"];
	        	$gst = $_POST["gst$numat"];
	        	$total_gst = $_POST["total_gst$numat"];
	        	$total_value = $_POST["total_value$numat"];

	    		$new_query = "INSERT INTO `prj_requisition_bom` (`reqno`, `material_name`, `uom`, `specs`, `final_qty`, `unit_price`, `total_amnt`, `gst`, `total_gst`, `total_value`, `unique_id`, `status`, `created_on`) VALUES ('$reqno' , '$material_name', '$uom', '$specs', '$final_qty', '$unit_price', '$total_amnt', '$gst', '$total_gst', '$total_value', '$random', '1', '$created_on')";

	   	 		$new_sql = mysqli_query($con, $new_query);
			}
		}else{

			$nmt = count($_POST['material_name']);
			//echo $nmt;
	  		for ($i=0; $i <$nmt ; $i++) {  

	        	$material_name = $_POST['material_name'][$i];
	        	$uom = $_POST['uom'][$i];
	        	$specs = $_POST['specs'][$i];
	        	$final_qty = $_POST['qty'][$i];
	        	$unit_price = $_POST['unit_price'][$i];
	        	$total_amnt = $_POST['total_amnt'][$i];
	        	$gst = $_POST['gst'][$i];
	        	$total_gst = $_POST['total_gst'][$i];
	        	$total_value = $_POST['total_value'][$i];

	    		$new_query = "INSERT INTO `prj_requisition_bom` (`reqno`, `material_name`, `uom`, `specs`, `final_qty`, `unit_price`, `total_amnt`, `gst`, `total_gst`, `total_value`, `unique_id`, `status`, `created_on`) VALUES ('$reqno' , '$material_name', '$uom', '$specs', '$final_qty', '$unit_price', '$total_amnt', '$gst', '$total_gst', '$total_value', '$random', '1', '$created_on')";

	   	 		$new_sql = mysqli_query($con, $new_query);
			}
		}

		if($_POST['bms'] == 'BM (Supply)'){

			$site = count($_POST['site_name']);
			for($m=0;$m<$site;$m++){
				$site_name = $_POST['site_name'][$m];

				$site_insert = mysqli_query($con,"INSERT INTO `prj_requisition_sites` (`unique_id`, `site_name`) VALUES ('$random', '$site_name')");
			}
		}else{

			$sitem = count($_POST['site_namem']);
			for($m=0;$m<$sitem;$m++){
				$site_name = $_POST['site_namem'][$m];

				$site_insert = mysqli_query($con,"INSERT INTO `prj_requisition_sites` (`unique_id`, `site_name`) VALUES ('$random', '$site_name')");
			}

		}
	}
	$req_approve = mysqli_query($con, "INSERT INTO `prj_req_approval` (`unique_id`, `reqno`, `approve`, `created_on`, `status`) VALUES ('$random', '$reqno', '0', '$created_on', '1') ");

	if($sql) {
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
   
    <title><?php if(isset($_GET['id'])) { echo "Requisition "; } else { echo "Update Additional Requisition " ;} ?> : Suryam Group</title>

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
		})
	</script>

	

	<script>
	    $(document).ready(function() {
	    	$("[id='bms']").click(function(){
	    		var bms = $("input[type='radio']:checked").val();
	    		//alert(bms);
	    		if(bms == 'BM (Supply)'){
	    			$("#vw_mat").hide();
	    			//Ajax call for bom
	    			SetSubworkNew();
	    			var sub_work_id = $('#sub_work').val();
		        	var sub_work_new = $('#sub_work_new').val();
		        	var project_id = $("#project_name").val();
		        	var sp_id = $("#sp_id").val();
		       		var bms = $("input[type='radio']:checked").val();
		        	if(project_id && sub_work_id != "" && sub_work_new!="") {
		          		$.ajax({
		           			url:"getbom.php",
		            		data:{s_id:sub_work_id,p_id:project_id,spj:sp_id,bms_nm:bms},
		            		type:'POST',
	            			success:function(response) {
	              				var resp = $.trim(response);
	              				$("#addbom").html(resp);


	            			}
		          		});
		        	}
			      	
			    }else{
			      	$("#vw_mat").show();
			      	$("#addbom").html('');
			    }
		  	});
		  	$("#sub_work,#sub_work_new").change(function() {

		  		var bms = $("input[type='radio']:checked").val();
	    		if(bms == 'BM (Supply)'){
	    			SetSubworkNew();
		        	var sub_work_id = $('#sub_work').val();
		        	var sub_work_new = $('#sub_work_new').val();
		        	var project_id = $("#project_name").val();
		        	var sp_id = $("#sp_id").val();
		       		var bms = $("input[type='radio']:checked").val();
		        	if(project_id && sub_work_id != "" && sub_work_new!="") {
		          		$.ajax({
		           			url:"getbom.php",
		            		data:{s_id:sub_work_id,p_id:project_id,spj:sp_id,bms_nm:bms},
		            		type:'POST',
	            			success:function(response) {
	              				var resp = $.trim(response);
	              				$("#addbom").html(resp);


	            			}
		          		});
		        	}
		        	}
		      	});
	    });
	</script>



	<script>
	    $(document).ready(function() {
	    	$("[id='bms']").click(function(){
		    	var bms = $("input[type='radio']:checked").val();
		    	//alert(bms);
		    	if(bms == 'Additional'){
		    		$("#testd").text('0');
					$('#site_name').html('');
					SetSubworkNew();
					var sub_work = $('#sub_work').val();
					var sub_work_new = $('#sub_work_new').val();
					var prjw = $("#project_name").val();
					var subp = $("#sp_id").val();
					if(sub_work != "" && sub_work_new!="") {
						$.ajax({
							url:"getwrk_site_manual_add.php",
							data:{sb_id:sub_work,sbw_id:sub_work_new,prj_id:prjw,sp:subp},
							type:'POST',
							 beforeSend: function(){
							    $('#site_name').html("Loading...");
							  },
							success:function(response) {
								var resp = $.trim(response);
								$("#site_name").html(resp);

								$('#Modal').click();
							}
						});
					} 


			  	}
		  	});


	    });
	    $(document).on('click','.site_manual',function(e) {
	    //$(".site_manual").click(function() { 
	      		//var site = $('.site_manual:checked').serialize();
	      		var ids = new Array();
			      $('input[name="choose_site[]"]:checked').each(function(){
			         ids.push($(this).val());
			      });
			      //alert(ids.length);
			      if(ids.length==0)
			      {
			      	alert('Please select atleast one site.');
			      	return false;
			      }
			    var site = ids;
	        	var sub_work_id = $("#sub_work").val();
	        	var project_id = $("#project_name").val();
				var unq = $("#unq").val();
	        	var sp_id = $("#sp_id").val();
	       		var bms = $("input[type='radio']:checked").val();
	        	if(project_id && sub_work_id != "") {
	          		$.ajax({
	           			url:"getbom_site_add.php",
			            data:{s_id:sub_work_id,p_id:project_id,spj:sp_id,bms_nm:bms,sitenm:site,unqi:unq},
			            type:'POST',
			            success:function(response) {
	              			var resp = $.trim(response);
	              			$("#addbomnew").html(resp);
	              			$('#Modal2').click();
	            		}
	          		});
	        	}
	      	});
	   
	</script>

	<script>
	    $(document).ready(function() {
	    	$("[id='bms']").click(function(){
		    	var bms = $("input[type='radio']:checked").val();
		    	//alert(bms);
		    	if(bms == 'Additional'){
		    		$("#vw_dtls").show();
			      	$("#select1").click(function() { 
			      		var site = $("#site_namem").val();
			        	var sub_work_id = $("#sub_work").val();
			        	var project_id = $("#project_name").val();
						var unq = $("#unq").val();
			        	var sp_id = $("#sp_id").val();
			       		var bms = $("input[type='radio']:checked").val();
			        	if(project_id && sub_work_id != "") {
			          		$.ajax({
			           			url:"getbom_site.php",
					            data:{s_id:sub_work_id,p_id:project_id,spj:sp_id,bms_nm:bms,sitenm:site,unqi:unq},
					            type:'POST',
					            success:function(response) {
			              			var resp = $.trim(response);
			              			$("#addbomnew").html(resp);
			            		}
			          		});
			        	}
			      	});
			  	}
		  	});
	    });
	</script>




<script>
// Form Validation
$(document).ready(function(){
	
$("#reqsbmt").click(function(){

	var sub_work = $("#sub_work").val();
	var sub_work_new = $("#sub_work_new").val();
	//var site_name = $("#site_name").val();
	var org_id = $("#org_id").val();	
	var bms = $("#bms").val();
	var bill_addrss_id = $("#bill_addrss_id").val();
	var ship_addrss_id = $("#ship_addrss_id").val();
	var req_address = $("#req_address").val();
	var req_person = $("#req_person").val();
	var req_phone = $("#req_phone").val();


	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if ($('input[name="bms"]:checked').length == 0){
	$('#bms').css("border","2px solid #ec1313");
	alert("Select BMS Type");
	$('#bms').focus();
	return false;
	}

	else if( sub_work ==''){
	$('#bms').css("border","1px solid #D3D3D3");
	$('#sub_work').css("border","2px solid #ec1313");
	alert("Select BMS Supply");
	$('#sub_work').focus();
	return false;
	}

	else if( sub_work_new ==''){
	$('#bms,#sub_work').css("border","1px solid #D3D3D3");
	$('#sub_work_new').css("border","2px solid #ec1313");
	alert("Select BMS Work");
	$('#sub_work_new').focus();
	return false;
	}
	

	else if( org_id ==''){
	$('#bms,#sub_work,#sub_work_new').css("border","1px solid #D3D3D3");
	$('#org_id').css("border","2px solid #ec1313");
	alert("Select Organisation");
	$('#org_id').focus();
	return false;
	}

	else if( bill_addrss_id ==''){
	$('#bms,#sub_work,#sub_work_new,#org_id').css("border","1px solid #D3D3D3");

	$('#bill_addrss_id').css("border","2px solid #ec1313");
	alert("Select Billing Address");
	$('#bill_addrss_id').focus();
	return false;
	}
	else if( ship_addrss_id ==''){
	$('#bms,#sub_work,#sub_work_new,#org_id,#bill_addrss_id').css("border","1px solid #D3D3D3");

	$('#ship_addrss_id').css("border","2px solid #ec1313");
	alert("Select Shipping Address");
	$('#ship_addrss_id').focus();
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
                    <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Additional Requisition Details :"; } else { echo "Update Additional Requisition Details :" ;} ?></h4>
					<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the additional requisition form.</span>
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
		<form name="myform" method="post" class="forms-sample" id="myform">

			<?php
				if(!isset($_GET['unique_id'])){ ?>
			<fieldset>
                <legend><h5><b>Additional Requisition Form:</b></h5></legend>
				<div class="col-lg-12">
                    
					<div class="col-lg-3">	
						<div class="form-group"> 
							<label for="req_date">Requisition Date</label>
							<div class='input-group date' id='datetimepicker1'>
								<input type="text" class="form-control" name="req_date" id="req_date" placeholder="Enter Requisition Date" value="<?php echo date("Y-m-d"); ?>" readonly>
								<span class="input-group-addon">
			                        <span class="glyphicon glyphicon-calendar"></span>
			                    </span>
		                   	</div>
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

					<div class="col-lg-3">
						<div class="form-group">
							<label for="bms">BMS Type</label><br>
							<!-- <input type="radio" name="bms" id="bms" value="BM (Supply)"> <b>BM (Supply)</b>&nbsp;&nbsp; --> <input type="radio" name="bms" id="bms" value="Additional" > <b>Additional</b>
							
						</div>
					</div>
				</div>

				<div class="col-lg-12">
				
					<div class="col-lg-3">
						<?php
							$uni = $_GET['id'];	
							$spjk = $rows['spid'];
							$new = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid,a.`alias_name` FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Supply' AND FIND_IN_SET('$spjk',a.`sproject_id`) ORDER BY `sub_bms` ASC ";
							$ress = mysqli_query($con,$new);
						?>

						<div class="form-group">
							<label for="sub_work">BMS Supply</label>
							<select name="sub_work" id="sub_work" class="form-control">
						  		<option value="">Select Sub Work</option>
								<?php while ($row = mysqli_fetch_array($ress)) { 
									echo "<option value='" . $row['sid'] ."'>" . $row['sub_bms']." (".$row['alias_name'].") </option>";
								} ?>
							</select>
						</div>
					</div>

					<div class="col-lg-3">
						<?php
							$uni = $_GET['id'];
							$spjk = $rows['spid'];
							$new = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid,a.`alias_name` FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND FIND_IN_SET('$spjk',a.`sproject_id`) ORDER BY `sub_bms` ASC ";
							$ress = mysqli_query($con,$new);
						?>

						<div class="form-group">
							<label for="sub_work">BMS Work</label>
							<select name="sub_work_new" id="sub_work_new" class="form-control" readonly>
						  		<option value="">Select Sub Work</option>
								<?php while ($row = mysqli_fetch_array($ress)) { ?>
									<?php echo "<option value='" . $row['sid'] ."'>" . $row['sub_bms']." (".$row['alias_name'].")</option>";
								} ?>
							</select>
						</div>
					</div>

					<input type="hidden" name="unq" id="unq" value="<?php echo $_SESSION['UNIQUE']; ?>">
					<input type="hidden" name="prj_id" id="prj_id" value="<?php echo $_GET['id']; ?>">
					

					<div class="col-lg-3" id="supply">
						<div class="addSites">
							<div class="form-group">
		                      <!-- <label for="site_name">Site Name ( <span id="testd" style="color: red;font-weight: bold;font-size: 15px;"></span> Sites Selected )</label> -->
							  	<div id="site_nameq"></div>
		                    </div>
						</div>
						<!-- <button type="button" class="chosen-toggle select btn btn-success" id="select">Select all sites</button>
  						<button type="button" class="chosen-toggle deselect btn btn-danger" id="deselect">Deselect all sites</button> -->
					</div>


				<script>
						$(document).ready(function(){
							$('#select').click(function(){
								$('#site_name option').prop('selected', true).trigger('chosen:updated');
								$("#site_name").trigger('change');
								var slct = $("#site_name :selected").length;
								$("#testd").text(slct);
							});
							$('#deselect').click(function(){
								$("#site_name option:selected").removeAttr("selected").trigger('chosen:updated');
								$("#site_name").trigger('change');
								var slct = $("#site_name :selected").length;
								$("#testd").text(slct);
							});
						});
					</script> 

					<script>
					    $(document).ready(function() {
							$('#myform input[type=radio]').on('change', function(event) {
								var result = $("input[type='radio']:checked").val();
								if(result == 'BM (Supply)'){
									$('#supply').show();
								  	$('#addbom').show();

								  	$("#testd").text('0');
										$('#site_nameq').html('');
										SetSubworkNew();
										var sub_work = $('#sub_work').val();
										var sub_work_new = $('#sub_work_new').val();
										var prjw = $("#project_name").val();
										var subp = $("#sp_id").val();
										if(sub_work != "" && sub_work_new!="") {
											$.ajax({
												url:"getwrk_site.php",
												data:{sb_id:sub_work,sbw_id:sub_work_new,prj_id:prjw,sp:subp},
												type:'POST',
												 beforeSend: function(){
												    $('#site_nameq').html("Loading...");
												  },
												success:function(response) {
													var resp = $.trim(response);
													$("#site_nameq").html(resp);

													$('#Modal').click();
												}
											});
										}
								  	
									
								}
								else{
									$('#supply').hide();
								  	$('#addbom').hide();
								  	$('#site_nameq').html('');
								  	$('#addbom').html('');
								}
							});
							$("#sub_work,#sub_work_new").change(function() {
							var result = $("input[type='radio']:checked").val();
								if(result == 'BM (Supply)'){ 
										$("#testd").text('0');
										$('#site_nameq').html('');
										SetSubworkNew();
										var sub_work = $('#sub_work').val();
										var sub_work_new = $('#sub_work_new').val();
										var prjw = $("#project_name").val();
										var subp = $("#sp_id").val();
										if(sub_work != "" && sub_work_new!="") {
											$.ajax({
												url:"getwrk_site.php",
												data:{sb_id:sub_work,sbw_id:sub_work_new,prj_id:prjw,sp:subp},
												type:'POST',
												 beforeSend: function(){
												    $('#site_nameq').html("Loading...");
												  },
												success:function(response) {
													var resp = $.trim(response);
													$("#site_nameq").html(resp);

													$('#Modal').click();
												}
											});
										} 
									}
									});
							$("#sub_work,#sub_work_new").change(function() {
							var result = $("input[type='radio']:checked").val();
								if(result == 'Additional'){ 
										$("#testd").text('0');
										$('#site_name').html('');
										SetSubworkNew();
										var sub_work = $('#sub_work').val();
										var sub_work_new = $('#sub_work_new').val();
										var prjw = $("#project_name").val();
										var subp = $("#sp_id").val();
										if(sub_work != "" && sub_work_new!="") {
											$.ajax({
												url:"getwrk_site_manual_add.php",
												data:{sb_id:sub_work,sbw_id:sub_work_new,prj_id:prjw,sp:subp},
												type:'POST',
												 beforeSend: function(){
												    $('#site_name').html("Loading...");
												  },
												success:function(response) {
													var resp = $.trim(response);
													$("#site_name").html(resp);

													$('#Modal').click();
												}
											});
										} 
									}
									});
					    });
					</script>
					
					
					<div class="col-lg-4" id="manual">
						<div class="addSite">
							<div class="col-lg-10">
		                    	<?php
									$uni = $_GET['id'];	
									$new = "SELECT y.`habitatname` FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = '$uni' AND x.`unique_id` = y.`unique_id` AND x.`status` ='1' ";
									$ress = mysqli_query($con,$new); 
								?>

								<div class="form-group">
			                      <!-- <label for="site_name">Site Name ( <span id="testd1" style="color: red;font-weight: bold;font-size: 15px;"></span> Sites Selected )</label>
								  	<select name="site_namem[]" id="site_namem" data-placeholder="Choose Site..." class="form-control" multiple>
								  		
								  		<?php while ($rows = mysqli_fetch_assoc($ress)) {
								  		
								  		 echo "<option value='" . $rows['habitatname'] ."'>" . $rows['habitatname']."</option>";
										}?>
									</select> -->
									<div id="site_name"></div>
			                    </div>
			                <!-- <button type="button" class="chosen-toggle select btn btn-success" id="select1">Select all sites</button>
  							<button type="button" class="chosen-toggle deselect btn btn-danger" id="deselect1">Deselect all sites</button> -->
							</div>
						</div>
						<script>
							$(document).ready(function(){
								$("#site_namem").change(function(){
									$('#site_namem option').trigger('chosen:updated');
									var slct = $("#site_namem :selected").length;
									$("#testd1").text(slct);
								});
								$('#select1').click(function(){
									$("#addbomnew").show();
									$('#site_namem option').prop('selected', true).trigger('chosen:updated');
									//$("#site_namem").trigger('change');
									var dslct = $("#site_namem :selected").length;
									$("#testd1").text(dslct);
								});
								$('#deselect1').click(function(){
									$("#addbomnew").hide();
									$('#site_namem option:selected').prop('selected', false).trigger('chosen:updated');
									//$("#site_namem").trigger('change');
									var dslct = $("#site_namem :selected").length;
									$("#testd1").text(dslct);
								});
							});
						</script>
						<script>
							$(document).ready(function(){
								$('#manual select').chosen({width: "300px"});
							});
						</script>
					</div>
					
					
				</div>


				<div class="addbom" id="addbom" style="margin-top: 30px;">
					
				</div>

				
				<div id="show"></div>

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
					    var data = $("#addbomnew").find('*').serialize();
					    console.log(data);
					    var ids = new Array();
					    var qtys = new Array();
					      $('div .item').each(function(){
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
						        url: "refreshform_add.php",
						        success: function(e){
						            alert("Data Submitted Successfully");
						            $('#myModal2').hide();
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
				           url:"ftch_mtrl_add.php", 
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
			                <label for="bill_addrss_id">Billing Address</label>
			 
			                <select name="bill_addrss_id" id="bill_addrss_id" class="form-control">
			                                 <?php  if(isset($_GET['po_id'])) {

			                    $orgqry = mysqli_query($con,"SELECT y.`sname` FROM `pur_address` x,`prj_state` y WHERE x.`sid`=y.`id` AND y.`id`=".$ftch->bill_addrss_id);

			                    $orgfch = mysqli_fetch_object($orgqry);

			                    echo "<option value='" . $ftch->bill_addrss_id ."'>" . $orgfch->sname."</option>";


			                  } if(!isset($_GET['po_id'])) {?>
			          
			                 

			                <option value="">--Select--</option>
			               <?php } ?>
			              </select>
			              </div>
			            </div>
                  	<div class="col-lg-4" id="bill_bind">
                  		<!-- bind billing address -->
                  	</div>
                  </div>

                  	<div class="col-lg-12">
                  		<div class="col-lg-3">
		              <div class="form-group">
		                <label for="ship_addrss_id">Shipping Address</label>
		          
		                <select name="ship_addrss_id" id="ship_addrss_id" class="form-control">

		                <?php  if(isset($_GET['po_id'])) {

		                    $orgqry = mysqli_query($con,"SELECT y.`sname` FROM `pur_address` x,`prj_state` y WHERE x.`id`=y.`id` AND y.`id`=".$ftch->ship_addrss_id);

		                    $orgfch = mysqli_fetch_object($orgqry);

		                    echo "<option value='" . $ftch->ship_addrss_id ."'>" . $orgfch->sname."</option>";


		                } if(!isset($_GET['po_id'])) {?>
		                 

		                <option value="">--Select--</option>
		                <?php } ?>
		              </select>
		              </div>
		            </div>
                  	<div class="col-lg-4" id="ship_bind">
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
						$req = mysqli_query($con, "SELECT x.*, z.`pname`, y.`id` as prid, a.`sub_bms`, a.`id` as subid, b.`fullname`, b.`id` as peid, c.`spname`, c.`id` as spid, d.`organisation` FROM `prj_requisition` x, `prj_order` y, `prj_project` z, `prj_sub_bms` a, `mstr_emp` b, `prj_subproject` c, `prj_organisation` d WHERE x.`unique_id` = $unid AND x.`project_name` = y.`id` AND y.`project_name` = z.`id` AND x.`sp_id` = c.`id` AND x.`sub_work` = a.`id` AND x.`org_id` = d.`id` AND x.`req_person` = b.`id` AND x.`status` = '1' ");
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

				<div class="col-lg-12">
					<div class="col-lg-4">
						<div class="form-group">
							<label for="bms">BMS Type</label><br>
							<!-- <input type="radio" name="bms" id="bms" value="BM (Supply)" <?php if($fetc->req_type=="BM (Supply)") {echo "checked";}?>> <b>BM (Supply)</b>&nbsp;&nbsp; --> <input type="radio" name="bms" id="bms" value="Additional" <?php if($fetc->req_type=="Additional") {echo "checked";}?>> <b>Additional</b>
							
						</div>
					</div>
					<div class="col-lg-3">
							<div class="form-group">
								<label for="sub_work">BMS Supply</label>
								<select name="sub_work" id="sub_work" class="form-control">
						  			<?php echo "<option value='" . $fetc->subid ."'>" . $fetc->sub_bms."</option>";
									?>
								</select>
							</div>
					</div>
					<?php 
						$unid = $_GET['unique_id'];
						$req = mysqli_query($con, "SELECT a.`sub_bms`, a.`id` as subid FROM `prj_requisition` x, `prj_sub_bms` a WHERE x.`unique_id` = $unid AND x.`sub_work_new` = a.`id` AND x.`status` = '1' ");
						$fetc = mysqli_fetch_object($req);
					?>
					<div class="col-lg-3">
						<div class="form-group">
							<label for="sub_work">BMS Work</label>
							<select name="sub_work_new" id="sub_work_new" class="form-control">
					  			<?php echo "<option value='" . $fetc->subid ."'>" . $fetc->sub_bms."</option>";
								?>
							</select>
						</div>
					</div>
				</div>

				<!-- <div class="addbom" id="addbom">
					
				</div> -->

<?php
$uid = $_GET['unique_id'];
if(isset($_GET['unique_id'])) { ?>

	<div class="col-lg-12">
		<legend><h5><b>Material Details:</b></h5></legend>
		<table class="table table-bordered table-hover">
	        <thead>
	          <tr>
	            <th>Sl. No</th>
	            <th>Material Name</th>
	            <th>UOM</th>          
	            <th>Specs</th>                  
	            <th>Quantity</th>
	            <th>Unit Price</th>
	            <th>Total Amount</th>
	            <th>GST</th>
	            <th>Total GST Value</th>
	            <th>Total Value</th>
	          </tr>
	        </thead>

<?php   
                          	
$sql_fetchs = mysqli_query($con,"SELECT x.*, y.`req_type`, z.`material_name` as mname, z.id as mid FROM `prj_requisition_bom` x, `prj_material` z, `prj_requisition` y WHERE x.`unique_id` = $uid AND x.`unique_id` = y.`unique_id` AND x.`material_name` = z.`id`  AND x.`status`='1'");

    $i = 1;
    $m = 1;
                          		// $fetchs = mysqli_fetch_object($sql_fetchs);

                          	while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
                        ?>

                        <tbody>
                        	<tr>
                        		<td><?php echo $i; ?></td>
                        		<td>
                        			<input type="hidden" name="material_name[]" id="material_name" class="form-control" value="<?php echo $fetchs->mid; ?>" readonly>
						            	<?php echo $fetchs->mname; ?>
						        </td>
						        <td><input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $fetchs->uom; ?>" readonly></td>
						        <td><input type="text" name="specs[]" id="specs" class="form-control" value="<?php echo $fetchs->specs; ?>" readonly></td>
						        <td><input type="text" name="qty[]" id="qty" class="form-control" value="<?php echo $fetchs->final_qty; ?>" <?php if($fetchs->req_type != 'Additional'){echo 'readonly';} ?> onkeyup="getValues();"></td>
						        <td><input type="text" name="unit_price[]" id="unit_price" class="form-control" value="<?php echo $fetchs->unit_price; ?>" readonly onkeyup="getValues();"></td>
						        <td><input type="text" name="total_amnt[]" id="total_amnt" class="form-control" value="<?php echo $fetchs->total_amnt; ?>" readonly></td>
						        <td><input type="text" name="gst[]" id="gst" class="form-control" value="<?php echo $fetchs->gst; ?>" readonly onkeyup="getValues();"></td>
						        <td><input type="text" name="total_gst[]" id="total_gst" class="form-control" value="<?php echo $fetchs->total_gst; ?>" readonly></td>
						        <td><input type="text" name="total_value[]" id="total_value" class="form-control" value="<?php echo $fetchs->total_value; ?>" readonly></td>
                        	</tr>
                        </tbody>

                        <?php
	                            $i++; 
	                            $m++;
	                            } }
	                        ?>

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
								$qrt = mysqli_query($con,"SELECT y.* FROM `prj_requisition` x, `prj_organisation` y WHERE x.unique_id = $unqi AND x.org_id = y.id AND x.status = '1' ");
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
				

				<div class="col-lg-12">
					<div class="col-lg-3">
						<?php
							$unq = $_GET['unique_id'];
							$sel = "SELECT z.`sname`,x.* FROM `prj_requisition` x, `pur_address` y, `prj_state` z WHERE x.`unique_id` = $unq AND x.`billing_address_name` = y.`id` AND y.`sid` = z.`id` AND x.`status`= '1'	";
							$res = mysqli_query($con,$sel); 
							$ftchsm = mysqli_fetch_object($res);
						?>
						<div class="form-group">
                      		<label for="billing_address_name">Billing Address</label>
                      		<select name="bill_addrss_id" id="bill_addrss_id" class="form-control">
						  		<?php echo "<option value='" . $ftchsm->billing_address_name ."'>" . $ftchsm->sname."</option>";
									?>
							</select>
                    	</div>
                  	</div>

                  	<div class="col-lg-4" id="bill_bind">
                  		<div class="form-group">
							<label for="">Billing Details</label>
	    					<textarea name="billing_address" id="billing_address" class="form-control" readonly=""><?php echo $ftchsm->billing_address; ?>
	    		    		</textarea>	
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<div class="col-lg-3">
						<?php
							$unq = $_GET['unique_id'];
							$sel = "SELECT z.`sname`,x.*, a.fullname FROM `prj_requisition` x, `pur_address` y, `prj_state` z, mstr_emp a WHERE x.`unique_id` = $unq AND x.req_person = a.id AND x.`shipping_address_name` = y.`id` AND y.`sid` = z.`id` AND x.`status`= '1'	";
							$res = mysqli_query($con,$sel); 
							$ftchsm = mysqli_fetch_object($res);
						?>
						<div class="form-group">
                      		<label for="shipping_address_name">Shipping Address</label>
                      		<select name="ship_addrss_id" id="ship_addrss_id" class="form-control">
						  		<?php echo "<option value='" . $ftchsm->shipping_address_name ."'>" . $ftchsm->sname."</option>";
									?>
							</select>
                    	</div>
                  	</div>

                  	<div class="col-lg-4" id="ship_bind">
                  		<div class="form-group">
							<label for="">Shipping Details</label>
	    					<textarea name="shipping_address" id="shipping_address" class="form-control" readonly=""><?php echo $ftchsm->shipping_address; ?>
	    		    		</textarea>	
						</div>
					</div>
				</div>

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
                      		<input type="text" name="contact_mobile" id="contact_mobile" class="form-control" value="<?php echo $ftchsm->contact_mobile ; ?>">
                    	</div>
				  	</div>
                  	<div class="col-lg-3">
						<div class="form-group">
                      		<label for="req_phone">Phone</label>
                      		<input type="text" name="req_phone" id="req_phone" class="form-control" value="<?php echo $ftchsm->req_phone ; ?>">
                    	</div>
				  	</div>
				  	<input type="hidden" name="uni" id="uni" value="<?php echo $ftchsm->unique_id; ?>">
				</div>
			</fieldset>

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
	$(document).ready(function(){
		$('#manual').hide();
		$('#myform input[type=radio]').on('change', function(event) {
			var result = $("input[type='radio']:checked").val();
		  	if(result == 'Additional'){
		  		$('#supply').hide();
		  		$('#addbom').hide();
		  		$('#manual').show();
		  		$('#addbomnew').show();
				$('#addMat').show();
			  	
		  	}else{
		  		$('#manual').hide();
		  	}
		});
	});
  
	$(document).ready(function () {
        $('#req_person').selectize({
          sortField: 'text'
        });
        $('#req_person').on('change', function(event) {
			var req_person = $(this).val();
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

	    $(document).on("click","#site_data", function(e){ //user click on remove text
	    	var totamt=$('#total_amt').val();
            if(totamt!=0){
              $('.nofsite').val(totamt).attr('readonly',true);
              $('.nofsite').each(function(){
              		var ft_id = $(this).data('id');	
					var nos = $("#nos"+ft_id).val();
					var qty = $("#qty"+ft_id).val();
					var unit = $("#unit_price"+ft_id).val();
					var new_qty = $("#qtyn"+ft_id).val();
					var gst = $("#gst"+ft_id).val();
					
					var dew = new_qty*nos;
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
			         
			      });

            }
            else{
              $('.nofsite').attr('readonly',true).val('');
            }
          });
       function SetSubworkNew()
    	{ 
           	var subwrk=$("#sub_work").val();
	    	var subwrkindex=$("#sub_work").prop('selectedIndex');
            if(subwrk!=''){
              $('#sub_work_new').prop('selectedIndex', subwrkindex).addClass('cursor');
            }
            else{
              $('#sub_work_new').val('');
            }
          }
	     
	    // function ValidateNumberOnly()
	    // {
	    // if ((event.keyCode < 48 || event.keyCode > 57)) 
	    // {
	    //    event.returnValue = false;
	    // }
	    // }
	   // function ValidateNumberOnly(event) {
    //         var key = window.event ? event.keyCode : event.which;
    //         if (event.keyCode === 8  event.keyCode === 46) {
    //             return true;
    //         } else if ( key < 48  key > 57 ) {
    //             return false;
    //         } else {
    //             return true;
    //         }
    //     }
          function ValidateNumberOnly(event) {
                var key = event.keyCode || event.which;
            
                if (key === 8 || key === 46) {
                    return true;
                } else if (key < 48 || key > 57) {
                    return false;
                } else {
                    return true;
                }
          }
	    function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
       }
</script>


<script src="chosen/chosen.jquery.js" type="text/javascript"></script>
  	<!-- init.js called after the DOM load -->
<script src="chosen/init.js" type="text/javascript" charset="utf-8"></script>

</body>
</html>
