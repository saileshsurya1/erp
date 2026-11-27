<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
// error_reporting(E_ALL);

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
if (session_id() == "") {
      session_start();
}
// error_reporting(E_ALL);

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
$sessionid = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];
$page = 1;

if ($_POST['page']) {
      if ($_POST['page'] > 1) {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
      } else {
            $start = 0;
      }
} else if (isset($_SESSION['pgNum'])) {
      if ($_POST['start'] == 0) {
            $start = 0;
      } else {
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
      }
} else {
      $start = 0;
}

$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageNam'];
$pg_type = $_POST['pg_type'];
$pcount = $_POST['pcount'];

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['pg_type'] = $pg_type;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);

$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";
$mArray = [];
$page_array = [];


if ($pageName == "lc_entry") {

      $url = "finance/LC_Processing/LC_Entry/pending_lcentrylist.php";
      $menuid = getMenuById($con, $url);

      // History table for LC Entry
      $table           = "fin_lce_aprv";        // history table
      $fieldname       = "lce_id";              // foreign key in history table
      $refcolmn        = "check_status";        // history table status column
      $stage_nm        = "aprvr_stg";           // history table stage column
      $getfield_id     = "aprvr_id";            // history table approver column
      $group_id_nm     = "group_id";            // history table group id column
      $stagenocol      = "aprvr_stg";           // history table stage no column
      $statuscol       = "check_status";        // history table status column
      $main_table_nm   = 'fin_lce';             // main table
      $main_table_stat_nm = 'aprv_status';      // main table status column
      $main_table_stg_nm  = 'stage_no';         // main table stage column
      $tblid           = 'id';                  // main table PK
      $getfield        = "remark";              // history table remark column
      $color           = 'color:green';

      if ($pg_type == 'approve_pending_list') {

            // ===========================================
            // PENDING (approver-based)
            // ===========================================
            if ($total_data > 0) {
                  $statement = mysqli_query($con, $query);
                  $mArray = [];
                  while ($fetch = mysqli_fetch_object($statement)) {
                        $stat           = $fetch->aprv_status;
                        $stage_no       = $fetch->stage_no;
                        $refid          = $fetch->id;
                        $empid          = $fetch->created_by;
                        $deptid         = getdeptid($con, $empid);
                        $project_id     = $fetch->prj_id;
                        $subproj_id     = $fetch->subprj_id;
                        $orgn_id        = $fetch->orgid;
                        $request_amount = $fetch->amnt;

                        $lcr_datefomat  = getdateformat($con);
                        $lcr_dt         = date($lcr_datefomat, strtotime($fetch->created_on));
                        $rate           = number_format($fetch->amnt, 2);
                        $org            = $fetch->orgid;

                        if ($org != '') {
                              $orgn_sql   = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = $org");
                              $fetch_orgn = mysqli_fetch_object($orgn_sql);
                              $organ      = $fetch_orgn->organisation;
                        } else {
                              $organ = "Organisation Not Available";
                        }

                        $status          = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        $where           = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                        $hist_status     = getDbResult($con, $statuscol, $table, $where);
                        $group_id        = getDbResult($con, $group_id_nm, $table, $where);

                        $employeeid      = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
                        $approver_array  = [$employeeid];

                        // Status colouring
                        if ($stat == 1) {
                              $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                              $badgeClass = 'badgeapproved';
                              $bgColor = '#4ee1043d';
                              $fontColor = '#419f0f';
                              $color1 = 'primary';
                        } elseif ($stat == 0 || $stat == 2) {
                              $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                              $badgeClass = 'badgepending';
                              $bgColor = '#fbb10f3d';
                              $fontColor = '#cf8e09';
                              $color1 = '#e8a807';
                        } elseif ($stat == 6) {
                              $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                              $badgeClass = 'badgecancelled';
                              $bgColor = '#f5c0cd';
                              $fontColor = '#ed063ed6';
                              $color1 = 'red';
                        } elseif ($stat == 4) {
                              $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                              $badgeClass = 'badgereview';
                              $bgColor = '#e7e7ff';
                              $fontColor = '#696cff';
                              $color1 = 'blue';
                        } elseif ($stat == 3) {
                              $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                              $badgeClass = 'badgereview';
                              $bgColor = '#ffbe93';
                              $fontColor = '#a74402';
                              $color1 = '#fc5603';
                        } else {
                              $data = '';
                              $badgeClass = 'badgepending';
                              $bgColor = '#fbb10f3d';
                              $fontColor = '#cf8e09';
                              $color1 = '#e8a807';
                        }

                        $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol, $request_amount);

                        $approver_values = array_map(
                              'trim',
                              explode(',', (string)$employeeid)
                        );

                        if (in_array((string)$sessionid, $approver_values, false)) {
                              // Determine if edit button should show
                              if (($fetch->aprv_status == '0' || $fetch->aprv_status == '3') && $fetch->created_by == $sessionid && ($hist_status != '99' && $hist_status != '92')) {
                                    $edit_button = '<a href="lcentry.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>';
                              } else {
                                    $edit_button = '';
                              }
                              $view_button = '<a href="lcentryview.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>';

                              // ============================================
                              // Get Issuing Bank
                              // ============================================
                              $bank_nbfc = '';
                              $account_no = '';

                              $deptmntqry = mysqli_query($con, "SELECT DISTINCT 
                                    x.id AS lc_limit_id,
                                    x.orgid,
                                    x.sanctionID,
                                    x.sanc_id_name,
                                    z.org_id,
                                    z.sanc_id,
                                    z.fin_inst_type,
                                    z.bank_nbfc_id
                                    FROM fin_lclimit x
                                    LEFT JOIN fin_loan_sanction z 
                                    ON (x.sanctionID = z.id AND x.orgid = z.org_id)
                                    WHERE x.orgid = '" . $fetch->orgid . "'
                                    AND x.id = '" . $fetch->issuebank . "'
                                    AND x.status = '1'
                                    AND z.status = '1'
                                    ORDER BY x.id DESC");

                              $bank_row = mysqli_fetch_object($deptmntqry);

                              if ($bank_row) {
                                    if ($bank_row->fin_inst_type == 'NBFC/Others') {
                                          $nbfcqr = mysqli_query($con, "SELECT * FROM fin_nbfc
                                                WHERE id = '" . $bank_row->bank_nbfc_id . "'
                                                AND status = '1'");
                                          $gtnbfc = mysqli_fetch_object($nbfcqr);
                                          if ($gtnbfc) {
                                                $bank_nbfc = $gtnbfc->nbfcname;
                                          }
                                    } elseif ($bank_row->fin_inst_type == 'Bank') {
                                          $bnknameqry = mysqli_query($con, "SELECT * FROM fin_bankname
                                                WHERE id = '" . $bank_row->bank_nbfc_id . "'");
                                          $getbnkname = mysqli_fetch_object($bnknameqry);
                                          if ($getbnkname) {
                                                $bank_nbfc = $getbnkname->bankname;
                                          }
                                    }
                              }

                              // ============================================
                              // Get Account Number
                              // ============================================
                              $lclimit_type = mysqli_query($con, "SELECT *
                                    FROM lclimitentry_type
                                    WHERE limits = '" . $fetch->limits_type . "'
                                    AND fin_lclimit_id = '" . $fetch->issuebank . "'");

                              if ($lclimit_type && mysqli_num_rows($lclimit_type) > 0) {
                                    $row_lclimit_type = mysqli_fetch_object($lclimit_type);
                                    if (!empty($row_lclimit_type->account_no)) {
                                          $account_no = $row_lclimit_type->account_no;
                                    } elseif (!empty($row_lclimit_type->fin_bankacc_id)) {
                                          $bank_account = mysqli_query($con, "SELECT *
                                                FROM fin_bankaccount
                                                WHERE orgid = '" . $fetch->orgid . "'
                                                AND id = '" . $row_lclimit_type->fin_bankacc_id . "'
                                                AND status = '1'
                                                ORDER BY accnm ASC");
                                          $getbnk_acc = mysqli_fetch_object($bank_account);
                                          if ($getbnk_acc) {
                                                $account_no = $getbnk_acc->accntnum;
                                          }
                                    }
                              }

                              $mArray[] = [
                                    'req_no_lcr'    => $fetch->lcrno,
                                    'lcnum'         => $fetch->lcnum,
                                    'amnt'          => $fetch->amnt,
                                    'issudt'        => date('d-m-Y', strtotime($fetch->issudt)),
                                    'lstshipmntdt'  => date('d-m-Y', strtotime($fetch->lstshipmntdt)),
                                    'exprdt'        => $fetch->exprdt,
                                    'cday'          => $fetch->cday,
                                    'issuing_bank'  => $bank_nbfc,
                                    'account_no'    => $account_no,
                                    'party_name'    => ucwords(strtolower($fetch->party_name)),
                                    'fullname'      => $fetch->fullname,
                                    'status'        => '<span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span>',
                                    'data'          => '<font color="' . $color1 . '">' . $data . '</font>',
                                    'parallel_stageremark' => '<font color="#fc032d">' . $parallel_stageremark . '</font>',
                                    'actions'       => $edit_button . $view_button
                              ];
                        }
                  }

                  $total_data = count($mArray);
                  $l = $start + 1;
                  for ($a = $start; $a < min($start + $limit, $total_data); $a++) {
                        $sArray = $mArray[$a];
                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $l . '</td>';
                        $output .= '<td class="text-center">' . $sArray['req_no_lcr'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['lcnum'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['amnt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['issudt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['lstshipmntdt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['exprdt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['cday'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['issuing_bank'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['account_no'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['party_name'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['fullname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['status'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['data'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['parallel_stageremark'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['actions'] . '</td>';
                        $output .= '</tr>';
                        $l++;
                  }
            } else {
                  $output .= '<tr><td class="text-center" colspan="16">No Records Found</td></tr>';
            }
      } else {
            // ===========================================
            // ALL / other tabs
            // ===========================================

            if ($total_data > 0) {
                  $statement = mysqli_query($con, $query);
                  while ($fetch = mysqli_fetch_object($statement)) {
                        $stat     = $fetch->aprv_status;
                        $stage_no = $fetch->stage_no;
                        $refid    = $fetch->id;
                        $empid    = $fetch->created_by;
                        $deptid   = getdeptid($con, $empid);
                        $project_id     = $fetch->prj_id;
                        $subproj_id     = $fetch->subprj_id;
                        $orgn_id        = $fetch->orgid;
                        $request_amount = $fetch->amnt;

                        $lcr_datefomat = getdateformat($con);
                        $lcr_dt = date($lcr_datefomat, strtotime($fetch->created_on));
                        $rate = number_format($fetch->amnt, 2);
                        $org = $fetch->orgid;

                        if ($org != '') {
                              $orgn_sql   = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = $org");
                              $fetch_orgn = mysqli_fetch_object($orgn_sql);
                              $organ      = $fetch_orgn->organisation;
                        } else {
                              $organ = "Organisation Not Available";
                        }

                        $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        $where       = "$fieldname = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                        $hist_status = getDbResult($con, $statuscol, $table, $where);
                        $group_id    = getDbResult($con, $group_id_nm, $table, $where);

                        if ($stat == 1) {
                              $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                              $badgeClass = 'badgeapproved';
                              $bgColor = '#4ee1043d';
                              $fontColor = '#419f0f';
                              $color1 = 'primary';
                        } elseif ($stat == 0 || $stat == 2) {

                              $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                              $badgeClass = 'badgepending';
                              $bgColor = '#fbb10f3d';
                              $fontColor = '#cf8e09';
                              $color1 = '#e8a807';
                        } elseif ($stat == 6) {
                              $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                              $badgeClass = 'badgecancelled';
                              $bgColor = '#f5c0cd';
                              $fontColor = '#ed063ed6';
                              $color1 = 'red';
                        } elseif ($stat == 4) {
                              $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                              $badgeClass = 'badgereview';
                              $bgColor = '#e7e7ff';
                              $fontColor = '#696cff';
                              $color1 = 'blue';
                        } elseif ($stat == 3) {
                              $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                              $badgeClass = 'badgereview';
                              $bgColor = '#ffbe93';
                              $fontColor = '#a74402';
                              $color1 = '#fc5603';
                        } else {
                              $data = '';
                              $badgeClass = 'badgepending';
                              $bgColor = '#fbb10f3d';
                              $fontColor = '#cf8e09';
                              $color1 = '#e8a807';
                        }

                        $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol, $request_amount);

                        $edit_button = (($fetch->aprv_status == '0' || $fetch->aprv_status == '3') && $fetch->created_by == $sessionid && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91'))
                              ? '<a href="lcentry.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>'
                              : '';
                        $view_button = '<a href="lcentryview.php?id=' . $fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>';

                        // ============================================
                        // Get Issuing Bank
                        // ============================================
                        $bank_nbfc = '';
                        $account_no = '';

                        $deptmntqry = mysqli_query($con, "SELECT DISTINCT 
                              x.id AS lc_limit_id,
                              x.orgid,
                              x.sanctionID,
                              x.sanc_id_name,
                              z.org_id,
                              z.sanc_id,
                              z.fin_inst_type,
                              z.bank_nbfc_id
                              FROM fin_lclimit x
                              LEFT JOIN fin_loan_sanction z 
                              ON (x.sanctionID = z.id AND x.orgid = z.org_id)
                              WHERE x.orgid = '" . $fetch->orgid . "'
                              AND x.id = '" . $fetch->issuebank . "'
                              AND x.status = '1'
                              AND z.status = '1'
                              ORDER BY x.id DESC");

                        $bank_row = mysqli_fetch_object($deptmntqry);

                        if ($bank_row) {
                              if ($bank_row->fin_inst_type == 'NBFC/Others') {
                                    $nbfcqr = mysqli_query($con, "SELECT * FROM fin_nbfc
                                          WHERE id = '" . $bank_row->bank_nbfc_id . "'
                                          AND status = '1'");
                                    $gtnbfc = mysqli_fetch_object($nbfcqr);
                                    if ($gtnbfc) {
                                          $bank_nbfc = $gtnbfc->nbfcname;
                                    }
                              } elseif ($bank_row->fin_inst_type == 'Bank') {
                                    $bnknameqry = mysqli_query($con, "SELECT * FROM fin_bankname
                                          WHERE id = '" . $bank_row->bank_nbfc_id . "'");
                                    $getbnkname = mysqli_fetch_object($bnknameqry);
                                    if ($getbnkname) {
                                          $bank_nbfc = $getbnkname->bankname;
                                    }
                              }
                        }

                        // ============================================
                        // Get Account Number
                        // ============================================
                        $lclimit_type = mysqli_query($con, "SELECT *
                              FROM lclimitentry_type
                              WHERE limits = '" . $fetch->limits_type . "'
                              AND fin_lclimit_id = '" . $fetch->issuebank . "'");

                        if ($lclimit_type && mysqli_num_rows($lclimit_type) > 0) {
                              $row_lclimit_type = mysqli_fetch_object($lclimit_type);
                              if (!empty($row_lclimit_type->account_no)) {
                                    $account_no = $row_lclimit_type->account_no;
                              } elseif (!empty($row_lclimit_type->fin_bankacc_id)) {
                                    $bank_account = mysqli_query($con, "SELECT *
                                          FROM fin_bankaccount
                                          WHERE orgid = '" . $fetch->orgid . "'
                                          AND id = '" . $row_lclimit_type->fin_bankacc_id . "'
                                          AND status = '1'
                                          ORDER BY accnm ASC");
                                    $getbnk_acc = mysqli_fetch_object($bank_account);
                                    if ($getbnk_acc) {
                                          $account_no = $getbnk_acc->accntnum;
                                    }
                              }
                        }

                        $mArray[] = [
                              'req_no_lcr'    => $fetch->lcrno,
                              'lcnum'         => $fetch->lcnum,
                              'amnt'          => $fetch->amnt,
                              'issudt'        => date('d-m-Y', strtotime($fetch->issudt)),
                              'lstshipmntdt'  => date('d-m-Y', strtotime($fetch->lstshipmntdt)),
                              'exprdt'        => $fetch->exprdt,
                              'cday'          => $fetch->cday,
                              'issuing_bank'  => $bank_nbfc,
                              'account_no'    => $account_no,
                              'party_name'    => ucwords(strtolower($fetch->party_name)),
                              'fullname'      => $fetch->fullname,
                              'status'        => '<span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span>',
                              'data'          => '<font color="' . $color1 . '">' . $data . '</font>',
                              'parallel_stageremark' => '<font color="#fc032d">' . $parallel_stageremark . '</font>',
                              'actions'       => $edit_button . $view_button
                        ];
                  }

                  $total_data = count($mArray);
                  $l = $start + 1;
                  for ($a = $start; $a < min($start + $limit, $total_data); $a++) {
                        $sArray = $mArray[$a];
                        $output .= '<tr>';
                        $output .= '<td class="text-center">' . $l . '</td>';
                        $output .= '<td class="text-center">' . $sArray['req_no_lcr'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['lcnum'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['amnt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['issudt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['lstshipmntdt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['exprdt'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['cday'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['issuing_bank'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['account_no'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['party_name'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['fullname'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['status'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['data'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['parallel_stageremark'] . '</td>';
                        $output .= '<td class="text-center">' . $sArray['actions'] . '</td>';
                        $output .= '</tr>';
                        $l++;
                  }
            } else {
                  $output .= '<tr><td class="text-center" colspan="16">No Records Found</td></tr>';
            }
      }
}

// ===========================================
// Pagination
// ===========================================
if ($pg_type == 'approve_pending_list') {
      $total_data = count($mArray);
}

$show_start = ($total_data > 0) ? ($start + 1) : 0;
$show_end = min($start + $limit, $total_data);

$string = "Showing " . $show_start . " to " . $show_end .
      " of " . $total_data . " entries";

$output1 .= '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($total_data / $limit);
$sr_flink = $sa_llink = $previous_link = $next_link = $page_link = '';
$range = 2;

if ($total_links > ($range * 2)) {
      if ($page < $range + 1) {
            for ($count = 1; $count <= ($range * 2); $count++) {
                  $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
      } else {
            $end_limit = $total_links - $range;
            if ($page > $end_limit) {
                  $page_array[] = 1;
                  $page_array[] = '...';
                  for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
                        $page_array[] = $count;
                  }
            } else {
                  $page_array[] = 1;
                  $page_array[] = '...';
                  for ($count = $page - $range; $count <= $page + $range; $count++) {
                        $page_array[] = $count;
                  }
                  $page_array[] = '...';
                  $page_array[] = $total_links;
            }
      }
} else {
      for ($count = 1; $count <= $total_links; $count++) {
            $page_array[] = $count;
      }
}

for ($count = 0; $count < count((array)$page_array); $count++) {
      if ($page == $page_array[$count]) {
            $page_link .= '<li class="page-item active"><a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a></li>';
            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                  $sr_flink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1)">First</a></li>';
                  $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                  $sr_flink = '<li class="page-item disabled"><a class="page-link" href="#">First</a></li>';
                  $previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
            }
            $next_id = $page_array[$count] + 1;
            if ($next_id > $total_links) {

                  $next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';

                  $sa_llink = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
            } else {

                  $next_link = '<li class="page-item">
            <a class="page-link" href="javascript:void(0)"
            data-page_number="' . $next_id . '"
            onClick="navPage(' . $next_id . ')">Next</a>
            </li>';

                  $sa_llink = '<li class="page-item">
            <a class="page-link" href="javascript:void(0)"
            data-page_number="' . $total_links . '"
            onClick="navPage(' . $total_links . ')">Last</a>
            </li>';
            }
      } else {
            if ($page_array[$count] == '...') {
                  $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
            } else {
                  $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
                  $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
      }
}

$output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
$output1 .= '</ul></nav></div></div>';

$response["tbl"] = $output;
$response["testOuput"] = count((array)$mArray);
$response["pgHtml"] = ($pageName == " ") ? '' : $output1;


echo json_encode($response);
exit;
