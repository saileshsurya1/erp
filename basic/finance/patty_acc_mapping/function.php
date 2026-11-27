<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');

function getLatestApprovedStatus($con, $patty_id) {
  $sql = mysqli_query( $con, "SELECT stage_remark FROM fin_patty_cash_approval WHERE patty_id = '$patty_id' AND appr_status = 1 AND stage_no = 11 ORDER BY id DESC LIMIT 1");
  if ($sql && mysqli_num_rows($sql) > 0) {
      $row = mysqli_fetch_object($sql);
      return $row->stage_remark;   
  }
  return null;
}


function getApprovedHistory($con, $patty_id){
    $sql = mysqli_query( $con,  "SELECT *, old_acc_operator_name, old_maxtransit_limit,old_created_by, old_created_on, old_approve_by FROM fin_patty_cash_edit_history WHERE patty_id = '$patty_id' AND old_appr_status = 1  ORDER BY id DESC LIMIT 1");
    return ($sql && mysqli_num_rows($sql) > 0) ? mysqli_fetch_object($sql) : null;
}

?>