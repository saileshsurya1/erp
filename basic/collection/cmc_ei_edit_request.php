<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Collection Module <Module name for which is it used>
# Page Name: cmc_billprint_request.php <self page name>
# About Page: This page is used for to make bill for cmc.
        
# Creation By: Ashutosh Mohanty <who created the page>
# Creation Date: 2020-09-20 <page creation date>

# Modification By: Ashutosh Mohanty <who recently modified this page>
# Modification Date:2020-09-20 <page modification date>

# Linked Page(s): check.php, get_cmc_clientdetails,check_billfrom.php,get_gst_state.php,get_cmc_report.php(these are ajax pages linked with this main page(cmc_billprint_request.php)) <pages name that link with this page>
# Database Tables: prj_project,prj_subproject,coll_cmc_billprint,coll_cmc_amt_details, <tables name that link with this page>

-->
 <?php

//print_r($_POST);exit();


if(isset($_POST['uptsksbmt'])) // Add query
{

$prprd_by = $_SESSION['ERP_SESS_ID'];
$edit_id = $_POST['edit_id'];
$pname = $_POST['pname'];
$spid = $_POST['spid'];
$client_name = $_POST['client_name'];
$client_id = $_POST['client_id'];
$email = $_POST['email'];
$address = $_POST['address']; 
$cell = $_POST['cell'];
$gst_no = $_POST['gst_no'];
$gstn_no = $_POST['gstn_no'];//fected gst
$pan_no = $_POST['pan_no'];
$billing_from = $_POST['billing_from'];//organisaqtion
$bill_frm = $_POST['bill_frm'];
$bill_type = $_POST['bill_type'];

$collection_exe = $_POST['collection_exe'];


$date1 = $_POST['date1'];
$ins_date = $_POST['ins_date'];
$unique = $_POST['unique_id'];
$msg = $_POST['msg'];

if ( $bill_type=='EI' ) //for direct EI
{
	$query="UPDATE `coll_cmc_billprint_ei` SET `prprd_by_id`='$prprd_by',`unique_id`='$unique', `project_id`='$pname',`sp_id`='$spid', `client_id`='$client_id', `billing_from`='$billing_from', `collection_exe`='$collection_exe',`ins_date`='$ins_date',`approve_status`='0',`billing_from`='$bill_frm',`msg`='$msg' WHERE id='$edit_id'" ;
}

$sql = mysqli_query($con , $query);
if($sql){
	$dlt_amt_dtls1 = "DELETE FROM coll_cmc_amt_details WHERE unique_id='".$unique."'";
	mysqli_query($con,$dlt_amt_dtls1);
	$dlt_list_dtls1 = "DELETE FROM coll_cmc_list_details WHERE unique_id='".$unique."'";
	mysqli_query($con,$dlt_list_dtls1);

	$sql_temp1="SELECT * FROM coll_cmc_amt_details_temp WHERE unique_id='".$unique."'";
	$amt_dtls_temp =  mysqli_query($con,$sql_temp1); 

		if ( mysqli_num_rows($amt_dtls_temp)>0 ) 
		{
			foreach ($amt_dtls_temp as $key => $val_amt_dtls_tmp) 
			{
				$dist = $val_amt_dtls_tmp['dist'];
				$block = $val_amt_dtls_tmp['block'];
				$village = $val_amt_dtls_tmp['village'];
				$habitate = $val_amt_dtls_tmp['habitate'];
				$unit = $val_amt_dtls_tmp['unit'];
				$gpname = $val_amt_dtls_tmp['gp'];
				$total_unit = $val_amt_dtls_tmp['total_unit'];
				$rate = $val_amt_dtls_tmp['rate'];
				$igst = $val_amt_dtls_tmp['igst'];
				$cgst = $val_amt_dtls_tmp['cgst'];
				$sgst = $val_amt_dtls_tmp['sgst'];
				$gst_val = $val_amt_dtls_tmp['gst_val'];
				$amount = $val_amt_dtls_tmp['amount'];
				$basic_req_prcnt = $val_amt_dtls_tmp['basic_req_prcnt'];
				$gst_req_prcnt = $val_amt_dtls_tmp['gst_req_prcnt'];

				
				if ( $bill_type=='EI' ) 
				{
					$amt_dtls_sql = mysqli_query($con,"INSERT INTO coll_cmc_amt_details(unique_id,dist,block,gp,village,habitate,unit,total_unit,rate,basic_req_prcnt,gst_req_prcnt,igst,cgst,sgst,gst_val,amount,bill_type) VALUES('$unique','$dist','$block','$gpname','$village','$habitate','$unit','$total_unit','$rate','$basic_req_prcnt','$gst_req_prcnt','$igst','$cgst','$sgst','$gst_val','$amount','EI') ");
				}
				
			}

		}

		$sql_temp2="SELECT * FROM coll_cmc_list_details_temp WHERE unique_id='".$unique."'";
		$bp_req_temp =  mysqli_query($con,$sql_temp2); 

		if ( mysqli_num_rows($bp_req_temp)>0 ) 
		{
			foreach ($bp_req_temp as $key => $val_bp_req_temp) 
			{
				$habitate = $val_bp_req_temp['habitate'];
				$period_dt = $val_bp_req_temp['period'];
				$unit_pr = $val_bp_req_temp['unit'];
				$raise_bill_unit = $val_bp_req_temp['raised_unit'];

				
				if ( $bill_type=='EI' ) 
				{
					$bp_req_sql = mysqli_query($con,"INSERT INTO coll_cmc_list_details(unique_id,habitate,period,unit,raised_unit,bill_type)VALUES('$unique','$habitate','$period_dt','$unit_pr','$raise_bill_unit','EI') ");
				}
				$main_habitate=substr($habitate,0,1);
				// $sql_passed = mysqli_query($con,"SELECT * FROM main_bill_conversion WHERE project_id='$pname' AND subprj_id='$spid' AND habitatname='$main_habitate' AND period_date='$period_dt' AND conversion!=0 LIMIT 0,1");
				// $fetch_passed = mysqli_fetch_object($sql_passed);
				// $conversion=$fetch_passed->conversion - $raise_bill_unit;

				// $updt_sql="UPDATE main_bill_conversion SET conversion='$conversion' WHERE project_id='$pname' AND subprj_id='$spid' AND habitatname='$main_habitate' AND period_date='$period_dt' AND conversion!=0 LIMIT 1 ";
				// $updt_passed = mysqli_query($con,$updt_sql);
			}
		}
		// $dlt_amt_dtls = "DELETE FROM coll_cmc_amt_details_temp WHERE unique_id='".$unique."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ";
		// mysqli_query($dlt_amt_dtls);

		// $dlt_billPreq_dtl = "DELETE FROM coll_cmc_list_details_temp WHERE unique_id='".$unique."' AND project_id='".$pname."' AND sub_proj_id='".$spid."' ";
		// mysqli_query($dlt_billPreq_dtl);
		//exit;
		if ( $bill_type=='EI' ) 
		{
		echo "<script>window.location.href = 'cmc_bill_list_ei_approve.php?msg=1'</script>";
	    }else{
	    echo "<script>window.location.href = 'cmc_bill_list_approve.php?msg=1'</script>";	
	    }
	
	}else {
		$msg="Network Error... Kindly Try Again.";
		echo "<script>window.location.href = 'cmc_billprint_request.php?msg=$msg'</script>";
	}//exit;


//$last_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose `TelegramTask.php`

}						

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>CMC BILL PRINT REQUEST : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
	<link rel="shortcut icon" href="../images/favicon.png" />
		
<!-- Calendar Date Picker-->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

 <!--    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">


<!-- //Calendar -->
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />		
<!-- // Used For Auto Typing Search-->		
	
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">	
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<!-- <script>
	$(document).ready(function() { 

	$('#collection_exe').chosen();
	$('#proj').chosen();
	$('#billing_from').chosen();

});
</script> -->
<script>

	$(function () {

    	$('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});

    });



</script>
<script>
// Form Validation
$(document).ready(function(){
  
$("#tsksbmt").click(function(){
//alert('submit');
var proj = $("#proj").val();
var subproj = $("#spid").val();
var orgn = $('#billing_from').val();
var bill_frm = $('#bill_frm').val();
var ins_date = $('#ins_date').val();
var collection_exe = $('#collection_exe').val();
var bill_type = $('#bill_type').val();

if(proj ==''){
//$('#office_name').css("border","2px solid #D3D3D3")
$('#proj').css("border","2px solid #ec1313");
alert("Please Select Project");
$('#proj').focus();
return false;
} 
if(subproj ==''){
//$('#office_name').css("border","2px solid #D3D3D3")
$('#spid').css("border","2px solid #ec1313");
alert("Please Select Sub Project");
$('#spid').focus();
return false;
} 

if(orgn ==''){
    $('#lv_type,#spid,#proj').css("border","2px solid #D3D3D3");
    $('#billing_from').css("border","2px solid #ec1313");
        alert("Please Select Organisation");
        $('#billing_from').focus();
        return false;
}

if(bill_frm ==''){
    $('#lv_type,#spid,#proj,#billing_from').css("border","2px solid #D3D3D3");
    $('#bill_frm').css("border","2px solid #ec1313");
        alert("Please Select Billing From");
        $('#bill_frm').focus();
        return false;
}

if(ins_date ==''){
    $('#lv_type,#spid,#proj,#billing_from,#bill_frm').css("border","2px solid #D3D3D3");
    $('#ins_date').css("border","2px solid #ec1313");
        alert("Please Select Instrument Date");
        $('#ins_date').focus();
        return false;
}

if(collection_exe ==''){
    $('#lv_type,#spid,#proj,#billing_from,#bill_frm,#ins_date').css("border","2px solid #D3D3D3");
    $('#collection_exe').css("border","2px solid #ec1313");
        alert("Please Select Collection Exe");
        $('#collection_exe').focus();
        return false;
}

if(bill_type ==''){
    $('#lv_type,#spid,#proj,#billing_from,#bill_frm,#ins_date,#collection_exe').css("border","2px solid #D3D3D3");
    $('#bill_type').css("border","2px solid #ec1313");
        alert("Please Select Bill Type");
        $('#bill_type').focus();
        return false;
}
 var checked = $(".chcl:checked").length > 0;
    if (!checked){
        alert("Please check at least one checkbox");
        return false;
        
    }

 var checked = $(".chcl:checked").length > 0;
    if (!checked){
        alert("Please check at least one checkbox");
        return false;
        
    }
	

     
     
    

else {
$("#bill_print").submit();
return true;
}

});
});

</script>
<style >
	

</style>
    </head>
    <body>

<div id="wrapper">

	<!-- Navigation -->
	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

	<?php require_once('../header.php'); // include Header Portion ?>

	<?php require_once('../menu.php'); // include Menu Portion ?>

	</nav>

<div id="page-wrapper">
	<div class="row" >

	<div class="col-lg-12">
	<h4 class="page-header">CMC BILL PRINT REQUEST</h4>
	<button type="button" id="maxim" class="btn btn-default" onclick="fullscreen();" title="click here to fullscreen">
	<i class="fa fa-arrow-left"></i>
	</button>
	<button type="button" id="minim" class="btn btn-default" onclick="miniscreen();" title="click here to smallscreen" style="display: none;">
	<i class="fa fa-arrow-right" aria-hidden="true"></i>
	</button>
	<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while assigning the form.</span>
	<span style="float:right;">
	<?php if(isset($_GET['bill_type']) && $_GET['bill_type']=='PI'){?>
	<button onClick="window.location.href='cmc_bill_list_approve.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
	<?php }else if((isset($_GET['bill_type']) && $_GET['bill_type']=='EI')){?>
	<button onClick="window.location.href='cmc_bill_list_ei_approve.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
	<?php }else{?>
	<button onClick="window.location.href='cmc_bill_list_approve.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
	<?php }?>
	</span>	
	</div>
	<!-- /.col-lg-12 -->
	</div>

<!-- /.row -->
	<div class="row">
	<!-- Body Starts Here -->  


	<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
	<form name="form" name="bill_print" id="bill_print" method="post" class="forms-sample" >
		<!-- Used For Auto Typing Search -->				
		<script type="text/javascript">
		$(document).ready(function () {
		$('#proj').chosen();
		});
		</script>	
		<!-- //Used For Auto Typing Search -->			
		<div class="col-lg-12" >	
			<div class="col-lg-12">

				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Project</label>
				<?php
				if(isset($_GET['edit_id'])){
				$edt = $_GET['edit_id'];
				$sql_udpt = mysqli_query($con,"SELECT x.*,y.pname FROM coll_cmc_billprint x,prj_project y WHERE x.id='$edt' AND x.project_id=y.id ORDER BY pname");
				$fetch_updt = mysqli_fetch_object($sql_udpt);
				$unique=$fetch_updt->unique_id;
				?>
				<input type="hidden" name="edit_id" id="edit_id" value="<?php echo $edt;?>">
				<?php
				}else{
				$unique = date("YmdHis");
				}
				?>
				<input type="hidden" name="uniq_id" id="uniq_id" value="<?php echo $unique;?>">
				<input type="hidden" name="unique_id" id="unique_id" value="<?php if(isset($_GET['edit_id'])){echo $unique;}?>">
				<select name="pname" id="proj" class="form-control" >

				<?php
				if(isset($_GET['edit_id'])){
				$edt = $_GET['edit_id'];
				$sql_udpt = mysqli_query($con,"SELECT x.*,y.pname FROM coll_cmc_billprint x,prj_project y WHERE x.id='$edt' AND x.project_id=y.id ORDER BY pname");
				$fetch_updt = mysqli_fetch_object($sql_udpt);

				echo '<option value="'. $fetch_updt->project_id . '">' . $fetch_updt->pname .'</option>';
				}
				?>
				<?php
				if(!isset($_GET['edit_id'])){ ?>
				<option value="">--Select Project--</option>
				<?php
				$pq = "SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `pname`"; 
				$pfq=mysqli_query($con,$pq); 

				while ($pgq = mysqli_fetch_object($pfq))
				{ 
				echo '<option value="'. $pgq->id . '">' . $pgq->pname .'</option>';
				}
				?>
				<?php } ?>
				</select>
				</div>
				</div>



				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Subproject</label>
				<select name="spid" id="spid" class="form-control" style="font-weight: bold;color:black;">
				<?php
				if(isset($_GET['edit_id'])){
				$edt = $_GET['edit_id'];
				$sql_udpt = mysqli_query($con,"SELECT x.*,y.spname FROM coll_cmc_billprint_ei x,prj_subproject y WHERE x.id='$edt' AND x.sp_id=y.id ORDER BY spname");
				$fetch_updt = mysqli_fetch_object($sql_udpt);

				echo '<option value="'. $fetch_updt->sp_id . '">' . $fetch_updt->spname .'</option>';
				}
				?>
				<?php
				if(!isset($_GET['edit_id'])){ ?>
				<option value="">--Select Sub-Project--</option>
				<?php } ?>
				</select> 

				</div>
				</div>

				<?php
				if(isset($_GET['edit_id'])){
				$edt = $_GET['edit_id'];
				$sql_up = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE id='$edt'");
				$fetch_up = mysqli_fetch_object($sql_up);
				}
				?>

				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Client Name</label>

				<input type="text" name="client_name" class="form-control" id="client_name" readonly value="<?php if(isset($_GET['edit_id'])) { if(isset($fetch_up->client_name)){ echo $fetch_up->client_name; } }?>">
				<input type="hidden" name="client_id" class="form-control" id="client_id" value="<?php if(isset($_GET['edit_id'])) { if(isset($fetch_up->client_id)){ echo $fetch_up->client_id; } }?>">
				</div>
				</div>
				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Address</label>
				<textarea class="form-control" id="address" name="address" readonly >
				<?php if(isset($_GET['edit_id'])) { echo $fetch_up->address; } ?>
				</textarea>

				</div>
				</div>
			</div>
			<div class="col-lg-12">

				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Email</label>

				<input type="text" name="email" class="form-control" id="email" value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->email; } ?>" readonly>
				</div>
				</div>

				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">CELL</label>
				<input type="text" name="cell" class="form-control" id="cell" readonly value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->cell; } ?>">

				</div>
				</div>
				<script>
				$(document).ready(function(){
				$('#proj').change(function(){
				project = $(this).val();
				//alert(project);
				if(project != ''){
				$.ajax({
				url:'check.php',
				data:{pro_id:project},
				type:'POST',
				success:function(bat){
				var sd = $.trim(bat);
				$('#spid').html(sd);
				///alert(sd);
				}

				});
				}
				});


				});
				</script>
				<script>
				$(document).ready(function(){
				$('#spid').change(function(){
				subproject = $(this).val();
				project = $('#proj').val();
				//alert(project);
				if(subproject != ''){
				$.ajax({
				url:'get_cmc_clientdetails.php',
				data:{proj_id:project,sp_id:subproject},
				type:'POST',
				success:function(cat){
				var ss = $.trim(cat);
				//alert(cat);
				//$('#client_name').val(ss);
				var de = ss;
				//alert(de);
				var sev = de.split("*");
				$('#client_name').val(sev[0]);
				$('#address').val(sev[1]);
				$('#gst_no').val(sev[2]);
				$('#pan_no').val(sev[3]);
				$('#email').val(sev[4]);
				$('#cell').val(sev[5]);
				$('#client_id').val(sev[6]);
				
				}
				});
				}else if(subproject == ''){

				$('#client_name').val() = '';
				$('#address').val() = '';
				$('#gst_no').val() = '';
				$('#pan_no').val() = '';
				$('#email').val() = '';
				$('#cell').val() = '';
				$('#client_id').val()='';
				}
				});
				});

				</script>
				<!-- 		    <script>
				$(document).ready(function(){
				$('#btnn').click(function(){
				subproject = $('#spid').val();
				project = $('#proj').val();
				client_gst =  $('#gst_no').val();
				state_gst = $('#gstn_no').val();
				//alert(project);
				if(subproject != ''){
				$.ajax({
				url:'get_cmc_report.php',
				data:{proj_id:project,sp_id:subproject,clnt_gst:client_gst,st_gst:state_gst},
				type:'POST',
				success:function(cat){
				var ss = $.trim(cat);
				$('#ssp').html(ss);


				}
				});
				}
				});
				});

				</script> -->
				<script>
				$(document).ready(function(){
				$('#billing_from').change(function(){
				org = $(this).val();
				//alert(project);
				if(org != ''){
				$.ajax({
				url:'check_billfrom.php',
				data:{orgn:org},
				type:'POST',
				success:function(bat){
				var og = $.trim(bat);
				$('#bill_frm').html(og);
				// alert(og);
				}

				});
				}
				});


				});
				</script>
				<?php if(isset($_GET['edit_id'])){ ?>

				<script>
				$(document).ready(function(){

				//$('#bill_frm').change(function(){

				var billfrm = $('#bill_frm').val();
				billtype = $('#bill_type').val();
				project = $('#proj').val();
				subproject = $('#spid').val();
				client_gst =  $('#gst_no').val();
				state_gst = $('#gstn_no').val();
				edit = '<?php echo $_GET['edit_id'];?>';
				orgn_id = $('#billing_from').val();
				if(billfrm != ''){
				$.ajax({
				url:'get_gst_state.php',
				data:{org_id:orgn_id,billfrm_id:billfrm},
				type:'POST',
				success:function(rat){
				var ss1 = $.trim(rat);
				$('#gstn_no').val(ss1);



				}
				});
				$.ajax({
				url:'get_cmc_ei_report.php',
				data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,orgn:orgn_id,bill_frm:billfrm,st_gst:state_gst,edit_id:edit},
				type:'POST',
				success:function(cat){
				var ss = $.trim(cat);
				//alert(ss);
				$('#ssp').html(ss);
				}
				});
				$('#add_btn_row').html('<input type="button" name="add_bill" id="add_bill" class="btn btn-primary mr-2 add_temp_btn" onclick="add_bill_against_temp(event);" value="UPDATE BILL">');

				}

				//alert()




				//});
				});

				</script>
				<?php }?>
				<?php if(!isset($_GET['edit_id'])){ ?>
				<script>
				$(document).ready(function(){

				$('#bill_frm').change(function(){

				var billfrm = $(this).val();
				orgn_id = $('#billing_from').val();
				project = $('#proj').val();
				subproject = $('#spid').val();
				client_gst =  $('#gst_no').val();
				state_gst = $('#gstn_no').val();

				if(billfrm != ''){
				$.ajax({
				url:'get_gst_state.php',
				data:{org_id:orgn_id,billfrm_id:billfrm},
				type:'POST',
				success:function(rat){
				var ss1 = $.trim(rat);
				//alert(ss1);
				$('#gstn_no').val(ss1);



				}
				});

				$.ajax({
				url:'get_cmc_report.php',
				data:{proj_id:project,sp_id:subproject,clnt_gst:client_gst,orgn:orgn_id,bill_frm:billfrm,st_gst:state_gst},
				type:'POST',
				success:function(cat){
				var ss = $.trim(cat);
				//alert(ss);
				$('#ssp').html(ss);
				}
				});
				}

				$('#add_btn_row').html('<input type="button" name="add_bill" id="add_bill" class="btn btn-primary mr-2 add_temp_btn" onclick="add_bill_against_temp(event);" value="ADD BILL">');
				});
				
				});

			

				// function Show_Detail_Record_temp(uniq_id, prj_id, subprj_id, e)
				// {
				// 	e.preventDefault();

				// 	$.ajax({
				// 		url:'ajax_Collection/new_exist_cmc_Record_temp.php',
				// 		data:{ uniq_id:uniq_id, prj_id:prj_id, subprj_id:subprj_id },
				// 		type:'POST',
				// 		dataType: 'html',
				// 		beforeSend:function(){

				// 		},
				// 		success:function(response){
				// 			$('#Detail_Record').html(response);
				// 		}
				// 	});
				// }



				</script>
				<?php } ?>
				<script>
				function add_bill_against_temp(e)
				{
					e.preventDefault();

					let error = 0;
					let project_id = $('#proj').val();
					let subproject_id = $('#spid').val();
					let unique_id = $('#unique_id').val();
					let uniq_id = $('#uniq_id').val();
					//alert(uniq_id);
					if(unique_id!=""){
					let uniq_id = unique_id;
					}else{
					
					$('#unique_id').val(uniq_id);
					}
					let bill_frm = $('#bill_frm').val();
					
					
					let checked_CMC = []; let checked_cmc_detl = [];
					//alert(uniq_id);
					let k=0;
					$('input[name="chkc[]"]:checked').each(function(){

			 			let CMC_name=$(this).val();
			 			var t_unit=$('input[name="total_unit'+CMC_name+'"]').val();
			 			if(t_unit==""){
			 				k=1;
			 			}
			 			//alert(t_unit);
				  		checked_CMC.push({
						    'habitate': CMC_name,
						    'dist': $('input[name="dist'+CMC_name+'"]').val(),
						    'block': $('input[name="block'+CMC_name+'"]').val(),
						    'gpname': $('input[name="gpname'+CMC_name+'"]').val(),
						    'village': $('input[name="village'+CMC_name+'"]').val(),
						    'unit': $('input[name="unit'+CMC_name+'"]').val(),
						    'total_unit': $('input[name="total_unit'+CMC_name+'"]').val(),
						    'rate': $('input[name="rate'+CMC_name+'"]').val(),
						    'igst': $('select[name="igst'+CMC_name+'"]').val(),
						    'cgst': $('select[name="cgst'+CMC_name+'"]').val(),
						    'sgst': $('select[name="sgst'+CMC_name+'"]').val(),
						    'gst_val': $('input[name="gst_val'+CMC_name+'"]').val(),
						    'amount': $('input[name="amount'+CMC_name+'"]').val(),
						    'req_basic_pay': $('input[name="req_basic_pay'+CMC_name+'"]').val(),
						    'req_gst_pay': $('input[name="req_gst_pay'+CMC_name+'"]').val(),
						});

				 	});
				 	// console.log(checked_BM);

				 	$('input[name="check[]"]:checked').each(function(){

			 			let check_det_val=$(this).val();
			 			//let period = $('input[name="unit_pr'+check_det_val+'"]').val();
			 			//alert(period);
				  		checked_cmc_detl.push({
				  			'habitate':check_det_val,
						    'period': $('input[name="period_dt'+check_det_val+'"]').val(),
						    'unit_pr': $('input[name="unit_pr'+check_det_val+'"]').val(),
						    'raised_unit': $('input[name="bill_unit'+check_det_val+'"]').val(),
						});

				 	});
					 	// console.log(checked_cmc_detl);

					var temp_data = { "project_id":project_id, "subproject_id":subproject_id, "uniq_id":uniq_id, "checked_cmc_detl":checked_cmc_detl, "checked_CMC":checked_CMC  };

					
					if(k<1){

					$.ajax({
						url:'collection_webapi/cmc_billprint_submit_temp.php',
						data:temp_data,
						type:'POST',
						dataType: 'json',
						beforeSend:function(){
							

						},
						success:function(response){
						if ( response == 2 ) 
							{
								alert("DATA NOT SUBMITTED");
							}
							else
							{
								//$('input[name="uniq_id_further"]').val(response);

								//$('#detail_rec_btn').html('<button class="btn btn-primary btn-outline btn-sm">SHOW DETAIL RECORD</button>');

								//Show_Detail_Record_temp(response, project_id, subproject_id, event);

								/*if ( bill_against == '1' || bill_against == '2' ) 
								{
									$('#ssp .total_unit, #ssp .tax_amount, #ssp select, #ssp .gst_val, #ssp .amount, #ssp .req_basic_pay,  #ssp .req_gst_pay, #ssp .bill_unit').val('');
									$('#ssp input[type="checkbox"]').removeAttr('checked');
									$('.bill_unit').prop("readonly",true);
								}

								if ( bill_against == '3' ) 
								{

								}*/
								$("#show_submit").show();
								//bill_against_detail(bill_against);

								$('#add_btn_row').append('<span class="alert alert-success" style="margin-left:10px;" ><b>Successfully Added On List.</b></span>');

							}

							setTimeout(function(){
							  	if ( $('#add_btn_row span').length > 0 ) 
							  	{
							    	$('#add_btn_row span').remove();
							  	}
							}, 4000);

						}
					});
					}

				}
				</script>


				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">GST.No</label>

				<input type="text" name="gst_no" class="form-control" id="gst_no" readonly value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->gst_no; } ?>">
				</div>
				</div>
				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">PAN.No</label>
				<input type="text" name="pan_no" class="form-control" id="pan_no" readonly value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->pan_no; } ?>">

				</div>

				</div>
			</div>



			<div class="col-lg-12">
				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Organisation</label>
				<select name="billing_from" id="billing_from" class="form-control" style="color:black;font-weight: bold">
				<?php if(isset($_GET['edit_id'])){
				$edt = $_GET['edit_id'];
				$sql_udpt = mysqli_query($con,"SELECT x.*,y.organisation FROM coll_cmc_billprint x,prj_organisation y WHERE x.id='$edt' AND x.orgn=y.id ORDER BY organisation");
				$fetch_updt = mysqli_fetch_object($sql_udpt);

				echo '<option value="'. $fetch_updt->orgn . '">' . $fetch_updt->organisation .'</option>';
				}
				?>
				<option value="">--Select Organisation--</option>
				<?php
				$sql = "SELECT id,organisation FROM prj_organisation";
				$res = mysqli_query($con,$sql);
				while ($fetch_org = mysqli_fetch_object($res)) {?>
				<option value="<?php echo $fetch_org->id;?>"><?php echo $fetch_org->organisation;?></option>
				<?php
				}
				?>
				</select> 

				</div>
				</div>

				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Billing From</label>
				<select name="bill_frm" id="bill_frm" class="form-control" style="color:black;font-weight: bold;">
				<?php if(isset($_GET['edit_id'])){
				$edt = $_GET['edit_id'];
				$sql_udpt = mysqli_query($con,"SELECT x.*,y.sname,z.* FROM pur_address x,prj_state y,coll_cmc_billprint z  WHERE x.addrss_type='Billing Address' AND x.sid=y.id AND z.id='$edt' AND y.id=z.billing_from");

				$fetch_updt = mysqli_fetch_object($sql_udpt);

				echo '<option value="'. $fetch_updt->billing_from . '">' . $fetch_updt->sname .'</option>';

				?>
				<option value="">--Select Billing From--</option>
				<?php
				$sql = mysqli_query($con,"SELECT x.*,y.sname FROM pur_address x,prj_state y  WHERE x.addrss_type='Billing Address' AND x.sid=y.id AND x.org_id='$fetch_up->orgn'");
				$count = mysqli_num_rows($sql);
				if($count > 0){?>

				<?php
				while ($fetch_sql = mysqli_fetch_object($sql)) { ?>
				<option value="<?php echo $fetch_sql->sid;?>"><?php echo $fetch_sql->sname;?></option>
				<?php

				} }
				else {  ?>
				<option value="">NO DATA Found</option>
				<?php } } ?>
				</select> 

				</div>
				</div>
				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">GSTNO</label>
				<input type="text" name="gstn_no" id="gstn_no" class="form-control" readonly value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->gstn_no; } ?>">


				</div>
				<?php
				if(isset($_GET['edit_id'])){?>
				<input type="hidden" name="reqno" value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->req_no; } ?>">
				<?php
				}
				?>

				</div>
				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Date</label>

				<input type="text" name="date1" class="form-control" id="date1" value="<?php echo  date('Y-m-d');?>" readonly>
				</div>
				</div>

			</div>
			<div class="col-lg-12">
				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Instrument Date</label>
				<div class='input-group date' id='datetimepicker1' style="color:black;">

				<input type="text" class="form-control" name="ins_date" id="ins_date" value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->ins_date; } ?>" style="color:black">

				<span class="input-group-addon">

				<span class="glyphicon glyphicon-calendar"></span>

				</span>

				</div>
				</div>
				</div>

				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Collection Exe</label>
				<select name="collection_exe" id="collection_exe" class="form-control" style="color:black;font-weight:bolder;">
				<?php if(isset($_GET['edit_id'])){
				$edt = $_GET['edit_id'];
				$sql_udpt = mysqli_query($con,"SELECT x.*,y.fullname FROM coll_cmc_billprint x,mstr_emp y  WHERE x.id='$edt' AND x.collection_exe=y.id AND y.status='1'");
				$fetch_updt = mysqli_fetch_object($sql_udpt);

				echo '<option value="'. $fetch_updt->collection_exe . '">' . $fetch_updt->fullname .'</option>';
				}
				?>
				<option value="">--Collection Exe--</option>
				<?php
				$sqll = "SELECT id,fullname FROM mstr_emp WHERE status='1'";
				$res1 = mysqli_query($con,$sqll);
				while ($fetch_emp = mysqli_fetch_object($res1)) {?>
				<option value="<?php echo $fetch_emp->id;?>"><?php echo  $fetch_emp->fullname;?></option>
				<?php
				}
				?>

				</select> 

				</div>
				</div>

				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Bill Type</label>
				<select name="bill_type" id="bill_type" class="form-control">
					<?php 
						$PI_selected = $EI_selected = '';
						if( isset($_GET['edit_id']) )
						{ 
							$PI_selected = ( $fetch_up->bill_type=='PI' && $fetch_up->coll_status!=1) ? 'selected' : '';
							$EI_selected = ( $fetch_up->bill_type=='EI' || $fetch_up->coll_status==1) ? 'selected' : '';
						}
					?>
					<option value="">Select Bill Type</option>
					<option value="PI" <?= $PI_selected ?> >PI</option>
					<option value="EI" <?= $EI_selected ?> >EI</option>
				</select> 

				</div>
				</div>

			</div>
		</div>
		<div class="col-lg-12">
			<div class="col-lg-12">
			<div class="form-group"> 	
			<label for="taskto">Note</label>
			<textarea name="msg" id='msg' class="form-control" rows="3" cols="100" style="color:black;font-weight:bolder;"><?php if(isset($_GET['edit_id'])){
			echo $fetch_up->msg;
			}?> </textarea>

			</div>

			</div>
		</div>

		
		<?php

		if(isset($_GET['edit_id'])){ ?>

		<script>
		$(document).ready(function(){
		$('#bill_frm').change(function(){

		var billfrm = $('#bill_frm').val();
		billtype = $('#bill_type').val();
		project = $('#proj').val();
		subproject = $('#spid').val();
		client_gst =  $('#gst_no').val();
		state_gst = $('#gstn_no').val();
		edit = '<?php echo $_GET['edit_id'];?>';
		orgn_id = $('#billing_from').val();
		if(billfrm != ''){
		$.ajax({
		url:'get_gst_state.php',
		data:{org_id:orgn_id,billfrm_id:billfrm},
		type:'POST',
		success:function(rat){
		var ss1 = $.trim(rat);
		$('#gstn_no').val(ss1);



		}
		});
		$.ajax({
		url:'get_cmc_ei_report.php',
		data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,orgn:orgn_id,bill_frm:billfrm,st_gst:state_gst,edit_id:edit},
		type:'POST',
		success:function(cat){
		var ss = $.trim(cat);
		//alert(ss);
		$('#ssp').html(ss);
		}
		});

		}

		//alert()




		});
		});

		</script>
		<?php }?>

			<div class="col-lg-12">
			<?php
			if(isset($_POST['edit_id'])){}
			?>
			<input type="hidden" name="<?php if(isset($_GET['edit_id'])){echo "uptsksbmt";} else{echo "tsksubmit";}?>">
			</div>                   

		</form>
			<div  id="ssp" style="margin-top: 20px;">

			</div>
			<div class="col-lg-12" id="ssp1" style="margin-top: 20px;">

			</div>

			<div class="col-lg-6" id="add_btn_row">
						
			</div>
			<div class="col-lg-6" id="detail_rec_btn">
						
			</div> <!-- to show detail temporary record button -->

			<div class="col-lg-12" id="Detail_Record">
			</div>

		

			<p style="padding-top:20px;">&nbsp;</p>
			<div class="col-lg-12" id="show_submit" style="display: none;">
			<?php
			if(isset($_POST['edit_id'])){}
			?>
			<input type="button" name="<?php if(isset($_GET['edit_id'])){echo "uptsksbmt";} else{echo "tsksbmt";}?>" id="tsksbmt"
			value="<?php if(isset($_GET['edit_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;border-radius: 3rem">
			</div>

<!-- //Body Ends Here -->    	
		</div>
	<!-- /.row -->
	</div>

            <!-- /#page-wrapper -->
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

       
 	<button id="back-to-top" class="btn btn-primary back-to" ><i class="fa fa-sort-asc fa-2x" aria-hidden="true"></i></button>
        <!-- Metis Menu Plugin JavaScript -->
	<script src="../js/metisMenu.min.js"></script>

	<!-- Custom Theme JavaScript -->
	<script src="../js/startmin.js"></script>

    </body>
    <script>
    function fullscreen()
  	{
    $('.sidebar').hide();
    $('#page-wrapper').css("margin-left","0px");
    $('#sst').css("margin-left","0px");
    $('#maxim').hide();
    $('#minim').show();
	} 
	function miniscreen()
	{
	$('.sidebar').show();
	$('#page-wrapper').css("margin-left","250px");
	$('#minim').hide();
	$('#maxim').show();
	}
    </script>
    <script>
	//for scroll top
	$(document).ready(function(){
		$(window).scroll(function () {
		if ($(this).scrollTop() > 50) {
		$('#back-to-top').fadeIn();
		} else {
		$('#back-to-top').fadeOut();
		}
		});
		// scroll body to 0px on click
		$('#back-to-top').click(function () {
		$('body,html').animate({
		scrollTop: 0
		}, 400);
		return false;
		});
	});
    </script>
</html>
