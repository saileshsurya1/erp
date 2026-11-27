<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php

  $aprvl_matrix_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Assignment'");
  $aprvl_matrix_data = mysqli_fetch_object($aprvl_matrix_qry);
  $apprver_id = $_POST['apprver_id'];
  $aset_no = $_POST['aset_no'];
  $stage = $_POST['stage'];

  $aset_stock_agnmnt_id_qry= mysqli_query($con,"SELECT id FROM `aset_stock_assaignment` WHERE `asset_no`='$aset_no'");
  $aset_stock_agnmnt_id = mysqli_fetch_object($aset_stock_agnmnt_id_qry);

  $msg = '';

//   UPDATE `aset_stock_assaignment` SET `apprver_id` = '84', `status` = '4' WHERE `aset_stock_assaignment`.`id` = 288;

  if ($aprvl_matrix_data->frstgemp == $apprver_id && $stage==1) {
    $aset_stock_asgnment_qry = mysqli_query($con,"UPDATE `aset_stock_assaignment` SET `apprver_id`='$apprver_id', `status`='0' WHERE `id`='$aset_stock_agnmnt_id->id'");
  }elseif($stage == 2 && $aprvl_matrix_data->frstgemp != $apprver_id)
  {
    $aset_stock_asgnment_qry = mysqli_query($con,"UPDATE `aset_stock_assaignment` SET `apprver_id`='$apprver_id', `status`='0' WHERE `id`='$aset_stock_agnmnt_id->id'");
  }
  
  if ($aset_stock_asgnment_qry) {
    $msg = 'Success';
    $data['msg']=$msg;
    echo json_encode($data);
    // echo $msg;
  }
?>