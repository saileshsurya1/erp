
<?php
require_once('../../../config.php');
require_once('../../../auth.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$lc_entry_arr = array();
$i = 0;

$first_approver = array('43'); //samarendra (1st)
$second_approver = array('584'); //prabodh (2nd)

$first_do_cancel = array('20'); //rohit (1st)
$second_cancel_approve = array('1'); //k.k (1st)

$where_apprv_pending = $where_cancel_pending = '';

//for entry pending approvers
if (in_array($sessionid, $first_approver) || in_array($sessionid, $second_approver)) {
  if (in_array($sessionid, $first_approver)) {
    $where_apprv_pending .= "AND x.aprv_status='0'";
  }

  if (in_array($sessionid, $second_approver)) {
    $where_apprv_pending .= "AND x.aprv_status='1'";
  }
}

//for cancel pending approvers
if (in_array($sessionid, $first_do_cancel) || in_array($sessionid, $second_cancel_approve)) {
  if (in_array($sessionid, $first_do_cancel)) {
    $where_cancel_pending .= "AND x.aprv_status!=('7'|| '0')";
  }

  if (in_array($sessionid, $second_cancel_approve)) {
    $where_cancel_pending .= "AND x.aprv_status='7'";
  }
}

if ($_POST['tab_type'] == 'all_list') {

  $result = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` 
                              FROM `fin_lce` x
                              LEFT JOIN `fin_lcr` a ON  x.`lcrreqnum`=a.`id`
                              LEFT JOIN `prj_supplier` z ON x.`partyid`=z.`id`
                              LEFT JOIN `prj_organisation` y ON  x.`orgid`=y.`id`
                              LEFT JOIN `mstr_emp` c ON x.`created_by`= c.`id`
                              ORDER BY x.`id` DESC");
}

if ($_POST['tab_type'] == 'approve_pending_list') {
  $result = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` 
                              FROM `fin_lce` x
                              LEFT JOIN `fin_lcr` a ON  x.`lcrreqnum`=a.`id`
                              LEFT JOIN `prj_supplier` z ON x.`partyid`=z.`id`
                              LEFT JOIN `prj_organisation` y ON  x.`orgid`=y.`id`
                              LEFT JOIN `mstr_emp` c ON x.`created_by`= c.`id`
                              WHERE x.`status`='1' " . $where_apprv_pending . "  ORDER BY x.`id` DESC");
}

if ($_POST['tab_type'] == 'cancel_pending_list') {
  $result = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` 
                              FROM `fin_lce` x
                              LEFT JOIN `fin_lcr` a ON  x.`lcrreqnum`=a.`id`
                              LEFT JOIN `prj_supplier` z ON x.`partyid`=z.`id`
                              LEFT JOIN `prj_organisation` y ON  x.`orgid`=y.`id`
                              LEFT JOIN `mstr_emp` c ON x.`created_by`= c.`id`
                              WHERE x.`status`='1' " . $where_cancel_pending . "  ORDER BY x.`id` DESC");
}

if ($_POST['tab_type'] == 'recheck_list') {
  $result = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` 
                              FROM `fin_lce` x
                              LEFT JOIN `fin_lcr` a ON  x.`lcrreqnum`=a.`id`
                              LEFT JOIN `prj_supplier` z ON x.`partyid`=z.`id`
                              LEFT JOIN `prj_organisation` y ON  x.`orgid`=y.`id`
                              LEFT JOIN `mstr_emp` c ON x.`created_by`= c.`id`
                              WHERE  x.`status`='1' AND x.`created_by`='" . $sessionid . "' AND (x.`aprv_status`='3' OR x.`aprv_status`='4') ORDER BY x.`id` DESC");
}

if ($_POST['tab_type'] == 'live_list') {
  $result = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` 
                              FROM `fin_lce` x
                              LEFT JOIN `fin_lcr` a ON  x.`lcrreqnum`=a.`id`
                              LEFT JOIN `prj_supplier` z ON x.`partyid`=z.`id`
                              LEFT JOIN `prj_organisation` y ON  x.`orgid`=y.`id`
                              LEFT JOIN `mstr_emp` c ON x.`created_by`= c.`id`
                              WHERE x.`status`='1' AND x.`aprv_status`='2' ORDER BY x.`id` DESC");
}

if ($_POST['tab_type'] == 'expire_list') {
  $result = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` 
                              FROM `fin_lce` x
                              LEFT JOIN `fin_lcr` a ON  x.`lcrreqnum`=a.`id`
                              LEFT JOIN `prj_supplier` z ON x.`partyid`=z.`id`
                              LEFT JOIN `prj_organisation` y ON  x.`orgid`=y.`id`
                              LEFT JOIN `mstr_emp` c ON x.`created_by`= c.`id`
                              WHERE  x.`status`='1' AND x.`exprdt`<='" . date("Y-m-d") . "'  ORDER BY x.`id` DESC");
}

if ($_POST['tab_type'] == 'cancel_list') {
  $result = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` 
                              FROM `fin_lce` x
                              LEFT JOIN `fin_lcr` a ON  x.`lcrreqnum`=a.`id`
                              LEFT JOIN `prj_supplier` z ON x.`partyid`=z.`id`
                              LEFT JOIN `prj_organisation` y ON  x.`orgid`=y.`id`
                              LEFT JOIN `mstr_emp` c ON x.`created_by`= c.`id`
                              WHERE x.`status`='2' AND x.`aprv_status`='8' ORDER BY x.`id` DESC");
}

if ($_POST['tab_type'] == 'completed_list') {
  $result = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` 
                              FROM `fin_lce` x
                              LEFT JOIN `fin_lcr` a ON  x.`lcrreqnum`=a.`id`
                              LEFT JOIN `prj_supplier` z ON x.`partyid`=z.`id`
                              LEFT JOIN `prj_organisation` y ON  x.`orgid`=y.`id`
                              LEFT JOIN `mstr_emp` c ON x.`created_by`= c.`id`
                              WHERE x.`status`='0'  ORDER BY x.`id` DESC");
}

if ($_POST['tab_type'] == 'reject_list') {
  $result = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` 
                              FROM `fin_lce` x
                              LEFT JOIN `fin_lcr` a ON  x.`lcrreqnum`=a.`id`
                              LEFT JOIN `prj_supplier` z ON x.`partyid`=z.`id`
                              LEFT JOIN `prj_organisation` y ON  x.`orgid`=y.`id`
                              LEFT JOIN `mstr_emp` c ON x.`created_by`= c.`id`
                              WHERE x.`status`='1' AND x.`aprv_status` IN ('5','6') ORDER BY x.`id` DESC");
}

if ($result->num_rows > 0) {
  while ($fetch = mysqli_fetch_object($result)) {
    $i++;

    if ($fetch->aprv_status == '0') {
      $status = 'Raised';
      $color = 'color:brown';
    }

    if ($fetch->aprv_status == '1') {
      $status = '1st Stage Approved';
      $color = 'color:blue';
    }

    if ($fetch->aprv_status == '2') {
      $status = '2nd Stage Approved';
      $color = 'color:#07cb1e';
    }

    if ($fetch->aprv_status == '3') {
      $status = '1st Stage Recheck';
      $color = 'color:green';
    }

    if ($fetch->aprv_status == '4') {
      $status = '2nd Stage Recheck';
      $color = 'color:#ff8100';
    }

    if ($fetch->aprv_status == '5') {
      $status = '1st Stage Rejected';
      $color = 'color:#ff8100';
    }

    if ($fetch->aprv_status == '6') {
      $status = '2nd Stage Rejected';
      $color = 'color:#ff8100';
    }

    if ($fetch->aprv_status == '7') {
      $status = 'Raise to Cancel LC';
      $color = 'color:#ff005e';
    }

    if ($fetch->aprv_status == '8') {
      $status = '2nd Stage Cancelled';
      $color = 'color:#ff005e';
    }

    if ($fetch->status == '0') {
      $showstatus = 'Closed';
      $colorstatus = 'color:red';
    } else {
      $showstatus = '';
      $colorstatus = '';
    }

    $deptmntqry = mysqli_query($con, "SELECT DISTINCT x.id AS lc_limit_id, x.`orgid`, x.sanctionID, x.sanc_id_name, z.`org_id`, z.sanc_id, z.fin_inst_type, z.bank_nbfc_id 
    FROM `fin_lclimit` x
    LEFT JOIN `fin_loan_sanction` z ON (x.sanctionID=z.id AND x.orgid=z.org_id)
    WHERE x.`orgid`='" . $fetch->orgid . "' AND x.`id`='" . $fetch->issuebank . "' AND x.`status`='1' AND z.`status`='1' ORDER BY x.`id` DESC");
    $data = mysqli_fetch_object($deptmntqry);

    if ($data->fin_inst_type == 'NBFC/Others') {
      $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=" . $data->bank_nbfc_id . " AND `status`='1'");
      $gtnbfc = mysqli_fetch_object($nbfcqr);

      $bank_nbfc = $gtnbfc->nbfcname;
      $bank_nbfc_id = $gtnbfc->id;
    }

    if ($data->fin_inst_type == 'Bank') {
      $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $data->bank_nbfc_id);
      $getbnkname = mysqli_fetch_object($bnknameqry);

      $bank_nbfc = $getbnkname->bankname;
      $bank_nbfc_id = $getbnkname->id;
    }

    //get account no.
    $lclimit_type = mysqli_query($con, "SELECT * FROM `lclimitentry_type`  WHERE `limits`='" . $fetch->limits_type . "' AND `fin_lclimit_id`='" . $fetch->issuebank . "' ");
    if ($lclimit_type->num_rows > 0) {
      $row_lclimit_type = mysqli_fetch_object($lclimit_type);
      // echo "<pre>";print_r($row_lclimit_type );

      if ($row_lclimit_type->account_no != '') {
        $account_no = $row_lclimit_type->account_no;
      } else {
        $bank_account = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE orgid='" . $fetch->orgid . "' AND id='" . $row_lclimit_type->fin_bankacc_id . "' AND `status`='1' ORDER BY `accnm` ASC");
        $getbnk_acc = mysqli_fetch_object($bank_account);
        $account_name = $getbnk_acc->accnm;
        $account_no = $getbnk_acc->accntnum;

        //echo "(".$account_name.")";
      }
    }

    if (($fetch->created_by) == $sessionid) {
      $edit_html = (($fetch->aprv_status == '0') || ($fetch->aprv_status == '3') || ($fetch->aprv_status == '4')) ? '<a href="lcentry.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';
    } else {
      $edit_html = '';
    }

    $amend_html = (($fetch->created_by) == $sessionid && ($fetch->aprv_status == '2')) ? '<a href="lcentryview.php?id=' . $fetch->id . '&amend=1" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Amend</b></a>' : '';

    if ($fetch->status == '1' && $fetch->aprv_status != '0' && $_POST['tab_type'] == 'cancel_pending_list') {
      $cancel_html = ((in_array($_SESSION['ERP_SESS_ID'], $first_do_cancel) && $fetch->aprv_status != '7') || (in_array($_SESSION['ERP_SESS_ID'], $second_cancel_approve) && $fetch->aprv_status == '7')) ? '<a href="lcentryview.php?id=' . $fetch->id . '&cancel=1" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Cancel</b></a>' : '';
    } else {
      $cancel_html = '';
    }


    $lc_entry_arr[] = array(
      "cont_num" => $i,
      "lc_req_no" => $fetch->lcrno,
      "lcnum" => $fetch->lcnum,
      "amount" => $fetch->amnt,
      "issudt" => $fetch->issudt,
      "lstshipmntdt" => $fetch->lstshipmntdt,
      "exprdt" => $fetch->exprdt,
      "cday" => $fetch->cday,
      "bank_or_nbfc" => $bank_nbfc,
      "account_no" => $account_no,
      "supplier_name" => $fetch->supplier_name,
      "fullname" => $fetch->fullname,
      "status" => '<span style=' . $color . '><b>' . $status . '</b><br><b style=' . $colorstatus . '>' . $showstatus . '</b></span>',
      "action_html" => '<a href="lcentryview.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>' . $edit_html . $amend_html,
    );
  }
}

echo json_encode($lc_entry_arr);

?>





