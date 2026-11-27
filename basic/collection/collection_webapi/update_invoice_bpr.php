<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
$prprd_by = $_SESSION['ERP_SESS_ID'];

// update invoice after approve stage

 //FOR PI INVOICE UPDATE
 //***********************
if( isset($_POST['update_invoice']) )  
{
	$tab_type = $_POST['tab_type'];
	$invc_no = $_POST['inv_no'];
	$invc_dt = $_POST['inv_dte'];
	$bill_type = $_POST['bill_type_view'];
	$billprnt_id = $_POST['view_id'];
	$unique_id = $_POST['unq_id'];

	if(isset($_POST['pi_type'])){
		$pi_type=$_POST['pi_type'];
	}else{
		$pi_type="";
	}

	if ( $bill_type == 'PI' ) 
	{

		$sql_invc_count = mysqli_query($con,"SELECT COUNT(inv_no) AS cnt_inv_no FROM prj_billprint WHERE inv_no ='".trim($invc_no)."' ");
		$res_inv_cnt = mysqli_fetch_object($sql_invc_count);

		if ( $res_inv_cnt->cnt_inv_no>0 ) 
		{
			if($pi_type==1){
				echo "<script>window.location.href = '../direct_pi_view.php?view_id=".$billprnt_id."&unique_id=".$unique_id."&tabtype=".$tab_type."&msg=3'</script>";
			}else{
				echo "<script>window.location.href = '../bill_view.php?view_id=".$billprnt_id."&unique_id=".$unique_id."&tabtype=".$tab_type."&msg=3'</script>";
			}
		}
		else
		{
			$updt_bp_sts = mysqli_query($con, "UPDATE `prj_billprint` SET `inv_no`='".$invc_no."', invoice_date='".$invc_dt."' WHERE `id`='".$billprnt_id."' AND unique_id='".$unique_id."' ");

		    if( $updt_bp_sts )
		    {    
				if($pi_type==1){
					echo "<script>window.location.href = '../direct_pi_view.php?view_id=".$billprnt_id."&unique_id=".$unique_id."&tabtype=".$tab_type."&msg=1'</script>";
				}else{
					echo "<script>window.location.href = '../bill_view.php?view_id=".$billprnt_id."&unique_id=".$unique_id."&tabtype=".$tab_type."&msg=1'</script>";
				}
		        
			}
			else
			{
			    echo "<script>window.location.href = '../direct_pi_view.php?view_id=".$billprnt_id."&unique_id=".$unique_id."&tabtype=".$tab_type."&msg=2'</script>";
			}
		}
	}

}

//FOR DIRECT EI INVOICE UPDATE
//*******************************
if( isset($_POST['update_invoice_EI']) )  // update invoice after approve stage
{
	$tab_type = $_POST['tab_type'];
	$invc_no = $_POST['inv_no'];
	$invc_dt = $_POST['inv_dte'];
	$bill_type = $_POST['bill_type_view'];
	$ei_id = $_POST['view_id'];
	
	if(isset($_POST['ei_type'])){
		$ei_type=$_POST['ei_type'];
	}else{
		$ei_type="";
	}

	if ( $bill_type == 'EI' ) 
	{
		
		$sql_Einvc_count = mysqli_query($con,"SELECT COUNT(EI_inv_no) AS cnt_Einv_no FROM prj_billprint_ei WHERE EI_inv_no ='".trim($invc_no)."' ");
		$res_Einv_cnt = mysqli_fetch_object($sql_Einvc_count);

		if ( $res_Einv_cnt->cnt_Einv_no>0 ) 
		{
			echo "<script>window.location.href = '../EI_view.php?view_id=".$ei_id."&tabtype=".$tab_type."&msg=3'</script>";
		}
		else
		{
			$today_date=date("Y-m-d");
			$updt_ei_inv = mysqli_query($con, "UPDATE `prj_billprint_ei` SET `EI_inv_no`='".$invc_no."', EI_invoice_date='".$invc_dt."', followup_status='1',followup_comp_date='$today_date' WHERE `id`='".$ei_id."' ");

			$updt_ei_dtl = mysqli_query($con, "UPDATE `prj_billprint_ei_dtl` SET `EI_inv_no`='".$invc_no."' WHERE `bill_id`='".$ei_id."' ");

		    if( $updt_ei_inv && $updt_ei_dtl)
		    {    
				if($ei_type==1){
					echo "<script>window.location.href = '../direct_ei_view.php?view_id=".$ei_id."&tabtype=".$tab_type."&msg=1'</script>";
				}else{
					echo "<script>window.location.href = '../EI_view.php?view_id=".$ei_id."&tabtype=".$tab_type."&msg=1'</script>";
				}
			}
			else
			{	
				if($ei_type==1){
					echo "<script>window.location.href = '../direct_ei_view.php?view_id=".$ei_id."&tabtype=".$tab_type."&msg=2'</script>";
				}else{
					echo "<script>window.location.href = '../EI_view.php?view_id=".$ei_id."&tabtype=".$tab_type."&msg=2'</script>";
				}
			    
			}
		}
	}

}
?>