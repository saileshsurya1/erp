<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
 //echo"%%";exit;
include_once('../../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Kolkata");


// error_reporting(E_ALL);
// ini_set('display_errors', 1);

$id           = $_GET['id'];  
$pg_type      = isset($_GET['pg_type']) ? $_GET['pg_type'] : ''; 

// =================================================
$result = mysqli_query($con, "SELECT x.*,x.id as dup_stat_id,y.organisation,z.accnm,a.fullname
                            FROM fin_dup_statement_preview x
                            LEFT JOIN prj_organisation y ON x.orgnstn_id = y.id
                            LEFT JOIN fin_bankaccount z ON x.bnkacc_id = z.id
                            LEFT JOIN mstr_emp a ON x.upload_by = a.id                        
                        WHERE x.id = '$id'");

$fetch = mysqli_fetch_object($result);
$uploadedBy        = !empty(getAllemployeedetails($con, $fetch->upload_by)) ? getAllemployeedetails($con, $fetch->upload_by) : "Not Available";
$organisation      = $fetch->organisation ?: 'NA';
$bankAccount       = $fetch->accnm ?: 'NA';
$uploadDate        = !empty($fetch->upload_dt)? date(getdateformat($con), strtotime($fetch->upload_dt)): 'NA';
$req_no            = $fetch->req_no ?: 'NA';
$bankAccountNumber = $fetch->bank_account_number ?: 'NA';
$status            = $fetch->dup_appr_status ?? 0;

$uploadFile = trim($fetch->upload_file ?? '');
        if (!empty($uploadFile)) {
            $fileUrl = '../../excel_upload/' . rawurlencode($uploadFile);
            $fileLink = '<a href="' . htmlspecialchars($fileUrl, ENT_QUOTES, 'UTF-8') . '" 
                            download="' . htmlspecialchars($uploadFile, ENT_QUOTES, 'UTF-8') . '"
                            title="Download ' . htmlspecialchars($uploadFile, ENT_QUOTES, 'UTF-8') . '">
                            ' . htmlspecialchars($uploadFile, ENT_QUOTES, 'UTF-8') . '
                        </a>';
        } else {
            $fileLink = 'No File';
        }


?>
<title>Duplicate Statement Records</title>: Suryam Group</title>
<link rel="stylesheet" type="text/css" href="list.css">

<div id="page-wrapper">
  <form name="form" id="formsubmit" method="post" action="" class="forms-sample" enctype="multipart/form-data"
    onsubmit="return validateForm()">
    <section class="top-sec">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div
            class="alert-success p-3 fw-bolder position-relative rounded d-flex align-items-center justify-content-center">
            <div class="list_icon d-flex align-items-center" style="visibility: hidden; flex: 0 0 auto;">
              <a><i class="fa-duotone fa-square-left fa-2x"></i></a>
            </div>
            <div class="header-content text-center flex-grow-1">
              <h4 class="mb-1 fw-bolder">Duplicate Statement Records Details</h4>
            </div>
            <div class="list_icon d-flex align-items-center" style="flex: 0 0 auto;">
              <?php
              $id = $_GET['id'];
              ?>
              <div class="" id="down_sec">
                <a href="bu_duplicate_viewpdf.php?id=<?php echo htmlspecialchars($id); ?>&pg_type=<?php echo urlencode($pg_type); ?> ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download Duplicate Statement Record PDF" target="_blank" style="margin-right: 10px;" aria-label="Download Duplicate Statement Records PDF">
                  <i class="fa-solid fa-file-pdf fa-xl" style="color: #c12f2f;"></i>
                </a>
                <a href="bu_duplicate_viewexcel.php?id=<?php echo htmlspecialchars($id); ?>&pg_type=<?php echo urlencode($pg_type); ?> ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download Duplicate Statement Record Excel" target="_blank" style="margin-right: 10px;"
                  aria-label="Download Duplicate Statement Record Excel">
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
              <h4 class="mb-0 statement-title"><i class="fa fa-info-circle"></i>Payment Request Details</h4>
            </div>
            <div class="panel-body aligned-form">
              <div class="row">  
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Request No:<span class="s-value" style="color: blue;"><?php echo $req_no ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Statement Upload Date:<span class="s-value"><?php echo $uploadDate ?></span></label>
                  </div>
                </div>             
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Under Organisation:<span class="s-value"><?php echo $organisation ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Bank Account Name:<span class="s-value"><?php echo $bankAccount ?></span></label>
                  </div>
                </div>
                
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Uploaded By:<span class="s-value"><?php echo $uploadedBy ?></span></label>
                  </div>
                </div>  
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Uploaded File:<span class="s-value" style="color: blue;"><?php echo $fileLink ?></span></label>
                  </div>
                </div>          
          <!-- ================= END BASIC DETAILS ================= -->
        </div>
      </div>   
      <!-- ================= DUPLICATE TRANSACTION DETAILS ================= -->

        <?php
        $duplicateCount = 0;
        $excelDuplicateCount = 0;
        $dbDuplicateCount = 0;
        $bothDuplicateCount = 0;
        $normalCount = 0;
        $rowNo = 1;

        $duplicatePreviewId = (int) $id;
        $dateFormat = getdateformat($con);

        // Fetch all transactions belonging to this duplicate preview.
        $duplicateQuery = mysqli_query($con,"SELECT *
            FROM fin_duplicate_statement_details
            WHERE dup_preview_id = $duplicatePreviewId
            ORDER BY
                CASE
                    WHEN duplicate_type = '3' THEN 1
                    WHEN duplicate_type = '2' THEN 2
                    WHEN duplicate_type = '1' THEN 3
                    ELSE 4
                END,id ASC");
        $totalRecords = 0;
        ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default duplicate-panel">
                   
                    <div class="panel-heading d-flex align-items-center justify-content-between">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list"></i>
                            Duplicate Transaction Details
                        </h5>
                    
                        <a href="javascript:void(0);"
                           class="btn btn-social-icon"
                           onclick="download_excel(2)"
                           title="Download Excel"
                           aria-label="Download Excel">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg"
                               style="color: #28c76f;"></i>
                        </a>
                    </div>

                    <div class="panel-body">
                        <div class="alert alert-info duplicate-note">
                            <strong>Note:</strong>
                            All transactions belonging to this duplicate statement
                            upload are displayed below. Duplicate transactions
                            are highlighted in red.
                        </div>
                        <div class="table-responsive duplicate-table-wrapper">
                           <table class="table table-bordered table-striped duplicate-table">
                                <thead>
                                    <tr>
                                        <th>Sl.No</th>
                                        <th>Transaction Date</th>
                                        <th>Payment Request No.</th>
                                        <th>Account No.</th>
                                        <th>Amount Type</th>
                                        <th>Amount</th>
                                        <th>Payee Name</th>
                                        <th>Description</th>
                                        <th>Reference</th>
                                        <th>Closing Balance</th>
                                        <th>Duplicate Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                <?php
                                if ($duplicateQuery) {
                                    while ($row = mysqli_fetch_object($duplicateQuery)) {
                                        $totalRecords++;
                                        // 0 = Normal
                                        // 1 = Database Duplicate
                                        // 2 = Excel Duplicate
                                        // 3 = Excel + Database

                                        $duplicateType = (string)($row->duplicate_type ?? '0');
                                        $isDuplicate = in_array(
                                            $duplicateType,
                                            ['1', '2', '3'],
                                            true);

                                        if ($isDuplicate) {
                                            $duplicateCount++;
                                        } else {
                                            $normalCount++;
                                        }

                                        if ($duplicateType === '2') {
                                            $excelDuplicateCount++;
                                        } elseif ($duplicateType === '1') {
                                            $dbDuplicateCount++;
                                        } elseif ($duplicateType === '3') {
                                            $bothDuplicateCount++;
                                        }

                                        $displayDate = '';
                                        if (!empty($row->transac_dt)) {
                                            $timestamp = strtotime($row->transac_dt);

                                            if ($timestamp !== false) {
                                                $displayDate = date(
                                                    $dateFormat,
                                                    $timestamp
                                                );
                                            }
                                        }

                                        switch ($duplicateType) {
                                            case '1':
                                                $badgeClass = 'db-duplicate-badge';
                                                $badgeText = 'Database Duplicate';
                                                break;

                                            case '2':
                                                $badgeClass = 'duplicate-badge';
                                                $badgeText = 'Excel Duplicate';
                                                break;

                                            case '3':
                                                $badgeClass = 'both-duplicate-badge';
                                                $badgeText = 'Excel + Database';
                                                break;

                                            default:
                                                $badgeClass = 'normal-badge';
                                                $badgeText = 'Normal';
                                                break;
                                        }

                                        $e = function ($value) {
                                            return htmlspecialchars((string)($value ?? ''),ENT_QUOTES,'UTF-8');
                                        };
                                ?>

                                    <tr class="<?php echo $isDuplicate ? 'duplicate-row' : ''; ?>">
                                        <td><?php echo $rowNo++; ?></td>
                                        <td><?php echo $e($displayDate); ?></td>
                                        <td><?php echo $e($row->pr_num); ?></td>
                                        <td><?php echo $e($row->account_num); ?></td>
                                        <td><?php echo $e($row->transac_type); ?></td>
                                        <td><?php echo $e($row->transac_amt); ?></td>
                                        <td><?php echo $e($row->payee_name); ?></td>
                                        <td><?php echo $e($row->dscrptn); ?></td>
                                        <td><?php echo $e($row->reference); ?></td>
                                        <td><?php echo $e($row->closing_balance); ?></td>
                                        <td>
                                            <span class="<?= $badgeClass; ?>">
                                                <?= $e($badgeText); ?>
                                            </span>
                                        </td>
                                    </tr>

                                <?php
                                    }
                                    if ($totalRecords === 0) {
                                ?>
                                  <tr><td colspan="11" class="text-center">No transaction records found.</td></tr>
                                <?php
                                    }
                                } else {
                                ?>
                                  <tr><td colspan="11" class="text-center text-danger">Unable to retrieve transaction records.</td>
                                  </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

      <!-- ================= END DUPLICATE TRANSACTION DETAILS ================= -->
      <!------------------------------->
      <div class="row">
        <?php
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $created_by      = $fetch->upload_by;
        $url             = "finance/payment/bu_duplicate_statement/all_bu_duplicate_sts_list.php?lo_type=pending";
        $menuid          = getMenuById($con, $url);
        $stage           = $fetch->dup_stage_no;
        $status          = $fetch->dup_appr_status;
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        // print_r($subproj_id);exit();
        $deptid             = getdeptid($con, $created_by);
        $request_amount     = '';
        $gettable           = "fin_duplicate_stat_details_approval";
        $colfield1          = "dup_stat_id";
        $refdata1           = $fetch->dup_stat_id;
        $colfield2          = "act_prsn";
        $colfield3          = "appr_status";
        $stageColumnHistory = "stage_no";
        $organization_id    = $fetch->orgnstn_id;

        $group_id_nm = "group_id";
        $where = "$colfield1 = '$refdata1' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $gettable, $where);
        

        $action_button_show = checkbutton($con, $menuid, $stage, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $organization_id, $group_id_nm, $group_id);
        $empdtls = explode(',', $action_button_show);

        //print_r($empdtls);exit();
        //echo"SELECT dup_approve_by FROM fin_dup_statement_preview WHERE id='$id' AND dup_appr_status='4' ORDER BY id DESC LIMIT 1";exit;

        $hold_check = mysqli_query($con, "SELECT dup_approve_by FROM fin_dup_statement_preview WHERE id='$id' AND dup_appr_status='4' ORDER BY id DESC LIMIT 1");
        $hold_row   = mysqli_fetch_object($hold_check);
        $hold_exists = $hold_row ? true : false;
        

        if (isset($_GET['pg_type']) && in_array($_GET['pg_type'], ['pending', 'recheck', 'hold'])){

          ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
            <div class="panel-heading clearfix p-1 bg-dark">
              <div class="pull-left">
                  <div class="nav nav-pills">
                    <?php 
                        if ($status == '4' && $hold_row->dup_approve_by == $sessionid) {
                            ?>
                            <a class="btn btn-primary" href="javascript:void(0);" aria-expanded="true" name="release" id="<?= $id; ?>">Release</a>

                            <?php
                        } 
                        if ($status != '4' && in_array($sessionid, $empdtls)) {  
                          ?>
                          <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approve</a>
                          <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                          <?php
                            if ($status != '4' && $status != '3') {
                                ?>
                                <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold" id="<?= $id; ?>">Hold</a>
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
                  <div class="tab-pane fade <?php if ($status == '4' && $hold_row && $hold_row->dup_approve_by == $sessionid) { echo ''; } else { echo 'active in'; } ?>" id="approvel-pills">
                    <div class="row" id="approveform">
                      <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <input type="hidden" name="dup_stat_id" id="dup_stat_id" value="<?php echo $id; ?>">
                                <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                <input type="hidden" name="itemmsg" id="itemmsg" value="<?php echo $itemmsg; ?>">
                                <label for="cancel_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                              </div>
                          </div>
                          <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                              <input type="button" name="approvesubmit" id="approvesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder" >
                          </div>
                          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="errormessage" style="display:none;" align="center">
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
                                <label for="cancel_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                <textarea class="form-control" name="msg" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                              </div>
                          </div>
                          <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                              <input type="button" name="rechecksubmit" id="rechecksubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                          </div>
                          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="recheckerrormessage" style="display:none;" align="center">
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
                                <label for="cancel_rf"><h5 class="fw-bolder m-0">Cancel Reason</h5></label>
                                <textarea class="form-control" name="message" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                              </div>
                          </div>
                          <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                              <input type="button" name="cancelsubmit" id="cancelsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                          </div>
                          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="cancelerrormessage" style="display:none;" align="center">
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
                                    <label for="holdmessage"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                    <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required placeholder="Enter your message here..."></textarea>
                                </div>
                              </div>

                              <!-- Hold Days -->
                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="form-group">
                                    <label for="hold_days"><h5 class="fw-bolder m-0">Hold Days</h5></label>
                                    <input type="number" class="form-control" name="hold_days" id="hold_days" placeholder="Enter no. of days" min="1" required>
                                </div>
                              </div>

                              <!-- Submit Button -->
                              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                <input type="button" name="holdsubmit" id="holdsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                              </div>

                              <!-- Error Message -->
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="holderrormessage" style="display:none;" align="center">
                                <div style="padding-top: 20px;text-align: left;"> 
                                    <strong style="color:red;font-size: 14px;" id="holdemessage"></strong>
                                </div>
                              </div>
                        </form>
                    </div>
                  </div>
                  <?php if ($status == '4' && $hold_row && $hold_row->dup_approve_by == $sessionid) { ?>
                    <div class="row">
                        <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <label for="release_rf"><h5 class="fw-bolder m-0">Release Reason</h5></label>
                                <textarea class="form-control" name="release_rf" id="releasemessage" rows="3" style="resize: none;" required placeholder="Enter your message here..."></textarea>
                              </div>
                          </div>
                          <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                            <input type="button" name="releasesubmit" class="releasesubmit btn btn-warning mr-2 fw-bolder" value="SUBMIT">
                          </div>
                          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="releaseerrormessage" style="display:none;" align="center">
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
                <i class="fa-solid fa-clock fa-beat"></i> Action Trail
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
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $dup_stat_id = $_GET['id'];

                    $resqry = "SELECT * from  fin_duplicate_stat_details_approval where dup_stat_id='$dup_stat_id' order by id DESC";
                    $resultapp = mysqli_query($con, $resqry);
                    
                    if (mysqli_num_rows($resultapp) == 0) {
                      echo '<tr><td colspan="7" class="text-center">No record found</td></tr>';
                    } else {
                      $i = 1;
                      while ($ftchappv = mysqli_fetch_object($resultapp)) {
                        ?>
                        <tr>
                          <td><?php echo $i; ?></td>
                          <td class="text-warning2 fw-bolder"><?php echo $ftchappv->stage_remark;?></td>
                          <td>
                            <?php
                            $action_by = !empty($ftchappv->act_prsn)? getAllemployeedetails($con, $ftchappv->act_prsn): "Not Available";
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
      <!------------------------------>

    </section>
  </form>
</div>
<!------------------------------>

<!-------------------------->
<?php require_once('../../../new_footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url       = "finance/payment/bu_duplicate_statement/all_bu_duplicate_sts_list.php?lo_type=pending";
$menuid    = getMenuById($con, $url);// provide menu id   
$id        = $_GET['id'];
$sql       = mysqli_query($con, "SELECT * FROM `fin_dup_statement_preview` WHERE `id`=" . $id);
$fetch     = mysqli_fetch_object($sql);
$status    = $fetch->dup_appr_status;
$lo_type   = isset($_GET['pg_type']) ? $_GET['pg_type'] : '';

?>
<script>
  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  });

</script>

<script>
  $(document).ready(function () {
    $('#approvesubmit').click(function () {
      var msg                 = $('#message').val();
      var dup_stat_id        = $('#dup_stat_id').val();
      var menu_id             = $('#menu_id').val();
      var status              = $('#status').val();
      var stageno             = $('#stage').val();
      var action              = 'approve';
      var lo_type             = "my";
      if (msg === '') {
        $('#emessage').html("Enter Message !");
        $('#errormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "bu_duplicate_approval.php",
        type: "POST",
        data: {msg: msg, dup_stat_id: dup_stat_id, menu_id: menu_id,action: action, status: status, stageno: stageno, lo_type: lo_type},
          success: function (response) {
            response = response.trim();   
            if (response === "APPROVED") {
              Swal.fire({
                title: "Duplicate Statement Records Approved",
                text: "Successfully Approved!",
                icon: "success",
                confirmButtonColor: "#449d44"
              }).then(() => {
                document.location.href = document.referrer;
              });
            }
            else if (response === "FAILED") {
              Swal.fire({title: "Approval Failed",text: "Something went wrong!",icon: "error"});
            }
            else {
              Swal.fire({title: "Unknown Response",text: response,icon: "warning"});
            }
          }
      });
    });
  });

  $(document).ready(function () {
    $('#rechecksubmit').click(function () {
      var msg                 = $('#recheckmessage').val();
      var dup_stat_id        = $('#dup_stat_id').val();
      var menu_id             = $('#menu_id').val();
      var status              = $('#status').val();
      var stageno             = $('#stage').val();
      var actionrecheck       = 'recheck';
      var lo_type             = "my";
      if (msg === '') {
        $('#recheckemessage').html("Enter Message !");
        $('#recheckerrormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "bu_duplicate_approval.php",
        type: "POST",
        data: {msg: msg, dup_stat_id: dup_stat_id, menu_id: menu_id, actionrecheck: actionrecheck, status: status, stageno: stageno, lo_type: lo_type},
          success: function (response) {
            //console.log("Response:", response);

            response = response.trim(); 
            if (response === "RECHECKED") {
              Swal.fire({
                title: "Duplicate Statement Records Recheck",
                text: "Successfully Rechecked!",
                icon: "info",
                confirmButtonColor: "#31b0d5"
              }).then(() => {
                document.location.href = document.referrer;
              });
            } 
            else if (response === "FAILED") {
              Swal.fire({ title: "Recheck Failed", text: "Something went wrong!",  icon: "error" });
            }
            else {Swal.fire({ title: "Unknown Response", text: response, icon: "warning" });}
          }
      });

    });
  });

  $(document).ready(function () {
    $('#cancelsubmit').click(function () {
      var msg                 = $('#cancelmessage').val();
      var dup_stat_id         = $('#dup_stat_id').val();
      var menu_id             = $('#menu_id').val();
      var status              = $('#status').val();
      var stageno             = $('#stage').val();
      var actioncancel        = 'cancel';
      var lo_type             = "my";

      if (msg === '') {
        $('#cancelemessage').html("Enter Message !");
        $('#cancelerrormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "bu_duplicate_approval.php",
        type: "POST",
        data: {msg: msg, dup_stat_id: dup_stat_id, menu_id: menu_id, actioncancel: actioncancel, status: status, stageno: stageno, lo_type: lo_type},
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
              title: "Duplicate Statement Records Rejected",
              text: "Successfully Rejected!",
              icon: "error",
              confirmButtonColor: "#c9302c"
            }).then(() => {
              document.location.href = document.referrer;
            });
          }
          else {
            Swal.fire({title: "Unknown Response",  text: response, icon: "warning" });
          }
        }
      });

    });

  });

  $(document).ready(function () {
    $('#holdsubmit').click(function () {
      var msg                 = $('#holdmessage').val();
      var dup_stat_id        = $('#dup_stat_id').val();
      var menu_id             = $('#menu_id').val();
      var hold_days           = $('#hold_days').val();
      var status              = $('#status').val();
      var stageno             = $('#stage').val();
      var actionhold          = 'hold';
      var lo_type             = "my";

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
        url: "bu_duplicate_approval.php",
        type: "POST",
        data: { msg: msg,dup_stat_id: dup_stat_id, menu_id: menu_id, actionhold: actionhold,status: status,stageno: stageno, hold_days: hold_days, lo_type: lo_type },
        success: function (response) {
          response = response.trim();
          if (response === "Hold") {
            Swal.fire({
              title: "Duplicate Statement Records Hold",
              text: "Successfully Hold!",
              icon: "success",
              confirmButtonColor: "#ec971f"
            }).then(() => {
              document.location.href = document.referrer;
            });
          } 
          else if (response === "FAILED") {
            Swal.fire({title: "Hold Failed", text: "Something went wrong!",  icon: "error" });
          } 
          else {
            Swal.fire({ title: "Unknown Response", text: response, icon: "warning"});
          }
        }
      });

    });
  });


  $(document).on('click', '.releasesubmit', function () {
    var form                = $(this).closest('form');
    var msg                 = form.find('textarea[name="release_rf"]').val();
    var dup_stat_id         = $('#dup_stat_id').val();
    var menu_id             = $('#menu_id').val();
    var status              = $('#status').val();
    var stageno             = $('#stage').val();
    var actionrelease       = 'release';
    var lo_type             = "my";
    if (msg === '') {
        form.find('#releaseemessage').html("Enter Message !");
        form.find('#releaseerrormessage').show().delay(6000).fadeOut();
        return false;
    }
    $.ajax({
      url: "bu_duplicate_approval.php",
      type: "POST",
      data: {msg: msg, dup_stat_id: dup_stat_id, menu_id: menu_id,actionrelease: actionrelease, status: status, stageno: stageno, lo_type: lo_type },
      success: function (response) {
        response = response.trim();
        if (response === "Release") {
          Swal.fire({
            title: "Duplicate Statement Records Released",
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
  
<script>
    //----Excel-----
    function download_excel(option) {
        var id       = '<?php echo $id;?>';
        if(option == 2){
             var paymnt_statment_dtls = 'paymnt_statment_dtls';
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/bu_duplicate_statement/view_statement_excel.php",
                method: "POST",
                data: {
                    action: "paymnt_statment_dtls",id: id
                },
                success: function(data) {
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'Bu_Duplicate_Statement_List.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            })
        }
        
    }
</script>

