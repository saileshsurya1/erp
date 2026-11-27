<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../workflownotif.php'); ?>
<?php

  $aprvl_matrix_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Assignment'");
  $aprvl_matrix_data = mysqli_fetch_object($aprvl_matrix_qry);
  $apprver_id = $_POST['apprver_id'];
  $aset_no = $_POST['aset_no'];
  $stage = $_POST['stage'];

  $aset_stock_agnmnt_id_qry= mysqli_query($con,"SELECT id,assaign_to FROM `aset_stock_assaignment` WHERE `asset_no`='$aset_no' ORDER BY apprve_date DESC LIMIT 1");
  $aset_stock_agnmnt_id = mysqli_fetch_object($aset_stock_agnmnt_id_qry);

  $asg_to_name_qry = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$aset_stock_agnmnt_id->assaign_to'");
  $asg_to_name = mysqli_fetch_object($asg_to_name_qry);

// This is for notification send to the dept head who assigned it
  $approver_id_qry = "SELECT x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND   y.id='$aset_stock_agnmnt_id->assaign_to' UNION (SELECT x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND  y.id='$aset_stock_agnmnt_id->assaign_to')";
  $aprver_row = mysqli_query($con,$approver_id_qry);
  $aprver_notif_send_id = mysqli_fetch_object($aprver_row);

  $msg = '';
  $created_on = date('Y-m-d H:i:s');
//   UPDATE `aset_stock_assaignment` SET `apprver_id` = '84', `status` = '4' WHERE `aset_stock_assaignment`.`id` = 288;

  if ($aprvl_matrix_data->frstgemp == $apprver_id && $stage==1) {
    $aset_stock_asgnment_qry = mysqli_query($con,"UPDATE `aset_stock_assaignment` SET `apprver_id`='$apprver_id', `status`='1' WHERE `id`='$aset_stock_agnmnt_id->id'");
    // $aset_stock_asgnment_qry = mysqli_query($con,"UPDATE `aset_stock_assaignment` SET `apprver_id`='$apprver_id', `status`='4',`created_on`='$created_on' WHERE `id`='$aset_stock_agnmnt_id->id'");
    // echo "UPDATE `aset_stock_assaignment` SET `apprver_id`='$apprver_id', `status`='4','created_on'='$created_on' WHERE `id`='$aset_stock_agnmnt_id->id'";
    // Notification send code
            
        $created_by = $_SESSION['ERP_SESS_ID'];
        $req_no = $aset_no;
        $amount = "";
        $apprv_id = '55';
        $created_id = $created_by;
        $msg_notif = "In Stock assignment with asset no- ".$aset_no." is approved by ".$_SESSION['ERP_SESS_FULLNAME'];
        // $msg_notif = "In Stock assignment with asset no- ".$aset_no." is waiting for 2nd stage approval.";
        $last_id = mysqli_insert_id($con);
        // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
        $page_url = "asset/asset_panel/aset_stock_assaign_detail.php?aset_no=".$aset_no;
        // if( $_SESSION['stgaprvl'] == $_GET['stgaprvl'] && isset($_SESSION['stgaprvl'])){
        //   set_msg("Don't refresh page.Please go back.",'danger');
        // }else{
        //   $_SESSION['stgaprvl'] = $_GET['stgaprvl'];
          sendWfnotification($con,$msg_notif,$last_id,"Asset stock assignment ",$req_no,$amount,$apprv_id,$page_url,$created_id);
          // set_msg('The Tech Bidding Has Been Approved.','success');
        // }
        // Notification send code

  }

  // Previously used for 2nd stage approval

  // elseif($stage == 2)
  // {
  //   $aset_stock_asgnment_qry = mysqli_query($con,"UPDATE `aset_stock_assaignment` SET `apprver_id`='$apprver_id', `status`='1',`created_on`='$created_on' WHERE `id`='$aset_stock_agnmnt_id->id'");

  //         // Notification send code
            
  //       $created_by = $_SESSION['ERP_SESS_ID'];
  //       $req_no = $aset_no;
  //       $amount = "";
  //       $apprv_id = $aprver_notif_send_id->dept_head ;
  //       $created_id = $created_by;
  //       $msg_notif = "Asset with asset no- ".$aset_no." is assigned to ".$asg_to_name->fullname." successfully.";
  //       $last_id = mysqli_insert_id($con);
  //       // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
  //        $page_url = "asset/asset_panel/aset_stock_assaign_detail.php?aset_no=".$aset_no;
  //       // if( $_SESSION['stgaprvl'] == $_GET['stgaprvl'] && isset($_SESSION['stgaprvl'])){
  //       //   set_msg("Don't refresh page.Please go back.",'danger');
  //       // }else{
  //         // $_SESSION['stgaprvl'] = $_GET['stgaprvl'];
  //         sendWfnotification($con,$msg_notif,$last_id,"Asset stock assignment",$req_no,$amount,$apprv_id,$page_url,$created_id);
  //         // set_msg('The Tech Bidding Has Been Approved.','success');
  //       // }
  //       // Notification send code
  // }
  if ($aset_stock_asgnment_qry) {
    $msg = 'Success';
    // echo $msg;
    $data["msg"] = $msg;
    echo json_encode($data);
  }
?>