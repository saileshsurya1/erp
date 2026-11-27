<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Kolkata");
include_once('function.php');


$id = $_GET['id'];
$show_update = isset($_GET['show_update']) && $_GET['show_update'] == 1;

$pg_type = isset($_GET['pg_type']) ? $_GET['pg_type'] : '';

// =================================================
$result = mysqli_query($con, "SELECT x.*,
                                                x.id AS patty_id,
                                                o.organisation,
                                                p.pname,
                                                sp.spname
                                                
                                            FROM fin_patty_cash AS x
                                            LEFT JOIN prj_organisation AS o 
                                                ON x.org_id = o.id
                                            LEFT JOIN prj_project AS p 
                                                ON x.prj_id = p.id
                                            LEFT JOIN prj_subproject AS sp 
                                                ON x.subprj_id = sp.id
                                            
                                            WHERE x.id = '$id'");


$fetch = mysqli_fetch_object($result);

$acc_name      = !empty($fetch->acc_name) ? $fetch->acc_name : '';
$created_on    = ($fetch->created_on && $fetch->created_on != '0000-00-00') ? date('Y-m-d H:i:s', strtotime($fetch->created_on)) : '';
$acc_number    = !empty($fetch->acc_number) ? $fetch->acc_number : '';
$bank_branch   = !empty($fetch->bank_branch) ? $fetch->bank_branch : '';
$organisation  = !empty($fetch->organisation) ? $fetch->organisation : '';
$pname         = !empty($fetch->pname) ? $fetch->pname : '';
$spname        = !empty($fetch->spname) ? $fetch->spname : '';
$attachment    = !empty($fetch->attchment) ? $fetch->attchment : '';
$remark        = !empty($fetch->remark) ? $fetch->remark : '';
$unique_id     = $fetch->unique_id ?: 'NA';
$active_status = ($fetch->active_status == '1') ? 'Active' : 'Deactive';

if ($fetch->acc_type == 1) {
  $acc_type = 'Bank';
} elseif ($fetch->acc_type == 2) {
  $acc_type = 'Working Capital';
} else {
  $acc_type = 'NA';
}

$hist = null;   //  FIX 1f
if ($fetch->patty_appr_status == 6) {
  $hist = getApprovedHistory($con, $fetch->patty_id);
}
//==============hocp==================
$operatorIds = ($hist && !empty($hist->old_acc_operator_name))? $hist->old_acc_operator_name: $fetch->acc_operator_name;
$acc_operator_names = [];
foreach (explode(',', $operatorIds) as $empId) {
    $empId = trim($empId);
    if (!empty($empId)) {
        $empName = getAllemployeedetails($con, $empId);
        if ($empName) {
          $acc_operator_names[] = $empName;
        }
    }
}

// Numbering format
$acc_operator_name = '';
foreach ($acc_operator_names as $key => $name) {
    $acc_operator_name .= ($key + 1) . '. ' . $name . '<br>';
}
//==============acount opertor ==========================
$operIds = ($hist && !empty($hist->old_oper_nm))  ? $hist->old_oper_nm : $fetch->oper_nm;                                                                                    
$oper_nm_list = [];
foreach (explode(',', $operIds) as $empId) {
    $empId = trim($empId);
    if (!empty($empId)) {
        $empName = getAllemployeedetails($con, $empId);
        if ($empName) {
            $oper_nm_list[] = $empName;
        }
    }
}
// Numbering format
$oper_nm_display = '';
foreach ($oper_nm_list as $key => $name) {
    $oper_nm_display .= ($key + 1) . '. ' . $name . '<br>';
}
//=========================================================

// $acc_operator_name = ($hist && !empty($hist->old_acc_operator_name)) ? getAllemployeedetails($con, $hist->old_acc_operator_name) : getAllemployeedetails($con, $fetch->acc_operator_name);
$maxtransit_limit = ($hist && !empty($hist->old_maxtransit_limit)) ? $hist->old_maxtransit_limit : $fetch->maxtransit_limit;
$createdby = ($hist && !empty($hist->old_created_by)) ? getAllemployeedetails($con, $hist->old_created_by) : getAllemployeedetails($con, $fetch->created_by);
$created_on = ($hist && !empty($hist->old_created_on)) ? date('d-m-Y H:i:s', strtotime($hist->old_created_on)) : date('d-m-Y H:i:s', strtotime($fetch->created_on));
$remark = ($hist && !empty($hist->old_remark)) ? $hist->old_remark : $fetch->remark;

$edit_version_count = (int) $fetch->edit_version;
$isRejected = ($fetch->patty_appr_status == 6);

// Status color config
$statusConfig = [
  '1' => [
    'style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr:#419f0f;--width100',
    'stage' => 'color:#419f0f',
    'label' => 'Approved'
  ],
  '6' => [
    'style' => '--bg-clr:#f5c0cd;--font-clr-white-rglr:#ed063ed6;',
    'stage' => 'color:#ed063ed6',
    'label' => 'Rejected'
  ]
];
?>

<title>Petty Cash Account Deatils</title>: Suryam Group</title>
<style>
  .table td {
    background-color: #fff;
    vertical-align: middle;
  }

  .form-group {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    border-radius: 4px;

  }

  .aligned-form .row {
    display: flex;
    flex-wrap: wrap;
  }

  .aligned-form .col-md-3,
  .aligned-form .col-md-6 {
    display: flex;
  }

  .heading {
    color: green;
    text-align: center;
    font-size: 15px;
    font-weight: bold;
  }

  .section-headingview {
    background: linear-gradient(90deg, #efefef 0%, #dcdcdc 100%);
    padding: 12px 18px;
    border-bottom: 2px solid #c0c0c0;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
  }
  .unique{
    color:blue;
    font-weight: bold;
    margin-left: 5px;
  }

  .section-headingview h4 {
    font-weight: 700;
    color: #333;
    letter-spacing: 0.3px;
    margin: 0;
    display: flex;
    align-items: center;
  }

  .section-headingview h4 i {
    color: #6c757d;
    margin-right: 8px;
  }

  .header-content {
    flex-grow: 1;
    text-align: center;
  }

  .header-content h4,
  .header-content h5 {
    margin: 0;
    line-height: 1.2;
  }

  .s-value {
    color: #555;
    margin-left: 5px;
  }

  .scrollable-table {
    max-height: 400px;
    overflow-y: auto;
    display: block;
  }

  .scrollable-table thead,
  .scrollable-table tbody tr {
    display: table;
    width: 100%;
    table-layout: fixed;
  }

  .scrollable-table thead {
    width: calc(100% - 1em);
  }


  .status-rect {
    background: var(--bg-clr);
    color: var(--font-clr-white-rglr);
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 600;
    display: inline-block;
    text-align: center;
  }
</style>
<!-- <link rel="stylesheet" type="text/css" href="patty.css"> -->

<div id="page-wrapper">
  <form name="form" id="formsubmit" method="post" action="" class="forms-sample" enctype="multipart/form-data"
    onsubmit="return validateForm()">
    <section class="top-sec">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div
            class="alert-success p-1 fw-bolder position-relative rounded d-flex align-items-center justify-content-center">
            <div class="list_icon d-flex align-items-center" style="visibility: hidden; flex: 0 0 auto;">
              <a><i class="fa-duotone fa-square-left fa-2x"></i></a>
            </div>
            <div class="header-content text-center flex-grow-1 p-2">
              <h4 class="mb-1 fw-bolder">Petty Cash Account Details</h4>
            </div>
            <div class="list_icon d-flex align-items-center" style="flex: 0 0 auto;">
              <?php
              $id = $_GET['id'];
              ?>
              <div class="" id="down_sec">
                <a href="patty_view_pdf.php?id=<?php echo htmlspecialchars($id); ?>&pg_type=<?php echo urlencode($pg_type); ?> ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download Patty Cash Account PDF" target="_blank" style="margin-right: 10px;"
                  aria-label="Download Patty Cash Account PDF">
                  <i class="fa-solid fa-file-pdf fa-xl" style="color: #c12f2f;"></i>
                </a>
                <a href="patty_view_excel.php?id=<?php echo htmlspecialchars($id); ?>&pg_type=<?php echo urlencode($pg_type); ?> ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download Patty Cash Account Excel" target="_blank" style="margin-right: 10px;"
                  aria-label="Download Patty Cash Account Excel">
                  <i class="fa-solid fa-file-excel fa-xl" style="color: #1d6f42;"></i>
                </a>
              </div>
              <a href="#" onclick="location.href = document.referrer; return false;"
                aria-label="Go back to previous page">
                <i class="fa-duotone fa-square-left fa-2x"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

          <!-- ================= BASIC DETAILS PANEL ================= -->
          <div class="panel">
            <div class="panel-heading section-headingview">
              <h4 class="mb-0 statement-title"><i class="fa fa-info-circle"></i>Basic Details</h4>
            </div>
            <div class="panel-body aligned-form">
              <div class="row">
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Account Number:<span class="unique"><?= $acc_number ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Account Name:<span class="s-value"><?= $acc_name ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Bank & Branch:<span class="s-value"><?= $bank_branch ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Organisation:<span class="s-value"><?= $organisation ?></span></label>
                  </div>
                </div>
                <!-- <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Project:<span class="s-value"><?= $pname ?></span></label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Sub Project:<span class="s-value"><?= $spname ?></span></label>
                  </div>
                </div> -->

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Account Type:<span class="s-value"><?= $acc_type ?></span></label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Max Transaction Limit (For One Req):<span
                        class="s-value"><?= $maxtransit_limit ?></span></label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">HOCP Name:<span
                        class="s-value"><?= $acc_operator_name ?></span></label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Account Operator Name:
                        <span class="s-value"><?= $oper_nm_display ?></span>
                    </label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Upload File:
                      <span class="s-value">
                        <?php if (!empty($attachment)): ?>
                          <a href="uploads/<?php echo htmlspecialchars($attachment); ?>" target="_blank">
                            <?php echo htmlspecialchars($attachment); ?>
                          </a>
                        <?php else: ?>
                          No file uploaded
                        <?php endif; ?>
                      </span>
                    </label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Created On:<span class="s-value"><?= $created_on ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Created By:<span class="s-value"><?= $createdby ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Unique Id:<span class="unique"><?= $unique_id ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Remark:<span class="s-value"><?= $remark ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Status:<span class="s-value"><?= $active_status ?></span></label>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <?php
          $edit_version_count = (int) $fetch->edit_version;
          $isRejected = ($fetch->patty_appr_status == 6);

          if ($edit_version_count >= 1): ?>
            <div class="text-end mb-2">
              <?php for ($v = 1; $v <= $edit_version_count; $v++): ?>
                <button type="button" class="btn btn-primary btn-sm me-1" onclick="toggleSpecificEditTrail(<?= $v ?>)"><i
                    class="fa-solid fa-pen-to-square me-1"></i> Update <?= $v ?>
                </button>
              <?php endfor; ?>

              <?php if ($isRejected): ?>
                <button type="button" class="btn btn-danger btn-sm ms-2" onclick="toggleRejectDetails()"><i
                    class="fa-solid fa-ban me-1"></i> Reject </button>
              <?php endif; ?>
            </div>

            <?php for ($v = 1; $v <= $edit_version_count; $v++): ?>
              <div id="postEditTrail_<?= $v ?>" class="panel post-edit-panel" style="display:none;">
                <div class="panel-heading section-headingview">
                  <h4 class="mb-0 statement-title">
                    <i class="fa-solid fa-arrows-rotate"></i>Edit Trail
                    <!-- Update <?= $v ?> -->
                  </h4>
                </div>
                <div class="panel-body p-0">
                  <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                      <thead class="bg-success text-center">
                        <tr>
                          <th>Sl. No</th>
                          <th>HOCP Name</th>
                          <th>Operator Name</th>
                          <th>Max Limit</th>
                          <th>Attachment</th>
                          <th>Approved By</th>
                          <th>Created By</th>
                          <th>Created On</th>
                          <th>Remark</th>
                          <th>Status</th>
                          <th>Details</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sql_edit = "SELECT eh.*, pc.no_of_times 
                                                    FROM fin_patty_cash_edit_history eh 
                                                    INNER JOIN fin_patty_cash pc ON pc.id = eh.patty_id 
                                                    WHERE eh.patty_id = '$id' 
                                                    AND eh.old_no_of_times = '$v' 
                                                    AND eh.old_appr_status = 1 
                                                    ORDER BY eh.id ASC";

                        $res_edit = mysqli_query($con, $sql_edit);

                        if (mysqli_num_rows($res_edit) > 0) {
                          $slno = 1;
                          while ($edit = mysqli_fetch_object($res_edit)) {
                            //==================hocp =====================
                              $old_operator = 'NA';
                              if (!empty($edit->old_acc_operator_name)) {
                                  $operatorIds = explode(',', $edit->old_acc_operator_name);
                                  $operatorList = [];
                                  foreach ($operatorIds as $index => $empId) {
                                      $empId = trim($empId);
                                      if (!empty($empId)) {
                                          $empDetails = getAllemployeedetails($con, $empId);
                                          if ($empDetails) {
                                              $operatorList[] = ($index + 1) . '. ' . $empDetails;
                                          }
                                      }
                                  }
                                  if (!empty($operatorList)) {
                                      $old_operator = implode('<br>', $operatorList);
                                  }
                              }
                            //===========================================
                            //======================opertor name ==============
                              $old_acc_operator = 'NA';
                              if (!empty($edit->old_oper_nm)) {
                                $operatorIds = explode(',', $edit->old_oper_nm);
                                $operatorList = [];

                                foreach ($operatorIds as $index => $empId) {
                                    $empId = trim($empId);
                                    if (!empty($empId)) {
                                        $empDetails = getAllemployeedetails($con, $empId);
                                        if ($empDetails) {
                                            $operatorList[] = ($index + 1) . '. ' . $empDetails;
                                        }
                                    }
                                }
                                if (!empty($operatorList)) {
                                    $old_acc_operator = implode('<br>', $operatorList);
                                }
                              }
                            //================================
                            // $old_operator = !empty($edit->old_acc_operator_name) ? getAllemployeedetails($con, $edit->old_acc_operator_name) : 'NA';
                            $old_max_limit = $edit->old_maxtransit_limit ?: 'NA';
                            $old_remark = $edit->old_remark ?: 'NA';
                            $old_approve_by = !empty($edit->old_approve_by) ? getAllemployeedetails($con, $edit->old_approve_by) : 'NA';
                            $old_created_by = !empty($edit->old_created_by) ? getAllemployeedetails($con, $edit->old_created_by) : 'NA';
                            $old_created_on = (!empty($edit->old_created_on) && $edit->old_created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($edit->old_created_on)) : 'NA';
                            $old_attachment = 'No file uploaded';

                            $old_status = isset($statusConfig['1']) ? $statusConfig['1'] : ['label' => 'Approved'];
                            $old_status_html = "<span class='status-rect' style='{$statusConfig['1']['style']}'><span style='{$statusConfig['1']['stage']}'>{$statusConfig['1']['label']}</span></span>";

                            if (!empty($edit->old_attachment)) {
                              $file_name = htmlspecialchars($edit->old_attachment);
                              $folder_path = 'uploads/';
                              $file_url = $folder_path . $file_name;
                              $old_attachment = "<a href='{$file_url}' target='_blank'>{$file_name}</a>";
                            }

                            $ip_address = $edit->ip_address ?: 'NA';
                            $edit_id = $edit->id;
                            $current_v = $edit->old_no_of_times;

                            echo "<tr>
                                      <td>{$slno}</td>                               
                                      <td>{$old_operator}</td>
                                      <td>{$old_acc_operator}</td>
                                      <td>{$old_max_limit}</td>
                                      <td>{$old_attachment}</td>                              
                                      <td>{$old_approve_by}</td>
                                      <td>{$old_created_by}</td>
                                      <td>{$old_created_on}</td>
                                      <td>{$old_remark}</td> 
                                      <td>{$old_status_html}</td>                                                        
                                      <td class='text-center'>
                                        <button type='button' class='btn btn-sm btn-success'
                                            onclick=\"viewApprovalDetailsInline('{$id}', '{$current_v}')\">Details
                                        </button>
                                      </td>
                                    </tr>";

                            // Details row 
                            echo "<tr id='details_row_{$current_v}' style='display:none;' class='bg-light'>
                                                            <td colspan='10'>
                                                                <div id='details_container_{$current_v}' style='padding: 15px; border: 1px solid #28a745;'></div>
                                                            </td>
                                                          </tr>";
                            $slno++;
                          }
                        } else {
                          echo "<tr><td colspan='11' class='text-center'>No details found for version $v.</td></tr>";
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            <?php endfor; ?>
          <?php endif; ?>

          <?php if ($isRejected): ?>
            <div id="rejectDetailsPanel" class="panel reject-panel" style="display:none;">
              <div class="panel-heading section-headingview">
                <h4 class="mb-0 statement-title">
                  <i class="fa-solid fa-ban"></i> Reject Trail
                </h4>
              </div>

              <div class="panel-body p-0">
                <div class="table-responsive">
                  <table class="table table-bordered mb-0">
                    <thead class="bg-success text-center">
                      <tr>
                        <th>Sl. No</th>
                        <th>HOCP Name</th>
                        <th>Operator Name</th>
                        <th>Max Limit</th>
                        <th>Attachment</th>
                        <th>Approved By</th>
                        <th>Created By</th>
                        <th>Created On</th>
                        <th>Remark</th>
                        <th>Status</th>
                        <th>Details</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php

                      $sql_reject = "SELECT * FROM fin_patty_cash WHERE id = '$id' AND patty_appr_status = 6";
                      $res_reject = mysqli_query($con, $sql_reject);

                      if ($row = mysqli_fetch_object($res_reject)) {
                        $slno = 1;
                        //=============================
                        $operator = 'NA';
                        if (!empty($row->acc_operator_name)) {
                          $operatorIds = explode(',', $row->acc_operator_name);
                          $operatorList = [];
                          foreach ($operatorIds as $index => $empId) {
                              $empId = trim($empId);
                              if (!empty($empId)) {
                                  $empDetails = getAllemployeedetails($con, $empId);
                                  if ($empDetails) {
                                      $operatorList[] = ($index + 1) . '. ' . $empDetails;
                                  }
                              }
                          }
                          if (!empty($operatorList)) {
                              $operator = implode('<br>', $operatorList);
                          }
                        }

                        //=====================================
                        //=============================
                        $account_operator = 'NA';
                        if (!empty($row->oper_nm)) {
                            $operatorIds = explode(',', $row->oper_nm);
                            $operatorList = [];
                            foreach ($operatorIds as $index => $empId) {
                                $empId = trim($empId);

                                if (!empty($empId)) {
                                    $empDetails = getAllemployeedetails($con, $empId);

                                    if ($empDetails) {
                                        $operatorList[] = ($index + 1) . '. ' . $empDetails;
                                    }
                                }
                            }

                            if (!empty($operatorList)) {
                                $account_operator = implode('<br>', $operatorList);
                            }
                        }
                        //=============================
                        //========================================

                        // $operator = !empty($row->acc_operator_name) ? getAllemployeedetails($con, $row->acc_operator_name) : 'NA';
                        $max_limit = $row->maxtransit_limit ?: 'NA';
                        $attchment = $row->attchment ?: 'NA';
                        $patty_approve_by = !empty($row->patty_approve_by) ? getAllemployeedetails($con, $row->patty_approve_by) : 'NA';
                        $created_by = !empty($row->created_by) ? getAllemployeedetails($con, $row->created_by) : 'NA';
                        $created_on = (!empty($row->created_on) && $row->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->created_on)) : 'NA';
                        $remark = $row->remark ?: 'NA';
                        $ip_address = $row->ip_address ?: 'NA';
                        $attchment = 'No file uploaded';

                        if (!empty($row->attchment)) {
                          $file_name = htmlspecialchars($row->attchment);
                          $folder_path = 'uploads/';
                          $file_url = $folder_path . $file_name;
                          $attchment = "<a href='{$file_url}' target='_blank'>{$file_name}</a>";
                        }

                        $statusHtml = 'NA';

                        $patty_appr_status = (string) ($row->patty_appr_status);
                        $statusHtml = 'NA';

                        if ($patty_appr_status === '6' && isset($statusConfig['6'])) {
                          $cfg = $statusConfig['6'];

                          $statusHtml = "
                                              <span class='status-rect' style='{$cfg['style']}'>
                                                  <span style='{$cfg['stage']}'>{$cfg['label']}</span>
                                              </span>";
                        }

                        $current_v = $row->no_of_times;


                        echo "<tr>
                                <td>{$slno}</td>
                                <td>{$operator}</td>
                                <td>{$account_operator}</td>
                                <td>{$max_limit}</td>
                                <td>{$attchment}</td>
                                <td>{$patty_approve_by}</td>
                                <td>{$created_by}</td>
                                <td>{$created_on}</td>
                                <td>{$remark}</td>
                                <td>{$statusHtml}</td> 
                                <td class='text-center'>
                                    <button type='button' class='btn btn-sm btn-success'
                                        onclick=\"viewApprovalDetailsInline('{$id}', '{$current_v}')\">
                                        Details
                                    </button>
                                </td>
                              </tr>";

                        // Details row using version number 0
                        echo "<tr id='details_row_{$current_v}' style='display:none;' class='bg-light'>
                                <td colspan='10'>
                                    <div id='details_container_{$current_v}' style='padding:15px;border:1px solid #28a745;'></div>
                                </td>
                              </tr>";
                      } else {
                        echo "<tr><td colspan='11' class='text-center'>No rejected details found.</td></tr>";
                      }
                      ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          <?php endif; ?>


          <!-- ================= END BASIC DETAILS ================= -->



        </div>
      </div>

      <!------------------------------->
      <div class="row">
        <?php
        $sessionid          = $_SESSION['ERP_SESS_ID'];
        $created_by         = $fetch->created_by;
        $url                = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
        $menuid             = getMenuById($con, $url);
        $stage              = $fetch->patty_stage_no;
        $status             = $fetch->patty_appr_status;
        $project_id         = '';
        $subproj_id         = '';
        $deptid             = getdeptid($con, $created_by);
        $request_amount     = '';
        $gettable           = "fin_patty_cash_approval";
        $colfield1          = "patty_id";
        $refdata1           = $fetch->patty_id;
        $colfield2          = "act_prsn";
        $colfield3          = "appr_status";
        $stageColumnHistory = "stage_no";
        $organization_id    = $fetch->org_id;
        
        $group_id_nm = "group_id";
        $where       = "$colfield1 = '$refdata1' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $gettable, $where);
        

        $action_button_show = checkbutton($con, $menuid, $stage, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $organization_id, $group_id_nm, $group_id);

        // $action_button_show =getapprover($con, $menuid, $stage, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by , $gettable, $colfield1, $refdata1, $colfield3, $stageColumnHistory,$colfield2);
        $empdtls = explode(',', $action_button_show);
        //   print_r($action_button_show);
        //   echo "**1**". $stage."**2**". $status."**3**". $project_id."**4**". $subproj_id."**5**". $deptid."**6**". $created_by."**7**". $refdata1."**8**";
        
        $hold_check = mysqli_query($con, "SELECT patty_approve_by FROM fin_patty_cash WHERE id='$id' AND patty_appr_status='4' ORDER BY id DESC LIMIT 1");
        $hold_row = mysqli_fetch_object($hold_check);
        $hold_exists = $hold_row ? true : false;

        if (isset($_GET['pg_type']) && in_array($_GET['pg_type'], ['pending', 'recheck', 'hold'])) {

          ?>

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
            <div class="panel-heading clearfix p-1 bg-dark">
              <div class="pull-left">
                <div class="nav nav-pills">
                  <?php
                  if ($status == '4' && $hold_row->patty_approve_by == $sessionid) {
                    ?>
                  <a class="btn btn-primary" href="javascript:void(0);" aria-expanded="true" name="release"
                    id="<?= $id; ?>">Release</a>

                  <?php
                  } else {
                    ?>
                  <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab"
                    aria-expanded="false" name="approve" id="<?= $id; ?>">Approve</a>
                  <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false"
                    name="recheck" id="<?= $id; ?>">Recheck</a>
                  <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false"
                    name="cancel" id="<?= $id; ?>">Reject</a>
                  <?php
                  if ($status != '4' && $status != '3') {
                    ?>
                  <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false"
                    name="hold" id="<?= $id; ?>">Hold</a>
                  <?php
                  }
                  }

                  ?>
                </div>
              </div>
              <div class="panel-title pull-right p-0">
                <div class="list_icon text-right">
                  <!--  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                  </div>
                </div>
              </div>
              <!-- /.panel-heading -->
              <div class="panel-body p-1">
                <div class="tab-content p-0">
                  <div class="tab-pane fade <?php if ($status == '4' && $hold_row && $hold_row->patty_approve_by == $sessionid) {
                    echo '';
                  } else {
                    echo 'active in';
                  } ?>" id="approvel-pills">
                    <div class="row" id="approveform">
                      <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <input type="hidden" name="patty_id" id="patty_id" value="<?php echo $id; ?>">
                            <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                            <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                            <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                            <input type="hidden" name="itemmsg" id="itemmsg" value="<?php echo $itemmsg; ?>">
                            <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Approver Reason</h5>
                            </label>
                            <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;"
                              required="" placeholder="Enter your message here..."></textarea>
                          </div>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                          <input type="button" name="approvesubmit" id="approvesubmit" value="SUBMIT"
                            class="btn btn-warning mr-2 fw-bolder">
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="errormessage" style="display:none;"
                          align="center">
                          <div class="" style="padding-top: 20px;text-align: left;">
                            <strong style="color:red;font-size: 14px;" id="emessage"></strong>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="recheck-pills">
                    <div class="row">
                      <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Recheck Reason</h5>
                            </label>
                            <textarea class="form-control" name="msg" id="recheckmessage" rows="3" style="resize: none;"
                              required="" placeholder="Enter your message here..."></textarea>
                          </div>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                          <input type="button" name="rechecksubmit" id="rechecksubmit" value="SUBMIT"
                            class="btn btn-warning mr-2 fw-bolder">
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="recheckerrormessage"
                          style="display:none;" align="center">
                          <div class="" style="padding-top: 20px;text-align: left;">
                            <strong style="color:red;font-size: 14px;" id="recheckemessage"></strong>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="reject-pills">
                    <div class="row">
                      <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Cancel Reason</h5>
                            </label>
                            <textarea class="form-control" name="message" id="cancelmessage" rows="3"
                              style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                          </div>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                          <input type="button" name="cancelsubmit" id="cancelsubmit" value="SUBMIT"
                            class="btn btn-warning mr-2 fw-bolder">
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="cancelerrormessage"
                          style="display:none;" align="center">
                          <div class="" style="padding-top: 20px;text-align: left;">
                            <strong style="color:red;font-size: 14px;" id="cancelemessage"></strong>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="hold-pills">
                    <div class="row">
                      <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <!-- Hold Reason -->
                          <div class="form-group">
                            <label for="holdmessage">
                              <h5 class="fw-bolder m-0">Hold Reason</h5>
                            </label>
                            <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;"
                              required placeholder="Enter your message here..."></textarea>
                          </div>
                        </div>

                        <!-- Hold Days -->
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                          <div class="form-group">
                            <label for="hold_days">
                              <h5 class="fw-bolder m-0">Hold Days</h5>
                            </label>
                            <input type="number" class="form-control" name="hold_days" id="hold_days"
                              placeholder="Enter no. of days" min="1" required>
                          </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                          <input type="button" name="holdsubmit" id="holdsubmit" value="SUBMIT"
                            class="btn btn-warning mr-2 fw-bolder">
                        </div>

                        <!-- Error Message -->
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="holderrormessage" style="display:none;"
                          align="center">
                          <div style="padding-top: 20px;text-align: left;">
                            <strong style="color:red;font-size: 14px;" id="holdemessage"></strong>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                  <?php if ($status == '4' && $hold_row && $hold_row->patty_approve_by == $sessionid) { ?>
                    <div class="row">
                      <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="release_rf">
                              <h5 class="fw-bolder m-0">Release Reason</h5>
                            </label>
                            <textarea class="form-control" name="release_rf" id="releasemessage" rows="3"
                              style="resize: none;" required placeholder="Enter your message here..."></textarea>
                          </div>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                          <input type="button" name="releasesubmit" class="releasesubmit btn btn-warning mr-2 fw-bolder"
                            value="SUBMIT">
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="releaseerrormessage"
                          style="display:none;" align="center">
                          <div class="" style="padding-top: 20px;text-align: left;">
                            <strong style="color:red;font-size: 14px;" id="releaseemessage"></strong>
                          </div>
                        </div>
                      </form>
                    </div>
                  <?php } ?>
                </div>
              </div>
              <!-- /.panel-body -->
            </div>
          </div>
        <?php } ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel">
            <div class="panel-heading section-headingview">
              <h4 class="mb-0 statement-title">
                <i class="fa-solid fa-clock fa-beat"></i>All Action Trail
              </h4>
            </div>
            <div class="panel-body p-0">
              <div class="table-responsive">
                <table class="table table-bordered mb-0">
                  <thead class="bg-success text-center">
                    <tr>
                      <th style="width: 73px;">Sl.NO</th>
                      <th>Status</th>
                      <th>Action By</th>
                      <th>Date</th>
                      <th>Message</th>
                      <th>IP Address</th>
                      <th>HOCP Name</th>
                      <th>Operator Name</th>
                      <th>Max Transaction Limit </th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $patty_id = $_GET['id'];
                    $resqry = "SELECT * FROM fin_patty_cash_approval a LEFT JOIN fin_patty_cash p ON a.patty_id = p.id WHERE a.patty_id = '$patty_id' ORDER BY a.id DESC";

                    $resultapp = mysqli_query($con, $resqry);
                    if (mysqli_num_rows($resultapp) == 0) {
                      echo '<tr><td colspan="7" class="text-center">No record found</td></tr>';
                    } else {
                      $i = 1;
                      while ($ftchappv = mysqli_fetch_object($resultapp)) {
                        ?>
                        <tr>
                          <td><?php echo $i; ?></td>
                          <td class="text-warning2 fw-bolder"><?php echo $ftchappv->stage_remark; ?></td>
                          <td>
                            <?php
                            $action_by = !empty($ftchappv->act_prsn) ? getAllemployeedetails($con, $ftchappv->act_prsn) : "Not Available";
                            echo $action_by;
                            ?>
                          </td>
                          <td>
                            <?php echo (!empty($ftchappv->act_time) && $ftchappv->act_time != '0000-00-00 00:00:00')
                              ? date('d-m-Y H:i:s', strtotime($ftchappv->act_time))
                              : 'NA'; ?>
                          </td>
                          <td><?php echo $ftchappv->msg; ?></td>
                          <td><?php echo $ftchappv->ip_add; ?></td>
                          <td>
                            <?php
                            if (!empty($ftchappv->acc_operator)) {
                                $operatorIds = explode(',', $ftchappv->acc_operator);
                                $operatorList = [];
                                foreach ($operatorIds as $index => $empId) {
                                    $empId = trim($empId);
                                    if (!empty($empId)) {
                                        $empDetails = getAllemployeedetails($con, $empId);
                                        if ($empDetails) {
                                            $operatorList[] = ($index + 1) . '. ' . $empDetails;
                                        }
                                    }
                                }
                                echo !empty($operatorList)? implode('<br>', $operatorList): 'Not Available';
                            } else {
                                echo 'Not Available';
                            }
                            ?>
                          </td>
                          <td>                   
                            <?php
                            if (!empty($ftchappv->oper_nam)) {
                                $operatorIds = explode(',', $ftchappv->oper_nam);
                                $operatorList = [];
                                foreach ($operatorIds as $index => $empId) {
                                    $empId = trim($empId);
                                    if (!empty($empId)) {
                                        $empName = getAllemployeedetails($con, $empId);
                                        if (!empty($empName)) {
                                            $operatorList[] = ($index + 1) . '. ' . $empName;
                                        }
                                    }
                                }
                                echo !empty($operatorList)? implode('<br>', $operatorList): 'Not Available';
                            } else {
                                echo 'Not Available';
                            }
                            ?>
                          </td>                     
                          <td><?php echo $ftchappv->max_limit; ?></td>
                        </tr>
                        <?php
                        $i++;
                      }
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-heading section-headingview">
          <h4 class="mb-0 statement-title"><i class="fa-solid fa-arrows-rotate"></i>Active Inactive Trail</h4>
        </div>
        <div class="panel-body p-0">
          <div class="table-responsive">
            <table class="table table-bordered mb-0">
              <thead class="bg-success text-center">
                <tr>
                  <th>Sl. No</th>
                  <th>Status</th>
                  <th>Modified By</th>
                  <th>Modified On</th>
                  <th>IP Address</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql_details = "SELECT * FROM fin_pattycash_status_histry  WHERE patty_id = '$id' ORDER BY id DESC";
                $result_details = mysqli_query($con, $sql_details);

                if (mysqli_num_rows($result_details) > 0) {
                  $slno = 1;
                  while ($row = mysqli_fetch_object($result_details)) {
                    $action_time = (!empty($row->action_time) && $row->action_time !== '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->action_time)) : 'NA';
                    $action_by = !empty($row->action_by) ? getAllemployeedetails($con, $row->action_by) : "Not Available";
                    $account_number = !empty($row->account_number) ? $row->account_number : 'NA';
                    $ip_address = !empty($row->ip_address) ? $row->ip_address : 'NA';
                    if ($row->active_status == 1) {
                      $active_status = 'Active';
                    } elseif ($row->active_status == 0) {
                      $active_status = 'Deactive';
                    } else {
                      $active_status = 'NA';
                    }


                    echo "<tr>
                                <td>{$slno}</td>
                                <td>{$active_status}</td>
                                <td>{$action_by}</td>
                                <td>{$action_time}</td>
                                <td>{$ip_address}</td>
                              </tr>";
                    $slno++;
                  }
                } else {
                  echo "<tr><td colspan='9' class='text-center'>No Modification details found.</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <!------------------------------>

    </section>
  </form>
</div>
<!------------------------------>

<!-------------------------->
<?php require_once('../../new_footer.php'); ?>

<?php include 'modal.php' ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

  function toggleRejectDetails() {
    const rejectPanel = $('#rejectDetailsPanel');
    if (rejectPanel.is(':visible')) {
      rejectPanel.hide();
      return;
    }
    $('.post-edit-panel').hide();
    $('.reject-panel').hide();

    rejectPanel.show();
  }

  function toggleSpecificEditTrail(version) {
    const editPanel = $('#postEditTrail_' + version);
    if (editPanel.is(':visible')) {
      editPanel.hide();
      return;
    }
    $('.post-edit-panel').hide();
    $('.reject-panel').hide();

    editPanel.show();
  }

  function viewApprovalDetailsInline(pattyId, noOfTimes) {
    var detailsRow = $('#details_row_' + noOfTimes);
    var container = $('#details_container_' + noOfTimes);
    if (detailsRow.is(':visible')) {
      detailsRow.hide();
      return;
    }
    $('[id^="details_row_"]').hide();
    container.html(
      '<div class="text-center">' +
      '<i class="fa fa-spinner fa-spin"></i> Loading Approval Details...' +
      '</div>'
    );
    detailsRow.show();

    $.ajax({
      url: "ajax_view_patty.php",
      type: "POST",
      data: {
        patty_id: pattyId,
        no_of_times: noOfTimes
      },
      success: function (response) {
        container.html(response);
      },
      error: function () {
        container.html('<span class="text-danger">Error loading details.</span>');
      }
    });
  }

</script>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
$menuid = getMenuById($con, $url);// provide menu id   
$id = $_GET['id'];
$sql = mysqli_query($con, "SELECT * FROM `fin_patty_cash_approval` WHERE `id`=" . $id);
$fetch = mysqli_fetch_object($sql);
$status = $fetch->patty_appr_status;
$lo_type = isset($_GET['pg_type']) ? $_GET['pg_type'] : '';

?>
<script>
  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  });

</script>
<script>
  $(document).ready(function () {
    $('#approvesubmit').click(function () {
      var msg = $('#message').val();
      var patty_id = $('#patty_id').val();
      var menu_id = $('#menu_id').val();
      var status = $('#status').val();
      var stageno = $('#stage').val();
      var action = 'approve';
      var lo_type = "my";
      if (msg === '') {
        $('#emessage').html("Enter Message !");
        $('#errormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "approval.php",
        type: "POST",
        data: { msg: msg, patty_id: patty_id, menu_id: menu_id, action: action, status: status, stageno: stageno, lo_type: lo_type },
        success: function (response) {
          response = response.trim();
          if (response === "APPROVED") {
            Swal.fire({
              title: "Patty Cash Account Details Approved",
              text: "Successfully Approved!",
              icon: "success",
              confirmButtonColor: "#449d44"
            }).then(() => {
              document.location.href = document.referrer;
            });
          }
          else if (response === "FAILED") {
            Swal.fire({ title: "Approval Failed", text: "Something went wrong!", icon: "error" });
          }
          else {
            Swal.fire({ title: "Unknown Response", text: response, icon: "warning" });
          }
        }
      });
    });
  });

  $(document).ready(function () {
    $('#rechecksubmit').click(function () {
      var msg = $('#recheckmessage').val();
      var patty_id = $('#patty_id').val();
      var menu_id = $('#menu_id').val();
      var status = $('#status').val();
      var stageno = $('#stage').val();
      var actionrecheck = 'recheck';
      var lo_type = "my";
      if (msg === '') {
        $('#recheckemessage').html("Enter Message !");
        $('#recheckerrormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "approval.php",
        type: "POST",
        data: { msg: msg, patty_id: patty_id, menu_id: menu_id, actionrecheck: actionrecheck, status: status, stageno: stageno, lo_type: lo_type },
        success: function (response) {
          response = response.trim();
          if (response === "RECHECKED") {
            Swal.fire({
              title: "Patty Cash Account Details Recheck",
              text: "Successfully Rechecked!",
              icon: "info",
              confirmButtonColor: "#31b0d5"
            }).then(() => {
              document.location.href = document.referrer;
            });
          }
          else if (response === "FAILED") {
            Swal.fire({ title: "Recheck Failed", text: "Something went wrong!", icon: "error" });
          }
          else { Swal.fire({ title: "Unknown Response", text: response, icon: "warning" }); }
        }
      });

    });
  });

  $(document).ready(function () {
    $('#cancelsubmit').click(function () {
      var msg = $('#cancelmessage').val();
      var patty_id = $('#patty_id').val();
      var menu_id = $('#menu_id').val();
      var status = $('#status').val();
      var stageno = $('#stage').val();
      var actioncancel = 'cancel';
      var lo_type = "my";

      if (msg === '') {
        $('#cancelemessage').html("Enter Message !");
        $('#cancelerrormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "approval.php",
        type: "POST",
        data: { msg: msg, patty_id: patty_id, menu_id: menu_id, actioncancel: actioncancel, status: status, stageno: stageno, lo_type: lo_type },
        success: function (response) {
          response = response.trim();
          if (response === "FAILED") {
            Swal.fire({
              title: "Rejection Failed",
              text: "Something went wrong!",
              icon: "error"
            });
          }
          else if (response === "CANCELLED") {
            Swal.fire({
              title: "Patty Cash Account Details Rejected",
              text: "Successfully Rejected!",
              icon: "error",
              confirmButtonColor: "#c9302c"
            }).then(() => {
              document.location.href = document.referrer;
            });
          }
          else {
            Swal.fire({ title: "Unknown Response", text: response, icon: "warning" });
          }
        }
      });

    });

  });

  $(document).ready(function () {
    $('#holdsubmit').click(function () {
      var msg = $('#holdmessage').val();
      var patty_id = $('#patty_id').val();
      var menu_id = $('#menu_id').val();
      var hold_days = $('#hold_days').val();
      var status = $('#status').val();
      var stageno = $('#stage').val();
      var actionhold = 'hold';
      var lo_type = "my";

      if (msg === '') {
        $('#holdemessage').html("Enter Message !");
        $('#holderrormessage').show().delay(6000).fadeOut();
        return false;
      }
      if (hold_days === '' || hold_days <= 0) {
        $('#holdemessage').html("Enter valid Hold Days !");
        $('#holderrormessage').show().delay(6000).fadeOut();
        return false;
      }

      $.ajax({
        url: "approval.php",
        type: "POST",
        data: { msg: msg, patty_id: patty_id, menu_id: menu_id, actionhold: actionhold, status: status, stageno: stageno, hold_days: hold_days, lo_type: lo_type },
        success: function (response) {
          response = response.trim();
          if (response === "Hold") {
            Swal.fire({
              title: "Patty Cash Account Details Hold",
              text: "Successfully Hold!",
              icon: "success",
              confirmButtonColor: "#ec971f"
            }).then(() => {
              document.location.href = document.referrer;
            });
          }
          else if (response === "FAILED") {
            Swal.fire({ title: "Hold Failed", text: "Something went wrong!", icon: "error" });
          }
          else {
            Swal.fire({ title: "Unknown Response", text: response, icon: "warning" });
          }
        }
      });

    });
  });


  $(document).on('click', '.releasesubmit', function () {
    var form = $(this).closest('form');
    var msg = form.find('textarea[name="release_rf"]').val();
    var patty_id = $('#patty_id').val();
    var menu_id = $('#menu_id').val();
    var status = $('#status').val();
    var stageno = $('#stage').val();
    var actionrelease = 'release';
    var lo_type = "my";
    if (msg === '') {
      form.find('#releaseemessage').html("Enter Message !");
      form.find('#releaseerrormessage').show().delay(6000).fadeOut();
      return false;
    }
    $.ajax({
      url: "approval.php",
      type: "POST",
      data: { msg: msg, patty_id: patty_id, menu_id: menu_id, actionrelease: actionrelease, status: status, stageno: stageno, lo_type: lo_type },
      success: function (response) {
        response = response.trim();
        if (response === "Release") {
          Swal.fire({
            title: "Patty Cash Account Details Released",
            text: "Successfully Released!",
            icon: "success",
            confirmButtonColor: "#337ab7"
          }).then(() => {
            document.location.href = document.referrer;
          });
        }
        else if (response === "FAILED") {
          Swal.fire({
            title: "Release Failed",
            text: "Something went wrong!",
            icon: "error"
          });
        }
        else {
          Swal.fire({
            title: "Unknown Response",
            text: response,
            icon: "warning"
          });
        }
      }
    });
  });

</script>