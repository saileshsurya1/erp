<!-- 
::Page Nomenclature::

# Module Name: Project Module
# Page Name: vw_bom_details.php
# About Page: This page is used for view of BOM in BOM approval list page.
        
# Creation By: Prabhat Pani
# Creation Date: 2021-08-05

# Modification By: Prabhat Pani
# Modification Date: 2021-08-05

# Modification By: JYOTIRANI PANDA
# Modification Date: 2021-08-05


# Linked Page(s): xyz.php, mno.php <pages name that link with this page>
# Database Tables: tbl_abc, tbl_xyz, tbl_mno <tables name that link with this page>

-->


<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
error_reporting(0);
?>

<?php
if(isset($_POST['approve'])) // Update query
{
   $id = $_GET['id'];
   $approve_date = date('Y-m-d H:i:s');
   $dtls_msg = mysqli_real_escape_string($con,$_POST['msg']);
   $vers = mysqli_real_escape_string($con,$_POST['vers']);
   $usr = $_SESSION['ERP_SESS_ID'];
  if ($_SESSION['ERP_SESS_ID'] == '16') {

    $updt="UPDATE `prj_bill_material` SET `first_aprv_status`='1',`first_aprv_by`='$usr' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);

    $squeryl = mysqli_query($con,"INSERT INTO `prj_bill_mat_approve`(`prjbill_id`,`dtlmsg`,`approve_by`,approve_date,status,v_type) VALUES ('$id','$dtls_msg','$usr','$approve_date','1','$vers')");
    //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
  }
  
  if ($_SESSION['ERP_SESS_ID'] == '1') {

    $updt="UPDATE `prj_bill_material` SET `second_aprv_status`='1',`second_aprv_by`='$usr',v_type='$vers' WHERE `id`=".$id;
    $updsql = mysqli_query($con,$updt);

    $squeryl = mysqli_query($con,"INSERT INTO `prj_bill_mat_approve`(`prjbill_id`,`dtlmsg`,`approve_by`,approve_date,status,v_type) VALUES ('$id','$dtls_msg','$usr','$approve_date','2','$vers')");

    $unqt = mysqli_query($con,"SELECT unique_id FROM prj_bill_material WHERE id = $id ");
    $ftunq = mysqli_fetch_object($unqt);

    $mtrlupd = mysqli_query($con,"UPDATE prj_material_info SET aprv_status = '1' WHERE unique_id = '$ftunq->unique_id' AND update_status = '1' AND  aprv_status='0'");

   $labupd =  mysqli_query($con,"UPDATE prj_bom_labour SET aprv_status = '1' WHERE unique_id ='$ftunq->unique_id'  AND  aprv_status='0'");

    $dedlupd =  mysqli_query($con,"UPDATE prj_bom_deduction SET aprv_status = '1' WHERE unique_id ='$ftunq->unique_id'  AND  aprv_status='0'");
    //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification


    $unq_arch = date('Ymdhis');
    $created_on_arch = date('Y-m-d H:i:s');

    $arch = mysqli_query($con,"SELECT * FROM prj_material_info WHERE unique_id = '$ftunq->unique_id'");
    $arch_bill = mysqli_query($con,"SELECT * FROM prj_bill_material WHERE id = '$id' ");
    $arch_labour = mysqli_query($con,"SELECT * FROM prj_bom_labour WHERE unique_id = '$ftunq->unique_id'");
    $arch_ded = mysqli_query($con,"SELECT * FROM prj_bom_deduction WHERE unique_id = '$ftunq->unique_id'");
 
    while($ft_arch = mysqli_fetch_object($arch)){     
      $tat_arch = $ft_arch->bom_tat;
      $kit_arch = $ft_arch->bom_kit;
      $item_no_arch = $ft_arch->bom_item_no;
      $part_no_arch = $ft_arch->bom_part_no;
      $mat_arch = $ft_arch->material_name;
      $supplier_arch = $ft_arch->supplier;
      $uom_arch = $ft_arch->uom;
      $qty_arch = $ft_arch->qty;
      $per_pc_arch = $ft_arch->per_pc;
      $total_pc_arch = $ft_arch->total_pc;
      $gst_percent_arch = $ft_arch->gst_percent;
      $gst_value_arch = $ft_arch->gst_value;
      $total_amount_arch = $ft_arch->total_amount;
      $sub_work_arch = $ft_arch->sub_work;
      $sub_work_new_arch = $ft_arch->sub_work_new;
      $consumption_arch = $ft_arch->consumption;
      $tech_spec_arch = $ft_arch->tech_spec;
      $tech_req_arch = $ft_arch->tech_req;
      $process_time_arch = $ft_arch->process_time;
      $process_time_to_arch = $ft_arch->process_time_to;
      $transport_time_arch = $ft_arch->transport_time;
      $lead_time_arch = $ft_arch->lead_time;
      $project_id_arch = $ft_arch->project_id;
      $sub_id_arch = $ft_arch->sub_id;
      $status_arch = $ft_arch->status;
      $update_status_arch = $ft_arch->update_status;
      $aprv_status = $ft_arch->aprv_status;

      $ins_ch = mysqli_query($con,"INSERT INTO `prj_bom_archive`(`unique_id`, `bom_tat`, `bom_kit`, `bom_item_no`, `bom_part_no`, `material_name`, `supplier`, `uom`, `qty`, `per_pc`, `total_pc`, `gst_percent`, `gst_value`, `total_amount`, `sub_work`, `sub_work_new`, `consumption`, `tech_spec`, `tech_req`, `process_time`, `process_time_to`, `transport_time`, `lead_time`, `project_id`, `sub_id`, `status`, `update_status`, `aprv_status`, `created_on`) VALUES ('$unq_arch' ,'$tat_arch', '$kit_arch', '$item_no_arch', '$part_no_arch', '$mat_arch', '$supplier_arch', '$uom_arch', '$qty_arch', '$per_pc_arch', '$total_pc_arch', '$gst_percent_arch', '$gst_value_arch', '$total_amount_arch', '$sub_work_arch', '$sub_work_new_arch', '$consumption_arch', '$tech_spec_arch', '$tech_req_arch', '$process_time_arch', '$process_time_to_arch','$transport_time_arch', '$lead_time_arch', '$project_id_arch', '$sub_id_arch', '$status_arch','$update_status_arch','$aprv_status', '$created_on_arch')");
    }

    while($ftbill = mysqli_fetch_object($arch_bill)){
      $project_name_arch = $ftbill->project_name;
      $sub_id_arch = $ftbill->sub_id;
      $tender_file_arch = $ftbill->tender_file;
      $project_status_arch = $ftbill->project_status;
      $purchase_status_arch = $ftbill->purchase_status;
      $fnl_aprv_arch = $ftbill->fnl_aprv;
      $first_aprv_status_arch = $ftbill->first_aprv_status;
      $first_aprv_by_arch = $ftbill->first_aprv_by;
      $second_aprv_status_arch = $ftbill->second_aprv_status;
      $second_aprv_by_arch = $ftbill->second_aprv_by;
      $status_arch = $ftbill->status;

      $bill_ch = mysqli_query($con,"INSERT INTO `prj_bill_material_archive`(`project_name`, `sub_id`, `tender_file`, `project_status`, `purchase_status`, `fnl_aprv`, `first_aprv_status`, `first_aprv_by`, `second_aprv_status`, `second_aprv_by`, `unique_id`, `created_on`, `status`,v_type) VALUES ('$project_name_arch','$sub_id_arch','$tender_file_arch','$project_status_arch','$purchase_status_arch','$fnl_aprv_arch','$first_aprv_status_arch','$first_aprv_by_arch','$second_aprv_status_arch','$second_aprv_by_arch','$unq_arch','$created_on_arch','$status_arch','$vers')");
    }

    while($ftlbr = mysqli_fetch_object($arch_labour)){
      $work_arch = $ftlbr->work;
      $sub_work_lbr_arch = $ftlbr->sub_work_lbr;
      $sub_work_supply_arch = $ftlbr->sub_work_supply;
      $vendor_uom_arch = $ftlbr->vendor_uom;
      $vendor_height_arch = $ftlbr->vendor_height;
      $vendor_length_arch = $ftlbr->vendor_length;
      $vendor_width_arch = $ftlbr->vendor_width;
      $vendor_qty_arch = $ftlbr->vendor_qty;
      $vendor_rate_arch = $ftlbr->vendor_rate;
      $vendor_total_arch = $ftlbr->vendor_total;
      $vendor_prcnt_arch = $ftlbr->vendor_prcnt;
      $project_id_arch = $ftlbr->project_id;
      $sub_id_arch = $ftlbr->sub_id;
      $aprv_status = $ftlbr->aprv_status;
      $status_arch = $ftlbr->status;

      $bill_ch = mysqli_query($con,"INSERT INTO `prj_bom_labour_archive`(`work`, `sub_work_lbr`, `sub_work_supply`, `vendor_uom`, `vendor_height`, `vendor_length`, `vendor_width`, `vendor_qty`, `vendor_rate`, `vendor_total`, `vendor_prcnt`, `project_id`, `sub_id`,`unique_id`, `status`, `aprv_status`,`created_on`) VALUES ('$work_arch','$sub_work_lbr_arch','$sub_work_supply_arch','$vendor_uom_arch','$vendor_height_arch','$vendor_length_arch','$vendor_width_arch','$vendor_qty_arch','$vendor_rate_arch','$vendor_total_arch','$vendor_prcnt_arch','$project_id_arch','$sub_id_arch','$unq_arch','$status_arch','$aprv_status','$created_on_arch')");

      
    }

     while($ftded = mysqli_fetch_object($arch_ded)){
      
      $project_id_ded = $ftded->project_id;
      $sub_id_ded = $ftded->sub_id;
      $site_transport_percent = $ftded->site_transport_percent;
      $site_transport_amount = $ftded->site_transport_amount;
      $dept_comision_percent = $ftded->dept_comision_percent;
      $dept_comision_amount = $ftded->dept_comision_amount;
      $tds_it_percent = $ftded->tds_it_percent;
      $tds_it_amount = $ftded->tds_it_amount;
      $gst_percent_other = $ftded->gst_percent_other;
      $gst_amount = $ftded->gst_amount;
      $management_exp_percent = $ftded->management_exp_percent;
      $management_exp_amount = $ftded->management_exp_amount;
      $security_deposit_percent = $ftded->security_deposit_percent;
      $security_deposit_amount = $ftded->security_deposit_amount;
      $aprv_status = $ftded->aprv_status;
      $status_ded = $ftded->status;

      $bill_ch = mysqli_query($con,"INSERT INTO `prj_bom_deduction_archive`(`project_id`, `sub_id`, `site_transport_percent`, `site_transport_amount`, `dept_comision_percent`, `dept_comision_amount`, `tds_it_percent`, `tds_it_amount`, `gst_percent_other`, `gst_amount`, `management_exp_percent`, `management_exp_amount`, `security_deposit_percent`, `security_deposit_amount`, `unique_id`,`created_on`, `aprv_status`,`status`) VALUES ('$project_id_ded','$sub_id_ded','$site_transport_percent','$site_transport_amount','$dept_comision_percent','$dept_comision_amount','$tds_it_percent','$tds_it_amount','$gst_percent_other','$gst_amount','$management_exp_percent','$management_exp_amount','$security_deposit_percent','$security_deposit_amount','$unq_arch','$created_on_arch','$aprv_status','$status_ded')");
    }
  }

  $mq = mysqli_query($con,"SELECT first_aprv_status,second_aprv_status FROM prj_bill_material WHERE id = '$id' ");
  $ftq = mysqli_fetch_object($mq);
  $fap = $ftq->first_aprv_status;
  $sap = $ftq->second_aprv_status;

  if ($_SESSION['ERP_SESS_ID'] == '74' && $fap == '0' ) {

    $updt="UPDATE `prj_bill_material` SET `first_aprv_status`='1',`first_aprv_by`=$usr WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
    //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
  }

  /*if ($_SESSION['ERP_SESS_ID'] == '74' && $sap == '0' && $fap == '1') {

    $updt="UPDATE `prj_bill_material` SET `second_aprv_status`='1',`second_aprv_by`=$usr WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);

    $unqt = mysqli_query($con,"SELECT unique_id FROM prj_bill_material WHERE id = $id ");
    $ftunq = mysqli_fetch_object($unqt);

    $mtrlupd = mysqli_query($con,"UPDATE prj_material_info SET aprv_status = '1' WHERE unique_id = '$ftunq->unique_id' AND update_status = '1' ");
    //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
  }*/
  
    if($updsql) { 
      $delmsg="Approved Successfully."; ?> 
      <script type="text/javascript">
        setTimeout(function(){location.href="view_all_bom.php"} , 100);
      </script>
<?php    }
}
?>

<?php
if(isset($_POST['recheck'])) /// recheck query
{

  $id = $_GET['id'];
  $approve_date = date('Y-m-d H:i:s');
  $dtls_msg = mysqli_real_escape_string($con,$_POST['msg']);
  $vers = mysqli_real_escape_string($con,$_POST['vers']);
  $usr = $_SESSION['ERP_SESS_ID'];
  if ($_SESSION['ERP_SESS_ID'] == '16') {

     $updt="UPDATE `prj_bill_material` SET `first_aprv_status`='2',`first_aprv_by`=$usr WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
    $squeryl = mysqli_query($con,"INSERT INTO `prj_bill_mat_approve`(`prjbill_id`,`dtlmsg`,`approve_by`,approve_date,status,v_type) VALUES ('$id','$dtls_msg','$usr','$approve_date','3','$vers')");
    //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
  }
  if ($_SESSION['ERP_SESS_ID'] == '1') {

    $updt="UPDATE `prj_bill_material` SET `second_aprv_status`='2',`second_aprv_by`=$usr WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);

    $squeryl = mysqli_query($con,"INSERT INTO `prj_bill_mat_approve`(`prjbill_id`,`dtlmsg`,`approve_by`,approve_date,status,v_type) VALUES ('$id','$dtls_msg','$usr','$approve_date','3','$vers')");

    //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
  }

  /*$mq = mysqli_query($con,"SELECT first_aprv_status,second_aprv_status FROM prj_bill_material WHERE id = '$id' ");
  $ftq = mysqli_fetch_object($mq);
  $fap = $ftq->first_aprv_status;
  $sap = $ftq->second_aprv_status;

  if ($_SESSION['ERP_SESS_ID'] == '74' && $fap == '0' ) {

    $updt="UPDATE `prj_bill_material` SET `first_aprv_status`='3',`first_aprv_by`=$usr WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
    //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
  }

  if ($_SESSION['ERP_SESS_ID'] == '74' && $sap == '0' && $fap == '1') {

    $updt="UPDATE `prj_bill_material` SET `second_aprv_status`='3',`second_aprv_by`=$usr WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);

    
    //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
  }*/
  
    if($updsql) { 
      $delmsg="Rechecked Successfully."; ?>
      <script type="text/javascript">
        setTimeout(function(){location.href="view_all_bom.php"} , 100);
      </script>
<?php   
 }
}
?>

<?php
if(isset($_POST['recheck_pur'])) /// recheck query
{

  $id = $_GET['id'];
  $approve_date = date('Y-m-d H:i:s');
  $dtls_msg = mysqli_real_escape_string($con,$_POST['msg']);
  $vers = mysqli_real_escape_string($con,$_POST['vers']);
  $usr = $_SESSION['ERP_SESS_ID'];
  if ($_SESSION['ERP_SESS_ID'] == '16' ||  $_SESSION['ERP_SESS_ID'] == '1') {

     $updt="UPDATE `prj_bill_material` SET `first_aprv_status`='0', `second_aprv_status`='0',`purchase_status` ='0' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
    $squeryl = mysqli_query($con,"INSERT INTO `prj_bill_mat_approve`(`prjbill_id`,`dtlmsg`,`approve_by`,approve_date,status,v_type) VALUES ('$id','$dtls_msg','$usr','$approve_date','5','$vers')");
    //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
  } 
    if($updsql) { 
      $delmsg="Rechecked Successfully."; ?>
      <script type="text/javascript">
        setTimeout(function(){location.href="view_all_bom.php"} , 100);
      </script>
<?php   
 }
}
?>

<?php
if(isset($_POST['rjct'])) // Reject query
{
   $id = $_GET['id'];

$unqt = mysqli_query($con,"SELECT unique_id FROM prj_bill_material WHERE id = $id ");
    $ftunq = mysqli_fetch_object($unqt);

$arch = mysqli_query($con,"SELECT * FROM prj_material_info WHERE unique_id = '$ftunq->unique_id' ");
$arch_labour = mysqli_query($con,"SELECT * FROM prj_bom_labour WHERE unique_id = '$ftunq->unique_id'");
 $arch_bill = mysqli_query($con,"SELECT * FROM prj_bill_material WHERE id = '$id'");
  $arch_ded = mysqli_query($con,"SELECT * FROM prj_bom_deduction WHERE unique_id = '$ftunq->unique_id'");
  
   $approve_date = date('Y-m-d H:i:s');
   $dtls_msg = mysqli_real_escape_string($con,$_POST['msg']);
   $usr = $_SESSION['ERP_SESS_ID'];
   $vers = mysqli_real_escape_string($con,$_POST['vers']);
    $created_on_arch = date('Y-m-d H:i:s');
  $unq_arch = date('Ymdhis');
    while($ft_arch = mysqli_fetch_object($arch)){ 
      $tat_arch = $ft_arch->bom_tat;
      $kit_arch = $ft_arch->bom_kit;
      $item_no_arch = $ft_arch->bom_item_no;
      $part_no_arch = $ft_arch->bom_part_no;
      $mat_arch = $ft_arch->material_name;
      $supplier_arch = $ft_arch->supplier;
      $uom_arch = $ft_arch->uom;
      $qty_arch = $ft_arch->qty;
      $per_pc_arch = $ft_arch->per_pc;
      $total_pc_arch = $ft_arch->total_pc;
      $gst_percent_arch = $ft_arch->gst_percent;
      $gst_value_arch = $ft_arch->gst_value;
      $total_amount_arch = $ft_arch->total_amount;
      $sub_work_arch = $ft_arch->sub_work;
      $sub_work_new_arch = $ft_arch->sub_work_new;
      $consumption_arch = $ft_arch->consumption;
      $tech_spec_arch = $ft_arch->tech_spec;
      $tech_req_arch = $ft_arch->tech_req;
      $process_time_arch = $ft_arch->process_time;
      $process_time_to_arch = $ft_arch->process_time_to;
      $transport_time_arch = $ft_arch->transport_time;
      $lead_time_arch = $ft_arch->lead_time;
      $project_id_arch = $ft_arch->project_id;
      $sub_id_arch = $ft_arch->sub_id;
      $status_arch = $ft_arch->status;
      $update_status_arch = $ft_arch->update_status;
       $aprv_sta = $ft_arch->aprv_status;
      if($aprv_sta !='0')
      {
        $aprv_status = $ft_arch->aprv_status;

      }else{

         $aprv_status = '2';
      }

      $ins_ch = mysqli_query($con,"INSERT INTO `prj_bom_archive`(`unique_id`, `bom_tat`, `bom_kit`, `bom_item_no`, `bom_part_no`, `material_name`, `supplier`, `uom`, `qty`, `per_pc`, `total_pc`, `gst_percent`, `gst_value`, `total_amount`, `sub_work`, `sub_work_new`, `consumption`, `tech_spec`, `tech_req`, `process_time`, `process_time_to`, `transport_time`, `lead_time`, `project_id`, `sub_id`, `status`, `update_status`, `aprv_status`, `created_on`) VALUES ('$unq_arch' ,'$tat_arch', '$kit_arch', '$item_no_arch', '$part_no_arch', '$mat_arch', '$supplier_arch', '$uom_arch', '$qty_arch', '$per_pc_arch', '$total_pc_arch', '$gst_percent_arch', '$gst_value_arch', '$total_amount_arch', '$sub_work_arch', '$sub_work_new_arch', '$consumption_arch', '$tech_spec_arch', '$tech_req_arch', '$process_time_arch', '$process_time_to_arch','$transport_time_arch', '$lead_time_arch', '$project_id_arch', '$sub_id_arch', '$status_arch','$update_status_arch','$aprv_status', '$created_on_arch')");

    }
    $mtrlupd = mysqli_query($con,"UPDATE prj_material_info SET aprv_status = '2' WHERE unique_id = '$ftunq->unique_id' AND update_status = '1' AND  aprv_status!='1'");

    while($ftbill = mysqli_fetch_object($arch_bill)){
      $project_name_arch = $ftbill->project_name;
      $sub_id_arch = $ftbill->sub_id;
      $tender_file_arch = $ftbill->tender_file;
      $project_status_arch = $ftbill->project_status;
      $purchase_status_arch = $ftbill->purchase_status;
      $fnl_aprv_arch = $ftbill->fnl_aprv;
      $first_aprv_status_arch = $ftbill->first_aprv_status;
      $first_aprv_by_arch = $ftbill->first_aprv_by;
      $second_aprv_status_arch = $ftbill->second_aprv_status;
      $second_aprv_by_arch = $ftbill->second_aprv_by;
      $status_arch = $ftbill->status;

      $bill_ch = mysqli_query($con,"INSERT INTO `prj_bill_material_archive`(`project_name`, `sub_id`, `tender_file`, `project_status`, `purchase_status`, `fnl_aprv`, `first_aprv_status`, `first_aprv_by`, `second_aprv_status`, `second_aprv_by`, `unique_id`, `created_on`, `status`,v_type) VALUES ('$project_name_arch','$sub_id_arch','$tender_file_arch','$project_status_arch','$purchase_status_arch','$fnl_aprv_arch','$first_aprv_status_arch','$first_aprv_by_arch','$second_aprv_status_arch','$second_aprv_by_arch','$unq_arch','$created_on_arch','$status_arch','$vers')");
    }

    while($ftlbr = mysqli_fetch_object($arch_labour)){
      $work_arch = $ftlbr->work;
      $sub_work_lbr_arch = $ftlbr->sub_work_lbr;
      $sub_work_supply_arch = $ftlbr->sub_work_supply;
      $vendor_uom_arch = $ftlbr->vendor_uom;
      $vendor_height_arch = $ftlbr->vendor_height;
      $vendor_length_arch = $ftlbr->vendor_length;
      $vendor_width_arch = $ftlbr->vendor_width;
      $vendor_qty_arch = $ftlbr->vendor_qty;
      $vendor_rate_arch = $ftlbr->vendor_rate;
      $vendor_total_arch = $ftlbr->vendor_total;
      $vendor_prcnt_arch = $ftlbr->vendor_prcnt;
      $project_id_arch = $ftlbr->project_id;
      $sub_id_arch = $ftlbr->sub_id;
      $status_arch = $ftlbr->status;
     $aprv_sta = $ftlbr->aprv_status;
      if($aprv_sta !='0')
      {
        $aprv_status = $ft_arch->aprv_status;

      }else{

         $aprv_status = '2';
      }
      

      $bill_ch = mysqli_query($con,"INSERT INTO `prj_bom_labour_archive`(`work`, `sub_work_lbr`, `sub_work_supply`, `vendor_uom`, `vendor_height`, `vendor_length`, `vendor_width`, `vendor_qty`, `vendor_rate`, `vendor_total`, `vendor_prcnt`, `project_id`, `sub_id`, `unique_id`,`aprv_status`,`status`, `created_on`) VALUES ('$work_arch','$sub_work_lbr_arch','$sub_work_supply_arch','$vendor_uom_arch','$vendor_height_arch','$vendor_length_arch','$vendor_width_arch','$vendor_qty_arch','$vendor_rate_arch','$vendor_total_arch','$vendor_prcnt_arch','$project_id_arch','$sub_id_arch','$unq_arch','$aprv_status','$status_arch','$created_on_arch')");

    }

mysqli_query($con,"UPDATE  prj_bom_labour SET  aprv_status = '2' WHERE unique_id = '$ftunq->unique_id' AND  aprv_status!='1'");

while($ftded = mysqli_fetch_object($arch_ded)){
      
      $project_id_ded = $ftded->project_id;
      $sub_id_ded = $ftded->sub_id;
      $site_transport_percent = $ftded->site_transport_percent;
      $site_transport_amount = $ftded->site_transport_amount;
      $dept_comision_percent = $ftded->dept_comision_percent;
      $dept_comision_amount = $ftded->dept_comision_amount;
      $tds_it_percent = $ftded->tds_it_percent;
      $tds_it_amount = $ftded->tds_it_amount;
      $gst_percent_other = $ftded->gst_percent_other;
      $gst_amount = $ftded->gst_amount;
      $management_exp_percent = $ftded->management_exp_percent;
      $management_exp_amount = $ftded->management_exp_amount;
      $security_deposit_percent = $ftded->security_deposit_percent;
      $security_deposit_amount = $ftded->security_deposit_amount;
      $aprv_status = $ftlbr->aprv_status;
      $status_ded = $ftded->status;

$bill_ch = mysqli_query($con,"INSERT INTO `prj_bom_deduction_archive`(`project_id`, `sub_id`, `site_transport_percent`, `site_transport_amount`, `dept_comision_percent`, `dept_comision_amount`, `tds_it_percent`, `tds_it_amount`, `gst_percent_other`, `gst_amount`, `management_exp_percent`, `management_exp_amount`, `security_deposit_percent`, `security_deposit_amount`, `unique_id`,`aprv_status`,`created_on`, `status`) VALUES ('$project_id_ded','$sub_id_ded','$site_transport_percent','$site_transport_amount','$dept_comision_percent','$dept_comision_amount','$tds_it_percent','$tds_it_amount','$gst_percent_other','$gst_amount','$management_exp_percent','$management_exp_amount','$security_deposit_percent','$security_deposit_amount','$unq_arch','$aprv_status','$created_on_arch','$status_ded')");

}


  if ($_SESSION['ERP_SESS_ID'] == '16') {

    $updt="UPDATE `prj_bill_material` SET `first_aprv_status`='3',`first_aprv_by`=$usr WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
    $squeryl = mysqli_query($con,"INSERT INTO `prj_bill_mat_approve`(`prjbill_id`,`dtlmsg`,`approve_by`,approve_date,status,v_type) VALUES ('$id','$dtls_msg','$usr','$approve_date','4','$vers')");

    mysqli_query($con,"UPDATE `prj_bill_material_archive` SET `first_aprv_status`='3',`first_aprv_by`=$usr WHERE `id`=".$id);
    //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
    }
  if ($_SESSION['ERP_SESS_ID'] == '1') {

    $updt="UPDATE `prj_bill_material` SET `second_aprv_status`='3',`second_aprv_by`=$usr WHERE `id`=".$id;
     mysqli_query($con,"UPDATE `prj_bill_material_archive` SET `second_aprv_status`='3',`first_aprv_by`=$usr WHERE `id`=".$id);
    $updsql = mysqli_query($con , $updt);
     $squeryl = mysqli_query($con,"INSERT INTO `prj_bill_mat_approve`(`prjbill_id`,`dtlmsg`,`approve_by`,approve_date,status,v_type) VALUES ('$id','$dtls_msg','$usr','$approve_date','4','$vers')");
    }

  
    if($updsql) { 

      $delmsg="Rejected Successfully.";?>
      <script type="text/javascript">
     setTimeout(function(){location.href="view_all_bom.php"} , 100);
      </script>
<?php   
 }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>BOM Details: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<style>
  #disp th{
    text-align: center;
  }
  @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
  .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
  .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
  .content-quality{float:left;width:193px;}
  .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
  .content-quality p span{display:block;}
  .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
  .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
  .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
  .tabtop .active a:hover{color:#fff !important;}
  .tabtop .active a{background-color:#e31837 !important;color:#FFF !important;}
  .margin-tops{margin-top:30px;}
  .tabtop li a:last-child{padding:10px 22px;}
  .thbada{padding:10px 28px !important;}
  section p{font-family:'Lato', sans-serif;}
  .margin-tops4{margin-top:20px;}
  .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
  .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
  .services a:hover{color:#000;}
  .services h1{margin-top:0px !important;}
  .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
</style>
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
                    <h5 class="page-header" style="color: brown;font-weight: bold;">BOM DETAILS</h5>
                  </div>
                    <!-- /.col-lg-12 -->
                    <?php if(isset($delmsg)){ echo "<b>" .$delmsg. "</b>"; } ?>
              </div>     
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span>   

    <div class="tabbable-panel">
            <div class="tabbable-line">
              <ul class="nav nav-tabs tabtop">
                <?php
                  $mst = $_GET['id'];



                  /*-- get project value  --*/
                $getproj = mysqli_query($con,"SELECT x.sub_id,y.project_name FROM `prj_bill_material` x, `prj_order` y WHERE x.`id` = '$mst' AND x.`project_name` = y.`id` ");

                $getde = mysqli_fetch_object($getproj);
                 $subproid = $getde->sub_id;
                $projid =  $getde->project_name;



                $getpval = mysqli_query($con,"SELECT project_value,unit_cost from prj_valuation WHERE project_id='$projid' and subprj_id='$subproid'");
                 $respval =mysqli_fetch_object($getpval);

                 $project_value = $respval->project_value;
                 $unitvalue = $respval->unit_cost;

  
                $getqty = mysqli_query($con,"SELECT bmqty_allvill,allbill_smqty,id from prj_village_qty where project_id='$projid' and subprj_id='$subproid'and first_stage_aprrove='1' and second_stage_aprrove='1'");

                   $res = mysqli_fetch_object($getqty);
                   $bmqtyallv = $res->bmqty_allvill;
                   $bmqtyallb = $res->allbill_smqty;
                $countvillage = mysqli_num_rows($getqty);

                   if($countvillage>0)
                   {
                   if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                   $_SESSION['unit']= $unitvalue;

                    }
                  elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                   
                   $_SESSION['unit']= $project_value;
                  }
                  elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                    $_SESSION['unit']= $unitvalue;
                  }
                  elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                   $_SESSION['unit']= $project_value;
                  }
                }

                /*--end --*/


                  $ft_arch = mysqli_query($con,"SELECT y.* FROM `prj_bill_material` x, `prj_bom_archive` y WHERE x.`id` = '$mst' AND x.`project_name`  = y.`project_id` GROUP BY y.`unique_id` ");
                  $cnt_arch = mysqli_num_rows($ft_arch);
                  //echo $cnt_arch;
                  $kl = 1;
                  while($unarch = mysqli_fetch_object($ft_arch)){
                  //for($kl = 1; $kl <= $cnt_arch; $kl++){
                ?>
                <li ><a href="#tab_default<?php echo $kl; ?>" data-toggle="tab" style="font-weight:bold;">Version <?php echo $kl; ?></a></li>
                <?php $kl++;} ?>

            
                  <li class="active"><a href="#tab_default<?php echo $cnt_arch+1; ?>" data-toggle="tab" style="font-weight:bold;">Version<?php echo $cnt_arch+1; ?></a></li>
            

              </ul>

              <div class="tab-content margin-tops">
              <?php 
                $msti = $_GET['id'];
                $ft_arch1 = mysqli_query($con,"SELECT y.* FROM `prj_bill_material` x, `prj_bom_archive` y WHERE x.`id` = '$msti' AND x.`project_name`  = y.`project_id` GROUP BY y.`unique_id` ");
                $km = 1;
                while($unarch1 = mysqli_fetch_object($ft_arch1)){ 
              ?>
                <div class="tab-pane fade in " id="tab_default<?php echo $km; ?>">
                  <?php
                    $new_id = $_GET['id'];
                    $qr1 = mysqli_query($con,"SELECT y.`award_value`,y.`unique_id` FROM `prj_bill_material_archive` x, `prj_order` y WHERE x.`unique_id` = '$unarch1->unique_id' AND x.`project_name` = y.`id` ");
                    $ftc1 = mysqli_fetch_object($qr1);
                    $awrd = $ftc1->award_value;

                    $qr2 = mysqli_query($con,"SELECT * FROM `prj_order_add` WHERE `unique_id` = $ftc1->unique_id");
                    $ftc2 = mysqli_num_rows($qr2);

                   if($countvillage==0){

                    $_SESSION['unit'] = $awrd/$ftc2;
                    //echo "<b>Rs. " .number_format($_SESSION['unit']). "</b>";
                    }



                    $prid = $_GET['id'];
                    $mtid = $_GET['id'];

                      $get_totallls=0;
                      $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material_archive` x, `prj_bom_archive` y, `prj_sub_bms` z WHERE x.`unique_id` = '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
                      while($ftvw = mysqli_fetch_object($vwb)){ 


                         if($countvillage>0)
                           {
                          if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                             $mqty= 1;
                              }
                            elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                              $mqty ='1';
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                            $mqty;
                            }
                          }else{
                            $mqty='1';
                          }
                        

                         $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowto = mysqli_fetch_object($resultmat);
                            $sumtotalm = $mqty*$rowto->total;
                         
                            $get_totallls = $get_totallls+$sumtotalm ; 
                        
                            //$get_totallls++;
                      }

                   // $resultmat = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS total, SUM(y.`gst_value`) AS gt, SUM(y.`total_amount`) AS ttlamt FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                   // $rowto = mysqli_fetch_object($resultmat); 
                   // $sumtotalm = $rowto->total;
                   // $sumtotalm1 = $rowto->gt;
                    $sumtotalm2 = $get_totallls;

                    $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                    $rowto = mysqli_fetch_object($resultmat);
                    $sumtotalvrt = $rowto->totalrate;
                    $sumtotalv = $rowto->totalvndr;

                    $proid = $_GET['id'];
                    $sql_fetchd = mysqli_query($con,"SELECT y.* FROM `prj_bill_material_archive` x, `prj_bom_deduction_archive` y WHERE x.`unique_id`= '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                    $fetchd = mysqli_fetch_object($sql_fetchd);

                    if (isset($fetchd->site_transport_amount)) { $stms = $fetchd->site_transport_amount; }else{$stms = '0';}
                    if (isset($fetchd->dept_comision_amount)) { $decm = $fetchd->dept_comision_amount; }else{$decm = '0';}
                    if (isset($fetchd->tds_it_amount)) { $tds = $fetchd->tds_it_amount; }else{$tds = '0';}
                    if (isset($fetchd->gst_amount)) { $gsti = $fetchd->gst_amount; }else{$gsti = '0';}
                    if (isset($fetchd->management_exp_amount)) { $mngexp = $fetchd->management_exp_amount; }else{$mngexp = '0';}
                    if (isset($fetchd->security_deposit_amount)) { $secdp = $fetchd->security_deposit_amount; }else{$secdp = '0';}
                  ?>
          
          <table class="table table-bordered" style="border: 3px double black;margin-top: 40px;">
            <tr style="font-weight: bold;">
                <td><h5><b>Project Cost</b></h5></td>
                
                <td style="text-align:right;">
                  <h5>
                  <?php
                    
                    echo "<b>Rs. " .number_format($_SESSION['unit'],2). "</b>";
                  ?>
                  </h5>
                </td>
                <td style="text-align:right;">
                  <h5>
                    <?php
                      $prprcnt = '100.00%' ;
                      echo "<b>".$prprcnt."</b>"; 
                    ?>
                  </h5>
                  
                </td>
              </tr>

              <tr>
                <td style="text-align:left;"><h5><b>Total Investment</b></h5></td>
                
                <td style="text-align:right;">
                  <h5>
                    <?php

                    $ttlcst = $sumtotalv+$sumtotalm2;
                    $cntr = ($ttlcst*100)/$_SESSION['unit'];
                    //echo "<b>Rs. " .number_format($ttlcst,2). "</b>" ;
                  
                     $_SESSION['ttldc'] = $ttlcst+$stms+$decm+$tds+$gsti+$mngexp+$secdp; echo "<b>Rs. ".number_format($_SESSION['ttldc'],2) ."</b>"; 
                    ?>
                  </h5>
                </td>
                <td style="text-align:right;">
                  <h5>
                  <?php
                    $cntr = ($_SESSION['ttldc']*100)/$_SESSION['unit'];
                    echo "<b>" .round($cntr,2)." %</b>";
                  ?>
                </h5>
                </td>
              </tr>

              <tr>
                <td style="text-align:left;"><h5><b>Profit OR Loss</b></h5></td>
                
                <td style="text-align:right;"><h6><?php $prft = $_SESSION['unit']-$_SESSION['ttldc']; echo "<b>Rs. ".number_format($prft,2) ."</b>"; ?></h6></td>
                <td  style="text-align:right;">
                  <h5>
                    <?php
                      $cal = $prprcnt - $cntr;
                      if($prft > 0){
                        echo "<b style='color:green;'>" .round($cal,2)." %</b>";
                      }else{
                        echo "<b style='color:red;'>" .round($cal,2)." %</b>";
                      }
                    ?>
                  </h5>
                </td>
              </tr>
          </table>

          <fieldset style="margin-top: 25px;">
          <legend>
            <h5><b>Material Details</b></h5>
          </legend>
                  <table class="table table-bordered table-hover" style="border: 3px double black;">
                    <tr style="text-align: center;font-weight: bold;border: 3px double black;background: lightcoral;">
                      <td>BMS</td>
                      <td>SUB BMS</td>
                      <td>NAME</td>
                      <td>QTY</td>
                      <td>RATE</td>
                      <td>GST RATE</td>
                      <td>TOTAL AMOUNT</td>
                      <td>CONTRIBUTION IN SUPPLY</td>
                      <td>CONTRIBUTION IN BM</td>
                    </tr>

                    <?php
                      $mtid = $_GET['id'];
                      $totallls=0;
                    // echo  "SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material_archive` x, `prj_bom_archive` y, `prj_sub_bms` z WHERE x.`unique_id` = '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`";
                      $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material_archive` x, `prj_bom_archive` y, `prj_sub_bms` z WHERE x.`unique_id` = '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
                      while($ftvw = mysqli_fetch_object($vwb)){ 
                        // $arr.$mtid = 1;
                        // echo $arr.$mtid;

                    ?>

                      <tr style="text-align: center;">
                        <td>
                          <?php
                            $mibm = mysqli_query($con,"SELECT `bms_supply`,`bms_supply_alias` FROM prj_bms_supply_mstr WHERE id = $ftvw->main_bms_id; ");
                            $ftmb = mysqli_fetch_object($mibm);
                            echo $ftmb->bms_supply;
                          ?>
                        </td>
                        <td>
                          <?php
                            $st1 = mysqli_query($con,"SELECT COUNT(material_name) as smat FROM prj_bom_archive WHERE project_id = '$ftvw->project_name' AND sub_work = $ftvw->id");
                            $ft1 = mysqli_fetch_object($st1);
                            $smt1 = $ft1->smat;

                            $st2 =  mysqli_query($con,"SELECT COUNT(material_name) as smat FROM prj_bom_archive WHERE project_id = '$ftvw->project_name' AND sub_work = $ftvw->id AND update_status = '1' ");
                            $ft2 = mysqli_fetch_object($st2);
                            $smt2 = $ft2->smat;

                            // if($smt1 != $smt2){
                          ?>
                            <a style="color: coral;font-weight: bold;" onClick="window.open('bom_bmsarc_dtls.php?sbm=<?php echo $ftvw->id;?>&bm_id=<?php echo $unarch1->unique_id;?>', '_blank','width=700,height=600')"><?php echo $ftvw->sub_bms; ?></a>
                          <?php //} else { echo "<span style='font-weight:bold;'>" . $ftvw->sub_bms . "</span>"; } ?>
                        </td>
                        <td><?php echo $ftmb->bms_supply_alias ;?></td>
                        <td>
                          <?php 
                         if($countvillage>0)
                           {
                          if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                             $mqty= 1;
                              }
                            elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                              $mqty ='1';
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                            $mqty;
                            }
                          }else{
                            $mqty='1';
                          }
                          ?>
                           <?php echo $mqty;?>
                        </td>
                        <td>
                          <?php
                            $prid = $_GET['id'];
              
                            $results = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalbasic FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowbase = mysqli_fetch_object($results); 
                            $sums = $rowbase->totalbasic;
                          ?>
                          <?php echo "Rs. " . number_format($sums,2);?>
                        </td>
                        <td>
                          <?php
                            $results1 = mysqli_query($con,"SELECT SUM(y.`gst_value`) AS gsttl FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`= '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowbase1 = mysqli_fetch_object($results1); 
                            $sums1 = $rowbase1->gsttl;

                          ?>
                          <?php echo "Rs. " . number_format($sums1,2); ?>
                        </td>
                        <td>
                          <?php
                            $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowto = mysqli_fetch_object($resultmat);
                             $sumtotalm = $mqty*$rowto->total;

                            $resultmat21 = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                            $rowto21 = mysqli_fetch_object($resultmat21);
                          // echo $mqty;
                              //$sumtotalm21 = $rowto21->total;
                          ?>
                          <?php echo "Rs. " .number_format($sumtotalm,2); ?>
                         <?php  
                            $totallls = $totallls+$sumtotalm ; 
                           ?>
                        </td>
                        <td>
                          <?php
                            $cntr = ($sumtotalm*100)/$get_totallls;
                            echo round($cntr,2)." %";
                          ?>
                        </td>
                        <td></td>
                      </tr>

                    <?php
                    
                     } 
                     ?>

                    <tr>
                      <td colspan="4" style="text-align: left;"><h6><b>Total</b></h6></td>
                      
                      <td style="text-align: right;">
                        <?php
                          $prid = $_GET['id'];

                          $resultmat= mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalrate, SUM(y.`total_amount`) AS totalvndr FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`= '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                          $rowto = mysqli_fetch_object($resultmat); 
                          $sumtotalvrt = $rowto->totalrate;
                          //$sumtotalv = ($mqty)*($rowto->totalvndr);
                        ?>
                          <h6><?php echo "<b>Rs. " .number_format($sumtotalvrt,2). "</b>" ?></h6>
                      </td>
                      <td></td>
                      <td style="text-align: right;"><h6><?php echo "<b>Rs. " .number_format($totallls,2). "</b>" ?></h6></td>
                      <td></td>
                      <td style="text-align: right;">
                        <h6>
                          <?php
                             // $cntr = ($sumtotalv*100)/$_SESSION['unit'];

                          
                          $cntr = ($get_totallls*100)/$_SESSION['ttldc'];
                              echo "<b>" .round($cntr,2)." %</b>";
                            ?>
                        </h6>
                      </td>
                    </tr>
                  </table> 
                </fieldset>

                <fieldset>
                  <legend><h5><b>Labour Expenses</b></h5></legend>
                  <table class="table table-bordered table-hover" style="border: 3px double black;">
                    <tr style="text-align: center;font-weight: bold;border: 3px double black;background: lightcoral;">
                      <td>BMS</td>
                      <td>SUB BMS</td>
                      <td>NAME</td>
                      <td>QTY</td>
                      <td>AMOUNT</td>
                      <td>TOTAL AMOUNT</td>
                      <td>CONTRIBUTION</td>
                      <td>CONTRIBUTION IN INV</td>
                    </tr>

              <?php
              //echo $unarch1->unique_id;
                $ftid = $_GET['id'];
                $ftqry1 = mysqli_query($con,"SELECT z.*,y.`vendor_qty` FROM `prj_bill_material_archive` x,`prj_bom_labour_archive` y, `prj_sub_bms` z WHERE x.`unique_id` = '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = z.`id` GROUP BY z.`sub_bms` ");
                $j = 1;
                while ($fetch1= mysqli_fetch_object($ftqry1)) {

              ?>
              
        <tbody>
          <tr>
            <td>
              <?php
                $mibm = mysqli_query($con,"SELECT `bms_work`,`bms_work_alias` FROM prj_bms_work_mstr WHERE id = $fetch1->main_bms_id; ");
                $ftmb = mysqli_fetch_object($mibm);
                echo $ftmb->bms_work;
              ?>
            </td>
            <td>
              
              <a style="color: coral;font-weight: bold;" onClick="window.open('bom_lbr_arch_dtls.php?sbm=<?php echo $fetch1->id;?>&bm_id=<?php echo $unarch1->unique_id;?>', '_blank','width=700,height=600')"><?php echo $fetch1->sub_bms; ?></a>
            </td>
            <td><?php echo $ftmb->bms_work_alias; ?></td>
            <td><?php echo $fetch1->vendor_qty; ?></td>
            <td style="text-align: right;">
              <?php
                $prid = $_GET['id'];
  
                $resultvnd = mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS vrt, SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = $fetch1->id ");
                $rowbasvnd = mysqli_fetch_object($resultvnd);

                $resultall = mysqli_query($con,"SELECT SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                $rowbasall = mysqli_fetch_object($resultall);

                $sumvnd = $rowbasvnd->vrt;
                $sumvndttl = $rowbasvnd->vrttl;
                $sumvndall = $rowbasall->vrttl;
              ?>
              <?php echo "Rs. " . number_format($sumvnd,2); ?>
            </td>
            <td style="text-align: right;"><?php echo "Rs. " . number_format($sumvndttl,2); ?></td>
            <td style="text-align: right;">
              <?php
                $cntr1 = ($sumvndttl*100)/$sumvndall;
                echo round($cntr1,2)." %";
              ?>
            </td>
            <td></td>
          </tr>   
        </tbody>

      <?php $j++; } ?>

      <tr>
        <td colspan="3" style="text-align: left;"><h6><b>Total</b></h6></td>
        <td></td>
        <td style="text-align: right;">
          <?php
            $prid = $_GET['id']; 

            $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
            $rowto = mysqli_fetch_object($resultmat); 
            $sumtotalvrt = $rowto->totalrate;
            $sumtotalv = $rowto->totalvndr;
          ?>
            <h6><?php echo "<b>Rs. " .number_format($sumtotalvrt,2). "</b>" ?></h6>
        </td>
        <td style="text-align: right;"><h6><?php echo "<b>Rs. " .number_format($sumtotalv,2). "</b>" ?></h6></td>
        <td></td>
        <td style="text-align: right;">
          <h6>
            <?php
                $cntr = ($sumtotalv*100)/$_SESSION['ttldc'];
                echo "<b>" .round($cntr,2)." %</b>";
              ?>
          </h6>
        </td>
      </tr>              
      </table>

          </fieldset>


           <fieldset>
            <legend><h5><b>Deduction Details</b></h5></legend>
            
            <table class="table table-bordered table-hover" style="border: 3px double black;">
              <?php
                $proid = $_GET['id'];
                $sql_fetchd = mysqli_query($con,"SELECT x.*,z.project_name FROM `prj_bom_deduction_archive` x, `prj_bill_material_archive` z WHERE z.`unique_id` = '$unarch1->unique_id' AND z.`purchase_status` = '1' AND  x.`unique_id` = z.`unique_id` AND x.`status` ='1'");
                $fetchd = mysqli_fetch_object($sql_fetchd);
                 $ttldde =$fetchd->site_transport_amount+$fetchd->dept_comision_amount+$fetchd->tds_it_amount+$fetchd->gst_amount+$fetchd->management_exp_amount+$fetchd->security_deposit_amount;
              ?>
              
              <tr style="text-align: center;font-weight: bold;background: lightcoral;">
                <td></td>
                <td><b>PERCENT</b></td>
                <td><b>AMOUNT</b></td>
                <td><b>CONTRIBUTION</b></td>
                <td><b>CONTRIBUTION IN INV</b></td>
              </tr>
              <tr>
                <td><b>Site Misc Transport Cost</b></td>
                <td><?php if (isset($fetchd->site_transport_percent)) { echo $fetchd->site_transport_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->site_transport_amount)) { $stms = $fetchd->site_transport_amount; echo "Rs. ".$fetchd->site_transport_amount; }else{$stms = '0';} ?></td>
                <td style="text-align: right;" ><?php
                    $cntrs = ($stms*100)/$ttldde;
                    echo round($cntrs,2)." %";
                  ?>
                  </td>
                <td></td>
              </tr>
              <tr>
                <td><b>Dept Comission</b></td>
                <td><?php if (isset($fetchd->dept_comision_percent)) { echo $fetchd->dept_comision_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->dept_comision_amount)) { $decm = $fetchd->dept_comision_amount; echo "Rs. ".$fetchd->dept_comision_amount; }else{$decm = '0';} ?></td>
                <td style="text-align: right;" ><?php
                    $cntrd = ($decm*100)/$ttldde;
                    echo round($cntrd,2)." %";
                  ?>
                  </td>
                <td></td>
              </tr>
              <tr>
                <td><b>TDS IT</b></td>
                <td><?php if (isset($fetchd->tds_it_percent)) { echo $fetchd->tds_it_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->tds_it_amount)) { $tds = $fetchd->tds_it_amount; echo "Rs. ".$fetchd->tds_it_amount; }else{$tds = '0';} ?></td>
                 <td style="text-align: right;" ><?php
                    $cntrt = ($tds*100)/$ttldde;
                    echo round($cntrt,2)." %";
                  ?>
                  </td>
                <td></td>
              </tr>
              <tr>
                <td><b>GST</b></td>
                <td><?php if (isset($fetchd->gst_percent_other)) { echo $fetchd->gst_percent_other." %"; } ?></td>
                <td><?php if (isset($fetchd->gst_amount)) { $gsti = $fetchd->gst_amount; echo "Rs. ".$fetchd->gst_amount; }else{$gsti = '0';} ?></td>
                <td style="text-align: right;" >
                  <?php
                    $cntrg = ($gsti*100)/$ttldde;
                    echo round($cntrg,2)." %";
                  ?>
                  </td>
                <td></td>
              </tr>
              <tr>
                <td><b>Management Exp</b></td>
                <td><?php if (isset($fetchd->management_exp_percent)) { echo $fetchd->management_exp_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->management_exp_amount)) { $mngexp = $fetchd->management_exp_amount; echo "Rs. ".$fetchd->management_exp_amount; }else{$mngexp = '0';} ?></td>
                <td style="text-align: right;" >
                  <?php
                    $cntrm = ($mngexp*100)/$ttldde;
                    echo round($cntrm,2)." %";
                  ?></td>
                <td></td>
              </tr>
              <tr>
                <td><b>Security Deposit</b></td>
                <td><?php if (isset($fetchd->security_deposit_percent)) { echo $fetchd->security_deposit_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->security_deposit_amount)) { $secdp = $fetchd->security_deposit_amount; echo "Rs. ".$fetchd->security_deposit_amount; }else{$secdp = '0';} ?></td>
                <td style="text-align: right;"><?php
                    $cntrse = ($secdp*100)/$ttldde;
                    echo round($cntrse,2)." %";
                  ?></td>
                <td></td>
              </tr>
              <tr>
                <td><b>Total</b></td>
                <td></td>
                <td><?php $ttldc = $stms+$decm+$tds+$gsti+$mngexp+$secdp; echo "<b>Rs. ".number_format($ttldc,2)."</b>"; ?></td>
                <td></td>
                <td style="text-align: right;"><b><?php
                    $cntrse = ($ttldc*100)/$_SESSION['ttldc'];
                    echo round($cntrse,2)." %";
                  ?></b></td>
              </tr>

            </table>
          </fieldset>
              
        </div>
                <?php $km++; } ?>

                 <!-- BOM show -->
              
          <div class="tab-pane fade in active" id="tab_default<?php echo $cnt_arch+1; ?>">
          <?php
            $new_id = $_GET['id'];

            /*-- get project value  --*/
                $getproj = mysqli_query($con,"SELECT x.sub_id,y.project_name FROM `prj_bill_material` x, `prj_order` y WHERE x.`id` = '$new_id' AND x.`project_name` = y.`id` ");

                $getde = mysqli_fetch_object($getproj);
                 $subproid = $getde->sub_id;
                $projid =  $getde->project_name;



                $getpval = mysqli_query($con,"SELECT project_value,unit_cost from prj_valuation WHERE project_id='$projid' and subprj_id='$subproid'");
                 $respval =mysqli_fetch_object($getpval);

                 $project_value = $respval->project_value;
                 $unitvalue = $respval->unit_cost;

  
                $getqty = mysqli_query($con,"SELECT bmqty_allvill,allbill_smqty,id from prj_village_qty where project_id='$projid' and subprj_id='$subproid'and first_stage_aprrove='1' and second_stage_aprrove='1'");

                  $countvillage = mysqli_num_rows($getqty);
                   if($countvillage>0)
                   {

                   $res = mysqli_fetch_object($getqty);
                   $bmqtyallv = $res->bmqty_allvill;
                   $bmqtyallb = $res->allbill_smqty;

                   if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                   $_SESSION['unit']= $unitvalue;

                    }
                  elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                   
                   $_SESSION['unit']= $project_value;
                  }
                  elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                    $_SESSION['unit']= $unitvalue;
                  }
                  elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                   $_SESSION['unit']= $project_value;
                  }

                }
                /*--end --*/
            $qr1 = mysqli_query($con,"SELECT y.`award_value`,y.`unique_id` FROM `prj_bill_material` x, `prj_order` y WHERE x.`id` = $new_id AND x.`project_name` = y.`id` ");
            $ftc1 = mysqli_fetch_object($qr1);
            $awrd = $ftc1->award_value;

            $qr2 = mysqli_query($con,"SELECT * FROM `prj_order_add` WHERE `unique_id` = $ftc1->unique_id");
            $ftc2 = mysqli_num_rows($qr2);
            
             if($countvillage==0){

                    $_SESSION['unit'] = $awrd/$ftc2;
                    //echo "<b>Rs. " .number_format($_SESSION['unit']). "</b>";
                    }

            $prid = $_GET['id'];
            $mtid = $_GET['id'];
                $get_totallls=0;
                      $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z WHERE x.`id` = $mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
                      while($ftvw = mysqli_fetch_object($vwb)){ 

                          if($countvillage>0)
                           {
                          if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                             $mqty= 1;
                              }
                            elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                              $mqty ='1';
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                            $mqty;
                            }
                          }else{
                            $mqty='1';
                          }

                         $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowto = mysqli_fetch_object($resultmat); 
                            $sumtotalm = $mqty*$rowto->total;
                         
                            $get_totallls = $get_totallls+$sumtotalm ; 

                      }
           // $resultmat = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS total, SUM(y.`gst_value`) AS gt, SUM(y.`total_amount`) AS ttlamt FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
           // $rowto = mysqli_fetch_object($resultmat); 
            //$sumtotalm = $rowto->total;
           // $sumtotalm1 = $rowto->gt;
            $sumtotalm2 = $get_totallls;

            $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
            $rowto = mysqli_fetch_object($resultmat); 
            $sumtotalvrt = $rowto->totalrate;
            $sumtotalv = $rowto->totalvndr;

            $proid = $_GET['id'];
            $sql_fetchd = mysqli_query($con,"SELECT y.* FROM `prj_bill_material` x, `prj_bom_deduction` y WHERE x.`id`= $proid AND x.`unique_id` = y.`unique_id`");
            $fetchd = mysqli_fetch_object($sql_fetchd);

            if (isset($fetchd->site_transport_amount)) { $stms = $fetchd->site_transport_amount; }else{$stms = '0';}
            if (isset($fetchd->dept_comision_amount)) { $decm = $fetchd->dept_comision_amount; }else{$decm = '0';}
            if (isset($fetchd->tds_it_amount)) { $tds = $fetchd->tds_it_amount; }else{$tds = '0';}
            if (isset($fetchd->gst_amount)) { $gsti = $fetchd->gst_amount; }else{$gsti = '0';}
            if (isset($fetchd->management_exp_amount)) { $mngexp = $fetchd->management_exp_amount; }else{$mngexp = '0';}
            if (isset($fetchd->security_deposit_amount)) { $secdp = $fetchd->security_deposit_amount; }else{$secdp = '0';}
          ?>
          <table class="table table-bordered" style="border: 3px double black;margin-top: 40px;">
            <tr style="font-weight: bold;">
                <td><h5><b>Project Cost</b></h5></td>
                
                <td style="text-align:right;">
                  <h5>
                  <?php
                    
                    echo "<b>Rs. " .number_format(($_SESSION['unit']),2). "</b>";
                  ?>
                  </h5>
                </td>
                <td style="text-align:right;">
                  <h5>
                    <?php
                      $prprcnt = '100.00%' ;
                      echo "<b>".$prprcnt."</b>"; 
                    ?>
                  </h5>
                  
                </td>
              </tr>

              <tr>
                <td style="text-align:left;"><h5><b>Total Investment</b></h5></td>
                
                <td style="text-align:right;">
                  <h5>
                    <?php

                    $ttlcst = $sumtotalv+$sumtotalm2;
                    $cntr = ($ttlcst*100)/$_SESSION['unit'];
                    //echo "<b>Rs. " .number_format($ttlcst,2). "</b>" ;
                  
                     $_SESSION['ttldc'] = $ttlcst+$stms+$decm+$tds+$gsti+$mngexp+$secdp; echo "<b>Rs. ".number_format($_SESSION['ttldc'],2) ."</b>"; 
                    ?>
                  </h5>
                </td>
                <td style="text-align:right;">
                  <h5>
                  <?php
                    $cntr = ($_SESSION['ttldc']*100)/$_SESSION['unit'];
                    echo "<b>" .round($cntr,2)." %</b>";
                  ?>
                </h5>
                </td>
              </tr>

              <tr>
                <td style="text-align:left;"><h5><b>Profit OR Loss</b></h5></td>
                
                <td style="text-align:right;"><h6><?php $prft = $_SESSION['unit']-$_SESSION['ttldc']; echo "<b>Rs. ".number_format($prft,2) ."</b>"; ?></h6></td>
                <td  style="text-align:right;">
                  <h5>
                    <?php
                      $cal = $prprcnt - $cntr;
                      if($prft > 0){
                        echo "<b style='color:green;'>" .round($cal,2)." %</b>";
                      }else{
                        echo "<b style='color:red;'>" .round($cal,2)." %</b>";
                      }
                    ?>
                  </h5>
                </td>
              </tr>
          </table>
          <fieldset>
            <legend><h5><b>Material Details</b></h5></legend>
                  <table class="table table-bordered table-hover" style="border: 3px double black;">
                    <tr style="text-align: center;font-weight: bold;border: 3px double black;background: lightcoral;">
                      <td>BMS</td>
                      <td>SUB BMS</td>
                      <td>NAME</td>
                      <td>QTY</td>
                      <td>RATE</td>
                      <td>GST RATE</td>
                      <td>TOTAL AMOUNT</td>
                      <td>CONTRIBUTION IN SUPPLY</td>
                      <td>CONTRIBUTION IN BM</td>
                    </tr>

                    <?php
                      $mtid = $_GET['id'];
                        $totallls=0;
                      $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z WHERE x.`id` = $mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
                      while($ftvw = mysqli_fetch_object($vwb)){ 
                        // $arr.$mtid = 1;
                        // echo $arr.$mtid;


                    ?>

                      <tr style="text-align: center;">
                        <td>
                          <?php
                            $mibm = mysqli_query($con,"SELECT `bms_supply`,`bms_supply_alias` FROM prj_bms_supply_mstr WHERE id = $ftvw->main_bms_id; ");
                            $ftmb = mysqli_fetch_object($mibm);
                            echo $ftmb->bms_supply;
                          ?>
                        </td>
                        <td>
                          <?php
                            $st1 = mysqli_query($con,"SELECT COUNT(material_name) as smat FROM prj_material_info WHERE project_id = '$ftvw->project_name' AND sub_work = $ftvw->id");
                            $ft1 = mysqli_fetch_object($st1);
                            $smt1 = $ft1->smat;

                            $st2 =  mysqli_query($con,"SELECT COUNT(material_name) as smat FROM prj_material_info WHERE project_id = '$ftvw->project_name' AND sub_work = $ftvw->id AND update_status = '1' ");
                            $ft2 = mysqli_fetch_object($st2);
                            $smt2 = $ft2->smat;

                            // if($smt1 != $smt2){
                          ?>
                          <a style="color: coral;font-weight: bold;" onClick="window.open('bom_bms_dtls.php?sbm=<?php echo $ftvw->id;?>&bm_id=<?php echo $mtid;?>', '_blank','width=700,height=600')"><?php echo $ftvw->sub_bms; ?></a>
                        <?php //} else { echo "<span style='font-weight:bold;'>" . $ftvw->sub_bms . "</span>"; } ?>
                        </td>
                        <td><?php echo $ftmb->bms_supply_alias ;?></td>
                         <td>
                          <?php 
                         if($countvillage>0)
                           {
                          if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                             $mqty= 1;
                              }
                            elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                              $mqty ='1';
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                            $mqty;
                            }
                          }else{
                            $mqty='1';
                          }
                          ?>

                           <?php echo $mqty; ?>
                        </td>
                        <td>
                          <?php
                            $prid = $_GET['id']; 
              
                            $results = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalbasic FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowbase = mysqli_fetch_object($results); 
                            $sums = $rowbase->totalbasic;
                          ?>
                          <?php echo "Rs. " . number_format($sums,2); ?>
                        </td>
                        <td>
                          <?php
                            $results1 = mysqli_query($con,"SELECT SUM(y.`gst_value`) AS gsttl FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowbase1 = mysqli_fetch_object($results1); 
                            $sums1 = $rowbase1->gsttl;

                          ?>
                          <?php echo "Rs. " . number_format($sums1,2); ?>
                        </td>
                        <td>
                          <?php
                            $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowto = mysqli_fetch_object($resultmat); 
                            $sumtotalm = ($mqty)*($rowto->total);

                            $resultmat21 = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
                            $rowto21 = mysqli_fetch_object($resultmat21); 
                           // $sumtotalm21 = $rowto21->total;
                          ?>
                          <?php echo "Rs. " .number_format($sumtotalm,2); ?>
                          <?php  
                            $totallls = $totallls+$sumtotalm ; 
                           ?>
                        </td>
                        <td>
                          <?php
                            $cntr = ($sumtotalm*100)/$get_totallls;
                            echo round($cntr,2)." %";
                          ?>
                        </td>
                        <td></td>
                      </tr>

                    <?php } ?>

                    <tr>
                      <td colspan="4" style="text-align: left;"><h6><b>Total</b></h6></td>
                      
                      <td style="text-align: right;">
                        <?php
                          $prid = $_GET['id']; 

                          $resultmat= mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalrate, SUM(y.`total_amount`) AS totalvndr FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
                          $rowto = mysqli_fetch_object($resultmat); 
                          $sumtotalvrt = $rowto->totalrate;
                          //$sumtotalv = $rowto->totalvndr;
                        ?>
                          <h6><?php echo "<b>Rs. " .number_format($sumtotalvrt,2). "</b>" ?></h6>
                      </td>
                      <td></td>
                      <td style="text-align: right;"><h6><?php echo "<b>Rs. " .number_format($totallls,2). "</b>" ?></h6></td>
                      <td></td>
                      <td style="text-align: right;">
                        <h6>
                          <?php
                              $cntr = ($get_totallls*100)/$_SESSION['ttldc'];
                              echo "<b>" .round($cntr,2)." %</b>";
                            ?>
                        </h6>
                      </td>
                    </tr>
                  </table>
                  </fieldset> 

                  <fieldset>
            <legend><h5><b>Labour Expenses</b></h5></legend>           

            <table class="table table-bordered table-hover" style="border: 3px double black;">
              <tr style="text-align: center;font-weight: bold;border: 3px double black;background: lightcoral;">
                <td>BMS</td>
                <td>SUB BMS</td>
                <td>NAME</td>
                <td>QTY</td>
                <td>AMOUNT</td>
                <td>TOTAL AMOUNT</td>
                <td>CONTRIBUTION</td>
                <td>CONTRIBUTION IN INV</td>
              </tr>

  <?php

    $ftid = $_GET['id'];
    $ftqry1 = mysqli_query($con,"SELECT z.*,y.`vendor_qty` FROM `prj_bill_material` x,`prj_bom_labour` y, `prj_sub_bms` z WHERE x.`id` = $ftid AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = z.`id` GROUP BY z.`sub_bms` ");
    $j = 1;
    while ($fetch1= mysqli_fetch_object($ftqry1)) {

  ?>
                            
        <tbody>
          <tr>
            <td>
              <?php
                $mibm = mysqli_query($con,"SELECT `bms_work`,`bms_work_alias` FROM prj_bms_work_mstr WHERE id = $fetch1->main_bms_id; ");
                $ftmb = mysqli_fetch_object($mibm);
                echo $ftmb->bms_work;
              ?>
            </td>
            <td>
              <a style="color: coral;font-weight: bold;" onClick="window.open('bom_lbr_dtls.php?sbm=<?php echo $fetch1->id;?>&bm_id=<?php echo $ftid;?>', '_blank','width=700,height=600')"><?php echo $fetch1->sub_bms; ?></a>
            </td>
            <td><?php echo $ftmb->bms_work_alias; ?></td>
            <td><?php echo $fetch1->vendor_qty; ?></td>
            <td style="text-align: right;">
              <?php
                $prid = $_GET['id'];
  
                $resultvnd = mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS vrt, SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = $fetch1->id ");
                
                $rowbasvnd = mysqli_fetch_object($resultvnd);

                $resultall = mysqli_query($con,"SELECT SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");

                $rowbasall = mysqli_fetch_object($resultall);

                $sumvnd = $rowbasvnd->vrt;
                $sumvndttl = $rowbasvnd->vrttl;
                $sumvndall = $rowbasall->vrttl;
              ?>
              <?php echo "Rs. " . number_format($sumvnd,2); ?>
            </td>
            <td style="text-align: right;"><?php echo "Rs. " . number_format($sumvndttl,2); ?></td>
            <td style="text-align: right;">
              <?php
                $cntr1 = ($sumvndttl*100)/$sumvndall;
                echo round($cntr1,2)." %";
              ?>
            </td>
            <td></td>
          </tr>   
        </tbody>

      <?php $j++; } ?>

      <tr>
        <td colspan="3" style="text-align: left;"><h6><b>Total</b></h6></td>
        <td></td>
        <td style="text-align: right;">
          <?php
            $prid = $_GET['id']; 

            $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
            $rowto = mysqli_fetch_object($resultmat); 
            $sumtotalvrt = $rowto->totalrate;
            $sumtotalv = $rowto->totalvndr;
          ?>
            <h6><?php echo "<b>Rs. " .number_format($sumtotalvrt,2). "</b>"?></h6>
        </td>
        <td style="text-align: right;"><h6><?php echo "<b>Rs. " .number_format($sumtotalv,2). "</b>" ?></h6></td>
        <td></td>
        <td style="text-align: right;">
          <h6>
            <?php
                $cntr = ($sumtotalv*100)/$_SESSION['ttldc'];
                echo "<b>" .round($cntr,2)." %</b>";
              ?>
          </h6>
        </td>
      </tr>     

                  
                    
      </table>

    

          </fieldset>


          <fieldset>
            <legend><h5><b>Deduction Details</b></h5></legend>
            
            <table class="table table-bordered table-hover" style="border: 3px double black;">
              <?php
                $proid = $_GET['id'];
                $sql_fetchd = mysqli_query($con,"SELECT x.*,z.project_name FROM `prj_bom_deduction` x, `prj_bill_material` z WHERE z.`id` = $proid AND z.`purchase_status` = '1' AND  x.`unique_id` = z.`unique_id` AND x.`status` ='1'");
                $fetchd = mysqli_fetch_object($sql_fetchd);
                $ttldde =$fetchd->site_transport_amount+$fetchd->dept_comision_amount+$fetchd->tds_it_amount+$fetchd->gst_amount+$fetchd->management_exp_amount+$fetchd->security_deposit_amount;
              ?>
              
              <tr style="text-align: center;font-weight: bold;background: lightcoral;">
                <td></td>
                <td><b>Percent</b></td>
                <td><b>Amount</b></td>
                <td><b>CONTRIBUTION</b></td>
                <td><b>CONTRIBUTION IN INV</b></td>
              </tr>
              <tr>
                <td><b>Site Misc Transport Cost</b></td>
                <td><?php if (isset($fetchd->site_transport_percent)) { echo $fetchd->site_transport_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->site_transport_amount)) { $stms = $fetchd->site_transport_amount; echo "Rs. ".$fetchd->site_transport_amount; }else{$stms = '0';} ?></td>
                 
                <td style="text-align: right;" ><?php
                    $cntrs = ($stms*100)/$ttldde;
                    echo round($cntrs,2)." %";
                  ?>
                </td>
                <td></td>
              </tr>
              <tr>
                <td><b>Dept Comission</b></td>
                <td><?php if (isset($fetchd->dept_comision_percent)) { echo $fetchd->dept_comision_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->dept_comision_amount)) { $decm = $fetchd->dept_comision_amount; echo "Rs. ".$fetchd->dept_comision_amount; }else{$decm = '0';} ?></td>
                <td style="text-align: right;" ><?php
                    $cntrd = ($decm*100)/$ttldde;
                    echo round($cntrd,2)." %";
                  ?>
                  </td>
                <td></td>
              </tr>
              <tr>
                <td><b>TDS IT</b></td>
              <td><?php if (isset($fetchd->tds_it_percent)) { echo $fetchd->tds_it_percent." %";} ?></td>
                <td><?php if (isset($fetchd->tds_it_amount)) { $tds = $fetchd->tds_it_amount; echo "Rs. ".$fetchd->tds_it_amount; }else{$tds = '0';} ?></td>
                <td style="text-align: right;" ><?php
                    $cntrt = ($tds*100)/$ttldde;
                    echo round($cntrt,2)." %";
                  ?>
                  </td>
                <td></td>
              </tr>
              <tr>
                <td><b>GST</b></td>
                <td><?php if (isset($fetchd->gst_percent_other)) { echo $fetchd->gst_percent_other." %"; } ?></td>
                <td><?php if (isset($fetchd->gst_amount)) { $gsti = $fetchd->gst_amount; echo "Rs. ".$fetchd->gst_amount; }else{$gsti = '0';} ?></td>
                <td style="text-align: right;" >
                  <?php
                    $cntrg = ($gsti*100)/$ttldde;
                    echo round($cntrg,2)." %";
                  ?>
                  </td>
                  <td></td>
              </tr>
              <tr>
                <td><b>Management Exp</b></td>
                <td><?php if (isset($fetchd->management_exp_percent)) { echo $fetchd->management_exp_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->management_exp_amount)) { $mngexp = $fetchd->management_exp_amount; echo "Rs. ".$fetchd->management_exp_amount; }else{$mngexp = '0';} ?></td>
                <td style="text-align: right;" >
                  <?php
                    $cntrm = ($mngexp*100)/$ttldde;
                    echo round($cntrm,2)." %";
                  ?></td>
                <td></td>
              </tr>
              <tr>
                <td><b>Security Deposit</b></td>
                <td><?php if (isset($fetchd->security_deposit_percent)) { echo $fetchd->security_deposit_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->security_deposit_amount)) { $secdp = $fetchd->security_deposit_amount; echo "Rs. ".$fetchd->security_deposit_amount; }else{$secdp = '0';} ?></td>
                 <td style="text-align: right;"><?php
                    $cntrse = ($secdp*100)/$ttldde;
                    echo round($cntrse,2)." %";
                  ?></td>
                <td></td>
              </tr>
              <tr>
                <td><b>Total</b></td>
                <td></td>
                <td><?php $ttldc = $stms+$decm+$tds+$gsti+$mngexp+$secdp; echo "<b>Rs. ".number_format($ttldc,2) ."</b>"; ?></td>
               
                <td></td>
                 <td style="text-align: right;"><b><?php
                    $cntrse = ($ttldc*100)/$_SESSION['ttldc'];
                    echo round($cntrse,2)." %";
                  ?></b></td>
              </tr>

            </table>
          </fieldset>

          <fieldset>
          <div class="col-lg-12" style="padding: 20px;">
            <?php 
                //$apvID = array("74","16","215"); //Setting Up the user id's who gonna access this.
              $gtid = $_GET['id'];
                $apst = mysqli_query($con,"SELECT * FROM prj_bill_material WHERE id = $gtid ");
                $ftcap = mysqli_fetch_object($apst);

                if($ftcap->first_aprv_status == '0' && $_SESSION['ERP_SESS_ID'] == '16'){ ?>
 

        <form method="post" action="">
                
          <textarea name="msg" id="remrks_gvn" placeholder="Message" style="width: 264px; height: 74px;" class="form-control" autocomplete="off" required=""></textarea><br>

          <input type="hidden" name="vers" value=<?=$cnt_arch+1;?>>

              <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="approve" type="submit">APPROVE</button>
              <button  class="btn btn-warning btn-xs" style="font-weight: bold;"  name="recheck" type="submit">RECHECK PROJECT</button>
              <button  class="btn btn-warning btn-xs" style="font-weight: bold;"  name="recheck_pur" type="submit">RECHECK PURCHASE</button>
              <button  class="btn btn-danger btn-xs" style="font-weight: bold;"  name="rjct" type="submit">REJECT</button>

          </form>

            <?php } ?>

            <?php if($ftcap->second_aprv_status == '0' && $_SESSION['ERP_SESS_ID'] == '1'){ ?>

             <form method="post" action="">
              <input type="hidden" name="vers" value=<?=$cnt_arch+1;?>>  
          <textarea name="msg" id="remrks_gvn" placeholder="Message" style="width: 264px; height: 74px;" class="form-control" autocomplete="off" required=""></textarea><br>
              <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="approve" type="submit">APPROVE</button>
              <button  class="btn btn-warning btn-xs" style="font-weight: bold;"  name="recheck" type="submit">RECHECK PROJECT</button>
              <button  class="btn btn-warning btn-xs" style="font-weight: bold;"  name="recheck_pur" type="submit">RECHECK PURCHASE</button>
              <button  class="btn btn-danger btn-xs" style="font-weight: bold;"  name="rjct" type="submit">REJECT</button>
          </form>

          <?php } ?>

          <!--<?php if(($ftcap->first_aprv_status == '0' || $ftcap->second_aprv_status == '0') && $_SESSION['ERP_SESS_ID'] == '74'){ ?>
          <form method="post" action="">
                
          <textarea name="msg" id="remrks_gvn" placeholder="Message" style="width: 264px; height: 74px;" class="form-control" autocomplete="off" required=""></textarea><br>
              <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="approve" type="submit">APPROVE</button>
              <button  class="btn btn-warning btn-xs" style="font-weight: bold;"  name="rchK" type="submit">RECHECK</button>
              <button  class="btn btn-danger btn-xs" style="font-weight: bold;"  name="rjct" type="submit">REJECT</button>
          </form>
          <?php } ?>-->
          </div>
        </fieldset>
                </div>
            
              </div>
            
        

        </div>
          </div>

        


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
