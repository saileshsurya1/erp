<?php
    include("../../../config.php"); 
	if(isset($_POST['ponum'])){
		$ponum = mysqli_real_escape_string($con, $_POST['ponum']);
		$po_qry = mysqli_query($con,"SELECT prj_po_order.`total_sum_all`,prj_po_order.`created_on`,prj_po_order.`transport_total`,prj_po_order.`inspection_total`,prj_po_order.`currency`,prj_organisation.`organisation`,pur_po_terms.`lc_amnt`,pur_po_terms.`chque_amnt`,pur_po_terms.`crdt_amnt`,pur_po_terms.`advnc_amt`,pur_po_terms.`intrm_amt`,pur_po_terms.`final_amt` FROM `prj_po_order` JOIN pur_po_terms ON prj_po_order.`unique_id`=pur_po_terms.`unique_id` JOIN prj_organisation ON prj_organisation.`id`= prj_po_order.`org_id` where prj_po_order.`status`='1' AND prj_po_order.`po_acceptance_status` = '1' AND prj_po_order.`po_no`='".$ponum."'");
		$po_ftch = mysqli_fetch_object($po_qry);
		$poadvanceamt = $po_ftch->total_sum_all - ($po_ftch->chque_amnt + $po_ftch->lc_amnt);
		echo $po_ftch->total_sum_all .'#'.date('Y-m-d', strtotime($po_ftch->created_on)).'#'.$po_ftch->transport_total.'#'.$po_ftch->inspection_total.'#'.$po_ftch->organisation.'#'.$po_ftch->lc_amnt.'#'.$po_ftch->chque_amnt.'#'.$poadvanceamt.'#'.$po_ftch->currency;
	}
?>