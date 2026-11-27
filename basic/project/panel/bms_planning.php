<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: bms_planning.php <self page name>
# About Page: This page is used to do the planning of BMS Work flow and Billing details.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-01-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-11

# Linked Page(s): getvalues.php, get_bms_alias.php
# Database Tables: prj_bms_plan, prj_bms_work, prj_bms_bill

-->

<?php

if(isset($_POST['bmsbmt'])) // Add query
{

	$id = $_GET['id'];
	$sp_id = $_POST['sp_id'];
	$prjct_cst = $_POST['prjct_cst'];
	//$planned_by = $_SESSION['ERP_SESS_ID'];
	$created_on = date('Y-m-d H:i:s');
	$random = date('Ymdhis');

	$query1 = "INSERT INTO `prj_bms_plan` (`project_id`, `sp_id`, `prjct_cst`, `unique_id`, `created_on`, `status`) VALUES ('$id', '$sp_id', '$prjct_cst', '$random' ,'$created_on', '1')";

	$sql1 = mysqli_query($con , $query1);


	if($sql1){

		$bmst = count($_POST['bms_start']);

		for ($i=0; $i <$bmst ; $i++) { 
			$bms_start = $_POST['bms_start'][$i];
			$sequence = $_POST['sequence'][$i];
			$bms_next = $_POST['bms_next'][$i];

			
			$query2 = "INSERT INTO `prj_bms_work` (`bms_start`, `sequence`, `bms_next`, `unique_id`, `created_on`, `status`) VALUES ('$bms_start', '$sequence', '$bms_next', '$random' ,'$created_on', '1')";

			$sql2 = mysqli_query($con , $query2);
		}

		$bmsbill = count($_POST['bms_billing']);

		for ($j=0; $j <$bmsbill ; $j++) { 
			$bms_billing = $_POST['bms_billing'][$j];
			$mtrl_value = $_POST['mtrl_value'][$j];
			$work_value = $_POST['work_value'][$j];
			$work_durtn = $_POST['work_durtn'][$j];
			$dept_billing_value = $_POST['dept_billing_value'][$j];
			$billing_desc = $_POST['billing_desc'][$j];
			$ttl_amnt = $_POST['ttl_amnt'][$j];
			$bill_pln_dt = $_POST['bill_pln_dt'][$j];

			
			$query3 = "INSERT INTO `prj_bms_bill` (`bms_billing`, `mtrl_value`, `work_value`, `work_durtn`, `dept_billing_value`, `billing_desc`, `ttl_amnt`, `bill_pln_dt`, `unique_id`, `created_on`, `status`) VALUES ('$bms_billing', '$mtrl_value', '$work_value', '$work_durtn', '$dept_billing_value', '$billing_desc', '$ttl_amnt', '$bill_pln_dt', '$random' ,'$created_on', '1')";

			$sql3 = mysqli_query($con , $query3);
		}
	}


	if ($sql1) {
		$msg="BMS Planning Added Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}
}
?>

<?php

if(isset($_POST['upbmsbmt'])) // Add query
{

	$delete1 = mysqli_query($con, "DELETE FROM `prj_bms_work` WHERE `unique_id` = '$_POST[unq_id]'");
	$delete2 = mysqli_query($con, "DELETE FROM `prj_bms_bill` WHERE `unique_id` = '$_POST[unq_id]'");

	$id = $_GET['bms_id'];
	$sp_id = $_POST['sp_id'];
	$prjct_cst = $_POST['prjct_cst'];
	$planned_by = $_SESSION['ERP_SESS_ID'];
	$created_on = date('Y-m-d H:i:s');
	$random = $_POST['unq_id'];

	$query1 = "UPDATE `prj_bms_plan` SET `unique_id`= '$random',`project_id`='$id',`sp_id`='$sp_id',`prjct_cst`= '$prjct_cst',`created_on`= '$created_on',`status`='1' WHERE `project_id` = $id AND unique_id = $random ";

	$sql1 = mysqli_query($con , $query1);


	if($sql1){

		$bmst = count($_POST['bms_start']);

		for ($i=0; $i <$bmst ; $i++) { 
			$bms_start = $_POST['bms_start'][$i];
			$sequence = $_POST['sequence'][$i];
			$bms_next = $_POST['bms_next'][$i];

			
			$query2 = "INSERT INTO `prj_bms_work` (`bms_start`, `sequence`, `bms_next`, `unique_id`, `created_on`, `status`) VALUES ('$bms_start', '$sequence', '$bms_next', '$random' ,'$created_on', '1')";

			$sql2 = mysqli_query($con , $query2);
		}

		$bmsbill = count($_POST['bms_billing']);

		for ($j=0; $j <$bmsbill ; $j++) { 
			$bms_billing = $_POST['bms_billing'][$j];
			$mtrl_value = $_POST['mtrl_value'][$j];
			$work_value = $_POST['work_value'][$j];
			$work_durtn = $_POST['work_durtn'][$j];
			$dept_billing_value = $_POST['dept_billing_value'][$j];
			$billing_desc = $_POST['billing_desc'][$j];
			$ttl_amnt = $_POST['ttl_amnt'][$j];
			$bill_pln_dt = $_POST['bill_pln_dt'][$j];

			
			$query3 = "INSERT INTO `prj_bms_bill` (`bms_billing`, `mtrl_value`, `work_value`, `work_durtn`, `dept_billing_value`, `billing_desc`, `ttl_amnt`, `bill_pln_dt`, `unique_id`, `created_on`, `status`) VALUES ('$bms_billing', '$mtrl_value', '$work_value', '$work_durtn', '$dept_billing_value', '$billing_desc', '$ttl_amnt', '$bill_pln_dt', '$random' ,'$created_on', '1')";

			$sql3 = mysqli_query($con , $query3);
		}
	}


	if ($sql1) {
		$msg="BMS Planning Updated Successfully.";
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
       
        <title><?php if(isset($_GET['id'])) { echo "Billing Milestone Planning:"; } else { echo "Update Billing Milestone Planning :" ;} ?>  Suryam Group</title>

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
		
		<link rel="shortcut icon" href="../../images/favicon.png" />

		<style>
			label{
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
		
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>

<!-- DATETIMEPICKER CDNs -->
	        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
	        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
	       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
	     
	        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>


<?php
	if(!isset($_GET['bms_id'])){
		$uni = $_GET['id'];	
		$new1 = "SELECT y.`spname`,y.`id` as spid FROM `prj_order` x, `prj_order_details` z, `prj_subproject` y WHERE x.`id` = '$uni' AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = y.`id` AND x.`status` ='1' ";
		$ress1 = mysqli_query($con,$new1);
		$rows1 = mysqli_fetch_object($ress1);
		$spjk = $rows1->spid;

		$sbw = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND FIND_IN_SET('$spjk',a.`sproject_id`) ORDER BY `sub_bms` ASC";
		$qusb = mysqli_query($con,$sbw);
	}else{

		$uni = $_GET['bms_id'];	
		$new1 = "SELECT y.`spname`,y.`id` as spid FROM `prj_order` x, `prj_order_details` z, `prj_subproject` y WHERE x.`id` = '$uni' AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = y.`id` AND x.`status` ='1' ";
		$ress1 = mysqli_query($con,$new1);
		$rows1 = mysqli_fetch_object($ress1);
		$spjk = $rows1->spid;

		$sbw = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND FIND_IN_SET('$spjk',a.`sproject_id`) ORDER BY `sub_bms` ASC ";
		$qusb = mysqli_query($con,$sbw);
	}
?>

<?php
	if(!isset($_GET['bms_id'])){

		$uni = $_GET['id'];	
		$new1 = "SELECT y.`spname`,y.`id` as spid FROM `prj_order` x, `prj_order_details` z, `prj_subproject` y WHERE x.`id` = '$uni' AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = y.`id` AND x.`status` ='1' ";
		$ress1 = mysqli_query($con,$new1);
		$rows1 = mysqli_fetch_object($ress1);
		$spjk = $rows1->spid;

		$sbn = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND FIND_IN_SET('$spjk',a.`sproject_id`) ORDER BY `sub_bms` ASC ";
		$qusbn = mysqli_query($con,$sbn);
	}else{

		$uni = $_GET['bms_id'];	
		$new1 = "SELECT y.`spname`,y.`id` as spid FROM `prj_order` x, `prj_order_details` z, `prj_subproject` y WHERE x.`id` = '$uni' AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = y.`id` AND x.`status` ='1' ";
		$ress1 = mysqli_query($con,$new1);
		$rows1 = mysqli_fetch_object($ress1);
		$spjk = $rows1->spid;

		$sbn = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND FIND_IN_SET('$spjk',a.`sproject_id`) ORDER BY `sub_bms` ASC ";
		$qusbn = mysqli_query($con,$sbn);
	}
?>


<script>
	$(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".fieldVendor"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment

			
           $(wrapper).append('<div class="col-lg-12 append"><div class="col-lg-3"><div class="form-group"><select name="bms_start[]" id="bms_start" class="form-control" required><option value="">Select Billing Milestone</option> <?php while($ftcsub = mysqli_fetch_object($qusb)){ echo '<option value="' . $ftcsub->sid .'">' . $ftcsub->sub_bms.'</option>'; } ?> </select></div></div><div class="col-lg-3"><div class="form-group"><select name="sequence[]" id="sequence" class="form-control" required><option value="">Select Sequence</option><option value="Initial">Initial</option><option value="Parallel">Parallel</option><option value="After">After</option> </select></div></div><div class="col-lg-3"><div class="form-group"><select name="bms_next[]" id="bms_next" class="form-control" required><option value="">Select Billing Milestone</option> <?php while($ftcsubn = mysqli_fetch_object($qusbn)){ echo '<option value="' . $ftcsubn->sid .'">' . $ftcsubn->sub_bms.'</option>'; } ?></select></div></div><button id="remove_field" class="btn btn-xs btn-danger" style="margin-top: 5px;">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
	
    });
   
    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('.append').remove(); x--;
    });
});
	
</script>

<?php
	if(!isset($_GET['bms_id'])){
		$uni = $_GET['id'];
		$new1 = "SELECT y.`spname`,y.`id` as spid FROM `prj_order` x, `prj_order_details` z, `prj_subproject` y WHERE x.`id` = '$uni' AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = y.`id` AND x.`status` ='1' ";
		$ress1 = mysqli_query($con,$new1);
		$rows1 = mysqli_fetch_object($ress1);
		$spjk = $rows1->spid;

		$sbwrk = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND FIND_IN_SET('$spjk',a.`sproject_id`) ORDER BY `sub_bms` ASC ";
		$qusbw = mysqli_query($con,$sbwrk);
	}else{
		$uni = $_GET['bms_id'];	
		$new1 = "SELECT y.`spname`,y.`id` as spid FROM `prj_order` x, `prj_order_details` z, `prj_subproject` y WHERE x.`id` = '$uni' AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = y.`id` AND x.`status` ='1' ";
		$ress1 = mysqli_query($con,$new1);
		$rows1 = mysqli_fetch_object($ress1);
		$spjk = $rows1->spid;

		$sbwrk = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND FIND_IN_SET('$spjk',a.`sproject_id`) ORDER BY `sub_bms` ASC ";
		$qusbw = mysqli_query($con,$sbwrk);
	}
?>


<script>
	$(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".workPlan"); //Fields wrapper
    var add_button      = $(".addwork"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 1095;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment

			
           $(wrapper).append('<div class="appendwork col-lg-12"><div class="col-lg-2"><div class="form-group"> <select name="bms_billing[]" id="bms_billing'+y+'" class="form-control" required><option value="">Select Billing Milestone</option> <?php while($ftcsubw = mysqli_fetch_object($qusbw)){ echo '<option value="' . $ftcsubw->sid .'">' . $ftcsubw->sub_bms.'</option>'; } ?> </select></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="mtrl_value[]" id="mtrl_value'+y+'" class="form-control" placeholder="Enter Material Value" readonly value="0"></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="work_value[]" id="work_value'+y+'" class="form-control" placeholder="Enter Work Value" readonly value="0"></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="work_durtn[]" id="work_durtn" class="form-control" placeholder="Enter Work Duration" required></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="dept_billing_value[]" id="dept_billing_value" class="form-control" placeholder="Enter Dept Billing Value" required></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="billing_desc[]" id="billing_desc'+y+'" class="form-control" placeholder="Enter Billing Desc" required readonly></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="ttl_amnt[]" id="ttl_amnt'+y+'" class="form-control" placeholder="Enter Total Amount" readonly></div></div><div class="col-lg-3"><div class="form-group"><div class="input-group date" id="datetimepicker1'+y+'"> <input type="text" class="form-control" name="bill_pln_dt[]" id="bill_pln_dt" placeholder="Enter Planning Date" required> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span></div></div></div><button id="remove_work" class="btn btn-xs btn-danger" style="margin-top: 5px;">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}

		$(function () {
		    $('#datetimepicker1'+y).datetimepicker({format:'YYYY-MM-DD'});
		  });


		$("#addwork").click(function(){

			var z = y-1;

		$("#bms_billing"+z).change(function() { 
			//var z = y-1;
			//alert(z);
	      var bms = $(this).val();
	      var prj = $("#project_name").val();
	      var subp = $("#sp_id").val();
	      if(bms != "") {
	        $.ajax({
	          url:"getvalues.php",
	          data:{bms_id:bms,pid:prj,spid:subp},
	          type:'POST',

	          success:function(response) {

	            var resp = $.trim(response);

	            var str = resp;
	            var bms_id = str.split("*");

	            document.getElementById("mtrl_value"+z).value = bms_id[0];
	            document.getElementById("work_value"+z).value = bms_id[1];

	            var mt = document.getElementById("mtrl_value"+z).value;
	            var wrk = document.getElementById("work_value"+z).value;

	            var ttl = parseInt(mt)+parseInt(wrk);
	            var allttl = ttl.toFixed(2);
	            document.getElementById("ttl_amnt"+z).value = allttl;

	          }
	        });
	      } 
	      	else if(bms == ""){
	    
	          	document.getElementById("mtrl_value").value = '';
	            document.getElementById("work_value").value = '';       
	        }
	        
	    });

	    $("#bms_billing"+z).change(function(){
			var bmbl = $(this).val();
			if(bmbl != ''){
				$.ajax({
           			url:"get_bms_alias.php",
            		data:{bm_id:bmbl},
            		type:'POST',
            		success:function(response) {
	              		var resp = $.trim(response);
	              		//alert(resp);
	              		$("#billing_desc"+z).val(resp);
	            	}
          		});
			}
		});

		});
	y++;
    });

   
    $(wrapper).on("click","#remove_work", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('.appendwork').remove(); x--;
    });
});
	
</script>

<script>
	$("#vendorsbmt").click(function(){
						
		var newadd = $("#cntqty").val();
		var newqty = $("#allqty").val();
							
		if (newadd > newqty) {

			alert("Quantity should not be greater than Order Quantity");
			return false;
		}
	});
</script>

<script>
	// Form Validation
	$(document).ready(function(){
		
	$("#bmsbmt").click(function(){
		
	var bms_start = $("#bms_start").val();
	var sequence = $("#sequence").val();
	var bms_next = $("#bms_next").val();
	var bms_billing = $("#bms_billing").val();
	var work_durtn = $("#work_durtn").val();
	var dept_billing_value = $("#dept_billing_value").val();
	var billing_desc = $("#billing_desc").val();
	var bill_pln_dt = $("#bill_pln_dt").val();

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( bms_start ==''){
	$("#bms_start").css("border","2px solid #ec1313");
	alert("Select Billing Milestone");
	$("#bms_start").focus();
	return false;
	}
	else if( sequence ==''){
	$('#bms_start').css("border","1px solid #D3D3D3");

	$("#sequence").css("border","2px solid #ec1313");
	alert("Select Sequence");
	$("#sequence").focus();
	return false;
	}
	else if( bms_next ==''){
	$('#bms_start,#sequence').css("border","1px solid #D3D3D3");

	$("#bms_next").css("border","2px solid #ec1313");
	alert("Select Billing Milestone");
	$("#bms_next").focus();
	return false;
	}
	else if( bms_billing ==''){
	$('#bms_start,#sequence,#bms_next').css("border","1px solid #D3D3D3");

	$("#bms_billing").css("border","2px solid #ec1313");
	alert("Select Billing Milestone");
	$("#bms_billing").focus();
	return false;
	}
	else if( work_durtn ==''){
	$('#bms_start,#sequence,#bms_next,#bms_billing').css("border","1px solid #D3D3D3");

	$("#work_durtn").css("border","2px solid #ec1313");
	alert("Enter Work Duration");
	$("#work_durtn").focus();
	return false;
	}
	else if( dept_billing_value ==''){
	$('#bms_start,#sequence,#bms_next,#bms_billing,#work_durtn').css("border","1px solid #D3D3D3");

	$("#dept_billing_value").css("border","2px solid #ec1313");
	alert("Enter Billing Value");
	$("#dept_billing_value").focus();
	return false;
	}
	else if( billing_desc ==''){
	$('#bms_start,#sequence,#bms_next,#bms_billing,#work_durtn,#dept_billing_value').css("border","1px solid #D3D3D3");

	$("#billing_desc").css("border","2px solid #ec1313");
	alert("Enter Billing Desc");
	$("#billing_desc").focus();
	return false;
	}
	else if( bill_pln_dt ==''){
	$('#bms_start,#sequence,#bms_next,#bms_billing,#work_durtn,#dept_billing_value,#billing_desc').css("border","1px solid #D3D3D3");

	$("#bill_pln_dt").css("border","2px solid #ec1313");
	alert("Enter Billing Plan Date");
	$("#bill_pln_dt").focus();
	return false;
	}
	else {
		return true;
	}

	});
	});

</script>


<script type="text/javascript">
	$(document).ready(function(){
		$("#bms_billing").change(function(){
			var bmbl = $(this).val();
			if(bmbl != ''){
				$.ajax({
           			url:"get_bms_alias.php",
            		data:{bm_id:bmbl},
            		type:'POST',
            		success:function(response) {
	              		var resp = $.trim(response);
	              		//alert(resp);
	              		$("#billing_desc").val(resp);
	            	}
          		});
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Billing Milestone Planning :"; } else { echo "Billing Milestone Planning :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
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
				
					
						
						<div class="col-lg-12">
							<div class="col-lg-4">
	                    	<?php
								$sel = "SELECT * from prj_project WHERE status= '1' ";
								$res = mysqli_query($con,$sel);

								if(!isset($_GET['bms_id'])){
									$uni = $_GET['id'];	
									$new = "SELECT DISTINCT x.unit_cost, x.*, y.pname FROM `prj_order` x, `prj_project` y, `prj_order_add` z WHERE x.id = '$uni' AND x.project_name = y.id AND x.unique_id = z.unique_id AND x.status ='1' ";
									$respr = mysqli_query($con,$new);
									$rowpr = mysqli_fetch_assoc($respr);
								}else{

									$uni = $_GET['bms_id'];	
									$new = "SELECT DISTINCT x.unit_cost, x.*, y.pname FROM `prj_order` x, `prj_project` y, `prj_order_add` z WHERE x.id = '$uni' AND x.project_name = y.id AND x.unique_id = z.unique_id AND x.status ='1' ";
									$respr = mysqli_query($con,$new);
									$rowpr = mysqli_fetch_assoc($respr);
								} 

							?>

							<div class="form-group">
		                      <label for="project_name">Project Name</label>
							  	<select name="project_name" id="project_name" class="form-control" readonly>
							  		<?php echo "<option value='" . $rowpr['id'] ."'>" . $rowpr['pname']."</option>";
									?>
								</select>
		                    </div>
						</div>
					
						<div class="col-lg-4">
	                    	<?php

								if(!isset($_GET['bms_id'])){

									$uni = $_GET['id'];	
									$new = "SELECT y.spname,y.id as spid FROM `prj_order` x, `prj_order_details` z, `prj_subproject` y WHERE x.id = '$uni' AND x.unique_id = z.unique_id AND z.sp_name = y.id AND x.status ='1' ";
									$ress = mysqli_query($con,$new);
									$rows = mysqli_fetch_assoc($ress);
								}else{

									$uni = $_GET['bms_id'];	
									$new = "SELECT y.spname,y.id as spid FROM `prj_order` x, `prj_order_details` z, `prj_subproject` y WHERE x.id = '$uni' AND x.unique_id = z.unique_id AND z.sp_name = y.id AND x.status ='1' ";
									$ress = mysqli_query($con,$new);
									$rows = mysqli_fetch_assoc($ress);
								} 

							?>

							<div class="form-group">
		                      <label for="sp_id">Sub-Project Name</label>
							  	<select name="sp_id" id="sp_id" class="form-control" readonly>
							  		<?php echo "<option value='" . $rows['spid'] ."'>" . $rows['spname']."</option>";
									?>
								</select>
		                    </div>
						</div>

						<div class="col-lg-4">
							<div class="form-group">
								<label for="project_cost">Project Cost</label>
								<input type="text" id="prjct_cst" name="prjct_cst" class="form-control" value="<?php echo $rowpr['unit_cost']; ?>" readonly> 
							</div>
						</div>
							
						</div>
					<?php if(isset($_GET['bms_id'])){ 
							$prj = $_GET['bms_id'];
							$unq = mysqli_query($con,"SELECT unique_id FROM `prj_bms_plan` WHERE project_id = $prj ");
							$ftchu = mysqli_fetch_object($unq);
						?>

							<input type="hidden" name="unq_id" id="unq_id" value="<?php echo $ftchu->unique_id; ?>">
					<?php } ?>
						
				<div class="col-lg-12">
					<h5 class="page-header">Work Flow</h5>
				</div>
				<div class="fieldVendor">
					<?php if(!isset($_GET['bms_id'])){ ?>

						<div class="col-lg-12">
							<div class="col-lg-3">
		                    	<?php
									$uni = $_GET['id'];	
									$spjk = $rows['spid'];
									$sbw = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND FIND_IN_SET('$spjk',a.`sproject_id`) ORDER BY `sub_bms` ASC ";
									$qusb = mysqli_query($con,$sbw);
								?>

								<div class="form-group">
			                      <label for="bms_start">Billing Milestone</label>
								  	<select name="bms_start[]" id="bms_start" class="form-control">
								  		<option value="">Select Billing Milestone</option>
								  		<?php  
											while($ftcsub = mysqli_fetch_object($qusb)){
												echo "<option value='" . $ftcsub->sid ."'>" . $ftcsub->sub_bms."</option>";
											}
										 ?>
									</select>
			                    </div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
			                      <label for="sequence">Sequence</label>
								  	<select name="sequence[]" id="sequence" class="form-control">
								  		<option value="">Select Sequence</option>
								  		<option value="Initial">Initial</option>
								  		<option value="Parallel">Parallel</option>
								  		<option value="After">After</option>
									</select>
			                    </div>
							</div>

							<div class="col-lg-3">
		                    	<?php

									$uni = $_GET['id'];	
									$spjk = $rows['spid'];
									$sbw = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND FIND_IN_SET('$spjk',a.`sproject_id`) ORDER BY `sub_bms` ASC";
									$qusb = mysqli_query($con,$sbw);
								?>

								<div class="form-group">
			                      <label for="bms_next">Billing Milestone</label>
								  	<select name="bms_next[]" id="bms_next" class="form-control">
								  		<option value="0">Select Billing Milestone</option>
								  		<?php  
											while($ftcsub = mysqli_fetch_object($qusb)){
												echo "<option value='" . $ftcsub->sid ."'>" . $ftcsub->sub_bms."</option>";
											}
										 ?>
									</select>
			                    </div>
							</div>
				
							<div class="col-lg-3" style="margin-top: 10px;">
								<div class="form-group" id="addv"><br>
									<button id="addrem" class="btn btn-xs btn-primary addv">+</button>
								</div><br>
							</div>
						</div>

					<?php } ?>

					<?php if(isset($_GET['bms_id'])){ ?>
					<div class="form-group" id="addv"><br>
						<button id="addrem" class="btn btn-xs btn-primary addv">+</button>
					</div>
					<?php 
							
						$ide = $_GET['bms_id'];
						$fetchvn = mysqli_query($con,"SELECT a.*, x.*, y.`sub_bms`, y.`id` as tid, x.`id` as tyid FROM `prj_bms_plan` a, `prj_bms_work` x, `prj_sub_bms` y WHERE a.`project_id` = $ide AND a.`unique_id` = x.`unique_id` AND x.`bms_start` = y.`id` AND x.`status` = '1'");
															
						$q = 1;	

						$cnt_rows = mysqli_num_rows($fetchvn);
						}
						if (isset($_GET['bms_id'])){for ($b=0; $b<$cnt_rows; $b++) {	
							$fetchvnd = mysqli_fetch_object($fetchvn);						
					?>

					<div class="col-lg-12 append">
						<div class="col-lg-3">
	                    	<?php

								$uni = $_GET['bms_id'];	
								$spjk = $rows['spid'];
								$sbw = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND FIND_IN_SET('$spjk',a.`sproject_id`) ORDER BY `sub_bms` ASC";
								$qusb = mysqli_query($con,$sbw);
							?>

							<div class="form-group">
		                      <label for="bms_start">Billing Milestone</label>
							  	<select name="bms_start[]" id="bms_start" class="form-control">
							  		<?php  
										echo "<option value='" . $fetchvnd->tid ."'>" . $fetchvnd->sub_bms."</option>";
									?>
							  		<option value="">Select Billing Milestone</option>
							  		<?php  
										while($ftcsub = mysqli_fetch_object($qusb)){
											echo "<option value='" . $ftcsub->sid ."'>" . $ftcsub->sub_bms."</option>";
										}
									 ?>
								</select>
		                    </div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
		                      <label for="sequence">Sequence</label>
							  	<select name="sequence[]" id="sequence" class="form-control">
							  		<?php  
										echo "<option value='" . $fetchvnd->sequence ."'>" . $fetchvnd->sequence."</option>";
									?>
							  		<option value="">Select Sequence</option>
							  		<option value="Initial">Initial</option>
							  		<option value="Parallel">Parallel</option>
							  		<option value="After">After</option>
								</select>
		                    </div>
						</div>

						<div class="col-lg-3">
	                    	<?php

								$uni = $_GET['bms_id'];
								$spjk = $rows['spid'];	
								$sbw = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND `bms_type` = 'Work' AND FIND_IN_SET('$spjk',a.`sproject_id`) ORDER BY `sub_bms` ASC";
								$qusb = mysqli_query($con,$sbw);
							?>

							<div class="form-group">
		                      <label for="bms_next">Billing Milestone</label>
							  	<select name="bms_next[]" id="bms_next" class="form-control">
							  		<?php 
							  			$sqlbm = mysqli_query($con,"SELECT a.*, x.*, y.`sub_bms`, y.`id` as tid, x.`id` as tyid FROM `prj_bms_plan` a, `prj_bms_work` x, `prj_sub_bms` y WHERE a.`project_id` = $ide AND x.`id` = $fetchvnd->tyid AND a.`unique_id` = x.`unique_id` AND x.`bms_next` = y.`id` AND x.`status` = '1'");

							  			$ftchbm = mysqli_fetch_object($sqlbm);

										echo "<option value='" . $ftchbm->tid ."'>" . $ftchbm->sub_bms."</option>";
									?>
							  		<option value="0">Select Billing Milestone</option>
							  		<?php  
										while($ftcsub = mysqli_fetch_object($qusb)){
											echo "<option value='" . $ftcsub->sid ."'>" . $ftcsub->sub_bms."</option>";
										}
									 ?>
								</select>
		                    </div>
						</div>
						<?php if($q>1) { ?>
							<button id="remove_field" class="btn btn-xs btn-danger remove_field" style="margin-top: 25px;">X</button>
						<?php } ?>
					</div>
					<?php $q++; } }  ?>

				</div>

				<div class="col-lg-12">
					<h5 class="page-header">Project Billing Details / Site</h5>
				</div>

				<div class="workPlan">
					<?php if(!isset($_GET['bms_id'])){ ?>
					<div class="col-lg-12">
						<div class="col-lg-2">
	                    	<?php
								$uni = $_GET['id'];	
								$spjk = $rows['spid'];
								$sbw = "SELECT y.* FROM `prj_order` x, `prj_sub_bms` y WHERE x.`id` = $uni AND x.`project_name` = y.`project_id` AND y.`bms_type` = 'Work' AND FIND_IN_SET('$spjk',y.`sproject_id`) ORDER BY y.`sub_bms` ASC ";
								$qusb = mysqli_query($con,$sbw);
							?>

							<div class="form-group">
		                      <label for="bms_billing">Billing Milestone</label>
							  	<select name="bms_billing[]" id="bms_billing" class="form-control">
							  		<option value="">Select Billing Milestone</option>
							  		<?php  
										while($ftcsub = mysqli_fetch_object($qusb)){
											echo "<option value='" . $ftcsub->id ."'>" . $ftcsub->sub_bms."</option>";
										}
									 ?>
								</select>
		                    </div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="mtrl_value">Material Value</label>
								<input type="text" name="mtrl_value[]" id="mtrl_value" class="form-control" placeholder="Enter Material Value" readonly value="0">
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_value">Work Value</label>
								<input type="text" name="work_value[]" id="work_value" class="form-control" placeholder="Enter Work Value" readonly value="0">
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_durtn">Work Duration</label>
								<input type="text" name="work_durtn[]" id="work_durtn" class="form-control" placeholder="Enter Work Duration">
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="dept_billing_value">Dept. Billing Value</label>
								<input type="text" name="dept_billing_value[]" id="dept_billing_value" class="form-control" placeholder="in Days">
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="billing_desc">Billing Desc</label>
								<input type="text" name="billing_desc[]" id="billing_desc" class="form-control" placeholder="Enter Billing Desc" readonly>
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="ttl_amnt">Total Amount</label>
								<input type="text" name="ttl_amnt[]" id="ttl_amnt" class="form-control" placeholder="Enter Total Amount" readonly>
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="bill_pln_dt">Billing Planning Date</label>
								<div class='input-group date' id='datetimepicker1'>
									<input type="text" class="form-control" name="bill_pln_dt[]" id="bill_pln_dt" placeholder="Enter Planning Date">
									<span class="input-group-addon">
				                        <span class="glyphicon glyphicon-calendar"></span>
				                    </span>
			                   	</div>
							</div>
						</div>

						<div class="col-lg-3" style="margin-top: 10px;">
							<div class="form-group" id="addwork"><br>
								<button id="addwork" class="btn btn-xs btn-primary addwork">+</button>
							</div><br>
						</div>
					</div>
				<?php } ?>

				<?php if(isset($_GET['bms_id'])){ ?>

					<div class="form-group" id="addwork"><br>
						<button id="addwork" class="btn btn-xs btn-primary addwork">+</button>
					</div>
					<?php 
							
						$ide = $_GET['bms_id'];
						$fetchbill = mysqli_query($con,"SELECT x.*, y.`sub_bms`, y.`id` as tid FROM `prj_bms_plan` a, `prj_bms_bill` x, `prj_sub_bms` y WHERE a.`project_id` = $ide AND a.`unique_id` = x.`unique_id` AND x.`bms_billing` = y.`id` AND x.`status` = '1'");
															
						$w = 1;

						$cnt_bill = mysqli_num_rows($fetchbill);
						}
						if (isset($_GET['bms_id'])){for ($p=0; $p<$cnt_bill; $p++) {	
							$qrybill = mysqli_fetch_object($fetchbill);
					?>
					<div class="col-lg-12 appendwork">
						<div class="col-lg-2">
	                    	<?php

								$uni = $_GET['bms_id'];	
								$spjk = $rows['spid'];
								$sbw = "SELECT DISTINCT a.`sub_bms`,a.`id` as sid FROM `prj_order` x, `prj_sub_bms` a WHERE x.`id` = $uni AND x.`project_name` = a.`project_id` AND a.`bms_type` = 'Work' AND FIND_IN_SET('$spjk',a.`sproject_id`) ORDER BY a.`sub_bms` ASC";
								$qusb = mysqli_query($con,$sbw);
							?>

							<div class="form-group">
		                      <label for="bms_billing">Billing Milestone</label>
							  	<select name="bms_billing[]" id="bms_billing<?php echo $w; ?>" class="form-control">
							  		<?php  
										echo "<option value='" . $qrybill->tid ."'>" . $qrybill->sub_bms."</option>";
									?>
							  		<option value="">Select Billing Milestone</option>
							  		<?php  
										while($ftcsub = mysqli_fetch_object($qusb)){
											echo "<option value='" . $ftcsub->sid ."'>" . $ftcsub->sub_bms."</option>";
										}
									 ?>
								</select>
		                    </div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="mtrl_value">Material Value</label>
								<input type="text" name="mtrl_value[]" id="mtrl_value<?php echo $w; ?>" class="form-control" placeholder="Enter Material Value" readonly value="<?php echo $qrybill->mtrl_value; ?>">
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_value">Work Value</label>
								<input type="text" name="work_value[]" id="work_value<?php echo $w; ?>" class="form-control" placeholder="Enter Work Value" readonly value="<?php echo $qrybill->work_value; ?>">
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_durtn">Work Duration</label>
								<input type="text" name="work_durtn[]" id="work_durtn<?php echo $w; ?>" class="form-control" placeholder="Enter Work Duration" value="<?php echo $qrybill->work_durtn; ?>">
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="dept_billing_value">Dept. Billing Value</label>
								<input type="text" name="dept_billing_value[]" id="dept_billing_value<?php echo $w; ?>" class="form-control" placeholder="in Days" value="<?php echo $qrybill->dept_billing_value; ?>">
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="billing_desc">Billing Desc</label>
								<input type="text" name="billing_desc[]" id="billing_desc<?php echo $w; ?>" class="form-control" placeholder="Enter Billing Desc" value="<?php echo $qrybill->billing_desc; ?>" readonly>
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="ttl_amnt">Total Amount</label>
								<input type="text" name="ttl_amnt[]" id="ttl_amnt<?php echo $w; ?>" class="form-control" placeholder="Enter Total Amount" readonly value="<?php echo $qrybill->ttl_amnt; ?>">
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="bill_pln_dt">Billing Planning Date</label>
								<div class='input-group date' id='datetimepicker1'>
									<input type="text" class="form-control" name="bill_pln_dt[]" id="bill_pln_dt<?php echo $w; ?>" placeholder="Enter Planning Date" value="<?php echo $qrybill->bill_pln_dt; ?>">
									<span class="input-group-addon">
				                        <span class="glyphicon glyphicon-calendar"></span>
				                    </span>
			                   	</div>
							</div>
						</div>
						<?php if($w>1) { ?>
							<button id="remove_work" class="btn btn-xs btn-danger remove_work" style="margin-top: 25px;">X</button>
						<?php } ?>
					</div>

					<script type="text/javascript">
						//$(document).ready(function(){
							$("#bms_billing<?php echo $w; ?>").change(function(){
								var bmbl = $(this).val();
								//alert(bmbl);
								if(bmbl != ''){
									$.ajax({
					           			url:"get_bms_alias.php",
					            		data:{bm_id:bmbl},
					            		type:'POST',
					            		success:function(response) {
						              		var resp = $.trim(response);
						              		//alert(resp);
						              		$("#billing_desc<?php echo $w; ?>").val(resp);
						            	}
					          		});
								}
							});
						//});
					</script>

					<script>
  //$(document).ready(function() {
    $("#bms_billing<?php echo $w; ?>").change(function() { 
      var bms = $(this).val();
      var prj = $("#project_name").val();
      var subp = $("#sp_id").val();
      if(bms != "") {
        $.ajax({
          url:"getvalues.php",
          data:{bms_id:bms,pid:prj,spid:subp},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;
            var bms_id = str.split("*");

            document.getElementById("mtrl_value<?php echo $w; ?>").value = bms_id[0];
            document.getElementById("work_value<?php echo $w; ?>").value = bms_id[1];

            var mt = document.getElementById("mtrl_value<?php echo $w; ?>").value;
            var wrk = document.getElementById("work_value<?php echo $w; ?>").value;

            var ttl = parseInt(mt)+parseInt(wrk);
            var allttl = ttl.toFixed(2);
            document.getElementById("ttl_amnt<?php echo $w; ?>").value = allttl;

          }
        });
      } 
      	else if(bms == ""){
    
          	document.getElementById("mtrl_value").value = '';
            document.getElementById("work_value").value = '';       
        }
    });
  //});

</script>
						<?php $w++; } }  ?>
				</div>

				<div class="col-lg-12"><br>
				   <input type="submit" name="<?php if(isset($_GET['bms_id'])){echo "upbmsbmt";} else{echo "bmsbmt";}?>" id="bmsbmt"
				   value="<?php if(isset($_GET['bms_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
				</div> 


<script>
  $(document).ready(function() {
    $("#bms_billing").change(function() { 
      var bms = $(this).val();
      var prj = $("#project_name").val();
      var subp = $("#sp_id").val();
      if(bms != "") {
        $.ajax({
          url:"getvalues.php",
          data:{bms_id:bms,pid:prj,spid:subp},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;
            var bms_id = str.split("*");

            document.getElementById("mtrl_value").value = bms_id[0];
            document.getElementById("work_value").value = bms_id[1];

            var mt = document.getElementById("mtrl_value").value;
            var wrk = document.getElementById("work_value").value;

            var ttl = parseInt(mt)+parseInt(wrk);
            var allttl = ttl.toFixed(2);
            document.getElementById("ttl_amnt").value = allttl;

          }
        });
      } 
      	else if(bms == ""){
    
          	document.getElementById("mtrl_value").value = '';
            document.getElementById("work_value").value = '';       
        }
    });
  });

</script> 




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
