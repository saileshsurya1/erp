<?php require_once('../../config.php'); ?>
<?php session_start(); ?>


<?php

    if (isset($_POST['po_id'])) { // This one for Approval 

     
        
        $uid = $_POST['po_id'];
        $approved_by = $_SESSION['ERP_SESS_ID'];
        $appupd = mysqli_query($con,"UPDATE `prj_quotation` SET `approve` = '1', `approved_by` = '$approved_by' WHERE `quote_no` =".$uid);
        echo "PO Generated Successfully.";

        $terms = mysqli_query($con,"UPDATE `pur_po_terms` SET `po_flag` = '1' WHERE `quotn_id` =".$uid);

        $sel = mysqli_query($con, "SELECT * FROM `prj_quotation` WHERE `quote_no` = '$uid'");
        $ftch = mysqli_fetch_object($sel);
        $sel1 = mysqli_query($con, "SELECT `currency` FROM `pur_po_terms` WHERE `quotn_id` = '$uid'");
        $ftch1 = mysqli_fetch_object($sel1);


  $ptrm_type = $ftch->ptrm_type;
        $unique_id = $ftch->unique_id;
        $po_type = $ftch->po_type;
      
        $quote_no = $ftch->quote_no;
        $rfq_no = $ftch->rfq_no;
        $prj_id = $ftch->prj_id;
        $sp_id = $ftch->sp_id;
        $org_id = $ftch->org_id;

                 $last_id_qry = mysqli_query($con,"SELECT `po_no` FROM `prj_po_order` WHERE `org_id` ='$org_id' order by `id` DESC limit 1;");
      $count = mysqli_num_rows($last_id_qry);
         if( $org_id == '1') {                              
        if($count >= 1 ) {
          $get_last_id = mysqli_fetch_object($last_id_qry);
          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
          $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '1321';
          }
        $po_no = 'A/'.$inc_id;
}else if($org_id == '2'){
          if($count >= 1 ){
            $get_last_id = mysqli_fetch_object($last_id_qry);

          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
             $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '2404';
          }
          $po_no = 'B/'.$inc_id;
} else if($org_id == '4'){
        if($count >= 1 ){
            $get_last_id = mysqli_fetch_object($last_id_qry);

          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
             $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '1';
          }
          $po_no = 'C/'.$inc_id;
} else if($org_id == '5'){
        if($count >= 1 ){
            $get_last_id = mysqli_fetch_object($last_id_qry);

          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
             $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '1';
          }
          $po_no = 'E/'.$inc_id;
}
      
        $gst_no = $ftch->gst_no;
        $project_contact = $ftch->project_contact;
        $phone_no = $ftch->phone_no;
        $mail_id = $ftch->mail_id;
        $supl_name = $ftch->supl_name;
        $supl_address = $ftch->supl_address;
        $supl_gst = $ftch->supl_gst;
        $supl_mail = $ftch->supl_mail;
        $supl_contact = $ftch->supl_contact;
        $bill_addrss_id = $ftch->bill_addrss_id;
        $ship_org_id = $ftch->ship_org_id;
        $ship_addrss_id = $ftch->ship_addrss_id;
        $dist_id = $ftch->dist_id;
        $address = $ftch->address;
        $rfrnce = $ftch->rfrnce;
        $rspn_prsn_id = $ftch->rspn_prsn_id;
        $rspnbl_cntct_no = $ftch->rspnbl_cntct_no;
        $rspnbl_cntct_altrnt = $ftch->rspnbl_cntct_altrnt;
        $transport_rate = $ftch->transport_rate;
        $transport_gst_rate = $ftch->transport_gst_rate;
        $transport_amount = $ftch->transport_amount;
        $transport_gst_amount = $ftch->transport_gst_amount;
        $transport_total = $ftch->transport_total;
        $inspection_rate = $ftch->inspection_rate;
        $inspection_gst_rate = $ftch->inspection_gst_rate;
        $inspection_amount = $ftch->inspection_amount;
        $inspection_gst_amount = $ftch->inspection_gst_amount;
        $inspection_total = $ftch->inspection_total;
        $tcs_rate = $ftch->tcs_rate;
        $tcs_type = $ftch->tcs_type;
        $tcs_total = $ftch->tcs_total;
        $inspection_total = $ftch->inspection_total;
        $total_sum_amount = $ftch->total_sum_amount;
        $total_sum_gst = $ftch->total_sum_gst;
        $total_sum_all = $ftch->total_sum_all;
        $warranty = $ftch->warranty;
        $other_terms = $ftch->other_terms;
        $delivery_schedule = $ftch->delivery_schedule;
        $created_on = date('Y-m-d H:i:s');
        $approve = $ftch->approve;
        $approved_by = $_SESSION['ERP_SESS_ID'];
        $status = $ftch->status;
        $follow_up_status = '7';
        $currency_id = $ftch1->currency;
        $insQuery = mysqli_query($con,"INSERT INTO `prj_po_order`(`ptrm_type`,`unique_id`, `po_type`, `po_no`, `quote_no`, `rfq_no`, `prj_id`,`sp_id`, `org_id`, `gst_no`, `project_contact`, `phone_no`, `mail_id`, `supl_name`, `supl_address`, `supl_gst`, `supl_mail`, `supl_contact`, `bill_addrss_id`,`ship_org_id` ,`ship_addrss_id`,`dist_id`,`address`,`rfrnce`,`rspn_prsn_id`,`rspnbl_cntct_no`,`rspnbl_cntct_altrnt`, `currency`, `transport_rate`, `transport_gst_rate`, `transport_amount`, `transport_gst_amount`, `transport_total`, `inspection_rate`, `inspection_gst_rate`, `inspection_amount`, `inspection_gst_amount`, `inspection_total`, `tcs_type`, `tcs_rate`, `tcs_total`, `total_sum_amount`, `total_sum_gst`, `total_sum_all`, `warranty`, `other_terms`, `delivery_schedule`, `created_on`, `approve`, `approved_by`, `follow_up_status`,`status`) VALUES ('$ptrm_type','$unique_id', '$po_type', '$po_no', '$quote_no', '$rfq_no', '$prj_id','$sp_id', '$org_id', '$gst_no', '$project_contact', '$phone_no', '$mail_id', '$supl_name', '$supl_address', '$supl_gst', '$supl_mail', '$supl_contact', '$bill_addrss_id','$ship_org_id' ,'$ship_addrss_id','$dist_id','$address','$rfrnce','$rspn_prsn_id','$rspnbl_cntct_no','$rspnbl_cntct_altrnt', '$currency_id', '$transport_rate', '$transport_gst_rate', '$transport_amount', '$transport_gst_amount', '$transport_total', '$inspection_rate', '$inspection_gst_rate', '$inspection_amount', '$inspection_gst_amount', '$inspection_total','$tcs_type', '$tcs_rate', '$tcs_total', '$total_sum_amount', '$total_sum_gst', '$total_sum_all', '$warranty', '$other_terms', '$delivery_schedule', '$created_on', '$approve', '$approved_by', '$follow_up_status','$status')");



        include_once('../purchase/panel/pogenrtdntfcn.php');    ?>


<?php  }
?>