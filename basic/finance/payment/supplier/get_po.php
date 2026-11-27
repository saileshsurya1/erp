<?php include("../../../config.php"); ?>

<?php   // && isset($_POST['org'])        
	if(isset($_POST['prjj']) && isset($_POST['supl'])) {  // org:org

	$prjid = mysqli_real_escape_string($con, $_POST['prjj']);
	$splrid = mysqli_real_escape_string($con, $_POST['supl']);
	// $org = mysqli_real_escape_string($con, $_POST['org']);
	$sql = mysqli_query($con,"SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_acceptance_status` = '1' AND `prj_id`='$prjid' AND `supl_name`='$splrid'");
	  if(mysqli_num_rows($sql) > 0){
	    echo "<option value=''>--- Select PO ---</option>";
	    while($row = mysqli_fetch_object($sql)) {
	      echo "<option value='".$row->po_no."'>".$row->po_no."</option>";
	    }
	  }else {
	  	echo "<option value=''>No PO Found</option>";
	  }
	}
// to get po details and show in supplier page 
	if(isset($_POST['ponum'])){
	  $ponum = mysqli_real_escape_string($con, $_POST['ponum']);
	  //$po_qry = mysqli_query($con,"SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_acceptance_status` = '1' AND `po_no`='$ponum'");
	  $po_qry = mysqli_query($con,"SELECT prj_po_order.`total_sum_all`,prj_po_order.`created_on`,prj_po_order.`transport_total`,prj_po_order.`inspection_total`,prj_po_order.`currency`,prj_organisation.`organisation`,pur_po_terms.`lc_amnt`,pur_po_terms.`chque_amnt`,pur_po_terms.`crdt_amnt`,pur_po_terms.`advnc_amt`,pur_po_terms.`intrm_amt`,pur_po_terms.`final_amt` FROM `prj_po_order` JOIN pur_po_terms ON prj_po_order.`unique_id`=pur_po_terms.`unique_id` JOIN prj_organisation ON prj_organisation.`id`= prj_po_order.`org_id` where prj_po_order.`status`='1' AND prj_po_order.`po_acceptance_status` = '1' AND prj_po_order.`po_no`='".$ponum."'");
	  $po_ftch = mysqli_fetch_object($po_qry);
	  $totalsum = $po_ftch->total_sum_all;
	  $createddate = $po_ftch->created_on;
	  $potransporttotal = $po_ftch->transport_total;
	  $inspectiontotal = $po_ftch->inspection_total;
	  $chequeamount = $po_ftch->chque_amnt;
	  $lcamount = $po_ftch->lc_amnt;
	  $creditamt = $po_ftch->crdt_amnt;
	  $advnc_amt = $po_ftch->advnc_amt;
	  $intrm_amt = $po_ftch->intrm_amt;
	  $final_amt = $po_ftch->final_amt;
	  $currency = $po_ftch->currency;
	  $organisation = $po_ftch->organisation;
	  $restpoamount = $creditamt + $advnc_amt + $intrm_amt + $final_amt;
	  echo $totalsum.'#'.date('Y-m-d', strtotime($createddate)).'#'.$potransporttotal.'#'.$inspectiontotal.'#'.$chequeamount.'#'.$lcamount.'#'.$restpoamount.'#'.$currency.'#'.$organisation;
	}
?>