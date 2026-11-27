<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php require_once('../../workflownotif.php'); ?>

<?php
$prprd_by = $_SESSION['ERP_SESS_ID'];

if( isset($_POST['update_invoice']) )  // update invoice after approve stage
{
	$billprnt_id = $_POST['view_id'];
	$unique_id = $_POST['unq_id'];
	$tab_type = $_POST['tab_type'];
	$invc_no = $_POST['inv_no'];
	$invc_dt = $_POST['inv_dte'];
	$bill_type = $_POST['bill_type_view'];

	$cmc_coll = mysqli_query($con,"SELECT * FROM `coll_cmc_billprint` WHERE id='$billprnt_id'");
	$cmc_coll_row=mysqli_fetch_object($cmc_coll);

	$sql_prj = mysqli_query($con,"SELECT * FROM prj_project WHERE id=$cmc_coll_row->project_id");
	$fetch_prj = mysqli_fetch_object($sql_prj);

	$project_name=$fetch_prj->pname;

	$sql_amt="SELECT SUM(amount) as ttl_amt FROM coll_cmc_amt_details WHERE unique_id='".$cmc_coll_row->unique_id."'";
	$amt_temp =  mysqli_query($con,$sql_amt);

	$amt_row = mysqli_fetch_object($amt_temp);


	if ( $bill_type == 'PI' ) 
	{
		$sql_invc_count = mysqli_query($con,"SELECT COUNT(inv_no) AS cnt_inv_no FROM coll_cmc_billprint WHERE inv_no ='".trim($invc_no)."' ");
		$res_inv_cnt = mysqli_fetch_object($sql_invc_count);



		if ( $res_inv_cnt->cnt_inv_no>0 ) 
		{	
			if(isset($_POST['view_page'])){
			$view_page=$_POST["view_page"];
			echo "<script>window.location.href = '../../approvals/pendingapprovals.php'</script>";
			}else{
			echo "<script>window.location.href = '../cmc_appview.php?view_id=".$billprnt_id."&unique_id=".$unique_id."&tabtype=".$tab_type."&msg=3'</script>";
			}
		}
		else
		{
			$updt_bp_sts = mysqli_query($con, "UPDATE `coll_cmc_billprint` SET `inv_no`='".$invc_no."', invoice_date='".$invc_dt."' WHERE `id`='".$billprnt_id."' AND unique_id='".$unique_id."' ");


			$appr_id=$cmc_coll_row->prprd_by_id;
			$notmsg=$project_name ." PI CMC bill print of amount ".$amt_row->ttl_amt." AND Invoice No. is ".$invc_no."  Approved.";
			sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection INV NO",'','',$appr_id,"collection/cmc_bill_list_approve.php",$_SESSION['ERP_SESS_ID']);

		    if( $updt_bp_sts )
		    {    
		    	if(isset($_POST['view_page'])){
				$view_page=$_POST["view_page"];
				echo "<script>window.location.href = '../../approvals/pendingapprovals.php'</script>";
				}else{
		        echo "<script>window.location.href = '../cmc_view.php?view_id=".$billprnt_id."&unique_id=".$unique_id."&tabtype=".$tab_type."&msg=1'</script>";
		    	}
			}
			else
			{
			    echo "<script>window.location.href = '../cmc_view.php?view_id=".$billprnt_id."&unique_id=".$unique_id."&tabtype=".$tab_type."&msg=2'</script>";
			}
		}
	}

	if ( $bill_type == 'EI' ) 
	{
		$sql_invc_count = mysqli_query($con,"SELECT COUNT(inv_no) AS cnt_inv_no FROM coll_cmc_billprint WHERE inv_no ='".trim($invc_no)."' ");
		$res_inv_cnt = mysqli_fetch_object($sql_invc_count);

		if ( $res_inv_cnt->cnt_inv_no>0 ) 
		{
			if(isset($_POST['view_page'])){
			$view_page=$_POST["view_page"];
			echo "<script>window.location.href = '../../approvals/pendingapprovals.php'</script>";
			}else{
			echo "<script>window.location.href = '../cmc_appview.php?view_id=".$billprnt_id."&unique_id=".$unique_id."&tabtype=".$tab_type."&msg=3'</script>";
			}
		}
		else
		{
			$updt_bp_sts = mysqli_query($con, "UPDATE `coll_cmc_billprint_ei` SET `EI_inv_no`='".$invc_no."', EI_invoice_date='".$invc_dt."' WHERE `id`='".$billprnt_id."' AND unique_id='".$unique_id."' ");

			$appr_id=$cmc_coll_row->prprd_by_id;
			$notmsg=$project_name ." EI CMC bill print of amount ".$amt_row->ttl_amt." AND Invoice No. is ".$invc_no."  Approved.";
			sendWfnotification($con,$notmsg,$billprnt_id,"CMC Collection INV NO",'','',$appr_id,"collection/cmc_bill_list_ei_approve.php",$_SESSION['ERP_SESS_ID']);

			$sql1="SELECT * FROM coll_cmc_billprint_ei WHERE id='".$billprnt_id."'";
          	$sql_count_allreq = mysqli_query($con,$sql1);
          	$fetch_cmc = mysqli_fetch_object($sql_count_allreq);
          	$bill_id=$fetch_cmc->bill_id;

		    if( $updt_bp_sts )
		    {    
		    	if(isset($_POST['view_page'])){
				$view_page=$_POST["view_page"];
				echo "<script>window.location.href = '../../approvals/pendingapprovals.php'</script>";
				}else{
		        echo "<script>window.location.href = '../cmc_ei_view.php?view_id=".$bill_id."&unique_id=".$unique_id."&tabtype=".$tab_type."&msg=1&ei_id=".$billprnt_id."'</script>";
		    	}
			}
			else
			{
			    echo "<script>window.location.href = '../cmc_ei_view.php?view_id=".$bill_id."&unique_id=".$unique_id."&tabtype=".$tab_type."&msg=2&ei_id=".$billprnt_id."'</script>";
			}
		}
	}

	


}
?>