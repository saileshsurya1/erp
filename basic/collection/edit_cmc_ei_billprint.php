<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../workflownotif.php');

$url= $_SERVER['HTTP_HOST'];   

   // Append the requested resource location to the URL   
   $url.= $_SERVER['REQUEST_URI'];    
         
   $str = $url;
   $rmv_bfr = "collection/";
   $newString = strstr($str, $rmv_bfr);
   $ses_link= "collection/convert_cmc_ei.php";
   $_SESSION['menu_link1'] = $ses_link;

   if(isset($_GET['ei_type']) && $_GET['ei_type']==2){
   	$_SESSION['menu_link']="collection/cmc_bill_list_approve.php";
   }
   //exit;
   //echo $_SESSION['menuid'];exit;
?>
<?php include '../get_fields_function.php'; // include function Portion ?>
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
//print_r($_POST);exit;
if(isset($_POST['uptsksbmt'])) // Add query
{
	if(isset($_POST['ei_type']) && $_POST['ei_type']==2){
	$field_link= "collection/cmc_billprint_request.php";
	}else{
	$field_link= "collection/convert_cmc_ei.php";
	}
	

$prprd_by_id = $_SESSION['ERP_SESS_ID'];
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
$bill_typ = $_POST['bill_typ'];

$collection_exe = $_POST['collection_exe'];


$dated = $_POST['date1'];
$ins_date = $_POST['ins_date'];
$unique_id = $_POST['unique_id'];
$EI_inv_no = $_POST['EI_inv_no'];
$EI_invoice_date = $_POST['EI_invoice_date'];
$rcvd_amt = $_POST['rcvd_amt'];
$deduct_amt = $_POST['deduct_amt'];
$msge = $_POST['msg'];

$head_query = "SELECT hesr.id, hesr.ref_id, hesr.emp_name, hesr.department_id, hesr.dept_head, hesr.hierarchy_level, emp.id AS empid, emp.mstr_ref_id, emp.fullname FROM hr_employee_service_register AS hesr ";

	$where_fin = "AND emp.status='1' AND hesr.department_id='2' AND hesr.hierarchy_level='1'";
	$where_com = "AND emp.status='1' AND hesr.department_id='9' AND hesr.hierarchy_level='1'";
	$where_final = "AND emp.status='1' AND hesr.department_id='0' AND hesr.hierarchy_level='0'";

	$fin_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_fin." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_fin.") ");

	$first_approver = array();
	foreach ($fin_head as $key => $fin_approve) 
	{
	$first_approver[] = $fin_approve['dept_head'];
	}
	//print_r($first_approver);

	$comm_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_com." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_com.") ");// hesr.ref_id = 0 (old employee) hesr.ref_id != 0 (new)

	$second_approver = array();
	foreach ($comm_head as $key => $comm_approve) 
	{
	$second_approver[] = $comm_approve['dept_head'];
	}

	$third_approver = array("1");

if ( $bill_type=='EI' ) 
{

$query1="UPDATE `coll_cmc_billprint` SET `unique_id`='$unique_id', `project_id`='$pname',`sp_id`='$spid', `client_id`='$client_id', `client_name`='$client_name', `address`='$address', `email`='$email',`cell`='$cell', `gst_no`='$gst_no', `pan_no`='$pan_no', `orgn`='$billing_from', `collection_exe`='$collection_exe',`dated`='$dated',`gstn_no`='$gstn_no',`billing_from`='$bill_frm',`msg`='$msge' WHERE id='$edit_id'";
$sql1 = mysqli_query($con , $query1);


if($sql1){

	$dlt_mstr_value=mysqli_query($con,"DELETE FROM mstr_field_value WHERE entry_id='$edit_id' AND menu_link='$field_link'");
   $sql_ftch = mysqli_query($con,"SELECT * FROM mstr_field WHERE (menu_link='$_SESSION[menu_link]' OR menu_link='$_SESSION[menu_link1]') AND approve_status ='7' ORDER BY id ASC");
   if(mysqli_num_rows($sql_ftch)>0){
      while($ftch_row=mysqli_fetch_object($sql_ftch)){
         $f_name=$ftch_row->f_name;
         $field_id=$ftch_row->id;
         $field_value=$_POST[$f_name];

         $fld_val_sql="INSERT INTO `mstr_field_value` (`field_id`,`entry_id`, `menu_link`, `field_value`) VALUES ('".$field_id."', '".$edit_id."', '".$field_link."', '".$field_value."')" ;
            //echo "<br>";
            $fld_val_query=mysqli_query($con,$fld_val_sql);
      }
   }

	$sql_ei="SELECT * FROM coll_cmc_billprint_ei WHERE EI_inv_no='$EI_inv_no' AND approve_status IN ('2','5','8')";
	$ei_result=mysqli_query($con,$sql_ei);
	if(mysqli_num_rows($ei_result)>1){
		$approve_status=0;

		$query="UPDATE `coll_cmc_billprint_ei` SET `prprd_by_id`='".$prprd_by_id."',`unique_id`='".$unique_id."', `project_id`='".$pname."',`sp_id`='".$spid."', `client_id`='".$client_id."', `billing_from`='".$bill_frm."', `collection_exe`='".$collection_exe."', `dated`='".$dated."',`ins_date`='".$ins_date."',`approve_status`='".$approve_status."',`EI_inv_no`='".$EI_inv_no."',`EI_invoice_date`='".$EI_invoice_date."',`rcvd_amt`='".$rcvd_amt."',`deduct_amt`='".$deduct_amt."' WHERE bill_id='".$edit_id."'";
	}else if(mysqli_num_rows($ei_result)==1){
		$approve_status=0;

		$appr_id=implode(',', $first_approver);
		$notmsg="Approval Of Rechecked EI CMC bill print Of Invoice Number:".$EI_inv_no;
		sendWfnotification($con,$notmsg,$edit_id,"CMC Collection EI Bill Print",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php?tab_type=3",$_SESSION['ERP_SESS_ID']);

		$query="UPDATE `coll_cmc_billprint_ei` SET `approve_status`='".$approve_status."' WHERE EI_inv_no='".$EI_inv_no."'";
	}else if(mysqli_num_rows($ei_result)==0){
		$approve_status=0;

		$appr_id=implode(',', $first_approver);
		$notmsg="Approval Of Rechecked EI CMC bill print Of Invoice Number:".$EI_inv_no;
		sendWfnotification($con,$notmsg,$edit_id,"CMC Collection EI Bill Print",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php?tab_type=3",$_SESSION['ERP_SESS_ID']);

		$query="UPDATE `coll_cmc_billprint_ei` SET `prprd_by_id`='".$prprd_by_id."',`unique_id`='".$unique_id."', `project_id`='".$pname."',`sp_id`='".$spid."', `client_id`='".$client_id."', `billing_from`='".$bill_frm."', `collection_exe`='".$collection_exe."', `dated`='".$dated."',`ins_date`='".$ins_date."',`approve_status`='".$approve_status."',`EI_inv_no`='".$EI_inv_no."',`EI_invoice_date`='".$EI_invoice_date."',`rcvd_amt`='".$rcvd_amt."',`deduct_amt`='".$deduct_amt."' WHERE bill_id='".$edit_id."'";
	}

	}else{
	echo "<script>alert('Unsuccessful!');window.location.href = 'cmc_bill_list_ei_approve.php?msg=1&tab_type=2'</script>";	
	}
}//exit;

$sql = mysqli_query($con , $query);
if($sql){

		if($bill_typ == "PI"){
		$cmc_amt_EI = mysqli_query($con,"DELETE FROM `coll_cmc_amt_details` WHERE unique_id='$unique_id'");
		$cmc_amt_EI1 = mysqli_query($con,"DELETE FROM `coll_cmc_amt_details_ei` WHERE unique_id='$unique_id'");
		
		$sql_temp1="SELECT * FROM coll_cmc_amt_details_temp_ei WHERE unique_id='".$unique_id."'";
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
						if($total_unit!=0){
						$amt_temp="INSERT INTO coll_cmc_amt_details(unique_id,dist,block,gp,village,habitate,unit,total_unit,rate,basic_req_prcnt,gst_req_prcnt,igst,cgst,sgst,gst_val,amount) VALUES('$unique_id','$dist','$block','$gpname','$village','$habitate','$unit','$total_unit','$rate','$basic_req_prcnt','$gst_req_prcnt','$igst','$cgst','$sgst','$gst_val','$amount') ";
						$amt_dtls_sql = mysqli_query($con,$amt_temp);
						$last_id1 = $con->insert_id;

						$query_amt1="INSERT INTO `coll_cmc_amt_details_ei`(`unique_id`, `cmc_amt_id`, `bill_id`, `dist`, `block`, `gp`, `village`, `habitate`,  `unit`, `total_unit`, `rate`, `igst`, `cgst`, `sgst`, `gst_val`, `amount`, `basic_req_prcnt`, `gst_req_prcnt`) VALUES('".$unique_id."', '".$last_id1."', '".$edit_id."', '".$dist."', '".$block."', '".$gpname."', '".$village."', '".$habitate."', '".$unit."', '".$total_unit."', '".$rate."', '".$igst."', '".$cgst."','".$sgst."', '".$gst_val."', '".$amount."', '".$basic_req_prcnt."', '".$gst_req_prcnt."') ";

						$amt_amt_EI = mysqli_query($con,$query_amt1);
						}
					}
				}
			$cmc_amt_temp = mysqli_query($con,"DELETE FROM coll_cmc_amt_details_temp_ei WHERE unique_id='".$unique_id."'");
			}

			$dlt_dtl_temp = mysqli_query($con,"DELETE FROM coll_cmc_list_details WHERE unique_id='".$unique_id."'");

			$dlt_dtl_temp = mysqli_query($con,"DELETE FROM coll_cmc_list_details_ei WHERE unique_id='".$unique_id."'");

			$sql_temp2="SELECT * FROM coll_cmc_list_details_temp_ei WHERE unique_id='".$unique_id."'";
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
						if($raise_bill_unit!=0){
						$query_dtl1 = "INSERT INTO coll_cmc_list_details(unique_id,habitate,period,unit,raised_unit)VALUES('$unique_id','$habitate','$period_dt','$unit_pr','$raise_bill_unit') ";
						$bp_req_sql = mysqli_query($con,$query_dtl1);

						
						$dtl_sql="INSERT INTO `coll_cmc_list_details_ei`(unique_id,habitate,period,unit,raised_unit)VALUES('".$unique_id."', '".$habitate."', '".$period_dt."', '".$unit_pr."', '".$raise_bill_unit."') ";
						$bp_req_EI = mysqli_query($con,$dtl_sql);
						}
					}
					$main_habitate=substr($habitate,0,1);
					
				}

			$cmc_dtl_temp = mysqli_query($con,"DELETE FROM coll_cmc_list_details_temp_ei WHERE unique_id='".$unique_id."'");	
			}
		}else{

		$cmc_amt_EI = mysqli_query($con,"DELETE FROM `coll_cmc_amt_details` WHERE unique_id='$unique_id'");
		$cmc_amt_EI1 = mysqli_query($con,"DELETE FROM `coll_cmc_amt_details_ei` WHERE unique_id='$unique_id'");
		
		$sql_temp1="SELECT * FROM coll_cmc_amt_details_temp WHERE unique_id='".$unique_id."'";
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
						if($total_unit!=0){
						$amt_temp="INSERT INTO coll_cmc_amt_details(unique_id,dist,block,gp,village,habitate,unit,total_unit,rate,basic_req_prcnt,gst_req_prcnt,igst,cgst,sgst,gst_val,amount) VALUES('$unique_id','$dist','$block','$gpname','$village','$habitate','$unit','$total_unit','$rate','$basic_req_prcnt','$gst_req_prcnt','$igst','$cgst','$sgst','$gst_val','$amount') ";
						$amt_dtls_sql = mysqli_query($con,$amt_temp);
						$last_id1 = $con->insert_id;

						$query_amt1="INSERT INTO `coll_cmc_amt_details_ei`(`unique_id`, `cmc_amt_id`, `bill_id`, `dist`, `block`, `gp`, `village`, `habitate`,  `unit`, `total_unit`, `rate`, `igst`, `cgst`, `sgst`, `gst_val`, `amount`, `basic_req_prcnt`, `gst_req_prcnt`) VALUES('".$unique_id."', '".$last_id1."', '".$edit_id."', '".$dist."', '".$block."', '".$gpname."', '".$village."', '".$habitate."', '".$unit."', '".$total_unit."', '".$rate."', '".$igst."', '".$cgst."','".$sgst."', '".$gst_val."', '".$amount."', '".$basic_req_prcnt."', '".$gst_req_prcnt."') ";

						$amt_amt_EI = mysqli_query($con,$query_amt1);
						}
					}
				}
			
			}

			$dlt_dtl_temp = mysqli_query($con,"DELETE FROM coll_cmc_list_details WHERE unique_id='".$unique_id."'");

			$dlt_dtl_temp = mysqli_query($con,"DELETE FROM coll_cmc_list_details_ei WHERE unique_id='".$unique_id."'");

			$sql_temp2="SELECT * FROM coll_cmc_list_details_temp WHERE unique_id='".$unique_id."'";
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
						if($raise_bill_unit!=0){
						$query_dtl1 = "INSERT INTO coll_cmc_list_details(unique_id,habitate,period,unit,raised_unit)VALUES('$unique_id','$habitate','$period_dt','$unit_pr','$raise_bill_unit') ";
						$bp_req_sql = mysqli_query($con,$query_dtl1);

						
						$dtl_sql="INSERT INTO `coll_cmc_list_details_ei`(unique_id,habitate,period,unit,raised_unit)VALUES('".$unique_id."', '".$habitate."', '".$period_dt."', '".$unit_pr."', '".$raise_bill_unit."') ";
						$bp_req_EI = mysqli_query($con,$dtl_sql);
						}
					}
					$main_habitate=substr($habitate,0,1);
					
				}	
			}

		}
		
		if ( $bill_type=='EI' ) 
		{
		echo "<script>window.location.href = 'cmc_bill_list_ei_approve.php?msg=1&tab_type=2'</script>";
	    }else{
	   echo "<script>window.location.href = 'cmc_bill_list_ei_approve.php?msg=1&tab_type=2'</script>";	
	    }
	
	}else {
		$msg="Network Error... Kindly Try Again.";
		echo "<script>window.location.href = 'cmc_bill_list_ei_approve.php?msg=$msg&tab_type=2'</script>";
	}//exit;


//$last_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose `TelegramTask.php`
//exit;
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
function Validate_EIedit(){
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


	<?php 
   $sql_ftch = mysqli_query($con,"SELECT * FROM mstr_field WHERE (menu_link='$_SESSION[menu_link]' OR menu_link='$_SESSION[menu_link1]') AND approve_status='7' AND vld_sts=1 ORDER BY id ASC");
   if(mysqli_num_rows($sql_ftch)){
   $sl1=1;
   while($fetch = mysqli_fetch_object($sql_ftch)){
   
   if($fetch->f_type==1 || $fetch->f_type==2 || $fetch->f_type==3 || $fetch->f_type==6 || $fetch->f_type==7 || $fetch->f_type==8){
   ?>
   //alert("<?php echo $fetch->f_id;echo $sl1;?>");
   var <?php echo $fetch->f_id;echo $sl1;?>=$('#<?php echo $fetch->f_id;?>').val();
   if (<?php echo $fetch->f_id;echo $sl1;?> == "") {
      $('#<?php echo $fetch->f_id;?>').css("border","2px solid #ec1313");
      if(<?php echo $fetch->f_type;?>==2){
      alert("Please Select <?php echo $fetch->lbl;?>");
      $('#<?php echo $fetch->f_id;?>').focus();
      }else{
      alert("Please Enter <?php echo $fetch->lbl;?>");  
      $('#<?php echo $fetch->f_id;?>').focus();
      }
      
      return false;
   }
   <?php }
   if($fetch->f_type==4){
   ?>
   //alert("<?php echo $fetch->f_name;?>");
   if($('input[type=checkbox]:checked').length == 0)
   {
   alert ("Please Select <?php echo $fetch->lbl;?>");
   $('#<?php echo $fetch->f_id;?>').focus();
      return false;
   }
   <?php }
   if($fetch->f_type==5){
   ?>
   //alert("<?php echo $fetch->f_name;?>");
   if ($('input[name="<?php echo $fetch->f_name;?>"]:checked').length == 0) {
      alert("Please <?php echo $fetch->lbl;?>");
      $('#<?php echo $fetch->f_id;?>').focus();
      return false;
   }
   
   <?php }
   ?>
   <?php $sl1++;}}?>

	var checked = $(".chcl:checked").length > 0;
	if (!checked){
	alert("Please check at least one checkbox");
	return false;

	}
	var y=1;
	var e=0;
	  //alert(checked);
	  $('.chcl').each(function(){
	    if($('#ch'+y).is(":checked")){
	    var total_unit = $('#total_unit'+y).val();
	    if(total_unit=="" || total_unit==0){
	      e++;	
	      $('#total_unit'+y).css("border","2px solid #ec1313");
	      alert("Please enter Total Unit");
	      $('#total_unit'+y).focus();
	      return false;
	    }
	    var tax_amount = $('#tax_amount'+y).val();
	    if(tax_amount=="" || tax_amount==0){
	      e++;
	      $('#tax_amount'+y).css("border","2px solid #ec1313");
	      alert("Please enter Total Basic amount");
	      $('#tax_amount'+y).focus();
	      return false;
	    }
	    var gg = $('#gg'+y).val();
	    if(gg=="" || gg==0){
	    	e++;
	      $('#gg'+y).css("border","2px solid #ec1313");
	      
	      var cgst = $('#cgst'+y).val();
	      if(cgst!=""){
	       $('#sgst'+y).css("border","2px solid #ec1313"); 
	      }
	      var sgst = $('#sgst'+y).val();
	      if(sgst!=""){
	       $('#cgst'+y).css("border","2px solid #ec1313"); 
	      }
	      var igst = $('#igst'+y).val();
	      if(igst=="" && cgst=="" && sgst==""){
	       $('#igst'+y).css("border","2px solid #ec1313");
	       $('#cgst'+y).css("border","2px solid #ec1313");
	       $('#sgst'+y).css("border","2px solid #ec1313"); 
	      }
	      
	      alert("Please enter GST Value");
	      $('#gg'+y).focus();
	      return false;
	    }
	    var amount = $('#amount'+y).val();
	    if(amount=="" || amount==0){
	    	e++;
	      $('#amount'+y).css("border","2px solid #ec1313");
	      alert("Please enter Total amount");
	      $('#amount'+y).focus();
	      return false;
	    }
		}
	    y++;
	  });
	//alert(e);
	if(e>0){
	return false;
	}
	var checked = $(".chk:checked").length > 0;
	if (!checked) 
	{

	alert("Please check at least one checkbox");
	return false;
	}

	//alert('submit');
	
	let rcvd_amt = $('#rcvd_amt').val(),
	deduct_amt = $('#deduct_amt').val(),
	g_total_amnt = $('#g_total_amnt').val();
	if(rcvd_amt!=""){
		let total_amt = parseFloat(rcvd_amt) + parseFloat(deduct_amt);

		if ( total_amt!=g_total_amnt ) 
		{
		
		alert("Please ensure that RECEIVED + DEDUCTION = GRAND TOTAL");
		$('#rcvd_amt').css("border","1px solid red");
		$('#deduct_amt').css("border","1px solid red");
		$('#g_total_amnt_').css("border","1px solid red");
		return false;
		}else{
		add_bill_against_temp(event);
		return true;
		}
	}
	else {
	//alert('submit');
	add_bill_against_temp(event);
	return true;
	}

}

function Form_insert(){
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
	var y=1;
	var e=0;
	  //alert(checked);
	  $('.chcl').each(function(){
	    if($('#ch'+y).is(":checked")){
	    var total_unit = $('#total_unit'+y).val();
	    if(total_unit=="" || total_unit==0){
	      e++;	
	      $('#total_unit'+y).css("border","2px solid #ec1313");
	      alert("Please enter Total Unit");
	      $('#total_unit'+y).focus();
	      return false;
	    }
	    var tax_amount = $('#tax_amount'+y).val();
	    if(tax_amount=="" || tax_amount==0){
	      e++;
	      $('#tax_amount'+y).css("border","2px solid #ec1313");
	      alert("Please enter Total Basic amount");
	      $('#tax_amount'+y).focus();
	      return false;
	    }
	    var gg = $('#gg'+y).val();
	    if(gg=="" || gg==0){
	    	e++;
	      $('#gg'+y).css("border","2px solid #ec1313");
	      
	      var cgst = $('#cgst'+y).val();
	      if(cgst!=""){
	       $('#sgst'+y).css("border","2px solid #ec1313"); 
	      }
	      var sgst = $('#sgst'+y).val();
	      if(sgst!=""){
	       $('#cgst'+y).css("border","2px solid #ec1313"); 
	      }
	      var igst = $('#igst'+y).val();
	      if(igst=="" && cgst=="" && sgst==""){
	       $('#igst'+y).css("border","2px solid #ec1313");
	       $('#cgst'+y).css("border","2px solid #ec1313");
	       $('#sgst'+y).css("border","2px solid #ec1313"); 
	      }
	      
	      alert("Please enter GST Value");
	      $('#gg'+y).focus();
	      return false;
	    }
	    var amount = $('#amount'+y).val();
	    if(amount=="" || amount==0){
	    	e++;
	      $('#amount'+y).css("border","2px solid #ec1313");
	      alert("Please enter Total amount");
	      $('#amount'+y).focus();
	      return false;
	    }
		}
	    y++;
	  });
	if(e>0){
	return false;
	}
	var checked = $(".chk:checked").length > 0;
	if (!checked) 
	{

	alert("Please check at least one checkbox");
	return false;
	}
	else {
	$("#bill_print").submit();
	return true;
	}

}
</script>

<style >
	

</style>
    </head>
    <body>
<script type="text/javascript">
	function Delete_Form(bill_id){
		//alert(bill_id);
		if(bill_id!=""){
		var uniq_id=$('#unique_id').val();
		var dlt_id=$('#dlt_id').val(bill_id);
		var u_id=$('#u_id').val(uniq_id);
		$("#bill_id").submit();
		}
	}
</script>
<?php 
if(isset($_GET["dlt_id"]) && isset($_GET["u_id"])){
$dlt_id=$_GET["dlt_id"];
$uniq_id=$_GET["u_id"];
	echo $dlt_sql1="DELETE FROM `coll_cmc_billprint_ei` WHERE `bill_id`='$dlt_id' AND unique_id='$uniq_id'";
	$dlt_EI = mysqli_query($con,$dlt_sql1);
	$updt_cmc_sql="UPDATE `coll_cmc_billprint` SET coll_status='0' WHERE `id`='$dlt_EI'";
	$bill_print_request_sql=mysqli_query($con,$updt_cmc_sql);
	if($dlt_EI){
	$dlt_amt_EI = mysqli_query($con,"DELETE FROM `coll_cmc_amt_details_ei` WHERE unique_id='$uniq_id'");
	$dlt_amt_temp_EI = mysqli_query($con,"DELETE FROM `coll_cmc_amt_details_temp_ei` WHERE unique_id='$uniq_id'");

	$dlt_amt_EI = mysqli_query($con,"DELETE FROM `coll_cmc_list_details_ei` WHERE unique_id='$uniq_id'");

	$dlt_dtl_temp_EI = mysqli_query($con,"DELETE FROM `coll_cmc_list_details_temp_ei` WHERE unique_id='$uniq_id'");

	$dlt_dtl_aprv_EI = mysqli_query($con,"DELETE FROM `cmc_coll_billprint_aprv` WHERE unique_id='$uniq_id' AND bill_type='EI'");


	echo "<script>window.location.href = 'cmc_bill_list_ei_approve.php'</script>";	
	}
	
}
?>
<form name="bill_id" id="bill_id" method="get">
	<input type="hidden" name="dlt_id" id="dlt_id" value="">
	<input type="hidden" name="u_id" id="u_id" value="">
</form>
<div id="wrapper">

	<!-- Navigation -->
	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

	<?php require_once('../header.php'); // include Header Portion ?>

	<?php require_once('../menu.php'); // include Menu Portion ?>

	</nav>

<div id="page-wrapper">
	<div class="row" >

	<div class="col-lg-12">
	<h4 class="page-header">CMC EI BILL PRINT REQUEST</h4>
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
				<input type="hidden" name="ei_type" id="ei_type" value="<?php echo $_GET['ei_type'];?>">
				
				<select name="pname" id="proj" class="form-control" >

				<?php
				if(isset($_GET['edit_id'])){
				$edt = $_GET['edit_id'];
				$sql_udpt = mysqli_query($con,"SELECT x.*,y.pname FROM coll_cmc_billprint x,prj_project y WHERE x.id='$edt' AND x.project_id=y.id ORDER BY pname");
				$fetch_updt = mysqli_fetch_object($sql_udpt);
				$prj_id = $fetch_updt->project_id;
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
				$sql_udpt = mysqli_query($con,"SELECT x.*,y.spname FROM coll_cmc_billprint x,prj_subproject y WHERE x.id='$edt' AND x.sp_id=y.id ORDER BY spname");
				$fetch_updt = mysqli_fetch_object($sql_udpt);
				$sub_prj_id = $fetch_updt->sp_id;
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
				<input type="hidden" name="ins_date" id="ins_date" value="<?php echo $fetch_up->ins_date;?>">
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
				<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Organisation</label>
				
				<?php if(isset($_GET['edit_id'])){
				$edt = $_GET['edit_id'];
				$sql_udpt = mysqli_query($con,"SELECT x.*,y.organisation FROM coll_cmc_billprint x,prj_organisation y WHERE x.id='$edt' AND x.orgn=y.id ORDER BY organisation");
				$fetch_updt = mysqli_fetch_object($sql_udpt);
				?>
				<input type="text" name="org_name" class="form-control" id="org_name" readonly="" value="<?php echo $fetch_updt->organisation;?>">

				<input type="hidden" name="billing_from" id="billing_from" value="<?php echo $fetch_updt->orgn;?>"> 
				<input type="hidden" name="bill_typ" id="bill_typ" value="EI">
				<input type="hidden" name="bill_type" id="bill_type" value="EI">

				<?php
				}
				?>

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
			
			<?php if(isset($_GET['edit_id'])){
				$edt = $_GET['edit_id'];
				$sql_udpt = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE bill_id='$edt'");
				$fetch_ei = mysqli_fetch_object($sql_udpt);
				if($fetch_ei->PI_inv_no!=""){
				?>
			<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Received amount</label>
				<input type="text" class="form-control" name="rcvd_amt" id="rcvd_amt" value="<?php echo $fetch_ei->rcvd_amt;?>">

				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">Deduct amount</label>
				<input type="text" class="form-control" name="deduct_amt" id="deduct_amt" value="<?php echo $fetch_ei->deduct_amt;?>">

				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">EI No.</label>
				<input type="text" class="form-control" name="EI_inv_no" id="EI_inv_no" value="<?php echo $fetch_ei->EI_inv_no;?>">

				</div>
			</div>
			<div class="col-lg-3">
				<div class="form-group"> 	
				<label for="taskto">EI Date</label>
				<input type="date" class="form-control" name="EI_invoice_date" id="EI_invoice_date" value="<?php echo $fetch_ei->EI_invoice_date;?>">

				</div>
			</div>
			<?php
			$x=3; 
			//echo "SELECT * FROM mstr_field WHERE (menu_link='$_SESSION[menu_link]' OR menu_link='$_SESSION[menu_link1]') AND approve_status ='7' ORDER BY id ASC";
			$sql_ftch = mysqli_query($con,"SELECT * FROM mstr_field WHERE (menu_link='$_SESSION[menu_link]' OR menu_link='$_SESSION[menu_link1]') AND approve_status ='7' ORDER BY id ASC");
			if(mysqli_num_rows($sql_ftch)){
			while($fetch = mysqli_fetch_object($sql_ftch)){
			if($x==4){
			$x=1;
			?>
			<div class="clearfix"></div>
			<?php }?>
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
			<div class="form-group">
			   <label><?php echo $fetch->lbl;?></label>
			   <?php echo edit_get_Field($con,$fetch->f_type,$fetch->f_name,$fetch->f_id,$fetch->id,$edt);?>
			</div>
			</div>
			<?php
			$x++;} }
			?>
			<?php }else{?>
			<input type="hidden" class="form-control" name="rcvd_amt" id="rcvd_amt" value="">
			<input type="hidden" class="form-control" name="deduct_amt" id="deduct_amt" value="">
			<input type="hidden" class="form-control" name="EI_inv_no" id="EI_inv_no" value="">
			<input type="hidden" class="form-control" name="EI_invoice_date" id="EI_invoice_date" value="">

			<?php }}?>
			<?php
			if(isset($_GET['ei_type']) && $_GET['ei_type']==2){
			$x=1; 
			//echo "SELECT * FROM mstr_field WHERE (menu_link='$_SESSION[menu_link]' OR menu_link='$_SESSION[menu_link1]') AND approve_status ='7' ORDER BY id ASC";
			$sql_ftch = mysqli_query($con,"SELECT * FROM mstr_field WHERE (menu_link='$_SESSION[menu_link]' OR menu_link='$_SESSION[menu_link1]') AND approve_status ='7' ORDER BY id ASC");
			if(mysqli_num_rows($sql_ftch)){
			while($fetch = mysqli_fetch_object($sql_ftch)){
			if($x==4){
			$x=1;
			?>
			<div class="clearfix"></div>
			<?php }?>
			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
			<div class="form-group">
			   <label><?php echo $fetch->lbl;?></label>
			   <?php echo edit_get_Field($con,$fetch->f_type,$fetch->f_name,$fetch->f_id,$fetch->id,$edt);?>
			</div>
			</div>
			<?php
			$x++;} }
			?>
			<?php }?>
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

		
		<?php if(isset($_GET['edit_id'])){ ?>
				<script>
				function add_bill_against_temp(e)
				{
					e.preventDefault();
					//alert('hii');
					let error = 0;
					let project_id = $('#proj').val();
					let subproject_id = $('#spid').val();
					let unique_id = $('#unique_id').val();
					let uniq_id = $('#uniq_id').val();
					let bill_typ = $('#bill_typ').val();
					//alert(uniq_id);
					if(unique_id!=""){
					let uniq_id = unique_id;
					}else{
					
					$('#unique_id').val(uniq_id);
					}
					let bill_frm = $('#bill_frm').val();
					
					
					let checked_CMC = []; let checked_cmc_detl = [];
					
					let k=0;
					$('input[name="chkc[]"]:checked').each(function(){

			 			let CMC_name=$(this).val();
			 			var t_unit=$('input[name="total_unit'+CMC_name+'"]').val();
			 			if(t_unit==""){
			 				k=1;
			 			}
			 			//alert(t_unit);
				  		checked_CMC.push({
						    'habitate': $('input[name="habitate'+CMC_name+'"]').val(),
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
			 			//let period = $('input[name="habit'+check_det_val+'"]').val();
			 			//alert(period);
				  		checked_cmc_detl.push({
				  			'habitate':$('input[name="habit'+check_det_val+'"]').val(),
						    'period': $('input[name="period_dt'+check_det_val+'"]').val(),
						    'unit_pr': $('input[name="unit_pr'+check_det_val+'"]').val(),
						    'raised_unit': $('input[name="bill_unit'+check_det_val+'"]').val(),
						});

				 	});
					 	// console.log(checked_cmc_detl);
					//alert(uniq_id);
					var temp_data = { "project_id":project_id, "subproject_id":subproject_id, "uniq_id":uniq_id,"bill_typ":bill_typ,"checked_cmc_detl":checked_cmc_detl, "checked_CMC":checked_CMC  };
					
					if(k<1){

					$.ajax({
						url:'ajax_Collection/cmc_billprint_submit_temp_ei.php',
						data:temp_data,
						type:'POST',
						dataType: 'html',
						beforeSend:function(){
							

						},
						success:function(response){
						//alert(response);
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
								let unique_id = $('#unique_id').val();
								bill_details(unique_id);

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

				function bill_details(unique_id){
					let project_id = $('#proj').val();
					let subproject_id = $('#spid').val();
					let bill_typ = $('#bill_typ').val();

					if(bill_typ=="PI"){
					$.ajax({
						url:'ajax_Collection/get_cmc_record_details_ei.php',
						data:{ type:1, unique_id:unique_id, project_id:project_id, subproject_id:subproject_id },
						type:'POST',
						dataType: 'html',
						beforeSend:function(){

						},
						success:function(response){
							$('#Detail_Record1').html(response);
						}
					});
					}else{

						$.ajax({
						url:'ajax_Collection/get_cmc_record_details.php',
						data:{ type:1, unique_id:unique_id, project_id:project_id, subproject_id:subproject_id },
						type:'POST',
						dataType: 'html',
						beforeSend:function(){

						},
						success:function(response){
							$('#Detail_Record1').html(response);
						}
					});

					}

				}
				</script>
				<script>
					function Edit_ei(){

					//$('#bill_frm').change(function(){

					var billfrm = $('#bill_frm').val();
					billtype = $('#bill_type').val();
					project = $('#proj').val();
					subproject = $('#spid').val();
					client_gst =  $('#gst_no').val();
					state_gst = $('#gstn_no').val();
					edit = '<?php echo $_GET['edit_id'];?>';
					orgn_id = $('#billing_from').val();
					ttl_amount = $('#ttl_amount').val();
					
					$.ajax({
					url:'get_cmc_ei_report.php',
					data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,orgn:orgn_id,bill_frm:billfrm,st_gst:state_gst,ttl_amount:ttl_amount,edit_id:edit},
					type:'POST',
					success:function(cat){
					var ss = $.trim(cat);
					//alert(ss);
					$('#ssp').html(ss);
					}
					});
					$('#add_btn_row').html('<input type="button" name="tsksbmt" id="tsksbmt" class="btn btn-primary mr-2 add_temp_btn" onclick="Validate_EIedit()" value="UPDATE BILL">');

					}

				</script>
			<?php }?>
		
			<?php if(isset($_GET['edit_id'])){
			$edt = $_GET['edit_id'];
			?>
			<div class="col-lg-12" id="Detail_Record">
				<h3>EI Record</h3>
				<table class="table table-condensed">
					<thead style="background: #7fffca70;">
					  <tr>
						<th>SL.NO</th>
						<th>DIST</th>
						<th>BLOCK</th>
						<th>GP</th>
						<th>VILL</th>
						<th>HABITAT</th>
						<th>UNIT</th>
						<th>TOTAL UNIT</th>
						<th>RATE</th>
						<th>TOTAL BASIC</th>
						<!-- <th>IGST</th> -->
						<th>GST VALUE</th>
						<th>Grand Total</th>
					  </tr>
					</thead>
					<tbody>
						<?php 
						//$fetch_unique_id = $fetch_query->unique_id;
						$y  =1;
					    
						$res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE   y.sp_name = '$sub_prj_id' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");
						$count = mysqli_num_rows($res);
						if($count > 0){
						$res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE   y.sp_name = '$sub_prj_id' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");

						}else{
						$res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM main_prj_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE  z.project_id = '$prj_id' AND z.subprj_id = '$sub_prj_id' AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");

						}

						
						$sql_tt = "SELECT d.distname as dist1,b.blockname as block1,g.gpname as gp1,v.villagename as vil1, y.* FROM coll_cmc_billprint x,coll_cmc_amt_details y,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.id='$edt' AND y.unique_id=x.unique_id AND d.id=y.dist AND b.id=y.block AND g.id=y.gp AND v.id=y.village";
						$tt_result = mysqli_query($con,$sql_tt);
						$total_basic=0;
						$total_gst=0;
						$total_amount=0;
						$amt_detls_num=mysqli_num_rows($tt_result);
						?>
						<input type="hidden" name="amt_detls_num" class="form-control" id="amt_detls_num" value="<?php echo $amt_detls_num;?>">
						<?php
    					while($fetch = mysqli_fetch_object($tt_result)){

    					$total_basic_val=$fetch->amount-$fetch->gst_val;
    					$total_basic=$total_basic+$total_basic_val;

    					$total_gst_val=$fetch->gst_val;
    					$total_gst=$total_gst+$total_gst_val;

    					$total_amt_val=$fetch->amount;
    					$total_amount=$total_amount+$total_amt_val;	
						?>
						
						<tr>
							<td><?php echo $y;?>
							
							</td>
							<td><?php echo $fetch->dist1;?>
							</td>
							<td><?php echo $fetch->block1;?>
							</td>
							<td><?php echo $fetch->gp1;?>
							</td>
							<td><?php echo $fetch->vil1;?>
							</td>
							<td><?php $habitate=$fetch->habitate; echo $habitate?>
							
							</td>
							<td><?php $unt =  $fetch->unit;echo $unt;?>
							</td>
							<td>
								<span><?php echo $fetch->total_unit;?></span>
								
							</td>
							<td>
							<?php
							$result1 = mysqli_query($con,"SELECT main_basic FROM prj_valuation WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id'");
							if(mysqli_num_rows($result1) > 0){
							$fetch_rate = mysqli_fetch_object($result1);
							$rate =  $fetch_rate->main_basic;
							}else{
							$result1 = mysqli_query($con,"SELECT basic_amount FROM main_valuation_add WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id'");
							$fetch_rate = mysqli_fetch_object($result1);
							$rate =  $fetch_rate->basic_amount;
							}

							?>
							<span><?php echo $rate;?></span>
							
							</td>
							<td>
								<span><?php echo $total_basic_val;?></span>
								
							</td>
							<!-- <td>
								<select class="form-control si<?php echo $fetch->habitatname;?>" name="igst<?php echo $fetch->habitatname;?>" id="igst<?php echo $i;?>">

									<option value="">SELECT IGST</option>
									<?php
									$sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";
									$res_igst = mysqli_query($con,$sql_igst);
									while ($fetch_igst = mysqli_fetch_object($res_igst)) {?>
									<option value="<?php echo $fetch_igst->id;?>" <?php if($fetch_igst->id==$fetch->igst){echo "selected";} ?>><?php echo $fetch_igst->gstslab;?></option>
									<?php
									}
									?>
								</select>
							</td> -->
							<td>
								<span><?php if(isset($fetch->gst_val)){ echo $fetch->gst_val;}?></span>
							
							</td>
							<td>
								<span><?php if(isset($fetch->amount)){ echo $fetch->amount;}?></span>
								
							</td>
						</tr>
						<?php $y++; }?>
						<tr>
							<th colspan="9" style="text-align:right">TOTAL</th>
							<th class="total_basic">
								<span><?php echo $total_basic;?></span>
							</th>
							<th class="total_gst">
								<span><?php echo $total_gst;?></span>		
							</th>
							<th class="grand_total">
								<span><?php echo $total_amount;?></span>
								<input type="hidden" name="ttl_amount" id="ttl_amount" value="<?php echo $total_amount;?>">  	
							</th>
						</tr>
						<tr>
							<td colspan="11" style="text-align:right">
							<span class="btn btn-primary btn-outline btn-xs" onclick="Edit_ei();">EDIT
							</span>
							<td>
							<span class="btn btn-danger btn-outline btn-xs" onclick="Delete_Form('<?php echo $_GET['edit_id'];?>')">DELETE</span>
							</td>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
			<?php }?>
			<input type="hidden" name="<?php if(isset($_GET['edit_id'])){echo "uptsksbmt";} else{echo "tsksubmit";}?>">
			</form>
		</div>
		<div class="row">
			<div class="col-lg-12">
			<div  id="ssp" style="margin-top: 20px;">
			</div>

			<div class="col-lg-6" id="add_btn_row">
						
			</div>
			<p style="padding-top:20px;">&nbsp;</p>

			<div class="col-lg-12" id="show_submit" style="display: none;">
			
			<button class="btn btn-success mr-2" style="float:right;border-radius: 3rem" onclick="Form_insert();">UPDATE</button>
			</div>
			
			<div class="col-lg-12" id="Detail_Record1" style="margin-top: 20px;">
			</div>
			<?php if(isset($_GET['edit_id'])){
			$edt = $_GET['edit_id'];
			$sql_tt = "SELECT d.distname as dist1,b.blockname as block1,g.gpname as gp1,v.villagename as vil1, y.* FROM coll_cmc_billprint x,coll_cmc_amt_details_temp y,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.id='$edt' AND x.bill_type='PI' AND y.unique_id=x.unique_id AND d.id=y.dist AND b.id=y.block AND g.id=y.gp AND v.id=y.village";
			$tt_result = mysqli_query($con,$sql_tt);
			$amt_detls_num=mysqli_num_rows($tt_result);
			if($amt_detls_num>0){
			?>
			<div class="col-lg-12" id="ssp1">
				<h3>PI Record</h3>
				<table class="table table-condensed">
					<thead style="background: #7fffca70;">
					  <tr>
						<th>SL.NO</th>
						<th>DIST</th>
						<th>BLOCK</th>
						<th>GP</th>
						<th>VILL</th>
						<th>HABITAT</th>
						<th>UNIT</th>
						<th>TOTAL UNIT</th>
						<th>RATE</th>
						<th>TOTAL BASIC</th>
						<!-- <th>IGST</th> -->
						<th>GST VALUE</th>
						<th>Grand Total</th>
					  </tr>
					</thead>
					<tbody>
						<?php 
						//$fetch_unique_id = $fetch_query->unique_id;
						$y  =1;
					    
						$res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE   y.sp_name = '$sub_prj_id' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");
						$count = mysqli_num_rows($res);
						if($count > 0){
						$res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE   y.sp_name = '$sub_prj_id' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");

						}else{
						$res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM main_prj_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE  z.project_id = '$prj_id' AND z.subprj_id = '$sub_prj_id' AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");

						}

						
						$sql_tt = "SELECT d.distname as dist1,b.blockname as block1,g.gpname as gp1,v.villagename as vil1, y.* FROM coll_cmc_billprint x,coll_cmc_amt_details_temp y,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.id='$edt' AND x.bill_type='PI' AND y.unique_id=x.unique_id AND d.id=y.dist AND b.id=y.block AND g.id=y.gp AND v.id=y.village";
						$tt_result = mysqli_query($con,$sql_tt);
						$total_basic=0;
						$total_gst=0;
						$total_amount=0;
						$amt_detls_num=mysqli_num_rows($tt_result);
						?>
						<input type="hidden" name="amt_detls_num" class="form-control" id="amt_detls_num" value="<?php echo $amt_detls_num;?>">
						<?php
    					while($fetch = mysqli_fetch_object($tt_result)){

    					$total_basic_val=$fetch->amount-$fetch->gst_val;
    					$total_basic=$total_basic+$total_basic_val;

    					$total_gst_val=$fetch->gst_val;
    					$total_gst=$total_gst+$total_gst_val;

    					$total_amt_val=$fetch->amount;
    					$total_amount=$total_amount+$total_amt_val;	
						?>
						
						<tr>
							<td><?php echo $y;?>
							<input type="hidden" name="cmc_amt_id<?php echo $bill_id;?>[]" value="<?= $fetch->id ?>"> 
							<input type="hidden" name="unique_id<?php echo $bill_id;?>[]" value="<?= $fetch->unique_id ?>"> 
							</td>
							<td><?php echo $fetch->dist1;?>
							</td>
							<td><?php echo $fetch->block1;?>
							</td>
							<td><?php echo $fetch->gp1;?>
							</td>
							<td><?php echo $fetch->vil1;?>
							</td>
							<td><?php $habitate=$fetch->habitate; echo $habitate?>
							<input type="hidden" name="habitate<?php echo $bill_id;?>[]" class="form-control habit<?php echo $bill_id;?>" id="habitate<?php echo $fetch->habitate.$y.$bill_id;?>" value="<?php echo $fetch->habitate;?>">
							</td>
							<td><?php $unt =  $fetch->unit;echo $unt;?>
							</td>
							<td>
								<span><?php echo $fetch->total_unit;?></span>
								<input type="hidden" name="total_unit<?php echo $fetch->habitate.$y.$bill_id;?>" id="total_unit<?php echo $fetch->habitate.$y.$bill_id;?>" class="form-control tu<?php echo $fetch->habitate.$y;?>" value="<?php echo $fetch->total_unit;?>">
							</td>
							<td>
							<?php
							$result1 = mysqli_query($con,"SELECT main_basic FROM prj_valuation WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id'");
							if(mysqli_num_rows($result1) > 0){
							$fetch_rate = mysqli_fetch_object($result1);
							$rate =  $fetch_rate->main_basic;
							}else{
							$result1 = mysqli_query($con,"SELECT basic_amount FROM main_valuation_add WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id'");
							$fetch_rate = mysqli_fetch_object($result1);
							$rate =  $fetch_rate->basic_amount;
							}

							?>
							<span><?php echo $rate;?></span>
							
							</td>
							<td>
								<span><?php echo $total_basic_val;?></span>
								
							</td>
							<!-- <td>
								<select class="form-control si<?php echo $fetch->habitatname;?>" name="igst<?php echo $fetch->habitatname;?>" id="igst<?php echo $i;?>">

									<option value="">SELECT IGST</option>
									<?php
									$sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";
									$res_igst = mysqli_query($con,$sql_igst);
									while ($fetch_igst = mysqli_fetch_object($res_igst)) {?>
									<option value="<?php echo $fetch_igst->id;?>" <?php if($fetch_igst->id==$fetch->igst){echo "selected";} ?>><?php echo $fetch_igst->gstslab;?></option>
									<?php
									}
									?>
								</select>
							</td> -->
							<td>
								<span><?php if(isset($fetch->gst_val)){ echo $fetch->gst_val;}?></span>
							
							</td>
							<td>
								<span><?php if(isset($fetch->amount)){ echo $fetch->amount;}?></span>
								
							</td>
						</tr>
						<?php $y++; }?>
						<tr>
							<th colspan="9" style="text-align:right">TOTAL</th>
							<th class="total_basic">
								<span><?php echo $total_basic;?></span>
							</th>
							<th class="total_gst">
								<span><?php echo $total_gst;?></span>		
							</th>
							<th class="grand_total">
								<span><?php echo $total_amount;?></span>  	
							</th>
						</tr>
					</tbody>
				</table>
			</div>
			<?php }}?>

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
